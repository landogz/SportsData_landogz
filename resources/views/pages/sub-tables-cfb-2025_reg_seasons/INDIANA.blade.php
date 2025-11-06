<style>
    /* RVNG Overlay Styles */
    .light-red-light-blue-table-indiana {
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

    .light-red-light-blue-table-indiana.loaded .rvng-overlay {
        opacity: 1;
    }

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
    .border-light-red-light-blue-outline-header-indiana { 
        display: flex;
        justify-content: space-between;
        border: 1px solid black;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-light-red-light-blue-outline-header-indiana h6 { 
        font-size: 10px;
        color: #990000;
        font-weight: 800;
    }

    .border-light-red-light-blue-outline-header-indiana small { 
        /* font-size: 80% !important; */
        color: #990000;
    }

    .light-red-light-blue-table-indiana th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .light-red-light-blue-table-indiana table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .light-red-light-blue-table-indiana thead tr { 
        background-color: #EEEDEB;
        border-bottom: 1px solid #083050;
        color: black;
    }
    .light-red-light-blue-table-indiana table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #990000;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .light-red-light-blue-table-indiana table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .light-red-light-blue-table-indiana table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-light-red-light-blue-solid-header-indiana { 
        background-color: #990000;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .light-red-light-blue-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-light-red-light-blue-wrapper-indiana {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-light-red-light-blue-wrapper-indiana .outline-tendencies {
        background-color: transparent;
        border: 2px solid black;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-light-red-light-blue-wrapper-indiana .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #990000;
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

    .tendecies-light-red-light-blue-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }


    .tendecies-light-red-light-blue-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-light-red-light-blue-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-light-red-light-blue-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-light-red-light-blue-solid-header-indiana-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-light-red-light-blue-solid-header-indiana-between div {
        padding-inline: 5px;
    } 

 

    .border-light-red-light-blue-solid-header-indiana-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-light-red-light-blue-solid-header-indiana-between-white-inside h6 { 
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

<!--light-red-light-blue TABLE OUTLINE COLOR-->
<div class="light-red-light-blue-table-indiana">
    <div class="border-light-red-light-blue-outline-header-indiana">
        <div>
            <h6>RUSH: 230</h6>
            <h6>OYPR: 5.2</h6>
            <h6>PASS: 238</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">INDIANA HOOSIERS</h6>
            <small class="team_rank">2025 Wins 8.5  •  BIG 10  •  Rank #26</small>
        </div>

        <div>
            <h6>RUSH: 96</h6>
            <h6>DYPR: 3.5</h6>
            <h6>PASS: 163</h6>
        </div>
    </div>

    <table class="table_ou" id="indianatable">
        <thead>
            <tr>
                <th>SITE/FOE</th>
                <th>DATE</th>
                <th>SU</th>
                <th>PF-PA</th>
                <th>LINE</th>
                <th>ROLE</th>
                <th style="text-align: center !important;">OU</th>
                <th class="first-column" style="padding-inline: 0px !important;text-align: center !important;">RVNG</th>

            </tr>
        </thead>

        <tbody>
        <tr>
                <td class="first-column">OLD DOMINION</td>
                <td class="categories-border-right">08/30</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>27-14</td>
                <td style="text-align: center;">&nbsp;&nbsp;-23'</td>
                <td class="categories-border-right">HFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-23'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">53'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Z</td>
                                                </tr>
   
   <tr>
              <td class="first-column">KENNESAW ST</td>
                <td class="categories-border-right">09/06</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>56-9</td>
              <td style="text-align: center;">&nbsp;&nbsp;-35'</td>
              <td class="categories-border-right">HFL</td>
              @else
              <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td style="text-align: center;">&nbsp;&nbsp;-35'</td>
              <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">51</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
   
   <tr>
              <td class="first-column">ZINDIANA ST</td>
              <td class="categories-border-right">09/12</td>
                @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>73-0</td>
                <td style="text-align: center;">&nbsp;&nbsp;</td>
                <td class="categories-border-right"></td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;"></span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;"></span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N4</td>
          </tr>
   
   <tr>
              <td class="first-column">ILLINOIS •</td>
              <td class="categories-border-right">09/20</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>63-10</td>
              <td style="text-align: center;">&nbsp;&nbsp;-7</td>
              <td class="categories-border-right">HFW</td>
              @else
              <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td style="text-align: center;">&nbsp;&nbsp;-7</td>
              <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">51'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Y1</td>
          </tr>
   
   <tr>
              <td class="first-column">@ Iowa •</td>
              <td class="categories-border-right">09/27</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>20-15</td>
              <td style="text-align: center;">&nbsp;&nbsp;-8'</td>
              <td class="categories-border-right">RFL</td>
              @else
              <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td style="text-align: center;">&nbsp;&nbsp;-8'</td>
              <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">47'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Z</td>
          </tr>
   
   <tr>
              <td class="first-column">IDLE</td>
              <td class="categories-border-right">10/04</td>
              <td colspan="2" style="color: black !important;"></td>
              <td colspan="3" style="color: black !important;"></td>
              <td class="first-column" style="text-align: center !important;"></td>
          </tr>
   
   <tr>
              <td class="first-column">@ Oregon •</td>
              <td class="categories-border-right">10/11</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>30-20</td>
              <td style="text-align: center;">&nbsp;&nbsp;&nbsp;8</td>
              <td class="categories-border-right">ADW</td>
              @else
              <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td style="text-align: center;">&nbsp;&nbsp;&nbsp;8</td>
              <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">51</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
   
   
            
            <!-- START AUTOMATION -->
            @foreach ($teamStats as $stat)
              <tr>
                <td class="first-column">{{  $stat->team_name }} </td>
                <td class="categories-border-right">{{ \Carbon\Carbon::parse($stat->created_at ?? $stat->created_at)->format('m/d') }}</td>
           <!--  MODIFIED FOR IDLE -->
                @if(Auth::check())
    
                    <td class="categories-border-right" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
                    <td>{{ $stat->points_summary }}</td>
                    <td style="text-align: center; white-space: pre;">{{ ($stat->game_line < 0) ? '  ' : '   ' }}{{ $stat->game_line }}</td>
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
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">{{ explode(' ', $stat->over_under_result ?? '')[0] ?? '' }}</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">
                            {{ 
                                $text = explode(' ', $stat->over_under_result ?? '')[1] ?? '',
                                ($text) ? (strtolower($text) === 'ovr' ? 'OVR' : (strtolower($text) === 'und' ? 'Und' : $text)) : ''
                            }}
                        </span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </td>
                @endauth

                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $stat->rvng }}</td>
            </tr>
            @endforeach
             <!-- END AUTOMATION -->

        <tr style="background-color: #990000;color:white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
     
            

       <!-- START AUTOMATION -->
    @forelse($games as $game)
        <tr>
                <td class="first-column">{{ $game->team_name }} </td>
                <td class="categories-border-right">  {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                    <td colspan="2" style="color: black !important;">{{ $game->ats_series }}</td>
                <td colspan="3" style="color: black !important;">{{ $game->game_no_mrt }}</td>
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $game->rvng }}</td>
            </tr>
                   @empty
        
        @endforelse

