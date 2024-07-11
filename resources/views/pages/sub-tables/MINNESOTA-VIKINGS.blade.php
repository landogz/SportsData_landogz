<style>
    .border-purple-yellow-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #F6AF25;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-purple-yellow-outline-header h6 { 
        font-size: 10px;
        color: #3F2876;
        font-weight: 800;
    }

    .border-purple-yellow-outline-header small { 
        font-size: 80% !important;
    }

    .purple-yellow-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .purple-yellow-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .purple-yellow-table thead tr { 
        background-color: #F6AF25;
        border-bottom: 1px solid #AFBFCE;
        color: #fff;
    }
    .purple-yellow-table table tbody tr .first-column {
        padding: 3px;
        background-color: #3F2876;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .purple-yellow-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .purple-yellow-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-purple-yellow-solid-header { 
        background-color: #3F2876;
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
        border: 2px solid #F6AF25;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-purple-yellow-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #3F2876;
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
</style>

<!--purple-yellow TABLE OUTLINE COLOR-->
<div class="purple-yellow-table">
    <div class="border-purple-yellow-outline-header">
        <div>
            <h6>RUSH: 96</h6>
            <h6>OYPR: 4.1</h6>
            <h6>PASS: 264</h6>
        </div>

        <div>
            <h6>MINNESOTA VIKINGS • NFC NORTH</h6>
            <small>2022 • 13-4 | 1st • 2023 Win Total: 8.5</small>
        </div>

        <div>
            <h6>RUSH: 124</h6>
            <h6>DYPR: 4.5</h6>
            <h6>PASS: 267</h6>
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
                <th colspan="2">OU RESULTS</th>

            </tr>
        </thead>

        <tbody class="table_ou">
            <tr>
                <td class="first-column">TAMPA BAY</td>
                <td class="categories-border-right">9/10</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>17-20</td>
                <td style="text-align: center;">-4</td>
                <td class="categories-border-right">HFL</td>
                <td>45'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Philadelphia T</td>
                <td class="categories-border-right">9-17</td>
                <td class="categories-border-right"  style="text-align: center !important;">L</td>
                <td>28-34</td>
                <td style="text-align: center;">&nbsp;7</td>
                <td class="categories-border-right">RDW</td>
                <td>48'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">LA CHARGERS</td>
                <td class="categories-border-right">9/24</td>
                <td class="categories-border-right"  style="text-align: center !important;">L</td>
                <td>24-28</td>
                <td style="text-align: center;">-1</td>
                <td class="categories-border-right">HFL</td>
                <td>52'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Carolina</td>
                <td class="categories-border-right">10/1</td>
                <td class="categories-border-right"  style="text-align: center !important;">W</td>
                <td>21-13</td>
                <td style="text-align: center;">-4'</td>
                <td class="categories-border-right">RFW</td>
                <td>46</td>
                <td class="categories-border-right">Und</td>

            </tr>
            <tr>
                <td class="first-column">KANSAS CITY</td>
                <td class="categories-border-right">10/8</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20-27</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">HDL</td>
                <td>52</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Chicago •</td>
                <td class="categories-border-right">10/15</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>19-13</td>
                <td style="text-align: center;">-3</td>
                <td class="categories-border-right">RFW</td>
                <td>45</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">SAN FRANCICOM</td>
                <td class="categories-border-right">10/23</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>22-17</td>
                <td style="text-align: center;">&nbsp;6'</td>
                <td class="categories-border-right">HDW</td>
                <td>44</td>
                <td class="categories-border-right">Und</td>
                
            </tr>
            <tr>
                <td class="first-column">@Green Bay •</td>
                <td class="categories-border-right">10/29</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>24-10</td>
                <td style="text-align: center;">&nbsp;1</td>
                <td class="categories-border-right">ADW</td>
                <td>41'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Atlanta</td>
                <td class="categories-border-right">11/5</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>31-28</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">ADW</td>
                <td>39</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">NEW ORLEANS</td>
                <td class="categories-border-right">11/12</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>27-19</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">HDW</td>
                <td>41</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Denver</td>
                <td class="categories-border-right">11/19</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20-21</td>
                <td style="text-align: center;">&nbsp;2'</td>
                <td class="categories-border-right">RDW</td>
                <td>43</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">CHICAGO • M</td>
                <td class="categories-border-right">11/27</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>10-12</td>
                <td style="text-align: center;">-3</td>
                <td class="categories-border-right">HFL</td>
                <td>43'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">OPEN DATE</td>
                <td class="categories-border-right">12/3</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>
            <tr>
                <td class="first-column">@Las Vegas</td>
                <td class="categories-border-right">12/10</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>3-0</td>
                <td style="text-align: center;">-3</td>
                <td class="categories-border-right">RFT</td>
                <td>41</td>
                <td class="categories-border-right">Und</td>
            </tr>
            
            <tr>
                <td class="first-column">@Cincinnati S</td>
                <td class="categories-border-right">12/16</td>
                <td class="categories-border-right" style="text-align: center !important;">L OT</td>
                <td>24-27</td>
                <td style="text-align: center;">&nbsp;3</td>
                <td class="categories-border-right">RDT</td>
                <td>41'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">DETROIT •</td>
                <td class="categories-border-right">12/24</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>24-30</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">HDL</td>
                <td>47'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">GREEN BAY •</td>
                <td class="categories-border-right">12/31</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>10-33</td>
                <td style="text-align: center;">-1</td>
                <td class="categories-border-right">HFL</td>
                <td>42'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Detroit •</td>
                <td class="categories-border-right">1/7</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20-30</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">RDL</td>
                <td>48</td>
                <td class="categories-border-right">OVR</td>
            </tr>

            <tr style="background-color: #F6AF25;color: #fff;">
                <td class="first-column"></td>
                <td>DATE</td>
                <td colspan="3">ATS SERIES</td>
                
                <td colspan="3">GAME NO. MRT</td>
            </tr>
            <!-- <tr>
                <td class="first-column">@Detroit •</td>
                <td>1/7</td>
                <td colspan="3">^0-5 L5</td>
                <td colspan="3">2-0 ATS Game 17</td>
            </tr> -->

        </tbody>
    </table>
</div>

<!--### purple-yellow TABLE SOLID COLOR-->
<div class="purple-yellow-solid-table">
    <div class="border-purple-yellow-solid-header">
        <h6 class="fourteen-px">VIKINGS Q4 • ATS RESULTS GAMES 13-17 2019</h6>
        <h6 class="fourteen-px">HOME: 4-7 • AWAY: 3-6 • FAVS: 5-6 • DOGS: 2-7</h6>
    </div>

    <div class="tendencies-purple-yellow-wrapper">
        <div>
            <img src="{{ asset('img/helmets/MINNESOTA VIKINGS.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>VIKINGS Q4 TENDENCIES</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-8 off Non Div Foe</h6>
                <h6>( 0-1 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-7 Dogs</h6>
                <h6>( 0-1 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>8-0 Ou vs Foe off SuATS Win</h6>
                <h6>( 1-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>9-1 Ou off Loss</h6>
                <h6>( 2-0 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-purple-yellow-wrapper">
        <div class="outline-tendencies w-100">
            <h6>VIKINGS ATS RESULTS VS ALL FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-purple-yellow-wrapper-table-between">
        <div class="tendecies-purple-yellow-wrapper-table-between-border">
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>22-21</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>13-13</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>6-5</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>H Conf</h6>
                <h6>15-18</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-purple-yellow-wrapper-table-between-border">
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>23-16</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>14-11</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>13-11</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>A Conf</h6>
                <h6>16-13</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>H off Away</h6>
                <h6>14-15</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>4-5</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>A off Home</h6>
                <h6>15-12</h6>
            </div>
            <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>8-3</h6>
            </div>
        </div>
    </div>

    <div class="border-purple-yellow-solid-header">
        <h6>VIKINGS DIVISION DATA SINCE 2019</h6>
        

        <div class="border-purple-yellow-solid-header-between mt-2">
            <div class="border-purple-yellow-solid-header-between-white">
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>4-8</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    <h6>2-1</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>H vs</h6>
                    <h6>2-5</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-purple-yellow-solid-header-between-white">
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>4-2</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>A Dogs</h6>
                    <h6>3-4</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>A wRvg</h6>
                    <h6>4-1</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>Before Div</h6>
                    <h6>11-16</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>
                    <h6>5-1</h6>
                </div>
                <div class="border-purple-yellow-solid-header-between-white-inside">
                    <h6>After Div</h6>
                    <h6>14-11</h6>
                </div>
            </div>
        </div>
    </div>
</div>
