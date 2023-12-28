<style>
    .border-purple-yellow-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #8AA1B8;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-purple-yellow-outline-header h6 { 
        font-size: 10px;
        color: #CD1446;
        font-weight: 800;
    }

    .border-purple-yellow-outline-header small { 
        /* font-size: 80% !important; */
        color: #CD1446;
    }

    .purple-yellow-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .purple-yellow-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .purple-yellow-table thead tr { 
        background-color: #D3DAE4;
        border-bottom: 1px solid #AFBFCE;
        color: black;
    }
    .purple-yellow-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #CD1446;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .purple-yellow-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .purple-yellow-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-purple-yellow-solid-header { 
        background-color: #CD1446;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .purple-yellow-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-purple-yellow-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-purple-yellow-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #8AA1B8;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-purple-yellow-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #CD1446;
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

    .tendecies-purple-yellow-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    

    .tendecies-purple-yellow-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-purple-yellow-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-purple-yellow-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-purple-yellow-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-purple-yellow-solid-header-between div {
        padding-inline: 5px;
    } 

  

    .border-purple-yellow-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-purple-yellow-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }

    .tendecies-green-yellow-wrapper-table-between {
    display: flex;
    justify-content: center;
    /* padding-inline: 20px; */
    margin: 0.5rem 0 1rem;
}

.team_name{
        font-size:13px !important;
    }
    .team_rank{
        font-size:12px !important;
    }
</style>

