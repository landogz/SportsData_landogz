<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSportsBookTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sports_book', function (Blueprint $table) {
            $table->id();
            $table->integer('sportsbook_id')->nullable();
            $table->string('name')->nullable();
            $table->string('abbreviation_one')->nullable();
            $table->string('abbreviation_two')->nullable();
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
        Schema::dropIfExists('sports_book');
    }
}
