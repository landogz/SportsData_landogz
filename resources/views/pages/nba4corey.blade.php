@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">


<style>
    .nba-text044,.nba-text048,.nba-text045,.nba-text052,.nba-text053{
        font-size: 21px !important;
    }
   body{
     font-family: 'Times New Roman', sans-serif;
                                                
   }
   h1, h2, h3, h4, h5, h6,span {
    font-family: 'Times New Roman', sans-serif;
}
   span a{
    font-family: 'Times New Roman', sans-serif;
}
.sports-data-header {
    background-image: url(/img/helmets/matchup.png);
    background-position: center;
    background-size: contain;
    background-repeat: no-repeat;
    padding: 4.5rem 7rem;
    display: flex;
}
.sports-data-header h2 {
    color: white;
    text-align: center;
    padding-top: 0px;
    font-size: 40px;
    margin: 10px 0px;
}

.sports-data-header span{
    color:white;
    font-weight: 900;
    font-size: 21px;
    text-align: center;
}
.sports-flex-start {
    display: flex;
    align-content: center;
    flex-direction: column;
    justify-content: space-between;
    align-items: start;
}
.sports-flex-center{
    align-content: center;
    justify-items: center !important;
    text-align: center;
}
.sports-flex-center span{
   text-align: center;
}
.sports-flex-end{
    display: flex;
    align-items: end;
    flex-direction: column;
    justify-content: space-between;
}
a:hover{
   color:#f28500;
}
.nba-container{
       overflow: hidden;
}
.nba-container01 {
    padding: 0px;
}
.nba-container08,.nba-container09,.nba-container10,.nba-container11,.nba-container12,.nba-container13,.nba-container14,.nba-container15
 {
    width: 11.11%;
    height: 30px;
   padding-top: 25px;
   padding-bottom: 25px;
   justify-content: center;
}
.nba-container19,.nba-container20,.nba-container21,.nba-container22,.nba-container23,.nba-container24,.nba-container25{
   width: 11.11%;
   height: 30px;
   padding-top: 25px;
   padding-bottom: 25px;
   justify-content: center;
   border-width: 1px !important;
   border-color: #cbccce;
}
.nba-container06 {
    gap: 0px;
}
.nba-container18 {
    height: 30px;
    margin-top: 10px;
    margin-bottom: 10px;
}
.nba-container07 {   
   height: 40px;
    margin-top: 20px;
    margin-bottom: 0px;
    position: relative;
}
.nba-container07::after {
    content: '';
    position: absolute;
    top: 2px;
    left: 2px;
    right: 2px;
    bottom: 2px;
    border: 3px solid white;
    border-radius: 0px;
    pointer-events: none;
}
.nba-image1 {
    width: 30px;
    height: 30px;
    object-fit: cover;
}
.nba-image-header {
    width: 50px;
    height: 50px;
    object-fit: cover;
}
/* For screens with a maximum width of 1024px */
@media (max-width: 1024px) {
    .sports-data-header h2 {
        font-size: 27px !important;
        margin: 0;
    }
    
    .sports-flex-start,
    .sports-flex-end {
        flex: 0 0 25%;
        max-width: 25%;
    }

    .sports-flex-center {
        flex: 0 0 50%;
        max-width: 50%;
        text-align: center;
    }

    .nba-image-header {
        width: 30px;
        height: 30px;
    }

    .nba-container08,
    .nba-container09,
    .nba-container10,
    .nba-container11,
    .nba-container12,
    .nba-container13,
    .nba-container14,
    .nba-container15 {
        width: 11.11% !important;
        height: unset !important;
        display: flex;
    }

    .nba-container19,
    .nba-container20,
    .nba-container21,
    .nba-container22,
    .nba-container23,
    .nba-container24,
    .nba-container25 {
        display: flex;
        width: 11.11% !important;
        padding-top: 0px !important;
        padding-bottom: 0px !important;
    }

    .nba-text051 {
        margin-top: 0px;
        margin-bottom: 0px;
    }

    .nba-image1 {
        width: 25px !important;
        height: 25px !important;
    }

    .nba-container19 {
        padding: 0px 12px !important;
    }

    .team-name,
    .division-name {
        display: block;
    }

    .sports-data-header {
        padding: 2.5rem 4rem !important;
    }

    .sports-data-header span {
        font-size: 14px !important;
        padding: 5px 0px !important;
    }

    .sports-flex-start {
        padding-top: 3px !important;
    }

    .sports-flex-end {
        padding: 3px 0px !important;
    }
    .sports-data-header .col-sm-4 {
        padding: 0px !important;

    }
    .nba-container07{
    height: 35px !important; 
    }
    .image-left {
        margin-right: 0px !important;
    }
    .nba-container08{
        padding: 0px 12px !important;
    }

}

