<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Primary Meta Tags -->
  <title>Login - SportsData Odds | Access Your Account</title>
  <meta name="title" content="Login - SportsData Odds | Access Your Account">
  <meta name="description" content="Login to your SportsData Odds account to access exclusive sports betting data, odds, statistics, and insights. Get real-time updates on CFB, NFL, NBA, and more.">
  <meta name="keywords" content="sports data, odds, login, sports betting, CFB odds, NFL odds, sports statistics, betting data, account login">
  <meta name="author" content="SportsData Odds">
  <meta name="robots" content="noindex, nofollow">
  <link rel="canonical" href="{{ url()->current() }}">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:title" content="Login - SportsData Odds | Access Your Account">
  <meta property="og:description" content="Login to your SportsData Odds account to access exclusive sports betting data, odds, statistics, and insights.">
  <meta property="og:image" content="{{ asset('img/newsletter-img.png') }}">
  <meta property="og:site_name" content="SportsData Odds">

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:url" content="{{ url()->current() }}">
  <meta property="twitter:title" content="Login - SportsData Odds | Access Your Account">
  <meta property="twitter:description" content="Login to your SportsData Odds account to access exclusive sports betting data, odds, statistics, and insights.">
  <meta property="twitter:image" content="{{ asset('img/newsletter-img.png') }}">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Login - SportsData Odds",
    "description": "Login to your SportsData Odds account to access exclusive sports betting data, odds, statistics, and insights.",
    "url": "{{ url()->current() }}",
    "inLanguage": "en-US",
    "isPartOf": {
      "@type": "WebSite",
      "name": "SportsData Odds",
      "url": "{{ url('/') }}"
    },
    "breadcrumb": {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "{{ url('/') }}"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Login",
          "item": "{{ url()->current() }}"
        }
      ]
    }
  }
  </script>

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

  <style>
    body {
      /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }

    .login-container {
      width: 100%;
      max-width: 450px;
      padding: 20px;
    }

    .login-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .login-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
    }

    .login-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 40px 30px;
      text-align: center;
      color: white;
    }

    .login-header .logo {
      margin-bottom: 20px;
    }

    .login-header .logo img {
      max-width: 150px;
      max-height: 150px;
      height: auto;
      /* filter: brightness(0) invert(1); */
    }

    .logo {
        width: 100%;
    }


    .login-header h1 {
      font-size: 28px;
      font-weight: 600;
      margin: 0;
      margin-bottom: 8px;
    }

    .login-header p {
      font-size: 14px;
      opacity: 0.9;
      margin: 0;
    }

    .login-body {
      padding: 40px 30px;
    }

    .form-label {
      font-weight: 500;
      color: #333;
      margin-bottom: 8px;
      font-size: 14px;
    }

    .form-control {
      border: 2px solid #e0e0e0;
      border-radius: 10px;
      padding: 12px 15px;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .form-control.is-invalid {
      border-color: #dc3545;
    }

    .input-group {
      position: relative;
    }

    .input-group .form-control {
      padding-right: 45px;
    }

    .input-group-icon {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #999;
      z-index: 10;
    }

    .btn-login {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      border-radius: 10px;
      padding: 14px;
      font-weight: 600;
      font-size: 16px;
      color: white;
      width: 100%;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
      color: white;
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .form-check {
      margin: 20px 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .form-check-input {
      width: 20px !important;
      height: 20px !important;
      margin: 0 !important;
      border: 2px solid #667eea !important;
      border-radius: 4px !important;
      cursor: pointer;
      flex-shrink: 0;
      background-color: #fff;
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      position: relative;
    }

    .form-check-input:checked {
      background-color: #667eea !important;
      border-color: #667eea !important;
    }

    .form-check-input:checked::after {
      content: '✓';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      font-size: 14px;
      font-weight: bold;
    }

    .form-check-input:focus {
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
      outline: none;
    }

    .form-check-label {
      font-size: 15px;
      color: #333;
      font-weight: 500;
      cursor: pointer;
      user-select: none;
    }

    .form-check-label:hover {
      color: #667eea;
    }

    .login-footer {
      text-align: center;
      margin-top: 25px;
      padding-top: 25px;
      border-top: 1px solid #e0e0e0;
    }

    .login-footer a {
      color: #667eea;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .login-footer a:hover {
      color: #764ba2;
      text-decoration: underline;
    }

    .back-to-home {
      display: inline-flex;
      align-items: center;
      color: #666;
      text-decoration: none;
      font-size: 14px;
      margin-top: 15px;
      transition: color 0.3s ease;
    }

    .back-to-home:hover {
      color: #667eea;
    }

    .back-to-home i {
      margin-right: 5px;
    }

    .invalid-feedback {
      display: block;
      font-size: 12px;
      margin-top: 5px;
    }

    .credits {
      text-align: center;
      margin-top: 30px;
      font-size: 12px;
    }

    .credits a {
      text-decoration: none;
    }

    .credits a:hover {
      text-decoration: underline;
    }

    @media (max-width: 576px) {
      .login-container {
        padding: 15px;
      }

      .login-header {
        padding: 30px 20px;
      }

      .login-body {
        padding: 30px 20px;
      }

      .login-header h1 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <div class="logo">
          <a href="{{ route('home') }}" class="d-inline-block" aria-label="SportsData Odds Homepage">
            <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData Odds - Sports Betting Data and Odds Platform" width="150" height="150">
          </a>
        </div>
        <h1>Welcome Back</h1>
        <p>Login to your account to continue</p>
      </div>

      <div class="login-body">
        <form action="{{ route('authenticate') }}" method="post" id="loginForm">
          @csrf
          <input type="hidden" name="redirect" value="{{ request()->query('redirect') }}">

          <div class="mb-3">
            <label for="email" class="form-label">
              <i class="bi bi-envelope me-1"></i>Email Address
            </label>
            <div class="input-group">
              <input type="email" 
                     class="form-control @error('email') is-invalid @enderror" 
                     id="email" 
                     name="email" 
                     value="{{ request()->query('email') ?: old('email') }}" 
                     placeholder="Enter your email"
                     required>
              <i class="bi bi-envelope input-group-icon"></i>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @endif
            </div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">
              <i class="bi bi-lock me-1"></i>Password
            </label>
            <div class="input-group">
              <input type="password" 
                     class="form-control @error('password') is-invalid @enderror" 
                     id="password" 
                     name="password" 
                     placeholder="Enter your password"
                     required>
              <i class="bi bi-lock input-group-icon"></i>
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @endif
            </div>
          </div>

          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
            <label class="form-check-label" for="rememberMe">
              Remember me
            </label>
          </div>

          <button type="submit" class="btn btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login
          </button>

          <div class="login-footer">
            <p class="mb-2">
              Don't have an account? 
              <a href="{{ route('register', ['redirect' => request()->query('redirect')]) }}">Create an account</a>
            </p>
            <a href="{{ route('home') }}" class="back-to-home">
              <i class="bi bi-arrow-left"></i>Go to Homepage
            </a>
          </div>
        </form>
      </div>
    </div>

    <div class="credits">
      Designed by <a href="https://www.facebook.com/landogz" target="_blank">Landogz Web Solutions</a>
    </div>
  </div>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="{{ asset('js/csrf-token-manager.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      @if(session('success'))
      Swal.fire({
        title: 'Success!',
        text: "{{ session('success') }}",
        icon: 'success',
        confirmButtonText: 'OK'
      });
      @endif

      @if(session('error'))
      Swal.fire({
        title: 'Error!',
        text: "{{ session('error') }}",
        icon: 'error',
        confirmButtonText: 'OK'
      });
      @endif

      // Handle form submission with AJAX
      $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        // Show loading
        Swal.fire({
          title: 'Logging in...',
          text: 'Please wait while we authenticate you.',
          allowOutsideClick: false,
          showConfirmButton: false,
          willOpen: () => {
            Swal.showLoading();
          }
        });

        // Get form data
        const formData = {
          email: $('#email').val(),
          password: $('#password').val(),
          remember: $('#rememberMe').is(':checked') ? 'true' : 'false',
          redirect: $('input[name="redirect"]').val(),
          _token: window.csrfTokenManager ? window.csrfTokenManager.getToken() : $('meta[name="csrf-token"]').attr('content')
        };

        // Submit via AJAX
        $.ajax({
          url: $(this).attr('action'),
          type: 'POST',
          data: formData,
          // Say so explicitly. Without this header the server answers with a
          // 302, the XHR follows it, and success() is handed a page of HTML
          // with no redirect in it — see the fallback below.
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          dataType: 'json',
          success: function(response) {
            // Stop token refresh since we're redirecting
            if (window.csrfTokenManager) {
              window.csrfTokenManager.stopTokenRefresh();
            }
            
            // Show success message
            Swal.fire({
              title: 'Login Successful!',
              text: 'Redirecting...',
              icon: 'success',
              timer: 2000,
              showConfirmButton: false
            }).then(() => {
              // Where to land. The server normally says; if its answer came
              // back without one, fall back to the page the lock icon was
              // clicked on, which is already in this form. Never the admin
              // dashboard: this form is reached from public pages, and most
              // people filling it in cannot open /dashboard at all.
              var target = (response && response.redirect)
                || $('input[name="redirect"]').val()
                || '/';
              window.location.href = target;
            });
          },
          error: function(xhr) {
            let errorMessage = 'Login failed. Please try again.';
            
            if (xhr.status === 419) {
              // CSRF token expired
              errorMessage = 'Session expired. Please refresh the page and try again.';
              if (window.csrfTokenManager) {
                window.csrfTokenManager.forceRefresh();
              }
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
              errorMessage = xhr.responseJSON.message;
            } else if (xhr.responseJSON && xhr.responseJSON.errors) {
              const errors = xhr.responseJSON.errors;
              if (errors.email) {
                errorMessage = errors.email[0];
              } else if (errors.password) {
                errorMessage = errors.password[0];
              }
            }
            
            Swal.fire({
              title: 'Login Failed',
              text: errorMessage,
              icon: 'error',
              confirmButtonText: 'OK'
            });
          }
        });
      });
    });

    // Function to get URL parameters
    function getURLParam(paramName) {
      const urlParams = new URLSearchParams(window.location.search);
      return urlParams.get(paramName);
    }

    // Set the email input value if the "email" parameter is present in the URL
    document.addEventListener('DOMContentLoaded', function () {
      const emailField = document.getElementById('email');
      const emailParam = getURLParam('email');

      if (emailParam) {
        emailField.value = emailParam;
      }
    });
  </script>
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

  @include('partials.google-analytics')
</body>
</html>
