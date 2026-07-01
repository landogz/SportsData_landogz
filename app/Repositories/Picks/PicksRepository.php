<?php

namespace App\Repositories\Picks;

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

        $query = DB::connection($this->connectionName())
            ->table(DB::raw("{$picks} as p"))
            ->leftJoin(DB::raw("{$ecappers} as e"), 'e.ecapper_id', '=', 'p.ecapper_id')
            ->select([
                'p.pick_id',
                'p.ecapper_id',
                'e.name_text as expert_name',
                'e.photo_uri as expert_photo',
                'p.title',
                'p.teaser',
                'p.sport',
                'p.ticket_type',
                'p.active_date',
                'p.expiration_date',
                'p.event_datetime',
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
            ])
            ->where('p.is_released', 'Y')
            ->where('p.is_expired', 0)
            ->where('p.active_date', '<=', $now)
            ->where(function ($q) use ($now) {
                $q->whereNull('p.expiration_date')
                    ->orWhere('p.expiration_date', '>=', $now);
            });

        $sport = strtoupper((string) ($filters['sport'] ?? 'ALL'));
        if ($sport !== '' && $sport !== 'ALL') {
            $query->where('p.sport', $sport);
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
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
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
