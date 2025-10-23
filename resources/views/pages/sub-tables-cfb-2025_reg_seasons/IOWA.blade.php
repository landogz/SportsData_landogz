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
            <h6>RUSH: 159</h6>
            <h6>OYPR: 4.3</h6>
            <h6>PASS: 161</h6>
        </div>

        <div class="title_align">
            <h6 class="team_name">IOWA HAWKEYES</h6>
            <small class="team_rank">2025 Wins 8.5  •  BIG 10  •  Rank #19</small>
        </div>

        <div>
            <h6>RUSH: 86</h6>
            <h6>DYPR: 2.7</h6>
            <h6>PASS: 174</h6>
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
                <td class="first-column" style="text-align: center !important;"></td>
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
            
     <tr>
                <td class="first-column">PENN ST •</td>
                <td class="categories-border-right">10/18</td>
                @auth
                <td class="categories-border-right" style="text-align: center !important;"></td>
                <td></td>
                <td style="text-align: center;">&nbsp;&nbsp;-3</td>
                <td class="categories-border-right"></td>
                @else
                <td class="categories-border-right locked-table-cell" style="text-align: center !important; color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                <td style="text-align: center;">&nbsp;&nbsp;-3</td>    
                <td class="categories-border-right locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                @auth
                <td>
                    <div style="display: flex; align-items: baseline;">
                        <span style="width: 15px;text-align: left;flex-shrink: 0;">39'</span>
                        <span style="flex-grow: 1; text-align: left; padding-left: 5px;"></span>
                    </div>
                </td>
                @else
                <td class="locked-table-cell" style="text-align: center !important;color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 14px;">🔒</span>
                </td>
                @endauth
                <td class="first-column" style="text-align: center !important;">Y1</td>
            </tr>
        <tr style="background-color: #030919;color:white;">
                <td class="first-column">SITE/ FOE </td>
                <td style="color: white !important;">DATE</td>

                <td colspan="2" style="color: white !important;">ATS SERIES</td>                
                <td colspan="3" style="color: white !important;">GAME NO. MRT</td>
                <td class="first-column" style="text-align: center !important;"></td>
            </tr>
      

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
            </tr>
        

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
                <h6>11-13</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Fav</h6>
                @auth
                <h6>9-11</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H Dog</h6>
                @auth
                <h6>2-2</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">H vRvg</h6>
                @auth
                <h6>7-6</h6>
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
                <h6>12-5</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;"> A Fav</h6>
                @auth
                <h6>8-4</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">A Dog</h6>
                @auth
                <h6>4-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>   
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">AwRvg</h6>
                @auth
                <h6>10-4</h6>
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
                <h6>18-14</h6>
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
                <h6>4-2</h6>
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
                <h6>15-9</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
            <div class="tendecies-score-data-flex">
                <h6 style="margin-top:0px;">Foe off Loss</h6>
                @auth
                <h6>7-7</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div> 
        </div> 
   </div>

   
@php
    $hasInjuries = isset($injuries) && $injuries && count($injuries['injured_players']) > 0;
    $hasMargins = isset($margins) && $margins && count($margins) > 0;
    $hasData = $hasInjuries || $hasMargins;
@endphp

<!-- Always visible headers -->
@if($hasData)
<div style="margin: 20px 0;">
    <!-- Left Header - Weather -->
    <div class="sports-data-header table-contents-header collapsed" onclick="toggleWeatherContentIowa()" style="padding: 20px 0px;background-image: url(/img/division.png); margin-bottom: 10px;">
        <h2 style="padding-top: 0px; font-size: 19px;">Weather</h2>
        <div class="collapse-arrow" style="width: 25px;height: 25px;top: 51%;"></div>
    </div>
</div>
@endif

<!-- Weather Content -->
@if($hasData)
<div id="weather-content-iowa" class="collapsible-content" style="display: none;">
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
@endif

</div>

