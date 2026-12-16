<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>SD Odds | Dashboard</title>

  <!-- normalize.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css" integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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
  <!-- Select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('rolan/assets/css/style.css') }}" rel="stylesheet">

  <!-- Professional Sidebar Styles -->
  <style>
    /* Professional Sidebar Styling */
    #sidebar {
        background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
        box-shadow: 2px 0 20px rgba(0, 0, 0, 0.08);
        border-right: 1px solid #e9ecef;
    }

    .sidebar-nav {
        padding: 1rem 0;
    }

    .sidebar-nav .nav-item {
        margin-bottom: 0.25rem;
    }

    .sidebar-nav .nav-link {
        padding: 0.85rem 1.5rem;
        color: #495057;
        font-weight: 500;
        border-radius: 0;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        position: relative;
        border-left: 3px solid transparent;
    }

    .sidebar-nav .nav-link i {
        font-size: 1.1rem;
        margin-right: 0.75rem;
        width: 20px;
        text-align: center;
        color: #6c757d;
        transition: all 0.3s ease;
    }

    .sidebar-nav .nav-link span {
        flex: 1;
        font-size: 0.95rem;
    }

    .sidebar-nav .nav-link:hover {
        background: linear-gradient(90deg, rgba(0, 123, 255, 0.1) 0%, rgba(0, 123, 255, 0.05) 100%);
        color: #007bff;
        border-left-color: #007bff;
        padding-left: 1.75rem;
    }

    .sidebar-nav .nav-link:hover i {
        color: #007bff;
        transform: scale(1.1);
    }

    .sidebar-nav .nav-link.active {
        background: #eff6ff;
        color: #1d4ed8;
        border-left-color: #2563eb;
        box-shadow: none;
        font-weight: 600;
    }

    .sidebar-nav .nav-link.active i {
        color: #2563eb;
    }

    /* Collapsible Menu Items */
    .sidebar-nav .nav-item[data-bs-toggle="collapse"] .nav-link {
        position: relative;
    }

    .sidebar-nav .nav-item[data-bs-toggle="collapse"] .nav-link .bi-chevron-down {
        transition: transform 0.3s ease;
        margin-left: auto;
        font-size: 0.8rem;
    }

    .sidebar-nav .nav-item[data-bs-toggle="collapse"] .nav-link[aria-expanded="true"] .bi-chevron-down {
        transform: rotate(180deg);
    }

    .sidebar-nav .nav-item[data-bs-toggle="collapse"] .nav-link[aria-expanded="true"],
    .sidebar-nav .nav-item[data-bs-toggle="collapse"] .nav-link:not(.collapsed) {
        background: linear-gradient(90deg, rgba(0, 123, 255, 0.15) 0%, rgba(0, 123, 255, 0.08) 100%);
        color: #007bff;
        border-left-color: #007bff;
    }

    /* Submenu Items */
    .nav-content {
        background: rgba(248, 249, 250, 0.5);
        padding-left: 0.5rem;
    }

    .nav-content .nav-link {
        padding: 0.7rem 1.5rem 0.7rem 3rem;
        font-size: 0.9rem;
        font-weight: 400;
        color: #6c757d;
        border-left: 2px solid transparent;
    }

    .nav-content .nav-link i {
        font-size: 0.95rem;
        margin-right: 0.6rem;
    }

    .nav-content .nav-link:hover {
        background: linear-gradient(90deg, rgba(0, 123, 255, 0.1) 0%, rgba(0, 123, 255, 0.05) 100%);
        color: #007bff;
        border-left-color: #007bff;
        padding-left: 3.25rem;
    }

    .nav-content .nav-link.active {
        background: #eff6ff;
        color: #1d4ed8 !important;
        border-left-color: #2563eb;
        font-weight: 600;
        box-shadow: none;
    }

    .nav-content .nav-link.active i {
        color: #2563eb !important;
    }

    /* Smooth Collapse Animation */
    .nav-content.collapse {
        transition: height 0.35s ease;
    }

    .nav-content.collapsing {
        transition: height 0.35s ease;
    }

    /* Logo Section */
    .logo {
        padding: 1rem 1.5rem;
        margin-bottom: 1rem;
        border-bottom: 2px solid #e9ecef;
    }

    .logo span {
        font-weight: 700;
        font-size: 1.2rem;
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Header Enhancement - Professional Design */
    .header {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        border-bottom: 2px solid #e9ecef;
        padding: 0.75rem 0;
        height: auto;
        min-height: 60px;
    }

    .header .logo {
        padding: 0;
        margin: 0;
        border-bottom: none;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .header .logo:hover {
        transform: scale(1.02);
    }

    .header .logo img {
        height: 45px;
        width: auto;
        margin-right: 0.75rem;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .header .logo:hover img {
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    }

    .header .logo span {
        font-size: 1.4rem;
        font-weight: 700;
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        transition: all 0.3s ease;
    }

    .header .logo:hover span {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .toggle-sidebar-btn {
        font-size: 1.5rem;
        color: #495057;
        transition: all 0.3s ease;
        padding: 0.5rem;
        border-radius: 8px;
    }

    .toggle-sidebar-btn:hover {
        background: rgba(0, 123, 255, 0.1);
        color: #007bff;
        transform: scale(1.1);
    }

    .header-nav .nav-profile {
        transition: all 0.3s ease;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        border: 2px solid transparent;
    }

    .header-nav .nav-profile:hover {
        background: linear-gradient(135deg, rgba(0, 123, 255, 0.1) 0%, rgba(0, 123, 255, 0.05) 100%);
        border-color: rgba(0, 123, 255, 0.2);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
    }

    .header-nav .nav-profile img {
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .header-nav .nav-profile:hover img {
        border-color: #007bff;
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
    }

    .header-nav .nav-profile span {
        font-weight: 600;
        color: #495057;
        transition: color 0.3s ease;
    }

    .header-nav .nav-profile:hover span {
        color: #007bff;
    }

    /* Dropdown Menu Styling */
    .header-nav .dropdown-menu {
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        border: 1px solid #e9ecef;
        padding: 0.5rem 0;
        margin-top: 0.5rem;
    }

    .header-nav .dropdown-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 1rem;
        border-radius: 12px 12px 0 0;
        border-bottom: 2px solid #e9ecef;
    }

    .header-nav .dropdown-header img {
        border: 3px solid #007bff;
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.2);
    }

    .header-nav .dropdown-header h6 {
        font-weight: 700;
        color: #2c3e50;
        margin-top: 0.5rem;
    }

    .header-nav .dropdown-header .badge {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
    }

    .header-nav .dropdown-item {
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        color: #495057 !important;
        font-weight: 500;
        text-decoration: none;
        display: flex;
        align-items: center;
    }

    .header-nav .dropdown-item i {
        margin-right: 0.75rem;
        color: #6c757d;
        transition: color 0.3s ease;
        font-size: 1rem;
    }

    .header-nav .dropdown-item span {
        color: #495057;
    }

    .header-nav .dropdown-item:hover {
        background: linear-gradient(90deg, rgba(0, 123, 255, 0.1) 0%, rgba(0, 123, 255, 0.05) 100%);
        color: #007bff !important;
        padding-left: 2rem;
    }

    .header-nav .dropdown-item:hover i {
        color: #007bff !important;
    }

    .header-nav .dropdown-item:hover span {
        color: #007bff !important;
    }

    .header-nav .dropdown-divider {
        margin: 0.5rem 0;
        border-color: #e9ecef;
    }

    /* Active Page Indicator — soft tint; must match .nav-link.active so submenu
       text stays readable (no solid blue block + dark text). */
    .sidebar-nav .nav-link.active,
    .sidebar-nav .nav-link[href="{{ request()->url() }}"],
    .sidebar-nav .nav-link[href="{{ request()->fullUrl() }}"] {
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        border-left-color: #2563eb !important;
        box-shadow: none !important;
        font-weight: 600;
    }

    .sidebar-nav .nav-link.active i,
    .sidebar-nav .nav-link[href="{{ request()->url() }}"] i,
    .sidebar-nav .nav-link[href="{{ request()->fullUrl() }}"] i {
        color: #2563eb !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .sidebar-nav .nav-link {
            padding: 0.75rem 1rem;
        }

        .nav-content .nav-link {
            padding: 0.6rem 1rem 0.6rem 2rem;
        }
    }

    #main {
        margin-top: 93px;
    }
  </style>

</head>



<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
        <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData Logo" style="height: 45px; width: auto; margin-right: 0.75rem; border-radius: 8px;">
        <span class="d-none d-lg-block" style="font-size: 1.4rem; font-weight: 700; background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">SPORTSDATA</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    @php
      $adminMenu = ['groups' => [], 'flat' => []];
      if (auth()->check() && auth()->user()->privilege !== 'User') {
        $adminMenu = app(\App\Services\AdminMenu\AdminMenuService::class)->forUser(auth()->user());
      }
    @endphp
    @include('auth.partials.admin-mega-menu.styles')
    <div class="amm-header-slot d-flex align-items-center flex-grow-1 px-1 px-md-2" style="min-width:0;">
      @include('auth.partials.admin-mega-menu.trigger')
    </div>

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
          <li class="nav-item dropdown pe-3">
              <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                  <img src="{{ auth()->check() && auth()->user()->image ? 'data:image/jpeg;base64,' . auth()->user()->image : asset('img/newsletter-img.png') }}"  alt="Profile" class="rounded-circle" width="35" height="35">
                  <span class="d-none d-md-block dropdown-toggle ps-2">Hello, {{ auth()->check() ? auth()->user()->name : 'Guest' }}</span>
              </a>

              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                  <li class="dropdown-header text-center">
                      <img src="{{ auth()->check() && auth()->user()->image ? 'data:image/jpeg;base64,' . auth()->user()->image : asset('img/newsletter-img.png') }}"  alt="Profile" class="rounded-circle mb-2" width="60" height="60">
                      <h6 class="mb-0">{{ auth()->check() ? auth()->user()->name : 'Guest' }}</h6>
                      <span class="badge bg-primary">{{ auth()->check() && auth()->user()->privilege == 'User' ? 'User' : 'Administrator' }}</span>
                      <p class="text-muted small mt-1">Member since {{ auth()->check() && auth()->user()->created_at ? auth()->user()->created_at->format('F Y') : 'N/A' }}</p>
                  </li>
                  <li>
                      <hr class="dropdown-divider">
                  </li>
                  <li>
                      <a class="dropdown-item d-flex align-items-center" href="{{ route('change-password') }}">
                          <i class="bi bi-key-fill me-2"></i>
                          <span>Change Password</span>
                      </a>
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

  @include('auth.partials.admin-mega-menu.panel')

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      @if(auth()->check() && auth()->user()->privilege != 'User')
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('dashboard') }}">
          <i class="bi bi-speedometer2"></i>
          <span>Admin Home</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('twomins-admin.index') }}">
          <i class="bi bi-grid-3x3-gap"></i>
          <span>2 Mins Admin</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nba" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-layout-text-window-reverse"></i><span>NBA</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nba" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          {{-- Legacy admin forms restored as Old / Reference (teaching / manual filter). --}}
          <li>
            <a class="nav-link collapsed" href="{{ route('nba2mins.index') }}">
              <i class="bi bi-clock-history"></i>
              <span>NBA 2 mins (Old / Reference)</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('sousettings') }}">
              <i class="bi bi-clock-history"></i>
              <span>NBA 2 minsou (Old / Reference)</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cbbsettings') }}">
              <i class="bi bi-clock-history"></i>
              <span>CBB 2 mins (Old / Reference)</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cbbsousettings') }}">
              <i class="bi bi-clock-history"></i>
              <span>CBB 2 minsou (Old / Reference)</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('nba4') }}">
              <i class="bi bi-card-list"></i>
              <span>NBA 4 Core</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('wnba4') }}">
              <i class="bi bi-card-list"></i>
              <span>WBA 4 Core</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cbb4') }}">
              <i class="bi bi-card-list"></i>
              <span>CBB 4 Core</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cbbgames.index') }}">
              <i class="bi bi-card-list"></i>
              <span>CBB Upcoming Games</span>
            </a>
          </li>
        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('cbb-schedule-builder.index') }}">
          <i class="bi bi-upload"></i>
          <span>CBB Schedule Builder</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ url('/blogs/list') }}">
          <i class="bi bi-grid"></i>
          <span>Blogs</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-MLB" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-layout-text-window-reverse"></i><span>MLB</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-MLB" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a class="nav-link collapsed" href="{{ route('mlbsettings') }}">
              <i class="bi bi-card-list"></i>
              <span>MLB2Mins</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('mlb2026.admin') }}">
              <i class="bi bi-graph-up"></i>
              <span>MLB 2026 Dashboard</span>
            </a>
          </li>
        </ul>
      </li>


      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-NFL" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-layout-text-window-reverse"></i><span>NFL</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-NFL" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          {{-- Legacy admin forms restored as Old / Reference (teaching / manual filter). --}}
          <li>
            <a class="nav-link collapsed" href="{{ route('nflsettings') }}">
              <i class="bi bi-clock-history"></i>
              <span>NFL 2 mins (Old / Reference)</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('nflsousettings') }}">
              <i class="bi bi-clock-history"></i>
              <span>NFL 2 minsou (Old / Reference)</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('nfl4') }}">
              <i class="bi bi-card-list"></i>
              <span>NFL 4 Core</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('headerWings') }}">
              <i class="bi bi-card-list"></i>
              <span>Header Wings</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('nflgames.index') }}">
              <i class="bi bi-calendar-event"></i>
              <span>NFL Schedules</span>
            </a>
          </li>
          <li>
            <a href="{{ route('nflAtsResults') }}" class="nav-link {{ request()->routeIs('nflAtsResults') ? 'active' : '' }}">
              <i class="fas fa-chart-bar"></i>
              <span>NFL ATS/SU/OU vs All Foes</span>
            </a>
          </li>
          <li>
            {{-- One entry for all three tabs: ATS, SU and OU share the page. --}}
            <a href="{{ route('nflAtsResults.divIndex') }}" class="nav-link {{ request()->routeIs('nflAtsResults.divIndex', 'nflSuResults.divIndex', 'nflOuResults.divIndex') ? 'active' : '' }}">
              <i class="fas fa-chart-bar"></i>
              <span>NFL ATS/SU/OU vs Division</span>
            </a>
          </li>
          <li>
            <a href="{{ route('nflHeaderStats') }}" class="nav-link {{ request()->routeIs('nflHeaderStats') ? 'active' : '' }}">
              <i class="fas fa-chart-bar"></i>
              <span>NFL Team Header Stats</span>
            </a>
          </li>
          <li>
            <a href="{{ route('nflQuarterlyStats') }}" class="nav-link {{ request()->routeIs('nflQuarterlyStats') ? 'active' : '' }}">
              <i class="fas fa-layer-group"></i>
              <span>Qx ATS Header</span>
            </a>
          </li>
          <li>
            <a href="{{ route('nflTendencies') }}" class="nav-link {{ request()->routeIs('nflTendencies') ? 'active' : '' }}">
              <i class="fas fa-chart-line"></i>
              <span>Tendencies &amp; Results</span>
            </a>
          </li>
        </ul>
      </li>



      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('cfbTop24') ? '' : 'collapsed' }}" data-bs-target="#tables-CFB" data-bs-toggle="collapse" href="#" aria-expanded="{{ request()->routeIs('cfbTop24') ? 'true' : 'false' }}">
          <i class="bi bi-layout-text-window-reverse"></i><span>CFB</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-CFB" class="nav-content collapse {{ request()->routeIs('cfbTop24') ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
          {{-- Legacy admin forms restored as Old / Reference (teaching / manual filter). --}}
          <li>
            <a class="nav-link collapsed" href="{{ route('cfbsettings') }}">
              <i class="bi bi-clock-history"></i>
              <span>CFB 2 mins (Old / Reference)</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cfbsousettings') }}">
              <i class="bi bi-clock-history"></i>
              <span>CFB 2 minsou (Old / Reference)</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cfb4') }}">
              <i class="bi bi-card-list"></i>
              <span>CFB 4 Core</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('cfbTop24') }}" class="nav-link {{ request()->routeIs('cfbTop24') ? 'active' : '' }}">
              <i class="fas fa-trophy"></i>
              <span>TOP 24</span>
            </a>
          </li>
          <li>
            <a href="{{ route('cfbHeaderWings') }}" class="nav-link {{ request()->routeIs('cfbHeaderWings') ? 'active' : '' }}">
              <i class="fas fa-table"></i>
              <span>CFB Header Wings</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('cbfgames.index') }}">
              <i class="bi bi-card-list"></i>
              <span>CFB Schedules</span>
            </a>
          </li>
          <li>
            <a href="{{ route('cfbAtsResults') }}" class="nav-link {{ request()->routeIs('cfbAtsResults') ? 'active' : '' }}">
              <i class="fas fa-table"></i>
              <span>ATS/SU/OU vs All Foes</span>
            </a>
          </li>
          <li>
            {{-- One entry for all three tabs: ATS, SU and OU share the page. --}}
            <a href="{{ route('cfbAtsResults.confIndex') }}" class="nav-link {{ request()->routeIs('cfbAtsResults.confIndex', 'cfbSuResults.confIndex', 'cfbOuResults.confIndex') ? 'active' : '' }}">
              <i class="fas fa-table"></i>
              <span>ATS/SU/OU vs Conference Foes</span>
            </a>
          </li>
          <li>
            <a href="{{ route('cfbAtsResults.playoffIndex') }}" class="nav-link {{ request()->routeIs('cfbAtsResults.playoffIndex') ? 'active' : '' }}">
              <i class="fas fa-table"></i>
              <span>ATS/SU/OU vs CFB Playoffs</span>
            </a>
          </li>
          <li>
            <a href="{{ route('cfbHeaderStats') }}" class="nav-link {{ request()->routeIs('cfbHeaderStats') ? 'active' : '' }}">
              <i class="fas fa-chart-bar"></i>
              <span>Team Header Stats</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('cfbQ3Header') }}" class="nav-link {{ request()->routeIs('cfbQ3Header') ? 'active' : '' }}">
              <i class="fas fa-layer-group"></i>
              <span>Qx ATS Header</span>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('cfbTendencies') }}" class="nav-link {{ request()->routeIs('cfbTendencies') ? 'active' : '' }}">
              <i class="fas fa-chart-line"></i>
              <span>Tendencies & Results</span>
            </a>
          </li>
        </ul>
      </li>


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
            <a class="nav-link collapsed" href="{{ route('twominutes-4d.index') }}">
              <i class="bi bi-table"></i>
              <span>2MINS FROM 4D</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('fourcore_football') }}">
              <i class="bi bi-card-list"></i>
              <span>4 CORE FOOTBALL</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('fourcore_nba') }}">
              <i class="bi bi-card-list"></i>
              <span>4 CORE NBA</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('fourcore_wnba') }}">
              <i class="bi bi-card-list"></i>
              <span>4 CORE WNBA</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('fourcore_cbb') }}">
              <i class="bi bi-card-list"></i>
              <span>4 CORE CBB</span>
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

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-settings" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-gear"></i><span>Settings</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-settings" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a class="nav-link collapsed" href="{{ route('users.index') }}">
              <i class="bi bi-people"></i>
              <span>User Accounts</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('member-promo-codes.index') }}">
              <i class="bi bi-ticket-perforated"></i>
              <span>Promo Codes</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('picks-sales.index') }}">
              <i class="bi bi-receipt"></i>
              <span>Picks Sales</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('home.settings') }}">
              <i class="bi bi-house-door"></i>
              <span>Home Settings</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('bobos.index') }}">
              <i class="bi bi-stars"></i>
              <span>BOBO's</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('romper-lobby.marquee-heroes') }}">
              <i class="bi bi-door-open"></i>
              <span>Romper Lobby</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('romper-lobby.marquee-heroes') }}?tab=marquee">
              <i class="bi bi-megaphone"></i>
              <span>Marquee</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('teams.index') }}">
              <i class="bi bi-shield-shaded"></i>
              <span>Edit Teams</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('email-list.index') }}">
              <i class="bi bi-envelope-at"></i>
              <span>Email List</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('email-sender.index') }}">
              <i class="bi bi-send"></i>
              <span>Email Sender</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('email-custom') }}">
              <i class="bi bi-envelope-paper-heart"></i>
              <span>Custom Email Preview</span>
            </a>
          </li>
        </ul>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-insidescore" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-layout-text-window-reverse"></i><span>Insidescore</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-insidescore" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          <li>
            <a class="nav-link collapsed" href="{{ route('corrlinks-accounts.index') }}">
              <i class="bi bi-person-badge"></i>
              <span>Corrlinks Accounts</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('inmate-facilities.index') }}">
              <i class="bi bi-building"></i>
              <span>Inmate Facilities</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('inmate-accounts.index') }}">
              <i class="bi bi-person-lines-fill"></i>
              <span>Inmate Accounts</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('insidescore.checkout-orders') }}">
              <i class="bi bi-credit-card-2-front"></i>
              <span>Checkout Orders</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('inmate-exchange.index') }}">
              <i class="bi bi-play-btn"></i>
              <span>Inmate Exchange</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('live-chat.admin.index') }}">
              <i class="bi bi-chat-dots"></i>
              <span>Live Chat</span>
            </a>
          </li>
        </ul>
      </li>

      @if(auth()->user()->email === 'rolan.benavidez@gmail.com')
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-mailbox" data-bs-toggle="collapse" href="#" aria-expanded="false">
          <i class="bi bi-envelope"></i><span>Mailbox</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-mailbox" class="nav-content collapse" data-bs-parent="#sidebar-nav" style="">
          {{-- Inbox hidden for now
          <li>
            <a class="nav-link collapsed" href="{{ route('mailbox.index') }}">
              <i class="bi bi-inbox"></i>
              <span>Inbox</span>
            </a>
          </li>
          --}}
          <li>
            <a class="nav-link collapsed" href="{{ route('mailbox.create') }}">
              <i class="bi bi-envelope-plus"></i>
              <span>New Message</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('mailbox.drafts') }}">
              <i class="bi bi-file-earmark-text"></i>
              <span>Draft Messages</span>
            </a>
          </li>
          <li>
            <a class="nav-link collapsed" href="{{ route('mailbox.sent') }}">
              <i class="bi bi-send-check"></i>
              <span>Sent Messages</span>
            </a>
          </li>
        </ul>
      </li>
      @endif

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

