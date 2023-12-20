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
        // alert(sport_id);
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