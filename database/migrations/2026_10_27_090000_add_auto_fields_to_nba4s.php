<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Which cells on the NBA 4 Core board were last written by the automation.
 *
 * The board is written from both ends: the scheduled commands fill the line,
 * the foe and the qualifying records, and Marc corrects any of them by hand.
 * Until now the only way to tell the two apart was the shape of the value, and
 * that cannot work - his corrections are written in exactly the shape we write,
 * so the morning fill overwrote them (reported 2026-10-26, "Claude is coming in
 * and overriding my fixes").
 *
 * The stopgap was to stop updating anything that already held a value. That
 * keeps his edits safe but gives up following the book during the day.
 *
 * This column is the lane marker that lets us have both. It holds a
 * comma-separated list of the columns the automation last wrote on that row.
 * A command may write a cell that is empty, or one it still owns. The moment
 * Marc saves a cell by hand the admin drops that column from the list, and the
 * automation does not touch it again until the next rollover clears the row.
 *
 * Deliberately one column rather than one per field: the set of contested
 * columns changes as the board grows, and a list costs no migration to extend.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nba4s', function (Blueprint $table) {
            if (! Schema::hasColumn('nba4s', 'auto_fields')) {
                $table->string('auto_fields', 255)->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('nba4s', function (Blueprint $table) {
            if (Schema::hasColumn('nba4s', 'auto_fields')) {
                $table->dropColumn('auto_fields');
            }
        });
    }
};
