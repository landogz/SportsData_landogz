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

    

    .border-dark-red-light-brown-solid-header-memphis .fourteen-px,.border-dark-red-light-brown-solid-header-texastech .fourteen-px,.border-dark-red-light-brown-solid-header-unlv .fourteen-px,.border-blue-solid-header .fourteen-px, .border-red-solid-header .fourteen-px, .border-dark-light-green-solid-header .fourteen-px, .border-red-yellow-solid-header .fourteen-px, .border-orange-violet-solid-header .fourteen-px, .border-sky-blue-solid-header .fourteen-px, .border-green-yellow-solid-header .fourteen-px, .border-purple-yellow-solid-header .fourteen-px, .border-red-black-solid-header .fourteen-px, .border-sky-blue-black-solid-header .fourteen-px, .border-gold-black-solid-header .fourteen-px, .border-red-brown-solid-header .fourteen-px, .border-light-gold-red-solid-header .fourteen-px, .border-light-blue-yellow-solid-header .fourteen-px, .border-dark-red-light-brown-solid-header .fourteen-px, .border-light-green-dark-blue-solid-header .fourteen-px, .border-light-red-light-blue-solid-header .fourteen-px, .border-light-blue-orange-blue-green-solid-header .fourteen-px, .border-dark-blue-light-red-solid-header .fourteen-px, .border-medium-green-solid-header .fourteen-px, 
    .border-medium-green-solid-header .fourteen-px, .border-dark-red-light-brown-solid-header-georgiatech 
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
    ,.border-dark-red-light-brown-solid-header-arizona-st .fourteen-px  ,.border-dark-red-light-brown-solid-header-smu .fourteen-px,.border-dark-red-light-brown-solid-header-georgiatech .fourteen-px{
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


        
        /* Dirty Dozen - Second Six - INDIANA, MEMPHIS, OLE-MISS, TEXAS-TECH, UNLV, GEORGIA-TECH */
           .sky-blue-table {
            grid-area: 56;
        }
        .light-red-light-blue-table-indiana {
            grid-area: 58;
        }
        .dark-red-light-brown-table-texastech {
            grid-area: 60;
        }
        .dark-red-light-brown-table-unlv{
            grid-area: 62;
        }
        
        .dark-red-light-brown-table-memphis {
            grid-area: 64;
        }
        .dark-red-light-brown-table-georgiatech {
            grid-area: 66;
        }

        .first-col{
   width: 50% !important;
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
    padding: 0px 5px !important;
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
</style>



<style>
/* Single Line Margins Design */
.margins-list {
    max-height: 150px;
    overflow-y: auto;
    padding-right: 8px;
}
.margin-synopsis{
    font-size: 15px;
}

.margin-line {
    background: #ffffff;
    border: 1px solid #e8e9ea;
    border-radius: 8px;
    margin-bottom: 2px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.margin-line:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-1px);
}

.margin-rating {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.rating-number {
    font-weight: 700;
    font-size: 1.1rem;
    color: #2c3e50;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stars {
    display: flex;
    gap: 1px;
}

.stars i {
    color: #ffc107;
    font-size: 0.9rem;
}

.pass-badge {
    background: #6c757d;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.team-logo {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    flex-shrink: 0;
}

.team-logo-fallback {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 0.8rem;
    box-shadow: 0 2px 4px rgba(30,64,175,0.3);
    flex-shrink: 0;
}

.margin-title {
    flex: 1;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.95rem;
    line-height: 1.3;
}

.result-badge {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    /* box-shadow: 0 2px 4px rgba(0,0,0,0.15); */
    flex-shrink: 0;
}


.no-margins {
    padding: 24px;
    text-align: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    border: 2px dashed #dee2e6;
}

.no-margins i {
    font-size: 2rem;
    color: #6c757d;
    margin-bottom: 12px;
}

.no-margins p {
    font-size: 0.95rem;
    font-weight: 500;
    color: #6c757d;
    margin: 0;
}


    /* Clean Weather Card Styles */
    .professional-weather-card {
        background: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 5px;
        margin: 5px 0;
        font-family: Arial, sans-serif;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .weather-card-header {
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 15px;
        padding-bottom: 10px;
    }
    
    .weather-header-section {
        text-align: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .weather-main-info {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }
    
    .weather-main-icon {
        width: 60px;
        height: 60px;
        object-fit: contain;
    }
    
    .weather-temperature {
        font-size: 1.8rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }
    
    .weather-condition {
        font-size: 1.1rem;
        color: #666;
        text-transform: capitalize;
    }
    
    .weather-stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 15px;
    }
    
    .weather-stat-item {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 10px;
        text-align: center;
    }
    
    .stat-icon {
        margin-bottom: 8px;
    }
    
    .stat-icon i {
        font-size: 1.2rem;
        color: #6c757d;
    }
    
    .stat-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 3px;
    }
    
    .stat-label {
        font-size: 0.85rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .weather-location {
        text-align: center;
        margin-bottom: 10px;
        font-size: 0.95rem;
        color: #666;
    }
    
    .weather-location i {
        margin-right: 5px;
        color: #dc3545;
    }
    
    .weather-description {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 10px;
    }
    
    .weather-description p {
        margin: 0;
        font-size: 0.95rem;
        line-height: 1.5;
        color: #555;
        text-align: center;
    }
    
    @media (max-width: 768px) {
        .professional-weather-card {
            padding: 10px !important;
            margin: 5px 0 !important;
        }
        
        .weather-card-header h5 {
            font-size: 1.1rem !important;
            margin-bottom: 10px !important;
        }
        
        .weather-card-header h5 i {
            font-size: 1rem !important;
        }
        
        .weather-main-info {
            flex-direction: column;
            gap: 8px;
        }
        
        .weather-main-icon {
            width: 50px !important;
            height: 50px !important;
        }
        
        .weather-temperature {
            font-size: 1.5rem !important;
            margin-bottom: 3px !important;
        }
        
        .weather-condition {
            font-size: 0.95rem !important;
        }
        
        .weather-stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 10px !important;
        }
        
        .weather-stat-item {
            padding: 6px 4px !important;
        }
        
        .stat-icon {
            margin-bottom: 4px !important;
        }
        
        .stat-icon i {
            font-size: 0.9rem !important;
        }
        
        .stat-value {
            font-size: 0.95rem !important;
            margin-bottom: 2px !important;
        }
        
        .stat-label {
            font-size: 0.7rem !important;
            letter-spacing: 0.3px !important;
        }
        
        .weather-location {
            font-size: 0.85rem !important;
            margin-bottom: 8px !important;
        }
        
        .weather-description {
            padding: 8px !important;
        }
        
        .weather-description p {
            font-size: 0.85rem !important;
            line-height: 1.4 !important;
        }
    }
    
    @media (max-width: 480px) {
        .professional-weather-card {
            padding: 8px !important;
            margin: 3px 0 !important;
        }
        
        .weather-card-header h5 {
            font-size: 1rem !important;
            margin-bottom: 8px !important;
        }
        
        .weather-main-icon {
            width: 45px !important;
            height: 45px !important;
        }
        
        .weather-temperature {
            font-size: 1.3rem !important;
        }
        
        .weather-condition {
            font-size: 0.9rem !important;
        }
        
        .weather-stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }
        
        .weather-stat-item {
            padding: 5px 3px !important;
        }
        
        .stat-icon {
            margin-bottom: 3px !important;
        }
        
        .stat-icon i {
            font-size: 0.85rem !important;
        }
        
        .stat-value {
            font-size: 0.9rem !important;
            margin-bottom: 1px !important;
        }
        
        .stat-label {
            font-size: 0.65rem !important;
            letter-spacing: 0.2px !important;
        }
        
        .weather-location {
            font-size: 0.8rem !important;
        }
        
        .weather-description {
            padding: 6px !important;
        }
        
        .weather-description p {
            font-size: 0.8rem !important;
        }
    }

    /* Dimming/Fog Effect for Modal - Theatre Spotlight Effect */
.page-fog-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #3a3a3a;
    z-index: 1040;
    pointer-events: none;
    opacity: 0;
    transition: opacity 1.5s ease-in-out;
}

