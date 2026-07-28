<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNeutralColumnsToTeamSituationalRecords extends Migration
{
    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->unsignedInteger('nfav_w')->default(0)->after('adog_l');
            $table->unsignedInteger('nfav_l')->default(0)->after('nfav_w');
            $table->unsignedInteger('ndog_w')->default(0)->after('nfav_l');
            $table->unsignedInteger('ndog_l')->default(0)->after('ndog_w');
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->dropColumn(['nfav_w', 'nfav_l', 'ndog_w', 'ndog_l']);
        });
    }
}
