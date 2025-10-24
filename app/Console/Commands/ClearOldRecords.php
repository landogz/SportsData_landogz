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
    protected $description = 'Deletes old records based on event or creation date.';

    public function handle()
    {
        $threeDaysAgo = Carbon::now()->subDays(3);
        $sevenDaysAgo = Carbon::now()->subDays(7);

        // ✅ Step 1: Find event_ids in Odds that are old
        $eventIdsToDelete = Odds::where(function ($query) use ($threeDaysAgo, $sevenDaysAgo) {
                $query->where(function ($q) use ($sevenDaysAgo) {
                    $q->whereIn('league_id', [1, 2])
                      ->whereRaw("STR_TO_DATE(event_datetime_input, '%Y-%m-%d %H:%i:%s') < ?", [$sevenDaysAgo]);
                })
                ->orWhere(function ($q) use ($threeDaysAgo) {
                    $q->whereNotIn('league_id', [1, 2])
                      ->whereRaw("STR_TO_DATE(event_datetime_input, '%Y-%m-%d %H:%i:%s') < ?", [$threeDaysAgo]);
                });
            })
            ->distinct()
            ->pluck('event_id');

        // ✅ Step 2: Delete from LastHour first (related to old Odds)
        if ($eventIdsToDelete->isNotEmpty()) {
            LastHour::whereIn('event_id', $eventIdsToDelete)->delete();
        }

        // ✅ Step 3: Apply deletion rules per table
        $tables = [Odds::class, OpenOdds::class, Scores::class];

        foreach ($tables as $table) {
            $table::where(function ($query) use ($threeDaysAgo, $sevenDaysAgo, $table) {
                if (in_array($table, [Odds::class, OpenOdds::class])) {
                    // event_datetime_input (VARCHAR)
                    $query->where(function ($q) use ($sevenDaysAgo) {
                        $q->whereIn('league_id', [1, 2])
                          ->whereRaw("STR_TO_DATE(event_datetime_input, '%Y-%m-%d %H:%i:%s') < ?", [$sevenDaysAgo]);
                    })
                    ->orWhere(function ($q) use ($threeDaysAgo) {
                        $q->whereNotIn('league_id', [1, 2])
                          ->whereRaw("STR_TO_DATE(event_datetime_input, '%Y-%m-%d %H:%i:%s') < ?", [$threeDaysAgo]);
                    });
                } else {
                    // created_at (DATETIME)
                    $query->where(function ($q) use ($sevenDaysAgo) {
                        $q->whereIn('league_id', [1, 2])
                          ->where('created_at', '<', $sevenDaysAgo);
                    })
                    ->orWhere(function ($q) use ($threeDaysAgo) {
                        $q->whereNotIn('league_id', [1, 2])
                          ->where('created_at', '<', $threeDaysAgo);
                    });
                }
            })->delete();
        }

        $this->info('✅ Old records deleted from Odds, OpenOdds, Scores, and LastHour successfully.');
    }
}