/* For screens with a maximum width of 768px and minimum width of 250px */
@media (max-width: 768px) and (min-width: 250px) {
    .nba-text044, .nba-text048, .nba-text045, .nba-text052, .nba-text053 {
    font-size: 10px !important;
}
    .nba-image-header {
        width: 25px;
        height: 25px;
    }

    .nba-container08,
    .nba-container09,
    .nba-container10,
    .nba-container11,
    .nba-container12,
    .nba-container13,
    .nba-container14,
    .nba-container15 {
        width: 11.11% !important;
        height: unset !important;
        display: flex;
    }

    .nba-container19,
    .nba-container20,
    .nba-container21,
    .nba-container22,
    .nba-container23,
    .nba-container24,
    .nba-container25 {
        display: flex;
        width: 11.11% !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    /* Hide Play On text on mobile, show only logo */
    .nba-container22 .nba-text048 {
        display: none !important;
    }

    .nba-text051 {
        margin-top: 0;
        margin-bottom: 0;
    }

    .nba-container19 {
        padding: 0 8px !important;
    }
    .nba-container07{
    height: 35px !important; 
    }

    .team-name,
    .division-name {
        display: none !important;
    }

    .sports-data-header span {
        font-size: 8px !important;
        padding: 5px 0px !important;
    }

    .sports-data-header h2 {
        font-size: 11px !important;
        margin: 0px 0px !important;
    }

    .sports-flex-start,
    .sports-flex-end {
        flex: 0 0 30%;
        max-width: 30%;
        text-align: left;
    }

    .sports-flex-center {
        flex: 0 0 40%;
        max-width: 40%;
        text-align: center;
    }

    .sports-data-header {
        padding: 0.5rem 2rem !important;
        flex-wrap: wrap;
    }

    .sports-flex-start {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        justify-content: center !important;
        padding: 5px 0 !important;
    }
    
    .sports-flex-start span {
        font-size: 7px !important;
        line-height: 1.3 !important;
        margin-bottom: 2px !important;
    }
    
    .sports-flex-start span:first-child {
        font-size: 8px !important;
        font-weight: bold !important;
    }
    
    .sports-flex-center {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 5px 0 !important;
    }
    
    .sports-flex-center h2 {
        margin-bottom: 2px !important;
    }
    
    .sports-flex-center span {
        font-size: 6px !important;
        line-height: 1.2 !important;
    }
    
    .sports-flex-end {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 5px 0 !important;
    }
    
    .sports-flex-end span {
        font-size: 8px !important;
    }

    .nba-image1 {
        width: 20px !important;
        height: 20px !important;
    }
    .sports-flex-start {
        padding-top: 0px !important;
    }
    .sports-data-header .col-sm-4 {
        padding: 0px !important;
    }
    .image-left {
        margin-right: 0px !important;
    }
    .nba-container08{
        padding: 2phppx 12px !important;
    }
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
       padding: 1.5rem 33px !important;
}

.sports-data-header .col-sm-4 {
    padding: 0px !important;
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

/* Default behavior */
#toggle-view {
    display: block;
}
.nba-filter-buttons {
    margin: 0;
    text-align: left;
}


/* Mobile: Show all teams by default */
@media (max-width: 767px) {
    .nba-container18 {
        display: flex; /* Show all teams */
        margin-top: 0px !important;
        margin-bottom: 0px !important;
    }

    .nba-container18[data-active="no"] {
        display: none; /* Hide inactive teams */
    }

    /* Mobile: Button text for mobile */
    #toggle-view {
        display: block;
    }
}

/* Tablet: Display only active teams by default */
@media (min-width: 768px) and (max-width: 1024px) {
    
    .nba-text044, .nba-text048, .nba-text045, .nba-text052, .nba-text053 {
    font-size: 12px !important;
}
    .nba-container18 {
        display: flex; /* Show all teams */
        margin-top: 0px !important;
        margin-bottom: 0px !important;
    }

    .nba-container18[data-active="no"] {
        display: none; /* Hide inactive teams */
    }

    /* Tablet: Button text for tablet */
    #toggle-view {
        display: block;
    }
}



.nba-container {
    margin: 30px auto 5px;
}


/* 2025 YTD Wins Loss Section Styles */
.ytd-wins-loss {
    border-radius: 8px;
    text-align: center;
}

.ytd-wins-loss .ytd-label {
    color: white;
    font-size: 20px;
    margin-bottom: 5px;
    display: block;
}

.ytd-wins-loss .wins-loss-label {
    color: white;
    font-size: 20px;
    margin-bottom: 10px;
    display: block;
}

.ytd-wins-loss .values-container {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 10px;
}

