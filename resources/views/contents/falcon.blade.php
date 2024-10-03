@include('contents.header')

<nav class="navbar navbar-light navbar-vertical navbar-expand-xl">
    <script>
      var navbarStyle = localStorage.getItem("navbarStyle");
      if (navbarStyle && navbarStyle !== 'transparent') {
        document.querySelector('.navbar-vertical').classList.add(`navbar-${navbarStyle}`);
      }
    </script>
    <div class="d-flex align-items-center">
      <div class="toggle-icon-wrapper">
        <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Toggle Navigation" data-bs-original-title="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
      </div><a class="navbar-brand" href="{{url('dashboard_v2')}}">
        <div class="d-flex align-items-center py-3"><img class="me-2" src="{{ asset('/img/SportsData_NFL.png')}}" alt="" width="40"><span class="font-sans-serif">SD Odds</span></div>
      </a>
    </div>
    <div class="navbar-collapse collapse" id="navbarVerticalCollapse" style="">
      <div class="navbar-vertical-content scrollbar">
        <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
            <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                <div class="col-auto navbar-vertical-label">MAIN MENU</div>
                <div class="col ps-0">
                  <hr class="mb-0 navbar-vertical-divider">
                </div>
              </div>
            <li class="nav-item">
                <a class="nav-link" href="{{url('dashboard_v2')}}" role="button">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon">                            
                            <img class="w-100" src="{{ asset('/img/logos/91001.png')}}" alt="">   
                                <linearGradient id="jv689zNUBazMNK6AOyXtga_wFfu6zXx15Yk_gr1" x1="6" x2="42" y1="41" y2="41" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#c8d3de"></stop><stop offset="1" stop-color="#c8d3de"></stop></linearGradient><path fill="url(#jv689zNUBazMNK6AOyXtga_wFfu6zXx15Yk_gr1)" d="M42,39H6v2c0,1.105,0.895,2,2,2h32c1.105,0,2-0.895,2-2V39z"></path><linearGradient id="jv689zNUBazMNK6AOyXtgb_wFfu6zXx15Yk_gr2" x1="14.095" x2="31.385" y1="10.338" y2="43.787" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#fcfcfc"></stop><stop offset=".495" stop-color="#f4f4f4"></stop><stop offset=".946" stop-color="#e8e8e8"></stop><stop offset="1" stop-color="#e8e8e8"></stop></linearGradient><path fill="url(#jv689zNUBazMNK6AOyXtgb_wFfu6zXx15Yk_gr2)" d="M42,39H6V20L24,3l18,17V39z"></path><path fill="#de490d" d="M13,25h10c0.552,0,1,0.448,1,1v17H12V26C12,25.448,12.448,25,13,25z"></path><path d="M24,4c-0.474,0-0.948,0.168-1.326,0.503l-5.359,4.811L6,20v5.39L24,9.428L42,25.39V20L30.685,9.314	l-5.359-4.811C24.948,4.168,24.474,4,24,4z" opacity=".05"></path><path d="M24,3c-0.474,0-0.948,0.167-1.326,0.5l-5.359,4.784L6,18.909v5.359L24,8.397l18,15.871v-5.359	L30.685,8.284L25.326,3.5C24.948,3.167,24.474,3,24,3z" opacity=".07"></path><linearGradient id="jv689zNUBazMNK6AOyXtgc_wFfu6zXx15Yk_gr3" x1="24" x2="24" y1="1.684" y2="23.696" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#d43a02"></stop><stop offset="1" stop-color="#b9360c"></stop></linearGradient><path fill="url(#jv689zNUBazMNK6AOyXtgc_wFfu6zXx15Yk_gr3)" d="M44.495,19.507L25.326,2.503C24.948,2.168,24.474,2,24,2s-0.948,0.168-1.326,0.503	L3.505,19.507c-0.42,0.374-0.449,1.02-0.064,1.43l1.636,1.745c0.369,0.394,0.984,0.424,1.39,0.067L24,7.428L41.533,22.75	c0.405,0.356,1.021,0.327,1.39-0.067l1.636-1.745C44.944,20.527,44.915,19.881,44.495,19.507z"></path><linearGradient id="jv689zNUBazMNK6AOyXtgd_wFfu6zXx15Yk_gr4" x1="28.05" x2="35.614" y1="25.05" y2="32.614" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#33bef0"></stop><stop offset="1" stop-color="#0a85d9"></stop></linearGradient><path fill="url(#jv689zNUBazMNK6AOyXtgd_wFfu6zXx15Yk_gr4)" d="M29,25h6c0.552,0,1,0.448,1,1v6c0,0.552-0.448,1-1,1h-6c-0.552,0-1-0.448-1-1v-6	C28,25.448,28.448,25,29,25z"></path>
                                </svg>
                        </span>
                        <span class="nav-link-text ps-1">Dashboard</span>
                    </div>
                </a>
            </li>
            <li class="nav-item">
                <!-- parent pages--><a class="nav-link dropdown-indicator" href="#dashboard" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="dashboard">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon">                            
                            <img class="w-100" src="{{ asset('/img/logos/nba.png')}}" alt="">   
                        </span>
                        <span class="nav-link-text ps-1">NBA</span>
                    </div>
                </a>
                <ul class="nav collapse" id="dashboard">
                <li class="nav-item"><a class="nav-link" href="index.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">NBA2Mins</span></div>
                    </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard/analytics.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">NBAMinsSou</span></div>
                    </a><!-- more inner pages-->
                </li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="app/calendar.html" role="button">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon">
                            <img class="w-100" src="{{ asset('/img/logos/mlb.png')}}" alt="">    
                        </span>
                        <span class="nav-link-text ps-1">MLB</span>
                    </div>
                </a>
            </li>
            <li class="nav-item">
                <!-- parent pages--><a class="nav-link dropdown-indicator" href="#NFL" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="NFL">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon">
                           
                            <img class="w-100" src="{{ asset('/img/logos/NFL.png')}}" alt="">   
                        </span>
                        <span class="nav-link-text ps-1">NFL</span>
                    </div>
                </a>
                <ul class="nav collapse" id="NFL">
                <li class="nav-item"><a class="nav-link" href="index.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">NFL2Mins</span></div>
                    </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard/analytics.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">NFLMinsSou</span></div>
                    </a><!-- more inner pages-->
                </li>
                </ul>
            </li>
            <li class="nav-item">
                <!-- parent pages--><a class="nav-link dropdown-indicator" href="#alltime" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="alltime">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon">
                            <img class="rounded-circle w-100" src="{{ asset('/img/preloader.gif')}}" alt="">
                        </span>
                        <span class="nav-link-text ps-1">All Time</span>
                    </div>
                </a>
                <ul class="nav collapse" id="alltime">
                <li class="nav-item"><a class="nav-link" href="index.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Marquee</span></div>
                    </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard/analytics.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">SDXPerts</span></div>
                    </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard/analytics.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">2 Minutes - Overall</span></div>
                    </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard/analytics.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">4 Core FootBall</span></div>
                    </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard/analytics.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">NBA - AllTime</span></div>
                    </a><!-- more inner pages-->
                </li>
                <li class="nav-item"><a class="nav-link" href="dashboard/analytics.html">
                    <div class="d-flex align-items-center"><span class="nav-link-text ps-1">MLB - AllTime</span></div>
                    </a><!-- more inner pages-->
                </li>
                </ul>
            </li>
        </ul>

        <div class="settings mb-3">
            <div class="card shadow-none">
              <div class="card-body alert mb-0" role="alert">
                <div class="btn-close-falcon-container"><button class="btn btn-link btn-close-falcon p-0" aria-label="Close" data-bs-dismiss="alert"></button></div>
                <div class="text-center"><img src="{{ asset('falcon/assets/img/icons/spot-illustrations/navbar-vertical.png')}}" alt="" width="80">
                  <p class="fs--2 mt-2">Loving what you see? <br>Get your copy of <a href="#!">Falcon</a></p>
                  <div class="d-grid"><a class="btn btn-sm btn-purchase" href="https://themes.getbootstrap.com/product/falcon-admin-dashboard-webapp-template/" target="_blank">Purchase</a></div>
                </div>
              </div>
            </div>
          </div>
       
      </div>
    </div>
  </nav>
