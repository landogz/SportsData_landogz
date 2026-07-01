<?php

namespace App\Repositories\Picks;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PicksRepository
{
    private function connectionName(): string
    {
        return (string) config('picks.connection', 'sports_db');
    }

    /**
     * Database/schema that contains picks and ecappers.
     */
    public function picksDataDatabase(): string
    {
        $override = trim((string) config('picks.data_database', ''));

        if ($override !== '') {
            return $override;
        }

        return (string) config('database.connections.'.$this->connectionName().'.database', '');
    }

    public function qualifiedTable(string $table): string
    {
        $database = $this->picksDataDatabase();

        return $database !== '' ? "{$database}.{$table}" : $table;
    }

    public function tableExists(string $table): bool
    {
        $database = $this->picksDataDatabase();
        if ($database === '') {
            return false;
        }

        $row = DB::connection($this->connectionName())->selectOne(
            'SELECT COUNT(*) AS c FROM information_schema.tables WHERE table_schema = ? AND table_name = ?',
            [$database, $table]
        );

        return (int) ($row->c ?? 0) > 0;
    }

    /**
     * @return list<array{database: string, picks: bool, ecappers: bool}>
     */
    public function discoverPicksDatabases(): array
    {
        $connection = $this->connectionName();
        $db = DB::connection($connection);
        $db->getPdo();

        $skip = ['information_schema', 'mysql', 'performance_schema', 'sys'];
        $rows = $db->select('SHOW DATABASES');
        $found = [];

        foreach ($rows as $row) {
            $database = (string) (array_values((array) $row)[0] ?? '');
            if ($database === '' || in_array($database, $skip, true)) {
                continue;
            }

            $hasPicks = $this->schemaHasTable($database, 'picks');
            $hasEcappers = $this->schemaHasTable($database, 'ecappers');

            if ($hasPicks || $hasEcappers) {
                $found[] = [
                    'database' => $database,
                    'picks'    => $hasPicks,
                    'ecappers' => $hasEcappers,
                ];
            }
        }

        return $found;
    }

    /**
     * @return list<array{database: string, tables: list<string>}>
     */
    public function listAllDatabaseTables(?string $onlyDatabase = null): array
    {
        $connection = $this->connectionName();
        $db = DB::connection($connection);
        $db->getPdo();

        $skip = ['information_schema', 'mysql', 'performance_schema', 'sys'];
        $databases = [];

        if ($onlyDatabase !== null && $onlyDatabase !== '') {
            $databases = [$onlyDatabase];
        } else {
            foreach ($db->select('SHOW DATABASES') as $row) {
                $name = (string) (array_values((array) $row)[0] ?? '');
                if ($name !== '' && ! in_array($name, $skip, true)) {
                    $databases[] = $name;
                }
            }
        }

        $result = [];
        foreach ($databases as $database) {
            $tables = $db->select(
                'SELECT table_name FROM information_schema.tables WHERE table_schema = ? ORDER BY table_name',
                [$database]
            );

            $result[] = [
                'database' => $database,
                'tables'   => array_map(
                    static fn ($row) => (string) ($row->table_name ?? ''),
                    $tables
                ),
            ];
        }

        return $result;
    }

