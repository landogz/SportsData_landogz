<?php

namespace App\Http\Controllers;

use App\Support\RushingStats\RushingStatsSanitizer;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class cfbtouchdownController extends Controller
{
    /**
     * True while a game is in play: a scoreboard exists and it is not FINAL.
     * See NfltouchdownManageController for the full note — the sync writes
     * su/pf_pa/ou as a game unfolds, so those being filled does not mean the
     * game has ended.
     */
    private const SQL_GAME_LIVE =
        '(scores.event_id IS NOT NULL AND UPPER(COALESCE(scores.period, "")) <> "FINAL")';

    public function index(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', '4core CFB')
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



    return view('pages.cfbplayoffs', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2025(){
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
//jkjkhjk
    ];

    $weatherData = [];
    $injuriesData = [];
    $marginsData = [];
    $games = []; 
    $teamStats = [];
    $tendenciesData = [];
    $boxesData = [];
    $rushingStatsData = []; 


    foreach ($teamIds as $team => $id) {

        if($id == 114){
            $id = 4580;
        }
        // Weather data
        $weatherData[$team] = "";
        
        // Fetch real injuries data from database
        $injuries = DB::table('injuries')
            ->where('team_id', $id)
            ->where('Active', 'yes')
            ->where('sport', 'CFB')
            ->get();
        
        $injuriesData[$team] = [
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
        
        // Fetch margins data from database
        $margins = DB::table('margins')
            ->where(function($query) use ($id) {
                $query->where('team_id', $id)
                      ->orWhere('opposite_team_id', $id);
            })
            ->where('sport', 'CFB')
            ->where('Active', 1)
            ->orderBy('id', 'desc')
            ->get();
        
        $marginsData[$team] = $margins->map(function($margin) use ($id) {
            // Determine image display based on result
            $image_display = 'null.png';
            switch ($margin->result) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'noimage.png';
                    break;
            }
            
            // Get team logo based on team_id
            $teamLogo = '';
            if ($margin->team_id) {
                // Fetch team logo from teams table or use a mapping
                $team = DB::table('teams')->where('team_id', $margin->logo)->first();
                if ($team && isset($team->logo)) {
                    $teamLogo = $team->logo;
                } 
            }
            
            return [
                'id' => $margin->id,
                'duplicate' => $margin->duplicate,
                'rot1' => $margin->rot1,
                'rot2' => $margin->rot2,
                'team_id' => $margin->team_id,
                'opposite_team_id' => $margin->opposite_team_id,
                'text1' => $margin->text1,
                'text2' => $margin->text2,
                'text3' => $margin->text3,
                'text4' => $margin->text4,
                'logo' => $margin->logo,
                'team_logo' => $teamLogo,
                'result' => $margin->result,
                'rating' => $margin->rating,
                'sport' => $margin->sport,
                'created_at' => $margin->created_at,
                'updated_at' => $margin->updated_at,    
                'title' => $margin->team_id == $id ? $margin->text1 : $margin->text3,
                'synopsis' => $margin->team_id == $id ? $margin->text2 : $margin->text4,
                'image_display' => $image_display,
                'Active' => $margin->Active
            ];
        })->toArray();
        
        // Fetch tendencies data from cfb4s table
        $cfb4Data = DB::table('cfb4s')
            ->where('team_id', $id)
            ->where('game', 'today')
            ->first();

        
        if ($cfb4Data && $cfb4Data->Gdata) {
            $tendenciesData[$team] = [
                'data' => json_decode($cfb4Data->Gdata, true),
                'gtendy' => $cfb4Data->Gtendy ?? 'G1'
            ];
        } else {
            $tendenciesData[$team] = [
                'data' => null,
                'gtendy' => 'G1'
            ];
        }
        
        // Fetch BoxesData from cfb4s table
        if ($cfb4Data && $cfb4Data->BoxesData) {
            $boxesData[$team] = json_decode($cfb4Data->BoxesData, true);
        } else {
            $boxesData[$team] = null;
        }
        
        // Fetch rushing stats data from cfb4s table
        $rushingStatsData[$team] = RushingStatsSanitizer::fromJson($cfb4Data->RushingStats ?? null);
    }


    
foreach ($teamIds as $teamName => $teamId) {

    // // ✅ Weather API
    // $response = Http::get("https://sportsdata.com/api/weather/{$teamId}");
    // // $response = Http::get("http://test.sportsdataodds.com/api/weather/{$teamId}");
    // $weatherData[$teamName] = $response->json();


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
                WHEN odds2.side = 'HOME' THEN CONCAT('@ ', teams1.team_name,  CASE 
                    WHEN teams1.team_information = (
                    SELECT t2.team_information
                    FROM odds AS od2
                    JOIN teams AS t2 ON t2.team_id = od2.team_id
                    WHERE od2.event_id = odds2.event_id
                      AND od2.team_id != odds2.team_id
                    LIMIT 1
                ) THEN ' •'
                ELSE ''
            END)
                ELSE CONCAT(
                UPPER(teams1.team_name),
            CASE 
                    WHEN teams1.team_information = (
                    SELECT t2.team_information
                    FROM odds AS od2
                    JOIN teams AS t2 ON t2.team_id = od2.team_id
                    WHERE od2.event_id = odds2.event_id
                      AND od2.team_id != odds2.team_id
                    LIMIT 1
                ) THEN ' •'
                ELSE ''
            END
        )
    END AS team_name
                    "),
        'odds2.event_datetime_input',
                  DB::raw("'' AS ats_series"),
        DB::raw("'' AS game_no_mrt"),
        'odds2.rvng'
    ]);

// ✅ Second query (upcoming_events)
$query2 = DB::table('upcoming_events as ue1')
    ->leftJoin('upcoming_events as ue2', 'ue1.event_id', '=', 'ue2.event_id')
    ->where('ue1.season', '2025')   // keep 2026 fixtures off the 2025 page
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
        //  DB::raw("CONCAT(ue2.team_name, ' --> ') as team_name"),
        DB::raw('ue2.game_date as event_datetime_input'),
        'ue2.ats_series',
        'ue2.game_no_mrt',
        'ue2.rvng'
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
        ELSE CONCAT(
            UPPER(teams.team_name),
            CASE 
                WHEN teams.team_information = (
                    SELECT t2.team_information
                    FROM odds AS od2
                    JOIN teams AS t2 ON t2.team_id = od2.team_id
                    WHERE od2.event_id = odds_data.event_id
                      AND od2.team_id != odds_data.team_id
                    LIMIT 1
                ) THEN ' •'
                ELSE ''
            END
        )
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
                \"' Und\"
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
                WHEN ABS((scores.home_score - scores.away_score) - odds_data.game) = 0 THEN 'P'
                ELSE 'W'
            END
        )
    END AS WLP
"),
        'odds_data.team_id',
        'odds_data.rvng',
        DB::raw("odds_data.event_datetime_input AS created_at"),
        
    ]);


