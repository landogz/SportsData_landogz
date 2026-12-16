<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;900&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<style>
.picks-shell {
    touch-action: manipulation;
    /* homepage-v2 Results Center — light surfaces, same accent language */
    --ink: #0e1528;
    --panel: #ffffff;
    --panel-2: #f6f7fb;
    --accent: #e83a2c;
    --warm: #ff7a3d;
    --win: #1f9d63;
    --loss: #d64545;
    --bg: #f7f8fc;
    --bg2: #ffffff;
    --bg3: #f6f7fb;
    --card: #ffffff;
    --border: rgba(14, 21, 40, 0.08);
    --border2: rgba(14, 21, 40, 0.14);
    --fill: rgba(14, 21, 40, 0.04);
    --fill2: rgba(14, 21, 40, 0.06);
    --gold: var(--warm);
    --gold2: #ff9a5c;
    --orange: var(--warm);
    --green: var(--win);
    --green2: #1a8a56;
    --teal: var(--warm);
    --red: var(--loss);
    --text: #0e1528;
    --text2: rgba(14, 21, 40, 0.68);
    --text3: rgba(14, 21, 40, 0.55);
    --solo-color: var(--accent);
    --multi-color: var(--warm);
    --radius: 12px;
    --shadow: 0 4px 20px rgba(14, 21, 40, 0.08);
    box-sizing: border-box;
    font-family: 'Barlow', sans-serif;
    background: linear-gradient(180deg, #f7f8fc 0%, #ffffff 42%, #f4f6fb 100%);
    color: var(--text);
    min-height: 60vh;
    line-height: 1.5;
}
.picks-shell *, .picks-shell *::before, .picks-shell *::after { box-sizing: border-box; }
.picks-shell .filters-bar {
    background: rgba(255, 255, 255, 0.92);
    border-bottom: 1px solid var(--border);
    padding: 12px 24px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}
.filters-bar form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; width: 100%; }
.filter-label { font-family: 'Barlow Condensed', sans-serif; font-size: 13px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--text3); white-space: nowrap; }
select.filter-select {
    background: var(--bg3);
    border: 1px solid var(--border2);
    border-radius: 8px;
    color: var(--text);
    font-family: 'Barlow', sans-serif;
    font-size: 13px;
    padding: 7px 28px 7px 12px;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236b7280' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    transition: border-color .2s;
    min-height: 44px;
}
select.filter-select:hover, select.filter-select:focus { border-color: var(--warm); outline: none; }
.btn-filter {
    padding: 7px 18px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .04em;
    cursor: pointer;
    transition: background .2s, box-shadow .2s;
    min-height: 44px;
}
.btn-filter:hover, .btn-filter:focus-visible { background: var(--warm); outline: none; }
.results-count { margin-left: auto; font-size: 12px; color: var(--text3); white-space: nowrap; }
.main { max-width: 1200px; margin: 0 auto; padding: 28px 20px 60px; }
.main:has(.grading-section) { max-width: 1440px; }
.section-head { display: flex; align-items: center; gap: 12px; margin: 32px 0 12px; }
.section-head h2 { font-family: 'Barlow Condensed', sans-serif; font-size: 20px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
.section-title-solo { color: var(--accent); }
.section-title-multi { color: var(--warm); }
.panel-lead {
    margin: 0 0 18px;
    font-size: 14px;
    line-height: 1.45;
    color: var(--text2);
    max-width: 52ch;
}
.picks-shell button,
.picks-shell a.page-tab,
.picks-shell a.btn-cart-link,
.picks-shell .btn-filter {
    cursor: pointer;
}
.section-line { flex: 1; height: 1px; background: var(--border); }
.section-badge { font-family: 'Barlow Condensed', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .1em; padding: 3px 10px; border-radius: 20px; }
.badge-solo {
    background: rgba(232, 58, 44, 0.12);
    color: var(--accent);
    border: 1px solid rgba(232, 58, 44, 0.28);
}
.badge-multi {
    background: rgba(255, 122, 61, 0.12);
    color: var(--warm);
    border: 1px solid rgba(255, 122, 61, 0.28);
}
.cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px; }
.pick-card {
    position: relative;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: border-color .2s, box-shadow .2s;
    box-shadow: var(--shadow);
}
.pick-card:hover { border-color: var(--border2); box-shadow: 0 8px 28px rgba(14, 21, 40, 0.12); }
.pick-card.is-top-play { border-color: rgba(255, 122, 61, 0.35); }
.pick-card.is-multi { border-color: rgba(255, 122, 61, 0.2); }
/* Solo/Multi identity = thin left stripe (accent vs warm) */
.card-stripe {
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    height: auto;
    background: var(--accent);
}
.pick-card.is-multi .card-stripe { background: var(--warm); }
.pick-card.is-top-play .card-stripe { background: linear-gradient(180deg, var(--accent), var(--warm)); }
.card-head { padding: 14px 16px 10px; display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
.expert-info { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 0; }
.expert-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center top;
    background: #fff;
    border: none;
    /* photo → white gap → thick red ring (Marc snowglobe) */
    box-shadow:
        0 0 0 2px #fff,
        0 0 0 5px #9b1c1c,
        0 2px 8px rgba(14, 21, 40, 0.14);
    box-sizing: border-box;
    flex-shrink: 0;
}
.expert-avatar-placeholder {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(145deg, var(--panel-2), var(--panel));
    border: none;
    box-shadow:
        0 0 0 2px #fff,
        0 0 0 5px #9b1c1c,
        0 2px 8px rgba(14, 21, 40, 0.14);
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .04em;
    color: var(--text2);
    flex-shrink: 0;
}
.expert-avatar-placeholder[hidden] { display: none !important; }
.expert-meta { min-width: 0; }
.expert-name { font-family: 'Barlow Condensed', sans-serif; font-size: 15px; font-weight: 700; letter-spacing: .02em; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.expert-sport { font-size: 12px; color: var(--text3); margin-top: 1px; }
.card-badges { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; flex-shrink: 0; }
.ticket-badge { font-family: 'Barlow Condensed', sans-serif; font-size: 10px; font-weight: 700; letter-spacing: .1em; padding: 2px 8px; border-radius: 4px; }
.badge-t-solo {
    background: transparent;
    color: var(--text2);
    border: 1px solid var(--border2);
}
.badge-t-multi {
    background: transparent;
    color: var(--text2);
    border: 1px solid var(--border2);
}
.tplay-badge {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .1em;
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(255, 122, 61, 0.14);
    color: var(--warm);
    border: 1px solid rgba(255, 122, 61, 0.35);
}
.stars { color: var(--warm); font-size: 16px; letter-spacing: 1px; line-height: 1; }
.rating-label { font-family: 'Barlow Condensed', sans-serif; font-size: 11px; font-weight: 600; color: var(--text3); letter-spacing: .06em; text-transform: uppercase; }
.card-body { padding: 4px 16px 12px; flex: 1; display: flex; flex-direction: column; gap: 12px; }
.pick-field { min-width: 0; }
.pick-field-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--text3);
    margin-bottom: 4px;
}
.pick-field-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
}
.pick-field-head .pick-field-label { margin-bottom: 0; }
.grade-at-buy-chip {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: #fff;
    background: linear-gradient(135deg, var(--accent), var(--warm));
    border: 1px solid rgba(255, 122, 61, 0.5);
    white-space: nowrap;
}
.rating-strip {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 8px;
    background: rgba(255, 122, 61, 0.08);
    border: 1px solid rgba(255, 122, 61, 0.28);
}
.rating-type {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--warm);
}
.rating-pending { color: var(--text3); font-size: 14px; }
.pick-title {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.25;
    letter-spacing: .01em;
    color: var(--text);
    margin-bottom: 6px;
}
.pick-title-soft {
    margin: 4px 0 0;
    font-size: 13px;
    font-weight: 600;
    color: var(--text2);
    letter-spacing: .02em;
}
.pick-teaser {
    font-size: 13px;
    color: var(--text2);
    line-height: 1.55;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin: 0;
}
.multi-events { margin-top: 10px; border-top: 1px solid var(--border); padding-top: 10px; }
.multi-event-row { display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: 12px; color: var(--text2); border-bottom: 1px solid var(--fill); }
.multi-event-row:last-child { border-bottom: none; }
.multi-event-row .ev-sport { color: var(--text3); font-size: 11px; width: 34px; flex-shrink: 0; }
.multi-event-row .ev-team { flex: 1; color: var(--text); font-weight: 500; }
.multi-event-row .ev-pick { color: var(--warm); font-size: 11px; }
.timing-row { padding: 8px 16px; display: flex; align-items: center; justify-content: space-between; background: var(--fill); border-top: 1px solid var(--border); font-size: 11px; color: var(--text3); gap: 8px; flex-wrap: wrap; }
.timing-row .t-label { font-weight: 600; letter-spacing: .04em; }
.pick-field-locks {
    padding: 10px 12px;
    border-radius: 8px;
    background: var(--fill);
    border: 1px solid var(--border2);
}
.pick-field-locks .pick-field-head { margin-bottom: 4px; }
.locks-value {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: clamp(16px, 3.5vw, 18px);
    font-weight: 700;
    letter-spacing: .02em;
    color: var(--text);
    line-height: 1.25;
}
.locks-sub {
    margin-top: 4px;
    font-size: 12px;
    color: var(--text2);
}
.expiring-tag {
    color: #fff;
    font-weight: 700;
    font-size: 11px;
    letter-spacing: .04em;
    padding: 3px 8px;
    border-radius: 999px;
    background: var(--loss);
}
.expiring-soon {
    color: #0e1528;
    font-weight: 700;
    font-size: 11px;
    letter-spacing: .04em;
    padding: 3px 8px;
    border-radius: 999px;
    background: var(--warm);
}
.expired-tag {
    color: var(--text2);
    font-weight: 700;
    font-size: 11px;
    padding: 3px 8px;
    border-radius: 999px;
    border: 1px solid var(--border2);
}
.card-buy { padding: 12px 16px 14px; border-top: 1px solid var(--border); display: flex; gap: 8px; }
.btn-buy {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 10px 8px;
    border-radius: 8px;
    text-decoration: none;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: .04em;
    transition: background .2s, border-color .2s, color .2s;
    cursor: pointer;
    gap: 1px;
    min-height: 44px;
    text-align: center;
    -webkit-tap-highlight-color: transparent;
}
/* PAW = secondary outline; Pre-Paid = primary warm accent */
.btn-paw {
    background: transparent;
    color: var(--text);
    border: 1px solid var(--border2);
}
.btn-paw:hover, .btn-paw:focus-visible {
    border-color: var(--border2);
    background: var(--fill);
    outline: none;
}
.btn-paw .buy-label { font-size: 13px; }
.btn-paw .buy-sub { font-size: 11px; opacity: .75; font-weight: 400; color: var(--text2); }
.btn-paw .buy-price {
    font-size: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 3rem;
    min-height: 1.6rem;
    padding: 2px 6px;
    border-radius: 4px;
    border: 1px solid var(--border2);
    background: var(--fill);
}
.btn-prepaid {
    background: linear-gradient(135deg, var(--accent), var(--warm));
    color: #fff;
    border: 1px solid transparent;
}
.btn-prepaid:hover, .btn-prepaid:focus-visible {
    filter: brightness(1.06);
    outline: none;
}
.btn-prepaid .buy-label { font-size: 13px; }
.btn-prepaid .buy-sub { font-size: 11px; opacity: .85; font-weight: 400; }
.btn-prepaid .buy-price {
    font-size: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 3rem;
    min-height: 1.6rem;
    padding: 2px 6px;
    border-radius: 4px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    background: rgba(0, 0, 0, 0.12);
}
.btn-buy .buy-sub {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}
.btn-buy .buy-sub .buy-icon {
    font-size: 11px;
    line-height: 1;
    opacity: .95;
}
.btn-cart-link > i { font-size: 12px; line-height: 1; opacity: .9; }
.empty-state { text-align: center; padding: 48px 20px; color: var(--text3); }
.empty-state .empty-icon { font-size: 48px; margin-bottom: 12px; }
.empty-state p { font-size: 15px; margin: 0; }
.empty-state-action {
    border: 1px dashed var(--border2);
    border-radius: var(--radius);
    background: var(--fill);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}
