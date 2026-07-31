<?php

namespace App\Http\Controllers\TwominutesComplex;

use App\Http\Controllers\Controller;
use App\Services\TwominutesComplex\TwominutesComplexPageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TwominutesComplexPageController extends Controller
{
    public function index(Request $request, TwominutesComplexPageService $service): View
    {
        $sport = strtolower(trim((string) $request->query('sport', 'nba')));

        return view('pages.twominutes-complex.index', [
            'page' => $service->build($sport),
        ]);
    }
}
