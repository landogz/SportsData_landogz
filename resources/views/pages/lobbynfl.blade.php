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
#navbar.header-bottom.fadeInDown.navbar-fixed {
    position: unset;
}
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
    width: 15px;
    height: 15px;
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
        padding-top: 50px;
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
    background-image: url(/img/court.jpg);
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
</style>

<style>
.sidebar-team-main {
  text-align: center;
  margin-bottom: 10px;
}
.sidebar-logo-main {
  height: 70px;
  margin-bottom: 5px;
}
.sidebar-team-main-name {
  font-size: 20px;
  font-weight: 700;
  /* margin-bottom: 5px; */
  line-height: 1.1;
  letter-spacing: 0.5px;
}
.sidebar-main-spread {
  font-size: 30px;
  font-weight: bold;
  color: #222;
  margin-bottom: 18px;
  letter-spacing: 1px;
}
.sidebar-team-stats-flex {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: flex-start;
  margin-top: 18px;
  background: none;
  border-radius: 0;
  box-shadow: none;
  padding: 0;
  font-family: 'Segoe UI', 'Arial', sans-serif;
}
.sidebar-stat-left-col {
  display: flex;
  flex-direction: column;
  align-items: center;
  min-width: 120px;
  background: none;
  border-radius: 0;
  box-shadow: none;
  margin-right: 18px;
  padding: 0;
  border: none;
}
.sidebar-rot {
  font-weight: 700;
  font-size: 18px;
  margin-bottom: 6px;
  color: #1a1a1a;
  letter-spacing: 1px;
}
.sidebar-logo {
  height: 64px;
  margin-bottom: 10px;
}
.sidebar-team-city {
  font-size: 15px;
  font-weight: 600;
  color: #444;
  text-align: center;
  line-height: 1.1;
  margin-bottom: 2px;
}
.sidebar-team-name {
  font-size: 16px;
  font-weight: 700;
  color: #222;
  text-align: center;
  line-height: 1.1;
}
.sidebar-stat-right-col {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-width: 120px;
  width: 100%;
}
.sidebar-stat-row-block {
  margin-bottom: 18px;
  background: none;
  border-radius: 0;
  padding: 0;
  box-shadow: none;
  transition: none;
}
.sidebar-stat-row-block:last-child {
  margin-bottom: 0;
}
.sidebar-stat-label {
  color: #0056b3;
  font-weight: 600;
  margin-bottom: 2px;
  font-size: 15px;
  letter-spacing: 0.5px;
}
.sidebar-info {
  font-size: 11px;
  color: #007bff;
  margin-left: 2px;
  border-radius: 50%;
  border: 1px solid #007bff;
  width: 13px;
  height: 13px;
  display: inline-block;
  text-align: center;
  line-height: 12px;
  background: #f4faff;
}
.sidebar-stat-value {
  font-weight: 700;
  color: #1a1a1a;
  min-width: 48px;
  text-align: right;
  font-size: 18px;
  letter-spacing: 0.5px;
}
.sidebar-pill {
  background: #111;
  color: #fff;
  border-radius: 22px;
  font-size: 1.3rem;
  font-weight: 500;
  padding: 8px 32px;
  text-align: center;
  margin:69px auto 18px auto;
  width: fit-content;
  letter-spacing: 0.5px;
  box-shadow: 0 2px 8px 0 rgba(0,0,0,0.10);
}
</style>

