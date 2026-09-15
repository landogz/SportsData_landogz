<?php

namespace App\Http\Controllers;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Illuminate\Support\Facades\Schema;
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
    $game = DB::table('upcoming_events')
        ->where('event_id', $id)
        ->orderBy('id')
        ->get();

    if ($game->isEmpty()) {
        return redirect()->back()->with('error', 'No records found for this event.');
    }

   
  

    if (!$game) {
        return redirect()->route('cbfgames.index')->with('error', 'Game not found.');
    }

    // load teams list for dropdown if needed
   $teams = DB::table('teams')
    ->select('team_id', 'team_name')
    ->where('league_id', 2)
    ->orderBy('team_name')
    ->get();

    return view('auth.admin.edit-manual-game', compact('game', 'teams'));
}
public function update(Request $request, $event_id)
{
    try {
        // ✅ Fetch all team names once
        $teamNames = DB::table('teams')
            ->where('league_id', 2)
            ->pluck('team_name', 'team_id');
         $checkInfo = DB::table('teams')
            ->where('league_id', 2)
            ->pluck('team_information', 'team_id');
        $updatedCount = 0;
      $events = collect($request->event)->groupBy('event_id');

        foreach ($events as $eventId => $teams) {
            if ($teams->count() !== 2) {
                // Skip if there aren’t exactly two teams
                continue;
            }

            // Get both teams in the event
            $teamA = $teams[0];
            $teamB = $teams[1];

            // Get their conference info
            $teamAInfo = $checkInfo[$teamA['team_id']] ?? null;
            $teamBInfo = $checkInfo[$teamB['team_id']] ?? null;

            // ✅ Check if both belong to the same conference
            $sameConference = ($teamAInfo && $teamAInfo === $teamBInfo);

        $gameDate = Carbon::parse($request->game_date);
        $season = (string) ($gameDate->month >= 8 ? $gameDate->year : $gameDate->year - 1);

        foreach ($request->event as $data) {
            // 🧩 Get team name safely
            $mainTeamName = $teamNames[$data['team_id']] ?? null;

            if ($mainTeamName) {
                if (isset($data['side']) && $data['side'] === 'HOME') {
                    $teamName = '@' . $mainTeamName;
                      if ($sameConference) {
                        $teamName .= ' •';
                    }
                } else {
                   $teamName = strtoupper($mainTeamName);
                    if ($sameConference) {
                        $teamName .= ' •';
                    }
                }
            } else {
                $teamName = null;
            }

            // ✅ Update record
            $updated = DB::table('upcoming_events')
                ->where('id', $data['id'])
                ->update([
                    'team_id'   => $data['team_id'] ?? null,
                    'team_name' => $teamName,
                    'su'        => $data['su'] ?? null,
                    'pf_pa'     => $data['pf_pa'] ?? null,
                    'line'      => $data['line'] ?? null,
                    'role'      => $data['role'] ?? null,
                    'ou'        => $data['ou'] ?? null,
                    'side'      => $data['side'] ?? null,
                    'game_date' => $request->game_date,
                    'season'    => $season,
                    'rvng'      => $data['rvng'] ?? null,
                    'ats_series' => $data['ats_series'] ?? null,
                    'game_no_mrt' => $data['mrt'] ?? null,
                ]);

            $updatedCount += $updated;
        }
    }

        // ✅ Response handling
        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Game updated successfully!',
                'updated_count' => $updatedCount
            ]);
        }

        return redirect()->back()->with('success', 'Game pair updated successfully!');
    } catch (\Exception $e) {
        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating game: ' . $e->getMessage()
            ], 500);
        }

        return redirect()->back()->with('error', 'Error updating game: ' . $e->getMessage());
    }
}

// public function update(Request $request, $id)
// {
//     $request->validate([
//         'team_id'   => 'required',
//         'game_date' => 'required|date',
//     ]);
// $mainTeam = DB::table('teams')->where('team_id', $request->team_id)->first();
//     DB::table('upcoming_events')->where('id', $id)->update([
//         'team_id'   => $request->team_id,
//         'team_name' => $mainTeam->team_name,
//         'game_date' => $request->game_date,
//     ]);

