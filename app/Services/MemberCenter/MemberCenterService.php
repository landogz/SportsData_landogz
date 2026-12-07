<?php

namespace App\Services\MemberCenter;

use App\Models\User;
use App\Repositories\Insidescore\Checkout\CheckoutOrderRepository;
use App\Repositories\MemberCenter\MemberCenterRepository;
use App\Services\MemberAccess\MemberAccessService;
use App\Services\MemberPromo\PromoCodeService;
use Carbon\Carbon;
use InvalidArgumentException;

class MemberCenterService
{
    public function __construct(
        protected MemberCenterRepository $repository,
        protected MemberAccessService $access,
        protected CheckoutOrderRepository $insidescoreOrders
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
    public function subscriptionsPage(User $user): array
    {
        return [
            'user' => $this->userPayload($user),
            'subscription' => $this->dashboard($user)['subscription'],
            'plans' => array_values(config('member_center.plans', [])),
            'sports' => $this->earlySportOptions(),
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
        return [
            'tokens' => $this->dashboard($user)['tokens'],
            'packs' => config('member_center.token_packs', []),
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
     * Activate / extend a subscription plan (gateway placeholder — activates immediately).
     *
     * @return array<string, mixed>
     */
    public function subscribe(User $user, string $planCode, ?string $entitledSport = null): array
    {
        $plan = $this->planByCode($planCode);
        if (! $plan) {
            throw new InvalidArgumentException('Unknown subscription plan.');
        }

        $days = max(1, (int) ($plan['days'] ?? 1));
        $base = $user->subscription_expires_at && $user->subscription_expires_at->isFuture()
            ? $user->subscription_expires_at->copy()
            : now();
        $expires = $base->copy()->addDays($days);

        $sports = null;
        if (strtolower($plan['code'] ?? '') === (string) config('member_access.early_plan_code', 'early')) {
            $sport = strtolower(trim((string) $entitledSport));
            if ($sport === '') {
                throw new InvalidArgumentException('Pick a sport for Early Access.');
            }
            $valid = array_keys((array) config('member_access.sports', []));
            if (! in_array($sport, $valid, true)) {
                throw new InvalidArgumentException('Invalid sport for Early Access.');
            }
            $sports = [$sport];
        }

        $order = $this->repository->createOrder([
            'user_id' => $user->id,
            'kind' => 'subscription',
            'plan_code' => $plan['code'],
            'label' => $plan['name'] . ' · ' . $days . ' day' . ($days === 1 ? '' : 's'),
            'amount' => (float) $plan['price'],
            'status' => 'paid',
            'meta' => [
                'interval' => $plan['interval'] ?? 'day',
                'days' => $days,
                'entitled_sports' => $sports,
                'gateway' => 'member_center_placeholder',
            ],
        ]);

        $this->grantSubscription($user, (string) $plan['code'], $expires, $sports);

        return [
            'order' => $this->orderPayload($order),
            'subscription' => $this->dashboard($user->fresh())['subscription'],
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
     * @return array<string, mixed>
     */
    public function buyTokens(User $user, string $packCode): array
    {
        $pack = collect(config('member_center.token_packs', []))
            ->first(fn ($p) => ($p['code'] ?? '') === $packCode);

        if (!$pack) {
            throw new InvalidArgumentException('Unknown token pack.');
        }

        $tokens = (int) ($pack['tokens'] ?? 0);
        $bonus = (int) ($pack['bonus'] ?? 0);

        $order = $this->repository->createOrder([
            'user_id' => $user->id,
            'kind' => 'token',
            'plan_code' => $pack['code'],
            'label' => $pack['name'] . ' (' . $tokens . ($bonus ? '+' . $bonus . ' bonus' : '') . ' tokens)',
            'amount' => (float) $pack['price'],
            'status' => 'paid',
            'meta' => [
                'tokens' => $tokens,
                'bonus' => $bonus,
                'gateway' => 'member_center_placeholder',
            ],
        ]);

        $this->repository->updateUser($user, [
            'tokens_purchased' => (int) $user->tokens_purchased + $tokens,
            'tokens_bonus' => (int) $user->tokens_bonus + $bonus,
        ]);

        $fresh = $user->fresh();

        return [
            'order' => $this->orderPayload($order),
            'tokens' => [
                'purchased' => (int) $fresh->tokens_purchased,
                'bonus' => (int) $fresh->tokens_bonus,
                'makeup' => (int) $fresh->tokens_makeup,
                'total' => $fresh->tokensTotal(),
            ],
            'message' => 'Added ' . $tokens . ($bonus ? ' + ' . $bonus . ' bonus' : '') . ' tokens.',
        ];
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
