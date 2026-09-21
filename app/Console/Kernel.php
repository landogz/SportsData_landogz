<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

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
    Commands\Twominutes4dGradeCommand::class,
    Commands\Twominutes4dBackfillWeeksCommand::class,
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
        // The odds pipeline, in order.
        //
        // Everything after the sync reads what the sync writes. These used to
        // be five separate everyFiveMinutes entries, which fire in the same
        // minute and run in parallel - so the four readers saw the previous
        // tick's rows and a finished game took two cycles to reach the cards.
        // A comment claimed they followed the sync; nothing made them.
        //
        // Run sequentially instead. The whole pipeline should take seconds,
        // and cron starts a fresh schedule:run each minute, so holding this
        // slot does not delay anything else.
        //
        // One command failing does not stop the rest: the sync talks to an
        // external feed and can fail on its own, and the readers still have
        // the previous sync's rows to work from.
        $schedule->call(function () {
            foreach ([
                'store:upcoming_events',
                'compute:revenge-flags',
                'compute:situational-records',
                'compute:quarter-records',
                'compute:header-wings',
            ] as $command) {
                try {
                    Artisan::call($command);
                } catch (\Throwable $e) {
                    Log::error("Odds pipeline: {$command} failed", ['error' => $e->getMessage()]);
                }
            }
            // Bounded to recent games: without --days this graded the whole
            // season every tick, which is what made the run take minutes and
            // what filled the binlog (see Twominutes4dGradingService).
            $gradeDays = (int) config('twominutes_4d.grade_window_days', 10);
            foreach (['cfb', 'nfl'] as $sport) {
                try {
                    Artisan::call('twominutes4d:grade', ['sport' => $sport, '--days' => $gradeDays]);
                } catch (\Throwable $e) {
                    Log::error("Odds pipeline: twominutes4d:grade {$sport} failed", ['error' => $e->getMessage()]);
                }
            }
        })->everyFiveMinutes()
          ->name('odds-pipeline');
        // Deliberately no withoutOverlapping(): that takes a cache lock, and
        // this app's cache is the file store under storage/, which the deploy
        // user cannot always write - cache:clear fails there. A lock that
        // cannot be taken would stop the pipeline running at all, which is a
        // far worse failure than the overlap it guards against. The run should
        // take seconds against a five-minute interval. Note twominutes4d:grade
        // is a read-modify-write, not an upsert, so an overlap is not entirely
        // harmless - it is just bounded now that a tick only touches rows
        // whose grades changed.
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

        // Four Core calendar-year reset (1/1–12/31 ET). Archives prior live
        // season and opens the clock year at 0-0 without waiting on traffic.
        $schedule->command('fourcore:ensure-calendar-season')
            ->dailyAt('00:05')
            ->timezone('America/New_York')
            ->runInBackground();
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
