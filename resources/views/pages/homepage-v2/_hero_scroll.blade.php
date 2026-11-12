{{-- Left clipboard: compact closed teaser → unfurls product tour --}}
<aside class="hv2-hero-scroll" data-hv2-hero-scroll aria-label="Open the scroll">
    <div class="hv2-hero-scroll__shell">
        <span class="hv2-hero-scroll__cylinder" aria-hidden="true"></span>

        <button
            type="button"
            class="hv2-hero-scroll__trigger"
            data-hv2-scroll-toggle
            aria-expanded="false"
            aria-controls="hv2-hero-scroll-panel"
            id="hv2-hero-scroll-trigger"
        >
            <span class="hv2-hero-scroll__teaser">
                <span class="hv2-hero-scroll__teaser-kicker">Open the scroll</span>
                <span class="hv2-hero-scroll__teaser-line" data-hv2-scroll-teaser>What's here?</span>
            </span>
            <span class="hv2-hero-scroll__action">
                <span class="hv2-hero-scroll__action-label">See inside</span>
                <span class="hv2-hero-scroll__chev" aria-hidden="true"></span>
            </span>
        </button>

        <div
            id="hv2-hero-scroll-panel"
            class="hv2-hero-scroll__panel"
            data-hv2-scroll-panel
            role="region"
            aria-labelledby="hv2-hero-scroll-trigger"
            hidden
        >
            <div class="hv2-hero-scroll__inner">
                <ul class="hv2-hero-scroll__links">
                    <li><a href="{{ url('odds') }}">Odds</a></li>
                    <li><a href="{{ url('2mins-matrix') }}">2 Mins Matrix</a></li>
                    <li><a href="{{ url('nba4core') }}">4 Core</a></li>
                    <li><a href="{{ url('romper-marquee') }}">Marquee</a></li>
                    <li><a href="{{ url('blog') }}">Blog</a></li>
                </ul>
                <button type="button" class="hv2-hero-scroll__close" data-hv2-scroll-close>
                    Close
                </button>
            </div>
        </div>

        <span class="hv2-hero-scroll__foot" aria-hidden="true"></span>
    </div>
</aside>
