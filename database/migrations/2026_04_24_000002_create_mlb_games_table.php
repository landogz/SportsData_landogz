<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMlbGamesTable extends Migration
{
    public function up()
    {
        Schema::create('mlb_games', function (Blueprint $table) {
            $table->id();
            $table->string('event_id', 50)->nullable();
            $table->date('game_date');
            $table->time('game_time')->nullable();
            $table->string('home_team_id', 10);
            $table->string('away_team_id', 10);
            $table->unsignedTinyInteger('game_number_in_series')->nullable();
            $table->string('series_id', 20)->nullable();
            $table->integer('moneyline_home')->nullable();
            $table->integer('moneyline_away')->nullable();
            $table->tinyInteger('score_home')->nullable();
            $table->tinyInteger('score_away')->nullable();
            $table->enum('result_home', ['W','L','P'])->nullable();
            $table->enum('result_away', ['W','L','P'])->nullable();
            $table->boolean('is_final')->default(false);
            $table->unsignedTinyInteger('day_of_week')->nullable();
            $table->timestamps();

            $table->index('event_id', 'idx_event_id');
            $table->index('game_date', 'idx_game_date');
            $table->index('home_team_id', 'idx_home_team');
            $table->index('away_team_id', 'idx_away_team');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mlb_games');
    }
}
