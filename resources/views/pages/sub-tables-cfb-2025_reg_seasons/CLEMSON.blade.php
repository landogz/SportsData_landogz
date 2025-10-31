@if(!auth()->check())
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
/* Single overlay for entire RVNG column */
.light-red-light-blue-table-clemson {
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

.light-red-light-blue-table-clemson.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id clemsontable
        const table = document.querySelector('#clemsontable');
        if (table) {
            // Get the first RVNG cell (2nd column, first row)
            const firstRvngCell = table.querySelector('tbody tr:first-child td:last-child');
        const lastRvngCell = table.querySelector('tbody tr:last-child td:last-child');
            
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
                const containerRect = document.querySelector('.light-red-light-blue-table-clemson').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.light-red-light-blue-table-clemson').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.light-red-light-blue-table-clemson').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style>
    .border-light-red-light-blue-outline-header-clemson { 
        display: flex;
        justify-content: space-between;
        border: 1px solid black;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-light-red-light-blue-outline-header-clemson h6 { 
        font-size: 10px;
        color: #34297B;
        font-weight: 800;
    }

    .border-light-red-light-blue-outline-header-clemson small { 
        /* font-size: 80% !important; */
        color: #34297B;
    }

    .light-red-light-blue-table-clemson th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .light-red-light-blue-table-clemson table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .light-red-light-blue-table-clemson thead tr { 
        background-color: #F5821F;
        border-bottom: 1px solid #083050;
        color: white;
    }
    .light-red-light-blue-table-clemson table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #34297B;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .light-red-light-blue-table-clemson table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .light-red-light-blue-table-clemson table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-light-red-light-blue-solid-header-clemson { 
        background-color: #34297B;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .light-red-light-blue-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-light-red-light-blue-wrapper-clemson {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-light-red-light-blue-wrapper-clemson .outline-tendencies {
        background-color: transparent;
        border: 2px solid black;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-light-red-light-blue-wrapper-clemson .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #34297B;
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

    .tendecies-light-red-light-blue-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }


    .tendecies-light-red-light-blue-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-light-red-light-blue-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-light-red-light-blue-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-light-red-light-blue-solid-header-clemson-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-light-red-light-blue-solid-header-clemson-between div {
        padding-inline: 5px;
    } 

 

    .border-light-red-light-blue-solid-header-clemson-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-light-red-light-blue-solid-header-clemson-between-white-inside h6 { 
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

<!--light-red-light-blue TABLE OUTLINE COLOR-->
<div class="light-red-light-blue-table-clemson">
    <div class="border-light-red-light-blue-outline-header-clemson">
        <div>
            <h6>RUSH: 130</h6>
            <h6>OYPR: 4.3</h6>
            <h6>PASS: 279</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">CLEMSON TIGERS</h6>
            <small class="team_rank">2025 Wins 9.5  •  ACC  •  Rank #5</small>
        </div>

        <div>
            <h6>RUSH: 105</h6>
            <h6>DYPR: 3.3</h6>
            <h6>PASS: 218</h6>
        </div>
    </div>

    <table class="table_ou" id="clemsontable">
        <thead>
            <tr>
                <th>SITE/FOE</th>
                <th>DATE</th>
                <th>SU</th>
                <th>PF-PA</th>
                <th>LINE</th>
                <th>ROLE</th>
                <th style="text-align: center !important;">OU</th>
                <th colspan="2" class="categories-border-right-header" style="padding-inline: 0px !important;text-align: center !important;">RVNG</th>

            </tr>
        </thead>

        <tbody>
            
            <tr>
                <td class="first-column">LSU</td>
                <td class="categories-border-right">08/30</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>10-17</td>
                <td style="text-align: center;">&nbsp;&nbsp;-5'</td>
                <td class="categories-border-right">HFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-5'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">56'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
            
            <tr>
                       <td class="first-column">TROY</td>
                       <td class="categories-border-right">09/06</td>
                       @auth
                       <td class="categories-border-right" style="text-align: center !important;">W</td>
                       <td>27-16</td>
                       <td style="text-align: center;">&nbsp;&nbsp;-31'</td>
                       <td class="categories-border-right">HFL</td>
                       @else
                       <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                           <span style="font-size: 14px;">🔒</span>
                       </td>
                       <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                           <span style="font-size: 14px;">🔒</span>
                       </td>
                       <td style="text-align: center;">&nbsp;&nbsp;-31'</td>
                       <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                           <span style="font-size: 14px;">🔒</span>
                       </td>
                        @endauth
                    @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">51'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                    @else
                    <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 14px;">🔒</span>
                    </td>
                    @endauth
                    <td class="first-column" style="text-align: center !important;">Z</td>
                   </tr>
            
     <tr>
                <td class="first-column">@ Georgia Tech •</td>
                <td class="categories-border-right">09/13</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>21-24</td>
                <td style="text-align: center;">&nbsp;&nbsp;-3</td>
                <td class="categories-border-right">RFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-3</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">50'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N9</td>
            </tr>

            
     <tr>
                <td class="first-column">SYRACUSE •</td>
                <td class="categories-border-right">09/20</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>21-34</td>
                <td style="text-align: center;">&nbsp;&nbsp;-18</td>
                <td class="categories-border-right">HFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-18</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">55'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">TIE</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N6</td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">09/27</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>

            <tr>
                <td class="first-column">@ N Carolina •</td>
                <td class="categories-border-right">10/04</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-10</td>
                <td style="text-align: center;">&nbsp;&nbsp;-14'</td>
                <td class="categories-border-right">RFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-14'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">48</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">TIE</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N6</td>
            </tr>

            <tr>
                <td class="first-column">@ Boston Coll •</td>
                <td class="categories-border-right">10/11</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>41-10</td>
                <td style="text-align: center;">&nbsp;&nbsp;-14</td>
                <td class="categories-border-right">RFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-14</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">54</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
        
            
            <!-- START AUTOMATION -->
            @foreach ($teamStats as $stat)
              <tr>
                <td class="first-column">{{  $stat->team_name }} •</td>
                <td class="categories-border-right">{{ \Carbon\Carbon::parse($stat->created_at ?? $stat->created_at)->format('m/d') }}</td>
           <!--  MODIFIED FOR IDLE -->
                @if(Auth::check())
    
                    <td class="categories-border-right" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
                    <td>{{ $stat->points_summary }}</td>
                    <td style="text-align: center; white-space: pre;">{{ ($stat->game_line < 0) ? '  ' : '   ' }}{{ $stat->game_line }}</td>
                    <td class="categories-border-right">{{ $stat->RH }}{{ $stat->DF }}{{ $stat->WLP }}</td>

                @elseif(!Auth::check() && (int)$stat->team_id === 13510)
                
                    <td class="categories-border-right locked-table-cell" 
                        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
                        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 14px;"></span>
                    </td>
                    <td class="locked-table-cell" 
                        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
                        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 14px;"></span>
                    </td>
                    <td style="text-align: center;">&nbsp;&nbsp;</td>
                    <td class="categories-border-right locked-table-cell" 
                        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
                        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 14px;"></span>
                    </td>

                @else
                
                    <td class="categories-border-right locked-table-cell" 
                        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
                        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 14px;">🔒</span>
                    </td>
                    <td class="locked-table-cell" 
                        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
                        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 14px;">🔒</span>
                    </td>
                    <td style="text-align: center;">&nbsp;&nbsp;-12</td>
                    <td class="categories-border-right locked-table-cell" 
                        style="text-align: center !important; color: #6c757d; cursor: pointer;" 
                        onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 14px;">🔒</span>
                    </td>
                @endif
                <!-- END MODIFIED FOR IDLE -->

                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">{{ explode(' ', $stat->over_under_result ?? '')[0] ?? '' }}</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">
                            {{ 
                                $text = explode(' ', $stat->over_under_result ?? '')[1] ?? '',
                                ($text) ? (strtolower($text) === 'ovr' ? 'OVR' : (strtolower($text) === 'und' ? 'Und' : $text)) : ''
                            }}
                        </span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </td>
                @endauth

                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $stat->rvng }}</td>
            </tr>
            @endforeach
             <!-- END AUTOMATION -->

        <tr style="background-color: #34297B;color:white !important;">
                    <td class="first-column"></td>
                    <td style="color: white !important;">DATE</td>
                    <td colspan="2" style="color: white !important;">ATS SERIES</td>
                    <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
                    <td class="first-column" style="text-align: center !important;"></td>
                </tr>


       <!-- START AUTOMATION -->
    @forelse($games as $game)
        <tr>
                <td class="first-column">{{ $game->team_name }} •</td>
                <td class="categories-border-right">  {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                    <td colspan="2" style="color: black !important;">{{ $game->ats_series }}</td>
                <td colspan="3" style="color: black !important;">{{ $game->game_no_mrt }}</td>
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $game->rvng }}</td>
            </tr>
                   @empty
        
        @endforelse
