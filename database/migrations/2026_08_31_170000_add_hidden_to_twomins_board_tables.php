<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A real "remove from the display" for the 2 Mins boards.
 *
 * The existing status = 'Ghost' only swaps the team logo for a ghost image on
 * the public board; the row still renders. This flag is what actually drops a
 * row, and it is kept separate so Ghost keeps its own meaning.
 *
 * Guarded per table because these four schemas have drifted -- Game_Number
 * exists live but is absent from three of the create migrations.
 */
return new class extends Migration
{
    private const TABLES = ['nflmins', 'nbamins', 'cfbmins', 'cbbmins'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table) || Schema::hasColumn($table, 'hidden')) {
                continue;
            }

            Schema::table($table, function (Blueprint $t) {
                $t->boolean('hidden')->default(false)->after('status');
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'hidden')) {
                continue;
            }

            Schema::table($table, function (Blueprint $t) {
                $t->dropColumn('hidden');
            });
        }
    }
};
