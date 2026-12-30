<?php

namespace App\Http\Controllers;

use App\Services\CfbPlayoffs2026\CfbTop24Service;
use Illuminate\Http\Request;
use App\Models\nbamins;
use App\Models\nflmins;
use App\Models\cfbmins;
use App\Models\Cbbmin;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Illuminate\Support\Facades\Log; // Import the Log facade

class AdminController extends Controller
{
      public function index(){
          // Use the 'teams' database connection
         $teamsData = DB::table('teams')
            ->where('sport_id', 2)
            ->where('league_id', 3)
            ->get();

        // Process $teamsData as needed

        return view('pages.admin', compact('teamsData'));
        // return view('pages.admin')->with('teams',$teams);
    }

    public function nba4(){
         // Perform the INNER JOIN between nba4 and teams based on team_id and id
         $teamsWithNba4 = DB::table('nba4s')
         ->join('teams', 'nba4s.team_id', '=', 'teams.id')
         ->where('teams.league_id', 3)
         ->select('nba4s.id as nba4s_id', 'nba4s.team_id', 'nba4s.Active', 'nba4s.line', 'nba4s.home', 'nba4s.away', 'nba4s.day', 'nba4s.favs', 'nba4s.dogs', 'nba4s.foe', 'nba4s.foe_play', 'nba4s.series', 'nba4s.status', 'nba4s.dup_line', 'nba4s.game', 'nba4s.Gtendy', 'nba4s.GData', 'nba4s.BoxesData', 'nba4s.RushingStats', 'nba4s.DaysOfWeek', 'nba4s.scheduled_games', 'nba4s.nextSingleGame', 'nba4s.scheduled_nextgames', 'teams.team_name', 'teams.logo', 'teams.id') // Select specific columns to avoid conflicts
         ->where('nba4s.game', 'today') // Additional condition on 'game yday/today'
         ->get();

         // Perform the INNER JOIN between nba4 and teams based on team_id and id
         $teamsWithNba4_yesterday = DB::table('nba4s')
          ->join('teams', 'nba4s.team_id', '=', 'teams.id')
          ->where('teams.league_id', 3)
          ->select('nba4s.id as nba4s_id', 'nba4s.team_id', 'nba4s.Active', 'nba4s.line', 'nba4s.home', 'nba4s.away', 'nba4s.day', 'nba4s.favs', 'nba4s.dogs', 'nba4s.foe', 'nba4s.foe_play', 'nba4s.series', 'nba4s.status', 'nba4s.dup_line', 'nba4s.game', 'nba4s.Gtendy', 'nba4s.GData', 'nba4s.BoxesData', 'nba4s.RushingStats', 'nba4s.DaysOfWeek', 'nba4s.scheduled_games', 'nba4s.nextSingleGame', 'nba4s.scheduled_nextgames', 'teams.team_name', 'teams.logo', 'teams.id') // Select specific columns to avoid conflicts
         ->where('nba4s.game', 'yesterday') // Additional condition on 'game yday/today'
         ->get();

         // Get all teams for Play On / FOE dropdown (filter by NBA team name fragments)
         $nbaTeamIds = [
             314, 311, 313, 316, 323, 322, 324, 318, 319, 320, 321,
             2884, 317, 315, 332, 328, 3877, 333, 330, 338, 339,
             337, 336, 334, 327, 326, 331, 325, 329,312,
         ];

         $allTeamsWithNba4 = DB::table('teams')
             ->where('league_id', 3)
             ->where('sport_id', 2)
             ->whereIn('team_id', $nbaTeamIds)
             ->select('id', 'team_id', 'team_name', 'logo')
             ->orderBy('team_name', 'asc')
             ->get();

          // Perform the INNER JOIN between nba4 and teams based on team_id and id
          $total = DB::table('nba4s')
          ->where('nba4s.team_id', '-1') // Additional condition on 'game yday/today'
          ->get();

// dd( $teamsWithNba4);
     return view('auth.admin.nba4', compact('teamsWithNba4','total', 'allTeamsWithNba4'), compact('teamsWithNba4_yesterday'));
  }

    public function cbb4(){
         // Perform the INNER JOIN between cbb4s and teams based on team_id and id
         $teamsWithCbb4 = DB::table('cbb4s')
         ->join('teams', 'cbb4s.team_id', '=', 'teams.id')
         ->select('cbb4s.id as cbb4s_id', 'cbb4s.team_id', 'cbb4s.Active', 'cbb4s.line', 'cbb4s.home', 'cbb4s.away', 'cbb4s.day', 'cbb4s.favs', 'cbb4s.dogs', 'cbb4s.foe', 'cbb4s.foe_play', 'cbb4s.series', 'cbb4s.status', 'cbb4s.dup_line', 'cbb4s.game', 'cbb4s.Gtendy', 'cbb4s.GData', 'cbb4s.BoxesData', 'cbb4s.RushingStats', 'cbb4s.DaysOfWeek', 'cbb4s.scheduled_games', 'cbb4s.nextSingleGame', 'cbb4s.scheduled_nextgames', 'teams.team_name', 'teams.logo', 'teams.id') // Select specific columns to avoid conflicts
         ->where('cbb4s.game', 'today') // Additional condition on 'game yday/today'
         ->get();

          // Perform the INNER JOIN between cbb4s and teams based on team_id and id
          $teamsWithCbb4_yesterday = DB::table('cbb4s')
          ->join('teams', 'cbb4s.team_id', '=', 'teams.id')
          ->select('cbb4s.id as cbb4s_id', 'cbb4s.team_id', 'cbb4s.Active', 'cbb4s.line', 'cbb4s.home', 'cbb4s.away', 'cbb4s.day', 'cbb4s.favs', 'cbb4s.dogs', 'cbb4s.foe', 'cbb4s.foe_play', 'cbb4s.series', 'cbb4s.status', 'cbb4s.dup_line', 'cbb4s.game', 'cbb4s.Gtendy', 'cbb4s.GData', 'cbb4s.BoxesData', 'cbb4s.RushingStats', 'cbb4s.DaysOfWeek', 'cbb4s.scheduled_games', 'cbb4s.nextSingleGame', 'cbb4s.scheduled_nextgames', 'teams.team_name', 'teams.logo', 'teams.id') // Select specific columns to avoid conflicts
          ->where('cbb4s.game', 'yesterday') // Additional condition on 'game yday/today'
          ->get();

          // Get all teams for Play On dropdown (CBB teams - league_id = 4, sport_id = 2)
          $allTeamsWithCbb4 = DB::table('teams')
              ->where('league_id', 4)
              ->where('sport_id', 2)
              ->select('id', 'team_id', 'team_name', 'logo')
              ->orderBy('team_name', 'asc')
              ->get();

          // Perform the INNER JOIN between cbb4s and teams based on team_id and id
          $total = DB::table('cbb4s')
          ->where('cbb4s.team_id', '-1') // Additional condition on 'game yday/today'
          ->get();

// dd( $teamsWithCbb4);
     return view('auth.admin.cbb4', compact('teamsWithCbb4','total', 'allTeamsWithCbb4'), compact('teamsWithCbb4_yesterday'));
  }
  private function curl_get_request($url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }
    private function parsePeriodSummary($periodSummary)
    {
        $summary = [];
    
        // Check if $periodSummary exists and is iterable
        if (isset($periodSummary) && $periodSummary->period) {
            foreach ($periodSummary->period as $period) {
                $scores = [];
                if (isset($period->score)) {
                    foreach ($period->score as $score) {
                        $scores[] = [
                            'rot' => (int) $score['rot'],
                            'value' => (int) $score['value'],
                        ];
                    }
                }
    
                $summary[] = [
                    'name' => (string) $period['name'],
                    'description' => (string) $period['description'],
                    'time' => (string) $period['time'],
                    'period_id' => (string) $period['period_id'],
                    'scores' => $scores,
                ];
            }
        }
    
        return $summary;
    }
    
  public function getSportsScores($sport = null, $event_id = null)
  {
 
    $donbest_url = 'http://xml.donbest.com/v2/';
    $token = 'H!T-u8!J5hC-I!!i';
    

    $score_xml = $this->curl_get_request($donbest_url . 'score/?token=' . $token);
    $Newscore_xml = simplexml_load_string($score_xml);
   
   foreach ($Newscore_xml->event as $event) {
        // Prepare data for insertion
        $eventData = [
            'event_id' => (int) $event['id'],
            'league_id' => (int) $event['league_id'],
            'away_rot' => (int) $event['away_rot'],
            'home_rot' => (int) $event['home_rot'],
            'away_score' => (int) $event->current_score['away_score'],
            'home_score' => (int) $event->current_score['home_score'],
            'description' => (string) $event->current_score['description'],
            'time' => (string) $event->current_score['time'],
            'period' => (string) $event->current_score['period'],
            'period_id' => (string) $event->current_score['period_id'],
            'away_score_ext' => (string) $event->current_score['away_score_ext'],
            'home_score_ext' => (string) $event->current_score['home_score_ext'],
            'period_summary' => json_encode($this->parsePeriodSummary($event->period_summary)),
            'created_at' => now(),
        ];
    }
        

      return json_decode($get_sport_score->getBody());
  }

  public function nba4clear(Request $request)
  {
      // Validate the incoming request
      $validated = $request->validate([
          'id' => 'required|string', // Ensure id is provided and is a string
      ]);
  
      // Check if the request_id is "alldata"
      if ($validated['id'] === 'alldata') {
          // Update records where game is 'today' and team_id is not 0
          DB::table('nba4s')
              ->where('game', 'today')
              ->where('team_id', '!=', 0)
              ->where('team_id', '!=', -1)
              ->update([
                  'line' => null,
                  'home' => null,
                  'away' => null,
                  'day' => null,
                  'favs' => null,
                  'dogs' => null,
                  'dup_line' => null,
                  'foe' => null,
                  'foe_play' => null,
                  'series' => null,
                  'status' => null,
                  'Active' => 'no',
              ]);
  
          // Return a success response for clearing data with game = 'today' and team_id != 0
          return response()->json(['success' => true, 'message' => 'Data cleared successfully for game = today and team_id != 0']);
      }
  
      // For other cases, where specific team data needs to be cleared
      $team = DB::table('nba4s')
          ->where('team_id', $validated['id'])
          ->where('game', 'today')
          ->first();
  
      if ($team) {
          // Update the specific team record to clear data
          DB::table('nba4s')
              ->where('team_id', $validated['id'])
              ->where('game', 'today')
              ->update([
                  'line' => null,
                  'home' => null,
                  'away' => null,
                  'day' => null,
                  'favs' => null,
                  'dogs' => null,
                  'dup_line' => null,
                  'foe' => null,
                  'foe_play' => null,
                  'series' => null,
                  'status' => null,
              ]);
  
          // Return a success response for clearing the team data
          return response()->json(['success' => true, 'message' => 'Team data cleared successfully']);
      }
  
      // Return an error if the team does not exist
      return response()->json(['success' => false, 'message' => 'Team not found or game is not today']);
  }
  

public function setyesterday_nba4(Request $request)
{
    // Validate the incoming request, ensuring the action is legitimate
    $validated = $request->validate([
        '_token' => 'required',  // Ensure CSRF token is valid
    ]);

    // Step 1: Delete all existing records where 'game' column is 'yesterday'
    $deleted = DB::table('nba4s')
        ->where('game', 'yesterday')
        ->delete();

    // Step 2: Update all records and set the 'game' column to 'yesterday' for the old data
    $updated = DB::table('nba4s')
        ->where('team_id', '!=', -1) // Ensure team_id = -1 is not updated
        ->update([
            'game' => 'yesterday',  // Set the game column to 'yesterday' for all records
        ]);

    // Step 3: Copy existing records (NBA teams only, or team_id 0 for settings) and reset their attributes
    $copied = DB::table('nba4s')
        ->leftJoin('teams', 'nba4s.team_id', '=', 'teams.id')
        ->where('nba4s.team_id', '!=', -1)
        ->where(function ($q) {
            $q->where('nba4s.team_id', 0)->orWhere('teams.league_id', 3);
        })
        ->select('nba4s.*')
        ->get()
        ->each(function ($record) {
            // Copy all existing columns from the original record
            $newData = (array) $record;

            // Ensure we create a fresh record
            unset($newData['id']);

            // Set the game column to 'today' for the new record
            $newData['game'] = 'today';

            // Insert a new record with the copied data
            DB::table('nba4s')->insert($newData);
        });

    // Check if the update and copy were successful
    if ($updated && $copied) {
        return response()->json(['success' => true, 'message' => 'All game dates updated to yesterday, and new records created']);
    } else {
        return response()->json(['success' => false, 'message' => 'No records were updated or copied']);
    }
}


public function nba4update(Request $request)
{
    // Validate the incoming request
    $validated = $request->validate([
        'id' => 'required', // Just require the id to be present
        'column' => 'required|string', // Ensure column name is provided
        'value' => 'nullable',  // Allow null/empty values
    ]);

    // Whatever branch below does the write, this cell is Marc's from now on.
    // The scheduled commands record the columns they wrote in nba4s.auto_fields;
    // saving one by hand drops it from that list, and nothing scheduled touches
    // it again until the rollover clears the row for a new day. Done once here
    // rather than inside each branch, so a column added later cannot forget to.
    $laneRow = DB::table('nba4s')->where('id', $validated['id'])->first(['auto_fields']);
    if ($laneRow) {
        DB::table('nba4s')->where('id', $validated['id'])->update([
            'auto_fields' => \App\Support\FieldLanes::release(
                $laneRow->auto_fields ?? null,
                $validated['column']
            ),
        ]);
    }

    try {
        // For foe column updates, handle differently
        if ($validated['column'] === 'foe') {
            // Convert empty string to null for foe field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Check if record exists first
            $record = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();
            
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }
            
            // Update the foe field directly
            $updated = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['foe' => $value]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
            
            return response()->json(['success' => true, 'message' => 'Foe updated successfully']);
                
        } elseif ($validated['column'] === 'foe_play') {
            // Convert empty string to null for foe_play field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Check if record exists first
            $record = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();
            
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }
            
            // Update the foe_play field directly
            $updated = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['foe_play' => $value]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
                
        } elseif ($validated['column'] === 'status') {
            // Convert empty string to null for status field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Check if record exists first
            $record = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();
            
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }
            
            // Update the status field directly
            $updated = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['status' => $value, 'updated_at' => now()]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.

        } elseif ($validated['column'] === 'series') {
            // Convert empty string to null for series field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Check if record exists first
            $record = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();
            
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }
            
            // Update the series field directly
            $updated = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['series' => $value]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
        } elseif ($validated['column'] === 'Active') {
            // Handle Active column updates using primary key id
            $value = empty($validated['value']) ? 'no' : $validated['value'];

            $record = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();

            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Team not found or game is not today'], 404);
            }

            $updated = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['Active' => $value]);

            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
        } else {
            // For other columns, use the nba4s.id (primary key) to update
            // The id being sent is nba4s_id, not team_id
            $record = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();

            // Check if the record exists before trying to update
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }

            // Perform the dynamic update on the specific column using nba4s.id
            $updated = DB::table('nba4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update([$validated['column'] => $validated['value']]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
        }

        // Return a success response
        return response()->json(['success' => true, 'message' => 'Team updated successfully']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
    }
}


public function fetchSettings_nba4(Request $request) {
    // Get the 'game' parameter from the request, default to 'today' if not provided
    $game = $request->get('game');
    
    // Query to fetch records based on the team_id and game date
    $employees = DB::table('nba4s')
        ->where('team_id', 0)
        ->where('game', $game)  // Filter based on 'game' column (today or yesterday)
        ->get();

    // Generate the HTML output
    $output = '';
    if ($employees->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead> 
            <tr>
                <th>Middle Text</th>
                <th>Date</th>
                <th>Win</th>
                <th>Loss</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>';
        
        foreach ($employees as $employee) {
            $output .= '<tr>
                <td>' . $employee->line . '</td>
                <td>' . $employee->home . '</td>
                <td>' . $employee->away . '</td>
                <td>' . $employee->day . '</td>
                <td>
                    <a href="#" id="' . $employee->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
            </tr>';
        }
        $output .= '</tbody></table>';
    } else {
        $output = '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
            No record in the database!
        </div>';
    }

    return response()->json($output);
}



public function editSettings_nba4(Request $request) {
    // Get the ID from the request
    $id = $request->id;

    // Use the where method to find the record by ID
    $emp = DB::table('nba4s')->where('id', $id)->first();  // Use first() to get a single record

    // Return the record as a JSON response
    return response()->json($emp);
}


   // Update header ajax request
public function updateSettings_nba4(Request $request) {
    // Prepare the data to be updated
    $empData = [
        'line' => $request->middletext_today,
        'home' => $request->date_today,
        'away' => $request->win_today,
        'day' => $request->loss_today
    ];

    // Update the record in the database
    $updated = DB::table('nba4s')->where('id', $request->header_id)->update($empData);

    // Check if update was successful
    if ($updated) {
        return response()->json([
            'status' => 200,
            'message' => 'Settings updated successfully.'
        ]);
    } else {
        return response()->json([
            'status' => 500,
            'message' => 'Failed to update settings.'
        ]);
    }
}

public function getNba4Teams()
{
    try {
        $teams = DB::table('teams')
            ->where('league_id', 3)
            ->where('sport_id', 2)
            ->select('id', 'team_id', 'team_name', 'team_fullname', 'team_abbreviation', 'logo')
            ->orderBy('team_name')
            ->get();
        
        return response()->json([
            'success' => true,
            'teams' => $teams
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading teams: ' . $e->getMessage(),
            'teams' => []
        ], 500);
    }
}

