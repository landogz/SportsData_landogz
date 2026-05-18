<?php

namespace App\Http\Controllers;

use App\Services\Wnba4Core\Wnba4CoreBoardService;
use Illuminate\Contracts\View\View;

class Wnba4CoreController extends Controller
{
    public function __construct(
        protected Wnba4CoreBoardService $boardService
    ) {
    }

    public function index(): View
    {
        $board = $this->boardService->build();

        return view('pages.wnba4core', $board);
    }
}
