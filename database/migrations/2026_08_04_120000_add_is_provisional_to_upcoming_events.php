<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsProvisionalToUpcomingEvents extends Migration
{
    public function up()
    {
        Schema::table('upcoming_events', function (Blueprint $table) {
            // Marks rows generated from a prior season's schedule as a
            // best-guess placeholder (opponent/date unconfirmed) until the
            // real odds/scores feed provides the actual game via
            // store:upcoming_events, at which point it is auto-deleted.
            $table->boolean('is_provisional')->default(false)->after('is_manual');
        });
    }

    public function down()
    {
        Schema::table('upcoming_events', function (Blueprint $table) {
            $table->dropColumn('is_provisional');
        });
    }
}
