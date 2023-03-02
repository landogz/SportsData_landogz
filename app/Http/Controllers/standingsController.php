<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class standingsController extends Controller
{
    public function index(){
        return view('pages.standings');
    }
}
