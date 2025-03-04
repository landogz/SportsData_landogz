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
    max-width: 1400px;
}
.blog.blog-details .blog-sidebar .single-sidebar .tags a {
    color: #ff6000;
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
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-1.jpg') }}" alt="">
                                        <a href="{{url('blogdetails')}}"><i class="far fa-eye"></i></a>
                                        <div class="post-date">
                                            <span class="date">16</span>
                                            <span class="month">Dec</span>
                                        </div>
                                    </div>
                                    <div class="part-text">
                                        <a href="#" class="title">How could the Premier League resume?</a>
                                        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi quisquam debitis ipsam obcaecati deserunt nihil? Sed.</p>
                                        <a href="#" class="share-btn"><i class="fas fa-share-alt"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-blog">
                                    <div class="part-img">
                                        <img src="{{ asset('img/blog/blog-2.jpg') }}" alt="">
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
                                        <img src="{{ asset('img/blog/blog-3.jpg') }}" alt="">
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
                                        <img src="{{ asset('img/blog/blog-5.jpg') }}" alt="">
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
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3">
                        <div class="blog-sidebar">
                            <div class="single-sidebar">
                                <h4 class="title">Category</h4>
                                <ul class="category-sidebar">
                                    <li>
                                        <a href="#">
                                            <span class="text">Football</span>
                                            <span class="number">(12)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Basketball</span>
                                            <span class="number">(20)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Baseball</span>
                                            <span class="number">(42)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Ice Hockey</span>
                                            <span class="number">(20)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">FIFA</span>
                                            <span class="number">(12)</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="single-sidebar">
                                <h4 class="title">Popular Post</h4>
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
                                <h4 class="title">Tags</h4>
                                <div class="tags">
                                    <a href="#">Football</a>
                                    <a href="#">Badminton</a>
                                    <a href="#">Cricket</a>
                                    <a href="#">Betting</a>
                                    <a href="#">Cycling</a>
                                    <a href="#">Golf</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- blog end -->

@endsection