//     return redirect()->route('games.index')->with('success', 'Game updated successfully!');
// }
public function index(Request $request)
{
$games = DB::table('upcoming_events')
    ->where('league', 2)
    ->orderBy('game_date', 'desc')
    ->get()
    ->groupBy('event_id')
    ->map(function ($group) {
        $teamNames = $group->pluck('team_name')->filter()->values()->toArray();

        // Each stored team_name already carries its own '@ ' prefix when
        // that row is the HOME team (side isn't a usable column here), so
        // joining raw values with " vs " produced "SMU vs @ Florida State".
        // Identify the home side by that prefix and render standard
        // "Away @ Home" notation instead.
        if (count($teamNames) === 2) {
            $home = null;
            $away = null;
            foreach ($teamNames as $name) {
                if (str_starts_with(trim($name), '@')) {
                    $home = trim(ltrim(trim($name), '@ '));
                } else {
                    $away = trim($name);
                }
            }
            $eventName = ($home && $away)
                ? "{$away} @ {$home}"
                : implode(' vs ', $teamNames);
        } else {
            $eventName = $teamNames[0] ?? '';
        }

        return [
            'event_id'   => $group->first()->event_id,
            'event_name' => $eventName,
            'game_date'  => $group->first()->game_date,
        ];
    })
    ->values(); // reset array keys

// ✅ Manual pagination setup
$perPage = 20;
$currentPage = LengthAwarePaginator::resolveCurrentPage();
$currentItems = $games->slice(($currentPage - 1) * $perPage, $perPage)->all();

$paginatedGames = new LengthAwarePaginator(
    $currentItems,
    $games->count(),
    $perPage,
    $currentPage,
    [
        'path'  => $request->url(),
        'query' => $request->query(),
    ]
);

return view('auth.admin.list-manual-games', ['games' => $paginatedGames]);
}
public function index2()
{
    $games = DB::table('odds as o')
        ->leftJoin('teams as t', 'o.team_id', '=', 't.Team_id')
        ->where('o.league_id', 2)
        ->select([
            'o.event_id',
            DB::raw('MIN(o.event_datetime_input) AS event_datetime_input'),

            // 🏈 Combine teams into event name
            DB::raw("
                GROUP_CONCAT(
                    DISTINCT 
                    CASE 
                        WHEN o.side = 'HOME' THEN CONCAT('@ ', t.team_name)
                        ELSE t.team_name
                    END
                    ORDER BY o.side ASC SEPARATOR ' vs '
                ) AS event_name
            "),

            // 🏠 Home RVNG
            DB::raw("
                MAX(CASE WHEN o.side = 'HOME' THEN o.rvng END) AS home_rvng
            "),

            // 🏃‍♂️ Away RVNG
            DB::raw("
                MAX(CASE WHEN o.side = 'AWAY' THEN o.rvng END) AS away_rvng
            ")
        ])
        ->groupBy('o.event_id')
        ->orderBy('event_datetime_input', 'desc')
        ->paginate(10);

    return view('auth.admin.list-manual-games_rvng', compact('games'));
}

public function updateRvng(Request $request)
{
    $request->validate([
        'event_id' => 'required|integer',
        'side' => 'required|in:HOME,AWAY',
        'rvng' => 'nullable|string|max:255',
    ]);

    // Update only the matching event + side
    \DB::table('odds')
        ->where('event_id', $request->event_id)
        ->where('side', $request->side)
        ->update([
            'rvng' => $request->rvng,
            'updated_at' => now(),
        ]);

    return response()->json([
        'success' => true,
        'message' => "RVNG updated successfully for {$request->side} team.",
    ]);
}

public function datatable(Request $request)
{
    // 🔹 Base query (NO pagination, NO search)
    $baseQuery = DB::table('upcoming_events')
        ->where('league', 2);

    if ($season = $request->input('season')) {
        $baseQuery->where('season', $season);
    }

    // 🔹 Total records (before search)
    $recordsTotal = $baseQuery->count();

    // 🔹 Clone query for filtering
    $filteredQuery = clone $baseQuery;

    // 🔹 Apply search
    if ($search = $request->input('search.value')) {
        $filteredQuery->where(function ($q) use ($search) {
            $q->where('event_id', 'like', "%{$search}%")
              ->orWhere('team_name', 'like', "%{$search}%")
              ->orWhere('game_date', 'like', "%{$search}%");
        });
    }

    // 🔹 Total records (after search)
    $recordsFiltered = $filteredQuery->count();

    // 🔹 Pagination
    $start  = (int) $request->input('start', 0);
    $length = (int) $request->input('length', 10);

    // 🔹 Fetch data
    $data = $filteredQuery
        ->orderBy('game_date', 'desc')
        ->skip($start)
        ->take($length)
        ->get()
        ->groupBy('event_id')
        ->map(function ($group) {

            $teams = $group->pluck('team_name')
                ->filter()
                ->values();

            // Each stored team_name already carries its own '@ ' prefix when
            // that row is the HOME team, so joining raw values with " vs "
            // produced "SMU vs @ Florida State". Render standard
            // "Away @ Home" notation instead.
            $eventName = 'Unknown Teams';
            if ($teams->count() >= 2) {
                $home = null;
                $away = null;
                foreach ($teams as $name) {
                    if (str_starts_with(trim($name), '@')) {
                        $home = trim(ltrim(trim($name), '@ '));
                    } else {
                        $away = trim($name);
                    }
                }
                $eventName = ($home && $away)
                    ? "{$away} @ {$home}"
                    : $teams->implode(' vs ');
            } elseif ($teams->count() === 1) {
                $eventName = $teams->first();
            }

            return [
                'id'         => $group->first()->id,
                'event_id'   => $group->first()->event_id,
                'event_name' => $eventName,
                'game_date'  => $group->first()->game_date,
                'teams'      => $eventName,
                'status'     => 'active',
                'actions'    => '',
            ];
        })
        ->values()
        ->all(); // ✅ VERY IMPORTANT

    // 🔹 Proper DataTables JSON
    return response()->json([
        'draw'            => intval($request->input('draw', 1)),
        'recordsTotal'    => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data'            => $data,
    ]);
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
        'OLE-MISS'     => 114,
        'INDIANA'     => 60,
        'TEXAS-TECH'     => 53,
        'UNLV'     => 123,
        'MEMPHIS'     => 77,
        'GEORGIA-TECH'     => 37,
        'BOSTON-COLLEGE' => 70,
        'CALIFORNIA'     => 100,
        'DUKE'           => 41,
        'FLORIDA-STATE'  => 33,
        'LOUISVILLE'     => 74,
        'NC-STATE'       => 34,
        'NORTH-CAROLINA' => 36,
        'PITTSBURGH'     => 66,
        'STANFORD'       => 106,
        'SYRACUSE'       => 69,
        'VIRGINIA'       => 39,
        'VIRGINIA-TECH'  => 67,
        'WAKE-FOREST'    => 40,
        'ARMY' => 82,
        'CHARLOTTE' => 6486,
        'EAST-CAROLINA' => 76,
        'FLORIDA-ATLANTIC' => 178,
        'NAVY' => 140,
        'NORTH-TEXAS' => 147,
        'RICE' => 134,
        'SOUTH-FLORIDA' => 138,
        'TEMPLE' => 72,
        'TULANE' => 79,
        'TULSA' => 136,
        'UAB' => 78,
        'UTSA' => 6183,
        'ARIZONA' => 102,
        'BAYLOR' => 52,
        'CINCINNATI' => 75,
        'COLORADO' => 46,
        'HOUSTON' => 81,
        'IOWA-STATE' => 42,
        'KANSAS' => 47,
        'OKLAHOMA-ST' => 51,
        'TCU' => 80,
        'UCF' => 88,
        'UTAH' => 122,
        'WEST-VIRGINIA' => 68,
        'MARYLAND' => 38,
        'MICHIGAN-STATE' => 61,
        'MINNESOTA' => 55,
        'NEBRASKA' => 44,
        'NORTHWESTERN' => 62,
        'PURDUE' => 63,
        'RUTGERS' => 71,
        'UCLA' => 103,
        'WASHINGTON' => 105,
        'WISCONSIN' => 54,
        'DELAWARE' => 150,
        'FIU' => 179,
        'JACKSONVILLE-STATE' => 252,
        'KENNESAW-STATE' => 16418,
        'LIBERTY' => 280,
        'MIDDLE-TENNESSEE' => 148,
        'MISSOURI-STATE' => 3165,
        'NEW-MEXICO-STATE' => 144,
        'SAM-HOUSTON' => 256,
        'WESTERN-KENTUCKY' => 175,
        'UCONN' => 139,
        'AKRON' => 89,
        'BALL-ST' => 93,
        'BOWLING-GREEN' => 92,
        'BUFFALO' => 85,
        'CENTRAL-MICHIGAN' => 90,
        'EASTERN-MICHIGAN' => 96,
        'KENT-ST' => 87,
        'MIAMI-OH' => 84,
        'OHIO' => 86,
        'SACRAMENTO-STATE' => 15905,
        'TOLEDO' => 91,
        'UMASS' => 154,
        'WESTERN-MICHIGAN' => 94,
        'APPALACHIAN-ST' => 243,
        'ARKANSAS-ST' => 143,
        'COASTAL-CAROLINA' => 4571,
        'GEORGIA-SOUTHERN' => 246,
        'GEORGIA-ST' => 5247,
        'JAMES-MADISON' => 152,
        'LOUISIANA' => 145,
        'ULM' => 149,
        'LOUISIANA-TECH' => 129,
        'MARSHALL' => 83,
        'OLD-DOMINION' => 6037,
        'SOUTH-ALABAMA' => 5819,
        'SOUTHERN-MISS' => 73,
        'TROY' => 142,
        'BOISE-ST' => 130,
        'COLORADO-ST' => 120,
        'FRESNO-ST' => 132,
        'OREGON-ST' => 98,
        'SAN-DIEGO-ST' => 124,
        'TEXAS-ST' => 258,
        'UTAH-ST' => 141,
        'WASHINGTON-ST' => 101,
        'AIR-FORCE' => 119,
        'HAWAII' => 127,
        'NEVADA' => 128,
        'NEW-MEXICO' => 126,
        'WYOMING' => 125,
        'UTEP' => 135,
        'NORTHERN-ILLINOIS' => 95,
    ];



    return view('auth.admin.add-manual-games', compact('teams', 'teamIds'));

}
    public function store(Request $request)
    {
        try {
            $request->validate([
                'team1_id' => 'required|integer',
                'team2_id' => 'required|integer|different:team1_id', // prevent same team
                'game_date' => 'required|date',
            ]);
            $sameConference = '';
            $eventId = rand(100000000, 999999999); // 9-digit random ID

            // Same season-tagging convention as StoreUpcomingEvents: Aug-Dec
            // belongs to the season starting that year, Jan-Jul to the one
            // starting the previous year.
            $gameDate = Carbon::parse($request->game_date);
            $season = (string) ($gameDate->month >= 8 ? $gameDate->year : $gameDate->year - 1);

            $mainTeam = DB::table('teams')->where('team_id', $request->team1_id)->first();
            $vsTeam   = DB::table('teams')->where('team_id', $request->team2_id)->first();
            if($vsTeam->team_information ===  $mainTeam->team_information)
            {
                 $sameConference = 1;
            }
            else
            {
                $sameConference = 0;
            }
                 if ($request->team1_side === 'HOME') {
                     if( $sameConference == 1)
                     {
                        $team1_name = '@ ' . $mainTeam->team_name . '•';
                     }
                     else
                    {
                        $team1_name = '@ ' . $mainTeam->team_name;
                    }
                    
                }  
                 else {
                    if( $sameConference == 1){
                     $team1_name = strtoupper($mainTeam->team_name) . '•';
                    }
                    else
                    {
                     $team1_name = strtoupper($mainTeam->team_name);
                    }
                }
                if ($request->team2_side === 'HOME') {
                    if( $sameConference == 1)
                    {
                        $team2_name = '@ ' . $vsTeam->team_name .  '•';
                    }
                    else
                    {
                         $team2_name = '@ ' . $vsTeam->team_name;
                    }
                    
                } else {
                    if( $sameConference == 1){
                    $team2_name = strtoupper($vsTeam->team_name) . '•';
                    }
                    else
                    {
                    $team2_name = strtoupper($vsTeam->team_name);
                    }
                    
                }
            $records = [
                [
                    'event_id'   => $eventId,
                    'team_id'    => $request->team1_id,
                    'team_name'  => $team1_name,
                    'game_date'  => $request->game_date,
                    'su'         =>$request->team1_su,
                    'pf_pa'      =>$request->team1_pfpa,
                    'line'       =>$request->team1_line,
                    'role'       =>$request->team1_role,
                    'ou'         =>$request->team1_ou,
                    'rvng'       =>$request->team1_rvng,
                    'side'       =>$request->team1_side,
                    'ats_series' =>$request->team1_ats_series,
                    'game_no_mrt' =>$request->team1_mrt,
                    'league'     =>2,
                    'season'     =>$season,
                    'is_manual'  =>1,
                ],
                [
                    'event_id'   => $eventId,
                    'team_id'    => $request->team2_id,
                    'team_name'  => $team2_name,
                    'game_date'  => $request->game_date,
                    'su'         =>$request->team2_su,
                    'pf_pa'      =>$request->team2_pfpa,
                    'line'       =>$request->team2_line,
                    'role'       =>$request->team2_role,
                    'ou'         =>$request->team2_ou,
                    'rvng'       =>$request->team2_rvng,
                    'side'       =>$request->team2_side,
                    'ats_series' =>$request->team2_ats_series,
                    'game_no_mrt' =>$request->team2_mrt,
                    'league'     =>2,
                    'season'     =>$season,
                    'is_manual'  =>1,

                ],
            ];

            DB::table('upcoming_events')->insert($records);

            if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Game successfully created!',
                    'event_id' => $eventId,
                    'game_name' => $mainTeam->team_name . ' vs ' . $vsTeam->team_name
                ]);
            }

            return redirect()->back()->with('success', 'Game successfully added!');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error creating game: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Error creating game: ' . $e->getMessage());
        }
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
        'OLE-MISS'     => 114,
        'INDIANA'     => 60,
        'TEXAS-TECH'     => 53,
        'UNLV'     => 123,
        'MEMPHIS'     => 77,
        'GEORGIA-TECH'     => 37,
        'BOSTON-COLLEGE' => 70,
        'CALIFORNIA'     => 100,
        'DUKE'           => 41,
        'FLORIDA-STATE'  => 33,
        'LOUISVILLE'     => 74,
        'NC-STATE'       => 34,
        'NORTH-CAROLINA' => 36,
        'PITTSBURGH'     => 66,
        'STANFORD'       => 106,
        'SYRACUSE'       => 69,
        'VIRGINIA'       => 39,
        'VIRGINIA-TECH'  => 67,
        'WAKE-FOREST'    => 40,
        'ARMY' => 82,
        'CHARLOTTE' => 6486,
        'EAST-CAROLINA' => 76,
        'FLORIDA-ATLANTIC' => 178,
        'NAVY' => 140,
        'NORTH-TEXAS' => 147,
        'RICE' => 134,
        'SOUTH-FLORIDA' => 138,
        'TEMPLE' => 72,
        'TULANE' => 79,
        'TULSA' => 136,
        'UAB' => 78,
        'UTSA' => 6183,
        'ARIZONA' => 102,
        'BAYLOR' => 52,
        'CINCINNATI' => 75,
        'COLORADO' => 46,
        'HOUSTON' => 81,
        'IOWA-STATE' => 42,
        'KANSAS' => 47,
        'OKLAHOMA-ST' => 51,
        'TCU' => 80,
        'UCF' => 88,
        'UTAH' => 122,
        'WEST-VIRGINIA' => 68,
        'MARYLAND' => 38,
        'MICHIGAN-STATE' => 61,
        'MINNESOTA' => 55,
        'NEBRASKA' => 44,
        'NORTHWESTERN' => 62,
        'PURDUE' => 63,
        'RUTGERS' => 71,
        'UCLA' => 103,
        'WASHINGTON' => 105,
        'WISCONSIN' => 54,
        'DELAWARE' => 150,
        'FIU' => 179,
        'JACKSONVILLE-STATE' => 252,
        'KENNESAW-STATE' => 16418,
        'LIBERTY' => 280,
        'MIDDLE-TENNESSEE' => 148,
        'MISSOURI-STATE' => 3165,
        'NEW-MEXICO-STATE' => 144,
        'SAM-HOUSTON' => 256,
        'WESTERN-KENTUCKY' => 175,
        'UCONN' => 139,
        'AKRON' => 89,
        'BALL-ST' => 93,
        'BOWLING-GREEN' => 92,
        'BUFFALO' => 85,
        'CENTRAL-MICHIGAN' => 90,
        'EASTERN-MICHIGAN' => 96,
        'KENT-ST' => 87,
        'MIAMI-OH' => 84,
        'OHIO' => 86,
        'SACRAMENTO-STATE' => 15905,
        'TOLEDO' => 91,
        'UMASS' => 154,
        'WESTERN-MICHIGAN' => 94,
        'APPALACHIAN-ST' => 243,
        'ARKANSAS-ST' => 143,
        'COASTAL-CAROLINA' => 4571,
        'GEORGIA-SOUTHERN' => 246,
        'GEORGIA-ST' => 5247,
        'JAMES-MADISON' => 152,
        'LOUISIANA' => 145,
        'ULM' => 149,
        'LOUISIANA-TECH' => 129,
        'MARSHALL' => 83,
        'OLD-DOMINION' => 6037,
        'SOUTH-ALABAMA' => 5819,
        'SOUTHERN-MISS' => 73,
        'TROY' => 142,
        'BOISE-ST' => 130,
        'COLORADO-ST' => 120,
        'FRESNO-ST' => 132,
        'OREGON-ST' => 98,
        'SAN-DIEGO-ST' => 124,
        'TEXAS-ST' => 258,
        'UTAH-ST' => 141,
        'WASHINGTON-ST' => 101,
        'AIR-FORCE' => 119,
        'HAWAII' => 127,
        'NEVADA' => 128,
        'NEW-MEXICO' => 126,
        'WYOMING' => 125,
        'UTEP' => 135,
        'NORTHERN-ILLINOIS' => 95,
    ];

