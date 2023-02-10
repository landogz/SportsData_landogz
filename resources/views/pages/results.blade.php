@extends('layouts.default')
@section('content')
	
        <!-- breadcrumb begin -->
        <div class="breadcrumb-bettix result-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-7">
                        <div class="breadcrumb-content">
                            <h2>Latest Result</h2>
                            <ul>
                                <li>
                                    <a href="{{url('home')}}">Home</a>
                                </li>
                                <li>
                                    Result
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->

        <!-- result begin -->
        <div class="result">
            <div class="container">
                <div class="filter-menu">
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-4">
                            <div class="form-group">
                                <div class="form-control select-rolan">
                                		<p style="padding-top:10px;"><a href="#">YESTERDAY</a> | <a href="#">TODAY</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4">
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
                        </div>
                    </div>
                </div>
                <div class="result-sheet-cover">
                    <div class="result-sheet">
                        
                        <table class="table rolan-table" >
                            <thead>
                                <tr>
                                    <th scope="col" class="result-title"><img src="{{ asset('img/logos/nba-logo-transparent.png') }}" alt="NFL" height="50"></th>
                                    <th scope="col"><h5>NFL</h5></th>
                                    <th scope="col"><h5>FINAL</h5></th>
                                    <th scope="col"><h5>Monday ⚫ December 19</h5></th>
                                    <th scope="col"><h5>Sbook 1</h5></th>
                                    <th scope="col"><h5>Sbook 2</h5></th>
                                    <th scope="col"><h5>Sbook 3</h5></th>
                                </tr>
                            </thead>
                        </table>

                        <!-- NBA -->
	                 <div style="overflow-x:auto;">
                        <table class="table" >
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Time</th>
                                    <th scope="col">Event</th>
                                    <th scope="col">Open</th>
                                    <th scope="col">Current</th>
                                    <th scope="col">Money Line</th>
                                    <th scope="col">1st HL</th>
                                    <th scope="col">1HSc</th>
                                    <th scope="col">1HSc</th>
                                    <th scope="col">ATS WL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/ball.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">519 Utah Jazz <br><br> 520 Detriot Pistons</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/ball.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">519 Utah Jazz <br><br> 520 Detriot Pistons</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/ball.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">519 Utah Jazz <br><br> 520 Detriot Pistons</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                               
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
                

                   <div class="result-sheet-cover">
                    <div class="result-sheet">
                        
                        <table class="table rolan-table" >
                            <thead>
                                <tr>
                                    <th scope="col" class="result-title"><img src="{{ asset('img/logos/nfl_logo.png') }}" alt="NFL" height="50"></th>
                                    <th scope="col"><h5>NFL</h5></th>
                                    <th scope="col"><h5>FINAL</h5></th>
                                    <th scope="col"><h5>Monday ⚫ December 19</h5></th>
                                    <th scope="col"><h5>Sbook 1</h5></th>
                                    <th scope="col"><h5>Sbook 2</h5></th>
                                    <th scope="col"><h5>Sbook 3</h5></th>
                                </tr>
                            </thead>
                        </table>

                        <!-- NBA -->
	                 <div style="overflow-x:auto;">
                        <table class="table" >
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                    <th scope="col">Time</th>
                                    <th scope="col">Event</th>
                                    <th scope="col">Open</th>
                                    <th scope="col">Current</th>
                                    <th scope="col">Money Line</th>
                                    <th scope="col">1st HL</th>
                                    <th scope="col">1HSc</th>
                                    <th scope="col">1HSc</th>
                                    <th scope="col">ATS WL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/NFL.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">Arsenal <br><br> Everton</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/NFL.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">Arsenal <br><br> Everton</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <span class="icon">
                                            <img src="{{ asset('img/logos/NFL.png') }}" alt="NFL" height="40">
                                        </span>
                                    </th>
                                    <td class="date">09:00PM EST </td>
                                    <td class="team-name">Arsenal <br><br> Everton</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-4 <br><br> 232</td>
                                    <td class="team-name">-190 <br><br> 165</td>
                                    <td class="team-name">-2.5 <br><br> 116.5</td>
                                    <td class="team-name">-59 <br><br> 50</td>
                                    <td class="team-name">111 <br><br> 100</td>
                                    <td class="score">Uta W <br><br> Und 232</td>
                                </tr>
                               
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
                


            </div>
        </div>
        <!-- result end -->


@endsection