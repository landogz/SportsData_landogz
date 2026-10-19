@unless(!empty($skipHomeSlider))
@include('layouts.slider')
@endunless
<link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ @filemtime(public_path('css/home.css')) ?: 1 }}">
<style type="text/css">
	/* @font-face {
  font-family: myFirstFont;
  src: url(Cursed.ttf);
} */
@import url("https://fonts.googleapis.com/css2?family=Silkscreen&display=swap");
.cdsports{
    
    width: 100%;
    height: 100%;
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

@media only screen and (max-width: 600px) {
.banner-button li{
	padding: 10px 0px !important;
}	
.banner .banner-content .banner-button ul li {
    display: unset;
    margin-right: unset;
}
.banner .banner-content .banner-button ul li a {
    
    margin: 10px 20px;
}
}

</style>

{{-- <link rel="stylesheet" href="https://www.playbooksports.com/sdexperts/assets/css/style.css"> --}}

<link rel="stylesheet" href="https://www.playbooksports.com/sdexperts/assets/css/animate.css">
<link rel="stylesheet" href="https://www.playbooksports.com/sdexperts/assets/css/animate.min.css">

<div id="winloss" style="margin-top:50px;">
	<div class="row justify-content-center" id="marquee">
				<div class="container" style="padding-left: 0px;    padding-right: 0px;">
					<div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;    margin-bottom: 30px; ">
						<div class="container" style="background-color: white;    padding: 3px;">
							<div class="row" style="align-items: center;justify-content: center;    border: 4px solid #001E5F;margin-left: 0px;margin-right: 0px;">
								<div class="col-md-5">
									<div>
										<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;">
											SDXPERTS
										</h2>
									</div>
								</div>
								<div class="col-md-2">
									<div>
										<img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
									</div>
								</div>
								<div class="col-md-5">
									<div style="">
										<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;">
											MARQUEE
										</h2>
									</div>
								</div>
							</div>
					</div>
					<div class="container" style="    display: none;">
							<div class="row" style="align-items: center;justify-content: center;">
								<div class="col-md-12">
									<div>
										<h5 id="magic_modal" style="color: white;margin-top: 20px;/* padding: 20px; */text-align: center;cursor: pointer;">Magic Marquee Metrics</h5>
									</div>
								</div>
							</div>
					</div>
				</div>
	</div>
</div>

	<!-- upcoming match begin -->
	<div class="upcoming-match" id="spotlight"  style="margin-top:50px;">
	    <div class="container">
	        <div class="row justify-content-center">
				<div class="d-flex" id="marquee_title" style="width: 100%;">
	            <div class="col-sm-6col-xl-6 col-lg-6 col-md-6 " >
	                <!-- <div class="section-title">
	                    <h2>SPORTSDATA</h2>
	                    <p>SDXperts Feature Team</p>
	                </div> -->
	                <div class="single-match box-shadow-none" id="main_display"  style="cursor: pointer;">
		                <div class="part-head part-head-custom">
							<div class="row align-items-center">
								<div class="col-md-2 pr-0">
									<div style="overflow: hidden;">
										<img width="100" height="auto" class="" style="" src="{{ asset('img/logos/nba.png') }}" alt="" id="league_img">
									</div>
								</div>
								<div class="col-md-10">
										<h5 class="match-title mt-3 mt-md-0" id="short-desc"></h5>
									</div>
								</div>
							
						</div>
					</div>
	            </div>

	            <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
	                  <div class="container_score">
	                  	<div class="col-heading row_score">					      
					      <h1><span id="day"></span><br><span id="dateyes"></span></h1>
					    </div>
					    <div class="row_score" style="height: 139px;">
					      <div class="col col-heading">
					        <h1> Wins </h1>
					      </div>
					      <div class="col col-display" id="scoreHome" style="width: 70px; padding: 22px 0px; margin-top: 9px;font-family: Poppins !important;">{{ $winCount }}</div>
					    </div>
					    <div class="row_score" style="height: 139px;">
					      <div class="col col-heading">
					        <h1> Loss </h1>
					      </div>
					      <div class="col col-display" id="scoreGuest"  style="width: 70px; padding: 22px 0px; margin-top: 9px;font-family: Poppins !important;">{{ $lossCount }}</div>
					    </div>
					    <div class="col-heading row_score">					      
					      <h1 ><a href="/alltime"  style="color:white !important;" >ALL<br>TIME</a></h1>
					    </div>
					  </div>
	            </div>
			</div>


				
	        </div>
			<div style="text-align:center;" id="featured_loading"></div>
			<div class="row"  id="featured">
	            <div class="col-12 col-sm-12 col-xl-6 col-lg-6">
	                <div class="single-match box-shadow-none" id="main_display"  style="cursor: pointer;">
					<!-- 	<div class="part-head part-head-custom">
						<div class="row align-items-center">
							<div class="col-md-2 pr-0">
								<div style="overflow: hidden;">
									<img width="100" height="auto" class="" style="" src="{{ asset('img/logos/nba.png') }}" alt="" id="league_img">
								</div>
							</div>
							<div class="col-md-10">
									<h5 class="match-title mt-3 mt-md-0" id="short-desc"></h5>
								</div>
							</div>
							
						</div> -->
						<div class="part-team" id="left-side">
	                        <div class="single-team">
	                            <span class="team-name"  id="awaylocation"></span>
	                            <div class="logo">
	                                <img src="{{ asset('/img/nbalogo/noimage.png') }}" alt=""  id="teamaway">
	                            </div>
	                            <span class="team-name"  id="awaynickname"></span>
	                        </div>
	                        <div class="match-details">
	                            <div class="match-time">
	                                <span class="date" id="dateevent"></span>
	                                <span class="time" id="timeevent"></span>
	                            </div>
	                           <div class="d-flex flex-column">
									<img class="img-fluid rounded-circle d-block mx-auto" src="{{ asset('/img/nbalogo/noimage.png') }}" alt="" id="maincapper-image" width="50" style="width: 90px !important;    margin-top: 80px;">
									<a href="#" class="title" id="mainCapperUrl" style="margin-top: 45px;"></a>
							   </div>
	                            <div class="buttons">
	                                <a href="#" class="buy-ticket bet-btn bet-btn-dark-light" style="background-color:rgb(255, 68, 0) !important" id="buyticket">buy ticket</a>
	                            </div>
	                        </div>
	                        <div class="single-team"> 
	                            <span class="team-name" id="homelocation"></span>
	                            <div class="logo">
	                                <img src="{{ asset('img/nbalogo/noimage.png') }}" alt="" id="teamhome">
	                            </div>
	                            <span class="team-name" id="homenickname"></span>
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
	                        	<img class="logo-team-img-fluid" width="60" height="60" src="" alt="" id="result" style="margin: auto auto !important;">
	                            <span class="title ydays"><b>Y Day</b></span>
	                            <span class="number ydays" id="yday"><b></b></span>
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
						
						
						
						
						<!-- new layout 1stbox -->
						<div class="single-upcoming-match" id="display1" style="cursor: pointer;">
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
										<img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result1">
										<span class="team-name" id="result1_text"><b>PAW<br><p id="sdx1paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx1streak"></p></b></span>
									</div>
								</div>
							</div>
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
	                    </div>
	                    <div class="single-upcoming-match" id="ads1"  style="cursor: pointer;" >
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add1.png') }}" alt="" id="ads1_image" >
	                    </div>
						<!-- new layout 2ndbox -->
						<div class="single-upcoming-match"  id="display2" style="cursor: pointer;">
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
										<img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result2">
										<span class="team-name" id="result2_text"><b>PAW<br><p id="sdx2paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx2streak"></p></b></span>
									</div>
								</div>
							</div>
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
	                    </div>
	                    <div class="single-upcoming-match" id="ads2"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add2.png') }}" alt="" id="ads2_image"  >
	                    </div>
						<!-- new layout 3rdbox -->
						<div class="single-upcoming-match"  id="display3" style="cursor: pointer;">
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
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
								<span class="team-name" id="sdx3_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="https://devexperts.sportsdataodds.com/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image4">
									</div>
									<div class="col-md-3">
										<a href="#" id="CapperUrl3"><span class="team-name"><b  id="sdx3FirstName"></b><br><b  id="sdx3LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result3">
										<span class="team-name" id="result3_text"><b>PAW<br><p id="sdx3paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx3streak"></p></b></span>
									</div>
								</div>
							</div>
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
	                    </div>
	                    <div class="single-upcoming-match" id="ads3"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add3.png') }}" alt="" id="ads3_image"  >
	                    </div>
						
						<!-- new layout 4thbox -->
						<div class="single-upcoming-match"  id="display4" style="cursor: pointer;">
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
										<img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result4">
										<span class="team-name" id="result4_text"><b>PAW<br><p id="sdx4paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx4streak"></p></b></span>
									</div>
								</div>
							</div>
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
	                    </div>
						<div class="single-upcoming-match" id="ads4"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add4.png') }}" alt="" id="ads4_image"  >
	                    </div>

					</div>

					<!-- 1st mobile  -->
					<div  id="display1_mobile" style="cursor: pointer;">  
						<div class="home-container">
					        <div class="home-container1">
					          <div class="home-container2">
					            <h1 class="home-text"  id="sdx1_position_mobile"></h1>
					          </div>
					          <div class="home-container3">
					            <div class="home-container4">
					              <img src="/img/nbalogo/ATL.png" alt="" id="teamaway2_mobile" loading="lazy" class="home-image" />
					              <img  src="/img/nbalogo/CHA.png" alt="" id="teamhome2_mobile" loading="lazy" class="home-image1" />
					            </div>
					            <div class="home-container5">
					              <img src="/img/headshots/louLacerna.jpg" alt="image" class="home-image2"  id="maincapper-image2_mobile"/>
					              <span class="home-text1"><b  id="sdx1FirstName_mobile"></b><br><b  id="sdx1LastName_mobile"></b></span>
					            </div>
					            <div class="home-container6">
					              <div class="home-container7">
									<img class="" width="80" src="" alt="" id="result1_mobile">
					                <h1 class="home-text2" id="sdx1paw_mobile">$30</h1>
					                <h1 class="home-text3"><p>STREAK</p><p   id="sdx1streak_mobile">24-6 NBA</p></h1>
					              </div>
					            </div>
					          </div>
					        </div>
					      </div>
						<!-- <div class="page-container">
								<div class="page-container4"><h1 class="page-text"  id="sdx1_position_mobile"></h1></div>
								<div class="page-container1">
									<div class="page-container2">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway2_mobile">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome2_mobile">
									</div>
									<div class="page-container3">
										<div class="page-container5">
										<div class="page-container6">
											<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image2_mobile">
											<span class="page-text1"><b  id="sdx1FirstName_mobile"></b><br><b  id="sdx1LastName_mobile"></b></span>
										</div>
										<div class="page-container7">
											<img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result1_mobile">
											<h2 class="page-text3" id="sdx1paw_mobile">$30</h2>
											<h1 class="page-text2"><p>STREAK</p><p   id="sdx1streak_mobile">24-6 NBA</p></h1>
										</div>
										</div>
									</div>
								</div>
						</div> -->
					</div>
					
					<!-- 2nd mobile -->
					<div  id="display2_mobile" style="cursor: pointer;">  
						<div class="home-container">
					        <div class="home-container1">
					          <div class="home-container2">
					            <h1 class="home-text"  id="sdx2_position_mobile"></h1>
					          </div>
					          <div class="home-container3">
					            <div class="home-container4">
					              <img src="/img/nbalogo/ATL.png" alt="" id="teamaway3_mobile" loading="lazy" class="home-image" />
					              <img  src="/img/nbalogo/CHA.png" alt="" id="teamhome3_mobile" loading="lazy" class="home-image1" />
					            </div>
					            <div class="home-container5">
					              <img src="/img/headshots/louLacerna.jpg" alt="image" class="home-image2"  id="maincapper-image3_mobile"/>
					              <span class="home-text1"><b  id="sdx2FirstName_mobile"></b><br><b  id="sdx2LastName_mobile"></b></span>
					            </div>
					            <div class="home-container6">
					              <div class="home-container7">
									<img  class="" width="80" src="" alt="" id="result2_mobile">
					                <h1 class="home-text2" id="sdx2paw_mobile">$30</h1>
					                <h1 class="home-text3"><p>STREAK</p><p   id="sdx2streak_mobile">24-6 NBA</p></h1>
					              </div>
					            </div>
					          </div>
					        </div>
					      </div>

					<!-- 	<div class="page-container">
							<div class="page-container4"><h1 class="page-text"  id="sdx2_position_mobile"></h1></div>
							<div class="page-container1">
							<div class="page-container2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway3_mobile">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome3_mobile">
							</div>
							<div class="page-container3">
								<div class="page-container5">
								<div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image3_mobile">
									<span class="page-text1"><b  id="sdx2FirstName_mobile"></b><br><b  id="sdx2LastName_mobile"></b></span>
								</div>
								<div class="page-container7">
									<img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result2_mobile">
									<h2 class="page-text3" id="sdx2paw_mobile">$30</h2>
									<h1 class="page-text2"><p>STREAK</p><p   id="sdx2streak_mobile">24-6 NBA</p></h1>
								</div>
								</div>
							</div>
							</div>
						</div> -->
					</div>
					<!-- 3rd mobile -->
					<div  id="display3_mobile" style="cursor: pointer;">  
						<div class="home-container">
					        <div class="home-container1">
					          <div class="home-container2">
					            <h1 class="home-text"  id="sdx3_position_mobile"></h1>
					          </div>
					          <div class="home-container3">
					            <div class="home-container4">
					              <img src="/img/nbalogo/ATL.png" alt="" id="teamaway4_mobile" loading="lazy" class="home-image" />
					              <img  src="/img/nbalogo/CHA.png" alt="" id="teamhome4_mobile" loading="lazy" class="home-image1" />
					            </div>
					            <div class="home-container5">
					              <img src="/img/headshots/louLacerna.jpg" alt="image" class="home-image2"  id="maincapper-image4_mobile"/>
					              <span class="home-text1"><b  id="sdx3FirstName_mobile"></b><br><b  id="sdx3LastName_mobile"></b></span>
					            </div>
					            <div class="home-container6">
					              <div class="home-container7">
									<img  class="" width="80"  src="" alt="" id="result3_mobile">
					                <h1 class="home-text2" id="sdx3paw_mobile">$30</h1>
					                <h1 class="home-text3"><p>STREAK</p><p   id="sdx3streak_mobile">24-6 NBA</p></h1>
					              </div>
					            </div>
					          </div>
					        </div>
					      </div>

						<!-- <div class="page-container">
								<div class="page-container4"><h1 class="page-text"  id="sdx3_position_mobile"></h1></div>
							<div class="page-container1">
							<div class="page-container2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway4_mobile">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome4_mobile">
							</div>
							<div class="page-container3">
								<div class="page-container5">
								<div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image4_mobile">
									<span class="page-text1"><b  id="sdx3FirstName_mobile"></b><br><b  id="sdx3LastName_mobile"></b></span>
								</div>
								<div class="page-container7">
									<img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result3_mobile">
									<h2 class="page-text3" id="sdx3paw_mobile">$30</h2>
									<h1 class="page-text2"><p>STREAK</p><p   id="sdx3streak_mobile">24-6 NBA</p></h1>
								</div>
								</div>
							</div>
							</div>
						</div> -->
					</div>
					<!-- 4th mobile -->
					<div  id="display4_mobile" style="cursor: pointer;">  
						<div class="home-container">
					        <div class="home-container1">
					          <div class="home-container2">
					            <h1 class="home-text"  id="sdx4_position_mobile"></h1>
					          </div>
					          <div class="home-container3">
					            <div class="home-container4">
					              <img src="/img/nbalogo/ATL.png" alt="" id="teamaway5_mobile" loading="lazy" class="home-image" />
					              <img  src="/img/nbalogo/CHA.png" alt="" id="teamhome5_mobile" loading="lazy" class="home-image1" />
					            </div>
					            <div class="home-container5">
					              <img src="/img/headshots/louLacerna.jpg" alt="image" class="home-image2"  id="maincapper-image5_mobile"/>
					              <span class="home-text1"><b  id="sdx4FirstName_mobile"></b><br><b  id="sdx4LastName_mobile"></b></span>
					            </div>
					            <div class="home-container6">
					              <div class="home-container7">
									<img  class="" width="80"  src="" alt="" id="result4_mobile">
					                <h1 class="home-text2" id="sdx4paw_mobile">$30</h1>
					                <h1 class="home-text3"><p>STREAK</p><p   id="sdx4streak_mobile">24-6 NBA</p></h1>
					              </div>
					            </div>
					          </div>
					        </div>
					      </div>
					      
						<!-- <div class="page-container">
								<div class="page-container4"><h1 class="page-text"  id="sdx4_position_mobile"></h1></div>
							<div class="page-container1">
							<div class="page-container2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway5_mobile">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome5_mobile">
							</div>
							<div class="page-container3">
								<div class="page-container5">
								<div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image5_mobile">
									<span class="page-text1"><b  id="sdx4FirstName_mobile"></b><br><b  id="sdx4LastName_mobile"></b></span>
								</div>
								<div class="page-container7">
									<img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result4_mobile">
									<h2 class="page-text3" id="sdx4paw_mobile">$30</h2>
									<h1 class="page-text2"><p>STREAK</p><p   id="sdx4streak_mobile">24-6 NBA</p></h1>
								</div>
								</div>
							</div>
							</div>
						</div> -->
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
	
	

	   
	<div id="winloss" style="margin-top:50px;">
		<div class="row justify-content-center" id="winners">
					<div class="container" style="padding-left: 0px;    padding-right: 0px;">
						<div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;    margin-bottom: 30px;">
							<div class="container" style="background-color: white;  padding: 3px;">
								<div class="row" style="align-items: center;justify-content: center;height: 195.820px; border: 4px solid #001E5F;margin-left: 0px;margin-right: 0px;">
									<div class="col-md-5">
										<div>
											<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;">
												Y'DAY
											</h2>
										</div>
									</div>
									<div class="col-md-2">
										<div>
											
											<div class="prd-breadcrumb">
												<div class="container">
													<div class="brd-content">
														<div class="page-direction">
															<ul  style="position: relative;z-index: 99;">
																<li>
																	<span class="icon"><i class="fa-solid fa-house"></i></span>
																	<span class="text">Home</span>
																</li>
																<li>
																	<span class="icon" style="color:white;">></span> 
																	<a href="https://www.playbooksports.com/sdexperts/">
																		<span class="text">Experts</span>
																	</a>
																	
																</li>
															</ul>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-5">
										<div style="">
											<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;">
												WINNERS
											</h2>
										</div>
									</div>
								</div>
						</div>
					</div>
		</div>
	</div>

	  <!-- bettor ranking begin -->
	  <div class="authority bettor-ranking" style="display: block;padding: 0px 0 !important;">
		{{-- <div class="global-shape style-3">
			<img src="assets/img/shapes/shape-1.png" alt="" data-aos="fade-left" data-aos-duration="500" data-aos-offset="200" data-aos-easing="ease-in" data-aos-delay="400">
		</div> --}}
	
		<div class="ranking-control" style="display:none;">
			<ul class="nav nav-pills" id="rank-tab" role="tablist">
				<li class="nav-item" role="presentation">
					<button class="nav-link active" id="rank-all-tab" data-bs-toggle="pill" data-bs-target="#rank-all" type="button" role="tab" aria-controls="rank-all" aria-selected="true">Yesterday Tickets</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="rank-win-tab" data-bs-toggle="pill" data-bs-target="#rank-win" type="button" role="tab" aria-controls="rank-win" aria-selected="false">Quick Look</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="rank-lose-tab" data-bs-toggle="pill" data-bs-target="#rank-lose" type="button" role="tab" aria-controls="rank-lose" aria-selected="false">Last 30 Days</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="rank-90-tab" data-bs-toggle="pill" data-bs-target="#rank-90" type="button" role="tab" aria-controls="rank-90" aria-selected="false">Overall</button>
				</li>
				<!-- <li class="nav-item" role="presentation">
					<button class="nav-link" id="rank-lose-tab" data-bs-toggle="pill" data-bs-target="#rank-lose" type="button" role="tab" aria-controls="rank-lose" aria-selected="false">NFL Leaders</button>
				</li> -->
			</ul>
		</div>
		<div class="container ran-cont">
			<div class="tab-content" id="rank-tabContent">
				<div class="tab-pane fade show active" id="rank-all" role="tabpanel" aria-labelledby="rank-all-tab">
					<div class="all-members">
							<div id="capper-container"  class="row g-lg-0 g-5" style="margin-top: 50px;justify-content:center;">
								<!-- Dynamically populated capper data will go here -->
							</div>
					</div>
				</div>
				<div class="tab-pane fade" id="rank-win" role="tabpanel" aria-labelledby="rank-win-tab">
					<div class="all-members">
						<div class="row g-lg-0 g-5">
							<div id="capper-container_1" class="row">
								<!-- Dynamically populated capper data will go here -->
							</div>


						</div>
					</div>
				</div>
				<div class="tab-pane fade" id="rank-lose" role="tabpanel" aria-labelledby="rank-lose-tab">
					<div class="all-members">
						<div class="row g-lg-0 g-5">
							<div id="capper-container_2" class="row">
								<!-- Dynamically populated capper data will go here -->
							</div>
						</div>
					</div>
				</div>
				<div class="tab-pane fade" id="rank-90" role="tabpanel" aria-labelledby="rank-90-tab">
					<div class="all-members">
						<div class="row g-lg-0 g-5">
							<div id="capper-container_3" class="row">
								<!-- Dynamically populated capper data will go here -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- bettor ranking end -->

	<div id="winloss" style="margin-top:50px;">
		<div class="row justify-content-center" id="results">
					<div class="container" style="padding-left: 0px;    padding-right: 0px;">
						<div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;    margin-bottom: 30px;">
							<div class="container" style="background-color: white;  padding: 3px;">
								<div class="row" style="align-items: center;justify-content: center;height: 195.820px; border: 4px solid #001E5F;margin-left: 0px;margin-right: 0px;">
									<div class="col-md-5">
										<div>
											<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;">
												RESULTS
											</h2>
										</div>
									</div>
									<div class="col-md-2">
									<div>
										<img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
									</div>
								</div>
								<div class="col-md-5">
									<div style="">
										<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;">
											CENTER
										</h2>
									</div>
								</div>
								</div>
						</div>
					</div>
		</div>
	</div>
	
	   <div class="container win_loss desktop" style="height: 300px;padding: 20px 0px;">
		  <div class="row justify-content-center">
			 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
				<div class="container_score1">
					<div class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;   padding-bottom: 25px;   ">
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;">SDXperts {{ $sdxrecordDate }}</h2>
							</div>
						</div>
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
							</div>
						</div>
					</div>
					<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Wins </h1>
							</div>
							<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px;    font-family: Poppins !important;  ">{{ $sdxwinCounts }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Loss </h1>
							</div>
							<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important; ">{{ $sdxlossCounts }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 40%;">
							<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $sdxprofit }}</div>
						</div>
					</div>
				</div>
			 </div>
			 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
				 <div class="container_score1">
					<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;   padding-bottom: 25px;   ">
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;" class="minutes_date">2 Mins Reports {{ $twominrecordDate }}</h2>
							</div>
						</div>
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading" style="display:none;">
								<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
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
					<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Wins </h1>
							</div>
							<div class="col col-display minutes_win" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important; ">{{ $twominwinCount }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Loss </h1>
							</div>
							<div class="col col-display minutes_loss" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important; ">{{ $twominlossCount }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 40%;">
							<div class="col col-display profit_text minutes_profit" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $twominprofit }}</div>
						</div>
					</div>
				</div>
			 </div>
		  </div>
	   </div>
	
	   <div class="container win_loss desktop" style=" height: 300px; padding: 20px 0px; ">
		  <div class="row justify-content-center">
			 
			  <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;" >
				  <div class="container_score1">
					<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around; padding-bottom: 25px;     ">
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;">Marquee {{ $formattedRecordDate_per }}</h2>
							</div>
						</div>
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
							</div>
						</div>
					</div>
					<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Wins </h1>
							</div>
							<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;">{{ $winCount_per }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Loss </h1>
							</div>
							<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important; ">{{ $lossCount_per }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 40%;">
							<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $profit_per }}</div>
						</div>
					</div>
				</div>
				
				 </div>
			 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
				 <div class="container_score1">
					<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;  padding-bottom: 25px;    ">
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;" class="core_date">4 Core {{ $fourcorerecordDate }}</h2>
							</div>
						</div>
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								{{-- <h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2> --}}
							</div>
							<div class="select">
								<select name="format" id="format" onchange="handleSelection_sport(this)">
									<option value="4core" {{ $twominsport == '4core' ? 'selected' : '' }}>4 Core Overall</option>
									<option value="NFL_core" {{ $twominsport == 'NFL_core' ? 'selected' : '' }}>NFL</option>
									<option value="CFB_core" {{ $twominsport == 'CFB_core' ? 'selected' : '' }}>CFB</option>
									<option value="NBA_core" {{ $twominsport == 'NBA_core' ? 'selected' : '' }}>NBA</option>
									<option value="CBB_core" {{ $twominsport == 'CBB_core' ? 'selected' : '' }}>CBB</option>
									<option onclick="window.location.href='/alltime'" value="alltime">All Time</option>
								</select>
							</div>
							
						</div>
					</div>
					<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Wins </h1>
							</div>
							<div class="col col-display core_win" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;  ">{{ $fourcorewinCount }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Loss </h1>
							</div>
							<div class="col col-display core_loss" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important; ">{{ $fourcorelossCount }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 40%;">
							<div class="col col-display profit_text core_profit" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;     font-family: Times New Roman;">Y'Day Profit<br>{{ $fourcoreprofit }}</div>
						</div>
					</div>
				</div>
				
			 </div>
		  </div>
	   </div>
	
	
	   <div class="container win_loss mobile" style="height: 300px;padding: 0px 0px;">
		  <div class="row justify-content-center">
			 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
				<div class="container_score1">
					<div class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;   padding-bottom: 25px;   ">
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;">SDXperts {{ $sdxrecordDate }}</h2>
							</div>
						</div>
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
							</div>
						</div>
					</div>
					<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Wins </h1>
							</div>
							<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px;    font-family: Poppins !important;">{{ $sdxwinCounts }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Loss </h1>
							</div>
							<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;  ">{{ $sdxlossCounts }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 40%;">
							<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $sdxprofit }}</div>
						</div>
					</div>
				</div>
			 </div>
			 
			 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;" >
				  <div class="container_score1">
					<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around; padding-bottom: 25px;     ">
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;">Marquee {{ $formattedRecordDate_per }}</h2>
							</div>
						</div>
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
							</div>
						</div>
					</div>
					<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Wins </h1>
							</div>
							<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;">{{ $winCount_per }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Loss </h1>
							</div>
							<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;">{{ $lossCount_per }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 40%;">
							<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $profit_per }}</div>
						</div>
					</div>
				</div>
				
			</div>
		  </div>
	   </div>
	
	   <div class="container win_loss mobile" style=" height: 300px; padding: 20px 0px; ">
		  <div class="row justify-content-center">
			 
			 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
				 <div class="container_score1">
					<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;   padding-bottom: 25px;   ">
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" class="minutes_date_mobile" style="text-align: center;font-weight: bold;">2 Mins Reports {{ $twominrecordDate }}</h2>
							</div>
						</div>
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading" style="display:none;">
								<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
							</div>
							<div class="select">
								<select name="format" id="format" onchange="handleSelection_sport(this)">
									<option value="2mins" {{ $twominsport == '2mins' ? 'selected' : '' }}>2 Mins Overall</option>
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
					<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Wins </h1>
							</div>
							<div class="col col-display minutes_win_mobile" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;">{{ $twominwinCount }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Loss </h1>
							</div>
							<div class="col col-display minutes_loss_mobile" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important; ">{{ $twominlossCount }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 40%;">
							<div class="col col-display profit_text minutes_profit_mobile" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $twominprofit }}</div>
						</div>
					</div>
				</div>
			 </div>
			 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
				 <div class="container_score1">
					<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;  padding-bottom: 25px;    ">
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								<h2 id="" style="text-align: center;font-weight: bold;" class="core_date_mobile">4 Core {{ $fourcorerecordDate }}</h2>
							</div>
						</div>
						<div class="row_score performance_height" style="height: 50px;">
							<div class="col col-heading">
								{{-- <h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2> --}}
							</div>
							
							<div class="select">
								<select name="format" id="format" onchange="handleSelection_sport(this)">
									<option value="4core" {{ $twominsport == '4core' ? 'selected' : '' }}>4 Core Overall</option>
									<option value="NFL_core" {{ $twominsport == 'NFL_core' ? 'selected' : '' }}>NFL</option>
									<option value="CFB_core" {{ $twominsport == 'CFB_core' ? 'selected' : '' }}>CFB</option>
									<option value="NBA_core" {{ $twominsport == 'NBA_core' ? 'selected' : '' }}>NBA</option>
									<option value="CBB_core" {{ $twominsport == 'CBB_core' ? 'selected' : '' }}>CBB</option>
									<option onclick="window.location.href='/alltime'" value="alltime">All Time</option>
								</select>
							</div>
						</div>
					</div>
					<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Wins </h1>
							</div>
							<div class="col col-display core_win_mobile" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important; ">{{ $fourcorewinCount }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 30%;">
							<div class="col col-heading">
								<h1> Loss </h1>
							</div>
							<div class="col col-display core_loss_mobile" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important; ">{{ $fourcorelossCount }}</div>
						</div>
						<div class="row_score" style="height: 139px;width: 40%;">
							<div class="col col-display profit_text core_profit_mobile" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;     font-family: Times New Roman;">Y'Day Profit<br>{{ $fourcoreprofit }}</div>
						</div>
					</div>
				</div>
				
			 </div>
		  </div>
	   </div>
	

