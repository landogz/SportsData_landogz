<!DOCTYPE html>
<html lang="zxx">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <script src="{{ asset('js/csrf-token-manager.js') }}"></script>
        <title>@yield('seo_title', 'SPORTSDATA ODDS')</title>
         <!-- Meta Description -->
         <meta name="description" content="@yield('seo_desc', 'A Winning Experience Is The Result Of Effective Execution. The Endeavor Starts With Exclusive SportsData.com Insights … Every Edge Imaginable!')">
         @stack('seo')

         {{-- Styles a partial needs exactly once per page, hoisted out of the
              body. A partial included per card must not keep its stylesheet
              inside the first card it happens to render into: the live board
              replaces a card's innerHTML wholesale, and a <style> element that
              goes with it takes its rules for every other card down too. --}}
         @stack('gt-head')

         <!-- Open Graph Meta Tags for Facebook/LinkedIn -->
         <meta property="og:title" content="SPORTSDATA ODDS">
         <meta property="og:description" content="A Winning Experience Is The Result Of Effective Execution. The Endeavor Starts With Exclusive SportsData.com Insights … Every Edge Imaginable!">
         <meta property="og:image" content="{{ asset('img/SportsData_NFL.png') }}">
         <meta property="og:url" content="{{ url()->current() }}">
         <meta property="og:type" content="website">
         
         <!-- Twitter Card Meta Tags for Twitter -->
         <meta name="twitter:card" content="summary_large_image">
         <meta name="twitter:title" content="SPORTSDATA ODDS">
         <meta name="twitter:description" content="A Winning Experience Is The Result Of Effective Execution. The Endeavor Starts With Exclusive SportsData.com Insights … Every Edge Imaginable!">
         <meta name="twitter:image" content="{{ asset('img/SportsData_NFL.png') }}">
         <meta name="twitter:url" content="{{ url()->current() }}">



        <!-- favicon -->
        <link rel="shortcut icon" href="{{ asset('img/SportsData.png') }}" type="image/x-icon">
        <!-- normalize.css -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css" integrity="sha512-NhSC1YmyruXifcj/KFRWoC561YpHpc5Jtzgvbuzx5VozKpWvQ+4nXhPdFgmx8xqexRcpAglTj9sIBWINXa8x5w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- bootstrap -->
        <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
        <!-- fontawesome icon  -->
        <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.css" integrity="sha512-+ouAqATs1y4kpPMCHfKHVJwf308zo+tC9dlEYK9rKe7kiP35NiP+Oi35rCFnc16zdvk9aBkDUtEO3tIPl0xN5w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <!-- flaticon css -->
        <link rel="stylesheet" href="{{ asset('fonts/flaticon.css') }}">
        <!-- animate.css -->
        <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
        <!-- Owl Carousel -->
        <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
        <!-- magnific popup -->
        <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ asset('css/odometer.min.css') }}">
        <!-- stylesheet -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        
        <!-- responsive -->
        <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
        {{-- loader --}}
        <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
        
        <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.2.1/dist/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous"> -->
        <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css"> -->

          <!-- Swiper CSS -->
        <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

        <!-- nfltouchdown page stylesheet -->
        {{-- ?v=<mtime> so edits to this file reach browsers instead of sitting behind
     a cached copy. Updates automatically whenever the file changes. --}}
<link rel="stylesheet" href="{{ asset('css/nfltouchdown2.css') }}?v={{ @filemtime(public_path('css/nfltouchdown2.css')) ?: 1 }}">
        <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    </head>

  <style>

    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}
