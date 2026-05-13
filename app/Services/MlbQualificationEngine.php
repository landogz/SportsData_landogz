<?php

namespace App\Services;

use App\Models\MlbGame;
use App\Models\MlbMrt;
use App\Models\MlbQualifier;
use App\Models\MlbTeamStats;
use App\Services\Mlb2026\Mlb2026PnLBoard;
use App\Services\Mlb2026\Mlb2026StatOverrides;
use App\Services\Mlb2026\MlbOddsTableLineSync;
use Carbon\Carbon;

class MlbQualificationEngine
{
    const RATIO_THRESHOLD = 2.5;

    /**
     * Run the qualification model for a calendar day. For the current (or any future) day,
     * only non-final games are evaluated (live 2Mins board). For any past day, all games
     * on that date are included so backfills (yesterday, exports, admin) have rows.
     */
    public function qualifyTodaysGames(?string $date = null): int
    {
        $target        = $date
            ? Carbon::parse($date)->format('Y-m-d')
            : now()->format('Y-m-d');
        $calendarToday = now()->format('Y-m-d');
        $count         = 0;

        $q = MlbGame::query()->whereDate('game_date', $target);
        if ($target >= $calendarToday) {
            $q->where('is_final', false);
        }
        $games = $q->get();

        foreach ($games as $game) {
            foreach (['home', 'away'] as $site) {
                $teamId = $site === 'home' ? $game->home_team_id : $game->away_team_id;
                $this->evaluateTeam($game, $teamId, $site);
                $count++;
            }
        }

        Mlb2026PnLBoard::safeRefresh(2026);

        return $count;
    }

    private function evaluateTeam(MlbGame $game, string $teamId, string $site): void
    {
        $stats = MlbTeamStats::where('team_id', $teamId)->first();
        if (! $stats) {
            return;
        }
        $stats = clone $stats;
        Mlb2026StatOverrides::applyToTeamStats($stats);

        $dayKey   = $this->getDayKey($game->day_of_week);
        $siteCode = $site === 'home' ? 'hm' : 'aw';
        $gn       = $game->game_number_in_series ?: 1;
        $gnKey    = 'g' . $gn;

        $components = [
            'day' => [
                'w'     => (int) $stats->{$dayKey . '_w'},
                'l'     => (int) $stats->{$dayKey . '_l'},
                'label' => $this->getRecordLabel($stats->{$dayKey . '_w'}, $stats->{$dayKey . '_l'}),
            ],
            'day_site' => [
                'w'     => (int) $stats->{$dayKey . '_' . $siteCode . '_w'},
                'l'     => (int) $stats->{$dayKey . '_' . $siteCode . '_l'},
                'label' => $this->getRecordLabel(
                    $stats->{$dayKey . '_' . $siteCode . '_w'},
                    $stats->{$dayKey . '_' . $siteCode . '_l'},
                    $site === 'home' ? 'Hm' : 'Aw'
                ),
            ],
            'game_number' => [
                'w'     => (int) $stats->{$gnKey . '_w'},
                'l'     => (int) $stats->{$gnKey . '_l'},
                'label' => $this->getRecordLabel(
                    $stats->{$gnKey . '_w'},
                    $stats->{$gnKey . '_l'},
                    'Game ' . $this->numberToWord($gn)
                ),
            ],
            'game_number_site' => [
                'w'     => (int) $stats->{$gnKey . '_' . $siteCode . '_w'},
                'l'     => (int) $stats->{$gnKey . '_' . $siteCode . '_l'},
                'label' => $this->getRecordLabel(
                    $stats->{$gnKey . '_' . $siteCode . '_w'},
                    $stats->{$gnKey . '_' . $siteCode . '_l'},
                    ($site === 'home' ? 'Hm' : 'Aw') . ' G' . $gn
                ),
            ],
        ];

        $mrtModel = MlbMrt::where('team_id', $teamId)
            ->where('metric', $gnKey . '_' . $siteCode)
            ->first();

        $mrtRecord = ['w' => 0, 'l' => 0];
        $streakW = 0;
        $streakL = 0;
        if ($mrtModel) {
            $mrtWork = clone $mrtModel;
            Mlb2026StatOverrides::patchMrtRow($mrtWork);
            $mrtRecord = ['w' => (int) $mrtWork->wins, 'l' => (int) $mrtWork->losses];
            $streakW = (int) ($mrtWork->streak_w ?? 0);
            $streakL = (int) ($mrtWork->streak_l ?? 0);
        }

        $result = $this->checkCongruence($components, $mrtRecord);

        $moneyline = $site === 'home' ? $game->moneyline_home : $game->moneyline_away;

        $recertifyFlag = $result['direction'] === 'good'
            && $result['qualifies']
            && $result['core_ratio'] < self::RATIO_THRESHOLD;

        $coreW = (int) $components['game_number']['w'];
        $coreL = (int) $components['game_number']['l'];
        $tabulationDisplay = $coreW . '-' . $coreL . ' | ' . $streakW . '-' . $streakL;

        $mrtDualDisplay = $mrtRecord['w'] . '-' . $mrtRecord['l'] . ' | ' . $streakW . '-' . $streakL;

        MlbQualifier::updateOrCreate(
            ['game_id' => $game->id, 'team_id' => $teamId],
            [
                'game_date'            => $game->game_date,
                'site'                 => $site,
                'day_record'           => $components['day']['label'],
                'day_site_record'      => $components['day_site']['label'],
                'game_number_record'   => $components['game_number']['label'],
                'series_mrt_record'    => $mrtRecord['w'] . '-' . $mrtRecord['l'],
                'mrt_dual_display'     => $mrtDualDisplay,
                'series_site_record'   => $components['game_number_site']['label'],
                'core_ratio'           => $result['core_ratio'],
                'mrt_ratio'            => $result['mrt_ratio'],
                'congruence_score'     => $result['congruence_score'],
                'conviction_score'     => $result['conviction_score'],
                'qualifies'            => $result['qualifies'],
                'recertify_flag'       => $recertifyFlag,
                'ratio_trend'          => null,
                'ratio_trend_delta'    => null,
                'tabulation_display'   => $tabulationDisplay,
                'direction'            => $result['direction'],
                'moneyline'            => $moneyline,
            ]
        );

        if ($recertifyFlag) {
            \Illuminate\Support\Facades\Log::warning('[MLB2026] Recertify flag set', [
                'team_id' => $teamId,
                'game_id' => $game->id,
                'core_ratio' => $result['core_ratio'],
            ]);
        }
    }

