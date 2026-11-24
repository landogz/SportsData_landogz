<?php

namespace App\Repositories\TwoMinutesOverall;

use App\Models\alltime;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Reads and filters the golden 2 Mins ledger on /twominutes_overall.
 */
class TwoMinutesOverallRepository
{
    private const CATEGORY = '2minutes';

    private function query()
    {
        return DB::table('alltimes')
            ->where('category', self::CATEGORY)
            ->where('sport', self::CATEGORY);
    }

    /**
     * Ledger rows, newest date first.
     */
    public function list(?string $sport = null, ?int $season = null, ?string $type = null): Collection
    {
        $query = $this->query()
            ->select([
                'id',
                'date',
                'win',
                'loss',
                'profit',
                'sport_name',
                'wager_type',
                'default',
                'season_year',
                'created_at',
                'updated_at',
            ])
            ->orderByDesc('date')
            ->orderByDesc('id');

        $this->applyFilters($query, $sport, $season, $type);

        return $query->get();
    }

    public function find(int $id): ?object
    {
        return $this->query()->where('id', $id)->first();
    }

    public function defaultSport(): ?string
    {
        $row = alltime::query()
            ->where('default', 1)
            ->where('category', self::CATEGORY)
            ->first();

        return $row?->sport_name;
    }

    public function setDefaultSport(?string $sport): void
    {
        alltime::query()
            ->where('category', self::CATEGORY)
            ->update(['default' => null]);

        if (! $sport || $sport === 'all') {
            return;
        }

        $latest = alltime::query()
            ->where('sport_name', $sport)
            ->where('category', self::CATEGORY)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();

        if ($latest) {
            $latest->update(['default' => 1]);
        }
    }

    /**
     * @return array{win: int, loss: int, profit: int, entries: int}
     */
    public function summary(?string $sport = null, ?int $season = null, ?string $type = null): array
    {
        $query = $this->query();
        $this->applyFilters($query, $sport, $season, $type);

        $row = $query
            ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit, COUNT(*) as entries')
            ->first();

        return [
            'win' => (int) ($row->win ?? 0),
            'loss' => (int) ($row->loss ?? 0),
            'profit' => (int) ($row->profit ?? 0),
            'entries' => (int) ($row->entries ?? 0),
        ];
    }

    /**
     * @return array<int, int>
     */
    public function seasons(): array
    {
        return $this->query()
            ->selectRaw('DISTINCT YEAR(date) as year')
            ->whereNotNull('date')
            ->orderByDesc('year')
            ->pluck('year')
            ->map(static fn ($year) => (int) $year)
            ->all();
    }

    private function applyFilters($query, ?string $sport, ?int $season, ?string $type): void
    {
        if ($sport && $sport !== 'all') {
            $query->where('sport_name', $sport);
        }

        if ($season) {
            $query->whereYear('date', $season);
        }

        if ($type && $type !== 'all') {
            $query->where('wager_type', $type);
        }
    }
}
