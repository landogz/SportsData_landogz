<?php

namespace App\Http\Controllers;

use App\Models\WnbaRawGame;
use Illuminate\Contracts\View\View;

class Wnba4CoreController extends Controller
{
    public function index(): View
    {
        $rawGames = WnbaRawGame::query()
            ->orderByDesc('game_date')
            ->get()
            ->map(fn (WnbaRawGame $g) => $g->toFrontendArray())
            ->values()
            ->all();

        return view('pages.wnba4core', [
            'rawGames' => $rawGames,
        ]);
    }
}
