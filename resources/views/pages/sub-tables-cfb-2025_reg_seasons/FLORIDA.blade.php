@if(!auth()->check())
<style>
/* Single overlay for entire RVNG column */
.red-table {
    position: relative;
}

.rvng-overlay {
    position: absolute;
    background-color: rgb(248, 249, 250);
    z-index: 1000;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #6c757d;
    border: 2px dashed #6c757d;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.rvng-overlay::before {
    content: "🔒";
    font-size: 25px;
}

.red-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id floridatable
        const table = document.querySelector('#floridatable');
        if (table) {
            // Get the first RVNG cell (2nd column, first row)
            const firstRvngCell = table.querySelector('tbody tr:first-child td:nth-child(2)');
            const lastRvngCell = table.querySelector('tbody tr:last-child td:nth-child(2)');
            
            if (firstRvngCell && lastRvngCell) {
                // Create overlay element
                const overlay = document.createElement('div');
                overlay.className = 'rvng-overlay';
                overlay.onclick = function() {
                    window.location.href = "{{ route('login') }}?redirect={{ urlencode(request()->url()) }}";
                };
                
                // Get positions
                const firstRect = firstRvngCell.getBoundingClientRect();
                const lastRect = lastRvngCell.getBoundingClientRect();
                const containerRect = document.querySelector('.red-table').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.red-table').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.red-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style>
    /* Weather Card Styles */
.weather-card {
    background: #ffffff; /* white background */
    border: 2px solid #2e8b57; /* green outline */
    border-radius: 12px;
    padding: 20px;
    max-width: 500px;
    margin: 20px auto;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* Header */
.weather-header {
    border-bottom: 2px solid #90ee90; /* light green line */
    margin-bottom: 15px;
    padding-bottom: 5px;
}

.weather-team {
    font-size: 1.5rem;
    color: #2e8b57; /* green accent */
    margin: 0;
}

/* Content */
.weather-content {
    font-size: 0.95rem;
    line-height: 1.4;
    color: #333;
}

.weather-forecast {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    font-weight: bold;
}

.weather-icon {
    width: 40px;
    height: 40px;
}

/* Details */
.weather-detail {
    margin: 6px 0;
}

.label {
    font-weight: bold;
    color: #000000ff; /* green */
    margin-right: 6px;
}

.value {
    color: #444;
}
/* END WEATHER CSS */
    .border-red-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #B21E3D;
        border-radius: 15px;
        padding: 2px;
    padding: 0px 8px !important;
    }

    .border-red-outline-header h6 { 
        font-size: 10px;
        color: #6F1931;
        font-weight: 800;
    }

    .border-red-outline-header small { 
        /* font-size: 110% !important; */
        color : #6F1931;
    }

    .red-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .red-table table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .red-table thead tr,.site-foe { 
        background-color: #DCC699;
        border-bottom: 1px solid #DCC699;
        color: white;
    }
    .red-table table tbody tr .first-column {
        font-size: 9px;
        padding: 3px;
        background-color: #6F1931;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .red-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .red-table table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-red-solid-header { 
        background-color: #6F1931;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .red-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-red-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-red-wrapper .outline-tendencies {
        background-color: white;
        border: 1px solid #6F1931;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-red-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #DCC699;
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

    .tendecies-red-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    .tendecies-red-wrapper-table-between div {
        padding-inline: 5px;
    }

    

    .tendecies-red-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-red-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-red-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-red-solid-header-between div{ 
        padding-inline: 5px;
    }

   

    .border-red-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-red-solid-header-between-white-inside h6 { 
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

<!--RED BLUE TABLE OUTLINE COLOR-->
<div class="red-table">
    <div class="border-red-outline-header">
        <div>
            <h6>RUSH: 105</h6>
            <h6>OYPR: 3.5</h6>
            <h6>PASS: 223</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">FLORIDA ST SEMINOLES</h6>
            <small class="team_rank">2025 Wins 9.5  •  ACC  •  Rank #10</small>
        </div>

        <div>
            <h6>RUSH: 130</h6>
            <h6>DYPR: 3.9</h6>
            <h6>PASS: 233</h6>
        </div>
    </div>

    <table class="table_ou" id="floridatable">
        <thead>
            <tr>
                <th>SITE/FOE</th>
                <th class="categories-border-right-header" style="padding-inline: 0px !important;text-align: center !important;">RVNG</th>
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
                <td class="first-column">LONG ISLAND</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">Z0</td>
                <td class="categories-border-right">08/30</td>
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                <td></td>
            </tr>
          

            
        <tr>
                <td class="first-column">LONG ISLAND</td>
                <td class="categories-border-right">08/30</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">S FLORIDA</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">Z0</td>
                <td class="categories-border-right">09/06</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ LSU •</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">09/13</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">1-4 L5</td>
            </tr>
     <tr>
                <td class="first-column">@ Miami Fla</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">09/20</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;"></td>
                <td class="categories-border-right">09/27</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">TEXAS •</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">10/04</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Texas AM •</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">10/11</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">Miss State •</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">N2</td>
                <td class="categories-border-right">10/18</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;"></td>
                <td class="categories-border-right">10/25</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">GEORGIA •</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">Y4</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Kentucky •</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">1-7 L8</td>
            </tr>
     <tr>
                <td class="first-column">@ Ole Miss •</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">N3</td>
                <td class="categories-border-right">11/15</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
     <tr>
                <td class="first-column">TENNESSEE •</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">11/22</td>
                <td colspan="3" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">4-0 L4</td>
            </tr>
     <tr>
                <td class="first-column">FLORIDA ST</td>
                <td class="categories-border-right second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">11/29</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
            </tr>
            <tr  style="background-color: #6F1931;color: white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>
           
        
       
           
           
        </tbody>
    </table>
   
    <div class="tendencies-red-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;color:#6F1931">SEMINOLES ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-blue-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                @auth
                <h6>9-11</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav </h6>
                @auth
                <h6>2-8</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                @auth
                <h6>6-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                @auth
                <h6>0-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                @auth
                <h6>8-9</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Fav</h6>
                @auth
                <h6>2-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                @auth
                <h6>5-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
            <h6 style="margin-top:0px;">AwRvg</h6>
                @auth
                <h6>5-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                @auth
                <h6>11-10</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                @auth
                <h6>9-10</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                @auth
                <h6>11-14</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                @auth
                <h6>9-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
        </div> 
   </div>
</div>

<!--### RED BLUE TABLE SOLID COLOR-->
<div class="red-solid-table">
    <div class="border-red-solid-header">
        <h6 class="fourteen-px">SEMINOLES Q1 • ATS RESULTS GAMES 1-3 • 2022</h6>
        @auth
        <h6 class="fourteen-px">HOME: 0-0 • AWAY: 0-0 • FAVS: 0-0 • DOGS: 0-0</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-red-wrapper">
        <div>
            <img src="{{ asset('img/CFB_Helmets/Florida1.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>SEMINOLES Q5 TENDENCIES</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 Away Games</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 vs Foes w Revenge</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 Sub 500- WL</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center;">
                    <h6>0-0 DD Dogs</h6>
                </div>
            </div>
            
            <div style="flex: 0.3;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;">
                    <h6>2025 RESULTS</h6>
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

    <div class="tendencies-red-wrapper">
        <div class="outline-tendencies w-100">
            <h6>SEMINOLES ATS RESULTS VS ACC FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-red-wrapper-table-between">
        <div class="tendecies-red-wrapper-table-between-border">
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6>7-5</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6>2-4</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6>5-1</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6>2-7</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-red-wrapper-table-between-border">
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6>6-7</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6>1-2</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6>4-4</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6>4-4</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6>7-4</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6>2-7</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6>8-5</h6>
            </div>
            <div class="tendecies-red-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6>4-6</h6>
            </div>
        </div>
    </div>

    <div class="border-red-solid-header">
        <h6>SEMINOLES vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-red-solid-header-between mt-2">
            <div class="border-red-solid-header-between-white">
                <div class="border-red-solid-header-between-white-inside">
                    <h6>Home</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-red-solid-header-between-white">
                <div class="border-red-solid-header-between-white-inside">
                    <h6>Away</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>A Fav</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6>0-0</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-red-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6>0-0</h6>
                </div>
                <div class="border-red-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6>0-0</h6>
                </div>
            </div>
        </div>
    </div>
</div>
