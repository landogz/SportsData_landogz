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
    .border-dark-red-light-brown-outline-header-nc-st {
        display: flex;
        justify-content: space-between;
        border: 1px solid #E1393E;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-dark-red-light-brown-outline-header-nc-st h6 { 
        font-size: 10px;
        color: #E1393E;
        font-weight: 800;
    }

    .border-dark-red-light-brown-outline-header-nc-st small { 
        /* font-size: 80% !important; */
        color: #E1393E;
    }

    .dark-red-light-brown-table-nc-st th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .dark-red-light-brown-table-nc-st table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }
    .dark-red-light-brown-table-nc-st thead tr { 
        background-color: black;
        border-bottom: 1px solid #000;
        color: white;
    }

    .dark-red-light-brown-table-nc-st table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #E1393E;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .dark-red-light-brown-table-nc-st table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .dark-red-light-brown-table-nc-st table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-dark-red-light-brown-solid-header-nc-st { 
        background-color: #E1393E;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .dark-red-light-brown-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-dark-red-light-brown-wrapper-nc-st {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-dark-red-light-brown-wrapper-nc-st .outline-tendencies {
        background-color: transparent;
        border: 2px solid #E1393E;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-dark-red-light-brown-wrapper-nc-st .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #E1393E;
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

    .tendecies-dark-red-light-brown-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }


    .tendecies-dark-red-light-brown-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-dark-red-light-brown-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-dark-red-light-brown-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-dark-red-light-brown-solid-header-nc-st-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-dark-red-light-brown-solid-header-nc-st-between div {
        padding-inline: 5px;
    } 


    .border-dark-red-light-brown-solid-header-nc-st-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-dark-red-light-brown-solid-header-nc-st-between-white-inside h6 { 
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

<!--dark-red-light-brown TABLE OUTLINE COLOR-->
<div class="dark-red-light-brown-table-nc-st">
    <div class="border-dark-red-light-brown-outline-header-nc-st">
        <div>
            <h6>RUSH: 150</h6>
            <h6>OYPR: 4.2</h6>
            <h6>PASS: 188</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">NC STATE WOLFPACK</h6>
            <small class="team_rank">2025 Wins 8.5  •  ACC  •  Rank #22</small>
        </div>

        <div>
            <h6>RUSH: 125</h6>
            <h6>DYPR: 4.2</h6>
            <h6>PASS: 219</h6>
        </div>
    </div>

    <table class="table_ou">
        <thead>
            <tr>
                <th>SITE/FOE</th>
                <th>DATE</th>
                <th>SU</th>
                <th>PF-PA</th>
                <th>LINE</th>
                <th>ROLE</th>
                <th colspan="2">OU RESULTS</th>

            </tr>
        </thead>

        <tbody>
            <!-- START AUTOMATION -->
               @foreach ($teamStats as $stat)
              <tr>
                <td class="first-column">{{  $stat->team_name }} •</td>
                <td class="categories-border-right">{{ \Carbon\Carbon::parse($stat->created_at ?? $stat->created_at)->format('m/d') }}</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
                <td>{{ $stat->points_summary }}</td>
                <td style="text-align: center;">&nbsp;&nbsp;{{ $stat->game_line }}</td>
                <td class="categories-border-right">{{ $stat->RH }}{{ $stat->DF }}{{ $stat->WLP }}</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-12</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">{{ $stat->over_under_result }}</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;"></span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">N1</td>
            </tr>
            @endforeach
             <!-- END AUTOMATION -->
        <tr style="background-color: #E1393E;color:white;">
                <td class="first-column"> </td>
                <td style="color: white !important;">DATE</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>
       
            <!-- START AUTOMATION -->
    @forelse($games as $game)
        <tr>
                <td class="first-column">{{ $game->team_name }} •</td>
                <td class="categories-border-right">  {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">N1</td>
            </tr>
                   @empty
        
        @endforelse
   <!-- END AUTOMATION -->

            
            <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
        

        </tbody>
    </table>

    <div class="tendencies-dark-red-light-brown-wrapper-nc-st"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">WOLFPACK ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                <h6>0-0</h6>
            </div>
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6>0-0</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Fav</h6>
                <h6>0-0</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;"> A Dog</h6>
                <h6>0-0</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                <h6>0-0</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6>0-0</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6>0-0</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                <h6>0-0</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                <h6>0-0</h6>
            </div> 
        </div> 
   </div>
</div>

<!--### dark-red-light-brown TABLE SOLID COLOR-->
<div class="dark-red-light-brown-solid-table">
    <div class="border-dark-red-light-brown-solid-header-nc-st">
        <h6 class="fourteen-px">WOLFPACK Q1 • ATS RESULTS GAMES 1-3 • 2022</h6>
        <h6 class="fourteen-px">HOME: 0-0 • AWAY: 0-0 • FAVS: 0-0 • DOGS: 0-0</h6>
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper-nc-st">
        <div>
            <img src="{{ asset('img/CFB_Helmets/ncstate.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>WOLFPACK Q4 TENDENCIES</h6>
                </div>

                <!-- G1 Tendencies Data -->
                <div id="nc-st-tendencies-g1-data">
                <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 w rev vs Foe off Dog role </h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 off Home Game</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 off DD Win ( 0-0 Home )</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 Ou off BB W vs F off A</h6>
                    </div>
                </div>

                <!-- G2 Tendencies Data -->
                <div id="nc-st-tendencies-g2-data" style="display: none;">
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6></h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6></h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6></h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6></h6>
                    </div>
                </div>
            </div>
            
            <div style="flex: 0.3;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>2025 RESULTS</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6></h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6></h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6></h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6></h6>
                </div>
            </div>
        </div>
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper-nc-st">
        <div class="outline-tendencies w-100">
            <h6>WOLFPACK ATS RESULTS VS ACC FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>0-0</h6>
            </div>
        </div>
    </div>

    <div class="border-dark-red-light-brown-solid-header-nc-st">
        <h6>WOLFPACK vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-dark-red-light-brown-solid-header-nc-st-between mt-2">
            <div class="border-dark-red-light-brown-solid-header-nc-st-between-white">
            <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>Home</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-dark-red-light-brown-solid-header-nc-st-between-white">
            <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>Away</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>A Fav</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6> Off Loss</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-nc-st-between-white-inside">
                    <h6>Non Conf </h6>
                    <h6>0-0</h6>
                </div>
            </div>
        </div>
    </div>
</div>
