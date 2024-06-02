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
        ->where('alltimes.category', 'spotlight')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

       
    // Prepare data for the view
    $winCount = $winLossCounts->win ?? 0; // Assuming win is a column
    $lossCount = $winLossCounts->loss ?? 0; // Assuming loss is a column
    $recordDate = Carbon::parse($winLossCounts->date);

    // Format the date to 'mm/dd'
    $formattedRecordDate = $recordDate->format('m/d');
    $dateString = '';
    if ($recordDate->isToday()) {
        $dateString = 'Today';
    } else {
        $dateString = 'Y\'day';
    }

//  dd($dateString);
        return view('pages.home', compact( 'winCount', 'lossCount','formattedRecordDate','dateString'));
    }
}
