
@extends('layouts.default')
@section('content')
@include('layouts.slider')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<style>
 

</style>


	<!-- cta begin -->
	<!-- <div class="cta">
	    <div class="container">
	        <h3>Sportsdata Odds shows real time odds for betting with the higher stakes you can get.</h3>
	        <div class="cta-btn-group">
	            <a href="{{url('odds')}}" class="bet-btn bet-btn-base">Predict Now</a>
	            <a href="#" class="bet-btn bet-btn-border">Explore More</a>
	        </div>
	    </div>
	</div> -->
	<!-- cta end -->
	
	<!-- feature begin -->
	<!-- <div class="feature" id="feature_section">
	    <div class="container">
	        <div class="row justify-content-center">
	            <div class="col-xl-6 col-lg-6 col-md-8">
	                <div class="section-title">
	                    <h2>Sportsdata Odds Features</h2>
	                    <p>Sportsdata Odds shows real time odds for betting with the higher stakes you can get. We place your bets in various bMakers to do highest liquidity</p>
	                </div>
	            </div>
	        </div>
	         <div class="row">
	            <div class="col-xl-4 col-lg-4 col-md-6">
	                <div class="single-feature">
	                    <div class="part-icon">
	                        <img src="{{ asset('img/svg/music-and-multimedia.svg') }}" alt="">
	                    </div>
	                    <div class="part-text">
	                        <h3 class="title">Live Prediction</h3>
	                        <p>Sportsdata Odds has a quality in-play Prediction service and the live console has extensive coverage from sporting events and prediction markets.</p>
	                    </div>
	                </div>
	            </div>
	            <div class="col-xl-4 col-lg-4 col-md-6">
	                <div class="single-feature">
	                    <div class="part-icon">
	                        <img src="{{ asset('img/svg/announcement.svg') }}" alt="">
	                    </div>
	                    <div class="part-text">
	                        <h3 class="title">Daily Promotions</h3>
	                        <p>Sportsdata Odds offers a huge range of different promotions, every day. These include money-back offers when your horse is beaten by a nose.</p>
	                    </div>
	                </div>
	            </div>
	            <div class="col-xl-4 col-lg-4 col-md-6">
	                <div class="single-feature">
	                    <div class="part-icon">
	                        <img src="{{ asset('img/svg/usability.svg') }}" alt="">
	                    </div>
	                    <div class="part-text">
	                        <h3 class="title">Clean Usability</h3>
	                        <p>More than a single feature, usability is an aspect that affects the whole product. For us, that means an intuitive interface that is easy to use.</p>
	                    </div>
	                </div>
	            </div>
	            <div class="col-xl-4 col-lg-4 col-md-6">
	                <div class="single-feature">
	                    <div class="part-icon">
	                        <img src="{{ asset('img/svg/browser.svg') }}" alt="">
	                    </div>
	                    <div class="part-text">
	                        <h3 class="title">Prediction browser</h3>
	                        <p>Sportsdata Odds on an arbitrage or value predict is extremely easy. All the information you need is gathered on one single Prediction Browser using the software.</p>
	                    </div>
	                </div>
	            </div>
	            <div class="col-xl-4 col-lg-4 col-md-6">
	                <div class="single-feature">
	                    <div class="part-icon">
	                        <img src="{{ asset('img/svg/exchange.svg') }}" alt="">
	                    </div>
	                    <div class="part-text">
	                        <h3 class="title">Currency Conversion</h3>
	                        <p>Automatic currency conversion is built in. You can use different currencies on different bookmakers and we’ll do all the math for you.</p>
	                    </div>
	                </div>
	            </div>
	            <div class="col-xl-4 col-lg-4 col-md-6">
	                <div class="single-feature">
	                    <div class="part-icon">
	                        <img src="{{ asset('img/svg/key-card.svg') }}" alt="">
	                    </div>
	                    <div class="part-text">
	                        <h3 class="title">High Security</h3>
	                        <p>Our security measures are way above the norm in the software industry. First, starting the program requires a master password.</p>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	</div> -->
	<!-- feature end -->

	<!-- upcoming match begin -->
	<div class="upcoming-match" id="spotlight">
	    <div class="container">
	        <div class="row justify-content-center">
	            <div class="col-sm-12 col-xl-6 col-lg-6 col-md-8">
	                <div class="section-title">
	                    <h2>SPORTSDATA SPOTLIGHT</h2>
	                    <p>Today's Feature SDXperts Matchups</p>
	                </div>
	            </div>
	        </div>
			<div style="text-align:center;" id="featured_loading"></div>
			<div class="row"  id="featured">
	            <div class="col-12 col-sm-12 col-xl-6 col-lg-6">
	                <div class="single-match box-shadow-none" id="main_display"  style="cursor: pointer;">
						<div class="part-head part-head-custom">
						<div class="row align-items-center">
							<div class="col-md-2 pr-0">
								<div style="overflow: hidden;">
									<img width="100" height="auto" class="" style="" src="{{ asset('img/logos/nba.png') }}" alt="" id="league_img">
								</div>
							</div>
							<div class="col-md-10">
									<h5 class="match-title mt-3 mt-md-0" id="short_desc"></h5>
								</div>
							</div>
							
						</div>
						<div class="part-team">
	                        <div class="single-team"> 
	                            <span class="team-name" id="homelocation"></span>
	                            <div class="logo">
	                                <img src="{{ asset('img/nbalogo/noimage.png') }}" alt="" id="teamhome">
	                            </div>
	                            <span class="team-name" id="homenickname"></span>
	                        </div>
	                        <div class="match-details">
	                            <div class="match-time">
	                                <span class="date" id="dateevent"></span>
	                                <span class="time" id="timeevent"></span>
	                            </div>
	                           <div class="d-flex flex-column">
									<img class="img-fluid rounded-circle d-block mx-auto" src="{{ asset('/img/nbalogo/noimage.png') }}" alt="" id="maincapper-image" width="50" style="width: 90px !important;">
									<a href="#" class="title my-4" id="mainCapperUrl"></a>
							   </div>
	                            <div class="buttons">
	                                <a href="#" class="buy-ticket bet-btn bet-btn-dark-light" style="background-color:rgb(255, 68, 0) !important" id="buyticket">buy ticket</a>
	                            </div>
	                        </div>
	                        <div class="single-team">
	                            <span class="team-name"  id="awaylocation"></span>
	                            <div class="logo">
	                                <img src="{{ asset('/img/nbalogo/noimage.png') }}" alt=""  id="teamaway">
	                            </div>
	                            <span class="team-name"  id="awaynickname"></span>
	                        </div>
	                    </div>
	                    {{-- <span class="to-begin-time">
	                        Starting on
	                    </span> --}}
	                    <div class="part-timer timer" data-date="22 February 2023 9:56:00 GMT+01:00">
	                        <div class="single-time white-background">
	                            <span class="title"><b>PAW</b></span>
	                            <span class="number" id="paw"><b></b></span>
	                        </div>
	                        <div class="single-time white-background">
	                            <span class="title"><b>Pre-Paid</b></span>
	                            <span class="number" id="prepaid"><b></b></span>
	                        </div>
	                        <div class="single-time white-background">
	                            <span class="title"><b>Y Day</b></span>
	                            <span class="number" id="yday"><b></b></span>
	                        </div>
	                        <div class="single-time white-background">
	                            <span class="title"><b>Streak</b></span>
	                            <span class="number" id="streak"><b></b></span>
	                        </div>
	                    </div>
	                </div>
	            </div>
	            <div class="col-12 col-sm-12 col-xl-6 col-lg-6 scroll-custom-mobile">
	                <div class="upcoming-match-list">
						
						<!-- new layout 1stads -->
						<div class="single-upcoming-match" id="ads1">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add1.png') }}" alt="" id="ads1_image" >
	                    </div>
						<div class="single-upcoming-match" id="ads2">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add2.png') }}" alt="" id="ads2_image"  >
	                    </div>
						<div class="single-upcoming-match" id="ads3">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add3.png') }}" alt="" id="ads3_image"  >
	                    </div>
						<div class="single-upcoming-match" id="ads4">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add4.png') }}" alt="" id="ads4_image"  >
	                    </div>

						<!-- new layout 1stbox -->
						<div class="single-upcoming-match" id="display1" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home1location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamhome2">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home1nickname"></span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx1_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/nbalogo/noimage.png" alt="" style="width: 70px !important;" id="maincapper-image2">
									</div>
									<div class="col-md-3">
										<a href="#" id="CapperUrl1"><span class="team-name"><b  id="sdx1FirstName"></b><br><b  id="sdx1LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>PAW<br><p id="sdx1paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx1streak"></p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away1location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamaway2">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away1nickname"></span>
									</div>
								</div>
							</div>
	                    </div>
						<!-- new layout 2ndbox -->
						<div class="single-upcoming-match"  id="display2" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home2location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamhome3">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home2nickname"></span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx2_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/nbalogo/noimage.png" alt="" style="width: 90px !important;" id="maincapper-image3">
									</div>
									<div class="col-md-3">
									<a href="#" id="CapperUrl2"><span class="team-name"><b  id="sdx2FirstName"></b><br><b  id="sdx2LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>PAW<br><p id="sdx2paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx2streak"></p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away2location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamaway3">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away2nickname"></span>
									</div>
								</div>
							</div>
	                    </div>
						<!-- new layout 3rdbox -->
						<div class="single-upcoming-match"  id="display3" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home3location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamhome4">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home3nickname"></span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
								<span class="team-name" id="sdx3_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image4">
									</div>
									<div class="col-md-3">
										<a href="#" id="CapperUrl3"><span class="team-name"><b  id="sdx3FirstName"></b><br><b  id="sdx3LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>PAW<br><p id="sdx3paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx3streak"></p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away3location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamaway4">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away3nickname"></span>
									</div>
								</div>
							</div>
	                    </div>
						
						<!-- new layout 4thbox -->
						<div class="single-upcoming-match"  id="display4" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home4location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamhome5">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home4nickname"></span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx4_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/nbalogo/noimage.png" alt="" style="width: 90px !important;" id="maincapper-image5">
									</div>
									<div class="col-md-3">
									<a href="#" id="CapperUrl4"><span class="team-name"><b  id="sdx4FirstName"></b><br><b  id="sdx4LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>PAW<br><p id="sdx4paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx4streak"></p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away4location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamaway5">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away4nickname"></span>
									</div>
								</div>
							</div>
	                    </div>
						
					</div>

					<div>  
						<div class="page-container">
							<div class="page-container1">
							<div class="page-container2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway2">
							</div>
							<div class="page-container3">
								<div class="page-container4"><h1 class="page-text">8* Black Label Major Marquee</h1></div>
								<div class="page-container5">
								<div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image2">
									<span class="page-text1">Lou<br>Lacerna</span>
								</div>
								<div class="page-container7">
									<h1 class="page-text2">24-6 NBA</h1>
									<h2 class="page-text3">$30</h2>
								</div>
								</div>
							</div>
							</div>
						</div>
						</div>
					
					<!-- 1st mobile  -->
					<div class="row align-items-center mobileview" id="display1_mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;"  id="teamhome2_mobile">
									</div>
									<div class="col-md-3">
										<img class="img-fluid d-block rounded-circle mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;background-color: white;" id="maincapper-image2_mobile">
									</div>
									<div class="col-md-3 black__border">
										<div>
											<h6 style="text-align: center;">
												<b id="sdx1streak_mobile">5-1 L6<br>
												</b>
											</h6>
										</div>
									</div>
									<div class="col-md-3">
										<img class="img-fluid d-block mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;" id="teamaway2_mobile">
									</div>
					</div>
					<!-- 2nd mobile -->
					<div class="row align-items-center mobileview" id="display2_mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;"  id="teamhome3_mobile">
									</div>
									<div class="col-md-3">
									<img class="img-fluid d-block rounded-circle mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;background-color: white;" id="maincapper-image3_mobile">
									</div>
									<div class="col-md-3 black__border">
										<div>
											<h6 style="text-align: center;">
												<b id="sdx2streak_mobile">5-1 L6<br>
												</b>
											</h6>
										</div>
									</div>
									<div class="col-md-3">
										<img class="img-fluid d-block mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;" id="teamaway3_mobile">
									</div>
					</div>
					<!-- 3rd mobile -->
					<div class="row align-items-center mobileview" id="display3_mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;"  id="teamhome4_mobile">
									</div>
									<div class="col-md-3">
									<img class="img-fluid d-block rounded-circle mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;background-color: white;" id="maincapper-image4_mobile">
									</div>
									<div class="col-md-3 black__border">
										<div>
											<h6 style="text-align: center;">
												<b id="sdx3streak_mobile">5-1 L6<br>
												</b>
											</h6>
										</div>
									</div>
									<div class="col-md-3">
										<img class="img-fluid d-block mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;" id="teamaway4_mobile">
									</div>
					</div>
					<!-- 4th mobile -->
					<div class="row align-items-center mobileview" id="display4_mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;"  id="teamhome5_mobile">
									</div>
									<div class="col-md-3">
									<img class="img-fluid d-block rounded-circle mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;background-color: white;" id="maincapper-image5_mobile">
									</div>
									<div class="col-md-3 black__border">
										<div>
											<h6 style="text-align: center;">
												<b id="sdx4streak_mobile">5-1 L6<br>
												</b>
											</h6>
										</div>
									</div>
									<div class="col-md-3">
										<img class="img-fluid d-block mb-2" src="/img/headshots/cajun_sm.png" alt="" style="width: 90px !important;" id="teamaway5_mobile">
									</div>
					</div>

					
	            </div>
				
	        </div>

	        <div class="text-center">
	            <a href="https://www.picksite.com/picks" class="vew-more-news bet-btn bet-btn-dark-light">
	                <i class="fas fa-redo"></i>  SEE MORE EVENTS
	            </a>
	        </div>

	    </div>
	</div>
	<!-- upcoming match end -->


		<!-- about begin -->
	<div class="about">
	    <div class="container">
	        <div class="row no-gutters">
	            <div class="col-xl-8 col-lg-8">
	                <div class="part-img">
	                    <img src="{{ asset('img/about2.jpg') }}" alt="">
	                </div>
					<!-- <div class="text-right">
						<a href="{{url('odds')}}" class="about-btn">Predict Now</a>
					</div> -->
	            </div>
	            <div class="col-xl-4 col-lg-4 d-xl-flex d-lg-flex d-block align-items-center">
	                <div>
	                    <div class="part-text">
	                       <h2 id="ball-heading">May The Ball Bounce Our Way</h2>
	                        <p>
								Your Winning Experience Starts Here With Real-Time Game Day Odds Covering The Major Sports Events Daily.  Lets Make Winning A Habit!!
							</p>
	                    </div>
	                    <!-- <a href="{{url('odds')}}" class="about-btn">Predict Now</a> -->
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
	
	<!-- download app begin -->
	<div class="download-app">
	    <div class="container">
	        <img class="shape" src="{{ asset('img/app-feature-bg.png') }}" alt="">
	        <div class="row justify-content-xl-between justify-content-lg-between justify-content-md-center">
	            <div class="col-xl-5 col-lg-5">
	                <div class="part-img">
	                    <img class="app" src="{{ asset('img/app1.png') }}" alt="">
	                    <img class="app" src="{{ asset('img/app.png') }}" alt="">
	                </div>
	            </div>
	            <div class="col-xl-6 col-lg-7 col-md-10 d-xl-flex d-lg-flex d-block align-items-xl-baseline align-items-lg-center">
	                <div>
	                    <div class="part-text">
	                        <h4>Marc Lawrence's Playbook Sports Handicapping</h4>
	                        <h3>PLAYBOOKSPORTS PUBLICATIONS</h3>
	                        <p>PlaybookSports Is Your Source For Fresh Winning Information Get Into The Game ... Get Into The Know ... Every Edge Imaginable</p>
	                        <a href="https://www.picksite.com/picks" target="_blank" class="vew-more-news bet-btn bet-btn-dark-light">
				                Get Yours Today
				            </a>
	                    </div>	                   
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
	
	<div class="promotions">
            <div class="container">
            	<div class="row justify-content-center">
	            <div class="col-xl-6 col-lg-8 col-md-8">
	                <div class="section-title">
	                    <h2 style="color: white;">PLAYBOOKSPORTS STORE</h2>
	                    <p style="color: white;">Marc Lawrence's Playbook, the nation's most respected sports handicapping service. Providing free and guaranteed picks and award winning newsletters.</p>
	                </div>
	            </div>
	        </div>

                <div class="row">
                    <div class="col-xl-3 col-lg-6">
                        <div class="single-promotion">
                            <div class="single-promotion-img">
                                <img src="{{ asset('img/last1.jpg') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="sub-title">Online Publications</span>
                                <h4 class="title">As Low as $12.00</h4>
                                <p>Newsletters, Digital Magazines and More, Instant Download</p>
                                <a href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=1" target="_blank">See All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="single-promotion">
                            <div class="single-promotion-img">
                                <img src="{{ asset('img/last2.jpg') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="sub-title">Print Publications</span>
                                <h4 class="title">As Low as $25.00</h4>
                                <p>Magazines, Black Book Stat & Log Book Printed and Shipped</p>
                                <a href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=2" target="_blank">See All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="single-promotion">
                            <div class="single-promotion-img">
                                <img src="{{ asset('img/last3.jpg') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="sub-title">Pick Services</span>
                                <h4 class="title">As Low as $79.00</h4>
                                <p>Marc Lawrence's Late Phone Service All Sports</p>
                                <a href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=3" target="_blank">See All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="single-promotion">
                            <div class="single-promotion-img">
                                <img src="{{ asset('img/last4.jpg') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="sub-title">Playbucks Tokens</span>
                                <h4 class="title">As Low as $1.00</h4>
                                <p>20% Free Bonus, VIP Members Save 20%</p>
                                <a href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=ALL" target="_blank">See All</a>
                            </div>
                        </div>
                    </div>
                    
                    </div>
                </div>
            </div>
        </div>
	<!-- news letter end -->

	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"> -->