<!--### dark-red-light-brown TABLE SOLID COLOR-->
<div class="dark-red-light-brown-solid-table">
    <div class="border-dark-red-light-brown-solid-header-iowa">
        <h6 class="fourteen-px">HAWKEYES Q3 • ATS RESULTS Games 7-9 • 2022</h6>
        <h6 class="fourteen-px">HOME: 3-1 • AWAY: 2-3 • FAVS: 3-3 • DOGS: 2-1</h6>
    </div>

    <div class="tendencies-dark-red-light-brown-wrapper-iowa" style="padding: 10px 0px !important;">
        <div>
            <img src="{{ asset('img/CFB_Helmets/iowa.png') }}" width="175" height="175" class="img-fluid" alt="">
        </div>
        <div class="outline-tendencies-wrapper" style="display: flex; gap: 20px;">
            <div style="flex: 0.7;">
                <div class="outline-tendencies" style="height: 40px; display: flex; align-items: center; justify-content: center; margin-bottom: 5px;">
                    <h6>HAWKEYES Q3 TENDENCIES</h6>
                </div>

                <!-- G1 Tendencies Data -->
                <div id="iowa-tendencies-g1-data">
                <div class="tendecies-score-data-flex" style="justify-content: center; background-color: white; border: 0px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 17px; cursor: pointer; transition: all 0.3s ease;">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">‎ </h6>
                        </div>
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">10-2 w Rvng vs F Ø $ATS L -3+
                            </h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">4-13 aft scor'd 36+ pts
                            </h6>
                        </div>
                        
                        <div class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6 style="height:21px;">2-9 oU vs Foe off Hm Fav $Loss
                            </h6>
                        </div>
                </div>

                <!-- G2 Tendencies Data -->
                <div id="iowa-tendencies-g2-data" style="display: none;">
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
                    <div id="iowa-g1-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex iowa-g1-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsIowa('g1')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G1</h6>
                        </div>
                   
                        
                        <!-- Data Rows for G1 -->
                        <div id="iowa-g1-data" class="tendecies-score-data-flex" style="justify-content: center;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="iowa-g1-data-2" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="iowa-g1-data-3" class="tendecies-score-data-flex" style="justify-content: center;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                    </div>
                    
                    <!-- G2 Column -->
                    <div id="iowa-g2-column" style="flex: 1;">
                        <div class="tendecies-score-data-flex iowa-g2-header" style="justify-content: center; background-color: #f0f0f0; border: 1px solid #ccc; padding: 4px 8px; border-radius: 4px; margin-bottom: 10px; cursor: pointer; transition: all 0.3s ease;" onclick="toggleColumnsIowa('g2')">
                            <h6 style="margin: 0; font-weight: bold; color: #333; font-size: 11px;">G2</h6>
                        </div>
                        
                        
                        <!-- Data Rows for G2 -->
                        <div id="iowa-g2-data" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
                        <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="iowa-g2-data-2" class="tendecies-score-data-flex" style="justify-content: center;padding: 5px 0px; display: none;">
                            <h6><img alt="image" src="img/adds/noimage.png" class="nba-image1 image-right" style="width:20px"></h6>
                        </div>
                        
                        <div id="iowa-g2-data-3" class="tendecies-score-data-flex" style="justify-content: center; display: none;">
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
                <h6>8-5</h6>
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
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H Dog</h6>
                @auth
                <h6>1-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>H vRvg</h6>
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
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>A Dog</h6>
                @auth
                <h6>5-4</h6>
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
                <h6>4-2</h6>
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
                <h6>8-3</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Home</h6>
                @auth
                <h6>2-10</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>Aw off Home</h6>
                @auth
                <h6>10-1</h6>
                @else
                <h6 class="locked-table-cell" style="color: #6c757d; cursor: pointer; transition: background-color 0.3s ease;" onclick="window.location.href='{{ route('login') }}?redirect={{ urlencode(request()->url()) }}'">
                    <span style="font-size: 12px;">🔒</span>
                </h6>
                @endauth
            </div>
            <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                <h6>2nd BB Away</h6>
                @auth
                <h6>3-4</h6>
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
                    <h6>10-13</h6>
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
                <h6>9-11</h6>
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
                    <h6>16-14</h6>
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
                    <h6>13-9</h6>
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
    
@if($hasData)
<div style="margin: 30px 0 26px;">
    
    <!-- Right Header - Additional Data -->
    <div class="sports-data-header table-contents-header collapsed" onclick="toggleRightSideContentIowa()" style="padding: 20px 0px;background-image: url(/img/division.png);">
        <h2 style="padding-top: 0px; font-size: 19px;">Game Insights</h2>
        <div class="collapse-arrow" style="width: 25px;height: 25px;top: 51%;"></div>
    </div>
