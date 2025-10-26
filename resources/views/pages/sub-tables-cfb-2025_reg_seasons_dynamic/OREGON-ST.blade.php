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
    .border-light-gold-red-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid black;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-light-gold-red-outline-header h6 { 
        font-size: 10px;
        color: #F15D22;
        font-weight: 800;
    }

    .border-light-gold-red-outline-header small { 
        /* font-size: 80% !important; */
        color: #F15D22;
    }

    .light-gold-red-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .light-gold-red-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .light-gold-red-table thead tr { 
        background-color: black;
        border-bottom: 1px solid #000;
        color: white;
    }
    .light-gold-red-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #F15D22;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .light-gold-red-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .light-gold-red-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-light-gold-red-solid-header { 
        background-color: #F15D22;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .light-gold-red-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-light-gold-red-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-light-gold-red-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid black;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-light-gold-red-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #F15D22;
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

    .tendecies-light-gold-red-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

   

    .tendecies-light-gold-red-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-light-gold-red-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-light-gold-red-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-light-gold-red-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-light-gold-red-solid-header-between div {
        padding-inline: 5px;
    } 

    

    .border-light-gold-red-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-light-gold-red-solid-header-between-white-inside h6 { 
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

<!--light-gold-red TABLE OUTLINE COLOR-->
<div class="light-gold-red-table">
    <div class="border-light-gold-red-outline-header">
        <div>
            <h6>RUSH: 0</h6>
            <h6>OYPR: 0</h6>
            <h6>PASS: 0</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">OREGON ST BEAVERS</h6>
            <small class="team_rank">PAC 12 • CFP RANK #19</small>
        </div>

        <div>
            <h6>RUSH: 0</h6>
            <h6>DYPR: 0</h6>
            <h6>PASS: 0</h6>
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
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">N1</td>
            </tr>
            @endforeach
             <!-- END AUTOMATION -->
              <tr style="background-color: #F15D22;color:white;">
                <td class="first-column"></td>
                <td style="color:white !important;">DATE</td>
                <td colspan="3" style="color:white !important;">ATS SERIES</td>                
                <td colspan="3" style="color:white !important;">GAME NO. MRT</td>
            </tr>
          
        <!-- START AUTOMATION -->
    @forelse($games as $game)
        <tr>
                <td class="first-column">{{ $game->team_name }} •</td>
                <td class="categories-border-right">  {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                  <td colspan="2" style="color: black !important;">{{ $game->ats_series }}</td>
                <td colspan="3" style="color: black !important;">{{ $game->game_no_mrt }}</td>
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">N1</td>
            </tr>
                   @empty
        
        @endforelse
   <!-- END AUTOMATION -->

            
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
     <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>

        </tbody>
    </table>

    <div class="tendencies-light-gold-red-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">JONATHAN SMITH ATS RESULTS 2021</h6>
        </div>
    </div>
    <div class="tendecies-light-gold-red-wrapper-table-between">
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
                <h6 style="margin-top:0px;">A Dog</h6>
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

<!--### light-gold-red TABLE SOLID COLOR-->
<div class="light-gold-red-solid-table">
    <div class="border-light-gold-red-solid-header">
        <h6 class="fourteen-px">BEAVERS Q2 • ATS RESULTS GAMES 0-0  • 2021</h6>
        <h6 class="fourteen-px">HOME: 0-0 • AWAY: 0-0 • FAVS: 0-0 • DOGS: 0-0</h6>
    </div>

    <div class="tendencies-light-gold-red-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/oregonst.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>BEAVERS Q2 TENDENCIES</h6>
                </div>

                <!-- G1 Tendencies Data -->
                <div id="oregon-st-tendencies-g1-data">
                <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 off BB Losses</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 off P12 vs Foe off DD W</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 oU Bowls</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 oU vs Foe Scored 35 ></h6>
                    </div>
                </div>

                <!-- G2 Tendencies Data -->
                <div id="oregon-st-tendencies-g2-data" style="display: none;">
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

    <div class="tendencies-light-gold-red-wrapper">
        <div class="outline-tendencies w-100">
            <h6>BEAVERS ATS RESULTS VS PAC12 FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-light-gold-red-wrapper-table-between">
        <div class="tendecies-light-gold-red-wrapper-table-between-border">
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-light-gold-red-wrapper-table-between-border">
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>0-0</h6>
            </div>
        </div>
    </div>

    <div class="border-light-gold-red-solid-header">
        <h6>BEAVERS vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-light-gold-red-solid-header-between mt-2">
            <div class="border-light-gold-red-solid-header-between-white">
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-light-gold-red-solid-header-between-white">
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>A Fav</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>DD RF</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Non Conf</h6>
                    <h6>0-0</h6>
                </div>
            </div>
        </div>
    </div>
</div>
