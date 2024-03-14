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
   width: 345px;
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

<h1>Odds Details</h1>
    
    <label for="date">Select Date:</label>
    <input type="date" id="date_pi" name="date_pi">

<button onclick="getSelectedDate()">Get Odds for Selected Date</button>
 <div id="odds-details">
 </div>
 <div id="odds-details-nhl">
 </div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">

   function getSelectedDate() {
     var selectedDate = document.getElementById('date_pi').value;
    $('#odds-details').html('<span class="loader"></span>');
    $.ajax({
        url: 'odds/get-odds',
        type: 'POST',
        data: { sport_id: 2, default: 0,league:'finals',selected_date: selectedDate},
        // dataType: 'JSON', 
        success:function(response){
            $('#odds-details').html(response);
        },
        error: function(errResponse) {
            $('#odds-details').html(errResponse);
        }
    });

    $.ajax({
        url: 'odds/get-odds',
        type: 'POST',
        data: { sport_id: 4, default: 0,league:'finals_nhl',selected_date: selectedDate},
        // dataType: 'JSON', 
        success:function(response){
            $('#odds-details-nhl').html(response);
        },
        error: function(errResponse) {
            $('#odds-details-nhl').html(errResponse);
        }
    });
    }


</script>
<!-- betting end -->
@endsection