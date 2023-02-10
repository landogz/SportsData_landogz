<!-- preloader begin -->
<div class="preloader">
    <img src="{{ asset('img/preloader.gif') }}" alt="">
    <span>SPORTS-ODDS LOADING</span>
</div>
<!-- preloader end -->
  @include('layouts.score')
<!-- header begin -->
<div class="header">
    <div class="header-top">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-sm-6">
                    <div class="left-area">
                        <ul>
                            <li>
                                <span class="icon">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                                <span class="text">
                                    <span id="date"></span>
                                    <span id="month"></span>
                                    <span id="year"></span>
                                </span>
                            </li>
                            <li>
                                <span class="icon">
                                    <i class="far fa-clock"></i>
                                </span>
                                <span class="text clocks">
                                    <span id="hours"></span>:<span id="minutes"></span>:<span id="seconds"></span>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-sm-6">
                    <div class="right-area">
                        <ul>
                            <li>
                                <a class="link" href="bet-slip.html">
                                    Login
                                </a>
                            </li>
                            <li>
                                <a class="link" href="#">
                                    Register
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.navigation')
</div>

<!-- header end -->