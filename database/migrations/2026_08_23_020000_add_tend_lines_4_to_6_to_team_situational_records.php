<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The tendencies columns stopped at three lines per group, but 109 of the 132
 * CFB cards render six slots in G1. Wiring the cards to these columns without
 * widening them first would truncate every one of those cards to half its
 * lines, so lines 4-6 exist to hold what the card HTML already shows.
 */
return new class extends Migration
{
    private const GROUPS = ['g1', 'g2', 'g3'];

    private const EXTRA = [4, 5, 6];

    public function up(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            foreach (self::GROUPS as $g) {
                foreach (self::EXTRA as $n) {
                    if (! Schema::hasColumn('team_situational_records', "tend_{$g}_line{$n}")) {
                        $table->string("tend_{$g}_line{$n}", 100)->nullable();
                    }
                    if (! Schema::hasColumn('team_situational_records', "tend_{$g}_r{$n}")) {
                        $table->string("tend_{$g}_r{$n}", 10)->nullable();
                    }
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $cols = [];
            foreach (self::GROUPS as $g) {
                foreach (self::EXTRA as $n) {
                    $cols[] = "tend_{$g}_line{$n}";
                    $cols[] = "tend_{$g}_r{$n}";
                }
            }
            $table->dropColumn($cols);
        });
    }
};
