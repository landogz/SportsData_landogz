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
                        <div class="single-blog">
                            <div class="part-img">
                                <img src="{{ asset('img/blog/12 Days of X-mas Extended.jpg') }}" alt="">
                                <div class="post-date">
                                    <span class="date">3</span>
                                    <span class="month">Mar</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">12 Days of X-mas Extended</a>
                                <ul class="meta-info">
                                    <li>
                                        <span class="icon"><i class="far fa-user"></i></span> Posted by <a href="#">Marc Lawrence Jr</a>
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-calendar-alt"></i></span> Date : 3 Mar 2025
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-clock"></i></span> Time : 8:00 AM
                                    </li>
                                </ul>
                                <p>The CBB hoops season has been nothing short of a yellow brick road day-by-day 2 x 2 on the way to the Magic $ATM.  Simply a dynamite run the 2-minute daily reports yielded over past 12 days plus feels like unwrapping X-mas presents for Easter; producing a <strong>75-56 $ATS</strong> yummy basket full of winning goodies since Feb 21.  We continue the daily treasure hunt thru the Conference Tourneys and beyond including the NBA too with an invitation for you to Join Us … We Make Winning a Daily Habit. </p>
                                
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
                                </ul> <ul class="category-sidebar">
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
                            </div>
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
                           <div class="single-authority-member" style="margin-top:84px;">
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