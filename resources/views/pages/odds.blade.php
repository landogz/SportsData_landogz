@extends('layouts.default')
@section('content')
<!-- betting begin -->
<div class="betting" id="in_play">
   <div class="container">
      <div class="betting-table">
         <div class="row">
            <div class="col-xl-2 col-lg-2">
               <div class="bett-menu">
                  <ul class="nav nav-tabs" id="myTab" role="tablist">
                     <li class="nav-item">
                        <a class="nav-link active" id="all-sports-tab" data-toggle="tab" href="#all-sports" role="tab" aria-controls="all-sports" aria-selected="true">
                        <i class="fa-solid fa-medal"></i>
                        <span class="text"> all sports </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="football-tab" data-toggle="tab" href="#football" role="tab" aria-controls="football" aria-selected="false">
                        <i class="fa-solid fa-football"></i>
                        <span class="text"> football </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="basketball-tab" data-toggle="tab" href="#basketball" role="tab" aria-controls="basketball" aria-selected="false">
                           <!-- <i class="flaticon-basketball-ball-variant"></i> -->
                           <i class="fa-solid fa-basketball"></i>
                           <span class="text"> Basketball </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="basketball-tab" data-toggle="tab" href="#baseball" role="tab" aria-controls="baseball" aria-selected="false">
                        <i class="fa-solid fa-baseball-bat-ball"></i>
                        <span class="text"> Baseball </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="hockey-tab" data-toggle="tab" href="#hockey" role="tab" aria-controls="hockey" aria-selected="false">
                        <i class="fa-solid fa-hockey-puck"></i>
                        <span class="text"> Ice hockey </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="volleyball-tab" data-toggle="tab" href="#volleyball" role="tab" aria-controls="volleyball" aria-selected="false">
                        <i class="fa-solid fa-volleyball"></i>
                        <span class="text"> FIFA </span>
                        </a>
                     </li>
                  <!--    <li class="nav-item">
                        <a class="nav-link" id="badminton-tab" data-toggle="tab" href="#badminton" role="tab" aria-controls="badminton" aria-selected="false">
                        <i class="fa-solid fa-golf-ball-tee"></i>
                        <span class="text"> GOLF </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="tennis-tab" data-toggle="tab" href="#tennis" role="tab" aria-controls="tennis" aria-selected="false">
                        <i class="fa-solid fa-baseball"></i>
                        <span class="text"> tennis </span>
                        </a>
                     </li> -->
                  </ul>
               </div>
            </div>
            <div class="col-xl-10 col-lg-10">
               <div class="tab-content bet-tab-content" id="myTabContent">
                  <div class="tab-pane fade show active" id="all-sports" role="tabpanel" aria-labelledby="all-sports-tab">
                     <div class="row sport-content-title">
                        <div class="col-xl-8 col-lg-6 ">
                           <h3>All Sports <span class="sport-content-conter">[30]</span>
                           </h3>
                        </div>
                        <div class="col-xl-4 col-lg-6" id="spor" style="margin-top: 15px;">
                        <span class="sport-content-conter" style="color: black !important; margin-left:-66px;">
                           <a href="#">SATURDAY </a> | <a href="#">SUNDAY DECEMBER 19</a>&nbsp; | <a href="#">MONDAY</a>
                           </span>
                        </div>
                     </div>
                     <div class="sports-list">
                        @php
                           $current_league = 0;
                        @endphp

                        @forelse ($odds as $odd)
                           @if ($odd[0]->sportsbook_id == 19)   
                              @if ($odd[0]->league_id != $current_league)
                                 <h4 class="title text-center">
                                    <div class="container">
                                       <div class="column1" id="header_">
                                          <div class="part-icon text-center">
                                             <img src="{{ asset($odd[0]->logo_one) }}" alt="NFL" height="70">
                                          </div>
                                       </div>
                                       <div class="column">
                                          <p style="margin-top: 7px;">
                                             <label class="toggleSwitch xlarge">
                                                <input type="checkbox" id="option_all" checked="" />
                                                <span>
                                                   <span>1st Half</span>
                                                   <span>Game</span>
                                                </span>
                                                <a></a>
                                             </label>
                                          </p>
                                       </div>
                                    </div>
                                 </h4>
                              @endif
                              <div style="overflow-x:scroll;">           
                                 <!-- table for Game Tab -->
                                 <table class="table table-striped" id="data_game_all" style="display: block">
                                    <thead class="center-vertical">
                                       <tr id="header_" style="width: 970px;">
                                          <th width="380">
                                             <div class="row">
                                                <div class="col-7 center-vertical" id="rot">ROT | TIME</div>
                                                <div class="col-5 center-vertical" id="gam">Game Scores</div>
                                             </div>
                                          </th>
                               
                                          <th width="95">Open</th>
                                          <th width="144">Last Hour</th>
                                          <th width="120">Current</th>
                                          <th width="120">1st Half</th>
                                          <th width="109">M Line</th>
                                       </tr>
                                    </thead>
                                    <tr>
                                       <td>
                                          <div class="single-sport-box">
                                             <div class="part-team center-vertical">
                                                <table id="first_table">
                                                   <tr style="font-size: 13px;padding-top: 10px;">
                                                      <th>
                                                         <p style="font-size: 10px;color: #ff6000;"><strong>{{ $odd[0]->time_input }}</strong></p>
                                                      </th>
                                                      <th></th>
                                                      <th>Side</th>
                                                      <th>O | U</th>
                                                      <th>MLine</th>
                                                   </tr>
                                                   <tbody style="line-height: 3;">
                                                      @forelse ($odd as $odd_team_data)
                                                         <tr>
                                                            <td>
                                                               <span class="team-name" style="font-size:15 px; font-weight:600;">
                                                                  <strong>{{ $odd_team_data->rot }}</strong> 
                                                               </span>
                                                            </td>
                                                            <td>
                                                               <img src="{{ asset($odd_team_data->logo) }}" alt="{{ $odd_team_data->team_abbreviation }}" height="35" style="display: inline-block;">
                                                               <span class="score-number" style="font-size:16px; font-weight:600; color: black;display: inline-block;">
                                                                  {{ $odd_team_data->team_name }} 
                                                               </span>
                                                            </td>
                                                            <td>
                                                               <span class="score-number" style="font-size:16px; font-weight:600;">
                                                                  42%
                                                               </span>
                                                            </td>
                                                            <td>
                                                               <span class="score-number" style="font-size:16px; font-weight:600;">
                                                                  13%
                                                               </span>
                                                            </td>
                                                            <td>
                                                               <span class="score-number" >
                                                                  22%
                                                               </span>
                                                            </td>
                                                         </tr>
                                                      @empty
                                                         <tr colspan="5">
                                                            <td>
                                                               <p>No Data Found!</p>
                                                            </td>
                                                         </tr>
                                                      @endforelse
                                                   </tbody>
                                                </table>
                                             </div>
                                          </div>
                                       </td>

                                       <td colspan="5">
                                          <div class="single-sport-box" style="background: #fff0 !important;border: none;">
                                             <div class="part-team center-vertical">
                                                <table style="border: none !important;" id="first_table1">
                                                   <tbody style="border-bottom: none;border: none !important;">
                                                     <tr style="border: none !important;">
                                                       <th colspan="5" style="padding: 0px;border-top: none;">
                                                         <div id="presented">
                                                           <span class="bet-price">
                                                             <b>ODDS Presented By : Consensus Lines</b>
                                                           </span>
                                                         </div>
                                                       </th>
                                                     </tr>
                                                   </tbody>
                                                   <tbody style="border: none;">
                                                      @forelse ($odd as $odd_team_data)
                                                         <tr>
                                                            <td width="95">
                                                               <span class="team-name1"> {{ $odd_team_data->open_game }} </span>
                                                            </td>
                                                            <td width="144">
                                                               <span class="team-name1"> 49.5 </span>
                                                            </td>
                                                            <td width="120">
                                                               <span class="team-name1"> {{ $odd_team_data->game }} </span>
                                                            </td>
                                                            <td width="120">
                                                               <span class="team-name1">
                                                                  {{ ((int)$odd_team_data->game > 0) ? substr($odd_team_data->first_half_ov_un, 1) :  $odd_team_data->first_half_game }}
                                                               </span>
                                                            </td>
                                                            <td width="109">
                                                               <span class="team-name1" style="text-transform: none;">
                                                                  @if((int)$odd_team_data->league_id == 9)
                                                                     @if($odd_team_data->money_line == '+0')
                                                                        pk
                                                                     @else
                                                                        {{ $odd_team_data->money_line }}
                                                                     @endif
                                                                  @else
                                                                     {{ $odd_team_data->money_line }}
                                                                  @endif
                                                               </span>
                                                            </td>
                                                         </tr>
                                                      @empty
                                                         <tr colspan="5">
                                                            <td>
                                                               <p>No Data Found!</p>
                                                            </td>
                                                         </tr>
                                                      @endforelse
                                                   </tbody>
                                                </table>
                                             </div>
                                          </div>
                                       </td>
                                    </tr>
                                 </table>

                                 <!-- Table for 1st Half -->
                                 <table class="table table-striped" id="data_half_all" style="display: none;">
                                    <thead class="center-vertical">
                                       <tr id="header_" style="width: 970px;">
                                          <th style="width: 380px;">
                                             <div class="row">
                                                <div class="col-7 center-vertical" id="rot">ROT | TIME</div>
                                                <div class="col-5 center-vertical" id="gam">Game Scores</div>
                                             </div>
                                          </th>
                                          <th width="95"></th>
                                          <th class="game" width="166">MyBookie</th>
                                          <th class="game" width="166">Westgate</th>
                                          <th class="game" width="166">Youwager</th>
                                       </tr>
                                    </thead>
                                    <tr>
                                       <td>
                                          <div class="single-sport-box">
                                             <div class="part-team center-vertical">
                                                <table id="first_table">
                                                   <tr style="font-size: 13px;padding-top: 10px;">
                                                      <th>
                                                         <p style="font-size: 10px;color: #ff6000;"><strong>{{ $odd[0]->time_input }}</strong></p>
                                                      </th>
                                                      <th></th>
                                                      <th>Side</th>
                                                      <th>O | U</th>
                                                      <th>MLine</th>
                                                   </tr>
                                                   <tbody style="line-height: 3;">
                                                      @forelse ($odd as $odd_team_data)
                                                         <tr>
                                                            <td>
                                                               <span class="team-name" style="font-size:15 px; font-weight:600;">
                                                                  <strong>{{ $odd_team_data->rot }}</strong> 
                                                               </span>
                                                            </td>
                                                            <td>
                                                               <img src="{{ asset($odd_team_data->logo) }}" alt="{{ $odd_team_data->team_abbreviation }}" height="35" style="display: inline-block;">
                                                               <span class="score-number" style="font-size:16px; font-weight:600; color: black;display: inline-block;">
                                                                  {{ $odd_team_data->team_name }} 
                                                               </span>
                                                            </td>
                                                            <td><span class="score-number" style="font-size:16px; font-weight:600;">42%</span></td>
                                                            <td><span class="score-number" style="font-size:16px; font-weight:600;">13%</span></td>
                                                            <td><span class="score-number" >22%</span></td>
                                                         </tr>
                                                         @empty
                                                           <tr colspan="5">
                                                              <td>
                                                                 <p>No Data Found!</p>
                                                              </td>
                                                           </tr>
                                                         @endforelse
                                                   </tbody>
                                                </table>
                                             </div>
                                          </div>
                                       </td>
                                       <td colspan="4">
                                          <div class="single-sport-box" style="background: #fff0 !important;border: none;">
                                             <div class="part-team center-vertical">
                                                <table style="border: none !important;" id="first_table1" class="allodds">
                                                   <tbody style="" id="presented">
                                                      <tr style="border: none !important;" >
                                                         <th width="143" style="padding: 0px;border-top: none;width: 143px;">
                                                            <div>
                                                               <span class="bet-price">
                                                                  <b>Open</b>
                                                               </span>
                                                            </div>
                                                         </th>
                                                         <th colspan="1" style="padding: 0px;border-top: none;">
                                                            <div >
                                                               <span class="bet-price">
                                                                  <b>Last Hour</b>
                                                               </span>
                                                            </div>
                                                         </th>
                                                         <th colspan="1" style="padding: 0px;border-top: none;">
                                                            <div  class="header_border_double">
                                                               <span class="bet-price">
                                                                  <b>Current</b>
                                                               </span>
                                                            </div>
                                                         </th>
                                                         <th colspan="1" style="padding: 0px;border-top: none;">
                                                            <div >
                                                               <span class="bet-price">
                                                                  <b>Last Hour</b>
                                                               </span>
                                                            </div>
                                                         </th>
                                                         <th colspan="1" style="padding: 0px;border-top: none;">
                                                            <div  class="header_border_double" >
                                                               <span class="bet-price">
                                                                  <b>Current</b>
                                                               </span>
                                                            </div>
                                                         </th>
                                                         <th colspan="1" style="padding: 0px;border-top: none;">
                                                            <div >
                                                               <span class="bet-price">
                                                                  <b>Last Hour</b>
                                                               </span>
                                                            </div>
                                                         </th>
                                                         <th colspan="1" style="padding: 0px;border-top: none;">
                                                            <div >
                                                               <span class="bet-price">
                                                                  <b>Current</b>
                                                               </span>
                                                            </div>
                                                         </th>
                                                      </tr>
                                                   </tbody>
                                                   <tbody style="border: none;">
                                                      @forelse ($odd as $odd_team_data)
                                                         <tr>
                                                            <td>
                                                               <span class="team-name1"> 47 </span>
                                                            </td>
                                                            <td>
                                                               <div class="border_single"><span class="team-name1"> 47 </span></div>                                               
                                                            </td>
                                                            <td>
                                                               <div class="border_double"><span class="team-name1"> 47 </span></div>                                               
                                                            </td>
                                                            <td>
                                                               <div class="border_single"><span class="team-name1"> 47 </span></div>                                               
                                                            </td>
                                                            <td>
                                                               <div class="border_double"><span class="team-name1"> 47 </span></div>                                               
                                                            </td>
                                                            <td>
                                                               <div class="border_single"><span class="team-name1"> 47 </span></div>                                               
                                                            </td>
                                                            <td>
                                                               <span class="team-name1"> 47 </span>
                                                            </td>
                                                         </tr>

                                                         @empty
                                                           <tr colspan="5">
                                                              <td>
                                                                 <p>No Data Found!</p>
                                                              </td>
                                                           </tr>
                                                         @endforelse
                                                   </tbody>
                                                </table>
                                             </div>
                                          </div>
                                       </td>
                                    </tr>
                                 </table>
                              </div>
                              @php
                                 $current_league = $odd[0]->league_id;
                              @endphp
                           @endif
                        @empty
                            <p>No data found!</p>
                        @endforelse
                        

               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
  const option_all = document.getElementById('option_all');
  const option_all_nba = document.getElementById('option_all_nba');
  const option_all_mlb = document.getElementById('option_all_mlb');
  const option_football = document.getElementById('option_football');
  const option_basketball = document.getElementById('option_basketball');
  const option_baseball = document.getElementById('option_baseball');
  const option_ice = document.getElementById('option_ice');
  const option_fifa = document.getElementById('option_fifa');
  const option_golf = document.getElementById('option_golf');
  const option_tennis = document.getElementById('option_tennis');



  var all_game = document.getElementById("data_game_all");
  var all_half = document.getElementById("data_half_all");
  var all_game_nba = document.getElementById("data_game_all_nba");
  var all_half_nba = document.getElementById("data_half_all_nba");
  var all_game_mlb = document.getElementById("data_game_all_mlb");
  var all_half_mlb = document.getElementById("data_half_all_mlb");
  var data_game_football = document.getElementById("data_game_football");
  var data_half_football = document.getElementById("data_half_football");
  var data_game_basketball = document.getElementById("data_game_basketball");
  var data_half_basketball = document.getElementById("data_half_basketball");
  var data_game_baseball = document.getElementsByClassName('data_game_baseball')[0];
  var data_half_baseball = document.getElementsByClassName('data_half_baseball')[0];
  var data_game_ice = document.getElementById("data_game_ice");
  var data_half_ice = document.getElementById("data_half_ice");
  var data_game_fifa = document.getElementById("data_game_fifa");
  var data_half_ice = document.getElementById("data_half_fifa");
  var data_game_golf = document.getElementById("data_game_golf");
  var data_half_golf = document.getElementById("data_half_golf");
  var data_game_tennis = document.getElementById("data_game_tennis");
  var data_half_tennis = document.getElementById("data_half_tennis");




