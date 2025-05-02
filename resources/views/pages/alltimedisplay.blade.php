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
                                                            <img src="{{ asset('img/banner-img-2.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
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
                                                        <img src="{{ asset('img/banner-img-2.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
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
                                                        <img src="{{ asset('img/banner-img-2.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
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

                                <!-- Right Treeview Selection (20%) -->
                                <div class="col-2-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="tree-title">All Time</div>
                                            <div class="treeview-container">
                                                <div id="tree-container3" class="custom-tree"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                <div class="row">
                                        <div class="col-sm-2"><div id="tree-container3"></div></div>
                                        <div class="col-sm-10"><div id="show_spotlight_3" class="row"></div></div>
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
                                                        <img src="{{ asset('img/banner-img-2.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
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
  $(document).ready(function() {
    // Store all data sets
    const allData = {
        'marquee': {!! json_encode($combinedData) !!},
        'sdxperts': {!! json_encode($combinedData_sdx) !!},
        'mins': {!! json_encode($combinedData_mins) !!},
        'cores': {!! json_encode($combinedData_cores) !!}
    };

    // Track active tab and selected month
    let activeTab = 'marquee';
    let selectedMonth = null;

    // Handle tab changes
    $('.nav-link').on('click', function() {
        const tabId = $(this).attr('id');
        if (tabId.includes('home')) activeTab = 'marquee';
        else if (tabId.includes('sdxperts')) activeTab = 'sdxperts';
        else if (tabId.includes('2minutes')) activeTab = 'mins';
        else if (tabId.includes('4core')) activeTab = 'cores';
    });

    // Function to generate content
    function generateContent(item, formattedDate, tabName) {
        const titles = {
            'marquee': 'Marquee',
            'sdxperts': 'SDXperts',
            'mins': '2 Mins Reports',
            'cores': '4 Core FB'
        };
        
        return `
                    <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                        <div class="container_score1">
                            <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                <div class="row_score performance_height" style="height: 50px;">
                                    <div class="col col-heading">
                                <h2 style="text-align: center;font-weight: bold;">${titles[tabName]} ${formattedDate}</h2>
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

    // Initialize Flatpickr calendars
    const calendars = {};
    document.querySelectorAll('.date-picker').forEach((input, index) => {
        // Add clear button to each date picker wrapper
        const datePickerWrapper = $(input).closest('.date-picker-wrapper');
        datePickerWrapper.append('<button class="calendar-clear-btn">Clear</button>');

        // Initialize calendar
        calendars[`calendar${index}`] = flatpickr(input, {
            dateFormat: "Y-m-d",
            defaultDate: "today",
            inline: true,
            static: true,
            onChange: function(selectedDates, dateStr, instance) {
                const selectedDate = moment(dateStr);
                selectedMonth = selectedDate.format('YYYY-MM');
                const currentData = allData[activeTab];
                const spotlightId = index === 0 ? '1' : 
                                  index === 1 ? '2' :
                                  index === 2 ? '3' : '4';

                // Filter data for the selected date
                const dateData = currentData.filter(data => {
                    const dataDate = moment(data.date);
                    return dataDate.format('YYYY-MM-DD') === selectedDate.format('YYYY-MM-DD');
                });

                // Generate content for the selected date
                if (dateData.length > 0) {
                    const item = dateData[0];
                    const formattedDate = selectedDate.format('MMMM Do');
                    const content = generateContent(item, formattedDate, activeTab);
                    $(`#show_spotlight_${spotlightId}`).html(content);
                } else {
                    const formattedDate = selectedDate.format('MMMM Do');
                    $(`#show_spotlight_${spotlightId}`).html(`
                        <div class="col-12 text-center">
                            <h3 style="color: #001E5F; margin: 20px 0;">No data available for ${formattedDate}</h3>
                                    </div>
                    `);
                }
            }
        });

        // Handle clear button click
        datePickerWrapper.find('.calendar-clear-btn').on('click', function() {
            const calendar = calendars[`calendar${index}`];
            const currentDate = calendar.selectedDates[0];
            const monthStart = moment(currentDate).startOf('month').format('YYYY-MM-DD');
            
            // Clear the selection and set view to current month
            calendar.setDate(monthStart, false);
            calendar.clear();

            // Show all data for the month
            const currentData = allData[activeTab];
            const monthData = currentData.filter(data => {
                const dataDate = moment(data.date);
                return dataDate.format('YYYY-MM') === moment(monthStart).format('YYYY-MM');
            });

            // Generate content for the month
            if (monthData.length > 0) {
                const content = monthData.map(item => {
                    const formattedDate = moment(item.date).format('MMMM Do');
                    return generateContent(item, formattedDate, activeTab);
                }).join('');
                $(`#show_spotlight_${index === 0 ? '1' : index === 1 ? '2' : index === 2 ? '3' : '4'}`).html(content);
            } else {
                const formattedMonth = moment(monthStart).format('MMMM YYYY');
                $(`#show_spotlight_${index === 0 ? '1' : index === 1 ? '2' : index === 2 ? '3' : '4'}`).html(`
                    <div class="col-12 text-center">
                        <h3 style="color: #001E5F; margin: 20px 0;">No data available for ${formattedMonth}</h3>
                                </div>
                `);
        }
    });
});

    // Prepare the data for the tree view
        var groupedData = {};
    var combinedData = {!! json_encode($combinedData) !!};
        combinedData.forEach(function(data) {
            var date = moment(data.date).tz('America/New_York');
            var year = date.year();
            var month = date.format('MMMM');

            if (!groupedData[year]) {
                groupedData[year] = {};
            }

            if (!groupedData[year][month]) {
                groupedData[year][month] = [];
            }

            groupedData[year][month].push({
                date: date.toISOString(),
                win: data.win,
                loss: data.loss,
                profit: data.profit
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

    // Initialize the tree view with modified select handler
    $('#tree-container').jstree({
            'core': {
                'data': treeData
            }
    }).on('select_node.jstree', function(e, data) {
        var node = data.node;

        // Update calendar if month node is selected
        if (node.original && node.original.year && node.original.month) {
            const year = parseInt(node.original.year);
            const month = moment().month(node.original.month).format('M') - 1; // Convert month name to 0-based index
            
            // Update calendar to show selected month/year
            const targetDate = new Date(year, month, 1);
            Object.values(calendars).forEach(calendar => {
                calendar.setDate(targetDate, false);
            });
        }

        // Handle data display
            var items = node.data;
            if (items && Array.isArray(items)) {
                var content = '';
                items.forEach(function(item) {
                    var formattedDate = moment(item.date).format('MMMM Do');
                    content += `
                        <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                            <div class="container_score1">
                                <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                    <div class="row_score performance_height" style="height: 50px;">
                                        <div class="col col-heading">
                                        <h2 style="text-align: center;font-weight: bold;">Marquee ${formattedDate}</h2>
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
                });
            $('#show_spotlight_1').html(content);
            }
        });

    // Initialize other tree containers with the same functionality
    ['tree-container2', 'tree-container3', 'tree-container4'].forEach((containerId, index) => {
        $(`#${containerId}`).jstree({
            'core': {
                'data': treeData
            }
        }).on('select_node.jstree', function(e, data) {
            var node = data.node;
            
            // Update calendar if month node is selected
            if (node.original && node.original.year && node.original.month) {
                const year = parseInt(node.original.year);
                const month = moment().month(node.original.month).format('M') - 1;
                
                // Update corresponding calendar
                const targetDate = new Date(year, month, 1);
                if (calendars[`calendar${index + 1}`]) {
                    calendars[`calendar${index + 1}`].setDate(targetDate, false);
                }
            }

            // Handle data display
            var items = node.data;
            if (items && Array.isArray(items)) {
                var content = '';
                items.forEach(function(item) {
                    var formattedDate = moment(item.date).format('MMMM Do');
                    content += `
                        <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                            <div class="container_score1">
                                <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                    <div class="row_score performance_height" style="height: 50px;">
                                        <div class="col col-heading">
                                            <h2 style="text-align: center;font-weight: bold;">Marquee ${formattedDate}</h2>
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
                });
                $(`#show_spotlight_${index + 2}`).html(content);
            }
        });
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
    // Initialize Flatpickr
    const dateInputs = document.querySelectorAll('.date-picker');
    dateInputs.forEach(input => {
        flatpickr(input, {
            dateFormat: "Y-m-d",
            defaultDate: "today",
            inline: true, // Always show the calendar
            static: true,
            onChange: function(selectedDates, dateStr, instance) {
                // You can handle date selection here
                console.log('Selected date:', dateStr);
            }
        });
    });
});
</script>

<script>
$(document).ready(function() {
    // Function to update statistics for a specific tab
    function updateStatistics(tabPaneId, category) {
        $.ajax({
            url: '/get-box-statistics',
            method: 'GET',
            data: { category: category },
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

        if (tabId === 'marquee-tab') {
            category = 'spotlight';
            tabPaneId = 'marquee-pane';
        } else if (tabId === 'sdxperts-tab') {
            category = 'sdxperts';
            tabPaneId = 'sdxperts-pane';
        } else if (tabId === 'mins-tab') {
            category = '2minutes';
            tabPaneId = 'mins-pane';
        } else if (tabId === 'cores-tab') {
            category = '4core';
            tabPaneId = 'cores-pane';
        }

        updateStatistics(tabPaneId, category);
    });

    // Initial load for the active tab
    const activeTab = $('.nav-link.active').attr('id');
    let initialCategory = 'spotlight';
    let initialTabPaneId = 'marquee-pane';

    if (activeTab === 'sdxperts-tab') {
        initialCategory = 'sdxperts';
        initialTabPaneId = 'sdxperts-pane';
    } else if (activeTab === 'mins-tab') {
        initialCategory = '2minutes';
        initialTabPaneId = 'mins-pane';
    } else if (activeTab === 'cores-tab') {
        initialCategory = '4core';
        initialTabPaneId = 'cores-pane';
    }

    updateStatistics(initialTabPaneId, initialCategory);
});
</script>

@endsection