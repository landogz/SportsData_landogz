<?php

namespace App\Http\Controllers;

use App\Services\RomperMarquee\RomperMarqueePageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RomperMarqueeController extends Controller
{
    public function index(Request $request, RomperMarqueePageService $pageService): View
    {
        $daypart = strtolower(trim((string) $request->query('daypart', '')));
        if (! in_array($daypart, ['morning', 'afternoon', 'evening'], true)) {
            $daypart = null;
        }

        return view('pages.romper-marquee.index', [
            'page' => $pageService->build($daypart),
        ]);
    }
}
