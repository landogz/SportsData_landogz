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

        $this->refreshQualifierMoneylinesForDate(
            $date ? Carbon::parse($date)->format('Y-m-d') : now()->format('Y-m-d')
        );

        Mlb2026PnLBoard::safeRefresh(2026);

        return $count;
    }

    /**
     * Ensure mlb_qualifiers.moneyline matches mlb_games after odds sync.
     */
    public function refreshQualifierMoneylinesForDate(string $date): void
    {
        MlbQualifier::query()
            ->whereDate('game_date', $date)
            ->with('game')
            ->get()
            ->each(function (MlbQualifier $q) {
                if (! $q->game) {
                    return;
                }
                $ml = $q->site === 'home'
                    ? $q->game->moneyline_home
                    : $q->game->moneyline_away;
                if ($ml === null) {
                    return;
                }
                $ml = (int) $ml;
                if ((int) ($q->moneyline ?? 0) !== $ml) {
                    $q->forceFill(['moneyline' => $ml])->save();
                }
            });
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
                'label' => $dayPanel['core_display'],
                'panel' => $dayPanel,
            ],
            'day_site' => [
                'w'     => (int) $stats->{$dayKey . '_' . $siteCode . '_w'},
                'l'     => (int) $stats->{$dayKey . '_' . $siteCode . '_l'},
                'label' => $daySitePanel['core_display'],
                'panel' => $daySitePanel,
            ],
            'game_number' => [
                'w'     => (int) $stats->{$gnKey . '_w'},
                'l'     => (int) $stats->{$gnKey . '_l'},
                'label' => $gameNumPanel['core_display'],
                'panel' => $gameNumPanel,
            ],
            'game_number_site' => [
                'w'     => (int) $stats->{$gnKey . '_' . $siteCode . '_w'},
                'l'     => (int) $stats->{$gnKey . '_' . $siteCode . '_l'},
                'label' => $gameSitePanel['core_display'],
                'panel' => $gameSitePanel,
            ],
        ];

        $mrtPanels = [
            'day'              => $dayPanel,
            'day_site'         => $daySitePanel,
            'game_number'      => $gameNumPanel,
            'game_number_site' => $gameSitePanel,
        ];

        $coreResult = $this->checkCongruence($components, $mrtRecord);
        $mrtResult  = $this->checkMrtCongruence($mrtPanels, $waterfall);

        $qualifiesCore = $coreResult['qualifies'];
        $qualifiesMrt  = $mrtResult['qualifies'] && ! $qualifiesCore;

        $direction = $coreResult['direction'];
        if (! $qualifiesCore && $qualifiesMrt) {
            $direction = $mrtResult['direction'];
        }
        if ($direction === 'pure') {
            $direction = 'misc';
        }

        $qualifies = $qualifiesCore || $qualifiesMrt;

        $marginConviction = MlbQualificationRules::marginConviction([
            ['w' => $components['day']['w'], 'l' => $components['day']['l']],
            ['w' => $components['day_site']['w'], 'l' => $components['day_site']['l']],
            ['w' => $components['game_number']['w'], 'l' => $components['game_number']['l']],
            ['w' => $components['game_number_site']['w'], 'l' => $components['game_number_site']['l']],
        ]);

        $moneyline = $site === 'home' ? $game->moneyline_home : $game->moneyline_away;

        if (MlbQualificationRules::moneylineDisqualified($moneyline !== null ? (int) $moneyline : null)) {
            $qualifies = false;
        }

        $recertifyFlag = $direction === 'good'
            && $qualifies
            && $coreResult['core_ratio'] < self::RATIO_THRESHOLD;

        $seriesCoreW = (int) $components['game_number_site']['w'];
        $seriesCoreL = (int) $components['game_number_site']['l'];
        $mrtDualDisplay = $waterfall->formatSeriesMrtDual($seriesCoreW, $seriesCoreL, $gameMrt);
        $mrtStringRight = $this->extractMrtDualRight($mrtDualDisplay);
        $coreW = (int) $components['game_number']['w'];
        $coreL = (int) $components['game_number']['l'];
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
                'core_ratio'           => $coreResult['core_ratio'],
                'mrt_ratio'            => $mrtResult['mrt_ratio'] ?? $coreResult['mrt_ratio'],
                'congruence_score'     => $coreResult['congruence_score'],
                'conviction_score'     => $marginConviction,
                'qualifies'            => $qualifies,
                'qualifies_core'       => $qualifiesCore,
                'qualifies_mrt'        => $qualifiesMrt,
                'recertify_flag'       => $recertifyFlag,
                'ratio_trend'          => null,
                'ratio_trend_delta'    => null,
                'tabulation_display'   => $tabulationDisplay,
                'direction'            => $direction,
                'moneyline'            => $moneyline,
                'category_mrt_json'    => $categoryMrtJson,
            ]
        );

        if ($recertifyFlag) {
            try {
                \Illuminate\Support\Facades\Log::warning('[MLB2026] Recertify flag set', [
                    'team_id' => $teamId,
                    'game_id' => $game->id,
                    'core_ratio' => $coreResult['core_ratio'],
                ]);
            } catch (\Throwable $e) {
                // Do not abort qualify when storage/logs is not writable (common on EC2 cron).
            }
        }
    }

    /**
     * MRT Goal Room only (step 2) — qualifies when no Core qualifier (v1.4 Cubs path).
     *
     * @param  array<string, array>  $mrtPanels
     */
    private function checkMrtCongruence(array $mrtPanels, MlbMrtWaterfallService $waterfall): array
    {
        $positives = 0;
        $negatives = 0;
        $maxRatio  = 0.0;

        foreach ($mrtPanels as $panel) {
            if (! $waterfall->mrtPanelQualifies($panel)) {
                continue;
            }
            $polarity = $waterfall->mrtPanelPolarity($panel);
            if ($polarity['positive']) {
                $positives++;
            } elseif ($polarity['negative']) {
                $negatives++;
            }
            $parts = explode('-', preg_replace('/\s+.*/', '', (string) ($panel['display'] ?? '0-0')));
            $w = (int) ($parts[0] ?? 0);
            $l = (int) ($parts[1] ?? 0);
            $ratio = $l > 0 ? $w / $l : ($w > 0 ? 99.0 : 0.0);
            $maxRatio = max($maxRatio, $ratio);
        }

        $direction = MlbQualificationRules::qualificationDirection($positives, $negatives);
        if ($direction === 'pure') {
            $direction = 'misc';
        }

        return [
            'qualifies'  => $direction !== null,
            'direction'  => $direction,
            'mrt_ratio'  => round($maxRatio, 2),
        ];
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

        $direction = MlbQualificationRules::qualificationDirection($positives, $negatives);
        $qualifies = $direction !== null;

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
