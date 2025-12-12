@if(!auth()->check())
<style>
/* Single overlay for entire RVNG column */
.dark-red-light-brown-table-iowa {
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

.dark-red-light-brown-table-iowa.loaded .rvng-overlay {
    opacity: 1;
}

/* Mobile styles for description elements */
@media (max-width: 768px) {
    [id*="-description-"] {
        font-size: 8px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id iowatable
        const table = document.querySelector('#iowatable');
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
                const containerRect = document.querySelector('.dark-red-light-brown-table-iowa').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.dark-red-light-brown-table-iowa').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.dark-red-light-brown-table-iowa').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style> .border-dark-red-light-brown-outline-header-iowa {
        display: flex;
        justify-content: space-between;
        border: 1px solid #030919;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-dark-red-light-brown-outline-header-iowa h6 { 
        font-size: 10px;
        color: #030919;
        font-weight: 800;
    }

    .border-dark-red-light-brown-outline-header-iowa small { 
        /* font-size: 80% !important; */
        color: #030919;
    }

    .dark-red-light-brown-table-iowa th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .dark-red-light-brown-table-iowa table { 
    margin: 20px auto;
        border: 2px solid #000000;
    }
    .dark-red-light-brown-table-iowa thead tr { 
        background-color: #030919;
        border-bottom: 1px solid #000;
        color: white;
    }

    .dark-red-light-brown-table-iowa table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #FCD202;
        border-bottom: 1px solid #AFBFCE;
        color: black;
    }

    .dark-red-light-brown-table-iowa table tbody tr {
        border-bottom: 1px solid #AFBFCE;
    }

    .dark-red-light-brown-table-iowa table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-dark-red-light-brown-solid-header-iowa { 
        background-color: #030919;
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

    .tendencies-dark-red-light-brown-wrapper-iowa {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-dark-red-light-brown-wrapper-iowa .outline-tendencies {
        background-color: transparent;
        border: 2px solid #030919;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-dark-red-light-brown-wrapper-iowa .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #030919;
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

    .border-dark-red-light-brown-solid-header-iowa-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-dark-red-light-brown-solid-header-iowa-between div {
        padding-inline: 5px;
    } 


    .border-dark-red-light-brown-solid-header-iowa-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-dark-red-light-brown-solid-header-iowa-between-white-inside h6 { 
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

<!--dark-red-light-brown TABLE OUTLINE COLOR-->
<div class="dark-red-light-brown-table-iowa">
    <div class="border-dark-red-light-brown-outline-header-iowa">
        <div>
            @auth
            <h6>RUSH: {{ $rushingStats['home_rush'] ?? '160' }}</h6>
            <h6>OYPR: {{ $rushingStats['home_oypr'] ?? '4.3' }}</h6>
            <h6>PASS: {{ $rushingStats['home_pass'] ?? '144' }}</h6>
            @else
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RUSH: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">OYPR: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PASS: 🔒</h6>
            @endauth
        </div>

        <div class="title_align">
            <h6 class="team_name">IOWA HAWKEYES</h6>
            <small class="team_rank">{{ $rushingStats['year_record'] ?? '2025 Wins 8.5  •  BIG 10  •  Rank #19' }}</small>
        </div>

        <div>
            @auth
            <h6>RUSH: {{ $rushingStats['away_rush'] ?? '111' }}</h6>
            <h6>DYPR: {{ $rushingStats['away_dypr'] ?? '3.3' }}</h6>
            <h6>PASS: {{ $rushingStats['away_pass'] ?? '148' }}</h6>
            @else
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">RUSH: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">DYPR: 🔒</h6>
            <h6 style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">PASS: 🔒</h6>
            @endauth
        </div>
    </div>

    <table class="table_ou" id="iowatable">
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
                <td class="first-column">ALBANY</td>
                <td class="categories-border-right">08/30</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>34-7</td>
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
             <td class="first-column">@ Iowa St</td>
             <td class="categories-border-right">09/06</td>
             @auth
             <td class="categories-border-right" style="text-align: center !important;">L</td>
             <td>13-16</td>
             <td style="text-align: center;">&nbsp;&nbsp;&nbsp;3</td>
             <td class="categories-border-right">RDT</td>
             @else
             <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             <td style="text-align: center;">&nbsp;&nbsp;&nbsp;3</td>
             <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             @endauth
             @auth
             
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">43</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
             @else
             <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             @endauth
             <td class="first-column" style="text-align: center !important;">Y1</td>
         </tr>
  
  <tr>
             <td class="first-column">U MASS</td>
             <td class="categories-border-right">09/13</td>
             @auth
             <td class="categories-border-right" style="text-align: center !important;">W</td>
             <td>47-7</td>
             <td style="text-align: center;">&nbsp;&nbsp;-35</td>
             <td class="categories-border-right">HFW</td>
             @else
             <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             <td style="text-align: center;">&nbsp;&nbsp;-35</td>
             <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                 <span style="font-size: 14px;">🔒</span>
             </td>
             @endauth
             @auth
             <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">45</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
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
                <td class="first-column">@ Rutgers •</td>
                <td class="categories-border-right">09/20</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>38-28</td>
                <td style="text-align: center;">&nbsp;&nbsp;-1</td>
                <td class="categories-border-right">RFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-1</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">45</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">OVR</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N4</td>
            </tr>
             
     <tr>
                <td class="first-column">INDIANA •</td>
                <td class="categories-border-right">09/27</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">L</td>
                <td>15-20</td>
                <td style="text-align: center;">&nbsp;&nbsp;&nbsp;8'</td>
                <td class="categories-border-right">HDW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;&nbsp;8'</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">47'</span>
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
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">10/04</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>

            <tr>
                <td class="first-column">@ Wisconsin •</td>
                <td class="categories-border-right">10/11</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>37-0</td>
                <td style="text-align: center;">&nbsp;&nbsp;-4</td>
                <td class="categories-border-right">RFW</td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-4</td>
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">37'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">N3</td>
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


        <tr style="background-color: #030919;color:white;">
                <td class="first-column">SITE/ FOE </td>
                <td style="color: white !important;">DATE</td>

                <td colspan="2" style="color: white !important;">ATS SERIES</td>                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
                <td class="first-column" style="text-align: center !important;"></td>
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
                <td class="first-column">PENN ST •</td>
                <td class="categories-border-right">10/18</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y1</td>
            </tr>
     <tr>
                <td class="first-column">MINNESOTA •</td>
                <td class="categories-border-right">10/25</td>
                <td colspan="2" style="color: black !important;">6-1 L7</td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
     <tr>
                <td class="first-column">OREGON •</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;">5-0 OU Game Ten</td>
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
     <tr>
                <td class="first-column">@ Usc •</td>
                <td class="categories-border-right">11/15</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
     <tr>
                <td class="first-column">MICH STATE •</td>
                <td class="categories-border-right">10/11</td>
               
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y1</td>
            </tr>
     <tr>
                <td class="first-column">@ Nebraska •</td>
                <td class="categories-border-right">11/28</td>
                <td colspan="2" style="color: black !important;">4-1 L5A</td>
                <td colspan="3" style="color: black !important;">7-1 OU Game Twelve</td>
                <td class="first-column" style="text-align: center !important;">N2</td>
            </tr> -->
        

        </tbody>
    </table>

    <div class="tendencies-dark-red-light-brown-wrapper-iowa"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">HAWKEYES ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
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
                <h6>9-9</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                @auth
                <h6>2-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                @auth
                <h6>6-4</h6>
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
                <h6 style="margin-top:0px;"> A Fav</h6>
                @auth
                <h6>5-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                @auth
                <h6>0-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                @auth
                <h6>5-2</h6>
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
                <h6>16-13</h6>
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
                <h6>5-7</h6>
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
                <h6>14-11</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                @auth
                <h6>11-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
        </div> 
   </div>

   
@if(env('ENABLE_HEADERS', 1) != 0 || !Auth::check())
<!-- Headers -->
<div style="margin: 20px 0; position: relative;">
    <!-- Left Header - Weather -->
    <div class="sports-data-header table-contents-header collapsed" onclick="{{ ((isset($margins) && $margins && count($margins) > 0) || (isset($injuries) && $injuries && count($injuries['injured_players']) > 0)) ? 'toggleWeatherContentIowa()' : '' }}" style="padding: 20px 0px;background-image: url(/img/division.png); margin-bottom: 10px;">
        <h2 style="padding-top: 0px; font-size: 19px;">Game Weather</h2>
        <div class="collapse-arrow" style="width: 25px;height: 25px;top: 51%;"></div>
    </div>
</div>
@endif

<!-- Weather Content -->
<div id="weather-content-iowa" class="collapsible-content" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; background: white; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); max-height: 80vh; overflow-y: auto; ">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div id="weather-container-iowa" class="text-center">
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

<!--### dark-red-light-brown TABLE SOLID COLOR-->
<div class="dark-red-light-brown-solid-table">
    <div class="border-dark-red-light-brown-solid-header-iowa">
        <h6 class="fourteen-px">HAWKEYES {{ $boxes['q4']['title'] ?? 'Q4 • ATS RESULTS Games 10-12 • 2022' }}</h6>
        @auth
        <h6 class="fourteen-px">HOME: {{ $boxes['q4']['home'] ?? '2-2' }} • AWAY: {{ $boxes['q4']['away'] ?? '3-1' }} • FAVS: {{ $boxes['q4']['favs'] ?? '3-3' }} • DOGS: {{ $boxes['q4']['dogs'] ?? '2-0' }}</h6>
        @else
        <h6 class="fourteen-px" style="cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">HOME: 🔒 • AWAY: 🔒 • FAVS: 🔒 • DOGS: 🔒</h6>
        @endauth
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper-iowa" style="padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/iowa.png') }}" width="175" height="175" class="img-fluid" alt="">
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
                            <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;    margin-bottom: 0px;" onclick="toggleColumnsIowa('g3')">
                            <h6>HAWKEYES Q4 TENDENCIES</h6>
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
                            <div class="tendecies-score-data-flex iowa-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsIowa('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                            </div>
                        </th>
                        <th>
                            <div class="tendecies-score-data-flex iowa-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsIowa('g2')">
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
                                        <h6 id="iowa-g1-description-1" style="margin-top: 0px;">{{ $tendenciesData['g1'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="1">
                                    <h6 id="iowa-g1-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][0]['description'])) ? $tendenciesData['g1'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][0]['active']) && $tendenciesData['g2'][0]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="1">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="iowa-g2-description-1" style="margin-top: 0px;">{{ $tendenciesData['g2'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="1">
                                    <h6 id="iowa-g2-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][0]['description'])) ? $tendenciesData['g2'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][0]['active']) && $tendenciesData['g3'][0]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="1">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="iowa-g3-description-1" style="margin-top: 0px;">{{ $tendenciesData['g3'][0]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="1">
                                    <h6 id="iowa-g3-description-1" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][0]['description'])) ? $tendenciesData['g3'][0]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="iowa-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][0]['image_url']) && !empty($tendenciesData['g1'][0]['image_url'])) ? $tendenciesData['g1'][0]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right" ></h6>
                            </div>
                            <div id="iowa-g3-data" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][0]['image_url']) && !empty($tendenciesData['g3'][0]['image_url'])) ? $tendenciesData['g3'][0]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right" ></h6>
                            </div>
                            </td>
                            <td>
                                <div id="iowa-g2-data" class="tendecies-score-data-flex" style="justify-content: center;">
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
                                        <h6 id="iowa-g1-description-2" style="margin-top: 0px;">{{ $tendenciesData['g1'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="2">
                                    <h6 id="iowa-g1-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][1]['description'])) ? $tendenciesData['g1'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][1]['active']) && $tendenciesData['g2'][1]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="2">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="iowa-g2-description-2" style="margin-top: 0px;">{{ $tendenciesData['g2'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="2">
                                    <h6 id="iowa-g2-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][1]['description'])) ? $tendenciesData['g2'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][1]['active']) && $tendenciesData['g3'][1]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="2">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="iowa-g3-description-2" style="margin-top: 0px;">{{ $tendenciesData['g3'][1]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="2">
                                    <h6 id="iowa-g3-description-2" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][1]['description'])) ? $tendenciesData['g3'][1]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="iowa-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][1]['image_url']) && !empty($tendenciesData['g1'][1]['image_url'])) ? $tendenciesData['g1'][1]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            <div id="iowa-g3-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][1]['image_url']) && !empty($tendenciesData['g3'][1]['image_url'])) ? $tendenciesData['g3'][1]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            </td>
                            <td>
                                <div id="iowa-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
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
                                        <h6 id="iowa-g1-description-3" style="margin-top: 0px;">{{ $tendenciesData['g1'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g1" data-row="3">
                                    <h6 id="iowa-g1-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][2]['description'])) ? $tendenciesData['g1'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g2'][2]['active']) && $tendenciesData['g2'][2]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g2" data-row="3">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="iowa-g2-description-3" style="margin-top: 0px;">{{ $tendenciesData['g2'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g2" data-row="3">
                                    <h6 id="iowa-g2-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g2'][2]['description'])) ? $tendenciesData['g2'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                                @if(!empty($tendenciesData) && isset($tendenciesData['g3'][2]['active']) && $tendenciesData['g3'][2]['active'] == true)
                                <div class="tendency-bracket-line" data-group="g3" data-row="3">
                                    <span class="tendency-bracket-left">【</span>
                                    <div class="tendency-bracket-content">
                                        <h6 id="iowa-g3-description-3" style="margin-top: 0px;">{{ $tendenciesData['g3'][2]['description'] ?? '' }}</h6>
                                    </div>
                                    <span class="tendency-bracket-right">】</span>
                                </div>
                                @else
                                <div class="tendency-text-no-bracket" data-group="g3" data-row="3">
                                    <h6 id="iowa-g3-description-3" style="margin-top: 0px;">{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][2]['description'])) ? $tendenciesData['g3'][2]['description'] : '' }}</h6>
                                </div>
                                @endif
                            </div>
                            </td>
                            <td>
                            <div id="iowa-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g1'][2]['image_url']) && !empty($tendenciesData['g1'][2]['image_url'])) ? $tendenciesData['g1'][2]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            <div id="iowa-g3-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                                <h6 style="margin-top: 0px;"><img alt="image" src="img/adds/{{ (!empty($tendenciesData) && isset($tendenciesData['g3'][2]['image_url']) && !empty($tendenciesData['g3'][2]['image_url'])) ? $tendenciesData['g3'][2]['image_url'] : 'noimage.png' }}" class="nba-image1 image-right"></h6>
                            </div>
                            </td>
                            <td>                                
                                <div id="iowa-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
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

    <div class="tendencies-dark-red-light-brown-wrapper-iowa">
        <div class="outline-tendencies w-100">
            <h6>HAWKEYES ATS RESULTS VS BIG 10 FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Home</h6>
                @auth
                <h6>8-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Fav</h6>
                @auth
                    @auth
                    <h6>5-5</h6>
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
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Dog</h6>
                @auth
                <h6>2-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                @auth
                <h6>5-4</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
        <div class="vr-custom-for-table"></div>
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Away</h6>
                @auth
                <h6>10-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Fav</h6>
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
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Dog</h6>
                @auth
                <h6>5-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>AwRvg</h6>
                @auth
                @auth
                <h6>3-1</h6>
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
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                @auth
                <h6>8-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                @auth
                <h6>5-4</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                @auth
                <h6>11-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                @auth
                <h6>1-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-dark-red-light-brown-solid-header-iowa">
        <h6>HAWKEYES vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-dark-red-light-brown-solid-header-iowa-between mt-2">
            <div class="border-dark-red-light-brown-solid-header-iowa-between-white">
            <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>Home</h6>
                    @auth
                    <h6>10-14</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>H Favs</h6>
                    @auth
                    @auth
                <h6>9-12</h6>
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
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>H Dogs</h6>
                    @auth
                    <h6>2-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>HvRvg</h6>
                    @auth
                    @auth
                    <h6>5-3</h6>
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
            <div class="border-dark-red-light-brown-solid-header-iowa-between-white">
            <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>Away</h6>
                    @auth
                    <h6>11-5</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>A Favs</h6>
                    @auth
                    @auth
                    <h6>7-4</h6>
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
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>A Dogs</h6>
                    @auth
                    <h6>4-1</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>AwRvg</h6>
                    @auth
                    <h6>0-0</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>Off Win</h6>
                    @auth
                    <h6>16-15</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6> Off Loss</h6>
                    @auth
                    <h6>3-2</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>vs Conf</h6>
                    @auth
                    <h6>13-10</h6>
                    @else
                    <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                        <span style="font-size: 12px;">🔒</span>
                    </h6>
                    @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-iowa-between-white-inside">
                    <h6>Non Conf </h6>
                    @auth
                    <h6>6-7</h6>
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
<div style="margin: 30px 0 26px;">
    
    <!-- Right Header - Additional Data -->
    <div class="sports-data-header table-contents-header collapsed" onclick="{{ (isset($injuriesData['IOWA']) && $injuriesData['IOWA'] && isset($injuriesData['IOWA']['injured_players']) && count($injuriesData['IOWA']['injured_players']) > 0) ? 'toggleRightSideContentIowa()' : '' }}" style="padding: 20px 0px;background-image: url(/img/division.png);">
        <h2 style="padding-top: 0px; font-size: 19px;">Game Insights</h2>
        <div class="collapse-arrow" style="width: 25px;height: 25px;top: 51%;"></div>
    </div>
</div>
@endif
<div id="rightsidehere_iowa" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; background: white; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); max-height: 80vh; overflow-y: hidden;">
    <div class="professional-weather-card">
        <div class="weather-card-header">
            <h5 class="text-dark mb-2 text-center" style="font-weight: 600; font-size: 1.1rem;">
                <i class="fas fa-hospital-user me-2"></i> Injuries - Iowa
            </h5>
        </div>
        <div class="text-center">
            @if(isset($injuriesData['IOWA']) && $injuriesData['IOWA'] && isset($injuriesData['IOWA']['injured_players']) && count($injuriesData['IOWA']['injured_players']) > 0)
                <div class="injuries-list">
                    @foreach($injuriesData['IOWA']['injured_players'] as $player)
                        <div class="injury-item mb-2 p-2" style="background-color: #f8f9fa; border-radius: 6px; border-left: 3px solid #dc3545;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-dark">{{ $player['name'] ?? 'Unknown Player' }}</strong>
                                    <span class="badge bg-danger ms-2 text-white">{{ $player['position'] ?? 'Unknown' }}</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-dark" style="font-weight: 500;">{{ $player['status'] ?? 'Unknown Status' }}</small>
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
                @if(isset($marginsData['IOWA']) && $marginsData['IOWA'] && count($marginsData['IOWA']) > 0)
                    <div class="margins-list" style="max-height: 150px; overflow-y: hidden;">
                        @foreach($marginsData['IOWA'] as $margin)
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
                                        <div class="team-logo-fallback">TX</div>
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

            @if(isset($marginsData['IOWA']) && $marginsData['IOWA'] && count($marginsData['IOWA']) > 0)
                @foreach($marginsData['IOWA'] as $margin)
                    <div class="margin-synopsis">
                        @php
                            $synopsis = $margin['synopsis'];
                            $firstParagraph = '';
                            $remainingContent = '';
                            
                            // Check if content has HTML tags
                            if (preg_match('/<p[^>]*>(.*?)<\/p>/s', $synopsis, $matches)) {
                                // Extract first <p> tag
                                $firstParagraph = '<p>' . $matches[1] . '</p>';
                                $remainingContent = str_replace($matches[0], '', $synopsis);
                            } else {
                                // Handle plain text - split by sentences and take first 2 sentences
                                $cleanText = strip_tags($synopsis);
                                $sentences = preg_split('/(?<=[.!?])\s+/', $cleanText);
                                
                                if (count($sentences) > 2) {
                                    $firstSentences = array_slice($sentences, 0, 2);
                                    $firstParagraph = '<p>' . implode(' ', $firstSentences) . '</p>';
                                    $remainingSentences = array_slice($sentences, 2);
                                    $remainingContent = implode(' ', $remainingSentences);
                                } else {
                                    // If 2 or fewer sentences, show all and no continue reading button
                                    $firstParagraph = '<p>' . $cleanText . '</p>';
                                    $remainingContent = '';
                                }
                            }
                            
                            // Fallback: if firstParagraph is still empty, show first 200 characters
                            if (empty(trim(strip_tags($firstParagraph)))) {
                                $cleanText = strip_tags($synopsis);
                                if (strlen($cleanText) > 200) {
                                    $firstParagraph = '<p>' . substr($cleanText, 0, 200) . '...</p>';
                                    $remainingContent = substr($cleanText, 200);
                                } else {
                                    $firstParagraph = '<p>' . $cleanText . '</p>';
                                    $remainingContent = '';
                                }
                            }
                        @endphp
                        
                        {!! $firstParagraph !!}
                        
                        @if(!empty(trim($remainingContent)))
                            <button class="btn btn-outline-primary btn-sm continue-reading-btn" 
                                onclick="showSynopsisModal({{ $margin['id'] }}, '{{ $margin['title'] }}', 'synopsisModal', 'synopsisContent')" 
                                data-synopsis="{{ htmlspecialchars($synopsis) }}" 
                                data-rating="{{ $margin['rating'] }}" 
                                data-team-logo="{{ $margin['team_logo'] }}"
                                data-result="{{ $margin['result'] }}" 
                                data-image-display="{{ $margin['image_display'] }}" 
                                style="margin-top: 8px; font-size: 0.8rem; padding: 4px 12px; border-radius: 20px; font-weight: 500; transition: all 0.2s ease; border: 1px solid #007bff; background: transparent; color: #007bff;" 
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


<!-- Synopsis Modal - USA Theme: Red, White & Blue -->
<div class="modal fade" id="synopsisModal" tabindex="-1" aria-labelledby="synopsisModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border: 4px solid #BF0A30; border-radius: 8px; overflow: hidden; box-shadow: 0 0 0 2px #002868, 0 8px 32px rgba(0,0,0,0.3);">
            <div class="modal-header" style="background: linear-gradient(135deg, #002868 0%, #003087 100%); border-bottom: 3px solid #BF0A30;">
                <h5 class="modal-title" id="synopsisModalLabel" style="color: #BF0A30; font-weight: 700; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">&nbsp;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="$(this).closest('.modal').modal('hide')" style="opacity: 1; background: none; border: none; color: #FFFFFF; font-size: 1.8rem; font-weight: bold; line-height: 1; padding: 0.5rem 0.75rem; cursor: pointer;">×</button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto; background: linear-gradient(180deg, #FFFFFF 0%, #F5F5F5 100%);">
                <div class="synopsis-content">
                    <div id="synopsisContent" style="line-height: 1.6; font-size: 1rem; color: #333;">
                <!-- Content will be populated by JavaScript -->
            </div>
                </div>
            </div>
            <div class="modal-footer" style="background: linear-gradient(135deg, #002868 0%, #003087 100%); border-top: 3px solid #BF0A30;">
                <button type="button" class="btn" data-bs-dismiss="modal" onclick="$(this).closest('.modal').modal('hide')" style="background: #BF0A30; color: white; border: none; font-weight: 600; padding: 8px 20px; border-radius: 4px;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>

document.addEventListener('DOMContentLoaded', function() { 
    // Only call toggleColumnsIowa if user is logged in and elements exist
    @auth
    const g1Data = document.getElementById('iowa-g1-data');
    if (g1Data) {
        toggleColumnsIowa('g1');
    }
    @endauth
    
    // Debug: Check if loadTeamWeather function exists
    if (typeof loadTeamWeather === 'function') {
        console.log('loadTeamWeather function found, calling it...');
        loadTeamWeather(58, 'Iowa', 'weather-container-iowa');
    } else {
        console.error('loadTeamWeather function not found!');
        // Fallback: Show error message in weather container
        const container = document.getElementById('weather-container-iowa');
        if (container) {
            container.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Weather function not available. Please refresh the page.
                </div>
            `;
        }
    }
    
    // Hide containers on first load
    const weatherContent = document.getElementById('weather-content-iowa');
    const rightSideContent = document.getElementById('rightsidehere_iowa');
    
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
        makeContainersFloatIowa();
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
        const weatherContent = document.getElementById('weather-content-iowa');
        const rightSideContent = document.getElementById('rightsidehere_iowa');
        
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
            makeContainersFloatIowa();
            // Re-float visible containers
            if (weatherContent && weatherContent.style.display === 'block') {
                makeSingleContainerFloatIowa('weather-content-iowa');
            }
            if (rightSideContent && rightSideContent.style.display === 'block') {
                makeSingleContainerFloatIowa('rightsidehere_iowa');
            }
        }
    });
    
    // Update positions on scroll to make containers follow headers (desktop only)
    window.addEventListener('scroll', function() {
        // Only apply floating on desktop (width > 768px)
        if (window.innerWidth <= 768) {
            return;
        }
        
        const weatherContent = document.getElementById('weather-content-iowa');
        const rightSideContent = document.getElementById('rightsidehere_iowa');
        
        // Only update if containers are visible
        if (weatherContent && weatherContent.style.display === 'block') {
            const weatherHeader = document.querySelector('[onclick="toggleWeatherContentIowa()"]');
            if (weatherHeader) {
                const headerRect = weatherHeader.getBoundingClientRect();
                weatherContent.style.top = (headerRect.bottom + 10) + 'px';
                weatherContent.style.left = headerRect.left + 'px';
            }
        }
        
        if (rightSideContent && rightSideContent.style.display === 'block') {
            const rightSideHeader = document.querySelector('[onclick="toggleRightSideContentIowa()"]');
            if (rightSideHeader) {
                const headerRect = rightSideHeader.getBoundingClientRect();
                rightSideContent.style.top = (headerRect.bottom + 10) + 'px';
                rightSideContent.style.left = rightSideHeader.left + 'px';
            }
        }
    });
});

// Function to match heights of floating containers
function matchContainerHeightsIowa() {
    const rightSideContainer = document.getElementById('rightsidehere_iowa');
    const weatherContent = document.getElementById('weather-content-iowa');
    const weatherCard = document.querySelector('#weather-content-iowa .professional-weather-card');
    
    if (rightSideContainer && weatherContent) {
        const rightSideVisible = rightSideContainer.style.display !== 'none' && rightSideContainer.offsetHeight > 0;
        const weatherVisible = weatherContent.style.display !== 'none' && weatherContent.offsetHeight > 0;
        
        if (rightSideVisible && weatherVisible) {
            // Get the height of the taller container
            const rightSideHeight = rightSideContainer.offsetHeight;
            const weatherHeight = weatherContent.offsetHeight;
            const maxHeight = Math.max(rightSideHeight, weatherHeight);
            
            // Apply the same height to both containers
            rightSideContainer.style.height = maxHeight + 'px';
            rightSideContainer.style.minHeight = maxHeight + 'px';
            weatherContent.style.height = maxHeight + 'px';
            weatherContent.style.minHeight = maxHeight + 'px';
            
            // Also match the weather card height to the game insights container
            if (weatherCard) {
                weatherCard.style.height = rightSideHeight + 'px';
                weatherCard.style.minHeight = rightSideHeight + 'px';
            }
        } else {
            // Reset heights when not both visible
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
    // Wait a bit for content to load, then match heights
    setTimeout(function() {
        matchContainerHeightsIowa();
    }, 1000);
    
    // Also match heights when window resizes
    window.addEventListener('resize', function() {
        setTimeout(function() {
            matchContainerHeightsIowa();
        }, 100);
    });
});

// Manual function to trigger height matching (for testing)
function forceMatchHeightsIowa() {
    console.log('Force matching heights...');
    matchContainerHeightsIowa();
}

// Iowa-specific weather and content toggle functions
function toggleWeatherContentIowa() {
    const weatherContent = document.getElementById('weather-content-iowa');
    const weatherHeader = document.querySelector('[onclick="toggleWeatherContentIowa()"]');
    
    if (weatherContent.style.display === 'none' || weatherContent.style.display === '' || weatherContent.style.visibility === 'hidden') {
        weatherContent.style.display = 'block';
        weatherContent.style.visibility = 'visible';
        weatherHeader.classList.remove('collapsed');
        weatherHeader.classList.add('expanded');
        
        // Make only weather container float (desktop only)
        if (window.innerWidth > 768) {
            makeSingleContainerFloatIowa('weather-content-iowa');
            // Match heights after showing weather content
            setTimeout(function() {
                matchContainerHeightsIowa();
            }, 100);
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
        weatherHeader.classList.remove('expanded');
        weatherHeader.classList.add('collapsed');
        
        // Reset heights when hiding (desktop only)
        if (window.innerWidth > 768) {
            setTimeout(function() {
                matchContainerHeightsIowa();
            }, 100);
        }
    }
}

function toggleRightSideContentIowa() {
    const rightSideContent = document.getElementById('rightsidehere_iowa');
    const rightSideHeader = document.querySelector('[onclick="toggleRightSideContentIowa()"]');
    
    if (rightSideContent.style.display === 'none' || rightSideContent.style.display === '' || rightSideContent.style.visibility === 'hidden') {
        rightSideContent.style.display = 'block';
        rightSideContent.style.visibility = 'visible';
        rightSideHeader.classList.remove('collapsed');
        rightSideHeader.classList.add('expanded');
        
        // Make only game insights container float (desktop only)
        if (window.innerWidth > 768) {
            makeSingleContainerFloatIowa('rightsidehere_iowa');
            // Match heights after showing content
            setTimeout(function() {
                matchContainerHeightsIowa();
            }, 100);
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
        rightSideHeader.classList.remove('expanded');
        rightSideHeader.classList.add('collapsed');
        
        // Reset heights when hiding (desktop only)
        if (window.innerWidth > 768) {
            setTimeout(function() {
                matchContainerHeightsIowa();
            }, 100);
        }
    }
}

// Function to make a single container float below its header (desktop only)
function makeSingleContainerFloatIowa(containerId) {
    // Only apply floating on desktop (width > 768px)
    if (window.innerWidth <= 768) {
        return;
    }
    
    const container = document.getElementById(containerId);
    
    if (container) {
        let header;
        if (containerId === 'weather-content-iowa') {
            header = document.querySelector('[onclick="toggleWeatherContentIowa()"]');
        } else if (containerId === 'rightsidehere_iowa') {
            header = document.querySelector('[onclick="toggleRightSideContentIowa()"]');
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
            
            // Remove scrollbars for weather container
            if (containerId === 'weather-content-iowa') {
                container.style.overflowY = 'hidden';
                container.style.overflowX = 'hidden';
            } else {
                container.style.overflowY = 'auto';
            }
            
            // Set height on professional-weather-card to match game insights container
            if (containerId === 'weather-content-iowa') {
                const gameInsightsContainer = document.getElementById('rightsidehere_iowa');
                const weatherCard = container.querySelector('.professional-weather-card');
                
                if (weatherCard && gameInsightsContainer && gameInsightsContainer.style.display !== 'none') {
                    // Match the height of the game insights container
                    const gameInsightsHeight = gameInsightsContainer.offsetHeight;
                    weatherCard.style.height = gameInsightsHeight + 'px';
                    weatherCard.style.minHeight = gameInsightsHeight + 'px';
                } else if (weatherCard) {
                    // Default height if game insights is not visible
                    weatherCard.style.height = '400px';
                    weatherCard.style.minHeight = '400px';
                }
            }
        }
    }
}

// Function to make containers float below headers (for initial setup - desktop only)
function makeContainersFloatIowa() {
    // Only apply floating on desktop (width > 768px)
    if (window.innerWidth <= 768) {
        return;
    }
    
    const weatherContent = document.getElementById('weather-content-iowa');
    const rightSideContent = document.getElementById('rightsidehere_iowa');
    
    if (weatherContent) {
        const weatherHeader = document.querySelector('[onclick="toggleWeatherContentIowa()"]');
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
        const rightSideHeader = document.querySelector('[onclick="toggleRightSideContentIowa()"]');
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

// Synopsis modal function
function showSynopsisModal(id, title, modalId, contentId) {
    const button = event.target.closest('button');
    const synopsis = button.getAttribute('data-synopsis');
    const rating = button.getAttribute('data-rating');
    const teamLogo = button.getAttribute('data-team-logo');
    const result = button.getAttribute('data-result');
    const imageDisplay = button.getAttribute('data-image-display');
    
    const modal = document.getElementById(modalId);
    const content = document.getElementById(contentId);
    const modalTitle = document.getElementById(modalId.replace('Modal', 'ModalLabel'));
    
    modalTitle.textContent = title;
    
    content.innerHTML = `
        <div class="synopsis-full-content">
            <div class="d-flex align-items-center mb-3">
                <span class="badge bg-warning me-2">${id}</span>
                <i class="fas fa-star text-warning me-2"></i>
                <img src="${teamLogo}" alt="Team Logo" style="width: 20px; height: 20px; margin-right: 8px;">
                <h6 class="mb-0">${title}</h6>
            </div>
            <div class="synopsis-text">
                ${synopsis}
            </div>
            ${imageDisplay ? `<div class="mt-3"><img src="${imageDisplay}" alt="Analysis Image" class="img-fluid rounded"></div>` : ''}
        </div>
    `;
    
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
}

function toggleColumnsIowa(selectedColumn) {
    const groups = ['g1', 'g2', 'g3'];
    const selected = selectedColumn;
    
    groups.forEach(group => {
        const isActive = group === selected;
        // Toggle data elements (flex/none)
        for (let i = 1; i <= 3; i++) {
            const dataEl = document.getElementById(`iowa-${group}-data${i > 1 ? '-' + i : ''}`);
            if (dataEl) dataEl.style.display = isActive ? 'flex' : 'none';
        }
        // Toggle description elements (block/none)
        for (let i = 1; i <= 3; i++) {
            const descEl = document.getElementById(`iowa-${group}-description-${i}`);
            if (descEl) {
                descEl.style.display = isActive ? 'block' : 'none';
            }
        }
        // Toggle bracket lines - show only for active group (scoped to IOWA section only)
        const iowaDesc = document.getElementById('iowa-g1-description-1');
        let iowaContainer = iowaDesc;
        while (iowaContainer && (!iowaContainer.className || !iowaContainer.className.includes('tendencies') || !iowaContainer.className.includes('wrapper'))) {
            iowaContainer = iowaContainer.parentElement;
        }
        if (iowaContainer) {
            const bracketLines = iowaContainer.querySelectorAll(`.tendency-bracket-line[data-group="${group}"]`);
            bracketLines.forEach(bracketLine => {
                if (isActive) {
                    bracketLine.classList.add('active');
                } else {
                    bracketLine.classList.remove('active');
                }
            });
            // Toggle text without brackets - show only for active group (scoped to IOWA section only)
            const textNoBrackets = iowaContainer.querySelectorAll(`.tendency-text-no-bracket[data-group="${group}"]`);
            textNoBrackets.forEach(textEl => {
                textEl.style.display = isActive ? 'block' : 'none';
            });
        }
    });
}
document.addEventListener('DOMContentLoaded', function() { 
    // Only call toggleColumnsIowa if user is logged in and elements exist
    @auth
    toggleColumnsIowa('{{ $defaultGtendy }}');
    @endauth
});
</script>
