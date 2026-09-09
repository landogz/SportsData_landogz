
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
.pure-slight-blue-with-slight-grey-table {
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
    font-size: 32px;
}

.pure-slight-blue-with-slight-grey-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id indtable
        const table = document.querySelector('#indtable');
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
                const containerRect = document.querySelector('.pure-slight-blue-with-slight-grey-table').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.pure-slight-blue-with-slight-grey-table').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.pure-slight-blue-with-slight-grey-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style>
    .border-pure-slight-blue-with-slight-grey-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #00427E;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-pure-slight-blue-with-slight-grey-outline-header h6 { 
        font-size: 10px;
        color: #00427E;
        font-weight: 800;
    }

    .border-pure-slight-blue-with-slight-grey-outline-header small { 
        font-size: 80% !important;
    }

    .pure-slight-blue-with-slight-grey-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .pure-slight-blue-with-slight-grey-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .pure-slight-blue-with-slight-grey-table thead tr,.site-foe-colts { 
        background-color: #B1BAC0;
        border-bottom: 1px solid #000;
        color: white;
    }
.pure-slight-blue-with-slight-grey-table table tbody tr .first-column {
    padding: 3px;
    background-color: transparent;
    border-bottom: 1px solid #AFBFCE;
    color: #00427E !important;
    font-size: 10px !important;
}

