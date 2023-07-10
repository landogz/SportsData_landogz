@extends('layouts.default')
@section('content')

<style>
    .result-no-padding{
        padding: 0 !important;
    }

    .result-result-no-padding{
        padding-top: 2rem !important;
    }
    .result .result-sheet-cover:last-child .result-sheet {
        margin-bottom: 3rem;
    }
    .team-table {
        display: flex;
        justify-content: space-around;
        align-items: center;
        box-shadow: 0px 2px 7px 0px rgba(42, 42, 42, 0.08);
        background: #fff;
        padding: 1rem;
    }
    li.team-name {
        font-size: 10px;  
        padding: 5px 0px 5px 0px !important;
        margin: 0 !important;
    }
    td.team-name {
        font-size: 11px !important;
    }
    .result .result-sheet .table tbody td.score {
        font-size: 12.5px !important;
        color: #111705;
    }
    td.score.text-orange {
        color: #ff6000 !important;
    }
    li.score-number {
        margin: 1rem 0.5rem 1rem 0.5rem;
        font-size: 11px !important;
        text-align: left;
        display: flex;
        justify-content: center;
    }
    li.score-text-orange {
        margin: 1.5rem 0.5rem 1.5rem 0rem;
        font-size: 8.5px !important;
        text-align: left;
    }
    li.team-name-text {
        /* margin: 1rem 0.5rem 1rem 0rem; */
        margin: 1rem 1.5rem 1rem 1.5rem;
        font-size: 11px !important;
        text-align: left;
    }
    .circle-icon {
      font-size: 13px;
    }
    .result .result-sheet .table tbody tr th span.icon {
        display: unset !important;
        margin-right: 20px !important;
    }
    .result .result-sheet .table th, .result .result-sheet .table td {
        height: 50px !important;
    }
    .result .result-sheet .table tbody tr th span.icon {
        font-size: 0px !important; 
    }
    img.center-icons {
        display: flex;
        height: 100%; /* Adjust the height value as needed */
        object-fit: contain; /* Preserve aspect ratio of the image */
    }
    td {
      width: unset !important;
    }
    .table tr {
        white-space: nowrap !important;
    }
</style>

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix result-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2>Final Results</h2>
                    <ul>
                        <li>
                            <a href="{{url('home')}}">Home</a>
                        </li>
                        <li>
                            Final Results
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end -->

