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

        .dark-light-green-table-nfc-super {
    grid-area: 3 !important;
}

.crimson-yellow-crimson-red-table-afc-super {
    grid-area: 5 !important;
}
        


.red-yellow-table-nfc-champ{
    grid-area: 8 !important;
}

.dark-light-green-table-nfc-champ{
    grid-area: 10 !important;
}



.light-red-light-blue-table-afc-champ{
    grid-area: 13 !important;
}

.crimson-yellow-crimson-red-table-afc-champ{
    grid-area: 15 !important;
}




.red-yellow-table-nfc{
    grid-area: 18 !important;
}

.sky-blue-table-nfc{
    grid-area: 20 !important;
}
.light-blue-yellow-table-nfc{
    grid-area: 22 !important;
}

.dark-light-green-table-nfc{
    grid-area: 24 !important;
}

.pure-dark-purple-with-crimson-red-table-afc{
    grid-area: 27 !important;
}


.crimson-yellow-crimson-red-table-afc{
    grid-area: 29 !important;
}


.light-brown-light-purple-table-afc{
    grid-area: 31 !important;
}


.light-red-light-blue-table-afc{
    grid-area: 33 !important;
}



        .green-yellow-table {
        grid-area: 36;
    }

    .dark-light-green-table {
        grid-area: 38;
    }

    .red-yellow-table {
        grid-area: 40;
    }

    .red-brown-table {
        grid-area:42;
    }

        .purple-yellow-table {
            grid-area: 44;
        }
        .light-blue-yellow-table {
            grid-area: 46;
        }


        .crimson-orange-with-darky-blue-table{
            grid-area: 49;
        }
        .light-red-light-blue-table{
            grid-area: 51;
        }

        .pure-yellow-with-black-color-table{
            grid-area: 53;
        }
        .light-brown-light-purple-table{
            grid-area: 55;
        }
        .yellow-orange-with-blueish-table{
            grid-area: 57;
        }
        .pure-dark-purple-with-crimson-red-table{
            grid-area: 59;
        }

        
        .breadcrumb-content li,.breadcrumb-content a {            
           font-size: 12px !important;
        }
    }
    .categories-border-right{
        border-right: 1px solid black !important;
    }
    .bulk-various-color-table-wrapper {
    row-gap: 30px;
}
.every-division-wrapper {
    grid-template-columns: 1fr 43rem 1fr !important;
    gap: 5px !important;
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
</style>

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix expert-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2 class="sdexperts-text-air">NFLTouchDown</h2>
                    <div class="nfl-playoff-header-outer">
                    <div class=""  style="width: 72%;" id="doublebox">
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
    @include('pages.sub-sportsdata-table-contents-2025.sub-table-contents')

    <!--VARIOUS COLOR TABLES-->
    <div class="bulk-various-color-table-wrapper">

        <!--#####################################################################-->
        
  
        <div class="column-span-every-division">
            @include('pages.sub-title-division-2025.one-every-division-NFC-super')
        </div>
        @include('pages.sub-tables-2025.PHILADELPHIA-EAGLES-NFC-super', ['data' => $weatherData['PHILADELPHIA-EAGLES']])
        @include('pages.sub-tables-2025.KANSAS-CITY-CHIEFS-super')
  
        <div class="column-span-every-division">
            @include('pages.sub-title-division-2025.one-every-division-NFC-champ')
        </div>
        @include('pages.sub-tables-2025.WASHINGTON-COMMANDERS-NFC-champ')
        @include('pages.sub-tables-2025.PHILADELPHIA-EAGLES-NFC-champ')

          
        <div class="column-span-every-division">
            @include('pages.sub-title-division-2025.one-every-division-AFC-champ')
        </div>
        @include('pages.sub-tables-2025.BUFFALO-BILLS-AFC-champ')
        @include('pages.sub-tables-2025.KANSAS-CITY-CHIEFS-champ')
        
        <div class="column-span-every-division">
            @include('pages.sub-title-division-2025.one-every-division-NFC')
        </div>
        @include('pages.sub-tables-2025.WASHINGTON-COMMANDERS-NFC')
        @include('pages.sub-tables-2025.DETROIT-LIONS')
        @include('pages.sub-tables-2025.LA-RAMS-NFC')
        @include('pages.sub-tables-2025.PHILADELPHIA-EAGLES-NFC')

        

        <div class="column-span-every-division">
            @include('pages.sub-title-division-2025.one-every-division-AFC')
        </div>
        @include('pages.sub-tables-2025.HOUSTON-TEXANS-AFC')
        @include('pages.sub-tables-2025.KANSAS-CITY-CHIEFS')
        @include('pages.sub-tables-2025.BALTIMORE-RAVENS-AFC')
        @include('pages.sub-tables-2025.BUFFALO-BILLS-AFC')

        
        <div class="column-span-every-division">
            @include('pages.sub-title-division-2025.one-every-division')
        </div>
        @include('pages.sub-tables-2025.GREEN-BAY-PACKERS')
        @include('pages.sub-tables-2025.PHILADELPHIA-EAGLES')
        @include('pages.sub-tables-2025.WASHINGTON-COMMANDERS')
        @include('pages.sub-tables-2025.TAMPA-BAY-BUCANEERS')
        @include('pages.sub-tables-2025.MINNESOTA-VIKINGS')
        @include('pages.sub-tables-2025.LA-RAMS')


         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025.two-every-division')
         </div>

        
         @include('pages.sub-tables-2025.DENVER-BRONCOS')
         @include('pages.sub-tables-2025.BUFFALO-BILLS')
         @include('pages.sub-tables-2025.PITTSBURGH-STEELERS')
         @include('pages.sub-tables-2025.BALTIMORE-RAVENS')
         @include('pages.sub-tables-2025.LOS-ANGELES-CHARGERS')
         @include('pages.sub-tables-2025.HOUSTON-TEXANS')
        
    </div>

    <!--SPORTS DATA SCHEDULE TABLES-->
    @include('pages.sub-sportsdata-schedule-2025.sportsdata-schedule')
</div>

@endsection