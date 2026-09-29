@extends('layouts.default')

@section('seo_title', 'Score Buzz')

@push('gt-head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600;700&display=swap">
<style>
#sbz-root{
    --bg:#f7f8fa; --surface:#fff; --surface-2:#fbfcfd;
    --ink:#141a22; --ink-2:#3c4753; --muted:#6b7683; --faint:#9aa4af;
    --line:#e6e9ee; --line-2:#eef1f4; --accent:#d7263d;
    --good:#0f7a4d; --good-bg:#e7f3ec; --bad:#b23a48; --bad-bg:#f6e9eb;
    --push:#8a6d00; --push-bg:#f4efdd;
    --shadow:0 1px 2px rgba(20,26,34,.05),0 6px 18px rgba(20,26,34,.05); --radius:14px;
  }#sbz-root *{box-sizing:border-box}#sbz-root{margin:0;background:var(--bg);color:var(--ink);font-family:"Barlow",-apple-system,Segoe UI,Roboto,Arial,sans-serif;-webkit-font-smoothing:antialiased;}#sbz-root .wrap{max-width:1100px;margin:0 auto;padding:20px 16px 48px;}#sbz-root .board{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}#sbz-root .board-head{padding:16px 18px 0;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5;background:var(--surface);}#sbz-root .scope-row{display:flex;align-items:center;gap:22px;flex-wrap:wrap;}#sbz-root .scope{appearance:none;border:0;background:none;cursor:pointer;font-family:inherit;font-weight:600;font-size:19px;color:var(--ink);padding:2px 0 4px;position:relative;opacity:.55;transition:opacity .12s;}#sbz-root .scope:hover{opacity:.85}#sbz-root .scope.on{opacity:1}#sbz-root .scope.on::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:3px;background:var(--accent);border-radius:3px 3px 0 0;}#sbz-root .search-wrap{margin-left:auto;position:relative;}#sbz-root .search-wrap svg{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--faint);}#sbz-root .search{font-family:inherit;font-size:15px;color:var(--ink);background:var(--surface-2);border:1px solid var(--line);border-radius:9px;padding:8px 12px 8px 32px;width:220px;max-width:46vw;}#sbz-root .search:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px color-mix(in srgb,var(--accent) 18%,transparent);}#sbz-root .conf-row{display:flex;gap:2px;overflow-x:auto;padding:12px 0 0;scrollbar-width:thin;}#sbz-root .conf{appearance:none;border:0;background:none;cursor:pointer;white-space:nowrap;font-family:inherit;font-weight:600;font-size:14.5px;color:var(--muted);padding:6px 12px 12px;position:relative;}#sbz-root .conf:hover{color:var(--ink-2)}#sbz-root .conf.on{color:var(--ink)}#sbz-root .conf.on::after{content:"";position:absolute;left:12px;right:12px;bottom:0;height:2.5px;background:var(--ink);border-radius:2px 2px 0 0;}#sbz-root .summary{display:flex;align-items:center;gap:8px 16px;flex-wrap:wrap;padding:12px 18px;background:var(--surface-2);border-bottom:1px solid var(--line);font-size:13px;color:var(--muted);}#sbz-root .summary .count{font-weight:700;color:var(--ink);}#sbz-root .summary .stat b{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:15px;color:var(--ink-2);font-variant-numeric:tabular-nums;}#sbz-root .summary .sep{color:var(--line);}#sbz-root .body{padding:16px 18px 22px;background:var(--bg);}#sbz-root .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:12px;}#sbz-root .group-head{display:flex;align-items:center;gap:10px;margin:20px 2px 10px;}#sbz-root .group-head:first-child{margin-top:2px;}#sbz-root .group-head h3{margin:0;font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:18px;letter-spacing:.4px;text-transform:uppercase;color:var(--ink);}#sbz-root .group-head .gline{flex:1;height:1px;background:var(--line);}#sbz-root .group-head .gcount{font-size:12px;color:var(--muted);font-weight:600;}#sbz-root .game{background:var(--surface);border:1px solid var(--line);border-radius:12px;padding:11px 13px 10px;display:flex;flex-direction:column;gap:9px;box-shadow:0 1px 2px rgba(20,26,34,.04);}#sbz-root .game-top{display:flex;align-items:center;gap:6px;}#sbz-root .conf-badge{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:11px;letter-spacing:.4px;text-transform:uppercase;padding:2px 7px;border-radius:5px;color:#fff;line-height:1.35;}#sbz-root .g-date{margin-left:auto;font-size:12px;color:var(--faint);font-weight:600;font-variant-numeric:tabular-nums;}#sbz-root .g-final{font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:11px;letter-spacing:.6px;text-transform:uppercase;color:var(--muted);}#sbz-root .teams{display:flex;flex-direction:column;gap:3px;}#sbz-root .team{display:grid;grid-template-columns:1fr auto;align-items:center;gap:8px;padding:3px 4px;border-radius:7px;}#sbz-root .team.win{background:color-mix(in srgb,var(--accent) 7%,transparent);}#sbz-root .t-name{display:flex;align-items:center;gap:7px;min-width:0;}#sbz-root .t-name .nm{font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:18px;color:var(--ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}#sbz-root .team.win .nm{color:var(--ink);font-weight:700;}#sbz-root .t-fav{font-size:11px;font-weight:700;color:var(--muted);font-variant-numeric:tabular-nums;}#sbz-root .t-score{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:22px;color:var(--ink-2);font-variant-numeric:tabular-nums;min-width:26px;text-align:right;}#sbz-root .team.win .t-score{color:var(--ink);}#sbz-root .tick{width:6px;display:inline-block;color:transparent;font-weight:700;}#sbz-root .win .tick{color:var(--accent);}#sbz-root .g-foot{display:flex;align-items:center;gap:7px;flex-wrap:wrap;padding-top:2px;border-top:1px solid var(--line-2);margin-top:1px;}#sbz-root .pill{display:inline-flex;align-items:baseline;gap:5px;font-size:12px;font-weight:600;padding:3px 8px;border-radius:6px;background:var(--surface-2);color:var(--ink-2);font-variant-numeric:tabular-nums;}#sbz-root .pill .k{color:var(--muted);font-size:10.5px;font-weight:700;letter-spacing:.4px;text-transform:uppercase;}#sbz-root .pill.good{background:var(--good-bg);color:var(--good);}#sbz-root .pill.bad{background:var(--bad-bg);color:var(--bad);}#sbz-root .pill.push{background:var(--push-bg);color:var(--push);}#sbz-root .pill.good .k, #sbz-root .pill.bad .k, #sbz-root .pill.push .k{color:inherit;opacity:.7;}#sbz-root .empty{text-align:center;padding:56px 20px;color:var(--muted);}#sbz-root .empty .big{font-family:"Barlow Condensed",sans-serif;font-size:22px;color:var(--ink-2);font-weight:700;margin-bottom:4px;}#sbz-root .foot-note{text-align:center;color:var(--faint);font-size:12px;margin-top:16px;}@media (max-width:520px){#sbz-root .scope{font-size:17px}#sbz-root .grid{grid-template-columns:1fr;}#sbz-root .search{width:150px;}}
  #sbz-root .board-head{position:static;}   /* site header already sticky; drop the board's own sticky */
  #sbz-root{padding-block:8px 0;}
    /* ---- Score Buzz per-team board (reused from the team cards) ---- */
    .sbb { --gt-accent:#b3123a; padding-top: 2px; }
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
    .sbb-body { max-height: 520px; overflow-y: auto; scrollbar-width: thin; }
    .sbb-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 9px; }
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

    /* Team Score Buzz section chrome */
    #sbz-root .sbz-team{ max-width:1100px; margin:26px auto 0; padding:0 16px; }
    #sbz-root .sbz-team-head{ display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:12px; }
    #sbz-root .sbz-team-head h2{ margin:0; font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:23px; color:var(--ink); letter-spacing:.3px; }
    /* Custom team picker (native select can't show logos) */
    #sbz-root .sbz-select{ position:relative; }
    #sbz-root .sbz-select-btn{ display:flex; align-items:center; gap:9px; font:inherit; font-size:14px; font-weight:600; color:var(--ink); background:var(--surface); border:1px solid var(--line); border-radius:9px; padding:7px 12px; min-width:200px; cursor:pointer; text-align:left; }
    #sbz-root .sbz-select-btn:hover{ border-color:var(--gt-accent,#b3123a); }
    #sbz-root .sbz-select-btn .cur-name{ flex:1 1 auto; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    #sbz-root .sbz-select-btn .caret{ flex:0 0 auto; width:10px; height:10px; opacity:.5; transition:transform .15s; }
    #sbz-root .sbz-select.open .sbz-select-btn .caret{ transform:rotate(180deg); }
    #sbz-root .sbz-team-logo{ width:24px; height:24px; flex:0 0 auto; object-fit:contain; }
    #sbz-root .sbz-select-menu{ display:none; position:absolute; z-index:40; top:calc(100% + 6px); left:0; min-width:240px; max-height:340px; overflow-y:auto; background:var(--surface); border:1px solid var(--line); border-radius:11px; box-shadow:0 16px 40px rgba(15,22,35,.22); padding:6px; }
    #sbz-root .sbz-select.open .sbz-select-menu{ display:block; }
    #sbz-root .sbz-opt{ display:flex; align-items:center; gap:10px; width:100%; font:inherit; font-size:14px; font-weight:600; color:var(--ink); background:transparent; border:0; border-radius:8px; padding:7px 10px; cursor:pointer; text-align:left; }
    #sbz-root .sbz-opt:hover{ background:#f1f3f6; }
    #sbz-root .sbz-opt.is-sel{ background:var(--gt-accent,#b3123a); color:#fff; }
    #sbz-root .sbz-opt img{ width:22px; height:22px; flex:0 0 auto; object-fit:contain; }
    #sbz-root .sbz-team-card{ background:var(--surface); border:1px solid var(--line); border-radius:var(--radius); box-shadow:var(--shadow); padding:14px 16px 16px; }
