<?php

namespace App\Services\RomperLobby;

use App\Services\Email\ResultsCenterDataService;
use App\Services\RomperMarquee\RomperMarqueePageService;
use App\Services\TwoMinutes\TwoMinutesService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class RomperLobbyPageService
{
    public function __construct(
        private ResultsCenterDataService $resultsCenter,
        private RomperBuzzContentService $buzzContent,
        private RomperMarqueeContentService $marqueeContent,
        private RomperLiveOddsService $liveOdds,
        private RomperMarqueePageService $marqueePage,
        private MarqueeIndicationsService $marqueeIndications,
        private RomperLobbyDaypartService $daypart,
        private TwoMinutesService $twoMinutes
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
            'chrome' => [
                'eyebrow' => $cfg['chrome']['eyebrow'] ?? 'SportsData Odds',
                'title' => $cfg['chrome']['title'] ?? "Today's Lobby",
                'footnote' => $cfg['chrome']['footnote'] ?? 'SPORTSDATA ODDS · COMMAND CENTER',
            ],
            // Drives the hue on section headers only; see the stylesheet.
            'daypart' => $this->daypart->current(),
            'feeds' => $this->visibleFeeds($cfg['feeds'] ?? []),
            'game_odds' => [
                'live' => $liveOddsPayload['live'] ?? ['packs' => []],
                'yday' => $liveOddsPayload['yday'] ?? ['packs' => []],
                'rotate_ms' => (int) ($liveOddsPayload['rotate_ms'] ?? ($cfg['live_odds_rotate_ms'] ?? 20000)),
            ],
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
            // Tabbed KPI ledgers — Marquee and 4 Core live; the rest reserved.
            'indication_tabs' => $this->buildIndicationTabs($indicationKpis, $core),
            'four_core' => [
                'season' => $core['season'] ?? null,
                'label' => $core['date'] ?? '4 Core',
                'record' => $core['record'] ?? '0-0',
                'profit' => $core['profit'] ?? '0',
                'hit_rate' => $core['hit_rate'] ?? '0%',
                'default_league' => $core['default_league'] ?? null,
                'leagues' => $core['leagues'] ?? [],
                'has_data' => (bool) ($core['has_data'] ?? false),
                'admin_url' => '/fourcore_football',
            ],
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
                    'recap_url' => '/yday?product=2mins',
                ],
                [
                    'title' => 'Marquee',
                    'wins' => $marquee['win'] ?? 0,
                    'loss' => $marquee['loss'] ?? 0,
                    'profit' => $marquee['profit'] ?? '0',
                ],
                [
                    'title' => $core['date'] ?? '4 Core',
                    'wins' => $core['win'] ?? 0,
                    'loss' => $core['loss'] ?? 0,
                    'profit' => $core['profit'] ?? '0',
                    'leagues' => $core['leagues'] ?? [],
                    'recap_url' => '/yday?product=4core',
                ],
            ],
        ];
    }

    /**
     * Feeds a guest is allowed to see.
     *
     * The lobby is public, so a feed pointing at an admin page would send
     * visitors to a login screen. Those entries are dropped instead.
     *
     * @param  array<int, array<string, mixed>>  $feeds
     * @return array<int, array<string, mixed>>
     */
    private function visibleFeeds(array $feeds): array
    {
        if (Auth::check()) {
            return $feeds;
        }

        return array_values(array_filter(
            $feeds,
            static fn (array $feed) => empty($feed['auth'])
        ));
    }

    /** KPI tabs on their own, for callers that don't need the rest of the lobby. */
    public function indicationTabs(array $core): array
    {
        return $this->buildIndicationTabs($this->marqueeIndications->lobbyKpis(), $core);
    }

    /**
     * KPI tabs, each described as two metric groups so one panel template can
     * render ledgers that do not share the Marquee's Risk/ROI vocabulary.
     *
     * @param  array<string, mixed>  $marquee
     * @param  array<string, mixed>  $core
     * @return array<int, array<string, mixed>>
     */
    private function buildIndicationTabs(array $marquee, array $core): array
    {
        return [
            $this->marqueeTab($marquee),
            $this->moneyTab($marquee),
            $this->twoMinutesTab($this->twoMinutes->combined()),
            $this->fourCoreTab($core),
            $this->reservedTab('tendencies', 'Tendencies'),
        ];
    }

    /**
     * Featured capper on the bar-room card (same panel as /romper-marquee).
     *
     * @param  array<string, mixed>  $marquee
     * @return array<string, mixed>
     */
    private function marqueeTab(array $marquee): array
    {
        return [
            'id' => 'marquee',
            'label' => 'Marquee',
            'ready' => true,
            'wheel' => 'MQ',
            'layout' => 'featured',
            'featured' => $this->marqueeFeaturedForKpi(),
            'groups' => [],
            'footnote' => $marquee['week_label'] ?? null,
        ];
    }

    /**
     * Energy / Pleasure $ ledger — former Marquee default, now its own tab.
     *
     * @param  array<string, mixed>  $marquee
     * @return array<string, mixed>
     */
    private function moneyTab(array $marquee): array
    {
        return [
            'id' => 'money',
            'label' => 'Money',
            'ready' => true,
            'wheel' => 'MQ',
            'groups' => [
                $this->metricGroup('Energy', 'energy', [
                    ['label' => 'Risk', 'value' => $marquee['risk_display'] ?? '$0'],
                    ['label' => 'Potential', 'value' => $marquee['potential_display'] ?? '$0'],
                ]),
                $this->metricGroup('Pleasure', 'pleasure', [
                    [
                        'label' => 'Actual',
                        'value' => $marquee['actual_display'] ?? '$0',
                        'tone' => $this->tone((float) ($marquee['actual'] ?? 0)),
                    ],
                    [
                        'label' => 'ROI',
                        'value' => $marquee['roi_display'] ?? '0.0%',
                        'tone' => $this->tone((float) ($marquee['roi'] ?? 0)),
                    ],
                ]),
            ],
            'footnote' => $marquee['week_label'] ?? null,
        ];
    }

    /**
     * Same featured panel as /romper-marquee (photo · odds · ATS/OU/ML · result · matchup).
     *
     * @return array{
     *   name: string,
     *   photo: string,
     *   odds: string,
     *   risk: string,
     *   wager_type: string,
     *   line: string,
     *   result: string,
     *   result_show: bool,
     *   result_emoji: string,
     *   result_display: string,
     *   url: string,
     *   period: string,
     *   away: array{name: string, logo: string},
     *   home: array{name: string, logo: string}
     * }
     */
    private function marqueeFeaturedForKpi(): array
    {
        $page = $this->marqueePage->build();
        $featured = is_array($page['featured'] ?? null) ? $page['featured'] : [];
        $result = strtolower(trim((string) ($featured['result'] ?? '')));
        $resultShow = ! empty($featured['result_show']);
        $resultTone = $resultShow ? match ($result) {
            'win' => 'won',
            'loss' => 'lost',
            'push' => 'push',
            default => 'pending',
        } : 'pending';
        $resultLabel = match ($resultTone) {
            'won' => 'Won',
            'lost' => 'Lost',
            'push' => 'Push',
            default => 'Pending',
        };
        $resultEmoji = $resultShow
            ? (string) ($featured['result_emoji'] ?? '')
            : '';
        $resultDisplay = (string) ($featured['result_display'] ?? ($resultShow && $resultEmoji !== '' ? $resultEmoji : '—'));

        $away = is_array($featured['away'] ?? null) ? $featured['away'] : [];
        $home = is_array($featured['home'] ?? null) ? $featured['home'] : [];
        $awayName = (string) ($away['name'] ?? 'Away');
        $homeName = (string) ($home['name'] ?? 'Home');
        $pickLine = strtolower((string) ($featured['pick_line'] ?? ''));
        $pickSide = '';
        if ($pickLine !== '') {
            if ($awayName !== '' && str_contains($pickLine, strtolower($awayName))) {
                $pickSide = 'away';
            } elseif ($homeName !== '' && str_contains($pickLine, strtolower($homeName))) {
                $pickSide = 'home';
            }
        }

        $l10 = trim((string) ($featured['streak'] ?? ''));
        $yday = trim((string) ($featured['yday'] ?? ''));

        $eventAt = trim((string) ($featured['event_at'] ?? ''));
        $pickLoaded = ($featured['pick_loaded'] ?? true) !== false;
        $graded = in_array($result, ['win', 'loss', 'push', 'rain', 'rain1'], true);
        $started = $eventAt !== '' && Carbon::parse($eventAt)->lte(Carbon::now());
        $seatState = ($pickLoaded && ! $graded && ! $started) ? 'open' : 'locked';

        return [
            'name' => (string) ($featured['name'] ?? 'Featured'),
            'photo' => (string) ($featured['photo'] ?? ''),
            'odds' => (string) ($featured['odds'] ?? '—'),
            'risk' => (string) ($featured['line'] ?? $featured['risk'] ?? '—'),
            'wager_type' => (string) ($featured['wager_type'] ?? ''),
            'line' => (string) ($featured['line'] ?? '—'),
            'result' => (string) ($featured['result'] ?? ''),
            'result_show' => $resultShow,
            'result_emoji' => $resultEmoji,
            'result_display' => $resultDisplay,
            'result_tone' => $resultTone,
            'result_label' => $resultLabel,
            'yday' => $yday,
            'l10' => $l10,
            'pick_side' => $pickSide,
            'event_at' => $eventAt,
            'event_when' => (string) ($featured['event_when'] ?? ''),
            'seat_state' => $seatState,
            'pick_loaded' => $pickLoaded,
            'url' => (string) ($featured['url'] ?? '#'),
            'period' => (string) ($featured['period'] ?? 'yday') === 'last7' ? 'last7' : 'yday',
            'away' => [
                'name' => $awayName,
                'logo' => (string) ($away['logo'] ?? ''),
            ],
            'home' => [
                'name' => $homeName,
                'logo' => (string) ($home['logo'] ?? ''),
            ],
        ];
    }

    /**
     * 2 Mins shares Four Core's wins/losses/profit vocabulary, but its rows are
     * daily reports rather than a running season total, so the figures here are
     * the season summed from /twominutes_overall.
     *
     * @param  array<string, mixed>  $minutes
     * @return array<string, mixed>
     */
    private function twoMinutesTab(array $minutes): array
    {
        $hasData = (bool) ($minutes['has_data'] ?? false);
        $leagues = $minutes['leagues'] ?? [];
        $profit = (string) ($minutes['profit_display'] ?? '0');

        if ($hasData) {
            $footnote = ($minutes['label'] ?? '2 Mins')
                . ' · ' . (int) ($minutes['days'] ?? 0) . ' reports';

            if ($leagues !== []) {
                $footnote .= ' · ' . count($leagues) . ' leagues';
            }

            if (! empty($minutes['latest_label'])) {
                $footnote .= ' · thru ' . $minutes['latest_label'];
            }
        } else {
            $footnote = 'No 2 Mins reports on file yet';
        }

        return [
            'id' => '2mins',
            'label' => '2 Mins',
            'recap_url' => '/yday?product=2mins',
            'ready' => $hasData,
            'wheel' => '2M',
            'groups' => [
                $this->metricGroup('Energy', 'energy', [
                    ['label' => 'Wins', 'value' => (string) (int) ($minutes['win'] ?? 0)],
                    ['label' => 'Loss', 'value' => (string) (int) ($minutes['loss'] ?? 0)],
                ]),
                $this->metricGroup('Pleasure', 'pleasure', [
                    [
                        'label' => 'Profit',
                        'value' => $profit,
                        'tone' => $this->tone($this->numeric($profit)),
                    ],
                    ['label' => 'Hit Rate', 'value' => (int) ($minutes['hit_rate'] ?? 0) . '%'],
                ]),
            ],
            'footnote' => $footnote,
        ];
    }

    /**
     * Four Core keeps its own vocabulary: it records wins, losses and profit
     * rather than the Marquee's staked risk and potential return.
     *
     * @param  array<string, mixed>  $core
     * @return array<string, mixed>
     */
    private function fourCoreTab(array $core): array
    {
        $hasData = (bool) ($core['has_data'] ?? false);
        $wins = (int) ($core['win'] ?? 0);
        $losses = (int) ($core['loss'] ?? 0);
        $profit = (string) ($core['profit'] ?? '0');
        $leagues = $core['leagues'] ?? [];

        $footnote = $hasData
            ? trim(($core['date'] ?? '4 Core') . ' · ' . count($leagues) . ' leagues')
            : 'No Four Core records for this season yet';

        return [
            'id' => '4core',
            'label' => '4 Core',
            'recap_url' => '/yday?product=4core',
            'ready' => $hasData,
            'wheel' => '4C',
            'groups' => [
                $this->metricGroup('Energy', 'energy', [
                    ['label' => 'Wins', 'value' => (string) $wins],
                    ['label' => 'Loss', 'value' => (string) $losses],
                ]),
                $this->metricGroup('Pleasure', 'pleasure', [
                    [
                        'label' => 'Profit',
                        'value' => $profit,
                        'tone' => $this->tone($this->numeric($profit)),
                    ],
                    ['label' => 'Hit Rate', 'value' => (string) ($core['hit_rate'] ?? '0%')],
                ]),
            ],
            'footnote' => $footnote,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function reservedTab(string $id, string $label): array
    {
        return [
            'id' => $id,
            'label' => $label,
            'ready' => false,
            'wheel' => '4C',
            'groups' => [
                $this->metricGroup('Energy', 'energy', [
                    ['label' => 'Risk', 'value' => '$0'],
                    ['label' => 'Potential', 'value' => '$0'],
                ]),
                $this->metricGroup('Pleasure', 'pleasure', [
                    ['label' => 'Actual', 'value' => '$0'],
                    ['label' => 'ROI', 'value' => '0.0%'],
                ]),
            ],
            'footnote' => null,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $metrics
     * @return array<string, mixed>
     */
    private function metricGroup(string $label, string $variant, array $metrics): array
    {
        return [
            'label' => $label,
            'variant' => $variant,
            'metrics' => array_map(static fn (array $metric) => $metric + ['tone' => null], $metrics),
        ];
    }

    private function tone(float $value): ?string
    {
        if ($value > 0) {
            return 'win';
        }

        return $value < 0 ? 'loss' : null;
    }

    private function numeric(string $display): float
    {
        return (float) preg_replace('/[^0-9.\-]/', '', $display);
    }
}
