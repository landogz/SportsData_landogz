<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Gives Four Core a real season.
 *
 * Until now the season lived in the sport string: "4core CFB" meant the live
 * season and "LYear CFB" meant the one before it, so only two seasons could
 * ever exist and neither could be named. season_year holds it properly.
 *
 * The sport strings stay as they are. Every existing reader still queries them,
 * so they remain the compatibility shim while season_year becomes the value new
 * code reads.
 *
 * profit and date_week are added under hasColumn guards: they exist in the live
 * database but were never migrated, so this runs on both that and a fresh one.
 */
return new class extends Migration
{
    /**
     * The season the "4core" bucket holds at the time of this migration, and
     * the one "LYear" holds behind it. Assigned per bucket rather than parsed
     * from date_week, whose year prefix drifts mid-season and would otherwise
     * split a single season across two labels.
     */
    private const LIVE_SEASON = 2025;

    private const PRIOR_SEASON = 2024;

    public function up(): void
    {
        Schema::table('alltimes', function (Blueprint $table) {
            if (! Schema::hasColumn('alltimes', 'date_week')) {
                $table->string('date_week')->nullable();
            }

            if (! Schema::hasColumn('alltimes', 'profit')) {
                $table->string('profit')->nullable();
            }

            if (! Schema::hasColumn('alltimes', 'season_year')) {
                $table->unsignedSmallInteger('season_year')->nullable()->index();
            }
        });

        DB::table('alltimes')
            ->where('category', '4core')
            ->where('sport', 'like', '4core %')
            ->whereNull('season_year')
            ->update(['season_year' => self::LIVE_SEASON]);

        DB::table('alltimes')
            ->where('category', '4core')
            ->where('sport', 'like', 'LYear %')
            ->whereNull('season_year')
            ->update(['season_year' => self::PRIOR_SEASON]);
    }

    public function down(): void
    {
        Schema::table('alltimes', function (Blueprint $table) {
            if (Schema::hasColumn('alltimes', 'season_year')) {
                $table->dropColumn('season_year');
            }
        });
    }
};
