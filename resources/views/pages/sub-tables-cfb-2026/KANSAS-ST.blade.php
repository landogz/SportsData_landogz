@if(!auth()->check())
<style>
/* Single overlay for entire RVNG column */
.light-red-light-blue-table-wildcats {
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

.light-red-light-blue-table-wildcats.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id kansassttable
        const table = document.querySelector('#kansassttable');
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
                const containerRect = document.querySelector('.light-red-light-blue-table-wildcats').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.light-red-light-blue-table-wildcats').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.light-red-light-blue-table-wildcats').classList.add('loaded');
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
    .border-light-red-light-blue-outline-header-wildcats { 
        display: flex;
        justify-content: space-between;
        border: 1px solid black;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-light-red-light-blue-outline-header-wildcats h6 { 
        font-size: 10px;
        color: #4F2683;
        font-weight: 800;
    }

    .border-light-red-light-blue-outline-header-wildcats small { 
        /* font-size: 80% !important; */
        color: #4F2683;
    }

    .light-red-light-blue-table-wildcats th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .light-red-light-blue-table-wildcats table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }

    .light-red-light-blue-table-wildcats thead tr { 
        background-color: #A7A7A7;
        border-bottom: 1px solid #083050;
        color: #000000 !important;
    }
    .light-red-light-blue-table-wildcats table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #4F2683;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }

    .light-red-light-blue-table-wildcats table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .light-red-light-blue-table-wildcats table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-light-red-light-blue-solid-header-wildcats{ 
        background-color: #4F2683;
        border-radius: 10px;
        padding: 6px;
        color: #ffffff !important;
        margin-inline: auto;
    }

    .light-red-light-blue-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-light-red-light-blue-wrapper-wildcats {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-light-red-light-blue-wrapper-wildcats .outline-tendencies {
        background-color: transparent;
        border: 2px solid black;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-light-red-light-blue-wrapper-wildcats .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #4F2683;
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

    /* Hover effects for locked content */
    .locked-content:hover {
        background-color: #e9ecef !important;
        transform: scale(1.02);
    }

    .locked-table-cell:hover {
        background-color: #e9ecef !important;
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

    .border-light-red-light-blue-solid-header-wildcats-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-light-red-light-blue-solid-header-wildcats-between div {
        padding-inline: 5px;
    } 

 

    .border-light-red-light-blue-solid-header-wildcats-between-white-inside {
        display: grid !important;
        grid-template-columns: 75px 1fr !important;
        gap: 0 !important;
        align-items: center;
        justify-content: start !important;
        justify-items: start !important;
        min-width: 0;
    }
    
    .border-light-red-light-blue-solid-header-wildcats-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }

    
    .light-red-light-blue-solid-table-mode {
        max-width: 100%;
        min-width: 0;
        overflow: visible;
        box-sizing: border-box;
        padding-inline: 2px;
    }

    .light-red-light-blue-table-wildcats[data-cfb-team-card="KANSAS-ST"] {
        max-width: 100%;
        min-width: 0;
        overflow-x: hidden;
        box-sizing: border-box;
    }

    .cfb-kansas-st-q3-row {
        align-items: flex-start !important;
        justify-content: flex-start !important;
        gap: 6px !important;
        width: 100%;
        overflow: visible;
        box-sizing: border-box;
    }
    .cfb-kansas-st-q3-mode-col {
        flex: 0 0 auto;
        width: 112px;
        max-width: 112px;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }
    .cfb-kansas-st-mode-box {
        height: 44px !important;
        min-height: 44px !important;
        max-height: 44px;
        width: auto;
        max-width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2px 6px !important;
        box-sizing: border-box;
        margin-bottom: 0;
    }
    .cfb-kansas-st-helmet {
        width: 100px;
        height: auto;
        max-width: 100%;
        display: block;
    }
    .cfb-kansas-st-q3-row .outline-tendencies-wrapper {
        flex: 1 1 auto;
        min-width: 0;
        max-width: calc(100% - 120px);
        overflow: visible;
        align-items: flex-start;
        gap: 6px !important;
    }
    .cfb-kansas-st-q3-row .outline-tendencies-wrapper > div { min-width: 0; }
    .cfb-kansas-st-q3-row .cfb-kansas-st-tendencies-col {
        flex: 1 1 60%;
        max-width: calc(60% - 3px);
        min-width: 0;
    }
    .cfb-kansas-st-q3-row .cfb-kansas-st-results-col {
        flex: 1 1 40%;
        width: auto;
        min-width: 0;
        max-width: calc(40% - 3px);
        overflow: visible;
    }
    .cfb-kansas-st-q3-row .outline-tendencies {
        width: 100%;
        max-width: 100%;
        height: 44px !important;
        min-height: 44px !important;
        max-height: 44px;
        padding: 0.15rem 0.35rem !important;
        margin-inline: auto;
        margin-bottom: 5px;
        box-sizing: border-box;
        display: flex !important;
        align-items: center;
        justify-content: center;
    }
    .cfb-kansas-st-q3-row .outline-tendencies h6 {
        font-size: 9px !important;
        white-space: normal;
        line-height: 1.1;
        text-align: center;
        margin: 0;
        max-width: 100%;
    }
    .cfb-kansas-st-tendencies-col > .outline-tendencies {
        padding: 0.2rem 1rem !important;
        overflow: hidden;
    }
    .cfb-kansas-st-tendencies-col > .outline-tendencies h6 {
        color: #512888 !important;
        font-weight: 700 !important;
        font-size: 9px !important;
        white-space: normal;
        letter-spacing: 0;
        line-height: 1.15;
        padding: 0 2px;
        max-width: 100%;
        box-sizing: border-box;
    }
    .cfb-kansas-st-g-header-box {
        gap: 8px !important;
        padding: 4px 8px !important;
    }
    .cfb-kansas-st-g-header-box .cfb-kansas-st-g-tab {
        flex: 0 0 auto;
        width: 36px;
        max-width: 40px;
        min-width: 34px;
        height: 32px;
        min-height: 32px;
        margin: 0 !important;
        margin-bottom: 0 !important;
    }
    .cfb-kansas-st-q3-row .cfb-mode-selector {
        height: 100%;
        width: 100%;
        align-items: stretch;
    }
    .cfb-kansas-st-q3-row .cfb-mode-tab {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        min-height: 0;
        padding: 0 4px;
        border-radius: 6px;
        border-bottom-width: 0;
    }
    .cfb-kansas-st-q3-row .cfb-mode-tab.is-active {
        border-bottom-width: 0;
        box-shadow: none;
        background: #512888;
        border-bottom-color: #341a58;
        color: #fff;
    }
    .cfb-kansas-st-q3-row .tendecies-score-data-flex h6 {
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
        line-height: 1.2;
    }
    #kansas-st-tendencies-g1-data .tendecies-score-data-flex h6,
    #kansas-st-tendencies-g2-data .tendecies-score-data-flex h6 {
        font-size: 11px !important;
    }
    @media (min-width: 768px) {
        #kansas-st-tendencies-g1-data,
        #kansas-st-tendencies-g2-data {
            margin-top: 53px;
        }
        .cfb-kansas-st-results-col .cfb-kansas-st-g-tabs {
            margin-top: 53px;
        }
    }
    @media (max-width: 767px) {
        #kansas-st-tendencies-g1-data,
        #kansas-st-tendencies-g2-data {
            margin-top: 0;
        }
        .cfb-kansas-st-results-col .cfb-kansas-st-g-tabs {
            margin-top: 2px;
        }
        .cfb-kansas-st-tendencies-spacer {
            display: flex !important;
            margin-bottom: 10px !important;
        }
    }
    .cfb-kansas-st-g-tabs {
        display: flex !important;
        flex-direction: column;
        flex-wrap: nowrap;
        gap: 0;
        justify-content: flex-start;
        align-items: center;
        width: 100%;
        overflow: visible;
        margin-top: 2px;
    }
    .cfb-kansas-st-g-tabs > div {
        width: 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .cfb-kansas-st-g-tabs > div.is-hidden {
        display: none !important;
    }
    .cfb-kansas-st-g-tab {
        width: 100%;
        max-width: 40px;
        min-width: 34px;
        min-height: 34px;
        margin-inline: auto;
        white-space: nowrap;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        background-color: #f0f0f0;
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 4px 6px;
        margin-bottom: -1px;
        cursor: pointer;
        box-sizing: border-box;
        transition: background .15s ease, color .15s ease, border-color .15s ease;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }
    .cfb-kansas-st-g-tab h6 {
        white-space: nowrap !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100%;
        font-weight: 700 !important;
        color: #333 !important;
        font-size: 11px !important;
        line-height: 1 !important;
        text-align: center !important;
        display: block;
    }
    .cfb-kansas-st-g-tab.is-active {
        background: #512888;
        border-color: #341a58;
        box-shadow: inset 0 -2px 0 rgba(0,0,0,.12);
    }
    .cfb-kansas-st-g-tab.is-active h6 {
        color: #fff !important;
        font-weight: 800 !important;
    }
    @media (max-width: 767px) {
        .cfb-kansas-st-g-tab {
            min-width: 28px;
            max-width: 32px;
            min-height: 28px;
            padding: 4px 6px;
            border-radius: 6px;
        }
        .cfb-kansas-st-g-tab h6 { font-size: 10px !important; }
        .cfb-kansas-st-g-header-box .cfb-kansas-st-g-tab {
            width: 32px;
            height: 28px;
            min-height: 28px;
        }
        .cfb-kansas-st-tendencies-col > .outline-tendencies h6 {
            font-size: 8px !important;
        }
        .light-red-light-blue-table-wildcats[data-cfb-team-card="KANSAS-ST"],
        .light-red-light-blue-solid-table-mode {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            overflow-x: hidden;
                    }
        .light-red-light-blue-table-wildcats[data-cfb-team-card="KANSAS-ST"] table {
            width: 100%;
            min-width: 0;
        }
        .cfb-kansas-st-q3-row {
            flex-wrap: wrap !important;
            gap: 10px !important;
            overflow: visible;
        }
        .cfb-kansas-st-q3-mode-col {
            flex: 1 1 100%;
            width: 100%;
            max-width: 100%;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .cfb-kansas-st-mode-box {
            flex: 1 1 auto;
            width: auto;
            max-width: calc(100% - 88px);
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px;
            padding: 4px 6px !important;
        }
        .cfb-kansas-st-q3-row .outline-tendencies {
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px;
        }
        .cfb-kansas-st-helmet {
            width: 72px;
            flex: 0 0 72px;
        }
        .cfb-kansas-st-q3-row .outline-tendencies-wrapper {
            flex: 1 1 100%;
            max-width: 100%;
            width: 100%;
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            gap: 6px;
            overflow: visible;
            align-items: flex-start;
        }
        .cfb-kansas-st-q3-row .cfb-kansas-st-tendencies-col {
            flex: 1 1 60% !important;
            max-width: calc(60% - 3px) !important;
            min-width: 0;
            width: auto !important;
            overflow: visible;
        }
        .cfb-kansas-st-q3-row .cfb-kansas-st-results-col {
            flex: 1 1 40% !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: calc(40% - 3px) !important;
        }
    }
    @media (max-width: 420px) {
        .cfb-kansas-st-q3-mode-col {
            flex-direction: column;
            align-items: stretch;
        }
        .cfb-kansas-st-mode-box {
            max-width: 100%;
            width: 100%;
        }
        .cfb-kansas-st-helmet {
            width: 64px;
            flex: 0 0 auto;
            margin-inline: auto;
        }
    }

.team_name{
        font-size:13px !important;
    }
    .team_rank{
        font-size:12px !important;
    }
</style>

<!--light-red-light-blue TABLE OUTLINE COLOR-->
<div class="light-red-light-blue-table-wildcats" data-cfb-team-card="KANSAS-ST" data-cfb-card-mode="ats">
    <div class="border-light-red-light-blue-outline-header-wildcats">
        <div>
            <h6>RUSH: {{ $situational["rush_off"] ?? '-' }}</h6>
            <h6>OYPR: {{ $situational["oypr"] ?? '-' }}</h6>
            <h6>PASS: {{ $situational["pass_off"] ?? '-' }}</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">KANSAS STATE WILDCATS</h6>
            <small class="team_rank">{{ $situational["wins"] ?? 0 }} Wins {{ $situational["losses"] ?? 0 }} Losses  •  {{ $situational["conference"] ?? '-' }}@if(!empty($situational["ranking"]))  •  Rank #{{ $situational["ranking"] }}@endif</small>
        </div>

        <div>
            <h6>RUSH: {{ $situational["rush_def"] ?? '-' }}</h6>
            <h6>DYPR: {{ $situational["dypr"] ?? '-' }}</h6>
            <h6>PASS: {{ $situational["pass_def"] ?? '-' }}</h6>
        </div>
    </div>

    <table class="table_ou" id="kansassttable">
        <thead>
            <tr>
                <th>SITE/FOE</th>
                <th>DATE</th>
                <th class="cfb-col-su">SU</th>
                <th>PF-PA</th>
                <th class="cfb-col-ats">LINE</th>
                <th class="cfb-col-ats">ROLE</th>
                <th class="cfb-col-ou" class="cfb-col-ou" style="text-align: center !important;">OU</th>
                <th class="first-column" style="padding-inline: 0px !important;text-align: center !important;">RVNG</th>

            </tr>
        </thead>

        <tbody>
            
                  <!-- START AUTOMATION -->
               @foreach ($teamStats as $stat)
              <tr>
                <td class="first-column">{{  $stat->team_name }} •</td>
                <td class="categories-border-right">{{ \Carbon\Carbon::parse($stat->created_at ?? $stat->created_at)->format('m/d') }}</td>
           <!--  MODIFIED FOR IDLE -->
                @if(Auth::check())
    
    <td class="categories-border-right cfb-col-su" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
    <td>{{ $stat->points_summary }}</td>
    <td class="cfb-col-ats" style="text-align: center;">&nbsp;&nbsp;{{ $stat->game_line }}</td>
    <td class="categories-border-right cfb-col-ats">{{ $stat->RH }}{{ $stat->DF }}{{ $stat->WLP }}</td>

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
 
    <td class="categories-border-right cfb-col-su" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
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
                <td class="cfb-col-ou" style="text-align: center; vertical-align: middle;">
                <span>{{ $stat->over_under_result}}</span>
                </td>
              
                @else
                <td class="locked-table-cell" cfb-col-ou" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $stat->rvng ?? '' }}</td>
            </tr>
            @endforeach
             <!-- END AUTOMATION -->
        <tr style="background-color: #4F2683;color:white !important;">
                    <td class="first-column"></td>
                    <td style="color: white !important;">DATE</td>

                    <td colspan="2" style="color: white !important;"
                    data-cfb-mode-label
                    data-label-su="SU SERIES"
                    data-label-ats="ATS SERIES"
                    data-label-ou="OU SERIES">ATS SERIES</td>
                    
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
                <td class="first-column" class="categories-border-right second-column-background" style="text-align: center !important;">{{ $game->rvng ?? '' }}</td>
            </tr>
                   @empty
        
        @endforelse
   <!-- END AUTOMATION -->
    
        </tbody>
    </table>

    
@include('pages._game_tabs', [
    'teamSlug'        => 'kansas-st',
    'teamDisplayName' => 'Kansas State',
    'teamId'          => 43,
    'injuries'        => $injuries ?? null,
    'margins'         => $margins ?? [],
    'games'           => $games ?? [],
    'accent'          => '#4F2683',
])

<div class="tendencies-light-red-light-blue-wrapper-wildcats"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;"
                data-cfb-mode-label
                data-label-su="WILDCATS SU RESULTS VS ALL FOES SINCE 2022"
                data-label-ats="WILDCATS ATS RESULTS VS ALL FOES SINCE 2022"
                data-label-ou="WILDCATS OU RESULTS VS ALL FOES SINCE 2022">WILDCATS ATS RESULTS VS ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-light-red-light-blue-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_home_w"] ?? 0 }}-{{ $situational["su_home_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["home_w"] ?? 0 }}-{{ $situational["home_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_home_w"] ?? 0 }}-{{ $situational["ou_home_l"] ?? 0 }}"
                >{{ $situational["home_w"] ?? 0 }}-{{ $situational["home_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_hfav_w"] ?? 0 }}-{{ $situational["su_hfav_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["hfav_w"] ?? 0 }}-{{ $situational["hfav_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_hfav_w"] ?? 0 }}-{{ $situational["ou_hfav_l"] ?? 0 }}"
                >{{ $situational["hfav_w"] ?? 0 }}-{{ $situational["hfav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_hdog_w"] ?? 0 }}-{{ $situational["su_hdog_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["hdog_w"] ?? 0 }}-{{ $situational["hdog_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_hdog_w"] ?? 0 }}-{{ $situational["ou_hdog_l"] ?? 0 }}"
                >{{ $situational["hdog_w"] ?? 0 }}-{{ $situational["hdog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_hrvng_w"] ?? 0 }}-{{ $situational["su_hrvng_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["hrvng_w"] ?? 0 }}-{{ $situational["hrvng_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_hrvng_w"] ?? 0 }}-{{ $situational["ou_hrvng_l"] ?? 0 }}"
                >{{ $situational["hrvng_w"] ?? 0 }}-{{ $situational["hrvng_l"] ?? 0 }}</h6>
            </div>
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Away</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_away_w"] ?? 0 }}-{{ $situational["su_away_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["away_w"] ?? 0 }}-{{ $situational["away_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_away_w"] ?? 0 }}-{{ $situational["ou_away_l"] ?? 0 }}"
                >{{ $situational["away_w"] ?? 0 }}-{{ $situational["away_l"] ?? 0 }}</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Fav</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_afav_w"] ?? 0 }}-{{ $situational["su_afav_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["afav_w"] ?? 0 }}-{{ $situational["afav_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_afav_w"] ?? 0 }}-{{ $situational["ou_afav_l"] ?? 0 }}"
                >{{ $situational["afav_w"] ?? 0 }}-{{ $situational["afav_l"] ?? 0 }}</h6>
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_adog_w"] ?? 0 }}-{{ $situational["su_adog_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["adog_w"] ?? 0 }}-{{ $situational["adog_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_adog_w"] ?? 0 }}-{{ $situational["ou_adog_l"] ?? 0 }}"
                >{{ $situational["adog_w"] ?? 0 }}-{{ $situational["adog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex" style="display:none;">
                <h6 style="margin-top:0px;">N Fav</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_nfav_w"] ?? 0 }}-{{ $situational["su_nfav_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["nfav_w"] ?? 0 }}-{{ $situational["nfav_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_nfav_w"] ?? 0 }}-{{ $situational["ou_nfav_l"] ?? 0 }}"
                >{{ $situational["nfav_w"] ?? 0 }}-{{ $situational["nfav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-score-data-flex" style="display:none;">
                <h6 style="margin-top:0px;">N Dog</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_ndog_w"] ?? 0 }}-{{ $situational["su_ndog_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["ndog_w"] ?? 0 }}-{{ $situational["ndog_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_ndog_w"] ?? 0 }}-{{ $situational["ou_ndog_l"] ?? 0 }}"
                >{{ $situational["ndog_w"] ?? 0 }}-{{ $situational["ndog_l"] ?? 0 }}</h6>
            </div>
   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_arvng_w"] ?? 0 }}-{{ $situational["su_arvng_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["arvng_w"] ?? 0 }}-{{ $situational["arvng_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_arvng_w"] ?? 0 }}-{{ $situational["ou_arvng_l"] ?? 0 }}"
                >{{ $situational["arvng_w"] ?? 0 }}-{{ $situational["arvng_l"] ?? 0 }}</h6>
            </div>    
        </div> 
        <div class="vr-custom-for-table"></div>
        <div class="col-sm-4"  style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Win</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_offwin_w"] ?? 0 }}-{{ $situational["su_offwin_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["offwin_w"] ?? 0 }}-{{ $situational["offwin_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_offwin_w"] ?? 0 }}-{{ $situational["ou_offwin_l"] ?? 0 }}"
                >{{ $situational["offwin_w"] ?? 0 }}-{{ $situational["offwin_l"] ?? 0 }}</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Off Loss</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_offloss_w"] ?? 0 }}-{{ $situational["su_offloss_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["offloss_w"] ?? 0 }}-{{ $situational["offloss_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_offloss_w"] ?? 0 }}-{{ $situational["ou_offloss_l"] ?? 0 }}"
                >{{ $situational["offloss_w"] ?? 0 }}-{{ $situational["offloss_l"] ?? 0 }}</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_foeoffwin_w"] ?? 0 }}-{{ $situational["su_foeoffwin_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["foeoffwin_w"] ?? 0 }}-{{ $situational["foeoffwin_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_foeoffwin_w"] ?? 0 }}-{{ $situational["ou_foeoffwin_l"] ?? 0 }}"
                >{{ $situational["foeoffwin_w"] ?? 0 }}-{{ $situational["foeoffwin_l"] ?? 0 }}</h6>
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_foeoffloss_w"] ?? 0 }}-{{ $situational["su_foeoffloss_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["foeoffloss_w"] ?? 0 }}-{{ $situational["foeoffloss_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_foeoffloss_w"] ?? 0 }}-{{ $situational["ou_foeoffloss_l"] ?? 0 }}"
                >{{ $situational["foeoffloss_w"] ?? 0 }}-{{ $situational["foeoffloss_l"] ?? 0 }}</h6>
            </div> 
        </div> 
   </div>

