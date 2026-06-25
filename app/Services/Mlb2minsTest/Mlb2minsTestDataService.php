<?php

namespace App\Services\Mlb2minsTest;

use App\Models\MlbGame;
use App\Models\MlbQualifier;
use App\Models\MlbTeam;
use App\Services\Mlb2026\Mlb2026MainBoardPresenter;
use App\Services\Mlb2026\Mlb2026PnLBoard;
use App\Services\Mlb2026Admin\Mlb2026AdminGridService;
use App\Services\Mlb2026MoneyMovesOverride\Mlb2026MoneyMovesOverrideService;
use App\Services\Mlb2026\MlbMrtWaterfallService;
use App\Services\Mlb2026\MlbQualificationRules;
use App\Services\Mlb2026\MlbTeamAbbr;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Mlb2minsTestDataService
{
    private const DIVISION_ORDER = [
        'AL East', 'AL Central', 'AL West',
        'NL East', 'NL Central', 'NL West',
    ];

    private const TEAM_COLORS = [
        'BAL' => '#DF4601', 'BOS' => '#BD3039', 'NYY' => '#0C2340', 'TB' => '#092C5C', 'TOR' => '#134A8E',
        'CWS' => '#27251F', 'CLE' => '#00385D', 'DET' => '#0C2340', 'KC' => '#004687', 'MIN' => '#002B5C',
        'HOU' => '#002D62', 'LAA' => '#BA0021', 'OAK' => '#003831', 'SEA' => '#0C2C56', 'TEX' => '#003278',
        'ATL' => '#CE1141', 'MIA' => '#00A3E0', 'NYM' => '#002D72', 'PHI' => '#E81828', 'WSH' => '#AB0003',
        'CHC' => '#0E3386', 'CIN' => '#C6011F', 'MIL' => '#12284B', 'PIT' => '#27251F', 'STL' => '#C41E3A',
        'ARI' => '#A71930', 'COL' => '#333366', 'LAD' => '#005A9C', 'SD' => '#2F241D', 'SF' => '#FD5A1E',
    ];

    public function build(Request $request): array
    {
        $ctx = $this->viewContext($request);
        $viewDate = $ctx['view_date'];

        // Live "today" board must not sit on stale cache (same as /mlb2026 polling).
        if ($ctx['is_viewing_today']) {
            return $this->buildPayload($ctx, $viewDate);
        }

        return Cache::remember(
            'mlb2mins_test:v11:' . $viewDate,
            now()->addSeconds(60),
            fn () => $this->buildPayload($ctx, $viewDate)
        );
    }

    /**
     * @param array{today: string, yesterday: string, view_date: string, is_viewing_today: bool} $ctx
     */
    private function buildPayload(array $ctx, string $viewDate): array
    {
        $isViewingToday = $ctx['is_viewing_today'];

        $scoreboard = DB::table('mlb2026_scoreboard')
            ->where('season_year', 2026)
            ->first();

        $teams = Cache::remember('mlb2mins_test:teams', now()->addHour(), fn () => $this->buildTeamsMap());

        $qualifiers = MlbQualifier::query()
            ->with(['team', 'game.homeTeam', 'game.awayTeam'])
            ->whereDate('game_date', $viewDate)
            ->get();

        $qualifiersByGame = $qualifiers->groupBy('game_id');
        $games = $this->buildGames($viewDate, $qualifiersByGame);
        $qualifications = $this->buildQualificationsFromCollection($qualifiers);
        $qualifications = app(Mlb2026MoneyMovesOverrideService::class)->apply($qualifications, $viewDate);
        $pnlStats     = Mlb2026PnLBoard::statsForViewDate($viewDate);
        $seasonPnl    = Mlb2026PnLBoard::seasonCategoryStats(2026);
        $gradingMetrics = $this->buildGradingMetrics($ctx['today'], $ctx['yesterday']);

        // Always build the same 30-team matrix as /mlb2026 (not game-slate only).
        $boards = Mlb2026MainBoardPresenter::forDate($viewDate);
        $mainBoard = [
            'nl' => Mlb2026MainBoardPresenter::rowsToApi($boards['nl']),
            'al' => Mlb2026MainBoardPresenter::rowsToApi($boards['al']),
        ];

        $dirSeason = $seasonPnl['directional'];
        $ratioSeason = $seasonPnl['ratioBelow'];

        return [
            'games' => $games,
            'teams' => $teams,
            'divisionsOrder' => $this->divisionOrder($teams),
            'mainBoard' => $mainBoard,
            'divisionStandings' => $this->buildDivisionStandings(2026),
            'qualifications' => $qualifications,
            'viewDate' => $viewDate,
            'calendarToday' => $ctx['today'],
            'calendarYesterday' => $ctx['yesterday'],
            'isViewingToday' => $isViewingToday,
            'dayToggleLabel' => $isViewingToday ? "Y'Day" : 'Today',
            'dateLabel' => Carbon::parse($viewDate)->format('m/d'),
            'viewDayName' => Carbon::parse($viewDate)->format('D'),
            'todayDateLabel' => Carbon::parse($ctx['today'])->format('m/d'),
            'yesterdayDateLabel' => Carbon::parse($ctx['yesterday'])->format('m/d'),
            'scoreboard' => $scoreboard,
            'pnl' => [
                'daily'            => $pnlStats['daily'],
                'weekly'           => $pnlStats['weekly'],
                'ratioBelowDaily'  => $pnlStats['ratioBelowDaily'],
                'ratioBelowWeekly' => $pnlStats['ratioBelowWeekly'],
                'directional'      => $dirSeason,
                'ratioBelow'       => $ratioSeason,
                'seasonDollars'    => $dirSeason['dollars'],
                'ratioBelowDollars'=> $ratioSeason['dollars'],
            ],
            'gradingMetrics' => $gradingMetrics,
            'pnlToday' => $gradingMetrics['today'],
            'pnlYesterday' => $gradingMetrics['yesterday'],
            'routes' => [
                'today' => route('mlb2mins-test.index'),
                'yesterday' => route('mlb2mins-test.index', ['date' => 'yesterday']),
                'mlb2026Today' => route('mlb2026.index'),
                'mlb2026Yesterday' => route('mlb2026.index', ['date' => 'yesterday']),
                'qualToday' => route('mlb2026.qualifications'),
                'qualYesterday' => route('mlb2026.qualifications', ['date' => 'yesterday']),
            ],
        ];
    }

    /**
     * @return array{today: string, yesterday: string, view_date: string, is_viewing_today: bool}
     */
    private function viewContext(Request $request): array
    {
        $today = Carbon::today()->format('Y-m-d');
        $yesterday = Carbon::yesterday()->format('Y-m-d');
        // Match /mlb2026: only calendar today or yesterday (ignore ?date=Y-m-d otherwise).
        $d = $request->get('date');
        $viewDate = ($d === $yesterday || $d === 'yesterday') ? $yesterday : $today;

        return [
            'today' => $today,
            'yesterday' => $yesterday,
            'view_date' => $viewDate,
            'is_viewing_today' => $viewDate === $today,
        ];
    }

    /**
     * Qualifications Grading Metrics — calendar today + yesterday from qualifier P&L (admin overrides merged).
     *
     * @return array{
     *   today: array{date: string, label: string, daily: array, weekly: array, last_week: array, ytd: array, pnl: array},
     *   yesterday: array{date: string, label: string, daily: array, weekly: array, last_week: array, ytd: array, pnl: array}
     * }
     */
    private function buildGradingMetrics(string $today, string $yesterday): array
    {
        $admin = app(Mlb2026AdminGridService::class);

        return [
            'today'     => $this->gradingMetricsSlice($admin->panelForViewDate($today), $today, false),
            'yesterday' => $this->gradingMetricsSlice($admin->panelForViewDate($yesterday), $yesterday, true),
        ];
    }

    /**
     * @param  array{view_date: string, daily: array, weekly: array, last_week: array, ytd: array, pnl: array}  $panel
     * @return array{date: string, label: string, daily: array, weekly: array, last_week: array, ytd: array, pnl: array}
     */
    private function gradingMetricsSlice(array $panel, string $date, bool $syncDailyFromGrades): array
    {
        $daily = $panel['daily'] ?? ['w' => 0, 'l' => 0, 'dollars' => 0];
        if ($syncDailyFromGrades) {
            $graded = Mlb2026PnLBoard::statsForViewDate($date)['daily'] ?? [];
            $daily = [
                'w'       => (int) ($graded['w'] ?? 0),
                'l'       => (int) ($graded['l'] ?? 0),
                'dollars' => (int) ($graded['dollars'] ?? 0),
                'manual'  => false,
            ];
        }

        return [
            'date'      => $date,
            'label'     => Carbon::parse($date)->format('m/d'),
            'daily'     => $daily,
            'weekly'    => $panel['weekly'] ?? ['w' => 0, 'l' => 0, 'dollars' => 0],
            'last_week' => $panel['last_week'] ?? ['w' => 0, 'l' => 0, 'dollars' => 0],
            'ytd'       => $panel['ytd'] ?? ['w' => 0, 'l' => 0, 'dollars' => 0],
            'pnl'       => $panel['pnl'] ?? ['w' => 0, 'l' => 0, 'dollars' => 0, 'display' => '0-0 +$0'],
        ];
    }

    /**
     * @return array<string, array{name: string, div: string, abbr: string, color: string, logo: string, logoUrl: string}>
     */
    private function buildTeamsMap(): array
    {
        $map = [];
        $teams = MlbTeam::query()
            ->where(function ($q) {
                $q->whereNull('public_board_visible')->orWhere('public_board_visible', true);
            })
            ->orderBy('name')
            ->get(['team_id', 'name', 'team_nickname', 'abbreviation', 'logo_path', 'division']);

        foreach ($teams as $team) {
            $abbr = MlbTeamAbbr::canonical($team->abbreviation ?: $team->team_id, $team->name);
            $logoPath = $team->logo_path
                ? (str_starts_with((string) $team->logo_path, '/') ? $team->logo_path : '/' . $team->logo_path)
                : '/img/mlblogo/' . $abbr . '.png';
            $name = $team->team_nickname ?: $team->name ?: $abbr;
            $entry = [
                'name' => $name,
                'div' => $team->division ?: 'Other',
                'abbr' => $abbr,
                'color' => self::TEAM_COLORS[$abbr] ?? '#4a5568',
                'logo' => $this->logoInitials($name, $abbr),
                'logoUrl' => $logoPath,
            ];
            $map[$abbr] = $entry;
            $rawId = strtoupper((string) $team->team_id);
            if ($rawId !== '' && $rawId !== $abbr) {
                $map[$rawId] = $entry;
            }
        }

        return $map;
    }

    /**
     * Division standings for CH-3 header hover (season W-L + GB from final games).
     *
     * @return array<string, list<array{team_id: string, name: string, abbr: string, w: int, l: int, pct: string, gb: string, streak: string}>>
     */
    private function buildDivisionStandings(int $seasonYear): array
    {
        $teams = MlbTeam::query()->get()->keyBy('team_id');
        $records = [];

        $games = MlbGame::query()
            ->where('is_final', true)
            ->whereYear('game_date', $seasonYear)
            ->get(['home_team_id', 'away_team_id', 'result_home', 'result_away']);

        foreach ($games as $game) {
            foreach ([
                ['tid' => $game->home_team_id, 'res' => $game->result_home],
                ['tid' => $game->away_team_id, 'res' => $game->result_away],
            ] as $side) {
                $tid = (string) ($side['tid'] ?? '');
                if ($tid === '' || $side['res'] === 'P' || $side['res'] === null) {
                    continue;
                }
                if (! isset($records[$tid])) {
                    $records[$tid] = ['w' => 0, 'l' => 0];
                }
                if ($side['res'] === 'W') {
                    $records[$tid]['w']++;
                } elseif ($side['res'] === 'L') {
                    $records[$tid]['l']++;
                }
            }
        }

        if ($records === []) {
            return [];
        }

        $byDiv = [];
        foreach ($records as $tid => $rec) {
            $team = $teams->get($tid);
            if (! $team) {
                continue;
            }
            $div = (string) ($team->division ?? '');
            if ($div === '') {
                continue;
            }
            $w = (int) $rec['w'];
            $l = (int) $rec['l'];
            $byDiv[$div][] = [
                'team_id' => $tid,
                'name' => (string) $team->name,
                'abbr' => MlbTeamAbbr::canonical($team->abbreviation, $team->name),
                'w' => $w,
                'l' => $l,
                'pct' => $w + $l > 0 ? number_format($w / ($w + $l), 3) : '.000',
                'gb' => '—',
                'streak' => '—',
            ];
        }

        $out = [];
        foreach (self::DIVISION_ORDER as $div) {
            if (empty($byDiv[$div])) {
                continue;
            }
            usort($byDiv[$div], static function (array $a, array $b): int {
                $pctA = $a['w'] + $a['l'] > 0 ? $a['w'] / ($a['w'] + $a['l']) : 0;
                $pctB = $b['w'] + $b['l'] > 0 ? $b['w'] / ($b['w'] + $b['l']) : 0;
                if ($pctB !== $pctA) {
                    return $pctB <=> $pctA;
                }

                return $b['w'] <=> $a['w'];
            });
            $leaderW = $byDiv[$div][0]['w'];
            $leaderL = $byDiv[$div][0]['l'];
            foreach ($byDiv[$div] as $i => &$row) {
                if ($i === 0) {
                    $row['gb'] = '—';
                    continue;
                }
                $gb = (($leaderW - $row['w']) + ($row['l'] - $leaderL)) / 2;
                $row['gb'] = number_format(max(0, $gb), 1);
            }
            unset($row);
            $out[$div] = $byDiv[$div];
        }

        return $out;
    }

    /**
     * @param array<string, array{name: string, div: string}> $teams
     * @return list<string>
     */
    private function divisionOrder(array $teams): array
    {
        $present = collect($teams)->pluck('div')->unique()->filter()->values()->all();
        $ordered = array_values(array_intersect(self::DIVISION_ORDER, $present));
        $extra = array_diff($present, $ordered);

        return array_merge($ordered, array_values($extra));
    }

    /**
     * @param Collection<int|string, Collection<int, MlbQualifier>> $qualifiersByGame
     * @return list<array<string, mixed>>
     */
    private function buildGames(string $viewDate, Collection $qualifiersByGame): array
    {
        $games = MlbGame::with(['homeTeam', 'awayTeam'])
            ->whereDate('game_date', $viewDate)
            ->orderBy('game_time')
            ->get();

        return $games->map(function (MlbGame $game) use ($qualifiersByGame) {
            $gameQualifiers = $qualifiersByGame->get($game->id, collect());
            $awayQ = $gameQualifiers->firstWhere('team_id', $game->away_team_id);
            $homeQ = $gameQualifiers->firstWhere('team_id', $game->home_team_id);

            if ($awayQ && ! $awayQ->relationLoaded('game')) {
                $awayQ->setRelation('game', $game);
            }
            if ($homeQ && ! $homeQ->relationLoaded('game')) {
                $homeQ->setRelation('game', $game);
            }

            return [
                'rot' => (int) ($game->event_id ?? $game->id),
                'away' => $this->normalizeAbbr($game->awayTeam?->abbreviation, $game->awayTeam?->name),
                'home' => $this->normalizeAbbr($game->homeTeam?->abbreviation, $game->homeTeam?->name),
                'awayML' => (int) ($game->moneyline_away ?? 0),
                'homeML' => (int) ($game->moneyline_home ?? 0),
                'awayDayWeek' => $awayQ?->day_record ?? '0-0',
                'homeDayWeek' => $homeQ?->day_record ?? '0-0',
                'awaySiteDay' => $awayQ?->day_site_record ?? '0-0',
                'homeSiteDay' => $homeQ?->day_site_record ?? '0-0',
                'awayGameNum' => $awayQ?->game_number_record ?? '0-0',
                'homeGameNum' => $homeQ?->game_number_record ?? '0-0',
                'awaySeriesMrtPipe' => $awayQ?->mrt_dual_display ?? null,
                'homeSeriesMrtPipe' => $homeQ?->mrt_dual_display ?? null,
                'gameNumber' => (int) ($game->game_number_in_series ?? 1),
                'gameDesc' => ($game->score_away !== null && $game->score_home !== null)
                    ? ((int) $game->score_away) . '-' . ((int) $game->score_home) . ' Game ' . ((int) ($game->game_number_in_series ?? 1))
                    : 'Game ' . ((int) ($game->game_number_in_series ?? 1)),
                'totalLine' => null,
                'awaySeriesMRT' => $awayQ?->series_mrt_record ?? '0-0',
                'homeSeriesMRT' => $homeQ?->series_mrt_record ?? '0-0',
                'awaySeriesMRTb' => $this->extractMrtB($awayQ?->mrt_dual_display),
                'homeSeriesMRTb' => $this->extractMrtB($homeQ?->mrt_dual_display),
                'awaySeriesSite' => $awayQ?->series_site_record ?? '0-0',
                'homeSeriesSite' => $homeQ?->series_site_record ?? '0-0',
                'awayConv' => (int) ($awayQ?->conviction_score ?? 0),
                'homeConv' => (int) ($homeQ?->conviction_score ?? 0),
                'awayResult' => $this->resolveGameResult($game, $awayQ, 'away'),
                'homeResult' => $this->resolveGameResult($game, $homeQ, 'home'),
                'awayMRTs' => $this->buildMrtSidecarsFromQualifier($awayQ),
                'homeMRTs' => $this->buildMrtSidecarsFromQualifier($homeQ),
            ];
        })->values()->all();
    }

    /**
     * @param Collection<int, MlbQualifier> $qualifiers
     * @return array{pure: list<array>, good: list<array>, bad: list<array>, misc: list<array>}
     */
    private function buildQualificationsFromCollection(Collection $qualifiers): array
    {
        $eligible = $qualifiers
            ->filter(fn (MlbQualifier $q) => $q->qualifies && ! $q->recertify_flag)
            ->sortByDesc('conviction_score')
            ->values();

        $pure = $eligible->where('direction', 'pure')->values();
        $good = $eligible->where('direction', 'good')->values();
        $bad = $eligible->where('direction', 'bad')->values();
        $misc = $eligible->where('direction', 'misc')->values();

        return [
            'pure' => $this->mapQualifierCollection($pure),
            'good' => $this->mapQualifierCollection($good),
            'bad'  => $this->mapQualifierCollection($bad),
            'misc' => $this->mapQualifierCollection($misc),
        ];
    }

    /**
     * @param Collection<int, MlbQualifier> $rows
     * @return list<array<string, mixed>>
     */
    private function mapQualifierCollection(Collection $rows): array
    {
        return $rows->map(fn (MlbQualifier $q) => $this->mapQualifier($q))->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function mapQualifier(MlbQualifier $q): array
    {
        $team = $q->team;
        $abbr = MlbTeamAbbr::canonical($team?->abbreviation ?? $q->team_id, $team?->name);
        $ml = $this->resolveMoneyline($q);
        $game = $q->game;
        $gameDesc = '—';
        if ($game) {
            if ($game->score_away !== null && $game->score_home !== null) {
                $gameDesc = ((int) $game->score_away) . '-' . ((int) $game->score_home)
                    . ' Game ' . ((int) ($game->game_number_in_series ?? 1));
            } else {
                $gameDesc = 'Game ' . ((int) ($game->game_number_in_series ?? 1));
            }
        }

        $foeAbbr = '—';
        $foeMl = null;
        if ($game && $q->site) {
            $isHome = $q->site === 'home';
            $foeTeam = $isHome ? $game->awayTeam : $game->homeTeam;
            $foeAbbr = MlbTeamAbbr::canonical(
                $foeTeam?->abbreviation ?? '',
                $foeTeam?->name
            );
            $foeMl = $isHome
                ? ($game->moneyline_away !== null ? (int) $game->moneyline_away : null)
                : ($game->moneyline_home !== null ? (int) $game->moneyline_home : null);
        }

        return [
            'team' => $abbr,
            'ml' => $ml ?? 0,
            'foe' => $foeAbbr,
            'foeMl' => $foeMl,
            'dayWk' => $q->day_record ?? '0-0',
            'siteDy' => $q->day_site_record ?? '0-0',
            'gameNum' => $q->game_number_record ?? '0-0',
            'serMRT' => $q->series_mrt_record ?? '0-0',
            'serMRTb' => $this->extractMrtB($q->mrt_dual_display),
            'serSite' => $q->series_site_record ?? '0-0',
            'conv' => (int) ($q->conviction_score ?? 0),
            'sortGood' => MlbQualificationRules::parseWlRatioSort($q->game_number_record),
            'sortBad' => MlbQualificationRules::parseWlRatioSort($q->game_number_record),
            'gameDesc' => $gameDesc,
            'direction' => $q->direction,
            'lane' => $q->direction,
            'recertify' => (bool) $q->recertify_flag,
            'goodCatCore' => $this->resolveFirstQualCategory($q, true, false),
            'badCatCore' => $this->resolveFirstQualCategory($q, false, false),
            'goodCatMrt' => $this->resolveFirstQualCategory($q, true, true),
            'badCatMrt' => $this->resolveFirstQualCategory($q, false, true),
            'gameResult' => $q->teamResultCode(),
            'foeGameResult' => $this->resolveFoeGameResult($q),
        ];
    }

    private function resolveFoeGameResult(MlbQualifier $q): ?string
    {
        $game = $q->game;
        if (! $game || ! $q->site) {
            return null;
        }

        return $this->resolveGameResult($game, null, $q->site === 'home' ? 'away' : 'home');
    }

    /**
     * First positive or negative category — matches qualification engine (not display-string guess).
     *
     * @return array{key: string, label: string, val: string}|null
     */
    private function resolveFirstQualCategory(MlbQualifier $q, bool $wantPositive, bool $useMrt): ?array
    {
        $defs = [
            ['key' => 'dayWk', 'label' => 'Day/Week', 'core' => $q->day_record, 'mrtKey' => 'dayWeek'],
            ['key' => 'siteDy', 'label' => 'Site Day', 'core' => $q->day_site_record, 'mrtKey' => 'siteDay'],
            ['key' => 'gameNum', 'label' => 'Game Number', 'core' => $q->game_number_record, 'mrtKey' => 'gameNum'],
            ['key' => 'serSite', 'label' => 'Series Site', 'core' => $q->series_site_record, 'mrtKey' => 'seriesSite'],
        ];

        $mrtJson = is_array($q->category_mrt_json) ? $q->category_mrt_json : [];
        $waterfall = app(MlbMrtWaterfallService::class);

        foreach ($defs as $def) {
            if ($useMrt && $q->qualifies_mrt) {
                $panel = $mrtJson[$def['mrtKey']] ?? null;
                if (! is_array($panel) || ! $waterfall->mrtPanelQualifies($panel)) {
                    continue;
                }
                $pol = $waterfall->mrtPanelPolarity($panel);
                if ($wantPositive && ($pol['positive'] ?? false)) {
                    return [
                        'key' => $def['key'],
                        'label' => $def['label'],
                        'val' => (string) ($panel['display'] ?? ''),
                    ];
                }
                if (! $wantPositive && ($pol['negative'] ?? false)) {
                    return [
                        'key' => $def['key'],
                        'label' => $def['label'],
                        'val' => (string) ($panel['display'] ?? ''),
                    ];
                }

                continue;
            }

            if ($useMrt) {
                continue;
            }

            $raw = strip_tags((string) ($def['core'] ?? ''));
            if (! preg_match('/(\d+)\s*-\s*(\d+)/', $raw, $m)) {
                continue;
            }
            $core = MlbQualificationRules::coreCategory((int) $m[1], (int) $m[2]);
            if ($wantPositive && $core['positive']) {
                return ['key' => $def['key'], 'label' => $def['label'], 'val' => $raw];
            }
            if (! $wantPositive && $core['negative']) {
                return ['key' => $def['key'], 'label' => $def['label'], 'val' => $raw];
            }
        }

        return null;
    }

    private function resolveGameResult(MlbGame $game, ?MlbQualifier $q, string $side): ?string
    {
        if ($q) {
            $code = $q->teamResultCode();
            if ($code !== null && $code !== '') {
                return $code;
            }
        }

        $h = $game->score_home;
        $a = $game->score_away;
        if ($h === null || $a === null) {
            return null;
        }

        $gameDay = $game->game_date?->format('Y-m-d') ?? (string) $game->game_date;
        $isPastDate = $gameDay !== '' && $gameDay < Carbon::today()->format('Y-m-d');
        if (! $game->is_final && ! $isPastDate) {
            return null;
        }

        $ih = (int) $h;
        $ia = (int) $a;
        if ($ih === $ia) {
            return 'P';
        }

        if ($side === 'home') {
            return $ih > $ia ? 'W' : 'L';
        }

        return $ia > $ih ? 'W' : 'L';
    }

    private function resolveMoneyline(MlbQualifier $q): ?int
    {
        if ($q->relationLoaded('game') && $q->game) {
            if ($q->site === 'home' && $q->game->moneyline_home !== null) {
                return (int) $q->game->moneyline_home;
            }
            if ($q->site === 'away' && $q->game->moneyline_away !== null) {
                return (int) $q->game->moneyline_away;
            }
        }

        return $q->moneyline !== null ? (int) $q->moneyline : null;
    }

    private function qualifierHasUglyPattern(MlbQualifier $q): bool
    {
        $blob = implode(' ', array_filter([
            strip_tags((string) $q->day_record),
            strip_tags((string) $q->day_site_record),
            strip_tags((string) $q->game_number_record),
            strip_tags((string) $q->series_mrt_record),
            strip_tags((string) $q->series_site_record),
            strip_tags((string) $q->mrt_dual_display),
        ]));

        return (bool) preg_match('/\b(20-\d{1,2}|\d{1,2}-20)\b/', $blob);
    }

    private function normalizeAbbr(?string $abbr, ?string $fallbackName = null): string
    {
        return MlbTeamAbbr::canonical($abbr, $fallbackName);
    }

    /**
     * §5c sidecar payloads: left = full MRT window, right = post-waterfall streak integer.
     *
     * @return array<string, array{left: string, right: string, display: string}>
     */
    private function buildMrtSidecarsFromQualifier(?MlbQualifier $q): array
    {
        $blank = ['left' => '0-0', 'right' => '0-0', 'display' => '0-0'];
        $keys = ['dayWeek', 'siteDay', 'gameNum', 'seriesSite'];
        $out = array_fill_keys($keys, $blank);

        if (! $q) {
            return $out;
        }

        $stored = $q->category_mrt_json;
        if (is_array($stored) && $stored !== []) {
            foreach ($keys as $key) {
                if (! isset($stored[$key]) || ! is_array($stored[$key])) {
                    continue;
                }
                $row = $stored[$key];
                $out[$key] = [
                    'left'    => (string) ($row['left'] ?? '0-0'),
                    'right'   => (string) ($row['right'] ?? '0-0'),
                    'display' => (string) ($row['display'] ?? '0-0'),
                ];
            }

            return $out;
        }

        $window = $q->series_mrt_record ?? '0-0';
        $streak = $this->extractMrtB($q->mrt_dual_display);

        return [
            'dayWeek'    => ['left' => $window, 'right' => $streak, 'display' => $q->day_record ?? '0-0'],
            'siteDay'    => ['left' => $window, 'right' => $streak, 'display' => $q->day_site_record ?? '0-0'],
            'gameNum'    => ['left' => $window, 'right' => $streak, 'display' => $q->game_number_record ?? '0-0'],
            'seriesSite' => ['left' => $window, 'right' => $streak, 'display' => $q->series_site_record ?? '0-0'],
        ];
    }

    private function extractMrtB(?string $mrtDual): string
    {
        if (! is_string($mrtDual) || trim($mrtDual) === '') {
            return '0-0';
        }
        $parts = preg_split('/\|/', strip_tags($mrtDual));
        if (is_array($parts) && isset($parts[1])) {
            $candidate = trim($parts[1]);

            return $candidate !== '' ? $candidate : '0-0';
        }

        return '0-0';
    }

    private function logoInitials(string $name, string $abbr): string
    {
        $parts = preg_split('/\s+/', trim($name));
        if (count($parts) >= 2) {
            return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        }

        return strlen($abbr) >= 2 ? substr($abbr, 0, 2) : $abbr;
    }
}