{{-- Unified admin page headers (matches 2mins from 4D). Loaded after content so it wins over per-page styles. --}}
<style>
  #main .admin-page-header,
  #main .page-header,
  #main .t4d-header,
  #main .bobo-header,
  #main .rmh-header,
  #main .ie-page-header,
  #main .lc-header,
  #main .pagetitle {
    background: linear-gradient(135deg, #0b2545 0%, #15294d 100%) !important;
    color: #fff !important;
    padding: 1.35rem 0 !important;
    margin-bottom: 1.25rem !important;
    border-radius: 0 0 16px 16px !important;
    border-left: 4px solid #ff6b2c !important;
    box-shadow: none !important;
    text-shadow: none !important;
    position: relative;
    overflow: hidden;
  }

  #main .page-header::before,
  #main .admin-page-header::before,
  #main .ie-page-header::before {
    display: none !important;
    content: none !important;
  }

  #main .lc-header {
    margin-bottom: 0 !important;
  }

  #main .admin-page-header h1,
  #main .page-header h1,
  #main .page-header .page-title,
  #main .t4d-header h1,
  #main .bobo-header h1,
  #main .rmh-header h1,
  #main .ie-page-header h1,
  #main .lc-header h1,
  #main .pagetitle h1 {
    font-size: clamp(1.25rem, 2.4vw, 1.7rem) !important;
    font-weight: 700 !important;
    margin: 0 !important;
    color: #fff !important;
    text-shadow: none !important;
    line-height: 1.25 !important;
  }

  #main .page-header .page-title-icon,
  #main .page-header .page-title i {
    color: #ff6b2c !important;
  }

  #main .admin-page-header .breadcrumb,
  #main .page-header .breadcrumb,
  #main .t4d-header .breadcrumb,
  #main .bobo-header .breadcrumb,
  #main .rmh-header .breadcrumb,
  #main .ie-page-header .breadcrumb,
  #main .lc-header .breadcrumb,
  #main .pagetitle .breadcrumb {
    background: transparent !important;
    padding: 0 !important;
    margin: 0 0 0.4rem !important;
    font-size: 0.8rem !important;
    opacity: 1 !important;
  }

  #main .admin-page-header .breadcrumb-item a,
  #main .page-header .breadcrumb-item a,
  #main .t4d-header .breadcrumb-item a,
  #main .bobo-header .breadcrumb-item a,
  #main .rmh-header .breadcrumb-item a,
  #main .ie-page-header .breadcrumb-item a,
  #main .lc-header .breadcrumb-item a,
  #main .pagetitle .breadcrumb-item a,
  #main .lc-header .breadcrumb-item a.text-white-50 {
    color: rgba(255, 255, 255, 0.7) !important;
    text-decoration: none !important;
  }

  #main .admin-page-header .breadcrumb-item a:hover,
  #main .page-header .breadcrumb-item a:hover,
  #main .t4d-header .breadcrumb-item a:hover,
  #main .bobo-header .breadcrumb-item a:hover,
  #main .rmh-header .breadcrumb-item a:hover,
  #main .ie-page-header .breadcrumb-item a:hover,
  #main .lc-header .breadcrumb-item a:hover,
  #main .pagetitle .breadcrumb-item a:hover {
    color: #fff !important;
  }

  #main .admin-page-header .breadcrumb-item.active,
  #main .page-header .breadcrumb-item.active,
  #main .t4d-header .breadcrumb-item.active,
  #main .bobo-header .breadcrumb-item.active,
  #main .rmh-header .breadcrumb-item.active,
  #main .ie-page-header .breadcrumb-item.active,
  #main .lc-header .breadcrumb-item.active,
  #main .pagetitle .breadcrumb-item.active,
  #main .lc-header .breadcrumb-item.active.text-white {
    color: #fff !important;
    font-weight: 500 !important;
  }

  #main .admin-page-header .breadcrumb-item + .breadcrumb-item::before,
  #main .page-header .breadcrumb-item + .breadcrumb-item::before,
  #main .t4d-header .breadcrumb-item + .breadcrumb-item::before,
  #main .bobo-header .breadcrumb-item + .breadcrumb-item::before,
  #main .rmh-header .breadcrumb-item + .breadcrumb-item::before,
  #main .ie-page-header .breadcrumb-item + .breadcrumb-item::before,
  #main .lc-header .breadcrumb-item + .breadcrumb-item::before,
  #main .pagetitle .breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.45) !important;
  }

  #main .admin-page-header-sub,
  #main .t4d-header > .container-fluid > p,
  #main .page-header > .container-fluid > p,
  #main .page-header > .p-2 > p {
    margin: 0.5rem 0 0 !important;
    opacity: 0.85 !important;
    font-size: 0.95rem !important;
    color: rgba(255, 255, 255, 0.9) !important;
  }

  #main .pagetitle {
    padding-left: 1rem !important;
    padding-right: 1rem !important;
  }

  @media (min-width: 768px) {
    #main .pagetitle {
      padding-left: 1.5rem !important;
      padding-right: 1.5rem !important;
    }
  }