<style>
/* NBA Matchups Header Style */
.nba-matchups-header {
    width: 100%;
    background-color: #333; /* Charcoal background */
    position: relative;
    padding: 15px 0;
    border-bottom: 3px solid #FF6000; /* Orange bottom border */
    /* box-shadow: 0 4px 8px rgba(0,0,0,0.2); */
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nba-matchups-title {
    font-size: 28px;
    font-weight: 700;
    color: white; /* White text */
    text-transform: capitalize;
    letter-spacing: 1px;
    margin: 0;
    padding-left: 20px;
}

.nba-header-tabs {
    display: flex;
    margin-right: 20px;
}

.nba-header-tab {
    padding: 8px 24px;
    margin: 0;
    background-color: #FF6000; /* Orange background */
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s;
    position: relative;
    border-bottom: none; /* Remove the orange border */
    transform: translateY(0); /* Remove the upward positioning */
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.nba-header-tab:hover, .nba-header-tab.active {
    background-color: #FF7D33; /* Lighter orange on hover */
}

@media (max-width: 767px) {
    .nba-matchups-header {
        flex-direction: column;
        padding: 10px 0;
    }
    
    .nba-matchups-title {
        font-size: 22px;
        padding-left: 0;
        margin-bottom: 10px;
    }
    
    .nba-header-tabs {
        margin-right: 0;
    }
    
    .nba-header-tab {
        padding: 6px 18px;
        font-size: 14px;
    }
}

@media (max-width: 767px) {
  #mobileScheduleAccordionContainer {
    width: 100%;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(23,64,139,0.07);
    padding: 18px 10px 18px 10px;
    margin: 0 auto 18px auto;
    display: block;
    min-height: 120px;
    box-sizing: border-box;
  }
  #mobileScheduleAccordionContainer .schedule-panel {
    background: none !important;
    box-shadow: none !important;
    border-radius: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
  }
  #mobileScheduleAccordionContainer .todays-schedule-header {
    background: #C9082A !important;
    color: #fff !important;
    border-radius: 12px !important;
    font-size: 1.1rem !important;
    margin: 0 0 18px 0 !important;
    padding: 10px 0 !important;
    text-align: center !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.06) !important;
  }
  #mobileScheduleAccordionContainer .schedule-games {
    margin-top: 10px;
                                text-align: center;
  }
  #mobileScheduleAccordionContainer .no-games-message {
    color: #222;
    font-size: 1.1rem;
    padding: 18px 0;
  }
  #mobileScheduleAccordionContainer .schedule-panel > div,
  #mobileScheduleAccordionContainer .schedule-panel > br {
    margin-left: 0 !important;
    margin-right: 0 !important;
  }
  #mobileScheduleAccordionContainer img {
    max-width: 40px;
    height: auto;
    vertical-align: middle;
  }
}
.mobile-tooltip {
  pointer-events: none;
  animation: fadeIn 0.18s;
  position: absolute;
  left: 50%;
  top: 120%;
  transform: translateX(-50%);
  background: #222;
  color: #fff;
  padding: 6px 14px;
  border-radius: 8px;
  font-size: 13px;
  z-index: 9999;
  white-space: nowrap;
  box-shadow: 0 2px 8px rgba(0,0,0,0.18);
}
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}
@media (max-width: 767px) {
  #rightSidebar,#leftSidebar {
    padding: 0 !important;
    min-height: 0px !important;
  }
  .info-icon {
    cursor: pointer;
    position: relative;
    vertical-align: middle;
  }
  .vitals-label {
    position: relative;
  }
  .mobile-accordion-header .accordion-chevron {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #222;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    font-size: 1.1em;
    margin: 0 2px;
    border: 0px solid #fff;
    color: #fff;
    font-weight: bold;
    padding: 0;
  }
  .mobile-accordion-header .accordion-chevron img {
    width: 25px;
    height: 25px;
    display: block;
    margin: auto;
  }
}
@media (max-width: 767px) {
  .mobile-accordion-header {
    background: #111;
    color: #fff;
    font-weight: bold;
    padding: 10px 18px;
    border-radius: 30px;
    margin: 8px 0 0 0;
    cursor: pointer;
    font-size: 1.15rem;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.10);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    letter-spacing: 1.5px;
    border: none;
  }
  .mobile-accordion-header .accordion-label {
    flex: 1;
    text-align: center;
    font-family: inherit;
    font-size: 1.1em;
    letter-spacing: 1.5px;
    text-transform: uppercase;
  }
  .mobile-accordion-header .accordion-chevron {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #222;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    font-size: 1.1em;
    margin: 0 2px;
    border: 0px solid #fff;
    color: #fff;
    font-weight: bold;
  }
  .mobile-accordion-header.active {
    background: #ff6000;
    color: #fff;
  }
}
@media (max-width: 767px) {
  .mobile-sidebar-vitals {
    background: #fff;
    border-radius: 18px;
    margin: 0px 0 0px 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    padding: 10px 0 10px 0;
    width: 94vw;
    max-width: 94vw;
    min-width: 0;
    box-sizing: border-box;
    display: block;
    position: relative;
    left: 50%;
    transform: translateX(-50%);
  }
  .mobile-sidebar-vitals .vitals-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
    width: 100%;
    padding: 0 18px;
    gap: 0;
  }
  .mobile-sidebar-vitals .team-logo {
    width: 48px;
    height: 48px;
    object-fit: contain;
    background: none;
    flex-shrink: 0;
  }
  .mobile-sidebar-vitals .sidebar-pill {
    background: #111;
    color: #fff;
    border-radius: 22px;
    font-size: 1rem;
    font-weight: 600;
    padding: 8px 32px;
    text-align: center;
    letter-spacing: 1px;
    box-shadow: 0 2px 8px 0 rgba(0,0,0,0.10);
    flex: 1 1 auto;
    margin: 0 10px;
    min-width: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .mobile-sidebar-vitals .vitals-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 0 0 10px 0;
    padding: 0 18px;
    width: 100%;
  }
  .mobile-sidebar-vitals .vitals-row:last-child {
    margin-bottom: 0;
  }
  .mobile-sidebar-vitals .vitals-stat {
    font-weight: 700;
    color: #222;
    font-size: 1.18rem;
    min-width: 56px;
    text-align: center;
    flex: 0 0 70px;
  }
  .mobile-sidebar-vitals .vitals-label {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: row;
    min-width: 60px;
    font-size: 1.08rem;
    font-weight: 700;
    color: #1976d2;
    gap: 3px;
    flex: 1 1 auto;
  }
  .mobile-sidebar-vitals .stat-label {
    color: #1976d2;
    font-weight: 700;
    font-size: 1.08rem;
    letter-spacing: 0.5px;
  }
  .mobile-sidebar-vitals .info-icon {
    color: #1976d2;
    font-size: 1.01rem;
    margin-left: 2px;
    border-radius: 50%;
    border: 1px solid #1976d2;
    width: 15px;
    height: 15px;
    display: inline-block;
    text-align: center;
    line-height: 13px;
    background: #f4faff;
    font-style: normal;
    font-family: inherit;
    font-weight: 700;
  }
  #leftSidebar > :not(.mobile-sidebar-vitals),
  #rightSidebar > :not(.mobile-sidebar-vitals) {
    display: none !important;
  }
}
@media (min-width: 768px) {
  .mobile-sidebar-vitals {
    display: none !important;
  }
}
.court-btn {
  position: absolute;
  background: #fff;
  border: 3px solid #222;
  border-radius: 50px 50px 50px 50px / 30px 30px 30px 30px;
  font-size: 2.2rem;
  font-weight: bold;
  color: #222;
  padding: 10px 38px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.12);
  z-index: 2;
  opacity: 0.95;
  transition: box-shadow 0.2s;
}
.court-btn:active, .court-btn:focus {
  box-shadow: 0 0 0 4px #ff6000;
  outline: none;
}
.court-btn-left {
  left: 6%;
  top: 38%;
  transform: translateY(-50%);
}
.court-btn-center {
  left: 50%;
  top: 54%;
  transform: translate(-50%, -50%);
}
.court-btn-right {
  right: 6%;
  top: 38%;
  transform: translateY(-50%);
}
.sports-data-header {
  min-height: 220px;
}

#leftSidebar, #rightSidebar {
  background: #fff;
  border-radius: 18px;
  /* box-shadow: 0 4px 24px 0 rgba(0,0,0,0.07); */
  padding: 32px 18px 32px 18px;
  margin-top: 18px;
  margin-bottom: 18px;
  display: flex;
  flex-direction: column;
  align-items: center;
  min-height: 340px;
  transition: all 0.2s;
}
@media (max-width: 991px) {
  #leftSidebar, #rightSidebar {
    padding: 18px 6px;
    min-height: 0;
    border-radius: 12px;
  }
}
@media (max-width: 767px) {
  /* body, html {
    overflow-x: hidden;
  }
  .container {
    max-width: 100vw !important;
    padding: 0 !important;
  } */
  /* .row {
    display: block !important;
    flex-direction: column !important;
    margin: 0 !important;
  } */
  #leftSidebar, #rightSidebar {
    width: 94vw;
    max-width: 98vw;
    margin: 12px auto 18px auto;
    border-radius: 12px;
    box-shadow: 0 2px 8px 0 rgba(0,0,0,0.07);
    padding: 18px 4vw 18px 4vw;
    min-height: 0;
    background: #fff;
  }
  .sidebar-team-main {
    margin-bottom: 12px;
    text-align: center;
  }
  .sidebar-logo-main {
    height: 60px;
    margin-bottom: 6px;
  }
  .sidebar-team-main-name {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 2px;
  }
  .sidebar-main-spread {
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 10px;
  }
  .sidebar-pill {
    width: 90%;
    margin: 0 auto 16px auto;
    font-size: 1.1rem;
    padding: 10px 0;
    border-radius: 18px;
    box-shadow: 0 2px 8px 0 rgba(0,0,0,0.10);
    text-align: center;
  }
  .sidebar-team-stats-flex {
    flex-direction: column;
    align-items: center;
    width: 100%;
  }
  .sidebar-stat-right-col {
    align-items: center;
    width: 100%;
  }
  .sidebar-stat-row-block {
    width: 100%;
    margin-bottom: 12px;
    background: #f8fafd;
    border-radius: 8px;
    padding: 8px 0;
    box-shadow: none;
    text-align: center;
  }
  .sidebar-stat-label, .sidebar-stat-value {
    display: inline-block;
    margin: 0 6px;
  }
  #rightSidebar,#leftSidebar {
    padding: 0 !important;
    min-height: 0px !important;
  }
  .info-icon {
    cursor: pointer;
    position: relative;
    vertical-align: middle;
  }
  .vitals-label {
    position: relative;
  }
}
.sports-data-division-wrapper {
  width: 100%;
  max-width: 700px;
  margin: 0 auto 18px auto;
}
.sports-data-header {
  min-height: 220px;
  width: 100%;
  background-size: cover;
  background-position: center;
  border-radius: 12px;
  overflow: hidden;
}
@media (max-width: 767px) {
  .sports-data-division-wrapper {
    max-width: 100vw;
    padding: 0;
    margin: 0 auto 18px auto;
  }
  .sports-data-header {
    width: 100vw;
    min-width: 100vw;
    max-width: 100vw;
    height: auto !important;
    aspect-ratio: 16/9;
    background-size: cover;
    background-position: center;
    border-radius: 0;
    overflow: hidden;
    position: relative;
    margin: 0;
  }
  .court-btn {
    font-size: 1.1rem;
    padding: 6px 16px;
    border-width: 2px;
  }
  .court-btn-left, .court-btn-right {
    top: 32%;
    left: unset;
    right: unset;
  }
  .court-btn-center {
    top: 54%;
  }
}
@media (max-width: 767px) {
  .col-xl-3, .col-lg-3, .col-md-3, .col-sm-12,
  .col-xl-6, .col-lg-6, .col-md-6 {
    max-width: 100% !important;
    flex: 0 0 100% !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
    padding: 0 0 !important;
    margin: 0 auto !important;
    box-sizing: border-box;
  }
}
/* Today's Schedule styles */
.todays-schedule-container {
  width: 100%;
  max-height: 600px;
  overflow-y: auto;
  scrollbar-width: thin;
}

