<?php

namespace App\Http\Controllers;

use App\Services\RomperMarquee\RomperMarqueePageService;
use Illuminate\Contracts\View\View;

class RomperMarqueeController extends Controller
{
    public function index(RomperMarqueePageService $pageService): View
    {
        return view('pages.romper-marquee.index', [
            'page' => $pageService->build(),
        ]);
    }
}
