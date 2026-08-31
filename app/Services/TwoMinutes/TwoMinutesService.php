<?php

namespace App\Services\TwoMinutes;

use App\Repositories\TwoMinutes\TwoMinutesRepository;
use Carbon\Carbon;

/**
 * 2 Mins season ledger, shaped like FourCoreService::combined() so the lobby
 * KPI card can render either product through one panel template.
 */
class TwoMinutesService
{
    public function __construct(
        private TwoMinutesRepository $repository
    ) {}

    /**
     * Calendar year in ET.
     */
    public function currentSeason(): int
    {
        return (int) Carbon::now('America/New_York')->year;
    }

    /**
     * The season the boards should show.
     *
     * This follows the newest report on file rather than the wall clock, so a
     * quiet off-season shows the last real ledger instead of an empty one.
     */
    public function activeSeason(): int
    {
        $latest = $this->repository->latestDate();

        return $latest ? (int) Carbon::parse($latest)->year : $this->currentSeason();
    }

    /**
     * @return array<int, int>
     */
    public function seasons(): array
    {
        return $this->repository->seasons();
    }

    /**
     * Every league summed for a season.
     *
     * @return array<string, mixed>
     */
    public function combined(?int $season = null): array
    {
        $season ??= $this->activeSeason();

        $totals = $this->repository->seasonTotals($season);
        $leagues = $this->repository->perLeague($season);

        $win = $totals['win'];
        $loss = $totals['loss'];
        $profit = $totals['profit'];
        $decided = $win + $loss;

        $latestDate = $this->repository->latestDate();

        return [
            'season' => $season,
            'label' => '2 Mins ' . $season,
            'win' => $win,
            'loss' => $loss,
            'profit' => $profit,
            'profit_display' => $this->formatProfit($profit),
            'record' => $win . '-' . $loss,
            'hit_rate' => $decided > 0 ? (int) round(($win / $decided) * 100) : 0,
            'days' => $totals['days'],
            'leagues' => $leagues,
            'latest_date' => $latestDate,
            'latest_label' => $latestDate ? Carbon::parse($latestDate)->format('m/d') : null,
            'has_data' => $decided > 0 || $totals['days'] > 0,
        ];
    }

    public function formatProfit(int $profit): string
    {
        return $profit > 0 ? '+' . $profit : (string) $profit;
    }
}
