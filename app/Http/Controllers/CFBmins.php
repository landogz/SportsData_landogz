<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import the DB facade

class CFBmins extends Controller
{
     public function index(){
//         $combinedData = DB::table('teams')
//     ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
//     ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
//   //  ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
//    // ->where('teams.league_id', 1) // Additional condition on 'league_id'
//         ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
//     ->get();

    $combinedData = DB::table('cfbmins')
    ->join('teams', 'teams.id', '=', 'cfbmins.team_id') // Join teams based on team_id
    ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
    ->select('teams.*', 'cfbmins.*', 'teams_name.team_location', 'teams_name.team_nickname', 'teams_name.team_name_mobile') // Select all columns from both tables plus specific columns from teams_name
    // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 5) // Additional condition on 'league_id'
    ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
    ->orderBy('cfbmins.Game_Number') // Order by Game_Number
    ->get(); 

// dd($combinedData);
        return view('pages.cfb', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function index1(){
        $combinedData = DB::table('cfbmins')
        ->join('teams', 'teams.id', '=', 'cfbmins.team_id') // Join teams based on team_id
        ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
        ->select('teams.*', 'cfbmins.*', 'teams_name.team_location', 'teams_name.team_nickname', 'teams_name.team_name_mobile') // Select all columns from both tables plus specific columns from teams_name
        // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        // ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.Game_Number') // Order by Game_Number
        ->get(); 

// dd($combinedData);
        return view('pages.cfby', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

     public function cfb2minsou(){
        $combinedData = DB::table('cfbmins')
    ->join('teams', 'teams.id', '=', 'cfbmins.team_id') // Join teams based on team_id
    ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
    ->select('teams.*', 'cfbmins.*', 'teams_name.team_location', 'teams_name.team_nickname', 'teams_name.team_name_mobile') // Select all columns from both tables plus specific columns from teams_name
    // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
    // ->where('teams.league_id', 5) // Additional condition on 'league_id'
    ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
    ->orderBy('cfbmins.Game_Number') // Order by Game_Number
    ->get(); 

// dd($combinedData);
        return view('pages.cfbsou', compact('combinedData'));
        // return view('pages.admin')->with('teams',$teams);
    }

          public function cfb2minsou1(){
             $combinedData = DB::table('cfbmins')
             ->join('teams', 'teams.id', '=', 'cfbmins.team_id') // Join teams based on team_id
             ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
             ->select('teams.*', 'cfbmins.*', 'teams_name.team_location', 'teams_name.team_nickname', 'teams_name.team_name_mobile') // Select all columns from both tables plus specific columns from teams_name
             // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
             // ->where('teams.league_id', 5) // Additional condition on 'league_id'
             ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
             ->orderBy('cfbmins.Game_Number') // Order by Game_Number
             ->get(); 

// dd($combinedData);
         return view('pages.cfbsouy', compact('combinedData'));
         // return view('pages.admin')->with('teams',$teams);
     }








    public function index_CBB(){
        
            $combinedData = DB::table('cbbmins')
            ->join('teams', 'teams.id', '=', 'cbbmins.team_id') // Join teams based on team_id
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
            ->select('teams.*', 'cbbmins.*', 'teams_name.team_location', 'teams_name.team_nickname', 'teams_name.team_name_mobile') // Select all columns from both tables plus specific columns from teams_name
            // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
            // ->where('teams.league_id', 5) // Additional condition on 'league_id'
            ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
            ->orderBy('cbbmins.Game_Number') // Order by Game_Number
            ->get(); 
        
        // dd($combinedData);
                return view('pages.cbb', compact('combinedData'));
                // return view('pages.admin')->with('teams',$teams);
            }
        
            public function index1_CBB(){
                $combinedData = DB::table('cbbmins')
                ->join('teams', 'teams.id', '=', 'cbbmins.team_id') // Join teams based on team_id
                ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
                ->select('teams.*', 'cbbmins.*', 'teams_name.team_location', 'teams_name.team_nickname', 'teams_name.team_name_mobile') // Select all columns from both tables plus specific columns from teams_name
                // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
                // ->where('teams.league_id', 5) // Additional condition on 'league_id'
                ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
                ->orderBy('cbbmins.Game_Number') // Order by Game_Number
                ->get(); 
        
        // dd($combinedData);
                return view('pages.cbby', compact('combinedData'));
                // return view('pages.admin')->with('teams',$teams);
            }
        
             public function cbb2minsou(){
                $combinedData = DB::table('cbbmins')
            ->join('teams', 'teams.id', '=', 'cbbmins.team_id') // Join teams based on team_id
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
            ->select('teams.*', 'cbbmins.*', 'teams_name.team_location', 'teams_name.team_nickname', 'teams_name.team_name_mobile') // Select all columns from both tables plus specific columns from teams_name
            // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
            // ->where('teams.league_id', 5) // Additional condition on 'league_id'
            ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
            ->orderBy('cbbmins.Game_Number') // Order by Game_Number
            ->get(); 
        
        // dd($combinedData);
                return view('pages.cbbsou', compact('combinedData'));
                // return view('pages.admin')->with('teams',$teams);
            }
        
                 public function cbb2minsou1(){
                    $combinedData = DB::table('cbbmins')
                    ->join('teams', 'teams.id', '=', 'cbbmins.team_id') // Join teams based on team_id
                    ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
                    ->select('teams.*', 'cbbmins.*', 'teams_name.team_location', 'teams_name.team_nickname', 'teams_name.team_name_mobile') // Select all columns from both tables plus specific columns from teams_name
                    // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
                    // ->where('teams.league_id', 5) // Additional condition on 'league_id'
                    ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
                    ->orderBy('cbbmins.Game_Number') // Order by Game_Number
                    ->get(); 
        
        // dd($combinedData);
                return view('pages.cbbsouy', compact('combinedData'));
                // return view('pages.admin')->with('teams',$teams);
            }

    public function cfb4core(){
        // Define CFB team groupings with team IDs as specified
        $cfbTeamGroupings = [
            'Teams Ranked 1-4' => [49, 57, 107, 56], // Texas, Penn St, Georgia, Ohio St
            'Teams Ranked 5-8' => [35, 117, 65, 137], // Clemson, LSU, Miami Fl, Notre Dame
            'Teams Ranked 9-12' => [116, 97, 111, 50], // Alabama, Oregon, S Carolina, Texas AM
            'Teams Ranked 13-18' => [133, 108, 43, 59, 121, 64], // Smu, Florida, Kansas St, Michigan, BYU, Illinois
            'Teams Ranked 19-24' => [58, 45, 48, 113, 104, 99], // Iowa, Missouri, Oklahoma, Auburn, USC, Arizona St
            'Teams Ranked 25-30' => [4580, 60, 53, 550, 77, 37] // OLE MISS REBELS, INDIANA HOOSIERS, TEXAS TECH RED RAIDERS, UNLV REBELS, MEMPHIS TIGERS, GEORGIA TECH BEES
        ];

        // Create a flat list of all team IDs from the groupings
        $allGroupedTeamIds = [];
        foreach ($cfbTeamGroupings as $group => $teamIds) {
            foreach ($teamIds as $teamId) {
                $allGroupedTeamIds[] = $teamId;
            }
        }

        // Get all teams data filtered by team IDs
        $allCombinedData = DB::table('cfb4s')
            ->join('teams', 'teams.team_id', '=', 'cfb4s.team_id')
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
            ->select('teams.*', 'cfb4s.*', 'teams_name.team_location', 'teams_name.team_nickname')
            ->where('cfb4s.game', 'today')
            ->whereIn('cfb4s.team_id', $allGroupedTeamIds)
            ->get();

        // Ensure all teams have conference property set
        $allCombinedData->each(function($team) use ($cfbTeamGroupings) {
            foreach ($cfbTeamGroupings as $groupName => $teamIds) {
                if (in_array($team->team_id, $teamIds)) {
                    $team->conference = $groupName;
                    break;
                }
            }
        });

        // Arrange teams in the same order as /cfb4 admin
        $combinedData = collect();
        foreach ($cfbTeamGroupings as $groupName => $teamIds) {
            foreach ($teamIds as $teamId) {
                // Find team by team_id
                $team = $allCombinedData->where('team_id', $teamId)->first();
                
                if ($team) {
                    $team->conference = $groupName; // Use groupName as conference for display
                    $combinedData->push($team);
                }
            }
        }

        // Create series-based grouping for active teams only, ordered by team ranking
        $activeTeams = $allCombinedData->where('Active', 'yes');
        
        // Get teams for each series and sort by their original conference order
        $series5Teams = $activeTeams->where('series', 'Series 5')->sortBy(function($team) {
            // Sort by conference order (Teams Ranked 1-4, 5-8, 9-12, etc.)
            $conferenceOrder = [
                'Teams Ranked 1-4' => 1,
                'Teams Ranked 5-8' => 2, 
                'Teams Ranked 9-12' => 3,
                'Teams Ranked 13-18' => 4,
                'Teams Ranked 19-24' => 5,
                'Teams Ranked 25-30' => 6
            ];
            return $conferenceOrder[$team->conference] ?? 999;
        });
        
        $series4Teams = $activeTeams->where('series', 'Series 4')->sortBy(function($team) {
            $conferenceOrder = [
                'Teams Ranked 1-4' => 1,
                'Teams Ranked 5-8' => 2, 
                'Teams Ranked 9-12' => 3,
                'Teams Ranked 13-18' => 4,
                'Teams Ranked 19-24' => 5,
                'Teams Ranked 25-30' => 6
            ];
            return $conferenceOrder[$team->conference] ?? 999;
        });
        
        $sleeperCellTeams = $activeTeams->where('series', 'Sleeper Cell')->sortBy(function($team) {
            $conferenceOrder = [
                'Teams Ranked 1-4' => 1,
                'Teams Ranked 5-8' => 2, 
                'Teams Ranked 9-12' => 3,
                'Teams Ranked 13-18' => 4,
                'Teams Ranked 19-24' => 5,
                'Teams Ranked 25-30' => 6
            ];
            return $conferenceOrder[$team->conference] ?? 999;
        });

        // Get zero team data for header
        $zeroTeamData = DB::table('cfb4s')
            ->where('team_id', 0)
            ->where('game', 'today')
            ->get();

        return view('pages.cfb4core', compact('combinedData', 'zeroTeamData', 'series5Teams', 'series4Teams', 'sleeperCellTeams'));
    }

    public function cfb4corey(){
        // Define CFB team groupings with team IDs as specified
        $cfbTeamGroupings = [
            'Teams Ranked 1-4' => [49, 57, 107, 56], // Texas, Penn St, Georgia, Ohio St
            'Teams Ranked 5-8' => [35, 117, 65, 137], // Clemson, LSU, Miami Fl, Notre Dame
            'Teams Ranked 9-12' => [116, 97, 111, 50], // Alabama, Oregon, S Carolina, Texas AM
            'Teams Ranked 13-18' => [133, 108, 43, 59, 121, 64], // Smu, Florida, Kansas St, Michigan, BYU, Illinois
            'Teams Ranked 19-24' => [58, 45, 48, 113, 104, 99], // Iowa, Missouri, Oklahoma, Auburn, USC, Arizona St
            'Teams Ranked 25-30' => [4580, 60, 53, 550, 77, 37] // OLE MISS REBELS, INDIANA HOOSIERS, TEXAS TECH RED RAIDERS, UNLV REBELS, MEMPHIS TIGERS, GEORGIA TECH BEES
        ];

        // Create a flat list of all team IDs from the groupings
        $allGroupedTeamIds = [];
        foreach ($cfbTeamGroupings as $group => $teamIds) {
            foreach ($teamIds as $teamId) {
                $allGroupedTeamIds[] = $teamId;
            }
        }

        // Get all teams data filtered by team IDs
        $allCombinedData = DB::table('cfb4s')
            ->join('teams', 'teams.team_id', '=', 'cfb4s.team_id')
            ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
            ->select('teams.*', 'cfb4s.*', 'teams_name.team_location', 'teams_name.team_nickname')
            ->where('cfb4s.game', 'yesterday')
            ->whereIn('cfb4s.team_id', $allGroupedTeamIds)
            ->get();

        // Ensure all teams have conference property set
        $allCombinedData->each(function($team) use ($cfbTeamGroupings) {
            foreach ($cfbTeamGroupings as $groupName => $teamIds) {
                if (in_array($team->team_id, $teamIds)) {
                    $team->conference = $groupName;
                    break;
                }
            }
        });

        // Arrange teams in the same order as /cfb4 admin
        $combinedData = collect();
        foreach ($cfbTeamGroupings as $groupName => $teamIds) {
            foreach ($teamIds as $teamId) {
                // Find team by team_id
                $team = $allCombinedData->where('team_id', $teamId)->first();
                
                if ($team) {
                    $team->conference = $groupName; // Use groupName as conference for display
                    $combinedData->push($team);
                }
            }
        }

        // Create series-based grouping for active teams only, ordered by team ranking
        $activeTeams = $allCombinedData->where('Active', 'yes');
        
        // Get teams for each series and sort by their original conference order
        $series5Teams = $activeTeams->where('series', 'Series 5')->sortBy(function($team) {
            // Sort by conference order (Teams Ranked 1-4, 5-8, 9-12, etc.)
            $conferenceOrder = [
                'Teams Ranked 1-4' => 1,
                'Teams Ranked 5-8' => 2, 
                'Teams Ranked 9-12' => 3,
                'Teams Ranked 13-18' => 4,
                'Teams Ranked 19-24' => 5,
                'Teams Ranked 25-30' => 6
            ];
            return $conferenceOrder[$team->conference] ?? 999;
        });
        
        $series4Teams = $activeTeams->where('series', 'Series 4')->sortBy(function($team) {
            $conferenceOrder = [
                'Teams Ranked 1-4' => 1,
                'Teams Ranked 5-8' => 2, 
                'Teams Ranked 9-12' => 3,
                'Teams Ranked 13-18' => 4,
                'Teams Ranked 19-24' => 5,
                'Teams Ranked 25-30' => 6
            ];
            return $conferenceOrder[$team->conference] ?? 999;
        });
        
        $sleeperCellTeams = $activeTeams->where('series', 'Sleeper Cell')->sortBy(function($team) {
            $conferenceOrder = [
                'Teams Ranked 1-4' => 1,
                'Teams Ranked 5-8' => 2, 
                'Teams Ranked 9-12' => 3,
                'Teams Ranked 13-18' => 4,
                'Teams Ranked 19-24' => 5,
                'Teams Ranked 25-30' => 6
            ];
            return $conferenceOrder[$team->conference] ?? 999;
        });

        // Get zero team data for header
        $zeroTeamData = DB::table('cfb4s')
            ->where('team_id', 0)
            ->where('game', 'yesterday')
            ->get();

        return view('pages.cfb4corey', compact('combinedData', 'zeroTeamData', 'series5Teams', 'series4Teams', 'sleeperCellTeams'));
    }

}
