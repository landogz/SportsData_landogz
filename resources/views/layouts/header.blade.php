<!-- preloader begin -->
<div class="preloader">
    <img src="{{ asset('img/preloader.gif') }}" alt="">
    <span>SPORTS-ODDS LOADING</span>
</div>
<a id="button"></a>
<style>
#button {
  display: inline-block;
  background-color: #FF0913;
  width: 50px;
  height: 50px;
  text-align: center;
  border-radius: 50%;
  position: fixed;
  bottom: 30px;
  right: 30px;
  transition: background-color .3s, 
    opacity .5s, visibility .5s;
  opacity: 0;
  visibility: hidden;
  z-index: 1000;
}
#button::after {
  content: "\f077";
  font-family: FontAwesome;
  font-weight: normal;
  font-style: normal;
  font-size: 2em;
  line-height: 50px;
  color: #fff;
}
#button:hover {
  cursor: pointer;
  background-color: #333;
}
#button:active {
  background-color: #555;
}
#button.show {
  opacity: 1;
  visibility: visible;
}

.blog .single-blog .part-img img {
      width: 100%;
      border-radius: 10px;
      height: unset;
  }
  
  .container {
      max-width: 1400px;
  }
  .breadcrumb-bettix.blog-page {
    background: unset;
}
  .blog.blog-details .blog-sidebar .single-sidebar .tags a {
      color: #ff6000;
  }
  .blog.blog-details .single-blog .part-text p {
      text-align: justify;
  }
  .blog.blog-details .single-blog .part-text p.marked {
      margin: 0px 150px;
  }
  .blog.blog-details .single-blog .part-text p.marked span{
    border: 1px solid black;
  }

  .blog.blog-details .single-blog .part-text strong{
    color: #ff6000;    
    font-weight: 800;
  }
    

  @media only screen and (max-width: 600px) {
      .blog.blog-details .single-blog .part-text p.marked {
      margin: 0px 0px;
      font-size: 13px !important;
  }
  .blog.blog-details .single-blog .part-text p.marked span{    
      padding: 5px 10px !important;
      
      font-size: 13px;
  }
  }
  .category-sidebar .col-xl-5,.category-sidebar .col-xl-7{
      padding: 0px !important;
  }
  .category-sidebar .col-xl-3,.category-sidebar .col-xl-6{
      padding: 0px !important;
  }
  .category-sidebar .row{
      
      align-items: center;
  }
p a{
    color: #ff6000;    
    font-weight: 800;
}
</style>
<!-- preloader end -->
  <!-- @include('layouts.score') -->
<!-- header begin -->
<div class="header">
    <div class="header-top">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-sm-6">
                    <div class="left-area">
                        <ul>
                            <li>
                                <span class="icon">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                                <span class="text">
                                    <span id="date"></span>
                                    <span id="month"></span>
                                    <span id="year"></span>
                                </span>
                            </li>
                            <li>
                                <span class="icon">
                                    <i class="far fa-clock"></i>
                                </span>
                                <span class="text clocks">
                                    <span id="hours"></span>:<span id="minutes"></span>:<span id="seconds"></span>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-sm-6">
                    <div class="right-area">
                        <ul>
                            @if(Auth::check())
                                <li>
                                    <span class="link" style="color: #fff; font-weight: 600; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
                                        Welcome, {{ Auth::user()->name }}
                                    </span>
                                </li>
                                @if(Auth::user()->privilege === 'User')
                                <li>
                                    <a class="link" href="{{ route('member') }}">
                                        Member Center
                                    </a>
                                </li>
                                <li>
                                    <a class="link" href="{{ route('subscriptions') }}">
                                        Subscriptions
                                    </a>
                                </li>
                                @else
                                <li>
                                    <a class="link" href="{{ route('dashboard') }}">
                                        Admin
                                    </a>
                                </li>
                                @endif
                                <li>
                                    <a class="link" href="{{ route('logout') }}" 
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </li>
                            @else
                                {{-- Carry the page being read, the way the lock
                                     icons do. Without it the post-login fallback
                                     decides, and for an admin that fallback is
                                     /dashboard — so signing in from a board sent
                                     you to the admin home instead of back to it. --}}
                                @php $loginBack = urlencode(request()->fullUrl()); @endphp
                                <li>
                                    <a class="link" href="{{ url('login') }}?redirect={{ $loginBack }}">
                                        Login
                                    </a>
                                </li>
                                <li>
                                    <a class="link" href="{{ url('register') }}?redirect={{ $loginBack }}">
                                        Register
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('layouts.navigation')
</div>

<!-- header end -->

<script>
   var btn = $('#button');

$(window).scroll(function() {
  if ($(window).scrollTop() > 300) {
    btn.addClass('show');
  } else {
    btn.removeClass('show');
  }
});

btn.on('click', function(e) {
  e.preventDefault();
  $('html, body').animate({scrollTop:0}, '300');
});

 
</script>