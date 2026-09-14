<?php

namespace App\Console\Commands;

use App\Services\Twominutes4d\Twominutes4dTop24Sync;
use Illuminate\Console\Command;

class Twominutes4dSyncTop24Command extends Command
{
    protected $signature = 'twominutes4d:sync-top24
        {--year= : Optional CFB Top 24 year (defaults to active year)}
        {--clear-missing : Clear is_top24 when team is no longer in Top 24}';

    protected $description = 'Flag CFB twominutes_4d_records.is_top24 from static CFB Playoff Top 24 slots';

    public function handle(Twominutes4dTop24Sync $sync): int
    {
        $yearOpt = $this->option('year');
        $year = $yearOpt !== null && $yearOpt !== '' ? (int) $yearOpt : null;
        $clear = (bool) $this->option('clear-missing');

        $result = $sync->syncCfb($year, $clear);

        $this->info(sprintf(
            'Top 24 sync: scanned %d · flagged %d · cleared %d',
            $result['scanned'],
            $result['flagged'],
            $result['cleared']
        ));

        return self::SUCCESS;
    }
}
