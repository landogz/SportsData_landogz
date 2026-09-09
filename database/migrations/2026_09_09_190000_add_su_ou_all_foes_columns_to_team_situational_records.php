<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The "vs ALL FOES" box decided straight up and on the total, alongside the
 * ATS columns it already had.
 *
 * The conference box has carried all three since it was built (conf_* /
 * su_conf_* / ou_conf_*), but the all-foes box only ever had the bare ATS
 * columns, so its SU and OU tabs had nothing of their own to read and fell
 * back to showing ATS. These are the missing two thirds.
 */
return new class extends Migration
{
    /** The 18 categories the all-foes box renders, same list the admin posts. */
    private const CATEGORIES = [
        'home', 'away', 'hfav', 'hdog', 'afav', 'adog', 'nfav', 'ndog',
        'offwin', 'offloss', 'foeoffwin', 'foeoffloss', 'hrvng', 'arvng',
        'hmoffaway', 'awoffhome', 'bbhome', 'bbaway',
    ];

    public function up(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            foreach (['su', 'ou'] as $prefix) {
                foreach (self::CATEGORIES as $category) {
                    foreach (['w', 'l'] as $side) {
                        $column = "{$prefix}_{$category}_{$side}";
                        if (! Schema::hasColumn('team_situational_records', $column)) {
                            // Unsigned smallint with a zero default matches the
                            // ATS columns, so a row written before this runs
                            // still reads as 0-0 rather than null on the card.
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
            foreach (['su', 'ou'] as $prefix) {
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
