@extends('layouts.default')
@section('content')
<style>
        .border-red { 
            border: 4px solid #680A06;
            border-radius: 0px;
        }

        .btn.card { 
            color: #680A06;
            font-weight: 600;
        }

        .bg-header-custom {
            background-color: #263342 !important;
            padding: 1rem;
        }
        .bg-header-body-custom {
            background-color: #15202B !important;
            padding: 1rem;
            height: 190px !important;
        }

        .black__border{ 
            background-color: #222222;
            text-align: center;
            padding: .5rem;
        }

        .hr-black-border {
            display: block;
            margin-inline: auto !important;
            border-top: 1px solid rgb(255 255 255);
        }
    </style>

<style>
    .matchup-padding {
    padding-top: 43px !important;
}
    .dashed-number { 
        color: #ff6000;
        border: 2px dotted #ff6000;
        font-size: 16px;
        border-radius: 5px;
        height: 30px;
        line-height: 30px;
        text-align: center
    }

    .border-dotted { 
        display: block;
        margin-inline: auto;
    }

    .nbalogo-custom { 
        
    }

    .smaller-text { 
        font-size: 9px;
        font-weight: bold;
    }

    .last-nba-font-size { 
        font-size: 16px;
    }

    .card-rounded { 
        border-radius: 10px !important;
    }

    span.d-block { 
        font-size: 12px !important;
    }

    select.bet-btn.bet-btn-base.text-uppercase.custom-select {
        background-color: #FF5400;
        color: white;
        font-weight: 600;
        height: 50px;
        width: 45% !important;
    }

    .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
        /* background-color: #000000; */
        background-color: #ff6000;
        border: unset;
        border-radius: 50%;
        /* padding: 0.7rem; */
    }

    .custom-control-label::before {
        top: 0.4rem !important;
        left: -1.6rem !important;
        width: 1.6rem !important;
        height: 1.5rem !important;
        border: 4px solid #ff6000;
    }

    .slider {
        border: 4px solid #ff6000;
    }

    .custom-control-label::after {
        top: 0.4rem !important;
        left: -1.6rem !important;
        width: 1.6rem !important;
        height: 1.5rem !important;
    }

    .custom-control-input:checked~.custom-control-label::before {
        border-color: unset !important;
    }

    .custom-control-input:checked~.custom-control-label::before {
        border-color: unset !important;
    }

    .custom-control {
        margin-right: 0.5rem;
    padding-bottom: 2rem;
    }

    .custom-checkbox .custom-control-label::before {
        border-radius: 50% !important;
    }

    .matchup-padding {
        padding-top: 120px;
    }

    .matchup-padding .filter-menu .form-control {
        padding: 0 20px;
        height: 55px;
    }

    .rounded-circle {
        background-color: white !important;
    }

    .bg-header-custom.d-flex.align-items-center.flex-wrap.h-100 {
        justify-content: space-evenly;
    }

    /* .checkbox-round {
    width: 1.3em;
    height: 1.3em;
    background-color: white;
    border-radius: 50%;
    vertical-align: middle;
    border: 1px solid #ddd;
    appearance: none;
    -webkit-appearance: none;
    outline: none;
    cursor: pointer;
    }

    .checkbox-round:checked {
        background-color: gray;
    } */

    @media only screen and (max-width: 400px) { 
        small b { 
            font-size: 11px
        }

        small.d-block { 
            font-size: 10px;
        }

        .last-nba-font-size { 
            font-size: 9px;
        }

        .dashed-number { 
            font-size: 11px;
        }

        .number-below-dashed {
            font-size: 16px;
        }
    }

    @media only screen and (min-width: 401px) and (max-width: 767px) { 
        .last-nba-font-size { 
            font-size: 13px;
        }

        .sports-data-header {
        padding: 1.5rem 0 !important;
}


        .sports-data-header h2 {
            font-size: 20px !important;
        }

        .spor{
            justify-content: center !important;
        }
        .part-icon{
            text-align:center !important;
            margin-bottom: 12px;
        }
        .lines h5{
            font-size: 15px;
        }

        .lines h6{
            font-size: 13px;
        }
        .lines{
            padding: 0px 10px;
        }
        .nbalogo-custom{
            width:50px;
        }
        .sched h5{
            font-size: 18px;
        }
        .btn {
            font-size: 11px;
            padding: 6px 13px;
        }
        .teams h5{
            font-size: 15px;
        }
        .four-boxes{
        margin-top: .5rem!important;
        margin-bottom: .5rem!important;
    }
    .desktop-view{
        display:none;
    }
    .mobile-view{
    display:block !important;
}
    }
    @media only screen and (max-width: 767px) {
        .row.matchup-padding-row {
            display: block !important;
        }

        .row.select-row-padding {
            margin: 0 !important;
        }

        /* .d-flex.justify-content-center.mb-5 {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
        } */
        .sports-data-header {
        padding: 1.5rem 0 !important;
}


        .sports-data-header h2 {
            font-size: 20px !important;
        }

        .spor{
            justify-content: center !important;
        }
        .part-icon{
            text-align:center !important;
            margin-bottom: 12px;
        }
        .lines h5{
            font-size: 15px;
        }

        .lines h6{
            font-size: 13px;
        }
        .lines{
            padding: 0px 10px;
        }
        .nbalogo-custom{
            width:50px;
        }
        .p-3 {
            padding: 10px !important;
        }

        .sched h5{
            font-size: 18px;
        }
        .btn {
            font-size: 11px;
            padding: 6px 13px;
        }
        .teams h5{
            font-size: 15px;
        }
        .four-boxes{
        margin-top: .5rem!important;
        margin-bottom: .5rem!important;
    }
    
    .desktop-view{
        display:none;
    }
    .mobile-view{
    display:block !important;
}
      
    }
    .sports-data-header {
    background-image: url(/img/helmets/matchup.png);
    background-position: center;
    background-size: contain;
    background-repeat: no-repeat;
    padding: 3.5rem 0;
}
.sports-data-header h2 {
    color: white;
    text-align: center;
    padding-top: 0px;
    font-size: 40px;
    margin:10px 0px;
}
.four-boxes{
    margin-top: 43px;
    margin-bottom: 15px;
}
.mobile-view{
    display:none;
}
</style>