.page-fog-overlay.active {
    opacity: 1;
}

/* Ensure modal stays above the fog */
#synopsisModal {
    z-index: 9999 !important;
}

#synopsisModal .modal-dialog {
    z-index: 10000 !important;
}

/* Modal Margin Header Styles */
.modal-margin-header {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: 1px solid #e3e6ea;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 32px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
}

.modal-margin-header::before {
    content: '';
    position: absolute;
    top: -20px;
    right: -20px;
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, rgba(0,123,255,0.1) 0%, rgba(40,167,69,0.1) 100%);
    border-radius: 50%;
    z-index: 0;
}

.modal-margin-content {
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    z-index: 1;
    flex-wrap: wrap;
}

.modal-rating-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    min-width: 80px;
}

.modal-rating-number {
    font-weight: 700;
    font-size: 1.5rem;
    color: #2c3e50;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px solid #dee2e6;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.modal-rating-stars {
    display: flex;
    gap: 2px;
}

.modal-rating-stars .fas {
    color: #ffc107;
    font-size: 1.2rem;
}

.modal-pass-badge {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.modal-team-logo-container {
    width: 100px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
}

.modal-team-logo {
    width: 100%;
    height: 100%;
    /* object-fit: cover; */
}

.modal-title-section {
    flex: 1;
    min-width: 200px;
}

.modal-title {
    font-weight: 600;
    color: #2c3e50;
    font-size: 1.3rem;
    line-height: 1.4;
    margin: 0;
    word-wrap: break-word;
}

.modal-result-badge {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.modal-result-icon {
    width: 50px;
    height: 50px;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
    /* Remove backdrop and set high z-index for modal on mobile */
    #synopsisModal.modal.show {
        z-index: 9999 !important;
    }

    .modal-result-badge{
        flex-direction: row !important;
    }
    #synopsisModal.modal-backdrop,
    .modal-backdrop.show,
    .modal-backdrop {
        display: none !important;
        opacity: 0 !important;
        background: transparent !important;
        pointer-events: none !important;
    }
    
    body.modal-open {
        overflow: auto !important;
        padding-right: 0 !important;
    }
    
    /* Modal Dialog */
    #synopsisModal .modal-dialog {
        margin: 0.5rem !important;
        max-width: calc(100% - 1rem) !important;
        z-index: 9999 !important;
    }
    
    #synopsisModal {
        z-index: 9999 !important;
    }
    
    #synopsisModal .modal-content {
        border-radius: 8px !important;
        z-index: 9999 !important;
    }
    
    /* Modal Header */
    #synopsisModal .modal-header {
        padding: 12px 15px !important;
    }
    
    #synopsisModal .modal-title {
        font-size: 1rem !important;
    }
    
    #synopsisModal .btn-close {
        font-size: 1.5rem !important;
        padding: 0.25rem 0.5rem !important;
    }
    
    /* Modal Body */
    #synopsisModal .modal-body {
        max-height: 75vh !important;
        padding: 15px !important;
    }
    
    #synopsisContent {
        font-size: 0.9rem !important;
        line-height: 1.5 !important;
    }
    
    /* Modal Margin Header */
    .modal-margin-header {
        padding: 15px !important;
        margin-bottom: 20px !important;
    }
    
    .modal-margin-content {
        gap: 12px !important;
        flex-wrap: wrap !important;
    }
    
    .modal-rating-section {
        min-width: 50px !important;
    }
    
    .modal-rating-number {
        width: 32px !important;
        height: 32px !important;
        font-size: 1.1rem !important;
    }
    
    .modal-rating-stars .fas {
        font-size: 1rem !important;
    }
    
    .modal-team-logo-container {
        width: 50px !important;
        height: 50px !important;
    }
    
    .modal-result-badge {
        width: 32px !important;
        height: 32px !important;
    }
    
    .modal-result-icon {
        width: 100% !important;
        height: 100% !important;
    }
    
    .modal-title {
        font-size: 1rem !important;
    }
    
    .modal-title-section {
        min-width: 150px !important;
        flex: 1 1 100% !important;
    }
    
    /* Modal Footer */
    #synopsisModal .modal-footer {
        padding: 10px 15px !important;
    }
    
    #synopsisModal .modal-footer .btn {
        font-size: 0.9rem !important;
        padding: 8px 16px !important;
    }
    
    /* Move button to left side on mobile */
    #button.show {
        position: fixed !important;
        left: 10px !important;
        right: auto !important;
        z-index: 1000 !important;
    }
}

