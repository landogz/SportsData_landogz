@php

use Carbon\Carbon;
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

    
   // Define Florida timezone
 $floridaTime = Carbon::now('America/New_York');
   $todayFormatted = $floridaTime->format('l m/d'); // Today's date in "Tuesday 11/19" format


// Current date
$currentDate = Carbon::now();

if($startOfWeek == null){
    $startOfWeek = $currentDate;
}
@endphp
@forelse ($odds as $odd)

  @php  
    // Parse the event date in the given timezone and format
    $eventDate = Carbon::parse($odd[0]->event_date_formatted, 'America/New_York');
    $eventDateFormatted = $eventDate->format('l m/d');
  @endphp

   {{-- NCAAB shows merged odds from sportsbooks 52 and 158 --}}
   @if (in_array((int)($odd[0]->sportsbook ?? $odd[0]->sportsbook_id ?? 0), [52, 158], true))  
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
@if ($eventDate->isSameDay($startOfWeek) && $odd[0]->league_id == 4 )
<div class="events desktop_view">
    <section class="desktop-container" style="overflow: unset !important;">
        <div class="desktop-container01">
            <div class="desktop-container02">
                <div class="desktop-container03">
                    <div class="desktop-container04">
                        <div class="desktop-container05">
                            <span class="desktop-text">ROT | TIME</span>
                        </div>
                        <div class="desktop-container06">
                            <img src="{{ asset($odd[0]->logo_one) }}" alt="{{ $odd[0]->league_abbreviation}}" class="desktop-image" />
                        </div>
                        <div class="desktop-container07">
                            <span class="desktop-text01">Game Scores</span>
                        </div>
                    </div>
                </div>
                <div class="desktop-container08">
                    <span class="desktop-text02">Open</span>
                    <span class="desktop-text03">Last Hour</span>
                    <span class="desktop-text04">Current</span>
                    <span class="desktop-text05">1st Half</span>
                    <span class="desktop-text06">M Line</span>
                </div>
            </div>
            <div class="desktop-container09">
                <div class="desktop-container10">
                    <div class="desktop-container11">
                        <div class="desktop-container12">
                            <span class="desktop-text07">{{ $odd[0]->time_input }}</span>
                        </div>
                        <div class="desktop-container13">
                            <span class="desktop-text08">{{ $odd[0]->event_date_formatted }}</span>
                        </div>
                        @php
    // Decode the JSON data
    $periods = json_decode($odd[0]->period_summary, true);
    $periodIdCounts = [];

// Check if $periods is an array before processing
if (is_array($periods)) {
    // Extract 'period_id' values and count their occurrences
    $periodIds = array_column($periods, 'period_id');
    $periodIdCounts = array_count_values($periodIds);
}
    @endphp

                        <div class="desktop-container14">
                            <span class="desktop-text09">{{ (!is_null($odd[0]->score_event_id)) ? $odd[0]->previous_period : 'HT' }}</span>
                        </div>
                        <div class="desktop-container15">
                            <span class="desktop-text10">
                            @if ($odd[0]->league_id == 5 && ($odd[0]->final_score == 'N/A'))
                            
                            @elseif ($odd[0]->league_id !== 5 && $odd[0]->final_score !== 'N/A' )
                            FNL
                            @elseif ($odd[0]->league_id == 5 && ($odd[0]->current_period == '1H' || $odd[0]->final_score !== 'N/A' ))
                            Gm FNL
                            @else
                            
                            @endif
                            </span>
                        </div>
                        <div class="desktop-container16">
                            <span class="desktop-text11">
                                <span>
                                @if ($odd[0]->league_id == 5 && ($odd[0]->final_score == 'N/A'))
                            <!-- NOt sure if this is intentionally blank -->
                            @elseif(($odd[0]->final_score == 'N/A') && $odd[0]->current_score !== 'N/A' &&  $odd[0]->isHt == 0 )
                            
                            @else
                            ATS
                            @endif
                                </span>
                            </span>
                        </div>
                        
                    </div>
                    @php
                    // Initialize the highest score variable
                    $highestScore = 0;
                    $highestScore_half = 0;
                    $highestCount = 0;

