
@extends('layouts.default')
@section('content')
@include('layouts.slider')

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
						<style>
							/* .part-head-brown::after{ 
								background: linear-gradient(160deg, #c6a97e, #c6a97e) !important;
							}

							.part-head-black::after{ 
								background: linear-gradient(160deg, #000000, #000000) !important;
							}

							.part-head-white::after{ 
								background: linear-gradient(160deg, #ffffff, #ffffff) !important;
							} */

							.container {
							max-width: 1360px !important; 
							}

							.part-head-custom { 
								background-image: none !important;
							}

							.part-head-custom::after{ 
								background: linear-gradient(160deg, #ffffff, #ffffff) !important;
								border: 6px solid rgb(255, 68, 0) !important;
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
							}
						</style>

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
	                                <img src="{{ asset('img/nbalogo/58419ceda6515b1e0ad75a6a.png') }}" alt="" id="teamhome">
	                            </div>
	                            <span class="team-name" id="home1">test</span>
	                        </div>
	                        <div class="match-details">
	                            <div class="match-time">
	                                <span class="date" id="dateevent">Fri 09 Oct 2019</span>
	                                <span class="time" id="timeevent">09:00 am</span>
	                            </div>
	                           <div class="d-flex flex-column">
									<img class="img-fluid rounded-circle d-block mx-auto" src="{{ asset('img/headshots/doc-sports.png') }}" alt="" id="maincapper-image" width="50">
									<a href="#" class="title my-4" id="EcapersName">Doc Sports</a>
							   </div>
	                            <div class="buttons">
	                                <a href="#" class="buy-ticket bet-btn bet-btn-dark-light">buy ticket</a>
	                            </div>
	                        </div>
	                        <div class="single-team">
	                            <div class="logo">
	                                <img src="{{ asset('img/nbalogo/58419c20a6515b1e0ad75a5c.png') }}" alt=""  id="teamaway">
	                            </div>
	                            <span class="team-name"  id="away1">test</span>
	                        </div>
	                    </div>
	                    {{-- <span class="to-begin-time">
	                        Starting on
	                    </span> --}}
	                    <div class="part-timer timer" data-date="22 February 2023 9:56:00 GMT+01:00">
	                        <div class="single-time">
	                            <span class="title"><b>PAW</b></span>
	                            <span class="number" id="paw"><b>$25</b></span>
	                            {{-- <span class="number day"><b>$25</b></span> --}}
	                        </div>
	                        <div class="single-time">
	                            <span class="title"><b>Pre-Paid</b></span>
	                            <span class="number" id="prepaid"><b>$20</b></span>
	                            {{-- <span class="number hour"><b>$20</b></span> --}}
	                        </div>
	                        <div class="single-time">
	                            <span class="title"><b>Y Day</b></span>
	                            <span class="number" id="yday"><b>3-0</b></span>
	                            {{-- <span class="number minute"><b>3-0</b></span> --}}
	                        </div>
	                        <div class="single-time">
	                            <span class="title"><b>Streak</b></span>
	                            <span class="number" id="streak"><b>8-1</b></span>
	                            {{-- <span class="number second"><b>8-1</b></span> --}}
	                        </div>
	                    </div>
	                </div>
	            </div>
	            <div class="col-12 col-sm-12 col-xl-6 col-lg-6 scroll-custom-mobile">
	                <div class="upcoming-match-list">
	                    <div class="single-upcoming-match">
	                        <div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-6 py-3">
										<img class="logo-team-img-fluid" width="60" height="60" src="{{ asset('img/nbalogo/58419b7da6515b1e0ad75a51.png') }}" alt=""  id="teamhome2">
									</div>
									<div class="col-md-6">
										<span class="team-name team-name-custom-font-size" id="home2">
											MAGIC
										</span>
									</div>
								</div>
							</div>
	                        {{-- <span class="versase">vs</span> --}}
							<div class="col">
								<div class="d-flex align-items-center black-border-data">
									<div class="px-0">
										<div class="d-flex flex-column">
											<a href="#">
												<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="{{ asset('img/headshots/bitler.png') }}" alt="" style="width: 50px !important;"  id="maincapper-image2">
												<small><span class="title" id="EcapersName2">Brian Bitler</span></small>
											</a>
										</div>
									</div>
									<div class="mx-2 px-0">
										<div class="black__border">
											<h6>
												<b>17-9<br>
													<hr class="my-1 hr-black-border">
													L26
												</b>
											</h6>
										</div>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-6">
										<span class="team-name team-name-custom-font-size" id="away2">
											BULLS
										</span>
									</div>
									<div class="col-md-6 py-3">
										<img class="logo-team-img-fluid" width="60" height="60" src="{{ asset('img/nbalogo/58419cf6a6515b1e0ad75a6b.png') }}" alt=""  id="teamaway2">
									</div>
								</div>
							</div>
	                    </div>
	                    <div class="single-upcoming-match">
	                        <div class="col">
								<div class="row align-items-center">
									<div class="col-md-6 py-3">
										 <img class="logo-team-img-fluid" width="60" height="60" src="{{ asset('img/nbalogo/58419bc5a6515b1e0ad75a56.png') }}" alt=""  id="teamhome3">
									</div>
									<div class="col-md-6">
										<span class="team-name team-name-custom-font-size" id="home3">
											TIMBERWOLVES
										</span>
									</div>
								</div>
							</div>
	                        {{-- <span class="versase">vs</span> --}}
							<div class="col">
								<div class="d-flex align-items-center black-border-data">
									<div class="px-0">
										<div class="d-flex flex-column">
											<a href="#">
												<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="{{ asset('img/headshots/jamesp.png') }}" alt="" style="width: 50px !important;"  id="maincapper-image3">
												<small><span class="title" id="EcapersName3">James Patrick</span></small>
											</a>
										</div>
									</div>
									<div class="mx-2 px-0">
										<div class="black__border">
											<h6>
												<b>3 of 4<br>
													<hr class="my-1 hr-black-border">
													Plus Days
												</b>
											</h6>
										</div>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-6">
										<span class="team-name team-name-custom-font-size" id="away3">
											WARRIORS
										</span>
									</div>
									<div class="col-md-6 py-3">
										<img class="logo-team-img-fluid" width="60" height="60" src="{{ asset('img/nbalogo/58419ce2a6515b1e0ad75a69.png') }}" alt=""  id="teamaway3">
									</div>
								</div>
							</div>
	                    </div>
	                    <div class="single-upcoming-match">
							<div class="col">
								<div class="row align-items-center">
									<div class="col-md-6 py-3">
										<img class="logo-team-img-fluid" width="78" height="78" src="{{ asset('img/nbalogo/58419cc8a6515b1e0ad75a67.png') }}" alt=""  id="teamhome4">
									</div>
									<div class="col-md-6">
										<span class="team-name team-name-custom-font-size" id="home4">
											KNICKS
										</span>
									</div>
								</div>
							</div>
	                        {{-- <span class="versase">vs</span> --}}
							<div class="col">
								<div class="d-flex align-items-center black-border-data evenly-col">
									<div class="px-0">
										<div class="d-flex flex-column">
											<a href="#">
												<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="{{ asset('img/headshots/jf_sm.png') }}" alt="" style="width: 50px !important;"  id="maincapper-image4">
												<small><span class="title" id="EcapersName4">Jim Feist</span></small>
											</a>
										</div>
									</div>
									<div class="mx-2 px-0">
										<div class="black__border">
											<h6>
												<b>4-0-L4
												</b>
											</h6>
										</div>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-6">
										<span class="team-name team-name-custom-font-size" id="away4">
										   SPURS
										</span>
									</div>
									<div class="col-md-6 py-3">
										 <img class="logo-team-img-fluid" width="60" height="60 " src="{{ asset('img/nbalogo/58419cbca6515b1e0ad75a66.png') }}" alt=""  id="teamaway4">
									</div>
								</div>
							</div>
	                    </div>
	                    <div class="single-upcoming-match">
	                        <div class="col">
								<div class="row align-items-center">
									<div class="col-md-6 py-3">
										 <img class="logo-team-img-fluid" width="60" height="60" src="{{ asset('img/nbalogo/58419ca3a6515b1e0ad75a64.png') }}" alt=""  id="teamhome5">
									</div>
									<div class="col-md-6">
										<span class="team-name team-name-custom-font-size" id="home5">
											76ERS
										</span>
									</div>
								</div>
							</div>
	                        {{-- <span class="versase">vs</span> --}}
							<div class="col">
								<div class="d-flex align-items-center black-border-data">
									<div class="px-0">
										<div class="d-flex flex-column">
											<a href="#">
												<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="{{ asset('img/headshots/Nellys_sm.png') }}" alt="" style="width: 50px !important;"  id="maincapper-image5">
												<small><span class="title" id="EcapersName5">Joe D'Amico</span></small>
											</a>
										</div>
									</div>
									<div class="mx-2 px-0">
										<div class="black__border" style="width: 130% !important;">
											<h6>
												<b>3 Winning<br>
													<hr class="my-1 hr-black-border">
													Weeks
												</b>
											</h6>
										</div>
									</div>
								</div>
							</div>
	                        <div class="col">
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-6">
										<span class="team-name team-name-custom-font-size" id="away5">
										   PISTON
										</span>
									</div>
									<div class="col-md-6 py-3">
										 <img class="logo-team-img-fluid" width="78" height="70" alt=""  id="teamaway5">
									</div>
								</div>
							</div>
	                    </div>
	                </div>
	            </div>
	        </div>

	        <!--<div class="row">
	            <div class="col-xl-6 col-lg-6">
	                <div class="single-match">
	                    <div class="part-head">
							<div class="row align-items-center black-border-data">
								<div class="col-md-2">
									<img class="img-fluid" src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="">
								</div>
								<div class="col-md-10">
									<h5 class="match-title mt-3 mt-md-0">NBA Tuesday 'Play-in' OVER/<br>UNDER from King Creole</h5>
	                        		{{-- <span class="match-venue">Venue : Sher-e-Bangla National Stadium. Mirpur, Dhaka</span> --}}
								</div>
							</div>
	                    </div>
	                    <div class="part-team">
	                        <div class="single-team">
	                            <div class="logo">
	                                <img src="{{ asset('img/NHLTEAM/Arizona 2.png') }}" alt="">
	                            </div>
	                            <span class="team-name">Arizona</span>
	                        </div>
	                        <div class="match-details">
	                            <div class="match-time">
	                                <span class="date">Fri 09 Oct 2019</span>
	                                <span class="time">09:00 am</span>
	                            </div>
	                           <div class="d-flex flex-column">
									<img class="img-fluid rounded-circle w-50 d-block mx-auto" src="{{ asset('img/headshots/doc-sports.png') }}" alt="">
									<a href="https://www.playbooksports.com/Docs-Sports" class="title my-4">Doc Sports</a>
							   </div>
	                            <div class="buttons">
	                                <a href="#" class="buy-ticket bet-btn bet-btn-dark-light">buy ticket</a>
	                            </div>
	                        </div>
	                        <div class="single-team">
	                            <div class="logo">
	                                <img src="{{ asset('img/NHLTEAM/Baltimore 1.png') }}" alt="">
	                            </div>
	                            <span class="team-name">Baltimore</span>
	                        </div>
	                    </div>
	                    {{-- <span class="to-begin-time">
	                        Starting on
	                    </span> --}}
	                    <div class="part-timer timer" data-date="22 February 2023 9:56:00 GMT+01:00">
	                        <div class="single-time">
	                            <span class="title"><b>PAW</b></span>
	                            <span class="number"><b>$25</b></span>
	                            {{-- <span class="number day"><b>$25</b></span> --}}
	                        </div>
	                        <div class="single-time">
	                            <span class="title"><b>Pre-Paid</b></span>
	                            <span class="number"><b>$20</b></span>
	                            {{-- <span class="number hour"><b>$20</b></span> --}}
	                        </div>
	                        <div class="single-time">
	                            <span class="title"><b>Y Day</b></span>
	                            <span class="number"><b>3-0</b></span>
	                            {{-- <span class="number minute"><b>3-0</b></span> --}}
	                        </div>
	                        <div class="single-time">
	                            <span class="title"><b>Streak</b></span>
	                            <span class="number"><b>8-1</b></span>
	                            {{-- <span class="number second"><b>8-1</b></span> --}}
	                        </div>
	                    </div>
	                </div>
	            </div>
	            <div class="col-xl-6 col-lg-6">
	                <div class="upcoming-match-list">
	                    <div class="single-upcoming-match">
	                        <div class="single-team">
	                            <div class="part-logo">
	                                 <img class="img-fluid" src="{{ asset('img/nbalogo/58419b7da6515b1e0ad75a51.png') }}" alt="">
	                            </div>
	                            <div class="part-text">
	                                <span class="team-name">
	                                    MAGIC
	                                </span>
	                            </div>
	                        </div>
	                        {{-- <span class="versase">vs</span> --}}
							<div class="d-flex align-items-center black-border-data">
								<div class="col-md-6 px-0">
									<div class="d-flex flex-column">
										<a href="https://www.playbooksports.com/Brian-Bitler">
											<img class="img-fluid d-block mx-auto w-50 rounded-circle mb-2" src="{{ asset('img/headshots/bitler.png') }}" alt="">
											<small><span class="title">Brian Bitler</span></small>
										</a>
									</div>
								</div>
								<div class="col-md-6">
									<h6>
										<b>17-9<br>
											L26
										</b>
									</h6>
								</div>
							</div>
	                        <div class="single-team">
	                            <div class="part-text">
	                                <span class="team-name">
	                                	BULLS
	                                </span>
	                            </div>
	                            <div class="part-logo">
	                                 <img class="img-fluid" src="{{ asset('img/nbalogo/58419cf6a6515b1e0ad75a6b.png') }}" alt="">
	                            </div>
	                        </div>
	                    </div>
	                    <div class="single-upcoming-match">
	                        <div class="single-team">
	                            <div class="part-logo">
	                                 <img class="img-fluid" src="{{ asset('img/nbalogo/58419bc5a6515b1e0ad75a56.png') }}" alt="">
	                            </div>
	                            <div class="part-text">
	                                <span class="team-name">
	                                    TIMBERWOLVES
	                                </span>
	                            </div>
	                        </div>
	                        {{-- <span class="versase">vs</span> --}}
							<div class="d-flex align-items-center black-border-data">
								<div class="col-md-6 px-0">
									<div class="d-flex flex-column">
										<a href="https://www.playbooksports.com/James-Patrick">
											<img class="img-fluid d-block mx-auto w-50 rounded-circle mb-2" src="{{ asset('img/headshots/jamesp.png') }}" alt="">
											<small><span class="title">James Patrick</span></small>
										</a>
									</div>
								</div>
								<div class="col-md-6">
									<h6>
										<b>3 of 4<br>
											Plus Days
										</b>
									</h6>
								</div>
							</div>
	                        <div class="single-team">
	                            <div class="part-text">
	                                <span class="team-name">
	                                    WARRIORS
	                                </span>
	                            </div>
	                            <div class="part-logo">
	                                 <img class="img-fluid" src="{{ asset('img/nbalogo/58419ce2a6515b1e0ad75a69.png') }}" alt="">
	                            </div>
	                        </div>
	                    </div>
	                    <div class="single-upcoming-match">
	                        <div class="single-team">
	                            <div class="part-logo">
	                                 <img class="img-fluid" src="{{ asset('img/nbalogo/58419cc8a6515b1e0ad75a67.png') }}" alt="">
	                            </div>
	                            <div class="part-text">
	                                <span class="team-name">
	                                    KNICKS
	                                </span>
	                            </div>
	                        </div>
	                        {{-- <span class="versase">vs</span> --}}
							<div class="d-flex align-items-center black-border-data">
								<div class="col-md-6 px-0">
									<div class="d-flex flex-column">
										<a href="https://www.playbooksports.com/Jim-Feist">
											<img class="img-fluid d-block mx-auto w-50 rounded-circle mb-2" src="{{ asset('img/headshots/jf_sm.png') }}" alt="">
											<small><span class="title">Jim Feist</span></small>
										</a>
									</div>
								</div>
								<div class="col-md-6">
									<h6>
										<b>4-0-L4
										</b>
									</h6>
								</div>
							</div>
	                        <div class="single-team">
	                            <div class="part-text">
	                                <span class="team-name">
	                                   SPURS
	                                </span>
	                            </div>
	                            <div class="part-logo">
	                                 <img class="img-fluid" src="{{ asset('img/nbalogo/58419cbca6515b1e0ad75a66.png') }}" alt="">
	                            </div>
	                        </div>
	                    </div>
	                    <div class="single-upcoming-match">
	                        <div class="single-team">
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/nbalogo/58419ca3a6515b1e0ad75a64.png') }}" alt="">
	                            </div>
	                            <div class="part-text">
	                                <span class="team-name">
	                                    76ERS
	                                </span>
	                            </div>
	                        </div>
	                        {{-- <span class="versase">vs</span> --}}
							<div class="d-flex align-items-center black-border-data">
								<div class="col-md-6 px-0">
									<div class="d-flex flex-column">
										<a href="https://www.playbooksports.com/Joe-D'Amico">
											<img class="img-fluid d-block mx-auto w-50 rounded-circle mb-2" src="{{ asset('img/headshots/Nellys_sm.png') }}" alt="">
											<small><span class="title">Joe D'Amico</span></small>
										</a>
									</div>
								</div>
								<div class="col-md-6">
									<h6>
										<b>3 Winning<br>
											Weeks
										</b>
									</h6>
								</div>
							</div>
	                        <div class="single-team">
	                            <div class="part-text">
	                                <span class="team-name">
	                                   PISTON
	                                </span>
	                            </div>
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/nbalogo/58419c4ca6515b1e0ad75a5f.png') }}" alt="">
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>-->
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
				var home = data.home;
				var away = data.away;
				var home2 = data.event1_home;
				var away2 = data.event1_away;
				var home3 = data.event2_home;
				var away3 = data.event2_away;
				var home4 = data.event3_home;
				var away4 = data.event3_away;
				var home5 = data.event4_home;
				var away5 = data.event5_away;
				var paw = data.paw;
				var prepaid = data.prepaid;
				var yday = data.yday;
				var streak = data.streak;
				var EcapersName = data.EcapersName;
				var EcapersName2 = data.EcapersName1;
				var EcapersName3 = data.EcapersName2;
				var EcapersName4 = data.EcapersName3;
				var EcapersName5 = data.EcapersName4;
        		var maincapperImage = data.maincapperimage; 
        		var maincapperImage2 = data.avatar1image; 
        		var maincapperImage3 = data.avatar2image; 
        		var maincapperImage4 = data.avatar3image; 
        		var maincapperImage5 = data.avatar4image; 
        		var teamhome = data.Apihomeimage; 
        		var teamhome2 = '/img/nbalogo/' + data.team1homeImage; 
        		var teamhome3 = '/img/nbalogo/' + data.team2homeImage; 
        		var teamhome4 = '/img/nbalogo/' + data.team3homeImage; 
        		var teamhome5 = '/img/nbalogo/' + data.team4homeImage; 
        		var teamaway = data.Apiawayimage; 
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
		    	$('#home1').text(home);
        		$('#away1').text(away);
		    	$('#home2').text(home2);
        		$('#away2').text(away2);
		    	$('#home3').text(home3);
        		$('#away3').text(away3);
		    	$('#home4').text(home4);
        		$('#away4').text(away4);
		    	$('#home5').text(home5);
        		$('#away5').text(away5);
        		$('#paw').text('$' + paw);
        		$('#prepaid').text('$' + prepaid);
        		$('#yday').text(yday);
        		$('#streak').text(streak);
        		$('#EcapersName').text(EcapersName);
        		$('#EcapersName2').text(EcapersName2);
        		$('#EcapersName3').text(EcapersName3);
        		$('#EcapersName4').text(EcapersName4);
        		$('#EcapersName5').text(EcapersName5);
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