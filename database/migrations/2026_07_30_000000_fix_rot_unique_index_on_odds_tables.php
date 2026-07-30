<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixRotUniqueIndexOnOddsTables extends Migration
{
    public function up()
    {
        // --- odds: rot (unique) → (rot, sportsbook, event_id) composite unique ---
        // First deduplicate: keep the newest row per (rot, sportsbook, event_id)
        DB::statement("
            DELETE o1 FROM odds o1
            INNER JOIN odds o2
            ON o1.rot = o2.rot
               AND o1.sportsbook = o2.sportsbook
               AND o1.event_id = o2.event_id
               AND o1.id < o2.id
        ");

        // Drop by actual index name 'rot'
        DB::statement('ALTER TABLE odds DROP INDEX rot');
        Schema::table('odds', function (Blueprint $table) {
            $table->unique(['rot', 'sportsbook', 'event_id'], 'odds_rot_sb_event_unique');
        });

        // --- open_odds: rot (unique) → (rot, sportsbook, event_id) composite unique ---
        DB::statement("
            DELETE o1 FROM open_odds o1
            INNER JOIN open_odds o2
            ON o1.rot = o2.rot
               AND o1.sportsbook = o2.sportsbook
               AND o1.event_id = o2.event_id
               AND o1.id < o2.id
        ");

        DB::statement('ALTER TABLE open_odds DROP INDEX rot');
        Schema::table('open_odds', function (Blueprint $table) {
            $table->unique(['rot', 'sportsbook', 'event_id'], 'open_odds_rot_sb_event_unique');
        });

        // --- last_hour: rot (unique) → (rot, event_id) composite unique ---
        DB::statement("
            DELETE l1 FROM last_hour l1
            INNER JOIN last_hour l2
            ON l1.rot = l2.rot
               AND l1.event_id = l2.event_id
               AND l1.id < l2.id
        ");

        DB::statement('ALTER TABLE last_hour DROP INDEX last_hour_rot_unique');
        Schema::table('last_hour', function (Blueprint $table) {
            $table->unique(['rot', 'event_id'], 'last_hour_rot_event_unique');
        });
    }

    public function down()
    {
        Schema::table('odds', function (Blueprint $table) {
            $table->dropUnique('odds_rot_sb_event_unique');
            $table->unique(['rot'], 'rot');
        });

        Schema::table('open_odds', function (Blueprint $table) {
            $table->dropUnique('open_odds_rot_sb_event_unique');
            $table->unique(['rot'], 'rot');
        });

        Schema::table('last_hour', function (Blueprint $table) {
            $table->dropUnique('last_hour_rot_event_unique');
            $table->unique(['rot'], 'last_hour_rot_unique');
        });
    }
}
