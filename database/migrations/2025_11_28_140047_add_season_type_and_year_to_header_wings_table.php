<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSeasonTypeAndYearToHeaderWingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('header_wings', function (Blueprint $table) {
            $table->string('season_type')->default('regseason')->after('conference'); // regseason or playoffs
            $table->string('year')->default('2025')->after('season_type'); // e.g., 2025
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('header_wings', function (Blueprint $table) {
            $table->dropColumn(['season_type', 'year']);
        });
    }
}
