<style>
    .border-light-gold-red-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid black;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-light-gold-red-outline-header h6 { 
        font-size: 10px;
        color: #F15D22;
        font-weight: 800;
    }

    .border-light-gold-red-outline-header small { 
        /* font-size: 80% !important; */
        color: #F15D22;
    }

    .light-gold-red-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .light-gold-red-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .light-gold-red-table thead tr { 
        background-color: black;
        border-bottom: 1px solid #000;
        color: white;
    }
    .light-gold-red-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #F15D22;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .light-gold-red-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .light-gold-red-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-light-gold-red-solid-header { 
        background-color: #F15D22;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .light-gold-red-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-light-gold-red-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-light-gold-red-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid black;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-light-gold-red-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #F15D22;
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

    .tendecies-light-gold-red-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

   

    .tendecies-light-gold-red-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-light-gold-red-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-light-gold-red-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-light-gold-red-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-light-gold-red-solid-header-between div {
        padding-inline: 5px;
    } 

    

    .border-light-gold-red-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-light-gold-red-solid-header-between-white-inside h6 { 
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

<!--light-gold-red TABLE OUTLINE COLOR-->
<div class="light-gold-red-table">
    <div class="border-light-gold-red-outline-header">
        <div>
            <h6>RUSH: 191</h6>
            <h6>OYPR: 5.1</h6>
            <h6>PASS: 233</h6>
        </div>

        <div>
            <h6 class="team_name">OREGON ST BEAVERS</h6>
            <small class="team_rank">PAC 12 • CFP RANK #19</small>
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
                <td class="first-column">@ San Jose St</td>
                <td class="categories-border-right">9/2</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>42-17</td>
                <td style="text-align: center;">-14'</td>
                <td class="categories-border-right">AFW</td>
                <td>56'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">UC DAVIS</td>
                <td class="categories-border-right">9/9</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>55-7</td>
                <td style="text-align: center;">&nbsp;0</td>
                <td class="categories-border-right"></td>
                <td>0</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">SAN DIEGO ST</td>
                <td class="categories-border-right">9/16</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>26-9</td>
                <td style="text-align: center;">-24'</td>
                <td class="categories-border-right">HFL</td>
                <td>48</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@ Washington St •</td>
                <td class="categories-border-right" >9/23</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>35-38</td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right">AFL</td>
                <td>58'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">UTAH •</td>
                <td class="categories-border-right">9/29</td>           
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>21-7</td>
                <td style="text-align: center;">-4</td>
                <td class="categories-border-right">HFW</td>
                <td>43</td> 
                <td class="categories-border-right">Und</td> 
            </tr>
            <tr>
                <td class="first-column">@ California •</td>
                <td class="categories-border-right">10/7</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>52-40</td>
                <td style="text-align: center;">-7'</td>
                <td class="categories-border-right">AFW</td>
                <td>51</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">UCLA •</td>
                <td class="categories-border-right">10/14</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>36-24</td>
                <td style="text-align: center;">-4</td>
                <td class="categories-border-right">HFW</td>
                <td>53</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@ Arizona •</td>
                <td class="categories-border-right">10/28</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>24-27</td>
                <td style="text-align: center;">-3</td>
                <td class="categories-border-right">AFL</td>
                <td>57'</td>
                <td class="categories-border-right">UND</td>
            </tr>
            <tr>
                <td class="first-column">@ Colorado •</td>
                <td class="categories-border-right">11/4</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>26-19</td>
                <td style="text-align: center;">-12</td>
                <td class="categories-border-right">AFL</td>
                <td>60</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">STANFORD •</td>
                <td class="categories-border-right">11/11</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>62-17</td>
                <td style="text-align: center;">-22</td>
                <td class="categories-border-right">HFW</td>
                <td>52</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">WASHINGTON •</td>
                <td class="categories-border-right">11/18</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20-22</td>
                <td style="text-align: center;">-1'</td>
                <td class="categories-border-right">HFL</td>
                <td>62'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@ Oregon •</td>
                <td class="categories-border-right">11/24</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>7-31</td>
                <td style="text-align: center;">&nbsp;14</td>
                <td class="categories-border-right">RDL</td>
                <td>61'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">vs Notre Dame</td>
                <td class="categories-border-right">12/29</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>
            <tr style="background-color: #F15D22;color:white;">
                <td class="first-column"></td>
                <td style="color:white !important;">DATE</td>
                <td colspan="3" style="color:white !important;">ATS SERIES</td>                
                <td colspan="3" style="color:white !important;">GAME NO. MRT</td>
            </tr>
          
          
            <tr>
                <td class="first-column">Sun Bowl</td>
                <td class="categories-border-right">12/29</td>
                <td colspan="3"></td>                
                <td colspan="2">0-3 oU Game 13</td>
            </tr>

        </tbody>
    </table>

    <div class="tendencies-light-gold-red-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">JONATHAN SMITH ATS RESULTS 2019</h6>
        </div>
    </div>
    <div class="tendecies-light-gold-red-wrapper-table-between">
        <div class="col-sm-3" style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6 style="margin-top:0px;">18-8</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6 style="margin-top:0px;">15-12</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Fav</h6>
                <h6 style="margin-top:0px;">15-11</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Dog</h6>
                <h6 style="margin-top:0px;">18-9</h6>
            </div>
        </div> 
        <div class="col-sm-3"  style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 style="margin-top:0px;">19-9</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 style="margin-top:0px;">12-8</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">vs Conf</h6>
                <h6 style="margin-top:0px;">27-16</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Vs NConf</h6>
                <h6 style="margin-top:0px;">6-4</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-6"  style="width:50%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">19-5 w/ Rvg</h6>
                <h6 style="margin-top:0px;">( 0-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">8-4 Dogs off Su Loss</h6>
                <h6 style="margin-top:0px;">( 0-1 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">11-4 RD's </h6>
                <h6 style="margin-top:0px;">( 0-1 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">1-5 vs Foe off DD Win w/Rvg</h6>
                <h6 style="margin-top:0px;">( 0-1 )</h6>
            </div> 
        </div> 
   </div>
</div>

<!--### light-gold-red TABLE SOLID COLOR-->
<div class="light-gold-red-solid-table">
    <div class="border-light-gold-red-solid-header">
        <h6 class="fourteen-px">BEAVERS Q4 • ATS RESULTS GAMES 10-12 • 2019</h6>
        <h6 class="fourteen-px">HOME: 3-2 • AWAY: 7-6 • FAVS: 7-6 • DOGS: 0-0</h6>
    </div>

    <div class="tendencies-light-gold-red-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/oregonst.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>BEAVERS Q4 TRENDS</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>2-0 off BB Losses</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>5-1 off P12 vs Foe off DD W</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>0-3 oU Bowls</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-5 oU vs Foe Scored 35 ></h6>
                <h6>( 0-0 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-light-gold-red-wrapper">
        <div class="outline-tendencies w-100">
            <h6>BEAVERS ATS RESULTS VS PAC12 FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-light-gold-red-wrapper-table-between">
        <div class="tendecies-light-gold-red-wrapper-table-between-border">
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>16-6</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>9-2</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>7-4</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>3-1</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-light-gold-red-wrapper-table-between-border">
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>11-10</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>2-7</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>9-3</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>6-1</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>10-3</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>6-2</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>9-7</h6>
            </div>
            <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>2-3</h6>
            </div>
        </div>
    </div>

    <div class="border-light-gold-red-solid-header">
        <h6>BEAVERS vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-light-gold-red-solid-header-between mt-2">
            <div class="border-light-gold-red-solid-header-between-white">
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>4-3</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>2-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>2-3</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-light-gold-red-solid-header-between-white">
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>5-3</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>A Fav</h6>
                    <h6>5-3</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>DD RF</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>4-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>5-2</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>4-3</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>9-5</h6>
                </div>
                <div class="border-light-gold-red-solid-header-between-white-inside">
                    <h6>Non Conf</h6>
                    <h6>0-1</h6>
                </div>
            </div>
        </div>
    </div>
</div>
