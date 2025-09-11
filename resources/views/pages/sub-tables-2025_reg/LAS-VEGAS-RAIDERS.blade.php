<style>
    .border-blue-light-gray-with-darker-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #6D8295;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-blue-light-gray-with-darker-outline-header h6 { 
        font-size: 10px;
        color: #000;
        font-weight: 800;
    }

    .border-blue-light-gray-with-darker-outline-header small { 
        font-size: 80% !important;
    }
    .blue-light-gray-with-darker-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .blue-light-gray-with-darker-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .blue-light-gray-with-darker-table thead tr { 
        background-color: #6D8295;
        border-bottom: 1px solid #000;
        color: white;
    }

    .blue-light-gray-with-darker-table table tbody tr .first-column {
        padding: 3px;
        background-color: #000;
        border-bottom: 1px solid #002A5C;
        color: white;
    }

    .blue-light-gray-with-darker-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .blue-light-gray-with-darker-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-blue-light-gray-with-darker-solid-header { 
        background-color: #000;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .blue-light-gray-with-darker-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-blue-light-gray-with-darker-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-blue-light-gray-with-darker-wrapper .outline-tendencies {
        background-color: #6D8295;
        border: 2px solid  #000;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-blue-light-gray-with-darker-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: white;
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

    .tendecies-blue-light-gray-with-darker-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    

    .tendecies-blue-light-gray-with-darker-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-blue-light-gray-with-darker-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-blue-light-gray-with-darker-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-blue-light-gray-with-darker-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-blue-light-gray-with-darker-solid-header-between div {
        padding-inline: 5px;
    } 

   

    .border-blue-light-gray-with-darker-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-blue-light-gray-with-darker-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }
.categories-border-right-header{
    border-right: 1px solid white !important;
}
</style>

<!--blue-light-gray-with-darker TABLE OUTLINE COLOR-->
<div class="blue-light-gray-with-darker-table">
    <div class="border-blue-light-gray-with-darker-outline-header">
        <div>
            <h6>RUSH: 80</h6>
            <h6>OYPR: 3.6</h6>
            <h6>PASS: 223</h6>
        </div>

        <div>
            <h6>LAS VEGAS RAIDERS • AFC WEST</h6>
            <small>2024 • 4-13 | 4th • Win Total: 6.5</small>
        </div>

        <div>
            <h6>RUSH: 117</h6>
            <h6>DYPR: 4.4</h6>
            <h6>PASS: 216</h6>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="categories-border-right-header">SITE/FOE</th>
                <th class="categories-border-right-header">DATE</th>
                <th class="categories-border-right-header">SU</th>
                <th class="categories-border-right-header">PF-PA</th>
                <th class="categories-border-right-header">LINE</th>
                <th class="categories-border-right-header">ROLE</th>
                <th colspan="2">OU RESULTS</th>

            </tr>
        </thead>

        <tbody class="table_ou">
        <tr>
                <td class="first-column">@ New England</td>
                <td class="categories-border-right">9/7</td>
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>20-13</td>
                <td style="text-align: center;">2'</td>
                <td class="categories-border-right">ADW</td>
                <td>44' Und</td>
            </tr>
       
            <tr>
                <td class="first-column">LA CHARGERS • M</td>
                <td class="categories-border-right">9/15</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;">3'</td>
                <td class="categories-border-right"></td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">3'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td>47</td>
            </tr>

            <tr style="background-color: #6D8295;color: white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>
                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>
        
            
            <tr>
                <td class="first-column">LA CHARGERS • M</td>
                <td class="categories-border-right">9/15</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Washington</td>
                <td class="categories-border-right">9/21</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">0-8 ATS Game Three</td>
            </tr>
            

            <tr>
                <td class="first-column">CHICAGO</td>
                <td class="categories-border-right">9/28</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Indianapolis</td>
                <td class="categories-border-right">10/5</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">TENNESSEE</td>
                <td class="categories-border-right">10/12</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Kansas City •</td>
                <td class="categories-border-right">10/19</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">OPEN DATE</td>
                <td class="categories-border-right">10/26</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">JACKSONVILLE</td>
                <td class="categories-border-right">11/2</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Denver • T</td>
                <td class="categories-border-right">11/6</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">DALLAS M</td>
                <td class="categories-border-right">11/17</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">CLEVELAND</td>
                <td class="categories-border-right">11/23</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ LA Chargers •</td>
                <td class="categories-border-right">11/30</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">DENVER •</td>
                <td class="categories-border-right">12/7</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">0-5-1 ATS Game Thirteen</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Philadelphia</td>
                <td class="categories-border-right">12/14</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Houston</td>
                <td class="categories-border-right">12/21</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">8-1 ATS Game Fifteen</td>
            </tr>
            

            <tr>
                <td class="first-column">NY GIANTS</td>
                <td class="categories-border-right">12/28</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">KANSAS CITY •</td>
                <td class="categories-border-right">1/4</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
       
         
    
            <!-- <tr>
                <td class="first-column">DENVER •</td>
                <td>1/7</td>
                <td colspan="3">^4-0 L4</td>
                <td colspan="3"></td>
            </tr> -->

        </tbody>
    </table>
