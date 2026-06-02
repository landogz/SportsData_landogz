<?php

namespace App\Services;

use App\Models\MlbGame;
use App\Models\MlbMrt;
use App\Models\MlbTeam;
use App\Models\MlbTeamStats;
use Illuminate\Support\Facades\DB;

/**
 * Recalculates the rolling day/site/game-number records from final games
 * and refreshes the MRT (most recent trend) rows with game sequences (§5).
 */
class MlbStatsCalculator
{
    const MRT_WINDOW = 10;

    const DAY_KEYS = [1 => 'mon', 2 => 'tue', 3 => 'wed', 4 => 'thu', 5 => 'fri', 6 => 'sat', 7 => 'sun'];

    public function recalculateAll(int $seasonYear = 2026): void
    {
        $teamIds = MlbTeam::pluck('team_id')->all();

        foreach ($teamIds as $teamId) {
            $this->recalculateTeam($teamId, $seasonYear);
        }
    }

    public function recalculateTeam(string $teamId, int $seasonYear = 2026): void
    {
        $stats = $this->emptyStatsRow();

        $games = MlbGame::where('is_final', true)
            ->whereYear('game_date', $seasonYear)
            ->where(function ($q) use ($teamId) {
                $q->where('home_team_id', $teamId)->orWhere('away_team_id', $teamId);
            })
            ->orderBy('game_date')
            ->get();

        foreach ($games as $game) {
            $isHome = $game->home_team_id === $teamId;
            $won    = $isHome ? $game->result_home === 'W' : $game->result_away === 'W';
            $postponed = $isHome ? $game->result_home === 'P' : $game->result_away === 'P';
            if ($postponed) {
                continue;
            }

            $dayKey = self::DAY_KEYS[$game->day_of_week] ?? null;
            if (! $dayKey) {
                continue;
            }

            $siteCode = $isHome ? 'hm' : 'aw';
            $wl       = $won ? 'w' : 'l';

            $stats[$dayKey . '_' . $wl]++;
            $stats[$dayKey . '_' . $siteCode . '_' . $wl]++;

            $gn = (int) ($game->game_number_in_series ?? 0);
            $maxGn = max(config('mlb_matrix.series_game_numbers', [1, 2, 3, 4]));
            if ($gn >= 1 && $gn <= $maxGn) {
                $stats['g' . $gn . '_' . $wl]++;
                $stats['g' . $gn . '_' . $siteCode . '_' . $wl]++;
            }
        }

        $stats['team_id']     = $teamId;
        $stats['season_year'] = $seasonYear;

        MlbTeamStats::updateOrCreate(
            ['team_id' => $teamId, 'season_year' => $seasonYear],
            $stats
        );

        $this->recalculateMrt($teamId, $games);
    }

    private function recalculateMrt(string $teamId, $games): void
    {
        $window = (int) config('mlb_matrix.mrt_window', self::MRT_WINDOW);
        $metrics = [];

        foreach ($games->reverse() as $game) {
            $isHome   = $game->home_team_id === $teamId;
            $won      = $isHome ? $game->result_home === 'W' : $game->result_away === 'W';
            $postponed = $isHome ? $game->result_home === 'P' : $game->result_away === 'P';
            if ($postponed) {
                continue;
            }

            $siteCode = $isHome ? 'hm' : 'aw';
            $gn       = (int) ($game->game_number_in_series ?? 0);
            $maxGn    = max(config('mlb_matrix.series_game_numbers', [1, 2, 3, 4]));
            $dayKey   = self::DAY_KEYS[$game->day_of_week] ?? null;
            $ch       = $won ? 'W' : 'L';

            if ($dayKey) {
                $this->pushMrtResult($metrics, 'day_' . $dayKey, $ch, $window);
                $this->pushMrtResult($metrics, 'day_' . $dayKey . '_' . $siteCode, $ch, $window);
            }

            if ($gn >= 1 && $gn <= $maxGn) {
                $this->pushMrtResult($metrics, 'g' . $gn . '_' . $siteCode, $ch, $window);
            }
        }

        DB::transaction(function () use ($teamId, $metrics) {
            MlbMrt::where('team_id', $teamId)->delete();

            foreach ($metrics as $metric => $data) {
                $seq = $data['sequence'] ?? [];
                $head = $seq[0] ?? null;
                $streakW = 0;
                $streakL = 0;
                if ($head === 'W') {
                    foreach ($seq as $c) {
                        if ($c !== 'W') {
                            break;
                        }
                        $streakW++;
                    }
                } elseif ($head === 'L') {
                    foreach ($seq as $c) {
                        if ($c !== 'L') {
                            break;
                        }
                        $streakL++;
                    }
                }

                MlbMrt::create([
                    'team_id'          => $teamId,
                    'metric'           => $metric,
                    'wins'             => $data['w'],
                    'losses'           => $data['l'],
                    'streak_w'         => $streakW,
                    'streak_l'         => $streakL,
                    'streak_direction' => $head,
                    'sequence'         => $seq,
                ]);
            }
        });
    }

    /**
     * @param  array<string, array{w: int, l: int, count: int, sequence: list<string>}>  $metrics
     */
    private function pushMrtResult(array &$metrics, string $metric, string $ch, int $window): void
    {
        if (! isset($metrics[$metric])) {
            $metrics[$metric] = ['w' => 0, 'l' => 0, 'count' => 0, 'sequence' => []];
        }
        if ($metrics[$metric]['count'] >= $window) {
            return;
        }
        if ($ch === 'W') {
            $metrics[$metric]['w']++;
        } else {
            $metrics[$metric]['l']++;
        }
        $metrics[$metric]['count']++;
        $metrics[$metric]['sequence'][] = $ch;
    }

    private function emptyStatsRow(): array
    {
        $row = [];
        foreach (['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'] as $d) {
            $row[$d . '_w'] = 0;
            $row[$d . '_l'] = 0;
            $row[$d . '_hm_w'] = 0;
            $row[$d . '_hm_l'] = 0;
            $row[$d . '_aw_w'] = 0;
            $row[$d . '_aw_l'] = 0;
        }
        foreach (['g1', 'g2', 'g3', 'g4'] as $g) {
            $row[$g . '_w'] = 0;
            $row[$g . '_l'] = 0;
            $row[$g . '_hm_w'] = 0;
            $row[$g . '_hm_l'] = 0;
            $row[$g . '_aw_w'] = 0;
            $row[$g . '_aw_l'] = 0;
        }

        return $row;
    }
}
