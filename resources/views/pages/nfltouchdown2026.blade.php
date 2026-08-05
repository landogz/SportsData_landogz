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
</style>

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix expert-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2 class="sdexperts-text-air">NFLTouchDown</h2>
                    <div class="nfl-playoff-header-outer">
                    <div class="title-box-nfl"  style="width: 72%;" >
                            <div class="nfl-playoff-header-double-border" style="width: 100% !important;    padding: 0px 0px !important;">
                                <div class="nfl-playoff-header-single-border"  style="background-color: white;    padding: 10px 10px !important;">
                                    <table class="nfl-playoff-header-table">
                                        <tr>
                                            <td class="nfl-playoff-header-label" style="width: 100px !important;">NFL Season</td>
                                            <td class="nfl-playoff-header-years" style="padding-left: 53px !important;"><span class="nfl-playoff-header-bullet"></span> <a href="/nfltouchdown2026" class="nfl-playoff-header-link">2026</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="/nfltouchdown2025" class="nfl-playoff-header-link">2025</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="/nfltouchdown2024" class="nfl-playoff-header-link">2024</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="/nfltouchdown2023" class="nfl-playoff-header-link">2023</a></td>
                                        </tr>
                                        <tr>
                                            <td class="nfl-playoff-header-label"  style="width: 100px !important;">Playoffs</td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet"></span> <a href="#" class="nfl-playoff-header-link"></a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="/nfltouchdown" class="nfl-playoff-header-link">2024</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="javascript:void(0)" class="nfl-playoff-header-link">2023</a></td>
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

