<?php

namespace App\Http\Controllers;

use App\Services\RomperMarquee\RomperMarqueeEmailSendService;
use App\Services\RomperMarquee\RomperMarqueeExpertsService;
use App\Services\RomperMarquee\RomperMarqueeKpiService;
use App\Services\RomperMarquee\RomperMarqueePageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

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

    public function email(): View {
        return view('emails.romper-marquee-mail', array_merge(
            app(RomperMarqueeEmailSendService::class)->viewData(),
            ['showSendForm' => true]
        ));
    }

    public function emailPreview(): Response {
        return response(app(RomperMarqueeEmailSendService::class)->html())
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function emailHtml(): string
    {
        return app(RomperMarqueeEmailSendService::class)->html();
    }

    public function sendEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'to_ids' => 'required|array|min:1',
            'to_ids.*' => 'integer|exists:email_list,id',
            'subject' => 'required|string|max:255',
        ], [
            'to_ids.required' => 'Select at least one recipient.',
            'to_ids.min' => 'Select at least one recipient.',
        ]);

        $count = app(RomperMarqueeEmailSendService::class)->send(
            $validated['to_ids'],
            $validated['subject']
        );

        return back()->with('sent', 'Sent to '.$count.' recipient'.($count === 1 ? '' : 's').'.');
    }

}
