<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import the DB facade

class MLBmins extends Controller
{
public function index(){
        $combinedData = DB::table('teams')
    ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
    // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.Game_Number') // Order by Game_Number
    ->get();

 // dd($combinedData);
        return view('pages.mlb', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }
public function index1(){
        $combinedData = DB::table('teams')
    ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
    ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
    // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.Game_Number') // Order by Game_Number
    ->get();

 // dd($combinedData);
        return view('pages.mlby', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }
}
