<?php

namespace App\Console\Commands;

use App\Services\SeasonQuarters;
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
            ->get(['team_id', 'season', 'game_date', 'su', 'role', 'team_name']);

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
                $tally = [
                    'home_w' => 0, 'home_l' => 0,
                    'away_w' => 0, 'away_l' => 0,
                    'favs_w' => 0, 'favs_l' => 0,
                    'dogs_w' => 0, 'dogs_l' => 0,
                    'picks_w' => 0, 'picks_l' => 0,
                ];
                $counted = 0;

                foreach ($slice as $game) {
                    $parsed = $this->parseRole((string) $game->role);
                    if ($parsed === null) {
                        $skipped++;
                        continue;
                    }

                    $suffix = $parsed['result'] === 'W' ? 'w' : 'l';
                    $counted++;

                    // Neutral-site games belong to neither home nor away.
                    if ($parsed['site'] === 'H') {
                        $tally['home_'.$suffix]++;
                    } elseif ($parsed['site'] === 'A') {
                        $tally['away_'.$suffix]++;
                    }

                    match ($parsed['favdog']) {
                        'F' => $tally['favs_'.$suffix]++,
                        'D' => $tally['dogs_'.$suffix]++,
                        default => $tally['picks_'.$suffix]++,
                    };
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
                [
                    'game_range', 'games_counted',
                    'home_w', 'home_l', 'away_w', 'away_l',
                    'favs_w', 'favs_l', 'dogs_w', 'dogs_l',
                    'picks_w', 'picks_l', 'updated_at',
                ]
            );
        }

        $this->info("✅ league {$league}: ".count($records).' quarter rows written'
            .($skipped > 0 ? " ({$skipped} games skipped — unparseable role)" : ''));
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