</style>
@endpush

@section('content')
<div id="sbz-root" class="sbz-page">
<div class="wrap">
  <div class="board">
    <div class="board-head">
      <div class="scope-row" id="scopeRow" role="tablist" aria-label="Week">
        @forelse($weeks as $i => $w)
          <button class="scope {{ $i === 0 ? 'on' : '' }}" role="tab" data-scope="week-{{ $w }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $i === 0 ? 'This Week' : ($i === 1 ? 'Last Week' : 'Week '.$w) }}</button>
        @empty
          <button class="scope on" role="tab" data-scope="byconf" aria-selected="true">All games</button>
        @endforelse
        <button class="scope" role="tab" data-scope="byconf" aria-selected="false">By conf</button>
        <label class="search-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <input id="search" class="search" type="search" placeholder="Team or date…" autocomplete="off" aria-label="Search by team or date">
        </label>
      </div>
      <div class="conf-row" id="confRow" role="tablist" aria-label="Conference"></div>
    </div>
    <div class="summary" id="summary"></div>
    <div class="body"><div id="board"></div></div>
  </div>
  <p class="foot-note">Score Buzz — CFB 2026 season, live from score_buzz_series.@if($latestDate) Latest games {{ \Carbon\Carbon::parse($latestDate)->format('M j') }}.@endif</p>
