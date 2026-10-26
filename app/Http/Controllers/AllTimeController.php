<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\alltime;
use App\Services\FourCore\FourCoreService;
use App\Services\TwoMinsAdmin\TwoMinsLedgerService;
use Illuminate\Support\Facades\DB; // Import the DB facade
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

    /**
     * Delete an alltime row (shared by /sdxperts, /spotlight_alltime and
     * /twominutes_overall).
     *
     * 2 Mins rows are the golden win-loss ledger, so those go through the
     * ledger service to be audited first; every other page keeps its existing
     * behaviour.
     */
    public function deletespotlight(Request $request, TwoMinsLedgerService $ledger) {
        $emp = alltime::find($request->id);

        if (! $emp) {
            return response()->json(['status' => 404, 'message' => 'Entry not found.'], 404);
        }

        if ($emp->category === '2minutes' && $emp->sport === '2minutes') {
            $ledger->delete((int) $emp->id);

            return response()->json(['status' => 200, 'message' => 'Entry deleted.']);
        }

        $emp->delete();

        return response()->json(['status' => 200, 'message' => 'Entry deleted.']);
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
            <th>Sport</th>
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
            <td>' . $rs->sport_name . ($rs->default == 1 ? ' (Default Sport)' : '') . '</td>
            
            <td>
            <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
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
    ->orderBy('id', 'desc')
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
            <td>' . $rs->date_week .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
            <td>' . $rs->profit .'</td>
            <td>' . $rs->sport . ($rs->default == 1 ? ' (Default Sport)' : '') . '</td>
            <td>
            <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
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

public function deletefourcore(Request $request)
{
    $emp = alltime::find($request->id);
    if ($emp) {
        $emp->delete();
    }

    return response()->json(['status' => 200]);
}

private function renderFourcoreTable($employee)
{
    if ($employee->count() > 0) {
        $output = '<table class="table table-hover" id="settings">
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
            <td>' . $rs->date_week .'</td>
            <td>' . $rs->win .'</td>
            <td>' . $rs->loss .'</td>
            <td>' . $rs->profit .'</td>
            <td>' . $rs->sport . ($rs->default == 1 ? ' (Default Sport)' : '') . '</td>
            <td>
            <a href="#" id="' . $rs->id . '" class="text-success mx-1 editIconSettings" data-bs-toggle="modal" data-bs-target="#editheaderModal"><i class="bi-pencil-square h4"></i></a>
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

public function fourcore_nba() {
    $employee = DB::table('alltimes')
        ->where('alltimes.category', '4core')
        ->where(function ($q) {
            $q->where('alltimes.sport', 'like', '4core NBA%')
              ->orWhere('alltimes.sport', 'like', 'LYear NBA%');
        })
        ->orderBy('id', 'desc')
        ->get();

    $this->renderFourcoreTable($employee);
}

public function fourcore_wnba() {
    $employee = DB::table('alltimes')
        ->where('alltimes.category', '4core')
        ->where(function ($q) {
            $q->where('alltimes.sport', 'like', '4core WNBA%')
              ->orWhere('alltimes.sport', 'like', 'LYear WNBA%');
        })
        ->orderBy('id', 'desc')
        ->get();

    $this->renderFourcoreTable($employee);
}

public function fourcore_cbb() {
    $employee = DB::table('alltimes')
        ->where('alltimes.category', '4core')
        ->where(function ($q) {
            $q->where('alltimes.sport', 'like', '4core CBB%')
              ->orWhere('alltimes.sport', 'like', 'LYear CBB%');
        })
        ->orderBy('id', 'desc')
        ->get();

    $this->renderFourcoreTable($employee);
}

public function display(){
    $combinedData = DB::table('alltimes')
    ->where('alltimes.sport', 'spotlight')
    // ->where('alltimes.category', 'spotlight')
    ->orderBy('date', 'desc')
    ->get();


    $combinedData_sdx = DB::table('alltimes')
    ->where('alltimes.sport', 'sdxperts')
    // ->where('alltimes.category', 'spotlight')
    ->orderBy('date', 'desc')
    ->get();

    $combinedData_mins = DB::table('alltimes')
    ->where('alltimes.sport', '2minutes')
    // ->where('alltimes.category', 'spotlight')
    ->orderBy('date', 'desc')
    ->get();

    $combinedData_cores = DB::table('alltimes')
    ->where('alltimes.sport', '4core')
    // ->where('alltimes.category', 'spotlight')
    ->orderBy('date', 'desc')
    ->get();

    $combinedData_NBA = DB::table('alltimes')
    ->where('alltimes.sport', 'nba')
    ->where('alltimes.category', 'spotlight')
    ->orderBy('date', 'desc')
    ->get();

    $combinedData_MLBsport = DB::table('alltimes')
    ->where('alltimes.sport', 'mlb')
    ->where('alltimes.category', 'spotlight')
    ->orderBy('date', 'desc')
    ->get();

    // dd($combinedData);
    return view('pages.alltimedisplay', compact('combinedData','combinedData_sdx','combinedData_mins','combinedData_cores', 'combinedData_NBA', 'combinedData_MLBsport'));
    // return view('pages.admin')->with('teams',$teams);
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

/**
 * Add a day to the 2 Mins ledger.
 *
 * Delegates to TwoMinsLedgerService so the write is stamped with a season and
 * recorded with its actor. Writing straight to the model here left rows with a
 * null season_year and no provenance.
 */
public function store_twominutes(Request $request, TwoMinsLedgerService $ledger) {
    $ledger->create([
        'date' => $request->date,
        'win' => $request->win,
        'loss' => $request->loss,
        'profit' => $request->profit,
        'sport_name' => $request->sport,
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Report added successfully',
    ]);
}


public function get_sport_data(Request $request)
{
    $sport = $request->input('sport');
    if($sport == '2mins'){
             // Get the last added date from the table
            $lastAddedDate = alltime::whereNotNull('sport_name')
            ->orderBy('date', 'desc')
            ->value('date'); // Get the most recent date

        if (!$lastAddedDate) {
            return response()->json(['status' => 404, 'message' => 'No data found']);
        }

        // Use the last added date as the reference date
        $today = Carbon::parse($lastAddedDate)->format('Y-m-d');

          // Fetch and sum all records with a non-null sport_name and the last added date
            $data = alltime::whereNotNull('sport_name')
            ->where('category', '2minutes')
            ->whereDate('date', $today)
            ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit')
            ->first();

            // Format the last added date for response (m/d)
    $formattedRecordDate_per = Carbon::parse($lastAddedDate)->format('m/d');

    $minprofit = 0;
    if ($data->profit > 0) {
        $minprofit = '+' .$data->profit;
    }
    else{
        $minprofit = $data->profit;
    }


    return response()->json([
        'status' => 200,
        'data' => [
            'win' => $data->win,
            'loss' => $data->loss,
            'profit' => $minprofit,
            'date' => $formattedRecordDate_per, // Use the formatted date here
        ]
    ]);


    }
    else if($sport == '4core' || $sport == 'NFL_core' || $sport == 'CFB_core' || $sport == 'NBA_core' || $sport == 'CBB_core'){
       
        // Four Core for the season on show. "4core" means every league summed;
        // anything else is one league on its own.
        //
        // The overall branch previously counted only CFB and NFL and labelled
        // the result "2024" regardless of season.
        $fourCoreService = app(FourCoreService::class);
        $combined = $fourCoreService->combined();

        if ($sport == '4core') {
            $fourcorewinCount = (int) $combined['win'];
            $fourcorelossCount = (int) $combined['loss'];
            $fourcoreprofit = (string) $combined['profit_display'];
            $fourcorerecordDate = (string) $combined['season'];
        } else {
            $league = strtoupper(str_replace('_core', '', $sport));

            $match = collect($combined['leagues'])
                ->firstWhere('league', $league);

            $fourcorewinCount = (int) ($match['win'] ?? 0);
            $fourcorelossCount = (int) ($match['loss'] ?? 0);
            $fourcoreprofit = $fourCoreService->formatProfit((int) ($match['profit'] ?? 0));
            // Prefer calendar year for the card title via `label`; `date` may be week.
            $fourcorerecordDate = (string) ($match['week_label'] ?? $combined['season']);
        }

        return response()->json([
            'status' => 200,
            'data' => [
                'win' => $fourcorewinCount,
                'loss' => $fourcorelossCount,
                'profit' => $fourcoreprofit !== '' ? $fourcoreprofit : '0',
                'date' => $fourcorerecordDate !== '' ? $fourcorerecordDate : (string) $combined['season'],
                'label' => (string) ($combined['label'] ?? ('4 Core ' . $combined['season'])),
                'sport' => '4core',
            ],
        ]);

    }
    else{
    // Fetch the data from the alltime table where default = 1
    // $data = alltime::where('sport_name', $sport)
    // ->orderBy('id', 'desc')
    // ->first(); // Assuming there's only one default sport

        
    // $recordDate_per = Carbon::parse($data->date);
    // $formattedRecordDate_per = $recordDate_per->format('m/d');

    $dataCount = alltime::where('sport_name', $sport)->count();

        if ($dataCount > 0) {
            $data = alltime::where('sport_name', $sport)
                ->orderBy('id', 'desc')
                ->first(); // Get the latest record

            $recordDate_per = Carbon::parse($data->date);
            $formattedRecordDate_per = $recordDate_per->format('m/d');

            return response()->json([
                'status' => 200,
                'data' => [
                    'win' => $data->win,
                    'loss' => $data->loss,
                    'profit' => $data->profit,
                    'date' => $formattedRecordDate_per, // Use the formatted date here
                ]
            ]);


        } else {
            $data = null;
            $formattedRecordDate_per = null; // No records, so set date to null

            return response()->json([
                'status' => 200,
                'data' => [
                    'win' => 0,
                    'loss' => 0,
                    'profit' => 0,
                    'date' => '', // Use the formatted date here
                ]
            ]);
        }

    }

    // if ($data) {

    //     return response()->json([
    //         'status' => 200,
    //         'data' => [
    //             'win' => $data->win,
    //             'loss' => $data->loss,
    //             'profit' => $data->profit,
    //             'date' => $formattedRecordDate_per, // Use the formatted date here
    //         ]
    //     ]);
    // } else {
    //     return response()->json(['status' => 400, 'message' => 'No data found']);
    // }
}



public function get_default_sport() {

    $defaultSport = alltime::where('default', 1)
    ->where('category', '2minutes')  // Add the category filter
    ->first(); // Get the first sport with default = 1 and category = 2minutes

    return response()->json([
        'status' => 200,
        'sport' => $defaultSport ? $defaultSport->sport_name : "all"
    ]);
}


public function get_default_sport_core() {
    $defaultSport = alltime::where('default', 1)
    ->where('category', '4core')  // Add the category filter
    ->first(); // Get the first sport with default = 1 and category = 2minutes
    
    return response()->json([
        'status' => 200,
        'sport' => $defaultSport ? $defaultSport->sport : "all"
    ]);
}

public function store_defaultminutes(Request $request) {   

    alltime::where('category', '2minutes')  // Add the category filter
        ->update(['default' => null]);

            if($request->sport == 'all'){
                
            }
            else{
                alltime::where('sport_name', $request->sport)
                ->latest() // Or use orderBy('id', 'desc') if you want to sort by ID
                ->first()
                ->update(['default' => 1]);
            }

    

    return response()->json([
        'status' => 200,
        'message' => 'Default selected',
    ]);
}

public function store_defaultminutes_core(Request $request) {   

    alltime::where('category', '4core')  // Add the category filter
    ->update(['default' => null]);

    if($request->sport == 'all'){
                
    }
    else{
        alltime::where('sport', $request->sport)
        ->where('category', '4core')  // Add the category filter
       ->latest() // Or use orderBy('id', 'desc') if you want to sort by ID
       ->first()
       ->update(['default' => 1]);
    }
   

    return response()->json([
        'status' => 200,
        'message' => 'Default selected',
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
    $sport = (string) $request->core;

    // Four Core reads are scoped by season_year, so a row saved without one
    // is invisible to the lobby, the home page and the Results Center.
    // Live "4core X" stamps the current calendar year (ET); "LYear X" is
    // the year behind it.
    $fourCore = app(FourCoreService::class);
    $liveSeason = $fourCore->ensureCurrentCalendarSeason();
    $seasonYear = str_starts_with($sport, 'LYear ')
        ? $liveSeason - 1
        : $liveSeason;

    alltime::create([
        'date_week' => \App\Support\WeekLabel::normalize($request->date),
        'win' => $request->win,
        'loss' => $request->loss,
        'profit' => $request->profit,
        'category' => '4core',
        'sport' => $sport,
        'season_year' => $seasonYear,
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
    'date_week' => \App\Support\WeekLabel::normalize($request->date_update),
    'win' => $request->win_update,
    'loss' => $request->loss_update,
    'profit' => $request->profit_update,
    'sport' => $request->core_update,
    ];

    // Only fill a missing season. An existing one is left alone because a
    // rollover deliberately keeps season_year while moving a row to LYear.
    if ($emp->season_year === null) {
        $fourCore = app(FourCoreService::class);
        $liveSeason = $fourCore->ensureCurrentCalendarSeason();
        $empDatas['season_year'] = str_starts_with((string) $request->core_update, 'LYear ')
            ? $liveSeason - 1
            : $liveSeason;
    }

    $emp->update($empDatas);
    return response()->json([
        'status' => 200,
    ]);
}

/**
 * Edit a day in the 2 Mins ledger.
 *
 * This is the write that most needed a trail: the ledger is the golden win-loss
 * record, and until now an edit left no record of who made it or what the figure
 * was before.
 */
public function updateSettings_twominutes(Request $request, TwoMinsLedgerService $ledger) {
    try {
        $ledger->update((int) $request->header_id, [
            'date' => $request->date_update,
            'win' => $request->win_update,
            'loss' => $request->loss_update,
            'profit' => $request->profit_update,
            'sport_name' => $request->sport_update,
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 404,
            'message' => $e->getMessage(),
        ], 404);
    }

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

public function getBoxStatistics(Request $request) {
    $category = $request->input('category', 'spotlight');
    $sport = $request->input('sport', null); // new: get sport from request

    // Get yesterday's date
    $yesterday = Carbon::yesterday()->format('Y-m-d');

    // Get last 7 days data
    $last7Days = Carbon::now()->subDays(7)->format('Y-m-d');
    $query = DB::table('alltimes');

    // For 2minutes, filter by sport_name; for others, filter by sport
    if ($category === '2minutes') {
        $query = $query->where('category', '2minutes');
        if (!empty($sport)) {
            $query = $query->where('sport_name', $sport);
        }
    } else {
        $query = $query->where('sport', $category);
    }

    $last7DaysData = (clone $query)
        ->whereDate('date', '>=', $last7Days)
        ->select(
            DB::raw('SUM(win) as total_wins'),
            DB::raw('SUM(loss) as total_losses'),
            DB::raw('SUM(profit) as total_profit')
        )
        ->first();

    $yesterdayData = (clone $query)
        ->whereDate('date', $yesterday)
        ->select(
            DB::raw('SUM(win) as total_wins'),
            DB::raw('SUM(loss) as total_losses'),
            DB::raw('SUM(profit) as total_profit')
        )
        ->first();

    $last30Days = Carbon::now()->subDays(30)->format('Y-m-d');
    $last30DaysData = (clone $query)
        ->whereDate('date', '>=', $last30Days)
        ->select(
            DB::raw('SUM(win) as total_wins'),
            DB::raw('SUM(loss) as total_losses'),
            DB::raw('SUM(profit) as total_profit')
        )
        ->first();

    return response()->json([
        'last7Days' => [
            'wins' => $last7DaysData->total_wins ?? 0,
            'losses' => $last7DaysData->total_losses ?? 0,
            'profit' => $last7DaysData->total_profit ?? 0
        ],
        'yesterday' => [
            'wins' => $yesterdayData->total_wins ?? 0,
            'losses' => $yesterdayData->total_losses ?? 0,
            'profit' => $yesterdayData->total_profit ?? 0
        ],
        'last30Days' => [
            'wins' => $last30DaysData->total_wins ?? 0,
            'losses' => $last30DaysData->total_losses ?? 0,
            'profit' => $last30DaysData->total_profit ?? 0
        ]
    ]);
}

}
