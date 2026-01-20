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
        $schedule->command('clear:old_records')->daily()->runInBackground();
        $schedule->command('cache:clear')->hourly()->runInBackground();
        $schedule->command('store:upcoming_events')->everyFiveMinutes()->runInBackground();
        $schedule->command('sunfl:test')->hourly()->everyFiveMinutes()->runInBackground();
        // $schedule->command('nba:fetch-games')->everyMinute()->withoutOverlapping()->runInBackground();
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
