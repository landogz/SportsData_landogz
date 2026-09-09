<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The "vs CFB Playoff Teams 2014" box decided straight up and on the total.
 *
 * Third and last of the three boxes to get its own SU and OU columns; the
 * conference box shipped with them, all-foes gained them alongside this, and
 * without them the playoff box's SU and OU tabs have nothing to read and fall
 * back to showing ATS.
 */
return new class extends Migration
{
    /** The 12 categories the playoff box renders. */
    private const CATEGORIES = [
        'home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng',
        'offwin', 'offloss', 'vsconf', 'nonconf',
    ];

    public function up(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            foreach (['su_playoff', 'ou_playoff'] as $prefix) {
                foreach (self::CATEGORIES as $category) {
                    foreach (['w', 'l'] as $side) {
                        $column = "{$prefix}_{$category}_{$side}";
                        if (! Schema::hasColumn('team_situational_records', $column)) {
                            $table->unsignedSmallInteger($column)->default(0);
                        }
                    }
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $drop = [];
            foreach (['su_playoff', 'ou_playoff'] as $prefix) {
                foreach (self::CATEGORIES as $category) {
                    foreach (['w', 'l'] as $side) {
                        $column = "{$prefix}_{$category}_{$side}";
                        if (Schema::hasColumn('team_situational_records', $column)) {
                            $drop[] = $column;
                        }
                    }
                }
            }

            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};
