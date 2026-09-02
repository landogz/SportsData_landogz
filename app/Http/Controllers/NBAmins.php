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
    ->where('nbamins.hidden', 0) // 2 Mins admin: Hide takes a row off the board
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
        ->where('nbamins.hidden', 0) // 2 Mins admin: Hide takes a row off the board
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
    ->where('nbamins.hidden', 0) // 2 Mins admin: Hide takes a row off the board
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
            ->where('nbamins.hidden', 0) // 2 Mins admin: Hide takes a row off the board
            ->orderBy('nbamins.Game_Number') // Order by Game_Number
            ->get(); 

// dd($combinedData);
        return view('pages.nbasouy', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function nba4core(){
    
        $allCombinedData = DB::table('nba4s')
        ->join('teams', 'teams.id', '=', 'nba4s.team_id') // Join teams based on team_id
        ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
        ->select('teams.*', 'nba4s.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
        ->where('nba4s.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nba4s.id') // Order by Game_Number
        ->get(); 

        // Assign divisions to teams based on their order (every 5 teams = new division)
        $divisions = ['Atlantic', 'Central', 'Southeast', 'Northwest', 'Pacific', 'Southwest'];
        $combinedData = collect();
        $divisionIndex = 0;
        
        foreach ($allCombinedData as $index => $team) {
            if ($index > 0 && $index % 5 == 0) {
                $divisionIndex = ($divisionIndex + 1) % count($divisions);
            }
            $team->division = $divisions[$divisionIndex];
            $combinedData->push($team);
        }

        // Create series-based grouping for active teams only, ordered by division
        $activeTeams = $allCombinedData->where('Active', 'yes');
        
        // Get teams for each series and assign divisions, then sort by division order
        $series5Teams = $activeTeams->where('series', 'Series 5')->map(function($team) use ($allCombinedData, $divisions) {
            // Find the team's index in the original data to determine division
            $teamIndex = $allCombinedData->search(function($t) use ($team) {
                return $t->id === $team->id;
            });
            if ($teamIndex !== false) {
                $divIndex = floor($teamIndex / 5) % count($divisions);
                $team->division = $divisions[$divIndex];
            } else {
                $team->division = $divisions[0]; // Default to first division if not found
            }
            return $team;
        })->sortBy(function($team) use ($divisions) {
            $divisionOrder = array_flip($divisions);
            return $divisionOrder[$team->division] ?? 999;
        });

        $series4Teams = $activeTeams->where('series', 'Series 4')->map(function($team) use ($allCombinedData, $divisions) {
            $teamIndex = $allCombinedData->search(function($t) use ($team) {
                return $t->id === $team->id;
            });
            if ($teamIndex !== false) {
                $divIndex = floor($teamIndex / 5) % count($divisions);
                $team->division = $divisions[$divIndex];
            } else {
                $team->division = $divisions[0]; // Default to first division if not found
            }
            return $team;
        })->sortBy(function($team) use ($divisions) {
            $divisionOrder = array_flip($divisions);
            return $divisionOrder[$team->division] ?? 999;
        });

        // Fetch records where team_id = 0 and select line, home, away, and day columns
    $zeroTeamData = DB::table('nba4s')
    ->where('team_id', 0)
    ->select('line', 'home', 'away', 'day')
    ->where('game', 'today') // Additional condition on 'game yday/today'
    ->get();
    
    // dd($combinedData);
            
    return view('pages.nba4core', compact('combinedData', 'zeroTeamData', 'series5Teams', 'series4Teams'));
            // return view('pages.admin')->with('teams',$teams);
        }

        public function nba4corey(){
    
            $allCombinedData = DB::table('nba4s')
            ->join('teams', 'teams.id', '=', 'nba4s.team_id') // Join teams based on team_id
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
            ->select('teams.*', 'nba4s.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
            ->where('nba4s.game', 'yesterday') // Additional condition on 'game yday/today'
            ->orderBy('nba4s.id') // Order by Game_Number
            ->get(); 

            // Assign divisions to teams based on their order (every 5 teams = new division)
            $divisions = ['Atlantic', 'Central', 'Southeast', 'Northwest', 'Pacific', 'Southwest'];
            $combinedData = collect();
            $divisionIndex = 0;
            
            foreach ($allCombinedData as $index => $team) {
                if ($index > 0 && $index % 5 == 0) {
                    $divisionIndex = ($divisionIndex + 1) % count($divisions);
                }
                $team->division = $divisions[$divisionIndex];
                $combinedData->push($team);
            }
    
            // Create series-based grouping for active teams only, ordered by division
            $activeTeams = $allCombinedData->where('Active', 'yes');
            
            // Get teams for each series and assign divisions, then sort by division order
            $series5Teams = $activeTeams->where('series', 'Series 5')->map(function($team) use ($allCombinedData, $divisions) {
                // Find the team's index in the original data to determine division
                $teamIndex = $allCombinedData->search(function($t) use ($team) {
                    return $t->id === $team->id;
                });
                if ($teamIndex !== false) {
                    $divIndex = floor($teamIndex / 5) % count($divisions);
                    $team->division = $divisions[$divIndex];
                } else {
                    $team->division = $divisions[0]; // Default to first division if not found
                }
                return $team;
            })->sortBy(function($team) use ($divisions) {
                $divisionOrder = array_flip($divisions);
                return $divisionOrder[$team->division] ?? 999;
            });
    
            $series4Teams = $activeTeams->where('series', 'Series 4')->map(function($team) use ($allCombinedData, $divisions) {
                $teamIndex = $allCombinedData->search(function($t) use ($team) {
                    return $t->id === $team->id;
                });
                if ($teamIndex !== false) {
                    $divIndex = floor($teamIndex / 5) % count($divisions);
                    $team->division = $divisions[$divIndex];
                } else {
                    $team->division = $divisions[0]; // Default to first division if not found
                }
                return $team;
            })->sortBy(function($team) use ($divisions) {
                $divisionOrder = array_flip($divisions);
                return $divisionOrder[$team->division] ?? 999;
            });
    
            // Fetch records where team_id = 0 and select line, home, away, and day columns
            $zeroTeamData = DB::table('nba4s')
            ->where('team_id', 0)
            ->select('line', 'home', 'away', 'day')
            ->where('game', 'yesterday') // Additional condition on 'game yday/today'
            ->get();

           // Fetch records where team_id = -1 for totals row
           $total = DB::table('nba4s')
           ->where('team_id', -1)
           ->get();
        
        // dd($combinedData);
                
        return view('pages.nba4corey', compact('combinedData', 'zeroTeamData','total', 'series5Teams', 'series4Teams'));
                // return view('pages.admin')->with('teams',$teams);
            }

}
