<?php

namespace App\Services\RomperMarquee;

use App\Mail\RomperMarqueeEmail;
use App\Models\EmailList;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use TijsVerkoyen\CssToInlineStyles\CssToInlineStyles;

class RomperMarqueeEmailService
{
    public function __construct(
        private RomperMarqueePageService $pageService,
        private RomperMarqueeExpertsService $expertsService,
        private RomperMarqueeRiskReturnService $riskReturn
    ) {}

    /**
     * Same payload the /romper-marquee page uses, plus all-time Risk & Return.
     *
     * @return array<string, mixed>
     */
    public function viewData(): array
    {
        $risk = $this->riskReturn->build([]);
        $months = array_values($risk['months'] ?? []);
        if (count($months) > 12) {
            $months = array_slice($months, -12);
        }

        return [
            'page' => $this->pageService->build(null),
            'ticketCards' => $this->expertsService->yesterdayTicketCards(),
            'risk' => $risk,
            'riskMonths' => $months,
        ];
    }

    public function contacts(): Collection
    {
        return EmailList::query()->select(['id', 'email', 'name'])->orderBy('id')->get();
    }

    public function renderHtml(): string
    {
        $html = view('emails.romper-marquee.letter', $this->viewData())->render();
        $html = preg_replace(
            '#https?://(?:localhost|127\.0\.0\.1)(?::\d+)?#i',
            'https://sportsdata.com',
            $html
        ) ?? $html;

        return (new CssToInlineStyles())->convert($html);
    }

    /**
     * @param  array<int, int|string>  $toIds
     */
    public function send(array $toIds, string $subject): int
    {
        $emails = EmailList::query()
            ->whereIn('id', $toIds)
            ->pluck('email')
            ->map(fn ($email) => trim((string) $email))
            ->filter(fn ($email) => $email !== '')
            ->values()
            ->all();

        if ($emails === []) {
            return 0;
        }

        Mail::send(new RomperMarqueeEmail($emails, $subject, $this->renderHtml()));

        return count($emails);
    }
}