    private function checkCongruence(array $components, array $mrt): array
    {
        $positives       = 0;
        $negatives       = 0;
        $convictionScore = 0;
        $maxRatio        = 0.0;

        foreach ($components as $component) {
            $w = $component['w'];
            $l = $component['l'];
            $ratio = $l > 0 ? $w / $l : ($w > 0 ? 99 : 1);

            if ($ratio >= self::RATIO_THRESHOLD) {
                $positives++;
                $convictionScore += 2;
            } elseif ($ratio >= 1.0) {
                $convictionScore += 0;
            } elseif ($ratio < (1 / self::RATIO_THRESHOLD)) {
                $negatives++;
                $convictionScore -= 2;
            } else {
                $convictionScore -= 1;
            }

            $maxRatio = max($maxRatio, $ratio);
        }

        $mrtRatio = $mrt['l'] > 0 ? $mrt['w'] / $mrt['l'] : ($mrt['w'] > 0 ? 99 : 1);
        if ($mrtRatio >= self::RATIO_THRESHOLD) {
            $convictionScore += 1;
        } elseif ($mrtRatio < (1 / self::RATIO_THRESHOLD)) {
            $convictionScore -= 1;
        }

        $direction = null;
        $qualifies = false;
        if ($positives > 0 && $negatives === 0) {
            $direction = 'good';
            $qualifies = true;
        } elseif ($negatives > 0 && $positives === 0) {
            $direction = 'bad';
            $qualifies = true;
        } elseif ($positives > 0 || $negatives > 0) {
            $direction = 'misc';
            $qualifies = true;
        }

        return [
            'qualifies'        => $qualifies,
            'direction'        => $direction,
            'core_ratio'       => round($maxRatio, 2),
            'mrt_ratio'        => round($mrtRatio, 2),
            'congruence_score' => $convictionScore,
            'conviction_score' => $convictionScore,
        ];
    }

    private function getDayKey(?int $dayOfWeek): string
    {
        $map = ['', 'mon','tue','wed','thu','fri','sat','sun'];
        return $map[$dayOfWeek] ?? 'mon';
    }

    private function numberToWord(int $n): string
    {
        return ['', 'One', 'Two', 'Three'][$n] ?? (string) $n;
    }

    /**
     * Stat columns on mlb_team_stats can be null when unset; coalesce to 0 for labels and ratios.
     */
    private function getRecordLabel(mixed $w, mixed $l, string $suffix = ''): string
    {
        $wi   = (int) ($w ?? 0);
        $li   = (int) ($l ?? 0);
        $label = "{$wi}-{$li}";
        return $suffix ? "{$label} {$suffix}" : $label;
    }

    /**
     * DonBest XML — match by MLB gamePk, stored donbest id, or date + teams.
     * @see MlbDonBestOddsSync
     */
    public function syncDonBestLines(): void
    {
        app(MlbDonBestOddsSync::class)->sync();
    }

    /**
     * SportsData `odds` + `teams` → mlb_games moneyline_home / moneyline_away.
     */
    public function syncOddsTableLines(): int
    {
        return app(MlbOddsTableLineSync::class)->sync();
    }
}
