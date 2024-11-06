<style>
    @media only screen and (max-width: 600px) {
.box-top-3{
    display: none !important;
}
.box-lightblue-col-top {
    padding: 1rem 1rem 1rem 1rem !important;
    margin: 0rem 1rem 1rem 1rem;
}

.box-lightblue-col-bottom{
    padding: 1rem 1rem 1rem 1rem !important ;
    margin: 0rem 1rem 1rem 1rem;
}
h4.interactive {
    font-size: 19px;
    padding: 0rem !important;
}
.table-contents-header{
    margin-top: -47px;
}
.in-this-issue-below-row a {
    text-decoration: underline;
}
}
.box-top-3{
    display: flex;
}



.col-heading h2{
	font-family: "Times New Roman", Times, serif;
}
.container_score { 
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    max-width: 100%;
    max-height: 100%;
    background: #001E5F;
    border-radius: 12px;
    border: 3px solid #FF4500;
    display: flex;
    align-self: center;
    justify-content: space-around;
    align-items: center;
    color: white;
    padding: 18px 50px;
    gap: 30px;
    box-shadow: 0px 0px 3px black;
    height: 100%;
}

.container_score1 { 
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    max-width: 100%;
    max-height: 100%;
    background: #001E5F;
    border-radius: 12px;
    border: 3px solid #FF4500;
    display: flex;
    align-self: center;
    justify-content: space-around;
    align-items: center;
    color: white;
    padding: 10px 50px;
    /* gap: 30px; */
    box-shadow: 0px 0px 3px black;
    /* height: 100%; */
    flex-direction: column;
}
.row_score {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    height: 100%;
}
.col-heading h1 {
  font-family: "Verdana";
  font-style: normal;
  font-weight: 700;
  font-size: 30px;
  line-height: 27px;
  text-align: center;

  color: white;
}
.col-display {
    height: 100%;
    background: white;
    border-radius: 5px;
    font-family: "Poppins", cursive;
    font-style: normal;
    font-weight: bold;
    font-size: 46px;
    line-height: 38px;
    text-align: center;
    color: black;
    border: 3px solid #FF6600;
}

@media only screen and (max-width: 600px) {
	.section-title h2 {
        font-size: 28px;
        margin-top: -7px;
        margin-top: 0px !important;
        padding: 0px !important;
    }

	.win_loss{
    	height: 477px !important;
	}
	
.upcoming-match .single-match .part-team .match-details .buttons a {
    display: inline-block;
    width: 110px;
    height: 40px;
    line-height: 40px;
    font-size: 12px;
    padding: 0;
}

	#mainCapperUrl{
		margin-top: 34px !important;
		margin-bottom: 34px !important;
	}
	#maincapper-image{
	width: 90px !important;
}

.col-heading h1 {
    font-size: 20px;
    line-height: 31px;
}
.container_score{
    padding: 20px 20px;
    height: 116px;
        gap: 13px;
}
.col-display{
    font-size: 32px;
    line-height: 40px;

}
#scoreHome,#scoreGuest{
	/* width: 50px !important; */
    padding: 7px 0px !important;
    margin-top: 0px !important;
    line-height: 40px !important;
}
.row_score{
	    height: 100px !important;padding-bottom: 6px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.date {
    font-size: 19px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.time {
    font-size: 26px;
}

.upcoming-match .single-match .part-team {
    padding: 0px 8px 8px !important;
}

.upcoming-match .single-match .part-team .single-team .logo {
    width: 80px;
}


.upcoming-match .single-match .part-head {
    padding: 11px 10px;
}

.upcoming-match .single-match .part-team .match-details .buttons a, .upcoming-match .single-match .to-begin-time {
        display: block !important;
        margin-bottom: 20px;
    }

	.section-title{
	padding:20px 40px !important;
}
.container_score1{	
    padding: 10px 10px;
}
.container_score1 h2{
	margin-top:0px  !important;
    margin-bottom: 0px !important;
	padding:5px !important;
	font-size: 17px;
}
.performance_height{
	height: 50px !important;
}
.profit_text{
	font-size:19px !important;
}
.col-md-2 {
        width: 30%;
    }
	.col-md-10 {
        width: 50%;
        padding: 5px;
    }
	#timeevent{
		font-size: 23px;
	}
	.title_top{
		padding-bottom: 0px !important;
	}

    .box-violet-top {
    margin: 0rem 1rem;
}
#first_image{
    max-width: 64%;

}

}

