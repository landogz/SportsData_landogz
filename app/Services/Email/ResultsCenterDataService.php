<?php

namespace App\Services\Email;

use App\Models\alltime;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Results Center tiles — same data source as /home win_loss section.
 */
class ResultsCenterDataService
{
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

    private function fourCore(): array
    {
        $defaultSport = DB::table('alltimes')
            ->where('category', '4core')
            ->where('default', 1)
            ->orderByDesc('id')
            ->first();

        if ($defaultSport) {
            $fourcore = collect([$defaultSport]);
            $fourcoreall = 0;
        } else {
            $fourcore = DB::table('alltimes')
                ->whereIn('sport', ['4core CFB', '4core NFL'])
                ->where('category', '4core')
                ->orderByDesc('id')
                ->limit(2)
                ->get();
            $fourcoreall = 1;
        }

        $win = 0;
        $loss = 0;
        $profit = 0;
        $recordDate = '4 Core 2026';

        foreach ($fourcore as $record) {
            $win += $record->win ?? 0;
            $loss += $record->loss ?? 0;
            $profit += $record->profit ?? 0;

            if ($fourcoreall === 1) {
                $recordDate = '4 Core 2026';
            } else {
                $recordDate = isset($record->date_week)
                    ? 'Week ' . Carbon::parse($record->date_week)->isoWeek
                    : '4 Core 2026';
            }
        }

        return [
            'win' => $win,
            'loss' => $loss,
            'profit' => $this->formatProfit($profit),
            'date' => $recordDate,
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