</div>

  <section class="sbz-team" id="team-score-buzz" aria-label="Team Score Buzz">
    <div class="sbz-team-head">
      <h2>Team Score Buzz</h2>
      @php $sbCur = $sbTeams->firstWhere('team_id', $sbTeamId); @endphp
      <div class="sbz-select" id="sbzTeamPicker" data-url="{{ url('score-buzz') }}">
        <button type="button" class="sbz-select-btn" aria-haspopup="listbox" aria-expanded="false">
          <img class="sbz-team-logo" src="{{ asset($sbCur->logo ?? 'img/football.png') }}" alt=""
               onerror="this.onerror=null;this.src='{{ asset('img/football.png') }}'">
          <span class="cur-name">{{ $sbTeamName }}</span>
          <svg class="caret" viewBox="0 0 12 8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 1.5l5 5 5-5"/></svg>
        </button>
        <div class="sbz-select-menu" role="listbox" aria-label="Pick a team">
          @foreach($sbTeams as $t)
            <button type="button" class="sbz-opt {{ (int) $t->team_id === (int) $sbTeamId ? 'is-sel' : '' }}"
                    role="option" aria-selected="{{ (int) $t->team_id === (int) $sbTeamId ? 'true' : 'false' }}"
                    data-team="{{ $t->team_id }}">
              <img src="{{ asset($t->logo) }}" alt="" onerror="this.onerror=null;this.src='{{ asset('img/football.png') }}'">
              <span>{{ $t->team_name }}</span>
            </button>
          @endforeach
        </div>
      </div>
    </div>
    <div class="sbz-team-card">
      <div class="sbb" data-sbb data-sbb-team="{{ $sbTeamName }}">
        <script type="application/json" class="sbb-data">{!! json_encode($sbTeamBoard) !!}</script>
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
    </div>
  </section>
</div>
@endsection

