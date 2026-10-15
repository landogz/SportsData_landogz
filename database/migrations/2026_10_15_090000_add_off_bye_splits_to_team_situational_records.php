<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "Off bye" — how a team does in its first game back from a bye week.
 *
 * Marc wants bye weeks in the NFL rows, and this is the angle they feed: a
 * bye is not a game, so it has no ATS, OU or SU of its own, but the game
 * after it is one bettors trade on.
 *
 * Three variants to match every other split on this table: the ATS counts are
 * unprefixed, straight-up counts carry su_, over/under counts carry ou_.
 */
return new class extends Migration
{
    private const COLUMNS = [
        'offbye_w', 'offbye_l',
        'su_offbye_w', 'su_offbye_l',
        'ou_offbye_w', 'ou_offbye_l',
    ];

    public function up(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            foreach (self::COLUMNS as $column) {
                if (! Schema::hasColumn('team_situational_records', $column)) {
                    // Existing rows start at zero, same as every other split,
                    // and the next compute run fills them in.
                    $table->unsignedInteger($column)->default(0);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $drop = array_values(array_filter(
                self::COLUMNS,
                fn ($c) => Schema::hasColumn('team_situational_records', $c)
            ));

            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
