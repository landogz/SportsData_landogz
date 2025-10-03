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
    public function edit($id)
{
    $game = DB::table('upcoming_events')->where('id', $id)->first();

    if (!$game) {
        return redirect()->route('games.index')->with('error', 'Game not found.');
    }

    // load teams list for dropdown if needed
    $teams = DB::table('teams')->select('team_id','team_name')->get();

    return view('pages.edit-manual-game', compact('game','teams'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'team_id'   => 'required',
        'game_date' => 'required|date',
    ]);
$mainTeam = DB::table('teams')->where('team_id', $request->team_id)->first();
    DB::table('upcoming_events')->where('id', $id)->update([
        'team_id'   => $request->team_id,
        'team_name' => $mainTeam->team_name,
        'game_date' => $request->game_date,
    ]);

    return redirect()->route('games.index')->with('success', 'Game updated successfully!');
}
    public function index()
{
    $games = DB::table('upcoming_events')
        ->orderBy('event_id', 'desc')
        ->orderBy('game_date', 'asc')
        ->get();

    return view('pages.list-manual-games', compact('games'));
}
    public function create()
{
    // You can also fetch teams from DB if you want a dropdown instead of manual entry
      $teams = DB::table('teams')
    ->where('league_id', 2)
    ->select('team_id', 'team_name')
    ->get();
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
    return view('pages.add-manual-games', compact('teams', 'teamIds'));

}
    public function store(Request $request)
{
    $request->validate([
        'main_team' => 'required|integer',
        'team_id'   => 'required|integer|different:main_team', // prevent same team
        'game_date' => 'required|date',
    ]);

    $eventId = rand(100000000, 999999999); // 9-digit random ID
   $mainTeam = DB::table('teams')->where('team_id', $request->main_team)->first();
    $vsTeam   = DB::table('teams')->where('team_id', $request->team_id)->first();
    $records = [
        [
            'event_id'   => $eventId,
            'team_id'    => $request->main_team,
            'team_name'  => $mainTeam->team_name,
            'game_date'  => $request->game_date,
            'su'         =>'',
            'pf_pa'      =>'',
            'line'       =>'',
            'role'       =>'',
            'ou'         =>'',
            'rvng'       =>'',
        ],
        [
            'event_id'   => $eventId,
            'team_id'    => $request->team_id,
            'team_name'  => $vsTeam->team_name,
            'game_date'  => $request->game_date,
            'su'         =>'',
            'pf_pa'      =>'',
            'line'       =>'',
            'role'       =>'',
            'ou'         =>'',
            'rvng'       =>'',

        ],
    ];

    DB::table('upcoming_events')->insert($records);

    return redirect()->back()->with('success', 'Game successfully added!');
}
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
    $games = []; 
    foreach ($teamIds as $team => $id) {
        // $response = Http::get("https://sportsdata.com/api/weather/0");
         $response = Http::get("http://test.sportsdataodds.com/api/weather/{$id}");
        $weatherData[$team] = $response->json();
        //  $teamIdFromWeather = $weatherData[$team]['id'];
$query1 = DB::table('odds as odds1')
    ->leftJoin('odds as odds2', 'odds1.event_id', '=', 'odds2.event_id')
    ->where('odds1.team_id', $id)
    ->where('odds2.team_id', '!=', $id)
    ->select([
        'odds2.id',
        'odds2.event_id',
        'odds2.team_name',
        'odds2.event_datetime_input'
    ]);

// Second query (upcoming_events)
$query2 = DB::table('upcoming_events as ue1')
    ->leftJoin('upcoming_events as ue2', 'ue1.event_id', '=', 'ue2.event_id')
    ->where('ue1.team_id', $id)
    ->where('ue2.team_id', '!=', $id)
    ->whereNotExists(function ($sub) {
        $sub->select(DB::raw(1))
            ->from('odds as o1')
            ->leftJoin('odds as o2', 'o1.event_id', '=', 'o2.event_id')
            ->whereColumn('o2.id', 'ue2.id')              // same id
            ->whereColumn('o2.event_datetime_input', 'ue2.game_date'); // same date
    })
    ->select([
        'ue2.id',
        'ue2.event_id',
        'ue2.team_name',
        'ue2.game_date'
    ]);

// Union ALL both queries
$games[$team] = DB::query()
    ->fromSub(
        $query1->unionAll($query2),
        'combined'
    )
    ->orderBy('event_datetime_input', 'asc')
    ->get();
 
    }

    // dd($games);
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
