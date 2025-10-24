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
    .border-orange-violet-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid black;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-orange-violet-outline-header h6 { 
        font-size: 10px;
        color: #E31B23;
        font-weight: 800;
    }

    .border-orange-violet-outline-header small { 
        /* font-size: 80% !important; */
        color: #E31B23;
    }

    .orange-violet-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .orange-violet-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .orange-violet-table thead tr { 
        background-color: #FDB913;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }
    .orange-violet-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #E31B23;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .orange-violet-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .orange-violet-table table tbody tr td {
        font-size:9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-orange-violet-solid-header { 
        background-color: #E31B23;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .orange-violet-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-orange-violet-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-orange-violet-wrapper .outline-tendencies {
        background-color: white;
        border: 1px solid black;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-orange-violet-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #C41230;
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

    .tendecies-orange-violet-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

   

    .tendecies-orange-violet-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-orange-violet-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-orange-violet-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-orange-violet-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-orange-violet-solid-header-between div {
        padding-inline: 5px;
    } 

    

    .border-orange-violet-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-orange-violet-solid-header-between-white-inside h6 { 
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

<!--orange-violet TABLE OUTLINE COLOR-->
<div class="orange-violet-table">
    <div class="border-orange-violet-outline-header">
        <div>
            <h6>RUSH: 0</h6>
            <h6>OYPR: 0</h6>
            <h6>PASS: 0</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">LOUISVILLE CARDINALS</h6>
            <small class="team_rank">ACC • CFP RANK #15</small>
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
        <tr>
                <td class="first-column">vs E Kentucky</td>
                <td class="categories-border-right">08/30</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
            <tr>
                <td class="first-column">vs JAMES MADIS</td>
                <td class="categories-border-right">09/05</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">09/13</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">vs BOWLING GR</td>
                <td class="categories-border-right">09/20</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">@ Pittsburgh •</td>
                <td class="categories-border-right">09/27</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">vs VIRGINIA •</td>
                <td class="categories-border-right">10/04</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">10/11</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">@ Miami Fla •</td>
                <td class="categories-border-right">10/17</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">vs BOSTON COL</td>
                <td class="categories-border-right">10/25</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">@ Va Tech •</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">vs CALIFORNIA</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">vs CLEMSON •</td>
                <td class="categories-border-right">11/14</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">@ Smu •</td>
                <td class="categories-border-right">11/22</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr> <tr>
                <td class="first-column">vs KENTUCKY</td>
                <td class="categories-border-right">11/29</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
        
        </tbody>
    </table>
    <div class="tendencies-orange-violet-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">JEFF BROHM ATS RESULTS 2023</h6>
        </div>
    </div>
    <div class="tendecies-blue-wrapper-table-between">
    <div class="col-sm-4" style="width:25%;">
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
        <div class="col-sm-4"  style="width:25%;">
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
        <div class="col-sm-4"  style="width:50%;">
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
 
<!--### orange-violet TABLE SOLID COLOR-->
<div class="orange-violet-solid-table">
    <div class="border-orange-violet-solid-header">
        <h6 class="fourteen-px">CARDINALS Q2 • ATS RESULTS GAMES 0-0  • 2021</h6>
        <h6 class="fourteen-px">HOME: 0-0 • AWAY: 0-0 • FAVS: 0-0 • DOGS: 0-0 </h6>
    </div>

    <div class="tendencies-orange-violet-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/louisville.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>CARDINALS Q2 TENDENCIES</h6>
                </div>

                <!-- G1 Tendencies Data -->
                <div id="louisville-tendencies-g1-data">
                <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0vs Foe off DD Loss</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 Favs vs Foe off Loss</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 Favs 3 > & < 12 Pts</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 aft Score < 30 Pts</h6>
                    </div>
                </div>

                <!-- G2 Tendencies Data -->
                <div id="louisville-tendencies-g2-data" style="display: none;">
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
            
            @auth
            <div style="flex: 0.3;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;margin-bottom: 5px;">
                    <h6>2025 RESULTS</h6>
                </div>

                <!-- G1 and G2 Columns -->
                <div style="display: flex; gap: 20px;">
                    <!-- G1 Column -->
                    <div id="louisville-g1-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex louisville-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsLouisville('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                        </div>
                   
                        
                        <!-- Data Rows for G1 -->
                        <div id="louisville-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/trash.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="louisville-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px;">
                        <h6><img alt="image" src="img/adds/trash.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="louisville-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                    
                    <!-- G2 Column -->
                    <div id="louisville-g2-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex louisville-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsLouisville('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                        </div>
                        
                        
                        <!-- Data Rows for G2 -->
                        <div id="louisville-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6>&nbsp;</h6>
                        </div>
                        
                        <div id="louisville-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px; display: none;">
                        <h6>&nbsp;</h6>
                        </div>
                        
                        <div id="louisville-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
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

                <!-- G1 and G2 Columns -->
                <div style="display: flex; gap: 20px;">
                    <!-- G1 Column -->
                    <div style="flex: 1;">
                        
                        <!-- Data Rows for G1 -->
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
                </div>
            </div>
            @endauth
        </div>
    </div>

    <div class="tendencies-orange-violet-wrapper">
        <div class="outline-tendencies w-100">
            <h6>CARDINALS ATS RESULTS VS ACC FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-orange-violet-wrapper-table-between">
        <div class="tendecies-orange-violet-wrapper-table-between-border">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-orange-violet-wrapper-table-between-border">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>0-0</h6>
            </div>
        </div>
    </div>

    <div class="border-orange-violet-solid-header">
        <h6>CARDINALS COLLEGE PLAYOFF TOP 16 SINCE 2014</h6>
        

        <div class="border-orange-violet-solid-header-between mt-2">
            <div class="border-orange-violet-solid-header-between-white">
            <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-orange-violet-solid-header-between-white">
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Non Conf</h6>
                    <h6>0-0</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleColumnsLouisville(selectedColumn) {
    const g1Data = document.getElementById('louisville-g1-data');
    const g1Data2 = document.getElementById('louisville-g1-data-2');
    const g1Data3 = document.getElementById('louisville-g1-data-3');
    const g2Data = document.getElementById('louisville-g2-data');
    const g2Data2 = document.getElementById('louisville-g2-data-2');
    const g2Data3 = document.getElementById('louisville-g2-data-3');
    
    if (selectedColumn === 'g1') {
        // Show G1 data, hide G2 data
        g1Data.style.display = 'flex';
        g1Data2.style.display = 'flex';
        g1Data3.style.display = 'flex';
        g2Data.style.display = 'none';
        g2Data2.style.display = 'none';
        g2Data3.style.display = 'none';
    } else if (selectedColumn === 'g2') {
        // Show G2 data, hide G1 data
        g2Data.style.display = 'flex';
        g2Data2.style.display = 'flex';
        g2Data3.style.display = 'flex';
        g1Data.style.display = 'none';
        g1Data2.style.display = 'none';
        g1Data3.style.display = 'none';
    }
}

// Initialize with G1 active by default
document.addEventListener('DOMContentLoaded', function() {
    // Only call toggleColumnsLouisville if user is logged in and elements exist
    @auth
    const g1Data = document.getElementById('louisville-g1-data');
    if (g1Data) {
        toggleColumnsLouisville('g1');
    }
    @endauth
});
</script>
