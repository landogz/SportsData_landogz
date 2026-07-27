<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "ATS Results vs {Conference} Foes" box: same 12 categories as the
 * All-Foes card (home/away/fav/dog/revenge/site-transition), but scoped to
 * games against opponents in the team's own conference. Conference is
 * derived from teams.team_information (e.g. "sec east"/"sec west" -> "SEC"),
 * which may be stale for realigned programs — accepted as-is per the
 * decision to use it rather than block on a corrected mapping.
 */
class AddConferenceColumnsToTeamSituationalRecords extends Migration
{
    private const CATEGORIES = ['home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng', 'hmoffaway', 'awoffhome', 'bbhome', 'bbaway'];

    public function up()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->string('conference', 60)->nullable()->after('is_manual');

            foreach (self::CATEGORIES as $cat) {
                $table->unsignedInteger("conf_{$cat}_w")->default(0);
                $table->unsignedInteger("conf_{$cat}_l")->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $columns = ['conference'];
            foreach (self::CATEGORIES as $cat) {
                $columns[] = "conf_{$cat}_w";
                $columns[] = "conf_{$cat}_l";
            }
            $table->dropColumn($columns);
        });
    }
}
