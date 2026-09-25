{{-- What's Buzzing — romper copy; left art matches original Peredion .about --}}
@php
    $buzz = $buzz ?? [];
    $greeting = \App\Support\RomperLobby\LobbyText::plain($buzz['greeting'] ?? '');
    $body = \App\Support\RomperLobby\LobbyText::plain($buzz['body'] ?? '');
    $tickerLeft = $buzz['ticker_left'] ?? 'Real-Time Overview';
    $tickerRight = $buzz['ticker_right'] ?? 'Today · Tomorrow';
@endphp

<div class="about hv2-about-buzz" id="aboutUs">
    <div class="global-shape" data-aos="fade-left" data-aos-duration="700" data-aos-delay="200">
        <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="">
    </div>
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xxl-4 col-xl-5 col-lg-5 d-xl-flex d-lg-flex d-block align-items-end justify-content-end">
                <div class="part-img">
                    <img
                        src="{{ asset('peredion/assets/img/about/about-img-shape.png') }}"
                        alt=""
                        class="img-shape"
                        data-aos="fade-up-right"
                        data-aos-easing="ease-in"
                        data-aos-duration="500"
                        data-aos-delay="200"
                    >
                    <img
                        src="{{ asset('peredion/assets/img/about/about-img.png') }}"
                        alt=""
                        class="main-img"
                        data-aos="zoom-in-right"
                        data-aos-easing="ease-in"
                        data-aos-duration="500"
                        data-aos-delay="400"
                    >
                </div>
            </div>
            <div class="col-xxl-7 col-xl-7 col-lg-7 d-xl-flex d-lg-flex align-items-center">
                <div class="about-text">
                    <div class="section-title if-lines-break" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
                        <h3 class="sub-title">What's Buzzing</h3>
                        <h2 class="title">Romper Room<br>Daily Scoop</h2>
                    </div>
                    <div class="part-bottom">
                        <div class="part-descr hv2-buzz-descr" data-aos="fade-up" data-aos-delay="150" data-aos-duration="500" data-aos-easing="ease-in">
                            @if($greeting !== '')
                                <p class="hv2-buzz-greeting"><span class="txt-bold">{{ $greeting }}</span></p>
                            @endif
                            @if($body !== '')
                                <div class="hv2-buzz-body">
                                    {!! nl2br(e($body)) !!}
                                </div>
                            @endif
                            <div class="hv2-buzz-ticker">
                                <span>{{ $tickerLeft }}</span>
                                <span>{{ $tickerRight }}</span>
                            </div>
                            <div class="hv2-buzz-actions">
                                <a class="prd-btn-1" href="{{ url('romper-lobby') }}">
                                    Open Lobby <i class="fa-duotone fa-arrow-right"></i>
                                </a>
                                <a class="prd-btn-4" href="{{ url('odds') }}">
                                    View Odds <i class="fa-duotone fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
