@php
$htNow ='';
$atsNow ='';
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
// Sort by the minimum ROT number in each game
    usort($odds, function ($a, $b) {
        $rotA = min($a[0]->rot ?? 0, $a[1]->rot ?? 0);
        $rotB = min($b[0]->rot ?? 0, $b[1]->rot ?? 0);
        return $rotA <=> $rotB;
    });
$uniqueOdds = collect($odds)
        ->unique(function ($item) {
            // Group uniqueness by both ROTs
            return $item[0]->rot . '-' . $item[1]->rot;
        })
        ->values()
        ->all();
@endphp
@foreach ($numbers as $number)
@forelse ($uniqueOdds as $odd)
@if (($odd[0]->sportsbook_id == 158 && $number == 7) || ($odd[0]->sportsbook_id == 158 && $number == 5) || $odd[0]->sportsbook_id == 52 || $odd[0]->sportsbook_id == 158)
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

@if ($eventDate->isSameDay($startOfWeek) && $leagueCounters[$odd[0]->league_id] < 3)

<div class="events desktop_view">
    <section class="desktop-container">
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
                    <span class="desktop-text05">
                        {{ 
                            $odd[0]->league_id == 7 ? '1P' : 
                            ($odd[0]->league_id == 9 ? 'Draw' : 
                            ($odd[0]->league_id == 5 ? 'F5' : '1H')); 
                        }}
                    </span>
                    <span class="desktop-text06">
                        {{
                            ($odd[0]->league_id == 7)
                                ? 'P Line'
                                : (($odd[0]->league_id == 5)
                                    ? 'R Line'
                                    : (($odd[0]->league_id == 9)
                                        ? 'Goals'
                                        : 'M Line'))
                        }}
                    </span>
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
                        <div class="desktop-container14">
                        <span class="desktop-text09">
                       
                        @if (($odd[0]->final_score == 'N/A'))
                            HT
                        @elseif ($odd[0]->final_score !== 'N/A' && $odd[0]->league_id == 5)
                            F5
                        @elseif($odd[0]->final_score !== 'N/A' && $odd[0]->league_id !== 5)
                        HT
                        @elseif($odd[0]->final_score == 'N/A' && $odd[0]->current_period == '1H')
                        1H FNL
                        @else
                            HT
                        @endif
                        </span>
                        </div>
                        <div class="desktop-container15">
                            <!-- <span class="desktop-text10">{{ (!is_null($odd[0]->score_event_id)) ? 'FNL' : 'FNL' }}</span> -->
                            <!-- new line of code -->
                            <span class="desktop-text10">
                            @if ($odd[0]->league_id == 5 && ($odd[0]->final_score == 'N/A'))
                            
                            @elseif ($odd[0]->league_id !== 5 && $odd[0]->final_score !== 'N/A' )
                            FNL
                            @elseif ($odd[0]->league_id == 5 && ($odd[0]->current_period == '1H' || $odd[0]->final_score !== 'N/A' ))
                            Gm FNL
                            @else
                            
                            @endif
                        </div>
                        <div class="desktop-container16">
                            <span class="desktop-text11">
                                <span>  
                                <!-- {{ (!is_null($odd[0]->score_event_id)) ? 'ATS' : 'ATS' }} -->
                            @if ($odd[0]->league_id == 5 && ($odd[0]->final_score == 'N/A'))
                           ATS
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
                            <img src="{{ asset($odd_team_data->logo) ?? asset('img/noimage.png') }}" alt="{{ $odd_team_data->team_abbreviation }}" data-sport="{{ $odd[0]->sport_id ?? '' }}" data-league="{{ $odd[0]->league_id ?? '' }}" onerror="sportLogoFallback(this)" loading="lazy" class="desktop-image1 team-logo" />
                            <span class="desktop-text15">
                                <span>{{ $odd_team_data->team_name }} </span>
                                @if ($odd[0]->league_id == 5 && (!isset($odd_team_data->pitcher_name) || empty(trim($odd_team_data->pitcher_name))))
                                @else
                                <span class="pitcher_details" style="font-size: 11px;"><br>{{$odd_team_data->pitcher_name && !strpos($odd_team_data->pitcher_name, ' - R') ? $odd_team_data->pitcher_name : ''}}
                                    @if ($odd_team_data->pitcher_hand == 'LEFT')
                                    (L)
                                    @endif
                                </span>
                                @endif
                            </span>
                        </div>
                        <div class="desktop-container20">
                        <span class="desktop-text18 
                    @if ($odd_team_data->half_time_score == $highestScore_half)
                    highlight-high-score
                    @endif
                    ">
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
                            @php $scoreNow = $odd_team_data->final_score ; @endphp
                            @elseif($odd_team_data->final_score === 'N/A' && $odd_team_data->isHt === 1 && $odd_team_data->league_id != 5 && $odd_team_data->current_score !== 'N/A')
                            {{$odd_team_data->current_score}}
                            @php $scoreNow = $odd_team_data->current_score ; @endphp
                            @elseif($odd_team_data->final_score === 'N/A' && in_array($odd_team_data->game_period, ['6th', '7th', '8th', '9th', '10th']) && $odd_team_data->league_id === 5)
                            {{$odd_team_data->current_score}}
                            @php $scoreNow = $odd_team_data->current_score ; @endphp
                            @else
                            @if(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A' && $odd_team_data->side == 'AWAY' && $odd_team_data->league_id != 5 && in_array($odd_team_data->current_period, ['1st Q', '3rd Q']) && $odd_team_data->isHt === 1)
                            {{$odd_team_data->current_period}}  
                            @php $scoreNow = $odd_team_data->current_period ; @endphp
                           @elseif(($odd_team_data->final_score == 'N/A') && $odd_team_data->current_period !== 'N/A' && $odd_team_data->side == 'HOME' && $odd_team_data->league_id != 5 && in_array($odd_team_data->current_period, ['2nd Q', '4th Q']) && $odd_team_data->isHt === 1)
                           {{$odd_team_data->current_period}} 
                           @php $scoreNow = $odd_team_data->current_period ; @endphp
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
                            @if($odd_team_data->league_id == 7)
                           <span class="desktop-text31">
    {{
        $odd_team_data->game > 0 && !empty($odd_team_data->open_ov_un)
            ? $odd_team_data->open_ov_un
            : (
                !empty($odd_team_data->open_game)
                    ? (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0')
                        ? '0'
                        : $odd_team_data->open_game)
                    : '—'
            )
    }}
</span>
                            <span class="desktop-text32">{{ ($odd_team_data->last_hour_value === '+0' || $odd_team_data->last_hour_value === '-0') ? '0' : $odd_team_data->last_hour_value }}</span> 
                            <!-- for league 5 -->
                            <span class="desktop-text33">{{ ($odd_team_data->game > 0) ? $odd_team_data->ov_un : (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? '0' : $odd_team_data->game) }}</span>
                            
                                <span class="desktop-text34">                                       
                                    @if($loop->first) <!-- This checks if it's the first iteration in the loop -->
                                   <span class="desktop-text31">
    {{
        $odd_team_data->game > 0 && !empty($odd_team_data->open_ov_un)
            ? $odd_team_data->open_ov_un
            : (
                !empty($odd_team_data->open_game)
                    ? (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0')
                        ? '0'
                        : $odd_team_data->open_game)
                    : '—'
            )
    }}
</span>
                                    @endif
                                    
                                    @if($loop->index == 1)
                                     <!-- This checks if it's the second iteration in the loop this is added -->
                                      <span class="desktop-text31">
    {{
        $odd_team_data->game > 0 && !empty($odd_team_data->open_ov_un)
            ? $odd_team_data->open_ov_un
            : (
                !empty($odd_team_data->open_game)
                    ? (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0')
                        ? '0'
                        : $odd_team_data->open_game)
                    : '—'
            )
    }}
</span>
                                    @endif
                                </span>
                                @if($odd_team_data->league_id == 7)
                                <span class="desktop-text35">
                                {{ $odd_team_data->nhlpuckline >= 0 ? '+' . $odd_team_data->nhlpuckline : $odd_team_data->nhlpuckline }}   {{$odd_team_data->game_price}}
                                </span>
                                @else
                                {{ $odd_team_data->nhlpuckline >= 0 ? '+' . '1.5' :'-1.5' }} {{$odd_team_data->game_price}} 
                                <!-- for MLBs'ssss -->
                                @endif
                                @if($odd_team_data->league_id == 5)
                                <span class="desktop-text35">
                                    
                                {{ $odd_team_data->money_line > 0 ? '-1.5 ' . $odd_team_data->money_line : '+1.5'. ' ' . $odd_team_data->money_line }}
                                    
                            </span>
                                @endif
                            @else
                           <span class="desktop-text31">
    {{
        $odd_team_data->game > 0 && !empty($odd_team_data->open_ov_un)
            ? $odd_team_data->open_ov_un
            : (
                !empty($odd_team_data->open_game)
                    ? (($odd_team_data->open_game === '+0' || $odd_team_data->open_game === '-0')
                        ? '0'
                        : $odd_team_data->open_game)
                    : '—'
            )
    }}
</span>
                            <span class="desktop-text32">{{ ($odd_team_data->last_hour_value === '+0' || $odd_team_data->last_hour_value === '-0') ? '0' : $odd_team_data->last_hour_value }}</span>
                     
                           
                            @if($odd_team_data->league_id == 5)
                            <span class="desktop-text33">{{ ($odd_team_data->game > 0) ? $odd_team_data->ov_un : (($odd_team_data->first_half_money_line === '+0' || $odd_team_data->first_half_money_line === '-0') ? '0' : $odd_team_data->first_half_money_line) }}</span>
                            <span class="desktop-text34">{{ ($odd_team_data->game > 0) ? substr($odd_team_data->first_half_ov_un, 1) : (($odd_team_data->first_half_money_line === '+0' || $odd_team_data->first_half_money_line === '-0') ? '0' : $odd_team_data->first_half_ov_un_price) }}</span>
                            @else
                            <span class="desktop-text33">{{ ($odd_team_data->game > 0) ? $odd_team_data->ov_un : (($odd_team_data->game === '+0' || $odd_team_data->game === '-0') ? '0' : $odd_team_data->game) }}</span>
                            <span class="desktop-text34">{{ ($odd_team_data->game > 0) ? substr($odd_team_data->first_half_ov_un, 1) : (($odd_team_data->first_half_game === '+0' || $odd_team_data->first_half_game === '-0') ? '0' : $odd_team_data->first_half_game) }}</span>
                            @endif
                                <span class="desktop-text35">
                                    @if((int)$odd_team_data->league_id == 9)
                                    @if($odd_team_data->money_line == '+0')
                                    0
                                    @else
                                    {{ $odd_team_data->money_line }}
                                    @endif
                                    @elseif((int)$odd_team_data->league_id == 5)
                                    {{ $odd_team_data->game_price }} {{ $odd_team_data->is_flagged == 1 ? (ABS($odd_team_data->game) > 199 ? ' +1.5' : ' -1.5') : ($odd_team_data->game_price > 0 ? ' -1.5' : ' +1.5') }}
                                    @else 
                                    {{ $odd_team_data->money_line }}
                                    @endif
                                </span>
                            @endif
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

    <style>


    </style>
    <div class="mobile_view">
        <div class="page-container">
            <div class="page-container01">
                <div class="page-container02">
                    <div class="page-container03">
                        <h1 class="page-text">{{ str_replace('EST', '', $odd[0]->time_input) }}</h1>
                        <img class="{{ $odd[0]->league_id }} page-image" src="{{ $imageSrc }}" alt="{{ $odd[0]->league_abbreviation}}" style="margin-left: 12px;">
                            {{-- <img alt="image" src="{{ $imageSrc }}" class="page-image" /> --}}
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
    $scoreNow = $odd_team_data->current_score;

    if ($odd_team_data->final_score !== 'N/A') {
        $scoreNow = $odd_team_data->final_score;

    } elseif (
        $odd_team_data->final_score === 'N/A' &&
        $odd_team_data->isHt === 1 &&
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
    
    <div class="desktop-container09" style="height: unset;background-color: unset;">
        <div class="desktop-container10" id="left-more-odds"></div>
          <div class="desktop-container29" style="background-color: unset;"  id="right-more-odds">
            <button data-sportid="{{$sport_here}}" style="display:flex;border: 0;font-weight: 700;font-family: OpenSans,Open Sans,sans-serif;color: #fff;background-color: #FF5300;border-radius: 0.4rem;font-size: 1rem;line-height: 2.2rem;padding: 10px 2rem;margin: 10px auto;cursor: pointer;transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out;" class="btn btn-solid mtop-1 selected-sport-league" data-league="{{ ($number == 4) ? 'NCAAB' :   (($number == 3) ? 'NBA' :   (($number == 2) ? 'NCAAF' :   (($number == 1) ? 'NFL' : ''))) }}" data-week="{{ ($number == 4) ? 'today' :   (($number == 3) ? 'today' :   (($number == 2) ? 'current' :   (($number == 1) ? 'current' : ''))) }}" data-default="2">More Odds</button>
            {{-- <button data-sportid="{{$sport_here}}" style="display:flex;border: 0;font-weight: 700;font-family: OpenSans,Open Sans,sans-serif;color: #fff;background-color: #FF5300;border-radius: 0.4rem;font-size: 1rem;line-height: 2.2rem;padding: 10px 2rem;margin: 10px auto;cursor: pointer;transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out;" class="btn btn-solid mtop-1 selected-sport-league" data-league="{{ ($number == 4) ? 'NCAAB' :   (($number == 3) ? 'NBA' :   (($number == 2) ? 'NCAAF' :   (($number == 1) ? 'NFL' : ''))) }}" data-week="{{ ($number == 4) ? 'today' :   (($number == 3) ? 'today' :   (($number == 2) ? 'current' :   (($number == 1) ? 'current' : ''))) }}">More Odds</button> --}}
        </div>
      </div>
    @endif
    @php
    $loopCounter = 0;
    $sport_here = 0;
    @endphp
    @endforeach
    @if (!$dataFound)
    <p>No Games!</p>
    @endif
