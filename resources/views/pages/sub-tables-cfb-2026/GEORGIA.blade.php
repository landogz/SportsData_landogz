@if(!auth()->check())
<style>
    /* Weather Card Styles */
.weather-card {
    background: #ffffff; /* white background */
    border: 2px solid #2e8b57; /* green outline */
    border-radius: 12px;
    padding: 20px;
    max-width: 500px;
    margin: 20px auto;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* Header */
.weather-header {
    border-bottom: 2px solid #90ee90; /* light green line */
    margin-bottom: 15px;
    padding-bottom: 5px;
}

.weather-team {
    font-size: 1.5rem;
    color: #2e8b57; /* green accent */
    margin: 0;
}

/* Content */
.weather-content {
    font-size: 0.95rem;
    line-height: 1.4;
    color: #333;
}

.weather-forecast {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    font-weight: bold;
}

.weather-icon {
    width: 40px;
    height: 40px;
}

/* Details */
.weather-detail {
    margin: 6px 0;
}

.label {
    font-weight: bold;
    color: #000000ff; /* green */
    margin-right: 6px;
}

.value {
    color: #444;
}
/* END WEATHER CSS */
/* Single overlay for entire RVNG column */
.dark-light-green-table {
    position: relative;
}

.rvng-overlay {
    position: absolute;
    background-color: rgb(248, 249, 250);
    z-index: 1000;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #6c757d;
    border: 2px dashed #6c757d;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.rvng-overlay::before {
    content: "🔒";
    font-size: 25px;
}

.dark-light-green-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id georgiatable
        const table = document.querySelector('#georgiatable');
        if (table) {
            // Get the first RVNG cell (2nd column, first row)
    
            const firstRvngCell = table.querySelector('tbody tr:first-child td:last-child');
        const lastRvngCell = table.querySelector('tbody tr:last-child td:last-child');
            
            if (firstRvngCell && lastRvngCell) {
                // Create overlay element
                const overlay = document.createElement('div');
                overlay.className = 'rvng-overlay';
                overlay.onclick = function() {
                    window.location.href = "{{ route('login') }}?redirect={{ urlencode(request()->url()) }}";
                };
                
                // Get positions
                const firstRect = firstRvngCell.getBoundingClientRect();
                const lastRect = lastRvngCell.getBoundingClientRect();
                const containerRect = document.querySelector('.dark-light-green-table').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.dark-light-green-table').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.dark-light-green-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style>
    .border-dark-light-green-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #2B6B6B;
        border-radius: 15px;
        padding: 0px 8px;
    }

    .border-dark-light-green-outline-header h6 { 
        font-size: 10px;
        color: #CD1735;
        font-weight: 800;
    }

    .border-dark-light-green-outline-header small { 
        /* font-size: 110% !important; */
        color: #CD1735;
    }

    .dark-light-green-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .dark-light-green-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .dark-light-green-table thead tr { 
        background-color: black;
        color:white;
        border-bottom: 1px solid black;
    }
    .dark-light-green-table table tbody tr .first-column {
        /* font-size:9px; */
        padding: 3px;
        background-color: #CD1735;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .dark-light-green-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .dark-light-green-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
        padding: 0px 5px !important;
    }

    .border-dark-light-green-solid-header { 
        background-color: #CD1735;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .dark-light-green-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-dark-light-green-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-dark-light-green-wrapper .outline-tendencies {
        background-color: white;
        border: 1px solid black;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-dark-light-green-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #CD1735;
        font-weight: 800;
    }

    .tendecies-score-data-flex { 
        display: flex;
        justify-content: space-between;
    }

    .tendecies-score-data-flex h6 {
        font-size: 10px;
        font-weight: 800;
        color: #111705;
        margin-top: 4px; 
    } 

    .tendecies-dark-light-green-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }


    .tendecies-dark-light-green-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-dark-light-green-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-dark-light-green-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-dark-light-green-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-dark-light-green-solid-header-between div {
        padding-inline: 5px;
    } 

  

    .border-dark-light-green-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-dark-light-green-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }

    .team_name{
        font-size:13px !important;
    }
    .team_rank{
        font-size:12px !important;
    }
</style>

