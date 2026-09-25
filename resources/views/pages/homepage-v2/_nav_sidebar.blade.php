{{-- SportsData sidebar — matches /home original nav destinations --}}
@php
    $isAuth = auth()->check();
@endphp
<div class="mainmenu-9 hv2-mainmenu">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link {{ request()->is('homepage_v2') || request()->is('home') ? 'active' : '' }}" href="{{ url('homepage_v2') }}">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('odds') ? 'active' : '' }}" href="{{ url('odds') }}">Odds</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="https://www.playbooksports.com/sdexperts/" target="_blank" rel="noopener">SDXperts</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('cfbplayoffs2026*') ? 'active' : '' }}" href="{{ url('cfbplayoffs2026') }}">CFB Playoffs</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('cbbmadness2025*') ? 'active' : '' }}" href="{{ url('cbbmadness2025') }}">CBB Madness</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('nbafastbreak2025*') ? 'active' : '' }}" href="{{ url('nbafastbreak2025') }}">NBA Fastbreak</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('nfltouchdown2026*') ? 'active' : '' }}" href="{{ url('nfltouchdown2026') }}">NFL Touchdown</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('alltime*') ? 'active' : '' }}" href="{{ url('alltime') }}">All Time</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('blog*') ? 'active' : '' }}" href="{{ url('blog') }}">Blog</a>
        </li>

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="hv2MinsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                2 Minutes
            </a>
            <ul class="dropdown-menu custom-dropdown" aria-labelledby="hv2MinsDropdown">
                <li><a class="dropdown-item" href="{{ url('nfl2mins') }}">NFL</a></li>
                <li><a class="dropdown-item" href="{{ url('nba2mins') }}">NBA</a></li>
                <li><a class="dropdown-item" href="{{ url('mlb2026') }}">MLB</a></li>
                <li><a class="dropdown-item" href="{{ url('cfb2mins') }}">NCAAF</a></li>
                <li><a class="dropdown-item" href="{{ url('cbb2mins') }}">NCAAB</a></li>
            </ul>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="hv2CoreDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                4 Core
            </a>
            <ul class="dropdown-menu custom-dropdown" aria-labelledby="hv2CoreDropdown">
                <li><a class="dropdown-item" href="{{ url('fourcore_football') }}">CBB 4 Core</a></li>
                <li><a class="dropdown-item" href="{{ url('nba4core') }}">NBA 4 Core</a></li>
                <li><a class="dropdown-item" href="{{ url('cfb4core') }}">CFB 4 Core</a></li>
                <li><a class="dropdown-item" href="{{ url('nfl4core') }}">NFL 4 Core</a></li>
                <li><a class="dropdown-item" href="{{ url('wnba4core') }}">WNBA 4 Core</a></li>
            </ul>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('romper-lobby*') ? 'active' : '' }}" href="{{ url('romper-lobby') }}">Romper Lobby</a>
        </li>

        @if($isAuth)
            <li class="nav-item">
                <a class="nav-link" href="{{ url('member') }}">Member</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('hv2-logout-form').submit();">
                    Sign out
                </a>
                <form id="hv2-logout-form" action="{{ url('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        @else
            <li class="nav-item">
                <a class="nav-link {{ request()->is('login') ? 'active' : '' }}" href="{{ url('login') }}">Sign in</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('register') ? 'active' : '' }}" href="{{ url('register') }}">Register</a>
            </li>
        @endif
    </ul>
</div>
