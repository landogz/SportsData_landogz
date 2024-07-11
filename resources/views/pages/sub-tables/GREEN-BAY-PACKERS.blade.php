<style>
    .border-green-yellow-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #FFECBC;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-green-yellow-outline-header h6 { 
        font-size: 10px;
        color: #005F40;
        font-weight: 800;
    }

    .border-green-yellow-outline-header small { 
        font-size: 80% !important;
    }

    .green-yellow-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .green-yellow-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .green-yellow-table thead tr { 
        background-color: #FFECBC;
        border-bottom: 1px solid #AFBFCE;
        color: #005F40;
}
    .green-yellow-table table tbody tr .first-column {
        padding: 3px;
        background-color: #005F40;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .green-yellow-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .green-yellow-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-green-yellow-solid-header { 
        background-color: #005F40;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .green-yellow-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-green-yellow-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-green-yellow-wrapper .outline-tendencies {
        background-color: #D3DAE4;
        border: 2px solid #FFECBC;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-green-yellow-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #005F40;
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

    .tendecies-green-yellow-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

   
    .tendecies-green-yellow-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-green-yellow-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-green-yellow-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-green-yellow-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-green-yellow-solid-header-between div {
        padding-inline: 5px;
    } 

  

    .border-green-yellow-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-green-yellow-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }
</style>

<!--green-yellow TABLE OUTLINE COLOR-->
<div class="green-yellow-table">
    <div class="border-green-yellow-outline-header">
        <div>
            <h6>RUSH: 124</h6>
            <h6>OYPR: 4.6</h6>
            <h6>PASS: 214</h6>
        </div>

        <div>
            <h6>GREEN BAY PACKERS • NFC NORTH</h6>
            <small>2022 • 8-9 | 3rd • 2023 Win Total: 7.5</small>
        </div>

        <div>
            <h6>RUSH: 140</h6>
            <h6>DYPR: 5.0</h6>
            <h6>PASS: 197</h6>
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

        <tbody class="table_ou">
            <tr>
                <td class="first-column">@Chicago •</td>
                <td class="categories-border-right">9/10</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-20</td>
                <td style="text-align: center;">&nbsp;1'</td>
                <td class="categories-border-right">ADW</td>
                <td>41</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Atlanta</td>
                <td class="categories-border-right">9/17</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>24-25</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">RDW</td>
                <td>40</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">NEW ORLEANS</td>
                <td class="categories-border-right">9/24</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>18-17</td>
                <td style="text-align: center;">&nbsp;1</td>
                <td class="categories-border-right">HDW</td>
                <td>41'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">DETROIT • T</td>
                <td class="categories-border-right" >9/28</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20-34</td>
                <td style="text-align: center;">&nbsp;2</td>
                <td class="categories-border-right">HDL</td>
                <td>45</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Las Vegas M</td>
                <td class="categories-border-right">10/9</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>13-17</td>
                <td style="text-align: center;">&nbsp;1'</td>
                <td class="categories-border-right">RDL</td>
                <td>44'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">OPEN DATE</td>
                <td class="categories-border-right">10/15</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>
            <tr>
                <td class="first-column">@Denver</td>
                <td class="categories-border-right">10/22</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>17-19</td>
                <td style="text-align: center;">-1</td>
                <td class="categories-border-right">RFL</td>
                <td>44</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">MINNESOTA •</td>
                <td class="categories-border-right" >10/29</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>10-24</td>
                <td style="text-align: center;">-1</td>
                <td class="categories-border-right">HFL</td>
                <td>41'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">LA RAMS</td>
                <td class="categories-border-right">11/5</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>20-3</td>
                <td style="text-align: center;">-4</td>
                <td class="categories-border-right">HFW</td>
                <td>37'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Pittsburgh</td>
                <td class="categories-border-right" >11/12</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>19-23</td>
                <td style="text-align: center;">&nbsp;3</td>
                <td class="categories-border-right">RDL</td>
                <td>38</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">LA CHARGERS</td> 0259
                <td class="categories-border-right" >11/19</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>23-20</td>
                <td style="text-align: center;">&nbsp;3</td>
                <td class="categories-border-right">HDW</td>
                <td>44</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Detroit • T</td>
                <td class="categories-border-right">11/23</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>29-22</td>
                <td style="text-align: center;">&nbsp;8'</td>
                <td class="categories-border-right">ADW</td>
                <td>47</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">KANSAS CITY</td>
                <td class="categories-border-right">12/3</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>27-19</td>
                <td style="text-align: center;">&nbsp;6</td>
                <td class="categories-border-right">HDW</td>
                <td>44</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@NY Giants M</td>
                <td class="categories-border-right">12/11</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>22-24</td>
                <td style="text-align: center;">-6</td>
                <td class="categories-border-right">RFL</td>
                <td>37'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">TAMPA BAY</td>
                <td class="categories-border-right">12/17</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20-34</td>
                <td style="text-align: center;">-4</td>
                <td class="categories-border-right">HFL</td>
                <td>41'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Carolina</td>
                <td class="categories-border-right">12/24</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>33-30</td>
                <td style="text-align: center;">-3'</td>
                <td class="categories-border-right">RFL</td>
                <td>39'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@Minnesota •</td>
                <td class="categories-border-right">12/31</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>33-10</td>
                <td style="text-align: center;">&nbsp;1</td>
                <td class="categories-border-right">RFW</td>
                <td>42'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">CHICAGO •</td>
                <td class="categories-border-right">1/7</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>17-9</td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right">HFW</td>
                <td>46</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr style="background-color: #FFECBC;color: #005F40;">
                <td class="first-column">SITE/ FOE</td>
                <td>DATE</td>
                <td colspan="3">ATS SERIES</td>
                
                <td colspan="3">GAME NO. MRT</td>
            </tr>
            <!-- <tr>
                <td class="first-column">CHICAGO •</td>
                <td>1/7</td>
                <td colspan="3">^8-0 L8 / 7-3 H</td>
                <td colspan="3">0-2 ATS Game 17</td>
            </tr> -->

        </tbody>
    </table>
