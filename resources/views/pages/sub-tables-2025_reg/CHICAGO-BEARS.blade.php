@if(!auth()->check())
<style>
            /* Weather Card Styles */
.weather-card {
    background: #ffffff; /* white background */
    border: 2px solid #ffffffff; /* green outline */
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
.orange-violet-table {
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

.orange-violet-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id chitable
        const table = document.querySelector('#chitable');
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
                const containerRect = document.querySelector('.orange-violet-table').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.orange-violet-table').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.orange-violet-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style>
    .border-orange-violet-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #E56823;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-orange-violet-outline-header h6 { 
        font-size: 10px;
        color: #26445f;
        font-weight: 800;
    }

    .border-orange-violet-outline-header small { 
        font-size: 80% !important;
    }

    .orange-violet-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .orange-violet-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .orange-violet-table thead tr { 
        background-color: #26445f;
        border-bottom: 1px solid #AFBFCE;
        color: white;
    }
.orange-violet-table table tbody tr .first-column {
    padding: 3px;
    background-color: #E56823;
    border-bottom: 1px solid #AFBFCE;
    color: white;
    font-size: 10px !important;
}

/* Mobile responsive font sizes */
@media (max-width: 768px) {
    .orange-violet-table table tbody tr td.first-column {
        font-size: 9px !important;
    }
    
    .orange-violet-table table tbody tr td {
        font-size: 9px !important;
    }
}

    .orange-violet-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .orange-violet-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-orange-violet-solid-header { 
        background-color: #26445f;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .orange-violet-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-orange-violet-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-orange-violet-wrapper .outline-tendencies {
        background-color: #26445f;
        border: 1px solid #E56823;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-orange-violet-wrapper .outline-tendencies h6 {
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

    .tendecies-orange-violet-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

   

    .tendecies-orange-violet-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-orange-violet-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-orange-violet-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-orange-violet-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-orange-violet-solid-header-between div {
        padding-inline: 5px;
    } 

    

    .border-orange-violet-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-orange-violet-solid-header-between-white-inside h6 { 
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

/* Bracket styling for tendency descriptions */
.tendency-bracket-wrapper {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 0;
    width: 100%;
}

.tendency-bracket-line {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 20px;
    width: 100%;
}

.tendency-bracket-left {
    position: absolute;
    left: 0;
    color: #001E5F;
    font-size: 13px;
    font-weight: bold;
    line-height: 1;
    z-index: 1;
}

.tendency-bracket-right {
    position: absolute;
    right: 0;
    color: #001E5F;
    font-size: 13px;
    font-weight: bold;
    line-height: 1;
    z-index: 1;
}

.tendency-bracket-content {
    flex: 1;
    text-align: center;
    width: 100%;
}

.tendency-bracket-content h6 {
    margin: 0;
}

.tendency-text-no-bracket {
    text-align: center;
    margin: 0;
}

.tendency-bracket-content h6, .tendency-text-no-bracket h6 {
    font-weight: 800 !important;
}
</style>

<!--orange-violet TABLE OUTLINE COLOR-->
<div class="orange-violet-table">
    <div class="border-orange-violet-outline-header">
        <div>
            @auth
            <h6>RUSH: {{ $rushingStats['home_rush'] ?? '102' }}</h6>
            <h6>OYPR: {{ $rushingStats['home_oypr'] ?? '3.8' }}</h6>
            <h6>PASS: {{ $rushingStats['home_pass'] ?? '226' }}</h6>
            @else
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RUSH: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">OYPR: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PASS: 🔒</h6>
            @endauth
        </div>

        <div>
            <h6>CHICAGO BEARS • NFC NORTH</h6>
            <small>{{ $rushingStats['year_record'] ?? '2024 • 5-12 | 4th • Win Total: 8.5' }}</small>
        </div>

        <div>
            @auth
            <h6>RUSH: {{ $rushingStats['away_rush'] ?? '165' }}</h6>
            <h6>DYPR: {{ $rushingStats['away_dypr'] ?? '6.1' }}</h6>
            <h6>PASS: {{ $rushingStats['away_pass'] ?? '215' }}</h6>
            @else
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RUSH: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">DYPR: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PASS: 🔒</h6>
            @endauth
        </div>
    </div>

    <table class="table_ou" id="chitable" style="height: 358px;min-height: 358px;">
        <thead>
            <tr>
                <th class="categories-border-right-header">SITE/FOE</th>
                <th class="categories-border-right-header" style="padding-inline: 0px !important;">RVNG</th>
                <th class="categories-border-right-header">DATE</th>
                <th class="categories-border-right-header" style="text-align: center !important;">SU</th>
                <th class="categories-border-right-header" style="text-align: center !important;">PF-PA</th>
                <th class="categories-border-right-header" style="padding: 0px !important;text-align: center !important;">LINE</th>
                <th class="categories-border-right-header" style="text-align: center !important;">ROLE</th>
                <th style="text-align: center !important;">OU</th>

            </tr>
        </thead>

        <tbody>
        <tr>
                <td class="first-column">MINNESOTA • M</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y2</td>
                <td class="categories-border-right">9/8</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>24 - 27</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;1</td>
                <td class="categories-border-right">HDL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;1</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">44</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
            </tr>
     
            <tr>
                <td class="first-column">@ Detroit •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y2</td>
                <td class="categories-border-right">9/14</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>21 - 52</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;6'</td>
                <td class="categories-border-right">RDL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;6'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">44</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
            </tr>

            <tr>
                <td class="first-column">DALLAS</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">9/21</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>31 - 14</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-1</td>
                <td class="categories-border-right">HFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-1</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">50</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
            </tr>
            
            <tr>
                <td class="first-column">@ Las Vegas</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N2</td>
                <td class="categories-border-right">9/28</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>25 - 24</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;2'</td>
                <td class="categories-border-right">ADW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;2'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">47'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
            </tr>
            
    
            <tr>
                <td class="first-column">OPEN DATE</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">10/5</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>

            <tr>
                <td class="first-column">@ Washington M</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">10/13</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>25 - 24</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;5</td>
                <td class="categories-border-right">ADW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;5</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">50</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
            </tr>
            

       
            
            <!-- START AUTOMATION -->
     @foreach ($teamStats as $stat)
        <tr>
            <td class="first-column">{{  $stat->team_name }}</td>
            <td class="categories-border-right second-column-background" style=" text-align: center !important;">{{ $stat->rvng }}</td>
                <td class="categories-border-right"> {{ \Carbon\Carbon::parse($stat->created_at ?? $stat->created_at)->format('m/d') }}</td>
        @auth
            <td class="categories-border-right" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
            <td>{{ str_replace('-', ' - ', $stat->points_summary) }}</td>
            <td style="padding: 0px !important;">
            {!! ($stat->game_line < 0) ? '&nbsp;&nbsp;' . $stat->game_line : '&nbsp;&nbsp;&nbsp;' . $stat->game_line !!}
            </td>
             <td class="categories-border-right">{{ $stat->RH }}{{ $stat->DF }}{{ $stat->WLP }}</td>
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
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td  style="text-align: center;">&nbsp;&nbsp;{{ $stat->game_line }}</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
               
             <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                   @endauth   
        
        </tr>

@endforeach
             <!-- END AUTOMATION -->
            
        <tr style="background-color: #26445f;color:white;">
                <td class="first-column"></td>
                <td style="color: white !important;"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>

       @forelse($games as $game)
            <tr>
                 <td class="first-column">{{ $game->team_name }}</td>
                  <td class="categories-border-right second-column-background" style=" text-align: center !important;">{{ $game->rvng }}</td>
                <td class="categories-border-right">   
                    {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                <td colspan="2" style="color: black !important;">{{ $game->ats_series }}</td>
                <td colspan="3" style="color: black !important;">{{ $game->game_no_mrt }}</td>
          
           
                
            </tr>
        @empty
        
        @endforelse

            <!-- <tr>
                <td class="first-column">NEW ORLEANS</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y8</td>
                <td class="categories-border-right">10/19</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Baltimore</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">10/26</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">2-9 OU Game Seven</td>
            </tr>
             -->

            <!-- <tr>
                <td class="first-column">@ Cincinnati</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N3</td>
                <td class="categories-border-right">11/2</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
             -->

            <!-- <tr>
                <td class="first-column">NY GIANTS</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">11/9</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
             -->
<!-- 
            <tr>
                <td class="first-column">@ Minnesota •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y3</td>
                <td class="categories-border-right">11/16</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">1-5 ATS Game Ten</td>
            </tr>
            

            <tr>
                <td class="first-column">PITTSBURGH</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">11/23</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Philadelphia F</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y6</td>
                <td class="categories-border-right">11/28</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Green Bay •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">12/7</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">CLEVELAND</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y2</td>
                <td class="categories-border-right">12/14</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">GREEN BAY • S</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Z</td>
                <td class="categories-border-right">12/20</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">5-0 OU Game Fifteen</td>
            </tr>
            

            <tr>
                <td class="first-column">@ San Francisco</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">12/28</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">DETROIT •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y3</td>
                <td class="categories-border-right">1/4</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">1-5 SUATS Game 17</td>
            </tr> -->
       
         
   
    
            <!-- <tr style="background-color: #26445f;color:white;">
                <td class="first-column"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="3" style="color: white !important;">ATS SERIES</td>
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr> -->
            <!-- <tr>
                <td class="first-column">@Green Bay •</td>
                <td>1/7</td>
                <td colspan="3">^0-8L8 / 3-7 A</td>
                <td colspan="3">2-0 ATS Game 17</td>
            </tr> -->

        </tbody>
    </table>

    <!-- Weather & Insights Toggle Bar -->
    <div class="bears-toggle-bar" style="margin: 20px 0;">
        <div class="toggle-bar-container" style="
            background-image: url(/img/division.png);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 10px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            box-shadow: 0 4px 15px rgba(0, 30, 95, 0.3);
            position: relative;
        ">
            <span class="toggle-option weather-toggle" onclick="toggleBearsContent('weather')" style="
                color: #ffffff;
                font-size: 16px;
                font-weight: 700;
                padding: 8px 20px;
                border-radius: 6px;
                transition: all 0.3s ease;
                cursor: pointer;
            ">Weather</span>
            <span style="color: #8B9DC3; font-size: 18px; font-weight: 300;">«</span>
            <span style="color: #C0C0C0; font-size: 14px; font-weight: 600; letter-spacing: 1px;">Game</span>
            <span style="color: #8B9DC3; font-size: 18px; font-weight: 300;">»</span>
            @php
                $hasInsightsData = (isset($injuries) && $injuries && count($injuries['injured_players'] ?? []) > 0) || (isset($margins) && $margins && count($margins) > 0);
            @endphp
            <span class="toggle-option insights-toggle" onclick="toggleBearsContent('insights')" 
                data-has-data="{{ $hasInsightsData ? 'true' : 'false' }}"
                style="
                color: {{ $hasInsightsData ? '#ffffff' : '#6c757d' }};
                font-size: 16px;
                font-weight: 700;
                padding: 8px 20px;
                border-radius: 6px;
                transition: all 0.3s ease;
                cursor: {{ $hasInsightsData ? 'pointer' : 'not-allowed' }};
                opacity: {{ $hasInsightsData ? '1' : '0.5' }};
            ">Insights</span>
        </div>
    </div>

    <!-- Weather Content Container -->
    <div id="weather-content-bears" class="collapsible-content bears-content-panel" style="display: none;">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div id="weather-container-bears" class="text-center">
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

    <!-- Insights Content Container -->
    <div id="rightsidehere_bears" style="display: none;">
        <div class="professional-weather-card">
            <div class="weather-card-header">
                <h5 class="text-dark mb-2 text-center" style="font-weight: 600; font-size: 1.1rem;">
                    <i class="fas fa-hospital-user me-2"></i> Injuries - Chicago Bears
                </h5>
            </div>
            <div class="text-center">
                @if(isset($injuries) && $injuries && count($injuries['injured_players'] ?? []) > 0)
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
                                            <div class="stars" style="flex-direction: column;">
                                                @for($i = 1; $i <= $margin['rating']; $i++)
                                                    <i class="fas fa-star"></i>
                                                @endfor
                                            </div>
                                        @endif
                                    </div>
                                    
                                    @if($margin['team_logo'] && $margin['team_logo'] != '')
                                        <img src="{{ $margin['team_logo'] }}" alt="Team Logo" class="team-logo">
                                    @else
                                        <div class="team-logo-fallback">CHI</div>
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
                </div>
                @foreach($margins as $margin)
                    <div class="margin-synopsis">
                        @php
                            $synopsis = $margin['synopsis'] ?? '';
                            $firstParagraph = '';
                            $remainingContent = '';
                            
                            if (preg_match('/<p[^>]*>(.*?)<\/p>/s', $synopsis, $matches)) {
                                $firstParagraph = '<p>' . $matches[1] . '</p>';
                                $remainingContent = str_replace($matches[0], '', $synopsis);
                            } else {
                                $firstParagraph = '<p>' . $synopsis . '</p>';
                            }
                        @endphp
                        
                        {!! $firstParagraph !!}
                        @if(trim($synopsis) != '')
                            <button class="btn btn-outline-primary btn-sm continue-reading-btn" 
                                    onclick="showSynopsisModalNFL({{ $margin['id'] ?? 0 }}, '{{ addslashes($margin['title']) }}', 'synopsisModalNFL', 'synopsisContentNFL')" 
                                    data-synopsis="{{ htmlspecialchars($margin['synopsis'] ?? '', ENT_QUOTES, 'UTF-8') }}"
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
                    @else
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">No margin data available.</p>
                </div>
                    @endif
            </div>
        </div>
    </div>
    
</div>

<!--### orange-violet TABLE SOLID COLOR-->
<div class="orange-violet-solid-table">
    <div class="border-orange-violet-solid-header">
        <h6 class="fourteen-px">BEARS {{ $boxes['q3']['title'] ?? 'Q3 • ATS RESULTS GAMES 9-12 • 2022' }}</h6>
        @auth
        <h6 class="fourteen-px">HOME: {{ $boxes['q3']['home'] ?? '2-4' }} • AWAY: {{ $boxes['q3']['away'] ?? '6-5' }} • FAVS: {{ $boxes['q3']['favs'] ?? '2-0' }} • DOGS: {{ $boxes['q3']['dogs'] ?? '6-9' }}</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-orange-violet-wrapper" style="    padding: 10px;height: 242px;">
        <div style="width: 35%;">
            <img src="{{ asset('img/helmets/CHICAGO BEARS.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>

        @php
            // Normalize tendencies data structure
            $tendenciesData = isset($tendencies['data']) ? $tendencies['data'] : (isset($tendencies) ? $tendencies : null);
            $activeG = isset($tendencies['gtendy']) ? $tendencies['gtendy'] : 'G1';
            
            // Ensure we have data structure
            if (!$tendenciesData || !is_array($tendenciesData)) {
                $tendenciesData = [
                    'g1' => [['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false]],
                    'g2' => [['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false]],
                    'g3' => [['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false], ['description' => '', 'image_url' => 'noimage.png', 'active' => false]]
                ];
            }
            
            // Ensure each G has 4 items
            for ($i = 0; $i < 4; $i++) {
                if (!isset($tendenciesData['g1'][$i])) {
                    $tendenciesData['g1'][$i] = ['description' => '', 'image_url' => 'noimage.png', 'active' => false];
                }
                if (!isset($tendenciesData['g2'][$i])) {
                    $tendenciesData['g2'][$i] = ['description' => '', 'image_url' => 'noimage.png', 'active' => false];
                }
                if (!isset($tendenciesData['g3'][$i])) {
                    $tendenciesData['g3'][$i] = ['description' => '', 'image_url' => 'noimage.png', 'active' => false];
                }
            }
        @endphp
        @auth
        

        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 1;">

            <table cellspacing="0" cellpadding="6">
                <thead>
                    <tr>
                        <th colspan="1" width="100%" style="padding-bottom: 0px;margin-bottom: 0px;width: 100%;">
                            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;    margin-bottom: 0px;">
                            <h6>BEARS Q4 TENDENCIES</h6>
                            </div>
                        </th>
                        <th colspan="1" style="padding-bottom: 0px;margin-bottom: 0px;">
                            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;    margin-bottom: 0px;">
                            <h6>2025 RESULTS</h6>
                            </div>
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                        <th>
                            <div class="tendecies-score-data-flex texas-g1-header" style="height: 18px;">
                            <h6 style="justify-content: center;background-color: #f0f0f0;border: 1px solid #ccc;border-radius: 4px;cursor: pointer;transition: all 0.3s ease;margin: 0;font-weight: bold;color: #333;font-size: 11px;">G1</h6>
                            <h6 style="justify-content: center;background-color: #f0f0f0;border: 1px solid #ccc;border-radius: 4px;cursor: pointer;transition: all 0.3s ease;margin: 0;font-weight: bold;color: #333;font-size: 11px;">G2</h6>
                            <h6 style="justify-content: center;background-color: #f0f0f0;border: 1px solid #ccc;border-radius: 4px;cursor: pointer;transition: all 0.3s ease;margin: 0;font-weight: bold;color: #333;font-size: 11px;">G3</h6>
                            </div>
                        </th>
                        
                    </tr>
             </thead>
                <tbody>
                    @for($i = 0; $i < 4; $i++)
                    @php
                        // Get description from active G (G1, G2, or G3)
                        $activeGKey = strtolower($activeG); // 'g1', 'g2', or 'g3'
                        // Get description - it may contain <br> tag for line breaks
                        $description = isset($tendenciesData[$activeGKey][$i]['description']) ? $tendenciesData[$activeGKey][$i]['description'] : '';
                        
                        // Check if active for the active G
                        $isActive = !empty($tendenciesData) && isset($tendenciesData[$activeGKey][$i]['active']) && ($tendenciesData[$activeGKey][$i]['active'] == true || $tendenciesData[$activeGKey][$i]['active'] == '1' || $tendenciesData[$activeGKey][$i]['active'] === 'yes');
                        
                        // Get image URLs for G1, G2, G3
                        $g1Image = isset($tendenciesData['g1'][$i]['image_url']) && $tendenciesData['g1'][$i]['image_url'] ? $tendenciesData['g1'][$i]['image_url'] : 'noimage.png';
                        $g2Image = isset($tendenciesData['g2'][$i]['image_url']) && $tendenciesData['g2'][$i]['image_url'] ? $tendenciesData['g2'][$i]['image_url'] : 'noimage.png';
                        $g3Image = isset($tendenciesData['g3'][$i]['image_url']) && $tendenciesData['g3'][$i]['image_url'] ? $tendenciesData['g3'][$i]['image_url'] : 'noimage.png';
                    @endphp
                    <tr>
                        <th style="padding: 5px; position: relative; padding-inline: 0px !important;">
                            <div class="tendency-bracket-wrapper">
                                @if($isActive)
                                <div class="tendency-bracket-line" data-group="{{ $activeGKey }}" data-row="{{ $i + 1 }}">
                                    <span class="tendency-bracket-left">【&nbsp;</span>
                                    <div class="tendency-bracket-content">
                                        <h6 style="margin-top: 0px;">{!! $description ?: '&nbsp;' !!}</h6>
                                    </div>
                                    <span class="tendency-bracket-right"> &nbsp;】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="{{ $activeGKey }}" data-row="{{ $i + 1 }}">
                                    <h6 style="margin-top: 0px;">{!! $description ?: '&nbsp;' !!}</h6>
                                </div>
                                @endif
                            </div>
                        </th>
                        <th style="padding: 5px;">
                            <div class="tendecies-score-data-flex texas-g1-header" style="">
                                <h6 style="margin-top: 0px;">
                                    @if($g1Image && $g1Image !== 'noimage.png')
                                        <img alt="image" src="img/adds/{{ $g1Image }}" class="nba-image1 image-right" style="width:20px">
                                    @else
                                        <span style="display: inline-block; width: 20px;"></span>
                                    @endif
                                </h6>
                                <h6 style="margin-top: 0px;">
                                    @if($g2Image && $g2Image !== 'noimage.png')
                                        <img alt="image" src="img/adds/{{ $g2Image }}" class="nba-image1 image-right" style="width:20px">
                                    @else
                                        <span style="display: inline-block; width: 20px;"></span>
                                    @endif
                                </h6>
                                <h6 style="margin-top: 0px;">
                                    @if($g3Image && $g3Image !== 'noimage.png')
                                        <img alt="image" src="img/adds/{{ $g3Image }}" class="nba-image1 image-right" style="width:20px">
                                    @else
                                        <span style="display: inline-block; width: 20px;"></span>
                                    @endif
                                </h6>
                            </div>
                        </th>
                    </tr>
                    @endfor
                </tbody> 


                </table>


            </div>
         
        </div>
        @else
        <div class="locked-content" style="cursor: pointer; width: 59%;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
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

    <div class="tendencies-orange-violet-wrapper">
        <div class="outline-tendencies w-100">
            <h6>BEARS ATS RESULTS VS ALL FOES SINCE 2021</h6>
        </div>
    </div>

    <div class="tendecies-orange-violet-wrapper-table-between">
        <div class="tendecies-orange-violet-wrapper-table-between-border">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Home</h6>@auth<h6>17-16</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H Fav</h6>@auth<h6>9-5</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H Dog</h6>@auth<h6>8-11</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H Conf</h6>@auth<h6>13-13</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-orange-violet-wrapper-table-between-border">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>Away</h6>@auth<h6>14-23</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>A Fav</h6>@auth<h6>1-1</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>A Dog</h6>@auth<h6>13-22</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>A Conf</h6>@auth<h6>9-17</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>H off Away</h6>@auth<h6>11-14</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>@auth<h6>6-2</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>A off Home</h6>@auth<h6>9-13</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-orange-violet-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>@auth<h6>4-9</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
    </div>

    <div class="border-orange-violet-solid-header">
        <h6>BEARS DIVISION DATA SINCE 2021</h6>
        

        <div class="border-orange-violet-solid-header-between mt-2">
            <div class="border-orange-violet-solid-header-between-white">
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>H Favs</h6>@auth<h6>1-3</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>H Dogs</h6>@auth<h6>2-5</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>H vRvg</h6>@auth<h6>0-2</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-orange-violet-solid-header-between-white">
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>A Favs</h6>@auth<h6>0-1</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>A Dogs</h6>@auth<h6>5-7</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>A wRvg</h6>@auth<h6>4-7</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>Before Div</h6>@auth<h6>10-12</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>@auth<h6>3-4</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-orange-violet-solid-header-between-white-inside">
                    <h6>After Div</h6>@auth<h6>9-10</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
            </div>
        </div>
    </div>
            <!-- Added by Ian -->

    @if(!empty($data) && !empty($data['team']))
<div class="weather-card">
        <header class="weather-header">
            <h2 class="weather-team">{{ $data['team'] }} Weather</h2>
        </header>

        <div class="weather-content">
            <p class="weather-forecast">
                <span class="label">Short Forecast:</span>
                <span class="value">{{ $data['shortForecast'] ?? '' }}</span>
                @if(!empty($data['weatherIcon']))
                    <img src="{{ asset($data['weatherIcon']) }}" 
                         alt="Weather Icon" 
                         class="weather-icon">
                @endif
            </p>

            <p class="weather-detail">
                <span class="label">Temp:</span>
                <span class="value">{{ $data['temperature'] ?? '' }}</span>
            </p>

            <p class="weather-detail">
                <span class="label">Chance of Rain:</span>
                <span class="value">{{ $data['chanceofrain'] ?? '' }}</span>
            </p>

            <p class="weather-detail">
                <span class="label">Wind Speed:</span>
                <span class="value">{{ $data['windSpeed'] ?? '' }}</span>
            </p>

            <p class="weather-detail">
                <span class="label">Wind Direction:</span>
                <span class="value">{{ $data['windDirection'] ?? '' }}</span>
            </p>

            <p class="weather-detail">
                <span class="label">Detailed Forecast:</span>
                <span class="value">{{ $data['detailedForecast'] ?? '' }}</span>
            </p>
        </div>
    </div>
    @else
        <!-- <h2>No Weather Data</h2> -->
    @endif

<!-- End Added -->
</div>

<script>
// Toggle function for Bears content panels
function toggleBearsContent(type) {
    const weatherContent = document.getElementById('weather-content-bears');
    const insightsContent = document.getElementById('rightsidehere_bears');
    const weatherToggle = document.querySelector('.bears-toggle-bar .weather-toggle');
    const insightsToggle = document.querySelector('.bears-toggle-bar .insights-toggle');
    
    // Check if insights has data
    if (type === 'insights' && insightsToggle.getAttribute('data-has-data') === 'false') {
        return;
    }
    
    // Reset all toggles
    weatherToggle.style.backgroundColor = 'transparent';
    insightsToggle.style.backgroundColor = 'transparent';
    
    if (type === 'weather') {
        // Toggle weather - if already showing, hide it
        if (weatherContent.style.display === 'block') {
            weatherContent.style.display = 'none';
            resetContainerStylesBears(weatherContent);
        } else {
            weatherContent.style.display = 'block';
            insightsContent.style.display = 'none';
            weatherToggle.style.backgroundColor = 'rgba(255, 255, 255, 0.3)';
            
            if (window.innerWidth > 768) {
                makeContainerFloatBears('weather-content-bears');
            } else {
                applyMobileStylesBears(weatherContent);
            }
            resetContainerStylesBears(insightsContent);
        }
    } else {
        // Toggle insights - if already showing, hide it
        if (insightsContent.style.display === 'block') {
            insightsContent.style.display = 'none';
            resetContainerStylesBears(insightsContent);
        } else {
            insightsContent.style.display = 'block';
            weatherContent.style.display = 'none';
            insightsToggle.style.backgroundColor = 'rgba(255, 255, 255, 0.3)';
            
            if (window.innerWidth > 768) {
                makeContainerFloatBears('rightsidehere_bears');
            } else {
                applyMobileStylesBears(insightsContent);
            }
            resetContainerStylesBears(weatherContent);
        }
    }
}

// Make container float below toggle bar (desktop only)
function makeContainerFloatBears(containerId) {
    const container = document.getElementById(containerId);
    const toggleBar = document.querySelector('.bears-toggle-bar .toggle-bar-container');
    
    if (container && toggleBar) {
        const barRect = toggleBar.getBoundingClientRect();
        
        container.style.position = 'fixed';
        container.style.top = (barRect.bottom + 10) + 'px';
        container.style.left = barRect.left + 'px';
        container.style.width = barRect.width + 'px';
        container.style.zIndex = '1000';
        container.style.background = 'white';
        container.style.borderRadius = '8px';
        container.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
        container.style.maxHeight = '70vh';
        container.style.overflowY = 'auto';
    }
}

// Apply mobile styles (push content down)
function applyMobileStylesBears(container) {
    if (container) {
        container.style.position = 'static';
        container.style.top = 'auto';
        container.style.left = 'auto';
        container.style.width = 'auto';
        container.style.zIndex = 'auto';
        container.style.maxHeight = 'none';
        container.style.overflowY = 'visible';
        container.style.overflowX = 'visible';
        container.style.background = 'transparent';
        container.style.borderRadius = '0';
        container.style.boxShadow = 'none';
    }
}

// Reset container styles
function resetContainerStylesBears(container) {
    if (container) {
        container.style.position = 'static';
        container.style.top = 'auto';
        container.style.left = 'auto';
        container.style.width = 'auto';
        container.style.zIndex = 'auto';
        container.style.maxHeight = 'none';
        container.style.overflowY = 'visible';
        container.style.background = 'transparent';
        container.style.boxShadow = 'none';
    }
}

// Update position on scroll (desktop only)
function updateFloatingPositionBears() {
    if (window.innerWidth <= 768) return;
    
    const weatherContent = document.getElementById('weather-content-bears');
    const insightsContent = document.getElementById('rightsidehere_bears');
    const toggleBar = document.querySelector('.bears-toggle-bar .toggle-bar-container');
    
    if (!toggleBar) return;
    
    const barRect = toggleBar.getBoundingClientRect();
    
    if (weatherContent && weatherContent.style.display === 'block' && weatherContent.style.position === 'fixed') {
        weatherContent.style.top = (barRect.bottom + 10) + 'px';
        weatherContent.style.left = barRect.left + 'px';
        weatherContent.style.width = barRect.width + 'px';
    }
    
    if (insightsContent && insightsContent.style.display === 'block' && insightsContent.style.position === 'fixed') {
        insightsContent.style.top = (barRect.bottom + 10) + 'px';
        insightsContent.style.left = barRect.left + 'px';
        insightsContent.style.width = barRect.width + 'px';
    }
}

// Handle window resize
function handleResizeBears() {
    const weatherContent = document.getElementById('weather-content-bears');
    const insightsContent = document.getElementById('rightsidehere_bears');
    
    if (window.innerWidth <= 768) {
        if (weatherContent && weatherContent.style.display === 'block') {
            applyMobileStylesBears(weatherContent);
        }
        if (insightsContent && insightsContent.style.display === 'block') {
            applyMobileStylesBears(insightsContent);
        }
    } else {
        if (weatherContent && weatherContent.style.display === 'block') {
            makeContainerFloatBears('weather-content-bears');
        }
        if (insightsContent && insightsContent.style.display === 'block') {
            makeContainerFloatBears('rightsidehere_bears');
        }
    }
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    // Load weather data
    loadTeamWeather(5, 'Chicago Bears', 'weather-container-bears');
    
    // Hide containers initially
    const weatherContent = document.getElementById('weather-content-bears');
    const insightsContent = document.getElementById('rightsidehere_bears');
    
    if (weatherContent) weatherContent.style.display = 'none';
    if (insightsContent) insightsContent.style.display = 'none';
    
    // Add hover effects to toggle buttons
    const toggleOptions = document.querySelectorAll('.bears-toggle-bar .toggle-option');
    toggleOptions.forEach(function(option) {
        option.addEventListener('mouseenter', function() {
            if (this.style.backgroundColor !== 'rgb(255, 255, 255)') {
                this.style.backgroundColor = 'rgba(255, 255, 255, 0.2)';
            }
        });
        option.addEventListener('mouseleave', function() {
            if (this.style.backgroundColor === 'rgba(255, 255, 255, 0.2)') {
                this.style.backgroundColor = 'transparent';
            }
        });
    });
    
    // Set up scroll and resize listeners
    window.addEventListener('scroll', updateFloatingPositionBears);
    window.addEventListener('resize', handleResizeBears);
});
</script>