.ytd-wins-loss .value-box {
    background: white;
    color: black;
    padding: 12px;
    border-radius: 4px;
    font-weight: bold;
    font-size: 27px;
    min-width: 30px;
    text-align: center;
}

/* Mobile responsive styles for YTD section */
@media (max-width: 1024px) {
    .ytd-wins-loss {
        padding: 12px 0px !important;
        border-radius: 4px;
        min-width: 150px;
        max-width: 150px;
        margin: 0 auto;
    }
    
    .ytd-wins-loss .ytd-label {
        font-size: 6px;
        line-height: 0px;
        margin-bottom: 0px;
        font-weight: bold;
    }
    
    .ytd-wins-loss .wins-loss-label {
        font-size: 5px;
        line-height:0px;
        margin-bottom: 0px;
        font-weight: normal;
    }
    
    .ytd-wins-loss .values-container {
        gap: 4px;
        margin-top: 3px;
        flex-wrap: nowrap;
    }
    
    .ytd-wins-loss .value-box {
        padding: 1px;
        border-radius: 2px;
        min-width: 15px;
        font-size: 15px;
        font-weight: bold;
        flex: 1;
        text-align: center;
    }
}

/* Extra small mobile devices */
@media (max-width: 480px) {
    .ytd-wins-loss {
        padding: 0px;
        min-width: 60px;
        max-width: 80px;
    }
    
    .ytd-wins-loss .ytd-label {
        font-size: 5px;
        padding: 8px !important;
    }
    
    .ytd-wins-loss .wins-loss-label {
        font-size: 4px;
    }
    
    .ytd-wins-loss .value-box {
        padding: 2px 3px;
        font-size: 6px;
        min-width: 12px;
    }
    
    .ytd-wins-loss .values-container {
        gap: 3px;
    }
}

</style>
    <div>
