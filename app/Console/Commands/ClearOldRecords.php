<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Odds;
use App\Models\OpenOdds;
use App\Models\Scores;
use App\Models\LastHour;
use Carbon\Carbon;

class ClearOldRecords extends Command
{
    protected $signature = 'clear:old_records';
    protected $description = 'Deletes old records based on league type and age';

    public function handle()
    {
        // 🗓 Define date thresholds
        $threeDaysAgo = Carbon::now()->subDays(3);
        $oneYearAgo = Carbon::now()->subYear();

        // 🏈 League IDs 1 & 2 will keep 1 year of data
        $specialLeagues = [1, 2];

        // 🔍 Common filter closure
        $dateFilter = function ($query) use ($specialLeagues, $threeDaysAgo, $oneYearAgo) {
            $query->where(function ($q) use ($specialLeagues, $oneYearAgo) {
                $q->whereIn('league_id', $specialLeagues)
                  ->where('created_at', '<', $oneYearAgo);
            })
            ->orWhere(function ($q) use ($specialLeagues, $threeDaysAgo) {
                $q->whereNotIn('league_id', $specialLeagues)
                  ->where('created_at', '<', $threeDaysAgo);
            });
        };

        // 🧹 Step 1: Identify event IDs to delete from LastHour
        $eventIdsToDelete = Odds::where($dateFilter)
            ->distinct()
            ->pluck('event_id');

        // 🧹 Step 2: Delete from LastHour first
        LastHour::whereIn('event_id', $eventIdsToDelete)->delete();

        // 🧹 Step 3: Delete from other tables
        $tables = [Odds::class, OpenOdds::class, Scores::class];

        foreach ($tables as $table) {
            $deleted = $table::where($dateFilter)->delete();
            $this->info($table . " — deleted {$deleted} records.");
        }

        $this->info('✅ Old records cleanup completed successfully.');
    }
}
