<?php

namespace App\Console\Commands;

use App\Models\ScoreBuzzSeries;
use App\Support\UpsertTouch;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        {--days= : Only games within this many days either side of today; omit for the whole history}
        {--dry : Parse and report only, write nothing}';

    protected $description = 'Generate Score Buzz series rows for all teams from upcoming_events';

    /**
     * The columns a run can actually change. Everything else on the row is
     * either the key or a timestamp, and comparing against this list is what
     * lets a repeat run write nothing.
     */
    private const DATA_COLUMNS = [
        'line', 'team_score', 'foe_score', 'su', 'ats', 'ou_line', 'ou_ats', 'played',
    ];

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

        // On a timer this must only look at games that can still change.
        // Day bounds rather than whereDate(), which would stop the index
        // being used on a table this size.
        $days = $this->option('days');
        if ($days !== null && $days !== '') {
            $q->whereBetween('ue1.game_date', [
                Carbon::today()->subDays((int) $days)->startOfDay(),
                Carbon::today()->addDays((int) $days)->endOfDay(),
            ]);
        }

        $rows = $q->orderBy('ue1.game_date')->orderBy('ue1.event_id')->get([
            'ue1.team_id', 'ue1.game_date', 'ue1.su', 'ue1.pf_pa', 'ue1.line',
            'ue1.role', 'ue1.ou', 'ue2.team_name as opp_name',
        ]);

        $out = [];
        $skipped = 0;
        $collisions = 0;
        foreach ($rows as $r) {
            $foe = $this->cleanFoe($r->opp_name);
            $date = $r->game_date ? Carbon::parse($r->game_date)->toDateString() : null;
            if ($foe === '' || $date === null) { $skipped++; continue; }

            $su = strtoupper(trim((string) $r->su));
            [$ts, $fs] = $this->parseScore($r->pf_pa);
            // A non-Z SU is not enough on its own: the feed also carries rows
            // with a result but no score yet. Those are 0-0, and counting them
            // as played drags every SU/ATS aggregate toward a phantom blowout.
            $played = $su !== '' && $su !== 'Z' && !((int) $ts === 0 && (int) $fs === 0);
            [$oul, $ouRes] = $this->parseOu($r->ou);

            // The feed holds a handful of games twice for the same team, date
            // and opponent, with different lines and roles - NFL 2025 has 15 of
            // them. Appended blindly they produced two rows with one unique key,
            // each overwriting the other, so every run saw a change and wrote
            // again: a command that could never settle. Keyed here, the later
            // event_id wins and the same input always gives the same output.
            $k = self::key((int) $r->team_id, $foe, $date);

            if (isset($out[$k])) {
                $collisions++;
            }

            $out[$k] = [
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

        if ($collisions > 0) {
            $msg = 'scorebuzz:generate: schedule rows collided on an existing game; the later event_id won.';
            $this->warn(sprintf('  %d %s', $collisions, $msg));
            // On the pipeline nobody reads this command's output - the
            // Kernel calls it through Artisan::call(), which buffers and
            // discards - so anything worth noticing has to reach the log
            // itself. A collision means the feed is holding one game twice.
            Log::warning($msg, ['league' => $league, 'rows' => $collisions]);
        }

        // What is already on file for exactly these games, fetched once. A
        // lookup per row would be thousands of queries on a five-minute timer.
        $existing = $this->existingRows($league, $out);

        $write = [];
        $new = 0;
        $changed = 0;
        $unchanged = 0;

        foreach ($out as $row) {
            $have = $existing[self::key($row['team_id'], $row['foe_name'], $row['game_date'])] ?? null;

            if ($have === null) {
                $new++;
                $write[] = $row;

                continue;
            }

            if (self::differs($have, $row)) {
                $changed++;
                $write[] = $row;
            } else {
                $unchanged++;
            }
        }

        $this->line(sprintf('  new %d / changed %d / unchanged %d', $new, $changed, $unchanged));

        // Only when a run actually writes. A quiet tick is the normal case
        // on a five-minute timer and has no business in the log; a run that
        // writes every time is the thing worth being able to see.
        if ($new + $changed > 0) {
            Log::info('scorebuzz:generate wrote rows', [
                'league' => $league, 'new' => $new, 'changed' => $changed, 'unchanged' => $unchanged,
            ]);
        }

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

        foreach (array_chunk($write, 500) as $chunk) {
            ScoreBuzzSeries::upsert(
                $chunk,
                ['team_id', 'league', 'foe_name', 'game_date'],
                // updated_at is bumped only when a data column really moves,
                // so a repeat run writes nothing at all - the binlog growth
                // in docs/incident-2026-09-21-binlog-growth.md started exactly
                // here, with a timestamp assigned unconditionally.
                UpsertTouch::updateList(self::DATA_COLUMNS)
            );
        }

        $this->info('Done. score_buzz_series now holds '
            .ScoreBuzzSeries::where('league', $league)->count()." league {$league} rows across "
            .ScoreBuzzSeries::where('league', $league)->distinct('team_id')->count('team_id').' teams.');

        return self::SUCCESS;
    }

    /**
     * Has anything on this game actually moved?
     *
     * UpsertTouch::differs() compares as strings, which is right for text but
     * wrong for this table: MySQL hands a decimal(5,1) back as "-7.0" while PHP
     * casts the same -7.0 to "-7", and false casts to "" rather than "0".
     * Compared as strings every whole-number line looks changed and the command
     * rewrites the season on every run - the exact thing this is here to stop.
     *
     * @param  array<string,mixed>  $built
     */
    private static function differs(object $have, array $built): bool
    {
        foreach (self::DATA_COLUMNS as $c) {
            $a = $have->{$c} ?? null;
            $b = $built[$c] ?? null;

            if (($a === null) !== ($b === null)) {
                return true;
            }
            if ($a === null) {
                continue;
            }

            if ($c === 'line' || $c === 'ou_line') {
                // Stored to one decimal place, so anything finer than that is
                // not a real difference.
                if (abs((float) $a - (float) $b) >= 0.05) {
                    return true;
                }
            } elseif ((int) $a !== (int) $b && ! is_string($b)) {
                return true;
            } elseif (is_string($b) && (string) $a !== (string) $b) {
                return true;
            }
        }

        return false;
    }

    /**
     * The unique key, matched the way MySQL matches it.
     *
     * The table collates case- and accent-insensitively, so a stored
     * "SAN JOSé STATE" and an incoming "SAN JOSE STATE" are one row to the
     * unique index. Comparing the bytes in PHP instead reported four rows as
     * new on every single run while the upsert quietly updated them, so the
     * key is folded down to what the index actually compares.
     */
    private static function key(int $teamId, string $foe, string $date): string
    {
        $foe = (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $foe);
        $foe = preg_replace('/[^A-Z0-9]/', '', strtoupper($foe)) ?? $foe;

        return $teamId.'|'.$foe.'|'.$date;
    }

    /**
     * The rows already on file for exactly the games just built, in one query.
     *
     * Bounded by the dates actually in hand rather than by the whole table, so
     * a five-minute run with --days reads a few hundred rows and not the season.
     *
     * @param  list<array<string,mixed>>  $out
     * @return array<string,object>
     */
    private function existingRows(int $league, array $out): array
    {
        if ($out === []) {
            return [];
        }

        $dates = array_unique(array_column($out, 'game_date'));

        $rows = DB::table('score_buzz_series')
            ->where('league', $league)
            ->whereBetween('game_date', [min($dates), max($dates)])
            ->whereIn('team_id', array_unique(array_column($out, 'team_id')))
            ->get(array_merge(['team_id', 'foe_name', 'game_date'], self::DATA_COLUMNS));

        $byKey = [];

        foreach ($rows as $r) {
            $byKey[self::key((int) $r->team_id, $r->foe_name, substr((string) $r->game_date, 0, 10))] = $r;
        }

        return $byKey;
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