option_all.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    all_game.style.display = "block";
    all_half.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    all_game.style.display = "none";
    all_half.style.display = "block";
  }
})

option_all_nba.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    all_game_nba.style.display = "block";
    all_half_nba.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    all_game_nba.style.display = "none";
    all_half_nba.style.display = "block";
  }
})

option_all_mlb.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    all_game_mlb.style.display = "block";
    all_half_mlb.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    all_game_mlb.style.display = "none";
    all_half_mlb.style.display = "block";
  }
})

option_football.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_football.style.display = "block";
    data_half_football.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_football.style.display = "none";
    data_half_football.style.display = "block";
  }
})

option_basketball.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_basketball.style.display = "block";
    data_half_basketball.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_basketball.style.display = "none";
    data_half_basketball.style.display = "block";
  }
})


option_baseball.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_baseball.style.display = "block";
    data_half_baseball.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_baseball.style.display = "none";
    data_half_baseball.style.display = "block";
  }
})

option_ice.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_ice.style.display = "block";
    data_half_ice.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_ice.style.display = "none";
    data_half_ice.style.display = "block";
  }
})
option_fifa.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_fifa.style.display = "block";
    data_half_fifa.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_fifa.style.display = "none";
    data_half_fifa.style.display = "block";
  }
})

option_golf.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_golf.style.display = "block";
    data_half_golf.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_golf.style.display = "none";
    data_half_golf.style.display = "block";
  }
})

option_tennis.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_tennis.style.display = "block";
    data_half_tennis.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_tennis.style.display = "none";
    data_half_tennis.style.display = "block";
  }
})

</script>
<!-- betting end -->
@endsection