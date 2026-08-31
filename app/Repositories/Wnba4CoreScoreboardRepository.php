<?php

namespace App\Repositories;

use App\Models\Wnba4CoreScoreboard;

class Wnba4CoreScoreboardRepository
{
    public function findBySeason(int $seasonYear): ?Wnba4CoreScoreboard
    {
        return Wnba4CoreScoreboard::query()
            ->where('season_year', $seasonYear)
            ->first();
    }

    /**
     * The most recent season on record, whatever year that is.
     */
    public function latest(): ?Wnba4CoreScoreboard
    {
        return Wnba4CoreScoreboard::query()
            ->orderByDesc('season_year')
            ->first();
    }

    public function upsert(int $seasonYear, int $wins, int $losses): Wnba4CoreScoreboard
    {
        return Wnba4CoreScoreboard::query()->updateOrCreate(
            ['season_year' => $seasonYear],
            ['wins' => $wins, 'losses' => $losses]
        );
    }
}
