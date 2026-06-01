@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<link rel="stylesheet" href="{{ asset('css/alltime.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">
<!-- <link href="{{ asset('rolan/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet"> -->
<!-- Flatpickr Calendar -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<style>
    .no-data-message {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 40px 0;
        text-align: center;
        font-size: 2rem;
        color: #002366;
        margin: 10px 0;
        background: #fff;
    }
    .flatpickr-clear {
    position: absolute;
    top: -41px;
    right: 8px;
    background: #001E5F;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 4px 8px;
    font-size: 12px;
    cursor: pointer;
    z-index: 100;
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.12/themes/default/style.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.12/jstree.min.js"></script>

<div>
<div class="nba-container" style="    overflow: hidden;">

<section class="section" style="    width: 100%;">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"></h5>

              <!-- Pills Tabs -->
              <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist" style="gap: 10px;">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="marquee-tab" data-bs-toggle="pill" data-bs-target="#marquee-pane" type="button" role="tab" aria-controls="marquee-pane" aria-selected="true" style="min-width: 120px;">Marquee</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="sdxperts-tab" data-bs-toggle="pill" data-bs-target="#sdxperts-pane" type="button" role="tab" aria-controls="sdxperts-pane" aria-selected="false" style="min-width: 120px;">SDXperts</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="mins-tab" data-bs-toggle="pill" data-bs-target="#mins-pane" type="button" role="tab" aria-controls="mins-pane" aria-selected="false" style="min-width: 120px;">2 Mins Reports</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="cores-tab" data-bs-toggle="pill" data-bs-target="#cores-pane" type="button" role="tab" aria-controls="cores-pane" aria-selected="false" style="min-width: 120px;">4 Core FB</button>
                </li>
              </ul>
              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade active show" id="marquee-pane" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                            <div class="col-lg-12">
                                <!-- Header Section -->
                                <div class="row mb-4">
                                    <!-- Left Calendar (20%) -->
                                    <div class="col-2-4 d-block">
                                <div class="card">
                                    <div class="card-body">
                                                <div class="calendar-container">
                                                    <div class="date-picker-wrapper">
                                                        <input type="text" id="datePicker" class="form-control date-picker" placeholder="Select Date">
                                                        
                                        </div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        
                                    <!-- Middle Header (60%) -->
                                    <div class="col-7-2">
                                        <div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;">
                                            <div class="container" style="background-color: white; padding: 3px;">
                                                <div class="row" style="align-items: center;justify-content: center; border: 4px solid #001E5F;margin-left: 0px;margin-right: 0px;">
                                                    <div class="col-md-5">
                                                        <div>
                                                            <h2 style="background-color: white; margin-top: 0px; padding: 20px; text-align: center;font-size: 30px;">
                                                                SDXPERTS
                                                            </h2>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div>
                                                            <img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <div>
                                                            <h2 style="background-color: white; margin-top:0px; padding: 20px; text-align: center;font-size: 30px;">
                                                                <span class="tab-title">MARQUEE</span>
                                                            </h2>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Treeview Selection (20%) -->
                                    <div class="col-2-4 d-block">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="tree-title">All Time</div>
                                                <div class="treeview-container">
                                                    <div id="tree-container" class="custom-tree"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                        <div class="row">
                                    <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                        <div class="container_score1" style="padding: 10px 10px;">
                                            <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                        <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Last 7 Days</h1>
                                                    </div>
                                                </div>
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                        <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Wins</h1>
                                                    </div>
                                                    <div class="col col-display last7days-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                        <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Loss</h1>
                                                    </div>
                                                    <div class="col col-display last7days-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;width: 40%;">
                                                    <div class="col col-display profit_text last7days-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>0</div>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        
                                    <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                        <div class="container_score1" style="padding: 10px 10px;">
                                            <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                        <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Y'Day ({{ \Carbon\Carbon::yesterday()->format('m/d') }})</h1>
                                    </div>
                                </div>
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                        <h1 style="font-size: 20px;">Wins</h1>
                                                    </div>
                                                    <div class="col col-display yesterday-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                        <h1 style="font-size: 20px;">Loss</h1>
                                                    </div>
                                                    <div class="col col-display yesterday-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;width: 40%;">
                                                    <div class="col col-display profit_text yesterday-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>0</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                        <div class="container_score1" style="padding: 10px 10px;">
                                            <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                        <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Last 30 Days</h1>
                                                    </div>
                                                </div>
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                        <h1 style="font-size: 20px;">Wins</h1>
                                                    </div>
                                                    <div class="col col-display last30days-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;width: 30%;">
                                                    <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                        <h1 style="font-size: 20px;">Loss</h1>
                                                    </div>
                                                    <div class="col col-display last30days-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;width: 40%;">
                                                    <div class="col col-display profit_text last30days-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>0</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-12"><div id="show_spotlight_1" class="row"></div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane fade show" id="sdxperts-pane" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">
                            <!-- Header Section -->
                            <div class="row mb-4">
                                <!-- Left Calendar (20%) -->
                                <div class="col-2-4">
                            <div class="card">
                              <div class="card-body">
                                            <div class="calendar-container">
                                                <div class="date-picker-wrapper">
                                                    <input type="text" id="datePicker" class="form-control date-picker" placeholder="Select Date">
                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </div>

                                <!-- Middle Header (60%) -->
                                <div class="col-7-2">
                                    <div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;">
                                        <div class="container" style="background-color: white; padding: 3px;">
                                            <div class="row" style="align-items: center;justify-content: center; border: 4px solid #001E5F;margin-left: 0px;margin-right: 0px;">
                                                <div class="col-md-5">
                                                    <div>
                                                        <h2 style="background-color: white; margin-top: 0px; padding: 20px; text-align: center;font-size: 30px;">
                                                            SDXPERTS
                                                        </h2>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div>
                                                        <img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div>
                                                        <h2 style="background-color: white; margin-top: 0px; padding: 20px; text-align: center;font-size: 30px;">
                                                            SDXPERTS
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                              </div>
                            </div>

                                <!-- Right Treeview Selection (20%) -->
                                <div class="col-2-4">
                            <div class="card">
                              <div class="card-body">
                                            <div class="tree-title">All Time</div>
                                            <div class="treeview-container">
                                                <div id="tree-container2" class="custom-tree"></div>
                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Last 7 Days</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Wins</h1>
                                                </div>
                                                <div class="col col-display last7days-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Loss</h1>
                                                </div>
                                                <div class="col col-display last7days-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text last7days-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>0</div>
                                            </div>
                                        </div>
                                    </div>
                                    </div>

                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Y'Day ({{ \Carbon\Carbon::yesterday()->format('m/d') }})</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Wins</h1>
                                                </div>
                                                <div class="col col-display yesterday-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Loss</h1>
                                                </div>
                                                <div class="col col-display yesterday-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text yesterday-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>0</div>
                                            </div>
                                            </div>
                                        </div>
                            </div>

                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Last 30 Days</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Wins</h1>
                                                </div>
                                                <div class="col col-display last30days-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Loss</h1>
                                                </div>
                                                <div class="col col-display last30days-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text last30days-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>0</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <div class="row">
                                        <!-- <div class="col-sm-2"><div id="tree-container2"></div></div> -->
                                        <div class="col-sm-12"><div id="show_spotlight_2" class="row"></div></div>
                                    </div>
                              </div>
                            </div>
                           
                            <div class="card">
                                <div class="card-body">
                                <div class="row">
                                        <div class="col-sm-12"><div id="show_spotlight_2" class="row"></div></div>
                                    </div>
                              </div>
                            </div>
                          </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane fade show" id="mins-pane" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">
                            <!-- Header Section -->
                            <div class="row mb-4">
                                <!-- Left Calendar (20%) -->
                                <div class="col-2-4">
                            <div class="card">
                              <div class="card-body">
                                            <div class="calendar-container">
                                                <div class="date-picker-wrapper">
                                                    <input type="text" id="datePicker" class="form-control date-picker" placeholder="Select Date">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Middle Header (60%) -->
                                <div class="col-7-2">
                                    <div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;">
                                        <div class="container" style="background-color: white; padding: 3px;">
                                            <div class="row" style="align-items: center;justify-content: center; border: 4px solid #001E5F;margin-left: 0px;margin-right: 0px;">
                                                <div class="col-md-5">
                                                    <div>
                                                        <h2 style="background-color: white; margin-top: 0px; padding: 20px; text-align: center;font-size: 30px;">
                                                            SDXPERTS
                                                        </h2>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div>
                                                        <img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div>
                                                        <h2 style="background-color: white; margin-top: 0px; padding: 20px; text-align: center;font-size: 30px;">
                                                            2 MINS REPORTS
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Treeview Selection (wider for 2-column All Time) -->
                                <div class="col-2-4 alltime-mins-sidebar">
                                    <div class="card">
                                        <div class="card-body alltime-mins-card">
                                            <div class="alltime-mins-header">
                                                <div class="tree-title alltime-mins-title">All Time</div>
                                                <label class="alltime-mins-filter-label" for="mins-sport-filter">Filter by sport</label>
                                                <select id="mins-sport-filter" class="alltime-mins-sport-select" aria-label="Filter 2 Mins reports by sport">
                                                    <option value="">All Sports</option>
                                                </select>
                                            </div>
                                            <div class="alltime-mins-split">
                                                <div class="alltime-mins-tree-col treeview-container">
                                                    <div id="tree-container3" class="custom-tree"></div>
                                                </div>
                                                <div class="alltime-mins-sports-col" id="mins-sport-legend" role="group" aria-label="Sport quick filter">
                                                    <button type="button" class="alltime-mins-sport-row is-active" data-sport="">
                                                        <span class="alltime-mins-sport-logo alltime-mins-sport-logo--all" aria-hidden="true">ALL</span>
                                                        <span class="alltime-mins-sport-name">All Sports</span>
                                                    </button>
                                                    @foreach ([
                                                        'MLB' => ['label' => 'MLB', 'logo' => 'https://sportsdata.com/img/logos/mlb.png'],
                                                        'NBA' => ['label' => 'NBA', 'logo' => 'https://sportsdata.com/img/logos/nba.png'],
                                                        'NCAAB' => ['label' => 'CBB', 'logo' => 'https://sportsdata.com/img/logos/ncaab.png'],
                                                        'NFL' => ['label' => 'NFL', 'logo' => 'https://sportsdata.com/img/logos/NFL.png'],
                                                        'NCAAF' => ['label' => 'CFB', 'logo' => asset('img/logos/cfb.jpg')],
                                                    ] as $sportKey => $sportMeta)
                                                    <button type="button" class="alltime-mins-sport-row" data-sport="{{ $sportKey }}" hidden>
                                                        <img class="alltime-mins-sport-logo" src="{{ $sportMeta['logo'] }}" alt="" width="28" height="28" loading="lazy">
                                                        <span class="alltime-mins-sport-name">{{ $sportMeta['label'] }}</span>
                                                    </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    
                            <div class="row">
                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Last 7 Days</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Wins</h1>
                                                </div>
                                                <div class="col col-display last7days-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Loss</h1>
                                                </div>
                                                <div class="col col-display last7days-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text last7days-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>-30</div>
                                            </div>
                                        </div>
                                    </div>
                                    </div>

                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Y'Day ({{ \Carbon\Carbon::yesterday()->format('m/d') }})</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Wins</h1>
                                                </div>
                                                <div class="col col-display yesterday-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Loss</h1>
                                                </div>
                                                <div class="col col-display yesterday-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text yesterday-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>-30</div>
                                            </div>
                                            </div>
                                        </div>
                              </div>

                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Last 30 Days</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Wins</h1>
                                                </div>
                                                <div class="col col-display last30days-wins" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Loss</h1>
                                                </div>
                                                <div class="col col-display last30days-losses" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">0</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text last30days-profit" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>0</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <div class="row">
                                        <div class="col-sm-12"><div id="show_spotlight_3" class="row"></div></div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                <div class="row">
                                        <div class="col-sm-12"><div id="show_spotlight_3" class="row"></div></div>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane fade show" id="cores-pane" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                        <div class="col-lg-12">
                            <!-- Header Section -->
                            <div class="row mb-4">
                                <!-- Left Calendar (20%) -->
                                <div class="col-2-4">
                            <div class="card">
                            <div class="card-body">
                                            <div class="calendar-container">
                                                <div class="date-picker-wrapper">
                                                    <input type="text" id="datePicker" class="form-control date-picker" placeholder="Select Date">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Middle Header (60%) -->
                                <div class="col-7-2">
                                    <div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;">
                                        <div class="container" style="background-color: white; padding: 3px;">
                                            <div class="row" style="align-items: center;justify-content: center; border: 4px solid #001E5F;margin-left: 0px;margin-right: 0px;">
                                                <div class="col-md-5">
                                                    <div>
                                                        <h2 style="background-color: white; margin-top: 0px; padding: 20px; text-align: center;font-size: 30px;">
                                                            SDXPERTS
                                                        </h2>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div>
                                                        <img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div>
                                                        <h2 style="background-color: white; margin-top: 0px; padding: 20px; text-align: center;font-size: 30px;">
                                                            4 CORE FB
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Treeview Selection (20%) -->
                                <div class="col-2-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="tree-title">All Time</div>
                                            <div class="treeview-container">
                                                <div id="tree-container4" class="custom-tree"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                            <div class="card-body">
                                <div class="row">
                                        <div class="col-sm-2"><div id="tree-container4"></div></div>
                                        <div class="col-sm-10"><div id="show_spotlight_4" class="row"></div></div>
                                    </div>
                            </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Last 7 Days</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Wins</h1>
                                                </div>
                                                <div class="col col-display" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Loss</h1>
                                                </div>
                                                <div class="col col-display" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>-30</div>
                                            </div>
                                    </div>
                            </div>
                            </div>

                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Y'Day ({{ \Carbon\Carbon::yesterday()->format('m/d') }})</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Wins</h1>
                                                </div>
                                                <div class="col col-display" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Loss</h1>
                                                </div>
                                                <div class="col col-display" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>-30</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-4 col-xl-4 col-lg-4 col-md-4" style="margin-bottom: 44px;">
                                    <div class="container_score1" style="padding: 10px 10px;">
                                        <div style="display: flex;flex-direction: row;width: 100%;gap: 15px;">
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px; display: flex; align-items: center; justify-content: center;">
                                                    <h1 style="font-size: 20px; margin: 0; line-height: 30px;">Last 30 Days</h1>
                                                </div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Wins</h1>
                                                </div>
                                                <div class="col col-display" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 30%;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1 style="font-size: 20px;">Loss</h1>
                                                </div>
                                                <div class="col col-display" style="width: 100%;padding: 25px 0px;margin-top: 9px;font-family: Poppins !important;font-size: 40px !important;">2</div>
                                            </div>
                                            <div class="row_score" style="height: 139px;width: 40%;">
                                                <div class="col col-display profit_text" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>-30</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                <div class="row">
                                        <div class="col-sm-12"><div id="show_spotlight_4" class="row"></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </section>
                </div>




                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="profile-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <div class="card-body text-center">
                                    <h1 class="card-title" style="font-weight:bold;">NBA ALL TIME</h1>
                                </div>

                                <!-- Table with stripped rows -->
                                <div id="show_spotlight">
                                    <div class="row">
                                        
                                 @foreach ($combinedData_NBA as $data)
                                        <div class="col-4">
                                            <h2 id="datedisplay">{{ \Carbon\Carbon::parse($data->date)->format('m/d') }}</h2>
                                            <div class="container_score">
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1> Wins </h1>
                                                </div>
                                                <div class="col col-display" id="scoreHome" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->win }}</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1> Loss </h1>
                                                </div>
                                                <div class="col col-display" id="scoreGuest" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->loss }}</div>
                                                </div>
                                            </div>
                                        </div>                              
                                @endforeach
                                    </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                          </div>
                        </div>
                    </section>
                </div>
                <div class="tab-pane fade" id="pills-pbxperts" role="tabpanel" aria-labelledby="profile-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <div class="card-body text-center">
                                    <h1 class="card-title" style="font-weight:bold;">MLB ALL TIME</h1>
                                </div>

                                <!-- Table with stripped rows -->
                                <div id="show_spotlight">
                                    <div class="row">
                                        
                                 @foreach ($combinedData_MLBsport as $data)
                                        <div class="col-4">
                                            <h2 id="datedisplay">{{ \Carbon\Carbon::parse($data->date)->format('m/d') }}</h2>
                                            <div class="container_score">
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1> Wins </h1>
                                                </div>
                                                <div class="col col-display" id="scoreHome" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->win }}</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1> Loss </h1>
                                                </div>
                                                <div class="col col-display" id="scoreGuest" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->loss }}</div>
                                                </div>
                                            </div>
                                        </div>                              
                                @endforeach
                                    </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                          </div>
                        </div>
                    </section>
                </div>

                
                <div class="tab-pane fade" id="pills-pbxperts" role="tabpanel" aria-labelledby="profile-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <div class="card-body text-center">
                                    <h1 class="card-title" style="font-weight:bold;">SDXperts ALL TIME</h1>
                                </div>

                                <!-- Table with stripped rows -->
                                <div id="show_spotlight">
                                    <div class="row">
                                        
                                 @foreach ($combinedData_MLBsport as $data)
                                        <div class="col-4">
                                            <h2 id="datedisplay">{{ \Carbon\Carbon::parse($data->date)->format('m/d') }}</h2>
                                            <div class="container_score">
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1> Wins </h1>
                                                </div>
                                                <div class="col col-display" id="scoreHome" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->win }}</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading" style="padding-right: 0px; padding-left: 0px;">
                                                    <h1> Loss </h1>
                                                </div>
                                                <div class="col col-display" id="scoreGuest" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->loss }}</div>
                                                </div>
                                            </div>
                                        </div>                              
                                @endforeach
                                    </div>
                                </div>
                                <!-- End Table with stripped rows -->
                              </div>
                            </div>

                          </div>
                        </div>
                    </section>
                </div>

              </div>

            </div>
          </div>

        </div>

        

      </div>
    </section>

