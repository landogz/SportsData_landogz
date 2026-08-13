<?php

namespace App\Http\Controllers;

use App\Services\RomperMarquee\RomperMarqueeExpertsService;
use App\Services\RomperMarquee\RomperMarqueeKpiService;
use App\Services\RomperMarquee\RomperMarqueePageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RomperMarqueeController extends Controller
{
    public function index(
        Request $request,
        RomperMarqueePageService $pageService,
        RomperMarqueeKpiService $kpiService,
        RomperMarqueeExpertsService $expertsService
    ): View {
        $daypart = strtolower(trim((string) $request->query('daypart', '')));
        if (! in_array($daypart, ['morning', 'afternoon', 'evening'], true)) {
            $daypart = null;
        }

        return view('pages.romper-marquee.index', [
            'page' => $pageService->build($daypart),
            'kpi' => $kpiService->build(null, (int) config('romper_marquee.kpi.window_days', 7)),
            'picks' => $expertsService->picks(),
        ]);
    }
}