.empty-title {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: var(--text) !important;
}
.empty-copy { color: var(--text2) !important; max-width: 36ch; }
.empty-state-action .btn-filter { margin-top: 4px; min-width: 200px; }
.err { color: var(--red); padding: 16px; }
.picks-panel[hidden] { display: none !important; }
.filters-bar[hidden] { display: none !important; }
.page-tabs {
    display: flex;
    gap: 0;
    background: var(--panel);
    border-bottom: 1px solid var(--border);
    padding: 0 20px;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.page-tab {
    padding: 14px 18px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--text3);
    text-decoration: none;
    border-bottom: 2px solid transparent;
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
    -webkit-tap-highlight-color: transparent;
}
.page-tab:hover, .page-tab:focus-visible { color: var(--warm); outline: none; }
.page-tab.is-active { color: var(--accent); border-bottom-color: var(--accent); }
.grading-section { width: 100%; }
.grading-section-head { margin-bottom: 16px; }
.grading-section-head h2 { font-family: 'Barlow Condensed', sans-serif; font-size: clamp(22px, 4vw, 28px); font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--text); }
.grading-note { margin-top: 6px; font-size: 14px; color: var(--text2); line-height: 1.5; max-width: 62ch; }
.grading-boot-note {
    margin: 0 0 12px;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid var(--border2);
    background: var(--fill);
    color: var(--text2);
    font-size: 13px;
}
.grading-boot-note.is-error {
    border-color: rgba(214, 69, 69, 0.45);
    color: var(--loss);
    background: rgba(214, 69, 69, 0.1);
}
.grading-boot-note[hidden] { display: none !important; }
.grading-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: flex-end;
    margin-bottom: 16px;
    padding: 14px 16px;
    background: var(--bg2);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}
