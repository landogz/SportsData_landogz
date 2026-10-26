<?php

namespace App\Services\Insidescore;

use App\Models\InmateAccount;
use App\Repositories\Insidescore\CorrlinksAccountGroupRepository;
use Carbon\Carbon;

class CorrlinksAccountGroupService
{
    public function __construct(
        private CorrlinksAccountGroupRepository $repository
    ) {}

    /**
     * @return array{groups: array<string, array{inmate_count: int, inmate_accounts: array<int, array<string, mixed>>}>}
     */
    public function groupedAccounts(): array
    {
        $groups = [];

        foreach ($this->repository->groupedWithActiveInmates() as $account) {
            $username = (string) $account->username;
            $inmates = $account->inmateAccounts
                ->map(fn (InmateAccount $inmate) => $this->mapInmate($inmate, $username))
                ->values()
                ->all();

            if ($inmates === []) {
                continue;
            }

            $groups[$username] = [
                'inmate_count' => count($inmates),
                'inmate_accounts' => $inmates,
            ];
        }

        return ['groups' => $groups];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapInmate(InmateAccount $inmate, string $corrlinksUsername): array
    {
        return [
            'id' => (int) $inmate->id,
            'name' => (string) $inmate->name,
            'inmate_id' => $inmate->inmate_id,
            'sub_options' => $inmate->sub_options,
            'sub_exp_date' => $inmate->sub_exp_date?->format('Y-m-d'),
            'status' => $this->inmateStatus($inmate->sub_exp_date),
            'facility' => $inmate->inmateFacility?->name,
            'corrlinks_account' => $corrlinksUsername !== '' ? $corrlinksUsername : null,
            'second_corrlinks_account' => $inmate->secondCorrlinksAccount?->username,
        ];
    }

    private function inmateStatus(?Carbon $subExp): string
    {
        if (! $subExp) {
            return 'none';
        }

        if (! $subExp->isFuture()) {
            return 'expired';
        }

        if ($subExp->lte(now()->addDays(7))) {
            return 'soon';
        }

        return 'active';
    }
}
