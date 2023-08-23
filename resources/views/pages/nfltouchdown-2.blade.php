@extends('layouts.default')
@section('content')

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


<style>
    body{
    background-color: white !important;
    }
    .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
    /* background-color: #000000; */
    background-color: #ff6000;
    /* border: unset; */
    border-radius: 50%;
    /* padding: 0.7rem; */
}

.box-lightblue-top.aft h6 {
    font-weight: 500;
}

.box-lightblue-top h6 {
    font-size: 10px;
    text-align: center;
    color: #717171;
    font-weight: 800;
}

.box-lightblue-col-bottom h4.interactive_spot {
    text-align: center;
    color: #717171;
    font-weight: 500;
    padding: 0rem;
    margin: 0;
}

.border-line {
    border-top: 3px solid #577293;
    border-bottom: 3px solid #577293;
    padding: 0.5rem;
    margin: 2rem 0rem 1rem 0rem;
}

.box-lightblue-col-top h4.interactive {
    text-align: center;
    color: #717171;
    font-weight: 700;
}

.box-lightblue-top {
    border: 1px solid #A3B1C4;
    border-radius: 15px;
    padding: 2px;
    margin: 1rem 0rem 1rem 0rem;
}

.box-lightblue-small {
    border: 1px solid #A3B1C4;
    border-radius: 15px;
    padding: 2.2rem 0rem 2.2rem 0rem;
}

.box-lightblue-small h6 {
    font-size: 12px;
    color: #717171;
    font-weight: 700;
    text-align: center;
    padding: 1rem;
}

.box-lightblue-col-bottom h4.interactive {
    text-align: center;
    color: #717171;
    font-weight: 700;
    padding: 0.9rem;
}

.box-violet-top h4.sportsdata {
    color: #A72BBC;
    text-transform: uppercase;
}

.box-violet-top {
    border: 1px solid #574387;
    border-radius: 15px;
    padding: 1rem 0rem 0.5rem 0rem;
}

.box-violet-top p.sportsdata-subtitle {
    color: #CC9B76;
    font-size: 10px;
    text-transform: uppercase;
}

.custom-control-label::before {
    top: 0.4rem !important;
    left: -1.6rem !important;
    width: 2.3rem !important;
    height: 2rem !important;
    border: 4px solid #554186;
}
.custom-control-label::after {
    top: 0.3rem !important;
    left: -1.2rem !important;
    width: 1.5rem !important;
    height: 2rem !important;
}

.custom-control {
    margin-right: 0.5rem;
    padding-left: 2.7rem;
    padding-bottom: 3rem;
}