/* Mobile responsive font sizes */
@media (max-width: 768px) {
    .pure-slight-blue-with-slight-grey-table table tbody tr td.first-column {
        font-size: 9px !important;
    }
    
    .pure-slight-blue-with-slight-grey-table table tbody tr td {
        font-size: 9px !important;
    }
}

    .pure-slight-blue-with-slight-grey-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .pure-slight-blue-with-slight-grey-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-pure-slight-blue-with-slight-grey-solid-header { 
        background-color: #00427E;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .pure-slight-blue-with-slight-grey-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-pure-slight-blue-with-slight-grey-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-pure-slight-blue-with-slight-grey-wrapper .outline-tendencies {
        background-color: #B1BAC0;
        border: 2px solid  #00427E;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-pure-slight-blue-with-slight-grey-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #fff;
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

    .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between { 
        display: flex;
        justify-content: center; padding: 5px 0px;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    

    .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-pure-slight-blue-with-slight-grey-solid-header-between { 
        display: flex;
        justify-content: center; padding: 5px 0px;
        /* padding-inline: 20px; */
    }

    .border-pure-slight-blue-with-slight-grey-solid-header-between div {
        padding-inline: 5px;
    } 

    

    .border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }
.categories-border-right-headerind{
    border-right: 1px solid black !important;
}

.text-center{
    text-align: center !important;
}
.second-column-background{
    background-color: white;
    color: black;
}

    /* Q2: mode+helmet | tendencies | G1/G2/G3 (Dallas mockup) */
    .nfl-colts-q2-row {
        align-items: flex-start !important;
        justify-content: flex-start !important;
        gap: 6px !important;
        width: 100%;
        overflow: visible;
        box-sizing: border-box;
    }
    .nfl-colts-q2-mode-col {
        flex: 0 0 auto;
        width: 112px;
        max-width: 112px;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }
    .nfl-colts-mode-box {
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
    .nfl-colts-helmet {
        width: 100px;
        height: auto;
        max-width: 100%;
        display: block;
    }
    .nfl-colts-q2-row .outline-tendencies-wrapper {
        flex: 1 1 auto;
        min-width: 0;
        max-width: calc(100% - 120px);
        overflow: visible;
        align-items: flex-start;
        gap: 6px !important;
    }
    .nfl-colts-q2-row .outline-tendencies-wrapper > div {
        min-width: 0;
    }
    .nfl-colts-q2-row .nfl-colts-tendencies-col {
        flex: 1 1 60%;
        max-width: calc(60% - 3px);
        min-width: 0;
    }
    .nfl-colts-q2-row .nfl-colts-results-col {
        flex: 1 1 40%;
        width: auto;
        min-width: 0;
        max-width: calc(40% - 3px);
        overflow: visible;
    }
    .nfl-colts-q2-row .outline-tendencies {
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
        background-color: #D3DAE4 !important;
        border: 1px solid #002C5F !important;
    }
    .nfl-colts-q2-row .outline-tendencies h6 {
        font-size: 9px !important;
        white-space: normal;
        line-height: 1.1;
        text-align: center;
        margin: 0;
        max-width: 100%;
    }
    .nfl-colts-tendencies-col > .outline-tendencies {
        padding: 0.2rem 1rem !important;
        overflow: hidden;
    }
    .nfl-colts-tendencies-col > .outline-tendencies h6 {
        color: #002C5F !important;
        font-weight: 700 !important;
        font-size: 9px !important;
        white-space: normal;
        letter-spacing: 0;
        line-height: 1.15;
        padding: 0 2px;
        max-width: 100%;
        box-sizing: border-box;
    }
    .nfl-colts-g-header-box {
        gap: 4px !important;
        padding: 4px 6px !important;
    }
    .nfl-colts-g-header-box .nfl-colts-g-tab {
        flex: 0 0 auto;
        width: 30px;
        max-width: 32px;
        min-width: 28px;
        height: 30px;
        min-height: 30px;
        margin: 0 !important;
        margin-bottom: 0 !important;
    }
    .nfl-colts-q2-row .nfl-mode-selector {
        height: 100%;
        width: 100%;
        align-items: stretch;
    }
    .nfl-colts-q2-row .nfl-mode-tab {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        min-height: 0;
        padding: 0 4px;
        border-radius: 6px;
        border-bottom-width: 0;
    }
    .nfl-colts-q2-row .nfl-mode-tab.is-active {
        border-bottom-width: 0;
        box-shadow: none;
        background: #002C5F;
        color: #fff;
    }
    .nfl-colts-q2-row .tendecies-score-data-flex h6 {
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
        line-height: 1.2;
    }
    #colts-tendencies-g1-data .tendecies-score-data-flex h6,
    #colts-tendencies-g2-data .tendecies-score-data-flex h6,
    #colts-tendencies-g3-data .tendecies-score-data-flex h6 {
        font-size: 11px !important;
    }
    @media (min-width: 768px) {
        #colts-tendencies-g1-data,
        #colts-tendencies-g2-data,
        #colts-tendencies-g3-data {
            margin-top: 53px;
        }
        .nfl-colts-results-col .nfl-colts-g-tabs {
            margin-top: 53px;
        }
    }
    @media (max-width: 767px) {
        #colts-tendencies-g1-data,
        #colts-tendencies-g2-data,
        #colts-tendencies-g3-data {
            margin-top: 0;
        }
        .nfl-colts-results-col .nfl-colts-g-tabs {
            margin-top: 2px;
        }
    }
    .nfl-colts-g-tabs {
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
    .nfl-colts-g-tabs > div {
        width: 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .nfl-colts-g-tabs > div.is-hidden {
        display: none !important;
    }
    .nfl-colts-g-tab {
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
    .nfl-colts-g-tab h6 {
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
    .nfl-colts-g-tab.is-active {
        background: #002C5F;
        border-color: #001A38;
        box-shadow: inset 0 -2px 0 rgba(0,0,0,.12);
    }
    .nfl-colts-g-tab.is-active h6 {
        color: #fff !important;
        font-weight: 800 !important;
    }
    @media (max-width: 767px) {
        .nfl-colts-g-tab {
            min-width: 28px;
            max-width: 32px;
            min-height: 28px;
            padding: 4px 6px;
            border-radius: 6px;
        }
        .nfl-colts-g-header-box .nfl-colts-g-tab {
            width: 32px;
            height: 28px;
            min-height: 28px;
        }
        .nfl-colts-g-tab h6 {
            font-size: 10px !important;
        }
        .nfl-colts-q2-row {
            flex-wrap: wrap !important;
            gap: 10px !important;
        }
        .nfl-colts-q2-mode-col {
            flex: 1 1 100%;
            width: 100%;
            max-width: 100%;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .nfl-colts-mode-box {
            flex: 1 1 auto;
            max-width: calc(100% - 88px);
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px;
        }
        .nfl-colts-q2-row .outline-tendencies {
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px;
        }
        .nfl-colts-helmet {
            width: 72px;
            flex: 0 0 72px;
        }
        .nfl-colts-q2-row .outline-tendencies-wrapper {
            flex: 1 1 100%;
            max-width: 100%;
            width: 100%;
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            gap: 6px;
        }
        .nfl-colts-q2-row .nfl-colts-tendencies-col {
            flex: 1 1 60% !important;
            max-width: calc(60% - 3px) !important;
        }
        .nfl-colts-q2-row .nfl-colts-results-col {
            flex: 1 1 40% !important;
            max-width: calc(40% - 3px) !important;
        }
        .nfl-colts-tendencies-col > .outline-tendencies h6 {
            font-size: 8px !important;
        }
    }
    @media (max-width: 420px) {
        .nfl-colts-q2-mode-col {
            flex-direction: column;
            align-items: stretch;
        }
        .nfl-colts-mode-box {
            max-width: 100%;
            width: 100%;
        }
        .nfl-colts-helmet {
            width: 64px;
            flex: 0 0 auto;
            margin-inline: auto;
        }
    }
</style>

<!--pure-slight-blue-with-slight-grey TABLE OUTLINE COLOR-->
<div class="pure-slight-blue-with-slight-grey-table" data-nfl-team-card="INDIANAPOLIS-COLTS" data-nfl-card-mode="ats">
    <div class="border-pure-slight-blue-with-slight-grey-outline-header">
        <div>
            <h6>RUSH: @auth {{ $situational["rush_off"] ?? '-' }} @else 🔒 @endauth</h6>
            <h6>OYPR: @auth {{ $situational["oypr"] ?? '-' }} @else 🔒 @endauth</h6>
            <h6>PASS: @auth {{ $situational["pass_off"] ?? '-' }} @else 🔒 @endauth</h6>
        </div>

        <div>
            <h6>INDIANAPOLIS COLTS • AFC SOUTH</h6>
            <small>{{ $situational["wins"] ?? 0 }}-{{ $situational["losses"] ?? 0 }}  •  {{ $situational["conference"] ?? '-' }}@if(!empty($situational["ranking"]))  •  Rank #{{ $situational["ranking"] }}@endif</small>
        </div>

        <div>
            <h6>RUSH: @auth {{ $situational["rush_def"] ?? '-' }} @else 🔒 @endauth</h6>
            <h6>DYPR: @auth {{ $situational["dypr"] ?? '-' }} @else 🔒 @endauth</h6>
            <h6>PASS: @auth {{ $situational["pass_def"] ?? '-' }} @else 🔒 @endauth</h6>
        </div>
    </div>

    <table id="indtable">
        <thead>
            <tr>
                <th class="categories-border-right-headerind">SITE/FOE</th>
                <th class="categories-border-right-headerind" style="padding-inline: 0px !important; text-align: center !important;">RVNG</th>
                <th class="categories-border-right-headerind" style="text-align: center !important;">DATE</th>
                <th class="categories-border-right-headerind nfl-col-su" style="text-align: center !important;">SU</th>
                <th class="categories-border-right-headerind" style="text-align: center !important;">PF-PA</th>
                <th class="categories-border-right-headerind nfl-col-ats" style="padding: 0px !important;text-align: center !important;">LINE</th>
                <th class="categories-border-right-headerind nfl-col-ats" style="text-align: center !important;">ROLE</th>
                <th class="nfl-col-ou" style="text-align: center !important;">OU</th>

            </tr>
        </thead>

        <tbody class="table_ou">
                                     @foreach ($teamStats as $stat)

        <tr>
            <td class="first-column">{{  $stat->team_name }}</td>
            <td class="categories-border-right second-column-background" style=" text-align: center !important;">{{ $stat->rvng ?? '' }}</td>
                <td class="categories-border-right" style="text-align: center !important;">{{ \Carbon\Carbon::parse($stat->created_at ?? $stat->created_at)->format('m/d') }}</td>
        @auth
            <td class="categories-border-right nfl-col-su" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
           
            <td style="text-align: center !important;">{{ $stat->points_summary }}</td>
            <td class="nfl-col-ats" style="padding: 0px !important; text-align: center !important;">{{ $stat->game_line }}</td>
             <td class="categories-border-right nfl-col-ats" style="text-align: center !important;">{{ $stat->RH }}{{ $stat->DF }}{{ $stat->WLP }}</td>
             <td class="categories-border-right nfl-col-ou" style="text-align: center !important;">{{ $stat->over_under_result }}</td>
               @else
                <td class="categories-border-right locked-table-cell nfl-col-su" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="nfl-col-ats" style="text-align: center;">{{ $stat->game_line }}</td>
                <td class="categories-border-right locked-table-cell nfl-col-ats" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
               
             <td class="categories-border-right locked-table-cell nfl-col-ou" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                   @endauth   
        
        </tr>

@endforeach

            <tr class="site-foe-colts">
                <td class="first-column" style="background: white;"></td>
                <td style="color: white !important;"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="2"
                    style="color: white !important;"
                    data-nfl-mode-label
                    data-label-su="SU SERIES"
                    data-label-ats="ATS SERIES"
                    data-label-ou="OU SERIES">ATS SERIES</td>
                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>

                      @forelse($games as $game)
            <tr>
                 <td class="first-column">{{ $game->team_name }} •</td>
                  <td class="categories-border-right second-column-background" style=" text-align: center !important;">{{ $game->rvng ?? '' }}</td>
                <td class="categories-border-right">   
                    {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
          
           
                
            </tr>
        @empty
        
        @endforelse

        </tbody>
    </table>

@include('pages._game_tabs', [
    'teamSlug'        => 'indianapolis-colts',
    'teamDisplayName' => 'Indianapolis Colts',
    'teamId'          => 25,
    'injuries'        => $injuries ?? null,
    'margins'         => $margins ?? [],
    'games'           => $games ?? [],
])
</div>

<!--### pure-slight-blue-with-slight-grey TABLE SOLID COLOR-->
<div class="pure-slight-blue-with-slight-grey-solid-table" data-nfl-team-card="INDIANAPOLIS-COLTS" data-nfl-card-mode="ats">
    <div class="border-pure-slight-blue-with-slight-grey-solid-header">
        @php $qh = ($quarterHeaders ?? [])['INDIANAPOLIS-COLTS'] ?? null; $qNick = 'COLTS'; @endphp
        <h6 class="fourteen-px"
            data-nfl-mode-label
            data-label-su="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'SU') }}"
            data-label-ats="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'ATS') }}"
            data-label-ou="{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'OU') }}">{{ \App\Services\TeamQuarterHeader::title($qh, $qNick, 'ATS') }}</h6>
        @auth
        <h6 class="fourteen-px">HOME: {{ $qh['home'] ?? '0-0' }} &bull; AWAY: {{ $qh['away'] ?? '0-0' }} &bull; FAVS: {{ $qh['favs'] ?? '0-0' }} &bull; DOGS: {{ $qh['dogs'] ?? '0-0' }}</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-pure-slight-blue-with-slight-grey-wrapper nfl-colts-q2-row" style="padding: 10px 0 !important;">
        <div class="nfl-colts-q2-mode-col">
            <div class="outline-tendencies nfl-colts-mode-box">
                <div class="nfl-mode-selector" role="tablist" aria-label="Indianapolis Colts mode SU ATS OU" data-nfl-mode-selector>
                    <button type="button" class="nfl-mode-tab" role="tab" data-nfl-mode="su" aria-selected="false">SU</button>
                    <button type="button" class="nfl-mode-tab is-active" role="tab" data-nfl-mode="ats" aria-selected="true">ATS</button>
                    <button type="button" class="nfl-mode-tab" role="tab" data-nfl-mode="ou" aria-selected="false">OU</button>
                </div>
            </div>
            <img src="{{ asset('img/helmets/INDIANAPOLIS COLTS.png') }}" width="100" height="100" class="img-fluid nfl-colts-helmet" alt="Indianapolis Colts">
        </div>

        <div class="outline-tendencies-wrapper" style="display: flex; gap: 6px;">
            <div class="nfl-colts-tendencies-col">
                <div class="outline-tendencies" style="display: flex; align-items: center; justify-content: center; margin-bottom: 5px;">
                    <h6>COLTS {{ \App\Services\TeamQuarterHeader::quarter($qh) }}<br>TENDENCIES</h6>
                </div>

                @auth
                <div id="colts-tendencies-g1-data">
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;">8-0 Ø DD $ATS L vs NDv</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;">9-1 & Ou Aw vs F Ø Ws</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;">12-2 H Both +500 F Ø Ndiv</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;">9-3 Ø DD Hm Ws</h6>
                    </div>
                </div>

                <div id="colts-tendencies-g2-data" style="display: none;">
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;"></h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;"></h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;"></h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;"></h6>
                    </div>
                </div>

                <div id="colts-tendencies-g3-data" style="display: none;">
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;"></h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;"></h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;"></h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;"></h6>
                    </div>
                </div>
                @else
                <div class="locked-content" style="cursor: pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; padding: 5px 0px;">
                        <h6 style="color: #6c757d; margin: 0;">Sign in to view</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; padding: 5px 0px;">
                        <h6 style="color: #6c757d; margin: 0;">tendencies</h6>
                    </div>
                </div>
                @endauth
            </div>

            @auth
            <div class="nfl-colts-results-col">
                <div class="outline-tendencies nfl-colts-g-header-box" style="display: flex; align-items: center; justify-content: center; gap: 4px; margin-bottom: 5px;">
                    <div class="tendecies-score-data-flex colts-g1-header nfl-colts-g-tab is-active" role="button" tabindex="0" aria-pressed="true" onclick="toggleColumnsColts('g1')">
                        <h6>G1</h6>
                    </div>
                    <div class="tendecies-score-data-flex colts-g2-header nfl-colts-g-tab" role="button" tabindex="0" aria-pressed="false" onclick="toggleColumnsColts('g2')">
                        <h6>G2</h6>
                    </div>
                    <div class="tendecies-score-data-flex colts-g3-header nfl-colts-g-tab" role="button" tabindex="0" aria-pressed="false" onclick="toggleColumnsColts('g3')">
                        <h6>G3</h6>
                    </div>
                </div>

                <div class="nfl-colts-g-tabs">
                    <div id="colts-g1-column">
                        <div id="colts-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g1-data-4" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>

                    <div id="colts-g2-column" class="is-hidden">
                        <div id="colts-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g2-data-4" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/trash.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>

                    <div id="colts-g3-column" class="is-hidden">
                        <div id="colts-g3-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g3-data-2" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g3-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="colts-g3-data-4" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="locked-content nfl-colts-results-col" style="cursor: pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                    <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">🔒</span>
                        <span>Login Required</span>
                    </h6>
                </div>
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">Sign in to view</h6>
                </div>
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">G1 / G2 / G3</h6>
                </div>
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; padding: 5px 0px;">
                    <h6 style="color: #6c757d; margin: 0;">and data</h6>
                </div>
            </div>
            @endauth
        </div>
    </div>

    <div class="tendencies-pure-slight-blue-with-slight-grey-wrapper">
        <div class="outline-tendencies w-100">
            <h6
                data-nfl-mode-label
                data-label-su="COLTS SU RESULTS VS ALL FOES SINCE 2021"
                data-label-ats="COLTS ATS RESULTS VS ALL FOES SINCE 2021"
                data-label-ou="COLTS OU RESULTS VS ALL FOES SINCE 2021">COLTS ATS RESULTS VS ALL FOES SINCE 2021</h6>
        </div>
    </div>

    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between">
        <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-border">
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>Home</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_home_w"] ?? 0 }}-{{ $situational["su_home_l"] ?? 0 }}" data-val-ats="{{ $situational["home_w"] ?? 0 }}-{{ $situational["home_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_home_w"] ?? 0 }}-{{ $situational["ou_home_l"] ?? 0 }}">{{ $situational["home_w"] ?? 0 }}-{{ $situational["home_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>H Fav</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_hfav_w"] ?? 0 }}-{{ $situational["su_hfav_l"] ?? 0 }}" data-val-ats="{{ $situational["hfav_w"] ?? 0 }}-{{ $situational["hfav_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_hfav_w"] ?? 0 }}-{{ $situational["ou_hfav_l"] ?? 0 }}">{{ $situational["hfav_w"] ?? 0 }}-{{ $situational["hfav_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>H Dog</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_hdog_w"] ?? 0 }}-{{ $situational["su_hdog_l"] ?? 0 }}" data-val-ats="{{ $situational["hdog_w"] ?? 0 }}-{{ $situational["hdog_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_hdog_w"] ?? 0 }}-{{ $situational["ou_hdog_l"] ?? 0 }}">{{ $situational["hdog_w"] ?? 0 }}-{{ $situational["hdog_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>H Conf</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_home_w"] ?? 0 }}-{{ $situational["su_conf_home_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_home_w"] ?? 0 }}-{{ $situational["ou_conf_home_l"] ?? 0 }}">{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-border">
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>Away</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_away_w"] ?? 0 }}-{{ $situational["su_away_l"] ?? 0 }}" data-val-ats="{{ $situational["away_w"] ?? 0 }}-{{ $situational["away_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_away_w"] ?? 0 }}-{{ $situational["ou_away_l"] ?? 0 }}">{{ $situational["away_w"] ?? 0 }}-{{ $situational["away_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>A Fav</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_afav_w"] ?? 0 }}-{{ $situational["su_afav_l"] ?? 0 }}" data-val-ats="{{ $situational["afav_w"] ?? 0 }}-{{ $situational["afav_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_afav_w"] ?? 0 }}-{{ $situational["ou_afav_l"] ?? 0 }}">{{ $situational["afav_w"] ?? 0 }}-{{ $situational["afav_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>A Dog</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_adog_w"] ?? 0 }}-{{ $situational["su_adog_l"] ?? 0 }}" data-val-ats="{{ $situational["adog_w"] ?? 0 }}-{{ $situational["adog_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_adog_w"] ?? 0 }}-{{ $situational["ou_adog_l"] ?? 0 }}">{{ $situational["adog_w"] ?? 0 }}-{{ $situational["adog_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>A Conf</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_away_w"] ?? 0 }}-{{ $situational["su_conf_away_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_away_w"] ?? 0 }}-{{ $situational["ou_conf_away_l"] ?? 0 }}">{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>H off Away</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_hmoffaway_w"] ?? 0 }}-{{ $situational["su_hmoffaway_l"] ?? 0 }}" data-val-ats="{{ $situational["hmoffaway_w"] ?? 0 }}-{{ $situational["hmoffaway_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_hmoffaway_w"] ?? 0 }}-{{ $situational["ou_hmoffaway_l"] ?? 0 }}">{{ $situational["hmoffaway_w"] ?? 0 }}-{{ $situational["hmoffaway_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_bbhome_w"] ?? 0 }}-{{ $situational["su_bbhome_l"] ?? 0 }}" data-val-ats="{{ $situational["bbhome_w"] ?? 0 }}-{{ $situational["bbhome_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_bbhome_w"] ?? 0 }}-{{ $situational["ou_bbhome_l"] ?? 0 }}">{{ $situational["bbhome_w"] ?? 0 }}-{{ $situational["bbhome_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>A off Home</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_awoffhome_w"] ?? 0 }}-{{ $situational["su_awoffhome_l"] ?? 0 }}" data-val-ats="{{ $situational["awoffhome_w"] ?? 0 }}-{{ $situational["awoffhome_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_awoffhome_w"] ?? 0 }}-{{ $situational["ou_awoffhome_l"] ?? 0 }}">{{ $situational["awoffhome_w"] ?? 0 }}-{{ $situational["awoffhome_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                @auth
                <h6 data-nfl-mode-value data-val-su="{{ $situational["su_bbaway_w"] ?? 0 }}-{{ $situational["su_bbaway_l"] ?? 0 }}" data-val-ats="{{ $situational["bbaway_w"] ?? 0 }}-{{ $situational["bbaway_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_bbaway_w"] ?? 0 }}-{{ $situational["ou_bbaway_l"] ?? 0 }}">{{ $situational["bbaway_w"] ?? 0 }}-{{ $situational["bbaway_l"] ?? 0 }}</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-pure-slight-blue-with-slight-grey-solid-header">
        <h6>COLTS DIVISION DATA SINCE 2021</h6>
        

        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between mt-2">
            <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white">
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>H Favs</h6>
                    @auth
                    <h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_hfav_w"] ?? 0 }}-{{ $situational["su_conf_hfav_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_hfav_w"] ?? 0 }}-{{ $situational["ou_conf_hfav_l"] ?? 0 }}">{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>H Dogs</h6>
                    @auth
                    <h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_hdog_w"] ?? 0 }}-{{ $situational["su_conf_hdog_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_hdog_w"] ?? 0 }}-{{ $situational["ou_conf_hdog_l"] ?? 0 }}">{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>H vRvg</h6>
                    @auth
                    <h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_hrvng_w"] ?? 0 }}-{{ $situational["su_conf_hrvng_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_hrvng_w"] ?? 0 }}-{{ $situational["ou_conf_hrvng_l"] ?? 0 }}">{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white">
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>A Favs</h6>
                    @auth
                    <h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_afav_w"] ?? 0 }}-{{ $situational["su_conf_afav_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_afav_w"] ?? 0 }}-{{ $situational["ou_conf_afav_l"] ?? 0 }}">{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>A Dogs</h6>
                    @auth
                    <h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_adog_w"] ?? 0 }}-{{ $situational["su_conf_adog_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_adog_w"] ?? 0 }}-{{ $situational["ou_conf_adog_l"] ?? 0 }}">{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>A wRvg</h6>
                    @auth
                    <h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_arvng_w"] ?? 0 }}-{{ $situational["su_conf_arvng_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_arvng_w"] ?? 0 }}-{{ $situational["ou_conf_arvng_l"] ?? 0 }}">{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>Before Div</h6>
                    @auth
                    <h6>12-9</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>
                    @auth
                    <h6>2-3</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                    <h6>After Div</h6>
                    @auth
                    <h6>12-10</h6>
                    @else
                    <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                    @endauth
                </div>
            </div>
        </div>
    </div>



</div>

<script>
function toggleColumnsColts(selectedColumn) {
    const columns = {
        g1: document.getElementById('colts-g1-column'),
        g2: document.getElementById('colts-g2-column'),
        g3: document.getElementById('colts-g3-column'),
    };
    const rows = {
        g1: [
            document.getElementById('colts-g1-data'),
            document.getElementById('colts-g1-data-2'),
            document.getElementById('colts-g1-data-3'),
            document.getElementById('colts-g1-data-4'),
        ],
        g2: [
            document.getElementById('colts-g2-data'),
            document.getElementById('colts-g2-data-2'),
            document.getElementById('colts-g2-data-3'),
            document.getElementById('colts-g2-data-4'),
        ],
        g3: [
            document.getElementById('colts-g3-data'),
            document.getElementById('colts-g3-data-2'),
            document.getElementById('colts-g3-data-3'),
            document.getElementById('colts-g3-data-4'),
        ],
    };
    const tendencies = {
        g1: document.getElementById('colts-tendencies-g1-data'),
        g2: document.getElementById('colts-tendencies-g2-data'),
        g3: document.getElementById('colts-tendencies-g3-data'),
    };
    const tabs = {
        g1: document.querySelector('.colts-g1-header'),
        g2: document.querySelector('.colts-g2-header'),
        g3: document.querySelector('.colts-g3-header'),
    };
    const keys = ['g1', 'g2', 'g3'];
    if (keys.indexOf(selectedColumn) === -1) return;

    keys.forEach(function (key) {
        const on = key === selectedColumn;
        if (columns[key]) columns[key].classList.toggle('is-hidden', !on);
        (rows[key] || []).forEach(function (el) {
            if (el) el.style.display = on ? 'flex' : 'none';
        });
        if (tendencies[key]) tendencies[key].style.display = on ? 'block' : 'none';
        if (tabs[key]) {
            tabs[key].classList.toggle('is-active', on);
            tabs[key].setAttribute('aria-pressed', on ? 'true' : 'false');
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    toggleColumnsColts('g1');
});
</script>

