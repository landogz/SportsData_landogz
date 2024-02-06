@extends('layouts.default')
@section('content')
<!-- betting begin -->
<style>
.container {
    max-width: 1400px;
}
@media only screen and (max-width: 600px) {
  .hide-mobile{
   display:none !important;
  }
  .events{
   width: 439px;
   overflow: scroll;
  }
  .single-sport-box{
   width: 490px !important;
  }
}
/* 
#odds-details {
    width: 55vw;
} */
</style>
<div class="betting" id="in_play">
   <div class="container">
      <div class="betting-table">
         <div class="row">
            <div class="col-xl-2 col-lg-2">
               <div class="bett-menu">
                  <ul class="nav nav-tabs" id="myTab" role="tablist">
                     <li class="nav-item">
                        <a class="nav-link selected-sport active" data-sportid="0" id="all-sports-tab" data-toggle="tab" href="#all-sports" role="tab" aria-controls="all-sports" aria-selected="true">
                        <i class="fa-solid fa-medal"></i>
                        <span class="text"> TODAY </span>
                        </a>
                     </li>
                     @foreach ($sports as $sport)
                        <li class="nav-item selected-sport" data-sportid="{{ $sport->sport_id }}">
                        <!-- <a class="nav-link {{ ($sport->sport_id == $default_sport[0]->sport_id ? 'active' : null)}}" data-toggle="tab" href="#" role="tab" aria-controls="{{ $sport->sport_id }}" aria-selected="true"> -->
                           <a class="nav-link" data-toggle="tab" href="#" role="tab" aria-controls="{{ $sport->sport_id }}" aria-selected="true">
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
                           <!-- <h3><span class="sport-content-conter"></span></h3> -->
                           <h3 id="leagues"></h3>
                        </div>
                        <div class="col-xl-4 col-lg-6" id="spor" style="margin-top: 15px;margin-bottom: 15px;">
                        <span class="sport-content-conter" style="color: black !important; margin-left:-66px;">
                           <!-- <a href="#">SATURDAY </a> | <a href="#">SUNDAY DECEMBER 19</a>&nbsp; | <a href="#">MONDAY</a> -->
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
<!-- betting end -->
@endsection