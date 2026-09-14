<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The point up to which a team's counts are taken as given rather than derived.
 *
 * Hand edits used to last only until the next compute run, because the run
 * rebuilds every count from the games. Setting this column makes an edit the
 * new base: the run stops recomputing that team from zero and instead credits
 * only the games played after this date on top of what the row already holds.
 *
 * Null means the row has never been edited, so it is rebuilt from scratch as
 * before. `compute:situational-records --rebuild` ignores the column outright,
 * which is the way back when a role code is corrected for a game that sits
 * behind somebody's baseline.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            if (! Schema::hasColumn('team_situational_records', 'baseline_through')) {
                // datetime, not date: upcoming_events.game_date carries a time,
                // and comparing "2026-09-05 19:00:00" against a bare
                // "2026-09-05" reads as later, so the game sitting exactly on
                // the boundary was credited again on every run.
                $table->dateTime('baseline_through')->nullable()->after('is_manual');
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            if (Schema::hasColumn('team_situational_records', 'baseline_through')) {
                $table->dropColumn('baseline_through');
            }
        });
    }
};
