<?php

namespace App\Http\Controllers;

use App\Services\RomperLobby\RomperLobbyPageService;
use Illuminate\Contracts\View\View;

class RomperLobbyController extends Controller
{
    public function index(RomperLobbyPageService $pageService): View
    {
        return view('pages.romper-lobby.index', [
            'lobby' => $pageService->build(),
        ]);
    }
}
