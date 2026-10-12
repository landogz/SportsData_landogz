@extends('layouts.default')
@section('content')
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v=nfl-div-hero-5">
<style>
    .sports-data-header {
        background-image: url('{{ asset("img/helmets/backgroundWithLogo.png") }}');
        background-position: center;
        background-size: contain;
        background-repeat: no-repeat;
        padding: 3.5rem 0;
    }

    .column-span-every-division {
        grid-column: span 4;
    }

    .column-span-every-division {
        margin: 5rem 0 1rem !important;
    }

    .every-division-column-middle {
        background-position: center;    
    }

    .vr-custom-for-table {
        border-right: 1px solid;
        padding-inline: 0px !important;
    }

    .tendecies-red-wrapper-table-between-inside,
    .border-red-solid-header-between-white-inside,
    .tendecies-blue-wrapper-table-between-inside,
    .tendecies-dark-light-green-wrapper-table-between-inside,
    .border-dark-light-green-solid-header-between-white-inside,
    .tendecies-red-yellow-wrapper-table-between-inside,
    .border-red-yellow-solid-header-between-white-inside,
    .tendecies-orange-violet-wrapper-table-between-inside,
    .border-orange-violet-solid-header-between-white-inside,
    .tendecies-sky-blue-wrapper-table-between-inside,
    .border-sky-blue-solid-header-between-white-inside,
    .tendecies-green-yellow-wrapper-table-between-inside,
    .border-green-yellow-solid-header-between-white-inside,
    .tendecies-purple-yellow-wrapper-table-between-inside,
    .border-purple-yellow-solid-header-between-white-inside,
    .tendecies-red-black-wrapper-table-between-inside,
    .border-red-black-solid-header-between-white-inside,
    .tendecies-sky-blue-black-wrapper-table-between-inside,
    .border-sky-blue-black-solid-header-between-white-inside,
    .tendecies-gold-black-wrapper-table-between-inside,
    .border-gold-black-solid-header-between-white-inside,
    .tendecies-red-brown-wrapper-table-between-inside,
    .border-red-brown-solid-header-between-white-inside,
    .tendecies-light-gold-red-wrapper-table-between-inside,
    .border-light-gold-red-solid-header-between-white-inside,
    .tendecies-light-blue-yellow-wrapper-table-between-inside,
    .border-light-blue-yellow-solid-header-between-white-inside,
    .tendecies-dark-red-light-brown-wrapper-table-between-inside,
    .border-dark-red-light-brown-solid-header-between-white-inside,
    .tendecies-light-green-dark-blue-wrapper-table-between-inside,
    .border-light-green-dark-blue-solid-header-between-white-inside,
    .tendecies-light-red-light-blue-wrapper-table-between-inside,
    .border-light-red-light-blue-solid-header-between-white-inside,
    .tendecies-light-blue-orange-blue-green-wrapper-table-between-inside,
    .border-light-blue-orange-blue-green-solid-header-between-white-inside,
    .tendecies-dark-blue-light-red-wrapper-table-between-inside,
    .border-dark-blue-light-red-solid-header-between-white-inside,
    .tendecies-medium-green-wrapper-table-between-inside,
    .border-medium-green-solid-header-between-white-inside,
    .tendecies-light-brown-light-purple-wrapper-table-between-inside,
    .border-light-brown-light-purple-solid-header-between-white-inside,
    .tendecies-light-orange-with-dark-color-wrapper-table-between-inside,
    .border-light-orange-with-dark-color-solid-header-between-white-inside,
    .border-pure-orange-with-dark-color-solid-header-between-white-inside,
    .border-pure-orange-with-dark-color-solid-header-between-white-inside,
    .tendecies-pure-yellow-with-black-color-wrapper-table-between-inside,
    .border-pure-yellow-with-black-color-solid-header-between-white-inside,
    .tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside,
    .border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside,
    .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside,
    .border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside,
    .tendecies-golden-with-blue-green-black-wrapper-table-between-inside,
    .border-golden-with-blue-green-black-solid-header-between-white-inside,
    .tendecies-crimson-dark-bluey-wrapper-table-between-inside,
    .border-crimson-dark-bluey-solid-header-between-white-inside,
    .tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside,
    .border-crimson-orange-with-darky-blue-solid-header-between-white-inside,
    .tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside,
    .border-crimson-yellow-crimson-red-solid-header-between-white-inside,
    .tendecies-blue-light-gray-with-darker-wrapper-table-between-inside,
    .border-blue-light-gray-with-darker-solid-header-between-white-inside,
    .tendecies-yellow-orange-with-blueish-wrapper-table-between-inside,
    .border-yellow-orange-with-blueish-solid-header-between-white-inside,
    .tendecies-pure-orange-with-dark-color-wrapper-table-between-inside{
        display: grid !important;
        grid-template-columns: 70px 1fr !important;
        /* gap: 10px !important; */
        white-space: nowrap;
    }

    

    .border-blue-solid-header .fourteen-px, .border-red-solid-header .fourteen-px, .border-dark-light-green-solid-header .fourteen-px, .border-red-yellow-solid-header .fourteen-px, .border-orange-violet-solid-header .fourteen-px, .border-sky-blue-solid-header .fourteen-px, .border-green-yellow-solid-header .fourteen-px, .border-purple-yellow-solid-header .fourteen-px, .border-red-black-solid-header .fourteen-px, .border-sky-blue-black-solid-header .fourteen-px, .border-gold-black-solid-header .fourteen-px, .border-red-brown-solid-header .fourteen-px, .border-light-gold-red-solid-header .fourteen-px, .border-light-blue-yellow-solid-header .fourteen-px, .border-dark-red-light-brown-solid-header .fourteen-px, .border-light-green-dark-blue-solid-header .fourteen-px, .border-light-red-light-blue-solid-header .fourteen-px, .border-light-blue-orange-blue-green-solid-header .fourteen-px, .border-dark-blue-light-red-solid-header .fourteen-px, .border-medium-green-solid-header .fourteen-px, 
    .border-medium-green-solid-header .fourteen-px,
    .border-light-brown-light-purple-solid-header .fourteen-px,
    .border-light-orange-with-dark-color-solid-header .fourteen-px,
    .border-pure-orange-with-dark-color-solid-header .fourteen-px,
    .border-pure-yellow-with-black-color-solid-header .fourteen-px,
    .border-pure-dark-purple-with-crimson-red-solid-header .fourteen-px,
    .border-pure-slight-blue-with-slight-grey-solid-header .fourteen-px,
    .border-golden-with-blue-green-black-solid-header .fourteen-px,
    .border-crimson-dark-bluey-solid-header .fourteen-px,
    .border-crimson-orange-with-darky-blue-solid-header .fourteen-px,
    .border-crimson-yellow-crimson-red-solid-header .fourteen-px,
    .border-blue-light-gray-with-darker-solid-header .fourteen-px,
    .border-yellow-orange-with-blueish-solid-header .fourteen-px{
        font-size: 14px !important;
    }

    .blue-solid-table h6{
        /* font-size: 14px !important; */
    }

    

    @media only screen and (max-width: 1439px){
        .column-span-every-division {
            grid-column: span 2;
        }

        
    }

    @media only screen and (min-width: 768px) and (max-width: 992px){
        .sports-data-header {
            padding-top: 14px;
            font-size: 17px !important;
        }
    }

    @media only screen and (min-width: 768px) and (max-width: 1236px){
        .every-division-wrapper {
            grid-template-columns: 1fr !important;
        }
        
        .every-division-column-middle {
            padding: 5rem 0 !important;
        }
    }

    @media only screen and (max-width: 425px) {
        .sports-data-header h2{
            padding-top: 10px ;
            font-size: 14px !important;
        }
    }

    @media only screen and (min-width: 426px) and (max-width: 767px) {
        .sports-data-header h2{
            padding-top: 16px;
            font-size: 18px;
        }
    }

    @media only screen and (min-width: 768px) and (max-width: 992px) {
        .sports-data-header h2{
            padding-top: 57px;
            font-size: 18px;
        }
    }

    @media only screen and (max-width: 767px){

            
        .breadcrumb-content li,.breadcrumb-content a {            
           font-size: 12px !important;
        }

        
        .column-span-every-division {
            grid-column: unset !important;
        } 

        .every-division-column-middle h6, .every-division-column-middle h3 {
            font-size: 10px;
        }

        .every-division-column-middle {
            padding: 1rem 0 !important;
        }

        .every-division-column-left, .every-division-column-right {
            padding: 0 0 !important;
        }

        .every-division-column-left h6, .every-division-column-right h6{
            font-size: 10px !important;
        }

        .every-division-wrapper {
            gap: 5px !important;
        }

        .custom-control {
            padding-left: 1rem !important;
            margin-right: 0 !important;
        }
         .bulk-various-color-table-wrapper table tr .first-column {
            color: white !important;
        }


        .blue-table {
        grid-area: 3;
    }

    .red-table {
        grid-area: 5;
    }

.dark-light-green-table {
    grid-area: 7;
}

.red-yellow-table {
    grid-area:9;
}

        .orange-violet-table {
            grid-area: 12;
        }
        .sky-blue-table {
            grid-area: 14;
        }
        .green-yellow-table{
            grid-area: 16;
        }
        .purple-yellow-table{
            grid-area: 18;
        }


        .red-black-table{
            grid-area: 21;
        }
        .sky-blue-black-table{
            grid-area: 23;
        }
        .gold-black-table{
            grid-area: 25;
        }
        .red-brown-table{
            grid-area: 27;
        }

        .light-gold-red-table{
            grid-area: 30;
        }
        .light-blue-yellow-table{
            grid-area: 32;
        }
        .dark-red-light-brown-table{
            grid-area: 34;
        }
        .light-green-dark-blue-table{
            grid-area: 36;
        }

        .light-red-light-blue-table{
            grid-area: 39;
        }
        .light-blue-orange-blue-green-table{
            grid-area: 41;
        }
        .dark-blue-light-red-table{
            grid-area: 43;
        }
        .medium-green-table{
            grid-area: 45;
        }

        .light-brown-light-purple-table{
            grid-area: 48;
        }
        .light-orange-with-dark-color-table{
            grid-area: 50;
        }
        .pure-orange-with-dark-color-table{
            grid-area: 52;
        }
        .pure-yellow-with-black-color-table{
            grid-area: 54;
        }

        .pure-dark-purple-with-crimson-red-table{
            grid-area: 57;
        }
        .pure-slight-blue-with-slight-grey-table{
            grid-area: 59;
        }
        .golden-with-blue-green-black-table{
            grid-area: 61;
        }
        .crimson-dark-bluey-table{
            grid-area: 63;
        }

        .crimson-orange-with-darky-blue-table{
            grid-area: 66;
        }
        .crimson-yellow-crimson-red-table{
            grid-area: 68;
        }
        .blue-light-gray-with-darker-table{
            grid-area: 70;
        }
        .yellow-orange-with-blueish-table{
            grid-area: 72;
        }


        
    }
    .categories-border-right{
        border-right: 1px solid black !important;
    }
    
    /* Mobile-specific border fixes for iPhone */
    @media (max-width: 768px) {
        .table_ou {
            border-collapse: collapse !important;
            border-spacing: 0 !important;
        }
        
        .table_ou td,
        .table_ou th {
            border: 1px solid black !important;
            -webkit-border-image: none !important;
            border-image: none !important;
        }
        
        .categories-border-right {
            border-right: 1px solid black !important;
            -webkit-border-right: 1px solid black !important;
        }
        
        .categories-border-right-header {
            border-right: 1px solid white !important;
            -webkit-border-right: 1px solid white !important;
        }
    }
    
    /* iPhone-specific fixes */
    @media screen and (-webkit-min-device-pixel-ratio: 2) {
        .table_ou td,
        .table_ou th {
            border: 1px solid black !important;
            -webkit-transform: translateZ(0) !important;
            transform: translateZ(0) !important;
        }
        
        .categories-border-right {
            border-right: 1px solid black !important;
            -webkit-transform: translateZ(0) !important;
            transform: translateZ(0) !important;
        }
    }

    

    /* Custom NFL/Playoff Header Styles */
    .nfl-playoff-header-outer {
        margin-top: 20px;
        display: flex;
    }
    .nfl-playoff-header-double-border {
        border: 4px double white;
        padding: 5px 5px;
        background: #fff;
        /* display: inline-block; */
        width: 72%;
        background-color: black;
    }
    .nfl-playoff-header-single-border {
        border: 3px solid #000;
        padding: 16px 32px;
    }
    .nfl-playoff-header-table {
        border-collapse: collapse;
        color: black;
    }
    .nfl-playoff-header-label {
        color: rgb(255, 68, 0) !important;
        font-weight: bold;
        font-size: 28px;
        padding-right: 32px;
        vertical-align: top;
        font-family: 'Times New Roman', Times, serif;
    }
    .nfl-playoff-header-years {
        font-size: 26px;
        font-family: 'Times New Roman', Times, serif;
    }
    .nfl-playoff-header-years-row {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 0.5em;
        margin-bottom: 8px;
    }
    .nfl-playoff-header-years-row:last-child {
        margin-bottom: 0;
    }
    .nfl-playoff-header-link {
        color: rgb(255, 68, 0) !important;
        text-decoration: none;
        font-weight: bold;
        transition: color 0.2s;
    }
    .nfl-playoff-header-link:hover {
        color: #ff4400;
    }
    .nfl-playoff-header-bullet {
        color: rgb(255, 68, 0) !important;
        font-weight: bold;
        margin: 0 0.3em;
    }
    @media (max-width: 600px) {
        .nfl-playoff-header-label, .nfl-playoff-header-years {
            font-size: 16px;
            padding-right: 10px;
        }
        .nfl-playoff-header-double-border {
            padding: 8px 4px;
            width: 100% !important;
        }
        .nfl-playoff-header-single-border {
            padding: 6px 2px;
        }
        
    }

    /* Mobile optimization for Q1 Tendencies section */
    @media (max-width: 768px) {
        .title-box-nfl{
            width: 100% !important;
        }
        .outline-tendencies-wrapper {
            gap: 10px !important;
        }
        
        .outline-tendencies h6 {
            font-size: 12px !important;
            line-height: 1.2 !important;
        }
        
        .tendecies-score-data-flex h6 {
            font-size: 10px !important;
            line-height: 1.1 !important;
        }
    }

    @media (max-width: 480px) {
        .outline-tendencies-wrapper {
            gap: 5px !important;
        }
        
        .outline-tendencies h6 {
            font-size: 10px !important;
            padding: 5px 2px !important;
        }
        
        .tendecies-score-data-flex h6 {
            font-size: 9px !important;
            padding: 3px 1px !important;
        }
        
        /* Make the "This Year Results" text shorter on very small screens */
        .outline-tendencies h6:contains("This Year Results") {
            font-size: 9px !important;
        }
    }

    @media (max-width: 360px) {
        .outline-tendencies-wrapper {
            flex-direction: column !important;
            gap: 5px !important;
        }
        
        .outline-tendencies h6 {
            font-size: 9px !important;
        }
        
        .tendecies-score-data-flex h6 {
            font-size: 8px !important;
        }
    }

    /* CSS to automatically shorten "This Year Results" to "Results" on mobile */
    @media (max-width: 480px) {
        .outline-tendencies h6:contains("This Year Results")::after {
            content: "Results" !important;
        }
        
        .outline-tendencies h6:contains("This Year Results") {
            font-size: 0 !important;
        }
        
        .outline-tendencies h6:contains("This Year Results")::after {
            font-size: 10px !important;
            display: block !important;
        }
    }

    /* Hide table of contents when collapsed */
    .table-of-contents-grid.collapsible-content.collapsed {
        display: none !important;
    }
    .text-center{
    text-align: center !important;
}
.second-column-background{
    background-color: white;
    color: black;
}
.rvng-overlay::before {
    content: "🔒";
    font-size: 25px !important;
}

    /* Per-team card SU / ATS / OU mode */
    .nfl-mode-selector{
      display:flex;align-items:stretch;justify-content:center;gap:4px;
      width:100%;background:transparent;border-radius:0;
      border:0;overflow:visible;
      -webkit-tap-highlight-color: transparent;
    }
    .nfl-mode-tab{
      flex:1 1 0;appearance:none;-webkit-appearance:none;border:0;background:transparent;cursor:pointer;
      font-family:Inter,Arial,sans-serif;font-size:10px;font-weight:700;
      letter-spacing:.03em;text-transform:uppercase;color:#6b5e52;
      padding:6px 4px 5px;border-bottom:3px solid transparent;line-height:1.1;
      min-width:0;min-height:36px;border-radius:6px;
      transition:color .15s ease,border-color .15s ease,background .15s ease;
      touch-action:manipulation;
    }
    .nfl-mode-tab:hover{color:#041E42;background:rgba(0,53,148,.08);}
    .nfl-mode-tab.is-active{
      color:#fff;font-weight:800;
      background:#003594;
      border-bottom-color:#041E42;
      box-shadow:inset 0 -2px 0 rgba(0,0,0,.12);
    }
    [data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,53,148,.12);
      font-weight:700;
    }
    [data-nfl-team-card="DALLAS-COWBOYS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="DALLAS-COWBOYS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="DALLAS-COWBOYS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,53,148,.16);
    }
    [data-nfl-team-card="NY-GIANTS"] .nfl-mode-tab.is-active{background:#0B2265;border-bottom-color:#061433;}
    [data-nfl-team-card="NY-GIANTS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="NY-GIANTS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="NY-GIANTS"][data-nfl-card-mode="ou"] .nfl-col-ou{background:rgba(11,34,101,.16);}
    [data-nfl-team-card="PHILADELPHIA-EAGLES"] .nfl-mode-tab.is-active{background:#004C54;border-bottom-color:#00363c;}
    [data-nfl-team-card="PHILADELPHIA-EAGLES"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="PHILADELPHIA-EAGLES"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="PHILADELPHIA-EAGLES"][data-nfl-card-mode="ou"] .nfl-col-ou{background:rgba(0,76,84,.16);}
    [data-nfl-team-card="WASHINGTON-COMMANDERS"] .nfl-mode-tab.is-active{background:#5A1414;border-bottom-color:#3d0e0e;}
    [data-nfl-team-card="WASHINGTON-COMMANDERS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="WASHINGTON-COMMANDERS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="WASHINGTON-COMMANDERS"][data-nfl-card-mode="ou"] .nfl-col-ou{background:rgba(90,20,20,.16);}
    [data-nfl-team-card="CHICAGO-BEARS"] .nfl-mode-tab.is-active{background:#0B162A;border-bottom-color:#070e1b;}
    [data-nfl-team-card="CHICAGO-BEARS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="CHICAGO-BEARS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="CHICAGO-BEARS"][data-nfl-card-mode="ou"] .nfl-col-ou{background:rgba(11,22,42,.16);}
    [data-nfl-team-card="DETROIT-LIONS"] .nfl-mode-tab.is-active{background:#0076B6;border-bottom-color:#005585;}
    [data-nfl-team-card="DETROIT-LIONS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="DETROIT-LIONS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="DETROIT-LIONS"][data-nfl-card-mode="ou"] .nfl-col-ou{background:rgba(0,118,182,.16);}
    [data-nfl-team-card="GREEN-BAY-PACKERS"] .nfl-mode-tab.is-active{background:#203731;border-bottom-color:#152420;}
    [data-nfl-team-card="GREEN-BAY-PACKERS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="GREEN-BAY-PACKERS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="GREEN-BAY-PACKERS"][data-nfl-card-mode="ou"] .nfl-col-ou{background:rgba(32,55,49,.16);}
    [data-nfl-team-card="MINNESOTA-VIKINGS"] .nfl-mode-tab.is-active{background:#4F2683;border-bottom-color:#371b5c;}
    [data-nfl-team-card="MINNESOTA-VIKINGS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="MINNESOTA-VIKINGS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="MINNESOTA-VIKINGS"][data-nfl-card-mode="ou"] .nfl-col-ou{background:rgba(79,38,131,.16);}
    [data-nfl-team-card="BUFFALO-BILLS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="BUFFALO-BILLS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="BUFFALO-BILLS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,51,141,.16);
    }
    [data-nfl-team-card="MIAMI-DOLPHINS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="MIAMI-DOLPHINS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="MIAMI-DOLPHINS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,142,151,.16);
    }
    [data-nfl-team-card="NEW-ENGLAND-PATRIOTS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="NEW-ENGLAND-PATRIOTS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="NEW-ENGLAND-PATRIOTS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,34,68,.16);
    }
    [data-nfl-team-card="NEW-YORK-JETS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="NEW-YORK-JETS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="NEW-YORK-JETS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(18,87,64,.16);
    }
    [data-nfl-team-card="BALTIMORE-RAVENS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="BALTIMORE-RAVENS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="BALTIMORE-RAVENS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(36,23,115,.16);
    }
    [data-nfl-team-card="CINCINNATI-BENGALS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="CINCINNATI-BENGALS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="CINCINNATI-BENGALS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(251,79,20,.16);
    }
    [data-nfl-team-card="CLEVELAND-BROWNS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="CLEVELAND-BROWNS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="CLEVELAND-BROWNS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(49,29,0,.16);
    }
    [data-nfl-team-card="PITTSBURGH-STEELERS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="PITTSBURGH-STEELERS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="PITTSBURGH-STEELERS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,0,0,.16);
    }
    [data-nfl-team-card="HOUSTON-TEXANS"] .nfl-mode-tab.is-active{
      background:#03202F;border-bottom-color:#02141F;color:#fff;
    }
    [data-nfl-team-card="HOUSTON-TEXANS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="HOUSTON-TEXANS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="HOUSTON-TEXANS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(3,32,47,.16);
    }
    [data-nfl-team-card="INDIANAPOLIS-COLTS"] .nfl-mode-tab.is-active{
      background:#002C5F;border-bottom-color:#001A38;color:#fff;
    }
    [data-nfl-team-card="INDIANAPOLIS-COLTS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="INDIANAPOLIS-COLTS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="INDIANAPOLIS-COLTS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,44,95,.16);
    }
    [data-nfl-team-card="JACKSONVILLE-JAGUARS"] .nfl-mode-tab.is-active{
      background:#006778;border-bottom-color:#004A56;color:#fff;
    }
    [data-nfl-team-card="JACKSONVILLE-JAGUARS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="JACKSONVILLE-JAGUARS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="JACKSONVILLE-JAGUARS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,103,120,.16);
    }
    [data-nfl-team-card="TENNESSEE-TITANS"] .nfl-mode-tab.is-active{
      background:#0C2340;border-bottom-color:#071628;color:#fff;
    }
    [data-nfl-team-card="TENNESSEE-TITANS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="TENNESSEE-TITANS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="TENNESSEE-TITANS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(12,35,64,.16);
    }
    [data-nfl-team-card="DENVER-BRONCOS"] .nfl-mode-tab.is-active{
      background:#FB4F14;border-bottom-color:#C43D0F;color:#fff;
    }
    [data-nfl-team-card="DENVER-BRONCOS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="DENVER-BRONCOS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="DENVER-BRONCOS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(251,79,20,.16);
    }
    [data-nfl-team-card="KANSAS-CITY-CHIEFS"] .nfl-mode-tab.is-active{
      background:#E31837;border-bottom-color:#B0122C;color:#fff;
    }
    [data-nfl-team-card="KANSAS-CITY-CHIEFS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="KANSAS-CITY-CHIEFS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="KANSAS-CITY-CHIEFS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(227,24,55,.16);
    }
    [data-nfl-team-card="LAS-VEGAS-RAIDERS"] .nfl-mode-tab.is-active{
      background:#000000;border-bottom-color:#000000;color:#fff;
    }
    [data-nfl-team-card="LAS-VEGAS-RAIDERS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="LAS-VEGAS-RAIDERS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="LAS-VEGAS-RAIDERS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,0,0,.16);
    }
    [data-nfl-team-card="LOS-ANGELES-CHARGERS"] .nfl-mode-tab.is-active{
      background:#0080C6;border-bottom-color:#005F94;color:#fff;
    }
    [data-nfl-team-card="LOS-ANGELES-CHARGERS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="LOS-ANGELES-CHARGERS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="LOS-ANGELES-CHARGERS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,128,198,.16);
    }
    [data-nfl-team-card="ATLANTA-FALCONS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="ATLANTA-FALCONS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="ATLANTA-FALCONS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(167,25,48,.16);
    }
    [data-nfl-team-card="CAROLINA-PANTHERS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="CAROLINA-PANTHERS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="CAROLINA-PANTHERS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,133,202,.16);
    }
    [data-nfl-team-card="NEW-ORLEANS-SAINTS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="NEW-ORLEANS-SAINTS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="NEW-ORLEANS-SAINTS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(211,188,141,.28);
    }
    [data-nfl-team-card="TAMPA-BAY-BUCCANEERS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="TAMPA-BAY-BUCCANEERS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="TAMPA-BAY-BUCCANEERS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(213,10,10,.16);
    }
    [data-nfl-team-card="ARIZONA-CARDINALS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="ARIZONA-CARDINALS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="ARIZONA-CARDINALS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(151,35,63,.16);
    }
    [data-nfl-team-card="LA-RAMS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="LA-RAMS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="LA-RAMS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,53,148,.16);
    }
    [data-nfl-team-card="SAN-FRANCISCO-49ERS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="SAN-FRANCISCO-49ERS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="SAN-FRANCISCO-49ERS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(170,0,0,.16);
    }
    [data-nfl-team-card="SEATTLE-SEAHAWKS"][data-nfl-card-mode="su"] .nfl-col-su,
    [data-nfl-team-card="SEATTLE-SEAHAWKS"][data-nfl-card-mode="ats"] .nfl-col-ats,
    [data-nfl-team-card="SEATTLE-SEAHAWKS"][data-nfl-card-mode="ou"] .nfl-col-ou{
      background:rgba(0,34,68,.16);
    }

    /* Series .gt-pager outline inherits team accent (Marc thin outline) */
    [data-nfl-team-card="DALLAS-COWBOYS"] { --gt-accent: #003594; }
    [data-nfl-team-card="NY-GIANTS"] { --gt-accent: #0B2265; }
    [data-nfl-team-card="PHILADELPHIA-EAGLES"] { --gt-accent: #004C54; }
    [data-nfl-team-card="WASHINGTON-COMMANDERS"] { --gt-accent: #5A1414; }
    [data-nfl-team-card="CHICAGO-BEARS"] { --gt-accent: #0B162A; }
    [data-nfl-team-card="DETROIT-LIONS"] { --gt-accent: #0076B6; }
    [data-nfl-team-card="GREEN-BAY-PACKERS"] { --gt-accent: #203731; }
    [data-nfl-team-card="MINNESOTA-VIKINGS"] { --gt-accent: #4F2683; }
    [data-nfl-team-card="BUFFALO-BILLS"] { --gt-accent: #00338D; }
    [data-nfl-team-card="MIAMI-DOLPHINS"] { --gt-accent: #008E97; }
    [data-nfl-team-card="NEW-ENGLAND-PATRIOTS"] { --gt-accent: #002244; }
    [data-nfl-team-card="NEW-YORK-JETS"] { --gt-accent: #125740; }
    [data-nfl-team-card="BALTIMORE-RAVENS"] { --gt-accent: #241773; }
    [data-nfl-team-card="CINCINNATI-BENGALS"] { --gt-accent: #FB4F14; }
    [data-nfl-team-card="CLEVELAND-BROWNS"] { --gt-accent: #311D00; }
    [data-nfl-team-card="PITTSBURGH-STEELERS"] { --gt-accent: #000000; }
    [data-nfl-team-card="HOUSTON-TEXANS"] { --gt-accent: #03202F; }
    [data-nfl-team-card="INDIANAPOLIS-COLTS"] { --gt-accent: #002C5F; }
    [data-nfl-team-card="JACKSONVILLE-JAGUARS"] { --gt-accent: #006778; }
    [data-nfl-team-card="TENNESSEE-TITANS"] { --gt-accent: #0C2340; }
    [data-nfl-team-card="DENVER-BRONCOS"] { --gt-accent: #FB4F14; }
    [data-nfl-team-card="KANSAS-CITY-CHIEFS"] { --gt-accent: #E31837; }
    [data-nfl-team-card="LAS-VEGAS-RAIDERS"] { --gt-accent: #000000; }
    [data-nfl-team-card="LOS-ANGELES-CHARGERS"] { --gt-accent: #0080C6; }
    [data-nfl-team-card="ATLANTA-FALCONS"] { --gt-accent: #A71930; }
    [data-nfl-team-card="CAROLINA-PANTHERS"] { --gt-accent: #0085CA; }
    [data-nfl-team-card="NEW-ORLEANS-SAINTS"] { --gt-accent: #D3BC8D; }
    [data-nfl-team-card="TAMPA-BAY-BUCCANEERS"] { --gt-accent: #D50A0A; }
    [data-nfl-team-card="ARIZONA-CARDINALS"] { --gt-accent: #97233F; }
    [data-nfl-team-card="LA-RAMS"] { --gt-accent: #003594; }
    [data-nfl-team-card="SAN-FRANCISCO-49ERS"] { --gt-accent: #AA0000; }
    [data-nfl-team-card="SEATTLE-SEAHAWKS"] { --gt-accent: #002244; }

    @media (max-width: 767px) {
      .nfl-mode-tab{
        font-size:9px;
        min-height:32px;
        padding:4px 2px;
      }
    }
</style>

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix expert-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="breadcrumb-content">
                    <h2 class="sdexperts-text-air">NFLTouchDown</h2>
                    <div class="cfb-playoff-hero-shell" id="nfl-div-hero-shell">
                        @include('pages.nfl-touchdown-2026.division-branding')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end -->

<div class="container container-max-width-custom">

    <!--TABLE OF CONTENTS (hidden — hero strip handles division nav)-->
    <div class="hidden" aria-hidden="true">
        @include('pages.sub-sportsdata-table-contents-2026.sub-table-contents')
    </div>

    <!--VARIOUS COLOR TABLES-->
    <div class="bulk-various-color-table-wrapper board-grid-fluid">

        <!--#####################################################################-->
        <div class="column-span-every-division">
            @include('pages.nfl-touchdown-2026.division-header', [
                'stats' => $headerWingsData['one'] ?? null,
                'anchorId' => 'division_1',
                'bannerId' => 'nfl-banner-1',
                'divisionName' => 'NFC East',
                'scoreConfId' => 'nfc_east',
            ])
        </div>

        <!--BLUE TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.dallas-cowboys',['data' => $weatherData['dallas-cowboys'],
       'games'   => $games['dallas-cowboys'],'teamStats' => $teamStats['dallas-cowboys'],'situational' => $situational['dallas-cowboys'] ?? [], 'injuries' => $injuriesData['dallas-cowboys'] ?? null, 'margins' => $marginsData['dallas-cowboys'] ?? []])
        </div>

        <!--RED BLUE TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.ny-giants',['data' => $weatherData['ny-giants'],
       'games'   => $games['ny-giants'],'teamStats' => $teamStats['ny-giants'],'situational' => $situational['ny-giants'] ?? [], 'injuries' => $injuriesData['ny-giants'] ?? null, 'margins' => $marginsData['ny-giants'] ?? []])
        </div>

        <!--GREEN GREEN TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.PHILADELPHIA-EAGLES',['data' => $weatherData['PHILADELPHIA-EAGLES'],
       'games'   => $games['PHILADELPHIA-EAGLES'],'teamStats' => $teamStats['PHILADELPHIA-EAGLES'],'situational' => $situational['PHILADELPHIA-EAGLES'] ?? [], 'injuries' => $injuriesData['PHILADELPHIA-EAGLES'] ?? null, 'margins' => $marginsData['PHILADELPHIA-EAGLES'] ?? []])
        </div>

        <!--RED YELLOW TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.WASHINGTON-COMMANDERS',['data' => $weatherData['WASHINGTON-COMMANDERS'],
       'games'   => $games['WASHINGTON-COMMANDERS'],'teamStats' => $teamStats['WASHINGTON-COMMANDERS'],'situational' => $situational['WASHINGTON-COMMANDERS'] ?? [], 'injuries' => $injuriesData['WASHINGTON-COMMANDERS'] ?? null, 'margins' => $marginsData['WASHINGTON-COMMANDERS'] ?? []])
        </div>

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.nfl-touchdown-2026.division-header', [
                'stats' => $headerWingsData['two'] ?? null,
                'anchorId' => 'division_2',
                'bannerId' => 'nfl-banner-2',
                'divisionName' => 'NFC North',
                'scoreConfId' => 'nfc_north',
            ])
         </div>

        
        <!--orange-violet TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.CHICAGO-BEARS',['data' => $weatherData['CHICAGO-BEARS'],
       'games'   => $games['CHICAGO-BEARS'],'teamStats' => $teamStats['CHICAGO-BEARS'],'situational' => $situational['CHICAGO-BEARS'] ?? [], 'injuries' => $injuriesData['CHICAGO-BEARS'] ?? null, 'margins' => $marginsData['CHICAGO-BEARS'] ?? []])
        </div>

        <!--sky-blue TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.DETROIT-LIONS',['data' => $weatherData['DETROIT-LIONS'],
       'games'   => $games['DETROIT-LIONS'],'teamStats' => $teamStats['DETROIT-LIONS'],'situational' => $situational['DETROIT-LIONS'] ?? [], 'injuries' => $injuriesData['DETROIT-LIONS'] ?? null, 'margins' => $marginsData['DETROIT-LIONS'] ?? []])
        </div>

        <!--green-yellow TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.GREEN-BAY-PACKERS',['data' => $weatherData['GREEN-BAY-PACKERS'],
       'games'   => $games['GREEN-BAY-PACKERS'],'teamStats' => $teamStats['GREEN-BAY-PACKERS'],'situational' => $situational['GREEN-BAY-PACKERS'] ?? [], 'injuries' => $injuriesData['GREEN-BAY-PACKERS'] ?? null, 'margins' => $marginsData['GREEN-BAY-PACKERS'] ?? []])
        </div>

        <!--purple-yellow TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.MINNESOTA-VIKINGS',['data' => $weatherData['MINNESOTA-VIKINGS'],
       'games'   => $games['MINNESOTA-VIKINGS'],'teamStats' => $teamStats['MINNESOTA-VIKINGS'],'situational' => $situational['MINNESOTA-VIKINGS'] ?? [], 'injuries' => $injuriesData['MINNESOTA-VIKINGS'] ?? null, 'margins' => $marginsData['MINNESOTA-VIKINGS'] ?? []])
        </div>

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.nfl-touchdown-2026.division-header', [
                'stats' => $headerWingsData['three'] ?? null,
                'anchorId' => 'division_3',
                'bannerId' => 'nfl-banner-3',
                'divisionName' => 'NFC South',
                'scoreConfId' => 'nfc_south',
            ])
         </div>

        <!--red-black TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.ATLANTA-FALCONS',['data' => $weatherData['ATLANTA-FALCONS'],
       'games'   => $games['ATLANTA-FALCONS'],'teamStats' => $teamStats['ATLANTA-FALCONS'],'situational' => $situational['ATLANTA-FALCONS'] ?? [], 'injuries' => $injuriesData['ATLANTA-FALCONS'] ?? null, 'margins' => $marginsData['ATLANTA-FALCONS'] ?? []])
        </div>

        <!--sky-blue-black TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.CAROLINA-PANTHERS',['data' => $weatherData['CAROLINA-PANTHERS'],
       'games'   => $games['CAROLINA-PANTHERS'],'teamStats' => $teamStats['CAROLINA-PANTHERS'],'situational' => $situational['CAROLINA-PANTHERS'] ?? [], 'injuries' => $injuriesData['CAROLINA-PANTHERS'] ?? null, 'margins' => $marginsData['CAROLINA-PANTHERS'] ?? []])
        </div>

        <!--gold-black TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.NEW-ORLEANS-SAINTS',['data' => $weatherData['NEW-ORLEANS-SAINTS'],
       'games'   => $games['NEW-ORLEANS-SAINTS'],'teamStats' => $teamStats['NEW-ORLEANS-SAINTS'],'situational' => $situational['NEW-ORLEANS-SAINTS'] ?? [], 'injuries' => $injuriesData['NEW-ORLEANS-SAINTS'] ?? null, 'margins' => $marginsData['NEW-ORLEANS-SAINTS'] ?? []])
        </div>

        <!--red-brown TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.TAMPA-BAY-BUCANEERS',['data' => $weatherData['TAMPA-BAY-BUCANEERS'],
       'games'   => $games['TAMPA-BAY-BUCANEERS'],'teamStats' => $teamStats['TAMPA-BAY-BUCANEERS'],'situational' => $situational['TAMPA-BAY-BUCANEERS'] ?? [], 'injuries' => $injuriesData['TAMPA-BAY-BUCANEERS'] ?? null, 'margins' => $marginsData['TAMPA-BAY-BUCANEERS'] ?? []])
        </div>

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.nfl-touchdown-2026.division-header', [
                'stats' => $headerWingsData['four'] ?? null,
                'anchorId' => 'division_4',
                'bannerId' => 'nfl-banner-4',
                'divisionName' => 'NFC West',
                'scoreConfId' => 'nfc_west',
            ])
         </div>

        <!--light-gold-red TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.ARIZONA-CARDINALS',['data' => $weatherData['ARIZONA-CARDINALS'],
       'games'   => $games['ARIZONA-CARDINALS'],'teamStats' => $teamStats['ARIZONA-CARDINALS'],'situational' => $situational['ARIZONA-CARDINALS'] ?? [], 'injuries' => $injuriesData['ARIZONA-CARDINALS'] ?? null, 'margins' => $marginsData['ARIZONA-CARDINALS'] ?? []])
        </div>

        <!--light-blue-yellow TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.LA-RAMS',['data' => $weatherData['LA-RAMS'],
       'games'   => $games['LA-RAMS'],'teamStats' => $teamStats['LA-RAMS'],'situational' => $situational['LA-RAMS'] ?? [], 'injuries' => $injuriesData['LA-RAMS'] ?? null, 'margins' => $marginsData['LA-RAMS'] ?? []])
        </div>

        <!--dark-red-light-brown TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.SAN-FRANCISCO-49ERS',['data' => $weatherData['SAN-FRANCISCO-49ERS'],
       'games'   => $games['SAN-FRANCISCO-49ERS'],'teamStats' => $teamStats['SAN-FRANCISCO-49ERS'],'situational' => $situational['SAN-FRANCISCO-49ERS'] ?? [], 'injuries' => $injuriesData['SAN-FRANCISCO-49ERS'] ?? null, 'margins' => $marginsData['SAN-FRANCISCO-49ERS'] ?? []])
        </div>

        <!--light-green-dark-blue TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.SEATTLE-SEAHAWKS',['data' => $weatherData['SEATTLE-SEAHAWKS'],
       'games'   => $games['SEATTLE-SEAHAWKS'],'teamStats' => $teamStats['SEATTLE-SEAHAWKS'],'situational' => $situational['SEATTLE-SEAHAWKS'] ?? [], 'injuries' => $injuriesData['SEATTLE-SEAHAWKS'] ?? null, 'margins' => $marginsData['SEATTLE-SEAHAWKS'] ?? []])
        </div>

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.nfl-touchdown-2026.division-header', [
                'stats' => $headerWingsData['five'] ?? null,
                'anchorId' => 'division_5',
                'bannerId' => 'nfl-banner-5',
                'divisionName' => 'AFC East',
                'scoreConfId' => 'afc_east',
            ])
         </div>

        <!--light-red-light-blue TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.BUFFALO-BILLS',['data' => $weatherData['BUFFALO-BILLS'],
       'games'   => $games['BUFFALO-BILLS'],'teamStats' => $teamStats['BUFFALO-BILLS'],'situational' => $situational['BUFFALO-BILLS'] ?? [], 'injuries' => $injuriesData['BUFFALO-BILLS'] ?? null, 'margins' => $marginsData['BUFFALO-BILLS'] ?? []])
        </div>

        <!--light-blue-orange-blue-green TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.MIAMI-DOLPHINS',['data' => $weatherData['MIAMI-DOLPHINS'],
       'games'   => $games['MIAMI-DOLPHINS'],'teamStats' => $teamStats['MIAMI-DOLPHINS'],'situational' => $situational['MIAMI-DOLPHINS'] ?? [], 'injuries' => $injuriesData['MIAMI-DOLPHINS'] ?? null, 'margins' => $marginsData['MIAMI-DOLPHINS'] ?? []])
        </div>

        <!--dark-blue-light-red TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.NEW-ENGLAND-PATRIOTS',['data' => $weatherData['NEW-ENGLAND-PATRIOTS'],
       'games'   => $games['NEW-ENGLAND-PATRIOTS'],'teamStats' => $teamStats['NEW-ENGLAND-PATRIOTS'],'situational' => $situational['NEW-ENGLAND-PATRIOTS'] ?? [], 'injuries' => $injuriesData['NEW-ENGLAND-PATRIOTS'] ?? null, 'margins' => $marginsData['NEW-ENGLAND-PATRIOTS'] ?? []])
        </div>

        <!--medium-green TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.NEW-YORK-JETS',['data' => $weatherData['NEW-YORK-JETS'],
       'games'   => $games['NEW-YORK-JETS'],'teamStats' => $teamStats['NEW-YORK-JETS'],'situational' => $situational['NEW-YORK-JETS'] ?? [], 'injuries' => $injuriesData['NEW-YORK-JETS'] ?? null, 'margins' => $marginsData['NEW-YORK-JETS'] ?? []])
        </div>

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.nfl-touchdown-2026.division-header', [
                'stats' => $headerWingsData['six'] ?? null,
                'anchorId' => 'division_6',
                'bannerId' => 'nfl-banner-6',
                'divisionName' => 'AFC North',
                'scoreConfId' => 'afc_north',
            ])
         </div>

        <!--light-brown-light-purple TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.BALTIMORE-RAVENS',['data' => $weatherData['BALTIMORE-RAVENS'],
       'games'   => $games['BALTIMORE-RAVENS'],'teamStats' => $teamStats['BALTIMORE-RAVENS'],'situational' => $situational['BALTIMORE-RAVENS'] ?? [], 'injuries' => $injuriesData['BALTIMORE-RAVENS'] ?? null, 'margins' => $marginsData['BALTIMORE-RAVENS'] ?? []])
        </div>

        <!--light-orange-with-dark-color TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.CINCINNATI-BENGALS',['data' => $weatherData['CINCINNATI-BENGALS'],
       'games'   => $games['CINCINNATI-BENGALS'],'teamStats' => $teamStats['CINCINNATI-BENGALS'],'situational' => $situational['CINCINNATI-BENGALS'] ?? [], 'injuries' => $injuriesData['CINCINNATI-BENGALS'] ?? null, 'margins' => $marginsData['CINCINNATI-BENGALS'] ?? []])
        </div>

        <!--pure-orange-with-dark-color TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.CLEVELAND-BROWNS',['data' => $weatherData['CLEVELAND-BROWNS'],
       'games'   => $games['CLEVELAND-BROWNS'],'teamStats' => $teamStats['CLEVELAND-BROWNS'],'situational' => $situational['CLEVELAND-BROWNS'] ?? [], 'injuries' => $injuriesData['CLEVELAND-BROWNS'] ?? null, 'margins' => $marginsData['CLEVELAND-BROWNS'] ?? []])
        </div>

        <!--pure-yellow-with-black-color TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.PITTSBURGH-STEELERS',['data' => $weatherData['PITTSBURGH-STEELERS'],
       'games'   => $games['PITTSBURGH-STEELERS'],'teamStats' => $teamStats['PITTSBURGH-STEELERS'],'situational' => $situational['PITTSBURGH-STEELERS'] ?? [], 'injuries' => $injuriesData['PITTSBURGH-STEELERS'] ?? null, 'margins' => $marginsData['PITTSBURGH-STEELERS'] ?? []])
        </div>

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.nfl-touchdown-2026.division-header', [
                'stats' => $headerWingsData['seven'] ?? null,
                'anchorId' => 'division_7',
                'bannerId' => 'nfl-banner-7',
                'divisionName' => 'AFC South',
                'scoreConfId' => 'afc_south',
            ])
         </div>

        <!--pure-dark-purple-with-crimson-red TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.HOUSTON-TEXANS',['data' => $weatherData['HOUSTON-TEXANS'],
       'games'   => $games['HOUSTON-TEXANS'],'teamStats' => $teamStats['HOUSTON-TEXANS'],'situational' => $situational['HOUSTON-TEXANS'] ?? [], 'injuries' => $injuriesData['HOUSTON-TEXANS'] ?? null, 'margins' => $marginsData['HOUSTON-TEXANS'] ?? []])
        </div>

        <!--pure-slight-blue-with-slight-grey TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.INDIANAPOLIS-COLTS',['data' => $weatherData['INDIANAPOLIS-COLTS'],
       'games'   => $games['INDIANAPOLIS-COLTS'],'teamStats' => $teamStats['INDIANAPOLIS-COLTS'],'situational' => $situational['INDIANAPOLIS-COLTS'] ?? [], 'injuries' => $injuriesData['INDIANAPOLIS-COLTS'] ?? null, 'margins' => $marginsData['INDIANAPOLIS-COLTS'] ?? []])
        </div>

        <!--golden-with-blue-green-black TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.JACKSONVILLE-JAGUARS',['data' => $weatherData['JACKSONVILLE-JAGUARS'],
       'games'   => $games['JACKSONVILLE-JAGUARS'],'teamStats' => $teamStats['JACKSONVILLE-JAGUARS'],'situational' => $situational['JACKSONVILLE-JAGUARS'] ?? [], 'injuries' => $injuriesData['JACKSONVILLE-JAGUARS'] ?? null, 'margins' => $marginsData['JACKSONVILLE-JAGUARS'] ?? []])
        </div>

        <!--crimson-dark-bluey TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.TENNESSEE-TITANS',['data' => $weatherData['TENNESSEE-TITANS'],
       'games'   => $games['TENNESSEE-TITANS'],'teamStats' => $teamStats['TENNESSEE-TITANS'],'situational' => $situational['TENNESSEE-TITANS'] ?? [], 'injuries' => $injuriesData['TENNESSEE-TITANS'] ?? null, 'margins' => $marginsData['TENNESSEE-TITANS'] ?? []])
        </div>

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.nfl-touchdown-2026.division-header', [
                'stats' => $headerWingsData['eight'] ?? null,
                'anchorId' => 'division_8',
                'bannerId' => 'nfl-banner-8',
                'divisionName' => 'AFC West',
                'scoreConfId' => 'afc_west',
            ])
         </div>

        <!--crimson-orange-with-darky-blue TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.DENVER-BRONCOS',['data' => $weatherData['DENVER-BRONCOS'],
       'games'   => $games['DENVER-BRONCOS'],'teamStats' => $teamStats['DENVER-BRONCOS'],'situational' => $situational['DENVER-BRONCOS'] ?? [], 'injuries' => $injuriesData['DENVER-BRONCOS'] ?? null, 'margins' => $marginsData['DENVER-BRONCOS'] ?? []])
        </div>

        <!--crimson-yellow-crimson-red TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.KANSAS-CITY-CHIEFS',['data' => $weatherData['KANSAS-CITY-CHIEFS'],
       'games'   => $games['KANSAS-CITY-CHIEFS'],'teamStats' => $teamStats['KANSAS-CITY-CHIEFS'],'situational' => $situational['KANSAS-CITY-CHIEFS'] ?? [], 'injuries' => $injuriesData['KANSAS-CITY-CHIEFS'] ?? null, 'margins' => $marginsData['KANSAS-CITY-CHIEFS'] ?? []])
        </div>

        <!--blue-light-gray-with-darker TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.LAS-VEGAS-RAIDERS',['data' => $weatherData['LAS-VEGAS-RAIDERS'],
       'games'   => $games['LAS-VEGAS-RAIDERS'],'teamStats' => $teamStats['LAS-VEGAS-RAIDERS'],'situational' => $situational['LAS-VEGAS-RAIDERS'] ?? [], 'injuries' => $injuriesData['LAS-VEGAS-RAIDERS'] ?? null, 'margins' => $marginsData['LAS-VEGAS-RAIDERS'] ?? []])
        </div>

        <!--yellow-orange-with-blueish TABLE COLOR-->
        <div class="nfl-team-bundle">
        @include('pages.sub-tables-2026_dynamic.LOS-ANGELES-CHARGERS',['data' => $weatherData['LOS-ANGELES-CHARGERS'],
       'games'   => $games['LOS-ANGELES-CHARGERS'],'teamStats' => $teamStats['LOS-ANGELES-CHARGERS'],'situational' => $situational['LOS-ANGELES-CHARGERS'] ?? [], 'injuries' => $injuriesData['LOS-ANGELES-CHARGERS'] ?? null, 'margins' => $marginsData['LOS-ANGELES-CHARGERS'] ?? []])
        </div>

    </div>

    <!--SPORTS DATA SCHEDULE TABLES-->
    @include('pages.sub-sportsdata-schedule-2026.sportsdata-schedule')
