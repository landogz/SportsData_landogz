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
   font-size: 1em;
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
                                     <a class="nav-link" href="{{url('odds')}}">ODDS</a>
                                    {{-- <a class="nav-link" href="#">ODDS</a> --}}
                                </li> 
                                <!--  <li class="nav-item">
                                    <a class="nav-link" href="{{url('nba2mins')}}">2-Minutes</a>
                                </li>  -->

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
                                <!-- <li class="nav-item">
                                    <a class="nav-link" href="{{url('cfbplayoffs')}}">CFB PLAYOFFS</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{url('nfltouchdown')}}">NFL TOUCHDOWN</a>
                                </li>  -->
                                <li class="nav-item" style="display: flex; align-items: center;margin-right:10px">
                                    <div class="select">
                                       <select name="format" id="format" onchange="handleSelection(this)">
                                          <option selected disabled>2 Minute Reports</option>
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
                                          <option selected disabled>4 Square</option>
                                          <option value="NBA4core" onclick="{{url('nba4core')}}">NBA 4 POINT PLAY</option>
                                          <option value="CFB" onclick="{{url('cfbplayoffs2025')}}">CFB PLAYOFFS</option>
                                          <option value="CFB4core" onclick="{{url('cfb4core')}}">CFB 4 CORE</option>
                                          <option value="NFLt" onclick="{{url('nfltouchdown')}}">NFL TOUCHDOWN</option>
                                          <option value="NFL4core" onclick="{{url('nfl4core')}}">NFL 4 CORE</option>
                                       </select>
                                    </div>
                                </li>  
                                
                                <li class="nav-item">
                                    <a class="nav-link" href="https://www.playbooksports.com/sdexperts/">SDXperts</a>
                                   {{-- <a class="nav-link" href="#">ODDS</a> --}}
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
        if (selectedValue === 'NBA') {
            window.location.href = "{{url('nba2mins')}}";
        }else if (selectedValue === 'MLB') {
            window.location.href = "{{url('mlb2mins')}}";
        }else if (selectedValue === 'NFL') {
            window.location.href = "{{url('nfl2mins')}}";
        }else if (selectedValue === 'NCAAF') {
            window.location.href = "{{url('cfb2mins')}}";
        }else if (selectedValue === 'NCAAB') {
            window.location.href = "{{url('cbb2mins')}}";
        }else if (selectedValue === 'CFB') {
            window.location.href = "{{url('cfbplayoffs2025')}}";
        }else if (selectedValue === 'NFLt') {
            window.location.href = "{{url('nfltouchdown2025')}}";
        }else if (selectedValue === 'NBA4core') {
            window.location.href = "{{url('nba4core')}}";
        }else if (selectedValue === 'NFL4core') {
            window.location.href = "{{url('nfl4core')}}";
        }else if (selectedValue === 'CFB4core') {
            window.location.href = "{{url('cfb4core')}}";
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