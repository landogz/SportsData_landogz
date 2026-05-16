<?php

namespace App\Repositories;

use App\Models\WnbaRawGame;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class WnbaRawGameRepository
{
    public function query(): Builder
    {
        return WnbaRawGame::query()->orderByDesc('game_date')->orderByDesc('id');
    }

    public function paginate(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = $this->applyFilters($this->query(), $filters);

        return $query->paginate($perPage);
    }

    public function dataTablePage(array $filters, int $start, int $length, ?string $search, string $orderColumn = 'game_date', string $orderDir = 'desc'): array
    {
        $base = $this->applyFilters(WnbaRawGame::query(), $filters);
        $recordsTotal = (clone $base)->count();

        if ($search !== null && $search !== '') {
            $base->where(function (Builder $q) use ($search) {
                $q->where('team', 'like', "%{$search}%")
                    ->orWhere('opponent', 'like', "%{$search}%")
                    ->orWhere('season', 'like', "%{$search}%")
                    ->orWhere('month', 'like', "%{$search}%")
                    ->orWhere('score', 'like', "%{$search}%")
                    ->orWhere('ats', 'like', "%{$search}%")
                    ->orWhere('ats_result', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $base)->count();

        $rows = $this->applyOrder($base, $orderColumn, $orderDir)
            ->skip($start)
            ->take($length > 0 ? $length : 25)
            ->get();

        return [
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'rows' => $rows,
        ];
    }

    public function find(int $id): ?WnbaRawGame
    {
        return WnbaRawGame::query()->find($id);
    }

    public function create(array $attributes): WnbaRawGame
    {
        return WnbaRawGame::query()->create($attributes);
    }

    public function update(WnbaRawGame $game, array $attributes): WnbaRawGame
    {
        $game->fill($attributes);
        $game->save();

        return $game->fresh();
    }

    public function delete(WnbaRawGame $game): void
    {
        $game->delete();
    }

    public function upsertByIdentity(array $attributes): WnbaRawGame
    {
        return WnbaRawGame::query()->updateOrCreate(
            [
                'team' => $attributes['team'],
                'game_date' => $attributes['game_date'],
                'opponent' => $attributes['opponent'],
            ],
            $attributes
        );
    }

    protected function applyOrder(Builder $query, string $column, string $direction): Builder
    {
        $map = [
            'date' => 'game_date',
            'game_date' => 'game_date',
            'team' => 'team',
            'season' => 'season',
            'month' => 'month',
            'vs' => 'opponent',
            'opponent' => 'opponent',
            'score' => 'score',
            'ats' => 'ats',
            'ats_result' => 'ats_result',
            'ou' => 'ou',
        ];

        $dbColumn = $map[$column] ?? 'game_date';
        $dir = strtolower($direction) === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($dbColumn, $dir)->orderByDesc('id');
    }

    protected function applyFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['team'])) {
            $query->where('team', $filters['team']);
        }
        if (! empty($filters['season'])) {
            $query->where('season', $filters['season']);
        }
        if (! empty($filters['month'])) {
            $query->where('month', $filters['month']);
        }

        return $query;
    }
}
