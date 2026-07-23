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

    .border-dark-red-light-brown-outline-header {
        display: flex;
        justify-content: space-between;
        border: 1px solid #891829;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-dark-red-light-brown-outline-header h6 { 
        font-size: 10px;
        color: #891829;
        font-weight: 800;
    }

    .border-dark-red-light-brown-outline-header small { 
        /* font-size: 80% !important; */
    }

    .dark-red-light-brown-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .dark-red-light-brown-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }
    .dark-red-light-brown-table thead tr { 
        background-color: #891829;
        border-bottom: 1px solid #000;
        color: #fff;
    }

    .dark-red-light-brown-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #C09C6B;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .dark-red-light-brown-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .dark-red-light-brown-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-dark-red-light-brown-solid-header { 
        background-color: #891829;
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

    .tendencies-dark-red-light-brown-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-dark-red-light-brown-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #891829;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-dark-red-light-brown-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #C09C6B;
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

    .border-dark-red-light-brown-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-dark-red-light-brown-solid-header-between div {
        padding-inline: 5px;
    } 


    .border-dark-red-light-brown-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-dark-red-light-brown-solid-header-between-white-inside h6 { 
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
<div class="dark-red-light-brown-table">
    <div class="border-dark-red-light-brown-outline-header">
        <div>
            <h6>RUSH: 137</h6>
            <h6>OYPR: 4.6</h6>
            <h6>PASS: 223</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">SAN FRANCISCO 49ERS • NFC WEST</h6>
            <small class="team_rank">2022 • 0-0 | 1st • Win Total: 11.5</small>
        </div>

        <div>
            <h6>RUSH: 83</h6>
            <h6>DYPR: 3.4</h6>
            <h6>PASS: 217</h6>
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
                <th>OU RESULTS</th>

            </tr>
        </thead>

        <tbody>
        <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>
            <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td>&nbsp</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>

        </tbody>
    </table>
</div>

<!--### dark-red-light-brown TABLE SOLID COLOR-->
<div class="dark-red-light-brown-solid-table">
    <div class="border-dark-red-light-brown-solid-header">
        <h6 class="fourteen-px">49ERS Q2 • ATS RESULTS GAMES 0-0  • 2021</h6>
        @auth
        <h6 class="fourteen-px">HOME: 0-0 • AWAY: 0-0 • FAVS: 0-0 • DOGS: 0-0</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper">
        <div>
            <img src="{{ asset('img/helmets/SAN FRANCISCO 49ERS.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        @auth
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>49ERS Q2 TENDENCIES</h6>
                </div>

                <!-- G1 Tendencies Data -->
                <div id="lincoln-riley-tendencies-g1-data">
                <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 vs -500 Foe</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 Home off Loss</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 Home Favorites</h6>
                    </div>

                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6>0-0 Ou vs Non Div ( 0-0 H )</h6>
                    </div>
                </div>

                <!-- G2 Tendencies Data -->
                <div id="lincoln-riley-tendencies-g2-data" style="display: none;">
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

    <div class="tendencies-dark-red-light-brown-wrapper">
        <div class="outline-tendencies w-100">
            <h6>49ERS ATS RESULTS VS ALL FOES SINCE 2022</h6>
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
                <h6>H off Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A off Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>0-0</h6>
            </div>
        </div>
    </div>

    <div class="border-dark-red-light-brown-solid-header">
        <h6>49ERS DIVISION DATA SINCE 2022</h6>
        

        <div class="border-dark-red-light-brown-solid-header-between mt-2">
            <div class="border-dark-red-light-brown-solid-header-between-white">
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-dark-red-light-brown-solid-header-between-white">
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>A Dogs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>A wRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>Before Div</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>After Div</h6>
                    <h6>0-0</h6>
                </div>
            </div>
        </div>
    </div>
</div>