$weatherData = [];
$games = []; 
$teamStats = []; 

foreach ($teamIds as $teamName => $teamId) {

    // ✅ Weather API
    $response = Http::get("https://sportsdata.com/api/weather/{$teamId}");
    // $response = Http::get("http://test.sportsdataodds.com/api/weather/{$teamId}");
    $weatherData[$teamName] = $response->json();

// ✅ First query (odds)
$query1 = DB::table('odds as odds1')
    ->leftJoin('odds as odds2', 'odds1.event_id', '=', 'odds2.event_id')
    ->leftJoin('teams as teams1', 'odds2.team_id', '=', 'teams1.Team_id')
    ->where('odds1.team_id', $teamId)
    ->where('odds2.team_id', '!=', $teamId)
    ->where('odds2.event_datetime_input', '>=', Carbon::now())
    ->select([
        'odds2.id',
        'odds2.event_id',
        'odds2.team_id',
              DB::raw("
            CASE 
                WHEN odds2.side = 'HOME' THEN CONCAT('@ ', teams1.team_name)
                ELSE teams1.team_name
            END AS team_name
                    "),
        'odds2.event_datetime_input',
                  DB::raw("'' AS ats_series"),
        DB::raw("'' AS game_no_mrt")
    ]);

// ✅ Second query (upcoming_events)
$query2 = DB::table('upcoming_events as ue1')
    ->leftJoin('upcoming_events as ue2', 'ue1.event_id', '=', 'ue2.event_id')
    ->where('ue1.team_id', $teamId)
    ->where('ue2.team_id', '!=', $teamId)
    ->where('ue2.game_date', '>=', Carbon::now())
    ->whereNotExists(function ($sub) use ($teamId) {
        $sub->select(DB::raw(1))
            ->from('odds as o1')
            ->leftJoin('odds as o2', 'o1.event_id', '=', 'o2.event_id')
            ->whereRaw('
                DATE(o1.event_datetime_input) = DATE(ue2.game_date)
                AND (
                    (o1.team_id = ue1.team_id AND o2.team_id = ue2.team_id)
                    OR
                    (o1.team_id = ue2.team_id AND o2.team_id = ue1.team_id)
                )
            ');
    })
    ->select([
        'ue2.id',
        DB::raw('NULL as event_id'),
        'ue2.team_id',
        'ue2.team_name',
        DB::raw('ue2.game_date as event_datetime_input'),
        'ue2.ats_series',
        'ue2.game_no_mrt'
    ]);

// ✅ Combine both (upcoming games)
$games[$teamName] = DB::query()
    ->fromSub($query1->unionAll($query2), 'combined')
    ->orderBy('event_datetime_input', 'asc')
    ->get();


$subQuery = DB::table('odds as main_odds')
    ->leftJoin('odds as related_odds', 'main_odds.event_id', '=', 'related_odds.event_id')
    ->where('main_odds.team_id', $teamId)
    ->select('related_odds.*');

// --- BASE QUERY: completed games (with scores) ---
// --- BASE QUERY: Completed games with scores ---
$baseQuery = DB::query()
    ->fromSub($subQuery, 'odds_data')
    ->join('scores as scores', 'odds_data.event_id', '=', 'scores.event_id')
    ->leftJoin('teams as teams', 'odds_data.team_id', '=', 'teams.team_id')
    ->where('odds_data.team_id', '!=', $teamId)
    ->select([
        DB::raw("
            CASE 
                WHEN odds_data.side = 'HOME' THEN CONCAT('@ ', teams.team_name)
                ELSE teams.team_name
            END AS team_name
        "),
        DB::raw("
CASE 
    WHEN (COALESCE(ABS(scores.home_score), 0) + COALESCE(ABS(scores.away_score), 0)) = 0 
         OR scores.period != 'FINAL' THEN ''
    WHEN odds_data.team_id != {$teamId} AND odds_data.side = 'AWAY' 
         AND ABS(scores.home_score) > ABS(scores.away_score) THEN 'W'
    WHEN odds_data.team_id != {$teamId} AND odds_data.side = 'AWAY' 
         AND ABS(scores.home_score) < ABS(scores.away_score) THEN 'L'
    WHEN odds_data.team_id != {$teamId} AND odds_data.side = 'HOME' 
         AND ABS(scores.home_score) > ABS(scores.away_score) THEN 'L'
    WHEN odds_data.team_id != {$teamId} AND odds_data.side = 'HOME' 
         AND ABS(scores.home_score) < ABS(scores.away_score) THEN 'W'
    WHEN ABS(scores.home_score) = ABS(scores.away_score) THEN 'T'
    ELSE '0'
END AS straight_up_result
        "),
        DB::raw("
            CASE 
                WHEN scores.home_score IS NULL OR scores.away_score IS NULL THEN ''
                WHEN odds_data.team_id = {$teamId} AND odds_data.side = 'HOME' THEN CONCAT(scores.home_score, '-', scores.away_score)
                WHEN odds_data.team_id = {$teamId} AND odds_data.side = 'AWAY' THEN CONCAT(scores.away_score, '-', scores.home_score)
                WHEN odds_data.team_id != {$teamId} AND odds_data.side = 'AWAY' THEN CONCAT(scores.home_score, '-', scores.away_score)
                WHEN odds_data.team_id != {$teamId} AND odds_data.side = 'HOME' THEN CONCAT(scores.away_score, '-', scores.home_score)
                ELSE 'N/A'
            END AS points_summary
        "),
        DB::raw("CONCAT(TRUNCATE((odds_data.game * -1), 0), \"'\") AS game_line"),
 DB::raw("
    CASE
        WHEN scores.away_score IS NULL OR scores.home_score IS NULL THEN ''
        WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) > (scores.away_score + scores.home_score)
            THEN CONCAT(
                TRUNCATE(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)), 0),
                \"' OVR\"
            )
        WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) < (scores.away_score + scores.home_score)
            THEN CONCAT(
                TRUNCATE(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)), 0),
                \"' UND\"
            )
        WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) = (scores.away_score + scores.home_score)
            THEN CONCAT(
                TRUNCATE(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)), 0),
                \"' Tie\"
            )
        ELSE ''
    END AS over_under_result
