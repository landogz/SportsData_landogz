<?php

namespace App\Services\Mlb2026;

use App\Models\MlbQualifier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * P&L scoreboard: $100 base, no lays worse than -240, units = profit$/100 rounded 0.05.
 */
class Mlb2026PnLBoard
{
    public const LINE_CAP = -240;

    public static function refresh(int $seasonYear = 2026): void
    {
        $id = DB::table('mlb2026_scoreboard')->where('season_year', $seasonYear)->value('id');
        if (! $id) {
            DB::table('mlb2026_scoreboard')->insert([
                'season_year'     => $seasonYear,
                'yesterday_w'     => 0,
                'yesterday_l'     => 0,
                'yesterday_units' => 0,
                'season_w'        => 0,
                'season_l'        => 0,
                'season_units'    => 0,
                'season_win_pct'  => null,
                'updated_at'      => now(),
            ]);
            $id = DB::table('mlb2026_scoreboard')->where('season_year', $seasonYear)->value('id');
        }

        $yesterday = Carbon::yesterday()->format('Y-m-d');
        $yStats     = self::aggregateForDate($yesterday);
        $seasonStats = self::aggregateSeason($seasonYear);

        $tot = $seasonStats['w'] + $seasonStats['l'];
        $pct = $tot > 0 ? round($seasonStats['w'] / $tot, 3) : null;

        DB::table('mlb2026_scoreboard')->where('id', $id)->update([
            'yesterday_w'     => $yStats['w'],
            'yesterday_l'     => $yStats['l'],
            'yesterday_units' => self::roundUnits($yStats['units']),
            'season_w'        => $seasonStats['w'],
            'season_l'        => $seasonStats['l'],
            'season_units'    => self::roundUnits($seasonStats['units']),
            'season_win_pct'  => $pct,
            'updated_at'      => now(),
        ]);
    }

    public static function statsForDate(string $date): array
    {
        return self::aggregateForDate($date);
    }

    public static function statsForWeekContaining(string $date): array
    {
        $start = Carbon::parse($date)->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        $end   = Carbon::parse($date)->endOfWeek(Carbon::SUNDAY)->format('Y-m-d');

        return self::aggregateForRange($start, $end);
    }

    /**
     * Completed Mon–Sun week before the current grading week.
     * Example: view 2026-06-25 → last week 2026-06-15 … 2026-06-21 (static until next Mon).
     *
     * @return array{start: string, end: string}
     */
    public static function previousWeekRange(string $viewDate): array
    {
        $currentWeekStart = Carbon::parse($viewDate)->startOfWeek(Carbon::MONDAY);
        $lastWeekStart = $currentWeekStart->copy()->subWeek();
        $lastWeekEnd = $lastWeekStart->copy()->addDays(6);

        return [
            'start' => $lastWeekStart->format('Y-m-d'),
            'end'   => $lastWeekEnd->format('Y-m-d'),
        ];
    }

    /**
     * Completed Mon–Sun week immediately before the week containing $viewDate.
     * Static tally Mon–Sat; rolls forward after Sunday night / Monday AM.
     *
     * @return array{w:int,l:int,units:float,dollars:int}
     */
    public static function statsForPreviousWeek(string $viewDate): array
    {
        $range = self::previousWeekRange($viewDate);

        return self::withDollars(self::aggregateForRange($range['start'], $range['end']));
    }

    /**
     * Daily + weekly P&L for a view date (§7 categories).
     *
     * Cat 2 — directional good/bad (excludes misc/conflicts).
     * Cat 1 — ratio under 2.5:1 (recertify / sub-threshold).
     *
     * @return array{
     *   daily: array{w:int,l:int,units:float,dollars:int},
     *   weekly: array{w:int,l:int,units:float,dollars:int},
     *   ratioBelowDaily: array{w:int,l:int,units:float,dollars:int},
     *   ratioBelowWeekly: array{w:int,l:int,units:float,dollars:int}
     * }
     */
    public static function statsForViewDate(string $viewDate): array
    {
        $start = Carbon::parse($viewDate)->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        $end   = Carbon::parse($viewDate)->endOfWeek(Carbon::SUNDAY)->format('Y-m-d');

        $weekQs = self::qualifiersInRange($start, $end);
        $dayQs  = $weekQs->filter(static fn (MlbQualifier $q) => $q->game_date?->format('Y-m-d') === $viewDate);

        $cat2Day = self::filterDirectional($dayQs);
        $cat2Week = self::filterDirectional($weekQs);
        $cat1Day = self::filterRatioBelow($dayQs);
        $cat1Week = self::filterRatioBelow($weekQs);

        return [
            'daily'            => self::withDollars(self::aggregate($cat2Day)),
            'weekly'           => self::withDollars(self::aggregate($cat2Week)),
            'ratioBelowDaily'  => self::withDollars(self::aggregate($cat1Day)),
            'ratioBelowWeekly' => self::withDollars(self::aggregate($cat1Week)),
        ];
    }

