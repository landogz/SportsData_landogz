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
  .betting-table .bet-tab-content .tab-pane .sport-content-title h3 .sport-content-conter {
        margin-left: 0px !important;
    font-size: 11px;
    font-weight: 600;
}

.betting-table .bet-tab-content .tab-pane .sport-content-title h3{   
   padding: 0px 0px;
}
#spor{
   margin: 0px !important;
}

#left-more-odds{
   width: 0% !important;
}
#left-more-odds{
   width: 0% !important;
}
#right-more-odds{
   width: 100% !important;
}

}

@media (max-width: 767px) {
   #left-more-odds{
   width: 0% !important;
}
#left-more-odds{
   width: 0% !important;
}
#right-more-odds{
   width: 100% !important;
}

}



@media only screen and (max-width: 345px) {
  .betting-table .bet-tab-content .tab-pane .sport-content-title h3 .sport-content-conter {
        margin-left: 10px !important;
    font-size: 13px;
    font-weight: 600;
}

}

@media only screen and (min-width: 320px) and (max-width: 479px) {
    .betting-table .bet-tab-content .tab-pane .sport-content-title {
        height: 60px !important;
        padding-top: 8px !important;
    }
}
/* 
#odds-details {
    width: 55vw;
} */
.desktop-text19,.desktop-text18 {
    font-weight: 600 !important;
    font-size: 15px !important;
}

/* The colour is split out of the rule above and held off the score cells
   that carry a state class.

   It was one !important covering all three properties, which quietly beat
   everything the live board tries to say with colour: the lead/trail rules
   below, and the flash animations too - an !important declaration outranks
   a running animation, so the colour keyframes had no effect at all and only
   the background tint came through. Stepping aside for a cell that has been
   given a state lets those work by ordinary cascade, while size and weight
   still apply to every cell.

   .highlight-high-score is in that list for a different reason. Those :not()
   clauses raise this selector to six classes, which outranks the single
   class of .highlight-high-score - so with both marked !important this rule
   won, and a winning final score came out grey the moment the script had not
   applied a state class to it. The winner's orange is the view's own
   statement and must not depend on any script having run. */
.desktop-text19:not(.highlight-high-score):not(.score-lead):not(.score-trail):not(.score-tie):not(.score-pre):not(.score-updated),
.desktop-text18:not(.highlight-high-score) {
    color: #2a2a2a !important;
}

.highlight-high-score {
   color: #FF4C00 !important;  /* Apply the highlight color to the highest score */
                        }

/* Underline the winning final score, in its own orange.

   The details views put .highlight-high-score on the score cell only when
   final_score is set and one team holds the highest, so on .desktop-text19
   this class already means "the team that won". No script has to work that
   out, which is the point - the rule holds even when the page is running a
   stale odds.js. Restricted to .desktop-text19 so the half-time column,
   which wears the same class for its own leader, is left alone. */
.desktop-text19.highlight-high-score {
  text-decoration: underline;
  text-decoration-color: #FF4C00;
  text-underline-offset: 3px;
  text-decoration-thickness: 2px;
}
 .hidden {
    display: none !important;
}
@media (max-width: 600px) {
  #buttonGroup .button {
    padding: 4px 8px !important;
    font-size: 12px !important;
    min-width: 40px !important;
    margin-right: 2px !important;
  }
  #refresh-data-btn {
    padding: 4px 8px !important;
    font-size: 12px !important;
    min-width: 40px !important;
  }
  #refresh-data-btn span {
    /* display: none !important; */
  }
}

#option_week:has(a[data-week="last"]):has(a[data-week="current"]):has(a[data-week="next"]) {
    font-size: 15px;
}