</div>

		<!-- about begin -->
	<div class="about">
	    <div class="container">
	        <div class="row no-gutters">
	            <div class="col-xl-8 col-lg-8">
	                <div class="part-img">
					@if($homeSettings->Image && $homeSettings->Image != '0')
	                            <img src="{{ asset('storage/' . $homeSettings->Image) }}" alt="Background">
							@else
							<img src="{{ asset('img/about2.jpg') }}" alt="Background">
	                    @endif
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
						<div style="background: white; border: 2px solid #000; border-radius: 15px; padding: 15px;margin: 25px; text-align: center; margin-top: 20px;">
	                                    <h3 style="color: #FF4500; font-weight: bold; font-size: 1.5rem; margin-bottom: 10px;">{{ $homeSettings->Title ?? '' }}</h3>
										@if($teamData->league_abbreviation && $teamData->sport_name)
	                                        <h4 style="color: #000; font-weight: bold; font-size: 1.3rem; margin-bottom: 15px;">{{ $homeSettings->Description ?? '' }}</h4>
	                                    @endif
	                                    <h5 style="color: #0066CC; font-weight: bold; font-size: 1.2rem; margin: 0;">{{ strtoupper($teamData->team_fullname ?? $teamData->team_name) }}</h5>
	                                    @if($teamData->logo)
	                                        <div style="margin-top: 15px;">
	                                            <img src="{{ asset($teamData->logo) }}" alt="{{ $teamData->team_name }}" style="max-width: 120px; max-height: 120px; object-fit: contain;">
	                                        </div>
	                                    @endif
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
	                   <a href="https://www.ipsports.net/ecps/ecapper_store/product_info.php?PRODUCT_ID=4100417&SITE_ID=0" target="_blank" > 
						<img class="app" src="{{ asset('img/app3.png') }}" alt=""></a>
	                    <img class="app" src="{{ asset('img/app.png') }}" alt="" onclick="window.open('https://www.ipsports.net/ecps/ecapper_store/product_info.php?PRODUCT_ID=4100417&SITE_ID=0', '_blank');" style="cursor: pointer;">

	                </div>
	            </div>
	            <div class="col-xl-6 col-lg-7 col-md-10 d-xl-flex d-lg-flex d-block align-items-xl-baseline align-items-lg-center">
	                <div>
	                    <div class="part-text">
	                        <h4>Marc Lawrence's Playbook Sports Handicapping</h4>
	                        <h3>PLAYBOOKSPORTS PUBLICATIONS</h3>
	                        <p>PlaybookSports Is Your Source For Fresh Winning Information Get Into The Game ... Get Into The Know ... Every Edge Imaginable</p>
	                        <a href="https://www.playbooksports.com/index_store.php" target="_blank" class="vew-more-news bet-btn bet-btn-dark-light">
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
                                <img src="{{ asset('img/last2_0526.png') }}" alt="">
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


<!-- Modal -->
<div class="modal fade" id="scrollModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Close Button (Top Right) -->
            <button type="button" class="modal-close-btn btn-close-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            
            <div class="modal-header"  style="    flex-direction: column;    align-items: center;margin-top: 30px;">
                <img src="{{ asset('img/SportsData_NFL.png') }}" alt="Profile Image">
                <h5 class="ms-3" style="text-align: center;">Discover more from SportsData.com</h5>
            </div>
             <!-- Form to handle input and buttons -->
			 <form id="modalForm" action="" method="GET">
                <div class="modal-body">
                    <input id="emailInput" type="email" name="email" class="form-control mb-3" placeholder="Type your email..." required>
                </div>
                <div class="modal-footer" >
					<button type="button" class="btn btn-secondary btn-close-custom-close" >Continue reading</button>
                    <button id="registerBtn" class="btn btn-warning" type="submit" formaction="{{ url('register') }}" style="background: #ff6000 !important; color: #fff;">Register</button>
                    <button id="signInBtn" class="btn btn-primary" type="submit" formaction="{{ url('login') }}">Sign in</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
													<img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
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