<div class="matchup-padding">
<div class="container">
<div class="row matchup-padding-row">
    <div class="filter-menu">
    <h4 class="title text-center" style="background: white;border: 5px double; border-radius: 5px; padding: 5px 20px;margin: 7px;">
            <div class="row sport-content-title">
                        <div class="col-xl-2 col-lg-6 spor " style="text-align: left !important;">
                           <div class="part-icon">
                     <img src="https://sportsdata.com/img/logos/nba.png" alt="NBA" height="50">
                  </div>
                        </div>
                        <div class="col-xl-7 col-lg-6 d-flex" style="align-items: center;justify-content: center;">
                           
                        </div><div class="col-xl-3 col-lg-6 d-flex spor" id="spor" style="align-items: center;justify-content: end; ">
                        <span class="sport-content-conter" style="color: black !important;margin-left:-66px;font-size: 15px;">
                           <a href="#">TODAY </a> &nbsp; | &nbsp;<a href="#">TOMORROW</a>
                           </span>
                        </div>
                     </div>
         </h4>
         <div class="sports-data-division-wrapper" id="overtime">
            <div class="sports-data-header">
                <h2>NBA MATCHUPS</h2>
            </div>
        </div>
    <!-- <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-4">
            <div class="bet-btn bet-btn-base text-uppercase m-3">
                TODAY | TOMMOROW
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-4">
            <div class="bet-btn bet-btn-base text-uppercase m-3">
                CHOOSE SPORTS
            </div>
        </div>
        <div class="col-xl-4 col-lg-4 col-md-4">
            <div class="bet-btn bet-btn-base text-uppercase m-3">
                CHOOSE LEAGUE
            </div>
        </div>
    </div>
    <div class="row justify-content-center align-items-center mt-5">
        <div class="bet-btn bet-btn-base text-uppercase m-3">
            TODAY | TOMMOROW
        </div>
        <div class="bet-btn bet-btn-base text-uppercase m-3">
            CHOOSE SPORTS
        </div>
        {{-- <div class="bet-btn bet-btn-base text-uppercase m-3">
            CHOOSE LEAGUE
        </div> --}}
        <div class="py-3">
            <select class="bet-btn bet-btn-base text-uppercase custom-select">
                <option selected>CHOOSE LEAGUE</option>
                <option value="1">ALL LEAGUES</option>
                <option value="2">FOOTBALL</option>
                <option value="3">NFL, NCAAF, CFL, USFL</option>
                <option value="2">BASKETBALL</option>
                <option value="2">NBA, NCAAB, WNBA</option>
                <option value="2">BASEBALL, MLB</option>
                <option value="2">HOCKEY, NHL</option>
                <option value="2">FIFA</option>
                <option value="2">EPL, CHAMPIONS, LA LIGA, MLS, PRIMERA (MX)</option>
            </select>
        </div>
    </div> -->

    <div class="row">
        <!-- FIRST -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-6">

            <div class="card p-3">
                <div class="d-flex justify-content-between">
                    <div class="teams">
                        <h5 class="text-center mb-3"><strong>503</strong></h5>
                        <img src="/img/nbalogo_resize/795.png" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
                        <h5 class="text-center mt-3"><strong>244.5</strong></h5>
                    </div>
                    <div class="lines">
                        <h5 class="text-center"><strong>SU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>ATS</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>OU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                    </div>
                     <div class="sched text-center">
                     <h5 class="d-block mt-2">Friday 11/25</h5>
                    <h5 class="d-block mt-2 mb-3">8:30 PM EST</h5>
                        <div class="d-flex justify-content-center text-center mt-3">
                            <!-- <div class="mx-1 mx-sm-3">
                                <div class="border-dotted">
                                    <h5 class="dashed-number"> -4.5</h5>
                                </div>
                                <h5 class="text-center mt-2 number-below-dashed"><strong>504</strong></h5>
                            </div> -->

                            <!-- <div class="mx-1">
                                <small><b>Side</b></small>
                                <small class="d-block">42%</small>
                                <small class="d-block">58%</small>
                            </div> -->

                            <div class="mx-1">
                                <small><b>MEM Next</b></small>
                                <small class="d-block">@Brk</small>
                                <small class="d-block">12/09</small>
                            </div>

                            <div class="mx-1">
                                <small><b>LAL Next</b></small>
                                <small class="d-block">vs LAC</small>
                                <small class="d-block">12/12</small>
                            </div>

                            <!-- <div class="mx-1 mx-sm-3">
                                <div class="border-dotted">
                                    <h5 class="dashed-number"> 219</h5>
                                </div>
                                <h5 class="text-center mt-2 number-below-dashed"><strong>503</strong></h5>
                            </div> -->

                        </div>
                        
                        <!-- <span class="text-uppercase smaller-text d-block mt-2">FRIDAY APRIL 27 | 8:30PM EST</span>
                        <span class="text-uppercase d-block last-nba-font-size mt-2"><b>Last Mtg: 04/26/23</b></span>
                        <span class="text-uppercase d-block last-nba-font-size"><b>MEM 116 vs LAL 99 MEM -4.5 || Und 223</b></span> -->
                    </div>
                    <div class="lines">
                        <h5 class="text-center"><strong>SU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>ATS</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>OU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                    </div>
                    <div class="teams">
                        <h5 class="text-center mb-3"><strong>504</strong></h5>
                        <img src="/img/nbalogo_resize/58419d0aa6515b1e0ad75a6c2.png" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
                        <h5 class="text-center mt-3"><strong>-14.5</strong></h5>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mx-0">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 four-boxes">
                    <div class="d-flex">
                        <!-- <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                            <label class="custom-control-label" for="customCheck1"></label>
                        </div> -->
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">
                            <!-- <div class="d-flex justify-content-between"> -->
                            <!-- <span class="d-block">
                                    <div class="custom-control custom-checkbox" style="padding-left:0px !important">
                                        <b>Home</b>
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span> -->
                                <!-- <span class="d-block"><b>Home</b></span>
                                <div class="custom-control custom-switch text-left d-flex justify-content-end">
                                    <label class="switch" for="customSwitch1">
                                        <input type="checkbox" class="custom-control-input" id="customSwitch1">
                                        <span class="slider"></span>
                                    </label>
                                </div> -->
                            <!-- </div> -->
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Off Home</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo_resize/795.png" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Away</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">14-29 (33%)</span>
                                    <span class="d-block">19-23 (45%)</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">23-21 (52%)</span>
                                    <span class="d-block">18-24 (43%)</span>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 four-boxes">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Home</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo_resize/58419d0aa6515b1e0ad75a6c.png" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Off Home</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">14-29 (33%)</span>
                                    <span class="d-block">19-23 (45%)</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">23-21 (52%)</span>
                                    <span class="d-block">18-24 (43%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Off Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo_resize/795.png" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Dogs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">14-29 (33%)</span>
                                    <span class="d-block">19-23 (45%)</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">23-21 (52%)</span>
                                    <span class="d-block">18-24 (43%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo_resize/58419d0aa6515b1e0ad75a6c.png" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Off Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">14-29 (33%)</span>
                                    <span class="d-block">19-23 (45%)</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">23-21 (52%)</span>
                                    <span class="d-block">18-24 (43%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mb-3">
                <div class="d-flex">
                    <button class="btn card">Apply Filters</button>
                    <button class="btn card border-red">YTD</button>
                    <!-- <button class="btn card">1st H</button> -->
                    <button class="btn card">Series</button>
                    <button class="btn card">Clear</button>
                </div>
            </div>


                 
            <div class="row mb-5 g-5 mobile-view">
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
                <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                        <div class="bg-header-custom d-flex align-items-center flex-wrap h-100">
                            <img src="img/nbalogo/58419b7da6515b1e0ad75a51.png" alt="" class="img-fluid" width="80">
                            <img src="img/headshots/bitler.png" alt="" class="img-fluid rounded-circle"><div class="ml-3">
                                <a href="" class="text-white">Brian Bitler</a>
                                <div class="black__border mt-2">
                                    <h6>
                                        <b>17 of 9<br>
                                            <hr class="my-1 hr-black-border">
                                            L26
                                        </b>
                                    </h6>
                                </div>
                            </div>
                            <img src="img/nbalogo/CHI.png" alt="" class="img-fluid" width="80">                    
                        </div>                
                    </div>
                </div>
            </div>
        
        </div>
   

        <!-- SECOND -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-6">
            <div class="card p-3">
                <div class="d-flex justify-content-between">
                    <div class="teams">
                        <h5 class="text-center mb-3"><strong>503</strong></h5>
                        <img src="/img/nbalogo_resize/795.png" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
                        <h5 class="text-center mt-3"><strong>244.5</strong></h5>
                    </div>
                    <div class="lines">
                        <h5 class="text-center"><strong>SU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>ATS</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>OU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                    </div>
                     <div class="sched text-center">
                     <h5 class="d-block mt-2">Friday 11/25</h5>
                    <h5 class="d-block mt-2 mb-3">8:30 PM EST</h5>
                        <div class="d-flex justify-content-center text-center mt-3">
                            <!-- <div class="mx-1 mx-sm-3">
                                <div class="border-dotted">
                                    <h5 class="dashed-number"> -4.5</h5>
                                </div>
                                <h5 class="text-center mt-2 number-below-dashed"><strong>504</strong></h5>
                            </div> -->

                            <!-- <div class="mx-1">
                                <small><b>Side</b></small>
                                <small class="d-block">42%</small>
                                <small class="d-block">58%</small>
                            </div> -->

                            <div class="mx-1">
                                <small><b>MEM Next</b></small>
                                <small class="d-block">@Brk</small>
                                <small class="d-block">12/09</small>
                            </div>

                            <div class="mx-1">
                                <small><b>LAL Next</b></small>
                                <small class="d-block">vs LAC</small>
                                <small class="d-block">12/12</small>
                            </div>

                            <!-- <div class="mx-1 mx-sm-3">
                                <div class="border-dotted">
                                    <h5 class="dashed-number"> 219</h5>
                                </div>
                                <h5 class="text-center mt-2 number-below-dashed"><strong>503</strong></h5>
                            </div> -->

                        </div>
                        
                        <!-- <span class="text-uppercase smaller-text d-block mt-2">FRIDAY APRIL 27 | 8:30PM EST</span>
                        <span class="text-uppercase d-block last-nba-font-size mt-2"><b>Last Mtg: 04/26/23</b></span>
                        <span class="text-uppercase d-block last-nba-font-size"><b>MEM 116 vs LAL 99 MEM -4.5 || Und 223</b></span> -->
                    </div>
                    <div class="lines">
                        <h5 class="text-center"><strong>SU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>ATS</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>OU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                    </div>
                    <div class="teams">
                        <h5 class="text-center mb-3"><strong>504</strong></h5>
                        <img src="/img/nbalogo_resize/58419d0aa6515b1e0ad75a6c2.png" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
                        <h5 class="text-center mt-3"><strong>-14.5</strong></h5>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mx-0">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6  four-boxes">
                    <div class="d-flex">
                        <!-- <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                            <label class="custom-control-label" for="customCheck1"></label>
                        </div> -->
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">
                            <!-- <div class="d-flex justify-content-between"> -->
                            <!-- <span class="d-block">
                                    <div class="custom-control custom-checkbox" style="padding-left:0px !important">
                                        <b>Home</b>
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span> -->
                                <!-- <span class="d-block"><b>Home</b></span>
                                <div class="custom-control custom-switch text-left d-flex justify-content-end">
                                    <label class="switch" for="customSwitch1">
                                        <input type="checkbox" class="custom-control-input" id="customSwitch1">
                                        <span class="slider"></span>
                                    </label>
                                </div> -->
                            <!-- </div> -->
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Off Home</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo_resize/795.png" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Away</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">14-29 (33%)</span>
                                    <span class="d-block">19-23 (45%)</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">23-21 (52%)</span>
                                    <span class="d-block">18-24 (43%)</span>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-6 col-lg-6   four-boxes">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Home</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo_resize/58419d0aa6515b1e0ad75a6c.png" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Off Home</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">14-29 (33%)</span>
                                    <span class="d-block">19-23 (45%)</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">23-21 (52%)</span>
                                    <span class="d-block">18-24 (43%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Off Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo_resize/795.png" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Dogs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">14-29 (33%)</span>
                                    <span class="d-block">19-23 (45%)</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">23-21 (52%)</span>
                                    <span class="d-block">18-24 (43%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo_resize/58419d0aa6515b1e0ad75a6c.png" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Off Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">14-29 (33%)</span>
                                    <span class="d-block">19-23 (45%)</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">23-21 (52%)</span>
                                    <span class="d-block">18-24 (43%)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mb-3">
                <div class="d-flex">
                    <button class="btn card">Apply Filters</button>
                    <button class="btn card border-red">YTD</button>
                    <!-- <button class="btn card">1st H</button> -->
                    <button class="btn card">Series</button>
                    <button class="btn card">Clear</button>
                </div>
            </div>


            <div class="row mb-5 g-5 mobile-view">
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
                    <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                    <div class="bg-header-custom d-flex align-items-center flex-wrap  h-100">
                        <img src="img/nbalogo/58419bc5a6515b1e0ad75a56.png" alt="" class="img-fluid" width="80">
                        <img src="img/headshots/jamesp.png" alt="" class="img-fluid rounded-circle"><div class="ml-3">
                            <a href="" class="text-white">James Patrick</a>
                            <div class="black__border mt-2">
                                <h6>
                                    <b>3 of 4<br>
                                        <hr class="my-1 hr-black-border">
                                        Plus Days
                                    </b>
                                </h6>
                            </div>
                        </div>
                        <img src="img/nbalogo/58419ce2a6515b1e0ad75a69.png" alt="" class="img-fluid" width="60">                        
                    </div>                    
                </div>                
            </div>


            <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
            <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                <div class="bg-header-custom d-flex align-items-center flex-wrap  h-100">
                    <img src="img/nbalogo/58419ca3a6515b1e0ad75a64.png" alt="" class="img-fluid" width="60">
                    <img src="img/headshots/Nellys_sm.png" alt="" class="img-fluid rounded-circle"><div class="ml-3">
                        <a href="" class="text-white">Joe D'Amico</a>
                        <div class="black__border mt-2">
                            <h6>
                                <b>3 Winning<br>
                                    <hr class="my-1 hr-black-border">
                                    Weeks
                                </b>
                            </h6>
                        </div>
                    </div>
                    <img src="img/nbalogo/58419c4ca6515b1e0ad75a5f.png" alt="" class="img-fluid" width="70">
                    
                </div>
                
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
            <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                    <div class="bg-header-custom d-flex align-items-center flex-wrap  h-100">
                        <img src="img/nbalogo/58419cc8a6515b1e0ad75a67.png" alt="" class="img-fluid" width="80">                        
                        <img src="img/headshots/jf_sm.png" alt="" class="img-fluid rounded-circle"><div class="ml-3">
                            <a href="" class="text-white">Jim Feist</a>
                            <div class="black__border mt-2">
                                <h6>
                                    <b>4 of 0<br>
                                        <hr class="my-1 hr-black-border">
                                        L4
                                    </b>
                                </h6>
                            </div>
                        </div>
                        <img src="img/nbalogo/58419cbca6515b1e0ad75a66.png" alt="" class="img-fluid" width="80">
                        
                    </div>
                    
                </div>
        </div>
        </div>


            </div>


        </div>
    </div>


   

    <div class="row mb-5 g-5 desktop-view">
        <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
        <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                <div class="bg-header-custom d-flex align-items-center flex-wrap h-100">
                    <img src="img/nbalogo/58419b7da6515b1e0ad75a51.png" alt="" class="img-fluid" width="80">
                    <img src="img/headshots/bitler.png" alt="" class="img-fluid rounded-circle"><div class="ml-3">
                        <a href="" class="text-white">Brian Bitler</a>
                        <div class="black__border mt-2">
                            <h6>
                                <b>17 of 9<br>
                                    <hr class="my-1 hr-black-border">
                                    L26
                                </b>
                            </h6>
                        </div>
                    </div>
                    <img src="img/nbalogo/CHI.png" alt="" class="img-fluid" width="80">                    
                </div>                
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
        <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                <div class="bg-header-custom d-flex align-items-center flex-wrap  h-100">
                    <img src="img/nbalogo/58419bc5a6515b1e0ad75a56.png" alt="" class="img-fluid" width="80">
                    <img src="img/headshots/jamesp.png" alt="" class="img-fluid rounded-circle"><div class="ml-3">
                        <a href="" class="text-white">James Patrick</a>
                        <div class="black__border mt-2">
                            <h6>
                                <b>3 of 4<br>
                                    <hr class="my-1 hr-black-border">
                                    Plus Days
                                </b>
                            </h6>
                        </div>
                    </div>
                    <img src="img/nbalogo/58419ce2a6515b1e0ad75a69.png" alt="" class="img-fluid" width="60">
                    
                </div>
                
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
            <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                <div class="bg-header-custom d-flex align-items-center flex-wrap  h-100">
                    <img src="img/nbalogo/58419ca3a6515b1e0ad75a64.png" alt="" class="img-fluid" width="60">
                    <img src="img/headshots/Nellys_sm.png" alt="" class="img-fluid rounded-circle"><div class="ml-3">
                        <a href="" class="text-white">Joe D'Amico</a>
                        <div class="black__border mt-2">
                            <h6>
                                <b>3 Winning<br>
                                    <hr class="my-1 hr-black-border">
                                    Weeks
                                </b>
                            </h6>
                        </div>
                    </div>
                    <img src="img/nbalogo/58419c4ca6515b1e0ad75a5f.png" alt="" class="img-fluid" width="70">
                    
                </div>
                
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
            <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                    <div class="bg-header-custom d-flex align-items-center flex-wrap  h-100">
                        <img src="img/nbalogo/58419cc8a6515b1e0ad75a67.png" alt="" class="img-fluid" width="80">                        
                        <img src="img/headshots/jf_sm.png" alt="" class="img-fluid rounded-circle"><div class="ml-3">
                            <a href="" class="text-white">Jim Feist</a>
                            <div class="black__border mt-2">
                                <h6>
                                    <b>4 of 0<br>
                                        <hr class="my-1 hr-black-border">
                                        L4
                                    </b>
                                </h6>
                            </div>
                        </div>
                        <img src="img/nbalogo/58419cbca6515b1e0ad75a66.png" alt="" class="img-fluid" width="80">
                        
                    </div>
                    
                </div>
        </div>

        
    </div>
</div>
</div>

</div>
@endsection