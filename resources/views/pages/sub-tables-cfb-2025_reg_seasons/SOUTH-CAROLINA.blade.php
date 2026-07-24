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
.purple-yellow-scarolina-table-scarolina {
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

.purple-yellow-scarolina-table-scarolina.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id southcarolinatable
        const table = document.querySelector('#southcarolinatable');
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
                const containerRect = document.querySelector('.purple-yellow-scarolina-table-scarolina').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.purple-yellow-scarolina-table-scarolina').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.purple-yellow-scarolina-table-scarolina').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style>
    .border-purple-yellow-scarolina-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #8AA1B8;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-purple-yellow-scarolina-outline-header h6 { 
        font-size: 10px;
        color: black;
        font-weight: 800;
    }

    .border-purple-yellow-scarolina-outline-header small { 
        /* font-size: 80% !important; */
        color: black;
    }

    .purple-yellow-scarolina-table-scarolina th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .purple-yellow-scarolina-table-scarolina table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .purple-yellow-scarolina-table-scarolina thead tr { 
        background-color: black;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }
    .purple-yellow-scarolina-table-scarolina table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #840F06;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .purple-yellow-scarolina-table-scarolina table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .purple-yellow-scarolina-table-scarolina table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-purple-yellow-scarolina-solid-header { 
        background-color: black;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .purple-yellow-scarolina-solid-table-scarolina h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-purple-yellow-scarolina-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-purple-yellow-scarolina-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #8AA1B8;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-purple-yellow-scarolina-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: black;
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

    .tendecies-purple-yellow-scarolina-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    

    .tendecies-purple-yellow-scarolina-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-purple-yellow-scarolina-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-purple-yellow-scarolina-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-purple-yellow-scarolina-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-purple-yellow-scarolina-solid-header-between div {
        padding-inline: 5px;
    } 

  

    .border-purple-yellow-scarolina-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-purple-yellow-scarolina-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }

    .tendecies-green-yellow-wrapper-table-between {
    display: flex;
    justify-content: center;
    /* padding-inline: 20px; */
    margin: 0.5rem 0 1rem;
}

.team_name{
        font-size:13px !important;
    }
    .team_rank{
        font-size:12px !important;
    }
    @media (max-width: 768px) {
        #gameinsights-container-scarolina {
            margin: 60px 0 26px !important;
        }
    }
</style>

<!--purple-yellow-scarolina TABLE OUTLINE COLOR-->
<div class="purple-yellow-scarolina-table-scarolina">
    <div class="border-purple-yellow-scarolina-outline-header">
        <div>
            @auth
            <h6>RUSH: {{ $rushingStats['home_rush'] ?? '98' }}</h6>
            <h6>OYPR: {{ $rushingStats['home_oypr'] ?? '2.8' }}</h6>
            <h6>PASS: {{ $rushingStats['home_pass'] ?? '202' }}</h6>
            @else
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RUSH: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">OYPR: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PASS: 🔒</h6>
            @endauth
        </div>

        <div class="title_align">
            <h6 class="team_name">SOUTH CAROLINA GAMECOCKS</h6>
            <small class="team_rank">{{ $rushingStats['year_record'] ?? '2025 Wins 7.5  •  SEC  •  Rank #11' }}</small>
        </div>

        <div>
            @auth
            <h6>RUSH: {{ $rushingStats['away_rush'] ?? '165' }}</h6>
            <h6>DYPR: {{ $rushingStats['away_dypr'] ?? '4.4' }}</h6>
            <h6>PASS: {{ $rushingStats['away_pass'] ?? '188' }}</h6>
            @else
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RUSH: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">DYPR: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PASS: 🔒</h6>
            @endauth
        </div>
    </div>

    <table class="table_ou" id="southcarolinatable">
        <thead>
            <tr>
                <th>SITE/FOE</th>
                <th>DATE</th>
                <th>SU</th>
                <th>PF-PA</th>
                <th>LINE</th>
                <th>ROLE</th>
                <th style="text-align: center !important;">OU</th>
                <th class="first-column" style="padding-inline: 0px !important;text-align: center !important;">RVNG</th>

            </tr>
        </thead>

        <tbody>
            
            <tr>
                <td class="first-column">vs Va Tech</td>
                <td class="categories-border-right">08/31</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>24-11</td>
                <td style="text-align: center;">&nbsp;&nbsp;-7</td>
                <td class="categories-border-right">HFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-7</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">52</span>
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
                <td class="first-column">SC STATE</td>
                <td class="categories-border-right">09/06</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-10</td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right"></td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;"></td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td></td>
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
            
     <tr>
                <td class="first-column">VANDERBILT •</td>
                <td class="categories-border-right">09/13</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>7-31</td>
                <td style="text-align: center;">&nbsp;&nbsp;-3'</td>
                <td class="categories-border-right">HFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-3'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">48'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N16</td>
            </tr>
            
     <tr>
                <td class="first-column">@ Missouri •</td>
                <td class="categories-border-right">09/20</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20-29</td>
                <td style="text-align: center;">&nbsp;&nbsp;&nbsp;10</td>
                <td class="categories-border-right">RDW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;&nbsp;10</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">48'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr>
            
     <tr>
                <td class="first-column">KENTUCKY •</td>
                <td class="categories-border-right">09/27</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>35-13</td>
                <td style="text-align: center;">&nbsp;&nbsp;-6'</td>
                <td class="categories-border-right">HFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-6'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">46'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N3</td>
            </tr>
               
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">10/04</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
            <tr>
                <td class="first-column">@ Lsu •</td>
                <td class="categories-border-right">10/11</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>10-20</td>
                <td style="text-align: center;">&nbsp;&nbsp;&nbsp;9</td>
                <td class="categories-border-right">RDL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;&nbsp;9</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">45</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Y8</td>
            </tr>
            
 
            
            <!-- START AUTOMATION -->
            @foreach ($teamStats as $stat)
              <tr>
                <td class="first-column">{{  $stat->team_name }} </td>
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


        <tr style="background-color: black;color: white;">
            <td style="color: white !important;"></td>
                <td style="color: white !important;">DATE</td>
                
                <td colspan="2" style="color: white !important;">ATS SERIES</td>
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
                <td class="first-column"></td>
            
            </tr>

            

       <!-- START AUTOMATION -->
    @forelse($games as $game)
        <tr>
                <td class="first-column">{{ $game->team_name }} </td>
                <td class="categories-border-right">  {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                    <td colspan="2" style="color: black !important;">{{ $game->ats_series }}</td>
                <td colspan="3" style="color: black !important;">{{ $game->game_no_mrt }}</td>
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $game->rvng }}</td>
            </tr>
                   @empty
        
        @endforelse
