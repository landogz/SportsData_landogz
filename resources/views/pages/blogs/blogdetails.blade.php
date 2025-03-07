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

        <!-- breadcrumb begin -->
        <div class="breadcrumb-bettix blog-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-7">
                        <div class="breadcrumb-content">
                            <h2>Blog Details</h2>
                            <ul>
                                <li>
                                    <a href="{{url('blog')}}">Blog</a>
                                </li>
                                <li>
                                    Blog Details
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!-- blog begin -->
        <div class="blog blog-details">
            <div class="container">
                <div class="row">
                    <div class="col-xl-9 col-lg-9">
                        <div class="single-blog">
                            <div class="part-img">
                                <img src="{{ asset('img/blog/blog-2.jpg') }}" alt="">
                                <div class="post-date">
                                    <span class="date">7</span>
                                    <span class="month">Mar</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">Harnessing That Winning Madness</a>
                                <ul class="meta-info">
                                    <li>
                                        <span class="icon"><i class="far fa-user"></i></span> Posted by <a href="#">Marc Lawrence</a>
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-calendar-alt"></i></span> Date : 7 Mar 2025
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-clock"></i></span> Time : 8:00 AM
                                    </li>
                                </ul>
                                <p>Marching into springtime ignites that frenetic March Madness pace.  The basketball buzz emanates from all corners capturing our attention with an onslaught of media blitz.  More than 350 plus games scheduled over the next five weeks.  So where do we begin?</p>
                                
                                <p>Glad you joined the conversation because that is most likely one of the first questions teams entering the second season [i.e. Conference Tournaments] coming off 3-three ATS losses in a row are pondering.

                                </p>

                                <p>How do these teams find the winning mojo to start anew; the quick answer is their immediate opponent.   You know very well teams in fog are looking outward vs. honing their rhythm.  Sizing up their foe, mitigating their own shortcomings.</p>

                                <p>The response is quite illuminating as perception plays an X-Factor in the results.  Since 2002, teams playing in the Conference Tournaments have gone</p>

                                <p class="marked" style="text-align:center;">
                                    <i class="fas fa-quote-left qout"></i>
                                    27-43 vs. Foes off a Su Dog Win<br> Amazingly, we improve our standing vs. foes off a Su Doggie win when we are entering the game off previous back-to-back Su losses noting those opportunities have cashed 22 of 27 occurrences when playing against [5-22 ATS]. <br> 70-51 vs. Foes off BB Su Wins
                                </p>

                                <p>Peeling back the curtain a little further reveals that these flailing money burners of late bring the hate to the floor when taking down teams off a BB Su Wins especially if the Foe is attempting revenge from a previous encounter.  When our 3-ATS loss squads defeated their upcoming Foe the numbers zoomed to 25-12 from the 70-51 pool.</p>
                                <p>This coming weekend 3|8|25 the University of Elon Phoenix check the boxes qualifying in the 25-12 portion of the formula.    Drexel is taking the floor off back-to-back Su Wins and seething with revenge from a double-digit home loss setback 54-65 earlier in January vs. the visiting Phoenix. 
                                </p>
                                <p>Let's apply this equation and bank on the Phoenix bringing the Fury rising above the posted number and igniting the Winning Madness.</p>
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="part-img">
                                            <img src="assets/img/blog-2.jpg" alt="">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="part-img">
                                            <img src="assets/img/blog-3.jpg" alt="">
                                        </div>
                                    </div>
                                </div>
                                <a href="#" class="share-btn"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="share-btn"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="share-btn"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        
                        <div class="comment-area">
                            <h3 class="title">comments (13)</h3>
                            <div>
                                <div class="single-comment">
                                    <div>
                                        <div class="part-img">
                                            <img src="{{ asset('img/blog/comment-user-1.jpg') }}" alt="">
                                        </div>
                                    </div>
                                    <div class="psrt-text">
                                        <span class="commentor-name">Mary B. Barns</span>
                                        <span class="comment-date">02/05/2020 @ 03:30 am</span>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum a vitae ullam id repellat cum exercitationem deleniti.</p>
                                    </div>
                                    <button class="reply">Reply <i class="fas fa-reply"></i></button>
                                </div>
                                <div class="single-comment reply">
                                    <div>
                                        <div class="part-img">
                                            <img src="{{ asset('img/blog/comment-user-1.jpg') }}" alt="">
                                        </div>
                                    </div>
                                    <div class="psrt-text">
                                        <span class="commentor-name">Glenn Maxwell</span>
                                        <span class="comment-date">02/05/2020 @ 03:30 am</span>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum a vitae ullam id repellat cum exercitationem.</p>
                                    </div>
                                    <button class="reply">Reply <i class="fas fa-reply"></i></button>
                                </div>
                                <div class="single-comment">
                                    <div>
                                        <div class="part-img">
                                            <img src="{{ asset('img/blog/comment-user-1.jpg') }}" alt="">
                                        </div>
                                    </div>
                                    <div class="psrt-text">
                                        <span class="commentor-name">Herminia Rogers</span>
                                        <span class="comment-date">02/05/2020 @ 03:30 am</span>
                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eum a vitae ullam id repellat cum exercitationem deleniti.</p>
                                    </div>
                                    <button class="reply">Reply <i class="fas fa-reply"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="comment-form">
                            <h3 class="title">leave a comment</h3>
                            <form>
                                <input type="text" placeholder="username">
                                <input type="email" placeholder="email">
                                <textarea placeholder="leave your comment..."></textarea>
                                <button>Submit</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3">
                        <div class="blog-sidebar">
                            <div class="single-sidebar">
                                <h4 class="title">Conference Tipoff</h4>
                                <ul class="category-sidebar">
                                    <li>
                                        <a href="#">
                                            <span class="text">Horizon</span>
                                            <span class="number">3/4</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Missouri Valley</span>
                                            <span class="number">3/4</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Sub Belt</span>
                                            <span class="number">3/4</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">West Coast</span>
                                            <span class="number">3/4</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="single-sidebar">
                                <h4 class="title">Popular Topics</h4>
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