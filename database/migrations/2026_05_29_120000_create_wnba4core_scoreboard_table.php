<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWnba4coreScoreboardTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('wnba4core_scoreboard')) {
            return;
        }

        Schema::create('wnba4core_scoreboard', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('season_year')->unique();
            $table->unsignedInteger('wins')->default(0);
            $table->unsignedInteger('losses')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('wnba4core_scoreboard');
    }
}
