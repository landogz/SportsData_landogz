@extends('layouts.default')
@section('content')

	<!-- betting begin -->
	<div class="betting" id="in_play">
	    <div class="container">
	        <div class="row justify-content-center">
	            <div class="col-xl-6 col-lg-8 col-md-8">
	                <div class="section-title">
	                    <h2>Predict & Playing Now</h2>
	                    <p>Sportsdata Odds shows real time odds for betting with the higher stakes you can get. We place your bets in various bMakers to do highest liquidity</p>
	                </div>
	            </div>
	        </div>
	        <div class="betting-table">
	            <div class="row">
	                <div class="col-xl-2 col-lg-2">
	                    <div class="bett-menu">
	                        <ul class="nav nav-tabs" id="myTab" role="tablist">
	                            <li class="nav-item">
	                                <a class="nav-link active" id="all-sports-tab" data-toggle="tab" href="#all-sports" role="tab" aria-controls="all-sports" aria-selected="true">
	                                    <i class="flaticon-medal"></i>
	                                    <span class="text">
	                                        all sports
	                                    </span> 
	                                </a>
	                            </li>
	                            <li class="nav-item">
	                                <a class="nav-link" id="football-tab" data-toggle="tab" href="#football" role="tab" aria-controls="football" aria-selected="false">
	                                    <i class="flaticon-football"></i>
	                                    <span class="text">
	                                        football
	                                    </span>
	                                </a>
	                            </li>
	                           
	                            <li class="nav-item">
	                                <a class="nav-link" id="basketball-tab" data-toggle="tab" href="#basketball" role="tab" aria-controls="basketball" aria-selected="false">
	                                    <i class="flaticon-basketball-ball-variant"></i>
	                                    <span class="text">
	                                        Basketball
	                                    </span>
	                                </a>
	                            </li>
	                            <li class="nav-item">
	                                <a class="nav-link" id="hockey-tab" data-toggle="tab" href="#hockey" role="tab" aria-controls="hockey" aria-selected="false">
	                                    <i class="flaticon-ice-hockey"></i>
	                                    <span class="text">
	                                        Ice hockey
	                                    </span>
	                                </a>
	                            </li>
	                            <li class="nav-item">
	                                <a class="nav-link" id="volleyball-tab" data-toggle="tab" href="#volleyball" role="tab" aria-controls="volleyball" aria-selected="false">
	                                    <i class="flaticon-volleyball"></i>
	                                    <span class="text">
	                                        FIFA
	                                    </span>
	                                </a>
	                            </li>
	                            <li class="nav-item">
	                                <a class="nav-link" id="badminton-tab" data-toggle="tab" href="#badminton" role="tab" aria-controls="badminton" aria-selected="false">
	                                    <i class="flaticon-ice-hockey"></i>
	                                    <span class="text">
	                                        GOLF
	                                    </span>
	                                </a>
	                            </li>	                          
	                             <li class="nav-item">
	                                <a class="nav-link" id="tennis-tab" data-toggle="tab" href="#tennis" role="tab" aria-controls="tennis" aria-selected="false">
	                                    <i class="flaticon-tennis-ball"></i>
	                                    <span class="text">
	                                        tennis
	                                    </span>
	                                </a>
	                            </li>
	                        </ul>
	                    </div>
	                </div>
	                <div class="col-xl-10 col-lg-10">
	                    <div class="tab-content bet-tab-content" id="myTabContent">
	                        <div class="tab-pane fade show active" id="all-sports" role="tabpanel" aria-labelledby="all-sports-tab">
	                            <div class="sport-content-title">
	                                <h3>All Sports 			
	                                    <span class="sport-content-conter">[30]</span>
	                                    <span class="sport-content-conter"><a class="all-sports" href="#">SPORTS BOOK 1</a></span>
	                                    <span class="sport-content-conter"><a class="all-sports" href="#">SPORTS BOOK 2</a></span>
	                                    <span class="sport-content-conter"><a class="all-sports" href="#">SPORTS BOOK 3</a></span>
	                                </h3>
	                                <span class="sport-content-conter righttext" style="color: black !important;">
	                                    	<a href="#">SATURDAY </a> |
	                                    	<a href="#">SUNDAY DECEMBER 19</a>&nbsp; |
	                                    	<a href="#">MONDAY</a>
	                                    </span>

	                            </div>
	                            <div class="sports-list">
	                                <h4 class="title"> </h4>
	                                <div style="overflow-x:auto;">
		                                <table>
										  <tr>
										    <th style="width: 365px;">ROT | TIME</th>
										    <th>Open</th>
										    <th>Current</th>
										    <th>Money Line</th>
										    <th>1st Half</th>
										  </tr>
										  <tr>
										    <td>
										   <div class="single-sport-box">
		                                    <div class="part-icon">
		                                        <img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="50">
		                                    </div>
		                                    <div class="part-team">
		                                        <ul>
		                                            <li>
		                                                <span class="team-name">
		                                                    arsenal
		                                                </span>
		                                                <span class="score-number">
		                                                    2
		                                                </span>
		                                            </li>
		                                            <li>
		                                                <span class="team-name">
		                                                    everton
		                                                </span>
		                                                <span class="score-number">
		                                                    4
		                                                </span>
		                                            </li>
		                                        </ul>
		                                    </div>
		                                </div>

										    </td>
		                                     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">47</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-3.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">49.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-4.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">+115</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-140</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">24.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-2</span>
		                                            </li>
		                                        </ul>
										    </td>										   
										  </tr>

										   <tr>
										    <td>
										   <div class="single-sport-box">
		                                    <div class="part-icon">
		                                        <img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="50">
		                                    </div>
		                                    <div class="part-team">
		                                        <ul>
		                                            <li>
		                                                <span class="team-name">
		                                                    Aston Villa
		                                                </span>
		                                                <span class="score-number">
		                                                    2
		                                                </span>
		                                            </li>
		                                            <li>
		                                                <span class="team-name">
		                                                    Norwich City
		                                                </span>
		                                                <span class="score-number">
		                                                    4
		                                                </span>
		                                            </li>
		                                        </ul>
		                                    </div>
		                                </div>

										    </td>
		                                     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">47</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-3.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">49.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-4.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">+115</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-140</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">24.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-2</span>
		                                            </li>
		                                        </ul>
										    </td>										   
										  </tr>

										   <tr>
										    <td>
										   <div class="single-sport-box">
		                                    <div class="part-icon">
		                                        <img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="50">
		                                    </div>
		                                    <div class="part-team">
		                                        <ul>
		                                            <li>
		                                                <span class="team-name">
		                                                    West Ham United
		                                                </span>
		                                                <span class="score-number">
		                                                    2
		                                                </span>
		                                            </li>
		                                            <li>
		                                                <span class="team-name">
		                                                    Bournemouth
		                                                </span>
		                                                <span class="score-number">
		                                                    4
		                                                </span>
		                                            </li>
		                                        </ul>
		                                    </div>
		                                </div>

										    </td>
										    
		                                     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">47</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-3.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">49.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-4.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">+115</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-140</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">24.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-2</span>
		                                            </li>
		                                        </ul>
										    </td>										   
										  </tr>
										  <tr>
										    <td>&nbsp </td><td></td> <td></td> <td></td> <td></td> <td></td>									   
										  </tr>
										   <tr>
										    <td>
										   <div class="single-sport-box">
		                                    <div class="part-icon">
		                                        <img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="50">
		                                    </div>
		                                    <div class="part-team">
		                                        <ul>
		                                            <li>
		                                                <span class="team-name">
		                                                    arsenal
		                                                </span>
		                                                <span class="score-number">
		                                                    2
		                                                </span>
		                                            </li>
		                                            <li>
		                                                <span class="team-name">
		                                                    everton
		                                                </span>
		                                                <span class="score-number">
		                                                    2
		                                                </span>
		                                            </li>
		                                        </ul>
		                                    </div>
		                                </div>

										    </td>
										    
		                                     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">47</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-3.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">49.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-4.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">+115</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-140</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">24.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-2</span>
		                                            </li>
		                                        </ul>
										    </td>										   
										  </tr>

										   <tr>
										    <td>
										   <div class="single-sport-box">
		                                    <div class="part-icon">
		                                        <img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="50">
		                                    </div>
		                                    <div class="part-team">
		                                        <ul>
		                                            <li>
		                                                <span class="team-name">
		                                                    Aston Villa
		                                                </span>
		                                                <span class="score-number">
		                                                    2
		                                                </span>
		                                            </li>
		                                            <li>
		                                                <span class="team-name">
		                                                    Norwich City
		                                                </span>
		                                                <span class="score-number">
		                                                    2
		                                                </span>
		                                            </li>
		                                        </ul>
		                                    </div>
		                                </div>

										    </td>
										    
		                                     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">47</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-3.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">49.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-4.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">+115</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-140</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">24.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-2</span>
		                                            </li>
		                                        </ul>
										    </td>										   
										  </tr>

										   <tr>
										    <td>
										   <div class="single-sport-box">
		                                    <div class="part-icon">
		                                        <img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="50">
		                                    </div>
		                                    <div class="part-team">
		                                        <ul>
		                                            <li>
		                                                <span class="team-name">
		                                                    West Ham United
		                                                </span>
		                                                <span class="score-number">
		                                                    2
		                                                </span>
		                                            </li>
		                                            <li>
		                                                <span class="team-name">
		                                                    Bournemouth
		                                                </span>
		                                                <span class="score-number">
		                                                    4
		                                                </span>
		                                            </li>
		                                        </ul>
		                                    </div>
		                                </div>

										    </td>
		                                     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">47</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-3.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">49.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-4.5</span>
		                                            </li>
		                                        </ul>
										    </td>
										     <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">+115</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-140</span>
		                                            </li>
		                                        </ul>
										    </td>
										    <td>
										    	<ul>
		                                            <li>
		                                                 <span class="bet-price">24.5</span>
		                                            </li>
		                                            <li>
		                                               <span class="bet-price">-2</span>
		                                            </li>
		                                        </ul>
										    </td>										   
										  </tr>
										  <tr>
										</table>
									</div>
	                            </div>
	                            
	                        </div>
	                        <div class="tab-pane fade" id="football" role="tabpanel" aria-labelledby="football-tab">
	                            <div class="sport-content-title">
	                                <h3>Football 
	                                    <span class="sport-content-conter">[3]</span>
	                                    <span class="sport-content-conter"> </span>
	                                    <a href="#"> <img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="30" style="margin-right: 20px;"> </a>
	                                    <a href="#"> <img src="{{ asset('img/logos/ncaafb_logo.png') }}" alt="NCAA" height="30" style="margin-right: 20px;"> </a>
	                                    <a href="#"> <img src="{{ asset('img/logos/afb.png') }}" alt="AFB" height="30" style="margin-right: 20px;"> </a>
	                                    <a href="#"> <img src="{{ asset('img/logos/cfl_logo.png') }}" alt="CFL" height="30" style="margin-right: 20px;"> </a>                                  	
	                                    <span class="sport-content-conter righttext per-sports">
	                                    	<a href="#">VIEW ALL </a> | Sports Book 
	                                    	<a href="#">1</a>&nbsp |
	                                    	<a href="#">2</a>&nbsp |
	                                    	<a href="#">3</a>
	                                    </span>
	                                </h3>
	                            </div>

	                            <div class="sports-list">
	                                <h4 class="title"> </h4>
	                                <div class="single-sport-box  per-sports-box">
	                                    <div class="part-icon">
	                                        <img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">

	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    arsenal
	                                                </span>
	                                                <span class="score-number">
	                                                    2
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    everton
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    Aston Villa
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Norwich City
	                                                </span>
	                                                <span class="score-number">
	                                                    3
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    West Ham United
	                                                </span>
	                                                <span class="score-number">
	                                                    1
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Bournemouth
	                                                </span>
	                                                <span class="score-number">
	                                                    6
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>	                       
	                        <div class="tab-pane fade" id="basketball" role="tabpanel" aria-labelledby="basketball-tab">
	                            <div class="sport-content-title">
	                                 <h3>basketball 
	                                    <span class="sport-content-conter">[3]</span>
	                                    <span class="sport-content-conter"> </span>
	                                    <a href="#"> <img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="30" style="margin-right: 20px;"> </a>
	                                    <a href="#"> <img src="{{ asset('img/logos/mens_ncaabb.jpeg') }}" alt="NCAA" height="30" style="margin-right: 20px;"> </a>
	                                    <a href="#"> <img src="{{ asset('img/logos/wnba_logo.jpeg') }}" alt="AFB" height="30" style="margin-right: 20px;"> </a>
	                                    <a href="#"> <img src="{{ asset('img/logos/womensncaa.png') }}" alt="CFL" height="30" style="margin-right: 20px;"> </a>                                  	
	                                    <span class="sport-content-conter righttext per-sports">
	                                    	<a href="#">VIEW ALL </a> | Sports Book 
	                                    	<a href="#">1</a>&nbsp |
	                                    	<a href="#">2</a>&nbsp |
	                                    	<a href="#">3</a>
	                                    </span>
	                                </h3>
	                            </div>
	                             <div class="sports-list">
	                                <h4 class="title"> </h4>
	                                <div class="single-sport-box  per-sports-box">
	                                    <div class="part-icon">
	                                        <img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">

	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    arsenal
	                                                </span>
	                                                <span class="score-number">
	                                                    2
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    everton
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    Aston Villa
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Norwich City
	                                                </span>
	                                                <span class="score-number">
	                                                    3
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    West Ham United
	                                                </span>
	                                                <span class="score-number">
	                                                    1
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Bournemouth
	                                                </span>
	                                                <span class="score-number">
	                                                    6
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="tab-pane fade" id="hockey" role="tabpanel" aria-labelledby="hockey-tab">
	                            <div class="sport-content-title">
	                                <h3>ice hockey 
	                                    <span class="sport-content-conter">[3]</span>
	                                    <span class="sport-content-conter"> </span>
	                                    <a href="#"> <img src="{{ asset('img/logos/nhl1_logo.jpeg') }}" alt="NFL" height="30" style="margin-right: 20px;"> </a>
	                                    <a href="#"> <img src="{{ asset('img/logos/nhl_logo.png') }}" alt="NCAA" height="30" style="margin-right: 20px;"> </a>                               	
	                                    <span class="sport-content-conter righttext per-sports">
	                                    	<a href="#">VIEW ALL </a> | Sports Book 
	                                    	<a href="#">1</a>&nbsp |
	                                    	<a href="#">2</a>&nbsp |
	                                    	<a href="#">3</a>
	                                    </span>
	                                </h3>
	                            </div>
	                            <div class="sports-list">
	                                <h4 class="title"> </h4>
	                                <div class="single-sport-box  per-sports-box">
	                                    <div class="part-icon">
	                                        <img src="{{ asset('img/logos/nhl1_logo.jpeg') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">

	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    arsenal
	                                                </span>
	                                                <span class="score-number">
	                                                    2
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    everton
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/nhl1_logo.jpeg') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    Aston Villa
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Norwich City
	                                                </span>
	                                                <span class="score-number">
	                                                    3
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/nhl1_logo.jpeg') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    West Ham United
	                                                </span>
	                                                <span class="score-number">
	                                                    1
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Bournemouth
	                                                </span>
	                                                <span class="score-number">
	                                                    6
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="tab-pane fade" id="volleyball" role="tabpanel" aria-labelledby="volleyball-tab">
	                            <div class="sport-content-title">
	                                <h3>FIFA 
	                                    <span class="sport-content-conter">[3]</span>
	                                    <span class="sport-content-conter"> </span>
	                                    <a href="#"> <img src="{{ asset('img/logos/soccer_logo.jpeg') }}" alt="NFL" height="30" style="margin-right: 20px;"> </a>                      	
	                                    <span class="sport-content-conter righttext per-sports">
	                                    	<a href="#">VIEW ALL </a> | Sports Book 
	                                    	<a href="#">1</a>&nbsp |
	                                    	<a href="#">2</a>&nbsp |
	                                    	<a href="#">3</a>
	                                    </span>
	                                </h3>
	                            </div>
	                             <div class="sports-list">
	                                <h4 class="title"> </h4>
	                                <div class="single-sport-box  per-sports-box">
	                                    <div class="part-icon">
	                                        <img src="{{ asset('img/logos/soccer_logo.jpeg') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">

	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    arsenal
	                                                </span>
	                                                <span class="score-number">
	                                                    2
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    everton
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/soccer_logo.jpeg') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    Aston Villa
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Norwich City
	                                                </span>
	                                                <span class="score-number">
	                                                    3
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/soccer_logo.jpeg') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    West Ham United
	                                                </span>
	                                                <span class="score-number">
	                                                    1
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Bournemouth
	                                                </span>
	                                                <span class="score-number">
	                                                    6
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                        <div class="tab-pane fade" id="badminton" role="tabpanel" aria-labelledby="badminton-tab">
	                            <div class="sport-content-title">
	                                <h3>GOLF 
	                                    <span class="sport-content-conter">[3]</span>
	                                    <span class="sport-content-conter"> </span>
	                                    <a href="#"> <img src="{{ asset('img/logos/PGA_Golf.png') }}" alt="NFL" height="30" style="margin-right: 20px;"> </a>                             	
	                                    <span class="sport-content-conter righttext per-sports">
	                                    	<a href="#">VIEW ALL </a> | Sports Book 
	                                    	<a href="#">1</a>&nbsp |
	                                    	<a href="#">2</a>&nbsp |
	                                    	<a href="#">3</a>
	                                    </span>
	                                </h3>
	                            </div>
	                            
	                            <div class="sports-list">
	                                <h4 class="title"> </h4>
	                                <div class="single-sport-box  per-sports-box">
	                                    <div class="part-icon">
	                                        <img src="{{ asset('img/logos/PGA_Golf.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">

	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    arsenal
	                                                </span>
	                                                <span class="score-number">
	                                                    2
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    everton
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/PGA_Golf.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    Aston Villa
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Norwich City
	                                                </span>
	                                                <span class="score-number">
	                                                    3
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/PGA_Golf.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    West Ham United
	                                                </span>
	                                                <span class="score-number">
	                                                    1
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Bournemouth
	                                                </span>
	                                                <span class="score-number">
	                                                    6
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                         <div class="tab-pane fade" id="tennis" role="tabpanel" aria-labelledby="tennis-tab">
	                            <div class="sport-content-title">
	                                <h3>tennis 
	                                    <span class="sport-content-conter">[3]</span>
	                                    <span class="sport-content-conter"> </span>
	                                    <a href="#"> <img src="{{ asset('img/logos/PGA_Golf.png') }}" alt="NFL" height="30" style="margin-right: 20px;"> </a>                             	
	                                    <span class="sport-content-conter righttext per-sports">
	                                    	<a href="#">VIEW ALL </a> | Sports Book 
	                                    	<a href="#">1</a>&nbsp |
	                                    	<a href="#">2</a>&nbsp |
	                                    	<a href="#">3</a>
	                                    </span>
	                                </h3>
	                            </div>
	                            <div class="sports-list">
	                                <h4 class="title"> </h4>
	                                <div class="single-sport-box  per-sports-box">
	                                    <div class="part-icon">
	                                        <img src="{{ asset('img/logos/PGA_Golf.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">

	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    arsenal
	                                                </span>
	                                                <span class="score-number">
	                                                    2
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    everton
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/PGA_Golf.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    Aston Villa
	                                                </span>
	                                                <span class="score-number">
	                                                    4
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Norwich City
	                                                </span>
	                                                <span class="score-number">
	                                                    3
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                                <div class="single-sport-box per-sports-box">
	                                    <div class="part-icon">
	                                       <img src="{{ asset('img/logos/PGA_Golf.png') }}" alt="NFL" height="50">
	                                    </div>
	                                    <div class="part-team">
	                                        <ul>
	                                            <li>
	                                                <span class="team-name">
	                                                    West Ham United
	                                                </span>
	                                                <span class="score-number">
	                                                    1
	                                                </span>
	                                            </li>
	                                            <li>
	                                                <span class="team-name">
	                                                    Bournemouth
	                                                </span>
	                                                <span class="score-number">
	                                                    6
	                                                </span>
	                                            </li>
	                                        </ul>
	                                    </div>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
	<!-- betting end -->

@endsection