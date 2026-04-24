<?php

namespace App\Http\Controllers;

use App\Models\MlbGame;
use App\Models\MlbMrt;
use App\Models\MlbQualifier;
use App\Models\MlbTeam;
use App\Models\MlbTeamStats;
use App\Services\MlbQualificationEngine;
use App\Services\MlbScheduleScraper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Mlb2026Controller extends Controller
{
    /**
     * Main mlb2mins 2026 dashboard.
     */
    public function index()
    {
        $today = now()->format('Y-m-d');

        $qualifiers = MlbQualifier::with(['team', 'game'])
            ->where('game_date', $today)
            ->where('qualifies', true)
            ->orderByDesc('conviction_score')
            ->get()
            ->groupBy('direction');

        $games = MlbGame::with(['homeTeam', 'awayTeam'])
            ->whereDate('game_date', $today)
            ->orderBy('game_time')
            ->get();

        return view('pages.mlb2026', compact('qualifiers', 'games', 'today'));
    }

    /**
     * Long-poll endpoint used by the frontend.
     */
    public function poll(Request $request)
    {
        $lastTs   = (int) $request->get('last_ts', 0);
        $timeout  = 25;
        $start    = time();
        $lastDate = $lastTs ? date('Y-m-d H:i:s', $lastTs) : '1970-01-01 00:00:00';

        while ((time() - $start) < $timeout) {
            $qualifiers = MlbQualifier::with(['team', 'game'])
                ->where('game_date', now()->format('Y-m-d'))
                ->where('qualifies', true)
                ->where('updated_at', '>', $lastDate)
                ->orderByDesc('conviction_score')
                ->get();

            if ($qualifiers->isNotEmpty()) {
                return response()->json([
                    'timestamp'  => time(),
                    'qualifiers' => $this->formatForFrontend($qualifiers),
                ]);
            }

            sleep(2);
        }

        return response()->json([
            'timestamp'  => time(),
            'qualifiers' => null,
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
     * Manual trigger — admin regenerates today's qualifiers.
     */
    public function requalify()
    {
        $count = app(MlbQualificationEngine::class)->qualifyTodaysGames();
        return response()->json(['evaluated' => $count]);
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

        return view('auth.admin.mlb2026', compact(
            'from', 'to', 'teamCount', 'totalGames', 'finalGames', 'pendingGames',
            'withLines', 'firstDate', 'lastDate', 'rangeGames',
            'qualifiers', 'qualifierTotals',
            'mrtRows', 'mlbTeamStatsRows', 'mlbTeamLabels', 'mlbTeamNicknames',
            'mlbStatsDataColumns', 'statsSeason'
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
                        'series_site_record'  => $q->series_site_record,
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
     * Public snapshot of today's board (lines read from mlb_games when present).
     */
    public function snapshot()
    {
        $today = now()->format('Y-m-d');

        $qualifiers = MlbQualifier::with(['team', 'game'])
            ->where('game_date', $today)
            ->where('qualifies', true)
            ->orderByDesc('conviction_score')
            ->get();

        return response()->json([
            'timestamp'  => time(),
            'qualifiers' => $this->formatForFrontend($qualifiers),
        ]);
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

    private function formatForFrontend($qualifiers)
    {
        return $qualifiers->groupBy('direction')->map(function ($group) {
            return $group->map(function (MlbQualifier $q) {
                $team = $q->team;
                $ml   = $this->resolveDisplayMoneyline($q);
                return [
                    'team_id'             => $q->team_id,
                    'team_name'           => $team->team_nickname ?? $team->name ?? $q->team_id,
                    'logo_path'           => $team && $team->logo_path
                        ? $team->logo_path
                        : '/img/mlblogo/' . $q->team_id . '.png',
                    'site'                => $q->site,
                    'moneyline'           => $ml,
                    'day_record'          => $q->day_record,
                    'day_site_record'     => $q->day_site_record,
                    'game_number_record'  => $q->game_number_record,
                    'series_mrt_record'   => $q->series_mrt_record,
                    'series_site_record'  => $q->series_site_record,
                    'core_ratio'          => $q->core_ratio,
                    'mrt_ratio'           => $q->mrt_ratio,
                    'conviction_score'    => $q->conviction_score,
                ];
            })->values();
        });
    }
}
