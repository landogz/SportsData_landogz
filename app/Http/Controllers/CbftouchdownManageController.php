<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use App\Models\ApiDetails;
use App\Models\Odds;
use App\Models\OpenOdds;
use App\Models\Scores;
use App\Models\Teams;


use Illuminate\Http\Request;

class CbftouchdownManageController extends Controller
{
    public function cbfFetch()
    {
        // Show list of CBF touchdowns
    $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
        ->where('alltimes.category', '4core')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

       $teamIds = [
        'TEXAS'      => 49,
        'PENN-ST'    => 57,
        'GEORGIA'    => 107,
        'OHIO-STATE' => 56,
        'CLEMSON'    => 35,
        'LSU'        => 117,
        'MIAMI'      => 65,
        'NOTRE-DAME' => 137,
        'ALABAMA'    => 116,
        'OREGON'     => 97,
        'SOUTH-CAROLINA' => 111,
        'TEXAS-A-M'  => 50,
        'SMU'        => 133,
        'FLORIDA1'   => 108,
        'KANSAS-ST'  => 43,
        'MICHIGAN'   => 59,
        'BYU'        => 121,
        'ILLINOIS'   => 64,
        'IOWA'       => 58,
        'MISSOURI'   => 45,
        'OKLAHOMA'   => 48,
        'AUBURN'     => 113,
        'USC'        => 104,
        'ARIZONA-STATE' => 99,

    ];

    $weatherData = [];
    foreach ($teamIds as $team => $id) {
        $response = Http::get("https://sportsdata.com/api/weather/0");
        //  $response = Http::get("http://test.sportsdataodds.com/api/weather/{$id}");
        $weatherData[$team] = $response->json();
    }
    $games = DB::table('odds as o1')
    ->join('odds as home', function ($join) {
        $join->on('o1.event_id', '=', 'home.event_id')
             ->where('home.side', 'HOME');
    })
    ->join('odds as away', function ($join) {
        $join->on('o1.event_id', '=', 'away.event_id')
             ->where('away.side', 'AWAY');
    })
    ->where('o1.team_id', 1) // your team (either home or away)
    ->whereDate('o1.event_datetime_input', '>=', Carbon::today())
    ->orderBy('o1.event_datetime_input', 'asc')
    ->select([
        'o1.event_id',
        'home.team_id as home_team_id',
        'away.team_id as away_team_id',
        DB::raw("CASE WHEN home.team_id = $id THEN away.team_id ELSE home.team_id END as opponent_team_id"),
        'o1.event_datetime_input'
    ])
    ->get();
    dd($games);
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.cfb-dynamic-playoff', compact('fourcorewinCount','games','weatherData','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
        // return view('pages.cfb-dynamic-playoff');
    }
}