<div class="container container-max-width-custom">

    <!--TABLE OF CONTENTS-->
    @include('pages.sub-sportsdata-table-contents-2026.sub-table-contents')

    <!--VARIOUS COLOR TABLES-->
    <div class="bulk-various-color-table-wrapper">

        <!--#####################################################################-->
        <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.one-every-division')
        </div>

        <!--BLUE TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.dallas-cowboys',['data' => $weatherData['dallas-cowboys'],
       'games'   => $games['dallas-cowboys'],'teamStats' => $teamStats['dallas-cowboys'],'situational' => $situational['dallas-cowboys'] ?? [], 'injuries' => $injuriesData['dallas-cowboys'] ?? null, 'margins' => $marginsData['dallas-cowboys'] ?? []])

        <!--RED BLUE TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.ny-giants',['data' => $weatherData['ny-giants'],
       'games'   => $games['ny-giants'],'teamStats' => $teamStats['ny-giants'],'situational' => $situational['ny-giants'] ?? [], 'injuries' => $injuriesData['ny-giants'] ?? null, 'margins' => $marginsData['ny-giants'] ?? []])

        
        <!--GREEN GREEN TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.PHILADELPHIA-EAGLES',['data' => $weatherData['PHILADELPHIA-EAGLES'],
       'games'   => $games['PHILADELPHIA-EAGLES'],'teamStats' => $teamStats['PHILADELPHIA-EAGLES'],'situational' => $situational['PHILADELPHIA-EAGLES'] ?? [], 'injuries' => $injuriesData['PHILADELPHIA-EAGLES'] ?? null, 'margins' => $marginsData['PHILADELPHIA-EAGLES'] ?? []])

        <!--RED YELLOW TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.WASHINGTON-COMMANDERS',['data' => $weatherData['WASHINGTON-COMMANDERS'],
       'games'   => $games['WASHINGTON-COMMANDERS'],'teamStats' => $teamStats['WASHINGTON-COMMANDERS'],'situational' => $situational['WASHINGTON-COMMANDERS'] ?? [], 'injuries' => $injuriesData['WASHINGTON-COMMANDERS'] ?? null, 'margins' => $marginsData['WASHINGTON-COMMANDERS'] ?? []])

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.two-every-division')
         </div>

        
        <!--orange-violet TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.CHICAGO-BEARS',['data' => $weatherData['CHICAGO-BEARS'],
       'games'   => $games['CHICAGO-BEARS'],'teamStats' => $teamStats['CHICAGO-BEARS'],'situational' => $situational['CHICAGO-BEARS'] ?? [], 'injuries' => $injuriesData['CHICAGO-BEARS'] ?? null, 'margins' => $marginsData['CHICAGO-BEARS'] ?? []])
                   
        <!--sky-blue TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.DETROIT-LIONS',['data' => $weatherData['DETROIT-LIONS'],
       'games'   => $games['DETROIT-LIONS'],'teamStats' => $teamStats['DETROIT-LIONS'],'situational' => $situational['DETROIT-LIONS'] ?? [], 'injuries' => $injuriesData['DETROIT-LIONS'] ?? null, 'margins' => $marginsData['DETROIT-LIONS'] ?? []])

        <!--green-yellow TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.GREEN-BAY-PACKERS',['data' => $weatherData['GREEN-BAY-PACKERS'],
       'games'   => $games['GREEN-BAY-PACKERS'],'teamStats' => $teamStats['GREEN-BAY-PACKERS'],'situational' => $situational['GREEN-BAY-PACKERS'] ?? [], 'injuries' => $injuriesData['GREEN-BAY-PACKERS'] ?? null, 'margins' => $marginsData['GREEN-BAY-PACKERS'] ?? []])

        <!--purple-yellow TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.MINNESOTA-VIKINGS',['data' => $weatherData['MINNESOTA-VIKINGS'],
       'games'   => $games['MINNESOTA-VIKINGS'],'teamStats' => $teamStats['MINNESOTA-VIKINGS'],'situational' => $situational['MINNESOTA-VIKINGS'] ?? [], 'injuries' => $injuriesData['MINNESOTA-VIKINGS'] ?? null, 'margins' => $marginsData['MINNESOTA-VIKINGS'] ?? []])

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.three-every-division')
         </div>

        <!--red-black TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.ATLANTA-FALCONS',['data' => $weatherData['ATLANTA-FALCONS'],
       'games'   => $games['ATLANTA-FALCONS'],'teamStats' => $teamStats['ATLANTA-FALCONS'],'situational' => $situational['ATLANTA-FALCONS'] ?? [], 'injuries' => $injuriesData['ATLANTA-FALCONS'] ?? null, 'margins' => $marginsData['ATLANTA-FALCONS'] ?? []])
        
        <!--sky-blue-black TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.CAROLINA-PANTHERS',['data' => $weatherData['CAROLINA-PANTHERS'],
       'games'   => $games['CAROLINA-PANTHERS'],'teamStats' => $teamStats['CAROLINA-PANTHERS'],'situational' => $situational['CAROLINA-PANTHERS'] ?? [], 'injuries' => $injuriesData['CAROLINA-PANTHERS'] ?? null, 'margins' => $marginsData['CAROLINA-PANTHERS'] ?? []])

        <!--gold-black TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.NEW-ORLEANS-SAINTS',['data' => $weatherData['NEW-ORLEANS-SAINTS'],
       'games'   => $games['NEW-ORLEANS-SAINTS'],'teamStats' => $teamStats['NEW-ORLEANS-SAINTS'],'situational' => $situational['NEW-ORLEANS-SAINTS'] ?? [], 'injuries' => $injuriesData['NEW-ORLEANS-SAINTS'] ?? null, 'margins' => $marginsData['NEW-ORLEANS-SAINTS'] ?? []])

        <!--red-brown TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.TAMPA-BAY-BUCANEERS',['data' => $weatherData['TAMPA-BAY-BUCANEERS'],
       'games'   => $games['TAMPA-BAY-BUCANEERS'],'teamStats' => $teamStats['TAMPA-BAY-BUCANEERS'],'situational' => $situational['TAMPA-BAY-BUCANEERS'] ?? [], 'injuries' => $injuriesData['TAMPA-BAY-BUCANEERS'] ?? null, 'margins' => $marginsData['TAMPA-BAY-BUCANEERS'] ?? []])

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.four-every-division')
         </div>

        <!--light-gold-red TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.ARIZONA-CARDINALS',['data' => $weatherData['ARIZONA-CARDINALS'],
       'games'   => $games['ARIZONA-CARDINALS'],'teamStats' => $teamStats['ARIZONA-CARDINALS'],'situational' => $situational['ARIZONA-CARDINALS'] ?? [], 'injuries' => $injuriesData['ARIZONA-CARDINALS'] ?? null, 'margins' => $marginsData['ARIZONA-CARDINALS'] ?? []])

        <!--light-blue-yellow TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.LA-RAMS',['data' => $weatherData['LA-RAMS'],
       'games'   => $games['LA-RAMS'],'teamStats' => $teamStats['LA-RAMS'],'situational' => $situational['LA-RAMS'] ?? [], 'injuries' => $injuriesData['LA-RAMS'] ?? null, 'margins' => $marginsData['LA-RAMS'] ?? []])

        <!--dark-red-light-brown TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.SAN-FRANCISCO-49ERS',['data' => $weatherData['SAN-FRANCISCO-49ERS'],
       'games'   => $games['SAN-FRANCISCO-49ERS'],'teamStats' => $teamStats['SAN-FRANCISCO-49ERS'],'situational' => $situational['SAN-FRANCISCO-49ERS'] ?? [], 'injuries' => $injuriesData['SAN-FRANCISCO-49ERS'] ?? null, 'margins' => $marginsData['SAN-FRANCISCO-49ERS'] ?? []])

        <!--light-green-dark-blue TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.SEATTLE-SEAHAWKS',['data' => $weatherData['SEATTLE-SEAHAWKS'],
       'games'   => $games['SEATTLE-SEAHAWKS'],'teamStats' => $teamStats['SEATTLE-SEAHAWKS'],'situational' => $situational['SEATTLE-SEAHAWKS'] ?? [], 'injuries' => $injuriesData['SEATTLE-SEAHAWKS'] ?? null, 'margins' => $marginsData['SEATTLE-SEAHAWKS'] ?? []])

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.five-every-division')
         </div>

        <!--light-red-light-blue TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.BUFFALO-BILLS',['data' => $weatherData['BUFFALO-BILLS'],
       'games'   => $games['BUFFALO-BILLS'],'teamStats' => $teamStats['BUFFALO-BILLS'],'situational' => $situational['BUFFALO-BILLS'] ?? [], 'injuries' => $injuriesData['BUFFALO-BILLS'] ?? null, 'margins' => $marginsData['BUFFALO-BILLS'] ?? []])

        <!--light-blue-orange-blue-green TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.MIAMI-DOLPHINS',['data' => $weatherData['MIAMI-DOLPHINS'],
       'games'   => $games['MIAMI-DOLPHINS'],'teamStats' => $teamStats['MIAMI-DOLPHINS'],'situational' => $situational['MIAMI-DOLPHINS'] ?? [], 'injuries' => $injuriesData['MIAMI-DOLPHINS'] ?? null, 'margins' => $marginsData['MIAMI-DOLPHINS'] ?? []])

        <!--dark-blue-light-red TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.NEW-ENGLAND-PATRIOTS',['data' => $weatherData['NEW-ENGLAND-PATRIOTS'],
       'games'   => $games['NEW-ENGLAND-PATRIOTS'],'teamStats' => $teamStats['NEW-ENGLAND-PATRIOTS'],'situational' => $situational['NEW-ENGLAND-PATRIOTS'] ?? [], 'injuries' => $injuriesData['NEW-ENGLAND-PATRIOTS'] ?? null, 'margins' => $marginsData['NEW-ENGLAND-PATRIOTS'] ?? []])

        <!--medium-green TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.NEW-YORK-JETS',['data' => $weatherData['NEW-YORK-JETS'],
       'games'   => $games['NEW-YORK-JETS'],'teamStats' => $teamStats['NEW-YORK-JETS'],'situational' => $situational['NEW-YORK-JETS'] ?? [], 'injuries' => $injuriesData['NEW-YORK-JETS'] ?? null, 'margins' => $marginsData['NEW-YORK-JETS'] ?? []])

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.six-every-division')
         </div>

        <!--light-brown-light-purple TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.BALTIMORE-RAVENS',['data' => $weatherData['BALTIMORE-RAVENS'],
       'games'   => $games['BALTIMORE-RAVENS'],'teamStats' => $teamStats['BALTIMORE-RAVENS'],'situational' => $situational['BALTIMORE-RAVENS'] ?? [], 'injuries' => $injuriesData['BALTIMORE-RAVENS'] ?? null, 'margins' => $marginsData['BALTIMORE-RAVENS'] ?? []])

        <!--light-orange-with-dark-color TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.CINCINNATI-BENGALS',['data' => $weatherData['CINCINNATI-BENGALS'],
       'games'   => $games['CINCINNATI-BENGALS'],'teamStats' => $teamStats['CINCINNATI-BENGALS'],'situational' => $situational['CINCINNATI-BENGALS'] ?? [], 'injuries' => $injuriesData['CINCINNATI-BENGALS'] ?? null, 'margins' => $marginsData['CINCINNATI-BENGALS'] ?? []])

        <!--pure-orange-with-dark-color TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.CLEVELAND-BROWNS',['data' => $weatherData['CLEVELAND-BROWNS'],
       'games'   => $games['CLEVELAND-BROWNS'],'teamStats' => $teamStats['CLEVELAND-BROWNS'],'situational' => $situational['CLEVELAND-BROWNS'] ?? [], 'injuries' => $injuriesData['CLEVELAND-BROWNS'] ?? null, 'margins' => $marginsData['CLEVELAND-BROWNS'] ?? []])

        <!--pure-yellow-with-black-color TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.PITTSBURGH-STEELERS',['data' => $weatherData['PITTSBURGH-STEELERS'],
       'games'   => $games['PITTSBURGH-STEELERS'],'teamStats' => $teamStats['PITTSBURGH-STEELERS'],'situational' => $situational['PITTSBURGH-STEELERS'] ?? [], 'injuries' => $injuriesData['PITTSBURGH-STEELERS'] ?? null, 'margins' => $marginsData['PITTSBURGH-STEELERS'] ?? []])

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.seven-every-division')
         </div>

        <!--pure-dark-purple-with-crimson-red TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.HOUSTON-TEXANS',['data' => $weatherData['HOUSTON-TEXANS'],
       'games'   => $games['HOUSTON-TEXANS'],'teamStats' => $teamStats['HOUSTON-TEXANS'],'situational' => $situational['HOUSTON-TEXANS'] ?? [], 'injuries' => $injuriesData['HOUSTON-TEXANS'] ?? null, 'margins' => $marginsData['HOUSTON-TEXANS'] ?? []])

        <!--pure-slight-blue-with-slight-grey TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.INDIANAPOLIS-COLTS',['data' => $weatherData['INDIANAPOLIS-COLTS'],
       'games'   => $games['INDIANAPOLIS-COLTS'],'teamStats' => $teamStats['INDIANAPOLIS-COLTS'],'situational' => $situational['INDIANAPOLIS-COLTS'] ?? [], 'injuries' => $injuriesData['INDIANAPOLIS-COLTS'] ?? null, 'margins' => $marginsData['INDIANAPOLIS-COLTS'] ?? []])

        <!--golden-with-blue-green-black TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.JACKSONVILLE-JAGUARS',['data' => $weatherData['JACKSONVILLE-JAGUARS'],
       'games'   => $games['JACKSONVILLE-JAGUARS'],'teamStats' => $teamStats['JACKSONVILLE-JAGUARS'],'situational' => $situational['JACKSONVILLE-JAGUARS'] ?? [], 'injuries' => $injuriesData['JACKSONVILLE-JAGUARS'] ?? null, 'margins' => $marginsData['JACKSONVILLE-JAGUARS'] ?? []])

        <!--crimson-dark-bluey TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.TENNESSEE-TITANS',['data' => $weatherData['TENNESSEE-TITANS'],
       'games'   => $games['TENNESSEE-TITANS'],'teamStats' => $teamStats['TENNESSEE-TITANS'],'situational' => $situational['TENNESSEE-TITANS'] ?? [], 'injuries' => $injuriesData['TENNESSEE-TITANS'] ?? null, 'margins' => $marginsData['TENNESSEE-TITANS'] ?? []])

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.eight-every-division')
         </div>

        <!--crimson-orange-with-darky-blue TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.DENVER-BRONCOS',['data' => $weatherData['DENVER-BRONCOS'],
       'games'   => $games['DENVER-BRONCOS'],'teamStats' => $teamStats['DENVER-BRONCOS'],'situational' => $situational['DENVER-BRONCOS'] ?? [], 'injuries' => $injuriesData['DENVER-BRONCOS'] ?? null, 'margins' => $marginsData['DENVER-BRONCOS'] ?? []])

        <!--crimson-yellow-crimson-red TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.KANSAS-CITY-CHIEFS',['data' => $weatherData['KANSAS-CITY-CHIEFS'],
       'games'   => $games['KANSAS-CITY-CHIEFS'],'teamStats' => $teamStats['KANSAS-CITY-CHIEFS'],'situational' => $situational['KANSAS-CITY-CHIEFS'] ?? [], 'injuries' => $injuriesData['KANSAS-CITY-CHIEFS'] ?? null, 'margins' => $marginsData['KANSAS-CITY-CHIEFS'] ?? []])

        <!--blue-light-gray-with-darker TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.LAS-VEGAS-RAIDERS',['data' => $weatherData['LAS-VEGAS-RAIDERS'],
       'games'   => $games['LAS-VEGAS-RAIDERS'],'teamStats' => $teamStats['LAS-VEGAS-RAIDERS'],'situational' => $situational['LAS-VEGAS-RAIDERS'] ?? [], 'injuries' => $injuriesData['LAS-VEGAS-RAIDERS'] ?? null, 'margins' => $marginsData['LAS-VEGAS-RAIDERS'] ?? []])

        <!--yellow-orange-with-blueish TABLE COLOR-->
        @include('pages.sub-tables-2026_dynamic.LOS-ANGELES-CHARGERS',['data' => $weatherData['LOS-ANGELES-CHARGERS'],
       'games'   => $games['LOS-ANGELES-CHARGERS'],'teamStats' => $teamStats['LOS-ANGELES-CHARGERS'],'situational' => $situational['LOS-ANGELES-CHARGERS'] ?? [], 'injuries' => $injuriesData['LOS-ANGELES-CHARGERS'] ?? null, 'margins' => $marginsData['LOS-ANGELES-CHARGERS'] ?? []])

        
        
    </div>

    <!--SPORTS DATA SCHEDULE TABLES-->
    @include('pages.sub-sportsdata-schedule-2025_reg.sportsdata-schedule')
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var today = new Date();
    today.setHours(0, 0, 0, 0);

    document.querySelectorAll('.table_ou').forEach(function (table) {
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
});
</script>

@endsection