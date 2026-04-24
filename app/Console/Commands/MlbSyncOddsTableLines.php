<?php

namespace App\Console\Commands;

use App\Services\Mlb2026\MlbOddsTableLineSync;
use Illuminate\Console\Command;

class MlbSyncOddsTableLines extends Command
{
    protected $signature = 'mlb:sync-odds-table-lines';

    protected $description = 'Copy MLB moneylines from odds+teams into mlb_games (by date and home/away team)';

    public function handle(MlbOddsTableLineSync $sync): int
    {
        $this->info('Syncing MLB lines from odds table…');
        $n = $sync->sync();
        $this->info("Done. Updated {$n} game(s).");

        return self::SUCCESS;
    }
}
