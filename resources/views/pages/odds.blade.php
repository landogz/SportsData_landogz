@extends('layouts.default')
@section('content')
<!-- betting begin -->
<div class="betting" id="in_play">
   <div class="container">
      <div class="betting-table">
         <div class="row">
            <div class="col-xl-2 col-lg-2">
               <div class="bett-menu">
                  <ul class="nav nav-tabs" id="myTab" role="tablist">
                     <li class="nav-item">
                        <a class="nav-link selected-sport" data-sportid="0" id="all-sports-tab" data-toggle="tab" href="#all-sports" role="tab" aria-controls="all-sports" aria-selected="true">
                        <i class="fa-solid fa-medal"></i>
                        <span class="text"> all sports </span>
                        </a>
                     </li>
                     @foreach ($sports as $sport)
                        <li class="nav-item selected-sport" data-sportid="{{ $sport->sport_id }}">
                           <a class="nav-link {{ ($sport->sport_id == $default_sport[0]->sport_id ? 'active' : null)}}" data-toggle="tab" href="#" role="tab" aria-controls="{{ $sport->sport_id }}" aria-selected="true">
                              <i class="{{ $sport->icon }}"></i>
                              <span class="text"> {{ $sport->sport_name }} </span>
                           </a>
                        </li>
                     @endforeach
                  </ul>
               </div>
            </div>

            <div class="col-xl-10 col-lg-10">
               <div class="tab-content bet-tab-content" id="myTabContent">
                  <div class="tab-pane fade show active" id="all-sports" role="tabpanel" aria-labelledby="all-sports-tab">
                     <div class="row sport-content-title">
                        <div class="col-xl-8 col-lg-6 ">
                           <h3>All Sports <span class="sport-content-conter">[30]</span></h3>
                        </div>
                        <div class="col-xl-4 col-lg-6" id="spor" style="margin-top: 15px;">
                        <span class="sport-content-conter" style="color: black !important; margin-left:-66px;">
                           <a href="#">SATURDAY </a> | <a href="#">SUNDAY DECEMBER 19</a>&nbsp; | <a href="#">MONDAY</a>
                           </span>
                        </div>
                     </div>
                     <div class="sports-list" id="odds-details">
                        
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<script type="text/javascript" src="{{ asset('js/functions/odds.js') }}"></script>
<script type="text/javascript">
  // const option_all = document.getElementById('option_all');
  // const option_all_nba = document.getElementById('option_all_nba');
  // const option_all_mlb = document.getElementById('option_all_mlb');
  // const option_football = document.getElementById('option_football');
  // const option_basketball = document.getElementById('option_basketball');
  // const option_baseball = document.getElementById('option_baseball');
  // const option_ice = document.getElementById('option_ice');
  // const option_fifa = document.getElementById('option_fifa');
  // const option_golf = document.getElementById('option_golf');
  // const option_tennis = document.getElementById('option_tennis');

  // var all_game = document.getElementById("data_game_all");
  // var all_half = document.getElementById("data_half_all");
  // var all_game_nba = document.getElementById("data_game_all_nba");
  // var all_half_nba = document.getElementById("data_half_all_nba");
  // var all_game_mlb = document.getElementById("data_game_all_mlb");
  // var all_half_mlb = document.getElementById("data_half_all_mlb");
  // var data_game_football = document.getElementById("data_game_football");
  // var data_half_football = document.getElementById("data_half_football");
  // var data_game_basketball = document.getElementById("data_game_basketball");
  // var data_half_basketball = document.getElementById("data_half_basketball");
  // var data_game_baseball = document.getElementsByClassName('data_game_baseball')[0];
  // var data_half_baseball = document.getElementsByClassName('data_half_baseball')[0];
  // var data_game_ice = document.getElementById("data_game_ice");
  // var data_half_ice = document.getElementById("data_half_ice");
  // var data_game_fifa = document.getElementById("data_game_fifa");
  // var data_half_ice = document.getElementById("data_half_fifa");
  // var data_game_golf = document.getElementById("data_game_golf");
  // var data_half_golf = document.getElementById("data_half_golf");
  // var data_game_tennis = document.getElementById("data_game_tennis");
  // var data_half_tennis = document.getElementById("data_half_tennis");




  //  option_all.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      all_game.style.display = "block";
  //      all_half.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      all_game.style.display = "none";
  //      all_half.style.display = "block";
  //    }
  //  })

  //  option_all_nba.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      all_game_nba.style.display = "block";
  //      all_half_nba.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      all_game_nba.style.display = "none";
  //      all_half_nba.style.display = "block";
  //    }
  //  })

  //  option_all_mlb.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      all_game_mlb.style.display = "block";
  //      all_half_mlb.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      all_game_mlb.style.display = "none";
  //      all_half_mlb.style.display = "block";
  //    }
  //  })

  //  option_football.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      data_game_football.style.display = "block";
  //      data_half_football.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      data_game_football.style.display = "none";
  //      data_half_football.style.display = "block";
  //    }
  //  })

  //  option_basketball.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      data_game_basketball.style.display = "block";
  //      data_half_basketball.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      data_game_basketball.style.display = "none";
  //      data_half_basketball.style.display = "block";
  //    }
  //  })


  //  option_baseball.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      data_game_baseball.style.display = "block";
  //      data_half_baseball.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      data_game_baseball.style.display = "none";
  //      data_half_baseball.style.display = "block";
  //    }
  //  })

  //  option_ice.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      data_game_ice.style.display = "block";
  //      data_half_ice.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      data_game_ice.style.display = "none";
  //      data_half_ice.style.display = "block";
  //    }
  //  })
  //  option_fifa.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      data_game_fifa.style.display = "block";
  //      data_half_fifa.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      data_game_fifa.style.display = "none";
  //      data_half_fifa.style.display = "block";
  //    }
  //  })

  //  option_golf.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      data_game_golf.style.display = "block";
  //      data_half_golf.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      data_game_golf.style.display = "none";
  //      data_half_golf.style.display = "block";
  //    }
  //  })

  //  option_tennis.addEventListener('change', (event) => {
  //    if (event.currentTarget.checked) {
  //      data_game_tennis.style.display = "block";
  //      data_half_tennis.style.display = "none";
  //      // alert('checked');
  //    } else {
  //      // alert('not checked');
  //      data_game_tennis.style.display = "none";
  //      data_half_tennis.style.display = "block";
  //    }
  //  })

</script>
<!-- betting end -->
@endsection