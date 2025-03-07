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
.category-sidebar .col-xl-5,.category-sidebar .col-xl-7{
    padding: 0px !important;
}
.category-sidebar .col-xl-3,.category-sidebar .col-xl-6{
    padding: 0px !important;
}
.category-sidebar .row{
    
    align-items: center;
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
                                <img src="{{ asset('img/blog/blog-1.jpg') }}" alt="">
                                <div class="post-date">
                                    <span class="date">7</span>
                                    <span class="month">Mar</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">Join Us On The Magic Money Bus</a>
                                <ul class="meta-info">
                                    <li>
                                        <span class="icon"><i class="far fa-user"></i></span> Posted by <a href="#">Marc Lawrence</a>
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-calendar-alt"></i></span> Date : 7 Mar 2025
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-clock"></i></span> Time : 10:00 AM
                                    </li>
                                </ul>
                                <p>The SDXperts Marquee features a collection of the most sizzling SDXperts coupled with the most intriguing matchups.  Take comfort in knowing all selections highlighted are unopposed offerings.  Additionally, there are three other qualifications all SDXperts must satisfy to appear on the main stage.  Make the Marquee your Daily spotlight.  Click to view the Magic Marquee metrics</p>
                                
                                <p>Glad you joined the conversation because that is most likely one of the first questions teams entering the second season [i.e. Conference Tournaments] coming off 3-three ATS losses in a row are pondering.

                                </p>

                                <p>How do these teams find the winning mojo to start anew; the quick answer is their immediate opponent.   You know very well teams in fog are looking outward vs. honing their rhythm.  Sizing up their foe, mitigating their own shortcomings.</p>

                                <p>The response is quite illuminating as perception plays an X-Factor in the results.  Since 2002, teams playing in the Conference Tournaments have gone</p>

                                <p class="marked" style="text-align:center;">
                                    <i class="fas fa-quote-left qout"></i>
                                    27-43 vs. Foes off a Su Dog Win<br> 70-51 vs. Foes off BB Su Wins
                                </p>

                                <p>Amazingly, we improve our standing vs. foes off a Doggie win when we are entering the game off previous back-to-back Su losses as those opportunities have cashed 22 of 27 occurrences [22-5 ATS].</p>
                                <p>On the flip side of that assessment, these flailing money burners of late bring the hate to the floor when taking down teams off a BB Su Wins especially if the Foe is attempting revenge from a previous encounter.  When our 3-ATS loss squads defeated their upcoming Foe the numbers zoomed to 25-12. 
                                </p>
                                <p>This coming Friday 3|8|25 the University of Elon Phoenix check all the boxes qualifying in the 25-12 portion of the formula.    Let's apply this equation and look for the Phoenix to find the Fury rising above the posted number and ignite this Winning Madness.</p>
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
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi quisquam debitis ipsam obcaecati deserunt nihil? Sed.
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. In cum vitae ex nostrum rem recusandae nobis, similique nulla nemo dolorum debitis vel cupiditate totam deserunt omnis? In natus ratione deleniti!
                                </p>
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