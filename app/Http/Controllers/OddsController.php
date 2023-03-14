<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OddsController extends Controller
{
    public function index(){
        return view('pages.odds');
    }

    /**
     * Function Get Sports Odds
     * @return data array
     *
    */
    public function getSportsOdds(){
        
    }
}