</div>

<!--### blue-light-gray-with-darker TABLE SOLID COLOR-->
<div class="blue-light-gray-with-darker-solid-table">
    <div class="border-blue-light-gray-with-darker-solid-header">
        <h6 class="fourteen-px">RAIDERS Q1 • ATS RESULTS GAMES 1-4 • 2021</h6>
        <h6 class="fourteen-px">HOME: 3-4 • AWAY: 4-6 • FAVS: 1-5 • DOGS: 5-8</h6>
    </div>

    <div class="tendencies-blue-light-gray-with-darker-wrapper">
        <div>
            <img src="{{ asset('img/helmets/LAS VEGAS RAIDERS.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>RAIDERS Q1 TENDENCIES</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>10-4 off Fav Role vs Ndiv</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>6-18 vs Foe off $ATS Loss</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>3-14 vs Foe off Home Loss</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>2-10 vs Foe off Away Game</h6>
                </div>
            </div>
            
            <div style="flex: 0.3;"><div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;"><h6>2025 RESULTS</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6></h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6></h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6></h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6></h6>
                </div>
            </div>
        </div>
    </div>

    <div class="tendencies-blue-light-gray-with-darker-wrapper">
        <div class="outline-tendencies w-100">
            <h6>RAIDERS ATS RESULTS VS ALL FOES SINCE 2021</h6>
        </div>
    </div>

    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between">
        <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-border">
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>Home</h6><h6>18-14</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>H Fav</h6><h6>11-7</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>H Dog</h6><h6>7-7</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>H Conf</h6><h6>14-10</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-border">
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>Away</h6><h6>16-20</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>A Fav</h6><h6>1-7</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>A Dog</h6><h6>15-13</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>A Conf</h6><h6>12-14</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>H off Away</h6><h6>13-12</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>2nd BB Home</h6><h6>5-2</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>A off Home</h6><h6>11-12</h6>
            </div>
            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                <h6>2nd BB Away</h6><h6>4-8</h6>
            </div>
        </div>
    </div>

    <div class="border-blue-light-gray-with-darker-solid-header">
        <h6>RAIDERS DIVISION DATA SINCE 2021</h6>
        

        <div class="border-blue-light-gray-with-darker-solid-header-between mt-2">
            <div class="border-blue-light-gray-with-darker-solid-header-between-white">
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>H Favs</h6><h6>4-0</h6>
                </div>
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>H Dogs</h6><h6>3-5</h6>
                </div>
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>H vRvg</h6><h6>4-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-blue-light-gray-with-darker-solid-header-between-white">
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>A Favs</h6><h6>0-0</h6>
                </div>
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>A Dogs</h6><h6>6-6</h6>
                </div>
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>A wRvg</h6><h6>3-2</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>Before Div</h6><h6>11-10</h6>
                </div>
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6><h6>3-0</h6>
                </div>
                <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                    <h6>After Div</h6><h6>10-10</h6>
                </div>
            </div>
        </div>
    </div>
</div>






