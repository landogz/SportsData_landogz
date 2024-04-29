<style>
    @media only screen and (min-width: 320px) and (max-width: 479px){
        .header .header-bottom .navbar .navbar-nav .nav-item .nav-link.latest-result-mobile {
            display: none !important;
        }
    }
 
</style>
<div class="header">
<div id="navbar" class="header-bottom">


    <div class="container">
        <div class="row">
            <div class="col-xl-2 col-lg-2 d-xl-flex d-lg-flex d-block align-items-center">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-6 d-xl-block d-lg-block d-flex align-items-center">
                        <div class="logo">
                            <a href="{{url('home')}}">
                                <!-- <img src="{{ asset('img/SportsData.png') }}" alt="SportsData" style="width: 170px;height: 116px ;"> -->
                                <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData" style="width: 100px;height: 100px ;">
                            </a>
                        </div>
                    </div>
                    <div class="col-6 d-xl-none d-lg-none d-block">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-xl-10 col-lg-10">
                <div class="mainmenu" style="margin-top: 15px;">
                    <nav class="navbar navbar-expand-lg">
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{url('home')}}">
                                      Home
                                    </a>
                                  </li>
                                 <li class="nav-item">
                                    <!-- <a class="nav-link" href="{{url('odds')}}">ODDS</a> -->
                                    <a class="nav-link" href="#">ODDS</a>
                                </li> 
                                 <li class="nav-item">
                                    <!-- <a class="nav-link" href="{{url('odds')}}">ODDS</a> -->
                                    <a class="nav-link" href="{{url('nba2mins')}}">2-Minutes</a>
                                </li> 

                                {{-- <li class="nav-item">
                                    <a class="nav-link" href="{{url('experts')}}">EXPERTS</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link latest-result-mobile" href="{{url('results')}}">LATEST RESULTS</a>
                                </li> --}}
<!--                                 <li class="nav-item">
                                    <a class="nav-link" href="{{url('finals')}}">FINALS</a>
                                </li> -->
                                {{-- <li class="nav-item">
                                    <a class="nav-link" href="{{url('standings')}}">STANDINGS</a>
                                </li> --}}
                                <li class="nav-item">
                                    <a class="nav-link" href="{{url('cfbplayoffs')}}">CFB PLAYOFFS</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{url('nfltouchdown')}}">NFL TOUCHDOWN</a>
                                </li> 
                            </ul>
                        </div>
                      </nav>
                </div>
            </div>
        </div>
    </div>
</div>
</div>