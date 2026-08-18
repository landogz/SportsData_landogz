<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
 protected $commands = [
    Commands\StoreOddsDetails::class,
    Commands\ClearOldRecords::class,
    Commands\StoreUpcomingEvents::class,
    Commands\TestSUNFL::class,
    Commands\MlbScrapeSchedule::class,
    Commands\MlbUpdateResults::class,
    Commands\MlbQualify::class,
    Commands\MlbSyncDonbest::class,
    Commands\MlbSyncOddsTableLines::class,
    // Commands\NbaFetchGames::class,
];
    //dsfsdfs
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('oddsscores:store')->everyMinute()->runInBackground();
        $schedule->command('clear:old_records')->twiceDaily(4, 10)->runInBackground();
        $schedule->command('cache:clear')->hourly()->runInBackground();
        $schedule->command('store:upcoming_events')->everyFiveMinutes()->runInBackground();
        $schedule->command('compute:revenge-flags')->everyFiveMinutes()->runInBackground();
        $schedule->command('compute:situational-records')->everyFiveMinutes()->runInBackground();
        // Both read played games, so they follow store:upcoming_events.
        $schedule->command('compute:quarter-records')->everyFiveMinutes()->runInBackground();
        $schedule->command('compute:header-wings')->everyFiveMinutes()->runInBackground();
        $schedule->command('sunfl:test')->hourly()->everyFiveMinutes()->runInBackground();
        $schedule->command('nba:fetch-games')->everyMinute()->withoutOverlapping()->runInBackground();

        // MLB 2026 pipeline
        $schedule->command('mlb:update-results')->dailyAt('06:00')->runInBackground();
        // Persist qualifiers to mlb_qualifiers for today’s board (non-final games only, automatic refresh)
        $schedule->command('mlb:qualify')
            ->everyTenMinutes()
            ->withoutOverlapping(8)
            ->runInBackground();
        // One full pass on the previous calendar day (including finals) for history, Y’Day, admin
        $schedule->command('mlb:qualify', ['--yesterday' => true])
            ->dailyAt('10:00')
            ->withoutOverlapping(60)
            ->runInBackground();
        $schedule->command('mlb:update-results')
            ->everyFiveMinutes()
            ->between('19:00', '02:00')
            ->runInBackground();
        $schedule->command('mlb:sync-donbest')
            ->everyFifteenMinutes()
            ->runInBackground();
        $schedule->command('mlb:sync-odds-table-lines')
            ->everyTenMinutes()
            ->runInBackground();
        //testsss
        //
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
