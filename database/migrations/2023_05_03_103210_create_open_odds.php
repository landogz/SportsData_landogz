<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpenOdds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('open_odds', function (Blueprint $table) {
            $table->id();
            $table->integer('sport_id')->nullable();
            $table->string('sport_name')->nullable();
            $table->integer('league_id')->nullable();
            $table->string('league_name')->nullable();
            $table->bigInteger('event_id')->nullable();
            $table->string('event_date', 255)->nullable();
            $table->string('rot_team', 255)->nullable();
            $table->string('game', 255)->nullable();
            $table->string('game_price', 255)->nullable();
            $table->string('game_head', 255)->nullable();
            $table->string('ov_un', 255)->nullable();
            $table->string('ov_un_price', 255)->nullable();
            $table->string('ov_un_head', 255)->nullable();
            $table->string('first_half_game', 255)->nullable();
            $table->string('first_half_game_price', 255)->nullable();
            $table->string('first_half_game_head', 255)->nullable();
            $table->string('first_half_ov_un', 255)->nullable();
            $table->string('first_half_ov_un_price', 255)->nullable();
            $table->string('first_half_ov_un_head', 255)->nullable();
            $table->string('first_half_money_line', 255)->nullable();
            $table->string('money_line', 255)->nullable();
            $table->string('money_line_head', 255)->nullable();
            $table->string('draw', 255)->nullable();
            $table->string('total', 255)->nullable();
            $table->string('match', 255)->nullable();
            $table->string('strokes', 255)->nullable();
            $table->string('to_win', 255)->nullable();
            $table->string('matchup', 255)->nullable();
            $table->string('rounds', 255)->nullable();
            $table->string('rounds_price', 255)->nullable();
            $table->string('pitcher_full_name', 255)->nullable();
            $table->string('pitcher_id', 255)->nullable();
            $table->string('pitcher_hand', 255)->nullable();
            $table->string('pitcher_name', 255)->nullable();
            $table->string('rot', 255)->nullable();
            $table->string('event_datetime_input', 255)->nullable();
            $table->string('team_id', 255)->nullable();
            $table->string('team_name', 255)->nullable();
            $table->string('side', 255)->nullable();
            $table->string('time_input', 255)->nullable();
            $table->string('time_formatted', 255)->nullable();
            $table->string('period', 255)->nullable();
            $table->string('period_id', 255)->nullable();
            $table->string('type', 255)->nullable();
            $table->string('sportsbook', 255)->nullable();
            $table->string('no_line', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('open_odds');
    }
}
