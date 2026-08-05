@if(!auth()->check())
<style>
/* Single overlay for entire RVNG column */
.red-brown-table {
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

.red-brown-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id pennsttable
        const table = document.querySelector('#florida1table');
        if (table) {
            // Get the first RVNG cell (2nd column, first row)
            
        // Get the first RVNG cell (last column, first row)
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
                const containerRect = document.querySelector('.red-brown-table').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.red-brown-table').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.red-brown-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif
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
    .border-purple-yellow-floridagators-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #8AA1B8;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-purple-yellow-floridagators-outline-header h6 { 
        font-size: 10px;
        color: #EF6220;
        font-weight: 800;
    }

    .border-purple-yellow-floridagators-outline-header small { 
        /* font-size: 80% !important; */
        color: #EF6220;
    }

    .purple-yellow-floridagators-table-floridagators th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .purple-yellow-floridagators-table-floridagators table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .purple-yellow-floridagators-table-floridagators thead tr { 
        background-color: #0057A4;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }
    .purple-yellow-floridagators-table-floridagators table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #EF6220;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .purple-yellow-floridagators-table-floridagators table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .purple-yellow-floridagators-table-floridagators table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-purple-yellow-floridagators-solid-header { 
        background-color: #EF6220;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .purple-yellow-floridagators-solid-table-floridagators h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-purple-yellow-floridagators-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-purple-yellow-floridagators-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #8AA1B8;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-purple-yellow-floridagators-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #EF6220;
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

    .tendecies-purple-yellow-floridagators-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    

    .tendecies-purple-yellow-floridagators-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-purple-yellow-floridagators-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-purple-yellow-floridagators-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-purple-yellow-floridagators-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-purple-yellow-floridagators-solid-header-between div {
        padding-inline: 5px;
    } 

  

    .border-purple-yellow-floridagators-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-purple-yellow-floridagators-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }

    .tendecies-green-yellow-wrapper-table-between {
    display: flex;
    justify-content: center;
    /* padding-inline: 20px; */
    margin: 0.5rem 0 1rem;
}

.team_name{
        font-size:13px !important;
    }
    .team_rank{
        font-size:12px !important;
    }
</style>

<!--purple-yellow-floridagators TABLE OUTLINE COLOR-->
<div class="purple-yellow-floridagators-table-floridagators">
    <div class="border-purple-yellow-floridagators-outline-header">
        <div>
            <h6>RUSH: {{ $situational["rush_off"] ?? '-' }}</h6>
            <h6>OYPR: {{ $situational["oypr"] ?? '-' }}</h6>
            <h6>PASS: {{ $situational["pass_off"] ?? '-' }}</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">FLORIDA GATORS</h6>
            <small class="team_rank">{{ $situational["wins"] ?? 0 }} Wins {{ $situational["losses"] ?? 0 }} Losses  •  {{ $situational["conference"] ?? '-' }}@if(!empty($situational["ranking"]))  •  Rank #{{ $situational["ranking"] }}@endif</small>
        </div>

        <div>
            <h6>RUSH: {{ $situational["rush_def"] ?? '-' }}</h6>
            <h6>DYPR: {{ $situational["dypr"] ?? '-' }}</h6>
            <h6>PASS: {{ $situational["pass_def"] ?? '-' }}</h6>
        </div>
    </div>

    <table class="table_ou" id="florida1table">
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
                @auth
                <td style="text-align: center; vertical-align: middle;">
                <span>{{ $stat->over_under_result}}</span>
                </td>
              
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $stat->rvng ?? '' }}</td>
            </tr>
            @endforeach
             <!-- END AUTOMATION -->
        <tr style="background-color: #EF6220;color: white;">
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
    <div class="tendencies-purple-yellow-floridagators-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">GATORS ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-green-yellow-wrapper-table-between">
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
                <h6 style="margin-top:0px;">A Fav</h6>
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
    'teamSlug'        => 'florida1',
    'teamDisplayName' => 'Florida',
    'teamId'          => 108,
])
</div>

