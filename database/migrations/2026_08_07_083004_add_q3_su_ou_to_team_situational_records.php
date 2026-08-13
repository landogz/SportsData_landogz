<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQ3SuOuToTeamSituationalRecords extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->integer('q3_su_home_w')->default(0)->after('q3_dogs_l');
            $table->integer('q3_su_home_l')->default(0)->after('q3_su_home_w');
            $table->integer('q3_su_away_w')->default(0)->after('q3_su_home_l');
            $table->integer('q3_su_away_l')->default(0)->after('q3_su_away_w');
            $table->integer('q3_su_favs_w')->default(0)->after('q3_su_away_l');
            $table->integer('q3_su_favs_l')->default(0)->after('q3_su_favs_w');
            $table->integer('q3_su_dogs_w')->default(0)->after('q3_su_favs_l');
            $table->integer('q3_su_dogs_l')->default(0)->after('q3_su_dogs_w');
            $table->integer('q3_ou_home_w')->default(0)->after('q3_su_dogs_l');
            $table->integer('q3_ou_home_l')->default(0)->after('q3_ou_home_w');
            $table->integer('q3_ou_away_w')->default(0)->after('q3_ou_home_l');
            $table->integer('q3_ou_away_l')->default(0)->after('q3_ou_away_w');
            $table->integer('q3_ou_favs_w')->default(0)->after('q3_ou_away_l');
            $table->integer('q3_ou_favs_l')->default(0)->after('q3_ou_favs_w');
            $table->integer('q3_ou_dogs_w')->default(0)->after('q3_ou_favs_l');
            $table->integer('q3_ou_dogs_l')->default(0)->after('q3_ou_dogs_w');
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->dropColumn([
                'q3_su_home_w','q3_su_home_l','q3_su_away_w','q3_su_away_l',
                'q3_su_favs_w','q3_su_favs_l','q3_su_dogs_w','q3_su_dogs_l',
                'q3_ou_home_w','q3_ou_home_l','q3_ou_away_w','q3_ou_away_l',
                'q3_ou_favs_w','q3_ou_favs_l','q3_ou_dogs_w','q3_ou_dogs_l',
            ]);
        });
    }
}
