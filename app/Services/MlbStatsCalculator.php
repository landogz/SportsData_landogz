<?php

namespace App\Services;

use App\Models\MlbGame;
use App\Models\MlbMrt;
use App\Models\MlbTeam;
use App\Models\MlbTeamStats;
use Illuminate\Support\Facades\DB;

/**
 * Recalculates the rolling day/site/game-number records from final games
 * and refreshes the MRT (most recent trend) rows.
 */
class MlbStatsCalculator
{
    const MRT_WINDOW = 10;
    const DAY_KEYS   = [1 => 'mon', 2 => 'tue', 3 => 'wed', 4 => 'thu', 5 => 'fri', 6 => 'sat', 7 => 'sun'];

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
            if (!$dayKey) {
                continue;
            }

            $siteCode = $isHome ? 'hm' : 'aw';
            $wl       = $won ? 'w' : 'l';

            $stats[$dayKey . '_' . $wl]++;
            $stats[$dayKey . '_' . $siteCode . '_' . $wl]++;

            $gn = $game->game_number_in_series;
            if ($gn >= 1 && $gn <= 3) {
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
        $metrics = [];

        foreach ($games->reverse() as $game) {
            $isHome   = $game->home_team_id === $teamId;
            $won      = $isHome ? $game->result_home === 'W' : $game->result_away === 'W';
            $postponed = $isHome ? $game->result_home === 'P' : $game->result_away === 'P';
            if ($postponed) {
                continue;
            }

            $siteCode = $isHome ? 'hm' : 'aw';
            $gn       = $game->game_number_in_series;

            $bucket = ($gn >= 1 && $gn <= 3)
                ? 'g' . $gn . '_' . $siteCode
                : 'site_' . $siteCode;

            if (! isset($metrics[$bucket])) {
                $metrics[$bucket] = [
                    'w' => 0,
                    'l' => 0,
                    'count' => 0,
                    'sequence' => [],
                ];
            }

            if ($metrics[$bucket]['count'] < self::MRT_WINDOW) {
                $metrics[$bucket][$won ? 'w' : 'l']++;
                $metrics[$bucket]['count']++;
                // Newest-first: reverse() iteration starts at most recent final.
                $metrics[$bucket]['sequence'][] = $won ? 'W' : 'L';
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
                    foreach ($seq as $ch) {
                        if ($ch !== 'W') {
                            break;
                        }
                        $streakW++;
                    }
                } elseif ($head === 'L') {
                    foreach ($seq as $ch) {
                        if ($ch !== 'L') {
                            break;
                        }
                        $streakL++;
                    }
                }
                $streakDirection = $head;

                MlbMrt::create([
                    'team_id'          => $teamId,
                    'metric'           => $metric,
                    'wins'             => $data['w'],
                    'losses'           => $data['l'],
                    'streak_w'         => $streakW,
                    'streak_l'         => $streakL,
                    'streak_direction' => $streakDirection,
                ]);
            }
        });
    }

    private function emptyStatsRow(): array
    {
        $row = [];
        foreach (['mon','tue','wed','thu','fri','sat','sun'] as $d) {
            $row[$d . '_w'] = 0;
            $row[$d . '_l'] = 0;
            $row[$d . '_hm_w'] = 0;
            $row[$d . '_hm_l'] = 0;
            $row[$d . '_aw_w'] = 0;
            $row[$d . '_aw_l'] = 0;
        }
        foreach (['g1','g2','g3'] as $g) {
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