</div>
@endif
@if($hasData)
<div id="rightsidehere_iowa" style="display: block;">
    <div class="professional-weather-card">
        <div class="weather-card-header">
            <h5 class="text-dark mb-2 text-center" style="font-weight: 600; font-size: 1.1rem;">
                <i class="fas fa-hospital-user me-2"></i> Injuries - Iowa
            </h5>
        </div>
        <div class="text-center">
            <p class="text-muted mb-0" style="font-size: 0.9rem;">No current injury reports.</p>
        </div>
    </div>
    <div class="professional-weather-card">
        <div class="weather-card-header">
            <div class="text-center">
                <div class="margins-list" style="max-height: 150px; overflow-y: auto;">
                    <div class="margin-line">
                        <div class="margin-rating">
                            <span class="rating-number">1</span>
                            <div class="stars">
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        
                        <img src="img/nfllogo/IOW.png" alt="Team Logo" class="team-logo">
                        
                        <div class="margin-title">
                            Hawkeyes by 16
                        </div>
                        
                        <div class="result-badge result-">
                            <img src="/img/adds/null.png" alt="">
                        </div>
                    </div>
                </div>
            </div>

            <div class="margin-synopsis">
                <p>A solid stunning all around win for Minnesota taking down the visting Cornhuskers of Nebraska at home 24-6 last Saturday.&nbsp;&nbsp;The Gophers dug deep the last two weeks defeating Top 25 ranked Purdue and Nebbie to earn BB Ws.&nbsp;&nbsp;The luster wears thin knowing the Sky High boys visting from up north are 2-8 $ATS in the series playing off BB Su Wins facing Iowa.&nbsp;&nbsp;They have also dug some deep holes coming off an Avenging DD Su Win burying themselves in all 8 tries ( going 0-8 $ATS ).&nbsp;&nbsp;&nbsp;We know fools Gold when we see it and this team is already 0-2 $ATS Away this seaon and 1-6 $ATS L7 in the series - add to the mix 1-8 in the Q3 portion of their seasons facing foes off BB Su wins reveals more struggles for Minnesota on the road in Iowa City on Saturday.</p>
                <button class="btn btn-outline-primary btn-sm continue-reading-btn" onclick="showSynopsisModal(9, 'Hawkeyes by 16', 'synopsisModal', 'synopsisContent')" data-synopsis="&lt;p&gt;A solid stunning all around win for Minnesota taking down the visting Cornhuskers of Nebraska at home 24-6 last Saturday.&amp;nbsp;&amp;nbsp;The Gophers dug deep the last two weeks defeating Top 25 ranked Purdue and Nebbie to earn BB Ws.&amp;nbsp;&amp;nbsp;The luster wears thin knowing the Sky High boys visting from up north are 2-8 $ATS in the series playing off BB Su Wins facing Iowa.&amp;nbsp;&amp;nbsp;They have also dug some deep holes coming off an Avenging DD Su Win burying themselves in all 8 tries ( going 0-8 $ATS ).&amp;nbsp;&amp;nbsp;&amp;nbsp;We know fools Gold when we see it and this team is already 0-2 $ATS Away this seaon and 1-6 $ATS L7 in the series - add to the mix 1-8 in the Q3 portion of their seasons facing foes off BB Su wins reveals more struggles for Minnesota on the road in Iowa City on Saturday.&lt;/p&gt;

&lt;p&gt;Eagle Eyes escaped the fury of the visting Nittany Liions last Saturday noting Interim HC Terry Smith comments after the game - &amp;ldquo;I think we gave everything we had,&amp;rdquo; Smith said. &amp;ldquo;There was no one that didn&amp;rsquo;t give great effort. We just have to execute.&amp;rdquo; Iowa HC tipping his hat with &amp;ldquo;That&amp;#39;s a talented team,&amp;rdquo; Ferentz said. &amp;ldquo;They came in ready to go.&amp;rdquo;&amp;nbsp;&amp;nbsp;Kudos to Iowa for not folding down the stretch, which fuels their momentum heading into Saturdays showdown.&amp;nbsp;&amp;nbsp;We note Iowa is 2-10 in 2nd of BB Home games vs Big10 foes both of those 2 wins came in the role of foes off an Under result last game ( like Minnesota ).&amp;nbsp;&amp;nbsp;Iowa is a tasy treat and ripens coming off an $ATS Loss and Su Win posting a 10-1 mark in the q3 portion of their seasons.&amp;nbsp;&amp;nbsp;Hawkeyes are 3-1 $ATS at home in Games 7-9 the past 3 years and we watch them grow into a playoff contender with a Big Win at home vs an overrated Minnesota phony Golden Gophers.&lt;/p&gt;" data-rating="1" data-team-logo="img/nfllogo/IOW.png" data-result="" data-image-display="null.png" style="
                    margin-top: 8px;
                    font-size: 0.8rem;
                    padding: 4px 12px;
                    border-radius: 20px;
                    font-weight: 500;
                    transition: all 0.2s ease;
                    border: 1px solid #007bff;
                    background: transparent;
                    color: #007bff;
                " onmouseover="this.style.background='#007bff'; this.style.color='white'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 2px 8px rgba(0,123,255,0.3)';" onmouseout="this.style.background='transparent'; this.style.color='#007bff'; this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    <i class="fas fa-arrow-right me-1"></i>Continue Reading
                </button>
            </div>
        </div>
    </div>
