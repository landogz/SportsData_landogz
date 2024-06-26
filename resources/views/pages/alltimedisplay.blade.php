@extends('layouts.default')
@section('content')

<link rel="stylesheet" href="{{ asset('css/nba.css') }}">
<link href="https://fonts.cdnfonts.com/css/times-new-roman" rel="stylesheet">

<link href="{{ asset('rolan/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

<style>
  @import url("https://fonts.googleapis.com/css2?family=Silkscreen&display=swap");

.col-heading h2{
	font-family: "Times New Roman", Times, serif;
}
.container_score { 
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    max-width: 100%;
    max-height: 100%;
    background: #001E5F;
    border-radius: 12px;
    border: 3px solid #FF4500;
    display: flex;
    align-self: center;
    justify-content: space-around;
    align-items: center;
    color: white;
    padding: 18px 50px;
    gap: 30px;
    box-shadow: 0px 0px 3px black;
    height: 100%;
}

.container_score1 { 
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    max-width: 100%;
    max-height: 100%;
    background: #001E5F;
    border-radius: 12px;
    border: 3px solid #FF4500;
    display: flex;
    align-self: center;
    justify-content: space-around;
    align-items: center;
    color: white;
    padding: 25px 50px;
    /* gap: 30px; */
    box-shadow: 0px 0px 3px black;
    /* height: 100%; */
    flex-direction: column;
}
.row_score {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    height: 100%;
}
.col-heading h1 {
  font-family: "Verdana";
  font-style: normal;
  font-weight: 700;
  font-size: 35px;
  line-height: 46px;
  text-align: center;

  color: white;
}
.col-display {
    height: 100%;
    background: white;
    border-radius: 5px;
    font-family: "Poppins", cursive;
    font-style: normal;
    font-weight: bold;
    font-size: 46px;
    line-height: 38px;
    text-align: center;
    color: black;
    border: 3px solid #FF6600;
}


.upcoming-match .single-match .part-team .match-details .match-time {
    margin-bottom: 2px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.date {
    font-size: 28px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.time {
    font-size: 30px;
}


.upcoming-match .single-match .part-head {
    padding: 49px 25px;
}

.upcoming-match .single-match .part-head .match-title {
    font-size: 25px;
}

.upcoming-match .single-match .part-timer .single-time {
    padding: 33px 0;
}

.upcoming-match .single-match .part-team {
    padding: 0px 60px 65px !important;
}

.upcoming-match .single-match .part-team .single-team .logo {
    width: 85px;
}
#maincapper-image{
	width: 120px !important;
}

.upcoming-match .single-match .part-team .match-details .buttons a {
    display: inline-block;
    width: 210px;
    height: 60px;
    line-height: 60px;
    font-size: 17px;
    padding: 0;
}

#mainCapperUrl{
		margin-bottom: 80px ;
		margin-top: 50px ;
    font-size: 23px;
}
@media only screen and (max-width: 600px) {

	.win_loss{
    	height: 477px !important;
	}
	
.upcoming-match .single-match .part-team .match-details .buttons a {
    display: inline-block;
    width: 110px;
    height: 40px;
    line-height: 40px;
    font-size: 12px;
    padding: 0;
}

	#mainCapperUrl{
		margin-top: 34px !important;
		margin-bottom: 34px !important;
	}
	#maincapper-image{
	width: 90px !important;
}

.col-heading h1 {
    font-size: 20px;
    line-height: 31px;
}
.container_score{
    padding: 20px 20px;
    height: 116px;
        gap: 13px;
}
.col-display{
    font-size: 32px;
    line-height: 22px;

}
#scoreHome,#scoreGuest{
	/* width: 50px !important; */
    padding: 7px 0px !important;
    margin-top: 0px !important;
    line-height: 40px !important;
}
.row_score{
	    height: 100px !important;
}

