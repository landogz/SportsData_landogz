<?php

namespace App\Console\Commands\Picks;

use App\Repositories\Picks\PicksRepository;
use Illuminate\Console\Command;

class PicksDbTablesCommand extends Command
{
    protected $signature = 'picks:db-tables
                            {--database= : Only list tables for this database/schema}
                            {--picks : Only show the configured picks data database}';

    protected $description = 'List all tables on the picks MySQL server (all accessible databases by default)';

    public function handle(PicksRepository $repository): int
    {
        $connection = (string) config('picks.connection', 'sports_db');
        $cfg = (array) config("database.connections.{$connection}", []);

        $onlyDatabase = $this->option('database');
        if ($this->option('picks')) {
            $onlyDatabase = $repository->picksDataDatabase();
        }

        $this->info('Tables on '.$cfg['host'].':'.($cfg['port'] ?? '3306'));

        try {
            $groups = $repository->listAllDatabaseTables($onlyDatabase ?: null);
        } catch (\Throwable $e) {
            $this->error('Could not list tables: '.$e->getMessage());

            return self::FAILURE;
        }

        if ($groups === []) {
            $this->warn('No databases or tables found.');

            return self::FAILURE;
        }

        $rows = [];
        foreach ($groups as $group) {
            $database = $group['database'];
            $tables = $group['tables'];

            if ($tables === []) {
                $rows[] = [$database, '(no tables)', ''];

                continue;
            }

            foreach ($tables as $index => $table) {
                $rows[] = [
                    $index === 0 ? $database : '',
                    $table,
                    $this->tableFlag($table),
                ];
            }
        }

        $this->table(['Database', 'Table', 'Note'], $rows);

        $total = array_sum(array_map(static fn (array $g) => count($g['tables']), $groups));
        $this->newLine();
        $this->line("{$total} table(s) across ".count($groups).' database(s).');

        return self::SUCCESS;
    }

    private function tableFlag(string $table): string
    {
        return match ($table) {
            'picks2'    => 'picks data',
            'ecappers'  => 'picks data',
            default     => '',
        };
    }
}
