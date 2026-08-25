<?php

namespace App\Http\Controllers\Nba2mins;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Nba2minsPageController extends Controller
{
    public function index(): View
    {
        if (!Auth::check()) {
            abort(401);
        }

        $teamsData = DB::table('teams')
            ->where(function ($query) {
                $query->where('sport_id', 2)
                    ->where('league_id', 3)
                    ->whereIn('team_id', [
                        314, 311, 313, 316, 323, 338, 339, 337, 336, 334, 322, 321, 324, 502,
                        318, 319, 320, 317, 315, 312, 332, 328, 3877, 333, 330, 327, 326, 331,
                        325, 329, 2884,
                    ]);
            })
            ->orWhere(function ($query) {
                $query->where('team_name', 'SDXperts')
                    ->where('sport_id', 2)
                    ->where('league_id', 3);
            })
            ->orderBy('team_fullname', 'asc')
            ->get();

        return view('auth.admin.nba2mins.index', compact('teamsData'));
    }
}
