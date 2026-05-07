@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">


<style>
   body{
     font-family: 'Times New Roman', sans-serif;
                                                
   }
   h1, h2, h3, h4, h5, h6,span {
    font-family: 'Times New Roman', sans-serif;
}   span a{
    font-family: 'Times New Roman', sans-serif;
}
.sports-data-header {
    background-image: url(/img/helmets/matchup.png);
    background-position: center;
    background-size: contain;
    background-repeat: no-repeat;
    padding: 3.5rem 0;
}
/* New report-style header */
.sdh-header {
    background-image: url(/img/helmets/matchup2.png);
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 77px 90px;
    width: 100%;
    color: #fff;
}
.sdh-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}
.sdh-yday a, .sdh-yday-label, .sdh-yday-date {
    color: #fff;
    font-weight: 700;
    font-size: 24px;
    text-decoration: none;
}
.sdh-yday-sep {
    width: 80%;
    margin: 4px auto;
    border: 0;
    border-top: 2px solid #fff;
}
.sdh-title h2 {
    color: #fff;
    font-size: 32px;
    font-weight: 700;
    margin: 0;
    line-height: 1.2;
}
.sdh-logo img {
    height: 110px;
    width: auto;
    object-fit: contain;
}
.sdh-metrics {
    flex-direction: column;
    gap: 6px;
}
.sdh-metric a {
    font-size: 24px;
    font-weight: 700;
    text-decoration: none;
}
.sdh-metric-ats {
    border-bottom: 2px solid #fff;
    padding-bottom: 2px;
}
.sdh-metric-separator {
    display: none;
}
.sdh-ytd-year, .sdh-ytd-wl {
    font-size: 15px;
    font-weight: 700;
    line-height: 1.3;
}
.sdh-ytd-boxes {
    display: flex;
    gap: 8px;
    margin-top: 4px;
}
.sdh-ytd-box {
    width: 38px;
    height: 38px;
    background: #fff;
    color: #000;
    font-weight: 700;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 2px;
}
@media (max-width: 1024px) {
    .sdh-header { padding: 10px 16px; gap: 10px; }
    .sdh-title h2 { font-size: 24px; }
    .sdh-logo img { height: 80px; }
    .sdh-metric a { font-size: 22px; }
    .sdh-yday a, .sdh-yday-label, .sdh-yday-date { font-size: 18px; }
    .sdh-ytd-box { width: 30px; height: 30px; font-size: 16px; }
}
@media (max-width: 768px) {
    .sdh-header { padding: 8px; gap: 6px; flex-wrap: wrap; }
    .sdh-title h2 { font-size: 18px; }
    .sdh-logo img { height: 50px; }
    .sdh-metric a { font-size: 16px; }
    .sdh-metrics { gap: 4px; }
    .sdh-yday a, .sdh-yday-label, .sdh-yday-date { font-size: 14px; }
    .sdh-ytd-year, .sdh-ytd-wl { font-size: 12px; }
    .sdh-ytd-box { width: 22px; height: 22px; font-size: 12px; }
}
a:hover{
   color:#f28500;
}
.nba-container{
       overflow: hidden;
}

.nba-container02 {
    background-position: center;
    background-size: contain;
    background-repeat: no-repeat;
    padding: 3.5rem 0;
}
.playon-header {
   flex: 0 0 auto;
   width: 8% !important;
   height: 40px;
   display: flex;
   align-items: center;
   justify-content: center;
}
.playon-cell {
   flex: 0 0 auto;
   width: 8% !important;
   height: 60px;
   display: flex;
   align-items: center;
   padding-top: 30px;
   padding-bottom: 30px;
   justify-content: center;
}
.category-header,
.category-cell {
   width: 17% !important;
}
.nba-container07 {
   height: 70px;
   display: flex;
   position: relative;
}
.nba-container07::after {
   content: '';
   position: absolute;
   top: 2px;
   left: 2px;
   right: 2px;
   bottom: 2px;
   border: 3px solid #ffffff;
   pointer-events: none;
}
@media (max-width: 767px) {
   .playon-header,
   .playon-cell {
      width: 9% !important;
   }
   .category-header,
   .category-cell {
      width: 21% !important;
   }
   .playon-header .nba-text025 {
      font-size: 10px;
   }
   .team-name-custom-font-size{
      font-size: 9px;
   }
   .image-left {
        margin-right: 0px;
        margin-top: 5px;
    }
   .image-right {
        margin-top: 5px;
    }
    .desktop{
      display: none;
   }
    .mobile{
      display: none;
   }
   .nba-container04 {
        width: 56% !important;
    }
}
</style>
@php
    $goodCount = 0; // Initialize counter variable
    $badCount = 0; // Initialize counter variable
    $uglyCount = 0; // Initialize counter variable
    $miscCount = 0; // Initialize counter variable
    $date_database = '';
    // Calculate the count of items where the category is 'The Good'
    foreach ($combinedData as $data) {
      if ($data->team_id  == '506'  && $data->game  == 'yesterday') {
            $date_database = $data->type;
        }
        if ($data->category == 'The Good') {
            $goodCount++;
        }
        if ($data->category == 'The Bad') {
            $badCount++;
        }
        if ($data->category == 'The Ugly') {
            $uglyCount++;
        }
        if ($data->category == 'Misc') {
            $miscCount++;
        }
    }
