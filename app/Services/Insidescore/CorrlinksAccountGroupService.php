<?php

namespace App\Services\Insidescore;

use App\Models\CorrlinksAccount;
use App\Models\InmateAccount;
use App\Repositories\Insidescore\CorrlinksAccountGroupRepository;
use Carbon\Carbon;

class CorrlinksAccountGroupService
{
    public function __construct(
        private CorrlinksAccountGroupRepository $repository,
        private InmateExchangeExportService $exchangeExport
    ) {}

    /**
     * Inmate accounts are the primary payload. Each row carries primary + second
     * Corrlinks credentials and Inmate Exchange TXT file paths (split at 12,750 chars).
     *
     * @return array{
     *   inmate_count: int,
     *   exchange_date: string,
     *   exchange_directory: string,
     *   exchange_directory_url: string,
     *   inmate_accounts: array<int, array<string, mixed>>
     * }
     */
    public function groupedAccounts(?string $date = null): array
    {
        $now = Carbon::now('America/New_York');
        $requested = Carbon::parse(
            $date ?: $now->toDateString(),
            'America/New_York'
        )->toDateString();
        $today = $now->copy()->startOfDay()->toDateString();

        $this->exchangeExport->resetCache();
        $exportDates = $this->exchangeExport->resolveExportDates($requested, $now);
        $earlyMorning = $this->exchangeExport->isEarlyMorningWindow($now) && $requested === $today;
        $eveningTomorrow = $this->exchangeExport->isEveningTomorrowWindow($now) && $requested === $today;
        // 5:30–6:30 PM ET: only tomorrow’s slate (folder + every inmate export).
        $exchangeDate = $eveningTomorrow
            ? ($exportDates[0] ?? $now->copy()->startOfDay()->addDay()->toDateString())
            : $requested;
        $inmateExportDate = $eveningTomorrow ? $exchangeDate : $requested;
        $morningWeeklyWindow = $this->exchangeExport->isMorningWeeklyWindow($now);
        // 7 AM–2 PM ET: generate shared CFB weekly file(s) for Corrlinks senders.
        $cfbWeekly = $this->exchangeExport->exportCfbWeeklyForCorrlinks();

        $inmates = [];
        $seen = [];
        $directory = 'storage/insidescore/inmate-exchange/'.$exchangeDate;
        $directoryUrl = asset('storage/insidescore/inmate-exchange/'.$exchangeDate);

        foreach ($this->repository->groupedWithActiveInmates() as $account) {
            foreach ($account->inmateAccounts as $inmate) {
                $id = (int) $inmate->id;
                if (isset($seen[$id])) {
                    continue;
                }
                $seen[$id] = true;
                $inmates[] = $this->mapInmate($inmate, $account, $inmateExportDate, $cfbWeekly);
            }
        }

        usort($inmates, static function (array $a, array $b): int {
            return strcasecmp((string) ($a['name'] ?? ''), (string) ($b['name'] ?? ''));
        });

        return [
            'inmate_count' => count($inmates),
            'exchange_date' => $exchangeDate,
            'exchange_dates' => $exportDates,
            'early_morning_window' => $earlyMorning,
            'evening_tomorrow_window' => $eveningTomorrow,
            'nfl_weekly_append_window' => $morningWeeklyWindow,
            'morning_weekly_window' => $morningWeeklyWindow,
            'nfl_weekly_append_char_limit' => InmateExchangeExportService::NFL_WEEKLY_APPEND_CHAR_LIMIT,
            'cfb_weekly' => $cfbWeekly,
            'exchange_directory' => $directory,
            'exchange_directory_url' => $directoryUrl,
            'inmate_accounts' => array_values($inmates),
        ];
    }

    /**
     * @param  array<string, mixed>|null  $cfbWeekly
     * @return array<string, mixed>
     */
    private function mapInmate(InmateAccount $inmate, CorrlinksAccount $primary, string $date, ?array $cfbWeekly = null): array
    {
        $exchange = $this->exchangeExport->exportForInmate($inmate, $date);
        $leagues = $exchange['leagues'] ?? [];
        // Attach CFB weekly file only for inmates subscribed to CFB/NCAAFB.
        $exchange['cfb_weekly'] = (
            is_array($cfbWeekly)
            && in_array('NCAAFB', $leagues, true)
        ) ? $cfbWeekly : null;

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
            'inmate_exchange' => $exchange,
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
