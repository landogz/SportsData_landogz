<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHeaderWingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('header_wings', function (Blueprint $table) {
            $table->id();
            $table->string('division_name'); // NFC East, NFC North, etc.
            $table->string('conference'); // NFC or AFC
            
            // vs All Non Div stats
            $table->string('non_div_hf')->default('0-0');
            $table->string('non_div_rf')->default('0-0');
            $table->string('non_div_hd')->default('0-0');
            $table->string('non_div_rd')->default('0-0');
            
            // Overall stats
            $table->string('su')->default('0-0'); // Straight Up
            $table->string('ats')->default('0-0'); // Against The Spread
            $table->string('ou')->default('0-0'); // Over/Under
            
            // Division info
            $table->string('division_rank')->nullable();
            $table->text('division_full_name')->nullable(); // e.g., "NFC East Division"
            
            // Stats vs other divisions (stored as JSON for flexibility)
            $table->json('vs_divisions')->nullable(); // Array of {division: "NFC North", hf: "2-0", rf: "1-0", hd: "0-1", rd: "0-2"}
            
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
        Schema::dropIfExists('header_wings');
    }
}
