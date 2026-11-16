{{-- Play board soup alone. Three sharp items always showing under the board. --}}
<aside class="hv2-hero-scroll" aria-label="What's inside">
    <div class="hv2-hero-scroll__shell">
        <img
            class="hv2-hero-scroll__board"
            src="{{ asset('img/homepage-v2/hero-clipboard.png') }}?v=2"
            alt="Coach play board — Xs and Os"
            width="341"
            height="512"
            loading="eager"
            decoding="async"
        >
        <div class="hv2-hero-scroll__body">
            <p class="hv2-hero-scroll__teaser-line">Whats<br>Inside ?</p>
            <nav class="hv2-hero-scroll__nav" aria-label="What's inside">
                <ul class="hv2-hero-scroll__links">
                    {{-- Classic 2 Minutes until Ian ships the 2 Mins platform --}}
                    <li><a href="{{ url('nfl2mins') }}">2 Mins</a></li>
                    <li><a href="{{ url('nba4core') }}">4 Core</a></li>
                    <li><a href="{{ url('romper-marquee') }}">Marquee</a></li>
                </ul>
            </nav>
        </div>
    </div>
</aside>
