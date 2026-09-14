@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nfl.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">

<style>
    .nfl-text044,.nfl-text048,.nfl-text045,.nfl-text052,.nfl-text053{
        font-size: 20px;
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
    background-image: url(/img/helmets/nfl4coretop.png);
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

.sports-data-header .fourcore-climate-label {
    display: block;
    color: rgba(255, 255, 255, 0.92);
    font-weight: 600;
    font-size: 13px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin: -4px 0 4px;
    line-height: 1.2;
}
@media (max-width: 767px) {
    .sports-data-header .fourcore-climate-label {
        font-size: 11px;
        margin: -2px 0 2px;
    }
}
.sports-data-header span{
    color:white;
    font-weight: 900;
    font-size: 21px;
    text-align: center;
}
.sports-flex-start{
    align-content: center;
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
.nfl-container{
       overflow: hidden;
}
.nfl-container01 {
    padding: 0px;
}
.nfl-container08,.nfl-container09,.nfl-container10,.nfl-container11,.nfl-container12,.nfl-container13,.nfl-container14,.nfl-container15
 {
        width: 11.11%;
    height: 30px;
   padding-top: 25px;
   padding-bottom: 25px;
   justify-content: center;
}
.nfl-container19,.nfl-container20,.nfl-container21,.nfl-container22,.nfl-container23,.nfl-container24,.nfl-container25{
       width: 11.11%;
   height: 30px;
   padding-top: 25px;
   padding-bottom: 25px;
   justify-content: center;
   border-width: 1px !important;
   border-color: #cbccce;
}
.nfl-container06 {
    gap: 0px;
}
.nfl-container18 {
    height: 35px;
    margin-top: 10px;
    margin-bottom: 10px;
}
.nfl-container07 {   
   height: 40px;
    margin-top: 20px;
    margin-bottom: 0px;
    background-color: #369434  !important;
}
.nfl-image1 {
    width: 30px;
    height: 30px;
    object-fit: cover;
}
.nfl-image-header {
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

    .nfl-image-header {
        width: 30px;
        height: 30px;
    }

    .nfl-container08,
    .nfl-container09,
    .nfl-container10,
    .nfl-container11,
    .nfl-container12,
    .nfl-container13,
    .nfl-container14,
    .nfl-container15 {
        width: 11.11% !important;
        height: unset !important;
        display: flex;
    }

    .nfl-container19,
    .nfl-container20,
    .nfl-container21,
    .nfl-container22,
    .nfl-container23,
    .nfl-container24,
    .nfl-container25 {
        display: flex;
        width: 11.11% !important;
        padding-top: 0px !important;
        padding-bottom: 0px !important;
    }

    .nfl-text051 {
        margin-top: 0px;
        margin-bottom: 0px;
    }

    .nfl-image1 {
        width: 25px !important;
        height: 25px !important;
    }

    .nfl-container19 {
        padding: 0px 12px !important;
    }

    .team-name,
    .conference-name,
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
    .nfl-container07{
    height: 35px !important; 
    }
    .image-left {
        margin-right: 0px !important;
    }
    .nfl-container08{
        padding: 0px 12px !important;
    }

}

/* For screens with a maximum width of 768px and minimum width of 250px */
@media (max-width: 768px) and (min-width: 250px) {
    .nfl-text044, .nfl-text048, .nfl-text045, .nfl-text052, .nfl-text053 {
        font-size: 10px !important;
    }
    
    .team-name {
        padding-left: 0px !important;
    }
    .nfl-image-header {
        width: 25px;
        height: 25px;
    }

    .nfl-container08,
    .nfl-container09,
    .nfl-container10,
    .nfl-container11,
    .nfl-container12,
    .nfl-container13,
    .nfl-container14,
    .nfl-container15 {
        width: 11.11% !important;
        height: unset !important;
        display: flex;
    }

    .nfl-container19,
    .nfl-container20,
    .nfl-container21,
    .nfl-container22,
    .nfl-container23,
    .nfl-container24,
    .nfl-container25 {
        display: flex;
        width: 11.11% !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
    }

    .nfl-text051 {
        margin-top: 0;
        margin-bottom: 0;
    }

    .nfl-container19 {
        padding: 0 8px !important;
    }
    .nfl-container07{
    height: 35px !important; 
    }

    .team-name {
        display: none !important;
        padding-left: 0px !important;
    }
    
    .conference-name {
        font-size: 8px !important;
        padding-left: 0px !important;
        line-height: 1.2 !important;
        word-wrap: break-word !important;
        overflow-wrap: break-word !important;
    }
    
    .division-name {
        padding-left: 0px !important;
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
        padding: 0.5rem 1.5rem !important;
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
        font-size: 6px !important;
    }

    .nfl-image1 {
        width: 20px !important;
        height: 20px !important;
    }
    .sports-data-header .col-sm-4 {
        padding: 0px !important;

    }
    .image-left {
        margin-right: 0px !important;
    }
    .nfl-container08{
        padding: 2px 12px !important;
    }
    
    /* Mobile styles for left side (Y'Day/Week 1) */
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
    
    /* Mobile styles for center (Title and middle text) */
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
    
    /* Mobile styles for right side (YTD Wins Loss) */
    .sports-flex-end {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 5px 0 !important;
        width: 100% !important;
    }
    
    .sports-flex-end .ytd-wins-loss {
        width: 100% !important;
        max-width: 50px !important;
        margin: 0 auto !important;
    }
}

.nfl-filter-buttons {
    text-align: center;
    margin: 20px 0;
}
.nfl-filter-buttons button {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s ease;
}
 .nfl-filter-buttons button:hover {
     background-color: #0056b3;
 }

/* Consolidated mobile styles for max-width: 1024px */
@media (max-width: 1024px) {
    /* Hide "Teams Ranked" text on mobile, show only the number part */
    .conference-name {
        position: relative;
        visibility: hidden;
        height: auto;
        min-height: 10px;
    }
    .conference-name::after {
        content: attr(data-rank);
        font-size: 8px !important;
        display: block;
        position: absolute;
        top: 0;
        color: black !important;
        white-space: nowrap;
        visibility: visible;
        line-height: 1.2 !important;
        margin-top: 6px;
    }
    .nfl-container08, .conference-name{
        height: 20px !important;
    }
    .team-name {
        display: block;
        font-size: 10px;
    }
    
    /* Mobile optimization for filter button */
    .nfl-filter-buttons {
        margin: 10px 0;
        padding: 0 10px;
        text-align: center;
    }
    .nfl-filter-buttons button {
        width: 100%;
        max-width: 200px;
        padding: 7px 15px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        margin: 0 auto;
    }
    .nfl-filter-buttons button:active {
        transform: scale(0.98);
        box-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }
    
    /* Hide "Login Required" text on mobile devices */
    .login-text {
        display: none !important;
    }
}
 
 /* YTD Wins Loss Section Styles (season climate) */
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
 
.sports-flex-start {
   display: flex;
   align-content: center;
   flex-direction: column;
   justify-content: space-between;
   align-items: start;
}

.nfl-filter-buttons {
    z-index: 10;
}

.double-border {
    border: 2px solid #333;
    position: relative;
    font-size: 24px;
    font-weight: bold;
    text-align: center;
    padding: 8px 16px;
    background: white;
    border-radius: 4px;
    display: inline-block;
}

.double-border::before {
    content: '';
    position: absolute;
    top: -4px;
    left: -4px;
    right: -4px;
    bottom: -4px;
    border: 1px solid #666;
    border-radius: inherit;
    pointer-events: none;
}

/* Mobile optimization for series headers */
@media (max-width: 1024px) {
    .double-border {
        font-size: 18px;
        padding: 6px 12px;
    }
}

@media (max-width: 768px) {
    .double-border {
        font-size: 14px;
        padding: 4px 10px;
    }
    
    /* Align View All button and series headers on mobile */
    .nfl-filter-buttons {
        text-align: center;
        margin-bottom: 15px;
        padding: 0;
    }
    
    /* Center align series section headers */
    #series-view > div > div[style*="text-align: center"] {
        text-align: center !important;
        margin-bottom: 15px !important;
        display: flex;
        justify-content: center;
    }
    
    /* Ensure series headers are centered */
    #series-view > div > div[style*="text-align: center"] .double-border {
       margin: 17px 0px;
    }
}

