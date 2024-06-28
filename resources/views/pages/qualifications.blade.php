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
            margin-top: 20px;overflow-x: auto;
        }
        .example-section h3 {
            color: #007bff;
            text-align:center;
        }
        .example-section p, table {
            font-family: 'Courier New', Courier, monospace;
            padding: 10px;
            border-radius: 5px;
            text-align:center;
        }   .content-section ul {
            list-style-type: disc;
            margin-left: 20px;
        }
        .content-section ul li {
            font-size: 1.1rem;
            line-height: 1.6;
        }

        table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 0.9em;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
    overflow-x: auto; /* Ensure horizontal scrolling on smaller screens */
    table-layout: fixed; /* Equal width columns */
}
        thead tr {
            background-color: #009879;
            color: #ffffff;
            text-align: left;
        }
        th, td {
            padding: 12px 15px;
            font-size: 1.1rem;
            font-family: 'Courier New', Courier, monospace;
        }
        tbody tr {
            border-bottom: 1px solid #dddddd;
        }
        tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }
        tbody tr:last-of-type {
            border-bottom: 2px solid #009879;
        }
        tbody tr:hover {
            background-color: #f1f1f1;
        }
    /* Responsive Design */
    @media (max-width: 600px) {
  
        .content-section h2 {
            font-size: 1.5rem;
        }
        .content-section p, .content-section ul li {
            font-size: 0.9rem;
        }
        .example-section {
            padding: 15px;
        }
        .example-section h3 {
            font-size: 1.2rem;
        }
        table, th, td {
            font-size: 0.8em;
        }
    }
        
    </style>

<div class="header"><br>
        <h1>2 Minutes MLB Game Rules</h1>
    </div>

    <div class="container">
        <div class="content-section">
            <h2>The Qualifications</h2>
            <p>We 'play ball ' when any MLB team reaches a 5-0 and/or Win-loss result that exceeds a greater than 2.5 to 1 ratio</p><br>
            <p>The Core Components</p>
            <ul>
                <li>Day</li>
                <li>Day Site</li>
                <li>Game Number</li>
                <li>Game Number Series</li>
            </ul>
            <br>
            <p>We Play-on [ Play-Against ] any of these qualifying metrics</p>
        </div>

        <div class="content-section">
        <div class="example-section">
            <h3>Example</h3>
            <p>5-0 | 5-1 | 6-2 | 8-3 | 11-4 | 13-5 | 16-6 | 18-7 | 21-8 or greater</p>
            <p>0-5 | 1-5 | 2-6 | 3-8 | 4-11 | 5-13 | 6-16 | 7-18 | 8-21 or worse</p>
        </div></div>

        <div class="content-section">
            <h2>MRT's [ Most Recent Trend ]</h2>
            <p>Any MLB team that is streaking and ultimately reaches and/or exceeds a Core threshold from the above list while simultaneously maintaining a Positive [ or Negative ] profile also qualifies.</p><br>
            <p>The MRT Components</p>
            <ul>
                <li>Day</li>
                <li>Day Site</li>
                <li>Game Number</li>
                <li>Game Number Series ( Site & Number )</li>
            </ul>
            <br>
            <p>We Play-on [ Play-Against ] any of these qualifying metrics</p>

                <div class="example-section">
            <h3>Example</h3>
            <table border="1">
  <tr>
    <th>Team</th>
    <th>Day</th>
    <th>Day Site</th>
    <th>Game No.</th>
    <th>Series MRT</th>
    <th>Series</th>
    <th>Qualifies</th>
  </tr>
  <tr>
    <td>Cubs</td>
    <td>4-4</td>
    <td>3-2</td>
    <td>15-15</td>
    <td>8-1</td>
    <td>10-8</td>
    <td>√</td>
  </tr>
  <tr>
    <td>Cubs</td>
    <td>3-4</td>
    <td>3-2</td>
    <td>15-15</td>
    <td>8-1</td>
    <td>10-8</td>
    <td>X</td>
  </tr>
  <tr>
    <td>Cubs</td>
    <td>4-4</td>
    <td>3-3</td>
    <td>12-11</td>
    <td>7-2</td>
    <td>5-6</td>
    <td>X</td>
  </tr>
  <tr>
    <td>Cubs</td>
    <td>5-4</td>
    <td>5-0</td>
    <td>12-12</td>
    <td>2-2</td>
    <td>6-6</td>
    <td>√</td>
  </tr>
</table>

                </div>
                <br>
            <p>So long as Each Components results are all Positive [ or Negative ] Congruence with all of the Teams profile metrics you have a qualifying MRT(s)</p>
            
        </div>
    </div>



@endsection