@endphp
    <div>
<div class="nba-container">
   <div class="nba-container01">
      @foreach ($combinedData as $data)
         @if ($data->team_id  == '506' && $data->game  == 'yesterday') 
          <!-- <div class="sports-data-division-wrapper" id="overtime">
            <div class="sports-data-header">
                <h2>NBA MATCHUPS</h2>
            </div>
        </div> -->
      <div class="sdh-header">
         <div class="sdh-section sdh-yday">
            <span class="sdh-yday-label"><a href="{{url('nba2mins')}}">Today</a></span>
            <hr class="sdh-yday-sep">
            <span class="sdh-yday-date">{{ $date_database }}</span>
         </div>
         <div class="sdh-section sdh-title">
            <h2>2 Mins<br>Team Report</h2>
         </div>
         <div class="sdh-section sdh-metrics">
            <span class="sdh-metric sdh-metric-ats"><a href="{{url('nba2mins')}}" style="color:#FF6600;">ATS</a></span>
            <span class="sdh-metric"><a href="{{url('nba2minsou')}}" style="color:#fff;">OU</a></span>
         </div>
         <div class="sdh-section sdh-ytd">
            <span class="sdh-ytd-year">{{ $data->ytd_date ?? '2025 YTD' }}</span>
            <span class="sdh-ytd-wl">Wins Loss</span>
            <div class="sdh-ytd-boxes">
               <div class="sdh-ytd-box">{{ $data->ytd_win ?? '0' }}</div>
               <div class="sdh-ytd-box">{{ $data->ytd_loss ?? '0' }}</div>
            </div>
         </div>
      </div>
      @endif 
      @endforeach



<!-- the good loop -->

@if ($goodCount > 0) 
<div class="nba-container06">
   <div class="nba-container07">
      <div class="nba-container08">
         <h1 class="nba-text025"></h1>
      </div>
      <div class="nba-container09">
         <h1 class="nba-text025">MRT</h1>
      </div>
      <div class="nba-container10">
         <h1 class="nba-text025">
            <span>One</span>
            <br>
            <span>Loss</span>
            <br>
         </h1>
      </div>
      <div class="nba-container11">
         <h1 class="nba-text025">
            <span>Two</span>
            <br>
            <span>Loss</span>
            <br>
         </h1>
      </div>
      <div class="nba-container12">
         <h1 class="nba-text025">Type</h1>
      </div>
      <div class="nba-container13 category-header">
         <h1 class="nba-text025">The Good</h1>
      </div>
      <div class="nba-container14">
         <h1 class="nba-text025">Line</h1>
      </div>
      <div class="nba-container15">
         <h1 class="nba-text025">
            <span>Avg</span>
            <br>
            <span>Line</span>
            <br>
         </h1>
      </div>
      <div class="nba-container16">
         <h1 class="nba-text025">
            <span>Avg</span>
            <br>
            <span>LDiff</span>
            <br>
         </h1>
      </div>
      <div class="nba-container17">
         <h1 class="nba-text025">YTD</h1>
      </div>
      <div class="nba-container22 playon-header">
         <h1 class="nba-text025">Play On</h1>
      </div>
      <div class="nba-container08 dupimage">
         <h1 class="nba-text025">W / L</h1>
      </div>
   </div>
