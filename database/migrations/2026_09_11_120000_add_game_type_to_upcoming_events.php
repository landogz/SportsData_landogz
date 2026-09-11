<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A label for games that are on the schedule but must not feed the margin
 * (situational) records — NFL preseason above all.
 *
 * NFL preseason games carry real W/L results, so the compute counted them and
 * poisoned the rolling ATS/SU/OU numbers. They are worth keeping (same match-ups
 * come round next year), so rather than delete them we tag them 'NFLx' here and
 * let both the compute and the touchdown pages skip anything tagged.
 *
 * The column lives outside StoreUpcomingEvents' UPDATE_COLUMNS on purpose: the
 * odds/scores feed never writes it, so a tag set by hand survives every sync.
 * Null means an ordinary game, counted and displayed as before.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('upcoming_events', function (Blueprint $table) {
            if (! Schema::hasColumn('upcoming_events', 'game_type')) {
                $table->string('game_type', 16)->nullable()->after('season');
            }
        });
    }

    public function down(): void
    {
        Schema::table('upcoming_events', function (Blueprint $table) {
            if (Schema::hasColumn('upcoming_events', 'game_type')) {
                $table->dropColumn('game_type');
            }
        });
    }
};
