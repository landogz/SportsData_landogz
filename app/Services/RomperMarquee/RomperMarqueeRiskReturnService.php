<?php

namespace App\Services\RomperMarquee;

use App\Repositories\RomperMarqueeRiskReturnRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class RomperMarqueeRiskReturnService
{
    public function __construct(
        private RomperMarqueeRiskReturnRepository $repository
    ) {}

    /**
     * @param  array{year?: int|null, month?: int|null}  $filters
     */
    public function build(array $filters = []): array
    {
        $allRows = $this->repository->allSpotlightRows();
        $avgRisk = (float) config('romper_marquee.risk_return.avg_risk_per_pick', 110);

        $year = isset($filters['year']) ? (int) $filters['year'] : null;
        $month = isset($filters['month']) ? (int) $filters['month'] : null;
        if ($year !== null && ($year < 2000 || $year > 2100)) {
            $year = null;
        }
        if ($month !== null && ($month < 1 || $month > 12)) {
            $month = null;
        }

        $filterMeta = $this->buildFilterMeta($allRows, $year);

        if ($allRows->isEmpty()) {
            return array_merge($this->emptyPayload($avgRisk), [
                'filters' => $filterMeta,
            ]);
        }

        $rows = $this->applyFilters($allRows, $year, $month);

        if ($rows->isEmpty()) {
            $empty = $this->emptyPayload($avgRisk);
            $empty['chart']['section_label'] = $this->chartLabel($year, $month, null);
            $empty['filters'] = $filterMeta;

            return $empty;
        }

        $wins = 0;
        $losses = 0;
        $netUnits = 0;
        $profitDays = 0;
        $lossDays = 0;
        $best = null;
        $worst = null;
        $months = [];
        $days = [];

        foreach ($rows as $row) {
            $w = $this->toInt($row->win ?? 0);
            $l = $this->toInt($row->loss ?? 0);
            $profit = $this->toProfit($row->profit ?? 0);
            $date = Carbon::parse((string) $row->date)->startOfDay();
            $key = $date->format('Y-m');
            $dayKey = $date->toDateString();

            $wins += $w;
            $losses += $l;
            $netUnits += $profit;

            if ($profit > 0) {
                $profitDays++;
            } elseif ($profit < 0) {
                $lossDays++;
            }

            if ($best === null || $profit > $best['units']) {
                $best = [
                    'units' => $profit,
                    'date' => $date->toDateString(),
                    'label' => $date->format('M j, Y'),
                ];
            }
            if ($worst === null || $profit < $worst['units']) {
                $worst = [
                    'units' => $profit,
                    'date' => $date->toDateString(),
                    'label' => $date->format('M j, Y'),
                ];
            }

            if (! isset($months[$key])) {
                $months[$key] = [
                    'key' => $key,
                    'name' => $date->format("M 'y"),
                    'wins' => 0,
                    'losses' => 0,
                    'net' => 0,
                ];
            }
            $months[$key]['wins'] += $w;
            $months[$key]['losses'] += $l;
            $months[$key]['net'] += $profit;

            if (! isset($days[$dayKey])) {
                $days[$dayKey] = [
                    'key' => $dayKey,
                    'name' => $date->format('M j'),
                    'net' => 0,
                    'wins' => 0,
                    'losses' => 0,
                ];
            }
            $days[$dayKey]['wins'] += $w;
            $days[$dayKey]['losses'] += $l;
            $days[$dayKey]['net'] += $profit;
        }

        ksort($months);
        ksort($days);
        $monthList = array_values($months);

        $winningMonths = 0;
        $losingMonths = 0;
        $monthCards = [];

        foreach ($monthList as $m) {
            if ($m['net'] > 0) {
                $winningMonths++;
            } elseif ($m['net'] < 0) {
                $losingMonths++;
            }

            if ($m['wins'] === 0 && $m['losses'] === 0 && $m['net'] === 0) {
                continue;
            }

            $monthCards[] = [
                'name' => $m['name'],
                'rec' => $m['wins'] . '–' . $m['losses'],
                'net' => $this->formatUnits($m['net']),
                'net_raw' => $m['net'],
                'win' => $m['net'] >= 0,
            ];
        }

        $singleMonth = $year !== null && $month !== null;
        if ($singleMonth) {
            $chartLabels = [];
            $chartData = [];
            foreach ($days as $d) {
                $chartLabels[] = $d['name'];
                $chartData[] = $d['net'];
            }
            $chartSectionLabel = $this->chartLabel($year, $month, Carbon::parse((string) $rows->first()->date));
        } else {
            $chartLabels = [];
            $chartData = [];
            foreach ($monthList as $m) {
                $chartLabels[] = $m['name'];
                $chartData[] = $m['net'];
            }
            $first = Carbon::parse((string) $rows->first()->date);
            $chartSectionLabel = $this->chartLabel($year, $month, $first);
        }

        $totalPicks = $wins + $losses;
        $winRate = $totalPicks > 0 ? round(($wins / $totalPicks) * 100, 1) : 0.0;
        $risked = $totalPicks * $avgRisk;
        $roi = $risked > 0 ? round(($netUnits / $risked) * 100, 1) : 0.0;

        $recordLabel = ($year === null && $month === null) ? 'All-time record' : 'Record';

        return [
            'kpis' => [
                'record_label' => $recordLabel,
                'record' => $wins . '–' . $losses,
                'win_rate' => number_format($winRate, 1) . '% win rate',
                'net_units' => $this->formatUnits($netUnits),
                'net_units_raw' => $netUnits,
                'total_picks' => number_format($totalPicks) . ' total picks',
                'roi' => $this->formatSignedPercent($roi),
                'roi_raw' => $roi,
                'risked_sub' => '~$' . $this->formatMoneyShort($risked) . ' risked (avg $' . rtrim(rtrim(number_format($avgRisk, 0), '0'), '.') . ')',
                'monthly_ledger' => $winningMonths . ' – ' . $losingMonths,
                'monthly_ledger_sub' => 'winning vs losing months',
                'profit_days' => (string) $profitDays,
                'profit_days_sub' => 'vs ' . $lossDays . ' loss days',
                'loss_days' => (string) $lossDays,
                'loss_days_sub' => 'days finished down',
                'best_day' => $best ? $this->formatUnits($best['units']) : '+0u',
                'best_day_sub' => $best['label'] ?? '—',
                'worst_day' => $worst ? $this->formatUnits($worst['units']) : '+0u',
                'worst_day_sub' => $worst['label'] ?? '—',
            ],
            'chart' => [
                'section_label' => $chartSectionLabel,
                'labels' => $chartLabels,
                'data' => $chartData,
                'mode' => $singleMonth ? 'daily' : 'monthly',
            ],
            'months' => $monthCards,
            'filters' => $filterMeta,
            'source' => 'spotlight_alltime',
        ];
    }

    private function applyFilters(Collection $rows, ?int $year, ?int $month): Collection
    {
        return $rows->filter(function ($row) use ($year, $month) {
            try {
                $date = Carbon::parse((string) $row->date);
            } catch (\Throwable $e) {
                return false;
            }

            if ($year !== null && (int) $date->year !== $year) {
                return false;
            }
            if ($month !== null && (int) $date->month !== $month) {
                return false;
            }

            return true;
        })->values();
    }

    private function buildFilterMeta(Collection $allRows, ?int $selectedYear): array
    {
        $years = [];
        $monthsByYear = [];

        foreach ($allRows as $row) {
            try {
                $date = Carbon::parse((string) $row->date);
            } catch (\Throwable $e) {
                continue;
            }
            $y = (int) $date->year;
            $m = (int) $date->month;
            $years[$y] = true;
            if (! isset($monthsByYear[$y])) {
                $monthsByYear[$y] = [];
            }
            $monthsByYear[$y][$m] = true;
        }

        $yearList = array_keys($years);
        rsort($yearList);

        $monthOptions = [];
        if ($selectedYear !== null && isset($monthsByYear[$selectedYear])) {
            $ms = array_keys($monthsByYear[$selectedYear]);
            sort($ms);
            foreach ($ms as $m) {
                $monthOptions[] = [
                    'value' => $m,
                    'label' => Carbon::createFromDate($selectedYear, $m, 1)->format('F'),
                ];
            }
        } else {
            $allMonths = [];
            foreach ($monthsByYear as $ms) {
                foreach (array_keys($ms) as $m) {
                    $allMonths[$m] = true;
                }
            }
            $ms = array_keys($allMonths);
            sort($ms);
            foreach ($ms as $m) {
                $monthOptions[] = [
                    'value' => $m,
                    'label' => Carbon::createFromDate(2000, $m, 1)->format('F'),
                ];
            }
        }

        return [
            'year' => $selectedYear,
            'years' => $yearList,
            'months' => $monthOptions,
        ];
    }

    private function chartLabel(?int $year, ?int $month, ?Carbon $first): string
    {
        if ($year !== null && $month !== null) {
            $label = Carbon::createFromDate($year, $month, 1)->format('F Y');

            return 'Daily net units · ' . $label;
        }
        if ($year !== null) {
            return 'Net units by month · ' . $year;
        }
        if ($month !== null) {
            $name = Carbon::createFromDate(2000, $month, 1)->format('F');

            return 'Net units · ' . $name . ' (all years)';
        }

        $est = $first ? $first->format('Y') : '';

        return $est !== '' ? 'Net units by month (Est. ' . $est . ')' : 'Net units by month';
    }

    private function emptyPayload(float $avgRisk): array
    {
        return [
            'kpis' => [
                'record_label' => 'All-time record',
                'record' => '0–0',
                'win_rate' => '0.0% win rate',
                'net_units' => '+0u',
                'net_units_raw' => 0,
                'total_picks' => '0 total picks',
                'roi' => '+0.0%',
                'roi_raw' => 0,
                'risked_sub' => '~$0 risked (avg $' . (int) $avgRisk . ')',
                'monthly_ledger' => '0 – 0',
                'monthly_ledger_sub' => 'winning vs losing months',
                'profit_days' => '0',
                'profit_days_sub' => 'vs 0 loss days',
                'best_day' => '+0u',
                'best_day_sub' => '—',
                'worst_day' => '+0u',
                'worst_day_sub' => '—',
            ],
            'chart' => [
                'section_label' => 'Net units by month',
                'labels' => [],
                'data' => [],
                'mode' => 'monthly',
            ],
            'months' => [],
            'filters' => [
                'year' => null,
                'years' => [],
                'months' => [],
            ],
            'source' => 'spotlight_alltime',
        ];
    }

    private function toInt(mixed $value): int
    {
        return (int) preg_replace('/[^\d\-]/', '', (string) $value);
    }

    private function toProfit(mixed $value): int
    {
        $raw = trim((string) $value);
        if ($raw === '' || strcasecmp($raw, 'null') === 0) {
            return 0;
        }
        $raw = str_replace(['–', '—', '−', ',', 'u', 'U', ' '], ['-', '-', '-', '', '', '', ''], $raw);

        return (int) $raw;
    }

    private function formatUnits(int $n): string
    {
        $sign = $n > 0 ? '+' : ($n < 0 ? '–' : '+');
        $abs = number_format(abs($n));

        return $sign . $abs . 'u';
    }

    private function formatSignedPercent(float $n): string
    {
        $sign = $n > 0 ? '+' : ($n < 0 ? '–' : '+');

        return $sign . number_format(abs($n), 1) . '%';
    }

    private function formatMoneyShort(float $n): string
    {
        if ($n >= 1000) {
            $k = $n / 1000;
            $formatted = $k >= 100 ? number_format($k, 0) : rtrim(rtrim(number_format($k, 1), '0'), '.');

            return $formatted . 'K';
        }

        return number_format($n, 0);
    }
}