.grading-filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(132px, 1fr));
    gap: 10px;
    flex: 1;
    min-width: 0;
}
.grading-filter-grid label { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
.grading-filter-grid label > span { font-family: 'Barlow Condensed', sans-serif; font-size: 12px; font-weight: 600; color: var(--text3); text-transform: uppercase; letter-spacing: .08em; }
.grading-filter-grid input,
.grading-filter-grid select {
    background: var(--bg3);
    border: 1px solid var(--border2);
    border-radius: 8px;
    color: var(--text);
    font-family: 'Barlow', sans-serif;
    font-size: 14px;
    padding: 10px 12px;
    min-height: 44px;
    width: 100%;
    transition: border-color .2s, box-shadow .2s;
}
/* Light shell — date picker must match (was color-scheme: dark) */
.grading-filter-grid input[type="date"] { color-scheme: light; }
.grading-filter-grid input:hover,
.grading-filter-grid input:focus,
.grading-filter-grid select:hover,
.grading-filter-grid select:focus {
    border-color: var(--warm);
    outline: none;
    box-shadow: 0 0 0 2px rgba(232, 58, 44, .18);
}
.grading-filter-grid select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%236b7280' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 32px;
}
.grading-filter-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
    flex: 0 0 auto;
}
.grading-filters .btn-filter { flex: 0 0 auto; white-space: nowrap; }
.grading-filters .btn-filter.is-loading {
    opacity: .72;
    pointer-events: none;
    cursor: wait;
}
.btn-filter-ghost {
    padding: 7px 16px;
    min-height: 44px;
    background: transparent;
    color: var(--text2);
    border: 1px solid var(--border2);
    border-radius: 8px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .04em;
    cursor: pointer;
    transition: border-color .2s, color .2s, background .2s;
}
.btn-filter-ghost:hover,
.btn-filter-ghost:focus-visible {
    border-color: var(--warm);
    color: var(--warm);
    background: rgba(232, 58, 44, .06);
    outline: none;
}
.grading-table-scroll-hint {
    display: none;
    margin: 0 0 8px;
    font-size: 12px;
    color: var(--text3);
}
.grading-table-wrap {
    overflow: auto;
    max-height: min(70vh, 880px);
    -webkit-overflow-scrolling: touch;
    overscroll-behavior: contain;
    background: var(--card);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 8px 10px 12px;
    box-shadow: var(--shadow);
}
.grading-table { width: 100% !important; border-collapse: separate; border-spacing: 0; font-size: 13px; }
.grading-table thead th {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text);
    padding: 10px 10px;
    border-bottom: 1px solid var(--border2);
    background: #eef1f7;
    white-space: nowrap;
    position: sticky;
    top: 0;
    z-index: 2;
}
.grading-table tbody td {
    padding: 10px;
    border-bottom: 1px solid var(--fill2);
    color: var(--text);
    vertical-align: middle;
    line-height: 1.35;
}
.grading-table tbody td.grading-col-event {
    min-width: 160px;
    max-width: 280px;
    white-space: normal;
    word-break: break-word;
}
.grading-table tbody tr:nth-child(even) td { background: var(--fill); }
.grading-table tbody tr:hover td { background: rgba(232, 58, 44, .06); }
@media (prefers-reduced-motion: reduce) {
    .grading-table tbody tr:hover td { transition: none; }
}
.grading-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 64px;
    padding: 5px 10px;
    border-radius: 999px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .06em;
    white-space: nowrap;
}
/* Light-mode contrast: use brand win/loss ink, not mint/pink dark-theme colors */
.grading-badge-win { background: rgba(31, 157, 99, .14); color: #166534; border: 1px solid rgba(31, 157, 99, .35); }
.grading-badge-loss { background: rgba(214, 69, 69, .12); color: #b91c1c; border: 1px solid rgba(214, 69, 69, .35); }
.grading-badge-push { background: rgba(255, 122, 61, .14); color: #c2410c; border: 1px solid rgba(255, 122, 61, .35); }
.grading-badge-noplay { background: var(--fill2); color: var(--text2); border: 1px solid var(--border2); }
.grading-badge-pending { background: rgba(255, 122, 61, .12); color: #c2410c; border: 1px solid rgba(255, 122, 61, .28); }
.grading-value-win { color: #166534; font-weight: 600; }
.grading-value-loss { color: #b91c1c; font-weight: 600; }
.grading-value-push { color: #c2410c; font-weight: 600; }
.grading-value-pending { color: var(--text2); }
.grading-profit-win { color: #166534; font-weight: 700; }
.grading-profit-loss { color: #b91c1c; font-weight: 700; }
/* DataTables chrome — light shell (no default CDN stylesheet) */
.grading-section .dataTables_wrapper {
    position: relative;
    color: var(--text2);
    font-size: 13px;
}
.grading-section .dataTables_wrapper.is-loading > table,
.grading-section .dataTables_wrapper.is-loading .grading-table-wrap,
.grading-section .dataTables_wrapper.is-loading .dataTables_scroll {
    opacity: .45;
    pointer-events: none;
}
.grading-dt-toolbar,
.grading-dt-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 4px 2px 12px;
}
.grading-dt-footer { padding: 14px 2px 4px; border-top: 1px solid var(--border); margin-top: 8px; }
.grading-section .dataTables_length,
.grading-section .dataTables_filter { display: flex; align-items: center; gap: 8px; color: var(--text2); }
.grading-section .dataTables_length label,
.grading-section .dataTables_filter label { display: flex; align-items: center; gap: 8px; margin: 0; color: var(--text2); font-size: 13px; }
.grading-section .dataTables_filter input,
.grading-section .dataTables_length select {
    background: var(--bg3);
    border: 1px solid var(--border2);
    color: var(--text);
    border-radius: 8px;
    padding: 8px 12px;
    min-height: 44px;
    font-family: 'Barlow', sans-serif;
    font-size: 13px;
}
.grading-section .dataTables_filter input:focus,
.grading-section .dataTables_length select:focus {
    border-color: var(--warm);
    outline: none;
    box-shadow: 0 0 0 2px rgba(232, 58, 44, .18);
}
.grading-section .dataTables_info { color: var(--text2); font-size: 13px; padding: 4px 0; }
.grading-section .dataTables_paginate { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
.grading-section .dataTables_paginate .paginate_button {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    min-height: 44px;
    padding: 6px 12px !important;
    margin: 0 !important;
    border: 1px solid var(--border2) !important;
    border-radius: 8px !important;
    background: var(--bg3) !important;
    color: var(--text2) !important;
    font-size: 13px !important;
    cursor: pointer;
    transition: border-color .2s, color .2s, background .2s;
}
.grading-section .dataTables_paginate .paginate_button:hover:not(.disabled):not(.current) {
    border-color: var(--warm) !important;
    color: var(--warm) !important;
    background: rgba(232, 58, 44, .08) !important;
}
.grading-section .dataTables_paginate .paginate_button.current {
    background: var(--accent) !important;
    color: #fff !important;
    border-color: var(--accent) !important;
    font-weight: 700;
}
.grading-section .dataTables_paginate .paginate_button.disabled {
    opacity: .4;
    cursor: not-allowed;
}
/* Overlay chip — do not push the table (DT default is a full-width dark strip) */
.grading-section div.dataTables_processing {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    right: auto !important;
    bottom: auto !important;
    width: max-content !important;
    max-width: calc(100% - 32px);
    min-width: 220px;
    height: auto !important;
    margin: 0 !important;
    transform: translate(-50%, -50%);
    z-index: 20;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 22px !important;
    background: #ffffff !important;
    color: #0e1528 !important;
    border: 1px solid rgba(14, 21, 40, 0.14) !important;
    border-radius: 12px !important;
    box-shadow: 0 8px 28px rgba(14, 21, 40, 0.14) !important;
    font-family: 'Barlow', sans-serif !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    line-height: 1.3 !important;
    text-align: center !important;
    letter-spacing: 0 !important;
}
.grading-section div.dataTables_processing[style*="display: none"],
.grading-section div.dataTables_processing[style*="display:none"] {
    display: none !important;
}
.grading-section div.dataTables_processing::before {
    content: '';
    width: 18px;
    height: 18px;
    flex: 0 0 18px;
    border: 2px solid rgba(232, 58, 44, 0.22);
    border-top-color: #e83a2c;
    border-radius: 50%;
    animation: grading-spin .7s linear infinite;
}
@keyframes grading-spin {
    to { transform: rotate(360deg); }
}
@media (prefers-reduced-motion: reduce) {
    .grading-section div.dataTables_processing::before {
        animation: none;
        border-top-color: rgba(232, 58, 44, 0.22);
        background: #e83a2c;
    }
}
.grading-section table.dataTable thead th,
.grading-section table.dataTable thead td { border-bottom: 1px solid var(--border2) !important; }
.grading-section table.dataTable.no-footer { border-bottom: none; }
.grading-section table.dataTable { border-collapse: separate !important; }
.pick-line {
    margin: 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: clamp(18px, 4vw, 22px);
    font-weight: 700;
    letter-spacing: .02em;
    color: var(--accent);
    word-break: break-word;
    line-height: 1.2;
}
/* Tertiary row — never compete with Pre-Paid / PAW */
.card-help-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 4px 16px 14px;
    margin-top: 0;
}
.btn-ask-help,
.btn-cart-link,
.btn-remove {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 44px;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    -webkit-tap-highlight-color: transparent;
}
.btn-ask-help {
    border: none;
    background: transparent;
    color: var(--text3);
    font-weight: 500;
    text-decoration: underline;
    text-decoration-color: transparent;
    text-underline-offset: 3px;
    padding-left: 0;
}
.btn-ask-help:hover,
.btn-ask-help:focus-visible {
    color: var(--text2);
    text-decoration-color: currentColor;
    outline: none;
}
.btn-cart-link {
    color: var(--warm);
    text-decoration: none;
    gap: 6px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    font-size: 12px;
    border: none;
    background: transparent;
}
.btn-cart-link:hover,
.btn-cart-link:focus-visible {
    color: var(--accent);
    outline: none;
}
.btn-cart-link .js-cart-count:not(:empty)::before { content: '('; }
.btn-cart-link .js-cart-count:not(:empty)::after { content: ')'; }
.btn-cart-link[hidden] { display: none !important; }
.btn-remove {
    border: 1px solid rgba(214, 69, 69, 0.35);
    background: rgba(214, 69, 69, 0.1);
    color: var(--loss);
}
.btn-remove:hover, .btn-remove:focus-visible {
    border-color: var(--loss);
    color: #fff;
    background: var(--loss);
    outline: none;
}
.btn-remove:hover i,
.btn-remove:focus-visible i {
    color: #fff;
}
.cart-section .cart-items,
.purchase-section .cart-items { display: flex; flex-direction: column; gap: 10px; }
.cart-item {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: space-between;
    align-items: flex-start;
    padding: 12px 14px;
    border: 1px solid var(--border2);
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 1px 0 rgba(14, 21, 40, 0.04);
}
.cart-item.is-same-spot {
    border-color: rgba(255, 122, 61, 0.45);
    box-shadow: inset 3px 0 0 var(--warm);
}
.cart-item-main { flex: 1 1 200px; min-width: 0; }
.cart-item-side {
    flex: 0 0 auto;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 8px;
}
.same-spot-chip {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 999px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    background: rgba(255, 122, 61, 0.14);
    color: var(--warm);
    border: 1px solid rgba(255, 122, 61, 0.35);
}
.cart-item-title {
    margin: 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: .02em;
    color: var(--ink);
    line-height: 1.2;
}
.cart-item-play {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    gap: 6px 8px;
    margin-top: 8px;
}
.cart-item-play .pick-field-label {
    flex: 0 0 auto;
    margin: 6px 0 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text3);
}
.cart-item-legs { flex: 1 1 160px; min-width: 0; }
.cart-item-legs .delivery-grade-legs {
    margin: 0;
    justify-content: flex-start;
}
.cart-item-legs .delivery-grade-play {
    margin: 0;
    font-size: 16px;
    text-align: left;
    color: var(--accent);
}
.cart-item-legs .delivery-grade-leg {
    font-size: 14px;
    padding: 4px 8px;
}
.cart-item-line { color: var(--accent); font-weight: 600; margin-top: 4px; }
.cart-item-line .pick-field-label {
    display: inline;
    margin: 0 6px 0 0;
    color: var(--text3);
    vertical-align: baseline;
}
.cart-item-meta .grade-at-buy-chip {
    font-size: 9px;
    padding: 2px 8px;
    vertical-align: middle;
}
.cart-bought-at {
    margin-top: 6px;
    font-size: 12px;
    color: var(--text2);
    letter-spacing: .02em;
}
.cart-item-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 8px;
    margin-top: 8px;
    color: var(--ink);
    font-size: 13px;
    font-weight: 600;
    line-height: 1.3;
}
.cart-item-byline { color: var(--ink); }
.cart-pricing-chip {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 999px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    white-space: nowrap;
    border: 1px solid var(--border2);
    background: var(--fill);
    color: var(--text2);
}
.cart-pricing-chip.is-prepaid {
    border-color: rgba(232, 58, 44, 0.3);
    background: rgba(232, 58, 44, 0.1);
    color: var(--accent);
}
.cart-pricing-chip.is-paw {
    border-color: rgba(255, 122, 61, 0.35);
    background: rgba(255, 122, 61, 0.12);
    color: var(--warm);
}
.cart-item-price {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 3.25rem;
    min-height: 2rem;
    padding: 4px 8px;
    border-radius: 4px;
    border: 1px solid rgba(232, 58, 44, 0.3);
    background: rgba(232, 58, 44, 0.08);
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 22px;
    line-height: 1;
    color: var(--ink);
}
.btn-remove i { font-size: 12px; line-height: 1; }
.cart-summary { margin-top: 16px; display: flex; flex-direction: column; gap: 14px; }
.cart-totals {
    padding: 14px 16px;
    border-radius: 10px;
    border: 1px solid var(--border2);
    background: var(--fill);
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.cart-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    font-size: 14px;
    color: var(--text2);
}
.cart-total-row.is-total {
    padding-top: 8px;
    border-top: 1px solid var(--border);
    font-size: 16px;
    color: var(--text);
}
.cart-total-row.is-total strong {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 22px;
    color: var(--accent);
}
/* —— Your Picks delivery (2nd page) —— */
.delivery-section { padding-bottom: 8px; }
.delivery-hero .panel-lead strong { color: var(--accent); font-weight: 700; }
.delivery-picks { display: flex; flex-direction: column; gap: 20px; }
.delivery-card {
    position: relative;
    background: var(--card);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 18px 18px 20px;
    box-shadow: var(--shadow);
    transition: box-shadow .2s, border-color .2s;
}
.delivery-card:hover { box-shadow: 0 8px 28px rgba(14, 21, 40, 0.1); border-color: rgba(232, 58, 44, 0.2); }
.delivery-card.is-cart-preview {
    border-style: dashed;
    border-color: rgba(232, 58, 44, 0.35);
}
.delivery-card.is-cart-preview .delivery-bought-label { color: var(--warm); }
.delivery-card-top {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 16px;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
}
.delivery-card-main {
    flex: 1 1 220px;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.delivery-meta-table {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 8px 12px;
    width: 100%;
    min-width: 0;
    padding: 10px 12px;
    border-radius: 10px;
    background: var(--fill);
    border: 1px solid var(--border);
}
.delivery-meta-table .dm-label {
    display: block;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text2);
}
.delivery-meta-table .dm-value {
    display: block;
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    margin-top: 3px;
    word-break: break-word;
}
.delivery-meta-table .dm-rating {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}
.delivery-rating-chip {
    display: inline-flex;
    align-items: center;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    padding: 2px 8px;
    border-radius: 999px;
    border: 1px solid rgba(255, 122, 61, 0.35);
    background: rgba(255, 122, 61, 0.12);
    color: var(--warm);
    white-space: nowrap;
}
.delivery-grade-line {
    flex: 0 1 260px;
    max-width: 100%;
    margin-left: auto;
    align-self: flex-start;
    text-align: right;
    padding: 10px 12px;
    border-radius: 12px;
    border: 2px solid var(--accent);
    background: linear-gradient(145deg, rgba(232, 58, 44, 0.1), rgba(255, 122, 61, 0.14));
    box-shadow: 0 4px 16px rgba(232, 58, 44, 0.12);
}
.delivery-grade-label {
    display: block;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--accent);
}
.delivery-grade-play {
    display: block;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--ink);
    margin: 6px 0;
    line-height: 1.15;
    overflow-wrap: anywhere;
}
.delivery-grade-legs {
    list-style: none;
    margin: 6px 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: flex-end;
}
.delivery-grade-leg {
    display: inline-flex;
    align-items: center;
    max-width: 100%;
    padding: 6px 10px;
    border-radius: 8px;
    background: #fff;
    border: 1px solid rgba(232, 58, 44, 0.28);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.15;
    color: var(--ink);
    overflow-wrap: anywhere;
}
.delivery-grade-line .grade-at-buy-chip {
    display: inline-flex;
    margin-top: 4px;
}
.delivery-bought {
    display: block;
    font-size: 12px;
    color: var(--text2);
    margin-top: 6px;
    line-height: 1.35;
}
.delivery-bought-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--ink);
    margin-right: 4px;
}
.delivery-title {
    margin: 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: .02em;
    color: var(--ink);
    line-height: 1.15;
}
.delivery-byline-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
    min-width: 0;
}
.delivery-byline {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.35;
}
/* Marc snowglobe: circle photo + white gap + thick red ring */
.upsell-media {
    position: relative;
    flex: 0 0 auto;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    overflow: hidden;
    background: #fff;
    border: none;
    box-sizing: border-box;
    box-shadow:
        0 0 0 2px #fff,
        0 0 0 5px #9b1c1c,
        0 2px 8px rgba(14, 21, 40, 0.12);
}
.delivery-byline-row .upsell-media { width: 52px; height: 52px; }
.upsell-media-img,
.upsell-media-video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    border-radius: 50%;
}
.upsell-media-fallback {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    color: var(--accent);
    background: #fff;
    border: none;
    border-radius: 50%;
    box-sizing: border-box;
    box-shadow:
        0 0 0 2px #fff,
        0 0 0 5px #9b1c1c,
        0 2px 8px rgba(14, 21, 40, 0.12);
    overflow: hidden;
}
.upsell-wl {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 4px;
    font-size: 11px;
    font-weight: 700;
    color: var(--text3);
    letter-spacing: .02em;
}
.delivery-upsell-card .card-head {
    align-items: center;
    gap: 10px;
}
.delivery-analysis {
    padding-top: 12px;
    border-top: 1px solid var(--border);
}
.delivery-analysis h4 {
    margin: 0 0 8px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--text2);
}
.delivery-analysis p {
    margin: 0;
    font-size: 16px;
    line-height: 1.65;
    color: var(--ink);
    max-width: 68ch;
}
.delivery-analysis p.is-clamped {
    display: -webkit-box;
    -webkit-line-clamp: 5;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.delivery-analysis-toggle {
    margin-top: 8px;
    min-height: 44px;
    padding: 0 4px;
    border: none;
    background: transparent;
    color: var(--accent);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    cursor: pointer;
}
.delivery-analysis-toggle:hover,
.delivery-analysis-toggle:focus-visible { color: var(--warm); outline: none; }
.vip-upsell-card {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    justify-content: space-between;
    align-items: center;
    padding: 20px 22px;
    border-radius: var(--radius);
    border: 1px solid rgba(232, 58, 44, 0.22);
    background: linear-gradient(135deg, #fff 0%, #fff7f2 100%);
    box-shadow: var(--shadow);
}
.vip-eyebrow {
    margin: 0 0 4px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--accent);
}
.vip-upsell-copy h3 {
    margin: 0 0 4px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 22px;
    font-weight: 700;
}
.vip-line { margin: 0 0 8px; color: var(--text2); font-size: 14px; }
.vip-price { margin: 0 0 8px; display: flex; flex-wrap: wrap; gap: 8px; align-items: baseline; }
.vip-prepaid {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 30px;
    font-weight: 700;
    color: var(--accent);
}
.vip-retail {
    font-size: 14px;
    color: var(--text3);
    text-decoration: line-through;
}
.vip-note {
    font-size: 12px;
    font-weight: 700;
    color: var(--win);
    text-transform: uppercase;
    letter-spacing: .04em;
}
.vip-upsell-actions {
    display: flex;
    flex-direction: column;
    gap: 4px;
    align-items: flex-start;
}
.vip-upsell-actions .prd-btn-1 {
    text-decoration: none;
    min-width: 180px;
    min-height: 44px;
}
.delivery-subhead {
    margin: 0 0 8px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: var(--text3);
}
/* Delivery: main column + sticky More Plays rail */
.delivery-section { scroll-padding-top: 24px; }
.delivery-layout {
    display: grid;
    grid-template-columns: 1fr;
    grid-template-areas:
        "top"
        "rail"
        "bottom";
    gap: 20px;
    align-items: start;
}
.delivery-main-top { grid-area: top; min-width: 0; }
.delivery-main-bottom { grid-area: bottom; min-width: 0; }
.delivery-rail { grid-area: rail; min-width: 0; }
.delivery-rail-sticky {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.delivery-rail-sticky .purchase-card,
.delivery-rail-sticky .vip-5pack {
    padding: 14px 14px 16px;
}
.delivery-rail-sticky .purchase-card > h3,
.delivery-also-block > h3,
.delivery-more-block > h3 {
    margin: 0 0 4px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: .05em;
    text-transform: uppercase;
    color: var(--ink);
}
.delivery-rail-sticky .cart-note {
    margin: 0 0 10px;
    font-size: 13px;
    line-height: 1.45;
    color: var(--text2);
}
.delivery-also-added.cards-grid,
.delivery-same-sport.cards-grid {
    grid-template-columns: 1fr;
    gap: 8px;
}
.upsell-section > h3 {
    margin: 0 0 2px;
}
.upsell-section .cart-note {
    margin: 0 0 8px;
    font-size: 12px;
    line-height: 1.4;
    color: var(--text2);
}
.rail-section {
    min-width: 0;
}
/* Compact upsell rows — less height under checkout */
.delivery-upsell-card.is-compact {
    display: block;
    padding: 0;
    overflow: visible;
    color: var(--ink);
}
.delivery-upsell-card.is-compact .upsell-compact {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr) auto;
    align-items: center;
    gap: 10px;
    padding: 8px 10px 8px 12px;
    min-width: 0;
}
.delivery-upsell-card.is-compact .upsell-media,
.delivery-upsell-card.is-compact .upsell-media-fallback {
    width: 40px;
    height: 40px;
    border-radius: 50%;
}
.delivery-upsell-card.is-compact .upsell-compact-body {
    min-width: 0;
    flex: 1 1 auto;
}
.delivery-upsell-card.is-compact .upsell-compact-meta {
    display: block;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.3;
    color: var(--ink);
    letter-spacing: .01em;
    white-space: normal;
    overflow: visible;
    word-break: break-word;
}
.delivery-upsell-card.is-compact .upsell-compact-play {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: .02em;
    color: var(--accent);
    line-height: 1.2;
    white-space: normal;
    overflow: visible;
    word-break: break-word;
}
.delivery-upsell-card.is-compact .upsell-compact-rating {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 2px;
}
.delivery-upsell-card.is-compact .upsell-compact-rating .stars {
    font-size: 12px;
    letter-spacing: 0;
    color: var(--warm);
}
.delivery-upsell-card.is-compact .rating-label {
    font-size: 11px;
    color: var(--text2);
}
.delivery-upsell-card.is-compact .card-buy {
    margin: 0;
    padding: 0;
    border: none;
    flex-shrink: 0;
}
.delivery-upsell-card.is-compact .btn-buy {
    flex-direction: row;
    gap: 6px;
    min-height: 40px;
    min-width: 88px;
    padding: 6px 10px;
}
.delivery-upsell-card.is-compact .btn-prepaid .buy-price {
    font-size: 15px;
    line-height: 1;
}
.delivery-upsell-card.is-compact .btn-prepaid .buy-sub {
    font-size: 11px;
    font-weight: 700;
    opacity: 1;
    text-transform: uppercase;
    letter-spacing: .04em;
}
.delivery-upsell-card.is-compact .btn-prepaid .buy-label { display: none; }
.delivery-checkout-block {
    border-color: rgba(232, 58, 44, 0.22);
    background: linear-gradient(180deg, #fff 0%, #fffaf8 100%);
    padding: 16px 16px 18px;
}
.delivery-checkout-block > .checkout-head { margin-bottom: 12px; }
.delivery-checkout-block > h3 { margin: 0; }
.checkout-head {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px 16px;
}
.checkout-head-copy { min-width: 0; flex: 1 1 180px; }
.checkout-head-copy h3 { margin: 0 0 4px; }
.checkout-head-copy .cart-note { margin: 0; }
.checkout-due {
    flex: 0 1 auto;
    min-width: 120px;
    text-align: right;
    padding: 8px 12px;
    border-radius: 4px;
    border: 1px solid rgba(232, 58, 44, 0.28);
    background: rgba(232, 58, 44, 0.08);
}
.checkout-due-label {
    display: block;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text2);
}
.checkout-due-amount {
    display: block;
    margin-top: 2px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 26px;
    font-weight: 700;
    line-height: 1.1;
    color: var(--accent);
}
.checkout-buyer {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    margin: 0 0 12px;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: var(--fill);
}
.checkout-buyer-avatar {
    flex: 0 0 auto;
    width: 40px;
    height: 40px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #fff;
    background: var(--accent);
}
.checkout-buyer-meta {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.checkout-buyer-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.2;
    overflow-wrap: anywhere;
}
.checkout-buyer-ref {
    font-size: 12px;
    font-weight: 600;
    color: var(--text2);
    line-height: 1.3;
    overflow-wrap: anywhere;
}
.checkout-pack-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin: 0 0 12px;
}
/* Spans both tiles: these totals are the board's, not the cart's. */
.checkout-pack-caption {
    grid-column: 1 / -1;
    margin: 0 0 2px;
    color: #64748b;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}
.checkout-pack-tile {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid var(--border2);
    background: #fff;
}
.checkout-pack-tile.is-prepaid {
    border-color: rgba(232, 58, 44, 0.28);
    background: rgba(232, 58, 44, 0.06);
}
.checkout-pack-tile.is-paw {
    border-color: rgba(255, 122, 61, 0.35);
    background: rgba(255, 122, 61, 0.08);
}
.checkout-pack-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text2);
}
.checkout-pack-amount {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 20px;
    font-weight: 700;
    line-height: 1.15;
    color: var(--ink);
}
.checkout-pack-tile.is-prepaid .checkout-pack-amount { color: var(--accent); }
.checkout-pack-tile.is-paw .checkout-pack-amount { color: var(--warm); }
.checkout-cart-lines { margin: 0 0 12px; }
.checkout-empty {
    margin: 0 0 12px;
    padding: 14px 12px;
    border-radius: 10px;
    border: 1px dashed var(--border2);
    background: var(--fill);
    text-align: center;
}
.checkout-empty-title {
    margin: 0 0 4px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: var(--ink);
}
.checkout-empty .cart-note { margin: 0; }
.delivery-checkout-block .checkout-actions {
    gap: 10px;
    margin-top: 0;
}
.delivery-checkout-block .btn-buy {
    display: inline-flex;
    flex-direction: column;
    align-items: stretch;
    justify-content: center;
    gap: 0;
    min-height: 52px;
    padding: 8px 16px;
}
.delivery-checkout-block .btn-buy .buy-row {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.delivery-checkout-block .btn-buy .buy-icon {
    flex: 0 0 auto;
    width: 1.15em;
    font-size: 18px;
    line-height: 1;
    text-align: center;
    opacity: .95;
}
.delivery-checkout-block .btn-buy .buy-copy {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 2px;
    min-width: 0;
}
.delivery-checkout-block .btn-buy .buy-label {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}
.delivery-checkout-block .btn-buy .buy-price {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 20px;
    font-weight: 700;
    line-height: 1;
}
.delivery-checkout-block .btn-buy.is-pay-target {
    box-shadow: 0 0 0 3px rgba(232, 58, 44, 0.35);
}
.delivery-checkout-block .btn-paw.is-pay-target {
    box-shadow: 0 0 0 3px rgba(255, 122, 61, 0.4);
}
.delivery-checkout-block .checkout-actions .btn-filter {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.delivery-checkout-block .checkout-actions .btn-filter .buy-icon {
    font-size: 14px;
    line-height: 1;
    opacity: .85;
}
/* Card details — sits above the checkout buttons, inside the checkout card */
.checkout-card-form {
    border: 1px solid var(--border2);
    border-radius: 10px;
    padding: 12px;
    margin: 0 0 12px;
    background: #fff;
}
.checkout-card-form-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 10px;
}
.checkout-card-form-title {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: var(--text2);
}
.checkout-card-form-badge {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    padding: 2px 8px;
    border-radius: 999px;
    color: #14633f;
    background: rgba(31, 157, 99, .14);
    border: 1px solid rgba(31, 157, 99, .35);
}
.checkout-card-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}
.checkout-field-wide { grid-column: 1 / -1; }
.checkout-field { min-width: 0; display: flex; flex-direction: column; gap: 4px; }
.checkout-field label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text3);
}
.checkout-field input {
    width: 100%;
    min-height: 44px;
    padding: 8px 10px;
    border: 1px solid var(--border2);
    border-radius: 8px;
    background: #fff;
    color: var(--text);
    font-family: 'Barlow', sans-serif;
    font-size: 15px;
    letter-spacing: .02em;
}
.checkout-field input:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(232, 58, 44, .12);
}
.checkout-field input.is-invalid { border-color: var(--loss); }
.checkout-card-error {
    margin: 10px 0 0;
    font-size: 13px;
    line-height: 1.5;
    color: #b02a37;
}
.checkout-card-note {
    margin: 10px 0 0;
    font-size: 12px;
    line-height: 1.5;
    color: var(--text3);
}
/* Final-sale terms. Shown at the pay button, not behind a link. */
.sale-terms {
    margin: 12px 0 0;
    padding: 10px 12px;
    border: 1px solid var(--border2);
    border-left: 3px solid var(--text3);
    border-radius: 8px;
    background: var(--fill);
}
.sale-terms p {
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    color: var(--text2);
}
.sale-terms p + p { margin-top: 6px; }
.sale-terms strong { color: var(--text); font-weight: 600; }
/* A cart is all Pre-Paid or all Pay After Win, so show the rule that applies.
   With an empty cart — or with no JS at all — both lines stay visible, which
   is the safe default: over-disclosure, never silence. */
