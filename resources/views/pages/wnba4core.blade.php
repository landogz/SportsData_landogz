@extends('layouts.default')

@section('content')
<script>window.__WNBA4CORE_RAW_GAMES__ = @json($rawGames ?? []);</script>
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
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--white);
    letter-spacing: 1px;
    text-transform: uppercase;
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
  @@media (max-width: 900px) {
    .conf-header, .team-row {
      grid-template-columns: 160px 1fr 1fr 1fr 1fr 80px;
    }
    .col-label:nth-child(n+6):not(:nth-child(7)):not(:last-child),
    .record-cell:nth-child(n+6):not(:nth-child(7)):not(:last-child) {
      display: none;
    }
    .header-inner { grid-template-columns: 100px 1fr 120px; }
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
      <div class="ytd-label">2025 YTD</div>
      <div class="ytd-record">
        <div class="ytd-box" id="ytd-wins">—</div>
        <div class="ytd-box" id="ytd-losses">—</div>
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
    <button class="season-btn active" data-season="all" onclick="setSeason('all', this)">All (3yr)</button>
    <button class="season-btn" data-season="2025" onclick="setSeason('2025', this)">2025</button>
    <button class="season-btn" data-season="2024" onclick="setSeason('2024', this)">2024</button>
    <button class="season-btn" data-season="2023" onclick="setSeason('2023', this)">2023</button>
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
    <div class="legend-item" style="margin-left:auto; font-size:11px; color:var(--gray-400);">
      Qualifier: Losses × 2.5 &lt; Wins
    </div>
  </div>

  <!-- TABLE AREA -->
  <div id="table-area"></div>

</div>

<script>
const TEAMS = {
  eastern: [
    { abbr: 'ATL', name: 'Atlanta Dream',     key: 'Atlanta' },
    { abbr: 'CHI', name: 'Chicago Sky',       key: 'Chicago' },
    { abbr: 'CON', name: 'Connecticut Sun',   key: 'Connecticut' },
    { abbr: 'IND', name: 'Indiana Fever',     key: 'Indiana' },
    { abbr: 'NYL', name: 'New York Liberty',  key: 'NewYork' },
    { abbr: 'WAS', name: 'Washington Mystics',key: 'Washington' },
  ],
  western: [
    { abbr: 'DAL', name: 'Dallas Wings',      key: 'Dallas' },
    { abbr: 'GSV', name: 'Golden State Valkyries', key: 'GoldenState' },
    { abbr: 'LVA', name: 'Las Vegas Aces',    key: 'LasVegas' },
    { abbr: 'LAS', name: 'Los Angeles Sparks',key: 'LosAngeles' },
    { abbr: 'MIN', name: 'Minnesota Lynx',    key: 'Minnesota' },
    { abbr: 'PHX', name: 'Phoenix Mercury',   key: 'Phoenix' },
    { abbr: 'SEA', name: 'Seattle Storm',     key: 'Seattle' },
  ]
};

// ── RAW DATA embedded from WNBA_logs.xlsx ──
const RAW_GAMES = window.__WNBA4CORE_RAW_GAMES__ || [];

// Build full dataset from parsed seasons  
// (Abbreviated above — full dataset computed inline)

function buildMonthlyRecord(teamKey, month, season) {
  const games = RAW_GAMES.filter(g =>
    g.team === teamKey &&
    g.month === month &&
    (season === 'all' || g.season === season)
  );
  let W = 0, L = 0, P = 0;
  games.forEach(g => {
    if (g.ats_result === 'W') W++;
    else if (g.ats_result === 'L') L++;
    else if (g.ats_result === 'P') P++;
  });
  return { W, L, P, total: W + L + P };
}

function buildSplitRecord(teamKey, month, season, splitType) {
  const games = RAW_GAMES.filter(g => {
    if (g.team !== teamKey) return false;
    if (g.month !== month) return false;
    if (season !== 'all' && g.season !== season) return false;
    if (splitType === 'Home') return g.home === true;
    if (splitType === 'Away') return g.home === false;
    if (splitType === 'Fav')  return g.fav === true;
    if (splitType === 'Dog')  return g.fav === false;
    return true;
  });
  let W = 0, L = 0, P = 0;
  games.forEach(g => {
    if (g.ats_result === 'W') W++;
    else if (g.ats_result === 'L') L++;
    else if (g.ats_result === 'P') P++;
  });
  return { W, L, P, total: W + L + P };
}

function qualifies(rec) {
  if (rec.total === 0) return 'none';
  if (rec.W >= 5 && rec.L * 2.5 < rec.W) return '5series';
  if ((rec.W === 4 && rec.L <= 1) || (rec.L === 4 && rec.W <= 1)) return '4series';
  return 'none';
}

function recordStr(rec) {
  if (rec.total === 0) return '—';
  if (rec.P > 0) return `${rec.W}-${rec.L}-${rec.P}`;
  return `${rec.W}-${rec.L}`;
}

function isConflict(teamKey, foeKey, month, season) {
  // Both teams qualify in same month/split = conflict
  const r1 = buildMonthlyRecord(teamKey, month, season);
  const r2 = buildMonthlyRecord(foeKey, month, season);
  return qualifies(r1) !== 'none' && qualifies(r2) !== 'none';
}

let currentMonth = 'May';
let currentSeason = 'all';
let currentView = 'division';

function setMonth(month, btn) {
  currentMonth = month;
  document.querySelectorAll('.month-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('header-subtitle').textContent = month + ' Games';
  renderTable();
}

function setSeason(season, btn) {
  currentSeason = season;
  document.querySelectorAll('.season-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  renderTable();
}

function setView(view, btn) {
  currentView = view;
  document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  renderTable();
}

function renderRecordCell(teamKey, splitType) {
  const rec = buildSplitRecord(teamKey, currentMonth, currentSeason, splitType);
  const q = qualifies(rec);
  const str = recordStr(rec);

  if (rec.total === 0) {
    return `<div class="record-cell">—</div>`;
  }
  if (q === '5series') {
    return `<div class="record-cell hot">${str}</div>`;
  }
  if (q === '4series') {
    return `<div class="record-cell has-record" style="color:var(--gold)">${str}</div>`;
  }
  return `<div class="record-cell has-record">${str}</div>`;
}

function renderStatusCell(teamKey) {
  const home = buildSplitRecord(teamKey, currentMonth, currentSeason, 'Home');
  const away = buildSplitRecord(teamKey, currentMonth, currentSeason, 'Away');
  const fav  = buildSplitRecord(teamKey, currentMonth, currentSeason, 'Fav');
  const dog  = buildSplitRecord(teamKey, currentMonth, currentSeason, 'Dog');

  const hasPlay = [home, away, fav, dog].some(r => qualifies(r) === '5series');
  const onDeck  = !hasPlay && [home, away, fav, dog].some(r => qualifies(r) === '4series');
  const hasData = [home, away, fav, dog].some(r => r.total > 0);

  if (!hasData) return `<div class="status-cell"><span class="ghost-icon">👻</span></div>`;
  if (hasPlay)  return `<div class="status-cell"><span class="play-badge">Play On</span></div>`;
  if (onDeck)   return `<div class="status-cell"><span class="on-deck-badge">On Deck</span></div>`;
  return `<div class="status-cell"><span class="ghost-icon">👻</span></div>`;
}

function renderTeamRow(team) {
  const homeRec = buildSplitRecord(team.key, currentMonth, currentSeason, 'Home');
  const hasAny = homeRec.total > 0 || buildSplitRecord(team.key, currentMonth, currentSeason, 'Away').total > 0;
  const ghostClass = !hasAny ? ' ghost' : '';

  return `
    <div class="team-row${ghostClass}">
      <div class="team-cell">
        <span class="team-abbr">${team.abbr}</span>
        <div>
          <div style="font-size:12px;font-weight:600;color:var(--gray-600);line-height:1.2">${team.name}</div>
          <div class="team-links">
            <a class="team-link" href="#">Stats</a>
            <a class="team-link" href="#">Schedule</a>
            <a class="team-link" href="#">Roster</a>
          </div>
        </div>
      </div>
      ${renderRecordCell(team.key, 'Home')}
      ${renderRecordCell(team.key, 'Fav')}
      ${renderRecordCell(team.key, 'Away')}
      ${renderRecordCell(team.key, 'Dog')}
      <div class="record-cell" style="font-size:12px;color:var(--gray-400)">—</div>
      <div class="record-cell" style="font-size:12px;color:var(--gray-400)">—</div>
      ${renderStatusCell(team.key)}
    </div>
  `;
}

function renderConference(confName, teams, isOnDeck) {
  const headerClass = isOnDeck ? 'conf-header on-deck-header' : 'conf-header';
  return `
    <div class="conf-block">
      <div class="${headerClass}">
        <div class="conf-name">${confName}</div>
        <div class="col-label">Line</div>
        <div class="col-label">Home</div>
        <div class="col-label">Favs</div>
        <div class="col-label">Away</div>
        <div class="col-label">Dogs</div>
        <div class="col-label">Play On</div>
        <div class="col-label">Foe</div>
        <div class="col-label">Status</div>
      </div>
      ${teams.map(t => renderTeamRow(t)).join('')}
    </div>
  `;
}

function renderTable() {
  const area = document.getElementById('table-area');

  // Compute 5-series and 4-series teams
  const all5 = [], all4 = [], allOther = [];
  const allTeams = [...TEAMS.eastern, ...TEAMS.western];

  allTeams.forEach(t => {
    const splits = ['Home','Away','Fav','Dog'];
    const has5 = splits.some(s => qualifies(buildSplitRecord(t.key, currentMonth, currentSeason, s)) === '5series');
    const has4 = splits.some(s => qualifies(buildSplitRecord(t.key, currentMonth, currentSeason, s)) === '4series');
    if (has5) all5.push(t);
    else if (has4) all4.push(t);
    else allOther.push(t);
  });

  let html = '';

  if (currentView === 'league') {
    if (all5.length > 0) {
      html += `<div class="section-badge">⚡ 5 Series — Meat &amp; Potatoes</div>`;
      html += renderConference('Active Qualifiers', all5, false);
    }
    if (all4.length > 0) {
      html += `<div class="section-badge on-deck">👁 4 Series — On Deck Circle</div>`;
      html += renderConference('On Deck', all4, true);
    }
    if (allOther.length > 0) {
      html += `<div class="section-badge on-deck">— No Current Edge</div>`;
      html += renderConference('All Other Teams', allOther, true);
    }
  } else {
    // Division view
    html += `<div class="section-badge">🏀 Eastern Conference</div>`;
    html += renderConference('Eastern', TEAMS.eastern, false);
    html += `<div class="section-badge">🌐 Western Conference</div>`;
    html += renderConference('Western', TEAMS.western, false);
  }

  area.innerHTML = html;
}

// Init
document.getElementById('header-date').textContent =
  new Date().toLocaleDateString('en-US', {month:'2-digit', day:'2-digit'});
renderTable();
</script>

</div>
@endsection