"),
DB::raw("'' AS RH"),
DB::raw("'' AS DF"),
DB::raw("
    CASE
        WHEN (
            CONCAT(
                CASE 
                    WHEN odds_data.side = 'AWAY' THEN 'H' 
                    ELSE 'R' 
                END,
                CASE 
                    WHEN odds_data.game > 0 THEN 'F' 
                    WHEN odds_data.game < 0 THEN 'D' 
                    ELSE '' 
                END,
                CASE 
                    WHEN odds_data.side = 'HOME' 
                        AND (scores.home_score - scores.away_score + odds_data.game) > 0 THEN 'L'
                    WHEN odds_data.side = 'AWAY' 
                        AND (scores.away_score - scores.home_score + odds_data.game) > 0 THEN 'L'
                    WHEN ABS(scores.home_score - scores.away_score + odds_data.game) < 0.5 THEN 'P'
                    ELSE 'W'
                END
            ) = 'RDW'
            AND (
                CASE 
                    WHEN (scores.home_score + scores.away_score) = 0 THEN ''
                    WHEN odds_data.side = 'HOME' AND scores.home_score > scores.away_score THEN 'L'
                    WHEN odds_data.side = 'AWAY' AND scores.home_score < scores.away_score THEN 'L'
                    ELSE 'W'
                END
            ) = 'W'
        )
        THEN 'ADW'
        ELSE CONCAT(
            CASE 
                WHEN odds_data.side = 'AWAY' THEN 'H' 
                ELSE 'R' 
            END,
            CASE 
                WHEN odds_data.game > 0 THEN 'F' 
                WHEN odds_data.game < 0 THEN 'D' 
                ELSE '' 
            END,
            CASE 
                WHEN odds_data.side = 'HOME' 
                    AND (scores.home_score - scores.away_score + odds_data.game) > 0 THEN 'L'
                WHEN odds_data.side = 'AWAY' 
                    AND (scores.away_score - scores.home_score + odds_data.game) > 0 THEN 'L'
                WHEN ABS(scores.home_score - scores.away_score + odds_data.game) < 0.5 THEN 'P'
                ELSE 'W'
            END
        )
    END AS WLP
"),

        'odds_data.team_id',
        DB::raw("'' as rvng"),
        'odds_data.created_at'
    ]);