<!--    
     <tr>
                <td class="first-column">OKLAHOMA •</td>
                <td class="categories-border-right">10/18</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr>
     <tr>
                <td class="first-column">ALABAMA •</td>
                <td class="categories-border-right">10/25</td>
                <td colspan="2" style="color: black !important;">5-1 L6</td>
                <td colspan="3" style="color: black !important;">9-0 ATS Game Eight</td>
                <td class="first-column" style="text-align: center !important;">Y2</td>
            </tr>
     <tr>
                <td class="first-column">@ Ole Miss •</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y2</td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Texas AM •</td>
                <td class="categories-border-right">11/15</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">1-5 ATS Game Ten</td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr>
     <tr>
                <td class="first-column">COASTAL CARO</td>
                <td class="categories-border-right">11/22</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
     <tr>
                <td class="first-column">CLEMSON</td>
                <td class="categories-border-right">11/29</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">2-6 ATS Game Twelve</td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr> -->

        </tbody>
    </table>
    <div class="tendencies-purple-yellow-scarolina-wrapper"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">GAMECOCKS ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-green-yellow-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                @auth
                <h6>13-10</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                @auth
                @auth
                <h6>8-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                @auth
                <h6>5-4</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                @auth
                @auth
                <h6>3-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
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
                <h6>11-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Fav</h6>
                @auth
                <h6>2-0</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                @auth
                <h6>8-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                @auth
                @auth
                <h6>4-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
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
                <h6>12-11</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                @auth
                @auth
                <h6>11-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                @auth
                <h6>13-13</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                @auth
                <h6>9-4</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
        </div> 
   </div>

   
     
     @if(env('ENABLE_HEADERS', 1) != 0 || !Auth::check())
     <!-- Always visible headers -->
     <div style="margin: 20px 0;">
         <!-- Left Header - Weather -->
         <div class="sports-data-header table-contents-header collapsed" onclick="{{ ((isset($margins) && $margins && count($margins) > 0) || (isset($injuries) && $injuries && count($injuries['injured_players']) > 0)) ? 'toggleWeatherContentSouthCarolina()' : '' }}" style="padding: 20px 0px;background-image: url(/img/division.png); margin-bottom: 10px;">
             <h2 style="padding-top: 0px; font-size: 19px;">Game Weather</h2>
            <div class="collapse-arrow" style="width: 25px;height: 25px;top: 51%;"></div>
        </div>
         
     </div>
     @endif
     
     <!-- Weather Content -->
     <div id="weather-content-south-carolina" class="collapsible-content" style="display: none;">
             <div class="row justify-content-center">
                 <div class="col-md-12">
                 <div id="weather-container-south-carolina" class="text-center">
                         <div class="d-flex justify-content-center align-items-center mb-3">
                             <div class="spinner-border text-primary" role="status">
                                 <span class="visually-hidden">Loading...</span>
                             </div>
                         </div>
                         <p class="text-muted">Loading weather data...</p>
                 </div>
             </div>
         </div>
    </div>


</div>