@endif 
@foreach ($combinedData as $data)
        @if ($goodCount > 0 && $data->category == 'The Good')  
        @php
            $image_display = '';
            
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
                  $image_display = $data->logo; // You can set a default image here if needed
                  break;
          }
        @endphp
        @php
            $playOnTeam = null;
            if (!empty($data->play_on)) {
                $playOnTeam = DB::table('teams')
                    ->leftJoin('teams_name', 'teams_name.team_id', '=', 'teams.team_id')
                    ->select('teams.id', 'teams.team_name', 'teams.team_abbreviation', 'teams.logo', 'teams_name.team_nickname')
                    ->where('teams.id', $data->play_on)
                    ->first();
            }
        @endphp


   <div class="nba-container18">
      <div class="nba-container19">
      {{-- <span class="team-name team-name-custom-font-size">{{ $data->team_location }}</span> --}}
         <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
      <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> {{ $data->mrt }}
         </h1>
      </div>
      <div class="nba-container21">
         <h1 class="nba-text045">
            <span>{{ $data->one_loss }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container22">
         <h1 class="nba-text048">
            <span>{{ $data->two_loss }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container23">
         <h1 class="nba-text051">{{ $data->type }}</h1>
      </div>
      <div class="nba-container24 category-cell">
         <h1 class="nba-text052">{!! $data->the_category !!}
         </h1>
      </div>
      <div class="nba-container25">
         <h1 class="nba-text053">{{ $data->line }}
         </h1>
      </div>
      <div class="nba-container26">
         <h1 class="nba-text054">
            <span>{{ $data->avg_line }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container27">
         <h1 class="nba-text057">
            <span>{{ $data->avg_ldiff }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container28">
         <h1 class="nba-text060">{{ $data->ytd }}
         </h1>
      </div>
      <div class="nba-container19 playon-cell">
         <div>
         @if($playOnTeam)
            <div >
               <div class="nba-container19 dupimage" style="width: 100% !important;flex-direction: column;justify-content: flex-start;">
                  <img alt="image" src="{{ asset($playOnTeam->logo) }}" class="nba-image1 image-left">
                  <span class="team-name team-name-custom-font-size desktop" title="{{ $playOnTeam->team_nickname ?? $playOnTeam->team_name }}">{{ $playOnTeam->team_nickname ?? preg_replace('/^.*\s/u', '', $playOnTeam->team_name) }}</span>
               </div>
            </div>
         @else
            <h1 class="nba-text048"></h1>
         @endif
         </div>
      </div>
      <div class="nba-container19 dupimage">
         <img alt="image" src="{{ $image_display }}" class="nba-image1 image-right">
         @if ($data->status != 'Win' && $data->status != 'Loss' && $data->status != 'Rain' && $data->status != 'Rain1' && $data->status != 'Push' && $data->status != 'Ghost')
               <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
         @endif
      </div>
   </div>
        @endif

@endforeach

</div>

<!-- the bad -->
@if ($badCount > 0) 
<div class="nba-container06">
   <div class="nba-container07">
      <div class="nba-container08">
         <h1 class="nba-text025"></h1>
      </div>
      <div class="nba-container09">
         <h1 class="nba-text025">MRT</h1>
      </div>
      <div class="nba-container10">
         <h1 class="nba-text025">
            <span>One</span>
            <br>
            <span>Loss</span>
            <br>
         </h1>
      </div>
      <div class="nba-container11">
         <h1 class="nba-text025">
            <span>Two</span>
            <br>
            <span>Loss</span>
            <br>
         </h1>
      </div>
      <div class="nba-container12">
         <h1 class="nba-text025">Type</h1>
      </div>
      <div class="nba-container13 category-header">
         <h1 class="nba-text025">The Bad</h1>
      </div>
      <div class="nba-container14">
         <h1 class="nba-text025">Line</h1>
      </div>
      <div class="nba-container15">
         <h1 class="nba-text025">
            <span>Avg</span>
            <br>
            <span>Line</span>
            <br>
         </h1>
      </div>
      <div class="nba-container16">
         <h1 class="nba-text025">
            <span>Avg</span>
            <br>
            <span>LDiff</span>
            <br>
         </h1>
      </div>
      <div class="nba-container17">
         <h1 class="nba-text025">YTD</h1>
      </div>
      <div class="nba-container22 playon-header">
         <h1 class="nba-text025">Play On</h1>
      </div>
      <div class="nba-container08 dupimage">
         <h1 class="nba-text025">W / L<h1>
      </div>
   </div>
@endif 
@foreach ($combinedData as $data)
        @if ($badCount > 0 && $data->category == 'The Bad')  
        @php
            $image_display = '';
            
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
                  $image_display = $data->logo; // You can set a default image here if needed
                  break;
          }
        @endphp
        @php
            $playOnTeam = null;
            if (!empty($data->play_on)) {
                $playOnTeam = DB::table('teams')
                    ->leftJoin('teams_name', 'teams_name.team_id', '=', 'teams.team_id')
                    ->select('teams.id', 'teams.team_name', 'teams.team_abbreviation', 'teams.logo', 'teams_name.team_nickname')
                    ->where('teams.id', $data->play_on)
                    ->first();
            }
        @endphp
   <div class="nba-container18">
      <div class="nba-container19">
      {{-- <span class="team-name team-name-custom-font-size">{{ $data->team_location }}</span> --}}
         <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
      <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> {{ $data->mrt }}
         </h1>
      </div>
      <div class="nba-container21">
         <h1 class="nba-text045">
            <span>{{ $data->one_loss }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container22">
         <h1 class="nba-text048">
            <span>{{ $data->two_loss }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container23">
         <h1 class="nba-text051">{{ $data->type }}</h1>
      </div>
      <div class="nba-container24 category-cell">
         <h1 class="nba-text052">{!! $data->the_category !!}
         </h1>
      </div>
      <div class="nba-container25">
         <h1 class="nba-text053">{{ $data->line }}
         </h1>
      </div>
      <div class="nba-container26">
         <h1 class="nba-text054">
            <span>{{ $data->avg_line }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container27">
         <h1 class="nba-text057">
            <span>{{ $data->avg_ldiff }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container28">
         <h1 class="nba-text060">{{ $data->ytd }}
         </h1>
      </div>
      <div class="nba-container19 playon-cell">
         <div>
         @if($playOnTeam)
            <div >
               <div class="nba-container19 dupimage" style="width: 100% !important;flex-direction: column;justify-content: flex-start;">
                  <img alt="image" src="{{ asset($playOnTeam->logo) }}" class="nba-image1 image-left">
                  <span class="team-name team-name-custom-font-size desktop" title="{{ $playOnTeam->team_nickname ?? $playOnTeam->team_name }}">{{ $playOnTeam->team_nickname ?? preg_replace('/^.*\s/u', '', $playOnTeam->team_name) }}</span>
               </div>
            </div>
         @else
            <h1 class="nba-text048"></h1>
         @endif
         </div>
      </div>
      <div class="nba-container19 dupimage">
         <img alt="image" src="{{ $image_display }}" class="nba-image1 image-right">
         @if ($data->status != 'Win' && $data->status != 'Loss' && $data->status != 'Rain' && $data->status != 'Rain1' && $data->status != 'Push' && $data->status != 'Ghost')
               <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
         @endif
      </div>
   </div>
        @endif

@endforeach

</div>


<!-- the bad -->
@if ($uglyCount > 0) 
<div class="nba-container06">
   <div class="nba-container07">
      <div class="nba-container08">
         <h1 class="nba-text025"></h1>
      </div>
      <div class="nba-container09">
         <h1 class="nba-text025">MRT</h1>
      </div>
      <div class="nba-container10">
         <h1 class="nba-text025">
            <span>One</span>
            <br>
            <span>Loss</span>
            <br>
         </h1>
      </div>
      <div class="nba-container11">
         <h1 class="nba-text025">
            <span>Two</span>
            <br>
            <span>Loss</span>
            <br>
         </h1>
      </div>
      <div class="nba-container12">
         <h1 class="nba-text025">Type</h1>
      </div>
      <div class="nba-container13 category-header">
         <h1 class="nba-text025">The Ugly</h1>
      </div>
      <div class="nba-container14">
         <h1 class="nba-text025">Line</h1>
      </div>
      <div class="nba-container15">
         <h1 class="nba-text025">
            <span>Avg</span>
            <br>
            <span>Line</span>
            <br>
         </h1>
      </div>
      <div class="nba-container16">
         <h1 class="nba-text025">
            <span>Avg</span>
            <br>
            <span>LDiff</span>
            <br>
         </h1>
      </div>
      <div class="nba-container17">
         <h1 class="nba-text025">YTD</h1>
      </div>
      <div class="nba-container22 playon-header">
         <h1 class="nba-text025">Play On</h1>
      </div>
      <div class="nba-container08 dupimage">
         <h1 class="nba-text025">W / L</h1>
      </div>
   </div>
@endif 
@foreach ($combinedData as $data)
        @if ($uglyCount > 0 && $data->category == 'The Ugly')  
        @php
            $image_display = '';
            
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
                  $image_display = $data->logo; // You can set a default image here if needed
                  break;
          }
        @endphp
        @php
            $playOnTeam = null;
            if (!empty($data->play_on)) {
                $playOnTeam = DB::table('teams')
                    ->leftJoin('teams_name', 'teams_name.team_id', '=', 'teams.team_id')
                    ->select('teams.id', 'teams.team_name', 'teams.team_abbreviation', 'teams.logo', 'teams_name.team_nickname')
                    ->where('teams.id', $data->play_on)
                    ->first();
            }
        @endphp
   <div class="nba-container18">
      <div class="nba-container19">
      {{-- <span class="team-name team-name-custom-font-size">{{ $data->team_location }}</span> --}}
         <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
      <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> {{ $data->mrt }}
         </h1>
      </div>
      <div class="nba-container21">
         <h1 class="nba-text045">
            <span>{{ $data->one_loss }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container22">
         <h1 class="nba-text048">
            <span>{{ $data->two_loss }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container23">
         <h1 class="nba-text051">{{ $data->type }}</h1>
      </div>
      <div class="nba-container24 category-cell">
         <h1 class="nba-text052">{!! $data->the_category !!}
         </h1>
      </div>
      <div class="nba-container25">
         <h1 class="nba-text053">{{ $data->line }}
         </h1>
      </div>
      <div class="nba-container26">
         <h1 class="nba-text054">
            <span>{{ $data->avg_line }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container27">
         <h1 class="nba-text057">
            <span>{{ $data->avg_ldiff }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container28">
         <h1 class="nba-text060">{{ $data->ytd }}
         </h1>
      </div>
      <div class="nba-container19 playon-cell">
         <div>
         @if($playOnTeam)
            <div >
               <div class="nba-container19 dupimage" style="width: 100% !important;flex-direction: column;justify-content: flex-start;">
                  <img alt="image" src="{{ asset($playOnTeam->logo) }}" class="nba-image1 image-left">
                  <span class="team-name team-name-custom-font-size desktop" title="{{ $playOnTeam->team_nickname ?? $playOnTeam->team_name }}">{{ $playOnTeam->team_nickname ?? preg_replace('/^.*\s/u', '', $playOnTeam->team_name) }}</span>
               </div>
            </div>
         @else
            <h1 class="nba-text048"></h1>
         @endif
         </div>
      </div>
      <div class="nba-container19 dupimage">
         <img alt="image" src="{{ $image_display }}" class="nba-image1 image-right">
         @if ($data->status != 'Win' && $data->status != 'Loss' && $data->status != 'Rain' && $data->status != 'Rain1' && $data->status != 'Push' && $data->status != 'Ghost')
               <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
         @endif
      </div>
   </div>
        @endif

@endforeach


<!-- misc -->
@if ($miscCount > 0) 
<div class="nba-container06">
   <div class="nba-container07">
      <div class="nba-container08">
         <h1 class="nba-text025"></h1>
      </div>
      <div class="nba-container09">
         <h1 class="nba-text025">MRT</h1>
      </div>
      <div class="nba-container10">
         <h1 class="nba-text025">
            <span>One</span>
            <br>
            <span>Loss</span>
            <br>
         </h1>
      </div>
      <div class="nba-container11">
         <h1 class="nba-text025">
            <span>Two</span>
            <br>
            <span>Loss</span>
            <br>
         </h1>
      </div>
      <div class="nba-container12">
         <h1 class="nba-text025">Type</h1>
      </div>
      <div class="nba-container13 category-header">
         <h1 class="nba-text025">Misc</h1>
      </div>
      <div class="nba-container14">
         <h1 class="nba-text025">Line</h1>
      </div>
      <div class="nba-container15">
         <h1 class="nba-text025">
            <span>Avg</span>
            <br>
            <span>Line</span>
            <br>
         </h1>
      </div>
      <div class="nba-container16">
         <h1 class="nba-text025">
            <span>Avg</span>
            <br>
            <span>LDiff</span>
            <br>
         </h1>
      </div>
      <div class="nba-container17">
         <h1 class="nba-text025">YTD</h1>
      </div>
      <div class="nba-container22 playon-header">
         <h1 class="nba-text025">Play On</h1>
      </div>
      <div class="nba-container08 dupimage">
         <h1 class="nba-text025">W / L</h1>
      </div>
   </div>
@endif 
@foreach ($combinedData as $data)
        @if ($miscCount > 0 && $data->category == 'Misc')  
        @php
            $image_display = '';
            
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
                  $image_display = $data->logo; // You can set a default image here if needed
                  break;
          }
        @endphp
        @php
            $playOnTeam = null;
            if (!empty($data->play_on)) {
                $playOnTeam = DB::table('teams')
                    ->leftJoin('teams_name', 'teams_name.team_id', '=', 'teams.team_id')
                    ->select('teams.id', 'teams.team_name', 'teams.team_abbreviation', 'teams.logo', 'teams_name.team_nickname')
                    ->where('teams.id', $data->play_on)
                    ->first();
            }
        @endphp
   <div class="nba-container18">
      <div class="nba-container19">
      {{-- <span class="team-name team-name-custom-font-size">{{ $data->team_location }}</span> --}}
         <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
      <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> {{ $data->mrt }}
         </h1>
      </div>
      <div class="nba-container21">
         <h1 class="nba-text045">
            <span>{{ $data->one_loss }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container22">
         <h1 class="nba-text048">
            <span>{{ $data->two_loss }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container23">
         <h1 class="nba-text051">{{ $data->type }}</h1>
      </div>
      <div class="nba-container24 category-cell">
         <h1 class="nba-text052">{!! $data->the_category !!}
         </h1>
      </div>
      <div class="nba-container25">
         <h1 class="nba-text053">{{ $data->line }}
         </h1>
      </div>
      <div class="nba-container26">
         <h1 class="nba-text054">
            <span>{{ $data->avg_line }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container27">
         <h1 class="nba-text057">
            <span>{{ $data->avg_ldiff }}
            </span>
            <br>
         </h1>
      </div>
      <div class="nba-container28">
         <h1 class="nba-text060">{{ $data->ytd }}
         </h1>
      </div>
      <div class="nba-container19 playon-cell">
         <div>
         @if($playOnTeam)
            <div >
               <div class="nba-container19 dupimage" style="width: 100% !important;flex-direction: column;justify-content: flex-start;">
                  <img alt="image" src="{{ asset($playOnTeam->logo) }}" class="nba-image1 image-left">
                  <span class="team-name team-name-custom-font-size desktop" title="{{ $playOnTeam->team_nickname ?? $playOnTeam->team_name }}">{{ $playOnTeam->team_nickname ?? preg_replace('/^.*\s/u', '', $playOnTeam->team_name) }}</span>
               </div>
            </div>
         @else
            <h1 class="nba-text048"></h1>
         @endif
         </div>
      </div>
      <div class="nba-container19 dupimage">
         <img alt="image" src="{{ $image_display }}" class="nba-image1 image-right">
         @if ($data->status != 'Win' && $data->status != 'Loss' && $data->status != 'Rain' && $data->status != 'Rain1' && $data->status != 'Push' && $data->status != 'Ghost')
               <span class="team-name team-name-custom-font-size desktop">{{ $data->team_nickname }}</span>
         @endif
      </div>
   </div>
        @endif

@endforeach


<div class="" style="text-align: center;    width: 100%;">
       <p style="padding: 0px 20px;">*Mobile Visitors... Flip Your Device For Desktop View</p>
</div>
<div class="nba-container18">
      <p><a href="{{url('nba2minsouy')}}">Yesterday</p></a> <p style="padding: 0px 20px;"> | </p><p><a href="{{url('nba2minsou')}}">Today</p></a></div>
</div>
</div>

      
   </div>
</div>
    </div>





@endsection