// --- SECOND QUERY: Past/upcoming events from upcoming_events table ---
$query2 = DB::table('upcoming_events as ue1')
    ->leftJoin('upcoming_events as ue2', 'ue1.event_id', '=', 'ue2.event_id')
    ->where('ue1.season', '2025')   // keep 2026 fixtures off the 2025 page
    ->where('ue1.team_id', $teamId)
    ->where('ue2.team_id', '!=', $teamId)
    ->where('ue2.is_manual', '!=',1)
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
                ELSE CONCAT(
                UPPER(teams1.team_name),
            CASE 
                WHEN teams1.team_information = (
                    SELECT t2.team_information
                    FROM odds AS od2
                    JOIN teams AS t2 ON t2.team_id = od2.team_id
                    WHERE od2.event_id = odds2.event_id
                      AND od2.team_id != odds2.team_id
                    LIMIT 1
                ) THEN ' •'
                ELSE ''
            END
        )
    END AS team_name
        "),
        DB::raw("'' AS straight_up_result"),
        DB::raw("'' AS points_summary"),
        DB::raw("CONCAT(TRUNCATE((odds2.game * -1), 0), \"'\") AS game_line"),
        // Unplayed preview row: no result yet, so OU stays blank like SU/PF-PA
        // instead of showing the raw total (was inconsistent with everywhere else).
        DB::raw("'' AS over_under_result"),
        DB::raw("CASE WHEN odds2.side = 'AWAY' THEN 'H' ELSE 'R' END AS RH"),
        DB::raw("CASE WHEN odds2.game > 0 THEN 'F' WHEN odds2.game < 0 THEN 'D' ELSE NULL END AS DF"),
        DB::raw("'' AS WLP"),
        'odds2.team_id',
         'odds2.rvng',
        DB::raw('odds2.event_datetime_input AS created_at')
    ]);

$upcomingEvents = DB::table('upcoming_events as ue1')
    ->leftJoin('upcoming_events as ue2', 'ue1.event_id', '=', 'ue2.event_id')
    ->where('ue1.season', '2025')   // keep 2026 fixtures off the 2025 page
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
        // ue2.role can be non-blank even pre-game (sync computes it unconditionally);
        // only surface it once the game actually has a posted result.
        DB::raw('CASE WHEN COALESCE(ue2.su, "") = "" THEN "" ELSE COALESCE(ue2.role, "") END AS WLP'),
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

