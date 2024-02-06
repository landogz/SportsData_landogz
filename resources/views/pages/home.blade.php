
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
.upcoming-match{
	margin-top: 30px ;
}

.white-background:hover {
    background-color: white; /* Change background color on hover */
    border-color: rgb(255, 68, 0); /* Change border color on hover */
	border: 2px solid gray;
}

.white-background:hover span {
    color: rgb(255, 68, 0) !important; /* Change text color of spans inside .white-background on hover */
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
								.col-md-4{
									width:33% !important;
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
	<div class="upcoming-match" id="upcoming_match">
	    <div class="container">
	        <div class="row justify-content-center">
	            <div class="col-sm-12 col-xl-6 col-lg-6 col-md-8">
	                <div class="section-title">
	                    <h2>SPORTSDATA SPOTLIGHT</h2>
	                    <p>Today's Feature SDXperts Matchups</p>
	                </div>
	            </div>
	        </div>

			<div class="row">
	            <div class="col-12 col-sm-12 col-xl-6 col-lg-6">
	                <div class="single-match box-shadow-none">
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
	                            <span class="team-name" id="homelocation">CLEVELAND</span>
	                            <div class="logo">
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
									<a href="#" class="title my-4" id="EcapersName">Doc Sports</a>
							   </div>
	                            <div class="buttons">
	                                <a href="#" class="buy-ticket bet-btn bet-btn-dark-light" style="background-color:rgb(255, 68, 0) !important">buy ticket</a>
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
						<!-- new layout 1stbox -->
						<div class="single-upcoming-match">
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
							</div  style="width: 55%;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image2">
									</div>
								</div>
							</div>
							<div style="width:55%;">
								<div class="align-items-center custom-reverse-mobile">
									<div class="col-md-12 py-0">
										<span class="team-name" id="sdx1_position" style="font-size: 18px;font-weight: bold;">100% ATS NBA BUD - Monday</span>
									</div>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-4 py-3">
										<span class="team-name team-name-custom-font-size"><b  id="sdx1FirstName">James</b><br><b  id="sdx1LastName">James</b></span>
									</div>
									<div class="col-md-4 py-3">
										<span class="team-name" id="home2"><b>PAW<br>$20</b></span>
									</div>
									<div class="col-md-4 py-3" style="
										">
										<span class="team-name" id="home2"><b>STREAK<br>9-1 L10<b></b></b></span>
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
						<div class="single-upcoming-match">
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
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image3">
									</div>
								</div>
							</div>
							<div  style="width: 55%;">
								<div class="align-items-center custom-reverse-mobile">
									<div class="col-md-12 py-0">
										<span class="team-name" id="sdx2_position" style="font-size: 18px;font-weight: bold;">100% ATS NBA BUD - Monday</span>
									</div>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-4 py-3">
										<span class="team-name team-name-custom-font-size"><b  id="sdx2FirstName">James</b><br><b  id="sdx2LastName">James</b></span>
									</div>
									<div class="col-md-4 py-3">
										<span class="team-name" id="home3"><b>PAW<br>$20</b></span>
									</div>
									<div class="col-md-4 py-3" style="
										">
										<span class="team-name" id="home3"><b>STREAK<br>9-1 L10<b></b></b></span>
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
						<div class="single-upcoming-match">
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
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image4">
									</div>
								</div>
							</div>
							<div  style="width: 55%;">
								<div class="align-items-center custom-reverse-mobile">
									<div class="col-md-12 py-0">
										<span class="team-name" id="sdx3_position" style="font-size: 18px;font-weight: bold;">100% ATS NBA BUD - Monday</span>
									</div>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-4 py-3">
										<span class="team-name team-name-custom-font-size"><b  id="sdx3FirstName">James</b><br><b  id="sdx3LastName">James</b></span>
									</div>
									<div class="col-md-4 py-3">
										<span class="team-name" id="home4"><b>PAW<br>$20</b></span>
									</div>
									<div class="col-md-4 py-3" style="
										">
										<span class="team-name" id="home4"><b>STREAK<br>9-1 L10<b></b></b></span>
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
						<div class="single-upcoming-match">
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
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image5">
									</div>
								</div>
							</div>
							<div style="width: 55%;">
								<div class="align-items-center custom-reverse-mobile">
									<div class="col-md-12 py-0">
										<span class="team-name" id="sdx4_position" style="font-size: 18px;font-weight: bold;">100% ATS NBA BUD - Monday</span>
									</div>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-4 py-3">
										<span class="team-name team-name-custom-font-size"><b  id="sdx4FirstName">James</b><br><b  id="sdx4LastName">James</b></span>
									</div>
									<div class="col-md-4 py-3">
										<span class="team-name" id="home5"><b>PAW<br>$20</b></span>
									</div>
									<div class="col-md-4 py-3" style="
										">
										<span class="team-name" id="home5"><b>STREAK<br>9-1 L10<b></b></b></span>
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
	                <i class="fas fa-redo"></i> See More match
	            </a>
	        </div>
	        <span class="text-special">
	            <b>Note:</b>  The timing of each match will depend on the weather conditions.
	        </span>

			<div class="text-center">
				<a href="{{url('odds')}}" class="about-btn">Predict Now</a>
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
		$.ajax({
		    url: '/fetch-data',
		    type: 'GET',
    		dataType: 'json', // expected data type of the response
		    success: function(response) {
				// Assuming response is an array with one item
				var data = response[0];

				var id = data.id;
				var short_desc = data.short_desc;
				var league = data.league;
				var league_img ='/img/logos/' +  data.sport_image;
				var homelocation = data.homelocation;
				var homenickname = data.homenickname;
				var awaylocation = data.awaylocation;
				var awaynickname = data.awaynickname;
				var home1location = data.home1location;
				var home1nickname = data.home1nickname;
				var away1location = data.away1location;
				var away1nickname = data.away1nickname;
				var home2location = data.home2location;
				var home2nickname = data.home2nickname;
				var away2location = data.away2location;
				var away2nickname = data.away2nickname;
				var home3location = data.home3location;
				var home3nickname = data.home3nickname;
				var away3location = data.away3location;
				var away3nickname = data.away3nickname;
				var home4location = data.home4location;
				var home4nickname = data.home4nickname;
				var away4location = data.away4location;
				var away4nickname = data.away4nickname;
				var sdx1_position = data.sdx1_position;
				var sdx2_position = data.sdx2_position;
				var sdx3_position = data.sdx3_position;
				var sdx4_position = data.sdx4_position;
				var paw = data.paw;
				var prepaid = data.prepaid;
				var yday = data.yday;
				var streak = data.streak;
				var EcapersName = data.EcapersName;
				var sdx1FirstName = data.sdx1FirstName;
				var sdx1LastName = data.sdx1LastName;
				var sdx2FirstName = data.sdx2FirstName;
				var sdx2LastName = data.sdx2LastName;
				var sdx3FirstName = data.sdx3FirstName;
				var sdx3LastName = data.sdx3LastName;
				var sdx4FirstName = data.sdx4FirstName;
				var sdx4LastName = data.sdx4LastName;
        		var maincapperImage = '/img/headshots/' + data.mainecapperAvatar; 
        		var maincapperImage2 = '/img/headshots/' + data.EcapersName1Avatar; 
        		var maincapperImage3 = '/img/headshots/' + data.EcapersName2Avatar; 
        		var maincapperImage4 = '/img/headshots/' + data.EcapersName3Avatar; 
        		var maincapperImage5 = '/img/headshots/' + data.EcapersName4Avatar; 
        		var teamhome = '/img/nbalogo/' +data.homeImage; 
        		var teamhome2 = '/img/nbalogo/' + data.team1homeImage; 
        		var teamhome3 = '/img/nbalogo/' + data.team2homeImage; 
        		var teamhome4 = '/img/nbalogo/' + data.team3homeImage; 
        		var teamhome5 = '/img/nbalogo/' + data.team4homeImage; 
        		var teamaway = '/img/nbalogo/' + data.awayImage; 
        		var teamaway2 =  '/img/nbalogo/' + data.team1awayImage; 
        		var teamaway3 =  '/img/nbalogo/' + data.team2awayImage; 
        		var teamaway4 =  '/img/nbalogo/' + data.team3awayImage; 
        		var teamaway5 =  '/img/nbalogo/' + data.team4awayImage; 
				var eventDate = new Date(data.eventdate);

				 // Format the date as "FRI 09 OCT 2019"
				 var formattedDate = formatDate(eventDate, 'ddd DD MMM YYYY');
				console.log(formattedDate);

				// Format the time as "09:00 AM"
				var formattedTime = formatDate(eventDate, 'hh:mm A');
				console.log(formattedTime);


		    	$('#short-desc').text(league + ' -  ' + short_desc);
		    	$('#homelocation').text(homelocation);
        		$('#homenickname').text(homenickname);
		    	$('#awaylocation').text(awaylocation);
        		$('#awaynickname').text(awaynickname);
		    	$('#home1location').text(home1location);
        		$('#home1nickname').text(home1nickname);
		    	$('#away1location').text(away1location);
        		$('#away1nickname').text(away1nickname);
		    	$('#home2location').text(home2location);
        		$('#home2nickname').text(home2nickname);
		    	$('#away2location').text(away2location);
        		$('#away2nickname').text(away2nickname);
		    	$('#home3location').text(home3location);
        		$('#home3nickname').text(home3nickname);
		    	$('#away3location').text(away3location);
        		$('#away3nickname').text(away3nickname);
		    	$('#home4location').text(home4location);
        		$('#home4nickname').text(home4nickname);
		    	$('#away4location').text(away4location);
        		$('#away4nickname').text(away4nickname);
        		$('#sdx1_position').text(sdx1_position);
        		$('#sdx2_position').text(sdx2_position);
        		$('#sdx3_position').text(sdx3_position);
        		$('#sdx4_position').text(sdx4_position);
        		$('#paw').text('$' + paw);
        		$('#prepaid').text('$' + prepaid);
        		$('#yday').text(yday);
        		$('#streak').text(streak);
        		$('#EcapersName').text(EcapersName);
        		$('#sdx1FirstName').text(sdx1FirstName);
        		$('#sdx1LastName').text(sdx1LastName);
        		$('#sdx2FirstName').text(sdx2FirstName);
        		$('#sdx2LastName').text(sdx2LastName);
        		$('#sdx3FirstName').text(sdx3FirstName);
        		$('#sdx3LastName').text(sdx3LastName);
        		$('#sdx4FirstName').text(sdx4FirstName);
        		$('#sdx4LastName').text(sdx4LastName);
        		$('#dateevent').text(formattedDate);
        		$('#timeevent').text(formattedTime);

				$('#maincapper-image').attr('src', maincapperImage).on('error', function() {
            console.error('Error loading maincapper image:', maincapperImage);
        });
		$('#maincapper-image2').attr('src', maincapperImage2).on('error', function() {
            console.error('Error loading maincapper image:', maincapperImage2);
        });
		$('#maincapper-image3').attr('src', maincapperImage3).on('error', function() {
            console.error('Error loading maincapper image:', maincapperImage3);
        });
		$('#maincapper-image4').attr('src', maincapperImage4).on('error', function() {
            console.error('Error loading maincapper image:', maincapperImage4);
        });
		$('#maincapper-image5').attr('src', maincapperImage5).on('error', function() {
            console.error('Error loading maincapper image:', maincapperImage5);
        });
		$('#league_img').attr('src', league_img).on('error', function() {
            console.error('Error loading maincapper image:', league_img);
        });
		$('#teamhome').attr('src', teamhome).on('error', function() {
            console.error('Error loading maincapper image:', teamhome);
        });
		$('#teamhome2').attr('src', teamhome2).on('error', function() {
            console.error('Error loading maincapper image:', teamhome2);
        });
		$('#teamhome3').attr('src', teamhome3).on('error', function() {
            console.error('Error loading maincapper image:', teamhome3);
        });
		$('#teamhome4').attr('src', teamhome4).on('error', function() {
            console.error('Error loading maincapper image:', teamhome4);
        });
		$('#teamhome5').attr('src', teamhome5).on('error', function() {
            console.error('Error loading maincapper image:', teamhome5);
        });
		$('#teamaway').attr('src', teamaway).on('error', function() {
            console.error('Error loading maincapper image:', teamaway);
        });
		$('#teamaway2').attr('src', teamaway2).on('error', function() {
            console.error('Error loading maincapper image:', teamaway2);
        });
		$('#teamaway3').attr('src', teamaway3).on('error', function() {
            console.error('Error loading maincapper image:', teamaway3);
        });
		$('#teamaway4').attr('src', teamaway4).on('error', function() {
            console.error('Error loading maincapper image:', teamaway4);
        });
		$('#teamaway5').attr('src', teamaway5).on('error', function() {
            console.error('Error loading maincapper image:', teamaway5);
        });
		    },
		    error: function(xhr, status, error) {
        // Handle error response
        console.error(xhr.responseText); // Log the error response to the console
        // You can display an error message or take other actions as needed
    }
		});




	});

// Function to format the date and time in Eastern Standard Time (EST)
function formatDate(date, format) {
    var options = {
      year: 'numeric',
      month: 'short',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
      hour12: true,
      timeZone: 'America/New_York' // Set the time zone to Eastern Standard Time (EST)
    };

    return format.replace(/(YYYY|MMM|DD|ddd|hh|mm|A)/g, function(match) {
      switch (match) {
        case 'YYYY':
          return date.toLocaleDateString('en-US', options).split(',')[2];
        case 'MMM':
          return date.toLocaleDateString('en-US', options).split(' ')[0];
        case 'DD':
          return ('0' + date.getDate()).slice(-2); // Pad with leading zero if needed
        case 'ddd':
          return date.toLocaleDateString('en-US', options).split(',')[0];
        case 'hh':
          return ('0' + date.getHours()).slice(-2); // Pad with leading zero if needed
        case 'mm':
          return ('0' + date.getMinutes()).slice(-2); // Pad with leading zero if needed
        case 'A':
          return date.toLocaleTimeString('en-US', options).split(' ')[1];
        default:
          return match;
      }
    });
  }
</script>

@endsection