    private function schemaHasTable(string $database, string $table): bool
    {
        $row = DB::connection($this->connectionName())->selectOne(
            'SELECT COUNT(*) AS c FROM information_schema.tables WHERE table_schema = ? AND table_name = ?',
            [$database, $table]
        );

        return (int) ($row->c ?? 0) > 0;
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function connectionStatus(bool $verbose = false): array
    {
        $connection = $this->connectionName();
        $dataDatabase = $this->picksDataDatabase();
        $host = (string) config("database.connections.{$connection}.host");
        $port = (string) config("database.connections.{$connection}.port", '3306');
        $username = (string) config("database.connections.{$connection}.username");

        if ($host === '' || $username === '') {
            return [
                'ok' => false,
                'message' => 'Picks database is not configured. Set SPORTS_DB_HOST, SPORTS_DB_DATABASE, SPORTS_DB_USERNAME, and SPORTS_DB_PASSWORD in .env, then run php artisan config:clear.',
            ];
        }

        if ($dataDatabase === '') {
            return [
                'ok' => false,
                'message' => 'SPORTS_DB_DATABASE (or SPORTS_DB_PICKS_DATABASE) is not set.',
            ];
        }

        try {
            DB::connection($connection)->getPdo();

            foreach ((array) config('picks.required_tables', ['picks', 'ecappers']) as $table) {
                if (! $this->tableExists($table)) {
                    return [
                        'ok' => false,
                        'message' => "Table \"{$table}\" was not found in database \"{$dataDatabase}\" on {$host}. Run php artisan picks:db-discover to find the correct database, then set SPORTS_DB_PICKS_DATABASE or SPORTS_DB_DATABASE.",
                    ];
                }
            }

            $message = $verbose
                ? "Connected to {$host}:{$port}, picks data in database \"{$dataDatabase}\"."
                : '';

            return ['ok' => true, 'message' => $message];
        } catch (\Throwable $e) {
            Log::warning('Picks DB connection failed', [
                'host' => $host,
                'port' => $port,
                'database' => $dataDatabase,
                'error' => $e->getMessage(),
            ]);

            $detail = (config('app.debug') || $verbose) ? ' '.$e->getMessage() : '';
            $passwordHint = str_contains((string) config("database.connections.{$connection}.password"), '^')
                ? ' If your password contains ^ or #, wrap SPORTS_DB_PASSWORD in double quotes in .env.'
                : '';

            return [
                'ok' => false,
                'message' => "Picks database connection failed to {$host}:{$port}.{$detail}{$passwordHint}",
            ];
        }
    }

    /**
     * @param  array{sport?: string, expert?: string, type?: string}  $filters
     * @return list<array<string, mixed>>
     */
    public function activePicks(array $filters, string $now): array
    {
        $picks = $this->qualifiedTable('picks');
        $ecappers = $this->qualifiedTable('ecappers');
        $dayStart = Carbon::parse($now)->startOfDay()->format('Y-m-d H:i:s');
        $pendingSince = Carbon::parse($now)
            ->subDays((int) config('picks.active_pending_days', 3))
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $query = DB::connection($this->connectionName())
            ->table(DB::raw("{$picks} as p"))
            ->leftJoin(DB::raw("{$ecappers} as e"), 'e.ecapper_id', '=', 'p.ecapper_id');

        $select = [
            'p.pick_id',
            'p.ecapper_id',
            'p.title',
            'p.teaser',
            'p.ticket_type',
            'p.active_date',
            'p.expiration_date',
            'p.event_datetime',
            'p.created_date',
            'p.price',
            'p.rating_type',
            'p.rating_number',
            'p.tplay_designation',
            'p.tplay_title',
            'p.team_name',
            'p.selected_element',
            'p.element_value',
            'p.group_key',
            'p.outcome_wl',
            'p.is_done',
            'p.league_id',
            'p.is_released',
            'p.is_expired',
        ];

        if ($this->tableExists('sport_status')) {
            $sportStatus = $this->qualifiedTable('sport_status');
            $query->leftJoin(DB::raw("{$sportStatus} as ss"), 'ss.league_id', '=', 'p.league_id');
            $select[] = DB::raw('UPPER(COALESCE(ss.league_abbreviation, p.sport)) as sport');
        } else {
            $select[] = DB::raw('UPPER(p.sport) as sport');
        }

        if ($this->tableExists('users')) {
            $users = $this->qualifiedTable('users');
            $query->leftJoin(DB::raw("{$users} as u"), 'u.UserId', '=', 'p.ecapper_id');
            $select[] = DB::raw('COALESCE(u.FirstName, e.name_text, p.ecapper_id) as expert_name');
        } else {
            $select[] = DB::raw('COALESCE(e.name_text, p.ecapper_id) as expert_name');
        }

        $select[] = 'e.photo_uri as expert_photo';

        $query->select($select)
            ->where(function ($released) {
                $this->applyReleasedFilter($released);
            })
            ->where(function ($activeDate) use ($now) {
                $activeDate->whereNull('p.active_date')
                    ->orWhere('p.active_date', '<=', $now);
            })
            ->where(function ($q) use ($now, $dayStart, $pendingSince) {
                $q->where(function ($buyable) use ($now) {
                    $this->applyBuyableWindow($buyable, $now);
                })->orWhere(function ($pending) use ($dayStart, $pendingSince) {
                    $this->applyPendingVisible($pending, $dayStart, $pendingSince);
                });
            });

        $sport = strtoupper((string) ($filters['sport'] ?? 'ALL'));
        if ($sport !== '' && $sport !== 'ALL') {
            if ($this->tableExists('sport_status')) {
                $query->where(function ($q) use ($sport) {
                    $q->whereRaw('UPPER(COALESCE(ss.league_abbreviation, p.sport)) = ?', [$sport])
                        ->orWhere('ss.league_id', $sport);
                });
            } else {
                $query->whereRaw('UPPER(p.sport) = ?', [$sport]);
            }
        }

        $expert = (string) ($filters['expert'] ?? 'ALL');
        if ($expert !== '' && $expert !== 'ALL') {
            $query->where('p.ecapper_id', $expert);
        }

        $type = strtoupper((string) ($filters['type'] ?? 'ALL'));
        if ($type === 'SOLO') {
            $query->where('p.ticket_type', 1);
        } elseif ($type === 'MULTI') {
            $query->where('p.ticket_type', 2);
        }

        return $query
            ->orderByDesc('p.tplay_designation')
            ->orderByDesc('p.rating_number')
            ->orderByDesc('p.active_date')
            ->orderByDesc('p.created_date')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }

    /**
     * Explain why a pick is or is not on Today's Picks (run on server via picks:active-debug).
     *
     * @return array<string, mixed>
     */
    public function diagnoseActivePick(string $rotId): array
    {
        $picks = $this->qualifiedTable('picks');
        $row = DB::connection($this->connectionName())
            ->table(DB::raw("{$picks} as p"))
            ->where('p.rot_id', $rotId)
            ->orderByDesc('p.pick_id')
            ->first();

        if (! $row) {
            return ['found' => false, 'rot_id' => $rotId];
        }

        $now = Carbon::now()->format('Y-m-d H:i:s');
        $dayStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
        $pendingSince = Carbon::now()
            ->subDays((int) config('picks.active_pending_days', 3))
            ->startOfDay()
            ->format('Y-m-d H:i:s');

        $released = $this->pickPassesReleased($row);
        $activeDateOk = $row->active_date === null || $row->active_date <= $now;
        $buyable = $this->pickPassesBuyable($row, $now);
        $pending = $this->pickPassesPendingVisible($row, $dayStart, $pendingSince);

        return [
            'found'           => true,
            'rot_id'          => $rotId,
            'pick_id'         => $row->pick_id,
            'team_name'       => $row->team_name,
            'sport'           => $row->sport,
            'is_released'     => $row->is_released,
            'is_expired'      => $row->is_expired,
            'is_done'         => $row->is_done,
            'outcome_wl'      => $row->outcome_wl,
            'active_date'     => $row->active_date,
            'expiration_date' => $row->expiration_date,
            'event_datetime'  => $row->event_datetime,
            'created_date'    => $row->created_date,
            'on_todays_picks' => $released && $activeDateOk && ($buyable || $pending),
            'checks'          => [
                'released'        => $released,
                'active_date_ok'  => $activeDateOk,
                'buyable_window'  => $buyable,
                'pending_visible' => $pending,
            ],
            'now'             => $now,
            'pending_since'   => $pendingSince,
        ];
    }

    /**
     * @param  \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder  $query
     */
    private function applyReleasedFilter($query): void
    {
        $query->where(function ($r) {
            $r->whereRaw("UPPER(TRIM(CAST(p.is_released AS CHAR))) IN ('Y', 'YES', '1')")
                ->orWhere('p.is_released', 1);
        });
    }

    /**
     * @param  \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder  $query
     */
    private function applyBuyableWindow($query, string $now): void
    {
        $query->where(function ($exp) {
            $exp->whereIn('p.is_expired', [0, '0'])
                ->orWhereNull('p.is_expired');
        })->where(function ($exp) use ($now) {
            $exp->whereNull('p.expiration_date')
                ->orWhere('p.expiration_date', '>=', $now);
        });
    }

    /**
     * @param  \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder  $query
     */
    private function applyPendingVisible($query, string $dayStart, string $pendingSince): void
    {
        $query->where(function ($done) {
            $this->applyNotDoneFilter($done);
        })->where(function ($outcome) {
            $this->applyPendingOutcomeFilter($outcome);
        })->where(function ($when) use ($dayStart, $pendingSince) {
            $when->where(function ($ev) use ($dayStart) {
                $ev->whereNotNull('p.event_datetime')
                    ->where('p.event_datetime', '>=', $dayStart);
            })->orWhere(function ($cr) use ($pendingSince) {
                $cr->whereNotNull('p.created_date')
                    ->where('p.created_date', '>=', $pendingSince);
            });
        });
    }

    /**
     * @param  \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder  $query
     */
    private function applyNotDoneFilter($query): void
    {
        $query->where(function ($done) {
            $done->whereRaw("UPPER(TRIM(CAST(COALESCE(p.is_done, 'N') AS CHAR))) = 'N'")
                ->orWhereIn('p.is_done', [0, '0'])
                ->orWhereNull('p.is_done');
        });
    }

    /**
     * @param  \Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Builder  $query
     */
    private function applyPendingOutcomeFilter($query): void
    {
        $query->where(function ($o) {
            $o->whereNull('p.outcome_wl')
                ->orWhereRaw("TRIM(CAST(p.outcome_wl AS CHAR)) = ''")
                ->orWhereRaw("UPPER(TRIM(CAST(p.outcome_wl AS CHAR))) = 'PENDING'");
        });
    }

    private function pickPassesReleased(object $row): bool
    {
        $v = strtoupper(trim((string) ($row->is_released ?? '')));

        return in_array($v, ['Y', 'YES', '1'], true) || (string) $row->is_released === '1';
    }

    private function pickPassesBuyable(object $row, string $now): bool
    {
        $expired = $row->is_expired;
        if (! in_array($expired, [0, '0', null], true)) {
            return false;
        }
        if ($row->expiration_date === null) {
            return true;
        }

        return (string) $row->expiration_date >= $now;
    }

    private function pickPassesPendingVisible(object $row, string $dayStart, string $pendingSince): bool
    {
        $done = strtoupper(trim((string) ($row->is_done ?? 'N')));
        if (! in_array($done, ['N', '0', ''], true) && $row->is_done !== 0 && $row->is_done !== null) {
            return false;
        }

        $outcome = strtoupper(trim((string) ($row->outcome_wl ?? '')));
        if ($outcome !== '' && $outcome !== 'PENDING') {
            return false;
        }

        if ($row->event_datetime !== null && (string) $row->event_datetime >= $dayStart) {
            return true;
        }

        return $row->created_date !== null && (string) $row->created_date >= $pendingSince;
    }

    /**
     * Experts for filter dropdowns (active + graded picks; prefers users.FirstName like experts admin).
     *
     * @return list<array{ecapper_id: string, name_text: string|null}>
     */
    public function expertsForDropdown(): array
    {
        $picks = $this->qualifiedTable('picks');

        if ($this->tableExists('users')) {
            $users = $this->qualifiedTable('users');
            $rows = DB::connection($this->connectionName())
                ->table(DB::raw("{$picks} as p"))
                ->join(DB::raw("{$users} as u"), 'u.UserId', '=', 'p.ecapper_id')
                ->whereNotNull('p.ecapper_id')
                ->select([
                    'p.ecapper_id',
                    DB::raw('u.FirstName as name_text'),
                ])
                ->distinct()
                ->orderBy('name_text')
                ->get();

            if ($rows->isNotEmpty()) {
                return $rows->map(fn ($row) => (array) $row)->all();
            }
        }

        if ($this->tableExists('ecappers')) {
            $ecappers = $this->qualifiedTable('ecappers');

            return DB::connection($this->connectionName())
                ->table(DB::raw("{$ecappers} as e"))
                ->select('e.ecapper_id', 'e.name_text')
                ->orderBy('e.name_text')
                ->get()
                ->map(fn ($row) => (array) $row)
                ->all();
        }

        return DB::connection($this->connectionName())
            ->table(DB::raw("{$picks} as p"))
            ->whereNotNull('p.ecapper_id')
            ->where('p.ecapper_id', '!=', '')
            ->select([
                'p.ecapper_id',
                DB::raw('p.ecapper_id as name_text'),
            ])
            ->distinct()
            ->orderBy('p.ecapper_id')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }

    /**
     * @return list<array{ecapper_id: string, name_text: string|null}>
     */
    public function filterExperts(): array
    {
        $picks = $this->qualifiedTable('picks');
        $ecappers = $this->qualifiedTable('ecappers');

        return DB::connection($this->connectionName())
            ->table(DB::raw("{$ecappers} as e"))
            ->join(DB::raw("{$picks} as p"), 'p.ecapper_id', '=', 'e.ecapper_id')
            ->where('p.is_released', 'Y')
            ->where('p.is_expired', 0)
            ->select('e.ecapper_id', 'e.name_text')
            ->distinct()
            ->orderBy('e.name_text')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }
}
