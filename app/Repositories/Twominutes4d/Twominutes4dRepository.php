<?php

namespace App\Repositories\Twominutes4d;

use App\Models\Twominutes4dRecord;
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
                8 => 'this_year',
                9 => 'overall',
                10 => 'pct',
                11 => 'criteria_num',
                12 => 'criteria_code',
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

    public function replaceImport(string $sport, ?string $gameDate, array $rows, string $batch, string $filename): int
    {
        return DB::transaction(function () use ($sport, $gameDate, $rows, $batch, $filename) {
            $delete = Twominutes4dRecord::query()->where('sport', $sport);
            if ($gameDate) {
                $delete->whereDate('game_date', $gameDate);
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
}
