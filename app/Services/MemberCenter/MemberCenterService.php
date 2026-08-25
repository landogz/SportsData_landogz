<?php

namespace App\Services\MemberCenter;

use App\Models\User;
use App\Repositories\MemberCenter\MemberCenterRepository;
use InvalidArgumentException;

class MemberCenterService
{
    public function __construct(
        protected MemberCenterRepository $repository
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
            'quick_links' => [
                ['label' => 'Subscriptions', 'url' => route('subscriptions'), 'icon' => 'bi-journal-check'],
                ['label' => 'Orders', 'url' => route('orders'), 'icon' => 'bi-cart'],
                ['label' => 'Membership Card', 'url' => route('memberships'), 'icon' => 'bi-credit-card'],
                ['label' => 'Token Offer', 'url' => route('token'), 'icon' => 'bi-gift'],
                ['label' => 'Promo', 'url' => route('promo'), 'icon' => 'bi-megaphone'],
                ['label' => 'Profile', 'url' => route('memberprofile'), 'icon' => 'bi-person'],
            ],
            'recent_orders' => $this->ordersPayload($user->id, 5),
        ];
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
    public function subscribe(User $user, string $planCode): array
    {
        $plan = $this->planByCode($planCode);
        if (!$plan) {
            throw new InvalidArgumentException('Unknown subscription plan.');
        }

        $days = max(1, (int) ($plan['days'] ?? 1));
        $base = $user->subscription_expires_at && $user->subscription_expires_at->isFuture()
            ? $user->subscription_expires_at->copy()
            : now();
        $expires = $base->addDays($days);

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
                'gateway' => 'member_center_placeholder',
            ],
        ]);

        $this->repository->updateUser($user, [
            'subscription_plan' => $plan['code'],
            'subscription_expires_at' => $expires,
        ]);

        return [
            'order' => $this->orderPayload($order),
            'subscription' => $this->dashboard($user->fresh())['subscription'],
            'message' => $plan['name'] . ' activated through ' . $expires->format('M j, Y g:i A') . '.',
        ];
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
        $code = strtoupper(trim($code));
        $promos = config('member_center.promos', []);
        $promo = $promos[$code] ?? null;

        if (!$promo) {
            throw new InvalidArgumentException('Invalid promo code.');
        }

        if (!empty($promo['plan'])) {
            $plan = $this->planByCode((string) $promo['plan']);
            if (!$plan) {
                throw new InvalidArgumentException('Promo plan is misconfigured.');
            }
            $days = max(1, (int) ($promo['days'] ?? $plan['days'] ?? 1));
            $base = $user->subscription_expires_at && $user->subscription_expires_at->isFuture()
                ? $user->subscription_expires_at->copy()
                : now();
            $expires = $base->addDays($days);

            $order = $this->repository->createOrder([
                'user_id' => $user->id,
                'kind' => 'promo',
                'plan_code' => $plan['code'],
                'label' => 'Promo ' . $code . ' · ' . ($promo['label'] ?? $plan['name']),
                'amount' => 0,
                'status' => 'redeemed',
                'meta' => ['promo' => $code, 'days' => $days],
            ]);

            $this->repository->updateUser($user, [
                'subscription_plan' => $plan['code'],
                'subscription_expires_at' => $expires,
            ]);

            return [
                'order' => $this->orderPayload($order),
                'subscription' => $this->dashboard($user->fresh())['subscription'],
                'message' => 'Promo applied: ' . ($promo['label'] ?? $code),
            ];
        }

        if (!empty($promo['tokens_bonus'])) {
            $bonus = (int) $promo['tokens_bonus'];
            $order = $this->repository->createOrder([
                'user_id' => $user->id,
                'kind' => 'promo',
                'plan_code' => null,
                'label' => 'Promo ' . $code . ' · +' . $bonus . ' bonus tokens',
                'amount' => 0,
                'status' => 'redeemed',
                'meta' => ['promo' => $code, 'tokens_bonus' => $bonus],
            ]);

            $this->repository->updateUser($user, [
                'tokens_bonus' => (int) $user->tokens_bonus + $bonus,
            ]);

            return [
                'order' => $this->orderPayload($order),
                'tokens' => $this->dashboard($user->fresh())['tokens'],
                'message' => 'Promo applied: +' . $bonus . ' bonus tokens.',
            ];
        }

        throw new InvalidArgumentException('Promo has no redeemable benefit.');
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
        return [
            'uuid' => $order->uuid,
            'kind' => $order->kind,
            'plan_code' => $order->plan_code,
            'label' => $order->label,
            'amount' => (float) $order->amount,
            'amount_label' => '$' . number_format((float) $order->amount, 2),
            'status' => $order->status,
            'created_at' => optional($order->created_at)->timezone(config('app.timezone'))->format('M j, Y g:i A'),
            'created_at_raw' => optional($order->created_at)->toIso8601String(),
        ];
    }
}
