<?php

namespace App\Repositories\Picks;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class PicksGradingRepository
{
    public function __construct(
        protected PicksRepository $picks
    ) {}

    /**
     * @return list<array{league_id?: int|string, league_abbreviation: string, league_name?: string}>
     */
    public function leagues(): array
    {
        if ($this->picks->tableExists('sport_status')) {
            $table = $this->picks->qualifiedTable('sport_status');

            return DB::connection($this->connection())
                ->table($table)
                ->select(['league_id', 'league_abbreviation', 'league_name'])
                ->orderBy('league_abbreviation')
                ->get()
                ->map(fn ($row) => (array) $row)
                ->all();
        }

        $picks = $this->picks->qualifiedTable('picks');

        return DB::connection($this->connection())
            ->table(DB::raw("{$picks} as p"))
            ->whereNotNull('p.sport')
            ->where('p.sport', '!=', '')
            ->selectRaw('DISTINCT UPPER(p.sport) as league_abbreviation')
            ->orderBy('league_abbreviation')
            ->get()
            ->map(fn ($row) => [
                'league_id'            => (string) $row->league_abbreviation,
                'league_abbreviation'  => (string) $row->league_abbreviation,
                'league_name'          => (string) $row->league_abbreviation,
            ])
            ->all();
    }

    /**
     * @return list<object>
     */
    public function undonePicks(): array
    {
        $picks = $this->picks->qualifiedTable('picks');

        return DB::connection($this->connection())
            ->table(DB::raw("{$picks} as p"))
            ->select([
                'p.pick_id',
                'p.sport',
                'p.league_id',
                'p.event_id',
                'p.element_value',
                'p.rot_id',
                'p.side',
                'p.juice',
                'p.selected_element',
                'p.rating_number',
            ])
            ->where('p.is_done', 'N')
            ->get()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{total: int, filtered: int, rows: list<object>}
     */
    public function datatable(array $filters): array
    {
        $base = $this->gradingQuery($filters);
        $total = (clone $base)->distinct('p.pick_id')->count('p.pick_id');

        $filteredQuery = clone $base;
        $this->applySearch($filteredQuery, (string) ($filters['search'] ?? ''));
        $filtered = (clone $filteredQuery)->distinct('p.pick_id')->count('p.pick_id');

        $orderColumn = (string) ($filters['order_column'] ?? 'created_date');
        $orderDir = strtolower((string) ($filters['order_dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
        $allowedOrder = [
            'created_date', 'event_datetime', 'sport_label', 'expert_name', 'selected_element',
            'rating_type', 'rot_id', 'team_name', 'score', 'outcome_wl', 'rating_number', 'profit',
        ];
        if (! in_array($orderColumn, $allowedOrder, true)) {
            $orderColumn = 'created_date';
        }

        $start = max(0, (int) ($filters['start'] ?? 0));
        $length = (int) ($filters['length'] ?? 10);
        if ($length < 1) {
            $length = 10;
        }
        if ($length > 200) {
            $length = 200;
        }

        $rows = $filteredQuery
            ->orderBy($orderColumn, $orderDir)
            ->skip($start)
            ->take($length)
            ->get()
            ->all();

        return [
            'total'    => $total,
            'filtered' => $filtered,
            'rows'     => $rows,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function gradingQuery(array $filters): Builder
    {
        $picks = $this->picks->qualifiedTable('picks');
        $query = DB::connection($this->connection())
            ->table(DB::raw("{$picks} as p"));

        $select = [
            'p.pick_id',
            'p.created_date',
            'p.event_datetime',
            'p.league_id',
            'p.ecapper_id',
            'p.rot_id',
            'p.team_name',
            'p.element_value',
            'p.selected_element',
            'p.rating_type',
            'p.rating_number',
            'p.outcome_wl',
            'p.profit',
            'p.score',
            'p.juice',
            'p.is_done',
            'p.is_expired',
            'p.sport',
        ];

        if ($this->picks->tableExists('sport_status')) {
            $sportStatus = $this->picks->qualifiedTable('sport_status');
            $query->join(DB::raw("{$sportStatus} as ss"), 'ss.league_id', '=', 'p.league_id');
            $select[] = DB::raw('ss.league_abbreviation as sport_label');
        } else {
            $select[] = DB::raw('UPPER(p.sport) as sport_label');
        }

        if ($this->picks->tableExists('users')) {
            $users = $this->picks->qualifiedTable('users');
            $query->join(DB::raw("{$users} as u"), 'u.UserId', '=', 'p.ecapper_id');
            $select[] = DB::raw('u.FirstName as expert_name');
        } elseif ($this->picks->tableExists('ecappers')) {
            $ecappers = $this->picks->qualifiedTable('ecappers');
            $query->leftJoin(DB::raw("{$ecappers} as e"), 'e.ecapper_id', '=', 'p.ecapper_id');
            $select[] = DB::raw('COALESCE(e.name_text, p.ecapper_id) as expert_name');
        } else {
            $select[] = DB::raw('p.ecapper_id as expert_name');
        }

        $query->select($select);

        if (! empty($filters['date_from']) && ! empty($filters['date_to'])) {
            $query->whereRaw('DATE(p.event_datetime) BETWEEN ? AND ?', [
                $filters['date_from'],
                $filters['date_to'],
            ]);
        }

        if (! empty($filters['sport'])) {
            if ($this->picks->tableExists('sport_status')) {
                $query->where('p.league_id', $filters['sport']);
            } else {
                $query->whereRaw('UPPER(p.sport) = ?', [strtoupper((string) $filters['sport'])]);
            }
        }

        $result = strtoupper(trim((string) ($filters['result'] ?? '')));
        if ($result !== '' && $result !== 'PENDING') {
            $query->whereRaw('UPPER(TRIM(COALESCE(p.outcome_wl, \'\'))) = ?', [$result]);
        } else {
            // Hide PENDING / blank until a real result is available.
            $query->whereRaw("UPPER(TRIM(COALESCE(p.outcome_wl, ''))) NOT IN ('', 'PENDING')");
        }

        if (! empty($filters['rating_type'])) {
            $query->where('p.rating_type', strtoupper((string) $filters['rating_type']));
        }

        if (! empty($filters['wager'])) {
            $query->whereRaw('UPPER(p.selected_element) = ?', [strtoupper((string) $filters['wager'])]);
        }

        if (! empty($filters['expert'])) {
            $query->where('p.ecapper_id', $filters['expert']);
        }

        return $query;
    }

    private function applySearch(Builder $query, string $search): void
    {
        $search = trim($search);
        if ($search === '') {
            return;
        }

        $like = '%'.$search.'%';
        $query->where(function (Builder $q) use ($like) {
            $q->where('p.team_name', 'like', $like)
                ->orWhere('p.rot_id', 'like', $like)
                ->orWhere('p.outcome_wl', 'like', $like)
                ->orWhere('p.rating_type', 'like', $like)
                ->orWhere('p.selected_element', 'like', $like)
                ->orWhere('p.element_value', 'like', $like)
                ->orWhere('p.score', 'like', $like);

            if ($this->picks->tableExists('sport_status')) {
                $q->orWhere('ss.league_abbreviation', 'like', $like);
            } else {
                $q->orWhere('p.sport', 'like', $like);
            }

            if ($this->picks->tableExists('users')) {
                $q->orWhere('u.FirstName', 'like', $like);
            } elseif ($this->picks->tableExists('ecappers')) {
                $q->orWhere('e.name_text', 'like', $like);
            }
        });
    }

    private function connection(): string
    {
        return (string) config('picks.connection', 'sports_db');
    }
}
