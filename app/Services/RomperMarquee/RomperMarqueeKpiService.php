<?php

namespace App\Services\RomperMarquee;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * "Key Performance Indicators" panel — Energy (risk / potential) and
 * Pleasure (actual / ROI) for a rolling window.
 *
 * Source is the same one the risk-return chart uses: alltimes rows where
 * sport = 'spotlight', one row per day carrying win, loss and profit.
 *
 *   picks     = sum(win + loss)
 *   risk      = picks x romper_marquee.risk_return.avg_risk_per_pick
 *   actual    = sum(profit)
 *   roi       = actual / risk
 *   potential = risk x romper_marquee.kpi.potential_multiplier
 *
 * NOTE: potential is the one figure with no source of truth in the data — the
 * multiplier is a config knob so it can be corrected without touching code.
 */
class RomperMarqueeKpiService
{
    public function build(?string $endDate = null, int $days = 7): array
    {
        $end = $endDate ? Carbon::parse($endDate) : Carbon::now();
        $start = (clone $end)->subDays(max(1, $days) - 1);

        $rows = DB::table('alltimes')
            ->where('sport', 'spotlight')
            ->whereNotNull('date')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $picks = 0;
        $actual = 0.0;
        foreach ($rows as $r) {
            $picks += (int) ($r->win ?? 0) + (int) ($r->loss ?? 0);
            $actual += $this->toFloat($r->profit ?? 0);
        }

        $avgRisk = (float) config('romper_marquee.risk_return.avg_risk_per_pick', 110);
        $multiplier = (float) config('romper_marquee.kpi.potential_multiplier', 1.2926);

        $risk = $picks * $avgRisk;
        $potential = $risk * $multiplier;
        $roi = $risk > 0 ? ($actual / $risk) * 100 : 0.0;

        // "Y'Day 08/12 • 3W / 2L" — the most recent day that actually had picks.
        $ydayLabel = null;
        $last = DB::table('alltimes')
            ->where('sport', 'spotlight')
            ->whereNotNull('date')
            ->where('date', '<=', $end->toDateString())
            ->whereRaw('(COALESCE(win,0) + COALESCE(loss,0)) > 0')
            ->orderByDesc('date')
            ->first();
        if ($last) {
            $ydayLabel = "Y'Day " . Carbon::parse($last->date)->format('m/d')
                . ' • ' . (int) ($last->win ?? 0) . 'W / ' . (int) ($last->loss ?? 0) . 'L';
        }

        return [
            'range' => [
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
                'label' => $start->format('M j') . ' – ' . $end->format('M j, Y') . ' (ET)',
            ],
            'yday_label' => $ydayLabel,
            'picks' => $picks,
            'energy' => [
                'risk' => $this->money($risk),
                'risk_raw' => $risk,
                'potential' => $this->money($potential),
                'potential_raw' => $potential,
            ],
            'pleasure' => [
                'actual' => $this->money($actual, true),
                'actual_raw' => $actual,
                'roi' => $this->percent($roi),
                'roi_raw' => round($roi, 1),
                'is_negative' => $actual < 0,
            ],
        ];
    }

    /** "+120", "-510" and plain numbers all arrive as strings. */
    private function toFloat($v): float
    {
        return (float) str_replace([',', '+', ' '], '', (string) $v);
    }

    private function money(float $v, bool $signed = false): string
    {
        $abs = number_format(abs($v), 0);

        if ($v < 0) {
            return '-$' . $abs;
        }

        return ($signed && $v > 0 ? '+$' : '$') . $abs;
    }

    private function percent(float $v): string
    {
        return ($v > 0 ? '+' : ($v < 0 ? '-' : '')) . number_format(abs($v), 1) . '%';
    }
}