</div>

<script>
/* Trims each card's schedule to the next game, and removes repeats from the
 * ATS SERIES list below it.
 *
 * Takes a scope so it can be re-run over a single card. It used to run only
 * on DOMContentLoaded, which was fine until the board began swapping cards in
 * place: fresh markup arrives with every row showing, and a card that updated
 * would suddenly list its whole season twice - once in the schedule and again
 * in the series table. */
function applyScheduleFilter(scope) {
    var today = new Date();
    today.setHours(0, 0, 0, 0);

    (scope || document).querySelectorAll('.table_ou').forEach(function (table) {
        var nextFound = false;
        var inAtsSection = false;

        var seenAts = {};
        table.querySelectorAll('tbody tr').forEach(function (row) {
            /* Once we hit the ATS SERIES header, stop G1 filtering */
            if (row.textContent.indexOf('ATS SERIES') !== -1) {
                inAtsSection = true;
                return;
            }
            /* ATS section: deduplicate rows with same opponent+date */
            if (inAtsSection) {
                var key = (row.cells[0] ? row.cells[0].textContent.trim() : '') + '|' +
                          (row.cells[2] ? row.cells[2].textContent.trim() : '');
                if (key !== '|') {
                    if (seenAts[key]) { row.style.display = 'none'; return; }
                    seenAts[key] = true;
                }
                return;
            }

            /* G1 schedule section: hide future games beyond the next one */
            /* NFL columns: SITE/FOE | RVNG | DATE | ... so date is cells[2] */
            var dateCell = row.cells[2];
            if (!dateCell) return;
            var parts = dateCell.textContent.trim().split('/');
            if (parts.length < 2) return;
            var m = parseInt(parts[0], 10), d = parseInt(parts[1], 10);
            if (isNaN(m) || isNaN(d)) return;
            var yr = m <= 7 ? 2027 : 2026;
            if (new Date(yr, m - 1, d) >= today) {
                if (!nextFound) {
                    nextFound = true;
                } else {
                    row.style.display = 'none';
                }
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', function () { applyScheduleFilter(document); });
</script>
<script src="{{ asset('js/modules/cfb-playoffs/banner-stats.js') }}?v=2"></script>
<script src="{{ asset('js/modules/cfb-playoffs/scoreboard-carousel.js') }}?v=7"></script>
<script src="{{ asset('js/modules/nfl-touchdown/division-nav.js') }}?v=1"></script>
<script src="{{ asset('js/modules/nfl-touchdown/page-mode.js') }}?v=2"></script>

{{--
  Live data watch.

  The board costs about five seconds and 168 queries to build, and the feed
  writes a few times a day, so it is not worth rebuilding on a timer. This
  polls a stamp endpoint instead - one query, about thirty bytes - and only
  acts when something has actually changed.

  A change while the tab is in the background reloads straight away, so the
  board is current when you come back to it. A change while you are looking at
  it offers a refresh rather than pulling the page out from under you: the
  reload is slow and would reset the G1/G2/G3 tabs and your scroll position.
--}}
<style>
  .nfl-live-banner{
    position:fixed;left:50%;bottom:20px;transform:translateX(-50%) translateY(140%);
    z-index:2000;display:flex;align-items:center;gap:14px;
    padding:11px 16px;border-radius:10px;
    background:#0b2545;color:#fff;
    font:600 14px/1.2 Inter,Arial,sans-serif;
    box-shadow:0 8px 24px rgba(0,0,0,.28);
    transition:transform .28s ease;
  }
  .nfl-live-banner.is-up{transform:translateX(-50%) translateY(0);}
  .nfl-live-banner button{
    appearance:none;border:0;cursor:pointer;
    padding:7px 14px;border-radius:7px;
    background:#FF6B2C;color:#fff;font:700 13px/1 Inter,Arial,sans-serif;
    /* Comfortable tap target on a phone. */
    min-height:34px;
  }
  .nfl-live-banner button:hover{background:#e85c1f;}

  /* Live scoring, matching the odds board.

     The card belongs to one team, and its PF-PA cell reads that team's points
     first - so "34-13" means ahead and "13-34" means behind. The resting
     colour says which: leading orange, trailing black, so the state of a game
     reads without comparing the two numbers.

     A score that moves flashes its opposite colour and settles back over five
     seconds. They run in opposite directions because flashing the resting
     colour would be invisible on a cell already wearing it. */
  .score-lead  { color: #FF6B00; }
  .score-trail { color: #1a1a1a; }

  @keyframes scoreFlashLead {
    0%   { color: #1a1a1a; background: rgba(26,26,26,0.10); }
    40%  { color: #1a1a1a; background: rgba(26,26,26,0.10); }
    100% { color: #FF6B00; background: transparent; }
  }
  @keyframes scoreFlashTrail {
    0%   { color: #FF6B00; background: rgba(255,107,0,0.15); }
    40%  { color: #FF6B00; background: rgba(255,107,0,0.15); }
    100% { color: #1a1a1a; background: transparent; }
  }

  .score-lead.score-updated  { animation: scoreFlashLead  5s ease-out forwards; }
  .score-trail.score-updated { animation: scoreFlashTrail 5s ease-out forwards; }
  /* Level scores are neither ahead nor behind, so they keep the plain flash. */
  .score-updated:not(.score-lead):not(.score-trail) {
    animation: scoreFlashTrail 5s ease-out forwards;
  }

  @media (prefers-reduced-motion: reduce) {
    .score-updated { animation: none; background: rgba(255,107,0,0.15); }
  }
</style>

<div class="nfl-live-banner" id="nflLiveBanner" role="status" aria-live="polite">
  <span id="nflLiveText">New odds and scores are in.</span>
  <button type="button" id="nflLiveRefresh" hidden>Refresh</button>
</div>

<script>
(function () {
    const URL_ = @json(route('nfl2026.version'));
    // The stamp this HTML was built from, computed by the same method the
    // endpoint uses so the two cannot disagree.
    let seen = @json(\App\Http\Controllers\NfltouchdownManageController::nfl2026Stamp());

    const EVERY_MS = 45000;
    const banner = document.getElementById('nflLiveBanner');
    const bannerText = document.getElementById('nflLiveText');
    const refreshBtn = document.getElementById('nflLiveRefresh');
    let busy = false;

    refreshBtn.addEventListener('click', () => location.reload());

    function toast(message, offerReload) {
        bannerText.textContent = message;
        refreshBtn.hidden = ! offerReload;
        banner.classList.add('is-up');
        if (! offerReload) {
            setTimeout(() => banner.classList.remove('is-up'), 3200);
        }
    }

    /** A card's team, read off the first tagged element inside it. */
    function keyOf(bundle) {
        return bundle.querySelector('[data-nfl-team-card]')?.dataset.nflTeamCard || null;
    }

    /** Which of the G1/G2/G3 tabs is showing, so a swap can put it back. */
    function activeTab(bundle) {
        const tabs = [...bundle.querySelectorAll('[onclick^="toggleColumns"]')];
        const i = tabs.findIndex(t => t.classList.contains('is-active'));

        return i < 0 ? 0 : i;
    }

    /**
     * A score on these cards is the PF-PA cell, "34-13". Nothing else in the
     * row takes that shape - SU is a letter, the line is signed, RVNG is a
     * code, OU carries a word - so the shape identifies the cell without
     * depending on which column it sits in.
     */
    function isScore(text) {
        return /^\d{1,3}\s*-\s*\d{1,3}$/.test(text);
    }

    /**
     * Every scheduled game in a card, keyed by foe and date.
     *
     * Keyed rather than indexed because a card's rows shift as the season
     * fills in, and comparing by position would then read every later row as
     * changed.
     */
    function readScores(bundle) {
        const map = {};
        bundle.querySelectorAll('tr').forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 5) { return; }
            const key = cells[0].textContent.trim() + '|' + cells[2].textContent.trim();
            map[key] = [...cells].map(c => c.textContent.trim());
        });

        return map;
    }

    /**
     * Colour every score by whether this card's team is ahead in that game.
     *
     * The cell reads the card team's points first, so "34-13" is ahead and
     * "13-34" is behind - the pair carries the comparison on its own, which
     * is why these cards need no second row to measure against. Level scores
     * are neither, and keep the plain treatment.
     *
     * Runs on load and again on every swapped card, so the colours are never
     * missing and never stale after a result lands.
     */
    function markScoreState(scope) {
        (scope || document).querySelectorAll('td').forEach(cell => {
            const text = cell.textContent.trim();
            if (! isScore(text)) { return; }

            const parts = text.split('-');
            const pf = parseInt(parts[0], 10);
            const pa = parseInt(parts[1], 10);

            cell.classList.remove('score-lead', 'score-trail');
            if (pf === pa) { return; }
            cell.classList.add(pf > pa ? 'score-lead' : 'score-trail');
        });
    }

    /* ---- Line movement, mirroring the odds board --------------------------
     *
     * The Live Odds panel prints one row of five figures - Open, Last Hour,
     * Current, 1st Half, M Line - for this card's next or current game. A
     * figure that changed on the last refresh gets a caret in front of it.
     *
     * Position is a safe key here, unlike on the board: there is exactly one
     * row and the five columns are fixed. What is not safe is assuming the
     * row still describes the same fixture, so the footer - "vs Opponent" and
     * the date - is captured with the values and compared first. When a card
     * rolls on to the next game its numbers change completely, and that is a
     * new fixture rather than a market that moved.
     * -------------------------------------------------------------------- */

    /** The figure alone, with any caret from an earlier pass taken out. */
    function oddsCellText(el) {
        const clone = el.cloneNode(true);
        clone.querySelectorAll('.odds-move').forEach(m => m.remove());

        return clone.textContent.trim();
    }

    function readOdds(bundle) {
        const vals = bundle.querySelector('.gt-odds-vals');
        if (! vals) { return null; }

        const foot = bundle.querySelector('.gt-odds-foot');

        return {
            game:  foot ? foot.textContent.trim() : '',
            cells: [...vals.querySelectorAll('span')].map(oddsCellText)
        };
    }

    /**
     * A line as a number, so two of them can be ranked.
     *
     * Three notations come off first: the feed writes a half point as a
     * trailing apostrophe, so "-3'" is -3.5 and sorts below -3; totals arrive
     * with an o/u prefix; a pick 'em is zero. The card also prints an em dash
     * for a missing value. Anything else unreadable returns null, which the
     * caller reports as changed with no direction rather than guessing one.
     */
    function oddsValue(text) {
        let t = String(text).trim().replace(/^[ou]/i, '');

        if (t === '' || t === '—' || /^n\/a$/i.test(t)) { return null; }
        if (/^pk$/i.test(t)) { return 0; }

        const half = /'$/.test(t);
        t = t.replace(/'$/, '');

        if (! /^[+-]?\d+(\.\d+)?$/.test(t)) { return null; }

        const n = parseFloat(t);

        return half ? (n < 0 ? n - 0.5 : n + 0.5) : n;
    }

    /**
     * Mark the figures that moved on this refresh, and only those.
     *
     * Existing carets are cleared first, so a marker always means "moved on
     * the last update" and ages out by itself - no timers, and nothing left
     * over from a move several refreshes ago.
     */
    function markOddsMoves(bundle, before) {
        bundle.querySelectorAll('.odds-move').forEach(el => el.remove());
        if (! before) { return; }

        const vals = bundle.querySelector('.gt-odds-vals');
        if (! vals) { return; }

        const foot = bundle.querySelector('.gt-odds-foot');
        if ((foot ? foot.textContent.trim() : '') !== before.game) { return; }

        [...vals.querySelectorAll('span')].forEach((span, i) => {
            const now = oddsCellText(span);
            const was = before.cells[i];
            if (was === undefined || now === was) { return; }

            const a = oddsValue(was);
            const b = oddsValue(now);

            let glyph, cls, label;
            if (a === null || b === null || a === b) {
                glyph = '•'; cls = 'odds-move-flat'; label = 'line changed';
            } else if (b > a) {
                glyph = '▲'; cls = 'odds-move-up';   label = 'line up from ' + was;
            } else {
                glyph = '▼'; cls = 'odds-move-down'; label = 'line down from ' + was;
            }

            const mark = document.createElement('span');
            mark.className = 'odds-move ' + cls;
            mark.title = label;
            mark.textContent = glyph + ' ';
            span.insertBefore(mark, span.firstChild);
        });
    }

    /** Flash only the scores that moved, on a card that was already showing. */
    function flashScores(bundle, before) {
        bundle.querySelectorAll('tr').forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 5) { return; }

            const was = before[cells[0].textContent.trim() + '|' + cells[2].textContent.trim()];
            if (! was) { return; }   // a fixture that was not on the card before

            cells.forEach((cell, i) => {
                const now = cell.textContent.trim();
                if (isScore(now) && now !== was[i]) {
                    cell.classList.add('score-updated');
                }
            });
        });
    }

    /**
     * Put a swapped card's tab strip back the way the reader left it.
     *
     * The strip's own click handling is delegated on document, so it keeps
     * working across a swap - but two things do not survive one. The open tab
     * resets to the server default, and the schedule table's paging is set up
     * once on DOMContentLoaded, so a fresh table would show every row at once
     * with the wrong dots. Weather is cached per team for this page load, so
     * restoring the Weather tab reuses that paint — no refetch on board poll.
     */
    function restorePanel(bundle, gtKey) {
        if (gtKey) {
            const tab = bundle.querySelector('.gt-tab[data-gt-tab="' + gtKey + '"]');
            const wrap = tab && tab.closest('.gt-wrap');
            if (tab && wrap) {
                wrap.setAttribute('data-gt-silent-tab', '1');
                try { tab.click(); }
                finally { wrap.removeAttribute('data-gt-silent-tab'); }
            }
        }
        if (typeof gtRenderPage === 'function') {
            bundle.querySelectorAll('.gt-sched[data-gt-page-size]')
                .forEach(table => gtRenderPage(table, 0));
        }
        // Fresh markup arrives with every schedule row showing. Without this
        // the card lists its whole season twice - once as the schedule, again
        // as the series table.
        if (typeof applyScheduleFilter === 'function') {
            applyScheduleFilter(bundle);
        }
    }

    /**
     * Replace only the cards whose markup actually differs.
     *
     * Swapping all thirty-two would throw away the open tab on cards that did
     * not change, and most updates touch a handful of games. Comparing first
     * keeps the disturbance to the cards that genuinely moved.
     */
    function applyCards(doc) {
        const incoming = new Map();
        doc.querySelectorAll('.nfl-team-bundle').forEach(b => {
            const k = keyOf(b);
            if (k) { incoming.set(k, b); }
        });

        let changed = 0;

        document.querySelectorAll('.nfl-team-bundle').forEach(mine => {
            const fresh = incoming.get(keyOf(mine));
            if (! fresh) { return; }

            // The card's own <script> blocks defined their toggle function on
            // first load and are already global; re-inserting them as inert
            // text would only add noise. Keep JSON data islands though (the
            // Score Buzz board's .sbb-data) — stripping them leaves the
            // re-initialized board with no games to render.
            fresh.querySelectorAll('script:not([type="application/json"])').forEach(s => s.remove());

            if (fresh.innerHTML === mine.innerHTML) { return; }

            const tab = activeTab(mine);
            // Which of Weather | Injuries | Synopsis | Live Odds | Schedule
            // the reader had open. Fresh markup always arrives on the server's
            // default, so without this a card update would bounce them back to
            // Live Odds mid-read.
            const gtKey = mine.querySelector('.gt-tab.is-active')?.getAttribute('data-gt-tab') || null;
            // Client-painted weather is never in the server HTML — snapshot it
            // so odds refresh does not wipe / flicker the caramel vane.
            const wxSnap = (function () {
                const wrap = mine.querySelector('.gt-wrap');
                const box = wrap && document.getElementById(wrap.getAttribute('data-gt-weather-box') || '');
                if (!box || !box.querySelector('.gt-wx')) { return null; }
                return {
                    html: box.innerHTML,
                    loaded: wrap.getAttribute('data-gt-weather-loaded') === '1',
                    expanded: !!box.querySelector('.gt-wx.is-expanded'),
                };
            })();
            const beforeScores = readScores(mine);
            const beforeOdds   = readOdds(mine);

            mine.innerHTML = fresh.innerHTML;

            // Clicking runs the card's existing handler, which both restores
            // the tab and re-applies the show/hide the fresh markup lacks.
            const tabs = mine.querySelectorAll('[onclick^="toggleColumns"]');
            (tabs[tab] || tabs[0])?.click();

            restorePanel(mine, gtKey);
            if (wxSnap) {
                const wrap = mine.querySelector('.gt-wrap');
                const box = wrap && document.getElementById(wrap.getAttribute('data-gt-weather-box') || '');
                if (wrap && box) {
                    box.innerHTML = wxSnap.html;
                    if (wxSnap.loaded) { wrap.setAttribute('data-gt-weather-loaded', '1'); }
                    // Fresh .gt-mtg-src may have newer Live/LAST MTG — clear
                    // the painted slot and re-slot from the new source node.
                    const slot = box.querySelector('[data-gt-wx-mtg-slot]');
                    const sleeves = box.querySelector('.gt-wx-sleeves');
                    if (slot) { slot.innerHTML = ''; }
                    if (sleeves) { sleeves.classList.remove('has-mtg'); }
                    if (typeof gtPlaceMatchup === 'function') { gtPlaceMatchup(wrap, box); }
                    if (typeof gtApplyWxMeta === 'function') { gtApplyWxMeta(wrap, box); }
                    const wx = box.querySelector('.gt-wx');
                    const wtab = mine.querySelector('.gt-tab[data-gt-tab="weather"]');
                    if (wxSnap.expanded && wx) {
                        wx.classList.add('is-expanded');
                        if (wtab) { wtab.setAttribute('aria-expanded', 'true'); }
                    }
                }
            }
            // The Score Buzz board renders its body client-side; the fresh
            // markup arrives empty, so re-init the boards in this swapped card.
            if (window.__gtSbbInit) { window.__gtSbbInit(mine); }
            // Resting colours first: the flash direction is chosen by which
            // of the two a cell is wearing.
            markScoreState(mine);
            flashScores(mine, beforeScores);
            markOddsMoves(mine, beforeOdds);
            changed++;
        });

        return changed;
    }

    async function refreshBoard() {
        const res = await fetch(window.location.href, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            cache: 'no-store',
        });
        if (! res.ok) { throw new Error('board fetch ' + res.status); }

        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
        if (! doc.querySelector('.nfl-team-bundle')) { throw new Error('no cards in response'); }

        return applyCards(doc);
    }

    async function check() {
        if (busy) { return; }
        try {
            const res = await fetch(URL_, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                cache: 'no-store',
            });
            if (! res.ok) { return; }

            const { stamp } = await res.json();
            if (! stamp || stamp === seen) { return; }

            busy = true;
            const changed = await refreshBoard();
            seen = stamp;

            if (changed > 0) {
                toast(changed === 1 ? '1 card updated' : changed + ' cards updated', false);
            }
        } catch (e) {
            // Rebuilding in place failed - say so and let the reader reload,
            // rather than leaving them on a board that is quietly out of date.
            toast('New data is in, but the board could not update itself.', true);
        } finally {
            busy = false;
        }
    }

    // Colour what the server already rendered. This script sits at the end of
    // the body, so the cards are in the page by now.
    markScoreState(document);

    setInterval(check, EVERY_MS);
    // Coming back to the tab is exactly when a stale board is most obvious.
    document.addEventListener('visibilitychange', () => { if (! document.hidden) { check(); } });
})();
</script>

@endsection