<div class="nba-container">
   <div class="nba-container01">
      
      <div class="sports-data-division-wrapper" id="overtime" style="    width: 100%;">
         {{-- <div class="sports-data-header">
             <h2>NBA 4 Point Play</h2>
         </div> --}}
         <div class="sports-data-header">
            <div class="col-sm-4 sports-flex-start">
                <span style="cursor:pointer; color: #FF6600;" onclick="window.location.href='{{url('nba4core')}}';">Today</span>
                <span id="date_today">{{ $zeroTeamData->first()->home ?? '' }}</span>
            </div>
            <div class="col-sm-4 sports-flex-center">
                <h2>NBA 4 Core</h2>
                <span id="middletext">{!! $zeroTeamData->first()->line ?? '' !!}</span>
            </div>
            <div class="col-sm-4 sports-flex-end">
                <div class="ytd-wins-loss">
                    <span class="ytd-label">2025 YTD</span>
                    <span class="wins-loss-label">Wins Loss</span>
                    <div class="values-container">
                        <div class="value-box">{{ $zeroTeamData->first()->away ?? '0' }}</div>
                        <div class="value-box">{{ $zeroTeamData->first()->day ?? '0' }}</div>
                    </div>
                </div>
            </div>
        </div>
     </div> 
    
     <div class="nba-filter-buttons">        
        <button id="toggle-view" class="btn btn-primary">Show Active</button>
    </div>

    <!-- Division-based view (default) -->
      <div class="nba-container06" id="division-view">
        @php
            $divisions = [
                'Atlantic' => asset('img/eastern_logo.png'),
                'Central' => asset('img/eastern_logo.png'),
                'Southeast' => asset('img/eastern_logo.png'),
                'Northwest' => asset('img/western_logo.png'),
                'Pacific' => asset('img/western_logo.png'),
                'Southwest' => asset('img/western_logo.png'),
            ];
            $divisionKeys = array_keys($divisions);
            $divisionIndex = 0;
        @endphp
     
         @foreach ($combinedData as $index => $data)
            @php
                // Determine if the team is active or not
                $isActive = $data->Active == 'yes';  // Adjust this based on your database column
            @endphp
             @if ($index % 5 == 0)
                 <!-- Display division header every 5 teams -->
                 <div class="nba-container07" style="height: 70px;">
                     <div class="nba-container08" style="padding: 30px 12px;justify-content: left !important;flex-direction: row;    background: white;">
                        <img src="{{ asset($divisions[$divisionKeys[$divisionIndex]]) }}" alt="{{ $divisionKeys[$divisionIndex] }} logo" class="nba-image-header image-left">
                        <h1 class="nba-text025 division-name" style="text-align: left ;padding-left: 12px;    color: black;">{{ $divisionKeys[$divisionIndex] }}</h1>
                     </div>
                     <div class="nba-container09">
                         <h1 class="nba-text025">Line</h1>
                     </div>
                     <div class="nba-container10">
                         <h1 class="nba-text025">Foe</h1>
                     </div>
                     <div class="nba-container10">
                         <h1 class="nba-text025">Home</h1>
                     </div>
                     <div class="nba-container12">
                         <h1 class="nba-text025">Favs</h1>
                     </div>
                     <div class="nba-container11">
                         <h1 class="nba-text025">Away</h1>
                     </div>
                     <div class="nba-container14">
                         <h1 class="nba-text025">Dogs</h1>
                     </div>
                     <!-- Play On column -->
                     <div class="nba-container12">
                         <h1 class="nba-text025">Play On</h1>
                     </div>
                     <!-- Status column -->
                     <div class="nba-container15">
                         <h1 class="nba-text025">Status</h1>
                     </div>
                 </div>
                 @php
                    // Move to the next division name
                    $divisionIndex = ($divisionIndex + 1) % count($divisionKeys);
                @endphp
             @endif
     
             <!-- Team row -->
             <div class="nba-container18" data-active="{{ $isActive ? 'yes' : 'no' }}">
                 <div class="nba-container19"  style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left" >
                     {{-- <span class="team-name team-name-custom-font-size" style="padding-left: 12px !important;">{{ $data->team_nickname }}</span> --}}
                     <h1 class="nba-text044 team-name " style="padding-left: 12px !important;text-align:left" title="{{ $data->team_nickname }}">{{ nba4core_team_abbr($data) }}</h1>
                 </div>
                 <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     <h1 class="nba-text044">{!! $data->line !!}</h1>
                 </div>
                 <!-- Foe column (displays opponent logo & name) -->
                 <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     @php
                         $foeTeam = null;
                         if (isset($data->foe) && $data->foe) {
                             $foeTeam = DB::table('teams')
                                 ->where('id', $data->foe)
                                 ->first();
                         }
                     @endphp
                     @if($foeTeam)
                         <div style="display: flex; align-items: center; justify-content: left; gap: 6px; padding-left: 12px;">
                             <img alt="Foe" src="{{ asset($foeTeam->logo) }}" style="width: 26px; height: 26px; object-fit: contain;">
                             <span class="nba-text044" style="font-size: 11px; font-weight: 900; padding-left: 12px;" title="{{ $foeTeam->team_name ?? $foeTeam->team_nickname }}">{{ nba4core_team_abbr($foeTeam) }}</span>
                         </div>
                     @else
                         <h1 class="nba-text044"></h1>
                     @endif
                 </div>
                 <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     <h1 class="nba-text044">{!! $data->home !!}</h1>
                 </div>
                 <div class="nba-container23" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     <h1 class="nba-text048">{!! $data->favs !!}</h1>
                 </div>
                 <div class="nba-container21"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     <h1 class="nba-text045">{!! $data->away !!}</h1>
                 </div>
                 <div class="nba-container24" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     <h1 class="nba-text052">{!! $data->dogs !!}</h1>
                 </div>
                 <!-- Play On (uses foe_play to show opponent logo & name, like NFL 4 Core) -->
                 <div class="nba-container22"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     @php
                         $foePlayTeam = null;
                         if (isset($data->foe_play) && $data->foe_play) {
                             $foePlayTeam = DB::table('teams')
                                 ->where('id', $data->foe_play)
                                 ->first();
                         }
                     @endphp
                     @if($foePlayTeam)
                         <div style="display: flex; align-items: center; justify-content: left; gap: 6px; padding-left: 12px;">
                             <img alt="Play On" src="{{ asset($foePlayTeam->logo) }}" style="width: 26px; height: 26px; object-fit: contain;">
                             <span class="nba-text048" style="font-size: 11px; font-weight: 900; padding-left: 12px;" title="{{ $foePlayTeam->team_name ?? $foePlayTeam->team_nickname }}">{{ nba4core_team_abbr($foePlayTeam) }}</span>
                         </div>
                     @else
                         <h1 class="nba-text048"></h1>
                     @endif
                 </div>
                 <!-- Status (map status to icon like NFL 4 Core) -->
                 <div class="nba-container25" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                     @php
                         $image_display = '';
                         $is_image = true;
                         switch ($data->status ?? '') {
                             case 'Win':
                                 $image_display = 'img/adds/money.png';
                                 break;
                             case 'Loss':
                                 $image_display = 'img/adds/trash.png';
                                 break;
                             case 'Rain':
                                 $image_display = 'img/adds/rain.png';
                                 break;
                             case 'Rain1':
                                 $image_display = 'img/adds/rain1.png';
                                 break;
                             case 'Push':
                                 $image_display = 'img/adds/push.png';
                                 break;
                             case 'Ghost':
                                 $image_display = 'img/adds/ghost.png';
                                 break;
                             default:
                                 $image_display = '';
                                 $is_image = false;
                                 break;
                         }
                     @endphp
                     @if($is_image)
                         <img alt="Status" src="{{ asset($image_display) }}" style="width: 26px; height: 26px; object-fit: contain;">
                     @else
                         <h1 class="nba-text053"></h1>
                     @endif
                 </div>
             </div>
         @endforeach
     </div>

     <!-- Series-based view (hidden by default) -->
     <div class="nba-container06" id="series-view" style="display: none;">
         @php
             $currentDivision = '';
         @endphp

         <!-- Series 5 Section -->
         @if($series5Teams->count() > 0)
         <div style="margin-bottom: 30px; width: 100%;">
             <div style="text-align: center; margin-bottom: 20px;">
                 <h2 class="double-border">5 SERIES</h2>
             </div>
             @php $currentDivision = ''; @endphp
             @foreach ($series5Teams as $index => $data)
                 @if($data->division !== $currentDivision)
                     @php $currentDivision = $data->division; @endphp
                     <div class="nba-container07" style="height: 70px;">
                         <div class="nba-container08" style="padding: 30px 12px;justify-content: left !important;flex-direction: row;    background: white;">
                             @php
                                 $divisions = [
                                     'Atlantic' => asset('img/eastern_logo.png'),
                                     'Central' => asset('img/eastern_logo.png'),
                                     'Southeast' => asset('img/eastern_logo.png'),
                                     'Northwest' => asset('img/western_logo.png'),
                                     'Pacific' => asset('img/western_logo.png'),
                                     'Southwest' => asset('img/western_logo.png'),
                                 ];
                             @endphp
                             <img src="{{ $divisions[$data->division] ?? asset('img/eastern_logo.png') }}" alt="{{ $data->division }} logo" class="nba-image-header image-left">
                             <h1 class="nba-text025 division-name" style="text-align: left ;padding-left: 12px;    color: black;">{{ $data->division }}</h1>
                         </div>
                         <div class="nba-container09">
                             <h1 class="nba-text025">Line</h1>
                         </div>
                         <div class="nba-container10">
                             <h1 class="nba-text025">Foe</h1>
                         </div>
                         <div class="nba-container10">
                             <h1 class="nba-text025">Home</h1>
                         </div>
                         <div class="nba-container12">
                             <h1 class="nba-text025">Favs</h1>
                         </div>
                         <div class="nba-container11">
                             <h1 class="nba-text025">Away</h1>
                         </div>
                         <div class="nba-container14">
                             <h1 class="nba-text025">Dogs</h1>
                         </div>
                         <div class="nba-container12">
                             <h1 class="nba-text025">Play On</h1>
                         </div>
                         <div class="nba-container15">
                             <h1 class="nba-text025">Status</h1>
                         </div>
                     </div>
                 @endif
                 <!-- Team row -->
                 <div class="nba-container18" data-active="yes">
                     <div class="nba-container19"  style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left" >
                         <h1 class="nba-text044 team-name " style="padding-left: 12px !important;text-align:left" title="{{ $data->team_nickname }}">{{ nba4core_team_abbr($data) }}</h1>
                     </div>
                     <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text044">{!! $data->line !!}</h1>
                     </div>
                     <!-- Foe column -->
                     <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         @php
                             $foeTeam = null;
                             if (isset($data->foe) && $data->foe) {
                                 $foeTeam = DB::table('teams')
                                     ->where('id', $data->foe)
                                     ->first();
                             }
                         @endphp
                         @if($foeTeam)
                             <div style="display: flex; align-items: center; justify-content: left; gap: 6px; padding-left: 12px;">
                                 <img alt="Foe" src="{{ asset($foeTeam->logo) }}" style="width: 26px; height: 26px; object-fit: contain;">
                                 <span class="nba-text044" style="font-size: 11px; font-weight: 900; padding-left: 12px;" title="{{ $foeTeam->team_name ?? $foeTeam->team_nickname }}">{{ nba4core_team_abbr($foeTeam) }}</span>
                             </div>
                         @else
                             <h1 class="nba-text044"></h1>
                         @endif
                     </div>
                     <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text044">{!! $data->home !!}</h1>
                     </div>
                     <div class="nba-container23" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text048">{!! $data->favs !!}</h1>
                     </div>
                     <div class="nba-container21"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text045">{!! $data->away !!}</h1>
                     </div>
                     <div class="nba-container24" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text052">{!! $data->dogs !!}</h1>
                     </div>
                     <!-- Play On -->
                     <div class="nba-container22"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         @php
                             $foePlayTeam = null;
                             if (isset($data->foe_play) && $data->foe_play) {
                                 $foePlayTeam = DB::table('teams')
                                     ->where('id', $data->foe_play)
                                     ->first();
                             }
                         @endphp
                         @if($foePlayTeam)
                             <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                 <img alt="Play On" src="{{ asset($foePlayTeam->logo) }}" style="width: 26px; height: 26px; object-fit: contain;">
                                 <span class="nba-text048" style="font-size: 11px; font-weight: 900;" title="{{ $foePlayTeam->team_name ?? $foePlayTeam->team_nickname }}">{{ nba4core_team_abbr($foePlayTeam) }}</span>
                             </div>
                         @else
                             <h1 class="nba-text048"></h1>
                         @endif
                     </div>
                     <!-- Status -->
                     <div class="nba-container25" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         @php
                             $image_display = '';
                             $is_image = true;
                             switch ($data->status ?? '') {
                                 case 'Win':
                                     $image_display = 'img/adds/money.png';
                                     break;
                                 case 'Loss':
                                     $image_display = 'img/adds/trash.png';
                                     break;
                                 case 'Rain':
                                     $image_display = 'img/adds/rain.png';
                                     break;
                                 case 'Rain1':
                                     $image_display = 'img/adds/rain1.png';
                                     break;
                                 case 'Push':
                                     $image_display = 'img/adds/push.png';
                                     break;
                                 case 'Ghost':
                                     $image_display = 'img/adds/ghost.png';
                                     break;
                                 default:
                                     $image_display = '';
                                     $is_image = false;
                                     break;
                             }
                         @endphp
                         @if($is_image)
                             <img alt="Status" src="{{ asset($image_display) }}" style="width: 26px; height: 26px; object-fit: contain;">
                         @else
                             <h1 class="nba-text053"></h1>
                         @endif
                     </div>
                 </div>
             @endforeach
         </div>
         @endif

         <!-- Series 4 Section -->
         @if($series4Teams->count() > 0)
         <div style="margin-bottom: 30px; width: 100%;">
             <div style="text-align: center; margin-bottom: 20px;">
                 <h2 class="double-border">4 SERIES</h2>
             </div>
             @php $currentDivision = ''; @endphp
             @foreach ($series4Teams as $index => $data)
                 @if($data->division !== $currentDivision)
                     @php $currentDivision = $data->division; @endphp
                     <div class="nba-container07" style="height: 70px;">
                         <div class="nba-container08" style="padding: 30px 12px;justify-content: left !important;flex-direction: row;    background: white;">
                             @php
                                 $divisions = [
                                     'Atlantic' => asset('img/eastern_logo.png'),
                                     'Central' => asset('img/eastern_logo.png'),
                                     'Southeast' => asset('img/eastern_logo.png'),
                                     'Northwest' => asset('img/western_logo.png'),
                                     'Pacific' => asset('img/western_logo.png'),
                                     'Southwest' => asset('img/western_logo.png'),
                                 ];
                             @endphp
                             <img src="{{ $divisions[$data->division] ?? asset('img/eastern_logo.png') }}" alt="{{ $data->division }} logo" class="nba-image-header image-left">
                             <h1 class="nba-text025 division-name" style="text-align: left ;padding-left: 12px;    color: black;">{{ $data->division }}</h1>
                         </div>
                         <div class="nba-container09">
                             <h1 class="nba-text025">Line</h1>
                         </div>
                         <div class="nba-container10">
                             <h1 class="nba-text025">Foe</h1>
                         </div>
                         <div class="nba-container10">
                             <h1 class="nba-text025">Home</h1>
                         </div>
                         <div class="nba-container12">
                             <h1 class="nba-text025">Favs</h1>
                         </div>
                         <div class="nba-container11">
                             <h1 class="nba-text025">Away</h1>
                         </div>
                         <div class="nba-container14">
                             <h1 class="nba-text025">Dogs</h1>
                         </div>
                         <div class="nba-container12">
                             <h1 class="nba-text025">Play On</h1>
                         </div>
                         <div class="nba-container15">
                             <h1 class="nba-text025">Status</h1>
                         </div>
                     </div>
                 @endif
                 <!-- Team row -->
                 <div class="nba-container18" data-active="yes">
                     <div class="nba-container19"  style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left" >
                         <h1 class="nba-text044 team-name " style="padding-left: 12px !important;text-align:left" title="{{ $data->team_nickname }}">{{ nba4core_team_abbr($data) }}</h1>
                     </div>
                     <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text044">{!! $data->line !!}</h1>
                     </div>
                     <!-- Foe column -->
                     <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         @php
                             $foeTeam = null;
                             if (isset($data->foe) && $data->foe) {
                                 $foeTeam = DB::table('teams')
                                     ->where('id', $data->foe)
                                     ->first();
                             }
                         @endphp
                         @if($foeTeam)
                             <div style="display: flex; align-items: center; justify-content: left; gap: 6px; padding-left: 12px;">
                                 <img alt="Foe" src="{{ asset($foeTeam->logo) }}" style="width: 26px; height: 26px; object-fit: contain;">
                                 <span class="nba-text044" style="font-size: 11px; font-weight: 900; padding-left: 12px;" title="{{ $foeTeam->team_name ?? $foeTeam->team_nickname }}">{{ nba4core_team_abbr($foeTeam) }}</span>
                             </div>
                         @else
                             <h1 class="nba-text044"></h1>
                         @endif
                     </div>
                     <div class="nba-container20"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text044">{!! $data->home !!}</h1>
                     </div>
                     <div class="nba-container23" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text048">{!! $data->favs !!}</h1>
                     </div>
                     <div class="nba-container21"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text045">{!! $data->away !!}</h1>
                     </div>
                     <div class="nba-container24" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         <h1 class="nba-text052">{!! $data->dogs !!}</h1>
                     </div>
                     <!-- Play On -->
                     <div class="nba-container22"  style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         @php
                             $foePlayTeam = null;
                             if (isset($data->foe_play) && $data->foe_play) {
                                 $foePlayTeam = DB::table('teams')
                                     ->where('id', $data->foe_play)
                                     ->first();
                             }
                         @endphp
                         @if($foePlayTeam)
                             <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                 <img alt="Play On" src="{{ asset($foePlayTeam->logo) }}"
                                      style="width: 26px; height: 26px; object-fit: contain;">
                                 <span class="nba-text048" style="font-size: 11px; font-weight: 900;" title="{{ $foePlayTeam->team_name ?? $foePlayTeam->team_nickname }}">{{ nba4core_team_abbr($foePlayTeam) }}</span>
                             </div>
                         @else
                             <h1 class="nba-text048"></h1>
                         @endif
                     </div>
                     <!-- Status -->
                     <div class="nba-container25" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }};">
                         @php
                             $image_display = '';
                             $is_image = true;
                             switch ($data->status ?? '') {
                                 case 'Win':
                                     $image_display = 'img/adds/money.png';
                                     break;
                                 case 'Loss':
                                     $image_display = 'img/adds/trash.png';
                                     break;
                                 case 'Rain':
                                     $image_display = 'img/adds/rain.png';
                                     break;
                                 case 'Rain1':
                                     $image_display = 'img/adds/rain1.png';
                                     break;
                                 case 'Push':
                                     $image_display = 'img/adds/push.png';
                                     break;
                                 case 'Ghost':
                                     $image_display = 'img/adds/ghost.png';
                                     break;
                                 default:
                                     $image_display = '';
                                     $is_image = false;
                                     break;
                             }
                         @endphp
                         @if($is_image)
                             <img alt="Status" src="{{ asset($image_display) }}" style="width: 26px; height: 26px; object-fit: contain;">
                         @else
                             <h1 class="nba-text053"></h1>
                         @endif
                     </div>
                 </div>
             @endforeach
         </div>
         @endif
     </div>
     
     <div class="nba-container18" style="display: flex;" id="total1">
        <div class="nba-container19" style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: #ffffff;">
                           
            <h1 class="nba-text044 team-name " style="padding-left: 12px !important;text-align:left"></h1>
        </div>
        <div class="nba-container20" style="background-color: #ffffff;">
            <h1 class="nba-text044"></h1>
        </div>
        <div class="nba-container20" style="background-color: #ffffff;">
            <h1 class="nba-text044"></h1>
        </div>
        <div class="nba-container23" style="background-color: #ffffff;">
            <h1 class="nba-text048"></h1>
        </div>
        <div class="nba-container22" style="background-color: #ffffff;">
            <h1 class="nba-text048"></h1>
        </div>
        <div class="nba-container21" style="background-color: #ffffff;">
            <h1 class="nba-text045"></h1>
        </div>
        <div class="nba-container24" style="background-color: #ffffff;">
            <h1 class="nba-text052"></h1>
        </div>
        <div class="nba-container25" style="background-color: #ffffff;">
            <h1 class="nba-text053"></h1>
        </div>
    </div>

     <div class="nba-container18" style="display: flex;" id="total">
        <div class="nba-container19" style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: #ffffff;border-top: 3px solid #000000 !important;border-bottom: 3px solid #000000 !important;border-left: 3px solid #000000 !important;">
                           
            <h1 class="nba-text044 team-name " style="padding-left: 12px !important;text-align:left">W-L TALLY {{ $total->first()->dup_line ?? '' }}</h1>
        </div>
        <div class="nba-container20" style="background-color: #ffffff;border-top: 3px solid #000000 !important;border-bottom: 3px solid #000000 !important;">
            <h1 class="nba-text044">{{ $total->first()->line ?? '' }}</h1>
        </div>
        <div class="nba-container20" style="background-color: #ffffff;border-top: 3px solid #000000 !important;border-bottom: 3px solid #000000 !important;">
            <h1 class="nba-text044">{{ $total->first()->home ?? '' }}</h1>
        </div>
        <div class="nba-container23" style="background-color: #ffffff;border-top: 3px solid #000000 !important;border-bottom: 3px solid #000000 !important;">
            <h1 class="nba-text048">{{ $total->first()->favs ?? '' }}</h1>
        </div>
        <div class="nba-container22" style="background-color: #ffffff;border-top: 3px solid #000000 !important;border-bottom: 3px solid #000000 !important;">
            <h1 class="nba-text048">{{ $total->first()->day ?? '' }}</h1>
        </div>
        <div class="nba-container21" style="background-color: #ffffff;border-top: 3px solid #000000 !important;border-bottom: 3px solid #000000 !important;">
            <h1 class="nba-text045">{{ $total->first()->away ?? '' }}</h1>
        </div>
        <div class="nba-container24" style="background-color: #ffffff;border-top: 3px solid #000000 !important;border-bottom: 3px solid #000000 !important;">
            <h1 class="nba-text052">{{ $total->first()->dogs ?? '' }}</h1>
        </div>
        <div class="nba-container25" style="background-color: #ffffff;border-top: 3px solid #000000 !important;border-bottom: 3px solid #000000 !important;border-right: 3px solid #000000 !important;">
            <h1 class="nba-text053">{{ $total->first()->line ?? '' }}</h1>
        </div>
    </div>