<!--purple-yellow TABLE OUTLINE COLOR-->
<div class="purple-yellow-table">
    <div class="border-purple-yellow-outline-header">
        <div>
            <h6>RUSH: 201</h6>
            <h6>OYPR: 6.0</h6>
            <h6>PASS: 346</h6>
        </div>

        <div>
            <h6 class="team_name">OHIO STATE BUCKEYES</h6>
            <small class="team_rank">BIG 10 EAST • CFP RANK #7</small>
        </div>

        <div>
            <h6>RUSH: 108</h6>
            <h6>DYPR: 3.0</h6>
            <h6>PASS: 247</h6>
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
                <td class="first-column">@Indiana •</td>
                <td class="categories-border-right">9/2</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>23-3</td>
                <td style="text-align: center;">-30</td>
                <td class="categories-border-right">AFL</td>
                <td>59'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">Y’NGSTOWN ST</td>
                <td class="categories-border-right">9-9</td>
                <td class="categories-border-right"  style="text-align: center !important;">W</td>
                <td>35-7</td>
                <td style="text-align: center;">&nbsp;0</td>
                <td class="categories-border-right"></td>
                <td>0</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">W KENTUCKY</td>
                <td class="categories-border-right">9/16</td>
                <td class="categories-border-right"  style="text-align: center !important;">W</td>
                <td>63-10</td>
                <td style="text-align: center;">-30</td>
                <td class="categories-border-right">HFW</td>
                <td>65</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Notre Dame</td>
                <td class="categories-border-right">9/23</td>
                <td class="categories-border-right"  style="text-align: center !important;">W</td>
                <td>17-14</td>
                <td style="text-align: center;">-3'</td>
                <td class="categories-border-right">AFL</td>
                <td>55'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">MARYLAND •</td>
                <td class="categories-border-right">10/7</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>37-17</td>
                <td style="text-align: center;">-17</td>
                <td class="categories-border-right">HFW</td>
                <td>56'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Purdue •</td>
                <td class="categories-border-right">10/14</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>41-7</td>
                <td style="text-align: center;">-17</td>
                <td class="categories-border-right">AFW</td>
                <td>53</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">PENN ST •</td>
                <td class="categories-border-right">10/21</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>20-12</td>
                <td style="text-align: center;">-4</td>
                <td class="categories-border-right">HFL</td>
                <td>46'</td>
                <td class="categories-border-right">Und</td>
            </tr>
           
            <tr>
                <td class="first-column">@Wisconsin •</td>
                <td class="categories-border-right">10/28</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>24-10</td>
                <td style="text-align: center;">-14'</td>
                <td class="categories-border-right">AFL</td>
                <td>48</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Rutgers •</td>
                <td class="categories-border-right">11/4</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>35-16</td>
                <td style="text-align: center;">-19</td>
                <td class="categories-border-right">AFT</td>
                <td>44'</td>
                <td class="categories-border-right">OVR</td>
            <tr>
                <td class="first-column">MICHIGAN ST •</td>
                <td class="categories-border-right">11/11</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-3</td>
                <td style="text-align: center;">-33</td>
                <td class="categories-border-right">HFW</td>
                <td>49</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">MINNESOTA •</td>
                <td class="categories-border-right">11/18</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>37-3</td>
                <td style="text-align: center;">-28</td>
                <td class="categories-border-right">HFW</td>
                <td>51'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Michigan •</td>
                <td class="categories-border-right">11/25</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>24-30</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">RDL</td>
                <td>46</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <!-- <td class="first-column">BIG10 Championship</td> -->
                <td class="first-column">vs Missouri</td>
                <td class="categories-border-right">12/29</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>
            
            <tr style="background-color: #CD1446;color: white;">
            <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td style="color: white !important;">0WL</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            
            </tr>
          
         
            <tr>
                <!-- <td class="first-column">BIG10 Championship</td> -->
                <td class="first-column">Cotton Bowl</td>
                <td class="categories-border-right">12/29</td>
                <td style="color: white !important;"></td>
                <td colspan="2"></td>
                <td colspan="3">3-1 Game 13</td>
            </tr>

        </tbody>
    </table>
    <div class="tendencies-purple-yellow-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">RYAN DAY ATS RESULTS 2019</h6>
        </div>
    </div>
    <div class="tendecies-green-yellow-wrapper-table-between">
        <div class="col-sm-3" style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6 style="margin-top:0px;">19-10</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6 style="margin-top:0px;">12-15</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Fav</h6>
                <h6 style="margin-top:0px;">29-22</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Dog</h6>
                <h6 style="margin-top:0px;">2-3</h6>
            </div>
        </div> 
        <div class="col-sm-3"  style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 style="margin-top:0px;">29-20</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 style="margin-top:0px;">1-2</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">vs Conf</h6>
                <h6 style="margin-top:0px;">24-16</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Vs NConf</h6>
                <h6 style="margin-top:0px;">7-9</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-6"  style="width:50%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">11-4 vs -500 Foe</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">4-0 vs Foe off Away Fav Loss</h6>
                <h6 style="margin-top:0px;">( 0-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">10-3 aft Allow < 10</h6>
                <h6 style="margin-top:0px;">( 1-1 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">1-4 oU off Home Fav Win</h6>
                <h6 style="margin-top:0px;">( 1-1 )</h6>
            </div> 
        </div> 
   </div>
</div>

<!--### purple-yellow TABLE SOLID COLOR-->
<div class="purple-yellow-solid-table">
    <div class="border-purple-yellow-solid-header">
        <h6 class="fourteen-px">BUCKEYES Q4 • ATS RESULTS GAMES 10-12 • 2019</h6>
        <h6 class="fourteen-px">HOME: 5-2 • AWAY: 19-22 • FAVS: 8-11 • DOGS: 10-10</h6>
    </div>

    <div class="tendencies-purple-yellow-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/ohiostate.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>BUCKEYES Q4 TRENDS</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>8-2 Dogs vs Foe off BB Wins</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>5-1 vs Foe off Away Win</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>7-3 Ou vs Foe off DD Win</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>11-1 Ou off Dog vs Foe off W</h6>
                <h6>( 0-0 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-purple-yellow-wrapper">
        <div class="outline-tendencies w-100">
            <h6>BUCKEYES ATS RESULTS VS BIG10 FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-purple-yellow-wrapper-table-between">
        <div class="tendecies-purple-yellow-wrapper-table-between-border">
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>14-5</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>14-5</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>H&nbsp;vRvg</h6>
                <h6>11-4</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-purple-yellow-wrapper-table-between-border">
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>10-9</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>10-10</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>0-1</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>A wRv</h6>
                <h6>0-1</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>Home off Away</h6>
                <h6>10-4</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>2nd BB H</h6>
                <h6>4-1</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>10-7</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>2 BB A</h6>
                <h6>0-4</h6>
            </div>
        </div>
    </div>

    <div class="border-purple-yellow-solid-header" style="background-color:#8AA1B8;">
        <h6>BUCKEYES vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-purple-yellow-solid-header-between mt-2">
            <div class="border-purple-yellow-solid-header-between-white">
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>4-4</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>4-4</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>4-1</h6>
                </div>
            </div>
          
            <div class="vr-custom-for-table"></div>
            <div class="border-purple-yellow-solid-header-between-white">
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>7-7</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>A&nbsp;Fav</h6>
                    <h6>5-4</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>2-3</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>A&nbsp;wRvg</h6>
                    <h6>1-2</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
            <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>9-10</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>2-0</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>7-4</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>4-7</h6>
                </div>
            </div>
        </div>
    </div>
</div>
