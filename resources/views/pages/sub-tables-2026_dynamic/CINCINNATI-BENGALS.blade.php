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
.light-orange-with-dark-color-table {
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

.light-orange-with-dark-color-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id cintable
        const table = document.querySelector('#cintable');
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
                const containerRect = document.querySelector('.light-orange-with-dark-color-table').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.light-orange-with-dark-color-table').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.light-orange-with-dark-color-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style>
    .border-light-orange-with-dark-color-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #000;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-light-orange-with-dark-color-outline-header h6 { 
        font-size: 10px;
        color: #000;
        font-weight: 800;
    }

    .border-light-orange-with-dark-color-outline-header small { 
        font-size: 80% !important;
    }

    .light-orange-with-dark-color-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .light-orange-with-dark-color-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .light-orange-with-dark-color-table thead tr,.site-foe-cincinnati { 
        background-color: #000;
        border-bottom: 1px solid #000;
        color: white;
    }
.light-orange-with-dark-color-table table tbody tr .first-column {
    padding: 3px;
    background-color: #F04E23;
    border-bottom: 1px solid #AFBFCE;
    color: white;
    font-size: 10px !important;
}

/* Mobile responsive font sizes */
@media (max-width: 768px) {
    .light-orange-with-dark-color-table table tbody tr td.first-column {
        font-size: 9px !important;
    }
    
    .light-orange-with-dark-color-table table tbody tr td {
        font-size: 9px !important;
    }
}

    .light-orange-with-dark-color-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .light-orange-with-dark-color-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-light-orange-with-dark-color-solid-header { 
        background-color: #F04E23;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .light-orange-with-dark-color-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-light-orange-with-dark-color-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-light-orange-with-dark-color-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid  #F04E23;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-light-orange-with-dark-color-wrapper .outline-tendencies h6 {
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

    .tendecies-light-orange-with-dark-color-wrapper-table-between { 
        display: flex;
        justify-content: center; padding: 5px 0px;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

   

    .tendecies-light-orange-with-dark-color-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-light-orange-with-dark-color-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-light-orange-with-dark-color-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-light-orange-with-dark-color-solid-header-between { 
        display: flex;
        justify-content: center; padding: 5px 0px;
        /* padding-inline: 20px; */
    }

    .border-light-orange-with-dark-color-solid-header-between div {
        padding-inline: 5px;
    } 

    

    .border-light-orange-with-dark-color-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-light-orange-with-dark-color-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }
    .categories-border-right-header{
    border-right: 1px solid white !important;
}

.text-center{
    text-align: center !important;
}
.second-column-background{
    background-color: white;
    color: black;
}

    /* Q2: mode+helmet | tendencies | G1/G2 (Texas mockup) */
    .nfl-bengals-q2-row {
        align-items: flex-start !important;
        justify-content: flex-start !important;
        gap: 6px !important;
        width: 100%;
        overflow: visible;
        box-sizing: border-box;
    }
    .nfl-bengals-q2-mode-col {
        flex: 0 0 auto;
        width: 112px;
        max-width: 112px;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }
    .nfl-bengals-mode-box {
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
    .nfl-bengals-helmet {
        width: 100px;
        height: auto;
        max-width: 100%;
        display: block;
    }
    .nfl-bengals-q2-row .outline-tendencies-wrapper {
        flex: 1 1 auto;
        min-width: 0;
        max-width: calc(100% - 120px);
        overflow: visible;
        align-items: flex-start;
        gap: 6px !important;
    }
    .nfl-bengals-q2-row .outline-tendencies-wrapper > div {
        min-width: 0;
    }
    .nfl-bengals-q2-row .nfl-bengals-tendencies-col {
        flex: 1 1 60%;
        max-width: calc(60% - 3px);
        min-width: 0;
    }
    .nfl-bengals-q2-row .nfl-bengals-results-col {
        flex: 1 1 40%;
        width: auto;
        min-width: 0;
        max-width: calc(40% - 3px);
        overflow: visible;
    }
    .nfl-bengals-q2-row .outline-tendencies {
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
    .nfl-bengals-q2-row .outline-tendencies h6 {
        font-size: 9px !important;
        white-space: normal;
        line-height: 1.1;
        text-align: center;
        margin: 0;
        max-width: 100%;
    }
    .nfl-bengals-tendencies-col > .outline-tendencies {
        padding: 0.2rem 1rem !important;
        overflow: hidden;
    }
    .nfl-bengals-tendencies-col > .outline-tendencies h6 {
        color: #FB4F14 !important;
        font-weight: 700 !important;
        font-size: 9px !important;
        white-space: normal;
        letter-spacing: 0;
        line-height: 1.15;
        padding: 0 2px;
        max-width: 100%;
        box-sizing: border-box;
    }
    .nfl-bengals-g-header-box {
        gap: 4px !important;
        padding: 4px 6px !important;
    }
    .nfl-bengals-g-header-box .nfl-bengals-g-tab {
        flex: 0 0 auto;
        width: 30px;
        max-width: 32px;
        min-width: 28px;
        height: 30px;
        min-height: 30px;
        margin: 0 !important;
        margin-bottom: 0 !important;
    }
    .nfl-bengals-q2-row .nfl-mode-selector {
        height: 100%;
        width: 100%;
        align-items: stretch;
    }
    .nfl-bengals-q2-row .nfl-mode-tab {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        min-height: 0;
        padding: 0 4px;
        border-radius: 6px;
        border-bottom-width: 0;
    }
    .nfl-bengals-q2-row .nfl-mode-tab.is-active {
        border-bottom-width: 0;
        box-shadow: none;
        background: #FB4F14;
        color: #fff;
    }
    .nfl-bengals-q2-row .tendecies-score-data-flex h6 {
        white-space: normal;
        overflow-wrap: anywhere;
        word-break: break-word;
        line-height: 1.2;
    }
    #bengals-tendencies-g1-data .tendecies-score-data-flex h6,
    #bengals-tendencies-g2-data .tendecies-score-data-flex h6,
    #bengals-tendencies-g3-data .tendecies-score-data-flex h6 {
        font-size: 11px !important;
    }
    @media (min-width: 768px) {
        #bengals-tendencies-g1-data,
        #bengals-tendencies-g2-data,
        #bengals-tendencies-g3-data {
            margin-top: 53px;
        }
        .nfl-bengals-results-col .nfl-bengals-g-tabs {
            margin-top: 53px;
        }
    }
    @media (max-width: 767px) {
        #bengals-tendencies-g1-data,
        #bengals-tendencies-g2-data,
        #bengals-tendencies-g3-data {
            margin-top: 0;
        }
        .nfl-bengals-results-col .nfl-bengals-g-tabs {
            margin-top: 2px;
        }
    }
    .nfl-bengals-g-tabs {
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
    .nfl-bengals-g-tabs > div {
        width: 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .nfl-bengals-g-tabs > div.is-hidden {
        display: none !important;
    }
    .nfl-bengals-g-tab {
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
    .nfl-bengals-g-tab h6 {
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
    .nfl-bengals-g-tab.is-active {
        background: #FB4F14;
        border-color: #FB4F14;
        box-shadow: inset 0 -2px 0 rgba(0,0,0,.12);
    }
    .nfl-bengals-g-tab.is-active h6 {
        color: #fff !important;
        font-weight: 800 !important;
    }
    @media (max-width: 767px) {
        .nfl-bengals-g-tab {
            min-width: 28px;
            max-width: 32px;
            min-height: 28px;
            padding: 4px 6px;
            border-radius: 6px;
        }
        .nfl-bengals-g-header-box .nfl-bengals-g-tab {
            width: 32px;
            height: 28px;
            min-height: 28px;
        }
        .nfl-bengals-g-tab h6 {
            font-size: 10px !important;
        }
        .nfl-bengals-q2-row {
            flex-wrap: wrap !important;
            gap: 10px !important;
        }
        .nfl-bengals-q2-mode-col {
            flex: 1 1 100%;
            width: 100%;
            max-width: 100%;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .nfl-bengals-mode-box {
            flex: 1 1 auto;
            max-width: calc(100% - 88px);
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px;
        }
        .nfl-bengals-q2-row .outline-tendencies {
            height: 48px !important;
            min-height: 48px !important;
            max-height: 48px;
        }
        .nfl-bengals-helmet {
            width: 72px;
            flex: 0 0 72px;
        }
        .nfl-bengals-q2-row .outline-tendencies-wrapper {
            flex: 1 1 100%;
            max-width: 100%;
            width: 100%;
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            gap: 6px;
        }
        .nfl-bengals-q2-row .nfl-bengals-tendencies-col {
            flex: 1 1 60% !important;
            max-width: calc(60% - 3px) !important;
        }
        .nfl-bengals-q2-row .nfl-bengals-results-col {
            flex: 1 1 40% !important;
            max-width: calc(40% - 3px) !important;
        }
        .nfl-bengals-tendencies-col > .outline-tendencies h6 {
            font-size: 8px !important;
        }
    }
    @media (max-width: 420px) {
        .nfl-bengals-q2-mode-col {
            flex-direction: column;
            align-items: stretch;
        }
        .nfl-bengals-mode-box {
            max-width: 100%;
            width: 100%;
        }
        .nfl-bengals-helmet {
            width: 64px;
            flex: 0 0 auto;
            margin-inline: auto;
        }
    }
</style>

<!--light-orange-with-dark-color TABLE OUTLINE COLOR-->
<div class="light-orange-with-dark-color-table" data-nfl-team-card="CINCINNATI-BENGALS" data-nfl-card-mode="ats">
    <div class="border-light-orange-with-dark-color-outline-header">
        <div>
            <h6>RUSH: @auth {{ $situational["rush_off"] ?? '-' }} @else 🔒 @endauth</h6>
            <h6>OYPR: @auth {{ $situational["oypr"] ?? '-' }} @else 🔒 @endauth</h6>
            <h6>PASS: @auth {{ $situational["pass_off"] ?? '-' }} @else 🔒 @endauth</h6>
        </div>

        <div>
            <h6>CINCINNATI BENGALS • AFC NORTH</h6>
            <small>{{ $situational["wins"] ?? 0 }}-{{ $situational["losses"] ?? 0 }}  •  {{ $situational["conference"] ?? '-' }}@if(!empty($situational["ranking"]))  •  Rank #{{ $situational["ranking"] }}@endif</small>
        </div>

        <div>
            <h6>RUSH: @auth {{ $situational["rush_def"] ?? '-' }} @else 🔒 @endauth</h6>
            <h6>DYPR: @auth {{ $situational["dypr"] ?? '-' }} @else 🔒 @endauth</h6>
            <h6>PASS: @auth {{ $situational["pass_def"] ?? '-' }} @else 🔒 @endauth</h6>
        </div>
    </div>

    <table id="cintable">
        <thead>
            <tr>
                <th class="categories-border-right-header">SITE/FOE</th>
                <th class="categories-border-right-header" style="padding-inline: 0px !important; text-align: center !important;">RVNG</th>
                <th class="categories-border-right-header" style="text-align: center !important;">DATE</th>
                <th class="categories-border-right-header nfl-col-su" style="text-align: center !important;">SU</th>
                <th class="categories-border-right-header" style="text-align: center !important;">PF-PA</th>
                <th class="categories-border-right-header nfl-col-ats" style="padding: 0px !important;text-align: center !important;">LINE</th>
                <th class="categories-border-right-header nfl-col-ats" style="text-align: center !important;">ROLE</th>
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

            <tr class="site-foe-cincinnati">
                <td class="first-column"></td>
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
    'teamSlug'        => 'cincinnati-bengals',
    'teamDisplayName' => 'Cincinnati Bengals',
    'teamId'          => 24,
    'injuries'        => $injuries ?? null,
    'margins'         => $margins ?? [],
    'games'           => $games ?? [],
])
</div>

<!--### light-orange-with-dark-color TABLE SOLID COLOR-->
<div class="light-orange-with-dark-color-solid-table" data-nfl-team-card="CINCINNATI-BENGALS" data-nfl-card-mode="ats">
    <div class="border-light-orange-with-dark-color-solid-header">
        @php $qh = ($quarterHeaders ?? [])['CINCINNATI-BENGALS'] ?? null; $qNick = 'BENGALS'; @endphp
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

    <div class="tendencies-light-orange-with-dark-color-wrapper nfl-bengals-q2-row" style="padding: 10px 0 !important;">
        <div class="nfl-bengals-q2-mode-col">
            <div class="outline-tendencies nfl-bengals-mode-box">
                <div class="nfl-mode-selector" role="tablist" aria-label="Cincinnati Bengals mode SU ATS OU" data-nfl-mode-selector>
                    <button type="button" class="nfl-mode-tab" role="tab" data-nfl-mode="su" aria-selected="false">SU</button>
                    <button type="button" class="nfl-mode-tab is-active" role="tab" data-nfl-mode="ats" aria-selected="true">ATS</button>
                    <button type="button" class="nfl-mode-tab" role="tab" data-nfl-mode="ou" aria-selected="false">OU</button>
                </div>
            </div>
            <img src="{{ asset('img/helmets/CINCINNATI BENGALS.png') }}" width="100" height="100" class="img-fluid nfl-bengals-helmet" alt="Cincinnati Bengals">
        </div>

        <div class="outline-tendencies-wrapper" style="display: flex; gap: 6px;">
            <div class="nfl-bengals-tendencies-col">
                <div class="outline-tendencies" style="display: flex; align-items: center; justify-content: center; margin-bottom: 5px;">
                    <h6>BENGALS {{ \App\Services\TeamQuarterHeader::quarter($qh) }}<br>TENDENCIES</h6>
                </div>

                @auth
                <div id="bengals-tendencies-g1-data">
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;">12-2 vs Foe Ø NDv Gm</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;">15-5 L20 Gm ( 9-2 -500 )</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;">14-2 Ou 46 < pts vs NFC</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6 style="height:20px;">14-2 Ou vs F Ø Ls -3 < pts</h6>
                    </div>
                </div>

                <div id="bengals-tendencies-g2-data" style="display: none;">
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

                <div id="bengals-tendencies-g3-data" style="display: none;">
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
            <div class="nfl-bengals-results-col">
                <div class="outline-tendencies nfl-bengals-g-header-box" style="display: flex; align-items: center; justify-content: center; gap: 4px; margin-bottom: 5px;">
                    <div class="tendecies-score-data-flex bengals-g1-header nfl-bengals-g-tab is-active" role="button" tabindex="0" aria-pressed="true" onclick="toggleColumnsBengals('g1')">
                        <h6>G1</h6>
                    </div>
                    <div class="tendecies-score-data-flex bengals-g2-header nfl-bengals-g-tab" role="button" tabindex="0" aria-pressed="false" onclick="toggleColumnsBengals('g2')">
                        <h6>G2</h6>
                    </div>
                    <div class="tendecies-score-data-flex bengals-g3-header nfl-bengals-g-tab" role="button" tabindex="0" aria-pressed="false" onclick="toggleColumnsBengals('g3')">
                        <h6>G3</h6>
                    </div>
                </div>

                <div class="nfl-bengals-g-tabs">
                    <div id="bengals-g1-column">
                        <div id="bengals-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/trash.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/trash.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g1-data-4" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>

                    <div id="bengals-g2-column" class="is-hidden">
                        <div id="bengals-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g2-data-4" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>

                    <div id="bengals-g3-column" class="is-hidden">
                        <div id="bengals-g3-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g3-data-2" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g3-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        <div id="bengals-g3-data-4" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="locked-content nfl-bengals-results-col" style="cursor: pointer;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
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

    <div class="tendencies-light-orange-with-dark-color-wrapper">
        <div class="outline-tendencies w-100">
            <h6
                data-nfl-mode-label
                data-label-su="BENGALS SU RESULTS VS ALL FOES SINCE 2021"
                data-label-ats="BENGALS ATS RESULTS VS ALL FOES SINCE 2021"
                data-label-ou="BENGALS OU RESULTS VS ALL FOES SINCE 2021">BENGALS ATS RESULTS VS ALL FOES SINCE 2021</h6>
        </div>
    </div>

    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between">
        <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-border">
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>Home</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_home_w"] ?? 0 }}-{{ $situational["su_home_l"] ?? 0 }}" data-val-ats="{{ $situational["home_w"] ?? 0 }}-{{ $situational["home_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_home_w"] ?? 0 }}-{{ $situational["ou_home_l"] ?? 0 }}">{{ $situational["home_w"] ?? 0 }}-{{ $situational["home_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>H Fav</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_hfav_w"] ?? 0 }}-{{ $situational["su_hfav_l"] ?? 0 }}" data-val-ats="{{ $situational["hfav_w"] ?? 0 }}-{{ $situational["hfav_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_hfav_w"] ?? 0 }}-{{ $situational["ou_hfav_l"] ?? 0 }}">{{ $situational["hfav_w"] ?? 0 }}-{{ $situational["hfav_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>H Dog</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_hdog_w"] ?? 0 }}-{{ $situational["su_hdog_l"] ?? 0 }}" data-val-ats="{{ $situational["hdog_w"] ?? 0 }}-{{ $situational["hdog_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_hdog_w"] ?? 0 }}-{{ $situational["ou_hdog_l"] ?? 0 }}">{{ $situational["hdog_w"] ?? 0 }}-{{ $situational["hdog_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>H Conf</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_home_w"] ?? 0 }}-{{ $situational["su_conf_home_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_home_w"] ?? 0 }}-{{ $situational["ou_conf_home_l"] ?? 0 }}">{{ $situational["conf_home_w"] ?? 0 }}-{{ $situational["conf_home_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-border">
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>Away</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_away_w"] ?? 0 }}-{{ $situational["su_away_l"] ?? 0 }}" data-val-ats="{{ $situational["away_w"] ?? 0 }}-{{ $situational["away_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_away_w"] ?? 0 }}-{{ $situational["ou_away_l"] ?? 0 }}">{{ $situational["away_w"] ?? 0 }}-{{ $situational["away_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>A Fav</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_afav_w"] ?? 0 }}-{{ $situational["su_afav_l"] ?? 0 }}" data-val-ats="{{ $situational["afav_w"] ?? 0 }}-{{ $situational["afav_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_afav_w"] ?? 0 }}-{{ $situational["ou_afav_l"] ?? 0 }}">{{ $situational["afav_w"] ?? 0 }}-{{ $situational["afav_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>A Dog</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_adog_w"] ?? 0 }}-{{ $situational["su_adog_l"] ?? 0 }}" data-val-ats="{{ $situational["adog_w"] ?? 0 }}-{{ $situational["adog_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_adog_w"] ?? 0 }}-{{ $situational["ou_adog_l"] ?? 0 }}">{{ $situational["adog_w"] ?? 0 }}-{{ $situational["adog_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>A Conf</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_away_w"] ?? 0 }}-{{ $situational["su_conf_away_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_away_w"] ?? 0 }}-{{ $situational["ou_conf_away_l"] ?? 0 }}">{{ $situational["conf_away_w"] ?? 0 }}-{{ $situational["conf_away_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>H off Away</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_hmoffaway_w"] ?? 0 }}-{{ $situational["su_hmoffaway_l"] ?? 0 }}" data-val-ats="{{ $situational["hmoffaway_w"] ?? 0 }}-{{ $situational["hmoffaway_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_hmoffaway_w"] ?? 0 }}-{{ $situational["ou_hmoffaway_l"] ?? 0 }}">{{ $situational["hmoffaway_w"] ?? 0 }}-{{ $situational["hmoffaway_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_bbhome_w"] ?? 0 }}-{{ $situational["su_bbhome_l"] ?? 0 }}" data-val-ats="{{ $situational["bbhome_w"] ?? 0 }}-{{ $situational["bbhome_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_bbhome_w"] ?? 0 }}-{{ $situational["ou_bbhome_l"] ?? 0 }}">{{ $situational["bbhome_w"] ?? 0 }}-{{ $situational["bbhome_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>A off Home</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_awoffhome_w"] ?? 0 }}-{{ $situational["su_awoffhome_l"] ?? 0 }}" data-val-ats="{{ $situational["awoffhome_w"] ?? 0 }}-{{ $situational["awoffhome_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_awoffhome_w"] ?? 0 }}-{{ $situational["ou_awoffhome_l"] ?? 0 }}">{{ $situational["awoffhome_w"] ?? 0 }}-{{ $situational["awoffhome_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_bbaway_w"] ?? 0 }}-{{ $situational["su_bbaway_l"] ?? 0 }}" data-val-ats="{{ $situational["bbaway_w"] ?? 0 }}-{{ $situational["bbaway_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_bbaway_w"] ?? 0 }}-{{ $situational["ou_bbaway_l"] ?? 0 }}">{{ $situational["bbaway_w"] ?? 0 }}-{{ $situational["bbaway_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
    </div>

    <div class="border-light-orange-with-dark-color-solid-header">
        <h6>BENGALS DIVISION DATA SINCE 2021</h6>
        

        <div class="border-light-orange-with-dark-color-solid-header-between mt-2">
            <div class="border-light-orange-with-dark-color-solid-header-between-white">
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>H Favs</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_hfav_w"] ?? 0 }}-{{ $situational["su_conf_hfav_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_hfav_w"] ?? 0 }}-{{ $situational["ou_conf_hfav_l"] ?? 0 }}">{{ $situational["conf_hfav_w"] ?? 0 }}-{{ $situational["conf_hfav_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>H Dogs</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_hdog_w"] ?? 0 }}-{{ $situational["su_conf_hdog_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_hdog_w"] ?? 0 }}-{{ $situational["ou_conf_hdog_l"] ?? 0 }}">{{ $situational["conf_hdog_w"] ?? 0 }}-{{ $situational["conf_hdog_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>H vRvg</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_hrvng_w"] ?? 0 }}-{{ $situational["su_conf_hrvng_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_hrvng_w"] ?? 0 }}-{{ $situational["ou_conf_hrvng_l"] ?? 0 }}">{{ $situational["conf_hrvng_w"] ?? 0 }}-{{ $situational["conf_hrvng_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-light-orange-with-dark-color-solid-header-between-white">
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>A Favs</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_afav_w"] ?? 0 }}-{{ $situational["su_conf_afav_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_afav_w"] ?? 0 }}-{{ $situational["ou_conf_afav_l"] ?? 0 }}">{{ $situational["conf_afav_w"] ?? 0 }}-{{ $situational["conf_afav_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>A Dogs</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_adog_w"] ?? 0 }}-{{ $situational["su_conf_adog_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_adog_w"] ?? 0 }}-{{ $situational["ou_conf_adog_l"] ?? 0 }}">{{ $situational["conf_adog_w"] ?? 0 }}-{{ $situational["conf_adog_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>A wRvg</h6>@auth<h6 data-nfl-mode-value data-val-su="{{ $situational["su_conf_arvng_w"] ?? 0 }}-{{ $situational["su_conf_arvng_l"] ?? 0 }}" data-val-ats="{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}" data-val-ou="{{ $situational["ou_conf_arvng_w"] ?? 0 }}-{{ $situational["ou_conf_arvng_l"] ?? 0 }}">{{ $situational["conf_arvng_w"] ?? 0 }}-{{ $situational["conf_arvng_l"] ?? 0 }}</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>Before Div</h6>@auth<h6>15-7</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>@auth<h6>0-3</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                    <h6>After Div</h6>@auth<h6>13-10</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
            </div>
        </div>
    </div>



</div>

<script>
function toggleColumnsBengals(selectedColumn) {
    const columns = {
        g1: document.getElementById('bengals-g1-column'),
        g2: document.getElementById('bengals-g2-column'),
        g3: document.getElementById('bengals-g3-column'),
    };
    const rows = {
        g1: [
            document.getElementById('bengals-g1-data'),
            document.getElementById('bengals-g1-data-2'),
            document.getElementById('bengals-g1-data-3'),
            document.getElementById('bengals-g1-data-4'),
        ],
        g2: [
            document.getElementById('bengals-g2-data'),
            document.getElementById('bengals-g2-data-2'),
            document.getElementById('bengals-g2-data-3'),
            document.getElementById('bengals-g2-data-4'),
        ],
        g3: [
            document.getElementById('bengals-g3-data'),
            document.getElementById('bengals-g3-data-2'),
            document.getElementById('bengals-g3-data-3'),
            document.getElementById('bengals-g3-data-4'),
        ],
    };
    const tendencies = {
        g1: document.getElementById('bengals-tendencies-g1-data'),
        g2: document.getElementById('bengals-tendencies-g2-data'),
        g3: document.getElementById('bengals-tendencies-g3-data'),
    };
    const tabs = {
        g1: document.querySelector('.bengals-g1-header'),
        g2: document.querySelector('.bengals-g2-header'),
        g3: document.querySelector('.bengals-g3-header'),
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
    toggleColumnsBengals('g1');
});
</script>

