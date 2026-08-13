@extends('layouts.default')
@section('content')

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
    .tendecies-purple-yellow-auburn-wrapper-table-between-inside,
    .border-purple-yellow-auburn-solid-header-between-white-inside,
    .tendecies-purple-yellow-floridagators-wrapper-table-between-inside,
    .border-purple-yellow-floridagators-solid-header-between-white-inside,
    .tendecies-purple-yellow-scarolina-wrapper-table-between-inside,
    .border-purple-yellow-scarolina-solid-header-between-white-inside,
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
    .border-yellow-orange-with-blueish-solid-header-between-white-inside{
        display: grid !important;
        grid-template-columns: 70px 1fr !important;
        /* gap: 10px !important; */
        white-space: nowrap;
    }

    

    .border-blue-solid-header .fourteen-px, .border-red-solid-header .fourteen-px, .border-dark-light-green-solid-header .fourteen-px, .border-red-yellow-solid-header .fourteen-px, .border-orange-violet-solid-header .fourteen-px, .border-sky-blue-solid-header .fourteen-px, .border-green-yellow-solid-header .fourteen-px, .border-purple-yellow-solid-header .fourteen-px, .border-red-black-solid-header .fourteen-px, .border-sky-blue-black-solid-header .fourteen-px, .border-gold-black-solid-header .fourteen-px, .border-red-brown-solid-header .fourteen-px, .border-light-gold-red-solid-header .fourteen-px, .border-light-blue-yellow-solid-header .fourteen-px, .border-dark-red-light-brown-solid-header .fourteen-px, .border-light-green-dark-blue-solid-header .fourteen-px, .border-light-red-light-blue-solid-header .fourteen-px, .border-light-blue-orange-blue-green-solid-header .fourteen-px, .border-dark-blue-light-red-solid-header .fourteen-px, .border-medium-green-solid-header .fourteen-px, 
    .border-medium-green-solid-header .fourteen-px,
    .border-purple-yellow-auburn-solid-header .fourteen-px,
    .border-purple-yellow-floridagators-solid-header .fourteen-px,
    .border-purple-yellow-scarolina-solid-header .fourteen-px,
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
    .border-yellow-orange-with-blueish-solid-header .fourteen-px,.border-orange-violet-solid-header-misso .fourteen-px,.border-orange-violet-solid-header-lsu .fourteen-px,
    .border-light-red-light-blue-solid-header-clemson .fourteen-px,.border-light-red-light-blue-solid-header-tennesse .fourteen-px,.border-light-red-light-blue-solid-header-wildcats .fourteen-px
    ,.border-light-red-light-blue-solid-header-oklahoma-st .fourteen-px ,.border-dark-red-light-brown-solid-header-texas-a-m .fourteen-px
    ,.border-dark-red-light-brown-solid-header-arizona-w .fourteen-px ,.border-dark-red-light-brown-solid-header-nc-st .fourteen-px
    ,.border-dark-red-light-brown-solid-header-usc-t .fourteen-px ,.border-dark-red-light-brown-solid-header-kansas-j .fourteen-px
    ,.border-dark-red-light-brown-solid-header-iowa .fourteen-px,.border-light-red-light-blue-solid-header-boise .fourteen-px,.border-light-red-light-blue-solid-header-byu .fourteen-px
    ,.border-light-red-light-blue-solid-header-ill .fourteen-px,.border-light-red-light-blue-solid-header-indiana .fourteen-px,.border-light-red-light-blue-solid-header-iowa-st .fourteen-px,.border-light-red-light-blue-solid-header-pitt .fourteen-px
    ,.border-dark-red-light-brown-solid-header-arizona-st .fourteen-px  ,.border-dark-red-light-brown-solid-header-smu .fourteen-px
    ,.border-dark-red-light-brown-solid-header-texastech .fourteen-px
    ,.border-dark-red-light-brown-solid-header-unlv .fourteen-px
    ,.border-dark-red-light-brown-solid-header-memphis .fourteen-px
    ,.border-dark-red-light-brown-solid-header-georgiatech .fourteen-px{
        font-size: 13px !important;
    }

    .blue-solid-table h6{
        /* font-size: 14px !important; */
    }

    .title_align{
        display: flex;    align-items: center;    flex-direction: column;    justify-content: center;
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
            font-size: 13px !important;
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
        
        /* .dark-light-green-solid-table {
            grid-area: 2;
        } */

        
        /* First Four - TEXAS, PENN-ST, GEORGIA, OHIO-STATE */
        .dark-red-light-brown-table {
            grid-area: 3;
        }
        
        .red-brown-table {
            grid-area: 5;
        }
        .dark-light-green-table {
            grid-area: 7;
        }
        .purple-yellow-table {
            grid-area: 9;
        }

        /* Knockin on the Door - CLEMSON, LSU, MIAMI FL, NOTRE DAME */
        .light-red-light-blue-table-clemson {
            grid-area: 12;
        }
        .orange-violet-table-lsu {
            grid-area: 14;
        }
        .orange-violet-table {
            grid-area: 16;
        }
        .red-black-table {
            grid-area: 18;
        }

        /* Last Four - ALABAMA, S CAROLINA, TEXAS AM, OREGON */
        .blue-table {
            grid-area: 21;
        }
        .gold-black-table {
            grid-area: 23;
        }
        .purple-yellow-scarolina-table-scarolina {
            grid-area: 25;
        }
        .dark-red-light-brown-table-texas-a-m {
            grid-area: 27;
        }

        /* Dirty Dozen - First Six - SMU, FLORIDA, BYU, ILLINOIS, KANSAS ST, MICHIGAN */
        .dark-red-light-brown-table-smu {
            grid-area: 30;
        }
        .purple-yellow-floridagators-table-floridagators {
            grid-area: 32;
        }
        
        .light-red-light-blue-table-wildcats {
            grid-area: 34;
        }
        
        .red-yellow-table {
            grid-area: 36;
        }
        .light-red-light-blue-table-byu {
            grid-area: 38;
        }
        .light-red-light-blue-table-ill {
            grid-area: 40;
        }

        /* Dirty Dozen - Second Six - IOWA, MISSOURI, OKLAHOMA, AUBURN, USC, ARIZONA ST */
        .dark-red-light-brown-table-iowa {
            grid-area: 43;
        }
        .orange-violet-table-misso {
            grid-area: 45;
        }
        .sky-blue-black-table {
            grid-area: 47;
        }
        .purple-yellow-auburn-table-auburn{
            grid-area: 49;
        }
        
        .dark-red-light-brown-table-usc-t {
            grid-area: 51;
        }
        .dark-red-light-brown-table-arizona-st {
            grid-area: 53;
        }

        .first-col{
   width: 40% !important;
}
.second-col{
   width: 30%;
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

    @media only screen and (max-width: 425px){
.every-division-column-middle {
    background-size: cover !important;
}
.justify-content-evenly{

}
}

  .table_ou tr td:nth-child(7) {
    text-align: left !important;    
    padding: 0px 10px !important;
}
.vertical-line-custom {
    height: 58px !important;
}
.d-flex-col-one-inside{
    padding:4px 0px;
}
.first-col{
   width: 30%;
}
.second-col{
   width: 40%;
}
.custom-gap-division {
    margin-top: 5px !important;
    margin-bottom: 5px !important;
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
        #doublebox{
            width: 100% !important;
        }
        
    }

    /* Mobile optimization for Q1 Tendencies section */
    @media (max-width: 768px) {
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

    /* Hide table of contents when collapsed */
    .table-of-contents-grid.collapsible-content.collapsed {
        display: none !important;
    }

    /* Per-team card SU / ATS / OU mode */
    .cfb-mode-selector{
      display:flex;align-items:stretch;justify-content:center;gap:4px;
      width:100%;background:transparent;border-radius:0;
      border:0;overflow:visible;
      -webkit-tap-highlight-color: transparent;
    }
    .cfb-mode-tab{
      flex:1 1 0;appearance:none;-webkit-appearance:none;border:0;background:transparent;cursor:pointer;
      font-family:Inter,Arial,sans-serif;font-size:10px;font-weight:700;
      letter-spacing:.03em;text-transform:uppercase;color:#6b5e52;
      padding:6px 4px 5px;border-bottom:3px solid transparent;line-height:1.1;
      min-width:0;min-height:36px;border-radius:6px 6px 0 0;
      transition:color .15s ease,border-color .15s ease,background .15s ease;
      touch-action:manipulation;
    }
    .cfb-mode-tab:hover{color:#3b2f26;background:rgba(197,94,24,.08);}
    .cfb-mode-tab.is-active{
      color:#fff;font-weight:800;
      background:#C55E18;
      border-bottom-color:#8a3f0f;
      box-shadow:inset 0 -2px 0 rgba(0,0,0,.12);
    }
    /* Brand mode-tab colors for First Four (override default Texas orange) */
    [data-cfb-team-card="PENN-ST"] .cfb-mode-tab.is-active{
      background:#00325B;border-bottom-color:#001f3a;color:#fff;
    }
    [data-cfb-team-card="GEORGIA"] .cfb-mode-tab.is-active{
      background:#CD1735;border-bottom-color:#8a0f24;color:#fff;
    }
    [data-cfb-team-card="OHIO-STATE"] .cfb-mode-tab.is-active{
      background:#CD1446;border-bottom-color:#8a0d2e;color:#fff;
    }
    [data-cfb-team-card="OLE-MISS"] .cfb-mode-tab{
      color:#fff !important;
    }
    [data-cfb-team-card="OLE-MISS"] .cfb-mode-tab:hover{
      color:#fff !important;
      background:rgba(255,255,255,.16);
    }

    /* Schedule column emphasis by per-team card mode */
    [data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(197,94,24,.12);
      font-weight:700;
    }
    [data-cfb-team-card="ALABAMA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="ALABAMA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="ALABAMA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(159,28,52,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="ARIZONA-STATE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="ARIZONA-STATE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="ARIZONA-STATE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(140,29,64,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="AUBURN"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="AUBURN"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="AUBURN"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(12,35,64,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="BYU"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="BYU"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="BYU"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,46,93,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="CLEMSON"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="CLEMSON"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="CLEMSON"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(245,130,31,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="FLORIDA1"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="FLORIDA1"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="FLORIDA1"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,33,165,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="GEORGIA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="GEORGIA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="GEORGIA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(205,23,53,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="GEORGIA-TECH"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="GEORGIA-TECH"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="GEORGIA-TECH"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(179,163,105,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="ILLINOIS"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="ILLINOIS"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="ILLINOIS"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(232,74,39,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="INDIANA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="INDIANA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="INDIANA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(153,0,0,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="IOWA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="IOWA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="IOWA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,0,0,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="KANSAS-ST"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="KANSAS-ST"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="KANSAS-ST"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(81,40,136,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="LSU"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="LSU"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="LSU"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(70,29,124,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="MEMPHIS"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="MEMPHIS"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="MEMPHIS"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,48,135,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="MIAMI"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="MIAMI"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="MIAMI"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(244,116,33,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="MICHIGAN"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="MICHIGAN"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="MICHIGAN"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,39,76,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="MISSOURI"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="MISSOURI"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="MISSOURI"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,0,0,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="NOTRE-DAME"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="NOTRE-DAME"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="NOTRE-DAME"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(12,35,64,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="OHIO-STATE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="OHIO-STATE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="OHIO-STATE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(205,20,70,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="OKLAHOMA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="OKLAHOMA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="OKLAHOMA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(132,22,23,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="OLE-MISS"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="OLE-MISS"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="OLE-MISS"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(206,17,38,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="OREGON"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="OREGON"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="OREGON"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(21,71,51,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="PENN-ST"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="PENN-ST"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="PENN-ST"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,50,91,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="SMU"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="SMU"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="SMU"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(200,16,46,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="SOUTH-CAROLINA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="SOUTH-CAROLINA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="SOUTH-CAROLINA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(115,0,10,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="TEXAS-A-M"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="TEXAS-A-M"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="TEXAS-A-M"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(80,0,0,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="TEXAS-TECH"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="TEXAS-TECH"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="TEXAS-TECH"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(204,0,0,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="UNLV"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="UNLV"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="UNLV"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(207,10,44,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="USC"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="USC"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="USC"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(153,0,0,0.12);
      font-weight:700;
    }

    /* Mobile + Apple: tap-friendly mode tabs + no hover-only cues */
    @media (max-width: 767px) {
      .cfb-mode-selector{ gap: 3px; }
      .cfb-mode-tab{
        min-height: 44px;
        font-size: 12px;
        letter-spacing: .04em;
        padding: 10px 6px 8px;
        border-radius: 8px;
        border-bottom-width: 0;
      }
      .cfb-mode-tab.is-active{
        border-bottom-width: 0;
        box-shadow: none;
      }
      .cfb-mode-tab:hover{ background: transparent; color: #6b5e52; }
      .cfb-mode-tab.is-active:hover{ background: #C55E18; color: #fff; }
    }
    @media (max-width: 380px) {
      .cfb-mode-tab{ font-size: 11px; padding: 10px 4px 8px; }
    }
    @media (hover: none) and (pointer: coarse) {
      .cfb-mode-tab:hover{ background: transparent; color: #6b5e52; }
      .cfb-mode-tab.is-active:hover{ background: #C55E18; color: #fff; }
    }
</style>

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix expert-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2 class="sdexperts-text-air">CFB PLAYOFF</h2>
                    <div class="nfl-playoff-header-outer">
                    <div class=""  style="width: 72%;"  id="doublebox">
                            <div class="nfl-playoff-header-double-border" style="width: 100% !important;    padding: 0px 0px !important;">
                                <div class="nfl-playoff-header-single-border"  style="background-color: white;    padding: 10px 10px !important;">
                                    <table class="nfl-playoff-header-table">
                                        <tr>
                                            <td class="nfl-playoff-header-label" style="width: 100px !important;">Reg Season</td>
                                            <td class="nfl-playoff-header-years" style="padding-left: 53px !important;"><span class="nfl-playoff-header-bullet"></span> <a href="/cfbplayoffs2026" class="nfl-playoff-header-link">2026</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">&nbsp;|</span> <a href="/cfbplayoffs2025" class="nfl-playoff-header-link">2025</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">| </span> <a href="/cfbplayoffs2024" class="nfl-playoff-header-link">2024</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">| </span> <a href="/cfbplayoffs2023" class="nfl-playoff-header-link">2023</a></td>
                                        </tr>
                                        <tr>
                                            <td class="nfl-playoff-header-label"  style="width: 100px !important;">Playoffs</td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet"></span> <a href="#" class="nfl-playoff-header-link"></a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">&nbsp;|</span> <a href="/cfbplayoffs" class="nfl-playoff-header-link">2024</a></td>                                            
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">| </span></td>
                                            <!-- <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="javascript:void(0)" class="nfl-playoff-header-link">2023</a></td> -->
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end -->

<div class="container container-max-width-custom" data-cfb-page-mode="ats">

    <!--TABLE OF CONTENTS-->
    @include('pages.sub-sportsdata-table-contents-2026.sub-table-contents_cfb')

    <!--VARIOUS COLOR TABLES-->
    <div class="bulk-various-color-table-wrapper">

        <!--#####################################################################-->
        <!-- <div class="column-span-every-division">
            @include('pages.sub-title-division.one-every-division')
        </div> -->
        <div class="column-span-every-division">
            @include('pages.sub-title-division-cfb-2026.one-every-division-cfb')
        </div>
       @include('pages.sub-tables-cfb-2026.TEXAS',['weather' => $weatherData['TEXAS'],
       'games'   => $games['TEXAS'],'teamStats' => $teamStats['TEXAS'],'situational' => $situational['TEXAS'] ?? [], 'injuries' => $injuriesData['TEXAS'] ?? null, 'margins' => $marginsData['TEXAS'] ?? [], 'tendencies' => $tendenciesData['TEXAS'] ?? null])
        @include('pages.sub-tables-cfb-2026.PENN-ST',['data' => $weatherData['PENN-ST'],
       'games'   => $games['PENN-ST'],'teamStats' => $teamStats['PENN-ST'],'situational' => $situational['PENN-ST'] ?? [], 'injuries' => $injuriesData['PENN-ST'] ?? null, 'margins' => $marginsData['PENN-ST'] ?? [], 'tendencies' => $tendenciesData['PENN-ST'] ?? null])
        @include('pages.sub-tables-cfb-2026.GEORGIA',['data' => $weatherData['GEORGIA'],
       'games'   => $games['GEORGIA'],'teamStats' => $teamStats['GEORGIA'],'situational' => $situational['GEORGIA'] ?? [], 'injuries' => $injuriesData['GEORGIA'] ?? null, 'margins' => $marginsData['GEORGIA'] ?? [], 'tendencies' => $tendenciesData['GEORGIA'] ?? null])
        @include('pages.sub-tables-cfb-2026.OHIO-STATE',['data' => $weatherData['OHIO-STATE'],
       'games'   => $games['OHIO-STATE'],'teamStats' => $teamStats['OHIO-STATE'],'situational' => $situational['OHIO-STATE'] ?? [], 'injuries' => $injuriesData['OHIO-STATE'] ?? null, 'margins' => $marginsData['OHIO-STATE'] ?? [], 'tendencies' => $tendenciesData['OHIO-STATE'] ?? null])  



        <div class="column-span-every-division">
            @include('pages.sub-title-division-cfb-2026.two-every-division-cfb')
        </div>

        
        @include('pages.sub-tables-cfb-2026.CLEMSON',['data' => $weatherData['CLEMSON'],
       'games'   => $games['CLEMSON'],'teamStats' => $teamStats['CLEMSON'],'situational' => $situational['CLEMSON'] ?? [], 'injuries' => $injuriesData['CLEMSON'] ?? null, 'margins' => $marginsData['CLEMSON'] ?? [], 'tendencies' => $tendenciesData['CLEMSON'] ?? null])
        @include('pages.sub-tables-cfb-2026.LSU',['data' => $weatherData['LSU'],
       'games'   => $games['LSU'],'teamStats' => $teamStats['LSU'],'situational' => $situational['LSU'] ?? [], 'injuries' => $injuriesData['LSU'] ?? null, 'margins' => $marginsData['LSU'] ?? [], 'tendencies' => $tendenciesData['LSU'] ?? null])
        @include('pages.sub-tables-cfb-2026.MIAMI',['data' => $weatherData['MIAMI'],
       'games'   => $games['MIAMI'],'teamStats' => $teamStats['MIAMI'],'situational' => $situational['MIAMI'] ?? [], 'injuries' => $injuriesData['MIAMI'] ?? null, 'margins' => $marginsData['MIAMI'] ?? [], 'tendencies' => $tendenciesData['MIAMI'] ?? null])
        @include('pages.sub-tables-cfb-2026.NOTRE-DAME',['data' => $weatherData['NOTRE-DAME'],
       'games'   => $games['NOTRE-DAME'],'teamStats' => $teamStats['NOTRE-DAME'],'situational' => $situational['NOTRE-DAME'] ?? [], 'injuries' => $injuriesData['NOTRE-DAME'] ?? null, 'margins' => $marginsData['NOTRE-DAME'] ?? [], 'tendencies' => $tendenciesData['NOTRE-DAME'] ?? null])

      


        <div class="column-span-every-division">
            @include('pages.sub-title-division-cfb-2026.three-every-division-cfb')
        </div> 

        
        @include('pages.sub-tables-cfb-2026.ALABAMA',['data' => $weatherData['ALABAMA'],
       'games'   => $games['ALABAMA'],'teamStats' => $teamStats['ALABAMA'],'situational' => $situational['ALABAMA'] ?? [], 'injuries' => $injuriesData['ALABAMA'] ?? null, 'margins' => $marginsData['ALABAMA'] ?? [], 'tendencies' => $tendenciesData['ALABAMA'] ?? null])
        @include('pages.sub-tables-cfb-2026.OREGON',['data' => $weatherData['OREGON'],
       'games'   => $games['OREGON'],'teamStats' => $teamStats['OREGON'],'situational' => $situational['OREGON'] ?? [], 'injuries' => $injuriesData['OREGON'] ?? null, 'margins' => $marginsData['OREGON'] ?? [], 'tendencies' => $tendenciesData['OREGON'] ?? null])
        @include('pages.sub-tables-cfb-2026.SOUTH-CAROLINA',['data' => $weatherData['SOUTH-CAROLINA'],
       'games'   => $games['SOUTH-CAROLINA'],'teamStats' => $teamStats['SOUTH-CAROLINA'],'situational' => $situational['SOUTH-CAROLINA'] ?? [], 'injuries' => $injuriesData['SOUTH-CAROLINA'] ?? null, 'margins' => $marginsData['SOUTH-CAROLINA'] ?? [], 'tendencies' => $tendenciesData['SOUTH-CAROLINA'] ?? null])
        @include('pages.sub-tables-cfb-2026.TEXAS-A-M',['data' => $weatherData['TEXAS-A-M'],
       'games'   => $games['TEXAS-A-M'],'teamStats' => $teamStats['TEXAS-A-M'],'situational' => $situational['TEXAS-A-M'] ?? [], 'injuries' => $injuriesData['TEXAS-A-M'] ?? null, 'margins' => $marginsData['TEXAS-A-M'] ?? [], 'tendencies' => $tendenciesData['TEXAS-A-M'] ?? null])
        

          <div class="column-span-every-division">
            @include('pages.sub-title-division-cfb-2026.four-every-division-cfb')
        </div> 

        
        @include('pages.sub-tables-cfb-2026.SMU',['data' => $weatherData['SMU'],
       'games'   => $games['SMU'],'teamStats' => $teamStats['SMU'],'situational' => $situational['SMU'] ?? [], 'injuries' => $injuriesData['SMU'] ?? null, 'margins' => $marginsData['SMU'] ?? [], 'tendencies' => $tendenciesData['SMU'] ?? null])        
        @include('pages.sub-tables-cfb-2026.FLORIDA1',['data' => $weatherData['FLORIDA1'],
       'games'   => $games['FLORIDA1'],'teamStats' => $teamStats['FLORIDA1'],'situational' => $situational['FLORIDA1'] ?? [], 'injuries' => $injuriesData['FLORIDA1'] ?? null, 'margins' => $marginsData['FLORIDA1'] ?? [], 'tendencies' => $tendenciesData['FLORIDA1'] ?? null])        
        @include('pages.sub-tables-cfb-2026.KANSAS-ST',['data' => $weatherData['KANSAS-ST'],
       'games'   => $games['KANSAS-ST'],'teamStats' => $teamStats['KANSAS-ST'],'situational' => $situational['KANSAS-ST'] ?? [], 'injuries' => $injuriesData['KANSAS-ST'] ?? null, 'margins' => $marginsData['KANSAS-ST'] ?? [], 'tendencies' => $tendenciesData['KANSAS-ST'] ?? null])
        @include('pages.sub-tables-cfb-2026.MICHIGAN',['data' => $weatherData['MICHIGAN'],
       'games'   => $games['MICHIGAN'],'teamStats' => $teamStats['MICHIGAN'],'situational' => $situational['MICHIGAN'] ?? [], 'injuries' => $injuriesData['MICHIGAN'] ?? null, 'margins' => $marginsData['MICHIGAN'] ?? [], 'tendencies' => $tendenciesData['MICHIGAN'] ?? null])
        @include('pages.sub-tables-cfb-2026.BYU',['data' => $weatherData['BYU'],
       'games'   => $games['BYU'],'teamStats' => $teamStats['BYU'],'situational' => $situational['BYU'] ?? [], 'injuries' => $injuriesData['BYU'] ?? null, 'margins' => $marginsData['BYU'] ?? [], 'tendencies' => $tendenciesData['BYU'] ?? null])
        @include('pages.sub-tables-cfb-2026.ILLINOIS',['data' => $weatherData['ILLINOIS'],
       'games'   => $games['ILLINOIS'],'teamStats' => $teamStats['ILLINOIS'],'situational' => $situational['ILLINOIS'] ?? [], 'injuries' => $injuriesData['ILLINOIS'] ?? null, 'margins' => $marginsData['ILLINOIS'] ?? [], 'tendencies' => $tendenciesData['ILLINOIS'] ?? null])

        
        <div class="column-span-every-division">
            @include('pages.sub-title-division-cfb-2026.five-every-division-cfb')
        </div>

        
        @include('pages.sub-tables-cfb-2026.IOWA',['data' => $weatherData['IOWA'],
       'games'   => $games['IOWA'],'teamStats' => $teamStats['IOWA'],'situational' => $situational['IOWA'] ?? [], 'injuries' => $injuriesData['IOWA'] ?? null, 'margins' => $marginsData['IOWA'] ?? [], 'tendencies' => $tendenciesData['IOWA'] ?? null])
        @include('pages.sub-tables-cfb-2026.MISSOURI',['data' => $weatherData['MISSOURI'],
       'games'   => $games['MISSOURI'],'teamStats' => $teamStats['MISSOURI'],'situational' => $situational['MISSOURI'] ?? [], 'injuries' => $injuriesData['MISSOURI'] ?? null, 'margins' => $marginsData['MISSOURI'] ?? [], 'tendencies' => $tendenciesData['MISSOURI'] ?? null])
        @include('pages.sub-tables-cfb-2026.OKLAHOMA',['data' => $weatherData['OKLAHOMA'],
       'games'   => $games['OKLAHOMA'],'teamStats' => $teamStats['OKLAHOMA'],'situational' => $situational['OKLAHOMA'] ?? [], 'injuries' => $injuriesData['OKLAHOMA'] ?? null, 'margins' => $marginsData['OKLAHOMA'] ?? [], 'tendencies' => $tendenciesData['OKLAHOMA'] ?? null])
        @include('pages.sub-tables-cfb-2026.AUBURN',['data' => $weatherData['AUBURN'],
       'games'   => $games['AUBURN'],'teamStats' => $teamStats['AUBURN'],'situational' => $situational['AUBURN'] ?? [], 'injuries' => $injuriesData['AUBURN'] ?? null, 'margins' => $marginsData['AUBURN'] ?? [], 'tendencies' => $tendenciesData['AUBURN'] ?? null])
        @include('pages.sub-tables-cfb-2026.USC',['data' => $weatherData['USC'],
       'games'   => $games['USC'],'teamStats' => $teamStats['USC'],'situational' => $situational['USC'] ?? [], 'injuries' => $injuriesData['USC'] ?? null, 'margins' => $marginsData['USC'] ?? [], 'tendencies' => $tendenciesData['USC'] ?? null])
        @include('pages.sub-tables-cfb-2026.ARIZONA-STATE',['data' => $weatherData['ARIZONA-STATE'],
       'games'   => $games['ARIZONA-STATE'],'teamStats' => $teamStats['ARIZONA-STATE'],'situational' => $situational['ARIZONA-STATE'] ?? [], 'injuries' => $injuriesData['ARIZONA-STATE'] ?? null, 'margins' => $marginsData['ARIZONA-STATE'] ?? [], 'tendencies' => $tendenciesData['ARIZONA-STATE'] ?? null])

        <!-- <div class="column-span-every-division">
            @include('pages.sub-title-division-cfb-2026.six-every-division-cfb')
        </div> -->

        <div class="column-span-every-division">
            @include('pages.sub-title-division-cfb-2026.six-every-division-cfb')
        </div>
        @include('pages.sub-tables-cfb-2026.OLE-MISS',['data' => $weatherData['OLE-MISS'],
       'games'   => $games['OLE-MISS'],'teamStats' => $teamStats['OLE-MISS'],'situational' => $situational['OLE-MISS'] ?? [], 'injuries' => $injuriesData['OLE-MISS'] ?? null, 'margins' => $marginsData['OLE-MISS'] ?? [], 'tendencies' => $tendenciesData['OLE-MISS'] ?? null])
        @include('pages.sub-tables-cfb-2026.INDIANA',['data' => $weatherData['INDIANA'],
       'games'   => $games['INDIANA'],'teamStats' => $teamStats['INDIANA'],'situational' => $situational['INDIANA'] ?? [], 'injuries' => $injuriesData['INDIANA'] ?? null, 'margins' => $marginsData['INDIANA'] ?? [], 'tendencies' => $tendenciesData['INDIANA'] ?? null])
        @include('pages.sub-tables-cfb-2026.TEXAS-TECH',['data' => $weatherData['TEXAS-TECH'],
       'games'   => $games['TEXAS-TECH'],'teamStats' => $teamStats['TEXAS-TECH'],'situational' => $situational['TEXAS-TECH'] ?? [], 'injuries' => $injuriesData['TEXAS-TECH'] ?? null, 'margins' => $marginsData['TEXAS-TECH'] ?? [], 'tendencies' => $tendenciesData['TEXAS-TECH'] ?? null])
        @include('pages.sub-tables-cfb-2026.UNLV',['data' => $weatherData['UNLV'],
       'games'   => $games['UNLV'],'teamStats' => $teamStats['UNLV'],'situational' => $situational['UNLV'] ?? [], 'injuries' => $injuriesData['UNLV'] ?? null, 'margins' => $marginsData['UNLV'] ?? [], 'tendencies' => $tendenciesData['UNLV'] ?? null])
        @include('pages.sub-tables-cfb-2026.MEMPHIS',['data' => $weatherData['MEMPHIS'],
       'games'   => $games['MEMPHIS'],'teamStats' => $teamStats['MEMPHIS'],'situational' => $situational['MEMPHIS'] ?? [], 'injuries' => $injuriesData['MEMPHIS'] ?? null, 'margins' => $marginsData['MEMPHIS'] ?? [], 'tendencies' => $tendenciesData['MEMPHIS'] ?? null])
        @include('pages.sub-tables-cfb-2026.GEORGIA-TECH',['data' => $weatherData['GEORGIA-TECH'],
       'games'   => $games['GEORGIA-TECH'],'teamStats' => $teamStats['GEORGIA-TECH'],'situational' => $situational['GEORGIA-TECH'] ?? [], 'injuries' => $injuriesData['GEORGIA-TECH'] ?? null, 'margins' => $marginsData['GEORGIA-TECH'] ?? [], 'tendencies' => $tendenciesData['GEORGIA-TECH'] ?? null])



    </div>
</div>

<script src="{{ asset('js/modules/cfb-playoffs/page-mode.js') }}?v=5"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var today = new Date();
    today.setHours(0, 0, 0, 0);

    document.querySelectorAll('.table_ou').forEach(function (table) {
        var nextFound = false;
        var inAtsSection = false;

        table.querySelectorAll('tbody tr').forEach(function (row) {
            /* Once we hit the ATS SERIES header, stop filtering — show all rows below it */
            if (row.textContent.indexOf('ATS SERIES') !== -1 || row.textContent.indexOf('SERIES') !== -1) {
                inAtsSection = true;
                return;
            }
            if (inAtsSection) return;

            /* G1 schedule section: hide future games beyond the next one */
            var dateCell = row.cells[1];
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
});
</script>

@endsection