<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NBA2Mins Admin Panel</title>
    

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

  <!-- Template Main CSS File -->
  <link href="{{ asset('rolan/assets/css/style.css') }}" rel="stylesheet">
</head>
<body>

  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-6 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="/" class="logo d-flex align-items-center w-auto">
                  <img src="/img/banner-img-2.png" alt="">
                  <span class="d-none d-lg-block">SportsData Odds</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Create an Account</h5>
                    <p class="text-center small">Enter your personal details to create account</p>
                  </div>

                    <form action="{{ route('store_user') }}" method="post" class="row g-3 needs-validation" >
                        @csrf
                    <div class="col-12">
                      <label for="yourName" class="form-label">Your Name</label>
                      <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"  value="{{ request()->query('email') ?: old('email') }}" required>
                      
                        @if ($errors->has('name'))
                            <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                        @endif
                    </div>

                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Your Email</label>
                      <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                      
                            @if ($errors->has('email'))
                                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                            @endif
                    </div>


                    <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                      
                            @if ($errors->has('password'))
                                <span class="text-danger"></span><div class="invalid-feedback">{{ $errors->first('password') }}</div>
                            @endif
                    </div>

                     <div class="col-12">
                      <label for="yourPassword" class="form-label">Confirm Password</label>
                      <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"  required>
                    </div>

                    <div class="col-12">
                      <div class="form-check">
                        <input class="form-check-input" name="terms" type="checkbox" value="" id="acceptTerms" required>
                        <label class="form-check-label" for="acceptTerms">Receive SportsData Announcements • Promotions • Winning Information</a></label>
                        <div class="invalid-feedback">You must agree before submitting.</div>
                      </div>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Create Account</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
                    </div>
                  </form>

                </div>
              </div>

              <div class="credits">
                Designed by <a href="#">Landogz Web Solutions</a>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->


  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('rolan/assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/quill/quill.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('rolan/assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('rolan/assets/js/main.js') }}"></script>
 
  
</body>
</html>