//  dd($tendenciesData);

    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';

    // Get CFB header wings data (categories like First Four, Knockin On The Door, etc.)
    $seasonType = request()->input('season_type', 'regseason');
    $year = request()->input('year', '2025');

    $categories = DB::table('cfb_header_wings')
        ->where('season_type', $seasonType)
        ->where('year', $year)
        ->orderByRaw("FIELD(category_name, 'First Four', 'Knockin On The Door', 'Best Of the Rest', 'Dirty Dozen', 'Dirty Dozen 2', 'Sleeper Cell')")
        ->get()
        ->keyBy('category_name');

    // Map category files to category names
    $categoryMapping = [
        'one'   => 'First Four',
        'two'   => 'Knockin On The Door',
        'three' => 'Best Of the Rest',
        'four'  => 'Dirty Dozen',
        'five'  => 'Dirty Dozen 2',
        'six'   => 'Sleeper Cell',
    ];

    $cfbHeaderWingsData = [];
    foreach ($categoryMapping as $fileKey => $categoryName) {
        $cfbHeaderWingsData[$fileKey] = $categories->get($categoryName);
    }

    return view('pages.cfbplayoffs2025', compact(
        'fourcorewinCount',
        'fourcorelossCount',
        'fourcorerecordDate',
        'fourcoreprofit',
        'weatherData',
        'injuriesData',
        'marginsData',
        'games',
        'teamStats',
        'tendenciesData',
        'boxesData',
        'rushingStatsData',
        'cfbHeaderWingsData'
    ));
   
        // return view('pages.cfbplayoffs');
    }

    /**
     * A stamp the 2026 CFB board polls to find out whether anything changed.
     *
     * The board costs about a second and 717 queries to build, so polling
     * this - one query, thirty-odd bytes - is far cheaper than rebuilding on
     * a timer. Mirrors the NFL board's endpoint, on league 2.
     */
    public function cfb2026Version()
    {
        return response()
            ->json(['stamp' => self::cfb2026Stamp()])
            // A cached response would defeat the whole point.
            ->header('Cache-Control', 'no-store, max-age=0');
    }

    /**
     * The stamp itself, so the page and the endpoint cannot compute it
     * differently. Computed separately they could disagree, and the board
     * would then either never refresh or refresh on every poll.
     */
    public static function cfb2026Stamp(): string
    {
        $row = DB::selectOne('
            SELECT GREATEST(
                COALESCE((SELECT MAX(updated_at) FROM odds), 0),
                COALESCE((SELECT MAX(updated_at) FROM scores), 0),
                COALESCE((SELECT MAX(updated_at) FROM upcoming_events WHERE league = 2), 0),
                COALESCE((SELECT MAX(updated_at) FROM team_situational_records WHERE league = 2), 0),
                COALESCE((SELECT MAX(updated_at) FROM team_quarter_records WHERE league = 2), 0)
            ) AS stamp
        ');

        return (string) ($row->stamp ?? '');
    }

    public function index2026(){
        // The live bucket, not "LYear". The archive pages (2023-2025) read
        // last year's bucket; this is the current season's page.
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', '4core CFB')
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
        'TENNESSEE' => 110,
        'ARKANSAS' => 115,
        'KENTUCKY' => 109,
        'MISSISSIPPI-STATE' => 118,
        'VANDERBILT' => 112,
        'NORTH-DAKOTA-ST' => 3399,
        'SAN-JOSE-ST' => 131,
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
    $injuriesData = [];
    $marginsData = [];
    $games = [];
    $teamStats = [];
    $situational = [];

    foreach ($teamIds as $teamName => $teamId) {

        // Ole Miss: games + margin records live under team_id 114 (Mississippi);
        // 4580 ("Ole Miss LIVE") is an empty ranking/boxes identity. The old
        // 114 -> 4580 remap made this card read the empty id and show 0-0, so
        // it is dropped here. (index2025 still has the same stale remap.)

        $weatherData[$teamName] = null;

        $injuries = DB::table('injuries')
            ->where('team_id', $teamId)
            ->where('Active', 'yes')
            ->where('sport', 'CFB')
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
            ->where('sport', 'CFB')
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
                ->where('league', 2)
                ->first()
            ?? []
        );

        // Upcoming games (SITE/FOE strip): strictly season = 2026.
        $games[$teamName] = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.team_id', $teamId)
            ->where('ue1.season', '2026')
            ->whereRaw(\App\Services\ProvisionalEvents::notSupersededSql('ue1'))
            ->whereRaw(\App\Services\ProvisionalEvents::dedupedSql('ue1'))
            ->whereRaw(\App\Services\ProvisionalEvents::inSeasonSql(2, 'ue1'))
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
            // A live game already has su/pf_pa/ou written by the sync, so
            // "su is populated" cannot mean "settled". scores.period tells us
            // when it is genuinely over; no scores row counts as finished.
            ->leftJoin('scores', 'scores.event_id', '=', 'ue1.event_id')
            ->where('ue1.team_id', $teamId)
            ->where('ue1.season', '2026')
            ->whereRaw(\App\Services\ProvisionalEvents::notSupersededSql('ue1'))
            ->whereRaw(\App\Services\ProvisionalEvents::dedupedSql('ue1'))
            ->whereRaw(\App\Services\ProvisionalEvents::inSeasonSql(2, 'ue1'))
            ->select([
                DB::raw('COALESCE(ue2.team_name, "TBD") as team_name'),
                DB::raw('CASE WHEN '.self::SQL_GAME_LIVE.' THEN "" ELSE COALESCE(ue1.su, "") END as straight_up_result'),
                DB::raw('CASE WHEN '.self::SQL_GAME_LIVE.' THEN "" ELSE COALESCE(ue1.pf_pa, "") END as points_summary'),
                DB::raw('COALESCE(ue1.line,   "") as game_line'),
                DB::raw('CASE WHEN '.self::SQL_GAME_LIVE.' THEN "" ELSE COALESCE(ue1.ou, "") END as over_under_result'),
                // Pre-game: site/fav-dog code only (HF/HD/RF/RD), derived from ue1's own
                // team_name prefix ('@ ' = this team is HOME, per the sync's naming
                // convention — ue1.side itself is never populated) and the line's sign.
                // Post-game (su populated): use the trusted precomputed role, which already
                // encodes the win/loss-against-spread suffix and the ADW/ADL overrides.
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

        // Top game log shows every finished game plus only the next upcoming one
        // (a settled game has a straight_up_result; blanks are upcoming/live).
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
    $top24Board = app(\App\Services\CfbPlayoffs2026\CfbTop24Service::class)->publicBoard();
    // Same year as Top 24 /cfb-header-wings — do not fall back to prior season.
    $preferredYear = request()->input('year', (string) ($top24Board['year'] ?? $top24Board['active_year'] ?? '2026'));

    $wingsService = app(\App\Services\CfbPlayoffs2026\CfbHeaderWingsService::class);
    $top24Wings = $wingsService->loadTop24ForPublic($preferredYear, $seasonType, false);
    $cfbHeaderWingsData = $top24Wings['by_key'];
    $cfbConferenceWingsData = $wingsService->loadConferenceStatsForPublic($preferredYear, $seasonType, false);

    // Admin-managed Q3 tendencies (/cfb4/{id}/edit-tendencies writes cfb4s.Gdata).
    // Shape: {g1|g2|g3: [ {description, image_url, active} ]}. Cards fall back to
    // their hardcoded lines when a team has no row or the descriptions are blank.
    $tendenciesData = [];
    $gRows = DB::table('cfb4s')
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
    $liveOdds = \App\Services\TeamLiveOdds::forLeague(2);

    // Q3 results header. Computed from team_quarter_records, with the admin's
    // q3_* columns winning when they have been filled in.
    $quarterHeaders = \App\Services\TeamQuarterHeader::forLeague(2, $teamIds);

    // Score Buzz — per-team series, loaded once for the league and keyed by
    // team_id; _game_tabs picks its own team's rows out of it, like $liveOdds.
    $scoreBuzz = \App\Models\ScoreBuzzSeries::where('league', 2)
        ->orderBy('foe_name')->orderBy('game_date')
        ->get()
        ->groupBy('team_id');

    // Matchup strip on each card's Weather tab: last meeting with the next
    // opponent, swapped for the live score once that game starts. Loaded
    // once for the league and keyed by team_id, like $liveOdds.
    $matchupStrip = app(\App\Services\GameCard\MatchupStripService::class)
        ->forTeams(array_values($teamIds), 2, '2026');

    // Open dates, keyed by team_id. College byes are not inferred from holes in
    // the schedule - there are too many of them and no league-wide slate to
    // measure a week against - so these are only the ones Marc labelled OPEN.
    $byeWeeks = app(\App\Services\GameCard\ByeWeeks::class)
        ->forTeams(array_values($teamIds), 2, '2026');

    // Plasma Phase D — Conf scoreboard strips (chunked ×4 per conference).
    $cfbConfScoreboards = app(\App\Services\CfbPlayoffs2026\CfbConferenceScoreboardService::class)
        ->chunksByConference('2026');

    return view('pages.cfbplayoffs2026', compact('fourcorewinCount','games','teamStats','weatherData','injuriesData','marginsData','situational','fourcorelossCount','fourcorerecordDate','fourcoreprofit','cfbHeaderWingsData','cfbConferenceWingsData','tendenciesData','liveOdds','quarterHeaders','top24Board','scoreBuzz','cfbConfScoreboards','matchupStrip','byeWeeks'));
    }

    public function index2024(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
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



    return view('pages.cfbplayoffs2024', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2023(){

        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
        ->where('alltimes.category', '4core')
        // ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.cfbplayoffs2023', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }


}
