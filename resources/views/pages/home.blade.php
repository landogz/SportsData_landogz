
@extends('layouts.default')
@section('content')
@include('layouts.slider')
<style>
/* .white-background {
    background-color: white;
    border: 2px solid gray;
}
.white-background span {
    color: orange !important;
} */
.container {
    max-width: 1600px !important;
}
.upcoming-match{
	margin-top: 30px ;
}

.white-background:hover {
    background-color: white; /* Change background color on hover */
    border-color: rgb(255, 68, 0); /* Change border color on hover */
	border: 2px solid gray;
}
.logo-team-img-fluid{
	margin: 10px 0px !important;
}
.white-background:hover span {
    color: rgb(255, 68, 0) !important; /* Change text color of spans inside .white-background on hover */
}
.center-box{
	width: 55%;border-left: 1px solid lightgray;border-right: 1px solid lightgray;padding: 0px 10px;
}
.upcoming-match .upcoming-match-list .single-upcoming-match{
	margin-bottom: 44px !important;
}
.upcoming-match .single-match .part-team{
	padding: 92px 60px !important;
}
	.container {
							max-width: 1360px !important; 
							}

							.part-head-custom { 
								background-image: none !important;
								border: 5px solid #333333;
							}

							.part-head-custom::after{ 
								/* background: linear-gradient(160deg, #ffffff, #ffffff) !important;
								border: 6px solid rgb(255, 68, 0) !important; */
							}

							.box-shadow-none { 
								box-shadow: none !important;
							}

							.part-head-custom h5{ 
								color: black !important
							}

							.part-head-none h5 { 
								color: black !important;
							}

							.black__border h6 { 
								font-size: 12px !important;
							}

							.black__border { 
								width: 100px;
								padding: .5rem;
								background-color: #222222;
								color: white;
								border: 2px solid white;
							}

							.hr-black-border { 
								display: block;
								margin-inline: auto !important;
								border-top: 1px solid rgb(255 255 255);
							}

							.team-name-custom-font-size { 
								font-size: 12px !important;
							}

							.evenly-col { 
								justify-content: space-between !important;
							}

							@media only screen and (max-width: 767px) { 
								.upcoming-match .upcoming-match-list .single-upcoming-match {		
									margin-inline: auto !important;
									width: 30rem;
									height: unset !important;
								}

								.upcoming-match-list { 
									overflow-x: scroll !important
								}

								.single-upcoming-match { 
									overflow: unset !important;
								}

								.custom-reverse-mobile { 
									flex-direction: column-reverse !important;
								}

								.logo-team-img-fluid {
									max-width: 100% !important;
									height: auto !important;
								}

								.scroll-custom-mobile {
									
								}
								.custom-reverse-mobile {
									flex-direction: row !important;
								}
								.col-md-3{
									width:25% !important;
								}
								.team-name{
									font-size:12px !important;
								}
								#short-desc{
									font-size:15px !important;
								}
								#league_img{
									width:50px !important;
								}
								.upcoming-match .upcoming-match-list .single-upcoming-match {
								width: 40rem !important;
							}
							}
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
									<h5 class="match-title mt-3 mt-md-0" id="short-desc">NBA Tuesday 'Play-in' OVER/<br>UNDER from King Creole</h5>
									{{-- <span class="match-venue">Venue : Sher-e-Bangla National Stadium. Mirpur, Dhaka</span> --}}
								</div>
							</div>
							
						</div>
						<div class="part-team">
	                        <div class="single-team"> 
	                            <div class="logo">
	                            <span class="team-name" id="homelocation">CLEVELAND</span>
	                                <img src="{{ asset('img/nbalogo/58419ceda6515b1e0ad75a6a.png') }}" alt="" id="teamhome">
	                            </div>
	                            <span class="team-name" id="homenickname">CAVALIERS</span>
	                        </div>
	                        <div class="match-details">
	                            <div class="match-time">
	                                <span class="date" id="dateevent">Fri 09 Oct 2019</span>
	                                <span class="time" id="timeevent">09:00 am</span>
	                            </div>
	                           <div class="d-flex flex-column">
									<img class="img-fluid rounded-circle d-block mx-auto" src="{{ asset('img/headshots/doc-sports.png') }}" alt="" id="maincapper-image" width="50" style="width: 90px !important;">
									<a href="#" class="title my-4" id="mainCapperUrl">Doc Sports</a>
							   </div>
	                            <div class="buttons">
	                                <a href="#" class="buy-ticket bet-btn bet-btn-dark-light" style="background-color:rgb(255, 68, 0) !important" id="buyticket">buy ticket</a>
	                            </div>
	                        </div>
	                        <div class="single-team">
	                            <div class="logo">
	                            <span class="team-name"  id="awaylocation">test</span>
	                                <img src="{{ asset('img/nbalogo/58419c20a6515b1e0ad75a5c.png') }}" alt=""  id="teamaway">
	                            </div>
	                            <span class="team-name"  id="awaynickname">test</span>
	                        </div>
	                    </div>
	                    {{-- <span class="to-begin-time">
	                        Starting on
	                    </span> --}}
	                    <div class="part-timer timer" data-date="22 February 2023 9:56:00 GMT+01:00">
	                        <div class="single-time white-background">
	                            <span class="title"><b>PAW</b></span>
	                            <span class="number" id="paw"><b>$25</b></span>
	                            {{-- <span class="number day"><b>$25</b></span> --}}
	                        </div>
	                        <div class="single-time white-background">
	                            <span class="title"><b>Pre-Paid</b></span>
	                            <span class="number" id="prepaid"><b>$20</b></span>
	                            {{-- <span class="number hour"><b>$20</b></span> --}}
	                        </div>
	                        <div class="single-time white-background">
	                            <span class="title"><b>Y Day</b></span>
	                            <span class="number" id="yday"><b>3-0</b></span>
	                            {{-- <span class="number minute"><b>3-0</b></span> --}}
	                        </div>
	                        <div class="single-time white-background">
	                            <span class="title"><b>Streak</b></span>
	                            <span class="number" id="streak"><b>8-1</b></span>
	                            {{-- <span class="number second"><b>8-1</b></span> --}}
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
										<span class="team-name team-name-custom-font-size" id="home1location">Charlotte</span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome2">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home1nickname">undefined</span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx1_position" style="font-size: 18px;font-weight: bold;">100% ATS NBA BUD - Monday</span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 70px !important;" id="maincapper-image2">
									</div>
									<div class="col-md-3">
										<a href="#" id="CapperUrl1"><span class="team-name"><b  id="sdx1FirstName">James</b><br><b  id="sdx1LastName">James</b></span></a>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>PAW<br><p id="sdx1paw">9-1 L10</p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx1streak">9-1 L10</p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away1location">Charlotte</span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamaway2">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away1nickname">undefined</span>
									</div>
								</div>
							</div>
	                    </div>
						<!-- new layout 2ndbox -->
						<div class="single-upcoming-match"  id="display2" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home2location">Charlotte</span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome3">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home2nickname">undefined</span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx2_position" style="font-size: 18px;font-weight: bold;">100% ATS NBA BUD - Monday</span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image3">
									</div>
									<div class="col-md-3">
									<a href="#" id="CapperUrl2"><span class="team-name"><b  id="sdx2FirstName">James</b><br><b  id="sdx2LastName">James</b></span></a>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>PAW<br><p id="sdx2paw">9-1 L10</p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx2streak">9-1 L10</p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away2location">Charlotte</span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamaway3">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away2nickname">undefined</span>
									</div>
								</div>
							</div>
	                    </div>
						<!-- new layout 3rdbox -->
						<div class="single-upcoming-match"  id="display3" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home3location">Charlotte</span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome4">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home3nickname">undefined</span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
								<span class="team-name" id="sdx3_position" style="font-size: 18px;font-weight: bold;">100% ATS NBA BUD - Monday</span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image4">
									</div>
									<div class="col-md-3">
										<a href="#" id="CapperUrl3"><span class="team-name"><b  id="sdx3FirstName">James</b><br><b  id="sdx3LastName">James</b></span></a>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>PAW<br><p id="sdx3paw">9-1 L10</p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx3streak">9-1 L10</p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away3location">Charlotte</span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamaway4">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away3nickname">undefined</span>
									</div>
								</div>
							</div>
	                    </div>
						
						<!-- new layout 4thbox -->
						<div class="single-upcoming-match"  id="display4" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home4location">Charlotte</span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome5">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home4nickname">undefined</span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx4_position" style="font-size: 18px;font-weight: bold;">100% ATS NBA BUD - Monday</span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image5">
									</div>
									<div class="col-md-3">
									<a href="#" id="CapperUrl4"><span class="team-name"><b  id="sdx4FirstName">James</b><br><b  id="sdx4LastName">James</b></span></a>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>PAW<br><p id="sdx4paw">9-1 L10</p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx4streak">9-1 L10</p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away4location">Charlotte</span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamaway5">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away4nickname">undefined</span>
									</div>
								</div>
							</div>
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
	
	<!-- about end -->

	<!-- statics begin -->
