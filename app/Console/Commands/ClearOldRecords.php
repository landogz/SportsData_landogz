<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Libraries\RequestResponse;
use App\Models\Odds;
use App\Models\OpenOdds;
use App\Models\Scores;
use App\Models\LastHour;
use Carbon\Carbon;

class ClearOldRecords extends Command
{
    protected $signature = 'clear:old_records';

    protected $description = 'Deletes records older than 3 days from three database tables';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $threeDaysAgo = Carbon::now()->subDays(3);

        Odds::where('created_at', '<', $threeDaysAgo)->delete();
        OpenOdds::where('created_at', '<', $threeDaysAgo)->delete();
        Scores::where('created_at', '<', $threeDaysAgo)->delete();
        LastHour::where('created_at', '<', $threeDaysAgo)->delete();

        $this->info('Old records deleted from all three tables successfully.');
    }
}
