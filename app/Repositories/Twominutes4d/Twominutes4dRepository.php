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

        // Week filter: prefer Tue–Mon date window (works even when sport_week is null/stale).
        $weekFrom = $filters['week_from'] ?? null;
        $weekTo = $filters['week_to'] ?? null;
        if ($weekFrom && $weekTo) {
            $query->where(function ($q) use ($weekFrom, $weekTo, $filters) {
                $q->whereDate('game_date', '>=', $weekFrom)
                    ->whereDate('game_date', '<=', $weekTo);
                if (isset($filters['sport_week']) && $filters['sport_week'] !== '' && $filters['sport_week'] !== null) {
                    $q->orWhere('sport_week', (int) $filters['sport_week']);
                }
            });
        } elseif (isset($filters['sport_week']) && $filters['sport_week'] !== '' && $filters['sport_week'] !== null) {
            $query->where('sport_week', (int) $filters['sport_week']);
        }

        if (! empty($filters['qualify_bucket'])) {
            $query->where('qualify_bucket', $filters['qualify_bucket']);
        }
        if (! empty($filters['surface'])) {
            $surface = strtolower((string) $filters['surface']);
            if ($surface === 'overall') {
                $query->where('qualify_bucket', 'overall');
            } elseif ($surface === 'misc') {
                $query->where('qualify_bucket', 'misc');
            } elseif ($surface === 'tv') {
                $query->where('qualify_bucket', 'overall')->where('is_national_tv', true);
            } elseif ($surface === 'top24') {
                $query->where('qualify_bucket', 'overall')->where('is_top24', true);
            } elseif ($surface === 'discard') {
                $query->where('qualify_bucket', 'discard');
            }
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
                1 => 'sport_week',
                2 => 'rot',
                3 => 'tc',
                4 => 'team',
                5 => 'mrt',
                6 => 'loss_1',
                7 => 'loss_2',
                8 => 'type',
                9 => 'streak',
                10 => 'qualify_bucket',
                11 => 'is_national_tv',
                12 => 'is_top24',
                13 => 'role',
                14 => 'current_line',
                15 => 'avg_line',
                16 => 'avg_ld',
                17 => 'this_year',
                18 => 'pct',
                19 => 'su_grade',
                20 => 'ats_grade',
                21 => 'ou_grade',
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
     * Replace by sport + source_filename when filename is present (Marc Week re-upload).
     * Falls back to sport + game_date(s) when filename is empty.
     *
     * @param  list<string>|string|null  $gameDates
     * @param  list<array<string, mixed>>  $rows
     * @return array{imported:int,replaced:int,replace_mode:string}
     */
    public function replaceImport(string $sport, $gameDates, array $rows, string $batch, string $filename): array
    {
        return DB::transaction(function () use ($sport, $gameDates, $rows, $batch, $filename) {
            $delete = Twominutes4dRecord::query()->where('sport', $sport);
            $mode = 'dates';
            if ($filename !== '') {
                $delete->where('source_filename', $filename);
                $mode = 'filename';
            } elseif (is_string($gameDates) && $gameDates !== '') {
                $delete->whereDate('game_date', $gameDates);
            } elseif (is_array($gameDates) && $gameDates !== []) {
                $delete->where(function ($q) use ($gameDates) {
                    foreach ($gameDates as $d) {
                        $q->orWhereDate('game_date', $d);
                    }
                });
            }
            $replaced = (clone $delete)->count();
            $delete->delete();

            $now = now();
            $chunk = [];
            $count = 0;
            foreach ($rows as $row) {
                $row['sport'] = $sport;
                $row['import_batch'] = $batch;
                $row['source_filename'] = $filename !== '' ? $filename : ($row['source_filename'] ?? null);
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

            return [
                'imported' => $count,
                'replaced' => $replaced,
                'replace_mode' => $mode,
            ];
        });
    }

    /**
     * $recentFrom/$recentTo (Y-m-d, inclusive) bound the scheduled run to
     * games that can still change; without them this is every row for the
     * sport. game_date here is a DATE column, so a plain range compare is
     * index-friendly.
     *
     * @return Collection<int, Twominutes4dRecord>
     */
    public function rowsForGrading(
        string $sport,
        ?int $week = null,
        ?string $gameDate = null,
        ?string $weekFrom = null,
        ?string $weekTo = null,
        ?string $recentFrom = null,
        ?string $recentTo = null
    ): Collection {
        $query = Twominutes4dRecord::query()->where('sport', $sport);
        if ($recentFrom && $recentTo) {
            $query->whereBetween('game_date', [$recentFrom, $recentTo]);
        }
        if ($weekFrom && $weekTo) {
            $query->where(function ($q) use ($week, $weekFrom, $weekTo) {
                $q->whereDate('game_date', '>=', $weekFrom)
                    ->whereDate('game_date', '<=', $weekTo);
                if ($week !== null) {
                    $q->orWhere('sport_week', $week);
                }
            });
        } elseif ($week !== null) {
            $query->where('sport_week', $week);
        }
        if ($gameDate) {
            $query->whereDate('game_date', $gameDate);
        }

        return $query->orderBy('game_date')->orderBy('id')->get();
    }

    /**
     * Searchable team list for Add/Edit (teams table + names already in 4D).
     *
     * @return list<array{name:string,logo:?string}>
     */
    public function teamsForSport(string $sport): array
    {
        $sport = strtolower(trim($sport));
        $leagueId = (int) config('twominutes_4d.league_ids.' . $sport, 0);
        $byName = [];

        if ($leagueId > 0) {
            $rows = DB::table('teams')
                ->where('league_id', $leagueId)
                ->whereNotNull('team_name')
                ->where('team_name', '!=', '')
                ->orderBy('team_name')
                ->get(['team_name', 'logo']);

            foreach ($rows as $row) {
                $name = trim((string) $row->team_name);
                if ($name === '') {
                    continue;
                }
                $key = strtoupper($name);
                if (! isset($byName[$key])) {
                    $byName[$key] = [
                        'name' => $name,
                        'logo' => $row->logo ? (string) $row->logo : null,
                    ];
                }
            }
        }

        $existing = Twominutes4dRecord::query()
            ->where('sport', $sport)
            ->whereNotNull('team')
            ->where('team', '!=', '')
            ->distinct()
            ->orderBy('team')
            ->pluck('team');

        foreach ($existing as $name) {
            $name = trim((string) $name);
            if ($name === '') {
                continue;
            }
            $key = strtoupper($name);
            if (! isset($byName[$key])) {
                $byName[$key] = [
                    'name' => $name,
                    'logo' => null,
                ];
            }
        }

        $list = array_values($byName);
        usort($list, static fn ($a, $b) => strcasecmp($a['name'], $b['name']));

        return $list;
    }

    public function createRow(array $attrs): Twominutes4dRecord
    {
        return Twominutes4dRecord::create($attrs);
    }

    public function updateRow(string $uuid, array $attrs): ?Twominutes4dRecord
    {
        $row = $this->findByUuid($uuid);
        if (! $row) {
            return null;
        }
        $row->fill($attrs);
        $row->save();

        return $row->fresh();
    }

    public function deleteByUuid(string $uuid): bool
    {
        $row = $this->findByUuid($uuid);
        if (! $row) {
            return false;
        }

        return (bool) $row->delete();
    }

    /**
     * @return list<string>
     */
    public function distinctFilenames(string $sport, int $limit = 20): array
    {
        return Twominutes4dRecord::query()
            ->where('sport', $sport)
            ->whereNotNull('source_filename')
            ->where('source_filename', '!=', '')
            ->select('source_filename')
            ->distinct()
            ->orderByDesc('id')
            ->limit($limit)
            ->pluck('source_filename')
            ->map(fn ($f) => (string) $f)
            ->values()
            ->all();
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

        // Marc $Smart: Overall = exact 10-0/1/2; exclude discard.
        $query->where(function ($q) {
            $q->where('qualify_bucket', 'overall')
                ->orWhere(function ($inner) {
                    $inner->whereNull('qualify_bucket')
                        ->whereRaw("TRIM(COALESCE(streak, '')) REGEXP '^10-[012]$'");
                });
        });
        $query->where(function ($q) {
            $q->whereNull('qualify_bucket')
                ->orWhere('qualify_bucket', '!=', 'discard');
        });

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
     * Slate rows for conflict / $Smart engine: Overall 10-x + Misc 9-x (exclude discard).
     *
     * @return Collection<int, Twominutes4dRecord>
     */
    public function conflictSlateRows(?string $sport, ?string $gameDate, int $limit = 4000, ?string $boardType = null): Collection
    {
        $query = Twominutes4dRecord::query();

        if ($sport && $sport !== 'all') {
            $query->where('sport', $sport);
        }
        if ($gameDate) {
            $query->whereDate('game_date', $gameDate);
        }
        $this->applyBoardTypeFilter($query, $boardType);

        $query->where(function ($q) {
            $q->whereIn('qualify_bucket', ['overall', 'misc'])
                ->orWhere(function ($inner) {
                    $inner->whereNull('qualify_bucket')
                        ->where(function ($streak) {
                            $streak->whereRaw("TRIM(COALESCE(streak, '')) REGEXP '^10-[012]$'")
                                ->orWhereRaw("TRIM(COALESCE(streak, '')) REGEXP '^9-[012]$'");
                        });
                });
        });
        $query->where(function ($q) {
            $q->whereNull('qualify_bucket')
                ->orWhere('qualify_bucket', '!=', 'discard');
        });

        return $query
            ->orderBy('rot')
            ->orderBy('team')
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
