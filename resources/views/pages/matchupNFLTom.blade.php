@extends('layouts.default')
@section('content')
<link rel="stylesheet" href="{{ asset('css/matchup.css') }}">
<style>
  /* #gamesListView{
display: grid;
grid-template-columns: repeat(2, 50%);
column-gap: 20px;
row-gap: 15px;
margin-top: 30px;
} */
.radio-group {
    display: flex;
    align-items: right;
    gap: 3px; /* Adjust spacing between radio button and text */
}

input[type="radio"] {
    display: none; /* Hides the default radio button */
}
.filter-container {
    display: flex;
    align-items: center;
    gap: 10px; /* Adjust spacing between groups */
}
.custom-radio {
    width: 20px;
    height: 20px;
    border: 2px solid #007bff;
    border-radius: 50%;
    display: inline-block;
    position: relative;
    cursor: pointer;
    gap: 3px;
}

input[type="radio"]:checked + .custom-radio::after {
    content: "";
    width: 12px;
    height: 12px;
    background-color: rgb(226, 80, 8);
    border-radius: 50%;
    position: absolute;
    gap: 3px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%); /* Center the circle */
} 
.series {
        display: none; /* Initially hide the div */
    }
        .border-red { 
            border: 4px solid #680A06;
            border-radius: 0px;
        }

        .btn.card { 
            color: #680A06;
            font-weight: 600;
        }

        .bg-header-custom {
            background-color: #263342 !important;
            padding: 1rem;
        }
        .bg-header-body-custom {
            background-color: #15202B !important;
            padding: 1rem;
            height: 190px !important;
        }

        .black__border{ 
            background-color: #222222;
            text-align: center;
            padding: .5rem;
        }

        .hr-black-border {
            display: block;
            margin-inline: auto !important;
            border-top: 1px solid rgb(255 255 255);
        }
    </style>

