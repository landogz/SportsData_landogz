<?php

use App\Support\RushingStats\RushingStatsSanitizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ExtractRushingStatsFromBladeFiles scraped `year_record` straight out of the
 * team Blade files. Those files had already moved to database-driven values, so
 * the scraper stored the Blade echo itself and the boards printed it verbatim.
 */
return new class extends Migration
{
    private const TABLES = ['cfb4s', 'nfl4s', 'nba4s', 'cbb4s'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'RushingStats')) {
                continue;
            }

            DB::table($table)
                ->whereNotNull('RushingStats')
                ->where('RushingStats', 'like', '%{{%')
                ->orderBy('id')
                ->select(['id', 'RushingStats'])
                ->chunk(200, function ($rows) use ($table) {
                    foreach ($rows as $row) {
                        $decoded = json_decode($row->RushingStats, true);

                        if (!is_array($decoded)) {
                            continue;
                        }

                        $clean = RushingStatsSanitizer::sanitize($decoded);

                        if ($clean === $decoded) {
                            continue;
                        }

                        DB::table($table)->where('id', $row->id)->update([
                            'RushingStats' => $clean === [] ? null : json_encode($clean),
                            'updated_at' => now(),
                        ]);
                    }
                });
        }
    }

    public function down(): void
    {
        // Restoring Blade source into data columns is never the desired state.
    }
};
