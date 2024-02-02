<style>
   td {
    width: 0%;
}
#first_table td:nth-child(4) span {
    padding: 0px 27px 0px 34px;
}
#first_table td:nth-child(5) span {
    padding: 0px 27px 0px 34px;
}
@media only screen and (max-width: 600px) {
  .hide-mobile{
   display:none !important;
  }
  .events{
   width: 439px;
   overflow: scroll;
  }
  .image_team{
   display:inline !important;
}
}
.image_team{
   display:none !important;
}
   </style>
@php
   $current_league = 0;
   $current_sport_id = 0;
   $loopCounter = 0;
   $leagueCounters = [];
   $loopNFL = 0;
   $league_print = '';
@endphp

@forelse ($odds as $odd)
   @if ($odd[0]->sportsbook_id == 52)   

      @if (!isset($leagueCounters[$odd[0]->league_id]))
         @php
            $leagueCounters[$odd[0]->league_id] = 0;
         @endphp
      @endif
      @php
         $eventDate = \Carbon\Carbon::parse($odd[0]->event_date_formatted);
         $today = \Carbon\Carbon::now();
      @endphp
      
      @if ($odd[0]->league_id == 1)
      @if ($eventDate->isToday() && $leagueCounters[$odd[0]->league_id] < 3)
      
      <div class="events">           
         <!-- table for Game Tab -->
         <table class="table table-striped" id="data_game_all" style="display: block">
            <thead class="center-vertical">
               <tr id="header_" style="width: 970px;">
                  <th width="380">
                     <div class="row">
                        <div class="col-7 center-vertical" id="rot" style="display: flex;">
                           ROT | TIME
                           <div class="text-left" style="margin-left: 20px;">asdsad
                             
                           </div>
                     </div>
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
                  <div class="single-sport-box" style="width: 650px;">
                     <div class="part-team center-vertical">
                        <table id="first_table">
                           <tr style="font-size: 15px;padding-top: 10px;" id="{{$odd[0]->score_event_id}}">
                              <th>
                                 <p style="font-size: 10px;color: #ff6000;text-align: left;padding-left: 14px;">
                                    <strong>{{ str_replace('PM', '', $odd[0]->time_input) }}</strong>
                                 </p>
                              </th>
                              <th style="text-align:left !important;">
                              <img class="{{ $odd[0]->league_id }}" src="{{ asset($odd[0]->logo_one) }}" alt="{{ $odd[0]->league_abbreviation}}" height="30">
                                 <span style="padding-left:20px;">{{ $odd[0]->event_date_formatted }}</span>
                              </th>
                              <th style="padding-left: 40px !important;">{{ (!is_null($odd[0]->score_event_id)) ? 'HT' : 'HT' }}</th>
                              <th>{{ (!is_null($odd[0]->score_event_id)) ? 'FNL' : 'FNL' }}</th>
                              <th>{{ (!is_null($odd[0]->score_event_id)) ? 'ATS' : 'ATS' }}</th>
                           </tr>
                           <tbody style="line-height: 3;">
                              @forelse ($odd as $odd_team_data)
                                 <tr>
                                    <td>
                                       <span class="team-name" style="font-size:15px; font-weight:600;">
                                          <strong>{{ $odd_team_data->rot }}</strong> 
                                       </span>
                                    </td>
                                    <td style="padding-left: 8px !important;">
                                       <img class="image_team" src="{{ asset($odd_team_data->logo) }}" alt="{{ $odd_team_data->team_abbreviation }}" height="35" style="display: inline-block;padding-right: 22px;">
                                       <span class="score-number hide-mobile" style="font-size:15px; font-weight:600; color: black;display: inline-block;">
                                          {{ $odd_team_data->team_name }} 
                                       </span>
                                    </td>
                                    <td style="padding-left: 40px !important;">
                                       <span class="score-number" style="font-size:15px; font-weight:600;">
                                       {{ (!is_null($odd_team_data->score_event_id) && $odd_team_data->half_time_score !== 'N/A') ? $odd_team_data->half_time_score : '' }}
                                       </span>
                                    </td>
                                    <td>
                                       <span class="score-number" style="font-size:15px; font-weight:600;">
                                       {{ (!is_null($odd_team_data->score_event_id) && $odd_team_data->final_score !== 'N/A') ? $odd_team_data->final_score : '' }}
                                       </span>
                                    </td>
                                    <td>
                                       <span class="score-number" style="font-size:15px; font-weight:600;">
                                       {{ (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') ? $odd_team_data->ats : '' }}
                                       </span>
                                    </td>
                                 </tr>
                              @empty
                                 <tr colspan="5">
                                    <td>
                                       <div class="section-title">
                                          <h2>No Data Found!</h2>
                                       </div>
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
                                       <span class="team-name1"> {{ ($odd_team_data->game > 0) ? $odd_team_data->open_ov_un : (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0') ? 'pk' : $odd_team_data->open_game)  }} </span>
                                    </td>
                                    <td width="144">
                                       <span class="team-name1"> {{ ($odd_team_data->game > 0) ? $odd_team_data->ov_un :  (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? 'pk' : $odd_team_data->game) }} </span>
                                    </td>
                                    <td width="120">
                                       <span class="team-name1"> {{ ($odd_team_data->game > 0) ? $odd_team_data->ov_un :  (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? 'pk' : $odd_team_data->game) }} </span>
                                    </td>
                                    <td width="120">
                                       <span class="team-name1">
                                          {{ ($odd_team_data->game > 0) ? substr($odd_team_data->first_half_ov_un, 1) :  (($odd_team_data->first_half_game === '+0' || $odd_team_data->first_half_game === '-0') ? 'pk' : $odd_team_data->first_half_game) }}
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
                                       <div class="section-title">
                                          <h2>No Data Found!</h2>
                                       </div>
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
                              @if(!is_null($odd[0]->score_event_id))
                                 <th>HT</th>
                                 <th>FNL</th>
                                 <th>ATS</th>
                              @else
                                 <th>Side</th>
                                 <th>O | U</th>
                                 <th>MLine</th>
                              @endif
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
                                    @if(!is_null($odd[0]->score_event_id))
                                       <th>{{ $odd_team_data->half_time_score }}</th>
                                       <th>{{ $odd_team_data->final_score }}</th>
                                       <th>{{ $odd_team_data->ats }}</th>
                                    @else
                                       <td><span class="score-number" style="font-size:16px; font-weight:600;">42%</span></td>
                                       <td><span class="score-number" style="font-size:16px; font-weight:600;">13%</span></td>
                                       <td><span class="score-number" >22%</span></td>
                                    @endif
                                 </tr>
                                 @empty
                                   <tr colspan="5">
                                      <td>
                                          <div class="section-title">
                                             <h2>No Data Found!</h2>
                                          </div>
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
                                          <div class="section-title">
                                             <h2>No Data Found!</h2>
                                          </div>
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
         $loopCounter++;
         $leagueCounters[$odd[0]->league_id]++;
      @endphp

      
      @endif
      @endif

      @php
         $current_league = $odd[0]->league_id;
         $current_sport_id = $odd[0]->sport_id;
      @endphp
   @endif
 
@empty

@endforelse

@if ($loopCounter !=0)
<button data-sportid="1" data-league="NFL" style="display:flex;border: 0;font-weight: 700;font-family: OpenSans,Open Sans,sans-serif;color: #fff;background-color: #FF5300;border-radius: 0.4rem;font-size: 1rem;line-height: 2.2rem;padding: 10px 2rem;margin: 10px auto;cursor: pointer-color .15s ease-in-out,border-color .15s ease-in-out;" class="btn btn-solid mtop-1 selected-sport-league" >More Odds</button>
@endif

@php
   $loopCounter = 0;
@endphp

@forelse ($odds as $odd)
   @if ($odd[0]->sportsbook_id == 52)   
      <!-- @if ($odd[0]->league_id != $current_league)
         @php
            $loopCounter = 0;
         @endphp      
          @if ($current_sport_id != 0)
         <button data-sportid="{{$current_sport_id}}" style="display:flex;border: 0;font-weight: 700;font-family: OpenSans,Open Sans,sans-serif;color: #fff;background-color: #FF5300;border-radius: 0.4rem;font-size: 1rem;line-height: 2.2rem;padding: 10px 2rem;margin: 10px auto;cursor: pointer;transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out;" class="btn btn-solid mtop-1 selected-sport">More Odds</button>
         @endif -->
         <!-- <h4 class="title text-center">
            <div class="container">
               <div class="column1" id="header_">
                  <div class="part-icon text-center">
                     <img src="{{ asset($odd[0]->logo_one) }}" alt="{{ $odd[0]->league_abbreviation}}" height="70">
                  </div>
               </div>
            </div>
         </h4> 
      @endif -->
      @if (!isset($leagueCounters[$odd[0]->league_id]))
         @php
            $leagueCounters[$odd[0]->league_id] = 0;
         @endphp
      @endif
      @php
         $eventDate = \Carbon\Carbon::parse($odd[0]->event_date_formatted);
         $today = \Carbon\Carbon::now();
      @endphp
      @if ($odd[0]->league_id != 1)
      @if ($eventDate->isToday() && $leagueCounters[$odd[0]->league_id] < 3)
      
      @if ($odd[0]->league_id == 4)
      @php
         $league_print = 'NCAAB';
         @endphp
      @elseif ($odd[0]->league_id == 3)
      @php
         $league_print = 'NBA';
         @endphp
      @elseif ($odd[0]->league_id == 2)
      @php
         $league_print = 'NCAAF';
         @endphp
      @elseif ($odd[0]->league_id == 1)
      @php
         $league_print = 'NFL';
         @endphp
      @else
      @php
         $league_print = '';
         @endphp
      @endif
      <div class="events">           
         <!-- table for Game Tab -->
         <table class="table table-striped" id="data_game_all" style="display: block">
            <thead class="center-vertical">
               <tr id="header_" style="width: 970px;">
                  <th width="380">
                     <div class="row">
                        <div class="col-7 center-vertical" id="rot" style="display: flex;">
                           ROT | TIME
                           <div class="text-left" style="margin-left: 20px;">
                              <!-- <img class="{{ $odd[0]->league_id }}" src="{{ asset($odd[0]->logo_one) }}" alt="{{ $odd[0]->league_abbreviation}}" height="30"> -->
                           </div>
                     </div>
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
                  <div class="single-sport-box" style="width: 650px;">
                     <div class="part-team center-vertical">
                        <table id="first_table">
                           <tr style="font-size: 15px;padding-top: 10px;" id="{{$odd[0]->score_event_id}}">
                              <th>
                                 <p style="font-size: 10px;color: #ff6000;text-align: left;padding-left: 14px;">
                                    <strong>{{ str_replace('PM', '', $odd[0]->time_input) }}</strong>
                                 </p>
                              </th>
                              <th style="text-align:left !important;">
                              <img class="{{ $odd[0]->league_id }} " src="{{ asset($odd[0]->logo_one) }}" alt="{{ $odd[0]->league_abbreviation}}" height="30" style="margin-left: -25px !important;">
                                 <span style="padding-left:20px;">{{ $odd[0]->event_date_formatted }}</span>
                              </th>
                              <th style="padding-left: 40px !important;">{{ (!is_null($odd[0]->score_event_id)) ? 'HT' : 'HT' }}</th>
                              <th>{{ (!is_null($odd[0]->score_event_id)) ? 'FNL' : 'FNL' }}</th>
                              <th>{{ (!is_null($odd[0]->score_event_id)) ? 'ATS' : 'ATS' }}</th>
                           </tr>
                           <tbody style="line-height: 3;">
                              @forelse ($odd as $odd_team_data)
                                 <tr>
                                    <td>
                                       <span class="team-name" style="font-size:15px; font-weight:600;">
                                          <strong>{{ $odd_team_data->rot }}</strong> 
                                       </span>
                                    </td>
                                    <td style="padding-left: 8px !important;">
                                       <img class="image_team" src="{{ asset($odd_team_data->logo) }}" alt="{{ $odd_team_data->team_abbreviation }}" height="35" style="display: inline-block;padding-right: 22px;">
                                       <span class="score-number  hide-mobile" style="font-size:15px; font-weight:600; color: black;display: inline-block;margin-left: -33px !important;">
                                          {{ $odd_team_data->team_name }} 
                                       </span>
                                    </td>
                                    <td style="padding-left: 40px !important;">
                                       <span class="score-number" style="font-size:15px; font-weight:600;">
                                       {{ (!is_null($odd_team_data->score_event_id) && $odd_team_data->half_time_score !== 'N/A') ? $odd_team_data->half_time_score : '' }}
                                       </span>
                                    </td>
                                    <td>
                                       <span class="score-number" style="font-size:15px; font-weight:600;">
                                       {{ (!is_null($odd_team_data->score_event_id) && $odd_team_data->final_score !== 'N/A') ? $odd_team_data->final_score : '' }}
                                       </span>
                                    </td>
                                    <td>
                                       <span class="score-number" style="font-size:15px; font-weight:600;">
                                       {{ (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') ? $odd_team_data->ats : '' }}
                                       </span>
                                    </td>
                                 </tr>
                              @empty
                                 <tr colspan="5">
                                    <td>
                                       <div class="section-title">
                                          <h2>No Data Found!</h2>
                                       </div>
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
                                       <span class="team-name1"> {{ ($odd_team_data->game > 0) ? $odd_team_data->open_ov_un : (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0') ? 'pk' : $odd_team_data->open_game)  }} </span>
                                    </td>
                                    <td width="144">
                                       <span class="team-name1"> {{ ($odd_team_data->game > 0) ? $odd_team_data->ov_un :  (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? 'pk' : $odd_team_data->game) }} </span>
                                    </td>
                                    <td width="120">
                                       <span class="team-name1"> {{ ($odd_team_data->game > 0) ? $odd_team_data->ov_un :  (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? 'pk' : $odd_team_data->game) }} </span>
                                    </td>
                                    <td width="120">
                                       <span class="team-name1">
                                          {{ ($odd_team_data->game > 0) ? substr($odd_team_data->first_half_ov_un, 1) :  (($odd_team_data->first_half_game === '+0' || $odd_team_data->first_half_game === '-0') ? 'pk' : $odd_team_data->first_half_game) }}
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
                                       <div class="section-title">
                                          <h2>No Data Found!</h2>
                                       </div>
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
                              @if(!is_null($odd[0]->score_event_id))
                                 <th>HT</th>
                                 <th>FNL</th>
                                 <th>ATS</th>
                              @else
                                 <th>Side</th>
                                 <th>O | U</th>
                                 <th>MLine</th>
                              @endif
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
                                    @if(!is_null($odd[0]->score_event_id))
                                       <th>{{ $odd_team_data->half_time_score }}</th>
                                       <th>{{ $odd_team_data->final_score }}</th>
                                       <th>{{ $odd_team_data->ats }}</th>
                                    @else
                                       <td><span class="score-number" style="font-size:16px; font-weight:600;">42%</span></td>
                                       <td><span class="score-number" style="font-size:16px; font-weight:600;">13%</span></td>
                                       <td><span class="score-number" >22%</span></td>
                                    @endif
                                 </tr>
                                 @empty
                                   <tr colspan="5">
                                      <td>
                                          <div class="section-title">
                                             <h2>No Data Found!</h2>
                                          </div>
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
                                          <div class="section-title">
                                             <h2>No Data Found!</h2>
                                          </div>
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

      @if ($leagueCounters[$odd[0]->league_id] >= 2 || (count($odds) == 1 && $leagueCounters[$odd[0]->league_id] == 0))
    <button data-sportid="{{$odd[0]->sport_id}}" data-league="{{ $league_print }}" style="display:flex;border: 0;font-weight: 700;font-family: OpenSans,Open Sans,sans-serif;color: #fff;background-color: #FF5300;border-radius: 0.4rem;font-size: 1rem;line-height: 2.2rem;padding: 10px 2rem;margin: 10px auto;cursor: pointer-color .15s ease-in-out,border-color .15s ease-in-out;" class="btn btn-solid mtop-1 selected-sport-league" >More Odds</button>
   @endif
     
      @php
         $loopCounter++;
         $leagueCounters[$odd[0]->league_id]++;
      @endphp

      @endif
      @endif
      @php
         $current_league = $odd[0]->league_id;
         $current_sport_id = $odd[0]->sport_id;
      @endphp
   @endif
@empty
    <p>No data found!</p>
@endforelse