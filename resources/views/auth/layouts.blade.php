<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>SD Odds | Dashboard</title>


  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('rolan/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('rolan/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('rolan/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('rolan/assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('rolan/assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('rolan/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('rolan/assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">
  <!-- DataTables CSS -->
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('rolan/assets/css/style.css') }}" rel="stylesheet">

</head>



<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <img src="{{ asset('rolan/assets/img/logo.png') }}" alt="">
        <span class="d-none d-lg-block">SPORTSDATA</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->


    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
          <li class="nav-item dropdown pe-3">
              <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                  <img src="{{ auth()->user()->image ? 'data:image/jpeg;base64,' . auth()->user()->image : asset('img/newsletter-img.png') }}"  alt="Profile" class="rounded-circle" width="35" height="35">
                  <span class="d-none d-md-block dropdown-toggle ps-2">Hello, {{ auth()->user()->name }}</span>
              </a>
  
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                  <li class="dropdown-header text-center">
                      <img src="{{ auth()->user()->image ? 'data:image/jpeg;base64,' . auth()->user()->image : asset('img/newsletter-img.png') }}"  alt="Profile" class="rounded-circle mb-2" width="60" height="60">
                      <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                      <span class="badge bg-primary">{{ auth()->user()->privilege == 'User' ? 'User' : 'Administrator' }}</span>
                      <p class="text-muted small mt-1">Member since {{ auth()->user()->created_at->format('F Y') }}</p>
                  </li>
                  <li>
                      <hr class="dropdown-divider">
                  </li>
                  <li>
                      <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}"
                         onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                          <i class="bi bi-box-arrow-right me-2"></i>
                          <span>Sign Out</span>
                      </a>
                      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                          @csrf
                      </form>
                  </li>
              </ul>
          </li>
      </ul>
  </nav>
  

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>NBA2Mins</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('sousettings') }}">
          <i class="bi bi-card-list"></i>
          <span>NBA2MinsSou</span>
        </a>
      </li> -->
      @if(auth()->user()->privilege != 'User')
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nba" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-layout-text-window-reverse"></i><span>NBA</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nba" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a class="nav-link collapsed" href="{{ route('dashboard') }}">
              <i class="bi bi-grid"></i>
              <span>NBA2Mins</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('sousettings') }}">
              <i class="bi bi-card-list"></i>
              <span>NBA2MinsSou</span>
            </a>
          </li>
          
          <li>
            <a class="nav-link collapsed" href="{{ route('cbbsettings') }}">
              <i class="bi bi-card-list"></i>
              <span>CBB2Mins</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cbbsousettings') }}">
              <i class="bi bi-card-list"></i>
              <span>CBB2MinsSou</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('nba4') }}">
              <i class="bi bi-card-list"></i>
              <span>NBA 4 Point Play</span>
            </a>
          </li>
        </ul>
      </li>
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ url('/blogs/list') }}">
          <i class="bi bi-grid"></i>
          <span>Blogs</span>
        </a>
      </li>
      

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('mlbsettings') }}">
          <i class="bi bi-card-list"></i>
          <span>MLB2Mins</span>
        </a>
      </li>

      
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-NFL" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-layout-text-window-reverse"></i><span>NFL</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-NFL" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a class="nav-link collapsed" href="{{ route('nflsettings') }}">
              <i class="bi bi-card-list"></i>
              <span>NFL2Mins</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('nflsousettings') }}">
              <i class="bi bi-card-list"></i>
              <span>NFL2MinsSou</span>
            </a>
          </li>
          
          <li>
            <a class="nav-link collapsed" href="{{ route('nfl4') }}">
              <i class="bi bi-card-list"></i>
              <span>NFL 4 Core</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('nflgames.index') }}">
              <i class="bi bi-calendar-event"></i>
              <span>NFL Upcoming Games</span>
            </a>
          </li>
        </ul>
      </li>


      <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('nflsettings') }}">
          <i class="bi bi-card-list"></i>
          <span>NFL2Mins</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('nflsousettings') }}">
          <i class="bi bi-card-list"></i>
          <span>NFL2MinsSou</span>
        </a>
      </li> -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-CFB" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-layout-text-window-reverse"></i><span>CFB</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-CFB" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a class="nav-link collapsed" href="{{ route('cfbsettings') }}">
              <i class="bi bi-card-list"></i>
              <span>CFB2Mins</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cfbsousettings') }}">
              <i class="bi bi-card-list"></i>
              <span>CFB2MinsSou</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cfb4') }}">
              <i class="bi bi-card-list"></i>
              <span>CFB 4 Core</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cbfgames.index') }}">
              <i class="bi bi-card-list"></i>
              <span>CFB Upcoming Games</span>
            </a>
          </li>
        </ul>
      </li>

      <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('cfbsettings') }}">
          <i class="bi bi-card-list"></i>
          <span>CFB2Mins</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('cfbsousettings') }}">
          <i class="bi bi-card-list"></i>
          <span>CFB2MinsSou</span>
        </a>
      </li> -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-all" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-layout-text-window-reverse"></i><span>ALL TIME</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-all" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a class="nav-link collapsed" href="{{ route('spotlight_alltime') }}">
              <i class="bi bi-card-list"></i>
              <span>Marquee</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('sdxperts') }}">
              <i class="bi bi-card-list"></i>
              <span>SDXPerts</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('twominutes_overall') }}">
              <i class="bi bi-card-list"></i>
              <span>2 MINUTES - OVERALL</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('fourcore_football') }}">
              <i class="bi bi-card-list"></i>
              <span>4 CORE FOOTBALL</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('alltime_nba') }}">
              <i class="bi bi-card-list"></i>
              <span>NBA - ALL TIME</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('alltime_mlb') }}">
              <i class="bi bi-card-list"></i>
              <span>MLB - ALL TIME</span>
            </a>
          </li>
        </ul>
      </li>

      @else
        <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('member') }}">
              <i class="bi bi-speedometer2"></i> {{-- Dashboard Icon --}}
              <span>Dashboard</span>
          </a>
      </li>
      <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('memberprofile') }}">
              <i class="bi bi-person"></i> {{-- Profile Icon --}}
              <span>Profile Details</span>
          </a>
      </li>
      <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('subscriptions') }}">
              <i class="bi bi-journal-check"></i> {{-- Subscriptions Icon --}}
              <span>Subscriptions</span>
          </a>
      </li>
      <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('orders') }}">
              <i class="bi bi-cart"></i> {{-- Orders Icon --}}
              <span>Orders</span>
          </a>
      </li>
      <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('memberships') }}">
              <i class="bi bi-credit-card"></i> {{-- Membership Cards Icon --}}
              <span>Membership Cards</span>
          </a>
      </li>
      <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('promo') }}">
              <i class="bi bi-megaphone"></i> {{-- Promo Icon --}}
              <span>Promo</span>
          </a>
      </li>
      <li class="nav-item">
          <a class="nav-link collapsed" href="{{ route('token') }}">
              <i class="bi bi-gift"></i> {{-- Token Offer Icon --}}
              <span>Token Offer</span>
          </a>
      </li>
    
          
      @endif


    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

@yield('content')
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      © Copyright <strong><span>Sportsdata</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
        Designed by <a href="#">Landogz Web Solutions</a>
    </div>
  </footer><!-- End Footer -->


  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <!-- Vendor JS Files -->
  <script src="{{ asset('rolan/assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/quill/quill.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
  <!-- jQuery (required for DataTables) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
  <script src="{{ asset('rolan/assets/vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('rolan/assets/js/main.js') }}"></script>

</body>
</html>