</div>
</div>

    <script src="{{ asset('rolan/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <!-- <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js'></script> -->
  <!-- <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script> -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.12/jstree.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>


  <script>
  // Make allData global and available to all scripts
  const allData = {
      'marquee': {!! json_encode($combinedData) !!},
      'sdxperts': {!! json_encode($combinedData_sdx) !!},
      'mins': {!! json_encode($combinedData_mins) !!},
      'cores': {!! json_encode($combinedData_cores) !!}
  };

  $(document).ready(function() {
    function getTreeData(data) {
        var groupedData = {};
        data.forEach(function(item) {
            var date = moment(item.date).tz('America/New_York');
            var year = date.year();
            var month = date.format('MMMM');
            if (!groupedData[year]) groupedData[year] = {};
            if (!groupedData[year][month]) groupedData[year][month] = [];
            groupedData[year][month].push({
                date: date.toISOString(),
                win: item.win,
                loss: item.loss,
                profit: item.profit,
                sport_name: item.sport_name || '',
            });
        });
        var treeData = [];
        for (var year in groupedData) {
            var yearNode = { text: year, children: [] };
            for (var month in groupedData[year]) {
                var monthNode = {
                    text: month,
                    data: groupedData[year][month],
                    year: year,
                    month: month
                };
                yearNode.children.push(monthNode);
            }
            treeData.push(yearNode);
        }
        return treeData;
    }

    // Prepare treeData for each tab
    var treeDataMarquee = getTreeData(allData['marquee']);
    var treeDataSDXperts = getTreeData(allData['sdxperts']);
    var treeDataMins = getTreeData(allData['mins']);
    var treeDataCores = getTreeData(allData['cores']);

    const minsSportDisplayLabels = {
        MLB: 'MLB',
        NBA: 'NBA',
        NCAAB: 'CBB',
        NFL: 'NFL',
        NCAAF: 'CFB',
    };

    function formatMinsSportLabel(sportName) {
        if (!sportName) {
            return '';
        }
        return minsSportDisplayLabels[sportName] || sportName;
    }

    function minsSportLabelForItem(item, selectedFilterSport) {
        if (selectedFilterSport) {
            return formatMinsSportLabel(selectedFilterSport);
        }
        return formatMinsSportLabel(item && item.sport_name ? item.sport_name : '');
    }

    function generateContent(item, formattedDate, tabName, sportLabel) {
        const titles = {
            'marquee': 'Marquee',
            'sdxperts': 'SDXperts',
            'mins': '2 Mins Reports',
            'cores': '4 Core FB'
        };
        const sportSuffix = (tabName === 'mins' && sportLabel) ? ` (${sportLabel})` : '';
        return `
                    <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                        <div class="container_score1">
                            <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                <div class="row_score performance_height" style="height: 50px;">
                                    <div class="col col-heading">
                                <h2 style="text-align: center;font-weight: bold;">${titles[tabName]} ${formattedDate}${sportSuffix}</h2>
                                    </div>
                                </div>
                            </div>
                            <div style="display: flex; flex-direction: row; width: 100%; gap: 15px;">
                                <div class="row_score" style="height: 139px;width: 30%;">
                                    <div class="col col-heading">
                                        <h1> Wins </h1>
                                    </div>
                                    <div class="col col-display" style="width: 58%;padding: 25px 0px;margin-top: 9px; font-family: Poppins !important; font-size: 40px !important;">${item.win}</div>
                                </div>
                                <div class="row_score" style="height: 139px;width: 30%;">
                                    <div class="col col-heading">
                                        <h1> Loss </h1>
                                    </div>
                                    <div class="col col-display" style="width: 58%;padding: 25px 0px;margin-top: 9px; font-family: Poppins !important; font-size: 40px !important;">${item.loss}</div>
                                </div>
                                <div class="row_score" style="height: 139px;width: 40%;">
                                    <div class="col col-display profit_text" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray; font-family: Times New Roman;">Profit<br>${item.profit}</div>
                                </div>
                            </div>
                        </div>
                    </div>`;
    }

    // Date picker filter logic for all tabs
    function filterByDate(data, dateStr) {
        return data.filter(function(item) {
            return moment(item.date).format('YYYY-MM-DD') === dateStr;
        });
    }

    function filterByMonth(data, year, month) {
        return data.filter(function(item) {
            var d = moment(item.date);
            return d.year() === year && d.month() === month;
        });
    }

    function updateTabByDate(tabName, dateStr, monthYear) {
        let data = allData[tabName];
        let filtered = [];
        if (dateStr) {
            filtered = filterByDate(data, dateStr);
        } else if (monthYear) {
            filtered = filterByMonth(data, monthYear.year, monthYear.month);
        } else {
            filtered = data;
        }
        let content = '';
        if (filtered.length === 0) {
            var formattedDate = dateStr ? moment(dateStr).format('MMMM Do') : (monthYear ? moment({year: monthYear.year, month: monthYear.month}).format('MMMM YYYY') : '');
            content = `<div class=\"no-data-message\">No data available for ${formattedDate}</div>`;
        } else {
            filtered.forEach(function(item) {
                var formattedDate = moment(item.date).format('MMMM Do');
                content += generateContent(item, formattedDate, tabName);
            });
        }
        $('#show_spotlight_' + (
            tabName === 'marquee' ? '1' :
            tabName === 'sdxperts' ? '2' :
            tabName === 'mins' ? '3' :
            tabName === 'cores' ? '4' : ''
        )).html(content);
    }

    // Attach change event to all date pickers
    $('.date-picker').on('change', function() {
        const dateStr = $(this).val();
        const tabPane = $(this).closest('.tab-pane');
        const tabId = tabPane.attr('id');
        let tabName = '';
        if (tabId === 'marquee-pane') tabName = 'marquee';
        if (tabId === 'sdxperts-pane') tabName = 'sdxperts';
        if (tabId === 'mins-pane') tabName = 'mins';
        if (tabId === 'cores-pane') tabName = 'cores';
        if (tabName) {
            if (dateStr) {
                updateTabByDate(tabName, dateStr);
            } else {
                // Get month and year from Flatpickr instance
                const fp = this._flatpickr;
                const month = fp.currentMonth;
                const year = fp.currentYear;
                updateTabByDate(tabName, '', {year, month});
            }
        }
    });

    // Optionally, trigger change on page load to show today's data
    $('.date-picker').each(function() {
        $(this).trigger('change');
    });

    // --- 2 Mins Reports: Combined date and sport filter ---
    function updateMinsTabByFilters() {
        const selectedSport = $('#mins-sport-filter').val();
        const selectedDate = $('#mins-pane .date-picker').val();
        let filtered = allData['mins'];
        if (selectedSport) {
            filtered = filtered.filter(item => item.sport_name === selectedSport);
        }
        if (selectedDate) {
            filtered = filtered.filter(item => moment(item.date).format('YYYY-MM-DD') === selectedDate);
        }
        let content = '';
        if (filtered.length === 0) {
            var formattedDate = selectedDate ? moment(selectedDate).format('MMMM Do') : '';
            var sportText = selectedSport ? selectedSport + ' ' : '';
            content = `<div class=\"no-data-message\">No data available for ${sportText}${formattedDate}</div>`;
        } else {
            filtered.forEach(function(item) {
                var formattedDate = moment(item.date).format('MMMM Do');
                var sportLabel = minsSportLabelForItem(item, selectedSport);
                content += generateContent(item, formattedDate, 'mins', sportLabel);
            });
        }
        $('#show_spotlight_3').html(content);
    }
    $('#mins-pane .date-picker').on('change', updateMinsTabByFilters);
    $('#mins-sport-filter').on('change', updateMinsTabByFilters);

    // Marquee
    $('#tree-container').jstree({
        'core': {
            'data': treeDataMarquee
        }
    }).on('select_node.jstree', function(e, data) {
        var node = data.node;
        var items = node.data;
        if (items && Array.isArray(items)) {
            var content = '';
            items.forEach(function(item) {
                var formattedDate = moment(item.date).format('MMMM Do');
                content += generateContent(item, formattedDate, 'marquee');
            });
            $('#show_spotlight_1').html(content);
        }
    });

    // SDXperts
    $('#tree-container2').jstree({
        'core': {
            'data': treeDataSDXperts
        }
    }).on('select_node.jstree', function(e, data) {
        var node = data.node;
        var items = node.data;
        if (items && Array.isArray(items)) {
            var content = '';
            items.forEach(function(item) {
                var formattedDate = moment(item.date).format('MMMM Do');
                content += generateContent(item, formattedDate, 'sdxperts');
            });
            $('#show_spotlight_2').html(content);
        }
    });

    // 2 Mins Reports
    $('#tree-container3').jstree({
        'core': {
            'data': treeDataMins
        }
    }).on('select_node.jstree', function(e, data) {
        var node = data.node;
        var items = node.data;
        if (items && Array.isArray(items)) {
            var content = '';
            var selectedSport = $('#mins-sport-filter').val();
            items.forEach(function(item) {
                var formattedDate = moment(item.date).format('MMMM Do');
                var sportLabel = minsSportLabelForItem(item, selectedSport);
                content += generateContent(item, formattedDate, 'mins', sportLabel);
            });
            $('#show_spotlight_3').html(content);
        }
    });

    // Sports filter for 2 Mins Reports
    const minsSports = [...new Set(allData['mins'].map(item => item.sport_name).filter(Boolean))];
    const $minsSportFilter = $('#mins-sport-filter');
    
    // Populate sports dropdown
    minsSports.forEach(sport => {
        $minsSportFilter.append(`<option value="${sport}">${sport}</option>`);
    });

    function syncMinsSportLegend() {
        const selected = $minsSportFilter.val();
        $('#mins-sport-legend .alltime-mins-sport-row').each(function () {
            const $row = $(this);
            const sport = String($row.data('sport') ?? '');
            const hasData = sport === '' || minsSports.indexOf(sport) !== -1;
            $row.prop('hidden', !hasData);
            $row.toggleClass('is-active', sport === selected);
        });
    }

    $('#mins-sport-legend').on('click', '.alltime-mins-sport-row', function () {
        if (this.hidden) {
            return;
        }
        const sport = String($(this).data('sport') ?? '');
        $minsSportFilter.val(sport).trigger('change');
    });

    function refreshMinsTreeBySport() {
        const selectedSport = $minsSportFilter.val();
        let filteredData = allData['mins'];

        if (selectedSport) {
            filteredData = filteredData.filter(item => item.sport_name === selectedSport);
        }

        const filteredTreeData = getTreeData(filteredData);
        $('#tree-container3').jstree(true).settings.core.data = filteredTreeData;
        $('#tree-container3').jstree(true).refresh();
        $('#show_spotlight_3').empty();
        syncMinsSportLegend();
    }

    $minsSportFilter.on('change', refreshMinsTreeBySport);
    syncMinsSportLegend();

    // 4 Core FB
    $('#tree-container4').jstree({
            'core': {
            'data': treeDataCores
            }
        }).on('select_node.jstree', function(e, data) {
            var node = data.node;
            var items = node.data;
            if (items && Array.isArray(items)) {
                var content = '';
                items.forEach(function(item) {
                    var formattedDate = moment(item.date).format('MMMM Do');
                content += generateContent(item, formattedDate, 'cores');
            });
            $('#show_spotlight_4').html(content);
        }
    });
  });
    </script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function generateCalendar() {
        const now = new Date();
        const currentMonth = now.getMonth();
        const currentYear = now.getFullYear();
        const firstDay = new Date(currentYear, currentMonth, 1);
        const lastDay = new Date(currentYear, currentMonth + 1, 0);
        const firstDayIndex = firstDay.getDay();
        const totalDays = lastDay.getDate();
        const calendarBody = document.querySelector('.calendar-widget tbody');
        if (!calendarBody) return; // Prevent error if element is missing
        let date = 1;
        let html = '';
        for (let i = 0; i < 6; i++) {
            html += '<tr>';
            for (let j = 0; j < 7; j++) {
                if (i === 0 && j < firstDayIndex) {
                    html += '<td></td>';
                } else if (date > totalDays) {
                    html += '<td></td>';
                } else {
                    html += `<td>${date}</td>`;
                    date++;
                }
            }
            html += '</tr>';
            if (date > totalDays) {
                break;
            }
        }
        calendarBody.innerHTML = html;
    }
    generateCalendar();
});
    </script>

