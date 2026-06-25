<?php

namespace App\Console\Commands\Picks;

use App\Repositories\Picks\PicksRepository;
use Illuminate\Console\Command;

class PicksDbDiscoverCommand extends Command
{
    protected $signature = 'picks:db-discover';

    protected $description = 'Scan the picks MySQL server for databases containing picks2 / ecappers';

    public function handle(PicksRepository $repository): int
    {
        $connection = (string) config('picks.connection', 'sports_db');
        $cfg = (array) config("database.connections.{$connection}", []);

        $this->info('Scanning '.$cfg['host'].':'.($cfg['port'] ?? '3306').' for picks tables...');

        try {
            $matches = $repository->discoverPicksDatabases();
        } catch (\Throwable $e) {
            $this->error('Could not scan server: '.$e->getMessage());

            return self::FAILURE;
        }

        if ($matches === []) {
            $this->warn('No picks2 or ecappers tables found on any accessible database.');
            $this->line('The legacy picksite DB may be on another host (e.g. 10.0.0.120:9306, database sports).');
            $this->line('Run: php artisan picks:db-tables');

            return self::FAILURE;
        }

        $this->table(
            ['Database', 'picks2', 'ecappers', 'ready'],
            array_map(static function (array $row) {
                $ready = $row['picks2'] && $row['ecappers'] ? 'yes' : 'partial';

                return [
                    $row['database'],
                    $row['picks2'] ? 'yes' : 'no',
                    $row['ecappers'] ? 'yes' : 'no',
                    $ready,
                ];
            }, $matches)
        );

        $best = collect($matches)->first(fn (array $row) => $row['picks2'] && $row['ecappers']);
        if ($best) {
            $this->newLine();
            $this->info('Recommended .env (same host/credentials):');
            $this->line('SPORTS_DB_PICKS_DATABASE='.$best['database']);
            $this->line('# or set SPORTS_DB_DATABASE='.$best['database']);
        }

        return self::SUCCESS;
    }
}
