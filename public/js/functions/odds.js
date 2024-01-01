$(document).ready(function(){
    $('#odds-details').html('<span class="loader"></span>');
    $.ajax({
        url: 'odds/get-odds',
        type: 'POST',
        data: { sport_id: 0, default: 0},
        // dataType: 'JSON', 
        success:function(response){
            $('#odds-details').html(response);
        },
        error: function(errResponse) {
            $('#odds-details').html(errResponse);
        }
    });

    $(document).on('click', '.selected-sport', function(e){
        $('#odds-details').html('<span class="loader"></span>');
        var sport_id = $(this).data('sportid');
        var ariaControls = $(this).attr('aria-controls');
        $('#leagues').html('');
        if (sport_id === 1) {
            $('#leagues').html('<a href="#nfl" class="sport-content-conter">NFL</a><a href="#ncaaf" class="sport-content-conter">NCAAF</a><a href="#cfl" class="sport-content-conter">CFL</a>');
        }
        else if (sport_id === 2) {
            $('#leagues').html('<a href="#nba" class="sport-content-conter">NBA</a><a href="#ncaab" class="sport-content-conter">NCAAB</a>');
        }
        
        // alert(sport_id);
        
        
    //             // Remove the 'active' class from all tabs
    //             $('.nav-item a').removeClass('active');
        
    //              // Add the 'active' class to the tab with the corresponding aria-controls
    //   $('.nav-item a[aria-controls="' + ariaControls + '"]').addClass('active');

    //   // Trigger the tab switch
    //   $('#' + ariaControls).addClass('active show');
                
                
        $.ajax({
            url: 'odds/get-odds',
            type: 'POST',
            data: { sport_id: sport_id, default: 0},
            // dataType: 'JSON', 
            success:function(response){
                $('#odds-details').html(response);
            },
            error: function(errResponse) {
                $('#odds-details').html(errResponse);
            }
        });

    });



});