<script>
// Set default date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const dateInputs = document.querySelectorAll('.date-picker');
    dateInputs.forEach(input => {
        input.value = today;
        input.addEventListener('change', function(e) {
            // You can add any date change handling here if needed
            console.log('Selected date:', e.target.value);
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Flatpickr with clear button
    const dateInputs = document.querySelectorAll('.date-picker');
    dateInputs.forEach(input => {
        flatpickr(input, {
            dateFormat: "Y-m-d",
            defaultDate: "today",
            inline: true, // Always show the calendar
            static: true,
            allowInput: true,
            onChange: function(selectedDates, dateStr, instance) {
                // You can handle date selection here
                console.log('Selected date:', dateStr);
            },
            onReady: function(selectedDates, dateStr, instance) {
                // Add clear button if not present
                if (!instance.calendarContainer.querySelector('.flatpickr-clear')) {
                    const clearBtn = document.createElement('button');
                    clearBtn.type = 'button';
                    clearBtn.className = 'flatpickr-clear';
                    clearBtn.textContent = 'Clear';
                    clearBtn.style.margin = '10px auto 0 auto';
                    clearBtn.style.display = 'block';
                    clearBtn.onclick = function() {
                        instance.clear();
                        // Trigger change event for jQuery listeners
                        input.value = '';
                        var event = new Event('change', { bubbles: true });
                        input.dispatchEvent(event);
                    };
                    instance.calendarContainer.appendChild(clearBtn);
                }
            }
        });
    });
});
</script>

<script>
$(document).ready(function() {
    // Function to update statistics for a specific tab
    function updateStatistics(tabPaneId, category, sport = '') {
        $.ajax({
            url: '/get-box-statistics',
            method: 'GET',
            data: { category: category, sport: sport }, // send sport if provided
            success: function(response) {
                const tabContent = $('#' + tabPaneId);

                function formatProfit(val) {
                    val = Number(val);
                    if (val > 0) return '+' + val;
                    return val;
                }

                // Update Last 7 Days box
                tabContent.find('.last7days-wins').text(response.last7Days.wins);
                tabContent.find('.last7days-losses').text(response.last7Days.losses);
                tabContent.find('.last7days-profit').html('Profit<br>' + formatProfit(response.last7Days.profit));

                // Update Yesterday box
                tabContent.find('.yesterday-wins').text(response.yesterday.wins);
                tabContent.find('.yesterday-losses').text(response.yesterday.losses);
                tabContent.find('.yesterday-profit').html('Profit<br>' + formatProfit(response.yesterday.profit));

                // Update Last 30 Days box
                tabContent.find('.last30days-wins').text(response.last30Days.wins);
                tabContent.find('.last30days-losses').text(response.last30Days.losses);
                tabContent.find('.last30days-profit').html('Profit<br>' + formatProfit(response.last30Days.profit));

                // Log the response for debugging
                console.log('Statistics updated for', category, sport, ':', response);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching statistics:', error);
            }
        });
    }

    // Tab click handler
    $('.nav-link').on('click', function() {
        const tabId = $(this).attr('id');
        let category = 'spotlight';
        let tabPaneId = '';
        let sport = '';

        if (tabId === 'marquee-tab') {
            category = 'spotlight';
            tabPaneId = 'marquee-pane';
        } else if (tabId === 'sdxperts-tab') {
            category = 'sdxperts';
            tabPaneId = 'sdxperts-pane';
        } else if (tabId === 'mins-tab') {
            category = '2minutes';
            tabPaneId = 'mins-pane';
            sport = $('#mins-sport-filter').val(); // get selected sport
        } else if (tabId === 'cores-tab') {
            category = '4core';
            tabPaneId = 'cores-pane';
        }

        setTimeout(() => {
            updateStatistics(tabPaneId, category, sport);
        }, 100);
    });

    // Initial load for the active tab
    const activeTab = $('.nav-link.active').attr('id');
    let initialCategory = 'spotlight';
    let initialTabPaneId = 'marquee-pane';
    let initialSport = '';

    if (activeTab === 'sdxperts-tab') {
        initialCategory = 'sdxperts';
        initialTabPaneId = 'sdxperts-pane';
    } else if (activeTab === 'mins-tab') {
        initialCategory = '2minutes';
        initialTabPaneId = 'mins-pane';
        initialSport = $('#mins-sport-filter').val();
    } else if (activeTab === 'cores-tab') {
        initialCategory = '4core';
        initialTabPaneId = 'cores-pane';
    }

    setTimeout(() => {
        updateStatistics(initialTabPaneId, initialCategory, initialSport);
    }, 100);

    // Listen for changes on the 2 Mins Reports sport dropdown
    $('#mins-sport-filter').on('change', function() {
        const selectedSport = $(this).val();
        updateStatistics('mins-pane', '2minutes', selectedSport);
    });
});
</script>

@endsection