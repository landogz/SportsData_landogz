@extends('layouts.default')
@section('content')

  <!-- responsive -->
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/blog-responsive.css">
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
<style>
    .blog .single-blog .part-img img {
    width: 100%;
    border-radius: 10px;
    height: unset;
}
.container {
    max-width: 1450px;
}
.blog.blog-details .blog-sidebar .single-sidebar .tags a {
    color: #ff6000;
}
.blog .single-blog .part-text a.title {
    font-weight: 600;
    color: #1c1c1c;
    font-size: 25px !important;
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
.blog.blog-details .single-blog .part-text p {
    text-align: justify;
}
.breadcrumb-bettix.blog-page {
     background: unset;
}
.breadcrumb-bettix {
     background: unset;
}
</style>
<div class="breadcrumb-bettix blog-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2>Blog</h2>
                    <ul>
                        <li>
                            <a href="{{url('home')}}">Home</a>
                        </li>
                        <li>
                            Blog
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


        <!-- blog begin -->
        <div class="blog blog-details">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-9">
                        <div class="row"  style="row-gap: 33px !important;">
                            
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-7.jpg') }}" alt="">
                                        <a href="{{url('blogdetails7')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">24</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails7')}}" class="title">Are We There Yet</a>
                                        <p>How Much Longer Chuck ... Man, But I’m Tired ... Cannot Wait to get Back Home and Relax ... are just a few of the anxious thoughts of weary NBA travelers navigating the commotion of road games...</p>
                                        <a href="{{url('blogdetails7')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-10.jpg') }}" alt="">
                                        <a href="{{url('blogdetails10')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">22</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails10')}}" class="title">Blinded By Fury … Fork It</a>
                                        <p>Come this Sunday, the NBA will enter the final three-week stretch run towards the end of the regular season culminating on Sunday April 13th.  Half the league is playing for the next season while the others ...</p>
                                        <a href="{{url('blogdetails10')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-9.jpg') }}" alt="">
                                        <a href="{{url('blogdetails9')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">19</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails9')}}" class="title">Bettor Than Flipping A Coin</a>
                                        <p>C’mon there must be something better than flipping a coin when it comes to the March Madness brackets. Whether you are a college basketball fanatic or casual fan flowing with the frenzy of the fast pace bracket...</p>
                                        <a href="{{url('blogdetails9')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-8.jpg') }}" alt="">
                                        <a href="{{url('blogdetails8')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">19</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails8')}}" class="title">Rallying 2x2 For The Win</a>
                                        <p>Of the few mind-boggling feelings that stimulates memorable experiences ‘winning’ is certainly in the top 3 for many. For we strive to win in most aspects of our lives including the daily commute...</p>
                                        <a href="{{url('blogdetails8')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-5.jpg') }}" alt="">
                                        <a href="{{url('blogdetails5')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">10</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails5')}}" class="title">Wearing The Magic Dancin Shoes</a>
                                        <p>The mystic of March Madness looms in the air nearing tipoff and we reminisce the glory of Cinderella’s past.  George Mason of 2006 comes to mind and the emergence of Stephen Curry’s Davidson dazzling Kansas in the Elite 8. </p>
                                        <a href="{{url('blogdetails5')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-6.jpg') }}" alt="">
                                        <a href="{{url('blogdetails6')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">10</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails6')}}" class="title">The Joy Of Unexpected Suprises</a>
                                        <p>Unexpected surprises are simply some of the best experiences. The 2-minute reports were conceived to identify when teams exceed expectations. The process exhausts a series of over 900 unique permutations...</p>
                                        <a href="{{url('blogdetails6')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-2.jpg') }}" alt="">
                                        <a href="{{url('blogdetails')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">7</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails')}}" class="title">Harnessing The Winning Madness</a>
                                        <p>Marching into springtime ignites that frenetic March Madness pace.  The basketball buzz emanates from all corners capturing our attention with an onslaught of media blitz.  More than 350 plus games... </p>
                                        <a href="{{url('blogdetails')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-1.jpg') }}" alt="">
                                        <a href="{{url('blogdetails1')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">7</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails1')}}" class="title">The Roundball Money Bus Rolls On</a>
                                        <p>The SDXperts Marquee features a collection of the most sizzling SDXperts coupled with the most intriguing matchups.  Take comfort in knowing all selections highlighted are unopposed offerings.  Additionally, there are three other qualifications all SDXperts must satisfy to...</p>
                                        <a href="{{url('blogdetails1')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/12 Days of X-mas Extended.jpg') }}" alt="">
                                        <a href="{{url('blogdetails2')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">3</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails3')}}" class="title">12 Days of X-mas Extended</a>
                                        <p>The CBB hoops season has been nothing short of a yellow brick road day-by-day 2 x 2 on the way to the Magic $ATM. Simply a dynamite run the 2-minute daily reports yielded over past 12 days plus feels like unwrapping X-mas presents for Easter;...</p>
                                        <a href="{{url('blogdetails3')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 mins</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-3.jpg') }}" alt="">
                                        <a href="{{url('blogdetails3')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">3</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails3')}}" class="title">4-Point Offers Unique Approach</a>
                                        <p>One of my first and favorite childhood games I had the most fun playing was 4-Square. Such a simple game requiring only one ball that starts with two bounces at your choice of three other people inside of four squares...
                                        </p>
                                        <a href="{{url('blogdetails3')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 4 mins</span>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-6.jpg') }}" alt="">
                                        <a href="{{url('blogdetails')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">26</span>
                                            <span class="month">JAn</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="#" class="title">When coronavirus stops your league</a>
                                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi quisquam debitis ipsam obcaecati deserunt nihil? Sed.</p>
                                        <a href="#" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-4.jpg') }}" alt="">
                                        <a href="{{url('blogdetails')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">26</span>
                                            <span class="month">JAn</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="#" class="title">When coronavirus stops your league</a>
                                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi quisquam debitis ipsam obcaecati deserunt nihil? Sed.</p>
                                        <a href="#" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3">
                        <div class="blog-sidebar">
                            {{-- <div class="single-sidebar">
                                <h4 class="title">Conference Tipoff</h4>
                                <ul class="category-sidebar">
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/american.jpg') }}" alt="" style="width: 50px;height: 50px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">American</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3/12</span>
                                            </div>
                                        </div>
                                    </li><br>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/bigeast.jpg') }}" alt="" style="width: 50px;height: 30px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                    <span class="text">Big East</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3/12</span>
                                            </div>
                                        </div>
                                    </li><br>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/big.jpg') }}" alt="" style="width: 50px;height: 30px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">Big Ten</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3/12</span>
                                            </div>
                                        </div>
                                    </li><br>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/sec.jpg') }}" alt="" style="width: 50px;height: 50px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">SEC</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3/12</span>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div> --}}
                            
                            @include('pages.blogs.first_sidebar')
                            <div class="single-sidebar">
                                <h4 class="title">Yesterday Winners</h4>
                                    <div class="authority bettor-ranking" style="display: block;padding: 0px 0 !important;margin-top:20px;">
                                       
                                        <div class="container ran-cont">
                                            <div class="tab-content" id="rank-tabContent">
                                                <div class="tab-pane fade show active" id="rank-all" role="tabpanel" aria-labelledby="rank-all-tab">
                                                    <div class="all-members">
                                                            <div id="capper-container"  class="row g-lg-0 g-5" style="justify-content:center; margin-top: 28px;">
                                                                <!-- Dynamically populated capper data will go here -->
                                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <div class="single-sidebar">
                                <h4 class="title">Important Links</h4>
                                <div class="tags">
                                    <a href="#">CFB Playoffs</a>
                                    <a href="#">NFL Touchdown</a>
                                    <a href="#">Results Center</a>
                                    <a href="#">All Time</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- blog end -->
        
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/jquery-3.6.0.min.js"></script>
<script>
    
	$(document).ready(function() {

// Make the AJAX request to the API
$.ajax({
    url: 'fetchData_yesterday',
    type: 'GET',
    dataType: 'json',
    success: function(response) {
        if (response.length > 0) {
            // Shuffle the array to randomize selection
            let shuffled = response.sort(() => 0.5 - Math.random());
            
            // Pick the first 3 items
            let selectedItems = shuffled.slice(0, 3);

            // Process and display only the selected items
            $.each(selectedItems, function(index, item) {
                var htmlContent = `
                   <div class="single-authority-member" style="margin-top:40px;">
                            <div class="part-pic">
                                <a href="https://www.picksite.com/picks?ECAPPER_ID=${item.ecapper_id}"><img class="${item.ecapper_id}" src="https://www.playbooksports.com${item.photo_lrg}" alt=""></a>
                            </div>
                            <div class="part-info" style="margin-left: auto;margin-right: auto;">
                                <span class="member-name">${item.ecapper_name}</span>
                                <span class="member-designation">
                                    <span class="winning-number">${item.total_record}<br>${item.total_record_10}</span>
                                </span>
                            </div>
                        </div>
                `;
                $('#capper-container').append(htmlContent);
            });
        }
    },
    error: function(xhr, status, error) {
        console.error('AJAX request failed:', error);
    }
});


});
</script>
@endsection