</style>

<div>
    <div class="nfl-container">
        <div class="nfl-container01">
            
            <div class="sports-data-division-wrapper" id="overtime" style="width: 100%;">
                <div class="sports-data-header">
                    <div class="col-sm-4 sports-flex-start">
                        <span style="cursor:pointer; color: #FF6600;" onclick="window.location.href='{{url('cfb4corey')}}';">Y'Day</span>
                        <span id="date_today">{{ $zeroTeamData->first()->home ?? '' }}</span>
                    </div>
                    <div class="col-sm-4 sports-flex-center">
                        <h2>CFB 4 Core</h2>
                        <span class="fourcore-climate-label">Season climate</span>
                        <span id="middletext">{!! $zeroTeamData->first()->line ?? '' !!}</span>
                    </div>
                    <div class="col-sm-4 sports-flex-end">
                        <div class="ytd-wins-loss">
                            <span class="ytd-label">{{ date('Y') }} YTD</span>
                            <span class="wins-loss-label">Wins Loss</span>
                            <div class="values-container">
                                <div class="value-box">{{ $zeroTeamData->first()->away ?? '0' }}</div>
                                <div class="value-box">{{ $zeroTeamData->first()->day ?? '0' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
            
            <div class="nfl-filter-buttons">        
                <button id="toggle-view" class="btn btn-primary">View Active</button>
            </div>

            <div class="nfl-container06" id="conference-view">
                @php
                    // Group teams by conference
                    $teamsByConference = $combinedData->groupBy('conference');
                @endphp
             
                @foreach ($teamsByConference as $conference => $teams)
                    <!-- Display conference header -->
                    <div class="nfl-container07" style="height: 70px;">
                        <div class="nfl-container08" style="padding: 30px 12px;justify-content: left !important;flex-direction: row;    background: white;">
                            <h1 class="nfl-text025 conference-name" style="text-align: left ;padding-left: 12px;    color: black;" data-rank="{{ str_replace('Teams Ranked ', '', $conference) }}">{{ $conference }}</h1>
                        </div>
                        <div class="nfl-container09">
                            <h1 class="nfl-text025">Line</h1>
                        </div>
                        <div class="nfl-container10">
                            <h1 class="nfl-text025">Foe</h1>
                        </div>
                        <div class="nfl-container10">
                            <h1 class="nfl-text025">Home</h1>
                        </div>
                        <div class="nfl-container12">
                            <h1 class="nfl-text025">Favs</h1>
                        </div>
                        <div class="nfl-container11">
                            <h1 class="nfl-text025">Away</h1>
                        </div>
                        <div class="nfl-container14">
                            <h1 class="nfl-text025">Dogs</h1>
                        </div>
                        <div class="nfl-container12">
                            <h1 class="nfl-text025">Play On</h1>
                        </div>
                        <div class="nfl-container15">
                            <h1 class="nfl-text025">Status</h1>
                        </div>
                    </div>
         
                    <!-- Team rows for this conference -->
                    @foreach ($teams as $index => $data)
                        @php
                            // Determine if the team is active or not
                            $isActive = $data->Active == 'yes';
                        @endphp
                        <div class="nfl-container18" data-active="{{ $isActive ? 'yes' : 'no' }}">
                            <div class="nfl-container19" style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    <img alt="image" src="{{ $data->logo }}" class="nfl-image1 image-left">
                                    <h1 class="nfl-text044 team-name" style="padding-left: 12px !important;text-align:left">{{ $data->full_team_name ?? $data->team_nickname }}</h1>
                                @else
                                    <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                        <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                            <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                <span style="font-size: 16px;">🔒</span>
                                                <span class="login-text">Login Required</span>
                                            </h6>
                                        </div>
                                    </a>
                                @endauth
                            </div>
                            <div class="nfl-container20" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    <h1 class="nfl-text044">{!! $data->line !!}</h1>
                                @else
                                    @if(!empty($data->line) && $data->line != '-' && $data->line != '')
                                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                            <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                    <span style="font-size: 16px;">🔒</span>
                                                    <span class="login-text">Login Required</span>
                                                </h6>
                                            </div>
                                        </a>
                                    @else
                                        <h1 class="nfl-text044">{!! $data->line !!}</h1>
                                    @endif
                                @endauth
                            </div>
                            <div class="nfl-container19" style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    @if(isset($data->foe_play) && $data->foe_play)
                                        @php
                                            // Get the foe_play team data to display logo and team_name
                                            $foePlayTeam = DB::table('teams')
                                                ->where('team_id', $data->foe_play)
                                                ->first();
                                        @endphp
                                        @if($foePlayTeam)
                                            <img alt="image" src="{{ $foePlayTeam->logo }}" class="nfl-image1 image-left">
                                            <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left">{{ $foePlayTeam->team_name ?? $foePlayTeam->team_nickname }}</h1>
                                        @else
                                            <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left">{{ $data->foe_play }}</h1>
                                        @endif
                                    @else
                                        <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left"></h1>
                                    @endif
                                @else
                                    @if(isset($data->foe_play) && !empty($data->foe_play) && $data->foe_play != '-' && $data->foe_play != '')
                                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                            <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                    <span style="font-size: 16px;">🔒</span>
                                                    <span class="login-text">Login Required</span>
                                                </h6>
                                            </div>
                                        </a>
                                    @else
                                        <h1 class="nfl-text044 team-name" style="padding-left: 10px !important;text-align:left"></h1>
                                    @endif
                                @endauth
                            </div>
                            <div class="nfl-container20" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    <h1 class="nfl-text044">{!! $data->home !!}</h1>
                                @else
                                    @if(!empty($data->home) && $data->home != '-' && $data->home != '')
                                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                            <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                    <span style="font-size: 16px;">🔒</span>
                                                    <span class="login-text">Login Required</span>
                                                </h6>
                                            </div>
                                        </a>
                                    @else
                                        <h1 class="nfl-text044">{!! $data->home !!}</h1>
                                    @endif
                                @endauth
                            </div>
                            <div class="nfl-container23" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    <h1 class="nfl-text048">{!! $data->favs !!}</h1>
                                @else
                                    @if(!empty($data->favs) && $data->favs != '-' && $data->favs != '')
                                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                            <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                    <span style="font-size: 16px;">🔒</span>
                                                    <span class="login-text">Login Required</span>
                                                </h6>
                                            </div>
                                        </a>
                                    @else
                                        <h1 class="nfl-text048">{!! $data->favs !!}</h1>
                                    @endif
                                @endauth
                            </div>
                            <div class="nfl-container21" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    <h1 class="nfl-text045">{!! $data->away !!}</h1>
                                @else
                                    @if(!empty($data->away) && $data->away != '-' && $data->away != '')
                                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                            <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                    <span style="font-size: 16px;">🔒</span>
                                                    <span class="login-text">Login Required</span>
                                                </h6>
                                            </div>
                                        </a>
                                    @else
                                        <h1 class="nfl-text045">{!! $data->away !!}</h1>
                                    @endif
                                @endauth
                            </div>
                            <div class="nfl-container24" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    <h1 class="nfl-text052">{!! $data->dogs !!}</h1>
                                @else
                                    @if(!empty($data->dogs) && $data->dogs != '-' && $data->dogs != '')
                                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                            <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                    <span style="font-size: 16px;">🔒</span>
                                                    <span class="login-text">Login Required</span>
                                                </h6>
                                            </div>
                                        </a>
                                    @else
                                        <h1 class="nfl-text052">{!! $data->dogs !!}</h1>
                                    @endif
                                @endauth
                            </div>
                            <div class="nfl-container19" style="padding: 25px 12px;justify-content: left;flex-direction: row;background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    @if($data->foe)
                                        @php
                                            // Get the foe team data to display logo and team_name
                                            $foeTeam = DB::table('teams')
                                                ->where('team_id', $data->foe)
                                                ->first();
                                        @endphp
                                        @if($foeTeam)
                                            <img alt="image" src="{{ $foeTeam->logo }}" class="nfl-image1 image-left">
                                            <h1 class="nfl-text044 team-name" style="padding-left: 12px !important;text-align:left">{{ $foeTeam->team_name ?? $foeTeam->team_nickname }}</h1>
                                        @else
                                            <h1 class="nfl-text044 team-name" style="padding-left: 12px !important;text-align:left">{{ $data->foe }}</h1>
                                        @endif
                                    @else
                                        <h1 class="nfl-text044 team-name" style="padding-left: 12px !important;text-align:left"></h1>
                                    @endif
                                @else
                                    @if(!empty($data->foe) && $data->foe != '-' && $data->foe != '')
                                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                            <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                    <span style="font-size: 16px;">🔒</span>
                                                    <span class="login-text">Login Required</span>
                                                </h6>
                                            </div>
                                        </a>
                                    @else
                                        <h1 class="nfl-text044 team-name" style="padding-left: 12px !important;text-align:left"></h1>
                                    @endif
                                @endauth
                            </div>
                            <div class="nfl-container25" style="background-color: {{ $index % 2 == 0 ? '#F2F2F2' : '#ffffff' }}; position: relative;">
                                @auth
                                    @php
                                        $image_display = '';
                                        $is_image = true;
                                        switch ($data->status) {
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
                                                $image_display = ''; // Default to line if no status
                                                $is_image = false;
                                                break;
                                        }
                                    @endphp
                                    @if($is_image)
                                        <img alt="image" src="{{ asset($image_display) }}" class="nfl-image1" style="width: 30px; height: 30px; object-fit: cover;">
                                    @else
                                        <h1 class="nfl-text053">{!! $image_display !!}</h1>
                                    @endif
                                @else
                                    @if(!empty($data->status) && $data->status != '-' && $data->status != '')
                                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" style="text-decoration: none; color: inherit; width: 100%;">
                                            <div class="" style="width: 100%; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                                                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                                                    <span style="font-size: 16px;">🔒</span>
                                                    <span class="login-text">Login Required</span>
                                                </h6>
                                            </div>
                                        </a>
                                    @else
                                        <h1 class="nfl-text053"></h1>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>

            <!-- Series-based view (hidden by default) -->
            <div class="nfl-container06" id="series-view" style="display: none;">
                @php
                    // Teams are already sorted by ranking, no need to group by conference
                    $currentConference = '';
                @endphp

                <!-- Series 5 Section -->
                @if($series5Teams->count() > 0)
                <div style="margin-bottom: 30px; width: 100%;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h2 class="double-border">5 SERIES</h2>
                    </div>
                    @php $currentConference = ''; @endphp
                    @foreach ($series5Teams as $index => $data)
                        @if($data->conference !== $currentConference)
                            @php $currentConference = $data->conference; @endphp
                            <!-- Display conference header -->
                            <div class="nfl-container07" style="height: 70px; display: flex;">
                                <div class="nfl-container08" style="padding: 30px 12px;justify-content: left !important;flex-direction: row;    background: white;">
                                    <h1 class="nfl-text025 conference-name" style="text-align: left ;padding-left: 12px;    color: black;" data-rank="{{ str_replace('Teams Ranked ', '', $data->conference) }}">{{ $data->conference }}</h1>
                                </div>
                                <div class="nfl-container09">
                                    <h1 class="nfl-text025">Line</h1>
                                </div>
                                <div class="nfl-container10">
                                    <h1 class="nfl-text025">Foe</h1>
                                </div>
                                <div class="nfl-container10">
                                    <h1 class="nfl-text025">Home</h1>
                                </div>
                                <div class="nfl-container12">
                                    <h1 class="nfl-text025">Favs</h1>
                                </div>
                                <div class="nfl-container11">
                                    <h1 class="nfl-text025">Away</h1>
                                </div>
                                <div class="nfl-container14">
                                    <h1 class="nfl-text025">Dogs</h1>
                                </div>
                                <div class="nfl-container12">
                                    <h1 class="nfl-text025">Play On</h1>
                                </div>
                                <div class="nfl-container15">
                                    <h1 class="nfl-text025">Status</h1>
                                </div>
                            </div>
                        @endif
         
                        <!-- Team row -->
                        @include('pages.partials.team-row', ['data' => $data, 'index' => $index])
                    @endforeach
                </div>
                @endif

                <!-- Series 4 Section -->
                @if($series4Teams->count() > 0)
                <div style="margin-bottom: 30px; width: 100%;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h2 class="double-border">4 SERIES</h2>
                    </div>
                    @php $currentConference = ''; @endphp
                    @foreach ($series4Teams as $index => $data)
                        @if($data->conference !== $currentConference)
                            @php $currentConference = $data->conference; @endphp
                            <!-- Display conference header -->
                            <div class="nfl-container07" style="height: 70px; display: flex;">
                                <div class="nfl-container08" style="padding: 30px 12px;justify-content: left !important;flex-direction: row;    background: white;">
                                    <h1 class="nfl-text025 conference-name" style="text-align: left ;padding-left: 12px;    color: black;" data-rank="{{ str_replace('Teams Ranked ', '', $data->conference) }}">{{ $data->conference }}</h1>
                                </div>
                                <div class="nfl-container09">
                                    <h1 class="nfl-text025">Line</h1>
                                </div>
                                <div class="nfl-container10">
                                    <h1 class="nfl-text025">Foe</h1>
                                </div>
                                <div class="nfl-container10">
                                    <h1 class="nfl-text025">Home</h1>
                                </div>
                                <div class="nfl-container12">
                                    <h1 class="nfl-text025">Favs</h1>
                                </div>
                                <div class="nfl-container11">
                                    <h1 class="nfl-text025">Away</h1>
                                </div>
                                <div class="nfl-container14">
                                    <h1 class="nfl-text025">Dogs</h1>
                                </div>
                                <div class="nfl-container12">
                                    <h1 class="nfl-text025">Play On</h1>
                                </div>
                                <div class="nfl-container15">
                                    <h1 class="nfl-text025">Status</h1>
                                </div>
                            </div>
                        @endif
         
                        <!-- Team row -->
                        @include('pages.partials.team-row', ['data' => $data, 'index' => $index])
                    @endforeach
                </div>
                @endif

                <!-- Teams Ranked 25-30 Section -->
                @if($sleeperCellTeams->count() > 0)
                <div style="margin-bottom: 30px; width: 100%;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h2 class="double-border">SLEEPER CELL</h2>
                    </div>
                    @php $currentConference = ''; @endphp
                    @foreach ($sleeperCellTeams as $index => $data)
                        @if($data->conference !== $currentConference)
                            @php $currentConference = $data->conference; @endphp
                            <!-- Display conference header -->
                            <div class="nfl-container07" style="height: 70px; display: flex;">
                                <div class="nfl-container08" style="padding: 30px 12px;justify-content: left !important;flex-direction: row;    background: white;">
                                    <h1 class="nfl-text025 conference-name" style="text-align: left ;padding-left: 12px;    color: black;" data-rank="{{ str_replace('Teams Ranked ', '', $data->conference) }}">{{ $data->conference }}</h1>
                                </div>
                                <div class="nfl-container09">
                                    <h1 class="nfl-text025">Line</h1>
                                </div>
                                <div class="nfl-container10">
                                    <h1 class="nfl-text025">Foe</h1>
                                </div>
                                <div class="nfl-container10">
                                    <h1 class="nfl-text025">Home</h1>
                                </div>
                                <div class="nfl-container12">
                                    <h1 class="nfl-text025">Favs</h1>
                                </div>
                                <div class="nfl-container11">
                                    <h1 class="nfl-text025">Away</h1>
                                </div>
                                <div class="nfl-container14">
                                    <h1 class="nfl-text025">Dogs</h1>
                                </div>
                                <div class="nfl-container12">
                                    <h1 class="nfl-text025">Play On</h1>
                                </div>
                                <div class="nfl-container15">
                                    <h1 class="nfl-text025">Status</h1>
                                </div>
                            </div>
                        @endif
         
                        <!-- Team row -->
                        @include('pages.partials.team-row', ['data' => $data, 'index' => $index])
                    @endforeach
                </div>
                @endif
            </div>
            
            <div class="" style="text-align: center; width: 100%; margin-top:50px;">
                <p style="padding: 0px 20px;">*Mobile Visitors... Flip Your Device For Desktop View</p>
            </div>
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

    // Function to update conference headers visibility
    function updateConferenceHeaders() {
        $('.nfl-container07').each(function () {
            // Check if there's any visible .nfl-container18 after the header
            const hasVisibleTeams = $(this)
                .nextUntil('.nfl-container07', '.nfl-container18')
                .filter(function () {
                    return $(this).css('display') === 'flex';
                }).length > 0;

            // Show or hide the header based on visible teams
            $(this).css('display', hasVisibleTeams ? 'flex' : 'none');
        });
    }

    // Toggle the view button functionality
    $('#toggle-view').on('click', function () {
        var currentText = $(this).text().trim();
        console.log('Button clicked, current text:', currentText);
        console.log('Conference view exists:', $('#conference-view').length);
        console.log('Series view exists:', $('#series-view').length);
        
        if (currentText === "View Active" || currentText === "Show Active") {
            // Show series-based view (active teams only)
            console.log('Switching to series view');
            $('#conference-view').fadeOut(300, function() {
                $('#series-view').fadeIn(300);
                // Add margin-top when switching to series view
                $('#series-view').css('margin-top', '-62px');
            });
            $(this).text("View All");
        } else {
            // Show conference-based view (all teams)
            console.log('Switching to conference view');
            $('#series-view').fadeOut(300, function() {
                $('#conference-view').fadeIn(300);
                // Remove margin-top when switching back to conference view
                $('#series-view').css('margin-top', '0px');
            });
            $(this).text("View Active");
        }
    });

    // Initial conference headers update
    updateConferenceHeaders();
});
</script>

@endsection
