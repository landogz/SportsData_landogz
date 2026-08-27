<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Puts SU, PF-PA and ROLE back on the team they belong to, from evidence.
 *
 * The sync used to write these from the opponent's side, so a team's row held
 * its foe's game. This repairs that, but only where the true result can be
 * proved. An earlier version of this command guessed - it swapped a pair when
 * the role's result letter disagreed with the scoreline - and that was wrong
 * twice over: the check passes on rows that are wrong in a matching way, and a
 * blind pass also flipped rows that were already right. Guessing at results is
 * worse than leaving them, so this only writes what it can source.
 *
 * Two sources, in order:
 *
 *  1. scores + odds. scores gives home_score/away_score for the event and odds
 *     gives each team's side, so the result is determined. This is the best
 *     evidence but only survives while an event is in the feed.
 *  2. A Pro-Football-Reference season export, passed with --pfr. Covers a full
 *     NFL season of finished games.
 *
 * Rows with neither are reported and left untouched.
 */
class FixReversedResults extends Command
{
    protected $signature = 'fix:reversed-results
        {--season= : Limit to one season}
        {--league= : Limit to one league id}
        {--pfr= : Path to a Pro-Football-Reference season export}
        {--write : Apply; without it the command only reports}';

    protected $description = 'Correct SU, PF-PA and ROLE from scores/odds or a reference export';

    public function handle(): int
    {
        $write = (bool) $this->option('write');

        $truth = $this->fromScores() + $this->fromPfr();

        $q = DB::table('upcoming_events')
            ->whereNotNull('su')->whereIn('su', ['W', 'L', 'T']);

        if ($this->option('season')) {
            $q->where('season', $this->option('season'));
        }
        if ($this->option('league')) {
            $q->where('league', $this->option('league'));
        }

        $rows = $q->get(['id', 'event_id', 'team_id', 'game_date', 'su', 'pf_pa', 'line', 'role']);

        $changed = [];
        $agreed = 0;
        $noEvidence = 0;

        foreach ($rows as $r) {
            $key = $this->key($r->team_id, $r->game_date);
            $fact = $truth[$key] ?? null;

            if (! $fact) {
                $noEvidence++;

                continue;
            }

            [$ours, $theirs, $away] = $fact;

            $line = trim((string) $r->line);
            $lineNum = self::parseLine($line) ?? 0.0;

            $su = $ours > $theirs ? 'W' : ($ours < $theirs ? 'L' : 'T');
            $pf = $ours.'-'.$theirs;

            $favDog = $lineNum == 0.0 ? 'P' : ($lineNum < 0 ? 'F' : 'D');

            $margin = $ours + $lineNum - $theirs;
            $ats = $margin > 0 ? 'W' : ($margin < 0 ? 'L' : 'P');

            $role = ($away ? 'R' : 'H').$favDog.$ats;

            if ($r->su === $su && (string) $r->pf_pa === $pf && (string) $r->role === $role) {
                $agreed++;

                continue;
            }

            $changed[] = compact('su', 'pf', 'role') + [
                'id' => $r->id,
                'was' => sprintf('%s %s %s', $r->su, $r->pf_pa, $r->role),
            ];
        }

        printf("  rows examined     : %d\n", count($rows));
        printf("  already correct   : %d\n", $agreed);
        printf("  to correct        : %d\n", count($changed));
        printf("  no evidence, left : %d\n", $noEvidence);

        foreach (array_slice($changed, 0, 8) as $c) {
            printf("    id=%-8s %-22s -> %s %s %s\n", $c['id'], $c['was'], $c['su'], $c['pf'], $c['role']);
        }

        if (! $write) {
            $this->comment('Dry run — re-run with --write to apply.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($changed) {
            foreach ($changed as $c) {
                DB::table('upcoming_events')->where('id', $c['id'])->update([
                    'su' => $c['su'], 'pf_pa' => $c['pf'], 'role' => $c['role'],
                    'updated_at' => now(),
                ]);
            }
        });

        $this->info(sprintf('Corrected %d rows.', count($changed)));

        return self::SUCCESS;
    }

