$(document).ready(function(){

        $(document).on('click', '.show-pitch', function(e){
            $('.pitcher_details').show();
            $('.show-pitch').hide();
            $('.hide-pitch').show();
        });

        $(document).on('click', '.hide-pitch', function(e){
            $('.pitcher_details').hide();
            $('.hide-pitch').hide();
            $('.show-pitch').show();
        });


    $('#odds-details').html('<span class="loader"></span>');
    $.ajax({
        url: 'odds/get-odds',
        type: 'POST',
        data: { sport_id: 0, default: 0, week: 'today'},
        // dataType: 'JSON', 
        success:function(response){
            $('#odds-details').html(response);
            styleScoreCards();
            $('#option_week').html(`
                <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="0" data-week="yesterday"  data-default="1" >Yesterday</a>
                <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
                <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="0" data-week="today"  data-default="1">Today</a>
                <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
                <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="0" data-week="tomorrow"  data-default="1">Tomorrow</a>
            `);
        },
        error: function(errResponse) {
            $('#odds-details').html(errResponse);
        }
    });

    
    var lastclick = 'today';
    $(document).on('click', '.selected-sport', function(e){
        $('#odds-details').html('<span class="loader"></span>');
        var sport_id = $(this).data('sportid');
        var league = $(this).data('league');
        var ariaControls = $(this).attr('aria-controls');


        var week = '';
        week = $(this).data('week');

        if($(this).data('default')==1){
            lastclick = $(this).data('week');
        }

        
        if($(this).data('default')==2){
            week = lastclick; 
        }

        if($(this).data('default')==0){
            if (sport_id === 2 || sport_id === 3 || sport_id === 4 || sport_id === 5) {
                week = lastclick; 
            }; 
        }
        

       
  

        // Check if league is undefined or null
if (typeof league === 'undefined' || league === null) {
    league = null; // Replace 'default_value' with your desired fallback value
}

        $('#leagues').html('');
        $('#option_week').html('');
    if (sport_id === 1) {
                $('#leagues').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="1" data-week="current" data-league="NFL" ><img style="display:none;" src="/img/logos/NFL.png" alt="NFL Logo" height="30"> NFL</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="1" data-week="current" data-league="NCAAF"><img style="display:none;" src="/img/logos/ncaafb_logo.png" alt="NCAAF Logo" height="30"> NCAAF</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter" data-sportid="1" data-league="CFL"><img style="display:none;" src="/img/logos/ncaafb_logo.png" height="30" alt="CFL Logo"> CFL</a>');
                $('#option_week').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="1" data-league="'+ league +'"  data-week="last" >Last Week</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="1" data-league="'+ league +'"  data-week="current" >Current Week</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="1" data-league="'+ league +'"  data-week="next"> Next Week</a>');
                  $('#1stH').text('1stHalf').attr('data-key', '1stH');
        $('#mline').text('MLine').attr('data-key', 'mline');
            }
            else if (sport_id === 2) {
                $('#option_week').html(`
                    <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday"  data-default="1">Yesterday</a>
                    <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
                    <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today"  data-default="1">Today</a>
                    <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
                    <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow"  data-default="1">Tomorrow</a>
                `);
             $('#leagues').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-week="today" data-default="0" data-sportid="2" data-league="NBA"><img style="display:none;" src="/img/logos/nba.png" alt="NBA Logo" height="30"> NBA</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="2" data-week="today" data-default="0" data-league="NCAAB"><img style="display:none;" src="/img/logos/ncaab.png" alt="NCAAB Logo" height="30"> NCAAB</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="2" data-default="0" data-league="WNBA"><img style="display:none;" src="/img/logos/wnba.png" alt="WNBA Logo" height="30"> WNBA</a>');
            $('#1stH').text('1stHalf').attr('data-key', '1stH');
        $('#mline').text('MLine').attr('data-key', 'mline');
            }
else if (sport_id === 3) {
    $('#option_week').html(`
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow">Tomorrow</a>
    `);
 $('#leagues').html('<img src="/img/logos/mlb.png" alt="MLB Logo" height="30"> <a href="#" class="sport-content-conter show-pitch" style="color: black;font-weight:600;"> SHOW PITCHERS</a> <a  style="color: black;font-weight:600;display:none;" href="#" class="sport-content-conter  hide-pitch"> HIDE PITCHERS</a>');
       $('#1stH').text('1st5').attr('data-key', '1st5');
        $('#mline').text('RLine').attr('data-key', 'RLine');
}
else if (sport_id === 4) {
    $('#option_week').html(`
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow">Tomorrow</a>
    `);

        $('#1stH').text('1stP').attr('data-key', '1stP');
        $('#mline').text('PLine').attr('data-key', 'PLine');
}
else if (sport_id === 5) {
    $('#option_week').html(`
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow">Tomorrow</a>
    `);
}
else if (sport_id === 0) {
   $('#option_week').html(`
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday"  data-default="1">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today"  data-default="1">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow"  data-default="1" >Tomorrow</a>
    `);
}
else{   
    // $('#option_week').html(`
    //     <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday">Yesterday</a>
    //     <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
    //     <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today">Today</a>
    //     <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
    //     <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow">Tomorrow</a>
    // `);
    
   $('#1stH').text('1stHalf').attr('data-key', '1stH');
        $('#mline').text('MLine').attr('data-key', 'mline');
}
        
        // Remove 'disabled' class from all buttons
        $('#buttonGroup button').removeClass('disabled');
        // Add 'disabled' class only to the button with ID 'game'
        $('#game').addClass('disabled');

        $.ajax({
            url: 'odds/get-odds',
            type: 'POST',
            data: { sport_id: sport_id, default: 0, league: league, week: week},
            // dataType: 'JSON', 
            success:function(response){
                $('#odds-details').html(response);
                styleScoreCards();
            },
            error: function(errResponse) {
                $('#odds-details').html(errResponse);
            }
        });

    });

    $(document).on('click', '.selected-sport-league', function(e){
        $('#odds-details').html('<span class="loader"></span>');
        var sport_id = $(this).data('sportid');
        var league = $(this).data('league');
        
        var week = '';
        week = $(this).data('week');

        if($(this).data('default')==1){
            lastclick = $(this).data('week');
        }
        
        
        if($(this).data('default')==2){
            week = lastclick; 
        }

        
        if($(this).data('default')==0){
            if (sport_id === 2 || sport_id === 3 || sport_id === 4 || sport_id === 5) {
                week = lastclick; 
            }; 
        }

        $('#leagues').html('');
        $('#option_week').html('');
      if (sport_id === 1) {
                $('#leagues').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-week="current" data-sportid="1" data-league="NFL" ><img style="display:none;" src="/img/logos/NFL.png" alt="NFL Logo" height="30"> NFL</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-week="current" data-sportid="1"  data-league="NCAAF"><img style="display:none;" src="/img/logos/ncaafb_logo.png" alt="NCAAF Logo" height="30"> NCAAF</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter" data-sportid="1" data-league="CFL"><img style="display:none;" src="/img/logos/ncaafb_logo.png" height="30" alt="CFL Logo"> CFL</a>');
                 $('#option_week').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="1"  data-league="'+ league +'" data-week="last">Last Week</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="1"  data-league="'+ league +'" data-week="current" >Current Week</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="1"  data-league="'+ league +'"  data-week="next"> Next Week</a>');
                $('#1stH').text('1stHalf').attr('data-key', '1stH');
                $('#mline').text('MLine').attr('data-key', 'mline');
            }
            else if (sport_id === 2) {
                $('#option_week').html(`
                    <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday">Yesterday</a>
                    <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
                    <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today">Today</a>
                    <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
                    <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow">Tomorrow</a>
                `);
             $('#leagues').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="2" data-default="0" data-week="today" data-league="NBA"><img style="display:none;" src="/img/logos/nba.png" alt="NBA Logo" height="30"> NBA</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="2" data-default="0" data-week="today" data-league="NCAAB"><img style="display:none;" src="/img/logos/ncaab.png" alt="NCAAB Logo" height="30"> NCAAB</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="2" data-default="0" data-league="WNBA"><img style="display:none;" src="/img/logos/wnba.png" alt="WNBA Logo" height="30"> WNBA</a>');
            $('#1stH').text('1stHalf').attr('data-key', '1stH');
        $('#mline').text('MLine').attr('data-key', 'mline');
            }
else if (sport_id === 3) {
    $('#option_week').html(`
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow">Tomorrow</a>
    `);
 $('#leagues').html('<img src="/img/logos/mlb.png" alt="MLB Logo" height="30"> <a href="#" class="sport-content-conter show-pitch" style="color: black;font-weight:600;"> SHOW PITCHERS</a> <a  style="color: black;font-weight:600;display:none;" href="#" class="sport-content-conter  hide-pitch"> HIDE PITCHERS</a>');
       $('#1stH').text('1st5').attr('data-key', '1st5');
        $('#mline').text('RLine').attr('data-key', 'RLine');
}
else if (sport_id === 4) {
    $('#option_week').html(`
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow">Tomorrow</a>
    `);
        $('#1stH').text('1stP').attr('data-key', '1stP');
        $('#mline').text('PLine').attr('data-key', 'PLine');
}
else if (sport_id === 5) {
    $('#option_week').html(`
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="yesterday">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="today">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-league="`+ league +`" data-week="tomorrow">Tomorrow</a>
    `);
}
else{
    $('#option_week').html(`
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-week="yesterday">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-week="today">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="`+ sport_id +`" data-week="tomorrow">Tomorrow</a>
    `);

   $('#1stH').text('1stHalf').attr('data-key', '1stH');
        $('#mline').text('MLine').attr('data-key', 'mline');
}

// Remove 'disabled' class from all buttons
        $('#buttonGroup button').removeClass('disabled');
        // Add 'disabled' class only to the button with ID 'game'
        $('#game').addClass('disabled');

        $.ajax({
            url: 'odds/get-odds',
            type: 'POST',
            data: { sport_id: sport_id, default: 0, league: league, week: week},
            // dataType: 'JSON', 
            success:function(response){
                $('#odds-details').html(response);
                styleScoreCards();
            },
            error: function(errResponse) {
                $('#odds-details').html(errResponse);
            }
        });

    });



});


