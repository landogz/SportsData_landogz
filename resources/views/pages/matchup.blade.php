@extends('layouts.default')
@section('content')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<style>
    .series {
        display: none; /* Initially hide the div */
    }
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

.YTD b{
    font-size: 11px !important;
    font-weight: 900;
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
$event_id =  $pair[1]['event_id'];
$rule1_1 = isset($pair[0]['colGameRoles'][0]) ? $pair[0]['colGameRoles'][0] : "";
$rule1_2 = isset($pair[0]['colGameRoles'][1]) ? $pair[0]['colGameRoles'][1] : "";
$rule1_3 = isset($pair[0]['colGameRoles'][2]) ? $pair[0]['colGameRoles'][2] : "";
$rule1_4 = isset($pair[0]['colGameRoles'][3]) ? $pair[0]['colGameRoles'][3] : "";
$rule1_5 = isset($pair[0]['colGameRoles'][4]) ? $pair[0]['colGameRoles'][4] : "";
$rule1_6 = isset($pair[0]['colGameRoles'][5]) ? $pair[0]['colGameRoles'][5] : "";
$rule1_7 = isset($pair[0]['colGameRoles'][6]) ? $pair[0]['colGameRoles'][6] : "";
$rule1_8 = isset($pair[0]['colGameRoles'][7]) ? $pair[0]['colGameRoles'][7] : "";

$countNotVs1 =  $pair[0]['novs'];
$countNotVs2 =  $pair[1]['novs'];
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
$filter4YTD = $pair[0][($rule1_4 . '|YTD')];
$filter4SERIES = $pair[0][($rule1_3 . '|SERIES')];
$filter1234YTD = $pair[0][($rule1_1 .'|'. $rule1_2 .'|'.$rule1_3 .'|'.$rule1_4 . '|YTD')];
$filter1234SERIES = $pair[0][($rule1_1 .'|'.$rule1_2 .'|'.$rule1_3 .'|'.$rule1_4 . '|SERIES')];
//new datas
$filter15YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_5 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_5 . '|YTD'] : 'NULL';
$filter15SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_5 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_5 . '|SERIES'] : 'NULL';

$filter16YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_6 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_6 . '|YTD'] : 'NULL';
$filter16SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_6 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_6 . '|SERIES'] : 'NULL';

$filter17YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_7 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_7 . '|YTD'] : 'NULL';
$filter17SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_7 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_7 . '|SERIES'] : 'NULL';

$filter18YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_8 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_8 . '|YTD'] : 'NULL';
$filter18SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_8 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_8 . '|SERIES'] : 'NULL';

$filter25YTD = (null !== ($pair[0][$rule1_2 . '|' . $rule1_5 . '|YTD'] ?? null)) ? $pair[0][$rule1_2 . '|' . $rule1_5 . '|YTD'] : 'NULL';
$filter25SERIES = (null !== ($pair[0][$rule1_2 . '|' . $rule1_5 . '|SERIES'] ?? null)) ? $pair[0][$rule1_2 . '|' . $rule1_5 . '|SERIES'] : 'NULL';

$filter26YTD = (null !== ($pair[0][$rule1_2 . '|' . $rule1_6 . '|YTD'] ?? null)) ? $pair[0][$rule1_2 . '|' . $rule1_6 . '|YTD'] : 'NULL';
$filter26SERIES = (null !== ($pair[0][$rule1_2 . '|' . $rule1_6 . '|SERIES'] ?? null)) ? $pair[0][$rule1_2 . '|' . $rule1_6 . '|SERIES'] : 'NULL';

$filter27YTD = (null !== ($pair[0][$rule1_2 . '|' . $rule1_7 . '|YTD'] ?? null)) ? $pair[0][$rule1_2 . '|' . $rule1_7 . '|YTD'] : 'NULL';

$filter27SERIES = (null !== ($pair[0][$rule1_2 . '|' . $rule1_7 . '|SERIES'] ?? null)) ? $pair[0][$rule1_2 . '|' . $rule1_7 . '|SERIES'] : 'NULL';
$filter28YTD = (null !== ($pair[0][$rule1_2 . '|' . $rule1_8 . '|YTD'] ?? null)) ? $pair[0][$rule1_2 . '|' . $rule1_8 . '|YTD'] : 'NULL';
$filter28SERIES = (null !== ($pair[0][$rule1_2 . '|' . $rule1_8 . '|SERIES'] ?? null)) ? $pair[0][$rule1_2 . '|' . $rule1_8 . '|SERIES'] : 'NULL';

$filter35YTD = (null !== ($pair[0][$rule1_3 . '|' . $rule1_5 . '|YTD'] ?? null)) ? $pair[0][$rule1_3 . '|' . $rule1_5 . '|YTD'] : 'NULL';
$filter35SERIES = (null !== ($pair[0][$rule1_3 . '|' . $rule1_5 . '|SERIES'] ?? null)) ? $pair[0][$rule1_3 . '|' . $rule1_5 . '|SERIES'] : 'NULL';
$filter36YTD = (null !== ($pair[0][$rule1_3 . '|' . $rule1_6 . '|YTD'] ?? null)) ? $pair[0][$rule1_3 . '|' . $rule1_6 . '|YTD'] : 'NULL';
$filter36SERIES = (null !== ($pair[0][$rule1_3 . '|' . $rule1_6 . '|SERIES'] ?? null)) ? $pair[0][$rule1_3 . '|' . $rule1_6 . '|SERIES'] : 'NULL';
$filter37YTD = (null !== ($pair[0][$rule1_3 . '|' . $rule1_7 . '|YTD'] ?? null)) ? $pair[0][$rule1_3 . '|' . $rule1_7 . '|YTD'] : 'NULL';
$filter37SERIES = (null !== ($pair[0][$rule1_3 . '|' . $rule1_7 . '|SERIES'] ?? null)) ? $pair[0][$rule1_3 . '|' . $rule1_7 . '|SERIES'] : 'NULL';
$filter38YTD = (null !== ($pair[0][$rule1_3 . '|' . $rule1_8 . '|YTD'] ?? null)) ? $pair[0][$rule1_3 . '|' . $rule1_8 . '|YTD'] : 'NULL';
$filter38SERIES = (null !== ($pair[0][$rule1_3 . '|' . $rule1_8 . '|SERIES'] ?? null)) ? $pair[0][$rule1_3 . '|' . $rule1_8 . '|SERIES'] : 'NULL';

$filter45YTD = (null !== ($pair[0][$rule1_4 . '|' . $rule1_5 . '|YTD'] ?? null)) ? $pair[0][$rule1_4 . '|' . $rule1_5 . '|YTD'] : 'NULL';
$filter45SERIES = (null !== ($pair[0][$rule1_4 . '|' . $rule1_5 . '|SERIES'] ?? null)) ? $pair[0][$rule1_4 . '|' . $rule1_5 . '|SERIES'] : 'NULL';
$filter46YTD = (null !== ($pair[0][$rule1_4 . '|' . $rule1_6 . '|YTD'] ?? null)) ? $pair[0][$rule1_4 . '|' . $rule1_6 . '|YTD'] : 'NULL';
$filter46SERIES = (null !== ($pair[0][$rule1_4 . '|' . $rule1_6 . '|SERIES'] ?? null)) ? $pair[0][$rule1_4 . '|' . $rule1_6 . '|SERIES'] : 'NULL';
$filter47YTD = (null !== ($pair[0][$rule1_4 . '|' . $rule1_7 . '|YTD'] ?? null)) ? $pair[0][$rule1_4 . '|' . $rule1_7 . '|YTD'] : 'NULL';
$filter47SERIES = (null !== ($pair[0][$rule1_4 . '|' . $rule1_7 . '|SERIES'] ?? null)) ? $pair[0][$rule1_4 . '|' . $rule1_7 . '|SERIES'] : 'NULL';
$filter48YTD = (null !== ($pair[0][$rule1_4 . '|' . $rule1_8 . '|YTD'] ?? null)) ? $pair[0][$rule1_4 . '|' . $rule1_8 . '|YTD'] : 'NULL';
$filter48SERIES = (null !== ($pair[0][$rule1_4 . '|' . $rule1_8 . '|SERIES'] ?? null)) ? $pair[0][$rule1_4 . '|' . $rule1_8 . '|SERIES'] : 'NULL';

$filter56YTD = (null !== ($pair[0][$rule1_5 . '|' . $rule1_6 . '|YTD'] ?? null)) ? $pair[0][$rule1_5 . '|' . $rule1_6 . '|YTD'] : 'NULL';
$filter56SERIES = (null !== ($pair[0][$rule1_5 . '|' . $rule1_6 . '|SERIES'] ?? null)) ? $pair[0][$rule1_5 . '|' . $rule1_6 . '|SERIES'] : 'NULL';
$filter57YTD = (null !== ($pair[0][$rule1_5 . '|' . $rule1_7 . '|YTD'] ?? null)) ? $pair[0][$rule1_5 . '|' . $rule1_7 . '|YTD'] : 'NULL';
$filter57SERIES = (null !== ($pair[0][$rule1_5 . '|' . $rule1_7 . '|SERIES'] ?? null)) ? $pair[0][$rule1_5 . '|' . $rule1_7 . '|SERIES'] : 'NULL';
$filter58YTD = (null !== ($pair[0][$rule1_5 . '|' . $rule1_8 . '|YTD'] ?? null)) ? $pair[0][$rule1_5 . '|' . $rule1_8 . '|YTD'] : 'NULL';
$filter58SERIES = (null !== ($pair[0][$rule1_5 . '|' . $rule1_8 . '|SERIES'] ?? null)) ? $pair[0][$rule1_5 . '|' . $rule1_8 . '|SERIES'] : 'NULL';

$filter67YTD = (null !== ($pair[0][$rule1_6 . '|' . $rule1_7 . '|YTD'] ?? null)) ? $pair[0][$rule1_6 . '|' . $rule1_7 . '|YTD'] : 'NULL';
$filter67SERIES = (null !== ($pair[0][$rule1_6 . '|' . $rule1_7 . '|SERIES'] ?? null)) ? $pair[0][$rule1_6 . '|' . $rule1_7 . '|SERIES'] : 'NULL';
$filter68YTD = (null !== ($pair[0][$rule1_6 . '|' . $rule1_8 . '|YTD'] ?? null)) ? $pair[0][$rule1_6 . '|' . $rule1_8 . '|YTD'] : 'NULL';
$filter68SERIES = (null !== ($pair[0][$rule1_6 . '|' . $rule1_8 . '|SERIES'] ?? null)) ? $pair[0][$rule1_6 . '|' . $rule1_8 . '|SERIES'] : 'NULL';

$filter78YTD = (null !== ($pair[0][$rule1_7 . '|' . $rule1_8 . '|YTD'] ?? null)) ? $pair[0][$rule1_7 . '|' . $rule1_8 . '|YTD'] : 'NULL';
$filter78SERIES = (null !== ($pair[0][$rule1_7 . '|' . $rule1_8 . '|SERIES'] ?? null)) ? $pair[0][$rule1_7 . '|' . $rule1_8 . '|SERIES'] : 'NULL';

$filter125YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|YTD'] : 'NULL';
$filter125SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|SERIES'] : 'NULL';
$filter126YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|YTD'] : 'NULL';
$filter126SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|SERIES'] : 'NULL';
$filter127YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_7 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_7 . '|YTD'] : 'NULL';
$filter127SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_7 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_7 . '|SERIES'] : 'NULL';
$filter128YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_8 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_8 . '|YTD'] : 'NULL';
$filter128SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_8 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_2 . '|' . $rule1_8 . '|SERIES'] : 'NULL';

$filter135YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_5 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_5 . '|YTD'] : 'NULL';
$filter135SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_5 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_5 . '|SERIES'] : 'NULL';
$filter136YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_6 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_6 . '|YTD'] : 'NULL';
$filter136SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_6 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_6 . '|SERIES'] : 'NULL';
$filter137YTD = (null !== ($pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_7 . '|YTD'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_7 . '|YTD'] : 'NULL';
$filter137SERIES = (null !== ($pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_7 . '|SERIES'] ?? null)) ? $pair[0][$rule1_1 . '|' . $rule1_3 . '|' . $rule1_7 . '|SERIES'] : 'NULL';

    $filter138YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter138SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter145YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] : 'NULL';
$filter145SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] : 'NULL';

$filter146YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter146SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter147YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter147SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter148YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter148SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter156YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter156SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter157YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter157SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter158YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter158SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter167YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter167SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter168YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter168SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter178YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter178SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter235YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|YTD')] : 'NULL';
$filter235SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|SERIES')] : 'NULL';

$filter236YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter236SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
$filter237YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter237SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter238YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter238SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter245YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] : 'NULL';
$filter245SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] : 'NULL';

$filter246YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter246SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter247YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter247SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter248YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter248SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter256YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter256SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter257YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter257SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter258YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter258SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter267YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter267SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter268YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter268SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter278YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter278SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter345YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] : 'NULL';
$filter345SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] : 'NULL';

