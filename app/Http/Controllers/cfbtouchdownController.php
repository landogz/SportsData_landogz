<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class cfbtouchdownController extends Controller
{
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
        $rushingStats = [];
        if ($cfb4Data && $cfb4Data->RushingStats) {
            $rushingDecoded = json_decode($cfb4Data->RushingStats, true);
            if ($rushingDecoded && is_array($rushingDecoded)) {
                $rushingStats = $rushingDecoded;
            }
        }
        $rushingStatsData[$team] = $rushingStats;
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
        DB::raw("
                CASE
                WHEN LOCATE('.', SUBSTRING(odds2.ov_un, 2)) = 0
                THEN TRUNCATE(CAST(SUBSTRING(odds2.ov_un, 2) AS DECIMAL(10,2)), 0)
                ELSE CONCAT(TRUNCATE(CAST(SUBSTRING(odds2.ov_un, 2) AS DECIMAL(10,2)), 0), \"'\")
                END AS over_under_result
                "),
        DB::raw("CASE WHEN odds2.side = 'AWAY' THEN 'H' ELSE 'R' END AS RH"),
        DB::raw("CASE WHEN odds2.game > 0 THEN 'F' WHEN odds2.game < 0 THEN 'D' ELSE NULL END AS DF"),
        DB::raw("'' AS WLP"),
        'odds2.team_id',
         'odds2.rvng',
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

    public function index2026(){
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
        $weatherData[$team] = "";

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
            $image_display = 'null.png';
            switch ($margin->result) {
                case 'Win':   $image_display = 'money.png'; break;
                case 'Loss':  $image_display = 'trash.png'; break;
                case 'Rain':  $image_display = 'rain.png';  break;
                case 'Rain1': $image_display = 'rain1.png'; break;
                case 'Push':  $image_display = 'push.png';  break;
                case 'Ghost': $image_display = 'ghost.png'; break;
                default:      $image_display = 'noimage.png';
            }
            $teamLogo = '';
            if ($margin->team_id) {
                $team = DB::table('teams')->where('team_id', $margin->logo)->first();
                if ($team && isset($team->logo)) { $teamLogo = $team->logo; }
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

        $cfb4Data = DB::table('cfb4s')
            ->where('team_id', $id)
            ->where('game', 'today')
            ->first();

        $tendenciesData[$team] = $cfb4Data && $cfb4Data->Gdata
            ? ['data' => json_decode($cfb4Data->Gdata, true), 'gtendy' => $cfb4Data->Gtendy ?? 'G1']
            : ['data' => null, 'gtendy' => 'G1'];

        $boxesData[$team] = ($cfb4Data && $cfb4Data->BoxesData)
            ? json_decode($cfb4Data->BoxesData, true) : null;

        $rushingStats = [];
        if ($cfb4Data && $cfb4Data->RushingStats) {
            $rushingDecoded = json_decode($cfb4Data->RushingStats, true);
            if ($rushingDecoded && is_array($rushingDecoded)) { $rushingStats = $rushingDecoded; }
        }
        $rushingStatsData[$team] = $rushingStats;
    }

    foreach ($teamIds as $teamName => $teamId) {

        if($teamId == 114){ $teamId = 4580; }

        $baseQuery = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', 'ue1.event_id', '=', 'ue2.event_id')
            ->where('ue1.team_id', $teamId)
            ->where('ue2.team_id', '!=', $teamId)
            ->where('ue2.game_date', '<', Carbon::now())
            ->whereNotNull('ue1.su')
            ->where('ue1.su', '!=', '')
            ->select([
                DB::raw('ue2.team_name AS team_name'),
                DB::raw('ue1.su AS straight_up_result'),
                DB::raw('ue1.pf_pa AS points_summary'),
                DB::raw('ue1.line AS game_line'),
                DB::raw('ue1.ou AS over_under_result'),
                DB::raw('ue1.role AS RH'),
                DB::raw("'' AS DF"),
                DB::raw('ue1.ats_series AS ats_series'),
                DB::raw('ue1.game_no_mrt AS game_no_mrt'),
                'ue1.team_id',
                'ue1.rvng',
                DB::raw('ue2.game_date AS created_at')
            ]);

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

        $upcomingOdds = DB::table('odds as odds1')
            ->leftJoin('odds as odds2', 'odds1.event_id', '=', 'odds2.event_id')
            ->leftJoin('teams as teams1', 'odds2.team_id', '=', 'teams1.Team_id')
            ->where('odds1.team_id', $teamId)
            ->where('odds2.team_id', '!=', $teamId)
            ->where('odds2.event_datetime_input', '>=', Carbon::now())
            ->select([
                'odds2.id',
                'odds2.event_id',
                'odds2.team_id',
                DB::raw("CASE
                    WHEN odds2.side = 'HOME' THEN CONCAT('@ ', teams1.team_name)
                    ELSE UPPER(teams1.team_name)
                END AS team_name"),
                'odds2.event_datetime_input',
                DB::raw("'' AS ats_series"),
                DB::raw("'' AS game_no_mrt"),
                'odds2.rvng'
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
            ->fromSub($upcomingOdds->unionAll($upcomingEvents), 'combined_upcoming')
            ->orderBy('created_at', 'asc')
            ->limit(1);

        $teamStats[$teamName] = $baseQuery
            ->union($query2)
            ->union($upcomingUnion)
            ->orderBy('created_at', 'ASC')
            ->get();
    }

    $fourcorewinCount = $fourcore->win ?? 0;
    $fourcorelossCount = $fourcore->loss ?? 0;
    $fourcoreprofit = $fourcore->profit ?? 0;
    $fourcorerecordDate = isset($fourcore->date_week)
        ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek
        : 'Week 00';

    $seasonType = request()->input('season_type', 'regseason');
    $year = request()->input('year', '2026');

    $categories = DB::table('cfb_header_wings')
        ->where('season_type', $seasonType)
        ->where('year', $year)
        ->orderByRaw("FIELD(category_name, 'First Four', 'Knockin On The Door', 'Best Of the Rest', 'Dirty Dozen', 'Dirty Dozen 2', 'Sleeper Cell')")
        ->get()
        ->keyBy('category_name');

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

    return view('pages.cfbplayoffs2026', compact(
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