<!--         
     <tr>
                <td class="first-column">SMU •</td>
                <td class="categories-border-right">10/18</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">10/25</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
     <tr>
                <td class="first-column">DUKE •</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y1</td>
            </tr>
     <tr>
                <td class="first-column">FLORIDA ST •</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="2" style="color: black !important;">3-1 L4H</td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N1</td>
     <tr>
                <td class="first-column">@ Louisville •</td>
                <td class="categories-border-right">11/14</td>
                <td colspan="2" style="color: black !important;">6-1 L7</td>
                <td colspan="3" style="color: black !important;">6-2 ATS Game Ten</td>
                <td class="first-column" style="text-align: center !important;">Y1</td>
            </tr>
     <tr>
                <td class="first-column">FURMAN</td>
                <td class="categories-border-right">11/22</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">5-0 ATS Game Eleven</td>
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
     <tr>
                <td class="first-column">@ S Carolina</td>
                <td class="categories-border-right">11/29</td>
                <td colspan="2" style="color: black !important;">4-0 L4A</td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y1</td>
            </tr>
        -->

        </tbody>
    </table>

    <div class="tendencies-light-red-light-blue-wrapper-clemson"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">TIGERS ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-light-red-light-blue-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                @auth
                <h6>8-8</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                @auth
                <h6>8-8</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                @auth
                <h6>0-0</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                @auth
                <h6>0-1</h6>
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
                <h6>11-11</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">  A Fav</h6>
                @auth
                <h6>10-9</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;"> A Dog</h6>
                @auth
                <h6>1-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                @auth
                <h6>7-8</h6>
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
                <h6>12-18</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                @auth
                <h6>8-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                @auth
                <h6>15-13</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                @auth
                <h6>4-7</h6>
                
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
        </div> 
   </div>