@section('pagescript')
<script>
const GAMES = @json($games);
const CONFS = [
  {code:"ALL",label:"All"},{code:"SEC",label:"SEC",color:"#8a1538"},{code:"Big Ten",label:"Big Ten",color:"#0b1f4d"},
  {code:"Big 12",label:"Big 12",color:"#c8102e"},{code:"ACC",label:"ACC",color:"#013ca6"},{code:"MWC",label:"MWC",color:"#1f7a4d"},
  {code:"AAC",label:"AAC",color:"#0088ce"},{code:"MAC",label:"MAC",color:"#b5651d"},{code:"Sun Belt",label:"Sun Belt",color:"#d2492a"},
  {code:"C-USA",label:"C-USA",color:"#3d5a80"},{code:"Pac-10",label:"Pac-10",color:"#2d6a4f"},{code:"Ind",label:"Ind",color:"#4a4a4a"},
];
const CONF_COLOR = Object.fromEntries(CONFS.filter(c=>c.color).map(c=>[c.code,c.color]));
const CONF_ORDER = CONFS.filter(c=>c.code!=="ALL").map(c=>c.code);

// Dates present, newest first (kept for the footer + search).
const DATES = [...new Set(GAMES.map(g=>g.date))].sort().reverse();
const LATEST = DATES[0] || null;
const CURRENT_WEEK = @json($currentWeek);

// Start on the active week tab ("This Week"), falling back to By conf.
let scope = document.querySelector('.scope.on')?.dataset.scope || "byconf", conf="ALL", q="";
function fmtLine(n){ if(n===null||n===undefined) return ""; return (n>0?"+":"")+n; }
function fmtDate(d){ const [Y,M,D]=d.split("-"); return (+M)+"/"+(+D); }

const confRow=document.getElementById("confRow");
CONFS.forEach(c=>{const b=document.createElement("button");b.className="conf"+(c.code==="ALL"?" on":"");b.textContent=c.label;b.dataset.conf=c.code;b.setAttribute("role","tab");confRow.appendChild(b);});

function inScope(g){
  if(scope==="byconf") return true;
  if(scope.slice(0,5)==="week-") return g.week===+scope.slice(5);   // one CFB week
  return true;
}
function current(){
  let list=GAMES.filter(inScope);
  if(conf!=="ALL") list=list.filter(g=>g.teamConf===conf||g.foeConf===conf);
  if(q){const s=q.toLowerCase();list=list.filter(g=>g.team.toLowerCase().includes(s)||g.foe.toLowerCase().includes(s)||fmtDate(g.date).includes(s)||g.date.includes(s));}
  list.sort((a,b)=> a.date<b.date?1:a.date>b.date?-1:0);
  return list;
}
function card(g){
  const teamWin=(g.su||"").toUpperCase()==="W", foeWin=(g.su||"").toUpperCase()==="L";
  const foeLine=g.line===null?null:-g.line;
  const badgeConf=g.teamConf;
  const badge=`<span class="conf-badge" style="background:${CONF_COLOR[badgeConf]||'#4a4a4a'}">${badgeConf}</span>`+
    (g.foeConf&&g.foeConf!==g.teamConf?`<span class="conf-badge" style="background:${CONF_COLOR[g.foeConf]||'#4a4a4a'};opacity:.7">${g.foeConf}</span>`:"");
  const row=(name,score,win,line)=>`<div class="team ${win?'win':''}"><span class="t-name"><span class="tick">▸</span><span class="nm">${name}</span>${(line!==null&&line!==0)?`<span class="t-fav">${fmtLine(line)}</span>`:''}</span><span class="t-score">${score}</span></div>`;
  const a=(g.ats||"").toUpperCase();
  const atsPill = a==="W"?`<span class="pill good"><span class="k">ATS</span>${g.team} cover</span>`
                : a==="L"?`<span class="pill bad"><span class="k">ATS</span>${g.team} no cover</span>`
                : a?`<span class="pill push"><span class="k">ATS</span>Push</span>`:"";
  const o=(g.ou||"").toUpperCase();
  const ouPill = o==="O"?`<span class="pill good"><span class="k">O/U</span>${g.oul??''} Over</span>`
               : o==="U"?`<span class="pill bad"><span class="k">O/U</span>${g.oul??''} Under</span>`
               : o?`<span class="pill push"><span class="k">O/U</span>${g.oul??''} Push</span>`:"";
  return `<div class="game"><div class="game-top">${badge}<span class="g-final">Final</span><span class="g-date">${fmtDate(g.date)}</span></div>
    <div class="teams">${row(g.team,g.ts,teamWin,g.line)}${row(g.foe,g.fs,foeWin,foeLine)}</div>
    <div class="g-foot"><span class="pill"><span class="k">Total</span>${g.ts+g.fs}</span>${atsPill}${ouPill}</div></div>`;
}
function render(){
  const list=current();
  const sum=document.getElementById("summary"), board=document.getElementById("board");
  const scopeName=scope==="byconf"?"Season by conference":(document.querySelector('.scope.on')?.textContent.trim()||"This week");
  sum.innerHTML=list.length?`<span class="count">${list.length} game${list.length!==1?'s':''}</span><span class="sep">•</span>${scopeName}${conf!=="ALL"?' <span class="sep">•</span> '+conf:''}`:`<span class="count">No games</span>`;
  if(!list.length){board.innerHTML=`<div class="empty"><div class="big">Nothing on the board</div><div>No finals match this filter. Try “All”, another view, or clear the search.</div></div>`;return;}
  if(scope==="byconf"){
    let html="";
    CONF_ORDER.forEach(code=>{
      const gs=list.filter(g=>g.teamConf===code||g.foeConf===code);
      if(!gs.length) return;
      // de-dupe within a conference section
      const seen=new Set(); const uniq=gs.filter(g=>{const k=g.date+g.team+g.foe; if(seen.has(k))return false;seen.add(k);return true;});
      html+=`<div class="group-head"><h3>${code}</h3><span class="gline"></span><span class="gcount">${uniq.length} game${uniq.length!==1?'s':''}</span></div><div class="grid">${uniq.map(card).join("")}</div>`;
    });
    board.innerHTML=html;
  } else {
    board.innerHTML=`<div class="grid">${list.map(card).join("")}</div>`;
  }
}
document.getElementById("scopeRow").addEventListener("click",e=>{const b=e.target.closest(".scope");if(!b)return;scope=b.dataset.scope;document.querySelectorAll(".scope").forEach(s=>{const on=s===b;s.classList.toggle("on",on);s.setAttribute("aria-selected",on);});render();});
confRow.addEventListener("click",e=>{const b=e.target.closest(".conf");if(!b)return;conf=b.dataset.conf;document.querySelectorAll(".conf").forEach(s=>s.classList.toggle("on",s===b));render();});
document.getElementById("search").addEventListener("input",e=>{q=e.target.value.trim();render();});
render();