<!--### purple-yellow-floridagators TABLE SOLID COLOR-->
<div class="purple-yellow-floridagators-solid-table-floridagators">
    <div class="border-purple-yellow-floridagators-solid-header">
        <h6 class="fourteen-px">GATORS Q3 • ATS RESULTS Games 7-9 • 2022</h6>
        <h6 class="fourteen-px">HOME: 1-2 • AWAY: 4-2 • FAVS: 0-2 • DOGS: 5-2</h6>
    </div>

    <div class="tendencies-purple-yellow-floridagators-wrapper" style="padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/florida.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; margin-bottom: 5px;">
                    <h6>GATORS Q3 TENDENCIES</h6>
                </div>

                <!-- OLD DATA COMMENTED OUT
                <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                    <h6>8-2 Dogs vs Same Conf</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                    <h6>7-16 L23 ( 4-12 favs )</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                    <h6>4-1 Ou Away One</h6>
                </div>
                -->
                
                <!-- G1 Tendencies Data -->
                <div id="florida1-tendencies-g1-data">
                        <div class="tendecies-score-data-flex" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">4-14 vs Foes off DD Loss
                            </h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">4-14 Home Gms ( 1-0 Dogs )
                            </h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">2-11 Favs Ø SuL$ ( 1-7 Hm )
                            </h6>
                        </div>
                </div>

                <!-- G2 Tendencies Data -->
                <div id="florida1-tendencies-g2-data" style="display: none;">
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;"></h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;"></h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;"></h6>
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
                    <div id="florida1-g1-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex florida1-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsFlorida1('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                        </div>
                   
                        
                        <!-- Data Rows for G1 -->
                        <div id="florida1-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="florida1-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="florida1-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                    
                    <!-- G2 Column -->
                    <div id="florida1-g2-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex florida1-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsFlorida1('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                        </div>
                        
                        
                        <!-- Data Rows for G2 -->
                        <div id="florida1-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="florida1-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="florida1-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                    </div>
                </div>

            </div>
            @else
            <div class="locked-content" style="flex: 0.3; cursor: pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                    <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">🔒</span>`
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

    <div class="tendencies-purple-yellow-floridagators-wrapper" >
        <div class="outline-tendencies w-100">
            <h6>GATORS ATS RESULTS VS {{ strtoupper($situational["conference"] ?? "CONFERENCE") }} FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-purple-yellow-floridagators-wrapper-table-between">
        <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-border">
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-border">
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>Home off Away</h6>
                <h6>7-3</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>2nd BB H</h6>
                <h6>{{ $situational["conf_bbhome_w"] ?? 0 }}-{{ $situational["conf_bbhome_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>{{ $situational["conf_awoffhome_w"] ?? 0 }}-{{ $situational["conf_awoffhome_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-purple-yellow-floridagators-wrapper-table-between-inside">
                <h6>2 BB A</h6>
                <h6>{{ $situational["conf_bbaway_w"] ?? 0 }}-{{ $situational["conf_bbaway_l"] ?? 0 }}</h6>
            </div>
        </div>
    </div>

    <div class="border-purple-yellow-floridagators-solid-header" style="background-color:#EF6220;">
        <h6>GATORS vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-purple-yellow-floridagators-solid-header-between mt-2">
            <div class="border-purple-yellow-floridagators-solid-header-between-white">
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>{{ $situational["playoff_home_w"] ?? 0 }}-{{ $situational["playoff_home_l"] ?? 0 }}</h6>
                </div>
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>{{ $situational["playoff_hfav_w"] ?? 0 }}-{{ $situational["playoff_hfav_l"] ?? 0 }}</h6>
                </div>
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>{{ $situational["playoff_hdog_w"] ?? 0 }}-{{ $situational["playoff_hdog_l"] ?? 0 }}</h6>
                </div>
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>{{ $situational["playoff_hrvng_w"] ?? 0 }}-{{ $situational["playoff_hrvng_l"] ?? 0 }}</h6>
                </div>
            </div>
          
            <div class="vr-custom-for-table"></div>
            <div class="border-purple-yellow-floridagators-solid-header-between-white">
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>{{ $situational["playoff_away_w"] ?? 0 }}-{{ $situational["playoff_away_l"] ?? 0 }}</h6>
                </div>
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>A&nbsp;Fav</h6>
                    <h6>{{ $situational["playoff_afav_w"] ?? 0 }}-{{ $situational["playoff_afav_l"] ?? 0 }}</h6>
                </div>
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>{{ $situational["playoff_adog_w"] ?? 0 }}-{{ $situational["playoff_adog_l"] ?? 0 }}</h6>
                </div>
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>{{ $situational["playoff_arvng_w"] ?? 0 }}-{{ $situational["playoff_arvng_l"] ?? 0 }}</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
            <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>{{ $situational["playoff_offwin_w"] ?? 0 }}-{{ $situational["playoff_offwin_l"] ?? 0 }}</h6>
                </div>
            <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>{{ $situational["playoff_offloss_w"] ?? 0 }}-{{ $situational["playoff_offloss_l"] ?? 0 }}</h6>
                </div>
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>{{ $situational["playoff_vsconf_w"] ?? 0 }}-{{ $situational["playoff_vsconf_l"] ?? 0 }}</h6>
                </div>
                <div class="border-purple-yellow-floridagators-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>{{ $situational["playoff_nonconf_w"] ?? 0 }}-{{ $situational["playoff_nonconf_l"] ?? 0 }}</h6>
                </div>
            </div>
        </div>
    </div>

@include('pages._game_insights_btn', [
    'teamSlug'        => 'florida1',
    'teamDisplayName' => 'Florida',
    'teamId'          => 108,
    'injuries'        => $injuries ?? null,
    'margins'         => $margins ?? [],
])
</div>


<script>
function toggleColumnsFlorida1(selectedColumn) {
    const g1Data = document.getElementById('florida1-g1-data');
    const g1Data2 = document.getElementById('florida1-g1-data-2');
    const g1Data3 = document.getElementById('florida1-g1-data-3');
    const g2Data = document.getElementById('florida1-g2-data');
    const g2Data2 = document.getElementById('florida1-g2-data-2');
    const g2Data3 = document.getElementById('florida1-g2-data-3');

    // Tendencies data
    const tendenciesG1Data = document.getElementById('florida1-tendencies-g1-data');
    const tendenciesG2Data = document.getElementById('florida1-tendencies-g2-data');
    
    if (selectedColumn === 'g1') {
        // Show G1 data, hide G2 data
        g1Data.style.display = 'flex';
        g1Data2.style.display = 'flex';
        g1Data3.style.display = 'flex';
        g2Data.style.display = 'none';
        g2Data2.style.display = 'none';
        g2Data3.style.display = 'none';

        // Show G1 tendencies, hide G2 tendencies
        tendenciesG1Data.style.display = 'block';
        tendenciesG2Data.style.display = 'none';
    } else if (selectedColumn === 'g2') {
        // Show G2 data, hide G1 data
        g2Data.style.display = 'flex';
        g2Data2.style.display = 'flex';
        g2Data3.style.display = 'flex';
        g1Data.style.display = 'none';
        g1Data2.style.display = 'none';
        g1Data3.style.display = 'none';

        // Show G2 tendencies, hide G1 tendencies
        tendenciesG2Data.style.display = 'block';
        tendenciesG1Data.style.display = 'none';
    }
}

// Initialize with G1 active by default
document.addEventListener('DOMContentLoaded', function() {
    toggleColumnsFlorida1('g1');
});
</script>
