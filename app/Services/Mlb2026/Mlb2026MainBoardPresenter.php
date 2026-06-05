<?php

namespace App\Services\Mlb2026;

use App\Models\MlbQualifier;
use App\Models\MlbTeam;
use App\Models\MlbTeamStats;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Builds NL / AL main-board rows (all teams) for a calendar day — v1.1 Final Spec.
 */
class Mlb2026MainBoardPresenter
{
    private const DAY_MAP = [1 => 'mon', 2 => 'tue', 3 => 'wed', 4 => 'thu', 5 => 'fri', 6 => 'sat', 7 => 'sun'];

    /**
     * @return array{nl: Collection<int, object>, al: Collection<int, object>}
     */
    public static function forDate(string $viewDate): array
    {
        $teams = MlbTeam::query()
            ->where(function ($q) {
                $q->whereNull('public_board_visible')->orWhere('public_board_visible', true);
            })
            ->orderByRaw("CASE WHEN conference = 'NL' THEN 0 WHEN conference = 'AL' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();

        $quals = MlbQualifier::query()
            ->with(['team', 'game'])
            ->whereDate('game_date', $viewDate)
            ->get()
            ->keyBy('team_id');

        $statsBy = MlbTeamStats::query()->where('season_year', 2026)->get()->keyBy('team_id');

        $dow = (int) Carbon::parse($viewDate)->dayOfWeekIso;
        $dayKey = self::DAY_MAP[$dow] ?? 'mon';

        $nl = collect();
        $al = collect();
        foreach ($teams as $team) {
            $stats = $statsBy->get($team->team_id);
            if ($stats) {
                $stats = clone $stats;
                Mlb2026StatOverrides::applyToTeamStats($stats);
            }
            $row = self::buildRow($team, $quals->get($team->team_id), $stats, $dayKey);
            $conf = strtoupper((string) ($team->conference ?? ''));
            if ($conf === 'NL') {
                $nl->push($row);
            } else {
                $al->push($row);
            }
        }

        $sortFn = fn ($r) => $r->sort_conviction;
        $nl = $nl->sortByDesc($sortFn)->values();
        $al = $al->sortByDesc($sortFn)->values();

        return ['nl' => $nl, 'al' => $al];
    }

    private static function buildRow(MlbTeam $team, ?MlbQualifier $q, ?MlbTeamStats $stats, string $dayKey): object
    {
        $logo = $team->logo_path
            ? (str_starts_with((string) $team->logo_path, '/') ? $team->logo_path : '/' . $team->logo_path)
            : '/img/mlblogo/' . $team->team_id . '.png';
        $teamName = $team->team_nickname ?? $team->name ?? $team->team_id;

        if ($q) {
            $ml = $q->moneyline;
            if ($q->game) {
                $line = $q->site === 'home' ? $q->game->moneyline_home : $q->game->moneyline_away;
                if ($line !== null) {
                    $ml = (int) $line;
                }
            }
            $mlDisplay = $ml === null ? '—' : (($ml > 0 ? '+' : '') . $ml);
            $cs = (int) $q->conviction_score;
            $csClass = $cs >= 4 ? 'strong' : ($cs > 0 ? 'pos' : ($cs < 0 ? 'neg' : ''));
            $mrtDisp = $q->mrt_dual_display
                ?: self::formatMrtPipeFallback($q);
            $lane = self::laneFromQualifier($q);

            $teamKey = MlbTeamAbbr::canonical($team->team_id, $team->name);

            return (object) [
                'team_id' => $teamKey,
                'team_name' => $teamName,
                'logo' => $logo,
                'line' => $mlDisplay,
                'day' => $q->day_record,
                'day_site' => $q->day_site_record,
                'middle' => $q->game_number_record,
                'mrt' => $mrtDisp,
                'site' => $q->series_site_record,
                'cs' => $cs,
                'cs_class' => $csClass,
                'game_result' => $q->teamResultCode(),
                'lane' => $lane,
                'off_day' => false,
                'sort_conviction' => $cs,
                'sort_line' => self::parseMoneylineSort($ml),
                'sort_day' => self::parseWlRatioSort($q->day_record),
                'sort_day_site' => self::parseWlRatioSort($q->day_site_record),
                'sort_good' => self::parseWlRatioSort($q->game_number_record),
                'sort_mrt' => self::parseWlRatioSort($mrtDisp),
                'sort_site' => self::parseWlRatioSort($q->series_site_record),
            ];
        }

        $dw = $stats ? (int) $stats->{$dayKey . '_w'} : 0;
        $dl = $stats ? (int) $stats->{$dayKey . '_l'} : 0;
        $dayLabel = $dw . '-' . $dl;

        $teamKey = MlbTeamAbbr::canonical($team->team_id, $team->name);

        return (object) [
            'team_id' => $teamKey,
            'team_name' => $teamName,
            'logo' => $logo,
            'line' => '—',
            'day' => $dayLabel,
            'day_site' => '—',
            'middle' => '—',
            'mrt' => '—',
            'site' => '—',
            'cs' => null,
            'cs_class' => '',
            'game_result' => null,
            'lane' => 'off',
            'off_day' => true,
            'sort_conviction' => PHP_INT_MIN + 1,
            'sort_line' => null,
            'sort_day' => self::ratioFromInts($dw, $dl),
            'sort_day_site' => null,
            'sort_good' => null,
            'sort_mrt' => null,
            'sort_site' => null,
        ];
    }

    /**
     * Series MRT column: Core YTD | MRT (v1.4 pipe).
     */
    private static function formatMrtPipeFallback(MlbQualifier $q): string
    {
        $core = $q->series_site_record ?: '0-0';
        $mrt = $q->series_mrt_record ?: '0-0';

        return $core . ' | ' . $mrt;
    }

    private static function laneFromQualifier(MlbQualifier $q): string
    {
        if ($q->recertify_flag) {
            return 'recertify';
        }
        if (! $q->qualifies || ! $q->direction) {
            return 'none';
        }

        return match ($q->direction) {
            'good' => 'good',
            'bad' => 'bad',
            'misc' => 'misc',
            default => 'none',
        };
    }

    private static function parseMoneylineSort(?int $ml): ?float
    {
        if ($ml === null) {
            return null;
        }

        return (float) $ml;
    }

    /**
     * @param mixed $label string with optional HTML / suffixes; use first N-N pattern
     */
    private static function parseWlRatioSort(mixed $label): ?float
    {
        if ($label === null || $label === '') {
            return null;
        }
        $s = strip_tags((string) $label);
        if (preg_match('/(\d+)\s*-\s*(\d+)/', $s, $m)) {
            return self::ratioFromInts((int) $m[1], (int) $m[2]);
        }

        return null;
    }

    private static function ratioFromInts(int $w, int $l): ?float
    {
        $d = $w + $l;
        if ($d <= 0) {
            return null;
        }

        return $w / $d;
    }

    /**
     * @param Collection<int, object> $rows
     * @return list<array<string, mixed>>
     */
    public static function rowsToApi(Collection $rows): array
    {
        return $rows->map(function ($r) {
            return [
                'team_id' => MlbTeamAbbr::canonical($r->team_id),
                'team_name' => $r->team_name,
                'logo_path' => $r->logo,
                'moneyline' => self::apiMoneyline($r->line),
                'day_record' => $r->day,
                'day_site_record' => $r->day_site,
                'game_number_record' => $r->middle,
                'series_mrt_display' => $r->mrt,
                'series_site_record' => $r->site,
                'conviction_score' => $r->cs,
                'game_result' => $r->game_result,
                'lane' => $r->lane,
                'off_day' => $r->off_day,
                'sort_line' => $r->sort_line,
                'sort_conviction' => $r->sort_conviction,
                'sort_day' => $r->sort_day,
                'sort_day_site' => $r->sort_day_site,
                'sort_good' => $r->sort_good,
                'sort_mrt' => $r->sort_mrt,
                'sort_site' => $r->sort_site,
            ];
        })->values()->all();
    }

    private static function apiMoneyline(string $display): ?int
    {
        if ($display === '—') {
            return null;
        }
        $t = trim(str_replace(['+', '−'], ['', '-'], $display));

        return is_numeric($t) ? (int) $t : null;
    }
}
