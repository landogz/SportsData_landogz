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
.crimson-orange-with-darky-blue-table {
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

.crimson-orange-with-darky-blue-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id dentable
        const table = document.querySelector('#dentable');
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
                const containerRect = document.querySelector('.crimson-orange-with-darky-blue-table').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.crimson-orange-with-darky-blue-table').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.crimson-orange-with-darky-blue-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style>
    .border-crimson-orange-with-darky-blue-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #002A5C;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-crimson-orange-with-darky-blue-outline-header h6 { 
        font-size: 10px;
        color: #F05622;
        font-weight: 800;
    }

    .border-crimson-orange-with-darky-blue-outline-header small { 
        font-size: 80% !important;
    }
    .crimson-orange-with-darky-blue-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .crimson-orange-with-darky-blue-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .crimson-orange-with-darky-blue-table thead tr { 
        background-color: #002A5C;
        border-bottom: 1px solid #000;
        color: white;
    }

.crimson-orange-with-darky-blue-table table tbody tr .first-column {
    padding: 3px;
    background-color: #F05622;
    border-bottom: 1px solid #002A5C;
    color: white;
    font-size: 10px !important;
}

/* Mobile responsive font sizes */
@media (max-width: 768px) {
    .crimson-orange-with-darky-blue-table table tbody tr td.first-column {
        font-size: 9px !important;
    }
    
    .crimson-orange-with-darky-blue-table table tbody tr td {
        font-size: 9px !important;
    }
}

    .crimson-orange-with-darky-blue-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .crimson-orange-with-darky-blue-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-crimson-orange-with-darky-blue-solid-header { 
        background-color: #002A5C;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .crimson-orange-with-darky-blue-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-crimson-orange-with-darky-blue-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-crimson-orange-with-darky-blue-wrapper .outline-tendencies {
        background-color: #F05622;
        border: 2px solid  #002A5C;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-crimson-orange-with-darky-blue-wrapper .outline-tendencies h6 {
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

    .tendecies-crimson-orange-with-darky-blue-wrapper-table-between { 
        display: flex;
        justify-content: center; padding: 5px 0px;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    .tendecies-crimson-orange-with-darky-blue-wrapper-table-between div {
        padding-inline: 5px;
    }

    .tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-crimson-orange-with-darky-blue-solid-header-between { 
        display: flex;
        justify-content: center; padding: 5px 0px;
        /* padding-inline: 20px; */
    }

    .border-crimson-orange-with-darky-blue-solid-header-between div {
        padding-inline: 5px;
    } 

    

    .border-crimson-orange-with-darky-blue-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-crimson-orange-with-darky-blue-solid-header-between-white-inside h6 { 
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

<!--crimson-orange-with-darky-blue TABLE OUTLINE COLOR-->
<div class="crimson-orange-with-darky-blue-table">
    <div class="border-crimson-orange-with-darky-blue-outline-header">
        <div>
            <h6>RUSH: @auth 143 @else 🔒 @endauth</h6>
            <h6>OYPR: @auth 5.1 @else 🔒 @endauth</h6>
            <h6>PASS: @auth 211 @else 🔒 @endauth</h6>
        </div>

        <div>
            <h6>DENVER BRONCOS • AFC WEST</h6>
            <small>2024 • 10-7 | 3rd • Win Total: 9</small>
        </div>

        <div>
            <h6>RUSH: @auth 99 @else 🔒 @endauth</h6>
            <h6>DYPR: @auth 4.1 @else 🔒 @endauth</h6>
            <h6>PASS: @auth 186 @else 🔒 @endauth</h6>
        </div>
    </div>

    <table id="dentable">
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

        <tbody class="table_ou">
        <tr>
                <td class="first-column">TENNESSEE</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y2</td>
                <td class="categories-border-right">9/7</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>20 - 12</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-8'</td>
                <td class="categories-border-right">HFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-8'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">42'</span>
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
                <td class="first-column">@ Indianapolis</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">9/14</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>28 - 29</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-1</td>
                <td class="categories-border-right">RFL</td>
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
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">43</span>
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
                <td class="first-column">@ LA Chargers •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y2</td>
                <td class="categories-border-right">9/21</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>20 - 23</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;2'</td>
                <td class="categories-border-right">RDL</td>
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
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">45'</span>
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
                <td class="first-column">CINCINNATI M</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y2</td>
                <td class="categories-border-right">9/29</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>28 - 3</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-7</td>
                <td class="categories-border-right">HFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-7</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">44'</span>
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
                <td class="first-column">@ Philadelphia</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y2</td>
                <td class="categories-border-right">10/5</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>21 - 17</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;4</td>
                <td class="categories-border-right">ADW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;4</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">43'</span>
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
                <td class="first-column">n NY Jets *</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">10/12</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>13 - 11</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-7</td>
                <td class="categories-border-right">NFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-7</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">43'</span>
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
            <tr style="background-color: #002A5C;color: white;">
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
                <td class="first-column">NY GIANTS</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">10/19</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">DALLAS</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N7</td>
                <td class="categories-border-right">10/26</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
             -->
<!-- 
            <tr>
                <td class="first-column">@ Houston</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">11/2</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr> -->
            

            <!-- <tr>
                <td class="first-column">LAS VEGAS • T</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N2</td>
                <td class="categories-border-right">11/6</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr> -->
            

            <!-- <tr>
                <td class="first-column">KANSAS CITY •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">11/16</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">OPEN DATE</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">&nbsp;</td>
                <td class="categories-border-right">11/23</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Washington</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">11/30</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Las Vegas •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Z</td>
                <td class="categories-border-right">12/7</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">6-0 ATS Game Thirteen</td>
            </tr>
            

            <tr>
                <td class="first-column">GREEN BAY</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">12/14</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">JACKSONVILLE</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N2</td>
                <td class="categories-border-right">12/21</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Kansas City • T</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Z</td>
                <td class="categories-border-right">12/25</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">LA CHARGERS •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y3</td>
                <td class="categories-border-right">1/4</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr> -->
       
         
       

            <!-- <tr>
                <td class="first-column">@Las Vegas •</td>
                <td>1/7</td>
                <td colspan="3">^0-4 L4</td>
                <td colspan="3">2-0 Ou Game 17</td>
            </tr> -->

        </tbody>
    </table>
</div>

<!--### crimson-orange-with-darky-blue TABLE SOLID COLOR-->
<div class="crimson-orange-with-darky-blue-solid-table">
    <div class="border-crimson-orange-with-darky-blue-solid-header">
        <h6 class="fourteen-px">BRONCOS {{ $boxes['q3']['title'] ?? 'Q3 • ATS RESULTS GAMES 9-12 • 2022' }}</h6>
        @auth
        <h6 class="fourteen-px">HOME: {{ $boxes['q3']['home'] ?? '5-5' }} • AWAY: {{ $boxes['q3']['away'] ?? '4-4' }} • FAVS: {{ $boxes['q3']['favs'] ?? '4-5' }} • DOGS: {{ $boxes['q3']['dogs'] ?? '5-4' }}</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-crimson-orange-with-darky-blue-wrapper" style="    padding: 10px;">
        <div style="width: 35%;">
            <img src="{{ asset('img/helmets/DENVER BRONCOS.png') }}" width="175" height="175" class="img-fluid" alt="">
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
                            <h6>BRONCOS Q4 TENDENCIES</h6>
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
        <div class="locked-content" style="cursor: pointer;width: 59%;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; padding: 5px 0px; background-color: #f8f9fa; border: 2px dashed #dee2e6; transition: all 0.3s ease;">
                <h6 style="color: #6c757d; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 16px;">🔒</span>
                    <span>Login Required</span>
                </h6>
            </div>
            <!-- G1, G2, G3 Columns -->
            <div style="display: flex; gap: 20px;">
                <!-- G1 Column -->
                <div style="flex: 1;">
                    <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                        <h6 style="color: #6c757d; margin: 0;">Sign in to view</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                        <h6 style="color: #6c757d; margin: 0;">2025 results</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                        <h6 style="color: #6c757d; margin: 0;">and data</h6>
                    </div>
                    <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px; background-color: #f8f9fa; border: 2px dashed #dee2e6; border-top: none; transition: all 0.3s ease; padding: 5px 0px;">
                        <h6 style="color: #6c757d; margin: 0;">🔒</h6>
                    </div>
                </div>
            </div>
        </div>
        @endauth
    </div>

    <div class="tendencies-crimson-orange-with-darky-blue-wrapper">
        <div class="outline-tendencies w-100">
            <h6>BRONCOS ATS RESULTS VS ALL FOES SINCE 2021</h6>
        </div>
    </div>

    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between">
        <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-border">
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>Home</h6>@auth
                <h6>20-18</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>H Fav</h6>@auth
                <h6>14-15</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>H Dog</h6>@auth
                <h6>6-3</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>H Conf</h6>@auth
                <h6>11-14</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-border">
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>Away</h6>@auth
                <h6>16-22</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>A Fav</h6>@auth
                <h6>4-6</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>A Dog</h6>@auth
                <h6>12-16</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>A Conf</h6>@auth
                <h6>10-18</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>H off Away</h6>@auth
                <h6>12-14</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>@auth
                <h6>8-4</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>A off Home</h6>@auth
                <h6>8-15</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>@auth
                <h6>8-7</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-crimson-orange-with-darky-blue-solid-header">
        <h6>BRONCOS DIVISION DATA SINCE 2021</h6>
        

        <div class="border-crimson-orange-with-darky-blue-solid-header-between mt-2">
            <div class="border-crimson-orange-with-darky-blue-solid-header-between-white">
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>H Favs</h6>@auth
                <h6>3-4</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
                </div>
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>H Dogs</h6>@auth
                <h6>4-1</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
                </div>
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>H vRvg</h6>@auth
                <h6>1-1</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-crimson-orange-with-darky-blue-solid-header-between-white">
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>A Favs</h6>@auth
                <h6>1-1</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
                </div>
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>A Dogs</h6>@auth
                <h6>4-7</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
                </div>
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>A wRvg</h6>@auth
                <h6>2-7</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>Before Div</h6>@auth
                <h6>10-14</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
                </div>
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>@auth
                <h6>1-5</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
                </div>
                <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                    <h6>After Div</h6>@auth
                <h6>9-13</h6>
                @else
                <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>
                @endauth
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






