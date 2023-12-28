<style>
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
            <h6>RUSH: 191</h6>
            <h6>OYPR: 5.1</h6>
            <h6>PASS: 233</h6>
        </div>

        <div>
            <h6 class="team_name">LOUISVILLE CARDINALS</h6>
            <small class="team_rank">ACC • CFP RANK #15</small>
        </div>

        <div>
            <h6>RUSH: 117</h6>
            <h6>DYPR: 3.4</h6>
            <h6>PASS: 287</h6>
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
                <td class="first-column">vs Georgia Tech •*</td>
                <td class="categories-border-right">9/1</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>39-34</td>
                <td style="text-align: center;">-7'</td>
                <td class="categories-border-right">AFL</td>

                <td>50</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">MURRAY ST</td>
                <td class="categories-border-right">9/7</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>56-0</td>
                <td style="text-align: center;">&nbsp;0</td>
                <td class="categories-border-right"></td>

                <td>0</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">vs Indiana**</td>
                <td class="categories-border-right">9/16</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>21-14</td>
                <td style="text-align: center;">-10'</td>
                <td class="categories-border-right">AFL</td>

                <td>50'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">BOSTON COLL •</td>
                <td class="categories-border-right" >9/23</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>56-28</td>
                <td style="text-align: center;">-14</td>
                <td class="categories-border-right">HFW</td>

                <td>53'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@ NC State •</td>
                <td class="categories-border-right">9/29</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>13-10</td>
                <td style="text-align: center;">-3'</td>
                <td class="categories-border-right">AFL</td>

                <td>56'</td>
                <td class="categories-border-right">Und</td>
            </tr>
              <tr>
                <td class="first-column">NOTRE DAME</td>
                <td class="categories-border-right">10/7</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>33-20</td>
                <td style="text-align: center;">&nbsp;6'</td>
                <td class="categories-border-right">HDW</td>

                <td>53'</td>
                <td class="categories-border-right">Und</td>
            </tr>             
           
            <tr>
                <td class="first-column">@ Pittsburgh •</td>
                <td class="categories-border-right">10/14</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>21-38</td>
                <td style="text-align: center;">-7</td>
                <td class="categories-border-right">AFL</td>

                <td>45</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">DUKE •</td>
                <td class="categories-border-right">10/28</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>23-0</td>
                <td style="text-align: center;">-4'</td>
                <td class="categories-border-right">HFW</td>

                <td>47</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">VIRGINIA TECH •</td>
                <td class="categories-border-right">11/4</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>34-3</td>
                <td style="text-align: center;">-9</td>
                <td class="categories-border-right">HFW</td>

                <td>46'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">VIRGINIA •</td>
                <td class="categories-border-right">11/9</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>31-24</td>
                <td style="text-align: center;">-20</td>
                <td class="categories-border-right">HFL</td>

                <td>49'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@ Miami Fla •</td>
                <td class="categories-border-right">11/18</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-31</td>
                <td style="text-align: center;">&nbsp;1'</td>
                <td class="categories-border-right">ADW</td>

                <td>45'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">Kentucky</td>
                <td class="categories-border-right">11/25</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>31-38</td>
                <td style="text-align: center;">-7</td>
                <td class="categories-border-right">HFL</td>

                <td>48</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            
            <tr>
                <td class="first-column">vs Florida St</td>
                <td class="categories-border-right">12/2</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>6-16</td>
                <td style="text-align: center;">-1'</td>
                <td class="categories-border-right">NFL</td>
                <td>51'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">vs USC</td>
                <td class="categories-border-right">12/27</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>28-42</td>
                <td style="text-align: center;">-5</td>
                <td class="categories-border-right">NFL</td>
                <td>58'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <!-- <tr style="background-color: transparent;color:black !important;">
                <td class="first-column"></td>
                <td style="color: black !important;">DATE</td>
                <td colspan="3" style="color: black !important;">ATS SERIES</td>
                
                <td colspan="3" style="color: black !important;">GAME NO. MRT</td>
            </tr> -->
