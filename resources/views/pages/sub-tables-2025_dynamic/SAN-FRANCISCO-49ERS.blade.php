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
.dark-red-light-brown-table {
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

.dark-red-light-brown-table.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id sftable
        const table = document.querySelector('#sftable');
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
                const containerRect = document.querySelector('.dark-red-light-brown-table').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.dark-red-light-brown-table').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.dark-red-light-brown-table').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style> .border-dark-red-light-brown-outline-header {
        display: flex;
        justify-content: space-between;
        border: 1px solid #891829;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-dark-red-light-brown-outline-header h6 { 
        font-size: 10px;
        color: #891829;
        font-weight: 800;
    }

    .border-dark-red-light-brown-outline-header small { 
        font-size: 80% !important;
    }

    .dark-red-light-brown-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .dark-red-light-brown-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }
    .dark-red-light-brown-table thead tr { 
        background-color: #891829;
        border-bottom: 1px solid #000;
        color: #fff;
    }

.dark-red-light-brown-table table tbody tr .first-column {
    padding: 3px;
    background-color: #C09C6B;
    border-bottom: 1px solid #AFBFCE;
    color: white;
    font-size: 10px !important;
}

/* Mobile responsive font sizes */
@media (max-width: 768px) {
    .dark-red-light-brown-table table tbody tr td.first-column {
        font-size: 9px !important;
    }
    
    .dark-red-light-brown-table table tbody tr td {
        font-size: 9px !important;
    }
}

    .dark-red-light-brown-table table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .dark-red-light-brown-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-dark-red-light-brown-solid-header { 
        background-color: #891829;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .dark-red-light-brown-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-dark-red-light-brown-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-dark-red-light-brown-wrapper .outline-tendencies {
        background-color: transparent;
        border: 2px solid #891829;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-dark-red-light-brown-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #C09C6B;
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
        justify-content: center; padding: 5px 0px;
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

    .border-dark-red-light-brown-solid-header-between { 
        display: flex;
        justify-content: center; padding: 5px 0px;
        /* padding-inline: 20px; */
    }

    .border-dark-red-light-brown-solid-header-between div {
        padding-inline: 5px;
    } 


    .border-dark-red-light-brown-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-dark-red-light-brown-solid-header-between-white-inside h6 { 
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
</style>

<!--dark-red-light-brown TABLE OUTLINE COLOR-->
<div class="dark-red-light-brown-table">
    <div class="border-dark-red-light-brown-outline-header">
        <div>
            @auth
            <h6>RUSH: 126</h6>
            <h6>OYPR: 4.7</h6>
            <h6>PASS: 250</h6>
            @else
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RUSH: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">OYPR: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PASS: 🔒</h6>
            @endauth
        </div>

        <div>
            <h6>SAN FRANCISCO 49ERS • NFC WEST</h6>
            <small>2024 • 6-11 | 4th • Win Total: 10</small>
        </div>

        <div>
            @auth
            <h6>RUSH: 120</h6>
            <h6>DYPR: 4.3</h6>
            <h6>PASS: 193</h6>
            @else
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RUSH: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">DYPR: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PASS: 🔒</h6>
            @endauth
        </div>
    </div>

    <table id="sftable">
        <thead>
            <tr>
                <th class="categories-border-right">SITE/FOE</th>
                <th class="categories-border-right" style="padding-inline: 0px !important;">RVNG</th>
                <th class="categories-border-right">DATE</th>
                <th class="categories-border-right" style="text-align: center !important;">SU</th>
                <th class="categories-border-right" style="text-align: center !important;">PF-PA</th>
                <th class="categories-border-right" style="padding: 0px !important;text-align: center !important;">LINE</th>
                <th class="categories-border-right" style="text-align: center !important;">ROLE</th>
                <th style="text-align: center !important;">OU</th>

            </tr>
        </thead>

        <tbody class="table_ou">
        <tr>
                <td class="first-column">@ Seattle •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">9/7</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>17 - 13</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-2</td>
                <td class="categories-border-right">RFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-2</td>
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
                <td class="first-column">@ New Orleans</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">9/14</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>26 - 21</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-3</td>
                <td class="categories-border-right">RFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-3</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">40'</span>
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
                <td class="first-column">ARIZONA •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y2</td>
                <td class="categories-border-right">9/21</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>16 - 15</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-2'</td>
                <td class="categories-border-right">HFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-2'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">44</span>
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
                <td class="first-column">JACKSONVILLE</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N5</td>
                <td class="categories-border-right">9/28</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>21 - 26</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-3</td>
                <td class="categories-border-right">HFL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-3</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">46</span>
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
                <td class="first-column">@ LA Rams • T</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y3</td>
                <td class="categories-border-right">10/2</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W OT</td>
                <td>26 - 23</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;8</td>
                <td class="categories-border-right">ADW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;8</td>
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
                <td class="first-column">@ Tampa Bay</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N4</td>
                <td class="categories-border-right">10/12</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>19 - 30</td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;3'</td>
                <td class="categories-border-right">RDL</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;3'</td>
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
                <td class="first-column">ATLANTA</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">10/19</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-2</td>
                <td class="categories-border-right"></td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="padding: 0px !important;">&nbsp;&nbsp;-2</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">47</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;"></span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
            </tr>
                                     @foreach ($teamStats as $stat)

        <tr>
            <td class="first-column">{{  $stat->team_name }}</td>
            <td class="categories-border-right second-column-background" style=" text-align: center !important;">Y1</td>
                <td class="categories-border-right"> {{ \Carbon\Carbon::parse($stat->created_at ?? $stat->created_at)->format('m/d') }}</td>
        @auth
            <td class="categories-border-right" style="text-align: center !important;">{{ $stat->straight_up_result }}</td>
           
            <td>{{ $stat->points_summary }}</td>
            <td style="padding: 0px !important;">&nbsp;&nbsp;&nbsp;{{ $stat->game_line }}</td>
             <td class="categories-border-right">{{ $stat->RH }}{{ $stat->DF }}{{ $stat->WLP }}</td>
             <td class="categories-border-right" style="text-align: center !important;">{{ $stat->over_under_result }}</td>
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
            <tr style="background-color: #891829;color:white;">
                <td class="first-column"></td>
                <td style="color: white !important;"></td>
                <td style="color: white !important;">DATE</td>
                <td colspan="2" style="color: white !important;">ATS SERIES</td>
                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
            </tr>
            @forelse($games as $game)
            <tr>
                 <td class="first-column">{{ $game->team_name }} •</td>
                  <td class="categories-border-right second-column-background" style=" text-align: center !important;">Y1</td>
                <td class="categories-border-right">   
                    {{ \Carbon\Carbon::parse($game->event_datetime_input ?? $game->game_date)->format('m/d') }}</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
          
           
                
            </tr>
        @empty
        
        @endforelse
            <tr>
                <td class="first-column">ATLANTA</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">10/19</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Houston</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N3</td>
                <td class="categories-border-right">10/26</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ NY Giants</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N2</td>
                <td class="categories-border-right">11/2</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">LA RAMS •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Z</td>
                <td class="categories-border-right">11/9</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Arizona •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">11/16</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">5-1 SUATS Game Eleven</td>
            </tr>
            

            <tr>
                <td class="first-column">CAROLINA M</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N2</td>
                <td class="categories-border-right">11/24</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Cleveland</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">11/30</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">OPEN DATE</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">&nbsp;</td>
                <td class="categories-border-right">12/7</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">TENNESSEE</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y1</td>
                <td class="categories-border-right">12/14</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">@ Indianapolis M</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">Y5</td>
                <td class="categories-border-right">12/22</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">CHICAGO</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">12/28</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">&nbsp;</td>
            </tr>
            

            <tr>
                <td class="first-column">SEATTLE •</td>
                <td class="categories-border-right text-center second-column-background" style="text-align: center !important;">N1</td>
                <td class="categories-border-right">1/4</td>
                <td colspan="2" style="color: black !important;">&nbsp;</td>
                <td colspan="3" style="color: black !important;">4-0 OU Game Seventeen</td>
            </tr>
       
         
      
  
            <!-- <tr>
                <td class="first-column">LA RAMS •</td>
                <td>1/7</td>
                <td colspan="3">^7-0 L7 / 7-3 H</td>
                <td colspan="3">2-0 ATS Game 17</td>
            </tr> -->

        </tbody>
    </table>
</div>

<!--### dark-red-light-brown TABLE SOLID COLOR-->
<div class="dark-red-light-brown-solid-table">
    <div class="border-dark-red-light-brown-solid-header">
        <h6 class="fourteen-px">49ERS Q2 • ATS RESULTS GAMES 5-8 • 2022</h6>
        @auth
        <h6 class="fourteen-px">HOME: 1-6 • AWAY: 5-5 • FAVS: 4-8 • DOGS: 2-3</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper" style="    padding: 10px;">
        <div>
            <img src="{{ asset('img/helmets/SAN FRANCISCO 49ERS.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        @auth
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 45px; display: flex; align-items: center; justify-content: center; padding: 5px 0px;">
                    <h6>49ERS Q2 TENDENCIES</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px;">
                    <h6>7-0 vs AFC Ø BB Ls</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; padding: 3px 0px;">
                    <h6>4-16 Ø Aw ( 1-10 Favs )</h6>    
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; padding: 5px 0px;">
                    <h6>4-13 Ø DD $ATS Ls ( 1-8 Hm )</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; padding: 3px 0px;">
                    <h6>5-16 vs Foes Ø Hm ( 1-12 Hm )</h6>
                </div>
            </div>
            
            <div style="flex: 0.3;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; padding: 5px 0px; margin-bottom: 0px !important;">
                    <h6>2025 RESULTS</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; gap: 10px;">
                    <h6 style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; border-radius: 4px; transition: all 0.3s ease;">G1</h6>
                    <h6 style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; border-radius: 4px; transition: all 0.3s ease;">G2</h6>
                    <h6 style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; border-radius: 4px; transition: all 0.3s ease;">G3</h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; gap: 10px; padding: 2px 0px;">
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                    <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                </div>                   

                <div class="tendecies-score-data-flex" style="justify-content: center; gap: 10px; padding: 2px 0px;">
                    <h6><img alt="image" src="img/adds/trash.png" class="nba-image1 image-right" style="width:20px"></h6>
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; gap: 10px; padding: 2px 0px;">
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                </div>

                <div class="tendecies-score-data-flex" style="justify-content: center; gap: 10px;">
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                    <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                </div>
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

    <div class="tendencies-dark-red-light-brown-wrapper">
        <div class="outline-tendencies w-100">
            <h6>49ERS ATS RESULTS VS ALL FOES SINCE 2021</h6>
        </div>
    </div>

    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Home</h6>@auth<h6>19-20</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Fav</h6>@auth<h6>18-18</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Dog</h6>@auth<h6>1-2</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Conf</h6>@auth<h6>15-13</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Away</h6>@auth<h6>19-21</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Fav</h6>@auth<h6>6-5</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Dog</h6>@auth<h6>5-6</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Conf</h6>@auth<h6>16-13</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H off Away</h6>@auth<h6>10-14</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>@auth<h6>7-6</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A off Home</h6>@auth<h6>13-12</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>@auth<h6>6-5</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
            </div>
        </div>
    </div>

    <div class="border-dark-red-light-brown-solid-header">
        <h6>49ERS DIVISION DATA SINCE 2021</h6>
        

        <div class="border-dark-red-light-brown-solid-header-between mt-2">
            <div class="border-dark-red-light-brown-solid-header-between-white">
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>H Favs</h6>@auth<h6>5-8</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>H Dogs</h6>@auth<h6>1-0</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>H vRvg</h6>@auth<h6>4-4</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="border-dark-red-light-brown-solid-header-between-white">
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>A Favs</h6>@auth<h6>4-3</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>A Dogs</h6>@auth<h6>3-2</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>A wRvg</h6>@auth<h6>0-3</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>Before Div</h6>@auth<h6>12-15</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>2nd BB Div</h6>@auth<h6>4-1</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                    <h6>After Div</h6>@auth<h6>16-11</h6>@else<h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">🔒</h6>@endauth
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