<style>
    .matchup-padding {
    padding-top: 43px !important;
}
    .dashed-number { 
        color: #ff6000;
        border: 2px dotted #ff6000;
        font-size: 16px;
        border-radius: 5px;
        height: 30px;
        line-height: 30px;
        text-align: center
    }

    .border-dotted { 
        display: block;
        margin-inline: auto;
    }

    .nbalogo-custom { 
        
    }

    .smaller-text { 
        font-size: 9px;
        font-weight: bold;
    }

    .last-nba-font-size { 
        font-size: 16px;
    }

    .card-rounded { 
        border-radius: 10px !important;
    }

    span.d-block { 
        font-size: 12px !important;
    }

    select.bet-btn.bet-btn-base.text-uppercase.custom-select {
        background-color: #FF5400;
        color: white;
        font-weight: 600;
        height: 50px;
        width: 45% !important;
    }

    .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
        /* background-color: #000000; */
        background-color: #ff6000;
        border: unset;
        border-radius: 50%;
        /* padding: 0.7rem; */
    }

    .custom-control-label::before {
        top: 0.4rem !important;
        left: -1.6rem !important;
        width: 1.6rem !important;
        height: 1.5rem !important;
        border: 4px solid #ff6000;
    }

    .slider {
        border: 4px solid #ff6000;
    }

    .custom-control-label::after {
        top: 0.4rem !important;
        left: -1.6rem !important;
        width: 1.6rem !important;
        height: 1.5rem !important;
    }

    .custom-control-input:checked~.custom-control-label::before {
        border-color: unset !important;
    }

    .custom-control-input:checked~.custom-control-label::before {
        border-color: unset !important;
    }

    .custom-control {
        margin-right: 0.5rem;
    padding-bottom: 2rem;
    }

    .custom-checkbox .custom-control-label::before {
        border-radius: 50% !important;
    }

    .matchup-padding {
        padding-top: 120px;
    }

    .matchup-padding .filter-menu .form-control {
        padding: 0 20px;
        height: 55px;
    }

    .rounded-circle {
        background-color: white !important;
    }

    .bg-header-custom.d-flex.align-items-center.flex-wrap.h-100 {
        justify-content: space-evenly;
    }

    /* .checkbox-round {
    width: 1.3em;
    height: 1.3em;
    background-color: white;
    border-radius: 50%;
    vertical-align: middle;
    border: 1px solid #ddd;
    appearance: none;
    -webkit-appearance: none;
    outline: none;
    cursor: pointer;
    }

    .checkbox-round:checked {
        background-color: gray;
    } */

    @media only screen and (max-width: 400px) { 
        small b { 
            font-size: 11px
        }

        small.d-block { 
            font-size: 10px;
        }

        .last-nba-font-size { 
            font-size: 9px;
        }

        .dashed-number { 
            font-size: 11px;
        }

        .number-below-dashed {
            font-size: 16px;
        }
    }

    @media only screen and (min-width: 401px) and (max-width: 767px) { 
        .last-nba-font-size { 
            font-size: 13px;
        }

        .sports-data-header {
        padding: 1.5rem 0 !important;
}


        .sports-data-header h2 {
            font-size: 20px !important;
        }

        .spor{
            justify-content: center !important;
        }
        .part-icon{
            text-align:center !important;
            margin-bottom: 12px;
        }
        .lines h5{
            font-size: 15px;
        }

        .lines h6{
            font-size: 13px;
        }
        .lines{
            padding: 0px 10px;
        }
        .nbalogo-custom{
            width:50px;
        }
        .sched h5{
            font-size: 18px;
        }
        .btn {
            font-size: 11px;
            padding: 6px 13px;
        }
        .teams h5{
            font-size: 15px;
        }
        .four-boxes{
        margin-top: .5rem!important;
        margin-bottom: .5rem!important;
    }
    .desktop-view{
        display:none;
    }
    .mobile-view{
    display:block !important;
}
    }
    @media only screen and (max-width: 767px) {

        /* #gamesListView{
grid-template-columns: repeat(2, 100%);
} */


        .row.matchup-padding-row {
            display: block !important;
        }

        .row.select-row-padding {
            margin: 0 !important;
        }

        /* .d-flex.justify-content-center.mb-5 {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
        } */
        .sports-data-header {
        padding: 1.5rem 0 !important;
}


        .sports-data-header h2 {
            font-size: 20px !important;
        }

        .spor{
            justify-content: center !important;
        }
        .part-icon{
            text-align:center !important;
            margin-bottom: 12px;
        }
        .lines h5{
            font-size: 15px;
        }

        .lines h6{
            font-size: 13px;
        }
        .lines{
            padding: 0px 10px;
        }
        .nbalogo-custom{
            width:50px;
        }
        .p-3 {
            padding: 10px !important;
        }

        .sched h5{
            font-size: 18px;
        }
        .btn {
            font-size: 11px;
            padding: 6px 13px;
        }
        .teams h5{
            font-size: 15px;
        }
        .four-boxes{
        margin-top: .5rem!important;
        margin-bottom: .5rem!important;
    }
    
    .desktop-view{
        display:none;
    }
    .mobile-view{
    display:block !important;
}
.desktop-view{
    
    display:none !important;
}
      
    }
    .sports-data-header {
    background-image: url(/img/helmets/matchup.png);
    background-position: center;
    background-size: contain;
    background-repeat: no-repeat;
    padding: 3.5rem 0;
}
.sports-data-header h2 {
    color: white;
    text-align: center;
    padding-top: 0px;
    font-size: 40px;
    margin:10px 0px;
}
.four-boxes{
    margin-top: 43px;
    margin-bottom: 15px;
}
.mobile-view{
    display:none;
}

.single-upcoming-match{
    box-shadow: 0 0 8px 6px rgba(0, 0, 0, 0.04);
    padding: 10px;
}
  
.center-box {
    width: 63% !important;
}
h5 {
    font-size: 1.00rem;
}

.container {
    max-width: 1422px !important;
}

