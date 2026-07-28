<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHeaderStatsToTeamSituationalRecords extends Migration
{
    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->unsignedSmallInteger('rush_off')->nullable()->after('conference');
            $table->decimal('oypr', 4, 1)->nullable()->after('rush_off');
            $table->unsignedSmallInteger('pass_off')->nullable()->after('oypr');
            $table->unsignedSmallInteger('rush_def')->nullable()->after('pass_off');
            $table->decimal('dypr', 4, 1)->nullable()->after('rush_def');
            $table->unsignedSmallInteger('pass_def')->nullable()->after('dypr');
            $table->unsignedTinyInteger('wins')->default(0)->after('pass_def');
            $table->unsignedTinyInteger('losses')->default(0)->after('wins');
            $table->unsignedSmallInteger('ranking')->nullable()->after('losses');
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->dropColumn(['rush_off', 'oypr', 'pass_off', 'rush_def', 'dypr', 'pass_def', 'wins', 'losses', 'ranking']);
        });
    }
}
