<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marks a team_situational_records row as manually edited via the admin
 * "ATS Results vs All Foes" page, so compute:situational-records skips
 * overwriting it on its next scheduled run.
 */
class AddIsManualToTeamSituationalRecords extends Migration
{
    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->boolean('is_manual')->default(false)->after('league');
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->dropColumn('is_manual');
        });
    }
}
