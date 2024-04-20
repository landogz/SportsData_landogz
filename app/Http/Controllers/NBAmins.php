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
        $combinedData = DB::table('teams')
    ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'nbamins.*') // Select all columns from both tables
    ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
    ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
    ->get();

// dd($combinedData);
        return view('pages.nba', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function index1(){
        $combinedData = DB::table('teams')
    ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'nbamins.*') // Select all columns from both tables
    ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
    ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
    ->get();

// dd($combinedData);
        return view('pages.nbay', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

     public function nba2minsou(){
        $combinedData = DB::table('teams')
    ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'nbamins.*') // Select all columns from both tables
    ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
    ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
    ->get();

// dd($combinedData);
        return view('pages.nbasou', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

         public function nba2minsou1(){
        $combinedData = DB::table('teams')
    ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'nbamins.*') // Select all columns from both tables
    ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
    ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
    ->get();

// dd($combinedData);
        return view('pages.nbasouy', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }
}
