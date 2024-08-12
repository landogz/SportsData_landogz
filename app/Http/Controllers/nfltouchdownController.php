<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class nfltouchdownController extends Controller
{
    public function index(){
        return view('pages.nfltouchdown');
    }

    public function indexTwo(){
<<<<<<< HEAD

        $fourcore = DB::table('alltimes')
        ->where('alltimes.sport', 'LYear')
        ->where('alltimes.category', '4core')
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first(); 

         
    // Prepare data for the view
    $fourcorewinCount = $fourcore->win ?? 0; // Assuming win is a column
    $fourcorelossCount = $fourcore->loss ?? 0; // Assuming loss is a column
    $fourcoreprofit = $fourcore->profit ?? 0; // Assuming loss is a column
    $fourcorerecordDate = isset($fourcore->date) ? Carbon::parse($fourcore->date)->format('m/d') : '00/00';



    return view('pages.nfltouchdown-2', compact('fourcorewinCount','fourcorelossCount','fourcorerecordDate','fourcoreprofit'));


        // return view('pages.nfltouchdown-2');
=======
        return view('pages.nfltouchdown-2');
>>>>>>> 8aa402fb04947e525377f19be4ef0ed11a95df28
    }
}
