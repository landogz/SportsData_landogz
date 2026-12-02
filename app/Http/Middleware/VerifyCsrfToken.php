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
        // Authorize.Net posts here server-to-server with no session and no
        // CSRF token. It is not unauthenticated: every request is verified
        // against the Signature Key before anything is read from it.
        'api/v1/picks/webhooks/authorizenet',
    ];
}
