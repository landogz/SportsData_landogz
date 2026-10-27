<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The rotation number for tonight's game, on the 4 Core board.
 *
 * The feed publishes one per side and they are completely regular: odd is the
 * away team, even is the home team, and the two sides of a game are consecutive
 * - 501 LOS ANGELES / 502 @ Utah. Checked across every NBA date on file: 114
 * team-rows, no nulls, no exceptions.
 *
 * That makes it the one key on the board that cannot be argued with. The board
 * currently has no way to say which two rows are the same game except by
 * reading the foe name, and a name is exactly the thing that goes wrong -
 * roughly a tenth of the 4D rows never grade for that reason.
 *
 * With rot on the row, pairing is arithmetic: sort, and take consecutive. That
 * is what the Matrix boards already do in Twominutes4dConflictResolver, and
 * what Marc asked for here - "the odd/even ROT sequence needs to be baked in,
 * not manual".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nba4s', function (Blueprint $table) {
            if (! Schema::hasColumn('nba4s', 'rot')) {
                $table->unsignedInteger('rot')->nullable()->after('line');
            }
        });
    }

    public function down(): void
    {
        Schema::table('nba4s', function (Blueprint $table) {
            if (Schema::hasColumn('nba4s', 'rot')) {
                $table->dropColumn('rot');
            }
        });
    }
};
