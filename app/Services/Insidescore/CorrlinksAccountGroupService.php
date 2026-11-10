<?php

namespace App\Services\Insidescore;

use App\Models\CorrlinksAccount;
use App\Models\InmateAccount;
use App\Repositories\Insidescore\CorrlinksAccountGroupRepository;
use Carbon\Carbon;

class CorrlinksAccountGroupService
{
    public function __construct(
        private CorrlinksAccountGroupRepository $repository
    ) {}

    /**
     * Inmate accounts are the primary payload. Each row carries primary + second
     * Corrlinks credentials so a locked primary can fail over to the second.
     *
     * @return array{inmate_count: int, inmate_accounts: array<int, array<string, mixed>>}
     */
    public function groupedAccounts(): array
    {
        $inmates = [];
        $seen = [];

        foreach ($this->repository->groupedWithActiveInmates() as $account) {
            foreach ($account->inmateAccounts as $inmate) {
                $id = (int) $inmate->id;
                if (isset($seen[$id])) {
                    continue;
                }
                $seen[$id] = true;
                $inmates[] = $this->mapInmate($inmate, $account);
            }
        }

        usort($inmates, static function (array $a, array $b): int {
            return strcasecmp((string) ($a['name'] ?? ''), (string) ($b['name'] ?? ''));
        });

        return [
            'inmate_count' => count($inmates),
            'inmate_accounts' => array_values($inmates),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapInmate(InmateAccount $inmate, CorrlinksAccount $primary): array
    {
        return [
            'id' => (int) $inmate->id,
            'name' => (string) $inmate->name,
            'inmate_id' => $inmate->inmate_id,
            'sub_options' => $inmate->sub_options,
            'sub_exp_date' => $inmate->sub_exp_date?->format('Y-m-d'),
            'status' => $this->inmateStatus($inmate->sub_exp_date),
            'facility' => $inmate->inmateFacility?->name,
            // Primary first; use second_corrlinks_account when primary is locked.
            'corrlinks_account' => $this->mapCorrlinksCredentials($primary),
            'second_corrlinks_account' => $this->mapCorrlinksCredentials($inmate->secondCorrlinksAccount),
        ];
    }

    /**
     * @return array{email: ?string, gmail: ?string, corrlinks_email: ?string, password: ?string, google_password: ?string}|null
     */
    private function mapCorrlinksCredentials(?CorrlinksAccount $account): ?array
    {
        if (! $account) {
            return null;
        }

        $email = trim((string) $account->username);
        $password = (string) ($account->getAttributes()['password'] ?? '');
        $googlePassword = (string) ($account->getAttributes()['google_password'] ?? '');

        if ($email === '' && $password === '' && $googlePassword === '') {
            return null;
        }

        return [
            'email' => $email !== '' ? $email : null,
            'gmail' => $email !== '' ? $email : null,
            'corrlinks_email' => $email !== '' ? $email : null,
            'password' => $password !== '' ? $password : null,
            'google_password' => $googlePassword !== '' ? $googlePassword : null,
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
