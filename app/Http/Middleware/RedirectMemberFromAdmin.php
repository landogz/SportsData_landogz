<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Members (privilege === User) may use Member Center routes and public pages.
 * Visiting admin / staff URLs redirects them to /member.
 */
class RedirectMemberFromAdmin
{
    /**
     * Path prefixes (no leading slash) that are staff/admin only.
     *
     * @var array<int, string>
     */
    protected array $adminPrefixes = [
        'dashboard',
        'nba2mins-admin',
        'sousettings',
        'mlbsettings',
        'nflsettings',
        'cfbsettings',
        'cbbsettings',
        'nflsousettings',
        'cfbsousettings',
        'cbbsousettings',
        'spotlight_alltime',
        'twominutes_overall',
        'twomins-admin',
        'api/v1/twomins-admin',
        'fourcore_football',
        'fourcore_nba',
        'fourcore_wnba',
        'fourcore_wnba_table',
        'fourcore_cbb',
        'sdxperts',
        'alltime_nba',
        'alltime_mlb',
        'nba4',
        'cbb4',
        'nfl4',
        'nfl4test',
        'cfb4',
        'wnba4',
        'users',
        'home-settings',
        'email-list',
        'api/v1/email-list',
        'email-sender',
        'email-custom',
        'romper-marquee-email',
        'email-romper-marquee',
        'bobos',
        'twominutes-4d',
        'cbb-schedule-builder',
        'romper-lobby-marquee-photos',
        'api/v1/romper-marquee',
        'api/v1/romper-lobby',
        'header-wings',
        'cfb-header-wings',
        'cbfgames',
        'cbfcurrentgames',
        'cbfStore',
        'cfb-ats-results',
        'nflgames',
        'nflcurrentgames',
        'injuries',
        'teams',
        'insidescore',
        // Admin APIs under insidescore (checkout stays member-safe via $memberAllowedUnderAdmin).
        'api/v1/insidescore',
        'mailbox',
        'blogs/list',
        'blogs/create',
        'blogs/edit',
        'blogs/store',
        'blogs/update',
        'blogs/delete',
        'blogs/media',
        'mlb2026',
        'mlb2mins-test',
        'api/v1/users',
        'api/v1/twominutes-4d',
        'api/v1/cbb-schedule-builder',
        'api/v1/bobos',
        'api/v1/wnba4core',
        'api/v1/four-core',
        'api/v1/mlb2026-admin',
        'api/v1/mlb2026',
        'fetchSettings',
        'editSettings',
        'updateSettings',
        'fetchall',
        'fetchAll',
    ];

    /**
     * Exact paths members may always hit (in addition to public site pages).
     *
     * @var array<int, string>
     */
    protected array $memberExact = [
        'member',
        'memberprofile',
        'subscriptions',
        'orders',
        'memberships',
        'promo',
        'token',
        'profile/update',
        'logout',
        'change-password',
        'login',
        'register',
        'store_user',
        'authenticate',
        'api/v1/register',
        'api/v1/member-center',
        'api/v1/email-list/unsubscribe',
        'email/unsubscribe',
    ];

    /**
     * Member-safe paths under otherwise-admin prefixes (e.g. insidescore/*).
     * Exact match or prefix + '/' — not a bare prefix start (avoids checkout-orders).
     *
     * @var array<int, string>
     */
    protected array $memberAllowedUnderAdmin = [
        'insidescore/checkout',
        'insidescore/renewal-unsubscribe',
        'api/v1/insidescore/checkout',
        // Public Marquee panel; the rest of api/v1/romper-marquee is admin.
        'api/v1/romper-marquee/risk-return',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if (!$user || $user->privilege !== 'User') {
            return $next($request);
        }

        $path = trim($request->path(), '/');
        if ($path === '') {
            return $next($request);
        }

        foreach ($this->memberExact as $exact) {
            if (strcasecmp($path, $exact) === 0 || str_starts_with($path, $exact . '/')) {
                return $next($request);
            }
        }

        foreach ($this->memberAllowedUnderAdmin as $allowed) {
            if (strcasecmp($path, $allowed) === 0 || str_starts_with($path, $allowed . '/')) {
                return $next($request);
            }
        }

        foreach ($this->adminPrefixes as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Member Center access only. Administrator pages are unavailable.',
                        'errors' => [],
                    ], 403);
                }

                return redirect()->route('member');
            }
        }

        return $next($request);
    }
}
