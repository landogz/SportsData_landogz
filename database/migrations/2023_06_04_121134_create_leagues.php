<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeagues extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leagues', function (Blueprint $table) {
            $table->id();
            $table->integer('league_id')->nullable();
            $table->string('league_name')->nullable();
            $table->string('league_abbreviation')->nullable();
            $table->string('league_information')->nullable();
            $table->integer('sport_id')->nullable();
            $table->string('sport_name')->nullable();
            $table->string('sport_abbreviation')->nullable();
            $table->string('logo_one')->nullable();
            $table->string('logo_two')->nullable();
            $table->string('logo_three')->nullable();
            $table->string('logo_four')->nullable();
            $table->string('logo_five')->nullable();
            $table->tinyInteger('active')->default(0);
            $table->tinyInteger('active')->default(0);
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
        Schema::dropIfExists('leagues');
    }
}
