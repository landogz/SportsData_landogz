@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/home.css') }}">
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
.desktop-view{
    
    display:none !important;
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

.single-upcoming-match{
    box-shadow: 0 0 8px 6px rgba(0, 0, 0, 0.04);
    padding: 10px;
}
  
.center-box {
    width: 63% !important;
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

    <div class="row mt-2">
        <!-- FIRST -->
       <!-- @foreach ($data as $timestampKey => $timestampData)
       @php

    $controller = app()->make('App\Http\Controllers\MatchupController');

    // echo $timestampData['iTeamID'];
    $result = $controller->yourMethod($timestampData['iTeamID']);
    
    // Use the result in your view
    echo $result->logo;
   
@endphp

       @endforeach -->
       
    @foreach(array_chunk($data, 2) as $pair)
      <!-- start ni -->
      @php

$controller = app()->make('App\Http\Controllers\MatchupController');

// echo $item['iTeamID'];
$result1 = $controller->yourMethod($pair[0]['iTeamID']);
$result2 = $controller->yourMethod($pair[1]['iTeamID']);
$filter1 = $pair[0]['colGameRoles'][0] . '|' .  $pair[0]['colGameRoles'][1] .'|'.  $pair[0]['colGameRoles'][2] . '|' . $pair[0]['colGameRoles'][3] ;
$filter2 = $pair[1]['colGameRoles'][0] . '|' .  $pair[1]['colGameRoles'][1] .'|'.  $pair[1]['colGameRoles'][2] . '|' . $pair[1]['colGameRoles'][3] ;
$rot1 =    $pair[0]['rot'];
$rot2 =    $pair[1]['rot'];
$rule1_1 = $pair[0]['colGameRoles'][0];
$rule1_2 = $pair[0]['colGameRoles'][1];
$rule1_3 = $pair[0]['colGameRoles'][2];
$rule1_4 = $pair[0]['colGameRoles'][3];
$filter1YTD = $pair[0][($rule1_1 . '|YTD')];
$filter1SERIES = $pair[0][($rule1_1 . '|SERIES')];
$filter2YTD = $pair[0][($rule1_2 . '|YTD')];
$filter2SERIES = $pair[0][($rule1_2 . '|SERIES')];
$filter12YTD = $pair[0][($rule1_1 .'|'.$rule1_2 . '|YTD')];
$filter12SERIES = $pair[0][($rule1_1 .'|'.$rule1_2 . '|SERIES')];
$filter13YTD = $pair[0][($rule1_1 .'|'.$rule1_3 . '|YTD')];
$filter13SERIES = $pair[0][($rule1_1 .'|'.$rule1_3 . '|SERIES')];
$filter14YTD = $pair[0][($rule1_1 .'|'.$rule1_4 . '|YTD')];
$filter14SERIES = $pair[0][($rule1_1 .'|'.$rule1_4 . '|SERIES')];
$filter23YTD = $pair[0][($rule1_2 .'|'.$rule1_3 . '|YTD')];
$filter23SERIES = $pair[0][($rule1_2 .'|'.$rule1_3 . '|SERIES')];
$filter24YTD = $pair[0][($rule1_2 .'|'.$rule1_4 . '|YTD')];
$filter24SERIES = $pair[0][($rule1_2 .'|'.$rule1_4 . '|SERIES')];
$filter34YTD = $pair[0][($rule1_3 .'|'.$rule1_4 . '|YTD')];
$filter34SERIES = $pair[0][($rule1_3 .'|'.$rule1_4 . '|SERIES')];
$filter3YTD = $pair[0][($rule1_3  . '|YTD')];
$filter3SERIES = $pair[0][($rule1_3 . '|SERIES')];
$filter123YTD = $pair[0][($rule1_1 .'|'.$rule1_2 .'|'.$rule1_3 . '|YTD')];
$filter123SERIES = $pair[0][($rule1_1 .'|'.$rule1_2 .'|'.$rule1_3 . '|SERIES')];
$filter124YTD = $pair[0][($rule1_1 .'|'.$rule1_2 .'|'.$rule1_4 . '|YTD')];
$filter124SERIES = $pair[0][($rule1_1 .'|'.$rule1_2 .'|'.$rule1_4 . '|SERIES')];
$filter134YTD = $pair[0][($rule1_1 .'|'.$rule1_3 .'|'.$rule1_4 . '|YTD')];
$filter134SERIES = $pair[0][($rule1_1 .'|'.$rule1_3 .'|'.$rule1_4 . '|SERIES')];
$filter234YTD = $pair[0][($rule1_2 .'|'.$rule1_3 .'|'.$rule1_4 . '|YTD')];
$filter234SERIES = $pair[0][($rule1_2 .'|'.$rule1_3 .'|'.$rule1_4 . '|SERIES')];
$filter4YTD = $pair[0][($rule1_3 . '|YTD')];
$filter4SERIES = $pair[0][($rule1_3 . '|SERIES')];
$filter1234YTD = $pair[0][($rule1_1 .'|'. $rule1_2 .'|'.$rule1_3 .'|'.$rule1_4 . '|YTD')];
$filter1234SERIES = $pair[0][($rule1_1 .'|'.$rule1_2 .'|'.$rule1_3 .'|'.$rule1_4 . '|SERIES')];


$rule2_1 = $pair[1]['colGameRoles'][0];
$rule2_2 = $pair[1]['colGameRoles'][1];
$rule2_3 = $pair[1]['colGameRoles'][2];
$rule2_4 = $pair[1]['colGameRoles'][3];
$filter1YTD2 = $pair[1][($rule2_1 . '|YTD')];
$filter1SERIES2 = $pair[1][($rule2_1 . '|SERIES')];
$filter2YTD2 = $pair[1][($rule2_2 . '|YTD')];
$filter2SERIES2 = $pair[1][($rule2_2 . '|SERIES')];
$filter12YTD2 = $pair[1][($rule2_1 .'|'.$rule2_2 . '|YTD')];
$filter12SERIES2 = $pair[1][($rule2_1 .'|'.$rule2_2 . '|SERIES')];
$filter13YTD2 = $pair[1][($rule2_1 .'|'.$rule2_3 . '|YTD')];
$filter13SERIES2 = $pair[1][($rule2_1 .'|'.$rule2_3 . '|SERIES')];
$filter14YTD2 = $pair[1][($rule2_1 .'|'.$rule2_4 . '|YTD')];
$filter14SERIES2 = $pair[1][($rule2_1 .'|'.$rule2_4 . '|SERIES')];
$filter23YTD2 = $pair[1][($rule2_2 .'|'.$rule2_3 . '|YTD')];
$filter23SERIES2 = $pair[1][($rule2_2 .'|'.$rule2_3 . '|SERIES')];
$filter24YTD2 = $pair[1][($rule2_2 .'|'.$rule2_4 . '|YTD')];
$filter24SERIES2 = $pair[1][($rule2_2 .'|'.$rule2_4 . '|SERIES')];
$filter34YTD2 = $pair[1][($rule2_3 .'|'.$rule2_4 . '|YTD')];
$filter34SERIES2 = $pair[1][($rule2_3 .'|'.$rule2_4 . '|SERIES')];
$filter3YTD2 = $pair[1][($rule2_3  . '|YTD')];
$filter3SERIES2 = $pair[1][($rule2_3 . '|SERIES')];
$filter123YTD2 = $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 . '|YTD')];
$filter123SERIES2 = $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 . '|SERIES')];
$filter124YTD2 = $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_4 . '|YTD')];
$filter124SERIES2 = $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_4 . '|SERIES')];
$filter134YTD2 = $pair[1][($rule2_1 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')];
$filter134SERIES2 = $pair[1][($rule2_1 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')];
$filter234YTD2 = $pair[1][($rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')];
$filter234SERIES2 = $pair[1][($rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')];
$filter4YTD2 = $pair[1][($rule2_3 . '|YTD')];
$filter4SERIES2 = $pair[1][($rule2_3 . '|SERIES')];
$filter1234YTD2 = $pair[1][($rule2_1 .'|'. $rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')];
$filter1234SERIES2 = $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')];
// Use the result in your view


@endphp
      <div class="col-12 col-sm-12 col-md-12 col-lg-6">
            <div class="card p-3">
                <div class="d-flex justify-content-between">
                
                    <div class="lines">
                        <h5 class="text-center"><strong>SU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>ATS</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>OU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                    </div>
                    <div class="teams">
                    <h5 class="text-center mb-3"><strong>{{$rot1}}</strong></h5>
                        <img src="{{$result1->logo}}" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
                        <h5 class="text-center mt-3"><strong>{{$result1->team_fullname}}</strong></h5>
                    <small>{{$filter1}}</small>
                    </div>
                     <div class="sched text-center">
                     <!-- <h5 class="d-block mt-2">VS</h5>
                    <h5 class="d-block mt-2 mb-3">8:30 PM EST</h5> -->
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
                    <div class="teams">
                        <h5 class="text-center mb-3"><strong>{{$rot2}}</strong></h5>
                        <img src="{{$result2->logo}}" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
                        <h5 class="text-center mt-3"><strong>{{$result2->team_fullname}}</strong></h5>
                        <small>{{$filter1}}</small>
                    </div>
                    <div class="lines">
                        <h5 class="text-center"><strong>SU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>ATS</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>OU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                    </div>
<<<<<<< HEAD
               
=======
                    <div class="teams">
                        <h5 class="text-center mb-3"><strong>504</strong></h5>
                        <img src="/img/nbalogo/LAK.png" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
                        <h5 class="text-center mt-3"><strong>-14.5</strong></h5>
                    </div>
>>>>>>> dcfd3d4929e83fc93459b020ec3887be46a0a510
                </div>
            </div>

            <div class="row justify-content-center mx-0">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 four-boxes px-md-1">
                    <div class="d-flex">
                        <!-- <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                            <label class="custom-control-label" for="customCheck1"></label>
                        </div> -->
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100 p-3">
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

                            <!-- Filter 1 YTD -->
                            <div class="d-flex justify-content-between align-items-start YTD">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{$filter1YTD['tAppliedFilter']}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck17">
                                    <label class="custom-control-label" for="customCheck17"></label>
                                </div>
                            </span>
                                <div class="">
<<<<<<< HEAD
                                    <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                   
=======
                                    <img src="/img/nbalogo/MEM.png" width="60" height="60" alt="" class=" d-block mx-auto">
>>>>>>> dcfd3d4929e83fc93459b020ec3887be46a0a510
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{$filter1YTD2['tAppliedFilter']}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck18">
                                    <label class="custom-control-label" for="customCheck18"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter1YTD['tATSTally']}} </span>
                                    <span class="d-block">{{$filter1YTD['tOUTally']}} </span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter1YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter1YTD2['tOUTally']}} </span>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

<<<<<<< HEAD
                <!-- FILTER 1 SERIES -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 four-boxes SERIES">
=======
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 four-boxes px-md-1">
>>>>>>> dcfd3d4929e83fc93459b020ec3887be46a0a510
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100  p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{$filter1SERIES['tAppliedFilter']}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck3">
                                    <label class="custom-control-label" for="customCheck3"></label>
                                </div>
                            </span>
                                <div class="">
<<<<<<< HEAD
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                
=======
                                    <img src="/img/nbalogo/LAK.png" width="60" height="60" alt="" class=" d-block mx-auto">
>>>>>>> dcfd3d4929e83fc93459b020ec3887be46a0a510
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{$filter1SERIES2['tAppliedFilter']}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck4">
                                    <label class="custom-control-label" for="customCheck4"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter1SERIES['tATSTally']}}</span>
                                    <span class="d-block">{{$filter1SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter1SERIES2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter1SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILTER 2 YTD -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100 p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{$filter2YTD['tAppliedFilter']}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck5">
                                    <label class="custom-control-label" for="customCheck5"></label>
                                </div>
                            </span>
                                <div class="">
<<<<<<< HEAD
               
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
=======
                                    <img src="/img/nbalogo/MEM.png" width="60" height="60" alt="" class=" d-block mx-auto">
>>>>>>> dcfd3d4929e83fc93459b020ec3887be46a0a510
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{$filter2YTD2['tAppliedFilter']}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck6">
                                    <label class="custom-control-label" for="customCheck6"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter2YTD['tATSTally']}}</span>
                                    <span class="d-block">{{$filter2YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                <span class="d-block">{{$filter2YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter2YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- FILTER 2 SERIES -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100 p-3">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter2SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck7">
                                    <label class="custom-control-label" for="customCheck7"></label>
                                </div>
                            </span>
                                <div class="">
<<<<<<< HEAD
                                <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">         
=======
                                    <img src="/img/nbalogo/LAK.png" width="60" height="60" alt="" class=" d-block mx-auto">
>>>>>>> dcfd3d4929e83fc93459b020ec3887be46a0a510
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter2SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck8">
                                    <label class="custom-control-label" for="customCheck8"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter2SERIES['tATSTally']}}</span>
                            <span class="d-block">{{$filter2SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                <span class="d-block">{{$filter2SERIES2['tATSTally']}}</span>
                                 <span class="d-block">{{$filter2SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- FILTER 12 YTD -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter12YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                 
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter12YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter12YTD['tATSTally']}}</span>
                            <span class="d-block">{{$filter12YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                <span class="d-block">{{$filter12YTD2['tATSTally']}}</span>
                                <span class="d-block">{{$filter12YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- FILTER 12 SERIES -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter12SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                   
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter12SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter12SERIES['tATSTally']}}</span>
                            <span class="d-block">{{$filter12SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                <span class="d-block">{{$filter12SERIES2['tATSTally']}}</span>
                                <span class="d-block">{{$filter12SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    <!-- FILTER 13 YTD -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter13YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter13YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter13YTD['tATSTally']}}</span>
                            <span class="d-block">{{$filter134YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                            <span class="d-block">{{$filter13YTD2['tATSTally']}}</span>
                            <span class="d-block">{{$filter13YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- FILTER 13 SERIES -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter13SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter13SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter13SERIES['tATSTally']}}</span>
                            <span class="d-block">{{$filter13SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                            <span class="d-block">{{$filter13SERIES2['tATSTally']}}</span>
                            <span class="d-block">{{$filter13SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILTER 14 YTD -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter14YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                   
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter14YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter14YTD['tATSTally']}}</span>
                            <span class="d-block">{{$filter14YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                <span class="d-block">{{$filter14YTD2['tATSTally']}}</span>
                                <span class="d-block">{{$filter14YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

  <!-- FILTER 14 SERIES -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter14SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter14SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter14SERIES['tATSTally']}}</span>
                            <span class="d-block">{{$filter14SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                <span class="d-block">{{$filter14SERIES2['tATSTally']}}</span>
                                <span class="d-block">{{$filter14SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- FILTER 23 YTD -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter23YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                               
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter23YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter23YTD['tATSTally']}}</span>
                            <span class="d-block">{{$filter23YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                <span class="d-block">{{$filter23YTD2['tATSTally']}}</span>
                                <span class="d-block">{{$filter23YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- FILTER 23 SERIES -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter23SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                               
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter23SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter23SERIES['tATSTally']}}</span>
                            <span class="d-block">{{$filter23SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                <span class="d-block">{{$filter23SERIES2['tATSTally']}}</span>
                                <span class="d-block">{{$filter23SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

<!-- FILTER 24 YTD -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter24YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                 
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter24YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                            <span class="d-block">{{$filter24YTD['tATSTally']}}</span>
                            <span class="d-block">{{$filter24YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter24YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter24YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- FILTER 24 SERIES -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter24SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                  
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter24SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter24SERIES['tATSTally']}}</span>
                                    <span class="d-block">{{$filter24SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter24SERIES2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter24SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- FILTER 34 YTD -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter34YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                               
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter34YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter34YTD['tATSTally']}}</span>
                                    <span class="d-block">{{$filter34YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter34YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter34YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- FILTER 34 SERIES -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter34SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                               
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter34SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter34SERIES['tATSTally']}}</span>
                                    <span class="d-block">{{$filter34SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter34SERIES2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter34SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

             <!-- FILTER 3 YTD -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter3YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                  
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter3YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter3YTD['tATSTally']}}</span>
                                    <span class="d-block">{{$filter3YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter3YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter3YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILTER 3 SERIES -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter3SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                  
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter3SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter3SERIES['tATSTally']}}</span>
                                    <span class="d-block">{{$filter3SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter3SERIES2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter3SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILTER 123 YTD -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter123YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                               
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter123YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter123YTD['tATSTally']}}</span>
                                    <span class="d-block">{{$filter123YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter123YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter123YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- FILTER 123 SERIES -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter123SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                              
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter123SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter123SERIES['tATSTally']}}</span>
                                    <span class="d-block">{{$filter123SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter123SERIES2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter123SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- FILTER 134 YTD -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter134YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                  
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter134YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter134YTD['tATSTally']}}</span>
                                    <span class="d-block">{{$filter134YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter134YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter134YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

              <!-- FILTER 134 SERIES -->

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter134SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                   
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter134SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter134SERIES['tATSTally']}}</span>
                                    <span class="d-block">{{$filter134SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter134SERIES2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter134SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FILTER 4 YTD -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter4YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                              
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter4YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter4YTD['tATSTally']}}</span>
                                    <span class="d-block">{{$filter4YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter4YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter4YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- FILTER 4 SERIES --> 

                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter4SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                               
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter4SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter4SERIES['tATSTally']}}</span>
                                    <span class="d-block">{{$filter4SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter4SERIES2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter4SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- FILTER 1234 YTD -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter1234YTD['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter1234YTD2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter1234YTD['tATSTally']}}</span>
                                    <span class="d-block">{{$filter1234YTD['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter1234YTD2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter1234YTD2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            <!-- FILTER 1234 SERIES -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 SERIES">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter1234SERIES['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                   
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">{{ (str_replace('|', "\n", $filter1234SERIES2['tAppliedFilter']))}}</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck1">
                                    <label class="custom-control-label" for="customCheck1"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                            <div class="">
                                    <span class="d-block">{{$filter1234SERIES['tATSTally']}}</span>
                                    <span class="d-block">{{$filter1234SERIES['tOUTally']}}</span>
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="">
                                    <span class="d-block">{{$filter1234SERIES2['tATSTally']}}</span>
                                    <span class="d-block">{{$filter1234SERIES2['tOUTally']}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                


            </div>
            <!-- FILTER 12 YTD -->

               

            <div class="d-flex justify-content-center mb-3">
                <div class="d-flex">
                    <button class="btn card">Apply Filters</button>
                    <button class="btn card border-red">YTD</button>
                    <!-- <button class="btn card">1st H</button> -->
                    <button class="btn card">Series</button>
                    <button class="btn card">Clear</button>
                </div>
            </div>


                 
            <div class="row mb-5 g-5 hidden">
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mt-lg-1">
                <div class="rounded shadow-sm text-white " style="word-wrap: break-word;">
                        <div class="bg-header-custom d-flex align-items-center flex-wrap h-100">
                            <img src="img/nbalogo/BOS.png" alt="" class="img-fluid" width="80">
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
                            <img src="img/nbalogo/BRK.png" alt="" class="img-fluid" width="80">                    
                        </div>                
                    </div>
                </div>
            </div>

                <div class="row mb-5 g-5 mobile-view">
<<<<<<< HEAD
                    <div  id="display1_mobile" style="cursor: pointer;cursor: pointer;align-items: center;justify-content: center;display: flex;">   
						<div class="page-container" style="width: 90%;">
								<div class="page-container4"><h1 class="page-text"  id="sdx1_position_mobile"></h1></div>
							<div class="page-container1">
							<div class="page-container2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome2_mobile">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway2_mobile">
							</div>
							<div class="page-container3">
								<div class="page-container5">
								<div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image2_mobile">
									<span class="page-text1"><b  id="sdx1FirstName_mobile"></b><br><b  id="sdx1LastName_mobile"></b></span>
								</div>
								<div class="page-container7">
									<h2 class="page-text3" id="sdx1paw_mobile">$30</h2>
									<h1 class="page-text2 page-text"><p>STREAK</p><p   id="sdx1streak_mobile">24-6 NBA</p></h1>
								</div>
								</div>
							</div>
							</div>
						</div>



                        
					</div>
=======
                    <!-- 1st mobile  -->
                    <div  id="display1_mobile" style="cursor: pointer;margin: 25px;">  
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
                                    <img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result1_mobile">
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
>>>>>>> dcfd3d4929e83fc93459b020ec3887be46a0a510
                </div>
        </div>
        <!-- end ni -->
    @endforeach

  
   

<<<<<<< HEAD
       
=======
        <!-- SECOND -->
        <div class="col-12 col-sm-12 col-md-12 col-lg-6">
            <div class="card p-3">
                <div class="d-flex justify-content-between">
                    <div class="teams">
                        <h5 class="text-center mb-3"><strong>503</strong></h5>
                        <img src="/img/nbalogo/MEM.png" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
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
                        <img src="/img/nbalogo/LAK.png" width="80" height="80" alt="" class="img-fluid nbalogo-custom d-block mx-auto">
                        <h5 class="text-center mt-3"><strong>-14.5</strong></h5>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mx-0">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6  four-boxes px-md-1">
                    <div class="d-flex">
                        <!-- <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="customCheck1">
                            <label class="custom-control-label" for="customCheck1"></label>
                        </div> -->
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100  p-3">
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
                                    <input type="checkbox" class="custom-control-input" id="customCheck9">
                                    <label class="custom-control-label" for="customCheck9"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo/MEM.png" width="60" height="60" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Away</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck10">
                                    <label class="custom-control-label" for="customCheck10"></label>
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

                <div class="col-12 col-sm-12 col-md-6 col-lg-6   four-boxes px-md-1">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100  p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Home</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck11">
                                    <label class="custom-control-label" for="customCheck11"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo/LAK.png" width="60" height="60" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Off Home</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck12">
                                    <label class="custom-control-label" for="customCheck12"></label>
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
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100 p-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Off Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck13">
                                    <label class="custom-control-label" for="customCheck13"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo/MEM.png" width="60" height="60" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Dogs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck14">
                                    <label class="custom-control-label" for="customCheck14"></label>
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
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100 p-3">     
                            <div class="d-flex justify-content-between align-items-start">
                            <span class="d-block">
                                        <b style="padding-left: 7px;">Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck15">
                                    <label class="custom-control-label" for="customCheck15"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="/img/nbalogo/LAK.png" width="60" height="60" alt="" class=" d-block mx-auto">
                                </div>
                                <span class="d-block">
                                        <b style="padding-left: 7px;">Off Favs</b>
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="customCheck16">
                                    <label class="custom-control-label" for="customCheck16"></label>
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

        </div>


            </div>


        </div>
    </div>
>>>>>>> dcfd3d4929e83fc93459b020ec3887be46a0a510


   

    <div class="row mb-5 g-5 desktop-view">
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mb-1 ">
                    <div class="single-upcoming-match" id="ads1"  style="cursor: pointer;" >
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add1.png') }}" alt="" id="ads1_image" >
	                </div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded  mt-1 mb-1">
                    <div class="single-upcoming-match" id="ads2"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add2.png') }}" alt="" id="ads2_image"  >
	                </div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-1 mb-1">
                    <div class="single-upcoming-match" id="ads3"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add3.png') }}" alt="" id="ads3_image"  >
	                </div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded  mt-1 mb-1">
                    <div class="single-upcoming-match" id="ads4"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add4.png') }}" alt="" id="ads4_image"  >
	                </div>
                </div>
                        

                    <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-4 mb-4 " style="padding-left:0px !important;">
                        <div class="single-upcoming-match" id="display1" style="cursor: pointer;">
                            <div class="col  text-center">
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
								<div class="text-center">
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
                            <div class="col text-center">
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
                    </div>

                    
                    <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-4 mb-4" style="padding-right:0px !important;">
                        <div class="single-upcoming-match"  id="display2" style="cursor: pointer;">
                            <div class="col text-center">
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
								<div class="text-center">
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
                            <div class="col text-center">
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
                    </div>

                    <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-4 mb-4" style="padding-left:0px !important;">
                        <div class="single-upcoming-match"  id="display3" style="cursor: pointer;">
                            <div class="col text-center">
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
								<div class="text-center">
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
                                        <img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result3">
                                        <span class="team-name" id="result3_text"><b>PAW<br><p id="sdx3paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx3streak"></p></b></span>
									</div>
								</div>
							</div>
                            <div class="col text-center">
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
                    </div>

                    <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-4 mb-4" style="padding-right:0px !important;">
                        <div class="single-upcoming-match"  id="display4" style="cursor: pointer;">
                            <div class="col text-center">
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
								<div class="text-center">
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
                            <div class="col text-center">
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
                    </div>

        
    </div>
    

    <div class="row mb-5 g-5 mobile-view">

    	
                    
                    <!-- 2nd mobile -->
                    <div  id="display2_mobile" style="cursor: pointer;margin: 8px;">  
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
                                    <img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result2_mobile">
                                    <h1 class="home-text2" id="sdx2paw_mobile">$30</h1>
                                    <h1 class="home-text3"><p>STREAK</p><p   id="sdx2streak_mobile">24-6 NBA</p></h1>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                    <!--    <div class="page-container">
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
                    <div  id="display3_mobile" style="cursor: pointer;margin: 8px;">  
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
                                    <img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result3_mobile">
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
                    <div  id="display4_mobile" style="cursor: pointer;margin: 8px;">  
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
                                    <img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result4_mobile">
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
</div>

</div>

<script>
  
	function isMobileDevice() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}
	$(document).ready(function(){
		
		setTimeout(function() {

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

				$("#display1,#ads1").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl1;
				});
				$("#display2,#ads2").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl2;
				});

				$("#display3,#ads3").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl3;
				});

				$("#display4,#ads4").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl4;
				});

				$("#display1_mobile").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl1;
				});
				$("#display2_mobile").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl2;
				});

				$("#display3_mobile").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl3;
				});

				$("#display4_mobile").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl4;
				});
				
				$("#main_display").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.mainCapperUrl;
				}); 

                if (data.result !== '') {
                $(".ydays").css("display", "none");
                $("#result").css("display", "block");
                
                var resultImage = data.result === 'win' ? 'money.png' : 'trash.png';

                $('#result').attr('src', '/img/adds/' + resultImage).on('error', function() {
                    console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
                });
            } else {
                $(".ydays").css("display", "block");
                $("#result").css("display", "none");
            }

          if (data.result1 !== '') {
                $("#result1_text").css("display", "none");
                $("#sdx1paw_mobile").css("display", "none");
                $("#result1").css("display", "block");
                $("#result1_mobile").css("display", "block");
                
                var resultImage = data.result1 === 'win' ? 'money.png' : 'trash.png';

                $('#result1, #result1_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
                    console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
                });
            } else {
                $("#result1_text").css("display", "block");
                $("#sdx1paw_mobile").css("display", "block");
                $("#result1").css("display", "none");
                $("#result1_mobile").css("display", "none");
            }

            // Repeat the same pattern for other blocks

            if (data.result2 !== '') {
                $("#result2_text").css("display", "none");
                $("#sdx2paw_mobile").css("display", "none");
                $("#result2").css("display", "block");
                $("#result2_mobile").css("display", "block");
                
                var resultImage = data.result2 === 'win' ? 'money.png' : 'trash.png';

                $('#result2, #result2_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
                    console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
                });
            } else {
                $("#result2_text").css("display", "block");
                $("#sdx2paw_mobile").css("display", "block");
                $("#result2").css("display", "none");
                $("#result2_mobile").css("display", "none");
            }

            // Repeat the same pattern for other blocks

            if (data.result3 !== '') {
                $("#result3_text").css("display", "none");
                $("#sdx3paw_mobile").css("display", "none");
                $("#result3").css("display", "block");
                $("#result3_mobile").css("display", "block");
                
                var resultImage = data.result3 === 'win' ? 'money.png' : 'trash.png';

                $('#result3, #result3_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
                    console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
                });
            } else {
                $("#result3_text").css("display", "block");
                $("#sdx3paw_mobile").css("display", "block");
                $("#result3").css("display", "none");
                $("#result3_mobile").css("display", "none");
            }

            // Repeat the same pattern for other blocks

            if (data.result4 !== '') {
                $("#result4_text").css("display", "none");
                $("#sdx4paw_mobile").css("display", "none");
                $("#result4").css("display", "block");
                $("#result4_mobile").css("display", "block");
                
                var resultImage = data.result4 === 'win' ? 'money.png' : 'trash.png';

                $('#result4, #result4_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
                    console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
                });
            } else {
                $("#result4_text").css("display", "block");
                $("#sdx4paw_mobile").css("display", "block");
                $("#result4").css("display", "none");
                $("#result4_mobile").css("display", "none");
            }



				if(data.sdx1FirstName === 'ADS1' || data.sdx1FirstName === 'ADS2' || data.sdx1FirstName === 'ADS3'  || data.sdx1FirstName === 'ADS4' || data.sdx1FirstName === 'ADS5')
                {
                    if (isMobileDevice()) {
                        $('#ads1_image').attr('src', '/img/'+ 'adds/' +   'mobile_' + data.sdx1FirstName + '.png').on('error', function() {
                            console.error('Error loading maincapper image:',  '/img/'+ data.loc1 +  data.sdx1FirstName + '.png');
                        });
                    } else {
                        $('#ads1_image').attr('src', '/img/'+ 'adds/' + data.sdx1FirstName + '.png').on('error', function() {
                            console.error('Error loading maincapper image:',  '/img/'+ data.loc1 +  data.sdx1FirstName + '.png');
                        });
                    }
                    
                    $("#ads1").show();
                        $("#display1").hide();
                        $("#display1_mobile").hide();
                }
                else{
                    $("#ads1").hide();
                    $("#display1").show();
                }
                if(data.sdx2FirstName === 'ADS1' || data.sdx2FirstName === 'ADS2' || data.sdx2FirstName === 'ADS3'  || data.sdx2FirstName === 'ADS4' || data.sdx2FirstName === 'ADS5')
                {
                    if (isMobileDevice()) {
                        $('#ads2_image').attr('src', '/img/'+ 'adds/' + 'mobile_' + data.sdx2FirstName + '.png').on('error', function() {
                        console.error('Error loading maincapper image:',  '/img/'+ data.loc2 +  data.sdx2FirstName + '.png');
                    });
                    } else {
                        $('#ads2_image').attr('src', '/img/'+ 'adds/' + '' + data.sdx2FirstName + '.png').on('error', function() {
                        console.error('Error loading maincapper image:',  '/img/'+ data.loc2 +  data.sdx2FirstName + '.png');
                    });
                    }
                        $("#ads2").show();
                        $("#display2").hide();
                        $("#display2_mobile").hide();
                    
                }
                else{                   
                    $("#ads2").hide();
                    $("#display2").show();
                }
                if(data.sdx3FirstName === 'ADS1' || data.sdx3FirstName === 'ADS2' || data.sdx3FirstName === 'ADS3'  || data.sdx3FirstName === 'ADS4' || data.sdx3FirstName === 'ADS5')
                {
                    if (isMobileDevice()) {
                    $('#ads3_image').attr('src', '/img/'+ 'adds/' + 'mobile_' + data.sdx3FirstName + '.png').on('error', function() {
                        console.error('Error loading maincapper image:',  '/img/'+ data.loc3 +  data.sdx3FirstName + '.png');
                    });
                    } else {
                    $('#ads3_image').attr('src', '/img/'+ 'adds/' + '' + data.sdx3FirstName + '.png').on('error', function() {
                        console.error('Error loading maincapper image:',  '/img/'+ data.loc3 +  data.sdx3FirstName + '.png');
                    });
                    }
                    $("#ads3").show();
                    $("#display3").hide();
                    $("#display3_mobile").hide();
                    
                }
                else{                   
                    $("#ads3").hide();
                    $("#display3").show();
                }
                if(data.sdx4FirstName === 'ADS1' || data.sdx4FirstName === 'ADS2' || data.sdx4FirstName === 'ADS3'  || data.sdx4FirstName === 'ADS4' || data.sdx4FirstName === 'ADS5')
				{
					if (isMobileDevice()) {
					$('#ads4_image').attr('src', '/img/'+ 'adds/' + 'mobile_' + data.sdx4FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc4 +  data.sdx1FirstName + '.png');
					});
					} else {
					$('#ads4_image').attr('src', '/img/'+ 'adds/' + '' + data.sdx4FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc4 +  data.sdx1FirstName + '.png');
					});
					}
					$("#ads4").show();
					$("#display4").hide();
					$("#display4_mobile").hide();
				}
				else{
					$("#ads4").hide();
					$("#display4").show();
				}

                if (!data.homelocation) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamhome1');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }
                if (!data.awaylocation) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamaway1');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }

				if (!data.home1location) {
					// Get the image element with id=teamhome2
					var image = document.getElementById('teamhome2');
					// Set the width and height attributes to 100
					image.width = 100;
					image.height = 100;
				}
				if (!data.away1location) {
					// Get the image element with id=teamhome2
					var image = document.getElementById('teamaway2');
					// Set the width and height attributes to 100
					image.width = 100;
					image.height = 100;
				}

                if (!data.home2location) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamhome3');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }
                if (!data.away2location) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamaway3');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }

                if (!data.home3location) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamhome4');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }
                if (!data.away3location) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamaway4');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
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
				$('#teamhome').attr('src', '/img/'+ data.location +'' +data.homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.location +'/' +data.homeImage);
				});
				$('#teamhome2').attr('src', '/img/'+ data.loc1 +'' + data.team1homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1homeImage);
				});
				$('#teamhome3').attr('src', '/img/'+ data.loc2 +'' + data.team2homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2homeImage);
				});
				$('#teamhome4').attr('src', '/img/'+ data.loc3 +'' + data.team3homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3homeImage);
				});
				$('#teamhome5').attr('src', '/img/'+ data.loc4 +'' + data.team4homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4homeImage);
				});
				$('#teamaway').attr('src', '/img/'+ data.location +'' + data.awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.location +'/' + data.awayImage);
				});
				$('#teamaway2').attr('src', '/img/'+ data.loc1 +'' + data.team1awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1awayImage);
				});
				$('#teamaway3').attr('src', '/img/'+ data.loc2 +'' + data.team2awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2awayImage);
				});
				$('#teamaway4').attr('src', '/img/'+ data.loc3 +'' + data.team3awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3awayImage);
				});
				$('#teamaway5').attr('src', '/img/'+ data.loc4 +'' + data.team4awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4awayImage);
				});


				//mobile view
				$('#teamhome2_mobile').attr('src', '/img/'+ data.loc1 +'/' + data.team1homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1homeImage);
				});
				$('#teamaway2_mobile').attr('src', '/img/'+ data.loc1 +'/' + data.team1awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1awayImage);
				});
				$('#teamhome3_mobile').attr('src', '/img/'+ data.loc2 +'/' + data.team2homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2homeImage);
				});
				$('#teamaway3_mobile').attr('src', '/img/'+ data.loc2 +'/' + data.team2awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2awayImage);
				});
				$('#teamhome4_mobile').attr('src', '/img/'+ data.loc3 +'/' + data.team3homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3homeImage);
				});
				$('#teamaway4_mobile').attr('src', '/img/'+ data.loc3 +'/' + data.team3awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3awayImage);
				});
				$('#teamhome5_mobile').attr('src', '/img/'+ data.loc4 +'/' + data.team4homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4homeImage);
				});
				$('#teamaway5_mobile').attr('src', '/img/'+ data.loc4 +'/' + data.team4awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4awayImage);
				});
				$('#maincapper-image2_mobile').attr('src', '/img/headshots/' + data.EcapersName1Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName1Avatar);
				});
				$('#maincapper-image3_mobile').attr('src', '/img/headshots/' + data.EcapersName2Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName2Avatar);
				});
				$('#maincapper-image4_mobile').attr('src', '/img/headshots/' + data.EcapersName3Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName3Avatar);
				});
				$('#maincapper-image5_mobile').attr('src', '/img/headshots/' + data.EcapersName4Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName4Avatar);
				});

        		$('#sdx1streak_mobile').text(data.sdx1streak);
        		$('#sdx1FirstName_mobile').text(data.sdx1FirstName);
        		$('#sdx1LastName_mobile').text(data.sdx1LastName);
        		$('#sdx1paw_mobile').text('$' + data.sdx1paw);
        		$('#sdx1_position_mobile').text(data.sdx1_position);


        		$('#sdx2streak_mobile').text(data.sdx2streak);
        		$('#sdx2FirstName_mobile').text(data.sdx2FirstName);
        		$('#sdx2LastName_mobile').text(data.sdx2LastName);
        		$('#sdx2paw_mobile').text('$' + data.sdx2paw);
        		$('#sdx2_position_mobile').text(data.sdx2_position);


        		$('#sdx3streak_mobile').text(data.sdx3streak);
        		$('#sdx3FirstName_mobile').text(data.sdx3FirstName);
        		$('#sdx3LastName_mobile').text(data.sdx3LastName);
        		$('#sdx3paw_mobile').text('$' + data.sdx3paw);
        		$('#sdx3_position_mobile').text(data.sdx3_position);


        		$('#sdx4streak_mobile').text(data.sdx4streak);
        		$('#sdx4FirstName_mobile').text(data.sdx4FirstName);
        		$('#sdx4LastName_mobile').text(data.sdx4LastName);
        		$('#sdx4paw_mobile').text('$' + data.sdx4paw);
        		$('#sdx4_position_mobile').text(data.sdx4_position);
				

				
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
 }, 2000);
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