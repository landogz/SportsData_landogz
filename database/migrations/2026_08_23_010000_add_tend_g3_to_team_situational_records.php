<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The tendencies screen carried G1 and G2 only, but cfb4s.Gdata has always had
 * a third group and two Top 24 teams have text stored in it. Without these
 * columns, folding Gdata into team_situational_records would silently drop it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            foreach ([1, 2, 3] as $n) {
                if (! Schema::hasColumn('team_situational_records', "tend_g3_line{$n}")) {
                    $table->string("tend_g3_line{$n}", 100)->nullable();
                }
                if (! Schema::hasColumn('team_situational_records', "tend_g3_r{$n}")) {
                    $table->string("tend_g3_r{$n}", 10)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $cols = [];
            foreach ([1, 2, 3] as $n) {
                $cols[] = "tend_g3_line{$n}";
                $cols[] = "tend_g3_r{$n}";
            }
            $table->dropColumn($cols);
        });
    }
};
