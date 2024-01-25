<style>
    .border-red-yellow-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #002E5E;
        border-radius: 15px;
        padding: 0px 8px;
    }

    .border-red-yellow-outline-header h6 { 
        font-size: 10px;
        color: #002E5E;
        font-weight: 800;
    }

    .border-red-yellow-outline-header small { 
        /* font-size: 110% !important; */
        color: #002E5E;
    }

    .red-yellow-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .red-yellow-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .red-yellow-table thead tr { 
        background-color: #FFCF01;
        border-bottom: 1px solid #FFCF01;
        color: white;
    }
    .red-yellow-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #002E5E;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .red-yellow-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .red-yellow-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-red-yellow-solid-header { 
        background-color: #002E5E;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .red-yellow-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-red-yellow-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-red-yellow-wrapper .outline-tendencies {
        background-color: white;
        border: 1px solid #FFCF01;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-red-yellow-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #002E5E;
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

    .tendecies-red-yellow-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

   

    .tendecies-red-yellow-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-red-yellow-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-red-yellow-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-red-yellow-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-red-yellow-solid-header-between div {
        padding-inline: 5px;
    } 

   

    .border-red-yellow-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-red-yellow-solid-header-between-white-inside h6 { 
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

<!--RED YELLOW TABLE OUTLINE COLOR-->
<div class="red-yellow-table">
    <div class="border-red-yellow-outline-header">
        <div>
            <h6>RUSH: 239</h6>
            <h6>OYPR: 5.3</h6>
            <h6>PASS: 216</h6>
        </div>

        <div>
            <h6 class="team_name">MICHIGAN WOLVERINES</h6>
            <small class="team_rank">BIG 10 EAST • CFP RANK #1</small>
        </div>

        <div>
            <h6>RUSH: 126</h6>
            <h6>DYPR: 3.8</h6>
            <h6>PASS: 184</h6>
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
                <td class="first-column">EAST CAROLINA</td>
                <td  class="categories-border-right">9/2</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>30-3</td>
                <td style="text-align: center;">-35'</td>
                <td class="categories-border-right">HFL</td>

                <td>53'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">UNLV</td>
                <td  class="categories-border-right">9/9</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>35-7</td>
                <td style="text-align: center;">-38</td>
                <td class="categories-border-right">HFL</td>

                <td>57</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">BOWL GREEN</td>
                <td class="categories-border-right">9/16</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>31-6</td>
                <td style="text-align: center;">-40'</td>
                <td class="categories-border-right">HFL</td>

                <td>53'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">RUTGERS •</td>
                <td class="categories-border-right" >9/23</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>31-7</td>
                <td style="text-align: center;">-24</td>
                <td class="categories-border-right">HFT</td>

                <td>44'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Nebraska •</td>
                <td class="categories-border-right">9/30</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>45-7</td>
                <td style="text-align: center;">-17'</td>
                <td class="categories-border-right">AFW</td>

                <td>40</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Minnesota •</td>
                <td class="categories-border-right">10/7</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>52-10</td>
                <td style="text-align: center;">-19'</td>
                <td class="categories-border-right">AFW</td>

                <td>46</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">INDIANA •</td>
                <td class="categories-border-right">10/14</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>52-7</td>
                <td style="text-align: center;">-32</td>
                <td class="categories-border-right">HFW</td>

                <td>45</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Michigan St •</td>
                <td class="categories-border-right">10/21</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>49-0</td>
                <td style="text-align: center;">-25'</td>
                <td class="categories-border-right">AFW</td>

                <td>46'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">PURDUE •</td>
                <td class="categories-border-right">11/4</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>41-13</td>
                <td style="text-align: center;">-32</td>
                <td class="categories-border-right">HFL</td>

                <td>53'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Penn St •</td>
                <td class="categories-border-right">11/11</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>24-15</td>
                <td style="text-align: center;">-4</td>
                <td class="categories-border-right">AFW</td>

                <td>44</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Maryland •</td>
                <td class="categories-border-right">11/18</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>31-24</td>
                <td style="text-align: center;">-17'</td>
                <td class="categories-border-right">AFL</td>

                <td>52</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">Ohio St •</td>
                <td class="categories-border-right">11/25</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>30-24</td>
                <td style="text-align: center;">-3'</td>
                <td class="categories-border-right">HFW</td>

                <td>46</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">vs Iowa</td>
                <td class="categories-border-right">12/02</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>26-0</td>
                <td style="text-align: center;">-21'</td>
                <td class="categories-border-right">NFW</td>
                <td>36</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">vs Alabama</td>
                <td class="categories-border-right">1/1</td>
                <td class="categories-border-right" style="text-align: center !important;">W&nbsp;OT</td>
                <td>27-20</td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right">NFL</td>
                <td>45'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">vs Washignton</td>
                <td class="categories-border-right">1/8</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>34-13</td>
                <td style="text-align: center;">-5'</td>
                <td class="categories-border-right">NFW</td>
                <td>55</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr style="background-color: #002E5E;color: white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td style="color: white !important;">0WL</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr> 
            <!-- <tr>
                <td class="first-column">Championship</td>
                <td class="categories-border-right">1/8</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>       -->
        
        
        </tbody>
    </table>
    <div class="tendencies-red-yellow-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">JIM HARBAUGH ATS RESULTS 2019</h6>
        </div>
    </div>
    <div class="tendecies-blue-wrapper-table-between">
        <div class="col-sm-3" style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6 style="margin-top:0px;">16-15</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6 style="margin-top:0px;">16-7</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Fav</h6>
                <h6 style="margin-top:0px;">30-19</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Dog</h6>
                <h6 style="margin-top:0px;">4-6</h6>
            </div>
        </div> 
        <div class="col-sm-3"  style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 style="margin-top:0px;">28-19</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 style="margin-top:0px;">3-4</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">vs Conf</h6>
                <h6 style="margin-top:0px;">26-16</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Vs NConf</h6>
                <h6 style="margin-top:0px;">8-9</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-6"  style="width:50%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">8-0 off ATS Loss vs BIG10</h6>
                <h6 style="margin-top:0px;">( 2-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">11-2 off B10 Away</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">13-3 Off B10 vs Foe off DD Win</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">3-9oU HF's vs Foe off Win</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
        </div> 
   </div>
</div>

<!--### RED YELLOW TABLE SOLID COLOR-->
<div class="red-yellow-solid-table">
    <div class="border-red-yellow-solid-header">
        <h6 class="fourteen-px">WOLVERINES Q4 • ATS RESULTS GAMES 10-13 • 2019</h6>
        <h6 class="fourteen-px">HOME: 4-2 • AWAY: 17-20 • FAVS: 9-10 • DOGS: 8-10</h6>
    </div>

    <div class="tendencies-red-yellow-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/michigan.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>WOLVERINES Q4 TRENDS</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-7 off SuATS Win</h6>
                <h6>( 1-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>12-2 off Big10 Foes</h6>
                <h6>( 2-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>4-7 off DD Win</h6>
                <h6>( 1-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>10-1 Ou Favorites</h6>
                <h6>( 1-0 )</h6>
            </div>
        </div>
    </div>
 
    <div class="tendencies-red-yellow-wrapper">
        <div class="outline-tendencies w-100">
            <h6>WOLVERINES ATS RESULTS VS BIG10 FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-red-yellow-wrapper-table-between">
        <div class="tendecies-red-yellow-wrapper-table-between-border">
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>10-9</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>9-6</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>1-3</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>6-5</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-red-yellow-wrapper-table-between-border">
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>17-7</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>13-6</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>3-1</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>2-1</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>H off Away</h6>
                <h6>9-5</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>1-4</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>A off Home</h6>
                <h6>9-5</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>5-2</h6>
            </div>
        </div>
    </div>

    <div class="border-red-yellow-solid-header">
        <h6>WOLVERINES vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-red-yellow-solid-header-between mt-2">
            <div class="border-red-yellow-solid-header-between-white">
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>6-5</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>4-6</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>7-8</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>1-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-red-yellow-solid-header-between-white">
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>5-6</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>3-4</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>2-2</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>3-3</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>3-3</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>2-1</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>11-8</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>2-2</h6>
                </div>
            </div>
        </div>
    </div>
</div>