@media only screen and (min-width: 320px) and (max-width: 479px) {
    #spor {
         margin-left: 0px !important; 
    }
}
</style>


    <!-- Bootstrap CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
      integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
      crossorigin="anonymous"
    />

    <!-- Custom CSS -->
    <!-- <link rel="stylesheet" href="{{ asset('css/matchup.css') }}" /> -->
   
    <div class="matchup-padding">
        <div class="container">
            <div class="filter-menu">
            <h4 class="title text-center" style="background: white;border: 5px double; border-radius: 5px; padding: 5px 20px;margin: 7px;">
                    <div class="row sport-content-title" style="align-items: center;">
                        
                    <div class="col-xl-3 col-lg-6 d-flex spor" id="spor" style="align-items: left;justify-content: start; ">
                                <span class="sport-content-conter" style="color: black !important;font-size: 15px;">
                                <a href="{{ route('matchup.nfl') }}">TODAY </a> &nbsp; | &nbsp;<a href="{{ route('matchup.nfltom') }}">TOMORROW</a>
                                   </span>
                                </div>
                                
                                <div class="col-xl-6 col-lg-6 d-flex" style="align-items: center;justify-content: center;">
                                   
                                </div>
                                <div class="col-xl-3 col-lg-6 spor " style="text-align: left !important;">
                                   <div class="part-icon d-flex align-items-center justify-content-center" style="gap: 24px;">
                                   <a href="{{ route('matchup.nba') }}">
                                    <img src="https://sportsdata.com/img/logos/nba.png" alt="NBA" height="50"
                                         style="cursor:pointer;">
                                    </a>
                                    <div class="schedule-dropdown" style="position:relative;display:inline-block;">
                                        <div class="todays-schedule-header"
                                             style="background-color: #C9082A; color: white; padding: 10px 32px; border-radius: 22px; text-align: center; font-weight: 600; font-size: 16px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); margin: 0; cursor:pointer;"
                                             onclick="onScheduleButtonClick()">
                                            Schedule
                                        </div>
                                        <div class="schedule-dropdown-content" id="scheduleDropdown" style="display:none; position:absolute; left:50%; transform:translateX(-50%); top:110%; min-width:220px; background:#fff; border:1px solid #eee; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.10); z-index:1000;">
                                            <div class="schedule-list" style="max-height:300px; overflow-y:auto;">
                                                <!-- Games will be added here -->
                                            </div>
                                            <!-- <div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;">
                                                <a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a>
                                            </div> -->
                                        </div>
                                    </div>
                                    
                                    <a href="{{ route('matchup.nfl') }}">
                                    <img src="https://sportsdata.com/img/logos/NFL.png" alt="NFL" height="50" style="cursor:pointer;">
                                    </a>
                                </div>
                             </div>
                 </h4>
                 <div class="sports-data-division-wrapper" id="overtime">
                    <div class="sports-data-header">
                        <h2>NFL MATCHUPS</h2>
                    </div>
                </div>
                <!-- Tab Bar for Mobile View -->
                <div class="game-tabs-bar d-md-none" style="max-width: 400px; margin: 0 auto 18px auto;">
                  <div class="tab-bar d-flex justify-content-center align-items-center" style="border: 2px solid #222; border-radius: 6px; background: #fff; overflow: hidden;">
                    <button class="tab-btn active" style="flex:1; background:none; border:none; font-weight:bold; font-size:1.1em; padding:10px 0; cursor:pointer; color:#222; transition:background 0.2s;">Vitals</button>
                    <span style="font-weight:bold; color:#222;">|</span>
                    <button class="tab-btn" style="flex:1; background:none; border:none; font-weight:bold; font-size:1.1em; padding:10px 0; cursor:pointer; color:#222; transition:background 0.2s;">Site</button>
                    <span style="font-weight:bold; color:#222;">|</span>
                    <button class="tab-btn" style="flex:1; background:none; border:none; font-weight:bold; font-size:1.1em; padding:10px 0; cursor:pointer; color:#222; transition:background 0.2s;">Prev</button>
                  </div>
                  
                <h5 style="text-align:center; font-weight:600; margin: 18px 0 12px 0;">Vitals Game Data</h5>
                </div>
            <div id="gamesListViewNFLTom"></div>
        
            </div>
        </div>
    </div>
        
    @endsection
