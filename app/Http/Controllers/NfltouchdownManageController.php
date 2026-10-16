<?php

namespace App\Http\Controllers;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use App\Models\ApiDetails;
use App\Models\Odds;
use App\Models\OpenOdds;
use App\Models\Scores;
use App\Models\Teams;
use Illuminate\Http\Request;

class NfltouchdownManageController extends Controller
{
    /**
     * True while a game is in play: a scoreboard exists and it is not FINAL.
     *
     * The sync writes su, pf_pa and ou as a game unfolds, so those columns
     * being filled does not mean the game is over — a match at half time was
     * showing "L 20-6" with a result-bearing role. Results stay hidden until
     * scores.period reads FINAL. A missing scores row counts as finished,
     * since older games keep their result without a live scoreboard.
     */
    private const SQL_GAME_LIVE =
        '(scores.event_id IS NOT NULL AND UPPER(COALESCE(scores.period, "")) <> "FINAL")';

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
        return redirect()->route('nflgames.index')->with('error', 'Game not found.');
    }

    // load teams list for dropdown if needed
   $teams = DB::table('teams')
    ->select('team_id', 'team_name')
    ->where('league_id', 1)
    ->orderBy('team_name')
    ->get();

    return view('auth.admin.edit-manual-game-nfl', compact('game', 'teams'));
}
public function update(Request $request, $event_id)
{
    try {
         // ✅ Fetch all team names once
        $teamNames = DB::table('teams')
            ->where('league_id', 1)
            ->pluck('team_name', 'team_id');
         $checkInfo = DB::table('teams')
            ->where('league_id', 1)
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
                } else {
                   $teamName = strtoupper($mainTeamName) ;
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
    ->where('league', 1)
    ->orderBy('game_date', 'desc')
    ->get()
    ->groupBy('event_id')
    ->map(function ($group) {
        $teamNames = $group->pluck('team_name')->filter()->values()->toArray();

        // Each stored team_name already carries its own '@ ' prefix when
        // that row is the HOME team (side isn't a usable column here), so
        // joining raw values with " vs " produced "Team A vs @ Team B".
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

return view('auth.admin.list-manual-games-nfl', ['games' => $paginatedGames]);
}
public function index2()
{
    $games = DB::table('odds as o')
        ->leftJoin('teams as t', 'o.team_id', '=', 't.Team_id')
        ->where('o.league_id', 1)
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

    return view('auth.admin.list-manual-games-nfl_rvng', compact('games'));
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
        ->where('league', 1);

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
            // produced "Team A vs @ Team B". Render standard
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
    ->where('league_id', 1)
    ->select('team_id', 'team_name')
    ->get();
        $teamIds = [
         'dallas-cowboys'        => 3,
        'ny-giants'             => 4,
        'PHILADELPHIA-EAGLES'   => 2,
        'WASHINGTON-COMMANDERS' => 1,
        'CHICAGO-BEARS'         => 5,
        'DETROIT-LIONS'         => 7,
        'GREEN-BAY-PACKERS'     => 6,
        'MINNESOTA-VIKINGS'     => 8,
        'ATLANTA-FALCONS'       => 11,
        'CAROLINA-PANTHERS'     => 10,
        'NEW-ORLEANS-SAINTS'    => 9,
        'TAMPA-BAY-BUCANEERS'   => 12,
        'ARIZONA-CARDINALS'     => 16,
        'LA-RAMS'               => 14,
        'SAN-FRANCISCO-49ERS'   => 13,
        'SEATTLE-SEAHAWKS'      => 15,
        'BUFFALO-BILLS'         => 20,
        'MIAMI-DOLPHINS'        => 17,
        'NEW-ENGLAND-PATRIOTS'  => 18,
        'NEW-YORK-JETS'         => 19,
        'BALTIMORE-RAVENS'      => 22,
        'CINCINNATI-BENGALS'    => 24,
        'CLEVELAND-BROWNS'      => 21,
        'PITTSBURGH-STEELERS'   => 23,
        'HOUSTON-TEXANS'        => 26,
        'INDIANAPOLIS-COLTS'    => 25,
        'JACKSONVILLE-JAGUARS'  => 28,
        'TENNESSEE-TITANS'      => 27,
        'DENVER-BRONCOS'        => 32,
        'KANSAS-CITY-CHIEFS'    => 30,
        'LAS-VEGAS-RAIDERS'     => 21835,
        'LOS-ANGELES-CHARGERS'  => 14369,

    ];



    return view('auth.admin.add-manual-game-nfl', compact('teams', 'teamIds'));

}
    public function store(Request $request)
{
    try {
        $request->validate([
            'team1_id' => 'required|integer',
            'team2_id' => 'required|integer|different:team1_id', // prevent same team
            'game_date' => 'required|date',
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        if (request()->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
        throw $e;
    }

    try {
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
                    $team1_name = '@ ' . $mainTeam->team_name;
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
                    $team2_name = '@ ' . $vsTeam->team_name;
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
                'ats_series' =>$request->team1_ats_series,
                'game_no_mrt' =>$request->team1_mrt,
                'league'     =>1,
                'season'     =>$season,
                'is_manual'  =>1,
                'side'  => $request->team1_side,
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
                'ats_series' =>$request->team2_ats_series,
                'game_no_mrt' =>$request->team2_mrt,
                'league'     =>1,
                'season'     =>$season,
                'is_manual'  =>1,
                'side'  => $request->team2_side,

            ],
        ];

        DB::table('upcoming_events')->insert($records);

        // Return JSON response for AJAX requests
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Game successfully added!'
            ]);
        }

        return redirect()->back()->with('success', 'Game successfully added!');
    } catch (\Exception $e) {
        if (request()->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding game: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()->with('error', 'Error adding game: ' . $e->getMessage());
    }
}
    // public function index(){
    //     return view('pages.nfltouchdown');
    // }

    public function indexTwo(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear NFL')
        ->where('alltimes.category', '4core')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.nfltouchdown-2', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2024(){

        $fourcore = DB::table('alltimes')
        // ->where('alltimes.sport', '4core NFL')
        // ->where('alltimes.category', '4core')
        ->where('id', '343')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';

    return view('pages.nfltouchdown-2024', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }

    public function index2025(){

        $fourcore = DB::table('alltimes')
        // ->where('alltimes.sport', '4core NFL')
        // ->where('alltimes.category', '4core')
        ->where('id', '343')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 


    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';

    return view('pages.nfltouchdown-2025', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }

    public function index2025_reg_dynamic(){

        $fourcore = DB::table('alltimes')
        // ->where('alltimes.sport', '4core NFL')
        // ->where('alltimes.category', '4core')
        ->where('id', '343')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

                  $teamIds = [
        'dallas-cowboys'        => 3,
        'ny-giants'             => 4,
        'PHILADELPHIA-EAGLES'   => 2,
        'WASHINGTON-COMMANDERS' => 1,
        'CHICAGO-BEARS'         => 5,
        'DETROIT-LIONS'         => 7,
        'GREEN-BAY-PACKERS'     => 6,
        'MINNESOTA-VIKINGS'     => 8,
        'ATLANTA-FALCONS'       => 11,
        'CAROLINA-PANTHERS'     => 10,
        'NEW-ORLEANS-SAINTS'    => 9,
        'TAMPA-BAY-BUCANEERS'   => 12,
        'ARIZONA-CARDINALS'     => 16,
        'LA-RAMS'               => 14,
        'SAN-FRANCISCO-49ERS'   => 13,
        'SEATTLE-SEAHAWKS'      => 15,
        'BUFFALO-BILLS'         => 20,
        'MIAMI-DOLPHINS'        => 17,
        'NEW-ENGLAND-PATRIOTS'  => 18,
        'NEW-YORK-JETS'         => 19,
        'BALTIMORE-RAVENS'      => 22,
        'CINCINNATI-BENGALS'    => 24,
        'CLEVELAND-BROWNS'      => 21,
        'PITTSBURGH-STEELERS'   => 23,
        'HOUSTON-TEXANS'        => 26,
        'INDIANAPOLIS-COLTS'    => 25,
        'JACKSONVILLE-JAGUARS'  => 28,
        'TENNESSEE-TITANS'      => 27,
        'DENVER-BRONCOS'        => 32,
        'KANSAS-CITY-CHIEFS'    => 30,
        'LAS-VEGAS-RAIDERS'     => 31,
        'LOS-ANGELES-CHARGERS'  => 29,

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
                \"' UND\"
            )
        WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) < (scores.away_score + scores.home_score)
            THEN CONCAT(
                TRUNCATE(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)), 0),
                \"' OVR\"
            )
        WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) = (scores.away_score + scores.home_score)
            THEN CONCAT(
                TRUNCATE(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)), 0),
                \"' Tie\"
            )
        ELSE ''
    END AS over_under_result
