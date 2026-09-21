<?php

namespace App\Console\Commands;

use App\Services\Twominutes4d\Twominutes4dGradingService;
use Illuminate\Console\Command;

class Twominutes4dGradeCommand extends Command
{
    protected $signature = 'twominutes4d:grade
        {sport : cfb or nfl}
        {--week= : Sport week index (Tue–Mon)}
        {--date= : Optional single game date Y-m-d}
        {--days= : Only rows whose game_date is within the last N days (the scheduler uses this)}';

    protected $description = 'Grade twominutes_4d_records from upcoming_events (SU / ATS / OU)';

    public function handle(Twominutes4dGradingService $grading): int
    {
        $sport = strtolower(trim((string) $this->argument('sport')));
        $week = $this->option('week');
        $date = $this->option('date');
        $days = $this->option('days');

        $result = $grading->gradeSportWeek(
            $sport,
            $week !== null && $week !== '' ? (int) $week : null,
            $date !== null && $date !== '' ? (string) $date : null,
            $days !== null && $days !== '' ? (int) $days : null
        );

        $this->info(sprintf(
            'Graded %d · unchanged %d · skipped %d · discarded xx-3 %d',
            $result['graded'],
            $result['unchanged'],
            $result['skipped'],
            $result['discarded']
        ));

        foreach ($result['errors'] as $err) {
            $this->warn($err);
        }

        return self::SUCCESS;
    }
}
