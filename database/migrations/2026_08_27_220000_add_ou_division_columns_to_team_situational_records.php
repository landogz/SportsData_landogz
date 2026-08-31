<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Over/under counterparts to the conf_* division columns.
 *
 * The pair reads overs-unders: _w counts games that went over the posted
 * total, _l counts unders, and an exact push counts in neither.
 */
return new class extends Migration
{
    private const CATEGORIES = [
        'home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng',
        'hmoffaway', 'awoffhome', 'bbhome', 'bbaway',
    ];

    public function up(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            foreach (self::CATEGORIES as $category) {
                foreach (['w', 'l'] as $outcome) {
                    $column = "ou_conf_{$category}_{$outcome}";
                    if (! Schema::hasColumn('team_situational_records', $column)) {
                        $table->integer($column)->default(0);
                    }
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $columns = [];
            foreach (self::CATEGORIES as $category) {
                foreach (['w', 'l'] as $outcome) {
                    $column = "ou_conf_{$category}_{$outcome}";
                    if (Schema::hasColumn('team_situational_records', $column)) {
                        $columns[] = $column;
                    }
                }
            }
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
