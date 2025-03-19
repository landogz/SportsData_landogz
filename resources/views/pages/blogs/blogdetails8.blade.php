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
      max-width: 1400px;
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
}

</style>

        <!-- breadcrumb begin -->
        <div class="breadcrumb-bettix blog-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-7">
                        <div class="breadcrumb-content">
                            <h2>THE DETAILS</h2>
                            <ul>
                                <li>
                                    <a href="{{url('blog')}}">Blog</a>
                                </li>
                                <li>
                                    THE DETAILS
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
                        <div class="single-blog" style="padding: 35px;">
                            <div class="part-img">
                                <img src="{{ asset('img/blog/blog-8.jpg') }}" alt="">
                                <div class="post-date">
                                    <span class="date">19</span>
                                    <span class="month">Mar</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">Rallying For The Win 2 x 2</a>
                                <ul class="meta-info">
                                    <li>
                                        <span class="icon"><i class="far fa-user"></i></span> Posted by <a href="#">Marc Lawrence Jr</a>
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-calendar-alt"></i></span> Date : 19 Mar 2025
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-clock"></i></span> Time : 9:00 AM
                                    </li>
                                </ul>
                                
                                <p>Of the few mind-boggling feelings that stimulates memorable experiences ‘winning’ is certainly in the top 3 for many.  For we strive to win in most aspects of our lives including the daily commute, our jobs while rooting our children’s achievements.                                </p>
                                
                                <p>Achieving an Auto-Bid to the Big Dance is no small feat in itself and cherished above all for the fact that the entry was earned via a W rather awarded by a subjective committee at the defeat of others downfall.  </p>

                                <p>This year’s version of the Dance includes 36 teams [ playing off Su Loss ] wishing they punched a winning ticket.</p>
                                <p>Rallying off the Win is where we find teams exciting to carry that momentum into the opening round.  Especially when their ticket was forged from adversity of winning a close game [ by a Bucket or less ]. </p>
                                <p>The intense win electrifies the teams with enthusiasm evidenced by this emotion carried into the tourney by the fact that since 2000</p>

                                 <p class="marked" style="text-align:center;font-size: 25px;font-weight: 700;margin-bottom:30px;">
                                    <i class="fas fa-quote-left qout"></i>
                                    <span style="background-color: white;color: black;padding: 15px 10px;font-size: 22px;border: 0px solid black; flex-wrap: nowrap;  display: flex;    justify-content: center;">Tourney Dogs +2 or more off a<br>Su Win of 2 or less are 27-7 $ATS
                                        </span>
                                </p>

                                <p>Fortunately we do not need to scour the matchups searching for this Mighty Dog because we already know that the 2025 edition of Underdog play is powered by the <strong>Zips of Akron</strong>.  Yes they overcame a hard fought battle vs. Miami Oh in the Mac Conference Title game last Saturday.</p>
                                <p>We take comfort in knowing the Zips are battle tested inside this Mighty Magic Doggie move as they stand 1-1 $ATS having lost their last opportunity to the fierce foe from the Big East in Creighton.  </p>
                                <p>The Blue Jays struggle as a doggies having been grounded in 2 of their last 10 flights [ <strong>2-8 $ATS</strong> ] while they are formidable NCAA Tourney favorites owning a 7-2 $ATS ledger L9 and they flattened Akron in the role as a favorite last year.</p>
                                <p>This year Akron rumbles with Arizona who is coming off a Su Loss yet will feel far superior to this Mid Major Mac Conference tourney wanna-be Zips club.  Arizona slept walk thru the regular season and they are a paltry <strong>2-11 $ATS</strong> including <strong>1-8 L9 $ATS</strong> when giving away points to Big Dance partners.</p>
                                <p>Our fortunes get fancier noting teams bringing the energy from a ‘found a way to get it done’ gritty kinda win and now taking doubles [ +10 > points ] elevates to <strong>15-3 $ATS</strong>.  When our teams enter the fray feeling the confidence from executing an expected Su favorite victory sees us soar to <strong>12-1 $ATS</strong> winning heights.</p>
                                <p>We take the floor this Friday knowing full well There’s No Need to Fear … Mighty Underdog is Here … May The Ball Bounce Our Way!</p>
                                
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
                            
                            @include('pages.blogs.first_sidebar')
                           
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