<style>
    .border-red-brown-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #00325B;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-red-brown-outline-header h6 { 
        font-size: 10px;
        color: #00325B;
        font-weight: 800;
    }

    .border-red-brown-outline-header small { 
        /* font-size: 80% !important; */
        color: #00325B;
    }

    .red-brown-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .red-brown-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .red-brown-table thead tr { 
        background-color: transparent;
        border-bottom: 1px solid #000;
        color: #00325B;
    }
    .red-brown-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #00325B;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .red-brown-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .red-brown-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-red-brown-solid-header { 
        background-color: #00325B;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .red-brown-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-red-brown-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-red-brown-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #00325B;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-red-brown-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #00325B;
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

    .tendecies-red-brown-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    .tendecies-red-brown-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-red-brown-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-red-brown-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-red-brown-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-red-brown-solid-header-between div {
        padding-inline: 5px;
    } 

   
    .border-red-brown-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-red-brown-solid-header-between-white-inside h6 { 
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

<!--red-brown TABLE OUTLINE COLOR-->
<div class="red-brown-table">
    <div class="border-red-brown-outline-header">
        <div>
            <h6>RUSH: 239</h6>
            <h6>OYPR: 5.3</h6>
            <h6>PASS: 216</h6>
        </div>

        <div>
            <h6 class="team_name">PENN ST NITTANY LIONS</h6>
            <small class="team_rank">BIG 10 • CFP RANK #10</small>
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
                <td class="first-column">WEST VIRGINIA</td>
                <td class="categories-border-right">9/2</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-15</td>
                <td style="text-align: center;">-21</td>
                <td class="categories-border-right">HFW</td>
                <td>48</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">DELAWARE</td>
                <td class="categories-border-right">9/9</td>
                <td class="categories-border-right"  style="text-align: center !important;">W</td>
                <td>63-7</td>
                <td style="text-align: center;">0</td>
                <td class="categories-border-right"></td>
                <td>0</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@ Illinois •</td>
                <td class="categories-border-right">9/16</td>
                <td class="categories-border-right"  style="text-align: center !important;">W</td>
                <td>30-13</td>
                <td style="text-align: center;">-14</td>
                <td class="categories-border-right">AFW</td>
                <td>47</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">IOWA •</td>
                <td class="categories-border-right" >9/23</td>
                <td class="categories-border-right"  style="text-align: center !important;">W</td>
                <td>31-0</td>
                <td style="text-align: center;">-14</td>
                <td class="categories-border-right">HFW</td>
                <td>38</td>
                <td class="categories-border-right">Und</td>
            </tr>            
            <tr>
                <td class="first-column">@ Northwestern •</td>
                <td class="categories-border-right">9/30</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>41-13</td>
                <td style="text-align: center;">-26'</td>
                <td class="categories-border-right">AFW</td>
                <td>47'</td>
                <td class="categories-border-right">OVR</td>
            </tr>            
            <tr>
                <td class="first-column">MASSACHUSETTS</td>
                <td class="categories-border-right">10/14</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>63-0</td>
                <td style="text-align: center;">42'</td>
                <td class="categories-border-right">HFW</td>
                <td>55</td>
                <td class="categories-border-right">OVR</td>
            </tr>
         
            <tr>
                <td class="first-column">@ Ohio St •</td>
                <td class="categories-border-right">10/21</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>12-20</td>
                <td style="text-align: center;">&nbsp;4</td>
                <td class="categories-border-right">ADL</td>
                <td>46'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">INDIANA •</td>
                <td class="categories-border-right">10/28</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>33-24</td>
                <td style="text-align: center;">-31</td>
                <td class="categories-border-right">HFL</td>
                <td>45</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@ Maryland •</td>
                <td class="categories-border-right">11/4</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>51-15</td>
                <td style="text-align: center;">-7'</td>
                <td class="categories-border-right">AFW</td>
                <td>49'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">MICHIGAN •</td>
                <td class="categories-border-right">11/11</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>15-24</td>
                <td style="text-align: center;">&nbsp;4</td>
                <td class="categories-border-right">HDL</td>
                <td>44</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">RUTGERS •</td>
                <td class="categories-border-right">11/18</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>27-6</td>
                <td style="text-align: center;">-19'</td>
                <td class="categories-border-right">HFW</td>
                <td>39'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@ Michigan St •</td>
                <td class="categories-border-right">11/24</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>42-0</td>
                <td style="text-align: center;">-22'</td>
                <td class="categories-border-right">RFW</td>
                <td>43</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">vs Ole Miss</td>
                <!-- <td class="first-column">BIG10 Championship</td> -->
                <td class="categories-border-right">12/30</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>
            <tr style="background-color: #00325B;color:white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="3" style="color: white !important;">ATS SERIES</td>
                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>
       
         
            <tr>
                <td class="first-column">Peach Bowl</td>
                <!-- <td class="first-column">BIG10 Championship</td> -->
                <td class="categories-border-right">12/30</td>
                <td></td>
                <td colspan="2"></td>                
                <td colspan="3" >5-1 Ou Game 13</td>
            </tr>

        </tbody>
    </table>
     <div class="tendencies-red-brown-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">JAMES FRANKLIN ATS RESULTS 2019</h6>
        </div>
    </div>
    <div class="tendecies-red-brown-wrapper-table-between">
        <div class="col-sm-3" style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6 style="margin-top:0px;">16-14</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6 style="margin-top:0px;">19-7</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Fav</h6>
                <h6 style="margin-top:0px;">31-13</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Dog</h6>
                <h6 style="margin-top:0px;">4-8</h6>
            </div>
        </div> 
        <div class="col-sm-3"  style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 style="margin-top:0px;">25-11</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 style="margin-top:0px;">7-9</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">vs Conf</h6>
                <h6 style="margin-top:0px;">26-18</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Vs NConf</h6>
                <h6 style="margin-top:0px;">9-3</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-6"  style="width:50%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">23-7 Favs off Win</h6>
                <h6 style="margin-top:0px;">( 2-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">15-4 +500 vs Foe off Away</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">14-3 RF's</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">11-3 Off Win vs Foe w/ Rvg</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
        </div> 
   </div>
</div>

<!--### red-brown TABLE SOLID COLOR-->
<div class="red-brown-solid-table">
    <div class="border-red-brown-solid-header">
        <h6 class="fourteen-px">LIONS Q4 • ATS RESULTS GAMES 10-12 • 2019</h6>
        <h6 class="fourteen-px">HOME: 4-4 • AWAY: 21-13 • FAVS: 11-3 • DOGS: 8-9</h6>
    </div>

    <div class="tendencies-red-brown-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/pennstate.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>NITTANY LIONS Q4 TRENDS</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>14-7 vs Foe off BB Wins</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>11-3 Favorites</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>10-4 aft allow 17 < Pts</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>7-2 off Win vs SEC</h6>
                <h6>( 0-0 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-red-brown-wrapper">
        <div class="outline-tendencies w-100">
            <h6>LIONS ATS RESULTS VS BIG10 FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-red-brown-wrapper-table-between">
        <div class="tendecies-red-brown-wrapper-table-between-border">
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>10-12</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>9-8</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>1-4</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>4-3</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-red-brown-wrapper-table-between-border">
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>16-6</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>13-3</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>3-3</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>5-2</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>5-10</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>5-2</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>12-4</h6>
            </div>
            <div class="tendecies-red-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>2-1</h6>
            </div>
        </div>
    </div>

    <div class="border-red-brown-solid-header">
        <h6>LIONS vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-red-brown-solid-header-between mt-2">
            <div class="border-red-brown-solid-header-between-white">
            <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>6-2</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>3-1</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    <h6>3-1</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>1-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-red-brown-solid-header-between-white">
            <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>4-4</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>2-2</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>A Dogs</h6>
                    <h6>3-2</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>3-2</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
            <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>10-3</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>1-3</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>10-6</h6>
                </div>
                <div class="border-red-brown-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>1-0</h6>
                </div>
            </div>
        </div>
    </div>
</div>
