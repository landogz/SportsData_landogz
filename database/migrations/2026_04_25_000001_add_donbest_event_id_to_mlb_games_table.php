<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDonbestEventIdToMlbGamesTable extends Migration
{
    public function up()
    {
        Schema::table('mlb_games', function (Blueprint $table) {
            $table->string('donbest_event_id', 50)->nullable()->after('event_id');
            $table->index('donbest_event_id', 'idx_mlb_games_donbest_event_id');
        });
    }

    public function down()
    {
        Schema::table('mlb_games', function (Blueprint $table) {
            $table->dropIndex('idx_mlb_games_donbest_event_id');
            $table->dropColumn('donbest_event_id');
        });
    }
}
