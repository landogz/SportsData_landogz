

@php
   $sport_here = 0;
   $current_league = 0;
   $current_sport_id = 0;
   $loopCounter = 0;
   $leagueCounters = [];
   $dataFound = false;
   $numbers = [1,2,3,4,5,7, 8, 17];

 // Define a custom comparison function for sorting by rot number
    function sortByRot($a, $b) {
        // Extract the rot numbers from the objects
        $rotA = $a[0]->rot;
        $rotB = $b[0]->rot;

        // Compare the rot numbers and return the result
        return $rotA - $rotB;
    }

    // Sort the odds array using the sortByRot function
    usort($odds, 'sortByRot');

    $uniqueOdds = array_map("unserialize", array_unique(array_map("serialize", $odds)));
@endphp

@foreach ($numbers as $number)
      @forelse ($uniqueOdds as $odd)
   @if (($odd[0]->sportsbook_id == 158 && $number == 7) || $odd[0]->sportsbook_id == 52)   
      @if (!isset($leagueCounters[$odd[0]->league_id]))
         @php
            $leagueCounters[$odd[0]->league_id] = 0;
         @endphp
      @endif
      @php
         $eventDate = \Carbon\Carbon::parse($odd[0]->event_date_formatted);
         $today = \Carbon\Carbon::now();
      @endphp
      @if ($odd[0]->league_id == $number)
      @if ($eventDate->isToday() && $leagueCounters[$odd[0]->league_id] < 3 )
      <div class="events desktop_view">           
         <!-- table for Game Tab -->
            <table class="table table-striped" id="data_game_all" style="display: block">
               <thead class="center-vertical">
                  <tr id="header_" style="width: 970px;">
                     <th width="380">
                        <div class="row">
                           <div class="col-7 center-vertical" id="rot" style="display: flex;">
                              ROT | TIME
                              <div class="text-left" style="margin-left: 77px;">
                                 <img class="{{ $odd[0]->league_id }}" src="{{ asset($odd[0]->logo_one) }}" alt="{{ $odd[0]->league_abbreviation}}" height="30">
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
                                    <p style="font-size: 10px;color: #ff6000;">
                                       <strong>{{ $odd[0]->time_input }}</strong>
                                    </p>
                                 </th>
                                 <th style="text-align:left !important;padding-left: 64px !important;">
                                    <span>{{ $odd[0]->event_date_formatted }}</span>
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
                                          <img src="{{ asset($odd_team_data->logo) }}" alt="{{ $odd_team_data->team_abbreviation }}" height="35" style="display: inline-block;padding-right: 22px;">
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
         </div>

                        @if($odd[0]->league_id == 1)
                            @php
                                $imageSrc = asset('/img/SportsData_NFL.png');
                            @endphp
                        @elseif($odd[0]->league_id == 2)
                            @php
                                $imageSrc = asset('/img/MLBGroupOrange.png');
                            @endphp
                            @elseif($odd[0]->league_id == 3)
                            @php
                                $imageSrc = asset('/img/newsletter-img.png');
                            @endphp
                            @elseif($odd[0]->league_id == 8)
                            @php
                                $imageSrc = asset('/img/newsletter-img.png');
                            @endphp
                            @elseif($odd[0]->league_id == 4)
                            @php
                                $imageSrc = asset('/img/newsletter-img.png');
                            @endphp
                            @elseif($odd[0]->league_id == 17)
                            @php
                                $imageSrc = asset('/img/newsletter-img.png');
                            @endphp
                            @elseif($odd[0]->league_id == 5)
                            @php
                                $imageSrc = asset('/img/MLBGroupOrange.png');
                            @endphp
                            @elseif($odd[0]->league_id == 7)
                            @php
                                $imageSrc = asset('/img/HockeyGroupNHL.png');
                            @endphp
                            @elseif($odd[0]->league_id == 9)
                            @php
                                $imageSrc = asset('/img/SportsData-logo.png');
                            @endphp

                        @else
                            @php
                                $imageSrc = asset('/img/image.png');
                            @endphp
                        @endif
      <div class="mobile_view">
         <div class="page-container">
               <div class="page-container01">
                  <div class="page-container02">
                     <div class="page-container03">
                     <h1 class="page-text">{{ $odd[0]->time_input }}</h1>
                     <img class="{{ $odd[0]->league_id }} page-image" src="{{ asset($odd[0]->logo_one) }}" alt="{{ $odd[0]->league_abbreviation}}" >
                     <h1 class="page-text01">{{ $odd[0]->event_date_formatted_mobile }}</h1>
                     <div class="page-container04">
                        
                        <img
                           alt="image"
                           src="{{ $imageSrc }}"
                           class="page-image"
                        />
                        <span class="page-text02 title_row_1">Open</span>
                     </div>
                     <div class="page-container05">
                        <img
                           alt="image"
                           src="{{ $imageSrc }}"
                           class="page-image1"
                        />
                        <span class="page-text03 title_row_2">Current</span>
                     </div>
                     </div>
                     @forelse ($odd as $odd_team_data)
                        <div class="page-container06">
                        <img src="{{ asset($odd_team_data->logo) }}" alt="{{ $odd_team_data->team_abbreviation }}" class="page-image2" />
                        <div class="page-container07">
                           <h1 class="page-text04">{{ $odd_team_data->team_name }}</h1>
                           <span class="page-text05">{{ $odd_team_data->rot }}</span>
                        </div>
                        <h1 class="page-text06 data_row" data-game="{{ ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->open_ov_un) : (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0') ? 'pk' : $odd_team_data->open_game) }}" data-1stH="{{ ($odd_team_data->game > 0) ? (trim(substr($odd_team_data->first_half_ov_un, 1)) !== '' ? substr($odd_team_data->first_half_ov_un, 1) : '-') : (($odd_team_data->first_half_game === '+0' || $odd_team_data->first_half_game === '-0') ? 'pk' : (trim($odd_team_data->first_half_game) !== '' ? $odd_team_data->first_half_game : '-')) }}"  data-mline="{{ isset($odd_team_data->money_line) ? $odd_team_data->money_line : '' }}" data-scores="{{ isset($odd_team_data->half_time_score) ? ($odd_team_data->half_time_score != 'N/A' ? $odd_team_data->half_time_score : '-') : '-' }}">{{ ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->open_ov_un) : (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0') ? 'pk' : $odd_team_data->open_game) }}</h1>

                           <h1 class="page-text07 data_row" data-game="{{ ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->ov_un) : (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? 'pk' : $odd_team_data->game) }}" data-scores="{{ isset($odd_team_data->final_score) ? ($odd_team_data->final_score != 'N/A' ? $odd_team_data->final_score : '-') : '-' }}">{{ ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->ov_un) : (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? 'pk' : $odd_team_data->game) }}</h1>

                        </div>
                     @empty
                     @endforelse
                  </div>
               </div>
         </div>
      </div>
      @php
         $loopCounter++;
         $leagueCounters[$odd[0]->league_id]++;
         $sport_here = $odd[0]->sport_id;
         $dataFound = true;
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
@if ($loopCounter != 0)
 <button data-sportid="{{$sport_here}}" style="display:flex;border: 0;font-weight: 700;font-family: OpenSans,Open Sans,sans-serif;color: #fff;background-color: #FF5300;border-radius: 0.4rem;font-size: 1rem;line-height: 2.2rem;padding: 10px 2rem;margin: 10px auto;cursor: pointer;transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out;" class="btn btn-solid mtop-1 selected-sport-league" data-league="{{ ($number == 4) ? 'NCAAB' :   (($number == 3) ? 'NBA' :   (($number == 2) ? 'NCAAF' :   (($number == 1) ? 'NFL' : ''))) }}">More Odds</button>
@endif

@php
   $loopCounter = 0;
   $sport_here = 0;
@endphp

@endforeach

@if (!$dataFound)
    <p>No data found!</p>
@endif
