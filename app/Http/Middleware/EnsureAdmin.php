<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Allow only non-User privilege accounts (admins).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->privilege === 'User') {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Administrator access required.',
                    'errors' => [],
                ], 403);
            }

            abort(403, 'Administrator access required.');
        }

        return $next($request);
    }
}
