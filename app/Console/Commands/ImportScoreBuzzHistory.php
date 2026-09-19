<?php

namespace App\Console\Commands;

use App\Models\ScoreBuzzSeries;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Import the curated "*History*.txt" feed on top of the ESPN-derived series.
 *
 * The ESPN sweep already holds every completed game, so this command adds only
 * what ESPN lacks:
 *   - the upcoming 2026 slate (the Z rows: future matchups with opening lines),
 *   - the RVNG revenge code, attached to games already in the table.
 *
 * Because ESPN timestamps kickoffs in UTC, a night game is stored a day after
 * the curated (local) date, so RVNG is matched date-tolerantly (a team has one
 * game per ~3-day window). Played rows otherwise keep ESPN's scores/lines.
 *
 *   php artisan scorebuzz:import-history --dir=database/manual/scorebuzz/history
 *   php artisan scorebuzz:import-history --dry
 */
class ImportScoreBuzzHistory extends Command
{
    protected $signature = 'scorebuzz:import-history
        {--dir= : Directory of *History*.txt files (default database/manual/scorebuzz/history)}
        {--league=2 : 1 = NFL, 2 = CFB}
        {--dry : Parse and report only, write nothing}';

    protected $description = 'Add the upcoming slate + RVNG codes from the curated history files';

    public function handle(): int
    {
        $league = (int) $this->option('league');
        $dir    = $this->option('dir') ?: database_path('manual/scorebuzz/history');
        $dry    = (bool) $this->option('dry');

        $files = glob(rtrim($dir, '/').'/*.txt') ?: [];
        if ($files === []) {
            $this->error("No .txt files in {$dir}");
            return self::FAILURE;
        }

        // Team lookup: normalized name, plus a "u"/"university"-stripped alias so
        // the feed's "TENNESSEE" resolves to our "Tennessee U".
        $teamIds = [];
        foreach (DB::table('teams')->where('league_id', $league)->get(['team_id', 'team_name']) as $t) {
            $n = $this->norm($t->team_name);
            $teamIds[$n] = (int) $t->team_id;
            $stripped = trim(preg_replace('/\b(u|university)\b/', '', $n));
            if ($stripped !== '' && ! isset($teamIds[$stripped])) { $teamIds[$stripped] = (int) $t->team_id; }
        }

        $upcoming = [];
        $rvngMatched = 0; $rvngMiss = 0; $unresolved = [];

        foreach ($files as $file) {
            $raw = preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($file));
            $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
            $teamId = null; $teamName = null;

            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, 'Team')) { continue; }
                $c = explode("\t", $line);
                if (count($c) < 7) { continue; }

                if ($teamId === null) {
                    $teamName = trim($c[0]);
                    $teamId = $teamIds[$this->norm($teamName)] ?? null;
                    if ($teamId === null) { $unresolved[$teamName] = basename($file); break; }
                }

                $date = $this->parseDate(trim($c[2]));
                if (! $date) { continue; }
                $su   = strtoupper(trim($c[6] ?? ''));
                $rvng = trim($c[10] ?? '') ?: null;

                if ($su === '' || $su === 'Z') {
                    // Upcoming scheduled game — new played=false row.
                    $upcoming[] = [
                        'team_id'    => $teamId,
                        'league'     => $league,
                        'foe_name'   => $this->cleanFoe($c[1] ?? ''),
                        'game_date'  => $date,
                        'line'       => $this->num($c[3] ?? null),
                        'team_score' => 0,
                        'foe_score'  => 0,
                        'su'         => 'Z',
                        'ats'        => 'Z',
                        'ou_line'    => $this->num($c[8] ?? null),
                        'ou_ats'     => null,
                        'rvng'       => $rvng,
                        'played'     => false,
                        'row_order'  => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                } elseif ($rvng !== null) {
                    // Played game already in the table (perhaps a day later) —
                    // attach RVNG to that single game without touching its numbers.
                    if ($dry) { $rvngMatched++; continue; }
                    $hits = ScoreBuzzSeries::where('team_id', $teamId)->where('league', $league)
                        ->whereBetween('game_date', [
                            Carbon::parse($date)->subDay()->toDateString(),
                            Carbon::parse($date)->addDay()->toDateString(),
                        ])->get();
                    if ($hits->count() === 1) {
                        $hits->first()->update(['rvng' => $rvng]);
                        $rvngMatched++;
                    } else {
                        $rvngMiss++;
                    }
                }
            }
        }

        foreach ($unresolved as $name => $f) {
            $this->warn("Unresolved team \"{$name}\" ({$f}) — file skipped.");
        }

        $this->info(sprintf('Upcoming rows: %d | RVNG attached to played games: %d | RVNG unmatched: %d',
            count($upcoming), $rvngMatched, $rvngMiss));

        if ($dry) {
            $this->table(['team_id', 'foe', 'date', 'line', 'ou', 'rvng'],
                array_map(fn ($r) => [$r['team_id'], $r['foe_name'], $r['game_date'], $r['line'], $r['ou_line'], $r['rvng']],
                    array_slice($upcoming, 0, 15)));
            return self::SUCCESS;
        }

        foreach (array_chunk($upcoming, 400) as $chunk) {
            ScoreBuzzSeries::upsert(
                $chunk,
                ['team_id', 'league', 'foe_name', 'game_date'],
                ['line', 'ou_line', 'rvng', 'su', 'ats', 'played', 'updated_at']
            );
        }
        $this->info('Done. '.ScoreBuzzSeries::where('league', $league)->where('played', false)->count()
            .' upcoming rows now in score_buzz_series.');

        return self::SUCCESS;
    }

    private function cleanFoe(string $name): string
    {
        $n = strtoupper(trim($name));
        // The feed abbreviates State as "ST"; align with the ESPN spelling.
        $n = preg_replace('/\bST\b/', 'STATE', $n) ?? $n;
        return preg_replace('/\s+/', ' ', $n) ?? $n;
    }

    private function parseDate(string $mdY): ?string
    {
        if (! preg_match('#^(\d{1,2})/(\d{1,2})/(\d{2})$#', $mdY, $m)) { return null; }
        [$mm, $dd, $yy] = [(int) $m[1], (int) $m[2], (int) $m[3]];
        if ($mm < 1 || $mm > 12 || $dd < 1 || $dd > 31) { return null; }
        $year = $yy <= 79 ? 2000 + $yy : 1900 + $yy;
        try { return Carbon::create($year, $mm, $dd)->toDateString(); }
        catch (\Throwable) { return null; }
    }

    private function num($v): ?float
    {
        $v = trim((string) $v);
        return ($v === '' || ! is_numeric($v)) ? null : (float) $v;
    }

    private function norm(?string $name): string
    {
        $name = strtolower(trim((string) $name));
        $name = str_replace(['.', "'", '-'], '', $name);
        $name = preg_replace('/\bst\b/', 'state', $name) ?? $name;
        $name = preg_replace('/\s+/', ' ', $name) ?? $name;
        return trim($name);
    }
}