<script
      src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
      integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
      integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
      integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
      crossorigin="anonymous"
    ></script>
    <script type="module" src="{{ asset('js/matchup/controllers/matchupControllerNFLTom.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get the navbar collapse element
    const navbarCollapse = document.getElementById('navbarSupportedContent');
    
    // Get the navbar toggler button
    const navbarToggler = document.querySelector('.navbar-toggler');
    
    if (navbarToggler && navbarCollapse) {
        // Add click event listener to the toggler
        navbarToggler.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Toggle the collapse
            $(navbarCollapse).collapse('toggle');
            
            // Toggle aria-expanded
            const isExpanded = navbarToggler.getAttribute('aria-expanded') === 'true';
            navbarToggler.setAttribute('aria-expanded', !isExpanded);
        });
        
        // Handle Bootstrap collapse events
        $(navbarCollapse).on('hidden.bs.collapse', function () {
            navbarToggler.setAttribute('aria-expanded', 'false');
        });
        
        $(navbarCollapse).on('shown.bs.collapse', function () {
            navbarToggler.setAttribute('aria-expanded', 'true');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInside = navbarToggler.contains(event.target) || navbarCollapse.contains(event.target);
            
            if (!isClickInside && navbarCollapse.classList.contains('show')) {
                $(navbarCollapse).collapse('hide');
            }
        });
    }
});
</script>

<style>
/* Schedule Dropdown Styles */
.schedule-dropdown {
    position: relative;
    display: inline-block;
}