@media (max-width: 480px) {
    /* Remove backdrop and set high z-index for modal on mobile */
    #synopsisModal.modal.show {
        z-index: 9999 !important;
    }
    
    #synopsisModal.modal-backdrop,
    .modal-backdrop.show,
    .modal-backdrop {
        display: none !important;
        opacity: 0 !important;
        background: transparent !important;
        pointer-events: none !important;
    }
    
    body.modal-open {
        overflow: auto !important;
        padding-right: 0 !important;
    }
    
    /* Modal Dialog */
    #synopsisModal .modal-dialog {
        margin: 0.25rem !important;
        max-width: calc(100% - 0.5rem) !important;
        z-index: 9999 !important;
    }
    
    #synopsisModal {
        z-index: 9999 !important;
    }
    
    /* Move button to left side on mobile */
    #button.show {
        position: fixed !important;
        left: 0 !important;
        right: auto !important;
        z-index: 1000 !important;
    }
    
    /* Modal Header */
    #synopsisModal .modal-header {
        padding: 10px 12px !important;
    }
    
    #synopsisModal .modal-title {
        font-size: 0.95rem !important;
    }
    
    #synopsisModal .btn-close {
        font-size: 1.3rem !important;
        padding: 0.2rem 0.4rem !important;
    }
    
    /* Modal Body */
    #synopsisModal .modal-body {
        max-height: 80vh !important;
        padding: 12px !important;
    }
    
    #synopsisContent {
        font-size: 0.85rem !important;
        line-height: 1.4 !important;
    }
    
    #synopsisContent p {
        margin-bottom: 12px !important;
    }
    
    /* Modal Margin Header */
    .modal-margin-header {
        padding: 12px !important;
        margin-bottom: 15px !important;
    }
    
    .modal-margin-content {
        flex-direction: column !important;
        text-align: center !important;
        gap: 10px !important;
    }
    
    .modal-rating-section {
        order: 1 !important;
        min-width: auto !important;
    }
    
    .modal-rating-number {
        width: 28px !important;
        height: 28px !important;
        font-size: 1rem !important;
    }
    
    .modal-rating-stars .fas {
        font-size: 0.9rem !important;
    }
    
    .modal-result-badge:first-of-type {
        order: 2 !important;
        width: 28px !important;
        height: 28px !important;
    }
    
    .modal-team-logo-container {
        order: 3 !important;
        width: 45px !important;
        height: 45px !important;
    }
    
    .modal-title-section {
        order: 4 !important;
        min-width: 100% !important;
        margin-top: 5px !important;
    }
    
    .modal-title-section .modal-title {
        font-size: 0.95rem !important;
        word-break: break-word !important;
    }
    
    .modal-result-badge:last-of-type {
        order: 5 !important;
        width: 28px !important;
        height: 28px !important;
    }
    
    /* Modal Footer */
    #synopsisModal .modal-footer {
        padding: 8px 12px !important;
    }
    
    #synopsisModal .modal-footer .btn {
        font-size: 0.85rem !important;
        padding: 6px 12px !important;
    }
}

.margin-synopsis p{
                                    height: 194px;
                                    overflow: hidden;margin-top: 20px;
                                    padding: 5px;
                                    text-align: justify;
                                }
       .text-warning {
    color:purple !important;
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
        display: none;
        align-items: center;
        min-height: 20px;
        width: 100%;
    }

    .tendency-bracket-line.active {
        display: flex;
    }

    .tendency-bracket-left {
        position: absolute;
        left: 0;
        color: #ff6000;
        font-size: 13px;
        font-weight: bold;
        line-height: 1;
        z-index: 1;
    }

    .tendency-bracket-right {
        position: absolute;
        right: 0;
        color: #ff6000;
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
    .tendency-bracket-content h6, .tendency-text-no-bracket h6{
        font-weight: 800 !important;
    }

    @media only screen and (max-width: 767px) {
    .bulk-various-color-table-wrapper table {
        width: 100% !important;
        margin-inline: auto;
    }
    
    /* Move button to left side on mobile */
    #button.show {
        position: fixed !important;
        left: 0 !important;
        right: auto !important;
        z-index: 1000 !important;
    }
}

.table_ou {
    height: 293px !important;
}
div[class*='-solid-table'] > div[class*='tendencies-']:first-child {
    height: 210px !important;
}
    
