<?php

namespace App\Services\RomperMarquee;

use App\Mail\BulkEmail;
use App\Repositories\RomperMarquee\RomperMarqueeEmailSendRepository;
use App\Services\EmailListUnsubscribe\EmailListUnsubscribeService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class RomperMarqueeEmailSendService
{
    public function __construct(
        private RomperMarqueeEmailSendRepository $repository,
        private RomperMarqueePageService $pageService,
        private RomperMarqueeRiskReturnService $riskReturn,
        private RomperMarqueeEmailNameService $names,
        private EmailListUnsubscribeService $unsubscribe
    ) {}

    public function contacts(): Collection
    {
        return $this->repository->contacts();
    }

    /**
     * @return array<int, array{id: int, email: string, name: string, label: string}>
     */
    public function contactPayload(): array
    {
        return $this->contacts()->map(function ($row) {
            $email = trim((string) $row->email);
            $name = trim((string) ($row->name ?? ''));

            return [
                'id' => (int) $row->id,
                'email' => $email,
                'name' => $name,
                'label' => $name !== '' ? $name.' - '.$email : $email,
            ];
        })->values()->all();
    }

    /**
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
            'risk' => $risk,
            'riskMonths' => $months,
            'contacts' => $this->contacts(),
        ];
    }

    public function html(): string
    {
        $html = view('emails.romper-marquee-mail', $this->viewData())->render();

        return preg_replace(
            '#https?://(?:localhost|127\.0\.0\.1)(?::\d+)?#i',
            'https://sportsdata.com',
            $html
        ) ?? $html;
    }

    /**
     * @param  array<int, int|string>  $toIds
     */
    public function send(array $toIds, string $subject, ?string $html = null): int
    {
        $recipients = $this->repository->recipientsByIds($toIds);
        if ($recipients->isEmpty()) {
            throw new InvalidArgumentException('Select at least one recipient.');
        }

        $html = $html ?: $this->html();
        $sent = 0;

        foreach ($recipients as $row) {
            $email = trim((string) $row->email);
            if ($email === '') {
                continue;
            }

            $url = $this->unsubscribe->inboxUrl($email);
            $body = $this->unsubscribe->inject(
                $this->names->inject($html, $this->names->firstName($row->name ?? '', $email)),
                $url
            );

            Mail::send(new BulkEmail(
                [$email],
                [],
                $subject,
                $body,
                [],
                'emails.raw-html',
                [],
                [],
                $this->unsubscribe->mailHeaders($url)
            ));
            $sent++;
        }

        if ($sent === 0) {
            throw new InvalidArgumentException('Select at least one recipient.');
        }

        return $sent;
    }
}
