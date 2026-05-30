<?php

namespace App\Services\Wnba4Core;

use App\Repositories\Wnba4CoreScoreboardRepository;
use Carbon\Carbon;

class Wnba4CoreScoreboardService
{
    public function __construct(
        protected Wnba4CoreScoreboardRepository $repository
    ) {
    }

    /**
     * @return array{season: string, wins: int, losses: int, manual: bool, updated_at: ?string}
     */
    public function resolveForBoard(array $computedYtd, ?string $season = null): array
    {
        $seasonYear = (int) ($season ?? Carbon::now('America/New_York')->year);
        $row = $this->repository->findBySeason($seasonYear);

        if ($row) {
            return [
                'season'     => (string) $seasonYear,
                'wins'       => (int) $row->wins,
                'losses'     => (int) $row->losses,
                'manual'     => true,
                'updated_at' => $row->updated_at?->toIso8601String(),
            ];
        }

        return [
            'season'     => (string) ($computedYtd['season'] ?? $seasonYear),
            'wins'       => (int) ($computedYtd['wins'] ?? 0),
            'losses'     => (int) ($computedYtd['losses'] ?? 0),
            'manual'     => false,
            'updated_at' => null,
        ];
    }

    /**
     * @return array{season: string, wins: int, losses: int, updated_at: ?string}
     */
    public function getForSeason(int $seasonYear): array
    {
        $row = $this->repository->findBySeason($seasonYear);

        return [
            'season'     => (string) $seasonYear,
            'wins'       => (int) ($row?->wins ?? 0),
            'losses'     => (int) ($row?->losses ?? 0),
            'updated_at' => $row?->updated_at?->toIso8601String(),
        ];
    }

    /**
     * @return array{season: string, wins: int, losses: int, updated_at: string}
     */
    public function save(int $seasonYear, int $wins, int $losses): array
    {
        $row = $this->repository->upsert($seasonYear, $wins, $losses);

        return [
            'season'     => (string) $seasonYear,
            'wins'       => (int) $row->wins,
            'losses'     => (int) $row->losses,
            'updated_at' => $row->fresh()->updated_at?->toIso8601String() ?? now()->toIso8601String(),
        ];
    }
}