"),
        DB::raw("CASE WHEN odds_data.side = 'AWAY' THEN 'H' ELSE 'R' END AS RH"),
        DB::raw("CASE WHEN odds_data.game > 0 THEN 'F' WHEN odds_data.game < 0 THEN 'D' ELSE NULL END AS DF"),
        DB::raw("
            CASE 
                WHEN odds_data.side = 'HOME' 
                    AND (scores.home_score - scores.away_score + odds_data.game) > 0 THEN 'L'
                WHEN odds_data.side = 'AWAY' 
                    AND (scores.away_score - scores.home_score + odds_data.game) > 0 THEN 'L'
                WHEN ABS(scores.home_score - scores.away_score + odds_data.game) < 0.5 THEN 'P'
                ELSE 'W'
            END AS WLP
        "),
        'odds_data.team_id',
        DB::raw("'' as rvng"),
        'odds_data.created_at'
    ]);


// --- SECOND QUERY: Past/upcoming events from upcoming_events table ---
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
                DATE(o1.event_datetime_input) = DATE(ue2.game_date) AND
                ue1.is_manual = 0 AND ue2.is_manual = 0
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
    ->limit(1);



// --- FINAL UNION: Base + Query2 + Upcoming Union ---
$teamStats[$teamName] = $baseQuery
    ->union($query2)
    ->union($upcomingUnion)
    ->orderBy('created_at', 'ASC')
    ->get();
}




    // Prepare data for the views
    // dd($records);
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';

    return view('pages.nfltouchdown-2025-dynamic', compact('fourcorewinCount','weatherData','games','teamStats','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }
    public function index2026()
    {
        // Pull every 2026 game from upcoming_events in one query.
        // ue1 = focal team row (has SU/LINE/OU/ROLE).
        // ue2 = opponent row (provides SITE/FOE display name).
        $teamIds = [
            'dallas-cowboys'        => 3,
            'ny-giants'             => 4,
            'PHILADELPHIA-EAGLES'   => 2,
            'WASHINGTON-COMMANDERS' => 1,
            'CHICAGO-BEARS'         => 5,
            'DETROIT-LIONS'         => 7,
            'GREEN-BAY-PACKERS'     => 6,
            'MINNESOTA-VIKINGS'     => 8,
            'ATLANTA-FALCONS'       => 11,
            'CAROLINA-PANTHERS'     => 10,
            'NEW-ORLEANS-SAINTS'    => 9,
            'TAMPA-BAY-BUCANEERS'   => 12,
            'ARIZONA-CARDINALS'     => 16,
            'LA-RAMS'               => 14,
            'SAN-FRANCISCO-49ERS'   => 13,
            'SEATTLE-SEAHAWKS'      => 15,
            'BUFFALO-BILLS'         => 20,
            'MIAMI-DOLPHINS'        => 17,
            'NEW-ENGLAND-PATRIOTS'  => 18,
            'NEW-YORK-JETS'         => 19,
            'BALTIMORE-RAVENS'      => 22,
            'CINCINNATI-BENGALS'    => 24,
            'CLEVELAND-BROWNS'      => 21,
            'PITTSBURGH-STEELERS'   => 23,
            'HOUSTON-TEXANS'        => 26,
            'INDIANAPOLIS-COLTS'    => 25,
            'JACKSONVILLE-JAGUARS'  => 28,
            'TENNESSEE-TITANS'      => 27,
            'DENVER-BRONCOS'        => 32,
            'KANSAS-CITY-CHIEFS'    => 30,
            'LAS-VEGAS-RAIDERS'     => 31,
            'LOS-ANGELES-CHARGERS'  => 29,
        ];

        $fourcore = DB::table('alltimes')->where('id', '343')->orderBy('id', 'desc')->limit(1)->first();

        $weatherData = [];
        $injuriesData = [];
        $marginsData = [];
        $games = [];
        $teamStats = [];
        $situational = [];

        foreach ($teamIds as $teamName => $teamId) {

            $weatherData[$teamName] = null;

            $injuries = DB::table('injuries')
                ->where('team_id', $teamId)
                ->where('Active', 'yes')
                ->where('sport', 'NFL')
                ->get();

            $injuriesData[$teamName] = [
                'injured_players' => $injuries->map(function($injury) {
                    return [
                        'name' => $injury->first_name . ' ' . $injury->last_name,
                        'position' => $injury->position,
                        'status' => $injury->status,
                        'id' => $injury->id
                    ];
                })->toArray(),
                'total_injured' => $injuries->count()
            ];

            $marginsRaw = DB::table('margins')
                ->where(function($q) use ($teamId) {
                    $q->where('team_id', $teamId)->orWhere('opposite_team_id', $teamId);
                })
                ->where('sport', 'NFL')
                ->where('Active', 1)
                ->orderBy('id', 'desc')
                ->get();

            $marginsData[$teamName] = $marginsRaw->map(function($margin) use ($teamId) {
                $image_display = match($margin->result) {
                    'Win'   => 'money.png',
                    'Loss'  => 'trash.png',
                    'Rain'  => 'rain.png',
                    'Rain1' => 'rain1.png',
                    'Push'  => 'push.png',
                    'Ghost' => 'ghost.png',
                    default => 'noimage.png',
                };
                $team = DB::table('teams')->where('team_id', $margin->logo)->first();
                return [
                    'id' => $margin->id, 'team_id' => $margin->team_id,
                    'opposite_team_id' => $margin->opposite_team_id,
                    'team_logo' => ($team && isset($team->logo)) ? $team->logo : '',
                    'result' => $margin->result, 'rating' => $margin->rating,
                    'title' => $margin->team_id == $teamId ? $margin->text1 : $margin->text3,
                    'synopsis' => $margin->team_id == $teamId ? $margin->text2 : $margin->text4,
                    'image_display' => $image_display, 'Active' => $margin->Active,
                ];
            })->toArray();

            $situational[$teamName] = (array) (
                DB::table('team_situational_records')
                    ->where('team_id', $teamId)
                    ->where('league', 1)
                    ->first()
                ?? []
            );

            // Upcoming games (SITE/FOE strip): strictly season = 2026.
            $games[$teamName] = DB::table('upcoming_events as ue1')
                ->leftJoin('upcoming_events as ue2', function ($join) {
                    $join->on('ue1.event_id', '=', 'ue2.event_id')
                         ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
                })
                // Opponent must be NFL (or genuinely TBD). Provisional event_ids
                // collide across leagues, so a dual-league name (Minnesota,
                // Pittsburgh) otherwise inherits its CFB namesake's opponents.
                ->leftJoin('teams as ue2team', 'ue2.team_id', '=', 'ue2team.team_id')
                ->where(function ($q) {
                    $q->whereNull('ue2.team_id')->orWhere('ue2team.league_id', 1);
                })
                ->where('ue1.team_id', $teamId)
                ->where('ue1.season', '2026')
                ->whereNull('ue1.game_type') // hide NFLx preseason from the 2026 page
                ->whereRaw(\App\Services\ProvisionalEvents::notSupersededSql('ue1'))
                ->whereRaw(\App\Services\ProvisionalEvents::dedupedSql('ue1'))
                ->whereRaw(\App\Services\ProvisionalEvents::inSeasonSql(1, 'ue1'))
                // The upcoming strip drops finished games: keep a row only if it
                // has no settled result yet, or a scoreboard still not FINAL (a
                // live game). Settled games belong in the game log, not here.
                ->whereRaw('(COALESCE(ue1.su, "") = "" OR EXISTS (SELECT 1 FROM scores s WHERE s.event_id = ue1.event_id AND UPPER(COALESCE(s.period, "")) <> "FINAL"))')
                ->select([
                    DB::raw('COALESCE(ue2.team_name, "TBD") as team_name'),
                    DB::raw('COALESCE(ue1.ats_series,  "") as ats_series'),
                    DB::raw('COALESCE(ue1.game_no_mrt, "") as game_no_mrt'),
                    'ue1.team_id',
                    DB::raw(\App\Services\ProvisionalEvents::rvngSelect('ue1')),
                    DB::raw('ue1.game_date as event_datetime_input'),
                ])
                ->orderBy('ue1.game_date', 'asc')
                ->get();

            // Game log (SU/PF-PA/LINE/ROLE/OU): strictly season = 2026.
            $teamStats[$teamName] = DB::table('upcoming_events as ue1')
                ->leftJoin('upcoming_events as ue2', function ($join) {
                    $join->on('ue1.event_id', '=', 'ue2.event_id')
                         ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
                })
                // Opponent must be NFL (or genuinely TBD). Provisional event_ids
                // collide across leagues, so a dual-league name (Minnesota,
                // Pittsburgh) otherwise inherits its CFB namesake's opponents.
                ->leftJoin('teams as ue2team', 'ue2.team_id', '=', 'ue2team.team_id')
                ->where(function ($q) {
                    $q->whereNull('ue2.team_id')->orWhere('ue2team.league_id', 1);
                })
                // A live game already has su/pf_pa/ou written by the sync, so
                // "su is populated" cannot mean "settled" — a game at half was
                // rendering "L 20-6 ... RFW". scores.period tells us when it is
                // genuinely over. No scores row means an older game we no
                // longer hold a scoreboard for, which counts as finished.
                ->leftJoin('scores', 'scores.event_id', '=', 'ue1.event_id')
                ->where('ue1.team_id', $teamId)
                ->where('ue1.season', '2026')
                ->whereNull('ue1.game_type') // hide NFLx preseason from the 2026 page
                ->whereRaw(\App\Services\ProvisionalEvents::notSupersededSql('ue1'))
                ->whereRaw(\App\Services\ProvisionalEvents::dedupedSql('ue1'))
                ->whereRaw(\App\Services\ProvisionalEvents::inSeasonSql(1, 'ue1'))
                ->select([
                    DB::raw('COALESCE(ue2.team_name, "TBD") as team_name'),
                    DB::raw('CASE WHEN '.self::SQL_GAME_LIVE.' THEN "" ELSE COALESCE(ue1.su, "") END as straight_up_result'),
                    DB::raw('CASE WHEN '.self::SQL_GAME_LIVE.' THEN "" ELSE COALESCE(ue1.pf_pa, "") END as points_summary'),
                    DB::raw('COALESCE(ue1.line,   "") as game_line'),
                    DB::raw('CASE WHEN '.self::SQL_GAME_LIVE.' THEN "" ELSE COALESCE(ue1.ou, "") END as over_under_result'),
                    // Pre-game (and in-play): site/fav-dog code only (HF/HD/RF/
                    // RD), derived from ue1's own team_name prefix ('@ ' = HOME)
                    // and the line's sign. Finished: the stored role, which
                    // carries the result letter.
                    DB::raw('CASE
                        WHEN COALESCE(ue1.su, "") != "" AND NOT '.self::SQL_GAME_LIVE.' THEN
                            /* Settled games use the stored role, except that a
                               pick em was recorded without a fav/dog letter
                               ("RW"); fill that slot with P -> "RPW". */
                            CASE WHEN CHAR_LENGTH(TRIM(COALESCE(ue1.role, ""))) = 2
                                THEN CONCAT(LEFT(TRIM(ue1.role), 1), "P", RIGHT(TRIM(ue1.role), 1))
                                ELSE COALESCE(ue1.role, "")
                            END
                        ELSE CONCAT(
                            CASE WHEN LEFT(TRIM(COALESCE(ue1.team_name, "")), 2) = "@ " THEN "H" ELSE "R" END,
                            /* No line yet (NULL/blank/whitespace) or a line of 0
                               both read as a pick em. */
                            CASE
                                WHEN NULLIF(TRIM(COALESCE(ue1.line, "")), "") IS NULL THEN "P"
                                WHEN CAST(ue1.line AS DECIMAL(10,2)) = 0 THEN "P"
                                WHEN CAST(ue1.line AS DECIMAL(10,2)) < 0 THEN "F"
                                ELSE "D"
                            END
                        )
                    END as RH'),
                    DB::raw("'' as DF"),
                    DB::raw("'' as WLP"),
                    'ue1.team_id',
                    DB::raw(\App\Services\ProvisionalEvents::rvngSelect('ue1')),
                    DB::raw('ue1.game_date as created_at'),
                ])
                ->orderBy('ue1.game_date', 'asc')
                ->get();

            // Top game log shows every finished game plus only the next upcoming
            // one (a settled game has a straight_up_result; blanks are upcoming).
            $seenUpcoming = false;
            $teamStats[$teamName] = $teamStats[$teamName]->filter(function ($r) use (&$seenUpcoming) {
                if (trim((string) $r->straight_up_result) !== '') { return true; }
                if (! $seenUpcoming) { $seenUpcoming = true; return true; }
                return false;
            })->values();
        }

        $fourcorewinCount = $fourcore->win ?? 0;
        $fourcorelossCount = $fourcore->loss ?? 0;
        $fourcoreprofit = $fourcore->profit ?? 0;
        $fourcorerecordDate = isset($fourcore->date_week)
            ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek
            : 'Week 00';

        $seasonType = request()->input('season_type', 'regseason');
        $year = request()->input('year', '2026');

        $divisions = DB::table('header_wings')
            ->where('season_type', $seasonType)
            ->where('year', $year)
            ->orderByRaw("FIELD(division_name, 'NFC East', 'NFC North', 'NFC South', 'NFC West', 'AFC East', 'AFC North', 'AFC South', 'AFC West')")
            ->get()
            ->keyBy('division_name');

        // Fall back to most recent available year if no 2026 data exists yet
        if ($divisions->isEmpty()) {
            $fallbackYear = DB::table('header_wings')
                ->where('season_type', $seasonType)
                ->orderBy('year', 'desc')
                ->value('year');
            if ($fallbackYear) {
                $divisions = DB::table('header_wings')
                    ->where('season_type', $seasonType)
                    ->where('year', $fallbackYear)
                    ->orderByRaw("FIELD(division_name, 'NFC East', 'NFC North', 'NFC South', 'NFC West', 'AFC East', 'AFC North', 'AFC South', 'AFC West')")
                    ->get()
                    ->keyBy('division_name');
            }
        }

        $divisionMapping = [
            'one'   => 'NFC East',
            'two'   => 'NFC North',
            'three' => 'NFC South',
            'four'  => 'NFC West',
            'five'  => 'AFC East',
            'six'   => 'AFC North',
            'seven' => 'AFC South',
            'eight' => 'AFC West',
        ];

        $headerWingsData = [];
        foreach ($divisionMapping as $fileKey => $divisionName) {
            $headerWingsData[$fileKey] = $divisions->get($divisionName);
        }

        // Admin-managed Q2 tendencies (/nfl4/{id}/edit-tendencies writes nfl4s.Gdata).
        // Shape: {g1|g2|g3: [ {description, image_url, active} x4 ]}. The four
        // descriptions are the tendency lines; g1/g2/g3 differ only by result
        // icon. Teams with no row keep whatever their blade hardcodes.
        $tendenciesData = [];
        $gRows = DB::table('nfl4s')
            ->where('game', 'today')
            ->whereNotNull('Gdata')
            ->where('Gdata', '<>', '')
            ->pluck('Gdata', 'team_id');

        foreach ($teamIds as $teamName => $teamId) {
            $tendenciesData[$teamName] = null;
            if (! isset($gRows[$teamId])) {
                continue;
            }
            $decoded = json_decode($gRows[$teamId], true);
            if (is_array($decoded) && isset($decoded['g1']) && is_array($decoded['g1'])) {
                $tendenciesData[$teamName] = $decoded;
            }
        }

        // Live Odds tab on each team card. Loaded once for the whole league and
        // keyed by team_id; _game_tabs picks its own row out of it.
        $liveOdds = \App\Services\TeamLiveOdds::forLeague(1);

        // Qx results header. Computed from team_quarter_records, with the
        // admin's q3_* columns winning when they have been filled in.
        $quarterHeaders = \App\Services\TeamQuarterHeader::forLeague(1, $teamIds);

        // Volume backpage tallies — admin /nfl4 → Backpage Data tab (year-scoped).
        $backpageData = app(\App\Services\NflTouchdown\NflBackpageService::class)->load(2026)['fields'];

        $otTallies = app(\App\Services\NflTouchdown\NflOtTalliesService::class)->load(2026);

        // Plasma Phase D — division odds scoreboards (left logo column).
        $nflDivScoreboards = app(\App\Services\NflTouchdown\NflDivisionScoreboardService::class)
            ->chunksByDivision('2026');

        // Score Buzz — per-team series for league 1, keyed by team_id;
        // _game_tabs picks its own team's rows out of it, like $liveOdds.
        $scoreBuzz = \App\Models\ScoreBuzzSeries::where('league', 1)
            ->orderBy('foe_name')->orderBy('game_date')
            ->get()
            ->groupBy('team_id');

        // Matchup strip on each card's Weather tab: last meeting with the
        // next opponent, swapped for the live score once that game starts.
        $matchupStrip = app(\App\Services\GameCard\MatchupStripService::class)
            ->forTeams(array_values($teamIds), 1, '2026');

        // Bye weeks, keyed by team_id. A card with no row for this week cannot
        // tell a bye from a fixture the feed has not published yet: it shows
        // next week's game under "this week" and asks for a forecast at a
        // stadium nobody is playing in. Marc asked for the bye to be a row.
        $byeWeeks = app(\App\Services\GameCard\ByeWeeks::class)
            ->forTeams(array_values($teamIds), 1, '2026');

        return view('pages.nfltouchdown2026', compact(
            'fourcorewinCount',
            'weatherData',
            'injuriesData',
            'marginsData',
            'games',
            'teamStats',
            'situational',
            'fourcorelossCount',
            'fourcorerecordDate',
            'fourcoreprofit',
            'headerWingsData',
            'tendenciesData',
            'liveOdds',
            'quarterHeaders',
            'backpageData',
            'otTallies',
            'nflDivScoreboards',
            'scoreBuzz',
            'matchupStrip',
            'byeWeeks'
        ));
    }

    public function destroy(Request $request, $event_id)
    {
        try {
            // Delete all records with the given event_id
            $deletedCount = DB::table('upcoming_events')
                ->where('event_id', $event_id)
                ->where('league', 1) // Only NFL games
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

    private const NFL_TEAM_IDS = [
        'dallas-cowboys'        => 3,
        'ny-giants'             => 4,
        'PHILADELPHIA-EAGLES'   => 2,
        'WASHINGTON-COMMANDERS' => 1,
        'CHICAGO-BEARS'         => 5,
        'DETROIT-LIONS'         => 7,
        'GREEN-BAY-PACKERS'     => 6,
        'MINNESOTA-VIKINGS'     => 8,
        'ATLANTA-FALCONS'       => 11,
        'CAROLINA-PANTHERS'     => 10,
        'NEW-ORLEANS-SAINTS'    => 9,
        'TAMPA-BAY-BUCANEERS'   => 12,
        'ARIZONA-CARDINALS'     => 16,
        'LA-RAMS'               => 14,
        'SAN-FRANCISCO-49ERS'   => 13,
        'SEATTLE-SEAHAWKS'      => 15,
        'BUFFALO-BILLS'         => 20,
        'MIAMI-DOLPHINS'        => 17,
        'NEW-ENGLAND-PATRIOTS'  => 18,
        'NEW-YORK-JETS'         => 19,
        'BALTIMORE-RAVENS'      => 22,
        'CINCINNATI-BENGALS'    => 24,
        'CLEVELAND-BROWNS'      => 21,
        'PITTSBURGH-STEELERS'   => 23,
        'HOUSTON-TEXANS'        => 26,
        'INDIANAPOLIS-COLTS'    => 25,
        'JACKSONVILLE-JAGUARS'  => 28,
        'TENNESSEE-TITANS'      => 27,
        'DENVER-BRONCOS'        => 32,
        'KANSAS-CITY-CHIEFS'    => 30,
        'LAS-VEGAS-RAIDERS'     => 31,
        'LOS-ANGELES-CHARGERS'  => 29,
    ];

    private const NFL_ATS_CATEGORIES = [
        'home', 'away', 'hfav', 'hdog', 'afav', 'adog', 'nfav', 'ndog',
        'offwin', 'offloss', 'foeoffwin', 'foeoffloss', 'hrvng', 'arvng',
        'hmoffaway', 'awoffhome', 'bbhome', 'bbaway',
    ];

    private const NFL_ATS_DIV_CATEGORIES = [
        'home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng',
        'hmoffaway', 'awoffhome', 'bbhome', 'bbaway',
    ];

    private function nflAtsResultsRows()
    {
        $teamIds = array_values(self::NFL_TEAM_IDS);

        $bySituational = DB::table('team_situational_records')
            ->where('league', 1)
            ->whereIn('team_id', $teamIds)
            ->get()
            ->keyBy('team_id');

        $teamNames = DB::table('teams')
            ->whereIn('team_id', $teamIds)
            ->pluck('team_name', 'team_id');

        $blank = (object) array_merge(
            array_fill_keys(array_map(fn ($c) => "{$c}_w", self::NFL_ATS_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "{$c}_l", self::NFL_ATS_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "su_{$c}_w", self::NFL_ATS_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "su_{$c}_l", self::NFL_ATS_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "ou_{$c}_w", self::NFL_ATS_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "ou_{$c}_l", self::NFL_ATS_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "conf_{$c}_w", self::NFL_ATS_DIV_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "conf_{$c}_l", self::NFL_ATS_DIV_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "su_conf_{$c}_w", self::NFL_ATS_DIV_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "su_conf_{$c}_l", self::NFL_ATS_DIV_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "ou_conf_{$c}_w", self::NFL_ATS_DIV_CATEGORIES), 0),
            array_fill_keys(array_map(fn ($c) => "ou_conf_{$c}_l", self::NFL_ATS_DIV_CATEGORIES), 0),
            ['is_manual' => false, 'conference' => '']
        );

        return collect(self::NFL_TEAM_IDS)->map(function ($teamId, $label) use ($bySituational, $teamNames, $blank) {
            $record = $bySituational->get($teamId);
            $row = $record ? clone $record : clone $blank;
            $row->team_id = $teamId;
            $row->team_name = $teamNames[$teamId] ?? $label;
            return $row;
        })->sortBy('team_name')->values();
    }

    public function nflAtsResultsIndex()
    {
        return view('auth.admin.nfl-ats-results', [
            'rows' => $this->nflAtsResultsRows(),
            'mode' => 'ats',
        ]);
    }

    /**
     * The same all-foes splits decided straight up rather than on the spread.
     */
    public function nflSuResultsIndex()
    {
        return view('auth.admin.nfl-ats-results', [
            'rows' => $this->nflAtsResultsRows(),
            'mode' => 'su',
        ]);
    }

    /**
     * The same splits against the posted total. Each pair reads overs-unders
     * rather than wins-losses; a push counts in neither.
     */
    public function nflOuResultsIndex()
    {
        return view('auth.admin.nfl-ats-results', [
            'rows' => $this->nflAtsResultsRows(),
            'mode' => 'ou',
        ]);
    }

    /**
     * A stamp the 2026 board polls to find out whether anything has changed.
     *
     * The board itself costs about five seconds and 168 queries to build, and
     * the feed only writes a few times a day - three times on the day this was
     * written. Polling this instead is one query returning a few bytes, so the
     * page can check often and only pay for a rebuild when something actually
     * moved.
     *
     * Every table the board reads is covered: miss one and a change in it
     * would never reach a viewer.
     */
    public function nfl2026Version()
    {
        return response()
            ->json(['stamp' => self::nfl2026Stamp()])
            // A cached response would defeat the whole point.
            ->header('Cache-Control', 'no-store, max-age=0');
    }

    /**
     * The stamp itself, so the page and the endpoint cannot compute it
     * differently. The page embeds it at render time and the endpoint returns
     * it on each poll; if the two disagreed, the board would either never
     * refresh or refresh constantly.
     */
    public static function nfl2026Stamp(): string
    {
        $row = DB::selectOne('
            SELECT GREATEST(
                COALESCE((SELECT MAX(updated_at) FROM odds), 0),
                COALESCE((SELECT MAX(updated_at) FROM scores), 0),
                COALESCE((SELECT MAX(updated_at) FROM upcoming_events WHERE league = 1), 0),
                COALESCE((SELECT MAX(updated_at) FROM team_situational_records WHERE league = 1), 0),
                COALESCE((SELECT MAX(updated_at) FROM team_quarter_records WHERE league = 1), 0)
            ) AS stamp
        ');

        return (string) ($row->stamp ?? '');
    }

    public function nflAtsDivResultsIndex()
    {
        $rows = $this->nflAtsResultsRows();

        return view('auth.admin.nfl-ats-div-results', [
            'rows' => $rows,
            'mode' => 'ats',
        ]);
    }

    /**
     * Over/under division splits. Each pair reads overs-unders rather than
     * wins-losses; a push counts in neither.
     */
    public function nflOuDivResultsIndex()
    {
        $rows = $this->nflAtsResultsRows();

        return view('auth.admin.nfl-ats-div-results', [
            'rows' => $rows,
            'mode' => 'ou',
        ]);
    }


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

    public function nflOuDivResultsUpdate(Request $request)
    {
        $rules = ['team_id' => 'required|integer', 'conference' => 'nullable|string|max:60'];
        foreach (self::NFL_SU_DIV_CATEGORIES as $cat) {
            $rules["ou_conf_{$cat}_w"] = 'required|integer|min:0';
            $rules["ou_conf_{$cat}_l"] = 'required|integer|min:0';
        }
        $request->validate($rules);

        $values = ['conference' => $request->input('conference'), 'updated_at' => now(),
            'baseline_through' => $this->baselineThrough((int) $request->team_id, 1)];
        foreach (self::NFL_SU_DIV_CATEGORIES as $cat) {
            $values["ou_conf_{$cat}_w"] = $request->input("ou_conf_{$cat}_w");
            $values["ou_conf_{$cat}_l"] = $request->input("ou_conf_{$cat}_l");
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 1],
            $values
        );

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'NFL OU division results updated successfully!']);
        }

        return redirect()->back()->with('success', 'NFL OU division results updated successfully!');
    }

    /**
     * The same division splits, but won/lost straight up instead of against
     * the spread.
     *
     * The sibling page counts a win when the team covered, so a side can lose
     * 27-30 as a +4 dog and still show W. This one counts the scoreline: the
     * buckets a game falls into are unchanged - site, favourite/dog and the
     * home/away transitions still come from the role code - only the W/L key
     * differs.
     *
     * Computed per request rather than stored. The figures come straight off
     * upcoming_events, which is 32 teams of about 15 games, and keeping them
     * out of team_situational_records means no new columns to migrate and no
     * second copy of the same counts to fall out of step.
     */
    public function nflSuDivResultsIndex()
    {
        $rows = $this->nflAtsResultsRows();

        return view('auth.admin.nfl-ats-div-results', [
            'rows' => $rows,
            'mode' => 'su',
        ]);
    }

    public function nflSuDivResultsUpdate(Request $request)
    {
        $rules = ['team_id' => 'required|integer', 'conference' => 'nullable|string|max:60'];
        foreach (self::NFL_SU_DIV_CATEGORIES as $cat) {
            $rules["su_conf_{$cat}_w"] = 'required|integer|min:0';
            $rules["su_conf_{$cat}_l"] = 'required|integer|min:0';
        }
        $request->validate($rules);

        $values = ['conference' => $request->input('conference'), 'updated_at' => now(),
            'baseline_through' => $this->baselineThrough((int) $request->team_id, 1)];
        foreach (self::NFL_SU_DIV_CATEGORIES as $cat) {
            $values["su_conf_{$cat}_w"] = $request->input("su_conf_{$cat}_w");
            $values["su_conf_{$cat}_l"] = $request->input("su_conf_{$cat}_l");
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 1],
            $values
        );

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'NFL SU division results updated successfully!']);
        }

        return redirect()->back()->with('success', 'NFL SU division results updated successfully!');
    }

    /** The 12 division categories, in the order the table shows them. */
    private const NFL_SU_DIV_CATEGORIES = [
        'home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng',
        'hmoffaway', 'awoffhome', 'bbhome', 'bbaway',
    ];

    public function nflAtsResultsUpdate(Request $request)
    {
        return $this->storeNflAtsResults($request, '', 'ATS');
    }

    public function nflSuResultsUpdate(Request $request)
    {
        return $this->storeNflAtsResults($request, 'su_', 'SU');
    }

    public function nflOuResultsUpdate(Request $request)
    {
        return $this->storeNflAtsResults($request, 'ou_', 'OU');
    }

    /**
     * The three all-foes modes differ only by column prefix - bare for ATS,
     * su_ and ou_ for the other two - so they share one writer rather than
     * three copies that could drift apart.
     */
    private function storeNflAtsResults(Request $request, string $prefix, string $label)
    {
        $rules = ['team_id' => 'required|integer'];
        foreach (self::NFL_ATS_CATEGORIES as $cat) {
            $rules["{$prefix}{$cat}_w"] = 'required|integer|min:0';
            $rules["{$prefix}{$cat}_l"] = 'required|integer|min:0';
        }
        $request->validate($rules);

        $values = ['updated_at' => now(),
            'baseline_through' => $this->baselineThrough((int) $request->team_id, 1)];
        foreach (self::NFL_ATS_CATEGORIES as $cat) {
            $values["{$prefix}{$cat}_w"] = $request->input("{$prefix}{$cat}_w");
            $values["{$prefix}{$cat}_l"] = $request->input("{$prefix}{$cat}_l");
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 1],
            $values
        );

        $message = "NFL {$label} results updated successfully!";

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }
        return redirect()->back()->with('success', $message);
    }

    public function nflAtsResultsResetToAuto(Request $request)
    {
        $request->validate(['team_id' => 'required|integer']);

        DB::table('team_situational_records')
            ->where('team_id', $request->team_id)
            ->where('league', 1)
            ->update(['is_manual' => false, 'baseline_through' => null, 'updated_at' => now()]);

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'Reverted to automated computation.']);
        }
        return redirect()->back()->with('success', 'Reverted to automated computation.');
    }

    public function nflAtsDivResultsUpdate(Request $request)
    {
        $rules = ['team_id' => 'required|integer', 'conference' => 'nullable|string|max:60'];
        foreach (self::NFL_ATS_DIV_CATEGORIES as $cat) {
            $rules["conf_{$cat}_w"] = 'required|integer|min:0';
            $rules["conf_{$cat}_l"] = 'required|integer|min:0';
        }
        $request->validate($rules);

        $values = ['conference' => $request->input('conference'), 'updated_at' => now(),
            'baseline_through' => $this->baselineThrough((int) $request->team_id, 1)];
        foreach (self::NFL_ATS_DIV_CATEGORIES as $cat) {
            $values["conf_{$cat}_w"] = $request->input("conf_{$cat}_w");
            $values["conf_{$cat}_l"] = $request->input("conf_{$cat}_l");
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 1],
            $values
        );

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'NFL Division ATS results updated successfully!']);
        }
        return redirect()->back()->with('success', 'NFL Division ATS results updated successfully!');
    }

    public function nflHeaderStatsIndex()
    {
        $teamIds = array_values(self::NFL_TEAM_IDS);

        $bySituational = DB::table('team_situational_records')
            ->where('league', 1)
            ->whereIn('team_id', $teamIds)
            ->get()
            ->keyBy('team_id');

        $teamNames = DB::table('teams')
            ->whereIn('team_id', $teamIds)
            ->pluck('team_name', 'team_id');

        $rows = collect(self::NFL_TEAM_IDS)->map(function ($teamId, $label) use ($bySituational, $teamNames) {
            $record = $bySituational->get($teamId);
            $row = $record ? clone $record : (object) ['team_id' => $teamId];
            $row->team_name = $teamNames[$teamId] ?? $label;
            return $row;
        })->sortBy('team_name')->values();

        return view('auth.admin.nfl-header-stats', compact('rows'));
    }

    public function nflHeaderStatsUpdate(Request $request)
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
            ['team_id' => $request->team_id, 'league' => 1],
            $values
        );

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'NFL header stats updated successfully!']);
        }

        return redirect()->back()->with('success', 'NFL header stats updated successfully!');
    }

    /* ── Box 2: Quarterly Stats ─────────────────────────────────────────── */

    public function nflQuarterlyStatsIndex()
    {
        $teamIds = array_values(self::NFL_TEAM_IDS);

        $bySituational = DB::table('team_situational_records')
            ->where('league', 1)
            ->whereIn('team_id', $teamIds)
            ->get()->keyBy('team_id');

        $teamNames = DB::table('teams')
            ->whereIn('team_id', $teamIds)
            ->pluck('team_name', 'team_id');

        $rows = collect(self::NFL_TEAM_IDS)->map(function ($teamId, $label) use ($bySituational, $teamNames) {
            $record = $bySituational->get($teamId);
            $row = $record ? clone $record : (object) ['team_id' => $teamId];
            $row->team_name = $teamNames[$teamId] ?? $label;
            return $row;
        })->sortBy('team_name')->values();

        // Quarter => "Games 9-12". NFL windows differ from CFB, so this comes
        // from SeasonQuarters rather than being duplicated in the view.
        $quarterLabels = [];
        foreach (array_keys(\App\Services\SeasonQuarters::ranges(1)) as $q) {
            $quarterLabels[$q] = \App\Services\SeasonQuarters::label(1, $q);
        }

        return view('auth.admin.nfl-quarterly-stats', compact('rows', 'quarterLabels'));
    }

    public function nflQuarterlyStatsUpdate(Request $request)
    {
        $request->validate([
            'team_id'      => 'required|integer',
            'q3_quarter'   => 'nullable|integer|min:1|max:5',
            'q3_year'      => 'nullable|string|max:10',
            'q3_home_w'    => 'nullable|integer|min:0',
            'q3_home_l'    => 'nullable|integer|min:0',
            'q3_away_w'    => 'nullable|integer|min:0',
            'q3_away_l'    => 'nullable|integer|min:0',
            'q3_favs_w'    => 'nullable|integer|min:0',
            'q3_favs_l'    => 'nullable|integer|min:0',
            'q3_dogs_w'    => 'nullable|integer|min:0',
            'q3_dogs_l'    => 'nullable|integer|min:0',
        ]);

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 1],
            [
                'q3_quarter'    => $request->input('q3_quarter') ?: null,
                // Derived, not taken from the request — the field is read-only.
                'q3_game_range' => $request->input('q3_quarter')
                    ? \App\Services\SeasonQuarters::label(1, (int) $request->input('q3_quarter'))
                    : null,
                'q3_year'       => $request->input('q3_year'),
                'q3_home_w'     => $request->input('q3_home_w', 0),
                'q3_home_l'     => $request->input('q3_home_l', 0),
                'q3_away_w'     => $request->input('q3_away_w', 0),
                'q3_away_l'     => $request->input('q3_away_l', 0),
                'q3_favs_w'     => $request->input('q3_favs_w', 0),
                'q3_favs_l'     => $request->input('q3_favs_l', 0),
                'q3_dogs_w'     => $request->input('q3_dogs_w', 0),
                'q3_dogs_l'     => $request->input('q3_dogs_l', 0),
                'updated_at'    => now(),
            ]
        );

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'NFL quarterly stats updated!']);
        }
        return redirect()->back()->with('success', 'NFL quarterly stats updated!');
    }

    /* ── Box 4: Tendencies ──────────────────────────────────────────────── */

    public function nflTendenciesIndex()
    {
        $teamIds = array_values(self::NFL_TEAM_IDS);

        $bySituational = DB::table('team_situational_records')
            ->where('league', 1)
            ->whereIn('team_id', $teamIds)
            ->get()->keyBy('team_id');

        $teamNames = DB::table('teams')
            ->whereIn('team_id', $teamIds)
            ->pluck('team_name', 'team_id');

        $teamLogos = DB::table('teams')
            ->whereIn('team_id', $teamIds)
            ->pluck('logo', 'team_id');

        $rows = collect(self::NFL_TEAM_IDS)->map(function ($teamId, $label) use ($bySituational, $teamNames, $teamLogos) {
            $record = $bySituational->get($teamId);
            $row = $record ? clone $record : (object) ['team_id' => $teamId];
            $row->team_name = $teamNames[$teamId] ?? $label;
            $row->logo = $teamLogos[$teamId] ?? null;
            return $row;
        })->sortBy('team_name')->values();

        return view('auth.admin.nfl-tendencies', compact('rows'));
    }

    public function nflTendenciesUpdate(Request $request)
    {
        $lineRules = [];
        $fields = ['tend_quarter', 'tend_results_year'];
        foreach (['g1', 'g2', 'g3'] as $g) {
            for ($i = 1; $i <= 4; $i++) {
                $line = "tend_{$g}_line{$i}";
                $result = "tend_{$g}_r{$i}";
                $lineRules[$line] = 'nullable|string|max:100';
                $lineRules[$result] = 'nullable|string|max:10';
                $fields[] = $line;
                $fields[] = $result;
            }
        }
        $request->validate(array_merge([
            'team_id' => 'required|integer',
            'tend_quarter' => 'nullable|string|max:5',
            'tend_results_year' => 'nullable|string|max:10',
        ], $lineRules));

        $values = ['updated_at' => now()];
        foreach ($fields as $f) {
            $values[$f] = $request->input($f);
        }

        DB::table('team_situational_records')->updateOrInsert(
            ['team_id' => $request->team_id, 'league' => 1],
            $values
        );

        if ($request->ajax() || $request->wantsJson() || $request->isJson()) {
            return response()->json(['success' => true, 'message' => 'NFL tendencies updated.']);
        }
        return redirect()->back()->with('success', 'NFL tendencies updated!');
    }
}