<!--         
     <tr>
                <td class="first-column">MICHIGAN ST •</td>
                <td class="categories-border-right">10/18</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">4-0 Ou Game 7</td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr>
     <tr>
                <td class="first-column">UCLA •</td>
                <td class="categories-border-right">10/25</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr>
     <tr>
                <td class="first-column">@ Maryland •</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr>
     <tr>
                <td class="first-column">@ Penn St •</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y3</td>
            </tr>
     <tr>
                <td class="first-column">WISCONSIN •</td>
                <td class="categories-border-right">11/15</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N2</td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">11/22</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Purdue •</td>
                <td class="categories-border-right">11/28</td>
                <td colspan="2" style="color: black !important;">7-0L7 Ou at Purdue</td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr> -->

        </tbody>
    </table>

    <div class="tendencies-light-red-light-blue-wrapper-indiana"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">HOOSIERS ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-light-red-light-blue-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                @auth
                <h6>14-9</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                @auth
                <h6>9-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                @auth
                    @auth
                    <h6>5-3</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                @auth
                <h6>0-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth 
            </div>
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                @auth
                <h6>8-8</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>    
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Fav</h6>
                @auth
                <h6>3-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                @auth
                <h6>5-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                @auth
                <h6>4-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                @auth
                <h6>13-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                @auth
                <h6>7-8</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                @auth
                <h6>11-9</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                @auth
                <h6>10-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
        </div> 
   </div>
