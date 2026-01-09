<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExpertsController extends Controller
{
    public function index(){
        return view('pages.experts');
    }
public function nbafetchtest()
{
     $records = DB::table('odds as od1')
            ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
            ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
            ->leftJoin('odds as od2', function ($join) {
                $join->on('od1.event_id', '=', 'od2.event_id')
                     ->on('od1.team_id', '!=', 'od2.team_id');
            })
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->select([
                'od1.event_id',
                't1.team_name',
                'od1.team_id',
                'od1.side',
                'sc.home_score',
                'sc.away_score',
                // TEAM NAME BUILDER
                DB::raw("
                    CASE 
                        WHEN od2.side = 'HOME' 
                            THEN CONCAT('@ ', t2.team_name,
                                CASE WHEN t2.team_information = t1.team_information THEN ' •' ELSE '' END
                            )
                        ELSE CONCAT(
                                UPPER(t2.team_name),
                                CASE WHEN t1.team_information = t2.team_information THEN ' •' ELSE '' END
                        )
                    END AS opponent
                "),

                // SU
                DB::raw("
        CASE
        -- no score / not played
        WHEN sc.home_score IS NULL
          OR sc.away_score IS NULL
          OR (sc.home_score = 0 AND sc.away_score = 0)
        THEN ''

      
       
    WHEN od1.side = 'HOME' AND sc.home_score > sc.away_score THEN 'L'
    WHEN od1.side = 'HOME' AND sc.home_score < sc.away_score THEN 'W'
    WHEN od1.side = 'AWAY' AND sc.away_score > sc.home_score THEN 'L'
    WHEN od1.side = 'AWAY' AND sc.away_score < sc.home_score THEN 'W'
    ELSE 'P'

        END AS straight_up_result
                "),

                // PF-PA
                DB::raw("
                    CASE 
                        WHEN sc.home_score IS NULL OR sc.away_score IS NULL THEN ''
                        WHEN od1.side = 'AWAY' THEN CONCAT(sc.away_score, '-', sc.home_score)
                        WHEN od1.side = 'HOME' THEN CONCAT(sc.home_score, '-', sc.away_score)
                        ELSE ''
                    END AS points_summary
                "),

                // Game line
                DB::raw("TRUNCATE((od1.game), 0) AS game_line"),

                // O/U RESULT
              DB::raw("
    CASE
        WHEN sc.away_score IS NULL OR sc.home_score IS NULL THEN ''

        WHEN CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)) > (sc.away_score + sc.home_score)
            THEN CONCAT(
                FLOOR(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2))),
                CASE 
                    WHEN MOD(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                        THEN ''
                        ELSE CHAR(39)
                END,
                ' OVR'
            )

        WHEN CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)) < (sc.away_score + sc.home_score)
            THEN CONCAT(
                FLOOR(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2))),
                CASE 
                    WHEN MOD(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                        THEN ''
                        ELSE CHAR(39)
                END,
                ' Und'
            )

        WHEN CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)) = (sc.away_score + sc.home_score)
            THEN CONCAT(
                FLOOR(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2))),
                CASE 
                    WHEN MOD(CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)), 1) = 0
                        THEN ''
                        ELSE CHAR(39)
                END,
                ' Tie'
            )

        ELSE ''
    END AS over_under_result
