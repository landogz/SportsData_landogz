<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class Wnba4CoreAdminController extends Controller
{
    public function index(): View
    {
        return view('auth.admin.wnba4.index', [
            'teams' => config('wnba4core.teams', []),
            'seasons' => config('wnba4core.seasons', []),
            'months' => config('wnba4core.months', []),
            'atsResults' => config('wnba4core.ats_results', []),
        ]);
    }
}