<!--          
            <tr>
                <td class="first-column">ACC Championship  </td>
                <td class="categories-border-right">12/2</td>
                <td colspan="3">5-2 L7</td>                
                <td colspan="3">2-6 oU Game 13</td>
            </tr> -->
        
        </tbody>
    </table>
    <div class="tendencies-orange-violet-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">JEFF BROHM ATS RESULTS 2023</h6>
        </div>
    </div>
    <div class="tendecies-blue-wrapper-table-between">
        <div class="col-sm-3" style="width:25%;">
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">Home</h6>
                    <h6 style="margin-top:0px;">4-2</h6>
            </div>
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">Away</h6>
                    <h6 style="margin-top:0px;">1-4</h6>
            </div>
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">Fav</h6>
                    <h6 style="margin-top:0px;">3-6</h6>
            </div>
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">Dog</h6>
                    <h6 style="margin-top:0px;">2-0</h6>
            </div>
        </div> 
        <div class="col-sm-3"  style="width:25%;">
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">Off Win</h6>
                    <h6 style="margin-top:0px;">4-5</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">Off Loss</h6>
                    <h6 style="margin-top:0px;">1-0</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">vs Conf</h6>
                    <h6 style="margin-top:0px;">4-4</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">Vs NConf</h6>
                    <h6 style="margin-top:0px;">1-2</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-6"  style="width:50%;">
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">4-0 off ATS Loss</h6>
                    <h6 style="margin-top:0px;">( 4-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">1-4 off DD Win</h6>
                    <h6 style="margin-top:0px;">( 0-4 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">2-5 oU vs +500</h6>
                    <h6 style="margin-top:0px;">( 2-5 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                    <h6 style="margin-top:0px;">5-1 Ou vs Foe off Loss</h6>
                    <h6 style="margin-top:0px;">( 5-1 )</h6>
            </div> 
        </div> 
   </div>
</div>
 
<!--### orange-violet TABLE SOLID COLOR-->
<div class="orange-violet-solid-table">
    <div class="border-orange-violet-solid-header">
        <h6 class="fourteen-px">CARDINALS Q4 • ATS RESULTS GAMES 10-13 • 2019</h6>
        <h6 class="fourteen-px">HOME: 4-3 • AWAY: 10-12 • FAVS: 7-4 • DOGS: 3-7 </h6>
    </div>

    <div class="tendencies-orange-violet-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/louisville.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>CARDINALS Q4 TRENDS</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>3-0vs Foe off DD Loss</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>5-1 Favs vs Foe off Loss</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>7-2 Favs 3 > & < 12 Pts</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>6-3 aft Score < 30 Pts</h6>
                <h6>( 0-0 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-orange-violet-wrapper">
        <div class="outline-tendencies w-100">
            <h6>CARDINALS ATS RESULTS VS ACC FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-orange-violet-wrapper-table-between">
        <div class="tendecies-orange-violet-wrapper-table-between-border">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>13-9</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>11-4S</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>2-5</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>4-2</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-orange-violet-wrapper-table-between-border">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>7-14</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>2-8</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>5-6</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>3-3</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>8-6</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>5-3</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>4-9</h6>
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>3-4</h6>
            </div>
        </div>
    </div>

    <div class="border-orange-violet-solid-header">
        <h6>CARDINALS COLLEGE PLAYOFF TOP 16 SINCE 2014</h6>
        

        <div class="border-orange-violet-solid-header-between mt-2">
            <div class="border-orange-violet-solid-header-between-white">
            <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>1-3</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>1-3</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>0-3</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-orange-violet-solid-header-between-white">
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>1-4</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>1-1</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>0-3</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>0-3</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>5-5</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>2-1</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>7-6</h6>
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Non Conf</h6>
                    <h6>0-1</h6>
                </div>
            </div>
        </div>
    </div>
</div>
