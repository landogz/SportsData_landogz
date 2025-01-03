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
        $schedule->command('scores:storescore')->everyMinute()->runInBackground();
        $schedule->command('cache:clear')->hourly()->runInBackground();
        $schedule->command('fetch:scores')
        ->everyEightMinutes() // Run every 8 minutes
        ->timezone('America/New_York') // Set the time zone to New York
        ->between('9:00', '3:00'); // Specify the active hours (9 AM to 3 AM)

        //test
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
