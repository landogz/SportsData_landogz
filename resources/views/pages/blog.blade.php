@extends('layouts.default')
@section('content')

  <!-- responsive -->
  <link rel="stylesheet" href="assets/css/responsive.css">
  <link rel="stylesheet" href="assets/css/blog-responsive.css">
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
                                        <img src="{{ asset('img/blog/blog-2.jpg') }}" alt="">
                                        <a href="{{url('blogdetails')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">7</span>
                                            <span class="month">Mar</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails')}}" class="title">Harnessing The Winning Madness</a>
                                        <p>Marching into springtime ignites that frenetic March Madness pace.  The basketball buzz emanates from all corners capturing our attention with an onslaught of media blitz.  More than 350 plus games scheduled over the next five weeks.  So where do we begin?</p>
                                        <a href="{{url('blogdetails')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 minutes</span>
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
                                        <a href="{{url('blogdetails1')}}" class="title">Join Us On The Magic Money Bus</a>
                                        <p>The SDXperts Marquee features a collection of the most sizzling SDXperts coupled with the most intriguing matchups.  Take comfort in knowing all selections highlighted are unopposed offerings.  Additionally, there are three other qualifications all SDXperts must satisfy to...</p>
                                        <a href="{{url('blogdetails1')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 minutes</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-3.jpg') }}" alt="">
                                        <a href="{{url('blogdetails2')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">26</span>
                                            <span class="month">JAn</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails2')}}" class="title">4-Point Offers Unique Approach</a>
                                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi.</p>
                                        <a href="{{url('blogdetails2')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 minutes</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-5.jpg') }}" alt="">
                                        <a href="{{url('blogdetails3')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">26</span>
                                            <span class="month">JAn</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="{{url('blogdetails3')}}" class="title">12 Days of X-mas Extended</a>
                                        <p>The College basketball season is delivering extra special gifts this late into the season. The Daily 2-Minutes reports are sizzling 51-36 [ 59% | +11.5 Benjy's] past 12 days.</p>
                                        <a href="{{url('blogdetails3')}}" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                        <span class="text">Reading Time less than 2 minutes</span>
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
                            <div class="single-sidebar">
                                <h4 class="title">Conference Tipoff</h4>
                                <ul class="category-sidebar">
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/wcc.jpeg') }}" alt="" style="width: 50px;height: 50px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">West Coast</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3 | 6</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/valley.jpeg') }}" alt="" style="width: 50px;height: 50px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                    <span class="text">Missouri Valley</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3 | 6</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/caa.jpeg') }}" alt="" style="width: 50px;height: 50px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">Coastal Athletic</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3 | 7</span>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="row" style="margin: 10px 0px;">
                                            <div class="col-xl-3 col-lg-3">
                                                <img src="{{ asset('img/blog/Tipoff/aac.jpeg') }}" alt="" style="width: 50px;height: 50px;">
                                            </div>
                                            <div class="col-xl-6 col-lg-6">
                                                <span class="text">Atlantic Coast</span>
                                            </div>
                                            <div class="col-xl-3 col-lg-3">
                                                <span class="number">3 | 11</span>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="single-sidebar">
                                <h4 class="title">Popular SDXperts</h4>
                                <div class="popular-news">
                                    <div class="single-post">
                                        <div>
                                            <div class="part-img">
                                                <img src="{{ asset('img/blog/popular-news-1.jpg') }}" alt="">
                                            </div>
                                        </div>
                                        <div class="part-text">
                                            <a href="#">How could the Premier League resume?</a>
                                        </div>
                                    </div>
                                    <div class="single-post">
                                        <div>
                                            <div class="part-img">
                                                <img src="{{ asset('img/blog/popular-news-1.jpg') }}" alt="">
                                            </div>
                                        </div>
                                        <div class="part-text">
                                            <a href="#">How could the Premier League resume?</a>
                                        </div>
                                    </div>
                                    <div class="single-post">
                                        <div>
                                            <div class="part-img">
                                                <img src="{{ asset('img/blog/popular-news-1.jpg') }}" alt="">
                                            </div>
                                        </div>
                                        <div class="part-text">
                                            <a href="#">How could the Premier League resume?</a>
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

@endsection