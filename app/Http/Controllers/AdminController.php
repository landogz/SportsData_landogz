<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\nbamins;
use App\Models\nflmins;
use App\Models\cfbmins;
use Illuminate\Support\Facades\DB; // Import the DB facade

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
         ->select('nba4s.*', 'teams.*') // Select columns from both tables
         ->get();

// dd( $teamsWithNba4);
     // Pass the results to the view using compact()
     return view('auth.admin.nba4', compact('teamsWithNba4'));
  }

//   public function nba4update(Request $request)
// {
  

//     // Find the team by ID from the nba4s table
//     $team = DB::table('nba4s')->where('team_id', $request->id)->first();

//     // Check if the team exists before trying to update
//     if (!$team) {
//         return response()->json(['success' => false, 'message' => 'Team not found'], 404);
//     }

//     // Perform the update on the found team
//     DB::table('nba4s')
//         ->where('team_id', $request->id)
//         ->update([
//             'line' => $request->line,
//             'home' => $request->home,
//             'away' => $request->away,
//             'day' => $request->day,
//             'favs' => $request->favs,
//             'dogs' => $request->dogs,
//             'dup_line' => $request->dup_line,
//         ]);

//     // Return a success response
//     return response()->json(['success' => true, 'message' => 'Team updated successfully']);
// }


public function nba4clear(Request $request)
{
    // Validate the incoming request
    $validated = $request->validate([
        'id' => 'exists:nba4s,team_id', // Ensure team exists by ID
    ]);

    // Find the team by ID from the nba4s table
    $team = DB::table('nba4s')->where('team_id', $validated['id'])->first();

    DB::table('nba4s')
    ->where('team_id', $validated['id'])
        ->update([
            'line' => '',
            'home' => '',
            'away' =>'',
            'day' => '',
            'favs' =>'',
            'dogs' =>'',
            'dup_line' => '',
        ]);

    // Return a success response
    return response()->json(['success' => true, 'message' => 'Team updated successfully']);

}

public function nba4update(Request $request)
{
    // Validate the incoming request
    $validated = $request->validate([
        'id' => 'exists:nba4s,team_id', // Ensure team exists by ID
        'column' => '', // Validate column name
        'value' => '', // Validate new value
    ]);

    // Find the team by ID from the nba4s table
    $team = DB::table('nba4s')->where('team_id', $validated['id'])->first();

    // Check if the team exists before trying to update
    if (!$team) {
        return response()->json(['success' => false, 'message' => 'Team not found'], 404);
    }

    // Perform the dynamic update on the specific column
    DB::table('nba4s')
        ->where('team_id', $validated['id'])
        ->update([$validated['column'] => $validated['value']]);

    // Return a success response
    return response()->json(['success' => true, 'message' => 'Team updated successfully']);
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

public function delete_cfb(Request $request) {
        $id = $request->id;
        $emp = cfbmins::find($id);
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





}