<!-- betting begin -->
<div class="betting" id="in_play">
   <div class="container">
      <div class="betting-table">
        
         <div class="row">
            <div class="col-xl-2 col-lg-2">
               <div class="bett-menu">
                  <ul class="nav nav-tabs" id="myTab" role="tablist">
                     <li class="nav-item">
                        <a class="nav-link active" id="all-sports-tab" data-toggle="tab" href="#all-sports" role="tab" aria-controls="all-sports" aria-selected="true">
                        <i class="fa-solid fa-medal"></i>
                        <span class="text"> all sports </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="football-tab" data-toggle="tab" href="#football" role="tab" aria-controls="football" aria-selected="false">
                        <i class="fa-solid fa-football"></i>
                        <span class="text"> football </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="basketball-tab" data-toggle="tab" href="#basketball" role="tab" aria-controls="basketball" aria-selected="false">
                           <!-- <i class="flaticon-basketball-ball-variant"></i> -->
                           <i class="fa-solid fa-basketball"></i>
                           <span class="text"> Basketball </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="basketball-tab" data-toggle="tab" href="#baseball" role="tab" aria-controls="baseball" aria-selected="false">
                        <i class="fa-solid fa-baseball-bat-ball"></i>
                        <span class="text"> Baseball </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="hockey-tab" data-toggle="tab" href="#hockey" role="tab" aria-controls="hockey" aria-selected="false">
                        <i class="fa-solid fa-hockey-puck"></i>
                        <span class="text"> Ice hockey </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="volleyball-tab" data-toggle="tab" href="#volleyball" role="tab" aria-controls="volleyball" aria-selected="false">
                        <i class="fa-solid fa-volleyball"></i>
                        <span class="text"> FIFA </span>
                        </a>
                     </li>
                  <!--    <li class="nav-item">
                        <a class="nav-link" id="badminton-tab" data-toggle="tab" href="#badminton" role="tab" aria-controls="badminton" aria-selected="false">
                        <i class="fa-solid fa-golf-ball-tee"></i>
                        <span class="text"> GOLF </span>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="tennis-tab" data-toggle="tab" href="#tennis" role="tab" aria-controls="tennis" aria-selected="false">
                        <i class="fa-solid fa-baseball"></i>
                        <span class="text"> tennis </span>
                        </a>
                     </li> -->
                  </ul>
               </div>
            </div>
            <div class="col-xl-10 col-lg-10">
               <!-- <div class="tab-content bet-tab-content" id="myTabContent">
                  <div class="tab-pane fade show active" id="all-sports" role="tabpanel" aria-labelledby="all-sports-tab">
                     <div class="row sport-content-title">
                        <div class="col-xl-8 col-lg-6 ">
                           <h3>All Sports <span class="sport-content-conter">[30]</span>
                           </h3>
                        </div>
                        <div class="col-xl-4 col-lg-6" id="spor" style="margin-top: 15px;">
                        <span class="sport-content-conter" style="color: black !important; margin-left:-66px;">
                           <a href="#">SATURDAY </a> | <a href="#">SUNDAY DECEMBER 19</a>&nbsp; | <a href="#">MONDAY</a>
                           </span>
                        </div>
                     </div>
                     <div class="sports-list">
                        <h4 class="title text-center">
                        <div class="container">
                           <div class="column1" id="header_">
                              <div class="part-icon">
                                 <img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="70">
                              </div>
                           </div>
                        <div class="column">
                           <p style="margin-top: 7px;">
							  <label class="toggleSwitch xlarge">
							        <input type="checkbox" id="option_all" checked="" />
							        <span>
							            <span>1st Half</span>
							            <span>Game</span>
							        </span>
							        <a></a>
							    </label>
							</p>
                     </div>
                  </h4>  
                        <br> 
                        <div style="overflow-x:scroll;"> -->

                            <!--NEW TABLE-->

                            <div class="filter-menu custom-margin-bottom-filter-menu">
                                <div class="row">
                                    <div class="col-xl-4 col-lg-4 col-md-4">
                                        <div class="form-group">
                                            <div class="form-control select-rolan">
                                                    <!-- <p style="padding-top:10px;"><a href="#">YESTERDAY</a> | <a href="#">TODAY</a></p> -->
                                                    <p><a href="{{url('results')}}">Today</a></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-xl-4 col-lg-4 col-md-4">
                                        <div class="form-group">
                                            <select class="form-control select-rolan">
                                                <option>CHOOSE SPORTS</option>
                                                <option>All Sports</option>
                                                <option>Football</option>
                                                <option>Basketball</option>
                                                <option>Baseball</option>
                                                <option>Hocky</option>
                                                <option>Fifa</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-md-4">
                                        <div class="form-group">
                                            <select class="form-control select-rolan">
                                                <option>CHOOSE LEAGUE</option>
                                                <option>All Leagues</option>
                                                <option>Football</option>
                                                <option>NFL, NCAAF, CFL, USFL</option>
                                                <option>Basketball</option>
                                                <option>NBA, NCAAB, WNBA</option>
                                                <option>Baseball, MLB</option>
                                                <option>Hockey, NHL</option>
                                                <option>Fifa</option>
                                                <option>EPL, Champions, La Liga, MLS, Primera (MX)</option>
                                            </select>
                                        </div>
                                    </div> -->
                                </div>
                            </div>

                            <!-----------------------table 1 start-------------------------------->
                            <div class="tab-content bet-tab-content" id="myTabContent">
                              <div class="tab-pane fade show active" id="all-sports" role="tabpanel" aria-labelledby="all-sports-tab">
                                <div class="result result-no-padding">
                                    <div class="result-sheet-cover">
                                        <div class="result-sheet result-result-no-padding">
                                          <ul class="team-table">
                                            <li>
                                              <img src="{{ asset('img/logos/nba-logo-transparent_border.png') }}" alt="" height="50">
                                            </li>
                                            <li>
                                              <h6>NBA</h6>
                                            </li>
                                            <li>
                                              <h6>FINAL</h6>
                                            </li>
                                            <li>
                                              <h6>MONDAY <i class="fa-solid fa-circle circle-icon"></i> DECEMBER 19</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 1</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 2</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 3</h6>
                                            </li>
                                          </ul>
                                            <!-- <h4 class="result-title">BBPL 2019 Semi Final</h4> -->
                                            <table class="table">
                                                <thead class="custom-head-black">
                                                    <tr>
                                                        <th scope="col"></th>
                                                        <th scope="col"> TIME</th>
                                                        <th scope="col">EVENT</th>
                                                        <th scope="col">OPEN</th>
                                                        <th scope="col">Current</th>
                                                        <th scope="col">MLINE</th>
                                                        <th scope="col">(1ST HL)</th>
                                                        <th scope="col">1HSC</th>
                                                        <th scope="col">FScore</th>
                                                        <th scope="col">ATS</th>
                                                        <!-- <th scope="col"></th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/nfllogo/buf.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/nfllogo/mia.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Buffalo</li>
                                                          <li class="team-name-text">520 Miami</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                              <img src="{{ asset('img/nfllogo/nyj.png') }}" class="center-icons mb-2" alt="NFL" height="35">
                                                              <img src="{{ asset('img/nfllogo/bal.png') }}" class="center-icons" alt="NFL" height="35">
                                                          </span>
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 N.Y. Jets</li>
                                                          <li class="team-name-text">520 Baltimore</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                              </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <!-----------------------table 1 end-------------------------------->

                            <!-----------------------table 2 start-------------------------------->
                                <div class="result result-no-padding">
                                    <div class="result-sheet-cover">
                                        <div class="result-sheet result-result-no-padding">
                                          <ul class="team-table">
                                            <li>
                                              <img src="{{ asset('img/logos/nbalogo.png') }}" alt="" height="50">
                                            </li>
                                            <li>
                                              <h6>BASEBALL</h6>
                                            </li>
                                            <li>
                                              <h6>FINAL</h6>
                                            </li>
                                            <li>
                                              <h6>MONDAY <i class="fa-solid fa-circle circle-icon"></i> DECEMBER 19</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 1</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 2</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 3</h6>
                                            </li>
                                          </ul>
                                            <!-- <h4 class="result-title">BBPL 2019 Semi Final</h4> -->
                                            <table class="table">
                                                <thead class="custom-head-black">
                                                    <tr>
                                                        <th scope="col"></th>
                                                        <th scope="col"> TIME</th>
                                                        <th scope="col">EVENT</th>
                                                        <th scope="col">Pitcher</th>
                                                        <th scope="col">OPEN</th>
                                                        <th scope="col">Current</th>
                                                        <th scope="col">Rline</th>
                                                        <th scope="col">1st5L</th>
                                                        <th scope="col">F5Sc</th>
                                                        <th scope="col">FScore</th>
                                                        <th scope="col">ATS</th>
                                                        <!-- <th scope="col"></th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/nbalogo/bos.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/nbalogo/bk.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                            <img src="{{ asset('img/nbalogo/bos.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                            <img src="{{ asset('img/nbalogo/bk.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Boston</li>
                                                          <li class="team-name-text">520 Brooklyn</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/nbalogo/chi.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/nbalogo/cle.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                              <img src="{{ asset('img/nbalogo/chi.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                              <img src="{{ asset('img/nbalogo/cle.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Chicago</li>
                                                          <li class="team-name-text">520 Cleveland</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                              </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <!-----------------------table 2 end-------------------------------->

                            <!-----------------------table 3 start-------------------------------->
                            <div class="result result-no-padding">
                              <div class="result-sheet-cover">
                                  <div class="result-sheet result-result-no-padding">
                                    <ul class="team-table">
                                      <li>
                                        <img src="{{ asset('img/logos/fifa.png') }}" alt="" height="50">
                                      </li>
                                      <li>
                                        <h6>FIFA</h6>
                                      </li>
                                      <li>
                                        <h6>FINAL</h6>
                                      </li>
                                      <li>
                                        <h6>MONDAY <i class="fa-solid fa-circle circle-icon"></i> DECEMBER 19</h6>
                                      </li>
                                      <li>
                                        <h6>SBOOK 1</h6>
                                      </li>
                                      <li>
                                        <h6>SBOOK 2</h6>
                                      </li>
                                      <li>
                                        <h6>SBOOK 3</h6>
                                      </li>
                                    </ul>
                                      <!-- <h4 class="result-title">BBPL 2019 Semi Final</h4> -->
                                      <table class="table">
                                          <thead class="custom-head-black">
                                              <tr>
                                                  <th scope="col"></th>
                                                  <th scope="col"> TIME</th>
                                                  <th scope="col">EVENT</th>
                                                  <th scope="col">OPEN</th>
                                                  <th scope="col">Match</th>
                                                  <th scope="col">OU</th>
                                                  <th scope="col">Draw</th>
                                                  <th scope="col">Goal</th>
                                                  <th scope="col">FScore</th>
                                                  <th scope="col">ATS</th>
                                                  <!-- <th scope="col"></th> -->
                                              </tr>
                                          </thead>
                                          <tbody>
                                              <tr>
                                                  <th scope="row">
                                                      <span class="icon">
                                                        <img src="{{ asset('img/mlblogo/cle.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                        <img src="{{ asset('img/mlblogo/min.png') }}" class="center-icons" alt="NFL" height="100%">
                                                      </span>
                                                      <!-- <span class="icon">
                                                        <img src="{{ asset('img/mlblogo/cle.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                        <img src="{{ asset('img/mlblogo/min.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                      </span> -->
                                                  </th>
                                                  <td class="date">09:00PM EST</td>
                                                  <td class="team-name">
                                                    <ul>
                                                      <li class="team-name-text">519 Cleveland</li>
                                                      <li class="team-name-text">520 Minnesota</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">-4</li>
                                                      <li class="score-number">232</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">-4</li>
                                                      <li class="score-number">232</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">-190</li>
                                                      <li class="score-number">165</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">-59</li>
                                                      <li class="score-number">50</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">111</li>
                                                      <li class="score-number">100</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">111</li>
                                                      <li class="score-number">100</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score text-orange">
                                                    <ul>
                                                      <li class="score-text-orange">UTAH W</li>
                                                      <li class="score-text-orange">UND 232</li>
                                                    </ul>
                                                  </td>
                                                  <!-- <td>
                                                      <a href="#">
                                                          <span class="view-icon">
                                                              <i class="fas fa-ellipsis-v"></i>
                                                          </span>
                                                      </a>
                                                  </td> -->
                                              </tr>
                                              <tr>
                                                  <th scope="row">
                                                      <span class="icon">
                                                        <img src="{{ asset('img/nbalogo/chi.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                        <img src="{{ asset('img/nbalogo/cle.png') }}" class="center-icons" alt="NFL" height="100%">
                                                      </span>
                                                      <!-- <span class="icon">
                                                          <img src="{{ asset('img/nbalogo/chi.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          <img src="{{ asset('img/nbalogo/cle.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                      </span> -->
                                                  </th>
                                                  <td class="date">09:00PM EST</td>
                                                  <td class="team-name">
                                                    <ul>
                                                      <li class="team-name-text">519 Chicago</li>
                                                      <li class="team-name-text">520 Cleveland</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">-4</li>
                                                      <li class="score-number">232</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">-4</li>
                                                      <li class="score-number">232</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">-190</li>
                                                      <li class="score-number">165</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">-59</li>
                                                      <li class="score-number">50</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">111</li>
                                                      <li class="score-number">100</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score">
                                                    <ul>
                                                      <li class="score-number">111</li>
                                                      <li class="score-number">100</li>
                                                    </ul>
                                                  </td>
                                                  <td class="score text-orange">
                                                    <ul>
                                                      <li class="score-text-orange">UTAH W</li>
                                                      <li class="score-text-orange">UND 232</li>
                                                    </ul>
                                                  </td>
                                                  <!-- <td>
                                                      <a href="#">
                                                          <span class="view-icon">
                                                              <i class="fas fa-ellipsis-v"></i>
                                                          </span>
                                                      </a>
                                                  </td> -->
                                              </tr>
                                          </tbody>
                                      </table>
                                  </div>
                              </div>
                            </div>
                            <!-----------------------table 3 end-------------------------------->



                            <!--/NEW TABLE-->
                        </div>
                        <!-----------------Nav tabs end------------------>

                        <div class="tab-pane fade" id="football" role="tabpanel" aria-labelledby="football-tab">
                            <!-----------------------table 1 start-------------------------------->
                                <div class="result result-no-padding">
                                    <div class="result-sheet-cover">
                                        <div class="result-sheet result-result-no-padding">
                                          <ul class="team-table">
                                            <li>
                                              <img src="{{ asset('img/logos/nfl_logo (1) 1_border.png') }}" alt="" height="50">
                                            </li>
                                            <li>
                                              <h6>NFL</h6>
                                            </li>
                                            <li>
                                              <h6>FINAL</h6>
                                            </li>
                                            <li>
                                              <h6>MONDAY <i class="fa-solid fa-circle circle-icon"></i> DECEMBER 19</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 1</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 2</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 3</h6>
                                            </li>
                                          </ul>
                                            <!-- <h4 class="result-title">BBPL 2019 Semi Final</h4> -->
                                            <table class="table">
                                                <thead class="custom-head-black">
                                                    <tr>
                                                        <th scope="col"></th>
                                                        <th scope="col"> TIME</th>
                                                        <th scope="col">EVENT</th>
                                                        <th scope="col">OPEN</th>
                                                        <th scope="col">MLINE</th>
                                                        <th scope="col">(1ST HIL)</th>
                                                        <th scope="col">1HSC</th>
                                                        <th scope="col">FSCORE</th>
                                                        <th scope="col">ATS</th>
                                                        <!-- <th scope="col"></th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/nfllogo/buf.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/nfllogo/mia.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                            <img src="{{ asset('img/nfllogo/buf.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                            <img src="{{ asset('img/nfllogo/mia.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Buffalo</li>
                                                          <li class="team-name-text">520 Miami</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/nfllogo/nyj.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/nfllogo/bal.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                              <img src="{{ asset('img/nfllogo/nyj.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                              <img src="{{ asset('img/nfllogo/bal.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519  N.Y. Jets</li>
                                                          <li class="team-name-text">520  Baltimore</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                              </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <!-----------------------table 1 end-------------------------------->
                        </div>
                        <!-----------------Nav tabs end------------------>

                        <div class="tab-pane fade" id="basketball" role="tabpanel" aria-labelledby="basketball-tab">
                              <!-----------------------table 1 start-------------------------------->
                                <div class="result result-no-padding">
                                    <div class="result-sheet-cover">
                                        <div class="result-sheet result-result-no-padding">
                                          <ul class="team-table">
                                            <li>
                                              <img src="{{ asset('img/logos/nba-logo-transparent_border.png') }}" alt="" height="50">
                                            </li>
                                            <li>
                                              <h6>NBA</h6>
                                            </li>
                                            <li>
                                              <h6>FINAL</h6>
                                            </li>
                                            <li>
                                              <h6>MONDAY <i class="fa-solid fa-circle circle-icon"></i> DECEMBER 19</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 1</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 2</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 3</h6>
                                            </li>
                                          </ul>
                                            <!-- <h4 class="result-title">BBPL 2019 Semi Final</h4> -->
                                            <table class="table">
                                                <thead class="custom-head-black">
                                                  <tr>
                                                    <th scope="col"></th>
                                                    <th scope="col"> TIME</th>
                                                    <th scope="col">EVENT</th>
                                                    <th scope="col">OPEN</th>
                                                    <th scope="col">Current</th>
                                                    <th scope="col">MLINE</th>
                                                    <th scope="col">(1ST HL)</th>
                                                    <th scope="col">1HSC</th>
                                                    <th scope="col">FScore</th>
                                                    <th scope="col">ATS</th>
                                                    <!-- <th scope="col"></th> -->
                                                  </tr>
                                                </thead>
                                                <tbody>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/nbalogo/bos.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/nbalogo/bk.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                            <img src="{{ asset('img/nbalogo/bos.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                            <img src="{{ asset('img/nbalogo/bk.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Booston</li>
                                                          <li class="team-name-text">520 Brooklyn</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/nbalogo/chi.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/nbalogo/cle.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                              <img src="{{ asset('img/nbalogo/chi.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                              <img src="{{ asset('img/nbalogo/cle.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Chicago</li>
                                                          <li class="team-name-text">520 Cleveland</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                              </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <!-----------------------table 1 end-------------------------------->
                        </div>
                        <!-----------------Nav tabs end------------------>

                        <div class="tab-pane fade" id="baseball" role="tabpanel" aria-labelledby="baseball-tab">
                              <!-----------------------table 1 start-------------------------------->
                                <div class="result result-no-padding">
                                    <div class="result-sheet-cover">
                                        <div class="result-sheet result-result-no-padding">
                                          <ul class="team-table">
                                            <li>
                                              <img src="{{ asset('img/logos/nbalogo.png') }}" alt="" height="50">
                                            </li>
                                            <li>
                                              <h6>BASEBALL</h6>
                                            </li>
                                            <li>
                                              <h6>FINAL</h6>
                                            </li>
                                            <li>
                                              <h6>MONDAY <i class="fa-solid fa-circle circle-icon"></i> DECEMBER 19</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 1</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 2</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 3</h6>
                                            </li>
                                          </ul>
                                            <!-- <h4 class="result-title">BBPL 2019 Semi Final</h4> -->
                                            <table class="table">
                                                <thead class="custom-head-black">
                                                  <tr>
                                                    <th scope="col"></th>
                                                    <th scope="col"> TIME</th>
                                                    <th scope="col">EVENT</th>
                                                    <th scope="col">Pitcher</th>
                                                    <th scope="col">OPEN</th>
                                                    <th scope="col">Current</th>
                                                    <th scope="col">Rline</th>
                                                    <th scope="col">1st5L</th>
                                                    <th scope="col">F5Sc</th>
                                                    <th scope="col">FScore</th>
                                                    <th scope="col">ATS</th>
                                                    <!-- <th scope="col"></th> -->
                                                  </tr>
                                                </thead>
                                                <tbody>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/mlblogo/cle.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/mlblogo/min.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                              <img src="{{ asset('img/mlblogo/cle.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                              <img src="{{ asset('img/mlblogo/min.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Cleveland</li>
                                                          <li class="team-name-text">520 Minnesota</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/mlblogo/min.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/mlblogo/cle.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                              <img src="{{ asset('') }}" alt="NFL" height="35" style="display: inline-block;">
                                                              <img src="{{ asset('') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Milwaukee</li>
                                                          <li class="team-name-text">520 Pittsburgh</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                              </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <!-----------------------table 1 end-------------------------------->
                        </div>
                        <!-----------------Nav tabs end------------------>

                        <div class="tab-pane fade" id="hockey" role="tabpanel" aria-labelledby="hockey-tab">
                              <!-----------------------table 1 start-------------------------------->
                                <div class="result result-no-padding">
                                    <div class="result-sheet-cover">
                                        <div class="result-sheet result-result-no-padding">
                                          <ul class="team-table">
                                            <li>
                                              <img src="{{ asset('img/logos/nhl.png') }}" alt="" height="50">
                                            </li>
                                            <li>
                                              <h6>HOCKEY</h6>
                                            </li>
                                            <li>
                                              <h6>FINAL</h6>
                                            </li>
                                            <li>
                                              <h6>MONDAY <i class="fa-solid fa-circle circle-icon"></i> DECEMBER 19</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 1</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 2</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 3</h6>
                                            </li>
                                          </ul>
                                            <!-- <h4 class="result-title">BBPL 2019 Semi Final</h4> -->
                                            <table class="table">
                                                <thead class="custom-head-black">
                                                    <tr>
                                                        <th scope="col"></th>
                                                        <th scope="col"> TIME</th>
                                                        <th scope="col">EVENT</th>
                                                        <th scope="col">OPEN</th>
                                                        <th scope="col">MLINE</th>
                                                        <th scope="col">(1ST HIL)</th>
                                                        <th scope="col">1HSC</th>
                                                        <th scope="col">FSCORE</th>
                                                        <th scope="col">ATS</th>
                                                        <!-- <th scope="col"></th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/NHLTEAM/bos.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/NHLTEAM/buf.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                            <img src="{{ asset('img/NHLTEAM/bos.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                            <img src="{{ asset('img/NHLTEAM/buf.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Boston</li>
                                                          <li class="team-name-text">520 Buffalo</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/NHLTEAM/det.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/NHLTEAM/fla.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                              <img src="{{ asset('img/NHLTEAM/det.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                              <img src="{{ asset('img/NHLTEAM/fla.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Detriot</li>
                                                          <li class="team-name-text">520 Florida</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                              </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <!-----------------------table 1 end-------------------------------->
                        </div>
                        <!-----------------Nav tabs end------------------>

                        <div class="tab-pane fade" id="volleyball" role="tabpanel" aria-labelledby="volleyball-tab">
                              <!-----------------------table 1 start-------------------------------->
                              <div class="result result-no-padding">
                                    <div class="result-sheet-cover">
                                        <div class="result-sheet result-result-no-padding">
                                          <ul class="team-table">
                                            <li>
                                              <img src="{{ asset('img/logos/fifa.png') }}" alt="" height="50">
                                            </li>
                                            <li>
                                              <h6>FIFA</h6>
                                            </li>
                                            <li>
                                              <h6>FINAL</h6>
                                            </li>
                                            <li>
                                              <h6>MONDAY <i class="fa-solid fa-circle circle-icon"></i> DECEMBER 19</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 1</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 2</h6>
                                            </li>
                                            <li>
                                              <h6>SBOOK 3</h6>
                                            </li>
                                          </ul>
                                            <!-- <h4 class="result-title">BBPL 2019 Semi Final</h4> -->
                                            <table class="table">
                                                <thead class="custom-head-black">
                                                  <tr>
                                                    <th scope="col"></th>
                                                    <th scope="col"> TIME</th>
                                                    <th scope="col">EVENT</th>
                                                    <th scope="col">OPEN</th>
                                                    <th scope="col">Match</th>
                                                    <th scope="col">OU</th>
                                                    <th scope="col">Draw</th>
                                                    <th scope="col">Goal</th>
                                                    <th scope="col">FScore</th>
                                                    <th scope="col">ATS</th>
                                                    <!-- <th scope="col"></th> -->
                                                  </tr>
                                                </thead>
                                                <tbody>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/fifalogo/liv.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/fifalogo/no_team.jpg') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                            <img src="{{ asset('img/fifalogo/liv.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                            <img src="{{ asset('img/fifalogo/no_team.jpg') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Liverpool</li>
                                                          <li class="team-name-text">520 Rangers</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                                  <tr>
                                                      <th scope="row">
                                                          <span class="icon">
                                                            <img src="{{ asset('img/fifalogo/brugge.png') }}" class="center-icons mb-2" alt="NFL" height="100%">
                                                            <img src="{{ asset('img/fifalogo/porto.png') }}" class="center-icons" alt="NFL" height="100%">
                                                          </span>
                                                          <!-- <span class="icon">
                                                              <img src="{{ asset('img/fifalogo/brugge.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                              <img src="{{ asset('img/fifalogo/porto.png') }}" alt="NFL" height="35" style="display: inline-block;">
                                                          </span> -->
                                                      </th>
                                                      <td class="date">09:00PM EST</td>
                                                      <td class="team-name">
                                                        <ul>
                                                          <li class="team-name-text">519 Club Brugge</li>
                                                          <li class="team-name-text">520 FC Porto</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-4</li>
                                                          <li class="score-number">232</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-190</li>
                                                          <li class="score-number">165</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">-59</li>
                                                          <li class="score-number">50</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score">
                                                        <ul>
                                                          <li class="score-number">111</li>
                                                          <li class="score-number">100</li>
                                                        </ul>
                                                      </td>
                                                      <td class="score text-orange">
                                                        <ul>
                                                          <li class="score-text-orange">UTAH W</li>
                                                          <li class="score-text-orange">UND 232</li>
                                                        </ul>
                                                      </td>
                                                      <!-- <td>
                                                          <a href="#">
                                                              <span class="view-icon">
                                                                  <i class="fas fa-ellipsis-v"></i>
                                                              </span>
                                                          </a>
                                                      </td> -->
                                                  </tr>
                                              </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <!-----------------------table 1 end-------------------------------->
                        </div>
                      </div>
                      <!-----------Tab content end----------------------->

                        	
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script type="text/javascript">
  const option_all = document.getElementById('option_all');
  const option_all_nba = document.getElementById('option_all_nba');
  const option_all_mlb = document.getElementById('option_all_mlb');
  const option_football = document.getElementById('option_football');
  const option_basketball = document.getElementById('option_basketball');
  const option_baseball = document.getElementById('option_baseball');
  const option_ice = document.getElementById('option_ice');
  const option_fifa = document.getElementById('option_fifa');
  const option_golf = document.getElementById('option_golf');
  const option_tennis = document.getElementById('option_tennis');



  var all_game = document.getElementById("data_game_all");
  var all_half = document.getElementById("data_half_all");
  var all_game_nba = document.getElementById("data_game_all_nba");
  var all_half_nba = document.getElementById("data_half_all_nba");
  var all_game_mlb = document.getElementById("data_game_all_mlb");
  var all_half_mlb = document.getElementById("data_half_all_mlb");
  var data_game_football = document.getElementById("data_game_football");
  var data_half_football = document.getElementById("data_half_football");
  var data_game_basketball = document.getElementById("data_game_basketball");
  var data_half_basketball = document.getElementById("data_half_basketball");
  var data_game_baseball = document.getElementsByClassName('data_game_baseball')[0];
  var data_half_baseball = document.getElementsByClassName('data_half_baseball')[0];
  var data_game_ice = document.getElementById("data_game_ice");
  var data_half_ice = document.getElementById("data_half_ice");
  var data_game_fifa = document.getElementById("data_game_fifa");
  var data_half_ice = document.getElementById("data_half_fifa");
  var data_game_golf = document.getElementById("data_game_golf");
  var data_half_golf = document.getElementById("data_half_golf");
  var data_game_tennis = document.getElementById("data_game_tennis");
  var data_half_tennis = document.getElementById("data_half_tennis");




option_all.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    all_game.style.display = "block";
    all_half.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    all_game.style.display = "none";
    all_half.style.display = "block";
  }
})

option_all_nba.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    all_game_nba.style.display = "block";
    all_half_nba.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    all_game_nba.style.display = "none";
    all_half_nba.style.display = "block";
  }
})

option_all_mlb.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    all_game_mlb.style.display = "block";
    all_half_mlb.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    all_game_mlb.style.display = "none";
    all_half_mlb.style.display = "block";
  }
})

option_football.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_football.style.display = "block";
    data_half_football.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_football.style.display = "none";
    data_half_football.style.display = "block";
  }
})

option_basketball.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_basketball.style.display = "block";
    data_half_basketball.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_basketball.style.display = "none";
    data_half_basketball.style.display = "block";
  }
})


option_baseball.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_baseball.style.display = "block";
    data_half_baseball.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_baseball.style.display = "none";
    data_half_baseball.style.display = "block";
  }
})

option_ice.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_ice.style.display = "block";
    data_half_ice.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_ice.style.display = "none";
    data_half_ice.style.display = "block";
  }
})
option_fifa.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_fifa.style.display = "block";
    data_half_fifa.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_fifa.style.display = "none";
    data_half_fifa.style.display = "block";
  }
})

option_golf.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_golf.style.display = "block";
    data_half_golf.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_golf.style.display = "none";
    data_half_golf.style.display = "block";
  }
})

option_tennis.addEventListener('change', (event) => {
  if (event.currentTarget.checked) {
    data_game_tennis.style.display = "block";
    data_half_tennis.style.display = "none";
    // alert('checked');
  } else {
    // alert('not checked');
    data_game_tennis.style.display = "none";
    data_half_tennis.style.display = "block";
  }
})

</script>
<!-- betting end -->
@endsection