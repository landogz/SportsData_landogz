<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-quarter situational splits, one row per team/league/season/quarter.
 *
 * team_situational_records only ever held a single hardcoded quarter (the
 * q3_* columns), so the cards could show Q3 and nothing else. Keeping each
 * quarter as its own row means any window — a single quarter, Marc's rolling
 * Q1-Q2 / Q2-Q3 / Q3-Q4 pairs, or a whole half — is a SUM over a range
 * instead of another set of columns.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_quarter_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->unsignedTinyInteger('league');
            $table->string('season', 10);
            $table->unsignedTinyInteger('quarter');          // 1-4
            $table->string('game_range', 20)->nullable();    // e.g. "Games 7-9"
            $table->unsignedSmallInteger('games_counted')->default(0);

            foreach (['home', 'away', 'favs', 'dogs', 'picks'] as $bucket) {
                $table->unsignedSmallInteger($bucket.'_w')->default(0);
                $table->unsignedSmallInteger($bucket.'_l')->default(0);
            }

            $table->timestamps();

            $table->unique(['team_id', 'league', 'season', 'quarter'], 'tqr_team_league_season_quarter');
            $table->index(['league', 'season']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_quarter_records');
    }
};
