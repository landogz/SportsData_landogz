<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinalsController extends Controller
{
    public function index(){
        // return view('pages.finals');
        return view('pages.odds');
    }
}
