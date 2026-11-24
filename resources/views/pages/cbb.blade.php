@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">


<style>
   body{
     font-family: 'Times New Roman', sans-serif;
                                                
   }
   .desktop{
      display: block;
   }
    .mobile{
      display: none;
   }
   h1, h2, h3, h4, h5, h6,span {
    font-family: 'Times New Roman', sans-serif;
   }
      span a{
      font-family: 'Times New Roman', sans-serif;
   }
   .nba-container02 {
      background-image: url(/img/helmets/matchup2.png) !important;
      background-position: center;
      background-size: contain;
      background-repeat: no-repeat;
      padding: 3.5rem 0;
   }
   a:hover{
      color:#f28500;
   }
   .nba-container{
         overflow: hidden;
   }
   .nba-container07{
      background-color: #f28500;
   }
   @media (max-width: 767px) {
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
   }

.playon-header {
   flex: 0 0 auto;
   width: 8% !important;
   height: 40px;
   display: flex;
   align-items: center;
   justify-content: center;
   border: none !important;
   border-width: 0 !important;
   padding-top: 0 !important;
   padding-bottom: 0 !important;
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
@media (max-width: 767px) {
   .playon-header,
   .playon-cell {
      width: 9% !important;
   }
   .playon-header .nba-text025 {
      font-size: 10px;
   }
}
</style>

@php
    $goodCount = 0; // Initialize counter variable
    $badCount = 0; // Initialize counter variable
    $uglyCount = 0; // Initialize counter variable
    $tvgoodCount = 0; // Initialize counter variable
    $tvbadCount = 0; // Initialize counter variable
    $miscCount = 0; // Initialize counter variable
    $date_database = '';
    // Calculate the count of items where the category is 'The Good'
    foreach ($combinedData as $data) {
      if ($data->team_id  == '506' && $data->game  == 'today') {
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
        
        if ($data->category == 'The TV Good') {
            $tvgoodCount++;
        }
        if ($data->category == 'The TV Bad') {
            $tvbadCount++;
        }

        if ($data->category == 'Misc') {
            $miscCount++;
        }
    }
@endphp
<div class="nba-container">
   <div class="nba-container01">
      @foreach ($combinedData as $data)
         @if ($data->team_id  == '506' && $data->game  == 'today') 
          <!-- <div class="sports-data-division-wrapper" id="overtime">
            <div class="sports-data-header">
                <h2>NBA MATCHUPS</h2>
            </div>
        </div> -->
      <div class="nba-container02">
         <div class="nba-container03">
            <!-- <span class="nba-text">
            <span>Yesterday W-L Tally</span>
            <br>
            <span>{{ $data->category }}</span>
            <br>
            <span>{{ $data->mrt }}</span>
            </span> -->
            <span class="nba-text">
            <span>&nbsp;</span>
            <br>
            <span><a href="{{url('cbb2minsy')}}">Y'Day</a></span>
            <br>
            <span>&nbsp;</span>
            </span>
         </div>
         <div class="nba-container04">
            <span class="nba-text009 ats_ou_text">
               <span><a href="{{url('cbb2mins')}}"  style="color: #f28500;">ATS</a></span>
               <span><a href="{{url('cbb2minsou')}}">OU</a></span></span>
         </div>
         <div class="nba-container05">
            <!-- <span class="nba-text009">
            <span>{!! $data->the_category !!}</span>
            <br>
            <span>{{ $data->one_loss }}</span>
            <br>
            <span>{{ $data->two_loss }}</span>
            </span> -->
            <span class="nba-text009">
            <span>&nbsp;</span>
            <br>
            <span>{{ $date_database }}</span>
            <br>
            <span>&nbsp;</span>
            </span>
         </div>
      </div>
      @endif 
      @endforeach


<!-- the good loop -->

<div class="nba-container06">
   @if ($goodCount > 0) 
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
         <div class="nba-container13">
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
            <h1 class="nba-text025">Play</h1>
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
                  <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
                  <span class="team-name team-name-custom-font-size desktop">{{ $data->team_name }}</span>
                  <span class="team-name team-name-custom-font-size mobile">{{ $data->team_name_mobile }}</span>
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
               <div class="nba-container24">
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
         @if($playOnTeam)
            <div>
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
         @endif

   @endforeach

</div>

<div class="nba-container06">
<!-- the bad -->
@if ($badCount > 0) 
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
      <div class="nba-container13">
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
         <h1 class="nba-text025">Play</h1>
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
         <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
         <span class="team-name team-name-custom-font-size desktop">{{ $data->team_name }}</span>
         <span class="team-name team-name-custom-font-size mobile">{{ $data->team_name_mobile }}</span>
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
      <div class="nba-container24">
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
         @if($playOnTeam)
            <div>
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
        @endif

@endforeach

</div>


<!-- the ugly -->
<div class="nba-container06">
@if ($uglyCount > 0) 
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
      <div class="nba-container13">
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
         <h1 class="nba-text025">Play</h1>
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
         <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
         <span class="team-name team-name-custom-font-size desktop">{{ $data->team_name }}</span>
         <span class="team-name team-name-custom-font-size mobile">{{ $data->team_name_mobile }}</span>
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
      <div class="nba-container24">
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
         @if($playOnTeam)
            <div>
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
        @endif

@endforeach

</div>



<!-- the tv good -->
<div class="nba-container06">
   @if ($tvgoodCount > 0) 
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
         <div class="nba-container13">
            <h1 class="nba-text025">The TV Good</h1>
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
            <h1 class="nba-text025">Play</h1>
         </div>
      </div>
   @endif 
   @foreach ($combinedData as $data)
           @if ($tvgoodCount > 0 && $data->category == 'The TV Good')  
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
            <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
            <span class="team-name team-name-custom-font-size desktop">{{ $data->team_name }}</span>
            <span class="team-name team-name-custom-font-size mobile">{{ $data->team_name_mobile }}</span>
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
         <div class="nba-container24">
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
         @if($playOnTeam)
            <div>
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
           @endif
   
   @endforeach
   
   </div>


   
<!-- the tv bad -->
<div class="nba-container06">
   @if ($tvbadCount > 0) 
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
         <div class="nba-container13">
            <h1 class="nba-text025">The TV Bad</h1>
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
            <h1 class="nba-text025">Play</h1>
         </div>
      </div>
   @endif 
   @foreach ($combinedData as $data)
           @if ($tvbadCount > 0 && $data->category == 'The TV Bad')  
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
            <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
            <span class="team-name team-name-custom-font-size desktop">{{ $data->team_name }}</span>
            <span class="team-name team-name-custom-font-size mobile">{{ $data->team_name_mobile }}</span>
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
         <div class="nba-container24">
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
         @if($playOnTeam)
            <div>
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
           @endif
   
   @endforeach
   
   </div>

   <!-- misc -->
   <div class="nba-container06">
   @if ($miscCount > 0) 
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
         <div class="nba-container13">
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
            <h1 class="nba-text025">Play</h1>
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
            <img alt="image" src="{{ $data->logo }}" class="nba-image1 image-left">
            <span class="team-name team-name-custom-font-size desktop">{{ $data->team_name }}</span>
            <span class="team-name team-name-custom-font-size mobile">{{ $data->team_name_mobile }}</span>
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
         <div class="nba-container24">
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
         @if($playOnTeam)
            <div>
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
         @endif

   @endforeach

   </div>
   <div class="" style="text-align: center;    width: 100%;">
         <p style="padding: 0px 20px;">*Mobile Visitors... Flip Your Device For Desktop View</p>
   </div>
   <div class="nba-container18">
         <p><a href="{{url('cbb2minsy')}}">Yesterday</p></a> <p style="padding: 0px 20px;"> | </p><p><a href="{{url('cbb2minsouy')}}">Today</p></a>
   </div>

      
   </div>
</div>





@endsection