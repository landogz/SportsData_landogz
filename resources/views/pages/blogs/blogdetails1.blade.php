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
                                <img src="{{ asset('img/blog/blog-1.jpg') }}" alt="">
                                <div class="post-date">
                                    <span class="date">7</span>
                                    <span class="month">Mar</span>
                                </div>
                            </div>
                            <div class="part-text">
                                <a href="#" class="title">The Roundball Money Bus Rolls On</a>
                                <ul class="meta-info">
                                    <li>
                                        <span class="icon"><i class="far fa-user"></i></span> Posted by <a href="#">Marc Lawrence Jr</a>
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-calendar-alt"></i></span> Date : 7 Mar 2025
                                    </li>
                                    <li>
                                        <span class="icon"><i class="far fa-clock"></i></span> Time : 10:00 AM
                                    </li>
                                </ul>
                                <p>The SDXperts Marquee features a collection of the most sizzling SDXperts coupled with the most intriguing matchups.  Take comfort in knowing all selections highlighted are unopposed offerings.  Additionally, there are three other qualifications all SDXperts must satisfy to appear on the main stage.  Make the Marquee your Daily spotlight.  <a id="magic_modal_1" href="javascript:void">Click to view the Magic Marquee metrics</a></p>
                                
                              
                                <p><img src="{{ asset('img/blog/marquee.jpg') }}" alt="" style="width:80%;height:auto;border-radius: unset !important;"></p>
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