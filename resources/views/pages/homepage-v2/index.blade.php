<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>SportsData Odds — Homepage V2</title>
    <link rel="shortcut icon" href="{{ asset('img/SportsData.png') }}" type="image/x-icon">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/animate.css') }}">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/animate.min.css') }}">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/odometer.min.css') }}">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/OverlayScrollbars.min.css') }}">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/modal-video.min.css') }}">
        <link href="{{ asset('peredion/assets/css/aos.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('peredion/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/homepage-v2.css') }}?v=197">
    </head>
<body class="homepage-v2">
        <!-- preloader begin -->
        <div class="preloader">
            <div class="icon">
                <img src="{{ asset('peredion/assets/img/preloader/preload-1.gif') }}" alt="">
                <img src="{{ asset('peredion/assets/img/preloader/preload-2.gif') }}" alt="">
                <img src="{{ asset('peredion/assets/img/preloader/preload-5.gif') }}" alt="">
                <img src="{{ asset('peredion/assets/img/preloader/preload-4.gif') }}" alt="">
                <img src="{{ asset('peredion/assets/img/preloader/preload-3.gif') }}" alt="">
            </div>
            <span class="text">
                SportsData is loading
            </span>
        </div>
        <!-- preloader end -->


        
        <!-- comming soon Modal -->
        <div class="modal fade" id="comming_soon" tabindex="-1" aria-labelledby="comming_soon" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Attention!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                    <div class="modal-body text-center bg-dark text-white">
                        <h4>Dark Version is comming soon</h4>
                    </div>
                </div>
            </div>
        </div>


        <!-- side-menu offcanvas begin -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
            <div class="offcanvas-header">
            <a class='offcanvas-logo' href="{{ url('/') }}">
                <img src="{{ asset('img/SportsData_NFL.png') }}" alt="">
            </a>
              <button type="button" class="btn-offcanvas-reset text-reset" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>
            <div class="offcanvas-body">
                @include('pages.homepage-v2._nav_sidebar')
            </div>
        </div>
        <!-- side-menu offcanvas end -->

        @include('pages.homepage-v2._site_nav')

        <!-- banner begin -->
        <div class="banner-9 hv2-hero">
            <div class="container">
                @include('pages.homepage-v2._hero_escape')
                <div class="row g-0 justify-content-center hv2-hero-row">
                    <div class="col-xl-8 col-lg-8 col-md-8 hv2-hero-main">
                        <div class="hv2-hero-main-inner">
                            {{-- Same banner subtitle type as before, one line above the scroll --}}
                            <h3 class="sub-title hv2-hero-eyebrow" data-aos="fade-up" data-aos-delay="150" data-aos-duration="500" data-aos-easing="ease-in">Game Day Odds · Game Day Insights</h3>
                            <div class="hv2-hero-main-body">
                                @include('pages.homepage-v2._hero_scroll')
                                <div class="hv2-hero-copy-col">
                                    <div class="banner-content hv2-hero-copy">
                                        <h1 class="title hv2-hero-title" data-aos="fade-up" data-aos-delay="300" data-aos-duration="500" data-aos-easing="ease-in">
                                            <span class="hv2-hero-brandline">SportsData Odds</span>
                                            <span class="hv2-hero-tagline">
                                                Unfold Your<img
                                                    class="hv2-hero-edge-logo"
                                                    src="{{ asset('img/homepage-v2/edgeedge-logo.png') }}?v=4"
                                                    alt="EDGE"
                                                    width="251"
                                                    height="72"
                                                    loading="eager"
                                                >
                                            </span>
                                        </h1>
                                        @php
                                            $cta1Label = trim((string) ($heroCta1Label ?? 'View Odds')) ?: 'View Odds';
                                            $cta1Url = trim((string) ($heroCta1Url ?? '/odds')) ?: '/odds';
                                            $cta2Label = trim((string) ($heroCta2Label ?? 'Explore Lobby')) ?: 'Explore Lobby';
                                            $cta2Url = trim((string) ($heroCta2Url ?? '/romper-lobby')) ?: '/romper-lobby';
                                            $cta1Href = \Illuminate\Support\Str::startsWith($cta1Url, ['http://', 'https://', '//']) ? $cta1Url : url(ltrim($cta1Url, '/'));
                                            $cta2Href = \Illuminate\Support\Str::startsWith($cta2Url, ['http://', 'https://', '//']) ? $cta2Url : url(ltrim($cta2Url, '/'));
                                        @endphp
                                        <div class="all-btn" data-aos="fade-up" data-aos-delay="350" data-aos-duration="500" data-aos-easing="ease-in">
                                            <a class="prd-btn-1" href="{{ $cta1Href }}">{{ $cta1Label }} <i class="fa-duotone fa-arrow-right"></i></a>
                                            <a class="prd-btn-4" href="{{ $cta2Href }}">{{ $cta2Label }} <i class="fa-duotone fa-arrow-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="hv2-hero-sport-nav-wrap" data-aos="fade-up" data-aos-delay="400" data-aos-duration="500" data-aos-easing="ease-in">
                                        @include('pages.homepage-v2._hero_sport_nav')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-12 hv2-hero-visual">
                        <div class="hv2-hero-visual-stack hv2-hero-spotlight">
                            <div class="part-img hv2-hero__visual">
                                <img
                                    src="{{ $heroJumbotronUrl ?? asset('img/homepage-v2/jumbotron-underside.jpg') }}"
                                    alt=""
                                    class="bg-img hv2-hero-jumbotron-bg"
                                    style="object-fit:{{ $heroJumbotronFit ?? 'cover' }};object-position:{{ $heroJumbotronFocal ?? 'center' }};"
                                    onerror="this.onerror=null;this.src='{{ asset('img/homepage-v2/jumbotron-underside.jpg') }}'"
                                >
                                @unless($heroScoreboardLogoHidden ?? false)
                                    <a class="hv2-hero-scoreboard-logo hv2-hero-scoreboard-logo--{{ ($heroScoreboardLogoPosition ?? 'bottom') === 'top' ? 'top' : 'bottom' }}" href="{{ url('/') }}" aria-label="SportsData Odds">
                                        <img src="{{ $heroScoreboardLogoUrl ?? asset('img/SportsData_NFL.png') }}" alt="SportsData Odds" width="120" height="120" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('img/SportsData_NFL.png') }}'">
                                    </a>
                                @endunless
                            </div>
                            <div class="hv2-hero-kpi-hang" aria-hidden="false">
                                @include('pages.homepage-v2._hero_kpi')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- banner end -->

        @include('pages.homepage-v2._live_scoreboard_bar')

        @include('pages.homepage-v2._romper_lobby_mirror')

        <!-- score buzz (recent finals from score_buzz_series) -->
        @include('pages.homepage-v2._score_buzz')

        <!-- call to action begin -->
        <div class="call-to-action">
            <div class="container">
                <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="50" data-aos-duration="500" data-aos-easing="ease-in">
                    <div class="col-xl-9 col-lg-9 col-md-7 col-sm-10 d-xl-flex d-lg-flex d-block align-items-center">
                        <div class="part-text">
                            <h4 class="title">Still need help reading the boards?</h4>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-5 d-xl-flex d-lg-flex d-md-flex d-block align-items-center">
                        <div class="part-btn">
                            <a class='prd-btn-1' href="{{ url('blog') }}">Get Help <i class="fa-regular fa-circle-info"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- call to action end -->

        <!-- working process begin -->
        <div class="working-process hv2-working-process">
            <div class="global-shape">
                <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="" data-aos="fade-left" data-aos-duration="500" data-aos-offset="200" data-aos-easing="ease-in" data-aos-delay="400">
            </div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-8" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
                        <div class="section-title">
                            <h3 class="sub-title">How it works</h3>
                            <h2 class="title">Four steps to<br class="hv2-wp-br"> SportsData clarity</h2>
                        </div>
                    </div>
                </div>
                <div class="row g-4 justify-content-center">
                    <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
                        <div class="single-process">
                            <div class="part-icon">
                                <img src="{{ asset('peredion/assets/img/working-process/icon-1.png') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="step-number"><span class="gradient-number">1.</span></span>
                                <span class="step-title">Create your account.</span>
                                <p>Register with your email, open a SportsData login, and you’re ready to use the same boards members use every day.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
                        <div class="single-process">
                            <div class="part-icon">
                                <img src="{{ asset('peredion/assets/img/working-process/icon-2.png') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="step-number"><span class="gradient-number">2.</span></span>
                                <span class="step-title">Open the boards.</span>
                                <p>Hit Odds, Featured Marquee, and 2 Mins Matrix. No deposit required — this is intelligence, not a sportsbook wallet.</p>
                        </div>
                    </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
                        <div class="single-process">
                            <div class="part-icon">
                                <img src="{{ asset('peredion/assets/img/working-process/icon-3.png') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="step-number"><span class="gradient-number">3.</span></span>
                                <span class="step-title">Read ATS · OU · SU.</span>
                                <p>Use the boards the way bettors talk: edge, rhythm, and collision — then make your own selections with clearer context.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-sm-6 col-12">
                        <div class="single-process">
                            <div class="part-icon">
                                <img src="{{ asset('peredion/assets/img/working-process/icon-4.png') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="step-number"><span class="gradient-number">4.</span></span>
                                <span class="step-title">Check the Results Center.</span>
                                <p>After the games, grade yourself against Results Center and ledger boards so clarity includes accountability.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- working process end -->

        <!-- feature begin -->
        <div class="feature">
            <div class="global-shape style-2">
                <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="" data-aos="fade-left" data-aos-duration="500" data-aos-offset="200" data-aos-easing="ease-in" data-aos-delay="500">
            </div>
            <div class="container">
                <div class="row justify-content-xl-center justify-content-lg-start">
                    <div class="col-xl-5 col-lg-8 col-md-8">
                        <div class="part-left" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
                            <div class="section-title if-lines-break title-white">
                                <h3 class="sub-title">Why SportsData</h3>
                                <h2 class="title">Tools built for bettors who want clarity</h2>
                            </div>
                            <div class="part-img">
                                <img class="img-shape" src="{{ asset('peredion/assets/img/about/about-img-shape.png') }}" alt="" class="img-shape" data-aos="fade-up-right" data-aos-easing="ease-in" data-aos-duration="500" data-aos-delay="200">
                                <img class="main-img" src="{{ asset('peredion/assets/img/feature/feature-img.png') }}" alt="" data-aos="zoom-in-right" data-aos-easing="ease-in" data-aos-duration="500" data-aos-delay="400">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-12">
                        <div class="feature-list">
                            <div class="row">
                                <div class="col-xl-6 col-lg-4 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
                                    <div class="single-feature">
                                        <div class="part-icon">
                                            <img src="{{ asset('peredion/assets/img/feature/icon-1.png') }}" alt="">
                                        </div>
                                        <div class="part-text">
                                            <span class="title">Odds with context</span>
                                            <p>Open the odds board and see lines in one place — NFL, CFB, MLB, NBA, and more — so you know what the market is saying before you decide.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-4 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="150" data-aos-duration="500" data-aos-easing="ease-in">
                                    <div class="single-feature">
                                        <div class="part-icon">
                                            <img src="{{ asset('peredion/assets/img/feature/icon-2.png') }}" alt="">
                                        </div>
                                        <div class="part-text">
                                            <span class="title">2 Mins clarity</span>
                                            <p>ATS · OU · SU broken down the way bettors talk. Matrix boards cut through noise so you can read rhythm and edge in seconds.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-4 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="200" data-aos-duration="500" data-aos-easing="ease-in">
                                    <div class="single-feature">
                                        <div class="part-icon">
                                            <img src="{{ asset('peredion/assets/img/feature/icon-3.png') }}" alt="">
                                        </div>
                                        <div class="part-text">
                                            <span class="title">Featured Marquee</span>
                                            <p>Spotlight picks and Magic Marquee boards built from the same SportsData signals you already trust on the main site.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-4 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="250" data-aos-duration="500" data-aos-easing="ease-in">
                                    <div class="single-feature">
                                        <div class="part-icon">
                                            <img src="{{ asset('peredion/assets/img/feature/icon-4.png') }}" alt="">
                                        </div>
                                        <div class="part-text">
                                            <span class="title">Every sport, one house</span>
                                            <p>Football, basketball, baseball, hockey, and soccer paths from Useful Links and Odds — not a random sportsbook menu.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-4 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="300" data-aos-duration="500" data-aos-easing="ease-in">
                                    <div class="single-feature">
                                        <div class="part-icon">
                                            <img src="{{ asset('peredion/assets/img/feature/icon-5.png') }}" alt="">
                                        </div>
                                        <div class="part-text">
                                            <span class="title">Results you can check</span>
                                            <p>Results Center and graded boards show how plays land. Clarity means accountability, not just a pre-game tip.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-4 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="350" data-aos-duration="500" data-aos-easing="ease-in">
                                    <div class="single-feature">
                                        <div class="part-icon">
                                            <img src="{{ asset('peredion/assets/img/feature/icon-6.png') }}" alt="">
                                        </div>
                                        <div class="part-text">
                                            <span class="title">Real people, real help</span>
                                            <p>Reach the SportsData team at mjr@sportsdata.com or 800.643.4700. Blog and Get Help when you need a deeper walkthrough.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- feature end -->

        <!-- testimonial begin -->
        <div class="testimonial">
            <div class="global-shape style-3">
                <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="" data-aos="fade-left" data-aos-duration="500" data-aos-offset="200" data-aos-easing="ease-in" data-aos-delay="400">
            </div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-8" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
                        <div class="section-title">
                            <h3 class="sub-title">testimonials</h3>
                            <h2 class="title">What members say about clarity</h2>
                        </div>
                    </div>
                </div>
                <div class="testimonial-carousel owl-carousel owl-theme" data-aos="fade-up" data-aos-delay="150" data-aos-duration="500" data-aos-easing="ease-in">
                    <div class="single-testimonial">
                        <div class="testi-user-info">
                            <div class="part-user-info">
                                <span class="user-name">Marcus R.</span>
                                <span class="lottery-category">Odds + Marquee</span>
                                <span class="winning-date">( Sep - 2025 )</span>
                            </div>
                            <div class="user-img-cover">
                                <div class="part-img">
                                    <img src="{{ asset('peredion/assets/img/testimonial/user-1.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="part-feedback">
                            <p><img class="quot-1" src="{{ asset('peredion/assets/img/testimonial/quot-icon-1.png') }}" alt="">
                                The odds board and Featured Marquee finally sit in one place. I stop guessing what the market is saying and start reading it.
                            <img class="quot-2" src="{{ asset('peredion/assets/img/testimonial/quot-icon-2.png') }}" alt="">
                        </p>
                        </div>
                    </div>
                    <div class="single-testimonial">
                        <div class="testi-user-info">
                            <div class="part-user-info">
                                <span class="user-name">Elena K.</span>
                                <span class="lottery-category">2 Mins Matrix</span>
                                <span class="winning-date">( Jan - 2026 )</span>
                            </div>
                            <div class="user-img-cover">
                                <div class="part-img">
                                    <img src="{{ asset('peredion/assets/img/testimonial/user-2.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="part-feedback">
                            <p><img class="quot-1" src="{{ asset('peredion/assets/img/testimonial/quot-icon-1.png') }}" alt="">
                                ATS · OU · SU in Marc’s language cuts the noise. Matrix boards give me edge and rhythm in a few seconds before kickoff.
                            <img class="quot-2" src="{{ asset('peredion/assets/img/testimonial/quot-icon-2.png') }}" alt="">
                        </p>
                        </div>
                    </div>
                    <div class="single-testimonial">
                        <div class="testi-user-info">
                            <div class="part-user-info">
                                <span class="user-name">Jordan P.</span>
                                <span class="lottery-category">Results Center</span>
                                <span class="winning-date">( Mar - 2026 )</span>
                            </div>
                            <div class="user-img-cover">
                                <div class="part-img">
                                    <img src="{{ asset('peredion/assets/img/testimonial/user-3.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="part-feedback">
                            <p><img class="quot-1" src="{{ asset('peredion/assets/img/testimonial/quot-icon-1.png') }}" alt="">
                                Clarity means I can grade myself after the games. Results Center keeps me honest — not just a tip, an accountable read.
                            <img class="quot-2" src="{{ asset('peredion/assets/img/testimonial/quot-icon-2.png') }}" alt="">
                        </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- testimonial end -->

        <!-- footer begin -->
        @include('pages.homepage-v2._footer')
        <!-- footer end -->

        <!-- back to button begin -->
        <div class="back-to-top-btn">
            <a href="#">
                <i class="fa-light fa-turn-up"></i>
            </a>
        </div>
        <!-- back to top button end -->

        <script src="{{ asset('peredion/assets/js/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ asset('peredion/assets/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('peredion/assets/js/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('peredion/assets/js/clock.min.js') }}"></script>
        <script src="{{ asset('peredion/assets/js/jquery.appear.min.js') }}"></script>
        <script src="{{ asset('peredion/assets/js/odometer.min.js') }}"></script>
        <script src="{{ asset('peredion/assets/js/jquery.overlayScrollbars.min.js') }}"></script>
        <script src="{{ asset('peredion/assets/js/modal-video.min.js') }}"></script>
        <script src="{{ asset('peredion/assets/js/aos.js') }}"></script>
    <script src="{{ asset('peredion/assets/js/main.js') }}?v=3"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/modules/homepage-v2/kpi-tabs.js') }}?v=1"></script>
    <script src="{{ asset('js/modules/homepage-v2/live-scoreboard-bar.js') }}?v=3"></script>
    <script src="{{ asset('js/modules/homepage-v2/hero-scroll.js') }}?v=4"></script>
    <script src="{{ asset('js/modules/romper-lobby/marquee-carousel.js') }}?v=7"></script>
    <script src="{{ asset('js/modules/romper-lobby/game-odds-carousel.js') }}?v=2"></script>
    <script>
        (function () {
            function hidePreloader() {
                var el = document.querySelector('.preloader');
                if (el) {
                    el.style.opacity = '0';
                    el.style.visibility = 'hidden';
                    el.style.pointerEvents = 'none';
                    el.classList.add('is-hidden');
                }
                document.body.classList.add('homepage-v2-ready');
            }
            if (document.readyState === 'complete') hidePreloader();
            else {
                window.addEventListener('load', hidePreloader);
                setTimeout(hidePreloader, 1800);
            }

            // Safety: always restore hamburger after offcanvas closes
            var canvas = document.getElementById('offcanvasExample');
            var btn = document.querySelector('.hv2-hero-escape__burger');
            var img = btn ? btn.querySelector('img') : null;
            var iconUrl = @json(asset('peredion/assets/img/icon/nav-btn.png'));
            function restoreNavBtn() {
                if (!btn) return;
                btn.style.visibility = 'visible';
                btn.style.opacity = '1';
                btn.style.display = '';
                if (img) {
                    img.style.display = 'block';
                    img.style.opacity = '1';
                    if (!img.getAttribute('src') || img.naturalWidth === 0) {
                        img.setAttribute('src', iconUrl);
                    }
                }
            }
            if (canvas) {
                canvas.addEventListener('hidden.bs.offcanvas', restoreNavBtn);
                canvas.addEventListener('hide.bs.offcanvas', restoreNavBtn);
            }
        })();
    </script>
</body>
</html>
