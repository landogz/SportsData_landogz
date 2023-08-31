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
                            <a href="{{url('home')}}">Home</a>
                        </li>
                        <li>
                            NFLTouchDown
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
        @include('pages.sub-tables.blue-tables')

        <!--RED BLUE TABLE COLOR-->
        @include('pages.sub-tables.red-blue-tables')

        
        <!--GREEN GREEN TABLE COLOR-->
        @include('pages.sub-tables.green-green-tables')

        <!--RED YELLOW TABLE COLOR-->
        @include('pages.sub-tables.red-yellow-tables')

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.two-every-division')
         </div>

        
        <!--orange-violet TABLE COLOR-->
        @include('pages.sub-tables.orange-violet-tables')
                   
        <!--sky-blue TABLE COLOR-->
        @include('pages.sub-tables.sky-blue-tables')

        <!--green-yellow TABLE COLOR-->
        @include('pages.sub-tables.green-yellow-tables')

        <!--purple-yellow TABLE COLOR-->
        @include('pages.sub-tables.purple-yellow-tables')

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.three-every-division')
         </div>

        <!--red-black TABLE COLOR-->
        @include('pages.sub-tables.red-black-tables')
        
        <!--sky-blue-black TABLE COLOR-->
        @include('pages.sub-tables.sky-blue-black-tables')

        <!--gold-black TABLE COLOR-->
        @include('pages.sub-tables.gold-black-tables')

        <!--red-brown TABLE COLOR-->
        @include('pages.sub-tables.red-brown-tables')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.four-every-division')
         </div>

        <!--light-gold-red TABLE COLOR-->
        @include('pages.sub-tables.light-gold-red-tables')

        <!--light-blue-yellow TABLE COLOR-->
        @include('pages.sub-tables.light-blue-yellow-tables')

        <!--dark-red-light-brown TABLE COLOR-->
        @include('pages.sub-tables.dark-red-light-brown-tables')

        <!--light-green-dark-blue TABLE COLOR-->
        @include('pages.sub-tables.light-green-dark-blue-tables')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.five-every-division')
         </div>

        <!--light-red-light-blue TABLE COLOR-->
        @include('pages.sub-tables.light-red-light-blue-tables')

        <!--light-blue-orange-blue-green TABLE COLOR-->
        @include('pages.sub-tables.light-blue-orange-blue-green-tables')

        <!--dark-blue-light-red TABLE COLOR-->
        @include('pages.sub-tables.dark-blue-light-red-tables')

        <!--medium-green TABLE COLOR-->
        @include('pages.sub-tables.medium-green-tables')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.six-every-division')
         </div>

        <!--light-brown-light-purple TABLE COLOR-->
        @include('pages.sub-tables.light-brown-light-purple-tables')

        <!--light-orange-with-dark-color TABLE COLOR-->
        @include('pages.sub-tables.light-orange-with-dark-color-tables')

        <!--pure-orange-with-dark-color TABLE COLOR-->
        @include('pages.sub-tables.pure-orange-with-dark-color-tables')

        <!--pure-yellow-with-black-color TABLE COLOR-->
        @include('pages.sub-tables.pure-yellow-with-black-color-tables')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.seven-every-division')
         </div>

        <!--pure-dark-purple-with-crimson-red TABLE COLOR-->
        @include('pages.sub-tables.pure-dark-purple-with-crimson-red-tables')

        <!--pure-slight-blue-with-slight-grey TABLE COLOR-->
        @include('pages.sub-tables.pure-slight-blue-with-slight-grey-tables')

        <!--golden-with-blue-green-black TABLE COLOR-->
        @include('pages.sub-tables.golden-with-blue-green-black-tables')

        <!--crimson-dark-bluey TABLE COLOR-->
        @include('pages.sub-tables.crimson-dark-bluey-tables')

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division.eight-every-division')
         </div>

        <!--crimson-orange-with-darky-blue TABLE COLOR-->
        @include('pages.sub-tables.crimson-orange-with-darky-blue-tables')

        <!--crimson-yellow-crimson-red TABLE COLOR-->
        @include('pages.sub-tables.crimson-yellow-crimson-red-tables')

        <!--blue-light-gray-with-darker TABLE COLOR-->
        @include('pages.sub-tables.blue-light-gray-with-darker-tables')

        <!--yellow-orange-with-blueish TABLE COLOR-->
        @include('pages.sub-tables.yellow-orange-with-blueish-tables')

        
        
    </div>

    <!--SPORTS DATA SCHEDULE TABLES-->
    @include('pages.sub-sportsdata-schedule.sportsdata-schedule')
</div>

@endsection