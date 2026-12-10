<?php

namespace App\Services;

use App\Models\WnbaRawGame;
use App\Repositories\WnbaRawGameRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use InvalidArgumentException;

class WnbaRawGameService
{
    public function __construct(
        protected WnbaRawGameRepository $repository
    ) {
    }

    public function list(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function dataTable(array $filters, int $draw, int $start, int $length, ?string $search, string $orderColumn = 'game_date', string $orderDir = 'desc'): array
    {
        $page = $this->repository->dataTablePage($filters, $start, $length, $search, $orderColumn, $orderDir);

        return [
            'draw' => $draw,
            'recordsTotal' => $page['recordsTotal'],
            'recordsFiltered' => $page['recordsFiltered'],
            'data' => $page['rows']->map(fn (WnbaRawGame $g) => $g->toFrontendArray() + ['id' => $g->id])->values()->all(),
        ];
    }

    public function create(array $input): WnbaRawGame
    {
        return $this->repository->create($this->normalizeAttributes($input));
    }

    public function update(WnbaRawGame $game, array $input): WnbaRawGame
    {
        return $this->repository->update($game, $this->normalizeAttributes($input, $game));
    }

    public function delete(WnbaRawGame $game): void
    {
        $this->repository->delete($game);
    }

    public function findOrFail(int $id): WnbaRawGame
    {
        $game = $this->repository->find($id);
        if (! $game) {
            throw new InvalidArgumentException('Game not found.');
        }

        return $game;
    }

    protected function normalizeAttributes(array $input, ?WnbaRawGame $existing = null): array
    {
        $date = isset($input['game_date'])
            ? Carbon::parse($input['game_date'])
            : ($existing?->game_date ?? now());

        // A WNBA season runs May-October inside one calendar year, so `season`
        // IS the year. Carbon::parse() defaults a year-less date ("May 19") to
        // the *current* year, which silently stamped every imported season with
        // the import year - 2023 games landed on 2026 dates. Trust `season`.
        $season = (string) ($input['season'] ?? $existing?->season ?? '');
        if (preg_match('/^\d{4}$/', $season) && $date->year !== (int) $season) {
            $date = $date->copy()->year((int) $season);
        }

        $month = $input['month'] ?? $date->format('M');

        return [
            'team' => $input['team'] ?? $existing?->team,
            'season' => (string) ($input['season'] ?? $existing?->season),
            'game_date' => $date->toDateString(),
            'month' => $month,
            'opponent' => $input['opponent'] ?? $existing?->opponent,
            'score' => $input['score'] ?? $existing?->score,
            'ats' => $input['ats'] ?? $existing?->ats,
            'ats_result' => $input['ats_result'] ?? $existing?->ats_result,
            'ou' => $input['ou'] ?? $existing?->ou,
            'is_home' => filter_var($input['is_home'] ?? $existing?->is_home ?? false, FILTER_VALIDATE_BOOLEAN),
            'is_favorite' => filter_var($input['is_favorite'] ?? $existing?->is_favorite ?? false, FILTER_VALIDATE_BOOLEAN),
        ];
    }
}
