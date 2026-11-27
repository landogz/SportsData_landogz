<?php

namespace App\Console\Commands;

use App\Models\ScoreBuzzSeries;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Import the curated head-to-head "Score Buzz" series files.
 *
 * Each source file is one team's full series vs a single foe:
 *   Team | Foe | Date(mm/dd/yy) | Line | TScore | FScore | SU | ATS | OULine | OUATS
 * tab-separated, old-Mac (\r) line endings, UTF-8 BOM. All rows in a file share
 * the same Team; foe is the display key we group cards by.
 *
 *   php artisan scorebuzz:import --league=2
 *   php artisan scorebuzz:import --dir=/abs/path --truncate
 */
class ImportScoreBuzz extends Command
{
    protected $signature = 'scorebuzz:import
        {--dir= : Directory of .txt series files (default database/manual/scorebuzz)}
        {--league=2 : 1 = NFL, 2 = CFB}
        {--truncate : Wipe this league\'s rows before importing}
        {--dry : Parse and report only, write nothing}';

    protected $description = 'Import curated head-to-head Score Buzz series files into score_buzz_series';

    /** Export spellings normalizeName() cannot reach on its own. Keys already normalized. */
    private const NAME_ALIASES = [];

    public function handle(): int
    {
        $league = (int) $this->option('league');
        $dir    = $this->option('dir') ?: database_path('manual/scorebuzz');
        $dry    = (bool) $this->option('dry');

        if (! is_dir($dir)) {
            $this->error("Directory not found: {$dir}");
            return self::FAILURE;
        }

        $files = glob(rtrim($dir, '/').'/*.txt') ?: [];
        if ($files === []) {
            $this->error("No .txt files in {$dir}");
            return self::FAILURE;
        }

        // normalizeName(team_name) => logical team_id, for this league.
        $teamIds = DB::table('teams')->where('league_id', $league)
            ->get(['team_id', 'team_name'])
            ->mapWithKeys(fn ($t) => [$this->normalizeName($t->team_name) => (int) $t->team_id]);

        if ($this->option('truncate') && ! $dry) {
            $n = ScoreBuzzSeries::where('league', $league)->delete();
            $this->warn("Deleted {$n} existing league {$league} rows.");
        }

        $rows = [];
        $unresolved = [];
        $skipped = 0;

        foreach ($files as $file) {
            $raw = (string) file_get_contents($file);
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw); // strip BOM
            $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

            $teamId = null;
            foreach ($lines as $i => $line) {
                $line = trim($line);
                if ($line === '') { continue; }
                $c = explode("\t", $line);
                if (($c[0] ?? '') === 'Team') { continue; } // header

                $team = trim($c[0] ?? '');
                $foe  = trim($c[1] ?? '');
                $date = trim($c[2] ?? '');
                if ($team === '' || $foe === '' || $date === '' || $date === '00/00/00') {
                    $skipped++;
                    continue;
                }

                if ($teamId === null) {
                    $key = $this->normalizeName($team);
                    $teamId = $teamIds[$key] ?? null;
                    if ($teamId === null) {
                        $unresolved[$team] = basename($file);
                        break; // whole file unusable without a team id
                    }
                }

                $su = strtoupper(trim($c[6] ?? ''));
                $teamScore = (int) ($c[4] ?? 0);
                $foeScore  = (int) ($c[5] ?? 0);
                // A non-Z SU is not enough on its own: the feed also carries rows
                // with a result but no score yet. Those are 0-0, and counting them
                // as played drags every SU/ATS aggregate toward a phantom blowout.
                $played = $su !== '' && $su !== 'Z' && !($teamScore === 0 && $foeScore === 0);

                $rows[] = [
                    'team_id'    => $teamId,
                    'league'     => $league,
                    'foe_name'   => $foe,
                    'game_date'  => $this->parseDate($date),
                    'line'       => $this->num($c[3] ?? null),
                    'team_score' => $teamScore,
                    'foe_score'  => $foeScore,
                    'su'         => $su ?: null,
                    'ats'        => strtoupper(trim($c[7] ?? '')) ?: null,
                    'ou_line'    => $this->num($c[8] ?? null),
                    'ou_ats'     => strtoupper(trim($c[9] ?? '')) ?: null,
                    'played'     => $played,
                    'row_order'  => $i,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        foreach ($unresolved as $name => $f) {
            $this->warn("Unresolved team \"{$name}\" ({$f}) — file skipped.");
        }

        $this->info(sprintf('Parsed %d rows from %d files (%d skipped/placeholder).',
            count($rows), count($files), $skipped));

        if ($dry) {
            $this->line('Dry run — nothing written.');
            $this->table(
                ['team_id', 'foe', 'date', 'line', 'score', 'su', 'ats', 'ou'],
                array_map(fn ($r) => [
                    $r['team_id'], $r['foe_name'], $r['game_date'], $r['line'],
                    $r['team_score'].'-'.$r['foe_score'], $r['su'], $r['ats'], $r['ou_ats'],
                ], array_slice($rows, 0, 12))
            );
            return self::SUCCESS;
        }

        // Idempotent: unique (team_id, league, foe_name, game_date).
        foreach (array_chunk($rows, 400) as $chunk) {
            ScoreBuzzSeries::upsert(
                $chunk,
                ['team_id', 'league', 'foe_name', 'game_date'],
                ['line', 'team_score', 'foe_score', 'su', 'ats', 'ou_line', 'ou_ats', 'played', 'row_order', 'updated_at']
            );
        }

        $this->info('Done. score_buzz_series now holds '
            .ScoreBuzzSeries::where('league', $league)->count()." league {$league} rows.");

        return self::SUCCESS;
    }

    /** mm/dd/yy -> Y-m-d, pivoting 2-digit years (00-79 => 2000s, 80-99 => 1900s). */
    private function parseDate(string $mdY): ?string
    {
        if (! preg_match('#^(\d{1,2})/(\d{1,2})/(\d{2})$#', $mdY, $m)) {
            return null;
        }
        [$mm, $dd, $yy] = [(int) $m[1], (int) $m[2], (int) $m[3]];
        if ($mm < 1 || $mm > 12 || $dd < 1 || $dd > 31) {
            return null;
        }
        $year = $yy <= 79 ? 2000 + $yy : 1900 + $yy;
        try {
            return Carbon::create($year, $mm, $dd)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    private function num($v): ?float
    {
        $v = trim((string) $v);
        return ($v === '' || ! is_numeric($v)) ? null : (float) $v;
    }

    private function normalizeName(?string $name): string
    {
        $name = strtolower(trim((string) $name));
        $name = str_replace(['.', "'", '-'], '', $name);
        $name = preg_replace('/\bst\b/', 'state', $name) ?? $name;
        $name = preg_replace('/\s+/', ' ', $name) ?? $name;

        return self::NAME_ALIASES[$name] ?? $name;
    }
}