/* Live scoring.
   ---------------------------------------------------------------------------
   The resting colour says who is ahead: the leading side sits orange, the
   trailing side black. So a glance at the board reads the state of a game
   without comparing two numbers.

   A score that moves flashes its opposite colour and settles back over five
   seconds - the leading side flashes black and returns to orange, the
   trailing side flashes orange and returns to black. Flashing the resting
   colour would be invisible on the side that already wears it, which is why
   the two run in opposite directions.

   odds.js applies these: lead/trail on every load, .score-updated only on the
   cells whose number actually changed. Both live in the page shell rather
   than the reloaded fragment - the board HTML is re-sent on every refresh and
   this does not need to travel with it. */
.score-lead  { color: #FF6B00; }
.score-trail { color: #1a1a1a; }

/* Level scores: neither side has earned the accent, so both read as black. */
.score-tie   { color: #111827; }

/* Kicked off but nothing scored - the two numbers carry no information yet,
   so they step back rather than compete with the games that do. */
.score-pre   { color: #9CA3AF; }

/* A finished game needs no class of its own. Its winner is already marked
   .highlight-high-score by the view, which is where the underline hangs -
   see that rule above. Nothing here changes the colour or weight of a final
   score; it keeps exactly the orange and black it has always had. */

/* Leading: flash black, settle back to orange. */
@keyframes scoreFlashLead {
  0%   { color: #1a1a1a; background: rgba(26,26,26,0.10); }
  40%  { color: #1a1a1a; background: rgba(26,26,26,0.10); }
  100% { color: #FF6B00; background: transparent; }
}

/* Trailing: flash orange, settle back to black. */
@keyframes scoreFlashTrail {
  0%   { color: #FF6B00; background: rgba(255,107,0,0.15); }
  40%  { color: #FF6B00; background: rgba(255,107,0,0.15); }
  100% { color: #1a1a1a; background: transparent; }
}

.score-lead.score-updated  { animation: scoreFlashLead  5s ease-out forwards; }
.score-trail.score-updated { animation: scoreFlashTrail 5s ease-out forwards; }

/* Level, or with no opponent number to compare against: neither ahead nor
   behind, so the flash runs the trailing way and settles back to black -
   which is the resting colour in both of those cases. */
.score-updated:not(.score-lead):not(.score-pre) {
  animation: scoreFlashTrail 5s ease-out forwards;
}

/* A pregame 0-0 that moves has by definition kicked off, so the next pass
   will have re-coloured it. Tint it without animating a colour it is about
   to stop wearing. */
.score-pre.score-updated { background: rgba(255,107,0,0.15); }

/* Respect a reader who has asked for less motion: the tint marks what moved,
   it simply does not animate. */
@media (prefers-reduced-motion: reduce) {
  .score-updated { animation: none; background: rgba(255,107,0,0.15); }
}

/* Line movement: a caret in front of an odds value that changed on the last
   refresh, set by odds.js. Down from the previous value is green, up is red.

   The colour is on the caret only - the number keeps the colour it had. The
   caret is also smaller than the value and sits slightly above the baseline,
   so five columns of these read as annotation rather than as five more
   figures competing with the line itself. */
.odds-move {
  display: inline-block;
  font-size: 9px;
  line-height: 1;
  vertical-align: 1px;
  margin-right: 1px;
  animation: oddsMoveIn 0.35s ease-out;
}
.odds-move-down { color: #16A34A; }
.odds-move-up   { color: #DC2626; }
.odds-move-flat { color: #6B7280; }

@keyframes oddsMoveIn {
  from { opacity: 0; transform: translateY(2px); }
  to   { opacity: 1; transform: none; }
}

@media (prefers-reduced-motion: reduce) {
  .odds-move { animation: none; }
}
</style>

{{-- Stamped with the file's own mtime, for the same reason odds.js is below:
     Apache serves this without a Cache-Control header, so a returning reader
     would otherwise keep an old copy and see the pre-26-Nov selected state. --}}
<link rel="stylesheet" href="{{ asset('css/odds.css') }}?v={{ @filemtime(public_path('css/odds.css')) ?: 1 }}">

<div class="betting" id="in_play">
   <div class="container">
      <div class="betting-table">


         <div class="row">
            <div class="col-xl-2 col-lg-2">
               <div class="bett-menu">
                  <ul class="nav nav-tabs" id="myTab" role="tablist">
                     <li class="nav-item" data-sportid="0" >
                        <a class="nav-link selected-sport active all-sports-tab" data-week="today" data-sportid="0" id="all-sports-tab" data-toggle="tab" href="#all-sports" role="tab" aria-controls="all-sports" aria-selected="true">
                        <i class="fa-solid fa-medal"></i>
                        <span class="text"> TODAY </span>
                        </a>
                     </li>
                     @foreach ($sports as $sport)
                        <li class="nav-item selected-sport"  @if($sport->sport_id != 0)  data-default="0"  @endif data-sportid="{{ $sport->sport_id }}"   @if($sport->sport_id == 3) data-week="today" @endif   @if($sport->sport_id == 4) data-week="today" @endif   @if($sport->sport_id == 5) data-week="today" @endif @if($sport->sport_id == 2) data-week="today" @endif  @if($sport->sport_id == 1) data-week="current" @endif>
                        <a class="nav-link {{ ($sport->sport_id == $default_sport[0]->sport_id ? 'active' : null)}}" data-toggle="tab" href="#" role="tab" aria-controls="{{ $sport->sport_id }}" aria-selected="true">
                           <!-- <a class="nav-link" data-toggle="tab" href="#" role="tab" aria-controls="{{ $sport->sport_id }}"  @if($sport->sport_id == 4) data-week="today" @endif   @if($sport->sport_id == 5) data-week="today" @endif  @if($sport->sport_id == 2) data-week="today" @endif  @if($sport->sport_id == 1) data-week="current" @endif aria-selected="true"> -->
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
                        <div class="col-xl-5 col-lg-5  col-sm-6 ">
                           <!-- <h3><span class="sport-content-conter"></span></h3> -->
                           <h3 id="leagues"></h3>
                        </div>
                        <div class="col-xl-2 col-lg-2  col-sm-6 desktop_view" style="    display: flex;padding: 12px 0px;">
                        <button id="refresh-data-btn" style="background: #ff4c00; color: #fff; border: none; border-radius: 4px; padding: 8px 18px; font-size: 16px; display: flex; align-items: center; gap: 8px; cursor: pointer;">
                              <i class="fa fa-refresh" aria-hidden="true"></i>
                              <span>Refresh Data</span>
                           </button>
                        
                        </div>
                        @php
                           use Carbon\Carbon;
                           $currentDate = Carbon::now()->format('l M d'); // Format: Thursday Nov 21
                        @endphp
                        <div class="col-xl-5 col-lg-5 col-sm-6" id="spor">
    <h3 id="option_week" class="text-end">
        <a href="{{ url('/odds#yesterday') }}" class="sport-content-conter selected-sport-league" data-sportid="0" data-week="yesterday">Yesterday</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="{{ url('/odds#today') }}" class="sport-content-conter selected-sport-league is-active-week" aria-current="page" data-sportid="0" data-week="today">Today</a>
        <a href="javascript:void(0)" class="sport-content-conter"> ● </a>
        <a href="{{ url('/odds#tomorrow') }}" class="sport-content-conter selected-sport-league" data-sportid="0" data-week="tomorrow">Tomorrow</a>
    </h3>
</div>
                     </div>
                           <div class="sticky-container no-futures margin-top mobile_view">
                              <div class="future-event-name futures-only hide">
                              </div>
                              <div class="tabbed-container tab-buttons-only tabs--odds-types" data-once="os-tabbed-containers">
                                 <div class="tab-group__overflow">
                                    <div class="tab-group foil odds-tabbed-filters odds-only" id="buttonGroup"  style="display: flex; justify-content: center;gap:5px; flex-wrap: wrap;">
                                       
                                    <button id="refresh-data-btn" class="button button--tab-primary no-wrap" style="display: flex; align-items: center; gap: 5px; background: #ff4c00; color: #fff; border: none; font-size: 15px;" title="Refresh Data">
                                          <i class="fa fa-refresh" aria-hidden="true"></i>
                                          <span class="">Refresh</span>
                                       </button>
                                       <button class="button button--tab-primary no-wrap is-active" data-key="game" id="game" aria-pressed="true"> Game </button>
                                       <button class="button button--tab-primary no-wrap" data-key="1stH" id="1stH" aria-pressed="false"> 1stHalf </button>
                                       <button class="button button--tab-primary no-wrap" data-key="mline" id="mline" aria-pressed="false"> MLine </button>
                                       <button class="button button--tab-primary no-wrap" data-key="scores" id="scores" aria-pressed="false"> Scores </button>
                                    </div>
                                 </div>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
   const CURRENT_DATE = "{{ $currentDate }}"; // Passing the PHP variable to JavaScript
</script>
{{-- Stamped with the file's own mtime. Apache serves this without a
     Cache-Control header, so browsers fall back to heuristic caching and a
     reader can sit on a stale copy for a long time after a deploy - the page
     CSS is inline and updates immediately, the behaviour here does not, and
     the two disagreeing is invisible from the outside. The stamp changes
     whenever the file does, so a deploy always wins. --}}
@php($oddsJs = public_path('js/functions/odds.js'))
<script type="text/javascript" src="{{ asset('js/functions/odds.js') }}?v={{ is_file($oddsJs) ? filemtime($oddsJs) : 1 }}"></script>
<script>
// Use jQuery event delegation so the refresh button always works
$(document).on('click', '#refresh-data-btn', function() {
    window.location.reload();
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const hash = window.location.hash;
    if (hash) {
        const el = document.querySelector(hash);
        if (el) {
            el.scrollIntoView({ behavior: 'smooth' });
            // Or activate Bootstrap tab:
            const tab = document.querySelector(`a[href="${hash}"]`);
            if (tab && typeof bootstrap !== 'undefined') {
                new bootstrap.Tab(tab).show();
            }
        }
    }
});
</script>

<style>
/* Team logo fallback: show a sport-ball icon when a team logo is missing/broken */
.desktop-image1.team-logo { transition: opacity .25s ease; animation: teamLogoFade .3s ease; }
@keyframes teamLogoFade { from { opacity: 0; } to { opacity: 1; } }
.sport-fallback {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    font-size: 26px;
    line-height: 1;
    vertical-align: middle;
    text-align: center;
    animation: teamLogoFade .3s ease;
}
@media (max-width: 600px) {
    .sport-fallback { width: 34px; height: 34px; font-size: 22px; }
}
</style>
<script>
// Map a game's sport_id / league_id to a sport-ball emoji.
function sportBallEmoji(sport, league) {
    var bySport  = { '1':'🏈', '2':'🏀', '3':'⚾', '4':'🏒', '5':'⚽' }; // FB, BK, BB, HK, Soccer
    var byLeague = { '1':'🏈','2':'🏈','3':'🏀','4':'🏀','8':'🏀','17':'🏀','5':'⚾','7':'🏒','9':'⚽' };
    if (sport  && bySport[String(sport)])   return bySport[String(sport)];
    if (league && byLeague[String(league)]) return byLeague[String(league)];
    return '🏅'; // generic medal as last resort
}
// Replace a broken team-logo <img> with its sport-ball icon (runs from the img's onerror).
function sportLogoFallback(img) {
    if (!img || img.dataset.fbApplied) return;   // guard against error loops
    img.dataset.fbApplied = '1';
    img.onerror = null;
    var span = document.createElement('span');
    span.className = 'sport-fallback';
    span.textContent = sportBallEmoji(img.dataset.sport, img.dataset.league);
    if (img.alt) { span.title = img.alt; span.setAttribute('aria-label', img.alt); }
    if (img.parentNode) { img.parentNode.replaceChild(span, img); }
}
</script>

<!-- betting end -->
@endsection