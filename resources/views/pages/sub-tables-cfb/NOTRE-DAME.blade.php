 <!--##########################################################################################-->
 <style>
    .border-red-black-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #001641;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-red-black-outline-header h6 { 
        font-size: 10px;
        color: #001641;
        font-weight: 800;
    }

    .border-red-black-outline-header small { 
        font-size: 80% !important;
        color: #001641;
    }

    .red-black-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .red-black-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .red-black-table thead tr { 
        background-color: #AE8F3F;
        border-bottom: 1px solid #AFBFCE;
        color: white;
  }
    .red-black-table table tbody tr .first-column {
        padding: 3px;
        background-color: #001641;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .red-black-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .red-black-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-red-black-solid-header { 
        background-color: #001641;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .red-black-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-red-black-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-red-black-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #001641;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-red-black-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #AE8F3F;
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

    .tendecies-red-black-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

   

    .tendecies-red-black-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-red-black-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-red-black-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-red-black-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-red-black-solid-header-between div {
        padding-inline: 5px;
    } 

   

    .border-red-black-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-red-black-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }
</style>

<!--red-black TABLE OUTLINE COLOR-->
<div class="red-black-table">
    <div class="border-red-black-outline-header">
        <div>
            <h6>RUSH: 130</h6>
            <h6>OYPR: 3.0</h6>
            <h6>PASS: 260</h6>
        </div>

        <div>
            <h6>NOTRE DAME FIGHTING IRISH</h6>
            <small>INDEPENDENT • CFP RANK #8</small>
        </div>

        <div>
            <h6>RUSH: 136</h6>
            <h6>DYPR: 4.0</h6>
            <h6>PASS: 258</h6>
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
                <td class="first-column">vs Navy*</td>
                <td class="categories-border-right">8/26</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>42-3</td>
                <td style="text-align: center;">-20'</td>
                <td class="categories-border-right">NFW</td>
                <td class="categories-border-right">49'&emsp;Und</td>
            </tr>
            <tr>
                <td class="first-column">TENNESSEE ST</td>
                <td class="categories-border-right">9/2</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>56-3</td>
                <td style="text-align: center;">NL</td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right"></td>
            </tr>            
            <tr>
                <td class="first-column">@NC State</td>
                <td class="categories-border-right">9/9</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>45-24</td>
                <td style="text-align: center;">-6'</td>
                <td class="categories-border-right">RFW</td>
                <td class="categories-border-right">49&emsp;Ovr</td>
            </tr>
            <tr>
                <td class="first-column">C MICHIGAN</td>
                <td class="categories-border-right" >9/16</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>41-17</td>
                <td style="text-align: center;">-35</td>
                <td class="categories-border-right">HFL</td>
                <td class="categories-border-right">51&emsp;Ovr</td>
            </tr>
            <tr>
                <td class="first-column">OHIO ST</td>
                <td class="categories-border-right">9/23</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>14-17</td>
                <td style="text-align: center;">3'</td>
                <td class="categories-border-right">HDW</td>
                <td class="categories-border-right">55'&emsp;Und</td>
            </tr>
            <tr>
                <td class="first-column">@Duke</td>
                <td class="categories-border-right">9/30</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>21-14</td>
                <td style="text-align: center;">-5</td>
                <td class="categories-border-right">RFW</td>
                <td class="categories-border-right">52'&emsp;Und</td>
            </tr>
            <tr>
                <td class="first-column">@Louisville</td>
                <td class="categories-border-right">10/7</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20-33</td>
                <td style="text-align: center;">-6'</td>
                <td class="categories-border-right">RFL</td>
                <td class="categories-border-right">53'&emsp;Und</td>
            </tr>
            <tr>
                <td class="first-column">USC</td>
                <td>10/14</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right"></td>
                <td class="categories-border-right">61'</td>
            </tr>
            <tr>
                <td class="first-column">PITTSBURGH</td>
                <td>10/28</td>
            </tr>
            <tr style="background-color: #001641;color:white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="3" style="color: white !important;">ATS SERIES</td>
                
                <td colspan="2" style="color: white !important;">GAME NO. MRT</td>
            </tr>
            <tr>
                <td class="first-column">PITTSBURGH</td>
                <td>10/28</td>
                <td colspan="3"></td>                
                <td colspan="2">1-4 ATS Game 7</td>
            </tr>
            <tr>
                <td class="first-column">@Clemson</td>
                <td>11/4</td>
                <td colspan="3"></td>                
                <td colspan="2">3-0 ATS Game 8</td>
            </tr>
            <tr>
                <td class="first-column">WAKE FOREST</td>
                <td>11/18</td>
                <td colspan="3"></td>
                <td colspan="2">4-0 ATS Game 9</td>
            </tr>
            <tr>
                <td class="first-column">@Stanford</td>
                <td>11/25</td>
                <td colspan="3">3-1 L4 / 4-1 L5A</td>
                <td colspan="2">4-1 ATS Game 10</td>
            </tr>
            <tr>
                <td class="first-column"></td>
                <td></td>
                <td colspan="3"></td>                
                <td colspan="2">4-1 ATS Game 11</td>
            </tr>
            <tr>
                <td class="first-column"></td>
                <td></td>
                <td colspan="3"></td>                
                <td colspan="2">3-1 Ou Game 12</td>
            </tr>

        </tbody>
    </table>
    <div class="tendencies-red-black-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">BRIAN KELLY FIGHTING IRISH ATS RESULTS 2016</h6>
        </div>
    </div>
    <div class="tendecies-red-black-wrapper-table-between">
        <div class="col-sm-3" style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6 style="margin-top:0px;">5-6</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6 style="margin-top:0px;">3-4</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Fav</h6>
                <h6 style="margin-top:0px;">6-5</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Dog</h6>
                <h6 style="margin-top:0px;">3-6</h6>
            </div>
        </div> 
        <div class="col-sm-3"  style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 style="margin-top:0px;">5-6</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 style="margin-top:0px;">4-3</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">vs Conf</h6>
                <h6 style="margin-top:0px;">6-10</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Vs NConf</h6>
                <h6 style="margin-top:0px;">4-0</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-6"  style="width:50%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">5-1 vs foe ø BB SU Wins</h6>
                <h6 style="margin-top:0px;">( 3-1 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">5-2 vs foe off DD SU Win</h6>
                <h6 style="margin-top:0px;">( 4-2 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">3-7 w/ rvg</h6>
                <h6 style="margin-top:0px;">( 2-3 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">3-6 home vs SEC foe</h6>
                <h6 style="margin-top:0px;">( 2-2 )</h6>
            </div> 
        </div> 
   </div>
    
</div>

<!--### red-black TABLE SOLID COLOR-->
<div class="red-black-solid-table">
    <div class="border-red-black-solid-header">
        <h6 class="fourteen-px">FIGHTING IRISH Q4 • ATS RESULTS GAMES 10-12 2016</h6>
        <h6 class="fourteen-px">HOME: 1-7 • AWAY: 6-3 • FAVS: 2-7 • DOGS: 6-3</h6>
    </div>

    <div class="tendencies-red-black-wrapper">
        <div>
            <img src="{{ asset('img/helmets/ATLANTA FALCONS.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>FIGHTING IRISH Q4 TRENDS</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>6-3 w/ Rvng ( 2-7 vs )</h6>
                <h6>( 1-2 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-10 off Away vs -500</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>2-13 +500 Favs</h6>
                <h6>( 0-2 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-11 vs -500 w/ Rvng</h6>
                <h6>( 0-0 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-red-black-wrapper">
        <div class="outline-tendencies w-100">
            <h6>IRISH ATS RESULTS VS ALL FOES SINCE 2016</h6>
        </div>
    </div>

    <div class="tendecies-red-black-wrapper-table-between">
        <div class="tendecies-red-black-wrapper-table-between-border">
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>12-23</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>6-14</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>6-9</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>H Conf</h6>
                <h6>8-18</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-red-black-wrapper-table-between-border">
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>18-17</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>2-2</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>16-15</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>A Conf</h6>
                <h6>15-11</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>H off Away</h6>
                <h6>8-16</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>2-5</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>A off Home</h6>
                <h6>14-10</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>3-6</h6>
            </div>
        </div>
    </div>

    <div class="border-red-black-solid-header" style="background-color:#009448">
        <h6>FIGHTING IRISH COLLEGE PLAYOFF TOP 16 SINCE 2014</h6>
        

        <div class="border-red-black-solid-header-between mt-2">
            <div class="border-red-black-solid-header-between-white">
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>3-4</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    <h6>2-4</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>2-2</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-red-black-solid-header-between-white">
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>0-1</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>A Dogs</h6>
                    <h6>8-3</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>A wRvg</h6>
                    <h6>7-3</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>Before Div</h6>
                    <h6>9-13</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>
                    <h6>4-2</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>After Div</h6>
                    <h6>13-9</h6>
                </div>
            </div>
        </div>
    </div>
</div>
