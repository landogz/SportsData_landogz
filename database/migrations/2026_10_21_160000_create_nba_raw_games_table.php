<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marc's NBA game log, as exported from his 4D [NBA_Games] file.
 *
 * This is the history the 4 Core board has never had. The odds feed is a
 * rolling window - it drops games as they age - so without a table like this
 * nothing survives more than a few weeks.
 *
 * team_id holds teams.team_id (311-339), matching upcoming_events and
 * team_situational_records. It is NOT teams.id, which is what nba4s uses;
 * those two id spaces overlap and confusing them is what filed Brooklyn's
 * games under a college basketball team - see the nba:fetch-games fix.
 *
 * site and line are nullable because his first export left them out. Without
 * them there is no Home / Away record and no Favs / Dogs record, so the four
 * columns the board wants stay empty until a later export fills these in.
 * Everything else - SU, the over/under and the revenge codes - is here now.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nba_raw_games', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('team_id');            // teams.team_id
            $table->string('season', 10);                  // Oct-Jun lands in the opening year
            $table->date('game_date');
            $table->string('foe_name', 64);                // as Marc writes it
            $table->unsignedInteger('foe_team_id')->nullable();

            $table->smallInteger('team_score')->default(0);
            $table->smallInteger('foe_score')->default(0);

            $table->string('su', 4)->nullable();           // W / L / Z
            $table->string('ats', 4)->nullable();          // W / L / T / WX / LX / Z
            $table->decimal('ou_line', 6, 1)->nullable();
            $table->string('ou_ats', 4)->nullable();       // O / U / T / Z
            $table->string('rvng', 8)->nullable();

            // Awaiting a later export; the 4 Core needs both.
            $table->string('site', 8)->nullable();
            $table->decimal('line', 6, 1)->nullable();

            $table->boolean('played')->default(false);
            $table->timestamps();

            $table->unique(['team_id', 'game_date', 'foe_name'], 'nba_raw_games_unique');
            $table->index(['season', 'game_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nba_raw_games');
    }
};