</div>

<!--### light-red-light-blue TABLE SOLID COLOR-->
<div class="light-red-light-blue-solid-table">
    <div class="border-light-red-light-blue-solid-header-clemson">
        <h6 class="fourteen-px">TIGERS Q3 • ATS RESULTS Games 7-9 • 2022</h6>
        @auth
        <h6 class="fourteen-px">HOME: 1-3 • AWAY: 2-3 • FAVS: 2-6 • DOGS: 1-0</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-light-red-light-blue-wrapper-clemson" style="padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/clemson.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; margin-bottom: 5px;">
                    <h6>TIGERS Q3 TENDENCIES</h6>
                </div>

                <!-- OLD DATA COMMENTED OUT
                <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px;">
                    <h6>4-1 off Su Loss</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px;">
                    <h6>3-9 vs New Foe ( Ø rvg L3Y)</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px;">
                    <h6>1-6 vs SEC</h6>
                </div>
                -->
                
                <!-- G1 Tendencies Data -->
                <div id="clemson-tendencies-g1-data">
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:22px;">8-0 aft 35+ pts & Under Result</h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:22px;">5-17 Ø SuW vs F Ø $Fav Win</h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:22px;">10-2 Ou vs Foe scor'd 30+ pts</h6>
                        </div>


                </div>

                <!-- G2 Tendencies Data -->
                <div id="clemson-tendencies-g2-data" style="display: none;">
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:22px;"></h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:22px;"></h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:22px;"></h6>
                        </div>
                </div>
            </div>
            
            @auth
            <div style="flex: 0.3;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;margin-bottom: 5px;">
                    <h6>2025 RESULTS</h6>
                </div>

                <!-- G1 and G2 Columns -->
                <div style="display: flex; gap: 20px;">
                    <!-- G1 Column -->
                    <div id="clemson-g1-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex clemson-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 0px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsClemson('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                        </div>
                   
                        
                        <!-- Data Rows for G1 -->
                        <div id="clemson-g1-data" class="tendecies-score-data-flex" style="justify-content: center;    margin-top: 7px;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6> 
                        </div>
                        
                        <div id="clemson-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;margin: 2px 0px;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6> 
                        </div>
                        
                        <div id="clemson-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;margin: 2px 0px;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6> 
                        </div>
                    </div>
                    
                    <!-- G2 Column -->
                    <div id="clemson-g2-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex clemson-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsClemson('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                        </div>
                        
                        
                        <!-- Data Rows for G2 -->
                        <div id="clemson-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6> 
                        </div>
                        
                        <div id="clemson-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6> 
                        </div>
                        
                        <div id="clemson-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6> 
                        </div>
                        
                    </div>
                </div>

            </div>
            @else
            <div class="locked-content" style="flex: 0.3; cursor: pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                    <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">🔒</span>
                        <span>Login Required</span>
                    </h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">Sign in to view</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">2025 results</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">and data</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">🔒</h6>
                </div>
            </div>
            @endauth
        </div>
    </div>

    <div class="tendencies-light-red-light-blue-wrapper-clemson">
        <div class="outline-tendencies w-100">
            <h6>TIGERS ATS RESULTS vs ACC FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-light-red-light-blue-wrapper-table-between">
        <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Home</h6>
                @auth
                <h6>7-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H Fav</h6>
                @auth
                <h6>7-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H Dog</h6>
                @auth
                <h6>0-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6> H vRvg</h6>
                @auth
                <h6>4-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Away</h6>
                @auth
                <h6>6-8</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>A Fav</h6>
                @auth
                <h6>4-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>A Dog</h6>
                @auth
                    <h6>0-0</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                @auth
                    <h6>0-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                @auth
                    <h6>4-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                @auth
                    <h6>6-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                @auth
                    <h6>7-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                @auth
                    <h6>4-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-light-red-light-blue-solid-header-clemson" style="background-color:#F5821F !important;">
        <h6>TIGERS vs CFB Playoff teams 2014</h6>

        
        <div class="border-light-red-light-blue-solid-header-clemson-between mt-2">
            <div class="border-light-red-light-blue-solid-header-clemson-between-white">
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>Home</h6>
                    @auth
                        <h6>5-4</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>H Fav</h6>
                    @auth
                        <h6>3-3</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>H Dog</h6>
                    @auth
                        <h6>1-1</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>H vRvg</h6>
                    @auth
                        <h6>3-1</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
            </div>
          
            <div class="vr-custom-for-table"></div>
            <div class="border-light-red-light-blue-solid-header-clemson-between-white">
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>Away</h6>
                    @auth
                        <h6>11-8</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>A&nbsp;Fav</h6>
                    @auth
                        <h6>5-5</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>A Dog</h6>
                    @auth
                        <h6>6-3</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>AwRvg</h6>
                    @auth
                        <h6>4-0</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
            <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>Off Win</h6>
                    @auth
                        <h6>13-9</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>Off Loss</h6>
                    @auth
                        <h6>2-0</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>vs Conf</h6>
                    @auth
                        <h6>6-4</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-light-red-light-blue-solid-header-clemson-between-white-inside">
                    <h6>Vs NConf</h6>
                    @auth
                        <h6>9-7</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
            </div>
        </div>
        
        

        
    </div>
