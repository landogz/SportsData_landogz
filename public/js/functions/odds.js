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
        var league = $(this).data('league');
        var ariaControls = $(this).attr('aria-controls');
        $('#leagues').html('');
        if (sport_id === 1) {
            $('#leagues').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="1" data-league="NFL" >NFL</a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="1" data-league="NCAAF">NCAAF</a><a href="javascript:void(0)" class="sport-content-conter" data-sportid="1" data-league="CFL">CFL</a>');
        }
        else if (sport_id === 2) {
            $('#leagues').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="2" data-league="NBA">NBA</a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="2" data-league="NCAAB">NCAAB</a>');
        }
        
        $.ajax({
            url: 'odds/get-odds',
            type: 'POST',
            data: { sport_id: sport_id, default: 0, league: null},
            // dataType: 'JSON', 
            success:function(response){
                $('#odds-details').html(response);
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
        $.ajax({
            url: 'odds/get-odds',
            type: 'POST',
            data: { sport_id: sport_id, default: 0, league: league},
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