<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Finals_resultsController extends Controller
{
    public function index(){
        return view('pages.finalresults');
    }
}
