<?php

namespace App\Console\Commands\Picks;

use App\Repositories\Picks\PicksRepository;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PicksActiveDebugCommand extends Command
{
    protected $signature = 'picks:active-debug {--rot= : rot_id to diagnose (e.g. 225533)}';

    protected $description = 'Show why picks appear or not on Today\'s Picks vs grading';

    public function handle(PicksRepository $repository): int
    {
        $status = $repository->connectionStatus(true);
        if (! $status['ok']) {
            $this->error($status['message']);

            return self::FAILURE;
        }

        $now = Carbon::now()->format('Y-m-d H:i:s');
        $all = $repository->activePicks(['sport' => 'ALL', 'expert' => 'ALL', 'type' => 'ALL'], $now);
        $this->info('Today\'s Picks query returned: '.count($all).' row(s) at '.$now);

        $rot = (string) $this->option('rot');
        if ($rot !== '') {
            $diag = $repository->diagnoseActivePick($rot);
            $this->line(json_encode($diag, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        }

        return self::SUCCESS;
    }
}
