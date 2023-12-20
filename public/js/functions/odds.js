$(document).ready(function(){
    $('#odds-details').html('<span class="loader"></span>');
    $.ajax({
        url: 'odds/get-odds',
        type: 'POST',
        data: { sport_id: null, default: 1},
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

    $(document).on('click', '.selected-sport-all', function(e){
        $('#odds-details-all').html('<span class="loader"></span>');
        var sport_id = $(this).data('sportid');
        $.ajax({
            url: 'odds/get-odds',
            type: 'POST',
            data: { sport_id: sport_id, default: 0},
            // dataType: 'JSON', 
            success:function(response){
                $('#odds-details-all').html(response);
            },
            error: function(errResponse) {
                $('#odds-details-all').html(errResponse);
            }
        });

    });

});