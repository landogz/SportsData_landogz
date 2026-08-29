<?php

namespace App\Repositories\FourCore;

use App\Models\alltime;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Data access for Four Core win/loss records.
 *
 * Records live in the shared `alltimes` table under `category = '4core'`.
 * The sport column carries a bucket prefix and a league, e.g. "4core CFB"
 * for the live season and "LYear CFB" for the one behind it. season_year
 * carries the season itself.
 */
class FourCoreRepository
{
    public const CATEGORY = '4core';

    public const LIVE_PREFIX = '4core';

    public const PRIOR_PREFIX = 'LYear';

    /**
     * Every row for a season, oldest first, from either bucket.
     *
     * Reads are scoped by season_year rather than by bucket, so a season stays
     * readable after a rollover has moved it into the prior-season bucket.
     * Rows accumulate weekly, so the last row for a league is its
     * season-to-date record.
     */
    public function rowsForSeason(int $season): Collection
    {
        return $this->baseQuery()
            ->where('season_year', $season)
            ->orderBy('id')
            ->get();
    }

    /**
     * Live-bucket rows for a season, oldest first.
     */
    public function liveRowsForSeason(int $season): Collection
    {
        return $this->baseQuery()
            ->where('sport', 'like', self::LIVE_PREFIX . ' %')
            ->where('season_year', $season)
            ->orderBy('id')
            ->get();
    }

    /**
     * Live-bucket rows that have no season recorded yet, oldest first.
     *
     * Only reachable if a row was written straight to the database without
     * going through the service.
     */
    public function liveRowsWithoutSeason(): Collection
    {
        return $this->baseQuery()
            ->where('sport', 'like', self::LIVE_PREFIX . ' %')
            ->whereNull('season_year')
            ->orderBy('id')
            ->get();
    }

    /**
     * Newest season present in the live bucket.
     */
    public function maxLiveSeason(): ?int
    {
        $max = $this->baseQuery()
            ->where('sport', 'like', self::LIVE_PREFIX . ' %')
            ->max('season_year');

        return $max !== null ? (int) $max : null;
    }

    /**
     * Every season on record, newest first, across both buckets.
     *
     * @return array<int, int>
     */
    public function seasons(): array
    {
        return $this->baseQuery()
            ->whereNotNull('season_year')
            ->distinct()
            ->orderByDesc('season_year')
            ->pluck('season_year')
            ->map(static fn ($season) => (int) $season)
            ->all();
    }

    /**
     * The sport string an admin flagged as the featured league, if any.
     */
    public function defaultSport(): ?string
    {
        $row = $this->baseQuery()
            ->where('default', 1)
            ->orderByDesc('id')
            ->first();

        return $row->sport ?? null;
    }

    /**
     * Move a season's live rows into the prior-season bucket.
     *
     * season_year is left alone, so the rows keep naming the season they
     * actually describe.
     */
    public function retagLiveToPrior(int $season): int
    {
        $prefixLength = strlen(self::LIVE_PREFIX);

        return $this->baseQuery()
            ->where('sport', 'like', self::LIVE_PREFIX . ' %')
            ->where('season_year', $season)
            ->update([
                'sport' => DB::raw(
                    "CONCAT('" . self::PRIOR_PREFIX . "', SUBSTRING(sport, " . ($prefixLength + 1) . "))"
                ),
                'updated_at' => now(),
            ]);
    }

    /**
     * Open a season at 0-0 for each league given.
     *
     * @param  array<int, string>  $leagues
     * @return int Rows created.
     */
    public function openSeason(array $leagues, int $season): int
    {
        $created = 0;

        foreach ($leagues as $league) {
            $sport = self::LIVE_PREFIX . ' ' . $league;

            $exists = $this->baseQuery()
                ->where('sport', $sport)
                ->where('season_year', $season)
                ->exists();

            if ($exists) {
                continue;
            }

            alltime::create([
                // Four Core reads order by id, never by date, but the column is
                // NOT NULL so it still needs a valid value.
                'date' => now()->toDateString(),
                'date_week' => now()->format('o-\WW'),
                'win' => '0',
                'loss' => '0',
                'profit' => '0',
                'category' => self::CATEGORY,
                'sport' => $sport,
                'sport_name' => '',
                'season_year' => $season,
                'default' => '',
            ]);

            $created++;
        }

        return $created;
    }

    /**
     * Stamp a season onto live rows that are missing one.
     */
    public function backfillMissingSeason(int $season): int
    {
        return $this->baseQuery()
            ->where('sport', 'like', self::LIVE_PREFIX . ' %')
            ->whereNull('season_year')
            ->update(['season_year' => $season, 'updated_at' => now()]);
    }

    private function baseQuery(): \Illuminate\Database\Query\Builder
    {
        return DB::table('alltimes')->where('category', self::CATEGORY);
    }
}
