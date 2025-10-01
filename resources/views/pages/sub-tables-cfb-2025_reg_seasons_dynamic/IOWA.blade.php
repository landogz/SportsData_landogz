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

    .border-dark-red-light-brown-outline-header-iowa {
        display: flex;
        justify-content: space-between;
        border: 1px solid #030919;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-dark-red-light-brown-outline-header-iowa h6 { 
        font-size: 10px;
        color: #030919;
        font-weight: 800;
    }

    .border-dark-red-light-brown-outline-header-iowa small { 
        /* font-size: 80% !important; */
        color: #030919;
    }

    .dark-red-light-brown-table-iowa th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .dark-red-light-brown-table-iowa table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }
    .dark-red-light-brown-table-iowa thead tr { 
        background-color: #030919;
        border-bottom: 1px solid #000;
        color: white;
    }

    .dark-red-light-brown-table-iowa table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #FCD202;
        border-bottom: 1px solid #AFBFCE;
        color: black;
    }

    .dark-red-light-brown-table-iowa table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .dark-red-light-brown-table-iowa table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-dark-red-light-brown-solid-header-iowa { 
        background-color: #030919;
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

    .tendencies-dark-red-light-brown-wrapper-iowa {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-dark-red-light-brown-wrapper-iowa .outline-tendencies {
        background-color: transparent;
        border: 2px solid #030919;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-dark-red-light-brown-wrapper-iowa .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #030919;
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

    .border-dark-red-light-brown-solid-header-iowa-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-dark-red-light-brown-solid-header-iowa-between div {
        padding-inline: 5px;
    } 


    .border-dark-red-light-brown-solid-header-iowa-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-dark-red-light-brown-solid-header-iowa-between-white-inside h6 { 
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
<div class="dark-red-light-brown-table-iowa">
    <div class="border-dark-red-light-brown-outline-header-iowa">
        <div>
            <h6>RUSH: 166</h6>
            <h6>OYPR: 4.2</h6>
            <h6>PASS: 159</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">IOWA HAWKEYES</h6>
            <small class="team_rank">2025 Wins 8.5  •  BIG 10  •  Rank #19</small>
        </div>

        <div>
            <h6>RUSH: 65</h6>
            <h6>DYPR: 2.3</h6>
            <h6>PASS: 114</h6>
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
            
            <tr>
                <td class="first-column">ALBANY</td>
                <td class="categories-border-right">08/30</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>34-7</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td></td>
            </tr>
  
  <tr>
             <td class="first-column">@ Iowa St</td>
             <td class="categories-border-right">09/06</td>
             @auth
             <td class="categories-border-right" style="text-align: center !important;">L</td>
             <td>13-16</td>
             <td style="text-align: center;">3</td>
             <td class="categories-border-right">RDT</td>
             @else
             <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             <td style="text-align: center;">3</td>
             <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             @endauth
             @auth
             <td>43 Und</td>
             @else
             <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             @endauth
         </tr>
  
  <tr>
             <td class="first-column">U MASS</td>
             <td class="categories-border-right">09/13</td>
             @auth
             <td class="categories-border-right" style="text-align: center !important;">W</td>
             <td>47-7</td>
             <td style="text-align: center;">-35</td>
             <td class="categories-border-right">HFW</td>
             @else
             <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             <td style="text-align: center;">-35</td>
             <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             @endauth
             @auth
             <td>45 OVR</td>
             @else
             <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             @endauth
         </tr>
         
  
     <tr>
                <td class="first-column">@ Rutgers •</td>
                <td class="categories-border-right">09/20</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-28</td>
                <td style="text-align: center;">-1</td>
                <td class="categories-border-right">RFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">-1</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>45 OVR</td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
            </tr>
             
     <tr>
                <td class="first-column">INDIANA •</td>
                <td class="categories-border-right">09/27</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
        <tr style="background-color: #030919;color:white;">
                <td class="first-column">SITE/ FOE </td>
                <td style="color: white !important;">DATE</td>

                <td colspan="2" style="color: white !important;">ATS SERIES</td>                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>
       
     <tr>
                <td class="first-column">INDIANA •</td>
                <td class="categories-border-right">09/27</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">10/04</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Wisconsin •</td>
                <td class="categories-border-right">10/11</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">PENN ST •</td>
                <td class="categories-border-right">10/18</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">MINNESOTA •</td>
                <td class="categories-border-right">10/25</td>
                <td colspan="3" style="color: black !important;">6-1 L7</td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">OREGON •</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">5-0 OU Game Ten</td>
            </tr>
     <tr>
                <td class="first-column">@ Usc •</td>
                <td class="categories-border-right">11/15</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">MICH STATE •</td>
                <td class="categories-border-right">11/22</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Nebraska •</td>
                <td class="categories-border-right">11/28</td>
                <td colspan="2" style="color: black !important;">4-1 L5A</td>
                <td colspan="3" style="color: black !important;">7-1 OU Game Twelve</td>
            </tr>
        

        </tbody>
    </table>

    <div class="tendencies-dark-red-light-brown-wrapper-iowa"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">HAWKEYES ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6>10-13</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                <h6>9-11</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                <h6>1-2</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                <h6>7-6</h6>
            </div>
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6>12-5</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;"> A Fav</h6>
                <h6>8-4</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                <h6>4-1</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                <h6>10-4</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6>17-14</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6>4-2</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                <h6>14-9</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                <h6>7-7</h6>
            </div> 
        </div> 
   </div>
</div>

<!--### dark-red-light-brown TABLE SOLID COLOR-->
<div class="dark-red-light-brown-solid-table">
    <div class="border-dark-red-light-brown-solid-header-iowa">
        <h6 class="fourteen-px">HAWKEYES Q2 • ATS RESULTS GAMES 4-6 • 2022</h6>
        <h6 class="fourteen-px">HOME: 2-2 • AWAY: 4-2 • FAVS: 5-1 • DOGS: 1-3</h6>
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper-iowa" style="padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/iowa.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; margin-bottom: 37px;">
                    <h6>HAWKEYES Q2 TENDENCIES</h6>
                </div>

                <!-- G1 Tendencies Data -->
                <div id="iowa-tendencies-g1-data">
                <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                <h6>18-8 off HFW ( 10-3 vs Rvng )</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                    <h6>21-6 vs Foe off DD Home Win</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                    <h6>2-5 off FCS Game</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                        <h6></h6>
                    </div>
                </div>

                <!-- G2 Tendencies Data -->
                <div id="iowa-tendencies-g2-data" style="display: none;">
                    <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                        <h6>7-0 off BB Wins vs Indiana +500</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                        <h6>27-11 vs Foes scored 30 > pts</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                        <h6>1-8 Hm off BI10 Su Away Win</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                        <h6></h6>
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
                    <div id="iowa-g1-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex iowa-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsIowa('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                        </div>
                   
                        
                        <!-- Data Rows for G1 -->
                        <div id="iowa-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="iowa-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;padding: 2px 0px;">
                        <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="iowa-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/trash.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                    
                    <!-- G2 Column -->
                    <div id="iowa-g2-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex iowa-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsIowa('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                        </div>
                        
                        
                        <!-- Data Rows for G2 -->
                        <div id="iowa-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6>&nbsp;</h6>
                        </div>
                        
                        <div id="iowa-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px; display: none;">
                            <h6>&nbsp;</h6>
                        </div>
                        
                        <div id="iowa-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6>&nbsp;</h6>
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

    <div class="tendencies-dark-red-light-brown-wrapper-iowa">
        <div class="outline-tendencies w-100">
            <h6>HAWKEYES ATS RESULTS VS BIG 10 FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>7-5</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>7-4</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>0-1</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>5-2</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>9-6</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>4-3</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>5-4</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>3-2</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>7-3</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>2-10</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>9-1</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>3-4</h6>
            </div>
        </div>
    </div>

    <div class="border-dark-red-light-brown-solid-header-iowa">
        <h6>HAWKEYES vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-dark-red-light-brown-solid-header-iowa-between mt-2">
            <div class="border-dark-red-light-brown-solid-header-iowa-between-white">
            <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>Home</h6>
                    <h6>9-13</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>9-11</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>H Dogs</h6>
                    <h6>1-2</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>5-3</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-dark-red-light-brown-solid-header-iowa-between-white">
            <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>Away</h6>
                    <h6>11-5</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>7-4</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>A Dogs</h6>
                    <h6>4-1</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>16-14</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6> Off Loss</h6>
                    <h6>3-2</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>13-9</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>Non Conf </h6>
                    <h6>6-7</h6>
                </div>
            </div>
        </div>
    </div>
    <!-- Added by Ian -->
    <div class="tendencies-dark-red-light-brown-wrapper">
@if(!empty($data) && !empty($data['team']))

        <div>
            <h2>{{ $data['team'] }} Weather</h2>

            <p class="forecast-text">
                Short Forecast: {{ $data['shortForecast'] ?? '' }}
                @if(!empty($data['weatherIcon']))
                    <img src="{{ asset($data['weatherIcon']) }}" 
                         alt="Weather Icon" 
                         class="forecast-icon">
                @endif
            </p>

            <p>Temp: {{ $data['temperature'] ?? '' }}</p>
            <p>Chance of Rain: {{ $data['chanceofrain'] ?? '' }}</p>
            <p>Wind Speed: {{ $data['windSpeed'] ?? '' }}</p>
            <p>Wind Direction: {{ $data['windDirection'] ?? '' }}</p>
            <p>Detailed Forecast: {{ $data['detailedForecast'] ?? '' }}</p>

        </div>
  
    @else
   
            <!-- <h2>NO Weather</h2> -->
     
@endif
  </div>
     <!-- End Added -->
</div>

<script>
function toggleColumnsIowa(selectedColumn) {
    const g1Data = document.getElementById('iowa-g1-data');
    const g1Data2 = document.getElementById('iowa-g1-data-2');
    const g1Data3 = document.getElementById('iowa-g1-data-3');
    const g2Data = document.getElementById('iowa-g2-data');
    const g2Data2 = document.getElementById('iowa-g2-data-2');
    const g2Data3 = document.getElementById('iowa-g2-data-3');


    // Tendencies data
    const tendenciesG1Data = document.getElementById('iowa-tendencies-g1-data');
    const tendenciesG2Data = document.getElementById('iowa-tendencies-g2-data');
    
    if (selectedColumn === 'g1') {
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
document.addEventListener('DOMContentLoaded', function() { toggleColumnsIowa('g2'); });
</script>