// Find the highest score in the loop
foreach ($odd as $odd_team_data) {
if (!empty($odd_team_data->final_score) &&
$odd_team_data->final_score !== 'N/A' &&
is_numeric($odd_team_data->final_score)) {

$score = (int)$odd_team_data->final_score;

if ($score > $highestScore) {
// Found a new highest, reset count
$highestScore = $score;
$highestCount = 1;
} elseif ($score === $highestScore) {
// Same as current highest, increment count
$highestCount++;
}
}
}
                    foreach ($odd as $odd_team_data) {
                        if (!empty($odd_team_data->half_time_score) && $odd_team_data->half_time_score !== 'N/A') {
                            $highestScore_half = max($highestScore_half, $odd_team_data->half_time_score);
                        }
                    }
                $overorunder = 0;
                  foreach ($odd as $odd_team_data) {
                      if ($odd_team_data->ovun_result === 'under' || $odd_team_data->ovun_result === 'over') {
                        $overorunder = $odd_team_data->ovun_result;
                      }
                  }
                @endphp
                    @forelse ($odd as $odd_team_data)
                    <div class="desktop-container17">
                        <div class="desktop-container18">
                            <span class="desktop-text14">{{ $odd_team_data->rot }}</span>
                        </div>
                        <div class="desktop-container19">
                            <img src="{{ asset($odd_team_data->logo) }}" alt="{{ $odd_team_data->team_abbreviation }}" loading="lazy" class="desktop-image1" />
                            <span class="desktop-text15">
                                <span>{{ $odd_team_data->team_name }}</span>
                                @if ($odd[0]->league_id == 5 && (!isset($odd_team_data->pitcher_name) || empty(trim($odd_team_data->pitcher_name))))
                                @else
                                <br><span style="font-size: 11px;">{{$odd_team_data->pitcher_name}}
                                    @if ($odd_team_data->pitcher_hand == 'LEFT')
                                    (L)
                                    @endif
                                </span>
                                @endif
                            </span>
                        </div>
                        <div class="desktop-container20">
                            <span class="desktop-text18 {{ $odd_team_data->half_time_score == $highestScore_half ? 'highlight-high-score' : '' }}">
                            @if($odd_team_data->isHt == 'N/A' && $odd_team_data->final_score == 'N/A' && $odd_team_data->current_score == 'N/A')
                    {{''}}
                        @else 
                        {{ $odd_team_data->half_time_score}} 
                        @endif
                            </span>
                        </div>
                        <div class="desktop-container21">
                        <span class="desktop-text19 {{ ($odd_team_data->final_score == $highestScore && $highestCount === 1) ? 'highlight-high-score' : '' }}">
                        @if(($odd_team_data->final_score !== 'N/A'))
                            {{ $odd_team_data->final_score }}
                            @elseif($odd_team_data->final_score === 'N/A' && $odd_team_data->isHt === 0 && $odd_team_data->league_id != 5)
                            {{$odd_team_data->current_score}}
                            @elseif($odd_team_data->final_score === 'N/A' && in_array($odd_team_data->game_period, ['6th', '7th', '8th', '9th', '10th']) && $odd_team_data->league_id === 5)
                            {{$odd_team_data->current_score}}
                            @else
                            @if(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A' && $odd_team_data->side == 'AWAY' && $odd_team_data->league_id != 5 && in_array($odd_team_data->current_period, ['1st Q', '3rd Q']) && $odd_team_data->isHt === 0)
                            {{$odd_team_data->current_period}} 
                           @elseif(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A' && $odd_team_data->side == 'HOME' && $odd_team_data->league_id != 5 && in_array($odd_team_data->current_period, ['2nd Q', '4th Q']) && $odd_team_data->isHt === 0)
                           {{$odd_team_data->current_period}} 
                            @elseif(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A'  && $odd_team_data->league_id == 5 && !in_array($odd_team_data->game_period, ['6th', '7th', '8th', '9th', '10th']))
                                @if($odd_team_data->side == 'AWAY')
                                    @if($odd_team_data->league_id == 5 && $odd_team_data->period_now == 'TOP')
                                    {{$odd_team_data->current_period}} 
                                    @elseif($odd_team_data->league_id != 5 && $odd_team_data->period_now != 'TOP')
                                    {{$odd_team_data->current_time}}
                                    @endif
                                @else
                                @if($odd_team_data->league_id == 5 && $odd_team_data->period_now == 'BOT')
                                {{$odd_team_data->current_period}}
                                @elseif($odd_team_data->league_id != 5 && $odd_team_data->period_now != 'BOT')
                                {{$odd_team_data->current_period}}
                                @endif
                                @endif
                            @endif 
                            @endif
                            </span>
                        </div>
                        <div class="desktop-container22">
                            
                            <span class="desktop-text20" 
                            style="display: flex; justify-content: space-between; align-items: center; width: 75%; font-weight: 600 !important;">
                                @if(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A' && $odd_team_data->side == 'AWAY' && $odd_team_data->league_id != 5 && in_array($odd_team_data->current_period, ['1st Q', '3rd Q']) && $odd_team_data->isHt === 0)
                                {{$odd_team_data->current_period}} 
                               @elseif(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A' && $odd_team_data->side == 'HOME' && $odd_team_data->league_id != 5 && in_array($odd_team_data->current_period, ['2nd Q', '4th Q']) && $odd_team_data->isHt === 0)
                               {{$odd_team_data->current_period}} 
                                @elseif(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A'  && $odd_team_data->league_id == 5 && in_array($odd_team_data->game_period, ['6th', '7th', '8th', '9th', '10th']))
                                    @if($odd_team_data->side == 'AWAY')
                                        @if($odd_team_data->league_id == 5 && $odd_team_data->period_now == 'TOP')
                                        {{$odd_team_data->current_period}} 
                                        @elseif($odd_team_data->league_id != 5 && $odd_team_data->period_now != 'TOP')
                                        {{$odd_team_data->current_time}}
                                        @endif
                                    @else
                                    @if($odd_team_data->league_id == 5 && $odd_team_data->period_now == 'BOT')
                                    {{$odd_team_data->current_period}}
                                    @elseif($odd_team_data->league_id != 5 && $odd_team_data->period_now != 'BOT')
                                    {{$odd_team_data->current_period}}
                                    @endif
                                    @endif
                                @endif  
    
                                    @if(!empty($odd_team_data->ovun_result) && $odd_team_data->ovun_result !== 'N/A'   && $odd_team_data->ovun_result !== 'under')
                                        @if($odd_team_data->ovun_result !== 'under')
                                        
                                            <img 
                                            src="{{ $odd_team_data->ovun_result === 'over' ? asset('img/adds/up_.png') : ($odd_team_data->ovun_result === 'push' ? asset('img/adds/push.png') : '') }}" 
                                            alt="{{ $odd_team_data->ovun_result }}" 
                                            loading="lazy" 
                                            style="width: 31px !important;"
                                            class="desktop-image1">    
                                            <span style="margin-top: 8px;">
    
                                        {{ 
                                            (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') 
                                            ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                                            : '' 
                                        }}
    
    </span>
                                        @endif
                                    
                                    @endif
                                            
                                    @if (Str::contains($odd_team_data->ats ?? '', 'OT') &&($odd[0]->league_id ?? null) != 5)
                                        <span style="margin-top: 8px;">
    
                                            {{ 
                                                (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') 
                                                ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                                                : '' 
                                            }}
    
                                        </span>
                                    @endif
                                {{-- <span style="margin-top: 8px;">
    
                                    {{ 
                                        (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') 
                                        ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                                        : ' ' 
                                    }}
    
                                </span> --}}
    
                                @if(!empty($odd_team_data->ovun_result) && $odd_team_data->ovun_result !== 'N/A'   && $odd_team_data->ovun_result === 'under')
                                    @if($odd_team_data->ovun_result === 'under')
                                            <img 
                                            src="{{ $odd_team_data->ovun_result === 'under' ? asset('img/adds/down_.png') : ($odd_team_data->ovun_result === 'push' ? asset('img/adds/push.png') : '') }}" 
                                            alt="{{ $odd_team_data->ovun_result }}" 
                                            loading="lazy" 
                                            style="width: 31px !important;"
                                            class="desktop-image1">
    
                                            
                                            <span style="margin-top: 8px;">
    
                                                {{ 
                                                    (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') 
                                                    ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                                                    : '' 
                                                }}
            
                                            </span>
                                        @endif
                                        
                                    @endif
                            
    
    
                                @if(!empty($odd_team_data->game_result) && $odd_team_data->game_result !== 'N/A' && $odd_team_data->game_result === 'win')
                                    @if( $overorunder !== 'under')
                                    <span style="margin-top: 8px;">
    
                                    {{ 
                                        (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') 
                                        ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                                        : '' 
                                    }}
    
                                    </span> 
                                    <span style="display: flex; align-items: center; gap: 4px;">
                                            <img 
                                                src="{{ $odd_team_data->game_result === 'win' ? asset('img/adds/money_odds.png') : '' }}" 
                                                alt="{{ $odd_team_data->game_result }}" 
                                                loading="lazy"   style="width: 23px !important;"
                                                class="desktop-image1">
                                </span>
                                            
                                        @elseif( $overorunder === 'under')
                                            
                                            <span style="margin-top: 8px;">
                                            
                                            {{
        (!is_null($odd_team_data->score_event_id)) 
            ? (
                $odd[0]->league_id == 5 
                    ? ($odd_team_data->ats2 !== 'N/A' 
                        ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                        : '')
                    : ($odd_team_data->ats !== 'N/A' 
                        ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                        : '')
            )
            : ''
    }}
            
                                            </span>
                                            
                                            <img 
                                                src="{{ $odd_team_data->game_result === 'win' ? asset('img/adds/money_odds.png') : '' }}" 
                                                alt="{{ $odd_team_data->game_result }}" 
                                                loading="lazy"   style="width: 23px !important;"
                                                class="desktop-image1">
                                                
                                        @endif
                                    
                                        @endif
                                @if(!empty($odd_team_data->game_result) && $odd_team_data->game_result !== 'N/A' && $odd_team_data->game_result === 'push')
                                        @if( $overorunder !== 'under')
                                        <img 
                                        src="{{ $odd_team_data->game_result === 'push' ? asset('img/adds/push.png') : '' }}" 
                                        alt="{{ $odd_team_data->game_result }}" 
                                        loading="lazy"   style="width: 23px !important;"
                                        class="desktop-image1">
    
                                            {{ 
                                                (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') 
                                                ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                                                : '' 
                                            }}
    
                                        </span>
                                    @elseif( $overorunder === 'under')
                                        
                                        <span style="margin-top: 8px;">
    
                                            {{ 
                                                (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') 
                                                ? str_replace(['Ovr', 'Und', 'Push', ' W'], '', $odd_team_data->ats) 
                                                : '' 
                                            }}
    
                                        </span>
                                        <img 
                                        src="{{ $odd_team_data->game_result === 'push' ? asset('img/adds/push.png') : '' }}" 
                                        alt="{{ $odd_team_data->game_result }}" 
                                        loading="lazy"   style="width: 23px !important;"
                                        class="desktop-image1"> 
                                    @endif
    
                               
                                @endif
                                    
                                    {{-- <span>{{ (!is_null($odd_team_data->score_event_id) && $odd_team_data->ats !== 'N/A') ? $odd_team_data->ats : ' ' }}</span> --}}
                                </span>
                            </div>
                        </div>
              
                    @empty
                    @endforelse
                </div>
                <div class="desktop-container29">
                    <div class="desktop-container30">
                        <div class="desktop-container31">
                            <span class="desktop-text30">
                                ODDS Presented By : Consensus Lines
                            </span>
                        </div>
                    </div>
                    @forelse ($odd as $odd_team_data)
                    <div class="desktop-container32">
                        <div class="desktop-container33">
                        @php
    // desktop-text31 logic
    if ($odd_team_data->game > 0 ) {
        $desktop_text31 = $odd_team_data->open_ov_un; 
    } 
  
     else if ($odd_team_data->game === '+0' || $odd_team_data->game === '-0') {
    $desktop_text31 =  $odd_team_data->open_ov_un;
    }
    else  {
        $desktop_text31 = $odd_team_data->open_game;
    }

    // desktop-text32 logic
    if ($odd_team_data->last_hour_value === '+0' || $odd_team_data->last_hour_value === '-0') {
        $desktop_text32 = $odd_team_data->ov_un;
    } 
    else if ($odd_team_data->last_hour_value === '+0' || $odd_team_data->last_hour_value === '-0') {
        $desktop_text32 = '0';
    }
    else {
        $desktop_text32 = $odd_team_data->last_hour_value;
    }

    // desktop-text33 logic
    if ($odd_team_data->game > 0  && ($odd_team_data->open_game != '+0' || $odd_team_data->open_game != '-0')) {
        $desktop_text33 = $odd_team_data->ov_un;
    } else if ($odd_team_data->side === 'AWAY' && ($odd_team_data->game === '+0' || $odd_team_data->game === '-0')) {
        $desktop_text33 = $odd_team_data->ov_un;
    }
    else if ($odd_team_data->side === 'HOME' && ($odd_team_data->game === '+0' || $odd_team_data->game === '-0')) {
        $desktop_text33 = '0';
    } 
    else {
        $desktop_text33 = $odd_team_data->game;
    }

    // desktop-text34 logic
    if ($odd_team_data->game > 0  && ($odd_team_data->open_game != '+0' || $odd_team_data->open_game != '-0')) {
        $desktop_text34 = substr($odd_team_data->first_half_ov_un, 1);
    } else if ($odd_team_data->side === 'AWAY' && ($odd_team_data->first_half_game === '+0' || $odd_team_data->first_half_game === '-0')) {
        $desktop_text34 = $odd_team_data->ov_un;
    }
    else if ($odd_team_data->side === 'HOME' && ($odd_team_data->first_half_game === '+0' || $odd_team_data->first_half_game === '-0')) {
        $desktop_text34 ='0';
    }
    else {
        $desktop_text34 = $odd_team_data->first_half_game;
    }
@endphp

<span class="desktop-text31">{{ ($odd_team_data->game > 0) ? $odd_team_data->open_ov_un : (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0') ? '0' : $odd_team_data->open_game) }}</span>
<span class="desktop-text32">{{ ($odd_team_data->last_hour_value === '+0' || $odd_team_data->last_hour_value === '-0' ||  $odd_team_data->last_hour_value === '') ? '0' : $odd_team_data->last_hour_value }}</span>
<span class="desktop-text33">{{ $desktop_text33 }}</span>
<span class="desktop-text34">{{ $desktop_text34 }}</span>
                            <span class="desktop-text35">
                                @if((int)$odd_team_data->league_id == 9)
                                @if($odd_team_data->money_line == '+0')
                                0
                                @else
                                {{ $odd_team_data->money_line }}
                                @endif
                                @else
                                {{ $odd_team_data->money_line }}
                                @endif
                            </span>
                        </div>
                    </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>
    </section>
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
                    <h1 class="page-text">{{ str_replace('EST', '', $odd[0]->time_input) }}</h1>
                    <img alt="image" src="{{ $imageSrc }}" class="page-image" style="margin-left: 12px;" />
                    <h1 class="page-text01">{{ $odd[0]->event_date_formatted_mobile }}</h1>
                    <div class="page-container04">
                        {{-- <img alt="image" src="{{ $imageSrc }}" class="page-image" /> --}}
                        <span class="page-text02 title_row_1">Open</span>
                    </div>
                    <div class="page-container05">
                        {{-- <img alt="image" src="{{ $imageSrc }}" class="page-image1" /> --}}
                        <span class="page-text03 title_row_2">Current</span>
                    </div>
                    <div class="page-container05 ats" style="display:none;" >
                        {{-- <img alt="image" src="{{ $imageSrc }}" class="page-image1" /> --}}
                        <span class="page-text03 title_row_3">ATS</span>
                    </div>
                </div>
                @forelse ($odd as $odd_team_data)
                <div class="page-container06">
                    <img src="{{ asset($odd_team_data->logo) }}" alt="{{ $odd_team_data->team_abbreviation }}" class="page-image2" />
                    <div class="page-container07">
                        <h1 class="page-text04">{{ $odd_team_data->team_name }}</h1>
                        <span class="page-text05">{{ $odd_team_data->rot }}
                            @if ($odd[0]->league_id == 5 && (!isset($odd_team_data->pitcher_name) || empty(trim($odd_team_data->pitcher_name))))
                            @else
                            <span class="pitcher_details" style="font-size: 11px;">{{$odd_team_data->pitcher_name && !strpos($odd_team_data->pitcher_name, ' - R') ? $odd_team_data->pitcher_name : ''}}
                                @if ($odd_team_data->pitcher_hand == 'LEFT')
                                (L)
                                @endif
                            </span>
                            @endif
                        </span>
                    </div>
                    @php
    $scoreNow = '-';

    if ($odd_team_data->final_score !== 'N/A') {
        $scoreNow = $odd_team_data->final_score;

    } elseif (
        $odd_team_data->final_score === 'N/A' &&
        $odd_team_data->isHt === 0 &&
        $odd_team_data->league_id != 5 &&
        $odd_team_data->current_score !== 'N/A'
    ) {
        $scoreNow = $odd_team_data->current_score;

    } elseif (
        $odd_team_data->final_score === 'N/A' &&
        in_array($odd_team_data->game_period, ['6th', '7th', '8th', '9th', '10th']) &&
        $odd_team_data->league_id === 5
    ) {
        $scoreNow = $odd_team_data->current_score;

    } else {
        // Halftime / period-based display
        if (
            $odd_team_data->final_score == 'N/A' &&
            $odd_team_data->current_period !== 'N/A' &&
            $odd_team_data->side == 'AWAY' &&
            $odd_team_data->league_id != 5 &&
            in_array($odd_team_data->current_period, ['1st Q', '3rd Q']) &&
            $odd_team_data->isHt === 1
        ) {
            $scoreNow = $odd_team_data->current_period;

        } elseif (
            $odd_team_data->final_score == 'N/A' &&
            $odd_team_data->current_period !== 'N/A' &&
            $odd_team_data->side == 'HOME' &&
            $odd_team_data->league_id != 5 &&
            in_array($odd_team_data->current_period, ['2nd Q', '4th Q']) &&
            $odd_team_data->isHt === 1
        ) {
            $scoreNow = $odd_team_data->current_period;

        } elseif (
            $odd_team_data->final_score == 'N/A' &&
            $odd_team_data->current_period !== 'N/A' &&
            $odd_team_data->league_id == 5 &&
            !in_array($odd_team_data->game_period, ['6th', '7th', '8th', '9th', '10th'])
        ) {
            if ($odd_team_data->side == 'AWAY') {
                if ($odd_team_data->league_id == 5 && $odd_team_data->period_now == 'TOP') {
                    $scoreNow = $odd_team_data->current_period;
                } elseif ($odd_team_data->league_id != 5 && $odd_team_data->period_now != 'TOP') {
                    $scoreNow = $odd_team_data->current_time;
                }
            } else {
                if ($odd_team_data->league_id == 5 && $odd_team_data->period_now == 'BOT') {
                    $scoreNow = $odd_team_data->current_period;
                } elseif ($odd_team_data->league_id != 5 && $odd_team_data->period_now != 'BOT') {
                    $scoreNow = $odd_team_data->current_period;
                }
            }
        }
    }
@endphp
                        <h1 class="page-text06 data_row" data-game="{{ ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->open_ov_un) : (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0') ? '0' : $odd_team_data->open_game) }}" data-1stH="{{ ($odd_team_data->game > 0) ? (trim(substr($odd_team_data->first_half_ov_un, 1)) !== '' ? substr($odd_team_data->first_half_ov_un, 1) : '-') : (($odd_team_data->first_half_game === '+0' || $odd_team_data->first_half_game === '-0') ? '0' : (trim($odd_team_data->first_half_game) !== '' ? $odd_team_data->first_half_game : '-')) }}" data-mline="{{ isset($odd_team_data->money_line) ? $odd_team_data->money_line : '' }}" data-scores="{{ isset($odd_team_data->half_time_score) ? ($odd_team_data->half_time_score != 'N/A' ? $odd_team_data->half_time_score : '-') : '-' }}">{{ ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->open_ov_un) : (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0') ? '0' : $odd_team_data->open_game) }}</h1>
                        <h1 class="page-text07 data_row" data-game="{{ ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->ov_un) : (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? '0' : $odd_team_data->game) }}" data-scores="{{ $scoreNow }}">{{ ($odd_team_data->game > 0) ? str_replace(['o', 'u'], '', $odd_team_data->ov_un) : (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? '0' : $odd_team_data->game) }}</h1>
                   
                    <span class="page-text08  atsdata hidden" >
                    @if(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A' && $odd_team_data->side == 'AWAY' && $odd_team_data->league_id != 5 && in_array($odd_team_data->current_period, ['1st Q', '3rd Q']) && $odd_team_data->isHt === 0)
                            {{$odd_team_data->current_period}} 
                           @elseif(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A' && $odd_team_data->side == 'HOME' && $odd_team_data->league_id != 5 && in_array($odd_team_data->current_period, ['2nd Q', '4th Q']) && $odd_team_data->isHt === 0)
                           {{$odd_team_data->current_period}} 
                            @elseif(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A'  && $odd_team_data->league_id == 5 && in_array($odd_team_data->game_period, ['6th', '7th', '8th', '9th', '10th']))
                                @if($odd_team_data->side == 'AWAY')
                                    @if($odd_team_data->league_id == 5 && $odd_team_data->period_now == 'TOP')
                                    {{$odd_team_data->current_period}} 
                                    @elseif($odd_team_data->league_id != 5 && $odd_team_data->period_now != 'TOP')
                                    {{$odd_team_data->current_time}}
                                    @endif
                                @else
                                @if($odd_team_data->league_id == 5 && $odd_team_data->period_now == 'BOT')
                                {{$odd_team_data->current_period}}
                                @elseif($odd_team_data->league_id != 5 && $odd_team_data->period_now != 'BOT')
                                {{$odd_team_data->current_period}}
                                @endif
                                @endif
                            @endif 
                        @if(!empty($odd_team_data->ovun_result) && $odd_team_data->ovun_result !== 'N/A'   && $odd_team_data->ovun_result !== 'under')
                        <img 
                            src="{{ $odd_team_data->ovun_result === 'over' ? asset('img/adds/up_.png') : ($odd_team_data->ovun_result === 'push' ? asset('img/adds/push.png') : '') }}" 
                            alt="{{ $odd_team_data->ovun_result }}" 
                            loading="lazy" 
                            style="width: 31px !important;"
                            class="desktop-image1">
                    @endif

                    @if(!empty($odd_team_data->game_result) && $odd_team_data->game_result !== 'N/A'  && $odd_team_data->game_result === 'push')
                    <img 
                            src="{{ $odd_team_data->game_result === 'push' ? asset('img/adds/push.png') : '' }}" 
                            alt="{{ $odd_team_data->game_result }}" 
                            loading="lazy"   style="width: 23px !important;"
                            class="desktop-image1">
                    @endif
                

                    @if(!empty($odd_team_data->ovun_result) && $odd_team_data->ovun_result !== 'N/A'   && $odd_team_data->ovun_result === 'under')
                        <img 
                            src="{{ $odd_team_data->ovun_result === 'under' ? asset('img/adds/down_.png') : ($odd_team_data->ovun_result === 'push' ? asset('img/adds/push.png') : '') }}" 
                            alt="{{ $odd_team_data->ovun_result }}" 
                            loading="lazy" 
                            style="width: 31px !important;"
                            class="desktop-image1">
                    @endif
                


                    @if(!empty($odd_team_data->game_result) && $odd_team_data->game_result !== 'N/A' && $odd_team_data->game_result === 'win')
                        <img
                            src="{{ $odd_team_data->game_result === 'win' ? asset('img/adds/money_odds.png') : '' }}" 
                            alt="{{ $odd_team_data->game_result }}" 
                            loading="lazy"   style="width: 23px !important;margin-top: -9px;"
                            class="desktop-image1">
                    @endif
                    
                    </span>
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
<p>No Games Today!</p>
@endforelse
