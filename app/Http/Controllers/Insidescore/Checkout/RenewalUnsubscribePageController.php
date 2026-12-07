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
        $email = (string) $request->query('email', '');
        $expires = (string) $request->query('expires', '');
        $token = (string) $request->query('token', '');

        try {
            $this->optOuts->assertToken($email, $expires, $token);
        } catch (InvalidArgumentException $e) {
            return view('pages.insidescore-checkout.renewal-unsubscribe', [
                'ok' => false,
                'already' => false,
                'email' => '',
                'error' => $e->getMessage(),
                'email_param' => $email,
                'expires' => $expires,
                'token' => $token,
            ]);
        }

        return view('pages.insidescore-checkout.renewal-unsubscribe', [
            'ok' => false,
            'already' => false,
            'email' => '',
            'error' => null,
            'email_param' => $email,
            'expires' => $expires,
            'token' => $token,
        ]);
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
                'email_param' => $result['email'],
                'expires' => '',
                'token' => '',
            ]);
        } catch (InvalidArgumentException $e) {
            return view('pages.insidescore-checkout.renewal-unsubscribe', [
                'ok' => false,
                'already' => false,
                'email' => '',
                'error' => $e->getMessage(),
                'email_param' => (string) $request->input('email', ''),
                'expires' => (string) $request->input('expires', ''),
                'token' => (string) $request->input('token', ''),
            ]);
        }
    }
}
