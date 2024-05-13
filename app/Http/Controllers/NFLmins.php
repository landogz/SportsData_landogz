<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import the DB facade

class NFLmins extends Controller
{
    public function index(){
        $combinedData = DB::table('teams')
    ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'nflmins.*') // Select all columns from both tables
  //  ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
   // ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
    ->get();

// dd($combinedData);
        return view('pages.nfl', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function index1(){
        $combinedData = DB::table('teams')
    ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'nflmins.*') // Select all columns from both tables
    // ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
    ->get();

// dd($combinedData);
        return view('pages.nfly', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

     public function nfl2minsou(){
        $combinedData = DB::table('teams')
    ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'nflmins.*') // Select all columns from both tables
    // ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
    ->get();

// dd($combinedData);
        return view('pages.nflsou', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

         public function nfl2minsou1(){
        $combinedData = DB::table('teams')
    ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'nflmins.*') // Select all columns from both tables
    // ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
    ->get();

// dd($combinedData);
        return view('pages.nflsouy', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }
}