.todays-schedule-container::-webkit-scrollbar {
  width: 6px;
}

.todays-schedule-container::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

.todays-schedule-container::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 10px;
}

.todays-schedule-container::-webkit-scrollbar-thumb:hover {
  background: #555;
}

.todays-schedule-header {
  position: sticky;
  top: 0;
  z-index: 5;
}

@media (max-width: 767px) {
  .todays-schedule-container {
    max-height: 400px;
  }
  
  .final-game {
    padding: 8px !important;
  }
  
  .game-matchup img {
    width: 24px !important;
    height: 24px !important;
    margin-right: 6px !important;
  }
  
  .team-info div:first-child {
    font-size: 13px !important;
  }
  
  .team-info div:last-child {
    font-size: 10px !important;
  }
}

/* See All link hover effect */
.see-all-link:hover {
  background-color: #17408B;
  color: white !important;
  text-decoration: none;
}
@media (max-width: 767px) {
  .navbar { display: block !important; }
  .nba-matchup-flex-container {
    display: flex !important;
        flex-direction: unset !important;
    width: 100% !important;
    height: auto !important;
    justify-content: center;
  }
}
@media (max-width: 767px) {
    
  .sports-data-header {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    height: auto !important;
    min-height: 368px;
    padding: 20px 0;
    position: relative;
    height: 180px !important;      /* Adjust this value as needed */
    overflow: hidden !important;
    min-height: unset !important;
    max-height: 180px !important; 
  }
  
  #ytdbox{
    margin-top: 13px !important;
  }
  #seriesInfoBox b,#plyInfoBox b{
    font-size: 1.2rem !important;
  }
  .court-btn {
    position: static !important;
    left: unset !important;
    right: unset !important;
    top: unset !important;
    transform: none !important;
    margin: 0 6px !important;
    min-width: 80px;
    font-size: 1.1rem !important;
    padding: 10px 0 !important;
    display: inline-block !important;
  }
  .court-btn-row {
    display: flex !important;
    flex-direction: row !important;
    justify-content: center !important;
    align-items: center !important;
    width: 100%;
    margin-top: 20px;
    margin-bottom: 10px;
    gap: 8px;
  }
  .sidebar-team-main{
    display:none;
  }
}
@media (max-width: 767px) {
  .nba-matchups-header .nba-matchups-title {
    color: #222 !important;
    position: relative;
    top: -38px;
    background: #fff;
    width: 100vw;
    left: 50%;
    transform: translateX(-50%);
    margin: 0;
    padding: 18px 0 0 0;
    z-index: 10;
    font-size: 22px !important;
    text-align: center;
    /* border-radius: 0 0 12px 12px; */
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);        padding-bottom: 10px;
  }
  .nba-matchups-header {
    padding-top: 38px !important;
  }
  #menu-buttons{
    margin-top: -24px !important;
  }
  .matchup-padding{
    padding-top: 0px !important;
  }
  #mobile-header-leftSidebar,#mobile-header-rightSidebar,#mobile-header-gamesListView,#mobile-header-schedule-panel{
    background-color: black;
    color: white;
    margin: 40px 20px;
    
  }

  .radio-group {
    gap:8px !important;
}

#mobile-accordion-content-0 .card, #mobile-accordion-content-1 .card, #mobile-accordion-content-2 .card, #mobile-accordion-content-3 .card, #mobile-accordion-content-0 .card-rounded, #mobile-accordion-content-1 .card-rounded, #mobile-accordion-content-2 .card-rounded, #mobile-accordion-content-3 .card-rounded{
    padding: 0px !important;
}

