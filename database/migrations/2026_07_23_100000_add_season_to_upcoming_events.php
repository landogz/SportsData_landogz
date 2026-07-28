<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddSeasonToUpcomingEvents extends Migration
{
    public function up()
    {
        Schema::table('upcoming_events', function (Blueprint $table) {
            $table->string('season', 10)->nullable()->after('league')->index();
        });

        // Back-fill existing rows: Aug-Dec → that year, Jan-Jul → previous year
        DB::statement("
            UPDATE upcoming_events
            SET season = CASE
                WHEN MONTH(game_date) >= 8 THEN YEAR(game_date)
                ELSE YEAR(game_date) - 1
            END
            WHERE game_date IS NOT NULL
        ");
    }

    public function down()
    {
        Schema::table('upcoming_events', function (Blueprint $table) {
            $table->dropColumn('season');
        });
    }
}
