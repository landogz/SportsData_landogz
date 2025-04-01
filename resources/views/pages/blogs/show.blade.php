
@extends('layouts.default')
@section('content')
@php
    use Carbon\Carbon;
    $currentDate = Carbon::now('America/New_York');
@endphp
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


.modal-header img {
            border-radius: 50%;
            width: 100px;
            height: 100px;
        }
        .modal-close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 1.5rem;
            line-height: 1;cursor: pointer;
        }

		@media (min-width: 992px) {
						.modal-lg {
							max-width: 950px;
						}
					}
					@media (max-width: 576px) {
						.marquee ul {
							padding: 10px 0px !important; /* Add padding for mobile */
							font-size: 14px; /* Increase font size for readability */
						}
						.marquee  li {
							width: 100% !important;
							display: flex;
							justify-content: space-between; /* Ensure icons stay aligned left and right */
							align-items: center; /* Vertically center the content */
							padding: 10px 0 !important;
						}
						.modal-body h3 {
							font-size: 18px; /* Adjust font size for mobile */
						}
						.modal-header h2 {
							font-size: 20px !important;
						}
						/* Optionally, you can adjust the icons' sizes for mobile if needed */
						.marquee  li span {
							font-size: 18px !important; /* Increase icon size on mobile */
						}
						.marquee  strong {
							font-size: 13px !important; /* Increase text size for better readability */
						}
					}

					@media (min-width: 576px) {
						.marquee  ul {
							padding: 10px 10px;
							font-size: 12px; /* Keep small text for larger screens */
						}
						.marquee  li {
							width: 100%;
						}
					}


</style>
<!-- Lightbox2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

