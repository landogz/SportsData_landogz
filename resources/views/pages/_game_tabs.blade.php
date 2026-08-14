{{--
    Team card tab strip: Weather | Injuries | Synopsis | Live Odds | Schedule
    Replaces the separate _game_weather_btn + _game_insights_btn buttons.

    Required : $teamSlug, $teamDisplayName, $teamId
    Optional : $injuries, $margins, $games, $accent (defaults to the Texas orange)

    Weather is fetched lazily the first time the card scrolls into view, so a page
    with 30 cards does not fire 30 weather requests on load.
--}}
@php
    $slug   = $teamSlug;
    $accent = $accent ?? '#C55E18';

    // $liveOdds is shared by the page controller (keyed by team_id) rather than
    // passed per card, so no card file needs to know about it.
    $odds = ($liveOdds ?? [])[(string) $teamId] ?? null;

    $injuredPlayers = $injuries['injured_players'] ?? [];
    $marginRows     = $margins ?? [];
    $scheduleRows   = $games   ?? [];

    // Order matters: the first entry is the default view.
    $tabs = [
        'odds'     => 'Live Odds',
        'weather'  => 'Weather',
        'injuries' => 'Injuries',
        'synopsis' => 'Synopsis',
        'schedule' => 'Schedule',
    ];
@endphp

