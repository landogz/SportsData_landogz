<?php

namespace App\Services\Email;

use App\Models\alltime;
use App\Services\FourCore\FourCoreService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Results Center tiles — same data source as /home win_loss section.
 */
class ResultsCenterDataService
{
    public function __construct(
        private FourCoreService $fourCore
    ) {}

    public function get(): array
    {
        return [
            'sdx' => $this->sdxperts(),
            'minutes' => $this->twoMinutes(),
            'marquee' => $this->marquee(),
            'core' => $this->fourCore(),
            'kpis' => $this->kpis(),
        ];
    }

    private function kpis(): array
    {
        $since = Carbon::now()->subDays(30)->format('Y-m-d');
        $row = DB::table('alltimes')
            ->where('sport', 'sdxperts')
            ->where('category', 'sdxperts')
            ->whereDate('date', '>=', $since)
            ->selectRaw('SUM(win) as wins, SUM(loss) as losses, SUM(profit) as profit')
            ->first();

        $wins = (int) ($row->wins ?? 0);
        $losses = (int) ($row->losses ?? 0);
        $total = $wins + $losses;
        $hitRate = $total > 0 ? (int) round(($wins / $total) * 100) : 0;

        return [
            'wins' => $wins,
            'losses' => $losses,
            'profit' => $this->formatProfit($row->profit ?? 0),
            'hit_rate' => $hitRate . '%',
        ];
    }

    private function sdxperts(): array
    {
        $row = DB::table('alltimes')
            ->where('sport', 'sdxperts')
            ->where('category', 'sdxperts')
            ->orderByDesc('date')
            ->first();

        return [
            'win' => $row->win ?? 0,
            'loss' => $row->loss ?? 0,
            'profit' => $this->formatProfit($row->profit ?? 0),
            'date' => $row && $row->date ? Carbon::parse($row->date)->format('m/d') : now()->format('m/d'),
        ];
    }

    private function marquee(): array
    {
        $row = DB::table('alltimes')
            ->where('sport', 'spotlight')
            ->where('category', 'Yesterday')
            ->orderByDesc('date')
            ->first();

        return [
            'win' => $row->win ?? 0,
            'loss' => $row->loss ?? 0,
            'profit' => $this->formatProfit($row->profit ?? 0),
            'date' => $row && $row->date ? Carbon::parse($row->date)->format('m/d') : now()->format('m/d'),
        ];
    }

    private function twoMinutes(): array
    {
        $defaultSport = DB::table('alltimes')
            ->where('sport', '2minutes')
            ->where('category', '2minutes')
            ->where('default', 1)
            ->orderByDesc('date')
            ->first();

        if ($defaultSport) {
            $profit = $defaultSport->profit ?? 0;

            return [
                'win' => $defaultSport->win ?? 0,
                'loss' => $defaultSport->loss ?? 0,
                'profit' => $this->formatProfit($profit),
                'date' => isset($defaultSport->date) ? Carbon::parse($defaultSport->date)->format('m/d') : now()->format('m/d'),
                'sport' => $defaultSport->sport_name ?? '2mins',
            ];
        }

        $lastAddedDate = alltime::whereNotNull('sport_name')->orderByDesc('date')->value('date');
        if (!$lastAddedDate) {
            return ['win' => 0, 'loss' => 0, 'profit' => '0', 'date' => now()->format('m/d'), 'sport' => '2mins'];
        }

        $today = Carbon::parse($lastAddedDate)->format('Y-m-d');
        $data = alltime::whereNotNull('sport_name')
            ->where('category', '2minutes')
            ->whereDate('date', $today)
            ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit')
            ->first();

        return [
            'win' => $data->win ?? 0,
            'loss' => $data->loss ?? 0,
            'profit' => $this->formatProfit($data->profit ?? 0),
            'date' => Carbon::parse($lastAddedDate)->format('m/d'),
            'sport' => '2mins',
        ];
    }

    /**
     * Four Core, summed across every league for the season on show.
     *
     * A flagged default league used to replace the total rather than merely be
     * highlighted, so the same tile meant different things depending on an
     * admin radio button. It is now carried alongside as `default_league`.
     */
    private function fourCore(): array
    {
        $combined = $this->fourCore->combined();

        return [
            'win' => $combined['win'],
            'loss' => $combined['loss'],
            'profit' => $combined['profit_display'],
            'date' => $combined['label'],
            'label' => $combined['label'],
            'season' => $combined['season'],
            'record' => $combined['record'],
            'hit_rate' => $combined['hit_rate'] . '%',
            'default_league' => $combined['default_league'] ?? '',
            'leagues' => $combined['leagues'],
            'has_data' => $combined['has_data'],
            'sport' => '4core',
        ];
    }

    private function formatProfit($profit): string
    {
        $profit = (int) $profit;
        if ($profit > 0) {
            return '+' . $profit;
        }

        return (string) $profit;
    }
}
