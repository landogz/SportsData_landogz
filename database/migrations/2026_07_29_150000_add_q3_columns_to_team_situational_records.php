<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQ3ColumnsToTeamSituationalRecords extends Migration
{
    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->string('q3_nickname', 40)->nullable()->after('conference');
            $table->string('q3_game_range', 20)->nullable()->after('q3_nickname');
            $table->string('q3_year', 10)->nullable()->after('q3_game_range');
            $table->unsignedTinyInteger('q3_home_w')->default(0)->after('q3_year');
            $table->unsignedTinyInteger('q3_home_l')->default(0)->after('q3_home_w');
            $table->unsignedTinyInteger('q3_away_w')->default(0)->after('q3_home_l');
            $table->unsignedTinyInteger('q3_away_l')->default(0)->after('q3_away_w');
            $table->unsignedTinyInteger('q3_favs_w')->default(0)->after('q3_away_l');
            $table->unsignedTinyInteger('q3_favs_l')->default(0)->after('q3_favs_w');
            $table->unsignedTinyInteger('q3_dogs_w')->default(0)->after('q3_favs_l');
            $table->unsignedTinyInteger('q3_dogs_l')->default(0)->after('q3_dogs_w');
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->dropColumn([
                'q3_nickname', 'q3_game_range', 'q3_year',
                'q3_home_w', 'q3_home_l', 'q3_away_w', 'q3_away_l',
                'q3_favs_w', 'q3_favs_l', 'q3_dogs_w', 'q3_dogs_l',
            ]);
        });
    }
}
