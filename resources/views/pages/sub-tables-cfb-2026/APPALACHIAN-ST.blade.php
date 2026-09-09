@if(!auth()->check())
<style>
/* Single overlay for entire RVNG column */
.dark-red-light-brown-table-appalachianst {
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

.dark-red-light-brown-table-appalachianst.loaded .rvng-overlay {
    opacity: 1;
}

/* cfb-light-header-contrast */
    .border-dark-red-light-brown-solid-header-appalachianst .fourteen-px,
    .border-dark-red-light-brown-solid-header-appalachianst > h6 {
        color: #000000 !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id appalachiansttable
        const table = document.querySelector('#appalachiansttable');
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
                const containerRect = document.querySelector('.dark-red-light-brown-table-appalachianst').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.dark-red-light-brown-table-appalachianst').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.dark-red-light-brown-table-appalachianst').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style> .border-dark-red-light-brown-outline-header-appalachianst {
        display: flex;
        justify-content: space-between;
        border: 1px solid #222222;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-dark-red-light-brown-outline-header-appalachianst h6 { 
        font-size: 10px;
        color: #222222;
        font-weight: 800;
    }

    .border-dark-red-light-brown-outline-header-appalachianst small { 
        /* font-size: 80% !important; */
        color: #222222;
    }

    .dark-red-light-brown-table-appalachianst th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .dark-red-light-brown-table-appalachianst table { 
    margin: 20px auto;
        border: 2px solid #222222;
    }
    .dark-red-light-brown-table-appalachianst thead tr { 
        background-color: #222222;
        border-bottom: 1px solid #000;
        color: white;
    }

    .dark-red-light-brown-table-appalachianst table tbody tr .first-column{
        font-size:9px;
        padding: 3px;
        background-color: #FFCC00;
        border-bottom: 1px solid #000000;
        color: #222222 !important;
    }

    .dark-red-light-brown-table-appalachianst table tbody tr {
        border-bottom: 1px solid #000000;
    }

    .dark-red-light-brown-table-appalachianst table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-dark-red-light-brown-solid-header-appalachianst{ 
        background-color: #FFCC00;
        border-radius: 10px;
        padding: 6px;
        color: #222222 !important;
        margin-inline: auto;
    }

    .dark-red-light-brown-solid-table-appalachianst h6{
        text-align: center;
        font-size: 10px;
        /* font-weight: 700; */
    }

    .tendencies-dark-red-light-brown-wrapper-appalachianst {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-dark-red-light-brown-wrapper-appalachianst .outline-tendencies {
        background-color: transparent;
        border: 2px solid #222222;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-dark-red-light-brown-wrapper-appalachianst .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #222222;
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

    .tendecies-dark-red-light-brown-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }


    .tendecies-dark-red-light-brown-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-dark-red-light-brown-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-dark-red-light-brown-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-dark-red-light-brown-solid-header-appalachianst-between { 
        display: flex;
        justify-content: space-between;
        /* padding-inline: 20px; */
    }

    .border-dark-red-light-brown-solid-header-appalachianst-between div {
        padding-inline: 5px;
    } 


    .border-dark-red-light-brown-solid-header-appalachianst-between-white-inside {
        display: grid !important;
        grid-template-columns: 75px 1fr !important;
        gap: 0 !important;
        align-items: center;
        justify-content: start !important;
        justify-items: start !important;
        min-width: 0;
    }
    
    .border-dark-red-light-brown-solid-header-appalachianst-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: #222222 !important;
    }

    
    .dark-red-light-brown-solid-table-appalachianst-mode {
        max-width: 100%;
        min-width: 0;
        overflow: visible;
        box-sizing: border-box;
        padding-inline: 2px;
    }

    .dark-red-light-brown-table-appalachianst[data-cfb-team-card="APPALACHIAN-ST"] {
        max-width: 100%;
        min-width: 0;
        overflow-x: hidden;
        box-sizing: border-box;
    }

    .cfb-appalachian-st-q3-row {
        align-items: flex-start !important;
        justify-content: flex-start !important;
        gap: 6px !important;
        width: 100%;
        overflow: visible;
        box-sizing: border-box;
    }
    .cfb-appalachian-st-q3-mode-col {
        flex: 0 0 auto;
        width: 112px;
        max-width: 112px;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }
    .cfb-appalachian-st-mode-box {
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
    .cfb-appalachian-st-helmet {
        width: 100px;
        height: auto;
        max-width: 100%;
        display: block;
    }
    .cfb-appalachian-st-q3-row .outline-tendencies-wrapper {
        flex: 1 1 auto;
        min-width: 0;
        max-width: calc(100% - 120px);
        overflow: visible;
        align-items: flex-start;
        gap: 6px !important;
    }
    .cfb-appalachian-st-q3-row .outline-tendencies-wrapper > div { min-width: 0; }
    .cfb-appalachian-st-q3-row .cfb-appalachian-st-tendencies-col {
        flex: 1 1 60%;
        max-width: calc(60% - 3px);
        min-width: 0;
    }
    .cfb-appalachian-st-q3-row .cfb-appalachian-st-results-col {
        flex: 1 1 40%;
        width: auto;
        min-width: 0;
        max-width: calc(40% - 3px);
        overflow: visible;
    }
    .cfb-appalachian-st-q3-row .outline-tendencies {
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
    .cfb-appalachian-st-q3-row .outline-tendencies h6 {
        font-size: 9px !important;
        white-space: normal;
        line-height: 1.1;
        text-align: center;
        margin: 0;
        max-width: 100%;
    }
    .cfb-appalachian-st-tendencies-col > .outline-tendencies {
        padding: 0.2rem 1rem !important;
        overflow: hidden;
    }
    .cfb-appalachian-st-tendencies-col > .outline-tendencies h6 {
        color: #222222 !important;
        font-weight: 700 !important;
        font-size: 9px !important;
        white-space: normal;
        letter-spacing: 0;
        line-height: 1.15;
        padding: 0 2px;
        max-width: 100%;
        box-sizing: border-box;
    }
    .cfb-appalachian-st-g-header-box {
        gap: 8px !important;
        padding: 4px 8px !important;
    }
    .cfb-appalachian-st-g-header-box .cfb-appalachian-st-g-tab {
        flex: 0 0 auto;
        width: 36px;
        max-width: 40px;
        min-width: 34px;
        height: 32px;
        min-height: 32px;
        margin: 0 !important;
        margin-bottom: 0 !important;
    }
    .cfb-appalachian-st-q3-row .cfb-mode-selector {
        height: 100%;
        width: 100%;
        align-items: stretch;
    }
    .cfb-appalachian-st-q3-row .cfb-mode-tab {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        min-height: 0;
        padding: 0 4px;
        border-radius: 6px;
        border-bottom-width: 0;
    }
    .cfb-appalachian-st-q3-row .cfb-mode-tab.is-active {
        border-bottom-width: 0;
        box-shadow: none;
        background: #222222;
        border-bottom-color: #7a6d3e;
        color: #FFFFFF !important;
    }
    .cfb-appalachian-st-q3-row .tendecies-score-data-flex h6 {
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
        line-height: 1.2;
    }
    #appalachianstendencies-g1-data .tendecies-score-data-flex h6,
    #appalachianstendencies-g2-data .tendecies-score-data-flex h6 {
        font-size: 11px !important;
    }
    @media (min-width: 768px) {
        #appalachianstendencies-g1-data,
        #appalachianstendencies-g2-data {
            margin-top: 53px;
        }
        .cfb-appalachian-st-results-col .cfb-appalachian-st-g-tabs {
            margin-top: 53px;
        }
    }
    @media (max-width: 767px) {
        #appalachianstendencies-g1-data,
        #appalachianstendencies-g2-data {
            margin-top: 0;
        }
        .cfb-appalachian-st-results-col .cfb-appalachian-st-g-tabs {
            margin-top: 2px;
        }
        .cfb-appalachian-st-tendencies-spacer {
            display: flex !important;
            margin-bottom: 10px !important;
        }
    }
    .cfb-appalachian-st-g-tabs {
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
    .cfb-appalachian-st-g-tabs > div {
        width: 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .cfb-appalachian-st-g-tabs > div.is-hidden {
        display: none !important;
    }
    .cfb-appalachian-st-g-tab {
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
    .cfb-appalachian-st-g-tab h6 {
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
    .cfb-appalachian-st-g-tab.is-active {
        background: #222222;
        border-color: #7a6d3e;
        box-shadow: inset 0 -2px 0 rgba(0,0,0,.12);
    }
    .cfb-appalachian-st-g-tab.is-active h6 {
        color: #fff !important;
        font-weight: 800 !important;
    }
    @media (max-width: 767px) {
        .cfb-appalachian-st-g-tab {
            min-width: 28px;
            max-width: 32px;
            min-height: 28px;
            padding: 4px 6px;
            border-radius: 6px;
        }
        .cfb-appalachian-st-g-tab h6 { font-size: 10px !important; }
        .cfb-appalachian-st-g-header-box .cfb-appalachian-st-g-tab {
            width: 32px;
            height: 28px;
            min-height: 28px;
        }
        .cfb-appalachian-st-tendencies-col > .outline-tendencies h6 {
            font-size: 8px !important;
        }
        .dark-red-light-brown-table-appalachianst[data-cfb-team-card="APPALACHIAN-ST"],
        .dark-red-light-brown-solid-table-appalachianst-mode {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            overflow-x: hidden;
                    }
        .dark-red-light-brown-table-appalachianst[data-cfb-team-card="APPALACHIAN-ST"] table {
            width: 100%;
            min-width: 0;
        }
        .cfb-appalachian-st-q3-row {
            flex-wrap: wrap !important;
            gap: 10px !important;
            overflow: visible;
        }
        .cfb-appalachian-st-q3-mode-col {
            flex: 1 1 100%;
            width: 100%;
            max-width: 100%;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .cfb-appalachian-st-mode-box {
            flex: 1 1 auto;
            width: auto;
            max-width: calc(100% - 88px);
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px;
            padding: 4px 6px !important;
        }
        .cfb-appalachian-st-q3-row .outline-tendencies {
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px;
        }
        .cfb-appalachian-st-helmet {
            width: 72px;
            flex: 0 0 72px;
        }
        .cfb-appalachian-st-q3-row .outline-tendencies-wrapper {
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
        .cfb-appalachian-st-q3-row .cfb-appalachian-st-tendencies-col {
            flex: 1 1 60% !important;
            max-width: calc(60% - 3px) !important;
            min-width: 0;
            width: auto !important;
            overflow: visible;
        }
        .cfb-appalachian-st-q3-row .cfb-appalachian-st-results-col {
            flex: 1 1 40% !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: calc(40% - 3px) !important;
        }
    }
    @media (max-width: 420px) {
        .cfb-appalachian-st-q3-mode-col {
            flex-direction: column;
            align-items: stretch;
        }
        .cfb-appalachian-st-mode-box {
            max-width: 100%;
            width: 100%;
        }
        .cfb-appalachian-st-helmet {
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
    .border-dark-red-light-brown-solid-header-appalachianst-between-white-inside h6 {
    color: #222222 !important;
}

    /* App State restore — gold panels + black type (original) */
    [data-cfb-team-card="APPALACHIAN-ST"] .border-dark-red-light-brown-solid-header-appalachianst {
        background-color: #FFCC00 !important;
        color: #222222 !important;
    }
    [data-cfb-team-card="APPALACHIAN-ST"] .border-dark-red-light-brown-solid-header-appalachianst > h6,
    [data-cfb-team-card="APPALACHIAN-ST"] .border-dark-red-light-brown-solid-header-appalachianst .fourteen-px {
        color: #222222 !important;
    }
    [data-cfb-team-card="APPALACHIAN-ST"] table tbody tr .first-column {
        background-color: #FFCC00 !important;
        color: #222222 !important;
    }
    [data-cfb-team-card="APPALACHIAN-ST"] .border-dark-red-light-brown-solid-header-appalachianst-between-white-inside h6 {
        color: #222222 !important;
        text-align: start !important;
    }
</style>

<!--dark-red-light-brown TABLE OUTLINE COLOR-->
<div class="dark-red-light-brown-table-appalachianst" data-cfb-team-card="APPALACHIAN-ST" data-cfb-card-mode="ats">
    <div class="border-dark-red-light-brown-outline-header-appalachianst">
        <div>
            <h6>RUSH: {{ $situational["rush_off"] ?? '-' }}</h6>
            <h6>OYPR: {{ $situational["oypr"] ?? '-' }}</h6>
            <h6>PASS: {{ $situational["pass_off"] ?? '-' }}</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">APPALACHIAN STATE MOUNTAINEERS</h6>
            <small class="team_rank">{{ $situational["wins"] ?? 0 }} Wins {{ $situational["losses"] ?? 0 }} Losses  •  {{ $situational["conference"] ?? '-' }}@if(!empty($situational["ranking"]))  •  Rank #{{ $situational["ranking"] }}@endif</small>
        </div>

        <div>
            <h6>RUSH: {{ $situational["rush_def"] ?? '-' }}</h6>
            <h6>DYPR: {{ $situational["dypr"] ?? '-' }}</h6>
            <h6>PASS: {{ $situational["pass_def"] ?? '-' }}</h6>
        </div>
    </div>

    <table class="table_ou" id="appalachiansttable">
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
        <tr style="background-color: #222222;color:white;">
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

    <div class="tendencies-dark-red-light-brown-wrapper-appalachianst"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;"
                data-cfb-mode-label
                data-label-su="APPS SU RESULTS vs ALL FOES SINCE 2022"
                data-label-ats="APPS ATS RESULTS vs ALL FOES SINCE 2022"
                data-label-ou="APPS OU RESULTS vs ALL FOES SINCE 2022">APPS ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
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

@include('pages._game_tabs', [
    'accent'          => '#FFCC00',
    'teamSlug'        => 'appalachian-st',
    'teamDisplayName' => 'Appalachian State',
    'teamId'          => 243,
    'injuries'        => $injuries ?? null,
    'margins'         => $margins ?? [],
    'games'           => $games ?? [],
])
</div>

<!--### dark-red-light-brown TABLE SOLID COLOR-->
<div class="dark-red-light-brown-solid-table-appalachianst dark-red-light-brown-solid-table-appalachianst-mode" data-cfb-team-card="APPALACHIAN-ST" data-cfb-card-mode="ats">
    <div class="border-dark-red-light-brown-solid-header-appalachianst">
        @php $qh = ($quarterHeaders ?? [])['APPALACHIAN-ST'] ?? null; $qNick = 'APPS'; @endphp
        <h6 class="fourteen-px"
            data-cfb-mode-label
            data-label-su="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'SU') }}"
            data-label-ats="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'ATS') }}"
            data-label-ou="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'OU') }}">{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'ATS') }}</h6>
        <h6 class="fourteen-px">HOME: {{ $qh['home'] ?? '0-0' }} &bull; AWAY: {{ $qh['away'] ?? '0-0' }} &bull; FAVS: {{ $qh['favs'] ?? '0-0' }} &bull; DOGS: {{ $qh['dogs'] ?? '0-0' }}</h6>
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper-appalachianst cfb-appalachian-st-q3-row" style="padding: 10px 0 !important;">
        <div class="cfb-appalachian-st-q3-mode-col">
            <div class="outline-tendencies cfb-appalachian-st-mode-box">
                <div class="cfb-mode-selector" role="tablist" aria-label="APPALACHIAN STATE MOUNTAINEERS mode SU ATS OU" data-cfb-mode-selector>
                    <button type="button" class="cfb-mode-tab" role="tab" data-cfb-mode="su" aria-selected="false">SU</button>
                    <button type="button" class="cfb-mode-tab is-active" role="tab" data-cfb-mode="ats" aria-selected="true">ATS</button>
                    <button type="button" class="cfb-mode-tab" role="tab" data-cfb-mode="ou" aria-selected="false">OU</button>
                </div>
            </div>
            <img src="{{ asset('img/CFB_Helmets/appalachianst.png') }}" width="100" height="100" class="img-fluid cfb-appalachian-st-helmet" alt="APPALACHIAN STATE MOUNTAINEERS">
        </div>

        <div class="outline-tendencies-wrapper" style="display: flex; gap: 6px;">
            <div class="cfb-appalachian-st-tendencies-col">
                <div class="outline-tendencies" style="display: flex; align-items: center; justify-content: center; margin-bottom: 5px;">
                    <h6>APPS {{ \App\Services\TeamQuarterHeader::quarter($qh) }}<br>TENDENCIES</h6>
                </div>

                <div id="appalachianstendencies-g1-data">
                        @foreach (range(1, 6) as $tendSlot)
                            @php $tendLine = $situational["tend_g1_line{$tendSlot}"] ?? ''; @endphp
                            <div class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="height:20px;">{{ $tendLine }}</h6>
                            </div>
                        @endforeach
                </div>

                <div id="appalachianstendencies-g2-data" style="display: none;">
                        @foreach (range(1, 3) as $tendSlot)
                            @php $tendLine = $situational["tend_g2_line{$tendSlot}"] ?? ''; @endphp
                            <div class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="height:20px;">{{ $tendLine }}</h6>
                            </div>
                        @endforeach
                </div>
            </div>

            @auth
            <div class="cfb-appalachian-st-results-col">
                <div class="outline-tendencies cfb-appalachian-st-g-header-box" style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 5px;">
                    <div class="tendecies-score-data-flex appalachianst-g1-header cfb-appalachian-st-g-tab is-active" role="button" tabindex="0" aria-pressed="true" onclick="toggleColumnsappalachianst('g1')">
                        <h6>G1</h6>
                    </div>
                    <div class="tendecies-score-data-flex appalachianst-g2-header cfb-appalachian-st-g-tab" role="button" tabindex="0" aria-pressed="false" onclick="toggleColumnsappalachianst('g2')">
                        <h6>G2</h6>
                    </div>
                </div>

                <div class="cfb-appalachian-st-g-tabs">
                    <div id="appalachianst-g1-column">
                        <div id="appalachianst-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="appalachianst-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="appalachianst-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>

                    <div id="appalachianst-g2-column" class="is-hidden">
                        <div id="appalachianst-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="appalachianst-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="appalachianst-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="locked-content cfb-appalachian-st-results-col" style="cursor: pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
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

    <div class="tendencies-dark-red-light-brown-wrapper-appalachianst">
        <div class="outline-tendencies w-100">
            <h6 style="font-size: 11.5px;">APPS ATS RESULTS VS {{ strtoupper($situational['conference'] ?? 'CONFERENCE') }} FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Home</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_home_w"] ?? 0 }}-{{ $situational["su_conf_home_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_home_w"] ?? 0 }}-{{ $situational["ou_conf_home_l"] ?? 0 }}"
                >{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Fav</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_hfav_w"] ?? 0 }}-{{ $situational["su_conf_hfav_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_hfav_w"] ?? 0 }}-{{ $situational["ou_conf_hfav_l"] ?? 0 }}"
                >{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Dog</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_hdog_w"] ?? 0 }}-{{ $situational["su_conf_hdog_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_hdog_w"] ?? 0 }}-{{ $situational["ou_conf_hdog_l"] ?? 0 }}"
                >{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_hrvng_w"] ?? 0 }}-{{ $situational["su_conf_hrvng_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_hrvng_w"] ?? 0 }}-{{ $situational["ou_conf_hrvng_l"] ?? 0 }}"
                >{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Away</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_away_w"] ?? 0 }}-{{ $situational["su_conf_away_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_away_w"] ?? 0 }}-{{ $situational["ou_conf_away_l"] ?? 0 }}"
                >{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Fav</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_afav_w"] ?? 0 }}-{{ $situational["su_conf_afav_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_afav_w"] ?? 0 }}-{{ $situational["ou_conf_afav_l"] ?? 0 }}"
                >{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Dog</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_adog_w"] ?? 0 }}-{{ $situational["su_conf_adog_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_adog_w"] ?? 0 }}-{{ $situational["ou_conf_adog_l"] ?? 0 }}"
                >{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_arvng_w"] ?? 0 }}-{{ $situational["su_conf_arvng_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_arvng_w"] ?? 0 }}-{{ $situational["ou_conf_arvng_l"] ?? 0 }}"
                >{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}</h6>
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_hmoffaway_w"] ?? 0 }}-{{ $situational["su_conf_hmoffaway_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_hmoffaway_w"] ?? 0 }}-{{ $situational["conf_hmoffaway_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_hmoffaway_w"] ?? 0 }}-{{ $situational["ou_conf_hmoffaway_l"] ?? 0 }}"
                >{{ $situational["conf_hmoffaway_w"] ?? 0 }}-{{ $situational["conf_hmoffaway_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_bbhome_w"] ?? 0 }}-{{ $situational["su_conf_bbhome_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_bbhome_w"] ?? 0 }}-{{ $situational["conf_bbhome_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_bbhome_w"] ?? 0 }}-{{ $situational["ou_conf_bbhome_l"] ?? 0 }}"
                >{{ $situational["conf_bbhome_w"] ?? 0 }}-{{ $situational["conf_bbhome_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_awoffhome_w"] ?? 0 }}-{{ $situational["su_conf_awoffhome_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_awoffhome_w"] ?? 0 }}-{{ $situational["conf_awoffhome_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_awoffhome_w"] ?? 0 }}-{{ $situational["ou_conf_awoffhome_l"] ?? 0 }}"
                >{{ $situational["conf_awoffhome_w"] ?? 0 }}-{{ $situational["conf_awoffhome_l"] ?? 0 }}</h6>
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                <h6 data-cfb-mode-value
                    data-val-su="{{ $situational["su_conf_bbaway_w"] ?? 0 }}-{{ $situational["su_conf_bbaway_l"] ?? 0 }}"
                    data-val-ats="{{ $situational["conf_bbaway_w"] ?? 0 }}-{{ $situational["conf_bbaway_l"] ?? 0 }}"
                    data-val-ou="{{ $situational["ou_conf_bbaway_w"] ?? 0 }}-{{ $situational["ou_conf_bbaway_l"] ?? 0 }}"
                >{{ $situational["conf_bbaway_w"] ?? 0 }}-{{ $situational["conf_bbaway_l"] ?? 0 }}</h6>
            </div>
        </div>
    </div>

    <div class="border-dark-red-light-brown-solid-header-appalachianst" style="background-color:#FFCC00;color:#000000">
        <h6>APPS vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-dark-red-light-brown-solid-header-appalachianst-between mt-2"  style="color:#000000 !important">
            <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white">
            <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside" >
                    <h6>Home</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_home_w"] ?? 0 }}-{{ $situational["su_playoff_home_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_home_w"] ?? 0 }}-{{ $situational["playoff_home_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_home_w"] ?? 0 }}-{{ $situational["ou_playoff_home_l"] ?? 0 }}"
                    >{{ $situational["playoff_home_w"] ?? 0 }}-{{ $situational["playoff_home_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>H Fav</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_hfav_w"] ?? 0 }}-{{ $situational["su_playoff_hfav_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_hfav_w"] ?? 0 }}-{{ $situational["playoff_hfav_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_hfav_w"] ?? 0 }}-{{ $situational["ou_playoff_hfav_l"] ?? 0 }}"
                    >{{ $situational["playoff_hfav_w"] ?? 0 }}-{{ $situational["playoff_hfav_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>H Dog</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_hdog_w"] ?? 0 }}-{{ $situational["su_playoff_hdog_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_hdog_w"] ?? 0 }}-{{ $situational["playoff_hdog_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_hdog_w"] ?? 0 }}-{{ $situational["ou_playoff_hdog_l"] ?? 0 }}"
                    >{{ $situational["playoff_hdog_w"] ?? 0 }}-{{ $situational["playoff_hdog_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>H vRvg</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_hrvng_w"] ?? 0 }}-{{ $situational["su_playoff_hrvng_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_hrvng_w"] ?? 0 }}-{{ $situational["playoff_hrvng_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_hrvng_w"] ?? 0 }}-{{ $situational["ou_playoff_hrvng_l"] ?? 0 }}"
                    >{{ $situational["playoff_hrvng_w"] ?? 0 }}-{{ $situational["playoff_hrvng_l"] ?? 0 }}</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white">
            <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>Away</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_away_w"] ?? 0 }}-{{ $situational["su_playoff_away_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_away_w"] ?? 0 }}-{{ $situational["playoff_away_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_away_w"] ?? 0 }}-{{ $situational["ou_playoff_away_l"] ?? 0 }}"
                    >{{ $situational["playoff_away_w"] ?? 0 }}-{{ $situational["playoff_away_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>A Fav</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_afav_w"] ?? 0 }}-{{ $situational["su_playoff_afav_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_afav_w"] ?? 0 }}-{{ $situational["playoff_afav_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_afav_w"] ?? 0 }}-{{ $situational["ou_playoff_afav_l"] ?? 0 }}"
                    >{{ $situational["playoff_afav_w"] ?? 0 }}-{{ $situational["playoff_afav_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>A Dog</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_adog_w"] ?? 0 }}-{{ $situational["su_playoff_adog_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_adog_w"] ?? 0 }}-{{ $situational["playoff_adog_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_adog_w"] ?? 0 }}-{{ $situational["ou_playoff_adog_l"] ?? 0 }}"
                    >{{ $situational["playoff_adog_w"] ?? 0 }}-{{ $situational["playoff_adog_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>AwRvg</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_arvng_w"] ?? 0 }}-{{ $situational["su_playoff_arvng_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_arvng_w"] ?? 0 }}-{{ $situational["playoff_arvng_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_arvng_w"] ?? 0 }}-{{ $situational["ou_playoff_arvng_l"] ?? 0 }}"
                    >{{ $situational["playoff_arvng_w"] ?? 0 }}-{{ $situational["playoff_arvng_l"] ?? 0 }}</h6>
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white">
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>Off Win</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_offwin_w"] ?? 0 }}-{{ $situational["su_playoff_offwin_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_offwin_w"] ?? 0 }}-{{ $situational["playoff_offwin_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_offwin_w"] ?? 0 }}-{{ $situational["ou_playoff_offwin_l"] ?? 0 }}"
                    >{{ $situational["playoff_offwin_w"] ?? 0 }}-{{ $situational["playoff_offwin_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6> Off Loss</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_offloss_w"] ?? 0 }}-{{ $situational["su_playoff_offloss_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_offloss_w"] ?? 0 }}-{{ $situational["playoff_offloss_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_offloss_w"] ?? 0 }}-{{ $situational["ou_playoff_offloss_l"] ?? 0 }}"
                    >{{ $situational["playoff_offloss_w"] ?? 0 }}-{{ $situational["playoff_offloss_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>vs Conf</h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_vsconf_w"] ?? 0 }}-{{ $situational["su_playoff_vsconf_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_vsconf_w"] ?? 0 }}-{{ $situational["playoff_vsconf_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_vsconf_w"] ?? 0 }}-{{ $situational["ou_playoff_vsconf_l"] ?? 0 }}"
                    >{{ $situational["playoff_vsconf_w"] ?? 0 }}-{{ $situational["playoff_vsconf_l"] ?? 0 }}</h6>
                </div>
                <div class="border-dark-red-light-brown-solid-header-appalachianst-between-white-inside">
                    <h6>Non Conf </h6>
                    <h6 data-cfb-mode-value
                        data-val-su="{{ $situational["su_playoff_nonconf_w"] ?? 0 }}-{{ $situational["su_playoff_nonconf_l"] ?? 0 }}"
                        data-val-ats="{{ $situational["playoff_nonconf_w"] ?? 0 }}-{{ $situational["playoff_nonconf_l"] ?? 0 }}"
                        data-val-ou="{{ $situational["ou_playoff_nonconf_w"] ?? 0 }}-{{ $situational["ou_playoff_nonconf_l"] ?? 0 }}"
                    >{{ $situational["playoff_nonconf_w"] ?? 0 }}-{{ $situational["playoff_nonconf_l"] ?? 0 }}</h6>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function toggleColumnsappalachianst(selectedColumn) {
    const g1Column = document.getElementById('appalachianst-g1-column');
    const g2Column = document.getElementById('appalachianst-g2-column');
    const g1Data = document.getElementById('appalachianst-g1-data');
    const g1Data2 = document.getElementById('appalachianst-g1-data-2');
    const g1Data3 = document.getElementById('appalachianst-g1-data-3');
    const g2Data = document.getElementById('appalachianst-g2-data');
    const g2Data2 = document.getElementById('appalachianst-g2-data-2');
    const g2Data3 = document.getElementById('appalachianst-g2-data-3');

    const tendenciesG1Data = document.getElementById('appalachianstendencies-g1-data');
    const tendenciesG2Data = document.getElementById('appalachianstendencies-g2-data');

    const g1Tab = document.querySelector('.appalachianst-g1-header');
    const g2Tab = document.querySelector('.appalachianst-g2-header');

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
    toggleColumnsappalachianst('g1');
});
</script>