.upcoming-match .single-match .part-team .match-details .match-time span.date {
    font-size: 19px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.time {
    font-size: 26px;
}

.upcoming-match .single-match .part-team {
    padding: 0px 8px 8px !important;
}

.upcoming-match .single-match .part-team .single-team .logo {
    width: 80px;
}


.upcoming-match .single-match .part-head {
    padding: 11px 10px;
}

.upcoming-match .single-match .part-team .match-details .buttons a, .upcoming-match .single-match .to-begin-time {
        display: block !important;
        margin-bottom: 20px;
    }

	.section-title{
	padding:50px 50px;
}
.container_score1{	
    padding: 10px 10px;
}
.container_score1 h2{
	margin-top:0px  !important;
    margin-bottom: 0px !important;
	padding:5px !important;
	font-size: 17px;
}
.performance_height{
	height: 50px !important;
}
.profit_text{
	font-size:20px !important;
}
.col-md-2 {
        width: 50%;
    }

}
.section-title{
	padding:50px 50px !important;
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
              <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Marquee</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link " id="pills-sdxperts-tab" data-bs-toggle="pill" data-bs-target="#pills-sdxperts" type="button" role="tab" aria-controls="pills-sdxperts" aria-selected="true">SDXperts</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link " id="pills-2minutes-tab" data-bs-toggle="pill" data-bs-target="#pills-2minutes" type="button" role="tab" aria-controls="pills-2minutes" aria-selected="true">2 Mins Reports</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link " id="pills-4core-tab" data-bs-toggle="pill" data-bs-target="#pills-4core" type="button" role="tab" aria-controls="pills-4core" aria-selected="true">4 Core FB</button>
                </li>
                <!-- <li class="nav-item" role="presentation">
                  <button class="nav-link " id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false"  tabindex="-1">NBA</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link " id="pills-pbxperts-tab" data-bs-toggle="pill" data-bs-target="#pills-pbxperts" type="button" role="tab" aria-controls="pills-pbxperts" aria-selected="false"  tabindex="-1">MLB</button>
                </li> -->
              </ul>
              <div class="tab-content pt-2" id="myTabContent">
                <div class="tab-pane fade  active show" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-body text-center">
                                            <h1 class="card-title" style="font-weight: bold;">MARQUEE ALL TIME</h1>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-2"><div id="tree-container"></div></div>
                                            <div class="col-sm-10"><div id="show_spotlight_1" class="row"></div></div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane fade show" id="pills-sdxperts" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <div class="card-body text-center">
                                    <h1 class="card-title" style="font-weight:bold;">SDXPERTS ALL TIME</h1>
                                </div>
                                <div class="row">
                                        <div class="col-sm-2"><div id="tree-container2"></div></div>
                                        <div class="col-sm-10"><div id="show_spotlight_2" class="row"></div></div>
                                    </div>

                              </div>
                            </div>

                          </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane fade show" id="pills-2minutes" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                          <div class="col-lg-12">

                            <div class="card">
                              <div class="card-body">
                                <div class="card-body text-center">
                                    <h1 class="card-title" style="font-weight:bold;">2 Mins Reports ALL TIME</h1>
                                </div>

                                <div class="row">
                                        <div class="col-sm-2"><div id="tree-container3"></div></div>
                                        <div class="col-sm-10"><div id="show_spotlight_3" class="row"></div></div>
                                    </div>

                              </div>
                            </div>

                          </div>
                        </div>
                    </section>
                </div>

                <div class="tab-pane fade show" id="pills-4core" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section">
                        <div class="row">
                        <div class="col-lg-12">

                            <div class="card">
                            <div class="card-body">
                                <div class="card-body text-center">
                                    <h1 class="card-title" style="font-weight:bold;">4 Core FB ALL TIME</h1>
                                </div>

                                <div class="row">
                                        <div class="col-sm-2"><div id="tree-container4"></div></div>
                                        <div class="col-sm-10"><div id="show_spotlight_4" class="row"></div></div>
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
                                                <div class="col col-heading">
                                                    <h1> Wins </h1>
                                                </div>
                                                <div class="col col-display" id="scoreHome" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->win }}</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading">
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
                                                <div class="col col-heading">
                                                    <h1> Wins </h1>
                                                </div>
                                                <div class="col col-display" id="scoreHome" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->win }}</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading">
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
                                                <div class="col col-heading">
                                                    <h1> Wins </h1>
                                                </div>
                                                <div class="col col-display" id="scoreHome" style="width: 70px; padding: 22px 0px; margin-top: 9px;">{{ $data->win }}</div>
                                                </div>
                                                <div class="row_score" style="height: 139px;">
                                                <div class="col col-heading">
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
  <script>
  $(document).ready(function() {
    // Prepare the data for the tree view (assuming same as previous implementation)
    var groupedData = {};
    var combinedData = {!! json_encode($combinedData) !!};

    combinedData.forEach(function(data) {
        var date = new Date(data.date);
        var year = date.getFullYear();
        var month = date.toLocaleString('default', { month: 'long' });

        if (!groupedData[year]) {
            groupedData[year] = {};
        }

        if (!groupedData[year][month]) {
            groupedData[year][month] = [];
        }

        groupedData[year][month].push({
            date: date,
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
                data: groupedData[year][month]
            };
            yearNode.children.push(monthNode);
        }
        treeData.push(yearNode);
    }

    // Initialize the tree view
    $('#tree-container').jstree({
        'core': {
            'data': treeData
        }
    });

    // Handle node selection
    $('#tree-container').on('select_node.jstree', function(e, data) {
        var node = data.node;
        var items = node.data;

        if (items && Array.isArray(items)) {
            var content = '';

            items.forEach(function(item) {
                var formattedDate = new Date(item.date).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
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

    // Handle year node selection
    $('#tree-container').on('select_node.jstree', function(e, data) {
        var node = data.node;
        if (node.children.length > 0) {
            // Node is a year node
            var year = node.text;

            var yearItems = [];
            node.children.forEach(function(childNode) {
                if (childNode.data) {
                    yearItems = yearItems.concat(childNode.data);
                }
            });

            var content = '';

            yearItems.forEach(function(item) {
                var formattedDate = new Date(item.date).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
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
});


$(document).ready(function() {
    // Prepare the data for the tree view (assuming same as previous implementation)
    var groupedData = {};
    var combinedData = {!! json_encode($combinedData_sdx) !!};

    combinedData.forEach(function(data) {
        var date = new Date(data.date);
        var year = date.getFullYear();
        var month = date.toLocaleString('default', { month: 'long' });

        if (!groupedData[year]) {
            groupedData[year] = {};
        }

        if (!groupedData[year][month]) {
            groupedData[year][month] = [];
        }

        groupedData[year][month].push({
            date: date,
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
                data: groupedData[year][month]
            };
            yearNode.children.push(monthNode);
        }
        treeData.push(yearNode);
    }

    // Initialize the tree view
    $('#tree-container2').jstree({
        'core': {
            'data': treeData
        }
    });

    // Handle node selection
    $('#tree-container2').on('select_node.jstree', function(e, data) {
        var node = data.node;
        var items = node.data;

        if (items && Array.isArray(items)) {
            var content = '';

            items.forEach(function(item) {
                var formattedDate = new Date(item.date).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
                content += `
                    <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                        <div class="container_score1">
                            <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                <div class="row_score performance_height" style="height: 50px;">
                                    <div class="col col-heading">
                                        <h2 style="text-align: center;font-weight: bold;">SDXperts ${formattedDate}</h2>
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

            $('#show_spotlight_2').html(content);
        }
    });

    // Handle year node selection
    $('#tree-container2').on('select_node.jstree', function(e, data) {
        var node = data.node;
        if (node.children.length > 0) {
            // Node is a year node
            var year = node.text;

            var yearItems = [];
            node.children.forEach(function(childNode) {
                if (childNode.data) {
                    yearItems = yearItems.concat(childNode.data);
                }
            });

            var content = '';

            yearItems.forEach(function(item) {
                var formattedDate = new Date(item.date).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
                content += `
                    <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                        <div class="container_score1">
                            <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                <div class="row_score performance_height" style="height: 50px;">
                                    <div class="col col-heading">
                                        <h2 style="text-align: center;font-weight: bold;">SDXperts ${formattedDate}</h2>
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

            $('#show_spotlight_2').html(content);
        }
    });
});


$(document).ready(function() {
    // Prepare the data for the tree view (assuming same as previous implementation)
    var groupedData = {};
    var combinedData = {!! json_encode($combinedData_mins) !!};

    combinedData.forEach(function(data) {
        var date = new Date(data.date);
        var year = date.getFullYear();
        var month = date.toLocaleString('default', { month: 'long' });

        if (!groupedData[year]) {
            groupedData[year] = {};
        }

        if (!groupedData[year][month]) {
            groupedData[year][month] = [];
        }

        groupedData[year][month].push({
            date: date,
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
                data: groupedData[year][month]
            };
            yearNode.children.push(monthNode);
        }
        treeData.push(yearNode);
    }

    // Initialize the tree view
    $('#tree-container3').jstree({
        'core': {
            'data': treeData
        }
    });

    // Handle node selection
    $('#tree-container3').on('select_node.jstree', function(e, data) {
        var node = data.node;
        var items = node.data;

        if (items && Array.isArray(items)) {
            var content = '';

            items.forEach(function(item) {
                var formattedDate = new Date(item.date).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
                content += `
                    <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                        <div class="container_score1">
                            <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                <div class="row_score performance_height" style="height: 50px;">
                                    <div class="col col-heading">
                                        <h2 style="text-align: center;font-weight: bold;">2 Mins Reports ${formattedDate}</h2>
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

            $('#show_spotlight_3').html(content);
        }
    });

    // Handle year node selection
    $('#tree-container3').on('select_node.jstree', function(e, data) {
        var node = data.node;
        if (node.children.length > 0) {
            // Node is a year node
            var year = node.text;

            var yearItems = [];
            node.children.forEach(function(childNode) {
                if (childNode.data) {
                    yearItems = yearItems.concat(childNode.data);
                }
            });

            var content = '';

            yearItems.forEach(function(item) {
                var formattedDate = new Date(item.date).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
                content += `
                    <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                        <div class="container_score1">
                            <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                <div class="row_score performance_height" style="height: 50px;">
                                    <div class="col col-heading">
                                        <h2 style="text-align: center;font-weight: bold;">2 Mins Reports ${formattedDate}</h2>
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

            $('#show_spotlight_3').html(content);
        }
    });
});


$(document).ready(function() {
    // Prepare the data for the tree view (assuming same as previous implementation)
    var groupedData = {};
    var combinedData = {!! json_encode($combinedData_cores) !!};

    combinedData.forEach(function(data) {
        var date = new Date(data.date);
        var year = date.getFullYear();
        var month = date.toLocaleString('default', { month: 'long' });

        if (!groupedData[year]) {
            groupedData[year] = {};
        }

        if (!groupedData[year][month]) {
            groupedData[year][month] = [];
        }

        groupedData[year][month].push({
            date: date,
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
                data: groupedData[year][month]
            };
            yearNode.children.push(monthNode);
        }
        treeData.push(yearNode);
    }

    // Initialize the tree view
    $('#tree-container4').jstree({
        'core': {
            'data': treeData
        }
    });

    // Handle node selection
    $('#tree-container4').on('select_node.jstree', function(e, data) {
        var node = data.node;
        var items = node.data;

        if (items && Array.isArray(items)) {
            var content = '';

            items.forEach(function(item) {
                var formattedDate = new Date(item.date).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
                content += `
                    <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                        <div class="container_score1">
                            <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                <div class="row_score performance_height" style="height: 50px;">
                                    <div class="col col-heading">
                                        <h2 style="text-align: center;font-weight: bold;">4 Core FB ${formattedDate}</h2>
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

            $('#show_spotlight_4').html(content);
        }
    });

    // Handle year node selection
    $('#tree-container4').on('select_node.jstree', function(e, data) {
        var node = data.node;
        if (node.children.length > 0) {
            // Node is a year node
            var year = node.text;

            var yearItems = [];
            node.children.forEach(function(childNode) {
                if (childNode.data) {
                    yearItems = yearItems.concat(childNode.data);
                }
            });

            var content = '';

            yearItems.forEach(function(item) {
                var formattedDate = new Date(item.date).toLocaleDateString('en-US', { month: 'long', day: 'numeric' });
                content += `
                    <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px;">
                        <div class="container_score1">
                            <div style="display: flex; flex-direction: row; width: 100%; justify-content: space-around; padding-bottom: 25px;">
                                <div class="row_score performance_height" style="height: 50px;">
                                    <div class="col col-heading">
                                        <h2 style="text-align: center;font-weight: bold;">4 Core FB ${formattedDate}</h2>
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

            $('#show_spotlight_4').html(content);
        }
    });
});
    </script>
@endsection