<?php

namespace App\Console\Commands\Picks;

use App\Repositories\Picks\PicksRepository;
use Illuminate\Console\Command;

class PicksDbCheckCommand extends Command
{
    protected $signature = 'picks:db-check';

    protected $description = 'Test the SPORTS_DB picks database connection and required tables';

    public function handle(PicksRepository $repository): int
    {
        $connection = (string) config('picks.connection', 'sports_db');
        $cfg = (array) config("database.connections.{$connection}", []);

        $this->info('Picks DB configuration');
        $this->table(['Key', 'Value'], [
            ['connection', $connection],
            ['host', (string) ($cfg['host'] ?? '')],
            ['port', (string) ($cfg['port'] ?? '3306')],
            ['database', (string) ($cfg['database'] ?? '')],
            ['picks data database', $repository->picksDataDatabase()],
            ['username', (string) ($cfg['username'] ?? '')],
            ['password set', ($cfg['password'] ?? '') !== '' ? 'yes' : 'no'],
        ]);

        $status = $repository->connectionStatus(true);
        if ($status['ok']) {
            $this->info('OK: ' . ($status['message'] ?: 'Connection and tables verified.'));

            return self::SUCCESS;
        }

        $this->error($status['message']);
        $this->line('Try: php artisan picks:db-discover');
        $this->line('Or:  php artisan picks:db-tables');

        return self::FAILURE;
    }
}
