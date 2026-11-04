{{-- Hero escape strip: Login | Register | SDXperts | Odds + arrow → hamburger --}}
@php
    $isAuth = auth()->check();
@endphp
<nav class="hv2-hero-escape" aria-label="Quick exits">
    <div class="hv2-hero-escape__links">
        @if($isAuth)
            <a class="hv2-hero-escape__link" href="{{ url('member') }}">Member</a>
            <span class="hv2-hero-escape__sep" aria-hidden="true">|</span>
            <a class="hv2-hero-escape__link" href="{{ url('logout') }}"
               onclick="event.preventDefault(); document.getElementById('hv2-escape-logout-form').submit();">
                Sign out
            </a>
            <form id="hv2-escape-logout-form" action="{{ url('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        @else
            <a class="hv2-hero-escape__link" href="{{ url('login') }}">Login</a>
            <span class="hv2-hero-escape__sep" aria-hidden="true">|</span>
            <a class="hv2-hero-escape__link" href="{{ url('register') }}">Register</a>
        @endif
        <span class="hv2-hero-escape__sep" aria-hidden="true">|</span>
        <a class="hv2-hero-escape__link" href="https://www.playbooksports.com/sdexperts/" target="_blank" rel="noopener">SDXperts</a>
        <span class="hv2-hero-escape__sep" aria-hidden="true">|</span>
        <a class="hv2-hero-escape__link" href="{{ url('odds') }}">Odds</a>
    </div>
    <div class="hv2-hero-escape__menu">
        <span class="hv2-hero-escape__arrow" aria-hidden="true">
            <span class="hv2-hero-escape__arrow-label">menu</span>
            <span class="hv2-hero-escape__arrow-glyph">→</span>
        </span>
        <button
            class="hv2-hero-escape__burger nav-btn menu-btn"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasExample"
            aria-controls="offcanvasExample"
            aria-label="Open menu"
        >
            <img src="{{ asset('peredion/assets/img/icon/nav-btn.png') }}" alt="" width="28" height="28">
        </button>
    </div>
</nav>
