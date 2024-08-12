<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;

class cfbtouchdownController extends Controller
{
    public function index(){
 
           
        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', '4core')
        ->where('alltimes.category', '4core')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

        
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date) ? Carbon::parse($fourcore->date)->format('m/d') : '00/00';



    return view('pages.cfbplayoffs', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
        return view('pages.cfbplayoffs');
    }

    public function index2023(){

        
        return view('pages.cfbplayoffs2023');
    }

}
