@extends('layouts.default')
@section('content')
<style>
        body {
            font-family: Arial, sans-serif;
        }
        .header {
            text-align: center;
        }
        .content-section {
            margin: 20px;
        }
        .content-section h2 {
            color: #343a40;
        }
        .content-section p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
        .example-section {
            background-color: #f1f1f1;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .example-section h3 {
            color: #007bff;
        }
        .example-section p {
            font-family: 'Courier New', Courier, monospace;
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
        }   .content-section ul {
            list-style-type: disc;
            margin-left: 20px;
        }
        .content-section ul li {
            font-size: 1.1rem;
            line-height: 1.6;
        }
    </style>

<div class="header"><br>
        <h1>2 Minutes Game Qualifications</h1>
    </div>

    <div class="container">
        <div class="content-section">
            <h2>Qualifications</h2>
            <p>Minimum of 5 games</p>
            <p>We start with records of 5-0 and or better than 2.5 to 1 as the season moves through the schedule.</p>
            <p>The Core Components of each team's season profile consist of:</p>
            <ul>
                <li>Day</li>
                <li>Day Site</li>
                <li>Game Number</li>
                <li>Game Number Series</li>
            </ul>
            <p>We play on [ or play against ] any qualifying Core metric of 5-0 or higher at a greater than 2.5 to 1 value.</p>
        </div>

        <div class="example-section">
            <h3>Example</h3>
            <p>[ 5-0 | 5-1 | 6-2 | 8-3 | 11-4 | 13-5 | 16-6 | 18-7 | 21-8 or conversely the opposite metrics ]</p>
        </div>

        <div class="content-section">
            <h2>MRT's</h2>
            <p>A team that is streaking and reaches a qualifying MRT threshold while also maintaining a positive or negative profile in ALL other categories becomes a 2-Minute play on or play against qualifier.</p>
            <ul>
                <li>Day</li>
                <li>Day Site</li>
                <li>Game Number</li>
                <li>Game Number Series</li>
                <li>Day 9-9 and 1-5 L6</li>
                <li>Day Site 10-11 and 5-0 last 5</li>
                <li>Game Number 14-14 and 7-1 last 8</li>
                <li>Game Number Series 9-5 and 6-1 last 7</li>
            </ul><br>
            <p>Any metric may reveal a MRT and so long as the other categories are in congruence with the MRT the team qualifies:</p>
            <ul>
                <li>Day 14-10</li>
                <li>Day Site 9-5/ 5-1 L6 H</li>
                <li>Game No. 18-15</li>
                <li>MRT Series 2-2</li>
                <li>Series Site 6-6 Hm G3</li>
            </ul>
        </div>
    </div>



@endsection