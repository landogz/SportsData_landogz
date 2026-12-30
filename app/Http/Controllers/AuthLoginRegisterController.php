<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\nbamins;
use App\Models\mlbmins;
use App\Models\EmailList;
use App\Services\RegisterEmailVerification\RegisterEmailVerificationService;
use Illuminate\Support\Facades\DB; // Import the DB facade
use InvalidArgumentException;

class AuthLoginRegisterController extends Controller
{
    /**
     * Instantiate a new LoginRegisterController instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except([
            'nba4','dashboard_v2','logintest','login','register', 'logout', 'dashboard', 'sousettings','mlbsettings','nflsettings','nflsousettings','cfbsettings','cfbsousettings','cbbsettings','cbbsousettings','alltime_nba','alltime_mlb','spotlight_alltime','twominutes_overall','fourcore_football','fourcore_nba','fourcore_wnba','fourcore_cbb','sdxperts','marquee','showChangePasswordForm','updatePassword'
        ]);
    }


    /**
     * Display a registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function register()
    {
        return view('auth.register');
    }

    public function redirectTo()
    {
        return request('redirect') ?? route('home');
    }

    /**
     * Store a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store_user(Request $request, RegisterEmailVerificationService $verification)
    {
        $messages = [
            'email.unique' => 'The email address is already registered. Please use a different email.',
            'email_verification_token.required' => 'Verify your email before creating the account.',
        ];

        $request->validate([
            'name' => 'required|string|max:250',
            'email' => 'required|email|max:250|unique:users',
            'password' => 'required|min:8|confirmed',
            'email_verification_token' => 'required|string',
        ], $messages);

        try {
            $data = $verification->register([
                'name' => (string) $request->input('name'),
                'email' => (string) $request->input('email'),
                'password' => (string) $request->input('password'),
                'token' => (string) $request->input('email_verification_token'),
                'ip_address' => $request->ip(),
                'redirect' => $request->input('redirect'),
            ]);
        } catch (InvalidArgumentException $e) {
            return redirect()
                ->back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['email' => $e->getMessage()]);
        }

        return redirect($data['redirect'])->withSuccess($data['message']);
    }


    /**
     * Display a login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        // If user is already logged in, redirect to dashboard
        if (Auth::check()) {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            // Store latest login IP address
            if ($user) {
                $user->ip_address = $request->ip();
                $user->save();

                // If this user's email exists in email_list, update its IP too
                $emailEntry = EmailList::where('email', $user->email)->first();
                if ($emailEntry) {
                    $emailEntry->ip_address = $request->ip();
                    $emailEntry->save();
                }
            }
            // Members: homepage, unless returning to an allowlisted post-login path (e.g. checkout).
            if ($user && $user->privilege === 'User') {
                return redirect()->to($this->memberPostLoginRedirect(
                    $request->query('redirect'),
                    route('home')
                ));
            }
            $fallback = route('dashboard');
            $redirectUrl = $request->query('redirect') ?: $fallback;

            return redirect()->to($this->safePostLoginRedirect($redirectUrl, $fallback));
        }

        return view('auth.login');
    }


    // public function nba4()
    // {
    //     if(Auth::check())
    //     {
    //     return view('auth.admin.nba4');
    //     }

    //     return redirect()->route('login')
    //         ->withErrors([
    //         'email' => 'Please login to access the dashboard.',
    //     ])->onlyInput('email');
    // }

    /**
     * Authenticate the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function authenticate(Request $request)
    {
         // Log out any currently authenticated user
    if (Auth::check()) {
        Auth::logout();
    }

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check if remember me is checked
        $remember = $request->has('remember') && ($request->input('remember') == 'true' || $request->input('remember') === true);

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // If remember me is checked, extend session lifetime to 30 days (43200 minutes)
            if ($remember) {
                config(['session.lifetime' => 43200]); // 30 days in minutes
            }

            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            if (!$user) {
                if ($request->ajax()) {
                    return response()->json(['error' => 'Please log in first.'], 401);
                }
                return redirect()->route('login')->with('error', 'Please log in first.');
            }

            // Store latest login IP + timestamp
            $user->ip_address = $request->ip();
            $user->last_login_at = now();
            $user->save();

            // Members: homepage, unless returning to allowlisted checkout; admins keep ?redirect=.
            if ($user->privilege === 'User') {
                $redirectUrl = $this->memberPostLoginRedirect(
                    $request->input('redirect') ?: $request->query('redirect'),
                    route('home')
                );
            } else {
                $fallback = route('dashboard');
                $redirectUrl = $this->safePostLoginRedirect(
                    $request->input('redirect') ?: $fallback,
                    $fallback
                );
            }
            $response = null;
            if ($remember) {
                // Create a cookie that lasts 30 days
                $cookie = cookie(
                    config('session.cookie'),
                    $request->session()->getId(),
                    43200, // 30 days in minutes
                    config('session.path'),
                    config('session.domain'),
                    config('session.secure'),
                    config('session.http_only'),
                    false,
                    config('session.same_site')
                );
            }

            // Handle AJAX requests
            if ($request->ajax() || $request->expectsJson()) {
                $jsonResponse = response()->json([
                    'success' => true,
                    'message' => 'You have successfully logged in!',
                    'redirect' => $redirectUrl
                ]);
                return $remember ? $jsonResponse->withCookie($cookie) : $jsonResponse;
            }

            // Redirect with success message
            $redirectResponse = redirect()->to($redirectUrl)->with('success', 'You have successfully logged in!');
            return $remember ? $redirectResponse->withCookie($cookie) : $redirectResponse;
        }

        // Handle AJAX requests for failed authentication
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'errors' => [
                    'email' => ['Your provided credentials do not match in our records.']
                ]
            ], 422);
        }

        return back()->withErrors([
            'email' => 'Your provided credentials do not match in our records.',
        ])->onlyInput('email');
    }

    /**
     * Display a dashboard to authenticated users.
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        // Kept for BC; Admin Home is AdminHomePageController@index.
        if (!Auth::check()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Please login to access the dashboard.'])
                ->onlyInput('email');
        }

        if (Auth::user()->privilege === 'User') {
            return redirect()->route('member');
        }

        return redirect()->route('dashboard');
    }

        public function mlbsettings()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
    ->where(function ($query) {
        $query->where('sport_id', 3)
              ->where('league_id', 5)
              ->whereIn('team_id', [1280,1281,1283,1282,1279,1297,1295,1298,1296,1293,1277,1275,1274,1278,1276,1288,1291,1292,1290,1289,1294,1285,1284,1286,1287,1299,1302,1301,1303,1300]);
    })
    ->orWhere(function ($query) {
        $query->where('team_name', 'SDXperts')
              ->where('sport_id', 3)
              ->where('league_id', 5);
    })
    ->orderByRaw("CASE WHEN team_name = 'SDXperts' THEN 0 ELSE 1 END")
    ->orderBy('team_fullname', 'asc')
    ->get();

        // Process $teamsData as needed

        return view('pages.mlbadmin', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }


    public function nflsettings()
    {
        if(Auth::check())
        {
                   $teamsData = DB::table('teams')
    ->where(function($query) {
        $query->where('sport_id',1)
              ->where('league_id', 1)
              ->whereIn('team_id', [20,17,18,19,3,4,2,1,22,24,21,23,5,7,6,8,26,25,28,27,11,10,9,12,32,30,31,29,16,14,13,15,16034]);
    })
    ->orWhere('team_name', 'SDXperts')
            ->where('sport_id', 1)
            ->where('league_id', 1)
    ->orderBy('team_fullname', 'asc')
    ->get();

        // Process $teamsData as needed

        return view('pages.nfladmin', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }


    public function cfbsettings()
    {
        if(Auth::check())
        {
              $teamsData = DB::table('teams')
            ->where(function ($query) {
                $query->where('sport_id', 1)
                      ->where('league_id', 2);
            })
            ->orWhere(function ($query) {
                $query->where('team_name', 'SDXperts')
                      ->where('sport_id', 1)
                      ->where('league_id', 2);
            })
            ->orderByRaw("CASE WHEN team_name = 'SDXperts' THEN 0 ELSE 1 END")
            ->orderBy('team_fullname', 'asc')
            ->get();

        // Process $teamsData as needed

        return view('pages.cfbadmin', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function cbbsettings()
    {
        if(Auth::check())
        {
              $teamsData = DB::table('teams')
            ->where(function($query) {
                $query->where('sport_id', 2)
                      ->where('league_id', 4);
            })
            ->orWhere('team_name', 'SDXperts')
            ->where('sport_id', 2)
            ->where('league_id', 4)
            ->orderBy('team_fullname', 'asc')
            ->get();

        // Process $teamsData as needed

        return view('pages.cbbadmin', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function spotlight_alltime()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->orderBy('team_fullname', 'asc')
            ->get();

        return view('pages.spotlight_alltime', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function twominutes_overall()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->orderBy('team_fullname', 'asc')
            ->get();

        return view('pages.2minutes', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function fourcore_football()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->orderBy('team_fullname', 'asc')
            ->get();

        return view('pages.4cores', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function fourcore_nba()
    {
        if(Auth::check())
        {
            $teamsData = DB::table('teams')
                ->where('sport_id', 1)
                ->where('league_id', 2)
                ->orderBy('team_fullname', 'asc')
                ->get();

            return view('pages.4cores_nba', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function fourcore_wnba()
    {
        if(Auth::check())
        {
            return view('pages.4cores_wnba');
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function fourcore_cbb()
    {
        if(Auth::check())
        {
            $teamsData = DB::table('teams')
                ->where('sport_id', 1)
                ->where('league_id', 2)
                ->orderBy('team_fullname', 'asc')
                ->get();

            return view('pages.4cores_cbb', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function sdxperts()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->orderBy('team_fullname', 'asc')
            ->get();

        return view('pages.sdxperts', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }


    public function marquee()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->orderBy('team_fullname', 'asc')
            ->get();

        return view('pages.marquee', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }



    public function alltime_nba()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->orderBy('team_fullname', 'asc')
            ->get();

        return view('pages.alltime', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function alltime_mlb()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
            ->where('sport_id', 1)
            ->where('league_id', 2)
            ->orderBy('team_fullname', 'asc')
            ->get();

        return view('pages.alltime-mlb', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

        public function nflsousettings()
    {
        if(Auth::check())
        {
            $teamsData = DB::table('teams')
    ->where(function($query) {
        $query->where('sport_id',1)
              ->where('league_id', 1)
              ->whereIn('team_id', [20,17,18,19,3,4,2,1,22,24,21,23,5,7,6,8,26,25,28,27,11,10,9,12,32,30,31,29,16,14,13,15,16034]);
    })
    ->orWhere('team_name', 'SDXperts')
            ->where('sport_id', 1)
            ->where('league_id', 1)
    ->orderBy('team_fullname', 'asc')
    ->get();

        // Process $teamsData as needed

        return view('pages.nflsousettings', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

        public function cfbsousettings()
    {
        if(Auth::check())
        {
              $teamsData = DB::table('teams')
            ->where(function ($query) {
                $query->where('sport_id', 1)
                      ->where('league_id', 2);
            })
            ->orWhere(function ($query) {
                $query->where('team_name', 'SDXperts')
                      ->where('sport_id', 1)
                      ->where('league_id', 2);
            })
            ->orderByRaw("CASE WHEN team_name = 'SDXperts' THEN 0 ELSE 1 END")
            ->orderBy('team_fullname', 'asc')
            ->get();

        // Process $teamsData as needed

        return view('pages.cfbsousettings', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    public function cbbsousettings()
    {
        if(Auth::check())
        {
              $teamsData = DB::table('teams')
            ->where(function($query) {
                $query->where('sport_id', 2)
                      ->where('league_id', 4);
            })
            ->orWhere('team_name', 'SDXperts')
            ->where('sport_id', 2)
            ->where('league_id', 4)
            ->orderBy('team_fullname', 'asc')
            ->get();

        // Process $teamsData as needed

        return view('pages.cbbsousettings', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }


        public function sousettings()
    {
        if(Auth::check())
        {

            $teamsData = DB::table('teams')
    ->where(function($query) {
        $query->where('sport_id', 2)
              ->where('league_id', 3)
              ->whereIn('team_id', [314, 311, 313, 316, 323, 338, 339, 337, 336, 334, 322, 321, 324, 502, 318, 319, 320, 317, 315, 312, 332, 328, 3877, 333, 330, 327, 326, 331, 325, 329,2884]);
    })
    ->orWhere('team_name', 'SDXperts')
            ->where('sport_id', 2)
            ->where('league_id', 3)
    ->orderBy('team_fullname', 'asc')
    ->get();

        // Process $teamsData as needed

        return view('auth.sousettings', compact('teamsData'));
        }

        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    }

    /**
     * Log out the user from application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')
            ->withSuccess('You have logged out successfully!');;
    }

    /**
     * Show the change password form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showChangePasswordForm()
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Please login to access this page.']);
        }

        return view('auth.change-password');
    }

    /**
     * Update the user's password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updatePassword(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Please login to access this page.']);
        }

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'status' => false,
                    'message' => 'The current password is incorrect.',
                    'errors' => ['current_password' => ['The current password is incorrect.']],
                ], 422);
            }

            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => true,
                'message' => 'Password changed successfully!',
            ]);
        }

        return redirect()->route('change-password')
            ->withSuccess('Password changed successfully!');
    }

    /**
     * Allow same-app absolute URLs or relative paths only (blocks open redirects).
     */
    private function safePostLoginRedirect(mixed $url, string $fallback): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        $host = parse_url($url, PHP_URL_HOST);
        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        if ($host && $appHost && strcasecmp((string) $host, (string) $appHost) === 0) {
            return $url;
        }

        // Also allow current request host (local XAMPP / sportsdata.com variants)
        $reqHost = request()->getHost();
        if ($host && $reqHost && strcasecmp((string) $host, (string) $reqHost) === 0) {
            return $url;
        }

        return $fallback;
    }

    /**
     * Members stay on homepage unless redirect is an allowlisted same-app path.
     * Cart lives in localStorage — returning to /picks/purchase keeps the slip.
     */
    private function memberPostLoginRedirect(mixed $requested, string $fallback): string
    {
        $candidate = $this->safePostLoginRedirect($requested, '');
        if ($candidate === '') {
            return $fallback;
        }

        $path = parse_url($candidate, PHP_URL_PATH);
        if (! is_string($path) || $path === '') {
            $path = str_starts_with($candidate, '/') ? (string) strtok($candidate, '?') : '';
        }
        $path = rtrim($path, '/') ?: '/';

        if ($this->isMemberAllowedPostLoginPath($path)) {
            return $candidate;
        }

        return $fallback;
    }

    private function isMemberAllowedPostLoginPath(string $path): bool
    {
        $exact = [
            '/picks/purchase',
            '/insidescore/checkout',
            '/insidescorepricing',
            '/subscriptions',
        ];

        return in_array($path, $exact, true);
    }
}
