<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Illuminate\Support\Facades\Auth;

class MLBmins extends Controller
{
public function index(){
    

        // Check if the user is authenticated
        if (!Auth::check()) {
            // If not logged in, redirect to login page with redirect parameter
            return redirect()->route('login', [
                'redirect' => urlencode('mlb2mins')
            ])->with('error', 'Please log in first.');
        }

    $combinedData = DB::table('mlbmins')
    ->join('teams', 'teams.id', '=', 'mlbmins.team_id') // Join teams based on team_id
    ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
    ->select('teams.*', 'mlbmins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
    // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 5) // Additional condition on 'league_id'
    ->where('mlbmins.game', 'today') // Additional condition on 'game yday/today'
    ->orderBy('mlbmins.Game_Number') // Order by Game_Number
    ->get(); 

  //dd($combinedData);
        return view('pages.mlb', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }
public function index1(){
    $combinedData = DB::table('mlbmins')
    ->join('teams', 'teams.id', '=', 'mlbmins.team_id') // Join teams based on team_id
    ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
    ->select('teams.*', 'mlbmins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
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