<div class="content">
    <nav class="navbar navbar-light navbar-glass navbar-top navbar-expand">
        <button class="btn navbar-toggler-humburger-icon navbar-toggler me-1 me-sm-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
        <a class="navbar-brand me-1 me-sm-3" href="index.html">
          <div class="d-flex align-items-center"><img class="me-2" src="{{ asset('https://sportsdata.com/img/SportsData_NFL.png')}}" alt="" width="40"><span class="font-sans-serif">SD Odds</span></div>
        </a>
        
        <ul class="navbar-nav navbar-nav-icons ms-auto flex-row align-items-center">
            
            <li class="nav-item px-2">
                <div class="theme-control-toggle fa-icon-wait"><input class="form-check-input ms-0 theme-control-toggle-input" id="themeControlToggle" type="checkbox" data-theme-control="theme" value="dark"><label class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Switch to light theme" data-bs-original-title="Switch to light theme"><svg class="svg-inline--fa fa-sun fa-w-16 fs-0" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="sun" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M256 160c-52.9 0-96 43.1-96 96s43.1 96 96 96 96-43.1 96-96-43.1-96-96-96zm246.4 80.5l-94.7-47.3 33.5-100.4c4.5-13.6-8.4-26.5-21.9-21.9l-100.4 33.5-47.4-94.8c-6.4-12.8-24.6-12.8-31 0l-47.3 94.7L92.7 70.8c-13.6-4.5-26.5 8.4-21.9 21.9l33.5 100.4-94.7 47.4c-12.8 6.4-12.8 24.6 0 31l94.7 47.3-33.5 100.5c-4.5 13.6 8.4 26.5 21.9 21.9l100.4-33.5 47.3 94.7c6.4 12.8 24.6 12.8 31 0l47.3-94.7 100.4 33.5c13.6 4.5 26.5-8.4 21.9-21.9l-33.5-100.4 94.7-47.3c13-6.5 13-24.7.2-31.1zm-155.9 106c-49.9 49.9-131.1 49.9-181 0-49.9-49.9-49.9-131.1 0-181 49.9-49.9 131.1-49.9 181 0 49.9 49.9 49.9 131.1 0 181z"></path></svg><!-- <span class="fas fa-sun fs-0"></span> Font Awesome fontawesome.com --></label><label class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle" data-bs-toggle="tooltip" data-bs-placement="left" aria-label="Switch to dark theme" data-bs-original-title="Switch to dark theme"><svg class="svg-inline--fa fa-moon fa-w-16 fs-0" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="moon" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M283.211 512c78.962 0 151.079-35.925 198.857-94.792 7.068-8.708-.639-21.43-11.562-19.35-124.203 23.654-238.262-71.576-238.262-196.954 0-72.222 38.662-138.635 101.498-174.394 9.686-5.512 7.25-20.197-3.756-22.23A258.156 258.156 0 0 0 283.211 0c-141.309 0-256 114.511-256 256 0 141.309 114.511 256 256 256z"></path></svg><!-- <span class="fas fa-moon fs-0"></span> Font Awesome fontawesome.com --></label></div>
              </li>
          
          <li class="nav-item dropdown">
            <a class="nav-link notification-indicator notification-indicator-primary px-0 fa-icon-wait" id="navbarDropdownNotification" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-hide-on-body-scroll="data-hide-on-body-scroll">
                <span class="fas fa-bell" data-fa-transform="shrink-6" style="font-size: 33px;"></span>
            </a>
            <div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end dropdown-menu-card dropdown-menu-notification dropdown-caret-bg" aria-labelledby="navbarDropdownNotification">
              <div class="card card-notification shadow-none">
                <div class="card-header">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-auto">
                      <h6 class="card-header-title mb-0">Notifications</h6>
                    </div>
                    <div class="col-auto ps-0 ps-sm-3"><a class="card-link fw-normal" href="#">Mark all as read</a></div>
                  </div>
                </div>
                <div class="scrollbar-overlay" style="max-height:19rem" data-simplebar="init"><div class="simplebar-wrapper" style="margin: 0px;"><div class="simplebar-height-auto-observer-wrapper"><div class="simplebar-height-auto-observer"></div></div><div class="simplebar-mask"><div class="simplebar-offset" style="right: 0px; bottom: 0px;"><div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: auto; overflow: hidden;"><div class="simplebar-content" style="padding: 0px;">
                  <div class="list-group list-group-flush fw-normal fs--1">
                    <div class="list-group-title border-bottom">NEW</div>
                    <div class="list-group-item">
                      <a class="notification notification-flush notification-unread" href="#!">
                        <div class="notification-avatar">
                          <div class="avatar avatar-2xl me-3">
                            <img class="rounded-circle" src="{{ asset('falcon/assets/img/team/1-thumb.png')}}" alt="">
                          </div>
                        </div>
                        <div class="notification-body">
                          <p class="mb-1"><strong>Emma Watson</strong> replied to your comment : "Hello world 😍"</p>
                          <span class="notification-time"><span class="me-2" role="img" aria-label="Emoji">💬</span>Just now</span>
                        </div>
                      </a>
                    </div>
                    <div class="list-group-item">
                      <a class="notification notification-flush notification-unread" href="#!">
                        <div class="notification-avatar">
                          <div class="avatar avatar-2xl me-3">
                            <div class="avatar-name rounded-circle"><span>AB</span></div>
                          </div>
                        </div>
                        <div class="notification-body">
                          <p class="mb-1"><strong>Albert Brooks</strong> reacted to <strong>Mia Khalifa's</strong> status</p>
                          <span class="notification-time"><svg class="svg-inline--fa fa-gratipay fa-w-16 me-2 text-danger" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="gratipay" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" data-fa-i2svg=""><path fill="currentColor" d="M248 8C111.1 8 0 119.1 0 256s111.1 248 248 248 248-111.1 248-248S384.9 8 248 8zm114.6 226.4l-113 152.7-112.7-152.7c-8.7-11.9-19.1-50.4 13.6-72 28.1-18.1 54.6-4.2 68.5 11.9 15.9 17.9 46.6 16.9 61.7 0 13.9-16.1 40.4-30 68.1-11.9 32.9 21.6 22.6 60 13.8 72z"></path></svg><!-- <span class="me-2 fab fa-gratipay text-danger"></span> Font Awesome fontawesome.com -->9hr</span>
                        </div>
                      </a>
                    </div>
                    <div class="list-group-title border-bottom">EARLIER</div>
                    <div class="list-group-item">
                      <a class="notification notification-flush" href="#!">
                        <div class="notification-avatar">
                          <div class="avatar avatar-2xl me-3">
                            <img class="rounded-circle" src="{{ asset('falcon/assets/img/icons/weather-sm.jpg')}}" alt="">
                          </div>
                        </div>
                        <div class="notification-body">
                          <p class="mb-1">The forecast today shows a low of 20℃ in California. See today's weather.</p>
                          <span class="notification-time"><span class="me-2" role="img" aria-label="Emoji">🌤️</span>1d</span>
                        </div>
                      </a>
                    </div>
                    <div class="list-group-item">
                      <a class="border-bottom-0 notification-unread  notification notification-flush" href="#!">
                        <div class="notification-avatar">
                          <div class="avatar avatar-xl me-3">
                            <img class="rounded-circle" src="{{ asset('falcon/assets/img/logos/oxford.png')}}" alt="">
                          </div>
                        </div>
                        <div class="notification-body">
                          <p class="mb-1"><strong>University of Oxford</strong> created an event : "Causal Inference Hilary 2019"</p>
                          <span class="notification-time"><span class="me-2" role="img" aria-label="Emoji">✌️</span>1w</span>
                        </div>
                      </a>
                    </div>
                    <div class="list-group-item">
                      <a class="border-bottom-0 notification notification-flush" href="#!">
                        <div class="notification-avatar">
                          <div class="avatar avatar-xl me-3">
                            <img class="rounded-circle" src="{{ asset('falcon/assets/img/team/10.jpg')}}" alt="">
                          </div>
                        </div>
                        <div class="notification-body">
                          <p class="mb-1"><strong>James Cameron</strong> invited to join the group: United Nations International Children's Fund</p>
                          <span class="notification-time"><span class="me-2" role="img" aria-label="Emoji">🙋&zwj;</span>2d</span>
                        </div>
                      </a>
                    </div>
                  </div>
                </div></div></div></div><div class="simplebar-placeholder" style="width: 0px; height: 0px;"></div></div><div class="simplebar-track simplebar-horizontal" style="visibility: hidden;"><div class="simplebar-scrollbar" style="width: 0px; display: none;"></div></div><div class="simplebar-track simplebar-vertical" style="visibility: hidden;"><div class="simplebar-scrollbar" style="height: 0px; display: none;"></div></div></div>
                <div class="card-footer text-center border-top"><a class="card-link d-block" href="app/social/notifications.html">View all</a></div>
              </div>
            </div>
          </li>
          
          <li class="nav-item dropdown"><a class="nav-link pe-0 ps-2" id="navbarDropdownUser" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <div class="avatar avatar-xl">
                <img class="rounded-circle" src="{{ asset('falcon/assets/img/team/3-thumb.png')}}" alt="">
              </div>
            </a>
            <div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end py-0" aria-labelledby="navbarDropdownUser">
              <div class="bg-white dark__bg-1000 rounded-2 py-2">
                <a class="dropdown-item fw-bold text-warning" href="#!"><svg class="svg-inline--fa fa-crown fa-w-20 me-1" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="crown" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg=""><path fill="currentColor" d="M528 448H112c-8.8 0-16 7.2-16 16v32c0 8.8 7.2 16 16 16h416c8.8 0 16-7.2 16-16v-32c0-8.8-7.2-16-16-16zm64-320c-26.5 0-48 21.5-48 48 0 7.1 1.6 13.7 4.4 19.8L476 239.2c-15.4 9.2-35.3 4-44.2-11.6L350.3 85C361 76.2 368 63 368 48c0-26.5-21.5-48-48-48s-48 21.5-48 48c0 15 7 28.2 17.7 37l-81.5 142.6c-8.9 15.6-28.9 20.8-44.2 11.6l-72.3-43.4c2.7-6 4.4-12.7 4.4-19.8 0-26.5-21.5-48-48-48S0 149.5 0 176s21.5 48 48 48c2.6 0 5.2-.4 7.7-.8L128 416h384l72.3-192.8c2.5.4 5.1.8 7.7.8 26.5 0 48-21.5 48-48s-21.5-48-48-48z"></path></svg><!-- <span class="fas fa-crown me-1"></span> Font Awesome fontawesome.com --><span>Go Pro</span></a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#!">Set status</a>
                <a class="dropdown-item" href="pages/user/profile.html">Profile &amp; account</a>
                <a class="dropdown-item" href="#!">Feedback</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="pages/user/settings.html">Settings</a>
                <a class="dropdown-item" href="pages/authentication/card/logout.html">Logout</a>
              </div>
            </div>
          </li>
        </ul>
      </nav>
  @yield('content')

  @include('contents.footer')