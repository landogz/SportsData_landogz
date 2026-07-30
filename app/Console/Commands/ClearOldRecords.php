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

        // Daily sports (MLB=5, NHL=7, WNBA=8): free up recycled rot numbers
        // by deleting FINAL games from before today so the upsert can insert
        // today's games on the same rot without colliding with stale rows.
        $this->clearFinishedDailyGames();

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

    /**
     * Delete finished games from daily sports (MLB, NHL, WNBA) whose
     * event_datetime_input is before today. These leagues recycle rot
     * numbers daily, so stale rows block the upsert from inserting
     * today's games on the same rot.
     */
    protected function clearFinishedDailyGames()
    {
        $yesterdayStart = Carbon::now('America/New_York')->subDay()->startOfDay();
        $dailyLeagues = [5, 7, 8]; // MLB, NHL, WNBA

        // Delete finished games from 2+ days ago (keeps yesterday for the "Yesterday" tab)
        $staleEventIds = Odds::whereIn('league_id', $dailyLeagues)
            ->whereRaw("STR_TO_DATE(event_datetime_input, '%Y-%m-%d %H:%i:%s') < ?", [$yesterdayStart])
            ->distinct()
            ->pluck('event_id');

        if ($staleEventIds->isEmpty()) {
            return;
        }

        // Only delete events that are actually FINAL (have a score with period=FINAL)
        $finalEventIds = Scores::whereIn('event_id', $staleEventIds)
            ->where('period', 'FINAL')
            ->pluck('event_id');

        if ($finalEventIds->isEmpty()) {
            return;
        }

        $count = $finalEventIds->count();
        LastHour::whereIn('event_id', $finalEventIds)->delete();
        Odds::whereIn('event_id', $finalEventIds)->delete();
        OpenOdds::whereIn('event_id', $finalEventIds)->delete();
        Scores::whereIn('event_id', $finalEventIds)->delete();

        $this->info("🧹 Cleared {$count} finished daily-sport events (MLB/NHL/WNBA) older than yesterday.");
    }
}
