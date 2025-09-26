<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class cfbtouchdownController extends Controller
{
    public function index(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', '4core CFB')
        ->where('alltimes.category', '4core')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.cfbplayoffs', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2025(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
        ->where('alltimes.category', '4core')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

       $teamIds = [
        'TEXAS'      => 49,
        'PENN-ST'    => 57,
        'GEORGIA'    => 107,
        'OHIO-STATE' => 56,
        'CLEMSON'    => 35,
        'LSU'        => 117,
        'MIAMI'      => 65,
        'NOTRE-DAME' => 137,
        'ALABAMA'    => 116,
        'OREGON'     => 97,
        'SOUTH-CAROLINA' => 111,
        'TEXAS-A-M'  => 50,
        'SMU'        => 133,
        'FLORIDA1'   => 108,
        'KANSAS-ST'  => 43,
        'MICHIGAN'   => 59,
        'BYU'        => 121,
        'ILLINOIS'   => 64,
        'IOWA'       => 58,
        'MISSOURI'   => 45,
        'OKLAHOMA'   => 48,
        'AUBURN'     => 113,
        'USC'        => 104,
        'ARIZONA-STATE' => 99,

    ];

    $weatherData = [];
    foreach ($teamIds as $team => $id) {
        $response = Http::get("https://sportsdata.com/api/weather/{$id}");
        //  $response = Http::get("http://test.sportsdataodds.com/api/weather/{$id}");
        $weatherData[$team] = $response->json();
    }

    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.cfbplayoffs2025', compact('fourcorewinCount','weatherData','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2024(){
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
        ->where('alltimes.category', '4core')
         ->orderBy('id', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.cfbplayoffs2024', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs');
    }

    public function index2023(){

        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear CFB')
        ->where('alltimes.category', '4core')
        // ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date_week) 
    ? 'Week ' . Carbon::parse($fourcore->date_week)->isoWeek 
    : 'Week 00';



    return view('pages.cfbplayoffs2023', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        // return view('pages.cfbplayoffs2023');
    }

}
