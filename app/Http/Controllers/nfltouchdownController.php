<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class nfltouchdownController extends Controller
{
    public function index(){
        return view('pages.nfltouchdown');
    }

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

    public function index2025_reg(){

        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear NFL')
        ->where('alltimes.category', '4core')
        // ->where('id', '343')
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
            'LAS-VEGAS-RAIDERS'     => 21835,
            'LOS-ANGELES-CHARGERS'  => 14369,
    
        ];

   
$weatherData = [];
$injuriesData = [];
$marginsData = [];
$games = []; 
$teamStats = []; 
$tendenciesData = [];
$boxesData = [];
$rushingStatsData = [];
$idfornfl4s = 0;

foreach ($teamIds as $teamName => $teamId) {

    
    $idfornfl4s = $teamId;
    if($idfornfl4s == 14369) {
        $idfornfl4s = 73;
      }
      if($idfornfl4s == 21835) {
        $idfornfl4s = 96;
      }
      // Fetch tendencies data from nfl4s table
      $nfl4Data = DB::table('nfl4s')
      ->where('team_id', $idfornfl4s)
      ->where('game', 'today')
      ->first();

         // Fetch real injuries data from database
    $injuries = DB::table('injuries')
    ->where('team_id', $idfornfl4s)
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

// Fetch margins data from database
$margins = DB::table('margins')
    ->where(function($query) use ($idfornfl4s) {
        $query->where('team_id', $idfornfl4s)
              ->orWhere('opposite_team_id', $idfornfl4s);
    })
    ->where('sport', 'NFL')
    ->where('Active', 1)
    ->orderBy('id', 'desc')
    ->get();

$marginsData[$teamName] = $margins->map(function($margin) use ($idfornfl4s) {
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
        'title' => $margin->team_id == $idfornfl4s ? $margin->text1 : $margin->text3,
        'synopsis' => $margin->team_id == $idfornfl4s ? $margin->text2 : $margin->text4,
        'image_display' => $image_display,
        'Active' => $margin->Active
    ];
})->toArray();


    if ($nfl4Data && $nfl4Data->Gdata) {
        $tendenciesData[$teamName] = [
            'data' => json_decode($nfl4Data->Gdata, true),
            'gtendy' => $nfl4Data->Gtendy ?? 'G1'
        ];
    } else {
        $tendenciesData[$teamName] = [
            'data' => null,
            'gtendy' => 'G1'
        ];
    }
    // Fetch boxes data from nfl4s table
    if ($nfl4Data && $nfl4Data->BoxesData) {
        $decoded = json_decode($nfl4Data->BoxesData, true);
        if ($decoded && is_array($decoded)) {
            $boxesData[$teamName] = $decoded;
        } else {
            $boxesData[$teamName] = [];
        }
    } else {
        $boxesData[$teamName] = [];
    }
    
    // Fetch RushingStats from nfl4s table
    $rushingStatsData[$teamName] = [];
    if ($nfl4Data && $nfl4Data->RushingStats) {
        $rushingDecoded = json_decode($nfl4Data->RushingStats, true);
        if ($rushingDecoded && is_array($rushingDecoded)) {
            $rushingStatsData[$teamName] = $rushingDecoded;
        }
    }
  
   
   
    

   // ✅ Weather API
    // $response = Http::get("https://sportsdata.com/api/weather/{$teamId}");
    // $response = Http::get("http://test.sportsdataodds.com/api/weather/{$teamId}");
    // $weatherData[$teamName] = $response->json();
    $weatherData[$teamName] = "";

 

// ✅ First query (odds)
$query1 = DB::table('odds as odds1')
    ->leftJoin('odds as odds2', 'odds1.event_id', '=', 'odds2.event_id')
    ->leftJoin('teams as teams1', 'odds2.team_id', '=', 'teams1.Team_id')
    ->where('odds1.team_id', $teamId)
    ->where('odds2.team_id', '!=', $teamId)
    ->where('odds2.event_datetime_input', '>=',  Carbon::today('America/New_York'))
    ->select([
        'odds2.id',
        'odds2.event_id',
        'odds2.team_id',
              DB::raw("
            CASE 
                WHEN odds2.side = 'HOME' THEN CONCAT('@ ', teams1.team_name)
                ELSE CONCAT(UPPER(teams1.team_name), '•')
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
    ->where('ue2.game_date', '>=',  Carbon::today('America/New_York'))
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
                ELSE CONCAT(UPPER(teams.team_name), '•')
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
            FLOOR(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2))),
            CASE 
                WHEN MOD(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                    THEN ''      -- whole number → no '
                ELSE CHAR(39)   -- has .5 → add '
            END,
            ' Und'
        )

    WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) < (scores.away_score + scores.home_score)
        THEN CONCAT(
            FLOOR(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2))),
            CASE 
                WHEN MOD(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                    THEN ''
                ELSE CHAR(39)
            END,
            ' OVR'
        )

    WHEN CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)) = (scores.away_score + scores.home_score)
        THEN CONCAT(
            FLOOR(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2))),
            CASE 
                WHEN MOD(CAST(SUBSTRING(odds_data.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                    THEN ''
                ELSE CHAR(39)
            END,
            ' Tie'
        )

    ELSE ''
END AS over_under_result
"),
        DB::raw("'' AS RH"),
        DB::raw("'' AS DF"),
 DB::raw("
    CASE 
        WHEN CONCAT(
            CASE WHEN odds_data.side = 'AWAY' THEN 'H' ELSE 'R' END,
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
        ) = 'RDW'
        THEN 'ADW'
        ELSE CONCAT(
            CASE WHEN odds_data.side = 'AWAY' THEN 'H' ELSE 'R' END,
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
    ->where('ue2.game_date', '<=',  Carbon::today('America/New_York'))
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
    ->where('odds2.event_datetime_input', '>=', Carbon::today('America/New_York'))
    ->select([
        DB::raw("
            CASE 
                WHEN odds2.side = 'HOME' THEN CONCAT('@ ', teams1.team_name)
                ELSE CONCAT(UPPER(teams1.team_name), '•')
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
    // ->where('ue2.is_manual', '!=',1)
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
    ->limit(1);



// --- FINAL UNION: Base + Query2 + Upcoming Union ---
$teamStats[$teamName] = $baseQuery
    ->union($query2)
    ->union($upcomingUnion)
    ->orderBy('created_at', 'ASC')
    ->get();
}


    // Prepare data for the views
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';

    // Get header_wings data for divisions
    // Default to regseason 2025 if not specified
    $seasonType = request()->input('season_type', 'regseason');
    $year = request()->input('year', '2025');
    
    $divisions = DB::table('header_wings')
        ->where('season_type', $seasonType)
        ->where('year', $year)
        ->orderByRaw("FIELD(division_name, 'NFC East', 'NFC North', 'NFC South', 'NFC West', 'AFC East', 'AFC North', 'AFC South', 'AFC West')")
        ->get()
        ->keyBy('division_name');
    
    // Map division files to division names
    $divisionMapping = [
        'one' => 'NFC East',
        'two' => 'NFC North',
        'three' => 'NFC South',
        'four' => 'NFC West',
        'five' => 'AFC East',
        'six' => 'AFC North',
        'seven' => 'AFC South',
        'eight' => 'AFC West'
    ];
    
    $headerWingsData = [];
    foreach ($divisionMapping as $fileKey => $divisionName) {
        $headerWingsData[$fileKey] = $divisions->get($divisionName);
    }

    // Get backpage data from nfl4s table where team_id = 0
    $backpageData = [];
    $backpageRecord = DB::table('nfl4s')
        ->select('favs')
        ->where('team_id', 0)
        ->where('game', 'today')
        ->first();
    
    if ($backpageRecord && $backpageRecord->favs) {
        $decoded = json_decode($backpageRecord->favs, true);
        if ($decoded && is_array($decoded)) {
            $backpageData = $decoded;
        }
    }

    return view('pages.nfltouchdown-2025_reg', compact('fourcorewinCount','weatherData','injuriesData','marginsData','games','teamStats','fourcorelossCount','fourcorerecordDate','fourcoreprofit','tendenciesData','boxesData','rushingStatsData','headerWingsData','backpageData'));
   
    // return view('pages.nfltouchdown-2025_reg', compact('fourcorewinCount','weatherData','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }


}