</div>

<!--### light-red-light-blue TABLE SOLID COLOR-->
<div class="light-red-light-blue-solid-table light-red-light-blue-solid-table-mode" data-cfb-team-card="KANSAS-ST" data-cfb-card-mode="ats">
    <div class="border-light-red-light-blue-solid-header-wildcats">
        @php $qh = ($quarterHeaders ?? [])['KANSAS-ST'] ?? null; $qNick = 'WILDCATS'; @endphp
        <h6 class="fourteen-px"
            data-cfb-mode-label
            data-label-su="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'SU') }}"
            data-label-ats="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'ATS') }}"
            data-label-ou="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'OU') }}">{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'ATS') }}</h6>
        <h6 class="fourteen-px">HOME: {{ $qh['home'] ?? '0-0' }} &bull; AWAY: {{ $qh['away'] ?? '0-0' }} &bull; FAVS: {{ $qh['favs'] ?? '0-0' }} &bull; DOGS: {{ $qh['dogs'] ?? '0-0' }}</h6>
    </div>

    <div class="tendencies-light-red-light-blue-wrapper-wildcats cfb-kansas-st-q3-row" style="padding: 10px 0 !important;">
        <div class="cfb-kansas-st-q3-mode-col">
            <div class="outline-tendencies cfb-kansas-st-mode-box">
                <div class="cfb-mode-selector" role="tablist" aria-label="KANSAS STATE WILDCATS mode SU ATS OU" data-cfb-mode-selector>
                    <button type="button" class="cfb-mode-tab" role="tab" data-cfb-mode="su" aria-selected="false">SU</button>
                    <button type="button" class="cfb-mode-tab is-active" role="tab" data-cfb-mode="ats" aria-selected="true">ATS</button>
                    <button type="button" class="cfb-mode-tab" role="tab" data-cfb-mode="ou" aria-selected="false">OU</button>
                </div>
            </div>
            <img src="{{ asset('img/CFB_Helmets/kansasstate.png') }}" width="100" height="100" class="img-fluid cfb-kansas-st-helmet" alt="KANSAS STATE WILDCATS">
        </div>

        <div class="outline-tendencies-wrapper" style="display: flex; gap: 6px;">
            <div class="cfb-kansas-st-tendencies-col">
                <div class="outline-tendencies" style="display: flex; align-items: center; justify-content: center; margin-bottom: 5px;">
                    <h6>WILDCATS {{ \App\Services\TeamQuarterHeader::quarter($qh) }}<br>TENDENCIES</h6>
                </div>

                @php
    // Admin-managed lines (cfb4s.Gdata via /cfb4/{id}/edit-tendencies);
    // falls back to the text this card shipped with when blank.
    $cfbTendFallback = [
        'g1' => [
            '27-8 Home Gms ( 8-1 vs -500 )',
            '17-5 Favs vs Foes off Hm',
            '5-11 oU vs B12 ( 1-6 Ø Loss )',
        ],
        'g2' => [
            '',
            '',
            '',
        ],
    ];
    $cfbTend = [];
    foreach (['g1', 'g2'] as $gKey) {
        $count = count($cfbTendFallback[$gKey]);
        for ($i = 0; $i < $count; $i++) {
            $d = $tendencies[$gKey][$i]['description'] ?? null;
            $d = is_string($d) ? trim($d) : '';
            $cfbTend[$gKey][$i] = $d !== '' ? $d : ($cfbTendFallback[$gKey][$i] ?? '');
        }
    }
