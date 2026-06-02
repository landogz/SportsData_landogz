<?php

namespace App\Services;

use App\Models\MlbGame;
use App\Models\MlbMrt;
use App\Models\MlbQualifier;
use App\Models\MlbTeamStats;
use App\Services\Mlb2026\Mlb2026PnLBoard;
use App\Services\Mlb2026\Mlb2026StatOverrides;
use App\Services\Mlb2026\MlbMrtWaterfallService;
use App\Services\Mlb2026\MlbQualificationRules;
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

        $dayMrt = $this->loadMrtRow($teamId, 'day_' . $dayKey);
        $daySiteMrt = $this->loadMrtRow($teamId, 'day_' . $dayKey . '_' . $siteCode);
        $gameMrt = $this->loadMrtRow($teamId, $gnKey . '_' . $siteCode);

        $mrtRecord = ['w' => 0, 'l' => 0];
        $streakW = 0;
        $streakL = 0;
        $streakDirection = null;
        if ($gameMrt) {
            $mrtRecord = ['w' => (int) $gameMrt->wins, 'l' => (int) $gameMrt->losses];
            $streakW = (int) ($gameMrt->streak_w ?? 0);
            $streakL = (int) ($gameMrt->streak_l ?? 0);
            $streakDirection = $gameMrt->streak_direction;
        }

        $waterfall = app(MlbMrtWaterfallService::class);

        $dayPanel = $waterfall->buildCategoryPanel(
            (int) $stats->{$dayKey . '_w'},
            (int) $stats->{$dayKey . '_l'},
            $dayMrt
        );
        $daySitePanel = $waterfall->buildCategoryPanel(
            (int) $stats->{$dayKey . '_' . $siteCode . '_w'},
            (int) $stats->{$dayKey . '_' . $siteCode . '_l'},
            $daySiteMrt,
            $site === 'home' ? 'Hm' : 'Aw'
        );
        $gameNumPanel = $waterfall->buildCategoryPanel(
            (int) $stats->{$gnKey . '_w'},
            (int) $stats->{$gnKey . '_l'},
            $gameMrt,
            'Game ' . $this->numberToWord($gn)
        );
        $gameSitePanel = $waterfall->buildCategoryPanel(
            (int) $stats->{$gnKey . '_' . $siteCode . '_w'},
            (int) $stats->{$gnKey . '_' . $siteCode . '_l'},
            $gameMrt,
            ($site === 'home' ? 'Hm' : 'Aw') . ' G' . $gn
        );

        $components = [
            'day' => [
                'w'     => (int) $stats->{$dayKey . '_w'},
                'l'     => (int) $stats->{$dayKey . '_l'},
                'label' => $dayPanel['display'],
                'panel' => $dayPanel,
            ],
            'day_site' => [
                'w'     => (int) $stats->{$dayKey . '_' . $siteCode . '_w'},
                'l'     => (int) $stats->{$dayKey . '_' . $siteCode . '_l'},
                'label' => $daySitePanel['display'],
                'panel' => $daySitePanel,
            ],
            'game_number' => [
                'w'     => (int) $stats->{$gnKey . '_w'},
                'l'     => (int) $stats->{$gnKey . '_l'},
                'label' => $gameNumPanel['display'],
                'panel' => $gameNumPanel,
            ],
            'game_number_site' => [
                'w'     => (int) $stats->{$gnKey . '_' . $siteCode . '_w'},
                'l'     => (int) $stats->{$gnKey . '_' . $siteCode . '_l'},
                'label' => $gameSitePanel['display'],
                'panel' => $gameSitePanel,
            ],
        ];

        $result = $this->checkCongruence($components, $mrtRecord);

        $marginConviction = MlbQualificationRules::marginConviction([
            ['w' => $components['day']['w'], 'l' => $components['day']['l']],
            ['w' => $components['day_site']['w'], 'l' => $components['day_site']['l']],
            ['w' => $components['game_number']['w'], 'l' => $components['game_number']['l']],
            ['w' => $components['game_number_site']['w'], 'l' => $components['game_number_site']['l']],
        ]);

        $moneyline = $site === 'home' ? $game->moneyline_home : $game->moneyline_away;

        if (MlbQualificationRules::moneylineDisqualified($moneyline !== null ? (int) $moneyline : null)) {
            $result['qualifies'] = false;
        }

        $recertifyFlag = $result['direction'] === 'good'
            && $result['qualifies']
            && $result['core_ratio'] < self::RATIO_THRESHOLD;

        $coreW = (int) $components['game_number']['w'];
        $coreL = (int) $components['game_number']['l'];
        $mrtDualDisplay = $waterfall->formatMrtDualFromModel($gameMrt);
        $mrtStringRight = $this->extractMrtDualRight($mrtDualDisplay);
        $tabulationDisplay = $coreW . '-' . $coreL . ' | ' . $mrtStringRight;

        $categoryMrtJson = json_encode([
            'dayWeek'    => $dayPanel,
            'siteDay'    => $daySitePanel,
            'gameNum'    => $gameNumPanel,
            'seriesSite' => $gameSitePanel,
        ]);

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
                'conviction_score'     => $marginConviction,
                'qualifies'            => $result['qualifies'],
                'recertify_flag'       => $recertifyFlag,
                'ratio_trend'          => null,
                'ratio_trend_delta'    => null,
                'tabulation_display'   => $tabulationDisplay,
                'direction'            => $result['direction'],
                'moneyline'            => $moneyline,
                'category_mrt_json'    => $categoryMrtJson,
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

    private function extractMrtDualRight(string $dual): string
    {
        $parts = preg_split('/\|/', $dual);
        if (is_array($parts) && isset($parts[1])) {
            return trim($parts[1]);
        }

        return '0-0';
    }

    private function loadMrtRow(string $teamId, string $metric): ?MlbMrt
    {
        $mrt = MlbMrt::where('team_id', $teamId)->where('metric', $metric)->first();
        if (! $mrt) {
            return null;
        }
        $work = clone $mrt;
        Mlb2026StatOverrides::patchMrtRow($work);

        return $work;
    }

    private function checkCongruence(array $components, array $mrt): array
    {
        $positives       = 0;
        $negatives       = 0;
        $convictionScore = 0;
        $maxRatio        = 0.0;

        foreach ($components as $component) {
            $w = (int) $component['w'];
            $l = (int) $component['l'];
            $core = MlbQualificationRules::coreCategory($w, $l);
            $ratio = $core['ratio'];

            if ($core['positive']) {
                $positives++;
                $convictionScore += 2;
            } elseif ($core['negative']) {
                $negatives++;
                $convictionScore -= 2;
            } elseif ($ratio >= 1.0) {
                $convictionScore += 0;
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
        $map = ['', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

        return $map[$dayOfWeek] ?? 'mon';
    }

    private function numberToWord(int $n): string
    {
        return ['', 'One', 'Two', 'Three'][$n] ?? (string) $n;
    }

    public function syncDonBestLines(): void
    {
        app(MlbDonBestOddsSync::class)->sync();
    }

    public function syncOddsTableLines(): int
    {
        return app(MlbOddsTableLineSync::class)->sync();
    }
}
