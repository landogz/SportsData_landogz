<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTeamNicknameToMlbTeamsTable extends Migration
{
    public function up()
    {
        Schema::table('mlb_teams', function (Blueprint $table) {
            $table->string('team_nickname', 100)->nullable()->after('name');
        });
    }

    public function down()
    {
        Schema::table('mlb_teams', function (Blueprint $table) {
            $table->dropColumn('team_nickname');
        });
    }
}
