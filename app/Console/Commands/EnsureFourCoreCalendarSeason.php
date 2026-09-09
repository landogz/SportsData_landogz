<?php

namespace App\Console\Commands;

use App\Services\FourCore\FourCoreService;
use Illuminate\Console\Command;

/**
 * Keep the live Four Core bucket on the current America/New_York calendar year.
 *
 * Safety net for year-end: archives a prior live season and opens the clock
 * year at 0-0 so Results Center does not wait on the first homepage hit.
 */
class EnsureFourCoreCalendarSeason extends Command
{
    protected $signature = 'fourcore:ensure-calendar-season';

    protected $description = 'Ensure Four Core live season matches the current ET calendar year.';

    public function handle(FourCoreService $fourCore): int
    {
        $before = $fourCore->activeSeason();
        $season = $fourCore->ensureCurrentCalendarSeason();
        $after = $fourCore->activeSeason();

        $this->info("Four Core calendar season: {$season} (live was {$before}, live now {$after}).");

        return self::SUCCESS;
    }
}