.js-sale-terms[data-sale-terms="prepaid"] .sale-terms-line.is-paw,
.js-sale-terms[data-sale-terms="paw"] .sale-terms-line.is-prepaid { display: none; }
.js-sale-terms[data-sale-terms="prepaid"] { border-left-color: var(--accent); }
.js-sale-terms[data-sale-terms="paw"] { border-left-color: var(--win); }
.sale-terms-compact { margin-top: 10px; padding: 8px 10px; }
.sale-terms-compact p { font-size: 11.5px; }
@media (max-width: 520px) {
    .checkout-card-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
.delivery-checkout-block .btn-buy:focus-visible,
.delivery-analysis-toggle:focus-visible,
.delivery-report-block summary:focus-visible,
.vip-5pack-join:focus-visible {
    outline: 2px solid var(--accent);
    outline-offset: 2px;
}

/* VIP 5-Pack (marquee left box look — light picks tokens) */
.vip-5pack--picks {
    position: relative;
    background: linear-gradient(160deg, #1a0c1e 0%, #2a1430 55%, #3a1a28 100%);
    border: 1px solid rgba(255, 216, 74, 0.28);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    color: #fff;
    overflow: hidden;
}
.vip-5pack-inner {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
}
.vip-5pack-save {
    position: absolute;
    top: 0;
    right: 0;
    z-index: 1;
    padding: 4px 8px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.22);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .03em;
    color: #ffd84a;
}
.vip-5pack-eyebrow {
    margin: 0 0 2px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: rgba(255, 216, 74, 0.9);
}
.vip-5pack-head { padding-right: 72px; }
.vip-5pack-title {
    margin: 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: #ffd84a;
    line-height: 1.1;
}
.vip-5pack-sub {
    margin: 4px 0 0;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.88);
}
.vip-5pack-pack {
    list-style: none;
    margin: 0;
    padding: 0;
    display: grid;
    /* Rail is ~280–340px — 5 fixed cols crush names; auto-fit keeps thumbs readable */
    grid-template-columns: repeat(auto-fit, minmax(52px, 1fr));
    gap: 6px;
}
.vip-5pack-pack li {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 0;
    text-align: center;
    background: transparent;
    border: none;
    overflow: visible;
}
/* Marc snowglobe: circle photo (white gap + thick red ring) on square price pedestal */
.vip-5pack-media {
    position: relative;
    z-index: 1;
    display: block;
    width: 48px;
    height: 48px;
    margin: 0 auto -14px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    background: #fff;
    border: none;
    box-sizing: border-box;
    box-shadow:
        0 0 0 2px #fff,
        0 0 0 5px #9b1c1c,
        0 2px 8px rgba(0, 0, 0, 0.35);
}
.vip-5pack-media img,
.vip-5pack-media video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
    border-radius: 50%;
}
.vip-5pack-media-fallback {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    color: #9b1c1c;
    background: #fff;
    border-radius: 50%;
}
.vip-5pack-pack-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-end;
    gap: 2px;
    width: 100%;
    min-height: 44px;
    padding: 16px 3px 6px;
    border-radius: 4px;
    background: #140c10;
    border: 1px solid rgba(255, 255, 255, 0.35);
}
.vip-5pack-pack-name {
    font-size: 10px;
    font-weight: 700;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100%;
}
.vip-5pack-pack-price {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 2.4rem;
    min-height: 1.35rem;
    padding: 1px 4px;
    border-radius: 4px;
    border: 1px solid rgba(255, 216, 74, 0.4);
    background: rgba(255, 216, 74, 0.1);
    font-size: 12px;
    font-weight: 800;
    color: #ffd84a;
    line-height: 1;
}
.vip-5pack-included { margin: 0; }
.vip-5pack-included summary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 44px;
    cursor: pointer;
    list-style: none;
    font-size: 13px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.92);
    text-decoration: underline;
    text-underline-offset: 3px;
}
.vip-5pack-included summary::-webkit-details-marker { display: none; }
.vip-5pack-info { width: 14px; height: 14px; flex: 0 0 auto; }
.vip-5pack-included ul {
    list-style: none;
    margin: 0;
    padding: 0 0 2px;
    display: flex;
    flex-wrap: wrap;
    gap: 4px 12px;
    font-size: 12px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.92);
}
.vip-5pack-hero {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 8px;
}
.vip-5pack-hero-price {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 28px;
    font-weight: 700;
    color: #fff;
    line-height: 1;
}
.vip-5pack-retail {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 16px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.8);
}
.vip-5pack-retail s {
    text-decoration: line-through;
    text-decoration-thickness: 2px;
}
.vip-5pack-note {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: #1f9d63;
    background: rgba(31, 157, 99, 0.18);
    padding: 2px 6px;
    border-radius: 4px;
}
.vip-5pack-vip {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0;
    font-size: 13px;
    font-weight: 600;
    color: #fff;
}
.vip-5pack-check { width: 14px; height: 14px; flex: 0 0 auto; color: #ffd84a; }
.vip-5pack-token {
    margin: 0;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: #ffd84a;
}
.vip-5pack-join {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 44px;
    margin-top: 8px;
    padding: 8px 16px;
    border-radius: 12px;
    background: #fff;
    color: #4a1230;
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    font-size: 16px;
    letter-spacing: .04em;
    text-transform: uppercase;
    text-decoration: none;
}
.vip-5pack-join:hover,
.vip-5pack-join:focus-visible {
    background: #ffd84a;
    color: #1a0c1e;
    outline: none;
}
.delivery-upsell-card {
    min-width: 0;
    display: flex;
    flex-direction: column;
}
.delivery-upsell-card .pick-field-block {
    padding: 4px 16px 14px;
    min-width: 0;
}
.delivery-upsell-card .pick-field-label {
    color: var(--text2);
    font-size: 12px;
    letter-spacing: .08em;
}
.delivery-upsell-card .pick-line {
    font-size: clamp(18px, 3.2vw, 22px);
    overflow-wrap: anywhere;
}
.delivery-upsell-card .upsell-rating {
    margin-top: 4px;
    font-size: 13px;
    color: var(--text2);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}
.delivery-upsell-card .card-buy {
    margin-top: auto;
    border-top: 1px solid var(--border);
    border-left: none;
}
.delivery-upsell-card .btn-buy {
    width: 100%;
    min-height: 52px;
    padding: 12px 10px;
    gap: 2px;
}
.delivery-upsell-card .btn-prepaid .buy-sub {
    font-size: 13px;
    opacity: 1;
    font-weight: 600;
}
.delivery-upsell-card:hover { box-shadow: 0 8px 24px rgba(14, 21, 40, 0.1); }
@media (min-width: 992px) {
    .delivery-layout {
        grid-template-columns: minmax(0, 1fr) minmax(300px, 360px);
        grid-template-areas:
            "top rail"
            "bottom rail";
        gap: 24px;
    }
    .delivery-rail-sticky {
        position: sticky;
        /* Clear site chrome so focused CTAs stay visible while scrolling */
        top: max(72px, calc(16px + env(safe-area-inset-top, 0px)));
        max-height: calc(100vh - 88px - env(safe-area-inset-top, 0px) - env(safe-area-inset-bottom, 0px));
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
        padding-bottom: 8px;
        scrollbar-width: thin;
    }
    .delivery-rail-sticky::-webkit-scrollbar { width: 6px; }
    .delivery-rail-sticky::-webkit-scrollbar-thumb {
        background: var(--border2);
        border-radius: 999px;
    }
}
@media (prefers-reduced-motion: reduce) {
    .delivery-rail-sticky { scroll-behavior: auto; }
}
.delivery-report-block summary.report-summary {
    cursor: pointer;
    list-style: none;
    min-height: 44px;
}
.delivery-report-block summary.report-summary::-webkit-details-marker { display: none; }
.delivery-report-block .report-cards.is-visible {
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 12px;
}
.delivery-checkout-block.is-empty-cart .checkout-actions .btn-buy {
    opacity: .72;
    cursor: not-allowed;
}
.delivery-checkout-block.is-empty-cart .checkout-due {
    border-color: var(--border2);
    background: var(--fill);
}
.delivery-checkout-block.is-empty-cart .checkout-due-amount { color: var(--text2); }
.delivery-checkout-block.is-empty-cart.has-delivered .checkout-empty {
    border-style: solid;
    border-color: var(--border);
    background: #fff;
}
.delivery-checkout-block.is-empty-cart.has-delivered .checkout-empty-title {
    color: var(--ink);
}
.delivery-checkout-block.is-empty-cart.has-delivered .checkout-pack-row {
    opacity: .72;
}
.delivery-card-top .delivery-grade-line { flex: 0 1 260px; }
.purchase-dl {
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.purchase-dl > div {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: baseline;
}
.purchase-dl dt {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text3);
    margin: 0;
}
.purchase-dl dd {
    margin: 0;
    color: var(--text);
    font-weight: 600;
    text-align: right;
}
.purchase-price {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--accent);
}
.cart-actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
.cart-actions .btn-buy { width: auto; min-width: 160px; }
.cart-note { color: var(--text2); font-size: 13px; line-height: 1.5; }
.purchase-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.purchase-card {
    border: 1px solid var(--border2);
    border-radius: 10px;
    background: var(--bg2);
    padding: 14px 16px;
}
.purchase-card-spaced { margin-top: 16px; }
.purchase-card h3 {
    margin: 0 0 10px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}
