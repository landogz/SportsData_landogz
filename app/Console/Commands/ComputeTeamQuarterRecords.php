<?php

namespace App\Console\Commands;

use App\Services\SeasonQuarters;
use App\Services\TeamQuarterHeader;
use App\Support\GameOutcome;
use App\Support\UpsertTouch;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Per-quarter situational splits into team_quarter_records.
 *
 * Companion to compute:situational-records, which aggregates a team's whole
 * history into one row. This one keeps each season's quarters separate so the
 * cards can show a single quarter or a rolling window (Q1-Q2, Q2-Q3, Q3-Q4)
 * by summing rows rather than adding columns.
 *
 * Quarter boundaries come from CfbScheduleQuarter::quarterSizes(), so they
 * match the schedule strip exactly (12 games -> 3/3/3/3, Q3 = games 7-9).
 *
 * Unlike the situational command, a pick 'em counts here: its role has no
 * fav/dog letter, so it lands in home/away and in its own picks bucket rather
 * than being dropped.
 */
class ComputeTeamQuarterRecords extends Command
{
    protected $signature = 'compute:quarter-records
                            {--league= : Only this league id (1 = NFL, 2 = CFB)}
                            {--season= : Only this season, e.g. 2025}';

    protected $description = 'Precompute per-team, per-season, per-quarter Home/Away/Fav/Dog/Pick splits';

    private const LEAGUES = [1, 2];

    public function handle(): int
    {
        $leagues = $this->option('league') !== null
            ? [(int) $this->option('league')]
            : self::LEAGUES;

        foreach ($leagues as $league) {
            $this->computeForLeague($league);
        }

        return 0;
    }

