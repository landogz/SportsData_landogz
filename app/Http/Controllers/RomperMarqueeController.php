<?php

namespace App\Http\Controllers;

use App\Mail\BulkEmail;
use App\Models\EmailList;
use App\Services\RomperMarquee\RomperMarqueeExpertsService;
use App\Services\RomperMarquee\RomperMarqueeKpiService;
use App\Services\RomperMarquee\RomperMarqueePageService;
use App\Services\RomperMarquee\RomperMarqueeRiskReturnService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;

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

    public function email(
        RomperMarqueePageService $pageService,
        RomperMarqueeExpertsService $expertsService,
        RomperMarqueeRiskReturnService $riskReturn
    ): View {
        return view('emails.romper-marquee-mail', array_merge(
            $this->emailViewData($pageService, $expertsService, $riskReturn),
            ['showSendForm' => true]
        ));
    }

    public function emailPreview(
        RomperMarqueePageService $pageService,
        RomperMarqueeExpertsService $expertsService,
        RomperMarqueeRiskReturnService $riskReturn
    ): Response {
        return response($this->emailHtml($pageService, $expertsService, $riskReturn))
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function emailHtml(
        ?RomperMarqueePageService $pageService = null,
        ?RomperMarqueeExpertsService $expertsService = null,
        ?RomperMarqueeRiskReturnService $riskReturn = null
    ): string {
        $html = view('emails.romper-marquee-mail', $this->emailViewData(
            $pageService ?? app(RomperMarqueePageService::class),
            $expertsService ?? app(RomperMarqueeExpertsService::class),
            $riskReturn ?? app(RomperMarqueeRiskReturnService::class)
        ))->render();

        return preg_replace(
            '#https?://(?:localhost|127\.0\.0\.1)(?::\d+)?#i',
            'https://sportsdata.com',
            $html
        ) ?? $html;
    }

    public function sendEmail(
        Request $request,
        RomperMarqueePageService $pageService,
        RomperMarqueeExpertsService $expertsService,
        RomperMarqueeRiskReturnService $riskReturn
    ): RedirectResponse {
        $validated = $request->validate([
            'to_ids' => 'required|array|min:1',
            'to_ids.*' => 'integer|exists:email_list,id',
            'subject' => 'required|string|max:255',
        ], [
            'to_ids.required' => 'Select at least one recipient.',
            'to_ids.min' => 'Select at least one recipient.',
        ]);

        $emails = EmailList::query()
            ->whereIn('id', $validated['to_ids'])
            ->pluck('email')
            ->map(fn ($email) => trim((string) $email))
            ->filter(fn ($email) => $email !== '')
            ->values()
            ->all();

        if ($emails === []) {
            return back()->withInput()->withErrors(['to_ids' => 'Select at least one recipient.']);
        }

        $html = $this->emailHtml($pageService, $expertsService, $riskReturn);

        Mail::send(new BulkEmail(
            $emails,
            [],
            $validated['subject'],
            $html,
            [],
            'emails.raw-html'
        ));

        return back()->with('sent', 'Sent to '.count($emails).' recipient'.(count($emails) === 1 ? '' : 's').'.');
    }

    /**
     * @return array<string, mixed>
     */
    private function emailViewData(
        RomperMarqueePageService $pageService,
        RomperMarqueeExpertsService $expertsService,
        RomperMarqueeRiskReturnService $riskReturn
    ): array {
        $risk = $riskReturn->build([]);
        $months = array_values($risk['months'] ?? []);
        if (count($months) > 12) {
            $months = array_slice($months, -12);
        }

        return [
            'page' => $pageService->build(null),
            'ticketCards' => $expertsService->yesterdayTicketCards(),
            'risk' => $risk,
            'riskMonths' => $months,
            'contacts' => EmailList::query()->select(['id', 'email', 'name'])->orderBy('id')->get(),
        ];
    }

}
