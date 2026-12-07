<?php

namespace App\Http\Controllers\Insidescore\Checkout;

use App\Http\Controllers\Controller;
use App\Services\Insidescore\Checkout\RenewalNoticeOptOutService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class RenewalUnsubscribePageController extends Controller
{
    public function __construct(
        protected RenewalNoticeOptOutService $optOuts
    ) {
    }

    public function show(Request $request): View
    {
        return view('pages.insidescore-checkout.renewal-unsubscribe', $this->pageData($request, false));
    }

    public function store(Request $request)
    {
        try {
            $result = $this->optOuts->optOut(
                (string) $request->input('email', $request->query('email')),
                $request->input('expires', $request->query('expires')),
                (string) $request->input('token', $request->query('token'))
            );

            return view('pages.insidescore-checkout.renewal-unsubscribe', [
                'ok' => true,
                'already' => $result['already'],
                'email' => $result['email'],
                'error' => null,
            ]);
        } catch (InvalidArgumentException $e) {
            return view('pages.insidescore-checkout.renewal-unsubscribe', [
                'ok' => false,
                'already' => false,
                'email' => '',
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * @return array{ok: bool, already: bool, email: string, error: ?string, email_param: string, expires: string, token: string}
     */
    private function pageData(Request $request, bool $ok): array
    {
        return [
            'ok' => $ok,
            'already' => false,
            'email' => (string) $request->query('email', ''),
            'error' => null,
            'email_param' => (string) $request->query('email', ''),
            'expires' => (string) $request->query('expires', ''),
            'token' => (string) $request->query('token', ''),
        ];
    }
}