.custom-checkbox .custom-control-label::before {
    border-radius: 50% !important;
}

    .bulk-various-color-table-wrapper .img-fluid {
        max-width: 100%;
        height: 180px;
        object-fit: contain;
        width: 145px;
    }

    .bulk-various-color-table-wrapper th {
        text-align: start !important;
        padding-inline: .5rem !important;
    }

    .bulk-various-color-table-wrapper td {
        width: 0% !important;
    }

    .bulk-various-color-table-wrapper .border-blue-outline-header, .bulk-various-color-table-wrapper .border-red-outline-header, .bulk-various-color-table-wrapper .border-dark-light-green-outline-header, .bulk-various-color-table-wrapper .border-red-yellow-outline-header {
        text-align: center;
        font-size: 10px !important;
    }

    .bulk-various-color-table-wrapper table tbody tr td {
        text-align: start !important;
    }

    .bulk-various-color-table-wrapper table { 
        width: 100% !important;
    }

    .first-column {
        border-right: 2px solid black !important;
        padding: 8px;
    }


    .container-max-width-custom { 
        max-width: 1600px !important;
    }

    .sports-data-table-contents-wrapper { 
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-template-rows: auto;
        gap: 1rem;
    }

    .sports-data-header {
        background-image: url('{{ asset("img/helmets/backgroundWithLogo.png") }}');
        background-position: center;
        background-size: cover;
        padding: 3.5rem 0;
    }

    @media only screen and (min-width: 1200px) and (max-width: 1550px) {
        .sports-data-header {
            background-position: right;
        }
    }

    .sports-data-header h2 { 
        color: white;
        text-align: center;
        padding-top: 20px;
        font-size: 22px;
    }

    .sports-data-interactive-month { 
        display: flex;
        justify-content: center;
        border: 1px solid #A3B1C4;
        border-radius: 15px;
        padding: 2px;
        margin: 1rem 0;
        gap: 10rem;
    }

    .sports-data-interactive-month h6{
        font-size: 10px;
        text-align: center;
        color: #717171;
        font-weight: 800;
    }

    .table-of-contents-grid { 
        display: grid;
        grid-template-columns: 1fr 1fr;
        margin: 1rem 0;
        gap: 10px;
    }

    .welcome-to-the-all-sports-data { 
        display: flex;
        gap: 10px;
    }

    b.text-danger { 
        font-size: 24px;
        vertical-align: middle;
        color: #D2232A;
    }

    .table-of-contents-grid p { 
        font-size: 13px;
        font-weight: 600;
    }
    
    .welcome-to-the-all-sports-data p {
        margin-bottom: .5rem;
    }

    .table-contents-issue-bg { 
        background-color: #F8F5DD;
        padding: .6rem;
    }

    .table-contents-issue-bg h6{ 
        font-size: 15px;
        font-weight: 800;
    }

    .in-this-issue-below { 
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .in-this-issue-below-row { 
        display: flex;
        justify-content: space-between;
    }

    .in-this-issue-below-row h6 { 
        font-size: 11px;
        font-weight: 700;
    }

    .abbreviations-legend-flex { 
        display: flex;
        justify-content: space-between;
        padding: 1.3rem;
        border-bottom: 3px solid #577293;
        border-left: 3px solid #577293;
        border-right: 3px solid #577293;
    }

    .abbreviations-legend-inside-flex { 
        display: grid;
        grid-template-columns: 20px 1fr;
        gap: 8px;
    }
    .abbreviations-legend-inside-flex h6, .abbreviations-legend-inside-flex b {
        font-size: 10px;
    }

    .bulk-various-color-table-wrapper { 
        display: grid;
        grid-template-columns: repeat(4, auto);
        gap: 20px;
    }

    /********  Blue  **********/
    .border-blue-outline-header { 
        display: flex;
        justify-content: space-between;
        border: 1px solid #1B3A6A;
        border-radius: 15px;        
        padding: 0px 8px;
    }

    .border-blue-outline-header h6 { 
        font-size: 10px;
        color: #1B3A6A;
        font-weight: 800;
    }

    .border-blue-outline-header small { 
        font-size: 110% !important;
    }

    .blue-table th{ 
        font-size: 9px;
        white-space: nowrap;
    }

    .blue-table table { 
        margin-top: 0.25rem;
        border: 2px solid #000000;
    }

    .blue-table thead tr { 
        background-color: #d3dae4;
        border-bottom: 1px solid #1B3A6A;
    }

    .blue-table table tbody tr .first-column {
        padding: 3px;
        background-color: #d3dae4;
        color: #1B3A6A;
    }

    .blue-table table tbody tr {
        border-bottom: 1px solid #1B3A6A;
    }

    .blue-table table tbody tr td {
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        text-align: center;
    padding: 0px 8px !important;
    }

    .border-blue-solid-header { 
        background-color: #1B3A6A;
        border-radius: 10px;
        padding: 6px;
        color: white;
        margin-inline: auto;
    }

    .blue-solid-table h6{
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .tendencies-blue-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
    }

    .tendencies-blue-wrapper .outline-tendencies {
        background-color: #D3DAE4;
        border: 1px solid #1B3A6A;
        border-radius: 15px;
        padding: 0.1rem 0.5rem;
    }

    .tendencies-blue-wrapper .outline-tendencies h6 {
        font-size: 12px;
        text-transform: uppercase;
        color: #1B3A6A;
        font-weight: 800;
    }

    .tendecies-score-data-flex { 
        display: flex;
        justify-content: space-between;
    }

    .tendecies-score-data-flex h6 {
        font-size: 10px;
        font-weight: 800;
        color: #111705;
        margin-top: 4px; 
        white-space: nowrap;
    } 

    .tendecies-blue-wrapper-table-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
        margin: 0.5rem 0 1rem;
    }

    .tendecies-blue-wrapper-table-between div{
        padding-inline: 5px;
    }

    .tendecies-blue-wrapper-table-between-border { 
        border-right: 1px solid #000;
        /* padding-inline: .5rem; */
    }

    .tendecies-blue-wrapper-table-between-inside { 
        display: flex;
        gap: 10px;
    }

    .tendecies-blue-wrapper-table-between-inside h6 {
        font-size: 10px;
        font-weight: 800;
        text-align: left;
    }

    .border-blue-solid-header-between { 
        display: flex;
        justify-content: center;
        /* padding-inline: 20px; */
    }

    .border-blue-solid-header-between div{
        padding-inline: 5px;
    } 

    .border-blue-solid-header-between-white {
        border-right: 1px solid #fff;
        /* padding-right: 3rem; */
    } 

    .border-blue-solid-header-between-white-inside {
        display: flex;
        gap: 10px;
    }
    
    .border-blue-solid-header-between-white-inside h6 { 
        font-size: 10px;
        font-weight: 800;
        color: white;
    }

    @media only screen and (max-width: 1439px) { 
        .bulk-various-color-table-wrapper { 
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
    }

    @media only screen and (max-width: 767px) { 
        .sports-data-table-contents-wrapper { 
            display: unset !important;
        }

        .border-line, .border-line2-wide, .border-line1, .border-line1-bottom, .border-line2-wide-bottom, .border-line2-narrow {
            display: none;
        }

        .col-md-4 .checkbox-borderr {
            display: none;
        }

        .bulk-various-color-table-wrapper table tr .first-column {
            color: white !important;
        }

        .bulk-various-color-table-wrapper .blue-table table tr .first-column {
            color: #000 !important;
        }

        .sports-data-interactive-month { 
            gap: 0rem;
        }

        .table-of-contents-grid { 
            display: unset;
        }

        .bulk-various-color-table-wrapper { 
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 10px;
        }

        .blue-table {
            grid-area: 2;
        }

        .red-table {
            grid-area: 4;
        }

        .dark-light-green-table {
            grid-area: 6;
        }

        .red-yellow-table {
            grid-area: 8;
        }

        .orange-violet-table{
            grid-area: 10;
        }

        .sky-blue-table {
            grid-area: 12;
        }

        .green-yellow-table {
            grid-area: 14;
        }

        .purple-yellow-table {
            grid-area: 16;
        }

        .red-black-table {
            grid-area: 18;
        }

        .sky-blue-black-table {
            grid-area: 20;
        }

        .gold-black-table {
            grid-area: 22;
        }

        .red-brown-table {
            grid-area: 24;
        }

        .light-gold-red-table {
            grid-area: 26;
        }

        .light-blue-yellow-table {
            grid-area: 28;
        }

        .dark-red-light-brown-table {
            grid-area: 30;
        }

        .light-green-dark-blue-table {
            grid-area: 32;
        }

        .light-red-light-blue-table {
            grid-area: 34;
        }

        .light-blue-orange-blue-green-table {
            grid-area: 36;
        }

        .dark-blue-light-red-table {
            grid-area: 38;
        }

        .medium-green-table {
            grid-area: 40;
        }

        .light-brown-light-purple-table {
            grid-area: 42;
        }

        .light-orange-with-dark-color-table {
            grid-area: 44;
        }

        .pure-orange-with-dark-color-table {
            grid-area: 46;
        }

        .pure-yellow-with-black-color-table {
            grid-area: 48;
        }

        .pure-dark-purple-with-crimson-red-table {
            grid-area: 50;
        }

        .pure-slight-blue-with-slight-grey-table {
            grid-area: 52;
        }

        .golden-with-blue-green-black-table {
            grid-area: 54;
        }

        .crimson-dark-bluey-table {
            grid-area: 56;
        }

        .crimson-orange-with-darky-blue-table {
            grid-area: 58;
        }

        .crimson-yellow-crimson-red-table {
            grid-area: 60;
        }

        .sportsdata, .sportsdata-subtitle {
            text-align: center;
        }
    }
</style>

<div class="container container-max-width-custom">
    <div class="sports-data-table-contents-wrapper">

        <div class="sports-data-division-wrapper">
            <div class="sports-data-header">
                <h2>SportsData NFL Divisions</h2>
            </div>
            <div class="box-lightblue-top">
                <div class="row">
                  <div class="col-md-6">
                    <h6 class="text-start ms-2">VOLUME 3 • SPORTSDATA INTERACTIVE</h6>
                  </div>
                  <div class="col-md-6">
                    <h6 class="text-end me-2">SEPTEMBER 2023</h6>
                  </div>
                </div>
              </div>
  
              <div class="row">
                <div class="col-md-5">
                    <div class="box-violet-top">
                        <div class="row">
                          <div class="col-md-3">
                            <img src="{{ asset('img/helmets/sportsdata.png') }}" class="d-block mx-auto" alt="Image">
                          </div> 
                          <div class="col-md-9">
                              <h4 class="sportsdata"><i>Sportsdata</i></h4>
                              <p class="sportsdata-subtitle">Sports Investing Thru Science</p>
                          </div>
                        </div>
                    </div>
  
                    <div class="row">
                      <div class="col-10 col-sm-10 col-md-8">
                          <div class="box-hr-line mt-2">
                            <div class="box-lightblue-small mt-2">
                              <ul class="list-unstyled">
                                <li><h6>REVENGE DATA</h6></li>
                                <li><h6>DIVISION DATA</h6></li>
                              </ul>
                            </div>
                          </div>
                      </div>
                      <div class="col-2 col-sm-2 col-md-4">
                          <div class="border-line2-narrow"></div>
                          <div class="mt-2 mb-2">
                            <div class="mt-2 mb-2">
                                <div class="row">
                                  <div class="col-md-8">
                                      <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="checkCircle1">
                                        <label class="custom-control-label" for="checkCircle1"></label>
                                      </div>
                                  </div>
                                  <div class="col-md-4 checkbox-borderr"></div>
                                </div>
                            </div>
                          </div>
                          <div class="border-line2-wide"></div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-10 col-sm-10 col-md-8">
                          <div class="box-lightblue-small mt-3">
                              <ul class="list-unstyled">
                                <li><h6>SEASON SCHEDULES</h6></li>
                                <li><h6>ATS WEEKLY RESULTS</h6></li>
                              </ul>
                          </div>
                      </div>
                      <div class="col-2 col-sm-2 col-md-4">
                          <div class="border-line1"></div>
                          <div class="mt-2 mb-2">
                              <div class="row">
                                <div class="col-md-8">
                                    <div class="custom-control custom-checkbox">
                                      <input type="checkbox" class="custom-control-input" id="checkCircle2" checked="">
                                      <label class="custom-control-label" for="checkCircle2"></label>
                                    </div>
                                </div>
                                <div class="col-md-4 checkbox-borderr"></div>
                              </div>
                          </div>
                          <div class="border-line2-wide"></div>
                          <div class="border-line1"></div>
                      </div>
                    </div>
  
                    <div class="row">
                      <div class="col-10 col-sm-10 col-md-8">
                          <div class="box-lightblue-small mt-4">
                            <ul class="list-unstyled">
                              <li><h6>EMERGING TRENDS</h6></li>
                              <li><h6>YTD ATS SPOTLIGHT</h6></li>
                            </ul>
                          </div>
                      </div>
                      <div class="col-2 col-sm-2 col-md-4">
                          <div class="border-line2-wide"></div>
                          <div class="border-line1-bottom"></div>
  
                          <div class="mt-2 mb-2">
                              <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="checkCircle3">
                                <label class="custom-control-label" for="checkCircle3"></label>
                              </div>
                          </div>
  
                          <div class="border-line2-wide-bottom"></div>
                          <div class="border-line1-bottom"></div>
                      </div>
                    </div>
                </div>
                <div class="col-md-7 my-5">
                    <div class="box-lightblue-col-top">
                      <ul class="list-unstyled mb-4">
                        <li><h4 class="interactive">2023 SPORTSDATA</h4></li>
                        <!-- <li><h4 class="interactive">NFL INTERACTIVE</h4></li> -->
                      </ul>
                      <ul class="list-unstyled">
                        <li><h4 class="interactive">NFL</h4></li>
                        <li><h4 class="interactive">DIVISION</h4></li>
                        <li><h4 class="interactive">DATA</h4></li>
                      </ul>
                    </div>
  
                    <div class="border-line"></div>
                    <div class="border-line"></div>
  
                    <div class="box-lightblue-col-bottom bottom">
                      <ul class="list-unstyled">
                        <li><h4 class="interactive">QUARTERLY TENDENCIES</h4></li>
                        <li><h4 class="interactive">SERIES HEAD TO HEAD</h4></li>
                        <li><h4 class="interactive">TRENDING THIS WEEK</h4></li>
                        <li><h4 class="interactive">8 DIVISION VIEWS</h4></li>
                      </ul>
                    </div>
                </div>
              </div>
  
              <div class="border-line"></div>
        </div>
        
        <div class="table-contents-wrapper">
            <div class="sports-data-header">
                <h2>Table of Contents</h2>
            </div>
            <div class="table-of-contents-grid">

                <div>
                    <div class="welcome-to-the-all-sports-data">
                        <b class="text-danger">W</b>
                        <p>
                            elcome to the all-new SportsData NFL Interactive for the 2023 football season.
                        </p>
                    </div>
                    <p>
                        Between the pages you’ll find unique NFL information carefully designed to help you reach the winner’s circle each week<br>
                        <br>
                        Inside come discover team tendencies for overall and division foes spanning back to the 2019 seasons for each respectively<br>
                        <br>
                        Discover the Quarterly Trends report isolating each teams strengths and pitfalls during the stretch run of the season!<br>
                        <br>
                        The Coaches Corner reveals the prowess of the coaching influence with their clubs during their tenure roaming the sidelines.<br>
                        <br>
                        Best of all .... Thanks for joining SportsData adding the 2023 NFL Interactive this season ... May The Ball Bounce Our Way!
                    </p>
                </div>

                <div class="table-contents-issue-bg">
                    <h6 style="margin-bottom:20px;">Table of Contents</h6>

                    <div class="in-this-issue-below">
                        {{-- <div class="in-this-issue-below-row">
                            <h6>Table of Contents / Abbreviations Legend</h6>
                        </div> --}}
                        <div class="in-this-issue-below-row">
                            <h6>NFC East: Dallas | NY Giants | Philadelphia | Washington</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>NFC North: Chicago | Detroit | Green Bay | Minnesota</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>NFC South: Atlanta | Carolina | New Orleans | Tampa Bay</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>NFL West: Arizona | La Rams | San Francisco | Seattle</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>AFC East: Buffalo | Miami | New England | NY Jets</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>AFC North: Baltimore | Cincinnati | Cleveland | Pittsburgh</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>AFC South: Houston | Indianapolis | Jacksonville | Tennessee</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>AFC West: Denver | Kansas City | La Chargers | Las Vegas</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>NFL Weekly Schedule • Last Meeting Data • Revenge</h6>
                        </div>
                        <div class="in-this-issue-below-row">
                            <h6>NFL Overtime Chart</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="abbreviations-legend-wrapper">
                <div class="sports-data-header">
                    <h2>Abbreviations Legend</h2>
                </div>

                <div class="abbreviations-legend-flex">
                    <div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">A:</b>
                            <h6>Away</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">ATS:</b>
                            <h6>Against The Spread</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">BB:</b>
                            <h6>Back to Back</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">CON:</b>
                            <h6>Conference</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DOG:</b>
                            <h6>Underdog</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DD:</b>
                            <h6>Double Digit</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DIV:</b>
                            <h6>Division</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">FAV:</b>
                            <h6>Favorite</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">FOE:</b>
                            <h6>Opponent</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">H:</b>
                            <h6>Home</h6>
                        </div>
                    </div>

                    <div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">A:</b>
                            <h6>Away</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">ATS:</b>
                            <h6>Against The Spread</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">BB:</b>
                            <h6>Back to Back</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">CON:</b>
                            <h6>Conference</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DOG:</b>
                            <h6>Underdog</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DD:</b>
                            <h6>Double Digit</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DIV:</b>
                            <h6>Division</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">FAV:</b>
                            <h6>Favorite</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">FOE:</b>
                            <h6>Opponent</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">H:</b>
                            <h6>Home</h6>
                        </div>
                    </div>

                    <div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">A:</b>
                            <h6>Away</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">ATS:</b>
                            <h6>Against The Spread</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">BB:</b>
                            <h6>Back to Back</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">CON:</b>
                            <h6>Conference</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DOG:</b>
                            <h6>Underdog</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DD:</b>
                            <h6>Double Digit</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">DIV:</b>
                            <h6>Division</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">FAV:</b>
                            <h6>Favorite</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">FOE:</b>
                            <h6>Opponent</h6>
                        </div>
                        <div class="abbreviations-legend-inside-flex">
                            <b class="text-danger">H:</b>
                            <h6>Home</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bulk-various-color-table-wrapper">

        <!--BLUE TABLE OUTLINE COLOR-->
        <div class="blue-table">
            <div class="border-blue-outline-header">
                <div>
                    <h6>RUSH: 131</h6>
                    <h6>OYPR: 4.3</h6>
                    <h6>PASS: 223</h6>
                </div>
    
                <div>
                    <h6>DALLAS COWBOYS • NFC EAST</h6>
                    <small>2022 • 12-5 | 2nd • 2023 Win Total: 9.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 124</h6>
                    <h6>DYPR: 4.4</h6>
                    <h6>PASS: 207</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA LINE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@ NY Giants •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>9/10</td>
                        <td colspan="2">ATS SERIES</td>
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@ NY Giants •</td>
                        <td>9/10</td>
                        <td colspan="2">3-1 L4</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY JETS</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Arizona</td>
                        <td>9/24</td>
                        <td colspan="2">1-3 L4</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ENGLAND</td>
                        <td>10/1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@San Francisco</td>
                        <td>10/8</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Chargers M</td>
                        <td>10/16</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-1 Ou Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/22</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-5 oU Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Philadelphia</td>
                        <td>11/5</td>
                        <td colspan="2">4-1 L5</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS •</td>
                        <td>11/2</td>
                        <td colspan="2">^3-1 L4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Carolina</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 ATS Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">WASHINGTON•T</td>
                        <td>11/23</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">4-1 Ou Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">SEATTLE T</td>
                        <td>11/30</td>
                        <td colspan="2">0-4 L4</td>
                        
                        <td colspan="2">6-2 SU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA •</td>
                        <td>12/10</td>
                        <td colspan="2">^4-1 L5 / 7-3 H</td>
                        
                        <td colspan="2">5-1 SU Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Buffalo</td>
                        <td>12/17</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami</td>
                        <td>12/24</td>
                    </tr>
                    <tr>
                        <td class="first-column">DETROIT S</td>
                        <td>12/30</td>
                        <td colspan="2">3-1 L4</td>
                    </tr>
                    <tr>
                        <td class="first-column">Washington •</td>
                        <td>1/7</td>
                        <td colspan="2">^3-1 L4</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### BLUE TABLE SOLID COLOR-->
        <div class="blue-solid-table">
            <div class="border-blue-solid-header">
                <h6>COWBOYS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                
            </div>

            <div class="tendencies-blue-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/helmet-grey.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>COWBOYS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>8-1 vs division</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-1 Ou vs foe Won < 8 Games</h6>
                        <h6>( 0-0 )</h6>
                    </div>                   

                    <div class="tendecies-score-data-flex">
                        <h6>9-2 vs foe off Su loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-8 oU off DD ATS loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-blue-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>COWBOYS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-blue-wrapper-table-between">
                <div class="tendecies-blue-wrapper-table-between-border">
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>19-14</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>14-13</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>5-1</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>15-10</h6>
                    </div>
                </div>
                <div class="tendecies-blue-wrapper-table-between-border">
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>19-16</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>12-9</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>7-6</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>14-12</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>11-9</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>7-3</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>10-11</h6>
                    </div>
                    <div class="tendecies-blue-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>8-4</h6>
                    </div>
                </div>
            </div>

            <div class="border-blue-solid-header">
                <h6>COWBOYS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-blue-solid-header-between mt-2">
                    <div class="border-blue-solid-header-between-white">
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>8-3</h6>
                        </div>
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>1-0</h6>
                        </div>
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>3-1</h6>
                        </div>
                    </div>
                    <div class="border-blue-solid-header-between-white">
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>5-3</h6>
                        </div>
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>1-2</h6>
                        </div>
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>1-1</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>16-7</h6>
                        </div>
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>6-2</h6>
                        </div>
                        <div class="border-blue-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>15-7</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <!--##########################################################################################-->
        <style>
            .border-red-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #B21E3D;
                border-radius: 15px;
                padding: 2px;
    padding: 0px 8px !important;
            }

            .border-red-outline-header h6 { 
                font-size: 10px;
                color: #B21E3D;
                font-weight: 800;
            }

            .border-red-outline-header small { 
                font-size: 110% !important;
            }

            .red-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .red-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .red-table thead tr { 
                background-color: #d3dae4;
                border-bottom: 1px solid #AFBFCE;
            }

            .red-table table tbody tr .first-column {
                padding: 3px;
                background-color: #B21E3D;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .red-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .red-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-red-solid-header { 
                background-color: #B21E3D;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .red-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-red-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-red-wrapper .outline-tendencies {
                background-color: #D3DAE4;
                border: 1px solid #B21E3D;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-red-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #B21E3D;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-red-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-red-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-red-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-red-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-red-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-red-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-red-solid-header-between div{ 
                padding-inline: 5px;
            }

            .border-red-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-red-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-red-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--RED BLUE TABLE OUTLINE COLOR-->
        <div class="red-table">
            <div class="border-red-outline-header">
                <div>
                    <h6>RUSH: 146</h6>
                    <h6>OYPR: 4.9</h6>
                    <h6>PASS: 187</h6>
                </div>
    
                <div>
                    <h6>NY GIANTS • NFC EAST</h6>
                    <small>2022 • 9-7 | 3rd • 2023 Win Total: 8.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 446</h6>
                    <h6>DYPR: 5.3</h6>
                    <h6>PASS: 213</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA LINE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">DALLAS •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>

                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">DALLAS</td>
                        <td>9/10</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">1-5 ATS Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Arizona</td>
                        <td>9/12</td>
                        <td colspan="2">0-4 L4</td>
                        
                        <td colspan="2">1-8 oU Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@San Francisco T</td>
                        <td>9/21</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 L5</td>
                    </tr>
                    <tr>
                        <td class="first-column">SEATTLE M</td>
                        <td>10/2</td>
                        <td colspan="2">1-4 L5</td>
                        
                        <td colspan="2">4-0 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami</td>
                        <td>10/8</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Buffalo</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">WASHINGTON •</td>
                        <td>10/22</td>
                        <td colspan="2">4-1 L5</td>
                        
                        <td colspan="2">0-7 oU Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY JETS</td>
                        <td>10/29</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Las Vegas</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 ATS Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Dallas •</td>
                        <td>11/12</td>
                        <td colspan="2">^1-3 L4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Washington •</td>
                        <td>11/19</td>
                        <td colspan="2">^4-1 L5 /8-2 A</td>
                        
                        <td colspan="2">1-7 oU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ENGLAND</td>
                        <td>11/26</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>12/3</td>
                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY M</td>
                        <td>12/12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New Orleans</td>
                        <td>12/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 oU Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Philadelphia • M</td>
                        <td>12/24</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2">4-1 Ou Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS</td>
                        <td>12/31</td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA •</td>
                        <td>1/7</td>
                        <td colspan="2">^1-3 L4</td>
                        
                        <td colspan="2">0-2 oU Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### RED BLUE TABLE SOLID COLOR-->
        <div class="red-solid-table">
            <div class="border-blue-solid-header">
                <h6>NY GIANTS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-6 • AWAY: 6-1 • FAVS: 2-2 • DOGS: 7-5</h6>
            </div>

            <div class="tendencies-red-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/NY GIANTS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>NY GIANTS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-2 dogs vs foe off ATS loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>14-5 A vs foe off dog role</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-8 oU home games</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-7 oU .500 > W-L</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-red-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>NY GIANTS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-red-wrapper-table-between">
                <div class="tendecies-red-wrapper-table-between-border">
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>14-19</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>5-5</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>9-14</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>9-15</h6>
                    </div>
                </div>
                <div class="tendecies-red-wrapper-table-between-border">
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>21-13</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>1-2</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>20-11</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>18-7</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>11-12</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>2-5</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>15-7</h6>
                    </div>
                    <div class="tendecies-red-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>5-5</h6>
                    </div>
                </div>
            </div>

            <div class="border-blue-solid-header">
                <h6>NY GIANTS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-red-solid-header-between mt-2">
                    <div class="border-red-solid-header-between-white">
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>1-2</h6>
                        </div>
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>3-6</h6>
                        </div>
                    </div>
                    <div class="border-red-solid-header-between-white">
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>1-0</h6>
                        </div>
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>8-4</h6>
                        </div>
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>5-2</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>14-10</h6>
                        </div>
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-4</h6>
                        </div>
                        <div class="border-red-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>9-12</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!--##########################################################################################-->
        <style>
            .border-dark-light-green-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #2B6B6B;
                border-radius: 15px;
                padding: 0px 8px;
            }

            .border-dark-light-green-outline-header h6 { 
                font-size: 10px;
                color: #2B6B6B;
                font-weight: 800;
            }

            .border-dark-light-green-outline-header small { 
                font-size: 110% !important;
            }

            .dark-light-green-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .dark-light-green-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .dark-light-green-table thead tr { 
                background-color: #d3dae4;
                border-bottom: 1px solid #AFBFCE;
            }

            .dark-light-green-table table tbody tr .first-column {
                padding: 3px;
                background-color: #2B6B6B;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .dark-light-green-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .dark-light-green-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-dark-light-green-solid-header { 
                background-color: #2B6B6B;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .dark-light-green-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-dark-light-green-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-dark-light-green-wrapper .outline-tendencies {
                background-color: #D3DAE4;
                border: 1px solid #2B6B6B;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-dark-light-green-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #2B6B6B;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-dark-light-green-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-dark-light-green-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-dark-light-green-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-dark-light-green-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-dark-light-green-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-dark-light-green-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-dark-light-green-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-dark-light-green-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-dark-light-green-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-dark-light-green-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="dark-light-green-table">
            <div class="border-dark-light-green-outline-header">
                <div>
                    <h6>RUSH: 152</h6>
                    <h6>OYPR: 4.6</h6>
                    <h6>PASS: 233</h6>
                </div>
    
                <div>
                    <h6>PHILADELPHIA EAGLES • NFC EAST</h6>
                    <small>2022 • 1st | 14-3 • 2023 Win Total: 10.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 121</h6>
                    <h6>DYPR: 4.7</h6>
                    <h6>PASS: 171</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA LINE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@NEW ENGLAND</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@NEW ENGLAND</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA T</td>
                        <td>9/14</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-5 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tampa Bay M</td>
                        <td>9/25</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2">1-5 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">WASHINGTON •</td>
                        <td>10/8</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">6-1 Ou Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Rams</td>
                        <td>10/8</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">1-5 oU Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Jets</td>
                        <td>10/15</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2">9-1 ATS Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">MIAMI</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@ WASHINGTON •</td>
                        <td>10/29</td>
                        <td colspan="2">^1-3-2 L6</td>
                        
                        <td colspan="2">5-1 ATS Game 8</td>

                    </tr>
                    <tr>
                        <td class="first-column">DALLAS •</td>
                        <td>11/5</td>
                        <td colspan="2">1-4 L5</td>
                        
                        <td colspan="2">1-4 ATS Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Kansas City M</td>
                        <td>11/20</td>
                        <td colspan="2">0-4 L4</td>
                        
                        <td colspan="2">2-14 oU Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">BUFFALO</td>
                        <td>11/26</td>
                    </tr>
                    <tr>
                        <td class="first-column">SAN FRANCISCO</td>
                        <td>12/3</td>
                        <td colspan="2">3-1 L4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@DALLAS •</td>
                        <td>12/10</td>
                        <td colspan="2">^1-4 L5 /3-7 A</td>
                        
                        <td colspan="2">6-1 Ou Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Seattle</td>
                        <td>12/17</td>
                        <td colspan="2">1-5 L6</td>
                        
                        <td colspan="2">12-1Ou Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS • M</td>
                        <td>12/25</td>
                        <td colspan="2">13-1 L4</td>
                        
                        <td colspan="2">8-2 Ou Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA</td>
                        <td>12/25</td>
                        <td colspan="2">1-5 L6</td>
                        
                        <td colspan="2">1-6 oU Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA •</td>
                        <td>1/7</td>
                        <td colspan="2">^3-1 L4</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="dark-light-green-solid-table">
            <div class="border-dark-light-green-solid-header">
                <h6>EAGLES Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 2-6 • AWAY: 4-4 • FAVS: 3-7 • DOGS: 3-3</h6>
            </div>

            <div class="tendencies-dark-light-green-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/PHILADELPHIA EAGLES.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>EAGLES Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-6 off away vs < .500</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-8 off Su non-div loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-21 favs ( 2-10 away )</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>11-3 Ou vs non-div off home</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-dark-light-green-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>EAGLES ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-dark-light-green-wrapper-table-between">
                <div class="tendecies-dark-light-green-wrapper-table-between-border">
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>19-16</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>13-6</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>5-6</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>13-13</h6>
                    </div>
                </div>
                <div class="tendecies-dark-light-green-wrapper-table-between-border">
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>12-22</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>6-12</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>6-10</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>9-16</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>12-10</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>6-5</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>8-14</h6>
                    </div>
                    <div class="tendecies-dark-light-green-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>3-6</h6>
                    </div>
                </div>
            </div>

            <div class="border-dark-light-green-solid-header">
                <h6>EAGLES DIVISION DATA SINCE 2019</h6>
                

                <div class="border-dark-light-green-solid-header-between mt-2">
                    <div class="border-dark-light-green-solid-header-between-white">
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>1-1</h6>
                        </div>
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>3-1</h6>
                        </div>
                    </div>
                    <div class="border-dark-light-green-solid-header-between-white">
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>0-3</h6>
                        </div>
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>0-3</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>9-13</h6>
                        </div>
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>46-3</h6>
                        </div>
                        <div class="border-dark-light-green-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>11-12</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <!--##########################################################################################-->
        <style>
            .border-red-yellow-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #913A3E;
                border-radius: 15px;
                padding: 0px 8px;
            }

            .border-red-yellow-outline-header h6 { 
                font-size: 10px;
                color: #913A3E;
                font-weight: 800;
            }

            .border-red-yellow-outline-header small { 
                font-size: 110% !important;
            }

            .red-yellow-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .red-yellow-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .red-yellow-table thead tr { 
                background-color: #913A3E;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .red-yellow-table table tbody tr .first-column {
                padding: 3px;
                background-color: #F5BC36;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .red-yellow-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .red-yellow-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-red-yellow-solid-header { 
                background-color: #913A3E;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .red-yellow-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-red-yellow-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-red-yellow-wrapper .outline-tendencies {
                background-color: #D3DAE4;
                border: 1px solid #F5BC36;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-red-yellow-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #913A3E;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-red-yellow-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-red-yellow-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-red-yellow-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-red-yellow-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-red-yellow-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-red-yellow-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-red-yellow-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-red-yellow-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-red-yellow-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-red-yellow-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="red-yellow-table">
            <div class="border-red-yellow-outline-header">
                <div>
                    <h6>RUSH: 121</h6>
                    <h6>OYPR: 4.0</h6>
                    <h6>PASS: 204</h6>
                </div>
    
                <div>
                    <h6>WASHINGTON COMMANDERS • NFC EAST</h6>
                    <small>2022 • 8-8 | 4th • 2023 Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 113</h6>
                    <h6>DYPR: 4.4</h6>
                    <h6>PASS: 191</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">ARIZONA</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 ATS Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Denver</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-5 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">BUFFALO</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Philadelphia •</td>
                        <td>10/1</td>
                        <td colspan="2">3-1-2 L6</td>
                        
                        <td colspan="2">1-4 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO T</td>
                        <td>10/8</td>
                        <td colspan="2">4-1 L5</td>
                        
                        <td colspan="2">0-4 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Atlanta</td>
                        <td>10/16</td>
                        <td colspan="2">4-1 L5 / 3-0 A</td>
                        
                        <td colspan="2">0-5 oU Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Giants •</td>
                        <td>10/22</td>
                        <td colspan="2">1-4 L5</td>
                        <td colspan="2">1-4 oU Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA •</td>
                        <td>10/29</td>
                        <td colspan="2">^3-1-2 L6</td>
                        
                        <td colspan="2">1-4 oU Game 8</td>

                    </tr>
                    <tr>
                        <td class="first-column">@New England</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 oU Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Seattle</td>
                        <td>11/12</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2">7-1 Ou Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS •</td>
                        <td>11/19</td>
                        <td colspan="2">^1-4 L5 /2-8 H</td>
                        
                        <td colspan="2">8-1 Ou Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Dallas • T</td>
                        <td>11/23</td>
                        <td colspan="2">-3 L4</td>
                        
                        <td colspan="2">4-0 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">MIAMI</td>
                        <td>11/30</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2">1-4 oU Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>12/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Rams</td>
                        <td>12/17</td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Jets</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-4 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">SAN FRANCISCO</td>
                        <td>12/30</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-5 ATS Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">DALLAS •</td>
                        <td>1/7</td>
                        <td colspan="2">^1-3L4</td>
                        <td colspan="2">0-2 ATS Game 17 </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="red-yellow-solid-table">
            <div class="border-red-yellow-solid-header">
                <h6>COMMANDERS  Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 2-6 • AWAY: 4-4 • FAVS: 3-7 • DOGS: 3-3</h6>
            </div>

            <div class="tendencies-red-yellow-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/helmet_red.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>COMMANDERS  Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-6 off away vs < .500</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-8 off Su non-div loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-21 favs ( 2-10 away )</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>11-3 Ou vs non-div off home</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-red-yellow-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>COMMANDERS  ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-red-yellow-wrapper-table-between">
                <div class="tendecies-red-yellow-wrapper-table-between-border">
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>19-16</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>13-6</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>5-6</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>13-13</h6>
                    </div>
                </div>
                <div class="tendecies-red-yellow-wrapper-table-between-border">
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>12-22</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>6-12</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>6-10</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>9-16</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>12-10</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>6-5</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>8-14</h6>
                    </div>
                    <div class="tendecies-red-yellow-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>3-6</h6>
                    </div>
                </div>
            </div>

            <div class="border-red-yellow-solid-header">
                <h6>COMMANDERS  DIVISION DATA SINCE 2019</h6>
                

                <div class="border-red-yellow-solid-header-between mt-2">
                    <div class="border-red-yellow-solid-header-between-white">
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>1-1</h6>
                        </div>
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>3-1</h6>
                        </div>
                    </div>
                    <div class="border-red-yellow-solid-header-between-white">
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>0-3</h6>
                        </div>
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>0-3</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>9-13</h6>
                        </div>
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>46-3</h6>
                        </div>
                        <div class="border-red-yellow-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>11-12</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                   
         <!--##########################################################################################-->
         <style>
            .border-orange-violet-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #E56823;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-orange-violet-outline-header h6 { 
                font-size: 10px;
                color: #26445f;
                font-weight: 800;
            }

            .border-orange-violet-outline-header small { 
                font-size: 80% !important;
            }

            .orange-violet-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .orange-violet-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .orange-violet-table thead tr { 
                background-color: #26445f;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .orange-violet-table table tbody tr .first-column {
                padding: 3px;
                background-color: #E56823;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .orange-violet-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .orange-violet-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-orange-violet-solid-header { 
                background-color: #26445f;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .orange-violet-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-orange-violet-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-orange-violet-wrapper .outline-tendencies {
                background-color: #26445f;
                border: 1px solid #E56823;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-orange-violet-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: white;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-orange-violet-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-orange-violet-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-orange-violet-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-orange-violet-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-orange-violet-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-orange-violet-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-orange-violet-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-orange-violet-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-orange-violet-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-orange-violet-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="orange-violet-table">
            <div class="border-orange-violet-outline-header">
                <div>
                    <h6>RUSH: 121</h6>
                    <h6>OYPR: 4.0</h6>
                    <h6>PASS: 204</h6>
                </div>
    
                <div>
                    <h6>Chicago Bears • NFC North</h6>
                    <small>2022 • 8-8 | 4th • 2023 Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 113</h6>
                    <h6>DYPR: 4.4</h6>
                    <h6>PASS: 191</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">GREEN BAY •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY •</td>
                        <td>9/10</td>
                        <td colspan="2">0-8 L8/ 2-8 H</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tampa Bay</td>
                        <td>9/17</td>
                        <td colspan="2">1-3 L4A</td>
                        <td colspan="2">2-7 SU Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Kansas City</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-6 oU Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">DENVER</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Washington T</td>
                        <td>10/5</td>
                        <td colspan="2">1-4 L5</td>
                        
                        <td colspan="2">0-4 oU Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA •</td>
                        <td>10/15</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LAS VEGAS</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 ATS Game 6</td>

                    </tr>
                    <tr>
                        <td class="first-column">@LA Chargers</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-8 oU Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New Orleans</td>
                        <td>11/5</td>
                        <td colspan="2">1-5 L6</td>
                        
                        <td colspan="2">4-1 Ou Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA T</td>
                        <td>11/9</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 ATS Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Detroit •</td>
                        <td>11/19</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2">0-4 ATS Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Minnesota • M</td>
                        <td>11/27</td>
                        <td colspan="2">^1-3 L4</td>
                        <td colspan="2">0-4 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-15 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">DETROIT •</td>
                        <td>12/10</td>
                        <td colspan="2">^0-3 L3</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Cleveland S</td>
                        <td>12/16</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-5 oU Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA</td>
                        <td>12/24</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA</td>
                        <td>12/31</td>
                        <td colspan="2">31 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Green Bay •</td>
                        <td>1/7</td>
                        <td colspan="2">^0-8L8 / 3-7 A</td>
                        <td colspan="2">2-0 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="orange-violet-solid-table">
            <div class="border-orange-violet-solid-header">
                <h6>BEARS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 4-3 • AWAY: 3-5 • FAVS: 3-3 • DOGS: 3-5</h6>
            </div>

            <div class="tendencies-orange-violet-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/CHICAGO BEARS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>BEARS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-0 home off DD loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-2 home vs NFC foes</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-7 A vs foe off $ATS loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-11 oU home games</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-orange-violet-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>BEARS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-orange-violet-wrapper-table-between">
                <div class="tendecies-orange-violet-wrapper-table-between-border">
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>12-20</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>4-8</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>7-12</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>9-15</h6>
                    </div>
                </div>
                <div class="tendecies-orange-violet-wrapper-table-between-border">
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>11-22</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>2-4</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>9-18</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>7-18</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>8-15</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>3-3</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>7-18</h6>
                    </div>
                    <div class="tendecies-orange-violet-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>3-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-orange-violet-solid-header">
                <h6>BEARS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-orange-violet-solid-header-between mt-2">
                    <div class="border-orange-violet-solid-header-between-white">
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>2-4</h6>
                        </div>
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>0-5</h6>
                        </div>
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>1-4</h6>
                        </div>
                    </div>
                    <div class="border-orange-violet-solid-header-between-white">
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-3</h6>
                        </div>
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>3-6</h6>
                        </div>
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>2-6</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>8-14</h6>
                        </div>
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>0-4</h6>
                        </div>
                        <div class="border-orange-violet-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>6-14</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--##########################################################################################-->
        <style>
            .border-sky-blue-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #075C90;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-sky-blue-outline-header h6 { 
                font-size: 10px;
                color: #075C90;
                font-weight: 800;
            }

            .border-sky-blue-outline-header small { 
                font-size: 80% !important;
            }

            .sky-blue-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .sky-blue-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .sky-blue-table thead tr { 
                background-color: #D3DAE4;
                border-bottom: 1px solid #AFBFCE;
                color: #075C90;
            }

            .sky-blue-table table tbody tr .first-column {
                padding: 3px;
                background-color: #075C90;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .sky-blue-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .sky-blue-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-sky-blue-solid-header { 
                background-color: #075C90;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .sky-blue-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-sky-blue-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-sky-blue-wrapper .outline-tendencies {
                background-color: #D3DAE4;
                border: 1px solid #075C90;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-sky-blue-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #075C90;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-sky-blue-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-sky-blue-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-sky-blue-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-sky-blue-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-sky-blue-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-sky-blue-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-sky-blue-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-sky-blue-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-sky-blue-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-sky-blue-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="sky-blue-table">
            <div class="border-sky-blue-outline-header">
                <div>
                    <h6>RUSH: 128</h6>
                    <h6>OYPR: 4.5</h6>
                    <h6>PASS: 252</h6>
                </div>
    
                <div>
                    <h6>DETROIT LIONS • NFC NORTH</h6>
                    <small>2022 • 9-8 | 2nd • 2023 Win Total: 9</small>
                </div>
    
                <div>
                    <h6>RUSH: 147</h6>
                    <h6>DYPR: 5.2</h6>
                    <h6>PASS: 246</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Kansas City T</td>
                        <td>9/7</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Kansas City T</td>
                        <td>9/7</td>
                        <td colspan="2"></td>
                        <td colspan="2">12-0 Ou Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">SEATTLE</td>
                        <td>9/7</td>
                        <td colspan="2">0-4 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">ATLANTA</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-0 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Green Bay • T</td>
                        <td>9/28</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA</td>
                        <td>10/8</td>
                        <td colspan="2">1-4 L5</td>
                        
                        <td colspan="2">0-4 oU Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tampa Bay</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@tBaltimore</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-5 ATS Game 7</td>

                    </tr>
                    <tr>
                        <td class="first-column">LAS VEGAS M</td>
                        <td>10/30</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Chargers</td>
                        <td>11/2</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO •</td>
                        <td>11/19</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY • T</td>
                        <td>11/23</td>
                        <td colspan="2">^3-0 L3 / 8-2 H</td>
                        <td colspan="2">1-4 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New Orleans</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">9-2 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Chicago •</td>
                        <td>12/10</td>
                        <td colspan="2">^3-0 L3</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">DENVER S</td>
                        <td>12/16</td>
                        <td colspan="2">5-0 L5</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Minnesota •</td>
                        <td>12/24</td>
                        <td colspan="2">5-0 L5</td>
                        <td colspan="2">1-6 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">Dallas S</td>
                        <td>12/30</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">5-1 ATS Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA •</td>
                        <td>1/7</td>
                        <td colspan="2">^5-0 L5</td>
                        <td colspan="2">2-0 ATS Game 17                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="sky-blue-solid-table">
            <div class="border-sky-blue-solid-header">
                <h6>LIONS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 6-3 • AWAY: 3-4 • FAVS: 0-3 • DOGS: 8-4</h6>
            </div>

            <div class="tendencies-sky-blue-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/DETROIT LIONS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>LIONS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-1 vs -500 ( 0-4 vs 500+ )</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-1 vs foe off Win</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-0 Ou Game 1 vs AFC</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>10-2 Ou off non-div</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-sky-blue-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>LIONS ATS RESULTS VS ALL FOES SINCE 2019                    </h6>
                </div>
            </div>

            <div class="tendecies-sky-blue-wrapper-table-between">
                <div class="tendecies-sky-blue-wrapper-table-between-border">
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>20-13</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>4-3</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>15-10</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>15-9</h6>
                    </div>
                </div>
                <div class="tendecies-sky-blue-wrapper-table-between-border">
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>16-17</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>1-3</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>15-13</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>12-12</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>12-11</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>6-1</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>11-12</h6>
                    </div>
                    <div class="tendecies-sky-blue-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>5-4</h6>
                    </div>
                </div>
            </div>

            <div class="border-sky-blue-solid-header">
                <h6>LIONS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-sky-blue-solid-header-between mt-2">
                    <div class="border-sky-blue-solid-header-between-white">
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>2-1</h6>
                        </div>
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>8-1</h6>
                        </div>
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>8-2</h6>
                        </div>
                    </div>
                    <div class="border-sky-blue-solid-header-between-white">
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-0</h6>
                        </div>
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>6-6</h6>
                        </div>
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-5</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>12-11</h6>
                        </div>
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>5-3</h6>
                        </div>
                        <div class="border-sky-blue-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>10-10</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-green-yellow-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #FFECBC;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-green-yellow-outline-header h6 { 
                font-size: 10px;
                color: #005F40;
                font-weight: 800;
            }

            .border-green-yellow-outline-header small { 
                font-size: 80% !important;
            }

            .green-yellow-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .green-yellow-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .green-yellow-table thead tr { 
                background-color: #FFECBC;
                border-bottom: 1px solid #AFBFCE;
                color: #005F40;
            }

            .green-yellow-table table tbody tr .first-column {
                padding: 3px;
                background-color: #005F40;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .green-yellow-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .green-yellow-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-green-yellow-solid-header { 
                background-color: #005F40;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .green-yellow-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-green-yellow-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-green-yellow-wrapper .outline-tendencies {
                background-color: #D3DAE4;
                border: 2px solid #FFECBC;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-green-yellow-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #005F40;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-green-yellow-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-green-yellow-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-green-yellow-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-green-yellow-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-green-yellow-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-green-yellow-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-green-yellow-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-green-yellow-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-green-yellow-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-green-yellow-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="green-yellow-table">
            <div class="border-green-yellow-outline-header">
                <div>
                    <h6>RUSH: 124</h6>
                    <h6>OYPR: 4.6</h6>
                    <h6>PASS: 214</h6>
                </div>
    
                <div>
                    <h6>GREEN BAY PACKERS • NFC NORTH</h6>
                    <small>2022 • 8-9 | 3rd • 2023 Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 140</h6>
                    <h6>DYPR: 5.0</h6>
                    <h6>PASS: 197</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Chicago •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Chicago •</td>
                        <td>9/10</td>
                        <td colspan="2">8-0 L8 / 8-2 A</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Atlanta</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-0 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS</td>
                        <td>9/24</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">4-0 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">DETROIT • T</td>
                        <td>9/28</td>
                        <td colspan="2">0-3 L3</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Las Vegas M</td>
                        <td>10/9</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Denver</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-4 oU Game 6</td>

                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA •</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS</td>
                        <td>11/5</td>
                        <td colspan="2">5-0 L5 / 4-0 H</td>
                        
                        <td colspan="2">4-0 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Pittsburgh</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-5 oU Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA CHARGERS</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Detroit • T</td>
                        <td>11/23</td>
                        <td colspan="2">^0-3 L3</td>
                        
                        <td colspan="2">1-4 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">KANSAS CITY</td>
                        <td>12/3</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Giants M</td>
                        <td>12/11</td>
                        <td colspan="2">5-0 L5</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY</td>
                        <td>12/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 oU Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Carolina</td>
                        <td>12/24</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">4-1 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">Minnesota •</td>
                        <td>12/31</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO •</td>
                        <td>1/7</td>
                        <td colspan="2">^8-0 L8 / 7-3 H</td>
                        <td colspan="2">0-2 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="green-yellow-solid-table">
            <div class="border-green-yellow-solid-header">
                <h6>PACKERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 7-2 • AWAY: 5-1 • FAVS: 7-3 • DOGS: 5-</h6>
            </div>

            <div class="tendencies-green-yellow-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/GREEN BAY PACKERS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>PACKERS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-0 off division</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-1 w/ revenge</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>11-3 favs off away</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-1 Ou vs < 8-Win LY foe</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-green-yellow-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>PACKERS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-green-yellow-wrapper-table-between">
                <div class="tendecies-green-yellow-wrapper-table-between-border">
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>20-13</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>21-13</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>2-0</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>19-8</h6>
                    </div>
                </div>
                <div class="tendecies-green-yellow-wrapper-table-between-border">
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>19-14</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>8-9</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>11-5</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>13-11</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>15-8</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>7-4</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>11-10</h6>
                    </div>
                    <div class="tendecies-green-yellow-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>6-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-green-yellow-solid-header">
                <h6>PACKERS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-green-yellow-solid-header-between mt-2">
                    <div class="border-green-yellow-solid-header-between-white">
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>9-3</h6>
                        </div>
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>0-0</h6>
                        </div>
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>3-2</h6>
                        </div>
                    </div>
                    <div class="border-green-yellow-solid-header-between-white">
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>3-5</h6>
                        </div>
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>3-1</h6>
                        </div>
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>1-2</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>15-6</h6>
                        </div>
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-3</h6>
                        </div>
                        <div class="border-green-yellow-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>17-6</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--##########################################################################################-->
        <style>
            .border-purple-yellow-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #F6AF25;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-purple-yellow-outline-header h6 { 
                font-size: 10px;
                color: #3F2876;
                font-weight: 800;
            }

            .border-purple-yellow-outline-header small { 
                font-size: 80% !important;
            }

            .purple-yellow-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .purple-yellow-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .purple-yellow-table thead tr { 
                background-color: #F6AF25;
                border-bottom: 1px solid #AFBFCE;
                color: #fff;
            }

            .purple-yellow-table table tbody tr .first-column {
                padding: 3px;
                background-color: #3F2876;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .purple-yellow-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .purple-yellow-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-purple-yellow-solid-header { 
                background-color: #3F2876;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .purple-yellow-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-purple-yellow-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-purple-yellow-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #F6AF25;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-purple-yellow-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #3F2876;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-purple-yellow-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-purple-yellow-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-purple-yellow-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-purple-yellow-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-purple-yellow-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-purple-yellow-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-purple-yellow-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-purple-yellow-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-purple-yellow-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-purple-yellow-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="purple-yellow-table">
            <div class="border-purple-yellow-outline-header">
                <div>
                    <h6>RUSH: 96</h6>
                    <h6>OYPR: 4.1</h6>
                    <h6>PASS: 264</h6>
                </div>
    
                <div>
                    <h6>MINNESOTA VIKINGS • NFC NORTH</h6>
                    <small>2022 • 13-4 | 1st • 2023 Win Total: 8.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 124</h6>
                    <h6>DYPR: 4.5</h6>
                    <h6>PASS: 267</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">TAMPA BAY</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY</td>
                        <td>9/10</td>
                        <td colspan="2">8-0 L8 / 8-2 A</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Philadelphia T</td>
                        <td>9/14</td>
                        <td colspan="2">1-3 L4A</td>
                        <td colspan="2">1-5 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA CHARGERS</td>
                        <td>9/24</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Carolina</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">KANSAS CITY</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-5 oU Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Chicago •</td>
                        <td>10/15</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2">5-1 ATS Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">SAN FRANCICOM</td>
                        <td>10/23</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2">5-1 ATS Game 7</td>

                    </tr>
                    <tr>
                        <td class="first-column">@Green Bay •</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Atlanta</td>
                        <td>11/5</td>
                        <td colspan="2">4-1 L5</td>
                        
                        <td colspan="2">5-1 ATS Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS</td>
                        <td>11/12</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">4-1 Ou Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Denver</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-1 Ou Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO • M</td>
                        <td>11/27</td>
                        <td colspan="2">^3-1 L4</td>
                        
                        <td colspan="2">1-4 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Las Vegas</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati S</td>
                        <td>12/16</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 Ou Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">DETROIT •</td>
                        <td>12/24</td>
                        <td colspan="2">0-5 L5</td>
                        <td colspan="2">0-4 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY •</td>
                        <td>12/31</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">Detroit •</td>
                        <td>1/7</td>
                        <td colspan="2">^0-5 L5</td>
                        <td colspan="2">2-0 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="purple-yellow-solid-table">
            <div class="border-purple-yellow-solid-header">
                <h6>VIKINGS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 5-3 • AWAY: 2-5 • FAVS: 3-4 • DOGS: 4-4</h6>
            </div>

            <div class="tendencies-purple-yellow-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/MINNESOTA VIKINGS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>VIKINGS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>8-2 home vs non-div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>8-2 vss foe off HF role</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-8 off SU win</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-13 oU off SUATS Win</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-purple-yellow-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>VIKINGS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-purple-yellow-wrapper-table-between">
                <div class="tendecies-purple-yellow-wrapper-table-between-border">
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>15-19</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>11-16</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>4-3</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>10-15</h6>
                    </div>
                </div>
                <div class="tendecies-purple-yellow-wrapper-table-between-border">
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>17-16</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>7-4</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>10-11</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>11-13</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>7-3</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>3-5</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>10-12</h6>
                    </div>
                    <div class="tendecies-purple-yellow-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>7-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-purple-yellow-solid-header">
                <h6>VIKINGS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-purple-yellow-solid-header-between mt-2">
                    <div class="border-purple-yellow-solid-header-between-white">
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-6</h6>
                        </div>
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>2-0</h6>
                        </div>
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-3</h6>
                        </div>
                    </div>
                    <div class="border-purple-yellow-solid-header-between-white">
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>3-2</h6>
                        </div>
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>2-4</h6>
                        </div>
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-1</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>9-13</h6>
                        </div>
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>5-0</h6>
                        </div>
                        <div class="border-purple-yellow-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>12-10</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-red-black-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #000;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-red-black-outline-header h6 { 
                font-size: 10px;
                color: #CF1F25;
                font-weight: 800;
            }

            .border-red-black-outline-header small { 
                font-size: 80% !important;
            }

            .red-black-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .red-black-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .red-black-table thead tr { 
                background-color: #000;
                border-bottom: 1px solid #AFBFCE;
                color: #fff;
            }

            .red-black-table table tbody tr .first-column {
                padding: 3px;
                background-color: #CF1F25;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .red-black-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .red-black-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-red-black-solid-header { 
                background-color: #000;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .red-black-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-red-black-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-red-black-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #CF1F25;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-red-black-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #000;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-red-black-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-red-black-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-red-black-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-red-black-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-red-black-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-red-black-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-red-black-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-red-black-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-red-black-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-red-black-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="red-black-table">
            <div class="border-red-black-outline-header">
                <div>
                    <h6>RUSH: 160</h6>
                    <h6>OYPR: 4.9</h6>
                    <h6>PASS: 159</h6>
                </div>
    
                <div>
                    <h6>ATLANTA FALCONS • NFC SOUTH</h6>
                    <small>2022 • 7-10 | 2nd • 2023 Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 130</h6>
                    <h6>DYPR: 4.4</h6>
                    <h6>PASS: 232</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">CAROLINA •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA •</td>
                        <td>9/10</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">1-6 ATS Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">7-1 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Detroit</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">9-1 Ou Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">n Jacksonville *</td>
                        <td>10/1</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2">1-5 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">HOUSTON</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-5 SU Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">WASHINGTON</td>
                        <td>10/15</td>
                        <td colspan="2">1-4 L5</td>
                        <td colspan="2">4-1 Ou Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tampa Bay •</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-10 ATS Game 7</td>

                    </tr>
                    <tr>
                        <td class="first-column">@Tennessee</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA</td>
                        <td>11/5</td>
                        <td colspan="2">1-4 L5</td>
                        
                        <td colspan="2">1-5 oU Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Arizona</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-8 oU Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS •</td>
                        <td>11/26</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">0-8 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY Jets</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY •</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 ATS Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Carolina • S</td>
                        <td>12/16</td>
                        <td colspan="2">^1-3 L4</td>
                        <td colspan="2">0-8 oU Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">INDIANAPOLIS</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Chicago</td>
                        <td>12/31</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">2-0 Ou Game 17</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New Orleans •</td>
                        <td>1/7</td>
                        <td colspan="2">^1-3 L4</td>
                        <td colspan="2"></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="red-black-solid-table">
            <div class="border-red-black-solid-header">
                <h6>FALCONS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-5 • AWAY: 4-4 • FAVS: 0-4 • DOGS: 7-5</h6>
            </div>

            <div class="tendencies-red-black-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/ATLANTA FALCONS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>FALCONS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-1 last 6 games</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-5 favs bef non-div home</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>10-1 Ou vs non-div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>8-2 Ou favs w/ revenge</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-red-black-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>FALCONS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-red-black-wrapper-table-between">
                <div class="tendecies-red-black-wrapper-table-between-border">
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>11-20</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>5-11</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>6-9</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>7-16</h6>
                    </div>
                </div>
                <div class="tendecies-red-black-wrapper-table-between-border">
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>17-15</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>2-2</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>15-13</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>14-10</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>8-15</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>2-3</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>13-9</h6>
                    </div>
                    <div class="tendecies-red-black-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>3-5</h6>
                    </div>
                </div>
            </div>

            <div class="border-red-black-solid-header">
                <h6>FALCONS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-red-black-solid-header-between mt-2">
                    <div class="border-red-black-solid-header-between-white">
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>2-4</h6>
                        </div>
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>2-4</h6>
                        </div>
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-2</h6>
                        </div>
                    </div>
                    <div class="border-red-black-solid-header-between-white">
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-1</h6>
                        </div>
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>8-3</h6>
                        </div>
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>7-3</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>9-12</h6>
                        </div>
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-2</h6>
                        </div>
                        <div class="border-red-black-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>13-7</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--##########################################################################################-->
         <style>
            .border-sky-blue-black-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #000;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-sky-blue-black-outline-header h6 { 
                font-size: 10px;
                color: #0081BE;
                font-weight: 800;
            }

            .border-sky-blue-black-outline-header small { 
                font-size: 80% !important;
            }

            .sky-blue-black-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .sky-blue-black-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .sky-blue-black-table thead tr { 
                background-color: #D3DAE4;
                border-bottom: 1px solid #000;
                color: #000;
            }

            .sky-blue-black-table table tbody tr .first-column {
                padding: 3px;
                background-color: #0081BE;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .sky-blue-black-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .sky-blue-black-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-sky-blue-black-solid-header { 
                background-color: #0081BE;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .sky-blue-black-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-sky-blue-black-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-sky-blue-black-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #0081BE;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-sky-blue-black-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #000;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-sky-blue-black-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-sky-blue-black-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-sky-blue-black-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-sky-blue-black-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-sky-blue-black-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-sky-blue-black-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-sky-blue-black-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-sky-blue-black-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-sky-blue-black-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-sky-blue-black-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="sky-blue-black-table">
            <div class="border-sky-blue-black-outline-header">
                <div>
                    <h6>RUSH: 130</h6>
                    <h6>OYPR: 4.6</h6>
                    <h6>PASS: 176</h6>
                </div>
    
                <div>
                    <h6>CAROLINA PANTHERS • NFC SOUTH</h6>
                    <small>2022 • 7-10 | 2nd • 2023 Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 123</h6>
                    <h6>DYPR: 4.3</h6>
                    <h6>PASS: 228</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Atlanta</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Atlanta</td>
                        <td>9/10</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS• M</td>
                        <td>9/18</td>
                        <td colspan="2">3-1-L4</td>
                        <td colspan="2">1-5 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Seattle</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-0 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Detroit</td>
                        <td>10/8</td>
                        <td colspan="2">4-1 L5</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>

                    </tr>
                    <tr>
                        <td class="first-column">HOUSTON</td>
                        <td>10/29</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">INDIANAPOLIS</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">9-1 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Chicago T</td>
                        <td>11/9</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">DALLAS</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Tennessee</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Tampa Bay •</td>
                        <td>12/3</td>
                        <td colspan="2">1-5 L6</td>
                        
                        <td colspan="2">4-0 Ou Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New Orleans •</td>
                        <td>12/10</td>
                        <td colspan="2">^3-1 L4</td>
                        <td colspan="2">1-4 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">ATLANTA • S</td>
                        <td>12/16</td>
                        <td colspan="2">^3-1 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY</td>
                        <td>12/24</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2">1-9 oU Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Jacksonville</td>
                        <td>12/31</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY •</td>
                        <td>1/7</td>
                        <td colspan="2">^1-5 L6</td>
                        <td colspan="2"></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="sky-blue-black-solid-table">
            <div class="border-sky-blue-black-solid-header">
                <h6>PANTHERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 4-5 • AWAY: 4-3 • FAVS: 2-4 • DOGS: 6-4</h6>
            </div>

            <div class="tendencies-sky-blue-black-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/CAROLINA PANTHERS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>PANTHERS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-2 A vs foe w/ revenge</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-1 off division</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-7 home off DD win</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-20 favs w/ revenge</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-sky-blue-black-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>PANTHERS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-sky-blue-black-wrapper-table-between">
                <div class="tendecies-sky-blue-black-wrapper-table-between-border">
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>11-21</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>4-12</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>6-9</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>7-16</h6>
                    </div>
                </div>
                <div class="tendecies-sky-blue-black-wrapper-table-between-border">
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>17-15</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>2-3</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>15-12</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>12-11</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>7-14</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>3-4</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>12-11</h6>
                    </div>
                    <div class="tendecies-sky-blue-black-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>5-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-sky-blue-black-solid-header">
                <h6>PANTHERS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-sky-blue-black-solid-header-between mt-2">
                    <div class="border-sky-blue-black-solid-header-between-white">
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>0-4</h6>
                        </div>
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>4-4</h6>
                        </div>
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>4-6</h6>
                        </div>
                    </div>
                    <div class="border-sky-blue-black-solid-header-between-white">
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-0</h6>
                        </div>
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>6-5</h6>
                        </div>
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>4-2</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>8-16</h6>
                        </div>
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>3-3</h6>
                        </div>
                        <div class="border-sky-blue-black-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>9-10</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--##########################################################################################-->
         <style>
            .border-gold-black-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #827136;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-gold-black-outline-header h6 { 
                font-size: 10px;
                color: #827136;
                font-weight: 800;
            }

            .border-gold-black-outline-header small { 
                font-size: 80% !important;
            }

            .gold-black-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .gold-black-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .gold-black-table thead tr {
                background-color: #000000;
                border-bottom: 1px solid #000;
                color: #fff;
            }

            .gold-black-table table tbody tr .first-column {
                padding: 3px;
                background-color: #827136;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .gold-black-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .gold-black-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-gold-black-solid-header { 
                background-color: #827136;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .gold-black-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-gold-black-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-gold-black-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #000;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-gold-black-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #827136;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-gold-black-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-gold-black-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-gold-black-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-gold-black-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-gold-black-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-gold-black-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-gold-black-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-gold-black-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-gold-black-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-gold-black-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="gold-black-table">
            <div class="border-gold-black-outline-header">
                <div>
                    <h6>RUSH: 117</h6>
                    <h6>OYPR: 4.3</h6>
                    <h6>PASS: 217</h6>
                </div>
    
                <div>
                    <h6>NEW ORLEANS SAINTS • NFC SOUTH</h6>
                    <small>2022 • 7-10 | 2nd • 2023 Win Total: 9.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 131</h6>
                    <h6>DYPR: 4.5</h6>
                    <h6>PASS: 184</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">TENNESSEE</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">TENNESSEE</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">8-1 Ou Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Carolina • M</td>
                        <td>9/18</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">0-6 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Green Bay</td>
                        <td>9/24</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY •</td>
                        <td>10/1</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">7-1 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New England</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">6-1 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">Houston</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">JACKSONVILLE T</td>
                        <td>10/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">8-2 ATS Game 7</td>

                    </tr>
                    <tr>
                        <td class="first-column">Indianapolis</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">7-1 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO</td>
                        <td>11/5</td>
                        <td colspan="2">5-1 L6</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Minnesota</td>
                        <td>11/12</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Atlanta •</td>
                        <td>11/26</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2">4-1 SU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">DETROIT</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-5 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA •</td>
                        <td>12/10</td>
                        <td colspan="2">^1-3 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS</td>
                        <td>12/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 oU Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA Rams T</td>
                        <td>12/21</td>
                        <td colspan="2">0-3 L3A</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Tampa Bay •</td>
                        <td>12/31</td>
                        <td colspan="2">^3-1 L4</td>
                        <td colspan="2">4-0 ATS Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">ATLANTA •</td>
                        <td>1/7</td>
                        <td colspan="2">^1-3 L4</td>
                        <td colspan="2"></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="gold-black-solid-table">
            <div class="border-gold-black-solid-header">
                <h6>SAINTS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 2-4 • AWAY: 3-5 • FAVS: 2-7 • DOGS: 5-2</h6>
            </div>

            <div class="tendencies-gold-black-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/NEW ORLEANS SAINTS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>SAINTS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>31-9 Won < 8-LY vs 500+</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-7 home favs</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-2 Ou home game 1</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>15-5 Ou home vs AFC</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-gold-black-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>SAINTS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-gold-black-wrapper-table-between">
                <div class="tendecies-gold-black-wrapper-table-between-border">
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>14-19</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>11-13</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>3-6</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>12-13</h6>
                    </div>
                </div>
                <div class="tendecies-gold-black-wrapper-table-between-border">
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>21-12</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>11-7</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>10-5</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>14-10</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>7-11</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>5-7</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>12-7</h6>
                    </div>
                    <div class="tendecies-gold-black-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>9-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-gold-black-solid-header">
                <h6>SAINTS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-gold-black-solid-header-between mt-2">
                    <div class="border-gold-black-solid-header-between-white">
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-7</h6>
                        </div>
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>1-1</h6>
                        </div>
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-2</h6>
                        </div>
                    </div>
                    <div class="border-gold-black-solid-header-between-white">
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>6-3</h6>
                        </div>
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>3-0</h6>
                        </div>
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-0</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>14-9</h6>
                        </div>
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>3-5</h6>
                        </div>
                        <div class="border-gold-black-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>11-11</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-red-brown-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #685C48;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-red-brown-outline-header h6 { 
                font-size: 10px;
                color: #B21E3D;
                font-weight: 800;
            }

            .border-red-brown-outline-header small { 
                font-size: 80% !important;
            }

            .red-brown-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .red-brown-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .red-brown-table thead tr { 
                background-color: #B21E3D;
                border-bottom: 1px solid #000;
                color: white;
            }

            .red-brown-table table tbody tr .first-column {
                padding: 3px;
                background-color: #685C48;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .red-brown-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .red-brown-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-red-brown-solid-header { 
                background-color: #685C48;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .red-brown-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-red-brown-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-red-brown-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #000;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-red-brown-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #B21E3D;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-red-brown-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-red-brown-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-red-brown-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-red-brown-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-red-brown-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-red-brown-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-red-brown-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-red-brown-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-red-brown-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-red-brown-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="red-brown-table">
            <div class="border-red-brown-outline-header">
                <div>
                    <h6>RUSH: 76</h6>
                    <h6>OYPR: 3.4</h6>
                    <h6>PASS: 273</h6>
                </div>
    
                <div>
                    <h6>TAMPA BAY BUCANEERS • NFC SOUTH</h6>
                    <small>2022 • 8-9 | 1st • 2023 Win Total: 6.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 121</h6>
                    <h6>DYPR: 4.4</h6>
                    <h6>PASS: 209</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Minnesota</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Minnesota</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO</td>
                        <td>9/17</td>
                        <td colspan="2">3-1 L4H</td>
                        <td colspan="2">5-0 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA M</td>
                        <td>9/25</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2">1-9 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New Orleans •</td>
                        <td>10/1</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2">4-1 Ou Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">DETROIT</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-5 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">ATLANTA •</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 ATS Game 6</td>

                    </tr>
                    <tr>
                        <td class="first-column">Buffalo T</td>
                        <td>10/26</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Houston</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-8 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">TENNESSEE</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">@San Francisco</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-5 oU Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Indianapolis</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA •</td>
                        <td>12/3</td>
                        <td colspan="2">5-1 L6</td>
                        
                        <td colspan="2">1-9 oU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Atlanta •</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Green Bay</td>
                        <td>12/17</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">JACKSONVILLE</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-6 oU Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS •</td>
                        <td>12/31</td>
                        <td colspan="2">^1-3 L4</td>
                        <td colspan="2">6-0 Ou Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Carolina •</td>
                        <td>1/7</td>
                        <td colspan="2">^5-1 L6</td>
                        <td colspan="2">2-0 Ou Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="red-brown-solid-table">
            <div class="border-red-brown-solid-header">
                <h6>TB BUCS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 2-6 • AWAY: 5-3 • FAVS: 5-8 • DOGS: 2-1</h6>
            </div>

            <div class="tendencies-red-brown-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/TAMPA BAY BUCANEERS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>TB BUCS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>11-3 RD’S 6</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-13 HF’s vs non-div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-6 away bef Chicago</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-16 vs non-div ( 6-1 div )</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-red-brown-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>TB BUCS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-red-brown-wrapper-table-between">
                <div class="tendecies-red-brown-wrapper-table-between-border">
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>14-17</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>11-15</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>3-2</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>10-14</h6>
                    </div>
                </div>
                <div class="tendecies-red-brown-wrapper-table-between-border">
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>16-20</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>11-14</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>5-6</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>12-15</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>10-9</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>4-6</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>9-9</h6>
                    </div>
                    <div class="tendecies-red-brown-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>6-7</h6>
                    </div>
                </div>
            </div>

            <div class="border-red-brown-solid-header">
                <h6>TB BUCS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-red-brown-solid-header-between mt-2">
                    <div class="border-red-brown-solid-header-between-white">
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>5-5</h6>
                        </div>
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>0-1</h6>
                        </div>
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-3</h6>
                        </div>
                    </div>
                    <div class="border-red-brown-solid-header-between-white">
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>4-3</h6>
                        </div>
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>3-3</h6>
                        </div>
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-3</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>8-15</h6>
                        </div>
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-2</h6>
                        </div>
                        <div class="border-red-brown-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>10-14</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-light-gold-red-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #F5BC36;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-light-gold-red-outline-header h6 { 
                font-size: 10px;
                color: #B21E3D;
                font-weight: 800;
            }

            .border-light-gold-red-outline-header small { 
                font-size: 80% !important;
            }

            .light-gold-red-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .light-gold-red-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .light-gold-red-table thead tr { 
                background-color: #D3DAE4;
                border-bottom: 1px solid #000;
                color: #000;
            }

            .light-gold-red-table table tbody tr .first-column {
                padding: 3px;
                background-color: #B21E3D;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .light-gold-red-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .light-gold-red-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-light-gold-red-solid-header { 
                background-color: #B21E3D;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .light-gold-red-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-light-gold-red-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-light-gold-red-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #F5BC36;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-light-gold-red-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #000;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-light-gold-red-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-light-gold-red-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-light-gold-red-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-light-gold-red-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-light-gold-red-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-light-gold-red-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-light-gold-red-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-light-gold-red-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-light-gold-red-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-light-gold-red-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="light-gold-red-table">
            <div class="border-light-gold-red-outline-header">
                <div>
                    <h6>RUSH: 110</h6>
                    <h6>OYPR: 4.3</h6>
                    <h6>PASS: 213</h6>
                </div>
    
                <div>
                    <h6>ARIZONA CARDINALS • NFC WEST</h6>
                    <small>2022 • 4-13 | 4th • 2023 Win Total: 5.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 119</h6>
                    <h6>DYPR: 4.5</h6>
                    <h6>PASS: 230</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Washington</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Washington</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS</td>
                        <td>9/17</td>
                        <td colspan="2">4-0 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">DALLAS</td>
                        <td>9/25</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@San Francisco •</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CINCINNATI</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">5-0 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Rams •</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Seattle •</td>
                        <td>10/22</td>
                        <td colspan="2">0-3 L3 / 7-3 A</td>
                        
                        <td colspan="2">4-0 ATS Game 7</td>

                    </tr>
                    <tr>
                        <td class="first-column">BALTIMORE</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-4 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cleveland</td>
                        <td>11/5</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2">4-0 Ou Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">ATLANTA</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        <td colspan="2">7-1 Ou Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Houston</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS •</td>
                        <td>11/26</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Pittsburgh</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 Ou Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">SAN FRANCISCO•</td>
                        <td>12/17</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Chicago</td>
                        <td>12/24</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2">0-6 oU Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Philadelphia</td>
                        <td>12/31</td>
                        <td colspan="2">5-1 L6</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">SEATTLE •</td>
                        <td>1/7</td>
                        <td colspan="2">^0-3 L3 / 1-7 H</td>
                        <td colspan="2">0-2 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="light-gold-red-solid-table">
            <div class="border-light-gold-red-solid-header">
                <h6>CARDINALS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 2-6 • AWAY: 7-1 • FAVS: 2-4 • DOGS: 7-3</h6>
            </div>

            <div class="tendencies-light-gold-red-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/helmet_white.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>CARDINALS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>12-1 dogs vs < 8-Win foe</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-12 home off non-div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-7 favs vs -500 foe</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-7 oU vs NFC East</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-light-gold-red-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>CARDINALS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-light-gold-red-wrapper-table-between">
                <div class="tendecies-light-gold-red-wrapper-table-between-border">
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>13-19</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>5-12</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>8-7</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>10-13</h6>
                    </div>
                </div>
                <div class="tendecies-light-gold-red-wrapper-table-between-border">
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>21-12</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>4-4</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>17-8</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>14-10</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>10-10</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>1-8</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>15-8</h6>
                    </div>
                    <div class="tendecies-light-gold-red-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>4-4</h6>
                    </div>
                </div>
            </div>

            <div class="border-light-gold-red-solid-header">
                <h6>CARDINALS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-light-gold-red-solid-header-between mt-2">
                    <div class="border-light-gold-red-solid-header-between-white">
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>1-4</h6>
                        </div>
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>2-4</h6>
                        </div>
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>1-5</h6>
                        </div>
                    </div>
                    <div class="border-light-gold-red-solid-header-between-white">
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-1</h6>
                        </div>
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>6-5</h6>
                        </div>
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>5-5</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>16-7</h6>
                        </div>
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>6-2</h6>
                        </div>
                        <div class="border-light-gold-red-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>15-7</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



         <!--##########################################################################################-->
         <style>
            .border-light-blue-yellow-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #2E3988;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-light-blue-yellow-outline-header h6 { 
                font-size: 10px;
                color: #2E3988;
                font-weight: 800;
            }

            .border-light-blue-yellow-outline-header small { 
                font-size: 80% !important;
            }

            .light-blue-yellow-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .light-blue-yellow-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .light-blue-yellow-table thead tr { 
                background-color: #2E3988;
                border-bottom: 1px solid #000;
                color: #fff;
            }

            .light-blue-yellow-table table tbody tr .first-column {
                padding: 3px;
                background-color: #EFDB54;
                border-bottom: 1px solid #AFBFCE;
                color: #2E3988;
            }

            .light-blue-yellow-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .light-blue-yellow-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-light-blue-yellow-solid-header { 
                background-color: #2E3988;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .light-blue-yellow-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-light-blue-yellow-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-light-blue-yellow-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #F5BC36;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-light-blue-yellow-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #000;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-light-blue-yellow-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-light-blue-yellow-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-light-blue-yellow-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-light-blue-yellow-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-light-blue-yellow-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-light-blue-yellow-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-light-blue-yellow-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-light-blue-yellow-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-light-blue-yellow-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-light-blue-yellow-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="light-blue-yellow-table">
            <div class="border-light-blue-yellow-outline-header">
                <div>
                    <h6>RUSH: 98</h6>
                    <h6>OYPR: 4.0</h6>
                    <h6>PASS: 183</h6>
                </div>
    
                <div>
                    <h6>LA RAMS • NFC WEST</h6>
                    <small>2022 • 5-12 | 3rd • Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 115</h6>
                    <h6>DYPR: 4.3</h6>
                    <h6>PASS: 226</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Seattle</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Seattle •</td>
                        <td>9/10</td>
                        <td colspan="2">5-0 L5</td>
                        <td colspan="2">5-1 ATS Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">SAN FRANCISCO•</td>
                        <td>9/17</td>
                        <td colspan="2">0-7 L7 / 2-9 H</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati M</td>
                        <td>9/25</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Indianapolis</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-4 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA</td>
                        <td>10/8</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA •</td>
                        <td>10/15</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2">0-5 oU Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">PITTSBURGH</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-8 Ou Game 7</td>

                    </tr>
                    <tr>
                        <td class="first-column">@Dallas</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 oU Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Green Bay</td>
                        <td>11/5</td>
                        <td colspan="2">0-5 L5</td>
                        
                        <td colspan="2">1-4 ATS Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">SEATTLE •</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2">^5-0 L5 / 8-2 H</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Arizona •</td>
                        <td>11/26</td>
                        <td colspan="2">^3-1 L4 / 8-2 LA</td>
                        
                        <td colspan="2">0-5 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">CLEVELAND</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">6-0 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Baltimore</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-0 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">WASHINGTON</td>
                        <td>12/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS T</td>
                        <td>12/21</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Giants</td>
                        <td>12/31</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 SU Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">@San Francisco •</td>
                        <td>1/7</td>
                        <td colspan="2">^0-7 L7 / 3-7 A</td>
                        <td colspan="2">0-2 SU Gam 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="light-blue-yellow-solid-table">
            <div class="border-light-blue-yellow-solid-header">
                <h6>LA RAMS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 4-5 • AWAY: 4-3 • FAVS: 5-5 • DOGS: 3-3</h6>
            </div>

            <div class="tendencies-light-blue-yellow-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/LA RAMS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>LA RAMS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-0 vs < 10-Win AFC foe</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-1 vs 500+ foe off home</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-7 HF’s off ATS loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>10-22 off any dog role</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-light-blue-yellow-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>LA RAMS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-light-blue-yellow-wrapper-table-between">
                <div class="tendecies-light-blue-yellow-wrapper-table-between-border">
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>18-17</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>13-15</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>5-2</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>14-12</h6>
                    </div>
                </div>
                <div class="tendecies-light-blue-yellow-wrapper-table-between-border">
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>18-17</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>10-9</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>8-8</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>17-9</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>13-10</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>3-6</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>14-9</h6>
                    </div>
                    <div class="tendecies-light-blue-yellow-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>3-7</h6>
                    </div>
                </div>
            </div>

            <div class="border-light-blue-yellow-solid-header">
                <h6>LA RAMS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-light-blue-yellow-solid-header-between mt-2">
                    <div class="border-light-blue-yellow-solid-header-between-white">
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>16-7</h6>
                        </div>
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>1-0</h6>
                        </div>
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>1-4</h6>
                        </div>
                    </div>
                    <div class="border-light-blue-yellow-solid-header-between-white">
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>1-0</h6>
                        </div>
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>8-4</h6>
                        </div>
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>5-2</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>12-14</h6>
                        </div>
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>8-2</h6>
                        </div>
                        <div class="border-light-blue-yellow-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>16-8</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
         <style>
            .border-dark-red-light-brown-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #891829;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-dark-red-light-brown-outline-header h6 { 
                font-size: 10px;
                color: #891829;
                font-weight: 800;
            }

            .border-dark-red-light-brown-outline-header small { 
                font-size: 80% !important;
            }

            .dark-red-light-brown-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .dark-red-light-brown-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .dark-red-light-brown-table thead tr { 
                background-color: #891829;
                border-bottom: 1px solid #000;
                color: #fff;
            }

            .dark-red-light-brown-table table tbody tr .first-column {
                padding: 3px;
                background-color: #C09C6B;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .dark-red-light-brown-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .dark-red-light-brown-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-dark-red-light-brown-solid-header { 
                background-color: #891829;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .dark-red-light-brown-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-dark-red-light-brown-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-dark-red-light-brown-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #891829;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-dark-red-light-brown-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #C09C6B;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-dark-red-light-brown-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-dark-red-light-brown-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-dark-red-light-brown-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-dark-red-light-brown-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-dark-red-light-brown-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-dark-red-light-brown-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-dark-red-light-brown-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-dark-red-light-brown-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-dark-red-light-brown-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-dark-red-light-brown-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="dark-red-light-brown-table">
            <div class="border-dark-red-light-brown-outline-header">
                <div>
                    <h6>RUSH: 98</h6>
                    <h6>OYPR: 4.0</h6>
                    <h6>PASS: 183</h6>
                </div>
    
                <div>
                    <h6>SAN FRANCISCO 49ERS • NFC WEST</h6>
                    <small>2022 • 5-12 | 3rd • Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 115</h6>
                    <h6>DYPR: 4.3</h6>
                    <h6>PASS: 226</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@ Pittsburgh •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Rams •</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-8 oU Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Rams •</td>
                        <td>9/17</td>
                        <td colspan="2">7-0 L7 / 9-2 A</td>
                        <td colspan="2">4-0 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS T</td>
                        <td>9/25</td>
                        <td colspan="2">4-1 L5</td>
                        <td colspan="2">1-4 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA •</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-4 oU Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">DALLAS</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cleveland</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Minnesota M</td>
                        <td>10/23</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2"></td>

                    </tr>
                    <tr>
                        <td class="first-column">CINCINNATI</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-8 Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Jacksonville</td>
                        <td>11/12</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Seattle • T</td>
                        <td>11/23</td>
                        <td colspan="2">3-0 L3 / 3-7 A</td>
                        
                        <td colspan="2">4-0 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Philadelphia</td>
                        <td>12/3</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2">4-1 Ou Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">SEATTLE •</td>
                        <td>12/10</td>
                        <td colspan="2">^3-0 L3</td>
                        <td colspan="2">5-1 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">Arizona •</td>
                        <td>12/17</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">BALTIMORE M</td>
                        <td>12/25</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Washington</td>
                        <td>12/31</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-1 Ou Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS •</td>
                        <td>1/7</td>
                        <td colspan="2">^7-0 L7 / 7-3 H</td>
                        <td colspan="2">2-0 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="dark-red-light-brown-solid-table">
            <div class="border-dark-red-light-brown-solid-header">
                <h6>49ERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-5 • AWAY: 5-3 • FAVS: 7-8 • DOGS: 1-0</h6>
            </div>

            <div class="tendencies-dark-red-light-brown-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/SAN FRANCISCO 49ERS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>49ERS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-1 vs foe off dog role</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-1 -500 away</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-9 vs non-div bef div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-11 oU favs vs 500+</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-dark-red-light-brown-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>49ERS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-dark-red-light-brown-wrapper-table-between">
                <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>20-14</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>17-12</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>3-2</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>17-19</h6>
                    </div>
                </div>
                <div class="tendecies-dark-red-light-brown-wrapper-table-between-border">
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>22-14</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>10-10</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>12-4</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>16-11</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>10-10</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>9-3</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>11-8</h6>
                    </div>
                    <div class="tendecies-dark-red-light-brown-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>10-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-dark-red-light-brown-solid-header">
                <h6>49ERS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-dark-red-light-brown-solid-header-between mt-2">
                    <div class="border-dark-red-light-brown-solid-header-between-white">
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>3-0</h6>
                        </div>
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>3-2</h6>
                        </div>
                    </div>
                    <div class="border-dark-red-light-brown-solid-header-between-white">
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>2-2</h6>
                        </div>
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>6-2</h6>
                        </div>
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-2</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>10-15</h6>
                        </div>
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-2</h6>
                        </div>
                        <div class="border-dark-red-light-brown-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>15-8</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-light-green-dark-blue-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #77C25F;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-light-green-dark-blue-outline-header h6 { 
                font-size: 10px;
                color: #083050;
                font-weight: 800;
            }

            .border-light-green-dark-blue-outline-header small { 
                font-size: 80% !important;
            }

            .light-green-dark-blue-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .light-green-dark-blue-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .light-green-dark-blue-table thead tr { 
                background-color: #083050;
                border-bottom: 1px solid #083050;
                color: #fff;
            }

            .light-green-dark-blue-table table tbody tr .first-column {
                padding: 3px;
                background-color: #77C25F;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .light-green-dark-blue-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .light-green-dark-blue-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-light-green-dark-blue-solid-header { 
                background-color: #083050;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .light-green-dark-blue-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-light-green-dark-blue-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-light-green-dark-blue-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid #77C25F;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-light-green-dark-blue-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #083050;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-light-green-dark-blue-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-light-green-dark-blue-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-light-green-dark-blue-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-light-green-dark-blue-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-light-green-dark-blue-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-light-green-dark-blue-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-light-green-dark-blue-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-light-green-dark-blue-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-light-green-dark-blue-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-light-green-dark-blue-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="light-green-dark-blue-table">
            <div class="border-light-green-dark-blue-outline-header">
                <div>
                    <h6>RUSH: 98</h6>
                    <h6>OYPR: 4.0</h6>
                    <h6>PASS: 183</h6>
                </div>
    
                <div>
                    <h6>SEATTLE SEAHAWKS • NFC WEST</h6>
                    <small>2022 • 5-12 | 3rd • Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 115</h6>
                    <h6>DYPR: 4.3</h6>
                    <h6>PASS: 226</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">LA RAMS •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS •</td>
                        <td>9/10</td>
                        <td colspan="2">0-5 L5</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Detroit</td>
                        <td>9/17</td>
                        <td colspan="2">4-0 L4</td>
                        <td colspan="2">2-7 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY GIANTS M</td>
                        <td>10/2</td>
                        <td colspan="2">4-1 L5</td>
                        <td colspan="2">6-0 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA •</td>
                        <td>10/23</td>
                        <td colspan="2">3-0 L3 / 3-7 H</td>
                        
                        <td colspan="2">6-1 ATS Game 6</td>

                    </tr>
                    <tr>
                        <td class="first-column">CLEVELAND</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Baltimore</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-5 oU Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">WASHINGTON</td>
                        <td>11/12</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LA Rams •</td>
                        <td>11/19</td>
                        <td colspan="2">^0-5 L5 / 2-8 A</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">SAN FRAN • T</td>
                        <td>11/23</td>
                        <td colspan="2">0-3 L3 / 7-3 H</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Dallas T</td>
                        <td>12/3</td>
                        <td colspan="2">4-0 L4</td>
                        
                        <td colspan="2">12-2 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">San Francisco •</td>
                        <td>12/10</td>
                        <td colspan="2">^0-3 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA</td>
                        <td>12/17</td>
                        <td colspan="2">5-1 L6</td>
                        <td colspan="2">0-5 ATS Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">Tennessee</td>
                        <td>12/25</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">PITTSBURGH</td>
                        <td>12/31</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2">5-1 Ou Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Arizona •</td>
                        <td>1/7</td>
                        <td colspan="2">^3-0 L3 / 7-1 A</td>
                        <td colspan="2">2-0 SU Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="light-green-dark-blue-solid-table">
            <div class="border-light-green-dark-blue-solid-header">
                <h6>SEAHWAKS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-4 • AWAY: 7-2 • FAVS: 5-5 • DOGS: 5-1</h6>
            </div>

            <div class="tendencies-light-green-dark-blue-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/SEATTLE SEAHAWKS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>SEAHAWKS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-1 vs foe w/ DBL rvng</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>18-5 HF’s vs foe w/ rvng</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-2 home bef away</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-6 oU home game 1</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-light-green-dark-blue-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>SEAHAWKS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-light-green-dark-blue-wrapper-table-between">
                <div class="tendecies-light-green-dark-blue-wrapper-table-between-border">
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>16-18</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>11-15</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>5-3</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>11-14</h6>
                    </div>
                </div>
                <div class="tendecies-light-green-dark-blue-wrapper-table-between-border">
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>16-17</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>5-8</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>10-9</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>9-15</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>11-13</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>4-3</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>12-13</h6>
                    </div>
                    <div class="tendecies-light-green-dark-blue-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>2-4</h6>
                    </div>
                </div>
            </div>

            <div class="border-light-green-dark-blue-solid-header">
                <h6>SEAHAWKS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-light-green-dark-blue-solid-header-between mt-2">
                    <div class="border-light-green-dark-blue-solid-header-between-white">
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>3-5</h6>
                        </div>
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>2-3</h6>
                        </div>
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>3-3</h6>
                        </div>
                    </div>
                    <div class="border-light-green-dark-blue-solid-header-between-white">
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>1-3</h6>
                        </div>
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>2-5</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>10-15</h6>
                        </div>
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>2-6</h6>
                        </div>
                        <div class="border-light-green-dark-blue-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>8-14</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-light-red-light-blue-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #083050;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-light-red-light-blue-outline-header h6 { 
                font-size: 10px;
                color: #083050;
                font-weight: 800;
            }

            .border-light-red-light-blue-outline-header small { 
                font-size: 80% !important;
            }

            .light-red-light-blue-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .light-red-light-blue-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .light-red-light-blue-table thead tr { 
                background-color: #B21E3D;
                border-bottom: 1px solid #083050;
                color: #fff;
            }

            .light-red-light-blue-table table tbody tr .first-column {
                padding: 3px;
                background-color: #083050;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .light-red-light-blue-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .light-red-light-blue-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-light-red-light-blue-solid-header { 
                background-color: #B21E3D;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .light-red-light-blue-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-light-red-light-blue-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-light-red-light-blue-wrapper .outline-tendencies {
                background-color: #1B3A6A;
                border: 2px solid #B21E3D;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-light-red-light-blue-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: white;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-light-red-light-blue-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-light-red-light-blue-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-light-red-light-blue-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-light-red-light-blue-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-light-red-light-blue-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-light-red-light-blue-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-light-red-light-blue-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-light-red-light-blue-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-light-red-light-blue-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-light-red-light-blue-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="light-red-light-blue-table">
            <div class="border-light-red-light-blue-outline-header">
                <div>
                    <h6>RUSH: 134</h6>
                    <h6>OYPR: 5.1</h6>
                    <h6>PASS: 261</h6>
                </div>
    
                <div>
                    <h6>BUFFALO BILLS • AFC EAST</h6>
                    <small>2022 • 13-3 | 1st • 2023 Win Total: 10.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 105</h6>
                    <h6>DYPR: 4.3</h6>
                    <h6>PASS: 215</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">NY Jets • M</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY Jets • M</td>
                        <td>9/11</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LAS VEGAS</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Washington</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">6-2 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">MIAMI •</td>
                        <td>10/1</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2">1-9 oU Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">n JACKSONVILLE *</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@New England •</td>
                        <td>10/22</td>
                        <td colspan="2">4-0 L4</td>
                        
                        <td colspan="2">0-4 ATS Game 7</td>

                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY T</td>
                        <td>10/26</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-6 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati</td>
                        <td>11/5</td>
                        <td colspan="2">0-3 L3</td>
                        
                        <td colspan="2">6-1 Ou Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">DENVER M</td>
                        <td>11/13</td>
                        <td colspan="2">4-0 L4</td>
                        <td colspan="2">6-0 Ou Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY JETS •</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-1 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Philadelphia</td>
                        <td>11/23</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-5 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Kansas City</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">DALLAS</td>
                        <td>12/17</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LA Chargers S</td>
                        <td>12/25</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">4-1 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ENGLAND •</td>
                        <td>12/31</td>
                        <td colspan="2">^4-0 L4</td>
                        <td colspan="2">4-1 ATS Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami •</td>
                        <td>1/7</td>
                        <td colspan="2">^0-3 L3</td>
                        <td colspan="2"></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="light-red-light-blue-solid-table">
            <div class="border-light-red-light-blue-solid-header">
                <h6>BILLS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HHOME: 6-2 • AWAY: 5-3 • FAVS: 9-5 • DOGS: 2-0</h6>
            </div>

            <div class="tendencies-light-red-light-blue-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/BUFFALO BILLS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>BILLS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>11-3 vs 500+</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-3 home games</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-2 vs foe off win</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>3-11 oU away</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-light-red-light-blue-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>BILLS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-light-red-light-blue-wrapper-table-between">
                <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>16-18</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>11-15</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>5-3</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>11-14</h6>
                    </div>
                </div>
                <div class="tendecies-light-red-light-blue-wrapper-table-between-border">
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>19-14</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>12-9</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>7-5</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>13-12</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>9-11</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>8-5</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>12-10</h6>
                    </div>
                    <div class="tendecies-light-red-light-blue-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>5-4</h6>
                    </div>
                </div>
            </div>

            <div class="border-light-red-light-blue-solid-header">
                <h6>BILLS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-light-red-light-blue-solid-header-between mt-2">
                    <div class="border-light-red-light-blue-solid-header-between-white">
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-6</h6>
                        </div>
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>2-1</h6>
                        </div>
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-3</h6>
                        </div>
                    </div>
                    <div class="border-light-red-light-blue-solid-header-between-white">
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>5-4</h6>
                        </div>
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>2-1</h6>
                        </div>
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>2-1</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>12-10</h6>
                        </div>
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>2-6</h6>
                        </div>
                        <div class="border-light-red-light-blue-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>9-16</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-light-blue-orange-blue-green-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #005778;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-light-blue-orange-blue-green-outline-header h6 { 
                font-size: 10px;
                color: #005778;
                font-weight: 800;
            }

            .border-light-blue-orange-blue-green-outline-header small { 
                font-size: 80% !important;
            }

            .light-blue-orange-blue-green-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .light-blue-orange-blue-green-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .light-blue-orange-blue-green-table thead tr { 
                background-color: #005778;
                border-bottom: 1px solid #000;
                color: #fff;
            }

            .light-blue-orange-blue-green-table table tbody tr .first-column {
                padding: 3px;
                background-color: #F58220;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .light-blue-orange-blue-green-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .light-blue-orange-blue-green-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-light-blue-orange-blue-green-solid-header { 
                background-color: #008E97;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .light-blue-orange-blue-green-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-light-blue-orange-blue-green-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-light-blue-orange-blue-green-wrapper .outline-tendencies {
                background-color: #F58220;
                border: 2px solid  #1B3A6A;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-light-blue-orange-blue-green-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: white;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-light-blue-orange-blue-green-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-light-blue-orange-blue-green-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-light-blue-orange-blue-green-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-light-blue-orange-blue-green-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-light-blue-orange-blue-green-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-light-blue-orange-blue-green-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-light-blue-orange-blue-green-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-light-blue-orange-blue-green-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-light-blue-orange-blue-green-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-light-blue-orange-blue-green-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="light-blue-orange-blue-green-table">
            <div class="border-light-blue-orange-blue-green-outline-header">
                <div>
                    <h6>RUSH: 96</h6>
                    <h6>OYPR: 4.2</h6>
                    <h6>PASS: 261</h6>
                </div>
    
                <div>
                    <h6>MIAMI DOLPHINS • AFC EAST</h6>
                    <small>2022 • 9-8 | 2nd • 2023 Win Total: 9.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 103</h6>
                    <h6>DYPR: 4.1</h6>
                    <h6>PASS: 239</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@LA Chargers</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Chargers</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">8-2 ATS Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New England •</td>
                        <td>9/17</td>
                        <td colspan="2">5-0 L5 / 3-7 A</td>
                        <td colspan="2">2-7 SU Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">DENVER</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Buffalo •</td>
                        <td>10/1</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2">0-5 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-1 ATS Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Philadelphia</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ENGLAND •</td>
                        <td>10/29</td>
                        <td colspan="2">^5-0 L5 / 8-2 H</td>
                        <td colspan="2">7-1 Ou Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">n Kansas City *</td>
                        <td>10/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 ATS Game 9</td>

                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LAS VEGAS</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NY Jets • F</td>
                        <td>11/24</td>
                        <td colspan="2">8-2 L10</td>
                        <td colspan="2">4-1 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">Washington</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-1 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">TENNESSEE M</td>
                        <td>12/11</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">6-1 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY JETS •</td>
                        <td>12/17</td>
                        <td colspan="2">^8-2 L10</td>
                        <td colspan="2">5-1 Ou Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">DALLAS</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">Baltimore</td>
                        <td>12/31</td>
                        <td colspan="2">2-6 L8</td>
                        <td colspan="2">4-1 Ou Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">BUFFALO •</td>
                        <td>1/7</td>
                        <td colspan="2">^3-0 L3</td>
                        <td colspan="2">2-0 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="light-blue-orange-blue-green-solid-table">
            <div class="border-light-blue-orange-blue-green-solid-header">
                <h6>DOLPHINS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-6 • AWAY: 4-3 • FAVS: 1-1 • DOGS: 6-8</h6>
            </div>

            <div class="tendencies-light-blue-orange-blue-green-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/MIAMI DOLPHINS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>DOLPHINS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-8 off non-div fav role</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-10 vs foe off home</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-11 oU vs foe off fav role</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-23 oU away off non-div</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-light-blue-orange-blue-green-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>DOLPHINS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between">
                <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-border">
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>20-12</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>8-4</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>12-8</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>15-9</h6>
                    </div>
                </div>
                <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-border">
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>18-14</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>4-6</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>14-8</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>14-9</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>13-7</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>6-3</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>14-6</h6>
                    </div>
                    <div class="tendecies-light-blue-orange-blue-green-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>3-6</h6>
                    </div>
                </div>
            </div>

            <div class="border-light-blue-orange-blue-green-solid-header">
                <h6>DOLPHINS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-light-blue-orange-blue-green-solid-header-between mt-2">
                    <div class="border-light-blue-orange-blue-green-solid-header-between-white">
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>3-1</h6>
                        </div>
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>5-3</h6>
                        </div>
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>5-2</h6>
                        </div>
                    </div>
                    <div class="border-light-blue-orange-blue-green-solid-header-between-white">
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>2-2</h6>
                        </div>
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>7-1</h6>
                        </div>
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-1</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>13-9</h6>
                        </div>
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>3-1</h6>
                        </div>
                        <div class="border-light-blue-orange-blue-green-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>13-8</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--##########################################################################################-->
        <style>
            .border-dark-blue-light-red-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #B21E3D;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-dark-blue-light-red-outline-header h6 { 
                font-size: 10px;
                color: #002A5C;
                font-weight: 800;
            }

            .border-dark-blue-light-red-outline-header small { 
                font-size: 80% !important;
            }

            .dark-blue-light-red-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .dark-blue-light-red-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .dark-blue-light-red-table thead tr { 
                background-color: #B0B7BB;
                border-bottom: 1px solid #000;
                color: #fff;
            }

            .dark-blue-light-red-table table tbody tr .first-column {
                padding: 3px;
                background-color: #B21E3D;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .dark-blue-light-red-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .dark-blue-light-red-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-dark-blue-light-red-solid-header { 
                background-color: #002A5C;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .dark-blue-light-red-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-dark-blue-light-red-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-dark-blue-light-red-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid  #B21E3D;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-dark-blue-light-red-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #002A5C;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-dark-blue-light-red-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-dark-blue-light-red-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-dark-blue-light-red-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-dark-blue-light-red-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-dark-blue-light-red-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-dark-blue-light-red-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-dark-blue-light-red-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-dark-blue-light-red-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-dark-blue-light-red-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-dark-blue-light-red-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="dark-blue-light-red-table">
            <div class="border-dark-blue-light-red-outline-header">
                <div>
                    <h6>RUSH: 107</h6>
                    <h6>OYPR: 4.3</h6>
                    <h6>PASS: 208</h6>
                </div>
    
                <div>
                    <h6>NEW ENGLAND PATRIOTS • AFC EAST</h6>
                    <small>2022 • 8-9 | 3rd • 2023 Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 106</h6>
                    <h6>DYPR: 4.1</h6>
                    <h6>PASS: 217</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">PHILADELPHIA</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-5 oU Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">MIAMI •</td>
                        <td>9/17</td>
                        <td colspan="2">0-5 L5 / 7-3 H</td>
                        <td colspan="2">6-2 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Jets •</td>
                        <td>9/24</td>
                        <td colspan="2">5-0 L5</td>
                        
                        <td colspan="2">1-5 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Dallas</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 oU Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Las Vegas</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">9-2 Ou Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">BUFFALO •</td>
                        <td>10/22</td>
                        <td colspan="2">0-4 L4</td>
                        
                        <td colspan="2">7-1 ATS Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami •</td>
                        <td>10/29</td>
                        <td colspan="2">^0-5 L5 / 2-8 A</td>
                        <td colspan="2">10-1 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">WASHINGTON</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">5-1 ATS Game 9</td>

                    </tr>
                    <tr>
                        <td class="first-column">n INDIANAPOLIS *</td>
                        <td>11/12</td>
                        <td colspan="2">4-0 L4H</td>
                        
                        <td colspan="2">1-7 oU Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Giants</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 oU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA CHARGERS</td>
                        <td>12/3</td>
                        <td colspan="2">5-0 L5</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Pittsburgh T</td>
                        <td>12/7</td>
                        <td colspan="2">4-1-3 L8</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">KANSAS CITY M</td>
                        <td>12/17</td>
                        <td colspan="2">1-4 L5</td>
                        <td colspan="2">1-4 ATS Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">@Denver</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Buffalo •</td>
                        <td>12/31</td>
                        <td colspan="2">^0-4 L4</td>
                        <td colspan="2">4-0 Ou Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY JETS •</td>
                        <td>1/7</td>
                        <td colspan="2">^5-0 L5</td>
                        <td colspan="2">0-2 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="dark-blue-light-red-solid-table">
            <div class="border-dark-blue-light-red-solid-header">
                <h6>PATRIOTS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 4-4 • AWAY: 3-4 • FAVS: 5-4 • DOGS: 2-4</h6>
            </div>

            <div class="tendencies-dark-blue-light-red-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/NEW ENGLAND PATRIOTS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>PATRIOTS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-0 -500 W-L</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-1 off Su loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-7 off DD Su win</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-6 oU w/ rvng ( & vs div )</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-dark-blue-light-red-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>PATRIOTS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-dark-blue-light-red-wrapper-table-between">
                <div class="tendecies-dark-blue-light-red-wrapper-table-between-border">
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>14-19</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>11-13</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>3-6</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>12-13</h6>
                    </div>
                </div>
                <div class="tendecies-dark-blue-light-red-wrapper-table-between-border">
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>21-12</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>11-7</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>10-5</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>14-10</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>7-11</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>5-7</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>12-7</h6>
                    </div>
                    <div class="tendecies-dark-blue-light-red-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>9-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-dark-blue-light-red-solid-header">
                <h6>PATRIOTS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-dark-blue-light-red-solid-header-between mt-2">
                    <div class="border-dark-blue-light-red-solid-header-between-white">
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-7</h6>
                        </div>
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>1-1</h6>
                        </div>
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-2</h6>
                        </div>
                    </div>
                    <div class="border-dark-blue-light-red-solid-header-between-white">
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>6-3</h6>
                        </div>
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>3-0</h6>
                        </div>
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-0</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>14-9</h6>
                        </div>
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>3-5</h6>
                        </div>
                        <div class="border-dark-blue-light-red-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>11-11</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-medium-green-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #0D6953;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-medium-green-outline-header h6 { 
                font-size: 10px;
                color: #0D6953;
                font-weight: 800;
            }

            .border-medium-green-outline-header small { 
                font-size: 80% !important;
            }

            .medium-green-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .medium-green-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .medium-green-table thead tr { 
                background-color: transparent;
                border-bottom: 1px solid #000;
                color: #0D6953;
            }

            .medium-green-table table tbody tr .first-column {
                padding: 3px;
                background-color: #0D6953;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .medium-green-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .medium-green-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-medium-green-solid-header { 
                background-color: #0D6953;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .medium-green-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-medium-green-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-medium-green-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid  #000;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-medium-green-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #0D6953;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-medium-green-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-medium-green-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-medium-green-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-medium-green-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-medium-green-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-medium-green-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-medium-green-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-medium-green-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-medium-green-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-medium-green-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="medium-green-table">
            <div class="border-medium-green-outline-header">
                <div>
                    <h6>RUSH: 99</h6>
                    <h6>OYPR: 4.2</h6>
                    <h6>PASS: 219</h6>
                </div>
    
                <div>
                    <h6>NEW YORK JETS • AFC EAST</h6>
                    <small>2022 • 7-10 | 4th • 2023 Win Total: 9.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 122</h6>
                    <h6>DYPR: 4.2</h6>
                    <h6>PASS: 189</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">BUFFALO • M</td>
                        <td>9/11</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">BUFFALO • M</td>
                        <td>9/11</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Dallas</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-5 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ENGLAND •</td>
                        <td>9/24</td>
                        <td colspan="2">0-5 L5</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">KANSAS CITY</td>
                        <td>10/1</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Denver</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 Ou Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA</td>
                        <td>10/15</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Giants</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-5 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA CHARGERS M</td>
                        <td>11/6</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>

                    </tr>
                    <tr>
                        <td class="first-column">Las Vegas*</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Buffalo •</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 oU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">MIAMI • F</td>
                        <td>11/24</td>
                        <td colspan="2">2-8 L10</td>
                        <td colspan="2">6-1 Ou Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">ATLANTA</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 oU Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">HOUSTON</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami •</td>
                        <td>12/17</td>
                        <td colspan="2">^2-8 L10</td>
                        <td colspan="2"></td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">WASHINGTON</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cleveland T</td>
                        <td>12/28</td>
                        <td colspan="2">6-2 L8 / 3-1 L4A</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@New England •</td>
                        <td>1/7</td>
                        <td colspan="2">^5-0 L5</td>
                        <td colspan="2">0-2 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="medium-green-solid-table">
            <div class="border-medium-green-solid-header">
                <h6>NY JETS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 1-7 • AWAY: 3-5 • FAVS: 0-2 • DOGS: 4-10</h6>
            </div>

            <div class="tendencies-medium-green-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/NEW YORK JETS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>NY JETS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>8-2 500+ vs foe off div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-12 vs foe off non-div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-12 vs foe off fav role</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>4-14 off div vs non-div</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-medium-green-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>NY JETS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-medium-green-wrapper-table-between">
                <div class="tendecies-medium-green-wrapper-table-between-border">
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>15-18</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>2-5</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>13-13</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>11-13</h6>
                    </div>
                </div>
                <div class="tendecies-medium-green-wrapper-table-between-border">
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>12-20</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>10-17</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>9-15</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>9-15</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>12-10</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>3-6</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>9-14</h6>
                    </div>
                    <div class="tendecies-medium-green-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>3-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-medium-green-solid-header">
                <h6>NY JETS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-medium-green-solid-header-between mt-2">
                    <div class="border-medium-green-solid-header-between-white">
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>0-2</h6>
                        </div>
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>4-6</h6>
                        </div>
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>4-7</h6>
                        </div>
                    </div>
                    <div class="border-medium-green-solid-header-between-white">
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>6-1</h6>
                        </div>
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>3-7</h6>
                        </div>
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-5</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>8-14</h6>
                        </div>
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>2-2</h6>
                        </div>
                        <div class="border-medium-green-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>10-10</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



         <!--##########################################################################################-->
         <style>
            .border-light-brown-light-purple-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #2C2D8B;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-light-brown-light-purple-outline-header h6 { 
                font-size: 10px;
                color: #2C2D8B;
                font-weight: 800;
            }

            .border-light-brown-light-purple-outline-header small { 
                font-size: 80% !important;
            }

            .light-brown-light-purple-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .light-brown-light-purple-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .light-brown-light-purple-table thead tr { 
                background-color: #9F792C;
                border-bottom: 1px solid #000;
                color: white;
            }

            .light-brown-light-purple-table table tbody tr .first-column {
                padding: 3px;
                background-color: #2C2D8B;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .light-brown-light-purple-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .light-brown-light-purple-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-light-brown-light-purple-solid-header { 
                background-color: #2C2D8B;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .light-brown-light-purple-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-light-brown-light-purple-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-light-brown-light-purple-wrapper .outline-tendencies {
                background-color: #9F792C;
                border: 2px solid  #000;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-light-brown-light-purple-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #fff;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-light-brown-light-purple-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-light-brown-light-purple-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-light-brown-light-purple-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-light-brown-light-purple-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-light-brown-light-purple-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-light-brown-light-purple-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-light-brown-light-purple-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-light-brown-light-purple-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-light-brown-light-purple-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-light-brown-light-purple-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="light-brown-light-purple-table">
            <div class="border-light-brown-light-purple-outline-header">
                <div>
                    <h6>RUSH: 160</h6>
                    <h6>OYPR: 5.1</h6>
                    <h6>PASS: 181</h6>
                </div>
    
                <div>
                    <h6>BALTIMORE RAVENS • AFC NORTH</h6>
                    <small>2022 • 10-7 | 2nd • Win Total: 8.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 90</h6>
                    <h6>DYPR: 3.8</h6>
                    <h6>PASS: 229</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">HOUSTON</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">HOUSTON</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati •</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">INDIANAPOLIS</td>
                        <td>9/24</td>
                        <td colspan="2">1-3-1 L5</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cleveland •</td>
                        <td>10/1</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Pittsburgh •</td>
                        <td>10/8</td>
                        <td colspan="2">5-2 L7</td>
                        <td colspan="2">5-0 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">n Tennessee *</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">DETROIT</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-0 ATS Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Arizona</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">SEATTLE</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-0 Ou Game 9</td>

                    </tr>
                    <tr>
                        <td class="first-column">CLEVELAND •</td>
                        <td>11/12</td>
                        <td colspan="2">^5-2 L7</td>
                        
                        <td colspan="2">7-1 Ou Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">CINCINNATI • T</td>
                        <td>11/19</td>
                        <td colspan="2">^1-3-1 L5</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Chargers</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 Ou Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Jacksonville</td>
                        <td>12/17</td>
                        <td colspan="2">1-4-1 L6</td>
                        <td colspan="2"></td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">@San Francisco M</td>
                        <td>12/25</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-6 oU Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">MIAMI</td>
                        <td>12/31</td>
                        <td colspan="2">6-2 L8</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">PITTSBURGH •</td>
                        <td>1/7</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-2 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="light-brown-light-purple-solid-table">
            <div class="border-light-brown-light-purple-solid-header">
                <h6>RAVENS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-4 • AWAY: 5-3 • FAVS: 5-6 • DOGS: 3-1</h6>
            </div>

            <div class="tendencies-light-brown-light-purple-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/BALTIMORE RAVENS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>RAVENS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>3-0 home bef Bengals</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-1 HF’s < 10 vs AFC w/ rev</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>15-5 HF’s < 12 bef away</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>10-3 Ou vs ndiv bef div</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-light-brown-light-purple-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>RAVENS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-light-brown-light-purple-wrapper-table-between">
                <div class="tendecies-light-brown-light-purple-wrapper-table-between-border">
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>16-18</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>10-18</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>6-0</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>11-14</h6>
                    </div>
                </div>
                <div class="tendecies-light-brown-light-purple-wrapper-table-between-border">
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>21-12</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>13-8</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>8-4</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>16-9</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>13-12</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>2-6</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>13-8</h6>
                    </div>
                    <div class="tendecies-light-brown-light-purple-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>6-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-light-brown-light-purple-solid-header">
                <h6>RAVENS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-light-brown-light-purple-solid-header-between mt-2">
                    <div class="border-light-brown-light-purple-solid-header-between-white">
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>3-8</h6>
                        </div>
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>1-0</h6>
                        </div>
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>0-3</h6>
                        </div>
                    </div>
                    <div class="border-light-brown-light-purple-solid-header-between-white">
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>4-1</h6>
                        </div>
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>4-2</h6>
                        </div>
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>4-2</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>13-8</h6>
                        </div>
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>3-3</h6>
                        </div>
                        <div class="border-light-brown-light-purple-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>14-7</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-light-orange-with-dark-color-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #000;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-light-orange-with-dark-color-outline-header h6 { 
                font-size: 10px;
                color: #000;
                font-weight: 800;
            }

            .border-light-orange-with-dark-color-outline-header small { 
                font-size: 80% !important;
            }

            .light-orange-with-dark-color-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .light-orange-with-dark-color-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .light-orange-with-dark-color-table thead tr { 
                background-color: #000;
                border-bottom: 1px solid #000;
                color: white;
            }

            .light-orange-with-dark-color-table table tbody tr .first-column {
                padding: 3px;
                background-color: #F04E23;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .light-orange-with-dark-color-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .light-orange-with-dark-color-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-light-orange-with-dark-color-solid-header { 
                background-color: #F04E23;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .light-orange-with-dark-color-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-light-orange-with-dark-color-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-light-orange-with-dark-color-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid  #F04E23;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-light-orange-with-dark-color-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #000;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-light-orange-with-dark-color-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-light-orange-with-dark-color-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-light-orange-with-dark-color-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-light-orange-with-dark-color-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-light-orange-with-dark-color-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-light-orange-with-dark-color-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-light-orange-with-dark-color-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-light-orange-with-dark-color-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-light-orange-with-dark-color-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-light-orange-with-dark-color-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="light-orange-with-dark-color-table">
            <div class="border-light-orange-with-dark-color-outline-header">
                <div>
                    <h6>RUSH: 96</h6>
                    <h6>OYPR: 3.9</h6>
                    <h6>PASS: 258</h6>
                </div>
    
                <div>
                    <h6>CINCINNATI BENGALS • AFC NORTH</h6>
                    <small>2022 • 12-4 | 1st • Win Total: 11.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 104</h6>
                    <h6>DYPR: 4.1</h6>
                    <h6>PASS: 234</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Cleveland •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cleveland •</td>
                        <td>9/10</td>
                        <td colspan="2">5-2 L7</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">BALTIMORE •</td>
                        <td>9/17</td>
                        <td colspan="2">3-1-1 L5</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS M</td>
                        <td>9/25</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-0 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tennessee</td>
                        <td>10/1</td>
                        <td colspan="2">5-0 L5 / 3-0 A</td>
                        <td colspan="2">6-2 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Arizona</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">SEATTLE</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-0 ATS Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">5-1 Ou Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@San Francisco</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-6 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">BUFFALO</td>
                        <td>11/5</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2">6-1 Ou Game 9</td>

                    </tr>
                    <tr>
                        <td class="first-column">HOUSTON •</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">5-1 ATS Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Baltimore • T</td>
                        <td>11/16</td>
                        <td colspan="2">^3-1-1 L5</td>
                        
                        <td colspan="2">4-1 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">PITTSBURGH •</td>
                        <td>11/26</td>
                        <td colspan="2">4-1 L5</td>
                        <td colspan="2">1-4 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Jacksonville M</td>
                        <td>12/4</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">1-5 oU Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">INDIANAPOLIS</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 ATS Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA S</td>
                        <td>12/16</td>
                        <td colspan="2"></td>
                        <td colspan="2">12-1 ATS Game 15</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">@Pittsburgh • S</td>
                        <td>12/23</td>
                        <td colspan="2">^4-1 L5</td>
                        <td colspan="2">5-1 ATS Game</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Kansas City</td>
                        <td>12/31</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2">0-2 ATS Game 17</td>
                    </tr>
                    <tr>
                        <td class="first-column">CLEVELAND •</td>
                        <td>1/7</td>
                        <td colspan="2">^5-2 L7</td>
                        <td colspan="2"></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="light-orange-with-dark-color-solid-table">
            <div class="border-light-orange-with-dark-color-solid-header">
                <h6>BENGALS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-3 • AWAY: 6-3 • FAVS: 6-3 • DOGS: 3-3</h6>
            </div>

            <div class="tendencies-light-orange-with-dark-color-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/CINCINNATI BENGALS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>BENGALS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>6-1 Game One A vs rvng</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>16-4 vs LY < 8-Win foe</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-5 RF’s vs div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>10-4 Ou favs 1st BB div</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-light-orange-with-dark-color-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>BENGALS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-light-orange-with-dark-color-wrapper-table-between">
                <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-border">
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>17-3</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>8-5</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>9-8</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>13-8</h6>
                    </div>
                </div>
                <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-border">
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>24-12</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>7-4</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>17-8</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>19-9</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>11-8</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>5-2</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>13-8</h6>
                    </div>
                    <div class="tendecies-light-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>9-4</h6>
                    </div>
                </div>
            </div>

            <div class="border-light-orange-with-dark-color-solid-header">
                <h6>BENGALS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-light-orange-with-dark-color-solid-header-between mt-2">
                    <div class="border-light-orange-with-dark-color-solid-header-between-white">
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>3-3</h6>
                        </div>
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>3-2</h6>
                        </div>
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>4-3</h6>
                        </div>
                    </div>
                    <div class="border-light-orange-with-dark-color-solid-header-between-white">
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>1-1</h6>
                        </div>
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>6-4</h6>
                        </div>
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>4-5</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>16-6</h6>
                        </div>
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>0-1</h6>
                        </div>
                        <div class="border-light-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>14-9</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-pure-orange-with-dark-color-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #F04E23;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-pure-orange-with-dark-color-outline-header h6 { 
                font-size: 10px;
                color: #000;
                font-weight: 800;
            }

            .border-pure-orange-with-dark-color-outline-header small { 
                font-size: 80% !important;
            }

            .pure-orange-with-dark-color-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .pure-orange-with-dark-color-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .pure-orange-with-dark-color-table thead tr { 
                background-color: #000;
                border-bottom: 1px solid #000;
                color: white;
            }

            .pure-orange-with-dark-color-table table tbody tr .first-column {
                padding: 3px;
                background-color: #F04E23;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .pure-orange-with-dark-color-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .pure-orange-with-dark-color-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-pure-orange-with-dark-color-solid-header { 
                background-color: #F04E23;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .pure-orange-with-dark-color-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-pure-orange-with-dark-color-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-pure-orange-with-dark-color-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid  #000;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-pure-orange-with-dark-color-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #F04E23;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-pure-orange-with-dark-color-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-pure-orange-with-dark-color-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-pure-orange-with-dark-color-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-pure-orange-with-dark-color-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-pure-orange-with-dark-color-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-pure-orange-with-dark-color-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-pure-orange-with-dark-color-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-pure-orange-with-dark-color-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-pure-orange-with-dark-color-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-pure-orange-with-dark-color-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="pure-orange-with-dark-color-table">
            <div class="border-pure-orange-with-dark-color-outline-header">
                <div>
                    <h6>RUSH: 147</h6>
                    <h6>OYPR: 4.7</h6>
                    <h6>PASS: 202</h6>
                </div>
    
                <div>
                    <h6>CLEVELAND BROWNS • AFC NORTH</h6>
                    <small>2022 • 7-10 | 4th • Win Total: 8.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 135</h6>
                    <h6>DYPR: 4.7</h6>
                    <h6>PASS: 196</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">CINCINNATI •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">CINCINNATI •</td>
                        <td>9/10</td>
                        <td colspan="2">2-5 L7</td>
                        <td colspan="2">4-1 Ou Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Pittsburgh • M</td>
                        <td>9/18</td>
                        <td colspan="2">2-5 L7</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">TENNESSEE</td>
                        <td>9/24</td>
                        <td colspan="2">4-1 L5</td>
                        
                        <td colspan="2">4-1 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">BALTIMORE •</td>
                        <td>10/1</td>
                        <td colspan="2">2-5 L7 / 3-7 H</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">SAN FRANCISCO</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Indianapolis</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-6 ATS Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Seattle</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">-5 oU Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA</td>
                        <td>11/5</td>
                        <td colspan="2">0-3 L3</td>
                        
                        <td colspan="2">1-8 ATS Game 8</td>

                    </tr>
                    <tr>
                        <td class="first-column">@Baltimore •</td>
                        <td>11/12</td>
                        <td colspan="2">^2-5 L7</td>
                        
                        <td colspan="2">1-6 ATS Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">PITTSBURGH •</td>
                        <td>11/19</td>
                        <td colspan="2">^2-5 L7</td>
                        
                        <td colspan="2">2-7 oU Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Denver</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-0 SU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Rams</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-8 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">JACKSONVILLE</td>
                        <td>12/10</td>
                        <td colspan="2">0-4 L4</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO S</td>
                        <td>12/16</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 ATS Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">@Houston</td>
                        <td>12/24</td>
                        <td colspan="2">1-5 L6</td>
                        <td colspan="2">2-18 oU Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY JETS T</td>
                        <td>12/28</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati •</td>
                        <td>1/7</td>
                        <td colspan="2">^2-5 L7 / 3-7</td>
                        <td colspan="2">0-2 ATS Game e 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="pure-orange-with-dark-color-solid-table">
            <div class="border-pure-orange-with-dark-color-solid-header">
                <h6>BROWNS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-5 • AWAY: 5-2 • FAVS: 5-5 • DOGS: 4-2</h6>
            </div>

            <div class="tendencies-pure-orange-with-dark-color-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/CLEVELAND BROWNS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>BROWNS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>3-0 HD’s bef away</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>10-5 HD’s vs div</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-9 home w single revenge</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-12 SU home game one</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-pure-orange-with-dark-color-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>BROWNS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between">
                <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-border">
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>13-18</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>9-15</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>3-3</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>9-13</h6>
                    </div>
                </div>
                <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-border">
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>14-20</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>4-8</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>10-11</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>9-17</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>4-13</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>8-4</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>10-9</h6>
                    </div>
                    <div class="tendecies-pure-orange-with-dark-color-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>2-10</h6>
                    </div>
                </div>
            </div>

            <div class="border-pure-orange-with-dark-color-solid-header">
                <h6>BROWNS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-pure-orange-with-dark-color-solid-header-between mt-2">
                    <div class="border-pure-orange-with-dark-color-solid-header-between-white">
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-2</h6>
                        </div>
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>1-2</h6>
                        </div>
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>3-4</h6>
                        </div>
                    </div>
                    <div class="border-pure-orange-with-dark-color-solid-header-between-white">
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-3</h6>
                        </div>
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>1-4</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>8-15</h6>
                        </div>
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>5-5</h6>
                        </div>
                        <div class="border-pure-orange-with-dark-color-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>10-12</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-pure-yellow-with-black-color-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #FFC20E;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-pure-yellow-with-black-color-outline-header h6 { 
                font-size: 10px;
                color: #000;
                font-weight: 800;
            }

            .border-pure-yellow-with-black-color-outline-header small { 
                font-size: 80% !important;
            }

            .pure-yellow-with-black-color-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .pure-yellow-with-black-color-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .pure-yellow-with-black-color-table thead tr { 
                background-color: #FFC20E;
                border-bottom: 1px solid #000;
                color: white;
            }

            .pure-yellow-with-black-color-table table tbody tr .first-column {
                padding: 3px;
                background-color: #000;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .pure-yellow-with-black-color-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .pure-yellow-with-black-color-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-pure-yellow-with-black-color-solid-header { 
                background-color: #000;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .pure-yellow-with-black-color-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-pure-yellow-with-black-color-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-pure-yellow-with-black-color-wrapper .outline-tendencies {
                background-color: #FFC20E;
                border: 2px solid  #000;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-pure-yellow-with-black-color-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #000;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-pure-yellow-with-black-color-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-pure-yellow-with-black-color-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-pure-yellow-with-black-color-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-pure-yellow-with-black-color-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-pure-yellow-with-black-color-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-pure-yellow-with-black-color-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-pure-yellow-with-black-color-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-pure-yellow-with-black-color-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-pure-yellow-with-black-color-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-pure-yellow-with-black-color-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="pure-yellow-with-black-color-table">
            <div class="border-pure-yellow-with-black-color-outline-header">
                <div>
                    <h6>RUSH: 147</h6>
                    <h6>OYPR: 4.7</h6>
                    <h6>PASS: 202</h6>
                </div>
    
                <div>
                    <h6>Pittsburgh Steelers • AFC NORTH</h6>
                    <small>2022 • 7-10 | 4th • Win Total: 8.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 135</h6>
                    <h6>DYPR: 4.7</h6>
                    <h6>PASS: 196</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">SAN FRANCISCO</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">SAN FRANCISCO</td>
                        <td>9/10</td>
                        <td colspan="2">5-2 L7</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CLEVELAND • M</td>
                        <td>9/18</td>
                        <td colspan="2">1-4 L5</td>
                        <td colspan="2">0-4 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Las Vegas</td>
                        <td>9/24</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Houston</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">BALTIMORE •</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-10 oU Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Rams</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">JACKSONVILLE</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">TENNESSEE T</td>
                        <td>11/2</td>
                        <td colspan="2">3-0 L3</td>
                        
                        <td colspan="2">4-1 ATS Game 9</td>

                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cleveland •</td>
                        <td>11/19</td>
                        <td colspan="2">^5-2 L77</td>
                        
                        <td colspan="2">1-4 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati •</td>
                        <td>11/26</td>
                        <td colspan="2">1-4 L5</td>
                        <td colspan="2">0-4 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-5 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ENGLAND T</td>
                        <td>12/7</td>
                        <td colspan="2">1-4-3 L8</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Indianapolis S</td>
                        <td>12/16</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">CINCINNATI • S</td>
                        <td>12/23</td>
                        <td colspan="2">^1-4 L5</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Seattle</td>
                        <td>12/31</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Baltimore •</td>
                        <td>1/7</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="pure-yellow-with-black-color-solid-table">
            <div class="border-pure-yellow-with-black-color-solid-header">
                <h6>STEELERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-5 • AWAY: 4-3 • FAVS: 4-5 • DOGS: 3-3</h6>
            </div>

            <div class="tendencies-pure-yellow-with-black-color-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/PITTSBURGH STEELERS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>STEELERS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>08-1 Su Game One home</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>11-22 home w/ revenge</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>3-11 home bef div game</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-7 oU vs LY 10-win foe</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-pure-yellow-with-black-color-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>STEELERS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between">
                <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-border">
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>17-15</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>10-14</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>5-1</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>13-10</h6>
                    </div>
                </div>
                <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-border">
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>18-15</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>4-4</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>14-11</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>13-11</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>12-10</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>5-5</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>13-8</h6>
                    </div>
                    <div class="tendecies-pure-yellow-with-black-color-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>2-6</h6>
                    </div>
                </div>
            </div>

            <div class="border-pure-yellow-with-black-color-solid-header">
                <h6>STEELERS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-pure-yellow-with-black-color-solid-header-between mt-2">
                    <div class="border-pure-yellow-with-black-color-solid-header-between-white">
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-4</h6>
                        </div>
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>2-1</h6>
                        </div>
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-2</h6>
                        </div>
                    </div>
                    <div class="border-pure-yellow-with-black-color-solid-header-between-white">
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-2</h6>
                        </div>
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>6-3</h6>
                        </div>
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>4-2</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>14-8</h6>
                        </div>
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-1</h6>
                        </div>
                        <div class="border-pure-yellow-with-black-color-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>11-8</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        
        <!--##########################################################################################-->
        <style>
            .border-pure-dark-purple-with-crimson-red-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid crimson;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-pure-dark-purple-with-crimson-red-outline-header h6 { 
                font-size: 10px;
                color: #00143F;
                font-weight: 800;
            }

            .border-pure-dark-purple-with-crimson-red-outline-header small { 
                font-size: 80% !important;
            }

            .pure-dark-purple-with-crimson-red-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .pure-dark-purple-with-crimson-red-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .pure-dark-purple-with-crimson-red-table thead tr { 
                background-color: crimson;
                border-bottom: 1px solid #000;
                color: white;
            }

            .pure-dark-purple-with-crimson-red-table table tbody tr .first-column {
                padding: 3px;
                background-color: #00143F;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .pure-dark-purple-with-crimson-red-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .pure-dark-purple-with-crimson-red-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-pure-dark-purple-with-crimson-red-solid-header { 
                background-color: #00143F;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .pure-dark-purple-with-crimson-red-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-pure-dark-purple-with-crimson-red-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-pure-dark-purple-with-crimson-red-wrapper .outline-tendencies {
                background-color: #00143F;
                border: 2px solid  crimson;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-pure-dark-purple-with-crimson-red-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #fff;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-pure-dark-purple-with-crimson-red-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-pure-dark-purple-with-crimson-red-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-pure-dark-purple-with-crimson-red-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="pure-dark-purple-with-crimson-red-table">
            <div class="border-pure-dark-purple-with-crimson-red-outline-header">
                <div>
                    <h6>RUSH: 147</h6>
                    <h6>OYPR: 4.7</h6>
                    <h6>PASS: 202</h6>
                </div>
    
                <div>
                    <h6>Houston Texans • AFC South</h6>
                    <small>2022 • 7-10 | 4th • Win Total: 8.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 135</h6>
                    <h6>DYPR: 4.7</h6>
                    <h6>PASS: 196</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Baltimore</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Baltimore</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">INDIANAPOLIS •</td>
                        <td>9/18</td>
                        <td colspan="2">3-7 L10 / 1-9 H</td>
                        <td colspan="2">1-6 oU Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Jacksonville •</td>
                        <td>9/24</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">PITTSBURGH</td>
                        <td>10/1</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2">0-4 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Atlanta</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-0 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Carolina</td>
                        <td>10/29</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2">0-4 ATS Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 Ou Game 8</td>

                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-6 oU Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">ARIZONA</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">0-4 oU Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">JACKSONVILLE •</td>
                        <td>11/26</td>
                        <td colspan="2">^3-1 L4</td>
                        <td colspan="2">2-8 oU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">DENVER</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-6 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Jets</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-5 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tennessee •</td>
                        <td>12/16</td>
                        <td colspan="2">4-1 L5</td>
                        <td colspan="2">4-1 ATS Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">CLEVELAND</td>
                        <td>12/24</td>
                        <td colspan="2">5-1 L6</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">TENNESSEE •</td>
                        <td>12/31</td>
                        <td colspan="2">^4-1 L5 / 7-3 H</td>
                        <td colspan="2">2-6 oU Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Indianapolis •</td>
                        <td>1/7</td>
                        <td colspan="2">^3-7 L10</td>
                        <td colspan="2">2-0 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="pure-dark-purple-with-crimson-red-solid-table">
            <div class="border-pure-dark-purple-with-crimson-red-solid-header">
                <h6>TEXANS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 2-6 • AWAY: 4-3 • FAVS: 0-3 • DOGS: 6-6</h6>
            </div>

            <div class="tendencies-pure-dark-purple-with-crimson-red-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/HOUSTON TEXANS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>TEXANS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-0 favs vs Ndiv w/ rvng</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-10 vs foe off SUATS win</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-7 off SU loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-6 home w/ revenge</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-pure-dark-purple-with-crimson-red-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>TEXANS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between">
                <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-border">
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>14-20</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>3-8</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>11-12</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>11-14</h6>
                    </div>
                </div>
                <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-border">
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>15-15</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>1-2</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>14-13</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>12-11</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>6-16</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>6-3</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>11-10</h6>
                    </div>
                    <div class="tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>3-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-pure-dark-purple-with-crimson-red-solid-header">
                <h6>TEXANS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-pure-dark-purple-with-crimson-red-solid-header-between mt-2">
                    <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white">
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>1-2</h6>
                        </div>
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-3</h6>
                        </div>
                    </div>
                    <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white">
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-1</h6>
                        </div>
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>7-3</h6>
                        </div>
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-1</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>7-14</h6>
                        </div>
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>1-2</h6>
                        </div>
                        <div class="border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>9-11</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-pure-slight-blue-with-slight-grey-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #00427E;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-pure-slight-blue-with-slight-grey-outline-header h6 { 
                font-size: 10px;
                color: #00427E;
                font-weight: 800;
            }

            .border-pure-slight-blue-with-slight-grey-outline-header small { 
                font-size: 80% !important;
            }

            .pure-slight-blue-with-slight-grey-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .pure-slight-blue-with-slight-grey-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .pure-slight-blue-with-slight-grey-table thead tr { 
                background-color: #B1BAC0;
                border-bottom: 1px solid #000;
                color: white;
            }

            .pure-slight-blue-with-slight-grey-table table tbody tr .first-column {
                padding: 3px;
                background-color: transparent;
                border-bottom: 1px solid #AFBFCE;
                color: #00427E;
            }

            .pure-slight-blue-with-slight-grey-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .pure-slight-blue-with-slight-grey-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-pure-slight-blue-with-slight-grey-solid-header { 
                background-color: #00427E;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .pure-slight-blue-with-slight-grey-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-pure-slight-blue-with-slight-grey-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-pure-slight-blue-with-slight-grey-wrapper .outline-tendencies {
                background-color: #B1BAC0;
                border: 2px solid  #00427E;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-pure-slight-blue-with-slight-grey-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #fff;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-pure-slight-blue-with-slight-grey-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-pure-slight-blue-with-slight-grey-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-pure-slight-blue-with-slight-grey-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="pure-slight-blue-with-slight-grey-table">
            <div class="border-pure-slight-blue-with-slight-grey-outline-header">
                <div>
                    <h6>RUSH: 110</h6>
                    <h6>OYPR: 4.3</h6>
                    <h6>PASS: 202</h6>
                </div>
    
                <div>
                    <h6>INDIANAPOLIS COLTS • AFC SOUTH</h6>
                    <small>2022 • 4-12 | 3rd • 2023 Win Total: 6.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 124</h6>
                    <h6>DYPR: 4.1</h6>
                    <h6>PASS: 210</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">JACKSONVILLE •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">JACKSONVILLE •</td>
                        <td>9/10</td>
                        <td colspan="2">1-6 L7</td>
                        <td colspan="2">0-8 ATS Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Houston •</td>
                        <td>9/17</td>
                        <td colspan="2">7-3 L10 / 9-1 A</td>
                        <td colspan="2">5-1 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Baltimore</td>
                        <td>9/24</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">6-1 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA RAMS</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        <td colspan="2">2-6 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">TENNESSEE •</td>
                        <td>10/8</td>
                        <td colspan="2">0-5 L5</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Jacksonville •</td>
                        <td>10/15</td>
                        <td colspan="2">^1-6 L7 / 2-7 A</td>
                        <td colspan="2">8-1 Ou Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">CLEVELAND</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 SU Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ORLEANS</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Carolina</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">6-2 ATS Game 9</td>

                    </tr>
                    <tr>
                        <td class="first-column">n New England *</td>
                        <td>11/12</td>
                        <td colspan="2">0-4 L4A</td>
                        
                        <td colspan="2">7-1 ATS Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">TAMPA BAY</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        <td colspan="2">2-7 oU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tennessee •</td>
                        <td>12/3</td>
                        <td colspan="2">^0-5 L5</td>
                        <td colspan="2">1-5 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cincinnati</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">PITTSBURGH S•</td>
                        <td>12/16</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2">1-11 oU Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">@Atlanta</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-3 oU Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">LAS VEGAS</td>
                        <td>12/31</td>
                        <td colspan="2">0-3 L3H</td>
                        <td colspan="2">0-4 ATS Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">HOUSTON •</td>
                        <td>1/7</td>
                        <td colspan="2">^7-3 L10</td>
                        <td colspan="2">0-2 ATS Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="pure-slight-blue-with-slight-grey-solid-table">
            <div class="border-pure-slight-blue-with-slight-grey-solid-header">
                <h6>COLTS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 5-3 • AWAY: 3-5 • FAVS: 4-5 • DOGS: 4-3</h6>
            </div>

            <div class="tendencies-pure-slight-blue-with-slight-grey-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/INDIANAPOLIS COLTS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>COLTS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-1 HD’s off loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>13-3 vs Ndiv off SuATS loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>10-3 off div game</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-2 home off SuATS loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-pure-slight-blue-with-slight-grey-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>COLTS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between">
                <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-border">
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>14-19</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>11-15</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>3-4</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>8-16</h6>
                    </div>
                </div>
                <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-border">
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>18-15</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>5-5</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>12-8</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>13-12</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>10-12</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>4-6</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>12-9</h6>
                    </div>
                    <div class="tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>6-3</h6>
                    </div>
                </div>
            </div>

            <div class="border-pure-slight-blue-with-slight-grey-solid-header">
                <h6>COLTS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-pure-slight-blue-with-slight-grey-solid-header-between mt-2">
                    <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white">
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-7</h6>
                        </div>
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>0-1</h6>
                        </div>
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>2-3</h6>
                        </div>
                    </div>
                    <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white">
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>2-5</h6>
                        </div>
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>2-2</h6>
                        </div>
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>2-4</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>13-9</h6>
                        </div>
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>2-3</h6>
                        </div>
                        <div class="border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>14-6</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--##########################################################################################-->
        <style>
            .border-golden-with-blue-green-black-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #9F792C;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-golden-with-blue-green-black-outline-header h6 { 
                font-size: 10px;
                color: #000;
                font-weight: 800;
            }

            .border-golden-with-blue-green-black-outline-header small { 
                font-size: 80% !important;
            }

            .golden-with-blue-green-black-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .golden-with-blue-green-black-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .golden-with-blue-green-black-table thead tr { 
                background-color: #00839C;
                border-bottom: 1px solid #000;
                color: white;
            }

            .golden-with-blue-green-black-table table tbody tr .first-column {
                padding: 3px;
                background-color: #9F792C;
                border-bottom: 1px solid #AFBFCE;
                color: white;
            }

            .golden-with-blue-green-black-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .golden-with-blue-green-black-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-golden-with-blue-green-black-solid-header { 
                background-color: #9F792C;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .golden-with-blue-green-black-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-golden-with-blue-green-black-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-golden-with-blue-green-black-wrapper .outline-tendencies {
                background-color: #00839C;
                border: 2px solid  #000;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-golden-with-blue-green-black-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #fff;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-golden-with-blue-green-black-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-golden-with-blue-green-black-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-golden-with-blue-green-black-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-golden-with-blue-green-black-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-golden-with-blue-green-black-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-golden-with-blue-green-black-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-golden-with-blue-green-black-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-golden-with-blue-green-black-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-golden-with-blue-green-black-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-golden-with-blue-green-black-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="golden-with-blue-green-black-table">
            <div class="border-golden-with-blue-green-black-outline-header">
                <div>
                    <h6>RUSH: 125</h6>
                    <h6>OYPR: 4.9</h6>
                    <h6>PASS: 234</h6>
                </div>
    
                <div>
                    <h6>JACKSONVILLE JAGUARS • AFC EAST</h6>
                    <small>2022 • 9-8 | 1st • 2023 Win Total: 9.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 114</h6>
                    <h6>DYPR: 4.1</h6>
                    <h6>PASS: 238</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Indianapolis •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Indianapolis •</td>
                        <td>9/10</td>
                        <td colspan="2">6-1 L7</td>
                        <td colspan="2">4-0 Ou Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">KANSAS CITY</td>
                        <td>9/17</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2">4-1 ATS Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">HOUSTON •</td>
                        <td>9/24</td>
                        <td colspan="2">1-3 L4</td>
                        
                        <td colspan="2">1-4 oU Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">n Atlanta *</td>
                        <td>10/1</td>
                        <td colspan="2">0-3 L3.</td>
                        <td colspan="2">6-1 Ou Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">n Buffalo **</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-5 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">@INDIANAPOLIS •</td>
                        <td>10/15</td>
                        <td colspan="2">^6-1 L7 / 7-2 H</td>
                        <td colspan="2">1-4 oU Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New Orleans T</td>
                        <td>10/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 oU Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Pittsburgh</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>

                    </tr>
                    <tr>
                        <td class="first-column">SAN FRANCISCO</td>
                        <td>11/12</td>
                        <td colspan="2">0-3 L3.</td>
                        
                        <td colspan="2">0-4 oU Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">TENNESSEE •</td>
                        <td>11/19</td>
                        <td colspan="2">1-4 L5</td>
                        
                        <td colspan="2">1-7 oU Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Houston •</td>
                        <td>11/26</td>
                        <td colspan="2">^1-3 L4</td>
                        <td colspan="2">7-1 Ou Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">CINCINNATI M</td>
                        <td>12/4</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2">1-5 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cleveland</td>
                        <td>12/10</td>
                        <td colspan="2">4-0 L4</td>
                        
                        <td colspan="2">1-4 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">BALTIMORE</td>
                        <td>12/17</td>
                        <td colspan="2">4-1-1 L6</td>
                        <td colspan="2"></td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">@Tampa Bay</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA</td>
                        <td>12/31</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tennessee •</td>
                        <td>1/7</td>
                        <td colspan="2">^1-4 L5</td>
                        <td colspan="2">0-2 oU Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="golden-with-blue-green-black-solid-table">
            <div class="border-golden-with-blue-green-black-solid-header">
                <h6>JAGUARS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-4 • AWAY: 5-4 • FAVS: 0-2 • DOGS: 8-6</h6>
            </div>

            <div class="tendencies-golden-with-blue-green-black-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/JACKSONVILLE JAGUARS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>JAGUARS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-6 division favs</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-6 vs foe off BB wins</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-6 A off SUATS loss w/ rvg</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>7-0 Ou dogs</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-golden-with-blue-green-black-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>JAGUARS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-golden-with-blue-green-black-wrapper-table-between">
                <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-border">
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>13-18</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>1-6</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>12-12</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>12-10</h6>
                    </div>
                </div>
                <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-border">
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>15-19</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>2-1</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>13-18</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>13-12</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>9-14</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>2-3</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>13-8</h6>
                    </div>
                    <div class="tendecies-golden-with-blue-green-black-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>2-7</h6>
                    </div>
                </div>
            </div>

            <div class="border-golden-with-blue-green-black-solid-header">
                <h6>JAGUARS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-golden-with-blue-green-black-solid-header-between mt-2">
                    <div class="border-golden-with-blue-green-black-solid-header-between-white">
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>0-3</h6>
                        </div>
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>6-2</h6>
                        </div>
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>4-4</h6>
                        </div>
                    </div>
                    <div class="border-golden-with-blue-green-black-solid-header-between-white">
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>1-1</h6>
                        </div>
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>5-5</h6>
                        </div>
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>5-3</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>8-14</h6>
                        </div>
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>2-5</h6>
                        </div>
                        <div class="border-golden-with-blue-green-black-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>8-13</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-crimson-dark-bluey-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #002A5C;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-crimson-dark-bluey-outline-header h6 { 
                font-size: 10px;
                color: crimson;
                font-weight: 800;
            }

            .border-crimson-dark-bluey-outline-header small { 
                font-size: 80% !important;
            }

            .crimson-dark-bluey-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .crimson-dark-bluey-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .crimson-dark-bluey-table thead tr { 
                background-color: crimson;
                border-bottom: 1px solid #000;
                color: white;
            }

            .crimson-dark-bluey-table table tbody tr .first-column {
                padding: 3px;
                background-color: #9F792C;
                border-bottom: 1px solid #002A5C;
                color: white;
            }

            .crimson-dark-bluey-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .crimson-dark-bluey-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-crimson-dark-bluey-solid-header { 
                background-color: #002A5C;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .crimson-dark-bluey-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-crimson-dark-bluey-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-crimson-dark-bluey-wrapper .outline-tendencies {
                background-color: #4495D1;
                border: 2px solid  crimson;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-crimson-dark-bluey-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #fff;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-crimson-dark-bluey-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-crimson-dark-bluey-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-crimson-dark-bluey-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-crimson-dark-bluey-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-crimson-dark-bluey-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-crimson-dark-bluey-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-crimson-dark-bluey-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-crimson-dark-bluey-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-crimson-dark-bluey-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-crimson-dark-bluey-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="crimson-dark-bluey-table">
            <div class="border-crimson-dark-bluey-outline-header">
                <div>
                    <h6>RUSH: 125</h6>
                    <h6>OYPR: 4.4</h6>
                    <h6>PASS: 171</h6>
                </div>
    
                <div>
                    <h6>TENNESSEE TITANS • AFC SOUTH</h6>
                    <small>2022 • 7-10 | 2nd • 2023 Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 77</h6>
                    <h6>DYPR: 3.4</h6>
                    <h6>PASS: 275</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@@New Orleans</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New Orleans</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">LA CHARGERS</td>
                        <td>9/17</td>
                        <td colspan="2">1-1-3 L5</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Cleveland</td>
                        <td>9/24</td>
                        <td colspan="2">1-4 L5</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CINCINNATI</td>
                        <td>10/1</td>
                        <td colspan="2">0-5 L5 / 0-3 L3H</td>
                        <td colspan="2">4-1 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Indianapolis •</td>
                        <td>10/8</td>
                        <td colspan="2">5-0 L5</td>
                        <td colspan="2">3-0 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">n BALTIMORE *</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-3 oU Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">ATLANTA</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-5 oU Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Pittsburgh T</td>
                        <td>11/2</td>
                        <td colspan="2">0-3 L3</td>
                        
                        <td colspan="2">7-0 ATS Game 8</td>

                    </tr>
                    <tr>
                        <td class="first-column">@Tampa Bay</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Jacksonville •</td>
                        <td>11/19</td>
                        <td colspan="2">4-1 L5</td>
                        
                        <td colspan="2">6-1 Ou Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">CAROLINA</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-3 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">INDIANAPOLIS •</td>
                        <td>12/3</td>
                        <td colspan="2">^5-0 L5</td>
                        <td colspan="2">8-1 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami M</td>
                        <td>12/11</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">HOUSTON •</td>
                        <td>12/17</td>
                        <td colspan="2">1-4 L5</td>
                        <td colspan="2">1-4 oU Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">SEATTLE</td>
                        <td>12/24</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2">2-11 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Houston •</td>
                        <td>12/31</td>
                        <td colspan="2">^1-4 L5 / 3-7 A</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">JACKSONVILLE •</td>
                        <td>1/7</td>
                        <td colspan="2">^4-1 L5</td>
                        <td colspan="2"></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="crimson-dark-bluey-solid-table">
            <div class="border-crimson-dark-bluey-solid-header">
                <h6>TITANS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-4 • AWAY: 4-5 • FAVS: 1-8 • DOGS: 6-1</h6>
            </div>

            <div class="tendencies-crimson-dark-bluey-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/TENNESSEE TITANS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>TITANS JETS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-1 dogs</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>10-2 dogs vs revenge</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-10 favs</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-10 favs</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-crimson-dark-bluey-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>TITANS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-crimson-dark-bluey-wrapper-table-between">
                <div class="tendecies-crimson-dark-bluey-wrapper-table-between-border">
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>16-18</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>10-13</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>6-4</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>12-13</h6>
                    </div>
                </div>
                <div class="tendecies-crimson-dark-bluey-wrapper-table-between-border">
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>20-15</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>7-7</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>13-8</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>15-11</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>11-11</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>5-5</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>10-12</h6>
                    </div>
                    <div class="tendecies-crimson-dark-bluey-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>9-2</h6>
                    </div>
                </div>
            </div>

            <div class="border-crimson-dark-bluey-solid-header">
                <h6>TITANS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-crimson-dark-bluey-solid-header-between mt-2">
                    <div class="border-crimson-dark-bluey-solid-header-between-white">
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>5-6</h6>
                        </div>
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>0-0</h6>
                        </div>
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>1-2</h6>
                        </div>
                    </div>
                    <div class="border-crimson-dark-bluey-solid-header-between-white">
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>5-3</h6>
                        </div>
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>4-0</h6>
                        </div>
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>4-1</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>13-10</h6>
                        </div>
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>2-1</h6>
                        </div>
                        <div class="border-crimson-dark-bluey-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>11-11</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!--##########################################################################################-->
        <style>
            .border-crimson-orange-with-darky-blue-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #002A5C;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-crimson-orange-with-darky-blue-outline-header h6 { 
                font-size: 10px;
                color: #F05622;
                font-weight: 800;
            }

            .border-crimson-orange-with-darky-blue-outline-header small { 
                font-size: 80% !important;
            }

            .crimson-orange-with-darky-blue-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .crimson-orange-with-darky-blue-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .crimson-orange-with-darky-blue-table thead tr { 
                background-color: #002A5C;
                border-bottom: 1px solid #000;
                color: white;
            }

            .crimson-orange-with-darky-blue-table table tbody tr .first-column {
                padding: 3px;
                background-color: #F05622;
                border-bottom: 1px solid #002A5C;
                color: white;
            }

            .crimson-orange-with-darky-blue-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .crimson-orange-with-darky-blue-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-crimson-orange-with-darky-blue-solid-header { 
                background-color: #002A5C;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .crimson-orange-with-darky-blue-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-crimson-orange-with-darky-blue-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-crimson-orange-with-darky-blue-wrapper .outline-tendencies {
                background-color: #F05622;
                border: 2px solid  #002A5C;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-crimson-orange-with-darky-blue-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: #fff;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-crimson-orange-with-darky-blue-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-crimson-orange-with-darky-blue-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-crimson-orange-with-darky-blue-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-crimson-orange-with-darky-blue-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-crimson-orange-with-darky-blue-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-crimson-orange-with-darky-blue-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-crimson-orange-with-darky-blue-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-crimson-orange-with-darky-blue-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="crimson-orange-with-darky-blue-table">
            <div class="border-crimson-orange-with-darky-blue-outline-header">
                <div>
                    <h6>RUSH: 114</h6>
                    <h6>OYPR: 4.4</h6>
                    <h6>PASS: 211</h6>
                </div>
    
                <div>
                    <h6>DENVER BRONCOS • AFC WEST</h6>
                    <small>2022 • 5-12 | 4th • Win Total: 8.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 110</h6>
                    <h6>DYPR: 4.3</h6>
                    <h6>PASS: 210</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">LAS VEGAS •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">LAS VEGAS •</td>
                        <td>9/10</td>
                        <td colspan="2">0-4 L4</td>
                        <td colspan="2">0-4 oU Game 1</td>
                    </tr>
                    <tr>
                        <td class="first-column">WASHINGTON</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 oU Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami</td>
                        <td>9/24</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Chicago</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NY JETS</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Kansas City • T</td>
                        <td>10/12</td>
                        <td colspan="2">3-0 L3</td>
                        <td colspan="2">1-6 oU Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">KANSAS CITY •</td>
                        <td>10/29</td>
                        <td colspan="2">^3-0 L3</td>
                        <td colspan="2">4-1 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>

                    </tr>
                    <tr>
                        <td class="first-column">@Buffalo M</td>
                        <td>11/13</td>
                        <td colspan="2">0-4 L4</td>
                        
                        <td colspan="2">1-4 Ou Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-9 oU Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">CLEVELAND</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-5 oU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Houston</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">13-2 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA CHARGERS •</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-0 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Detroit S</td>
                        <td>12/16</td>
                        <td colspan="2">3-0L3</td>
                        <td colspan="2">1-4 ATS Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">NEW ENGLAND</td>
                        <td>12/24</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-8 ATS Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA CHARGERS •</td>
                        <td>12/31</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Las Vegas •</td>
                        <td>1/7</td>
                        <td colspan="2">^0-4 L4</td>
                        <td colspan="2">2-0 Ou Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="crimson-orange-with-darky-blue-solid-table">
            <div class="border-crimson-orange-with-darky-blue-solid-header">
                <h6>BRONCOS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 4-4 • AWAY: 4-4 • FAVS: 3-5 • DOGS: 5-3</h6>
            </div>

            <div class="tendencies-crimson-orange-with-darky-blue-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/DENVER BRONCOS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>BRONCOS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-1 off SuATS away win</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>11-3 vs NDiv off loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-5 favs after Raiders</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-9 oU home games</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-crimson-orange-with-darky-blue-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>BRONCOS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between">
                <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-border">
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>17-16</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>6-10</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>11-6</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>11-13</h6>
                    </div>
                </div>
                <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-border">
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>15-17</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>2-5</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>13-12</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>11-12</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>12-11</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>4-5</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>9-10</h6>
                    </div>
                    <div class="tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>5-4</h6>
                    </div>
                </div>
            </div>

            <div class="border-crimson-orange-with-darky-blue-solid-header">
                <h6>BRONCOS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-crimson-orange-with-darky-blue-solid-header-between mt-2">
                    <div class="border-crimson-orange-with-darky-blue-solid-header-between-white">
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>0-4</h6>
                        </div>
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>6-2</h6>
                        </div>
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>4-6</h6>
                        </div>
                    </div>
                    <div class="border-crimson-orange-with-darky-blue-solid-header-between-white">
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>0-2</h6>
                        </div>
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>4-6</h6>
                        </div>
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>4-5</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>8-15</h6>
                        </div>
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>3-3</h6>
                        </div>
                        <div class="border-crimson-orange-with-darky-blue-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>12-8</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <!--##########################################################################################-->
        <style>
            .border-crimson-yellow-crimson-red-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #FFC20E;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-crimson-yellow-crimson-red-outline-header h6 { 
                font-size: 10px;
                color: crimson;
                font-weight: 800;
            }

            .border-crimson-yellow-crimson-red-outline-header small { 
                font-size: 80% !important;
            }

            .crimson-yellow-crimson-red-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .crimson-yellow-crimson-red-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .crimson-yellow-crimson-red-table thead tr { 
                background-color: #FFC20E;
                border-bottom: 1px solid #000;
                color: white;
            }

            .crimson-yellow-crimson-red-table table tbody tr .first-column {
                padding: 3px;
                background-color: crimson;
                border-bottom: 1px solid #002A5C;
                color: white;
            }

            .crimson-yellow-crimson-red-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .crimson-yellow-crimson-red-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-crimson-yellow-crimson-red-solid-header { 
                background-color: crimson;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .crimson-yellow-crimson-red-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-crimson-yellow-crimson-red-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-crimson-yellow-crimson-red-wrapper .outline-tendencies {
                background-color: transparent;
                border: 2px solid  #FFC20E;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-crimson-yellow-crimson-red-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: crimson;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-crimson-yellow-crimson-red-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-crimson-yellow-crimson-red-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-crimson-yellow-crimson-red-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-crimson-yellow-crimson-red-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-crimson-yellow-crimson-red-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-crimson-yellow-crimson-red-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-crimson-yellow-crimson-red-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-crimson-yellow-crimson-red-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="crimson-yellow-crimson-red-table">
            <div class="border-crimson-yellow-crimson-red-outline-header">
                <div>
                    <h6>RUSH: 116</h6>
                    <h6>OYPR: 4.7</h6>
                    <h6>PASS: 289</h6>
                </div>
    
                <div>
                    <h6>KANSAS CITY CHIEFS • AFC WEST</h6>
                    <small>2022 • 14-3 | 1st • Win Total: 11.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 108</h6>
                    <h6>DYPR: 4.4</h6>
                    <h6>PASS: 225</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">DETROIT T</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">DETROIT T</td>
                        <td>9/10</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Jacksonville</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO</td>
                        <td>9/24</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">4-0 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">@NY Jets</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Minnesota</td>
                        <td>10/8</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2">0-4 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">DENVER • T</td>
                        <td>10/12</td>
                        <td colspan="2">1-5 L6 / 3-7 H</td>
                        <td colspan="2">2-8 oU Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA CHARGERS •</td>
                        <td>10/22</td>
                        <td colspan="2">^0-3 L3</td>
                        
                        <td colspan="2">4-1 ATS Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Denver •</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 ATS Game 8</td>
                    </tr>
                    <tr>
                        <td class="first-column">n MIAMI *</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">5-0 SU Game 9</td>

                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>11/12</td>
                        <td colspan="2">4-0 L4</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">PHILADELPHIA M</td>
                        <td>11/20</td>
                        <td colspan="2">3-1 L4</td>
                        
                        <td colspan="2">1-6 ATS Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">Las Vegas •</td>
                        <td>11/26</td>
                        <td colspan="2">0-3 L3</td>
                        <td colspan="2">0-4 oU Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Green Bay</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 oU Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">BUFFALO</td>
                        <td>12/10</td>
                        <td colspan="2">4-1 L5</td>
                        
                        <td colspan="2">4-1 Ou Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New England M</td>
                        <td>12/18</td>
                        <td colspan="2">^3-1 L4 / 7-3 H</td>
                        <td colspan="2">4-1 Ou Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">LAS VEGAS • M</td>
                        <td>12/25</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">CINCINNATI</td>
                        <td>12/31</td>
                        <td colspan="2">^1-5 L6 / 7-2 A</td>
                        <td colspan="2">6-1 Ou Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Chargers •</td>
                        <td>1/7</td>
                        <td colspan="2">1-5 L6H</td>
                        <td colspan="2">2-0 Ou Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="crimson-yellow-crimson-red-solid-table">
            <div class="border-crimson-yellow-crimson-red-solid-header">
                <h6>CHIEFS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 3-3 • AWAY: 6-4 • FAVS: 7-7 • DOGS: 2-0</h6>
            </div>

            <div class="tendencies-crimson-yellow-crimson-red-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/KANSAS CITY CHIEFS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>CHIEFS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-1 vs NFC foes</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>9-2 vs AFC East</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>1-5 favs off win</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>14-4 Ou vs NDiv foes</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-crimson-yellow-crimson-red-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>CHIEFS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between">
                <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-border">
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>21-21</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>20-18</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>1-3</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>17-16</h6>
                    </div>
                </div>
                <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-border">
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>16-16</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>13-16</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>3-0</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>10-13</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>10-11</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>9-9</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>10-11</h6>
                    </div>
                    <div class="tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>4-5</h6>
                    </div>
                </div>
            </div>

            <div class="border-crimson-yellow-crimson-red-solid-header">
                <h6>CHIEFS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-crimson-yellow-crimson-red-solid-header-between mt-2">
                    <div class="border-crimson-yellow-crimson-red-solid-header-between-white">
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>5-6</h6>
                        </div>
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>0-1</h6>
                        </div>
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>0-1</h6>
                        </div>
                    </div>
                    <div class="border-crimson-yellow-crimson-red-solid-header-between-white">
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>6-5</h6>
                        </div>
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>0-0</h6>
                        </div>
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>1-1</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>14-10</h6>
                        </div>
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-0</h6>
                        </div>
                        <div class="border-crimson-yellow-crimson-red-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>16-8</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <!--##########################################################################################-->
        <style>
            .border-blue-light-gray-with-darker-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #6D8295;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-blue-light-gray-with-darker-outline-header h6 { 
                font-size: 10px;
                color: #000;
                font-weight: 800;
            }

            .border-blue-light-gray-with-darker-outline-header small { 
                font-size: 80% !important;
            }

            .blue-light-gray-with-darker-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .blue-light-gray-with-darker-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .blue-light-gray-with-darker-table thead tr { 
                background-color: #6D8295;
                border-bottom: 1px solid #000;
                color: white;
            }

            .blue-light-gray-with-darker-table table tbody tr .first-column {
                padding: 3px;
                background-color: #000;
                border-bottom: 1px solid #002A5C;
                color: white;
            }

            .blue-light-gray-with-darker-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .blue-light-gray-with-darker-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-blue-light-gray-with-darker-solid-header { 
                background-color: #000;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .blue-light-gray-with-darker-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-blue-light-gray-with-darker-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-blue-light-gray-with-darker-wrapper .outline-tendencies {
                background-color: #6D8295;
                border: 2px solid  #000;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-blue-light-gray-with-darker-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: white;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-blue-light-gray-with-darker-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-blue-light-gray-with-darker-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-blue-light-gray-with-darker-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-blue-light-gray-with-darker-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-blue-light-gray-with-darker-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-blue-light-gray-with-darker-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-blue-light-gray-with-darker-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-blue-light-gray-with-darker-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-blue-light-gray-with-darker-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-blue-light-gray-with-darker-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="blue-light-gray-with-darker-table">
            <div class="border-blue-light-gray-with-darker-outline-header">
                <div>
                    <h6>RUSH: 121</h6>
                    <h6>OYPR: 4.8</h6>
                    <h6>PASS: 231</h6>
                </div>
    
                <div>
                    <h6>LAS VEGAS RAIDERS • AFC WEST</h6>
                    <small>2022 • 6-11 | 3rd • Win Total: 7.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 123</h6>
                    <h6>DYPR: 4.5</h6>
                    <h6>PASS: 243</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">@Denver •</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Denver •</td>
                        <td>9/10</td>
                        <td colspan="2">4-0 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Buffalo</td>
                        <td>9/17</td>
                        <td colspan="2"></td>
                        <td colspan="2">1-4 oU Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">PITTSBURGH</td>
                        <td>9/24</td>
                        <td colspan="2">4-1 L5</td>
                        
                        <td colspan="2">0-6 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">@LA Chargers •</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 Ou Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">GREEN BAY M</td>
                        <td>10/9</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NEW ENGLAND</td>
                        <td>10/15</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-0 Ou Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Chicago</td>
                        <td>10/22</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Detroit M</td>
                        <td>10/30</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">NY GIANTS</td>
                        <td>11/5</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">8-2 Ou Game 9</td>

                    </tr>
                    <tr>
                        <td class="first-column">NY JETS</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Miami</td>
                        <td>11/19</td>
                        <td colspan="2">1-3-1 L5</td>
                        
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">KANSAS CITY •</td>
                        <td>11/26</td>
                        <td colspan="2">1-3 L4</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>12/3</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">MINNESOTA</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-4 ATS Game 14</td>
                    </tr>
                    <tr>
                        <td class="first-column">LA CHARGERS T</td>
                        <td>12/14</td>
                        <td colspan="2"></td>
                        <td colspan="2">6-1 ATS Game 15</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">@Kansas City • M</td>
                        <td>12/25</td>
                        <td colspan="2">^1-3 L4 / 3-7 A</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Indianapolis</td>
                        <td>12/31</td>
                        <td colspan="2">3-0 L3A</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">DENVER •</td>
                        <td>1/7</td>
                        <td colspan="2">^4-0 L4</td>
                        <td colspan="2"></td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="blue-light-gray-with-darker-solid-table">
            <div class="border-blue-light-gray-with-darker-solid-header">
                <h6>RAIDERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 4-4 • AWAY: 3-5 • FAVS: 2-3 • DOGS: 5-6</h6>
            </div>

            <div class="tendencies-blue-light-gray-with-darker-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/LAS VEGAS RAIDERS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>RAIDERS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-7 sub 500 off div game</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>0-7 favs off div game</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>4-16 vs foe off $ATS loss</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>32-12 Ou vs NDiv AFC foe</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-blue-light-gray-with-darker-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>RAIDERS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between">
                <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-border">
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>16-16</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>7-8</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>9-8</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>12-12</h6>
                    </div>
                </div>
                <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-border">
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>15-19</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>2-10</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>13-9</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>12-13</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>11-10</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>3-6</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>9-13</h6>
                    </div>
                    <div class="tendecies-blue-light-gray-with-darker-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>5-4</h6>
                    </div>
                </div>
            </div>

            <div class="border-blue-light-gray-with-darker-solid-header">
                <h6>RAIDERS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-blue-light-gray-with-darker-solid-header-between mt-2">
                    <div class="border-blue-light-gray-with-darker-solid-header-between-white">
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>3-1</h6>
                        </div>
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>5-3</h6>
                        </div>
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>4-3</h6>
                        </div>
                    </div>
                    <div class="border-blue-light-gray-with-darker-solid-header-between-white">
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>1-1</h6>
                        </div>
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>6-4</h6>
                        </div>
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>2-3</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>11-11</h6>
                        </div>
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-1</h6>
                        </div>
                        <div class="border-blue-light-gray-with-darker-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>9-12</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>




         <!--##########################################################################################-->
         <style>
            .border-yellow-orange-with-blueish-outline-header { 
                display: flex;
                justify-content: space-between;
                border: 1px solid #FFC20E;
                border-radius: 15px;
                padding: 0px 8px;
                text-align: center;
            }

            .border-yellow-orange-with-blueish-outline-header h6 { 
                font-size: 10px;
                color: #0080C6;
                font-weight: 800;
            }

            .border-yellow-orange-with-blueish-outline-header small { 
                font-size: 80% !important;
            }

            .yellow-orange-with-blueish-table th{ 
                font-size: 9px;
                white-space: nowrap;
            }

            .yellow-orange-with-blueish-table table { 
                margin-top: 0.25rem;
                border: 2px solid #000000;
            }

            .yellow-orange-with-blueish-table thead tr { 
                background-color: #0080C6;
                border-bottom: 1px solid #000;
                color: white;
            }

            .yellow-orange-with-blueish-table table tbody tr .first-column {
                padding: 3px;
                background-color: #FFC20E;
                border-bottom: 1px solid #0080C6;
                color: white;
            }

            .yellow-orange-with-blueish-table table tbody tr {
                border-bottom: 1px solid #AFBFCE;
            }

            .yellow-orange-with-blueish-table table tbody tr td {
                font-size: 10px;
                font-weight: 800;
                white-space: nowrap;
                text-align: center;
    padding: 0px 8px !important;
            }

            .border-yellow-orange-with-blueish-solid-header { 
                background-color: #0080C6;
                border-radius: 10px;
                padding: 6px;
                color: white;
                margin-inline: auto;
            }

            .yellow-orange-with-blueish-solid-table h6{
                text-align: center;
                font-size: 10px;
                font-weight: 700;
            }

            .tendencies-yellow-orange-with-blueish-wrapper {
                display: flex;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
            }

            .tendencies-yellow-orange-with-blueish-wrapper .outline-tendencies {
                background-color: #FFC20E;
                border: 2px solid  #0080C6;
                border-radius: 15px;
                padding: 0.1rem 0.5rem;
            }

            .tendencies-yellow-orange-with-blueish-wrapper .outline-tendencies h6 {
                font-size: 12px;
                text-transform: uppercase;
                color: white;
                font-weight: 800;
            }

            .tendecies-score-data-flex { 
                display: flex;
                justify-content: space-between;
            }

            .tendecies-score-data-flex h6 {
                font-size: 10px;
                font-weight: 800;
                color: #111705;
                margin-top: 4px; 
            } 

            .tendecies-yellow-orange-with-blueish-wrapper-table-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
                margin: 0.5rem 0 1rem;
            }

            .tendecies-yellow-orange-with-blueish-wrapper-table-between-border { 
                border-right: 1px solid #000;
                /* padding-inline: .5rem; */
            }

            .tendecies-yellow-orange-with-blueish-wrapper-table-between div {
                padding-inline: 5px;
            }

            .tendecies-yellow-orange-with-blueish-wrapper-table-between-inside { 
                display: flex;
                gap: 10px;
            }

            .tendecies-yellow-orange-with-blueish-wrapper-table-between-inside h6 {
                font-size: 10px;
                font-weight: 800;
                text-align: left;
            }

            .border-yellow-orange-with-blueish-solid-header-between { 
                display: flex;
                justify-content: center;
                /* padding-inline: 20px; */
            }

            .border-yellow-orange-with-blueish-solid-header-between div {
                padding-inline: 5px;
            } 

            .border-yellow-orange-with-blueish-solid-header-between-white {
                border-right: 1px solid #fff;
                /* padding-right: 3rem; */
            } 

            .border-yellow-orange-with-blueish-solid-header-between-white-inside {
                display: flex;
                gap: 10px;
            }
            
            .border-yellow-orange-with-blueish-solid-header-between-white-inside h6 { 
                font-size: 10px;
                font-weight: 800;
                color: white;
            }
        </style>

        <!--GREEN GREEN TABLE OUTLINE COLOR-->
        <div class="yellow-orange-with-blueish-table">
            <div class="border-yellow-orange-with-blueish-outline-header">
                <div>
                    <h6>RUSH: 88</h6>
                    <h6>OYPR: 3.7</h6>
                    <h6>PASS: 269</h6>
                </div>
    
                <div>
                    <h6>LOS ANGELES CHARGERS • AFC WEST</h6>
                    <small>2022 • 10-7 | 2nd • Win Total: 9.5</small>
                </div>
    
                <div>
                    <h6>RUSH: 144</h6>
                    <h6>DYPR: 5.4</h6>
                    <h6>PASS: 204</h6>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>SITE/FOE</th>
                        <th>DATE</th>
                        <th>SU</th>
                        <th>PF-PA ROLE</th>
                        <th>ROLE</th>
                        <th>OU RESULTS</th>

                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="first-column">MIAMI</td>
                        <td>9/10</td>
                    </tr>
                    <tr>
                        <td class="first-column">SITE/ FOE</td>
                        <td>DATE</td>
                        <td colspan="2">ATS SERIES</td>
                        
                        <td colspan="2">GAME NO. MRT</td>
                    </tr>
                    <tr>
                        <td class="first-column">MIAMI</td>
                        <td>9/10</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">@Tennessee</td>
                        <td>9/17</td>
                        <td colspan="2">1-1-3 L5</td>
                        <td colspan="2">0-4 oU Game 2</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Minnesota</td>
                        <td>9/24</td>
                        <td colspan="2">0-3 L3</td>
                        
                        <td colspan="2">1-7 ATS Game 3</td>
                    </tr>
                    <tr>
                        <td class="first-column">LAS VEGAS •</td>
                        <td>10/1</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-0 ATS Game 4</td>
                    </tr>
                    <tr>
                        <td class="first-column">OPEN DATE</td>
                        <td>10/8</td>
                        <td colspan="2"></td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td class="first-column">DALLAS M</td>
                        <td>10/16</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-1 ATS Game 5</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Kansas City •</td>
                        <td>10/22</td>
                        <td colspan="2">5-1 L6</td>
                        
                        <td colspan="2">2-6 oU Game 6</td>
                    </tr>
                    <tr>
                        <td class="first-column">CHICAGO</td>
                        <td>10/29</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 7</td>
                    </tr>
                    <tr>
                        <td class="first-column">NY Jets M</td>
                        <td>11/6</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-1 ATS Game 8</td>

                    </tr>
                    <tr>
                        <td class="first-column">DETROIT</td>
                        <td>11/12</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">1-5 oU Game 9</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Green Bay</td>
                        <td>11/19</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">6-1 Ou Game 10</td>
                    </tr>
                    <tr>
                        <td class="first-column">BALTIMORE</td>
                        <td>11/26</td>
                        <td colspan="2"></td>
                        <td colspan="2">0-4 ATS Game 11</td>
                    </tr>
                    <tr>
                        <td class="first-column">@New England</td>
                        <td>12/3</td>
                        <td colspan="2">0-5 L5</td>
                        <td colspan="2">2-6 ATS Game 12</td>
                    </tr>
                    <tr>
                        <td class="first-column">DENVER •</td>
                        <td>12/10</td>
                        <td colspan="2"></td>
                        
                        <td colspan="2">4-0 ATS Game 13</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Las Vegas • T</td>
                        <td>12/14</td>
                        <td colspan="2"></td>
                        <td colspan="2">4-1 Ou Game 14</td>
                    </tr>
                    
                    <tr>
                        <td class="first-column">BUFFALO S</td>
                        <td>12/23</td>
                        <td colspan="2">3-1 L4</td>
                        <td colspan="2">1-7 oU Game 15</td>
                    </tr>
                    <tr>
                        <td class="first-column">@Denver •</td>
                        <td>12/31</td>
                        <td colspan="2"></td>
                        <td colspan="2">5-1 ATS Game 16</td>
                    </tr>
                    <tr>
                        <td class="first-column">KANSAS CITY •</td>
                        <td>1/7</td>
                        <td colspan="2">^5-1 L6 / 7-2 H</td>
                        <td colspan="2">2-0 Ou Game 17</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!--### GREEN GREEN TABLE SOLID COLOR-->
        <div class="yellow-orange-with-blueish-solid-table">
            <div class="border-yellow-orange-with-blueish-solid-header">
                <h6>CHARGERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                <h6>HOME: 4-4 • AWAY: 6-1 • FAVS: 5-4 • DOGS: 5-0</h6>
            </div>

            <div class="tendencies-yellow-orange-with-blueish-wrapper">
                <div>
                    <img src="{{ asset('img/helmets/LOS ANGELES CHARGERS.png') }}" width="175" height="175" class="img-fluid" alt="">
                </div>
                <div class="outline-tendencies-wrapper">
                    <div class="outline-tendencies">
                        <h6>CHARGERS Q1 TENDENCIES</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-0 vs AFC East w/ rvng</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-0 away off home</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>5-1 Game One vs NDiv</h6>
                        <h6>( 0-0 )</h6>
                    </div>

                    <div class="tendecies-score-data-flex">
                        <h6>2-8 vs NFC foes</h6>
                        <h6>( 0-0 )</h6>
                    </div>
                </div>
            </div>

            <div class="tendencies-yellow-orange-with-blueish-wrapper">
                <div class="outline-tendencies w-100">
                    <h6>CHARGERS ATS RESULTS VS ALL FOES SINCE 2019</h6>
                </div>
            </div>

            <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between">
                <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-border">
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>Home</h6>
                        <h6>14-17</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>H Fav</h6>
                        <h6>10-14</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>H Dog</h6>
                        <h6>4-3</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>H Conf</h6>
                        <h6>10-12</h6>
                    </div>
                </div>
                <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-border">
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>Away</h6>
                        <h6>16-14</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>A Fav</h6>
                        <h6>7-8</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>A Dog</h6>
                        <h6>9-5</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>A Conf</h6>
                        <h6>9-12</h6>
                    </div>
                </div>
                <div class="">
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>Hm off Away</h6>
                        <h6>9-11</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>2nd BB Home</h6>
                        <h6>2-6</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>Aw off Home</h6>
                        <h6>11-11</h6>
                    </div>
                    <div class="tendecies-yellow-orange-with-blueish-wrapper-table-between-inside">
                        <h6>2nd BB Away</h6>
                        <h6>4-2</h6>
                    </div>
                </div>
            </div>

            <div class="border-yellow-orange-with-blueish-solid-header">
                <h6>CHARGERS DIVISION DATA SINCE 2019</h6>
                

                <div class="border-yellow-orange-with-blueish-solid-header-between mt-2">
                    <div class="border-yellow-orange-with-blueish-solid-header-between-white">
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>H Favs</h6>
                            <h6>4-3</h6>
                        </div>
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>H Dogs</h6>
                            <h6>2-2</h6>
                        </div>
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>H vRvg</h6>
                            <h6>5-2</h6>
                        </div>
                    </div>
                    <div class="border-yellow-orange-with-blueish-solid-header-between-white">
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>A Favs</h6>
                            <h6>1-5</h6>
                        </div>
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>A Dogs</h6>
                            <h6>4-2</h6>
                        </div>
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>A wRvg1</h6>
                            <h6>3-3</h6>
                        </div>
                    </div>
                    <div class="">
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>Before Div</h6>
                            <h6>12-9</h6>
                        </div>
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>2nd BB Div</h6>
                            <h6>4-5</h6>
                        </div>
                        <div class="border-yellow-orange-with-blueish-solid-header-between-white-inside">
                            <h6>After Div</h6>
                            <h6>8-13</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <style>
        .tablewrapper th, .tablewrapper td{
        font-size: 12px;
            text-align: center;
            color: #717171;
            font-weight: 700;
            border:1px solid black !important;
            padding: 5px 10px 5px 10px !important;
        }

        .tablewrapper td:first-child {
            width: 150px; /* Set the desired width */
            white-space: nowrap; /* Prevent text from wrapping */
            overflow: hidden; /* Hide overflow text */
            text-overflow: ellipsis; /* Display ellipsis (...) for overflow text */
        }

        .tablewrapper td:last-child {
            width: 180px; /* Set the desired width */
            white-space: nowrap; /* Prevent text from wrapping */
            overflow: hidden; /* Hide overflow text */
            text-overflow: ellipsis; /* Display ellipsis (...) for overflow text */
        }

        .box-lightblue-tallies {
            border: 2px solid #A3B1C4;
            border-radius: 15px;
            padding: 0rem 3rem 0rem 3rem;
            margin: 1rem 0rem 1rem 0rem;
        }
    </style>


    <div class="">
        <div class="row">
          <div class="col-12 col-sm-12 col-lg-6">
                <div class="sports-data-division-wrapper">
                    <div class="sports-data-header">
                        <h2>SportsData Schedule</h2>
                    </div>
                </div>
              <div class="box-lightblue-tallies table-responsive">
                    <div class="">

                      <div class="row py-2 tablewrapper">
                      <table class="table">
                            <thead>
                              
                            <tr >
                                    <td colspan="8">NFL FOOTBALL THURSDAY 09.07.23</td>
                                </tr>
                            </thead>
                            <tbody>
                              
                            <tr>
                                    <th>08:20PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                                <tr>
                                    <td>451 Detroit Lions </td>
                                    <td>53.5 </td>
                                    <td>54</td>
                                    <td>+230 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Double Y2</td>
                                </tr>
                                <tr>
                                    <td>452 Kansas City Chiefs</td>
                                    <td>-7</td>
                                    <td>-7</td>
                                    <td>-280</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 09/29/19 KC 34 @ DET 30 DET 7.5 || O 54.5</td>
                                </tr>
                            </tbody>
                        </table>
                      </div>
                      
                    </div>
                    
                    
                    <div>
                 
                      <div class="row py-2 tablewrapper">
                      <table class="table">
                            <thead>
                            <tr >
                                    <td colspan="8">NFL FOOTBALL SUNDAY 09.10.23</td>
                                </tr>
                                <tr>
                                    <th>01:00 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>453 Carolina Panthers</td>
                                    <td>-3 </td>
                                    <td>43</td>
                                    <td>+135 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>454 Atlanta Falcons </td>
                                    <td>46.5 </td>
                                    <td>-3</td>
                                    <td>-155 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 11/10/22 ATL 15 @ CAR 25 CAR 2.5 || U 41.5</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
                   
                      <div class="row py-2 tablewrapper">
                      <table class="table">
                            <thead>
                                <tr>
                                    <th>01:00 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>455 Houston Texans</td>
                                    <td>44.5 </td>
                                    <td>44.5</td>
                                    <td>+340 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>456 Baltimore Ravens</td>
                                    <td>-9.5</td>
                                    <td>-9.5</td>
                                    <td>-430 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Double Y2</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 09/20/20 BAL 33 @ HOU 16 BAL -7.5 || U 49.5</td>
                                </tr>
                            </tbody>
                        </table>
                      </div>
              

                      <div class="row py-2 tablewrapper">
                      <table class="table">
                            <thead>
                                <tr>
                                    <th>01:00 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>457 Cincinnati Bengals</td>
                                    <td>46 </td>
                                    <td>2.5</td>
                                    <td>-135 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>458 Cleveland Browns </td>
                                    <td>-7</td>
                                    <td>47</td>
                                    <td>+115 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 12/11/22 CLE 10 @ CIN 23 CIN -4.5 || U 47.5</td>
                                </tr>
                            </tbody>
                        </table>
                      </div>
                        
                  

                      <div class="row py-2 tablewrapper">
                      <table class="table">
                            <thead>
                                <tr>
                                    <th>01:00 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>459 Jacksonville Jaguars</td>
                                    <td>+0 </td>
                                    <td>-3.5 </td>
                                    <td>-170 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1</td>
                                </tr>
                                <tr>
                                    <td>460 Indianapolis Colts</td>
                                    <td>+0</td>
                                    <td>43.5</td>
                                    <td>+150 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 10/16/22 JAC 27 @ IND 34 IND -1.0 || O 41.5</td>
                                </tr>
                            </tbody>
                        </table>
                      </div>
                       
              

                      <div class="row py-2 tablewrapper">
                      <table class="table">
                            <thead>
                                <tr>
                                    <th>01:00 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>461 Tampa Bay Buccaneers</td>
                                    <td>-3.5 </td>
                                    <td>45.5 </td>
                                    <td>+230</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>462 Minnesota Vikings</td>
                                    <td>46</td>
                                    <td>-6.5</td>
                                    <td>-280</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 12/13/20 MIN 14 @ TB 26 TB -7.0 || U 52.0</td>
                                </tr>
                            </tbody>
                        </table>
                      </div>
                        
                     

                      <div class="row py-2 tablewrapper">
                      <table class="table">
                            <thead>
                                <tr>
                                    <th>01:00 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>461 Tampa Bay Buccaneers</td>
                                    <td>-3.5 </td>
                                    <td>45.5 </td>
                                    <td>+230</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>462 Minnesota Vikings</td>
                                    <td>46</td>
                                    <td>-6.5</td>
                                    <td>-280</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 11/14/21 NO 21 @ TEN 23 NO 3.0 || O 42.5</td>
                                </tr>
                            </tbody>
                        </table>
                      </div>
                 

                      <div class="row py-2 tablewrapper">
                      <table class="table">
                            <thead>
                                <tr>
                                    <th>4:05 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>465 San Francisco 49ers</td>
                                    <td>-2.5</td>
                                    <td>-3</td>
                                    <td>-150 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>466 Pittsburgh Steelers</td>
                                    <td>41.5</td>
                                    <td>41</td>
                                    <td>+130</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 12/02/18 LAR 30 @ DET 16 LAR -10.5 || U 54.</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
              
                    </div>                      
              </div>
          </div>

          <div class="col-12 col-sm-12 col-lg-6">
            <div class="sports-data-division-wrapper">
                <div class="sports-data-header">
                    <h2>SportsData Schedule </h2>
                </div>
            </div>
            <div class="box-lightblue-tallies table-responsive">
              <div>

                <div class="row py-2 tablewrapper">
                <table class="table">
                            <thead>
                            <tr >
                                    <td colspan="8">NFL FOOTBALL SUNDAY 09.10.23</td>
                                </tr>
                                <tr>
                                    <th>4:05 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>467 Arizona Cardinals</td>
                                    <td>40</td>
                                    <td>40</td>
                                    <td>+210</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>468 Washington Commanders</td>
                                    <td>-6</td>
                                    <td>-6</td>
                                    <td>-250 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 09/20/20 WAS 15 @ ARI 30 ARI -7.5 || U 46.5</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
          
              </div>
              
              
              <div>
                <div class="row py-2 tablewrapper">
                  <table class="table">
                            <thead>
                                <tr>
                                    <th>4:05 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>469 Green Bay Packers</td>
                                    <td>45 </td>
                                    <td>44.5 </td>
                                    <td>+120</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>470 Chicago Bears</td>
                                    <td>-2.5 </td>
                                    <td>-2.5</td>
                                    <td>-140 </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Octuple Y8</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 12/04/22 GB 28 @ CHI 19 GB -3.5 || O 44.5</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
               

                <div class="row py-2 tablewrapper">
                <table class="table">
                            <thead>
                                <tr>
                                    <th>4:25 PM EST </th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>471 Las Vegas Raiders</td>
                                    <td>49</td>
                                    <td>44.5</td>
                                    <td>+160</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>472 Denver Broncos</td>
                                    <td>-2.5</td>
                                    <td>-3.5</td>
                                    <td>-185</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Sextuple Y6</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 11/20/22 LV 22 @ DEN 16 LV 2.5 || U 41.0</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
           

                <div class="row py-2 tablewrapper">
                <table class="table">
                            <thead>
                                <tr>
                                    <th>4:25 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>473 Miami Dolphins</td>
                                    <td>+0</td>
                                    <td>50</td>
                                    <td>+115</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1 </td>
                                </tr>
                                <tr>
                                    <td>474 Los Angeles Chargers</td>
                                    <td>+0</td>
                                    <td>-2.5</td>
                                    <td>-135</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 12/11/22 MIA 17 @ LAC 23 LAC 3.0 || U 54.5</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
             
        

                <div class="row py-2 tablewrapper">
                <table class="table">
                            <thead>
                                <tr>
                                    <th>8:20 PM EST</th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>475 Philadelphia Eagles</td>
                                    <td>46</td>
                                    <td>-5</td>
                                    <td>-210</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1 </td>
                                </tr>
                                <tr>
                                    <td>476 New England Patriots</td>
                                    <td>-2.5</td>
                                    <td>46</td>
                                    <td>+180</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 11/17/19 NE 17 @ PHI 10 NE -4.5 || U 45.0</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
              
                

                <div class="row py-2 tablewrapper">
                <table class="table">
                            <thead>
                                <tr>
                                    <th>4:25 PM EST </th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>477 Los Angeles Rams</td>
                                    <td>41</td>
                                    <td>46.5</td>
                                    <td>+210</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Double Y2</td>
                                </tr>
                                <tr>
                                    <td>478 Seattle Seahawks</td>
                                    <td>-2.5</td>
                                    <td>-5.5</td>
                                    <td>-250</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 01/08/23 LAR 16 @ SEA 19 LAR 5.5 || U 43.5</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
              

                <div class="row py-2 tablewrapper">
                <table class="table">
                                <thead>
                                <tr>
                                    <th>8:20 PM EST </th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>479 Dallas Cowboys</td>
                                    <td>-3</td>
                                    <td>-3</td>
                                    <td>-150</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>480 New York Giants</td>
                                    <td>47</td>
                                    <td>47</td>
                                    <td>+130</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Quadruple Y4</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 11/24/22 NYG 20 @ DAL 28 NYG 10.5 || O 45.5</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
                  
                

        
                <div class="row py-2 tablewrapper">
                <table class="table">
                                <thead>
                                <tr >
                                    <td colspan="8">NFL FOOTBALL MONDAY 09.11.23</td>
                                </tr>
                                <tr>
                                    <th>8:15 PM EST </th>
                                    <th>Open</th>
                                    <th>Current</th>
                                    <th>Mline</th>
                                    <th>(1st HL)</th>
                                    <th>1HSc</th>
                                    <th>SDProj </th>
                                    <th>Revenge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>481 Buffalo Bills </td>
                                    <td>-1</td>
                                    <td>-1</td>
                                    <td>-120</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>482 New York Jets</td>
                                    <td>47</td>
                                    <td>47</td>
                                    <td>+100</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>Single Y1</td>
                                </tr>
                                <tr >
                                    <td colspan="8">Last Mtg: 12/11/22 NYJ 12 @ BUF 20 NYJ 10.0 || U 43.5</td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
             
              </div>                      
            </div>

          </div>
        </div>
      </div>





    <!--###########################################################################################-->
    <style>
        .border-line-narrow {
            border-top: 5px solid #577293;
            border-bottom: 5px solid #577293;
            padding: 0.2rem;
            margin: 2rem 0rem 1rem 0rem;
        }
        .border-line2-narrow {
            border-top: 5px solid #577293;
            border-bottom: 5px solid #577293;
            padding: 0.2rem;
            margin: 0.5rem 0rem 1.5rem 0rem;
        }
        .border-line2-wide {
            border-top: 5px solid #577293;
            border-bottom: 5px solid #577293;
            padding: 0.4rem;
            margin: 1rem 0rem 1rem 0rem;
        }
        .border-line2-wide-bottom {
            border-top: 5px solid #577293;
            border-bottom: 5px solid #577293;
            padding: 0.4rem;
            margin: 0rem 0rem 1rem 0rem;
        }
        .border-line1 {
            border-top: 5px solid #577293;
            margin: 1rem 0rem 1rem 0rem;
        }
        .border-line1-bottom {
            border-top: 5px solid #577293;
        }
        .border-line-bottom {
            border-top: 5px solid #577293;
            margin: 0.5rem 0rem 0.5rem 0rem;
        }
        .checkbox-borderr {
        border-right: 5px solid #577293;
        height: 102px;
        }
        thead.aft-tallies th {
            font-size: x-small;
            color: #ffffff;
            font-weight: 500;
            background: #000000;
        }
        tr.team-aft-text th {
            font-size: x-small;
            color: #000000;
            font-weight: 700;
        }
        tr.team-aft-text td {
            font-size: x-small;
            color: #000000;
            font-weight: 700;
            text-align: center;
            border: 1px solid #000000 !important;
        }
        tr.team-aft-text {
            border: 1px solid #000000;
        }
        th.aft-border {
            border: 1px solid #000000 !important;
            
    white-space: nowrap;
    padding: 0px;
        }
        th.aft-border td {
            border: 1px solid #000000 !important;
        }
        tr.team-aft-text.bg-light-yellow th {
            background-color: #FBECD2;
        }
        tr.team-aft-text.bg-light-yellow td {
            background-color: #FBECD2;
        }
        tr.team-aft-text.bg-yellow th {
            background-color: #F7D699;
        }
        tr.team-aft-text.bg-yellow td {
            background-color: #F7D699;
        }

        .box-lightblue-top.aft {
            margin: 2rem 0rem 1rem 0rem;
        }
        .box-lightblue-top.aft h6 {
            font-weight: 500;
        }
        .box-lightblue-col-top.aft {
            padding: 1rem 0rem 1rem 0rem;
        }

        .box-lightblue-col-top {
            border: 1px solid #A3B1C4;
            border-radius: 15px;
            padding: 4rem 0rem 4rem 0rem;
        }

        .box-lightblue-col-bottom {
            border: 1px solid #A3B1C4;
            border-radius: 15px;
            padding: 1rem 0rem 1rem 0rem;
        }
        .box-lightblue-small.home h6 {
            padding: 0rem;
        }
        .box-lightblue-small.home {
            padding: 2rem 0rem 2rem 0rem;
        }
    </style>

    <div class="row">
        <div class="col-md-6">
            <div class="sports-data-division-wrapper">
                <div class="sports-data-header">
                    <h2>SportsData Schedule </h2>
                </div>
            </div>
            <div class="border-line-narrow"></div>
            <div class="table-responsive">
                <table class="table">
                    <thead class="aft-tallies">
                      <tr class="aft-tallies-wrap">
                        <th class="ps-2" scope="col">SITUATION</th>
                        <th scope="col">Arizona</th>
                        <th scope="col">Atlanta</th>
                        <th scope="col">Baltimore </th>
                        <th scope="col">Buffalo </th>
                        <th scope="col">Carolina </th>
                        <th scope="col">Chicago</th>
                        <th scope="col">Cincinnati </th>
                        <th scope="col">Cleveland</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT SU</th>
                        <td>14-26</td>
                        <td>16-15</td>
                        <td>11-17</td>
                        <td>14-15</td>
                        <td>10-8</td>
                        <td>11-24</td>
                        <td>11-15</td>
                        <td>5-17</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT ATS</th>
                        <td>20-19</td>
                        <td>14-17</td>
                        <td>9-18</td>
                        <td>18-10</td>
                        <td>8-9</td>
                        <td>9-25</td>
                        <td>12-13</td>
                        <td>9-11</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT O/U</th>
                        <td>16-23</td>
                        <td>13-18</td>
                        <td>14-14</td>
                        <td>12-15</td>
                        <td>10-8</td>
                        <td>23-12</td>
                        <td>11-15</td>
                        <td>12-10</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT VS DIV</th>
                        <td>10-6</td>
                        <td>5-11</td>
                        <td>3-9</td>
                        <td>6-5</td>
                        <td>3-5</td>
                        <td>3-5</td>
                        <td>5-2</td>
                        <td>4-2</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT WIN</th>
                        <td>12-12</td>
                        <td>4-10</td>
                        <td>6-8</td>
                        <td>10-5</td>
                        <td>4-2</td>
                        <td>4-13</td>
                        <td>6-3</td>
                        <td>3-2</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT DOG WIN</th>
                        <td>6-4</td>
                        <td>3-5</td>
                        <td>2-1</td>
                        <td>5-1</td>
                        <td>3-2</td>
                        <td>2-4</td>
                        <td>3-3</td>
                        <td>1-2</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT LOSS</th>
                        <td>7-6</td>
                        <td>9-7</td>
                        <td>3-9</td>
                        <td>8-5</td>
                        <td>4-6</td>
                        <td>5-12</td>
                        <td>6-7</td>
                        <td>5-9</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT FAV LOSS</th>
                        <td>3-1</td>
                        <td>5-3</td>
                        <td>2-3</td>
                        <td>3-4</td>
                        <td>2-1</td>
                        <td>3-7</td>
                        <td>2-3</td>
                        <td>0-0</td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="border-line-bottom"></div>
      
                  
                  <table class="table">
                    <thead class="aft-tallies">
                      <tr class="aft-tallies-wrap">
                        <th class="ps-2" scope="col">SITUATION</th>
                        <th scope="col">Dallas</th>
                        <th scope="col">Denver</th>
                        <th scope="col">Detroit</th>
                        <th scope="col">Green Bay</th>
                        <th scope="col">Houston</th>
                        <th scope="col">Indianapolis</th>
                        <th scope="col">Jacksonville</th>
                        <th scope="col">Kansas City</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT SU</th>
                        <td>15-17</td>
                        <td>14-18</td>
                        <td>6-22</td>
                        <td>8-14</td>
                        <td>7-11</td>
                        <td>16-11</td>
                        <td>8-10</td>
                        <td>15-16</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT ATS</th>
                        <td>12-19</td>
                        <td>15-17</td>
                        <td>10-17</td>
                        <td>9-13</td>
                        <td>7-9</td>
                        <td>13-14</td>
                        <td>9-9</td>
                        <td>14-15</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT O/U</th>
                        <td>11-20</td>
                        <td>19-12</td>
                        <td>12-16</td>
                        <td>15-7</td>
                        <td>6-12</td>
                        <td>6-12</td>
                        <td>8-10</td>
                        <td>16-15</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT VS DIV</th>
                        <td>5-7</td>
                        <td>8-7</td>
                        <td>3-6</td>
                        <td>3-5</td>
                        <td>2-3</td>
                        <td>6-7</td>
                        <td>3-2</td>
                        <td>4-8</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT WIN</th>
                        <td>8-8</td>
                        <td>9-8</td>
                        <td>6-7</td>
                        <td>6-6</td>
                        <td>1-5</td>
                        <td>7-5</td>
                        <td>3-6</td>
                        <td>6-9</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT DOG WIN</th>
                        <td>4-2</td>
                        <td>3-1</td>
                        <td>5-3</td>
                        <td>2-0</td>
                        <td>0-0</td>
                        <td>6-2</td>
                        <td>2-3</td>
                        <td>2-3</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT LOSS</th>
                  
                        <td>4-11</td>
                        <td>6-9</td>
                        <td>3-10</td>
                        <td>3-5</td>
                        <td>5-4</td>
                        <td>6-8</td>
                        <td>6-3</td>
                        <td>8-6</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT FAV LOSS</th>
                        <td>2-5</td>
                        <td>3-4</td>
                        <td>1-4</td>
                        <td>1-2</td>
                        <td>0-1</td>
                        <td>1-3</td>
                        <td>2-1</td>
                        <td>1-4</td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="border-line-bottom"></div>
      
      
                  <table class="table">
                    <thead class="aft-tallies">
                      <tr class="aft-tallies-wrap">
                        <th class="ps-2" scope="col">SITUATION</th>
                        <th scope="col">Las Vegas</th>
                        <th scope="col">LA Chargers</th>
                        <th scope="col">LA Rams</th>
                        <th scope="col">Miami</th>
                        <th scope="col">Minnesota</th>
                        <th scope="col">New England</th>
                        <th scope="col">New Orleans</th>
                        <th scope="col">NY Giants</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT SU</th>
                        <td>14-14</td>
                        <td>10-17</td>
                        <td>8-11</td>
                        <td>10-15</td>
                        <td>13-19</td>
                        <td>22-8</td>
                        <td>7-15</td>
                        <td>13-15</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT ATS</th>
                        <td>12-16/td&gt;
                        </td><td>13-14</td>
                        <td>8-11</td>
                        <td>14-11</td>
                        <td>16-15</td>
                        <td>23-7</td>
                        <td>8-14</td>
                        <td>13-15</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT O/U</th>
                        <td>15-11</td>
                        <td>14-13</td>
                        <td>10-9</td>
                        <td>15-10</td>
                        <td>17-13</td>
                        <td>11-19</td>
                        <td>13-9</td>
                        <td>15-13</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT VS DIV</th>
                        <td>4-7</td>
                        <td>6-7</td>
                        <td>5-3</td>
                        <td>4-4</td>
                        <td>7-7</td>
                        <td>11-3</td>
                        <td>5-6</td>
                        <td>6-8</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT WIN</th>
                        <td>7-6</td>
                        <td>3-7</td>
                        <td>6-4</td>
                        <td>8-7</td>
                        <td>10-8</td>
                        <td>15-2</td>
                        <td>5-7</td>
                        <td>7-9</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT DOG WIN</th>
                        <td>2-4</td>
                        <td>0-5</td>
                        <td>3-2</td>
                        <td>4-4</td>
                        <td>2-2</td>
                        <td>7-0 </td>
                        <td>3-3</td>
                        <td>3-4</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT LOSS</th>
                        <td>5-10</td>
                        <td>10-7</td>
                        <td>2-6</td>
                        <td>6-4</td>
                        <td>5-6</td>
                        <td>8-5</td>
                        <td>3-7</td>
                        <td>6-4</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT FAV LOSS</th>
                        <td>2-7</td>
                        <td>3-2</td>
                        <td>3-2</td>
                        <td>1-2</td>
                        <td>3-5</td>
                        <td>5-3</td>
                        <td>2-7</td>
                        <td>2-1</td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="border-line-bottom"></div>
      
      
      
                  <table class="table">
                    <thead class="aft-tallies">
                      <tr class="aft-tallies-wrap">
                        <th class="ps-2" scope="col">SITUATION</th>
                        <th scope="col">NY Jets </th>
                        <th scope="col">Philadelphia</th>
                        <th scope="col">Pittsburgh</th>
                        <th scope="col"> San Frans’co</th>
                        <th scope="col">Seattle</th>
                        <th scope="col">Tampa Bay</th>
                        <th scope="col">Tennessee </th>
                        <th scope="col">Washington</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT SU</th>
                        <td>14-18</td>
                        <td>15-9</td>
                        <td>16-17</td>
                        <td>19-16</td>
                        <td>22-11</td>
                        <td>14-15</td>
                        <td>16-13</td>
                        <td>16-19</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT ATS</th>
                        <td>14-17</td>
                        <td>14-17</td>
                        <td>16-13</td>
                        <td>19-14</td>
                        <td>21-11</td>
                        <td>14-15</td>
                        <td>11-15</td>
                        <td>16-16</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT O/U</th>
                        <td>16-15</td>
                        <td>11-13</td>
                        <td>11-22</td>
                        <td>19-16</td>
                        <td>14-19</td>
                        <td>18-11</td>
                        <td>18-11</td>
                        <td>20-14</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT VS DIV</th>
                        <td>6-6</td>
                        <td>10-3</td>
                        <td>7-4</td>
                        <td>8-7</td>
                        <td>8-7</td>
                        <td>4-9</td>
                        <td>4-9</td>
                        <td>5-6</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT WIN</th>
                        <td>7-11</td>
                        <td>6-3</td>
                        <td>9-4</td>
                        <td>10-8</td>
                        <td>10-4</td>
                        <td>7-6</td>
                        <td>6-8</td>
                        <td>8-8</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT DOG WIN</th>
                        <td>4-4</td>
                        <td>1-0</td>
                        <td>2-2</td>
                        <td>2-6</td>
                        <td>6-1</td>
                        <td>3-4</td>
                        <td>4-3</td>
                        <td>2-4</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT LOSS</th>
                        <td>7-6</td>
                        <td>9-4</td>
                        <td>7-7</td>
                        <td>8-6</td>
                        <td>11-6</td>
                        <td>7-9</td>
                        <td>5-7</td>
                        <td>7-6</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT FAV LOSS</th>
                        <td>3-2</td>
                        <td>3-2</td>
                        <td>4-6</td>
                        <td>4-3</td>
                        <td>4-4</td>
                        <td>5-0</td>
                        <td>2-3</td>
                        <td>2-0</td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="border-line-bottom"></div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="sports-data-division-wrapper">
                <div class="sports-data-header">
                    <h2>SportsData Schedule </h2>
                </div>
            </div>
          <div class="box-lightblue-top aft">
            <div class="row">
              <div class="col-md-6">
                <h6 class="text-start ms-2"> VOLUME 3 • SPORTSDATA TOUCHDOWNE </h6>
              </div>
              <div class="col-md-6">
                <h6 class="text-end me-2">SEPTEMBER 2023</h6>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-5">
              <div class="box-lightblue-col-top aft">
                <ul class="list-unstyled">
                  <li><h4 class="interactive">2021 SPORTSDATA</h4></li>
                  <li><h4 class="interactive">NFL DIVISION GUIDE</h4></li>
                </ul>
              </div>

                <div class="row">
                  <div class="col-10 col-sm-10 col-md-8">
                      <div class="box-hr-line mt-2">
                        <div class="box-lightblue-small home mt-3">
                          <ul class="list-unstyled mb-3">
                            <li><h6>Last Week Home: </h6></li>
                            <li><h6>YTD Home: 0-0</h6></li>
                          </ul>

                          <ul class="list-unstyled">
                            <li><h6>Last Week HF’s:</h6></li>
                            <li><h6>YTD Home Favs: 0-0</h6></li>
                          </ul>
                        </div>
                      </div>
                  </div>
                  <div class="col-2 col-sm-2 col-md-4">
                    <div class="border-line2-narrow"></div>
                      <div class="mt-2 mb-2">
                        <div class=" mt-2 mb-2">
                            <div class="row">
                              <div class="col-md-8">
                                  <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="checkCircle4">
                                    <label class="custom-control-label" for="checkCircle4"></label>
                                  </div>
                              </div>
                              <div class="col-md-4 checkbox-borderr"></div>
                            </div>
                        </div>
                      </div>
                      <div class="border-line2-wide"></div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-10 col-sm-10 col-md-8">
                      <div class="box-lightblue-small home mt-3">
                        <ul class="list-unstyled mb-3">
                          <li><h6>Last Week Dogs:</h6></li>
                          <li><h6>YTD Dogs: 0-0</h6></li>
                        </ul>

                        <ul class="list-unstyled">
                          <li><h6>Last Week HD’s: </h6></li>
                          <li><h6>YTD Home Dogs: 0-0</h6></li>
                        </ul>
                      </div>
                  </div>
                  <div class="col-2 col-sm-2 col-md-4">
                    <div class="border-line1"></div>
                      <div class="mt-2 mb-2">
                          <div class="row">
                            <div class="col-md-8">
                                <div class="custom-control custom-checkbox">
                                  <input type="checkbox" class="custom-control-input" id="checkCircle5" checked="">
                                  <label class="custom-control-label" for="checkCircle5"></label>
                                </div>
                            </div>
                            <div class="col-md-4 checkbox-borderr"></div>
                          </div>
                      </div>
                      <div class="border-line2-wide"></div>
                      <div class="border-line1"></div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-10 col-sm-10 col-md-8">
                      <div class="box-lightblue-small home mt-3">
                        <ul class="list-unstyled mb-3">
                          <li><h6>Week 6 Best Bets:</h6></li>
                          <li><h6>YTD Best Bets: 0-0</h6></li>
                        </ul>

                        <ul class="list-unstyled">
                          <li><h6>Week 6 Marquee:</h6></li>
                          <li><h6>YTD Marquee: 0-0</h6></li>
                        </ul>
                      </div>
                  </div>
                  <div class="col-2 col-sm-2 col-md-4">
                    <div class="border-line2-wide"></div>
                    <div class="border-line1-bottom"></div>

                    <div class="mt-2 mb-2">
                        <div class="custom-control custom-checkbox">
                          <input type="checkbox" class="custom-control-input" id="checkCircle6">
                          <label class="custom-control-label" for="checkCircle6"></label>
                        </div>
                    </div>

                    <div class="border-line2-wide-bottom"></div>
                    <div class="border-line1-bottom"></div>
                  </div>
                </div>
            </div>
            <div class="col-md-7 my-5">
                <img src="{{ asset('img/helmets/sportsdata_img.png') }}" class="img-fluid sportsdata_img" alt="Image">

                <div class="border-line"></div>
                <div class="border-line"></div>

                <div class="box-lightblue-col-bottom mt-5">
                  <ul class="list-unstyled mb-3">
                    <li><h4 class="interactive_spot">SPORTSDATA NFL </h4></li>
                    <li><h4 class="interactive_spot">DIVISION GUIDE</h4></li>
                  </ul>

                  <!-- <h4 class="interactive_spot">Spotlight • $11</h4> -->

                  <ul class="list-unstyled mt-3">
                    <li><h4 class="interactive_spot">Available Weekly</h4></li>
                    <li><h4 class="interactive_spot">Wednesday 9pm est</h4></li>
                  </ul>
                </div>
            </div>
          </div>

          <div class="border-line"></div>
        </div>
      </div>

</div>

@endsection