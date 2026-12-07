<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'email/unsubscribe',
        'api/v1/insidescore/paypal/webhook',
        // Authorize.Net posts here server-to-server with no session and no
        // CSRF token. It is not unauthenticated: every request is verified
        // against the Signature Key before anything is read from it.
        'api/v1/picks/webhooks/authorizenet',
        // The Experts app posts pick.graded here, likewise with no session and
        // no token. Verified against the shared storefront signing secret
        // before the body is parsed; an empty signature is refused.
        'api/v1/picks/webhooks/pick-graded',
    ];
}