</div>


<!--### light-red-light-blue TABLE SOLID COLOR-->
<div class="light-red-light-blue-solid-table">
    <div class="border-light-red-light-blue-solid-header-indiana">
        <h6 class="fourteen-px">HOOSIERS Q3 • ATS RESULTS GAMES 7-9 • 2022</h6>
        @auth
        <h6 class="fourteen-px">HOME: 4-2 • AWAY: 2-1 • FAVS: 3-0 • DOGS: 3-3</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-light-red-light-blue-wrapper-indiana"style="    padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/indiana.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        @php
            // Normalize tendencies data structure
            $tendenciesData = isset($tendencies['data']) ? $tendencies['data'] : $tendencies;
            $defaultGtendy = isset($tendencies['gtendy']) ? strtolower($tendencies['gtendy']) : 'g1';
        @endphp
        @auth
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 1;">

            <table cellspacing="0" cellpadding="6">
                <thead>
                    <tr>
                        <th colspan="1" width="100%" style="padding-bottom: 0px;margin-bottom: 0px;">
                            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;    margin-bottom: 0px;" onclick="toggleColumnsindiana('g3')">
                            <h6>HOOSIERS Q3 TENDENCIES</h6>
                            </div>
                        </th>
                        <th colspan="2"  style="padding-bottom: 0px;margin-bottom: 0px;">
                            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;    margin-bottom: 0px;">
                            <h6>2025 RESULTS</h6>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                        <th>
                            <div class="tendecies-score-data-flex indiana-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsindiana('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                            </div>
                        </th>
                        <th>
                            <div class="tendecies-score-data-flex indiana-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsindiana('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody >
                        <tr>
                            <td width="100%" style="position: relative; padding: 4px 0;">
                            <div class="tendency-bracket-wrapper">
                                @if(!empty($tendenciesData) && isset($tendenciesData['g1'][0]['active']) && $tendenciesData['g1'][0]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g1" data-row="1">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g1-description-1" style="margin-top: 0px;">{{ $tendenciesData['g1'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="1">
                                    <h6 id="indiana-g1-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][0]['description'])) ? $tendenciesData['g1'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][0]['active']) && $tendenciesData['g2'][0]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="1">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g2-description-1" style="margin-top: 0px;">{{ $tendenciesData['g2'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="1">
                                    <h6 id="indiana-g2-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][0]['description'])) ? $tendenciesData['g2'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][0]['active']) && $tendenciesData['g3'][0]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="1">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g3-description-1" style="margin-top: 0px;">{{ $tendenciesData['g3'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="1">
                                    <h6 id="indiana-g3-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][0]['description'])) ? $tendenciesData['g3'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="indiana-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][0]['image_url']) && !empty($tendenciesData['g1'][0]['image_url'])) ? $tendenciesData['g1'][0]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right" ></h6>
                            </div>
                            <div id="indiana-g3-data" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][0]['image_url']) && !empty($tendenciesData['g3'][0]['image_url'])) ? $tendenciesData['g3'][0]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right" ></h6>
                            </div>
                            </td>
                            <td>
                                <div id="indiana-g2-data" class="tendecies-score-data-flex" style="justify-content: center;">
                                    <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][0]['image_url']) && !empty($tendenciesData['g2'][0]['image_url'])) ? $tendenciesData['g2'][0]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td width="100%" style="position: relative; padding: 4px 0;">
                            <div class="tendency-bracket-wrapper">
                                @if(!empty($tendenciesData) && isset($tendenciesData['g1'][1]['active']) && $tendenciesData['g1'][1]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g1" data-row="2">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g1-description-2" style="margin-top: 0px;">{{ $tendenciesData['g1'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="2">
                                    <h6 id="indiana-g1-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][1]['description'])) ? $tendenciesData['g1'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][1]['active']) && $tendenciesData['g2'][1]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="2">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g2-description-2" style="margin-top: 0px;">{{ $tendenciesData['g2'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="2">
                                    <h6 id="indiana-g2-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][1]['description'])) ? $tendenciesData['g2'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][1]['active']) && $tendenciesData['g3'][1]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="2">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g3-description-2" style="margin-top: 0px;">{{ $tendenciesData['g3'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="2">
                                    <h6 id="indiana-g3-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][1]['description'])) ? $tendenciesData['g3'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="indiana-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][1]['image_url']) && !empty($tendenciesData['g1'][1]['image_url'])) ? $tendenciesData['g1'][1]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            <div id="indiana-g3-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][1]['image_url']) && !empty($tendenciesData['g3'][1]['image_url'])) ? $tendenciesData['g3'][1]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            </td>
                            <td>
                                <div id="indiana-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                                    <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][1]['image_url']) && !empty($tendenciesData['g2'][1]['image_url'])) ? $tendenciesData['g2'][1]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td width="100%" style="position: relative; padding: 4px 0;">
                            <div class="tendency-bracket-wrapper">
                                @if(!empty($tendenciesData) && isset($tendenciesData['g1'][2]['active']) && $tendenciesData['g1'][2]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g1" data-row="3">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g1-description-3" style="margin-top: 0px;">{{ $tendenciesData['g1'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="3">
                                    <h6 id="indiana-g1-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][2]['description'])) ? $tendenciesData['g1'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][2]['active']) && $tendenciesData['g2'][2]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="3">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g2-description-3" style="margin-top: 0px;">{{ $tendenciesData['g2'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="3">
                                    <h6 id="indiana-g2-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][2]['description'])) ? $tendenciesData['g2'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][2]['active']) && $tendenciesData['g3'][2]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="3">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="indiana-g3-description-3" style="margin-top: 0px;">{{ $tendenciesData['g3'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="3">
                                    <h6 id="indiana-g3-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][2]['description'])) ? $tendenciesData['g3'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="indiana-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][2]['image_url']) && !empty($tendenciesData['g1'][2]['image_url'])) ? $tendenciesData['g1'][2]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            <div id="indiana-g3-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][2]['image_url']) && !empty($tendenciesData['g3'][2]['image_url'])) ? $tendenciesData['g3'][2]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            </td>
                            <td>                                
                                <div id="indiana-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                                    <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][2]['image_url']) && !empty($tendenciesData['g2'][2]['image_url'])) ? $tendenciesData['g2'][2]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                                </div>
                            </td>
                        </tr>
                </tbody>


                </table>


            </div>
         
        </div>
        @else
        <div class="locked-content" style="cursor: pointer; width: 100%;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px;">🔒</span>
                    <span>Login Required</span>
                </h6>
            </div>

            <!-- Data Rows -->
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

    <div class="tendencies-light-red-light-blue-wrapper-indiana">
        <div class="outline-tendencies w-100">
            <h6>HOOSIERS ATS RESULTS VS BIG 10 FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-light-red-light-blue-wrapper-table-between">
        <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Home</h6>
                @auth
                <h6>10-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H Fav</h6>
                @auth
                <h6>6-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H Dog</h6>
                @auth
                <h6>4-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                @auth
                    @auth
                    <h6>0-1</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Away</h6>
                @auth
                <h6>8-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>A Fav</h6>
                @auth
                <h6>3-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>A Dog</h6>
                @auth
                <h6>5-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                @auth
                <h6>4-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                @auth
                <h6>7-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                @auth
                <h6>7-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                @auth
                <h6>6-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                @auth
                    @auth
                    <h6>2-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-light-red-light-blue-solid-header-indiana">
        <h6>HOOSIERS vs CFB PLAYOFF TEAMS 2014</h6>
        
        <div class="border-light-red-light-blue-solid-header-indiana-between mt-2">
            <div class="border-light-red-light-blue-solid-header-indiana-between-white">
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Home</h6>
                    @auth
                    @auth
                    <h6>5-4</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>H Fav</h6>
                    @auth
                    <h6>1-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>H Dog</h6>
                    @auth
                    @auth
                    <h6>4-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>H vRvg</h6>
                    @auth
                    <h6>0-1</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
            </div>
          
            <div class="vr-custom-for-table"></div>
            <div class="border-light-red-light-blue-solid-header-indiana-between-white">
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Away</h6>
                    @auth
                    @auth
                    <h6>2-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>A&nbsp;Fav</h6>
                    @auth
                    <h6>0-0</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>A Dog</h6>
                    @auth
                    @auth
                    <h6>2-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>AwRvg</h6>
                    @auth
                    <h6>1-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
            <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Off Win</h6>
                    @auth
                    @auth
                    <h6>4-3</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Off Loss</h6>
                    @auth
                    @auth
                    <h6>2-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>vs Conf</h6>
                    @auth
                    <h6>7-5</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Vs NConf</h6>
                    @auth
                    @auth
                    <h6>0-1</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
            </div>
        </div>

        
    </div>
</div>

<script>
function toggleColumnsindiana(selectedColumn) {
    const groups = ['g1', 'g2', 'g3'];
    const selected = selectedColumn;
    
    groups.forEach(group => {
        const isActive = group === selected;
        // Toggle data elements (flex/none)
        for (let i = 1; i <= 3; i++) {
            const dataEl = document.getElementById(`indiana-${group}-data${i > 1 ? '-' + i : ''}`);
            if (dataEl) dataEl.style.display = isActive ? 'flex' : 'none';
        }
        // Toggle description elements (block/none)
        for (let i = 1; i <= 3; i++) {
            const descEl = document.getElementById(`indiana-${group}-description-${i}`);
            if (descEl) {
                descEl.style.display = isActive ? 'block' : 'none';
            }
        }
        // Toggle bracket lines - show only for active group (scoped to INDIANA section only)
        const indianaDesc = document.getElementById('indiana-g1-description-1');
        let indianaContainer = indianaDesc;
        while (indianaContainer && (!indianaContainer.className || !indianaContainer.className.includes('tendencies') || !indianaContainer.className.includes('wrapper'))) {
            indianaContainer = indianaContainer.parentElement;
        }
        if (indianaContainer) {
            const bracketLines = indianaContainer.querySelectorAll(`.tendency-bracket-line[data-group="${group}"]`);
            bracketLines.forEach(bracketLine => {
                if (isActive) {
                    bracketLine.classList.add('active');
                } else {
                    bracketLine.classList.remove('active');
                }
            });
            // Toggle text without brackets - show only for active group (scoped to INDIANA section only)
            const textNoBrackets = indianaContainer.querySelectorAll(`.tendency-text-no-bracket[data-group="${group}"]`);
            textNoBrackets.forEach(textEl => {
                textEl.style.display = isActive ? 'block' : 'none';
            });
        }
    });
}

// Initialize with default Gtendy
document.addEventListener('DOMContentLoaded', function() {
    // Only call toggleColumnsindiana if user is logged in and elements exist
    @auth
    toggleColumnsindiana('{{ $defaultGtendy }}');
    @endauth
});

// RVNG Overlay functionality
document.addEventListener('DOMContentLoaded', function() {
    // Only show overlay if user is not authenticated
    @if(!auth()->check())
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id indianatable
        const table = document.querySelector('#indianatable');
        if (table) {
            // Find first and last RVNG cells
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
                const containerRect = document.querySelector('.light-red-light-blue-table-indiana').getBoundingClientRect();
                
                // Calculate position and size
                const top = firstRect.top - containerRect.top;
                const left = firstRect.left - containerRect.left;
                const width = firstRect.width;
                const height = lastRect.bottom - firstRect.top;
                
                // Set overlay position and size
                overlay.style.position = 'absolute';
                overlay.style.top = top + 'px';
                overlay.style.left = left + 'px';
                overlay.style.width = width + 'px';
                overlay.style.height = height + 'px';
                
                // Add overlay to container
                document.querySelector('.light-red-light-blue-table-indiana').appendChild(overlay);
                
                // Show overlay after a short delay
                setTimeout(() => {
                    document.querySelector('.light-red-light-blue-table-indiana').classList.add('loaded');
                }, 100);
            }
        }
    });
    @endif
});
</script>
