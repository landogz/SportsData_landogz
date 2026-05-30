@extends('layouts.default')

@section('content')
@php
  $wnba4coreBootstrap = [
    'rawGames' => $rawGames ?? [],
    'franchises' => $franchises ?? ['eastern' => [], 'western' => []],
    'oddsByKey' => $oddsByKey ?? [],
    'ytd' => $ytd ?? ['wins' => 0, 'losses' => 0, 'season' => (string) date('Y'), 'manual' => false],
    'statusImages' => $statusImages ?? [],
    'conferenceLogos' => $conferenceLogos ?? [],
    'headerDate' => $headerDate ?? now()->format('m/d'),
    'boardDateToday' => $boardDateToday ?? now('America/New_York')->toDateString(),
  ];
@endphp
<script>
window.__WNBA4CORE__ = @json($wnba4coreBootstrap);
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  .wnba4core-directory {
    --orange: #E85D04;
    --orange-light: #F48C06;
    --orange-dark: #9D0208;
    --black: #0A0A0A;
    --white: #FFFFFF;
    --gray-100: #F5F5F5;
    --gray-200: #E8E8E8;
    --gray-400: #9A9A9A;
    --gray-600: #555555;
    --gray-800: #222222;
    --gold: #FFB703;
    --ghost-bg: #F0F0F0;
    --ghost-text: #BBBBBB;
    --win-color: #E85D04;
    --loss-color: #555555;
    --qualifier-bg: rgba(232,93,4,0.08);
    --on-deck-bg: rgba(255,183,3,0.08);
    font-family: 'Barlow', sans-serif;
    background: #F2F0EB;
    color: var(--black);
    min-height: 60vh;
    padding-bottom: 24px;
  }

  .wnba4core-directory,
  .wnba4core-directory * {
    box-sizing: border-box;
  }

  /* ── WNBA TOOLBAR (not site .header) ── */
  .wnba4core-topbar {
    background: var(--black);
    border-bottom: 3px solid var(--orange);
    padding: 0;
    position: sticky;
    top: 0;
    z-index: 100;
  }

  .header-inner {
    display: grid;
    grid-template-columns: 140px 1fr 160px;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
    height: 70px;
  }

  .header-date {
    display: flex;
    flex-direction: column;
    gap: 2px;
  }

  .header-date .yday {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: var(--orange);
    letter-spacing: 2px;
    text-transform: uppercase;
  }

  .header-date .date-num {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 22px;
    font-weight: 800;
    color: var(--white);
    letter-spacing: 1px;
  }

  .header-center {
    text-align: center;
  }

  .header-logo {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 28px;
    font-weight: 800;
    color: var(--white);
    letter-spacing: 1px;
  }

  .header-logo span {
    color: var(--orange);
  }

  .header-sub {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-400);
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-top: 2px;
  }

  .header-ytd {
    text-align: right;
  }

  .ytd-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: var(--orange);
    letter-spacing: 2px;
    text-transform: uppercase;
  }

  .ytd-record {
    display: flex;
    gap: 4px;
    justify-content: flex-end;
    margin-top: 4px;
  }

  .ytd-box {
    width: 36px;
    height: 36px;
    background: var(--white);
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 22px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  /* ── MONTH NAV ── */
  .month-nav {
    background: var(--white);
    border-bottom: 1px solid var(--gray-200);
    padding: 0 16px;
  }

  .month-nav-inner {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .month-btn {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--gray-400);
    background: none;
    border: none;
    cursor: pointer;
    padding: 12px 20px;
    border-bottom: 3px solid transparent;
    margin-bottom: -1px;
    transition: color 0.15s, border-color 0.15s;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .month-btn:hover { color: var(--orange); }

  .month-btn.active {
    color: var(--orange);
    border-bottom-color: var(--orange);
  }

  /* ── MAIN CONTENT ── */
  .main {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px 16px;
  }

  /* ── SECTION BADGE ── */
  .section-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--black);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 2px;
    padding: 6px 16px;
    margin: 24px 0 8px;
    text-transform: uppercase;
  }

  .section-badge.on-deck {
    background: var(--gray-200);
    color: var(--gray-600);
  }

  /* ── TABLE ── */
  .conf-block {
    margin-bottom: 16px;
    border: 1px solid var(--gray-200);
    background: var(--white);
  }

  .conf-header {
    display: grid;
    grid-template-columns: 200px 1fr 1fr 1fr 1fr 1fr 1fr 1fr 100px;
    background: var(--orange);
    padding: 8px 12px;
    gap: 8px;
    align-items: center;
  }

  .conf-header.on-deck-header {
    background: var(--gray-400);
  }

  .conf-name {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--black);
    letter-spacing: 1px;
    text-transform: uppercase;
    background: var(--white);
    padding: 6px 10px;
    border-radius: 4px;
    align-self: stretch;
    min-height: 100%;
  }

  .conf-name span {
    color: var(--black);
  }

  .col-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 13px;
    font-weight: 700;
    color: var(--white);
    text-align: center;
    letter-spacing: 1px;
    text-transform: uppercase;
  }

  /* ── TEAM ROW ── */
  .team-row {
    display: grid;
    grid-template-columns: 200px 1fr 1fr 1fr 1fr 1fr 1fr 1fr 100px;
    padding: 7px 12px;
    gap: 8px;
    align-items: center;
    border-top: 1px solid var(--gray-100);
    transition: background 0.1s;
  }

  .team-row:hover { background: var(--gray-100); }

  .team-row.ghost {
    opacity: 0.45;
  }

  .team-cell {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .team-logo {
    width: 28px;
    height: 28px;
    object-fit: contain;
    flex-shrink: 0;
  }

  .conf-logo {
    width: 36px;
    height: 36px;
    object-fit: contain;
  }

  .foe-cell, .playon-cell {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 28px;
  }

  .playon-cell {
    flex-direction: column;
    gap: 2px;
  }

  .playon-date {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    color: var(--gray-600);
    line-height: 1;
  }

  .team-link-schedule {
    cursor: pointer;
  }

  .wnba-schedule-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
    align-items: center;
    justify-content: center;
    padding: 16px;
  }

  .wnba-schedule-modal.is-open {
    display: flex;
  }

  .wnba-schedule-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
  }

  .wnba-schedule-panel {
    position: relative;
    z-index: 1;
    background: var(--white);
    border: 2px solid var(--orange);
    max-width: 520px;
    width: 100%;
    max-height: 80vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }

  .wnba-schedule-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: var(--black);
    color: var(--white);
  }

  .wnba-schedule-head h3 {
    margin: 0;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: 1px;
  }

  .wnba-schedule-close {
    background: none;
    border: none;
    color: var(--white);
    font-size: 24px;
    line-height: 1;
    cursor: pointer;
    padding: 0 4px;
  }

  .wnba-schedule-body {
    padding: 12px 16px;
    overflow-y: auto;
  }

  .wnba-schedule-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }

  .wnba-schedule-table th,
  .wnba-schedule-table td {
    padding: 6px 8px;
    text-align: left;
    border-bottom: 1px solid var(--gray-200);
  }

  .wnba-schedule-table th {
    font-family: 'Barlow Condensed', sans-serif;
    font-weight: 700;
    color: var(--gray-600);
    text-transform: uppercase;
    font-size: 11px;
  }

  .wnba-schedule-future-date {
    color: var(--gray-400);
    font-style: italic;
  }

  .wnba-schedule-empty {
    margin: 0;
    color: var(--gray-600);
    font-size: 14px;
  }

  .table-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .table-scroll .conf-block {
    min-width: 820px;
  }

  .foe-cell .mini-abbr, .playon-cell .mini-abbr {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 12px;
    font-weight: 800;
    color: var(--gray-600);
  }

  .line-cell {
    text-align: center;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--black);
  }

  .status-img {
    width: 36px;
    height: 36px;
    object-fit: contain;
  }

  .team-abbr {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 16px;
    font-weight: 800;
    color: var(--black);
    min-width: 36px;
    letter-spacing: 0.5px;
  }

  .team-links {
    display: flex;
    gap: 6px;
  }

  .team-link {
    font-size: 10px;
    color: var(--orange);
    text-decoration: none;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }

  .team-link:hover { text-decoration: underline; }

  /* ── RECORD CELLS ── */
  .record-cell {
    text-align: center;
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--gray-400);
  }

  .record-cell.has-record {
    color: var(--orange);
    font-size: 17px;
  }

  .record-cell.qualifier {
    color: var(--orange-dark);
    font-size: 17px;
    font-weight: 800;
  }

  .record-cell.hot {
    color: var(--orange);
    font-size: 18px;
    font-weight: 800;
    background: var(--qualifier-bg);
    border-radius: 3px;
    padding: 2px 4px;
  }

  /* ── STATUS CELL ── */
  .status-cell {
    text-align: center;
  }

  .ghost-icon {
    font-size: 18px;
    opacity: 0.5;
  }

  .play-badge {
    background: var(--orange);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    letter-spacing: 1px;
    text-transform: uppercase;
  }

  .play-against-badge {
    background: var(--orange-dark);
    color: var(--white);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 6px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    white-space: nowrap;
  }

  .on-deck-badge {
    background: var(--gold);
    color: var(--black);
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 8px;
    letter-spacing: 1px;
    text-transform: uppercase;
  }

  /* ── SEASON TABS ── */
  .season-selector {
    display: flex;
    gap: 8px;
    margin-bottom: 16px;
    align-items: center;
  }

  .season-label {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 13px;
    font-weight: 700;
    color: var(--gray-600);
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-right: 4px;
  }

  .season-btn {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 14px;
    font-weight: 700;
    padding: 5px 14px;
    border: 1.5px solid var(--gray-200);
    background: var(--white);
    color: var(--gray-600);
    cursor: pointer;
    letter-spacing: 1px;
    transition: all 0.15s;
  }

  .season-btn:hover { border-color: var(--orange); color: var(--orange); }

  .season-btn.active {
    background: var(--black);
    border-color: var(--black);
    color: var(--white);
  }

  /* ── LEGEND ── */
  .legend {
    display: flex;
    gap: 20px;
    align-items: center;
    padding: 10px 16px;
    background: var(--white);
    border: 1px solid var(--gray-200);
    margin-bottom: 16px;
    flex-wrap: wrap;
  }

  .legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--gray-600);
    font-weight: 500;
  }

  .legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
  }

  /* ── CONTROLS ── */
  .controls {
    display: flex;
    gap: 12px;
    align-items: center;
    margin-bottom: 16px;
    flex-wrap: wrap;
  }

  .view-btn {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 13px;
    font-weight: 700;
    padding: 6px 16px;
    border: 1.5px solid var(--gray-200);
    background: var(--white);
    color: var(--gray-600);
    cursor: pointer;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: all 0.15s;
  }

  .view-btn.active, .view-btn:hover {
    background: var(--orange);
    border-color: var(--orange);
    color: var(--white);
  }

  .spacer { flex: 1; }

  /* ── RESPONSIVE ── */
  @@media (max-width: 768px) {
    .header-inner {
      grid-template-columns: 1fr auto;
      grid-template-areas: "center center" "date ytd";
      height: auto;
      padding: 10px 12px;
    }
    .header-date { grid-area: date; }
    .header-center { grid-area: center; }
    .header-ytd { grid-area: ytd; }
    .month-nav-inner {
      overflow-x: auto;
      flex-wrap: nowrap;
      -webkit-overflow-scrolling: touch;
    }
    .month-btn { flex-shrink: 0; min-height: 44px; }
    .controls { flex-direction: column; align-items: stretch; }
    .controls .spacer { display: none; }
    .legend { flex-direction: column; align-items: flex-start; }
    .team-links .team-link:not(.team-link-schedule) { display: none; }
    .table-scroll .conf-block { min-width: 700px; }
    .conf-header, .team-row {
      grid-template-columns: 148px 46px 46px 46px 46px 46px 46px 50px 76px;
      gap: 4px;
    }
  }
