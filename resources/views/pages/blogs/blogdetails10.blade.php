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
    padding: 10px !important;
  }
  .blog.blog-details .single-blog .part-text p.marked span{    
      padding: 5px 10px !important;
      font-size: 13px !important;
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
                                <img src="{{ asset('img/blog/blog-10.jpg') }}" alt="">
                                <div class="post-date">
                                    <span class="date">22</span>
                                    <span class="month">Mar</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">Blinded By Fury … Fork It</a>
                                <ul class="meta-info">
                                    <li>
                                        <span class="icon"><i class="far fa-user"></i></span> Posted by <a href="#">Marc Lawrence Jr</a>
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-calendar-alt"></i></span> Date : 22 Mar 2025
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-clock"></i></span> Time : 11:00 AM
                                    </li>
                                </ul>
                                
                                <p>Come this Sunday, the NBA will enter the final three-week stretch run towards the end of the regular season culminating on Sunday April 13th.  Half the league is playing for the next season while the others are chillin like a villains exercising their rights to play spoiler role when opportunity presents.
                                </p>
                                
                                {{-- <p style="text-align:center;font-weight:800;    color: #ff6000;">Thru Monday 3/17 the West owns the East tallying a<br>197-151 Su win-loss since the start of the 2024 campaign.
                                </p> --}}

                                <p>The opportunity to extract some same-season revenge for teams is coming over the course of the NBA regular season final trek.  We can benefit from these offerings knowing the roles of the various teams based on their playoff motivations.</p>

                                <p>We know pain is one of the greatest motivators and so far this NBA season when teams are trying to get some payback for a double revenge setback they have been blinded by their own fury.  For these teams since the start of the season …
                                </p>
                               
                                 <p class="marked" style="text-align:center;font-size: 25px;font-weight: 700;margin-bottom:30px;">
                                    <i class="fas fa-quote-left qout"></i>
                                    <span style="background-color: white;color: black;padding: 15px 10px;font-size: 22px;border: 0px solid black; flex-wrap: nowrap;  display: flex;">NBA Teams playing with Double Same Season Revenge are 14-30 $ATS fighting foes off back-to-back Su Wins
                                        </span>
                                </p>

                                <p>Further futility is factored into the equation when these Double Mad NBA teams are inferior [ taking points ] to their counterparts having faltered in <strong>9-25 $ATS</strong> altercations.   </p>
                                <p>Adding more fuel to the fiery fray comes from the fact that if these Double seeking revengers lost their last <strong>$ATS</strong> outing by double-digits [ -10 > points vs. the spread ] look away because they are <strong>2-17 $ATS</strong>
                                </p>
                                <p>Now when you add a third layer to that revenge factor we find NBA teams say Fork-it and look beyond the Fury focusing on relinquishing that pain within.</p>
                                
                                <p class="marked" style="text-align:center;font-size: 25px;font-weight: 700;margin-bottom:30px;">
                                    <i class="fas fa-quote-left qout"></i>
                                    <span style="background-color: white;color: black;padding: 15px 10px;font-size: 22px;border: 0px solid black; flex-wrap: nowrap;  display: flex;">NBA Teams playing with Triple Same Season Revenge are 18-10 $ATS & 12-3 $ATS vs. Non Division Foes                                        
                                        </span>
                                </p>

                                <p>Even better is when these matchups occur outside the division and the team is off a double-digit $ATS spread loss [ opposite of role above ] we are a perfect <strong>6-0 $ATS</strong> supporting the revenger capturing those coveted Same Season Paybacks.</p>
                                <p>No less than 10 meetings with Double SS revengers are scheduled along with 10 additional Triple SS seeking revenge minded squads having dates assigned as we March thru the final days of the first month of springtime 2025.</p>
                                <p>Put some spring into your step while growing our pocketbooks with more greenbacks. We get to roar like lions watching these dueling NBA revengers earn their payback along the way and hey… Hi Five … May the Ball Bounce Our Way.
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