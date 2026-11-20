<?php

namespace App\Console\Commands;

use App\Services\Insidescore\InmateExchangeAllService;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Nightly Inmate Exchange All TXT for generation history.
 * Scheduled 2:00 AM ET (first pass) and 3:30 AM ET (refresh for late finals).
 * Both sit inside the 1–6 AM window, so yesterday is prepended.
 */
class InmateExchangeGenerateAllCommand extends Command
{
    protected $signature = 'insidescore:inmate-exchange-all
                            {--date= : Y-m-d in America/New_York (default: today ET)}';

    protected $description = 'Generate Inmate Exchange All TXT (finals only) and save date + file for history';

    public function handle(InmateExchangeAllService $service): int
    {
        $dateOpt = trim((string) $this->option('date'));
        $date = $dateOpt !== ''
            ? Carbon::parse($dateOpt, 'America/New_York')->toDateString()
            : Carbon::now('America/New_York')->toDateString();

        $result = $service->generate($date);

        $this->info(sprintf(
            'Inmate Exchange All · date=%s · dates=%s · early_morning=%s · evening_tomorrow=%s · empty=%s · file=%s',
            $result['date'],
            implode(',', $result['dates']),
            $result['early_morning_window'] ? 'yes' : 'no',
            ! empty($result['evening_tomorrow_window']) ? 'yes' : 'no',
            $result['empty'] ? 'yes' : 'no',
            $result['file']
        ));

        if ($result['empty']) {
            $this->warn('Generated empty All file (no game rows for selected dates).');
        }

        return self::SUCCESS;
    }
}
