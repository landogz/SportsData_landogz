 <!--##########################################################################################-->
 <style>
    .border-red-black-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #000;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-red-black-outline-header h6 { 
        font-size: 10px;
        color: #CF1F25;
        font-weight: 800;
    }

    .border-red-black-outline-header small { 
        font-size: 80% !important;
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
        background-color: #000;
        border-bottom: 1px solid #AFBFCE;
        color: #fff;
  }
    .red-black-table table tbody tr .first-column {
        padding: 3px;
        background-color: #CF1F25;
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
        background-color: #000;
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
        border: 2px solid #CF1F25;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-red-black-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #000;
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
            <h6>RUSH: 160</h6>
            <h6>OYPR: 4.9</h6>
            <h6>PASS: 159</h6>
        </div>

        <div>
            <h6>ATLANTA FALCONS • NFC SOUTH</h6>
            <small>2022 • 7-10 | 2nd • 2023 Win Total: 7.5</small>
        </div>

        <div>
            <h6>RUSH: 130</h6>
            <h6>DYPR: 4.4</h6>
            <h6>PASS: 232</h6>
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
                <td class="first-column">CAROLINA •</td>
                <td class="categories-border-right">9/10</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>24-10</td>
                <td style="text-align: center;">-3'</td>
                <td class="categories-border-right">HFW</td>
                <td>40'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">GREEN BAY</td>
                <td class="categories-border-right">9/17</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>25-24</td>
                <td style="text-align: center;">-3'</td>
                <td class="categories-border-right">HFL</td>
                <td>40'</td>
                <td class="categories-border-right">OVR</td>
            </tr>            
            <tr>
                <td class="first-column">@Detroit</td>
                <td class="categories-border-right">9/24</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>6-20</td>
                <td style="text-align: center;">&nbsp;3</td>
                <td class="categories-border-right">RDL</td>
                <td>47'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">n Jacksonville *</td>
                <td class="categories-border-right" >10/1</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>7-23</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">NDL</td>
                <td>42'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">HOUSTON</td>
                <td class="categories-border-right">10/8</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>21-19</td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right">HFL</td>
                <td>42</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">WASHINGTON</td>
                <td class="categories-border-right">10/15</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>16-24</td>
                <td style="text-align: center;">-1'</td>
                <td class="categories-border-right">HFL</td>
                <td>42'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Tampa Bay •</td>
                <td class="categories-border-right">10/22</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>16-13</td>
                <td style="text-align: center;">&nbsp;3</td>
                <td class="categories-border-right">ADW</td>
                <td>37</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Tennessee</td>
                <td class="categories-border-right">10/29</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>23-28</td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right">RFL</td>
                <td>35'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">MINNESOTA</td>
                <td class="categories-border-right">11/5</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>28-31</td>
                <td style="text-align: center;">&nbsp;3'</td>
                <td class="categories-border-right">HFL</td>
                <td>39</td>
                <td class="categories-border-right">OVR</td>
            </tr>

            <tr>
                <td class="first-column">@Arizona</td>
                <td class="categories-border-right">11/12</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>23-25</td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right">RFL</td>
                <td>43'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">OPEN DATE</td>
                <td class="categories-border-right" >11/19</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
                <td class="categories-border-right"></td>
            </tr>
            <tr>
                <td class="first-column">NEW ORLEANS •</td>
                <td class="categories-border-right">11/26</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>24-15</td>
                <td style="text-align: center;">&nbsp;2</td>
                <td class="categories-border-right">HDW</td>
                <td>42</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@&nbsp;NY Jets</td>
                <td class="categories-border-right">12/3</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>13-8</td>
                <td style="text-align: center;">-2</td>
                <td class="categories-border-right">RFW</td>
                <td>33</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">TAMPA BAY •</td>
                <td class="categories-border-right">12/10</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>25-29</td>
                <td style="text-align: center;">-1'</td>
                <td class="categories-border-right">HFL</td>
                <td>41'</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            
            <tr>
                <td class="first-column">@Carolina • S</td>
                <td class="categories-border-right">12/16</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>7-9</td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right">RFL</td>
                <td>32'</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">INDIANAPOLIS</td>
                <td class="categories-border-right">12/24</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>29-10</td>
                <td style="text-align: center;">-3</td>
                <td class="categories-border-right">HFW</td>
                <td>44</td>
                <td class="categories-border-right">Und</td>
            </tr>
            <tr>
                <td class="first-column">@Chicago</td>
                <td class="categories-border-right">12/31</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>17-37</td>
                <td style="text-align: center;">-2'</td>
                <td class="categories-border-right">RDL</td>
                <td>39</td>
                <td class="categories-border-right">OVR</td>
            </tr>
            <tr>
                <td class="first-column">@New Orleans •</td>
                <td class="categories-border-right">1/7</td>
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>17-48</td>
                <td style="text-align: center;">&nbsp;3</td>
                <td class="categories-border-right">RDL</td>
                <td>41'</td>
                <td class="categories-border-right">OVR</td>
            </tr>

            <tr style="background-color: black;color:white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="3" style="color: white !important;">ATS SERIES</td>
                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>
            <!-- <tr>
                <td class="first-column">@New Orleans •</td>
                <td>1/7</td>
                <td colspan="3">^1-3 L4</td>
                <td colspan="3">2-0 Ou Game 17</td>
            </tr> -->

        </tbody>
    </table>
</div>

<!--### red-black TABLE SOLID COLOR-->
<div class="red-black-solid-table">
    <div class="border-red-black-solid-header">
        <h6 class="fourteen-px">FALCONS Q4 • ATS RESULTS GAMES 13-17 2019</h6>
        <h6 class="fourteen-px">HOME: 5-5 • AWAY: 5-6 • FAVS: 4-4 • DOGS: 6-7</h6>
    </div>

    <div class="tendencies-red-black-wrapper">
        <div>
            <img src="{{ asset('img/helmets/ATLANTA FALCONS.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper">
            <div class="outline-tendencies">
                <h6>FALCONS Q4 TENDENCIES</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>8-2 A vs Non Div w/ Rvg</h6>
                <h6>( 0-0 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>8-2 off Su Fav Loss</h6>
                <h6>( 1-1 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>1-9 off Win 2nd BB Non Div</h6>
                <h6>( 0-1 )</h6>
            </div>

            <div class="tendecies-score-data-flex">
                <h6>2-12 oU vs Foe off Dog Win</h6>
                <h6>( 0-1 )</h6>
            </div>
        </div>
    </div>

    <div class="tendencies-red-black-wrapper">
        <div class="outline-tendencies w-100">
            <h6>FALCONS ATS RESULTS VS ALL FOES SINCE 2019</h6>
        </div>
    </div>

    <div class="tendecies-red-black-wrapper-table-between">
        <div class="tendecies-red-black-wrapper-table-between-border">
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>14-25</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>7-16</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>7-9</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>H Conf</h6>
                <h6>9-20</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-red-black-wrapper-table-between-border">
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>19-20</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>3-5</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>16-15</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>A Conf</h6>
                <h6>15-14</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>H off Away</h6>
                <h6>10-18</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>2-5</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>A off Home</h6>
                <h6>15-13</h6>
            </div>
            <div class="tendecies-red-black-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>3-7</h6>
            </div>
        </div>
    </div>

    <div class="border-red-black-solid-header">
        <h6>FALCONS DIVISION DATA SINCE 2019</h6>
        

        <div class="border-red-black-solid-header-between mt-2">
            <div class="border-red-black-solid-header-between-white">
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    <h6>3-5</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    <h6>3-4</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>2-3</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-red-black-solid-header-between-white">
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    <h6>0-2</h6>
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
                    <h6>10-16</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>
                    <h6>4-3</h6>
                </div>
                <div class="border-red-black-solid-header-between-white-inside">
                    <h6>After Div</h6>
                    <h6>15-11</h6>
                </div>
            </div>
        </div>
    </div>
</div>
