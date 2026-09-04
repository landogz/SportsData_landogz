<?php

namespace App\Http\Middleware;

use App\Services\MemberAccess\MemberAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProductAccess
{
    public function __construct(
        protected MemberAccessService $access
    ) {
    }

    /**
     * Hard gate for product routes when MEMBER_ACCESS_ENFORCE=true.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $product): Response
    {
        if (! $this->access->enforce()) {
            return $next($request);
        }

        $redirect = $this->access->redirectIfDenied($request, $product);
        if ($redirect !== null) {
            return $redirect;
        }

        return $next($request);
    }
}
