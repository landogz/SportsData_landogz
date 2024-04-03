<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NBAmins extends Controller
{
    public function index(){
        return view('pages.nba');
    }
}
