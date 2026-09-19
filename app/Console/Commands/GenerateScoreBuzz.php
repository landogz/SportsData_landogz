<?php

namespace App\Console\Commands;

use App\Models\ScoreBuzzSeries;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Derive Score Buzz series rows for every team from the app's own game feed
 * (upcoming_events), the same source the situational-records engine uses.
 *
 * This is the fallback source for teams that have no curated head-to-head file:
 * it produces whatever history the database actually holds (currently ~one
 * season), with the real line, score, SU, ATS (from the role code) and O/U.
 *
 * Teams that DO carry a curated deep-history feed (e.g. Ohio State, loaded by
 * scorebuzz:import) are excluded by default so their richer series is not
 * overwritten with the shallow DB-derived version.
 *
 *   php artisan scorebuzz:generate --league=2
 *   php artisan scorebuzz:generate --league=2 --exclude=56 --dry
 */
class GenerateScoreBuzz extends Command
{
    protected $signature = 'scorebuzz:generate
        {--league=2 : 1 = NFL, 2 = CFB}
        {--exclude=56 : Comma-separated team_ids to skip (curated feeds); blank to include all}
        {--upcoming : Also include scheduled games with no result yet (2026 slate)}
        {--dry : Parse and report only, write nothing}';

    protected $description = 'Generate Score Buzz series rows for all teams from upcoming_events';

    public function handle(): int
    {
        $league  = (int) $this->option('league');
        $dry     = (bool) $this->option('dry');
        $exclude = array_filter(array_map('intval', explode(',', (string) $this->option('exclude'))));

        $q = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($j) {
                $j->on('ue1.event_id', '=', 'ue2.event_id')
                  ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.league', $league)
            ->whereNotNull('ue1.event_id')
            ->whereNull('ue1.game_type')          // keep preseason (NFLx) out
            ->whereNotNull('ue2.team_id');        // must have an opponent

        if (! $this->option('upcoming')) {
            $q->where('ue1.su', '!=', '');        // completed games only
        }
        if ($exclude) {
            $q->whereNotIn('ue1.team_id', $exclude);
        }

        $rows = $q->orderBy('ue1.game_date')->get([
            'ue1.team_id', 'ue1.game_date', 'ue1.su', 'ue1.pf_pa', 'ue1.line',
            'ue1.role', 'ue1.ou', 'ue2.team_name as opp_name',
        ]);

        $out = [];
        $skipped = 0;
        foreach ($rows as $r) {
            $foe = $this->cleanFoe($r->opp_name);
            $date = $r->game_date ? Carbon::parse($r->game_date)->toDateString() : null;
            if ($foe === '' || $date === null) { $skipped++; continue; }

            $su = strtoupper(trim((string) $r->su));
            $played = $su !== '' && $su !== 'Z';
            [$ts, $fs] = $this->parseScore($r->pf_pa);
            [$oul, $ouRes] = $this->parseOu($r->ou);

            $out[] = [
                'team_id'    => (int) $r->team_id,
                'league'     => $league,
                'foe_name'   => $foe,
                'game_date'  => $date,
                'line'       => $this->parseLine($r->line),
                'team_score' => $played ? $ts : 0,
                'foe_score'  => $played ? $fs : 0,
                'su'         => $played ? $su : 'Z',
                'ats'        => $played ? $this->atsFromRole($r->role) : 'Z',
                'ou_line'    => $oul,
                'ou_ats'     => $played ? $ouRes : null,
                'played'     => $played,
                'row_order'  => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $teams = collect($out)->pluck('team_id')->unique()->count();
        $this->info(sprintf('Built %d rows for %d teams (%d skipped) from league %d games.',
            count($out), $teams, $skipped, $league));

        if ($dry) {
            $this->table(
                ['team', 'foe', 'date', 'line', 'score', 'su', 'ats', 'ou'],
                array_map(fn ($r) => [
                    $r['team_id'], $r['foe_name'], $r['game_date'], $r['line'],
                    $r['team_score'].'-'.$r['foe_score'], $r['su'], $r['ats'],
                    ($r['ou_line'] ?? '').' '.($r['ou_ats'] ?? ''),
                ], array_slice($out, 0, 15))
            );
            return self::SUCCESS;
        }

        foreach (array_chunk($out, 500) as $chunk) {
            ScoreBuzzSeries::upsert(
                $chunk,
                ['team_id', 'league', 'foe_name', 'game_date'],
                ['line', 'team_score', 'foe_score', 'su', 'ats', 'ou_line', 'ou_ats', 'played', 'updated_at']
            );
        }

        $this->info('Done. score_buzz_series now holds '
            .ScoreBuzzSeries::where('league', $league)->count()." league {$league} rows across "
            .ScoreBuzzSeries::where('league', $league)->distinct('team_id')->count('team_id').' teams.');

        return self::SUCCESS;
    }

    /** Opponent display: drop the "@ "/"vs " site prefix and trailing bullet, uppercase. */
    private function cleanFoe(?string $name): string
    {
        $n = trim((string) $name);
        $n = preg_replace('/^\s*(@|vs\.?|at)\s+/i', '', $n) ?? $n;
        $n = str_replace(['•', '·'], '', $n);
        $n = preg_replace('/\s+/', ' ', trim($n)) ?? $n;
        return strtoupper($n);
    }

    /** "56-3" -> [56, 3]. */
    private function parseScore(?string $pfpa): array
    {
        if (preg_match('/(\d+)\D+(\d+)/', (string) $pfpa, $m)) {
            return [(int) $m[1], (int) $m[2]];
        }
        return [0, 0];
    }

    /** Team-perspective spread. Negative = favored. Trailing "'" = half point. */
    private function parseLine($line): ?float
    {
        $s = strtoupper(trim((string) $line));
        if ($s === '' || $s === 'PK' || $s === 'PICK') { return 0.0; }
        $half = str_contains($s, "'") ? 0.5 : 0.0;
        $s = str_replace("'", '', $s);
        if (! is_numeric($s)) { return null; }
        $v = (float) $s;
        return $v < 0 ? $v - $half : $v + $half;
    }

    /** "45' Und" -> [45.5, "U"]; "55 OVR" -> [55, "O"]. */
    private function parseOu($ou): array
    {
        $s = strtoupper(trim((string) $ou));
        if ($s === '') { return [null, null]; }
        $line = null;
        if (preg_match("/(\d+)(')?/", $s, $m)) {
            $line = (float) $m[1] + (!empty($m[2]) ? 0.5 : 0.0);
        }
        $res = null;
        if (str_contains($s, 'OVR') || str_contains($s, 'OVER')) { $res = 'O'; }
        elseif (str_contains($s, 'UND')) { $res = 'U'; }
        elseif (str_contains($s, 'PUSH') || str_contains($s, 'PSH')) { $res = 'T'; }
        return [$line, $res];
    }

    /** Role code's third letter is the ATS result: W cover, L no-cover, else push. */
    private function atsFromRole(?string $role): ?string
    {
        $r = strtoupper(trim((string) $role));
        if (strlen($r) < 3) { return null; }
        return match ($r[2]) {
            'W' => 'W',
            'L' => 'L',
            'P', 'T' => 'T',
            default => null,
        };
    }
}
