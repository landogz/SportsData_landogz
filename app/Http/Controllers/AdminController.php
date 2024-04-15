<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\nbamins;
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

public function fetchAll() {
    $employee = DB::table('teams')
        ->join('nbamins', 'teams.id', '=', 'nbamins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'nbamins.*') // Select all columns from both tables
        ->where('teams.sport_id', 2) // Additional condition on 'sport_id'
        ->where('teams.league_id', 3) // Additional condition on 'league_id'
        ->where('nbamins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('nbamins.category', 'The Good') // Additional condition on 'team_id'
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table datatable" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Team Name</th>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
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
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<h1 class="text-center text-secondary my-5">No record in the database!</h1>';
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
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" id="list_fetchAll_bad">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Team Name</th>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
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
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<h1 class="text-center text-secondary my-5">No record in the database!</h1>';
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
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" id="list_fetchAll_ugly">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Team Name</th>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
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
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<h1 class="text-center text-secondary my-5">No record in the database!</h1>';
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
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" id="list_fetchAll_overs">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Team Name</th>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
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
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<h1 class="text-center text-secondary my-5">No record in the database!</h1>';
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
        ->orderBy('nbamins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" id="list_fetchAll_unders">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Team Name</th>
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
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($employee as $rs) {
            $output .= '<tr>
                <td>' . $rs->id . '</td>
                <td>' . $rs->team_id . '</td>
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
                <td>
                    <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIcon" data-bs-toggle="modal" data-bs-target="#editEmployeeModal"><i class="bi-pencil-square h4"></i></a>
                    <a href="#" id="' . $rs->id . '" class="text-danger mx-1 deleteIcon"><i class="bi-trash h4"></i></a>
                </td>
            </tr>';
        }

        $output .= '</tbody></table>';
        echo $output;
    } else {
        echo '<h1 class="text-center text-secondary my-5">No record in the database!</h1>';
    }
}


        public function fetchSettings() {
            $employee = nbamins::where('team_id', 506)->get();

        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table datatable" id="settings">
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
            echo '<h1 class="text-center text-secondary my-5">No record in the database!</h1>';
        }
    }

        public function fetchSettings_sou() {
            $employee = nbamins::where('team_id', 507)->get();

        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400" id="settings">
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
            echo '<h1 class="text-center text-secondary my-5">No record in the database!</h1>';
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
}