@media only screen and (max-width: 600px) {
    .table-contents-header {
        margin-top: 0px !important;
    }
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

<div class="container container-max-width-custom">

    <!--TABLE OF CONTENTS-->
    @include('pages.sub-sportsdata-table-contents-2026.sub-table-contents_cfb')

<!--VARIOUS COLOR TABLES-->
<div class="bulk-various-color-table-wrapper">

    <!--#####################################################################-->
    <!-- <div class="column-span-every-division">
        @include('pages.sub-title-division.one-every-division')
    </div> -->
    <div class="column-span-every-division">
        @include('pages.sub-title-division-cfb-2025_reg_seasons.one-every-division-cfb')
    </div>
    @include('pages.sub-tables-cfb-2025_reg_seasons.TEXAS', ['weather' => $weatherData['TEXAS'] ?? null, 'injuries' => $injuriesData['TEXAS'] ?? null, 'margins' => $marginsData['TEXAS'] ?? null, 'games' => $games['TEXAS'] ?? null, 'teamStats' => $teamStats['TEXAS'] ?? null, 'tendencies' => $tendenciesData['TEXAS'] ?? null, 'boxes' => $boxesData['TEXAS'] ?? null, 'rushingStats' => $rushingStatsData['TEXAS'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.PENN-ST', ['weather' => $weatherData['PENN-ST'] ?? null, 'injuries' => $injuriesData['PENN-ST'] ?? null, 'margins' => $marginsData['PENN-ST'] ?? null, 'games' => $games['PENN-ST'] ?? null, 'teamStats' => $teamStats['PENN-ST'] ?? null, 'tendencies' => $tendenciesData['PENN-ST'] ?? null, 'boxes' => $boxesData['PENN-ST'] ?? null, 'rushingStats' => $rushingStatsData['PENN-ST'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.GEORGIA', ['weather' => $weatherData['GEORGIA'] ?? null, 'injuries' => $injuriesData['GEORGIA'] ?? null, 'margins' => $marginsData['GEORGIA'] ?? null, 'games' => $games['GEORGIA'] ?? null, 'teamStats' => $teamStats['GEORGIA'] ?? null, 'tendencies' => $tendenciesData['GEORGIA'] ?? null, 'boxes' => $boxesData['GEORGIA'] ?? null, 'rushingStats' => $rushingStatsData['GEORGIA'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.OHIO-STATE', ['weather' => $weatherData['OHIO-STATE'] ?? null, 'injuries' => $injuriesData['OHIO-STATE'] ?? null, 'margins' => $marginsData['OHIO-STATE'] ?? null, 'games' => $games['OHIO-STATE'] ?? null, 'teamStats' => $teamStats['OHIO-STATE'] ?? null, 'tendencies' => $tendenciesData['OHIO-STATE'] ?? null, 'boxes' => $boxesData['OHIO-STATE'] ?? null, 'rushingStats' => $rushingStatsData['OHIO-STATE'] ?? []])

    <div class="column-span-every-division">
        @include('pages.sub-title-division-cfb-2025_reg_seasons.two-every-division-cfb')
    </div>

    @include('pages.sub-tables-cfb-2025_reg_seasons.CLEMSON', ['weather' => $weatherData['CLEMSON'] ?? null, 'injuries' => $injuriesData['CLEMSON'] ?? null, 'margins' => $marginsData['CLEMSON'] ?? null, 'games' => $games['CLEMSON'] ?? null, 'teamStats' => $teamStats['CLEMSON'] ?? null, 'tendencies' => $tendenciesData['CLEMSON'] ?? null, 'boxes' => $boxesData['CLEMSON'] ?? null, 'rushingStats' => $rushingStatsData['CLEMSON'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.LSU', ['weather' => $weatherData['LSU'] ?? null, 'injuries' => $injuriesData['LSU'] ?? null, 'margins' => $marginsData['LSU'] ?? null, 'games' => $games['LSU'] ?? null, 'teamStats' => $teamStats['LSU'] ?? null, 'tendencies' => $tendenciesData['LSU'] ?? null, 'boxes' => $boxesData['LSU'] ?? null, 'rushingStats' => $rushingStatsData['LSU'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.MIAMI', ['weather' => $weatherData['MIAMI'] ?? null, 'injuries' => $injuriesData['MIAMI'] ?? null, 'margins' => $marginsData['MIAMI'] ?? null, 'games' => $games['MIAMI'] ?? null, 'teamStats' => $teamStats['MIAMI'] ?? null, 'tendencies' => $tendenciesData['MIAMI'] ?? null, 'boxes' => $boxesData['MIAMI'] ?? null, 'rushingStats' => $rushingStatsData['MIAMI'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.NOTRE-DAME', ['weather' => $weatherData['NOTRE-DAME'] ?? null, 'injuries' => $injuriesData['NOTRE-DAME'] ?? null, 'margins' => $marginsData['NOTRE-DAME'] ?? null, 'games' => $games['NOTRE-DAME'] ?? null, 'teamStats' => $teamStats['NOTRE-DAME'] ?? null, 'tendencies' => $tendenciesData['NOTRE-DAME'] ?? null, 'boxes' => $boxesData['NOTRE-DAME'] ?? null, 'rushingStats' => $rushingStatsData['NOTRE-DAME'] ?? []])

    <div class="column-span-every-division">
        @include('pages.sub-title-division-cfb-2025_reg_seasons.three-every-division-cfb')
    </div> 

    @include('pages.sub-tables-cfb-2025_reg_seasons.ALABAMA', ['weather' => $weatherData['ALABAMA'] ?? null, 'injuries' => $injuriesData['ALABAMA'] ?? null, 'margins' => $marginsData['ALABAMA'] ?? null, 'games' => $games['ALABAMA'] ?? null, 'teamStats' => $teamStats['ALABAMA'] ?? null, 'tendencies' => $tendenciesData['ALABAMA'] ?? null, 'boxes' => $boxesData['ALABAMA'] ?? null, 'rushingStats' => $rushingStatsData['ALABAMA'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.OREGON', ['weather' => $weatherData['OREGON'] ?? null, 'injuries' => $injuriesData['OREGON'] ?? null, 'margins' => $marginsData['OREGON'] ?? null, 'games' => $games['OREGON'] ?? null, 'teamStats' => $teamStats['OREGON'] ?? null, 'tendencies' => $tendenciesData['OREGON'] ?? null, 'boxes' => $boxesData['OREGON'] ?? null, 'rushingStats' => $rushingStatsData['OREGON'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.SOUTH-CAROLINA', ['weather' => $weatherData['SOUTH-CAROLINA'] ?? null, 'injuries' => $injuriesData['SOUTH-CAROLINA'] ?? null, 'margins' => $marginsData['SOUTH-CAROLINA'] ?? null, 'games' => $games['SOUTH-CAROLINA'] ?? null, 'teamStats' => $teamStats['SOUTH-CAROLINA'] ?? null, 'tendencies' => $tendenciesData['SOUTH-CAROLINA'] ?? null, 'boxes' => $boxesData['SOUTH-CAROLINA'] ?? null, 'rushingStats' => $rushingStatsData['SOUTH-CAROLINA'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.TEXAS-A-M', ['weather' => $weatherData['TEXAS-A-M'] ?? null, 'injuries' => $injuriesData['TEXAS-A-M'] ?? null, 'margins' => $marginsData['TEXAS-A-M'] ?? null, 'games' => $games['TEXAS-A-M'] ?? null, 'teamStats' => $teamStats['TEXAS-A-M'] ?? null, 'tendencies' => $tendenciesData['TEXAS-A-M'] ?? null, 'boxes' => $boxesData['TEXAS-A-M'] ?? null, 'rushingStats' => $rushingStatsData['TEXAS-A-M'] ?? []])

    <div class="column-span-every-division">
        @include('pages.sub-title-division-cfb-2025_reg_seasons.four-every-division-cfb')
    </div> 

    @include('pages.sub-tables-cfb-2025_reg_seasons.SMU', ['weather' => $weatherData['SMU'] ?? null, 'injuries' => $injuriesData['SMU'] ?? null, 'margins' => $marginsData['SMU'] ?? null, 'games' => $games['SMU'] ?? null, 'teamStats' => $teamStats['SMU'] ?? null, 'tendencies' => $tendenciesData['SMU'] ?? null, 'boxes' => $boxesData['SMU'] ?? null, 'rushingStats' => $rushingStatsData['SMU'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.FLORIDA1', ['weather' => $weatherData['FLORIDA1'] ?? null, 'injuries' => $injuriesData['FLORIDA1'] ?? null, 'margins' => $marginsData['FLORIDA1'] ?? null, 'games' => $games['FLORIDA1'] ?? null, 'teamStats' => $teamStats['FLORIDA1'] ?? null, 'tendencies' => $tendenciesData['FLORIDA1'] ?? null, 'boxes' => $boxesData['FLORIDA1'] ?? null, 'rushingStats' => $rushingStatsData['FLORIDA1'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.KANSAS-ST', ['weather' => $weatherData['KANSAS-ST'] ?? null, 'injuries' => $injuriesData['KANSAS-ST'] ?? null, 'margins' => $marginsData['KANSAS-ST'] ?? null, 'games' => $games['KANSAS-ST'] ?? null, 'teamStats' => $teamStats['KANSAS-ST'] ?? null, 'tendencies' => $tendenciesData['KANSAS-ST'] ?? null, 'boxes' => $boxesData['KANSAS-ST'] ?? null, 'rushingStats' => $rushingStatsData['KANSAS-ST'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.MICHIGAN', ['weather' => $weatherData['MICHIGAN'] ?? null, 'injuries' => $injuriesData['MICHIGAN'] ?? null, 'margins' => $marginsData['MICHIGAN'] ?? null, 'games' => $games['MICHIGAN'] ?? null, 'teamStats' => $teamStats['MICHIGAN'] ?? null, 'tendencies' => $tendenciesData['MICHIGAN'] ?? null, 'boxes' => $boxesData['MICHIGAN'] ?? null, 'rushingStats' => $rushingStatsData['MICHIGAN'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.BYU', ['weather' => $weatherData['BYU'] ?? null, 'injuries' => $injuriesData['BYU'] ?? null, 'margins' => $marginsData['BYU'] ?? null, 'games' => $games['BYU'] ?? null, 'teamStats' => $teamStats['BYU'] ?? null, 'tendencies' => $tendenciesData['BYU'] ?? null, 'boxes' => $boxesData['BYU'] ?? null, 'rushingStats' => $rushingStatsData['BYU'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.ILLINOIS', ['weather' => $weatherData['ILLINOIS'] ?? null, 'injuries' => $injuriesData['ILLINOIS'] ?? null, 'margins' => $marginsData['ILLINOIS'] ?? null, 'games' => $games['ILLINOIS'] ?? null, 'teamStats' => $teamStats['ILLINOIS'] ?? null, 'tendencies' => $tendenciesData['ILLINOIS'] ?? null, 'boxes' => $boxesData['ILLINOIS'] ?? null, 'rushingStats' => $rushingStatsData['ILLINOIS'] ?? []])

    <div class="column-span-every-division">
        @include('pages.sub-title-division-cfb-2025_reg_seasons.five-every-division-cfb')
    </div>

    @include('pages.sub-tables-cfb-2025_reg_seasons.IOWA', ['weather' => $weatherData['IOWA'] ?? null, 'injuries' => $injuriesData['IOWA'] ?? null, 'margins' => $marginsData['IOWA'] ?? null, 'games' => $games['IOWA'] ?? null, 'teamStats' => $teamStats['IOWA'] ?? null, 'tendencies' => $tendenciesData['IOWA'] ?? null, 'boxes' => $boxesData['IOWA'] ?? null, 'rushingStats' => $rushingStatsData['IOWA'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.MISSOURI', ['weather' => $weatherData['MISSOURI'] ?? null, 'injuries' => $injuriesData['MISSOURI'] ?? null, 'margins' => $marginsData['MISSOURI'] ?? null, 'games' => $games['MISSOURI'] ?? null, 'teamStats' => $teamStats['MISSOURI'] ?? null, 'tendencies' => $tendenciesData['MISSOURI'] ?? null, 'boxes' => $boxesData['MISSOURI'] ?? null, 'rushingStats' => $rushingStatsData['MISSOURI'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.OKLAHOMA', ['weather' => $weatherData['OKLAHOMA'] ?? null, 'injuries' => $injuriesData['OKLAHOMA'] ?? null, 'margins' => $marginsData['OKLAHOMA'] ?? null, 'games' => $games['OKLAHOMA'] ?? null, 'teamStats' => $teamStats['OKLAHOMA'] ?? null, 'tendencies' => $tendenciesData['OKLAHOMA'] ?? null, 'boxes' => $boxesData['OKLAHOMA'] ?? null, 'rushingStats' => $rushingStatsData['OKLAHOMA'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.AUBURN', ['weather' => $weatherData['AUBURN'] ?? null, 'injuries' => $injuriesData['AUBURN'] ?? null, 'margins' => $marginsData['AUBURN'] ?? null, 'games' => $games['AUBURN'] ?? null, 'teamStats' => $teamStats['AUBURN'] ?? null, 'tendencies' => $tendenciesData['AUBURN'] ?? null, 'boxes' => $boxesData['AUBURN'] ?? null, 'rushingStats' => $rushingStatsData['AUBURN'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.USC', ['weather' => $weatherData['USC'] ?? null, 'injuries' => $injuriesData['USC'] ?? null, 'margins' => $marginsData['USC'] ?? null, 'games' => $games['USC'] ?? null, 'teamStats' => $teamStats['USC'] ?? null, 'tendencies' => $tendenciesData['USC'] ?? null, 'boxes' => $boxesData['USC'] ?? null, 'rushingStats' => $rushingStatsData['USC'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.ARIZONA-STATE', ['weather' => $weatherData['ARIZONA-STATE'] ?? null, 'injuries' => $injuriesData['ARIZONA-STATE'] ?? null, 'margins' => $marginsData['ARIZONA-STATE'] ?? null, 'games' => $games['ARIZONA-STATE'] ?? null, 'teamStats' => $teamStats['ARIZONA-STATE'] ?? null, 'tendencies' => $tendenciesData['ARIZONA-STATE'] ?? null, 'boxes' => $boxesData['ARIZONA-STATE'] ?? null, 'rushingStats' => $rushingStatsData['ARIZONA-STATE'] ?? []])
    
    <div class="column-span-every-division">
        @include('pages.sub-title-division-cfb-2025_reg_seasons.six-every-division-cfb')
    </div>
    @include('pages.sub-tables-cfb-2025_reg_seasons.OLE-MISS', ['weather' => $weatherData['OLE-MISS'] ?? null, 'injuries' => $injuriesData['OLE-MISS'] ?? null, 'margins' => $marginsData['OLE-MISS'] ?? null, 'games' => $games['OLE-MISS'] ?? null, 'teamStats' => $teamStats['OLE-MISS'] ?? null, 'tendencies' => $tendenciesData['OLE-MISS'] ?? null, 'boxes' => $boxesData['OLE-MISS'] ?? null, 'rushingStats' => $rushingStatsData['OLE-MISS'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.INDIANA', ['weather' => $weatherData['INDIANA'] ?? null, 'injuries' => $injuriesData['INDIANA'] ?? null, 'margins' => $marginsData['INDIANA'] ?? null, 'games' => $games['INDIANA'] ?? null, 'teamStats' => $teamStats['INDIANA'] ?? null, 'tendencies' => $tendenciesData['INDIANA'] ?? null, 'boxes' => $boxesData['INDIANA'] ?? null, 'rushingStats' => $rushingStatsData['INDIANA'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.TEXAS-TECH', ['weather' => $weatherData['TEXAS-TECH'] ?? null, 'injuries' => $injuriesData['TEXAS-TECH'] ?? null, 'margins' => $marginsData['TEXAS-TECH'] ?? null, 'games' => $games['TEXAS-TECH'] ?? null, 'teamStats' => $teamStats['TEXAS-TECH'] ?? null, 'tendencies' => $tendenciesData['TEXAS-TECH'] ?? null, 'boxes' => $boxesData['TEXAS-TECH'] ?? null, 'rushingStats' => $rushingStatsData['TEXAS-TECH'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.UNLV', ['weather' => $weatherData['UNLV'] ?? null, 'injuries' => $injuriesData['UNLV'] ?? null, 'margins' => $marginsData['UNLV'] ?? null, 'games' => $games['UNLV'] ?? null, 'teamStats' => $teamStats['UNLV'] ?? null, 'tendencies' => $tendenciesData['UNLV'] ?? null, 'boxes' => $boxesData['UNLV'] ?? null, 'rushingStats' => $rushingStatsData['UNLV'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.MEMPHIS', ['weather' => $weatherData['MEMPHIS'] ?? null, 'injuries' => $injuriesData['MEMPHIS'] ?? null, 'margins' => $marginsData['MEMPHIS'] ?? null, 'games' => $games['MEMPHIS'] ?? null, 'teamStats' => $teamStats['MEMPHIS'] ?? null, 'tendencies' => $tendenciesData['MEMPHIS'] ?? null, 'boxes' => $boxesData['MEMPHIS'] ?? null, 'rushingStats' => $rushingStatsData['MEMPHIS'] ?? []])
    @include('pages.sub-tables-cfb-2025_reg_seasons.GEORGIA-TECH', ['weather' => $weatherData['GEORGIA-TECH'] ?? null, 'injuries' => $injuriesData['GEORGIA-TECH'] ?? null, 'margins' => $marginsData['GEORGIA-TECH'] ?? null, 'games' => $games['GEORGIA-TECH'] ?? null, 'teamStats' => $teamStats['GEORGIA-TECH'] ?? null, 'tendencies' => $tendenciesData['GEORGIA-TECH'] ?? null, 'boxes' => $boxesData['GEORGIA-TECH'] ?? null, 'rushingStats' => $rushingStatsData['GEORGIA-TECH'] ?? []])

    
</div>

</div>

<!-- Fog Overlay for Theatre Spotlight Effect -->
<div id="pageFogOverlay" class="page-fog-overlay"></div>

<!-- Generic Synopsis Modal - USA Theme: Red, White & Blue -->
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
   
// Global function to load weather for any team
// Usage: loadTeamWeather(teamId, teamName, containerId)
function loadTeamWeather(teamId, teamName, containerId) {
    $.ajax({
        url: `https://sportsdata.com/api/weather/${teamId}`,
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            const weatherHtml = `
                <div class="professional-weather-card" style="padding: 12px;display: flex;flex-flow: column;justify-content: space-between;">
                    <div class="weather-card-header">
                        <h5 class="text-dark mb-3 text-center" style="font-weight: 600; font-size: 1.3rem;">
                            <i class="fas fa-cloud-sun me-2"></i> ${data.team} Forecast
                        </h5>
                    </div>
                    
                    <div class="weather-header-section">
                        <div class="weather-main-info">
                            <div class="weather-icon-large">
                                <img src="${data.weatherIcon}" alt="${data.shortForecast}" class="weather-main-icon">
                            </div>
                            <div class="weather-temp-section">
                                <div class="weather-temperature">${data.temperature}</div>
                                <div class="weather-condition">${data.shortForecast}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="weather-stats-grid">
                        <div class="weather-stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-cloud-rain"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">${data.chanceofrain}</div>
                                <div class="stat-label">Rain Chance</div>
                            </div>
                        </div>
                        
                        <div class="weather-stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-wind"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">${data.windSpeed}</div>
                                <div class="stat-label">Wind Speed</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="weather-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>${data.city}, ${data.state}</span>
                    </div>
                    
                    <div class="weather-description">
                        <p>${data.detailedForecast}</p>
                    </div>
                </div>
            `;
            
            $(`#${containerId}`).html(weatherHtml);
        },
        error: function(xhr, status, error) {
            // console.error('Error loading weather data:', error);
            $(`#${containerId}`).html(`
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Unable to load weather data for ${teamName}
                </div>
            `);
        }
    });
}



// Global function to handle mobile layout for any team
// Usage: handleMobileLayout(weatherContainerId, rightSideContainerId)
// This function resets floating styles on mobile (pulls containers down) without moving DOM elements
// On desktop, it does nothing to preserve floating functionality
function handleMobileLayout(weatherContainerId = 'weather-container', rightSideContainerId = 'rightsidehere_texas') {
    const weatherContainer = document.getElementById(weatherContainerId);
    const rightSideContainer = document.getElementById(rightSideContainerId);
    
    if (!weatherContainer || !rightSideContainer) return;
    
    const isMobile = window.innerWidth <= 768;
    
    // Find the parent content container that has floating styles applied
    // weather-content-{team} is typically the parent of weather-container-{team}
    let weatherContent = weatherContainer.closest('[id^="weather-content-"]');
    if (!weatherContent) {
        // Fallback: try to find by traversing up the DOM tree
        weatherContent = weatherContainer.parentElement;
        while (weatherContent && weatherContent !== document.body) {
            if (weatherContent.id && weatherContent.id.includes('weather-content')) {
                break;
            }
            weatherContent = weatherContent.parentElement;
        }
        // If still not found, use parent as fallback
        if (!weatherContent || weatherContent === document.body) {
            weatherContent = weatherContainer.parentElement;
        }
    }
    
    if (isMobile) {
        // Mobile: Reset floating styles to pull containers down (not floating)
        // Only reset if containers are visible
        if (weatherContent && weatherContent.style.display !== 'none') {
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
        
        // Reset right side container styles
        if (rightSideContainer && rightSideContainer.style.display !== 'none') {
            rightSideContainer.style.position = 'static';
            rightSideContainer.style.top = 'auto';
            rightSideContainer.style.left = 'auto';
            rightSideContainer.style.width = 'auto';
            rightSideContainer.style.zIndex = 'auto';
            rightSideContainer.style.maxHeight = 'none';
            rightSideContainer.style.overflowY = 'visible';
            rightSideContainer.style.overflowX = 'visible';
            rightSideContainer.style.background = 'transparent';
            rightSideContainer.style.borderRadius = '0';
            rightSideContainer.style.boxShadow = 'none';
        }
    } else {
        // Desktop: Do nothing - let floating styles remain intact
        // Floating functionality will be handled by other functions (makeSingleContainerFloat, etc.)
    }
}



// Global function to handle window resize for any team
// Usage: handleResize(weatherContainerId, rightSideContainerId)
function handleResize(weatherContainerId = 'weather-container', rightSideContainerId = 'rightsidehere_texas') {
    handleMobileLayout(weatherContainerId, rightSideContainerId);
}

// Global function to show synopsis modal for any team
// Usage: showSynopsisModal(marginId, title, modalId, contentId)
function showSynopsisModal(marginId, title, modalId = 'synopsisModal', contentId = 'synopsisContent') {
    // Try multiple selectors to find the synopsis element
    let synopsisElement = document.querySelector(`[onclick*="showSynopsisModal(${marginId}"]`);
    
    if (!synopsisElement) {
        // Try alternative selector
        synopsisElement = document.querySelector(`[data-synopsis]`);
    }
    
    const synopsis = synopsisElement ? synopsisElement.getAttribute('data-synopsis') : '';
    
    // Get margin data from data attributes
    const rating = synopsisElement ? synopsisElement.getAttribute('data-rating') : '2';
    const result = synopsisElement ? synopsisElement.getAttribute('data-result') : 'Win';
    
    // Get logo from data-team-logo (which contains $margin['logo'])
    let teamLogo = synopsisElement ? synopsisElement.getAttribute('data-team-logo') : '';
    
    // If no logo found, use a default CFB logo
    if (!teamLogo || teamLogo === '') {
        teamLogo = 'img/CFB_Helmets/texas.png';
    }
    
    // Ensure logo path starts with / if it's a relative path
    if (teamLogo && !teamLogo.startsWith('http') && !teamLogo.startsWith('/')) {
        teamLogo = '/' + teamLogo;
    }
    
    const imageDisplay = synopsisElement ? synopsisElement.getAttribute('data-image-display') : 'money.png';
  
    // Set the modal title
    // document.getElementById('synopsisModalLabel').innerHTML = `<i class="fas fa-file-text me-2"></i>${title}`;
    
    // Set the synopsis content (decode HTML entities and render as HTML)
    let synopsisContent = synopsis || '<p>No synopsis content available.</p>';
    
    // Decode HTML entities manually
    synopsisContent = synopsisContent
        .replace(/&nbsp;/g, ' ')
        .replace(/&#39;/g, "'")
        .replace(/&amp;/g, '&')
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&quot;/g, '"')
        .replace(/&#x27;/g, "'")
        .replace(/&#x2F;/g, '/');
    
    // Generate stars based on rating
    let starsHtml = '';
    let ratingNum = 0;
    if (rating === 'Pass' || rating === 'PASS') {
        // starsHtml = '<span class="pass-badge" style="background: #6c757d; color: white; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">PASS</span>';
    } else {
        ratingNum = parseInt(rating) || 0;
        for (let i = 0; i < ratingNum; i++) {
            starsHtml += '<i class="fas fa-star" style="color: #ffc107; font-size: 2.2rem;"></i>';
        }
    }

    // Add professional mobile-optimized margin header with real database data
    const contentWithHeading = `
        <div class="modal-margin-header">
            <div class="modal-margin-content">
                <!-- Rating section -->
                ${rating === 'Pass' || rating === 'PASS' ? 
                        `<div class="modal-pass-badge">PASS</div>` : 
                        `<h3 class="modal-title">${rating}</h3>`
                    }
                        
                <div class="modal-result-badge" ${ratingNum === 2 ? 'style="flex-direction: column;"' : ''}>
                    ${starsHtml}
                </div>
                
                <!-- Team logo -->
                <div class="modal-team-logo-container">
                    <img src="${teamLogo.startsWith('http') || teamLogo.startsWith('/') ? teamLogo : '/' + teamLogo.replace(/^\/+/, '')}" alt="Team Logo" class="modal-team-logo" onerror="this.src='/img/CFB_Helmets/texas.png';">
                </div>
                
                <!-- Title section -->
                <div class="modal-title-section">
                    <h3 class="modal-title">${title}</h3>
                </div>
                
                <!-- Result badge -->
                <div class="modal-result-badge">
                    <img src="/img/adds/${imageDisplay}" alt="${result}" class="modal-result-icon">
                </div>
            </div>
        </div>
        ${synopsisContent}`;
    
    document.getElementById(contentId).innerHTML = contentWithHeading;
    
    // Show the modal using jQuery without backdrop
    $(`#${modalId}`).modal({
        backdrop: false,
        keyboard: true
    });
    $(`#${modalId}`).modal('show');
    
    // Ensure modal has high z-index and remove any backdrop
    $(`#${modalId}`).css('z-index', '9999');
    $('.modal-backdrop').remove();
    $('body').removeClass('modal-open');
    $('body').css('padding-right', '0');
    
    // Theatre Spotlight Effect: Start fog after delay
    clearTimeout(window.fogTimeout); // Clear any existing timeout
    window.fogTimeout = setTimeout(() => {
        // Only activate fog if modal is still open
        if ($(`#${modalId}`).hasClass('show')) {
            $('#pageFogOverlay').addClass('active');
        }
    }, 1000); // 1 second delay for dramatic effect
    
    // Remove fog when modal closes
    $(`#${modalId}`).off('hidden.bs.modal.fog').on('hidden.bs.modal.fog', function() {
        clearTimeout(window.fogTimeout);
        $('#pageFogOverlay').removeClass('active');
    });
}
</script>

<script>
// Auto-apply tendency-description-active class to all teams (client-side)
// Adds brackets and removes old inline orange styles without editing each team file
$(function() {
    try {
        var $descriptions = $("h6[id$='-description-1'], h6[id$='-description-2'], h6[id$='-description-3']");
        $descriptions.each(function() {
            var $el = $(this);
            var styleAttr = $el.attr('style') || '';
            if (/color:\s*orange/i.test(styleAttr)) {
                $el.addClass('tendency-description-active');
                // Remove inline color and font-size so only brackets are orange
                styleAttr = styleAttr
                    .replace(/font-size:\s*13px;?/gi, '')
                    .replace(/color:\s*orange;?/gi, '')
                    .trim();
                $el.attr('style', styleAttr);
            }
        });
    } catch (e) {
        // no-op
    }
});

// Select all divs whose class contains '-solid-table'
const solidTables = document.querySelectorAll("div[class*='-solid-table']");

solidTables.forEach(table => {
    // Find the first child div whose class contains 'tendencies-'
    const firstTendencies = Array.from(table.children).find(child => 
        child.className.includes('tendencies-')
    );

    if (firstTendencies) {
        firstTendencies.style.height = '219px';
    }
});
</script>

@endsection