#mobile-accordion-content-0 .my-2, #mobile-accordion-content-1 .my-2, #mobile-accordion-content-2 .my-2, #mobile-accordion-content-3 .my-2 {
    margin-bottom: 2px !important;
    margin-top: 0rem !important;
}
.d-flex.justify-content-center.mb-3.mt-3, .d-flex.justify-content-center.mb-3.mt-3 > .d-flex{
    margin-bottom: 8px !important;
    margin-top: 0rem !important;
}`

#button{
    display: none !important;
}
.mobile-accordion-group-0-1, .mobile-accordion-group-2-3{
    height: 297px !important;
}

.card.card-rounded .d-flex.justify-content-between.align-items-start {
    margin-bottom: 0px;
}
.card.card-rounded .d-flex.justify-content-between.align-items-end {
    margin-bottom: 0px;
    margin-top: 0px;
}
#button{
    display: none !important;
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

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom CSS -->
    <!-- <link rel="stylesheet" href="{{ asset('css/matchup.css') }}" /> -->


   
    <div class="matchup-padding">
        <div id="mobile-lobby-view" style="display: none;"></div>
        <div class="container" id="main-content-container">
            <div class="row" style="display: flex; justify-content: center; align-items: flex-start;">
                <!-- Left Sidebar (dynamic) -->
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12" style="max-width: 20%; flex: 0 0 20%; padding: 0 10px;">
                    <div id="leftSidebar" style="background: #fff; border-radius: 18px;  padding: 32px 18px 32px 18px; margin-top: 18px; margin-bottom: 18px; display: flex; flex-direction: column; align-items: center; min-height: 340px;">
                        <!-- Content of left sidebar -->
                    </div>
                </div>
                <!-- Middle Section -->
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12" style="max-width: 60%; flex: 0 0 60%; padding: 0 10px;">
                    <div class="filter-menu">
                        <h4 class="title text-center" style="background: white;border: 5px double; border-radius: 5px; padding: 5px 20px;margin: 7px;display:none;">
                            <div class="row sport-content-title">
                                <div class="col-xl-2 col-lg-6 spor " style="text-align: left !important;">
                                    <div class="part-icon">
                                        <img src="https://sportsdata.com/img/logos/nfl.png" alt="NBA" height="50">
                                    </div>
                                </div>
                                <div class="col-xl-7 col-lg-6 d-flex" style="align-items: center;justify-content: center;"></div>
                                <div class="col-xl-3 col-lg-6 d-flex spor" id="spor" style="align-items: center;justify-content: end; ">
                                    <span class="sport-content-conter" style="color: black !important;margin-left:-66px;font-size: 15px;">
                                        <a href="#">TODAY </a> &nbsp; | &nbsp;<a href="#">TOMORROW</a>
                                    </span>
                                </div>
                            </div>
                        </h4>
                        <div class="sports-data-division-wrapper" id="overtime">
                              <!-- NBA Matchups Header -->
                            <div class="nba-matchups-header">
                                <h1 class="nba-matchups-title">Welcome Lobby</h1>
                                <div id="menu-buttons" style="display: flex; align-items: center; gap: 5px; margin-right: 18px;">
                                    <img id="nbaNavBtn" src="/img/logos/nba_.png" alt="NBA" style="height:32px;cursor:pointer;">
                                    <button class="nba-header-tab active" style="margin-left: 5px;">Overview</button>
                                    <img id="nflNavBtn" src="/img/logos/nfl_.jpg" alt="NFL" style="height:32px;cursor:pointer;">
                                </div>
                            </div>
                            <div class="sports-data-header" id="aiImageArea" style="border: 2.5px solid #ff6000;position: relative; background: url('/img/court.jpg') center center/cover no-repeat; height: 280px; display: flex; align-items: center; justify-content: center;">
                                <div id="aiImageContent" style=" width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; transition: opacity 0.4s;">
                                    <div class="court-btn-row">
                                        <button class="court-btn court-btn-left">
                                            YTD
                                            <span 
                                                class="info-tooltip desktop-view" 
                                                data-toggle="tooltip" 
                                                data-placement="top" 
                                                title="Year To Date: Team's performance from the start of the season"
                                                style="margin-left: 6px; cursor: pointer; color: #007bff; font-size: 1.1rem;"
                                            >
                                                <i class="fas fa-info-circle"></i>
                                            </span>
                                        </button>
                                        <button class="court-btn court-btn-center">
                                            SERIES
                                            <span 
                                                class="info-tooltip desktop-view" 
                                                data-toggle="tooltip" 
                                                data-placement="top" 
                                                title="Series: Head to head results since 1991"
                                                style="margin-left: 6px; cursor: pointer; color: #007bff; font-size: 1.1rem;"
                                            >
                                                <i class="fas fa-info-circle"></i>
                                            </span>
                                        </button>
                                        <button class="court-btn court-btn-right">
                                            PLY
                                            <span 
                                                class="info-tooltip desktop-view" 
                                                data-toggle="tooltip" 
                                                data-placement="top" 
                                                title="PLY: Post Season Playoffs since 1991"
                                                style="margin-left: 6px; cursor: pointer; color: #007bff; font-size: 1.1rem;"
                                            >
                                                <i class="fas fa-info-circle"></i>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                                <div id="ytdInfoBox" style=" border: 2.5px solid #ff6000;display: none; width: 100%; height: 100%; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.4s; position: absolute; left: 0; top: 0;">
                                    <div style="width: 100%; height: 100%; background: #f7f7f7; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; font-size: 1.3rem; position: relative;">
                                        <!-- Red X Close Button -->
                                        <button id="closeYtdInfo" style="position: absolute; top: 12px; right: 18px; background: none; border: none; font-size: 1.7rem; color: red; cursor: pointer;">&times;</button>
                                        
                                        <!-- Title -->
                                        <b style="font-size: 1.4rem; margin-bottom: 8px;; color: #ff6000;">YTD = Year To Date</b>
                                        
                                        <!-- Subtitle -->
                                        <div style="font-size: 1.1rem; margin-bottom: 18px;" class="desktop-view">
                                            The YTD Results are a Comprehensive Tabulation<br>
                                            of a Teams Performance from the Start of the Season
                                        </div>
                                        <div style="font-size: 1.1rem; margin-bottom: 18px;" class="mobile-view">
                                            The YTD Results are a <br> Comprehensive Tabulation<br>
                                            of a Teams Performance<br>from the Start of the Season
                                        </div>
                                        
                                        <!-- Win-Loss Table -->
                                        <div style="width: 100%; display: flex; justify-content: center; margin-bottom: 0px;">
                                              <div style="display: flex; flex-direction: column; align-items: center;">
                                                  <div style="display: flex; justify-content: center; width: 100%; margin-bottom: 2px;">
                                                      <div style="flex: 1; text-align: left; font-weight: bold; font-size: 1.1rem; padding-left: 12px;">Win - Loss</div>
                                                      <div style="flex: 0;"></div>
                                                      <div style="flex: 1; text-align: right; font-weight: bold; font-size: 1.1rem; padding-right: 14px;">Win - Loss</div>
                                                  </div>
                                                  <div style="    justify-content: space-between;background: white; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.07); display: flex; flex-direction: row; align-items: center; min-width: 320px;">
                                                      <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-end; padding: 8px 0 8px 24px;">
                                                          <div style="font-size: 1.2rem; font-weight: bold; text-align: right;">18 - 22</div>
                                                          <div style="font-size: 1.2rem; font-weight: bold; text-align: right;">21 - 18</div>
                                                      </div>
                                                      <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 8px 18px; min-width: 48px;">
                                                          <div style="font-size: 1.1rem; font-weight: bold; text-align: center;">ATS</div>
                                                          <div style="font-size: 1.1rem; font-weight: bold; text-align: center;">OU</div>
                                                      </div>
                                                      <div style="display: flex; flex-direction: column; justify-content: center; align-items: flex-start; padding: 8px 24px 8px 0;">
                                                          <div style="font-size: 1.2rem; font-weight: bold; text-align: left;">16 - 23</div>
                                                          <div style="font-size: 1.2rem; font-weight: bold; text-align: left;">18 - 22</div>
                                                      </div>
                                                  </div>
                                              </div>
                                          </div>
                                        
                                        <!-- Next Button with Arrow and SERIES -->
                                        <div id="ytdbox"  style="width: 100%; display: flex; justify-content: flex-end; align-items: center; margin-top: 10px; padding-right: 30px;margin-left: 40px;margin-top: -37px;">
                                            <button id="nextYtdBtn" style=" border: none;; font-weight: bold; font-size: 1.1rem; display: flex; align-items: center; cursor: pointer; border-radius: 6px; padding: 6px 18px;">
                                                
                                                <img src="/img/arrow-right.png" alt="Next" style="width: 28px; height: 28px; margin: 0 6px; vertical-align: middle;" />
                                                Series
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- SERIES Info Box -->
                                <div id="seriesInfoBox" style=" border: 2.5px solid #ff6000; display: none; width: 100%; height: 100%; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.4s; position: absolute; left: 0; top: 0;">
                                    <div style="width: 100%; height: 100%; background: #f7f7f7; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; font-size: 1.3rem; position: relative;">
                                        <button id="closeSeriesInfo" style="position: absolute; top: 12px; right: 18px; background: none; border: none; font-size: 1.7rem; color: red; cursor: pointer;">&times;</button>
                                        <b style="font-size: 1.4rem; margin-bottom: 8px; color: #ff6000;">SERIES = Head to Head Results S' 1991</b>
                                        <div style="font-size: 1.1rem; margin-bottom: 18px;" class="desktop-view">
                                        The Series Results are a Comprehensive Tabulation<br>
                                        of the Team vs Foe from the Start of the 1991 Season
                                        </div>
                                        <div style="font-size: 1.1rem; margin-bottom: 18px;" class="mobile-view">
                                        The Series Results are a<br>Comprehensive Tabulation of the Team<br> vs Foe from the Start of the 1991 Season
                                        </div>
                                        <div style="width: 100%; display: flex; justify-content: flex-end; align-items: center; margin-top: 10px; padding-right: 30px;">
                                            <button id="nextSeriesBtn" style=" border: none; font-weight: bold; font-size: 1.1rem; display: flex; align-items: center; cursor: pointer; border-radius: 6px; padding: 6px 18px;">
                                                
                                                <img src="/img/arrow-right.png" alt="Next" style="width: 28px; height: 28px; margin: 0 6px; vertical-align: middle;" />
                                                PLY
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- PLY Info Box -->
                                <div id="plyInfoBox" style=" border: 2.5px solid #ff6000; display: none; width: 100%; height: 100%; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.4s; position: absolute; left: 0; top: 0;">
                                    <div style="width: 100%; height: 100%; background: #f7f7f7; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; font-size: 1.3rem; position: relative;">
                                        <button id="closePlyInfo" style="position: absolute; top: 12px; right: 18px; background: none; border: none; font-size: 1.7rem; color: red; cursor: pointer;">&times;</button>
                                        <b style="font-size: 1.4rem; margin-bottom: 8px; color: #ff6000;">PLY = Post Season Playoffs S' 1991</b>
                                        <div style="font-size: 1.1rem; margin-bottom: 18px;"class="desktop-view">
                                            The PLY Results are a Comprehensive Tabulation<br>
                                            of a Teams Performance in the Post Season S' 1991
                                        </div>
                                        <div style="font-size: 1.1rem; margin-bottom: 18px;"class="mobile-view">
                                            The PLY Results are a <br> Comprehensive Tabulation<br>
                                            of a Teams Performance<br> in the Post Season S' 1991
                                        </div>
                                        <div style="width: 100%; display: flex; justify-content: flex-end; align-items: center; margin-top: 10px; padding-right: 30px;">
                                            <button id="nextPlyBtn" style="border: none;font-weight: bold; font-size: 1.1rem; display: flex; align-items: center; cursor: pointer; border-radius: 6px; padding: 6px 18px;">
                                                
                                                <img src="/img/arrow-right.png" alt="Next" style="width: 28px; height: 28px; margin: 0 6px; vertical-align: middle;" />
                                                YTD
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                       

                        <div id="gamesListView" style="">
                        <div id="dategame" style="
                                text-align: center;
                                color: red;
                                margin-top: 41px;
                            " class="sidebar-team-main-name">8:30 PM EST<br>March 8, 2025</div>
                            <!-- Today's Schedule Panel is now handled by gameView.js -->
                        </div>
                    </div>
                </div>
                <!-- Right Sidebar (dynamic) -->
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12" style="max-width: 20%; flex: 0 0 20%; padding: 0 10px;">
                    <div id="rightSidebar" style="background: #fff; border-radius: 18px; padding: 32px 58px 32px 18px; margin-top: 18px; margin-bottom: 18px; display: flex; flex-direction: column; align-items: center; min-height: 340px;">
                        <!-- Content for right sidebar -->
                    </div>
                </div>
            </div>
        </div>
    </div>
        
    @endsection

<!-- Overview Modal -->
<div id="overviewModal" class="overview-modal" style="display: none;">
    <div class="overview-modal-content">
        <div class="overview-modal-header">
            <h2 class="overview-modal-title">
                <i class="fas fa-info-circle" style="color: #ff6000; margin-right: 10px;"></i>
                Welcome to the SportsData Matchups Lobby
            </h2>
            <button class="overview-modal-close" id="closeOverviewModal">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="overview-modal-body">
            <div class="overview-section">
                <p class="overview-intro">
                    An information page to gain Matchup User Insights
                </p>
            </div>

            <div class="overview-section">
                <div class="game-example">
                    <p class="game-description">
                        On March 8, 2025 the Los Angeles Lakers visited the 
                        Boston Celtics to play a scheduled NBA game.
                    </p>
                    <div class="odds-info">
                        <p>Lakers were listed as the <strong>Underdog [ +6.5 points ]</strong><br>
                        while the Total ( Over-Under ) was <strong>225.5 points</strong></p>
                        <p>The Reciprocal of this matchup finds Boston as the<br>
                        <strong>Favorite ( -6.5 )</strong> with the Ou <strong>225.5 points</strong>.</p>
                    </div>
                </div>
            </div>

            <div class="overview-section">
                <h3 class="overview-section-title">
                    <i class="fas fa-chart-line" style="color: #ff6000; margin-right: 8px;"></i>
                    The SportsData Stats Matchup Tool
                </h3>
                <p class="section-description">
                    Designed to reveal Streaks and/or patterns on three playing levels.
                </p>
                
                <div class="stats-levels">
                    <div class="stat-level">
                        <div class="stat-number">1</div>
                        <div class="stat-content">
                            <strong>YTD</strong> ... Year To Date Stats
                        </div>
                    </div>
                    <div class="stat-level">
                        <div class="stat-number">2</div>
                        <div class="stat-content">
                            <strong>Series</strong> ... Head To Head Stats Since 1991
                        </div>
                    </div>
                    <div class="stat-level">
                        <div class="stat-number">3</div>
                        <div class="stat-content">
                            <strong>PLY</strong> ... Post Season Stats Since 1991
                        </div>
                    </div>
                </div>
            </div>

            <div class="overview-section">
                <h3 class="overview-section-title">
                    <i class="fas fa-cogs" style="color: #ff6000; margin-right: 8px;"></i>
                    Update Stats | Reset
                </h3>
                <p class="section-description">
                    These buttons are used to interact with the categories 
                    when activated refining the data of the chosen categories
                </p>
            </div>

            <div class="overview-section">
                <h3 class="overview-section-title">
                    <i class="fas fa-layer-group" style="color: #ff6000; margin-right: 8px;"></i>
                    Combine Categories
                </h3>
                <ul class="category-list">
                    <li>Click on the radio button(s) to select a layer/ category</li>
                    <li>Click Update Stats to refine your search</li>
                    <li>Default YTD reveals the current season Vitals.</li>
                    <li>Choose Series to reveal Head-to-Head default data</li>
                    <li>Choose PLY to reveal Post Season default data</li>
                    <li>Click Reset to return to default YTD data view</li>
                </ul>
            </div>

            <div class="overview-section">
                <h3 class="overview-section-title">
                    <i class="fas fa-chart-bar" style="color: #ff6000; margin-right: 8px;"></i>
                    Vitals
                </h3>
                <div class="vitals-definitions">
                    <div class="vital-item">
                        <strong>SU</strong> = Straight Up ... the Scoreboard Score
                    </div>
                    <div class="vital-item">
                        <strong>ATS</strong> = Against the Spread ... the line
                    </div>
                    <div class="vital-item">
                        <strong>O/U</strong> = Over/ Under ... the Total of the game
                    </div>
                </div>
            </div>

            <div class="overview-section">
                <h3 class="overview-section-title">
                    <i class="fas fa-history" style="color: #ff6000; margin-right: 8px;"></i>
                    Series Vitals [ Head-to-Head ]
                </h3>
                <p class="section-description">
                    An accumulation of each teams historical
                    results from games played vs each other since 1991.
                </p>
            </div>

            <div class="overview-section">
                <h3 class="overview-section-title">
                    <i class="fas fa-calendar-alt" style="color: #ff6000; margin-right: 8px;"></i>
                    YTD Vitals [ Year To Date ]
                </h3>
                <p class="section-description">
                    An accumulation of each teams performance since the
                    start of the this season [ Su | ATS | Ou ].
                </p>
            </div>

            <div class="overview-section">
                <h3 class="overview-section-title">
                    <i class="fas fa-calendar-check" style="color: #ff6000; margin-right: 8px;"></i>
                    Schedule
                </h3>
                <p class="section-description">
                    Reveals the current schedule of games for NBA & NFL
                    and a link to view the current Matchup stats
                </p>
            </div>
        </div>
        
        <div class="overview-modal-footer">
            <button class="overview-modal-btn" id="closeOverviewModalBtn">
                <i class="fas fa-check" style="margin-right: 8px;"></i>
                Got It!
            </button>
        </div>
    </div>
</div>

<style>
/* Overview Modal Styles */
.overview-modal {
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
}

.overview-modal.show {
    opacity: 1;
}

.overview-modal-content {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    transform: scale(0.7);
    transition: transform 0.3s ease-in-out;
    border: 3px solid #ff6000;
}

.overview-modal.show .overview-modal-content {
    transform: scale(1);
}

.overview-modal-header {
    background: linear-gradient(135deg, #ff6000 0%, #ff7d33 100%);
    color: white;
    padding: 25px 30px 20px;
    border-radius: 17px 17px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 10;
}

.overview-modal-title {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    flex: 1;
}

.overview-modal-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    font-size: 1.5rem;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    margin-left: 15px;
}

.overview-modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.1);
}

.overview-modal-body {
    padding: 30px;
}

.overview-section {
    margin-bottom: 30px;
}

.overview-section:last-child {
    margin-bottom: 0;
}

.overview-intro {
    font-size: 1.2rem;
    color: #666;
    text-align: center;
    font-style: italic;
    margin-bottom: 25px;
    padding: 15px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    border-left: 4px solid #ff6000;
}

.game-example {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px;
    border-radius: 15px;
    border: 2px solid #dee2e6;
}

.game-description {
    font-size: 1.1rem;
    color: #333;
    margin-bottom: 15px;
    line-height: 1.6;
}

.odds-info {
    background: white;
    padding: 15px;
    border-radius: 10px;
    border-left: 4px solid #ff6000;
}

.odds-info p {
    margin: 8px 0;
    line-height: 1.5;
}

.overview-section-title {
    color: #333;
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    padding-bottom: 10px;
    border-bottom: 2px solid #ff6000;
}

.section-description {
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
}

.stats-levels {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.stat-level {
    display: flex;
    align-items: center;
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-left: 4px solid #ff6000;
}

.stat-number {
    background: #ff6000;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.1rem;
    margin-right: 15px;
    flex-shrink: 0;
}

.stat-content {
    font-size: 1.1rem;
    color: #333;
    line-height: 1.4;
}

.category-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.category-list li {
    background: white;
    padding: 12px 15px;
    margin-bottom: 8px;
    border-radius: 8px;
    border-left: 3px solid #ff6000;
    position: relative;
    padding-left: 25px;
}

.category-list li:before {
    content: "•";
    color: #ff6000;
    font-weight: bold;
    position: absolute;
    left: 10px;
}

.vitals-definitions {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.vital-item {
    padding: 10px 0;
    border-bottom: 1px solid #eee;
    line-height: 1.5;
}

.vital-item:last-child {
    border-bottom: none;
}

.vital-item strong {
    color: #ff6000;
    font-size: 1.1rem;
}

.overview-modal-footer {
    background: #f8f9fa;
    padding: 20px 30px;
    border-radius: 0 0 17px 17px;
    text-align: center;
    border-top: 1px solid #dee2e6;
}

.overview-modal-btn {
    background: linear-gradient(135deg, #ff6000 0%, #ff7d33 100%);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 25px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 4px 15px rgba(255, 96, 0, 0.3);
}

.overview-modal-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 96, 0, 0.4);
}

/* Mobile Optimizations */
@media (max-width: 767px) {
    .overview-modal-content {
        width: 95%;
        max-height: 95vh;
        margin: 10px;
    }
    
    .overview-modal-header {
        padding: 20px 20px 15px;
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .overview-modal-title {
        font-size: 1.4rem;
        text-align: center;
        flex-direction: column;
        gap: 10px;
    }
    
    .overview-modal-close {
        position: absolute;
        top: 15px;
        right: 15px;
        margin-left: 0;
    }
    
    .overview-modal-body {
        padding: 20px 15px;
    }
    
    .overview-intro {
        font-size: 1rem;
        padding: 12px;
    }
    
    .game-example {
        padding: 15px;
    }
    
    .game-description {
        font-size: 1rem;
    }
    
    .odds-info {
        padding: 12px;
    }
    
    .overview-section-title {
        font-size: 1.2rem;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .stat-level {
        padding: 12px;
    }
    
    .stat-number {
        width: 30px;
        height: 30px;
        font-size: 1rem;
        margin-right: 12px;
    }
    
    .stat-content {
        font-size: 1rem;
    }
    
    .category-list li {
        padding: 10px 12px;
        padding-left: 20px;
        font-size: 0.95rem;
    }
    
    .vitals-definitions {
        padding: 15px;
    }
    
    .vital-item {
        font-size: 0.95rem;
    }
    
    .overview-modal-footer {
        padding: 15px 20px;
    }
    
    .overview-modal-btn {
        padding: 10px 25px;
        font-size: 1rem;
        width: 100%;
        justify-content: center;
    }
}

/* Scrollbar Styling */
.overview-modal-content::-webkit-scrollbar {
    width: 8px;
}

.overview-modal-content::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.overview-modal-content::-webkit-scrollbar-thumb {
    background: #ff6000;
    border-radius: 10px;
}

.overview-modal-content::-webkit-scrollbar-thumb:hover {
    background: #ff7d33;
}
</style>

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
    <script type="module" src="{{ asset('js/matchup-lobby-nfl/controllers/matchupController.js') }}" defer></script>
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

document.addEventListener('DOMContentLoaded', function() {
  function isMobile() {
    return window.innerWidth <= 767;
  }

  if (isMobile()) {
    // 1. Header/Welcome Lobby (grouped)
    const headerBlock = document.querySelector('.sports-data-division-wrapper');
    // 2. Left Sidebar (Miami Heat)
    const leftSidebar = document.getElementById('leftSidebar');
    // 3. Right Sidebar (Chicago Bulls)
    const rightSidebar = document.getElementById('rightSidebar');
    // 4. Update Stats, YTD/Series/PLY, Reset
    const filters = document.querySelector('.filter-menu');
    // 5. Main Game Box (four-boxes grid)
    const mainGameBox = document.getElementById('gamesListView');
    // 6. Schedule Panel (if exists)
    const schedulePanel = document.querySelector('.schedule-panel');

    // Use the mobile container inside matchup-padding
    let mobileContainer = document.getElementById('mobile-lobby-view');
    if (mobileContainer) {
      mobileContainer.style.display = 'block';
      mobileContainer.innerHTML = '';
    }

    // Move (not clone) elements in the correct order (do NOT move navbar)
    if (headerBlock) mobileContainer.appendChild(headerBlock);
    if (rightSidebar) mobileContainer.appendChild(rightSidebar);
    if (leftSidebar) mobileContainer.appendChild(leftSidebar);
    if (filters) mobileContainer.appendChild(filters);
    if (mainGameBox) mobileContainer.appendChild(mainGameBox);
    if (schedulePanel) mobileContainer.appendChild(schedulePanel);

    // Hide only the main content container
    const desktopContainer = document.getElementById('main-content-container');
    if (desktopContainer) desktopContainer.style.display = 'none';
  }
});



document.addEventListener('DOMContentLoaded', function() {
    function fadeIn(el) {
        el.style.display = 'flex';
        setTimeout(function() {
            el.style.opacity = 1;
        }, 10);
    }
    function fadeOut(el, callback) {
        el.style.opacity = 0;
        setTimeout(function() {
            el.style.display = 'none';
            if (callback) callback();
        }, 400);
    }

    const ytdBtn = document.querySelector('.court-btn-left');
    const seriesBtn = document.querySelector('.court-btn-center');
    const plyBtn = document.querySelector('.court-btn-right');
    const aiImageContent = document.getElementById('aiImageContent');
    const ytdInfoBox = document.getElementById('ytdInfoBox');
    const seriesInfoBox = document.getElementById('seriesInfoBox');
    const plyInfoBox = document.getElementById('plyInfoBox');
    const nextYtdBtn = document.getElementById('nextYtdBtn');
    const nextSeriesBtn = document.getElementById('nextSeriesBtn');
    const nextPlyBtn = document.getElementById('nextPlyBtn');

    function hideAllInfoBoxesImmediately() {
        [ytdInfoBox, seriesInfoBox, plyInfoBox].forEach(function(box) {
            if (box) {
                box.style.opacity = 0;
                box.style.display = 'none';
            }
        });
    }

    if (ytdBtn && aiImageContent && ytdInfoBox && seriesInfoBox && plyInfoBox) {
        ytdBtn.addEventListener('click', function() {
            hideAllInfoBoxesImmediately();
            fadeOut(aiImageContent, function() {
                fadeIn(ytdInfoBox);
            });
        });
        seriesBtn.addEventListener('click', function() {
            hideAllInfoBoxesImmediately();
            fadeOut(aiImageContent, function() {
                fadeIn(seriesInfoBox);
            });
        });
        plyBtn.addEventListener('click', function() {
            hideAllInfoBoxesImmediately();
            fadeOut(aiImageContent, function() {
                fadeIn(plyInfoBox);
            });
        });
    }
    document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'closeYtdInfo') {
            fadeOut(ytdInfoBox, function() {
                fadeIn(aiImageContent);
            });
        }
        if (e.target && e.target.id === 'closeSeriesInfo') {
            fadeOut(seriesInfoBox, function() {
                fadeIn(aiImageContent);
            });
        }
        if (e.target && e.target.id === 'closePlyInfo') {
            fadeOut(plyInfoBox, function() {
                fadeIn(aiImageContent);
            });
        }
    });

    // Next button logic for sliding
    if (nextYtdBtn && nextSeriesBtn && nextPlyBtn) {
        nextYtdBtn.addEventListener('click', function() {
            fadeOut(ytdInfoBox, function() {
                fadeIn(seriesInfoBox);
            });
        });
        nextSeriesBtn.addEventListener('click', function() {
            fadeOut(seriesInfoBox, function() {
                fadeIn(plyInfoBox);
            });
        });
        nextPlyBtn.addEventListener('click', function() {
            fadeOut(plyInfoBox, function() {
                fadeIn(ytdInfoBox);
            });
        });
    }

    // Ensure all have transition for fade
    aiImageContent.style.transition = 'opacity 0.4s';
    ytdInfoBox.style.transition = 'opacity 0.4s';
    seriesInfoBox.style.transition = 'opacity 0.4s';
    plyInfoBox.style.transition = 'opacity 0.4s';
});


$(function () {
  $('[data-toggle="tooltip"]').tooltip();
});


document.addEventListener('DOMContentLoaded', function() {
    function fadeIn(el) {
        el.style.display = 'flex';
        setTimeout(function() {
            el.style.opacity = 1;
        }, 10);
    }
    function fadeOut(el, callback) {
        el.style.opacity = 0;
        setTimeout(function() {
            el.style.display = 'none';
            if (callback) callback();
        }, 400);
    }

    const ytdBtn = document.querySelector('.court-btn-left');
    const seriesBtn = document.querySelector('.court-btn-center');
    const plyBtn = document.querySelector('.court-btn-right');
    const aiImageContent = document.getElementById('aiImageContent');
    const ytdInfoBox = document.getElementById('ytdInfoBox');
    const seriesInfoBox = document.getElementById('seriesInfoBox');
    const plyInfoBox = document.getElementById('plyInfoBox');
    const nextYtdBtn = document.getElementById('nextYtdBtn');
    const nextSeriesBtn = document.getElementById('nextSeriesBtn');
    const nextPlyBtn = document.getElementById('nextPlyBtn');

    function hideAllInfoBoxesImmediately() {
        [ytdInfoBox, seriesInfoBox, plyInfoBox].forEach(function(box) {
            if (box) {
                box.style.opacity = 0;
                box.style.display = 'none';
            }
        });
    }

    if (ytdBtn && aiImageContent && ytdInfoBox && seriesInfoBox && plyInfoBox) {
        ytdBtn.addEventListener('click', function() {
            hideAllInfoBoxesImmediately();
            fadeOut(aiImageContent, function() {
                fadeIn(ytdInfoBox);
            });
        });
        seriesBtn.addEventListener('click', function() {
            hideAllInfoBoxesImmediately();
            fadeOut(aiImageContent, function() {
                fadeIn(seriesInfoBox);
            });
        });
        plyBtn.addEventListener('click', function() {
            hideAllInfoBoxesImmediately();
            fadeOut(aiImageContent, function() {
                fadeIn(plyInfoBox);
            });
        });
    }
    document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'closeYtdInfo') {
            fadeOut(ytdInfoBox, function() {
                fadeIn(aiImageContent);
            });
        }
        if (e.target && e.target.id === 'closeSeriesInfo') {
            fadeOut(seriesInfoBox, function() {
                fadeIn(aiImageContent);
            });
        }
        if (e.target && e.target.id === 'closePlyInfo') {
            fadeOut(plyInfoBox, function() {
                fadeIn(aiImageContent);
            });
        }
    });

    // Next button logic for sliding
    if (nextYtdBtn && nextSeriesBtn && nextPlyBtn) {
        nextYtdBtn.addEventListener('click', function() {
            fadeOut(ytdInfoBox, function() {
                fadeIn(seriesInfoBox);
            });
        });
        nextSeriesBtn.addEventListener('click', function() {
            fadeOut(seriesInfoBox, function() {
                fadeIn(plyInfoBox);
            });
        });
        nextPlyBtn.addEventListener('click', function() {
            fadeOut(plyInfoBox, function() {
                fadeIn(ytdInfoBox);
            });
        });
    }

    // Ensure all have transition for fade
    aiImageContent.style.transition = 'opacity 0.4s';
    ytdInfoBox.style.transition = 'opacity 0.4s';
    seriesInfoBox.style.transition = 'opacity 0.4s';
    plyInfoBox.style.transition = 'opacity 0.4s';
});


document.addEventListener('DOMContentLoaded', function() {
  if (window.innerWidth <= 767) {
    // All four accordions
    const ids = ['leftSidebar', 'rightSidebar', 'gamesListView'];
    ids.forEach(function(id) {
      const content = document.getElementById(id) || document.querySelector('.' + id);
      if (content && !document.getElementById('mobile-header-' + id)) {
        const header = document.createElement('div');
        header.className = 'mobile-accordion-header';
        header.id = 'mobile-header-' + id;
        let label = id.replace(/([A-Z])/g, ' $1').replace(/^./, s => s.toUpperCase());
        if (id === 'leftSidebar') label = 'SERIES VITALS';
        if (id === 'rightSidebar') label = 'YTD VITALS';
        if (id === 'gamesListView') label = 'MATCHUPS';
        header.innerHTML = `
          <span class=\"accordion-chevron\">&#9662;</span>
          <span class=\"accordion-label\"${id === 'gamesListView' ? ' style=\\"font-weight:bold;\\"' : ''}>${label}</span>
          <span class=\"accordion-chevron\">&#9662;</span>
        `;
        content.parentNode.insertBefore(header, content);
        content.classList.add('mobile-accordion-content');
        header.addEventListener('click', function() {
          const isOpen = content.style.display === 'block';
          content.style.display = isOpen ? 'none' : 'block';
          header.classList.toggle('active', !isOpen);
        });
        content.style.display = 'none';
        // --- Move gamesListView after its header ---
        if (id === 'gamesListView') {
          if (header.nextSibling !== content) {
            header.parentNode.insertBefore(content, header.nextSibling);
          }
        }
      }
    });
    // SCHEDULE ACCORDION
    const matchupsHeader = document.getElementById('mobile-header-gamesListView');
    if (matchupsHeader && !document.getElementById('mobile-header-schedule-panel')) {
      const scheduleHeader = document.createElement('div');
      scheduleHeader.className = 'mobile-accordion-header';
      scheduleHeader.id = 'mobile-header-schedule-panel';
      scheduleHeader.innerHTML = `
        <span class=\"accordion-chevron\">&#9662;</span>
        <span class=\"accordion-label\">SCHEDULE</span>
        <span class=\"accordion-chevron\">&#9662;</span>
      `;
      matchupsHeader.parentNode.insertBefore(scheduleHeader, matchupsHeader.nextSibling);
      let scheduleAccordionContainer = document.getElementById('mobileScheduleAccordionContainer');
      if (!scheduleAccordionContainer) {
        scheduleAccordionContainer = document.createElement('div');
        scheduleAccordionContainer.id = 'mobileScheduleAccordionContainer';
        scheduleHeader.parentNode.insertBefore(scheduleAccordionContainer, scheduleHeader.nextSibling);
      }
      scheduleAccordionContainer.classList.add('mobile-accordion-content');
      scheduleAccordionContainer.style.display = 'none';
      scheduleHeader.addEventListener('click', function() {
        const isOpen = scheduleAccordionContainer.style.display === 'block';
        scheduleAccordionContainer.style.display = isOpen ? 'none' : 'block';
        scheduleHeader.classList.toggle('active', !isOpen);
      });
    }
  }
});

document.addEventListener('DOMContentLoaded', function() {
  if (window.innerWidth <= 767) {
    document.querySelectorAll('.info-icon').forEach(function(icon) {
      icon.addEventListener('click', function(e) {
        e.stopPropagation();
        // Remove any existing tooltip
        document.querySelectorAll('.mobile-tooltip').forEach(function(tip) { tip.remove(); });
        // Create tooltip
        var tooltip = document.createElement('div');
        tooltip.className = 'mobile-tooltip';
        tooltip.textContent = icon.getAttribute('title') || icon.getAttribute('data-tooltip') || 'Info';
        // Append to the label for correct positioning
        var label = icon.closest('.vitals-label') || icon.parentNode;
        label.appendChild(tooltip);
        // Hide on next tap/click
        setTimeout(function() {
          function removeTip() { tooltip.remove(); document.removeEventListener('click', removeTip, true); }
          document.addEventListener('click', removeTip, true);
        }, 10);
      });
    });
  }
});

document.addEventListener('DOMContentLoaded', function() {
  // Replace all .accordion-chevron content with the arrow image
  document.querySelectorAll('.accordion-chevron').forEach(function(chevron) {
    chevron.innerHTML = '<img src="img/arrow-accordion.jpg" alt="arrow">';
  });
});

document.addEventListener('DOMContentLoaded', function() {
  function setSportsHeaderHeight(height) {
    var header = document.querySelector('.sports-data-header');
    if (window.innerWidth <= 767 && header) {
      header.style.setProperty('max-height', height, 'important');
      header.style.setProperty('height', height, 'important');
    }
  }

  // Expand to 368px when any court-btn is clicked
  document.querySelectorAll('.court-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      setSportsHeaderHeight('368px');
    });
  });

  // Collapse to 180px when any close button is clicked
  ['closeYtdInfo', 'closeSeriesInfo', 'closePlyInfo'].forEach(function(id) {
    var btn = document.getElementById(id);
    if (btn) {
      btn.addEventListener('click', function() {
        setSportsHeaderHeight('180px');
      });
    }
  });

  // Replace all .accordion-chevron content with the arrow image, using white for schedule panel
document.querySelectorAll('.accordion-chevron').forEach(function(chevron) {
  let parent = chevron.closest('#mobile-header-schedule-panel');
  if (parent) {
    chevron.innerHTML = '<img src="img/arrow-accordion-white.png" alt="arrow">';
  } else {
    chevron.innerHTML = '<img src="img/arrow-accordion.jpg" alt="arrow">';
  }
});


});

// Overview Modal Functionality
document.addEventListener('DOMContentLoaded', function() {
    const overviewBtn = document.querySelector('.nba-header-tab.active');
    const overviewModal = document.getElementById('overviewModal');
    const closeModalBtn = document.getElementById('closeOverviewModal');
    const closeModalBtnFooter = document.getElementById('closeOverviewModalBtn');

    function openModal() {
        overviewModal.style.display = 'flex';
        setTimeout(() => {
            overviewModal.classList.add('show');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        overviewModal.classList.remove('show');
        setTimeout(() => {
            overviewModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }, 300);
    }

    // Open modal when Overview button is clicked
    if (overviewBtn) {
        overviewBtn.addEventListener('click', openModal);
    }

    // Close modal when close button is clicked
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', closeModal);
    }

    if (closeModalBtnFooter) {
        closeModalBtnFooter.addEventListener('click', closeModal);
    }

    // Close modal when clicking outside the modal content
    overviewModal.addEventListener('click', function(e) {
        if (e.target === overviewModal) {
            closeModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overviewModal.style.display === 'flex') {
            closeModal();
        }
    });
});

</script>