/* ---- Per-team Score Buzz board (reused from the team cards) ---- */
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

    function renderSbb(root){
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
                    '<div class="sbb-grid">'+gs.map(function(g){return gameCard(g,team);}).join('')+'</div>';
            });
            body.innerHTML = html;
        } else {
            body.innerHTML = '<div class="sbb-grid">'+list.map(function(g){return gameCard(g,team);}).join('')+'</div>';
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
        renderSbb(root);
    }

    function initAll(){ document.querySelectorAll('.sbb[data-sbb]').forEach(initBoard); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAll);
    else initAll();

    document.addEventListener('click', function (e){
        var sc = e.target.closest('.sbb-scope');
        if (sc){ var root=sc.closest('.sbb'); if(!root) return; initBoard(root);
            STATE.get(root).scope = sc.getAttribute('data-scope');
            root.querySelectorAll('.sbb-scope').forEach(function(b){ var on=b===sc; b.classList.toggle('is-on',on); b.setAttribute('aria-selected',on); });
            renderSbb(root); return;
        }
        var ch = e.target.closest('.sbb-foe');
        if (ch){ var r=ch.closest('.sbb'); if(!r) return; initBoard(r);
            STATE.get(r).foe = ch.getAttribute('data-foe');
            r.querySelectorAll('.sbb-foe').forEach(function(b){ var on=b===ch; b.classList.toggle('is-on',on); b.setAttribute('aria-selected',on); });
            renderSbb(r);
        }
    });
    document.addEventListener('input', function (e){
        var inp = e.target.closest('.sbb-search'); if(!inp) return;
        var root = inp.closest('.sbb'); if(!root) return; initBoard(root);
        STATE.get(root).q = inp.value.trim(); renderSbb(root);
    });
})();

/* Team picker: custom dropdown with logos (native select can't show images) */
(function(){
    var picker = document.getElementById('sbzTeamPicker');
    if(!picker) return;
    var btn  = picker.querySelector('.sbz-select-btn');
    var base = picker.getAttribute('data-url');
    function close(){ picker.classList.remove('open'); btn.setAttribute('aria-expanded','false'); }
    btn.addEventListener('click', function(e){
        e.stopPropagation();
        var open = picker.classList.toggle('open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if(open){ var sel = picker.querySelector('.sbz-opt.is-sel'); if(sel){ sel.scrollIntoView({block:'center'}); } }
    });
    picker.querySelectorAll('.sbz-opt').forEach(function(opt){
        opt.addEventListener('click', function(){
            window.location.href = base + '?team=' + encodeURIComponent(opt.getAttribute('data-team')) + '#team-score-buzz';
        });
    });
    document.addEventListener('click', function(e){ if(!picker.contains(e.target)) close(); });
    document.addEventListener('keydown', function(e){ if(e.key === 'Escape') close(); });
})();
</script>
@endsection