<!-- Lightbox2 JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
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
                                @if ($post->id !== 3)
                                <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('img/blog/blog-10.jpg') }}" alt="Blog Banner">
                            @else
                                <div class="container_score1" style="padding: 31px 10px;">
                                    <div class="title_top" style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 0px;">
                                        <div class="row_score performance_height" style="height: 50px;">
                                            <div class="col col-heading">
                                                <h2 style="text-align: center; font-weight: bold;font-size: 23px;" class="minutes_date">2 Mins Reports {{ $twominrecordDate }}</h2>
                                            </div>
                                        </div>
                                        <div class="row_score performance_height" style="height: 40px;">
                                            <div class="col col-heading" style="display: none;">
                                                <h2 style="text-align: center; font-weight: bold;">
                                                    <a href="/alltime" style="color:white !important;">View All</a>
                                                </h2>
                                            </div>
                                            <div class="select">
                                                <select name="format" id="format" onchange="handleSelection_sport(this)">
                                                    <option value="2mins" {{ $twominsport == '2mins' ? 'selected' : '' }}>2 Minutes Overall</option>
                                                    <option value="NFL" {{ $twominsport == 'NFL' ? 'selected' : '' }}>NFL</option>
                                                    <option value="NBA" {{ $twominsport == 'NBA' ? 'selected' : '' }}>NBA</option>
                                                    <option value="MLB" {{ $twominsport == 'MLB' ? 'selected' : '' }}>MLB</option>
                                                    <option value="NCAAF" {{ $twominsport == 'NCAAF' ? 'selected' : '' }}>NCAAF</option>
                                                    <option value="NCAAB" {{ $twominsport == 'NCAAB' ? 'selected' : '' }}>NCAAB</option>
                                                    <option onclick="window.location.href='/alltime'" value="alltime">All Time</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="display: flex; flex-direction: row; width: 100%; gap: 15px;">
                                        <div class="row_score" style="height: 139px; width: 30%;">
                                            <div class="col col-heading">
                                                <h1>Wins</h1>
                                            </div>
                                            <div class="col col-display minutes_win" style="width: 58%; padding: 25px 0; margin-top: 9px; font-family: Poppins !important; font-size: 40px !important;">
                                                {{ $twominwinCount }}
                                            </div>
                                        </div>
                                        <div class="row_score" style="height: 139px; width: 30%;">
                                            <div class="col col-heading">
                                                <h1>Loss</h1>
                                            </div>
                                            <div class="col col-display minutes_loss" style="width: 58%; padding: 25px 0; margin-top: 9px; font-family: Poppins !important; font-size: 40px !important;">
                                                {{ $twominlossCount }}
                                            </div>
                                        </div>
                                        <div class="row_score" style="height: 139px; width: 40%;">
                                            <div class="col col-display profit_text minutes_profit" style="width: 100%; padding: 22px 0; margin-top: 9px; font-size: 24px; border-color: gray; font-family: Times New Roman;">
                                                Y'Day Profit<br>{{ $twominprofit }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                                <div class="post-date">
                                    <span class="date">{{ $post->published_at->format('d') }}</span>
                                    <span class="month">{{ $post->published_at->format('F') }}</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">{{ $post->title }}</a>
                                <ul class="meta-info">
                                    <li>
                                        <span class="icon"><i class="far fa-user"></i></span> Posted by <a href="#">{{ $post->author }}</a>
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-calendar-alt"></i></span> Date : {{ $post->published_at->format('F d, Y') }}
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-clock"></i></span> Time : {{ $post->published_at->format('h:i A') }}
                                    </li>
                                </ul>
                                {!! $post->body !!}

                                @php
                                $postUrl = urlencode(url()->current()); // Get the current page URL and encode it
                                $postTitle = urlencode($post->title);  // Optional: Use the post title in the share message
                            @endphp
                            
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $postUrl }}" class="share-btn" target="_blank">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ $postUrl }}&text={{ $postTitle }}" class="share-btn" target="_blank">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.instagram.com/" class="share-btn" target="_blank">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                        <div class="comment-area">
                            <h3 class="title">Comments ({{ $post->comments->count() }})</h3>
                            <div>
                                @foreach($post->comments as $comment)
                                    <div class="single-comment {{ $comment->parent_id ? 'reply' : '' }}">
                                        <div>
                                            <div class="part-img">
                                                <img src="{{ $comment->user->image ? 'data:image/jpeg;base64,' . $comment->user->image : asset('img/newsletter-img.png') }}" 
                                                alt="User Avatar">
                                            </div>
                                        </div>
                                        <div class="part-text">
                                            <span class="commentor-name">{{ $comment->user->name }}</span>
                                            <span class="comment-date">{{ Carbon::parse($comment->created_at)->timezone('America/New_York')->format('m/d/Y @ h:i A') }}</span>
                                            <p>{{ $comment->comment }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        
                        @auth
                            <div class="comment-form">
                                <h3 class="title">Leave a Comment</h3>
                                <form action="{{ route('comment.store', $post->id) }}" method="POST">
                                    @csrf
                                    <input type="text" name="username" value="{{ auth()->user()->name }}" placeholder="Username" readonly>
                                    <input type="email" name="email" value="{{ auth()->user()->email }}" placeholder="Email" readonly>
                                    <textarea name="comment" placeholder="Leave your comment..." required></textarea>
                                    <button type="submit">Submit</button>
                                </form>
                            </div>
                        @else
                            <div class="text-center mt-4">
                                <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="btn btn-primary">Login to Comment</a>
                            </div>
                        @endauth
                        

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

 

        <!-- Modal -->
<div class="modal fade marquee" id="MARQUEE_modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true" data-bs-keyboard="false">
    <div class="modal-dialog  modal-lg modal-dialog-centered">
        <div class="modal-content" style="border: 3px solid #FF4500;">
            <!-- Close Button (Top Right) -->
            <button type="button" class="modal-close-btn" id="btnMARQUEE_modal">&times;</button>
            <div class="modal-header"  style="    flex-direction: column;    align-items: center;margin-top: 30px;">
						<div class="row justify-content-center" id="marquee" style="    width: 100% !important;">
							<div class="container" style="padding-left: 0px;    padding-right: 0px;">
								<div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;    margin-bottom: 30px; padding: 50px 50px;    padding-bottom: 10px; ">
									<div class="container" style="background-color: white;">
										<div class="row" style="align-items: center;justify-content: center;">
											<div class="col-md-4">
												<div>
													<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;font-size:30px;">
														SDXPERTS
													</h2>
												</div>
											</div>
											<div class="col-md-4">
												<div>
													<img src="{{ asset('img/banner-img-2.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
												</div>
											</div>
											<div class="col-md-4">
												<div style="">
													<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;font-size:30px;">
														MARQUEE
													</h2>
												</div>
											</div>
										</div>
								</div>
								<div class="container" style="">
									<div class="row" style="align-items: center;justify-content: center;">
										<div class="col-md-12">
											<div>
												<h5 style="color: white;margin-top: 20px;/* padding: 20px; */text-align: center;    margin-bottom: 8px;">Magic Marquee Metrics</h5>
											</div>
										</div>
									</div>
							</div>
							</div>
				</div>
			</div>
            </div>
			<div class="modal-body">
				
                <h3 class="ms-3" style="text-align: center;t"><u>Marquee Qualifications</u></h3><br><br>
				<ul style="list-style: none; padding: 0; text-align: center; padding: 10px 50px; display: flex; flex-direction: column; align-items: center; justify-content: center;font-size:20px;">
					
					<li style="width: 80%;display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
						<img src="{{ asset('img/adds/magnifier.png') }}" alt="Money Icon" style="width: 45px; height: 45px;"> 
						<strong style="text-align: center;">Selections Unopposed • Conflict Free</strong>					
						<img src="{{ asset('img/adds/magnifier.png') }}" alt="Money Icon" style="width: 45px; height: 45px;"> 
					</li><br><br>
					<li style="width: 80%; display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
						<img src="https://sportsdata.com/img/adds/money.png" alt="Money Icon" style="width: 45px; height: 45px;"> 
						<strong style="text-align: center;">Spotlight Feature Not Off Losing Day</strong> 
						<img src="https://sportsdata.com/img/adds/money.png" alt="Money Icon" style="width: 45px; height: 45px;">
					</li><br><br>
					
					<li style="width: 80%;display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
						<img src="{{ asset('img/adds/noentry.png') }}" alt="Money Icon" style="width: 45px; height: 45px;"> 
						 <strong style="text-align: center;">No Queer Plays • No Bigly ML Favs</strong>
						<img src="{{ asset('img/adds/noentry.png') }}" alt="Money Icon" style="width: 45px; height: 45px;"> 
					</li><br><br>
					<li style="width: 80%;display: flex; justify-content: space-between; align-items: center; padding: 10px 0;">
						<img src="{{ asset('img/adds/ok.png') }}" alt="Money Icon" style="width: 45px; height: 45px;"> 
						 <strong style="text-align: center;">Cincinnati Kid ( MJR ) Concurs </strong>
						<img src="{{ asset('img/adds/ok.png') }}" alt="Money Icon" style="width: 45px; height: 45px;"> 
					</li><br><br>
				</ul>
				<div style="text-align:center;    margin-bottom: 20px;">
					<a href="https://sportsdata.com/alltime" target="_blank" style="text-decoration: none; color: #007bff;text-align:center;">https://sportsdata.com/alltime</a>
				</div>
			</div>
			<!-- Modal Footer with Centered Content -->
			<div class="modal-footer" style="text-align: center; padding: 10px; justify-content: center; display: flex; flex-direction: column;">
				<h5 style="margin: 0;font-weight:bold;">May The Ball Bounce Our Way</h5>
			</div>



        </div>
    </div>
</div>


<script src="https://www.playbooksports.com/sdexperts/assets/js/jquery-3.6.0.min.js"></script>
<script>

function handleSelection_sport(select) {
    const selectedSport = select.value;
	if(selectedSport == 'alltime')
{
	window.location.href = '/alltime'; 
}
else{
	$.ajax({
        url: '{{ route("get_sport_data") }}', // Define your route in web.php
        method: 'GET',
        data: { sport: selectedSport },
        success: function(response) {
            if (response.status == 200) {
				console.log(response.data.sport);
				if(response.data.sport == '4core')
			{
                $('.core_win').text(response.data.win);
                $('.core_loss').text(response.data.loss);
                $('.core_profit').html("Y'Day Profit<br>" + response.data.profit);
                $('.core_date').html("4 Square FB " + response.data.date);

                $('.core_win_mobile').text(response.data.win);
                $('.core_loss_mobile').text(response.data.loss);
                $('.core_profit_mobile').html("Y'Day Profit<br>" + response.data.profit);
                $('.core_date_mobile').html("4 Square FB " + response.data.date);
			}
			else{
                // Assuming response contains the necessary data
                $('.minutes_win').text(response.data.win);
                $('.minutes_loss').text(response.data.loss);
                $('.minutes_profit').html("Y'Day Profit<br>" + response.data.profit);
                $('.minutes_date').html("2 Mins Reports " + response.data.date);
				
                $('.minutes_win_mobile').text(response.data.win);
                $('.minutes_loss_mobile').text(response.data.loss);
                $('.minutes_profit_mobile').html("Y'Day Profit<br>" + response.data.profit);
                $('.minutes_date_mobile').html("2 Mins Reports " + response.data.date);
			}
            } else {
                console.log('Error: Could not fetch data for the selected sport.');
            }
        },
        error: function() {
            console.log('Error: An error occurred while fetching data.');
        }
    });
}
   
}


    $(document).ready(function() {

// Make the AJAX request to the API
$.ajax({
    url: '../fetchData_yesterday',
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

document.getElementById('magic_modal_1').addEventListener('click', function () {
var modal = new bootstrap.Modal(document.getElementById('MARQUEE_modal'));
modal.show();
});

document.getElementById('btnMARQUEE_modal').addEventListener('click', function () {
const modals = document.getElementById('MARQUEE_modal');
if (modals.classList.contains('show')) {
    modals.classList.remove('show'); // Remove the "show" class
    modals.style.display = 'none'; // Hide the modal
    document.body.classList.remove('modal-open'); // Remove modal-open class from body
    document.body.style.paddingRight = ''; // Reset padding-right style
    const backdrop = document.querySelector('.modal-backdrop'); // Remove the backdrop
    if (backdrop) backdrop.remove();
}
});

</script>

@endsection