    /**
     * Season YTD for both P&L categories (§7).
     *
     * @return array{
     *   directional: array{w:int,l:int,units:float,dollars:int},
     *   ratioBelow: array{w:int,l:int,units:float,dollars:int}
     * }
     */
    public static function seasonCategoryStats(int $seasonYear = 2026): array
    {
        $qs = self::qualifiersInRange($seasonYear . '-01-01', $seasonYear . '-12-31');

        return [
            'directional' => self::withDollars(self::aggregate(self::filterDirectional($qs))),
            'ratioBelow'  => self::withDollars(self::aggregate(self::filterRatioBelow($qs))),
        ];
    }

    private static function aggregateForDate(string $date): array
    {
        return self::aggregate(self::filterDirectional(self::qualifiersInRange($date, $date)));
    }

    private static function aggregateForRange(string $from, string $to): array
    {
        return self::aggregate(self::filterDirectional(self::qualifiersInRange($from, $to)));
    }

    private static function aggregateSeason(int $seasonYear): array
    {
        return self::aggregate(
            self::filterDirectional(
                self::qualifiersInRange($seasonYear . '-01-01', $seasonYear . '-12-31')
            )
        );
    }

    /**
     * @return \Illuminate\Support\Collection<int, MlbQualifier>
     */
    private static function qualifiersInRange(string $from, string $to)
    {
        return MlbQualifier::with('game')
            ->whereBetween('game_date', [$from, $to])
            ->where('qualifies', true)
            ->get();
    }

    /**
     * §7 Cat 2 — good or bad directional qualifiers (not misc/conflicts).
     *
     * @param \Illuminate\Support\Collection<int, MlbQualifier> $qs
     * @return \Illuminate\Support\Collection<int, MlbQualifier>
     */
    private static function filterDirectional($qs)
    {
        return $qs->filter(static fn (MlbQualifier $q) => in_array($q->direction, ['good', 'bad'], true));
    }

    /**
     * §7 Cat 1 — W-L ratio under 2.5:1.
     *
     * @param \Illuminate\Support\Collection<int, MlbQualifier> $qs
     * @return \Illuminate\Support\Collection<int, MlbQualifier>
     */
    private static function filterRatioBelow($qs)
    {
        return $qs->filter(static function (MlbQualifier $q) {
            if (! in_array($q->direction, ['good', 'bad'], true)) {
                return false;
            }

            return MlbQualificationRules::isPnlRatioBelowCategory(
                (bool) $q->recertify_flag,
                $q->direction,
                (float) $q->core_ratio
            );
        });
    }

    /**
     * @param  array{w:int,l:int,units:float}  $stats
     * @return array{w:int,l:int,units:float,dollars:int}
     */
    private static function withDollars(array $stats): array
    {
        $stats['dollars'] = (int) round($stats['units'] * 100);

        return $stats;
    }

    public static function formatPnLDisplay(array $stats): string
    {
        $w = (int) ($stats['w'] ?? 0);
        $l = (int) ($stats['l'] ?? 0);
        $dollars = (int) ($stats['dollars'] ?? round(($stats['units'] ?? 0) * 100));
        $prefix = $dollars >= 0 ? '+' : '-';

        return sprintf('%d-%d %s$%s', $w, $l, $prefix, number_format(abs($dollars)));
    }

    /**
     * @param \Illuminate\Support\Collection<int, MlbQualifier> $qs
     * @return array{w:int,l:int,units:float}
     */
    private static function aggregate($qs): array
    {
        $w     = 0;
        $l     = 0;
        $units = 0.0;
        foreach ($qs as $q) {
            $ml = self::resolveMoneyline($q);
            if ($ml !== null && $ml < self::LINE_CAP) {
                continue;
            }
            $code = $q->teamResultCode();
            if ($code !== 'W' && $code !== 'L') {
                continue;
            }
            $profit = self::profitDollars($ml, $code);
            if ($profit === null) {
                continue;
            }
            if ($code === 'W') {
                $w++;
            } else {
                $l++;
            }
            $units += $profit / 100.0;
        }

        return ['w' => $w, 'l' => $l, 'units' => $units];
    }

    private static function resolveMoneyline(MlbQualifier $q): ?int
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

    /**
     * Profit in dollars for a settled pick ($100 reference).
     * Skips null line on favorites (ml < 0) — undefined stake.
     */
    public static function profitDollars(?int $ml, string $code): ?float
    {
        if ($code !== 'W' && $code !== 'L') {
            return null;
        }
        if ($ml !== null && $ml < self::LINE_CAP) {
            return null;
        }

        if ($ml === null || $ml === 0) {
            return null;
        }

        if ($ml > 0) {
            if ($code === 'W') {
                return 100.0 * ($ml / 100.0);
            }

            return -100.0;
        }

        $risk = 100.0 * (abs($ml) / 100.0);
        if ($code === 'W') {
            return 100.0;
        }

        return -$risk;
    }

    private static function roundUnits(float $u): float
    {
        return round($u * 20) / 20;
    }

    public static function safeRefresh(int $seasonYear = 2026): void
    {
        try {
            self::refresh($seasonYear);
        } catch (\Throwable $e) {
            Log::warning('[Mlb2026PnLBoard] refresh skipped: ' . $e->getMessage());
        }
    }
}
