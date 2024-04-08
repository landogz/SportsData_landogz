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
            ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Inner join on 'team_id'
            ->select('teams.*', 'nbamins.*') // Select all columns from both tables
            ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
            ->where('teams.league_id', 3) // Additional condition on 'league_id'
            ->get();


        return view('pages.nba', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }
}