<script>
    if (window.innerWidth <= 767) {
        var ballHeading = document.getElementById("ball-heading");
        ballHeading.innerHTML = ballHeading.innerHTML.replace("Ball", "Ball<br>");
    }

	$(document).ready(function(){
		
		$("#featured").hide();
        $('#featured_loading').html('<span class="loader"></span>');
		$.ajax({
		    url: '/fetch-data',
		    type: 'GET',
    		dataType: 'json', // expected data type of the response
		    success: function(response) {
				// Assuming response is an array with one item
				var data = response[0];

				var id = data.id;
		    	const elements = [
					'short_desc', 'homelocation', 'homenickname', 'awaylocation', 'awaynickname',
					'home1location', 'home1nickname', 'away1location', 'away1nickname',
					'home2location', 'home2nickname', 'away2location', 'away2nickname',
					'home3location', 'home3nickname', 'away3location', 'away3nickname',
					'home4location', 'home4nickname', 'away4location', 'away4nickname',
					'sdx1_position', 'sdx2_position', 'sdx3_position', 'sdx4_position',
					'sdx1streak', 'sdx2streak', 'sdx3streak', 'sdx4streak',
					'paw', 'prepaid', 'yday', 'streak',
					'mainCapperUrl', 'sdx1FirstName', 'sdx1LastName', 'sdx2FirstName', 'sdx2LastName',
					'sdx3FirstName', 'sdx3LastName', 'sdx4FirstName', 'sdx4LastName',
					'sdx1paw', 'sdx2paw', 'sdx3paw', 'sdx4paw',
					'mainCapperUrl', 'buyticket', 'CapperUrl1', 'CapperUrl2', 'CapperUrl3', 'CapperUrl4',
					'dateevent', 'timeevent'
				];

				for (const element of elements) {
					if (element.includes('CapperUrl')) {
						$(`#${element}`).attr('href', data[element]);
					} else if (element === 'buyticket' || element === 'mainCapperUrl') {
						$(`#${element}`).attr('href', data.mainCapperUrl);
					} else {
						$(`#${element}`).text(data[element]);
					}
				}
				

				for (let i = 1; i <= 4; i++) {
					$(`#display${i}, #display${i}_mobile`).click(function() {
						window.location.href = data[`CapperUrl${i}`];
					});
				}
				
				$("#main_display").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.mainCapperUrl;
				});



				for (let i = 1; i <= 4; i++) {
				const firstName = data[`sdx${i}FirstName`];
				if (firstName === 'Add1' || firstName === 'Add2' || firstName === 'Add3' || firstName === 'Add4') {
					$(`#ads${i}`).show();
					$(`#display${i}`).hide();
					$(`#display${i}_mobile`).hide();
					$(`#ads${i}_image`).attr('src', `/img/ads/${firstName}.png`).on('error', function() {
						console.error('Error loading maincapper image:', `/img/ads/${firstName}.png`);
					});
				} else {
					$(`#ads${i}`).hide();
					$(`#display${i}`).show();
				}
			}

				$('#maincapper-image').attr('src', '/img/headshots/' + data.mainecapperAvatar).on('error', function() {
            		console.error('Error loading maincapper image:', '/img/headshots/' + data.mainecapperAvatar);
				});
				$('#maincapper-image2').attr('src', '/img/headshots/' + data.EcapersName1Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName1Avatar);
				});
				$('#maincapper-image3').attr('src', '/img/headshots/' + data.EcapersName2Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName2Avatar);
				});
				$('#maincapper-image4').attr('src', '/img/headshots/' + data.EcapersName3Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName3Avatar);
				});
				$('#maincapper-image5').attr('src', '/img/headshots/' + data.EcapersName4Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName4Avatar);
				});
				$('#league_img').attr('src', '/img/logos/' +  data.sport_image).on('error', function() {
					console.error('Error loading maincapper image:', '/img/logos/' +  data.sport_image);
				});
				const locations = [data.location, data.loc1, data.loc2, data.loc3, data.loc4];
				const homeImages = [data.homeImage, data.team1homeImage, data.team2homeImage, data.team3homeImage, data.team4homeImage];
				const awayImages = [data.awayImage, data.team1awayImage, data.team2awayImage, data.team3awayImage, data.team4awayImage];

				for (let i = 0; i < 5; i++) {
					$(`#teamhome${i === 0 ? '' : i + 1}`).attr('src', `/img/${locations[i]}/${homeImages[i]}`).on('error', function() {
						console.error('Error loading maincapper image:', `/img/${locations[i]}/${homeImages[i]}`);
					});

					$(`#teamaway${i === 0 ? '' : i + 1}`).attr('src', `/img/${locations[i]}/${awayImages[i]}`).on('error', function() {
						console.error('Error loading maincapper image:', `/img/${locations[i]}/${awayImages[i]}`);
					});
				}

				//mobile view
				for (let i = 2; i <= 5; i++) {
					$(`#teamhome${i}_mobile`).attr('src', `/img/${data[`loc${i-1}`]}/${data[`team${i-1}homeImage`]}`).on('error', function() {
						console.error('Error loading maincapper image:', `/img/${data[`loc${i-1}`]}/${data[`team${i-1}homeImage`]}`);
					});

					$(`#teamaway${i}_mobile`).attr('src', `/img/${data[`loc${i-1}`]}/${data[`team${i-1}awayImage`]}`).on('error', function() {
						console.error('Error loading maincapper image:', `/img/${data[`loc${i-1}`]}/${data[`team${i-1}awayImage`]}`);
					});

					$(`#maincapper-image${i}_mobile`).attr('src', `/img/headshots/${data[`EcapersName${i-1}Avatar`]}`).on('error', function() {
						console.error('Error loading maincapper image:', `/img/headshots/${data[`EcapersName${i-1}Avatar`]}`);
					});
				}
        		for (let i = 1; i <= 4; i++) {
					$(`#sdx${i}streak_mobile`).text(data[`sdx${i}streak`]);
				}
				

				
		$("#featured_loading").hide();
		$("#featured").show();
		    },
		    error: function(xhr, status, error) {
        // Handle error response
        console.error(xhr.responseText); // Log the error response to the console
        // You can display an error message or take other actions as needed
    }
		});

		


	});

	// Wait for the page to finish loading
