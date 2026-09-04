<?php

namespace App\Services\MemberPromo;

use App\Repositories\MemberPromo\MemberPromoRepository;
use InvalidArgumentException;

class MemberPromoService
{
    public function __construct(
        private MemberPromoRepository $repository
    ) {}

    /**
     * @param  array<string, mixed>  $params
     */
    public function datatable(array $params): array
    {
        return $this->repository->datatable($params);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input, ?int $actorId = null): array
    {
        $promo = $this->repository->create($this->normalize($input, $actorId));

        return $this->repository->transform($promo);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    public function update(string $uuid, array $input): array
    {
        $promo = $this->repository->findByUuid($uuid);
        if (! $promo) {
            throw new InvalidArgumentException('Promo not found.');
        }
        $updated = $this->repository->update($promo, $this->normalize($input, $promo->created_by));

        return $this->repository->transform($updated);
    }

    public function destroy(string $uuid): void
    {
        $promo = $this->repository->findByUuid($uuid);
        if (! $promo) {
            throw new InvalidArgumentException('Promo not found.');
        }
        $this->repository->delete($promo);
    }

    /**
     * @return array<string, mixed>
     */
    public function show(string $uuid): array
    {
        $promo = $this->repository->findByUuid($uuid);
        if (! $promo) {
            throw new InvalidArgumentException('Promo not found.');
        }

        return $this->repository->transform($promo);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function normalize(array $input, ?int $actorId): array
    {
        return [
            'code' => $input['code'] ?? '',
            'label' => $input['label'] ?? '',
            'description' => $input['description'] ?? null,
            'benefit_type' => $input['benefit_type'] ?? 'subscription',
            'plan_code' => $input['plan_code'] ?? null,
            'grant_days' => isset($input['grant_days']) ? (int) $input['grant_days'] : null,
            'tokens_bonus' => (int) ($input['tokens_bonus'] ?? 0),
            'entitled_sport' => $input['entitled_sport'] ?? null,
            'is_active' => filter_var($input['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN),
            'starts_at' => $input['starts_at'] ?? null,
            'ends_at' => $input['ends_at'] ?? null,
            'daily_start_time' => $input['daily_start_time'] ?? null,
            'daily_end_time' => $input['daily_end_time'] ?? null,
            'days_of_week' => $input['days_of_week'] ?? null,
            'timezone' => $input['timezone'] ?? config('app.timezone', 'America/New_York'),
            'max_redemptions_total' => isset($input['max_redemptions_total']) && $input['max_redemptions_total'] !== ''
                ? (int) $input['max_redemptions_total']
                : null,
            'max_redemptions_per_user' => (int) ($input['max_redemptions_per_user'] ?? 1),
            'new_users_only' => filter_var($input['new_users_only'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'created_by' => $actorId,
        ];
    }
}
