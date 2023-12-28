<style>
    .border-gold-black-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #104735;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-gold-black-outline-header h6 { 
        font-size: 10px;
        color: #104735;
        font-weight: 800;
    }

    .border-gold-black-outline-header small { 
        /* font-size: 80% !important; */
        color: #104735;
    }

    .gold-black-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .gold-black-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }
    .gold-black-table thead tr {
        background-color: #104735;
        border-bottom: 1px solid #000;
        color: #fff;
    }

    .gold-black-table table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #FEE11B;
        border-bottom: 1px solid #AFBFCE;
        color: #104735;
    }

    .gold-black-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .gold-black-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-gold-black-solid-header { 
        background-color: #104735;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .gold-black-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-gold-black-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-gold-black-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #104735;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-gold-black-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #104735;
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

    .tendecies-gold-black-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

 

    .tendecies-gold-black-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-gold-black-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-gold-black-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-gold-black-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-gold-black-solid-header-between div {
        padding-inline: 5px;
    } 


    .border-gold-black-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-gold-black-solid-header-between-white-inside h6 { 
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

<!--GREEN GREEN TABLE OUTLINE COLOR-->
<div class="gold-black-table">
    <div class="border-gold-black-outline-header">
        <div>
            <h6>RUSH: 200</h6>
            <h6>OYPR: 5.2</h6>
            <h6>PASS: 223</h6>
        </div>

        <div>
            <h6 class="team_name">OREGON DUCKS</h6>
            <small class="team_rank">PAC 12 NORTH • CFP RANK #8</small>
        </div>

        <div>
            <h6>RUSH: 132</h6>
            <h6>DYPR: 3.5</h6>
            <h6>PASS: 289</h6>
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
                <td class="first-column">PORTLAND ST</td>
                <td class="categories-border-right">9/2</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>81-7</td>
                <td style="text-align: center;">&nbsp;0</td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Texas Tech</td>
                <td class="categories-border-right">9/9</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-30</td>
                <td style="text-align: center;">-4</td>
                <td class="categories-border-right">AFW</td>
                <td>68'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">HAWAII</td>
                <td class="categories-border-right">9/16</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>55-10</td>
                <td style="text-align: center;">-38</td>
                <td class="categories-border-right">HFW</td>
                <td>68'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">COLORADO •</td>
                <td class="categories-border-right">9/23</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>42-6</td>
                <td style="text-align: center;">-22</td>
                <td class="categories-border-right">HFW</td>
                <td>71</td>
                <td class="categories-border-right">Und</td>
            </tr>              
            <tr>
                <td class="first-column">@Stanford •</td>
                <td class="categories-border-right">9/30</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>42-6</td>
                <td style="text-align: center;">-27</td>
                <td class="categories-border-right">AFW</td>
                <td>59</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Washington •</td>
                <td class="categories-border-right">10/14</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>33-36</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">ADW</td>
                <td>67</td>
                <td class="categories-border-right">OVR</td>
            </tr> 
            <tr>
                <td class="first-column">WASH ST •</td>
                <td class="categories-border-right">10/21</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-24</td>
                <td style="text-align: center;">&nbsp;19'</td>
                <td class="categories-border-right">HFL</td>
                <td>61</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Utah •</td>
                <td class="categories-border-right">10/28</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>35-6</td>
                <td style="text-align: center;">-6'</td>
                <td class="categories-border-right">AFW</td>
                <td>48</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">CALIFORNIA •</td>
                <td class="categories-border-right">11/4</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>63-19</td>
                <td style="text-align: center;">-26'</td>
                <td class="categories-border-right">HFW</td>
                <td>62</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">usc •</td>
                <td class="categories-border-right">11/11</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>36-27</td>
                <td style="text-align: center;">-16'</td>
                <td class="categories-border-right">HFL</td>
                <td>78</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Arizona St •</td>
                <td class="categories-border-right">11/18</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>49-13</td>
                <td style="text-align: center;">-25</td>
                <td class="categories-border-right">AFW</td>
                <td>53'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">Oregon St •</td>
                <td class="categories-border-right">11/24</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>31-7</td>
                <td style="text-align: center;">-14</td>
                <td class="categories-border-right">HFW</td>
                <td>61</td>
                <td class="categories-border-right">Und</td>
            </tr>
            
            <tr>
                <td class="first-column">vs Washington</td>
                <td class="categories-border-right">12/2</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>31-34</td>
                <td style="text-align: center;">-10</td>
                <td class="categories-border-right">NFL</td>
                <td>65'</td>
                <td class="categories-border-right">Und</td>           
            </tr>
            <tr>
                <td class="first-column">PAC12 Championship</td>
                <td class="categories-border-right">12/2</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>  
            </tr>
            <tr style="background-color: #FEE11B;color:#104735;">
                <td class="first-column"></td>
                <td >DATE</td>
                <td></td>
                <td colspan="2">ATS SERIES</td>                
                <td colspan="3" >GAME NO. MRT</td>
            </tr>          
            <tr>
                <td class="first-column">PAC12 Championship</td>
                <td class="categories-border-right">12/2</td>
                <td></td>
                <td colspan="2">4-1 L5</td>                
                <td colspan="3" >1-5 ATS Game 13</td>
            </tr>

        </tbody>
    </table>

    <div class="tendencies-gold-black-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">DAN LANNING ATS RESULTS 2022</h6>
        </div>
    </div>
    <div class="tendecies-gold-black-wrapper-table-between">
        <div class="col-sm-3" style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6 style="margin-top:0px;">10-7</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6 style="margin-top:0px;">11-8</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Fav</h6>
                <h6 style="margin-top:0px;">17-10</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Dog</h6>
                <h6 style="margin-top:0px;">3-5</h6>
            </div>
        </div> 
        <div class="col-sm-3"  style="width:25%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 style="margin-top:0px;">19-19</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 style="margin-top:0px;">2-4</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">vs Conf</h6>
                <h6 style="margin-top:0px;">17-10</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Vs NConf</h6>
                <h6 style="margin-top:0px;">4-5</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-6"  style="width:50%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">15-6 vs Foe off Win</h6>
                <h6 style="margin-top:0px;">( 0-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">12-3 off DD Win</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">3-7 vs +500 Foe off ATS Loss</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">10-3 +500 vs Foe off Home</h6>
                <h6 style="margin-top:0px;">( 1-0 )</h6>
            </div> 
        </div> 
   </div>
</div>

<!--### GREEN GREEN TABLE SOLID COLOR-->
<div class="gold-black-solid-table">
    <div class="border-gold-black-solid-header">
        <h6 class="fourteen-px">DUCKS Q4 • ATS RESULTS GAMES 10-13 • 2019</h6>
        <h6 class="fourteen-px">HOME: 5-3 • AWAY: 12-18 • FAVS: 6-12 • DOGS: 6-5</h6>
    </div>

    <div class="tendencies-gold-black-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/oregon.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>DUCKS Q4 TRENDS</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-7 L8 Bowls</h6>
                <h6>( 1-1 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>3-9 Favs 5 > Pts</h6>
                <h6>( 1-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>2-5 off Loss ( 0-3 Favs )</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>2-6 off DD ATS Loss</h6>
                <h6>( 0-0 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-gold-black-wrapper">
        <div class="outline-tendencies w-100">
            <h6>DUCKS ATS RESULTS VS PAC12 FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-gold-black-wrapper-table-between">
        <div class="tendecies-gold-black-wrapper-table-between-border">
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>11-10</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>10-10</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>0-0</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>H vs Rvng</h6>
                <h6>5-7</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-gold-black-wrapper-table-between-border">
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>15-8</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>11-5</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>3-2</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>Aconf</h6>
                <h6>2-1</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>8-8</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>3-2</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>12-6</h6>
            </div>
            <div class="tendecies-gold-black-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>3-1</h6>
            </div>
        </div>
    </div>

    <div class="border-gold-black-solid-header">
        <h6>DUCKS vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-gold-black-solid-header-between mt-2">
            <div class="border-gold-black-solid-header-between-white">
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>1-1</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>0-1</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>1-0</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>HvRvg</h6>
                    <h6>0-1</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-gold-black-solid-header-between-white">
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>4-2</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>A Fav</h6>
                    <h6>2-1</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>2-3</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>1-1</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
            <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>5-3</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>0-1</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>4-2</h6>
                </div>
                <div class="border-gold-black-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>1-3</h6>
                </div>
            </div>
        </div>
    </div>
</div>
