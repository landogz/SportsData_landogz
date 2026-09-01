<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stamps the 2 Mins win-loss ledger with a season.
 *
 * season_year was added for Four Core and only backfilled the 4core rows, so
 * every historical 2 Mins entry kept a null season. /twominutes_overall reads
 * the whole table and was unaffected, but the season-scoped readers (the 2 Mins
 * admin win-loss panel) saw 0-0 for seasons that plainly have results.
 *
 * The season is the calendar year of the entry date, which is exactly what
 * TwoMinsLedgerService::seasonFor() assigns to new rows, so backfilled and new
 * rows agree. Only null seasons are touched, so this is safe to re-run and
 * cannot overwrite a season someone set deliberately.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('alltimes', 'season_year')) {
            return;
        }

        DB::table('alltimes')
            ->where('sport', '2minutes')
            ->where('category', '2minutes')
            ->whereNull('season_year')
            ->whereNotNull('date')
            ->update(['season_year' => DB::raw('YEAR(`date`)')]);
    }

    /**
     * Reversing only clears what this migration could have set: the 2 Mins
     * ledger. The 4core seasons belong to the earlier migration.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('alltimes', 'season_year')) {
            return;
        }

        DB::table('alltimes')
            ->where('sport', '2minutes')
            ->where('category', '2minutes')
            ->update(['season_year' => null]);
    }
};
