<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Precomputes per-team situational ATS (against the spread) win-loss splits
 * into team_situational_records, read by the CFB/NFL 2026 pages instead of
 * the old hardcoded "ATS RESULTS VS ALL FOES" boxes.
 *
 * Site (Home/Away) is derived from the '@ ' prefix on the row's own
 * team_name (upcoming_events.side is never populated) — NOT from role's
 * first letter, which is inverted from true home/away for ~90% of rows
 * (a long-standing naming quirk in the upstream WLP formula: role starts
 * with 'H' when the team was actually AWAY, and 'R' when actually HOME).
 *
 * Favorite/Dog and the ATS result are read from role's trailing
 * "[F|D][W|L|P|T]" pattern, which IS reliable. Roughly 1.5% of rows have a
 * malformed role (stray line values, or missing the fav/dog letter) and are
 * skipped entirely rather than risk polluting the counts.
 */
class ComputeTeamSituationalRecords extends Command
{
    protected $signature = 'compute:situational-records';

    protected $description = 'Precompute per-team situational ATS splits (Home/Away/Fav/Dog/OffWin/FOE/Revenge)';

    private const LEAGUES = [1, 2];

    public function handle(): int
    {
        foreach (self::LEAGUES as $league) {
            $this->computeForLeague($league);
        }

        return 0;
    }

    private function computeForLeague(int $league): void
    {
        $rows = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.league', $league)
            ->whereNotNull('ue1.event_id')
            ->where('ue1.su', '!=', '')
            ->orderBy('ue1.game_date')
            ->get([
                'ue1.team_id',
                'ue1.event_id',
                'ue1.game_date',
                'ue1.su',
                'ue1.role',
                'ue1.team_name',
                'ue2.team_id as opp_team_id',
            ]);

        // Index every team's own chronological game list once, reused for
        // both "this team's previous game" and "the opponent's previous
        // game" lookups.
        $gamesByTeam = $rows->groupBy('team_id')
            ->map(fn ($games) => $games->sortBy('game_date')->values());

        // Teams whose record was hand-edited via the admin "ATS Results vs
        // All Foes" page — don't let this recompute clobber those edits.
        $manuallyLocked = DB::table('team_situational_records')
            ->where('league', $league)
            ->where('is_manual', true)
            ->pluck('team_id')
            ->flip();

        $records = [];

        foreach ($gamesByTeam as $teamId => $games) {
            if (isset($manuallyLocked[$teamId])) {
                continue;
            }
            $stats = $this->blankStats();
            $prevSu = null;
            $prevSite = null; // 'H' or 'A', site of the last completed game

            foreach ($games as $idx => $game) {
                $isHome = str_starts_with(trim((string) $game->team_name), '@');
                $hasResult = trim((string) $game->su) !== '';

                $parsed = $this->parseRole((string) $game->role);
                if ($parsed === null) {
                    if ($hasResult) {
                        $prevSu = trim((string) $game->su);
                        $prevSite = $isHome ? 'H' : 'A';
                    }
                    continue;
                }

                $isFav = $parsed['favdog'] === 'F';
                $win = $parsed['result'] === 'W';
                $loss = $parsed['result'] === 'L';

                if ($win || $loss) {
                    $key = $win ? 'w' : 'l';

                    if ($isHome) {
                        $stats['home'][$key]++;
                        $stats[$isFav ? 'hfav' : 'hdog'][$key]++;
                    } else {
                        $stats['away'][$key]++;
                        $stats[$isFav ? 'afav' : 'adog'][$key]++;
                    }

                    if ($prevSu === 'W') {
                        $stats['offwin'][$key]++;
                    } elseif ($prevSu === 'L') {
                        $stats['offloss'][$key]++;
                    }

                    if ($isHome && $prevSite === 'A') {
                        $stats['hmoffaway'][$key]++;
                    } elseif (! $isHome && $prevSite === 'H') {
                        $stats['awoffhome'][$key]++;
                    } elseif ($isHome && $prevSite === 'H') {
                        $stats['bbhome'][$key]++;
                    } elseif (! $isHome && $prevSite === 'A') {
                        $stats['bbaway'][$key]++;
                    }

                    $foePrevSu = $this->findPrevSu($gamesByTeam, $game->opp_team_id, $game->game_date);
                    if ($foePrevSu === 'W') {
                        $stats['foeoffwin'][$key]++;
                    } elseif ($foePrevSu === 'L') {
                        $stats['foeoffloss'][$key]++;
                    }

                    $priorMeetingSu = $this->findPriorMeetingSu($games, $idx, $game->opp_team_id);
                    if ($priorMeetingSu === 'L') {
                        $stats[$isHome ? 'hrvng' : 'arvng'][$key]++;
                    }
                }

                if ($hasResult) {
                    $prevSu = trim((string) $game->su);
                    $prevSite = $isHome ? 'H' : 'A';
                }
            }

            $records[] = array_merge(
                ['team_id' => $teamId, 'league' => $league, 'created_at' => now(), 'updated_at' => now()],
                $this->flatten($stats)
            );
        }

        if (empty($records)) {
            return;
        }

        DB::table('team_situational_records')->upsert(
            $records,
            ['team_id', 'league'],
            array_merge(array_keys($this->flatten($this->blankStats())), ['updated_at'])
        );

        $this->info("✅ Situational records computed for league {$league} (" . count($records) . ' teams).');
    }

    /**
     * @return array{favdog: string, result: string}|null
     */
    private function parseRole(string $role): ?array
    {
        $role = trim($role);
        if ($role === '' || ! preg_match('/^[A-Z]*([FD])([WLPT])$/', $role, $m)) {
            return null;
        }

        return ['favdog' => $m[1], 'result' => $m[2]];
    }

    /**
     * The most recent straight-up result (W/L) a team posted strictly
     * before the given date, or null if none/unplayed.
     */
    private function findPrevSu($gamesByTeam, $teamId, $beforeDate): ?string
    {
        $games = $gamesByTeam[$teamId] ?? null;
        if ($games === null) {
            return null;
        }

        $last = null;
        foreach ($games as $g) {
            if ($g->game_date >= $beforeDate) {
                break;
            }
            $su = trim((string) $g->su);
            if ($su !== '') {
                $last = $su;
            }
        }

        return $last;
    }

    /**
     * Straight-up result of this team's most recent PRIOR meeting with the
     * same opponent (any earlier game in $games before $idx), or null if
     * they haven't played before.
     */
    private function findPriorMeetingSu($games, int $idx, $opponentTeamId): ?string
    {
        for ($i = $idx - 1; $i >= 0; $i--) {
            if ($games[$i]->opp_team_id == $opponentTeamId) {
                $su = trim((string) $games[$i]->su);
                return $su !== '' ? $su : null;
            }
        }

        return null;
    }

    private function blankStats(): array
    {
        $categories = ['home', 'away', 'hfav', 'hdog', 'afav', 'adog', 'offwin', 'offloss', 'foeoffwin', 'foeoffloss', 'hrvng', 'arvng', 'hmoffaway', 'awoffhome', 'bbhome', 'bbaway'];

        return array_fill_keys($categories, ['w' => 0, 'l' => 0]);
    }

    private function flatten(array $stats): array
    {
        $flat = [];
        foreach ($stats as $category => $counts) {
            $flat["{$category}_w"] = $counts['w'];
            $flat["{$category}_l"] = $counts['l'];
        }

        return $flat;
    }
}