.container-slider {
  height: 100%;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  /* background-color: #e3f2fd; */
}
.testimonial {
  position: relative;
  max-width: 900px;
  width: 100%;
  padding: 50px 0;
  overflow: hidden;
}
.testimonial .image {
  height: 170px;
  width: 170px;
  object-fit: cover;
  border-radius: 50%;
}
.testimonial .slide {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  row-gap: 30px;
  height: 100%;
  width: 100%;
}
.slide p {
  text-align: center;
  padding: 0 160px;
  font-size: 14px;
  font-weight: 400;
  color: #333;
}
.slide .quote-icon {
  font-size: 30px;
  color: #4070f4;
}
.slide .details {
  display: flex;
  flex-direction: column;
  align-items: center;
}
.details .name {
  font-size: 14px;
  font-weight: 600;
  color: #333;
}
.details .job {
  font-size: 12px;
  font-weight: 400;
  color: #333;
}
/* swiper button css */
.nav-btn {
  height: 40px;
  width: 40px;
  border-radius: 50%;
  transform: translateY(30px);
  background-color: rgba(0, 0, 0, 0.1);
  transition: 0.2s;
}
.nav-btn:hover {
  background-color: rgba(0, 0, 0, 0.2);
}
.nav-btn::after,
.nav-btn::before {
  font-size: 20px;
  color: #fff;
}
.swiper-pagination-bullet {
  background-color: rgba(0, 0, 0, 0.8);
}
.swiper-pagination-bullet-active {
  background-color: #4070f4;
}
@media screen and (max-width: 768px) {
  .slide p {
    padding: 0 20px;
  }
  .nav-btn {
    display: none;
  }
}
  </style>

    <body>
        @include('layouts.header')
        @yield('content')
        @include('layouts.footer')
        <!-- jquery -->
        <!-- <script src="assets/js/jquery.js"></script> -->
        {{-- <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script> --}}
        {{-- Bootstrap is loaded once, from the CDN further down (4.2.1, with
             Popper before it). The local copy that used to sit here was 4.1.3
             and loaded before Popper, so it initialised without its dependency
             and was then overwritten by the CDN copy anyway - 50 KB fetched,
             parsed and executed on every page for no effect. --}}
        <!-- owl carousel -->
        <script src="{{ asset('js/owl.carousel.js') }}"></script>
        <!-- magnific popup -->
        <script src="{{ asset('js/jquery.magnific-popup.js') }}"></script>
        <!-- filterizr js -->
        <script src="{{ asset('js/jquery.filterizr.min.js') }}"></script>
        <!-- wow js-->
        <script src="{{ asset('js/wow.min.js') }}"></script>
        <!-- clock js -->
        <script src="{{ asset('js/clock.min.js') }}"></script>
        <script src="{{ asset('js/jquery.appear.min.js') }}"></script>
        <script src="{{ asset('js/odometer.min.js') }}"></script>
        {{-- <script src="{{ asset('js/oddometer-active.js') }}"></script> --}}
        <!-- main -->
        <script src="{{ asset('js/main.js') }}"></script>
        <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script> -->
        {{-- <script src="{{ asset('js/jquery-3.6.0.slim.min.js') }}"></script> --}}
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.6/dist/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.2.1/dist/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
        <!-- <script type="text/javascript">
        $(document).ready(function($) {
          $('.card-slider').slick({
            dots: true,
            infinite: true,
            speed: 500,
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: false,
            autoplaySpeed: 2000,
            arrows: true,
            responsive: [{
              breakpoint: 600,
              settings: {
                slidesToShow: 2,
                slidesToScroll: 1
              }
            },
            {
              breakpoint: 400,
              settings: {
                  arrows: false,
                  slidesToShow: 1,
                  slidesToScroll: 1
              }
            }]
        });
    });
    </script> -->

     <!-- Swiper JS -->
  
<script src="https://apps.elfsight.com/p/platform.js" defer=""></script><script type="module">
    import Swiper from 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.esm.browser.min.js'
       var swiper = new Swiper(".mySwiper", {
  slidesPerView: 1,
  grabCursor: true,
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  autoplay: {
    delay: 5000, // Set the delay time in milliseconds
    disableOnInteraction: false, // Prevent the autoplay when user interacts with the swiper
  },
});
    </script><script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
{{--     <script src="js/swiper-bundle.min.js"></script>
    <script src="js/script.js"></script> --}}

    <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-Y0R4PNSYS3"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-Y0R4PNSYS3');

    setTimeout(function() {
      gtag('event', 'member_high_duration', {
        'engagement_time_seconds': 300
      });
    }, 300000);

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
  </script>

  @yield('pagescript')

  </body>
</html>