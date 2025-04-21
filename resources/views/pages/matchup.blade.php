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
                    <div class="row sport-content-title">
                                <div class="col-xl-2 col-lg-6 spor " style="text-align: left !important;">
                                   <div class="part-icon">
                             <img src="https://sportsdata.com/img/logos/nba.png" alt="NBA" height="50">
                          </div>
                                </div>
                                <div class="col-xl-7 col-lg-6 d-flex" style="align-items: center;justify-content: center;">
                                   
                                </div><div class="col-xl-3 col-lg-6 d-flex spor" id="spor" style="align-items: center;justify-content: end; ">
                                <span class="sport-content-conter" style="color: black !important;margin-left:-66px;font-size: 15px;">
                                   <a href="#">TODAY </a> &nbsp; | &nbsp;<a href="#">TOMORROW</a>
                                   </span>
                                </div>
                             </div>
                 </h4>
                 <div class="sports-data-division-wrapper" id="overtime">
                    <div class="sports-data-header">
                        <h2>NBA MATCHUPS</h2>
                    </div>
                </div>
            <div id="gamesListView"></div>
        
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
    <script type="module" src="{{ asset('js/matchup/controllers/matchupController.js') }}" defer></script>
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

 