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
                            <li>
                                <a class="link" href="{{url('login')}}">
                                    Login
                                </a>
                            </li>
                            <li>
                                <a class="link" href="{{url('register')}}">
                                    Register
                                </a>
                            </li>
                        </ul>
                        {{-- <ul>
                          @if(Auth::check())
                              @php
                                $user = auth()->user();
                                $dashboardUrl = $user && $user->privilege == 'User' ? url('member') : url('dashboard');
                              @endphp
                              <li>
                                  <a class="link" href="{{ $dashboardUrl }}">
                                      Go to Dashboard
                                  </a>
                              </li>
                          @else
                              <li>
                                  <a class="link" href="{{ url('login') }}">
                                      Login
                                  </a>
                              </li>
                              <li>
                                  <a class="link" href="{{ url('register') }}">
                                      Register
                                  </a>
                              </li>
                          @endif
                      </ul> --}}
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