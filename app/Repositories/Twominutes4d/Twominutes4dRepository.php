<?php

namespace App\Repositories\Twominutes4d;

use App\Models\Twominutes4dRecord;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Twominutes4dRepository
{
    public function datatable(array $filters, int $start, int $length, ?string $search, array $order): array
    {
        $query = Twominutes4dRecord::query();

        if (! empty($filters['sport'])) {
            $query->where('sport', $filters['sport']);
        }
        if (! empty($filters['game_date'])) {
            $query->whereDate('game_date', $filters['game_date']);
        }
        if (! empty($filters['tc'])) {
            $query->where('tc', $filters['tc']);
        }
        if (! empty($filters['team'])) {
            $query->where('team', 'like', '%' . $filters['team'] . '%');
        }

        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('team', 'like', "%{$search}%")
                    ->orWhere('tc', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%")
                    ->orWhere('criteria_code', 'like', "%{$search}%")
                    ->orWhere('mrt', 'like', "%{$search}%")
                    ->orWhere('streak', 'like', "%{$search}%");
            });
        }

        $recordsFiltered = (clone $query)->count();
        $recordsTotal = Twominutes4dRecord::query()
            ->when(! empty($filters['sport']), fn ($q) => $q->where('sport', $filters['sport']))
            ->count();

        $premium = ! empty($filters['premium']);
        if ($premium) {
            // Pretty board: keep games together (Rot), then TC priority, then criteria
            $query->orderBy('game_date')
                ->orderBy('rot')
                ->orderBy('team')
                ->orderByRaw("FIELD(tc, 'Overall', 'Site', 'Series', 'Situational', 'Schedule', 'Game', 'Line')")
                ->orderBy('criteria_num')
                ->orderBy('id');
        } else {
            $colMap = [
                0 => 'game_date',
                1 => 'rot',
                2 => 'tc',
                3 => 'team',
                4 => 'mrt',
                5 => 'streak',
                6 => 'role',
                7 => 'current_line',
                8 => 'avg_line',
                9 => 'avg_ld',
                10 => 'this_year',
                11 => 'overall',
                12 => 'pct',
                13 => 'criteria_num',
                14 => 'criteria_code',
            ];
            $colIdx = (int) ($order['column'] ?? 0);
            $dir = strtolower((string) ($order['dir'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';
            $col = $colMap[$colIdx] ?? 'game_date';
            $query->orderBy($col, $dir)->orderBy('id', 'desc');
        }

        $rows = $query->skip(max(0, $start))->take(max(1, $length))->get();

        return [
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'rows' => $rows,
        ];
    }

    /**
     * Replace rows for a sport scoped to the game date(s) present in the import.
     *
     * @param  list<string>|string|null  $gameDates
     * @param  list<array<string, mixed>>  $rows
     */
    public function replaceImport(string $sport, $gameDates, array $rows, string $batch, string $filename): int
    {
        return DB::transaction(function () use ($sport, $gameDates, $rows, $batch, $filename) {
            $delete = Twominutes4dRecord::query()->where('sport', $sport);
            if (is_string($gameDates) && $gameDates !== '') {
                $delete->whereDate('game_date', $gameDates);
            } elseif (is_array($gameDates) && $gameDates !== []) {
                $delete->where(function ($q) use ($gameDates) {
                    foreach ($gameDates as $d) {
                        $q->orWhereDate('game_date', $d);
                    }
                });
            }
            $delete->delete();

            $now = now();
            $chunk = [];
            $count = 0;
            foreach ($rows as $row) {
                $row['sport'] = $sport;
                $row['import_batch'] = $batch;
                $row['source_filename'] = $filename;
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $chunk[] = $row;
                $count++;
                if (count($chunk) >= 200) {
                    Twominutes4dRecord::insert($chunk);
                    $chunk = [];
                }
            }
            if ($chunk !== []) {
                Twominutes4dRecord::insert($chunk);
            }

            return $count;
        });
    }

    public function latestDates(string $sport = 'nba', int $limit = 14): Collection
    {
        return Twominutes4dRecord::query()
            ->where('sport', $sport)
            ->whereNotNull('game_date')
            ->select('game_date')
            ->distinct()
            ->orderByDesc('game_date')
            ->limit($limit)
            ->pluck('game_date');
    }

    public function countForSport(?string $sport = null): int
    {
        return Twominutes4dRecord::query()
            ->when($sport, fn ($q) => $q->where('sport', $sport))
            ->count();
    }

    public function latestGameDate(?string $sport = null): ?string
    {
        $q = Twominutes4dRecord::query()->whereNotNull('game_date');
        if ($sport && $sport !== 'all') {
            $q->where('sport', $sport);
        }
        $date = $q->orderByDesc('game_date')->value('game_date');

        return $date ? Carbon::parse($date)->format('Y-m-d') : null;
    }

    /**
     * Premium board rows for public grading (pretty sort, latest slate).
     *
     * @return Collection<int, Twominutes4dRecord>
     */
    public function premiumBoardRows(?string $sport, ?string $gameDate, int $limit = 120, ?string $boardType = null): Collection
    {
        $query = Twominutes4dRecord::query();

        if ($sport && $sport !== 'all') {
            $query->where('sport', $sport);
        }
        if ($gameDate) {
            $query->whereDate('game_date', $gameDate);
        }
        $this->applyBoardTypeFilter($query, $boardType);

        return $query
            ->orderBy('rot')
            ->orderBy('team')
            ->orderByRaw("FIELD(tc, 'Overall', 'Site', 'Series', 'Situational', 'Schedule', 'Game', 'Line')")
            ->orderBy('criteria_num')
            ->orderBy('id')
            ->limit(max(1, $limit))
            ->get();
    }

    /**
     * @return array<string, int>
     */
    public function countsBySport(): array
    {
        return Twominutes4dRecord::query()
            ->selectRaw('sport, COUNT(*) as c')
            ->groupBy('sport')
            ->pluck('c', 'sport')
            ->map(fn ($c) => (int) $c)
            ->all();
    }

    /**
     * Rows for scoreboard windows (preferred TC only).
     *
     * @param  list<string>  $preferredTc
     * @return Collection<int, Twominutes4dRecord>
     */
    public function scoreboardRows(?string $sport, ?string $from, ?string $to, array $preferredTc = [], int $limit = 8000): Collection
    {
        $query = Twominutes4dRecord::query()->whereNotNull('game_date');

        if ($sport && $sport !== 'all') {
            $query->where('sport', $sport);
        }
        if ($preferredTc !== []) {
            $query->whereIn('tc', $preferredTc);
        }
        if ($from) {
            $query->whereDate('game_date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('game_date', '<=', $to);
        }

        return $query
            ->select(['id', 'uuid', 'sport', 'rot', 'tc', 'team', 'pct', 'game_date'])
            ->orderBy('game_date')
            ->orderBy('rot')
            ->orderBy('id')
            ->limit(max(1, $limit))
            ->get();
    }

    /**
     * Full-file board rows with filters (public Complex navigate / filter).
     *
     * @param  array{sport?:string|null,game_date?:string|null,tc?:string|null,team?:string|null,q?:string|null}  $filters
     * @return array{total:int,rows:Collection<int, Twominutes4dRecord>}
     */
    public function fileBoard(array $filters, int $page = 1, int $perPage = 50): array
    {
        $query = Twominutes4dRecord::query();

        $sport = $filters['sport'] ?? null;
        if ($sport && $sport !== 'all') {
            $query->where('sport', $sport);
        }
        if (! empty($filters['game_date'])) {
            $query->whereDate('game_date', $filters['game_date']);
        }
        if (! empty($filters['tc'])) {
            $query->where('tc', $filters['tc']);
        }
        if (! empty($filters['team'])) {
            $query->where('team', 'like', '%' . $filters['team'] . '%');
        }
        $this->applyBoardTypeFilter($query, $filters['type'] ?? ($filters['board_type'] ?? null));
        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $query->where(function ($inner) use ($q) {
                $inner->where('team', 'like', "%{$q}%")
                    ->orWhere('tc', 'like', "%{$q}%")
                    ->orWhere('role', 'like', "%{$q}%")
                    ->orWhere('streak', 'like', "%{$q}%")
                    ->orWhere('criteria_code', 'like', "%{$q}%")
                    ->orWhere('mrt', 'like', "%{$q}%")
                    ->orWhere('type', 'like', "%{$q}%");
            });
        }

        $total = (clone $query)->count();
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));

        $rows = $query
            ->orderBy('rot')
            ->orderBy('team')
            ->orderByRaw("FIELD(tc, 'Overall', 'Site', 'Series', 'Situational', 'Schedule', 'Game', 'Line')")
            ->orderBy('criteria_num')
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get([
                'uuid', 'sport', 'rot', 'tc', 'game_date', 'team', 'mrt', 'streak', 'role', 'type',
                'current_line', 'avg_line', 'avg_ld', 'this_year', 'overall', 'pct',
                'criteria_num', 'criteria_code',
            ]);

        return [
            'total' => $total,
            'rows' => $rows,
        ];
    }

    /**
     * Marc Type: ATS | OU | SU (DB: ATS, OUATS, SU).
     */
    private function applyBoardTypeFilter($query, ?string $boardType): void
    {
        $key = strtolower(trim((string) $boardType));
        if ($key === '' || $key === 'all') {
            return;
        }
        if (in_array($key, ['ou', 'ouats'], true)) {
            $query->where(function ($q) {
                $q->where('type', 'OUATS')
                    ->orWhere(function ($inner) {
                        $inner->where('type', 'like', '%OU%')->where('type', '!=', 'ATS');
                    });
            });

            return;
        }
        if ($key === 'su') {
            $query->where('type', 'SU');

            return;
        }
        // ats (default)
        $query->where(function ($q) {
            $q->where('type', 'ATS')
                ->orWhere(function ($inner) {
                    $inner->where('type', 'like', '%ATS%')
                        ->where('type', 'not like', '%OU%');
                });
        });
    }

    public function findByUuid(string $uuid): ?Twominutes4dRecord
    {
        return Twominutes4dRecord::query()->where('uuid', $uuid)->first();
    }

    public function updateRole(string $uuid, ?string $role): ?Twominutes4dRecord
    {
        $row = $this->findByUuid($uuid);
        if (! $row) {
            return null;
        }

        $role = $role !== null ? trim($role) : null;
        $row->role = $role === '' ? null : $role;
        $row->save();

        return $row->fresh();
    }
}
