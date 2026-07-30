<?php

namespace App\Http\Controllers\TwominutesComplex;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class TwominutesComplexPageController extends Controller
{
    public function index(): View
    {
        return view('pages.twominutes-complex.index');
    }
}