$filter346YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter346SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter347YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter347SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter348YTD = (isset($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')]) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] : 'NULL');
$filter348SERIES = (isset($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')]) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] : 'NULL');

$filter356YTD = (isset($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')]) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL');
$filter356SERIES = (isset($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')]) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL');

$filter357YTD = (isset($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')]) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL');
$filter357SERIES = (isset($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')]) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL');

$filter358YTD = (isset($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')]) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL');
$filter358SERIES = (isset($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')]) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL');

$filter367YTD = (isset($pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')]) ? $pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL');
$filter367SERIES = (isset($pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')]) ? $pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL');

$filter368YTD = (isset($pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')]) ? $pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL');
$filter368SERIES = (isset($pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')]) ? $pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL');

$filter378YTD = (isset($pair[0][($rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')]) ? $pair[0][($rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL');
$filter378SERIES = (isset($pair[0][($rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')]) ? $pair[0][($rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL');

$filter456YTD = (isset($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')]) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL');
$filter456SERIES = (isset($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')]) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL');

$filter457YTD = (isset($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')]) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL');
$filter457SERIES = (isset($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')]) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL');

$filter458YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter458SERIES = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter467YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter467SERIES = (null !== ($pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter468YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter468SERIES = (null !== ($pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter478YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter478SERIES = (null !== ($pair[0][($rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter567YTD = (null !== ($pair[0][($rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter567SERIES = (null !== ($pair[0][($rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter568YTD = (null !== ($pair[0][($rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter568SERIES = (null !== ($pair[0][($rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter578YTD = (null !== ($pair[0][($rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter578SERIES = (null !== ($pair[0][($rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter678YTD = (null !== ($pair[0][($rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter678SERIES = (null !== ($pair[0][($rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter1235YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|YTD')] : 'NULL';
$filter1235SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|SERIES')] : 'NULL';

$filter1236YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter1236SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter1237YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1237SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter1238YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1238SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter1245YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] : 'NULL';
$filter1245SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] : 'NULL';

$filter1246YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter1246SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter1247YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1247SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter1248YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1248SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter1256YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter1256SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter1257YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1257SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter1258YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1258SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter1267YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1267SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

$filter1268YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1268SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter1278YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1278SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_2 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';

$filter1345YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] : 'NULL';
$filter1345SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] : 'NULL';

$filter1346YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter1346SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] : 'NULL';

$filter1347YTD = (null !== ($pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1347SERIES = (null !== ($pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

    $filter1348YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter1348SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter1356YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter1356SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
$filter1357YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1357SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
$filter1358YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1358SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
$filter1367YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1367SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
$filter1368YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1368SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
$filter1378YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1378SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
$filter1456YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter1456SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
$filter1457YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1457SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';

    $filter1458YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter1458SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter1467YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1467SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
$filter1468YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1468SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
$filter1478YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1478SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
$filter1567YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter1567SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
$filter1568YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1568SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
$filter1578YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1578SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
$filter1678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
$filter1678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
$filter2345YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] : 'NULL';
$filter2345SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] : 'NULL';
$filter2346YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] : 'NULL';
$filter2346SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
$filter2347YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] : 'NULL';
$filter2347SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter2348YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2348SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2356YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter2356SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter2357YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter2357SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter2358YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2358SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2367YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter2367SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter2368YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2368SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2378YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2378SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2456YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter2456SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter2457YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter2457SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter2458YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2458SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2467YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter2467SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter2468YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2468SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2478YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2478SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2567YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter2567SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter2568YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2568SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2578YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2578SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2678YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2678SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter3456YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter3456SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter3457YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter3457SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter3458YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter3458SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter3467YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter3467SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter3468YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter3468SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter3478YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter3478SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter3567YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter3567SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter3568YTD =  (null !== ($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter3568SERIES =  (null !== ($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter3578YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter3578SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter3678YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter3678SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter4567YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter4567SERIES = $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? 'NULL';
    $filter4568YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter4568SERIES = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter4578YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter4578SERIES = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter4678YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter4678SERIES = (null !== ($pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter5678YTD = (null !== ($pair[0][( $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][( $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter5678SERIES = (null !== ($pair[0][( $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][( $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter5YTD = (null !== ($pair[0][( $rule1_5 . '|YTD')] ?? null)) ? $pair[0][( $rule1_5 . '|YTD')] : 'NULL';
    $filter5SERIES = (null !== ($pair[0][( $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][( $rule1_5 . '|SERIES')] : 'NULL';
    $filter12345YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|YTD')] : 'NULL';
    $filter12345SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|SERIES')] : 'NULL';
    $filter12346YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter12346SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter12347YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter12347SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter12348YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12348SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12356YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter12356SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter12357YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter12357SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter12358YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12358SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12367YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter12367SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter12368YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12368SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12378YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12378SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12456YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter12456SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter12457YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter12457SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter12458YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12458SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12467YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter12467SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter12468YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12468SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|toggleDivSeries')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12478YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12478SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12567YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter12567SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter12568YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12568SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12578YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12578SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter12678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter13456YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter13456SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter13457YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter13457SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter13458YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter13458SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter13467YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter13467SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter13468YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter13468SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter13478YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter13478SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter13567YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter13567SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter13568YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter13568SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter13578YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter13578SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter13678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter13678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter14567YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter14567SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter14568YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter14568SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter14578YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter14578SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter14678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter14678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter15678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter15678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter23456YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter23456SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter23457YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter23457SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter23458YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter23458SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter23467YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter23467SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter23468YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter23468SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter23478YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter23478SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter23567YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter23567SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter23568YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter23568SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter23578YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter23578SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter23678YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter23678SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter24567YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter24567SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter24568YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter24568SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter24578YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter24578SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter24678YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter24678SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter25678YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter25678SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter34567YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter34567SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter34568YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter34568SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter34578YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter34578SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter34678YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter34678SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter35678YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter35678SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter45678YTD = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter45678SERIES = (null !== ($pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter6YTD = (null !== ($pair[0][( $rule1_6 . '|YTD')] ?? null)) ? $pair[0][( $rule1_6 . '|YTD')] : 'NULL';
    $filter6SERIES = (null !== ($pair[0][( $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][( $rule1_6 . '|SERIES')] : 'NULL';
    $filter123456YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|YTD')] : 'NULL';
    $filter123456SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|SERIES')] : 'NULL';
    $filter123457YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter123457SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter123458YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|YTD')] : 'NULL';;
    $filter123458SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_8 . '|SERIES')] : 'NULL';;
    $filter123467YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter123467SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter123468YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter123468SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter123478YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter123478SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter123567YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter123567SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter123568YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter123568SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter123578YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter123578SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter123678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter123678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter124567YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter124567SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter124568YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter124568SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter124578YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter124578SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter124678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter124678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter125678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter125678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter134567YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter134567SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter134568YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter134568SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter134578YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter134578SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter134678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter134678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter135678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter135678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter135678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter135678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter234567YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter234567SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter234568YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter234568SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter234578YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter234578SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter234678YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter234678SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter235678YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter235678SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter245678YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter245678SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter345678YTD = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter345678SERIES = (null !== ($pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter7YTD = (null !== ($pair[0][( $rule1_7 . '|YTD')] ?? null)) ? $pair[0][( $rule1_7 . '|YTD')] : 'NULL';
    $filter7SERIES = (null !== ($pair[0][( $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][( $rule1_7 . '|SERIES')] : 'NULL';
    $filter1234567YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|YTD')] : 'NULL';
    $filter1234567SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|SERIES')] : 'NULL';
    $filter1234568YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter1234568SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter1234578YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter1234578SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter1234678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter1234678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter1235678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter1235678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter1245678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter1245678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter1345678YTD = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter1345678SERIES = (null !== ($pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_1 .'|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter2345678YTD = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter2345678SERIES = (null !== ($pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][($rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    $filter8YTD = (null !== ($pair[0][( $rule1_8 . '|YTD')] ?? null)) ? $pair[0][( $rule1_8 . '|YTD')] : 'NULL';
    $filter8SERIES = (null !== ($pair[0][( $rule1_8 . '|SERIES')] ?? null)) ? $pair[0][( $rule1_8 . '|SERIES')] : 'NULL';
    $filter12345678YTD = (null !== ( $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] ?? null)) ?  $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|YTD')] : 'NULL';
    $filter12345678SERIES = (null !== ( $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] ?? null)) ?  $pair[0][($rule1_1 .'|' . $rule1_2 . '|' . $rule1_3 . '|' . $rule1_4 . '|' . $rule1_5 . '|' . $rule1_6 . '|' . $rule1_7 . '|' . $rule1_8 . '|SERIES')] : 'NULL';
    
$rule2_1 = isset($pair[1]['colGameRoles'][0]) ? $pair[1]['colGameRoles'][0] : "";
$rule2_2 = isset($pair[1]['colGameRoles'][1]) ? $pair[1]['colGameRoles'][1] : "";
$rule2_3 = isset($pair[1]['colGameRoles'][2]) ? $pair[1]['colGameRoles'][2] : "";
$rule2_4 = isset($pair[1]['colGameRoles'][3]) ? $pair[1]['colGameRoles'][3] : "";
$rule2_5 = isset($pair[1]['colGameRoles'][4]) ? $pair[1]['colGameRoles'][4] : "";
$rule2_6 = isset($pair[1]['colGameRoles'][5]) ? $pair[1]['colGameRoles'][5] : "";
$rule2_7 = isset($pair[1]['colGameRoles'][6]) ? $pair[1]['colGameRoles'][6] : "";
$rule2_8 = isset($pair[1]['colGameRoles'][7]) ? $pair[1]['colGameRoles'][7] : "";
$filter1YTD2 = (null !== ( $pair[1][($rule2_1 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 . '|YTD')] : 'NULL';
$filter1SERIES2 = (null !== ( $pair[1][($rule2_1 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 . '|SERIES')] : 'NULL';
$filter2YTD2 = (null !== ( $pair[1][($rule2_2 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|YTD')] : 'NULL';
$filter2SERIES2 = (null !== ( $pair[1][($rule2_2 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|SERIES')] : 'NULL';
$filter12YTD2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_2 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_2 . '|YTD')] : 'NULL';
$filter12SERIES2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_2 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_2 . '|SERIES')] : 'NULL';
$filter13YTD2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_3 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_3 . '|YTD')] : 'NULL';
$filter13SERIES2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_3 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_3 . '|SERIES')] : 'NULL';
$filter14YTD2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_4 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_4 . '|YTD')] : 'NULL';
$filter14SERIES2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_4 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_4 . '|SERIES')] : 'NULL';
$filter23YTD2 = (null !== ( $pair[1][($rule2_2 .'|'.$rule2_3 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 .'|'.$rule2_3 . '|YTD')] : 'NULL';
$filter23SERIES2 = (null !== ( $pair[1][($rule2_2 .'|'.$rule2_3 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 .'|'.$rule2_3 . '|SERIES')] : 'NULL';
$filter24YTD2 = (null !== ( $pair[1][($rule2_2 .'|'.$rule2_4 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 .'|'.$rule2_4 . '|YTD')] : 'NULL';
$filter24SERIES2 = (null !== ( $pair[1][($rule2_2 .'|'.$rule2_4 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 .'|'.$rule2_4 . '|SERIES')] : 'NULL';
$filter34YTD2 = (null !== ( $pair[1][($rule2_3 .'|'.$rule2_4 . '|YTD')] ?? null)) ? $pair[1][($rule2_3 .'|'.$rule2_4 . '|YTD')] : 'NULL';
$filter34SERIES2 = (null !== ( $pair[1][($rule2_3 .'|'.$rule2_4 . '|SERIES')] ?? null)) ? $pair[1][($rule2_3 .'|'.$rule2_4 . '|SERIES')] : 'NULL';
$filter3YTD2 = (null !== ( $pair[1][($rule2_3  . '|YTD')] ?? null)) ? $pair[1][($rule2_3  . '|YTD')] : 'NULL';
$filter3SERIES2 = (null !== ( $pair[1][($rule2_3 . '|SERIES')] ?? null)) ? $pair[1][($rule2_3 . '|SERIES')] : 'NULL';
$filter123YTD2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 . '|YTD')] : 'NULL';
$filter123SERIES2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 . '|SERIES')] : 'NULL';
$filter124YTD2 = (null !== (  $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_4 . '|YTD')] ?? null)) ?  $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_4 . '|YTD')] : 'NULL';
$filter124SERIES2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_4 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_4 . '|SERIES')] : 'NULL';
$filter134YTD2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')] : 'NULL';
$filter134SERIES2 = (null !== ( $pair[1][($rule2_1 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')] : 'NULL';
$filter234YTD2 = (null !== ( $pair[1][($rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')] : 'NULL';
$filter234SERIES2 = (null !== ( $pair[1][($rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')] : 'NULL';
$filter4YTD2 = (null !== ( $pair[1][($rule2_4 . '|YTD')] ?? null)) ? $pair[1][($rule2_4 . '|YTD')] : 'NULL';
$filter4SERIES2 = (null !== ( $pair[1][($rule2_3 . '|SERIES')] ?? null)) ? $pair[1][($rule2_3 . '|SERIES')] : 'NULL';
$filter1234YTD2 = (null !== ( $pair[1][($rule2_1 .'|'. $rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|'. $rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|YTD')] : 'NULL';
$filter1234SERIES2 =(null !== (  $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')] ?? null)) ?  $pair[1][($rule2_1 .'|'.$rule2_2 .'|'.$rule2_3 .'|'.$rule2_4 . '|SERIES')] : 'NULL';
//new datas

$filter15YTD2 = (null !== ( $pair[1][( $rule2_1 . '|' . $rule2_5 . '|YTD')] ?? null)) ? $pair[1][( $rule2_1 . '|' . $rule2_5 . '|YTD')] : 'NULL';
   $filter15SERIES2 = (null !== ( $pair[1][($rule2_1 . '|' . $rule2_5 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 . '|' . $rule2_5 . '|SERIES')] : 'NULL';
   $filter16YTD2 = (null !== ( $pair[1][($rule2_1 . '|' . $rule2_6 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 . '|' . $rule2_6 . '|YTD')] : 'NULL';
   $filter16SERIES2 = (null !== ( $pair[1][($rule2_1 . '|' . $rule2_6 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 . '|' . $rule2_6 . '|SERIES')] : 'NULL';
   $filter17YTD2 = (null !== ( $pair[1][($rule2_1 .'|' . $rule2_7 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_7 . '|YTD')] : 'NULL';
   $filter17SERIES2 = (null !== ( $pair[1][($rule2_1 .'|' . $rule2_7 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_7 . '|SERIES')] : 'NULL';
   $filter18YTD2 = (null !== ($pair[0][$rule2_1 . '|' . $rule2_8 . '|YTD'] ?? null)) ? $pair[1][$rule2_1 . '|' . $rule2_8 . '|YTD'] : 'NULL';
   $filter18SERIES2 = (null !== ($pair[0][$rule2_1 . '|' . $rule2_8 . '|SERIES'] ?? null)) ? $pair[1][$rule2_1 . '|' . $rule2_8 . '|SERIES'] : 'NULL';
    $filter25YTD2 = (null !== ( $pair[1][($rule2_2 . '|' . $rule2_5 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_5 . '|YTD')] : 'NULL';
    $filter25SERIES2 = (null !== ( $pair[1][($rule2_2 . '|' . $rule2_5 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_5 . '|SERIES')] : 'NULL';
    $filter26YTD2 = $pair[1][($rule2_2 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter26SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter27YTD2 = $pair[1][($rule2_2 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter27SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter28YTD2 = $pair[1][($rule2_2 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter28SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter35YTD2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter35SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter36YTD2 = $pair[1][($rule2_3 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter36SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter37YTD2 = $pair[1][($rule2_3 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter37SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter38YTD2 = $pair[1][($rule2_3 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter38SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter45YTD2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter45SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter46YTD2 = $pair[1][($rule2_4 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter46SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter47YTD2 = $pair[1][($rule2_4 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter47SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter48YTD2 = $pair[1][($rule2_4 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter48SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter56YTD2 = $pair[1][($rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter56SERIES2 = $pair[1][($rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter57YTD2 = $pair[1][($rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter57SERIES2 = $pair[1][($rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter58YTD2 = $pair[1][($rule2_5 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter58SERIES2 = $pair[1][($rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter67YTD2 = $pair[1][($rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter67SERIES2 = $pair[1][($rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter68YTD2 = $pair[1][($rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter68SERIES2 = $pair[1][($rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter78YTD2 = $pair[1][($rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter78SERIES2 = $pair[1][($rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter125YTD2 = $pair[1][($rule2_1 . '|' . $rule2_2 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter125SERIES2 = $pair[1][($rule2_1 . '|' . $rule2_2 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter126YTD2 = $pair[1][($rule2_1 . '|' . $rule2_2 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter126SERIES2 = $pair[1][($rule2_1 . '|' . $rule2_2 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter127YTD2 = $pair[1][($rule2_1 . '|' . $rule2_2 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter127SERIES2 = $pair[1][($rule2_1 . '|' . $rule2_2 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';

$filter128YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter128SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter135YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter135SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter136YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter136SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter137YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter137SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter138YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter138SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter145YTD2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter145SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter146YTD2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter146SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter147YTD2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter147SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter148YTD2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter148SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter156YTD2 = $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter156SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter157YTD2 = $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter157SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter158YTD2 = $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter158SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter167YTD2 = $pair[1][($rule2_1 .'|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter167SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter168YTD2 = $pair[1][($rule2_1 .'|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter168SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter178YTD2 = $pair[1][($rule2_1 .'|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter178SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter235YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter235SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter236YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter236SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter237YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter237SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter238YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter238SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter245YTD2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter245SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter246YTD2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter246SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter247YTD2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter247SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter248YTD2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter248SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter256YTD2 = $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter256SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter257YTD2 = $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter257SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter258YTD2 = $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter258SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter267YTD2 = $pair[1][($rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter267SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';

$filter268YTD2 = $pair[1][($rule2_2 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter268SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter278YTD2 = $pair[1][($rule2_2 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter278SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter345YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter345SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter346YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter346SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter347YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter347SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter348YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter348SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter356YTD2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter356SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter357YTD2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter357SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter358YTD2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter358SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter367YTD2 = $pair[1][($rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter367SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter368YTD2 = $pair[1][($rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter368SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter378YTD2 = $pair[1][($rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter378SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter456YTD2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter456SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter457YTD2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter457SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter458YTD2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter458SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter467YTD2 = $pair[1][($rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter467SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter468YTD2 = $pair[1][($rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter468SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter478YTD2 = $pair[1][($rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter478SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter567YTD2 = $pair[1][($rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter567SERIES2 = $pair[1][($rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
$filter568YTD2 = $pair[1][($rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter568SERIES2 = $pair[1][($rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter578YTD2 = $pair[1][($rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter578SERIES2 = $pair[1][($rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter678YTD2 = $pair[1][($rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter678SERIES2 = $pair[1][($rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';
$filter1235YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
$filter1235SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
$filter1236YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
$filter1236SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
$filter1237YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter1237SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';

    $filter1238YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1238SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1245YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
    $filter1245SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
    $filter1246YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter1246SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter1247YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1247SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1248YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1248SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1256YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter1256SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter1257YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1257SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1258YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1258SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1267YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1267SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1268YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1268SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1278YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1278SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1345YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
    $filter1345SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
    $filter1346YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter1346SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter1347YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1347SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1348YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1348SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1356YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter1356SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter1357YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1357SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1358YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1358SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1367YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1367SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1368YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1368SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1378YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1378SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1456YTD2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter1456SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter1457YTD2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1457SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1458YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1458SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1467YTD2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1467SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1468YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1468SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
     $filter1478YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
     $filter1478SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
     $filter1567YTD2 = $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1567SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
     $filter1568YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1568SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1578YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1578SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2345YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
    $filter2345SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
    $filter2346YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter2346SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter2347YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter2347SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter2348YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2348SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2356YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter2356SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter2357YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter2357SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter2358YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2358SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2367YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter2367SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter2368YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2368SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2378YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2378SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2456YTD2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter2456SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter2457YTD2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter2457SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter2458YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2458SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2467YTD2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter2467SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter2468YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2468SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2478YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2478SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2567YTD2 = $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter2567SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter2568YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2568SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2578YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2578SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2678YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2678SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter3456YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter3456SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter3457YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter3457SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter3458YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter3458SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter3467YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter3467SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';

$filter3468YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter3468SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter3478YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter3478SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter3567YTD2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter3567SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';

$filter3568YTD2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter3568SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter3578YTD2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter3578SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter3678YTD2 = $pair[1][($rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter3678SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter4567YTD2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
$filter4567SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';

$filter4568YTD2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter4568SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter4578YTD2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter4578SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter4678YTD2 = $pair[1][($rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter4678SERIES2 = $pair[1][($rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter5678YTD2 = $pair[1][($rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? 'NULL';
$filter5678SERIES2 = $pair[1][($rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? 'NULL';

$filter5YTD2 = $pair[1][($rule2_5 . '|YTD')] ?? 'NULL';
$filter5SERIES2 = $pair[1][($rule2_5 . '|SERIES')] ?? 'NULL';

    $filter12345YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|YTD')] ?? 'NULL';
    $filter12345SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|SERIES')] ?? 'NULL';
    $filter12346YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter12346SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|SERIES')]?? 'NULL';
    $filter12347YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter12347SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter12348YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12348SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12356YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter12356SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter12357YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter12357SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter12358YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12358SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12367YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter12367SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter12368YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12368SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12378YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12378SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12456YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter12456SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter12457YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter12457SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter12458YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12458SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12467YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter12467SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter12468YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12468SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|toggleDivSeries')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12478YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12478SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12567YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter12567SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter12568YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12568SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12578YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12578SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter12678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter13456YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter13456SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter13457YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter13457SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter13458YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter13458SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter13467YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter13467SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter13468YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter13468SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter13478YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter13478SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter13567YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter13567SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter13568YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter13568SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter13578YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter13578SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter13678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter13678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter14567YTD2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter14567SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter14568YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter14568SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter14578YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter14578SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter14678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter14678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter15678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter15678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter23456YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter23456SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter23457YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter23457SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter23458YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter23458SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter23467YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter23467SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter23468YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter23468SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter23478YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter23478SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter23567YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter23567SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter23568YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter23568SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter23578YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter23578SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter23678YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter23678SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter24567YTD2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter24567SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter24568YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter24568SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter24578YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter24578SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter24678YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter24678SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter25678YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter25678SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter34567YTD2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter34567SERIES2 = $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter34568YTD2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter34568SERIES2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter34578YTD2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter34578SERIES2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter34678YTD2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter34678SERIES2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter35678YTD2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter35678SERIES2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter45678YTD2 = (null !== ($pair[0][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter45678SERIES2 = (null !== ($pair[0][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter6YTD2 = $pair[1][( $rule2_6 . '|YTD')] ?? 'NULL';
    $filter6SERIES2 = $pair[1][( $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter123456YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|YTD')] ?? 'NULL';
    $filter123456SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|SERIES')] ?? 'NULL';
    $filter123457YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter123457SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter123458YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|YTD')] : 'NULL';;
    $filter123458SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_8 . '|SERIES')] : 'NULL';;
    $filter123467YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter123467SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter123468YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter123468SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter123478YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter123478SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter123567YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter123567SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter123568YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter123568SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter123578YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter123578SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter123678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter123678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter124567YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter124567SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter124568YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter124568SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter124578YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter124578SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter124678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter124678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter125678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter125678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter134567YTD2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter134567SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter134568YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter134568SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter134578YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter134578SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter134678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter134678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter135678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter135678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter135678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter135678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter234567YTD2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter234567SERIES2 = $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter234568YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter234568SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter234578YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter234578SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter234678YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter234678SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter235678YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter25678SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter245678YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter245678SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter345678YTD2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter345678SERIES2 = (null !== ($pair[0][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter7YTD2 = $pair[1][( $rule2_7 . '|YTD')] ?? 'NULL';
    $filter7SERIES2 = $pair[1][( $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1234567YTD2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|YTD')] ?? 'NULL';
    $filter1234567SERIES2 = $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|SERIES')] ?? 'NULL';
    $filter1234568YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1234568SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1234578YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1234578SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1234678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1234678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1235678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1235678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1245678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1245678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter1345678YTD2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter1345678SERIES2 = (null !== ($pair[0][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_1 .'|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter2345678YTD2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter2345678SERIES2 = (null !== ($pair[0][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][($rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
    $filter8YTD2 = (null !== ($pair[0][( $rule2_8 . '|YTD')] ?? null)) ? $pair[1][( $rule2_8 . '|YTD')] : 'NULL';
    $filter8SERIES2 = (null !== ($pair[0][( $rule2_8 . '|SERIES')] ?? null)) ? $pair[1][( $rule2_8 . '|SERIES')] : 'NULL';
    $filter12345678YTD2 = (null !== ( $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] ?? null)) ?  $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|YTD')] : 'NULL';
    $filter12345678SERIES2 = (null !== ( $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] ?? null)) ?  $pair[1][($rule2_1 .'|' . $rule2_2 . '|' . $rule2_3 . '|' . $rule2_4 . '|' . $rule2_5 . '|' . $rule2_6 . '|' . $rule2_7 . '|' . $rule2_8 . '|SERIES')] : 'NULL';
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
                    <!-- <small>{{$filter1}}</small> -->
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
                                <h5 class="text-center mt-2 number-below-dashed"><strong>507</strong></h5>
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
                        <!-- <small>{{$filter1}}</small> -->
                    </div>
                    <div class="lines">
                        <h5 class="text-center"><strong>SU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>ATS</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                        <h5 class="text-center mt-3"><strong>OU</strong></h5>
                        <h6 class="text-center"><strong>99.99</strong></h6>
                    </div>
               
                </div>
            </div>

            <div class="row justify-content-center mx-0">
           
            
            <input type="hidden" id="event_id" value="{{$event_id}}">
            <!-- $countNotVs1 =  $pair[0]['event_id'];
            $countNotVs2 =  $pair[1]['event_id']; -->
            <input type="hidden" id="{{$event_id}}_limcount" value="{{$countNotVs1}}">
            <input type="hidden" id="{{$event_id}}_limcount2" value="{{$countNotVs2}}">
        
                 <!-- 1 combo -->
            <input type="hidden" id="{{$event_id}}_3_ats" value="{{$filter3YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3_ou" value="{{$filter3YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3_ats_2" value="{{$filter3YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3_ou_2" value="{{$filter3YTD2['tOUTally'] ?? 'NULL'}}">
  
                  <!-- 5 combo -->
            <input type="hidden" id="{{$event_id}}_5_ats" value="{{$filter5YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_5_ou" value="{{$filter5YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_5_ats_2" value="{{$filter5YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_5_ou_2" value="{{$filter5YTD2['tOUTally'] ?? 'NULL'}}"> 
                  <!-- 6 combo -->
            <input type="hidden" id="{{$event_id}}_6_ats" value="{{$filter6YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_6_ou" value="{{$filter6YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_6_ats_2" value="{{$filter6YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_6_ou_2" value="{{$filter6YTD2['tOUTally'] ?? 'NULL'}}"> 

                  <!-- 7 combo -->
            <input type="hidden" id="{{$event_id}}_7_ats" value="{{$filter7YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_7_ou" value="{{$filter7YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_7_ats_2" value="{{$filter7YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_7_ou_2" value="{{$filter7YTD2['tOUTally'] ?? 'NULL'}}"> 

                 <!-- 8 combo -->
            <input type="hidden" id="{{$event_id}}_8_ats" value="{{$filter8YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_8_ou" value="{{$filter8YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_8_ats_2" value="{{$filter8YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_8_ou_2" value="{{$filter8YTD2['tOUTally'] ?? 'NULL'}}"> 

            <!-- 24 combo -->
            <input type="hidden" id="{{$event_id}}_24_ats" value="{{$filter24YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_24_ou" value="{{$filter24YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_24_ats_2" value="{{$filter24YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_24_ou_2" value="{{$filter24YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_24_ats" value="{{$filter24SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_24_ou" value="{{$filter24SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_24_ats_2" value="{{$filter24SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_24_ou_2" value="{{$filter24SERIES2['tOUTally'] ?? 'NULL'}}">
            <!-- 142 combo -->
            <input type="hidden" id="{{$event_id}}_124_ats" value="{{$filter124YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_124_ou" value="{{$filter124YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_124_ats_2" value="{{$filter124YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_124_ou_2" value="{{$filter124YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_124_ats" value="{{$filter124SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_124_ou" value="{{$filter124SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_124_ats_2" value="{{$filter124SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_124_ou_2" value="{{$filter124SERIES2['tOUTally'] ?? 'NULL'}}">
            <!-- 14 combo -->
            <input type="hidden" id="{{$event_id}}_14_ats" value="{{$filter14YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_14_ou" value="{{$filter14YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_14_ats_2" value="{{$filter14YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_14_ou_2" value="{{$filter14YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_14_ats" value="{{$filter14SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_14_ou" value="{{$filter14SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_14_ats_2" value="{{$filter14SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_14_ou_2" value="{{$filter14SERIES2['tOUTally'] ?? 'NULL'}}">
            <!-- 32 combo -->
            <input type="hidden" id="{{$event_id}}_23_ats" value="{{$filter23YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23_ou" value="{{$filter23YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23_ats_2" value="{{$filter23YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23_ou_2" value="{{$filter23YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23_ats" value="{{$filter23SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23_ou" value="{{$filter23SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23_ats_2" value="{{$filter23SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23_ou_2" value="{{$filter23SERIES2['tOUTally'] ?? 'NULL'}}">
            <!-- 34 combo -->
            <input type="hidden" id="{{$event_id}}_34_ats" value="{{$filter34YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_34_ou" value="{{$filter34YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_34_ats_2" value="{{$filter34YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_34_ou_2" value="{{$filter34YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_34_ats" value="{{$filter34SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_34_ou" value="{{$filter34SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_34_ats_2" value="{{$filter34SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_34_ou_2" value="{{$filter34SERIES2['tOUTally'] ?? 'NULL'}}">
            <!-- 342 combo -->
            <input type="hidden" id="{{$event_id}}_234_ats" value="{{$filter234YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_234_ou" value="{{$filter234YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_234_ats_2" value="{{$filter234YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_234_ou_2" value="{{$filter234YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_234_ats" value="{{$filter234SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_234_ou" value="{{$filter234SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_234_ats_2" value="{{$filter234SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_234_ou_2" value="{{$filter234SERIES2['tOUTally'] ?? 'NULL'}}">
             <!-- 3142 combo -->
             <input type="hidden" id="{{$event_id}}_1234_ats" value="{{$filter1234YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1234_ou" value="{{$filter1234YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1234_ats_2" value="{{$filter1234YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1234_ou_2" value="{{$filter1234YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1234_ats" value="{{$filter1234SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1234_ou" value="{{$filter1234SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1234_ats_2" value="{{$filter1234SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1234_ou_2" value="{{$filter1234SERIES2['tOUTally'] ?? 'NULL'}}">
            <!-- 314 combo -->
            <input type="hidden" id="{{$event_id}}_134_ats" value="{{$filter134YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_134_ou" value="{{$filter134YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_134_ats_2" value="{{$filter134YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_134_ou_2" value="{{$filter134YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_134_ats" value="{{$filter134SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_134_ou" value="{{$filter134SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_134_ats_2" value="{{$filter134SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_134_ou_2" value="{{$filter134SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- 31 combo -->
            <input type="hidden" id="{{$event_id}}_13_ats" value="{{$filter13YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13_ou" value="{{$filter13YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13_ats_2" value="{{$filter13YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13_ou_2" value="{{$filter13YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13_ats" value="{{$filter13SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13_ou" value="{{$filter13SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13_ats_2" value="{{$filter13SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13_ou_2" value="{{$filter13SERIES2['tOUTally'] ?? 'NULL'}}">
            <!-- 12 comnbo -->
            <input type="hidden" id="{{$event_id}}_12_ats" value="{{$filter12YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12_ou" value="{{$filter12YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12_ats_2" value="{{$filter12YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12_ou_2" value="{{$filter12YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12_ou" value="{{$filter12SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12_ats" value="{{$filter12SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12_ats_2" value="{{$filter12SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12_ou_2" value="{{$filter12SERIES2['tOUTally'] ?? 'NULL'}}">
            <!-- 123 -->
            <input type="hidden" id="{{$event_id}}_123_ats" value="{{$filter123YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123_ou" value="{{$filter123YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123_ats_2" value="{{$filter123YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123_ou_2" value="{{$filter123YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123_ats" value="{{$filter123SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123_ou" value="{{$filter123SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123_ats_2" value="{{$filter123SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123_ou_2" value="{{$filter123SERIES2['tOUTally'] ?? 'NULL'}}">

<!-- FILTER 5 -->
            <input type="hidden" id="{{$event_id}}_5_ats" value="{{$filter5YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_5_ou" value="{{ $filter5YTD['tOUTally'] ?? 'NULL'}} ">
            <input type="hidden" id="{{$event_id}}_5_ats_2" value="{{ $filter5YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_5_ou_2" value="{{ $filter5YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_5_ats" value="{{$filter5SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_5_ou" value="{{$filter5SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_5_ats_2" value="{{$filter5SERIES['tATSTally'] ?? 'NULL' }}">
            <input type="hidden" id="s_{{$event_id}}_5_ou_2" value="{{$filter5SERIES['tOUTally'] ?? 'NULL' }}">
            
            <!-- filter15YTD  -->
            <!-- filter 15 YTD -->
            <input type="hidden" id="{{$event_id}}_15_ats" value="{{$filter15YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_15_ou" value="{{ $filter15YTD['tOUTally'] ?? 'NULL'}} ">
            <input type="hidden" id="{{$event_id}}_15_ats_2" value="{{ $filter15YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_15_ou_2" value="{{ $filter15YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_15_ats" value="{{$filter15SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_15_ou" value="{{$filter15SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_15_ats_2" value="{{$filter15SERIES['tATSTally'] ?? 'NULL' }}">
            <input type="hidden" id="s_{{$event_id}}_15_ou_2" value="{{$filter15SERIES['tOUTally'] ?? 'NULL' }}">

            

            <!-- $filter16YTD  -->
            <input type="hidden" id="{{$event_id}}_16_ats" value="{{$filter16YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_16_ou" value="{{ $filter16YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_16_ats_2" value="{{ $filter16YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_16_ou_2" value="{{ $filter16YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_16_ats" value="{{$filter16SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_16_ou" value="{{$filter16SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_16_ats_2" value="{{$filter16SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_16_ou_2" value="{{$filter16SERIES['tOUTally'] ?? 'NULL'}}">

            <!-- $filter17YTD -->
            <input type="hidden" id="{{$event_id}}_17_ats" value="{{$filter17YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_17_ou" value="{{ $filter17YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_17_ats_2" value="{{ $filter17YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_17_ou_2" value="{{ $filter17YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_17_ats" value="{{$filter17SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_17_ou" value="{{$filter17SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_17_ats_2" value="{{$filter17SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_17_ou_2" value="{{$filter17SERIES['tOUTally'] ?? 'NULL'}}">

            <!-- $filter18YTD  -->
            <input type="hidden" id="{{$event_id}}_18_ats" value="{{(isset($filter18YTD['tATSTally']) ? $filter18YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_18_ou" value="{{(isset($filter18YTD['tOUTally']) ? $filter18YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_18_ats_2" value="{{(isset($filter18YTD2['tATSTally']) ? $filter18YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_18_ou_2" value="{{(isset($filter18YTD2['tOUTally']) ? $filter18YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_18_ats" value="{{(isset($filter18SERIES['tATSTally']) ? $filter18SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_18_ou" value="{{(isset($filter18SERIES['tOUTally']) ? $filter18SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_18_ats_2" value="{{(isset($filter18SERIES2['tATSTally']) ? $filter18SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_18_ou_2" value="{{(isset($filter18SERIES2['tOUTally']) ? $filter18SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter25YTD -->
            <input type="hidden" id="{{$event_id}}_25_ats" value="{{$filter25YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_25_ou" value="{{ $filter25YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_25_ats_2" value="{{ $filter25YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_25_ou_2" value="{{ $filter25YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_25_ats" value="{{$filter25SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_25_ou" value="{{$filter25SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_25_ats_2" value="{{$filter25SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_25_ou_2" value="{{$filter25SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter26YTD  -->
            <input type="hidden" id="{{$event_id}}_26_ats" value="{{$filter26YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_26_ou" value="{{ $filter26YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_26_ats_2" value="{{ $filter26YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_26_ou_2" value="{{ $filter26YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_26_ats" value="{{$filter26SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_26_ou" value="{{$filter26SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_26_ats_2" value="{{$filter26SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_26_ou_2" value="{{$filter26SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter27YTD -->
            <input type="hidden" id="{{$event_id}}_27_ats" value="{{$filter27YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_27_ou" value="{{ $filter27YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_27_ats_2" value="{{ $filter27YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_27_ou_2" value="{{ $filter27YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_27_ats" value="{{$filter27SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_27_ou" value="{{$filter27SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_27_ats_2" value="{{$filter27SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_27_ou_2" value="{{$filter27SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter28YTD -->
            <input type="hidden" id="{{$event_id}}_28_ats" value="{{(isset($filter28YTD['tATSTally']) ? $filter28YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_28_ou" value="{{(isset($filter28YTD['tOUTally']) ? $filter28YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_28_ats_2" value="{{(isset($filter28YTD2['tATSTally']) ? $filter28YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_28_ou_2" value="{{(isset($filter28YTD2['tOUTally']) ? $filter28YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_28_ats" value="{{(isset($filter28SERIES['tATSTally']) ? $filter28SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_28_ou" value="{{(isset($filter28SERIES['tOUTally']) ? $filter28SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_28_ats_2" value="{{(isset($filter28SERIES2['tATSTally']) ? $filter28SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_28_ou_2" value="{{(isset($filter28SERIES2['tOUTally']) ? $filter28SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter35YTD -->
            <input type="hidden" id="{{$event_id}}_35_ats" value="{{$filter35YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_35_ou" value="{{ $filter35YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_35_ats_2" value="{{ $filter35YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_35_ou_2" value="{{ $filter35YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_35_ats" value="{{$filter35SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_35_ou" value="{{$filter35SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_35_ats_2" value="{{$filter35SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_35_ou_2" value="{{$filter35SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter36YTD-->
            <input type="hidden" id="{{$event_id}}_36_ats" value="{{$filter36YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_36_ou" value="{{ $filter36YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_36_ats_2" value="{{ $filter36YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_36_ou_2" value="{{ $filter36YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_36_ats" value="{{$filter36SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_36_ou" value="{{$filter36SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_36_ats_2" value="{{$filter36SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_36_ou_2" value="{{$filter36SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter37YTD -->
            <input type="hidden" id="{{$event_id}}_37_ats" value="{{$filter37YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_37_ou" value="{{ $filter37YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_37_ats_2" value="{{ $filter37YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_37_ou_2" value="{{ $filter37YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_37_ats" value="{{$filter37SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_37_ou" value="{{$filter37SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_37_ats_2" value="{{$filter37SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_37_ou_2" value="{{$filter37SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter38YTD -->
            <input type="hidden" id="{{$event_id}}_38_ats" value="{{(isset($filter38YTD['tATSTally']) ? $filter38YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_38_ou" value="{{(isset($filter38YTD['tOUTally']) ? $filter38YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_38_ats_2" value="{{(isset($filter38YTD2['tATSTally']) ? $filter38YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_38_ou_2" value="{{(isset( $filter38YTD2['tOUTally']) ?  $filter38YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_38_ats" value="{{(isset($filter38SERIES['tATSTally']) ? $filter38SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_38_ou" value="{{(isset($filter38SERIES['tOUTally']) ? $filter38SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_38_ats_2" value="{{(isset($filter38SERIES2['tATSTally']) ? $filter38SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_38_ou_2" value="{{(isset($filter38SERIES2['tOUTally']) ? $filter38SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter45YTD -->
            <input type="hidden" id="{{$event_id}}_45_ats" value="{{$filter45YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_45_ou" value="{{ $filter45YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_45_ats_2" value="{{ $filter45YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_45_ou_2" value="{{ $filter45YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_45_ats" value="{{$filter45SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_45_ou" value="{{$filter45SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_45_ats_2" value="{{$filter45SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_45_ou_2" value="{{$filter45SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter46YTD -->
            <input type="hidden" id="{{$event_id}}_46_ats" value="{{$filter46YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_46_ou" value="{{ $filter46YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_46_ats_2" value="{{ $filter46YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_46_ou_2" value="{{ $filter46YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_46_ats" value="{{$filter46SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_46_ou" value="{{$filter46SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_46_ats_2" value="{{$filter46SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_46_ou_2" value="{{$filter46SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter47YTD -->
            <input type="hidden" id="{{$event_id}}_47_ats" value="{{$filter47YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_47_ou" value="{{ $filter47YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_47_ats_2" value="{{ $filter47YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_47_ou_2" value="{{ $filter47YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_47_ats" value="{{$filter47SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_47_ou" value="{{$filter47SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_47_ats_2" value="{{$filter47SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_47_ou_2" value="{{$filter47SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter48YTD -->
            <input type="hidden" id="{{$event_id}}_48_ats" value="{{(isset($filter48YTD['tATSTally']) ? $filter48YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_48_ou" value="{{(isset($filter48YTD['tOUTally']) ? $filter48YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_48_ats_2" value="{{(isset($filter48YTD2['tATSTally']) ? $filter48YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_48_ou_2" value="{{(isset($filter48YTD2['tOUTally']) ? $filter48YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_48_ats" value="{{(isset($filter48SERIES['tATSTally']) ? $filter48SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_48_ou" value="{{(isset($filter48SERIES['tOUTally']) ? $filter48SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_48_ats_2" value="{{(isset($filter48SERIES2['tATSTally']) ? $filter48SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_48_ou_2" value="{{(isset($filter48SERIES2['tOUTally']) ? $filter48SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter56YTD -->
            <input type="hidden" id="{{$event_id}}_56_ats" value="{{$filter56YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_56_ou" value="{{ $filter56YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_56_ats_2" value="{{ $filter56YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_56_ou_2" value="{{ $filter56YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_56_ats" value="{{$filter56SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_56_ou" value="{{$filter56SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_56_ats_2" value="{{$filter56SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_56_ou_2" value="{{$filter56SERIES2['tOUTally'] ?? 'NULL'}}">   

            <!-- $filter57YTD -->
            <input type="hidden" id="{{$event_id}}_57_ats" value="{{$filter57YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_57_ou" value="{{ $filter57YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_57_ats_2" value="{{ $filter57YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_57_ou_2" value="{{ $filter57YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_57_ats" value="{{$filter57SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_57_ou" value="{{$filter57SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_57_ats_2" value="{{$filter57SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_57_ou_2" value="{{$filter57SERIES2['tOUTally'] ?? 'NULL'}}">  

            <!-- $filter58YTD -->
            <input type="hidden" id="{{$event_id}}_58_ats" value="{{(isset($filter58YTD['tATSTally']) ? $filter58YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_58_ou" value="{{(isset($filter58YTD['tOUTally']) ? $filter58YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_58_ats_2" value="{{(isset($filter58YTD2['tATSTally']) ? $filter58YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_58_ou_2" value="{{(isset($filter58YTD2['tOUTally']) ? $filter58YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_58_ats" value="{{(isset($filter58SERIES['tATSTally']) ? $filter58SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_58_ou" value="{{(isset($filter58SERIES['tOUTally']) ? $filter58SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_58_ats_2" value="{{(isset($filter58SERIES2['tATSTally']) ? $filter58SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_58_ou_2" value="{{(isset($filter58SERIES2['tOUTally']) ? $filter58SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter67YTD -->
            <input type="hidden" id="{{$event_id}}_67_ats" value="{{$filter67YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_67_ou" value="{{ $filter67YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_67_ats_2" value="{{ $filter67YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_67_ou_2" value="{{ $filter67YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_67_ats" value="{{$filter67SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_67_ou" value="{{$filter67SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_67_ats_2" value="{{$filter67SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_67_ou_2" value="{{$filter67SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter68YTD -->
            <input type="hidden" id="{{$event_id}}_68_ats" value="{{(isset($filter68YTD['tATSTally']) ? $filter68YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_68_ou" value="{{(isset( $filter68YTD['tOUTally']) ?  $filter68YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_68_ats_2" value="{{(isset( $filter68YTD2['tATSTally']) ?  $filter68YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_68_ou_2" value="{{(isset($filter68YTD2['tOUTally']) ? $filter68YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_68_ats" value="{{(isset($filter68SERIES['tATSTally']) ? $filter68SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_68_ou" value="{{(isset($filter68SERIES['tOUTally']) ? $filter68SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_68_ats_2" value="{{(isset($filter68SERIES2['tATSTally']) ? $filter68SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_68_ou_2" value="{{(isset($filter68SERIES2['tOUTally']) ? $filter68SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter78YTD -->
            <input type="hidden" id="{{$event_id}}_78_ats" value="{{(isset($filter78YTD['tATSTally']) ? $filter78YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_78_ou" value="{{(isset($filter78YTD['tOUTally']) ? $filter78YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_78_ats_2" value="{{(isset($filter78YTD2['tATSTally']) ? $filter78YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_78_ou_2" value="{{(isset($filter78YTD2['tOUTally']) ? $filter78YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_78_ats" value="{{(isset($filter78SERIES['tATSTally']) ? $filter78SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_78_ou" value="{{(isset($filter78SERIES['tOUTally']) ? $filter78SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_78_ats_2" value="{{(isset($filter78SERIES2['tATSTally']) ? $filter78SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_78_ou_2" value="{{(isset($filter78SERIES2['tOUTally']) ? $filter78SERIES2['tOUTally'] : 'NONE')}}">  

            <!-- $filter125YTD -->
            <input type="hidden" id="{{$event_id}}_125_ats" value="{{$filter125YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_125_ou" value="{{ $filter125YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_125_ats_2" value="{{ $filter125YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_125_ou_2" value="{{ $filter125YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_125_ats" value="{{$filter125SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_125_ou" value="{{$filter125SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_125_ats_2" value="{{$filter125SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_125_ou_2" value="{{$filter125SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter126YTD -->
            <input type="hidden" id="{{$event_id}}_126_ats" value="{{$filter126YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_126_ou" value="{{ $filter126YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_126_ats_2" value="{{ $filter126YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_126_ou_2" value="{{ $filter126YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_126_ats" value="{{$filter126SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_126_ou" value="{{$filter126SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_126_ats_2" value="{{$filter126SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_126_ou_2" value="{{$filter126SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter127YTD -->
            <input type="hidden" id="{{$event_id}}_127_ats" value="{{$filter127YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_127_ou" value="{{ $filter127YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_127_ats_2" value="{{ $filter127YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_127_ou_2" value="{{ $filter127YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_127_ats" value="{{$filter127SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_127_ou" value="{{$filter127SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_127_ats_2" value="{{$filter127SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_127_ou_2" value="{{$filter127SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter128YTD -->
            <input type="hidden" id="{{$event_id}}_128_ats" value="{{(isset($filter128YTD['tATSTally']) ? $filter128YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_128_ou" value="{{(isset($filter128YTD['tOUTally']) ? $filter128YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_128_ats_2" value="{{(isset($filter128YTD2['tATSTally']) ? $filter128YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_128_ou_2" value="{{(isset($filter128YTD2['tOUTally']) ? $filter128YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_128_ats" value="{{(isset($filter128SERIES['tATSTally']) ? $filter128SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_128_ou" value="{{(isset($filter128SERIES['tOUTally']) ? $filter128SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_128_ats_2" value="{{(isset($filter128SERIES2['tATSTally']) ? $filter128SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_128_ou_2" value="{{(isset($filter128SERIES2['tOUTally']) ? $filter128SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter135YTD = $pair -->
            <input type="hidden" id="{{$event_id}}_135_ats" value="{{$filter135YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_135_ou" value="{{ $filter135YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_135_ats_2" value="{{ $filter135YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_135_ou_2" value="{{ $filter135YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_135_ats" value="{{$filter135SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_135_ou" value="{{$filter135SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_135_ats_2" value="{{$filter135SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_135_ou_2" value="{{$filter135SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter136YTD -->
            <input type="hidden" id="{{$event_id}}_136_ats" value="{{$filter136YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_136_ou" value="{{ $filter136YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_136_ats_2" value="{{ $filter136YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_136_ou_2" value="{{ $filter136YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_136_ats" value="{{$filter136SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_136_ou" value="{{$filter136SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_136_ats_2" value="{{$filter136SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_136_ou_2" value="{{$filter136SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter137YTD -->
            <input type="hidden" id="{{$event_id}}_137_ats" value="{{$filter137YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_137_ou" value="{{ $filter137YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_137_ats_2" value="{{ $filter137YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_137_ou_2" value="{{ $filter137YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_137_ats" value="{{$filter137SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_137_ou" value="{{$filter137SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_137_ats_2" value="{{$filter137SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_137_ou_2" value="{{$filter137SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter138YTD -->
            <input type="hidden" id="{{$event_id}}_138_ats" value="{{(isset($filter138YTD['tATSTally']) ? $filter138YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_138_ou" value="{{(isset($filter138YTD['tOUTally']) ? $filter138YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_138_ats_2" value="{{(isset($filter138YTD2['tATSTally']) ? $filter138YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_138_ou_2" value="{{(isset($filter138YTD2['tOUTally']) ? $filter138YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_138_ats" value="{{(isset($filter138SERIES['tATSTally']) ? $filter138SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_138_ou" value="{{(isset($filter138SERIES['tOUTally']) ? $filter138SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_138_ats_2" value="{{(isset($filter138SERIES2['tATSTally']) ? $filter138SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_138_ou_2" value="{{(isset($filter138SERIES2['tOUTally']) ? $filter138SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter145YTD -->
            <input type="hidden" id="{{$event_id}}_145_ats" value="{{$filter145YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_145_ou" value="{{ $filter145YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_145_ats_2" value="{{ $filter145YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_145_ou_2" value="{{ $filter145YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_145_ats" value="{{$filter145SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_145_ou" value="{{$filter145SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_145_ats_2" value="{{$filter145SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_145_ou_2" value="{{$filter145SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter146YTD -->
            <input type="hidden" id="{{$event_id}}_146_ats" value="{{$filter146YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_146_ou" value="{{ $filter146YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_146_ats_2" value="{{ $filter146YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_146_ou_2" value="{{ $filter146YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_146_ats" value="{{$filter146SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_146_ou" value="{{$filter146SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_146_ats_2" value="{{$filter146SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_146_ou_2" value="{{$filter146SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter147YTD -->
            <input type="hidden" id="{{$event_id}}_147_ats" value="{{$filter147YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_147_ou" value="{{ $filter147YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_147_ats_2" value="{{ $filter147YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_147_ou_2" value="{{ $filter147YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_147_ats" value="{{$filter147SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_147_ou" value="{{$filter147SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_147_ats_2" value="{{$filter147SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_147_ou_2" value="{{$filter147SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter148YTD -->
            <input type="hidden" id="{{$event_id}}_148_ats" value="{{(isset($filter148YTD['tATSTally']) ? $filter148YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_148_ou" value="{{(isset( $filter148YTD['tOUTally']) ?  $filter148YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_148_ats_2" value="{{(isset( $filter148YTD2['tATSTally']) ?  $filter148YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_148_ou_2" value="{{(isset($filter148YTD2['tOUTally']) ? $filter148YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_148_ats" value="{{(isset($filter148SERIES['tATSTally']) ? $filter148SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_148_ou" value="{{(isset($filter148SERIES['tOUTally']) ? $filter148SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_148_ats_2" value="{{(isset($filter148SERIES2['tATSTally']) ? $filter148SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_148_ou_2" value="{{(isset($filter148SERIES2['tOUTally']) ? $filter148SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter156YTD -->
            <input type="hidden" id="{{$event_id}}_156_ats" value="{{$filter156YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_156_ou" value="{{ $filter156YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_156_ats_2" value="{{ $filter156YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_156_ou_2" value="{{ $filter156YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_156_ats" value="{{$filter156SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_156_ou" value="{{$filter156SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_156_ats_2" value="{{$filter156SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_156_ou_2" value="{{$filter156SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter157YTD -->
            <input type="hidden" id="{{$event_id}}_157_ats" value="{{$filter157YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_157_ou" value="{{ $filter157YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_157_ats_2" value="{{ $filter157YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_157_ou_2" value="{{ $filter157YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_157_ats" value="{{$filter157SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_157_ou" value="{{$filter157SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_157_ats_2" value="{{$filter157SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_157_ou_2" value="{{$filter157SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter158YTD -->
            <input type="hidden" id="{{$event_id}}_158_ats" value="{{(isset($filter158YTD['tATSTally']) ? $filter158YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_158_ou" value="{{(isset($filter158YTD['tOUTally']) ? $filter158YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_158_ats_2" value="{{(isset($filter158YTD2['tATSTally']) ? $filter158YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_158_ou_2" value="{{(isset($filter158YTD2['tOUTally']) ? $filter158YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_158_ats" value="{{(isset($filter158SERIES['tATSTally']) ? $filter158SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_158_ou" value="{{(isset($filter158SERIES['tOUTally']) ? $filter158SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_158_ats_2" value="{{(isset($filter158SERIES2['tATSTally']) ? $filter158SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_158_ou_2" value="{{(isset($filter158SERIES2['tOUTally']) ? $filter158SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter167YTD = $pair -->
            <input type="hidden" id="{{$event_id}}_167_ats" value="{{$filter167YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_167_ou" value="{{ $filter167YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_167_ats_2" value="{{ $filter167YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_167_ou_2" value="{{ $filter167YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_167_ats" value="{{$filter167SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_167_ou" value="{{$filter167SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_167_ats_2" value="{{$filter167SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_167_ou_2" value="{{$filter167SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter168YTD -->
            <input type="hidden" id="{{$event_id}}_168_ats" value="{{(isset($filter168YTD['tATSTally']) ? $filter168YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_168_ou" value="{{(isset($filter168YTD['tOUTally']) ? $filter168YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_168_ats_2" value="{{(isset($filter168YTD2['tATSTally']) ? $filter168YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_168_ou_2" value="{{(isset($filter168YTD2['tOUTally']) ? $filter168YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_168_ats" value="{{(isset($filter168SERIES['tATSTally']) ? $filter168SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_168_ou" value="{{(isset($filter168SERIES['tOUTally']) ? $filter168SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_168_ats_2" value="{{(isset($filter168SERIES2['tATSTally']) ? $filter168SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_168_ou_2" value="{{(isset($filter168SERIES2['tOUTally']) ? $filter168SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter178YTD -->
            <input type="hidden" id="{{$event_id}}_178_ats" value="{{(isset($filter178YTD['tATSTally']) ? $filter178YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_178_ou" value="{{(isset($filter178YTD['tOUTally']) ? $filter178YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_178_ats_2" value="{{(isset( $filter178YTD2['tATSTally']) ?  $filter178YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_178_ou_2" value="{{(isset($filter178YTD2['tOUTally']) ? $filter178YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_178_ats" value="{{(isset($filter178SERIES['tATSTally']) ? $filter178SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_178_ou" value="{{(isset($filter178SERIES['tOUTally']) ? $filter178SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_178_ats_2" value="{{(isset($filter178SERIES2['tATSTally']) ? $filter178SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_178_ou_2" value="{{(isset($filter178SERIES2['tOUTally']) ? $filter178SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter235YTD = $pair -->
            <input type="hidden" id="{{$event_id}}_235_ats" value="{{$filter235YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_235_ou" value="{{ $filter235YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_235_ats_2" value="{{ $filter235YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_235_ou_2" value="{{ $filter235YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_235_ats" value="{{$filter235SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_235_ou" value="{{$filter235SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_235_ats_2" value="{{$filter235SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_235_ou_2" value="{{$filter235SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter236YTD -->
            <input type="hidden" id="{{$event_id}}_236_ats" value="{{$filter236YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_236_ou" value="{{ $filter236YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_236_ats_2" value="{{ $filter236YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_236_ou_2" value="{{ $filter236YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_236_ats" value="{{$filter236SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_236_ou" value="{{$filter236SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_236_ats_2" value="{{$filter236SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_236_ou_2" value="{{$filter236SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter237YTD -->
            <input type="hidden" id="{{$event_id}}_237_ats" value="{{$filter237YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_237_ou" value="{{ $filter237YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_237_ats_2" value="{{ $filter237YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_237_ou_2" value="{{ $filter237YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_237_ats" value="{{$filter237SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_237_ou" value="{{$filter237SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_237_ats_2" value="{{$filter237SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_237_ou_2" value="{{$filter237SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter238YTD -->
            <input type="hidden" id="{{$event_id}}_238_ats" value="{{(isset($filter238YTD['tATSTally']) ? $filter238YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_238_ou" value="{{(isset($filter238YTD['tOUTally']) ? $filter238YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_238_ats_2" value="{{(isset($filter238YTD2['tATSTally']) ? $filter238YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_238_ou_2" value="{{(isset($filter238YTD2['tOUTally']) ? $filter238YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_238_ats" value="{{(isset($filter238SERIES['tATSTally']) ? $filter238SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_238_ou" value="{{(isset($filter238SERIES['tOUTally']) ? $filter238SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_238_ats_2" value="{{(isset($filter238SERIES2['tATSTally']) ? $filter238SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_238_ou_2" value="{{(isset($filter238SERIES2['tOUTally']) ? $filter238SERIES['tOUTally'] : 'NONE')}}"> 

            <!-- $filter245YTD -->
            <input type="hidden" id="{{$event_id}}_245_ats" value="{{$filter245YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_245_ou" value="{{ $filter245YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_245_ats_2" value="{{ $filter245YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_245_ou_2" value="{{ $filter245YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_245_ats" value="{{$filter245SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_245_ou" value="{{$filter245SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_245_ats_2" value="{{$filter245SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_245_ou_2" value="{{$filter245SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter246YTD -->
            <input type="hidden" id="{{$event_id}}_246_ats" value="{{$filter246YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_246_ou" value="{{ $filter246YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_246_ats_2" value="{{ $filter246YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_246_ou_2" value="{{ $filter246YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_246_ats" value="{{$filter246SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_246_ou" value="{{$filter246SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_246_ats_2" value="{{$filter246SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_246_ou_2" value="{{$filter246SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter247YTD -->
            <input type="hidden" id="{{$event_id}}_247_ats" value="{{$filter247YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_247_ou" value="{{ $filter247YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_247_ats_2" value="{{ $filter247YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_247_ou_2" value="{{ $filter247YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_247_ats" value="{{$filter247SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_247_ou" value="{{$filter247SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_247_ats_2" value="{{$filter247SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_247_ou_2" value="{{$filter247SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter248YTD -->
            <input type="hidden" id="{{$event_id}}_248_ats" value="{{(isset($filter248YTD['tATSTally']) ? $filter248YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_248_ou" value="{{(isset($filter248YTD['tOUTally']) ? $filter248YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_248_ats_2" value="{{(isset($filter248YTD2['tATSTally']) ? $filter248YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_248_ou_2" value="{{(isset($filter248YTD2['tOUTally']) ? $filter248YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_248_ats" value="{{(isset($filter248SERIES['tATSTally']) ? $filter248SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_248_ou" value="{{(isset($filter248SERIES['tOUTally']) ? $filter248SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_248_ats_2" value="{{(isset($filter248SERIES2['tATSTally']) ? $filter248SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_248_ou_2" value="{{(isset($filter248SERIES2['tOUTally']) ? $filter248SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter256YTD -->
            <input type="hidden" id="{{$event_id}}_256_ats" value="{{$filter256YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_256_ou" value="{{ $filter256YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_256_ats_2" value="{{ $filter256YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_256_ou_2" value="{{ $filter256YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_256_ats" value="{{$filter256SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_256_ou" value="{{$filter256SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_256_ats_2" value="{{$filter256SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_256_ou_2" value="{{$filter256SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter257YTD -->
            <input type="hidden" id="{{$event_id}}_257_ats" value="{{$filter257YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_257_ou" value="{{ $filter257YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_257_ats_2" value="{{ $filter257YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_257_ou_2" value="{{ $filter257YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_257_ats" value="{{$filter257SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_257_ou" value="{{$filter257SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_257_ats_2" value="{{$filter257SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_257_ou_2" value="{{$filter257SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter258YTD  -->
            <input type="hidden" id="{{$event_id}}_258_ats" value="{{(isset($filter258YTD['tATSTally']) ? $filter258YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_258_ou" value="{{(isset($filter258YTD['tOUTally']) ? $filter258YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_258_ats_2" value="{{(isset($filter258YTD2['tATSTally']) ? $filter258YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_258_ou_2" value="{{(isset($filter258YTD2['tOUTally']) ? $filter258YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_258_ats" value="{{(isset($filter258SERIES['tATSTally']) ? $filter258SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_258_ou" value="{{(isset($filter258SERIES['tOUTally']) ? $filter258SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_258_ats_2" value="{{(isset($filter258SERIES2['tATSTally']) ? $filter258SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_258_ou_2" value="{{(isset($filter258SERIES2['tOUTally']) ? $filter258SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter267YTD -->
            <input type="hidden" id="{{$event_id}}_267_ats" value="{{$filter267YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_267_ou" value="{{ $filter267YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_267_ats_2" value="{{ $filter267YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_267_ou_2" value="{{ $filter267YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_267_ats" value="{{$filter267SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_267_ou" value="{{$filter267SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_267_ats_2" value="{{$filter267SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_267_ou_2" value="{{$filter267SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter268YTD -->
            <input type="hidden" id="{{$event_id}}_268_ats" value="{{(isset($filter268YTD['tATSTally']) ? $filter268YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_268_ou" value="{{(isset($filter268YTD['tOUTally']) ? $filter268YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_268_ats_2" value="{{(isset($filter268YTD2['tATSTally']) ? $filter268YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_268_ou_2" value="{{(isset($filter268YTD2['tOUTally']) ? $filter268YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_268_ats" value="{{(isset($filter268SERIES['tATSTally']) ? $filter268SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_268_ou" value="{{(isset($filter268SERIES['tOUTally']) ? $filter268SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_268_ats_2" value="{{(isset($filter268SERIES2['tATSTally']) ? $filter268SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_268_ou_2" value="{{(isset($filter268SERIES2['tOUTally']) ? $filter268SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter278YTD -->
            <input type="hidden" id="{{$event_id}}_278_ats" value="{{(isset($filter278YTD['tATSTally']) ? $filter278YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_278_ou" value="{{(isset($filter278YTD['tOUTally']) ? $filter278YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_278_ats_2" value="{{(isset($filter278YTD2['tATSTally']) ? $filter278YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_278_ou_2" value="{{(isset($filter278YTD2['tOUTally']) ? $filter278YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_278_ats" value="{{(isset($filter278SERIES['tATSTally']) ? $filter278SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_278_ou" value="{{(isset($filter278SERIES['tOUTally']) ? $filter278SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_278_ats_2" value="{{(isset($filter278SERIES2['tATSTally']) ? $filter278SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_278_ou_2" value="{{(isset($filter278SERIES2['tOUTally']) ? $filter278SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter345YTD -->
            <input type="hidden" id="{{$event_id}}_345_ats" value="{{$filter345YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_345_ou" value="{{ $filter345YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_345_ats_2" value="{{ $filter345YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_345_ou_2" value="{{ $filter345YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_345_ats" value="{{$filter345SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_345_ou" value="{{$filter345SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_345_ats_2" value="{{$filter345SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_345_ou_2" value="{{$filter345SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter346YTD -->
            <input type="hidden" id="{{$event_id}}_346_ats" value="{{$filter346YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_346_ou" value="{{ $filter346YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_346_ats_2" value="{{ $filter346YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_346_ou_2" value="{{ $filter346YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_346_ats" value="{{$filter346SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_346_ou" value="{{$filter346SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_346_ats_2" value="{{$filter346SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_346_ou_2" value="{{$filter346SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter347YTD -->
            <input type="hidden" id="{{$event_id}}_347_ats" value="{{$filter347YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_347_ou" value="{{ $filter347YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_347_ats_2" value="{{ $filter347YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_347_ou_2" value="{{ $filter347YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_347_ats" value="{{$filter347SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_347_ou" value="{{$filter347SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_347_ats_2" value="{{$filter347SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_347_ou_2" value="{{$filter347SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter348YTD -->
            <input type="hidden" id="{{$event_id}}_348_ats" value="{{(isset($filter348YTD['tATSTally']) ? $filter348YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_348_ou" value="{{(isset($filter348YTD['tOUTally']) ? $filter348YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_348_ats_2" value="{{(isset($filter348YTD2['tATSTally']) ? $filter348YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_348_ou_2" value="{{(isset( $filter348YTD2['tOUTally']) ?  $filter348YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_348_ats" value="{{(isset($filter348SERIES['tATSTally']) ? $filter348SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_348_ou" value="{{(isset($filter348SERIES['tOUTally']) ? $filter348SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_348_ats_2" value="{{(isset($filter348SERIES2['tATSTally']) ? $filter348SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_348_ou_2" value="{{(isset($filter348SERIES2['tOUTally']) ? $filter348SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter356YTD  -->
            <input type="hidden" id="{{$event_id}}_356_ats" value="{{$filter356YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_356_ou" value="{{ $filter356YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_356_ats_2" value="{{ $filter356YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_356_ou_2" value="{{ $filter356YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_356_ats" value="{{$filter356SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_356_ou" value="{{$filter356SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_356_ats_2" value="{{$filter356SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_356_ou_2" value="{{$filter356SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter357YTD -->
            <input type="hidden" id="{{$event_id}}_357_ats" value="{{$filter357YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_357_ou" value="{{ $filter357YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_357_ats_2" value="{{ $filter357YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_357_ou_2" value="{{ $filter357YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_357_ats" value="{{$filter357SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_357_ou" value="{{$filter357SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_357_ats_2" value="{{$filter357SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_357_ou_2" value="{{$filter357SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter358YTD -->
            <input type="hidden" id="{{$event_id}}_358_ats" value="{{(isset($filter358YTD['tATSTally']) ? $filter358YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_358_ou" value="{{(isset($filter358YTD['tOUTally']) ? $filter358YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_358_ats_2" value="{{(isset($filter358YTD2['tATSTally']) ? $filter358YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_358_ou_2" value="{{(isset($filter358YTD2['tOUTally']) ? $filter358YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_358_ats" value="{{(isset($filter358SERIES['tATSTally']) ? $filter358SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_358_ou" value="{{(isset($filter358SERIES['tOUTally']) ? $filter358SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_358_ats_2" value="{{(isset($filter358SERIES2['tATSTally']) ? $filter358SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_358_ou_2" value="{{(isset($filter358SERIES2['tOUTally']) ? $filter358SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter367YTD -->
            <input type="hidden" id="{{$event_id}}_367_ats" value="{{$filter367YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_367_ou" value="{{ $filter367YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_367_ats_2" value="{{ $filter367YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_367_ou_2" value="{{ $filter367YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_367_ats" value="{{$filter367SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_367_ou" value="{{$filter367SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_367_ats_2" value="{{$filter367SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_367_ou_2" value="{{$filter367SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter368YTD -->
            <input type="hidden" id="{{$event_id}}_368_ats" value="{{(isset($filter368YTD['tATSTally']) ? $filter368YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_368_ou" value="{{(isset($filter368YTD['tOUTally']) ? $filter368YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_368_ats_2" value="{{(isset($filter368YTD2['tATSTally']) ? $filter368YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_368_ou_2" value="{{(isset($filter368YTD2['tOUTally']) ? $filter368YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_368_ats" value="{{(isset($filter368SERIES['tATSTally']) ? $filter368SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_368_ou" value="{{(isset($filter368SERIES['tOUTally']) ? $filter368SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_368_ats_2" value="{{(isset($filter368SERIES2['tATSTally']) ? $filter368SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_368_ou_2" value="{{(isset($filter368SERIES2['tOUTally']) ? $filter368SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter378YTD -->
            <input type="hidden" id="{{$event_id}}_378_ats" value="{{(isset($filter378YTD['tATSTally']) ? $filter378YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_378_ou" value="{{(isset($filter378YTD['tOUTally']) ? $filter378YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_378_ats_2" value="{{(isset( $filter378YTD2['tATSTally']) ?  $filter378YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_378_ou_2" value="{{(isset($filter378YTD2['tOUTally']) ? $filter378YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_378_ats" value="{{(isset($filter378SERIES['tATSTally']) ? $filter378SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_378_ou" value="{{(isset($filter378SERIES['tOUTally']) ? $filter378SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_378_ats_2" value="{{(isset($filter378SERIES2['tATSTally']) ? $filter378SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_378_ou_2" value="{{(isset($filter378SERIES2['tOUTally']) ? $filter378SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter456YTD -->
            <input type="hidden" id="{{$event_id}}_456_ats" value="{{$filter456YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_456_ou" value="{{ $filter456YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_456_ats_2" value="{{ $filter456YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_456_ou_2" value="{{ $filter456YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_456_ats" value="{{$filter456SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_456_ou" value="{{$filter456SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_456_ats_2" value="{{$filter456SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_456_ou_2" value="{{$filter456SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter457YTD -->
            <input type="hidden" id="{{$event_id}}_457_ats" value="{{$filter457YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_457_ou" value="{{ $filter457YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_457_ats_2" value="{{ $filter457YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_457_ou_2" value="{{ $filter457YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_457_ats" value="{{$filter457SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_457_ou" value="{{$filter457SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_457_ats_2" value="{{$filter457SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_457_ou_2" value="{{$filter457SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter458YTD -->
            <input type="hidden" id="{{$event_id}}_458_ats" value="{{(isset($filter458YTD['tATSTally']) ? $filter458YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_458_ou" value="{{(isset($filter458YTD['tOUTally']) ? $filter458YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_458_ats_2" value="{{(isset($filter458YTD2['tATSTally']) ? $filter458YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_458_ou_2" value="{{(isset($filter458YTD2['tOUTally']) ? $filter458YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_458_ats" value="{{(isset($filter458SERIES['tATSTally']) ? $filter458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_458_ou" value="{{(isset($filter458SERIES['tOUTally']) ? $filter458SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_458_ats_2" value="{{(isset($filter458SERIES2['tATSTally']) ? $filter458SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_458_ou_2" value="{{(isset($filter458SERIES2['tOUTally']) ? $filter458SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter467YTD -->
            <input type="hidden" id="{{$event_id}}_467_ats" value="{{$filter467YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_467_ou" value="{{ $filter467YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_467_ats_2" value="{{ $filter467YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_467_ou_2" value="{{ $filter467YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_467_ats" value="{{$filter467SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_467_ou" value="{{$filter467SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_467_ats_2" value="{{$filter467SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_467_ou_2" value="{{$filter467SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter468YTD -->
            <input type="hidden" id="{{$event_id}}_468_ats" value="{{(isset($filter468YTD['tATSTally']) ? $filter468YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_468_ou" value="{{(isset($filter468YTD['tOUTally']) ? $filter468YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_468_ats_2" value="{{(isset($filter468YTD2['tATSTally']) ? $filter468YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_468_ou_2" value="{{(isset($filter468YTD2['tOUTally']) ? $filter468YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_468_ats" value="{{(isset($filter468SERIES['tATSTally']) ? $filter468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_468_ou" value="{{(isset($filter468SERIES['tOUTally']) ? $filter468SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_468_ats_2" value="{{(isset($filter468SERIES2['tATSTally']) ? $filter468SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_468_ou_2" value="{{(isset($filter468SERIES2['tOUTally']) ? $filter468SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter478YTD -->
            <input type="hidden" id="{{$event_id}}_478_ats" value="{{(isset($filter478YTD['tATSTally']) ? $filter478YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_478_ou" value="{{(isset($filter478YTD['tOUTally']) ? $filter478YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_478_ats_2" value="{{(isset($filter478YTD2['tATSTally']) ? $filter478YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_478_ou_2" value="{{(isset($filter478YTD2['tOUTally']) ? $filter478YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_478_ats" value="{{(isset($filter478SERIES['tATSTally']) ? $filter478SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_478_ou" value="{{(isset($filter478SERIES['tOUTally']) ? $filter478SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_478_ats_2" value="{{(isset($filter478SERIES2['tATSTally']) ? $filter478SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_478_ou_2" value="{{(isset($filter478SERIES2['tOUTally']) ? $filter478SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter567YTD -->
            <input type="hidden" id="{{$event_id}}_567_ats" value="{{$filter567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_567_ou" value="{{ $filter567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_567_ats_2" value="{{ $filter567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_567_ou_2" value="{{ $filter567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_567_ats" value="{{$filter567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_567_ou" value="{{$filter567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_567_ats_2" value="{{$filter567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_567_ou_2" value="{{$filter567SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter568YTD -->
            <input type="hidden" id="{{$event_id}}_568_ats" value="{{(isset($filter568YTD['tATSTally']) ? $filter568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_568_ou" value="{{(isset($filter568YTD['tOUTally']) ? $filter568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_568_ats_2" value="{{(isset($filter568YTD2['tATSTally']) ? $filter568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_568_ou_2" value="{{(isset($filter568YTD2['tOUTally']) ? $filter568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_568_ats" value="{{(isset($filter568SERIES['tATSTally']) ? $filter568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_568_ou" value="{{(isset($filter568SERIES['tOUTally']) ? $filter568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_568_ats_2" value="{{(isset($filter568SERIES2['tATSTally']) ? $filter568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_568_ou_2" value="{{(isset($filter568SERIES2['tOUTally']) ? $filter568SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter578YTD -->
            <input type="hidden" id="{{$event_id}}_578_ats" value="{{(isset($filter578YTD['tATSTally']) ? $filter578YTD['tATSTally'] : 'NONE')}}"> 
            <input type="hidden" id="{{$event_id}}_578_ou" value="{{(isset($filter578YTD['tOUTally']) ? $filter578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_578_ats_2" value="{{(isset($filter578YTD2['tATSTally']) ? $filter578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_578_ou_2" value="{{(isset($filter578YTD2['tOUTally']) ? $filter578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_578_ats" value="{{(isset($filter578SERIES['tATSTally']) ? $filter578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_578_ou" value="{{(isset($filter578SERIES['tOUTally']) ? $filter578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_578_ats_2" value="{{(isset($filter578SERIES2['tATSTally']) ? $filter578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_578_ou_2" value="{{(isset($filter578SERIES2['tOUTally']) ? $filter578SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter678YTD -->
            <input type="hidden" id="{{$event_id}}_678_ats" value="{{(isset($filter678YTD['tATSTally']) ? $filter678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_678_ou" value="{{(isset($filter678YTD['tOUTally']) ? $filter678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_678_ats_2" value="{{(isset($filter678YTD2['tATSTally']) ? $filter678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_678_ou_2" value="{{(isset($filter678YTD2['tOUTally']) ? $filter678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_678_ats" value="{{(isset($filter678SERIES['tATSTally']) ? $filter678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_678_ou" value="{{(isset($filter678SERIES['tOUTally']) ? $filter678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_678_ats_2" value="{{(isset($filter678SERIES2['tATSTally']) ? $filter678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_678_ou_2" value="{{(isset($filter678SERIES2['tOUTally']) ? $filter678SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1235YTD -->
            <input type="hidden" id="{{$event_id}}_1235_ats" value="{{$filter1235YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1235_ou" value="{{ $filter1235YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1235_ats_2" value="{{ $filter1235YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1235_ou_2" value="{{ $filter1235YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1235_ats" value="{{$filter1235SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1235_ou" value="{{$filter1235SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1235_ats_2" value="{{$filter1235SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1235_ou_2" value="{{$filter1235SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1236YTD -->
            <input type="hidden" id="{{$event_id}}_1236_ats" value="{{$filter1236YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1236_ou" value="{{ $filter1236YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1236_ats_2" value="{{ $filter1236YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1236_ou_2" value="{{ $filter1236YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1236_ats" value="{{$filter1236SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1236_ou" value="{{$filter1236SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1236_ats_2" value="{{$filter1236SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1236_ou_2" value="{{$filter1236SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1237YTD -->
            <input type="hidden" id="{{$event_id}}_1237_ats" value="{{$filter1237YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1237_ou" value="{{ $filter1237YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1237_ats_2" value="{{ $filter1237YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1237_ou_2" value="{{ $filter1237YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1237_ats" value="{{$filter1237SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1237_ou" value="{{$filter1237SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1237_ats_2" value="{{$filter1237SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1237_ou_2" value="{{$filter1237SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1238YTD -->
            <input type="hidden" id="{{$event_id}}_1238_ats" value="{{(isset($filter1238YTD['tATSTally']) ? $filter1238YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1238_ou" value="{{(isset($filter1238YTD['tOUTally']) ? $filter1238YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1238_ats_2" value="{{(isset($filter1238YTD2['tATSTally']) ? $filter1238YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1238_ou_2" value="{{(isset($filter1238YTD2['tOUTally']) ? $filter1238YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1238_ats" value="{{(isset($filter1238SERIES['tATSTally']) ? $filter1238SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1238_ou" value="{{(isset($filter1238SERIES['tOUTally']) ? $filter1238SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1238_ats_2" value="{{(isset($filter1238SERIES2['tATSTally']) ? $filter1238SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1238_ou_2" value="{{(isset($filter1238SERIES2['tOUTally']) ? $filter1238SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1245YTD -->
            <input type="hidden" id="{{$event_id}}_1245_ats" value="{{$filter1245YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1245_ou" value="{{ $filter1245YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1245_ats_2" value="{{ $filter1245YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1245_ou_2" value="{{ $filter1245YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1245_ats" value="{{$filter1245SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1245_ou" value="{{$filter1245SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1245_ats_2" value="{{$filter1245SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1245_ou_2" value="{{$filter1245SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1246YTD -->
            <input type="hidden" id="{{$event_id}}_1246_ats" value="{{$filter1246YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1246_ou" value="{{ $filter1246YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1246_ats_2" value="{{ $filter1246YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1246_ou_2" value="{{ $filter1246YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1246_ats" value="{{$filter1246SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1246_ou" value="{{$filter1246SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1246_ats_2" value="{{$filter1246SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1246_ou_2" value="{{$filter1246SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1247YTD -->
            <input type="hidden" id="{{$event_id}}_1247_ats" value="{{$filter1247YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1247_ou" value="{{ $filter1247YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1247_ats_2" value="{{ $filter1247YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1247_ou_2" value="{{ $filter1247YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1247_ats" value="{{$filter1247SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1247_ou" value="{{$filter1247SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1247_ats_2" value="{{$filter1247SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1247_ou_2" value="{{$filter1247SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1248YTD -->
            <input type="hidden" id="{{$event_id}}_1248_ats" value="{{(isset($filter1248YTD['tATSTally']) ? $filter1248YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1248_ou" value="{{(isset($filter1248YTD['tOUTally']) ? $filter1248YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1248_ats_2" value="{{(isset($filter1248YTD2['tATSTally']) ? $filter1248YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1248_ou_2" value="{{(isset($filter1248YTD2['tOUTally']) ? $filter1248YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1248_ats" value="{{(isset($filter1248SERIES['tATSTally']) ? $filter1248SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1248_ou" value="{{(isset($filter1248SERIES['tOUTally']) ? $filter1248SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1248_ats_2" value="{{(isset($filter1248SERIES2['tATSTally']) ? $filter1248SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1248_ou_2" value="{{(isset($filter1248SERIES2['tOUTally']) ? $filter1248SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1256YTD -->
            <input type="hidden" id="{{$event_id}}_1256_ats" value="{{$filter1256YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1256_ou" value="{{ $filter1256YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1256_ats_2" value="{{ $filter1256YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1256_ou_2" value="{{ $filter1256YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1256_ats" value="{{$filter1256SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1256_ou" value="{{$filter1256SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1256_ats_2" value="{{$filter1256SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1256_ou_2" value="{{$filter1256SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1257YTD = $pai -->
            <input type="hidden" id="{{$event_id}}_1257_ats" value="{{$filter1257YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1257_ou" value="{{ $filter1257YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1257_ats_2" value="{{ $filter1257YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1257_ou_2" value="{{ $filter1257YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1257_ats" value="{{$filter1257SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1257_ou" value="{{$filter1257SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1257_ats_2" value="{{$filter1257SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1257_ou_2" value="{{$filter1257SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1258YTD -->
            <input type="hidden" id="{{$event_id}}_1258_ats" value="{{(isset($filter1258YTD['tATSTally']) ? $filter1258YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1258_ou" value="{{(isset($filter1258YTD['tOUTally']) ? $filter1258YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1258_ats_2" value="{{(isset($filter1258YTD2['tATSTally']) ? $filter1258YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1258_ou_2" value="{{(isset($filter1258YTD2['tOUTally']) ? $filter1258YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1258_ats" value="{{(isset($filter1258SERIES['tATSTally']) ? $filter1258SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1258_ou" value="{{(isset($filter1258SERIES['tOUTally']) ? $filter1258SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1258_ats_2" value="{{(isset($filter1258SERIES2['tATSTally']) ? $filter1258SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1258_ou_2" value="{{(isset($filter1258SERIES2['tOUTally']) ? $filter1258SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1267YTD -->
            <input type="hidden" id="{{$event_id}}_1267_ats" value="{{$filter1267YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1267_ou" value="{{ $filter1267YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1267_ats_2" value="{{ $filter1267YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1267_ou_2" value="{{ $filter1267YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1267_ats" value="{{$filter1267SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1267_ou" value="{{$filter1267SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1267_ats_2" value="{{$filter1267SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1267_ou_2" value="{{$filter1267SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- filter1268YTD -->
            <input type="hidden" id="{{$event_id}}_1268_ats" value="{{(isset($filter1268YTD['tATSTally']) ? $filter1268YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1268_ou" value="{{(isset($filter1268YTD['tOUTally']) ? $filter1268YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1268_ats_2" value="{{(isset($filter1268YTD2['tATSTally']) ? $filter1268YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1268_ou_2" value="{{(isset($filter1268YTD2['tOUTally']) ? $filter1268YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1268_ats" value="{{(isset($filter1268SERIES['tATSTally']) ? $filter1268SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1268_ou" value="{{(isset($filter1268SERIES['tOUTally']) ? $filter1268SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1268_ats_2" value="{{(isset($filter1268SERIES2['tATSTally']) ? $filter1268SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1268_ou_2" value="{{(isset($filter1268SERIES2['tOUTally']) ? $filter1268SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1278YTD -->
            <input type="hidden" id="{{$event_id}}_1278_ats" value="{{(isset($filter1278YTD['tATSTally']) ? $filter1278YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1278_ou" value="{{(isset($filter1278YTD['tOUTally']) ? $filter1278YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1278_ats_2" value="{{(isset($filter1278YTD2['tATSTally']) ? $filter1278YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1278_ou_2" value="{{(isset($filter1278YTD2['tOUTally']) ? $filter1278YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1278_ats" value="{{(isset($filter1278SERIES['tATSTally']) ? $filter1278SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1278_ou" value="{{(isset($filter1278SERIES['tOUTally']) ? $filter1278SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1278_ats_2" value="{{(isset($filter1278SERIES2['tATSTally']) ? $filter1278SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1278_ou_2" value="{{(isset($filter1278SERIES2['tOUTally']) ? $filter1278SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1345YTD -->
            <input type="hidden" id="{{$event_id}}_1345_ats" value="{{$filter1345YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1345_ou" value="{{ $filter1345YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1345_ats_2" value="{{ $filter1345YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1345_ou_2" value="{{ $filter1345YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1345_ats" value="{{$filter1345SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1345_ou" value="{{$filter1345SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1345_ats_2" value="{{$filter1345SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1345_ou_2" value="{{$filter1345SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1346YTD -->
            <input type="hidden" id="{{$event_id}}_1346_ats" value="{{$filter1346YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1346_ou" value="{{ $filter1346YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1346_ats_2" value="{{ $filter1346YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1346_ou_2" value="{{ $filter1346YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1346_ats" value="{{$filter1346SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1346_ou" value="{{$filter1346SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1346_ats_2" value="{{$filter1346SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1346_ou_2" value="{{$filter1346SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1347YTD -->
            <input type="hidden" id="{{$event_id}}_1347_ats" value="{{$filter1347YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1347_ou" value="{{ $filter1347YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1347_ats_2" value="{{ $filter1347YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1347_ou_2" value="{{ $filter1347YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1347_ats" value="{{$filter1347SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1347_ou" value="{{$filter1347SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1347_ats_2" value="{{$filter1347SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1347_ou_2" value="{{$filter1347SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1348YTD -->
            <input type="hidden" id="{{$event_id}}_1348_ats" value="{{(isset($filter1348YTD['tATSTally']) ? $filter1348YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1348_ou" value="{{(isset($filter1348YTD['tOUTally']) ? $filter1348YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1348_ats_2" value="{{(isset($filter1348YTD2['tATSTally']) ? $filter1348YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1348_ou_2" value="{{(isset($filter1348YTD2['tOUTally']) ? $filter1348YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1348_ats" value="{{(isset($filter1348SERIES['tATSTally']) ? $filter1348SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1348_ou" value="{{(isset($filter1348SERIES['tOUTally']) ? $filter1348SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1348_ats_2" value="{{(isset($filter1348SERIES2['tATSTally']) ? $filter1348SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1348_ou_2" value="{{(isset($filter1348SERIES2['tOUTally']) ? $filter1348SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1356YTD -->
            <input type="hidden" id="{{$event_id}}_1356_ats" value="{{$filter1356YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1356_ou" value="{{ $filter1356YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1356_ats_2" value="{{ $filter1356YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1356_ou_2" value="{{ $filter1356YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1356_ats" value="{{$filter1356SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1356_ou" value="{{$filter1356SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1356_ats_2" value="{{$filter1356SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1356_ou_2" value="{{$filter1356SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1357YTD -->
            <input type="hidden" id="{{$event_id}}_1357_ats" value="{{$filter1357YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1357_ou" value="{{ $filter1357YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1357_ats_2" value="{{ $filter1357YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1357_ou_2" value="{{ $filter1357YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1357_ats" value="{{$filter1357SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1357_ou" value="{{$filter1357SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1357_ats_2" value="{{$filter1357SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1357_ou_2" value="{{$filter1357SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1358YTD -->
            <input type="hidden" id="{{$event_id}}_1358_ats" value="{{(isset($filter1358YTD['tATSTally']) ? $filter1358YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1358_ou" value="{{(isset($filter1358YTD['tOUTally']) ? $filter1358YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1358_ats_2" value="{{(isset($filter1358YTD2['tATSTally']) ? $filter1358YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1358_ou_2" value="{{(isset( $filter1358YTD2['tOUTally']) ?  $filter1358YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1358_ats" value="{{(isset($filter1358SERIES['tATSTally']) ? $filter1358SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1358_ou" value="{{(isset($filter1358SERIES['tOUTally']) ? $filter1358SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1358_ats_2" value="{{(isset($filter1358SERIES2['tATSTally']) ? $filter1358SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1358_ou_2" value="{{(isset($filter1358SERIES2['tOUTally']) ? $filter1358SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1367YTD -->
            <input type="hidden" id="{{$event_id}}_1367_ats" value="{{$filter1367YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1367_ou" value="{{ $filter1367YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1367_ats_2" value="{{ $filter1367YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1367_ou_2" value="{{ $filter1367YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1367_ats" value="{{$filter1367SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1367_ou" value="{{$filter1367SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1367_ats_2" value="{{$filter1367SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1367_ou_2" value="{{$filter1367SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1368YTD -->
            <input type="hidden" id="{{$event_id}}_1368_ats" value="{{(isset($filter1368YTD['tATSTally']) ? $filter1368YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1368_ou" value="{{(isset($filter1368YTD['tOUTally']) ? $filter1368YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1368_ats_2" value="{{(isset( $filter1368YTD2['tATSTally']) ?  $filter1368YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1368_ou_2" value="{{(isset($filter1368YTD2['tOUTally']) ? $filter1368YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1368_ats" value="{{(isset($filter1368SERIES['tATSTally']) ? $filter1368SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1368_ou" value="{{(isset($filter1368SERIES['tOUTally']) ? $filter1368SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1368_ats_2" value="{{(isset($filter1368SERIES2['tATSTally']) ? $filter1368SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1368_ou_2" value="{{(isset($filter1368SERIES2['tOUTally']) ? $filter1368SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1378YTD -->
            <input type="hidden" id="{{$event_id}}_1378_ats" value="{{(isset($filter1378YTD['tATSTally']) ? $filter1378YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1378_ou" value="{{(isset($filter1378YTD['tOUTally']) ? $filter1378YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1378_ats_2" value="{{(isset($filter1378YTD2['tATSTally']) ? $filter1378YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1378_ou_2" value="{{(isset($filter1378YTD2['tOUTally']) ? $filter1378YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1378_ats" value="{{(isset($filter1378SERIES['tATSTally']) ? $filter1378SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1378_ou" value="{{(isset($filter1378SERIES['tOUTally']) ? $filter1378SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1378_ats_2" value="{{(isset($filter1378SERIES2['tATSTally']) ? $filter1378SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1378_ou_2" value="{{(isset($filter1378SERIES2['tOUTally']) ? $filter1378SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1456YTD -->
            <input type="hidden" id="{{$event_id}}_1456_ats" value="{{$filter1456YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1456_ou" value="{{ $filter1456YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1456_ats_2" value="{{ $filter1456YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1456_ou_2" value="{{ $filter1456YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1456_ats" value="{{$filter1456SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1456_ou" value="{{$filter1456SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1456_ats_2" value="{{$filter1456SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1456_ou_2" value="{{$filter1456SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1457YTD -->
            <input type="hidden" id="{{$event_id}}_1457_ats" value="{{$filter1457YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1457_ou" value="{{ $filter1457YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1457_ats_2" value="{{ $filter1457YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1457_ou_2" value="{{ $filter1457YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1457_ats" value="{{$filter1457SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1457_ou" value="{{$filter1457SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1457_ats_2" value="{{$filter1457SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1457_ou_2" value="{{$filter1457SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1458YTD -->
            <input type="hidden" id="{{$event_id}}_1458_ats" value="{{(isset($filter1458YTD['tATSTally']) ? $filter1458YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1458_ou" value="{{(isset($filter1458YTD['tOUTally']) ? $filter1458YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1458_ats_2" value="{{(isset($filter1458YTD2['tATSTally']) ? $filter1458YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1458_ou_2" value="{{(isset($filter1458YTD2['tOUTally']) ? $filter1458YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1458_ats" value="{{(isset($filter1458SERIES['tATSTally']) ? $filter1458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1458_ou" value="{{(isset($filter1458SERIES['tOUTally']) ? $filter1458SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1458_ats_2" value="{{(isset($filter1458SERIES2['tATSTally']) ? $filter1458SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1458_ou_2" value="{{(isset($filter1458SERIES2['tOUTally']) ? $filter1458SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1467YTD -->
            <input type="hidden" id="{{$event_id}}_1467_ats" value="{{$filter1467YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1467_ou" value="{{ $filter1467YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1467_ats_2" value="{{ $filter1467YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1467_ou_2" value="{{ $filter1467YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1467_ats" value="{{$filter1467SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1467_ou" value="{{$filter1467SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1467_ats_2" value="{{$filter1467SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1467_ou_2" value="{{$filter1467SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1468YTD -->
            <input type="hidden" id="{{$event_id}}_1468_ats" value="{{(isset($filter1468YTD['tATSTally']) ? $filter1468YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1468_ou" value="{{(isset($filter1468YTD['tOUTally']) ? $filter1468YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1468_ats_2" value="{{(isset($filter1468YTD2['tATSTally']) ? $filter1468YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1468_ou_2" value="{{(isset($filter1468YTD2['tOUTally']) ? $filter1468YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1468_ats" value="{{(isset($filter1468SERIES['tATSTally']) ? $filter1468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1468_ou" value="{{(isset($filter1468SERIES['tOUTally']) ? $filter1468SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1468_ats_2" value="{{(isset($filter1468SERIES2['tATSTally']) ? $filter1468SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1468_ou_2" value="{{(isset($filter1468SERIES2['tOUTally']) ? $filter1468SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1478YTD -->
            <input type="hidden" id="{{$event_id}}_1478_ats" value="{{(isset($filter1478YTD['tATSTally']) ? $filter1478YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1478_ou" value="{{(isset($filter1478YTD['tOUTally']) ? $filter1478YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1478_ats_2" value="{{(isset($filter1478YTD2['tATSTally']) ? $filter1478YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1478_ou_2" value="{{(isset($filter1478YTD2['tOUTally']) ? $filter1478YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1478_ats" value="{{(isset($filter1478SERIES['tATSTally']) ? $filter1478SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1478_ou" value="{{(isset($filter1478SERIES['tOUTally']) ? $filter1478SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1478_ats_2" value="{{(isset($filter1478SERIES2['tATSTally']) ? $filter1478SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1478_ou_2" value="{{(isset($filter1478SERIES2['tOUTally']) ? $filter1478SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1567YTD -->
            <input type="hidden" id="{{$event_id}}_1567_ats" value="{{$filter1567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1567_ou" value="{{ $filter1567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1567_ats_2" value="{{ $filter1567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1567_ou_2" value="{{ $filter1567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1567_ats" value="{{$filter1567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1567_ou" value="{{$filter1567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1567_ats_2" value="{{$filter1567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1567_ou_2" value="{{$filter1567SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter1568YTD -->
            <input type="hidden" id="{{$event_id}}_1568_ats" value="{{(isset($filter1568YTD['tATSTally']) ? $filter1568YTD['tATSTally'] : 'NONE')}}}">
            <input type="hidden" id="{{$event_id}}_1568_ou" value="{{(isset($filter1568YTD['tOUTally']) ? $filter1568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1568_ats_2" value="{{(isset($filter1568YTD2['tATSTally']) ? $filter1568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1568_ou_2" value="{{(isset($filter1568YTD2['tOUTally']) ? $filter1568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1568_ats" value="{{(isset($filter1568SERIES['tATSTally']) ? $filter1568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1568_ou" value="{{(isset($filter1568SERIES['tOUTally']) ? $filter1568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1568_ats_2" value="{{(isset($filter1568SERIES2['tATSTally']) ? $filter1568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1568_ou_2" value="{{(isset($filter1568SERIES2['tOUTally']) ? $filter1568SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1578YTD -->
            <input type="hidden" id="{{$event_id}}_1578_ats" value="{{(isset($filter1578YTD['tATSTally']) ? $filter1578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1578_ou" value="{{(isset($filter1578YTD['tOUTally']) ? $filter1578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1578_ats_2" value="{{(isset($filter1578YTD2['tATSTally']) ? $filter1578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1578_ou_2" value="{{(isset($filter1578YTD2['tOUTally']) ? $filter1578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1578_ats" value="{{(isset($filter1578SERIES['tATSTally']) ? $filter1578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1578_ou" value="{{(isset($filter1578SERIES['tOUTally']) ? $filter1578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1578_ats_2" value="{{(isset($filter1578SERIES2['tATSTally']) ? $filter1578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1578_ou_2" value="{{(isset($filter1578SERIES2['tOUTally']) ? $filter1578SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter1678YTD -->
            <input type="hidden" id="{{$event_id}}_1678_ats" value="{{(isset($filter1678YTD['tATSTally']) ? $filter1678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1678_ou" value="{{(isset($filter1678YTD['tOUTally']) ? $filter1678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1678_ats_2" value="{{(isset($filter1678YTD2['tATSTally']) ? $filter1678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1678_ou_2" value="{{(isset($filter1678YTD2['tOUTally']) ? $filter1678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1678_ats" value="{{(isset($filter1678SERIES['tATSTally']) ? $filter1678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1678_ou" value="{{(isset($filter1678SERIES['tOUTally']) ? $filter1678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1678_ats_2" value="{{(isset($filter1678SERIES2['tATSTally']) ? $filter1678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1678_ou_2" value="{{(isset($filter1678SERIES2['tOUTally']) ? $filter1678SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter2345YTD -->
            <input type="hidden" id="{{$event_id}}_2345_ats" value="{{$filter2345YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2345_ou" value="{{ $filter2345YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2345_ats_2" value="{{ $filter2345YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2345_ou_2" value="{{ $filter2345YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2345_ats" value="{{$filter2345SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2345_ou" value="{{$filter2345SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2345_ats_2" value="{{$filter2345SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2345_ou_2" value="{{$filter2345SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter2346YTD -->
            <input type="hidden" id="{{$event_id}}_2346_ats" value="{{$filter2346YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2346_ou" value="{{ $filter2346YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2346_ats_2" value="{{ $filter2346YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2346_ou_2" value="{{ $filter2346YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2346_ats" value="{{$filter2346SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2346_ou" value="{{$filter2346SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2346_ats_2" value="{{$filter2346SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2346_ou_2" value="{{$filter2346SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- filter2347YTD -->
            <input type="hidden" id="{{$event_id}}_2347_ats" value="{{$filter2347YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2347_ou" value="{{ $filter2347YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2347_ats_2" value="{{ $filter2347YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2347_ou_2" value="{{ $filter2347YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2347_ats" value="{{$filter2347SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2347_ou" value="{{$filter2347SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2347_ats_2" value="{{$filter2347SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2347_ou_2" value="{{$filter2347SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter2348YTD = (nul -->
            <input type="hidden" id="{{$event_id}}_2348_ats" value="{{(isset($filter2348YTD['tATSTally']) ? $filter2348YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2348_ou" value="{{(isset($filter2348YTD['tOUTally']) ? $filter2348YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2348_ats_2" value="{{(isset($filter2348YTD2['tATSTally']) ? $filter2348YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2348_ou_2" value="{{(isset($filter2348YTD2['tOUTally']) ? $filter2348YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2348_ats" value="{{(isset($filter2348SERIES['tATSTally']) ? $filter2348SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2348_ou" value="{{(isset($filter2348SERIES['tOUTally']) ? $filter2348SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2348_ats_2" value="{{(isset($filter2348SERIES2['tATSTally']) ? $filter2348SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2348_ou_2" value="{{(isset($filter2348SERIES2['tOUTally']) ? $filter2348SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter2356YTD = $pai -->
            <input type="hidden" id="{{$event_id}}_2356_ats" value="{{$filter2356YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2356_ou" value="{{ $filter2356YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2356_ats_2" value="{{ $filter2356YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2356_ou_2" value="{{ $filter2356YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2356_ats" value="{{$filter2356SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2356_ou" value="{{$filter2356SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2356_ats_2" value="{{$filter2356SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2356_ou_2" value="{{$filter2356SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter2357YTD -->
            <input type="hidden" id="{{$event_id}}_2357_ats" value="{{$filter2357YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2357_ou" value="{{ $filter2357YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2357_ats_2" value="{{ $filter2357YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2357_ou_2" value="{{ $filter2357YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2357_ats" value="{{$filter2357SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2357_ou" value="{{$filter2357SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2357_ats_2" value="{{$filter2357SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2357_ou_2" value="{{$filter2357SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter2358YTD -->
            <input type="hidden" id="{{$event_id}}_2358_ats" value="{{(isset($filter2358YTD['tATSTally']) ? $filter2358YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2358_ou" value="{{(isset($filter2358YTD['tOUTally']) ? $filter2358YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2358_ats_2" value="{{(isset($filter2358YTD2['tATSTally']) ? $filter2358YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2358_ou_2" value="{{(isset($filter2358YTD2['tOUTally']) ? $filter2358YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2358_ats" value="{{(isset($filter2358SERIES['tATSTally']) ? $filter2358SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2358_ou" value="{{(isset($filter2358SERIES['tOUTally']) ? $filter2358SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2358_ats_2" value="{{(isset($filter2358SERIES2['tATSTally']) ? $filter2358SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2358_ou_2" value="{{(isset($filter2358SERIES2['tOUTally']) ? $filter2358SERIES2['tOUTally'] : 'NONE')}}"> 

            <!-- $filter2367YTD -->
            <input type="hidden" id="{{$event_id}}_2367_ats" value="{{$filter2367YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2367_ou" value="{{ $filter2367YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2367_ats_2" value="{{ $filter2367YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2367_ou_2" value="{{ $filter2367YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2367_ats" value="{{$filter2367SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2367_ou" value="{{$filter2367SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2367_ats_2" value="{{$filter2367SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2367_ou_2" value="{{$filter2367SERIES2['tOUTally'] ?? 'NULL'}}"> 

            <!-- $filter2368YTD -->
            <input type="hidden" id="{{$event_id}}_2368_ats" value="{{(isset($filter2368YTD['tATSTally']) ? $filter2368YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2368_ou" value="{{(isset($filter2368YTD['tOUTally']) ? $filter2368YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2368_ats_2" value="{{(isset($filter2368YTD2['tATSTally']) ? $filter2368YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2368_ou_2" value="{{(isset($filter2368YTD2['tOUTally']) ? $filter2368YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2368_ats" value="{{(isset($filter2368SERIES['tATSTally']) ? $filter2368SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2368_ou" value="{{(isset($filter2368SERIES['tOUTally']) ? $filter2368SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2368_ats_2" value="{{(isset($filter2368SERIES2['tATSTally']) ? $filter2368SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2368_ou_2" value="{{(isset($filter2368SERIES2['tOUTally']) ? $filter2368SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter2378YTD -->
            <input type="hidden" id="{{$event_id}}_2378_ats" value="{{(isset($filter2378YTD['tATSTally']) ? $filter2378YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2378_ou" value="{{(isset($filter2378YTD['tOUTally']) ? $filter2378YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2378_ats_2" value="{{(isset($filter2378YTD2['tATSTally']) ? $filter2378YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2378_ou_2" value="{{(isset($filter2378YTD2['tOUTally']) ? $filter2378YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2378_ats" value="{{(isset($filter2378SERIES['tATSTally']) ? $filter2378SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2378_ou" value="{{(isset($filter2378SERIES['tOUTally']) ? $filter2378SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2378_ats_2" value="{{(isset($filter2378SERIES2['tATSTally']) ? $filter2378SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2378_ou_2" value="{{(isset($filter2378SERIES2['tOUTally']) ? $filter2378SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter2456YTD -->
            <input type="hidden" id="{{$event_id}}_2456_ats" value="{{$filter2456YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2456_ou" value="{{ $filter2456YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2456_ats_2" value="{{ $filter2456YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2456_ou_2" value="{{ $filter2456YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2456_ats" value="{{$filter2456SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2456_ou" value="{{$filter2456SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2456_ats_2" value="{{$filter2456SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2456_ou_2" value="{{$filter2456SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter2457YTD -->
            <input type="hidden" id="{{$event_id}}_2457_ats" value="{{$filter2457YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2457_ou" value="{{ $filter2457YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2457_ats_2" value="{{ $filter2457YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2457_ou_2" value="{{ $filter2457YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2457_ats" value="{{$filter2457SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2457_ou" value="{{$filter2457SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2457_ats_2" value="{{$filter2457SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2457_ou_2" value="{{$filter2457SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter2458YTD -->
            <input type="hidden" id="{{$event_id}}_2458_ats" value="{{(isset($filter2458YTD['tATSTally']) ? $filter2458YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2458_ou" value="{{(isset($filter2458YTD['tOUTally']) ? $filter2458YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2458_ats_2" value="{{(isset($filter2458YTD2['tATSTally']) ? $filter2458YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2458_ou_2" value="{{(isset($filter2458YTD2['tOUTally']) ? $filter2458YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2458_ats" value="{{(isset($filter2458SERIES['tATSTally']) ? $filter2458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2458_ou" value="{{(isset($filter2458SERIES['tOUTally']) ? $filter2458SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2458_ats_2" value="{{(isset($filter2458SERIES2['tATSTally']) ? $filter2458SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2458_ou_2" value="{{(isset($filter2458SERIES2['tOUTally']) ? $filter2458SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter2467YTD -->
            <input type="hidden" id="{{$event_id}}_2467_ats" value="{{$filter2467YTD['tATSTally'] ?? 'NULL'}}">   
            <input type="hidden" id="{{$event_id}}_2467_ou" value="{{ $filter2467YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2467_ats_2" value="{{ $filter2467YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2467_ou_2" value="{{ $filter2467YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2467_ats" value="{{$filter2467SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2467_ou" value="{{$filter2467SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2467_ats_2" value="{{$filter2467SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2467_ou_2" value="{{$filter2467SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter2468YTD -->
            <input type="hidden" id="{{$event_id}}_2468_ats" value="{{(isset($filter2468YTD['tATSTally']) ? $filter2468YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2468_ou" value="{{(isset($filter2468YTD['tOUTally']) ? $filter2468YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2468_ats_2" value="{{(isset($filter2468YTD2['tATSTally']) ? $filter2468YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2468_ou_2" value="{{(isset($filter2468YTD2['tOUTally']) ? $filter2468YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2468_ats" value="{{(isset($filter2468SERIES['tATSTally']) ? $filter2468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2468_ou" value="{{(isset($filter2468SERIES['tOUTally']) ? $filter2468SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2468_ats_2" value="{{(isset($filter2468SERIES2['tATSTally']) ? $filter2468SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2468_ou_2" value="{{(isset($filter2468SERIES2['tOUTally']) ? $filter2468SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter2478YTD -->
            <input type="hidden" id="{{$event_id}}_2478_ats" value="{{(isset($filter2478YTD['tATSTally']) ? $filter2478YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2478_ou" value="{{(isset($filter2478YTD['tOUTally']) ? $filter2478YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2478_ats_2" value="{{(isset($filter2478YTD2['tATSTally']) ? $filter2478YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2478_ou_2" value="{{(isset($filter2478YTD2['tOUTally']) ? $filter2478YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2478_ats" value="{{(isset($filter2478SERIES['tATSTally']) ? $filter2478SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2478_ou" value="{{(isset($filter2478SERIES['tOUTally']) ? $filter2478SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2478_ats_2" value="{{(isset($filter2478SERIES2['tATSTally']) ? $filter2478SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2478_ou_2" value="{{(isset($filter2478SERIES2['tOUTally']) ? $filter2478SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter2567YTD -->
            <input type="hidden" id="{{$event_id}}_2567_ats" value="{{$filter2567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2567_ou" value="{{ $filter2567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2567_ats_2" value="{{ $filter2567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_2567_ou_2" value="{{ $filter2567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2567_ats" value="{{$filter2567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2567_ou" value="{{$filter2567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2567_ats_2" value="{{$filter2567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_2567_ou_2" value="{{$filter2567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter2568YTD -->
            <input type="hidden" id="{{$event_id}}_2568_ats" value="{{(isset($filter2568YTD['tATSTally']) ? $filter2568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2568_ou" value="{{(isset($filter2568YTD['tOUTally']) ? $filter2568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2568_ats_2" value="{{(isset($filter2568YTD2['tOUTally']) ? $filter2568YTD2['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2568_ou_2" value="{{(isset($filter2568YTD2['tOUTally']) ? $filter2568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2568_ats" value="{{(isset($filter2568SERIES['tATSTally']) ? $filter2568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2568_ou" value="{{(isset($filter2568SERIES['tOUTally']) ? $filter2568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2568_ats_2" value="{{(isset($filter2568SERIES2['tATSTally']) ? $filter2568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2568_ou_2" value="{{(isset($filter2568SERIES2['tOUTally']) ? $filter2568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter2578YTD -->
            <input type="hidden" id="{{$event_id}}_2578_ats" value="{{(isset($filter2578YTD['tATSTally']) ? $filter2578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2578_ou" value="{{(isset($filter2578YTD['tOUTally']) ? $filter2578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2578_ats_2" value="{{(isset($filter2578YTD2['tATSTally']) ? $filter2578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2578_ou_2" value="{{(isset($filter2578YTD2['tOUTally']) ? $filter2578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2578_ats" value="{{(isset($filter2578SERIES['tATSTally']) ? $filter2578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2578_ou" value="{{(isset($filter2578SERIES['tOUTally']) ? $filter2578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2578_ats_2" value="{{(isset($filter2578SERIES2['tATSTally']) ? $filter2578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2578_ou_2" value="{{(isset($filter2578SERIES2['tOUTally']) ? $filter2578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter2678YTD -->
            <input type="hidden" id="{{$event_id}}_2678_ats" value="{{(isset($filter2678YTD['tATSTally']) ? $filter2678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2678_ou" value="{{(isset($filter2678YTD['tOUTally']) ? $filter2678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2678_ats_2" value="{{(isset($filter2678YTD2['tATSTally']) ? $filter2678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2678_ou_2" value="{{(isset($filter2678YTD2['tOUTally']) ? $filter2678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2678_ats" value="{{(isset($filter2678SERIES['tATSTally']) ? $filter2678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2678_ou" value="{{(isset($filter2678SERIES['tOUTally']) ? $filter2678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2678_ats_2" value="{{(isset($filter2678SERIES2['tATSTally']) ? $filter2678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2678_ou_2" value="{{(isset($filter2678SERIES2['tOUTally']) ? $filter2678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter3456YTD -->
            <input type="hidden" id="{{$event_id}}_3456_ats" value="{{$filter3456YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3456_ou" value="{{ $filter3456YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3456_ats_2" value="{{ $filter3456YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3456_ou_2" value="{{ $filter3456YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3456_ats" value="{{$filter3456SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3456_ou" value="{{$filter3456SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3456_ats_2" value="{{$filter3456SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3456_ou_2" value="{{$filter3456SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter3457YTD -->
            <input type="hidden" id="{{$event_id}}_3457_ats" value="{{$filter3457YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3457_ou" value="{{ $filter3457YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3457_ats_2" value="{{ $filter3457YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3457_ou_2" value="{{ $filter3457YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3457_ats" value="{{$filter3457SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3457_ou" value="{{$filter3457SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3457_ats_2" value="{{$filter3457SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3457_ou_2" value="{{$filter3457SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter3458YTD -->
            <input type="hidden" id="{{$event_id}}_3458_ats" value="{{(isset($filter3458YTD['tATSTally']) ? $filter3458YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3458_ou" value="{{(isset($filter3458YTD['tOUTally']) ? $filter3458YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3458_ats_2" value="{{(isset($filter3458YTD2['tATSTally']) ? $filter3458YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3458_ou_2" value="{{(isset($filter3458YTD2['tOUTally']) ? $filter3458YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3458_ats" value="{{(isset($filter3458SERIES['tATSTally']) ? $filter3458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3458_ou" value="{{(isset($filter3458SERIES['tOUTally']) ? $filter3458SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3458_ats_2" value="{{(isset($filter3458SERIES['tATSTally']) ? $filter3458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3458_ou_2" value="{{(isset($filter3458SERIES['tOUTally']) ? $filter3458SERIES['tOUTally'] : 'NONE')}}">

            <!-- $filter3467YTD -->
            <input type="hidden" id="{{$event_id}}_3467_ats" value="{{$filter3467YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3467_ou" value="{{ $filter3467YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3467_ats_2" value="{{ $filter3467YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3467_ou_2" value="{{ $filter3467YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3467_ats" value="{{$filter3467SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3467_ou" value="{{$filter3467SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3467_ats_2" value="{{$filter3467SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3467_ou_2" value="{{$filter3467SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter3468YTD -->
            <input type="hidden" id="{{$event_id}}_3468_ats" value="{{(isset($filter3468YTD['tATSTally']) ? $filter3468YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3468_ou" value="{{(isset($filter3468YTD['tOUTally']) ? $filter3468YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3468_ats_2" value="{{(isset($filter3468YTD2['tATSTally']) ? $filter3468YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3468_ou_2" value="{{(isset($filter3468YTD2['tOUTally']) ? $filter3468YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3468_ats" value="{{(isset($filter3468SERIES['tATSTally']) ? $filter3468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3468_ou" value="{{(isset($filter3468SERIES['tOUTally']) ? $filter3468SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3468_ats_2" value="{{(isset($filter3468SERIES2['tATSTally']) ? $filter3468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3468_ou_2" value="{{(isset($filter3468SERIES2['tOUTally']) ? $filter3468SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter3478YTD -->
            <input type="hidden" id="{{$event_id}}_3478_ats" value="{{(isset($filter3478YTD['tATSTally']) ? $filter3478YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3478_ou" value="{{(isset($filter3478YTD['tOUTally']) ? $filter3478YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3478_ats_2" value="{{(isset($filter3478YTD2['tATSTally']) ? $filter3478YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3478_ou_2" value="{{(isset($filter3478YTD2['tOUTally']) ? $filter3478YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3478_ats" value="{{(isset($filter3478SERIES['tATSTally']) ? $filter3478SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3478_ou" value="{{(isset($filter3478SERIES['tOUTally']) ? $filter3478SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3478_ats_2" value="{{(isset($filter3478SERIES2['tATSTally']) ? $filter3478SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3478_ou_2" value="{{(isset($filter3478SERIES2['tOUTally']) ? $filter3478SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter3567YTD -->
            <input type="hidden" id="{{$event_id}}_3567_ats" value="{{$filter3567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3567_ou" value="{{ $filter3567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3567_ats_2" value="{{ $filter3567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_3567_ou_2" value="{{ $filter3567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3567_ats" value="{{$filter3567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3567_ou" value="{{$filter3567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3567_ats_2" value="{{$filter3567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_3567_ou_2" value="{{$filter3567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter3568YTD -->
            <input type="hidden" id="{{$event_id}}_3568_ats" value="{{(isset($filter3568YTD['tATSTally']) ? $filter3568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3568_ou" value="{{(isset($filter3568YTD['tOUTally']) ? $filter3568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3568_ats_2" value="{{(isset($filter3568YTD2['tATSTally']) ? $filter3568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3568_ou_2" value="{{(isset($filter3568YTD2['tOUTally']) ? $filter3568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3568_ats" value="{{(isset($filter3568SERIES['tATSTally']) ? $filter3568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3568_ou" value="{{(isset($filter3568SERIES['tOUTally']) ? $filter3568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3568_ats_2" value="{{(isset($filter3568SERIES2['tATSTally']) ? $filter3568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3568_ou_2" value="{{(isset($filter3568SERIES2['tOUTally']) ? $filter3568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter3578YTD -->
            <input type="hidden" id="{{$event_id}}_3578_ats" value="{{(isset($filter3578YTD['tATSTally']) ? $filter3578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3578_ou" value="{{(isset($filter3578YTD['tOUTally']) ? $filter3578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3578_ats_2" value="{{(isset($filter3578YTD2['tATSTally']) ? $filter3578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3578_ou_2" value="{{(isset($filter3578YTD2['tOUTally']) ? $filter3578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3578_ats" value="{{(isset($filter3578SERIES['tATSTally']) ? $filter3578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3578_ou" value="{{(isset($filter3578SERIES['tOUTally']) ? $filter3578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3578_ats_2" value="{{(isset($filter3578SERIES2['tATSTally']) ? $filter3578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3578_ou_2" value="{{(isset($filter3578SERIES2['tOUTally']) ? $filter3578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter3678YTD -->
            <input type="hidden" id="{{$event_id}}_3678_ats" value="{{(isset($filter3678YTD['tATSTally']) ? $filter3678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3678_ou" value="{{(isset($filter3678YTD['tOUTally']) ? $filter3678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3678_ats_2" value="{{(isset($filter3678YTD2['tATSTally']) ? $filter3678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_3678_ou_2" value="{{(isset($filter3678YTD2['tOUTally']) ? $filter3678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_3678_ats" value="{{(isset($filter3678SERIES['tATSTally']) ? $filter3678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3678_ou" value="{{(isset($filter3678SERIES['tOUTally']) ? $filter3678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3678_ats_2" value="{{(isset($filter3678SERIES2['tATSTally']) ? $filter3678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_3678_ou_2" value="{{(isset($filter3678SERIES2['tOUTally']) ? $filter3678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter4567YTD -->
            <input type="hidden" id="{{$event_id}}_4567_ats" value="{{$filter4567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_4567_ou" value="{{ $filter4567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_4567_ats_2" value="{{ $filter4567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_4567_ou_2" value="{{ $filter4567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_4567_ats" value="{{$filter4567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_4567_ou" value="{{$filter4567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_4567_ats_2" value="{{$filter4567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_4567_ou_2" value="{{$filter4567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter4568YTD -->
            <input type="hidden" id="{{$event_id}}_4568_ats" value="{{(isset($filter4568YTD['tATSTally']) ? $filter4568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4568_ou" value="{{(isset($filter4568YTD['tOUTally']) ? $filter4568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4568_ats_2" value="{{(isset($filter4568YTD2['tATSTally']) ? $filter4568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4568_ou_2" value="{{(isset($filter4568YTD2['tOUTally']) ? $filter4568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_4568_ats" value="{{(isset($filter4568SERIES['tATSTally']) ? $filter4568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4568_ou" value="{{(isset($filter4568SERIES['tOUTally']) ? $filter4568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4568_ats_2" value="{{(isset($filter4568SERIES2['tATSTally']) ? $filter4568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4568_ou_2" value="{{(isset($filter4568SERIES2['tOUTally']) ? $filter4568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter4578YTD -->
            <input type="hidden" id="{{$event_id}}_4578_ats" value="{{(isset($filter4578YTD['tATSTally']) ? $filter4578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4578_ou" value="{{(isset($filter4578YTD['tOUTally']) ? $filter4578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4578_ats_2" value="{{(isset($filter4578YTD2['tATSTally']) ? $filter4578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4578_ou_2" value="{{(isset($filter4578YTD2['tOUTally']) ? $filter4578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_4578_ats" value="{{(isset($filter4578SERIES['tATSTally']) ? $filter4578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4578_ou" value="{{(isset($filter4578SERIES['tOUTally']) ? $filter4578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4578_ats_2" value="{{(isset($filter4578SERIES2['tATSTally']) ? $filter4578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4578_ou_2" value="{{(isset($filter4578SERIES2['tOUTally']) ? $filter4578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter4678YTD -->
            <input type="hidden" id="{{$event_id}}_4678_ats" value="{{(isset($filter4678YTD['tATSTally']) ? $filter4678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4678_ou" value="{{(isset($filter4678YTD['tOUTally']) ? $filter4678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4678_ats_2" value="{{(isset($filter4678YTD2['tATSTally']) ? $filter4678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_4678_ou_2" value="{{(isset($filter4678YTD2['tOUTally']) ? $filter4678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_4678_ats" value="{{(isset($filter4678SERIES['tATSTally']) ? $filter4678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4678_ou" value="{{(isset($filter4678SERIES['tOUTally']) ? $filter4678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4678_ats_2" value="{{(isset($filter4678SERIES2['tATSTally']) ? $filter4678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_4678_ou_2" value="{{(isset($filter4678SERIES2['tOUTally']) ? $filter4678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter5678YTD -->
            <input type="hidden" id="{{$event_id}}_5678_ats" value="{{(isset($filter5678YTD['tATSTally']) ? $filter5678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_5678_ou" value="{{(isset($filter5678YTD['tOUTally']) ? $filter5678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_5678_ats_2" value="{{(isset( $filter5678YTD2['tATSTally']) ?  $filter5678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_5678_ou_2" value="{{(isset($filter5678YTD2['tOUTally']) ? $filter5678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_5678_ats" value="{{(isset($filter5678SERIES['tATSTally']) ? $filter5678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_5678_ou" value="{{(isset($filter5678SERIES['tOUTally']) ? $filter5678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_5678_ats_2" value="{{(isset($filter5678SERIES2['tATSTally']) ? $filter5678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_5678_ou_2" value="{{(isset($filter5678SERIES2['tOUTally']) ? $filter5678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter5YTD -->
            <input type="hidden" id="{{$event_id}}_5_ats" value="{{$filter5YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_5_ou" value="{{ $filter5YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_5_ats_2" value="{{ $filter5YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_5_ou_2" value="{{ $filter5YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_5_ats" value="{{$filter5SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_5_ou" value="{{$filter5SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_5_ats_2" value="{{$filter5SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_5_ou_2" value="{{$filter5SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12345YTD -->
            <input type="hidden" id="{{$event_id}}_12345_ats" value="{{$filter12345YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12345_ou" value="{{ $filter12345YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12345_ats_2" value="{{ $filter12345YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12345_ou_2" value="{{ $filter12345YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12345_ats" value="{{$filter12345SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12345_ou" value="{{$filter12345SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12345_ats_2" value="{{$filter12345SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12345_ou_2" value="{{$filter12345SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12346YTD -->
            <input type="hidden" id="{{$event_id}}_12346_ats" value="{{$filter12346YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12346_ou" value="{{ $filter12346YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12346_ats_2" value="{{ $filter12346YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12346_ou_2" value="{{ $filter12346YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12346_ats" value="{{$filter12346SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12346_ou" value="{{$filter12346SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12346_ats_2" value="{{$filter12346SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12346_ou_2" value="{{$filter12346SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12347YTD -->
            <input type="hidden" id="{{$event_id}}_12347_ats" value="{{$filter12347YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12347_ou" value="{{ $filter12347YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12347_ats_2" value="{{ $filter12347YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12347_ou_2" value="{{ $filter12347YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12347_ats" value="{{$filter12347SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12347_ou" value="{{$filter12347SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12347_ats_2" value="{{$filter12347SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12347_ou_2" value="{{$filter12347SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12348YTD -->
            <input type="hidden" id="{{$event_id}}_12348_ats" value="{{(isset($filter12348YTD['tATSTally']) ? $filter12348YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12348_ou" value="{{(isset($filter12348YTD['tOUTally']) ? $filter12348YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12348_ats_2" value="{{(isset($filter12348YTD2['tATSTally']) ? $filter12348YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12348_ou_2" value="{{(isset($filter12348YTD2['tOUTally']) ? $filter12348YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12348_ats" value="{{(isset($filter12348SERIES['tATSTally']) ? $filter12348SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12348_ou" value="{{(isset($filter12348SERIES['tOUTally']) ? $filter12348SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12348_ats_2" value="{{(isset($filter12348SERIES2['tATSTally']) ? $filter12348SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12348_ou_2" value="{{(isset($filter12348SERIES2['tOUTally']) ? $filter12348SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12356YTD -->
            <input type="hidden" id="{{$event_id}}_12356_ats" value="{{$filter12356YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12356_ou" value="{{ $filter12356YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12356_ats_2" value="{{ $filter12356YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12356_ou_2" value="{{ $filter12356YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12356_ats" value="{{$filter12356SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12356_ou" value="{{$filter12356SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12356_ats_2" value="{{$filter12356SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12356_ou_2" value="{{$filter12356SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12357YTD -->
            <input type="hidden" id="{{$event_id}}_12357_ats" value="{{$filter12357YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12357_ou" value="{{ $filter12357YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12357_ats_2" value="{{ $filter12357YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12357_ou_2" value="{{ $filter12357YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12357_ats" value="{{$filter12357SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12357_ou" value="{{$filter12357SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12357_ats_2" value="{{$filter12357SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12357_ou_2" value="{{$filter12357SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12358YTD -->
            <input type="hidden" id="{{$event_id}}_12358_ats" value="{{(isset($filter12358YTD['tATSTally']) ? $filter12358YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12358_ou" value="{{(isset($filter12358YTD['tOUTally']) ? $filter12358YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12358_ats_2" value="{{(isset( $filter12358YTD2['tATSTally']) ?  $filter12358YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12358_ou_2" value="{{(isset($filter12358YTD2['tOUTally']) ? $filter12358YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12358_ats" value="{{(isset($filter12358SERIES['tATSTally']) ? $filter12358SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12358_ou" value="{{(isset($filter12358SERIES['tOUTally']) ? $filter12358SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12358_ats_2" value="{{(isset($filter12358SERIES2['tATSTally']) ? $filter12358SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12358_ou_2" value="{{(isset($filter12358SERIES2['tOUTally']) ? $filter12358SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12367YTD -->
            <input type="hidden" id="{{$event_id}}_12367_ats" value="{{$filter12367YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12367_ou" value="{{ $filter12367YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12367_ats_2" value="{{ $filter12367YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12367_ou_2" value="{{ $filter12367YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12367_ats" value="{{$filter12367SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12367_ou" value="{{$filter12367SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12367_ats_2" value="{{$filter12367SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12367_ou_2" value="{{$filter12367SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12368YTD -->
            <input type="hidden" id="{{$event_id}}_12368_ats" value="{{(isset($filter12368YTD['tATSTally']) ? $filter12368YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12368_ou" value="{{(isset($filter12368YTD['tOUTally']) ? $filter12368YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12368_ats_2" value="{{(isset($filter12368YTD2['tATSTally']) ? $filter12368YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12368_ou_2" value="{{(isset($filter12368YTD2['tOUTally']) ? $filter12368YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12368_ats" value="{{(isset($filter12368SERIES['tATSTally']) ? $filter12368SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12368_ou" value="{{(isset($filter12368SERIES['tOUTally']) ? $filter12368SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12368_ats_2" value="{{(isset($filter12368SERIES2['tATSTally']) ? $filter12368SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12368_ou_2" value="{{(isset($filter12368SERIES2['tOUTally']) ? $filter12368SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12378YTD -->
            <input type="hidden" id="{{$event_id}}_12378_ats" value="{{(isset($filter12378YTD['tATSTally']) ? $filter12378YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12378_ou" value="{{(isset($filter12378YTD['tOUTally']) ? $filter12378YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12378_ats_2" value="{{(isset($filter12378YTD2['tATSTally']) ? $filter12378YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12378_ou_2" value="{{(isset($filter12378YTD2['tOUTally']) ? $filter12378YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12378_ats" value="{{(isset($filter12378SERIES['tATSTally']) ? $filter12378SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12378_ou" value="{{(isset($filter12378SERIES['tOUTally']) ? $filter12378SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12378_ats_2" value="{{(isset($filter12378SERIES2['tATSTally']) ? $filter12378SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12378_ou_2" value="{{(isset($filter12378SERIES2['tOUTally']) ? $filter12378SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12456YTD -->
            <input type="hidden" id="{{$event_id}}_12456_ats" value="{{$filter12456YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12456_ou" value="{{ $filter12456YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12456_ats_2" value="{{ $filter12456YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12456_ou_2" value="{{ $filter12456YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12456_ats" value="{{$filter12456SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12456_ou" value="{{$filter12456SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12456_ats_2" value="{{$filter12456SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12456_ou_2" value="{{$filter12456SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12457YTD -->
            <input type="hidden" id="{{$event_id}}_12457_ats" value="{{$filter12457YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12457_ou" value="{{ $filter12457YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12457_ats_2" value="{{ $filter12457YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12457_ou_2" value="{{ $filter12457YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12457_ats" value="{{$filter12457SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12457_ou" value="{{$filter12457SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12457_ats_2" value="{{$filter12457SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12457_ou_2" value="{{$filter12457SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12458YTD -->
            <input type="hidden" id="{{$event_id}}_12458_ats" value="{{(isset($filter12458YTD['tATSTally']) ? $filter12458YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12458_ou" value="{{(isset($filter12458YTD['tOUTally']) ? $filter12458YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12458_ats_2" value="{{(isset($filter12458YTD2['tATSTally']) ? $filter12458YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12458_ou_2" value="{{(isset($filter12458YTD2['tOUTally']) ? $filter12458YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12458_ats" value="{{(isset($filter12458SERIES['tATSTally']) ? $filter12458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12458_ou" value="{{(isset($filter12458SERIES['tOUTally']) ? $filter12458SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12458_ats_2" value="{{(isset($filter12458SERIES2['tATSTally']) ? $filter12458SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12458_ou_2" value="{{(isset($filter12458SERIES2['tOUTally']) ? $filter12458SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12467YTD -->
            <input type="hidden" id="{{$event_id}}_12467_ats" value="{{$filter12467YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12467_ou" value="{{ $filter12467YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12467_ats_2" value="{{ $filter12467YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12467_ou_2" value="{{ $filter12467YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12467_ats" value="{{$filter12467SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12467_ou" value="{{$filter12467SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12467_ats_2" value="{{$filter12467SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12467_ou_2" value="{{$filter12467SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12468YTD -->
            <input type="hidden" id="{{$event_id}}_12468_ats" value="{{(isset($filter12468YTD['tATSTally']) ? $filter12468YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12468_ou" value="{{(isset($filter12468YTD['tOUTally']) ? $filter12468YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12468_ats_2" value="{{(isset($filter12468YTD2['tATSTally']) ? $filter12468YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12468_ou_2" value="{{(isset( $filter12468YTD2['tOUTally']) ?  $filter12468YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12468_ats" value="{{(isset($filter12468SERIES['tATSTally']) ? $filter12468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12468_ou" value="{{(isset($filter12468SERIES['tOUTally']) ? $filter12468SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12468_ats_2" value="{{(isset($filter12468SERIES2['tATSTally']) ? $filter12468SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12468_ou_2" value="{{(isset($filter12468SERIES2['tOUTally']) ? $filter12468SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12478YTD -->
            <input type="hidden" id="{{$event_id}}_12478_ats" value="{{(isset($filter12478YTD['tATSTally']) ? $filter12478YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12478_ou" value="{{(isset($filter12478YTD['tOUTally']) ? $filter12478YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12478_ats_2" value="{{(isset($filter12478YTD2['tATSTally']) ? $filter12478YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12478_ou_2" value="{{(isset($filter12478YTD2['tOUTally']) ? $filter12478YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12478_ats" value="{{(isset($filter12478SERIES['tATSTally']) ? $filter12478SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12478_ou" value="{{(isset($filter12478SERIES['tOUTally']) ? $filter12478SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12478_ats_2" value="{{(isset($filter12478SERIES2['tATSTally']) ? $filter12478SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12478_ou_2" value="{{(isset($filter12478SERIES2['tOUTally']) ? $filter12478SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12567YTD -->
            <input type="hidden" id="{{$event_id}}_12567_ats" value="{{$filter12567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12567_ou" value="{{ $filter12567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12567_ats_2" value="{{ $filter12567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_12567_ou_2" value="{{ $filter12567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12567_ats" value="{{$filter12567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12567_ou" value="{{$filter12567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12567_ats_2" value="{{$filter12567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_12567_ou_2" value="{{$filter12567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter12568YTD -->
            <input type="hidden" id="{{$event_id}}_12568_ats" value="{{(isset($filter12568YTD['tATSTally']) ? $filter12568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12568_ou" value="{{(isset($filter12568YTD['tOUTally']) ? $filter12568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12568_ats_2" value="{{(isset($filter12568YTD2['tATSTally']) ? $filter12568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12568_ou_2" value="{{(isset($filter12568YTD2['tOUTally']) ? $filter12568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12568_ats" value="{{(isset($filter12568SERIES['tATSTally']) ? $filter12568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12568_ou" value="{{(isset($filter12568SERIES['tOUTally']) ? $filter12568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12568_ats_2" value="{{(isset($filter12568SERIES2['tATSTally']) ? $filter12568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12568_ou_2" value="{{(isset($filter12568SERIES2['tOUTally']) ? $filter12568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12578YTD -->
            <input type="hidden" id="{{$event_id}}_12578_ats" value="{{(isset($filter12578YTD['tATSTally']) ? $filter12578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12578_ou" value="{{(isset($filter12578YTD['tOUTally']) ? $filter12578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12578_ats_2" value="{{(isset($filter12578YTD2['tATSTally']) ? $filter12578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12578_ou_2" value="{{(isset($filter12578YTD2['tOUTally']) ? $filter12578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12578_ats" value="{{(isset($filter12578SERIES['tATSTally']) ? $filter12578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12578_ou" value="{{(isset($filter12578SERIES['tOUTally']) ? $filter12578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12578_ats_2" value="{{(isset($filter12578SERIES2['tATSTally']) ? $filter12578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12578_ou_2" value="{{(isset($filter12578SERIES2['tOUTally']) ? $filter12578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter12678YTD -->
            <input type="hidden" id="{{$event_id}}_12678_ats" value="{{(isset($filter12678YTD['tATSTally']) ? $filter12678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12678_ou" value="{{(isset($filter12678YTD['tOUTally']) ? $filter12678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12678_ats_2" value="{{(isset($filter12678YTD2['tATSTally']) ? $filter12678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12678_ou_2" value="{{(isset($filter12678YTD2['tOUTally']) ? $filter12678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12678_ats" value="{{(isset($filter12678SERIES['tATSTally']) ? $filter12678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12678_ou" value="{{(isset($filter12678SERIES['tOUTally']) ? $filter12678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12678_ats_2" value="{{(isset($filter12678SERIES2['tATSTally']) ? $filter12678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12678_ou_2" value="{{(isset($filter12678SERIES2['tOUTally']) ? $filter12678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter13456YTD -->
            <input type="hidden" id="{{$event_id}}_13456_ats" value="{{$filter13456YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13456_ou" value="{{ $filter13456YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13456_ats_2" value="{{ $filter13456YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13456_ou_2" value="{{ $filter13456YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13456_ats" value="{{$filter13456SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13456_ou" value="{{$filter13456SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13456_ats_2" value="{{$filter13456SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13456_ou_2" value="{{$filter13456SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter13457YTD -->
            <input type="hidden" id="{{$event_id}}_13457_ats" value="{{$filter13457YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13457_ou" value="{{ $filter13457YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13457_ats_2" value="{{ $filter13457YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13457_ou_2" value="{{ $filter13457YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13457_ats" value="{{$filter13457SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13457_ou" value="{{$filter13457SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13457_ats_2" value="{{$filter13457SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13457_ou_2" value="{{$filter13457SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter13458YTD -->
            <input type="hidden" id="{{$event_id}}_13458_ats" value="{{(isset($filter13458YTD['tATSTally']) ? $filter13458YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13458_ou" value="{{(isset($filter13458YTD['tOUTally']) ? $filter13458YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13458_ats_2" value="{{(isset( $filter13458YTD2['tATSTally']) ?  $filter13458YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13458_ou_2" value="{{(isset($filter13458YTD2['tOUTally']) ? $filter13458YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13458_ats" value="{{(isset($filter13458SERIES['tATSTally']) ? $filter13458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13458_ou" value="{{(isset($filter13458SERIES['tOUTally']) ? $filter13458SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13458_ats_2" value="{{(isset($filter13458SERIES2['tATSTally']) ? $filter13458SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13458_ou_2" value="{{(isset($filter13458SERIES2['tOUTally']) ? $filter13458SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter13467YTD -->
            <input type="hidden" id="{{$event_id}}_13467_ats" value="{{$filter13467YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13467_ou" value="{{ $filter13467YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13467_ats_2" value="{{ $filter13467YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13467_ou_2" value="{{ $filter13467YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13467_ats" value="{{$filter13467SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13467_ou" value="{{$filter13467SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13467_ats_2" value="{{$filter13467SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13467_ou_2" value="{{$filter13467SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter13468YTD -->
            <input type="hidden" id="{{$event_id}}_13468_ats" value="{{(isset($filter13468YTD['tATSTally']) ? $filter13468YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13468_ou" value="{{(isset($filter13468YTD['tOUTally']) ? $filter13468YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13468_ats_2" value="{{(isset($filter13468YTD2['tATSTally']) ? $filter13468YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13468_ou_2" value="{{(isset($filter13468YTD2['tOUTally']) ? $filter13468YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13468_ats" value="{{(isset($filter13468SERIES['tATSTally']) ? $filter13468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13468_ou" value="{{(isset($filter13468SERIES['tOUTally']) ? $filter13468SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13468_ats_2" value="{{(isset($filter13468SERIES2['tATSTally']) ? $filter13468SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13468_ou_2" value="{{(isset($filter13468SERIES2['tOUTally']) ? $filter13468SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter13478YTD -->
            <input type="hidden" id="{{$event_id}}_13478_ats" value="{{(isset($filter13478YTD['tATSTally']) ? $filter13478YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13478_ou" value="{{(isset($filter13478YTD['tOUTally']) ? $filter13478YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13478_ats_2" value="{{(isset($filter13478YTD2['tATSTally']) ? $filter13478YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13478_ou_2" value="{{(isset($filter13478YTD2['tOUTally']) ? $filter13478YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13478_ats" value="{{(isset($filter13478SERIES['tATSTally']) ? $filter13478SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13478_ou" value="{{(isset($filter13478SERIES['tOUTally']) ? $filter13478SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13478_ats_2" value="{{(isset($filter13478SERIES2['tATSTally']) ? $filter13478SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13478_ou_2" value="{{(isset($filter13478SERIES2['tOUTally']) ? $filter13478SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter13567YTD -->
            <input type="hidden" id="{{$event_id}}_13567_ats" value="{{$filter13567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13567_ou" value="{{ $filter13567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13567_ats_2" value="{{ $filter13567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_13567_ou_2" value="{{ $filter13567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13567_ats" value="{{$filter13567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13567_ou" value="{{$filter13567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13567_ats_2" value="{{$filter13567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_13567_ou_2" value="{{$filter13567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter13568YTD -->
            <input type="hidden" id="{{$event_id}}_13568_ats" value="{{(isset($filter13568YTD['tATSTally']) ? $filter13568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13568_ou" value="{{(isset($filter13568YTD['tOUTally']) ? $filter13568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13568_ats_2" value="{{(isset($filter13568YTD2['tATSTally']) ? $filter13568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13568_ou_2" value="{{(isset( $filter13568YTD2['tOUTally']) ?  $filter13568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13568_ats" value="{{(isset($filter13568SERIES['tATSTally']) ? $filter13568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13568_ou" value="{{(isset($filter13568SERIES['tOUTally']) ? $filter13568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13568_ats_2" value="{{(isset($filter13568SERIES2['tATSTally']) ? $filter13568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13568_ou_2" value="{{(isset($filter13568SERIES2['tOUTally']) ? $filter13568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter13578YTD -->
            <input type="hidden" id="{{$event_id}}_13578_ats" value="{{(isset($filter13578YTD['tATSTally']) ? $filter13578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13578_ou" value="{{(isset($filter13578YTD['tOUTally']) ? $filter13578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13578_ats_2" value="{{(isset($filter13578YTD2['tATSTally']) ? $filter13578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13578_ou_2" value="{{(isset($filter13578YTD2['tOUTally']) ? $filter13578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13578_ats" value="{{(isset($filter13578SERIES['tATSTally']) ? $filter13578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13578_ou" value="{{(isset($filter13578SERIES['tOUTally']) ? $filter13578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13578_ats_2" value="{{(isset($filter13578SERIES2['tATSTally']) ? $filter13578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13578_ou_2" value="{{(isset($filter13578SERIES2['tOUTally']) ? $filter13578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter13678YTD -->
            <input type="hidden" id="{{$event_id}}_13678_ats" value="{{(isset($filter13678YTD['tATSTally']) ? $filter13678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13678_ou" value="{{(isset($filter13678YTD['tOUTally']) ? $filter13678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13678_ats_2" value="{{(isset($filter13678YTD2['tATSTally']) ? $filter13678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_13678_ou_2" value="{{(isset($filter13678YTD2['tOUTally']) ? $filter13678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_13678_ats" value="{{(isset($filter13678SERIES['tATSTally']) ? $filter13678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13678_ou" value="{{(isset($filter13678SERIES['tOUTally']) ? $filter13678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13678_ats_2" value="{{(isset($filter13678SERIES2['tATSTally']) ? $filter13678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_13678_ou_2" value="{{(isset($filter13678SERIES2['tOUTally']) ? $filter13678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter14567YTD -->
            <input type="hidden" id="{{$event_id}}_14567_ats" value="{{$filter14567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_14567_ou" value="{{ $filter14567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_14567_ats_2" value="{{ $filter14567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_14567_ou_2" value="{{ $filter14567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_14567_ats" value="{{$filter14567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_14567_ou" value="{{$filter14567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_14567_ats_2" value="{{$filter14567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_14567_ou_2" value="{{$filter14567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter14568YTD -->
            <input type="hidden" id="{{$event_id}}_14568_ats" value="{{(isset($filter14568YTD['tATSTally']) ? $filter14568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14568_ou" value="{{(isset($filter14568YTD['tOUTally']) ? $filter14568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14568_ats_2" value="{{(isset($filter14568YTD2['tATSTally']) ? $filter14568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14568_ou_2" value="{{(isset($filter14568YTD2['tOUTally']) ? $filter14568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_14568_ats" value="{{(isset($filter14568SERIES['tATSTally']) ? $filter14568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14568_ou" value="{{(isset($filter14568SERIES['tOUTally']) ? $filter14568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14568_ats_2" value="{{(isset($filter14568SERIES2['tATSTally']) ? $filter14568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14568_ou_2" value="{{(isset($filter14568SERIES2['tOUTally']) ? $filter14568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter14578YTD -->
            <input type="hidden" id="{{$event_id}}_14578_ats" value="{{(isset($filter14578YTD['tATSTally']) ? $filter14578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14578_ou" value="{{(isset($filter14578YTD['tOUTally']) ? $filter14578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14578_ats_2" value="{{(isset($filter14578YTD2['tATSTally']) ? $filter14578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14578_ou_2" value="{{(isset( $filter14578YTD2['tOUTally']) ?  $filter14578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_14578_ats" value="{{(isset($filter14578SERIES['tATSTally']) ? $filter14578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14578_ou" value="{{(isset($filter14578SERIES['tOUTally']) ? $filter14578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14578_ats_2" value="{{(isset($filter14578SERIES2['tATSTally']) ? $filter14578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14578_ou_2" value="{{(isset($filter14578SERIES2['tOUTally']) ? $filter14578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter14678YTD -->
            <input type="hidden" id="{{$event_id}}_14678_ats" value="{{(isset($filter14678YTD['tATSTally']) ? $filter14678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14678_ou" value="{{(isset($filter14678YTD['tOUTally']) ? $filter14678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14678_ats_2" value="{{(isset($filter14678YTD2['tATSTally']) ? $filter14678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_14678_ou_2" value="{{(isset($filter14678YTD2['tOUTally']) ? $filter14678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_14678_ats" value="{{(isset($filter14678SERIES['tATSTally']) ? $filter14678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14678_ou" value="{{(isset($filter14678SERIES['tOUTally']) ? $filter14678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14678_ats_2" value="{{(isset($filter14678SERIES2['tATSTally']) ? $filter14678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_14678_ou_2" value="{{(isset($filter14678SERIES2['tOUTally']) ? $filter14678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter15678YTD -->
            <input type="hidden" id="{{$event_id}}_15678_ats" value="{{(isset($filter15678YTD['tATSTally']) ? $filter15678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_15678_ou" value="{{(isset($filter15678YTD['tOUTally']) ? $filter15678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_15678_ats_2" value="{{(isset($filter15678YTD2['tATSTally']) ? $filter15678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_15678_ou_2" value="{{(isset($filter15678YTD2['tOUTally']) ? $filter15678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_15678_ats" value="{{(isset($filter15678SERIES['tATSTally']) ? $filter15678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_15678_ou" value="{{(isset($filter15678SERIES['tOUTally']) ? $filter15678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_15678_ats_2" value="{{(isset($filter15678SERIES2['tATSTally']) ? $filter15678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_15678_ou_2" value="{{(isset($filter15678SERIES2['tOUTally']) ? $filter15678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter23456YTD -->
            <input type="hidden" id="{{$event_id}}_23456_ats" value="{{$filter23456YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23456_ou" value="{{ $filter23456YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23456_ats_2" value="{{ $filter23456YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23456_ou_2" value="{{ $filter23456YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23456_ats" value="{{$filter23456SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23456_ou" value="{{$filter23456SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23456_ats_2" value="{{$filter23456SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23456_ou_2" value="{{$filter23456SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter23457YTD -->
            <input type="hidden" id="{{$event_id}}_23457_ats" value="{{$filter23457YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23457_ou" value="{{ $filter23457YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23457_ats_2" value="{{ $filter23457YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23457_ou_2" value="{{ $filter23457YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23457_ats" value="{{$filter23457SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23457_ou" value="{{$filter23457SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23457_ats_2" value="{{$filter23457SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23457_ou_2" value="{{$filter23457SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter23458YTD -->
            <input type="hidden" id="{{$event_id}}_23458_ats" value="{{(isset($filter23458YTD['tATSTally']) ? $filter23458YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23458_ou" value="{{(isset($filter23458YTD['tOUTally']) ? $filter23458YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23458_ats_2" value="{{(isset($filter23458YTD2['tATSTally']) ? $filter23458YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23458_ou_2" value="{{(isset($filter23458YTD2['tOUTally']) ? $filter23458YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23458_ats" value="{{(isset($filter23458SERIES['tATSTally']) ? $filter23458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23458_ou" value="{{(isset($filter23458SERIES['tOUTally']) ? $filter23458SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23458_ats_2" value="{{(isset($filter23458SERIES2['tATSTally']) ? $filter23458SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23458_ou_2" value="{{(isset($filter23458SERIES2['tOUTally']) ? $filter23458SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter23467YTD -->
            <input type="hidden" id="{{$event_id}}_23467_ats" value="{{$filter23467YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23467_ou" value="{{ $filter23467YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23467_ats_2" value="{{ $filter23467YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23467_ou_2" value="{{ $filter23467YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23467_ats" value="{{$filter23467SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23467_ou" value="{{$filter23467SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23467_ats_2" value="{{$filter23467SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23467_ou_2" value="{{$filter23467SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter23468YTD -->
            <input type="hidden" id="{{$event_id}}_23468_ats" value="{{(isset($filter23468YTD['tATSTally']) ? $filter23468YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23468_ou" value="{{(isset($filter23468YTD['tOUTally']) ? $filter23468YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23468_ats_2" value="{{(isset($filter23468YTD2['tATSTally']) ? $filter23468YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23468_ou_2" value="{{(isset( $filter23468YTD2['tOUTally']) ?  $filter23468YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23468_ats" value="{{(isset($filter23468SERIES['tATSTally']) ? $filter23468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23468_ou" value="{{(isset($filter23468SERIES['tOUTally']) ? $filter23468SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23468_ats_2" value="{{(isset($filter23468SERIES2['tATSTally']) ? $filter23468SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23468_ou_2" value="{{(isset($filter23468SERIES2['tOUTally']) ? $filter23468SERIES2['tOUTally'] : 'NONE')}}">


            <!-- $filter23478YTD -->
            <input type="hidden" id="{{$event_id}}_23478_ats" value="{{(isset($filter23478YTD['tATSTally']) ? $filter23478YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23478_ou" value="{{(isset( $filter23478YTD['tOUTally']) ?  $filter23478YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23478_ats_2" value="{{(isset($filter23478YTD2['tATSTally']) ? $filter23478YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23478_ou_2" value="{{(isset($filter23478YTD2['tOUTally']) ? $filter23478YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23478_ats" value="{{(isset($filter23478SERIES['tATSTally']) ? $filter23478SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23478_ou" value="{{(isset($filter23478SERIES['tOUTally']) ? $filter23478SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23478_ats_2" value="{{(isset($filter23478SERIES2['tATSTally']) ? $filter23478SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23478_ou_2" value="{{(isset($filter23478SERIES2['tOUTally']) ? $filter23478SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter23567YTD -->
            <input type="hidden" id="{{$event_id}}_23567_ats" value="{{$filter23567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23567_ou" value="{{ $filter23567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23567_ats_2" value="{{ $filter23567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_23567_ou_2" value="{{ $filter23567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23567_ats" value="{{$filter23567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23567_ou" value="{{$filter23567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23567_ats_2" value="{{$filter23567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_23567_ou_2" value="{{$filter23567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter23568YTD -->
            <input type="hidden" id="{{$event_id}}_23568_ats" value="{{(isset($filter23568YTD['tATSTally']) ? $filter23568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23568_ou" value="{{(isset($filter23568YTD['tOUTally']) ? $filter23568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23568_ats_2" value="{{(isset($filter23568YTD2['tATSTally']) ? $filter23568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23568_ou_2" value="{{(isset($filter23568YTD2['tOUTally']) ? $filter23568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23568_ats" value="{{(isset($filter23568SERIES['tATSTally']) ? $filter23568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23568_ou" value="{{(isset($filter23568SERIES['tOUTally']) ? $filter23568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23568_ats_2" value="{{(isset($filter23568SERIES2['tATSTally']) ? $filter23568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23568_ou_2" value="{{(isset($filter23568SERIES2['tOUTally']) ? $filter23568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter23578YTD -->
            <input type="hidden" id="{{$event_id}}_23578_ats" value="{{(isset($filter23578YTD['tATSTally']) ? $filter23578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23578_ou" value="{{(isset($filter23578YTD['tOUTally']) ? $filter23578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23578_ats_2" value="{{(isset( $filter23578YTD2['tATSTally']) ?  $filter23578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23578_ou_2" value="{{(isset($filter23578YTD2['tOUTally']) ? $filter23578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23578_ats" value="{{(isset($filter23578SERIES['tATSTally']) ? $filter23578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23578_ou" value="{{(isset($filter23578SERIES['tOUTally']) ? $filter23578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23578_ats_2" value="{{(isset($filter23578SERIES2['tATSTally']) ? $filter23578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23578_ou_2" value="{{(isset($filter23578SERIES2['tOUTally']) ? $filter23578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter23678YTD -->
            <input type="hidden" id="{{$event_id}}_23678_ats" value="{{(isset($filter23678YTD['tATSTally']) ? $filter23678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23678_ou" value="{{(isset($filter23678YTD['tOUTally']) ? $filter23678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23678_ats_2" value="{{(isset($filter23678YTD2['tATSTally']) ? $filter23678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_23678_ou_2" value="{{(isset($filter23678YTD2['tOUTally']) ? $filter23678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_23678_ats" value="{{(isset($filter23678SERIES['tATSTally']) ? $filter23678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23678_ou" value="{{(isset($filter23678SERIES['tOUTally']) ? $filter23678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23678_ats_2" value="{{(isset($filter23678SERIES2['tATSTally']) ? $filter23678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_23678_ou_2" value="{{(isset($filter23678SERIES2['tOUTally']) ? $filter23678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter24567YTD -->
            <input type="hidden" id="{{$event_id}}_24567_ats" value="{{$filter24567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_24567_ou" value="{{ $filter24567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_24567_ats_2" value="{{ $filter24567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_24567_ou_2" value="{{ $filter24567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_24567_ats" value="{{$filter24567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_24567_ou" value="{{$filter24567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_24567_ats_2" value="{{$filter24567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_24567_ou_2" value="{{$filter24567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter24568YTD -->
            <input type="hidden" id="{{$event_id}}_24568_ats" value="{{(isset($filter24568YTD['tATSTally']) ? $filter24568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24568_ou" value="{{(isset($filter24568YTD['tOUTally']) ? $filter24568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24568_ats_2" value="{{(isset($filter24568YTD2['tATSTally']) ? $filter24568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24568_ou_2" value="{{(isset($filter24568YTD2['tOUTally']) ? $filter24568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_24568_ats" value="{{(isset($filter24568SERIES['tATSTally']) ? $filter24568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24568_ou" value="{{(isset($filter24568SERIES['tOUTally']) ? $filter24568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24568_ats_2" value="{{(isset($filter24568SERIES2['tATSTally']) ? $filter24568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24568_ou_2" value="{{(isset($filter24568SERIES2['tOUTally']) ? $filter24568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter24578YTD      -->
            <input type="hidden" id="{{$event_id}}_24578_ats" value="{{(isset($filter24578YTD['tATSTally']) ? $filter24578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24578_ou" value="{{(isset($filter24578YTD['tOUTally']) ? $filter24578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24578_ats_2" value="{{(isset($filter24578YTD2['tATSTally']) ? $filter24578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24578_ou_2" value="{{(isset($filter24578YTD2['tOUTally']) ? $filter24578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_24578_ats" value="{{(isset($filter24578SERIES['tATSTally']) ? $filter24578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24578_ou" value="{{(isset($filter24578SERIES['tOUTally']) ? $filter24578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24578_ats_2" value="{{(isset($filter24578SERIES2['tATSTally']) ? $filter24578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24578_ou_2" value="{{(isset($filter24578SERIES2['tOUTally']) ? $filter24578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter24678YTD -->
            <input type="hidden" id="{{$event_id}}_24678_ats" value="{{(isset($filter24678YTD['tATSTally']) ? $filter24678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24678_ou" value="{{(isset( $filter24678YTD['tOUTally']) ?  $filter24678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24678_ats_2" value="{{(isset($filter24678YTD2['tATSTally']) ? $filter24678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_24678_ou_2" value="{{(isset($filter24678YTD2['tOUTally']) ? $filter24678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_24678_ats" value="{{(isset($filter24678SERIES['tATSTally']) ? $filter24678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24678_ou" value="{{(isset($filter24678SERIES['tOUTally']) ? $filter24678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24678_ats_2" value="{{(isset($filter24678SERIES2['tATSTally']) ? $filter24678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_24678_ou_2" value="{{(isset($filter24678SERIES2['tOUTally']) ? $filter24678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter25678YTD -->
            <input type="hidden" id="{{$event_id}}_25678_ats" value="{{(isset($filter25678YTD['tATSTally']) ? $filter25678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_25678_ou" value="{{(isset($filter25678YTD['tOUTally']) ? $filter25678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_25678_ats_2" value="{{(isset($filter25678YTD2['tATSTally']) ? $filter25678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_25678_ou_2" value="{{(isset($filter25678YTD2['tOUTally']) ? $filter25678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_25678_ats" value="{{(isset($filter25678SERIES['tATSTally']) ? $filter25678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_25678_ou" value="{{(isset($filter25678SERIES['tOUTally']) ? $filter25678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_25678_ats_2" value="{{(isset($filter25678SERIES2['tATSTally']) ? $filter25678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_25678_ou_2" value="{{(isset($filter25678SERIES2['tOUTally']) ? $filter25678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter34567YTD -->
            <input type="hidden" id="{{$event_id}}_34567_ats" value="{{$filter34567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_34567_ou" value="{{ $filter34567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_34567_ats_2" value="{{ $filter34567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_34567_ou_2" value="{{ $filter34567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_34567_ats" value="{{$filter34567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_34567_ou" value="{{$filter34567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_34567_ats_2" value="{{$filter34567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_34567_ou_2" value="{{$filter34567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter34568YTD -->
            <input type="hidden" id="{{$event_id}}_34568_ats" value="{{(isset($filter34568YTD['tATSTally']) ? $filter34568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34568_ou" value="{{(isset($filter34568YTD['tOUTally']) ? $filter34568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34568_ats_2" value="{{(isset($filter34568YTD2['tATSTally']) ? $filter34568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34568_ou_2" value="{{(isset($filter34568YTD2['tOUTally']) ? $filter34568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_34568_ats" value="{{(isset($filter34568SERIES['tATSTally']) ? $filter34568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34568_ou" value="{{(isset($filter34568SERIES['tOUTally']) ? $filter34568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34568_ats_2" value="{{(isset($filter34568SERIES2['tATSTally']) ? $filter34568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34568_ou_2" value="{{(isset($filter34568SERIES2['tOUTally']) ? $filter34568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter34578YTD -->
            <input type="hidden" id="{{$event_id}}_34578_ats" value="{{(isset($filter34578YTD['tATSTally']) ? $filter34578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34578_ou" value="{{(isset($filter34578YTD['tOUTally']) ? $filter34578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34578_ats_2" value="{{(isset( $filter34578YTD2['tATSTally']) ?  $filter34578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34578_ou_2" value="{{(isset($filter34578YTD2['tOUTally']) ? $filter34578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_34578_ats" value="{{(isset($filter34578SERIES['tATSTally']) ? $filter34578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34578_ou" value="{{(isset($filter34578SERIES['tOUTally']) ? $filter34578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34578_ats_2" value="{{(isset($filter34578SERIES2['tATSTally']) ? $filter34578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34578_ou_2" value="{{(isset($filter34578SERIES2['tOUTally']) ? $filter34578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter34678YTD -->
            <input type="hidden" id="{{$event_id}}_34678_ats" value="{{(isset($filter34678YTD['tATSTally']) ? $filter34678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34678_ou" value="{{(isset($filter34678YTD['tOUTally']) ? $filter34678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34678_ats_2" value="{{(isset($filter34678YTD2['tATSTally']) ? $filter34678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_34678_ou_2" value="{{(isset($filter34678YTD2['tOUTally']) ? $filter34678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_34678_ats" value="{{(isset($filter34678SERIES['tATSTally']) ? $filter34678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34678_ou" value="{{(isset($filter34678SERIES['tOUTally']) ? $filter34678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34678_ats_2" value="{{(isset($filter34678SERIES2['tATSTally']) ? $filter34678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_34678_ou_2" value="{{(isset($filter34678SERIES2['tOUTally']) ? $filter34678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter35678YTD -->
            <input type="hidden" id="{{$event_id}}_35678_ats" value="{{(isset($filter35678YTD['tATSTally']) ? $filter35678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_35678_ou" value="{{(isset($filter35678YTD['tOUTally']) ? $filter35678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_35678_ats_2" value="{{(isset($filter35678YTD2['tATSTally']) ? $filter35678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_35678_ou_2" value="{{(isset($filter35678YTD2['tOUTally']) ? $filter35678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_35678_ats" value="{{(isset($filter35678SERIES['tATSTally']) ? $filter35678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_35678_ou" value="{{(isset($filter35678SERIES['tOUTally']) ? $filter35678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_35678_ats_2" value="{{(isset($filter35678SERIES2['tATSTally']) ? $filter35678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_35678_ou_2" value="{{(isset($filter35678SERIES2['tOUTally']) ? $filter35678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter45678YTD -->
            <input type="hidden" id="{{$event_id}}_45678_ats" value="{{(isset($filter45678YTD['tATSTally']) ? $filter45678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_45678_ou" value="{{(isset($filter45678YTD['tOUTally']) ? $filter45678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_45678_ats_2" value="{{(isset( $filter45678YTD2['tATSTally']) ?  $filter45678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_45678_ou_2" value="{{(isset($filter45678YTD2['tOUTally']) ? $filter45678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_45678_ats" value="{{(isset($filter45678SERIES['tATSTally']) ? $filter45678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_45678_ou" value="{{(isset($filter45678SERIES['tOUTally']) ? $filter45678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_45678_ats_2" value="{{(isset($filter45678SERIES2['tATSTally']) ? $filter45678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_45678_ou_2" value="{{(isset($filter45678SERIES2['tOUTally']) ? $filter45678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter6YTD -->
            <input type="hidden" id="{{$event_id}}_6_ats" value="{{$filter6YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_6_ou" value="{{ $filter6YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_6_ats_2" value="{{ $filter6YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_6_ou_2" value="{{ $filter6YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_6_ats" value="{{$filter6SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_6_ou" value="{{$filter6SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_6_ats_2" value="{{$filter6SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_6_ou_2" value="{{$filter6SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter123456YTD -->
            <input type="hidden" id="{{$event_id}}_123456_ats" value="{{$filter123456YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123456_ou" value="{{ $filter123456YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123456_ats_2" value="{{ $filter123456YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123456_ou_2" value="{{ $filter123456YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123456_ats" value="{{$filter123456SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123456_ou" value="{{$filter123456SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123456_ats_2" value="{{$filter123456SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123456_ou_2" value="{{$filter123456SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter123457YTD -->
            <input type="hidden" id="{{$event_id}}_123457_ats" value="{{$filter123457YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123457_ou" value="{{ $filter123457YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123457_ats_2" value="{{ $filter123457YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123457_ou_2" value="{{ $filter123457YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123457_ats" value="{{$filter123457SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123457_ou" value="{{$filter123457SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123457_ats_2" value="{{$filter123457SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123457_ou_2" value="{{$filter123457SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter123458YTD -->
            <input type="hidden" id="{{$event_id}}_123458_ats" value="{{(isset($filter123458YTD['tATSTally']) ? $filter123458YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123458_ou" value="{{(isset( $filter123458YTD['tOUTally']) ?  $filter123458YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123458_ats_2" value="{{(isset($filter123458YTD2['tATSTally']) ? $filter123458YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123458_ou_2" value="{{(isset($filter123458YTD2['tOUTally']) ? $filter123458YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123458_ats" value="{{(isset($filter123458SERIES['tATSTally']) ? $filter123458SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123458_ou" value="{{(isset($filter123458SERIES['tOUTally']) ? $filter123458SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123458_ats_2" value="{{(isset($filter123458SERIES2['tATSTally']) ? $filter123458SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123458_ou_2" value="{{(isset($filter123458SERIES2['tOUTally']) ? $filter123458SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter123467YTD -->
            <input type="hidden" id="{{$event_id}}_123467_ats" value="{{$filter123467YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123467_ou" value="{{ $filter123467YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123467_ats_2" value="{{ $filter123467YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123467_ou_2" value="{{ $filter123467YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123467_ats" value="{{$filter123467SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123467_ou" value="{{$filter123467SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123467_ats_2" value="{{$filter123467SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123467_ou_2" value="{{$filter123467SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter123468YTD -->
            <input type="hidden" id="{{$event_id}}_123468_ats" value="{{(isset($filter123468YTD['tATSTally']) ? $filter123468YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123468_ou" value="{{(isset( $filter123468YTD['tOUTally']) ?  $filter123468YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123468_ats_2" value="{{(isset($filter123468YTD2['tATSTally']) ? $filter123468YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123468_ou_2" value="{{(isset($filter123468YTD2['tOUTally']) ? $filter123468YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123468_ats" value="{{(isset($filter123468SERIES['tATSTally']) ? $filter123468SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123468_ou" value="{{(isset($filter123468SERIES['tOUTally']) ? $filter123468SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123468_ats_2" value="{{(isset($filter123468SERIES2['tATSTally']) ? $filter123468SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123468_ou_2" value="{{(isset($filter123468SERIES2['tOUTally']) ? $filter123468SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter123478YTD -->
            <input type="hidden" id="{{$event_id}}_123478_ats" value="{{(isset($filter123478YTD['tATSTally']) ? $filter123478YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123478_ou" value="{{(isset($filter123478YTD['tOUTally']) ? $filter123478YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123478_ats_2" value="{{(isset($filter123478YTD2['tATSTally']) ? $filter123478YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123478_ou_2" value="{{(isset( $filter123478YTD2['tOUTally']) ?  $filter123478YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123478_ats" value="{{(isset($filter123478SERIES['tATSTally']) ? $filter123478SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123478_ou" value="{{(isset($filter123478SERIES['tOUTally']) ? $filter123478SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123478_ats_2" value="{{(isset($filter123478SERIES2['tATSTally']) ? $filter123478SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123478_ou_2" value="{{(isset($filter123478SERIES2['tOUTally']) ? $filter123478SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter123567YTD -->
            <input type="hidden" id="{{$event_id}}_123567_ats" value="{{$filter123567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123567_ou" value="{{ $filter123567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123567_ats_2" value="{{ $filter123567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_123567_ou_2" value="{{ $filter123567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123567_ats" value="{{$filter123567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123567_ou" value="{{$filter123567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123567_ats_2" value="{{$filter123567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_123567_ou_2" value="{{$filter123567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter123568YTD -->
            <input type="hidden" id="{{$event_id}}_123568_ats" value="{{(isset($filter123568YTD['tATSTally']) ? $filter123568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123568_ou" value="{{(isset( $filter123568YTD['tOUTally']) ?  $filter123568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123568_ats_2" value="{{(isset($filter123568YTD2['tATSTally']) ? $filter123568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123568_ou_2" value="{{(isset($filter123568YTD2['tOUTally']) ? $filter123568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123568_ats" value="{{(isset($filter123568SERIES['tATSTally']) ? $filter123568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123568_ou" value="{{(isset($filter123568SERIES['tOUTally']) ? $filter123568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123568_ats_2" value="{{(isset($filter123568SERIES2['tATSTally']) ? $filter123568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123568_ou_2" value="{{(isset($filter123568SERIES2['tOUTally']) ? $filter123568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter123578YTD -->
            <input type="hidden" id="{{$event_id}}_123578_ats" value="{{(isset($filter123578YTD['tATSTally']) ? $filter123578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123578_ou" value="{{(isset($filter123578YTD['tOUTally']) ? $filter123578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123578_ats_2" value="{{(isset($filter123578YTD2['tATSTally']) ? $filter123578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123578_ou_2" value="{{(isset($filter123578YTD2['tOUTally']) ? $filter123578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123578_ats" value="{{(isset($filter123578SERIES['tATSTally']) ? $filter123578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123578_ou" value="{{(isset($filter123578SERIES['tOUTally']) ? $filter123578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123578_ats_2" value="{{(isset($filter123578SERIES2['tATSTally']) ? $filter123578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123578_ou_2" value="{{(isset($filter123578SERIES2['tOUTally']) ? $filter123578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter123678YTD -->
            <input type="hidden" id="{{$event_id}}_123678_ats" value="{{(isset($filter123678YTD['tATSTally']) ? $filter123678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123678_ou" value="{{(isset($filter123678YTD['tOUTally']) ? $filter123678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123678_ats_2" value="{{(isset($filter123678YTD2['tATSTally']) ? $filter123678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_123678_ou_2" value="{{(isset($filter123678YTD2['tOUTally']) ? $filter123678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_123678_ats" value="{{(isset($filter123678SERIES['tATSTally']) ? $filter123678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123678_ou" value="{{(isset($filter123678SERIES['tOUTally']) ? $filter123678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123678_ats_2" value="{{(isset($filter123678SERIES2['tATSTally']) ? $filter123678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_123678_ou_2" value="{{(isset($filter123678SERIES2['tOUTally']) ? $filter123678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter124567YTD -->
            <input type="hidden" id="{{$event_id}}_124567_ats" value="{{$filter124567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_124567_ou" value="{{ $filter124567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_124567_ats_2" value="{{ $filter124567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_124567_ou_2" value="{{ $filter124567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_124567_ats" value="{{$filter124567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_124567_ou" value="{{$filter124567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_124567_ats_2" value="{{$filter124567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_124567_ou_2" value="{{$filter124567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter124568YTD -->
            <input type="hidden" id="{{$event_id}}_124568_ats" value="{{(isset($filter124568YTD['tATSTally']) ? $filter124568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124568_ou" value="{{(isset($filter124568YTD['tOUTally']) ? $filter124568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124568_ats_2" value="{{(isset($filter124568YTD2['tATSTally']) ? $filter124568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124568_ou_2" value="{{(isset($filter124568YTD2['tOUTally']) ? $filter124568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_124568_ats" value="{{(isset($filter124568SERIES['tATSTally']) ? $filter124568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124568_ou" value="{{(isset($filter124568SERIES['tOUTally']) ? $filter124568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124568_ats_2" value="{{(isset($filter124568SERIES2['tATSTally']) ? $filter124568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124568_ou_2" value="{{(isset($filter124568SERIES2['tOUTally']) ? $filter124568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter124578YTD -->
            <input type="hidden" id="{{$event_id}}_124578_ats" value="{{(isset($filter124578YTD['tATSTally']) ? $filter124578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124578_ou" value="{{(isset( $filter124578YTD['tOUTally']) ?  $filter124578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124578_ats_2" value="{{(isset($filter124578YTD2['tATSTally']) ? $filter124578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124578_ou_2" value="{{(isset($filter124578YTD2['tOUTally']) ? $filter124578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_124578_ats" value="{{(isset($filter124578SERIES['tATSTally']) ? $filter124578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124578_ou" value="{{(isset($filter124578SERIES['tOUTally']) ? $filter124578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124578_ats_2" value="{{(isset($filter124578SERIES2['tATSTally']) ? $filter124578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124578_ou_2" value="{{(isset($filter124578SERIES2['tOUTally']) ? $filter124578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter124678YTD -->
            <input type="hidden" id="{{$event_id}}_124678_ats" value="{{(isset($filter124678YTD['tATSTally']) ? $filter124678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124678_ou" value="{{(isset($filter124678YTD['tOUTally']) ? $filter124678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124678_ats_2" value="{{(isset($filter124678YTD2['tATSTally']) ? $filter124678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_124678_ou_2" value="{{(isset($filter124678YTD2['tOUTally']) ? $filter124678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_124678_ats" value="{{(isset($filter124678SERIES['tATSTally']) ? $filter124678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124678_ou" value="{{(isset($filter124678SERIES['tOUTally']) ? $filter124678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124678_ats_2" value="{{(isset($filter124678SERIES2['tATSTally']) ? $filter124678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_124678_ou_2" value="{{(isset($filter124678SERIES2['tOUTally']) ? $filter124678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter125678YTD -->
            <input type="hidden" id="{{$event_id}}_125678_ats" value="{{(isset($filter125678YTD['tATSTally']) ? $filter125678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_125678_ou" value="{{(isset($filter125678YTD['tOUTally']) ? $filter125678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_125678_ats_2" value="{{(isset($filter125678YTD2['tATSTally']) ? $filter125678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_125678_ou_2" value="{{(isset($filter125678YTD2['tOUTally']) ? $filter125678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_125678_ats" value="{{(isset($filter125678SERIES['tATSTally']) ? $filter125678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_125678_ou" value="{{(isset($filter125678SERIES['tOUTally']) ? $filter125678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_125678_ats_2" value="{{(isset($filter125678SERIES2['tATSTally']) ? $filter125678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_125678_ou_2" value="{{(isset($filter125678SERIES2['tOUTally']) ? $filter125678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter134567YTD -->
            <input type="hidden" id="{{$event_id}}_134567_ats" value="{{$filter134567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_134567_ou" value="{{ $filter134567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_134567_ats_2" value="{{ $filter134567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_134567_ou_2" value="{{ $filter134567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_134567_ats" value="{{$filter134567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_134567_ou" value="{{$filter134567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_134567_ats_2" value="{{$filter134567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_134567_ou_2" value="{{$filter134567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter134568YTD -->
            <input type="hidden" id="{{$event_id}}_134568_ats" value="{{(isset($filter134568YTD['tATSTally']) ? $filter134568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134568_ou" value="{{(isset( $filter134568YTD['tOUTally']) ?  $filter134568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134568_ats_2" value="{{(isset($filter134568YTD2['tATSTally']) ? $filter134568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134568_ou_2" value="{{(isset($filter134568YTD2['tOUTally']) ? $filter134568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_134568_ats" value="{{(isset($filter134568SERIES['tATSTally']) ? $filter134568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134568_ou" value="{{(isset($filter134568SERIES['tOUTally']) ? $filter134568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134568_ats_2" value="{{(isset($filter134568SERIES2['tATSTally']) ? $filter134568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134568_ou_2" value="{{(isset($filter134568SERIES2['tOUTally']) ? $filter134568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter134578YTD -->
            <input type="hidden" id="{{$event_id}}_134578_ats" value="{{(isset($filter134578YTD['tATSTally']) ? $filter134578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134578_ou" value="{{(isset($filter134578YTD['tOUTally']) ? $filter134578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134578_ats_2" value="{{(isset($filter134578YTD2['tATSTally']) ? $filter134578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134578_ou_2" value="{{(isset($filter134578YTD2['tOUTally']) ? $filter134578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_134578_ats" value="{{(isset($filter134578SERIES['tATSTally']) ? $filter134578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134578_ou" value="{{(isset($filter134578SERIES['tOUTally']) ? $filter134578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134578_ats_2" value="{{(isset($filter134578SERIES2['tATSTally']) ? $filter134578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134578_ou_2" value="{{(isset($filter134578SERIES2['tOUTally']) ? $filter134578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter134678YTD -->
            <input type="hidden" id="{{$event_id}}_134678_ats" value="{{(isset($filter134678YTD['tATSTally']) ? $filter134678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134678_ou" value="{{(isset($filter134678YTD['tOUTally']) ? $filter134678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134678_ats_2" value="{{(isset($filter134678YTD2['tATSTally']) ? $filter134678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_134678_ou_2" value="{{(isset($filter134678YTD2['tOUTally']) ? $filter134678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_134678_ats" value="{{(isset($filter134678SERIES['tATSTally']) ? $filter134678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134678_ou" value="{{(isset($filter134678SERIES['tOUTally']) ? $filter134678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134678_ats_2" value="{{(isset($filter134678SERIES2['tATSTally']) ? $filter134678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_134678_ou_2" value="{{(isset($filter134678SERIES2['tOUTally']) ? $filter134678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter135678YTD -->
            <input type="hidden" id="{{$event_id}}_135678_ats" value="{{(isset($filter135678YTD['tATSTally']) ? $filter135678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_135678_ou" value="{{(isset($filter135678YTD['tOUTally']) ? $filter135678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_135678_ats_2" value="{{(isset($filter135678YTD2['tATSTally']) ? $filter135678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_135678_ou_2" value="{{(isset($filter135678YTD2['tOUTally']) ? $filter135678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_135678_ats" value="{{(isset($filter135678SERIES['tATSTally']) ? $filter135678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_135678_ou" value="{{(isset($filter135678SERIES['tOUTally']) ? $filter135678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_135678_ats_2" value="{{(isset($filter135678SERIES2['tATSTally']) ? $filter135678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_135678_ou_2" value="{{(isset($filter135678SERIES2['tOUTally']) ? $filter135678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter135678YTD -->
            <input type="hidden" id="{{$event_id}}_135678_ats" value="{{(isset($filter135678YTD['tATSTally']) ? $filter135678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_135678_ou" value="{{(isset($filter135678YTD['tOUTally']) ? $filter135678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_135678_ats_2" value="{{(isset($filter135678YTD2['tATSTally']) ? $filter135678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_135678_ou_2" value="{{(isset($filter135678YTD2['tOUTally']) ? $filter135678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_135678_ats" value="{{(isset($filter135678SERIES['tATSTally']) ? $filter135678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_135678_ou" value="{{(isset($filter135678SERIES['tOUTally']) ? $filter135678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_135678_ats_2" value="{{(isset($filter135678SERIES2['tATSTally']) ? $filter135678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_135678_ou_2" value="{{(isset($filter135678SERIES2['tOUTally']) ? $filter135678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter234567YTD -->
            <input type="hidden" id="{{$event_id}}_234567_ats" value="{{$filter234567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_234567_ou" value="{{ $filter234567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_234567_ats_2" value="{{ $filter234567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_234567_ou_2" value="{{ $filter234567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_234567_ats" value="{{$filter234567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_234567_ou" value="{{$filter234567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_234567_ats_2" value="{{$filter234567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_234567_ou_2" value="{{$filter234567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter234568YTD -->
            <input type="hidden" id="{{$event_id}}_234568_ats" value="{{(isset($filter234568YTD['tATSTally']) ? $filter234568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234568_ou" value="{{(isset($filter234568YTD['tOUTally']) ? $filter234568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234568_ats_2" value="{{(isset($filter234568YTD2['tATSTally']) ? $filter234568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234568_ou_2" value="{{(isset($filter234568YTD2['tOUTally']) ? $filter234568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_234568_ats" value="{{(isset($filter234568SERIES['tATSTally']) ? $filter234568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234568_ou" value="{{(isset($filter234568SERIES['tOUTally']) ? $filter234568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234568_ats_2" value="{{(isset($filter234568SERIES2['tATSTally']) ? $filter234568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234568_ou_2" value="{{(isset($filter234568SERIES2['tOUTally']) ? $filter234568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter234578YTD -->
            <input type="hidden" id="{{$event_id}}_234578_ats" value="{{(isset($filter234578YTD['tATSTally']) ? $filter234578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234578_ou" value="{{(isset($filter234578YTD['tOUTally']) ? $filter234578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234578_ats_2" value="{{(isset($filter234578YTD2['tATSTally']) ? $filter234578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234578_ou_2" value="{{(isset($filter234578YTD2['tOUTally']) ? $filter234578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_234578_ats" value="{{(isset($filter234578SERIES['tATSTally']) ? $filter234578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234578_ou" value="{{(isset($filter234578SERIES['tOUTally']) ? $filter234578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234578_ats_2" value="{{(isset($filter234578SERIES2['tATSTally']) ? $filter234578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234578_ou_2" value="{{(isset($filter234578SERIES2['tOUTally']) ? $filter234578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter234678YTD -->
            <input type="hidden" id="{{$event_id}}_234678_ats" value="{{(isset($filter234678YTD['tATSTally']) ? $filter234678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234678_ou" value="{{(isset($filter234678YTD['tOUTally']) ? $filter234678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234678_ats_2" value="{{(isset($filter234678YTD2['tATSTally']) ? $filter234678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_234678_ou_2" value="{{(isset($filter234678YTD2['tOUTally']) ? $filter234678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_234678_ats" value="{{(isset($filter234678SERIES['tATSTally']) ? $filter234678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234678_ou" value="{{(isset($filter234678SERIES['tOUTally']) ? $filter234678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234678_ats_2" value="{{(isset($filter234678SERIES2['tATSTally']) ? $filter234678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_234678_ou_2" value="{{(isset($filter234678SERIES2['tOUTally']) ? $filter234678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter235678YTD -->
            <input type="hidden" id="{{$event_id}}_235678_ats" value="{{(isset($filter235678YTD['tATSTally']) ? $filter235678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_235678_ou" value="{{(isset( $filter235678YTD['tOUTally']) ?  $filter235678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_235678_ats_2" value="{{(isset( $filter235678YTD2['tATSTally']) ?  $filter235678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_235678_ou_2" value="{{(isset($filter235678YTD2['tOUTally']) ? $filter235678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_235678_ats" value="{{(isset($filter235678SERIES['tATSTally']) ? $filter235678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_235678_ou" value="{{(isset($filter235678SERIES['tOUTally']) ? $filter235678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_235678_ats_2" value="{{(isset($filter235678SERIES2['tATSTally']) ? $filter235678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_235678_ou_2" value="{{(isset($filter235678SERIES2['tOUTally']) ? $filter235678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter245678YTD -->
            <input type="hidden" id="{{$event_id}}_245678_ats" value="{{(isset($filter245678YTD['tATSTally']) ? $filter245678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_245678_ou" value="{{(isset($filter245678YTD['tOUTally']) ? $filter245678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_245678_ats_2" value="{{(isset($filter245678YTD2['tATSTally']) ? $filter245678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_245678_ou_2" value="{{(isset($filter245678YTD2['tOUTally']) ? $filter245678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_245678_ats" value="{{(isset($filter245678SERIES['tATSTally']) ? $filter245678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_245678_ou" value="{{(isset($filter245678SERIES['tOUTally']) ? $filter245678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_245678_ats_2" value="{{(isset($filter245678SERIES2['tATSTally']) ? $filter245678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_245678_ou_2" value="{{(isset($filter245678SERIES2['tOUTally']) ? $filter245678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter345678YTD -->
            <input type="hidden" id="{{$event_id}}_345678_ats" value="{{(isset($filter345678YTD['tATSTally']) ? $filter345678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_345678_ou" value="{{(isset($filter345678YTD['tOUTally']) ? $filter345678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_345678_ats_2" value="{{(isset($filter345678YTD2['tATSTally']) ? $filter345678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_345678_ou_2" value="{{(isset($filter345678YTD2['tOUTally']) ? $filter345678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_345678_ats" value="{{(isset($filter345678SERIES['tATSTally']) ? $filter345678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_345678_ou" value="{{(isset($filter345678SERIES['tOUTally']) ? $filter345678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_345678_ats_2" value="{{(isset($filter345678SERIES2['tATSTally']) ? $filter345678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_345678_ou_2" value="{{(isset($filter345678SERIES2['tOUTally']) ? $filter345678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter7YTD -->
            <input type="hidden" id="{{$event_id}}_7_ats" value="{{$filter7YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_7_ou" value="{{ $filter7YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_7_ats_2" value="{{ $filter7YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_7_ou_2" value="{{ $filter7YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_7_ats" value="{{$filter7SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_7_ou" value="{{$filter7SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_7_ats_2" value="{{$filter7SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_7_ou_2" value="{{$filter7SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter1234567YTD -->
            <input type="hidden" id="{{$event_id}}_1234567_ats" value="{{$filter1234567YTD['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1234567_ou" value="{{ $filter1234567YTD['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1234567_ats_2" value="{{ $filter1234567YTD2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="{{$event_id}}_1234567_ou_2" value="{{ $filter1234567YTD2['tOUTally'] ?? 'NULL'}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1234567_ats" value="{{$filter1234567SERIES['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1234567_ou" value="{{$filter1234567SERIES['tOUTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1234567_ats_2" value="{{$filter1234567SERIES2['tATSTally'] ?? 'NULL'}}">
            <input type="hidden" id="s_{{$event_id}}_1234567_ou_2" value="{{$filter1234567SERIES2['tOUTally'] ?? 'NULL'}}">

            <!-- $filter1234568YTD -->
            <input type="hidden" id="{{$event_id}}_1234568_ats" value="{{(isset($filter1234568YTD['tATSTally']) ? $filter1234568YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234568_ou" value="{{(isset($filter1234568YTD['tOUTally']) ? $filter1234568YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234568_ats_2" value="{{(isset($filter1234568YTD2['tATSTally']) ? $filter1234568YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234568_ou_2" value="{{(isset($filter1234568YTD2['tOUTally']) ? $filter1234568YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1234568_ats" value="{{(isset($filter1234568SERIES['tATSTally']) ? $filter1234568SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234568_ou" value="{{(isset($filter1234568SERIES['tOUTally']) ? $filter1234568SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234568_ats_2" value="{{(isset($filter1234568SERIES2['tATSTally']) ? $filter1234568SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234568_ou_2" value="{{(isset($filter1234568SERIES2['tOUTally']) ? $filter1234568SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter1234578YTD      -->
            <input type="hidden" id="{{$event_id}}_1234578_ats" value="{{(isset($filter1234578YTD['tATSTally']) ? $filter1234578YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234578_ou" value="{{(isset($filter1234578YTD['tOUTally']) ? $filter1234578YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234578_ats_2" value="{{(isset($filter1234578YTD2['tATSTally']) ? $filter1234578YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234578_ou_2" value="{{(isset($filter1234578YTD2['tOUTally']) ? $filter1234578YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1234578_ats" value="{{(isset($filter1234578SERIES['tATSTally']) ? $filter1234578SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234578_ou" value="{{(isset($filter1234578SERIES['tOUTally']) ? $filter1234578SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234578_ats_2" value="{{(isset($filter1234578SERIES2['tATSTally']) ? $filter1234578SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234578_ou_2" value="{{(isset($filter1234578SERIES2['tOUTally']) ? $filter1234578SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter1234678YTD -->
            <input type="hidden" id="{{$event_id}}_1234678_ats" value="{{(isset($filter1234678YTD['tATSTally']) ? $filter1234678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234678_ou" value="{{(isset($filter1234678YTD['tOUTally']) ? $filter1234678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234678_ats_2" value="{{(isset($filter1234678YTD2['tATSTally']) ? $filter1234678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1234678_ou_2" value="{{(isset($filter1234678YTD2['tOUTally']) ? $filter1234678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1234678_ats" value="{{(isset($filter1234678SERIES['tATSTally']) ? $filter1234678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234678_ou" value="{{(isset($filter1234678SERIES['tOUTally']) ? $filter1234678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234678_ats_2" value="{{(isset($filter1234678SERIES2['tATSTally']) ? $filter1234678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1234678_ou_2" value="{{(isset($filter1234678SERIES2['tOUTally']) ? $filter1234678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter1235678YTD -->
            <input type="hidden" id="{{$event_id}}_1235678_ats" value="{{(isset($filter1235678YTD['tATSTally']) ? $filter1235678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1235678_ou" value="{{(isset($filter1235678YTD['tOUTally']) ? $filter1235678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1235678_ats_2" value="{{(isset($filter1235678YTD2['tATSTally']) ? $filter1235678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1235678_ou_2" value="{{(isset($filter1235678YTD2['tOUTally']) ? $filter1235678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1235678_ats" value="{{(isset($filter1235678SERIES['tATSTally']) ? $filter1235678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1235678_ou" value="{{(isset($filter1235678SERIES['tOUTally']) ? $filter1235678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1235678_ats_2" value="{{(isset($filter1235678SERIES2['tATSTally']) ? $filter1235678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1235678_ou_2" value="{{(isset($filter1235678SERIES2['tOUTally']) ? $filter1235678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter1245678YTD -->
            <input type="hidden" id="{{$event_id}}_1245678_ats" value="{{(isset($filter1245678YTD['tATSTally']) ? $filter1245678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1245678_ou" value="{{(isset($filter1245678YTD['tOUTally']) ? $filter1245678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1245678_ats_2" value="{{(isset($filter1245678YTD2['tATSTally']) ? $filter1245678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1245678_ou_2" value="{{(isset($filter1245678YTD2['tOUTally']) ? $filter1245678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1245678_ats" value="{{(isset($filter1245678SERIES['tATSTally']) ? $filter1245678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1245678_ou" value="{{(isset($filter1245678SERIES['tOUTally']) ? $filter1245678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1245678_ats_2" value="{{(isset($filter1245678SERIES2['tATSTally']) ? $filter1245678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1245678_ou_2" value="{{(isset($filter1245678SERIES2['tOUTally']) ? $filter1245678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter1345678YTD -->
            <input type="hidden" id="{{$event_id}}_1345678_ats" value="{{(isset($filter1345678YTD['tATSTally']) ? $filter1345678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1345678_ou" value="{{(isset($filter1345678YTD['tOUTally']) ? $filter1345678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1345678_ats_2" value="{{(isset( $filter1345678YTD2['tATSTally']) ?  $filter1345678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_1345678_ou_2" value="{{(isset($filter1345678YTD2['tOUTally']) ? $filter1345678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_1345678_ats" value="{{(isset($filter1345678SERIES['tATSTally']) ? $filter1345678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1345678_ou" value="{{(isset($filter1345678SERIES['tOUTally']) ? $filter1345678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1345678_ats_2" value="{{(isset($filter1345678SERIES2['tATSTally']) ? $filter1345678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_1345678_ou_2" value="{{(isset($filter1345678SERIES2['tOUTally']) ? $filter1345678SERIES2['tOUTally'] : 'NONE')}}">

            <!-- $filter2345678YTD -->
            <input type="hidden" id="{{$event_id}}_2345678_ats" value="{{(isset($filter2345678YTD['tATSTally']) ? $filter2345678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2345678_ou" value="{{(isset($filter2345678YTD['tOUTally']) ? $filter2345678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2345678_ats_2" value="{{(isset($filter2345678YTD2['tATSTally']) ? $filter2345678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_2345678_ou_2" value="{{(isset($filter2345678YTD2['tOUTally']) ? $filter2345678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_2345678_ats" value="{{(isset($filter2345678SERIES['tATSTally']) ? $filter2345678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2345678_ou" value="{{(isset($filter2345678SERIES['tOUTally']) ? $filter2345678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2345678_ats_2" value="{{(isset($filter2345678SERIES['tATSTally']) ? $filter2345678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_2345678_ou_2" value="{{(isset($filter2345678SERIES['tOUTally']) ? $filter2345678SERIES['tOUTally'] : 'NONE')}}">

            <!-- $filter8YTD -->
            <input type="hidden" id="{{$event_id}}_8_ats" value="{{(isset($filter8YTD['tATSTally']) ? $filter8YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_8_ou" value="{{(isset($filter8YTD['tOUTally']) ? $filter8YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_8_ats_2" value="{{(isset($filter8YTD2['tATSTally']) ? $filter8YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_8_ou_2" value="{{(isset($filter8YTD2['tOUTally']) ? $filter8YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_8_ats" value="{{(isset($filter8SERIES['tATSTally']) ? $filter8SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_8_ou" value="{{(isset($filter8SERIES['tOUTally']) ? $filter8SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_8_ats_2" value="{{(isset($filter8SERIES2['tATSTally']) ? $filter8SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_8_ou_2" value="{{(isset($filter8SERIES2['tOUTally']) ? $filter8SERIES2['tOUTally'] : 'NONE')}}">
        
            <!-- $filter12345678YTD -->
            <input type="hidden" id="{{$event_id}}_12345678_ats" value="{{(isset($filter12345678YTD['tATSTally']) ? $filter12345678YTD['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12345678_ou" value="{{(isset($filter12345678YTD['tOUTally']) ? $filter12345678YTD['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12345678_ats_2" value="{{(isset($filter12345678YTD2['tATSTally']) ? $filter12345678YTD2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="{{$event_id}}_12345678_ou_2" value="{{(isset($filter12345678YTD2['tOUTally']) ? $filter12345678YTD2['tOUTally'] : 'NONE')}}">
            <!-- SERIES -->
            <input type="hidden" id="s_{{$event_id}}_12345678_ats" value="{{(isset($filter12345678SERIES['tATSTally']) ? $filter12345678SERIES['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12345678_ou" value="{{(isset($filter12345678SERIES['tOUTally']) ? $filter12345678SERIES['tOUTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12345678_ats_2" value="{{(isset($filter12345678SERIES2['tATSTally']) ? $filter12345678SERIES2['tATSTally'] : 'NONE')}}">
            <input type="hidden" id="s_{{$event_id}}_12345678_ou_2" value="{{(isset($filter12345678SERIES2['tOUTally']) ? $filter12345678SERIES2['tOUTally'] : 'NONE')}}">








            <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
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

                            @php
// Define an array of filters and their replacements
$filters = [
    'OFF FAVORITE' => 'Off FAV',
    'OFF DOG' => 'Off DOG',
    'OFF HOME' => 'Off HOME',
    'OFF ROAD' => 'Off ROAD',
    'HOME' => 'Home',
    'AWAY' => 'Away',
    'FAVORITE' => 'Fav',
    'DOG' => 'Dog',
];

// Loop through each filter array and apply replacements
foreach ([
    &$filter3YTD['tAppliedFilter'], &$filter1YTD['tAppliedFilter'], 
    &$filter2YTD2['tAppliedFilter'], &$filter3YTD2['tAppliedFilter'], 
    &$filter4YTD['tAppliedFilter'], &$filter2YTD['tAppliedFilter'], 
    &$filter1YTD2['tAppliedFilter'], &$filter4YTD2['tAppliedFilter']
] as &$filter) {
    $filter = Str::replace(['|', 'ROAD', '_'], ["\n", 'AWAY', ' '], $filter);

    foreach ($filters as $search => $replace) {
        $filter = Str::replace($search, $replace, $filter);
    }
}

// Unset the reference variables to avoid potential issues
unset($filter);

                            @endphp
                            <!-- Filter 3,1 YTD  1 -->
                            <div class="d-flex justify-content-between align-items-start YTD">
<<<<<<< HEAD
                            <span class="d-block">
                            @php
                            $tAppliedFilter = str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY', ' '), $filter3YTD['tAppliedFilter']);
                            $containsVs = strpos($filter3YTD['tAppliedFilter'], 'vs') !== false;
                            @endphp

                            <b style="padding-left: 7px;">
                                @if ($containsVs)
                                NOT SET
                                @else
                                    {{ $tAppliedFilter }}
                                @endif
                                ---3
                            </b>
                                      
=======
                            <span class="d-block" style="width: 28% !important;text-align: left;">
                                        <b style="padding-left: 7px;">{{str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter3YTD['tAppliedFilter'])}}</b>
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="{{$event_id}}{{$rot1}}_03" @if ($containsVs) disabled @endif>
                                    <label class="custom-control-label" for="{{$event_id}}{{$rot1}}_03"></label>
                                </div>
                            </span>
                                <div class="">
                                    <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                   
                                </div>
<<<<<<< HEAD
                                <span class="d-block">
                                @php
                            $tAppliedFilter2 = str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY', ' '),  $filter1YTD['tAppliedFilter']);
                            $containsVs2 = strpos($filter1YTD['tAppliedFilter'], 'vs') !== false;
                            @endphp

                            <b style="padding-left: 7px;">
                                @if ($containsVs2)
                                NOT SET
                                @else
                                    {{ $tAppliedFilter2 }}
                                @endif
                                ---1
                            </b>
                                      
=======
                                <span class="d-block" style="text-align: right;width: 28% !important;">
                                        <b style="padding-left: 7px;">{{str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter1YTD['tAppliedFilter'])}}</b>
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="{{$event_id}}{{$rot1}}_01" @if ($containsVs2) disabled @endif>
                                    <label class="custom-control-label" for="{{$event_id}}{{$rot1}}_01"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
<<<<<<< HEAD
                            <div id="YTD_{{$event_id}}" class="YTD">
                                @if($containsVs == 0)
=======
                            <div id="ytd" class="" style="width: 28% !important;">
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <span id="ats_{{$event_id}}_3"  class="d-block">{{$filter3YTD['tATSTally']}} </span>
                                    <span id="ou_{{$event_id}}_3" class="d-block">{{$filter3YTD['tOUTally']}} </span>
                                @else
                                <span id="ats_{{$event_id}}_3"  class="d-block">0-0</span>
                                    <span id="ou_{{$event_id}}_3" class="d-block">0-0</span>
                                @endif
                                </div>
<<<<<<< HEAD
                                <div id="SERIES_{{$event_id}}" class="series">
                                @if($containsVs == 0)
                                    <span id="ats_{{$event_id}}_3s"  class="d-block">{{$filter3SERIES['tATSTally']}} </span>
=======
                                <div id="series" class="series" style="width: 28% !important;">
                                    <span id="ats_{{$event_id}}_3"  class="d-block">{{$filter3SERIES['tATSTally']}} </span>

>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <span id="ou_{{$event_id}}_3s" class="d-block">{{$filter3SERIES['tOUTally']}} </span>
                                @else
                                    <span id="ats_{{$event_id}}_3s"  class="d-block">0-0</span>
                                    <span id="ou_{{$event_id}}_3s" class="d-block">0-0</span>
                                @endif
                                </div>
                                <div class="" style="text-align: center;">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
<<<<<<< HEAD
                                <div id="YTD_{{$event_id}}_2">
                                @if($containsVs2 == 0)
=======
                                <div class="" style="width: 28% !important;    text-align: right;">
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <span id="ats_{{$event_id}}_1" class="d-block">{{$filter1YTD['tATSTally']}}</span>
                                    <span id="ou_{{$event_id}}_1"  class="d-block">{{$filter1YTD['tOUTally']}} </span>
                                @else
                                    <span id="ats_{{$event_id}}_1" class="d-block">0-0</span>
                                    <span id="ou_{{$event_id}}_1"  class="d-block">0-0 </span>
                                @endif
                                </div>
                                <div id="SERIES_{{$event_id}}_2" class="series">
                                @if($containsVs2 == 0)
                                    <span id="ats_{{$event_id}}_1s" class="d-block">{{$filter1SERIES['tATSTally']}}</span>
                                    <span id="ou_{{$event_id}}_1s"  class="d-block">{{$filter1SERIES['tOUTally']}} </span>
                                @else
                                    <span id="ats_{{$event_id}}_1s" class="d-block">0-0</span>
                                    <span id="ou_{{$event_id}}_1s"  class="d-block">0-0 </span>
                                @endif
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <!-- FILTER 2 YTD 2 -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">  
                        <div class="d-flex justify-content-between align-items-start">
<<<<<<< HEAD
                            <span class="d-block">
                            @php
                            $tAppliedFilter3 = str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY', ' '),  $filter2YTD2['tAppliedFilter']);
                            $containsVs3 = strpos($filter2YTD2['tAppliedFilter'], 'vs') !== false;
                            @endphp

                            <b style="padding-left: 7px;">
                                @if ($containsVs3)
                                NOT SET
                                @else
                                    {{ $tAppliedFilter3 }}
                                @endif
                                ---2/2
                            </b>
                                    
=======
                            <span class="d-block" style="width: 28% !important;text-align: left;">
                                        <b style="padding-left: 7px;">{{str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter2YTD2['tAppliedFilter'])}}</b>
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="{{$event_id}}{{$rot2}}_05" @if ($containsVs3) disabled @endif>
                                    <label class="custom-control-label" for="{{$event_id}}{{$rot2}}_05"></label>
                                </div>
                            </span>
                                <div class="">
               
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
<<<<<<< HEAD
                                <span class="d-block">
                                @php
                            $tAppliedFilter4 = str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY', ' '),  $filter3YTD2['tAppliedFilter']);
                            $containsVs4 = strpos($filter3YTD2['tAppliedFilter'], 'vs') !== false;
                            @endphp

                            <b style="padding-left: 7px;">
                                @if ($containsVs4)
                                NOT SET
                                @else
                                    {{ $tAppliedFilter4 }}
                                @endif
                                ---3/2
                            </b>
                                        
=======
                                <span class="d-block" style="text-align: right;width: 28% !important;">
                                        <b style="padding-left: 7px;">{{str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter3YTD2['tAppliedFilter'])}}</b>
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="{{$event_id}}{{$rot2}}_07"@if ($containsVs4) disabled @endif >
                                    <label class="custom-control-label" for="{{$event_id}}{{$rot2}}_07"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
<<<<<<< HEAD
                            <div id="YTD_{{$event_id}}_3">
                                    @if($containsVs3 == 0)
=======
                            <div class="" style="width: 28% !important;">
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <span id="ats_{{$event_id}}_5" class="d-block">{{$filter2YTD2['tATSTally']}}</span>
                                    <span id="ou_{{$event_id}}_5" class="d-block">{{$filter2YTD2['tOUTally']}}</span>
                                    @else
                                    <span id="ats_{{$event_id}}_5" class="d-block">0-0</span>
                                    <span id="ou_{{$event_id}}_5" class="d-block">0-0</span> 
                                    @endif
                                </div>
<<<<<<< HEAD
                                <div id="SERIES_{{$event_id}}_3" class="series">
                                    @if($containsVs3 == 0)
                                    <span id="ats_{{$event_id}}_5s" class="d-block">{{$filter2SERIES2['tATSTally']}}</span>
                                    <span id="ou_{{$event_id}}_5s" class="d-block">{{$filter2SERIES['tOUTally']}}</span>
                                    @else
                                    <span id="ats_{{$event_id}}_5s" class="d-block">0-0</span>
                                    <span id="ou_{{$event_id}}_5s" class="d-block">0-0</span>
                                    @endif
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div id="YTD_{{$event_id}}_4">
                                @if($containsVs4 == 0)
=======
                                <div class="" style="text-align: center;">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="" style="width: 28% !important;    text-align: right;">
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                <span id="ats_{{$event_id}}_7" class="d-block">{{$filter3YTD2['tATSTally']}}</span>
                                <span id="ou_{{$event_id}}_7"  class="d-block">{{$filter3YTD2['tOUTally']}}</span>
                                @else
                                <span id="ats_{{$event_id}}_7" class="d-block">0-0</span>
                                <span id="ou_{{$event_id}}_7"  class="d-block">0-0</span>
                                @endif
                                </div>
                                <div id="SERIES_{{$event_id}}_4" class="series">
                                @if($containsVs4 == 0)
                                <span id="ats_{{$event_id}}_7s" class="d-block">{{$filter3SERIES2['tATSTally']}}</span>
                                <span id="ou_{{$event_id}}_7s"  class="d-block">{{$filter3SERIES2['tOUTally']}}</span>
                                @else
                                <span id="ats_{{$event_id}}_7s" class="d-block">0-0</span>
                                <span id="ou_{{$event_id}}_7s"  class="d-block">0-0</span>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- FILTER 12 YTD 3 -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
<<<<<<< HEAD
                            <span class="d-block">
                            @php
                            $tAppliedFilter5 = str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY', ' '),  $filter4YTD['tAppliedFilter']);
                            $containsVs5 = strpos($filter4YTD['tAppliedFilter'], 'vs') !== false;
                            @endphp

                            <b style="padding-left: 7px;">
                                @if ($containsVs5)
                                NOT SET
                                @else
                                    {{ $tAppliedFilter5 }}
                                @endif
                                ---4
                            </b>
                                        <!-- <b style="padding-left: 7px;">{{ (str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter4YTD['tAppliedFilter']))}} --- 4</b> -->
=======
                            <span class="d-block" style="width: 28% !important;text-align: left;">
                                        <b style="padding-left: 7px;">{{ (str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter4YTD['tAppliedFilter']))}}</b>
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="{{$event_id}}{{$rot1}}_04" @if ($containsVs5) disabled @endif>
                                    <label class="custom-control-label" for="{{$event_id}}{{$rot1}}_04"></label>
                                </div>
                            </span>
                                <div class="">
                                <img src="{{$result1->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                 
                                </div>
<<<<<<< HEAD
                                <span class="d-block">
                                @php
                                $tAppliedFilter6 = str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY', ' '),  $filter2YTD['tAppliedFilter']);
                                $containsVs6 = strpos($filter2YTD['tAppliedFilter'], 'vs') !== false;
                                @endphp

                                <b style="padding-left: 7px;">
                                    @if ($containsVs6)
                                    NOT SET
                                    @else
                                        {{ $tAppliedFilter6 }}
                                    @endif
                                    ---2
                                </b>
                                        
=======
                                <span class="d-block" style="text-align: right;width: 28% !important;">
                                        <b style="padding-left: 7px;">{{ (str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter2YTD['tAppliedFilter']))}}</b>
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="{{$event_id}}{{$rot1}}_02" @if ($containsVs6) disabled @endif >
                                    <label class="custom-control-label" for="{{$event_id}}{{$rot1}}_02"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
<<<<<<< HEAD
                            <div id="YTD_{{$event_id}}_5">
                                @if($containsVs5 == 0) 
=======
                            <div class="" style="width: 28% !important;">
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                            <span id="ats_{{$event_id}}_4" class="d-block">{{$filter4YTD['tATSTally']}}</span>
                            <span id="ou_{{$event_id}}_4"  class="d-block">{{$filter4YTD['tOUTally']}}</span>
                            @else
                            <span id="ats_{{$event_id}}_4" class="d-block">0-0</span>
                            <span id="ou_{{$event_id}}_4"  class="d-block">0-0</span>
                            @endif
                                </div>
<<<<<<< HEAD
                                <div id="SERIES_{{$event_id}}_5" class="series">
                                @if($containsVs5 == 0) 
                            <span id="ats_{{$event_id}}_4s" class="d-block">{{$filter4SERIES['tATSTally']}}</span>
                            <span id="ou_{{$event_id}}_4s"  class="d-block">{{$filter4SERIES['tOUTally']}}</span>
                            @else
                            <span id="ats_{{$event_id}}_4s" class="d-block">0-0</span>
                            <span id="ou_{{$event_id}}_4s"  class="d-block">0-0</span>
                            @endif
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div id="YTD_{{$event_id}}_6">
                                @if ($containsVs6 == 0)
=======
                                <div class="" style="text-align: center;">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="" style="width: 28% !important;    text-align: right;">
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                <span id="ats_{{$event_id}}_2" class="d-block">{{$filter2YTD['tATSTally']}}</span>
                                <span id="ou_{{$event_id}}_2"  class="d-block">{{$filter2YTD['tOUTally']}}</span>
                                @else
                                <span id="ats_{{$event_id}}_2" class="d-block">0-0</span>
                                <span id="ou_{{$event_id}}_2"  class="d-block">0-0</span>
                                @endif
                                </div>
                                <div id="SERIES_{{$event_id}}_6" class="series">
                                @if ($containsVs6 == 0)
                                <span id="ats_{{$event_id}}_2s" class="d-block">{{$filter2SERIES['tATSTally']}}</span>
                                <span id="ou_{{$event_id}}_2s"  class="d-block">{{$filter2SERIES['tOUTally']}}</span>
                                @else
                                <span id="ats_{{$event_id}}_2s" class="d-block">0-0</span>
                                <span id="ou_{{$event_id}}_2s"  class="d-block">0-0</span>
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                    <!-- FILTER 13 YTD 4 -->
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 my-2 px-md-1 YTD">
                    <div class="d-flex">
                        <div class="card card-rounded pt-2 px-2 pb-3 w-100">     
                            <div class="d-flex justify-content-between align-items-start">
<<<<<<< HEAD
                            <span class="d-block">
                                 @php
                                $tAppliedFilter7 = str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY', ' '),  $filter1YTD2['tAppliedFilter']);
                                $containsVs7 = strpos($filter1YTD2['tAppliedFilter'], 'vs') !== false;
                                @endphp

                                <b style="padding-left: 7px;">
                                    @if ($containsVs7)
                                    NOT SET
                                    @else
                                        {{ $tAppliedFilter7 }}
                                    @endif
                                    ---1 /2
                                </b>
                                        
=======
                            <span class="d-block" style="width: 28% !important;text-align: left;">
                                        <b style="padding-left: 7px;">{{ (str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter1YTD2['tAppliedFilter']))}}</b>
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="{{$event_id}}{{$rot1}}_06" @if ($containsVs7) disabled @endif >
                                    <label class="custom-control-label" for="{{$event_id}}{{$rot1}}_06"></label>
                                </div>
                            </span>
                                <div class="">
                                
                                    <img src="{{$result2->logo}}" width="30" height="30" alt="" class=" d-block mx-auto">
                                </div>
<<<<<<< HEAD
                                <span class="d-block">
                                @php
                                $tAppliedFilter8 = str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY', ' '),  $filter4YTD2['tAppliedFilter']);
                                $containsVs8 = strpos($filter4YTD2['tAppliedFilter'], 'vs') !== false;
                                @endphp

                                <b style="padding-left: 7px;">
                                    @if ($containsVs8)
                                    NOT SET
                                    @else
                                        {{ $tAppliedFilter8 }}
                                    @endif
                                    ---4 /2
                                </b>
                                       
=======
                                <span class="d-block" style="text-align: right;width: 28% !important;">
                                        <b style="padding-left: 7px;">{{ (str_replace(array('|', 'ROAD', '_'), array("\n", 'AWAY',' '), $filter4YTD2['tAppliedFilter']))}}</b>
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                                    <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="{{$event_id}}{{$rot1}}_08" @if ($containsVs8) disabled @endif>
                                    <label class="custom-control-label" for="{{$event_id}}{{$rot1}}_08"></label>
                                </div>
                            </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
<<<<<<< HEAD
                            <div id="YTD_{{$event_id}}_7" >
                            @if($containsVs7 == 0)
=======
                            <div class="" style="width: 28% !important;">
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                            <span id="ats_{{$event_id}}_6" class="d-block">{{$filter1YTD2['tATSTally']}}</span>
                            <span id="ou_{{$event_id}}_6"  class="d-block">{{$filter1YTD2['tOUTally']}}</span>
                            @else
                            <span id="ats_{{$event_id}}_6" class="d-block">0-0</span>
                            <span id="ou_{{$event_id}}_6"  class="d-block">0-0</span>
                            @endif
                                </div>
<<<<<<< HEAD
                                <div id="SERIES_{{$event_id}}_7" class="series">
                            @if($containsVs7 == 0)
                            <span id="ats_{{$event_id}}_6s" class="d-block">{{$filter1SERIES2['tATSTally']}}</span>
                            <span id="ou_{{$event_id}}_6s"  class="d-block">{{$filter1SERIES2['tOUTally']}}</span>
                            @else
                            <span id="ats_{{$event_id}}_6s" class="d-block">0-0</span>
                            <span id="ou_{{$event_id}}_6s"  class="d-block">0-0</span>
                            @endif
                                </div>
                                <div class="">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div id="YTD_{{$event_id}}_8">
                                @if($containsVs8 == 0)
=======
                                <div class="" style="text-align: center;">
                                    <span class="d-block"><strong>ATS</strong></span>
                                    <span class="d-block"><strong>OU</strong></span>
                                </div>
                                <div class="" style="width: 28% !important;    text-align: right;">
>>>>>>> eed5dece6f602c69897a776acde7d4161fba6d2b
                            <span id="ats_{{$event_id}}_8" class="d-block">{{$filter4YTD2['tATSTally']}}</span>
                            <span id="ou_{{$event_id}}_8"  class="d-block">{{$filter4YTD2['tOUTally']}}</span>
                            @else
                            <span id="ats_{{$event_id}}_8" class="d-block">0-0</span>
                            <span id="ou_{{$event_id}}_8"  class="d-block">0-0</span>
                            @endif
                                </div>
                                <div id="SERIES_{{$event_id}}_8" class="series">
                            @if($containsVs8 == 0)
                            <span id="ats_{{$event_id}}_8s" class="d-block">{{$filter4SERIES2['tATSTally']}}</span>
                            <span id="ou_{{$event_id}}_8s"  class="d-block">{{$filter4SERIES2['tOUTally']}}</span>
                            @else
                            <span id="ats_{{$event_id}}_8s" class="d-block">0-0</span>
                            <span id="ou_{{$event_id}}_8s"  class="d-block">0-0</span>
                            @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
               
            
             
            
                <!-- ENNDSSS -->

                
            </div>
            <!-- FILTER 12 YTD -->

               

            <div class="d-flex justify-content-center mb-3">
                <div class="d-flex">
                    <button class="btn card" onclick="getAllCheckedCheckboxIds()">Apply Filters</button>
                    <button id="ytdbtn_{{$event_id}}" data-eventid="{{$event_id}}" class="btn card border-red" onclick="toggleDivYtd(this)">YTD</button>
                    <!-- <button class="btn card">1st H</button> -->
                    <button id="seriesbtn_{{$event_id}}" data-eventid="{{$event_id}}" class="btn card" onclick="toggleDivSeries(this)">Series</button>
                    <button class="btn card" onclick="clearAllCheckedCheckboxIds()">Clear</button>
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
                </div>
        </div>
        
        <!-- end ni -->
    @endforeach

  
   

       


   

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
                        

                    <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-4 mb-4 ">
                        <div class="single-upcoming-match" id="display1" style="cursor: pointer;">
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
										<span class="team-name"><b>PAW<br><p id="sdx1paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx1streak"></p></b></span>
									</div>
								</div>
							</div>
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
	                    </div> 
                    </div>

                    
                    <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-4 mb-4">
                        <div class="single-upcoming-match"  id="display2" style="cursor: pointer;">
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
										<span class="team-name"><b>PAW<br><p id="sdx2paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx2streak"></p></b></span>
									</div>
								</div>
							</div>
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
	                    </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-4 mb-4">
                        <div class="single-upcoming-match"  id="display3" style="cursor: pointer;">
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
										<span class="team-name"><b>PAW<br><p id="sdx3paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx3streak"></p></b></span>
									</div>
								</div>
							</div>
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
	                    </div>
                    </div>

                    <div class="col-12 col-sm-6 col-md-6 col-lg-6 rounded mt-4 mb-4">
                        <div class="single-upcoming-match"  id="display4" style="cursor: pointer;">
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
										<span class="team-name"><b>PAW<br><p id="sdx4paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx4streak"></p></b></span>
									</div>
								</div>
							</div>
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
	                    </div>
                    </div>

        
    </div>
    

    <div class="row mb-5 g-5 mobile-view">

    	<!-- 2nd mobile -->
                <div  id="display2_mobile" style="cursor: pointer;cursor: pointer;align-items: center;justify-content: center;display: flex;">  
                    <div class="page-container" style="width: 90%;">
                            <div class="page-container4">
                                <h1 class="page-text" id="sdx2_position_mobile">SEC CBB Top Play Early $$$</h1>
                            </div>
							<div class="page-container1">
                                <div class="page-container2" style="width: 33.33%;align-items: center !important;">
                                    <img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome3_mobile">
                                    <img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway3_mobile">
                                </div>
                                <div class="page-container3" style="width: 33.33%;">
                                    <div class="page-container6">
                                        <img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image3_mobile">
                                        <span class="page-text1"><b  id="sdx2FirstName_mobile"></b><br><b  id="sdx2LastName_mobile"></b></span>
                                    </div>
                                </div>
                                <div class="page-container3" style="width: 33.33%;">
                                    <div class="page-container7" style="width: 100%;margin-top: 10px !important;">
                                        <h2 class="page-text3" id="sdx2paw_mobile">$30</h2>
                                        <h1 class="page-text2"><p>STREAK</p><p   id="sdx2streak_mobile">24-6 NBA</p></h1>
                                    </div>
                                </div>
                            </div>
					</div>
				</div>
					<!-- 3rd mobile -->
					<div  id="display3_mobile"  style="cursor: pointer;cursor: pointer;align-items: center;justify-content: center;display: flex;">  
                        <div class="page-container" style="width: 90%;">
                                <div class="page-container4">
                                    <div class="page-container4"><h1 class="page-text"  id="sdx3_position_mobile"></h1></div>
                                </div>
                                <div class="page-container1">
                                    <div class="page-container2" style="width: 33.33%;align-items: center !important;">
                                    <img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome4_mobile">
                                    <img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway4_mobile">
                                    </div>
                                    <div class="page-container3" style="width: 33.33%;">
                                        <div class="page-container6">
                                        <img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image4_mobile">
                                        <span class="page-text1"><b  id="sdx3FirstName_mobile"></b><br><b  id="sdx3LastName_mobile"></b></span>
                                        </div>
                                    </div>
                                    <div class="page-container3" style="width: 33.33%;">
                                        <div class="page-container7" style="width: 100%;margin-top: 10px !important;">
                                        <h2 class="page-text3" id="sdx3paw_mobile">$30</h2>
                                        <h1 class="page-text2"><p>STREAK</p><p   id="sdx3streak_mobile">24-6 NBA</p></h1>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    
					</div>
					<!-- 4th mobile -->
					<div  id="display4_mobile"  style="cursor: pointer;cursor: pointer;align-items: center;justify-content: center;display: flex;">  
                        <div class="page-container" style="width: 90%;">
                                <div class="page-container4">
								<div class="page-container4"><h1 class="page-text"  id="sdx4_position_mobile"></h1></div>
                                </div>
                                <div class="page-container1">
                                    <div class="page-container2" style="width: 33.33%;align-items: center !important;">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome5_mobile">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway5_mobile">
                                    </div>
                                    <div class="page-container3" style="width: 33.33%;">
                                        <div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image5_mobile">
									<span class="page-text1"><b  id="sdx4FirstName_mobile"></b><br><b  id="sdx4LastName_mobile"></b></span>
                                        </div>
                                    </div>
                                    <div class="page-container3" style="width: 33.33%;">
                                        <div class="page-container7" style="width: 100%;margin-top: 10px !important;">
									<h2 class="page-text3" id="sdx4paw_mobile">$30</h2>
									<h1 class="page-text2"><p>STREAK</p><p   id="sdx4streak_mobile">24-6 NBA</p></h1>
                                        </div>
                                    </div>
                                </div>
                        </div>
					</div>
    
    </div>
</div>
</div>

</div>
<script>
  function toggleDivSeries(clickedButton) {
    var eventId = clickedButton.getAttribute("data-eventid");
    
    // Toggle series divs
    for (var i = 1; i <= 16; i++) {
        var seriesDiv = document.getElementById("SERIES_" + eventId + (i > 1 ? "_" + i : ""));
        if (seriesDiv) {
            seriesDiv.style.display = "block";
        }
    }
    
    // Toggle YTD divs
    for (var i = 1; i <= 16; i++) {
        var ytdDiv = document.getElementById("YTD_" + eventId + (i > 1 ? "_" + i : ""));
        if (ytdDiv) {
            ytdDiv.style.display = "none";
        }
    }
    
    var seriesButton = document.getElementById("seriesbtn_" + eventId);
    var ytdButton = document.getElementById("ytdbtn_" + eventId);
    ytdButton.classList.remove('border-red');
    seriesButton.classList.add('border-red');
}

function toggleDivYtd(clickedButton) {
    var eventId = clickedButton.getAttribute("data-eventid");
    
    // Toggle series divs
    for (var i = 1; i <= 16; i++) {
        var seriesDiv = document.getElementById("SERIES_" + eventId + (i > 1 ? "_" + i : ""));
        if (seriesDiv) {
            seriesDiv.style.display = "none";
        }
    }
    
    // Toggle YTD divs
    for (var i = 1; i <= 16; i++) {
        var ytdDiv = document.getElementById("YTD_" + eventId + (i > 1 ? "_" + i : ""));
        if (ytdDiv) {
            ytdDiv.style.display = "block";
        }
    }
    
    var seriesButton = document.getElementById("seriesbtn_" + eventId);
    var ytdButton = document.getElementById("ytdbtn_" + eventId);
    ytdButton.classList.add('border-red');
    seriesButton.classList.remove('border-red');
}

    function clearAllCheckedCheckboxIds() {
        var checkboxes = document.querySelectorAll('input[type="checkbox"]');

checkboxes.forEach(function(checkbox) {
    checkbox.checked = false;
});
var strongTags = document.querySelectorAll('strong');
    
    // Loop through each <strong> element and remove it from the DOM
    strongTags.forEach(function(tag) {
        // Replace the <strong> element with its content
        tag.replaceWith(...tag.childNodes);
    });

    }
    function getAllCheckedCheckboxIds() {
    var checkedIds = [];
    var modified =[];
// Array to store IDs of checked checkboxes
   
    // Select all checkbox elements
    var checkboxes = document.querySelectorAll('input[type="checkbox"]');
    
    // Iterate through each checkbox
    checkboxes.forEach(function(checkbox) {
        // Check if the checkbox is checked
        if (checkbox.checked) {
            // If checked, add its ID to the checkedIds array
            checkedIds.push(checkbox.id);
        }
    });
    
    console.log(checkedIds);
    var event_id = checkedIds.map(function(element) {
        // Modify each element by selecting the last character
        return element.slice(0, -6); // Selecting the last character
    });
    console.log(event_id[0]);
    modified = checkedIds.map(function(element) {
        // Modify each element by selecting the last character
        return element.slice(-2); // Selecting the last character
    });
    // Return array of IDs of checked checkboxes
    var lim = document.getElementById(event_id[0] + "_limcount");
    var lim2 = document.getElementById(event_id[0] + "_limcount2");
    var combi = modified.join("");

    

    var con;

if (combi.includes('05') || combi.includes('06') || combi.includes('07') || combi.includes('08')) {
    con = lim.value; // asign the number of roles without vs for [1] array
} else {
    con = lim2.value; // asign the number of roles without vs for [0] array
}
    alert(combi);
   if(con == 4)
   {

    switch (combi) {
        case "01":
         
        var ats1 = document.getElementById("ats_" + event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_" + event_id[0] + "_1"); 
        ats1.innerHTML = "<strong>" + ats1.innerHTML + "</strong>";
        ou1.innerHTML = "<strong>" + ou1.innerHTML + "</strong>";

        var inputAts5 = document.getElementById(event_id[0] + "_5_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_5_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';

        break;
        case "02":
        var ats2 = document.getElementById("ats_" + event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_" + event_id[0] + "_2"); 
        ats2.innerHTML = "<strong>" + ats2.innerHTML + "</strong>";
        ou2.innerHTML = "<strong>" + ou2.innerHTML + "</strong>";

        var inputAts6 = document.getElementById(event_id[0] + "_6_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_6_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';

        break;
        case "03":
        var ats3 = document.getElementById("ats_" + event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_" + event_id[0] + "_3"); 
        ats3.innerHTML = "<strong>" + ats3.innerHTML + "</strong>";
        ou3.innerHTML = "<strong>" + ou3.innerHTML + "</strong>";

        var inputAts7 = document.getElementById(event_id[0] + "_7_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_7_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';

        break;
        case "04":
        var ats4 = document.getElementById("ats_" + event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_" + event_id[0] + "_4"); 
        ats4.innerHTML = "<strong>" + ats4.innerHTML + "</strong>";
        ou4.innerHTML = "<strong>" + ou4.innerHTML + "</strong>";

        var inputAts8 = document.getElementById(event_id[0] + "_8_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_8_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';

        break;
  case "0301":
//   case "0507":
    //1
    // alert(event_id[0]);
        var inputAts1 = document.getElementById(event_id[0] + "_13_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_13_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //3
        var inputAts3 = document.getElementById(event_id[0] + "_13_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_13_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //6
        var inputAts5 = document.getElementById(event_id[0] + "_57_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_57_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_57_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_57_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';


        
// SERIES
//1

        var inputAts1s = document.getElementById("s_"+ event_id[0] + "_13_ats").value;
        var inputOu1s = document.getElementById("s_" + event_id[0] + "_13_ou").value;
       
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s + '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
    //3
        var inputAts3s = document.getElementById("s_"+ event_id[0] + "_13_ats").value;
        var inputOu3s = document.getElementById("s_"+ event_id[0] + "_13_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //5
        var inputAts5s = document.getElementById("s_" + event_id[0] + "_57_ats_2").value;
        var inputOu5s = document.getElementById("s_" + event_id[0] + "_57_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' +  inputAts5s+ '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_" + event_id[0] + "_57_ats_2").value;
        var inputOu7s = document.getElementById("s_" + event_id[0] + "_57_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';

            

    break;
  case "030104":
  case "050708":
   //1
       
        var inputAts1 = document.getElementById(event_id[0] + "_134_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_134_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //3
        var inputAts3 = document.getElementById(event_id[0] + "_134_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_134_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //4
        var inputAts4 = document.getElementById(event_id[0] + "_134_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_134_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
    //5
        var inputAts5 = document.getElementById(event_id[0] + "_578_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_578_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_578_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_578_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //8
         var inputAts8 = document.getElementById(event_id[0] + "_578_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_578_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';

    //1s
    var inputAts1s = document.getElementById("s_" + event_id[0] + "_134_ats").value;
        var inputOu1s = document.getElementById("s_" + event_id[0] + "_134_ou").value;
        
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
    //3s
        var inputAts3s = document.getElementById("s_"+event_id[0] + "_134_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_134_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //4s
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_134_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_134_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';
    //5s
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_578_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_578_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' +  inputAts5s+ '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s+ '</strong>';
    //7s
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_578_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_578_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //8s
         var inputAts8s = document.getElementById("s_"+event_id[0] + "_578_ats_2").value;
        var inputOu8s = document.getElementById("s_" + event_id[0] + "_578_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
    break;
  case "03010402":
  case "05070608":
    //1
       var inputAts1 = document.getElementById(event_id[0] + "_1234_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_1234_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //2
       var inputAts2 = document.getElementById(event_id[0] + "_1234_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_1234_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //3
        var inputAts3 = document.getElementById(event_id[0] + "_1234_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_134_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //4
        var inputAts4 = document.getElementById(event_id[0] + "_1234_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_134_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
    //5
        var inputAts5 = document.getElementById(event_id[0] + "_5678_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_5678_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
    //6
        var inputAts6 = document.getElementById(event_id[0] + "_5678_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_5678_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_5678_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_5678_ou").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //8
         var inputAts8 = document.getElementById(event_id[0] + "_5678_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_5678_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';

    //SERIES
     //1
     var inputAts1s = document.getElementById("s_"+event_id[0] + "_1234_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_1234_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
    //2
       var inputAts2s = document.getElementById("s_"+event_id[0] + "_1234_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_1234_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //3
        var inputAts3s = document.getElementById("s_"+event_id[0] + "_1234_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_1234_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //4
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_1234_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_1234_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';
    //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_5678_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_5678_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' +  inputAts5s+ '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s+ '</strong>';
    //6
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_5678_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_5678_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_5678_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_5678_ou").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //8
         var inputAts8s = document.getElementById("s_"+event_id[0] + "_5678_ats_2").value;
        var inputOu8s = document.getElementById("s_"+ event_id[0] + "_5678_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
    break;
    case "030402":
  
// alert("hjhjgj");
    //2
       var inputAts2 = document.getElementById(event_id[0] + "_234_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_234_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //3
        var inputAts3 = document.getElementById(event_id[0] + "_234_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_234_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //4
        var inputAts4 = document.getElementById(event_id[0] + "_234_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_234_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_678_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_678_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //6
        var inputAts6 = document.getElementById(event_id[0] + "_678_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_678_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';
    //8
        var inputAts8 = document.getElementById(event_id[0] + "_678_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_678_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';
    
    //SERIES
        var inputAts2s = document.getElementById("s_"+event_id[0] + "_234_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_234_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //3
        var inputAts3s = document.getElementById("s_"+event_id[0] + "_234_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_234_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //4
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_234_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_234_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_678_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_678_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //6
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_678_ats_2").value;
        var inputOu6s = document.getElementById("s_"+ event_id[0] + "_678_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
    //8
        var inputAts8s = document.getElementById("s_" + event_id[0] + "_678_ats_2").value;
        var inputOu8s = document.getElementById("s_"+ event_id[0] + "_678_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';

    break;
    //234_2
    case "070608":
        //7
       var inputAts6 = document.getElementById(event_id[0] + "_234_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_234_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';
    //6
        var inputAts7 = document.getElementById(event_id[0] + "_234_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_234_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //4
        var inputAts8 = document.getElementById(event_id[0] + "_234_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_234_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';
    //7
        var inputAts2 = document.getElementById(event_id[0] + "_678_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_678_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //6
        var inputAts3 = document.getElementById(event_id[0] + "_678_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_678_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //8
        var inputAts4 = document.getElementById(event_id[0] + "_678_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_678_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
    
    //SERIES
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_234_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_234_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
    //3
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_234_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_234_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //4
        var inputAts8s = document.getElementById("s_"+event_id[0] + "_234_ats_2").value;
        var inputOu8s = document.getElementById("s_"+event_id[0] + "_234_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
    //7
        var inputAts2s = document.getElementById("s_"+event_id[0] + "_678_ats_2").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_678_ou_2").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //6
        var inputAts3s = document.getElementById("s_"+event_id[0] + "_678_ats_2").value;
        var inputOu3s = document.getElementById("s_"+ event_id[0] + "_678_ou_2").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //8
        var inputAts4s = document.getElementById("s_" + event_id[0] + "_678_ats_2").value;
        var inputOu4s = document.getElementById("s_"+ event_id[0] + "_678_ou_2").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';
    break;
    case "0304":
     ///3
     var inputAts3 = document.getElementById(event_id[0] + "_34_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_34_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //4
        var inputAts4 = document.getElementById(event_id[0] + "_34_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_34_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_78_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_78_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //8
        var inputAts8 = document.getElementById(event_id[0] + "_78_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_78_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';
    //SERIES
    ///3
    var inputAts3s = document.getElementById("s_"+event_id[0] + "_34_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_34_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //4
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_34_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_34_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_78_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_78_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //8
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_78_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_78_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
    break;
    case "0708":
        var inputAts7 = document.getElementById(event_id[0] + "_34_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_34_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //4
        var inputAts8 = document.getElementById(event_id[0] + "_34_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_34_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';
    //7
        var inputAts3 = document.getElementById(event_id[0] + "_78_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_78_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //8
        var inputAts4 = document.getElementById(event_id[0] + "_78_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_78_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
    //SERIES
    ///3
    var inputAts7s = document.getElementById("s_"+event_id[0] + "_34_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_34_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //4
        var inputAts8s = document.getElementById("s_"+event_id[0] + "_34_ats_2").value;
        var inputOu8s = document.getElementById("s_"+event_id[0] + "_34_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
    //7
        var inputAts3s = document.getElementById("s_"+event_id[0] + "_78_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_78_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //8
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_78_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_78_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';
    break;
    case "0302":
   
      //2
      var inputAts2 = document.getElementById(event_id[0] + "_23_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_23_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //3
        var inputAts3 = document.getElementById(event_id[0] + "_23_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_23_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_67_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_67_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //6
    var inputAts6 = document.getElementById(event_id[0] + "_67_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_67_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';

    //SERIES
     //2
     var inputAts2s = document.getElementById("s_"+event_id[0] + "_23_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_23_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //3
        var inputAts3s = document.getElementById("s_"+event_id[0] + "_23_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_23_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_67_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_67_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //6
    var inputAts6s = document.getElementById("s_"+event_id[0] + "_67_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_67_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';    
    break;
    case "0706":
          //2
      var inputAts6 = document.getElementById(event_id[0] + "_23_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_23_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';
    //3
        var inputAts7 = document.getElementById(event_id[0] + "_23_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_23_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //7
        var inputAts2 = document.getElementById(event_id[0] + "_67_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_67_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //6
    var inputAts3 = document.getElementById(event_id[0] + "_67_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_67_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';

    //SERIES
     //2
     var inputAts6s = document.getElementById("s_"+event_id[0] + "_23_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_23_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
    //3
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_23_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_23_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //7
        var inputAts2s = document.getElementById("s_"+event_id[0] + "_67_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_67_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //6
    var inputAts3s = document.getElementById("s_"+event_id[0] + "_67_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_67_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';  
    break; 
    case "0104":
   
        
       ///1
       var inputAts1 = document.getElementById(event_id[0] + "_14_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_14_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //4
        var inputAts4 = document.getElementById(event_id[0] + "_14_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_14_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
    //5
        var inputAts5 = document.getElementById(event_id[0] + "_58_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_58_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
    //8
        var inputAts8 = document.getElementById(event_id[0] + "_58_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_58_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';
//SERIES
 ///1
 var inputAts1s = document.getElementById("s_"+event_id[0] + "_14_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_14_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
    //4
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_14_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_14_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';
    //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_58_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_58_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' +  inputAts5s+ '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s+ '</strong>';
    //8
        var inputAts8s = document.getElementById("s_"+event_id[0] + "_58_ats_2").value;
        var inputOu8s = document.getElementById("s_"+event_id[0] + "_58_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
        
    break;
    case "0508":
        var inputAts5 = document.getElementById(event_id[0] + "_14_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_14_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
    //4
        var inputAts8 = document.getElementById(event_id[0] + "_14_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_14_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';
    //5
        var inputAts1 = document.getElementById(event_id[0] + "_58_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_58_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //8
        var inputAts4 = document.getElementById(event_id[0] + "_58_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_58_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
//SERIES
 ///1
 var inputAts5s = document.getElementById("s_"+event_id[0] + "_14_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_14_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' +  inputAts5s+ '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s+ '</strong>';
    //4
        var inputAts8s = document.getElementById("s_"+event_id[0] + "_14_ats_2").value;
        var inputOu8s = document.getElementById("s_"+event_id[0] + "_14_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
    //5
        var inputAts1s = document.getElementById("s_"+event_id[0] + "_58_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_58_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
    //8
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_58_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_58_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>'; 
    break;
    case "010402":

     ///1
     var inputAts1 = document.getElementById(event_id[0] + "_124_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_124_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //4
        var inputAts4 = document.getElementById(event_id[0] + "_124_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_124_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';

    //2
         var inputAts2 = document.getElementById(event_id[0] + "_124_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_124_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';

    //5
        var inputAts5 = document.getElementById(event_id[0] + "_568_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_568_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
    //6
        var inputAts6 = document.getElementById(event_id[0] + "_568_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_568_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';
    //8
        var inputAts8 = document.getElementById(event_id[0] + "_568_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_568_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';
    //SERIES
    ///1
    var inputAts1s = document.getElementById("s_"+event_id[0] + "_124_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_124_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
    //4
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_124_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_124_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';

    //2
         var inputAts2s = document.getElementById("s_"+event_id[0] + "_124_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_124_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';

    //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_568_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_568_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' +  inputAts5s+ '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s+ '</strong>';
    //6
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_568_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_568_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
    //8
        var inputAts8s = document.getElementById("s_"+event_id[0] + "_568_ats_2").value;
        var inputOu8s = document.getElementById("s_"+event_id[0] + "_568_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
    break;
  
    case "070608":
          ///1
     var inputAts7 = document.getElementById(event_id[0] + "_124_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_124_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //4
        var inputAts6 = document.getElementById(event_id[0] + "_124_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_124_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';

    //2
         var inputAts8 = document.getElementById(event_id[0] + "_124_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_124_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';

    //5
        var inputAts1 = document.getElementById(event_id[0] + "_568_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_568_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //6
        var inputAts2 = document.getElementById(event_id[0] + "_568_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_568_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //8
        var inputAts4 = document.getElementById(event_id[0] + "_568_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_568_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';
    //SERIES
    ///1
    var inputAts1s = document.getElementById("s_"+event_id[0] + "_124_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_124_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
    //4
        var inputAts4s = document.getElementById("s_"+event_id[0] + "_124_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_124_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';

    //2
         var inputAts2s = document.getElementById("s_"+event_id[0] + "_124_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_124_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';

    //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_568_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_568_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' +  inputAts5s+ '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s+ '</strong>';
    //6
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_568_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_568_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
    //8
        var inputAts8s = document.getElementById("s_"+event_id[0] + "_568_ats_2").value;
        var inputOu8s = document.getElementById("s_"+event_id[0] + "_568_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
    break;
    case "0102":
   
        //1
        var inputAts1 = document.getElementById(event_id[0] + "_12_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_12_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
        //2
        var inputAts2 = document.getElementById(event_id[0] + "_12_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_12_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' + inputAts2 + '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2 + '</strong>';
        //5
        var inputAts5 = document.getElementById(event_id[0] + "_56_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_56_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML ='<strong>' + inputAts5 + '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5 + '</strong>';
          //6
          var inputAts6 = document.getElementById(event_id[0] + "_67_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_67_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' +  inputOu6+ '</strong>';

    // SERIES
    //1
    var inputAts1s = document.getElementById("s_"+event_id[0] + "_12_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_12_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
        //2
        var inputAts2s = document.getElementById("s_"+event_id[0] + "_12_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_12_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' + inputAts2s + '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s + '</strong>';
        //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_56_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_56_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML ='<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
          //6
          var inputAts6s = document.getElementById("s_"+event_id[0] + "_56_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_56_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>';
    break;

    case "0506":

               //1
        var inputAts5 = document.getElementById(event_id[0] + "_12_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_12_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
        //2
        var inputAts6 = document.getElementById(event_id[0] + "_12_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_12_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6 + '</strong>';
        //5
        var inputAts1 = document.getElementById(event_id[0] + "_56_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_56_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML ='<strong>' + inputAts1 + '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1 + '</strong>';
          //6
          var inputAts2 = document.getElementById(event_id[0] + "_56_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_56_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' + inputAts2 + '</strong>';
        ou2.innerHTML = '<strong>' +  inputOu2+ '</strong>';

    // SERIES
    //1
    var inputAts6s = document.getElementById("s_"+event_id[0] + "_12_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_12_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
        //2
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_12_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_12_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
        //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_56_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_56_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML ='<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
          //6
          var inputAts6s = document.getElementById("s_"+event_id[0] + "_56_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_56_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>'; 
    break;

    case "0402":
    //4
    var inputAts4 = document.getElementById(event_id[0] + "_24_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_24_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' +  inputAts4+ '</strong>';
        ou4.innerHTML = '<strong>' + inputOu4+ '</strong>';

    //2
         var inputAts2 = document.getElementById(event_id[0] + "_24_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_24_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
        //8
        var inputAts8 = document.getElementById(event_id[0] + "_68_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_68_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML ='<strong>' + inputAts8 + '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8 + '</strong>';
          //6
          var inputAts6 = document.getElementById(event_id[0] + "_68_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_68_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' +  inputOu6+ '</strong>';

    // SERIES
    var inputAts4s = document.getElementById("s_"+event_id[0] + "_24_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_24_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' +  inputAts4s+ '</strong>';
        ou4s.innerHTML = '<strong>' + inputOu4s+ '</strong>';

    //2
         var inputAts2s = document.getElementById("s_"+event_id[0] + "_24_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_24_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
        //8
        var inputAts8s = document.getElementById("s_"+event_id[0] + "_68_ats_2").value;
        var inputOu8s = document.getElementById("s_"+event_id[0] + "_68_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML ='<strong>' + inputAts8s + '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s + '</strong>';
          //6
          var inputAts6s = document.getElementById("s_"+event_id[0] + "_68_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_68_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>';
    break;
    case "0608":
    //4
    var inputAts6 = document.getElementById(event_id[0] + "_24_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_24_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';

    //2
         var inputAts8 = document.getElementById(event_id[0] + "_24_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_24_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';
        //8
        var inputAts2 = document.getElementById(event_id[0] + "_68_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_68_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML ='<strong>' + inputAts2 + '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2 + '</strong>';
          //6
          var inputAts4 = document.getElementById(event_id[0] + "_68_ats").value;
        var inputOu4 = document.getElementById(event_id[0] + "_68_ou").value;
        var ats4 = document.getElementById("ats_"+ event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_"+ event_id[0] + "_4"); 
        ats4.innerHTML = '<strong>' + inputAts4 + '</strong>';
        ou4.innerHTML = '<strong>' +  inputOu4+ '</strong>';

    // SERIES
    var inputAts6s = document.getElementById("s_"+event_id[0] + "_24_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_24_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';

    //2
         var inputAts8s = document.getElementById("s_"+event_id[0] + "_24_ats_2").value;
        var inputOu8s = document.getElementById("s_"+event_id[0] + "_24_ou_2").value;
        var ats8s = document.getElementById("ats_"+ event_id[0] + "_8s"); 
        var ou8s = document.getElementById("ou_"+ event_id[0] + "_8s"); 
        ats8s.innerHTML = '<strong>' +  inputAts8s+ '</strong>';
        ou8s.innerHTML = '<strong>' + inputOu8s+ '</strong>';
        //8
        var inputAts2s = document.getElementById("s_"+event_id[0] + "_68_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_68_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML ='<strong>' + inputAts2s + '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s + '</strong>';
          //6
          var inputAts4s = document.getElementById("s_"+event_id[0] + "_68_ats").value;
        var inputOu4s = document.getElementById("s_"+event_id[0] + "_68_ou").value;
        var ats4s = document.getElementById("ats_"+ event_id[0] + "_4s"); 
        var ou4s = document.getElementById("ou_"+ event_id[0] + "_4s"); 
        ats4s.innerHTML = '<strong>' + inputAts4s + '</strong>';
        ou4s.innerHTML = '<strong>' +  inputOu4s+ '</strong>';
    break;
    case "030102":
    case "050706":
      //1
        var inputAts1 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //3

    //2
         var inputAts2 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //3
         var inputAts3 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //5
        var inputAts5 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML ='<strong>' + inputAts5 + '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5 + '</strong>';
    //6
        var inputAts6 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' +  inputOu6+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' + inputAts7 + '</strong>';
        ou7.innerHTML = '<strong>' +  inputOu7+ '</strong>';
    //SERIES
     //1
     var inputAts1s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';

    //2
         var inputAts2s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //3
         var inputAts3s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML ='<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
    //6
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' + inputAts7s + '</strong>';
        ou7s.innerHTML = '<strong>' +  inputOu7s+ '</strong>';
    break;
    case "030102":
      //1
    var inputAts1 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';

    //2
         var inputAts2 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //3
         var inputAts3 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //5
        var inputAts5 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML ='<strong>' + inputAts5 + '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5 + '</strong>';
    //6
        var inputAts6 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' +  inputOu6+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' + inputAts7 + '</strong>';
        ou7.innerHTML = '<strong>' +  inputOu7+ '</strong>';
    //SERIES
     //1
     var inputAts1s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';

    //2
         var inputAts2s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //3
         var inputAts3s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML ='<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
    //6
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' + inputAts7s + '</strong>';
        ou7s.innerHTML = '<strong>' +  inputOu7s+ '</strong>';
    break;




  default:
    console.log("Unknown COmbi.");
}

   }
   if(con == 3)
   {

    switch (combi) {
        case "01":
         
        var ats1 = document.getElementById("ats_" + event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_" + event_id[0] + "_1"); 
        ats1.innerHTML = "<strong>" + ats1.innerHTML + "</strong>";
        ou1.innerHTML = "<strong>" + ou1.innerHTML + "</strong>";

        var inputAts5 = document.getElementById(event_id[0] + "_5_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_5_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';

        break;
        case "02":
        var ats2 = document.getElementById("ats_" + event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_" + event_id[0] + "_2"); 
        ats2.innerHTML = "<strong>" + ats2.innerHTML + "</strong>";
        ou2.innerHTML = "<strong>" + ou2.innerHTML + "</strong>";

        var inputAts6 = document.getElementById(event_id[0] + "_6_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_6_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';

        break;
        case "03":
        var ats3 = document.getElementById("ats_" + event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_" + event_id[0] + "_3"); 
        ats3.innerHTML = "<strong>" + ats3.innerHTML + "</strong>";
        ou3.innerHTML = "<strong>" + ou3.innerHTML + "</strong>";

        var inputAts7 = document.getElementById(event_id[0] + "_7_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_7_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';

        break;
        case "04":
        var ats4 = document.getElementById("ats_" + event_id[0] + "_4"); 
        var ou4 = document.getElementById("ou_" + event_id[0] + "_4"); 
        ats4.innerHTML = "<strong>" + ats4.innerHTML + "</strong>";
        ou4.innerHTML = "<strong>" + ou4.innerHTML + "</strong>";

        var inputAts8 = document.getElementById(event_id[0] + "_8_ats_2").value;
        var inputOu8 = document.getElementById(event_id[0] + "_8_ou_2").value;
        var ats8 = document.getElementById("ats_"+ event_id[0] + "_8"); 
        var ou8 = document.getElementById("ou_"+ event_id[0] + "_8"); 
        ats8.innerHTML = '<strong>' +  inputAts8+ '</strong>';
        ou8.innerHTML = '<strong>' + inputOu8+ '</strong>';

        break;
  case "0301":
//   case "0507":
    //1
    // alert(event_id[0]);
        var inputAts1 = document.getElementById(event_id[0] + "_13_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_13_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //3
        var inputAts3 = document.getElementById(event_id[0] + "_13_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_13_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //6
        var inputAts5 = document.getElementById(event_id[0] + "_46_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_46_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_46_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_46_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';


        
// SERIES
//1

        var inputAts1s = document.getElementById("s_"+ event_id[0] + "_13_ats").value;
        var inputOu1s = document.getElementById("s_" + event_id[0] + "_13_ou").value;
       
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s + '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
    //3
        var inputAts3s = document.getElementById("s_"+ event_id[0] + "_13_ats").value;
        var inputOu3s = document.getElementById("s_"+ event_id[0] + "_13_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //5
        var inputAts5s = document.getElementById("s_" + event_id[0] + "_46_ats_2").value;
        var inputOu5s = document.getElementById("s_" + event_id[0] + "_46_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' +  inputAts5s+ '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_" + event_id[0] + "_46_ats_2").value;
        var inputOu7s = document.getElementById("s_" + event_id[0] + "_46_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';

            

    break;
 
    case "0302":
   
      //2
      var inputAts2 = document.getElementById(event_id[0] + "_23_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_23_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //3
        var inputAts3 = document.getElementById(event_id[0] + "_23_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_23_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_67_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_67_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //6
    var inputAts6 = document.getElementById(event_id[0] + "_67_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_67_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';

    //SERIES
     //2
     var inputAts2s = document.getElementById("s_"+event_id[0] + "_23_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_23_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //3
        var inputAts3s = document.getElementById("s_"+event_id[0] + "_23_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_23_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_67_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_67_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //6
    var inputAts6s = document.getElementById("s_"+event_id[0] + "_67_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_67_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';    
    break;
    case "0706":
          //2
      var inputAts6 = document.getElementById(event_id[0] + "_23_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_23_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' +  inputAts6+ '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6+ '</strong>';
    //3
        var inputAts7 = document.getElementById(event_id[0] + "_23_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_23_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' +  inputAts7+ '</strong>';
        ou7.innerHTML = '<strong>' + inputOu7+ '</strong>';
    //7
        var inputAts2 = document.getElementById(event_id[0] + "_67_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_67_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //6
    var inputAts3 = document.getElementById(event_id[0] + "_67_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_67_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';

    //SERIES
     //2
     var inputAts6s = document.getElementById("s_"+event_id[0] + "_23_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_23_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
    //3
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_23_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_23_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' +  inputAts7s+ '</strong>';
        ou7s.innerHTML = '<strong>' + inputOu7s+ '</strong>';
    //7
        var inputAts2s = document.getElementById("s_"+event_id[0] + "_67_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_67_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //6
    var inputAts3s = document.getElementById("s_"+event_id[0] + "_67_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_67_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';  
    break; 
    
    case "0102":
   
        //1
        var inputAts1 = document.getElementById(event_id[0] + "_12_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_12_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
        //2
        var inputAts2 = document.getElementById(event_id[0] + "_12_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_12_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' + inputAts2 + '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2 + '</strong>';
        //5
        var inputAts5 = document.getElementById(event_id[0] + "_56_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_56_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML ='<strong>' + inputAts5 + '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5 + '</strong>';
          //6
          var inputAts6 = document.getElementById(event_id[0] + "_67_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_67_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' +  inputOu6+ '</strong>';

    // SERIES
    //1
    var inputAts1s = document.getElementById("s_"+event_id[0] + "_12_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_12_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';
        //2
        var inputAts2s = document.getElementById("s_"+event_id[0] + "_12_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_12_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' + inputAts2s + '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s + '</strong>';
        //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_56_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_56_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML ='<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
          //6
          var inputAts6s = document.getElementById("s_"+event_id[0] + "_56_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_56_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>';
    break;

    case "0506":

               //1
        var inputAts5 = document.getElementById(event_id[0] + "_12_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_12_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML = '<strong>' +  inputAts5+ '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5+ '</strong>';
        //2
        var inputAts6 = document.getElementById(event_id[0] + "_12_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_12_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' + inputOu6 + '</strong>';
        //5
        var inputAts1 = document.getElementById(event_id[0] + "_56_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_56_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML ='<strong>' + inputAts1 + '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1 + '</strong>';
          //6
          var inputAts2 = document.getElementById(event_id[0] + "_56_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_56_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' + inputAts2 + '</strong>';
        ou2.innerHTML = '<strong>' +  inputOu2+ '</strong>';

    // SERIES
    //1
    var inputAts6s = document.getElementById("s_"+event_id[0] + "_12_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_12_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' +  inputAts6s+ '</strong>';
        ou6s.innerHTML = '<strong>' + inputOu6s+ '</strong>';
        //2
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_12_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_12_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML = '<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
        //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_56_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_56_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML ='<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
          //6
          var inputAts6s = document.getElementById("s_"+event_id[0] + "_56_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_56_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>'; 
    break;

    
    case "030102":
    case "050706":
      //1
        var inputAts1 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';
    //3

    //2
         var inputAts2 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //3
         var inputAts3 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //5
        var inputAts5 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML ='<strong>' + inputAts5 + '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5 + '</strong>';
    //6
        var inputAts6 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' +  inputOu6+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' + inputAts7 + '</strong>';
        ou7.innerHTML = '<strong>' +  inputOu7+ '</strong>';
    //SERIES
     //1
     var inputAts1s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';

    //2
         var inputAts2s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //3
         var inputAts3s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML ='<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
    //6
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' + inputAts7s + '</strong>';
        ou7s.innerHTML = '<strong>' +  inputOu7s+ '</strong>';
    break;
    case "030102":
      //1
    var inputAts1 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu1 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats1 = document.getElementById("ats_"+ event_id[0] + "_1"); 
        var ou1 = document.getElementById("ou_"+ event_id[0] + "_1"); 
        ats1.innerHTML = '<strong>' +  inputAts1+ '</strong>';
        ou1.innerHTML = '<strong>' + inputOu1+ '</strong>';

    //2
         var inputAts2 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu2 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats2 = document.getElementById("ats_"+ event_id[0] + "_2"); 
        var ou2 = document.getElementById("ou_"+ event_id[0] + "_2"); 
        ats2.innerHTML = '<strong>' +  inputAts2+ '</strong>';
        ou2.innerHTML = '<strong>' + inputOu2+ '</strong>';
    //3
         var inputAts3 = document.getElementById(event_id[0] + "_123_ats").value;
        var inputOu3 = document.getElementById(event_id[0] + "_123_ou").value;
        var ats3 = document.getElementById("ats_"+ event_id[0] + "_3"); 
        var ou3 = document.getElementById("ou_"+ event_id[0] + "_3"); 
        ats3.innerHTML = '<strong>' +  inputAts3+ '</strong>';
        ou3.innerHTML = '<strong>' + inputOu3+ '</strong>';
    //5
        var inputAts5 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu5 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats5 = document.getElementById("ats_"+ event_id[0] + "_5"); 
        var ou5 = document.getElementById("ou_"+ event_id[0] + "_5"); 
        ats5.innerHTML ='<strong>' + inputAts5 + '</strong>';
        ou5.innerHTML = '<strong>' + inputOu5 + '</strong>';
    //6
        var inputAts6 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu6 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats6 = document.getElementById("ats_"+ event_id[0] + "_6"); 
        var ou6 = document.getElementById("ou_"+ event_id[0] + "_6"); 
        ats6.innerHTML = '<strong>' + inputAts6 + '</strong>';
        ou6.innerHTML = '<strong>' +  inputOu6+ '</strong>';
    //7
        var inputAts7 = document.getElementById(event_id[0] + "_567_ats_2").value;
        var inputOu7 = document.getElementById(event_id[0] + "_567_ou_2").value;
        var ats7 = document.getElementById("ats_"+ event_id[0] + "_7"); 
        var ou7 = document.getElementById("ou_"+ event_id[0] + "_7"); 
        ats7.innerHTML = '<strong>' + inputAts7 + '</strong>';
        ou7.innerHTML = '<strong>' +  inputOu7+ '</strong>';
    //SERIES
     //1
     var inputAts1s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu1s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats1s = document.getElementById("ats_"+ event_id[0] + "_1s"); 
        var ou1s = document.getElementById("ou_"+ event_id[0] + "_1s"); 
        ats1s.innerHTML = '<strong>' +  inputAts1s+ '</strong>';
        ou1s.innerHTML = '<strong>' + inputOu1s+ '</strong>';

    //2
         var inputAts2s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu2s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats2s = document.getElementById("ats_"+ event_id[0] + "_2s"); 
        var ou2s = document.getElementById("ou_"+ event_id[0] + "_2s"); 
        ats2s.innerHTML = '<strong>' +  inputAts2s+ '</strong>';
        ou2s.innerHTML = '<strong>' + inputOu2s+ '</strong>';
    //3
         var inputAts3s = document.getElementById("s_"+event_id[0] + "_123_ats").value;
        var inputOu3s = document.getElementById("s_"+event_id[0] + "_123_ou").value;
        var ats3s = document.getElementById("ats_"+ event_id[0] + "_3s"); 
        var ou3s = document.getElementById("ou_"+ event_id[0] + "_3s"); 
        ats3s.innerHTML = '<strong>' +  inputAts3s+ '</strong>';
        ou3s.innerHTML = '<strong>' + inputOu3s+ '</strong>';
    //5
        var inputAts5s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu5s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats5s = document.getElementById("ats_"+ event_id[0] + "_5s"); 
        var ou5s = document.getElementById("ou_"+ event_id[0] + "_5s"); 
        ats5s.innerHTML ='<strong>' + inputAts5s + '</strong>';
        ou5s.innerHTML = '<strong>' + inputOu5s + '</strong>';
    //6
        var inputAts6s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu6s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats6s = document.getElementById("ats_"+ event_id[0] + "_6s"); 
        var ou6s = document.getElementById("ou_"+ event_id[0] + "_6s"); 
        ats6s.innerHTML = '<strong>' + inputAts6s + '</strong>';
        ou6s.innerHTML = '<strong>' +  inputOu6s+ '</strong>';
    //7
        var inputAts7s = document.getElementById("s_"+event_id[0] + "_567_ats_2").value;
        var inputOu7s = document.getElementById("s_"+event_id[0] + "_567_ou_2").value;
        var ats7s = document.getElementById("ats_"+ event_id[0] + "_7s"); 
        var ou7s = document.getElementById("ou_"+ event_id[0] + "_7s"); 
        ats7s.innerHTML = '<strong>' + inputAts7s + '</strong>';
        ou7s.innerHTML = '<strong>' +  inputOu7s+ '</strong>';
    break;




  default:
    console.log("Unknown COmbi.");
}
   }
 
}
// console.log(modified);
// function handleCheckboxClick(checkbox) {
//     // Get the ID of the clicked checkbox
//     var checkboxId = checkbox.id;
    
//     // Perform actions based on the checkbox ID or other attributes
//     console.log("Checkbox clicked: " + checkboxId);
//     var hiddenValue = document.getElementById("hid_" + checkboxId).value;
//     // Example: You can also check if the checkbox is checked or not
//     if (checkbox.checked) {
//         console.log("Checkbox is checked.");
        
//         var mySpan = document.getElementById("span_"+checkboxId); 
//         // console.log("Span element:", mySpan);// Assuming the span ID is derived from the checkbox ID

// // Populate the span with text using innerText property

// mySpan.innerHTML = "<b>New Value</b>";
//     } else {
//         var mySpan = document.getElementById("span_"+checkboxId); 
//         mySpan.innerHTML = hiddenValue;
//         console.log("Checkbox is unchecked.");
//     }
// }
</script>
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



				if(data.sdx1FirstName === 'ADS1')
				{
					if (isMobileDevice()) {
						$('#ads1_image').attr('src', '/img/'+ data.loc1 +  'mobile_' + data.sdx1FirstName + '.png').on('error', function() {
							console.error('Error loading maincapper image:',  '/img/'+ data.loc1 +  data.sdx1FirstName + '.png');
						});
					} else {
						$('#ads1_image').attr('src', '/img/'+ data.loc1 + data.sdx1FirstName + '.png').on('error', function() {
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
				if(data.sdx2FirstName === 'ADS2')
				{
					if (isMobileDevice()) {
						$('#ads2_image').attr('src', '/img/'+ data.loc2 +'mobile_' + data.sdx2FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc2 +  data.sdx1FirstName + '.png');
					});
					} else {
						$('#ads2_image').attr('src', '/img/'+ data.loc2 +'' + data.sdx2FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc2 +  data.sdx1FirstName + '.png');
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
				if(data.sdx3FirstName === 'ADS3')
				{
					if (isMobileDevice()) {
					$('#ads3_image').attr('src', '/img/'+ data.loc3 +'mobile_' + data.sdx3FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc3 +  data.sdx1FirstName + '.png');
					});
					} else {
					$('#ads3_image').attr('src', '/img/'+ data.loc3 +'' + data.sdx3FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc3 +  data.sdx1FirstName + '.png');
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
				if(data.sdx4FirstName === 'ADS4')
				{
					if (isMobileDevice()) {
					$('#ads4_image').attr('src', '/img/'+ data.loc4 +'mobile_' + data.sdx4FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc4 +  data.sdx1FirstName + '.png');
					});
					} else {
					$('#ads4_image').attr('src', '/img/'+ data.loc4 +'' + data.sdx4FirstName + '.png').on('error', function() {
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

				if (!data.home1location) {
					// Get the image element with id=teamhome2
					var image = document.getElementById('teamhome2');
					// Set the width and height attributes to 140
					image.width = 100;
					image.height = 100;
				}
				if (!data.away1location) {
					// Get the image element with id=teamhome2
					var image = document.getElementById('teamaway2');
					// Set the width and height attributes to 140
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