<!-- 	<div class="statics">
	    <div class="container">
	        <div class="row">
	            <div class="col-xl-3 col-lg-3 col-md-6">
	                <div class="single-counter">
	                    <span class="number odometer" data-count="1854">0000</span>
	                    <span class="title">Project Finished</span>
	                </div>
	            </div>
	            <div class="col-xl-3 col-lg-3 col-md-6">
	                <div class="single-counter">
	                    <span class="number odometer" data-count="3254">0000</span>
	                    <span class="title">Line Of Coding</span>
	                </div>
	            </div>
	            <div class="col-xl-3 col-lg-3 col-md-6">
	                <div class="single-counter">
	                    <span class="number odometer" data-count="584">000</span>
	                    <span class="title">Award Won</span>
	                </div>
	            </div>
	            <div class="col-xl-3 col-lg-3 col-md-6">
	                <div class="single-counter">
	                    <span class="number odometer" data-count="1731">0000</span>
	                    <span class="title">Satisfied Clients</span>
	                </div>
	            </div>
	        </div>
	    </div>
	</div> -->
	<!-- statics end -->

	<!-- testimonial begin -->
	<!-- <div class="testimonial" id="testimonial">
	    <div class="container">
	        <div class="row justify-content-center">
	            <div class="col-xl-7 col-lg-7">
	                <div class="section-title">
	                    <h3>Feedback to Sportsdata Odds</h3>
	                </div>
	            </div>
	        </div>
	        <div class="row justify-content-center">
	            <div class="col-xl-8 col-lg-8">
	                <div class="testimonial-slider owl-carousel owl-theme">
	                    <div class="single-testimonial">
	                        <div class="part-img">
	                            <img src="{{ asset('img/Stefan.jpg') }}" alt="">
	                        </div>
	                        <div class="part-text">
	                            <i class="icon-for-quot fas fa-quote-left"></i>
	                            <p>Considers problems as a challenge and enjoys finding creative yet appropriate solutions. Sportsdata is able to work out his own solutions, but also works well with a group to solve problems. </p>
	                            <span class="position">
	                                Player
	                            </span>
	                            <span class="user-name">
	                                Stefan Combs
	                            </span>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	</div> -->
	<!-- testimonial end -->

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
		    	$('#short-desc').text(data.short_desc);
		    	$('#homelocation').text(data.homelocation);
        		$('#homenickname').text(data.homenickname);
		    	$('#awaylocation').text(data.awaylocation);
        		$('#awaynickname').text(data.awaynickname);
		    	$('#home1location').text(data.home1location);
        		$('#home1nickname').text(data.home1nickname);
		    	$('#away1location').text(data.away1location);
        		$('#away1nickname').text(data.away1nickname);
		    	$('#home2location').text(data.home2location);
        		$('#home2nickname').text(data.home2nickname);
		    	$('#away2location').text(data.away2location);
        		$('#away2nickname').text(data.away2nickname);
		    	$('#home3location').text(data.home3location);
        		$('#home3nickname').text(data.home3nickname);
		    	$('#away3location').text(data.away3location);
        		$('#away3nickname').text(data.away3nickname);
		    	$('#home4location').text(data.home4location);
        		$('#home4nickname').text(data.home4nickname);
		    	$('#away4location').text(data.away4location);
        		$('#away4nickname').text(data.away4nickname);
        		$('#sdx1_position').text(data.sdx1_position);
        		$('#sdx2_position').text(data.sdx2_position);
        		$('#sdx3_position').text(data.sdx3_position);
        		$('#sdx4_position').text(data.sdx4_position);
        		$('#sdx1streak').text(data.sdx1streak);
        		$('#sdx2streak').text(data.sdx2streak);
        		$('#sdx3streak').text(data.sdx3streak);
        		$('#sdx4streak').text(data.sdx4streak);
        		$('#paw').text('$' + data.paw);
        		$('#prepaid').text('$' + data.prepaid);
        		$('#yday').text(data.yday);
        		$('#streak').text(data.streak);
        		$('#mainCapperUrl').text(data.EcapersName);
        		$('#sdx1FirstName').text(data.sdx1FirstName);
        		$('#sdx1LastName').text(data.sdx1LastName);
        		$('#sdx2FirstName').text(data.sdx2FirstName);
        		$('#sdx2LastName').text(data.sdx2LastName);
        		$('#sdx3FirstName').text(data.sdx3FirstName);
        		$('#sdx3LastName').text(data.sdx3LastName);
        		$('#sdx4FirstName').text(data.sdx4FirstName);
        		$('#sdx4LastName').text(data.sdx4LastName);
        		$('#sdx1paw').text('$' + data.sdx1paw);
        		$('#sdx2paw').text('$' + data.sdx2paw);
        		$('#sdx3paw').text('$' + data.sdx3paw);
        		$('#sdx4paw').text('$' + data.sdx4paw);
				$('#mainCapperUrl').attr('href', data.mainCapperUrl);
				$('#buyticket').attr('href', data.mainCapperUrl);
				$('#CapperUrl1').attr('href', data.CapperUrl1);
				$('#CapperUrl2').attr('href', data.CapperUrl2);
				$('#CapperUrl3').attr('href', data.CapperUrl3);
				$('#CapperUrl4').attr('href', data.CapperUrl4);
        		$('#dateevent').text(data.NYTime1);
        		$('#timeevent').text(data.NYTime2);

				$("#display1").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl1;
				});
				$("#display2").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl2;
				});

				$("#display3").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl3;
				});

				$("#display4").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl4;
				});
				
				$("#main_display").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.mainCapperUrl;
				});



				if(data.sdx1FirstName === 'Add1' || data.sdx1FirstName === 'Add2' ||  data.sdx1FirstName === 'Add3' ||  data.sdx1FirstName === 'Add4')
				{
					$("#ads1").show();
					$("#display1").hide();
					$('#ads1_image').attr('src', '/img/ads/' + data.sdx1FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:', '/img/headshots/' + data.mainecapperAvatar);
					});
				}
				else{
					$("#ads1").hide();
					$("#display1").show();
				}
				if(data.sdx2FirstName === 'Add1' || data.sdx2FirstName === 'Add2' ||  data.sdx2FirstName === 'Add3' ||  data.sdx2FirstName === 'Add4')
				{
					$("#ads2").show();
					$("#display2").hide();
					$('#ads2_image').attr('src', '/img/ads/' + data.sdx2FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:', '/img/headshots/' + data.mainecapperAvatar);
					});
				}
				else{					
					$("#ads2").hide();
					$("#display2").show();
				}
				if(data.sdx3FirstName === 'Add1' || data.sdx3FirstName === 'Add2' ||  data.sdx3FirstName === 'Add3' ||  data.sdx3FirstName === 'Add4')
				{
					$("#ads3").show();
					$("#display3").hide();
					$('#ads3_image').attr('src', '/img/ads/' + data.sdx3FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:', '/img/headshots/' + data.mainecapperAvatar);
					});
				}
				else{					
					$("#ads3").hide();
					$("#display3").show();
				}
				if(data.sdx4FirstName === 'Add1' || data.sdx4FirstName === 'Add2' ||  data.sdx4FirstName === 'Add3' ||  data.sdx4FirstName === 'Add4')
				{
					$("#ads4").show();
					$("#display4").hide();
					$('#ads4_image').attr('src', '/img/ads/' + data.sdx4FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:', '/img/headshots/' + data.mainecapperAvatar);
					});
				}
				else{
					$("#ads4").hide();
					$("#display4").show();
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
				$('#teamhome').attr('src', '/img/'+ data.location +'/' +data.homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.location +'/' +data.homeImage);
				});
				$('#teamhome2').attr('src', '/img/'+ data.loc1 +'/' + data.team1homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1homeImage);
				});
				$('#teamhome3').attr('src', '/img/'+ data.loc2 +'/' + data.team2homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2homeImage);
				});
				$('#teamhome4').attr('src', '/img/'+ data.loc3 +'/' + data.team3homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3homeImage);
				});
				$('#teamhome5').attr('src', '/img/'+ data.loc4 +'/' + data.team4homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4homeImage);
				});
				$('#teamaway').attr('src', '/img/'+ data.location +'/' + data.awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.location +'/' + data.awayImage);
				});
				$('#teamaway2').attr('src', '/img/'+ data.loc1 +'/' + data.team1awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1awayImage);
				});
				$('#teamaway3').attr('src', '/img/'+ data.loc2 +'/' + data.team2awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2awayImage);
				});
				$('#teamaway4').attr('src', '/img/'+ data.loc3 +'/' + data.team3awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3awayImage);
				});
				$('#teamaway5').attr('src', '/img/'+ data.loc4 +'/' + data.team4awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4awayImage);
				});

				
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