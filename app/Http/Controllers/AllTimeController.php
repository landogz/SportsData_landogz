<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\alltime;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class AllTimeController extends Controller
{
public function nba_spotlight() {
        $employee = DB::table('alltimes')
        ->where('alltimes.sport', 'nba')
        ->where('alltimes.category', 'spotlight')
        ->orderBy('date', 'desc')
        ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
          <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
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


public function nba_tendencies() {
    $employee = DB::table('alltimes')
    ->where('alltimes.sport', 'nba')
    ->where('alltimes.category', 'tendencies')
    ->orderBy('date', 'desc')
    ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
        <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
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


public function store_nba_spotlight(Request $request) {   
    // Create a new  record
    alltime::create([
        'date' => $request->date,
        'win' => $request->win,
        'loss' => $request->loss,
        'category' => $request->category,
        'sport' => 'nba',
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}

public function editspotlight_nba(Request $request) {
    $id = $request->id;
    $emp = alltime::find($id);
    return response()->json($emp);
}

public function updateSettings_nba(Request $request) {
    $emp = alltime::find($request->header_id);

    $empDatas =[
    'date' => $request->date_update,
    'win' => $request->win_update,
    'loss' => $request->loss_update,
    'category' => $request->category_update,
    ];

    $emp->update($empDatas);
    return response()->json([
        'status' => 200,
    ]);
}


public function mlb_spotlight() {
    $employee = DB::table('alltimes')
    ->where('alltimes.sport', 'mlb')
    ->where('alltimes.category', 'spotlight')
    ->orderBy('date', 'desc')
    ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
        <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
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


public function mlb_tendencies() {
    $employee = DB::table('alltimes')
    ->where('alltimes.sport', 'mlb')
    ->where('alltimes.category', 'tendencies')
    ->orderBy('date', 'desc')
    ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
        <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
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


public function store_mlb_spotlight(Request $request) {   
    // Create a new  record
    alltime::create([
        'date' => $request->date,
        'win' => $request->win,
        'loss' => $request->loss,
        'category' => $request->category,
        'sport' => 'mlb',
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}

public function editspotlight_mlb(Request $request) {
    $id = $request->id;
    $emp = alltime::find($id);
    return response()->json($emp);
}

public function updateSettings_mlb(Request $request) {
    $emp = alltime::find($request->header_id);

    $empDatas =[
    'date' => $request->date_update,
    'win' => $request->win_update,
    'loss' => $request->loss_update,
    'category' => $request->category_update,
    ];

    $emp->update($empDatas);
    return response()->json([
        'status' => 200,
    ]);
}

public function spotlight() {
    $employee = DB::table('alltimes')
    ->where('alltimes.sport', 'spotlight')
    // ->where('alltimes.category', 'spotlight')
    ->orderBy('date', 'desc')
    ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
        <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Day</th>
            <th>Profit</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
            <td>' . $rs->category .'</td>
            <td>' . $rs->profit .'</td>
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

public function twominutes() {
    $employee = DB::table('alltimes')
    ->where('alltimes.sport', '2minutes')
    ->where('alltimes.category', '2minutes')
    ->orderBy('date', 'desc')
    ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
        <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Profit</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
            <td>' . $rs->profit .'</td>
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

public function sdxperts_list() {
    $employee = DB::table('alltimes')
    ->where('alltimes.sport', 'sdxperts')
    ->where('alltimes.category', 'sdxperts')
    ->orderBy('date', 'desc')
    ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
        <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Profit</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
            <td>' . $rs->profit .'</td>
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
public function marquee_list() {
    $employee = DB::table('alltimes')
    ->where('alltimes.sport', 'marquee')
    ->where('alltimes.category', 'today')
    ->orderBy('date', 'desc')
    ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
        <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Day</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
            <td>' . $rs->category .'</td>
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

public function fourcore() {
    $employee = DB::table('alltimes')
    // ->where('alltimes.sport', '4core')
    ->where('alltimes.category', '4core')
    ->orderBy('date', 'desc')
    ->get();

    $output = '';
    if ($employee->count() > 0) {
        $output .= '<table class="table table-hover" id="settings">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400"> 
        <tr>
            <th>Date</th>
            <th>Win</th>
            <th>Loss</th>
            <th>Profit</th>
            <th>For</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>';
        foreach ($employee as $rs) {
            $output .= '<tr>
            <td>' . $rs->date .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
            <td>' . $rs->profit .'</td>
            <td>' . $rs->sport .'</td>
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

public function display() {
    $timezone = 'America/New_York'; // Set your desired US timezone

    $combinedData = DB::table('alltimes')
        ->where('alltimes.sport', 'spotlight')
        ->orderBy('date', 'desc')
        ->get()
        ->each(function ($item) use ($timezone) {
            $item->date = Carbon::parse($item->date)->setTimezone($timezone);
        });

    $combinedData_sdx = DB::table('alltimes')
        ->where('alltimes.sport', 'sdxperts')
        ->orderBy('date', 'desc')
        ->get()
        ->each(function ($item) use ($timezone) {
            $item->date = Carbon::parse($item->date)->setTimezone($timezone);
        });

    $combinedData_mins = DB::table('alltimes')
        ->where('alltimes.sport', '2minutes')
        ->orderBy('date', 'desc')
        ->get()
        ->each(function ($item) use ($timezone) {
            $item->date = Carbon::parse($item->date)->setTimezone($timezone);
        });

    $combinedData_cores = DB::table('alltimes')
        ->where('alltimes.sport', '4core')
        ->orderBy('date', 'desc')
        ->get()
        ->each(function ($item) use ($timezone) {
            $item->date = Carbon::parse($item->date)->setTimezone($timezone);
        });

    $combinedData_NBA = DB::table('alltimes')
        ->where('alltimes.sport', 'nba')
        ->where('alltimes.category', 'spotlight')
        ->orderBy('date', 'desc')
        ->get()
        ->each(function ($item) use ($timezone) {
            $item->date = Carbon::parse($item->date)->setTimezone($timezone);
        });

    $combinedData_MLBsport = DB::table('alltimes')
        ->where('alltimes.sport', 'mlb')
        ->where('alltimes.category', 'spotlight')
        ->orderBy('date', 'desc')
        ->get()
        ->each(function ($item) use ($timezone) {
            $item->date = Carbon::parse($item->date)->setTimezone($timezone);
        });

    return view('pages.alltimedisplay', compact('combinedData', 'combinedData_sdx', 'combinedData_mins', 'combinedData_cores', 'combinedData_NBA', 'combinedData_MLBsport'));
}


public function store_spotlight(Request $request) {   
    // Create a new  record
    alltime::create([
        'date' => $request->date,
        'win' => $request->win,
        'loss' => $request->loss,
        'category' => $request->day,
        'profit' => $request->profit,
        'sport' => 'spotlight',
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}

public function store_twominutes(Request $request) {   
    // Create a new  record
    alltime::create([
        'date' => $request->date,
        'win' => $request->win,
        'loss' => $request->loss,
        'profit' => $request->profit,
        'category' => '2minutes',
        'sport' => '2minutes',
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}

public function store_sdxperts(Request $request) {   
    // Create a new  record
    alltime::create([
        'date' => $request->date,
        'win' => $request->win,
        'loss' => $request->loss,
        'profit' => $request->profit,
        'category' => 'sdxperts',
        'sport' => 'sdxperts',
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}

public function store_fourcore(Request $request) {   
    // Create a new  record
    alltime::create([
        'date' => $request->date,
        'win' => $request->win,
        'loss' => $request->loss,
        'profit' => $request->profit,
        'category' => '4core',
        'sport' => $request->core,
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Employee created successfully',
    ]);
}


public function updateSettings_spot(Request $request) {
    $emp = alltime::find($request->header_id);

    $empDatas =[
    'date' => $request->date_update,
    'win' => $request->win_update,
    'loss' => $request->loss_update,
    'category' => $request->day_update,
    'profit' => $request->profit_update,
    ];

    $emp->update($empDatas);
    return response()->json([
        'status' => 200,
    ]);
}

public function updateSettings_fourcore(Request $request) {
    $emp = alltime::find($request->header_id);

    $empDatas =[
    'date' => $request->date_update,
    'win' => $request->win_update,
    'loss' => $request->loss_update,
    'profit' => $request->profit_update,
    'sport' => $request->core_update,
    ];

    $emp->update($empDatas);
    return response()->json([
        'status' => 200,
    ]);
}

public function updateSettings_twominutes(Request $request) {
    $emp = alltime::find($request->header_id);

    $empDatas =[
    'date' => $request->date_update,
    'win' => $request->win_update,
    'loss' => $request->loss_update,
    'profit' => $request->profit_update,
    ];

    $emp->update($empDatas);
    return response()->json([
        'status' => 200,
    ]);
}

public function updateSettings_sdxperts(Request $request) {
    $emp = alltime::find($request->header_id);

    $empDatas =[
    'date' => $request->date_update,
    'win' => $request->win_update,
    'loss' => $request->loss_update,
    'profit' => $request->profit_update,
    ];

    $emp->update($empDatas);
    return response()->json([
        'status' => 200,
    ]);
}

public function editspotlight(Request $request) {
    $id = $request->id;
    $emp = alltime::find($id);
    return response()->json($emp);
}

public function editsdxperts(Request $request) {
    $id = $request->id;
    $emp = alltime::find($id);
    return response()->json($emp);
}

public function edittwominutes(Request $request) {
    $id = $request->id;
    $emp = alltime::find($id);
    return response()->json($emp);
}

public function editfourcore(Request $request) {
    $id = $request->id;
    $emp = alltime::find($id);
    return response()->json($emp);
}

}
