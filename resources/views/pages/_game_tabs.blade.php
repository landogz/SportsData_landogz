{{--
    Team card tab strip: Weather (default) | Live Odds | Injuries | Synopsis | Score Buzz
    Replaces the separate _game_weather_btn + _game_insights_btn buttons.

    Required : $teamSlug, $teamDisplayName, $teamId
    Optional : $injuries, $margins, $game, $accent (defaults to the Texas orange)

    Weather is the default Options view and auto-fits the box. Fetched on init
    for cards that open on Weather (and again when the tab is clicked).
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

    $tabs = [
        'weather'   => 'Weather',
        'odds'      => 'Live Odds',
        'injuries'  => 'Injuries',
        'synopsis'  => 'Synopsis',
    ];

    // Score Buzz — shared page-wide as $scoreBuzz (grouped by team_id) like
    // $liveOdds. The tab renders a board (Results / By foe / 2026 Slate) from
    // this team's meetings, embedded as JSON and filtered client-side.
    $sbGroup = $scoreBuzz ?? null;
    $sbAll   = $sbGroup
        ? ($sbGroup->get($teamId) ?? $sbGroup->get((string) $teamId) ?? collect())
        : collect();

    $sbBoard = $sbAll->map(fn ($r) => [
        'foe'    => $r->foe_name,
        'date'   => optional($r->game_date)->format('Y-m-d'),
        'line'   => $r->line,
        'ts'     => (int) $r->team_score,
        'fs'     => (int) $r->foe_score,
        'su'     => $r->su,
        'ats'    => $r->ats,
        'oul'    => $r->ou_line,
        'ou'     => $r->ou_ats,
        'played' => (bool) $r->played,
    ])->values();

    // Only surface the Score Buzz tab when this team carries a series.
    if ($sbBoard->isNotEmpty()) {
        $tabs['scorebuzz'] = 'Score Buzz';
    }

    // The schedule/series now lives in the merged card above, so it is no longer
    // a tab here. Everything left needs an account. Locked panels are not just
    // disabled — their contents are never rendered, so the data does not reach a
    // guest's page source.
    $signedIn     = auth()->check();
    $unlockedTabs = $signedIn ? array_keys($tabs) : [];
    $isLocked     = fn (string $key) => ! in_array($key, $unlockedTabs, true);

    // Schedule shows this many games per page, arrows step through the rest.
    $schedulePageSize = 3;

    // Words of synopsis shown on the card before "Continue Reading".
    $synopsisPreviewWords = 55;

    // Prefer Weather as the default Options view (Marc / Magic TLC).
    // Fall back to the first unlocked tab if Weather is locked (guests).
    $defaultTab = in_array('weather', $unlockedTabs, true)
        ? 'weather'
        : (collect(array_keys($tabs))->first(fn ($k) => in_array($k, $unlockedTabs, true))
            ?? array_key_first($tabs));
@endphp

@once
{{-- Pushed to the layout head, not left inline. This partial is
     included once per team card and @once puts the stylesheet in
     whichever card renders first; the live board swaps a card by
     assigning innerHTML, so that one card carrying the rules for
     all of them is a single point of failure - lose it and every
     card's tabs unstyle at once, panels included. --}}
@push('gt-head')
<style>
    /* Merge the SITE/FOE game-log table and the series slider into one card:
       one border round both, inner borders dropped, a divider between them. */
    .foe-merged {
        border: 1px solid #d5dde5;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        margin-bottom: 14px;
    }
    .foe-merged > table { margin: 0 !important; }
    .foe-merged .gt-wrap.gt-series {
        margin: 0 !important;
        border: 0 !important;
        border-top: 1px solid #d5dde5 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }
    /* Series slider spans the full card width (drop the gutter inset) so its
       RVNG column lines up under the game-log table's RVNG above it. */
    .foe-merged .gt-series .gt-body { padding-top: 0 !important; padding-left: 0 !important; padding-right: 0 !important; }
    .foe-merged .gt-series .gt-sched { table-layout: fixed; }
    .foe-merged .gt-series .gt-sched th,
    .foe-merged .gt-series .gt-sched td { padding-left: 8px; padding-right: 8px; }
    .foe-merged .gt-series .gt-sched th:nth-child(1),
    .foe-merged .gt-series .gt-sched td:nth-child(1) { width: auto; }
    .foe-merged .gt-series .gt-sched th:nth-child(2),
    .foe-merged .gt-series .gt-sched td:nth-child(2) { width: 64px; }
    .foe-merged .gt-series .gt-sched th:nth-child(3),
    .foe-merged .gt-series .gt-sched td:nth-child(3) { width: auto; }
    .foe-merged .gt-series .gt-sched th:nth-child(4),
    .foe-merged .gt-series .gt-sched td:nth-child(4) { width: 84px; }
    /* RVNG: 44px last column, centered — matches the game-log RVNG width above. */
    .foe-merged .gt-series .gt-sched th:nth-child(5),
    .foe-merged .gt-series .gt-sched td:nth-child(5) { width: 44px; text-align: center; }
    /* NFL variant: RVNG is the 2nd column (Site/Foe | RVNG | Date | …), lined up
       under the NFL game-log table whose RVNG sits right after Site/Foe. */
    .foe-merged .gt-series--rvng2 .gt-sched th:nth-child(1),
    .foe-merged .gt-series--rvng2 .gt-sched td:nth-child(1) { width: 99px; }
    .foe-merged .gt-series--rvng2 .gt-sched th:nth-child(2),
    .foe-merged .gt-series--rvng2 .gt-sched td:nth-child(2) { width: 45px; text-align: center; }
    .foe-merged .gt-series--rvng2 .gt-sched th:nth-child(3),
    .foe-merged .gt-series--rvng2 .gt-sched td:nth-child(3) { width: 64px; }
    .foe-merged .gt-series--rvng2 .gt-sched th:nth-child(4),
    .foe-merged .gt-series--rvng2 .gt-sched td:nth-child(4) { width: auto; text-align: left; }
    .foe-merged .gt-series--rvng2 .gt-sched th:nth-child(5),
    .foe-merged .gt-series--rvng2 .gt-sched td:nth-child(5) { width: auto; text-align: left; }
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
    /* Options box keeps natural size and top-aligns — except Weather, which
       stretches to fill the Options column so Ian's vane isn't a tiny island. */
    .gt-wrap:not(.gt-series){ align-self: flex-start; width: 100%; }
    .gt-wrap:not(.gt-series).gt-on-weather {
        align-self: stretch;
        display: flex;
        flex-direction: column;
        min-height: 240px;
    }
    .gt-wrap.gt-on-weather .gt-body {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }
    .gt-wrap.gt-on-weather .gt-panel.is-active[data-gt-panel="weather"] {
        display: flex;
        flex: 1 1 auto;
        flex-direction: column;
        min-height: 0;
    }
    .gt-wrap.gt-on-weather [id^="gt-weather-"] {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        min-height: 0;
        width: 100%;
    }
    .gt-wrap.gt-on-weather .gt-wx,
    .gt-wrap.gt-on-weather .gt-wx-empty {
        flex: 1 1 auto;
        min-height: 200px;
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
        padding: 8px 6px 8px;
        min-height: 44px;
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
    /* Locked tabs stay in place so the strip keeps its width, but read as
       unavailable and cannot be focused or clicked. */
    .gt-tab.is-locked,
    .gt-tab.is-locked:hover {
        color: #b3b8bf;
        cursor: default;
        border-bottom-color: transparent;
    }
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
    .gt-wx-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 16px 12px;
        border-radius: 8px;
        background: linear-gradient(160deg, #f2f4f7 0%, #e3e8ee 100%);
        color: #5b6570;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        box-sizing: border-box;
    }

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

    /* Line movement, mirroring the odds board: a caret in front of a value
       that changed on the last refresh. Down from the previous value is
       green, up is red, a change that cannot be ranked is a grey dot.

       Colour rides on the caret only - the figure keeps its own colour, so
       this never competes with the orange and black the scoreboard below
       uses to say who is ahead. The caret is smaller than the value and sits
       just above the baseline, so a row of them reads as annotation rather
       than as more numbers.

       Every rule is scoped under .gt-odds-vals on purpose. The caret sits
       inside a value span, so the panel's own .gt-odds-vals span rule - one
       class and one element - matches it too, and would outrank a bare
       .odds-move-down of one class: the carets came out black at the
       figure's own size. Two classes beats one class plus an element, so
       scoping wins it back without resorting to !important. */
    .gt-odds-vals .odds-move {
        display: inline-block;
        font-size: 8px;
        line-height: 1;
        vertical-align: 1px;
        margin-right: 1px;
        font-weight: 700;
        animation: oddsMoveIn 0.35s ease-out;
    }
    .gt-odds-vals .odds-move-down { color: #16A34A; }
    .gt-odds-vals .odds-move-up   { color: #DC2626; }
    .gt-odds-vals .odds-move-flat { color: #6B7280; }

    @keyframes oddsMoveIn {
        from { opacity: 0; transform: translateY(2px); }
        to   { opacity: 1; transform: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        .gt-odds-vals .odds-move { animation: none; }
    }

    /* Live/final scoreboard under the odds. */
    .gt-score { margin-top: 8px; padding-top: 8px; border-top: 1px solid #e6e6e6; }
    .gt-score-status {
        text-align: center;
        font-family: var(--gt-tab-font);
        font-weight: var(--gt-tab-weight);
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #111;
        margin-bottom: 4px;
    }
    /* The card styles bare `table`; opt out like .gt-sched does. */
    .gt-wrap .gt-score-tbl {
        width: 100% !important;
        min-width: 0 !important;
        margin: 0 !important;
        border: 0 !important;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .gt-score-rot {
        display: inline-block;
        min-width: 2.6em;
        margin-right: 6px;
        font-variant-numeric: tabular-nums;
        color: var(--gt-muted, #8A97A4);
        font-weight: 600;
    }
    .gt-score-tbl th, .gt-score-tbl td {
        font-family: var(--gt-font);
        font-size: 11px;
        text-align: center;
        padding: 2px 1px !important;
        border: 0;
    }
    .gt-score-tbl th { color: #888; font-weight: 400; font-size: 9px; }
    .gt-score-tbl .gt-score-team {
        text-align: left;
        font-weight: 700;
        color: #444;
        width: 32%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .gt-score-tbl .gt-score-total { font-weight: 700; color: #111; }
    /* Winner marked with a caret, matching the scoreboard convention. */
    .gt-score-tbl tr.is-won .gt-score-team::before { content: '\25B8'; margin-right: 3px; color: #111; }
    .gt-score-tbl tr.is-won td { color: #111; }
    @media (min-width: 1440px) { .gt-odds-vals span { font-size: 11px; } .gt-odds-by { font-size: 9px; } }
    @media (max-width: 767px)  { .gt-odds-vals span { font-size: 11px; } .gt-odds-by { font-size: 9px; } }

    /* Synopsis: the 2025 margin-line card — rating + stars, logo, title,
       result badge — over the opening paragraph, ported to card width. */
    .gt-mgn { margin-bottom: 10px; }
    .gt-mgn:last-child { margin-bottom: 0; }
    .gt-mgn-head {
        background: #fff;
        border: 1px solid #e8e9ea;
        border-radius: 8px;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,.05);
        transition: box-shadow .3s ease, transform .3s ease;
    }
    .gt-mgn-head:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,.1);
        transform: translateY(-1px);
    }
    .gt-mgn-rating { display: flex; align-items: center; gap: 4px; flex-shrink: 0; }
    .gt-mgn-num {
        font-weight: 700;
        font-size: 13px;
        color: #2c3e50;
        width: 20px; height: 20px;
        display: flex; align-items: center; justify-content: center;
    }
    .gt-mgn-stars { display: flex; gap: 1px; }
    .gt-mgn-stars i { color: #ffc107; font-size: 11px; }
    .gt-mgn-pass {
        background: #6c757d; color: #fff;
        padding: 2px 7px; border-radius: 12px;
        font-weight: 600; font-size: 10px;
        text-transform: uppercase; letter-spacing: .5px;
    }
    .gt-mgn-logo {
        width: 24px; height: 24px; border-radius: 50%;
        object-fit: cover; border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,.1); flex-shrink: 0;
    }
    .gt-mgn-title {
        flex: 1; min-width: 0;
        font-weight: 600; color: #2c3e50;
        font-size: 12px; line-height: 1.3;
    }
    .gt-mgn-result { width: 20px; height: 20px; flex-shrink: 0; display: flex; align-items: center; }
    .gt-mgn-result img { width: 100%; height: auto; }
    .gt-mgn-body { font-size: 11px; color: #555; line-height: 1.45; text-align: justify; padding: 6px 2px 0; }
    .gt-mgn-body p { margin: 0; }
    .gt-mgn-more {
        appearance: none; -webkit-appearance: none;
        margin-top: 6px;
        font-size: 10px;
        padding: 3px 10px;
        border-radius: 20px;
        font-weight: 500;
        border: 1px solid var(--gt-accent, #C55E18);
        background: transparent;
        color: var(--gt-accent, #C55E18);
        cursor: pointer;
        transition: all .2s ease;
    }
    .gt-mgn-more:hover {
        background: var(--gt-accent, #C55E18);
        color: #fff;
        transform: translateY(-1px);
    }

    /* Theatre spotlight: the page dims to #3a3a3a a beat AFTER the modal
       opens, not with it — same values as the 2025 page fog overlay. */
    .gt-fog {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: #3a3a3a;
        z-index: 1040;
        pointer-events: none;
        opacity: 0;
        transition: opacity 1.5s ease-in-out;
    }
    .gt-fog.is-on { opacity: 1; }

    /* One modal shared by every card. Sits above the fog, and starts with no
       backdrop of its own so the page stays lit for that first second. */
    .gt-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: transparent;
        padding: 24px 16px;
        overflow-y: auto;
    }
    .gt-modal.is-open { display: block; }
    .gt-modal-box {
        background: #fff;
        max-width: 620px;
        margin: 0 auto;
        border-radius: 10px;
        padding: 18px 22px 22px;
        position: relative;
        z-index: 10000;
        box-shadow: 0 12px 40px rgba(0,0,0,.35);
    }

    /* Margin header inside the modal — the 2025 .modal-margin-header. */
    .gt-modal-mgn {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 1px solid #e3e6ea;
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 20px;
        box-shadow: 0 8px 32px rgba(0,0,0,.08);
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .gt-modal-mgn h3 { font-size: 1.6rem; font-weight: 700; color: #2c3e50; margin: 0; }
    .gt-modal-mgn .gt-modal-stars i { color: #ffc107; font-size: 2.2rem; }
    .gt-modal-mgn .gt-modal-logo { width: 56px; height: 56px; border-radius: 50%; object-fit: cover; }
    .gt-modal-mgn .gt-modal-name { flex: 1; min-width: 140px; }
    .gt-modal-mgn .gt-modal-resimg { width: 40px; height: auto; }
    .gt-modal-pass {
        background: #6c757d; color: #fff;
        padding: 4px 10px; border-radius: 12px;
        font-weight: 600; font-size: .8rem;
        text-transform: uppercase; letter-spacing: .5px;
    }
    .gt-modal-head {
        display: flex; align-items: flex-start; justify-content: space-between;
        gap: 12px; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 12px;
    }
    .gt-modal-title { font-weight: 700; font-size: 15px; color: #2c3e50; }
    .gt-modal-x {
        appearance: none; -webkit-appearance: none;
        background: transparent; border: 0; cursor: pointer;
        font-size: 22px; line-height: 1; color: #888; padding: 0 4px;
    }
    .gt-modal-x:hover { color: #222; }
    .gt-modal-body { font-size: 13px; line-height: 1.6; color: #333; text-align: justify; }
    .gt-modal-body p { margin: 0 0 10px; }

    /* Weather, scaled to card width.
       Each condition gets a faded scene behind the readings: a tinted sky plus
       one animated layer. Everything sits under .gt-wx-sky at low opacity so
       the numbers stay the thing you read. */
    .gt-wx {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        padding: 16px 14px 14px;
        isolation: isolate;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 12px;
        box-sizing: border-box;
        width: 100%;
        border: 1px solid rgba(16, 24, 40, 0.1);
        box-shadow: 0 4px 14px rgba(16, 24, 40, 0.08);
    }
    .gt-wx > *:not(.gt-wx-sky) { position: relative; z-index: 1; }
    .gt-wx-sky {
        position: absolute;
        inset: 0;
        z-index: 0;
        opacity: .42;
        -webkit-mask-image: linear-gradient(to bottom,
            rgba(0,0,0,.22) 0%,
            rgba(0,0,0,.5) 40%,
            rgba(0,0,0,.82) 75%,
            rgba(0,0,0,1) 100%);
        mask-image: linear-gradient(to bottom,
            rgba(0,0,0,.22) 0%,
            rgba(0,0,0,.5) 40%,
            rgba(0,0,0,.82) 75%,
            rgba(0,0,0,1) 100%);
        pointer-events: none;
    }
    /* Soft floor — keeps the panel grounded without a heavy band. */
    .gt-wx::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background: linear-gradient(to bottom,
            rgba(0,0,0,0) 50%,
            rgba(0,0,0,.04) 100%);
    }
    .gt-wx--night::after {
        background: linear-gradient(to bottom,
            rgba(0,0,0,0) 45%,
            rgba(0,0,0,.18) 78%,
            rgba(0,0,0,.30) 100%);
    }
    .gt-wx-sky::before,
    .gt-wx-sky::after { content: ''; position: absolute; inset: 0; }

    /* Sunny — warm wash with a slow breathing glow. */
    .gt-wx--sunny { background: linear-gradient(160deg, #fff6e0 0%, #ffe9bd 100%); }
    .gt-wx--sunny .gt-wx-sky::before {
        background: radial-gradient(circle at 78% 18%, rgba(255,193,64,.95) 0%, rgba(255,193,64,0) 42%);
        animation: gtSunPulse 6s ease-in-out infinite;
    }
    @keyframes gtSunPulse { 0%,100% { transform: scale(1); opacity: .85; } 50% { transform: scale(1.12); opacity: 1; } }

    /* Cloudy — two soft banks drifting at different speeds. */
    .gt-wx--cloudy { background: linear-gradient(160deg, #eef2f6 0%, #dbe3ec 100%); }
    .gt-wx--cloudy .gt-wx-sky::before,
    .gt-wx--cloudy .gt-wx-sky::after {
        background:
            radial-gradient(ellipse 60px 22px at 20% 30%, rgba(255,255,255,.95) 0%, rgba(255,255,255,0) 70%),
            radial-gradient(ellipse 80px 26px at 70% 55%, rgba(255,255,255,.85) 0%, rgba(255,255,255,0) 70%);
        animation: gtDrift 22s linear infinite;
    }
    .gt-wx--cloudy .gt-wx-sky::after { animation-duration: 34s; animation-direction: reverse; opacity: .6; }
    @keyframes gtDrift { from { transform: translateX(-18%); } to { transform: translateX(18%); } }

    /* Rain — angled streaks falling over a grey-blue sky. */
    .gt-wx--rain { background: linear-gradient(160deg, #e3e9f0 0%, #c3ced9 100%); }
    .gt-wx--rain .gt-wx-sky::before {
        background-image: repeating-linear-gradient(
            105deg,
            rgba(120,150,180,.55) 0 1px,
            rgba(120,150,180,0) 1px 9px
        );
        animation: gtRain .7s linear infinite;
    }
    @keyframes gtRain { from { background-position: 0 0; } to { background-position: -18px 40px; } }

    /* Storm — darker, with an occasional flash. */
    .gt-wx--storm { background: linear-gradient(160deg, #cdd4dd 0%, #97a3b2 100%); }
    .gt-wx--storm .gt-wx-sky::before {
        background-image: repeating-linear-gradient(
            100deg,
            rgba(70,90,115,.6) 0 1px,
            rgba(70,90,115,0) 1px 8px
        );
        animation: gtRain .5s linear infinite;
    }
    .gt-wx--storm .gt-wx-sky::after {
        background: linear-gradient(180deg, rgba(255,255,255,.9), rgba(255,255,255,0) 55%);
        opacity: 0;
        animation: gtFlash 7s steps(1, end) infinite;
    }
    @keyframes gtFlash {
        0%, 92%, 100% { opacity: 0; }
        93% { opacity: .85; }
        94% { opacity: 0; }
        95% { opacity: .6; }
        96% { opacity: 0; }
    }

    /* Snow — drifting flakes on a pale sky. */
    .gt-wx--snow { background: linear-gradient(160deg, #f4f8fb 0%, #dce7f0 100%); }
    .gt-wx--snow .gt-wx-sky::before {
        background-image:
            radial-gradient(circle at 20% 10%, #fff 1.4px, transparent 1.6px),
            radial-gradient(circle at 62% 30%, #fff 1.6px, transparent 1.8px),
            radial-gradient(circle at 85% 15%, #fff 1.2px, transparent 1.4px);
        background-size: 60px 60px, 80px 80px, 50px 50px;
        animation: gtSnow 9s linear infinite;
    }
    @keyframes gtSnow { from { background-position: 0 -60px, 0 -80px, 0 -50px; } to { background-position: 12px 60px, -14px 80px, 8px 50px; } }

    /* Fog — horizontal haze sliding across. */
    .gt-wx--fog { background: linear-gradient(160deg, #eceff2 0%, #d7dde2 100%); }
    .gt-wx--fog .gt-wx-sky::before {
        background: repeating-linear-gradient(
            180deg,
            rgba(255,255,255,.75) 0 6px,
            rgba(255,255,255,0) 6px 16px
        );
        animation: gtDrift 26s ease-in-out infinite alternate;
    }

    /* Wind — long streaks sweeping through. */
    .gt-wx--wind { background: linear-gradient(160deg, #eef4f2 0%, #d5e2de 100%); }
    .gt-wx--wind .gt-wx-sky::before {
        background: repeating-linear-gradient(
            88deg,
            rgba(255,255,255,.9) 0 2px,
            rgba(255,255,255,0) 2px 22px
        );
        animation: gtWind 3.2s linear infinite;
    }
    @keyframes gtWind { from { background-position: -60px 0; } to { background-position: 60px 0; } }

    /* Night — deep sky with slow twinkle. */
    .gt-wx--night { background: linear-gradient(160deg, #2b3550 0%, #151d30 100%); }
    .gt-wx--night .gt-wx-sky::before {
        background-image:
            radial-gradient(circle at 18% 26%, #fff 1.1px, transparent 1.3px),
            radial-gradient(circle at 54% 14%, #fff 1.4px, transparent 1.6px),
            radial-gradient(circle at 76% 38%, #fff 1px, transparent 1.2px),
            radial-gradient(circle at 88% 12%, #fff 1.2px, transparent 1.4px);
        animation: gtTwinkle 4.5s ease-in-out infinite;
    }
    @keyframes gtTwinkle { 0%,100% { opacity: .55; } 50% { opacity: 1; } }
    .gt-wx--night .gt-wx-temp,
    .gt-wx--night .gt-wx-stat-val { color: #fff; }
    .gt-wx--night .gt-wx-cond { color: #dfe6f2; }
    .gt-wx--night .gt-wx-loc,
    .gt-wx--night .gt-wx-stat-lbl { color: #b6c1d6; }
    .gt-wx--night .gt-wx-stat-ico { color: #93c5fd; }
    .gt-wx--night .gt-wx-stats { border-top-color: rgba(255,255,255,.25); }

    .gt-wx--default { background: linear-gradient(160deg, #f2f4f7 0%, #e3e8ee 100%); }

    /* Dome / indoor — cool blue-gray, reads as climate-controlled not outdoor gray. */
    .gt-wx--dome { background: linear-gradient(160deg, #e8f1f8 0%, #d5e4f0 55%, #c7d8e8 100%); }
    .gt-wx--dome .gt-wx-sky::before {
        background: radial-gradient(circle at 72% 16%, rgba(96, 165, 250, .55) 0%, rgba(96, 165, 250, 0) 48%);
    }

    /* Respect the OS setting: keep the scene, drop the motion. */
    @media (prefers-reduced-motion: reduce) {
        .gt-wx-sky::before, .gt-wx-sky::after { animation: none !important; }
    }

    .gt-wx-top {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
    }
    .gt-wx-icon {
        flex: 0 0 auto;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.72);
        box-shadow: 0 2px 8px rgba(16, 24, 40, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.9);
    }
    .gt-wx--sunny .gt-wx-icon { background: rgba(255, 236, 179, 0.9); }
    .gt-wx--rain .gt-wx-icon,
    .gt-wx--storm .gt-wx-icon { background: rgba(191, 219, 254, 0.9); }
    .gt-wx--cloudy .gt-wx-icon,
    .gt-wx--fog .gt-wx-icon,
    .gt-wx--wind .gt-wx-icon { background: rgba(226, 232, 240, 0.95); }
    .gt-wx--snow .gt-wx-icon { background: rgba(241, 245, 249, 0.95); }
    .gt-wx--dome .gt-wx-icon { background: rgba(186, 230, 253, 0.95); }
    .gt-wx--night .gt-wx-icon {
        background: rgba(51, 65, 85, 0.85);
        border-color: rgba(255, 255, 255, 0.15);
    }
    .gt-wx-icon img {
        width: 34px;
        height: 34px;
        object-fit: contain;
        display: block;
    }
    .gt-wx-copy { min-width: 0; text-align: left; }
    .gt-wx-temp { font-family: var(--gt-font); font-size: 28px; font-weight: 700; color: #111; line-height: 1; }
    .gt-wx-cond { font-size: 12px; color: #555; margin-top: 4px; line-height: 1.3; }

    .gt-wx-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        margin: 0;
        padding: 0;
        border: 0;
        box-shadow: none;
    }
    .gt-wx-stat {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        text-align: center;
        padding: 2px 8px;
        min-width: 0;
    }
    .gt-wx-stat + .gt-wx-stat {
        border-left: 1px solid rgba(16, 24, 40, 0.1);
    }
    .gt-wx-stat-val {
        display: block;
        font-family: var(--gt-font);
        font-size: 14px;
        font-weight: 700;
        color: #111;
        line-height: 1.15;
        min-height: 1.15em;
    }
    .gt-wx-stat-lbl {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-size: 9px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-weight: 600;
        line-height: 1;
    }
    .gt-wx-stat-ico {
        display: inline-flex;
        width: 11px;
        height: 11px;
        color: #64748b;
        flex: 0 0 auto;
    }
    .gt-wx-stat-ico svg { width: 100%; height: 100%; display: block; }

    .gt-wx-loc {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        align-self: center;
        font-size: 11px;
        color: #5b6570;
        margin: 0;
        font-weight: 600;
        line-height: 1.2;
    }
    .gt-wx-loc-ico {
        display: inline-flex;
        width: 12px;
        height: 12px;
        color: #64748b;
        flex: 0 0 auto;
        opacity: .9;
    }
    .gt-wx-loc-ico svg { width: 100%; height: 100%; display: block; }

    .gt-wx-desc {
        margin: 0;
        font-size: 11px;
        line-height: 1.35;
        color: #4b5563;
        text-align: center;
        max-height: 4.2em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        padding-top: 0;
        border-top: 0;
    }
    .gt-wx--night .gt-wx-stat + .gt-wx-stat { border-left-color: rgba(255,255,255,.22); }
    .gt-wx--night .gt-wx-stat-val { color: #fff; }
    .gt-wx--night .gt-wx-stat-lbl,
    .gt-wx--night .gt-wx-loc { color: #b6c1d6; }
    .gt-wx--night .gt-wx-desc { color: #dfe6f2; border: 0; }

    @media (max-width: 480px) {
        .gt-wx {
            padding: 14px 12px 12px;
            gap: 10px;
            border-radius: 8px;
        }
        .gt-wx-icon { width: 48px; height: 48px; }
        .gt-wx-icon img { width: 30px; height: 30px; }
        .gt-wx-temp { font-size: 24px; }
        .gt-wx-cond { font-size: 11px; }
        .gt-wx-stat-val { font-size: 13px; }
        .gt-wx-loc { font-size: 10px; }
    }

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
    /* Inherit thead/tr color so dark team bars get white text, light bars stay dark. */
    .gt-sched th { font-weight: 700; color: inherit; }

    /* Schedule pager: chevrons either side of one dot per page.
       Thin outline breaks white (Marc) — pager strip only; team accent color. */
    .gt-pager {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        margin-top: 8px;
        margin-left: 10px;
        margin-right: 10px;
        padding: 8px 10px;
        border: 1px solid var(--gt-accent, #C55E18);
        border-radius: 10px;
        background: #fff;
        box-sizing: border-box;
        min-height: 44px;
    }
    .gt-pg {
        appearance: none;
        -webkit-appearance: none;
        background: transparent;
        border: 0;
        /* 24px keeps a usable touch target at any tab-label size. */
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        color: var(--gt-accent, #C55E18);
        cursor: pointer;
        border-radius: 50%;
        transition: background-color .15s ease, color .15s ease;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }
    .gt-pg svg { width: 11px; height: 11px; display: block; }
    .gt-pg:hover:not(:disabled) { background: rgba(0, 0, 0, .05); }
    .gt-pg:disabled { color: #cfd4da; cursor: default; }

    .gt-dots {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .gt-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #ddd3cb;
        transition: background-color .15s ease;
    }
    .gt-dot.is-on { background: var(--gt-accent, #C55E18); }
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

    /* ---- Score Buzz board — a board inside the tab ------------------------
       Views (Results / By foe / 2026 Slate) + opponent filter + search, all
       client-side. Inherits the card's --gt-accent. */
    .sbb { padding-top: 2px; }
    .sbb-data { display: none; }
    .sbb-scopes { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 8px; }
    .sbb-scope { appearance: none; border: 0; background: none; cursor: pointer; font-family: inherit; font-weight: 700; font-size: 14px; color: #8a97a5; padding: 2px 0 5px; position: relative; transition: color .12s; }
    .sbb-scope:hover { color: #33404d; }
    .sbb-scope.is-on { color: #1f2a36; }
    .sbb-scope.is-on::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 2.5px; background: var(--gt-accent); border-radius: 3px 3px 0 0; }
    .sbb-search-wrap { margin-left: auto; position: relative; }
    .sbb-search-wrap svg { position: absolute; left: 9px; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; color: #9aa4af; }
    .sbb-search { font-family: inherit; font-size: 13px; color: #1f2a36; background: #f6f8fa; border: 1px solid #d5dde5; border-radius: 8px; padding: 6px 10px 6px 28px; width: 150px; max-width: 46vw; }
    .sbb-search:focus { outline: none; border-color: var(--gt-accent); box-shadow: 0 0 0 3px color-mix(in srgb, var(--gt-accent) 18%, transparent); }
    .sbb-foes { display: flex; gap: 6px; overflow-x: auto; padding-bottom: 8px; margin-bottom: 8px; border-bottom: 1px solid #e6ebf1; scrollbar-width: thin; -webkit-overflow-scrolling: touch; }
    .sbb-foe { flex: 0 0 auto; display: flex; flex-direction: column; align-items: center; gap: 1px; border: 1px solid #d5dde5; background: #f6f8fa; color: #33404d; border-radius: 8px; padding: 4px 9px; cursor: pointer; line-height: 1.1; font-family: inherit; transition: background .12s, border-color .12s, color .12s; }
    .sbb-foe:hover { border-color: var(--gt-accent); }
    .sbb-foe-name { font-size: 11px; font-weight: 700; letter-spacing: .2px; white-space: nowrap; }
    .sbb-foe-rec { font-size: 10px; opacity: .7; }
    .sbb-foe.is-on { background: var(--gt-accent); border-color: var(--gt-accent); color: #fff; }
    .sbb-foe.is-on .sbb-foe-rec { opacity: .9; }
    .sbb-summary { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 12px; margin-bottom: 8px; font-size: 12px; color: #6b7683; }
    .sbb-summary .n { font-weight: 700; color: #1f2a36; }
    .sbb-summary .st { display: inline-flex; align-items: baseline; gap: 4px; }
    .sbb-summary .st b { font-weight: 800; color: #1f2a36; font-variant-numeric: tabular-nums; }
    .sbb-summary .dot { color: #cfd6de; }
    .sbb-body { max-height: 360px; overflow-y: auto; scrollbar-width: thin; }
    .sbb-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 9px; }
    .sbb-ghead { display: flex; align-items: center; gap: 8px; margin: 14px 2px 8px; }
    .sbb-ghead:first-child { margin-top: 2px; }
    .sbb-ghead h4 { margin: 0; font-weight: 800; font-size: 14px; letter-spacing: .3px; text-transform: uppercase; color: #1f2a36; }
    .sbb-ghead .ln { flex: 1; height: 1px; background: #e6ebf1; }
    .sbb-ghead .rc { font-size: 11px; color: #6b7683; font-weight: 600; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .sbb-game { background: #fff; border: 1px solid #e6ebf1; border-radius: 10px; padding: 9px 11px 8px; display: flex; flex-direction: column; gap: 7px; }
    .sbb-game.up { background: color-mix(in srgb, var(--gt-accent) 6%, #fff); border-color: color-mix(in srgb, var(--gt-accent) 30%, #e6ebf1); }
    .sbb-gtop { display: flex; align-items: center; gap: 7px; }
    .sbb-badge { font-size: 10px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; color: #fff; background: var(--gt-accent); border-radius: 5px; padding: 2px 6px; }
    .sbb-when { font-size: 10px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: #8a97a5; }
    .sbb-when.up { color: var(--gt-accent); }
    .sbb-date { margin-left: auto; font-size: 11px; color: #9aa4af; font-weight: 600; font-variant-numeric: tabular-nums; }
    .sbb-team { display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 8px; padding: 2px 3px; border-radius: 6px; }
    .sbb-team.win { background: color-mix(in srgb, var(--gt-accent) 9%, transparent); }
    .sbb-tn { display: flex; align-items: center; gap: 6px; min-width: 0; }
    .sbb-tn .nm { font-weight: 700; font-size: 14px; color: #4a5764; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sbb-team.win .nm { color: #1f2a36; }
    .sbb-tick { width: 5px; display: inline-block; color: transparent; font-weight: 700; }
    .sbb-team.win .sbb-tick { color: var(--gt-accent); }
    .sbb-fav { font-size: 10.5px; font-weight: 700; color: #97a2ad; font-variant-numeric: tabular-nums; }
    .sbb-sc { font-weight: 800; font-size: 17px; color: #4a5764; font-variant-numeric: tabular-nums; min-width: 22px; text-align: right; }
    .sbb-team.win .sbb-sc { color: #1f2a36; }
    .sbb-foot { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; padding-top: 4px; border-top: 1px solid #eef1f4; }
    .sbb-pill { display: inline-flex; align-items: baseline; gap: 4px; font-size: 11px; font-weight: 700; padding: 2px 7px; border-radius: 6px; background: #f2f5f8; color: #4a5764; font-variant-numeric: tabular-nums; }
    .sbb-pill .k { color: #97a2ad; font-size: 9.5px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; }
    .sbb-pill.good { background: #e7f3ec; color: #0f7a4d; }
    .sbb-pill.bad { background: #f6e9eb; color: #b23a48; }
    .sbb-pill.push { background: #f4efdd; color: #8a6d00; }
    .sbb-pill.good .k, .sbb-pill.bad .k, .sbb-pill.push .k { color: inherit; opacity: .7; }
    .sbb-empty { text-align: center; padding: 34px 16px; color: #8a97a5; }
    .sbb-empty b { display: block; font-size: 15px; color: #4a5764; margin-bottom: 3px; }

    /* Dense list view (default) — one line per game to save vertical space. */
    .sbb-list { display: flex; flex-direction: column; border: 1px solid #e6ebf1; border-radius: 10px; overflow: hidden; background: #fff; }
    .sbb-lrow { display: grid; grid-template-columns: minmax(108px, auto) 76px minmax(0, 1fr); align-items: center; gap: 10px; padding: 6px 11px; border-top: 1px solid #eef1f4; }
    .sbb-lrow:first-child { border-top: 0; }
    .sbb-lrow:hover { background: #f8fafc; }
    .sbb-lrow.up { background: color-mix(in srgb, var(--gt-accent) 5%, #fff); }
    .sbb-lhead { display: flex; align-items: center; gap: 7px; min-width: 0; }
    .sbb-ldate { font-size: 11px; color: #9aa4af; font-weight: 600; font-variant-numeric: tabular-nums; }
    .sbb-lscore { font-weight: 700; font-size: 14px; color: #6b7683; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .sbb-lscore b { color: #1f2a36; }
    .sbb-lscore .sep { color: #c0c8d0; margin: 0 1px; }
    .sbb-lscore.win b { color: var(--gt-accent); }
    .sbb-lscore .vs { font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #9aa4af; }
    .sbb-lpills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    @media (max-width: 480px) {
      .sbb-lrow { grid-template-columns: minmax(96px, auto) 64px minmax(0, 1fr); gap: 7px; padding: 6px 9px; }
    }

</style>
@endpush

<script>
/* One delegated handler for every card's tab strip. */
document.addEventListener('click', function (e) {
    var tab = e.target.closest('.gt-tab');
    if (!tab) return;
    // Disabled buttons swallow clicks in most browsers, but not all — and a
    // click can land on the strip itself. Guard explicitly.
    if (tab.disabled || tab.classList.contains('is-locked')) return;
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
    wrap.classList.toggle('gt-on-weather', key === 'weather');

    if (key === 'weather') { gtLoadWeather(wrap); }
});

/* Score Buzz board — a self-contained board inside the tab. Each card's board
   reads its own embedded JSON and keeps its own state in a Map keyed by the
   board element, so many boards can live on one page. */
(function () {
    var STATE = new Map();
    var FOE_DISP = {
        "MICHIGAN":"Michigan","NEBRASKA":"Nebraska","NORTHWESTERN":"Northwestern","OREGON":"Oregon",
        "USC":"USC","INDIANA":"Indiana","MARYLAND":"Maryland","IOWA":"Iowa","ILLINOIS":"Illinois",
        "KENT ST":"Kent St","S CAROLINA":"S Carolina","MIAMI OH":"Miami (OH)"
    };
    function disp(f){ return FOE_DISP[f] || (f ? f.charAt(0) + f.slice(1).toLowerCase() : ''); }
    function esc(s){ return String(s).replace(/[&<>"]/g, function (c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]; }); }
    function fmtMdy(d){ if(!d) return ''; var p = d.split('-'); return (+p[1])+'/'+(+p[2])+'/'+p[0].slice(2); }
    function fmtLine(n){ if(n===null||n===undefined||n==='') return ''; n = +n; return (n>0?'+':'')+n; }
    function rec(w,l,t){ return w+'-'+l+(t?'-'+t:''); }

    function tally(list){
        var w=0,l=0,t=0,aw=0,al=0,at=0,ov=0,un=0,op=0;
        list.forEach(function(g){ if(!g.played) return;
            var su=(g.su||'').toUpperCase(); if(su==='W')w++; else if(su==='L')l++; else if(su)t++;
            var a=(g.ats||'').toUpperCase(); if(a[0]==='W')aw++; else if(a[0]==='L')al++; else if(a)at++;
            var o=(g.ou||'').toUpperCase(); if(o==='O')ov++; else if(o==='U')un++; else if(o)op++;
        });
        return {w:w,l:l,t:t,aw:aw,al:al,at:at,ov:ov,un:un,op:op,n:list.length};
    }

    function gameCard(g, teamName){
        var up = !g.played;
        var osuWin = (g.su||'').toUpperCase()==='W';
        var foeWin = (g.su||'').toUpperCase()==='L';
        var osuLine = (g.line===null||g.line==='') ? null : +g.line;
        var foeLine = osuLine===null ? null : -osuLine;
        function row(name,score,win,line,showScore){
            var fav = (line!==null && line!==0) ? '<span class="sbb-fav">'+fmtLine(line)+'</span>' : '';
            return '<div class="sbb-team'+(win?' win':'')+'"><span class="sbb-tn"><span class="sbb-tick">▸</span>'+
                '<span class="nm">'+esc(name)+'</span>'+fav+'</span>'+
                '<span class="sbb-sc">'+(showScore?score:'—')+'</span></div>';
        }
        var foot;
        if(up){
            foot = '<div class="sbb-foot">'+
                (osuLine!==null&&osuLine!==0 ? '<span class="sbb-pill"><span class="k">Line</span>'+esc(teamName)+' '+fmtLine(osuLine)+'</span>' : '<span class="sbb-pill"><span class="k">Line</span>TBD</span>')+
                (g.oul ? '<span class="sbb-pill"><span class="k">O/U</span>'+g.oul+'</span>' : '')+'</div>';
        } else {
            var a=(g.ats||'').toUpperCase();
            var atsPill = a[0]==='W' ? '<span class="sbb-pill good"><span class="k">ATS</span>Cover</span>'
                        : a[0]==='L' ? '<span class="sbb-pill bad"><span class="k">ATS</span>No cover</span>'
                        : a ? '<span class="sbb-pill push"><span class="k">ATS</span>Push</span>' : '';
            var o=(g.ou||'').toUpperCase();
            var ouPill = o==='O' ? '<span class="sbb-pill good"><span class="k">O/U</span>'+(g.oul||'')+' Over</span>'
                       : o==='U' ? '<span class="sbb-pill bad"><span class="k">O/U</span>'+(g.oul||'')+' Under</span>'
                       : o ? '<span class="sbb-pill push"><span class="k">O/U</span>'+(g.oul||'')+' Push</span>' : '';
            foot = '<div class="sbb-foot"><span class="sbb-pill"><span class="k">Total</span>'+(g.ts+g.fs)+'</span>'+atsPill+ouPill+'</div>';
        }
        return '<div class="sbb-game'+(up?' up':'')+'">'+
            '<div class="sbb-gtop"><span class="sbb-badge">'+esc(disp(g.foe))+'</span>'+
            '<span class="sbb-when'+(up?' up':'')+'">'+(up?'Upcoming':'Final')+'</span>'+
            '<span class="sbb-date">'+fmtMdy(g.date)+'</span></div>'+
            '<div>'+row(teamName, g.ts, osuWin, osuLine, !up)+row(disp(g.foe), g.fs, foeWin, foeLine, !up)+'</div>'+
            foot+'</div>';
    }

    // Dense one-line row (default view). Score reads team–foe, winner bold;
    // the foe sits in the badge, so the team name stays implicit to save width.
    function listRow(g, teamName){
        var up = !g.played;
        var teamWin = (g.su||'').toUpperCase()==='W';
        var osuLine = (g.line===null||g.line==='') ? null : +g.line;
        var score = up
            ? '<span class="vs">vs</span>'
            : (teamWin ? '<b>'+g.ts+'</b><span class="sep">–</span>'+g.fs
                       : g.ts+'<span class="sep">–</span><b>'+g.fs+'</b>');
        var pills;
        if (up){
            pills = (osuLine!==null&&osuLine!==0 ? '<span class="sbb-pill"><span class="k">Line</span>'+fmtLine(osuLine)+'</span>' : '<span class="sbb-pill"><span class="k">Line</span>TBD</span>')+
                    (g.oul ? '<span class="sbb-pill"><span class="k">O/U</span>'+g.oul+'</span>' : '');
        } else {
            var a=(g.ats||'').toUpperCase();
            var atsPill = a[0]==='W' ? '<span class="sbb-pill good"><span class="k">ATS</span>Cover</span>'
                        : a[0]==='L' ? '<span class="sbb-pill bad"><span class="k">ATS</span>No cover</span>'
                        : a ? '<span class="sbb-pill push"><span class="k">ATS</span>Push</span>' : '';
            var o=(g.ou||'').toUpperCase();
            var ouPill = o==='O' ? '<span class="sbb-pill good"><span class="k">O/U</span>'+(g.oul||'')+' Over</span>'
                       : o==='U' ? '<span class="sbb-pill bad"><span class="k">O/U</span>'+(g.oul||'')+' Under</span>'
                       : o ? '<span class="sbb-pill push"><span class="k">O/U</span>Push</span>' : '';
            pills = atsPill+ouPill;
        }
        return '<div class="sbb-lrow'+(up?' up':'')+'">'+
            '<span class="sbb-lhead"><span class="sbb-badge">'+esc(disp(g.foe))+'</span><span class="sbb-ldate">'+fmtMdy(g.date)+'</span></span>'+
            '<span class="sbb-lscore'+(teamWin?' win':'')+'">'+score+'</span>'+
            '<span class="sbb-lpills">'+pills+'</span></div>';
    }
    function listBlock(arr, teamName){
        return '<div class="sbb-list">'+arr.map(function(g){return listRow(g,teamName);}).join('')+'</div>';
    }

    function render(root){
        var s = STATE.get(root);
        var team = s.team;
        var list = s.games.slice();
        if (s.scope === 'slate') list = list.filter(function(g){ return !g.played; });
        else list = list.filter(function(g){ return g.played; });
        if (s.foe !== 'ALL') list = list.filter(function(g){ return g.foe === s.foe; });
        if (s.q){ var q=s.q.toLowerCase(); list = list.filter(function(g){
            return disp(g.foe).toLowerCase().indexOf(q)>=0 || (g.foe||'').toLowerCase().indexOf(q)>=0 ||
                   fmtMdy(g.date).indexOf(q)>=0 || (g.date||'').indexOf(q)>=0; }); }
        list.sort(function(a,b){ return a.date<b.date?1:a.date>b.date?-1:0; });

        var sum = root.querySelector('.sbb-summary');
        var body = root.querySelector('.sbb-body');
        var t = tally(list);
        var scopeName = s.scope==='results'?'Results':s.scope==='byfoe'?'By foe':'2026 Slate';
        if (!list.length){
            sum.innerHTML = '<span class="n">No games</span>';
            body.innerHTML = '<div class="sbb-empty"><b>Nothing on the board</b>No games match this filter — try “All” or clear the search.</div>';
            return;
        }
        if (s.scope==='slate'){
            sum.innerHTML = '<span class="n">'+list.length+' game'+(list.length!==1?'s':'')+'</span><span class="dot">•</span>2026 schedule ahead';
        } else {
            sum.innerHTML = '<span class="n">'+t.n+' game'+(t.n!==1?'s':'')+'</span><span class="dot">•</span>'+(s.foe==='ALL'?scopeName:disp(s.foe))+
                '<span class="dot">•</span><span class="st">SU <b>'+rec(t.w,t.l,t.t)+'</b></span>'+
                '<span class="dot">•</span><span class="st">ATS <b>'+rec(t.aw,t.al,t.at)+'</b></span>'+
                '<span class="dot">•</span><span class="st">O/U <b>'+rec(t.ov,t.un,t.op)+'</b></span>';
        }
        if (s.scope==='byfoe'){
            var html='';
            var order = s.foeOrder.filter(function(f){ return s.foe==='ALL'||f===s.foe; });
            order.forEach(function(f){
                var gs = list.filter(function(g){ return g.foe===f; });
                if (!gs.length) return;
                var m = s.foeMeta[f];
                html += '<div class="sbb-ghead"><h4>'+esc(disp(f))+'</h4><span class="ln"></span>'+
                    '<span class="rc">SU '+rec(m.w,m.l,m.t)+' · ATS '+rec(m.aw,m.al,m.at)+' · O/U '+rec(m.ov,m.un,m.op)+'</span></div>'+
                    listBlock(gs, team);
            });
            body.innerHTML = html;
        } else {
            body.innerHTML = listBlock(list, team);
        }
    }

    function initBoard(root){
        if (STATE.has(root)) return;
        var raw = [];
        try { raw = JSON.parse(root.querySelector('.sbb-data').textContent); } catch (e) { raw = []; }
        var meta = {};
        raw.forEach(function(g){
            var m = meta[g.foe] || (meta[g.foe]={foe:g.foe,sched:null,w:0,l:0,t:0,aw:0,al:0,at:0,ov:0,un:0,op:0});
            if (!g.played && (!m.sched || g.date>m.sched)) m.sched=g.date;
            if (g.played){
                var su=(g.su||'').toUpperCase(); if(su==='W')m.w++; else if(su==='L')m.l++; else if(su)m.t++;
                var a=(g.ats||'').toUpperCase(); if(a[0]==='W')m.aw++; else if(a[0]==='L')m.al++; else if(a)m.at++;
                var o=(g.ou||'').toUpperCase(); if(o==='O')m.ov++; else if(o==='U')m.un++; else if(o)m.op++;
            }
        });
        var order = Object.keys(meta).sort(function(a,b){
            var ka=meta[a].sched||'9999', kb=meta[b].sched||'9999'; return ka<kb?-1:ka>kb?1:0;
        });
        STATE.set(root, { games:raw, foeMeta:meta, foeOrder:order,
            team: root.getAttribute('data-sbb-team') || 'Team', scope:'results', foe:'ALL', q:'' });

        var foesEl = root.querySelector('.sbb-foes');
        var chips = '<button type="button" class="sbb-foe is-on" role="tab" aria-selected="true" data-foe="ALL"><span class="sbb-foe-name">All</span></button>';
        order.forEach(function(f){
            var m = meta[f];
            chips += '<button type="button" class="sbb-foe" role="tab" aria-selected="false" data-foe="'+esc(f)+'">'+
                '<span class="sbb-foe-name">'+esc(disp(f))+'</span>'+
                '<span class="sbb-foe-rec">'+rec(m.w,m.l,m.t)+'</span></button>';
        });
        foesEl.innerHTML = chips;
        render(root);
    }

    function initAll(scope){ (scope || document).querySelectorAll('.sbb[data-sbb]').forEach(initBoard); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function(){ initAll(); });
    else initAll();
    // The board auto-refresh replaces a card's innerHTML, which drops a freshly
    // swapped-in board out of STATE. Expose the initializer so the refresh can
    // re-init just the cards it touched (STATE.has() skips the untouched ones).
    window.__gtSbbInit = initAll;

    document.addEventListener('click', function (e){
        var sc = e.target.closest('.sbb-scope');
        if (sc){ var root=sc.closest('.sbb'); if(!root) return; initBoard(root);
            STATE.get(root).scope = sc.getAttribute('data-scope');
            root.querySelectorAll('.sbb-scope').forEach(function(b){ var on=b===sc; b.classList.toggle('is-on',on); b.setAttribute('aria-selected',on); });
            render(root); return;
        }
        var ch = e.target.closest('.sbb-foe');
        if (ch){ var r=ch.closest('.sbb'); if(!r) return; initBoard(r);
            STATE.get(r).foe = ch.getAttribute('data-foe');
            r.querySelectorAll('.sbb-foe').forEach(function(b){ var on=b===ch; b.classList.toggle('is-on',on); b.setAttribute('aria-selected',on); });
            render(r);
        }
    });
    document.addEventListener('input', function (e){
        var inp = e.target.closest('.sbb-search'); if(!inp) return;
        var root = inp.closest('.sbb'); if(!root) return; initBoard(root);
        STATE.get(root).q = inp.value.trim(); render(root);
    });
})();

/* Schedule paging — one delegated handler for every card's arrows. */
document.addEventListener('click', function (e) {
    var btn = e.target.closest('.gt-pg');
    if (!btn || btn.disabled) return;
    var panel = btn.closest('.gt-panel');
    var table = panel && panel.querySelector('.gt-sched');
    if (!table) return;

    var step = parseInt(btn.getAttribute('data-gt-page-step'), 10) || 0;
    gtRenderPage(table, (parseInt(table.getAttribute('data-gt-page'), 10) || 0) + step);
});

function gtRenderPage(table, page) {
    var rows = table.querySelectorAll('tbody tr');
    var size = parseInt(table.getAttribute('data-gt-page-size'), 10) || 3;
    var last = Math.max(0, Math.ceil(rows.length / size) - 1);

    if (page < 0) { page = 0; }
    if (page > last) { page = last; }
    table.setAttribute('data-gt-page', page);

    var from = page * size;
    rows.forEach(function (row, i) {
        row.style.display = (i >= from && i < from + size) ? '' : 'none';
    });

    var pager = table.closest('.gt-panel').querySelector('.gt-pager');
    if (pager) {
        pager.querySelector('[data-gt-page-step="-1"]').disabled = (page === 0);
        pager.querySelector('[data-gt-page-step="1"]').disabled = (page === last);
        pager.querySelectorAll('.gt-dot').forEach(function (dot, i) {
            dot.classList.toggle('is-on', i === page);
        });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    /* Series pager sits above Options; copy that wrap's team accent onto the card
       so .gt-pager border / chevrons / dots use the same team color. */
    document.querySelectorAll('.gt-wrap:not(.gt-series)').forEach(function (tabs) {
        var accent = (tabs.style.getPropertyValue('--gt-accent') || '').trim();
        if (!accent) {
            accent = (getComputedStyle(tabs).getPropertyValue('--gt-accent') || '').trim();
        }
        if (!accent) return;

        var root = tabs.closest('[data-cfb-team-card], [data-nfl-team-card]') || tabs.parentElement;
        if (root) {
            root.style.setProperty('--gt-accent', accent);
            root.querySelectorAll('.gt-wrap.gt-series, .gt-pager').forEach(function (el) {
                el.style.setProperty('--gt-accent', accent);
            });
        }
    });

    document.querySelectorAll('.gt-sched[data-gt-page-size]').forEach(function (table) {
        gtRenderPage(table, 0);
    });

    // One modal for every card, appended once.
    var modal = document.createElement('div');
    modal.className = 'gt-modal';
    modal.innerHTML =
        '<div class="gt-modal-box" role="dialog" aria-modal="true" aria-labelledby="gt-modal-title">' +
            '<div class="gt-modal-head">' +
                '<div class="gt-modal-title" id="gt-modal-title"></div>' +
                '<button type="button" class="gt-modal-x" aria-label="Close">&times;</button>' +
            '</div>' +
            '<div class="gt-modal-body"></div>' +
        '</div>';
    document.body.appendChild(modal);

    var fog = document.createElement('div');
    fog.className = 'gt-fog';
    document.body.appendChild(fog);
    var fogTimer = null;

    function closeModal() {
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
        clearTimeout(fogTimer);
        fog.classList.remove('is-on');
    }

    /* The 2025 margin header: rating (or PASS), stars, logo, title, result. */
    function gtMarginHeader(btn) {
        var rating = (btn.getAttribute('data-gt-rating') || '').trim();
        var logo = btn.getAttribute('data-gt-logo') || '';
        var resultImg = btn.getAttribute('data-gt-result-img') || '';
        var result = btn.getAttribute('data-gt-result') || '';
        var title = btn.getAttribute('data-gt-syn-title') || '';
        var isPass = /^pass$/i.test(rating);

        var stars = '';
        var n = parseInt(rating, 10) || 0;
        for (var i = 0; i < n; i++) { stars += '<i class="fas fa-star"></i>'; }

        if (logo && logo.indexOf('http') !== 0 && logo.charAt(0) !== '/') { logo = '/' + logo; }

        return '<div class="gt-modal-mgn">' +
            (isPass ? '<span class="gt-modal-pass">PASS</span>' : '<h3>' + rating + '</h3>') +
            (stars ? '<span class="gt-modal-stars">' + stars + '</span>' : '') +
            (logo ? '<img src="' + logo + '" alt="" class="gt-modal-logo">' : '') +
            '<div class="gt-modal-name"><h3>' + title + '</h3></div>' +
            (resultImg ? '<img src="/img/adds/' + resultImg + '" alt="' + result + '" class="gt-modal-resimg">' : '') +
        '</div>';
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.gt-mgn-more');
        if (btn) {
            modal.querySelector('.gt-modal-title').textContent = btn.getAttribute('data-gt-syn-title') || '';
            /* data-gt-synopsis holds escaped markup; the browser has already
               decoded the entities by the time we read the attribute. */
            modal.querySelector('.gt-modal-body').innerHTML =
                gtMarginHeader(btn) +
                (btn.getAttribute('data-gt-synopsis') || '<p>No synopsis available.</p>');
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';

            /* Theatre spotlight: page dims a second after the modal opens. */
            clearTimeout(fogTimer);
            fogTimer = setTimeout(function () {
                if (modal.classList.contains('is-open')) { fog.classList.add('is-on'); }
            }, 1000);
            return;
        }
        // Backdrop or close button.
        if (e.target.closest('.gt-modal-x') || e.target === modal) { closeModal(); }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) { closeModal(); }
    });
});

/* Weather loads for the default Weather tab on init (and again on tab click).
   A page of many cards only fetches for wraps that start on weather or when
   someone opens the tab — no blank "Loading…" forever. */
var GT_WEATHER_URL = @json(url('api/weather'));

function gtLoadWeather(wrap) {
    if (wrap.getAttribute('data-gt-weather-loaded')) return;
    wrap.setAttribute('data-gt-weather-loaded', '1');

    var id   = wrap.getAttribute('data-gt-team-id');
    var name = wrap.getAttribute('data-gt-team-name') || 'this team';
    var box  = document.getElementById(wrap.getAttribute('data-gt-weather-box'));
    if (!id || !box) return;

    fetch(GT_WEATHER_URL + '/' + encodeURIComponent(id), {
        headers: { 'Accept': 'application/json' }
    })
        .then(function (r) {
            if (!r.ok) { throw new Error('HTTP ' + r.status); }
            return r.json();
        })
        .then(function (d) { box.innerHTML = gtWeatherHtml(d, name); })
        .catch(function () {
            box.innerHTML = '<div class="gt-wx-empty">Unable to load weather for ' + gtEsc(name) + '.</div>';
            // Let a later click retry rather than latching the failure.
            wrap.removeAttribute('data-gt-weather-loaded');
        });
}

function gtInitDefaultWeather() {
    document.querySelectorAll('.gt-wrap.gt-on-weather').forEach(function (wrap) {
        gtLoadWeather(wrap);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', gtInitDefaultWeather);
} else {
    gtInitDefaultWeather();
}

function gtEsc(v) {
    return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
}

/* The API returns "°F" / "%" / null when it has no forecast for the date. */
function gtHas(v) {
    if (v == null) return false;
    var s = String(v).trim();
    return s !== '' && s !== '°F' && s !== '%' && s !== 'null';
}

/* Pick a scene from the forecast wording. Order matters: "chance of rain then
   sunny" should read as rain, so the wetter/rougher terms are tested first. */
function gtWeatherScene(forecast, icon) {
    var s = (String(forecast || '') + ' ' + String(icon || '')).toLowerCase();
    var night = /night|\/night\//.test(s);

    if (/dome|controlled weather/.test(s)) return 'dome';
    if (/thunder|tstorm|storm|lightning/.test(s)) return 'storm';
    if (/snow|sleet|flurr|blizzard|ice|wintry/.test(s)) return 'snow';
    if (/rain|shower|drizzle|precip/.test(s))          return 'rain';
    if (/fog|haze|mist|smoke/.test(s))                 return 'fog';
    if (/wind|breez|gust/.test(s))                     return 'wind';
    if (/cloud|overcast/.test(s))                      return night ? 'night' : 'cloudy';
    if (night)                                         return 'night';
    if (/sun|clear|fair|hot/.test(s))                  return 'sunny';

    return 'default';
}

function gtWeatherIsPlaceholder(v) {
    var s = String(v == null ? '' : v).trim().toLowerCase();
    return s === '' || s === 'controlled weather' || s === 'null';
}

function gtWeatherIconSrc(d) {
    return String(d.weatherIcon || '');
}

function gtWxIco(kind) {
    if (kind === 'rain') {
        return '<span class="gt-wx-stat-ico" aria-hidden="true"><svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 1.2c-2.1 2.4-4.6 5.2-4.6 7.6A4.6 4.6 0 0 0 8 15.4a4.6 4.6 0 0 0 4.6-6.6C12.6 6.4 10.1 3.6 8 1.2z"/></svg></span>';
    }
    if (kind === 'wind') {
        return '<span class="gt-wx-stat-ico" aria-hidden="true"><svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M2 6.5h9.2a2.1 2.1 0 1 0-.7-4.1"/><path d="M2 9.5h11a2.2 2.2 0 1 1-.75 4.25"/><path d="M2 12.5h5.5"/></svg></span>';
    }
    if (kind === 'pin') {
        return '<span class="gt-wx-loc-ico" aria-hidden="true"><svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 1.4A4.6 4.6 0 0 0 3.4 6c0 3.4 3.6 7.7 4.3 8.5a.4.4 0 0 0 .6 0C9 13.7 12.6 9.4 12.6 6A4.6 4.6 0 0 0 8 1.4zm0 6.5A1.9 1.9 0 1 1 8 4.1a1.9 1.9 0 0 1 0 3.8z"/></svg></span>';
    }
    return '';
}

function gtWeatherHtml(d, name) {
    var place = [d.city, d.state].filter(gtHas).join(', ');
    var shortF = gtHas(d.shortForecast) ? String(d.shortForecast).trim() : '';
    var detailF = gtHas(d.detailedForecast) ? String(d.detailedForecast).trim() : '';
    var scene = gtWeatherScene(shortF || detailF, d.weatherIcon);
    var isDome = scene === 'dome';

    if (!shortF && !gtHas(d.temperature) && !gtHas(d.windSpeed)) {
        return '<div class="gt-wx-empty">No forecast yet for ' + gtEsc(d.team || name) +
               (place ? ' &middot; ' + gtEsc(place) : '') + '.</div>';
    }

    // Always pair Rain + Wind with matching value-over-label layout.
    var rainVal = (gtHas(d.chanceofrain) && !gtWeatherIsPlaceholder(d.chanceofrain))
        ? String(d.chanceofrain).trim()
        : '—';
    var windVal = '—';
    if (gtHas(d.windSpeed) && !gtWeatherIsPlaceholder(d.windSpeed)) {
        windVal = String(d.windSpeed).trim();
        if (gtHas(d.windDirection) && !gtWeatherIsPlaceholder(d.windDirection)) {
            windVal += ' ' + String(d.windDirection).trim();
        }
    } else if (isDome) {
        windVal = 'Calm';
        if (rainVal === '—') rainVal = '0%';
    }

    var condLabel = shortF;
    if (isDome) {
        condLabel = 'Climate controlled';
    }

    // Skip the bottom bar when it only repeats the subtitle / placeholder.
    var showDetail = detailF !== ''
        && detailF.toLowerCase() !== shortF.toLowerCase()
        && !gtWeatherIsPlaceholder(detailF)
        && !(isDome && /controlled weather/i.test(detailF));

    var iconSrc = gtWeatherIconSrc(d);

    return '<div class="gt-wx gt-wx--' + scene + '">' +
        '<div class="gt-wx-sky" aria-hidden="true"></div>' +
        '<div class="gt-wx-top">' +
            (iconSrc
                ? '<span class="gt-wx-icon" aria-hidden="true"><img src="' + gtEsc(iconSrc) + '" alt=""></span>'
                : '') +
            '<div class="gt-wx-copy">' +
                (gtHas(d.temperature) ? '<div class="gt-wx-temp">' + gtEsc(d.temperature) + '</div>' : '') +
                (condLabel ? '<div class="gt-wx-cond">' + gtEsc(condLabel) + '</div>' : '') +
            '</div>' +
        '</div>' +
        '<div class="gt-wx-stats">' +
            '<div class="gt-wx-stat">' +
                '<span class="gt-wx-stat-val">' + gtEsc(rainVal) + '</span>' +
                '<span class="gt-wx-stat-lbl">' + gtWxIco('rain') + 'Rain</span>' +
            '</div>' +
            '<div class="gt-wx-stat">' +
                '<span class="gt-wx-stat-val">' + gtEsc(windVal) + '</span>' +
                '<span class="gt-wx-stat-lbl">' + gtWxIco('wind') + 'Wind</span>' +
            '</div>' +
        '</div>' +
        (place
            ? '<div class="gt-wx-loc">' + gtWxIco('pin') + gtEsc(place) + '</div>'
            : '') +
        (showDetail ? '<p class="gt-wx-desc">' + gtEsc(detailF) + '</p>' : '') +
    '</div>';
}
</script>
@endonce

<div class="gt-wrap {{ $defaultTab === 'schedule' ? 'gt-on-schedule' : '' }}{{ $defaultTab === 'weather' ? ' gt-on-weather' : '' }}"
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
            @php $locked = $isLocked($key); @endphp
            <button type="button"
                    class="gt-tab {{ $key === $defaultTab ? 'is-active' : '' }} {{ $locked ? 'is-locked' : '' }}"
                    role="tab"
                    aria-selected="{{ $key === $defaultTab ? 'true' : 'false' }}"
                    @if($locked) disabled aria-disabled="true" tabindex="-1" title="Sign in to view" @endif
                    data-gt-tab="{{ $key }}">{{ $label }}</button>
            @if(! $loop->last)<span class="gt-sep" aria-hidden="true">|</span>@endif
        @endforeach
    </div>

    <div class="gt-body">

        {{-- Live Odds — row for this team's next upcoming game,
             picked out of the league-wide set loaded by TeamLiveOdds. --}}
        <div class="gt-panel {{ $defaultTab === 'odds' ? 'is-active' : '' }}" data-gt-panel="odds" role="tabpanel">
            @if($isLocked('odds'))
                <p class="gt-empty">Sign in to view live odds.</p>
            @elseif($odds && ! $odds['live'])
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

                @php $score = $odds['score'] ?? null; @endphp
                @if($score)
                    {{-- Live/final scoreboard for this same game. --}}
                    <div class="gt-score">
                        <div class="gt-score-status">{{ $score['status'] }}</div>
                        <table class="gt-score-tbl">
                            <thead>
                                <tr>
                                    <th></th>
                                    @foreach($score['periods'] as $i => $p)<th>{{ $i + 1 }}</th>@endforeach
                                    <th>T</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="{{ $score['away_won'] ? 'is-won' : '' }}">
                                    <td class="gt-score-team">
@if(!empty($score['away_rot']))<span class="gt-score-rot">{{ $score['away_rot'] }}</span>@endif{{ $score['away_abbr'] ?: \Illuminate\Support\Str::limit($score['away_name'], 10, '') }}
                                    </td>
                                    @foreach($score['periods'] as $p)<td>{{ $p['away'] }}</td>@endforeach
                                    <td class="gt-score-total">{{ $score['away_score'] }}</td>
                                </tr>
                                <tr class="{{ $score['home_won'] ? 'is-won' : '' }}">
                                    <td class="gt-score-team">
@if(!empty($score['home_rot']))<span class="gt-score-rot">{{ $score['home_rot'] }}</span>@endif{{ $score['home_abbr'] ?: \Illuminate\Support\Str::limit($score['home_name'], 10, '') }}
                                    </td>
                                    @foreach($score['periods'] as $p)<td>{{ $p['home'] }}</td>@endforeach
                                    <td class="gt-score-total">{{ $score['home_score'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
            @else
                <p class="gt-empty">No live odds available.</p>
            @endif
        </div>

        {{-- Weather — default Options view; fetched on init when active --}}
        <div class="gt-panel {{ $defaultTab === 'weather' ? 'is-active' : '' }}" data-gt-panel="weather" role="tabpanel">
            @if($isLocked('weather'))
                <p class="gt-empty">Sign in to view weather.</p>
            @else
                <div id="gt-weather-{{ $slug }}">
                    <div class="gt-wx-empty">Loading weather…</div>
                </div>
            @endif
        </div>

        {{-- Injuries --}}
        <div class="gt-panel {{ $defaultTab === 'injuries' ? 'is-active' : '' }}" data-gt-panel="injuries" role="tabpanel">
            @if($isLocked('injuries'))
                <p class="gt-empty">Sign in to view injuries.</p>
            @else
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
            @endif
        </div>

        {{-- Synopsis --}}
        <div class="gt-panel {{ $defaultTab === 'synopsis' ? 'is-active' : '' }}" data-gt-panel="synopsis" role="tabpanel">
            @if($isLocked('synopsis'))
                <p class="gt-empty">Sign in to view synopsis.</p>
            @else
            @forelse($marginRows as $margin)
                @if(!empty($margin['title']) || !empty($margin['synopsis']))
                    @php
                        // Teaser only — the full text lives in the modal. The
                        // opening paragraph alone can run many hundreds of
                        // words, which stretched the card well past the tables
                        // beside it, so it is clipped to a fixed word count.
                        $synopsis = (string) ($margin['synopsis'] ?? '');
                        $firstParagraph = '';
                        $remaining = '';
                        if (preg_match('/<p[^>]*>(.*?)<\/p>/s', $synopsis, $m)) {
                            $firstParagraph = $m[1];
                            $remaining = trim(str_replace($m[0], '', $synopsis));
                        } else {
                            $firstParagraph = $synopsis;
                        }

                        // Decode first: "word&nbsp;word" is one token to
                        // Str::words but two words on screen.
                        $plain = html_entity_decode(strip_tags($firstParagraph), ENT_QUOTES, 'UTF-8');
                        $plain = trim(preg_replace('/\s+/u', ' ', $plain));
                        $preview = \Illuminate\Support\Str::words($plain, $synopsisPreviewWords, '…');
                        $wasClipped = $preview !== $plain;

                        $rating = $margin['rating'] ?? '';
                    @endphp
                    <div class="gt-mgn">
                        <div class="gt-mgn-head">
                            <div class="gt-mgn-rating">
                                @if($rating === 'Pass')
                                    <span class="gt-mgn-pass">PASS</span>
                                @else
                                    <span class="gt-mgn-num">{{ $rating }}</span>
                                    <span class="gt-mgn-stars">
                                        @for($i = 1; $i <= (int) $rating; $i++)<i class="fas fa-star"></i>@endfor
                                    </span>
                                @endif
                            </div>

                            @if(!empty($margin['team_logo']))
                                <img src="{{ $margin['team_logo'] }}" alt="" class="gt-mgn-logo">
                            @endif

                            <div class="gt-mgn-title">{{ $margin['title'] }}</div>

                            @if(!empty($margin['image_display']))
                                <span class="gt-mgn-result">
                                    <img src="/img/adds/{{ $margin['image_display'] }}" alt="{{ $margin['result'] ?? '' }}">
                                </span>
                            @endif
                        </div>

                        <div class="gt-mgn-body"><p>{{ $preview }}</p></div>

                        @if($remaining !== '' || $wasClipped)
                            <button type="button" class="gt-mgn-more"
                                    data-gt-synopsis="{{ htmlspecialchars($synopsis, ENT_QUOTES, 'UTF-8') }}"
                                    data-gt-syn-title="{{ $margin['title'] }}"
                                    data-gt-rating="{{ $rating }}"
                                    data-gt-logo="{{ $margin['team_logo'] ?? '' }}"
                                    data-gt-result="{{ $margin['result'] ?? '' }}"
                                    data-gt-result-img="{{ $margin['image_display'] ?? '' }}">
                                <i class="fas fa-arrow-right"></i> Continue Reading
                            </button>
                        @endif
                    </div>
                @endif
            @empty
                <p class="gt-empty">No synopsis available.</p>
            @endforelse
            @endif
        </div>

        {{-- Score Buzz — a board inside the tab. Three views (Results / By foe /
             2026 Slate) plus an opponent filter and a foe/date search, rendered
             client-side from this team's meetings embedded as JSON. --}}
        <div class="gt-panel {{ $defaultTab === 'scorebuzz' ? 'is-active' : '' }}" data-gt-panel="scorebuzz" role="tabpanel">
            @if($isLocked('scorebuzz'))
                <p class="gt-empty">Sign in to view Score Buzz.</p>
            @elseif($sbBoard->isEmpty())
                <p class="gt-empty">No head-to-head series on file.</p>
            @else
                <div class="sbb" data-sbb data-sbb-team="{{ $teamDisplayName }}">
                    <script type="application/json" class="sbb-data">{!! $sbBoard->toJson() !!}</script>
                    <div class="sbb-scopes" role="tablist" aria-label="Score Buzz view">
                        <button type="button" class="sbb-scope is-on" role="tab" aria-selected="true"  data-scope="results">Results</button>
                        <button type="button" class="sbb-scope"       role="tab" aria-selected="false" data-scope="byfoe">By foe</button>
                        <button type="button" class="sbb-scope"       role="tab" aria-selected="false" data-scope="slate">2026 Slate</button>
                        <label class="sbb-search-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            <input type="search" class="sbb-search" placeholder="Foe or date…" autocomplete="off" aria-label="Search by foe or date">
                        </label>
                    </div>
                    <div class="sbb-foes" role="tablist" aria-label="Opponent"></div>
                    <div class="sbb-summary"></div>
                    <div class="sbb-body"></div>
                </div>
            @endif
        </div>

        {{-- Schedule tab removed: the schedule/series now lives in the merged
             card above (_series_slider). --}}

    </div>
</div>
