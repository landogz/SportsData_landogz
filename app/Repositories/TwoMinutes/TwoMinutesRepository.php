<?php

namespace App\Repositories\TwoMinutes;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Reads the 2 Mins ledger written by /twominutes_overall.
 *
 * Those rows live in `alltimes` under category/sport `2minutes`, one row per
 * report day per league, with the league held in `sport_name`.
 */
class TwoMinutesRepository
{
    private const CATEGORY = '2minutes';

    private function base(): Builder
    {
        return DB::table('alltimes')
            ->where('category', self::CATEGORY)
            ->where('sport', self::CATEGORY);
    }

    /**
     * Newest report date on file, or null when nothing has been entered.
     */
    public function latestDate(): ?string
    {
        return $this->base()->max('date');
    }

    /**
     * Report years present, newest first.
     *
     * @return array<int, int>
     */
    public function seasons(): array
    {
        return $this->base()
            ->selectRaw('DISTINCT YEAR(date) as year')
            ->whereNotNull('date')
            ->orderByDesc('year')
            ->pluck('year')
            ->map(static fn ($year) => (int) $year)
            ->all();
    }

    /**
     * Wins, losses and profit summed across every league for one year.
     *
     * Rows are daily rather than cumulative, so a season figure is a sum of
     * the year's rows and not simply the newest one.
     *
     * @return array{win: int, loss: int, profit: int, days: int}
     */
    public function seasonTotals(int $year): array
    {
        $row = $this->base()
            ->whereYear('date', $year)
            ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit, COUNT(DISTINCT date) as days')
            ->first();

        return [
            'win' => (int) ($row->win ?? 0),
            'loss' => (int) ($row->loss ?? 0),
            'profit' => (int) ($row->profit ?? 0),
            'days' => (int) ($row->days ?? 0),
        ];
    }

    /**
     * Per-league totals for one year.
     *
     * Early rows predate league tracking and carry an empty `sport_name`; they
     * still count towards the season total but cannot be attributed, so they
     * are left out here.
     *
     * @return array<int, array{league: string, win: int, loss: int, profit: int, days: int}>
     */
    public function perLeague(int $year): array
    {
        return $this->base()
            ->whereYear('date', $year)
            ->whereNotNull('sport_name')
            ->where('sport_name', '!=', '')
            ->groupBy('sport_name')
            ->orderBy('sport_name')
            ->selectRaw('sport_name, SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit, COUNT(DISTINCT date) as days')
            ->get()
            ->map(static fn ($row) => [
                'league' => (string) $row->sport_name,
                'win' => (int) $row->win,
                'loss' => (int) $row->loss,
                'profit' => (int) $row->profit,
                'days' => (int) $row->days,
            ])
            ->all();
    }

    /**
     * Totals for one league over a date range, inclusive.
     *
     * Passing a null league sums every league, which is what the lobby wants;
     * the 2 Mins admin passes a league so each board reports its own record.
     *
     * @return array{win: int, loss: int, profit: int, days: int}
     */
    public function leagueTotals(?string $league, string $from, string $to): array
    {
        $query = $this->base()
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to);

        if ($league !== null) {
            $query->where('sport_name', $league);
        }

        $row = $query
            ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit, COUNT(DISTINCT date) as days')
            ->first();

        return [
            'win' => (int) ($row->win ?? 0),
            'loss' => (int) ($row->loss ?? 0),
            'profit' => (int) ($row->profit ?? 0),
            'days' => (int) ($row->days ?? 0),
        ];
    }

    /**
     * Season totals for one league.
     *
     * @return array{win: int, loss: int, profit: int, days: int}
     */
    public function leagueSeasonTotals(?string $league, int $year): array
    {
        return $this->leagueTotals($league, "{$year}-01-01", "{$year}-12-31");
    }

    /**
     * The ledger row for one league on one day, if it exists.
     */
    public function findLeagueDay(?string $league, string $date): ?object
    {
        $query = $this->base()->whereDate('date', $date);

        if ($league !== null) {
            $query->where('sport_name', $league);
        }

        return $query->first();
    }

    /**
     * The newest ledger row for one league, whatever its date.
     *
     * The panel only offers Today and Y'day, computed in the app timezone. When
     * a report is filed against a date outside that pair the panel would
     * otherwise report "not logged yet", so it uses this to name the day the
     * league was actually last logged.
     */
    public function latestLeagueDay(?string $league): ?object
    {
        $query = $this->base()->whereNotNull('date');

        if ($league !== null) {
            $query->where('sport_name', $league);
        }

        return $query->orderByDesc('date')->orderByDesc('id')->first();
    }

    /**
     * Totals for a single report day, summed across leagues.
     *
     * @return array{win: int, loss: int, profit: int}
     */
    public function dayTotals(string $date): array
    {
        $row = $this->base()
            ->whereDate('date', $date)
            ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit')
            ->first();

        return [
            'win' => (int) ($row->win ?? 0),
            'loss' => (int) ($row->loss ?? 0),
            'profit' => (int) ($row->profit ?? 0),
        ];
    }
}
