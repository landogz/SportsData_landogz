<?php

namespace App\Console\Commands;

use App\Services\MlbQualificationEngine;
use Illuminate\Console\Command;

class MlbSyncDonbest extends Command
{
    protected $signature = 'mlb:sync-donbest';
    protected $description = 'Pull MLB moneylines from DonBest XML and update mlb_games';

    public function handle(MlbQualificationEngine $engine): int
    {
        $this->info('Syncing DonBest MLB lines...');
        $engine->syncDonBestLines();
        $this->info('Done.');
        return self::SUCCESS;
    }
}
