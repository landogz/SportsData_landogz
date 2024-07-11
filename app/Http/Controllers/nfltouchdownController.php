<?php

namespace App\Http\Controllers;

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
        return view('pages.nfltouchdown-2024');
    }
}