<!--GREEN GREEN TABLE OUTLINE COLOR-->
<div class="dark-light-green-table">
    <div class="border-dark-light-green-outline-header">
        <div>
            <h6>RUSH: {{ $situational["rush_off"] ?? '-' }}</h6>
            <h6>OYPR: {{ $situational["oypr"] ?? '-' }}</h6>
            <h6>PASS: {{ $situational["pass_off"] ?? '-' }}</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">GEORGIA BULLDOGS</h6>
            <small class="team_rank">{{ $situational["wins"] ?? 0 }} Wins {{ $situational["losses"] ?? 0 }} Losses  •  {{ $situational["conference"] ?? '-' }}@if(!empty($situational["ranking"]))  •  Rank #{{ $situational["ranking"] }}@endif</small>
        </div>

        <div>
            <h6>RUSH: {{ $situational["rush_def"] ?? '-' }}</h6>
            <h6>DYPR: {{ $situational["dypr"] ?? '-' }}</h6>
            <h6>PASS: {{ $situational["pass_def"] ?? '-' }}</h6>
        </div>
    </div>

    <table class="table_ou" id="georgiatable">
        <thead>
            <tr>
                <th>SITE/FOE</th>
                <th>DATE</th>
                <th>SU</th>
                <th>PF-PA</th>
                <th>LINE</th>
                <th>ROLE</th>
                <th style="text-align: center !important;">OU</th>
                <th colspan="2" class="categories-border-right-header" style="padding-inline: 0px !important;text-align: center !important;">RVNG</th>

            </tr>
        </thead>

        <tbody>
            
     
            <!-- START AUTOMATION -->
               @foreach ($teamStats as $stat)
              <tr>
                <td class="first-column">{{  $stat->team_name }} •</td>
                <td class="categories-border-right">{{ \Carbon\Carbon::parse($stat->created_at ?? $stat->created_at)->format('m/d') }}</td>
                     <!--  MODIFIED FOR IDLE -->
                @if(Auth::check())
    
    <td class="categories-border-right" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
    <td>{{ $stat->points_summary }}</td>
    <td style="text-align: center;">&nbsp;&nbsp;{{ $stat->game_line }}</td>
    <td class="categories-border-right">{{ $stat->RH }}{{ $stat->DF }}{{ $stat->WLP }}</td>

@elseif(!Auth::check() && (int)$stat->team_id === 13510)
  
    <td class="categories-border-right locked-table-cell" 
        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
        <span style="font-size: 14px;"></span>
    </td>
    <td class="locked-table-cell" 
        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
        <span style="font-size: 14px;"></span>
    </td>
    <td style="text-align: center;">&nbsp;&nbsp;</td>
    <td class="categories-border-right locked-table-cell" 
        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
        <span style="font-size: 14px;"></span>
    </td>

@else
 
    <td class="categories-border-right locked-table-cell" 
        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
        <span style="font-size: 14px;">🔒</span>
    </td>
    <td class="locked-table-cell" 
        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
        <span style="font-size: 14px;">🔒</span>
    </td>
    <td style="text-align: center;">&nbsp;&nbsp;-12</td>
    <td class="categories-border-right locked-table-cell" 
        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
        <span style="font-size: 14px;">🔒</span>
    </td>
