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
        color: #A71C20;
        font-weight: 800;
    }

    .border-light-red-light-blue-outline-header-indiana small { 
        /* font-size: 80% !important; */
        color: #A71C20;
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
        background-color: #EEEDEB;;
        border-bottom: 1px solid #083050;
        color: black;
    }
    .light-red-light-blue-table-indiana table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #A71C20;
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
        background-color: #A71C20;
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
        color: #A71C20;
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
            <h6>RUSH: 160</h6>
            <h6>OYPR: 4.2</h6>
            <h6>PASS: 255</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">INDIANA HOOSIERS</h6>
            <small class="team_rank">2025 Wins 5.5  •  BIG 10  •  Rank </small>
        </div>

        <div>
            <h6>RUSH: 76</h6>
            <h6>DYPR: 2.6</h6>
            <h6>PASS: 180</h6>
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
            
  
                                                <tr style="background-color: #A71C20;color: white;">
                                                    <td class="first-column"></td> 
                                                    <td style="color: white !important;">DATE</td>
                                                    
                                                    <td colspan="2" style="color: white !important;">ATS SERIES</td>                
                                                    <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
                                                </tr>
                                             
                                          
                  

            
            <tr>
                <td class="first-column">OLD DOMINI</td>
                <td class="categories-border-right">08/30</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">KENNESAW S</td>
                <td class="categories-border-right">09/06</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">INDIANA ST</td>
                <td class="categories-border-right">09/13</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">ILLINOIS •</td>
                <td class="categories-border-right">09/20</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Iowa •</td>
                <td class="categories-border-right">09/27</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">10/04</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Oregon •</td>
                <td class="categories-border-right">10/11</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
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
            </tr>
     <tr>
                <td class="first-column">MICHIGAN ST</td>
                <td class="categories-border-right">10/18</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">UCLA •</td>
                <td class="categories-border-right">10/25</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Maryland •</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Penn St •</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">WISCONSIN •</td>
                <td class="categories-border-right">11/15</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">11/22</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Purdue •</td>
                <td class="categories-border-right">11/29</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>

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


<!--### light-red-light-blue TABLE SOLID COLOR-->
<div class="light-red-light-blue-solid-table">
    <div class="border-light-red-light-blue-solid-header-indiana">
        <h6 class="fourteen-px">HOOSIERS Q1 • ATS RESULTS GAMES 1-3 • 2022</h6>
        <h6 class="fourteen-px">HOME: 0-0 • AWAY: 0-0 • FAVS: 0-0 • DOGS: 0-0</h6>
    </div>

    <div class="tendencies-light-red-light-blue-wrapper-indiana">
        <div>
            <img src="{{ asset('img/CFB_Helmets/indiana.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>HOOSIERS Q4 TENDENCIES</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 vs Foes off Home</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 Home Games ( 0-0 L6 )</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                       <h6>0-0 Ou vs Foes off $ATS W</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 Ou A vs Foe off Away</h6>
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

    <div class="tendencies-light-red-light-blue-wrapper-indiana">
        <div class="outline-tendencies w-100">
            <h6>HOOSIERS ATS RESULTS VS BIG 10 FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-light-red-light-blue-wrapper-table-between">
        <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>0-0</h6>
            </div>
        </div>
    </div>

    <div class="border-light-red-light-blue-solid-header-indiana">
        <h6>HOOSIERS vs CFB PLAYOFF TEAMS 2014</h6>
        
        <div class="border-light-red-light-blue-solid-header-indiana-between mt-2">
            <div class="border-light-red-light-blue-solid-header-indiana-between-white">
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Home</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
          
            <div class="vr-custom-for-table"></div>
            <div class="border-light-red-light-blue-solid-header-indiana-between-white">
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Away</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>A&nbsp;Fav</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
            <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-indiana-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>0-0</h6>
                </div>
            </div>
        </div>

        
    </div>
</div>