    /**
     * A trailing apostrophe is this system's half point, the same notation the
     * OU column uses - "-3'" is -3.5, not a non-numeric string. Treating it as
     * unparseable made 67 lines read as zero, so every one of them took a P for
     * pick when it was a favourite or a dog.
     */
    public static function parseLine(?string $line): ?float
    {
        $line = trim((string) $line);
        if ($line === '') {
            return null;
        }

        $half = str_ends_with($line, "'");
        $line = rtrim($line, "'");

        if (! is_numeric($line)) {
            return null;
        }

        $value = (float) $line;

        return $half ? $value + ($value < 0 ? -0.5 : 0.5) : $value;
    }

    private function key(int $teamId, string $date): string
    {
        return $teamId.'|'.substr($date, 0, 10);
    }

    /**
     * @return array<string,array{0:int,1:int,2:bool}> team|date => [ours, theirs, away]
     */
    private function fromScores(): array
    {
        $out = [];

        $rows = DB::table('odds as o')
            ->join('scores as s', 'o.event_id', '=', 's.event_id')
            ->whereNotNull('s.home_score')->whereNotNull('s.away_score')
            ->get(['o.team_id', 'o.side', 'o.event_id', 's.home_score', 's.away_score']);

        foreach ($rows as $r) {
            $date = DB::table('upcoming_events')
                ->where('event_id', $r->event_id)->where('team_id', $r->team_id)
                ->value('game_date');
            if (! $date) {
                continue;
            }

            $away = strtoupper((string) $r->side) === 'AWAY';
            $out[$this->key((int) $r->team_id, $date)] = $away
                ? [(int) $r->away_score, (int) $r->home_score, true]
                : [(int) $r->home_score, (int) $r->away_score, false];
        }

        $this->line(sprintf('  evidence from scores+odds: %d rows', count($out)));

        return $out;
    }

    /** @return array<string,array{0:int,1:int,2:bool}> */
    private function fromPfr(): array
    {
        $path = $this->option('pfr');
        if (! $path || ! is_file($path)) {
            return [];
        }

        $roster = [];
        foreach (glob(resource_path('views/pages/sub-tables-2026_dynamic/*.blade.php')) as $f) {
            if (preg_match("#'teamId'\s*=>\s*(\d+)#", file_get_contents($f), $m)) {
                $roster[strtoupper(preg_replace('/[^A-Za-z0-9]/', '', basename($f, '.blade.php')))] = (int) $m[1];
            }
        }
        $alias = ['TAMPABAYBUCCANEERS' => 'TAMPABAYBUCANEERS', 'LOSANGELESRAMS' => 'LARAMS', 'NEWYORKGIANTS' => 'NYGIANTS'];
        $resolve = function ($n) use ($roster, $alias) {
            $k = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $n));
            $k = $alias[$k] ?? $k;
            if (isset($roster[$k])) { return $roster[$k]; }
            foreach ($roster as $card => $id) {
                if (str_ends_with($card, substr($k, -7))) { return $id; }
            }
            return null;
        };

        $out = [];
        $cur = null;
        foreach (preg_split('/\r\n|\r|\n/', file_get_contents($path)) as $line) {
            if (preg_match('/^\s{2}([A-Z][A-Z0-9 .\'-]+)\s*$/', $line, $m) && ! str_contains($line, 'WEEK')) {
                $cur = $resolve(trim($m[1]));

                continue;
            }
            if ($cur && preg_match('/^\s+WEEK\s+\d+.*?\s(?:Sun|Mon|Tue|Wed|Thu|Fri|Sat)\s+([A-Z][a-z]{2})\s+(\d{1,2})\s+([WLT])\s+(@|vs)\s+(.+?)\s+(\d+)-(\d+)\s*$/', $line, $m)) {
                $year = in_array($m[1], ['Jan', 'Feb'], true) ? 2026 : 2025;
                $date = date('Y-m-d', strtotime("{$m[1]} {$m[2]} {$year}"));
                $out[$this->key($cur, $date)] = [(int) $m[6], (int) $m[7], $m[4] === '@'];
            }
        }

        $this->line(sprintf('  evidence from the reference export: %d rows', count($out)));

        return $out;
    }
}
