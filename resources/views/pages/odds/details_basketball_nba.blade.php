
   <link rel="stylesheet" href="{{ asset('css/odds.css') }}">

         <div class="sticky-container no-futures margin-top mobile_view">
            <div class="future-event-name futures-only hide">
            </div>
            <div class="tabbed-container tab-buttons-only tabs--odds-types" data-once="os-tabbed-containers">
               <div class="tab-group__overflow">
                  <div class="tab-group foil odds-tabbed-filters odds-only" id="buttonGroup">
                      <button class="button button--tab-primary no-wrap disabled" data-key="game" > Game </button>
                      <button class="button button--tab-primary no-wrap" data-key="1stH"> 1stH </button>
                      <button class="button button--tab-primary no-wrap" data-key="mline"> Mline </button>
                      <button class="button button--tab-primary no-wrap" data-key="scores"> Scores </button>
                  </div>
               </div>
            </div>
         </div>
@php
   $current_league = 0;
   $current_sport_id = 0;
   $loopCounter = 0;
   $leagueCounters = [];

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
      @if ($odd[0]->league_id == 3 )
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


      <div class="mobile_view">

         <div class="page-container">
                 <div class="page-container01">
                   <div class="page-container02">
                     <div class="page-container03">
                       <h1 class="page-text">{{ $odd[0]->time_input }}</h1>
                       <h1 class="page-text01">{{ $odd[0]->event_date_formatted_mobile }}</h1>
                       <div class="page-container04">
                         <img
                           alt="image"
                           src="https://sportsdata.com/img/nbalogo/noimage.png"
                           class="page-image"
                         />
                         <span class="page-text02 title_row_1">Open</span>
                       </div>
                       <div class="page-container05">
                         <img
                           alt="image"
                           src="https://sportsdata.com/img/nbalogo/noimage.png"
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
      @endphp

      @endif
      @php
         $current_league = $odd[0]->league_id;
         $current_sport_id = $odd[0]->sport_id;
      @endphp
   @endif
@empty
    <p>No data found!</p>
@endforelse

<script>
    document.getElementById("buttonGroup").addEventListener("click", function (event) {
        var clickedButton = event.target;
var dataRow1 = $('#data_row1');
    var dataRow2 = $('#data_row2');
        if (clickedButton.tagName === "BUTTON") {
            // Disable the clicked button
            clickedButton.classList.add("disabled");

            // Enable other buttons
            var buttons = document.querySelectorAll(".tab-group button");
            buttons.forEach(function (button) {
                if (button !== clickedButton) {
                    button.classList.remove("disabled");
                }
            });

        var key = clickedButton.getAttribute('data-key');
        updateContent(key);
        }
    });

function updateContent(key) {
    // Access data attributes directly
    var dataRows = document.querySelectorAll('.data_row');
    var title_row_1 = $('.title_row_1');
    var title_row_2 = $('.title_row_2');
    var page_container_05 = $('.page-container05');
    var page_container_04 = $('.page-container04');
    var page_text06 = $('.page-text06');

    dataRows.forEach(function (dataRow) {
        var dataValue = dataRow.getAttribute('data-' + key);
        dataRow.textContent = dataValue;
    });

    // Update the titles and styles based on the key
    if (key === 'game') {
        title_row_1.text('Open');
        title_row_2.text('Current');
        $('.page-text07.data_row, .page-container05').show(); // Hide the specified elements
        page_text06.css('width', '25%'); // Set the width to 25%
        page_container_04.css('width', '25%'); // Set the width to 25%
    } else if (key === '1stH') {
        title_row_1.text('1stH');
        title_row_2.text('');
        $('.page-text07.data_row, .page-container05').hide(); // Hide the specified elements
        page_text06.css('width', '50%'); // Set the width to 50%
        page_container_04.css('width', '50%'); // Set the width to 50%
    } else if (key === 'mline') {
        title_row_1.text('Mline');
        title_row_2.text('');
        $('.page-text07.data_row, .page-container05').hide(); // Hide the specified elements
        page_text06.css('width', '50%'); // Set the width to 50%
        page_container_04.css('width', '50%'); // Set the width to 50%

    } else if (key === 'scores') {
        title_row_1.text('HT');
        title_row_2.text('FNL');
        $('.page-text07.data_row, .page-container05').show(); // Hide the specified elements
        page_container_05.show(); // Show the specified element        
        page_text06.css('width', '25%'); // Set the width to 25%
        page_container_04.css('width', '25%'); // Set the width to 25%
    } else {
        // Reset the styles when neither "game" nor "scores" is clicked
        page_text06.css('width', '25%');
        page_container_04.css('width', '25%');
    }
}

       var btn = $('.sticky-container');

$(window).scroll(function() {
  if ($(window).scrollTop() > 300) {
    btn.addClass('sticky');
  } else {
    btn.removeClass('sticky');
  }
});
</script>