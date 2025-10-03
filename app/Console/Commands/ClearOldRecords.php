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

    // public function handle()
    // {
    //     $threeDaysAgo = Carbon::now()->subDays(7);

    //     Odds::where('created_at', '<', $threeDaysAgo)->delete();
    //     OpenOdds::where('created_at', '<', $threeDaysAgo)->delete();
    //     Scores::where('created_at', '<', $threeDaysAgo)->delete();
    //     LastHour::where('created_at', '<', $threeDaysAgo)->delete();

    //     $this->info('Old records deleted from all three tables successfully.');
    // }

    public function handle()
{
    $threeDaysAgo = Carbon::now()->subDays(3);
    $sevenDaysAgo = Carbon::now()->subDays(7);

$eventIdsToDelete = Odds::where(function ($query) use ($threeDaysAgo, $sevenDaysAgo) {
        $query->where(function ($q) use ($sevenDaysAgo) {
            $q->whereIn('league_id', [1, 2])
              ->where('created_at', '<', $sevenDaysAgo);
        })
        ->orWhere(function ($q) use ($threeDaysAgo) {
            $q->whereNotIn('league_id', [1, 2])
              ->where('created_at', '<', $threeDaysAgo);
        });
    })
    ->distinct()
    ->pluck('event_id');

    LastHour::whereIn('event_id', $eventIdsToDelete)->delete();

$tables = [Odds::class, OpenOdds::class, Scores::class];

foreach ($tables as $table) {
    $table::where(function ($query) use ($threeDaysAgo, $sevenDaysAgo) {
        $query->where(function ($q) use ($sevenDaysAgo) {
            $q->whereIn('league_id', [1,2])
              ->where('created_at', '<', $sevenDaysAgo);
        })
        ->orWhere(function ($q) use ($threeDaysAgo) {
            $q->whereNotIn('league_id', [1,2])
              ->where('created_at', '<', $threeDaysAgo);
        });
    })->delete();
}

    $this->info('Old records deleted from LastHour and other tables successfully.');
}

}
