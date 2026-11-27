$(document).ready(function(){
    // Restore last selection if available
    var lastSelection = localStorage.getItem('lastSportSelection');
    if (lastSelection) {
        var sel = JSON.parse(lastSelection);
        if (sel.sport_id === 3) {
            sel.league = null;
            if (['yesterday', 'today', 'tomorrow'].indexOf(sel.week) === -1) {
                sel.week = 'today';
            }
        }
        setTimeout(function() {
            // Remove 'active' from all sidebar nav links
            $('.nav-link.selected-sport, .nav-link.active').removeClass('active');
            // Try to find the correct button using data attributes
            var $li;
            if (!sel.sport_id || sel.sport_id === 0) {
                // Remove 'active' and 'show' from all nav links first
                $('.nav-link.selected-sport, .nav-link.active, .nav-link.show').removeClass('active show');
                // Find the <li> with .selected-sport and data-sportid=0
                const $li = $('li[data-sportid="0"]');
                if ($li.length) {
                    $li.find('a.all-sports-tab').addClass('active show');
                    $li.first().trigger('click');

                    // After a short delay, trigger the correct week link if it exists
                    setTimeout(function() {
                        // Find the week link for the correct sport_id and week
                        var $weekLink = $('#option_week .selected-sport[data-sportid="' + sel.sport_id + '"][data-week="' + sel.week + '"]');
                        if ($weekLink.length) {
                            $weekLink.first().trigger('click');
                        }
                    }, 200); // Adjust delay if needed
                }
                console.log('TODAY tab selected');
                return;
            }
            if (sel.league !== undefined && sel.league !== null) {
                // Try to find league button first
                $li = $('.selected-sport-league[data-sportid="' + sel.sport_id + '"][data-league="' + sel.league + '"][data-week="' + sel.week + '"]');
                if (!$li.length) {
                    // fallback: just sport with data-week
                    $li = $('.selected-sport[data-sportid="' + sel.sport_id + '"][data-week="' + sel.week + '"]');
                    // if still not found, fallback to just data-sportid
                    if (!$li.length) {
                        $li = $('.selected-sport[data-sportid="' + sel.sport_id + '"]');
                    }
                }
            } else {
                $li = $('.selected-sport[data-sportid="' + sel.sport_id + '"][data-week="' + sel.week + '"]');
                // if not found, fallback to just data-sportid
                if (!$li.length) {
                    $li = $('.selected-sport[data-sportid="' + sel.sport_id + '"]');
                }
            }
            if ($li.length) {
                // Remove active from all nav links first
                $('.nav-link.selected-sport, .nav-link.active').removeClass('active');
                // Add active and show to the <a> inside the correct <li>
                $li.first().find('a.nav-link').addClass('active show');
                // Trigger the click on the <li>
                $li.first().trigger('click');

                // After a short delay, trigger the correct week link if it exists
                setTimeout(function() {
                    // Find the week link for the correct sport_id and week
                    var $weekLink = $('#option_week .selected-sport[data-sportid="' + sel.sport_id + '"][data-week="' + sel.week + '"]');
                    if ($weekLink.length) {
                        $weekLink.first().trigger('click');
                    }
                }, 200); // Adjust delay if needed
            }
        }, 100); // Delay to ensure DOM is ready
    }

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
            // Guarded: styleScoreCards is not defined on this page, and an
            // uncaught throw here used to take the rest of this handler with
            // it - including the #option_week render below. Same guard as the
            // refresh path near the end of this file; see the note at ajaxSend
            // for what a throw in a success handler cost us last time.
            if (typeof styleScoreCards === 'function') { styleScoreCards(); }
            $('#option_week').html(`
                <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="0" data-week="yesterday"  data-default="1" >Yesterday</a>
                <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
                <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="0" data-week="today"  data-default="1">Today</a>
                <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
                <a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="0" data-week="tomorrow"  data-default="1">Tomorrow</a>
            `);
            markActiveWeek('today');
        },
        error: function(errResponse) {
            $('#odds-details').html(errResponse);
        }
    });

    
    var lastclick = 'today';
    var lastSportId = null;

    function defaultWeekForSport(sportId) {
        if (sportId === 1) {
            return 'current';
        }
        return 'today';
    }

    /* Mark which day the board is showing.
       ----------------------------------------------------------------------
       #option_week is re-rendered from a dozen template strings below, one per
       sport, and none of them knew which link was current - all three came out
       identical. So a board showing yesterday's games looked exactly like a
       Today that had gone stale.

       Marking it here instead of in those strings means the next sport added
       gets it for free, and the football labels (Last / This / Next Week) work
       through the same data-week match without a special case. */
    function markActiveWeek(week) {
        var $links = $('#option_week a[data-week]');
        $links.removeClass('is-active-week').removeAttr('aria-current');
        if (!week) {
            return;
        }
        $links.filter('[data-week="' + week + '"]')
              .addClass('is-active-week')
              .attr('aria-current', 'page');
    }

    /* Reset the odds-type chips to Game.
       ----------------------------------------------------------------------
       The selected chip used to be marked `disabled`, which is also what
       public/css/odds.css painted the foil gradient on - so the one filter you
       had just chosen was the one that rendered as unavailable. `is-active`
       carries the selection now; `disabled` is left to mean unavailable. */
    function resetOddsTypeChips() {
        // Scoped to [data-key]: Refresh shares this group but is an action, not
        // a filter, so it takes neither the mark nor aria-pressed. It used to
        // pick up the foil gradient on click for exactly this reason.
        $('#buttonGroup button[data-key]').removeClass('is-active').attr('aria-pressed', 'false');
        $('#game').addClass('is-active').attr('aria-pressed', 'true');
    }

    $(document).on('click', '.selected-sport', function(e){
        // Only run sidebar tab active logic if this is a sidebar tab (not an option_week link)
        // Sidebar tabs are inside .nav-tabs, option_week links are not
        if ($(this).closest('.nav-tabs').length) {
            $('.nav-link.selected-sport, .nav-link.active').removeClass('active');
            if ($(this).is('a.nav-link')) {
                $(this).addClass('active');
            } else {
                $(this).children('a.nav-link').addClass('active');
            }
        }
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
                $('#option_week').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="1" data-league="'+ league +'"  data-week="last" >Last Week</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="1" data-league="'+ league +'"  data-week="current" >This Week</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport" data-sportid="1" data-league="'+ league +'"  data-week="next"> Next Week</a>');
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
        
        resetOddsTypeChips();
        markActiveWeek(week);

        $.ajax({
            url: 'odds/get-odds',
            type: 'POST',
            data: { sport_id: sport_id, default: 0, league: league, week: week},
            // dataType: 'JSON', 
            success:function(response){
                $('#odds-details').html(response);
                if (typeof styleScoreCards === 'function') { styleScoreCards(); }
            },
            error: function(errResponse) {
                $('#odds-details').html(errResponse);
            }
        });

        // Save selection to localStorage
        localStorage.setItem('lastSportSelection', JSON.stringify({
            sport_id: sport_id,
            league: league,
            week: week
        }));
        console.log('lastSportSelection:', localStorage.getItem('lastSportSelection'));

    });

    $(document).on('click', '.selected-sport-league', function(e){
        $('#odds-details').html('<span class="loader"></span>');
        var sport_id = $(this).data('sportid');
        var league = $(this).data('league');

        if (lastSportId !== sport_id) {
            lastclick = defaultWeekForSport(sport_id);
            lastSportId = sport_id;
        }

        var week = $(this).data('week');
        if (week === undefined || week === null || week === '') {
            week = lastclick;
        }

        if($(this).data('default')==1){
            lastclick = $(this).data('week');
            week = lastclick;
        }

        if($(this).data('default')==2){
            week = lastclick;
        }

        if($(this).data('default')==0){
            if (sport_id === 2 || sport_id === 3 || sport_id === 4 || sport_id === 5) {
                if (week === undefined || week === null || week === '') {
                    week = lastclick;
                }
            }
        }

        if (sport_id === 3) {
            league = null;
        }

        $('#leagues').html('');
        $('#option_week').html('');
      if (sport_id === 1) {
                $('#leagues').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-week="current" data-sportid="1" data-league="NFL" ><img style="display:none;" src="/img/logos/NFL.png" alt="NFL Logo" height="30"> NFL</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-week="current" data-sportid="1"  data-league="NCAAF"><img style="display:none;" src="/img/logos/ncaafb_logo.png" alt="NCAAF Logo" height="30"> NCAAF</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter" data-sportid="1" data-league="CFL"><img style="display:none;" src="/img/logos/ncaafb_logo.png" height="30" alt="CFL Logo"> CFL</a>');
                 $('#option_week').html('<a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="1"  data-league="'+ league +'" data-week="last">Last Week</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="1"  data-league="'+ league +'" data-week="current" >This Week</a><a href="javascript:void(0)" class="sport-content-conter"> ● </a><a href="javascript:void(0)" class="sport-content-conter selected-sport-league" data-sportid="1"  data-league="'+ league +'"  data-week="next"> Next Week</a>');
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

        resetOddsTypeChips();
        markActiveWeek(week);

        // Set active class visually
        $('.nav-link.selected-sport, .nav-link.active').removeClass('active');
        $(this).find('a.nav-link').addClass('active');

        $.ajax({
            url: 'odds/get-odds',
            type: 'POST',
            data: { sport_id: sport_id, default: 0, league: league, week: week},
            // dataType: 'JSON', 
            success:function(response){
                $('#odds-details').html(response);
                if (typeof styleScoreCards === 'function') { styleScoreCards(); }
            },
            error: function(errResponse) {
                $('#odds-details').html(errResponse);
            }
        });

        // Save selection to localStorage
        localStorage.setItem('lastSportSelection', JSON.stringify({
            sport_id: sport_id,
            league: league,
            week: week
        }));
        console.log('lastSportSelection:', localStorage.getItem('lastSportSelection'));

    });



});