    private function computeForLeague(int $league): void
    {
        $query = DB::table('upcoming_events')
            ->where('league', $league)
            ->whereNotNull('event_id')
            ->where('su', '!=', '')
            ->whereNotNull('season')
            ->where('season', '!=', '');

        if ($this->option('season')) {
            $query->where('season', (string) $this->option('season'));
        }

        $rows = $query->orderBy('game_date')
            ->get(['team_id', 'season', 'game_date', 'su', 'pf_pa', 'ou', 'role', 'team_name']);

        if ($rows->isEmpty()) {
            $this->warn("No completed games for league {$league}.");

            return;
        }

        $records = [];
        $skipped = 0;

        // One bucket per team per season; quarters are within a season.
        $bySeason = $rows->groupBy(fn ($r) => $r->team_id.'|'.$r->season);

        foreach ($bySeason as $key => $games) {
            [$teamId, $season] = explode('|', (string) $key, 2);

            $games = $games->sortBy('game_date')->values()->all();

            // Quarters are fixed windows of game numbers (CFB 1-3/4-6/7-9/
            // 10-12, NFL 1-4/5-8/9-12/13-16), not an even split of however
            // many games a team has played. Bucket each game by its position
            // in the season.
            $byQuarter = [];
            foreach ($games as $i => $game) {
                $quarter = SeasonQuarters::quarterForGame($league, $i + 1);
                if ($quarter !== null) {
                    $byQuarter[$quarter][] = $game;
                }
            }

            foreach ($byQuarter as $quarter => $slice) {
                $tally = array_merge(
                    $this->blankTally(''),
                    $this->blankTally('su_'),
                    $this->blankTally('ou_'),
                );
                $counted = 0;

                foreach ($slice as $game) {
                    $parsed = $this->parseRole((string) $game->role);
                    if ($parsed === null) {
                        $skipped++;
                        continue;
                    }

                    $counted++;

                    // Against the spread, from the role's result letter. A
                    // push has always landed in the loss column here; left as
                    // it is so the ATS figures on the cards do not move.
                    $this->credit($tally, '', $parsed, $parsed['result'] === 'W' ? 'w' : 'l');

                    // Straight up. A tie counts in neither column.
                    $su = GameOutcome::straightUp($game);
                    if ($su === 'W' || $su === 'L') {
                        $this->credit($tally, 'su_', $parsed, $su === 'W' ? 'w' : 'l');
                    }

                    // Over lands in the w column and under in the l column, so
                    // the pair reads overs-unders. An exact push counts in
                    // neither.
                    $ou = GameOutcome::overUnder($game);
                    if ($ou === 'O' || $ou === 'U') {
                        $this->credit($tally, 'ou_', $parsed, $ou === 'O' ? 'w' : 'l');
                    }
                }

                $records[] = array_merge($tally, [
                    'team_id' => (int) $teamId,
                    'league' => $league,
                    'season' => $season,
                    'quarter' => $quarter,
                    'game_range' => SeasonQuarters::label($league, $quarter),
                    'games_counted' => $counted,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if (empty($records)) {
            return;
        }

        // Clear the scope first. Quarter boundaries can change (and did, when
        // they moved from an even split to fixed game windows), so rows the
        // current run no longer produces would otherwise linger with stale
        // ranges that the upsert never revisits.
        $stale = DB::table('team_quarter_records')
            ->where('league', $league)
            ->when($this->option('season'), fn ($q) => $q->where('season', (string) $this->option('season')))
            ->delete();

        if ($stale > 0) {
            $this->line("  cleared {$stale} existing row(s) for league {$league}");
        }

        foreach (array_chunk($records, 500) as $chunk) {
            DB::table('team_quarter_records')->upsert(
                $chunk,
                ['team_id', 'league', 'season', 'quarter'],
                array_merge(
                    ['game_range', 'games_counted', 'updated_at'],
                    array_keys($this->blankTally('')),
                    array_keys($this->blankTally('su_')),
                    array_keys($this->blankTally('ou_')),
                )
            );
        }

        $this->info("✅ league {$league}: ".count($records).' quarter rows written'
            .($skipped > 0 ? " ({$skipped} games skipped — unparseable role)" : ''));

        $this->mirrorToHeaderColumns($league);
    }

    /**
     * Copy each team's selected quarter into the q3_* columns.
     *
     * Those columns are what the Qx header admin screen shows and what the
     * card prefers, and they were only ever written by hand - so a team edited
     * once kept those figures for good while the games moved on underneath.
     * Thirty of thirty-four NFL rows were in that state. Writing them here
     * makes the screen report finished games on its own; an edit still applies
     * and holds until the next run, as it does on the other admin screens.
     *
     * q3_quarter is left alone: it is the operator's choice of which quarter
     * to show, not a count, and this follows it rather than overruling it.
     */
    private function mirrorToHeaderColumns(int $league): void
    {
        $targets = DB::table('team_situational_records')
            ->where('league', $league)
            ->get([
                'team_id', 'q3_quarter',
                'q3_home_w', 'q3_home_l', 'q3_away_w', 'q3_away_l',
                'q3_favs_w', 'q3_favs_l', 'q3_dogs_w', 'q3_dogs_l',
                'q3_game_range', 'q3_year',
            ]);

        if ($targets->isEmpty()) {
            return;
        }

        // Ascending season, keyed last-wins, so each team|quarter holds its
        // most recent season - matching how TeamQuarterHeader picks a row.
        $computed = DB::table('team_quarter_records')
            ->where('league', $league)
            ->whereIn('team_id', $targets->pluck('team_id'))
            ->orderBy('season')
            ->get()
            ->keyBy(fn ($r) => $r->team_id.'|'.$r->quarter);

        $default = TeamQuarterHeader::defaultQuarter($league);
        $written = 0;

        foreach ($targets as $t) {
            $quarter = (int) ($t->q3_quarter ?? 0) ?: $default;
            $row = $computed->get($t->team_id.'|'.$quarter);
            if ($row === null) {
                continue;
            }

            $payload = [
                'q3_home_w' => $row->home_w, 'q3_home_l' => $row->home_l,
                'q3_away_w' => $row->away_w, 'q3_away_l' => $row->away_l,
                'q3_favs_w' => $row->favs_w, 'q3_favs_l' => $row->favs_l,
                'q3_dogs_w' => $row->dogs_w, 'q3_dogs_l' => $row->dogs_l,
                'q3_game_range' => $row->game_range,
                'q3_year' => $row->season,
            ];

            // Skip teams whose mirrored columns already match; otherwise the
            // updated_at bump forces a full-row write every run.
            if (! UpsertTouch::differs($t, $payload)) {
                continue;
            }

            DB::table('team_situational_records')
                ->where('team_id', $t->team_id)->where('league', $league)
                ->update($payload + ['updated_at' => now()]);
            $written++;
        }

        $this->line("  mirrored {$written} row(s) into the Qx header columns");
    }

    /** @return array<string,int> */
    private function blankTally(string $prefix): array
    {
        $out = [];
        foreach (['home', 'away', 'favs', 'dogs', 'picks'] as $bucket) {
            $out["{$prefix}{$bucket}_w"] = 0;
            $out["{$prefix}{$bucket}_l"] = 0;
        }

        return $out;
    }

    /**
     * Put one game into the site and fav/dog buckets for one prefix.
     *
     * Which buckets it belongs to is the same question whichever way the game
     * is being scored, so all three share this. Note the two are independent:
     * a game counts once under home or away, and again under favs or dogs, so
     * FAVS is a team's record as favourite whether at home or on the road.
     * Neutral-site games belong to neither home nor away.
     *
     * @param  array<string,int>  $tally
     * @param  array{site:string,favdog:string,result:string}  $parsed
     */
    private function credit(array &$tally, string $prefix, array $parsed, string $suffix): void
    {
        if ($parsed['site'] === 'H') {
            $tally["{$prefix}home_{$suffix}"]++;
        } elseif ($parsed['site'] === 'A') {
            $tally["{$prefix}away_{$suffix}"]++;
        }

        match ($parsed['favdog']) {
            'F' => $tally["{$prefix}favs_{$suffix}"]++,
            'D' => $tally["{$prefix}dogs_{$suffix}"]++,
            default => $tally["{$prefix}picks_{$suffix}"]++,
        };
    }

    /**
     * Role code: site + fav/dog + result, e.g. HFW.
     * A pick 'em has no fav/dog letter ("RW"), so it parses as favdog 'P'.
     *
     * @return array{site: string, favdog: string, result: string}|null
     */
    private function parseRole(string $role): ?array
    {
        $role = trim($role);

        if (preg_match('/^([HRAN])([FDP])([WLPT])$/', $role, $m)) {
            return [
                'site' => $m[1] === 'R' ? 'A' : $m[1],
                'favdog' => $m[2],
                'result' => $m[3],
            ];
        }

        // Pick 'em recorded without the middle letter, e.g. "RW" / "HL".
        if (preg_match('/^([HRAN])([WLPT])$/', $role, $m)) {
            return [
                'site' => $m[1] === 'R' ? 'A' : $m[1],
                'favdog' => 'P',
                'result' => $m[2],
            ];
        }

        return null;
    }
}