</style>
<div class="sports-data-table-contents-wrapper">

    <div class="sports-data-division-wrapper">
        <div class="sports-data-header">
            <h2>SportsData CFB Playoff</h2>
        </div>
        <div class="box-lightblue-top box-top-3"  style="display: none;">
            <div class="row">
              <div class="col-md-6">
                <h6 class="text-start ms-2">VOLUME 3 • SPORTSDATA INTERACTIVE</h6>
              </div>
              <div class="col-md-6">
                <h6 class="text-end me-2">SEPTEMBER 2023</h6>
              </div>
            </div>
          </div> 

          <div class="row">
            <div class="col-md-5">
                <div class="box-violet-top">
                    <div class="row">
                      <div class="col-md-12">
                        <img id="first_image" src="{{ asset('img/helmets/sportsdata3.png') }}" class="d-block mx-auto" alt="Image">
                      </div> 
                      {{-- <div class="col-md-9">
                          <h4 class="sportsdata"><i>Sportsdata</i></h4>
                          <p class="sportsdata-subtitle">Sports Investing Thru Science</p>
                      </div> --}}
                    </div>
                </div>

                <div class="row align-items-center box-top-3">
                  <div class="col-10 col-sm-10 col-md-8">
                      <div class="box-hr-line mt-2">
                        <div class="box-lightblue-small mt-2">
                          <ul class="list-unstyled">
                            <li><h6>COACHES DATA</h6></li>
                            <li><h6>CONFERENCE DATA</h6></li>
                          </ul>
                        </div>
                      </div>
                  </div>
                  <div class="col-2 col-sm-2 col-md-4">
                      <div class="border-line2-narrow"></div>
                      <div class="mt-2 mb-2">
                        <div class="mt-2 mb-2">
                            <div class="row">
                              <div class="col-md-8">
                                  <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="checkCircle1" checked=""    >
                                    <label class="custom-control-label" for="checkCircle1"></label>
                                  </div>
                              </div>
                              <div class="col-md-4 checkbox-borderr"></div>
                            </div>
                        </div>
                      </div>
                      <div class="border-line2-wide"></div>
                  </div>
                </div>
                <div class="row align-items-center box-top-3">
                  <div class="col-10 col-sm-10 col-md-8">
                      <div class="box-lightblue-small mt-3">
                          <ul class="list-unstyled">
                            <li><h6>QUARTERLY REPORTS</h6></li>
                            <li><h6>SEASON SCHEDULES</h6></li>
                          </ul>
                      </div>
                  </div>
                  <div class="col-2 col-sm-2 col-md-4">
                      <div class="border-line1"></div>
                      <div class="mt-2 mb-2">
                          <div class="row">
                            <div class="col-md-8">
                                <div class="custom-control custom-checkbox">
                                  <input type="checkbox" class="custom-control-input" id="checkCircle2" checked="">
                                  <label class="custom-control-label" for="checkCircle2"></label>
                                </div>
                            </div>
                            <div class="col-md-4 checkbox-borderr"></div>
                          </div>
                      </div>
                      <div class="border-line2-wide"></div>
                      <div class="border-line1"></div>
                  </div>
                </div>

                <div class="row align-items-center box-top-3">
                  <div class="col-10 col-sm-10 col-md-8">
                      <div class="box-lightblue-small mt-4">
                        <ul class="list-unstyled">
                          <li><h6>EMERGING TRENDS</h6></li>
                          <li><h6>COACHES TRENDS</h6></li>
                        </ul>
                      </div>
                  </div>
                  <div class="col-2 col-sm-2 col-md-4">
                      <div class="border-line2-wide"></div>
                      <div class="border-line1-bottom"></div>

                      <div class="mt-2 mb-2">
                          <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="checkCircle3" checked="">
                            <label class="custom-control-label" for="checkCircle3"></label>
                          </div>
                      </div>

                      <div class="border-line2-wide-bottom"></div>
                      <div class="border-line1-bottom"></div>
                  </div>
                </div>
            </div>
            <div class="col-md-7 my-3">
                
                <div class="box-lightblue-col-top">

                    <div class="col-md-12">
                        <img src="{{ asset('img/helmets/sportsdata2.png') }}" class="d-block mx-auto" alt="Image">
                      </div> 
                  {{-- <ul class="list-unstyled mb-4">
                    <li><h4 class="interactive">2023 SPORTSDATA</h4></li>
                  </ul>
                  <ul class="list-unstyled">
                    <li><h4 class="interactive">NFL</h4></li>
                    <li><h4 class="interactive">DIVISION</h4></li>
                    <li><h4 class="interactive">DATA</h4></li>
                  </ul> --}}
                </div>

                <div class="border-line"></div>
                <div class="border-line"></div>
                
                <div class="col-md-12 my-3">
                    <div class="box-lightblue-col-top">
                      <ul class="list-unstyled">                        
                        <li><h4 class="interactive  mb-4 mt-4">CHAMPIONSHIP REPORT</h4></li>
                        <li><h4 class="interactive mb-4">4CORE TEAM TENDENCIES</h4></li>
                        <li><h4 class="interactive mb-4">YTD SEASON SCHEDULES</h4></li>
                        <li><h4 class="interactive mb-4">COLLEGE PLAYOFF SPOTLIGHT</h4></li>
                      </ul>
                    </div>
                </div>
            </div>
          </div>

          <br>
          <div class="col-sm-12 col-xl-12 col-lg-12 col-md-12" style="margin-bottom: 44px ;margin-top: 20px;">

          <div class="container_score1">
				<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;  padding-bottom: 10px;    ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">4 Square FB {{ $fourcorerecordDate }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">View All</h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 5px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $fourcorewinCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $fourcorelossCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;     font-family: Times New Roman;">Y'Day Profit<br>{{ $fourcoreprofit }}</div>
					</div>
				</div>
			</div>
			
         </div>

    </div>
    
    <div class="table-contents-wrapper">
        <div class="sports-data-header table-contents-header">
            <h2>Introduction</h2>
        </div>
        <div class="table-of-contents-grid">

            <div class="px-2 text-justify">
                <div class="welcome-to-the-all-sports-data">
                    <b class="text-danger">W</b>
                    <p>
                        elcome to the 2024 SportsData College Football Playoffs for the inaugural season kickoff.
                    </p>
                </div>
                <p>
                    A collection of unique College Football team information carefully designed to help you reach the winning circle.
                    <br><br>
                    The Quarterly Trends report concludes the 2024 season revealing the 4-Core Home | Away | Fav | Dog results for teams playing their final quarter of the season games 10-12.
                    <br><br>
                    We focus the spotlight on the prowess of each team in conference play since the 2021 season identifying their home and away tendencies
                    <br><br>
                    Additionally, Head-to-Head series and team Game Number MRTs are highlighted. Finally, you will discover insights on how the teams perform vs fellow College Football Playoff participants since the 2014 campaigns.
                    <br><br>
                    Thanks for choosing SportsData 2024 CFB Playoffs Spotlight for your winning information ... May The Ball Bounce Our Way !! 
                    <br><br>
                </p> 
            </div>

            <div class="table-contents-issue-bg">
                 <br>
                <h6 style="margin-bottom:20px;text-align:center;">Table of Contents</h6>
                <br>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 16px;">FIRST FOUR</h6>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 12px;">Georgia • Ohio St  • Texas  • Oregon</h6>
                <br>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 16px;">KNOCKIN ON THE DOOR</h6>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 12px;">Alabama • Ole Miss  • Notre Dame  • Michigan</h6>
                <br>
                 <h6 style="margin-bottom:20px;text-align:center;font-size: 16px;">LAST FOUR</h6>
                 <h6 style="margin-bottom:20px;text-align:center;font-size: 12px;">Penn St • Florida St • Missouri • Lsu • </h6>
                <br>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 17px;">Dirty Dozen 1st Six</h6>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 12px;">Arizona • Clemson • Kansas • </h6>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 12px;">Kansas State • Miami Florida • NC State • </h6>
                <br>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 17px;">Dirty Dozen 2nd Six</h6>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 12px;">Oklahoma • Oklahoma State • Tennessee • </h6>
                <h6 style="margin-bottom:20px;text-align:center;font-size: 12px;">Texas A&M • USC • UTAH • </h6>

               
            </div>
        </div>

        <div class="abbreviations-legend-wrapper">
            <div class="sports-data-header">
                <h2>Abbreviations Legend</h2>
            </div>

            <div class="abbreviations-legend-flex">
                <div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">A:</b>
                        <h6>Away</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">ATS:</b>
                        <h6>Against The Spread</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">BB:</b>
                        <h6>Back to Back</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">CON:</b>
                        <h6>Conference</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">DOG:</b>
                        <h6>Underdog</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">DD:</b>
                        <h6>Double Digit</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">DIV:</b>
                        <h6>Division</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">FAV:</b>
                        <h6>Favorite</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">FOE:</b>
                        <h6>Opponent</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">H:</b>
                        <h6>Home</h6>
                    </div>
                </div>

                <div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">HD:</b>
                        <h6>Home Dog</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">HF:</b>
                        <h6>Home Favorite</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">L:</b>
                        <h6>Last</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">LD:</b>
                        <h6>Line Differential</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">LHG:</b>
                        <h6>Last Home Game</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">LRG:</b>
                        <h6>Last Road Game</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">LY:</b>
                        <h6>Last Year</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">MRT:</b>
                        <h6>Most Recent Trend</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">N:</b>
                        <h6>Neutral</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">PF:</b>
                        <h6>Points For</h6>
                    </div>
                </div>

                <div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">OU:</b>
                        <h6>Over / Under</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">OWL:</b>
                        <h6>Foe W-L Record</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">PA:</b>
                        <h6>Points Against</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">RD:</b>
                        <h6>Road Dog</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">REG:</b>
                        <h6>Regular</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">REV:</b>
                        <h6>Revenge</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">RF:</b>
                        <h6>Road Favorite</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">SU:</b>
                        <h6>Straight Up</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">VS:</b>
                        <h6>Versus</h6>
                    </div>
                    <div class="abbreviations-legend-inside-flex">
                        <b class="text-danger">Y:</b>
                        <h6>Year</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>