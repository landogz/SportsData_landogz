@if(!auth()->check())
<style>
/* Single overlay for entire RVNG column */
.dark-red-light-brown-table-georgiatech {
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

.dark-red-light-brown-table-georgiatech.loaded .rvng-overlay {
    opacity: 1;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for page to fully load
    window.addEventListener('load', function() {
        // Get the table with id georgiatechtable
        const table = document.querySelector('#georgiatechtable');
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
                const containerRect = document.querySelector('.dark-red-light-brown-table-georgiatech').getBoundingClientRect();
                
                // Calculate position and size
                overlay.style.left = (firstRect.left - containerRect.left) + 'px';
                overlay.style.top = (firstRect.top - containerRect.top) + 'px';
                overlay.style.width = firstRect.width + 'px';
                overlay.style.height = (lastRect.bottom - firstRect.top) + 'px';
                
                // Add to container
                document.querySelector('.dark-red-light-brown-table-georgiatech').appendChild(overlay);
                
                // Show overlay after positioning
                setTimeout(function() {
                    document.querySelector('.dark-red-light-brown-table-georgiatech').classList.add('loaded');
                }, 100);
            }
        }
    });
});
</script>
@endif

<style> .border-dark-red-light-brown-outline-header-georgiatech {
        display: flex;
        justify-content: space-between;
        border: 1px solid #B3A369;
        border-radius: 15px;
        padding: 0px 8px;
        text-align: center;
    }

    .border-dark-red-light-brown-outline-header-georgiatech h6 { 
        font-size: 10px;
        color: #B3A369;
        font-weight: 800;
    }

    .border-dark-red-light-brown-outline-header-georgiatech small { 
        /* font-size: 80% !important; */
        color: #B3A369;
    }

    .dark-red-light-brown-table-georgiatech th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .dark-red-light-brown-table-georgiatech table { 
    margin: 20px auto;
        border: 2px solid #B3A369;
    }
    .dark-red-light-brown-table-georgiatech thead tr { 
        background-color: #B3A369;
        border-bottom: 1px solid #000;
        color: white;
    }

    .dark-red-light-brown-table-georgiatech table tbody tr .first-column {
        font-size:9px;
        padding: 3px;
        background-color: #003057;
        border-bottom: 1px solid #000000;
        color: white;
    }

    .dark-red-light-brown-table-georgiatech table tbody tr {
        border-bottom: 1px solid #000000;
    }

    .dark-red-light-brown-table-georgiatech table tbody tr td {
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 5px !important;
    }

    .border-dark-red-light-brown-solid-header-georgiatech { 
        background-color: #003057;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .dark-red-light-brown-solid-table h6{
        text-align: center;
        font-size: 10px;
        /* font-weight: 700; */
    }

    .tendencies-dark-red-light-brown-wrapper-georgiatech {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-dark-red-light-brown-wrapper-georgiatech .outline-tendencies {
        background-color: transparent;
        border: 2px solid #B3A369;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-dark-red-light-brown-wrapper-georgiatech .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #B3A369;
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

    .border-dark-red-light-brown-solid-header-georgiatech-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-dark-red-light-brown-solid-header-georgiatech-between div {
        padding-inline: 5px;
    } 


    .border-dark-red-light-brown-solid-header-georgiatech-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-dark-red-light-brown-solid-header-georgiatech-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: #B3A369;
    }

    .team_name{
        font-size:13px !important;
    }
    .team_rank{
        font-size:12px !important;
    }
    .border-dark-red-light-brown-solid-header-georgiatech-between-white-inside h6 {
    color: white !important;
}
</style>

<!--dark-red-light-brown TABLE OUTLINE COLOR-->
<div class="dark-red-light-brown-table-georgiatech">
    <div class="border-dark-red-light-brown-outline-header-georgiatech">
        <div>
            <h6>RUSH: 241</h6>
            <h6>OYPR: 5.9</h6>
            <h6>PASS: 195</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">GEORGIA TECH BEES</h6>
            <small class="team_rank">2025 Wins 7.5  •  ACC  •  Rank #30</small>
        </div>

        <div>
            <h6>RUSH: 180</h6>
            <h6>DYPR: 4.9</h6>
            <h6>PASS: 185</h6>
        </div>
    </div>

    <table class="table_ou" id="georgiatechtable">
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
                <td class="first-column">@ Colorado</td>
                <td class="categories-border-right">08/29</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;">W</td>
                <td>27-20</td>
                <td style="text-align: center;">&nbsp;&nbsp;-3'</td>
                <td class="categories-border-right">RFW</td>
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
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">50</span>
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
              <td class="first-column">ZGARDNER-WEBB</td>
              <td class="categories-border-right">09/06</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>59-12</td>
              <td style="text-align: center;">&nbsp;&nbsp;</td>
              <td class="categories-border-right"></td>
              @else
              <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td style="text-align: center;">&nbsp;&nbsp;</td>
              <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;"></span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;"></span>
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
              <td class="first-column">CLEMSON •</td>
              <td class="categories-border-right">09/13</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>24-21</td>
              <td style="text-align: center;">&nbsp;&nbsp;&nbsp;3</td>
              <td class="categories-border-right">HDW</td>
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
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">50'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;">Und</span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Y9</td>
          </tr>
   
   <tr>
              <td class="first-column">TEMPLE</td>
              <td class="categories-border-right">09/20</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>45-24</td>
              <td style="text-align: center;">&nbsp;&nbsp;-24'</td>
              <td class="categories-border-right">HFL</td>
              @else
              <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td style="text-align: center;">&nbsp;&nbsp;-24'</td>
              <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">53</span>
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
              <td class="first-column">@ W Forest •</td>
              <td class="categories-border-right">09/27</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>30-29</td>
              <td style="text-align: center;">&nbsp;&nbsp;-13</td>
              <td class="categories-border-right">RFL</td>
              @else
              <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              <td style="text-align: center;">&nbsp;&nbsp;-13</td>
              <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                  <span style="font-size: 14px;">🔒</span>
              </td>
              @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">53</span>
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
              <td class="first-column">IDLE</td>
              <td class="categories-border-right">10/04</td>
              <td colspan="2" style="color: black !important;"></td>
              <td colspan="3" style="color: black !important;"></td>
              <td class="first-column" style="text-align: center !important;"></td>
          </tr>
   
   <tr>
              <td class="first-column">VIRGINIA TECH •</td>
              <td class="categories-border-right">10/11</td>
              @auth
              <td class="categories-border-right" style="text-align: center !important;">W</td>
              <td>35-20</td>
              <td style="text-align: center;">&nbsp;&nbsp;-14</td>
              <td class="categories-border-right">HFW</td>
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
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">55'</span>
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
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">10/11</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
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

   
        <tr style="background-color: #B3A369;color:white;">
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
                <td class="first-column">@ Duke •</td>
                <td class="categories-border-right">10/18</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N4</td>
            </tr>
     <tr>
                <td class="first-column">SYRACUSE •</td>
                <td class="categories-border-right">10/25</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y1</td>
            </tr>
     <tr>
                <td class="first-column">@ Nc State •</td>
                <td class="categories-border-right">11/01</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">N1</td>
            </tr>
     <tr>
                <td class="first-column">IDLE</td>
                <td class="categories-border-right">11/08</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
     <tr>
                <td class="first-column">@ Boston Coll •</td>
                <td class="categories-border-right">11/15</td>
                <td colspan="2" style="color: black !important;">1-5 Game 10</td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y3</td>
            </tr>
     <tr>
                <td class="first-column">PITTSBURGH •</td>
                <td class="categories-border-right">11/22</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Z</td>
            </tr>
     <tr>
                <td class="first-column">GEORGIA</td>
                <td class="categories-border-right">11/28</td>
                <td colspan="2" style="color: black !important;"></td>
                <td colspan="3" style="color: black !important;"></td>
                <td class="first-column" style="text-align: center !important;">Y7</td>
            </tr> -->
    

        </tbody>
    </table>

    <div class="tendencies-dark-red-light-brown-wrapper-georgiatech"  style="margin-top:10px;">
        <div class="outline-tendencies w-100" style="margin-bottom: 0px !important;">
            <h6 style="text-align:center;">BEES ATS RESULTS vs ALL FOES SINCE 2022</h6>
        </div>
    </div>
    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
    <div class="col-sm-4" style="width:33.3%;">
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Home</h6>
                @auth
                <h6>9-9</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                @auth
                <h6>3-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                @auth
                <h6>6-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                @auth
                <h6>3-0</h6>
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
                <h6>13-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Fav</h6>
                @auth
                <h6>2-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                @auth
                <h6>11-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                @auth
                <h6>9-3</h6>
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
                <h6>9-13</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
            <h6 style="margin-top:0px;">Off Loss</h6>
                @auth
                <h6>10-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Win</h6>
                @auth
                <h6>13-8</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                @auth
                <h6>5-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
        </div> 
   </div>
</div>

<!--### dark-red-light-brown TABLE SOLID COLOR-->
<div class="dark-red-light-brown-solid-table">
    <div class="border-dark-red-light-brown-solid-header-georgiatech" >
        <h6 class="fourteen-px">BEES Q3 • ATS RESULTS GAMES 7-9 • 2022</h6>
        <h6 class="fourteen-px">HOME: 1-3 • AWAY: 3-2 • FAVS: 1-2 • DOGS: 3-3</h6>
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper-georgiatech" style="    padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/georgiatech.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center;    margin-bottom: 5px;">
                    <h6>BEES Q3 TENDENCIES</h6>
                </div>

                <!-- G1 Tendencies Data -->
                <div id="georgiatechendencies-g1-data">
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                        <!-- <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">2-10 off DD Su Win & $ATS Loss</h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">4-10 ( 0-6 Won ) aft 1st Conf Gm</h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">24-44 vs Foe off Home Game</h6>
                        </div> -->
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">Allow 23+ 13-25 | 20-4 if 22-
                            </h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">1-8 Ø Fav & scor'd 35 > pts
                            </h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">14-4 Ø Avenge vs 500+ Ø Win
                            </h6>
                        </div>
                </div>

                <!-- G2 Tendencies Data -->
                <div id="georgiatechendencies-g2-data" style="display: none;">
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;"></h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;"></h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;"></h6>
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
                    <div id="georgiatech-g1-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex georgiatech-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsgeorgiatech('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                        </div>
                   
                        
                        <!-- Data Rows for G1 -->
                        <!-- <div id="georgiatech-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgiatech-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgiatech-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/money.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div> -->
                        <div id="georgiatech-g1-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgiatech-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgiatech-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                    
                    <!-- G2 Column -->
                    <div id="georgiatech-g2-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex georgiatech-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsgeorgiatech('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                        </div>
                        
                        
                        <!-- Data Rows for G2 -->
                        <div id="georgiatech-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgiatech-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="georgiatech-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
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

                <!-- G1 and G2 Columns -->
                <div style="display: flex; gap: 20px;">
                    <!-- G1 Column -->
                    <div style="flex: 1;">
                        
                        <!-- Data Rows for G1 -->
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
                </div>
            </div>
            @endauth
        </div>
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper-georgiatech">
        <div class="outline-tendencies w-100">
            <h6 style="font-size: 11.5px;">BEES ATS RESULTS VS ACC FOES SINCE 2022</h6>
        </div>
    </div>

    <div class="tendecies-dark-red-light-brown-wrapper-table-between">
        <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Home</h6>
                @auth
                <h6>7-5</h6>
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
                <h6>2-4</h6>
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
                <h6>5-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H vRvg</h6>
                @auth
                <h6>3-0</h6>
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
                <h6>8-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Fav</h6>
                @auth
                <h6>1-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Dog</h6>
                @auth
                <h6>7-4</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>AwRvg</h6>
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
        <div class="">
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Hm off Away</h6>
                @auth
                <h6>6-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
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
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                @auth
                <h6>6-6</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                @auth
                <h6>6-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-dark-red-light-brown-solid-header-georgiatech" style="background-color:#003057;color:white">
        <h6>BEES vs CFB PLAYOFF TEAMS 2014</h6>
        

        <div class="border-dark-red-light-brown-solid-header-georgiatech-between mt-2" style="color:white !important">
            <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white">
            <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside" >
                    <h6>Home</h6>
                    @auth
                <h6>2-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>H Fav</h6>
                    @auth
                <h6>0-0</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>H Dog</h6>
                    @auth
                <h6>2-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>H vRvg</h6>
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
            <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white">
            <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>Away</h6>
                    @auth
                <h6>2-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>A Fav</h6>
                    @auth
                <h6>0-0</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>A Dog</h6>
                    @auth
                <h6>2-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>AwRvg</h6>
                    @auth
                <h6>2-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
            </div>
            <div class="vr-custom-for-table"></div>
            <div class="">
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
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
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6> Off Loss</h6>
                    @auth
                <h6>1-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
                </div>
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>vs Conf</h6>
                    @auth
                @auth
                <h6>2-4</h6>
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
                <div class="border-dark-red-light-brown-solid-header-georgiatech-between-white-inside">
                    <h6>Non Conf </h6>
                    @auth
                @auth
                <h6>2-4</h6>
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
        </div>
    </div>
</div>
<script>
function toggleColumnsgeorgiatech(selectedColumn) {
    const g1Data = document.getElementById('georgiatech-g1-data');
    const g1Data2 = document.getElementById('georgiatech-g1-data-2');
    const g1Data3 = document.getElementById('georgiatech-g1-data-3');
    const g2Data = document.getElementById('georgiatech-g2-data');
    const g2Data2 = document.getElementById('georgiatech-g2-data-2');
    const g2Data3 = document.getElementById('georgiatech-g2-data-3');
    

    // Tendencies data
    const tendenciesG1Data = document.getElementById('georgiatechendencies-g1-data');
    const tendenciesG2Data = document.getElementById('georgiatechendencies-g2-data');
    
    if (selectedColumn === 'g1') {
        // Show G1 data, hide G2 data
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
        // Show G2 data, hide G1 data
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

// Initialize with G2 active by default
document.addEventListener('DOMContentLoaded', function() {
    // Only call toggleColumnsgeorgiatech if user is logged in and elements exist
    @auth
    const g1Data = document.getElementById('georgiatech-g1-data');
    if (g1Data) {
        toggleColumnsgeorgiatech('g1');
    }
    @endauth
});
</script>