.report-block { padding: 18px 16px 16px; }
.report-head { margin-bottom: 14px; }
.report-lead {
    margin: 0 0 10px;
    font-size: 14px;
    line-height: 1.45;
    color: var(--text2);
}
.report-legend {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.report-legend li {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    min-height: 32px;
    padding: 4px 10px;
    border-radius: 8px;
    background: var(--fill);
    border: 1px solid var(--border);
    font-size: 12px;
    color: var(--text2);
}
.report-legend-key {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--warm);
}
.report-empty {
    margin: 0;
    padding: 14px 12px;
    text-align: center;
    color: var(--text2);
    font-size: 14px;
    line-height: 1.45;
    border: 1px dashed var(--border2);
    border-radius: 8px;
    background: var(--fill);
}
.report-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid var(--border2);
    border-radius: 10px;
}
.report-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    min-width: 420px;
}
.report-table th,
.report-table td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--border);
    text-align: left;
    vertical-align: middle;
}
.report-table tbody tr:last-child td { border-bottom: none; }
.report-table tbody tr:nth-child(even) td { background: var(--fill); }
.report-table th {
    font-family: 'Barlow Condensed', sans-serif;
    color: var(--text2);
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    background: var(--fill);
    white-space: nowrap;
}
.report-capper {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.report-avatar,
.report-avatar-fallback {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    flex-shrink: 0;
    border: 2px solid var(--border2);
}
.report-avatar { object-fit: cover; object-position: center top; background: var(--bg3); }
.report-avatar-fallback {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, var(--panel-2), var(--panel));
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 12px;
    font-weight: 700;
    color: var(--text2);
}
.report-avatar-fallback[hidden] { display: none !important; }
.report-capper-name {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: .02em;
    color: var(--text);
}
.report-stat {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--text);
}
.report-stat.is-win { color: var(--win); }
.report-stat.is-zero { color: var(--text3); }
.report-gbi { font-weight: 600; color: var(--text); }
.report-gbi-chip {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--warm);
    background: rgba(255, 122, 61, 0.12);
    border: 1px solid rgba(255, 122, 61, 0.35);
    white-space: nowrap;
}
.report-cards { display: none; gap: 10px; flex-direction: column; }
.report-card {
    padding: 12px 14px;
    border: 1px solid var(--border2);
    border-radius: 10px;
    background: var(--fill);
}
.report-card-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
    margin: 12px 0 0;
}
.report-card-stats dt {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text3);
    margin-bottom: 2px;
}
.report-card-stats dd { margin: 0; }
.picks-notify-card {
    border: 1px solid rgba(14, 21, 40, .12) !important;
    border-radius: 12px !important;
    background: #ffffff !important;
    color: #0e1528 !important;
}
.picks-notify-title { font-family: 'Barlow Condensed', sans-serif !important; letter-spacing: .04em; color: #0e1528 !important; }
.picks-notify-body { font-size: 14px !important; line-height: 1.45 !important; color: rgba(14, 21, 40, 0.68) !important; }
.picks-notify-card .swal2-confirm {
    background: linear-gradient(135deg, #e83a2c, #ff7a3d) !important;
    border: none !important;
    color: #fff !important;
    min-height: 44px !important;
    border-radius: 8px !important;
    font-family: 'Barlow Condensed', sans-serif !important;
    font-weight: 700 !important;
}
.picks-notify-card .swal2-cancel {
    background: transparent !important;
    border: 1px solid rgba(14, 21, 40, .18) !important;
    color: #0e1528 !important;
    min-height: 44px !important;
    border-radius: 8px !important;
}
.swal2-toast {
    border: 1px solid rgba(14, 21, 40, .12) !important;
    border-radius: 10px !important;
    background: #ffffff !important;
    color: #0e1528 !important;
}
.swal2-toast.swal2-icon-success { border-color: rgba(31, 157, 99, .45) !important; }
/* —— Peredion-inspired bet slip (navy homepage-v2) —— */
.picks-bet-slip {
    background: var(--panel);
    border: 1px solid var(--border2);
    border-radius: 12px 12px 0 0;
    overflow: hidden;
    box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.35);
}
.picks-bet-slip--floating {
    position: fixed;
    /* leave room for layout #button (back-to-top) at right:30px */
    right: max(90px, calc(env(safe-area-inset-right) + 70px));
    bottom: 0;
    z-index: 120;
    width: min(330px, calc(100vw - 110px));
    max-height: min(70vh, 560px);
    max-height: min(70dvh, 560px);
    display: flex;
    flex-direction: column;
    touch-action: manipulation;
    padding-bottom: env(safe-area-inset-bottom);
    /* Keep the drawer from covering pick cards / Cart (1) on short viewports */
}
.picks-bet-slip--floating.is-collapsed {
    max-height: none;
}
.picks-bet-slip--floating .bet-slip-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    overscroll-behavior: contain;
}
.picks-bet-slip--floating[hidden] { display: none !important; }
/* Keep back-to-top beside the slip, not on top of it */
body:has(.picks-bet-slip--floating:not([hidden])) #button {
    right: 20px;
    bottom: 12px;
    z-index: 125;
}
.picks-bet-slip--panel {
    position: relative;
    width: 100%;
    max-width: 420px;
    margin: 0 auto;
    border-radius: 12px;
    box-shadow: none;
}
.bet-slip-header {
    width: 100%;
    min-height: 50px;
    padding: 0 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    border: none;
    cursor: pointer;
    text-align: left;
    color: #fff;
    background: linear-gradient(144deg, #1a2744 0%, #e83a2c 120%);
    position: relative;
}
.bet-slip-header-icon { display: flex; flex-shrink: 0; }
.bet-slip-header-text {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}
.slip-quantity-badge {
    min-width: 22px;
    height: 20px;
    padding: 0 7px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 700;
    line-height: 20px;
    text-align: center;
    background: linear-gradient(135deg, #e83a2c, #ff7a3d);
    color: #fff;
}
.slip-quantity-badge.is-pulse {
    animation: slip-badge-pulse .35s ease 2;
}
@keyframes slip-badge-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.18); }
}
.bet-slip-chevron {
    margin-left: auto;
    width: 10px;
    height: 10px;
    border-right: 2px solid #fff;
    border-bottom: 2px solid #fff;
    transform: rotate(45deg);
    transition: transform .2s ease;
}
.picks-bet-slip.is-collapsed .bet-slip-chevron { transform: rotate(-135deg); }
.picks-bet-slip.is-collapsed .bet-slip-body { display: none; }
.bet-slip-body { background: var(--bg2); }
.part-slip-header { padding: 12px 14px 14px; }
.all-bs-card {
    max-height: min(38vh, 280px);
    max-height: min(38dvh, 280px);
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    overscroll-behavior: contain;
}
.picks-bet-slip--panel .all-bs-card { max-height: none; }
.empty-card,
.successfull-card {
    text-align: center;
    padding: 28px 16px;
    border: 1px dashed var(--border2);
    border-radius: 10px;
    background: var(--fill);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}
