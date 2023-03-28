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
	            </div>
	            <div class="col-xl-4 col-lg-4 d-xl-flex d-lg-flex d-block align-items-center">
	                <div>
	                    <div class="part-text">
	                        <h2>Every Edge Imagiable</h2>
	                        <p>Emporing Your Winning Experience. Start Your Winning Journey With The Real Time Odds From SportsData. Covering The Biggest Sports Events To Everyday Action Daily</p>
	                    </div>
	                    <a href="{{url('odds')}}" class="about-btn">Predict Now</a>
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
	            <div class="col-xl-6 col-lg-6 col-md-8">
	                <div class="section-title">
	                    <h2>Upcoming Match</h2>
	                    <p>Sportsdata Odds shows real time odds for betting with the higher stakes you can get. We place your bets in various bMakers to do highest liquidity</p>
	                </div>
	            </div>
	        </div>
	        <div class="row">
	            <div class="col-xl-6 col-lg-6">
	                <div class="single-match">
	                    <div class="part-head">
	                        <h5 class="match-title">BBPL 2019 Semi Final</h5>
	                        <span class="match-venue">Venue : Sher-e-Bangla National Stadium. Mirpur, Dhaka</span>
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
	                            <span class="versase">vs</span>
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
	                    <span class="to-begin-time">
	                        Starting on
	                    </span>
	                    <div class="part-timer timer" data-date="22 February 2023 9:56:00 GMT+01:00">
	                        <div class="single-time">
	                            <span class="number day">01</span>
	                            <span class="title">Days</span>
	                        </div>
	                        <div class="single-time">
	                            <span class="number hour">24</span>
	                            <span class="title">Hours</span>
	                        </div>
	                        <div class="single-time">
	                            <span class="number minute">48</span>
	                            <span class="title">Minutes</span>
	                        </div>
	                        <div class="single-time">
	                            <span class="number second">11</span>
	                            <span class="title">Seconds</span>
	                        </div>
	                    </div>
	                </div>
	            </div>
	            <div class="col-xl-6 col-lg-6">
	                <div class="upcoming-match-list">
	                    <div class="single-upcoming-match">
	                        <div class="single-team">
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/NHLTEAM/Arizona 2.png') }}" alt="">
	                            </div>
	                            <div class="part-text">
	                                <span class="team-name">
	                                    Arizona
	                                </span>
	                            </div>
	                        </div>
	                        <span class="versase">vs</span>
	                        <div class="single-team">
	                            <div class="part-text">
	                                <span class="team-name">
	                                    Boston
	                                </span>
	                            </div>
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/NHLTEAM/Boston 1.png') }}" alt="">
	                            </div>
	                        </div>
	                    </div>
	                    <div class="single-upcoming-match">
	                        <div class="single-team">
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/NHLTEAM/Chi Cubs 1.png') }}" alt="">
	                            </div>
	                            <div class="part-text">
	                                <span class="team-name">
	                                    Chi Cubs
	                                </span>
	                            </div>
	                        </div>
	                        <span class="versase">vs</span>
	                        <div class="single-team">
	                            <div class="part-text">
	                                <span class="team-name">
	                                    Chi Sox
	                                </span>
	                            </div>
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/NHLTEAM/Chi Sox 1.png') }}" alt="">
	                            </div>
	                        </div>
	                    </div>
	                    <div class="single-upcoming-match">
	                        <div class="single-team">
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/NHLTEAM/Cleveland 1.png') }}" alt="">
	                            </div>
	                            <div class="part-text">
	                                <span class="team-name">
	                                    Cleveland
	                                </span>
	                            </div>
	                        </div>
	                        <span class="versase">vs</span>
	                        <div class="single-team">
	                            <div class="part-text">
	                                <span class="team-name">
	                                   Colorado
	                                </span>
	                            </div>
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/NHLTEAM/Colorado.png') }}" alt="">
	                            </div>
	                        </div>
	                    </div>
	                    <div class="single-upcoming-match">
	                        <div class="single-team">
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/NHLTEAM/Detroit 2.png') }}" alt="">
	                            </div>
	                            <div class="part-text">
	                                <span class="team-name">
	                                    Detroit
	                                </span>
	                            </div>
	                        </div>
	                        <span class="versase">vs</span>
	                        <div class="single-team">
	                            <div class="part-text">
	                                <span class="team-name">
	                                   Texas
	                                </span>
	                            </div>
	                            <div class="part-logo">
	                                 <img src="{{ asset('img/NHLTEAM/Texas.png') }}" alt="">
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	        <div class="text-center">
	            <a href="#" class="vew-more-news bet-btn bet-btn-dark-light">
	                <i class="fas fa-redo"></i> See More match
	            </a>
	        </div>
	        <span class="text-special">
	            <b>Note:</b>  The timing of each match will depend on the weather conditions.
	        </span>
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
	<div class="testimonial" id="testimonial">
	    <div class="container">
	        <div class="row justify-content-center">
	            <div class="col-xl-7 col-lg-7">
	                <div class="section-title">
	                    <h3>Feedback to Sportsdata Odds</h3>
	                    <!-- <p>PerediOn shows real time odds for betting with the higher stakes you can get. We place your bets in various bMakers to do highest liquidity</p> -->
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
	               <!--      <div class="single-testimonial">
	                        <div class="part-img">
	                            <img src="{{ asset('img/Iona.jpg') }}" alt="">
	                        </div>
	                        <div class="part-text">
	                            <i class="icon-for-quot fas fa-quote-left"></i>
	                            <p>From a set of data, Sportsdata is able to establish a principle, or work out a rule, or suggest a reason for failure or success. Her analysis is always accurate and sometimes original. </p>
	                            <span class="position">
	                                Player
	                            </span>
	                            <span class="user-name">
	                                Iona Taylor
	                            </span>
	                        </div>
	                    </div>
	                    <div class="single-testimonial">
	                        <div class="part-img">
	                            <img src="{{ asset('img/Leslie.jpg') }}" alt="">
	                        </div>
	                        <div class="part-text">
	                            <i class="icon-for-quot fas fa-quote-left"></i>
	                            <p>Sportsdata has outstanding artistic or craft skills, bringing creativity and originality to the task. </p>
	                            <span class="position">
	                                Player
	                            </span>
	                            <span class="user-name">
	                                Leslie Sawyer
	                            </span>
	                        </div>
	                    </div> -->
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
	<!-- testimonial end -->

	<!-- download app begin -->
	<div class="download-app">
	    <div class="container">
	        <img class="shape" src="{{ asset('img/app-feature-bg.png') }}" alt="">
	        <div class="row justify-content-xl-between justify-content-lg-between justify-content-md-center">
	            <div class="col-xl-5 col-lg-5">
	                <div class="part-img">
	                    <img class="app" src="{{ asset('img/app.png') }}" alt="">
	                    <img class="app" src="{{ asset('img/app1.png') }}" alt="">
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

@endsection