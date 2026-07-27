<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "vs CFB Playoff Teams 2014" box: Home/HFav/HDog/HvRvg/Away/AFav/ADog/
 * AwRvg/OffWin/OffLoss (same shape as the All-Foes box) plus vsConf/NonConf,
 * all scoped to games against opponents in the curated 30-team playoff
 * roster (the same roster used throughout cfbplayoffs2026).
 */
class AddPlayoffColumnsToTeamSituationalRecords extends Migration
{
    private const CATEGORIES = ['home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng', 'offwin', 'offloss', 'vsconf', 'nonconf'];

    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            foreach (self::CATEGORIES as $cat) {
                $table->unsignedInteger("playoff_{$cat}_w")->default(0);
                $table->unsignedInteger("playoff_{$cat}_l")->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $columns = [];
            foreach (self::CATEGORIES as $cat) {
                $columns[] = "playoff_{$cat}_w";
                $columns[] = "playoff_{$cat}_l";
            }
            $table->dropColumn($columns);
        });
    }
}
