<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\mlbmins;
use Illuminate\Support\Facades\DB; // Import the DB facade

class MLBAdminController extends Controller
{
     // todays tab
public function fetchall_mlb() {
    $employee = DB::table('teams')
        ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('mlbmins.game', 'today') // Additional condition on 'game yday/today'
        ->where('mlbmins.Category', 'The Good') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th  style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>Line</th>
                    <th>Day of Week</th>
                    <th>Day Site</th>
                    <th>Middle Text</th>
                    <th>Series MRT</th>
                    <th>Series Site</th>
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
                <td>' . $rs->Category . '</td>
                <td>' . $rs->MLine . '</td>
                <td>' . $rs->Week_Text . '</td>
                <td>' . $rs->Even . '</td>
                <td>' . $rs->Middle_text . '</td>
                <td>' . $rs->Np . '</td>
                <td>' . $rs->Series_Text . '</td>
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


public function fetchall_mlb_bad() {
    $employee = DB::table('teams')
        ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('mlbmins.game', 'today') // Additional condition on 'game yday/today'
        ->where('mlbmins.Category', 'The Bad') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.id')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th  style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>Line</th>
                    <th>Day of Week</th>
                    <th>Day Site</th>
                    <th>Middle Text</th>
                    <th>Series MRT</th>
                    <th>Series Site</th>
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
                <td>' . $rs->Category . '</td>
                <td>' . $rs->MLine . '</td>
                <td>' . $rs->Week_Text . '</td>
                <td>' . $rs->Even . '</td>
                <td>' . $rs->Middle_text . '</td>
                <td>' . $rs->Np . '</td>
                <td>' . $rs->Series_Text . '</td>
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


public function fetchall_mlb_ugly() {
    $employee = DB::table('teams')
        ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('mlbmins.game', 'today') // Additional condition on 'game yday/today'
        ->where('mlbmins.Category', 'The Ugly') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.id')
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
                    <th>Line</th>
                    <th>Day of Week</th>
                    <th>Day Site</th>
                    <th>Middle Text</th>
                    <th>Series MRT</th>
                    <th>Series Site</th>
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
                <td>' . $rs->Category . '</td>
                <td>' . $rs->MLine . '</td>
                <td>' . $rs->Week_Text . '</td>
                <td>' . $rs->Even . '</td>
                <td>' . $rs->Middle_text . '</td>
                <td>' . $rs->Np . '</td>
                <td>' . $rs->Series_Text . '</td>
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


public function fetchall_mlb_misc() {
    $employee = DB::table('teams')
        ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('mlbmins.game', 'today') // Additional condition on 'game yday/today'
        ->where('mlbmins.Category', 'Misc') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.id')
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
                    <th>Line</th>
                    <th>Day of Week</th>
                    <th>Day Site</th>
                    <th>Middle Text</th>
                    <th>Series MRT</th>
                    <th>Series Site</th>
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
                <td>' . $rs->Category . '</td>
                <td>' . $rs->MLine . '</td>
                <td>' . $rs->Week_Text . '</td>
                <td>' . $rs->Even . '</td>
                <td>' . $rs->Middle_text . '</td>
                <td>' . $rs->Np . '</td>
                <td>' . $rs->Series_Text . '</td>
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
public function fetchall_mlby() {
    $employee = DB::table('teams')
        ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('mlbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->where('mlbmins.Category', 'The Good') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.Game_Number')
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
                    <th>Line</th>
                    <th>Day of Week</th>
                    <th>Day Site</th>
                    <th>Middle Text</th>
                    <th>Series MRT</th>
                    <th>Series Site</th>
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
                <td>' . $rs->Category . '</td>
                <td>' . $rs->MLine . '</td>
                <td>' . $rs->Week_Text . '</td>
                <td>' . $rs->Even . '</td>
                <td>' . $rs->Middle_text . '</td>
                <td>' . $rs->Np . '</td>
                <td>' . $rs->Series_Text . '</td>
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


public function fetchall_mlby_bad() {
    $employee = DB::table('teams')
        ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('mlbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->where('mlbmins.Category', 'The Bad') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.Game_Number')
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
                    <th>Line</th>
                    <th>Day of Week</th>
                    <th>Day Site</th>
                    <th>Middle Text</th>
                    <th>Series MRT</th>
                    <th>Series Site</th>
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
                <td>' . $rs->Category . '</td>
                <td>' . $rs->MLine . '</td>
                <td>' . $rs->Week_Text . '</td>
                <td>' . $rs->Even . '</td>
                <td>' . $rs->Middle_text . '</td>
                <td>' . $rs->Np . '</td>
                <td>' . $rs->Series_Text . '</td>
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

public function fetchall_mlby_ugly() {
    $employee = DB::table('teams')
        ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('mlbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->where('mlbmins.Category', 'The Ugly') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.Game_Number')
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
                    <th>Line</th>
                    <th>Day of Week</th>
                    <th>Day Site</th>
                    <th>Middle Text</th>
                    <th>Series MRT</th>
                    <th>Series Site</th>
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
                <td>' . $rs->Category . '</td>
                <td>' . $rs->MLine . '</td>
                <td>' . $rs->Week_Text . '</td>
                <td>' . $rs->Even . '</td>
                <td>' . $rs->Middle_text . '</td>
                <td>' . $rs->Np . '</td>
                <td>' . $rs->Series_Text . '</td>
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


public function fetchall_mlby_misc() {
    $employee = DB::table('teams')
        ->join('mlbmins', 'teams.id', '=', 'mlbmins.team_id') // Left join on 'team_id'
        ->select('teams.*', 'mlbmins.*') // Select all columns from both tables
        ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
        ->where('teams.league_id', 5) // Additional condition on 'league_id'
        ->where('mlbmins.team_id', '!=', 506) // Additional condition on 'team_id'
        ->where('mlbmins.game', 'yesterday') // Additional condition on 'game yday/today'
        ->where('mlbmins.Category', 'Misc') // Additional condition on 'game yday/today'
        ->orderBy('mlbmins.Game_Number')
        ->get();

    $output = ''; // Initialize the $output variable

    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="list_fetchAll_yday_misc">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
                <tr>
                    <th>ID</th>
                    <th>Team ID</th>
                    <th>Game Number</th>
                    <th style="width:200px;">Team Name</th>
                    <th>Category</th>
                    <th>Line</th>
                    <th>Day of Week</th>
                    <th>Day Site</th>
                    <th>Middle Text</th>
                    <th>Series MRT</th>
                    <th>Series Site</th>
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
                <td>' . $rs->Category . '</td>
                <td>' . $rs->MLine . '</td>
                <td>' . $rs->Week_Text . '</td>
                <td>' . $rs->Even . '</td>
                <td>' . $rs->Middle_text . '</td>
                <td>' . $rs->Np . '</td>
                <td>' . $rs->Series_Text . '</td>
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


public function fetchSettings_mlb() {
           $employee = DB::table('mlbmins')
            ->where('team_id', 506) // Condition on 'team_id'
            ->where('game', 'today') // Condition on 'game yday/today'
            ->get();


        $output = '';
        if ($employee->count() > 0) {
            $output .= '<table class="table table-hover" id="settings">
            <thead> 
              <tr>
                <th>Date Title</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->Series_Text .'</td>

                <td>
                  <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings_today" data-bs-toggle="modal" data-bs-target="#editheaderModal_today"><i class="bi-pencil-square h4"></i></a>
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

public function fetchSettings_mlb_yday() {
           $employee = DB::table('mlbmins')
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
                <th>Week W-L Tally</th>
                <th>Week W-L Tally Text</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>';
            foreach ($employee as $rs) {
                $output .= '<tr>
                <td>' . $rs->Series_Text .'</td>
                <td>' . $rs->MLine . ' / ' . $rs->Even .'</td>
                <td>' . $rs->Np . ' / ' . $rs->Week_Text .'</td>
                <td>' . $rs->Week_header_Text .'</td>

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

       // edit an employee ajax request
    public function editSettings_mlb_today(Request $request) {
        $id = $request->id;
        $emp = mlbmins::find($id);
        return response()->json($emp);
    }

    // update an header ajax request
    public function updateSettings_today(Request $request) {
        $emp = mlbmins::find($request->header_id_today);
 
        $empDatas =[
        'Series_Text' => $request->date_settings_today,
    ];
 
        $emp->update($empDatas);
        return response()->json([
            'status' => 200,
        ]);
    }

    public function updateSettings_yesterday(Request $request) {
        $emp = mlbmins::find($request->header_id);
 
        $empDatas =[
        'MLine' => $request->yesterday_1_settings,
        'Even' => $request->yesterday_2_settings,
        'Np' => $request->thisweek_1_settings,
        'Week_Text' => $request->thisweek_2_settings,
        'Series_Text' => $request->date_settings,
        'Week_header_Text' => $request->week_text,
    ];
 
        $emp->update($empDatas);
        return response()->json([
            'status' => 200,
        ]);
    }


    // insert a new employee ajax request
public function store_mlb(Request $request) {
   
    // Create a new employee record
    mlbmins::create([
        'team_id' => $request->team_id,
        'MLine' => $request->mrt,
        'Even' => $request->one_loss,
        'Np' => $request->two_loss,
        'Week_Text' => $request->type,
        'Series_Text' => $request->the_category,
        'Game_Number' => $request->game,
        'Category' => $request->category,
        'Middle_text' => $request->middle
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Team created successfully',
    ]);
}

  // update an employee ajax request
    public function update_mlb(Request $request) {

         $fileName = '';
        $emp = mlbmins::find($request->emp_id);
      
 
        $empData =[
        'team_id' => $request->team_update,
        'MLine' => $request->mrt_update,
        'Even' => $request->one_loss_update,
        'Np' => $request->two_loss_update,
        'Week_Text' => $request->type_update,
        'Series_Text' => $request->the_category_update,
        'Game_Number' => $request->game_update,
        'Category' => $request->category_update,
        'Middle_text' => $request->middle_update,
        'status' => $request->team_status,
    ];
 
        $emp->update($empData);
        return response()->json([
            'status' => 200,
        ]);

    }

  // edit an employee ajax request
    public function edit_mlb(Request $request) {
        $id = $request->id;
        $emp = mlbmins::find($id);
        return response()->json($emp);
    }


    // delete an employee ajax request
    public function delete_mlb(Request $request) {
        $id = $request->id;
        $emp = mlbmins::find($id);
            // Delete the employee
    $emp->delete();
    }


    // Your delete method
public function setYesterday_mlb(Request $request) {
    try {
        // Delete rows where the "game" column value is "yesterday"
        mlbmins::where('game', 'yesterday')->delete();

        // Update rows where the "game" column value is "today" to "yesterday"
        mlbmins::where('game', 'today')->update(['game' => 'yesterday']);

        // Insert new row with provided data
        $newData = [
            'team_id' => 506,
            'MLine' => '0-0',
            'Even' =>'0',
            'Np' => '0-0',
            'Week_Text' => '0',
            'Series_Text' => 'Tendencies',
            'game' => 'today', // Set game as 'today'
            'created_at' => now(), // Current timestamp for created_at
            'updated_at' => now(), // Current timestamp for updated_at
        ];
        mlbmins::insert($newData);


        return response()->json(['success' => true, 'message' => 'Data successfully updated.']);
    } catch (QueryException $e) {
        // Handle database query exception
        return response()->json(['success' => false, 'message' => 'Error occurred while updating data: ' . $e->getMessage()], 500);
    } catch (\Exception $e) {
        // Handle other exceptions
        return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()], 500);
    }
}



    // Your delete method
    public function setghost_mlb(Request $request) {
        try {
            // Delete rows where the "game" column value is "yesterday"
            // mlbmins::where('game', 'yesterday')->delete();
    
            // Update rows where the "game" column value is "today" to "yesterday"
            mlbmins::where('Category', 'Misc')->update(['status' => 'Ghost']);
  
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
