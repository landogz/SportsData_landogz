<style>
    @media only screen and (min-width: 320px) and (max-width: 479px){
        .header .header-bottom .navbar .navbar-nav .nav-item .nav-link.latest-result-mobile {
            display: none !important;
        }
    }

select {
   -webkit-appearance:none;
   -moz-appearance:none;
   -ms-appearance:none;
   appearance:none;
   outline:0;
   box-shadow:none;
   border:0!important;
   background: #383838;
   background-image: none;
   flex: 1;
   padding: 0 .5em;
   color:#fff;
   cursor:pointer;
   font-size: 1.1em;
   font-weight: bold;
    font-family: "Poppins", sans-serif;
}
select::-ms-expand {
   display: none;
}
.select {
   position: relative;
   display: flex;
   width: 12em;
   height: 3em;
   line-height: 3;
   background: #383838;
   overflow: hidden;
   border-radius: .25em;
    border: 1px white solid;
    border-radius: 15px;
}
.select::after {
   content: '\25BC';
   position: absolute;
   top: 0;
   right: 0;
   padding: 0 1em;
   background: #2b2e2e;
   cursor:pointer;
   pointer-events:none;
   transition:.25s all ease;
    color: rgb(255, 68, 0) !important;
}
.select:hover::after {
   color: #23b499;
}
select option:disabled {
   color: gray;
   pointer-events: none;
   opacity: 0.5; /* Adjust opacity to visually indicate disabled options */
}
@media (max-width: 479px) {
.select {
   width: 100%;
}
}
.submenu {
    padding-left: 20px;
}

.navbar-nav .nav-item .nav-link:hover {
    opacity: 0.8;
}

.navbar-nav {
    align-items: center;
}

.navbar-nav .nav-item {
    display: flex;
    align-items: center;
}

/* Mobile Responsive Styles */
@media (max-width: 991px) {
    .col-xl-10.col-lg-10 {
        display: flex !important;
        align-items: center !important;
    }

    .mainmenu {
        margin-top: 0 !important;
        width: 100%;
    }

    .navbar-nav {
        flex-direction: column;
        align-items: flex-start !important;
        width: 100%;
    }

    /* Hide vertical dividers on mobile */
    .navbar-nav .nav-item.nav-divider-item {
        display: none !important;
    }

    .navbar-nav .nav-item {
        width: 100%;
        margin-right: 0 !important;
        margin-bottom: 10px;
    }

    .navbar-nav .nav-item:last-child {
        margin-bottom: 0;
    }

    .navbar-nav .nav-item > div {
        width: 100%;
    }
}