// --- SECOND QUERY: Past/upcoming events from upcoming_events table ---
           // AND ue1.is_manual = 0 AND ue2.is_manual = 0
$query2 = DB::table('upcoming_events as ue1')
    ->leftJoin('upcoming_events as ue2', 'ue1.event_id', '=', 'ue2.event_id')
    ->where('ue1.team_id', $teamId)
    ->where('ue2.team_id', '!=', $teamId)
    ->where('ue2.game_date', '<=', Carbon::now())
    ->whereNotExists(function ($sub) use ($teamId) {
        $sub->select(DB::raw(1))
            ->from('odds as o1')
            ->leftJoin('odds as o2', 'o1.event_id', '=', 'o2.event_id')
            ->whereRaw('
                DATE(o1.event_datetime_input) = DATE(ue2.game_date)
     
                AND (
                    (o1.team_id = ue1.team_id AND o2.team_id = ue2.team_id)
                    OR
                    (o1.team_id = ue2.team_id AND o2.team_id = ue1.team_id)
                )
            ');
    })
    ->select([
        'ue2.team_name',
        DB::raw("ue2.su as straight_up_result"),
        DB::raw("ue2.pf_pa as points_summary"),
        DB::raw("ue2.line as game_line"),
        DB::raw("ue2.ou as over_under_result"),
        DB::raw("'' as RH"),
        DB::raw("'' as DF"),
        DB::raw("ue2.role as WLP"),
        'ue2.team_id',
        'ue2.rvng',
        'ue2.game_date as created_at'
    ]);


// --- UPCOMING UNION (NEW REPLACEMENT FOR OLD QUERY 3) ---
// --- FIXED UPCOMING UNION ---
$upcomingOdds = DB::table('odds as odds1')
    ->leftJoin('odds as odds2', 'odds1.event_id', '=', 'odds2.event_id')
    ->leftJoin('teams as teams1', 'odds2.team_id', '=', 'teams1.team_id')
    ->where('odds1.team_id', $teamId)
    ->where('odds2.team_id', '!=', $teamId)
    ->where('odds2.event_datetime_input', '>=', Carbon::now())
    ->select([
        DB::raw("
            CASE 
                WHEN odds2.side = 'HOME' THEN CONCAT('@ ', teams1.team_name)
                ELSE teams1.team_name
            END AS team_name
        "),
        DB::raw("'' AS straight_up_result"),
        DB::raw("'' AS points_summary"),
        DB::raw("CONCAT(TRUNCATE((odds2.game * -1), 0), \"'\") AS game_line"),
        DB::raw("'' AS over_under_result"),
        DB::raw("CASE WHEN odds2.side = 'AWAY' THEN 'H' ELSE 'R' END AS RH"),
        DB::raw("CASE WHEN odds2.game > 0 THEN 'F' WHEN odds2.game < 0 THEN 'D' ELSE NULL END AS DF"),
        DB::raw("'' AS WLP"),
        'odds2.team_id',
        DB::raw("'' AS rvng"),
        DB::raw('odds2.event_datetime_input AS created_at')
    ]);

$upcomingEvents = DB::table('upcoming_events as ue1')
    ->leftJoin('upcoming_events as ue2', 'ue1.event_id', '=', 'ue2.event_id')
    ->where('ue1.team_id', $teamId)
    ->where('ue2.team_id', '!=', $teamId)
    ->where('ue2.game_date', '>=', Carbon::now())
    ->whereNotExists(function ($sub) use ($teamId) {
        $sub->select(DB::raw(1))
            ->from('odds as o1')
            ->leftJoin('odds as o2', 'o1.event_id', '=', 'o2.event_id')
            ->whereRaw('
                DATE(o1.event_datetime_input) = DATE(ue2.game_date)
                AND (
                    (o1.team_id = ue1.team_id AND o2.team_id = ue2.team_id)
                    OR
                    (o1.team_id = ue2.team_id AND o2.team_id = ue1.team_id)
                )
            ');
    })
    ->select([
        DB::raw('ue2.team_name AS team_name'),
        DB::raw("'' AS straight_up_result"),
        DB::raw("'' AS points_summary"),
        DB::raw('ue2.line AS game_line'),
        DB::raw("'' AS over_under_result"),
        DB::raw("'' AS RH"),
        DB::raw("'' AS DF"),
        DB::raw('ue2.role AS WLP'),
        'ue2.team_id',
        'ue2.rvng',
        DB::raw('ue2.game_date AS created_at')
    ]);

$upcomingUnion = DB::query()
    ->fromSub(
        $upcomingOdds->unionAll($upcomingEvents),
        'combined_upcoming'
    )
    ->orderBy('created_at', 'asc')
    ->limit(1); // ✅ limit only applied after union



// --- FINAL UNION: Base + Query2 + Upcoming Union ---
$teamStats[$teamName] = $baseQuery
    ->union($query2)
    ->union($upcomingUnion)
    ->orderBy('created_at', 'ASC')
    ->get();


}


//  dd($teamStats);
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.cfb-dynamic-playoff', compact('fourcorewinCount','games','teamStats','weatherData','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
        // return view('pages.cfb-dynamic-playoff');
    }

    /**
     * Delete a game by event_id
     */
    public function destroy(Request $request, $event_id)
    {
        try {
            // Delete all records with the given event_id
            $deletedCount = DB::table('upcoming_events')
                ->where('event_id', $event_id)
                ->where('league', 2) // Only CFB games
                ->delete();

            if ($deletedCount > 0) {
                if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Game deleted successfully!',
                        'deleted_count' => $deletedCount
                    ]);
                }

                return redirect()->back()->with('success', 'Game deleted successfully!');
            } else {
                if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Game not found or already deleted.'
                    ], 404);
                }

                return redirect()->back()->with('error', 'Game not found or already deleted.');
            }
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting game: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Error deleting game: ' . $e->getMessage());
        }
    }

    /**
     * "ATS Results vs All Foes" admin page — lists every CFB team's
     * precomputed situational ATS splits (team_situational_records) with
     * inline edit support.
     */
    /**
     * The same roster used by cfbplayoffs2026 — this admin page is
     * scoped to exactly these teams, not every CFB team with a computed row.
     */
    private const ATS_CATEGORIES = [
        'home', 'away', 'hfav', 'hdog', 'afav', 'adog', 'nfav', 'ndog',
        'offwin', 'offloss', 'foeoffwin', 'foeoffloss', 'hrvng', 'arvng',
        'hmoffaway', 'awoffhome', 'bbhome', 'bbaway',
    ];

    /** "ATS Results vs {Conference} Foes" box categories (conf_* columns). */
    private const ATS_CONF_CATEGORIES = [
        'home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng',
        'hmoffaway', 'awoffhome', 'bbhome', 'bbaway',
    ];

    /** "vs CFB Playoff Teams 2014" box categories (playoff_* columns). */
    private const ATS_PLAYOFF_CATEGORIES = [
        'home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng',
        'offwin', 'offloss', 'vsconf', 'nonconf',
    ];

    /**
     * Teams that need a row on the admin screens but have no 2026 card.
     *
     * The roster is read from the card views so the two cannot disagree, which
     * is right for every team that has a card - but it leaves a team with no
     * card uneditable, and these five are that case. They are listed here
     * rather than in CfbCardRoster because that class also feeds
     * ImportCfbCardTendencies, which opens the card file by name and would
     * fail on a team that has none.
     *
     * Delete an entry once its card exists; the roster will pick the team up
     * on its own and the label below would only shadow the card's name.
     *
     * @var array<string,int>
     */
    private const CARDLESS_TEAMS = [
        'ARKANSAS'       => 115,
        'KENTUCKY'       => 109,
        'MISSISSIPPI-ST' => 118,
        'SAN-JOSE-STATE' => 131,
        'VANDERBILT'     => 112,
    ];

    /**
     * Card name => team_id for every CFB 2026 card, plus the cardless teams.
     *
     * Derived from the card views rather than hand-listed, so a team on any
     * cfbplayoffs2026?conference={var} view always has a row on these screens.
     *
     * @return array<string,int>
     */
    private function atsTeamIds(): array
    {
        $roster = \App\Services\CfbCardRoster::teamIds();

        foreach (self::CARDLESS_TEAMS as $label => $teamId) {
            if (! in_array($teamId, $roster, true)) {
                $roster[$label] = $teamId;
            }
        }

        ksort($roster);

        return $roster;
    }

    /**
     * The teams the /cfb4 board can edit tendencies for, keyed by team name.
     *
     * cfb4 is driven by the Top 24 groupings, so it is nearly a subset of the
     * card roster — but not entirely (Kentucky sits on the board without a
     * 2026 card). The tendencies screen has to cover both or a team editable
     * at /cfb4/{id}/edit-tendencies would have nowhere to enter its lines.
     *
     * @return array<string,int>
     */
    private function cfb4TeamIds(): array
    {
        $ids = [];
        foreach (app(\App\Services\CfbPlayoffs2026\CfbTop24Service::class)->cfb4Groupings() as $group) {
            foreach ($group as $teamId) {
                $ids[] = (int) $teamId;
            }
        }

        $ids = array_values(array_unique(array_filter($ids, fn ($id) => $id > 0)));

        $names = DB::table('teams')->whereIn('team_id', $ids)->pluck('team_name', 'team_id');

        $roster = [];
        foreach ($ids as $id) {
            $roster[$names[$id] ?? (string) $id] = $id;
        }

        return $roster;
    }

    /**
     * Shared row-builder for all three ATS admin pages — same team
     * roster, same team_situational_records row (each page just renders a
     * different subset of its columns).
     *
     * @param  array<string,int>  $extraTeams  Extra card-name => team_id pairs
     *                                         to fold into the roster.
     */
    private function atsResultsRows(array $extraTeams = [])
    {
        $roster = $this->atsTeamIds();

        // Keep the card entry when both name the same team, so the label stays
        // the card name the rest of the admin uses.
        foreach ($extraTeams as $label => $teamId) {
            if (! in_array($teamId, $roster, true)) {
                $roster[$label] = $teamId;
            }
        }

        $teamIds = array_values($roster);

        $bySituational = DB::table('team_situational_records')
            ->where('league', 2)
            ->whereIn('team_id', $teamIds)
            ->get()
            ->keyBy('team_id');

        $teamNames = DB::table('teams')
            ->whereIn('team_id', $teamIds)
            ->pluck('team_name', 'team_id');

        $teamLogos = DB::table('teams')
            ->whereIn('team_id', $teamIds)
            ->pluck('logo', 'team_id');

        // A team with no stored row still has to hand the views a complete
        // object: start from every column the table actually has (null), then
        // zero the W/L counters the screens render as numbers. Hand-listing
        // these meant a column the blade read but the list missed — e.g.
        // `conference` — blew up as soon as one roster team had no row.
        $blank = (object) array_merge(
            array_fill_keys(Schema::getColumnListing('team_situational_records'), null),
            array_fill_keys(array_map(fn ($c) => "{$c}_w", self::ATS_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "{$c}_l", self::ATS_CATEGORIES), 0),
            ['is_manual' => false],
            array_fill_keys(['q3_home_w', 'q3_home_l', 'q3_away_w', 'q3_away_l',
                'q3_favs_w', 'q3_favs_l', 'q3_dogs_w', 'q3_dogs_l'], 0)
        );

        return collect($roster)->map(function ($teamId, $label) use ($bySituational, $teamNames, $teamLogos, $blank) {
            $record = $bySituational->get($teamId);
            $row = $record ? clone $record : clone $blank;
            $row->team_id = $teamId;
            $row->team_name = $teamNames[$teamId] ?? $label;
            $row->logo = $teamLogos[$teamId] ?? null;

            return $row;
        })->sortBy('team_name')->values();
    }

    public function atsResultsIndex()
    {
        return view('auth.admin.cfb-ats-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'ats',
        ]);
    }

    /** The same all-foes splits won on the scoreline rather than the spread. */
    public function suResultsIndex()
    {
        return view('auth.admin.cfb-ats-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'su',
        ]);
    }

    /** Overs and unders against the posted total; a push counts in neither. */
    public function ouResultsIndex()
    {
        return view('auth.admin.cfb-ats-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'ou',
        ]);
    }

    public function atsConfResultsIndex()
    {
        return view('auth.admin.cfb-ats-conf-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'ats',
        ]);
    }

    /**
     * The same conference splits won on the scoreline rather than against the
     * spread. Filled by compute:situational-records, which already runs over
     * both leagues, so CFB needed no new columns.
     */
    public function suConfResultsIndex()
    {
        return view('auth.admin.cfb-ats-conf-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'su',
        ]);
    }

    /** Overs and unders against the posted total; a push counts in neither. */
    public function ouConfResultsIndex()
    {
        return view('auth.admin.cfb-ats-conf-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'ou',
        ]);
    }

    public function atsPlayoffResultsIndex()
    {
        return view('auth.admin.cfb-ats-playoff-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'ats',
        ]);
    }

    /** The same playoff splits won on the scoreline rather than the spread. */
    public function suPlayoffResultsIndex()
    {
        return view('auth.admin.cfb-ats-playoff-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'su',
        ]);
    }

    /** Overs and unders against the posted total; a push counts in neither. */
    public function ouPlayoffResultsIndex()
    {
        return view('auth.admin.cfb-ats-playoff-results', [
            'rows' => $this->atsResultsRows(),
            'mode' => 'ou',
        ]);
    }

    public function atsResultsUpdate(Request $request)
    {
        return $this->storeAtsResults($request, '', 'ATS');
    }

    public function suResultsUpdate(Request $request)
    {
        return $this->storeAtsResults($request, 'su_', 'SU');
    }

    public function ouResultsUpdate(Request $request)
    {
        return $this->storeAtsResults($request, 'ou_', 'OU');
    }

    /**
     * Write one team's all-foes row for whichever of the three the caller
     * means. Mirrors storeConfResults: the three differ only in the column
     * prefix, so they share this rather than keeping three copies.
     */

    /**
     * The last completed game already reflected in a team's stored counts.
     *
     * Saving an edit stamps this on the row, which tells
     * compute:situational-records to treat the figures as given and add only
     * the games played after it. Without the stamp the next run would rebuild
     * the team from the games and the edit would be gone.
     */
    private function baselineThrough(int $teamId, int $league): ?string
    {
        return DB::table('upcoming_events')
            ->where('team_id', $teamId)
            ->where('league', $league)
            ->where('su', '!=', '')
            ->max('game_date');
    }

    private function storeAtsResults(Request $request, string $prefix, string $label)
    {
        $rules = ['team_id' => 'required|integer'];
        foreach (self::ATS_CATEGORIES as $cat) {
            $rules["{$prefix}{$cat}_w"] = 'required|integer|min:0';
            $rules["{$prefix}{$cat}_l"] = 'required|integer|min:0';
        }
        $request->validate($rules);

        $values = ['updated_at' => now(),
            'baseline_through' => $this->baselineThrough((int) $request->team_id, 2)];
        foreach (self::ATS_CATEGORIES as $cat) {
            $values["{$prefix}{$cat}_w"] = $request->input("{$prefix}{$cat}_w");
            $values["{$prefix}{$cat}_l"] = $request->input("{$prefix}{$cat}_l");
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 2],
            $values
        );

        $message = "{$label} results updated successfully!";

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Revert a team's row back to automated computation (clears is_manual
     * so compute:situational-records picks it up again on its next run).
     */
    public function atsResultsResetToAuto(Request $request)
    {
        $request->validate(['team_id' => 'required|integer']);

        DB::table('team_situational_records')
            ->where('team_id', $request->team_id)
            ->where('league', 2)
            ->update(['is_manual' => false, 'baseline_through' => null, 'updated_at' => now()]);

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'Reverted to automated computation.']);
        }

        return redirect()->back()->with('success', 'Reverted to automated computation.');
    }

    /**
     * "ATS Results vs {Conference} Foes" box — updates the conf_* columns
     * plus the conference label shown in that box's header.
     */
    public function atsConfResultsUpdate(Request $request)
    {
        return $this->storeConfResults($request, 'conf_', 'ATS');
    }

    public function suConfResultsUpdate(Request $request)
    {
        return $this->storeConfResults($request, 'su_conf_', 'SU');
    }

    public function ouConfResultsUpdate(Request $request)
    {
        return $this->storeConfResults($request, 'ou_conf_', 'OU');
    }

    /**
     * Write one team's conference row for whichever of the three the caller
     * means. The three differ only in the column prefix, so they share this
     * rather than keeping three copies that can fall out of step.
     */
    private function storeConfResults(Request $request, string $prefix, string $label)
    {
        $rules = ['team_id' => 'required|integer', 'conference' => 'nullable|string|max:60'];
        foreach (self::ATS_CONF_CATEGORIES as $cat) {
            $rules["{$prefix}{$cat}_w"] = 'required|integer|min:0';
            $rules["{$prefix}{$cat}_l"] = 'required|integer|min:0';
        }
        $request->validate($rules);

        $values = ['conference' => $request->input('conference'), 'updated_at' => now(),
            'baseline_through' => $this->baselineThrough((int) $request->team_id, 2)];
        foreach (self::ATS_CONF_CATEGORIES as $cat) {
            $values["{$prefix}{$cat}_w"] = $request->input("{$prefix}{$cat}_w");
            $values["{$prefix}{$cat}_l"] = $request->input("{$prefix}{$cat}_l");
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 2],
            $values
        );

        $message = "Conference {$label} results updated successfully!";

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * "vs CFB Playoff Teams 2014" box — updates the playoff_* columns.
     */
    public function atsPlayoffResultsUpdate(Request $request)
    {
        return $this->storePlayoffResults($request, 'playoff_', 'ATS');
    }

    public function suPlayoffResultsUpdate(Request $request)
    {
        return $this->storePlayoffResults($request, 'su_playoff_', 'SU');
    }

    public function ouPlayoffResultsUpdate(Request $request)
    {
        return $this->storePlayoffResults($request, 'ou_playoff_', 'OU');
    }

    /**
     * Write one team's playoff-teams row for whichever of the three the caller
     * means. Same shape as storeConfResults and storeAtsResults.
     */
    private function storePlayoffResults(Request $request, string $prefix, string $label)
    {
        $rules = ['team_id' => 'required|integer'];
        foreach (self::ATS_PLAYOFF_CATEGORIES as $cat) {
            $rules["{$prefix}{$cat}_w"] = 'required|integer|min:0';
            $rules["{$prefix}{$cat}_l"] = 'required|integer|min:0';
        }
        $request->validate($rules);

        $values = ['updated_at' => now(),
            'baseline_through' => $this->baselineThrough((int) $request->team_id, 2)];
        foreach (self::ATS_PLAYOFF_CATEGORIES as $cat) {
            $values["{$prefix}{$cat}_w"] = $request->input("{$prefix}{$cat}_w");
            $values["{$prefix}{$cat}_l"] = $request->input("{$prefix}{$cat}_l");
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 2],
            $values
        );

        $message = "Playoff Teams {$label} results updated successfully!";

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function headerStatsIndex()
    {
        $rows = $this->atsResultsRows();

        return view('auth.admin.cfb-header-stats', compact('rows'));
    }

    public function headerStatsUpdate(Request $request)
    {
        $request->validate([
            'team_id' => 'required|integer',
            'rush_off' => 'nullable|integer|min:0',
            'oypr' => 'nullable|numeric|min:0',
            'pass_off' => 'nullable|integer|min:0',
            'rush_def' => 'nullable|integer|min:0',
            'dypr' => 'nullable|numeric|min:0',
            'pass_def' => 'nullable|integer|min:0',
            'wins' => 'nullable|integer|min:0',
            'losses' => 'nullable|integer|min:0',
            'ranking' => 'nullable|integer|min:0',
        ]);

        $values = [
            'rush_off' => $request->input('rush_off'),
            'oypr' => $request->input('oypr'),
            'pass_off' => $request->input('pass_off'),
            'rush_def' => $request->input('rush_def'),
            'dypr' => $request->input('dypr'),
            'pass_def' => $request->input('pass_def'),
            'wins' => $request->input('wins', 0),
            'losses' => $request->input('losses', 0),
            'ranking' => $request->input('ranking'),
            'updated_at' => now(),
        ];

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 2],
            $values
        );

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'Header stats updated successfully!']);
        }

        return redirect()->back()->with('success', 'Header stats updated successfully!');
    }

    public function q3HeaderIndex()
    {
        $rows = $this->atsResultsRows();

        // Quarter => "Games 7-9". Drives both the dropdown and the read-only
        // range, so the screen cannot disagree with what the cards compute.
        $quarterLabels = [];
        foreach (array_keys(\App\Services\SeasonQuarters::ranges(2)) as $q) {
            $quarterLabels[$q] = \App\Services\SeasonQuarters::label(2, $q);
        }

        return view('auth.admin.cfb-q3-header', compact('rows', 'quarterLabels'));
    }

    public function q3HeaderUpdate(Request $request)
    {
        $request->validate([
            'team_id' => 'required|integer',
            'q3_quarter' => 'nullable|integer|min:1|max:5',
            'q3_year' => 'nullable|string|max:10',
            'q3_home_w' => 'nullable|integer|min:0',
            'q3_home_l' => 'nullable|integer|min:0',
            'q3_away_w' => 'nullable|integer|min:0',
            'q3_away_l' => 'nullable|integer|min:0',
            'q3_favs_w' => 'nullable|integer|min:0',
            'q3_favs_l' => 'nullable|integer|min:0',
            'q3_dogs_w' => 'nullable|integer|min:0',
            'q3_dogs_l' => 'nullable|integer|min:0',
        ]);

        $values = [
            'q3_quarter' => $request->input('q3_quarter') ?: null,
            // Derived, not taken from the request — the field is read-only.
            'q3_game_range' => $request->input('q3_quarter')
                ? \App\Services\SeasonQuarters::label(2, (int) $request->input('q3_quarter'))
                : null,
            'q3_year' => $request->input('q3_year'),
            'q3_home_w' => $request->input('q3_home_w', 0),
            'q3_home_l' => $request->input('q3_home_l', 0),
            'q3_away_w' => $request->input('q3_away_w', 0),
            'q3_away_l' => $request->input('q3_away_l', 0),
            'q3_favs_w' => $request->input('q3_favs_w', 0),
            'q3_favs_l' => $request->input('q3_favs_l', 0),
            'q3_dogs_w' => $request->input('q3_dogs_w', 0),
            'q3_dogs_l' => $request->input('q3_dogs_l', 0),
            'updated_at' => now(),
        ];

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 2],
            $values
        );

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'Q3 header updated successfully!']);
        }

        return redirect()->back()->with('success', 'Q3 header updated successfully!');
    }

    public function tendenciesIndex()
    {
        // Every team on cfbplayoffs2026 plus every team the /cfb4 board can
        // edit tendencies for, so the two screens cover the same teams.
        $rows = $this->atsResultsRows($this->cfb4TeamIds());

        $conferenceRepo = app(\App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::class);
        $cardToTeamId = \App\Services\CfbCardRoster::teamIds();
        $teamIdToConference = [];
        foreach ($conferenceRepo->teamsByConference() as $conferenceId => $cardKeys) {
            foreach ($cardKeys as $cardKey) {
                $teamId = $cardToTeamId[$cardKey] ?? null;
                if ($teamId) {
                    $teamIdToConference[(int) $teamId] = $conferenceId;
                }
            }
        }

        $rows = $rows->map(function ($row) use ($teamIdToConference) {
            $row->conference_id = $teamIdToConference[(int) $row->team_id] ?? 'other';

            return $row;
        });

        $top24TeamIds = [];
        foreach (app(\App\Services\CfbPlayoffs2026\CfbTop24Service::class)->cfb4Groupings() as $ids) {
            foreach ($ids as $id) {
                $top24TeamIds[(int) $id] = true;
            }
        }

        $rows = $rows->map(function ($row) use ($top24TeamIds) {
            $row->is_top24 = isset($top24TeamIds[(int) $row->team_id]);

            return $row;
        });

        // All + Top 24 (playoff board) + FBS conferences.
        $conferences = collect($conferenceRepo->all())
            ->map(function (array $c) {
                if (! empty($c['is_playoff'])) {
                    $c['id'] = 'playoff';
                    $c['short'] = $c['short'] ?? 'TOP 24';
                }

                return $c;
            })
            ->values()
            ->all();

        $hasOther = $rows->contains(fn ($row) => ($row->conference_id ?? 'other') === 'other');
        if ($hasOther) {
            $conferences[] = [
                'id' => 'other',
                'code' => 'OTHER',
                'label' => 'Other',
                'short' => 'Other',
            ];
        }

        return view('auth.admin.cfb-tendencies', compact('rows', 'conferences'));
    }

    public function tendenciesUpdate(Request $request)
    {
        // Public cards use G1/G2: 3 slots (line pairs 1+2 / 3+4 / 5+6) + r1–r3.
        $fields = ['tend_quarter', 'tend_results_year'];
        $rules = [
            'team_id' => 'required|integer',
            'tend_quarter' => 'nullable|string|max:5',
            'tend_results_year' => 'nullable|string|max:10',
        ];

        foreach (['g1', 'g2'] as $g) {
            foreach (range(1, 6) as $n) {
                $fields[] = $line = "tend_{$g}_line{$n}";
                $rules[$line] = 'nullable|string|max:100';
            }
            foreach (range(1, 3) as $n) {
                $fields[] = $result = "tend_{$g}_r{$n}";
                // The form posts '' for an unset dropdown, which an in: rule
                // would reject — keep it a plain length check.
                $rules[$result] = 'nullable|string|max:10';
            }
        }

        $request->validate($rules);

        $values = ['updated_at' => now()];
        foreach ($fields as $f) {
            $values[$f] = $request->input($f);
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 2],
            $values
        );

        // ajax() alone only catches X-Requested-With; a plain fetch() posting JSON
        // sets neither that nor Accept, and would otherwise get an HTML redirect.
        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'Tendencies updated successfully!']);
        }

        return redirect()->back()->with('success', 'Tendencies updated successfully!');
    }
}
