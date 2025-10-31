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
    .border-light-green-dark-blue-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #37246A;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-light-green-dark-blue-outline-header h6 { 
        font-size: 10px;
        color: #37246A;
        font-weight: 800;
    }

    .border-light-green-dark-blue-outline-header small { 
        font-size: 80% !important;
        color: #37246A;
    }

    .light-green-dark-blue-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .light-green-dark-blue-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .light-green-dark-blue-table thead tr { 
        background-color: #B9A076;
        border-bottom: 1px solid #083050;
        color: #fff;
    }
    .light-green-dark-blue-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #37246A;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .light-green-dark-blue-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .light-green-dark-blue-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-light-green-dark-blue-solid-header { 
        background-color: #B9A076;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .light-green-dark-blue-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-light-green-dark-blue-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-light-green-dark-blue-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #37246A;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-light-green-dark-blue-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #B9A076;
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

    .tendecies-light-green-dark-blue-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    

    .tendecies-light-green-dark-blue-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-light-green-dark-blue-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-light-green-dark-blue-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-light-green-dark-blue-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-light-green-dark-blue-solid-header-between div {
        padding-inline: 5px;
    } 

   

    .border-light-green-dark-blue-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-light-green-dark-blue-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }
</style>

<!--light-green-dark-blue TABLE OUTLINE COLOR-->
<div class="light-green-dark-blue-table">
    <div class="border-light-green-dark-blue-outline-header">
        <div>
            <h6>RUSH: 119</h6>
            <h6>OYPR: 4.8</h6>
            <h6>PASS: 231</h6>
        </div>

        <div class="title_align">
            <h6>WASHINGTON HUSKIES</h6>
            <small>2022 • 0-0 | 2nd • Win Total: 8.5</small>
        </div>

        <div>
            <h6>RUSH: 113</h6>
            <h6>DYPR: 4.4</h6>
            <h6>PASS: 191</h6>
        </div>
    </div>

    <table>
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
            </tr>

        </tbody>
    </table>
    <div class="tendencies-light-green-dark-blue-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">LANE KIFFIN REBELS ATS RESULTS 2021</h6>
        </div>
    </div>
    <div class="tendecies-light-green-dark-blue-wrapper-table-between">
    <div class="col-sm-3" style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Hfavs</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Hdogs</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vs Rvng</h6>
                <h6>0-0</h6>
            </div>
        </div> 
        <div class="col-sm-3"  style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6>0-0</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Afavs</h6>
                <h6>0-0</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Adogs</h6>
                <h6>0-0</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A w/ Rvng</h6>
                <h6>0-0</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-6"  style="width:50%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 style="margin-top:0px;">( 0-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 style="margin-top:0px;">( 0-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                <h6 style="margin-top:0px;">( 0-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                <h6 style="margin-top:0px;">( 0-0 )</h6>
            </div> 
        </div> 
   </div>

</div>

<!--### light-green-dark-blue TABLE SOLID COLOR-->
<div class="light-green-dark-blue-solid-table">
    <div class="border-light-green-dark-blue-solid-header">
        <h6 class="fourteen-px">SEAHWAKS Q2 • ATS RESULTS GAMES 0-0  • 2021</h6>
        @auth
        <h6 class="fourteen-px">HOME: 0-0 • AWAY: 0-0 • FAVS: 0-0 • DOGS: 0-0</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-light-green-dark-blue-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/washington.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        @auth
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>SEAHAWKS Q2 TENDENCIES</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 off Su Loss</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 Dogs vs Foe off Win</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 Dogs vs Foe w/ Rvng</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 Home vs Foe w/ Rvng</h6>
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

    <div class="tendencies-light-green-dark-blue-wrapper">
        <div class="outline-tendencies w-100">
            <h6>SEAHAWKS ATS RESULTS VS ALL FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-light-green-dark-blue-wrapper-table-between">
        <div class="tendecies-light-green-dark-blue-wrapper-table-between-border">
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>H Conf</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-light-green-dark-blue-wrapper-table-between-border">
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>A Conf</h6>
                <h6>0-0</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>H off Away</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>A off Home</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>0-0</h6>
            </div>
        </div>
    </div>

    <div class="border-light-green-dark-blue-solid-header" style="background-color:#37246A;">
        <h6>SEAHAWKS DIVISION DATA SINCE 2022</h6>
        

        <div class="border-light-green-dark-blue-solid-header-between mt-2">
            <div class="border-light-green-dark-blue-solid-header-between-white">
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-light-green-dark-blue-solid-header-between-white">
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>A Dogs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>A wRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>Before Div</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                    <h6>After Div</h6>
                    <h6>0-0</h6>
                </div>
            </div>
        </div>
    </div>
</div>