<!--### purple-yellow-scarolina TABLE SOLID COLOR-->
<div class="purple-yellow-scarolina-solid-table-scarolina">
    <div class="border-purple-yellow-scarolina-solid-header">
        <h6 class="fourteen-px">GAMECOCKS {{ $boxes['q4']['title'] ?? 'Q5 • ATS RESULTS Games 10-12 • 2022' }}</h6>
        @auth
        <h6 class="fourteen-px">HOME: {{ $boxes['q4']['home'] ?? '4-2' }} • AWAY: {{ $boxes['q4']['away'] ?? '2-1' }} • FAVS: {{ $boxes['q4']['favs'] ?? '3-1' }} • DOGS: {{ $boxes['q4']['dogs'] ?? '3-2' }}</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-purple-yellow-scarolina-wrapper" style="padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/scarolina.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        @php
            // Normalize tendencies data structure
            $tendenciesData = isset($tendencies['data']) ? $tendencies['data'] : $tendencies;
            $defaultGtendy = isset($tendencies['gtendy']) ? strtolower($tendencies['gtendy']) : 'g1';
        @endphp
        @auth
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 1;">

            <table cellspacing="0" cellpadding="6">
                <thead>
                    <tr>
                        <th colspan="1" width="100%" style="padding-bottom: 0px;margin-bottom: 0px;">
                            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;    margin-bottom: 0px;" onclick="toggleColumnsSouthCarolina('g3')">
                            <h6>GAMECOCKS Q5 TENDENCIES</h6>
                            </div>
                        </th>
                        <th colspan="2"  style="padding-bottom: 0px;margin-bottom: 0px;">
                            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;    margin-bottom: 0px;">
                            <h6>2025 RESULTS</h6>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                        <th>
                            <div class="tendecies-score-data-flex south-carolina-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsSouthCarolina('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                            </div>
                        </th>
                        <th>
                            <div class="tendecies-score-data-flex south-carolina-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsSouthCarolina('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody >
                        <tr>
                            <td width="100%" style="position: relative; padding: 4px 0;">
                            <div class="tendency-bracket-wrapper">
                                @if(!empty($tendenciesData) && isset($tendenciesData['g1'][0]['active']) && $tendenciesData['g1'][0]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g1" data-row="1">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g1-description-1" style="margin-top: 0px;">{{ $tendenciesData['g1'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="1">
                                    <h6 id="south-carolina-g1-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][0]['description'])) ? $tendenciesData['g1'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][0]['active']) && $tendenciesData['g2'][0]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="1">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g2-description-1" style="margin-top: 0px;">{{ $tendenciesData['g2'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="1">
                                    <h6 id="south-carolina-g2-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][0]['description'])) ? $tendenciesData['g2'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][0]['active']) && $tendenciesData['g3'][0]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="1">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g3-description-1" style="margin-top: 0px;">{{ $tendenciesData['g3'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="1">
                                    <h6 id="south-carolina-g3-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][0]['description'])) ? $tendenciesData['g3'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="south-carolina-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][0]['image_url']) && !empty($tendenciesData['g1'][0]['image_url'])) ? $tendenciesData['g1'][0]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right" ></h6>
                            </div>
                            <div id="south-carolina-g3-data" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][0]['image_url']) && !empty($tendenciesData['g3'][0]['image_url'])) ? $tendenciesData['g3'][0]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right" ></h6>
                            </div>
                            </td>
                            <td>
                                <div id="south-carolina-g2-data" class="tendecies-score-data-flex" style="justify-content: center;">
                                    <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][0]['image_url']) && !empty($tendenciesData['g2'][0]['image_url'])) ? $tendenciesData['g2'][0]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td width="100%" style="position: relative; padding: 4px 0;">
                            <div class="tendency-bracket-wrapper">
                                @if(!empty($tendenciesData) && isset($tendenciesData['g1'][1]['active']) && $tendenciesData['g1'][1]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g1" data-row="2">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g1-description-2" style="margin-top: 0px;">{{ $tendenciesData['g1'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="2">
                                    <h6 id="south-carolina-g1-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][1]['description'])) ? $tendenciesData['g1'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][1]['active']) && $tendenciesData['g2'][1]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="2">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g2-description-2" style="margin-top: 0px;">{{ $tendenciesData['g2'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="2">
                                    <h6 id="south-carolina-g2-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][1]['description'])) ? $tendenciesData['g2'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][1]['active']) && $tendenciesData['g3'][1]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="2">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g3-description-2" style="margin-top: 0px;">{{ $tendenciesData['g3'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="2">
                                    <h6 id="south-carolina-g3-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][1]['description'])) ? $tendenciesData['g3'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="south-carolina-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][1]['image_url']) && !empty($tendenciesData['g1'][1]['image_url'])) ? $tendenciesData['g1'][1]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            <div id="south-carolina-g3-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][1]['image_url']) && !empty($tendenciesData['g3'][1]['image_url'])) ? $tendenciesData['g3'][1]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            </td>
                            <td>
                                <div id="south-carolina-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                                    <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][1]['image_url']) && !empty($tendenciesData['g2'][1]['image_url'])) ? $tendenciesData['g2'][1]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td width="100%" style="position: relative; padding: 4px 0;">
                            <div class="tendency-bracket-wrapper">
                                @if(!empty($tendenciesData) && isset($tendenciesData['g1'][2]['active']) && $tendenciesData['g1'][2]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g1" data-row="3">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g1-description-3" style="margin-top: 0px;">{{ $tendenciesData['g1'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="3">
                                    <h6 id="south-carolina-g1-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][2]['description'])) ? $tendenciesData['g1'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][2]['active']) && $tendenciesData['g2'][2]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="3">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g2-description-3" style="margin-top: 0px;">{{ $tendenciesData['g2'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="3">
                                    <h6 id="south-carolina-g2-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][2]['description'])) ? $tendenciesData['g2'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][2]['active']) && $tendenciesData['g3'][2]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="3">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="south-carolina-g3-description-3" style="margin-top: 0px;">{{ $tendenciesData['g3'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="3">
                                    <h6 id="south-carolina-g3-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][2]['description'])) ? $tendenciesData['g3'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="south-carolina-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][2]['image_url']) && !empty($tendenciesData['g1'][2]['image_url'])) ? $tendenciesData['g1'][2]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            <div id="south-carolina-g3-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][2]['image_url']) && !empty($tendenciesData['g3'][2]['image_url'])) ? $tendenciesData['g3'][2]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            </td>
                            <td>                                
                                <div id="south-carolina-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                                    <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][2]['image_url']) && !empty($tendenciesData['g2'][2]['image_url'])) ? $tendenciesData['g2'][2]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                                </div>
                            </td>
                        </tr>
                </tbody>


                </table>


            </div>
         
        </div>
        @else
        <div class="locked-content" style="cursor: pointer; width: 100%;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px;">🔒</span>
                    <span>Login Required</span>
                </h6>
            </div>

            <!-- Data Rows -->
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

    <div class="tendencies-purple-yellow-scarolina-wrapper">
        <div class="outline-tendencies w-100">
            <h6>GAMECOCKS ATS RESULTS VS SEC FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-purple-yellow-scarolina-wrapper-table-between">
        <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-border">
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>Home</h6>
                @auth
                @auth
                <h6>9-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>H Fav</h6>
                @auth
                    @auth
                    <h6>4-3</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>H Dog</h6>
                @auth
                <h6>5-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                @auth
                    @auth
                    <h6>6-4</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-border">
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>Away</h6>
                @auth
                <h6>9-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>A Fav</h6>
                @auth
                <h6>2-0</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>A Dog</h6>
                @auth
                <h6>6-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                @auth
                    @auth
                    <h6>2-3</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>Home off Away</h6>
                @auth
                <h6>7-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>2nd BB H</h6>
                @auth
                <h6>6-4</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                @auth
                @auth
                <h6>9-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-purple-yellow-scarolina-wrapper-table-between-inside">
                <h6>2 BB A</h6>
                @auth
                <h6>2-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-purple-yellow-scarolina-solid-header" style="background-color:black;">
        <h6>GAMECOCKS vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-purple-yellow-scarolina-solid-header-between mt-2">
            <div class="border-purple-yellow-scarolina-solid-header-between-white">
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>Home</h6>
                    @auth
                    <h6>1-5</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>H Fav</h6>
                    @auth
                    <h6>0-0</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>H Dog</h6>
                    @auth
                    <h6>1-5</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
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
            <div class="border-purple-yellow-scarolina-solid-header-between-white">
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>Away</h6>
                    @auth
                    @auth
                    <h6>2-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>A&nbsp;Fav</h6>
                    @auth
                    <h6>0-0</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>A Dog</h6>
                    @auth
                    @auth
                    <h6>2-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>AwRvg</h6>
                    @auth
                    @auth
                    <h6>2-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
            <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>Off Win</h6>
                    @auth
                    @auth
                    <h6>3-4</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>Off Loss</h6>
                    @auth
                    <h6>0-3</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>vs Conf</h6>
                    @auth
                    <h6>3-7</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-purple-yellow-scarolina-solid-header-between-white-inside">
                    <h6>Vs NConf</h6>
                    @auth
                    <h6>0-0</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
            </div>
        </div>
    </div>


    
    @if(env('ENABLE_HEADERS', 1) != 0 || !Auth::check())
    <!-- Always visible headers -->
    <div style="margin: 30px 0 26px;">
         
         <!-- Right Header - Additional Data -->
         <div class="sports-data-header table-contents-header collapsed" onclick="{{ ((isset($margins) && $margins && count($margins) > 0) || (isset($injuries) && $injuries && count($injuries['injured_players']) > 0)) ? 'toggleRightSideContentSouthCarolina()' : '' }}" style="padding: 20px 0px;background-image: url(/img/division.png);">
             <h2 style="padding-top: 0px; font-size: 19px;">Game Insights</h2>
             <div class="collapse-arrow" style="width: 25px;height: 25px;top: 51%;"></div>
         </div>
     </div>
     @endif
    <div id="rightsidehere_south-carolina" style="display: none;">
        <div class="professional-weather-card">
            <div class="weather-card-header">
                <h5 class="text-dark mb-2 text-center" style="font-weight: 600; font-size: 1.1rem;">
                    <i class="fas fa-hospital-user me-2"></i> Injuries - South Carolina
                </h5>
            </div>
            <div class="text-center">
                @if(isset($injuries) && $injuries && count($injuries['injured_players']) > 0)

                <div class="injuries-list" style="max-height: {{ count($injuries['injured_players']) > 3 ? '120px' : 'auto' }}; overflow-y: {{ count($injuries['injured_players']) > 3 ? 'auto' : 'visible' }};">
                        @foreach($injuries['injured_players'] as $player)
                            <div class="injury-item mb-2" style="padding: 1px 12px; background: #f8f9fa; border-radius: 4px; border-left: 3px solid #dc3545;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span style="font-weight: 600; color: #333;">{{ $player['name'] }}</span>
                                        <span style="color: #666; margin-left: 8px;">{{ $player['position'] }}</span>
                                    </div>
                                    <div>
                                        @php
                                            $statusClass = 'text-muted';
                                            if($player['status'] == 'Out') $statusClass = 'text-danger';
                                            elseif($player['status'] == 'Doubtful') $statusClass = 'text-warning';
                                            elseif($player['status'] == 'Questionable') $statusClass = 'text-info';
                                            elseif($player['status'] == 'Probable') $statusClass = 'text-success';
                                        @endphp
                                        <span class="{{ $statusClass }}" style="font-size: 0.9rem; font-weight: 500;">
                                            {{ $player['status'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- <div class="mt-2 pt-2" style="border-top: 1px solid #e0e0e0;">
                        <div class="text-center">
                            <small class="text-muted" style="font-size: 0.8rem;">
                                Total: {{ $injuries['total_injured'] }} injured players
                            </small>
                        </div>
                    </div> -->
                @else
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">No current injury reports.</p>
                @endif
            </div>
        </div>
        <div class="professional-weather-card">
            <div class="weather-card-header">
                <div class="text-center">
                    @if(isset($margins) && $margins && count($margins) > 0)
                        <div class="margins-list" style="max-height: 150px; overflow-y: auto;">
                            @foreach($margins as $margin)
                                <div class="margin-line">
                                    <div class="margin-rating">
                                        @if($margin['rating'] == 'Pass')
                                            <span class="pass-badge">PASS</span>
                                        @else
                                            <span class="rating-number">{{ $margin['rating'] }}</span>
                                            <div class="stars" @if($margin['rating'] == 2) style="flex-direction: column;" @endif>
                                                @for($i = 1; $i <= $margin['rating']; $i++)
                                                    <i class="fas fa-star"></i>
                                                @endfor
                                            </div>
                                        @endif
                                    </div>
                                    
                                    @if($margin['team_logo'] && $margin['team_logo'] != '')
                                        <img src="{{ $margin['team_logo'] }}" alt="Team Logo" class="team-logo">
                                    @else
                                        <div class="team-logo-fallback">SC</div>
                                    @endif
                                    
                                    <div class="margin-title">
                                        {{ $margin['title'] }}
                                    </div>
                                    
                                    <div class="result-badge result-{{ strtolower($margin['result']) }}">
                                        <img src="/img/adds/{{ $margin['image_display'] }}" alt="{{ $margin['result'] }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">No margin data available.</p>
                    @endif
                </div>

                @if(isset($margins) && $margins && count($margins) > 0)
                    @foreach($margins as $margin)
                        <div class="margin-synopsis">
                            @php
                                $synopsis = $margin['synopsis'];
                                $firstParagraph = '';
                                $remainingContent = '';
                                
                                // Extract first <p> tag
                                if (preg_match('/<p[^>]*>(.*?)<\/p>/s', $synopsis, $matches)) {
                                    $firstParagraph = '<p>' . $matches[1] . '</p>';
                                    $remainingContent = str_replace($matches[0], '', $synopsis);
                                }
                            @endphp
                            
                                    {!! $firstParagraph !!}
                                    @if(trim($remainingContent) != '')
                                        <button class="btn btn-outline-primary btn-sm continue-reading-btn" 
                                                onclick="showSynopsisModal({{ $margin['id'] }}, '{{ $margin['title'] }}', 'synopsisModal', 'synopsisContent')" 
                                                data-synopsis="{{ htmlspecialchars($margin['synopsis'], ENT_QUOTES, 'UTF-8') }}"
                                                data-rating="{{ $margin['rating'] }}"
                                                data-team-logo="{{ $margin['team_logo'] }}"
                                                data-result="{{ $margin['result'] }}"
                                                data-image-display="{{ $margin['image_display'] }}"
                                                style="
                                                    margin-top: 8px;
                                                    font-size: 0.8rem;
                                                    padding: 4px 12px;
                                                    border-radius: 20px;
                                                    font-weight: 500;
                                                    transition: all 0.2s ease;
                                                    border: 1px solid #007bff;
                                                    background: transparent;
                                                    color: #007bff;
                                                "
                                                onmouseover="this.style.background='#007bff'; this.style.color='white'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 2px 8px rgba(0,123,255,0.3)';"
                                                onmouseout="this.style.background='transparent'; this.style.color='#007bff'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                            <i class="fas fa-arrow-right me-1"></i>Continue Reading
                                        </button>
                                    @endif
                        </div>
                    @endforeach
                @endif
            </div>
           
        </div>
</div>

</div>

<script>

       // Initialize with G1 active by default
       document.addEventListener('DOMContentLoaded', function() {
    
    loadTeamWeather(50, 'South Carolina','weather-container-south-carolina');
    
    // Only call toggleColumnsSouthCarolina if user is logged in and elements exist
    @auth
    toggleColumnsSouthCarolina('{{ $defaultGtendy }}');
    @endauth
   
});

// Hide and float containers on load, and handle resize/scroll (mirrors TEXAS implementation)
document.addEventListener('DOMContentLoaded', function() {
    // Hide containers on first load
    const weatherContent = document.getElementById('weather-content-south-carolina');
    const rightSideContent = document.getElementById('rightsidehere_south-carolina');
    
    if (weatherContent) {
        weatherContent.style.display = 'none';
        weatherContent.style.visibility = 'hidden';
    }
    if (rightSideContent) {
        rightSideContent.style.display = 'none';
        rightSideContent.style.visibility = 'hidden';
    }
    
    // Make containers float (but keep them hidden) - desktop only
    if (window.innerWidth > 768) {
        makeContainersFloatSouthCarolina();
    } else {
        // On mobile, ensure containers use static positioning and reset all floating styles
        if (weatherContent) {
            weatherContent.style.position = 'static';
            weatherContent.style.top = 'auto';
            weatherContent.style.left = 'auto';
            weatherContent.style.width = 'auto';
            weatherContent.style.zIndex = 'auto';
            weatherContent.style.maxHeight = 'none';
            weatherContent.style.overflowY = 'visible';
            weatherContent.style.overflowX = 'visible';
            weatherContent.style.background = 'transparent';
            weatherContent.style.borderRadius = '0';
            weatherContent.style.boxShadow = 'none';
        }
        if (rightSideContent) {
            rightSideContent.style.position = 'static';
            rightSideContent.style.top = 'auto';
            rightSideContent.style.left = 'auto';
            rightSideContent.style.width = 'auto';
            rightSideContent.style.zIndex = 'auto';
            rightSideContent.style.maxHeight = 'none';
            rightSideContent.style.overflowY = 'visible';
            rightSideContent.style.overflowX = 'visible';
            rightSideContent.style.background = 'transparent';
            rightSideContent.style.borderRadius = '0';
            rightSideContent.style.boxShadow = 'none';
        }
    }
    
    // Ensure they stay hidden after floating setup
    setTimeout(function() {
        if (weatherContent) {
            weatherContent.style.display = 'none';
            weatherContent.style.visibility = 'hidden';
        }
        if (rightSideContent) {
            rightSideContent.style.display = 'none';
            rightSideContent.style.visibility = 'hidden';
        }
    }, 100);
    
    // Recalculate positions on window resize
    window.addEventListener('resize', function() {
        const weatherContent = document.getElementById('weather-content-south-carolina');
        const rightSideContent = document.getElementById('rightsidehere_south-carolina');
        
        // If switching to mobile, reset all positioning styles
        if (window.innerWidth <= 768) {
            if (weatherContent) {
                weatherContent.style.position = 'static';
                weatherContent.style.top = 'auto';
                weatherContent.style.left = 'auto';
                weatherContent.style.width = 'auto';
                weatherContent.style.zIndex = 'auto';
                weatherContent.style.maxHeight = 'none';
                weatherContent.style.overflowY = 'visible';
                weatherContent.style.overflowX = 'visible';
                weatherContent.style.background = 'transparent';
                weatherContent.style.borderRadius = '0';
                weatherContent.style.boxShadow = 'none';
            }
            if (rightSideContent) {
                rightSideContent.style.position = 'static';
                rightSideContent.style.top = 'auto';
                rightSideContent.style.left = 'auto';
                rightSideContent.style.width = 'auto';
                rightSideContent.style.zIndex = 'auto';
                rightSideContent.style.maxHeight = 'none';
                rightSideContent.style.overflowY = 'visible';
                rightSideContent.style.overflowX = 'visible';
                rightSideContent.style.background = 'transparent';
                rightSideContent.style.borderRadius = '0';
                rightSideContent.style.boxShadow = 'none';
            }
        } else {
            // If switching to desktop, apply floating
            makeContainersFloatSouthCarolina();
            // Re-float visible containers
            if (weatherContent && weatherContent.style.display === 'block') {
                makeSingleContainerFloatSouthCarolina('weather-content-south-carolina');
            }
            if (rightSideContent && rightSideContent.style.display === 'block') {
                makeSingleContainerFloatSouthCarolina('rightsidehere_south-carolina');
            }
        }
    });
    
    // Update positions on scroll to make containers follow headers (desktop only)
    window.addEventListener('scroll', function() {
        // Only apply floating on desktop (width > 768px)
        if (window.innerWidth <= 768) {
            return;
        }
        
        const weatherEl = document.getElementById('weather-content-south-carolina');
        const rightEl = document.getElementById('rightsidehere_south-carolina');
        
        // Only update if containers are visible
        if (weatherEl && weatherEl.style.display === 'block') {
            const weatherHeader = document.querySelector('[onclick="toggleWeatherContentSouthCarolina()"]');
            if (weatherHeader) {
                const headerRect = weatherHeader.getBoundingClientRect();
                weatherEl.style.top = (headerRect.bottom + 10) + 'px';
                weatherEl.style.left = headerRect.left + 'px';
            }
        }
        
        if (rightEl && rightEl.style.display === 'block') {
            const rightHeader = document.querySelector('[onclick="toggleRightSideContentSouthCarolina()"]');
            if (rightHeader) {
                const headerRect = rightHeader.getBoundingClientRect();
                rightEl.style.top = (headerRect.bottom + 10) + 'px';
                rightEl.style.left = rightHeader.left + 'px';
            }
        }
    });
});

// Function to match heights of floating containers
function matchContainerHeightsSouthCarolina() {
    const rightSideContainer = document.getElementById('rightsidehere_south-carolina');
    const weatherContent = document.getElementById('weather-content-south-carolina');
    const weatherCard = document.querySelector('#weather-content-south-carolina .professional-weather-card');
    
    if (rightSideContainer && weatherContent) {
        const rightSideVisible = rightSideContainer.style.display !== 'none' && rightSideContainer.offsetHeight > 0;
        const weatherVisible = weatherContent.style.display !== 'none' && weatherContent.offsetHeight > 0;
        
        if (rightSideVisible && weatherVisible) {
            const rightSideHeight = rightSideContainer.offsetHeight;
            const weatherHeight = weatherContent.offsetHeight;
            const maxHeight = Math.max(rightSideHeight, weatherHeight);
            
            rightSideContainer.style.height = maxHeight + 'px';
            rightSideContainer.style.minHeight = maxHeight + 'px';
            weatherContent.style.height = maxHeight + 'px';
            weatherContent.style.minHeight = maxHeight + 'px';
            
            if (weatherCard) {
                weatherCard.style.height = rightSideHeight + 'px';
                weatherCard.style.minHeight = rightSideHeight + 'px';
            }
        } else {
            rightSideContainer.style.height = 'auto';
            rightSideContainer.style.minHeight = 'auto';
            weatherContent.style.height = 'auto';
            weatherContent.style.minHeight = 'auto';
            
            if (weatherCard) {
                weatherCard.style.height = 'auto';
                weatherCard.style.minHeight = 'auto';
            }
        }
    }
}

// Call the height matching function after content loads
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() { matchContainerHeightsSouthCarolina(); }, 1000);
    window.addEventListener('resize', function() {
        setTimeout(function() { matchContainerHeightsSouthCarolina(); }, 100);
    });
});

// Function to make a single container float below its header (desktop only)
function makeSingleContainerFloatSouthCarolina(containerId) {
    // Only apply floating on desktop (width > 768px)
    if (window.innerWidth <= 768) {
        return;
    }
    
    const container = document.getElementById(containerId);
    
    if (container) {
        let header;
        if (containerId === 'weather-content-south-carolina') {
            header = document.querySelector('[onclick="toggleWeatherContentSouthCarolina()"]');
        } else if (containerId === 'rightsidehere_south-carolina') {
            header = document.querySelector('[onclick="toggleRightSideContentSouthCarolina()"]');
        }
        
        if (header) {
            const headerRect = header.getBoundingClientRect();
            container.style.position = 'fixed';
            container.style.top = (headerRect.bottom + 10) + 'px';
            container.style.left = headerRect.left + 'px';
            container.style.width = headerRect.width + 'px';
            container.style.zIndex = '1000';
            container.style.background = 'white';
            container.style.borderRadius = '8px';
            container.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
            container.style.maxHeight = '80vh';
            container.style.display = 'block';
            container.style.visibility = 'visible';
            
            if (containerId === 'weather-content-south-carolina') {
                container.style.overflowY = 'hidden';
                container.style.overflowX = 'hidden';
                const gameInsightsContainer = document.getElementById('rightsidehere_south-carolina');
                const weatherCard = container.querySelector('.professional-weather-card');
                if (weatherCard && gameInsightsContainer && gameInsightsContainer.style.display !== 'none') {
                    const gameInsightsHeight = gameInsightsContainer.offsetHeight;
                    weatherCard.style.height = gameInsightsHeight + 'px';
                    weatherCard.style.minHeight = gameInsightsHeight + 'px';
                } else if (weatherCard) {
                    weatherCard.style.height = '400px';
                    weatherCard.style.minHeight = '400px';
                }
            } else {
                container.style.overflowY = 'auto';
            }
        }
    }
}

// Function to make containers float below headers (for initial setup - desktop only)
function makeContainersFloatSouthCarolina() {
    // Only apply floating on desktop (width > 768px)
    if (window.innerWidth <= 768) {
        return;
    }
    
    const weatherContent = document.getElementById('weather-content-south-carolina');
    const rightSideContent = document.getElementById('rightsidehere_south-carolina');
    
    if (weatherContent) {
        const weatherHeader = document.querySelector('[onclick="toggleWeatherContentSouthCarolina()"]');
        if (weatherHeader) {
            const headerRect = weatherHeader.getBoundingClientRect();
            weatherContent.style.position = 'fixed';
            weatherContent.style.top = (headerRect.bottom + 10) + 'px';
            weatherContent.style.left = headerRect.left + 'px';
            weatherContent.style.width = headerRect.width + 'px';
            weatherContent.style.zIndex = '1000';
            weatherContent.style.background = 'white';
            weatherContent.style.borderRadius = '8px';
            weatherContent.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
            weatherContent.style.maxHeight = '80vh';
            weatherContent.style.overflowY = 'auto';
            weatherContent.style.display = 'none';
            weatherContent.style.visibility = 'hidden';
        }
    }
    
    if (rightSideContent) {
        const rightSideHeader = document.querySelector('[onclick="toggleRightSideContentSouthCarolina()"]');
        if (rightSideHeader) {
            const headerRect = rightSideHeader.getBoundingClientRect();
            rightSideContent.style.position = 'fixed';
            rightSideContent.style.top = (headerRect.bottom + 10) + 'px';
            rightSideContent.style.left = headerRect.left + 'px';
            rightSideContent.style.width = headerRect.width + 'px';
            rightSideContent.style.zIndex = '1000';
            rightSideContent.style.background = 'white';
            rightSideContent.style.borderRadius = '8px';
            rightSideContent.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
            rightSideContent.style.maxHeight = '80vh';
            rightSideContent.style.overflowY = 'auto';
            rightSideContent.style.display = 'none';
            rightSideContent.style.visibility = 'hidden';
        }
    }
}


// Function to toggle weather content independently
function toggleWeatherContentSouthCarolina() {
    const weatherContent = document.getElementById('weather-content-south-carolina');
    const weatherHeader = document.querySelector('[onclick="toggleWeatherContentSouthCarolina()"]');
    
    if (weatherContent) {
        if (weatherContent.style.display === 'none' || weatherContent.style.display === '' || weatherContent.style.visibility === 'hidden') {
            weatherContent.style.display = 'block';
            weatherContent.style.visibility = 'visible';
            // Update header class to show expanded state
            if (weatherHeader) {
                weatherHeader.classList.remove('collapsed');
                weatherHeader.classList.add('expanded');
            }
            // Float under header and sync heights (desktop only)
            if (window.innerWidth > 768) {
                makeSingleContainerFloatSouthCarolina('weather-content-south-carolina');
                setTimeout(function(){ matchContainerHeightsSouthCarolina(); }, 100);
            } else {
                // On mobile, reset all positioning styles to ensure visibility
                weatherContent.style.position = 'static';
                weatherContent.style.top = 'auto';
                weatherContent.style.left = 'auto';
                weatherContent.style.width = 'auto';
                weatherContent.style.zIndex = 'auto';
                weatherContent.style.maxHeight = 'none';
                weatherContent.style.overflowY = 'visible';
                weatherContent.style.overflowX = 'visible';
                weatherContent.style.background = 'transparent';
                weatherContent.style.borderRadius = '0';
                weatherContent.style.boxShadow = 'none';
            }
        } else {
            weatherContent.style.display = 'none';
            weatherContent.style.visibility = 'hidden';
            // Update header class to show collapsed state
            if (weatherHeader) {
                weatherHeader.classList.remove('expanded');
                weatherHeader.classList.add('collapsed');
            }
            if (window.innerWidth > 768) {
                setTimeout(function(){ matchContainerHeightsSouthCarolina(); }, 100);
            }
        }
    }
}

// Function to toggle right side content independently
function toggleRightSideContentSouthCarolina() {
    const rightSideContent = document.getElementById('rightsidehere_south-carolina');
    const rightSideHeader = document.querySelector('[onclick="toggleRightSideContentSouthCarolina()"]');
    
    if (rightSideContent) {
        if (rightSideContent.style.display === 'none' || rightSideContent.style.display === '' || rightSideContent.style.visibility === 'hidden') {
            rightSideContent.style.display = 'block';
            rightSideContent.style.visibility = 'visible';
            // Update header class to show expanded state
            if (rightSideHeader) {
                rightSideHeader.classList.remove('collapsed');
                rightSideHeader.classList.add('expanded');
            }
            // Float under header and sync heights (desktop only)
            if (window.innerWidth > 768) {
                makeSingleContainerFloatSouthCarolina('rightsidehere_south-carolina');
                setTimeout(function(){ matchContainerHeightsSouthCarolina(); }, 100);
            } else {
                // On mobile, reset all positioning styles to ensure visibility
                rightSideContent.style.position = 'static';
                rightSideContent.style.top = 'auto';
                rightSideContent.style.left = 'auto';
                rightSideContent.style.width = 'auto';
                rightSideContent.style.zIndex = 'auto';
                rightSideContent.style.maxHeight = 'none';
                rightSideContent.style.overflowY = 'visible';
                rightSideContent.style.overflowX = 'visible';
                rightSideContent.style.background = 'transparent';
                rightSideContent.style.borderRadius = '0';
                rightSideContent.style.boxShadow = 'none';
            }
        } else {
            rightSideContent.style.display = 'none';
            rightSideContent.style.visibility = 'hidden';
            // Update header class to show collapsed state
            if (rightSideHeader) {
                rightSideHeader.classList.remove('expanded');
                rightSideHeader.classList.add('collapsed');
            }
            if (window.innerWidth > 768) {
                setTimeout(function(){ matchContainerHeightsSouthCarolina(); }, 100);
            }
        }
    }
}

// Add event listeners (Global - works for any team)
window.addEventListener('resize', function() {
    handleResize('weather-container-south-carolina', 'rightsidehere_south-carolina');
});
document.addEventListener('DOMContentLoaded', function() {
    // Initial call
    handleMobileLayout('weather-container-south-carolina', 'rightsidehere_south-carolina');
    
    // Call again after a short delay to ensure content is loaded
    setTimeout(function() {
        handleMobileLayout('weather-container-south-carolina', 'rightsidehere_south-carolina');
    }, 500);
});

// Initialize the new toggle functionality
document.addEventListener('DOMContentLoaded', function() {
    // Both headers are always visible, content toggles on click
    console.log('South Carolina page loaded with dual header functionality');
});

// Function to show synopsis modal
function showSynopsisModal(id, title, modalId, contentId) {
    const modal = document.getElementById(modalId);
    const modalLabel = document.getElementById(modalId + 'Label');
    const content = document.getElementById(contentId);
    
    if (modal && modalLabel && content) {
        // Set modal title
        modalLabel.textContent = title;
        
        // Get the synopsis content from the button's data attribute
        const button = event.target;
        const synopsis = button.getAttribute('data-synopsis');
        
        if (synopsis) {
            content.innerHTML = synopsis;
        }
        
        // Show the modal
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();
    }
}


function toggleColumnsSouthCarolina(selectedColumn) {
    const groups = ['g1', 'g2', 'g3'];
    const selected = selectedColumn;
    
    groups.forEach(group => {
        const isActive = group === selected;
        // Toggle data elements (flex/none)
        for (let i = 1; i <= 3; i++) {
            const dataEl = document.getElementById(`south-carolina-${group}-data${i > 1 ? '-' + i : ''}`);
            if (dataEl) dataEl.style.display = isActive ? 'flex' : 'none';
        }
        // Toggle description elements (block/none)
        for (let i = 1; i <= 3; i++) {
            const descEl = document.getElementById(`south-carolina-${group}-description-${i}`);
            if (descEl) {
                descEl.style.display = isActive ? 'block' : 'none';
            }
        }
        // Toggle bracket lines - show only for active group (scoped to SOUTH-CAROLINA section only)
        const southCarolinaDesc = document.getElementById('south-carolina-g1-description-1');
        let southCarolinaContainer = southCarolinaDesc;
        while (southCarolinaContainer && (!southCarolinaContainer.className || !southCarolinaContainer.className.includes('tendencies') || !southCarolinaContainer.className.includes('wrapper'))) {
            southCarolinaContainer = southCarolinaContainer.parentElement;
        }
        if (southCarolinaContainer) {
            const bracketLines = southCarolinaContainer.querySelectorAll(`.tendency-bracket-line[data-group="${group}"]`);
            bracketLines.forEach(bracketLine => {
                if (isActive) {
                    bracketLine.classList.add('active');
                } else {
                    bracketLine.classList.remove('active');
                }
            });
            // Toggle text without brackets - show only for active group (scoped to SOUTH-CAROLINA section only)
            const textNoBrackets = southCarolinaContainer.querySelectorAll(`.tendency-text-no-bracket[data-group="${group}"]`);
            textNoBrackets.forEach(textEl => {
                textEl.style.display = isActive ? 'block' : 'none';
            });
        }
    });
}

// Initialize with default group from database
document.addEventListener('DOMContentLoaded', function() {
    @auth
    toggleColumnsSouthCarolina('{{ $defaultGtendy }}');
    @endauth
});
</script>
