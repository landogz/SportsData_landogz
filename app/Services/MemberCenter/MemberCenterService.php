<?php

namespace App\Services\MemberCenter;

use App\Models\User;
use App\Repositories\Insidescore\Checkout\CheckoutOrderRepository;
use App\Repositories\MemberCenter\MemberCenterRepository;
use App\Services\Payments\PayPalClient;
use App\Services\MemberAccess\MemberAccessService;
use App\Services\MemberPromo\PromoCodeService;
use App\Services\Tokens\TokenLedgerService;
use App\Support\Tokens\TokenColour;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;

class MemberCenterService
{
    public function __construct(
        protected MemberCenterRepository $repository,
        protected MemberAccessService $access,
        protected CheckoutOrderRepository $insidescoreOrders,
        protected PayPalClient $paypal,
        protected TokenLedgerService $ledger
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function dashboard(User $user): array
    {
        $active = $user->hasActiveSubscription();
        $plan = $this->planByCode((string) $user->subscription_plan);

        return [
            'user' => $this->userPayload($user),
            'subscription' => [
                'active' => $active,
                'plan_code' => $user->subscription_plan,
                'plan_name' => $plan['name'] ?? ($user->subscription_plan ?: null),
                'expires_at' => optional($user->subscription_expires_at)->toIso8601String(),
                'expires_label' => $user->subscription_expires_at
                    ? $user->subscription_expires_at->timezone(config('app.timezone'))->format('M j, Y g:i A')
                    : null,
                'status_label' => $active
                    ? 'Active'
                    : ($user->subscription_expires_at ? 'Expired' : 'No plan'),
            ],
            'tokens' => [
                'purchased' => (int) $user->tokens_purchased,
                'bonus' => (int) $user->tokens_bonus,
                'makeup' => (int) $user->tokens_makeup,
                'total' => $user->tokensTotal(),
            ],
            'plans' => array_values(config('member_center.plans', [])),
            'sports' => $this->earlySportOptions(),
            'products' => $this->access->entitlementsPayload($user)['products'],
            'quick_links' => [
                ['label' => 'Subscriptions', 'url' => route('subscriptions'), 'icon' => 'bi-journal-check'],
                ['label' => 'Orders', 'url' => route('orders'), 'icon' => 'bi-cart'],
                ['label' => 'Membership Card', 'url' => route('memberships'), 'icon' => 'bi-credit-card'],
                ['label' => 'Token Offer', 'url' => route('token'), 'icon' => 'bi-gift'],
                ['label' => 'Promo', 'url' => route('promo'), 'icon' => 'bi-megaphone'],
                ['label' => 'Profile', 'url' => route('memberprofile'), 'icon' => 'bi-person'],
            ],
            'recent_orders' => $this->ordersPayload($user->id, 5),
            'insidescore' => $this->insidescorePayload($user->id),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function insidescorePayload(int $userId): array
    {
        return $this->insidescoreOrders->activeForUser($userId)->map(function ($order) {
            $meta = [];
            $memberOrder = $this->insidescoreOrders->memberOrderForCheckoutUuid((string) $order->uuid);
            if ($memberOrder && is_array($memberOrder->meta)) {
                $meta = $memberOrder->meta;
            }

            $packageEnds = null;
            if ($order->package_code) {
                if ($order->inmateAccount && $order->inmateAccount->sub_exp_date) {
                    $packageEnds = $order->inmateAccount->sub_exp_date->toDateString();
                } elseif (! empty($meta['package_ends_at'])) {
                    $packageEnds = Carbon::parse($meta['package_ends_at'])->toDateString();
                }
            }

            $membershipEnds = null;
            if ($order->membership_code) {
                if ($order->membership_expires_at) {
                    $membershipEnds = $order->membership_expires_at->toDateString();
                } elseif (! empty($meta['membership_expires_at'])) {
                    $membershipEnds = Carbon::parse($meta['membership_expires_at'])->toDateString();
                }
            }

            $packageExpired = $packageEnds
                ? Carbon::parse($packageEnds)->endOfDay()->isPast()
                : false;
            // Renew only after package expiry (Marc: no auto-charge — renew when clock is done).
            $canRenew = $order->package_code
                ? ($packageEnds ? $packageExpired : true)
                : false;

            $renewQuery = array_filter([
                'inmate' => $order->inmate_number,
                'package' => $order->package_code,
                'membership' => $order->membership_code,
            ]);

            return [
                'uuid' => $order->uuid,
                'status' => $order->status,
                'status_label' => $order->status === 'needs_review'
                    ? 'Pending activation'
                    : ($order->status === 'donation' ? 'Donation pool' : ucfirst((string) $order->status)),
                'inmate_masked' => $this->maskInmate((string) $order->inmate_number),
                'inmate_name' => $order->inmate_name,
                'plan_label' => trim(implode(' + ', array_filter([
                    $order->membership_code ? config('insidescore_checkout.memberships.'.$order->membership_code.'.label') : null,
                    $order->package_code ? config('insidescore_checkout.packages.'.$order->package_code.'.label') : null,
                ]))),
                'has_package' => (bool) $order->package_code,
                'package_ends_at' => $packageEnds,
                'package_ends_label' => $packageEnds ? Carbon::parse($packageEnds)->format('M j, Y') : null,
                'package_expired' => $packageExpired,
                'membership_ends_at' => $membershipEnds,
                'membership_ends_label' => $membershipEnds ? Carbon::parse($membershipEnds)->format('M j, Y') : null,
                'ends_at' => $packageEnds ?: $membershipEnds,
                'ends_label' => $packageEnds
                    ? Carbon::parse($packageEnds)->format('M j, Y')
                    : ($membershipEnds ? Carbon::parse($membershipEnds)->format('M j, Y') : null),
                'can_renew' => $canRenew,
                'renew_after_label' => ($packageEnds && ! $packageExpired)
                    ? Carbon::parse($packageEnds)->format('M j, Y')
                    : null,
                'no_auto_charge' => true,
                'amount' => (float) $order->amount,
                'renew_url' => route('insidescore.checkout', $renewQuery),
            ];
        })->values()->all();
    }

    private function maskInmate(string $number): string
    {
        $number = trim($number);
        if (strlen($number) <= 3) {
            return str_repeat('*', max(0, strlen($number) - 1)).substr($number, -1);
        }

        return str_repeat('*', strlen($number) - 3).substr($number, -3);
    }

    /**
     * @return array<string, mixed>
     */
    public function subscriptionsPage(User $user, ?string $plan = null, ?string $sport = null): array
    {
        $sports = $this->earlySportOptions();

        return [
            'selected_plan' => $plan !== null && array_key_exists($plan, (array) config('member_center.plans', [])) ? $plan : null,
            'selected_sport' => in_array($sport, array_column($sports, 'code'), true) ? $sport : null,
            'user' => $this->userPayload($user),
            'subscription' => $this->dashboard($user)['subscription'],
            'plans' => array_map(fn ($p) => $p + ['token_cost' => $this->planTokenCost($p)], array_values(config('member_center.plans', []))),
            'tokens' => $this->dashboard($user)['tokens'],
            'paypal_client_id' => (string) config('services.paypal.client_id'),
            'sports' => $sports,
            'insidescore' => $this->insidescorePayload($user->id),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function ordersPage(User $user): array
    {
        return [
            'orders' => $this->ordersPayload($user->id, 100),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function membershipPage(User $user): array
    {
        $dash = $this->dashboard($user);

        return [
            'user' => $dash['user'],
            'subscription' => $dash['subscription'],
            'tokens' => $dash['tokens'],
            'member_since' => optional($user->created_at)->format('M Y'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function tokenPage(User $user): array
    {
        // Reads the balance straight off the user rather than building the
        // whole dashboard and discarding all but one key of it. The dashboard
        // also loads entitlements, recent orders and InsideScore orders, so
        // the token page used to fail outright wherever InsideScore was not
        // installed - and ran several queries to show four numbers that cost
        // none.
        return [
            'tokens' => $this->tokenBalances($user),
            'packs' => config('member_center.token_packs', []),
            'paypal_client_id' => (string) config('services.paypal.client_id'),
        ];
    }

    /**
     * The three colours and their total, read straight off the row.
     *
     * @return array<string, int>
     */
    private function tokenBalances(User $user): array
    {
        return [
            'purchased' => (int) $user->tokens_purchased,
            'bonus' => (int) $user->tokens_bonus,
            'makeup' => (int) $user->tokens_makeup,
            'total' => $user->tokensTotal(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function promoPage(): array
    {
        return [
            'hints' => [
                'Try EARLY3 for a day of Early Access.',
                'Try WEEK15 for a weekly gateway trial.',
                'Try WELCOME for bonus tokens.',
            ],
        ];
    }

    /**
     * Pay for a plan with tokens (spends makeup, then bonus, then purchased tokens).
     *
     * @return array<string, mixed>
     */
    public function subscribeWithTokens(User $user, string $planCode, ?string $entitledSport = null): array
    {
        $plan = $this->planOrFail($planCode);
        $sports = $this->entitledSportsFor($plan, $entitledSport);
        $cost = $this->planTokenCost($plan);

        return DB::transaction(function () use ($user, $plan, $sports, $cost) {
            $locked = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            if ($locked->tokensTotal() < $cost) {
                throw new InvalidArgumentException('Not enough tokens: ' . $plan['name'] . ' costs ' . $cost . ' tokens (you have ' . $locked->tokensTotal() . ').');
            }

            // ---------------------------------------------------------------
            // SPEND ORDER: left exactly as it arrived from main - makeup
            // (Blue), then bonus (Yellow), then purchased (Green).
            //
            // That is the REVERSE of the order written down in CLAUDE.md and
            // docs/picks/tokens-rules.md ("spent Green, then Yellow, then
            // Blue"), and it spends Blue on a subscription, which the same
            // note says is picks-only. Either the docs are stale or this is a
            // bug - and which tokens a member loses first is not a question
            // to settle from a diff, so the behaviour is preserved and the
            // disagreement is flagged for Marc instead.
            //
            // What HAS changed is that every move now goes through the
            // ledger, so whichever order wins, the balance stays explainable.
            // ---------------------------------------------------------------
            $remaining = $cost;
            $ref = 'SUB-'.$plan['code'].'-'.now()->timestamp;
            foreach ([TokenColour::BLUE, TokenColour::YELLOW, TokenColour::GREEN] as $colour) {
                if ($remaining <= 0) {
                    continue;
                }

                $take = min((int) $locked->{TokenColour::column($colour)}, $remaining);
                if ($take <= 0) {
                    continue;
                }

                $this->ledger->debit($locked, $colour, $take, TokenLedgerService::REASON_SPEND, $ref, null, [
                    'plan' => $plan['code'],
                    'kind' => 'subscription',
                ]);
                $remaining -= $take;
            }
            $locked->refresh();

            $order = $this->repository->createOrder([
                'user_id' => $locked->id,
                'kind' => 'subscription',
                'plan_code' => $plan['code'],
                'label' => $this->planLabel($plan),
                'amount' => (float) $plan['price'],
                'status' => 'paid',
                'meta' => $this->planOrderMeta($plan, $sports) + ['gateway' => 'tokens', 'tokens_spent' => $cost],
            ]);

            $expires = $this->activatePlan($locked, $plan, $sports);
            $user->refresh();

            return $this->subscriptionResult($user, $order, $plan, $expires);
        });
    }

    /**
     * Step 1 of a PayPal plan purchase: pending order + PayPal order. Plan is only granted on capture.
     *
     * @return array{order_uuid: string, paypal_order_id: string}
     */
    public function createSubscriptionOrder(User $user, string $planCode, ?string $entitledSport = null): array
    {
        $plan = $this->planOrFail($planCode);
        $sports = $this->entitledSportsFor($plan, $entitledSport);

        $order = $this->repository->createOrder([
            'user_id' => $user->id,
            'kind' => 'subscription',
            'plan_code' => $plan['code'],
            'label' => $this->planLabel($plan),
            'amount' => (float) $plan['price'],
            'status' => 'pending',
            'meta' => $this->planOrderMeta($plan, $sports) + ['gateway' => 'paypal'],
        ]);

        return $this->startPaypalOrder($order, (string) $plan['price']);
    }

    /** @return array<string, mixed> */
    private function planOrFail(string $planCode): array
    {
        $plan = $this->planByCode($planCode);
        if (! $plan) {
            throw new InvalidArgumentException('Unknown subscription plan.');
        }

        return $plan;
    }

    /** @return list<string>|null */
    private function entitledSportsFor(array $plan, ?string $entitledSport): ?array
    {
        if (strtolower($plan['code'] ?? '') !== (string) config('member_access.early_plan_code', 'early')) {
            return null;
        }
        $sport = strtolower(trim((string) $entitledSport));
        if ($sport === '') {
            throw new InvalidArgumentException('Pick a sport for Early Access.');
        }
        if (! in_array($sport, array_keys((array) config('member_access.sports', [])), true)) {
            throw new InvalidArgumentException('Invalid sport for Early Access.');
        }

        return [$sport];
    }

    private function planTokenCost(array $plan): int
    {
        return max(1, (int) ($plan['tokens'] ?? ceil((float) $plan['price'])));
    }

    private function planLabel(array $plan): string
    {
        $days = max(1, (int) ($plan['days'] ?? 1));

        return $plan['name'] . ' · ' . $days . ' day' . ($days === 1 ? '' : 's');
    }

    /** @return array<string, mixed> */
    private function planOrderMeta(array $plan, ?array $sports): array
    {
        return [
            'interval' => $plan['interval'] ?? 'day',
            'days' => max(1, (int) ($plan['days'] ?? 1)),
            'entitled_sports' => $sports,
        ];
    }

    /** Extend from the current expiry when still active, then grant the plan. */
    private function activatePlan(User $user, array $plan, ?array $sports): Carbon
    {
        $days = max(1, (int) ($plan['days'] ?? 1));
        $base = $user->subscription_expires_at && $user->subscription_expires_at->isFuture()
            ? $user->subscription_expires_at->copy()
            : now();
        $expires = $base->copy()->addDays($days);
        $this->grantSubscription($user, (string) $plan['code'], $expires, $sports);

        return $expires;
    }

    /** @return array<string, mixed> */
    private function subscriptionResult(User $user, $order, array $plan, Carbon $expires): array
    {
        return [
            'order' => $this->orderPayload($order->fresh()),
            'subscription' => $this->dashboard($user->fresh())['subscription'],
            'tokens' => $this->dashboard($user->fresh())['tokens'],
            'message' => $plan['name'] . ' activated through ' . $expires->format('M j, Y g:i A') . '.',
        ];
    }

    /**
     * Shared grant path for subscribe, promo, and admin.
     *
     * @param  list<string>|null  $entitledSports
     */
    public function grantSubscription(
        User $user,
        string $planCode,
        \DateTimeInterface $expiresAt,
        ?array $entitledSports = null
    ): User {
        $fields = $this->access->subscriptionFieldsForGrant($planCode, $expiresAt, $entitledSports);
        $this->repository->updateUser($user, $fields);

        return $user->fresh();
    }

    public function revokeSubscription(User $user): User
    {
        $fields = $this->access->subscriptionFieldsForRevoke();
        $this->repository->updateUser($user, $fields);

        return $user->fresh();
    }

    /**
     * @return array<string, mixed>
     */
    public function entitlements(User $user): array
    {
        return $this->access->entitlementsPayload($user);
    }

    /**
     * Step 1 of a PayPal token purchase: pending order + PayPal order. Tokens are only credited on capture.
     *
     * @return array{order_uuid: string, paypal_order_id: string}
     */
    public function createTokenOrder(User $user, string $packCode): array
    {
        $pack = collect(config('member_center.token_packs', []))
            ->first(fn ($p) => ($p['code'] ?? '') === $packCode);

        if (! $pack) {
            throw new InvalidArgumentException('Unknown token pack.');
        }

        $tokens = (int) ($pack['tokens'] ?? 0);
        $bonus = (int) ($pack['bonus'] ?? 0);
        $label = $pack['name'] . ' (' . $tokens . ($bonus ? '+' . $bonus . ' bonus' : '') . ' tokens)';

        $order = $this->repository->createOrder([
            'user_id' => $user->id,
            'kind' => 'token',
            'plan_code' => $pack['code'],
            'label' => $label,
            'amount' => (float) $pack['price'],
            'status' => 'pending',
            'meta' => ['tokens' => $tokens, 'bonus' => $bonus, 'gateway' => 'paypal'],
        ]);

        return $this->startPaypalOrder($order, (string) $pack['price']);
    }

    /**
     * Create the PayPal order for a pending member order; marks the order failed if PayPal refuses.
     *
     * @return array{order_uuid: string, paypal_order_id: string}
     */
    private function startPaypalOrder($order, string $price): array
    {
        try {
            $paypal = $this->paypal->createOrder($price, 'USD', $order->uuid, (string) $order->label, $order->uuid);
            $paypalId = (string) ($paypal['id'] ?? '');
            if ($paypalId === '') {
                throw new RuntimeException('PayPal did not return an order id.');
            }
        } catch (\Throwable $e) {
            $order->status = 'failed';
            $order->save();
            throw $e;
        }

        $order->meta = array_merge((array) $order->meta, ['paypal_order_id' => $paypalId]);
        $order->save();

        return ['order_uuid' => $order->uuid, 'paypal_order_id' => $paypalId];
    }

    /**
     * Step 2: capture the approved PayPal order, verify amount, fulfil once (idempotent).
     * Works for token packs and subscription plans.
     *
     * @return array<string, mixed>
     */
    public function captureOrder(User $user, string $uuid): array
    {
        return DB::transaction(function () use ($user, $uuid) {
            $found = $this->repository->findOrderForUser($uuid, (int) $user->id);
            $order = $found ? $this->repository->lockOrder((int) $found->id) : null;
            if (! $order || ! in_array($order->kind, ['token', 'subscription'], true)) {
                throw new InvalidArgumentException('Order not found.');
            }

            $meta = (array) $order->meta;
            if ($order->status !== 'paid') {
                if ($order->status !== 'pending' || empty($meta['paypal_order_id'])) {
                    throw new RuntimeException('This order cannot be captured.');
                }

                $capture = $this->paypal->captureOrRecover((string) $meta['paypal_order_id']);
                $row = $this->captureRow($capture);
                if (! $this->captureMatches($order, $row, (string) ($capture['status'] ?? ''))) {
                    throw new RuntimeException('PayPal payment could not be verified.');
                }

                $this->markPaidAndFulfil($order, $user, $row);
                $meta = (array) $order->meta;
            }

            if ($order->kind === 'subscription') {
                $plan = $this->planOrFail((string) $order->plan_code);

                return $this->subscriptionResult($user, $order, $plan, $user->fresh()->subscription_expires_at ?? now());
            }

            $tokens = (int) ($meta['tokens'] ?? 0);
            $bonus = (int) ($meta['bonus'] ?? 0);
            $fresh = $user->fresh();

            return [
                'order' => $this->orderPayload($order->fresh()),
                'tokens' => [
                    'purchased' => (int) $fresh->tokens_purchased,
                    'bonus' => (int) $fresh->tokens_bonus,
                    'makeup' => (int) $fresh->tokens_makeup,
                    'total' => $fresh->tokensTotal(),
                ],
                'message' => 'Added ' . $tokens . ($bonus ? ' + ' . $bonus . ' bonus' : '') . ' tokens.',
            ];
        });
    }

    /** @return array<string, mixed> */
    private function captureRow(array $capture): array
    {
        $row = data_get($capture, 'purchase_units.0.payments.captures.0', []);

        return is_array($row) ? $row : [];
    }

    /** True only for a COMPLETED USD capture of exactly the order amount. */
    private function captureMatches($order, array $row, string $fallbackStatus = ''): bool
    {
        $status = strtoupper((string) ($row['status'] ?? $fallbackStatus));
        $got = isset($row['amount']['value']) ? number_format((float) $row['amount']['value'], 2, '.', '') : '';
        $currency = strtoupper((string) ($row['amount']['currency_code'] ?? ''));
        $ok = $status === 'COMPLETED' && $got === number_format((float) $order->amount, 2, '.', '') && $currency === 'USD';
        if (! $ok) {
            Log::warning('Member order capture mismatch', ['order' => $order->uuid, 'status' => $status, 'amount' => $got]);
        }

        return $ok;
    }

    /** Mark a locked pending order paid and grant tokens / plan. Caller verified the capture. */
    private function markPaidAndFulfil($order, User $user, array $row): void
    {
        $meta = array_merge((array) $order->meta, ['paypal_capture_id' => (string) ($row['id'] ?? '')]);
        $order->meta = $meta;
        $order->status = 'paid';
        $order->save();

        if ($order->kind === 'subscription') {
            $this->activatePlan($user->fresh(), $this->planOrFail((string) $order->plan_code), $meta['entitled_sports'] ?? null);

            return;
        }

        // Through the ledger, never increment(). The columns are the balance
        // but the ledger is the explanation: credit them directly and
        // TokenLedgerService::reconcile() can no longer tell a real
        // discrepancy from one we caused ourselves.
        $ref = 'MO-'.$order->uuid;
        $green = (int) ($meta['tokens'] ?? 0);
        $yellow = (int) ($meta['bonus'] ?? 0);

        if ($green > 0) {
            $this->ledger->credit($user, TokenColour::GREEN, $green, TokenLedgerService::REASON_ACQUIRE, $ref, null, [
                'pack' => $order->plan_code,
                'gateway' => 'paypal',
                'paypal_capture_id' => $meta['paypal_capture_id'] ?? null,
            ]);
        }

        if ($yellow > 0) {
            $this->ledger->credit($user, TokenColour::YELLOW, $yellow, TokenLedgerService::REASON_ACQUIRE, $ref, null, [
                'pack' => $order->plan_code,
                'gateway' => 'paypal',
                'bonus' => true,
            ]);
        }
    }

    /**
     * PayPal webhook for member orders (same endpoint as Inside Score): finish a pending order
     * when the payment completed, take the tokens / plan back on a refund or chargeback.
     * Unknown orders are ignored, so Inside Score events pass through untouched.
     */
    public function handlePaypalEvent(array $event): void
    {
        $type = (string) ($event['event_type'] ?? '');
        $resource = is_array($event['resource'] ?? null) ? $event['resource'] : [];
        if (! in_array($type, ['PAYMENT.CAPTURE.COMPLETED', 'PAYMENT.CAPTURE.REFUNDED', 'PAYMENT.CAPTURE.REVERSED'], true)) {
            return;
        }

        $found = $this->repository->findPaypalOrder(
            (string) data_get($resource, 'supplementary_data.related_ids.order_id', ''),
            $this->paypal->captureIds($resource)
        );
        if (! $found) {
            return;
        }

        DB::transaction(function () use ($found, $type, $resource) {
            $order = $this->repository->lockOrder((int) $found->id);
            if (! $order) {
                return;
            }
            if ($type === 'PAYMENT.CAPTURE.COMPLETED') {
                $this->completeFromWebhook($order, $resource);
            } else {
                $this->takeBack($order, $type === 'PAYMENT.CAPTURE.REVERSED' ? 'reversed' : 'refunded', $resource);
            }
        });
    }

    private function completeFromWebhook($order, array $row): void
    {
        if ($order->status !== 'pending') {
            return;
        }
        $user = $this->repository->findUser((int) $order->user_id);
        if ($user && $this->captureMatches($order, $row)) {
            $this->markPaidAndFulfil($order, $user, $row);
            Log::info('Member order completed by PayPal webhook', ['order' => $order->uuid]);
        }
    }

    /** Reverse a paid order: remove purchased tokens, or cut the plan's days off the expiry. */
    private function takeBack($order, string $reason, array $resource): void
    {
        if ($order->status !== 'paid') {
            return;
        }
        // Partial refund: not enough to reverse the whole order automatically.
        $amount = (float) data_get($resource, 'amount.value', 0);
        if ($reason === 'refunded' && $amount > 0 && $amount + 0.004 < (float) $order->amount) {
            Log::warning('Member order partially refunded, review manually', ['order' => $order->uuid, 'refund' => $amount]);

            return;
        }

        $user = User::query()->whereKey($order->user_id)->lockForUpdate()->first();
        $meta = (array) $order->meta;
        $shortfall = 0;
        if ($user && $order->kind === 'token') {
            // Same rule on the way back out. A clawback the ledger never saw
            // is the one a member disputes, and it is also the one that
            // decides what a capper is owed - green is real money.
            $ref = 'MO-'.$order->uuid.'-'.$reason;
            $wanted = [
                TokenColour::GREEN => (int) ($meta['tokens'] ?? 0),
                TokenColour::YELLOW => (int) ($meta['bonus'] ?? 0),
            ];

            foreach ($wanted as $colour => $want) {
                if ($want <= 0) {
                    continue;
                }

                // Only what is still there. Tokens already spent are gone -
                // recorded as a shortfall rather than driving the balance
                // negative, because the play they bought has been delivered.
                $held = (int) $user->{TokenColour::column($colour)};
                $take = min($held, $want);
                $shortfall += $want - $take;

                if ($take > 0) {
                    $this->ledger->debit($user, $colour, $take, TokenLedgerService::REASON_ADJUST, $ref, null, [
                        'order' => $order->uuid,
                        'refund_reason' => $reason,
                    ]);
                }
            }

            $user->refresh();
        } elseif ($user && $order->kind === 'subscription') {
            $expires = $user->subscription_expires_at
                ? $user->subscription_expires_at->copy()->subDays(max(1, (int) ($meta['days'] ?? 1)))
                : null;
            if ($expires && $expires->isFuture()) {
                $this->repository->updateUser($user, ['subscription_expires_at' => $expires]);
            } else {
                $this->revokeSubscription($user);
            }
        }

        $order->status = 'refunded';
        $order->meta = array_merge($meta, ['refund_reason' => $reason, 'tokens_already_spent' => $shortfall]);
        $order->save();
        Log::warning('Member order taken back after PayPal ' . $reason, ['order' => $order->uuid, 'tokens_already_spent' => $shortfall]);
    }

    /**
     * @return array<string, mixed>
     */
    public function redeemPromo(User $user, string $code): array
    {
        return app(PromoCodeService::class)->validateAndRedeem($user, $code, request()->ip());
    }

    /**
     * @return list<array{code:string,label:string}>
     */
    private function earlySportOptions(): array
    {
        $out = [];
        foreach ((array) config('member_access.sports', []) as $code => $meta) {
            if (! is_array($meta)) {
                continue;
            }
            $out[] = [
                'code' => (string) $code,
                'label' => (string) ($meta['label'] ?? strtoupper($code)),
            ];
        }

        return $out;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function planByCode(?string $code): ?array
    {
        if (!$code) {
            return null;
        }
        $plans = config('member_center.plans', []);

        return $plans[$code] ?? null;
    }

    /**
     * @return array<string, mixed>
     */
    private function userPayload(User $user): array
    {
        $parts = preg_split('/\s+/', trim((string) $user->name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'initials' => $initials !== '' ? $initials : '?',
            'image' => $user->image ? ('data:image/jpeg;base64,' . $user->image) : null,
            'last_login_at' => $user->last_login_at
                ? $user->last_login_at->timezone(config('app.timezone'))->format('M j, Y g:i A')
                : 'Never',
            'joined' => optional($user->created_at)->format('M j, Y'),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function ordersPayload(int $userId, int $limit): array
    {
        return $this->repository->ordersForUser($userId, $limit)
            ->map(fn ($o) => $this->orderPayload($o))
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function orderPayload($order): array
    {
        $meta = is_array($order->meta) ? $order->meta : [];
        $ends = $meta['package_ends_at'] ?? $meta['membership_expires_at'] ?? null;

        return [
            'uuid' => $order->uuid,
            'kind' => $order->kind,
            'kind_label' => $order->kind === 'insidescore' ? 'InsideScore' : ucfirst((string) $order->kind),
            'plan_code' => $order->plan_code,
            'label' => $order->label,
            'amount' => (float) $order->amount,
            'amount_label' => '$' . number_format((float) $order->amount, 2),
            'status' => $order->status,
            'ends_at_label' => $ends ? Carbon::parse($ends)->format('M j, Y') : null,
            'created_at' => optional($order->created_at)->timezone(config('app.timezone'))->format('M j, Y g:i A'),
            'created_at_raw' => optional($order->created_at)->toIso8601String(),
        ];
    }
}
