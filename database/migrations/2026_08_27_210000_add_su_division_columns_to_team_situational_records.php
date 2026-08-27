<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Straight-up counterparts to the conf_* division columns.
 *
 * The conf_* pair counts a game against the spread, so a team that loses
 * 27-30 as a +4 dog is recorded as a win there. These hold the same twelve
 * splits decided on the scoreline instead, so the SU tab can be stored and
 * edited the way the ATS one is rather than counted afresh on every request.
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
                    $column = "su_conf_{$category}_{$outcome}";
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
                    $column = "su_conf_{$category}_{$outcome}";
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