public function getNba4Boxes($id)
{
    try {
        // Get the team data with BoxesData, RushingStats, ScheduledGames, and DaysOfWeek
        // $id is team_id from teams table, so we use team_id to find the nba4s record
        $team = DB::table('nba4s')
            ->select('id', 'team_id', 'BoxesData', 'RushingStats', 'scheduled_games', 'DaysOfWeek')
            ->where('team_id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }
        
        // Parse BoxesData JSON
        $boxesData = [];
        if ($team->BoxesData) {
            $decoded = json_decode($team->BoxesData, true);
            if ($decoded && is_array($decoded)) {
                $boxesData = $decoded;
            }
        }
        
        // Parse RushingStats JSON and add to boxesData
        if ($team->RushingStats) {
            $rushingDecoded = json_decode($team->RushingStats, true);
            if ($rushingDecoded && is_array($rushingDecoded)) {
                $boxesData['rushing_stats'] = $rushingDecoded;
            }
        }
        
        // Parse ScheduledGames JSON and add to boxesData
        if ($team->scheduled_games) {
            $scheduledDecoded = json_decode($team->scheduled_games, true);
            if ($scheduledDecoded && is_array($scheduledDecoded)) {
                $boxesData['scheduled_games'] = $scheduledDecoded;
            }
        }
        
        // Parse DaysOfWeek JSON and add to boxesData
        if ($team->DaysOfWeek) {
            $dowDecoded = json_decode($team->DaysOfWeek, true);
            if ($dowDecoded && is_array($dowDecoded)) {
                $boxesData['days_of_week'] = $dowDecoded;
            }
        }
        
        return response()->json([
            'success' => true,
            'data' => $boxesData
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function saveNba4Boxes(Request $request, $id)
{
    try {
        $boxesData = $request->input('boxes_data', []);
        
        if (empty($boxesData)) {
            return response()->json([
                'success' => false,
                'message' => 'No data provided to save'
            ], 400);
        }
        
        // Extract RushingStats from boxesData
        $rushingStats = [];
        if (isset($boxesData['rushing_stats']) && is_array($boxesData['rushing_stats'])) {
            $rushingStats = $boxesData['rushing_stats'];
            unset($boxesData['rushing_stats']); // Remove from boxesData
        }
        
        // Extract ScheduledGames from boxesData
        $scheduledGames = [];
        if (isset($boxesData['scheduled_games']) && is_array($boxesData['scheduled_games'])) {
            $scheduledGames = $boxesData['scheduled_games'];
            unset($boxesData['scheduled_games']); // Remove from boxesData
        }
        
        // Extract DaysOfWeek from boxesData
        $daysOfWeek = [];
        if (isset($boxesData['days_of_week']) && is_array($boxesData['days_of_week'])) {
            $daysOfWeek = $boxesData['days_of_week'];
            unset($boxesData['days_of_week']); // Remove from boxesData
        }
        
        // Convert to JSON
        $boxesDataJson = json_encode($boxesData);
        $rushingStatsJson = json_encode($rushingStats); // Always encode, even if empty
        $scheduledGamesJson = json_encode($scheduledGames); // Always encode, even if empty
        $daysOfWeekJson = json_encode($daysOfWeek); // Always encode, even if empty
        
        // Find the record first to verify it exists
        // $id is team_id from teams table, so we use team_id to find the nba4s record
        $record = DB::table('nba4s')
            ->where('team_id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found for team_id: ' . $id
            ], 404);
        }
        
        // Prepare update data
        $updateData = ['BoxesData' => $boxesDataJson];
        if ($rushingStatsJson !== null) {
            $updateData['RushingStats'] = $rushingStatsJson;
        }
        if ($scheduledGamesJson !== null) {
            $updateData['scheduled_games'] = $scheduledGamesJson;
        }
        if ($daysOfWeekJson !== null) {
            $updateData['DaysOfWeek'] = $daysOfWeekJson;
        }
        
        // Update the BoxesData, RushingStats, and scheduled_games columns
        // Use team_id to update the record
        $updated = DB::table('nba4s')
            ->where('team_id', $id)
            ->where('game', 'today')
            ->update($updateData);
        
        if ($updated === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update database. BoxesData, RushingStats, or scheduled_games column may not exist. Please run migration.'
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Boxes data saved successfully',
            'data' => array_merge($boxesData, ['rushing_stats' => $rushingStats, 'scheduled_games' => $scheduledGames, 'days_of_week' => $daysOfWeek])
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error saving NBA4 boxes data: ' . $e->getMessage(), [
            'id' => $id,
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error saving boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function getAllNba4Boxes()
{
    try {
        // Define NBA divisions in order using teams.id as identifier
        // nba4s.team_id = teams.id (join relationship)
        // We use teams.id for matching against division arrays
        $nbaDivisions = [
            'Atlantic' => [469, 466, 468, 471, 478], // Boston, Brooklyn, New York, Philadelphia, Toronto
            'Central' => [477, 479, 473, 474, 475], // Chicago, Cleveland, Detroit, Indiana, Milwaukee
            'Southeast' => [476, 502, 472, 470, 467], // Atlanta, Charlotte, Miami, Orlando, Washington
            'Northwest' => [487, 483, 503, 488, 485], // Denver, Minnesota, Oklahoma City, Portland, Utah
            'Pacific' => [493, 494, 492, 491, 489], // Golden State, LA Clippers, LA Lakers, Phoenix, Sacramento
            'Southwest' => [482, 481, 486, 480, 484] // Dallas, Houston, Memphis, New Orleans, San Antonio
        ];
        
        // Get all NBA teams with their boxes data
        // nba4s.team_id = teams.id (join relationship)
        $allTeams = DB::table('nba4s')
            ->join('teams', 'nba4s.team_id', '=', 'teams.id')
            ->select('nba4s.id', 'nba4s.team_id', 'nba4s.BoxesData', 'nba4s.RushingStats', 'nba4s.scheduled_games', 'nba4s.DaysOfWeek', 'nba4s.Gtendy', 'nba4s.GData', 'teams.team_name', 'teams.team_fullname', 'teams.logo', 'teams.team_id as teams_team_id', 'teams.id as teams_id')
            ->where('nba4s.game', 'today')
            ->where('teams.league_id', 3)
            ->where('teams.sport_id', 2)
            ->get();
        
        // Create a map of teams.id to team data
        // This uses teams.id as the key for matching against division arrays
        $teamsById = [];
        foreach ($allTeams as $team) {
            $teamsById[$team->teams_id] = $team;
        }
        
        // Group teams by division in the specified order using teams.id
        // The order is preserved by iterating through divisions and teamIds in the exact order specified
        $allTeamsData = [];
        foreach ($nbaDivisions as $division => $teamIds) {
            foreach ($teamIds as $teamId) {
                // teamId here is from teams.id (the identifier in the division array)
                if (isset($teamsById[$teamId])) {
                    $team = $teamsById[$teamId];
                    
                    $teamData = [
                        'team_id' => $team->team_id,
                        'team_name' => $team->team_name,
                        'team_fullname' => $team->team_fullname,
                        'logo' => $team->logo,
                        'division' => $division,
                    ];
                    
                    // Parse BoxesData JSON
                    if ($team->BoxesData) {
                        $decoded = json_decode($team->BoxesData, true);
                        if ($decoded && is_array($decoded)) {
                            $teamData = array_merge($teamData, $decoded);
                        }
                    }
                    
                    // Parse RushingStats JSON
                    if ($team->RushingStats) {
                        $rushingDecoded = json_decode($team->RushingStats, true);
                        if ($rushingDecoded && is_array($rushingDecoded)) {
                            $teamData['rushing_stats'] = $rushingDecoded;
                        }
                    }
                    
                    // Parse ScheduledGames JSON
                    if ($team->scheduled_games) {
                        $scheduledDecoded = json_decode($team->scheduled_games, true);
                        if ($scheduledDecoded && is_array($scheduledDecoded)) {
                            $teamData['scheduled_games'] = $scheduledDecoded;
                        }
                    }
                    
                    // Parse DaysOfWeek JSON
                    if ($team->DaysOfWeek) {
                        $dowDecoded = json_decode($team->DaysOfWeek, true);
                        if ($dowDecoded && is_array($dowDecoded)) {
                            $teamData['days_of_week'] = $dowDecoded;
                        }
                    }
                    
                    // Parse GData JSON
                    $gdata = [];
                    if ($team->GData) {
                        $gdataDecoded = json_decode($team->GData, true);
                        if ($gdataDecoded && is_array($gdataDecoded)) {
                            $gdata = $gdataDecoded;
                        }
                    }
                    $teamData['gtendy'] = $team->Gtendy ?? '';
                    $teamData['gdata'] = $gdata;
                    
                    $allTeamsData[] = $teamData;
                }
            }
        }
        
        return response()->json([
            'success' => true,
            'teams' => $allTeamsData
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading all teams boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function saveAllNba4Boxes(Request $request)
{
    try {
        // Read JSON data from request body (sent as application/json)
        $requestData = $request->json()->all();
        $teamsData = $requestData['teams_data'] ?? [];
        
        if (empty($teamsData) || !is_array($teamsData)) {
            return response()->json([
                'success' => false,
                'message' => 'No teams data provided to save'
            ], 400);
        }
        
        $savedCount = 0;
        $errors = [];
        
        foreach ($teamsData as $teamData) {
            if (!isset($teamData['team_id'])) {
                continue;
            }
            
            $teamId = $teamData['team_id'];
            
            // Extract data for this team
            $boxesData = [];
            $rushingStats = [];
            $scheduledGames = [];
            $daysOfWeek = [];
            
            // Extract rushing_stats
            if (isset($teamData['rushing_stats']) && is_array($teamData['rushing_stats'])) {
                $rushingStats = $teamData['rushing_stats'];
            }
            
            // Extract scheduled_games
            if (isset($teamData['scheduled_games']) && is_array($teamData['scheduled_games'])) {
                $scheduledGames = $teamData['scheduled_games'];
            }
            
            // Extract days_of_week
            if (isset($teamData['days_of_week']) && is_array($teamData['days_of_week'])) {
                $daysOfWeek = $teamData['days_of_week'];
            }
            
            // Extract tendencies (gtendy, gdata)
            $gtendy = $teamData['gtendy'] ?? '';
            $gdata = $teamData['gdata'] ?? [];
            
            // Extract boxes data (q3, all_foes, division_data)
            if (isset($teamData['q3']) && is_array($teamData['q3'])) {
                $boxesData['q3'] = $teamData['q3'];
            }
            if (isset($teamData['all_foes']) && is_array($teamData['all_foes'])) {
                $boxesData['all_foes'] = $teamData['all_foes'];
            }
            if (isset($teamData['division_data']) && is_array($teamData['division_data'])) {
                $boxesData['division_data'] = $teamData['division_data'];
            }
            
            // Convert to JSON
            $boxesDataJson = json_encode($boxesData);
            $rushingStatsJson = json_encode($rushingStats);
            $scheduledGamesJson = json_encode($scheduledGames);
            $daysOfWeekJson = json_encode($daysOfWeek);
            $gdataJson = json_encode($gdata);
            
            // Prepare update data
            $updateData = [
                'BoxesData' => $boxesDataJson,
                'RushingStats' => $rushingStatsJson,
                'scheduled_games' => $scheduledGamesJson,
                'DaysOfWeek' => $daysOfWeekJson,
                'Gtendy' => $gtendy,
                'GData' => $gdataJson
            ];
            
            // Update the record
            $updated = DB::table('nba4s')
                ->where('team_id', $teamId)
                ->where('game', 'today')
                ->update($updateData);
            
            if ($updated !== false) {
                $savedCount++;
            } else {
                $errors[] = "Failed to update team_id: $teamId";
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Successfully saved $savedCount team(s)",
            'saved_count' => $savedCount,
            'errors' => $errors
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error saving all NBA4 boxes data: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error saving all teams boxes data: ' . $e->getMessage()
        ], 500);
    }
}

  public function cbb4clear(Request $request)
  {
      // Validate the incoming request
      $validated = $request->validate([
          'id' => 'required|string', // Ensure id is provided and is a string
      ]);
  
      // Check if the request_id is "alldata"
      if ($validated['id'] === 'alldata') {
          // Update records where game is 'today' and team_id is not 0
          DB::table('cbb4s')
              ->where('game', 'today')
              ->where('team_id', '!=', 0)
              ->where('team_id', '!=', -1)
              ->update([
                  'line' => null,
                  'home' => null,
                  'away' => null,
                  'day' => null,
                  'favs' => null,
                  'dogs' => null,
                  'dup_line' => null,
                  'foe' => null,
                  'foe_play' => null,
                  'series' => null,
                  'status' => null,
                  'Active' => 'no',
              ]);
  
          // Return a success response for clearing data with game = 'today' and team_id != 0
          return response()->json(['success' => true, 'message' => 'Data cleared successfully for game = today and team_id != 0']);
      }
  
      // For other cases, where specific team data needs to be cleared
      $team = DB::table('cbb4s')
          ->where('team_id', $validated['id'])
          ->where('game', 'today')
          ->first();
  
      if ($team) {
          // Update the specific team record to clear data
          DB::table('cbb4s')
              ->where('team_id', $validated['id'])
              ->where('game', 'today')
              ->update([
                  'line' => null,
                  'home' => null,
                  'away' => null,
                  'day' => null,
                  'favs' => null,
                  'dogs' => null,
                  'dup_line' => null,
                  'foe' => null,
                  'foe_play' => null,
                  'series' => null,
                  'status' => null,
              ]);
  
          // Return a success response for clearing the team data
          return response()->json(['success' => true, 'message' => 'Team data cleared successfully']);
      }
  
      // Return an error if the team does not exist
      return response()->json(['success' => false, 'message' => 'Team not found or game is not today']);
  }
  

public function setyesterday_cbb4(Request $request)
{
    // Validate the incoming request, ensuring the action is legitimate
    $validated = $request->validate([
        '_token' => 'required',  // Ensure CSRF token is valid
    ]);

    // Step 1: Delete all existing records where 'game' column is 'yesterday'
    $deleted = DB::table('cbb4s')
        ->where('game', 'yesterday')
        ->delete();

    // Step 2: Update all records and set the 'game' column to 'yesterday' for the old data
    $updated = DB::table('cbb4s')
        ->where('team_id', '!=', -1) // Ensure team_id = -1 is not updated
        ->update([
            'game' => 'yesterday',  // Set the game column to 'yesterday' for all records
        ]);

    // Step 3: Copy existing records to create fresh 'today' records with all data
    $copied = DB::table('cbb4s')
        ->where('team_id', '!=', -1) // Exclude team_id = -1
        ->select('cbb4s.*')
        ->get()
        ->each(function ($record) {
            // Copy all existing columns from the original record
            $newData = (array) $record;

            // Ensure we create a fresh record
            unset($newData['id']);

            // Set the game column to 'today' for the new record
            $newData['game'] = 'today';

            // Insert a new record with the copied data
            DB::table('cbb4s')->insert($newData);
        });

    // Check if the update and copy were successful
    if ($updated && $copied) {
        return response()->json(['success' => true, 'message' => 'All game dates updated to yesterday, and new records created']);
    } else {
        return response()->json(['success' => false, 'message' => 'No records were updated or copied']);
    }
}


public function cbb4update(Request $request)
{
    // Validate the incoming request
    $validated = $request->validate([
        'id' => 'required', // Just require the id to be present
        'column' => 'required|string', // Ensure column name is provided
        'value' => 'nullable',  // Allow null/empty values
    ]);

    try {
        // For foe column updates, handle differently
        if ($validated['column'] === 'foe') {
            // Convert empty string to null for foe field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Check if record exists first
            $record = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();
            
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }
            
            // Update the foe field directly
            $updated = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['foe' => $value]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
            
            return response()->json(['success' => true, 'message' => 'Foe updated successfully']);
                
        } elseif ($validated['column'] === 'foe_play') {
            // Convert empty string to null for foe_play field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Check if record exists first
            $record = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();
            
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }
            
            // Update the foe_play field directly
            $updated = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['foe_play' => $value]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
                
        } elseif ($validated['column'] === 'status') {
            // Convert empty string to null for status field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Check if record exists first
            $record = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();
            
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }
            
            // Update the status field directly
            $updated = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['status' => $value]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.

        } elseif ($validated['column'] === 'series') {
            // Convert empty string to null for series field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Check if record exists first
            $record = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();
            
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }
            
            // Update the series field directly
            $updated = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['series' => $value]);
            
            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
        } elseif ($validated['column'] === 'Active') {
            // Handle Active column updates using primary key id
            $value = empty($validated['value']) ? 'no' : $validated['value'];

            $record = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();

            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Team not found or game is not today'], 404);
            }

            $updated = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['Active' => $value]);

            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
        } else {
            // For other columns, use the cbb4s.id (primary key) to update
            // The id being sent is cbb4s_id, not team_id
            $record = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->first();

            // Check if the record exists before trying to update
            if (!$record) {
                return response()->json(['success' => false, 'message' => 'Record not found with id: ' . $validated['id']], 404);
            }

            // Update the specific column
            $updateData = [$validated['column'] => $validated['value']];
            $updated = DB::table('cbb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update($updateData);

            // A value set to what it already held changes no rows, and MySQL
            // reports 0 affected. Treating that as a failure is what made
            // Marc touch every dropdown twice: choosing "Select" while the
            // cell was already empty wrote nothing, so he got an error, had
            // to pick a real option to make it dirty, then pick Select again.
            // The record was checked above; nothing more is needed here.
        }

        return response()->json(['success' => true, 'message' => 'Data updated successfully']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Error updating data: ' . $e->getMessage()], 500);
    }
}

public function fetchSettings_cbb4(Request $request) {
    // Get the 'game' parameter from the request, default to 'today' if not provided
    $game = $request->get('game');
    
    // Query to fetch records based on the team_id and game date
    $employees = DB::table('cbb4s')
        ->where('team_id', 0)
        ->where('game', $game)  // Filter based on 'game' column (today or yesterday)
        ->get();

    // Generate the HTML output
    $output = '';
    if ($employees->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead> 
            <tr>
                <th>Middle Text</th>
                <th>Date</th>
                <th>Win</th>
                <th>Loss</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>';
        
        foreach ($employees as $employee) {
            $output .= '<tr>
                <td>' . $employee->line . '</td>
                <td>' . $employee->home . '</td>
                <td>' . $employee->away . '</td>
                <td>' . $employee->day . '</td>
                <td>
                    <a href="#" id="' . $employee->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
            </tr>';
        }
        $output .= '</tbody></table>';
    } else {
        $output = '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
            No record in the database!
        </div>';
    }

    return response()->json($output);
}



public function editSettings_cbb4(Request $request) {
    // Get the ID from the request
    $id = $request->id;

    // Use the where method to find the record by ID
    $emp = DB::table('cbb4s')->where('id', $id)->first();  // Use first() to get a single record

    // Return the record as a JSON response
    return response()->json($emp);
}


   // Update header ajax request
public function updateSettings_cbb4(Request $request) {
    // Prepare the data to be updated
    $empData = [
        'line' => $request->middletext_today,
        'home' => $request->date_today,
        'away' => $request->win_today,
        'day' => $request->loss_today
    ];

    // Update the record in the database
    $updated = DB::table('cbb4s')->where('id', $request->header_id)->update($empData);

    // Check if update was successful
    if ($updated) {
        return response()->json([
            'status' => 200,
            'message' => 'Settings updated successfully.'
        ]);
    } else {
        return response()->json([
            'status' => 500,
            'message' => 'Failed to update settings.'
        ]);
    }
}

public function getCbb4Teams()
{
    try {
        $teams = DB::table('teams')
            ->where('league_id', 4)
            ->where('sport_id', 2)
            ->select('id', 'team_id', 'team_name', 'team_fullname', 'team_abbreviation', 'logo')
            ->orderBy('team_name')
            ->get();
        
        return response()->json([
            'success' => true,
            'teams' => $teams
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading teams: ' . $e->getMessage(),
            'teams' => []
        ], 500);
    }
}

/**
 * CFB teams for email phone board / admin pickers (same pool as cfb4 Play On: sport_id=1, league_id=2).
 */
public function getCfb4Teams()
{
    try {
        $teams = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->select('id', 'team_id', 'team_name', 'team_fullname', 'team_abbreviation', 'logo')
            ->orderBy('team_name')
            ->get();

        return response()->json([
            'success' => true,
            'teams' => $teams,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading teams: '.$e->getMessage(),
            'teams' => [],
        ], 500);
    }
}

public function getCbb4Boxes($id)
{
    try {
        // Get the team data with BoxesData, RushingStats, ScheduledGames, and DaysOfWeek
        // $id is team_id from teams table, so we use team_id to find the cbb4s record
        $team = DB::table('cbb4s')
            ->select('id', 'team_id', 'BoxesData', 'RushingStats', 'scheduled_games', 'DaysOfWeek')
            ->where('team_id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }
        
        // Parse BoxesData JSON
        $boxesData = [];
        if ($team->BoxesData) {
            $decoded = json_decode($team->BoxesData, true);
            if ($decoded && is_array($decoded)) {
                $boxesData = $decoded;
            }
        }
        
        // Parse RushingStats JSON and add to boxesData
        if ($team->RushingStats) {
            $rushingDecoded = json_decode($team->RushingStats, true);
            if ($rushingDecoded && is_array($rushingDecoded)) {
                $boxesData['rushing_stats'] = $rushingDecoded;
            }
        }
        
        // Parse ScheduledGames JSON and add to boxesData
        if ($team->scheduled_games) {
            $scheduledDecoded = json_decode($team->scheduled_games, true);
            if ($scheduledDecoded && is_array($scheduledDecoded)) {
                $boxesData['scheduled_games'] = $scheduledDecoded;
            }
        }
        
        // Parse DaysOfWeek JSON and add to boxesData
        if ($team->DaysOfWeek) {
            $dowDecoded = json_decode($team->DaysOfWeek, true);
            if ($dowDecoded && is_array($dowDecoded)) {
                $boxesData['days_of_week'] = $dowDecoded;
            }
        }
        
        return response()->json([
            'success' => true,
            'data' => $boxesData
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function saveCbb4Boxes(Request $request, $id)
{
    try {
        $boxesData = $request->input('boxes_data', []);
        
        if (empty($boxesData)) {
            return response()->json([
                'success' => false,
                'message' => 'No data provided to save'
            ], 400);
        }
        
        // Extract RushingStats from boxesData
        $rushingStats = [];
        if (isset($boxesData['rushing_stats']) && is_array($boxesData['rushing_stats'])) {
            $rushingStats = $boxesData['rushing_stats'];
            unset($boxesData['rushing_stats']); // Remove from boxesData
        }
        
        // Extract ScheduledGames from boxesData
        $scheduledGames = [];
        if (isset($boxesData['scheduled_games']) && is_array($boxesData['scheduled_games'])) {
            $scheduledGames = $boxesData['scheduled_games'];
            unset($boxesData['scheduled_games']); // Remove from boxesData
        }
        
        // Extract DaysOfWeek from boxesData
        $daysOfWeek = [];
        if (isset($boxesData['days_of_week']) && is_array($boxesData['days_of_week'])) {
            $daysOfWeek = $boxesData['days_of_week'];
            unset($boxesData['days_of_week']); // Remove from boxesData
        }
        
        // Convert to JSON
        $boxesDataJson = json_encode($boxesData);
        $rushingStatsJson = json_encode($rushingStats); // Always encode, even if empty
        $scheduledGamesJson = json_encode($scheduledGames); // Always encode, even if empty
        $daysOfWeekJson = json_encode($daysOfWeek); // Always encode, even if empty
        
        // Find the record first to verify it exists
        // $id is team_id from teams table, so we use team_id to find the cbb4s record
        $record = DB::table('cbb4s')
            ->where('team_id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found for team_id: ' . $id
            ], 404);
        }
        
        // Prepare update data
        $updateData = ['BoxesData' => $boxesDataJson];
        if ($rushingStatsJson !== null) {
            $updateData['RushingStats'] = $rushingStatsJson;
        }
        if ($scheduledGamesJson !== null) {
            $updateData['scheduled_games'] = $scheduledGamesJson;
        }
        if ($daysOfWeekJson !== null) {
            $updateData['DaysOfWeek'] = $daysOfWeekJson;
        }
        
        // Update the BoxesData, RushingStats, and scheduled_games columns
        // Use team_id to update the record
        $updated = DB::table('cbb4s')
            ->where('team_id', $id)
            ->where('game', 'today')
            ->update($updateData);
        
        if ($updated === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update database. BoxesData, RushingStats, or scheduled_games column may not exist. Please run migration.'
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Boxes data saved successfully',
            'data' => array_merge($boxesData, ['rushing_stats' => $rushingStats, 'scheduled_games' => $scheduledGames, 'days_of_week' => $daysOfWeek])
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error saving CBB4 boxes data: ' . $e->getMessage(), [
            'id' => $id,
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error saving boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function getAllCbb4Boxes()
{
    try {
        // Define the specific team order by team_id (matching modal arrangement)
        // team_id here refers to teams.id (which is cbb4s.team_id)
        // Format: team_id => order_position (1-24)
        // Fill in the actual team_id values from your cbb4s table (cbb4s.team_id = teams.id)
        $teamOrderIds = [
            // Replace these with your actual team_id values in the correct order:
            760 => 1,   // Purdue (team_id from cbb4s table = teams.id)
            799 => 2,   // Houston
            923 => 3,   // Florida
            724 => 4,   // UConn/Connecticut
            725 => 5,   // St. John's/St. Johns
            691 => 6,   // Duke
            765 => 7,   // Michigan
            876 => 8,   // BYU
            925 => 9,   // Kentucky
            713 => 10,  // Texas Tech
            789 => 11,  // Louisville
            912 => 12,  // UCLA
            906 => 13,  // Arizona
            933 => 14,  // Arkansas
            928 => 15,  // Alabama
            715 => 16,  // Iowa State
            756 => 17,  // Illinois
            922 => 18,  // Tennessee
            722 => 19,  // Kansas
            932 => 20,  // Auburn
            978 => 21,  // Gonzaga
            762 => 22,  // Michigan State
            866 => 23,  // Creighton
            758 => 24   // Wisconsin
        ];
        
        // If teamOrderIds is empty, fetch team_id values dynamically from team names
        if (empty($teamOrderIds)) {
            $teamOrderNames = [
                'Purdue', 'Houston', 'Florida', 'UConn', 'St. John\'s',
                'Duke', 'Michigan', 'BYU', 'Kentucky', 'Texas Tech',
                'Louisville', 'UCLA', 'Arizona', 'Arkansas', 'Alabama',
                'Iowa State', 'Illinois', 'Tennessee', 'Kansas', 'Auburn',
                'Gonzaga', 'Michigan State', 'Creighton', 'Wisconsin'
            ];
            
            foreach ($teamOrderNames as $index => $teamName) {
                $team = DB::table('teams')
                    ->where('league_id', 4)
                    ->where('sport_id', 2)
                    ->where(function($query) use ($teamName) {
                        $query->where('team_name', $teamName)
                              ->orWhere('team_fullname', 'like', '%' . $teamName . '%');
                        
                        if ($teamName === 'UConn') {
                            $query->orWhere('team_name', 'Connecticut')
                                  ->orWhere('team_fullname', 'like', '%Connecticut%');
                        } elseif ($teamName === 'St. John\'s') {
                            $query->orWhere('team_name', 'St. Johns')
                                  ->orWhere('team_name', 'St. John\'s')
                                  ->orWhere('team_fullname', 'like', '%St. John%');
                        }
                    })
                    ->first();
                
                if ($team) {
                    $teamOrderIds[$team->id] = $index + 1;
                }
            }
        }
        
        // Get all CBB teams with their boxes data
        // Use groupBy to ensure we only get one record per team_id
        $allTeams = DB::table('cbb4s')
            ->join('teams', 'cbb4s.team_id', '=', 'teams.id')
            ->select('cbb4s.id', 'cbb4s.team_id', 'cbb4s.BoxesData', 'cbb4s.RushingStats', 'cbb4s.scheduled_games', 'cbb4s.DaysOfWeek', 'cbb4s.Gtendy', 'cbb4s.GData', 'teams.team_name', 'teams.team_fullname', 'teams.logo', 'teams.team_id as teams_team_id', 'teams.id as teams_id')
            ->where('cbb4s.game', 'today')
            ->where('teams.league_id', 4)
            ->where('teams.sport_id', 2)
            ->get();
        
        // Remove duplicates by team_id (keep first occurrence) using groupBy
        // This ensures each team_id appears only once
        // Convert team_id to integer to ensure consistent grouping
        $uniqueTeams = $allTeams->groupBy(function($item) {
            return (int) $item->team_id;
        })->map(function($group) {
            return $group->first();
        });
        
        // Sort teams according to the specified order using team_id
        $sortedTeams = $uniqueTeams->sortBy(function($team) use ($teamOrderIds) {
            $teamId = (int) $team->team_id; // This is teams.id (cbb4s.team_id = teams.id)
            
            // Check if this team_id is in our order list
            if (isset($teamOrderIds[$teamId])) {
                return $teamOrderIds[$teamId];
            }
            
            // If not found in order list, put at the end
            return 9999;
        })->values();
        
        // Additional safeguard: track team_ids to prevent duplicates
        $processedTeamIds = [];
        $allTeamsData = [];
        foreach ($sortedTeams as $team) {
            $teamId = (int) $team->team_id;
            
            // Skip if we've already processed this team_id
            if (in_array($teamId, $processedTeamIds)) {
                continue;
            }
            
            $processedTeamIds[] = $teamId;
            $teamData = [
                'team_id' => $team->team_id,
                'team_name' => $team->team_name,
                'team_fullname' => $team->team_fullname,
                'logo' => $team->logo,
            ];
            
            // Parse BoxesData JSON
            if ($team->BoxesData) {
                $decoded = json_decode($team->BoxesData, true);
                if ($decoded && is_array($decoded)) {
                    $teamData = array_merge($teamData, $decoded);
                }
            }
            
            // Parse RushingStats JSON
            if ($team->RushingStats) {
                $rushingDecoded = json_decode($team->RushingStats, true);
                if ($rushingDecoded && is_array($rushingDecoded)) {
                    $teamData['rushing_stats'] = $rushingDecoded;
                }
            }
            
            // Parse ScheduledGames JSON
            if ($team->scheduled_games) {
                $scheduledDecoded = json_decode($team->scheduled_games, true);
                if ($scheduledDecoded && is_array($scheduledDecoded)) {
                    $teamData['scheduled_games'] = $scheduledDecoded;
                }
            }
            
            // Parse DaysOfWeek JSON
            if ($team->DaysOfWeek) {
                $dowDecoded = json_decode($team->DaysOfWeek, true);
                if ($dowDecoded && is_array($dowDecoded)) {
                    $teamData['days_of_week'] = $dowDecoded;
                }
            }
            
            // Parse GData JSON
            $gdata = [];
            if ($team->GData) {
                $gdataDecoded = json_decode($team->GData, true);
                if ($gdataDecoded && is_array($gdataDecoded)) {
                    $gdata = $gdataDecoded;
                }
            }
            $teamData['gtendy'] = $team->Gtendy ?? '';
            $teamData['gdata'] = $gdata;
            
            $allTeamsData[] = $teamData;
        }
        
        return response()->json([
            'success' => true,
            'teams' => $allTeamsData
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading all teams boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function saveAllCbb4Boxes(Request $request)
{
    try {
        // Read JSON data from request body (sent as application/json)
        $requestData = $request->json()->all();
        $teamsData = $requestData['teams_data'] ?? [];
        
        if (empty($teamsData) || !is_array($teamsData)) {
            return response()->json([
                'success' => false,
                'message' => 'No teams data provided to save'
            ], 400);
        }
        
        $savedCount = 0;
        $errors = [];
        
        foreach ($teamsData as $teamData) {
            if (!isset($teamData['team_id'])) {
                continue;
            }
            
            $teamId = $teamData['team_id'];
            
            // Extract data for this team
            $boxesData = [];
            $rushingStats = [];
            $scheduledGames = [];
            $daysOfWeek = [];
            
            // Extract rushing_stats
            if (isset($teamData['rushing_stats']) && is_array($teamData['rushing_stats'])) {
                $rushingStats = $teamData['rushing_stats'];
            }
            
            // Extract scheduled_games
            if (isset($teamData['scheduled_games']) && is_array($teamData['scheduled_games'])) {
                $scheduledGames = $teamData['scheduled_games'];
            }
            
            // Extract days_of_week
            if (isset($teamData['days_of_week']) && is_array($teamData['days_of_week'])) {
                $daysOfWeek = $teamData['days_of_week'];
            }
            
            // Extract tendencies (gtendy, gdata)
            $gtendy = $teamData['gtendy'] ?? '';
            $gdata = $teamData['gdata'] ?? [];
            
            // Extract boxes data (q3, all_foes, division_data)
            if (isset($teamData['q3']) && is_array($teamData['q3'])) {
                $boxesData['q3'] = $teamData['q3'];
            }
            if (isset($teamData['all_foes']) && is_array($teamData['all_foes'])) {
                $boxesData['all_foes'] = $teamData['all_foes'];
            }
            if (isset($teamData['division_data']) && is_array($teamData['division_data'])) {
                $boxesData['division_data'] = $teamData['division_data'];
            }
            
            // Convert to JSON
            $boxesDataJson = json_encode($boxesData);
            $rushingStatsJson = json_encode($rushingStats);
            $scheduledGamesJson = json_encode($scheduledGames);
            $daysOfWeekJson = json_encode($daysOfWeek);
            $gdataJson = json_encode($gdata);
            
            // Prepare update data
            $updateData = [
                'BoxesData' => $boxesDataJson,
                'RushingStats' => $rushingStatsJson,
                'scheduled_games' => $scheduledGamesJson,
                'DaysOfWeek' => $daysOfWeekJson,
                'Gtendy' => $gtendy,
                'GData' => $gdataJson
            ];
            
            // Update the record
            $updated = DB::table('cbb4s')
                ->where('team_id', $teamId)
                ->where('game', 'today')
                ->update($updateData);
            
            if ($updated !== false) {
                $savedCount++;
            } else {
                $errors[] = "Failed to update team_id: $teamId";
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Successfully saved $savedCount team(s)",
            'saved_count' => $savedCount,
            'errors' => $errors
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error saving all CBB4 boxes data: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error saving all teams boxes data: ' . $e->getMessage()
        ], 500);
    }
}

// NFL 4-Core Admin Methods
public function nfl4(){
     // Define NFL divisions and their teams
     $nflDivisions = [
         'NFC East' => ['Dallas', 'NY Giants', 'Philadelphia', 'Washington'],
         'NFC North' => ['Chicago', 'Detroit', 'Green Bay', 'Minnesota'],
         'NFC South' => ['Atlanta', 'Carolina', 'New Orleans', 'Tampa Bay'],
         'NFC West' => ['Arizona', 'LA Rams', 'San Francisco', 'Seattle'],
         'AFC East' => ['Buffalo', 'Miami', 'New England', 'NY Jets'],
         'AFC North' => ['Baltimore', 'Cincinnati', 'Cleveland', 'Pittsburgh'],
         'AFC South' => ['Houston', 'Indianapolis', 'Jacksonville', 'Tennessee'],
         'AFC West' => ['Denver', 'Kansas City', 'LAChargers', 'Raiders']
     ];

     // Perform the INNER JOIN between nfl4s and teams based on team_id and id
     $allTeamsWithNfl4 = DB::table('nfl4s')
     ->join('teams', 'nfl4s.team_id', '=', 'teams.id')
     ->select('nfl4s.id as nfl4s_id', 'nfl4s.team_id', 'nfl4s.Active', 'nfl4s.line', 'nfl4s.home', 'nfl4s.away', 'nfl4s.day', 'nfl4s.favs', 'nfl4s.dogs', 'nfl4s.Gtendy', 'nfl4s.GData', 'nfl4s.foe', 'nfl4s.foe_play', 'nfl4s.series', 'nfl4s.status', 'nfl4s.dup_line', 'nfl4s.game', 'teams.team_name', 'teams.logo') // Select specific columns to avoid conflicts
     ->where('nfl4s.game', 'today') // Additional condition on 'game yday/today'
     ->get();

  
     // Group teams by division
     $teamsWithNfl4 = collect();
     foreach ($nflDivisions as $division => $teamNames) {
         foreach ($teamNames as $teamName) {
            if($teamNames == 'LAChargers') {
                $teamName = 'LA Chargers';
            }
             $team = $allTeamsWithNfl4->where('team_name', $teamName)->first();
             if ($team) {
                 $team->division = $division;
                 $teamsWithNfl4->push($team);
             }
         }
     }


     // Perform the INNER JOIN between nfl4s and teams based on team_id and id for yesterday
     $allTeamsWithNfl4_yesterday = DB::table('nfl4s')
     ->join('teams', 'nfl4s.team_id', '=', 'teams.id')
     ->select('nfl4s.id as nfl4s_id', 'nfl4s.team_id', 'nfl4s.Active', 'nfl4s.line', 'nfl4s.home', 'nfl4s.away', 'nfl4s.day', 'nfl4s.favs', 'nfl4s.dogs', 'nfl4s.Gtendy', 'nfl4s.GData', 'nfl4s.foe', 'nfl4s.foe_play', 'nfl4s.series', 'nfl4s.status', 'nfl4s.dup_line', 'nfl4s.game', 'teams.team_name', 'teams.logo') // Select specific columns to avoid conflicts
     ->where('nfl4s.game', 'yesterday') // Additional condition on 'game yday/today'
     ->get();

     // Group teams by division for yesterday
     $teamsWithNfl4_yesterday = collect();
     foreach ($nflDivisions as $division => $teamNames) {
         foreach ($teamNames as $teamName) {
            if($teamNames == 'LAChargers') {
                $teamName = 'LA Chargers';
            }
             $team = $allTeamsWithNfl4_yesterday->where('team_name', $teamName)->first();
             if ($team) {
                 $team->division = $division;
                 $teamsWithNfl4_yesterday->push($team);
             }
         }
     }

     // Perform the INNER JOIN between nfl4s and teams based on team_id and id
     $total = DB::table('nfl4s')
     ->where('nfl4s.team_id', '-1') // Additional condition on 'game yday/today'
     ->get();

// dd( $teamsWithNfl4);
  return view('auth.admin.nfl4', compact('teamsWithNfl4','total', 'allTeamsWithNfl4'), compact('teamsWithNfl4_yesterday'));
}
// TEST
public function  e(){
     // Define NFL divisions and their teams
     $nflDivisions = [
         'NFC East' => ['Dallas', 'NY Giants', 'Philadelphia', 'Washington'],
         'NFC North' => ['Chicago', 'Detroit', 'Green Bay', 'Minnesota'],
         'NFC South' => ['Atlanta', 'Carolina', 'New Orleans', 'Tampa Bay'],
         'NFC West' => ['Arizona', 'LA Rams', 'San Francisco', 'Seattle'],
         'AFC East' => ['Buffalo', 'Miami', 'New England', 'NY Jets'],
         'AFC North' => ['Baltimore', 'Cincinnati', 'Cleveland', 'Pittsburgh'],
         'AFC South' => ['Houston', 'Indianapolis', 'Jacksonville', 'Tennessee'],
         'AFC West' => ['Denver', 'Kansas City', 'LAChargers', 'Raiders']
     ];

     // Perform the INNER JOIN between nfl4s and teams based on team_id and id
     $allTeamsWithNfl4 = DB::table('nfl4s_test')
     ->join('teams', 'nfl4s_test.team_id', '=', 'teams.id')
     ->select('nfl4s_test.id as nfl4s_id', 'nfl4s_test.team_id', 'nfl4s_test.Active', 'nfl4s_test.line', 'nfl4s_test.home', 'nfl4s_test.away', 'nfl4s_test.day', 'nfl4s_test.favs', 'nfl4s_test.dogs', 'nfl4s_test.Gtendy', 'nfl4s_test.GData', 'nfl4s_test.foe', 'nfl4s_test.foe_play', 'nfl4s_test.series', 'nfl4s_test.status', 'nfl4s_test.dup_line', 'nfl4s_test.game', 'teams.team_name', 'teams.logo') // Select specific columns to avoid conflicts
     ->where('nfl4s_test.game', 'today') // Additional condition on 'game yday/today'
     ->get();

  
     // Group teams by division
     $teamsWithNfl4 = collect();
     foreach ($nflDivisions as $division => $teamNames) {
         foreach ($teamNames as $teamName) {
            if($teamNames == 'LAChargers') {
                $teamName = 'LA Chargers';
            }
             $team = $allTeamsWithNfl4->where('team_name', $teamName)->first();
             if ($team) {
                 $team->division = $division;
                 $teamsWithNfl4->push($team);
             }
         }
     }

     // Perform the INNER JOIN between nfl4s and teams based on team_id and id for yesterday
     $allTeamsWithNfl4_yesterday = DB::table('nfl4s_test')
     ->join('teams', 'nfl4s_test.team_id', '=', 'teams.id')
     ->select('nfl4s_test.id as nfl4s_id', 'nfl4s_test.team_id', 'nfl4s_test.Active', 'nfl4s_test.line', 'nfl4s_test.home', 'nfl4s_test.away', 'nfl4s_test.day', 'nfl4s_test.favs', 'nfl4s_test.dogs', 'nfl4s_test.Gtendy', 'nfl4s_test.GData', 'nfl4s_test.foe', 'nfl4s_test.foe_play', 'nfl4s_test.series', 'nfl4s_test.status', 'nfl4s_test.dup_line', 'nfl4s_test.game', 'teams.team_name', 'teams.logo') // Select specific columns to avoid conflicts
     ->where('nfl4s_test.game', 'yesterday') // Additional condition on 'game yday/today'
     ->get();

     // Group teams by division for yesterday
     $teamsWithNfl4_yesterday = collect();
     foreach ($nflDivisions as $division => $teamNames) {
         foreach ($teamNames as $teamName) {
            if($teamNames == 'LAChargers') {
                $teamName = 'LA Chargers';
            }
             $team = $allTeamsWithNfl4_yesterday->where('team_name', $teamName)->first();
             if ($team) {
                 $team->division = $division;
                 $teamsWithNfl4_yesterday->push($team);
             }
         }
     }

     // Perform the INNER JOIN between nfl4s and teams based on team_id and id
     $total = DB::table('nfl4s_test')
     ->where('nfl4s_test.team_id', '-1') // Additional condition on 'game yday/today'
     ->get();

// dd( $teamsWithNfl4);
  return view('auth.admin.nfl4test', compact('teamsWithNfl4','total', 'allTeamsWithNfl4'), compact('teamsWithNfl4_yesterday'));
}



//TEST
public function nfl4clear(Request $request)
{
    // Validate the incoming request
    $validated = $request->validate([
        'id' => 'required|string', // Ensure id is provided and is a string
    ]);

    // Check if the request_id is "alldata"
    if ($validated['id'] === 'alldata') {
        // Update records where game is 'today' and team_id is not 0
        DB::table('nfl4s')
            ->where('game', 'today')
            ->where('team_id', '!=', 0)
            ->where('team_id', '!=', -1)
            ->update([
                'line' => null,
                'home' => null,
                'away' => null,
                'day' => null,
                'favs' => null,
                'dogs' => null,
                'foe' => null,
                'series' => null,
                'status' => null,
                'dup_line' => null,
                'Active' => 'no',
            ]);

        // Return a success response for clearing data with game = 'today' and team_id != 0
        return response()->json(['success' => true, 'message' => 'Data cleared successfully for game = today and team_id != 0']);
    }

    // For other cases, where specific team data needs to be cleared
    // The id sent is nfl4s_id (the id from nfl4s table), not team_id
    $team = DB::table('nfl4s')
        ->where('id', $validated['id'])
        ->where('game', 'today')
        ->first();

    if ($team) {
        // Update the specific team record to clear data
        DB::table('nfl4s')
            ->where('id', $validated['id'])
            ->where('game', 'today')
            ->update([
                'line' => null,
                'home' => null,
                'away' => null,
                'day' => null,
                'favs' => null,
                'dogs' => null,
                'foe' => null,
                'foe_play' => null,
                'series' => null,
                'status' => null,
                'dup_line' => null,
                'Active' => 'no',
            ]);

        // Return a success response for clearing the team data
        return response()->json(['success' => true, 'message' => 'Team data cleared successfully']);
    }

    // Return an error if the team does not exist
    return response()->json(['success' => false, 'message' => 'Team not found or game is not today']);
}

public function setyesterday_nfl4(Request $request)
{
    // Validate the incoming request, ensuring the action is legitimate
    $validated = $request->validate([
        '_token' => 'required',  // Ensure CSRF token is valid
    ]);

    try {
        // Step 1: Delete all existing records where 'game' column is 'yesterday'
        $deleted = DB::table('nfl4s')
            ->where('game', 'yesterday')
            ->delete();

        // Step 2: Update all existing records to set their game to 'yesterday'
        $updated = DB::table('nfl4s')
            ->where('team_id', '!=', -1) // Exclude team_id = -1 (total row)
            ->update([
                'game' => 'yesterday',
            ]);

        // Step 3: Copy all existing records to create fresh 'today' records with all data
        $copied = DB::table('nfl4s')
            ->where('team_id', '!=', -1) // Exclude team_id = -1 (total row)
            ->select('nfl4s.*')
            ->get()
            ->each(function ($record) {
                // Copy all existing columns from the original record
                $newData = (array) $record;

                // Ensure we create a fresh record
                unset($newData['id']);

                // Set the game column to 'today' for the new record
                $newData['game'] = 'today';

                // Insert a new record with the copied data
                DB::table('nfl4s')->insert($newData);
            });

        if ($updated && $copied) {
            return response()->json([
                'success' => true,
                'message' => 'Successfully moved data to yesterday and created fresh today records with all data'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No records were updated or copied'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
}

/**
 * Reverse the Play On column on a 4 Core board.
 *
 * Marc, 2026-11-12 01:01: "I need to reverse the Play on ... we Reverse the
 * 2nd half - Regression. so whats good - we Play against. so whats bad - we
 * Play on." Same inversion the MLB board runs as Pokieman: a team the matrix
 * likes becomes the fade, a team it dislikes becomes the play.
 *
 * The board cannot work out which side is good on its own - that is Marc's
 * read, not a computed value - so this does not try. It flips the one thing
 * the reverse actually changes: which of the row's two teams sits in Play On.
 *
 *   Play On == the row's own team  ->  becomes the Foe
 *   anything else                  ->  becomes the row's own team
 *
 * So a row reading "play the foe" starts reading "play against", and back
 * again on a second press. Pressing twice returns the row to where it was,
 * which is what makes this safe to hand to Marc - a reverse he can undo is a
 * reverse he will use. A stale Play On left over from an earlier week (Denver
 * sitting on the New Orleans row) is not preserved: the first press replaces
 * it with the row's own team, which is the value he was trying to enter when
 * the self-foe guard was still rejecting it.
 *
 * Three things differ per board and every one of them is a trap:
 *
 * $playOnColumn / $foeColumn - the two columns are wired to the headers in
 * OPPOSITE order on NBA. NFL and CFB render Foe from foe_play and Play On from
 * foe; NBA renders Foe from foe and Play On from foe_play. Assuming the NFL
 * order on NBA would flip the Foe column instead - and on NBA that column is
 * filled from the odds feed, so it would have quietly corrupted tonight's real
 * opponents. The caller states the mapping; do not infer it from the names.
 *
 * $teamKey - which teams column this board's ids point at. NFL and NBA store
 * teams.id, CFB stores teams.team_id, because their controllers join teams on
 * different keys. Same trap that put Eastern Michigan on Seattle's row; see
 * the note in pages/partials/team-row.blade.php. The lookup is scoped to the
 * board's league so a value in the wrong space misses and renders blank
 * instead of landing on a real team from another sport.
 *
 * $limitTeamIds - restricts "all" to the rows the admin page actually shows.
 * CFB renders only the Top 24 groupings out of 253 today rows, and flipping a
 * row Marc cannot see would be a silent edit.
 *
 * Only rows whose value actually changes are written, and the response says
 * how many, so a second identical press is visibly a no-op.
 */
private function reversePlayOnFor(
    string $table,
    string $playOnColumn,
    string $foeColumn,
    string $teamKey,
    int $leagueId,
    $target,
    ?array $limitTeamIds = null,
    bool $releasesLane = false
) {
    $target = ($target === null || $target === '') ? 'all' : $target;

    try {
        $columns = array_merge(
            ['id', 'team_id', $playOnColumn, $foeColumn],
            $releasesLane ? ['auto_fields'] : []
        );

        $rows = DB::table($table)
            ->where('game', 'today')
            ->when($target !== 'all', fn ($q) => $q->where('id', $target))
            ->when($target === 'all' && $limitTeamIds !== null, fn ($q) => $q->whereIn('team_id', $limitTeamIds))
            ->get($columns);

        if ($rows->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => "No rows on today's board to reverse.",
            ], 404);
        }

        // Prefetch every team the response could name, so the logo/name lookup
        // is not a query inside the row loop.
        $teamIds = $rows->pluck('team_id')
            ->merge($rows->pluck($foeColumn))
            ->filter(fn ($v) => $v !== null && $v !== '')
            ->unique();

        $teams = DB::table('teams')
            ->whereIn($teamKey, $teamIds)
            ->where('league_id', $leagueId)
            ->get(['id', 'team_id', 'team_name', 'logo'])
            ->keyBy($teamKey);

        $changed = [];
        $unchanged = 0;

        foreach ($rows as $row) {
            $own = $row->team_id;
            $foe = ($row->$foeColumn === null || $row->$foeColumn === '') ? null : $row->$foeColumn;
            $playOn = ($row->$playOnColumn === null || $row->$playOnColumn === '') ? null : $row->$playOnColumn;

            // A row with neither side filled is not in play - Reverse All must
            // not turn every empty row into "Play On: itself". Only rows Marc
            // has actually entered get flipped.
            if ($foe === null && $playOn === null) {
                $unchanged++;
                continue;
            }

            // Already playing against itself -> flip to the foe. Otherwise -> the row's own team.
            $next = ((int) $playOn === (int) $own) ? $foe : $own;

            if ((string) $next === (string) $playOn) {
                $unchanged++;
                continue;
            }

            $set = [$playOnColumn => $next];

            // NBA only. nba4s.auto_fields records which columns the scheduled
            // commands last wrote, and a command may rewrite a cell for as long
            // as it still owns that lane - including when the row already holds
            // a different value. A reverse that did not drop the column from the
            // lane could be undone by the next scheduled run with nothing on
            // screen to say why. nba:4core:fill claims line, foe and rot and
            // never foe_play, so today this releases a lane nothing holds; it
            // stays because the rule is "whoever writes the cell owns it", and
            // the next command to claim foe_play must not silently win.
            if ($releasesLane) {
                $set['auto_fields'] = \App\Support\FieldLanes::release(
                    $row->auto_fields ?? null,
                    $playOnColumn
                );
            }

            DB::table($table)->where('id', $row->id)->update($set);

            $team = $next !== null ? ($teams[$next] ?? null) : null;

            $changed[] = [
                'id' => $row->id,
                'foe' => $next,
                'team_name' => $team->team_name ?? null,
                'logo' => $team ? asset($team->logo) : null,
            ];
        }

        return response()->json([
            'success' => true,
            'reversed' => count($changed),
            'unchanged' => $unchanged,
            'rows' => $changed,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Could not reverse Play On: ' . $e->getMessage(),
        ], 500);
    }
}

/**
 * NFL 4 Core: Play On is foe, Foe is foe_play, both teams.id, league 1.
 * Every today row is on the admin page, so "all" needs no restriction.
 */
public function nfl4ReversePlayOn(Request $request)
{
    $validated = $request->validate([
        'id' => 'nullable', // a single nfl4s row; omit (or 'all') for every row on today's board
    ]);

    return $this->reversePlayOnFor('nfl4s', 'foe', 'foe_play', 'id', 1, $validated['id'] ?? 'all');
}

/**
 * CFB 4 Core: Play On is foe, Foe is foe_play, both teams.team_id, league 2.
 * "all" is held to the Top 24 groupings the admin page renders - 253 rows exist
 * for today and Marc sees 24 of them.
 */
public function cfb4ReversePlayOn(Request $request)
{
    $validated = $request->validate([
        'id' => 'nullable', // a single cfb4s row; omit (or 'all') for every grouped row on today's board
    ]);

    $grouped = collect(app(CfbTop24Service::class)->cfb4Groupings())
        ->flatten()
        ->unique()
        ->values()
        ->all();

    return $this->reversePlayOnFor('cfb4s', 'foe', 'foe_play', 'team_id', 2, $validated['id'] ?? 'all', $grouped);
}

/**
 * NBA 4 Core: the columns are the other way round - Play On is foe_play and
 * Foe is foe - and foe is the one nba:4core:fill writes from the odds feed.
 * Both teams.id, league 3. Every today row is on the admin page.
 */
public function nba4ReversePlayOn(Request $request)
{
    $validated = $request->validate([
        'id' => 'nullable', // a single nba4s row; omit (or 'all') for every row on today's board
    ]);

    return $this->reversePlayOnFor('nba4s', 'foe_play', 'foe', 'id', 3, $validated['id'] ?? 'all', null, true);
}

public function nfl4update(Request $request)
{


    // Validate the incoming request
    $validated = $request->validate([
        'id' => 'required', // Just require the id to be present
        'column' => 'required|string', // Ensure column name is provided
        'value' => 'nullable',  // Allow null/empty values
    ]);

    try {
        // For foe column updates, handle differently
        if ($validated['column'] === 'foe') {
            // Convert empty string to null for foe field
            $value = empty($validated['value']) ? null : $validated['value'];
            

            
            // Update the foe field directly
            $updated = DB::table('nfl4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['foe' => $value]);
                
        } elseif ($validated['column'] === 'foe_play') {
            // Convert empty string to null for foe_play field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the foe_play field directly
            $updated = DB::table('nfl4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['foe_play' => $value]);
                
        } elseif ($validated['column'] === 'status') {
            // Convert empty string to null for status field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the status field directly
            $updated = DB::table('nfl4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['status' => $value, 'updated_at' => now()]);

        } elseif ($validated['column'] === 'series') {
            // Convert empty string to null for series field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the series field directly
            $updated = DB::table('nfl4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['series' => $value]);

        } elseif ($validated['column'] === 'Gtendy') {
            // Convert empty string to null for Gtendy field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the Gtendy field directly
            $updated = DB::table('nfl4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['Gtendy' => $value]);

        } else {
            // For other columns, use the original logic
            DB::table('nfl4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update([$validated['column'] => $validated['value']]);
        }

        // Return a success response
        return response()->json(['success' => true, 'message' => 'Team updated successfully']);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Error updating: ' . $e->getMessage()
        ]);
    }
}

public function fetchSettings_nfl4(Request $request) {
    // Get the 'game' parameter from the request, default to 'today' if not provided
    $game = $request->get('game');
    
    // Query to fetch records based on the team_id and game date
    $employees = DB::table('nfl4s')
        ->where('team_id', 0)
        ->where('game', $game)  // Filter based on 'game' column (today or yesterday)
        ->get();

    // Generate the HTML output
    $output = '';
    if ($employees->count() > 0) {
        $output .= '<table class="table table-hover" id="settings_wrapper">
        <thead> 
            <tr>
                <th>Middle Text</th>
                <th>Date</th>
                <th>Win</th>
                <th>Loss</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>';
        
        foreach ($employees as $employee) {
            $output .= '<tr>
                <td>' . $employee->line . '</td>
                <td>' . $employee->home . '</td>
                <td>' . $employee->away . '</td>
                <td>' . $employee->day . '</td>
                <td>
                    <a href="#" id="' . $employee->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
            </tr>';
        }
        $output .= '</tbody></table>';
    } else {
        $output = '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
            No record in the database!
        </div>';
    }

    return response()->json($output);
}

public function editSettings_nfl4(Request $request) {
    // Get the ID from the request
    $id = $request->id;

    // Use the where method to find the record by ID
    $emp = DB::table('nfl4s')->where('id', $id)->first();  // Use first() to get a single record

    // Return the record as a JSON response
    return response()->json($emp);
}

// Update header ajax request
public function updateSettings_nfl4(Request $request) {
    // Prepare the data to be updated
    $empData = [
        'line' => $request->middletext_today,
        'home' => $request->date_today,
        'away' => $request->win_today,
        'day' => $request->loss_today
    ];

    // Update the record in the database
    $updated = DB::table('nfl4s')->where('id', $request->header_id)->update($empData);

    // Check if update was successful
    if ($updated) {
        return response()->json([
            'status' => 200,
            'message' => 'Settings updated successfully.'
        ]);
    } else {
        return response()->json([
            'status' => 500,
            'message' => 'Failed to update settings.'
        ]);
    }
}

// Header Wings Admin Methods
public function headerWings(Request $request){
    // Define all NFL divisions in the correct order
    $allDivisions = [
        'NFC East', 'NFC North', 'NFC South', 'NFC West',
        'AFC East', 'AFC North', 'AFC South', 'AFC West'
    ];
    
    // Get filter parameters from request
    $seasonType = $request->input('season_type', 'regseason');
    $year = $request->input('year', '2026');
    
    // Get divisions data filtered by season_type and year
    $divisions = DB::table('header_wings')
        ->where('season_type', $seasonType)
        ->where('year', $year)
        ->get();
    
    // If no data exists for this combination, create default entries
    if ($divisions->isEmpty()) {
        foreach ($allDivisions as $divName) {
            $conference = strpos($divName, 'NFC') !== false ? 'NFC' : 'AFC';
            DB::table('header_wings')->insert([
                'division_name' => $divName,
                'conference' => $conference,
                'season_type' => $seasonType,
                'year' => $year,
                'non_div_hf' => '0-0',
                'non_div_rf' => '0-0',
                'non_div_hd' => '0-0',
                'non_div_rd' => '0-0',
                'su' => '0-0',
                'ats' => '0-0',
                'ou' => '0-0',
                'h_favs' => '0-0',
                'dd_hf' => '0-0',
                'h_dogs' => '0-0',
                'r_favs' => '0-0',
                'r_dog' => '0-0',
                'dd_rf' => '0-0',
                'division_rank' => '',
                'division_full_name' => $divName . ' Division',
                'vs_divisions' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
        $divisions = DB::table('header_wings')
            ->where('season_type', $seasonType)
            ->where('year', $year)
            ->get();
    }
    
    // Order divisions according to the specified order
    $divisionsOrdered = collect($allDivisions)->map(function($divName) use ($divisions) {
        return $divisions->firstWhere('division_name', $divName);
    })->filter()->values();
    
    // Get available season types and years for the filter dropdowns
    $availableSeasons = DB::table('header_wings')
        ->select('season_type')
        ->distinct()
        ->orderBy('season_type')
        ->pluck('season_type');
    
    $availableYears = DB::table('header_wings')
        ->select('year')
        ->distinct()
        ->orderBy('year', 'desc')
        ->pluck('year');
    
    // Get all existing season_type and year combinations
    $existingCombinations = DB::table('header_wings')
        ->select('season_type', 'year')
        ->distinct()
        ->orderBy('year', 'desc')
        ->orderBy('season_type')
        ->get()
        ->map(function($item) {
            return [
                'value' => $item->season_type . '_' . $item->year,
                'label' => ucfirst($item->season_type) . ' ' . $item->year,
                'season_type' => $item->season_type,
                'year' => $item->year
            ];
        });
    
    // If this is an AJAX request just for combinations
    if ($request->ajax() && $request->has('get_combinations_only')) {
        return response()->json([
            'status' => 200,
            'combinations' => $existingCombinations
        ]);
    }
    
    return view('auth.admin.header-wings', [
        'divisions' => $divisionsOrdered,
        'allDivisions' => $allDivisions,
        'currentSeasonType' => $seasonType,
        'currentYear' => $year,
        'availableSeasons' => $availableSeasons,
        'availableYears' => $availableYears,
        'existingCombinations' => $existingCombinations
    ]);
}

public function headerWingsUpdate(Request $request){
    $validated = $request->validate([
        'id' => 'required|integer',
        'field' => 'required|string',
        'value' => 'nullable|string',
    ]);
    
    $id = $validated['id'];
    $field = $validated['field'];
    $value = $validated['value'] ?? '';

    $allowedFields = [
        'su', 'ats', 'ou', 'division_rank', 'division_full_name',
        'non_div_hf', 'non_div_rf', 'non_div_hd', 'non_div_rd',
        'h_favs', 'dd_hf', 'h_dogs', 'r_favs', 'r_dog', 'dd_rf',
        'vs_divisions',
    ];

    if (!in_array($field, $allowedFields, true)) {
        return response()->json([
            'status' => 400,
            'message' => 'Invalid field.'
        ]);
    }
    
    // Handle JSON fields
    if ($field === 'vs_divisions') {
        // Value is already JSON string, decode to validate
        $decoded = json_decode($value, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'status' => 400,
                'message' => 'Invalid JSON format.'
            ]);
        }
    }
    
    $exists = DB::table('header_wings')->where('id', $id)->exists();
    if (!$exists) {
        return response()->json(['status' => 404, 'message' => 'Record not found.']);
    }

    DB::table('header_wings')
        ->where('id', $id)
        ->update([
            $field => $value,
            'updated_at' => now()
        ]);

    return response()->json(['status' => 200, 'message' => 'Updated successfully.']);
}

public function headerWingsGet(Request $request){
    $id = $request->input('id');
    
    $division = DB::table('header_wings')
        ->where('id', $id)
        ->first();
    
    if ($division) {
        return response()->json([
            'status' => 200,
            'vs_divisions' => json_decode($division->vs_divisions, true) ?? []
        ]);
    } else {
        return response()->json([
            'status' => 404,
            'message' => 'Division not found.'
        ]);
    }
}

public function headerWingsGetData(Request $request){
    $seasonType = $request->input('season_type', 'regseason');
    $year = $request->input('year', '2026');
    
    // Define all NFL divisions in the correct order
    $allDivisions = [
        'NFC East', 'NFC North', 'NFC South', 'NFC West',
        'AFC East', 'AFC North', 'AFC South', 'AFC West'
    ];
    
    // Get divisions data filtered by season_type and year
    $divisions = DB::table('header_wings')
        ->where('season_type', $seasonType)
        ->where('year', $year)
        ->get();
    
    // Order divisions according to the specified order
    $divisionsOrdered = collect($allDivisions)->map(function($divName) use ($divisions) {
        return $divisions->firstWhere('division_name', $divName);
    })->filter()->values();
    
    // Return HTML partial for AJAX
    if ($request->ajax()) {
        $html = view('auth.admin.header-wings-partial', [
            'divisions' => $divisionsOrdered,
            'allDivisions' => $allDivisions
        ])->render();
        
        return response()->json([
            'status' => 200,
            'html' => $html
        ]);
    }
    
    return response()->json(['status' => 400, 'message' => 'Invalid request']);
}

public function headerWingsCheck(Request $request){
    $seasonType = $request->input('season_type');
    $year = $request->input('year');
    
    $exists = DB::table('header_wings')
        ->where('season_type', $seasonType)
        ->where('year', $year)
        ->exists();
    
    return response()->json([
        'exists' => $exists
    ]);
}

public function headerWingsCreate(Request $request){
    $validated = $request->validate([
        'season_type' => 'required|string|in:regseason,playoffs',
        'year' => 'required|string|size:4',
    ]);
    
    $allDivisions = [
        'NFC East', 'NFC North', 'NFC South', 'NFC West',
        'AFC East', 'AFC North', 'AFC South', 'AFC West'
    ];
    
    // Check if entries already exist
    $exists = DB::table('header_wings')
        ->where('season_type', $validated['season_type'])
        ->where('year', $validated['year'])
        ->exists();
    
    if ($exists) {
        return response()->json([
            'status' => 400,
            'message' => 'Entries for this combination already exist.'
        ]);
    }
    
    // Define default vs_divisions for each division (3 divisions each)
    $defaultVsDivisions = [
        'NFC East' => [
            ['division' => 'NFC East', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'NFC North', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC West', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0']
        ],
        'NFC North' => [
            ['division' => 'NFC North', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'NFC East', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC North', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0']
        ],
        'NFC South' => [
            ['division' => 'NFC South', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'NFC West', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC East', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0']
        ],
        'NFC West' => [
            ['division' => 'NFC West', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'NFC South', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC South', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0']
        ],
        'AFC East' => [
            ['division' => 'AFC East', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC North', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'NFC South', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0']
        ],
        'AFC North' => [
            ['division' => 'AFC North', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC East', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'NFC North', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0']
        ],
        'AFC South' => [
            ['division' => 'AFC South', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC West', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'NFC West', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0']
        ],
        'AFC West' => [
            ['division' => 'AFC West', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC South', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0'],
            ['division' => 'AFC East', 'hf' => '0-0', 'rf' => '0-0', 'hd' => '0-0', 'rd' => '0-0']
        ]
    ];
    
    // Create entries for all divisions
    foreach ($allDivisions as $divName) {
        $conference = strpos($divName, 'NFC') !== false ? 'NFC' : 'AFC';
        DB::table('header_wings')->insert([
            'division_name' => $divName,
            'conference' => $conference,
            'season_type' => $validated['season_type'],
            'year' => $validated['year'],
            'non_div_hf' => '0-0',
            'non_div_rf' => '0-0',
            'non_div_hd' => '0-0',
            'non_div_rd' => '0-0',
            'su' => '0-0',
            'ats' => '0-0',
            'ou' => '0-0',
            'h_favs' => '0-0',
            'dd_hf' => '0-0',
            'h_dogs' => '0-0',
            'r_favs' => '0-0',
            'r_dog' => '0-0',
            'dd_rf' => '0-0',
            'division_rank' => '',
            'division_full_name' => $divName . ' Division',
            'vs_divisions' => json_encode($defaultVsDivisions[$divName] ?? []),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
    
    return response()->json([
        'status' => 200,
        'message' => 'Entries created successfully.'
    ]);
}

// CFB 4-Core Admin Methods
public function cfb4(){
     $cfbTeamGroupings = app(CfbTop24Service::class)->cfb4Groupings();

     // Create a flat list of all team IDs from the groupings
     $allGroupedTeamIds = [];
     foreach ($cfbTeamGroupings as $group => $teamIds) {
         foreach ($teamIds as $teamId) {
             $allGroupedTeamIds[] = $teamId;
         }
     }

     // Perform the INNER JOIN between cfb4s and teams based on team_id and id
     $allTeamsWithCfb4 = DB::table('cfb4s')
     ->join('teams', 'cfb4s.team_id', '=', 'teams.team_id')
     ->select('cfb4s.id as cfb4s_id', 'cfb4s.team_id', 'cfb4s.Active', 'cfb4s.line', 'cfb4s.home', 'cfb4s.away', 'cfb4s.day', 'cfb4s.favs', 'cfb4s.dogs', 'cfb4s.Gtendy', 'cfb4s.GData', 'cfb4s.foe', 'cfb4s.foe_play', 'cfb4s.series', 'cfb4s.status', 'cfb4s.dup_line', 'cfb4s.game', 'teams.team_name', 'teams.logo') // Select specific columns to avoid conflicts
     ->where('cfb4s.game', 'today') // Additional condition on 'game yday/today'
     ->whereIn('cfb4s.team_id', $allGroupedTeamIds) // Filter by specific team IDs
     ->get();

     // Group teams by the specified groupings
     $teamsWithCfb4 = collect();
     foreach ($cfbTeamGroupings as $groupName => $teamIds) {
         foreach ($teamIds as $teamId) {
             $team = $allTeamsWithCfb4->where('team_id', $teamId)->first();
             if ($team) {
                 $team->conference = $groupName; // Use groupName as conference for display
                 $teamsWithCfb4->push($team);
             }
         }
     }

     // Perform the INNER JOIN between cfb4s and teams based on team_id and id for yesterday
     $allTeamsWithCfb4_yesterday = DB::table('cfb4s')
     ->join('teams', 'cfb4s.team_id', '=', 'teams.team_id')
     ->select('cfb4s.id as cfb4s_id', 'cfb4s.team_id', 'cfb4s.Active', 'cfb4s.line', 'cfb4s.home', 'cfb4s.away', 'cfb4s.day', 'cfb4s.favs', 'cfb4s.dogs', 'cfb4s.Gtendy', 'cfb4s.GData', 'cfb4s.foe', 'cfb4s.foe_play', 'cfb4s.series', 'cfb4s.status', 'cfb4s.dup_line', 'cfb4s.game', 'teams.team_name', 'teams.logo') // Select specific columns to avoid conflicts
     ->where('cfb4s.game', 'yesterday') // Additional condition on 'game yday/today'
     ->whereIn('cfb4s.team_id', $allGroupedTeamIds) // Filter by specific team IDs
     ->get();

     // Group teams by the specified groupings for yesterday
     $teamsWithCfb4_yesterday = collect();
     foreach ($cfbTeamGroupings as $groupName => $teamIds) {
         foreach ($teamIds as $teamId) {
             $team = $allTeamsWithCfb4_yesterday->where('team_id', $teamId)->first();
             if ($team) {
                 $team->conference = $groupName; // Use groupName as conference for display
                 $teamsWithCfb4_yesterday->push($team);
             }
         }
     }

     // Perform the INNER JOIN between cfb4s and teams based on team_id and id
     $total = DB::table('cfb4s')
     ->where('cfb4s.team_id', '-1') // Additional condition on 'game yday/today'
     ->get();

     // Get ALL teams from teams table with sport_id = 1 and league_id = 2 for Play On dropdown
     // This includes ALL teams, not just the ones in $cfbTeamGroupings
     $allCfbTeams = DB::table('teams')
         ->where('sport_id', 1)
         ->where('league_id', 2)
         ->select('team_id', 'team_name', 'logo')
         ->orderBy('team_name')
         ->get();

// dd( $teamsWithCfb4);
  return view('auth.admin.cfb4', compact('teamsWithCfb4','total','teamsWithCfb4_yesterday','cfbTeamGroupings','allCfbTeams'));
}

public function cfb4clear(Request $request)
{
    // Validate the incoming request
    $validated = $request->validate([
        'id' => 'required|string', // Ensure id is provided and is a string
    ]);

    // Check if the request_id is "alldata"
    if ($validated['id'] === 'alldata') {
        // Update records where game is 'today' and team_id is not 0
        DB::table('cfb4s')
            ->where('game', 'today')
            ->where('team_id', '!=', 0)
            ->where('team_id', '!=', -1)
            ->update([
                'line' => null,
                'home' => null,
                'away' => null,
                'day' => null,
                'favs' => null,
                'dogs' => null,
                'foe' => null,
                'foe_play' => null,
                'series' => null,
                'status' => null,
                'dup_line' => null,
                'Active' => 'no',
            ]);

        // Return a success response for clearing data with game = 'today' and team_id != 0
        return response()->json(['success' => true, 'message' => 'Data cleared successfully for game = today and team_id != 0']);
    }

    // For other cases, where specific team data needs to be cleared
    // The id sent is cfb4s_id (the id from cfb4s table), not team_id
    $team = DB::table('cfb4s')
        ->where('id', $validated['id'])
        ->where('game', 'today')
        ->first();

    if ($team) {
        // Update the specific team record to clear data
        DB::table('cfb4s')
            ->where('id', $validated['id'])
            ->where('game', 'today')
            ->update([
                'line' => null,
                'home' => null,
                'away' => null,
                'day' => null,
                'favs' => null,
                'dogs' => null,
                'foe' => null,
                'foe_play' => null,
                'series' => null,
                'status' => null,
                'dup_line' => null,
                'Active' => 'no',
            ]);

        // Return a success response for clearing the team data
        return response()->json(['success' => true, 'message' => 'Team data cleared successfully']);
    }

    // Return an error if the team does not exist
    return response()->json(['success' => false, 'message' => 'Team not found or game is not today']);
}

public function setyesterday_cfb4(Request $request)
{
    // Validate the incoming request, ensuring the action is legitimate
    $validated = $request->validate([
        '_token' => 'required',  // Ensure CSRF token is valid
    ]);

    try {
        // Step 1: Delete all existing records where 'game' column is 'yesterday'
        $deleted = DB::table('cfb4s')
            ->where('game', 'yesterday')
            ->delete();

        // Step 2: Update all existing records to set their game to 'yesterday'
        $updated = DB::table('cfb4s')
            ->where('team_id', '!=', -1) // Exclude team_id = -1 (total row)
            ->update([
                'game' => 'yesterday',
            ]);

        // Step 3: Copy all existing records to create fresh 'today' records with all data
        $copied = DB::table('cfb4s')
            ->where('team_id', '!=', -1) // Exclude team_id = -1 (total row)
            ->select('cfb4s.*')
            ->get()
            ->each(function ($record) {
                // Copy all existing columns from the original record
                $newData = (array) $record;

                // Ensure we create a fresh record
                unset($newData['id']);

                // Set the game column to 'today' for the new record
                $newData['game'] = 'today';

                // Insert a new record with the copied data
                DB::table('cfb4s')->insert($newData);
            });

        if ($updated && $copied) {
            return response()->json([
                'success' => true,
                'message' => 'Successfully moved data to yesterday and created fresh today records with all data'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No records were updated or copied'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }
}

public function cfb4update(Request $request)
{
    // Validate the incoming request
    $validated = $request->validate([
        'id' => 'required', // Just require the id to be present
        'column' => 'required|string', // Ensure column name is provided
        'value' => 'nullable',  // Allow null/empty values
    ]);

    try {
        // For foe column updates, handle differently
        if ($validated['column'] === 'foe') {
            // Convert empty string to null for foe field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the foe field directly
            $updated = DB::table('cfb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['foe' => $value]);
                
        } elseif ($validated['column'] === 'foe_play') {
            // Convert empty string to null for foe_play field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the foe_play field directly
            $updated = DB::table('cfb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['foe_play' => $value]);
                
        } elseif ($validated['column'] === 'status') {
            // Convert empty string to null for status field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the status field directly
            $updated = DB::table('cfb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['status' => $value, 'updated_at' => now()]);

        } elseif ($validated['column'] === 'series') {
            // Convert empty string to null for series field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the series field directly
            $updated = DB::table('cfb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['series' => $value]);

        } elseif ($validated['column'] === 'Gtendy') {
            // Convert empty string to null for Gtendy field
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Update the Gtendy field directly
            $updated = DB::table('cfb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['Gtendy' => $value]);

        } elseif ($validated['column'] === 'GData') {
            // Handle GData JSON column
            $value = empty($validated['value']) ? null : $validated['value'];
            
            // Validate JSON if value is provided
            if ($value !== null) {
                json_decode($value);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    return response()->json([
                        'success' => false, 
                        'message' => 'Invalid JSON format for GData'
                    ]);
                }
            }
            
            // Update the GData field directly
            $updated = DB::table('cfb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update(['GData' => $value]);

        } else {
            // For other columns, use the original logic
            DB::table('cfb4s')
                ->where('id', $validated['id'])
                ->where('game', 'today')
                ->update([$validated['column'] => $validated['value']]);
        }

        // Return a success response
        return response()->json(['success' => true, 'message' => 'Team updated successfully']);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'message' => 'Error updating: ' . $e->getMessage()
        ]);
    }
}

public function editTendencies($id)
{
    // Get the team data with GData
    $team = DB::table('cfb4s')
        ->join('teams', 'cfb4s.team_id', '=', 'teams.team_id')
        ->select('cfb4s.id as cfb4s_id', 'cfb4s.team_id', 'cfb4s.Gtendy', 'cfb4s.GData', 'teams.team_name')
        ->where('cfb4s.id', $id)
        ->where('cfb4s.game', 'today')
        ->first();
    
    if (!$team) {
        abort(404, 'Team not found');
    }
    
    // Parse GData JSON
    $gdata = [];
    if ($team->GData) {
        $decoded = json_decode($team->GData, true);
        if ($decoded && is_array($decoded)) {
            $gdata = $decoded;
        }
    }
    
    // Ensure all arrays exist
    if (!isset($gdata['g1']) || !is_array($gdata['g1'])) $gdata['g1'] = [];
    if (!isset($gdata['g2']) || !is_array($gdata['g2'])) $gdata['g2'] = [];
    if (!isset($gdata['g3']) || !is_array($gdata['g3'])) $gdata['g3'] = [];
    
    // Ensure each array has at least 3 items
    while (count($gdata['g1']) < 3) {
        $gdata['g1'][] = ['sequence' => '', 'description' => '', 'image_url' => '', 'active' => false];
    }
    while (count($gdata['g2']) < 3) {
        $gdata['g2'][] = ['sequence' => '', 'description' => '', 'image_url' => '', 'active' => false];
    }
    while (count($gdata['g3']) < 3) {
        $gdata['g3'][] = ['sequence' => '', 'description' => '', 'image_url' => '', 'active' => false];
    }
    
    return view('auth.admin.edit-tendencies', compact('team', 'gdata'));
}

public function saveTendencies(Request $request, $id)
{
    try {
        // Get raw data from request
        $g1 = $request->input('g1', []);
        $g2 = $request->input('g2', []);
        $g3 = $request->input('g3', []);
        $gtendy = $request->input('gtendy');
        
        // Build GData structure - ensure all items are included even if empty
        $gdata = [
            'g1' => [],
            'g2' => [],
            'g3' => []
        ];
        
        // Process each group
        foreach (['g1', 'g2', 'g3'] as $group) {
            $groupData = $request->input($group, []);
            if (is_array($groupData)) {
                foreach ($groupData as $item) {
                    if (is_array($item)) {
                        $gdata[$group][] = [
                            'sequence' => $item['sequence'] ?? '',
                            'description' => $item['description'] ?? '',
                            'image_url' => $item['image_url'] ?? '',
                            'active' => isset($item['active']) && ($item['active'] == '1' || $item['active'] == 1 || $item['active'] === true) ? true : false
                        ];
                    }
                }
            }
        }
        
        // Ensure at least 3 items in each array (pad with empty if needed)
        foreach (['g1', 'g2', 'g3'] as $group) {
            while (count($gdata[$group]) < 3) {
                $gdata[$group][] = [
                    'sequence' => '',
                    'description' => '',
                    'image_url' => '',
                    'active' => false
                ];
            }
        }
        
        // Convert to JSON (compact format)
        $gdataJson = json_encode($gdata);
        
        // Update database
        $updateData = ['GData' => $gdataJson];
        if ($gtendy && in_array($gtendy, ['G1', 'G2', 'G3'])) {
            $updateData['Gtendy'] = $gtendy;
        }
        
        DB::table('cfb4s')
            ->where('id', $id)
            ->where('game', 'today')
            ->update($updateData);
        
        return response()->json([
            'success' => true,
            'message' => 'Tendencies saved successfully',
            'data' => $gdata // Return saved data for debugging
        ]);
        
    } catch (\Exception $e) {
    return response()->json([
        'success' => false,
        'message' => 'Error saving tendencies: ' . $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
    }
}


public function getBoxes($id)
{
    try {
        // Get the team data with BoxesData and RushingStats
        $team = DB::table('cfb4s')
            ->select('id', 'team_id', 'BoxesData', 'RushingStats')
            ->where('id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }
        
        // Parse BoxesData JSON
        $boxesData = [];
        if ($team->BoxesData) {
            $decoded = json_decode($team->BoxesData, true);
            if ($decoded && is_array($decoded)) {
                $boxesData = $decoded;
            }
        }
        
        // Parse RushingStats JSON and add to boxesData
        if ($team->RushingStats) {
            $rushingDecoded = json_decode($team->RushingStats, true);
            if ($rushingDecoded && is_array($rushingDecoded)) {
                $boxesData['rushing_stats'] = $rushingDecoded;
            }
        }
        
        return response()->json([
            'success' => true,
            'data' => $boxesData
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function saveBoxes(Request $request, $id)
{
    try {
        $boxesData = $request->input('boxes_data', []);
        
        if (empty($boxesData)) {
            return response()->json([
                'success' => false,
                'message' => 'No data provided to save'
            ], 400);
        }
        
        // Extract RushingStats from boxesData
        $rushingStats = [];
        if (isset($boxesData['rushing_stats']) && is_array($boxesData['rushing_stats'])) {
            $rushingStats = $boxesData['rushing_stats'];
            unset($boxesData['rushing_stats']); // Remove from boxesData
        }
        
        // Convert to JSON
        $boxesDataJson = json_encode($boxesData);
        $rushingStatsJson = json_encode($rushingStats); // Always encode, even if empty
        
        // Find the record first to verify it exists
        $record = DB::table('cfb4s')
            ->where('id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found for ID: ' . $id
            ], 404);
        }
        
        // Prepare update data - always include RushingStats
        $updateData = [
            'BoxesData' => $boxesDataJson,
            'RushingStats' => $rushingStatsJson
        ];
        
        // Update the BoxesData and RushingStats columns
        $updated = DB::table('cfb4s')
            ->where('id', $id)
            ->where('game', 'today')
            ->update($updateData);
        
        if ($updated === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update database. BoxesData or RushingStats column may not exist. Please run migration.'
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Boxes data saved successfully',
            'data' => array_merge($boxesData, ['rushing_stats' => $rushingStats])
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error saving boxes data: ' . $e->getMessage(), [
            'id' => $id,
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error saving boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function editNfl4Tendencies($id)
{
    // Get the team data with GData
    $team = DB::table('nfl4s')
        ->join('teams', 'nfl4s.team_id', '=', 'teams.id')
        ->select('nfl4s.id as nfl4s_id', 'nfl4s.team_id', 'nfl4s.Gtendy', 'nfl4s.GData', 'teams.team_name')
        ->where('nfl4s.id', $id)
        ->where('nfl4s.game', 'today')
        ->first();
    
    if (!$team) {
        abort(404, 'Team not found');
    }
    
    // Parse GData JSON
    $gdata = [];
    if ($team->GData) {
        $decoded = json_decode($team->GData, true);
        if ($decoded && is_array($decoded)) {
            $gdata = $decoded;
        }
    }
    
    // Ensure all arrays exist
    if (!isset($gdata['g1']) || !is_array($gdata['g1'])) $gdata['g1'] = [];
    if (!isset($gdata['g2']) || !is_array($gdata['g2'])) $gdata['g2'] = [];
    if (!isset($gdata['g3']) || !is_array($gdata['g3'])) $gdata['g3'] = [];
    
    // Ensure each array has at least 4 items (for NFL4)
    while (count($gdata['g1']) < 4) {
        $gdata['g1'][] = ['sequence' => '', 'description' => '', 'image_url' => '', 'active' => false];
    }
    while (count($gdata['g2']) < 4) {
        $gdata['g2'][] = ['sequence' => '', 'description' => '', 'image_url' => '', 'active' => false];
    }
    while (count($gdata['g3']) < 4) {
        $gdata['g3'][] = ['sequence' => '', 'description' => '', 'image_url' => '', 'active' => false];
    }
    
    return view('auth.admin.edit-tendencies-nfl4', compact('team', 'gdata'));
}

public function saveNfl4Tendencies(Request $request, $id)
{
    try {
        // Get raw data from request
        $g1 = $request->input('g1', []);
        $g2 = $request->input('g2', []);
        $g3 = $request->input('g3', []);
        $gtendy = $request->input('gtendy');
        
        // Build GData structure - ensure all items are included even if empty
        $gdata = [
            'g1' => [],
            'g2' => [],
            'g3' => []
        ];
        
        // Process each group
        foreach (['g1', 'g2', 'g3'] as $group) {
            $groupData = $request->input($group, []);
            if (is_array($groupData)) {
                foreach ($groupData as $item) {
                    if (is_array($item)) {
                        $gdata[$group][] = [
                            'sequence' => $item['sequence'] ?? '',
                            'description' => $item['description'] ?? '',
                            'image_url' => $item['image_url'] ?? '',
                            'active' => isset($item['active']) && ($item['active'] == '1' || $item['active'] == 1 || $item['active'] === true) ? true : false
                        ];
                    }
                }
            }
        }
        
        // Ensure at least 4 items in each array (pad with empty if needed) - for NFL4
        foreach (['g1', 'g2', 'g3'] as $group) {
            while (count($gdata[$group]) < 4) {
                $gdata[$group][] = [
                    'sequence' => '',
                    'description' => '',
                    'image_url' => '',
                    'active' => false
                ];
            }
        }
        
        // Convert to JSON (compact format)
        $gdataJson = json_encode($gdata);
        
        // Update database
        $updateData = ['GData' => $gdataJson];
        if ($gtendy && in_array($gtendy, ['G1', 'G2', 'G3'])) {
            $updateData['Gtendy'] = $gtendy;
        }
        
        DB::table('nfl4s')
            ->where('id', $id)
            ->where('game', 'today')
            ->update($updateData);
        
        return response()->json([
            'success' => true,
            'message' => 'Tendencies saved successfully',
            'data' => $gdata // Return saved data for debugging
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error saving tendencies: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
}

public function getNfl4Boxes($id)
{
    try {
        // Get the team data with BoxesData, RushingStats, Gtendy, and GData
        $team = DB::table('nfl4s')
            ->select('id', 'team_id', 'BoxesData', 'RushingStats', 'Gtendy', 'GData')
            ->where('id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }
        
        // Parse BoxesData JSON
        $boxesData = [];
        if ($team->BoxesData) {
            $decoded = json_decode($team->BoxesData, true);
            if ($decoded && is_array($decoded)) {
                $boxesData = $decoded;
            }
        }
        
        // Parse RushingStats JSON and add to boxesData
        if ($team->RushingStats) {
            $rushingDecoded = json_decode($team->RushingStats, true);
            if ($rushingDecoded && is_array($rushingDecoded)) {
                $boxesData['rushing_stats'] = $rushingDecoded;
            }
        }
        
        // Add Gtendy and GData to response
        $boxesData['gtendy'] = $team->Gtendy ?? '';
        if ($team->GData) {
            $gdataDecoded = json_decode($team->GData, true);
            if ($gdataDecoded && is_array($gdataDecoded)) {
                $boxesData['gdata'] = $gdataDecoded;
            } else {
                $boxesData['gdata'] = ['g1' => [], 'g2' => [], 'g3' => []];
            }
        } else {
            $boxesData['gdata'] = ['g1' => [], 'g2' => [], 'g3' => []];
        }
        
        return response()->json([
            'success' => true,
            'data' => $boxesData
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function getNfl4Boxestest($id)
{
    try {
        // Get the team data with BoxesData and RushingStats
        $team = DB::table('nfl4s_test')
            ->select('id', 'team_id', 'BoxesData', 'RushingStats')
            ->where('id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$team) {
            return response()->json([
                'success' => false,
                'message' => 'Team not found'
            ], 404);
        }
        
        // Parse BoxesData JSON
        $boxesData = [];
        if ($team->BoxesData) {
            $decoded = json_decode($team->BoxesData, true);
            if ($decoded && is_array($decoded)) {
                $boxesData = $decoded;
            }
        }
        
        // Parse RushingStats JSON and add to boxesData
        if ($team->RushingStats) {
            $rushingDecoded = json_decode($team->RushingStats, true);
            if ($rushingDecoded && is_array($rushingDecoded)) {
                $boxesData['rushing_stats'] = $rushingDecoded;
            }
        }
        
        return response()->json([
            'success' => true,
            'data' => $boxesData
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading boxes data: ' . $e->getMessage()
        ], 500);
    }
}
public function saveNfl4Boxes(Request $request, $id)
{
    try {
        $boxesData = $request->input('boxes_data', []);
        
        if (empty($boxesData)) {
            return response()->json([
                'success' => false,
                'message' => 'No data provided to save'
            ], 400);
        }
        
        // Extract RushingStats from boxesData
        $rushingStats = [];
        if (isset($boxesData['rushing_stats']) && is_array($boxesData['rushing_stats'])) {
            $rushingStats = $boxesData['rushing_stats'];
            unset($boxesData['rushing_stats']); // Remove from boxesData
        }
        
        // Extract Gtendy and GData from boxesData
        $gtendy = isset($boxesData['gtendy']) ? $boxesData['gtendy'] : null;
        $gdata = isset($boxesData['gdata']) ? $boxesData['gdata'] : null;
        unset($boxesData['gtendy'], $boxesData['gdata']); // Remove from boxesData
        
        // Convert to JSON
        $boxesDataJson = json_encode($boxesData);
        $rushingStatsJson = json_encode($rushingStats); // Always encode, even if empty
        $gdataJson = $gdata ? json_encode($gdata) : null;
        
        // Find the record first to verify it exists
        $record = DB::table('nfl4s')
            ->where('id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found for ID: ' . $id
            ], 404);
        }
        
        // Prepare update data
        $updateData = ['BoxesData' => $boxesDataJson];
        if ($rushingStatsJson !== null) {
            $updateData['RushingStats'] = $rushingStatsJson;
        }
        if ($gtendy && in_array($gtendy, ['G1', 'G2', 'G3'])) {
            $updateData['Gtendy'] = $gtendy;
        }
        if ($gdataJson !== null) {
            $updateData['GData'] = $gdataJson;
        }
        
        // Update the BoxesData, RushingStats, Gtendy, and GData columns
        $updated = DB::table('nfl4s')
            ->where('id', $id)
            ->where('game', 'today')
            ->update($updateData);
        
        if ($updated === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update database. BoxesData or RushingStats column may not exist. Please run migration.'
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Boxes data saved successfully',
            'data' => array_merge($boxesData, ['rushing_stats' => $rushingStats])
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error saving NFL4 boxes data: ' . $e->getMessage(), [
            'id' => $id,
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error saving boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function getNfl4Teams()
{
    try {
        $teams = DB::table('teams')
            ->where('league_id', 1) // NFL league_id
            ->where('sport_id', 1) // Football sport_id
            ->select('id', 'team_id', 'team_name', 'team_fullname', 'team_abbreviation', 'logo')
            ->get();
        
        return response()->json([
            'success' => true,
            'teams' => $teams
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error loading teams: ' . $e->getMessage()
        ], 500);
    }
}

public function getAllNfl4Boxes()
{
    try {
        // Define NFL divisions
        $nflDivisions = [
            'NFC East' => ['Dallas', 'NY Giants', 'Philadelphia', 'Washington'],
            'NFC North' => ['Chicago', 'Detroit', 'Green Bay', 'Minnesota'],
            'NFC South' => ['Atlanta', 'Carolina', 'New Orleans', 'Tampa Bay'],
            'NFC West' => ['Arizona', 'LA Rams', 'San Francisco', 'Seattle'],
            'AFC East' => ['Buffalo', 'Miami', 'New England', 'NY Jets'],
            'AFC North' => ['Baltimore', 'Cincinnati', 'Cleveland', 'Pittsburgh'],
            'AFC South' => ['Houston', 'Indianapolis', 'Jacksonville', 'Tennessee'],
            'AFC West' => ['Denver', 'Kansas City', 'LAChargers', 'Raiders']
        ];
        
        // Get all NFL teams with their boxes data
        $allTeams = DB::table('nfl4s')
            ->join('teams', 'nfl4s.team_id', '=', 'teams.id')
            ->select('nfl4s.id as nfl4s_id', 'nfl4s.team_id', 'nfl4s.BoxesData', 'nfl4s.RushingStats', 'nfl4s.Gtendy', 'nfl4s.GData', 'teams.team_name', 'teams.team_fullname', 'teams.logo', 'teams.id as teams_id')
            ->where('nfl4s.game', 'today')
            ->where('teams.league_id', 1)
            ->where('teams.sport_id', 1)
            ->get();
        
        \Log::info('getAllNfl4Boxes - Total teams found: ' . $allTeams->count());
        
        // If no teams found, return empty array
        if ($allTeams->isEmpty()) {
            \Log::warning('getAllNfl4Boxes - No teams found in nfl4s table with game=today');
            return response()->json([
                'success' => true,
                'teams' => [],
                'count' => 0,
                'message' => 'No teams found. Make sure you have teams in the nfl4s table with game = "today".'
            ]);
        }
        
        // Create a map of team_name to team data (handle both LA Chargers and LAChargers)
        $teamsByName = [];
        foreach ($allTeams as $team) {
            $teamName = $team->team_name;
            // Store with original name
            $teamsByName[$teamName] = $team;
            // Also store with alternative name for matching
            if ($teamName === 'LA Chargers') {
                $teamsByName['LAChargers'] = $team;
            } elseif ($teamName === 'LAChargers') {
                $teamsByName['LA Chargers'] = $team;
            }
        }
        
        // Track which teams have been added
        $addedTeamIds = [];
        
        // Group teams by division in the specified order
        $allTeamsData = [];
        foreach ($nflDivisions as $division => $teamNames) {
            foreach ($teamNames as $teamName) {
                // Try both names
                $team = null;
                if (isset($teamsByName[$teamName])) {
                    $team = $teamsByName[$teamName];
                } elseif ($teamName === 'LAChargers' && isset($teamsByName['LA Chargers'])) {
                    $team = $teamsByName['LA Chargers'];
                } elseif ($teamName === 'LA Chargers' && isset($teamsByName['LAChargers'])) {
                    $team = $teamsByName['LAChargers'];
                }
                
                if ($team) {
                    $addedTeamIds[] = $team->nfl4s_id;
                    
                    $teamData = [
                        'team_id' => $team->team_id,
                        'nfl4s_id' => $team->nfl4s_id,
                        'team_name' => $team->team_name,
                        'team_fullname' => $team->team_fullname,
                        'logo' => $team->logo,
                        'division' => $division,
                    ];
                    
                    // Parse BoxesData JSON
                    if ($team->BoxesData) {
                        $decoded = json_decode($team->BoxesData, true);
                        if ($decoded && is_array($decoded)) {
                            $teamData = array_merge($teamData, $decoded);
                        }
                    }
                    
                    // Parse RushingStats JSON
                    if ($team->RushingStats) {
                        $rushingDecoded = json_decode($team->RushingStats, true);
                        if ($rushingDecoded && is_array($rushingDecoded)) {
                            $teamData['rushing_stats'] = $rushingDecoded;
                        }
                    }
                    
                    // Parse GData JSON
                    $gdata = [];
                    if ($team->GData) {
                        $gdataDecoded = json_decode($team->GData, true);
                        if ($gdataDecoded && is_array($gdataDecoded)) {
                            $gdata = $gdataDecoded;
                        }
                    }
                    $teamData['gtendy'] = $team->Gtendy ?? '';
                    $teamData['gdata'] = $gdata;
                    
                    $allTeamsData[] = $teamData;
                }
            }
        }
        
        // Add any remaining teams that weren't in the division list
        foreach ($allTeams as $team) {
            if (!in_array($team->nfl4s_id, $addedTeamIds)) {
                $teamData = [
                    'team_id' => $team->team_id,
                    'nfl4s_id' => $team->nfl4s_id,
                    'team_name' => $team->team_name,
                    'team_fullname' => $team->team_fullname,
                    'logo' => $team->logo,
                    'division' => 'Other',
                ];
                
                // Parse BoxesData JSON
                if ($team->BoxesData) {
                    $decoded = json_decode($team->BoxesData, true);
                    if ($decoded && is_array($decoded)) {
                        $teamData = array_merge($teamData, $decoded);
                    }
                }
                
                // Parse RushingStats JSON
                if ($team->RushingStats) {
                    $rushingDecoded = json_decode($team->RushingStats, true);
                    if ($rushingDecoded && is_array($rushingDecoded)) {
                        $teamData['rushing_stats'] = $rushingDecoded;
                    }
                }
                
                // Parse GData JSON
                $gdata = [];
                if ($team->GData) {
                    $gdataDecoded = json_decode($team->GData, true);
                    if ($gdataDecoded && is_array($gdataDecoded)) {
                        $gdata = $gdataDecoded;
                    }
                }
                $teamData['gtendy'] = $team->Gtendy ?? '';
                $teamData['gdata'] = $gdata;
                
                $allTeamsData[] = $teamData;
            }
        }
        
        \Log::info('getAllNfl4Boxes - Teams processed: ' . count($allTeamsData));
        
        return response()->json([
            'success' => true,
            'teams' => $allTeamsData,
            'count' => count($allTeamsData)
        ]);
        
    } catch (\Exception $e) {
        \Log::error('getAllNfl4Boxes Error: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error loading all teams boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function saveAllNfl4Boxes(Request $request)
{
    try {
        // Read JSON data from request body (sent as application/json)
        $requestData = $request->json()->all();
        $teamsData = $requestData['teams_data'] ?? [];
        
        if (empty($teamsData) || !is_array($teamsData)) {
            return response()->json([
                'success' => false,
                'message' => 'No teams data provided to save'
            ], 400);
        }
        
        $savedCount = 0;
        $errors = [];
        
        foreach ($teamsData as $teamId => $teamData) {
            if (!$teamId) {
                continue;
            }
            
            // Extract data for this team
            $boxesData = [];
            $rushingStats = [];
            
            // Extract rushing_stats
            if (isset($teamData['rushing_stats']) && is_array($teamData['rushing_stats'])) {
                $rushingStats = $teamData['rushing_stats'];
            }
            
            // Extract tendencies (gtendy, gdata)
            $gtendy = $teamData['gtendy'] ?? '';
            $gdata = $teamData['gdata'] ?? [];
            
            // Extract boxes data (q3, all_foes, division_data)
            if (isset($teamData['q3']) && is_array($teamData['q3'])) {
                $boxesData['q3'] = $teamData['q3'];
            }
            if (isset($teamData['all_foes']) && is_array($teamData['all_foes'])) {
                $boxesData['all_foes'] = $teamData['all_foes'];
            }
            if (isset($teamData['division_data']) && is_array($teamData['division_data'])) {
                $boxesData['division_data'] = $teamData['division_data'];
            }
            
            // Convert to JSON
            $boxesDataJson = json_encode($boxesData);
            $rushingStatsJson = json_encode($rushingStats);
            $gdataJson = json_encode($gdata);
            
            // Prepare update data
            $updateData = [
                'BoxesData' => $boxesDataJson,
                'RushingStats' => $rushingStatsJson,
            ];
            
            if ($gtendy && in_array($gtendy, ['G1', 'G2', 'G3'])) {
                $updateData['Gtendy'] = $gtendy;
            }
            if ($gdataJson !== null) {
                $updateData['GData'] = $gdataJson;
            }
            
            // Update the record - teamId here is nfl4s.id
            $updated = DB::table('nfl4s')
                ->where('id', $teamId)
                ->where('game', 'today')
                ->update($updateData);
            
            if ($updated !== false) {
                $savedCount++;
            } else {
                $errors[] = "Failed to update team_id: $teamId";
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Successfully saved $savedCount team(s)",
            'saved_count' => $savedCount,
            'errors' => $errors
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error saving all NFL4 boxes data: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error saving all teams boxes data: ' . $e->getMessage()
        ], 500);
    }
}

public function getNfl4BackpageData(Request $request)
{
    try {
        $year = (int) $request->query('year', \App\Services\NflTouchdown\NflBackpageService::defaultYear());
        $data = app(\App\Services\NflTouchdown\NflBackpageService::class)->load($year);

        return response()->json([
            'status' => true,
            'success' => true,
            'message' => 'Backpage data loaded',
            'data' => $data,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'success' => false,
            'message' => 'Error loading backpage data: ' . $e->getMessage(),
            'errors' => [],
        ], 500);
    }
}

public function saveNfl4BackpageData(Request $request)
{
    try {
        $year = (int) $request->input('year', \App\Services\NflTouchdown\NflBackpageService::defaultYear());
        $backpageData = $request->input('backpage_data', []);

        if (! is_array($backpageData) || empty($backpageData)) {
            return response()->json([
                'status' => false,
                'success' => false,
                'message' => 'No data provided to save',
                'errors' => [],
            ], 400);
        }

        $data = app(\App\Services\NflTouchdown\NflBackpageService::class)->save($year, $backpageData);

        return response()->json([
            'status' => true,
            'success' => true,
            'message' => 'Backpage data saved successfully',
            'data' => $data,
        ]);
    } catch (\Exception $e) {
        \Log::error('Error saving NFL4 backpage data: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json([
            'status' => false,
            'success' => false,
            'message' => 'Error saving backpage data: ' . $e->getMessage(),
            'errors' => [],
        ], 500);
    }
}

public function ensureNfl4BackpageYear(Request $request)
{
    $year = (int) $request->input('year', 0);
    if ($year < 2000 || $year > 2100) {
        return response()->json([
            'status' => false,
            'message' => 'Enter a valid year (2000–2100).',
            'errors' => ['year' => ['Invalid year']],
        ], 422);
    }

    try {
        $data = app(\App\Services\NflTouchdown\NflBackpageService::class)->ensureYear($year);

        return response()->json([
            'status' => true,
            'message' => 'Year ' . $year . ' ready.',
            'data' => $data,
        ]);
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'status' => false,
            'message' => 'Unable to add year.',
            'errors' => [],
        ], 500);
    }
}

public function getNfl4OtTallies(Request $request)
{
    $year = (int) $request->query('year', \App\Services\NflTouchdown\NflOtTalliesService::defaultYear());
    $service = app(\App\Services\NflTouchdown\NflOtTalliesService::class);
    $data = $service->load($year);
    $data['years'] = $service->listYears();

    return response()->json([
        'status' => true,
        'message' => 'OT tallies loaded',
        'data' => $data,
    ]);
}

public function saveNfl4OtTallies(Request $request)
{
    $year = (int) $request->input('year', \App\Services\NflTouchdown\NflOtTalliesService::defaultYear());
    $records = $request->input('records', []);
    if (! is_array($records)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid records payload.',
            'errors' => [],
        ], 422);
    }

    try {
        $service = app(\App\Services\NflTouchdown\NflOtTalliesService::class);
        $data = $service->save($year, $records);
        $data['years'] = $service->listYears();

        return response()->json([
            'status' => true,
            'message' => 'OT tallies saved.',
            'data' => $data,
        ]);
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'status' => false,
            'message' => 'Unable to save OT tallies.',
            'errors' => [],
        ], 500);
    }
}

public function ensureNfl4OtTalliesYear(Request $request)
{
    $year = (int) $request->input('year', 0);
    if ($year < 2000 || $year > 2100) {
        return response()->json([
            'status' => false,
            'message' => 'Enter a valid year (2000–2100).',
            'errors' => ['year' => ['Invalid year']],
        ], 422);
    }

    try {
        $service = app(\App\Services\NflTouchdown\NflOtTalliesService::class);
        $data = $service->ensureYear($year);
        $data['years'] = $service->listYears();

        return response()->json([
            'status' => true,
            'message' => 'Year ' . $year . ' ready.',
            'data' => $data,
        ]);
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'status' => false,
            'message' => 'Unable to add year.',
            'errors' => [],
        ], 500);
    }
}

///TESTT

public function saveNfl4Boxestest(Request $request, $id)
{
    try {
        $boxesData = $request->input('boxes_data', []);
        
        if (empty($boxesData)) {
            return response()->json([
                'success' => false,
                'message' => 'No data provided to save'
            ], 400);
        }
        
        // Extract RushingStats from boxesData
        $rushingStats = null;
        if (isset($boxesData['rushing_stats'])) {
            $rushingStats = $boxesData['rushing_stats'];
            unset($boxesData['rushing_stats']); // Remove from boxesData
        }
        
        // Convert to JSON
        $boxesDataJson = json_encode($boxesData);
        $rushingStatsJson = $rushingStats ? json_encode($rushingStats) : null;
        
        // Find the record first to verify it exists
        $record = DB::table('nfl4s')
            ->where('id', $id)
            ->where('game', 'today')
            ->first();
        
        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found for ID: ' . $id
            ], 404);
        }
        
        // Prepare update data - always include RushingStats
        $updateData = [
            'BoxesData' => $boxesDataJson,
            'RushingStats' => $rushingStatsJson
        ];
        
        // Update the BoxesData and RushingStats columns
        $updated = DB::table('nfl4s')
            ->where('id', $id)
            ->where('game', 'today')
            ->update($updateData);
        
        if ($updated === false) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update database. BoxesData or RushingStats column may not exist. Please run migration.'
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Boxes data saved successfully',
            'data' => array_merge($boxesData, ['rushing_stats' => $rushingStats])
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error saving NFL4 boxes data: ' . $e->getMessage(), [
            'id' => $id,
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error saving boxes data: ' . $e->getMessage()
        ], 500);
    }
}


///TESTT
public function fetchSettings_cfb4(Request $request) {
    // Get the 'game' parameter from the request, default to 'today' if not provided
    $game = $request->get('game');
    
    // Query to fetch records based on the team_id and game date
    $employees = DB::table('cfb4s')
        ->where('team_id', 0)
        ->where('game', $game)  // Filter based on 'game' column (today or yesterday)
        ->get();

    // Generate the HTML output
    $output = '';
    if ($employees->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead> 
            <tr>
                <th>Middle Text</th>
                <th>Date</th>
                <th>Win</th>
                <th>Loss</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>';
        
        foreach ($employees as $employee) {
            $output .= '<tr>
                <td>' . $employee->line . '</td>
                <td>' . $employee->home . '</td>
                <td>' . $employee->away . '</td>
                <td>' . $employee->day . '</td>
                <td>
                    <a href="#" id="' . $employee->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
            </tr>';
        }
        $output .= '</tbody></table>';
    } else {
        $output = '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
            No record in the database!
        </div>';
    }

    return response()->json($output);
}

public function editSettings_cfb4(Request $request) {
    // Get the ID from the request
    $id = $request->id;

    // Use the where method to find the record by ID
    $emp = DB::table('cfb4s')->where('id', $id)->first();  // Use first() to get a single record

    // Return the record as a JSON response
    return response()->json($emp);
}

// Update header ajax request
public function updateSettings_cfb4(Request $request) {
    // Prepare the data to be updated
    $empData = [
        'line' => $request->middletext_today,
        'home' => $request->date_today,
        'away' => $request->win_today,
        'day' => $request->loss_today
    ];

    // Update the record in the database
    $updated = DB::table('cfb4s')->where('id', $request->header_id)->update($empData);

    // Check if update was successful
    if ($updated) {
        return response()->json([
            'status' => 200,
            'message' => 'Settings updated successfully.'
        ]);
    } else {
        return response()->json([
            'status' => 500,
            'message' => 'Failed to update settings.'
        ]);
    }
}




 
// todays tab
public function fetchAll() {
    $employee = DB::table('teams') 
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Good') // Additional condition on 'team_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_bad() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Bad') // Additional condition on 'team_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_ugly() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Ugly') // Additional condition on 'team_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}



public function fetchAll_misc() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'Misc') // Additional condition on 'team_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_misc_ou() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'Misc_ou') // Additional condition on 'team_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

// yesterday tab
public function fetchAll_yday() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Good') // Additional condition on 'team_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>'; 
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_bad_yday() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Bad') // Additional condition on 'team_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_ugly_yday() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Ugly') // Additional condition on 'team_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}



public function fetchAll_misc_yday() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'Misc') // Additional condition on 'team_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_misc_yday_ou() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'Misc_ou') // Additional condition on 'team_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


// NFL SETTINGS
// todays tab
public function fetchAll_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Good') // Additional condition on 'team_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_bad_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Bad') // Additional condition on 'team_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_ugly_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Ugly') // Additional condition on 'team_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_misc_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'Misc') // Additional condition on 'team_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
               switch ($rs->status) {
                   case 'Win':
                       $image_display = 'money.png';
                       break;
                   case 'Loss':
                       $image_display = 'trash.png';
                       break;
                   case 'Rain':
                       $image_display = 'rain.png';
                       break;
                   case 'Rain1':
                       $image_display = 'rain1.png';
                       break;
                   case 'Push':
                       $image_display = 'push.png';
                       break;
                   case 'Ghost':
                       $image_display = 'ghost.png';
                       break;
                   default:
                       $image_display = 'null.png'; 
                       break;
               }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


// yesterday tab
public function fetchAll_yday_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id',1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Good') // Additional condition on 'team_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>'; 
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_bad_yday_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Bad') // Additional condition on 'team_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_ugly_yday_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Ugly') // Additional condition on 'team_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_misc_yday_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'Misc') // Additional condition on 'team_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . 	'Misc' . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}
public function fetchAll_misc_nfl_ou() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'Misc_ou') // Additional condition on 'team_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . 	'Misc' . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_misc_nfl_ou_yday() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nflmins.category', 'Misc_ou') // Additional condition on 'team_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . 'Misc' . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchSettings_nfl() {
           $employee = DB::table('nflmins')
            ->where('team_id', 506) // Condition on 'team_id'
            ->where('game', 'today') // Condition on 'game yday/today'
            ->get();


        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>

                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}

public function fetchSettings_yday_nfl() {
           $employee = DB::table('nflmins')
            ->where('team_id', 506) // Condition on 'team_id'
            ->where('game', 'yesterday') // Condition on 'game yday/today'
            ->get();


        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>

                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}


// CFB SETTINGS
// todays tab
public function fetchAll_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Good') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_tvbad_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The TV Bad') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_tvgood_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The TV Good') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Good') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_tvgood_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The TV Good') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}



public function fetchAll_tvbad_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The TV Bad') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_bad_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Bad') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}



public function fetchAll_bad_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Bad') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_ugly_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Ugly') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}



public function fetchAll_ugly_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Ugly') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}




public function fetchAll_misc_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'Misc') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) { 
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_misc_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'Misc') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) { 
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}




public function fetchAll_misc_cfb_ou() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'Misc_ou') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) { 
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . 'Misc' . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_misc_cbb_ou() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'Misc_ou') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) { 
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . 'Misc' . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_misc_cfb_ou_yday() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'Misc_ou') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) { 
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . 'Misc' . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}
public function fetchAll_misc_cbb_ou_yday() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'Misc_ou') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) { 
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . 'Misc' . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


// yesterday tab
public function fetchAll_yday_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id',1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Good') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>'; 
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_tvbad_yday_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id',1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The TV Bad') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>'; 
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_tvgood_yday_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id',1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The TV Good') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>'; 
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


// yesterday tab
public function fetchAll_yday_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id',2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Good') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>'; 
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_tvgood_yday_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id',2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The TV Good') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>'; 
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_tvbad_yday_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id',2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The TV Bad') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>'; 
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_bad_yday_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Bad') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_bad_yday_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Bad') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_ugly_yday_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Ugly') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_ugly_yday_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id',2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Ugly') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_misc_yday_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'Misc') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}



public function fetchAll_misc_yday_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'Misc') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

             $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchSettings_cfb() {
           $employee = DB::table('cfbmins')
            ->where('team_id', 506) // Condition on 'team_id'
            ->where('game', 'today') // Condition on 'game yday/today'
            ->get();


        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>

                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}


public function fetchSettings_cbb() {
    $employee = DB::table('cbbmins')
     ->where('team_id', 506) // Condition on 'team_id'
     ->where('game', 'today') // Condition on 'game yday/today'
     ->get();


 $output = '';
 if ($employee->count() > 0) {
     $output .= '<table class="table table-hover" id="settings">
     <thead> 
       <tr>
         <th>Date</th>
         <th>Yesterday W-L Tally</th>
         <th>Week W-L Tally</th>
         <th>Week W-L Tally Text</th>
         <th>Action</th>
       </tr>
     </thead>
     <tbody>';
     foreach ($employee as $rs) {
         $output .= '<tr>
         <td>' . $rs->type .'</td>
         <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
         <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
         <td>' . $rs->the_category .'</td>

         <td>
           <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
         </td>
       </tr>';
     }
     $output .= '</tbody></table>';
     echo $output;
 } else {
 echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
         No record in the database!
       </div>';
 }
}

public function fetchSettings_yday_cfb() {
           $employee = DB::table('cfbmins')
            ->where('team_id', 506) // Condition on 'team_id'
            ->where('game', 'yesterday') // Condition on 'game yday/today'
            ->get();


        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>

                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}



public function fetchSettings_yday_cbb() {
    $employee = DB::table('cbbmins')
     ->where('team_id', 506) // Condition on 'team_id'
     ->where('game', 'yesterday') // Condition on 'game yday/today'
     ->get();


 $output = '';
 if ($employee->count() > 0) {
     $output .= '<table class="table table-hover" id="settings">
     <thead> 
       <tr>
         <th>Date</th>
         <th>Yesterday W-L Tally</th>
         <th>This Week W-L Tally</th>
         <th>Week W-L Tally Text</th>
         <th>Action</th>
       </tr>
     </thead>
     <tbody>';
     foreach ($employee as $rs) {
         $output .= '<tr>
         <td>' . $rs->type .'</td>
         <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
         <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
         <td>' . $rs->the_category .'</td>

         <td>
           <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
         </td>
       </tr>';
     }
     $output .= '</tbody></table>';
     echo $output;
 } else {
 echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
         No record in the database!
       </div>';
 }
}


public function store_cfb(Request $request) {
   
    // Create a new employee record
    cfbmins::create([
        'team_id' => $request->team_id,
        'category' => $request->category,
        'mrt' => $request->mrt,
        'one_loss' => $request->one_loss,
        'two_loss' => $request->two_loss,
        'type' => $request->type,
        'the_category' => $request->the_category,
        'line' => $request->line,
        'play_on' => $request->play_on,
        'avg_line' => $request->avg_line,
        'avg_ldiff' => $request->avg_ldiff,
        'Game_Number' => $request->game,
        'ytd' => $request->ytd,
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}

public function store_cbb(Request $request) {
   
    // Create a new employee record
    Cbbmin::create([
        'team_id' => $request->team_id,
        'category' => $request->category,
        'mrt' => $request->mrt,
        'one_loss' => $request->one_loss,
        'two_loss' => $request->two_loss,
        'type' => $request->type,
        'the_category' => $request->the_category,
        'line' => $request->line,
        'play_on' => $request->play_on,
        'avg_line' => $request->avg_line,
        'avg_ldiff' => $request->avg_ldiff,
        'Game_Number' => $request->game,
        'ytd' => $request->ytd,
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}

public function edit_cfb(Request $request) {
        $id = $request->id;
        $emp = cfbmins::find($id);
        return response()->json($emp);
}

public function edit_cbb(Request $request) {
    $id = $request->id;
    $emp = Cbbmin::find($id);
    return response()->json($emp);
}

public function delete_cfb(Request $request) {
        $id = $request->id;
        $emp = cfbmins::find($id);
        $emp->delete();
}

public function delete_cbb(Request $request) {
    $id = $request->id;
    $emp = Cbbmin::find($id);
    $emp->delete();
}

public function update_cfb(Request $request) {
        $fileName = '';
        $emp = cfbmins::find($request->emp_id);
      
 
        $empData =[
        'team_id' => $request->team_update,
        'category' => $request->category_update,
        'mrt' => $request->mrt_update,
        'one_loss' => $request->one_loss_update,
        'two_loss' => $request->two_loss_update,
        'type' => $request->type_update,
        'the_category' => $request->the_category_update,
        'line' => $request->line_update,
        'play_on' => $request->play_on_update,
        'avg_line' => $request->avg_line_update,
        'avg_ldiff' => $request->avg_ldiff_update,
        'ytd' => $request->ytd_update,
        'Game_Number' => $request->game_update,
        'status' => $request->team_status,
    ];
 
        $emp->update($empData);
        return response()->json([
            'status' => 200,
        ]);
}

public function update_cbb(Request $request) {
        $fileName = '';
        $emp = Cbbmin::find($request->emp_id);
      
 
        $empData =[
        'team_id' => $request->team_update,
        'category' => $request->category_update,
        'mrt' => $request->mrt_update,
        'one_loss' => $request->one_loss_update,
        'two_loss' => $request->two_loss_update,
        'type' => $request->type_update,
        'the_category' => $request->the_category_update,
        'line' => $request->line_update,
        'play_on' => $request->play_on_update,
        'avg_line' => $request->avg_line_update,
        'avg_ldiff' => $request->avg_ldiff_update,
        'ytd' => $request->ytd_update,
        'Game_Number' => $request->game_update,
        'status' => $request->team_status,
    ];
 
        $emp->update($empData);
        return response()->json([
            'status' => 200,
        ]);
}


public function editSettings_cfb(Request $request) {
        $id = $request->id;
        $emp = cfbmins::find($id);
        return response()->json($emp);
}
public function editSettings_cbb(Request $request) {
    $id = $request->id;
    $emp = Cbbmin::find($id);
    return response()->json($emp);
}

public function updateSettings_cfb(Request $request) {
        $emp = cfbmins::find($request->header_id);
 
        $empDatas =[
        'category' => $request->yesterday_1_settings,
        'mrt' => $request->yesterday_2_settings,
        'one_loss' => $request->thisweek_1_settings,
        'two_loss' => $request->thisweek_2_settings,
        'type' => $request->date_settings,
        'the_category' => $request->week_text,
    ];
 
        $emp->update($empDatas);
        return response()->json([
            'status' => 200,
        ]);
}

public function updateSettings_cbb(Request $request) {
    $emp = Cbbmin::find($request->header_id);

    $empDatas =[
    'category' => $request->yesterday_1_settings,
    'mrt' => $request->yesterday_2_settings,
    'one_loss' => $request->thisweek_1_settings,
    'two_loss' => $request->thisweek_2_settings,
    'type' => $request->date_settings,
    'the_category' => $request->week_text,
];

    $emp->update($empDatas);
    return response()->json([
        'status' => 200,
    ]);
}

public function setghost(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        // mlbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        nbamins::where('Category', 'Misc')->update(['status' => 'Ghost']);

        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}
                                
public function setghost_cfb_ou(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        // mlbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        cfbmins::where('Category', 'Misc_ou')->update(['status' => 'Ghost']);

        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}

public function setghost_cbb_ou(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        // mlbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        Cbbmin::where('Category', 'Misc_ou')->update(['status' => 'Ghost']);

        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}


public function setghost_cfb(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        // mlbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        cfbmins::where('Category', 'Misc')->update(['status' => 'Ghost']);

        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}

public function setghost_cbb(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        // mlbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        Cbbmin::where('Category', 'Misc')->update(['status' => 'Ghost']);

        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}


public function setghost_nfl_ou(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        // mlbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        nflmins::where('Category', 'Misc_ou')->update(['status' => 'Ghost']);

        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}

public function setYesterday_cfb(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        cfbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        cfbmins::where('game', 'today')->update(['game' => 'yesterday']);

        // Insert new row with provided data
        $newData = [
            'team_id' => 506,
            'category' => '0-0',
            'mrt' => '0',
            'one_loss' => '0-0',
            'two_loss' => '0',
            'type' => null,
            'the_category' => 'This Week W-L',
            'line' => null,
            'avg_line' => null,
            'avg_ldiff' => null,
            'ytd' => null,
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        cfbmins::insert($newData);

         // Insert new row with provided data
        $newData = [
            'team_id' => 507,
            'category' => '0-0',
            'mrt' => '0',
            'one_loss' => '0-0',
            'two_loss' => '0',
            'type' => null,
            'the_category' => 'This Week W-L',
            'line' => null,
            'avg_line' => null,
            'avg_ldiff' => null,
            'ytd' => null,
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        cfbmins::insert($newData);


        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}


public function setYesterday_cbb(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        Cbbmin::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        Cbbmin::where('game', 'today')->update(['game' => 'yesterday']);

        // Insert new row with provided data
        $newData = [
            'team_id' => 506,
            'category' => '0-0',
            'mrt' => '0',
            'one_loss' => '0-0',
            'two_loss' => '0',
            'type' => null,
            'the_category' => 'This Week W-L',
            'line' => null,
            'avg_line' => null,
            'avg_ldiff' => null,
            'ytd' => null,
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        Cbbmin::insert($newData);

         // Insert new row with provided data
        $newData = [
            'team_id' => 507,
            'category' => '0-0',
            'mrt' => '0',
            'one_loss' => '0-0',
            'two_loss' => '0',
            'type' => null,
            'the_category' => 'This Week W-L',
            'line' => null,
            'avg_line' => null,
            'avg_ldiff' => null,
            'ytd' => null,
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        Cbbmin::insert($newData);


        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}


public function fetchAll_overs_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Overs') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_overs">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}



public function fetchAll_overs_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Overs') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_overs">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_unders_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Unders') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_unders">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }



            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_unders_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Unders') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_unders">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $image_display = '';
            switch ($rs->status) {
                case 'Win':
                    $image_display = 'money.png';
                    break;
                case 'Loss':
                    $image_display = 'trash.png';
                    break;
                case 'Rain':
                    $image_display = 'rain.png';
                    break;
                case 'Rain1':
                    $image_display = 'rain1.png';
                    break;
                case 'Push':
                    $image_display = 'push.png';
                    break;
                case 'Ghost':
                    $image_display = 'ghost.png';
                    break;
                default:
                    $image_display = 'null.png'; 
                    break;
            }



            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_overs_yday_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Overs') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_overs_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}
public function fetchAll_overs_yday_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Overs') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_overs_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_unders_yday_cfb() {
    $employee = DB::table('teams')
        ->join('cfbmins', 'teams.id', '=', 'cfbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cfbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 2) // Additional condition on 'league_id'
        ->where('cfbmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('cfbmins.category', 'The Unders') // Additional condition on 'team_id'
        ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cfbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_unders_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_unders_yday_cbb() {
    $employee = DB::table('teams')
        ->join('cbbmins', 'teams.id', '=', 'cbbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'cbbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 4) // Additional condition on 'league_id'
        ->where('cbbmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('cbbmins.category', 'The Unders') // Additional condition on 'team_id'
        ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('cbbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_unders_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Play On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchSettings_sou_cfb() {
            $employee = DB::table('cfbmins')
            ->where('cfbmins.team_id', 507) // Additional condition on 'team_id'
            ->where('cfbmins.game', 'today') // Additional condition on 'game yday/today'
            ->get();

        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>
                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}

public function fetchSettings_sou_cbb() {
    $employee = DB::table('cbbmins')
    ->where('cbbmins.team_id', 507) // Additional condition on 'team_id'
    ->where('cbbmins.game', 'today') // Additional condition on 'game yday/today'
    ->get();

$output = '';
if ($employee->count() > 0) {
    $output .= '<table class="table table-hover" id="settings">
    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
      <tr>
        <th>Date</th>
        <th>Yesterday W-L Tally</th>
        <th>This Week W-L Tally</th>
        <th>Week W-L Tally Text</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>';
    foreach ($employee as $rs) {
        $output .= '<tr>
        <td>' . $rs->type .'</td>
        <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
        <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
        <td>' . $rs->the_category .'</td>
        <td>
          <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
        </td>
      </tr>';
    }
    $output .= '</tbody></table>';
    echo $output;
} else {
echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
        No record in the database!
      </div>';
}
}

public function fetchSettings_sou_yday_cfb() {
            $employee = DB::table('cfbmins')
            ->where('cfbmins.team_id', 507) // Additional condition on 'team_id'
            ->where('cfbmins.game', 'yesterday') // Additional condition on 'game yday/today'
            ->get();

        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>
                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}


public function fetchSettings_sou_yday_cbb() {
    $employee = DB::table('cbbmins')
    ->where('cbbmins.team_id', 507) // Additional condition on 'team_id'
    ->where('cbbmins.game', 'yesterday') // Additional condition on 'game yday/today'
    ->get();

$output = '';
if ($employee->count() > 0) {
    $output .= '<table class="table table-hover" id="settings_yday">
    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
      <tr>
        <th>Date</th>
        <th>Yesterday W-L Tally</th>
        <th>This Week W-L Tally</th>
        <th>Week W-L Tally Text</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>';
    foreach ($employee as $rs) {
        $output .= '<tr>
        <td>' . $rs->type .'</td>
        <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
        <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
        <td>' . $rs->the_category .'</td>
        <td>
          <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
        </td>
      </tr>';
    }
    $output .= '</tbody></table>';
    echo $output;
} else {
echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
        No record in the database!
      </div>';
}
}


public function store_nfl(Request $request) {
   
    // Create a new employee record
    nflmins::create([
        'team_id' => $request->team_id,
        'category' => $request->category,
        'mrt' => $request->mrt,
        'one_loss' => $request->one_loss,
        'two_loss' => $request->two_loss,
        'type' => $request->type,
        'the_category' => $request->the_category,
        'line' => $request->line,
        'avg_line' => $request->avg_line,
        'avg_ldiff' => $request->avg_ldiff,
        'Game_Number' => $request->game,
        'ytd' => $request->ytd,
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}

public function edit_nfl(Request $request) {
        $id = $request->id;
        $emp = nflmins::find($id);
        return response()->json($emp);
}

 
public function update_nfl(Request $request) {
        $fileName = '';
        $emp = nflmins::find($request->emp_id);
      
 
        $empData =[
        'team_id' => $request->team_update,
        'category' => $request->category_update,
        'mrt' => $request->mrt_update,
        'one_loss' => $request->one_loss_update,
        'two_loss' => $request->two_loss_update,
        'type' => $request->type_update,
        'the_category' => $request->the_category_update,
        'line' => $request->line_update,
        'avg_line' => $request->avg_line_update,
        'avg_ldiff' => $request->avg_ldiff_update,
        'Game_Number' => $request->game_update,
        'ytd' => $request->ytd_update,
        'status' => $request->team_status,
    ];
 
        $emp->update($empData);
        return response()->json([
            'status' => 200,
        ]);
}


public function editSettings_nfl(Request $request) {
        $id = $request->id;
        $emp = nflmins::find($id);
        return response()->json($emp);
}

public function updateSettings_nfl(Request $request) {
        $emp = nflmins::find($request->header_id);
 
        $empDatas =[
        'category' => $request->yesterday_1_settings,
        'mrt' => $request->yesterday_2_settings,
        'one_loss' => $request->thisweek_1_settings,
        'two_loss' => $request->thisweek_2_settings,
        'type' => $request->date_settings,
        'the_category' => $request->week_text,
    ];
 
        $emp->update($empDatas);
        return response()->json([
            'status' => 200,
        ]);
}

public function delete_nfl(Request $request) {
        $id = $request->id;
        $emp = nflmins::find($id);
        $emp->delete();
}


public function setghost_nfl(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        // mlbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        nflmins::where('Category', 'Misc')->update(['status' => 'Ghost']);

        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}


public function setYesterday_nfl(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        nflmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        nflmins::where('game', 'today')->update(['game' => 'yesterday']);

        // Insert new row with provided data
        $newData = [
            'team_id' => 506,
            'category' => '0-0',
            'mrt' => '0',
            'one_loss' => '0-0',
            'two_loss' => '0',
            'type' => null,
            'the_category' => 'This Week W-L',
            'line' => null,
            'avg_line' => null,
            'avg_ldiff' => null,
            'ytd' => null,
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        nflmins::insert($newData);

         // Insert new row with provided data
        $newData = [
            'team_id' => 507,
            'category' => '0-0',
            'mrt' => '0',
            'one_loss' => '0-0',
            'two_loss' => '0',
            'type' => null,
            'the_category' => 'This Week W-L',
            'line' => null,
            'avg_line' => null,
            'avg_ldiff' => null,
            'ytd' => null,
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        nflmins::insert($newData);


        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}


public function fetchAll_overs() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Overs') // Additional condition on 'team_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_overs">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_overs_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Overs') // Additional condition on 'team_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_overs">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_overs_yday() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Overs') // Additional condition on 'team_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_overs_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_overs_yday_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Overs') // Additional condition on 'team_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_overs_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }


            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_unders() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Unders') // Additional condition on 'team_id'
        ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_unders">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }



            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_unders_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Unders') // Additional condition on 'team_id'
        ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_unders">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }



            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}


public function fetchAll_unders_yday() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Unders') // Additional condition on 'team_id'
        ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_unders_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>Play On</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . ((isset($rs->play_on) && $rs->play_on !== '') ? (DB::table('teams')->where('id', $rs->play_on)->value('team_name') ?? $rs->play_on) : '') . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchAll_unders_yday_nfl() {
    $employee = DB::table('teams')
        ->join('nflmins', 'teams.id', '=', 'nflmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nflmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 1) // Additional condition on 'sport_id'
        ->where('teams.league_id', 1) // Additional condition on 'league_id'
        ->where('nflmins.team_id', '!=', 507) // Additional condition on 'team_id'
        ->where('nflmins.category', 'The Unders') // Additional condition on 'team_id'
        ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->orderBy('nflmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_unders_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>MRT</th>
                    <th>1 Loss</th>
                    <th>2 Loss</th>
                    <th>Type</th>
                    <th>The Category</th>
                    <th>Line</th>
                    <th>Avg Line</th>
                    <th>Avg LDiff</th>
                    <th>YTD</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {

            $image_display = '';
                switch ($rs->status) {
                    case 'Win':
                        $image_display = 'money.png';
                        break;
                    case 'Loss':
                        $image_display = 'trash.png';
                        break;
                    case 'Rain':
                        $image_display = 'rain.png';
                        break;
                    case 'Rain1':
                        $image_display = 'rain1.png';
                        break;
                    case 'Push':
                        $image_display = 'push.png';
                        break;
                    case 'Ghost':
                        $image_display = 'ghost.png';
                        break;
                    default:
                        $image_display = 'null.png'; 
                        break;
                }

            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
                <td>' . $rs->Game_Number . '</td>
                <td>' . $rs->team_fullname . '</td>
                <td>' . $rs->category . '</td>
                <td>' . $rs->mrt . '</td>
                <td>' . $rs->one_loss . '</td>
                <td>' . $rs->two_loss . '</td>
                <td>' . $rs->type . '</td>
                <td>' . $rs->the_category . '</td>
                <td>' . $rs->line . '</td>
                <td>' . $rs->avg_line . '</td>
                <td>' . $rs->avg_ldiff . '</td>
                <td>' . $rs->ytd . '</td>
                <td><img height="50" src="' . asset('img/adds/' . $image_display) . '" alt="' . $rs->status . '"></td>
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
    }
}

public function fetchSettings() {
           $employee = DB::table('nbamins')
            ->where('team_id', 506) // Condition on 'team_id'
            ->where('game', 'today') // Condition on 'game yday/today'
            ->get();


        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>

                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}

public function fetchSettings_yday() {
           $employee = DB::table('nbamins')
            ->where('team_id', 506) // Condition on 'team_id'
            ->where('game', 'yesterday') // Condition on 'game yday/today'
            ->get();


        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>

                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}

public function fetchSettings_sou() {
            $employee = DB::table('nbamins')
            ->where('nbamins.team_id', 507) // Additional condition on 'team_id'
            ->where('nbamins.game', 'today') // Additional condition on 'game yday/today'
            ->get();

        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>
                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}

public function fetchSettings_sou_nfl() {
            $employee = DB::table('nflmins')
            ->where('nflmins.team_id', 507) // Additional condition on 'team_id'
            ->where('nflmins.game', 'today') // Additional condition on 'game yday/today'
            ->get();

        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>
                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}

public function fetchSettings_sou_yday() {
            $employee = DB::table('nbamins')
            ->where('nbamins.team_id', 507) // Additional condition on 'team_id'
            ->where('nbamins.game', 'yesterday') // Additional condition on 'game yday/today'
            ->get();

        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>
                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}

public function fetchSettings_sou_yday_nfl() {
            $employee = DB::table('nflmins')
            ->where('nflmins.team_id', 507) // Additional condition on 'team_id'
            ->where('nflmins.game', 'yesterday') // Additional condition on 'game yday/today'
            ->get();

        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings_yday">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
              <tr>
                <th>Date</th>
                <th>Yesterday W-L Tally</th>
                <th>This Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->type .'</td>
                <td>' . $rs->category . ' / ' . $rs->mrt .'</td>
                <td>' . $rs->one_loss . ' / ' . $rs->two_loss .'</td>
                <td>' . $rs->the_category .'</td>
                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
                </td>
              </tr>';
            }
            $output .= '</tbody></table>';
            echo $output;
        } else {
        echo '<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                No record in the database!
              </div>';
        }
}
 
    // insert a new employee ajax request
public function store(Request $request) {
   
    // Create a new employee record
    nbamins::create([
        'team_id' => $request->team_id,
        'category' => $request->category,
        'mrt' => $request->mrt,
        'one_loss' => $request->one_loss,
        'two_loss' => $request->two_loss,
        'type' => $request->type,
        'the_category' => $request->the_category,
        'line' => $request->line,
        'play_on' => $request->play_on,
        'avg_line' => $request->avg_line,
        'avg_ldiff' => $request->avg_ldiff,
        'Game_Number' => $request->game,
        'ytd' => $request->ytd,
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}
 
    // edit an employee ajax request
    public function edit(Request $request) {
        $id = $request->id;
        $emp = nbamins::find($id);
        return response()->json($emp);
    }

       // edit an employee ajax request
    public function editSettings(Request $request) {
        $id = $request->id;
        $emp = nbamins::find($id);
        return response()->json($emp);
    }
 
 
    // update an employee ajax request
    public function update(Request $request) {
        $fileName = '';
        $emp = nbamins::find($request->emp_id);
      
 
        $empData =[
        'team_id' => $request->team_update,
        'category' => $request->category_update,
        'mrt' => $request->mrt_update,
        'one_loss' => $request->one_loss_update,
        'two_loss' => $request->two_loss_update,
        'type' => $request->type_update,
        'the_category' => $request->the_category_update,
        'line' => $request->line_update,
        'play_on' => $request->play_on_update,
        'avg_line' => $request->avg_line_update,
        'avg_ldiff' => $request->avg_ldiff_update,
        'ytd' => $request->ytd_update,
        'Game_Number' => $request->game_update,
        'status' => $request->team_status,
    ];
 
        $emp->update($empData);
        return response()->json([
            'status' => 200,
        ]);
    }
 

    // update an header ajax request
    public function updateSettings(Request $request) {
        $emp = nbamins::find($request->header_id);

        $empDatas = [
            'category'     => $request->yesterday_1_settings,
            'mrt'          => $request->yesterday_2_settings,
            'one_loss'     => $request->thisweek_1_settings,
            'two_loss'     => $request->thisweek_2_settings,
            'type'         => $request->date_settings,
            'the_category' => $request->week_text,
            'ytd_date'     => $request->new_date,
            'ytd_win'      => $request->new_win,
            'ytd_loss'     => $request->new_loss,
        ];

        $emp->update($empDatas);
        return response()->json([
            'status' => 200,
        ]);
    }
 


    // delete an employee ajax request
    public function delete(Request $request) {
        $id = $request->id;
        $emp = nbamins::find($id);
            // Delete the employee
    $emp->delete();
    }

    // Your delete method
public function setYesterday(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        nbamins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        nbamins::where('game', 'today')->update(['game' => 'yesterday']);

        // Insert new row with provided data
        $newData = [
            'team_id' => 506,
            'category' => '0-0',
            'mrt' => '0',
            'one_loss' => '0-0',
            'two_loss' => '0',
            'type' => null,
            'the_category' => 'This Week W-L',
            'line' => null,
            'avg_line' => null,
            'avg_ldiff' => null,
            'ytd' => null,
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        nbamins::insert($newData);

         // Insert new row with provided data
        $newData = [
            'team_id' => 507,
            'category' => '0-0',
            'mrt' => '0',
            'one_loss' => '0-0',
            'two_loss' => '0',
            'type' => null,
            'the_category' => 'This Week W-L',
            'line' => null,
            'avg_line' => null,
            'avg_ldiff' => null,
            'ytd' => null,
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        nbamins::insert($newData);


        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}


public function homeSettings()
{
    // Get the home settings record (assuming ID = 1)
    $homeSettings = DB::table('home_settings')
        ->where('ID', 1)
        ->first();

    // Get all teams with league and sport information
    $allTeams = DB::table('teams')
        ->leftJoin('leagues', function($join) {
            $join->on('teams.league_id', '=', 'leagues.league_id')
                 ->on('teams.sport_id', '=', 'leagues.sport_id');
        })
        ->select(
            'teams.team_id', 
            'teams.team_name',
            'teams.team_fullname', 
            'teams.logo',
            'leagues.league_abbreviation',
            'leagues.sport_name'
        )
        ->orderBy('teams.team_fullname')
        ->get();

    $photoLibrary = app(\App\Services\HomeSettings\HomeSettingsHeroPhotoLibrary::class);
    $heroLogoLibrary = array_values(array_merge($photoLibrary->logos(), $photoLibrary->uploads()));
    $heroJumbotronLibrary = array_values(array_merge($photoLibrary->jumbotrons(), $photoLibrary->uploads()));
    $heroJumbotronUrl = \App\Services\HomeSettings\HomeSettingsHeroPhotoLibrary::url(
        $homeSettings->Hero_Jumbotron ?? null,
        'img/homepage-v2/jumbotron-underside.jpg'
    );
    $heroScoreboardLogoUrl = \App\Services\HomeSettings\HomeSettingsHeroPhotoLibrary::url(
        $homeSettings->Hero_Scoreboard_Logo ?? null,
        'img/SportsData_NFL.png'
    );

    return view('auth.admin.home-settings', compact(
        'homeSettings',
        'allTeams',
        'heroLogoLibrary',
        'heroJumbotronLibrary',
        'heroJumbotronUrl',
        'heroScoreboardLogoUrl'
    ));
}

public function updateHomeSettings(Request $request)
{
    try {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'team_id' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'hero_jumbotron' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:8192',
            'hero_scoreboard_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'hero_jumbotron_library' => 'nullable|string|max:500',
            'hero_scoreboard_logo_library' => 'nullable|string|max:500',
            'hero_scoreboard_logo_position' => 'nullable|in:top,bottom',
            'hero_scoreboard_logo_hidden' => 'nullable|boolean',
            'hero_jumbotron_fit' => 'nullable|string|in:cover,contain,fill,scale-down',
            'hero_jumbotron_focal' => 'nullable|string|max:20',
            'hero_cta1_label' => 'nullable|string|max:80',
            'hero_cta1_url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)[^\s]*$/i'],
            'hero_cta2_label' => 'nullable|string|max:80',
            'hero_cta2_url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)[^\s]*$/i'],
            'hero_escape1_label' => 'nullable|string|max:80',
            'hero_escape1_url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)[^\s]*$/i'],
            'hero_escape1_enabled' => 'nullable|boolean',
            'hero_escape2_label' => 'nullable|string|max:80',
            'hero_escape2_url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)[^\s]*$/i'],
            'hero_escape2_enabled' => 'nullable|boolean',
            'hero_escape3_label' => 'nullable|string|max:80',
            'hero_escape3_url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)[^\s]*$/i'],
            'hero_escape3_enabled' => 'nullable|boolean',
            'hero_escape4_label' => 'nullable|string|max:80',
            'hero_escape4_url' => ['nullable', 'string', 'max:500', 'regex:/^(https?:\/\/|\/)[^\s]*$/i'],
            'hero_escape4_enabled' => 'nullable|boolean',
        ]);

        $marqueeContent = app(\App\Services\RomperLobby\RomperMarqueeContentService::class);
        $fitModes = \App\Services\RomperLobby\RomperMarqueeContentService::FIT_MODES;
        $rawFit = strtolower(trim((string) $request->input('hero_jumbotron_fit', 'cover')));
        $jumbotronFit = isset($fitModes[$rawFit]) ? $rawFit : 'cover';
        $jumbotronFocal = $marqueeContent->sanitizeFocal($request->input('hero_jumbotron_focal', 'center'));

        $cta1Label = trim((string) $request->input('hero_cta1_label', '')) ?: 'View Odds';
        $cta1Url = trim((string) $request->input('hero_cta1_url', '')) ?: '/odds';
        $cta2Label = trim((string) $request->input('hero_cta2_label', '')) ?: 'Explore Lobby';
        $cta2Url = trim((string) $request->input('hero_cta2_url', '')) ?: '/romper-lobby';

        $escapeDefaults = [
            1 => ['label' => 'Login', 'url' => '/login'],
            2 => ['label' => 'Register', 'url' => '/register'],
            3 => ['label' => 'SDXperts', 'url' => 'https://www.playbooksports.com/sdexperts/'],
            4 => ['label' => 'Odds', 'url' => '/odds'],
        ];
        $escapeSaved = [];
        foreach ($escapeDefaults as $i => $fallback) {
            $escapeSaved["Hero_Escape{$i}_Label"] = trim((string) $request->input("hero_escape{$i}_label", '')) ?: $fallback['label'];
            $escapeSaved["Hero_Escape{$i}_Url"] = trim((string) $request->input("hero_escape{$i}_url", '')) ?: $fallback['url'];
            $escapeSaved["Hero_Escape{$i}_Enabled"] = $request->boolean("hero_escape{$i}_enabled");
        }

        $updateData = [
            'Title' => $request->title,
            'Description' => $request->description,
            'Team_ID' => $request->team_id ?? 0,
            'Hero_Scoreboard_Logo_Position' => $request->input('hero_scoreboard_logo_position', 'bottom') === 'top' ? 'top' : 'bottom',
            'Hero_Scoreboard_Logo_Hidden' => $request->boolean('hero_scoreboard_logo_hidden'),
            'Hero_Jumbotron_Fit' => $jumbotronFit,
            'Hero_Jumbotron_Focal' => $jumbotronFocal,
            'Hero_Cta1_Label' => $cta1Label,
            'Hero_Cta1_Url' => $cta1Url,
            'Hero_Cta2_Label' => $cta2Label,
            'Hero_Cta2_Url' => $cta2Url,
            'updated_at' => now(),
        ] + $escapeSaved;

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('home_settings', $imageName, 'public');
            $updateData['Image'] = $imagePath;
        }

        // Upload wins over library pick when both are sent.
        if ($request->hasFile('hero_jumbotron')) {
            $file = $request->file('hero_jumbotron');
            $name = 'jumbotron_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $updateData['Hero_Jumbotron'] = $file->storeAs('home_settings', $name, 'public');
        } else {
            $picked = \App\Services\HomeSettings\HomeSettingsHeroPhotoLibrary::sanitizeSelection(
                $request->input('hero_jumbotron_library')
            );
            if ($picked !== null) {
                $updateData['Hero_Jumbotron'] = $picked;
            }
        }

        if ($request->hasFile('hero_scoreboard_logo')) {
            $file = $request->file('hero_scoreboard_logo');
            $name = 'scoreboard_logo_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $updateData['Hero_Scoreboard_Logo'] = $file->storeAs('home_settings', $name, 'public');
        } else {
            $picked = \App\Services\HomeSettings\HomeSettingsHeroPhotoLibrary::sanitizeSelection(
                $request->input('hero_scoreboard_logo_library')
            );
            if ($picked !== null) {
                $updateData['Hero_Scoreboard_Logo'] = $picked;
            }
        }

        // Update the home settings record
        DB::table('home_settings')
            ->where('ID', 1)
            ->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Home settings updated successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error updating home settings: ' . $e->getMessage()
        ], 500);
    }
}

// CFB Header Wings Management
public function cfbHeaderWings(Request $request){
    $wingsService = app(\App\Services\CfbPlayoffs2026\CfbHeaderWingsService::class);
    $top24Names = \App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::headerWingsTop24CategoryNames();
    $conferenceNames = \App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::headerWingsConferenceCategoryNames();

    $seasonType = $request->input('season_type', 'regseason');
    $year = $request->input('year', '2026');

    $categories = $wingsService->ensureRows($seasonType, $year);

    $categoriesOrdered = collect($top24Names)->map(function ($catName) use ($categories) {
        return $categories->firstWhere('category_name', $catName);
    })->filter()->values();

    $conferenceCategoriesOrdered = collect($conferenceNames)->map(function ($catName) use ($categories) {
        return $categories->firstWhere('category_name', $catName);
    })->filter()->values();

    $availableSeasons = DB::table('cfb_header_wings')
        ->select('season_type')
        ->distinct()
        ->orderBy('season_type')
        ->pluck('season_type');

    $availableYears = DB::table('cfb_header_wings')
        ->select('year')
        ->distinct()
        ->orderBy('year', 'desc')
        ->pluck('year');

    $existingCombinations = DB::table('cfb_header_wings')
        ->select('season_type', 'year')
        ->distinct()
        ->orderBy('year', 'desc')
        ->orderBy('season_type')
        ->get()
        ->map(function ($item) {
            return [
                'season_type' => $item->season_type,
                'year' => $item->year,
                'label' => ucfirst($item->season_type) . ' ' . $item->year
            ];
        });

    // Q3 rows for the combined tab
    $q3TeamIds = DB::table('team_situational_records')
        ->where('league', 2)->pluck('team_id')->toArray();
    $allCfbTeamIds = DB::table('teams')->where('league_id', 2)
        ->pluck('team_id')->toArray();
    $teamIds = !empty($q3TeamIds) ? $q3TeamIds : $allCfbTeamIds;
    $bySituational = DB::table('team_situational_records')
        ->where('league', 2)->get()->keyBy('team_id');
    $teamNames = DB::table('teams')->where('league_id', 2)
        ->pluck('team_name', 'team_id');
    $q3Rows = collect($teamNames)->map(function ($name, $teamId) use ($bySituational) {
        $record = $bySituational->get($teamId);
        $row = $record ? clone $record : (object)['team_id' => $teamId];
        $row->team_name = $name;
        return $row;
    })->sortBy('team_name')->values();

    return view('auth.admin.cfb-header-wings', [
        'categories' => $categoriesOrdered,
        'conferenceCategories' => $conferenceCategoriesOrdered,
        'allCategories' => $top24Names,
        'currentSeasonType' => $seasonType,
        'currentYear' => $year,
        'availableSeasons' => $availableSeasons,
        'availableYears' => $availableYears,
        'existingCombinations' => $existingCombinations,
        'q3Rows' => $q3Rows,
    ]);
}

public function cfbHeaderWingsUpdate(Request $request){
    $validated = $request->validate([
        'id' => 'required|integer',
        'field' => 'required|string',
        'value' => 'nullable|string|max:120',
    ]);
    
    $id = $validated['id'];
    $field = $validated['field'];
    $value = $validated['value'] ?? '';

    $allowedFields = [
        'display_title',
        'display_code',
        'favs', 'h_favs', 'dd_hf', 'h_dogs',
        'su', 'ats', 'ou',
        'dogs', 'r_dog', 'dd_rf', 'r_favs',
    ];
    if (!in_array($field, $allowedFields, true)) {
        return response()->json([
            'status' => 422,
            'message' => 'That field cannot be updated.',
        ], 422);
    }

    if ($field === 'display_title' || $field === 'display_code') {
        $value = trim($value);
        if ($value === '') {
            $row = DB::table('cfb_header_wings')->where('id', $id)->first();
            if ($field === 'display_title') {
                $value = $row->category_name ?? 'Untitled';
            } else {
                $defaults = \App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::defaultHeaderWingsCodes();
                $value = $defaults[$row->category_name ?? ''] ?? ($row->category_name ?? 'Untitled');
            }
        }
    }
    
    $updated = DB::table('cfb_header_wings')
        ->where('id', $id)
        ->update([
            $field => $value,
            'updated_at' => now()
        ]);
    
    if ($updated) {
        return response()->json([
            'status' => 200,
            'message' => 'Updated successfully.',
            'data' => [
                'field' => $field,
                'value' => $value,
            ],
        ]);
    } else {
        return response()->json([
            'status' => 500,
            'message' => 'Failed to update.'
        ]);
    }
}

public function cfbHeaderWingsCheck(Request $request){
    $seasonType = $request->input('season_type');
    $year = $request->input('year');
    
    $exists = DB::table('cfb_header_wings')
        ->where('season_type', $seasonType)
        ->where('year', $year)
        ->exists();
    
    return response()->json([
        'exists' => $exists
    ]);
}

public function cfbHeaderWingsCreate(Request $request){
    $validated = $request->validate([
        'season_type' => 'required|string|in:regseason,playoffs',
        'year' => 'required|string|size:4',
    ]);

    $wingsService = app(\App\Services\CfbPlayoffs2026\CfbHeaderWingsService::class);

    $exists = DB::table('cfb_header_wings')
        ->where('season_type', $validated['season_type'])
        ->where('year', $validated['year'])
        ->exists();

    if ($exists) {
        return response()->json([
            'status' => 400,
            'message' => 'This combination already exists.'
        ]);
    }

    $wingsService->ensureRows($validated['season_type'], $validated['year']);

    return response()->json([
        'status' => 200,
        'message' => 'New entries created successfully!'
    ]);
}

public function cfbHeaderWingsGetData(Request $request) {
    $wingsService = app(\App\Services\CfbPlayoffs2026\CfbHeaderWingsService::class);
    $top24Names = \App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::headerWingsTop24CategoryNames();
    $conferenceNames = \App\Repositories\CfbPlayoffs2026\CfbConferenceRepository::headerWingsConferenceCategoryNames();

    $seasonType = $request->input('season_type', 'regseason');
    $year = $request->input('year', '2026');

    $categories = $wingsService->ensureRows($seasonType, $year);

    $categoriesOrdered = collect($top24Names)->map(function ($catName) use ($categories) {
        return $categories->firstWhere('category_name', $catName);
    })->filter()->values();

    $conferenceCategoriesOrdered = collect($conferenceNames)->map(function ($catName) use ($categories) {
        return $categories->firstWhere('category_name', $catName);
    })->filter()->values();

    if ($request->ajax()) {
        $html = view('auth.admin.cfb-header-wings-partial', [
            'categories' => $categoriesOrdered,
            'conferenceCategories' => $conferenceCategoriesOrdered,
            'allCategories' => $top24Names,
        ])->render();

        return response()->json([
            'status' => 200,
            'html' => $html
        ]);
    }

    return response()->json(['status' => 400, 'message' => 'Invalid request']);
}

public function getExistingCfbHeaderWingsCombinations() {
    $existingCombinations = DB::table('cfb_header_wings')
        ->select('season_type', 'year')
        ->distinct()
        ->orderBy('year', 'desc')
        ->orderBy('season_type', 'asc')
        ->get()
        ->map(function($combo) {
            return [
                'season_type' => $combo->season_type,
                'year' => $combo->year,
                'label' => ucfirst($combo->season_type) . ' ' . $combo->year
            ];
        });
    return response()->json($existingCombinations);
}



}
