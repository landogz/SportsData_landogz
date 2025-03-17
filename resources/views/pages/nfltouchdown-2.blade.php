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
    }
    .categories-border-right{
        border-right: 1px solid black !important;
    }
</style>

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix expert-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2 class="sdexperts-text-air">NFLTouchDown</h2>
                     <ul>
                        <li>
                            <a style="font-size: 20px;" href="{{url('home')}}">Home</a>
                        </li>
                        <li style="font-size: 20px;">
                            {{-- <a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:16px;" href="{{url('nfltouchdown2023')}}">2023</a>  •  --}}
                            NFLTOUCHDOWN &nbsp&nbsp&nbsp&nbsp&nbsp<a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:22px;" href="{{url('nfltouchdown2024')}}">2024</a> • <a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:24px;" href="{{url('nfltouchdown2023')}}">2023</a>
                        </li>
                    </ul>
                    <ul>
                        <li>
                            <a style="font-size: 20px;" href="#">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
                        </li>
                        <li style="font-size: 20px;">
                            {{-- <a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:16px;" href="{{url('nfltouchdown2023')}}">2023</a>  •  --}}
                            PLAYOFFS &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:22px;" href="{{url('nfltouchdown')}}">2024</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end -->

<div class="container container-max-width-custom">

    <!--TABLE OF CONTENTS-->
    @include('pages.sub-sportsdata-table-contents.sub-table-contents')

    

    <!--VARIOUS COLOR TABLES-->
    <div class="bulk-various-color-table-wrapper">

        <!--#####################################################################-->
        <div class="column-span-every-division">
            @include('pages.sub-title-division.one-every-division')
        </div>

        <!--BLUE TABLE COLOR-->
        @include('pages.sub-tables.dallas-cowboys')

        <!--RED BLUE TABLE COLOR-->
        @include('pages.sub-tables.ny-giants')

        
        <!--GREEN GREEN TABLE COLOR-->
        @include('pages.sub-tables.PHILADELPHIA-EAGLES')

        <!--RED YELLOW TABLE COLOR-->
        @include('pages.sub-tables.WASHINGTON-COMMANDERS')

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.two-every-division')
         </div>

        
        <!--orange-violet TABLE COLOR-->
        @include('pages.sub-tables.CHICAGO-BEARS')
                   
        <!--sky-blue TABLE COLOR-->
        @include('pages.sub-tables.DETROIT-LIONS')

        <!--green-yellow TABLE COLOR-->
        @include('pages.sub-tables.GREEN-BAY-PACKERS')

        <!--purple-yellow TABLE COLOR-->
        @include('pages.sub-tables.MINNESOTA-VIKINGS')

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.three-every-division')
         </div>

        <!--red-black TABLE COLOR-->
        @include('pages.sub-tables.ATLANTA-FALCONS')
        
        <!--sky-blue-black TABLE COLOR-->
        @include('pages.sub-tables.CAROLINA-PANTHERS')

        <!--gold-black TABLE COLOR-->
        @include('pages.sub-tables.NEW-ORLEANS-SAINTS')

        <!--red-brown TABLE COLOR-->
        @include('pages.sub-tables.TAMPA-BAY-BUCANEERS')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.four-every-division')
         </div>

        <!--light-gold-red TABLE COLOR-->
        @include('pages.sub-tables.ARIZONA-CARDINALS')

        <!--light-blue-yellow TABLE COLOR-->
        @include('pages.sub-tables.LA-RAMS')

        <!--dark-red-light-brown TABLE COLOR-->
        @include('pages.sub-tables.SAN-FRANCISCO-49ERS')

        <!--light-green-dark-blue TABLE COLOR-->
        @include('pages.sub-tables.SEATTLE-SEAHAWKS')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.five-every-division')
         </div>

        <!--light-red-light-blue TABLE COLOR-->
        @include('pages.sub-tables.BUFFALO-BILLS')

        <!--light-blue-orange-blue-green TABLE COLOR-->
        @include('pages.sub-tables.MIAMI-DOLPHINS')

        <!--dark-blue-light-red TABLE COLOR-->
        @include('pages.sub-tables.NEW-ENGLAND-PATRIOTS')

        <!--medium-green TABLE COLOR-->
        @include('pages.sub-tables.NEW-YORK-JETS')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.six-every-division')
         </div>

        <!--light-brown-light-purple TABLE COLOR-->
        @include('pages.sub-tables.BALTIMORE-RAVENS')

        <!--light-orange-with-dark-color TABLE COLOR-->
        @include('pages.sub-tables.CINCINNATI-BENGALS')

        <!--pure-orange-with-dark-color TABLE COLOR-->
        @include('pages.sub-tables.CLEVELAND-BROWNS')

        <!--pure-yellow-with-black-color TABLE COLOR-->
        @include('pages.sub-tables.PITTSBURGH-STEELERS')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.seven-every-division')
         </div>

        <!--pure-dark-purple-with-crimson-red TABLE COLOR-->
        @include('pages.sub-tables.HOUSTON-TEXANS')

        <!--pure-slight-blue-with-slight-grey TABLE COLOR-->
        @include('pages.sub-tables.INDIANAPOLIS-COLTS')

        <!--golden-with-blue-green-black TABLE COLOR-->
        @include('pages.sub-tables.JACKSONVILLE-JAGUARS')

        <!--crimson-dark-bluey TABLE COLOR-->
        @include('pages.sub-tables.TENNESSEE-TITANS')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.eight-every-division')
         </div>

        <!--crimson-orange-with-darky-blue TABLE COLOR-->
        @include('pages.sub-tables.DENVER-BRONCOS')

        <!--crimson-yellow-crimson-red TABLE COLOR-->
        @include('pages.sub-tables.KANSAS-CITY-CHIEFS')

        <!--blue-light-gray-with-darker TABLE COLOR-->
        @include('pages.sub-tables.LAS-VEGAS-RAIDERS')

        <!--yellow-orange-with-blueish TABLE COLOR-->
        @include('pages.sub-tables.LOS-ANGELES-CHARGERS')

        
        
    </div>

    <!--SPORTS DATA SCHEDULE TABLES-->
    @include('pages.sub-sportsdata-schedule.sportsdata-schedule')
</div>

@endsection