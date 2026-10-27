<?php

namespace App\Http\Controllers\EmailListUnsubscribe;

use App\Http\Controllers\Controller;
use App\Services\EmailListUnsubscribe\EmailListUnsubscribeService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class EmailListUnsubscribePageController extends Controller
{
    public function __construct(
        private EmailListUnsubscribeService $service
    ) {}

    public function show(Request $request): View
    {
        return view('pages.email-list-unsubscribe.index', $this->pageData($request, false));
    }

    public function oneClick(Request $request): RedirectResponse|View
    {
        try {
            $this->service->unsubscribe(
                (string) $request->input('email', $request->query('email')),
                $request->input('expires', $request->query('expires')),
                (string) $request->input('token', $request->query('token'))
            );
        } catch (InvalidArgumentException $e) {
            return view('pages.email-list-unsubscribe.index', [
                'email' => '',
                'expires' => '',
                'token' => '',
                'invalid' => true,
                'done' => false,
                'already' => false,
                'message' => $e->getMessage(),
            ]);
        }

        return redirect()->route('email-list.unsubscribe', [
            'email' => $request->input('email', $request->query('email')),
            'expires' => $request->input('expires', $request->query('expires')),
            'token' => $request->input('token', $request->query('token')),
            'done' => 1,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function pageData(Request $request, bool $done): array
    {
        $email = (string) $request->query('email', '');
        $expires = $request->query('expires');
        $token = (string) $request->query('token', '');
        $done = $done || $request->boolean('done');

        try {
            $email = $this->service->assertToken($email, $expires, $token);
        } catch (InvalidArgumentException $e) {
            return [
                'email' => '',
                'expires' => '',
                'token' => '',
                'invalid' => true,
                'done' => false,
                'already' => false,
                'message' => $e->getMessage(),
            ];
        }

        $already = ! $this->service->isOnList($email);

        return [
            'email' => $email,
            'expires' => (string) $expires,
            'token' => $token,
            'invalid' => false,
            'done' => $done || $already,
            'already' => $already,
            'message' => $already
                ? 'You are already unsubscribed.'
                : ($done ? 'You have been removed from the Recipients list.' : ''),
        ];
    }
}