@once
<style>
    .gt-wrap {
        /* Accent bar keeps the page's serif (.nfl-playoff-header-years). */
        --gt-font: 'Times New Roman', Times, serif;
        /* Tab labels match the team name header (.team_name): Poppins 800, upright. */
        --gt-tab-font: Poppins, sans-serif;
        --gt-tab-weight: 800;
        --gt-tab-size: 12px;
        /* Shared column track: the accent bar and the Schedule table use the
           same three widths + gutter so the labels sit over their columns. */
        --gt-col1: 30%;
        --gt-col2: 39%;
        --gt-col3: 31%;
        --gt-gutter: 12px;
        --gt-cell-pad: 6px;
        margin-top: 8px;
        border: 2px solid #111;
        border-radius: 4px;
        background: #fff;
        max-width: 100%;
        min-width: 0;
        box-sizing: border-box;
        overflow: hidden;
    }

    /* Accent bar: SU • ATS • OU YTD | Season Schedule | STANDINGS.
       Belongs to the Schedule view, so it stays hidden until that tab is open. */
    .gt-bar { display: none; }
    .gt-wrap.gt-on-schedule .gt-bar {
        display: grid;
        grid-template-columns: var(--gt-col1) var(--gt-col2) var(--gt-col3);
        align-items: center;
        background: var(--gt-accent, #C55E18);
        padding: 7px var(--gt-gutter);
    }
    .gt-bar span {
        padding-inline: var(--gt-cell-pad);
        /* same treatment as the tab labels */
        font-family: var(--gt-tab-font);
        font-style: normal;
        font-weight: var(--gt-tab-weight);
        font-size: var(--gt-tab-size);
        line-height: 1.1;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .gt-bar .gt-bar-ytd { letter-spacing: .02em; }
    .gt-bar .gt-bar-standings { text-transform: uppercase; }
    .gt-tabs {
        display: flex;
        align-items: center;
        justify-content: center;
        /* all five labels stay on a single row at every card width */
        flex-wrap: nowrap;
        gap: 2px;
        padding: 10px 6px 0;
    }
    .gt-tab {
        appearance: none;
        -webkit-appearance: none;
        background: transparent;
        border: 0;
        padding: 2px 4px 6px;
        cursor: pointer;
        font-family: var(--gt-tab-font);
        font-style: normal;
        font-weight: var(--gt-tab-weight);
        font-size: var(--gt-tab-size);
        line-height: 1.1;
        color: #111;
        white-space: nowrap;
        border-bottom: 3px solid transparent;
        transition: color .15s ease, border-color .15s ease;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }
    .gt-tab:hover { color: var(--gt-accent, #C55E18); }
    .gt-tab.is-active {
        color: #111;
        border-bottom-color: var(--gt-accent, #C55E18);
    }
    .gt-sep {
        font-family: var(--gt-tab-font);
        font-weight: var(--gt-tab-weight);
        color: #111;
        font-size: var(--gt-tab-size);
        padding-bottom: 6px;
        user-select: none;
    }
    /* same gutter as .gt-bar so the columns stay aligned at every breakpoint */
    .gt-body { padding: 10px var(--gt-gutter) var(--gt-gutter); }
    .gt-panel { display: none; }
    .gt-panel.is-active { display: block; }

    .gt-empty { color: #6c757d; font-size: 12px; margin: 0; padding: 10px 0; text-align: center; }

    .gt-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 4px 8px;
        background: #f8f9fa;
        border-left: 3px solid #dc3545;
        border-radius: 3px;
        margin-bottom: 4px;
    }
    .gt-row .gt-name { font-weight: 600; color: #333; font-size: 12px; }
    .gt-row .gt-pos  { color: #666; margin-left: 6px; font-size: 11px; }
    .gt-row .gt-stat { font-size: 11px; font-weight: 600; white-space: nowrap; }

    /* Live Odds: five equal columns, headers over values, with the accent rule
       between them — same shape as the /odds page block. */
    .gt-odds-head, .gt-odds-vals {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        text-align: center;
    }
    .gt-odds-head span {
        font-family: var(--gt-tab-font);
        font-weight: var(--gt-tab-weight);
        font-size: var(--gt-tab-size);
        color: #111;
        line-height: 1.1;
        padding-bottom: 8px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .gt-odds-by {
        text-align: center;
        font-family: var(--gt-font);
        font-size: 11px;
        color: #555;
        padding: 6px 0 5px;
        border-top: 1px solid #e6e6e6;
    }
    .gt-odds-rule {
        height: 2px;
        background: var(--gt-accent, #C55E18);
        margin: 0 auto 8px;
        width: 88%;
    }
    .gt-odds-vals span {
        font-family: var(--gt-font);
        font-size: 13px;
        font-weight: 700;
        color: #111;
        line-height: 1.1;
    }
    .gt-odds-foot {
        margin-top: 8px;
        padding-top: 6px;
        border-top: 1px solid #e6e6e6;
        text-align: center;
        font-size: 10px;
        color: #6c757d;
    }
    .gt-odds-foot span { margin-left: 6px; }
    @media (min-width: 1440px) { .gt-odds-vals span { font-size: 11px; } .gt-odds-by { font-size: 9px; } }
    @media (max-width: 767px)  { .gt-odds-vals span { font-size: 11px; } .gt-odds-by { font-size: 9px; } }

    .gt-syn { border-bottom: 1px solid #eee; padding: 6px 0; }
    .gt-syn:last-child { border-bottom: 0; }
    .gt-syn-title { font-weight: 700; font-size: 12px; color: #222; }
    .gt-syn-text  { font-size: 11px; color: #555; margin: 2px 0 0; line-height: 1.35; }

    /* The team cards style bare `table` (margin:20px auto, border, min-width),
       which would centre and inset this one and break the column alignment.
       Opt out explicitly. */
    .gt-wrap .gt-sched {
        width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
        border: 0 !important;
    }
    .gt-sched { width: 100%; border-collapse: collapse; table-layout: fixed; }
    .gt-sched th, .gt-sched td {
        font-size: 11px;
        padding: 3px var(--gt-cell-pad) !important;
        border-bottom: 1px solid #e6e6e6;
        text-align: left;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .gt-sched th { font-weight: 700; color: #444; }
    /* same track as .gt-bar */
    .gt-sched th:nth-child(1), .gt-sched td:nth-child(1) { width: var(--gt-col1); }
    .gt-sched th:nth-child(2), .gt-sched td:nth-child(2) { width: var(--gt-col2); }
    .gt-sched th:nth-child(3), .gt-sched td:nth-child(3) { width: var(--gt-col3); }

    /* Desktop runs a 4-column grid (~385px cards). The accent bar is the binding
       constraint here, not the tabs: its three labels sit in fixed columns and
       "SU • ATS • OU YTD" truncates above 10px. */
    @media (min-width: 1440px) {
        .gt-wrap {
            --gt-tab-size: 9px;
            --gt-gutter: 8px;
            --gt-cell-pad: 3px;
        }
        .gt-tab { padding: 2px 3px 6px; }
    }
    /* Single 350px column on phones. At 9px the three bar labels need ~333px of
       a 330px table, so the whole set steps down once more. */
    @media (max-width: 767px) {
        .gt-wrap {
            --gt-tab-size: 8px;
            --gt-gutter: 8px;
            --gt-cell-pad: 3px;
        }
        .gt-tab { padding: 2px 3px 6px; }
    }
</style>
<script>
/* One delegated handler for every card's tab strip. */
document.addEventListener('click', function (e) {
    var tab = e.target.closest('.gt-tab');
    if (!tab) return;
    var wrap = tab.closest('.gt-wrap');
    if (!wrap) return;
    var key = tab.getAttribute('data-gt-tab');

    wrap.querySelectorAll('.gt-tab').forEach(function (t) {
        var on = t === tab;
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    wrap.querySelectorAll('.gt-panel').forEach(function (p) {
        p.classList.toggle('is-active', p.getAttribute('data-gt-panel') === key);
    });
    // The accent bar is part of the Schedule view only.
    wrap.classList.toggle('gt-on-schedule', key === 'schedule');

    if (key === 'weather') { gtLoadWeather(wrap); }
});

/* Weather is fetched the first time its tab is opened. Live Odds is the
   default view, so a page of 60+ cards issues no weather requests at all
   until someone actually asks for one. */
function gtLoadWeather(wrap) {
    if (wrap.getAttribute('data-gt-weather-loaded')) return;
    wrap.setAttribute('data-gt-weather-loaded', '1');
    var id   = wrap.getAttribute('data-gt-team-id');
    var name = wrap.getAttribute('data-gt-team-name');
    var box  = wrap.getAttribute('data-gt-weather-box');
    if (typeof loadTeamWeather === 'function' && id && box) {
        loadTeamWeather(parseInt(id, 10), name, box);
    }
}
</script>
@endonce

<div class="gt-wrap"
     style="--gt-accent: {{ $accent }};"
     data-gt-team-id="{{ $teamId }}"
     data-gt-team-name="{{ $teamDisplayName }}"
     data-gt-weather-box="gt-weather-{{ $slug }}">

    <div class="gt-bar">
        <span class="gt-bar-ytd">SU &bull; ATS &bull; OU YTD</span>
        <span class="gt-bar-schedule">Season Schedule</span>
        <span class="gt-bar-standings">Standings</span>
    </div>

    <div class="gt-tabs" role="tablist" aria-label="{{ $teamDisplayName }} game info">
        @foreach($tabs as $key => $label)
            <button type="button"
                    class="gt-tab {{ $loop->first ? 'is-active' : '' }}"
                    role="tab"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    data-gt-tab="{{ $key }}">{{ $label }}</button>
            @if(! $loop->last)<span class="gt-sep" aria-hidden="true">|</span>@endif
        @endforeach
    </div>

    <div class="gt-body">

        {{-- Live Odds — default view. Row for this team's next upcoming game,
             picked out of the league-wide set loaded by TeamLiveOdds. --}}
        <div class="gt-panel is-active" data-gt-panel="odds" role="tabpanel">
            @if($odds && ! $odds['live'])
                {{-- Between game days: point at the next one. --}}
                <p class="gt-empty">
                    Next Live odds will be on
                    {{ \Carbon\Carbon::parse($odds['next_date'])->format('D, M j') }}
                    @if($odds['opponent'])<br>vs {{ $odds['opponent'] }}@endif
                </p>
            @elseif($odds)
                <div class="gt-odds-head">
                    <span>Open</span>
                    <span>Last Hour</span>
                    <span>Current</span>
                    <span>1st Half</span>
                    <span>M Line</span>
                </div>
                <div class="gt-odds-by">ODDS Presented By : Consensus Lines</div>
                <div class="gt-odds-rule"></div>
                <div class="gt-odds-vals">
                    <span>{{ $odds['open']       ?: '—' }}</span>
                    <span>{{ $odds['last_hour']  ?: '—' }}</span>
                    <span>{{ $odds['current']    ?: '—' }}</span>
                    <span>{{ $odds['first_half'] ?: '—' }}</span>
                    <span>{{ $odds['money_line'] ?: '—' }}</span>
                </div>
                @if($odds['opponent'] || $odds['game_date'])
                    <div class="gt-odds-foot">
                        @if($odds['opponent'])vs {{ $odds['opponent'] }}@endif
                        @if($odds['game_date'])
                            <span>{{ \Carbon\Carbon::parse($odds['game_date'])->format('D m/d') }}</span>
                        @endif
                        @if($odds['kickoff'])<span>{{ $odds['kickoff'] }}</span>@endif
                    </div>
                @endif
            @else
                <p class="gt-empty">No live odds available.</p>
            @endif
        </div>

        {{-- Weather — fetched the first time this tab is opened --}}
        <div class="gt-panel" data-gt-panel="weather" role="tabpanel">
            <div id="gt-weather-{{ $slug }}" class="text-center">
                <p class="gt-empty">Loading weather…</p>
            </div>
        </div>

        {{-- Injuries --}}
        <div class="gt-panel" data-gt-panel="injuries" role="tabpanel">
            @forelse($injuredPlayers as $player)
                @php
                    $sc = match($player['status'] ?? '') {
                        'Out'          => '#dc3545',
                        'Doubtful'     => '#ffc107',
                        'Questionable' => '#17a2b8',
                        'Probable'     => '#28a745',
                        default        => '#6c757d',
                    };
                @endphp
                <div class="gt-row">
                    <div>
                        <span class="gt-name">{{ $player['name'] }}</span>
                        <span class="gt-pos">{{ $player['position'] }}</span>
                    </div>
                    <span class="gt-stat" style="color: {{ $sc }};">{{ $player['status'] }}</span>
                </div>
            @empty
                <p class="gt-empty">No current injury reports.</p>
            @endforelse
        </div>

        {{-- Synopsis --}}
        <div class="gt-panel" data-gt-panel="synopsis" role="tabpanel">
            @forelse($marginRows as $margin)
                @if(!empty($margin['title']) || !empty($margin['synopsis']))
                    <div class="gt-syn">
                        <div class="gt-syn-title">{{ $margin['title'] }}</div>
                        @if(!empty($margin['synopsis']))
                            <p class="gt-syn-text">{{ $margin['synopsis'] }}</p>
                        @endif
                    </div>
                @endif
            @empty
                <p class="gt-empty">No synopsis available.</p>
            @endforelse
        </div>

        {{-- Schedule --}}
        <div class="gt-panel" data-gt-panel="schedule" role="tabpanel">
            @if(count($scheduleRows) > 0)
                <div style="overflow-x:auto;">
                    <table class="gt-sched">
                        <thead>
                            <tr><th>Date</th><th>Opponent</th><th>RVNG</th></tr>
                        </thead>
                        <tbody>
                            @foreach($scheduleRows as $g)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($g->event_datetime_input ?? $g->game_date)->format('m/d') }}</td>
                                    <td>{{ $g->team_name }}</td>
                                    <td>{{ $g->rvng ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="gt-empty">No schedule available.</p>
            @endif
        </div>

    </div>
</div>