.empty-card img { width: 64px; height: 64px; object-fit: contain; opacity: .9; }
.empty-card .empty-title,
.successfull-card .empty-title {
    margin: 8px 0 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: .03em;
    text-transform: uppercase;
    color: var(--text);
}
.empty-card p,
.successfull-card p {
    margin: 0;
    font-size: 13px;
    line-height: 1.4;
    color: var(--text2);
    max-width: 28ch;
}
.slip-success-svg { width: 72px; height: 72px; }
.single-bs-card {
    position: relative;
    margin-bottom: 10px;
    padding: 14px 14px 12px;
    border-radius: 10px;
    border: 1px solid var(--border2);
    background: linear-gradient(180deg, #ffffff, #f7f8fc);
}
.single-bs-card.is-same-spot { border-color: rgba(232, 58, 44, .45); }
.bs-card-header { padding-right: 40px; border-bottom: 1px solid var(--border); padding-bottom: 8px; margin-bottom: 8px; }
.bs-card-sport {
    display: block;
    font-size: 12px;
    color: var(--text3);
    text-transform: uppercase;
    letter-spacing: .04em;
    margin-bottom: 4px;
}
.slct-place {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    gap: 6px;
}
.slct-place .team-name {
    font-weight: 700;
    font-size: 15px;
    color: var(--text);
}
.slct-place .attherate { color: var(--text3); font-weight: 700; }
.slct-place .bet-ratio {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--accent);
}
.slip-dlt {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 44px;
    height: 44px;
    min-width: 44px;
    min-height: 44px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    color: #ff7a3d;
    background: rgba(232, 58, 44, 0.12);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    touch-action: manipulation;
}
.slip-dlt:hover,
.slip-dlt:focus-visible { background: rgba(232, 58, 44, 0.22); outline: none; }
.slct-match {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    font-size: 13px;
    color: var(--text2);
    margin-bottom: 8px;
}
.bs-card-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.bs-card-meta {
    font-size: 11px;
    color: var(--text3);
}
.return-amount {
    font-size: 13px;
    color: var(--text2);
}
.return-amount .number {
    font-weight: 700;
    color: var(--warm);
    margin-left: 4px;
}
.bet-slip-calculation {
    border-top: 1px solid var(--border);
    padding: 14px;
    background: var(--fill2);
}
.total-calc { display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px; }
.single-calc {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    font-size: 14px;
    color: var(--text2);
}
.single-calc .number {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--text);
}
.calc-finish {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: stretch;
}
.prd-btn-1 {
    flex: 1 1 140px;
    min-height: 44px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: #fff;
    background: linear-gradient(135deg, #e83a2c, #ff7a3d);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.prd-btn-1:hover,
.prd-btn-1:focus-visible { filter: brightness(1.06); outline: none; }
.prd-btn-1 i,
.prd-btn-tokens i {
    font-size: 15px;
    line-height: 1;
    opacity: .95;
}
.prd-btn-tokens {
    min-height: 44px;
    padding: 0 14px;
    border-radius: 8px;
    border: 1px solid var(--border2);
    background: var(--bg3);
    color: var(--text);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.prd-btn-tokens:hover,
.prd-btn-tokens:focus-visible { border-color: var(--warm); outline: none; }
.calc-dlt {
    width: 44px;
    min-width: 44px;
    min-height: 44px;
    border-radius: 8px;
    border: 1px solid var(--border2);
    background: transparent;
    color: var(--text2);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.calc-dlt:hover,
.calc-dlt:focus-visible { color: var(--accent); border-color: var(--accent); outline: none; }
.slip-review-link {
    display: inline-block;
    margin-top: 10px;
    font-size: 13px;
    color: var(--warm);
    text-decoration: underline;
    text-underline-offset: 3px;
    min-height: 44px;
    line-height: 44px;
}
.picks-shell.has-cart-items .picks-bet-slip--floating { box-shadow: 0 -10px 36px rgba(232, 58, 44, 0.18); }

@media (max-width: 767px) {
    .picks-shell .filters-bar { padding: 12px 14px; }
    .filters-bar form { flex-direction: column; align-items: stretch; }
    .filter-label { white-space: normal; }
    select.filter-select,
    .btn-filter { width: 100%; }
    .results-count { margin-left: 0; }
    .main { padding: 20px 14px 48px; }
    .cards-grid { grid-template-columns: 1fr; gap: 12px; }
    .pick-field-head { gap: 6px; }
    .grade-at-buy-chip { white-space: nowrap; }
    .rating-strip { width: 100%; }
    .card-buy { flex-direction: column; }
    .btn-buy { width: 100%; }
    .page-tabs { padding: 0 12px; }
    .page-tab { flex: 0 0 auto; padding: 12px 14px; font-size: 12px; min-height: 44px; }
    .grading-filters { flex-direction: column; align-items: stretch; }
    .grading-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .grading-filter-actions { width: 100%; }
    .grading-filters .btn-filter,
    .grading-filters .btn-filter-ghost { flex: 1 1 0; min-width: 0; width: auto; }
    .grading-table-scroll-hint { display: block; }
    .grading-table-wrap { max-height: min(65vh, 720px); }
    .grading-dt-toolbar,
    .grading-dt-footer { flex-direction: column; align-items: stretch; }
    .grading-section .dataTables_filter label,
    .grading-section .dataTables_length label { width: 100%; flex-wrap: wrap; }
    .grading-section .dataTables_filter input,
    .grading-section .dataTables_length select { width: 100%; min-height: 44px; }
    .grading-section .dataTables_paginate { justify-content: center; }
    .purchase-grid { grid-template-columns: 1fr; }
    .checkout-head { flex-direction: column; align-items: stretch; }
    .checkout-due { text-align: left; width: 100%; }
    .checkout-due-amount { font-size: 24px; }
    .checkout-pack-row { grid-template-columns: 1fr 1fr; gap: 8px; }
    .checkout-actions .btn-buy { width: 100%; min-width: 0; }
    .cart-item { padding: 12px; }
    .cart-item-side {
        flex: 1 1 100%;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }
    .cart-item-price { font-size: 20px; }
    .cart-item-legs .delivery-grade-legs { justify-content: flex-start; }
    .cart-actions { flex-direction: column; align-items: stretch; }
    .cart-actions .btn-buy,
    .cart-actions .btn-cart-link { width: 100%; min-width: 0; min-height: 44px; }
    .empty-state { padding: 36px 16px; }
    .empty-state-action .btn-filter {
        width: 100%;
        min-width: 0;
        min-height: 44px;
    }
    .purchase-dl > div { flex-wrap: wrap; }
    .purchase-dl dd { text-align: left; }
    .panel-lead { font-size: 13px; max-width: none; }
    .report-table-wrap { display: none; }
    .report-cards { display: flex; }
    .report-legend li { width: 100%; }
    .delivery-card { padding: 14px 14px 16px; }
    .delivery-card-top { flex-direction: column; gap: 10px; }
    .delivery-card-main { flex: 1 1 auto; width: 100%; gap: 8px; }
    .delivery-meta-table {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        width: 100%;
    }
    .delivery-grade-line,
    .delivery-card-top .delivery-grade-line {
        flex: 1 1 auto;
        width: 100%;
        max-width: none;
        text-align: left;
        margin-left: 0;
        order: -1;
    }
    .delivery-grade-play { font-size: 22px; }
    .delivery-grade-legs { justify-content: flex-start; }
    .delivery-grade-line { text-align: left; }
    .delivery-grade-leg { font-size: 15px; }
    .delivery-title { font-size: 22px; }
    .delivery-analysis p { font-size: 15px; line-height: 1.6; }
    .delivery-byline { font-size: 13px; }
    .vip-upsell-card { padding: 16px; }
    .vip-upsell-actions { width: 100%; gap: 8px; }
    .vip-upsell-actions .prd-btn-1 { width: 100%; min-height: 44px; }
    .vip-upsell-actions .slip-review-link { min-height: 44px; display: inline-flex; align-items: center; }
    .delivery-layout {
        grid-template-columns: 1fr;
        grid-template-areas:
            "top"
            "rail"
            "bottom";
        gap: 16px;
    }
    .delivery-rail-sticky {
        position: static;
        max-height: none;
        overflow: visible;
    }
    .delivery-same-sport.cards-grid,
    .delivery-also-added.cards-grid { grid-template-columns: 1fr; }
    .delivery-upsell-card.is-compact .upsell-compact {
        grid-template-columns: auto minmax(0, 1fr);
        grid-template-rows: auto auto;
    }
    .delivery-upsell-card.is-compact .upsell-media,
    .delivery-upsell-card.is-compact .upsell-media-fallback {
        grid-row: 1;
    }
    .delivery-upsell-card.is-compact .upsell-compact-body { grid-column: 2; }
    .delivery-upsell-card.is-compact .card-buy {
        grid-column: 1 / -1;
        width: 100%;
    }
    .delivery-upsell-card.is-compact .btn-buy {
        width: 100%;
        min-height: 44px;
    }
    .upsell-section { margin-top: 12px; }
    .vip-5pack-pack { grid-template-columns: repeat(auto-fit, minmax(64px, 1fr)); }
    .vip-5pack-head { padding-right: 64px; }
    .vip-5pack-join { min-height: 48px; }
    .delivery-rail-sticky .cart-note { font-size: 13px; }
    .delivery-checkout-block .checkout-actions .btn-buy,
    .delivery-checkout-block .checkout-actions .btn-filter { min-height: 48px; }
    .delivery-report-block .report-cards.is-visible { flex-direction: column; }
    .picks-bet-slip--floating {
        left: 50%;
        right: auto;
        transform: translateX(-50%);
        width: min(350px, calc(100vw - 16px));
        max-height: min(65vh, 520px);
        max-height: min(65dvh, 520px);
        padding-bottom: env(safe-area-inset-bottom);
        z-index: 120;
    }
    /* Stack back-to-top above the cart header on small screens */
    body:has(.picks-bet-slip--floating:not([hidden])) #button {
        right: 16px;
        bottom: calc(58px + env(safe-area-inset-bottom));
        z-index: 125;
    }
    .picks-bet-slip--panel { max-width: none; }
    .calc-finish { flex-direction: column; }
    .prd-btn-1,
    .prd-btn-tokens { width: 100%; }
    .calc-dlt { width: 100%; }
    .all-bs-card { max-height: 240px; }
    .main { padding-bottom: 72px; }
}
@media (max-width: 374px) {
    .cards-grid { grid-template-columns: 1fr; min-width: 0; }
    .pick-card { min-width: 0; }
    .expert-name { font-size: 14px; }
    .pick-title { font-size: 15px; }
    .pick-line { font-size: 17px; }
    .delivery-meta-table { gap: 8px; padding: 10px; }
    .delivery-meta-table .dm-value { font-size: 13px; }
    .delivery-grade-play { font-size: 22px; }
    .vip-prepaid { font-size: 26px; }
    .grading-filter-grid { grid-template-columns: 1fr; }
    .grading-filters .btn-filter,
    .grading-filters .btn-filter-ghost { flex: 1 1 100%; }
}
@media (min-width: 768px) and (max-width: 1023px) {
    .delivery-meta-table { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .delivery-grade-line { flex: 0 1 220px; }
}

/* ---- the wallet -------------------------------------------------------
   Token colours are their own vocabulary and are NOT the grading colours:
   green here is a redeemable token, not a winning pick. They are written as
   their own variables rather than reusing --win and --loss so that a change
   to grading never silently restyles a balance.                          */
.token-wallet {
    margin: 18px 0 20px;
    padding: 20px 22px;
    background: var(--panel-2);
    border: 1px solid var(--border);
    border-radius: 12px;
}
.token-wallet-head {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 10px;
}
.token-wallet-title {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--ink);
}
.token-wallet-total { font-size: 1rem; font-weight: 700; color: rgba(14, 21, 40, 0.65); }
.token-balances {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 0 0 8px;
    padding: 0;
    list-style: none;
}
.token-chip {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 9px 16px;
    font-size: 1.02rem;
    font-weight: 600;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 999px;
}
.token-chip strong { font-variant-numeric: tabular-nums; }
.token-coin {
    flex: 0 0 auto;
    display: block;
}
.token-chip.is-spent { opacity: 0.45; }
.token-note {
    margin: 0;
    font-size: 0.92rem;
    color: rgba(14, 21, 40, 0.55);
}
.token-split {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px dashed var(--border);
}
.token-split-line {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    margin: 0 0 7px;
    font-size: 1.1rem;
    font-weight: 600;
}
.token-split-line strong { font-variant-numeric: tabular-nums; font-size: 1.2rem; }
.token-split-line.is-card strong { color: var(--accent); }
.token-split-note {
    margin: 9px 0 0;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--accent);
}
.token-split-note.is-covered { color: #1f9d63; }
@media (max-width: 520px) {
    .token-balances { gap: 7px; }
    .token-chip { font-size: 0.92rem; padding: 7px 12px; }
    .token-wallet { padding: 15px 16px; }
    .token-wallet-title { font-size: 1.05rem; }
    .token-split-line { font-size: 1rem; }
}

/* Choosing the token mix. */
.token-mix {
    margin: 0 0 0.85rem;
    border-top: 1px solid rgba(15, 23, 42, 0.08);
    padding-top: 0.7rem;
}
.token-mix-summary {
    cursor: pointer;
    font-size: 1rem;
    font-weight: 700;
    color: #2f6fd0;
    list-style: none;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}
.token-mix-summary::-webkit-details-marker { display: none; }
.token-mix-summary::before { content: '\25B8'; transition: transform 0.15s ease; }
.token-mix[open] .token-mix-summary::before { transform: rotate(90deg); }
.token-mix-summary:hover { text-decoration: underline; }
.token-mix-body { margin-top: 1.1rem; }
.token-mix-row {
    display: grid;
    grid-template-columns: 8.2rem 1fr 5.4rem;
    align-items: center;
    gap: 0.9rem;
    margin-bottom: 0.85rem;
}
.token-mix-row.is-empty { opacity: 0.45; }
.token-mix-label {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}
.token-mix-range {
    width: 100%;
    accent-color: #2f6fd0;
    margin: 0;
    height: 1.6rem;
    cursor: pointer;
}
.token-mix-range::-webkit-slider-runnable-track { height: 0.55rem; border-radius: 999px; }
.token-mix-range::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 1.5rem;
    height: 1.5rem;
    margin-top: -0.48rem;
    border-radius: 50%;
    background: #fff;
    border: 3px solid #2f6fd0;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.3);
}
.token-mix-row[data-colour="green"] .token-mix-range::-webkit-slider-thumb { border-color: #1f9d63; }
.token-mix-row[data-colour="yellow"] .token-mix-range::-webkit-slider-thumb { border-color: #e0a800; }
.token-mix-row[data-colour="green"] .token-mix-range { accent-color: #1f9d63; }
.token-mix-row[data-colour="yellow"] .token-mix-range { accent-color: #e0a800; }
.token-mix-num {
    width: 100%;
    box-sizing: border-box;
    padding: 0.5rem 0.6rem;
    font-size: 1.1rem;
    font-weight: 800;
    color: #0f172a;
    text-align: right;
    font-variant-numeric: tabular-nums;
    border: 1px solid rgba(15, 23, 42, 0.16);
    border-radius: 8px;
    background: #fff;
}
.token-mix-num:focus {
    outline: none;
    border-color: #2f6fd0;
    box-shadow: 0 0 0 3px rgba(47, 111, 208, 0.14);
}
.token-mix-num:disabled { background: #f1f5f9; color: #94a3b8; }
.token-mix-row[data-colour="green"] .token-mix-num:focus {
    border-color: #1f9d63;
    box-shadow: 0 0 0 3px rgba(31, 157, 99, 0.14);
}
.token-mix-row[data-colour="yellow"] .token-mix-num:focus {
    border-color: #e0a800;
    box-shadow: 0 0 0 3px rgba(224, 168, 0, 0.16);
}
.token-mix-foot {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    flex-wrap: wrap;
    margin-top: 0.55rem;
}
.token-mix-reset {
    border: 1px solid rgba(15, 23, 42, 0.14);
    background: #fff;
    border-radius: 999px;
    padding: 0.25rem 0.7rem;
    font-size: 0.75rem;
    font-weight: 700;
    color: #334155;
    cursor: pointer;
}
.token-mix-reset:hover { border-color: #2f6fd0; color: #2f6fd0; }
.token-mix-hint { font-size: 0.9rem; font-weight: 600; color: #b45309; }
@media (max-width: 480px) {
    .token-mix-row { grid-template-columns: 6.6rem 1fr 4.4rem; gap: 0.6rem; }
}

/* Sample picks are invented plays with real Buy buttons: say so loudly. */
.sample-banner {
    max-width: var(--page-max, 1280px);
    margin: 0 auto 1rem;
    padding: 0.75rem 1rem;
    border: 1px dashed #f59e0b;
    border-left: 4px solid #f59e0b;
    border-radius: 10px;
    background: #fffbeb;
    color: #92400e;
    font-size: 0.86rem;
    line-height: 1.45;
}
.sample-banner strong { color: #78350f; }

/* A shortfall the member caused by capping is advice, not a problem. */
.token-split-note.is-capped {
    color: #92400e;
    background: #fffbeb;
    border-left: 3px solid #f59e0b;
    padding: 0.45rem 0.65rem;
    border-radius: 6px;
}
</style>
