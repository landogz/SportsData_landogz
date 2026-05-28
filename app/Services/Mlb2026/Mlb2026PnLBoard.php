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
     * Daily + weekly P&L for a view date in one qualifier query (week range).
     *
     * @return array{daily: array{w:int,l:int,units:float}, weekly: array{w:int,l:int,units:float}}
     */
    public static function statsForViewDate(string $viewDate): array
    {
        $start = Carbon::parse($viewDate)->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        $end   = Carbon::parse($viewDate)->endOfWeek(Carbon::SUNDAY)->format('Y-m-d');

        $quals = MlbQualifier::with('game')
            ->whereBetween('game_date', [$start, $end])
            ->where('qualifies', true)
            ->where('recertify_flag', false)
            ->get();

        $daily = $quals->filter(static function (MlbQualifier $q) use ($viewDate) {
            return $q->game_date?->format('Y-m-d') === $viewDate;
        });

        return [
            'daily'  => self::aggregate($daily),
            'weekly' => self::aggregate($quals),
        ];
    }

    private static function aggregateForDate(string $date): array
    {
        return self::aggregateForRange($date, $date);
    }

    private static function aggregateForRange(string $from, string $to): array
    {
        return self::aggregate(
            MlbQualifier::with('game')
                ->whereBetween('game_date', [$from, $to])
                ->where('qualifies', true)
                ->where('recertify_flag', false)
                ->get()
        );
    }

    private static function aggregateSeason(int $seasonYear): array
    {
        return self::aggregate(
            MlbQualifier::with('game')
                ->whereYear('game_date', $seasonYear)
                ->where('qualifies', true)
                ->where('recertify_flag', false)
                ->get()
        );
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