document.getElementById("buttonGroup").addEventListener("click", function (event) {
    var clickedButton = event.target;
var dataRow1 = $('#data_row1');
var dataRow2 = $('#data_row2');
    if (clickedButton.tagName === "BUTTON" && clickedButton.hasAttribute("data-key")) {
        // Mark the clicked chip as the one being shown. This used to add
        // "disabled", which odds.css styles - the chip you picked was the one
        // that looked unavailable. Refresh has no data-key, so it no longer
        // takes the mark (or runs updateContent with a null key).
        clickedButton.classList.add("is-active");
        clickedButton.setAttribute("aria-pressed", "true");

        // Unmark the rest
        var buttons = document.querySelectorAll(".tab-group button[data-key]");
        buttons.forEach(function (button) {
            if (button !== clickedButton) {
                button.classList.remove("is-active");
                button.setAttribute("aria-pressed", "false");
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
       
/* ---------------------------------------------------------------------------
 * Live board.
 *
 * getOddsData costs about 160ms and returns 315KB, and the feed writes in
 * bursts rather than continuously, so re-running it on a timer would spend
 * that on every viewer for nothing most of the time. Poll a stamp instead -
 * one query, a few bytes - and only reload the board when it moves.
 *
 * The reload reuses whatever parameters produced what is on screen, captured
 * from the last successful request rather than re-derived, so the reader's
 * sport and Yesterday/Today/Tomorrow choice survives.
 * ------------------------------------------------------------------------- */
(function ($) {
    'use strict';

    var VERSION_URL = '/odds/version';
    var ODDS_URL = 'odds/get-odds';
    var EVERY_MS = 30000;

    var lastParams = null;   // exactly what the last board request sent
    var seen = null;         // stamp the board on screen was built from
    var busy = false;

    // Every board load goes through the same URL, so one hook records the
    // parameters without touching the three call sites that use them.
    /* Parameters are taken on the way out, not on the way back.
     *
     * They were read in ajaxSuccess, which jQuery fires after the caller's own
     * success handler - and if that handler throws, the global event never
     * runs. One page whose styleScoreCards was missing was enough to leave
     * lastParams null forever, and with it null the refresh below returns
     * immediately: the board simply stopped updating, silently, with nothing
     * in the console pointing at this code. ajaxSend runs before any of that
     * and cannot be suppressed by it. */
    $(document).ajaxSend(function (event, xhr, settings) {
        if (settings && typeof settings.url === 'string' && settings.url.indexOf(ODDS_URL) !== -1) {
            lastParams = settings.data || null;
        }
    });

    $(document).ajaxSuccess(function (event, xhr, settings) {
        if (settings && typeof settings.url === 'string' && settings.url.indexOf(ODDS_URL) !== -1) {
            // Every board load ends here - first paint, a filter change, or a
            // refresh - so the lead/trail colours are never missing. jQuery
            // runs this after the caller's own success handler, so the new
            // board is already in the page.
            markLeadTrail();
        }
    });

    /* Each team line is .desktop-container17: the rotation number in
     * .desktop-text14 identifies it, and every score variant the view can
     * print - final, current, period - lands in the one .desktop-text19.
     * Keying on the rot rather than on position means a game starting or
     * finishing shifts the rows without making the rest look like they
     * changed. */
    function readScores(root) {
        var map = {};
        $(root).find('.desktop-container17').each(function () {
            var rot = $.trim($(this).find('.desktop-text14').first().text());
            if (rot) { map[rot] = $.trim($(this).find('.desktop-text19').first().text()); }
        });

        return map;
    }

    /* That one cell does not only hold scores. The view prints the period and
     * the game clock into it too, on their own branches, so "12:34" or "1st"
     * can be sitting there instead of a number. The clock changes on every
     * refresh of a live game, and comparing raw text would flash the line
     * continuously while the score stood still.
     *
     * So a value only counts as a score when it is a bare number. A clock or
     * a period never matches, and never flashes. */
    function isScore(text) {
        return /^\d{1,3}$/.test(text);
    }

    /* The clock column carries the period or the game clock, and the view
     * only prints it once the game is actually under way - the branch is
     * gated on current_period being real and the half-time flag being 0. So
     * text shaped like a clock or a period there is the "has started" signal,
     * which is what separates a 0-0 that has not kicked off from a 0-0 in the
     * first quarter. The column also holds the O/U arrow and ATS result on a
     * finished game, hence matching a shape rather than mere non-emptiness. */
    var CLOCK = /\d{1,2}:\d{2}|\b\d+(st|nd|rd|th)\b|\bhalf\b|\bot\b/i;

    function hasStarted(event) {
        var started = false;
        $(event).find('.desktop-container17 .desktop-text20').each(function () {
            if (CLOCK.test($.trim($(this).text()))) { started = true; }
        });

        return started;
    }

    /* Colour each score by the state of its game.
     *
     * A game is one .events.desktop_view holding its two team lines, which is
     * what makes the comparison possible - a line on its own does not know
     * what it is being measured against.
     *
     *   leading      orange, the accent meaning "ahead"
     *   trailing     near-black: full contrast, readable, simply not accented
     *   tie in play  both black, since neither side has earned the accent
     *   pregame 0-0  muted grey - there is no data yet, so drop the contrast
     *   final        the same orange/black, with the winner set bold and
     *                underlined so the result reads as settled
     *
     * Final is taken from .highlight-high-score, which the view puts on the
     * single highest final_score - it is already the server's own statement
     * that the game is over and who won. A drawn game carries no such mark
     * and falls through to the tie treatment, which is what a draw should
     * look like anyway.
     */
    function markLeadTrail() {
        $('#odds-details .events.desktop_view').each(function () {
            var cells = $(this).find('.desktop-container17 .desktop-text19');
            if (cells.length !== 2) { return; }

            var a = $.trim(cells.eq(0).text());
            var b = $.trim(cells.eq(1).text());

            cells.removeClass('score-lead score-trail score-tie score-pre');
            if (!isScore(a) || !isScore(b)) { return; }

            var isFinal = cells.filter('.highlight-high-score').length > 0;

            // Nothing has happened yet: no accent, no contrast to read.
            if (!isFinal && a === '0' && b === '0' && !hasStarted(this)) {
                cells.addClass('score-pre');
                return;
            }

            // Level: neither side is ahead, so neither takes the accent.
            if (a === b) {
                cells.addClass('score-tie');
                return;
            }

            var aLeads = parseInt(a, 10) > parseInt(b, 10);
            cells.eq(0).addClass(aLeads ? 'score-lead' : 'score-trail');
            cells.eq(1).addClass(aLeads ? 'score-trail' : 'score-lead');

            // The winner of a final needs nothing added here - the view has
            // already marked it .highlight-high-score, and the underline
            // hangs off that in CSS. isFinal is kept only for the pregame
            // test above, so a 0-0 final is not mistaken for a game that has
            // yet to start.
        });
    }

    /* ---- Line movement -------------------------------------------------
     *
     * The five odds columns - Open, Last Hour, Current, 1H, M Line - live in
     * their own row per team, .desktop-container33, printed in the same order
     * as the team lines above. So the rot from .desktop-container17 at the
     * same index names the row, and the cell's position within it names the
     * column; together those survive games being added or dropped between
     * refreshes, which a positional key on its own would not.
     *
     * A cell that moved is prefixed with a caret and nothing else. No colour:
     * the board already spends colour on who is ahead, and a second meaning
     * on the same channel in the next panel along would read as one system
     * saying two things.
     * ------------------------------------------------------------------- */
    var ODDS_CELLS = '.desktop-text31,.desktop-text32,.desktop-text33,.desktop-text34,.desktop-text35';

    /* The cell's own text, with any caret from an earlier pass taken out -
     * otherwise the marker becomes part of the value it is marking, and every
     * cell looks changed forever after. */
    function cellText(el) {
        return $.trim($(el).clone().find('.odds-move').remove().end().text());
    }

    /* One entry per odds cell, keyed rot|column. */
    function readOdds(root) {
        var map = {};
        $(root).find('.events.desktop_view').each(function () {
            var rots = $(this).find('.desktop-container17 .desktop-text14').map(function () {
                return $.trim($(this).text());
            }).get();

            $(this).find('.desktop-container32 .desktop-container33').each(function (i) {
                var rot = rots[i];
                if (!rot) { return; }
                $(this).find(ODDS_CELLS).each(function (j) {
                    map[rot + '|' + j] = cellText(this);
                });
            });
        });

        return map;
    }

    /* A line as a number, so two of them can be ranked.
     *
     * Three notations have to come off first: the feed writes a half point as
     * a trailing apostrophe, so "-3'" is -3.5 and not -3; totals arrive with
     * an o/u prefix; and a pick 'em is zero. Anything else unreadable returns
     * null, which the caller treats as "changed, direction unknown" rather
     * than guessing one. */
    function oddsValue(text) {
        var t = $.trim(text).replace(/^[ou]/i, '');

        if (t === '' || /^n\/a$/i.test(t)) { return null; }
        if (/^pk$/i.test(t)) { return 0; }

        var half = /'$/.test(t);
        t = t.replace(/'$/, '');

        if (! /^[+-]?\d+(\.\d+)?$/.test(t)) { return null; }

        var n = parseFloat(t);

        return half ? (n < 0 ? n - 0.5 : n + 0.5) : n;
    }

    /* Mark the cells that moved on this refresh, and only those.
     *
     * Every existing caret is cleared first, so a marker always means "moved
     * on the last update" and ages out by itself - no timers, and nothing
     * left over from a move several refreshes ago. Cells absent from the
     * previous board are skipped: they are new, not changed. */
    function markMoves(before) {
        $('#odds-details .odds-move').remove();

        $('#odds-details .events.desktop_view').each(function () {
            var rots = $(this).find('.desktop-container17 .desktop-text14').map(function () {
                return $.trim($(this).text());
            }).get();

            $(this).find('.desktop-container32 .desktop-container33').each(function (i) {
                var rot = rots[i];
                if (!rot) { return; }

                $(this).find(ODDS_CELLS).each(function (j) {
                    var key = rot + '|' + j;
                    if (!(key in before)) { return; }

                    var now = cellText(this);
                    if (now === before[key]) { return; }

                    var was = oddsValue(before[key]);
                    var is  = oddsValue(now);

                    // Colour rides on the caret alone, never on the value.
                    // Down from the last value is green, up is red.
                    var glyph, cls, label;
                    if (was === null || is === null || was === is) {
                        glyph = '•';           // moved, but not rankable
                        cls   = 'odds-move-flat';
                        label = 'line changed';
                    } else if (is > was) {
                        glyph = '▲';
                        cls   = 'odds-move-up';
                        label = 'line up from ' + before[key];
                    } else {
                        glyph = '▼';
                        cls   = 'odds-move-down';
                        label = 'line down from ' + before[key];
                    }

                    $(this).prepend(
                        $('<span class="odds-move"></span>')
                            .addClass(cls)
                            .attr('title', label)
                            .text(glyph + ' ')
                    );
                });
            });
        });
    }

    /* Flash only the scores that actually moved. A row that was not on the
     * board before is left alone - it is new, not changed, and flashing every
     * line on the first refresh after a game starts would say nothing. */
    function flashChanged(before) {
        $('#odds-details .desktop-container17').each(function () {
            var row = $(this);
            var rot = $.trim(row.find('.desktop-text14').first().text());
            if (!rot || !(rot in before)) { return; }

            var cell = row.find('.desktop-text19').first();
            if (!cell.length) { return; }

            var now = $.trim(cell.text());
            if (isScore(now) && now !== before[rot]) {
                cell.addClass('score-updated');
            }
        });
    }

    function reload() {
        if (lastParams === null) { return; }

        var before     = readScores('#odds-details');
        var beforeOdds = readOdds('#odds-details');

        busy = true;
        $.ajax({
            url: ODDS_URL,
            type: 'POST',
            data: lastParams,
            success: function (response) {
                $('#odds-details').html(response);
                // The board's own styling pass, same as every other load.
                if (typeof styleScoreCards === 'function') { styleScoreCards(); }
                // Resting colours first: the flash animation is chosen by
                // which of the two a cell is wearing.
                markLeadTrail();
                flashChanged(before);
                markMoves(beforeOdds);
            },
            complete: function () { busy = false; }
        });
    }

    function check() {
        if (busy) { return; }

        $.ajax({
            url: VERSION_URL,
            type: 'GET',
            cache: false,
            dataType: 'json',
            success: function (data) {
                if (!data || !data.stamp) { return; }
                if (seen === null) { seen = data.stamp; return; }
                if (data.stamp === seen) { return; }

                seen = data.stamp;
                reload();
            }
            // A failed check needs no handling; the next one will do.
        });
    }

    $(function () {
        setInterval(check, EVERY_MS);
        // Returning to the tab is when a stale board is most obvious.
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) { check(); }
        });
    });
})(jQuery);
