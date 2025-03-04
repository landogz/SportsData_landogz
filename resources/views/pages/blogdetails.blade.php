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
                    <div class="col-xl-8 col-lg-8">
                        <div class="single-blog">
                            <div class="part-img">
                                <img src="{{ asset('img/blog/blog-1.jpg') }}" alt="">
                                <div class="post-date">
                                    <span class="date">16</span>
                                    <span class="month">Dec</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">How could the Premier League resume?</a>
                                <ul class="meta-info">
                                    <li>
                                        <span class="icon"><i class="far fa-user"></i></span> Posted by <a href="#">Kane Williumson</a>
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-calendar-alt"></i></span> Date : 16 Dec 2020 
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-clock"></i></span> Time : 12:00 Am
                                    </li>
                                </ul>
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi quisquam debitis ipsam obcaecati deserunt nihil? Sed.
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. In cum vitae ex nostrum rem recusandae nobis, similique nulla nemo dolorum debitis vel cupiditate totam deserunt omnis? In natus ratione deleniti!
                                </p>
                                
                                <p class="marked">
                                    <i class="fas fa-quote-left qout"></i>
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nesciunt nihil veritatis nemo voluptatem, reprehenderit culpa quasi. Natus, expedita libero quidem accusamus repellendus sapiente similique sunt quos ad, at unde nobis.
                                </p>

                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis sint esse vel atque asperiores eligendi vero blanditiis, totam eos beatae hic harum commodi quisquam debitis ipsam obcaecati deserunt nihil? Sed.
                                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. In cum vitae ex nostrum rem recusandae nobis, similique nulla nemo dolorum debitis vel cupiditate totam deserunt omnis? In natus ratione deleniti!
                                </p>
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
                    <div class="col-xl-4 col-lg-4">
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
                                            <span class="text">Badminton</span>
                                            <span class="number">(42)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Cricket</span>
                                            <span class="number">(20)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Football</span>
                                            <span class="number">(12)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Golf</span>
                                            <span class="number">(42)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <span class="text">Basketball</span>
                                            <span class="number">(20)</span>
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
                                                <img src="assets/img/popular-news-1.jpg" alt="">
                                            </div>
                                        </div>
                                        <div class="part-text">
                                            <a href="#">How could the Premier League resume?</a>
                                        </div>
                                    </div>
                                    <div class="single-post">
                                        <div>
                                            <div class="part-img">
                                                <img src="assets/img/popular-news-2.jpg" alt="">
                                            </div>
                                        </div>
                                        <div class="part-text">
                                            <a href="#">How could the Premier League resume?</a>
                                        </div>
                                    </div>
                                    <div class="single-post">
                                        <div>
                                            <div class="part-img">
                                                <img src="assets/img/popular-news-3.jpg" alt="">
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