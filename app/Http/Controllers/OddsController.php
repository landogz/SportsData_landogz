<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OddsController extends Controller
{
    public function index(){
        // return view('pages.odds');
        return view('pages.finals');
    }

    /**
     * Function Get Sports Odds
     * @return data array
     *
    */
    public function getSportsOdds(){
        
    }
}