@media (max-width: 479px) {
    .navbar-nav .nav-item {
        flex-direction: column;
        align-items: flex-start !important;
    }

    .navbar-nav .nav-item .select {
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>
<div class="header">
<div id="navbar" class="header-bottom" style="padding: 20px 0;">


    <div class="container">
        <div class="row">
            <div class="col-xl-2 col-lg-2 d-xl-flex d-lg-flex d-block align-items-center">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-6 d-xl-block d-lg-block d-flex align-items-center">
                        <div class="logo">
                            <a href="{{url('home')}}">
                                <!-- <img src="{{ asset('img/SportsData.png') }}" alt="SportsData" style="width: 170px;height: 116px ;"> -->
                                <!-- <img src="{{ asset('img/MLBGroupOrange.png') }}" alt="SportsData" style="width: 100px;height: 100px ;"> -->
                                <img src="{{ asset('img/SportsData_NFL.png') }}" alt="SportsData" style="width: 100px;height: 100px ;">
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
            <div class="col-xl-10 col-lg-10" style="display: flex; align-items: center;">
                <div class="mainmenu" style="margin-top: 15px;">
                    <nav class="navbar navbar-expand-lg">
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav" style="display: flex; align-items: center; width: 100%;">
                                <li class="nav-item" style="display: flex; align-items: center; margin-right: 20px;">
                                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1.4; row-gap: 25px;">
                                        <!-- Top Row: HOME and ODDS -->
                                        <div style="display: flex; gap: 20px; align-items: center;">
                                            <a class="nav-link" href="{{url('home')}}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2;">
                                                Home
                                            </a>
                                            <a class="nav-link" href="{{url('odds')}}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2;">
                                                ODDS
                                            </a>
                                        </div>
                                        <!-- Bottom Row: SDXPERTS (centered) -->
                                        <div style="display: flex; justify-content: center; width: 100%; align-items: center;">
                                            <a class="nav-link" href="https://www.playbooksports.com/sdexperts/" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; display: flex; align-items: center;">
                                                SDXPERTS
                                            </a>
                                        </div>
                                    </div>
                                </li>

                                <!-- Vertical Divider -->
                                <li class="nav-item nav-divider-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="width: 1px; height: 60px; background-color: #ffffff; opacity: 0.3;"></div>
                                </li>

                                <!-- CFB PLAYOFFS -->
                                <li class="nav-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <a class="nav-link" href="{{url('cfbplayoffs2026')}}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; margin-bottom: 3px;">
                                            CFB
                                        </a>
                                        <a class="nav-link" href="{{url('cfbplayoffs2026')}}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; margin-bottom: 5px;">
                                            PLAYOFFS
                                        </a>
                                        <div style="font-size: 20px; line-height: 1; margin-top: 8px;">🏈</div>
                                    </div>
                                </li>

                                <!-- Vertical Divider -->
                                <li class="nav-item nav-divider-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="width: 1px; height: 60px; background-color: #ffffff; opacity: 0.3;"></div>
                                </li>

                                <!-- CBB MADNESS -->
                                <li class="nav-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <a class="nav-link" href="{{ url('cbbmadness2025') }}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; margin-bottom: 3px;">
                                            CBB
                                        </a>
                                        <a class="nav-link" href="{{ url('cbbmadness2025') }}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; margin-bottom: 5px;">
                                            MADNESS
                                        </a>
                                        <div style="font-size: 20px; line-height: 1; margin-top: 8px;">🏀</div>
                                    </div>
                                </li>

                                <!-- Vertical Divider -->
                                <li class="nav-item nav-divider-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="width: 1px; height: 60px; background-color: #ffffff; opacity: 0.3;"></div>
                                </li>

                                <!-- NBA FASTBREAK -->
                                <li class="nav-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <a class="nav-link" href="{{url('nbafastbreak2025')}}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; margin-bottom: 3px;">
                                            NBA
                                        </a>
                                        <a class="nav-link" href="{{url('nbafastbreak2025')}}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; margin-bottom: 5px;">
                                            FASTBREAK
                                        </a>
                                        <div style="line-height: 1; margin-top: 4px;">
                                            <img src="{{ asset('img/balllogo.png') }}" alt="Basketball" style="width: 25px; height: 25px; object-fit: contain;">
                                        </div>
                                    </div>
                                </li>

                                <!-- Vertical Divider -->
                                <li class="nav-item nav-divider-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="width: 1px; height: 60px; background-color: #ffffff; opacity: 0.3;"></div>
                                </li>

                                <!-- NFL TOUCHDOWN -->
                                <li class="nav-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                        <a class="nav-link" href="{{url('nfltouchdown2026')}}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; margin-bottom: 3px;">
                                            NFL
                                        </a>
                                        <a class="nav-link" href="{{url('nfltouchdown2026')}}" style="padding: 0; color: #ffffff; font-family: Arial, sans-serif; font-size: 14px; font-weight: 600; text-transform: uppercase; text-decoration: none; transition: opacity 0.3s ease; line-height: 1.2; margin-bottom: 5px;">
                                            TOUCHDOWN
                                        </a>
                                        <div style="line-height: 1; margin-top: 0px;">
                                            <img src="{{ asset('img/football.png') }}" alt="Football" style="width: 29px; height: 29px; object-fit: contain;">
                                        </div>
                                    </div>
                                </li>

                                <!-- Vertical Divider -->
                                <li class="nav-item nav-divider-item" style="display: flex; align-items: center; margin-right: 15px;">
                                    <div style="width: 1px; height: 60px; background-color: #ffffff; opacity: 0.3;"></div>
                                </li>

                                <li class="nav-item" style="display: flex; align-items: center;margin-right:10px">
                                    <div class="select">
                                       <select name="format" id="format" onchange="handleSelection(this)">
                                          <option selected disabled>2 Minutes</option>
                                          <option value="MATRIX">2 Mins Matrix</option>
                                          <option value="COMPLEX">2 Mins Complex</option>
                                          <option value="NFL" onclick="{{url('nfl2mins')}}">NFL</option>
                                          <option value="NBA" onclick="{{url('nba2mins')}}">NBA</option>
                                          <option value="MLB">MLB</option>
                                          <option value="NCAAF"  onclick="{{url('cfb2mins')}}">NCAAF</option>
                                          <option value="NCAAB"  onclick="{{url('cbb2mins')}}">NCAAB</option>
                                       </select>
                                    </div>
                                </li>
                                <li class="nav-item" style="display: flex; align-items: center">
                                    <div class="select">
                                       <select name="format" id="format" onchange="handleSelection(this)">
                                          <option selected disabled>4 Core</option>
                                          <option value="CBB4core">CBB 4 CORE</option>
                                          <option value="NBA4core" onclick="{{url('nba4core')}}">NBA 4 CORE</option>
                                          <option value="CFB4core" onclick="{{url('cfb4core')}}">CFB 4 CORE</option>
                                          <option value="NFL4core" onclick="{{url('nfl4core')}}">NFL 4 CORE</option>
                                          <option value="WNBA4core" onclick="{{url('wnba4core')}}">WBA 4 CORE</option>
                                       </select>
                                    </div>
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
<script type="text/javascript">
    function handleSelection(selectElement) {
        var selectedValue = selectElement.value;
        if (selectedValue === 'MATRIX') {
            window.location.href = "{{ url('2mins-matrix') }}";
        }else if (selectedValue === 'COMPLEX') {
            window.location.href = "{{ url('2mins-complex') }}";
        }else if (selectedValue === 'NBA') {
            window.location.href = "{{url('nba2mins')}}";
        }else if (selectedValue === 'MLB') {
            window.location.href = "{{url('mlb2026')}}";
        }else if (selectedValue === 'NFL') {
            window.location.href = "{{url('nfl2mins')}}";
        }else if (selectedValue === 'NCAAF') {
            window.location.href = "{{url('cfb2mins')}}";
        }else if (selectedValue === 'NCAAB') {
            window.location.href = "{{url('cbb2mins')}}";
        }else if (selectedValue === 'CFB') {
            window.location.href = "{{url('cfbplayoffs2026')}}";
        }else if (selectedValue === 'NFLt') {
            window.location.href = "{{url('nfltouchdown2026')}}";
        }else if (selectedValue === 'NBA4core') {
            window.location.href = "{{url('nba4core')}}";
        }else if (selectedValue === 'WNBA4core') {
            window.location.href = "{{url('wnba4core')}}";
        }else if (selectedValue === 'NFL4core') {
            window.location.href = "{{url('nfl4core')}}";
        }else if (selectedValue === 'CFB4core') {
            window.location.href = "{{url('cfb4core')}}";
        }else if (selectedValue === 'CBB4core') {
            selectElement.selectedIndex = 0;
        }
    }

    // // Mobile menu toggle functionality
    // document.addEventListener('DOMContentLoaded', function() {
    //     const navbarToggler = document.querySelector('.navbar-toggler');
    //     const navbarCollapse = document.querySelector('#navbarSupportedContent');

    //     // Handle menu toggle click
    //     navbarToggler.addEventListener('click', function() {
    //         // Toggle the show class
    //         navbarCollapse.classList.toggle('show');

    //         // Update aria-expanded
    //         const isExpanded = navbarCollapse.classList.contains('show');
    //         this.setAttribute('aria-expanded', isExpanded);
    //     });

    //     // Close menu when clicking a link
    //     const navLinks = document.querySelectorAll('.nav-link');
    //     navLinks.forEach(link => {
    //         link.addEventListener('click', () => {
    //             navbarCollapse.classList.remove('show');
    //             navbarToggler.setAttribute('aria-expanded', 'false');
    //         });
    //     });

    //     // Close menu when clicking outside
    //     document.addEventListener('click', function(event) {
    //         const isClickInside = navbarToggler.contains(event.target) ||
    //                             navbarCollapse.contains(event.target);

    //         if (!isClickInside && navbarCollapse.classList.contains('show')) {
    //             navbarCollapse.classList.remove('show');
    //             navbarToggler.setAttribute('aria-expanded', 'false');
    //         }
    //     });
    // });
</script>
