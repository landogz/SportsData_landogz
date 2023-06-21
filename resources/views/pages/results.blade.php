@extends('layouts.default')
@section('content')
	
        <!-- breadcrumb begin -->
        <div class="breadcrumb-bettix result-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-7">
                        <div class="breadcrumb-content">
                            <h2>Latest Results</h2>
                            <ul>
                                <li>
                                    <a href="{{url('home')}}">Home</a>
                                </li>
                                <li>
                                    Results
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->




        <!-- latest result begin -->
        <div class="latest-result">
            <div class="container">
                <div class="row">
                    <div class="filter-menu">
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-4">
                            <div class="form-group">
                                <div class="form-control select-rolan">
                                        <!-- <p style="padding-top:10px;"><a href="#">YESTERDAY</a> | <a href="#">TODAY</a></p> -->
                                        <p style="padding-top:10px;"><a href="#">YESTERDAY</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4">
                            <div class="form-group">
                                <select class="form-control select-rolan">
                                    <option>CHOOSE SPORTS</option>
                                    <option>All Sports</option>
                                    <option>Football</option>
                                    <option>Basketball</option>
                                    <option>Baseball</option>
                                    <option>Hocky</option>
                                    <option>Fifa</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4">
                            <div class="form-group">
                                <select class="form-control select-rolan">
                                    <option>CHOOSE LEAGUE</option>
                                    <option>All Leagues</option>
                                    <option>Football</option>
                                    <option>NFL, NCAAF, CFL, USFL</option>
                                    <option>Basketball</option>
                                    <option>NBA, NCAAB, WNBA</option>
                                    <option>Baseball, MLB</option>
                                    <option>Hockey, NHL</option>
                                    <option>Fifa</option>
                                    <option>EPL, Champions, La Liga, MLS, Primera (MX)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                </div>

                <style>
                    .goal span { 
                        display: inline-block;
                        width: 50px;
                        height: 50px;
                        color: #ff6000;
                        border: 2px dotted #ff6000;
                        line-height: 50px;
                        font-size: 24px;
                        font-weight: 500;
                        border-radius: 5px;
                        margin-bottom: 10px;
                        background-color: white;
                    }

                    .big-box.goal span { 
                        /* width: 90px; */
                        /* width: 70px; */
                        width: 70px;
                        height: 60px;
                    }

                    /* .box-shadow-custom { 
                        box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
                    } */

                    .detail-plays span{ 
                        display: block;
                        margin-bottom: 10px;
                    }

                    .latest-result .single-match .part-team {
                        padding: 40px 20px 50px;
                    }

                    .single-match {
                        border-bottom-right-radius: 10px;
                        border-bottom-left-radius: 10px;
                    }

                    .part-head {
                        text-align: center;
                        padding: 25px 0;
                        border-radius: 0 0 10px 10px;
                        position: relative;
                        z-index: 2;
                        overflow: hidden;
                        border-bottom: 1px solid #ddd;
                        border-top: 1px solid #ddd;
                        background-color: #f7f7f7;
                    }

                    .part-head.main {
                        text-align: center;
                        padding: 25px 0;
                        border-radius: 0 0 0px 0px;
                        position: relative;
                        z-index: 2;
                        overflow: hidden;
                        border-bottom: 1px solid #ddd;
                        border-top: 1px solid #ddd;
                        /* background-color: #f7f7f7; */
                        background-color: white;
                        margin: -1px;
                        border-top-left-radius: 10px;
                        border-top-right-radius: 10px;
                    }
                    .p-3 {
                        padding-right: 3rem !important;
                        padding-top: 1rem !important;
                        padding-bottom: 1rem !important;
                        background-color: whitesmoke;
                    }
                    .border-icon {
                        /* padding: -1px 12px; */
                        background: -webkit-linear-gradient(290deg, #ff6000, #ff3c00);
                        background: -o-linear-gradient(290deg, #ff6000, #ff3c00);
                        background: linear-gradient(160deg, #ff6000, #ff3c00);
                        border-radius: 0 10px 10px 0;
                        margin: 0px 35px;
                    }

                    @media only screen and (max-width: 767px){ 

                        /* .d-flex.wrap.justify-content-around.text-center.p-3.losing-team {
                            display: flex !important;
                            flex-wrap: wrap !important;
                            justify-content: flex-start !important;
                            padding-right: 1rem !important;
                            padding-top: 1rem !important;
                            padding-bottom: 1rem !important;
                        } */

                        .row.part-head.main {
                            display: block !important;
                            flex-wrap: wrap!important;
                        }

                        .no-width.row {
                            width: auto !important;
                            overflow-x: scroll;
                        }

                        /* .p-3 {
                            padding-right: 2rem !important;
                            padding-top: 3rem !important;
                            padding-bottom: 3rem !important;
                            position: absolute !important;
                            z-index: 2 !important;
                            margin-top: 76px !important;
                            margin-left: 155px !important;
                            background-color: #EDEEF0 !important;
                            box-shadow: 0px 5px 10px 0px rgba(0, 0, 0, 0.09) !important;
                        } */

                        .losing-team {
                            /* padding-right: 2rem !important; */
                            padding-right: 0rem !important;
                            padding-top: 3rem !important;
                            padding-bottom: 3rem !important;
                            position: absolute !important;
                            z-index: 2 !important;
                            margin-top: 84px !important;
                            /* margin-top: 28px !important; */
                            margin-left: 179px !important;
                            background-color: #EDEEF0 !important;
                            box-shadow: 0px 5px 10px 0px rgba(0, 0, 0, 0.09) !important;
                        }

                        span.score-pipe-lines {
                            padding: 0px 5px !important;
                            font-size: 10px !important;
                        }

                        span.pt-0.pb-1.pr-3.pl-3 {
                            font-size: 11px !important;
                            padding: 0px !important;
                        }

                        span.pt-1.pb-1.pr-3.pl-3 {
                            font-size: 11px !important;
                            padding: 0px !important;
                        }

                        .detail-plays span {
                            font-size: 9.5px !important;
                        }

                        .row.part-head.main.winning-team {
                            display: none !important;   
                        }

                        .d-flex.wrap.justify-content-around.text-center.p-3.winning-team-oddsinfo {
                            display: none !important;
                        }

                        .white-shades.winning-team-oddsinfo {
                            display: none !important;
                        }

                        .col-xl-4.col-lg-4.width-custom-auto.rotation-logo {
                            display: none !important;
                        }

                        .col-xl-4.col-lg-4.width-custom-auto.rotation-team {
                            display: none !important;
                        }

                        .col-xl-4.col-lg-4.width-custom-auto.rotation-logo-below {
                            display: block !important;
                            margin-bottom: 2rem !important;
                        }

                        .col-xl-4.col-lg-4.width-custom-auto.rotation-team-below {
                            display: block !important;
                        }

                        .d-flex.justify-content-between.align-items-center.start {
                            width: 33.333% !important;
                        }

                        /* .row.part-head.main {
                            flex-direction: column !important;
                        } */
                        
                        .col-xl-6.col-lg-6.box-shadow-custom.rounded {
                            width: 100% !important;
                            display: grid;
                            justify-items: center;
                        }

                        .col-xl-4.col-lg-4.width-custom-auto {
                           width: 100% !important;
                        }

                        .part-head { 
                            flex-wrap: nowrap !important;
                        }

                        .part-team { 
                            flex-wrap: nowrap !important;
                        }

                        .row.part-team {
                            padding: 0 !important;
                        }

                        .part-head.main { 
                            width: 33rem !important;
                        }

                        .single-match { 
                            width: 33rem !important;
                        }

                        .goal span.box {
                            color: white !important;
                            border: none !important; 
                            background-color: #ff6000 !important; 
                            padding: 5px !important;
                            font-weight: 600 !important;
                        }

                        .row.part-team {
                            margin-top: 40px;
                        }
                    }

                    .goal span.box {
                        color: white !important;
                        border: none !important; 
                        background-color: #ff6000 !important;
                        padding: 5px;
                        font-weight: 600; 
                    }
                    /* .mr-1.box-orange {
                        display: flex !important;
                        align-items: center !important; 
                    }

                    .mr-1.box-orange h4 {
                        margin-right: 15px !important;
                    }
                    .ml-1.box-orange {
                        display: flex !important;
                        flex-wrap: nowrap !important;
                        align-items: center !important;
                        flex-direction: row-reverse !important;
                    }

                    .ml-1.box-orange h4 {
                        margin-left: 15px !important;
                    } */

                    /* .d-flex.wrap.justify-content-around.text-center.p-3 {
                        border-bottom: 3px solid white;
                        margin-left: 25px;
                        margin-right: 25px;
                    }

                    .d-flex.wrap.justify-content-between.text-center.p-3 {
                        border-bottom: 3px solid white;
                        margin-left: 25px;
                        margin-right: 25px;
                    } */

                    .white-shades {
                        border-bottom: 3px solid white;
                        /* margin-left: 25px;
                        margin-right: 25px; */
                    }

                    .justify-content-between {
                        justify-content: center!important;
                    }
                </style>

                <div class="no-width row">

                    <!----------------------------------------------------FIRST ROW BEGINNING-------------------------------------------------------->
                    <div class="col-xl-6 col-lg-6 box-shadow-custom rounded">
                        <div class="row part-head main">
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1 box-orange">
                                        <h4>HOU</h4>
                                        <div class="text-center">
                                            <h6>917</h6>
                                        </div>
                                    </div>
                                    <div class="ml-1">
                                        <div class="big-box goal">
                                            <span class="box"> -177</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto rotation-logo">
                                <div>
                                    <img src="img/logos/nbalogo.png" class="mx-auto d-block" width="80" alt="">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1">
                                        <div class="big-box goal">
                                            <span class="box">8.5</span>
                                        </div>
                                    </div>
                                    <div class="ml-1 box-orange">
                                        <h4>SEA</h4>
                                        <div class="text-center">
                                            <h6>917</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="single-match">
                            <div class="d-flex wrap justify-content-around text-center p-3 losing-team">
                                    <div class="detail-plays detail1">
                                        <span><b>Rot</b></span>
                                        <span class="score-pipe-lines"><b>917</b></span>
                                        <span class="score-pipe-lines"><b>918</b></span>
                                    </div>
                                    <div class="detail-plays detail2">
                                        <span><b>Open</b></span>
                                        <span class="score-pipe-lines"><b>-144</b></span>
                                        <span class="score-pipe-lines"><b>9</b></span>
                                    </div>
                                    <div class="detail-plays detail3">
                                        <span><b>Current</b></span>
                                        <span class="score-pipe-lines"><b> -177</b></span>
                                        <span class="score-pipe-lines"><b>8.5</b></span>
                                    </div>
                                    <div class="detail-plays detail4">
                                        <span><b>R Line</b></span>
                                        <span class="score-pipe-lines"><b> -1.5 -123</b></span>
                                        <span class="score-pipe-lines"><b>+1.5+107</b></span>
                                    </div>
                                    <div class="detail-plays detail5">
                                        <span><b>1st 5</b></span>
                                        <span class="pt-0 pb-1 pr-3 pl-3"><b> -175</b></span>
                                        <span class="pt-1 pb-1 pr-3 pl-3"><b>4.5</b></span>
                                    </div>

                                </div>

                           <div class="white-shades"></div>

                            <div class="row part-team">
                                <div class=" col-xl-4 col-lg-4 single-team">
                                    <div class="logo">
                                        <span class="win">win</span>
                                        <img src="{{ asset('img/NHLTEAM/Houston 2.png') }}" alt="">
                                    </div>
                                    <div class="goal">
                                        <span>11</span>
                                    </div>
                                    <span class="team-name pb-3">Houston Astros</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                                <div class=" col-xl-4 col-lg-4 match-details">
                                    <div class="match-time">
                                        <!-- <h5 class="text-uppercase">SCORE</h5> -->
                                        <!-- <span class="date">Fri 09 Oct 2019 || 09:00 am</span> -->
                                        <span class="date">Friday Oct 09 2022</span>
                                        <span class="date">9:00 PM EST</span>
                                    </div>
                                    <div class="goal">
                                        <ul>
                                            <li>7</li>
                                            <li>3</li>
                                        </ul>
                                    </div>
                                    <h5 class="text-uppercase">First 5 <br> Score</h5>
                                    <!-- <h5><b>First 5 Inn</b></h5>

                                    <div class="goal mt-4">
                                        <ul>
                                            <li>7</li>
                                            <li>3</li>
                                        </ul>
                                    </div>
                                    <div class="match-time">
                                        <h5 class="text-uppercase">SCORE</h5>
                                        <span class="date">Fri 09 Oct 2019 || 09:00 am</span>
                                    </div> -->
                                </div>
                                <div class=" col-xl-4 col-lg-4 single-team win-team">
                                    <div class="logo">
                                        <img src="{{ asset('img/NHLTEAM/Seattle.png') }}" alt="" height="200">
                                    </div>
                                    <div class="goal">
                                        <span>7</span>
                                    </div>
                                    <span class="team-name">Seattle Mariners</span>
                                    <span class="team-name text-capitalize">Pitcher Name</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-4 width-custom-auto rotation-logo-below" style="display: none;">
                        <div>
                            <img src="img/logos/nbalogo.png" class="mx-auto d-block" width="80" alt="">
                        </div>
                    </div>

                    <!-- <div class="row part-head main">
                        <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team-below" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="mr-1">
                                    <div class="big-box goal">
                                        <span class="box">8.5</span>
                                    </div>
                                </div>
                                <div class="ml-1 box-orange">
                                    <h4>SEA</h4>
                                    <div class="text-center">
                                        <h6>917</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <!----------------------------------------------FIRST ROW END------------------------------------------->
                    

                    <!---------------------------------------------SECOND ROW BEGINNING--------------------------------------->
                    <div class="col-xl-6 col-lg-6 box-shadow-custom rounded">
                        <div class="row part-head main winning-team">
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1 box-orange">
                                        <h4>BAY</h4>
                                        <div class="text-center">
                                            <h6>501</h6>
                                        </div>
                                    </div>
                                    <div class="ml-1">
                                        <div class="big-box goal">
                                            <span class="box">51</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div>
                                    <img src="img/logos/nfl_logo (2) 1_border.png" class="mx-auto d-block" width="80" alt="">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1">
                                        <div class="big-box goal">
                                            <span class="box">-10</span>
                                        </div>
                                    </div>
                                    <div class="ml-1 box-orange">
                                        <h4>OKL</h4>
                                        <div class="text-center">
                                            <h6>502</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="single-match">
                            <div class="d-flex wrap justify-content-around text-center p-3 winning-team-oddsinfo">
                                <div class="detail-plays detail1">
                                    <span><b>Rot</b></span>
                                    <span class="score-pipe-lines"><b>917</b></span>
                                    <span class="score-pipe-lines"><b>918</b></span>
                                </div>
                                <div class="detail-plays detail2">
                                    <span><b>Open</b></span>
                                    <span class="score-pipe-lines"><b>46.5</b></span>
                                    <span class="score-pipe-lines"><b>8</b></span>
                                </div>
                                <div class="detail-plays detail3">
                                    <span><b>Current</b></span>
                                    <span class="score-pipe-lines"><b>51</b></span>
                                    <span class="score-pipe-lines"><b>-10</b></span>
                                </div>
                                <div class="detail-plays detail4">
                                    <span><b>R Line</b></span>
                                    <span class="score-pipe-lines"><b>-177</b></span>
                                    <span class="score-pipe-lines"><b>8.5</b></span>
                                </div>
                                <div class="detail-plays detail5">
                                    <span><b>1st 5</b></span>
                                    <span class="pt-0 pb-1 pr-1 pl-1"><b>-25.5</b></span>
                                    <span class="pt-1 pb-1 pr-1 pl-1"><b>-6</b></span>
                                </div>
                            </div>

                            <div class="white-shades winning-team-oddsinfo"></div>
                            
                            <div class="row part-head main" style="display: none;">
                                <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team-below" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="mr-1">
                                            <div class="big-box goal">
                                                <span class="box">8.5</span>
                                            </div>
                                        </div>
                                        <div class="ml-1 box-orange">
                                            <h4>SEA</h4>
                                            <div class="text-center">
                                                <h6>917</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row part-team">
                                <div class="col-xl-4 col-lg-4 single-team">
                                    <div class="logo">
                                        <img src="{{ asset('img/NHLTEAM/Houston 2.png') }}" alt="">
                                    </div>
                                    <div class="goal">
                                        <span>24</span>
                                    </div>
                                    <span class="team-name pb-3">Houston Astros</span>
                                </div>
                                <div class="col-xl-4 col-lg-4 match-details">
                                    <div class="match-time">
                                        <!-- <h5 class="text-uppercase">SCORE</h5> -->
                                        <!-- <span class="date">Fri 09 Oct 2019 || 09:00 am</span> -->
                                        <span class="date">Friday Oct 09 2022</span>
                                        <span class="date">9:00 PM EST</span>
                                    </div>
                                    <div class="goal">
                                        <ul>
                                            <li>7</li>
                                            <li>7</li>
                                        </ul>
                                    </div>
                                    <h5 class="text-uppercase">First Half Score</h5>
                                    <!-- <h5><b>First Half</b></h5>

                                    <div class="goal mt-4">
                                        <ul>
                                            <li>7</li>
                                            <li>7</li>
                                        </ul>
                                    </div>
                                    <div class="match-time">
                                        <h5 class="text-uppercase">SCORE</h5>
                                        <span class="date">Fri 09 Oct 2019 || 09:00 am</span>
                                    </div> -->
                                </div>
                                <div class="col-xl-4 col-lg-4 single-team win-team">
                                    <div class="logo">
                                        <span class="win">win</span>
                                        <img src="{{ asset('img/NHLTEAM/Seattle.png') }}" alt="" height="200">
                                    </div>
                                    <div class="goal">
                                        <span>45</span>
                                    </div>
                                    <span class="team-name">Seattle Mariners</span>
                                    <span class="team-name text-capitalize">Pitcher Name</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!------------------------------------SECOND ROW END------------------------------------------------>
                    
                    
                    <!----------------------------------------------------THIRD ROW BEGINNING-------------------------------------------------------->
                    <div class="col-xl-6 col-lg-6 box-shadow-custom rounded">
                        <div class="row part-head main">
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1 box-orange">
                                        <h4>HOU</h4>
                                        <div class="text-center">
                                            <h6>917</h6>
                                        </div>
                                    </div>
                                    <div class="ml-1">
                                        <div class="big-box goal">
                                            <span class="box"> -177</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto rotation-logo">
                                <div>
                                    <img src="img/logos/nbalogo.png" class="mx-auto d-block" width="80" alt="">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1">
                                        <div class="big-box goal">
                                            <span class="box">8.5</span>
                                        </div>
                                    </div>
                                    <div class="ml-1 box-orange">
                                        <h4>SEA</h4>
                                        <div class="text-center">
                                            <h6>917</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="single-match">
                            <div class="d-flex wrap justify-content-around text-center p-3 losing-team">
                                    <div class="detail-plays detail1">
                                        <span><b>Rot</b></span>
                                        <span class="score-pipe-lines"><b>917</b></span>
                                        <span class="score-pipe-lines"><b>918</b></span>
                                    </div>
                                    <div class="detail-plays detail2">
                                        <span><b>Open</b></span>
                                        <span class="score-pipe-lines"><b>-144</b></span>
                                        <span class="score-pipe-lines"><b>9</b></span>
                                    </div>
                                    <div class="detail-plays detail3">
                                        <span><b>Current</b></span>
                                        <span class="score-pipe-lines"><b> -177</b></span>
                                        <span class="score-pipe-lines"><b>8.5</b></span>
                                    </div>
                                    <div class="detail-plays detail4">
                                        <span><b>R Line</b></span>
                                        <span class="score-pipe-lines"><b> -1.5 -123</b></span>
                                        <span class="score-pipe-lines"><b>+1.5+107</b></span>
                                    </div>
                                    <div class="detail-plays detail5">
                                        <span><b>1st 5</b></span>
                                        <span class="pt-0 pb-1 pr-3 pl-3"><b> -175</b></span>
                                        <span class="pt-1 pb-1 pr-3 pl-3"><b>4.5</b></span>
                                    </div>

                                </div>

                           <div class="white-shades"></div>

                            <div class="row part-team">
                                <div class=" col-xl-4 col-lg-4 single-team">
                                    <div class="logo">
                                        <span class="win">win</span>
                                        <img src="{{ asset('img/NHLTEAM/Houston 2.png') }}" alt="">
                                    </div>
                                    <div class="goal">
                                        <span>11</span>
                                    </div>
                                    <span class="team-name pb-3">Houston Astros</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                                <div class=" col-xl-4 col-lg-4 match-details">
                                    <div class="match-time">
                                        <!-- <h5 class="text-uppercase">SCORE</h5> -->
                                        <!-- <span class="date">Fri 09 Oct 2019 || 09:00 am</span> -->
                                        <span class="date">Friday Oct 09 2022</span>
                                        <span class="date">9:00 PM EST</span>
                                    </div>
                                    <div class="goal">
                                        <ul>
                                            <li>7</li>
                                            <li>3</li>
                                        </ul>
                                    </div>
                                    <h5 class="text-uppercase">First 5 <br>Score</h5>
                                    <!-- <h5><b>First 5 Inn</b></h5>

                                    <div class="goal mt-4">
                                        <ul>
                                            <li>7</li>
                                            <li>3</li>
                                        </ul>
                                    </div>
                                    <div class="match-time">
                                        <h5 class="text-uppercase">SCORE</h5>
                                        <span class="date">Fri 09 Oct 2019 || 09:00 am</span>
                                    </div> -->
                                </div>
                                <div class=" col-xl-4 col-lg-4 single-team win-team">
                                    <div class="logo">
                                        <img src="{{ asset('img/NHLTEAM/Seattle.png') }}" alt="" height="200">
                                    </div>
                                    <div class="goal">
                                        <span>7</span>
                                    </div>
                                    <span class="team-name">Seattle Mariners</span>
                                    <span class="team-name text-capitalize">Pitcher Name</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-4 width-custom-auto rotation-logo-below" style="display: none;">
                        <div>
                            <img src="img/logos/nbalogo.png" class="mx-auto d-block" width="80" alt="">
                        </div>
                    </div>

                    <!-- <div class="row part-head main">
                        <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team-below" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="mr-1">
                                    <div class="big-box goal">
                                        <span class="box">8.5</span>
                                    </div>
                                </div>
                                <div class="ml-1 box-orange">
                                    <h4>SEA</h4>
                                    <div class="text-center">
                                        <h6>917</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <!----------------------------------------------THIRD ROW END------------------------------------------->
                    

                    <!---------------------------------------------FOURTH ROW BEGINNING--------------------------------------->
                    <div class="col-xl-6 col-lg-6 box-shadow-custom rounded">
                        <div class="row part-head main winning-team">
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1 box-orange">
                                        <h4>BAY</h4>
                                        <div class="text-center">
                                            <h6>501</h6>
                                        </div>
                                    </div>
                                    <div class="ml-1">
                                        <div class="big-box goal">
                                            <span class="box">51</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div>
                                    <img src="img/logos/nfl_logo (2) 1_border.png" class="mx-auto d-block" width="80" alt="">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1">
                                        <div class="big-box goal">
                                            <span class="box">-10</span>
                                        </div>
                                    </div>
                                    <div class="ml-1 box-orange">
                                        <h4>OKL</h4>
                                        <div class="text-center">
                                            <h6>502</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="single-match">
                            <div class="d-flex wrap justify-content-around text-center p-3 winning-team-oddsinfo">
                                <div class="detail-plays detail1">
                                    <span><b>Rot</b></span>
                                    <span class="score-pipe-lines"><b>917</b></span>
                                    <span class="score-pipe-lines"><b>918</b></span>
                                </div>
                                <div class="detail-plays detail2">
                                    <span><b>Open</b></span>
                                    <span class="score-pipe-lines"><b>46.5</b></span>
                                    <span class="score-pipe-lines"><b>8</b></span>
                                </div>
                                <div class="detail-plays detail3">
                                    <span><b>Current</b></span>
                                    <span class="score-pipe-lines"><b>51</b></span>
                                    <span class="score-pipe-lines"><b>-10</b></span>
                                </div>
                                <div class="detail-plays detail4">
                                    <span><b>R Line</b></span>
                                    <span class="score-pipe-lines"><b>-177</b></span>
                                    <span class="score-pipe-lines"><b>8.5</b></span>
                                </div>
                                <div class="detail-plays detail5">
                                    <span><b>1st 5</b></span>
                                    <span class="pt-0 pb-1 pr-1 pl-1"><b>-25.5</b></span>
                                    <span class="pt-1 pb-1 pr-1 pl-1"><b>-6</b></span>
                                </div>
                            </div>

                            <div class="white-shades winning-team-oddsinfo"></div>

                            <div class="row part-head main" style="display: none;">
                                <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team-below" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="mr-1">
                                            <div class="big-box goal">
                                                <span class="box">8.5</span>
                                            </div>
                                        </div>
                                        <div class="ml-1 box-orange">
                                            <h4>SEA</h4>
                                            <div class="text-center">
                                                <h6>917</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row part-team">
                                <div class="col-xl-4 col-lg-4 single-team">
                                    <div class="logo">
                                        <img src="{{ asset('img/NHLTEAM/Houston 2.png') }}" alt="">
                                    </div>
                                    <div class="goal">
                                        <span>24</span>
                                    </div>
                                    <span class="team-name mb-4">Houston Astros</span>
                                </div>
                                <div class="col-xl-4 col-lg-4 match-details">
                                    <div class="match-time">
                                        <!-- <h5 class="text-uppercase">SCORE</h5> -->
                                        <!-- <span class="date">Fri 09 Oct 2019 || 09:00 am</span> -->
                                        <span class="date">Friday Oct 09 2022</span>
                                        <span class="date">9:00 PM EST</span>
                                    </div>
                                    <div class="goal">
                                        <ul>
                                            <li>7</li>
                                            <li>7</li>
                                        </ul>
                                    </div>
                                    <h5 class="text-uppercase">First Half Score</h5>
                                    <!-- <h5><b>First Half</b></h5>

                                    <div class="goal mt-4">
                                        <ul>
                                            <li>7</li>
                                            <li>7</li>
                                        </ul>
                                    </div>
                                    <div class="match-time">
                                        <h5 class="text-uppercase">SCORE</h5>
                                        <span class="date">Fri 09 Oct 2019 || 09:00 am</span>
                                    </div> -->
                                </div>
                                <div class="col-xl-4 col-lg-4 single-team win-team">
                                    <div class="logo">
                                        <span class="win">win</span>
                                        <img src="{{ asset('img/NHLTEAM/Seattle.png') }}" alt="" height="200">
                                    </div>
                                    <div class="goal">
                                        <span>45</span>
                                    </div>
                                    <span class="team-name">Seattle Mariners</span>
                                    <span class="team-name text-capitalize">Pitcher Name</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!------------------------------------FOURTH ROW END------------------------------------------------>

                    
                    <!----------------------------------------------------FIFTH ROW BEGINNING-------------------------------------------------------->
                    <div class="col-xl-6 col-lg-6 box-shadow-custom rounded">
                        <div class="row part-head main">
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1 box-orange">
                                        <h4>HOU</h4>
                                        <div class="text-center">
                                            <h6>917</h6>
                                        </div>
                                    </div>
                                    <div class="ml-1">
                                        <div class="big-box goal">
                                            <span class="box"> -177</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto rotation-logo">
                                <div>
                                    <img src="img/logos/nbalogo.png" class="mx-auto d-block" width="80" alt="">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1">
                                        <div class="big-box goal">
                                            <span class="box">8.5</span>
                                        </div>
                                    </div>
                                    <div class="ml-1 box-orange">
                                        <h4>SEA</h4>
                                        <div class="text-center">
                                            <h6>917</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="single-match">
                            <div class="d-flex wrap justify-content-around text-center p-3 losing-team">
                                    <div class="detail-plays detail1">
                                        <span><b>Rot</b></span>
                                        <span class="score-pipe-lines"><b>917</b></span>
                                        <span class="score-pipe-lines"><b>918</b></span>
                                    </div>
                                    <div class="detail-plays detail2">
                                        <span><b>Open</b></span>
                                        <span class="score-pipe-lines"><b>-144</b></span>
                                        <span class="score-pipe-lines"><b>9</b></span>
                                    </div>
                                    <div class="detail-plays detail3">
                                        <span><b>Current</b></span>
                                        <span class="score-pipe-lines"><b> -177</b></span>
                                        <span class="score-pipe-lines"><b>8.5</b></span>
                                    </div>
                                    <div class="detail-plays detail4">
                                        <span><b>R Line</b></span>
                                        <span class="score-pipe-lines"><b> -1.5 -123</b></span>
                                        <span class="score-pipe-lines"><b>+1.5+107</b></span>
                                    </div>
                                    <div class="detail-plays detail5">
                                        <span><b>1st 5</b></span>
                                        <span class="pt-0 pb-1 pr-3 pl-3"><b> -175</b></span>
                                        <span class="pt-1 pb-1 pr-3 pl-3"><b>4.5</b></span>
                                    </div>

                                </div>

                           <div class="white-shades"></div>

                            <div class="row part-team">
                                <div class=" col-xl-4 col-lg-4 single-team">
                                    <div class="logo">
                                        <span class="win">win</span>
                                        <img src="{{ asset('img/NHLTEAM/Houston 2.png') }}" alt="">
                                    </div>
                                    <div class="goal">
                                        <span>11</span>
                                    </div>
                                    <span class="team-name pb-3">Houston Astros</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                                <div class=" col-xl-4 col-lg-4 match-details">
                                    <div class="match-time">
                                        <!-- <h5 class="text-uppercase">SCORE</h5> -->
                                        <!-- <span class="date">Fri 09 Oct 2019 || 09:00 am</span> -->
                                        <span class="date">Friday Oct 09 2022</span>
                                        <span class="date">9:00 PM EST</span>
                                    </div>
                                    <div class="goal">
                                        <ul>
                                            <li>7</li>
                                            <li>3</li>
                                        </ul>
                                    </div>
                                    <h5 class="text-uppercase">First 5<br> Score</h5>
                                    <!-- <h5><b>First 5 Inn</b></h5>

                                    <div class="goal mt-4">
                                        <ul>
                                            <li>7</li>
                                            <li>3</li>
                                        </ul>
                                    </div>
                                    <div class="match-time">
                                        <h5 class="text-uppercase">SCORE</h5>
                                        <span class="date">Fri 09 Oct 2019 || 09:00 am</span>
                                    </div> -->
                                </div>
                                <div class=" col-xl-4 col-lg-4 single-team win-team">
                                    <div class="logo">
                                        <img src="{{ asset('img/NHLTEAM/Seattle.png') }}" alt="" height="200">
                                    </div>
                                    <div class="goal">
                                        <span>7</span>
                                    </div>
                                    <span class="team-name">Seattle Mariners</span>
                                    <span class="team-name text-capitalize">Pitcher Name</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-4 width-custom-auto rotation-logo-below" style="display: none;">
                        <div>
                            <img src="img/logos/nbalogo.png" class="mx-auto d-block" width="80" alt="">
                        </div>
                    </div>

                    <!-- <div class="row part-head main">
                        <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team-below" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="mr-1">
                                    <div class="big-box goal">
                                        <span class="box">8.5</span>
                                    </div>
                                </div>
                                <div class="ml-1 box-orange">
                                    <h4>SEA</h4>
                                    <div class="text-center">
                                        <h6>917</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <!----------------------------------------------FIFTH ROW END------------------------------------------->
                    

                    <!---------------------------------------------SIXTH ROW BEGINNING--------------------------------------->
                    <div class="col-xl-6 col-lg-6 box-shadow-custom rounded">
                        <div class="row part-head main winning-team">
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1 box-orange">
                                        <h4>BAY</h4>
                                        <div class="text-center">
                                            <h6>501</h6>
                                        </div>
                                    </div>
                                    <div class="ml-1">
                                        <div class="big-box goal">
                                            <span class="box">51</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div>
                                    <img src="img/logos/nfl_logo (2) 1_border.png" class="mx-auto d-block" width="80" alt="">
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 width-custom-auto">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mr-1">
                                        <div class="big-box goal">
                                            <span class="box">-10</span>
                                        </div>
                                    </div>
                                    <div class="ml-1 box-orange">
                                        <h4>OKL</h4>
                                        <div class="text-center">
                                            <h6>502</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="single-match">
                            <div class="d-flex wrap justify-content-around text-center p-3 winning-team-oddsinfo">
                                <div class="detail-plays detail1">
                                    <span><b>Rot</b></span>
                                    <span class="score-pipe-lines"><b>917</b></span>
                                    <span class="score-pipe-lines"><b>918</b></span>
                                </div>
                                <div class="detail-plays detail2">
                                    <span><b>Open</b></span>
                                    <span class="score-pipe-lines"><b>46.5</b></span>
                                    <span class="score-pipe-lines"><b>8</b></span>
                                </div>
                                <div class="detail-plays detail3">
                                    <span><b>Current</b></span>
                                    <span class="score-pipe-lines"><b>51</b></span>
                                    <span class="score-pipe-lines"><b>-10</b></span>
                                </div>
                                <div class="detail-plays detail4">
                                    <span><b>R Line</b></span>
                                    <span class="score-pipe-lines"><b>-177</b></span>
                                    <span class="score-pipe-lines"><b>8.5</b></span>
                                </div>
                                <div class="detail-plays detail5">
                                    <span><b>1st 5</b></span>
                                    <span class="pt-0 pb-1 pr-1 pl-1"><b>-25.5</b></span>
                                    <span class="pt-1 pb-1 pr-1 pl-1"><b>-6</b></span>
                                </div>
                            </div>

                            <div class="white-shades winning-team-oddsinfo"></div>

                            <div class="row part-head main" style="display: none;">
                                <div class="col-xl-4 col-lg-4 width-custom-auto rotation-team-below" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="mr-1">
                                            <div class="big-box goal">
                                                <span class="box">8.5</span>
                                            </div>
                                        </div>
                                        <div class="ml-1 box-orange">
                                            <h4>SEA</h4>
                                            <div class="text-center">
                                                <h6>917</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row part-team">
                                <div class="col-xl-4 col-lg-4 single-team">
                                    <div class="logo">
                                        <img src="{{ asset('img/NHLTEAM/Houston 2.png') }}" alt="">
                                    </div>
                                    <div class="goal">
                                        <span>24</span>
                                    </div>
                                    <span class="team-name mb-4">Houston Astros</span>
                                </div>
                                <div class="col-xl-4 col-lg-4 match-details">
                                    <div class="match-time">
                                        <!-- <h5 class="text-uppercase">SCORE</h5> -->
                                        <!-- <span class="date">Fri 09 Oct 2019 || 09:00 am</span> -->
                                        <span class="date">Friday Oct 09 2022</span>
                                        <span class="date">9:00 PM EST</span>
                                    </div>
                                    <div class="goal">
                                        <ul>
                                            <li>7</li>
                                            <li>7</li>
                                        </ul>
                                    </div>
                                    <h5 class="text-uppercase">First Half Score</h5>
                                    <!-- <h5><b>First Half</b></h5>

                                    <div class="goal mt-4">
                                        <ul>
                                            <li>7</li>
                                            <li>7</li>
                                        </ul>
                                    </div>
                                    <div class="match-time">
                                        <h5 class="text-uppercase">SCORE</h5>
                                        <span class="date">Fri 09 Oct 2019 || 09:00 am</span>
                                    </div> -->
                                </div>
                                <div class="col-xl-4 col-lg-4 single-team win-team">
                                    <div class="logo">
                                        <span class="win">win</span>
                                        <img src="{{ asset('img/NHLTEAM/Seattle.png') }}" alt="" height="200">
                                    </div>
                                    <div class="goal">
                                        <span>45</span>
                                    </div>
                                    <span class="team-name">Seattle Mariners</span>
                                    <span class="team-name text-capitalize">Pitcher Name</span>
                                    <!-- <h6>Pitcher Name</h6> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!------------------------------------SIXTH ROW END------------------------------------------------>





                </div>
                <div class="bettix-pagination">
                    <ul>
                        <li>
                            <a href="#">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                        <li>
                            <a href="#"  class="active">1</a>
                        </li>
                        <li>
                            <a href="#">2</a>
                        </li>
                        <li>
                            <a href="#">3</a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- latest result end -->




        <!-- result begin 
        <div class="result">
            <div class="container">
                <div class="filter-menu">
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-4">
                            <div class="form-group">
                                <div class="form-control select-rolan">
                                		<p style="padding-top:10px;"><a href="#">YESTERDAY</a> | <a href="#">TODAY</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4">
                            <div class="form-group">
                                <select class="form-control select-rolan">
                                    <option>CHOOSE SPORTS</option>
                                    <option>All Sports</option>
                                    <option>Football</option>
                                    <option>Basketball</option>
                                    <option>Baseball</option>
                                    <option>Hocky</option>
                                    <option>Fifa</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4">
                            <div class="form-group">
                                <select class="form-control select-rolan">
                                    <option>CHOOSE LEAGUE</option>
                                    <option>All Leagues</option>
                                    <option>Football</option>
                                    <option>NFL, NCAAF, CFL, USFL</option>
                                    <option>Basketball</option>
                                    <option>NBA, NCAAB, WNBA</option>
                                    <option>Baseball, MLB</option>
                                    <option>Hockey, NHL</option>
                                    <option>Fifa</option>
                                    <option>EPL, Champions, La Liga, MLS, Primera (MX)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="result-sheet-cover">
                    <div class="result-sheet">
                        
                        <table class="table rolan-table" >
                            <thead>
                                <tr>
                                    <th scope="col" class="result-title"><img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="50"></th>
                                    <th scope="col"><h5>NFL</h5></th>
                                    <th scope="col"><h5>FINAL</h5></th>
                                    <th scope="col"><h5>Monday ⚫ December 19</h5></th>
                                    <th scope="col"><h5>Sbook 1</h5></th>
                                    <th scope="col"><h5>Sbook 2</h5></th>
                                    <th scope="col"><h5>Sbook 3</h5></th>
                                </tr>
                            </thead>
                        </table>

	                 <div style="overflow-x:auto;">
                        <table class="table" >
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Time</th>
                                    <th scope="col">Event</th>
                                    <th scope="col">Open</th>
                                    <th scope="col">Current</th>
                                    <th scope="col">Money Line</th>
                                    <th scope="col">1st HL</th>
                                    <th scope="col">1HSc</th>
                                    <th scope="col">1HSc</th>
                                    <th scope="col">ATS WL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/ball.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">519 Utah Jazz <br><br> 520 Detriot Pistons</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/ball.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">519 Utah Jazz <br><br> 520 Detriot Pistons</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/ball.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">519 Utah Jazz <br><br> 520 Detriot Pistons</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                               
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
                

            </div>
        </div>
        result end -->

<!-- <script type="text/javascript">

    const scoreDropdown = document.getElementById('score-dropdown');

    var lines = document.getElementById('lines');
    var scores = document.getElementById('scores');
    var finals = document.getElementById('finals');

    scoreDropdown.addEventListener('change', function(event) {
        var selectedOption = event.currentTarget.value;

        if (selectedOption === 'lines') {
            // Display data for lines
            lines.style.display = "block";
            scores.style.display = "none";
            finals.style.display = "none";
        } else if (selectedOption === 'scores') {
            // Display data for scores
            scores.style.display = "block";
            lines.style.display = "none";
            finals.style.display = "none";
        } else if (selectedOption === 'finals') {
            // Display data for finals
            finals.style.display = "block";
            lines.style.display = "none";
            scores.style.display = "none";
        } else {
            // Default case or "SWAP SHADES" selected
            lines.style.display = "none";
            scores.style.display = "none";
            finals.style.display = "none";
        }
    });

</script> -->


@endsection