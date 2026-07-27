<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Precomputed situational ATS splits per team, refreshed by the
 * compute:situational-records command after every store:upcoming_events run.
 *
 * All *_w/*_l pairs are ATS (against the spread) win-loss counts within a
 * situation, derived from upcoming_events.role + su:
 *   home / away          - site the team played
 *   hfav / hdog          - home favorite / home underdog
 *   afav / adog          - away favorite / away underdog
 *   offwin / offloss     - this team's ATS record in games immediately
 *                           following a win / a loss
 *   foeoffwin / foeoffloss - this team's ATS record when the opponent was
 *                           coming off a win / a loss
 *   hrvng / arvng        - "revenge" games (lost to this same opponent last
 *                           meeting), split by home/away this time
 */
class CreateTeamSituationalRecords extends Migration
{
    public function up()
    {
        Schema::create('team_situational_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->unsignedTinyInteger('league'); // 1 = NFL, 2 = CFB

            $table->unsignedInteger('home_w')->default(0);
            $table->unsignedInteger('home_l')->default(0);
            $table->unsignedInteger('away_w')->default(0);
            $table->unsignedInteger('away_l')->default(0);

            $table->unsignedInteger('hfav_w')->default(0);
            $table->unsignedInteger('hfav_l')->default(0);
            $table->unsignedInteger('hdog_w')->default(0);
            $table->unsignedInteger('hdog_l')->default(0);
            $table->unsignedInteger('afav_w')->default(0);
            $table->unsignedInteger('afav_l')->default(0);
            $table->unsignedInteger('adog_w')->default(0);
            $table->unsignedInteger('adog_l')->default(0);

            $table->unsignedInteger('offwin_w')->default(0);
            $table->unsignedInteger('offwin_l')->default(0);
            $table->unsignedInteger('offloss_w')->default(0);
            $table->unsignedInteger('offloss_l')->default(0);

            $table->unsignedInteger('foeoffwin_w')->default(0);
            $table->unsignedInteger('foeoffwin_l')->default(0);
            $table->unsignedInteger('foeoffloss_w')->default(0);
            $table->unsignedInteger('foeoffloss_l')->default(0);

            $table->unsignedInteger('hrvng_w')->default(0);
            $table->unsignedInteger('hrvng_l')->default(0);
            $table->unsignedInteger('arvng_w')->default(0);
            $table->unsignedInteger('arvng_l')->default(0);

            $table->timestamps();

            $table->unique(['team_id', 'league']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('team_situational_records');
    }
}
