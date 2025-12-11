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
    ])
    ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
    ->join('odds as od2', function ($join) {
        $join->on('od1.event_id', '=', 'od2.event_id');
    })
    ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
    ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
    ->leftJoin('nfl4s_test as nfl', 't1.team_id', '=', 'nfl.team_id')
    ->whereColumn('od1.team_id', '!=', 'od2.team_id')
    ->where('od1.league_id', 1)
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
    ],
    "q3" => [
        "title" => "Q4 • ATS RESULTS GAMES 13-17 • 2021",
        "home" => "5-6",
        "away" => "2-6",
        "favs" => "3-5",
        "dogs" => "4-7"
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
    
        if( $record->same_conference == 1 && $record->Line =='F')
        {
             $box['division_data']['a_favs'] = $this->updateRecord($box['division_data']['a_favs'], $record->SU); 
        }
        else if($record->same_conference == 1 && $record->Line =='D')
        {
             $box['division_data']['a_dogs'] = $this->updateRecord($box['division_data']['a_dogs'], $record->SU); 
        }
    }
    //IF HOME
    else
    {
    $box['all_foes']['home'] =$this->updateRecord($box['all_foes']['home'], $record->SU); 
//    dd($box[$record->conf1 . '_foes']['home']);

    if( $record->same_conference == 1 && $record->Line =='F')
        {
             $box['division_data']['h_favs'] = $this->updateRecord($box['division_data']['h_favs'], $record->SU); 
        }
        else if($record->same_conference == 1 && $record->Line =='D')
        {
             $box['division_data']['h_dogs'] = $this->updateRecord($box['division_data']['h_dogs'], $record->SU); 
        }
            
    }



// UNDERDOG (D)


    // 3. Save back to DB ------------------------------------------
  if ($SU === "" || $record->last_event_id  == $record->event_id) {
      "error";
    } else {
        DB::table('nfl4s_test')
    ->where('team_id', $record->team1)
    ->where('game', 'today')
    ->update([
        'BoxesData'  => json_encode($box),
        'last_event_id' => $record->event_id,
        'updated_at' => now(),
    ]);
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
