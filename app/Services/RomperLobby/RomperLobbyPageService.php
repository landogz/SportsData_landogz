<?php

namespace App\Services\RomperLobby;

use App\Services\Email\ResultsCenterDataService;
use App\Services\RomperMarquee\RomperMarqueePageService;

class RomperLobbyPageService
{
    public function __construct(
        private ResultsCenterDataService $resultsCenter,
        private RomperBuzzContentService $buzzContent,
        private RomperMarqueeContentService $marqueeContent,
        private RomperLiveOddsService $liveOdds,
        private RomperMarqueePageService $marqueePage,
        private MarqueeIndicationsService $marqueeIndications
    ) {}

    public function build(): array
    {
        $cfg = config('romper_lobby');
        $rc = $this->resultsCenter->get();
        $buzz = $this->buzzContent->get();
        $marqueeUi = $this->marqueeContent->get();
        $liveOddsPayload = $this->liveOdds->forLobby();
        $weatherBanner = $this->marqueePage->weatherBanner();
        $indicationKpis = $this->marqueeIndications->lobbyKpis();

        $core = $rc['core'] ?? [];
        $kpis = $rc['kpis'] ?? [];
        $sdx = $rc['sdx'] ?? [];
        $minutes = $rc['minutes'] ?? [];
        $marquee = $rc['marquee'] ?? [];

        $wins = (int) ($kpis['wins'] ?? 0);
        $losses = (int) ($kpis['losses'] ?? 0);
        $total = $wins + $losses;
        $recapRecord = $total > 0 ? $wins . '-' . $losses : '0-0';
        $recapProfit = $kpis['profit'] ?? '0';

        return [
            'feeds' => $cfg['feeds'] ?? [],
            'live_odds' => $liveOddsPayload['items'] ?? [],
            'live_odds_league' => $liveOddsPayload['league'] ?? 'Odds',
            'live_odds_logo' => $liveOddsPayload['logo'] ?? 'img/logos/default.png',
            'live_picks' => $cfg['live_picks'] ?? [],
            'live_picks_brand' => $cfg['live_picks_brand'] ?? 'SPORTSDATA EXPERTS',
            'chat' => $cfg['chat'] ?? [],
            'matchups' => $cfg['matchups'] ?? [],
            'analyzer' => $cfg['analyzer'] ?? [],
            'buzz' => $buzz,
            'marquee_ui' => $marqueeUi,
            'weather' => $weatherBanner['weather'] ?? [],
            'weather_mood' => $weatherBanner['mood'] ?? 'morning',
            'deep_dive' => [
                'philosophy' => $cfg['deep_dive']['philosophy'] ?? 'Set',
                'profit' => $core['profit'] ?? ($cfg['deep_dive']['profit'] ?? '+0'),
                'cash_flow' => $cfg['deep_dive']['cash_flow'] ?? 'On Track',
            ],
            'recap' => [
                'line' => 'RECAP · ' . $recapRecord . ' · ' . $recapProfit,
            ],
            'kpis' => [
                'wins' => $kpis['wins'] ?? 0,
                'losses' => $kpis['losses'] ?? 0,
                'profit' => $kpis['profit'] ?? '0',
                'hit_rate' => $kpis['hit_rate'] ?? '0%',
            ],
            'marquee_indications' => $indicationKpis,
            // Tabbed KPI ledgers — Marquee live; others reserved for same Risk/ROI/Potential/Actual model.
            'indication_tabs' => $this->buildIndicationTabs($indicationKpis),
            'results' => [
                [
                    'title' => 'SDXperts',
                    'wins' => $sdx['win'] ?? 0,
                    'loss' => $sdx['loss'] ?? 0,
                    'profit' => $sdx['profit'] ?? '0',
                ],
                [
                    'title' => '2 Mins Reports',
                    'wins' => $minutes['win'] ?? 0,
                    'loss' => $minutes['loss'] ?? 0,
                    'profit' => $minutes['profit'] ?? '0',
                ],
                [
                    'title' => 'Marquee',
                    'wins' => $marquee['win'] ?? 0,
                    'loss' => $marquee['loss'] ?? 0,
                    'profit' => $marquee['profit'] ?? '0',
                ],
                [
                    'title' => $core['date'] ?? '4 Core 2026',
                    'wins' => $core['win'] ?? 0,
                    'loss' => $core['loss'] ?? 0,
                    'profit' => $core['profit'] ?? '0',
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $marquee
     * @return array<int, array<string, mixed>>
     */
    private function buildIndicationTabs(array $marquee): array
    {
        $empty = [
            'risk_display' => '$0',
            'roi_display' => '0.0%',
            'potential_display' => '$0',
            'actual_display' => '$0',
            'risk' => 0,
            'roi' => 0,
            'actual' => 0,
            'week_label' => null,
            'ready' => false,
        ];

        return [
            [
                'id' => 'marquee',
                'label' => 'Marquee',
                'ready' => true,
                'kpis' => $marquee + ['ready' => true],
            ],
            [
                'id' => '2mins',
                'label' => '2 Mins',
                'ready' => false,
                'kpis' => $empty,
            ],
            [
                'id' => '4core',
                'label' => '4 Core',
                'ready' => false,
                'kpis' => $empty,
            ],
            [
                'id' => 'tendencies',
                'label' => 'Tendencies',
                'ready' => false,
                'kpis' => $empty,
            ],
        ];
    }
}