</style>

<div class="wnba4core-directory">

<!-- WNBA TOOLBAR -->
<div class="wnba4core-topbar">
  <div class="header-inner">
    <div class="header-date">
      <span class="yday">Y'Day</span>
      <span class="date-num" id="header-date">05/13</span>
    </div>
    <div class="header-center">
      <div class="header-logo"><span>W</span>NBA 4 Core</div>
      <div class="header-sub" id="header-subtitle">Monthly Directory</div>
    </div>
    <div class="header-ytd">
      <div class="ytd-label" id="ytd-label">{{ ($ytd['season'] ?? date('Y')) }} YTD</div>
      <div class="ytd-record">
        <div class="ytd-box" id="ytd-wins">{{ $ytd['wins'] ?? 0 }}</div>
        <div class="ytd-box" id="ytd-losses">{{ $ytd['losses'] ?? 0 }}</div>
      </div>
    </div>
  </div>
</div>

<!-- MONTH NAV -->
<div class="month-nav">
  <div class="month-nav-inner">
    <button class="month-btn active" data-month="May" onclick="setMonth('May', this)">May</button>
    <button class="month-btn" data-month="Jun" onclick="setMonth('Jun', this)">Jun</button>
    <button class="month-btn" data-month="Jul" onclick="setMonth('Jul', this)">Jul</button>
    <button class="month-btn" data-month="Aug" onclick="setMonth('Aug', this)">Aug</button>
    <button class="month-btn" data-month="Sep" onclick="setMonth('Sep', this)">Sep</button>
  </div>