window.addEventListener('load', function() {
    // Get the current URL
    var currentURL = window.location.href;

    // Check if the URL contains the fragment identifier "#spotlight"
    if (currentURL.includes("#spotlight")) {
        // Get a reference to the element with id "spotlight"
        var spotlightSection = document.getElementById('spotlight');

        // Check if the section exists
        if (spotlightSection) {
            // Use a setTimeout to ensure that the scroll to the new section happens after the initial scroll to the "spotlight" section
            setTimeout(function() {
                // Get a reference to the element you want to navigate to
                var newSection = document.getElementById('spotlight');

                // Use the scrollIntoView method to scroll to that element
                newSection.scrollIntoView({ behavior: 'smooth' });
            }, 500); // You may adjust the delay (in milliseconds) based on your needs
        }
    }
});
// Function to format the date and time
function formatDate(date, format) {
    var options = {
      year: 'numeric',
      month: 'short',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      hour12: true,
    };

    return format.replace(/(YYYY|MMM|DD|ddd|hh|mm|A)/g, function(match) {
      switch (match) {
        case 'YYYY':
          return date.getFullYear();
        case 'MMM':
          return date.toLocaleDateString('en-US', { month: 'short' });
        case 'DD':
          return ('0' + date.getDate()).slice(-2); // Pad with leading zero if needed
        case 'ddd':
          return date.toLocaleDateString('en-US', { weekday: 'short' });
        case 'hh':
          return ('0' + date.getHours()).slice(-2); // Pad with leading zero if needed
        case 'mm':
          return ('0' + date.getMinutes()).slice(-2); // Pad with leading zero if needed
        case 'A':
          return date.toLocaleTimeString('en-US', { hour12: true }).split(' ')[1];
        default:
          return match;
      }
    });
  }
</script>

@endsection