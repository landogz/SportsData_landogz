<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StoreUpcomingEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Run with: php artisan store:upcoming_events
     */
    protected $signature = 'store:upcoming_events';

    /**
     * The console command description.
     */
    protected $description = 'Store odds and scores into upcoming_events table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Fetching odds and scores...');

      $records = DB::table('odds as od1')
    ->select([
        'od1.id',
        'od1.team_id as team1',
        'od2.team_id as team2',
        't1.team_information as conf1',
        't2.team_information as conf2',

        DB::raw("
            CASE 
                WHEN t1.team_information = t2.team_information 
                    THEN 1 
                ELSE 0 
            END AS same_conference
        "),

        DB::raw("
            CASE 
                WHEN (sc.home_score + sc.away_score) IS NULL THEN ''
                WHEN (sc.home_score IS NULL OR sc.away_score IS NULL) THEN 'NULL'
                WHEN od1.side = 'HOME' AND sc.home_score > sc.away_score THEN 'W'
                WHEN od1.side = 'AWAY' AND sc.away_score > sc.home_score THEN 'W'
                ELSE 'L'
            END AS SU
        "),

        DB::raw("
            CASE 
                WHEN od1.game < 0 THEN 'F'
                WHEN od1.game = 0 THEN 'Pk'
                ELSE 'D'
            END AS Line
        "),

        'sc.*', 
        'cf1.BoxData'
    ])
    ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
    ->join('odds as od2', function ($join) {
        $join->on('od1.event_id', '=', 'od2.event_id');
    })
    ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
    ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
    ->leftJoin('cfb4s_test as cf1', 't1.team_id', '=', 'cf1.team_id')
    ->whereColumn('od1.team_id', '!=', 'od2.team_id')
    ->get();

    $this->info('📊 Found ' . $records->count() . ' records.');

        $now = Carbon::now();

foreach ($records as $record) {

    // 1. Decode BoxData
    $box = json_decode($record->BoxData, true);

    if (!$box) {
        // If empty or invalid JSON, create default structure
        $box = [
            'sec_foes' => [],
            'cfb_playoff' => [],
            'all_foes' => [],
            'q4' => []
        ];
    }

    // 2. Update values ------------------------------------------
    // Example logic (adjust as needed)
    $box['sec_foes']['home']  = $record->SU;
    $box['sec_foes']['away']  = $record->SU;
    $box['sec_foes']['h_fav'] = $record->Line;
    $box['sec_foes']['a_fav'] = $record->Line;

    $box['cfb_playoff']['home'] = $record->SU;
    $box['cfb_playoff']['away'] = $record->SU;

    $box['all_foes']['home'] = $record->SU;
    $box['all_foes']['away'] = $record->SU;

    // Example Q4:
    $box['q4']['home'] = $record->SU;
    $box['q4']['away'] = $record->SU;
    $box['q4']['favs'] = $record->Line === 'F' ? 1 : 0;
    $box['q4']['dogs'] = $record->Line === 'D' ? 1 : 0;

    // 3. Save back to DB ------------------------------------------
    DB::table('cfb4s_test')
        ->where('team_id', $record->team1)
        ->update([
            'BoxData' => json_encode($box)
        ]);
}

        

        $this->info('✅ Upcoming events table updated successfully.');
    }
}
