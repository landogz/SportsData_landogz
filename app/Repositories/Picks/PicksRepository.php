<?php

namespace App\Repositories\Picks;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PicksRepository
{
    private function connectionName(): string
    {
        return (string) config('picks.connection', 'sports_db');
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function connectionStatus(bool $verbose = false): array
    {
        $connection = $this->connectionName();
        $expectedDb = (string) config('picks.required_database', '');
        $host = (string) config("database.connections.{$connection}.host");
        $port = (string) config("database.connections.{$connection}.port", '3306');
        $username = (string) config("database.connections.{$connection}.username");

        if ($host === '' || $username === '') {
            return [
                'ok' => false,
                'message' => 'Picks database is not configured. Set SPORTS_DB_HOST, SPORTS_DB_DATABASE, SPORTS_DB_USERNAME, and SPORTS_DB_PASSWORD in .env, then run php artisan config:clear.',
            ];
        }

        try {
            $db = DB::connection($connection);
            $db->getPdo();

            $currentDb = (string) ($db->selectOne('SELECT DATABASE() AS db_name')->db_name ?? '');
            if ($expectedDb !== '' && $currentDb !== '' && $currentDb !== $expectedDb) {
                return [
                    'ok' => false,
                    'message' => "Picks database mismatch: connected to \"{$currentDb}\" but SPORTS_DB_DATABASE is \"{$expectedDb}\".",
                ];
            }

            foreach ((array) config('picks.required_tables', ['picks2', 'ecappers']) as $table) {
                if (! Schema::connection($connection)->hasTable($table)) {
                    return [
                        'ok' => false,
                        'message' => "Table \"{$table}\" was not found on database \"{$currentDb}\". Confirm picks data lives on this host/database or update SPORTS_DB_*.",
                    ];
                }
            }

            $message = $verbose ? "Connected to {$host}:{$port}, database \"{$currentDb}\"." : '';

            return ['ok' => true, 'message' => $message];
        } catch (\Throwable $e) {
            Log::warning('Picks DB connection failed', [
                'host' => $host,
                'port' => $port,
                'database' => $expectedDb,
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
        $query = DB::connection($this->connectionName())
            ->table('picks2 as p')
            ->leftJoin('ecappers as e', 'e.ecapper_id', '=', 'p.ecapper_id')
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
     * @return list<array{ecapper_id: string, name_text: string|null}>
     */
    public function filterExperts(): array
    {
        return DB::connection($this->connectionName())
            ->table('ecappers as e')
            ->join('picks2 as p', 'p.ecapper_id', '=', 'e.ecapper_id')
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
