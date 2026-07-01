<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --bg: #0d0f14; --bg2: #151820; --bg3: #1c1f2a; --card: #1a1d27;
    --border: rgba(255,255,255,0.08); --border2: rgba(255,255,255,0.14);
    --gold: #f0a500; --gold2: #ffc234; --orange: #e85d26;
    --green: #22c55e; --green2: #16a34a; --teal: #0ea5e9; --red: #ef4444;
    --text: #e8e6e0; --text2: #9896a0; --text3: #5f5d68;
    --solo-color: #0ea5e9; --multi-color: #f0a500;
    --radius: 12px; --shadow: 0 4px 24px rgba(0,0,0,0.5);
}
body { font-family: 'Barlow', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; line-height: 1.5; }
.site-header { background: var(--bg2); border-bottom: 1px solid var(--border2); padding: 0 24px; display: flex; align-items: center; justify-content: space-between; height: 60px; position: sticky; top: 0; z-index: 100; }
.site-logo { font-family: 'Barlow Condensed', sans-serif; font-weight: 900; font-size: 22px; letter-spacing: .04em; color: var(--gold); text-decoration: none; }
.site-logo span { color: var(--text2); font-weight: 400; }
.header-nav { display: flex; gap: 8px; align-items: center; }
.btn-login { padding: 7px 16px; border: 1px solid var(--border2); border-radius: 8px; background: transparent; color: var(--text2); font-size: 13px; font-family: 'Barlow', sans-serif; cursor: pointer; transition: all .2s; text-decoration: none; }
.btn-login:hover { border-color: var(--gold); color: var(--gold); }
.btn-login--primary { background: var(--gold); color: #000; border-color: var(--gold); }
.btn-login--primary:hover { background: var(--gold2); color: #000; }
.filters-bar { background: var(--bg2); border-bottom: 1px solid var(--border); padding: 12px 24px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
.filters-bar form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; width: 100%; }
.filter-label { font-family: 'Barlow Condensed', sans-serif; font-size: 13px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--text3); white-space: nowrap; }
select.filter-select { background: var(--bg3); border: 1px solid var(--border2); border-radius: 8px; color: var(--text); font-family: 'Barlow', sans-serif; font-size: 13px; padding: 7px 28px 7px 12px; cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23666' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; transition: border-color .2s; min-height: 44px; }
select.filter-select:hover, select.filter-select:focus { border-color: var(--gold); outline: none; }
.btn-filter { padding: 7px 18px; background: var(--gold); color: #000; border: none; border-radius: 8px; font-family: 'Barlow Condensed', sans-serif; font-size: 14px; font-weight: 700; letter-spacing: .04em; cursor: pointer; transition: background .2s; min-height: 44px; }
.btn-filter:hover { background: var(--gold2); }
.results-count { margin-left: auto; font-size: 12px; color: var(--text3); white-space: nowrap; }
.main { max-width: 1200px; margin: 0 auto; padding: 28px 20px 60px; }
.main:has(.grading-section) { max-width: 1440px; }
.section-head { display: flex; align-items: center; gap: 12px; margin: 32px 0 16px; }
.section-head h2 { font-family: 'Barlow Condensed', sans-serif; font-size: 20px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
.section-line { flex: 1; height: 1px; background: var(--border); }
.section-badge { font-family: 'Barlow Condensed', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .1em; padding: 3px 10px; border-radius: 20px; }
.badge-solo { background: rgba(14,165,233,.15); color: var(--solo-color); border: 1px solid rgba(14,165,233,.3); }
.badge-multi { background: rgba(240,165,0,.15); color: var(--multi-color); border: 1px solid rgba(240,165,0,.3); }
.cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px; }
.pick-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; display: flex; flex-direction: column; transition: border-color .2s, transform .15s; box-shadow: var(--shadow); }
.pick-card:hover { border-color: var(--border2); transform: translateY(-2px); }
.pick-card.is-top-play { border-color: rgba(240,165,0,.4); box-shadow: 0 0 0 1px rgba(240,165,0,.15), var(--shadow); }
.pick-card.is-multi { border-color: rgba(240,165,0,.25); }
.card-stripe { height: 3px; background: var(--solo-color); }
.pick-card.is-multi .card-stripe { background: var(--multi-color); }
.pick-card.is-top-play .card-stripe { background: linear-gradient(90deg, var(--gold), var(--orange)); }
.card-head { padding: 14px 16px 10px; display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
.expert-info { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 0; }
.expert-avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; background: var(--bg3); border: 2px solid var(--border2); flex-shrink: 0; }
.expert-avatar-placeholder { width: 38px; height: 38px; border-radius: 50%; background: var(--bg3); border: 2px solid var(--border2); display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.expert-meta { min-width: 0; }
.expert-name { font-family: 'Barlow Condensed', sans-serif; font-size: 15px; font-weight: 700; letter-spacing: .02em; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.expert-sport { font-size: 12px; color: var(--text3); margin-top: 1px; }
.card-badges { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; flex-shrink: 0; }
.ticket-badge { font-family: 'Barlow Condensed', sans-serif; font-size: 10px; font-weight: 700; letter-spacing: .1em; padding: 2px 8px; border-radius: 4px; }
.badge-t-solo { background: rgba(14,165,233,.2); color: var(--solo-color); }
.badge-t-multi { background: rgba(240,165,0,.2); color: var(--multi-color); }
.tplay-badge { font-family: 'Barlow Condensed', sans-serif; font-size: 10px; font-weight: 700; letter-spacing: .1em; padding: 2px 8px; border-radius: 4px; background: rgba(240,165,0,.15); color: var(--gold); border: 1px solid rgba(240,165,0,.3); }
.star-row { padding: 0 16px 8px; display: flex; align-items: center; gap: 6px; }
.stars { color: var(--gold); font-size: 13px; letter-spacing: 1px; }
.rating-label { font-family: 'Barlow Condensed', sans-serif; font-size: 11px; font-weight: 600; color: var(--text3); letter-spacing: .06em; text-transform: uppercase; }
.card-body { padding: 4px 16px 12px; flex: 1; }
.pick-title { font-family: 'Barlow Condensed', sans-serif; font-size: 17px; font-weight: 700; line-height: 1.25; letter-spacing: .01em; color: var(--text); margin-bottom: 6px; }
.pick-teaser { font-size: 13px; color: var(--text2); line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.multi-events { margin-top: 10px; border-top: 1px solid var(--border); padding-top: 10px; }
.multi-event-row { display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: 12px; color: var(--text2); border-bottom: 1px solid rgba(255,255,255,0.04); }
.multi-event-row:last-child { border-bottom: none; }
.multi-event-row .ev-sport { color: var(--text3); font-size: 11px; width: 34px; flex-shrink: 0; }
.multi-event-row .ev-team { flex: 1; color: var(--text); font-weight: 500; }
.multi-event-row .ev-pick { color: var(--gold2); font-size: 11px; }
.timing-row { padding: 8px 16px; display: flex; align-items: center; justify-content: space-between; background: rgba(255,255,255,0.02); border-top: 1px solid var(--border); font-size: 11px; color: var(--text3); gap: 8px; flex-wrap: wrap; }
.timing-row .t-label { font-weight: 600; letter-spacing: .04em; }
.expiring-tag { color: var(--red); font-weight: 600; }
.expiring-soon { color: var(--gold); }
.expired-tag { color: var(--text3); }
.card-buy { padding: 12px 16px 14px; border-top: 1px solid var(--border); display: flex; gap: 8px; }
.btn-buy { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 10px 8px; border-radius: 8px; text-decoration: none; font-family: 'Barlow Condensed', sans-serif; font-weight: 700; letter-spacing: .04em; transition: all .2s; border: none; cursor: pointer; gap: 1px; min-height: 44px; }
.btn-paw { background: var(--green2); color: #fff; }
.btn-paw:hover { background: var(--green); }
.btn-paw .buy-label { font-size: 13px; }
.btn-paw .buy-sub { font-size: 11px; opacity: .8; font-weight: 400; }
.btn-paw .buy-price { font-size: 18px; }
.btn-prepaid { background: rgba(14,165,233,.15); color: var(--teal); border: 1px solid rgba(14,165,233,.3); }
.btn-prepaid:hover { background: rgba(14,165,233,.25); border-color: var(--teal); }
.btn-prepaid .buy-label { font-size: 13px; }
.btn-prepaid .buy-sub { font-size: 11px; opacity: .7; font-weight: 400; }
.btn-prepaid .buy-price { font-size: 18px; }
.empty-state { text-align: center; padding: 60px 24px; color: var(--text3); }
.empty-state .empty-icon { font-size: 48px; margin-bottom: 12px; }
.empty-state p { font-size: 15px; }
.err { color: var(--red); padding: 16px; }
.page-tabs { display: flex; gap: 0; background: var(--bg2); border-bottom: 1px solid var(--border); padding: 0 20px; }
.page-tab { padding: 14px 18px; font-family: 'Barlow Condensed', sans-serif; font-size: 14px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--text3); text-decoration: none; border-bottom: 2px solid transparent; min-height: 44px; display: inline-flex; align-items: center; }
.page-tab:hover { color: var(--gold); }
.page-tab.is-active { color: var(--gold); border-bottom-color: var(--gold); }
.grading-section { width: 100%; }
.grading-section-head { margin-bottom: 20px; }
.grading-section-head h2 { font-family: 'Barlow Condensed', sans-serif; font-size: 24px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--text); }
.grading-note { margin-top: 8px; font-size: 14px; color: var(--text2); line-height: 1.5; max-width: 62ch; }
.grading-filters { display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end; margin-bottom: 20px; padding: 16px 18px; background: var(--bg2); border: 1px solid var(--border2); border-radius: var(--radius); }
.grading-filter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(148px, 1fr)); gap: 12px; flex: 1; min-width: 0; }
.grading-filter-grid label { display: flex; flex-direction: column; gap: 6px; }
.grading-filter-grid label > span { font-family: 'Barlow Condensed', sans-serif; font-size: 12px; font-weight: 600; color: var(--text2); text-transform: uppercase; letter-spacing: .08em; }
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
.grading-filter-grid input[type="date"] { color-scheme: dark; }
.grading-filter-grid input:hover,
.grading-filter-grid input:focus,
.grading-filter-grid select:hover,
.grading-filter-grid select:focus {
    border-color: var(--gold);
    outline: none;
    box-shadow: 0 0 0 2px rgba(240, 165, 0, .12);
}
.grading-filter-grid select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23a8a6b0' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 32px;
}
.grading-table-wrap {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    background: var(--card);
    border: 1px solid var(--border2);
    border-radius: var(--radius);
    padding: 12px;
}
.grading-table { width: 100% !important; border-collapse: collapse; font-size: 13px; }
.grading-table thead th {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--text);
    padding: 12px 10px;
    border-bottom: 1px solid var(--border2);
    background: rgba(255, 255, 255, .04);
    white-space: nowrap;
}
.grading-table tbody td {
    padding: 12px 10px;
    border-bottom: 1px solid rgba(255, 255, 255, .06);
    color: var(--text);
    vertical-align: middle;
    line-height: 1.35;
}
.grading-table tbody tr:nth-child(even) td { background: rgba(255, 255, 255, .015); }
.grading-table tbody tr:hover td { background: rgba(240, 165, 0, .06); }
.grading-badge { display: inline-flex; align-items: center; justify-content: center; min-width: 56px; padding: 4px 10px; border-radius: 999px; font-family: 'Barlow Condensed', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: .06em; }
.grading-badge-win { background: rgba(34, 197, 94, .18); color: #4ade80; border: 1px solid rgba(34, 197, 94, .35); }
.grading-badge-loss { background: rgba(96, 165, 250, .15); color: #93c5fd; border: 1px solid rgba(96, 165, 250, .3); }
.grading-badge-push { background: rgba(240, 165, 0, .15); color: var(--gold2); border: 1px solid rgba(240, 165, 0, .35); }
.grading-badge-noplay { background: rgba(255, 255, 255, .08); color: var(--text2); border: 1px solid var(--border2); }
.grading-badge-pending { background: rgba(240, 165, 0, .12); color: var(--gold); border: 1px solid rgba(240, 165, 0, .28); }
.grading-value-win { color: #4ade80; font-weight: 600; }
.grading-value-loss { color: #93c5fd; font-weight: 600; }
.grading-value-push { color: var(--gold2); font-weight: 600; }
.grading-value-pending { color: var(--text2); }
.grading-profit-win { color: #4ade80; font-weight: 700; }
.grading-profit-loss { color: #f87171; font-weight: 700; }
/* DataTables — dark theme (no default CDN stylesheet) */
.grading-section .dataTables_wrapper { color: var(--text2); font-size: 13px; }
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
    min-height: 40px;
    font-family: 'Barlow', sans-serif;
    font-size: 13px;
}
.grading-section .dataTables_filter input:focus,
.grading-section .dataTables_length select:focus {
    border-color: var(--gold);
    outline: none;
    box-shadow: 0 0 0 2px rgba(240, 165, 0, .12);
}
.grading-section .dataTables_info { color: var(--text2); font-size: 13px; padding: 4px 0; }
.grading-section .dataTables_paginate { display: flex; flex-wrap: wrap; gap: 4px; align-items: center; }
.grading-section .dataTables_paginate .paginate_button {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    min-height: 36px;
    padding: 6px 10px !important;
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
    border-color: var(--gold) !important;
    color: var(--gold) !important;
    background: rgba(240, 165, 0, .08) !important;
}
.grading-section .dataTables_paginate .paginate_button.current {
    background: var(--gold) !important;
    color: #000 !important;
    border-color: var(--gold) !important;
    font-weight: 700;
}
.grading-section .dataTables_paginate .paginate_button.disabled {
    opacity: .4;
    cursor: not-allowed;
}
.grading-section .dataTables_processing {
    background: rgba(13, 15, 20, .92) !important;
    border: 1px solid var(--border2) !important;
    color: var(--text) !important;
    border-radius: 8px;
    padding: 12px 20px !important;
    font-size: 14px;
}
.grading-section table.dataTable thead th,
.grading-section table.dataTable thead td { border-bottom: 1px solid var(--border2) !important; }
.grading-section table.dataTable.no-footer { border-bottom: none; }
.grading-section table.dataTable { border-collapse: collapse !important; }
@media (max-width: 600px) {
    .filters-bar form { flex-direction: column; align-items: stretch; }
    .results-count { margin-left: 0; }
    .cards-grid { grid-template-columns: 1fr; }
    .site-header { padding: 0 16px; }
    .page-tabs { overflow-x: auto; padding: 0 12px; }
    .page-tab { flex: 0 0 auto; padding: 12px 14px; font-size: 12px; }
    .grading-filters { flex-direction: column; align-items: stretch; }
    .grading-filter-grid { grid-template-columns: 1fr; }
    .grading-dt-toolbar,
    .grading-dt-footer { flex-direction: column; align-items: stretch; }
    .grading-section .dataTables_filter label,
    .grading-section .dataTables_length label { width: 100%; flex-wrap: wrap; }
    .grading-section .dataTables_filter input { width: 100%; }
}
</style>