</div>

<script>
function toggleColumnsClemson(selectedColumn) {
    const g1Data = document.getElementById('clemson-g1-data');
    const g1Data2 = document.getElementById('clemson-g1-data-2');
    const g1Data3 = document.getElementById('clemson-g1-data-3');
    const g2Data = document.getElementById('clemson-g2-data');
    const g2Data2 = document.getElementById('clemson-g2-data-2');
    const g2Data3 = document.getElementById('clemson-g2-data-3');
    
    // Tendencies data
    const tendenciesG1Data = document.getElementById('clemson-tendencies-g1-data');
    const tendenciesG2Data = document.getElementById('clemson-tendencies-g2-data');
    
    if (selectedColumn === 'g1') {
        g1Data.style.display = 'flex';
        g1Data2.style.display = 'flex';
        g1Data3.style.display = 'flex';
        g2Data.style.display = 'none';
        g2Data2.style.display = 'none';
        g2Data3.style.display = 'none';
        
        // Show G1 tendencies, hide G2 tendencies
        tendenciesG1Data.style.display = 'block';
        tendenciesG2Data.style.display = 'none';
    } else if (selectedColumn === 'g2') {
        g2Data.style.display = 'flex';
        g2Data2.style.display = 'flex';
        g2Data3.style.display = 'flex';
        g1Data.style.display = 'none';
        g1Data2.style.display = 'none';
        g1Data3.style.display = 'none';
        
        // Show G2 tendencies, hide G1 tendencies
        tendenciesG2Data.style.display = 'block';
        tendenciesG1Data.style.display = 'none';
    }
}
document.addEventListener('DOMContentLoaded', function() { 
    // Only call toggleColumnsClemson if user is logged in and elements exist
    @auth
    const g1Data = document.getElementById('clemson-g1-data');
    if (g1Data) {
        toggleColumnsClemson('g1');
    }
    @endauth
});
</script>