</div>

<!-- MAIN -->
<div class="main">

  <!-- CONTROLS -->
  <div class="controls">
    <span class="season-label">Season:</span>
    <button class="season-btn active" data-season="all" onclick="setSeason('all', this)">All</button>
    @foreach($seasons ?? ['2026','2025','2024','2023'] as $season)
    <button class="season-btn" data-season="{{ $season }}" onclick="setSeason('{{ $season }}', this)">{{ $season }}</button>
    @endforeach
    <div class="spacer"></div>
    <button class="view-btn active" onclick="setView('division', this)">Division View</button>
    <button class="view-btn" onclick="setView('league', this)">League View</button>
  </div>

  <!-- LEGEND -->
  <div class="legend">
    <div class="legend-item">
      <div class="legend-dot" style="background: var(--orange);"></div>
      <span>5 Series — Qualified (Meat &amp; Potatoes)</span>
    </div>
    <div class="legend-item">
      <div class="legend-dot" style="background: var(--gold);"></div>
      <span>4 Series — On Deck (Display Only)</span>
    </div>
    <div class="legend-item">
      <div class="legend-dot" style="background: var(--ghost-text);"></div>
      <span>👻 Ghost — No Edge / Conflict</span>
    </div>
  </div>

  <!-- TABLE AREA -->
  <div class="table-scroll" aria-label="WNBA 4 Core standings">
    <div id="table-area"></div>
  </div>

</div>

<!-- Season schedule modal -->
<div id="wnba-schedule-modal" class="wnba-schedule-modal" aria-hidden="true" role="dialog" aria-labelledby="wnba-schedule-title">
  <div id="wnba-schedule-backdrop" class="wnba-schedule-backdrop"></div>
  <div class="wnba-schedule-panel">
    <div class="wnba-schedule-head">
      <h3 id="wnba-schedule-title">Schedule</h3>
      <button type="button" id="wnba-schedule-close" class="wnba-schedule-close" aria-label="Close">&times;</button>
    </div>
    <div id="wnba-schedule-body" class="wnba-schedule-body"></div>
  </div>
</div>

<script src="{{ asset('js/modules/wnba4core-board.js') }}?v=12"></script>
@endsection