<?php

namespace App\Http\Controllers;

use App\Services\Mlb2minsTest\Mlb2minsTestDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Illuminate\Support\Facades\Auth;

class MLBmins extends Controller
{
public function index(){
    

//         // Check if the user is authenticated
//         if (!Auth::check()) {
//             // If not logged in, redirect to login page with redirect parameter
//             return redirect()->route('login', [
//                 'redirect' => urlencode('mlb2mins')
//             ])->with('error', 'Please log in first.');
//         }

//     $combinedData = DB::table('mlbmins')
//     ->join('teams', 'teams.id', '=', 'mlbmins.team_id') // Join teams based on team_id
//     ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id') // Join teams_name based on team_id
//     ->select('teams.*', 'mlbmins.*', 'teams_name.team_location', 'teams_name.team_nickname') // Select all columns from both tables plus specific columns from teams_name
//     // ->where('teams.sport_id', 3) // Additional condition on 'sport_id'
//     // ->where('teams.league_id', 5) // Additional condition on 'league_id'
//     ->where('mlbmins.game', 'today') // Additional condition on 'game yday/today'
//     ->orderBy('mlbmins.Game_Number') // Order by Game_Number
//     ->get(); 

//   //dd($combinedData);
//         return view('pages.mlb', compact('combinedData'));
//         // return view('pages.admin')->with('teams',$teams);



$query = DB::table('mlbmins')
->join('teams', 'teams.id', '=', 'mlbmins.team_id')
->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
->select('teams.*', 'mlbmins.*', 'teams_name.team_location', 'teams_name.team_nickname')
->where('mlbmins.game', 'today');

if (!Auth::check()) {
// If user is NOT logged in, get 2 records per category
$categories = ['The Good', 'The Bad', 'Misc'];
$combinedData = collect();

foreach ($categories as $category) {
    $records = (clone $query)
        ->where('mlbmins.category', $category)
        ->orderBy('mlbmins.Game_Number')
        ->limit(2)
        ->get();

    if ($records->count() > 0) {
        $records[0]->replace_image_with_login = false; // Show image for 1st record
    }

    if ($records->count() > 1) {
        $records[1]->replace_image_with_login = true; // Show login button for 2nd record
    }

    $combinedData = $combinedData->merge($records);
}

 // Add one record where team_id = 506 but change its image in view
 $team506Record = (clone $query)
 ->where('mlbmins.team_id', 506)
 ->orderBy('mlbmins.Game_Number')
 ->limit(1)
 ->first();

if ($team506Record) {
 // Set a flag to change its image in the view
 $team506Record->replace_image_with_login = true;
 $combinedData->push($team506Record);
}

} else {
// If user is logged in, retrieve all matching records
$combinedData = $query->orderBy('mlbmins.Game_Number')->get();
}

return view('pages.mlb', compact('combinedData'));

    }
public function index1(){
    $query = DB::table('mlbmins')
    ->join('teams', 'teams.id', '=', 'mlbmins.team_id')
    ->join('teams_name', 'teams.team_id', '=', 'teams_name.team_id')
    ->select('teams.*', 'mlbmins.*', 'teams_name.team_location', 'teams_name.team_nickname')
    ->where('mlbmins.game', 'yesterday');

if (!Auth::check()) {
    // If user is NOT logged in, get 2 records per category
    $categories = ['The Good', 'The Bad', 'Misc'];
    $combinedData = collect();

    foreach ($categories as $category) {
        $records = (clone $query)
            ->where('mlbmins.category', $category)
            ->orderBy('mlbmins.Game_Number')
            ->limit(2)
            ->get();

        if ($records->count() > 0) {
            $records[0]->replace_image_with_login = false; // Show image for 1st record
        }

        if ($records->count() > 1) {
            $records[1]->replace_image_with_login = true; // Show login button for 2nd record
        }

        $combinedData = $combinedData->merge($records);
    }

     // Add one record where team_id = 506 but change its image in view
     $team506Record = (clone $query)
     ->where('mlbmins.team_id', 506)
     ->orderBy('mlbmins.Game_Number')
     ->limit(1)
     ->first();

 if ($team506Record) {
     // Set a flag to change its image in the view
     $team506Record->replace_image_with_login = true;
     $combinedData->push($team506Record);
 }

} else {
    // If user is logged in, retrieve all matching records
    $combinedData = $query->orderBy('mlbmins.Game_Number')->get();
}

return view('pages.mlby', compact('combinedData'));
}

    public function indexTest(Request $request, Mlb2minsTestDataService $dataService)
    {
        return view('pages.mlb2mins-test', [
            'mlb2minsTestData' => $dataService->build($request),
        ]);
    }

    /**
     * Full Matrix payload for live polling on /mlb2mins-test.
     */
    public function matrixSnapshot(Request $request, Mlb2minsTestDataService $dataService)
    {
        return response()->json($dataService->build($request));
    }
}
