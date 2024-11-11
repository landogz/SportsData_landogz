<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import the DB facade

class NBAmins extends Controller
{
    // public function index(){
    //     return view('pages.nba');
    // }

    public function index(){
    
    $combinedData = DB::table('nbamins')
    ->join('teams', 'teams.id', '=', 'nbamins.team_id') // Join teams based on team_id
    ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
    ->select('teams.*', 'nbamins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
    // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 5) // Additional condition on 'league_id'
    ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
    ->orderBy('nbamins.Game_Number') // Order by Game_Number
    ->get(); 

// dd($combinedData);
        return view('pages.nba', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function index1(){
        $combinedData = DB::table('nbamins')
        ->join('teams', 'teams.id', '=', 'nbamins.team_id') // Join teams based on team_id
        ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
        ->select('teams.*', 'nbamins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
        // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        // ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.Game_Number') // Order by Game_Number
        ->get(); 

// dd($combinedData);
        return view('pages.nbay', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

     public function nba2minsou(){
        $combinedData = DB::table('nbamins')
    ->join('teams', 'teams.id', '=', 'nbamins.team_id') // Join teams based on team_id
    ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
    ->select('teams.*', 'nbamins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
    // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 5) // Additional condition on 'league_id'
    ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
    ->orderBy('nbamins.Game_Number') // Order by Game_Number
    ->get(); 

// dd($combinedData);
        return view('pages.nbasou', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

         public function nba2minsou1(){
            $combinedData = DB::table('nbamins')
            ->join('teams', 'teams.id', '=', 'nbamins.team_id') // Join teams based on team_id
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
            ->select('teams.*', 'nbamins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
            // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
            // ->where('teams.league_id', 5) // Additional condition on 'league_id'
            ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
            ->orderBy('nbamins.Game_Number') // Order by Game_Number
            ->get(); 

// dd($combinedData);
        return view('pages.nbasouy', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function nba4core(){
    
        $combinedData = DB::table('nba4s')
        ->join('teams', 'teams.id', '=', 'nba4s.team_id') // Join teams based on team_id
        ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
        ->select('teams.*', 'nba4s.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
        ->orderBy('nba4s.id') // Order by Game_Number
        ->get(); 
    
    // dd($combinedData);
            return view('pages.nba4core', compact('combinedData'));
            // return view('pages.admin')->with('teams',$teams);
        }

}