</div>

<!--### green-yellow TABLE SOLID COLOR-->
<div class="green-yellow-solid-table">
    <div class="border-green-yellow-solid-header">
        <h6 class="fourteen-px">PACKERS Q4 • ATS RESULTS GAMES 13-17 2019</h6>
        <h6 class="fourteen-px">HOME: 6-5 • AWAY: 5-6 • FAVS: 8-11 • DOGS: 3-0</h6>
    </div>

    <div class="tendencies-green-yellow-wrapper">
        <div>
            <img src="{{ asset('img/helmets/GREEN BAY PACKERS.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>PACKERS Q4 TENDENCIES</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>7-2 off Su Fav Loss vs NFC</h6>
                <h6>( 0-2 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>7-4 off Non Div Foes</h6>
                <h6>( 0-3 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-7 off DD ATS Win</h6>
                <h6>( 0-1 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>13-2 Ou Away w/ Rvg</h6>
                <h6>( 3-0 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-green-yellow-wrapper">
        <div class="outline-tendencies w-100">
            <h6>PACKERS ATS RESULTS VS ALL FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-green-yellow-wrapper-table-between">
        <div class="tendecies-green-yellow-wrapper-table-between-border">
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>27-16</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>22-15</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>5-1</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>H Conf</h6>
                <h6>21-11</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-green-yellow-wrapper-table-between-border">
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>23-19</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>9-12</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>4-4</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>A Conf</h6>
                <h6>17-13</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>H off Away</h6>
                <h6>18-10</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>8-5</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>A off Home</h6>
                <h6>12-14</h6>
            </div>
            <div class="tendecies-green-yellow-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>8-4</h6>
            </div>
        </div>
    </div>

    <div class="border-green-yellow-solid-header">
        <h6>PACKERS DIVISION DATA SINCE 2019</h6>
        

        <div class="border-green-yellow-solid-header-between mt-2">
            <div class="border-green-yellow-solid-header-between-white">
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>9-4</h6>
                </div>
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    <h6>0-1</h6>
                </div>
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>3-3</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-green-yellow-solid-header-between-white">
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>4-5</h6>
                </div>
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>A Dogs</h6>
                    <h6>5-1</h6>
                </div>
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>A wR</h6>
                    <h6>3-2</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>Before Div</h6>
                    <h6>18-8</h6>
                </div>
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>
                    <h6>4-3</h6>
                </div>
                <div class="border-green-yellow-solid-header-between-white-inside">
                    <h6>After Div</h6>
                    <h6>20-7</h6>
                </div>
            </div>
        </div>
    </div>
</div>
