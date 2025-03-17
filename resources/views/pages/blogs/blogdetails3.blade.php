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


@media only screen and (max-width: 600px) {
    .table-striped{
    width: 100% !important;
}
th,td{
    font-size: 13px ;
}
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
                                <img src="{{ asset('img/blog/blog-3.jpg') }}" alt="">
                                <div class="post-date">
                                    <span class="date">3</span>
                                    <span class="month">Mar</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">NBA 4-Point Play Offers Unique Approach</a>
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
                                
                                <p>One of my first and favorite childhood games I had the most fun playing was 4-Square. Such a simple game requiring only one ball that starts with two bounces at your choice of three other people inside of four squares. Try not being the one to let the ball bounce twice in your square or hit the ball onto the line and you'll do just fine.
                                </p>
                                
                                <p>The simple NBA game formats combined with the 4-square layout were the genesis of the NBA 4-point play grid.  The epiphany came from connecting the method of the NBA game play by the quarter with the coaches’ constant philosophy of preaching to their players ' win the quarter - just win the quarter '

                                </p>

                                <p>This notion spawned the 4-point grid which illuminates all 30 teams available tendencies into the various 4-game roles <strong>Home | Favorite | Away | Dog</strong> sprinkled with the Day of the Week. 
                                </p>
                                
                                <br>
                                <p><img src="{{ asset('img/blog/4point.jpg') }}" alt="" style="width:80%;height:auto;border-radius: unset !important;"></p>
                                <br>

                                {{-- <p class="marked" style="text-align:center;font-size: 25px;font-weight: 700;margin-bottom:30px;">
                                    <i class="fas fa-quote-left qout"></i>
                                    <span></span>
                                </p> --}}
                                <p>The data analyzed is extracted on a quarterly format poaching games year-over-year spanning the L3 seasons.  [ i.e.  <strong>Games 1-20 | Games 21-42</strong> etc. ]  My guess is that nobody was ever taught this method or just followed what others do on a day-to-day routine over the course of a seasons’ analysis</p>
                                
                                <p>The extracted data illustrates teams MRT [ Most Recent Tendency ] in any given role for that game being played. The maximum number of active roles on any given day is 3-three [ Site | Role | Day ]. A minimum of 5-five games is required to qualify and-or a <strong>greater than 2.5 to 1 ratio</strong> of recent ATS results.</p>
                                <br>
                                <div style="text-align:center;display:flex;justify-content: center;margin-bottom:30px;">
                                    <table class="table-striped" style="width:70%;border:1px solid black;    font-size: 22px;">
                                        <tr style="width:100%;justify-content: center;
                                          background-color: #ff6000;color:white;">
                                          <th>ATS</th>
                                          <th>Quarter</th>
                                          <th>Win-Loss</th>
                                        </tr>
                                        <tr>
                                          <td>💰</td>
                                          <td>1st Q</td>
                                          <td>417-190</td>
                                        </tr>
                                        <tr>
                                          <td>💰</td>
                                          <td>2nd Q</td>
                                          <td>379-289</td>
                                        </tr>
                                        <tr>
                                          <td>💰</td>
                                          <td>3rd Q</td>
                                          <td>328-290</td>
                                        </tr>
                                      </table>
                                </div>
                                <br>
                               

                                <p>The 4-point play is producing a high frequency of qualifying opportunities and the results have been simply unconscionably reliable noting the first quarter produced the most prolific $ATS Win-loss percentages and profits. 
                                </p>

                                <p>We invite you to start your game day fun on a daily basis with the 4-Point play highlighting all the right angles. We'll be bouncing our way thru the to end of the NBA regular season squaring up on April 13th 2025... May the Ball Bounce Our Way.</p>
                               
                               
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
                                <div class="authority bettor-ranking" style="display: block;padding: 0px 0 !important;margin-top:0px;">
                                       
                                    <div class="container ran-cont">
                                        <div class="tab-content" id="rank-tabContent">
                                            <div class="tab-pane fade show active" id="rank-all" role="tabpanel" aria-labelledby="rank-all-tab">
                                                <div class="all-members">
                                                    <div id="capper-container"  class="row g-lg-0 g-5" style="justify-content:center; margin-top: 0px;">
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