document.getElementById("buttonGroup").addEventListener("click", function (event) {
    var clickedButton = event.target;
var dataRow1 = $('#data_row1');
var dataRow2 = $('#data_row2');
    if (clickedButton.tagName === "BUTTON") {
        // Disable the clicked button
        clickedButton.classList.add("disabled");

        // Enable other buttons
        var buttons = document.querySelectorAll(".tab-group button");
        buttons.forEach(function (button) {
            if (button !== clickedButton) {
                button.classList.remove("disabled");
            }
        });

    var key = clickedButton.getAttribute('data-key');
    updateContent(key);
    }
});

function updateContent(key) {
// Access data attributes directly
var dataRows = document.querySelectorAll('.data_row');
var title_row_1 = $('.title_row_1');
var title_row_2 = $('.title_row_2');
var page_container_05 = $('.page-container05');
var page_container_04 = $('.page-container04');
var ats = $('.ats');
var atsdata = $('.atsdata');
var page_text06 = $('.page-text06');
var page_text08 = $('.atsdata');



dataRows.forEach(function (dataRow) {
var dataValue;
    if(key == '1stP' || key == '1st5'){
        dataValue = dataRow.getAttribute('data-1sth');
    }
    else if(key == 'PLine' || key == 'RLine'){
        dataValue = dataRow.getAttribute('data-mline');
    }
    else{
        dataValue = dataRow.getAttribute('data-' + key);
    }
    
    dataRow.textContent = dataValue;
});

// Update the titles and styles based on the key
if (key === 'game') {
    title_row_1.text('Open');
    title_row_2.text('Current');
    $('.page-text07.data_row, .page-container05').show(); // Hide the specified elements
    page_text06.css('width', '25%'); // Set the width to 25%
    page_container_04.css('width', '25%'); // Set the width to 25%
    $('.ats').addClass('hidden'); // Hide
    $('.atsdata').addClass('hidden'); // Hide

      // Check for mobile view
      if (window.matchMedia("(orientation: portrait) and (max-width: 768px)").matches) {
        page_container_04.css('padding-left', '0'); // Portrait: No padding        
    $('.page-container05,.ats').css('padding-left', '0');
    } else if (window.matchMedia("(orientation: landscape) and (max-width: 1024px)").matches) {
        page_container_04.css('padding-left', '0'); // Landscape: 67px padding  
        $('.page-container05,.ats').css('padding-left', '0');
    }

    


} else if (key === '1stH') {
    title_row_1.text('1stHalf');
    title_row_2.text('');
    $('.page-text07.data_row, .page-container05').hide(); // Hide the specified elements
    page_text06.css('width', '20%'); // Set the width to 50%
    page_container_04.css('width', '18%'); // Set the width to 50%
    $('.ats').addClass('hidden'); // Hide
    $('.atsdata').addClass('hidden'); // Hide
    $('.page-text02').css('padding-left', '0');

         // Check for mobile view
         if (window.matchMedia("(orientation: portrait) and (max-width: 768px)").matches) {
            page_container_04.css('padding-left', '0'); // Portrait: No padding  
            
            
        
        $('.page-container04').css('width', '25%');
        $('.page-text').css('width', '20%');
        $('.page-text01').css('width', '20%'); 


        $('.page-container05,.ats').css('padding-left', '0');
        } else if (window.matchMedia("(orientation: landscape) and (max-width: 1024px)").matches) {
            page_container_04.css('padding-left', '0'); // Landscape: 67px padding  
            $('.page-container05,.ats').css('padding-left', '0');
        }

  


} else if (key === 'mline') {
    title_row_1.text('Mline');
    title_row_2.text('');
    $('.page-text07.data_row, .page-container05').hide(); // Hide the specified elements
    page_text06.css('width', '20%'); // Set the width to 50%
    page_container_04.css('width', '18%'); // Set the width to 50%
    $('.ats').addClass('hidden'); // Hide
    $('.atsdata').addClass('hidden'); // Hide
    $('.page-text02').css('padding-left', '0');

         // Check for mobile view
         if (window.matchMedia("(orientation: portrait) and (max-width: 768px)").matches) {
            page_container_04.css('padding-left', '0'); // Portrait: No padding        
        $('.page-container05,.ats').css('padding-left', '0');
        
        $('.page-container04').css('width', '25%');
        $('.page-text').css('width', '20%');
        $('.page-text01').css('width', '20%'); 

        } else if (window.matchMedia("(orientation: landscape) and (max-width: 1024px)").matches) {
            page_container_04.css('padding-left', '0'); // Landscape: 67px padding  
            $('.page-container05,.ats').css('padding-left', '0');
        }


}


else if (key === '1stP') {
    title_row_1.text('1stP');
    title_row_2.text('');
    $('.page-text07.data_row, .page-container05').hide(); // Hide the specified elements
    page_text06.css('width', '20%'); // Set the width to 50%
    page_container_04.css('width', '18%'); // Set the width to 50%
    $('.ats').addClass('hidden'); // Hide
    $('.atsdata').addClass('hidden'); // Hide

         // Check for mobile view
         if (window.matchMedia("(orientation: portrait) and (max-width: 768px)").matches) {
            page_container_04.css('padding-left', '0'); // Portrait: No padding        
        $('.page-container05,.ats').css('padding-left', '0');
        } else if (window.matchMedia("(orientation: landscape) and (max-width: 1024px)").matches) {
            page_container_04.css('padding-left', '0'); // Landscape: 67px padding  
            $('.page-container05,.ats').css('padding-left', '0');
        }



}else if (key === 'PLine') {
    title_row_1.text('PLine');
    title_row_2.text('');
    $('.page-text07.data_row, .page-container05').hide(); // Hide the specified elements
    page_text06.css('width', '20%'); // Set the width to 50%
    page_container_04.css('width', '18%'); // Set the width to 50%
    $('.ats').addClass('hidden'); // Hide
    $('.atsdata').addClass('hidden'); // Hide

         // Check for mobile view
         if (window.matchMedia("(orientation: portrait) and (max-width: 768px)").matches) {
            page_container_04.css('padding-left', '0'); // Portrait: No padding        
        $('.page-container05,.ats').css('padding-left', '0');
        } else if (window.matchMedia("(orientation: landscape) and (max-width: 1024px)").matches) {
            page_container_04.css('padding-left', '0'); // Landscape: 67px padding  
            $('.page-container05,.ats').css('padding-left', '0');
        }

     

}


else if (key === '1st5') {
    title_row_1.text('1st5');
    title_row_2.text('');
    $('.page-text07.data_row, .page-container05').hide(); // Hide the specified elements
    page_text06.css('width', '20%'); // Set the width to 50%
    page_container_04.css('width', '18%'); // Set the width to 50%
    $('.ats').addClass('hidden'); // Hide
    $('.atsdata').addClass('hidden'); // Hide

         // Check for mobile view
         if (window.matchMedia("(orientation: portrait) and (max-width: 768px)").matches) {
            page_container_04.css('padding-left', '0'); // Portrait: No padding     

        
            $('.page-container04').css('width', '25%');
            $('.page-text').css('width', '20%');
            $('.page-text01').css('width', '20%'); 

        $('.page-container05,.ats').css('padding-left', '0');
        } else if (window.matchMedia("(orientation: landscape) and (max-width: 1024px)").matches) {
            page_container_04.css('padding-left', '0'); // Landscape: 67px padding  
            $('.page-container05,.ats').css('padding-left', '0');
        }


}else if (key === 'RLine') {
    title_row_1.text('RLine');
    title_row_2.text('');
    $('.page-text07.data_row, .page-container05').hide(); // Hide the specified elements
    page_text06.css('width', '20%'); // Set the width to 50%
    page_container_04.css('width', '18%'); // Set the width to 50%
    $('.ats').addClass('hidden'); // Hide
    $('.atsdata').addClass('hidden'); // Hide

         // Check for mobile view
         if (window.matchMedia("(orientation: portrait) and (max-width: 768px)").matches) {
            page_container_04.css('padding-left', '0'); // Portrait: No padding        
        $('.page-container05,.ats').css('padding-left', '0');
        
        
        $('.page-container04').css('width', '25%');
        $('.page-text').css('width', '20%');
        $('.page-text01').css('width', '20%'); 
        
        } else if (window.matchMedia("(orientation: landscape) and (max-width: 1024px)").matches) {
            page_container_04.css('padding-left', '0'); // Landscape: 67px padding  
            $('.page-container05,.ats').css('padding-left', '0');
        }



}

 else if (key === 'scores') {
    // alert('scores');
    title_row_1.text('HT');
    title_row_2.text('FNL');
    $('.page-text07.data_row, .page-container05').show(); // Hide the specified elements
    page_container_05.show(); // Show the specified element        
    $('.page-text03').css('padding-left', '0');
    

     // Check for mobile view
     if (window.matchMedia("(orientation: portrait) and (max-width: 768px)").matches) {
        page_container_04.css('padding-left', '0'); // Portrait: No padding        
    $('.page-container05,.ats').css('padding-left', '0');
    
    page_text06.css('width', '25%'); // Set the width to 25%
    page_container_04.css('width', '25%'); // Set the width to 25%
    $('.page-text07, .atsdata').css('width', '25%');

$('.page-container05').css('width', '15%');
$('.page-text').css('width', '27%');
$('.ats').css('display', 'flex');
    // $('.ats').addClass('hidden'); // Hide
    // $('.atsdata').addClass('hidden'); // Hide
    $('.ats').removeClass('hidden'); // Hide
    $('.atsdata').removeClass('hidden'); // Hide

    } else if (window.matchMedia("(orientation: landscape) and (max-width: 1024px)").matches) {
        page_container_04.css('padding-left', '60px'); // Landscape: 67px padding  
        $('.page-container05,.ats').css('padding-left', '60px');
        $('.page-container05,.ats').css('height', 'unset');
        
        page_text06.css('width', '16.6%'); // Set the width to 25%
        page_container_04.css('width', '16.6%'); // Set the width to 25%
        $('.page-container05, .page-text07, .atsdata').css('width', '16.6%');
        
 
    $('.ats').removeClass('hidden'); // Hide
    $('.atsdata').removeClass('hidden'); // Hide
    }

    
} else {
    // Reset the styles when neither "game" nor "scores" is clicked
    page_text06.css('width', '25%');
    page_container_04.css('width', '25%');
    $('.page-text02').css('padding-left', '0');
    
    $('.ats').removeClass('hidden'); // Hide
    $('.atsdata').removeClass('hidden'); // Hide

    $('.page-container05').css('width', 'unset');
$('.page-text').css('width', '20%');
$('.page-text01').css('width', '20%'); 
}
}

   var btn = $('.sticky-container');

$(window).scroll(function() {
if ($(window).scrollTop() > 300) {
btn.addClass('sticky');
} else {
btn.removeClass('sticky');
}
});
       