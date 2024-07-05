@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">


<style>
   body{
     font-family: 'Times New Roman', sans-serif;
                                                
   }
   h1, h2, h3, h4, h5, h6,span {
    font-family: 'Times New Roman', sans-serif;
}   span a{
    font-family: 'Times New Roman', sans-serif;
}
.nba-container02 {
    background-image: url(/img/helmets/mlb2.png) !important;
    background-position: center;
    background-size: contain;
    background-repeat: no-repeat;
    padding: 3.5rem 0;
}
a:hover{
   color:#f28500;
}
.nba-container08 {
    width: 8.75% !important;
}
.nba-container20 {
    width: 8.75% !important;
    border-color: #975737;
}
.nba-container24{
    border-color: #975737;
}
.nba-container07 {
    background-color: #975737;
}

@media (max-width: 991px) {
    .nba-container13,.nba-container24 {
        width: 25%;
    }
}
@media (max-width: 479px) {
    .nba-container03 {
        width: 30% !important;
    }
        .nba-container04 {
        width: 40% !important;
    }
    .nba-container05 {
        width: 30% !important;
    }
    .nba-container20 {
       width: 7.75% !important;
   }
   .nba-container08 {
       width: 7.75% !important;
   }
}

/*.nba-container01 {
    padding: 20px 0px;
}*/
</style>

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
            padding: 20px 0px;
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
            padding: 15px 0px;
        }
        .example-section h3 {
            font-size: 1.2rem;
        }
        table, th, td {
            font-size: 0.8em;
        }
        .header h1{
            font-size: 25px;
        }
        .content-section{
            margin:20px 0px;
        }
        .container{
            padding-right: 2px;
    padding-left: 5px;
        }
    }
        
    </style>

<div class="header"><br>
        <h1>2 Minutes MLB Game Rules</h1>
    </div>

    <div class="container">
        <div class="content-section">
            <h2>The Qualifications</h2>
            <p>We ' play ball ' when any MLB team reaches a 5-0 and/or Win-loss result that exceeds a greater than 2.5 to 1 ratio</p><br>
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
            <p style="font-weight:bolder;">5-0 | 5-1 | 6-2 | 8-3 | 11-4 | 13-5 | 16-6 | 18-7 | 21-8 or ></p>
            <p style="font-weight:bolder;">0-5 | 1-5 | 2-6 | 3-8 | 4-11 | 5-13 | 6-16 | 7-18 | 8-21 or <</p>
        </div>
    </div>

        <div class="content-section">
            <h2>MRT's [ Most Recent Trend ]</h2>
            <p>We ' play ball ' when any MLB team reaches a 5-0 and/or Win-loss MRT(s) that exceeds a greater than 2.5 to 1 ratio</p><br>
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
            <div class="nba-container06">
   <div class="nba-container07">
      <div class="nba-container08">
         <h1 class="nba-text025"></h1>
      </div>
      <div class="nba-container08">
         <h1 class="nba-text025">Line</h1>
      </div>
      <div class="nba-container08">
         <h1 class="nba-text025">
            <span>Day Week</span>
         </h1>
      </div>
      <div class="nba-container08">
         <h1 class="nba-text025">
            <span>Site Day</span>
         </h1>
      </div>
      <div class="nba-container13">
         <h1 class="nba-text025">
            <span>The Good</span>
         </h1>
      </div>
      <div class="nba-container08">
         <h1 class="nba-text025">Series MRT</h1>
      </div>
      
      <div class="nba-container08">
         <h1 class="nba-text025">Series Site</h1>
      </div>
      <div class="nba-container08">
         <h1 class="nba-text025">
            <span>Line</span>
         </h1>
      </div>
      <div class="nba-container08 dupimage">
         <h1 class="nba-text018"></h1>
      </div>
   </div>
 
        
        
        
          
   <div class="nba-container18">
      <div class="nba-container19">
         <img alt="image" src="img/mlblogo/BAL.png" class="nba-image1 image-left">
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> -180
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044">8-4
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> 6-0 Hm
         </h1>
      </div>
      <div class="nba-container24">
         <h1 class="nba-text052">17-11 Game One
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> 4-0
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> 10-3 Hm G1
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> -180
         </h1>
      </div>
      <div class="nba-container19 dupimage">
         <img alt="image" src="img/mlblogo/BAL.png" class="nba-image1 image-right">
      </div>
   </div>
        
        
          
   <div class="nba-container18">
      <div class="nba-container19">
         <img alt="image" src="img/mlblogo/CUB.png" class="nba-image1 image-left">
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> -120
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044">8-5
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> 4-2 Aw
         </h1>
      </div>
      <div class="nba-container24">
         <h1 class="nba-text052">16-11 Game Two
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> 6-2
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> 10-4 Aw G2
         </h1>
      </div>
      <div class="nba-container20">
         <h1 class="nba-text044"> -120
         </h1>
      </div>
      <div class="nba-container19 dupimage">
         <img alt="image" src="img/mlblogo/CUB.png" class="nba-image1 image-right">
      </div>
   </div>
        
        

</div>
    

<div class="" style="text-align: center;    width: 100%;">
                    <p style="padding: 10px 20px;">*Mobile Visitors... Flip Your Device For Desktop View</p>
                </div>

                </div>
                <br>
            <p>MRTs qualify anytime a Team is streaking at 5-0 and/or Win-loss result that exceeds a greater than 2.5 to 1 ratio within any Core metric while simultaneously ALL Positive [ or Negative | .500 minimum ] Core components in Congruence.  </p>
            
        </div>
    </div>



@endsection