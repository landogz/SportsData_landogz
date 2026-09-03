<?php

namespace App\Services\MemberPromo;

use App\Models\User;
use App\Repositories\MemberCenter\MemberCenterRepository;
use App\Repositories\MemberPromo\MemberPromoRepository;
use App\Services\MemberCenter\MemberCenterService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class PromoCodeService
{
    public function __construct(
        private MemberPromoRepository $repository,
        private MemberCenterRepository $memberCenterRepository,
        private MemberCenterService $memberCenter
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function validateAndRedeem(User $user, string $code, ?string $ip = null, bool $adminOverride = false): array
    {
        $code = strtoupper(trim($code));
        $promo = $this->repository->findByCode($code);

        if ($promo) {
            return $this->redeemDbPromo($user, $promo, $ip, $adminOverride);
        }

        return $this->redeemConfigPromo($user, $code);
    }

    /**
     * @return array<string, mixed>
     */
    private function redeemConfigPromo(User $user, string $code): array
    {
        $promos = config('member_center.promos', []);
        $promo = $promos[$code] ?? null;
        if (! $promo) {
            throw new InvalidArgumentException('Invalid promo code.');
        }

        if (! empty($promo['plan'])) {
            $plan = $this->memberCenter->planByCode((string) $promo['plan']);
            if (! $plan) {
                throw new InvalidArgumentException('Promo plan is misconfigured.');
            }
            $days = max(1, (int) ($promo['days'] ?? $plan['days'] ?? 1));
            $base = $user->subscription_expires_at && $user->subscription_expires_at->isFuture()
                ? $user->subscription_expires_at->copy()
                : now();
            $expires = $base->copy()->addDays($days);
            $sport = isset($promo['entitled_sport']) ? [strtolower((string) $promo['entitled_sport'])] : null;

            $order = $this->memberCenterRepository->createOrder([
                'user_id' => $user->id,
                'kind' => 'promo',
                'plan_code' => $plan['code'],
                'label' => 'Promo ' . $code . ' · ' . ($promo['label'] ?? $plan['name']),
                'amount' => 0,
                'status' => 'redeemed',
                'meta' => ['promo' => $code, 'days' => $days],
            ]);
            $this->memberCenter->grantSubscription($user, (string) $plan['code'], $expires, $sport);

            return [
                'order' => $this->orderPayload($order),
                'subscription' => $this->memberCenter->dashboard($user->fresh())['subscription'],
                'message' => 'Promo applied: ' . ($promo['label'] ?? $code),
            ];
        }

        if (! empty($promo['tokens_bonus'])) {
            $bonus = (int) $promo['tokens_bonus'];
            $order = $this->memberCenterRepository->createOrder([
                'user_id' => $user->id,
                'kind' => 'promo',
                'plan_code' => null,
                'label' => 'Promo ' . $code . ' · +' . $bonus . ' bonus tokens',
                'amount' => 0,
                'status' => 'redeemed',
                'meta' => ['promo' => $code, 'tokens_bonus' => $bonus],
            ]);
            $this->memberCenterRepository->updateUser($user, [
                'tokens_bonus' => (int) $user->tokens_bonus + $bonus,
            ]);

            return [
                'order' => $this->orderPayload($order),
                'tokens' => $this->memberCenter->dashboard($user->fresh())['tokens'],
                'message' => 'Promo applied: +' . $bonus . ' bonus tokens.',
            ];
        }

        throw new InvalidArgumentException('Promo has no redeemable benefit.');
    }

    /**
     * @return array<string, mixed>
     */
    private function redeemDbPromo(User $user, $promo, ?string $ip, bool $adminOverride): array
    {
        if (! $promo->is_active) {
            throw new InvalidArgumentException('This promo code is not active.');
        }

        $now = Carbon::now($promo->timezone ?: config('app.timezone'));

        if ($promo->starts_at && $now->lt($promo->starts_at)) {
            throw new InvalidArgumentException('This promo is not valid yet.');
        }
        if ($promo->ends_at && $now->gt($promo->ends_at)) {
            throw new InvalidArgumentException('This promo has expired.');
        }

        if ($promo->days_of_week && is_array($promo->days_of_week)) {
            $dow = (int) $now->dayOfWeek;
            if (! in_array($dow, $promo->days_of_week, true)) {
                throw new InvalidArgumentException('This promo is not valid today.');
            }
        }

        if (! $adminOverride && $promo->daily_start_time && $promo->daily_end_time) {
            $time = $now->format('H:i:s');
            if ($time < $promo->daily_start_time || $time > $promo->daily_end_time) {
                throw new InvalidArgumentException('This promo is only valid during its daily window.');
            }
        }

        if ($promo->max_redemptions_total !== null && $promo->redemption_count >= $promo->max_redemptions_total) {
            throw new InvalidArgumentException('This promo has reached its limit (' . $promo->max_redemptions_total . '/' . $promo->max_redemptions_total . ').');
        }

        $userCount = $this->repository->userRedemptionCount($promo, (int) $user->id);
        if ($userCount >= (int) $promo->max_redemptions_per_user) {
            throw new InvalidArgumentException('You have already redeemed this promo.');
        }

        if ($promo->new_users_only && $promo->starts_at && $user->created_at && $user->created_at->lt($promo->starts_at)) {
            throw new InvalidArgumentException('This promo is for new members only.');
        }

        if ($promo->allowed_user_ids && is_array($promo->allowed_user_ids) && ! in_array($user->id, $promo->allowed_user_ids, true)) {
            throw new InvalidArgumentException('This promo is not available for your account.');
        }

        return DB::transaction(function () use ($user, $promo, $ip, $adminOverride) {
            if ($promo->benefit_type === 'tokens' || ((int) $promo->tokens_bonus > 0 && ! $promo->plan_code)) {
                $bonus = (int) $promo->tokens_bonus;
                $order = $this->memberCenterRepository->createOrder([
                    'user_id' => $user->id,
                    'kind' => 'promo',
                    'plan_code' => null,
                    'label' => 'Promo ' . $promo->code . ' · +' . $bonus . ' bonus tokens',
                    'amount' => 0,
                    'status' => 'redeemed',
                    'meta' => ['promo' => $promo->code, 'tokens_bonus' => $bonus],
                ]);
                $this->memberCenterRepository->updateUser($user, [
                    'tokens_bonus' => (int) $user->tokens_bonus + $bonus,
                ]);
                $this->repository->recordRedemption($promo, (int) $user->id, $order->uuid, $ip, $adminOverride);

                return [
                    'order' => $this->orderPayload($order),
                    'tokens' => $this->memberCenter->dashboard($user->fresh())['tokens'],
                    'message' => 'Promo applied: +' . $bonus . ' bonus tokens.',
                ];
            }

            $planCode = (string) ($promo->plan_code ?: 'weekly');
            $days = max(1, (int) ($promo->grant_days ?? 1));
            $base = $user->subscription_expires_at && $user->subscription_expires_at->isFuture()
                ? $user->subscription_expires_at->copy()
                : now();
            $expires = $base->copy()->addDays($days);
            $sports = $promo->entitled_sport ? [strtolower((string) $promo->entitled_sport)] : null;

            $order = $this->memberCenterRepository->createOrder([
                'user_id' => $user->id,
                'kind' => 'promo',
                'plan_code' => $planCode,
                'label' => 'Promo ' . $promo->code . ' · ' . ($promo->label ?? ''),
                'amount' => 0,
                'status' => 'redeemed',
                'meta' => ['promo' => $promo->code, 'days' => $days],
            ]);

            $this->memberCenter->grantSubscription($user, $planCode, $expires, $sports);
            $this->repository->recordRedemption($promo, (int) $user->id, $order->uuid, $ip, $adminOverride);

            return [
                'order' => $this->orderPayload($order),
                'subscription' => $this->memberCenter->dashboard($user->fresh())['subscription'],
                'message' => 'Promo applied: ' . ($promo->label ?? $promo->code),
            ];
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function orderPayload($order): array
    {
        return [
            'uuid' => $order->uuid,
            'kind' => $order->kind,
            'label' => $order->label,
            'amount' => (float) $order->amount,
            'status' => $order->status,
        ];
    }
}