.schedule-dropdown-btn {
    background-color: #C9082A;
    color: white;
    padding: 10px 32px;
    border-radius: 22px;
    text-align: center;
    font-weight: 600;
    font-size: 16px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

.schedule-dropdown-btn i {
    font-size: 12px;
    transition: transform 0.3s ease;
}

.schedule-dropdown-btn.active i {
    transform: rotate(180deg);
}

.schedule-dropdown-content {
    display: none;
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    background-color: white;
    min-width: 280px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border-radius: 8px;
    z-index: 1000;
    margin-top: 8px;
}

.schedule-dropdown-content.show {
    display: block;
}

.schedule-list {
    max-height: 400px;
    overflow-y: auto;
    padding: 8px 0;
}

.schedule-item {
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: background-color 0.2s;
}

.schedule-item:hover {
    background-color: #f5f5f5;
}

.schedule-item img {
    width: 32px;
    height: 32px;
    object-fit: contain;
}

.team-info {
    flex: 1;
}

.team-info .team-name {
    font-weight: 600;
    font-size: 14px;
    color: #333;
}

.team-info .game-time {
    font-size: 12px;
    color: #666;
}

.schedule-footer {
    padding: 12px 16px;
    border-top: 1px solid #eee;
    text-align: center;
}

.see-all-games {
    color: #C9082A;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: color 0.2s;
}

.see-all-games:hover {
    color: #a00622;
    text-decoration: none;
}

@media (max-width: 767px) {
    .schedule-dropdown-content {
        height: 162px;
        position: fixed;
        top: auto;
        bottom: 0;
        left: 0;
        right: 0;
        transform: none;
        width: 100%;
        border-radius: 12px 12px 0 0;
        margin-top: 0;
        background: #fff !important;   /* <-- Add this line */
        box-shadow: 0 -2px 16px rgba(0,0,0,0.12); /* Optional: subtle shadow for separation */
    }
    
    .schedule-list {
        max-height: 60vh;
    }
}
</style>

<style>
.schedule-spinner {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 18px 0;
}
.schedule-spinner .spinner {
  border: 4px solid #eee;
  border-top: 4px solid #C9082A;
  border-radius: 50%;
  width: 32px;
  height: 32px;
  animation: spin 0.8s linear infinite;
}
@keyframes spin {
  100% { transform: rotate(360deg); }
}
</style>

<script>
function onScheduleButtonClick() {
    // NBA default: sport_id=2, league_id=3 (adjust if needed)
    loadTodayGames(2, 3);
    toggleScheduleDropdown();
}

function toggleScheduleDropdown() {
    const dropdown = document.getElementById('scheduleDropdown');
    dropdown.style.display = (dropdown.style.display === 'block') ? 'none' : 'block';
    // Close dropdown when clicking outside
    document.addEventListener('click', function closeDropdown(e) {
        if (!dropdown.contains(e.target) && !e.target.closest('.todays-schedule-header')) {
            dropdown.style.display = 'none';
            document.removeEventListener('click', closeDropdown);
        }
    });
}

function loadTodayGames(sportId, leagueId) {
    // Show spinner
    document.querySelector('.schedule-list').innerHTML = `
      <div class="schedule-spinner"><div class="spinner"></div></div>
    `;

    // Helper to set the date at the top in short format
    function setScheduleDateShortFromString(dateString) {
        const dropdown = document.getElementById('scheduleDropdown');
        let dateDiv = document.getElementById('schedule-date-today');
        if (!dateDiv) {
            dateDiv = document.createElement('div');
            dateDiv.id = 'schedule-date-today';
            dateDiv.style.textAlign = 'center';
            dateDiv.style.fontWeight = 'bold';
            dateDiv.style.fontSize = '15px';
            dateDiv.style.padding = '8px 0 4px 0';
            dateDiv.style.letterSpacing = '1px';
            dropdown.insertBefore(dateDiv, dropdown.firstChild);
        }
        let d;
        if (dateString && /^\d{4}-\d{2}-\d{2}$/.test(dateString)) {
            // Parse as YYYY-MM-DD for cross-browser compatibility
            const parts = dateString.split('-');
            d = new Date(parts[0], parts[1] - 1, parts[2]);
        } else if (dateString) {
            // Remove ordinal suffixes (st, nd, rd, th) from day
            const cleaned = dateString.replace(/(\d{1,2})(st|nd|rd|th)/, '$1');
            d = new Date(cleaned);
            if (isNaN(d.getTime())) {
                d = new Date();
            }
        } else {
            d = new Date();
        }
        // Format: Mon 06/02
        const weekday = d.toLocaleDateString('en-US', { weekday: 'short' });
        const month = (d.getMonth() + 1).toString().padStart(2, '0');
        const day = d.getDate().toString().padStart(2, '0');
        dateDiv.textContent = `${weekday} ${month}/${day}`;
    }

    fetch(`/fetch-today-games?sport_id=${sportId}&league_id=${leagueId}`)
        .then(response => response.json())
        .then(data => {
            // Use the 'date' field from the response if present
            setScheduleDateShortFromString(data.date);
            if (data.success && data.games.length > 0) {
                const games = data.games.map(g => ({
                    team1Rot: g.away_team.rot,
                    team1Abbr: g.away_team.abbr,
                    team1Name: g.away_team.name,
                    team1Logo: g.away_team.logo,
                    team1Total: g.away_team.total, // or g.away_team.total/ov_un
                    team2Rot: g.home_team.rot,
                    team2Abbr: g.home_team.abbr,
                    team2Name: g.home_team.name,
                    team2Logo: g.home_team.logo,
                    team2Spread: g.home_team.spread, // or g.home_team.spread/game
                }));
                populateScheduleItems(games);
                // Always show See All Games
                document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
            } else {
                // NBA: sportId=2, leagueId=3
                if (sportId == 2 && leagueId == 3) {
                    fetch(`/fetch-next-game?sport_id=${sportId}&league_id=${leagueId}`)
                        .then(response => response.json())
                        .then(nextData => {
                            setScheduleDateShortFromString(nextData.date);
                            if (nextData.success && nextData.games && nextData.games.length > 0) {
                                const games = nextData.games.map(g => ({
                                    team1Rot: g.away_team.rot,
                                    team1Abbr: g.away_team.abbr,
                                    team1Name: g.away_team.name,
                                    team1Logo: g.away_team.logo,
                                    team1Total: g.away_team.total,
                                    team2Rot: g.home_team.rot,
                                    team2Abbr: g.home_team.abbr,
                                    team2Name: g.home_team.name,
                                    team2Logo: g.home_team.logo,
                                    team2Spread: g.home_team.spread,
                                }));
                                populateScheduleItems(games);
                                // Always show See All Games
                                document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
                            } else {
                                document.querySelector('.schedule-list').innerHTML = '<div style="padding:12px;text-align:center;color:#888;">No Games Available</div>';
                                document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
                            }
                        })
                        .catch(() => {
                            setScheduleDateShortFromString();
                            document.querySelector('.schedule-list').innerHTML = '<div style="padding:12px;text-align:center;color:#888;">No Games Available</div>';
                            document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
                        });
                }
                // NFL: sportId=4, leagueId=5
                else if (sportId == 4 && leagueId == 5) {
                    fetch(`/fetch-next-nfl-game?sport_id=${sportId}&league_id=${leagueId}`)
                        .then(response => response.json())
                        .then(nextData => {
                            setScheduleDateShortFromString(nextData.date);
                            if (nextData.success && nextData.games && nextData.games.length > 0) {
                                const games = nextData.games.map(g => ({
                                    team1Rot: g.away_team.rot,
                                    team1Abbr: g.away_team.abbr,
                                    team1Name: g.away_team.name,
                                    team1Logo: g.away_team.logo,
                                    team1Total: g.away_team.total,
                                    team2Rot: g.home_team.rot,
                                    team2Abbr: g.home_team.abbr,
                                    team2Name: g.home_team.name,
                                    team2Logo: g.home_team.logo,
                                    team2Spread: g.home_team.spread,
                                }));
                                populateScheduleItems(games);
                                // Always show See All Games
                                document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
                            } else {
                                document.querySelector('.schedule-list').innerHTML = '<div style="padding:12px;text-align:center;color:#888;">No Games Available</div>';
                                document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
                            }
                        })
                        .catch(() => {
                            setScheduleDateShortFromString();
                            document.querySelector('.schedule-list').innerHTML = '<div style="padding:12px;text-align:center;color:#888;">No Games Available</div>';
                            document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
                        });
                }
                // Default fallback for other sports/leagues
                else {
                    setScheduleDateShortFromString();
                    document.querySelector('.schedule-list').innerHTML = '<div style="padding:12px;text-align:center;color:#888;">No Games Available</div>';
                    document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
                }
            }
        })
        .catch(err => {
            setScheduleDateShortFromString();
            populateScheduleItems([]);
            document.querySelector('.schedule-list').innerHTML = '<div style="padding:12px;text-align:center;color:#888;">Error loading games.</div>';
            document.querySelector('.schedule-list').insertAdjacentHTML('beforeend', '<div class="schedule-footer" style="padding:10px 0; border-top:1px solid #eee; text-align:center;"><a href="#" class="see-all-games" style="color:#C9082A; text-decoration:none; font-weight:600; font-size:14px;">See All Games</a></div>');
        });
}

function populateScheduleItems(games) {
    const scheduleList = document.querySelector('.schedule-list');
    scheduleList.innerHTML = '';
    games.forEach(game => {
        const item = document.createElement('div');
        item.className = 'schedule-item';
        item.style.padding = '8px 0';
        item.style.cursor = 'pointer';
        item.style.display = 'block';
        item.style.borderBottom = '1px solid #eee';
        item.style.backgroundColor = '#fff';

        let cleanTotal = (game.team1Total || '').replace(/^[ouOU]/, '');

        item.innerHTML = `
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:2px 16px;">
                <span style="font-size:13px;width:32px;text-align:left;">${game.team1Rot || ''}</span>
                <img src="${game.team1Logo}" alt="${game.team1Abbr || ''}" style="width:24px;height:24px;object-fit:contain;">
                <span style="font-size:15px;font-weight:700;margin:0 6px;">${game.team1Abbr || game.team1Name}</span>
                <span style="font-size:15px;font-weight:600;color:#222;margin-left:auto;">${cleanTotal}</span>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:2px 16px;">
                <span style="font-size:13px;width:32px;text-align:left;">${game.team2Rot || ''}</span>
                <img src="${game.team2Logo}" alt="${game.team2Abbr || ''}" style="width:24px;height:24px;object-fit:contain;">
                <span style="font-size:15px;font-weight:700;margin:0 6px;">${game.team2Abbr || game.team2Name}</span>
                <span style="font-size:15px;font-weight:600;color:#222;margin-left:auto;">${game.team2Spread || ''}</span>
            </div>
        `;
        scheduleList.appendChild(item);
    });
}

function onLogoClick(sportId, leagueId) {
    loadTodayGames(sportId, leagueId);
    // Open the dropdown if not already open
    const dropdown = document.getElementById('scheduleDropdown');
    if (dropdown.style.display !== 'block') {
        dropdown.style.display = 'block';
    }
}
</script>

 