<div class="" style="text-align: center;    width: 100%;margin-top:50px;">
       <p style="padding: 0px 20px;">*Mobile Visitors... Flip Your Device For Desktop View</p>
</div>
{{-- <div class="nba-container18">
      <p><a href="{{url('nba2minsy')}}">Yesterday</p></a> <p style="padding: 0px 20px;"> | </p><p><a href="{{url('nba2minsouy')}}">Today</p></a>
</div> --}}

      
   </div>
</div>
    </div>


<script>
$(document).ready(function () {
    // Function to update the button text based on the screen size
    function updateButtonText() {
        if ($(window).width() < 768) {
            // Mobile view
            $('#toggle-view').text('View All');
        } else if ($(window).width() >= 768 && $(window).width() <= 1024) {
            // Tablet view
            $('#toggle-view').text('View All');
        } else {
            // Desktop view
            $('#toggle-view').text('View Active');
        }
    }

    // Update button text on page load based on the current screen size
    updateButtonText();

    // Update button text on window resize
    $(window).resize(function () {
        updateButtonText();
    });

    // Function to update division headers visibility
    function updateDivisionHeaders() {
        $('.nba-container07').each(function () {
            // Check if there's any visible .nba-container18 after the header
            const hasVisibleTeams = $(this)
                .nextUntil('.nba-container07', '.nba-container18')
                .filter(function () {
                    return $(this).css('display') === 'flex';
                }).length > 0;

            // Show or hide the header based on visible teams
            $(this).css('display', hasVisibleTeams ? 'flex' : 'none');
        });
    }

    // Function to update visibility of the #total element
function updateTotalVisibility() {
    // Check if any active team is visible
    var anyActiveTeamVisible = $('.nba-container18[data-active="yes"]:visible').length > 0;

    // Show or hide the #total element based on the condition
    if (anyActiveTeamVisible) {
        $('#total').css('display', 'flex'); // Show #total
        $('#total1').css('display', 'flex'); // Show #total
    } else {
        $('#total').css('display', 'none'); // Hide #total
        $('#total1').css('display', 'none'); // Hide #total
    }
}

    // Toggle the view button functionality
    $('#toggle-view').on('click', function () {
        var currentText = $(this).text().trim();
        console.log('Button clicked, current text:', currentText);
        console.log('Division view exists:', $('#division-view').length);
        console.log('Series view exists:', $('#series-view').length);
        
        if (currentText === "View Active" || currentText === "Show Active") {
            // Show series-based view (active teams only)
            console.log('Switching to series view');
            $('#division-view').fadeOut(300, function() {
                $('#series-view').fadeIn(300);
                // Adjust margin-top when switching to series view
                $('#series-view').css('margin-top', '21px');
            });
            $(this).text("View All");
        } else {
            // Show division-based view (all teams)
            console.log('Switching to division view');
            $('#series-view').fadeOut(300, function() {
                $('#division-view').fadeIn(300);
                // Remove margin-top when switching back to division view
                $('#series-view').css('margin-top', '0px');
            });
            $(this).text("View Active");
        }
    });
    
    // Initial division headers update
    updateDivisionHeaders();

// Initial visibility check for #total
// updateTotalVisibility();
});


</script>


@endsection