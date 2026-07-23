<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes needed by StoreUpcomingEvents (store:upcoming_events):
 *
 *  - odds.event_id: the command self-joins odds on event_id (to find the
 *    opponent) and joins scores on event_id. Without this index MySQL does a
 *    full table scan on both sides (EXPLAIN: type=ALL, key=NULL).
 *
 *  - upcoming_events (event_id, team_id): the natural key the command writes
 *    against. A unique index lets the command batch-upsert instead of running
 *    a SELECT + UPDATE/INSERT per row, and prevents duplicate pairs.
 */
class AddIndexesForUpcomingEventsSync extends Migration
{
    public function up()
    {
        if (! $this->hasIndex('odds', 'odds_event_id_index')) {
            Schema::table('odds', function (Blueprint $table) {
                $table->index('event_id', 'odds_event_id_index');
            });
        }

        // Guard: a unique index cannot be created while duplicate pairs exist.
        $duplicates = DB::table('upcoming_events')
            ->select('event_id', 'team_id', DB::raw('COUNT(*) AS c'))
            ->whereNotNull('event_id')
            ->whereNotNull('team_id')
            ->groupBy('event_id', 'team_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            // Keep the newest row for the pair, drop the rest.
            $keepId = DB::table('upcoming_events')
                ->where('event_id', $duplicate->event_id)
                ->where('team_id', $duplicate->team_id)
                ->max('id');

            DB::table('upcoming_events')
                ->where('event_id', $duplicate->event_id)
                ->where('team_id', $duplicate->team_id)
                ->where('id', '<>', $keepId)
                ->delete();
        }

        if (! $this->hasIndex('upcoming_events', 'upcoming_events_event_team_unique')) {
            Schema::table('upcoming_events', function (Blueprint $table) {
                $table->unique(['event_id', 'team_id'], 'upcoming_events_event_team_unique');
            });
        }
    }

    public function down()
    {
        if ($this->hasIndex('upcoming_events', 'upcoming_events_event_team_unique')) {
            Schema::table('upcoming_events', function (Blueprint $table) {
                $table->dropUnique('upcoming_events_event_team_unique');
            });
        }

        if ($this->hasIndex('odds', 'odds_event_id_index')) {
            Schema::table('odds', function (Blueprint $table) {
                $table->dropIndex('odds_event_id_index');
            });
        }
    }

    private function hasIndex(string $table, string $index): bool
    {
        return count(DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$index])) > 0;
    }
}