</div>
@endif
</div>


<!-- Synopsis Modal -->
<div class="modal fade" id="synopsisModal" tabindex="-1" aria-labelledby="synopsisModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="synopsisModalLabel">Full Synopsis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="synopsisContent">
                <!-- Content will be populated by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function toggleColumnsIowa(selectedColumn) {
    const g1Data = document.getElementById('iowa-g1-data');
    const g1Data2 = document.getElementById('iowa-g1-data-2');
    const g1Data3 = document.getElementById('iowa-g1-data-3');
    const g2Data = document.getElementById('iowa-g2-data');
    const g2Data2 = document.getElementById('iowa-g2-data-2');
    const g2Data3 = document.getElementById('iowa-g2-data-3');


    // Tendencies data
    const tendenciesG1Data = document.getElementById('iowa-tendencies-g1-data');
    const tendenciesG2Data = document.getElementById('iowa-tendencies-g2-data');
    
    if (selectedColumn === 'g1') {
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

// Iowa-specific weather and content toggle functions
function toggleWeatherContentIowa() {
    const weatherContent = document.getElementById('weather-content-iowa');
    const weatherHeader = document.querySelector('[onclick="toggleWeatherContentIowa()"]');
    
    if (weatherContent.style.display === 'none') {
        weatherContent.style.display = 'block';
        weatherHeader.classList.remove('collapsed');
        weatherHeader.classList.add('expanded');
    } else {
        weatherContent.style.display = 'none';
        weatherHeader.classList.remove('expanded');
        weatherHeader.classList.add('collapsed');
    }
}

function toggleRightSideContentIowa() {
    const rightSideContent = document.getElementById('rightsidehere_iowa');
    const rightSideHeader = document.querySelector('[onclick="toggleRightSideContentIowa()"]');
    
    if (rightSideContent.style.display === 'none') {
        rightSideContent.style.display = 'block';
        rightSideHeader.classList.remove('collapsed');
        rightSideHeader.classList.add('expanded');
    } else {
        rightSideContent.style.display = 'none';
        rightSideHeader.classList.remove('expanded');
        rightSideHeader.classList.add('collapsed');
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

// Weather loading function
function loadTeamWeather(teamId, teamName, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    // Simulate weather data loading
    setTimeout(() => {
        container.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <div class="professional-weather-card">
                        <div class="card-header d-flex align-items-center">
                            <i class="fas fa-cloud-sun me-2" style="color: #17a2b8;"></i>
                            <h5 class="mb-0">${teamName} Forecast</h5>
                        </div>
                        <div class="card-body">
                            <div class="weather-info">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-cloud me-2"></i>
                                    <span class="temperature">72°F</span>
                                </div>
                                <p class="weather-desc mb-2">Partly Cloudy</p>
                                <div class="weather-details">
                                    <div class="weather-detail-item">
                                        <span class="label">RAIN CHANCE</span>
                                        <span class="value">0%</span>
                                    </div>
                                    <div class="weather-detail-item">
                                        <span class="label">WIND SPEED</span>
                                        <span class="value">5 mph</span>
                                    </div>
                                </div>
                                <div class="location-info mt-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    <span>Iowa City, IA</span>
                                </div>
                                <p class="weather-note mt-2">Partly cloudy, with a low around 51. East wind around 5 mph.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="professional-weather-card">
                        <div class="card-header d-flex align-items-center">
                            <i class="fas fa-moon me-2" style="color: #6c757d;"></i>
                            <h5 class="mb-0">Opponent Forecast</h5>
                        </div>
                        <div class="card-body">
                            <div class="weather-info">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-moon me-2"></i>
                                    <span class="temperature">55°F</span>
                                </div>
                                <p class="weather-desc mb-2">Clear</p>
                                <div class="weather-details">
                                    <div class="weather-detail-item">
                                        <span class="label">RAIN CHANCE</span>
                                        <span class="value">0%</span>
                                    </div>
                                    <div class="weather-detail-item">
                                        <span class="label">WIND SPEED</span>
                                        <span class="value">2 mph</span>
                                    </div>
                                </div>
                                <div class="location-info mt-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    <span>Opponent City</span>
                                </div>
                                <p class="weather-note mt-2">Mostly clear, with a low around 37. North wind around 3 mph.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }, 1000);
}

document.addEventListener('DOMContentLoaded', function() { 
    toggleColumnsIowa('g1');
    loadTeamWeather(99, 'Iowa', 'weather-container-iowa');
});
</script>
