<?php

namespace App\Repositories\MemberPromo;

use App\Models\MemberPromoCode;
use App\Models\MemberPromoRedemption;
use Illuminate\Support\Str;

class MemberPromoRepository
{
    public function findByCode(string $code): ?MemberPromoCode
    {
        return MemberPromoCode::query()
            ->where('code', strtoupper(trim($code)))
            ->first();
    }

    public function findByUuid(string $uuid): ?MemberPromoCode
    {
        return MemberPromoCode::query()->where('uuid', $uuid)->first();
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array{draw:int,recordsTotal:int,recordsFiltered:int,data:array<int,array<string,mixed>>}
     */
    public function datatable(array $params): array
    {
        $query = MemberPromoCode::query();
        $search = trim((string) ($params['search']['value'] ?? ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('label', 'like', "%{$search}%");
            });
        }

        $recordsTotal = MemberPromoCode::query()->count();
        $recordsFiltered = (clone $query)->count();

        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(250, (int) ($params['length'] ?? 25)));
        $orderCol = (int) data_get($params, 'order.0.column', 0);
        $orderDir = strtolower((string) data_get($params, 'order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $cols = ['code', 'label', 'benefit_type', 'redemption_count', 'is_active', 'starts_at', 'ends_at', 'id'];
        $col = $cols[$orderCol] ?? 'id';

        $rows = $query->orderBy($col, $orderDir)->skip($start)->take($length)->get();

        return [
            'draw' => (int) ($params['draw'] ?? 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $rows->map(fn ($r) => $this->transform($r))->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): MemberPromoCode
    {
        $data['uuid'] = $data['uuid'] ?? (string) Str::uuid();
        $data['code'] = strtoupper(trim((string) ($data['code'] ?? '')));

        return MemberPromoCode::query()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(MemberPromoCode $promo, array $data): MemberPromoCode
    {
        if (isset($data['code'])) {
            $data['code'] = strtoupper(trim((string) $data['code']));
        }
        $promo->fill($data);
        $promo->save();

        return $promo->fresh();
    }

    public function delete(MemberPromoCode $promo): void
    {
        $promo->delete();
    }

    public function userRedemptionCount(MemberPromoCode $promo, int $userId): int
    {
        return MemberPromoRedemption::query()
            ->where('promo_code_id', $promo->id)
            ->where('user_id', $userId)
            ->count();
    }

    public function recordRedemption(MemberPromoCode $promo, int $userId, ?string $orderUuid, ?string $ip, bool $adminOverride = false): MemberPromoRedemption
    {
        $promo->increment('redemption_count');

        return MemberPromoRedemption::query()->create([
            'promo_code_id' => $promo->id,
            'user_id' => $userId,
            'redeemed_at' => now(),
            'order_uuid' => $orderUuid,
            'ip_address' => $ip,
            'admin_override' => $adminOverride,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function transform(MemberPromoCode $promo): array
    {
        $max = $promo->max_redemptions_total;

        return [
            'id' => $promo->id,
            'uuid' => $promo->uuid,
            'code' => $promo->code,
            'label' => $promo->label,
            'description' => $promo->description,
            'benefit_type' => $promo->benefit_type,
            'plan_code' => $promo->plan_code,
            'grant_days' => $promo->grant_days,
            'tokens_bonus' => (int) $promo->tokens_bonus,
            'entitled_sport' => $promo->entitled_sport,
            'is_active' => (bool) $promo->is_active,
            'starts_at' => optional($promo->starts_at)->toIso8601String(),
            'ends_at' => optional($promo->ends_at)->toIso8601String(),
            'daily_start_time' => $promo->daily_start_time,
            'daily_end_time' => $promo->daily_end_time,
            'days_of_week' => $promo->days_of_week,
            'timezone' => $promo->timezone,
            'max_redemptions_total' => $max,
            'max_redemptions_per_user' => (int) $promo->max_redemptions_per_user,
            'redemption_count' => (int) $promo->redemption_count,
            'redemptions_label' => $max ? ($promo->redemption_count . '/' . $max) : (string) $promo->redemption_count,
            'new_users_only' => (bool) $promo->new_users_only,
        ];
    }
}