@endphp
                <div id="kansas-st-tendencies-g1-data">
                        @foreach (range(1, 3) as $tendSlot)
                            @php $tendLine = $situational["tend_g1_line{$tendSlot}"] ?? ''; @endphp
                            <div class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="height:20px;">{{ $tendLine }}</h6>
                            </div>
                        @endforeach
                </div>

                <div id="kansas-st-tendencies-g2-data" style="display: none;">
                        @foreach (range(1, 3) as $tendSlot)
                            @php $tendLine = $situational["tend_g2_line{$tendSlot}"] ?? ''; @endphp
                            <div class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="height:20px;">{{ $tendLine }}</h6>
                            </div>
                        @endforeach
                </div>
            </div>

            @auth
            <div class="cfb-kansas-st-results-col">
                <div class="outline-tendencies cfb-kansas-st-g-header-box" style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 5px;">
                    <div class="tendecies-score-data-flex kansas-st-g1-header cfb-kansas-st-g-tab is-active" role="button" tabindex="0" aria-pressed="true" onclick="toggleColumnsKansasSt('g1')">
                        <h6>G1</h6>
                    </div>
                    <div class="tendecies-score-data-flex kansas-st-g2-header cfb-kansas-st-g-tab" role="button" tabindex="0" aria-pressed="false" onclick="toggleColumnsKansasSt('g2')">
                        <h6>G2</h6>
                    </div>
                </div>

                <div class="cfb-kansas-st-g-tabs">
                    <div id="kansas-st-g1-column">
                        <div id="kansas-st-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="kansas-st-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="kansas-st-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>

                    <div id="kansas-st-g2-column" class="is-hidden">
                        <div id="kansas-st-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="kansas-st-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="kansas-st-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="locked-content cfb-kansas-st-results-col" style="cursor: pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                    <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">🔒</span>
                        <span>Login Required</span>
                    </h6>
                </div>

                <div style="display: flex; gap: 12px;">
                    <div style="flex: 1;">
                        <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                            <h6 style="color: #6c757d; margin: 0;">Sign in to view</h6>
                        </div>
                        <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                            <h6 style="color: #6c757d; margin: 0;">G1 / G2</h6>
                        </div>
                        <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                            <h6 style="color: #6c757d; margin: 0;">and data</h6>
                        </div>
                        <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                            <h6 style="color: #6c757d; margin: 0;">🔒</h6>
                        </div>
                    </div>
                </div>
            </div>
            @endauth
        </div>
    </div>

    <div class="tendencies-light-red-light-blue-wrapper-wildcats">
        <div class="outline-tendencies w-100">
            @php $cfbConf = strtoupper($situational['conference'] ?? 'CONFERENCE'); @endphp
            <h6
                data-cfb-mode-label
                data-label-su="WILDCATS SU RESULTS vs {{ $cfbConf }} FOES SINCE 2022"
                data-label-ats="WILDCATS ATS RESULTS vs {{ $cfbConf }} FOES SINCE 2022"
                data-label-ou="WILDCATS OU RESULTS vs {{ $cfbConf }} FOES SINCE 2022"
            >WILDCATS ATS RESULTS vs {{ $cfbConf }} FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-light-red-light-blue-wrapper-table-between">
        <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_home_w"] ?? 0 }}-{{ $situational["su_conf_home_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_home_w"] ?? 0 }}-{{ $situational["ou_conf_home_l"] ?? 0 }}"
                >{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_hfav_w"] ?? 0 }}-{{ $situational["su_conf_hfav_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_hfav_w"] ?? 0 }}-{{ $situational["ou_conf_hfav_l"] ?? 0 }}"
                >{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_hdog_w"] ?? 0 }}-{{ $situational["su_conf_hdog_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_hdog_w"] ?? 0 }}-{{ $situational["ou_conf_hdog_l"] ?? 0 }}"
                >{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_hrvng_w"] ?? 0 }}-{{ $situational["su_conf_hrvng_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_hrvng_w"] ?? 0 }}-{{ $situational["ou_conf_hrvng_l"] ?? 0 }}"
                >{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_away_w"] ?? 0 }}-{{ $situational["su_conf_away_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_away_w"] ?? 0 }}-{{ $situational["ou_conf_away_l"] ?? 0 }}"
                >{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_afav_w"] ?? 0 }}-{{ $situational["su_conf_afav_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_afav_w"] ?? 0 }}-{{ $situational["ou_conf_afav_l"] ?? 0 }}"
                >{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_adog_w"] ?? 0 }}-{{ $situational["su_conf_adog_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_adog_w"] ?? 0 }}-{{ $situational["ou_conf_adog_l"] ?? 0 }}"
                >{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_arvng_w"] ?? 0 }}-{{ $situational["su_conf_arvng_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_arvng_w"] ?? 0 }}-{{ $situational["ou_conf_arvng_l"] ?? 0 }}"
                >{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_hmoffaway_w"] ?? 0 }}-{{ $situational["su_conf_hmoffaway_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_hmoffaway_w"] ?? 0 }}-{{ $situational["conf_hmoffaway_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_hmoffaway_w"] ?? 0 }}-{{ $situational["ou_conf_hmoffaway_l"] ?? 0 }}"
                >{{ $situational["conf_hmoffaway_w"] ?? 0 }}-{{ $situational["conf_hmoffaway_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_bbhome_w"] ?? 0 }}-{{ $situational["su_conf_bbhome_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_bbhome_w"] ?? 0 }}-{{ $situational["conf_bbhome_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_bbhome_w"] ?? 0 }}-{{ $situational["ou_conf_bbhome_l"] ?? 0 }}"
                >{{ $situational["conf_bbhome_w"] ?? 0 }}-{{ $situational["conf_bbhome_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_awoffhome_w"] ?? 0 }}-{{ $situational["su_conf_awoffhome_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_awoffhome_w"] ?? 0 }}-{{ $situational["conf_awoffhome_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_awoffhome_w"] ?? 0 }}-{{ $situational["ou_conf_awoffhome_l"] ?? 0 }}"
                >{{ $situational["conf_awoffhome_w"] ?? 0 }}-{{ $situational["conf_awoffhome_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_bbaway_w"] ?? 0 }}-{{ $situational["su_conf_bbaway_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_bbaway_w"] ?? 0 }}-{{ $situational["conf_bbaway_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_bbaway_w"] ?? 0 }}-{{ $situational["ou_conf_bbaway_l"] ?? 0 }}"
                >{{ $situational["conf_bbaway_w"] ?? 0 }}-{{ $situational["conf_bbaway_l"] ?? 0 }}</h6>
            </div>
        </div>
    </div>

    <div class="border-light-red-light-blue-solid-header-wildcats">
        <h6>WILDCATS vs CFB PLAYOFFS TEAMS 2014</h6>
        <div class="border-light-red-light-blue-solid-header-wildcats-between mt-2">
            <div class="border-light-red-light-blue-solid-header-wildcats-between-white">
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>Home</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_home_w"] ?? 0 }}-{{ $situational["su_playoff_home_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_home_w"] ?? 0 }}-{{ $situational["playoff_home_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_home_w"] ?? 0 }}-{{ $situational["ou_playoff_home_l"] ?? 0 }}"
                    >{{ $situational["playoff_home_w"] ?? 0 }}-{{ $situational["playoff_home_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>H Fav</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_hfav_w"] ?? 0 }}-{{ $situational["su_playoff_hfav_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_hfav_w"] ?? 0 }}-{{ $situational["playoff_hfav_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_hfav_w"] ?? 0 }}-{{ $situational["ou_playoff_hfav_l"] ?? 0 }}"
                    >{{ $situational["playoff_hfav_w"] ?? 0 }}-{{ $situational["playoff_hfav_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>H Dog</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_hdog_w"] ?? 0 }}-{{ $situational["su_playoff_hdog_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_hdog_w"] ?? 0 }}-{{ $situational["playoff_hdog_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_hdog_w"] ?? 0 }}-{{ $situational["ou_playoff_hdog_l"] ?? 0 }}"
                    >{{ $situational["playoff_hdog_w"] ?? 0 }}-{{ $situational["playoff_hdog_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_hrvng_w"] ?? 0 }}-{{ $situational["su_playoff_hrvng_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_hrvng_w"] ?? 0 }}-{{ $situational["playoff_hrvng_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_hrvng_w"] ?? 0 }}-{{ $situational["ou_playoff_hrvng_l"] ?? 0 }}"
                    >{{ $situational["playoff_hrvng_w"] ?? 0 }}-{{ $situational["playoff_hrvng_l"] ?? 0 }}</h6>
                </div>
            </div>
          
            <div class="vr-custom-for-table"></div>
    <div class="border-light-red-light-blue-solid-header-wildcats-between-white">
        <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>Away</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_away_w"] ?? 0 }}-{{ $situational["su_playoff_away_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_away_w"] ?? 0 }}-{{ $situational["playoff_away_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_away_w"] ?? 0 }}-{{ $situational["ou_playoff_away_l"] ?? 0 }}"
                    >{{ $situational["playoff_away_w"] ?? 0 }}-{{ $situational["playoff_away_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>A&nbsp;Fav</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_afav_w"] ?? 0 }}-{{ $situational["su_playoff_afav_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_afav_w"] ?? 0 }}-{{ $situational["playoff_afav_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_afav_w"] ?? 0 }}-{{ $situational["ou_playoff_afav_l"] ?? 0 }}"
                    >{{ $situational["playoff_afav_w"] ?? 0 }}-{{ $situational["playoff_afav_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>A Dog</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_adog_w"] ?? 0 }}-{{ $situational["su_playoff_adog_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_adog_w"] ?? 0 }}-{{ $situational["playoff_adog_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_adog_w"] ?? 0 }}-{{ $situational["ou_playoff_adog_l"] ?? 0 }}"
                    >{{ $situational["playoff_adog_w"] ?? 0 }}-{{ $situational["playoff_adog_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_arvng_w"] ?? 0 }}-{{ $situational["su_playoff_arvng_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_arvng_w"] ?? 0 }}-{{ $situational["playoff_arvng_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_arvng_w"] ?? 0 }}-{{ $situational["ou_playoff_arvng_l"] ?? 0 }}"
                    >{{ $situational["playoff_arvng_w"] ?? 0 }}-{{ $situational["playoff_arvng_l"] ?? 0 }}</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-light-red-light-blue-solid-header-wildcats-between-white">
<div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>Off Win</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_offwin_w"] ?? 0 }}-{{ $situational["su_playoff_offwin_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_offwin_w"] ?? 0 }}-{{ $situational["playoff_offwin_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_offwin_w"] ?? 0 }}-{{ $situational["ou_playoff_offwin_l"] ?? 0 }}"
                    >{{ $situational["playoff_offwin_w"] ?? 0 }}-{{ $situational["playoff_offwin_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>Off Loss</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_offloss_w"] ?? 0 }}-{{ $situational["su_playoff_offloss_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_offloss_w"] ?? 0 }}-{{ $situational["playoff_offloss_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_offloss_w"] ?? 0 }}-{{ $situational["ou_playoff_offloss_l"] ?? 0 }}"
                    >{{ $situational["playoff_offloss_w"] ?? 0 }}-{{ $situational["playoff_offloss_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_vsconf_w"] ?? 0 }}-{{ $situational["su_playoff_vsconf_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_vsconf_w"] ?? 0 }}-{{ $situational["playoff_vsconf_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_vsconf_w"] ?? 0 }}-{{ $situational["ou_playoff_vsconf_l"] ?? 0 }}"
                    >{{ $situational["playoff_vsconf_w"] ?? 0 }}-{{ $situational["playoff_vsconf_l"] ?? 0 }}</h6>
                </div>
                <div class="border-light-red-light-blue-solid-header-wildcats-between-white-inside">
                    <h6>Vs NConf</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_nonconf_w"] ?? 0 }}-{{ $situational["su_playoff_nonconf_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_nonconf_w"] ?? 0 }}-{{ $situational["playoff_nonconf_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_nonconf_w"] ?? 0 }}-{{ $situational["ou_playoff_nonconf_l"] ?? 0 }}"
                    >{{ $situational["playoff_nonconf_w"] ?? 0 }}-{{ $situational["playoff_nonconf_l"] ?? 0 }}</h6>
                </div>
            </div>
        </div>
        

    
    </div>
    <!-- Added by Ian -->
    <div class="tendencies-dark-red-light-brown-wrapper">
@if(!empty($data) && !empty($data['team']))

        <div>
            <h2>{{ $data['team'] }} Weather</h2>

            <p class="forecast-text">
                Short Forecast: {{ $data['shortForecast'] ?? '' }}
                @if(!empty($data['weatherIcon']))
                    <img src="{{ asset($data['weatherIcon']) }}" 
                         alt="Weather Icon" 
                         class="forecast-icon">
                @endif
            </p>

            <p>Temp: {{ $data['temperature'] ?? '' }}</p>
            <p>Chance of Rain: {{ $data['chanceofrain'] ?? '' }}</p>
            <p>Wind Speed: {{ $data['windSpeed'] ?? '' }}</p>
            <p>Wind Direction: {{ $data['windDirection'] ?? '' }}</p>
            <p>Detailed Forecast: {{ $data['detailedForecast'] ?? '' }}</p>

        </div>
  
    @else
   
            <!-- <h2>NO Weather</h2> -->
     
@endif
  </div>
     <!-- End Added -->

{{-- Game Insights button removed: its injuries + synopsis content now lives
     in the Weather|Injuries|Synopsis|Live Odds|Schedule tab strip above. --}}
</div>


<script>
function toggleColumnsKansasSt(selectedColumn) {
    const g1Column = document.getElementById('kansas-st-g1-column');
    const g2Column = document.getElementById('kansas-st-g2-column');
    const g1Data = document.getElementById('kansas-st-g1-data');
    const g1Data2 = document.getElementById('kansas-st-g1-data-2');
    const g1Data3 = document.getElementById('kansas-st-g1-data-3');
    const g2Data = document.getElementById('kansas-st-g2-data');
    const g2Data2 = document.getElementById('kansas-st-g2-data-2');
    const g2Data3 = document.getElementById('kansas-st-g2-data-3');

    const tendenciesG1Data = document.getElementById('kansas-st-tendencies-g1-data');
    const tendenciesG2Data = document.getElementById('kansas-st-tendencies-g2-data');

    const g1Tab = document.querySelector('.kansas-st-g1-header');
    const g2Tab = document.querySelector('.kansas-st-g2-header');

    if (selectedColumn === 'g1') {
        if (g1Column) g1Column.classList.remove('is-hidden');
        if (g2Column) g2Column.classList.add('is-hidden');
        if (g1Data) g1Data.style.display = 'flex';
        if (g1Data2) g1Data2.style.display = 'flex';
        if (g1Data3) g1Data3.style.display = 'flex';
        if (g2Data) g2Data.style.display = 'none';
        if (g2Data2) g2Data2.style.display = 'none';
        if (g2Data3) g2Data3.style.display = 'none';

        if (tendenciesG1Data) tendenciesG1Data.style.display = 'block';
        if (tendenciesG2Data) tendenciesG2Data.style.display = 'none';

        if (g1Tab) { g1Tab.classList.add('is-active'); g1Tab.setAttribute('aria-pressed', 'true'); }
        if (g2Tab) { g2Tab.classList.remove('is-active'); g2Tab.setAttribute('aria-pressed', 'false'); }
    } else if (selectedColumn === 'g2') {
        if (g2Column) g2Column.classList.remove('is-hidden');
        if (g1Column) g1Column.classList.add('is-hidden');
        if (g2Data) g2Data.style.display = 'flex';
        if (g2Data2) g2Data2.style.display = 'flex';
        if (g2Data3) g2Data3.style.display = 'flex';
        if (g1Data) g1Data.style.display = 'none';
        if (g1Data2) g1Data2.style.display = 'none';
        if (g1Data3) g1Data3.style.display = 'none';

        if (tendenciesG2Data) tendenciesG2Data.style.display = 'block';
        if (tendenciesG1Data) tendenciesG1Data.style.display = 'none';

        if (g2Tab) { g2Tab.classList.add('is-active'); g2Tab.setAttribute('aria-pressed', 'true'); }
        if (g1Tab) { g1Tab.classList.remove('is-active'); g1Tab.setAttribute('aria-pressed', 'false'); }
    }
}

// Initialize with G1 active by default
document.addEventListener('DOMContentLoaded', function() {
    toggleColumnsKansasSt('g1');
});
</script>
