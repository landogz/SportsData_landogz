<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTendenciesColumnsToTeamSituationalRecords extends Migration
{
    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->string('tend_quarter', 5)->nullable()->after('q3_dogs_l');
            $table->string('tend_results_year', 10)->nullable()->after('tend_quarter');
            $table->string('tend_g1_line1', 100)->nullable()->after('tend_results_year');
            $table->string('tend_g1_line2', 100)->nullable()->after('tend_g1_line1');
            $table->string('tend_g1_line3', 100)->nullable()->after('tend_g1_line2');
            $table->string('tend_g2_line1', 100)->nullable()->after('tend_g1_line3');
            $table->string('tend_g2_line2', 100)->nullable()->after('tend_g2_line1');
            $table->string('tend_g2_line3', 100)->nullable()->after('tend_g2_line2');
            // Results: win, loss, push, none
            $table->string('tend_g1_r1', 10)->nullable()->after('tend_g2_line3');
            $table->string('tend_g1_r2', 10)->nullable()->after('tend_g1_r1');
            $table->string('tend_g1_r3', 10)->nullable()->after('tend_g1_r2');
            $table->string('tend_g2_r1', 10)->nullable()->after('tend_g1_r3');
            $table->string('tend_g2_r2', 10)->nullable()->after('tend_g2_r1');
            $table->string('tend_g2_r3', 10)->nullable()->after('tend_g2_r2');
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->dropColumn([
                'tend_quarter', 'tend_results_year',
                'tend_g1_line1', 'tend_g1_line2', 'tend_g1_line3',
                'tend_g2_line1', 'tend_g2_line2', 'tend_g2_line3',
                'tend_g1_r1', 'tend_g1_r2', 'tend_g1_r3',
                'tend_g2_r1', 'tend_g2_r2', 'tend_g2_r3',
            ]);
        });
    }
}