@endif
<!-- END MODIFIED FOR IDLE -->
                    @if(Auth::check())
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">{{ $stat->over_under_result }}</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;"></span>
                    </div>
                </td>
                @elseif(!Auth::check() && (int)$stat->team_id === 13510)
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;"></span>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endif
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $stat->rvng ?? '' }}</td>
            </tr>
            @endforeach
             <!-- END AUTOMATION -->
        <tr style="background-color: #CD1735;color: white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                
                <td colspan="2" style="color: white !important;">ATS SERIES</td>                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
    <!-- START AUTOMATION -->
    @forelse($games as $game)
        <tr>
                <td class="first-column">{{ $game->team_name }} •</td>
                <td class="categories-border-right">  {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                   <td colspan="2" style="color: black !important;">{{ $game->ats_series }}</td>
                <td colspan="3" style="color: black !important;">{{ $game->game_no_mrt }}</td>
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $game->rvng ?? '' }}</td>
            </tr>
                   @empty
        
        @endforelse
   <!-- END AUTOMATION -->
             
        
        </tbody>
    </table>
    <div class="tendencies-dark-light-green-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">BULLDOGS ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-blue-wrapper-table-between">
        <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6>{{ $situational["home_w"] ?? 0 }}-{{ $situational["home_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                <h6>{{ $situational["hfav_w"] ?? 0 }}-{{ $situational["hfav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                <h6>{{ $situational["hdog_w"] ?? 0 }}-{{ $situational["hdog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                <h6>{{ $situational["hrvng_w"] ?? 0 }}-{{ $situational["hrvng_l"] ?? 0 }}</h6>
            </div>
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6>{{ $situational["away_w"] ?? 0 }}-{{ $situational["away_l"] ?? 0 }}</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;"> A Fav</h6>
                <h6>{{ $situational["afav_w"] ?? 0 }}-{{ $situational["afav_l"] ?? 0 }}</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                <h6>{{ $situational["adog_w"] ?? 0 }}-{{ $situational["adog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex" style="display:none;">
                <h6 style="margin-top:0px;">N Fav</h6>
                <h6>{{ $situational["nfav_w"] ?? 0 }}-{{ $situational["nfav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex" style="display:none;">
                <h6 style="margin-top:0px;">N Dog</h6>
                <h6>{{ $situational["ndog_w"] ?? 0 }}-{{ $situational["ndog_l"] ?? 0 }}</h6>
            </div>
   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                <h6>{{ $situational["arvng_w"] ?? 0 }}-{{ $situational["arvng_l"] ?? 0 }}</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6>{{ $situational["offwin_w"] ?? 0 }}-{{ $situational["offwin_l"] ?? 0 }}</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6>{{ $situational["offloss_w"] ?? 0 }}-{{ $situational["offloss_l"] ?? 0 }}</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                <h6>{{ $situational["foeoffwin_w"] ?? 0 }}-{{ $situational["foeoffwin_l"] ?? 0 }}</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                <h6>{{ $situational["foeoffloss_w"] ?? 0 }}-{{ $situational["foeoffloss_l"] ?? 0 }}</h6>
            </div> 
        </div> 
   </div>


@include('pages._game_weather_btn', [
    'teamSlug'        => 'georgia',
    'teamDisplayName' => 'Georgia',
    'teamId'          => 107,
])
</div>

<!--### GREEN GREEN TABLE SOLID COLOR-->
<div class="dark-light-green-solid-table">
    <div class="border-dark-light-green-solid-header">
        <h6 class="fourteen-px">BULLDOGS Q3 • ATS RESULTS Games 7-9 • 2022</h6>
        <h6 class="fourteen-px">HOME: 2-1 • AWAY: 2-4 • FAVS: 3-5 • DOGS: 1-0</h6>
    </div>

    <div class="tendencies-dark-light-green-wrapper" style="padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/georgia.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;margin-bottom: 5px;">
                    <h6>BULLDOGS Q3 TENDENCIES</h6>
                </div>

                <!-- G1 Tendencies Data -->
                <div id="georgia-tendencies-g1-data">

                        <div class="tendecies-score-data-flex georgia-g1-header" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                   
                        
                        <!-- Data Rows for G1 -->
                        <!-- Data Rows for G2 -->
                        <div id="georgia-tendencies-g2-data-1" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:20px;">1-9 off BB $ATS Wins</h6>
                        </div>
                        
                        <div id="georgia-tendencies-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:20px;">2-12 oU H vs 500+ Rvng</h6>
                        </div>
                        
                        <div id="georgia-tendencies-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:20px;">6-16 oU off BB $Wins ( 1-8 Hm )</h6>      
                        </div>


                </div>

                <!-- G2 Tendencies Data -->
                <div id="georgia-tendencies-g2-data" style="display: none;">
                        <div class="tendecies-score-data-flex georgia-g1-header" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                   
                        <!-- Data Rows for G2 -->
                        <div id="georgia-tendencies-g2-data-1" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:20px;"></h6>
                        </div>
                        
                        <div id="georgia-tendencies-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:20px;"></h6>
                        </div>
                        
                        <div id="georgia-tendencies-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:20px;"></h6>
                        </div>

                </div>

            </div>
            
            @auth
            <div style="flex: 0.3;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;margin-bottom: 5px;">
                    <h6>2025 RESULTS</h6>
                </div>

                <!-- G1 and G2 Columns -->
                <div style="display: flex; gap: 20px;">
                    <!-- G1 Column -->
                    <div id="georgia-g1-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex georgia-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsGeorgia('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                        </div>
                   
                        
                        <!-- Data Rows for G1 -->
                        <div id="georgia-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgia-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgia-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                    
                    <!-- G2 Column -->
                    <div id="georgia-g2-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex georgia-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsGeorgia('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                        </div>
                        
                        <!-- Data Rows for G2 -->
                        <div id="georgia-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgia-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgia-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                </div>

            </div>
            @else
            <div class="locked-content" style="flex: 0.3; cursor: pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                    <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">🔒</span>
                        <span>Login Required</span>
                    </h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">Sign in to view</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">2025 results</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">and data</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">🔒</h6>
                </div>
            </div>
            @endauth
        </div>
    </div>

    <div class="tendencies-dark-light-green-wrapper">
        <div class="outline-tendencies w-100">
            <h6>BULLDOGS ATS RESULTS VS {{ strtoupper($situational["conference"] ?? "CONFERENCE") }} FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-dark-light-green-wrapper-table-between">
        <div class="tendecies-dark-light-green-wrapper-table-between-border">
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-dark-light-green-wrapper-table-between-border">
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>{{ $situational["conf_hmoffaway_w"] ?? 0 }}-{{ $situational["conf_hmoffaway_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>{{ $situational["conf_bbhome_w"] ?? 0 }}-{{ $situational["conf_bbhome_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>{{ $situational["conf_awoffhome_w"] ?? 0 }}-{{ $situational["conf_awoffhome_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>{{ $situational["conf_bbaway_w"] ?? 0 }}-{{ $situational["conf_bbaway_l"] ?? 0 }}</h6>
            </div>
        </div>
    </div>

    <div class="border-dark-light-green-solid-header">
        <h6>BULLDOGS vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-dark-light-green-solid-header-between mt-2">
            <div class="border-dark-light-green-solid-header-between-white">
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>{{ $situational["playoff_home_w"] ?? 0 }}-{{ $situational["playoff_home_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>{{ $situational["playoff_hfav_w"] ?? 0 }}-{{ $situational["playoff_hfav_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>{{ $situational["playoff_hdog_w"] ?? 0 }}-{{ $situational["playoff_hdog_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>{{ $situational["playoff_hrvng_w"] ?? 0 }}-{{ $situational["playoff_hrvng_l"] ?? 0 }}</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-dark-light-green-solid-header-between-white">
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>{{ $situational["playoff_away_w"] ?? 0 }}-{{ $situational["playoff_away_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>A Fav</h6>
                    <h6>{{ $situational["playoff_afav_w"] ?? 0 }}-{{ $situational["playoff_afav_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>{{ $situational["playoff_adog_w"] ?? 0 }}-{{ $situational["playoff_adog_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>{{ $situational["playoff_arvng_w"] ?? 0 }}-{{ $situational["playoff_arvng_l"] ?? 0 }}</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>{{ $situational["playoff_offwin_w"] ?? 0 }}-{{ $situational["playoff_offwin_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>{{ $situational["playoff_offloss_w"] ?? 0 }}-{{ $situational["playoff_offloss_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>{{ $situational["playoff_vsconf_w"] ?? 0 }}-{{ $situational["playoff_vsconf_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-light-green-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>{{ $situational["playoff_nonconf_w"] ?? 0 }}-{{ $situational["playoff_nonconf_l"] ?? 0 }}</h6>
                </div>
            </div>
        </div>
    </div>

@include('pages._game_insights_btn', [
    'teamSlug'        => 'georgia',
    'teamDisplayName' => 'Georgia',
    'teamId'          => 107,
    'injuries'        => $injuries ?? null,
    'margins'         => $margins ?? [],
])
</div>


<script>
function toggleColumnsGeorgia(selectedColumn) {
    // Results data
    const g1Data = document.getElementById('georgia-g1-data');
    const g1Data2 = document.getElementById('georgia-g1-data-2');
    const g1Data3 = document.getElementById('georgia-g1-data-3');
    const g2Data = document.getElementById('georgia-g2-data');
    const g2Data2 = document.getElementById('georgia-g2-data-2');
    const g2Data3 = document.getElementById('georgia-g2-data-3');
    
    // Tendencies data
    const tendenciesG1Data = document.getElementById('georgia-tendencies-g1-data');
    const tendenciesG2Data = document.getElementById('georgia-tendencies-g2-data');
    
    if (selectedColumn === 'g1') {
        // Show G1 results data, hide G2 results data
        if (g1Data) g1Data.style.display = 'flex';
        if (g1Data2) g1Data2.style.display = 'flex';
        if (g1Data3) g1Data3.style.display = 'flex';
        if (g2Data) g2Data.style.display = 'none';
        if (g2Data2) g2Data2.style.display = 'none';
        if (g2Data3) g2Data3.style.display = 'none';
        
        // Show G1 tendencies, hide G2 tendencies
        if (tendenciesG1Data) tendenciesG1Data.style.display = 'block';
        if (tendenciesG2Data) tendenciesG2Data.style.display = 'none';
    } else if (selectedColumn === 'g2') {
        // Show G2 results data, hide G1 results data
        if (g2Data) g2Data.style.display = 'flex';
        if (g2Data2) g2Data2.style.display = 'flex';
        if (g2Data3) g2Data3.style.display = 'flex';
        if (g1Data) g1Data.style.display = 'none';
        if (g1Data2) g1Data2.style.display = 'none';
        if (g1Data3) g1Data3.style.display = 'none';
        
        // Show G2 tendencies, hide G1 tendencies
        if (tendenciesG2Data) tendenciesG2Data.style.display = 'block';
        if (tendenciesG1Data) tendenciesG1Data.style.display = 'none';
    }
}

// Initialize with G1 active by default
document.addEventListener('DOMContentLoaded', function() {
    toggleColumnsGeorgia('g1');
});
</script>
