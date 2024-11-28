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
            <h6>RUSH: 169</h6>
            <h6>OYPR: 4.5</h6>
            <h6>PASS: 214</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">MICHIGAN WOLVERINES</h6>
            <small class="team_rank">2024 Wins 9.5  •  BIG10  •  Rank #8</small>
        </div>

        <div>
            <h6>RUSH: 90</h6>
            <h6>DYPR: 3.0</h6>
            <h6>PASS: 157</h6>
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
                <td class="first-column">FRESNO ST</td>
                <td class="categories-border-right">8/31</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>30-10</td>
                <td style="text-align: center;">-21</td>
                <td class="categories-border-right">HFL</td>
                <td>45</td>
                <td class="categories-border-right"> Und</td>
            </tr>

            <tr>
                <td class="first-column">TEXAS</td>
                <td class="categories-border-right">9/7</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>12-31</td>
                <td style="text-align: center;">&nbsp;7</td>
                <td class="categories-border-right">HDL</td>
                <td>41'</td>
                <td class="categories-border-right">OVR</td>
            </tr> 
            <tr>
                <td class="first-column"> ARKANSAS ST</td>
                <td class="categories-border-right">9/14</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>28-18</td>
                <td style="text-align: center;">-21</td>
                <td class="categories-border-right">HFL</td>
                <td>47</td>
                <td class="categories-border-right"> Und</td>
            </tr> 
            <tr>
                <td class="first-column"> USC •</td>
                <td class="categories-border-right">9/21</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>27-24</td>
                <td style="text-align: center;">&nbsp;6</td>
                <td class="categories-border-right">HDW</td>
                <td>44</td>
                <td class="categories-border-right">OVR</td>
                </td>
            </tr>
            <tr>
                <td class="first-column">MINNESOTA •</td>
                <td class="categories-border-right">9/28</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>27-24</td>
                <td style="text-align: center;">-10'</td>
                <td class="categories-border-right">HFL</td>
                <td>35</td>
                <td class="categories-border-right"> OVR</td>
                </td>
            </tr>
            
            <tr>
                <td class="first-column">@ Washington •</td>
                <td class="categories-border-right">10/5</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>17-27</td>
                <td style="text-align: center;">&nbsp;1'</td>
                <td class="categories-border-right">RDL</td>
                <td>39</td>
                <td class="categories-border-right"> OVR</td>
            </tr> 
            <tr>
                <td class="first-column">@ Illinois •</td>
                <td class="categories-border-right">10/19</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>7-21</td>
                <td style="text-align: center;">-5'</td>
                <td class="categories-border-right">RFL</td>
                <td>44</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">MICHIGAN ST •</td>
                <td class="categories-border-right">10/26</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>24-17</td>
                <td style="text-align: center;">-3'</td>
                <td class="categories-border-right">HFW</td>
                <td>39</td>
                <td class="categories-border-right">OVR</td>
            </tr> 
            <tr>
                <td class="first-column">OREGON •</td>
                <td class="categories-border-right">11/2</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>17-38</td>
                <td style="text-align: center;">&nbsp;14'</td>
                <td class="categories-border-right">HDL</td>
                <td>46</td>
                <td class="categories-border-right"> OVR</td>
            </tr> 
            <tr>
                <td class="first-column">@ Indiana •</td>
                <td class="categories-border-right">11/9</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>15-20</td>
                <td style="text-align: center;">&nbsp;14'</td>
                <td class="categories-border-right">RDW</td>
                <td>47'</td>
                <td class="categories-border-right"> Und</td>
            </tr>
            <tr>
                <td class="first-column">N’WESTERN •</td>
                <td class="categories-border-right">11/23</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>50-6</td>
                <td style="text-align: center;">-10'</td>
                <td class="categories-border-right">HFW</td>
                <td>35</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@ Ohio St •</td>
                <td class="categories-border-right">11/30</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;">&nbsp;19'</td>
                <td class="categories-border-right"></td>
                <td>43</td>
                <td class="categories-border-right"></td>
            </tr>
            <tr style="background-color: #002E5E;color: white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td style="color: white !important;">0WL</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr> 
        
         
    <tr>
                <td class="first-column">@ Ohio St •</td>
                <td class="categories-border-right">11/30</td>
                <td colspan="1" style="color: black !important;"></td>
                <td colspan="2" style="color: black !important;">3-0 L3 | 3-1 L4A</td>
                <td colspan="3" style="color: black !important;">10-0 Ou Game Twelve
                </td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
            </tr> <tr>
                <td class="first-column"></td>
                <td class="categories-border-right"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">&nbsp</td>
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
            <h6 style="text-align:center;">WOLVERINES ATS RESULTS vs ALL FOES SINCE 2021</h6>
        </div>
    </div>
    <div class="tendecies-blue-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6 style="margin-top:0px;">15-14</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                <h6 style="margin-top:0px;">13-12</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                <h6 style="margin-top:0px;">2-2</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                <h6 style="margin-top:0px;">5-4</h6>
            </div>
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6 style="margin-top:0px;">16-7</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Fav</h6>
                <h6 style="margin-top:0px;">13-5</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                <h6 style="margin-top:0px;">3-2</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                <h6 style="margin-top:0px;">2-1</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 style="margin-top:0px;">25-17</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 style="margin-top:0px;">3-3</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                <h6 style="margin-top:0px;">8-11</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                <h6 style="margin-top:0px;">11-8</h6>
            </div> 
        </div> 
   </div>
</div>

<!--### RED YELLOW TABLE SOLID COLOR-->
<div class="red-yellow-solid-table">
    <div class="border-red-yellow-solid-header">
        <h6 class="fourteen-px">WOLVERINES Q4 • ATS RESULTS GAMES 10-12  • 2021</h6>
        <h6 class="fourteen-px">HOME: 4-1 • AWAY: 5-1 • FAVS: 6-2 • DOGS: 3-0</h6>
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
                <h6>8-1 vs Foe off $ATS Win</h6>
                <h6>( 2-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>6-1 Away Games</h6>
                <h6>( 1-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>5-11 vs Foes off DD Loss</h6>
                <h6>( 1-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>13-5 Ou vs Foes off DD Win</h6>
                <h6>( 0-1 )</h6>
            </div>
        </div>
    </div>
 
    <div class="tendencies-red-yellow-wrapper">
        <div class="outline-tendencies w-100">
            <h6>WOLVERINES ATS RESULTS VS BIG10 FOES SINCE 2021</h6>
        </div>
    </div>

    <div class="tendecies-red-yellow-wrapper-table-between">
        <div class="tendecies-red-yellow-wrapper-table-between-border">
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>10-7</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>8-6</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>2-1</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>4-4</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-red-yellow-wrapper-table-between-border">
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>13-5</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>10-4</h6>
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
                <h6>Hm off Away</h6>
                <h6>9-1</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>0-6</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>10-2</h6>
            </div>
            <div class="tendecies-red-yellow-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>3-3</h6>
            </div>
        </div>
    </div>

    <div class="border-red-yellow-solid-header">
        <h6>WOLVERINES vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-red-yellow-solid-header-between mt-2">
            <div class="border-red-yellow-solid-header-between-white">
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>7-8</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>5-4</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>2-4</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>3-2</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-red-yellow-solid-header-between-white">
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>5-9</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>A Fav</h6>
                    <h6>2-6</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>3-3</h6>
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
                    <h6>8-14</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>4-2</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>9-11</h6>
                </div>
                <div class="border-red-yellow-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>3-6</h6>
                </div>
            </div>
        </div>
    </div>
</div>
