<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>SD Odds | Dashboard</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="rolan/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="rolan/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="rolan/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="rolan/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="rolan/dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="rolan/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="rolan/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="rolan/plugins/summernote/summernote-bs4.min.css">

    <!-- <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' /> -->
   <link rel='stylesheet'
    href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css' />
  <!-- DataTables -->
  <link rel="stylesheet" href="rolan/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="rolan/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="rolan/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="rolan/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="/img/newsletter-img.png" alt="SD Odds Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">SD Odds</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="/img/newsletter-img.png" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
        </div>
      </div>
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

          <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                NBA2Mins
              </p>
            </a>
          </li>
           <li class="nav-item">
            <a href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();" class="nav-link">
                            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                @csrf
                            </form>
                    <i class="bi bi-box-arrow-left"></i>

              <p>
                Logout
              </p>
            </a>
          </li>

         
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
           @yield('content')
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2023-2024 <a href="#">Rolan Designs</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
    </div>
  </footer>

</div>


<script src="/rolan/plugins/jquery/jquery.min.js"></script>
<script src="rolan/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="rolan/plugins/jquery-ui/jquery-ui.min.js"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>

<!-- DataTables  & Plugins -->
<script src="rolan/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="rolan/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="rolan/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="rolan/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="rolan/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="rolan/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="rolan/plugins/jszip/jszip.min.js"></script>
<script src="rolan/plugins/pdfmake/pdfmake.min.js"></script>
<script src="rolan/plugins/pdfmake/vfs_fonts.js"></script>
<script src="rolan/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="rolan/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="rolan/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>


<script src="rolan/plugins/chart.js/Chart.min.js"></script>
<script src="rolan/plugins/sparklines/sparkline.js"></script>
<script src="rolan/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="rolan/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<script src="rolan/plugins/jquery-knob/jquery.knob.min.js"></script>
<script src="rolan/plugins/moment/moment.min.js"></script>
<script src="rolan/plugins/daterangepicker/daterangepicker.js"></script>
<script src="rolan/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="rolan/plugins/summernote/summernote-bs4.min.js"></script>
<script src="rolan/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="rolan/dist/js/adminlte.js"></script>
<!-- <script src="rolan/dist/js/demo.js"></script> -->
<script src="rolan/dist/js/pages/dashboard.js"></script>

</body>
</html>
