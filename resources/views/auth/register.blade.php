<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Primary Meta Tags -->
  <title>Register - SportsData Odds | Create Your Account</title>
  <meta name="title" content="Register - SportsData Odds | Create Your Account">
  <meta name="description" content="Create your free SportsData Odds account to access exclusive sports betting data, real-time odds, statistics, and insights for CFB, NFL, NBA, and more.">
  <meta name="keywords" content="sports data, odds, register, sign up, sports betting, CFB odds, NFL odds, sports statistics, betting data, create account">
  <meta name="author" content="SportsData Odds">
  <meta name="robots" content="noindex, nofollow">
  <link rel="canonical" href="{{ url()->current() }}">

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:title" content="Register - SportsData Odds | Create Your Account">
  <meta property="og:description" content="Create your free SportsData Odds account to access exclusive sports betting data, real-time odds, statistics, and insights.">
  <meta property="og:image" content="{{ asset('img/newsletter-img.png') }}">
  <meta property="og:site_name" content="SportsData Odds">

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image">
  <meta property="twitter:url" content="{{ url()->current() }}">
  <meta property="twitter:title" content="Register - SportsData Odds | Create Your Account">
  <meta property="twitter:description" content="Create your free SportsData Odds account to access exclusive sports betting data, real-time odds, statistics, and insights.">
  <meta property="twitter:image" content="{{ asset('img/newsletter-img.png') }}">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Register - SportsData Odds",
    "description": "Create your free SportsData Odds account to access exclusive sports betting data, real-time odds, statistics, and insights.",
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
          "name": "Register",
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
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
      padding: 20px 0;
    }

    .register-container {
      width: 100%;
      max-width: 550px;
      padding: 20px;
    }

    .register-card {
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .register-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35);
    }

    .register-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      padding: 40px 30px;
      text-align: center;
      color: white;
    }

    .register-header .logo {
      margin-bottom: 20px;
    }

    .register-header .logo img {
      max-width: 150px;
      max-height: 150px;
      height: auto;
      /* filter: brightness(0) invert(1); */
    }

    .logo {
        width: 100%;
    }


    .register-header h1 {
      font-size: 28px;
      font-weight: 600;
      margin: 0;
      margin-bottom: 8px;
    }

    .register-header p {
      font-size: 14px;
      opacity: 0.9;
      margin: 0;
    }

    .register-body {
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
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .input-group-icon:hover {
      color: #667eea;
    }

    .btn-register,
    .btn-register-secondary {
      min-height: 44px;
      min-width: 44px;
    }

    .btn-register {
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

    .btn-register:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
      color: white;
    }

    .btn-register:active {
      transform: translateY(0);
    }

    .form-check {
      margin: 20px 0;
    }

    .form-check-input:checked {
      background-color: #667eea;
      border-color: #667eea;
    }

    .form-check-label {
      font-size: 14px;
      color: #666;
      cursor: pointer;
    }

    .register-footer {
      text-align: center;
      margin-top: 25px;
      padding-top: 25px;
      border-top: 1px solid #e0e0e0;
    }

    .register-footer a {
      color: #667eea;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .register-footer a:hover {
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

    .form-text {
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

    .register-step[hidden] {
      display: none !important;
    }

    .register-code-input {
      letter-spacing: 0.35em;
      text-align: center;
      font-size: 22px;
      font-weight: 600;
      padding-right: 15px;
    }

    .register-locked-email {
      display: block;
      word-break: break-word;
      overflow-wrap: anywhere;
      color: #333;
      font-weight: 600;
      margin-bottom: 12px;
    }

    .btn-register-secondary {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      margin-top: 12px;
      padding: 12px;
      border-radius: 10px;
      border: 2px solid #667eea;
      background: #fff;
      color: #667eea;
      font-weight: 600;
      font-size: 15px;
    }

    .btn-register-secondary:disabled,
    .btn-register:disabled {
      opacity: 0.65;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .register-change-email {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-height: 44px;
      margin-top: 8px;
      padding: 8px 12px;
      border: 0;
      background: transparent;
      color: #667eea;
      font-weight: 500;
    }

    body,
    .register-container,
    .register-card {
      overflow-x: hidden;
    }

    @media (max-width: 576px) {
      .register-container {
        padding: 15px;
      }

      .register-header {
        padding: 30px 20px;
      }

      .register-body {
        padding: 30px 20px;
      }

      .register-header h1 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <div class="register-container">
    <div class="register-card">
      <div class="register-header">
        <div class="logo">
          <a href="{{ route('home') }}" class="d-inline-block" aria-label="SportsData Odds Homepage">
            <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData Odds - Sports Betting Data and Odds Platform" width="150" height="150">
          </a>
        </div>
        <h1>Create Account</h1>
        <p id="registerStepCopy">Verify your email to continue</p>
      </div>

      <div class="register-body">
        <form action="{{ route('store_user') }}" method="post" id="registerForm">
          @csrf
          <input type="hidden" name="redirect" value="{{ request()->query('redirect') }}">
          <input type="hidden" name="email_verification_token" id="emailVerificationToken" value="">

          <div class="register-step" data-register-step="email">
            <div class="mb-3">
              <label for="email" class="form-label">
                <i class="bi bi-envelope me-1"></i>Email Address
              </label>
              <div class="input-group">
                <input type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       id="email"
                       name="email"
                       value="{{ old('email', request('email')) }}"
                       placeholder="Enter your email"
                       autocomplete="email"
                       required>
                <i class="bi bi-envelope input-group-icon"></i>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @endif
              </div>
            </div>

            <button type="button" class="btn btn-register" data-register-action="send">
              Continue
            </button>
          </div>

          <div class="register-step" data-register-step="code" hidden>
            <p class="form-text text-muted mb-2">We sent a 6-digit code to</p>
            <span class="register-locked-email" data-register-email-label></span>

            <div class="mb-3">
              <label for="registerCode" class="form-label">
                <i class="bi bi-shield-lock me-1"></i>Verification code
              </label>
              <input type="text"
                     class="form-control register-code-input"
                     id="registerCode"
                     name="code"
                     inputmode="numeric"
                     autocomplete="one-time-code"
                     maxlength="6"
                     pattern="[0-9]{6}"
                     placeholder="000000">
            </div>

            <button type="button" class="btn btn-register" data-register-action="verify">
              Verify email
            </button>
            <button type="button" class="btn-register-secondary" data-register-action="resend">
              Resend code
            </button>
            <button type="button" class="register-change-email" data-register-action="change-email">
              Change email
            </button>
          </div>

          <div class="register-step" data-register-step="account" hidden>
            <p class="form-text text-muted mb-2">Creating an account for</p>
            <span class="register-locked-email" data-register-email-label></span>

            <div class="mb-3">
              <label for="name" class="form-label">
                <i class="bi bi-person me-1"></i>Full Name
              </label>
              <div class="input-group">
                <input type="text"
                       class="form-control @error('name') is-invalid @enderror"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter your full name"
                       autocomplete="name">
                <i class="bi bi-person input-group-icon"></i>
                @error('name')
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
                       autocomplete="new-password">
                <i class="bi bi-eye input-group-icon" id="passwordToggle" onclick="togglePassword('password', 'passwordToggle')"></i>
                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @endif
              </div>
              <div class="form-text text-muted">
                <i class="bi bi-info-circle me-1"></i>Minimum 8 characters required
              </div>
            </div>

            <div class="mb-3">
              <label for="password_confirmation" class="form-label">
                <i class="bi bi-lock-fill me-1"></i>Confirm Password
              </label>
              <div class="input-group">
                <input type="password"
                       class="form-control"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Confirm your password"
                       autocomplete="new-password">
                <i class="bi bi-eye input-group-icon" id="passwordConfirmationToggle" onclick="togglePassword('password_confirmation', 'passwordConfirmationToggle')"></i>
              </div>
            </div>

            <div class="form-check">
              <input class="form-check-input" name="terms" type="checkbox" value="1" id="acceptTerms">
              <label class="form-check-label" for="acceptTerms">
                Receive SportsData Announcements • Promotions • Winning Information
              </label>
            </div>

            <button type="submit" class="btn btn-register" data-register-action="create">
              <i class="bi bi-person-plus me-2"></i>Create Account
            </button>
            <button type="button" class="register-change-email" data-register-action="change-email">
              Change email
            </button>
          </div>

          <div class="register-footer">
            <p class="mb-2">
              Already have an account?
              <a href="{{ route('login', ['redirect' => request()->query('redirect')]) }}">Log in</a>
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
  <script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    window.registerEmailVerification = {
      csrf: @json(csrf_token()),
      sendUrl: @json(route('api.v1.register.email.send')),
      resendUrl: @json(route('api.v1.register.email.resend')),
      verifyUrl: @json(route('api.v1.register.email.verify')),
      registerUrl: @json(route('api.v1.register.store')),
      loginUrl: @json(route('login', array_filter(['redirect' => request()->query('redirect')])))
    };

    function togglePassword(inputId, iconId) {
      const passwordInput = document.getElementById(inputId);
      const toggleIcon = document.getElementById(iconId);

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
      }
    }
  </script>
  <script src="{{ asset('js/modules/register-email-verification/index.js') }}?v=2"></script>

  @include('partials.google-analytics')
</body>
</html>
