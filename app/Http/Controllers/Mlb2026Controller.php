<?php

namespace App\Http\Controllers;

use App\Models\MlbGame;
use App\Models\MlbMrt;
use App\Models\MlbQualifier;
use App\Models\MlbTeam;
use App\Models\MlbTeamStats;
use App\Services\Mlb2026\Mlb2026MainBoardPresenter;
use App\Services\Mlb2026Admin\Mlb2026AdminGridService;
use App\Services\MlbQualificationEngine;
use App\Services\MlbScheduleScraper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Mlb2026Controller extends Controller
{
    /**
     * Main mlb2mins 2026 dashboard.
     * Optional query: ?date=Y-m-d (only calendar today or yesterday are allowed).
     */
    public function index(Request $request)
    {
        $ctx = $this->mlb2minsViewContext($request);

        $viewDate   = $ctx['view_date'];
        $dayToggle  = $ctx['is_viewing_today'] ? "Y'Day" : 'Today';

        $games = MlbGame::with(['homeTeam', 'awayTeam'])
            ->whereDate('game_date', $viewDate)
            ->orderBy('game_time')
            ->get();

        $scoreboard = \Illuminate\Support\Facades\DB::table('mlb2026_scoreboard')
            ->where('season_year', 2026)
            ->first();

        $boards = Mlb2026MainBoardPresenter::forDate($viewDate);

        return view('pages.mlb2026', [
            'boardNl'            => $boards['nl'],
            'boardAl'            => $boards['al'],
            'games'              => $games,
            'viewDate'           => $viewDate,
            'calendarToday'      => $ctx['today'],
            'calendarYesterday'  => $ctx['yesterday'],
            'isViewingToday'     => $ctx['is_viewing_today'],
            'dayToggleLabel'     => $dayToggle,
            'scoreboard'         => $scoreboard,
        ]);
    }

    /**
     * Long-poll endpoint used by the frontend.
     */
    public function poll(Request $request)
    {
        $ctx = $this->mlb2minsViewContext($request);
        if (! $ctx['is_viewing_today']) {
            return response()->json([
                'timestamp'  => time(),
                'qualifiers' => null,
                'view_date'  => $ctx['view_date'],
            ]);
        }

        $lastTs   = (int) $request->get('last_ts', 0);
        $timeout  = 25;
        $start    = time();
        $lastDate = $lastTs ? date('Y-m-d H:i:s', $lastTs) : '1970-01-01 00:00:00';
        $viewDate = $ctx['view_date'];

        while ((time() - $start) < $timeout) {
            $qualifiers = MlbQualifier::with(['team', 'game'])
                ->where('game_date', $viewDate)
                ->where('qualifies', true)
                ->where('recertify_flag', false)
                ->where('updated_at', '>', $lastDate)
                ->orderByDesc('conviction_score')
                ->get();

            if ($qualifiers->isNotEmpty()) {
                $boards = Mlb2026MainBoardPresenter::forDate($viewDate);

                return response()->json([
                    'timestamp'   => time(),
                    'main_board'  => [
                        'nl' => Mlb2026MainBoardPresenter::rowsToApi($boards['nl']),
                        'al' => Mlb2026MainBoardPresenter::rowsToApi($boards['al']),
                    ],
                    'view_date'   => $viewDate,
                ]);
            }

            sleep(2);
        }

        return response()->json([
            'timestamp'  => time(),
            'qualifiers' => null,
            'view_date'  => $viewDate,
        ]);
    }

    /**
     * Manual trigger — admin kicks a full season scrape.
     */
    public function scrape()
    {
        $result = app(MlbScheduleScraper::class)->scrapeFullSchedule();
        return response()->json($result);
    }

    /**
     * Manual trigger — admin runs the qualification engine. Optional body/json: { "date": "Y-m-d" }.
     * Omitted or null: calendar today (non-final games only). Past date: all games on that day (including final).
     */
    public function requalify(Request $request)
    {
        $date = $request->input('date');
        if (is_string($date) && $date !== '') {
            $date = Carbon::parse($date)->format('Y-m-d');
        } else {
            $date = null;
        }
        $engine    = app(MlbQualificationEngine::class);
        $engine->syncOddsTableLines();
        try {
            $engine->syncDonBestLines();
        } catch (\Throwable $e) {
            // DonBest optional; internal odds table is primary
        }
        $count     = $engine->qualifyTodaysGames($date);
        $effective = $date ?: now()->format('Y-m-d');

        return response()->json([
            'evaluated' => $count,
            'date'      => $effective,
        ]);
    }

    /**
     * Admin dashboard — schedule health, stats, qualifiers, line coverage.
     */
    public function admin(Request $request)
    {
        [$from, $to] = $this->parseRange($request);

        $teamCount = MlbTeam::count();

        $totalGames   = MlbGame::count();
        $finalGames   = MlbGame::where('is_final', true)->count();
        $pendingGames = $totalGames - $finalGames;
        $withLines    = MlbGame::whereNotNull('moneyline_home')->count();

        $firstDate = MlbGame::min('game_date');
        $lastDate  = MlbGame::max('game_date');

        $rangeGames = MlbGame::with(['homeTeam', 'awayTeam'])
            ->whereBetween('game_date', [$from, $to])
            ->orderBy('game_date')
            ->orderBy('game_time')
            ->get();

        $qualifiers = MlbQualifier::with('team')
            ->whereBetween('game_date', [$from, $to])
            ->orderByDesc('conviction_score')
            ->get()
            ->groupBy('direction');

        $qualifierTotals = [
            'good' => $qualifiers->get('good', collect())->count(),
            'bad'  => $qualifiers->get('bad',  collect())->count(),
            'misc' => $qualifiers->get('misc', collect())->count(),
        ];

        $qualifierLedger = $this->buildQualifierLedger($from, $to);
        $statsSeason = 2026;
        $mrtRows = MlbMrt::query()
            ->orderBy('team_id')
            ->orderBy('metric')
            ->get();
        $mlbTeamStatsRows = MlbTeamStats::query()
            ->where('season_year', $statsSeason)
            ->orderBy('team_id')
            ->get();
        $mlbTeamLabels = MlbTeam::query()
            ->pluck('name', 'team_id');
        $mlbTeamNicknames = MlbTeam::query()
            ->pluck('team_nickname', 'team_id');
        $mlbStatsDataColumns = $this->mlbTeamStatsDataColumns();

        $adminGridService = app(Mlb2026AdminGridService::class);
        $viewDate = $from === $to ? $from : $to;
        $wlPanels = $adminGridService->panelsForTodayYesterday();
        $wlPanel = $wlPanels['today'];
        $adminGridBundle = $adminGridService->bundleForRange($from, $to);
        $mlb2026AdminJsConfig = [
            'from'     => $from,
            'to'       => $to,
            'viewDate' => $viewDate,
            'panels'   => $wlPanels,
            'bundle'   => $adminGridBundle,
            'routes'   => [
                'index'        => route('api.v1.mlb2026-admin.index'),
                'panel'        => route('api.v1.mlb2026-admin.panel'),
                'panelSave'    => route('api.v1.mlb2026-admin.panel.save'),
                'panelMetric'  => route('api.v1.mlb2026-admin.panel.metric'),
                'gridStore'    => route('api.v1.mlb2026-admin.grid.store'),
                'gridUpdate'   => url('/api/v1/mlb2026-admin/grid'),
                'gridDestroy'  => url('/api/v1/mlb2026-admin/grid'),
                'issueStore'   => route('api.v1.mlb2026-admin.issues.store'),
                'issueDestroy' => url('/api/v1/mlb2026-admin/issues'),
                'import'       => route('api.v1.mlb2026-admin.import'),
            ],
        ];

        return view('auth.admin.mlb2026', compact(
            'from', 'to', 'teamCount', 'totalGames', 'finalGames', 'pendingGames',
            'withLines', 'firstDate', 'lastDate', 'rangeGames',
            'qualifiers', 'qualifierTotals', 'qualifierLedger',
            'mrtRows', 'mlbTeamStatsRows', 'mlbTeamLabels', 'mlbTeamNicknames',
            'mlbStatsDataColumns', 'statsSeason',
            'wlPanel', 'adminGridBundle', 'viewDate', 'mlb2026AdminJsConfig'
        ));
    }

    /**
     * Column keys on mlb_team_stats (excluding id, team_id, season_year, updated_at).
     */
    private function mlbTeamStatsDataColumns(): array
    {
        $cols = [];
        foreach (['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'] as $d) {
            foreach (['w', 'l', 'hm_w', 'hm_l', 'aw_w', 'aw_l'] as $s) {
                $cols[] = $d . '_' . $s;
            }
        }
        foreach (['g1', 'g2', 'g3'] as $g) {
            foreach (['w', 'l', 'hm_w', 'hm_l', 'aw_w', 'aw_l'] as $s) {
                $cols[] = $g . '_' . $s;
            }
        }

        return $cols;
    }

    /**
     * Export games (and optionally qualifiers) for a date range.
     *   GET /mlb2026/admin/export?from=...&to=...&format=csv|json&dataset=games|qualifiers
     */
    public function export(Request $request)
    {
        [$from, $to] = $this->parseRange($request);
        $format  = $request->get('format', 'csv');
        $dataset = $request->get('dataset', 'games');

        if ($dataset === 'qualifiers') {
            $rows = MlbQualifier::with('team')
                ->whereBetween('game_date', [$from, $to])
                ->orderBy('game_date')
                ->orderByDesc('conviction_score')
                ->get()
                ->map(function (MlbQualifier $q) {
                    return [
                        'game_date'           => (string) $q->game_date->format('Y-m-d'),
                        'team_id'             => $q->team_id,
                        'team_name'           => $q->team->name ?? '',
                        'site'                => $q->site,
                        'moneyline'           => $q->moneyline,
                        'day_record'          => $q->day_record,
                        'day_site_record'     => $q->day_site_record,
                        'game_number_record'  => $q->game_number_record,
                        'series_mrt_record'   => $q->series_mrt_record,
                        'mrt_dual_display'    => $q->mrt_dual_display,
                        'series_site_record'  => $q->series_site_record,
                        'tabulation_display'  => $q->tabulation_display,
                        'recertify_flag'      => $q->recertify_flag ? 1 : 0,
                        'ratio_trend'         => $q->ratio_trend,
                        'ratio_trend_delta'   => $q->ratio_trend_delta,
                        'core_ratio'          => $q->core_ratio,
                        'mrt_ratio'           => $q->mrt_ratio,
                        'conviction_score'    => $q->conviction_score,
                        'qualifies'           => $q->qualifies ? 1 : 0,
                        'direction'           => $q->direction,
                    ];
                });
            $filename = "mlb2026_qualifiers_{$from}_to_{$to}";
        } else {
            $rows = MlbGame::whereBetween('game_date', [$from, $to])
                ->orderBy('game_date')
                ->orderBy('game_time')
                ->get()
                ->map(function (MlbGame $g) {
                    return [
                        'event_id'              => $g->event_id,
                        'donbest_event_id'      => $g->donbest_event_id,
                        'game_date'             => $g->game_date->format('Y-m-d'),
                        'game_time'             => $g->game_time,
                        'day_of_week'           => $g->day_of_week,
                        'away_team_id'          => $g->away_team_id,
                        'home_team_id'          => $g->home_team_id,
                        'series_id'             => $g->series_id,
                        'game_number_in_series' => $g->game_number_in_series,
                        'moneyline_away'        => $g->moneyline_away,
                        'moneyline_home'        => $g->moneyline_home,
                        'score_away'            => $g->score_away,
                        'score_home'            => $g->score_home,
                        'result_away'           => $g->result_away,
                        'result_home'           => $g->result_home,
                        'is_final'              => $g->is_final ? 1 : 0,
                    ];
                });
            $filename = "mlb2026_games_{$from}_to_{$to}";
        }

        if ($format === 'json') {
            return response()->json([
                'from'    => $from,
                'to'      => $to,
                'dataset' => $dataset,
                'count'   => $rows->count(),
                'rows'    => $rows,
            ])->header(
                'Content-Disposition',
                'attachment; filename="' . $filename . '.json"'
            );
        }

        return $this->streamCsv($rows, $filename);
    }

    private function parseRange(Request $request): array
    {
        $today = now()->format('Y-m-d');

        if ($preset = $request->get('preset')) {
            return $this->applyPreset($preset);
        }

        $from = $request->get('from', $request->get('date', $today));
        $to   = $request->get('to',   $request->get('date', $from));

        try {
            $from = Carbon::parse($from)->format('Y-m-d');
            $to   = Carbon::parse($to)->format('Y-m-d');
        } catch (\Throwable $e) {
            $from = $today;
            $to   = $today;
        }

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        return [$from, $to];
    }

    private function applyPreset(string $preset): array
    {
        $now = now();
        switch ($preset) {
            case 'yesterday':
                $d = $now->copy()->subDay()->format('Y-m-d');
                return [$d, $d];
            case 'week':
                return [$now->format('Y-m-d'), $now->copy()->addDays(6)->format('Y-m-d')];
            case 'twoweeks':
                return [$now->format('Y-m-d'), $now->copy()->addDays(13)->format('Y-m-d')];
            case 'month':
                return [$now->format('Y-m-d'), $now->copy()->addDays(29)->format('Y-m-d')];
            case 'last7':
                return [$now->copy()->subDays(6)->format('Y-m-d'), $now->format('Y-m-d')];
            case 'today':
            default:
                return [$now->format('Y-m-d'), $now->format('Y-m-d')];
        }
    }

    private function streamCsv($rows, string $filename): StreamedResponse
    {
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
        ];

        return response()->stream(function () use ($rows) {
            $out = fopen('php://output', 'w');
            if ($rows->isEmpty()) {
                fputcsv($out, ['no rows']);
                fclose($out);
                return;
            }
            $first = (array) $rows->first();
            fputcsv($out, array_keys($first));
            foreach ($rows as $row) {
                fputcsv($out, array_values((array) $row));
            }
            fclose($out);
        }, 200, $headers);
    }

    /**
     * Public snapshot of the board for the requested calendar day (lines from mlb_games when present).
     * Optional query: ?date=Y-m-d (today or yesterday only).
     */
    public function snapshot(Request $request)
    {
        $ctx = $this->mlb2minsViewContext($request);
        $viewDate   = $ctx['view_date'];
        $isToday    = $ctx['is_viewing_today'];
        $dateLabel  = Carbon::parse($viewDate)->format('m/d');

        $boards = Mlb2026MainBoardPresenter::forDate($viewDate);

        return response()->json([
            'timestamp'    => time(),
            'view_date'    => $viewDate,
            'is_today'     => $isToday,
            'date_label'   => $dateLabel,
            'toggle_label' => $isToday ? "Y'Day" : 'Today',
            'main_board'   => [
                'nl' => Mlb2026MainBoardPresenter::rowsToApi($boards['nl']),
                'al' => Mlb2026MainBoardPresenter::rowsToApi($boards['al']),
            ],
            'scoreboard'   => DB::table('mlb2026_scoreboard')->where('season_year', 2026)->first(),
        ]);
    }

    /**
     * All 30 teams audit (v1.1 Tweak 1) — no qualification filter; optional ?date= for context.
     */
    public function teamsAudit(Request $request)
    {
        $ctx = $this->mlb2minsViewContext($request);
        $viewDate = $ctx['view_date'];
        $teams = MlbTeam::query()->orderBy('name')->get()->filter(function (MlbTeam $t) {
            return $t->audit_public !== false;
        });
        $statsByTeam = MlbTeamStats::query()->where('season_year', 2026)->get()->keyBy('team_id');
        $quals = MlbQualifier::with(['team', 'game'])
            ->where('game_date', $viewDate)
            ->get()
            ->keyBy('team_id');

        return view('pages.mlb2026.teams-audit', [
            'teams'       => $teams,
            'statsByTeam' => $statsByTeam,
            'qualsByTeam' => $quals,
            'viewDate'    => $viewDate,
            'statColumns' => array_slice($this->mlbTeamStatsDataColumns(), 0, 24),
        ]);
    }

    /**
     * Qualifications spotlight (v1.1 Tweak 5).
     */
    public function qualifications(Request $request)
    {
        $ctx = $this->mlb2minsViewContext($request);
        $viewDate = $ctx['view_date'];

        $with = ['team', 'game.homeTeam', 'game.awayTeam'];

        $good = MlbQualifier::with($with)
            ->where('game_date', $viewDate)
            ->where('qualifies', true)
            ->where('recertify_flag', false)
            ->where('direction', 'good')
            ->orderByDesc('conviction_score')
            ->get();
        $bad = MlbQualifier::with($with)
            ->where('game_date', $viewDate)
            ->where('qualifies', true)
            ->where('recertify_flag', false)
            ->where('direction', 'bad')
            ->orderByDesc('conviction_score')
            ->get();
        $misc = MlbQualifier::with($with)
            ->where('game_date', $viewDate)
            ->where('qualifies', true)
            ->where('recertify_flag', false)
            ->where('direction', 'misc')
            ->orderByDesc('conviction_score')
            ->get();

        $isUgly = fn (MlbQualifier $q) => $this->qualifierHasUglyPattern($q);
        $ugly = $good->filter($isUgly)
            ->merge($bad->filter($isUgly))
            ->merge($misc->filter($isUgly))
            ->unique('id')
            ->values();
        $good = $good->reject($isUgly)->values();
        $bad  = $bad->reject($isUgly)->values();
        $misc = $misc->reject($isUgly)->values();

        return view('pages.mlb2026.qualifications', [
            'good'     => $good,
            'bad'      => $bad,
            'misc'     => $misc,
            'ugly'     => $ugly,
            'viewDate' => $viewDate,
        ]);
    }

    /**
     * Admin: clear recertify flag after manual review (v1.1 Tweak 3).
     */
    public function clearRecertify(Request $request)
    {
        $data = $request->validate([
            'qualifier_id' => 'required|integer|exists:mlb_qualifiers,id',
        ]);
        MlbQualifier::where('id', $data['qualifier_id'])->update(['recertify_flag' => false]);

        return redirect()->back()->with('status', 'Recertify flag cleared for qualifier #' . $data['qualifier_id']);
    }

    /**
     * Resolves which calendar day the MLB 2Mins page/API should use (today vs yesterday only).
     *
     * @return array{today: string, yesterday: string, view_date: string, is_viewing_today: bool}
     */
    private function mlb2minsViewContext(?Request $request = null): array
    {
        $today     = now()->format('Y-m-d');
        $yesterday = now()->copy()->subDay()->format('Y-m-d');
        $viewDate  = $today;
        if ($request) {
            $d = $request->get('date');
            if ($d === $yesterday || $d === 'yesterday') {
                $viewDate = $yesterday;
            } else {
                $viewDate = $today;
            }
        }

        return [
            'today'              => $today,
            'yesterday'          => $yesterday,
            'view_date'          => $viewDate,
            'is_viewing_today'   => $viewDate === $today,
        ];
    }

    /**
     * @return list<array{date:string,team:string,ml:?int,ml_display:string,result:?string,run_w:int,run_l:int,profit_units:?float}>
     */
    private function buildQualifierLedger(string $from, string $to): array
    {
        $ledger = MlbQualifier::with(['team', 'game'])
            ->whereBetween('game_date', [$from, $to])
            ->where('qualifies', true)
            ->where('recertify_flag', false)
            ->orderBy('game_date')
            ->orderBy('id')
            ->get();

        $rw   = 0;
        $rl   = 0;
        $rows = [];
        foreach ($ledger as $q) {
            $ml = $this->resolveDisplayMoneyline($q);
            if ($ml !== null && $ml < \App\Services\Mlb2026\Mlb2026PnLBoard::LINE_CAP) {
                continue;
            }
            $code = $q->teamResultCode();
            if ($code !== 'W' && $code !== 'L') {
                continue;
            }
            if ($code === 'W') {
                $rw++;
            } else {
                $rl++;
            }
            $profit = \App\Services\Mlb2026\Mlb2026PnLBoard::profitDollars($ml, $code);
            $rows[] = [
                'date'         => Carbon::parse($q->game_date)->format('Y-m-d'),
                'team'         => $q->team->name ?? $q->team_id,
                'ml'           => $ml,
                'ml_display'   => $ml === null ? '—' : (($ml > 0 ? '+' : '') . $ml),
                'result'       => $code,
                'run_w'        => $rw,
                'run_l'        => $rl,
                'profit_units' => $profit !== null ? round($profit / 100.0, 4) : null,
            ];
        }

        return $rows;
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

    /**
     * Prefer live mlb_games.moneyline_* (DonBest / internal odds) over stored mlb_qualifiers.moneyline.
     */
    private function resolveDisplayMoneyline(MlbQualifier $q): ?int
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
}
