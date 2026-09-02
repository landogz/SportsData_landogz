<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import the DB facade

class NFLmins extends Controller
{
    public function index(){


        $combinedData = DB::table('nflmins')
        ->join('teams', 'teams.id', '=', 'nflmins.team_id') // Join teams based on team_id
        ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
        ->select('teams.*', 'nflmins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
        // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        // ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->where('nflmins.hidden', 0) // 2 Mins admin: Hide takes a row off the board
        ->orderBy('nflmins.Game_Number') // Order by Game_Number
        ->get(); 



// dd($combinedData);
        return view('pages.nfl', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function index1(){
        $combinedData = DB::table('nflmins')
        ->join('teams', 'teams.id', '=', 'nflmins.team_id') // Join teams based on team_id
        ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
        ->select('teams.*', 'nflmins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
        // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        // ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->where('nflmins.hidden', 0) // 2 Mins admin: Hide takes a row off the board
        ->orderBy('nflmins.Game_Number') // Order by Game_Number
        ->get(); 

// dd($combinedData);
        return view('pages.nfly', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

     public function nfl2minsou(){
        $combinedData = DB::table('nflmins')
        ->join('teams', 'teams.id', '=', 'nflmins.team_id') // Join teams based on team_id
        ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
        ->select('teams.*', 'nflmins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
        // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        // ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->where('nflmins.hidden', 0) // 2 Mins admin: Hide takes a row off the board
        ->orderBy('nflmins.Game_Number') // Order by Game_Number
        ->get(); 

// dd($combinedData);
        return view('pages.nflsou', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

         public function nfl2minsou1(){
            $combinedData = DB::table('nflmins')
            ->join('teams', 'teams.id', '=', 'nflmins.team_id') // Join teams based on team_id
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
            ->select('teams.*', 'nflmins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
            // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
            // ->where('teams.league_id', 5) // Additional condition on 'league_id'
            ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
            ->where('nflmins.hidden', 0) // 2 Mins admin: Hide takes a row off the board
            ->orderBy('nflmins.Game_Number') // Order by Game_Number
            ->get(); 

// dd($combinedData);
        return view('pages.nflsouy', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function nfl4core(){
        // Get all teams data first to see what's available
        $allCombinedData = DB::table('nfl4s')
            ->join('teams', 'teams.id', '=', 'nfl4s.team_id')
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
            ->select('teams.*', 'nfl4s.*', 'teams_name.team_location', 'teams_name.team_nickname')
            ->where('nfl4s.game', 'today')
            ->get();

        // Define NFL divisions and their teams using the full team names from admin page
        $nflDivisions = [
            'NFC East' => ['Dallas', 'NY Giants', 'Philadelphia', 'Washington'],
            'NFC North' => ['Chicago', 'Detroit', 'Green Bay', 'Minnesota'],
            'NFC South' => ['Atlanta', 'Carolina', 'New Orleans', 'Tampa Bay'],
            'NFC West' => ['Arizona', 'LA Rams', 'San Francisco', 'Seattle'],
            'AFC East' => ['Buffalo', 'Miami', 'New England', 'NY Jets'],
            'AFC North' => ['Baltimore', 'Cincinnati', 'Cleveland', 'Pittsburgh'],
            'AFC South' => ['Houston', 'Indianapolis', 'Jacksonville', 'Tennessee'],
            'AFC West' => ['Denver', 'Kansas City', 'LA Chargers', 'Las Vegas']
        ];

        // Create a mapping from full team names to team nicknames
        $teamNameMapping = [
            'Dallas' => 'Cowboys',
            'NY Giants' => 'Giants',
            'Philadelphia' => 'Eagles',
            'Washington' => 'Commanders',
            'Chicago' => 'Bears',
            'Detroit' => 'Lions',
            'Green Bay' => 'Packers',
            'Minnesota' => 'Vikings',
            'Atlanta' => 'Falcons',
            'Carolina' => 'Panthers',
            'New Orleans' => 'Saints',
            'Tampa Bay' => 'Buccaneers',
            'Arizona' => 'Cardinals',
            'LA Rams' => 'Rams',
            'San Francisco' => '49ers',
            'Seattle' => 'Seahawks',
            'Buffalo' => 'Bills',
            'Miami' => 'Dolphins',
            'New England' => 'Patriots',
            'NY Jets' => 'Jets',
            'Baltimore' => 'Ravens',
            'Cincinnati' => 'Bengals',
            'Cleveland' => 'Browns',
            'Pittsburgh' => 'Steelers',
            'Houston' => 'Texans',
            'Indianapolis' => 'Colts',
            'Jacksonville' => 'Jaguars',
            'Tennessee' => 'Titans',
            'Denver' => 'Broncos',
            'Kansas City' => 'Chiefs',
            'LA Chargers' => 'Los Angeles Chargers',
            'Las Vegas' => 'Las Vegas Raiders'
        ];

        // Arrange teams in the same order as /nfl4 admin
        $combinedData = collect();
        foreach ($nflDivisions as $division => $teamNames) {
            foreach ($teamNames as $fullTeamName) {
                $teamNickname = $teamNameMapping[$fullTeamName] ?? $fullTeamName;
              
                // Find teams by nickname
                $teams = $allCombinedData->filter(function($team) use ($teamNickname) {
                    return strtolower($team->team_nickname) === strtolower($teamNickname);
                });
                
                foreach ($teams as $team) {
                    $team->division = $division;
                    $team->full_team_name = $fullTeamName; // Add full team name for display
                    $combinedData->push($team);
                }
            }
        }

        

        // If no data found with the division logic, just return all data
        if ($combinedData->isEmpty()) {
            $combinedData = $allCombinedData;
        }

        // Create series-based grouping for active teams only, ordered by division
        $activeTeams = $allCombinedData->where('Active', 'yes');
        
        // Get teams for each series and sort by their original division order
        $series5Teams = $activeTeams->where('series', 'Series 5')->sortBy(function($team) {
            // Sort by division order (NFC East, NFC North, etc.)
            $divisionOrder = [
                'NFC East' => 1,
                'NFC North' => 2,
                'NFC South' => 3,
                'NFC West' => 4,
                'AFC East' => 5,
                'AFC North' => 6,
                'AFC South' => 7,
                'AFC West' => 8
            ];
            return $divisionOrder[$team->division] ?? 999;
        });

        $series4Teams = $activeTeams->where('series', 'Series 4')->sortBy(function($team) {
            $divisionOrder = [
                'NFC East' => 1,
                'NFC North' => 2,
                'NFC South' => 3,
                'NFC West' => 4,
                'AFC East' => 5,
                'AFC North' => 6,
                'AFC South' => 7,
                'AFC West' => 8
            ];
            return $divisionOrder[$team->division] ?? 999;
        });

        $sleeperCellTeams = $activeTeams->where('series', 'Sleeper Cell')->sortBy(function($team) {
            $divisionOrder = [
                'NFC East' => 1,
                'NFC North' => 2,
                'NFC South' => 3,
                'NFC West' => 4,
                'AFC East' => 5,
                'AFC North' => 6,
                'AFC South' => 7,
                'AFC West' => 8
            ];
            return $divisionOrder[$team->division] ?? 999;
        });

        // Get zero team data for header
        $zeroTeamData = DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', 'today')
            ->get();

            
        return view('pages.nfl4core', compact('combinedData', 'zeroTeamData', 'series5Teams', 'series4Teams', 'sleeperCellTeams'));
    }

    public function nfl4corey(){
        // Get all teams data first to see what's available
        $allCombinedData = DB::table('nfl4s')
            ->join('teams', 'teams.id', '=', 'nfl4s.team_id')
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
            ->select('teams.*', 'nfl4s.*', 'teams_name.team_location', 'teams_name.team_nickname')
            ->where('nfl4s.game', 'yesterday')
            ->get();

        // Define NFL divisions and their teams using the full team names from admin page
        $nflDivisions = [
            'NFC East' => ['Dallas', 'NY Giants', 'Philadelphia', 'Washington'],
            'NFC North' => ['Chicago', 'Detroit', 'Green Bay', 'Minnesota'],
            'NFC South' => ['Atlanta', 'Carolina', 'New Orleans', 'Tampa Bay'],
            'NFC West' => ['Arizona', 'LA Rams', 'San Francisco', 'Seattle'],
            'AFC East' => ['Buffalo', 'Miami', 'New England', 'NY Jets'],
            'AFC North' => ['Baltimore', 'Cincinnati', 'Cleveland', 'Pittsburgh'],
            'AFC South' => ['Houston', 'Indianapolis', 'Jacksonville', 'Tennessee'],
            'AFC West' => ['Denver', 'Kansas City', 'LA Chargers', 'Las Vegas']
        ];

        // Create a mapping from full team names to team nicknames
        $teamNameMapping = [
            'Dallas' => 'Cowboys',
            'NY Giants' => 'Giants',
            'Philadelphia' => 'Eagles',
            'Washington' => 'Commanders',
            'Chicago' => 'Bears',
            'Detroit' => 'Lions',
            'Green Bay' => 'Packers',
            'Minnesota' => 'Vikings',
            'Atlanta' => 'Falcons',
            'Carolina' => 'Panthers',
            'New Orleans' => 'Saints',
            'Tampa Bay' => 'Buccaneers',
            'Arizona' => 'Cardinals',
            'LA Rams' => 'Rams',
            'San Francisco' => '49ers',
            'Seattle' => 'Seahawks',
            'Buffalo' => 'Bills',
            'Miami' => 'Dolphins',
            'New England' => 'Patriots',
            'NY Jets' => 'Jets',
            'Baltimore' => 'Ravens',
            'Cincinnati' => 'Bengals',
            'Cleveland' => 'Browns',
            'Pittsburgh' => 'Steelers',
            'Houston' => 'Texans',
            'Indianapolis' => 'Colts',
            'Jacksonville' => 'Jaguars',
            'Tennessee' => 'Titans',
            'Denver' => 'Broncos',
            'Kansas City' => 'Chiefs',
            'LA Chargers' => 'Chargers',
            'Las Vegas' => 'Raiders'
        ];

        // Arrange teams in the same order as /nfl4 admin
        $combinedData = collect();
        foreach ($nflDivisions as $division => $teamNames) {
            foreach ($teamNames as $fullTeamName) {
                $teamNickname = $teamNameMapping[$fullTeamName] ?? $fullTeamName;
                
                // Find teams by nickname
                $teams = $allCombinedData->filter(function($team) use ($teamNickname) {
                    return strtolower($team->team_nickname) === strtolower($teamNickname);
                });
                
                foreach ($teams as $team) {
                    $team->division = $division;
                    $team->full_team_name = $fullTeamName; // Add full team name for display
                    $combinedData->push($team);
                }
            }
        }

        // If no data found with the division logic, just return all data
        if ($combinedData->isEmpty()) {
            $combinedData = $allCombinedData;
        }

        // Create series-based grouping for active teams only, ordered by division
        $activeTeams = $allCombinedData->where('Active', 'yes');
        
        // Get teams for each series and sort by their original division order
        $series5Teams = $activeTeams->where('series', 'Series 5')->sortBy(function($team) {
            // Sort by division order (NFC East, NFC North, etc.)
            $divisionOrder = [
                'NFC East' => 1,
                'NFC North' => 2,
                'NFC South' => 3,
                'NFC West' => 4,
                'AFC East' => 5,
                'AFC North' => 6,
                'AFC South' => 7,
                'AFC West' => 8
            ];
            return $divisionOrder[$team->division] ?? 999;
        });

        $series4Teams = $activeTeams->where('series', 'Series 4')->sortBy(function($team) {
            $divisionOrder = [
                'NFC East' => 1,
                'NFC North' => 2,
                'NFC South' => 3,
                'NFC West' => 4,
                'AFC East' => 5,
                'AFC North' => 6,
                'AFC South' => 7,
                'AFC West' => 8
            ];
            return $divisionOrder[$team->division] ?? 999;
        });

        $sleeperCellTeams = $activeTeams->where('series', 'Sleeper Cell')->sortBy(function($team) {
            $divisionOrder = [
                'NFC East' => 1,
                'NFC North' => 2,
                'NFC South' => 3,
                'NFC West' => 4,
                'AFC East' => 5,
                'AFC North' => 6,
                'AFC South' => 7,
                'AFC West' => 8
            ];
            return $divisionOrder[$team->division] ?? 999;
        });

        // Get zero team data for header
        $zeroTeamData = DB::table('nfl4s')
            ->where('team_id', 0)
            ->where('game', 'yesterday')
            ->get();

        // Get total data
        $total = DB::table('nfl4s')
            ->where('team_id', -1)
            ->where('game', 'yesterday')
            ->get();

        return view('pages.nfl4corey', compact('combinedData', 'zeroTeamData', 'total', 'series5Teams', 'series4Teams', 'sleeperCellTeams'));
    }
}
