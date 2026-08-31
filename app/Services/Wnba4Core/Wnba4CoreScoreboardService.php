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
     * The newest season on record, for callers that want the current WNBA
     * number without knowing which year it belongs to.
     *
     * Only the manually kept scoreboard is consulted. The per-game table
     * holds both sides of every game, so counting it would always return an
     * even record rather than a betting result.
     *
     * @return array{season: int, wins: int, losses: int, record: string, updated_at: ?string}|null
     */
    public function latest(): ?array
    {
        $row = $this->repository->latest();

        if (! $row) {
            return null;
        }

        return [
            'season'     => (int) $row->season_year,
            'wins'       => (int) $row->wins,
            'losses'     => (int) $row->losses,
            'record'     => (int) $row->wins . '-' . (int) $row->losses,
            'updated_at' => $row->updated_at?->toIso8601String(),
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
