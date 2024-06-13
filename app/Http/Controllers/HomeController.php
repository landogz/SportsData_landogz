<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // public function index(){
    //     return view('pages.home');
    // }

    public function index(){

        $yesterday = Carbon::yesterday()->format('m/d');

   
        $winLossCounts = DB::table('alltimes')
        ->where('alltimes.sport', 'spotlight')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        $winLossCounts_performance = DB::table('alltimes')
        ->where('alltimes.sport', 'spotlight')
        ->where('alltimes.category', 'Yesterday')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        $sdxCounts = DB::table('alltimes')
        ->where('alltimes.sport', 'sdxperts')
        ->where('alltimes.category', 'sdxperts')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        $twominCounts = DB::table('alltimes')
        ->where('alltimes.sport', '2minutes')
        ->where('alltimes.category', '2minutes')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', '4core')
        ->where('alltimes.category', '4core')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

       
    // Prepare data for the view
    $winCount = $winLossCounts->win ?? 0; // Assuming win is a column
    $lossCount = $winLossCounts->loss ?? 0; // Assuming loss is a column
    $recordDate = Carbon::parse($winLossCounts->date);

    // Prepare data for the view
    $winCount_per = $winLossCounts_performance->win ?? 0; // Assuming win is a column
    $lossCount_per = $winLossCounts_performance->loss ?? 0; // Assuming loss is a column
    $recordDate_per = Carbon::parse($winLossCounts_performance->date);
    $formattedRecordDate_per = $recordDate_per->format('m/d');

    
    // Prepare data for the view
    $sdxwinCount = $sdxCounts->win ?? 0; // Assuming win is a column
    $sdxlossCount = $sdxCounts->loss ?? 0; // Assuming loss is a column
    $sdxrecordDate = Carbon::parse($sdxCounts->date)->format('m/d');


    // Prepare data for the view
    $twominwinCount = $twominCounts->win ?? 0; // Assuming win is a column
    $twominlossCount = $twominCounts->loss ?? 0; // Assuming loss is a column
    $twominrecordDate = Carbon::parse($twominCounts->date)->format('m/d');

    
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcorerecordDate = Carbon::parse($fourcore->date)->format('m/d');

    // Format the date to 'mm/dd'
    $formattedRecordDate = $recordDate->format('m/d');
    $dateString = '';
    if ($recordDate->isToday()) {
        $dateString = 'Today';
    } else {
        $dateString = 'Y\'Day';
    }

//  dd($dateString);
        return view('pages.home', compact( 'winCount_per', 'lossCount_per','formattedRecordDate_per','winCount', 'lossCount','formattedRecordDate','dateString','sdxwinCount','sdxlossCount','sdxrecordDate','twominwinCount','twominlossCount','twominrecordDate','fourcorewinCount','fourcorelossCount','fourcorerecordDate'));
    }
}
