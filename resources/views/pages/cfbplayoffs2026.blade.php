@extends('layouts.default')
@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v=cfb-hero-48">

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
    .border-yellow-orange-with-blueish-solid-header-between-white-inside,
    /* Team-specific suffixes (Arkansas, Kentucky, Miss St, Vanderbilt, etc.) */
    [class*="solid-header"][class*="between-white-inside"]{
        display: grid !important;
        grid-template-columns: 75px 1fr !important;
        white-space: nowrap;
        align-items: center;
        justify-content: start !important;
        justify-items: start !important;
        gap: 0 !important;
        min-width: 0;
    }

    [class*="solid-header"][class*="-between"]:not([class*="between-white"]) {
        display: flex !important;
        justify-content: space-between !important;
        align-items: flex-start;
        gap: 0 !important;
        width: 100%;
        box-sizing: border-box;
    }

    [class*="solid-header"][class*="between-white"]:not([class*="between-white-inside"]) {
        display: flex !important;
        flex-direction: column;
        gap: 0 !important;
        min-width: 0;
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
    ,.border-dark-red-light-brown-solid-header-georgiatech .fourteen-px
    ,.border-dark-red-light-brown-solid-header-bostoncollege .fourteen-px
    ,.border-dark-red-light-brown-solid-header-california .fourteen-px
    ,.border-dark-red-light-brown-solid-header-duke .fourteen-px
    ,.border-dark-red-light-brown-solid-header-floridastate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-louisville .fourteen-px
    ,.border-dark-red-light-brown-solid-header-ncstate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-northcarolina .fourteen-px
    ,.border-dark-red-light-brown-solid-header-pittsburgh .fourteen-px
    ,.border-dark-red-light-brown-solid-header-stanford .fourteen-px
    ,.border-dark-red-light-brown-solid-header-syracuse .fourteen-px
    ,.border-dark-red-light-brown-solid-header-virginia .fourteen-px
    ,.border-dark-red-light-brown-solid-header-virginiatech .fourteen-px
    ,.border-dark-red-light-brown-solid-header-wakeforest .fourteen-px
    ,.border-dark-red-light-brown-solid-header-airforce .fourteen-px
    ,.border-dark-red-light-brown-solid-header-akron .fourteen-px
    ,.border-dark-red-light-brown-solid-header-appalachianst .fourteen-px
    ,.border-dark-red-light-brown-solid-header-arizona .fourteen-px
    ,.border-dark-red-light-brown-solid-header-arkansasst .fourteen-px
    ,.border-dark-red-light-brown-solid-header-army .fourteen-px
    ,.border-dark-red-light-brown-solid-header-ballst .fourteen-px
    ,.border-dark-red-light-brown-solid-header-baylor .fourteen-px
    ,.border-dark-red-light-brown-solid-header-boisest .fourteen-px
    ,.border-dark-red-light-brown-solid-header-bowlinggreen .fourteen-px
    ,.border-dark-red-light-brown-solid-header-buffalo .fourteen-px
    ,.border-dark-red-light-brown-solid-header-centralmichigan .fourteen-px
    ,.border-dark-red-light-brown-solid-header-charlotte .fourteen-px
    ,.border-dark-red-light-brown-solid-header-cincinnati .fourteen-px
    ,.border-dark-red-light-brown-solid-header-coastalcarolina .fourteen-px
    ,.border-dark-red-light-brown-solid-header-colorado .fourteen-px
    ,.border-dark-red-light-brown-solid-header-coloradost .fourteen-px
    ,.border-dark-red-light-brown-solid-header-delaware .fourteen-px
    ,.border-dark-red-light-brown-solid-header-eastcarolina .fourteen-px
    ,.border-dark-red-light-brown-solid-header-easternmichigan .fourteen-px
    ,.border-dark-red-light-brown-solid-header-fiu .fourteen-px
    ,.border-dark-red-light-brown-solid-header-floridaatlantic .fourteen-px
    ,.border-dark-red-light-brown-solid-header-fresnost .fourteen-px
    ,.border-dark-red-light-brown-solid-header-georgiasouthern .fourteen-px
    ,.border-dark-red-light-brown-solid-header-georgiast .fourteen-px
    ,.border-dark-red-light-brown-solid-header-hawaii .fourteen-px
    ,.border-dark-red-light-brown-solid-header-houston .fourteen-px
    ,.border-dark-red-light-brown-solid-header-iowastate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-jacksonvillestate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-jamesmadison .fourteen-px
    ,.border-dark-red-light-brown-solid-header-kansas .fourteen-px
    ,.border-dark-red-light-brown-solid-header-kennesawstate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-kentst .fourteen-px
    ,.border-dark-red-light-brown-solid-header-liberty .fourteen-px
    ,.border-dark-red-light-brown-solid-header-louisiana .fourteen-px
    ,.border-dark-red-light-brown-solid-header-louisianatech .fourteen-px
    ,.border-dark-red-light-brown-solid-header-marshall .fourteen-px
    ,.border-dark-red-light-brown-solid-header-maryland .fourteen-px
    ,.border-dark-red-light-brown-solid-header-miamioh .fourteen-px
    ,.border-dark-red-light-brown-solid-header-michiganstate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-middletennessee .fourteen-px
    ,.border-dark-red-light-brown-solid-header-minnesota .fourteen-px
    ,.border-dark-red-light-brown-solid-header-missouristate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-navy .fourteen-px
    ,.border-dark-red-light-brown-solid-header-nebraska .fourteen-px
    ,.border-dark-red-light-brown-solid-header-nevada .fourteen-px
    ,.border-dark-red-light-brown-solid-header-newmexico .fourteen-px
    ,.border-dark-red-light-brown-solid-header-newmexicostate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-northtexas .fourteen-px
    ,.border-dark-red-light-brown-solid-header-northernillinois .fourteen-px
    ,.border-dark-red-light-brown-solid-header-northwestern .fourteen-px
    ,.border-dark-red-light-brown-solid-header-ohiou .fourteen-px
    ,.border-dark-red-light-brown-solid-header-oklahomast .fourteen-px
    ,.border-dark-red-light-brown-solid-header-olddominion .fourteen-px
    ,.border-dark-red-light-brown-solid-header-oregonst .fourteen-px
    ,.border-dark-red-light-brown-solid-header-purdue .fourteen-px
    ,.border-dark-red-light-brown-solid-header-rice .fourteen-px
    ,.border-dark-red-light-brown-solid-header-rutgers .fourteen-px
    ,.border-dark-red-light-brown-solid-header-sacramentostate .fourteen-px
    ,.border-dark-red-light-brown-solid-header-samhouston .fourteen-px
    ,.border-dark-red-light-brown-solid-header-sandiegost .fourteen-px
    ,.border-dark-red-light-brown-solid-header-southalabama .fourteen-px
    ,.border-dark-red-light-brown-solid-header-southflorida .fourteen-px
    ,.border-dark-red-light-brown-solid-header-southernmiss .fourteen-px
    ,.border-dark-red-light-brown-solid-header-tcu .fourteen-px
    ,.border-dark-red-light-brown-solid-header-temple .fourteen-px
    ,.border-dark-red-light-brown-solid-header-texasst .fourteen-px
    ,.border-dark-red-light-brown-solid-header-toledo .fourteen-px
    ,.border-dark-red-light-brown-solid-header-troy .fourteen-px
    ,.border-dark-red-light-brown-solid-header-tulane .fourteen-px
    ,.border-dark-red-light-brown-solid-header-tulsa .fourteen-px
    ,.border-dark-red-light-brown-solid-header-uab .fourteen-px
    ,.border-dark-red-light-brown-solid-header-ucf .fourteen-px
    ,.border-dark-red-light-brown-solid-header-ucla .fourteen-px
    ,.border-dark-red-light-brown-solid-header-uconn .fourteen-px
    ,.border-dark-red-light-brown-solid-header-ulm .fourteen-px
    ,.border-dark-red-light-brown-solid-header-umass .fourteen-px
    ,.border-dark-red-light-brown-solid-header-utah .fourteen-px
    ,.border-dark-red-light-brown-solid-header-utahst .fourteen-px
    ,.border-dark-red-light-brown-solid-header-utep .fourteen-px
    ,.border-dark-red-light-brown-solid-header-utsa .fourteen-px
    ,.border-dark-red-light-brown-solid-header-washington .fourteen-px
    ,.border-dark-red-light-brown-solid-header-washingtonst .fourteen-px
    ,.border-dark-red-light-brown-solid-header-westvirginia .fourteen-px
    ,.border-dark-red-light-brown-solid-header-westernkentucky .fourteen-px
    ,.border-dark-red-light-brown-solid-header-westernmichigan .fourteen-px
    ,.border-dark-red-light-brown-solid-header-wisconsin .fourteen-px
    ,.border-dark-red-light-brown-solid-header-wyoming .fourteen-px{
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
         /* Per-team blades own .first-column colors (cream/gold teams need dark text). */
        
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


    

    #doublebox {
        width: 50%;
        max-width: 50%;
    }
    @media (max-width: 991px) {
        #doublebox {
            width: 100%;
            max-width: 100%;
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
      letter-spacing:.03em;text-transform:uppercase;color:#111;
      padding:6px 4px 5px;border-bottom:3px solid transparent;line-height:1.1;
      min-width:0;min-height:36px;border-radius:6px 6px 0 0;
      transition:color .15s ease,border-color .15s ease,background .15s ease;
      touch-action:manipulation;
    }
    /* Inactive = black text, no orange. Active = accent box + white text. */
    .cfb-mode-tab:hover:not(.is-active){color:#000;background:rgba(0,0,0,.05);}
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
    [data-cfb-team-card="GEORGIA"] .cfb-mode-tab:hover:not(.is-active){
      color:#CD1735;background:rgba(205,23,53,.08);
    }
    [data-cfb-team-card="OHIO-STATE"] .cfb-mode-tab.is-active{
      background:#CD1446;border-bottom-color:#8a0d2e;color:#fff;
    }
    [data-cfb-team-card="BOSTON-COLLEGE"] .cfb-mode-tab.is-active{
      background:#98002E;border-bottom-color:#6b0020;color:#fff;
    }
    [data-cfb-team-card="CALIFORNIA"] .cfb-mode-tab.is-active{
      background:#003262;border-bottom-color:#001f3d;color:#fff;
    }
    [data-cfb-team-card="DUKE"] .cfb-mode-tab.is-active{
      background:#003087;border-bottom-color:#001f5c;color:#fff;
    }
    [data-cfb-team-card="FLORIDA-STATE"] .cfb-mode-tab.is-active{
      background:#782F40;border-bottom-color:#541f2c;color:#fff;
    }
    [data-cfb-team-card="LOUISVILLE"] .cfb-mode-tab.is-active{
      background:#C8102E;border-bottom-color:#8a0b1f;color:#fff;
    }
    [data-cfb-team-card="NC-STATE"] .cfb-mode-tab.is-active{
      background:#CC0000;border-bottom-color:#8a0000;color:#fff;
    }
    [data-cfb-team-card="NORTH-CAROLINA"] .cfb-mode-tab.is-active{
      background:#7BAFD4;border-bottom-color:#5a8fb3;color:#000;
    }
    [data-cfb-team-card="PITTSBURGH"] .cfb-mode-tab.is-active{
      background:#003594;border-bottom-color:#002266;color:#fff;
    }
    [data-cfb-team-card="STANFORD"] .cfb-mode-tab.is-active{
      background:#8C1515;border-bottom-color:#5c0e0e;color:#fff;
    }
    [data-cfb-team-card="SYRACUSE"] .cfb-mode-tab.is-active{
      background:#F76900;border-bottom-color:#c45400;color:#fff;
    }
    [data-cfb-team-card="VIRGINIA"] .cfb-mode-tab.is-active{
      background:#232D4B;border-bottom-color:#161c30;color:#fff;
    }
    [data-cfb-team-card="VIRGINIA-TECH"] .cfb-mode-tab.is-active{
      background:#630031;border-bottom-color:#430021;color:#fff;
    }
    [data-cfb-team-card="WAKE-FOREST"] .cfb-mode-tab.is-active{
      background:#9E7E38;border-bottom-color:#7a6128;color:#000;
    }
    [data-cfb-team-card="OLE-MISS"] .cfb-mode-tab.is-active{
      background:#CE1126;border-bottom-color:#850b18;color:#fff;
    }
    [data-cfb-team-card="OLE-MISS"] .cfb-mode-tab:hover:not(.is-active){
      color:#CE1126;background:rgba(206,17,38,.08);
    }
    [data-cfb-team-card="TENNESSEE"] .cfb-mode-tab.is-active{
      background:#FF8200;border-bottom-color:#CC6800;color:#fff;
    }
    [data-cfb-team-card="TENNESSEE"] .cfb-mode-tab:hover:not(.is-active){
      color:#FF8200;background:rgba(255,130,0,.08);
    }
    /* SEC conference brand mode tabs */
    [data-cfb-team-card="ALABAMA"] .cfb-mode-tab.is-active{
      background:#9F1C34;border-bottom-color:#6E1424;color:#fff;
    }
    [data-cfb-team-card="ALABAMA"] .cfb-mode-tab:hover:not(.is-active){
      color:#9F1C34;background:rgba(159,28,52,.08);
    }
    [data-cfb-team-card="ARKANSAS"] .cfb-mode-tab.is-active{
      background:#9D2235;border-bottom-color:#6E1825;color:#fff;
    }
    [data-cfb-team-card="ARKANSAS"] .cfb-mode-tab:hover:not(.is-active){
      color:#9D2235;background:rgba(157,34,53,.08);
    }
    [data-cfb-team-card="AUBURN"] .cfb-mode-tab.is-active{
      background:#0C2340;border-bottom-color:#081830;color:#fff;
    }
    [data-cfb-team-card="AUBURN"] .cfb-mode-tab:hover:not(.is-active){
      color:#0C2340;background:rgba(12,35,64,.08);
    }
    [data-cfb-team-card="FLORIDA1"] .cfb-mode-tab.is-active{
      background:#0021A5;border-bottom-color:#00156b;color:#fff;
    }
    [data-cfb-team-card="FLORIDA1"] .cfb-mode-tab:hover:not(.is-active){
      color:#0021A5;background:rgba(0,33,165,.08);
    }
    [data-cfb-team-card="KENTUCKY"] .cfb-mode-tab.is-active{
      background:#0033A0;border-bottom-color:#002270;color:#fff;
    }
    [data-cfb-team-card="KENTUCKY"] .cfb-mode-tab:hover:not(.is-active){
      color:#0033A0;background:rgba(0,51,160,.08);
    }
    [data-cfb-team-card="LSU"] .cfb-mode-tab.is-active{
      background:#461D7C;border-bottom-color:#2E1452;color:#fff;
    }
    [data-cfb-team-card="LSU"] .cfb-mode-tab:hover:not(.is-active){
      color:#461D7C;background:rgba(70,29,124,.08);
    }
    [data-cfb-team-card="MISSISSIPPI-STATE"] .cfb-mode-tab.is-active{
      background:#5D1725;border-bottom-color:#3F0F19;color:#fff;
    }
    [data-cfb-team-card="MISSISSIPPI-STATE"] .cfb-mode-tab:hover:not(.is-active){
      color:#5D1725;background:rgba(93,23,37,.08);
    }
    [data-cfb-team-card="MISSOURI"] .cfb-mode-tab.is-active{
      background:#000000;border-bottom-color:#333;color:#fff;
    }
    [data-cfb-team-card="MISSOURI"] .cfb-mode-tab:hover:not(.is-active){
      color:#F1B82D;background:rgba(241,184,45,.12);
    }
    [data-cfb-team-card="OKLAHOMA"] .cfb-mode-tab.is-active{
      background:#841617;border-bottom-color:#5C0F10;color:#fff;
    }
    [data-cfb-team-card="OKLAHOMA"] .cfb-mode-tab:hover:not(.is-active){
      color:#841617;background:rgba(132,22,23,.08);
    }
    [data-cfb-team-card="SOUTH-CAROLINA"] .cfb-mode-tab.is-active{
      background:#73000A;border-bottom-color:#4F0007;color:#fff;
    }
    [data-cfb-team-card="SOUTH-CAROLINA"] .cfb-mode-tab:hover:not(.is-active){
      color:#73000A;background:rgba(115,0,10,.08);
    }
    [data-cfb-team-card="TEXAS"] .cfb-mode-tab.is-active{
      background:#BF5700;border-bottom-color:#8A3F00;color:#fff;
    }
    [data-cfb-team-card="TEXAS"] .cfb-mode-tab:hover:not(.is-active){
      color:#BF5700;background:rgba(191,87,0,.08);
    }
    [data-cfb-team-card="TEXAS-A-M"] .cfb-mode-tab.is-active{
      background:#500000;border-bottom-color:#370000;color:#fff;
    }
    [data-cfb-team-card="TEXAS-A-M"] .cfb-mode-tab:hover:not(.is-active){
      color:#500000;background:rgba(80,0,0,.08);
    }
    [data-cfb-team-card="VANDERBILT"] .cfb-mode-tab.is-active{
      background:#000000;border-bottom-color:#333;color:#fff;
    }
    [data-cfb-team-card="VANDERBILT"] .cfb-mode-tab:hover:not(.is-active){
      color:#866D4B;background:rgba(134,109,75,.12);
    }

    /* Sun Belt (SBT) brand mode tabs */
    [data-cfb-team-card="APPALACHIAN-ST"] .cfb-mode-tab.is-active{
      background:#222222;border-bottom-color:#7a6d3e;color:#fff;
    }
    [data-cfb-team-card="APPALACHIAN-ST"] .cfb-mode-tab:hover:not(.is-active){
      color:#222222;background:rgba(34,34,34,.08);
    }
    [data-cfb-team-card="ARKANSAS-ST"] .cfb-mode-tab.is-active{
      background:#CC092F;border-bottom-color:#8E0621;color:#fff;
    }
    [data-cfb-team-card="ARKANSAS-ST"] .cfb-mode-tab:hover:not(.is-active){
      color:#CC092F;background:rgba(204,9,47,0.08);
    }
    [data-cfb-team-card="COASTAL-CAROLINA"] .cfb-mode-tab.is-active{
      background:#006F71;border-bottom-color:#004B4D;color:#fff;
    }
    [data-cfb-team-card="COASTAL-CAROLINA"] .cfb-mode-tab:hover:not(.is-active){
      color:#006F71;background:rgba(0,111,113,0.08);
    }
    [data-cfb-team-card="GEORGIA-SOUTHERN"] .cfb-mode-tab.is-active{
      background:#011E41;border-bottom-color:#01142C;color:#fff;
    }
    [data-cfb-team-card="GEORGIA-SOUTHERN"] .cfb-mode-tab:hover:not(.is-active){
      color:#011E41;background:rgba(1,30,65,0.08);
    }
    [data-cfb-team-card="GEORGIA-ST"] .cfb-mode-tab.is-active{
      background:#0039A6;border-bottom-color:#002770;color:#fff;
    }
    [data-cfb-team-card="GEORGIA-ST"] .cfb-mode-tab:hover:not(.is-active){
      color:#0039A6;background:rgba(0,57,166,0.08);
    }
    [data-cfb-team-card="JAMES-MADISON"] .cfb-mode-tab.is-active{
      background:#450084;border-bottom-color:#2E0058;color:#fff;
    }
    [data-cfb-team-card="JAMES-MADISON"] .cfb-mode-tab:hover:not(.is-active){
      color:#450084;background:rgba(69,0,132,0.08);
    }
    [data-cfb-team-card="LOUISIANA"] .cfb-mode-tab.is-active{
      background:#CE181E;border-bottom-color:#8F1015;color:#fff;
    }
    [data-cfb-team-card="LOUISIANA"] .cfb-mode-tab:hover:not(.is-active){
      color:#CE181E;background:rgba(206,24,30,0.08);
    }
    [data-cfb-team-card="LOUISIANA-TECH"] .cfb-mode-tab.is-active{
      background:#E31C3D;border-bottom-color:#9E142B;color:#fff;
    }
    [data-cfb-team-card="LOUISIANA-TECH"] .cfb-mode-tab:hover:not(.is-active){
      color:#E31C3D;background:rgba(227,28,61,0.08);
    }
    [data-cfb-team-card="MARSHALL"] .cfb-mode-tab.is-active{
      background:#00B140;border-bottom-color:#007A2C;color:#fff;
    }
    [data-cfb-team-card="MARSHALL"] .cfb-mode-tab:hover:not(.is-active){
      color:#00B140;background:rgba(0,177,64,0.08);
    }
    [data-cfb-team-card="OLD-DOMINION"] .cfb-mode-tab.is-active{
      background:#003057;border-bottom-color:#001F3A;color:#fff;
    }
    [data-cfb-team-card="OLD-DOMINION"] .cfb-mode-tab:hover:not(.is-active){
      color:#003057;background:rgba(0,48,87,0.08);
    }
    [data-cfb-team-card="SOUTH-ALABAMA"] .cfb-mode-tab.is-active{
      background:#00205B;border-bottom-color:#00153D;color:#fff;
    }
    [data-cfb-team-card="SOUTH-ALABAMA"] .cfb-mode-tab:hover:not(.is-active){
      color:#00205B;background:rgba(0,32,91,0.08);
    }
    [data-cfb-team-card="SOUTHERN-MISS"] .cfb-mode-tab.is-active{
      background:#FFAA3C;border-bottom-color:#7a6d3e;color:#fff;
    }
    [data-cfb-team-card="SOUTHERN-MISS"] .cfb-mode-tab:hover:not(.is-active){
      color:#FFAA3C;background:rgba(255,170,60,.08);
    }
    [data-cfb-team-card="TROY"] .cfb-mode-tab.is-active{
      background:#8B2332;border-bottom-color:#5F1822;color:#fff;
    }
    [data-cfb-team-card="TROY"] .cfb-mode-tab:hover:not(.is-active){
      color:#8B2332;background:rgba(139,35,50,0.08);
    }
    [data-cfb-team-card="ULM"] .cfb-mode-tab.is-active{
      background:#8B0015;border-bottom-color:#5C000E;color:#fff;
    }
    [data-cfb-team-card="ULM"] .cfb-mode-tab:hover:not(.is-active){
      color:#8B0015;background:rgba(139,0,21,0.08);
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
    [data-cfb-team-card="ARKANSAS"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="ARKANSAS"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="ARKANSAS"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(157,34,53,0.12);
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
    [data-cfb-team-card="KENTUCKY"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="KENTUCKY"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="KENTUCKY"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,51,160,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="MISSISSIPPI-STATE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="MISSISSIPPI-STATE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="MISSISSIPPI-STATE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(93,23,37,0.12);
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
    [data-cfb-team-card="TENNESSEE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="TENNESSEE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="TENNESSEE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(255,130,0,0.14);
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
    [data-cfb-team-card="TEXAS"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="TEXAS"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="TEXAS"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(191,87,0,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="VANDERBILT"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="VANDERBILT"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="VANDERBILT"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(134,109,75,0.14);
      font-weight:700;
    }

    /* Sun Belt (SBT) schedule column highlight */
    [data-cfb-team-card="APPALACHIAN-ST"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="APPALACHIAN-ST"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="APPALACHIAN-ST"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(255,204,0,0.18);
      font-weight:700;
    }
    [data-cfb-team-card="ARKANSAS-ST"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="ARKANSAS-ST"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="ARKANSAS-ST"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(204,9,47,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="COASTAL-CAROLINA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="COASTAL-CAROLINA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="COASTAL-CAROLINA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,111,113,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="GEORGIA-SOUTHERN"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="GEORGIA-SOUTHERN"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="GEORGIA-SOUTHERN"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(1,30,65,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="GEORGIA-ST"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="GEORGIA-ST"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="GEORGIA-ST"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,57,166,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="JAMES-MADISON"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="JAMES-MADISON"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="JAMES-MADISON"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(69,0,132,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="LOUISIANA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="LOUISIANA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="LOUISIANA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(206,24,30,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="LOUISIANA-TECH"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="LOUISIANA-TECH"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="LOUISIANA-TECH"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(227,28,61,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="MARSHALL"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="MARSHALL"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="MARSHALL"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,177,64,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="OLD-DOMINION"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="OLD-DOMINION"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="OLD-DOMINION"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,48,87,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="SOUTH-ALABAMA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="SOUTH-ALABAMA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="SOUTH-ALABAMA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,32,91,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="SOUTHERN-MISS"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="SOUTHERN-MISS"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="SOUTHERN-MISS"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(255,170,60,0.18);
      font-weight:700;
    }
    [data-cfb-team-card="TROY"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="TROY"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="TROY"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(139,35,50,0.14);
      font-weight:700;
    }
    [data-cfb-team-card="ULM"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="ULM"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="ULM"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(139,0,21,0.14);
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
    [data-cfb-team-card="BOSTON-COLLEGE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="BOSTON-COLLEGE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="BOSTON-COLLEGE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(152,0,46,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="CALIFORNIA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="CALIFORNIA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="CALIFORNIA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,50,98,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="DUKE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="DUKE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="DUKE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,48,135,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="FLORIDA-STATE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="FLORIDA-STATE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="FLORIDA-STATE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(120,47,64,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="LOUISVILLE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="LOUISVILLE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="LOUISVILLE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(200,16,46,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="NC-STATE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="NC-STATE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="NC-STATE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(204,0,0,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="NORTH-CAROLINA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="NORTH-CAROLINA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="NORTH-CAROLINA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(123,175,212,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="PITTSBURGH"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="PITTSBURGH"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="PITTSBURGH"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(0,53,148,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="STANFORD"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="STANFORD"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="STANFORD"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(140,21,21,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="SYRACUSE"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="SYRACUSE"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="SYRACUSE"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(247,105,0,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="VIRGINIA"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="VIRGINIA"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="VIRGINIA"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(35,45,75,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="VIRGINIA-TECH"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="VIRGINIA-TECH"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="VIRGINIA-TECH"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(99,0,49,0.12);
      font-weight:700;
    }
    [data-cfb-team-card="WAKE-FOREST"][data-cfb-card-mode="su"] .cfb-col-su,
    [data-cfb-team-card="WAKE-FOREST"][data-cfb-card-mode="ats"] .cfb-col-ats,
    [data-cfb-team-card="WAKE-FOREST"][data-cfb-card-mode="ou"] .cfb-col-ou{
      background:rgba(158,126,56,0.12);
      font-weight:700;
    }

    /* Series .gt-pager outline inherits team accent (all conferences) */
    [data-cfb-team-card="AIR-FORCE"] { --gt-accent: #003087; }
    [data-cfb-team-card="AKRON"] { --gt-accent: #041E42; }
    [data-cfb-team-card="ALABAMA"] { --gt-accent: #9F1C34; }
    [data-cfb-team-card="APPALACHIAN-ST"] { --gt-accent: #FFCC00; }
    [data-cfb-team-card="ARIZONA"] { --gt-accent: #CC0033; }
    [data-cfb-team-card="ARIZONA-STATE"] { --gt-accent: #FEC559; }
    [data-cfb-team-card="ARKANSAS"] { --gt-accent: #9D2235; }
    [data-cfb-team-card="ARKANSAS-ST"] { --gt-accent: #CC092F; }
    [data-cfb-team-card="ARMY"] { --gt-accent: #D4BF91; }
    [data-cfb-team-card="AUBURN"] { --gt-accent: #0C2340; }
    [data-cfb-team-card="BALL-ST"] { --gt-accent: #BA0C2F; }
    [data-cfb-team-card="BAYLOR"] { --gt-accent: #154734; }
    [data-cfb-team-card="BOISE-ST"] { --gt-accent: #D64309; }
    [data-cfb-team-card="BOSTON-COLLEGE"] { --gt-accent: #98002E; }
    [data-cfb-team-card="BOWLING-GREEN"] { --gt-accent: #FE5000; }
    [data-cfb-team-card="BUFFALO"] { --gt-accent: #005BBB; }
    [data-cfb-team-card="BYU"] { --gt-accent: #002D65; }
    [data-cfb-team-card="CALIFORNIA"] { --gt-accent: #003262; }
    [data-cfb-team-card="CENTRAL-MICHIGAN"] { --gt-accent: #6A0032; }
    [data-cfb-team-card="CHARLOTTE"] { --gt-accent: #046A38; }
    [data-cfb-team-card="CINCINNATI"] { --gt-accent: #E00122; }
    [data-cfb-team-card="CLEMSON"] { --gt-accent: #34297B; }
    [data-cfb-team-card="COASTAL-CAROLINA"] { --gt-accent: #006F71; }
    [data-cfb-team-card="COLORADO"] { --gt-accent: #CFB87C; }
    [data-cfb-team-card="COLORADO-ST"] { --gt-accent: #1E4D2B; }
    [data-cfb-team-card="DELAWARE"] { --gt-accent: #00539F; }
    [data-cfb-team-card="DUKE"] { --gt-accent: #003087; }
    [data-cfb-team-card="EAST-CAROLINA"] { --gt-accent: #592A8A; }
    [data-cfb-team-card="EASTERN-MICHIGAN"] { --gt-accent: #006633; }
    [data-cfb-team-card="FIU"] { --gt-accent: #081E3F; }
    [data-cfb-team-card="FLORIDA-ATLANTIC"] { --gt-accent: #003366; }
    [data-cfb-team-card="FLORIDA-STATE"] { --gt-accent: #782F40; }
    [data-cfb-team-card="FLORIDA1"] { --gt-accent: #0021A5; }
    [data-cfb-team-card="FRESNO-ST"] { --gt-accent: #DB0032; }
    [data-cfb-team-card="GEORGIA"] { --gt-accent: #CD1735; }
    [data-cfb-team-card="GEORGIA-SOUTHERN"] { --gt-accent: #011E41; }
    [data-cfb-team-card="GEORGIA-ST"] { --gt-accent: #0039A6; }
    [data-cfb-team-card="GEORGIA-TECH"] { --gt-accent: #003057; }
    [data-cfb-team-card="HAWAII"] { --gt-accent: #024731; }
    [data-cfb-team-card="HOUSTON"] { --gt-accent: #C8102E; }
    [data-cfb-team-card="ILLINOIS"] { --gt-accent: #003876; }
    [data-cfb-team-card="INDIANA"] { --gt-accent: #990000; }
    [data-cfb-team-card="IOWA"] { --gt-accent: #030919; }
    [data-cfb-team-card="IOWA-STATE"] { --gt-accent: #C8102E; }
    [data-cfb-team-card="JACKSONVILLE-STATE"] { --gt-accent: #CC0000; }
    [data-cfb-team-card="JAMES-MADISON"] { --gt-accent: #450084; }
    [data-cfb-team-card="KANSAS"] { --gt-accent: #0051BA; }
    [data-cfb-team-card="KANSAS-ST"] { --gt-accent: #4F2683; }
    [data-cfb-team-card="KENNESAW-STATE"] { --gt-accent: #FDBB30; }
    [data-cfb-team-card="KENT-ST"] { --gt-accent: #002664; }
    [data-cfb-team-card="KENTUCKY"] { --gt-accent: #0033A0; }
    [data-cfb-team-card="LIBERTY"] { --gt-accent: #002D62; }
    [data-cfb-team-card="LOUISIANA"] { --gt-accent: #CE181E; }
    [data-cfb-team-card="LOUISIANA-TECH"] { --gt-accent: #E31C3D; }
    [data-cfb-team-card="LOUISVILLE"] { --gt-accent: #C8102E; }
    [data-cfb-team-card="LSU"] { --gt-accent: #461D7C; }
    [data-cfb-team-card="MARSHALL"] { --gt-accent: #00B140; }
    [data-cfb-team-card="MARYLAND"] { --gt-accent: #E03A3E; }
    [data-cfb-team-card="MEMPHIS"] { --gt-accent: #F8992E; }
    [data-cfb-team-card="MIAMI"] { --gt-accent: #00502F; }
    [data-cfb-team-card="MIAMI-OH"] { --gt-accent: #C41230; }
    [data-cfb-team-card="MICHIGAN"] { --gt-accent: #002E5E; }
    [data-cfb-team-card="MICHIGAN-STATE"] { --gt-accent: #18453B; }
    [data-cfb-team-card="MIDDLE-TENNESSEE"] { --gt-accent: #0066CC; }
    [data-cfb-team-card="MINNESOTA"] { --gt-accent: #7A0019; }
    [data-cfb-team-card="MISSISSIPPI-STATE"] { --gt-accent: #5D1725; }
    [data-cfb-team-card="MISSOURI"] { --gt-accent: #F1B82D; }
    [data-cfb-team-card="MISSOURI-STATE"] { --gt-accent: #5E0009; }
    [data-cfb-team-card="NAVY"] { --gt-accent: #00205B; }
    [data-cfb-team-card="NC-STATE"] { --gt-accent: #CC0000; }
    [data-cfb-team-card="NEBRASKA"] { --gt-accent: #E41C38; }
    [data-cfb-team-card="NEVADA"] { --gt-accent: #003366; }
    [data-cfb-team-card="NEW-MEXICO"] { --gt-accent: #BA0C2F; }
    [data-cfb-team-card="NEW-MEXICO-STATE"] { --gt-accent: #891216; }
    [data-cfb-team-card="NORTH-CAROLINA"] { --gt-accent: #7BAFD4; }
    [data-cfb-team-card="NORTH-DAKOTA-ST"] { --gt-accent: #FFC72C; }
    [data-cfb-team-card="NORTH-TEXAS"] { --gt-accent: #00853E; }
    [data-cfb-team-card="NORTHERN-ILLINOIS"] { --gt-accent: #BA0C2F; }
    [data-cfb-team-card="NORTHWESTERN"] { --gt-accent: #4E2A84; }
    [data-cfb-team-card="NOTRE-DAME"] { --gt-accent: #001641; }
    [data-cfb-team-card="OHIO"] { --gt-accent: #00694E; }
    [data-cfb-team-card="OHIO-STATE"] { --gt-accent: #CD1446; }
    [data-cfb-team-card="OKLAHOMA"] { --gt-accent: #841617; }
    [data-cfb-team-card="OKLAHOMA-ST"] { --gt-accent: #FF7300; }
    [data-cfb-team-card="OLD-DOMINION"] { --gt-accent: #003057; }
    [data-cfb-team-card="OLE-MISS"] { --gt-accent: #CE1126; }
    [data-cfb-team-card="OREGON"] { --gt-accent: #104735; }
    [data-cfb-team-card="OREGON-ST"] { --gt-accent: #DC4405; }
    [data-cfb-team-card="PENN-ST"] { --gt-accent: #00325B; }
    [data-cfb-team-card="PITTSBURGH"] { --gt-accent: #003594; }
    [data-cfb-team-card="PURDUE"] { --gt-accent: #CEB888; }
    [data-cfb-team-card="RICE"] { --gt-accent: #00205B; }
    [data-cfb-team-card="RUTGERS"] { --gt-accent: #CC0033; }
    [data-cfb-team-card="SACRAMENTO-STATE"] { --gt-accent: #043927; }
    [data-cfb-team-card="SAM-HOUSTON"] { --gt-accent: #F47321; }
    [data-cfb-team-card="SAN-DIEGO-ST"] { --gt-accent: #A6192E; }
    [data-cfb-team-card="SAN-JOSE-ST"] { --gt-accent: #E5A823; }
    [data-cfb-team-card="SMU"] { --gt-accent: #005FAF; }
    [data-cfb-team-card="SOUTH-ALABAMA"] { --gt-accent: #00205B; }
    [data-cfb-team-card="SOUTH-CAROLINA"] { --gt-accent: #73000A; }
    [data-cfb-team-card="SOUTH-FLORIDA"] { --gt-accent: #006747; }
    [data-cfb-team-card="SOUTHERN-MISS"] { --gt-accent: #FFAA3C; }
    [data-cfb-team-card="STANFORD"] { --gt-accent: #8C1515; }
    [data-cfb-team-card="SYRACUSE"] { --gt-accent: #F76900; }
    [data-cfb-team-card="TCU"] { --gt-accent: #4D1979; }
    [data-cfb-team-card="TEMPLE"] { --gt-accent: #9D2235; }
    [data-cfb-team-card="TENNESSEE"] { --gt-accent: #FF8200; }
    [data-cfb-team-card="TEXAS"] { --gt-accent: #BF5700; }
    [data-cfb-team-card="TEXAS-A-M"] { --gt-accent: #500000; }
    [data-cfb-team-card="TEXAS-ST"] { --gt-accent: #501214; }
    [data-cfb-team-card="TEXAS-TECH"] { --gt-accent: #000000; }
    [data-cfb-team-card="TOLEDO"] { --gt-accent: #15397F; }
    [data-cfb-team-card="TROY"] { --gt-accent: #8B2332; }
    [data-cfb-team-card="TULANE"] { --gt-accent: #006747; }
    [data-cfb-team-card="TULSA"] { --gt-accent: #002D72; }
    [data-cfb-team-card="UAB"] { --gt-accent: #1E6B52; }
    [data-cfb-team-card="UCF"] { --gt-accent: #BA9B37; }
    [data-cfb-team-card="UCLA"] { --gt-accent: #2D68C4; }
    [data-cfb-team-card="UCONN"] { --gt-accent: #000E2F; }
    [data-cfb-team-card="ULM"] { --gt-accent: #8B0015; }
    [data-cfb-team-card="UMASS"] { --gt-accent: #881C1C; }
    [data-cfb-team-card="UNLV"] { --gt-accent: #CF0A2C; }
    [data-cfb-team-card="USC"] { --gt-accent: #A90432; }
    [data-cfb-team-card="UTAH"] { --gt-accent: #CC0000; }
    [data-cfb-team-card="UTAH-ST"] { --gt-accent: #0F2439; }
    [data-cfb-team-card="UTEP"] { --gt-accent: #FF8200; }
    [data-cfb-team-card="UTSA"] { --gt-accent: #0C2340; }
    [data-cfb-team-card="VANDERBILT"] { --gt-accent: #866D4B; }
    [data-cfb-team-card="VIRGINIA"] { --gt-accent: #232D4B; }
    [data-cfb-team-card="VIRGINIA-TECH"] { --gt-accent: #630031; }
    [data-cfb-team-card="WAKE-FOREST"] { --gt-accent: #9E7E38; }
    [data-cfb-team-card="WASHINGTON"] { --gt-accent: #4B2E83; }
    [data-cfb-team-card="WASHINGTON-ST"] { --gt-accent: #981E32; }
    [data-cfb-team-card="WEST-VIRGINIA"] { --gt-accent: #002855; }
    [data-cfb-team-card="WESTERN-KENTUCKY"] { --gt-accent: #C60C30; }
    [data-cfb-team-card="WESTERN-MICHIGAN"] { --gt-accent: #6C4023; }
    [data-cfb-team-card="WISCONSIN"] { --gt-accent: #C5050C; }
    [data-cfb-team-card="WYOMING"] { --gt-accent: #492F24; }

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
            <div class="col-12">
                <div class="breadcrumb-content">
                    <h2 class="sdexperts-text-air">CFB PLAYOFF</h2>
                    <div class="cfb-playoff-hero-shell" id="doublebox">
                        @include('pages.cfb-playoffs-2026.conference-branding')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end -->

<div class="container container-max-width-custom mt-8" data-cfb-page-mode="{{ auth()->check() ? 'ats' : 'su' }}" data-cfb-access="{{ auth()->check() ? 'paid' : 'free' }}">

    <!--TABLE OF CONTENTS (hidden for now)-->
    <div class="hidden" aria-hidden="true">
    @include('pages.sub-sportsdata-table-contents-2026.sub-table-contents_cfb')
    </div>

    <!--VARIOUS COLOR TABLES-->
    <div class="bulk-various-color-table-wrapper board-grid-fluid">

        <!--#####################################################################-->
        {{-- Active-year Top 24 from /cfb-top-24 (headers use /cfb-header-wings) --}}
        @include('pages.cfb-playoffs-2026.top24-board')

        {{-- Conference filter banner (hidden on Top 24; branding updates via JS) --}}
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="all" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-main',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreMulti' => true,
            ])
        </div>

{{-- Conference: aac (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.ARMY', ['data' => $weatherData['ARMY'] ?? null,
       'games'   => $games['ARMY'] ?? [],'teamStats' => $teamStats['ARMY'] ?? [],'situational' => $situational['ARMY'] ?? [], 'injuries' => $injuriesData['ARMY'] ?? null, 'margins' => $marginsData['ARMY'] ?? [], 'tendencies' => $tendenciesData['ARMY'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.CHARLOTTE', ['data' => $weatherData['CHARLOTTE'] ?? null,
       'games'   => $games['CHARLOTTE'] ?? [],'teamStats' => $teamStats['CHARLOTTE'] ?? [],'situational' => $situational['CHARLOTTE'] ?? [], 'injuries' => $injuriesData['CHARLOTTE'] ?? null, 'margins' => $marginsData['CHARLOTTE'] ?? [], 'tendencies' => $tendenciesData['CHARLOTTE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.EAST-CAROLINA', ['data' => $weatherData['EAST-CAROLINA'] ?? null,
       'games'   => $games['EAST-CAROLINA'] ?? [],'teamStats' => $teamStats['EAST-CAROLINA'] ?? [],'situational' => $situational['EAST-CAROLINA'] ?? [], 'injuries' => $injuriesData['EAST-CAROLINA'] ?? null, 'margins' => $marginsData['EAST-CAROLINA'] ?? [], 'tendencies' => $tendenciesData['EAST-CAROLINA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.FLORIDA-ATLANTIC', ['data' => $weatherData['FLORIDA-ATLANTIC'] ?? null,
       'games'   => $games['FLORIDA-ATLANTIC'] ?? [],'teamStats' => $teamStats['FLORIDA-ATLANTIC'] ?? [],'situational' => $situational['FLORIDA-ATLANTIC'] ?? [], 'injuries' => $injuriesData['FLORIDA-ATLANTIC'] ?? null, 'margins' => $marginsData['FLORIDA-ATLANTIC'] ?? [], 'tendencies' => $tendenciesData['FLORIDA-ATLANTIC'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="aac" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-aac-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'aac',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.MEMPHIS', ['data' => $weatherData['MEMPHIS'] ?? null,
       'games'   => $games['MEMPHIS'] ?? [],'teamStats' => $teamStats['MEMPHIS'] ?? [],'situational' => $situational['MEMPHIS'] ?? [], 'injuries' => $injuriesData['MEMPHIS'] ?? null, 'margins' => $marginsData['MEMPHIS'] ?? [], 'tendencies' => $tendenciesData['MEMPHIS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.NAVY', ['data' => $weatherData['NAVY'] ?? null,
       'games'   => $games['NAVY'] ?? [],'teamStats' => $teamStats['NAVY'] ?? [],'situational' => $situational['NAVY'] ?? [], 'injuries' => $injuriesData['NAVY'] ?? null, 'margins' => $marginsData['NAVY'] ?? [], 'tendencies' => $tendenciesData['NAVY'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.NORTH-TEXAS', ['data' => $weatherData['NORTH-TEXAS'] ?? null,
       'games'   => $games['NORTH-TEXAS'] ?? [],'teamStats' => $teamStats['NORTH-TEXAS'] ?? [],'situational' => $situational['NORTH-TEXAS'] ?? [], 'injuries' => $injuriesData['NORTH-TEXAS'] ?? null, 'margins' => $marginsData['NORTH-TEXAS'] ?? [], 'tendencies' => $tendenciesData['NORTH-TEXAS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.RICE', ['data' => $weatherData['RICE'] ?? null,
       'games'   => $games['RICE'] ?? [],'teamStats' => $teamStats['RICE'] ?? [],'situational' => $situational['RICE'] ?? [], 'injuries' => $injuriesData['RICE'] ?? null, 'margins' => $marginsData['RICE'] ?? [], 'tendencies' => $tendenciesData['RICE'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="aac" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-aac-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'aac',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.SOUTH-FLORIDA', ['data' => $weatherData['SOUTH-FLORIDA'] ?? null,
       'games'   => $games['SOUTH-FLORIDA'] ?? [],'teamStats' => $teamStats['SOUTH-FLORIDA'] ?? [],'situational' => $situational['SOUTH-FLORIDA'] ?? [], 'injuries' => $injuriesData['SOUTH-FLORIDA'] ?? null, 'margins' => $marginsData['SOUTH-FLORIDA'] ?? [], 'tendencies' => $tendenciesData['SOUTH-FLORIDA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.TEMPLE', ['data' => $weatherData['TEMPLE'] ?? null,
       'games'   => $games['TEMPLE'] ?? [],'teamStats' => $teamStats['TEMPLE'] ?? [],'situational' => $situational['TEMPLE'] ?? [], 'injuries' => $injuriesData['TEMPLE'] ?? null, 'margins' => $marginsData['TEMPLE'] ?? [], 'tendencies' => $tendenciesData['TEMPLE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.TULANE', ['data' => $weatherData['TULANE'] ?? null,
       'games'   => $games['TULANE'] ?? [],'teamStats' => $teamStats['TULANE'] ?? [],'situational' => $situational['TULANE'] ?? [], 'injuries' => $injuriesData['TULANE'] ?? null, 'margins' => $marginsData['TULANE'] ?? [], 'tendencies' => $tendenciesData['TULANE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.TULSA', ['data' => $weatherData['TULSA'] ?? null,
       'games'   => $games['TULSA'] ?? [],'teamStats' => $teamStats['TULSA'] ?? [],'situational' => $situational['TULSA'] ?? [], 'injuries' => $injuriesData['TULSA'] ?? null, 'margins' => $marginsData['TULSA'] ?? [], 'tendencies' => $tendenciesData['TULSA'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="aac" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-aac-3',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'aac',
                'scoreChunk' => 3,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.UAB', ['data' => $weatherData['UAB'] ?? null,
       'games'   => $games['UAB'] ?? [],'teamStats' => $teamStats['UAB'] ?? [],'situational' => $situational['UAB'] ?? [], 'injuries' => $injuriesData['UAB'] ?? null, 'margins' => $marginsData['UAB'] ?? [], 'tendencies' => $tendenciesData['UAB'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="aac">
        @include('pages.sub-tables-cfb-2026.UTSA', ['data' => $weatherData['UTSA'] ?? null,
       'games'   => $games['UTSA'] ?? [],'teamStats' => $teamStats['UTSA'] ?? [],'situational' => $situational['UTSA'] ?? [], 'injuries' => $injuriesData['UTSA'] ?? null, 'margins' => $marginsData['UTSA'] ?? [], 'tendencies' => $tendenciesData['UTSA'] ?? null])
        </div>

        {{-- Conference: acc (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.BOSTON-COLLEGE', ['data' => $weatherData['BOSTON-COLLEGE'] ?? null,
       'games'   => $games['BOSTON-COLLEGE'] ?? [],'teamStats' => $teamStats['BOSTON-COLLEGE'] ?? [],'situational' => $situational['BOSTON-COLLEGE'] ?? [], 'injuries' => $injuriesData['BOSTON-COLLEGE'] ?? null, 'margins' => $marginsData['BOSTON-COLLEGE'] ?? [], 'tendencies' => $tendenciesData['BOSTON-COLLEGE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.CALIFORNIA', ['data' => $weatherData['CALIFORNIA'] ?? null,
       'games'   => $games['CALIFORNIA'] ?? [],'teamStats' => $teamStats['CALIFORNIA'] ?? [],'situational' => $situational['CALIFORNIA'] ?? [], 'injuries' => $injuriesData['CALIFORNIA'] ?? null, 'margins' => $marginsData['CALIFORNIA'] ?? [], 'tendencies' => $tendenciesData['CALIFORNIA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.CLEMSON', ['data' => $weatherData['CLEMSON'] ?? null,
       'games'   => $games['CLEMSON'] ?? [],'teamStats' => $teamStats['CLEMSON'] ?? [],'situational' => $situational['CLEMSON'] ?? [], 'injuries' => $injuriesData['CLEMSON'] ?? null, 'margins' => $marginsData['CLEMSON'] ?? [], 'tendencies' => $tendenciesData['CLEMSON'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.DUKE', ['data' => $weatherData['DUKE'] ?? null,
       'games'   => $games['DUKE'] ?? [],'teamStats' => $teamStats['DUKE'] ?? [],'situational' => $situational['DUKE'] ?? [], 'injuries' => $injuriesData['DUKE'] ?? null, 'margins' => $marginsData['DUKE'] ?? [], 'tendencies' => $tendenciesData['DUKE'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="acc" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-acc-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'acc',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.FLORIDA-STATE', ['data' => $weatherData['FLORIDA-STATE'] ?? null,
       'games'   => $games['FLORIDA-STATE'] ?? [],'teamStats' => $teamStats['FLORIDA-STATE'] ?? [],'situational' => $situational['FLORIDA-STATE'] ?? [], 'injuries' => $injuriesData['FLORIDA-STATE'] ?? null, 'margins' => $marginsData['FLORIDA-STATE'] ?? [], 'tendencies' => $tendenciesData['FLORIDA-STATE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.GEORGIA-TECH', ['data' => $weatherData['GEORGIA-TECH'] ?? null,
       'games'   => $games['GEORGIA-TECH'] ?? [],'teamStats' => $teamStats['GEORGIA-TECH'] ?? [],'situational' => $situational['GEORGIA-TECH'] ?? [], 'injuries' => $injuriesData['GEORGIA-TECH'] ?? null, 'margins' => $marginsData['GEORGIA-TECH'] ?? [], 'tendencies' => $tendenciesData['GEORGIA-TECH'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.LOUISVILLE', ['data' => $weatherData['LOUISVILLE'] ?? null,
       'games'   => $games['LOUISVILLE'] ?? [],'teamStats' => $teamStats['LOUISVILLE'] ?? [],'situational' => $situational['LOUISVILLE'] ?? [], 'injuries' => $injuriesData['LOUISVILLE'] ?? null, 'margins' => $marginsData['LOUISVILLE'] ?? [], 'tendencies' => $tendenciesData['LOUISVILLE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.MIAMI', ['data' => $weatherData['MIAMI'] ?? null,
       'games'   => $games['MIAMI'] ?? [],'teamStats' => $teamStats['MIAMI'] ?? [],'situational' => $situational['MIAMI'] ?? [], 'injuries' => $injuriesData['MIAMI'] ?? null, 'margins' => $marginsData['MIAMI'] ?? [], 'tendencies' => $tendenciesData['MIAMI'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="acc" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-acc-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'acc',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.NC-STATE', ['data' => $weatherData['NC-STATE'] ?? null,
       'games'   => $games['NC-STATE'] ?? [],'teamStats' => $teamStats['NC-STATE'] ?? [],'situational' => $situational['NC-STATE'] ?? [], 'injuries' => $injuriesData['NC-STATE'] ?? null, 'margins' => $marginsData['NC-STATE'] ?? [], 'tendencies' => $tendenciesData['NC-STATE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.NORTH-CAROLINA', ['data' => $weatherData['NORTH-CAROLINA'] ?? null,
       'games'   => $games['NORTH-CAROLINA'] ?? [],'teamStats' => $teamStats['NORTH-CAROLINA'] ?? [],'situational' => $situational['NORTH-CAROLINA'] ?? [], 'injuries' => $injuriesData['NORTH-CAROLINA'] ?? null, 'margins' => $marginsData['NORTH-CAROLINA'] ?? [], 'tendencies' => $tendenciesData['NORTH-CAROLINA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.PITTSBURGH', ['data' => $weatherData['PITTSBURGH'] ?? null,
       'games'   => $games['PITTSBURGH'] ?? [],'teamStats' => $teamStats['PITTSBURGH'] ?? [],'situational' => $situational['PITTSBURGH'] ?? [], 'injuries' => $injuriesData['PITTSBURGH'] ?? null, 'margins' => $marginsData['PITTSBURGH'] ?? [], 'tendencies' => $tendenciesData['PITTSBURGH'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.SMU', ['data' => $weatherData['SMU'] ?? null,
       'games'   => $games['SMU'] ?? [],'teamStats' => $teamStats['SMU'] ?? [],'situational' => $situational['SMU'] ?? [], 'injuries' => $injuriesData['SMU'] ?? null, 'margins' => $marginsData['SMU'] ?? [], 'tendencies' => $tendenciesData['SMU'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="acc" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-acc-3',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'acc',
                'scoreChunk' => 3,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.STANFORD', ['data' => $weatherData['STANFORD'] ?? null,
       'games'   => $games['STANFORD'] ?? [],'teamStats' => $teamStats['STANFORD'] ?? [],'situational' => $situational['STANFORD'] ?? [], 'injuries' => $injuriesData['STANFORD'] ?? null, 'margins' => $marginsData['STANFORD'] ?? [], 'tendencies' => $tendenciesData['STANFORD'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.SYRACUSE', ['data' => $weatherData['SYRACUSE'] ?? null,
       'games'   => $games['SYRACUSE'] ?? [],'teamStats' => $teamStats['SYRACUSE'] ?? [],'situational' => $situational['SYRACUSE'] ?? [], 'injuries' => $injuriesData['SYRACUSE'] ?? null, 'margins' => $marginsData['SYRACUSE'] ?? [], 'tendencies' => $tendenciesData['SYRACUSE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.VIRGINIA', ['data' => $weatherData['VIRGINIA'] ?? null,
       'games'   => $games['VIRGINIA'] ?? [],'teamStats' => $teamStats['VIRGINIA'] ?? [],'situational' => $situational['VIRGINIA'] ?? [], 'injuries' => $injuriesData['VIRGINIA'] ?? null, 'margins' => $marginsData['VIRGINIA'] ?? [], 'tendencies' => $tendenciesData['VIRGINIA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.VIRGINIA-TECH', ['data' => $weatherData['VIRGINIA-TECH'] ?? null,
       'games'   => $games['VIRGINIA-TECH'] ?? [],'teamStats' => $teamStats['VIRGINIA-TECH'] ?? [],'situational' => $situational['VIRGINIA-TECH'] ?? [], 'injuries' => $injuriesData['VIRGINIA-TECH'] ?? null, 'margins' => $marginsData['VIRGINIA-TECH'] ?? [], 'tendencies' => $tendenciesData['VIRGINIA-TECH'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="acc" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-acc-4',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'acc',
                'scoreChunk' => 4,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="acc">
        @include('pages.sub-tables-cfb-2026.WAKE-FOREST', ['data' => $weatherData['WAKE-FOREST'] ?? null,
       'games'   => $games['WAKE-FOREST'] ?? [],'teamStats' => $teamStats['WAKE-FOREST'] ?? [],'situational' => $situational['WAKE-FOREST'] ?? [], 'injuries' => $injuriesData['WAKE-FOREST'] ?? null, 'margins' => $marginsData['WAKE-FOREST'] ?? [], 'tendencies' => $tendenciesData['WAKE-FOREST'] ?? null])
        </div>

        {{-- Conference: big12 (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.ARIZONA', ['data' => $weatherData['ARIZONA'] ?? null,
       'games'   => $games['ARIZONA'] ?? [],'teamStats' => $teamStats['ARIZONA'] ?? [],'situational' => $situational['ARIZONA'] ?? [], 'injuries' => $injuriesData['ARIZONA'] ?? null, 'margins' => $marginsData['ARIZONA'] ?? [], 'tendencies' => $tendenciesData['ARIZONA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.ARIZONA-STATE', ['data' => $weatherData['ARIZONA-STATE'] ?? null,
       'games'   => $games['ARIZONA-STATE'] ?? [],'teamStats' => $teamStats['ARIZONA-STATE'] ?? [],'situational' => $situational['ARIZONA-STATE'] ?? [], 'injuries' => $injuriesData['ARIZONA-STATE'] ?? null, 'margins' => $marginsData['ARIZONA-STATE'] ?? [], 'tendencies' => $tendenciesData['ARIZONA-STATE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.BAYLOR', ['data' => $weatherData['BAYLOR'] ?? null,
       'games'   => $games['BAYLOR'] ?? [],'teamStats' => $teamStats['BAYLOR'] ?? [],'situational' => $situational['BAYLOR'] ?? [], 'injuries' => $injuriesData['BAYLOR'] ?? null, 'margins' => $marginsData['BAYLOR'] ?? [], 'tendencies' => $tendenciesData['BAYLOR'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.BYU', ['data' => $weatherData['BYU'] ?? null,
       'games'   => $games['BYU'] ?? [],'teamStats' => $teamStats['BYU'] ?? [],'situational' => $situational['BYU'] ?? [], 'injuries' => $injuriesData['BYU'] ?? null, 'margins' => $marginsData['BYU'] ?? [], 'tendencies' => $tendenciesData['BYU'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="big12" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-big12-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'big12',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.CINCINNATI', ['data' => $weatherData['CINCINNATI'] ?? null,
       'games'   => $games['CINCINNATI'] ?? [],'teamStats' => $teamStats['CINCINNATI'] ?? [],'situational' => $situational['CINCINNATI'] ?? [], 'injuries' => $injuriesData['CINCINNATI'] ?? null, 'margins' => $marginsData['CINCINNATI'] ?? [], 'tendencies' => $tendenciesData['CINCINNATI'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.COLORADO', ['data' => $weatherData['COLORADO'] ?? null,
       'games'   => $games['COLORADO'] ?? [],'teamStats' => $teamStats['COLORADO'] ?? [],'situational' => $situational['COLORADO'] ?? [], 'injuries' => $injuriesData['COLORADO'] ?? null, 'margins' => $marginsData['COLORADO'] ?? [], 'tendencies' => $tendenciesData['COLORADO'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.HOUSTON', ['data' => $weatherData['HOUSTON'] ?? null,
       'games'   => $games['HOUSTON'] ?? [],'teamStats' => $teamStats['HOUSTON'] ?? [],'situational' => $situational['HOUSTON'] ?? [], 'injuries' => $injuriesData['HOUSTON'] ?? null, 'margins' => $marginsData['HOUSTON'] ?? [], 'tendencies' => $tendenciesData['HOUSTON'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.IOWA-STATE', ['data' => $weatherData['IOWA-STATE'] ?? null,
       'games'   => $games['IOWA-STATE'] ?? [],'teamStats' => $teamStats['IOWA-STATE'] ?? [],'situational' => $situational['IOWA-STATE'] ?? [], 'injuries' => $injuriesData['IOWA-STATE'] ?? null, 'margins' => $marginsData['IOWA-STATE'] ?? [], 'tendencies' => $tendenciesData['IOWA-STATE'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="big12" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-big12-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'big12',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.KANSAS', ['data' => $weatherData['KANSAS'] ?? null,
       'games'   => $games['KANSAS'] ?? [],'teamStats' => $teamStats['KANSAS'] ?? [],'situational' => $situational['KANSAS'] ?? [], 'injuries' => $injuriesData['KANSAS'] ?? null, 'margins' => $marginsData['KANSAS'] ?? [], 'tendencies' => $tendenciesData['KANSAS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.KANSAS-ST', ['data' => $weatherData['KANSAS-ST'] ?? null,
       'games'   => $games['KANSAS-ST'] ?? [],'teamStats' => $teamStats['KANSAS-ST'] ?? [],'situational' => $situational['KANSAS-ST'] ?? [], 'injuries' => $injuriesData['KANSAS-ST'] ?? null, 'margins' => $marginsData['KANSAS-ST'] ?? [], 'tendencies' => $tendenciesData['KANSAS-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.OKLAHOMA-ST', ['data' => $weatherData['OKLAHOMA-ST'] ?? null,
       'games'   => $games['OKLAHOMA-ST'] ?? [],'teamStats' => $teamStats['OKLAHOMA-ST'] ?? [],'situational' => $situational['OKLAHOMA-ST'] ?? [], 'injuries' => $injuriesData['OKLAHOMA-ST'] ?? null, 'margins' => $marginsData['OKLAHOMA-ST'] ?? [], 'tendencies' => $tendenciesData['OKLAHOMA-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.TCU', ['data' => $weatherData['TCU'] ?? null,
       'games'   => $games['TCU'] ?? [],'teamStats' => $teamStats['TCU'] ?? [],'situational' => $situational['TCU'] ?? [], 'injuries' => $injuriesData['TCU'] ?? null, 'margins' => $marginsData['TCU'] ?? [], 'tendencies' => $tendenciesData['TCU'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="big12" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-big12-3',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'big12',
                'scoreChunk' => 3,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.TEXAS-TECH', ['data' => $weatherData['TEXAS-TECH'] ?? null,
       'games'   => $games['TEXAS-TECH'] ?? [],'teamStats' => $teamStats['TEXAS-TECH'] ?? [],'situational' => $situational['TEXAS-TECH'] ?? [], 'injuries' => $injuriesData['TEXAS-TECH'] ?? null, 'margins' => $marginsData['TEXAS-TECH'] ?? [], 'tendencies' => $tendenciesData['TEXAS-TECH'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.UCF', ['data' => $weatherData['UCF'] ?? null,
       'games'   => $games['UCF'] ?? [],'teamStats' => $teamStats['UCF'] ?? [],'situational' => $situational['UCF'] ?? [], 'injuries' => $injuriesData['UCF'] ?? null, 'margins' => $marginsData['UCF'] ?? [], 'tendencies' => $tendenciesData['UCF'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.UTAH', ['data' => $weatherData['UTAH'] ?? null,
       'games'   => $games['UTAH'] ?? [],'teamStats' => $teamStats['UTAH'] ?? [],'situational' => $situational['UTAH'] ?? [], 'injuries' => $injuriesData['UTAH'] ?? null, 'margins' => $marginsData['UTAH'] ?? [], 'tendencies' => $tendenciesData['UTAH'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big12">
        @include('pages.sub-tables-cfb-2026.WEST-VIRGINIA', ['data' => $weatherData['WEST-VIRGINIA'] ?? null,
       'games'   => $games['WEST-VIRGINIA'] ?? [],'teamStats' => $teamStats['WEST-VIRGINIA'] ?? [],'situational' => $situational['WEST-VIRGINIA'] ?? [], 'injuries' => $injuriesData['WEST-VIRGINIA'] ?? null, 'margins' => $marginsData['WEST-VIRGINIA'] ?? [], 'tendencies' => $tendenciesData['WEST-VIRGINIA'] ?? null])
        </div>

        {{-- Conference: big10 (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.ILLINOIS', ['data' => $weatherData['ILLINOIS'] ?? null,
       'games'   => $games['ILLINOIS'] ?? [],'teamStats' => $teamStats['ILLINOIS'] ?? [],'situational' => $situational['ILLINOIS'] ?? [], 'injuries' => $injuriesData['ILLINOIS'] ?? null, 'margins' => $marginsData['ILLINOIS'] ?? [], 'tendencies' => $tendenciesData['ILLINOIS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.INDIANA', ['data' => $weatherData['INDIANA'] ?? null,
       'games'   => $games['INDIANA'] ?? [],'teamStats' => $teamStats['INDIANA'] ?? [],'situational' => $situational['INDIANA'] ?? [], 'injuries' => $injuriesData['INDIANA'] ?? null, 'margins' => $marginsData['INDIANA'] ?? [], 'tendencies' => $tendenciesData['INDIANA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.IOWA', ['data' => $weatherData['IOWA'] ?? null,
       'games'   => $games['IOWA'] ?? [],'teamStats' => $teamStats['IOWA'] ?? [],'situational' => $situational['IOWA'] ?? [], 'injuries' => $injuriesData['IOWA'] ?? null, 'margins' => $marginsData['IOWA'] ?? [], 'tendencies' => $tendenciesData['IOWA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.MARYLAND', ['data' => $weatherData['MARYLAND'] ?? null,
       'games'   => $games['MARYLAND'] ?? [],'teamStats' => $teamStats['MARYLAND'] ?? [],'situational' => $situational['MARYLAND'] ?? [], 'injuries' => $injuriesData['MARYLAND'] ?? null, 'margins' => $marginsData['MARYLAND'] ?? [], 'tendencies' => $tendenciesData['MARYLAND'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="big10" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-big10-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'big10',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.MICHIGAN', ['data' => $weatherData['MICHIGAN'] ?? null,
       'games'   => $games['MICHIGAN'] ?? [],'teamStats' => $teamStats['MICHIGAN'] ?? [],'situational' => $situational['MICHIGAN'] ?? [], 'injuries' => $injuriesData['MICHIGAN'] ?? null, 'margins' => $marginsData['MICHIGAN'] ?? [], 'tendencies' => $tendenciesData['MICHIGAN'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.MICHIGAN-STATE', ['data' => $weatherData['MICHIGAN-STATE'] ?? null,
       'games'   => $games['MICHIGAN-STATE'] ?? [],'teamStats' => $teamStats['MICHIGAN-STATE'] ?? [],'situational' => $situational['MICHIGAN-STATE'] ?? [], 'injuries' => $injuriesData['MICHIGAN-STATE'] ?? null, 'margins' => $marginsData['MICHIGAN-STATE'] ?? [], 'tendencies' => $tendenciesData['MICHIGAN-STATE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.MINNESOTA', ['data' => $weatherData['MINNESOTA'] ?? null,
       'games'   => $games['MINNESOTA'] ?? [],'teamStats' => $teamStats['MINNESOTA'] ?? [],'situational' => $situational['MINNESOTA'] ?? [], 'injuries' => $injuriesData['MINNESOTA'] ?? null, 'margins' => $marginsData['MINNESOTA'] ?? [], 'tendencies' => $tendenciesData['MINNESOTA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.NEBRASKA', ['data' => $weatherData['NEBRASKA'] ?? null,
       'games'   => $games['NEBRASKA'] ?? [],'teamStats' => $teamStats['NEBRASKA'] ?? [],'situational' => $situational['NEBRASKA'] ?? [], 'injuries' => $injuriesData['NEBRASKA'] ?? null, 'margins' => $marginsData['NEBRASKA'] ?? [], 'tendencies' => $tendenciesData['NEBRASKA'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="big10" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-big10-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'big10',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.NORTHWESTERN', ['data' => $weatherData['NORTHWESTERN'] ?? null,
       'games'   => $games['NORTHWESTERN'] ?? [],'teamStats' => $teamStats['NORTHWESTERN'] ?? [],'situational' => $situational['NORTHWESTERN'] ?? [], 'injuries' => $injuriesData['NORTHWESTERN'] ?? null, 'margins' => $marginsData['NORTHWESTERN'] ?? [], 'tendencies' => $tendenciesData['NORTHWESTERN'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.OHIO-STATE', ['data' => $weatherData['OHIO-STATE'] ?? null,
       'games'   => $games['OHIO-STATE'] ?? [],'teamStats' => $teamStats['OHIO-STATE'] ?? [],'situational' => $situational['OHIO-STATE'] ?? [], 'injuries' => $injuriesData['OHIO-STATE'] ?? null, 'margins' => $marginsData['OHIO-STATE'] ?? [], 'tendencies' => $tendenciesData['OHIO-STATE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.OREGON', ['data' => $weatherData['OREGON'] ?? null,
       'games'   => $games['OREGON'] ?? [],'teamStats' => $teamStats['OREGON'] ?? [],'situational' => $situational['OREGON'] ?? [], 'injuries' => $injuriesData['OREGON'] ?? null, 'margins' => $marginsData['OREGON'] ?? [], 'tendencies' => $tendenciesData['OREGON'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.PENN-ST', ['data' => $weatherData['PENN-ST'] ?? null,
       'games'   => $games['PENN-ST'] ?? [],'teamStats' => $teamStats['PENN-ST'] ?? [],'situational' => $situational['PENN-ST'] ?? [], 'injuries' => $injuriesData['PENN-ST'] ?? null, 'margins' => $marginsData['PENN-ST'] ?? [], 'tendencies' => $tendenciesData['PENN-ST'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="big10" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-big10-3',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'big10',
                'scoreChunk' => 3,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.PURDUE', ['data' => $weatherData['PURDUE'] ?? null,
       'games'   => $games['PURDUE'] ?? [],'teamStats' => $teamStats['PURDUE'] ?? [],'situational' => $situational['PURDUE'] ?? [], 'injuries' => $injuriesData['PURDUE'] ?? null, 'margins' => $marginsData['PURDUE'] ?? [], 'tendencies' => $tendenciesData['PURDUE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.RUTGERS', ['data' => $weatherData['RUTGERS'] ?? null,
       'games'   => $games['RUTGERS'] ?? [],'teamStats' => $teamStats['RUTGERS'] ?? [],'situational' => $situational['RUTGERS'] ?? [], 'injuries' => $injuriesData['RUTGERS'] ?? null, 'margins' => $marginsData['RUTGERS'] ?? [], 'tendencies' => $tendenciesData['RUTGERS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.UCLA', ['data' => $weatherData['UCLA'] ?? null,
       'games'   => $games['UCLA'] ?? [],'teamStats' => $teamStats['UCLA'] ?? [],'situational' => $situational['UCLA'] ?? [], 'injuries' => $injuriesData['UCLA'] ?? null, 'margins' => $marginsData['UCLA'] ?? [], 'tendencies' => $tendenciesData['UCLA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.USC', ['data' => $weatherData['USC'] ?? null,
       'games'   => $games['USC'] ?? [],'teamStats' => $teamStats['USC'] ?? [],'situational' => $situational['USC'] ?? [], 'injuries' => $injuriesData['USC'] ?? null, 'margins' => $marginsData['USC'] ?? [], 'tendencies' => $tendenciesData['USC'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="big10" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-big10-4',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'big10',
                'scoreChunk' => 4,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.WASHINGTON', ['data' => $weatherData['WASHINGTON'] ?? null,
       'games'   => $games['WASHINGTON'] ?? [],'teamStats' => $teamStats['WASHINGTON'] ?? [],'situational' => $situational['WASHINGTON'] ?? [], 'injuries' => $injuriesData['WASHINGTON'] ?? null, 'margins' => $marginsData['WASHINGTON'] ?? [], 'tendencies' => $tendenciesData['WASHINGTON'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="big10">
        @include('pages.sub-tables-cfb-2026.WISCONSIN', ['data' => $weatherData['WISCONSIN'] ?? null,
       'games'   => $games['WISCONSIN'] ?? [],'teamStats' => $teamStats['WISCONSIN'] ?? [],'situational' => $situational['WISCONSIN'] ?? [], 'injuries' => $injuriesData['WISCONSIN'] ?? null, 'margins' => $marginsData['WISCONSIN'] ?? [], 'tendencies' => $tendenciesData['WISCONSIN'] ?? null])
        </div>

        {{-- Conference: indep (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="indep">
        @include('pages.sub-tables-cfb-2026.NOTRE-DAME', ['data' => $weatherData['NOTRE-DAME'] ?? null,
       'games'   => $games['NOTRE-DAME'] ?? [],'teamStats' => $teamStats['NOTRE-DAME'] ?? [],'situational' => $situational['NOTRE-DAME'] ?? [], 'injuries' => $injuriesData['NOTRE-DAME'] ?? null, 'margins' => $marginsData['NOTRE-DAME'] ?? [], 'tendencies' => $tendenciesData['NOTRE-DAME'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="indep">
        @include('pages.sub-tables-cfb-2026.UCONN', ['data' => $weatherData['UCONN'] ?? null,
       'games'   => $games['UCONN'] ?? [],'teamStats' => $teamStats['UCONN'] ?? [],'situational' => $situational['UCONN'] ?? [], 'injuries' => $injuriesData['UCONN'] ?? null, 'margins' => $marginsData['UCONN'] ?? [], 'tendencies' => $tendenciesData['UCONN'] ?? null])
        </div>

        {{-- Conference: mac (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.AKRON', ['data' => $weatherData['AKRON'] ?? null,
       'games'   => $games['AKRON'] ?? [],'teamStats' => $teamStats['AKRON'] ?? [],'situational' => $situational['AKRON'] ?? [], 'injuries' => $injuriesData['AKRON'] ?? null, 'margins' => $marginsData['AKRON'] ?? [], 'tendencies' => $tendenciesData['AKRON'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.BALL-ST', ['data' => $weatherData['BALL-ST'] ?? null,
       'games'   => $games['BALL-ST'] ?? [],'teamStats' => $teamStats['BALL-ST'] ?? [],'situational' => $situational['BALL-ST'] ?? [], 'injuries' => $injuriesData['BALL-ST'] ?? null, 'margins' => $marginsData['BALL-ST'] ?? [], 'tendencies' => $tendenciesData['BALL-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.BOWLING-GREEN', ['data' => $weatherData['BOWLING-GREEN'] ?? null,
       'games'   => $games['BOWLING-GREEN'] ?? [],'teamStats' => $teamStats['BOWLING-GREEN'] ?? [],'situational' => $situational['BOWLING-GREEN'] ?? [], 'injuries' => $injuriesData['BOWLING-GREEN'] ?? null, 'margins' => $marginsData['BOWLING-GREEN'] ?? [], 'tendencies' => $tendenciesData['BOWLING-GREEN'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.BUFFALO', ['data' => $weatherData['BUFFALO'] ?? null,
       'games'   => $games['BUFFALO'] ?? [],'teamStats' => $teamStats['BUFFALO'] ?? [],'situational' => $situational['BUFFALO'] ?? [], 'injuries' => $injuriesData['BUFFALO'] ?? null, 'margins' => $marginsData['BUFFALO'] ?? [], 'tendencies' => $tendenciesData['BUFFALO'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="mac" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-mac-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'mac',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.CENTRAL-MICHIGAN', ['data' => $weatherData['CENTRAL-MICHIGAN'] ?? null,
       'games'   => $games['CENTRAL-MICHIGAN'] ?? [],'teamStats' => $teamStats['CENTRAL-MICHIGAN'] ?? [],'situational' => $situational['CENTRAL-MICHIGAN'] ?? [], 'injuries' => $injuriesData['CENTRAL-MICHIGAN'] ?? null, 'margins' => $marginsData['CENTRAL-MICHIGAN'] ?? [], 'tendencies' => $tendenciesData['CENTRAL-MICHIGAN'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.EASTERN-MICHIGAN', ['data' => $weatherData['EASTERN-MICHIGAN'] ?? null,
       'games'   => $games['EASTERN-MICHIGAN'] ?? [],'teamStats' => $teamStats['EASTERN-MICHIGAN'] ?? [],'situational' => $situational['EASTERN-MICHIGAN'] ?? [], 'injuries' => $injuriesData['EASTERN-MICHIGAN'] ?? null, 'margins' => $marginsData['EASTERN-MICHIGAN'] ?? [], 'tendencies' => $tendenciesData['EASTERN-MICHIGAN'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.KENT-ST', ['data' => $weatherData['KENT-ST'] ?? null,
       'games'   => $games['KENT-ST'] ?? [],'teamStats' => $teamStats['KENT-ST'] ?? [],'situational' => $situational['KENT-ST'] ?? [], 'injuries' => $injuriesData['KENT-ST'] ?? null, 'margins' => $marginsData['KENT-ST'] ?? [], 'tendencies' => $tendenciesData['KENT-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.MIAMI-OH', ['data' => $weatherData['MIAMI-OH'] ?? null,
       'games'   => $games['MIAMI-OH'] ?? [],'teamStats' => $teamStats['MIAMI-OH'] ?? [],'situational' => $situational['MIAMI-OH'] ?? [], 'injuries' => $injuriesData['MIAMI-OH'] ?? null, 'margins' => $marginsData['MIAMI-OH'] ?? [], 'tendencies' => $tendenciesData['MIAMI-OH'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="mac" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-mac-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'mac',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.OHIO', ['data' => $weatherData['OHIO'] ?? null,
       'games'   => $games['OHIO'] ?? [],'teamStats' => $teamStats['OHIO'] ?? [],'situational' => $situational['OHIO'] ?? [], 'injuries' => $injuriesData['OHIO'] ?? null, 'margins' => $marginsData['OHIO'] ?? [], 'tendencies' => $tendenciesData['OHIO'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.SACRAMENTO-STATE', ['data' => $weatherData['SACRAMENTO-STATE'] ?? null,
       'games'   => $games['SACRAMENTO-STATE'] ?? [],'teamStats' => $teamStats['SACRAMENTO-STATE'] ?? [],'situational' => $situational['SACRAMENTO-STATE'] ?? [], 'injuries' => $injuriesData['SACRAMENTO-STATE'] ?? null, 'margins' => $marginsData['SACRAMENTO-STATE'] ?? [], 'tendencies' => $tendenciesData['SACRAMENTO-STATE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.TOLEDO', ['data' => $weatherData['TOLEDO'] ?? null,
       'games'   => $games['TOLEDO'] ?? [],'teamStats' => $teamStats['TOLEDO'] ?? [],'situational' => $situational['TOLEDO'] ?? [], 'injuries' => $injuriesData['TOLEDO'] ?? null, 'margins' => $marginsData['TOLEDO'] ?? [], 'tendencies' => $tendenciesData['TOLEDO'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.UMASS', ['data' => $weatherData['UMASS'] ?? null,
       'games'   => $games['UMASS'] ?? [],'teamStats' => $teamStats['UMASS'] ?? [],'situational' => $situational['UMASS'] ?? [], 'injuries' => $injuriesData['UMASS'] ?? null, 'margins' => $marginsData['UMASS'] ?? [], 'tendencies' => $tendenciesData['UMASS'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="mac" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-mac-3',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'mac',
                'scoreChunk' => 3,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mac">
        @include('pages.sub-tables-cfb-2026.WESTERN-MICHIGAN', ['data' => $weatherData['WESTERN-MICHIGAN'] ?? null,
       'games'   => $games['WESTERN-MICHIGAN'] ?? [],'teamStats' => $teamStats['WESTERN-MICHIGAN'] ?? [],'situational' => $situational['WESTERN-MICHIGAN'] ?? [], 'injuries' => $injuriesData['WESTERN-MICHIGAN'] ?? null, 'margins' => $marginsData['WESTERN-MICHIGAN'] ?? [], 'tendencies' => $tendenciesData['WESTERN-MICHIGAN'] ?? null])
        </div>

        {{-- Conference: mwc (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.AIR-FORCE', ['data' => $weatherData['AIR-FORCE'] ?? null,
       'games'   => $games['AIR-FORCE'] ?? [],'teamStats' => $teamStats['AIR-FORCE'] ?? [],'situational' => $situational['AIR-FORCE'] ?? [], 'injuries' => $injuriesData['AIR-FORCE'] ?? null, 'margins' => $marginsData['AIR-FORCE'] ?? [], 'tendencies' => $tendenciesData['AIR-FORCE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.HAWAII', ['data' => $weatherData['HAWAII'] ?? null,
       'games'   => $games['HAWAII'] ?? [],'teamStats' => $teamStats['HAWAII'] ?? [],'situational' => $situational['HAWAII'] ?? [], 'injuries' => $injuriesData['HAWAII'] ?? null, 'margins' => $marginsData['HAWAII'] ?? [], 'tendencies' => $tendenciesData['HAWAII'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.NEVADA', ['data' => $weatherData['NEVADA'] ?? null,
       'games'   => $games['NEVADA'] ?? [],'teamStats' => $teamStats['NEVADA'] ?? [],'situational' => $situational['NEVADA'] ?? [], 'injuries' => $injuriesData['NEVADA'] ?? null, 'margins' => $marginsData['NEVADA'] ?? [], 'tendencies' => $tendenciesData['NEVADA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.NEW-MEXICO', ['data' => $weatherData['NEW-MEXICO'] ?? null,
       'games'   => $games['NEW-MEXICO'] ?? [],'teamStats' => $teamStats['NEW-MEXICO'] ?? [],'situational' => $situational['NEW-MEXICO'] ?? [], 'injuries' => $injuriesData['NEW-MEXICO'] ?? null, 'margins' => $marginsData['NEW-MEXICO'] ?? [], 'tendencies' => $tendenciesData['NEW-MEXICO'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="mwc" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-mwc-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'mwc',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.NORTH-DAKOTA-ST', ['data' => $weatherData['NORTH-DAKOTA-ST'] ?? null,
       'games'   => $games['NORTH-DAKOTA-ST'] ?? [],'teamStats' => $teamStats['NORTH-DAKOTA-ST'] ?? [],'situational' => $situational['NORTH-DAKOTA-ST'] ?? [], 'injuries' => $injuriesData['NORTH-DAKOTA-ST'] ?? null, 'margins' => $marginsData['NORTH-DAKOTA-ST'] ?? [], 'tendencies' => $tendenciesData['NORTH-DAKOTA-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.NORTHERN-ILLINOIS', ['data' => $weatherData['NORTHERN-ILLINOIS'] ?? null,
       'games'   => $games['NORTHERN-ILLINOIS'] ?? [],'teamStats' => $teamStats['NORTHERN-ILLINOIS'] ?? [],'situational' => $situational['NORTHERN-ILLINOIS'] ?? [], 'injuries' => $injuriesData['NORTHERN-ILLINOIS'] ?? null, 'margins' => $marginsData['NORTHERN-ILLINOIS'] ?? [], 'tendencies' => $tendenciesData['NORTHERN-ILLINOIS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.SAN-JOSE-ST', ['data' => $weatherData['SAN-JOSE-ST'] ?? null,
       'games'   => $games['SAN-JOSE-ST'] ?? [],'teamStats' => $teamStats['SAN-JOSE-ST'] ?? [],'situational' => $situational['SAN-JOSE-ST'] ?? [], 'injuries' => $injuriesData['SAN-JOSE-ST'] ?? null, 'margins' => $marginsData['SAN-JOSE-ST'] ?? [], 'tendencies' => $tendenciesData['SAN-JOSE-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.UNLV', ['data' => $weatherData['UNLV'] ?? null,
       'games'   => $games['UNLV'] ?? [],'teamStats' => $teamStats['UNLV'] ?? [],'situational' => $situational['UNLV'] ?? [], 'injuries' => $injuriesData['UNLV'] ?? null, 'margins' => $marginsData['UNLV'] ?? [], 'tendencies' => $tendenciesData['UNLV'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="mwc" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-mwc-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'mwc',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.UTEP', ['data' => $weatherData['UTEP'] ?? null,
       'games'   => $games['UTEP'] ?? [],'teamStats' => $teamStats['UTEP'] ?? [],'situational' => $situational['UTEP'] ?? [], 'injuries' => $injuriesData['UTEP'] ?? null, 'margins' => $marginsData['UTEP'] ?? [], 'tendencies' => $tendenciesData['UTEP'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="mwc">
        @include('pages.sub-tables-cfb-2026.WYOMING', ['data' => $weatherData['WYOMING'] ?? null,
       'games'   => $games['WYOMING'] ?? [],'teamStats' => $teamStats['WYOMING'] ?? [],'situational' => $situational['WYOMING'] ?? [], 'injuries' => $injuriesData['WYOMING'] ?? null, 'margins' => $marginsData['WYOMING'] ?? [], 'tendencies' => $tendenciesData['WYOMING'] ?? null])
        </div>

        {{-- Conference: pac10 (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="pac10">
        @include('pages.sub-tables-cfb-2026.BOISE-ST', ['data' => $weatherData['BOISE-ST'] ?? null,
       'games'   => $games['BOISE-ST'] ?? [],'teamStats' => $teamStats['BOISE-ST'] ?? [],'situational' => $situational['BOISE-ST'] ?? [], 'injuries' => $injuriesData['BOISE-ST'] ?? null, 'margins' => $marginsData['BOISE-ST'] ?? [], 'tendencies' => $tendenciesData['BOISE-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="pac10">
        @include('pages.sub-tables-cfb-2026.COLORADO-ST', ['data' => $weatherData['COLORADO-ST'] ?? null,
       'games'   => $games['COLORADO-ST'] ?? [],'teamStats' => $teamStats['COLORADO-ST'] ?? [],'situational' => $situational['COLORADO-ST'] ?? [], 'injuries' => $injuriesData['COLORADO-ST'] ?? null, 'margins' => $marginsData['COLORADO-ST'] ?? [], 'tendencies' => $tendenciesData['COLORADO-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="pac10">
        @include('pages.sub-tables-cfb-2026.FRESNO-ST', ['data' => $weatherData['FRESNO-ST'] ?? null,
       'games'   => $games['FRESNO-ST'] ?? [],'teamStats' => $teamStats['FRESNO-ST'] ?? [],'situational' => $situational['FRESNO-ST'] ?? [], 'injuries' => $injuriesData['FRESNO-ST'] ?? null, 'margins' => $marginsData['FRESNO-ST'] ?? [], 'tendencies' => $tendenciesData['FRESNO-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="pac10">
        @include('pages.sub-tables-cfb-2026.OREGON-ST', ['data' => $weatherData['OREGON-ST'] ?? null,
       'games'   => $games['OREGON-ST'] ?? [],'teamStats' => $teamStats['OREGON-ST'] ?? [],'situational' => $situational['OREGON-ST'] ?? [], 'injuries' => $injuriesData['OREGON-ST'] ?? null, 'margins' => $marginsData['OREGON-ST'] ?? [], 'tendencies' => $tendenciesData['OREGON-ST'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="pac10" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-pac10-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'pac10',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="pac10">
        @include('pages.sub-tables-cfb-2026.SAN-DIEGO-ST', ['data' => $weatherData['SAN-DIEGO-ST'] ?? null,
       'games'   => $games['SAN-DIEGO-ST'] ?? [],'teamStats' => $teamStats['SAN-DIEGO-ST'] ?? [],'situational' => $situational['SAN-DIEGO-ST'] ?? [], 'injuries' => $injuriesData['SAN-DIEGO-ST'] ?? null, 'margins' => $marginsData['SAN-DIEGO-ST'] ?? [], 'tendencies' => $tendenciesData['SAN-DIEGO-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="pac10">
        @include('pages.sub-tables-cfb-2026.TEXAS-ST', ['data' => $weatherData['TEXAS-ST'] ?? null,
       'games'   => $games['TEXAS-ST'] ?? [],'teamStats' => $teamStats['TEXAS-ST'] ?? [],'situational' => $situational['TEXAS-ST'] ?? [], 'injuries' => $injuriesData['TEXAS-ST'] ?? null, 'margins' => $marginsData['TEXAS-ST'] ?? [], 'tendencies' => $tendenciesData['TEXAS-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="pac10">
        @include('pages.sub-tables-cfb-2026.UTAH-ST', ['data' => $weatherData['UTAH-ST'] ?? null,
       'games'   => $games['UTAH-ST'] ?? [],'teamStats' => $teamStats['UTAH-ST'] ?? [],'situational' => $situational['UTAH-ST'] ?? [], 'injuries' => $injuriesData['UTAH-ST'] ?? null, 'margins' => $marginsData['UTAH-ST'] ?? [], 'tendencies' => $tendenciesData['UTAH-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="pac10">
        @include('pages.sub-tables-cfb-2026.WASHINGTON-ST', ['data' => $weatherData['WASHINGTON-ST'] ?? null,
       'games'   => $games['WASHINGTON-ST'] ?? [],'teamStats' => $teamStats['WASHINGTON-ST'] ?? [],'situational' => $situational['WASHINGTON-ST'] ?? [], 'injuries' => $injuriesData['WASHINGTON-ST'] ?? null, 'margins' => $marginsData['WASHINGTON-ST'] ?? [], 'tendencies' => $tendenciesData['WASHINGTON-ST'] ?? null])
        </div>

        {{-- Conference: sec (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.ALABAMA', ['data' => $weatherData['ALABAMA'] ?? null,
       'games'   => $games['ALABAMA'] ?? [],'teamStats' => $teamStats['ALABAMA'] ?? [],'situational' => $situational['ALABAMA'] ?? [], 'injuries' => $injuriesData['ALABAMA'] ?? null, 'margins' => $marginsData['ALABAMA'] ?? [], 'tendencies' => $tendenciesData['ALABAMA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.ARKANSAS', ['data' => $weatherData['ARKANSAS'] ?? null,
       'games'   => $games['ARKANSAS'] ?? [],'teamStats' => $teamStats['ARKANSAS'] ?? [],'situational' => $situational['ARKANSAS'] ?? [], 'injuries' => $injuriesData['ARKANSAS'] ?? null, 'margins' => $marginsData['ARKANSAS'] ?? [], 'tendencies' => $tendenciesData['ARKANSAS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.AUBURN', ['data' => $weatherData['AUBURN'] ?? null,
       'games'   => $games['AUBURN'] ?? [],'teamStats' => $teamStats['AUBURN'] ?? [],'situational' => $situational['AUBURN'] ?? [], 'injuries' => $injuriesData['AUBURN'] ?? null, 'margins' => $marginsData['AUBURN'] ?? [], 'tendencies' => $tendenciesData['AUBURN'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.FLORIDA1', ['data' => $weatherData['FLORIDA1'] ?? null,
       'games'   => $games['FLORIDA1'] ?? [],'teamStats' => $teamStats['FLORIDA1'] ?? [],'situational' => $situational['FLORIDA1'] ?? [], 'injuries' => $injuriesData['FLORIDA1'] ?? null, 'margins' => $marginsData['FLORIDA1'] ?? [], 'tendencies' => $tendenciesData['FLORIDA1'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="sec" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-sec-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'sec',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.GEORGIA', ['data' => $weatherData['GEORGIA'] ?? null,
       'games'   => $games['GEORGIA'] ?? [],'teamStats' => $teamStats['GEORGIA'] ?? [],'situational' => $situational['GEORGIA'] ?? [], 'injuries' => $injuriesData['GEORGIA'] ?? null, 'margins' => $marginsData['GEORGIA'] ?? [], 'tendencies' => $tendenciesData['GEORGIA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.KENTUCKY', ['data' => $weatherData['KENTUCKY'] ?? null,
       'games'   => $games['KENTUCKY'] ?? [],'teamStats' => $teamStats['KENTUCKY'] ?? [],'situational' => $situational['KENTUCKY'] ?? [], 'injuries' => $injuriesData['KENTUCKY'] ?? null, 'margins' => $marginsData['KENTUCKY'] ?? [], 'tendencies' => $tendenciesData['KENTUCKY'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.LSU', ['data' => $weatherData['LSU'] ?? null,
       'games'   => $games['LSU'] ?? [],'teamStats' => $teamStats['LSU'] ?? [],'situational' => $situational['LSU'] ?? [], 'injuries' => $injuriesData['LSU'] ?? null, 'margins' => $marginsData['LSU'] ?? [], 'tendencies' => $tendenciesData['LSU'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.MISSISSIPPI-STATE', ['data' => $weatherData['MISSISSIPPI-STATE'] ?? null,
       'games'   => $games['MISSISSIPPI-STATE'] ?? [],'teamStats' => $teamStats['MISSISSIPPI-STATE'] ?? [],'situational' => $situational['MISSISSIPPI-STATE'] ?? [], 'injuries' => $injuriesData['MISSISSIPPI-STATE'] ?? null, 'margins' => $marginsData['MISSISSIPPI-STATE'] ?? [], 'tendencies' => $tendenciesData['MISSISSIPPI-STATE'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="sec" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-sec-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'sec',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.MISSOURI', ['data' => $weatherData['MISSOURI'] ?? null,
       'games'   => $games['MISSOURI'] ?? [],'teamStats' => $teamStats['MISSOURI'] ?? [],'situational' => $situational['MISSOURI'] ?? [], 'injuries' => $injuriesData['MISSOURI'] ?? null, 'margins' => $marginsData['MISSOURI'] ?? [], 'tendencies' => $tendenciesData['MISSOURI'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.OKLAHOMA', ['data' => $weatherData['OKLAHOMA'] ?? null,
       'games'   => $games['OKLAHOMA'] ?? [],'teamStats' => $teamStats['OKLAHOMA'] ?? [],'situational' => $situational['OKLAHOMA'] ?? [], 'injuries' => $injuriesData['OKLAHOMA'] ?? null, 'margins' => $marginsData['OKLAHOMA'] ?? [], 'tendencies' => $tendenciesData['OKLAHOMA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.OLE-MISS', ['data' => $weatherData['OLE-MISS'] ?? null,
       'games'   => $games['OLE-MISS'] ?? [],'teamStats' => $teamStats['OLE-MISS'] ?? [],'situational' => $situational['OLE-MISS'] ?? [], 'injuries' => $injuriesData['OLE-MISS'] ?? null, 'margins' => $marginsData['OLE-MISS'] ?? [], 'tendencies' => $tendenciesData['OLE-MISS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.SOUTH-CAROLINA', ['data' => $weatherData['SOUTH-CAROLINA'] ?? null,
       'games'   => $games['SOUTH-CAROLINA'] ?? [],'teamStats' => $teamStats['SOUTH-CAROLINA'] ?? [],'situational' => $situational['SOUTH-CAROLINA'] ?? [], 'injuries' => $injuriesData['SOUTH-CAROLINA'] ?? null, 'margins' => $marginsData['SOUTH-CAROLINA'] ?? [], 'tendencies' => $tendenciesData['SOUTH-CAROLINA'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="sec" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-sec-3',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'sec',
                'scoreChunk' => 3,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.TENNESSEE', ['data' => $weatherData['TENNESSEE'] ?? null,
       'games'   => $games['TENNESSEE'] ?? [],'teamStats' => $teamStats['TENNESSEE'] ?? [],'situational' => $situational['TENNESSEE'] ?? [], 'injuries' => $injuriesData['TENNESSEE'] ?? null, 'margins' => $marginsData['TENNESSEE'] ?? [], 'tendencies' => $tendenciesData['TENNESSEE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.TEXAS', ['data' => $weatherData['TEXAS'] ?? null,
       'games'   => $games['TEXAS'] ?? [],'teamStats' => $teamStats['TEXAS'] ?? [],'situational' => $situational['TEXAS'] ?? [], 'injuries' => $injuriesData['TEXAS'] ?? null, 'margins' => $marginsData['TEXAS'] ?? [], 'tendencies' => $tendenciesData['TEXAS'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.TEXAS-A-M', ['data' => $weatherData['TEXAS-A-M'] ?? null,
       'games'   => $games['TEXAS-A-M'] ?? [],'teamStats' => $teamStats['TEXAS-A-M'] ?? [],'situational' => $situational['TEXAS-A-M'] ?? [], 'injuries' => $injuriesData['TEXAS-A-M'] ?? null, 'margins' => $marginsData['TEXAS-A-M'] ?? [], 'tendencies' => $tendenciesData['TEXAS-A-M'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sec">
        @include('pages.sub-tables-cfb-2026.VANDERBILT', ['data' => $weatherData['VANDERBILT'] ?? null,
       'games'   => $games['VANDERBILT'] ?? [],'teamStats' => $teamStats['VANDERBILT'] ?? [],'situational' => $situational['VANDERBILT'] ?? [], 'injuries' => $injuriesData['VANDERBILT'] ?? null, 'margins' => $marginsData['VANDERBILT'] ?? [], 'tendencies' => $tendenciesData['VANDERBILT'] ?? null])
        </div>

        {{-- Conference: sbt (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.APPALACHIAN-ST', ['data' => $weatherData['APPALACHIAN-ST'] ?? null,
       'games'   => $games['APPALACHIAN-ST'] ?? [],'teamStats' => $teamStats['APPALACHIAN-ST'] ?? [],'situational' => $situational['APPALACHIAN-ST'] ?? [], 'injuries' => $injuriesData['APPALACHIAN-ST'] ?? null, 'margins' => $marginsData['APPALACHIAN-ST'] ?? [], 'tendencies' => $tendenciesData['APPALACHIAN-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.ARKANSAS-ST', ['data' => $weatherData['ARKANSAS-ST'] ?? null,
       'games'   => $games['ARKANSAS-ST'] ?? [],'teamStats' => $teamStats['ARKANSAS-ST'] ?? [],'situational' => $situational['ARKANSAS-ST'] ?? [], 'injuries' => $injuriesData['ARKANSAS-ST'] ?? null, 'margins' => $marginsData['ARKANSAS-ST'] ?? [], 'tendencies' => $tendenciesData['ARKANSAS-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.COASTAL-CAROLINA', ['data' => $weatherData['COASTAL-CAROLINA'] ?? null,
       'games'   => $games['COASTAL-CAROLINA'] ?? [],'teamStats' => $teamStats['COASTAL-CAROLINA'] ?? [],'situational' => $situational['COASTAL-CAROLINA'] ?? [], 'injuries' => $injuriesData['COASTAL-CAROLINA'] ?? null, 'margins' => $marginsData['COASTAL-CAROLINA'] ?? [], 'tendencies' => $tendenciesData['COASTAL-CAROLINA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.GEORGIA-SOUTHERN', ['data' => $weatherData['GEORGIA-SOUTHERN'] ?? null,
       'games'   => $games['GEORGIA-SOUTHERN'] ?? [],'teamStats' => $teamStats['GEORGIA-SOUTHERN'] ?? [],'situational' => $situational['GEORGIA-SOUTHERN'] ?? [], 'injuries' => $injuriesData['GEORGIA-SOUTHERN'] ?? null, 'margins' => $marginsData['GEORGIA-SOUTHERN'] ?? [], 'tendencies' => $tendenciesData['GEORGIA-SOUTHERN'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="sbt" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-sbt-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'sbt',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.GEORGIA-ST', ['data' => $weatherData['GEORGIA-ST'] ?? null,
       'games'   => $games['GEORGIA-ST'] ?? [],'teamStats' => $teamStats['GEORGIA-ST'] ?? [],'situational' => $situational['GEORGIA-ST'] ?? [], 'injuries' => $injuriesData['GEORGIA-ST'] ?? null, 'margins' => $marginsData['GEORGIA-ST'] ?? [], 'tendencies' => $tendenciesData['GEORGIA-ST'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.JAMES-MADISON', ['data' => $weatherData['JAMES-MADISON'] ?? null,
       'games'   => $games['JAMES-MADISON'] ?? [],'teamStats' => $teamStats['JAMES-MADISON'] ?? [],'situational' => $situational['JAMES-MADISON'] ?? [], 'injuries' => $injuriesData['JAMES-MADISON'] ?? null, 'margins' => $marginsData['JAMES-MADISON'] ?? [], 'tendencies' => $tendenciesData['JAMES-MADISON'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.LOUISIANA', ['data' => $weatherData['LOUISIANA'] ?? null,
       'games'   => $games['LOUISIANA'] ?? [],'teamStats' => $teamStats['LOUISIANA'] ?? [],'situational' => $situational['LOUISIANA'] ?? [], 'injuries' => $injuriesData['LOUISIANA'] ?? null, 'margins' => $marginsData['LOUISIANA'] ?? [], 'tendencies' => $tendenciesData['LOUISIANA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.LOUISIANA-TECH', ['data' => $weatherData['LOUISIANA-TECH'] ?? null,
       'games'   => $games['LOUISIANA-TECH'] ?? [],'teamStats' => $teamStats['LOUISIANA-TECH'] ?? [],'situational' => $situational['LOUISIANA-TECH'] ?? [], 'injuries' => $injuriesData['LOUISIANA-TECH'] ?? null, 'margins' => $marginsData['LOUISIANA-TECH'] ?? [], 'tendencies' => $tendenciesData['LOUISIANA-TECH'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="sbt" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-sbt-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'sbt',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.MARSHALL', ['data' => $weatherData['MARSHALL'] ?? null,
       'games'   => $games['MARSHALL'] ?? [],'teamStats' => $teamStats['MARSHALL'] ?? [],'situational' => $situational['MARSHALL'] ?? [], 'injuries' => $injuriesData['MARSHALL'] ?? null, 'margins' => $marginsData['MARSHALL'] ?? [], 'tendencies' => $tendenciesData['MARSHALL'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.OLD-DOMINION', ['data' => $weatherData['OLD-DOMINION'] ?? null,
       'games'   => $games['OLD-DOMINION'] ?? [],'teamStats' => $teamStats['OLD-DOMINION'] ?? [],'situational' => $situational['OLD-DOMINION'] ?? [], 'injuries' => $injuriesData['OLD-DOMINION'] ?? null, 'margins' => $marginsData['OLD-DOMINION'] ?? [], 'tendencies' => $tendenciesData['OLD-DOMINION'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.SOUTH-ALABAMA', ['data' => $weatherData['SOUTH-ALABAMA'] ?? null,
       'games'   => $games['SOUTH-ALABAMA'] ?? [],'teamStats' => $teamStats['SOUTH-ALABAMA'] ?? [],'situational' => $situational['SOUTH-ALABAMA'] ?? [], 'injuries' => $injuriesData['SOUTH-ALABAMA'] ?? null, 'margins' => $marginsData['SOUTH-ALABAMA'] ?? [], 'tendencies' => $tendenciesData['SOUTH-ALABAMA'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.SOUTHERN-MISS', ['data' => $weatherData['SOUTHERN-MISS'] ?? null,
       'games'   => $games['SOUTHERN-MISS'] ?? [],'teamStats' => $teamStats['SOUTHERN-MISS'] ?? [],'situational' => $situational['SOUTHERN-MISS'] ?? [], 'injuries' => $injuriesData['SOUTHERN-MISS'] ?? null, 'margins' => $marginsData['SOUTHERN-MISS'] ?? [], 'tendencies' => $tendenciesData['SOUTHERN-MISS'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="sbt" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-sbt-3',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'sbt',
                'scoreChunk' => 3,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.TROY', ['data' => $weatherData['TROY'] ?? null,
       'games'   => $games['TROY'] ?? [],'teamStats' => $teamStats['TROY'] ?? [],'situational' => $situational['TROY'] ?? [], 'injuries' => $injuriesData['TROY'] ?? null, 'margins' => $marginsData['TROY'] ?? [], 'tendencies' => $tendenciesData['TROY'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="sbt">
        @include('pages.sub-tables-cfb-2026.ULM', ['data' => $weatherData['ULM'] ?? null,
       'games'   => $games['ULM'] ?? [],'teamStats' => $teamStats['ULM'] ?? [],'situational' => $situational['ULM'] ?? [], 'injuries' => $injuriesData['ULM'] ?? null, 'margins' => $marginsData['ULM'] ?? [], 'tendencies' => $tendenciesData['ULM'] ?? null])
        </div>

        {{-- Conference: usa (A–Z, header every 4 after top banner) --}}
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.DELAWARE', ['data' => $weatherData['DELAWARE'] ?? null,
       'games'   => $games['DELAWARE'] ?? [],'teamStats' => $teamStats['DELAWARE'] ?? [],'situational' => $situational['DELAWARE'] ?? [], 'injuries' => $injuriesData['DELAWARE'] ?? null, 'margins' => $marginsData['DELAWARE'] ?? [], 'tendencies' => $tendenciesData['DELAWARE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.FIU', ['data' => $weatherData['FIU'] ?? null,
       'games'   => $games['FIU'] ?? [],'teamStats' => $teamStats['FIU'] ?? [],'situational' => $situational['FIU'] ?? [], 'injuries' => $injuriesData['FIU'] ?? null, 'margins' => $marginsData['FIU'] ?? [], 'tendencies' => $tendenciesData['FIU'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.JACKSONVILLE-STATE', ['data' => $weatherData['JACKSONVILLE-STATE'] ?? null,
       'games'   => $games['JACKSONVILLE-STATE'] ?? [],'teamStats' => $teamStats['JACKSONVILLE-STATE'] ?? [],'situational' => $situational['JACKSONVILLE-STATE'] ?? [], 'injuries' => $injuriesData['JACKSONVILLE-STATE'] ?? null, 'margins' => $marginsData['JACKSONVILLE-STATE'] ?? [], 'tendencies' => $tendenciesData['JACKSONVILLE-STATE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.KENNESAW-STATE', ['data' => $weatherData['KENNESAW-STATE'] ?? null,
       'games'   => $games['KENNESAW-STATE'] ?? [],'teamStats' => $teamStats['KENNESAW-STATE'] ?? [],'situational' => $situational['KENNESAW-STATE'] ?? [], 'injuries' => $injuriesData['KENNESAW-STATE'] ?? null, 'margins' => $marginsData['KENNESAW-STATE'] ?? [], 'tendencies' => $tendenciesData['KENNESAW-STATE'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="usa" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-usa-1',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'usa',
                'scoreChunk' => 1,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.LIBERTY', ['data' => $weatherData['LIBERTY'] ?? null,
       'games'   => $games['LIBERTY'] ?? [],'teamStats' => $teamStats['LIBERTY'] ?? [],'situational' => $situational['LIBERTY'] ?? [], 'injuries' => $injuriesData['LIBERTY'] ?? null, 'margins' => $marginsData['LIBERTY'] ?? [], 'tendencies' => $tendenciesData['LIBERTY'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.MIDDLE-TENNESSEE', ['data' => $weatherData['MIDDLE-TENNESSEE'] ?? null,
       'games'   => $games['MIDDLE-TENNESSEE'] ?? [],'teamStats' => $teamStats['MIDDLE-TENNESSEE'] ?? [],'situational' => $situational['MIDDLE-TENNESSEE'] ?? [], 'injuries' => $injuriesData['MIDDLE-TENNESSEE'] ?? null, 'margins' => $marginsData['MIDDLE-TENNESSEE'] ?? [], 'tendencies' => $tendenciesData['MIDDLE-TENNESSEE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.MISSOURI-STATE', ['data' => $weatherData['MISSOURI-STATE'] ?? null,
       'games'   => $games['MISSOURI-STATE'] ?? [],'teamStats' => $teamStats['MISSOURI-STATE'] ?? [],'situational' => $situational['MISSOURI-STATE'] ?? [], 'injuries' => $injuriesData['MISSOURI-STATE'] ?? null, 'margins' => $marginsData['MISSOURI-STATE'] ?? [], 'tendencies' => $tendenciesData['MISSOURI-STATE'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.NEW-MEXICO-STATE', ['data' => $weatherData['NEW-MEXICO-STATE'] ?? null,
       'games'   => $games['NEW-MEXICO-STATE'] ?? [],'teamStats' => $teamStats['NEW-MEXICO-STATE'] ?? [],'situational' => $situational['NEW-MEXICO-STATE'] ?? [], 'injuries' => $injuriesData['NEW-MEXICO-STATE'] ?? null, 'margins' => $marginsData['NEW-MEXICO-STATE'] ?? [], 'tendencies' => $tendenciesData['NEW-MEXICO-STATE'] ?? null])
        </div>
        <div class="column-span-every-division is-hidden" data-cfb-conference-banner="usa" data-cfb-live-wings="1">
            @include('pages.cfb-playoffs-2026.conference-header', [
                'wingsKey' => 'one',
                'bannerId' => 'cfb-conf-banner-usa-2',
                'bindLiveWings' => true,
                'stats' => null,
                'scoreConfId' => 'usa',
                'scoreChunk' => 2,
            ])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.SAM-HOUSTON', ['data' => $weatherData['SAM-HOUSTON'] ?? null,
       'games'   => $games['SAM-HOUSTON'] ?? [],'teamStats' => $teamStats['SAM-HOUSTON'] ?? [],'situational' => $situational['SAM-HOUSTON'] ?? [], 'injuries' => $injuriesData['SAM-HOUSTON'] ?? null, 'margins' => $marginsData['SAM-HOUSTON'] ?? [], 'tendencies' => $tendenciesData['SAM-HOUSTON'] ?? null])
        </div>
        <div class="cfb-team-bundle" data-cfb-conference="usa">
        @include('pages.sub-tables-cfb-2026.WESTERN-KENTUCKY', ['data' => $weatherData['WESTERN-KENTUCKY'] ?? null,
       'games'   => $games['WESTERN-KENTUCKY'] ?? [],'teamStats' => $teamStats['WESTERN-KENTUCKY'] ?? [],'situational' => $situational['WESTERN-KENTUCKY'] ?? [], 'injuries' => $injuriesData['WESTERN-KENTUCKY'] ?? null, 'margins' => $marginsData['WESTERN-KENTUCKY'] ?? [], 'tendencies' => $tendenciesData['WESTERN-KENTUCKY'] ?? null])
        </div>

        <div class="column-span-every-division cfb-conf-empty is-hidden" data-cfb-empty-state>
            <p data-cfb-empty-copy>Teams for this conference are being added.</p>
        </div>

















    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/modules/cfb-playoffs/page-mode.js') }}?v=9"></script>
<script src="{{ asset('js/modules/cfb-playoffs/conference-filter.js') }}?v=22"></script>
<script src="{{ asset('js/modules/cfb-playoffs/scoreboard-carousel.js') }}?v=7"></script>
<script src="{{ asset('js/modules/cfb-playoffs/banner-stats.js') }}?v=2"></script>
<script src="{{ asset('js/modules/cfb-playoffs/rvng-lock.js') }}?v=2"></script>
<script>
/* Trims each card's schedule to the next game. Takes a scope so it can be
 * re-run over a single card: it used to run only on DOMContentLoaded, which
 * was fine until the board began swapping cards in place. Fresh markup
 * arrives with every row showing, so a card that updated would suddenly list
 * its whole season instead of just its next game. */
function applyScheduleFilter(scope) {
    var today = new Date();
    today.setHours(0, 0, 0, 0);

    (scope || document).querySelectorAll('.table_ou').forEach(function (table) {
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
}

document.addEventListener('DOMContentLoaded', function () { applyScheduleFilter(document); });
</script>

{{--
  Live data watch. Mirrors the NFL 2026 board.

  This page costs about a second and 717 queries to build, so it is not worth
  rebuilding on a timer. It polls a stamp instead - one query, about thirty
  bytes - and when that moves it fetches its own HTML in the background and
  swaps only the cards whose markup actually differs. Cards that did not
  change keep whatever tab the reader had open.

  Kept inline rather than shared with the NFL board because a new file under
  public/js cannot currently be created by the deploy user. Once that is
  fixed, the two should become one module.
--}}
<style>
  .cfb-live-banner{
    position:fixed;left:50%;bottom:20px;transform:translateX(-50%) translateY(140%);
    z-index:2000;display:flex;align-items:center;gap:14px;
    padding:11px 16px;border-radius:10px;
    background:#7a1420;color:#fff;
    font:600 14px/1.2 Inter,Arial,sans-serif;
    box-shadow:0 8px 24px rgba(0,0,0,.28);
    transition:transform .28s ease;
  }
  .cfb-live-banner.is-up{transform:translateX(-50%) translateY(0);}
  .cfb-live-banner button{
    appearance:none;border:0;cursor:pointer;
    padding:7px 14px;border-radius:7px;
    background:#f0a500;color:#3a2600;font:700 13px/1 Inter,Arial,sans-serif;
    min-height:34px;
  }
  .cfb-live-banner button:hover{background:#d99400;}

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

<div class="cfb-live-banner" id="cfbLiveBanner" role="status" aria-live="polite">
  <span id="cfbLiveText">New odds and scores are in.</span>
  <button type="button" id="cfbLiveRefresh" hidden>Refresh</button>
</div>

<script>
(function () {
    const URL_ = @json(route('cfb2026.version'));
    // Built by the same method the endpoint uses, so the two cannot disagree.
    let seen = @json(\App\Http\Controllers\cfbtouchdownController::cfb2026Stamp());

    const EVERY_MS = 45000;
    const banner = document.getElementById('cfbLiveBanner');
    const bannerText = document.getElementById('cfbLiveText');
    const refreshBtn = document.getElementById('cfbLiveRefresh');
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
        return bundle.querySelector('[data-cfb-team-card]')?.dataset.cfbTeamCard || null;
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
        // the card lists its whole season instead of just its next game.
        if (typeof applyScheduleFilter === 'function') {
            applyScheduleFilter(bundle);
        }
    }

    /**
     * Replace only the cards whose markup actually differs. With 132 cards on
     * this page, swapping them all would throw away the open tab on every one
     * of them for the sake of the handful that moved.
     */
    function applyCards(doc) {
        const incoming = new Map();
        doc.querySelectorAll('.cfb-team-bundle').forEach(b => {
            const k = keyOf(b);
            if (k) { incoming.set(k, b); }
        });

        let changed = 0;

        document.querySelectorAll('.cfb-team-bundle').forEach(mine => {
            const fresh = incoming.get(keyOf(mine));
            if (! fresh) { return; }

            // The card's own <script> blocks defined their toggle function on
            // first load and are already global. Keep JSON data islands though
            // (the Score Buzz board's .sbb-data) — stripping them leaves the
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

            // Clicking runs the card's existing handler, which restores the
            // tab and re-applies the show/hide the fresh markup lacks.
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
        if (! doc.querySelector('.cfb-team-bundle')) { throw new Error('no cards in response'); }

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
            // Rebuilding in place failed - say so, rather than leaving the
            // reader on a board that is quietly out of date.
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