"),


      DB::raw("
    CONCAT(
        CASE WHEN od1.side = 'AWAY' THEN 'R' ELSE 'H' END,
        CASE WHEN od1.game < 0 THEN 'F' ELSE 'D' END,
        CASE
            WHEN od1.side = 'HOME' AND (sc.home_score - sc.away_score + od1.game) > 0 THEN 'L'
            WHEN od1.side = 'AWAY' AND (sc.away_score - sc.home_score + od1.game) > 0 THEN 'L'
            WHEN ABS(sc.home_score - sc.away_score + od1.game) < 0.5 THEN 'P'
            ELSE 'W'
        END
    ) AS WLP
"),

                // WLP
                'od1.event_datetime_input',
                'od1.league_id',
                'od1.rvng',
            ])
            ->whereIn('od1.league_id', [3])
            ->whereIn('sc.description', ['FINAL'])
            ->get();  
           foreach ($records as $record) {

    $teamId  = (int) $record->team_id;
    $eventId = (string) $record->event_id;

    // 🔹 Build game payload
    $game = [
        'team_name'          => $record->team_name,
        'side'               => $record->side,
        'opponent'           => $record->opponent,
        'straight_up_result' => $record->straight_up_result,
        'points_summary'     => $record->points_summary,
        'game_line'          => (float) $record->game_line,
        'over_under_result'  => $record->over_under_result,
        'WLP'                => $record->WLP,
        'event_datetime'     => $record->event_datetime_input,
        'league_id'          => (int) $record->league_id,
        'rvng'               => $record->rvng,
    ];

    DB::transaction(function () use ($teamId, $eventId, $game) {

        // 🔒 Lock row (prevents race conditions)
        $row = DB::table('nba4s')
            ->where('team_id', $teamId)
            ->lockForUpdate()
            ->first();

        $games = [];

        if ($row && $row->scheduled_games) {
            $games = json_decode($row->scheduled_games, true) ?? [];
        }

        // 🚫 Skip if already saved
        if (isset($games[$eventId])) {
            return;
        }

        // ✅ Append by event_id
        $games[$eventId] = $game;

        if ($row) {
            DB::table('nba4s')
                ->where('team_id', $teamId)
                ->where('game', 'today')
                ->update([
                    'scheduled_games' => json_encode($games, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('nba4s')->insert([
                'team_id'    => $teamId,
                'scheduled_games' => json_encode([$eventId => $game], JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
        }
    });
}
}
public function nbafetchtestupcoming()
{
     $records = DB::table('odds as od1')
            ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
            ->leftJoin('odds as od2', function ($join) {
                $join->on('od1.event_id', '=', 'od2.event_id')
                     ->on('od1.team_id', '!=', 'od2.team_id');
            })
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->select([
                'od1.event_id',
                't1.team_name',
                'od1.team_id',
                'od1.side',
                // TEAM NAME BUILDER
                DB::raw("
                    CASE 
                        WHEN od2.side = 'HOME' 
                            THEN CONCAT('@ ', t2.team_name,
                                CASE WHEN t2.team_information = t1.team_information THEN ' •' ELSE '' END
                            )
                        ELSE CONCAT(
                                UPPER(t2.team_name),
                                CASE WHEN t1.team_information = t2.team_information THEN ' •' ELSE '' END
                        )
                    END AS opponent
                "),

                // SU
                DB::raw("'' AS straight_up_result
                "),

                // PF-PA
                DB::raw("'' AS points_summary
                "),

                // Game line
                DB::raw("TRUNCATE((od1.game), 0) AS game_line"),

                // O/U RESULT
              DB::raw("SUBSTRING(od1.ov_un, 2) AS over_under_result"),


      DB::raw("
    CONCAT(
        CASE WHEN od1.side = 'AWAY' THEN 'R' ELSE 'H' END,
        CASE WHEN od1.game < 0 THEN 'F' ELSE 'D' END
       
    ) AS WLP
"),

                // WLP
                'od1.event_datetime_input',
                'od1.league_id',
                'od1.rvng',
            ])
            ->whereIn('od1.league_id', [3])
            ->where('od1.event_datetime_input', '>', now()->startOfDay())
            ->get();  
           foreach ($records as $record) {

    $teamId  = (int) $record->team_id;
    $eventId = (string) $record->event_id;

    // 🔹 Build game payload
    $game = [
        'team_name'          => $record->team_name,
        'side'               => $record->side,
        'opponent'           => $record->opponent,
        'straight_up_result' => $record->straight_up_result,
        'points_summary'     => $record->points_summary,
        'game_line'          => (float) $record->game_line,
        'over_under_result'  => $record->over_under_result,
        'WLP'                => $record->WLP,
        'event_datetime'     => $record->event_datetime_input,
        'league_id'          => (int) $record->league_id,
        'rvng'               => $record->rvng,
    ];

    DB::transaction(function () use ($teamId, $eventId, $game) {

        // 🔒 Lock row (prevents race conditions)
        $row = DB::table('nba4s')
            ->where('team_id', $teamId)
            ->lockForUpdate()
            ->first();

        $games = [];

        if ($row && $row->scheduled_nextgames) {
            $games = json_decode($row->scheduled_nextgames, true) ?? [];
        }

        // 🚫 Skip if already saved
        if (isset($games[$eventId])) {
            return;
        }

        // ✅ Append by event_id
        $games[$eventId] = $game;

        if ($row) {
            DB::table('nba4s')
                ->where('team_id', $teamId)
                ->where('game', 'today')
                ->update([
                    'scheduled_nextgames' => json_encode($games, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('nba4s')->insert([
                'team_id'    => $teamId,
                'scheduled_nextgames' => json_encode([$eventId => $game], JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
        }
    });
}
}
public function updateRecord($value, $result)
{
    // Ensure starting value is always "0-0" if empty or invalid
    if (empty($value) || strpos($value, '-') === false) {
        $value = "0-0";
    }

    list($win, $loss) = explode('-', $value);

    // Force integers
    $win  = (int) $win;
    $loss = (int) $loss;

    if ($result === 'W') {
        $win++;
    } elseif ($result === 'L') {
        $loss++;
    }

    return $win . '-' . $loss;
}

 public function testSUNFL()
    {
        $records = DB::table('odds as od1')
            ->select([
                'od1.id',
                'od1.side',
                'od1.event_id',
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
                'nfl.BoxesData', 
                'nfl.last_event_id',
                'nfl.home',
                'nfl.away',
                'nfl.dogs',
                'nfl.favs',
            ])
            ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
         ->join('odds as od2', function ($join) {
    $join->on('od1.event_id', '=', 'od2.event_id')
         ->whereColumn('od1.team_id', '!=', 'od2.team_id')
         ->whereColumn('od1.side', '!=', 'od2.side');
})
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
                    ->leftJoin('nfl4s_test as nfl', function ($join) {
                    $join->on('t1.team_id', '=', 'nfl.team_id')
                    ->whereDate('nfl.game', 'today');
                    })
            ->where('od1.league_id', 1)
            ->where('sc.description', 'FINAL')
            ->get();
$state = [];
        foreach ($records as $record) {
      $SU = trim($record->SU);

    if ($SU === '' || $SU === 'NULL') {
        continue;
    }
          $teamId = $record->team1;

if (!isset($state[$teamId])) {
    $state[$teamId] = [
        'home' => $record->home ?? '0-0',
        'away' => $record->away ?? '0-0',
        'fav'  => $record->favs ?? '0-0',
        'dog'  => $record->dogs ?? '0-0',
        'box'  => json_decode($record->BoxesData, true),
        'last_event_id' => $record->last_event_id,
    ];
}

$home = $state[$teamId]['home'];
$away = $state[$teamId]['away'];
$fav  = $state[$teamId]['fav'];
$dog  = $state[$teamId]['dog'];
$box  = $state[$teamId]['box'];
          

            if (!$box) {
                $box = [
                    "all_foes" => [
                        "home" => null,
                        "h_fav" => null,
                        "h_dog" => null,
                        "h_conf" => null,
                        "away" => null,
                        "a_fav" => null,
                        "a_dog" => null,
                        "a_conf" => null,
                        "hm_off_away" => null,
                        "second_bb_home" => null,
                        "aw_off_home" => null,
                        "second_bb_away" => null,
                    ],
                    "division_data" => [
                        "h_favs" => null,
                        "h_dogs" => null,
                        "h_vrvg" => null,
                        "a_favs" => null,
                        "a_dogs" => null,
                        "a_wrvg" => null,
                        "before_div" => null,
                        "second_bb_div" => null,
                        "after_div" => null,
                    ]
                    // ,
                    // "q3" => [
                    //     "title" => "Q4 • ATS RESULTS GAMES 13-17 • 2021",
                    //     "home" => "5-6",
                    //     "away" => "2-6",
                    //     "favs" => "3-5",
                    //     "dogs" => "4-7"
                    // ]
                ];
            }

            // APPLY HOME/AWAY UPDATES -----------------------------
 if ($record->side == "AWAY") {

    $box['all_foes']['away'] =
        $this->updateRecord($box['all_foes']['away'], $SU);

    if ($record->same_conference == 1) {

        $away = $this->updateRecord($away, $SU);

        if ($record->Line == 'F') {
            $fav = $this->updateRecord($fav, $SU);
            $box['division_data']['a_favs'] =
                $this->updateRecord($box['division_data']['a_favs'], $SU);
        } elseif ($record->Line == 'D') {
            $dog = $this->updateRecord($dog, $SU); // ✅ FIXED
            $box['division_data']['a_dogs'] =
                $this->updateRecord($box['division_data']['a_dogs'], $SU);
        }
    }

}  else { // HOME

    $box['all_foes']['home'] =
        $this->updateRecord($box['all_foes']['home'], $SU);

    if ($record->same_conference == 1) {

        $home = $this->updateRecord($home, $SU);

        if ($record->Line == 'F') {
            $fav = $this->updateRecord($fav, $SU);
            $box['division_data']['h_favs'] =
                $this->updateRecord($box['division_data']['h_favs'], $SU);

        } elseif ($record->Line == 'D') {
            $dog = $this->updateRecord($dog, $SU);
            $box['division_data']['h_dogs'] =
                $this->updateRecord($box['division_data']['h_dogs'], $SU);
        }
    }
}


            // SAVE -----------------------------------------------


$updated = DB::table('nfl4s_test')
    ->where('team_id', $teamId)
    ->where('game', 'today')
    ->where(function ($q) use ($record) {
        $q->whereNull('last_event_id')
          ->orWhere('last_event_id', '!=', $record->event_id);
    })
    ->update([
        'BoxesData'     => json_encode($box),
        'last_event_id' => $record->event_id,
        'updated_at'    => now(),
        'home'          => $home,
        'away'          => $away,
        'favs'          => $fav,
        'dogs'          => $dog,
    ]);

if ($updated) {
    $state[$teamId]['home'] = $home;
    $state[$teamId]['away'] = $away;
    $state[$teamId]['fav']  = $fav;
    $state[$teamId]['dog']  = $dog;
    $state[$teamId]['box']  = $box;
    $state[$teamId]['last_event_id'] = $record->event_id;
}
        }

    }
    public function testSU()
    {
         $records = DB::table('odds as od1')
        ->select([
        'od1.id',
        'od1.side',
        'od1.event_id',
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
        'cfl.BoxesData', 
        'cfl.last_event_id',
    ])
    ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
    ->join('odds as od2', function ($join) {
        $join->on('od1.event_id', '=', 'od2.event_id');
    })
    ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
    ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
    ->leftJoin('cfb4s_test as cfl', 't1.team_id', '=', 'cfl.team_id')
    ->whereColumn('od1.team_id', '!=', 'od2.team_id')
    ->where('od1.league_id', 2)
    // ->where('od1.event_id', 'cfl.last_event_id')
    ->where('sc.description', 'FINAL')
    ->get();
// dd($records);


  

foreach ($records as $record) {
$SU = trim($record->SU);

  

    // dd($record->SU . '');

    // 1. Decode BoxData
    $box = json_decode($record->BoxesData, true);

    if (!$box) {
        // If empty or invalid JSON, create default structure
       $box = [
    $record->conf1 . '_foes' => [
        'home' => '0-0',
        'h_fav' => '0-0',
        'h_dog' => '0-0',
        'h_vrvg' => '0-0',// No Values Yet
        'away' => '0-0',
        'a_fav' => '0-0',
        'a_dog' => '0-0',
        'awrvg' => '0-0',// No Values Yet
        'hm_off_away' => '0-0',// No Values Yet
        'second_bb_home' => '0-0',// No Values Yet
        'aw_off_home' => '0-0',// No Values Yet
        'second_bb_away' => '0-0',// No Values Yet
    ],

    'cfb_playoff' => [
        'home' => '0-0',  
        'away' => '0-0',  
        'h_fav' => '0-0',// No Values Yet
        'h_dog' => '0-0',// No Values Yet
        'h_vrvg' => '0-0',// No Values Yet
        'a_fav' => '0-0',// No Values Yet
        'a_dog' => '0-0',// No Values Yet
        'awrvg' => '0-0',// No Values Yet
        'off_win' => '0-0',// No Values Yet
        'off_loss' => '0-0',// No Values Yet
        'vs_conf' => '0-0',// No Values Yet
        'non_conf' => '0-0',// No Values Yet
    ],

    'all_foes' => [
        'home' => '0-0',
        'h_fav' => '0-0',
        'h_dog' => '0-0',
        'h_vrvg' => '0-0',// No Values Yet
        'away' => '0-0',
        'a_fav' => '0-0',
        'a_dog' => '0-0',
        'awrvg' => '0-0',// No Values Yet
        'off_win' => '0-0',
        'off_loss' => '0-0',
        'foe_off_win' => '0-0',
        'foe_off_loss' => '0-0',
    ],

    'q4' => [
        'home' => '0-0',
        'away' => '0-0',
        'favs' => '0-0',
        'dogs' => '0-0',
    ]
];
    }

    // 2. Update values ------------------------------------------
    // Example logic (adjust as needed)

    // $box['sec_foes']['away']  = $record->SU;
    // $box['sec_foes']['h_fav'] = $record->Line;
    // $box['sec_foes']['a_fav'] = $record->Line;
    //IF AWAY
 
    if( $record->side == "AWAY")
    {
    $box['all_foes']['away'] = $this->updateRecord($box['all_foes']['away'], $record->SU);   
        if( $record->same_conference == 1)
            {
                 $box[$record->conf1 . '_foes']['away'] = $this->updateRecord($box[$record->conf1 . '_foes']['away'], $record->SU); 
            }
        if( $record->same_conference == 1 && $record->Line =='F')
        {
             $box[$record->conf1 . '_foes']['a_fav'] = $this->updateRecord($box[$record->conf1 . '_foes']['a_fav'], $record->SU); 
        }
        else if($record->same_conference == 1 && $record->Line =='D')
        {
             $box[$record->conf1 . '_foes']['a_dog'] = $this->updateRecord($box[$record->conf1 . '_foes']['a_dog'], $record->SU); 
        }
    }
    //IF HOME
    else
    {
    $box['all_foes']['home'] =$this->updateRecord($box['all_foes']['home'], $record->SU); 
//    dd($box[$record->conf1 . '_foes']['home']);
     if( $record->same_conference == 1)
            {
                $box[$record->conf1 . '_foes']['home'] = $this->updateRecord($box[$record->conf1 . '_foes']['home'], $record->SU); 
                // dd( $box[$record->conf1 . '_foes']['home'] . $record->SU);
            }
    if( $record->same_conference == 1 && $record->Line =='F')
        {
             $box[$record->conf1 . '_foes']['h_fav'] = $this->updateRecord($box[$record->conf1 . '_foes']['h_fav'], $record->SU); 
        }
        else if($record->same_conference == 1 && $record->Line =='D')
        {
             $box[$record->conf1 . '_foes']['h_dog'] = $this->updateRecord($box[$record->conf1 . '_foes']['h_dog'], $record->SU); 
        }
            
    }

    // ALL FOES
// FAVORITE (F)
if ($record->Line == 'F') {
// dd('a');
    if ($record->SU == 'W') {
        // Favorite wins
        $box['all_foes']['foe_off_win']  = $this->updateRecord($box['all_foes']['foe_off_win'],  'W');
        $box['all_foes']['foe_off_loss'] = $this->updateRecord($box['all_foes']['foe_off_loss'], 'L');
        // dd('a');
    } else {
        // Favorite loses
        $box['all_foes']['foe_off_loss'] = $this->updateRecord($box['all_foes']['foe_off_loss'], 'L');
        $box['all_foes']['foe_off_win']  = $this->updateRecord($box['all_foes']['foe_off_win'],  'W');
        // dd( $box['all_foes']['foe_off_loss'] . ' ----  ' .  $box['all_foes']['foe_off_win']);
    }
}


// UNDERDOG (D)
if ($record->Line == 'D') {
// dd('b');
    if ($record->SU == 'W') {
        // Dog wins
        $box['all_foes']['off_win']  = $this->updateRecord($box['all_foes']['off_win'],  'W');
        $box['all_foes']['off_loss'] = $this->updateRecord($box['all_foes']['off_loss'], 'L');
    } else {
        // Dog loses
        $box['all_foes']['off_loss'] = $this->updateRecord($box['all_foes']['off_loss'], 'L');
        $box['all_foes']['off_win']  = $this->updateRecord($box['all_foes']['off_win'],  'W');
    }
}

    // 3. Save back to DB ------------------------------------------
  if ($SU === "" || $record->last_event_id  == $record->event_id) {
      "error";
    } else {
        DB::table('cfb4s_test')
    ->where('team_id', $record->team1)
    ->update([
        'BoxesData'  => json_encode($box),
        'last_event_id' => $record->event_id,
        'updated_at' => now(),
    ]);
    }


}

    }
    
}