</style>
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
  <!-- Select2 -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  @stack('scripts')
  <script src="{{ asset('rolan/assets/vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('rolan/assets/js/main.js') }}"></script>

  <!-- Sidebar Active State Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get current URL
        const currentUrl = window.location.href;
        const currentPath = window.location.pathname;

        // Find all nav links (both main and submenu items)
        const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');

        function pathOnly(url) {
            try {
                if (url.startsWith('http://') || url.startsWith('https://')) {
                    return new URL(url).pathname.replace(/\/+$/, '') || '/';
                }
            } catch (e) { /* ignore */ }
            return String(url).split('?')[0].split('#')[0].replace(/\/+$/, '') || '/';
        }

        const normalizedCurrent = pathOnly(currentPath);

        navLinks.forEach(function(link) {
            const href = link.getAttribute('href');

            if (href && href !== '#' && !href.startsWith('#')) {
                const linkPath = pathOnly(href);

                // Exact match, or child path only when followed by "/"
                // (so /member does NOT activate on /memberprofile).
                const isActive = linkPath !== '/' && (
                    normalizedCurrent === linkPath ||
                    normalizedCurrent.startsWith(linkPath + '/')
                );

                if (isActive) {
                    link.classList.add('active');

                    // Expand parent collapse if it's a submenu item
                    const parentCollapse = link.closest('.nav-content');
                    if (parentCollapse) {
                        const parentId = parentCollapse.id;
                        const parentToggle = document.querySelector(`[data-bs-target="#${parentId}"]`);

                        if (parentToggle && parentCollapse.classList.contains('collapse')) {
                            // Use Bootstrap 5 collapse API
                            const bsCollapse = new bootstrap.Collapse(parentCollapse, {
                                toggle: false
                            });
                            bsCollapse.show();

                            // Update parent toggle attributes
                            parentToggle.setAttribute('aria-expanded', 'true');
                            parentToggle.classList.remove('collapsed');
                            parentCollapse.classList.add('show');
                        }
                    }
                }
            }
        });

        // Also check route names for more accurate matching
        // Check if any route in the current path matches menu items
        const routePatterns = [
            '/cfb4', '/cfb2mins', '/cfb2minsou', '/cfbsettings', '/cfbsousettings', '/cbfgames',
            '/nfl4', '/nflsettings', '/nflsousettings', '/nflgames',
            '/dashboard', '/nba2mins-admin', '/sousettings', '/cbbsettings', '/cbbsousettings',
            '/nba4', '/mlbsettings', '/blogs',
            '/email-list', '/home-settings', '/email-sender', '/users', '/member-promo-codes',
            '/picks-sales',
            '/bobos', '/twominutes-4d', '/cbb-schedule-builder', '/romper-lobby-marquee-photos', '/insidescore', '/mailbox'
        ];

        routePatterns.forEach(function(pattern) {
            if (currentPath.includes(pattern)) {
                // Find all collapses and check if any contain this pattern
                const allCollapses = document.querySelectorAll('.nav-content');
                allCollapses.forEach(function(collapse) {
                    const linksInCollapse = collapse.querySelectorAll('.nav-link');
                    let shouldExpand = false;

                    linksInCollapse.forEach(function(link) {
                        const href = link.getAttribute('href');
                        if (href && href.includes(pattern)) {
                            shouldExpand = true;
                        }
                    });

                    if (shouldExpand) {
                        const parentId = collapse.id;
                        const parentToggle = document.querySelector(`[data-bs-target="#${parentId}"]`);

                        if (parentToggle && collapse.classList.contains('collapse')) {
                            // Expand the dropdown
                            const bsCollapse = new bootstrap.Collapse(collapse, {
                                toggle: false
                            });
                            bsCollapse.show();

                            // Update parent toggle button
                            parentToggle.setAttribute('aria-expanded', 'true');
                            parentToggle.classList.remove('collapsed');
                            collapse.classList.add('show');

                            // Add active styling to parent toggle
                            parentToggle.classList.add('active');
                        }
                    }
                });
            }
        });
    });
  </script>

  @if(!empty($adminMenu['groups']))
  <script src="{{ asset('js/modules/admin-mega-menu/mega-menu.js') }}?v=1"></script>
  @endif

</body>
</html>
