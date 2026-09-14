<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Seed team_situational_records from four_core_trends.
 *
 * The 4Core files carry the deep 2022+ ATS/SU/OU record for the categories the
 * containers show under "vs All Foes since 2022" and "vs Conference Foes". This
 * command copies those into team_situational_records and stamps baseline_through
 * so the edit becomes the base: compute:situational-records then only adds games
 * played after the seed, and rebuilds the derived families (revenge, foe-off,
 * transitions, playoff) from games. Run import:four-core first to fill
 * four_core_trends, then this, then compute:situational-records.
 */
class SeedSituationalFromFourCore extends Command
{
    protected $signature = 'situational:seed-from-fourcore
        {--league=2 : 1 = NFL, 2 = CFB}
        {--backup : Copy the current rows into a backup table first}
        {--dry : Report what would be written without touching the table}';

    protected $description = 'Seed team_situational_records ATS/SU/OU from four_core_trends (All Foes + Conference).';

    /** 4Core "Type" -> situational column prefix. */
    private const PREFIX = ['ATS' => '', 'SU' => 'su_', 'OUATS' => 'ou_'];

    /** 4Core "Criteria" -> base column. Only the cleanly-mapped splits. */
    private const MAP = [
        'HOME' => 'home', 'ROAD' => 'away',
        'HOME FAVORITES' => 'hfav', 'ROAD FAVORITES' => 'afav',
        'HOME DOGS' => 'hdog', 'ROAD DOGS' => 'adog',
        'FAVORITES' => 'nfav', 'DOGS' => 'ndog',
        'OFF SU WIN' => 'offwin', 'OFF SU LOSS' => 'offloss',
        'DIVISION HOME' => 'conf_home', 'DIVISION ROAD' => 'conf_away',
        'DIVISION HOME FAV' => 'conf_hfav', 'DIVISION HOME DOG' => 'conf_hdog',
        'DIVISION ROAD FAV' => 'conf_afav', 'DIVISION ROAD DOGS' => 'conf_adog',
    ];

    public function handle(): int
    {
        $league = (int) $this->option('league');
        $now = now()->format('Y-m-d H:i:s');
        $cols = Schema::getColumnListing('team_situational_records');

        $trends = DB::table('four_core_trends')->where('league', $league)
            ->whereNotNull('team_id')->get()->groupBy('team_id');

        if ($trends->isEmpty()) {
            $this->error("No four_core_trends rows for league {$league}. Run import:four-core first.");
            return self::FAILURE;
        }

        if ($this->option('backup') && ! $this->option('dry')) {
            $backup = "tsr_seed_backup_l{$league}";
            DB::statement("DROP TABLE IF EXISTS {$backup}");
            DB::statement("CREATE TABLE {$backup} AS SELECT * FROM team_situational_records WHERE league = {$league}");
            $this->info("Backed up current league {$league} rows into `{$backup}`.");
        }

        $updated = 0; $inserted = 0; $cells = 0; $skippedCols = [];

        foreach ($trends as $teamId => $rows) {
            $upd = [];
            foreach ($rows as $t) {
                $pref = self::PREFIX[$t->type] ?? null;
                $base = self::MAP[trim((string) $t->criteria)] ?? null;
                if ($pref === null || $base === null) {
                    continue;
                }
                $cw = "{$pref}{$base}_w"; $cl = "{$pref}{$base}_l";
                if (! in_array($cw, $cols, true)) { $skippedCols[$cw] = true; continue; }
                $upd[$cw] = (int) $t->overall_w;
                $upd[$cl] = (int) $t->overall_l;
                $cells += 2;
            }
            if (! $upd) {
                continue;
            }
            $upd['is_manual'] = 1;
            $upd['baseline_through'] = $now;
            $upd['updated_at'] = $now;

            if ($this->option('dry')) { $updated++; continue; }

            $exists = DB::table('team_situational_records')
                ->where('team_id', $teamId)->where('league', $league)->exists();
            if ($exists) {
                DB::table('team_situational_records')
                    ->where('team_id', $teamId)->where('league', $league)->update($upd);
                $updated++;
            } else {
                $upd['team_id'] = $teamId; $upd['league'] = $league; $upd['created_at'] = $now;
                DB::table('team_situational_records')->insert($upd);
                $inserted++;
            }
        }

        $verb = $this->option('dry') ? 'WOULD write' : 'wrote';
        $this->info("League {$league}: {$verb} {$updated} updated, {$inserted} inserted, {$cells} cells (baseline {$now}).");
        if ($skippedCols) {
            $this->warn('Unknown columns skipped: ' . implode(', ', array_keys($skippedCols)));
        }
        if (! $this->option('dry')) {
            $this->line('Now run: php artisan compute:situational-records');
        }

        return self::SUCCESS;
    }
}
