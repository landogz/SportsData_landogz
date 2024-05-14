<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\nbamins;
use App\Models\mlbmins;
use Illuminate\Support\Facades\DB; // Import the DB facade

class AuthLoginRegisterController extends Controller
{
    /**
     * Instantiate a new LoginRegisterController instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except([
            'logout', 'dashboard', 'sousettings','mlbsettings','nflsettings','nflsousettings','cfbsettings','cfbsousettings'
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

    /**
     * Store a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store_user(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:250',
            'email' => 'required|email|max:250|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);
        $request->session()->regenerate();
        return redirect()->route('dashboard')
        ->withSuccess('You have successfully registered & logged in!');
    }

    /**
     * Display a login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Authenticate the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($credentials))
        {
            $request->session()->regenerate();
            return redirect()->route('dashboard')
                ->withSuccess('You have successfully logged in!');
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
        if(Auth::check())
        {
              $teamsData = DB::table('teams')
            ->where('sport_id', 2)
            ->where('league_id', 3)
             ->orderBy('team_fullname', 'asc')
            ->get();

        // Process $teamsData as needed

        return view('auth.dashboard', compact('teamsData'));
        }
        
        return redirect()->route('login')
            ->withErrors([
            'email' => 'Please login to access the dashboard.',
        ])->onlyInput('email');
    } 

        public function mlbsettings()
    {
        if(Auth::check())
        {
              $teamsData = DB::table('teams')
            ->where('sport_id', 3)
            ->where('league_id', 5)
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
            ->where('sport_id', 1)
            ->where('league_id', 2)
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

        public function nflsousettings()
    {
        if(Auth::check())
        {
              $teamsData = DB::table('teams')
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
            ->where('sport_id', 1)
            ->where('league_id', 2)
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


        public function sousettings()
    {
        if(Auth::check())
        {
              $teamsData = DB::table('teams')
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
}
