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

    $tabs = [
        'odds'     => 'Live Odds',
        'weather'  => 'Weather',
        'injuries' => 'Injuries',
        'synopsis' => 'Synopsis',
        'schedule' => 'Schedule',
    ];

    // Schedule is public; everything else needs an account. Locked panels are
    // not just disabled — their contents are never rendered, so the data does
    // not reach a guest's page source.
    $signedIn     = auth()->check();
    $unlockedTabs = $signedIn ? array_keys($tabs) : ['schedule'];
    $isLocked     = fn (string $key) => ! in_array($key, $unlockedTabs, true);

    // Schedule shows this many games per page, arrows step through the rest.
    $schedulePageSize = 3;

    // Words of synopsis shown on the card before "Continue Reading".
    $synopsisPreviewWords = 55;

    // First unlocked tab is the default view.
    $defaultTab = collect(array_keys($tabs))->first(fn ($k) => in_array($k, $unlockedTabs, true))
        ?? array_key_first($tabs);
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

    /* Schedule pager: chevrons either side of one dot per page. */
    .gt-pager {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        padding-top: 8px;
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
</style>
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

    if (key === 'weather') { gtLoadWeather(wrap); }
});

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

<div class="gt-wrap {{ $defaultTab === 'schedule' ? 'gt-on-schedule' : '' }}"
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

        {{-- Live Odds — default view. Row for this team's next upcoming game,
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
                                        {{ $score['away_abbr'] ?: \Illuminate\Support\Str::limit($score['away_name'], 10, '') }}
                                    </td>
                                    @foreach($score['periods'] as $p)<td>{{ $p['away'] }}</td>@endforeach
                                    <td class="gt-score-total">{{ $score['away_score'] }}</td>
                                </tr>
                                <tr class="{{ $score['home_won'] ? 'is-won' : '' }}">
                                    <td class="gt-score-team">
                                        {{ $score['home_abbr'] ?: \Illuminate\Support\Str::limit($score['home_name'], 10, '') }}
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

        {{-- Weather — fetched the first time this tab is opened --}}
        <div class="gt-panel {{ $defaultTab === 'weather' ? 'is-active' : '' }}" data-gt-panel="weather" role="tabpanel">
            @if($isLocked('weather'))
                <p class="gt-empty">Sign in to view weather.</p>
            @else
                <div id="gt-weather-{{ $slug }}" class="text-center">
                    <p class="gt-empty">Loading weather…</p>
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

        {{-- Schedule --}}
        <div class="gt-panel {{ $defaultTab === 'schedule' ? 'is-active' : '' }}" data-gt-panel="schedule" role="tabpanel">
            @if(count($scheduleRows) > 0)
                <div style="overflow-x:auto;">
                    {{-- Rows are all rendered; gtPage() shows one window of
                         $schedulePageSize at a time. --}}
                    <table class="gt-sched" data-gt-page-size="{{ $schedulePageSize }}" data-gt-page="0">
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
                @if(count($scheduleRows) > $schedulePageSize)
                    @php $pageCount = (int) ceil(count($scheduleRows) / $schedulePageSize); @endphp
                    <div class="gt-pager">
                        <button type="button" class="gt-pg" data-gt-page-step="-1" aria-label="Previous games">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <span class="gt-dots" aria-hidden="true">
                            @for($i = 0; $i < $pageCount; $i++)
                                <span class="gt-dot {{ $i === 0 ? 'is-on' : '' }}"></span>
                            @endfor
                        </span>
                        <button type="button" class="gt-pg" data-gt-page-step="1" aria-label="Next games">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                @endif
            @else
                <p class="gt-empty">No schedule available.</p>
            @endif
        </div>

    </div>
</div>
