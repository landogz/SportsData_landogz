<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB; // Import the DB facade
use Carbon\Carbon;
use Illuminate\Http\Request;

class nfltouchdownController extends Controller
{
    public function index(){
        return view('pages.nfltouchdown');
    }

    public function indexTwo(){
        return view('pages.nfltouchdown-2');
    }

    public function index2024(){
        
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
    $fourcorerecordDate = Carbon::parse($fourcore->date)->format('m/d');



    return view('pages.nfltouchdown-2024', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));
   
    }

}
