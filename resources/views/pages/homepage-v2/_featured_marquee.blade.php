{{-- SDXperts Marquee — /home layout, Peredion chrome, /fetch-data payload --}}
<section class="hv2-fm" id="hv2-featured-marquee" data-hv2-fm aria-busy="true">
    <div class="global-shape style-4">
        <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="" data-aos="fade-left" data-aos-duration="1500" data-aos-delay="500">
    </div>
    <div class="container">
        {{-- Header: SDXPERTS | logo | MARQUEE --}}
        <div class="hv2-fm-badge" data-aos="fade-up" data-aos-delay="80" data-aos-duration="500">
            <div class="hv2-fm-badge-inner">
                <div class="hv2-fm-badge-side">SDXPERTS</div>
                <div class="hv2-fm-badge-logo">
                    <img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image">
                </div>
                <div class="hv2-fm-badge-side">MARQUEE</div>
            </div>
        </div>

        <div class="hv2-fm-loading" data-hv2-fm-loading>
            <div class="hv2-fm-skel hv2-fm-skel--hero"></div>
            <div class="hv2-fm-skel-grid">
                <div class="hv2-fm-skel"></div>
                <div class="hv2-fm-skel"></div>
                <div class="hv2-fm-skel"></div>
                <div class="hv2-fm-skel"></div>
            </div>
        </div>

        <div class="hv2-fm-empty" data-hv2-fm-empty hidden>
            <p>Featured matchups are unavailable right now. Check back soon.</p>
            <a class="prd-btn-4" href="{{ url('odds') }}">See all sports <i class="fa-duotone fa-arrow-right"></i></a>
        </div>

        <div class="hv2-fm-layout" data-hv2-fm-layout hidden>
            {{-- LEFT: main featured pick --}}
            <article class="hv2-fm-main" data-hv2-fm-main>
                <div class="hv2-fm-title-box">
                    <img class="hv2-fm-league" src="{{ asset('img/logos/nba.png') }}" alt="" data-hv2-fm-main-sport>
                    <div class="hv2-fm-pick" data-hv2-fm-main-title>Loading…</div>
                </div>

                <div class="hv2-fm-when-row">
                    <span class="hv2-fm-date" data-hv2-fm-main-date></span>
                    <span class="hv2-fm-time" data-hv2-fm-main-time></span>
                </div>

                <div class="hv2-fm-logos-row">
                    <div class="hv2-fm-logo-block">
                        <img src="{{ asset('img/nbalogo/noimage.png') }}" alt="" data-hv2-fm-main-away-logo>
                        <span data-hv2-fm-main-away-loc></span>
                        <span data-hv2-fm-main-away-nick></span>
                    </div>
                    <div class="hv2-fm-logo-block hv2-fm-logo-block--center">
                        <img class="hv2-fm-avatar" src="{{ asset('img/nbalogo/noimage.png') }}" alt="" data-hv2-fm-main-avatar>
                        <a class="hv2-fm-expert-name" href="#" data-hv2-fm-main-expert></a>
                        <span class="hv2-fm-passing">Passing Today</span>
                    </div>
                    <div class="hv2-fm-logo-block">
                        <img src="{{ asset('img/nbalogo/noimage.png') }}" alt="" data-hv2-fm-main-home-logo>
                        <span data-hv2-fm-main-home-loc></span>
                        <span data-hv2-fm-main-home-nick></span>
                    </div>
                </div>

                <a class="prd-btn-1 hv2-fm-cta" href="#" data-hv2-fm-main-cta>Buy ticket <i class="fa-duotone fa-arrow-right"></i></a>

                <div class="hv2-fm-bar">
                    <div class="hv2-fm-bar-item">
                        <span class="hv2-fm-bar-label">PAW</span>
                        <span class="hv2-fm-bar-value" data-hv2-fm-main-paw>—</span>
                    </div>
                    <div class="hv2-fm-bar-item">
                        <span class="hv2-fm-bar-label">Pre-Paid</span>
                        <span class="hv2-fm-bar-value" data-hv2-fm-main-prepaid>—</span>
                    </div>
                    <div class="hv2-fm-bar-item" data-hv2-fm-main-yday-wrap>
                        <span class="hv2-fm-bar-label">Y Day</span>
                        <span class="hv2-fm-bar-value" data-hv2-fm-main-yday>—</span>
                    </div>
                    <div class="hv2-fm-bar-item hv2-fm-bar-item--result" data-hv2-fm-main-result-wrap hidden>
                        <img src="" alt="" data-hv2-fm-main-result>
                    </div>
                    <div class="hv2-fm-bar-item">
                        <span class="hv2-fm-bar-label">Streak</span>
                        <span class="hv2-fm-bar-value" data-hv2-fm-main-streak>—</span>
                    </div>
                </div>
            </article>

            {{-- RIGHT: scoreboard + side cards --}}
            <div class="hv2-fm-right">
                <div class="hv2-fm-scoreboard">
                    <div class="hv2-fm-score-day">
                        <span class="hv2-fm-score-label">{{ $dateString ?? "Y'Day" }}</span>
                        <span class="hv2-fm-score-date">{{ $formattedRecordDate ?? '' }}</span>
                    </div>
                    <div class="hv2-fm-score-box">
                        <span class="hv2-fm-score-label">Wins</span>
                        <span class="hv2-fm-score-num">{{ (int) ($winCount ?? 0) }}</span>
                    </div>
                    <div class="hv2-fm-score-box">
                        <span class="hv2-fm-score-label">Loss</span>
                        <span class="hv2-fm-score-num">{{ (int) ($lossCount ?? 0) }}</span>
                    </div>
                    <a class="hv2-fm-score-alltime" href="{{ url('alltime') }}">ALL<br>TIME</a>
                </div>

                <div class="hv2-fm-sides">
                    @for ($n = 1; $n <= 4; $n++)
                        <article class="hv2-fm-side" data-hv2-fm-side="{{ $n }}" hidden>
                            <div class="hv2-fm-side-team">
                                <span class="hv2-fm-side-loc" data-hv2-fm-side-away-loc></span>
                                <img src="{{ asset('img/nbalogo/noimage.png') }}" alt="" data-hv2-fm-side-away-logo>
                                <span class="hv2-fm-side-nick" data-hv2-fm-side-away-nick></span>
                            </div>
                            <div class="hv2-fm-side-mid">
                                <div class="hv2-fm-side-head">
                                    <img class="hv2-fm-avatar hv2-fm-avatar--sm" src="{{ asset('img/nbalogo/noimage.png') }}" alt="" data-hv2-fm-side-avatar>
                                    <div class="hv2-fm-side-head-text">
                                        <a class="hv2-fm-side-name" href="#" data-hv2-fm-side-name></a>
                                        <p class="hv2-fm-side-pick" data-hv2-fm-side-pick></p>
                                    </div>
                                </div>
                                <div class="hv2-fm-side-stats">
                                    <div class="hv2-fm-side-stat">
                                        <span class="hv2-fm-side-stat-label">Passing</span>
                                        <span class="hv2-fm-side-stat-value">Today</span>
                                    </div>
                                    <div class="hv2-fm-side-stat" data-hv2-fm-side-paw-wrap>
                                        <span class="hv2-fm-side-stat-label">PAW</span>
                                        <span class="hv2-fm-side-stat-value" data-hv2-fm-side-paw>—</span>
                                    </div>
                                    <div class="hv2-fm-side-stat" data-hv2-fm-side-result-wrap hidden>
                                        <img class="hv2-fm-side-result" src="" alt="" data-hv2-fm-side-result>
                                    </div>
                                    <div class="hv2-fm-side-stat">
                                        <span class="hv2-fm-side-stat-label">STREAK</span>
                                        <span class="hv2-fm-side-stat-value" data-hv2-fm-side-streak>—</span>
                                    </div>
                                </div>
                            </div>
                            <div class="hv2-fm-side-team">
                                <span class="hv2-fm-side-loc" data-hv2-fm-side-home-loc></span>
                                <img src="{{ asset('img/nbalogo/noimage.png') }}" alt="" data-hv2-fm-side-home-logo>
                                <span class="hv2-fm-side-nick" data-hv2-fm-side-home-nick></span>
                            </div>
                        </article>
                    @endfor
                </div>
            </div>
        </div>

        <div class="hv2-fm-footer">
            <a class="prd-btn-4" href="{{ url('odds') }}">see all sports <i class="fa-duotone fa-arrow-right"></i></a>
        </div>
    </div>
</section>
