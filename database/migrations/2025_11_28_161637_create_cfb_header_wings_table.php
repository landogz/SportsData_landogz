<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCfbHeaderWingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cfb_header_wings', function (Blueprint $table) {
            $table->id();
            $table->string('category_name'); // First Four, Knockin On The Door, Best Of the Rest, etc.
            $table->string('season_type')->default('regseason'); // regseason or playoffs
            $table->string('year')->default('2025'); // e.g., 2025
            
            // Favs section
            $table->string('favs')->default('0-0');
            $table->string('h_favs')->default('0-0');
            $table->string('dd_hf')->default('0-0'); // DD HF
            $table->string('h_dogs')->default('0-0');
            
            // Overall stats
            $table->string('su')->default('0-0'); // Straight Up
            $table->string('ats')->default('0-0'); // Against The Spread
            $table->string('ou')->default('0-0'); // Over/Under
            
            // Dogs section
            $table->string('dogs')->default('0-0');
            $table->string('r_dog')->default('0-0');
            $table->string('dd_rf')->default('0-0'); // DD RF
            $table->string('r_favs')->default('0-0');
            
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
        Schema::dropIfExists('cfb_header_wings');
    }
}
