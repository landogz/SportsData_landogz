<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->integer('league_id')->nullable();
            $table->bigInteger('event_id')->nullable();
            $table->string('away_rot', 255)->nullable();
            $table->string('home_rot', 255)->nullable();
            $table->string('away_score', 255)->nullable();
            $table->string('home_score', 255)->nullable();
            $table->string('away_score_ext', 255)->nullable();
            $table->string('home_score_ext', 255)->nullable();
            $table->string('description', 255)->nullable();
            $table->string('time', 255)->nullable();
            $table->string('period', 255)->nullable();
            $table->string('period_id')->nullable();
            $table->text('period_summary')->nullable();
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
        Schema::dropIfExists('scores');
    }
}
