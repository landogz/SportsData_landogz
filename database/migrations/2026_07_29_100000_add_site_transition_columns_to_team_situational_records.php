<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Site-transition ATS splits:
 *   hmoffaway - HOME game immediately following an AWAY game
 *   awoffhome - AWAY game immediately following a HOME game
 *   bbhome    - 2nd straight HOME game (back-to-back home stand)
 *   bbaway    - 2nd straight AWAY game (back-to-back road trip)
 */
class AddSiteTransitionColumnsToTeamSituationalRecords extends Migration
{
    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->unsignedInteger('hmoffaway_w')->default(0)->after('arvng_l');
            $table->unsignedInteger('hmoffaway_l')->default(0)->after('hmoffaway_w');
            $table->unsignedInteger('awoffhome_w')->default(0)->after('hmoffaway_l');
            $table->unsignedInteger('awoffhome_l')->default(0)->after('awoffhome_w');
            $table->unsignedInteger('bbhome_w')->default(0)->after('awoffhome_l');
            $table->unsignedInteger('bbhome_l')->default(0)->after('bbhome_w');
            $table->unsignedInteger('bbaway_w')->default(0)->after('bbhome_l');
            $table->unsignedInteger('bbaway_l')->default(0)->after('bbaway_w');
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->dropColumn(['hmoffaway_w', 'hmoffaway_l', 'awoffhome_w', 'awoffhome_l', 'bbhome_w', 'bbhome_l', 'bbaway_w', 'bbaway_l']);
        });
    }
}
