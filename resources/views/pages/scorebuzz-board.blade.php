@extends('layouts.default')

@section('seo_title', ($leagueLabel ?? 'CFB').' Score Buzz')

@push('gt-head')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600;700&display=swap">
<style>
#sbz-root{
    --bg:#f7f8fa; --surface:#fff; --surface-2:#fbfcfd;
    --ink:#141a22; --ink-2:#3c4753; --muted:#6b7683; --faint:#9aa4af;
    --line:#e6e9ee; --line-2:#eef1f4; --accent:#c0561f;
    --good:#0f7a4d; --good-bg:#e7f3ec; --bad:#b23a48; --bad-bg:#f6e9eb;
    --push:#8a6d00; --push-bg:#f4efdd;
    --shadow:0 1px 2px rgba(20,26,34,.05),0 6px 18px rgba(20,26,34,.05); --radius:14px;
  }#sbz-root *{box-sizing:border-box}#sbz-root{margin:0;background:var(--bg);color:var(--ink);font-family:"Barlow",-apple-system,Segoe UI,Roboto,Arial,sans-serif;-webkit-font-smoothing:antialiased;}#sbz-root .wrap{max-width:1100px;margin:0 auto;padding:20px 16px 48px;}#sbz-root .board{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;}#sbz-root .board-head{padding:16px 18px 0;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5;background:var(--surface);}#sbz-root .scope-row{display:flex;align-items:center;gap:22px;flex-wrap:wrap;}#sbz-root .scope{appearance:none;border:0;background:none;cursor:pointer;font-family:inherit;font-weight:600;font-size:19px;color:var(--ink);padding:2px 0 4px;position:relative;opacity:.55;transition:opacity .12s;}#sbz-root .scope:hover{opacity:.85}#sbz-root .scope.on{opacity:1}#sbz-root .scope.on::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:3px;background:var(--accent);border-radius:3px 3px 0 0;}#sbz-root .search-wrap{margin-left:auto;position:relative;}#sbz-root .search-wrap svg{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:15px;height:15px;color:var(--faint);}#sbz-root .search{font-family:inherit;font-size:15px;color:var(--ink);background:var(--surface-2);border:1px solid var(--line);border-radius:9px;padding:8px 12px 8px 32px;width:220px;max-width:46vw;}#sbz-root .search:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px color-mix(in srgb,var(--accent) 18%,transparent);}#sbz-root .conf-row{display:flex;gap:2px;overflow-x:auto;padding:12px 0 0;scrollbar-width:thin;}#sbz-root .conf{appearance:none;border:0;background:none;cursor:pointer;white-space:nowrap;font-family:inherit;font-weight:600;font-size:14.5px;color:var(--muted);padding:6px 12px 12px;position:relative;}#sbz-root .conf:hover{color:var(--ink-2)}#sbz-root .conf.on{color:var(--ink)}#sbz-root .conf.on::after{content:"";position:absolute;left:12px;right:12px;bottom:0;height:2.5px;background:var(--ink);border-radius:2px 2px 0 0;}#sbz-root .summary{display:flex;align-items:center;gap:8px 16px;flex-wrap:wrap;padding:12px 18px;background:var(--surface-2);border-bottom:1px solid var(--line);font-size:13px;color:var(--muted);}#sbz-root .summary .count{font-weight:700;color:var(--ink);}#sbz-root .summary .stat b{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:15px;color:var(--ink-2);font-variant-numeric:tabular-nums;}#sbz-root .summary .sep{color:var(--line);}#sbz-root .body{padding:16px 18px 22px;background:var(--bg);}#sbz-root .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:12px;}#sbz-root .group-head{display:flex;align-items:center;gap:10px;margin:20px 2px 10px;}#sbz-root .group-head:first-child{margin-top:2px;}#sbz-root .group-head h3{margin:0;font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:18px;letter-spacing:.4px;text-transform:uppercase;color:var(--ink);}#sbz-root .group-head .gline{flex:1;height:1px;background:var(--line);}#sbz-root .group-head .gcount{font-size:12px;color:var(--muted);font-weight:600;}#sbz-root .game{background:var(--surface);border:1px solid var(--line);border-radius:12px;padding:11px 13px 10px;display:flex;flex-direction:column;gap:9px;box-shadow:0 1px 2px rgba(20,26,34,.04);}#sbz-root .game-top{display:flex;align-items:center;gap:6px;}#sbz-root .conf-badge{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:11px;letter-spacing:.4px;text-transform:uppercase;padding:2px 7px;border-radius:5px;color:#fff;line-height:1.35;}#sbz-root .g-date{margin-left:auto;font-size:12px;color:var(--faint);font-weight:600;font-variant-numeric:tabular-nums;}#sbz-root .g-final{font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:11px;letter-spacing:.6px;text-transform:uppercase;color:var(--muted);}#sbz-root .teams{display:flex;flex-direction:column;gap:3px;}#sbz-root .team{display:grid;grid-template-columns:1fr auto;align-items:center;gap:8px;padding:3px 4px;border-radius:7px;}#sbz-root .team.win{background:color-mix(in srgb,var(--accent) 7%,transparent);}#sbz-root .t-name{display:flex;align-items:center;gap:7px;min-width:0;}#sbz-root .t-name .nm{font-family:"Barlow Condensed",sans-serif;font-weight:600;font-size:18px;color:var(--ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}#sbz-root .team.win .nm{color:var(--ink);font-weight:700;}#sbz-root .t-fav{font-size:11px;font-weight:700;color:var(--muted);font-variant-numeric:tabular-nums;}#sbz-root .t-score{font-family:"Barlow Condensed",sans-serif;font-weight:700;font-size:22px;color:var(--ink-2);font-variant-numeric:tabular-nums;min-width:26px;text-align:right;}#sbz-root .team.win .t-score{color:var(--ink);}#sbz-root .tick{width:6px;display:inline-block;color:transparent;font-weight:700;}#sbz-root .win .tick{color:var(--accent);}#sbz-root .g-foot{display:flex;align-items:center;gap:7px;flex-wrap:wrap;padding-top:2px;border-top:1px solid var(--line-2);margin-top:1px;}#sbz-root .pill{display:inline-flex;align-items:baseline;gap:5px;font-size:12px;font-weight:600;padding:3px 8px;border-radius:6px;background:var(--surface-2);color:var(--ink-2);font-variant-numeric:tabular-nums;}#sbz-root .pill .k{color:var(--muted);font-size:10.5px;font-weight:700;letter-spacing:.4px;text-transform:uppercase;}#sbz-root .pill.good{background:var(--good-bg);color:var(--good);}#sbz-root .pill.bad{background:var(--bad-bg);color:var(--bad);}#sbz-root .pill.push{background:var(--push-bg);color:var(--push);}#sbz-root .pill.good .k, #sbz-root .pill.bad .k, #sbz-root .pill.push .k{color:inherit;opacity:.7;}#sbz-root .empty{text-align:center;padding:56px 20px;color:var(--muted);}#sbz-root .empty .big{font-family:"Barlow Condensed",sans-serif;font-size:22px;color:var(--ink-2);font-weight:700;margin-bottom:4px;}#sbz-root .foot-note{text-align:center;color:var(--faint);font-size:12px;margin-top:16px;}@media (max-width:520px){#sbz-root .scope{font-size:17px}#sbz-root .grid{grid-template-columns:1fr;}#sbz-root .search{width:150px;}}
  #sbz-root .board-head{position:static;}   /* site header already sticky; drop the board's own sticky */
  #sbz-root{padding-block:8px 0;}
    /* ---- Score Buzz per-team board (reused from the team cards) ---- */
    .sbb { --gt-accent:#c0561f; padding-top: 2px; }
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

    /* Card view: a touch denser so more fit per row. */
    #sbz-root .grid{ grid-template-columns:repeat(auto-fill,minmax(272px,1fr)); }

    /* Card / List view toggle (rides in the summary bar, right-aligned). */
    #sbz-root .sbz-view{ margin-left:auto; display:inline-flex; background:var(--surface); border:1px solid var(--line); border-radius:8px; overflow:hidden; }
    #sbz-root .vbtn{ appearance:none; border:0; background:none; cursor:pointer; font-family:inherit; font-weight:700; font-size:12px; color:var(--muted); padding:5px 11px; display:inline-flex; align-items:center; gap:5px; }
    #sbz-root .vbtn+.vbtn{ border-left:1px solid var(--line); }
    #sbz-root .vbtn.on{ background:var(--accent); color:#fff; }

    /* List view: dense one-line ledger. */
    #sbz-root .sbz-list{ border:1px solid var(--line); border-radius:12px; overflow:hidden; background:var(--surface); }
    #sbz-root .lhead,#sbz-root .lrow{ display:grid; grid-template-columns:72px minmax(0,2.3fr) 40px 60px 40px; align-items:center; gap:12px; padding:8px 14px; }
    #sbz-root .lhead{ background:var(--surface-2); font-size:10px; font-weight:700; letter-spacing:.4px; text-transform:uppercase; color:var(--faint); }
    #sbz-root .lhead span:last-child{ justify-self:end; }
    #sbz-root .lrow{ border-top:1px solid var(--line); }
    #sbz-root .lrow:hover{ background:var(--surface-2); }
    #sbz-root .lconf{ display:flex; gap:3px; flex-wrap:wrap; }
    #sbz-root .lconf .ldate{ flex:0 0 100%; margin-top:3px; font-size:10.5px; color:var(--faint); font-weight:600; font-variant-numeric:tabular-nums; }
    #sbz-root .lmu{ display:flex; flex-direction:column; gap:1px; min-width:0; }
    #sbz-root .lt{ display:grid; grid-template-columns:7px 20px minmax(0,1fr) auto 2.6ch; align-items:start; column-gap:6px; min-width:0; }
    #sbz-root .lt-logo{ width:20px; height:20px; object-fit:contain; align-self:center; }
    #sbz-root .lt .tick{ color:transparent; line-height:1.14; }
    #sbz-root .lt.win .tick{ color:var(--accent); }
    #sbz-root .lt .nm{ font-family:"Barlow Condensed",sans-serif; font-weight:600; font-size:16px; line-height:1.14; color:var(--ink-2); white-space:normal; overflow-wrap:break-word; }
    #sbz-root .lt.win .nm{ font-weight:700; color:var(--ink); }
    #sbz-root .lt .t-fav{ justify-self:end; font-variant-numeric:tabular-nums; }
    #sbz-root .lt .sc{ justify-self:end; text-align:right; font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:17px; color:var(--ink-2); font-variant-numeric:tabular-nums; }
    #sbz-root .lt.win .sc{ color:var(--ink); }
    #sbz-root .lats,#sbz-root .lou{ justify-self:center; text-align:center; }
    #sbz-root .ltot{ justify-self:end; font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:15px; color:var(--muted); font-variant-numeric:tabular-nums; }
    @media (max-width:640px){
      #sbz-root .lhead,#sbz-root .lrow{ grid-template-columns:56px minmax(0,2.4fr) 32px 52px; }
      #sbz-root .lhead span:nth-child(5){ display:none; }
      #sbz-root .ltot,#sbz-root .lhead span:last-child{ display:none; }
    }

    /* List view — two columns side by side (collapses on narrow screens). */
    #sbz-root .sbz-list-2col{ display:grid; grid-template-columns:1fr 1fr; gap:12px; align-items:start; }
    #sbz-root .sbz-list-2col .lhead,#sbz-root .sbz-list-2col .lrow{ grid-template-columns:54px minmax(0,2.2fr) 30px 50px 28px; gap:8px; padding:7px 11px; }
    #sbz-root .sbz-list-2col .sbb-lrow,#sbz-root .sbz-list-2col .sbb-lhead{ grid-template-columns:minmax(50px,82px) minmax(0,2.6fr) 28px 46px 24px; gap:8px; }
    #sbz-root .sbz-list-2col .sbb-lrow{ padding:7px 10px; }
    #sbz-root .sbz-list-2col .sbb-lhead{ padding:7px 10px; }
    @media (max-width:820px){ #sbz-root .sbz-list-2col{ grid-template-columns:1fr; } }

    /* Page title */
    #sbz-root .sbz-title{ margin:2px 2px 16px; }
    #sbz-root .sbz-title h1{ margin:0; font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:34px; letter-spacing:.4px; color:var(--ink); line-height:1.05; }
    #sbz-root .sbz-title h1::after{ content:""; display:block; width:46px; height:4px; margin-top:7px; background:var(--accent); border-radius:3px; }
    #sbz-root .sbz-title p{ margin:9px 0 0; color:var(--muted); font-size:14px; }
    @media (max-width:520px){ #sbz-root .sbz-title h1{ font-size:28px; } }

    /* Team-board toggle: no auto margin (search already pushes right). */
    #sbz-root .sbb-view{ margin-left:8px; }

    /* Team Score Buzz — List view (mirrors the national list). */
    #sbz-root .sbb-list{ border:1px solid var(--line); border-radius:10px; overflow:hidden; background:var(--surface); }
    #sbz-root .sbb-lrow,#sbz-root .sbb-lhead{ display:grid; grid-template-columns:minmax(72px,108px) minmax(0,2.3fr) 38px 56px 34px; gap:10px; }
    #sbz-root .sbb-lrow{ align-items:center; padding:7px 12px; border-top:1px solid var(--line); }
    #sbz-root .sbb-lrow:first-child{ border-top:0; }
    #sbz-root .sbb-lrow:hover{ background:var(--surface-2); }
    /* Column header (ATS / O/U once, not repeated per row) */
    #sbz-root .sbb-lhead{ align-items:center; padding:8px 12px; background:var(--surface-2); border-bottom:1px solid var(--line); font-size:10px; font-weight:700; letter-spacing:.4px; text-transform:uppercase; color:var(--faint); }
    #sbz-root .sbb-lhead span:nth-child(3),#sbz-root .sbb-lhead span:nth-child(4){ text-align:center; }
    #sbz-root .sbb-lhead span:last-child{ justify-self:end; }
    /* ATS result as an icon; O/U as a compact coloured value */
    #sbz-root .sbb-lats,#sbz-root .sbb-lou{ justify-self:center; text-align:center; }
    #sbz-root .ats-ico{ display:inline-flex; line-height:0; }
    #sbz-root .ats-ico svg{ display:block; }
    #sbz-root .ats-ico.push{ color:var(--muted); font-weight:800; font-size:15px; line-height:1; }
    #sbz-root .ou-v{ font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:14px; font-variant-numeric:tabular-nums; white-space:nowrap; }
    #sbz-root .ou-v.over{ color:var(--good); }
    #sbz-root .ou-v.under{ color:var(--bad); }
    #sbz-root .ou-v.push{ color:var(--push); }
    #sbz-root .sbb-lconf{ display:flex; flex-direction:column; align-items:flex-start; gap:2px; min-width:0; }
    #sbz-root .sbb-lconf .sbb-badge{ white-space:normal; overflow-wrap:break-word; line-height:1.1; }
    #sbz-root .sbb-ldate{ font-size:11px; color:var(--faint); font-weight:600; font-variant-numeric:tabular-nums; }
    #sbz-root .sbb-lmu{ display:flex; flex-direction:column; gap:1px; min-width:0; }
    /* Grid so scores line up and long names wrap (2–3 lines) instead of
       truncating: tick | name (wraps) | spread | score (fixed, right). */
    #sbz-root .sbb-lt{ display:grid; grid-template-columns:7px 20px minmax(0,1fr) auto 2.6ch; align-items:start; column-gap:6px; min-width:0; }
    #sbz-root .sbb-lt-logo{ width:20px; height:20px; object-fit:contain; align-self:center; }
    #sbz-root .sbb-lt .sbb-tick{ color:transparent; font-weight:700; line-height:1.14; }
    #sbz-root .sbb-lt.win .sbb-tick{ color:var(--accent); }
    #sbz-root .sbb-lt .nm{ font-family:"Barlow Condensed",sans-serif; font-weight:600; font-size:15px; line-height:1.14; color:var(--ink-2); white-space:normal; overflow-wrap:break-word; }
    #sbz-root .sbb-lt.win .nm{ font-weight:700; color:var(--ink); }
    #sbz-root .sbb-lt .sbb-fav{ justify-self:end; font-variant-numeric:tabular-nums; }
    #sbz-root .sbb-lt .sc{ justify-self:end; text-align:right; font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:16px; color:var(--ink-2); font-variant-numeric:tabular-nums; }
    #sbz-root .sbb-lt.win .sc{ color:var(--ink); }
    #sbz-root .sbb-ltot{ justify-self:end; font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:14px; color:var(--muted); font-variant-numeric:tabular-nums; }
    @media (max-width:640px){
      #sbz-root .sbb-lrow,#sbz-root .sbb-lhead{ grid-template-columns:minmax(58px,90px) minmax(0,2.4fr) 30px 48px; }
      #sbz-root .sbb-lhead span:nth-child(5){ display:none; }
      #sbz-root .sbb-ltot{ display:none; }
    }

    /* Marc's CF_Games header panel: SU / ATS / OUATS for the chosen week
       beside the same lines for the season. Ruled like his screen so the two
       columns read across rather than down. */
    #sbz-root .mstats{ background:var(--surface); border-bottom:1px solid var(--line); padding:14px 18px 16px; }
    #sbz-root .mstats-tbl{ width:100%; max-width:640px; margin:0 auto; border-collapse:separate; border-spacing:0;
        table-layout:fixed; font-variant-numeric:tabular-nums; }
    #sbz-root .mstats-tbl th,#sbz-root .mstats-tbl td{ padding:6px 12px; text-align:right; white-space:nowrap; }
    #sbz-root .mstats-tbl th:nth-child(2),#sbz-root .mstats-tbl td:nth-child(2),
    #sbz-root .mstats-tbl th:nth-child(3),#sbz-root .mstats-tbl td:nth-child(3){ width:31%; }
    #sbz-root .mstats-tbl th:nth-child(3),#sbz-root .mstats-tbl td:nth-child(3){ background:#f1f4f9; }
    #sbz-root .mstats-tbl thead th:nth-child(3){ border-radius:8px 8px 0 0; }
    #sbz-root .mstats-tbl tbody tr:last-child td:nth-child(3){ border-radius:0 0 8px 8px; }
    #sbz-root .mstats-tbl th:first-child,#sbz-root .mstats-tbl td:first-child{ text-align:left; padding-left:0; font-weight:600; color:var(--muted); font-size:12.5px; }
    #sbz-root .mstats-tbl thead th{ font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:12px; letter-spacing:.5px; text-transform:uppercase; color:var(--muted); border-bottom:1px solid var(--line); }
    #sbz-root .mstats-tbl thead th.now{ color:var(--ink); }
    #sbz-root .mstats-tbl tbody tr+tr td{ border-top:1px solid var(--line-2); }
    #sbz-root .mstats-tbl tbody tr.mstats-split td{ border-top:2px solid var(--line); }
    #sbz-root .mstats-tbl tbody tr.mstats-split td:first-child{ color:var(--ink-2); }
    #sbz-root .mstats-v{ font-family:"Barlow Condensed",sans-serif; font-weight:700; font-size:17px; color:var(--ink-2); }
    #sbz-root .mstats-tbl td.now .mstats-v{ color:var(--ink); }
    #sbz-root .mstats-k{ font-size:11px; font-weight:700; color:var(--faint); margin-left:3px; }
    #sbz-root .mstats-pct{ font-size:12px; font-weight:700; color:var(--muted); margin-left:6px; }
    #sbz-root .mstats-note{ max-width:640px; margin:10px auto 0; font-size:11px; color:var(--faint); line-height:1.45; }
    #sbz-root .mstats-note b{ color:var(--muted); font-weight:700; }
    /* On a phone the two columns met in the middle - "58 O 56 U 0 T" ran
       straight into the season's "538 O 512 U 0 T". Smaller figures, tighter
       cells, and the percentage drops under its record rather than beside it. */
    @media (max-width:560px){
        #sbz-root .mstats{ padding:10px 10px 12px; }
        #sbz-root .mstats-tbl th,#sbz-root .mstats-tbl td{ padding:6px 6px; }
        #sbz-root .mstats-tbl th:first-child,#sbz-root .mstats-tbl td:first-child{ font-size:11px; }
        #sbz-root .mstats-v{ font-size:14px; }
        #sbz-root .mstats-k{ font-size:9.5px; margin-left:2px; }
        #sbz-root .mstats-pct{ display:block; margin-left:0; font-size:10px; }
    }
</style>
@endpush

@section('content')
<div id="sbz-root" class="sbz-page">
<div class="wrap">
  @php
    // CFB groups by conference; NFL and NBA group by division. Both come from
    // the controller now so a fourth sport does not need this line edited.
    $confWord = $confWord ?? ((($sport ?? 'cfb') === 'cfb') ? 'conference' : 'division');
    $byConfLabel = $confWord === 'division' ? 'By division' : 'By conf';
    $defaultLogo = $defaultLogo ?? 'img/helmets/default.png';
  @endphp
  <header class="sbz-title">
    <h1>{{ $leagueLabel ?? 'CFB' }} Score Buzz</h1>
    <p>{{ $leagueLabel ?? 'CFB' }} 2026 finals — ATS, O/U and totals, by week or {{ $confWord }}.</p>
  </header>
  <div class="board">
    <div class="board-head">
      <div class="scope-row" id="scopeRow" role="tablist" aria-label="Week">
        @forelse($weeks as $i => $w)
          <button class="scope {{ $i === 0 ? 'on' : '' }}" role="tab" data-scope="week-{{ $w }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ ($weekLabels ?? [])[$i] ?? 'This Week' }}</button>
        @empty
          <button class="scope on" role="tab" data-scope="byconf" aria-selected="true">All games</button>
        @endforelse
        <button class="scope" role="tab" data-scope="ytd" aria-selected="false">YTD</button>
        <button class="scope" role="tab" data-scope="byconf" aria-selected="false">{{ $byConfLabel }}</button>
        <label class="search-wrap">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <input id="search" class="search" type="search" placeholder="Team or date…" autocomplete="off" aria-label="Search by team or date">
        </label>
      </div>
      <div class="conf-row" id="confRow" role="tablist" aria-label="Conference"></div>
    </div>
    <div class="summary" id="summary"></div>
    {{-- Marc's CF_Games header, rebuilt here: the week beside the season, so
         a glance says whether the week is fully covered and how it compares. --}}
    <div class="mstats" id="mstats"></div>
    <div class="body"><div id="board"></div></div>
  </div>
  <p class="foot-note">Score Buzz — {{ $leagueLabel ?? 'CFB' }} 2026 season, live from score_buzz_series.@if($latestDate) Latest games {{ \Carbon\Carbon::parse($latestDate)->format('M j') }}.@endif</p>
</div>

  <section class="sbz-team" id="team-score-buzz" aria-label="Team Score Buzz">
    <div class="sbz-team-head">
      <h2>Team Score Buzz</h2>
      @php $sbCur = $sbTeams->firstWhere('team_id', $sbTeamId); @endphp
      <div class="sbz-select" id="sbzTeamPicker" data-url="{{ $boardUrl ?? url('score-buzz') }}">
        <button type="button" class="sbz-select-btn" aria-haspopup="listbox" aria-expanded="false">
          <img class="sbz-team-logo" src="{{ asset($sbCur->logo ?? $defaultLogo) }}" alt=""
               onerror="this.onerror=null;this.src='{{ asset($defaultLogo) }}'">
          <span class="cur-name">{{ $sbTeamName }}</span>
          <svg class="caret" viewBox="0 0 12 8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 1.5l5 5 5-5"/></svg>
        </button>
        <div class="sbz-select-menu" role="listbox" aria-label="Pick a team">
          @foreach($sbTeams as $t)
            <button type="button" class="sbz-opt {{ (int) $t->team_id === (int) $sbTeamId ? 'is-sel' : '' }}"
                    role="option" aria-selected="{{ (int) $t->team_id === (int) $sbTeamId ? 'true' : 'false' }}"
                    data-team="{{ $t->team_id }}">
              <img src="{{ asset($t->logo) }}" alt="" onerror="this.onerror=null;this.src='{{ asset($defaultLogo) }}'">
              <span>{{ $t->team_name }}</span>
            </button>
          @endforeach
        </div>
      </div>
    </div>
    <div class="sbz-team-card">
      <div class="sbb" data-sbb data-sbb-team="{{ $sbTeamName }}" data-sbb-logo="{{ $sbTeamLogo ?? '' }}">
        <script type="application/json" class="sbb-data">{!! json_encode($sbTeamBoard) !!}</script>
        <div class="sbb-scopes" role="tablist" aria-label="Score Buzz view">
          <button type="button" class="sbb-scope is-on" role="tab" aria-selected="true"  data-scope="results">Results</button>
          <button type="button" class="sbb-scope"       role="tab" aria-selected="false" data-scope="byfoe">By foe</button>
          <button type="button" class="sbb-scope"       role="tab" aria-selected="false" data-scope="slate">2026 Slate</button>
          <label class="sbb-search-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="search" class="sbb-search" placeholder="Foe or date…" autocomplete="off" aria-label="Search by foe or date">
          </label>
          <span class="sbz-view sbb-view" role="tablist" aria-label="View">
            <button type="button" class="vbtn" data-view="card" role="tab">▦ Cards</button>
            <button type="button" class="vbtn" data-view="list" role="tab">☰ List</button>
          </span>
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
const CONFS = @json($confs);
const SBZ_DEFAULT = @json(asset($defaultLogo));
const CONF_WORD = @json($confWord ?? 'conference');   // "conference" (CFB) / "division" (NFL)
const CONF_COLOR = Object.fromEntries(CONFS.filter(c=>c.color).map(c=>[c.code,c.color]));
const CONF_ORDER = CONFS.filter(c=>c.code!=="ALL").map(c=>c.code);

// Dates present, newest first (kept for the footer + search).
const DATES = [...new Set(GAMES.map(g=>g.date))].sort().reverse();
const LATEST = DATES[0] || null;
const CURRENT_WEEK = @json($currentWeek);

// Start on the active week tab ("This Week"), falling back to By conf.
let scope = document.querySelector('.scope.on')?.dataset.scope || "byconf", conf="ALL", q="";
// Card (compact) vs List (dense) — remembered per viewer.
let view = (()=>{ try { return localStorage.getItem("sbzView")==="list" ? "list" : "card"; } catch(_) { return "card"; } })();
function fmtLine(n){ if(n===null||n===undefined) return ""; return (n>0?"+":"")+n; }
function fmtDate(d){ const [Y,M,D]=d.split("-"); return (+M)+"/"+(+D); }

const confRow=document.getElementById("confRow");
CONFS.forEach(c=>{const b=document.createElement("button");b.className="conf"+(c.code==="ALL"?" on":"");b.textContent=c.label;b.dataset.conf=c.code;b.setAttribute("role","tab");confRow.appendChild(b);});

function inScope(g){
  if(scope==="byconf"||scope==="ytd") return true;                 // whole season
  if(scope.slice(0,5)==="week-") return g.week===+scope.slice(5);   // one CFB week
  return true;
}
// Season record for the YTD tab. Only matchup-level answers are counted: each
// game is on the board once, under whichever side it was stored, so tallying
// that row's own SU would just count one winner and one loser per game and say
// nothing. Who covered and whether it went over are properties of the game.
function recText(w,l,p){ return w+"-"+l+(p?"-"+p:""); }

/* ---- Marc's CF_Games header ----
   His script lists both sides of every game — N DAKOTA ST and JACKSONVILLE ST
   each get a row — so a 448-game week reads as 896, SU as 448-448-0 and ATS as
   329-329-10. Our board stores one row per matchup, so each one is counted from
   both perspectives here and his totals reconcile with ours exactly.

   That symmetry is the point rather than a flaw: SU and ATS balancing is how
   you see the week is completely covered, and a lopsided one says a game is
   missing. The O/U line and the game count carry the actual reading. */
function marcStats(list){
  let n=0, suW=0,suL=0,suT=0, aW=0,aL=0,aT=0, o=0,u=0,t=0;
  let fw=0,fl=0,fp=0, hw=0,hl=0,hp=0, ov=0,un=0,op=0, pts=0, games=0;
  list.forEach(g=>{
    n+=2;                                   // both sides, as his script counts
    games++; pts += (g.ts|0)+(g.fs|0);
    const su=(g.su||"").toUpperCase();
    if(su==="W"||su==="L"){ suW++; suL++; } else if(su){ suT+=2; }
    const a=(g.ats||"").toUpperCase();
    if(a==="W"||a==="L"){ aW++; aL++; } else if(a){ aT+=2; }
    // Over and under read the same from either side, so they double.
    const ou=(g.ou||"").toUpperCase();
    if(ou==="O"){ o+=2; ov++; } else if(ou==="U"){ u+=2; un++; } else if(ou){ t+=2; op++; }
    // The favourite, counted once per game. The stored row's line says which
    // side was favoured, so the result flips with its sign; a pick 'em has no
    // favourite and is left out. This is the one spread line that can come out
    // lopsided, because it is not counting both sides of the same bet.
    if(a&&g.line!==null&&g.line!==undefined&&g.line!==0){
      const favIsTeam=g.line<0;
      const r = a==="W" ? (favIsTeam?"W":"L") : a==="L" ? (favIsTeam?"L":"W") : "P";
      if(r==="W") fw++; else if(r==="L") fl++; else fp++;
    }
    // The home team, likewise counted once. site is H when the stored side
    // hosted and A when the foe did; a neutral-site game is neither, and is
    // left out rather than credited to somebody's home record.
    if(a&&(g.site==="H"||g.site==="A")){
      const homeIsTeam=g.site==="H";
      const r = a==="W" ? (homeIsTeam?"W":"L") : a==="L" ? (homeIsTeam?"L":"W") : "P";
      if(r==="W") hw++; else if(r==="L") hl++; else hp++;
    }
  });
  const favDec=fw+fl, homeDec=hw+hl;
  return {n,suW,suL,suT,aW,aL,aT,o,u,t,
          fw,fl,fp,hw,hl,hp,ov,un,op, ppg: games?(pts/games):0,
          favPct: favDec?(fw/favDec*100):null,
          homePct: homeDec?(hw/homeDec*100):null};
}
function mstatsCell(html,now){ return `<td class="${now?'now':''}">${html}</td>`; }
function renderMarcStats(list){
  const box=document.getElementById("mstats");
  if(!box) return;
  const now=marcStats(list);
  // YTD under the same conference filter, so the two columns compare like
  // with like — SEC this week against SEC all season, not against everyone.
  let season=GAMES;
  if(conf!=="ALL") season=season.filter(g=>g.teamConf===conf||g.foeConf===conf);
  const ytd=marcStats(season);
  if(!now.n&&!ytd.n){ box.innerHTML=""; return; }
  const scopeLab=scope==="byconf"?("By "+CONF_WORD)
    :scope==="ytd"?"Season"
    :(document.querySelector('.scope.on')?.textContent.trim()||"This week");
  const v=s=>`<span class="mstats-v">${s}</span>`;
  const pctOf=(p)=>p===null?"":`<span class="mstats-pct">${p.toFixed(1)}%</span>`;
  const ouText=s=>`${v(s.o)}<span class="mstats-k">O</span> ${v(s.u)}<span class="mstats-k">U</span> ${v(s.t)}<span class="mstats-k">T</span>`;
  // On the YTD tab the scope IS the season, so there is nothing to compare it
  // against — one column rather than the same figures printed twice.
  const solo=scope==="ytd";
  const row=(label,fn,cls)=>`<tr class="${cls||''}"><td>${label}</td>${mstatsCell(fn(now),true)}${solo?"":mstatsCell(fn(ytd),false)}</tr>`;
  box.innerHTML=`<table class="mstats-tbl">`+
    `<thead><tr><th></th><th class="now">${scopeLab}</th>${solo?"":"<th>YTD</th>"}</tr></thead><tbody>`+
    row("Num. of Games", s=>v(s.n))+
    row("SU record",     s=>v(recText(s.suW,s.suL,s.suT)))+
    row("ATS record",    s=>v(recText(s.aW,s.aL,s.aT)))+
    row("OUATS record",  ouText)+
    row("Favs ATS",      s=>v(recText(s.fw,s.fl,s.fp))+pctOf(s.favPct), "mstats-split")+
    row("Home ATS",      s=>v(recText(s.hw,s.hl,s.hp))+pctOf(s.homePct))+
    `</tbody></table>`+
    `<p class="mstats-note"><b>Above the line</b> every game is counted from both sides, as the CF_Games script does, so SU and ATS balance — a week that does not balance is missing a game. <b>Below it</b> each game is counted once, from the favourite's and the host's side, which is why those two can run away from even. Neutral-site games have no host and sit out of Home ATS.</p>`;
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
// ATS result as an icon (trophy = cover, no-entry = no cover) + compact O/U.
const ATS_WIN_SVG='<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 4h10v3a5 5 0 0 1-10 0z" fill="#d99a2b"/><path d="M7 5H4.3v1.6a3 3 0 0 0 3 3" fill="none" stroke="#d99a2b" stroke-width="1.6"/><path d="M17 5h2.7v1.6a3 3 0 0 1-3 3" fill="none" stroke="#d99a2b" stroke-width="1.6"/><rect x="10.6" y="11.4" width="2.8" height="3.6" fill="#d99a2b"/><rect x="8" y="15" width="8" height="2.3" rx="1.1" fill="#c0561f"/></svg>';
const ATS_LOSS_SVG='<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="#cf4b3a"/><rect x="6.6" y="10.6" width="10.8" height="2.8" rx="1.4" fill="#fff"/></svg>';
function atsIconNat(a){ a=(a||"").toUpperCase();
  if(a==="W") return `<span class="ats-ico" title="Cover" role="img" aria-label="Cover">${ATS_WIN_SVG}</span>`;
  if(a==="L") return `<span class="ats-ico" title="No cover" role="img" aria-label="No cover">${ATS_LOSS_SVG}</span>`;
  return a?`<span class="ats-ico push" title="Push">–</span>`:"";
}
function ouCompactNat(o,line){ o=(o||"").toUpperCase(); const l=(line==null||line==="")?"":line;
  if(o==="O") return `<span class="ou-v over">O ${l}</span>`;
  if(o==="U") return `<span class="ou-v under">U ${l}</span>`;
  return o?`<span class="ou-v push">P ${l}</span>`:"";
}
// Dense one-line ledger row (List view).
function listRow(g){
  const teamWin=(g.su||"").toUpperCase()==="W", foeWin=(g.su||"").toUpperCase()==="L";
  const foeLine=g.line===null?null:-g.line;
  const badge=`<span class="conf-badge" style="background:${CONF_COLOR[g.teamConf]||'#4a4a4a'}">${g.teamConf}</span>`+
    (g.foeConf&&g.foeConf!==g.teamConf?`<span class="conf-badge" style="background:${CONF_COLOR[g.foeConf]||'#4a4a4a'};opacity:.7">${g.foeConf}</span>`:"");
  const lt=(name,score,win,line,logo)=>`<div class="lt ${win?'win':''}"><span class="tick">▸</span><img class="lt-logo" src="${logo||SBZ_DEFAULT}" alt="" loading="lazy" onerror="this.onerror=null;this.src='${SBZ_DEFAULT}'"><span class="nm">${name}</span>${(line!==null&&line!==0)?`<span class="t-fav">${fmtLine(line)}</span>`:''}<span class="sc">${score}</span></div>`;
  return `<div class="lrow"><div class="lconf">${badge}<span class="ldate">${fmtDate(g.date)}</span></div>`+
    `<div class="lmu">${lt(g.team,g.ts,teamWin,g.line,g.teamLogo)}${lt(g.foe,g.fs,foeWin,foeLine,g.foeLogo)}</div>`+
    `<div class="lats">${atsIconNat(g.ats)}</div><div class="lou">${ouCompactNat(g.ou,g.oul)}</div><div class="ltot">${g.ts+g.fs}</div></div>`;
}
function renderGames(games){
  if(view==="list"){
    const head=`<div class="lhead"><span>Conf</span><span>Matchup</span><span>ATS</span><span>O/U</span><span>Tot</span></div>`;
    if(games.length<=1){ return `<div class="sbz-list">${head}${games.map(listRow).join("")}</div>`; }
    const half=Math.ceil(games.length/2), c1=games.slice(0,half), c2=games.slice(half);
    return `<div class="sbz-list-2col"><div class="sbz-list">${head}${c1.map(listRow).join("")}</div><div class="sbz-list">${head}${c2.map(listRow).join("")}</div></div>`;
  }
  return `<div class="grid">${games.map(card).join("")}</div>`;
}
function viewToggle(){
  return `<span class="sbz-view" role="tablist" aria-label="View">`+
    `<button type="button" class="vbtn ${view==="card"?"on":""}" data-view="card" role="tab" aria-selected="${view==="card"}">▦ Cards</button>`+
    `<button type="button" class="vbtn ${view==="list"?"on":""}" data-view="list" role="tab" aria-selected="${view==="list"}">☰ List</button></span>`;
}
function render(){
  const list=current();
  const sum=document.getElementById("summary"), board=document.getElementById("board");
  const scopeName=scope==="byconf"?("Season by "+CONF_WORD)
    :scope==="ytd"?"Season to date"
    :(document.querySelector('.scope.on')?.textContent.trim()||"This week");
  let info=list.length?`<span class="count">${list.length} game${list.length!==1?'s':''}</span><span class="sep">•</span>${scopeName}${conf!=="ALL"?' <span class="sep">•</span> '+conf:''}`:`<span class="count">No games</span>`;
  // YTD is a record, not just a pile of games — say how the season has run.
  if(scope==="ytd"&&list.length){
    const r=marcStats(list);
    info+=`<span class="sep">•</span><span class="stat">Favs ATS <b>${recText(r.fw,r.fl,r.fp)}</b></span>`+
          `<span class="sep">•</span><span class="stat">O/U <b>${recText(r.ov,r.un,r.op)}</b></span>`+
          `<span class="sep">•</span><span class="stat">Pts/game <b>${r.ppg.toFixed(1)}</b></span>`;
  }
  sum.innerHTML=info+viewToggle();
  renderMarcStats(list);
  if(!list.length){board.innerHTML=`<div class="empty"><div class="big">Nothing on the board</div><div>No finals match this filter. Try “All”, another view, or clear the search.</div></div>`;return;}
  if(scope==="byconf"){
    let html="";
    CONF_ORDER.forEach(code=>{
      const gs=list.filter(g=>g.teamConf===code||g.foeConf===code);
      if(!gs.length) return;
      // de-dupe within a conference section
      const seen=new Set(); const uniq=gs.filter(g=>{const k=g.date+g.team+g.foe; if(seen.has(k))return false;seen.add(k);return true;});
      html+=`<div class="group-head"><h3>${code}</h3><span class="gline"></span><span class="gcount">${uniq.length} game${uniq.length!==1?'s':''}</span></div>`+renderGames(uniq);
    });
    board.innerHTML=html;
  } else {
    board.innerHTML=renderGames(list);
  }
}
document.getElementById("scopeRow").addEventListener("click",e=>{const b=e.target.closest(".scope");if(!b)return;scope=b.dataset.scope;document.querySelectorAll(".scope").forEach(s=>{const on=s===b;s.classList.toggle("on",on);s.setAttribute("aria-selected",on);});render();});
confRow.addEventListener("click",e=>{const b=e.target.closest(".conf");if(!b)return;conf=b.dataset.conf;document.querySelectorAll(".conf").forEach(s=>s.classList.toggle("on",s===b));render();});
document.getElementById("search").addEventListener("input",e=>{q=e.target.value.trim();render();});
// One Card/List toggle (in the national bar and on the team board) drives both.
function syncViewBtns(){ document.querySelectorAll(".vbtn").forEach(function(x){ const on=x.dataset.view===view; x.classList.toggle("on",on); x.setAttribute("aria-selected",on); }); }
document.addEventListener("click",function(e){ const b=e.target.closest(".vbtn"); if(!b) return; view=b.dataset.view; try{localStorage.setItem("sbzView",view);}catch(_){} render(); if(window.__sbbRenderAll){ window.__sbbRenderAll(); } syncViewBtns(); });
render();
syncViewBtns();

/* ---- Per-team Score Buzz board (reused from the team cards) ---- */
(function () {
    var STATE = new Map();
    var FOE_DISP = {
        "MICHIGAN":"Michigan","NEBRASKA":"Nebraska","NORTHWESTERN":"Northwestern","OREGON":"Oregon",
        "USC":"USC","INDIANA":"Indiana","MARYLAND":"Maryland","IOWA":"Iowa","ILLINOIS":"Illinois",
        "KENT ST":"Kent St","S CAROLINA":"S Carolina","MIAMI OH":"Miami (OH)"
    };
    // Sentence-cases a foe the feed stored in capitals ("MICHIGAN" ->
    // "Michigan"). A name that already carries a lower-case letter has been
    // cased deliberately by the server and is left alone - without that,
    // "Golden State" came back as "Golden state" and "LA Clippers" as
    // "La clippers". Every foe_name on file is upper-case in all three
    // leagues, checked, so this cannot change what football renders.
    function disp(f){
        if (FOE_DISP[f]) { return FOE_DISP[f]; }
        if (!f) { return ''; }
        if (/[a-z]/.test(f)) { return f; }
        return f.charAt(0) + f.slice(1).toLowerCase();
    }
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

    // ATS result as an icon (Marc: trophy = cover, no-entry = no cover) and a
    // compact coloured O/U value, so the columns need no repeated labels.
    var ATS_WIN='<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M7 4h10v3a5 5 0 0 1-10 0z" fill="#d99a2b"/><path d="M7 5H4.3v1.6a3 3 0 0 0 3 3" fill="none" stroke="#d99a2b" stroke-width="1.6"/><path d="M17 5h2.7v1.6a3 3 0 0 1-3 3" fill="none" stroke="#d99a2b" stroke-width="1.6"/><rect x="10.6" y="11.4" width="2.8" height="3.6" fill="#d99a2b"/><rect x="8" y="15" width="8" height="2.3" rx="1.1" fill="#c0561f"/></svg>';
    var ATS_LOSS='<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="#cf4b3a"/><rect x="6.6" y="10.6" width="10.8" height="2.8" rx="1.4" fill="#fff"/></svg>';
    function atsIcon(a){ a=(a||'').toUpperCase();
        if(a[0]==='W') return '<span class="ats-ico" title="Cover" role="img" aria-label="Cover">'+ATS_WIN+'</span>';
        if(a[0]==='L') return '<span class="ats-ico" title="No cover" role="img" aria-label="No cover">'+ATS_LOSS+'</span>';
        if(a) return '<span class="ats-ico push" title="Push">–</span>';
        return ''; }
    function ouCompact(o,line){ o=(o||'').toUpperCase(); var l=(line==null||line==='')?'':line;
        if(o==='O') return '<span class="ou-v over">O '+l+'</span>';
        if(o==='U') return '<span class="ou-v under">U '+l+'</span>';
        if(o) return '<span class="ou-v push">P '+l+'</span>';
        return ''; }

    // Dense one-line row for the List view (mirrors gameCard's data).
    function sbbRow(g, teamName, teamLogo){
        var up = !g.played;
        var osuWin=(g.su||'').toUpperCase()==='W', foeWin=(g.su||'').toUpperCase()==='L';
        var osuLine=(g.line===null||g.line==='')?null:+g.line;
        var foeLine=osuLine===null?null:-osuLine;
        function lt(name,score,win,line,showScore,logo){
            var fav=(line!==null&&line!==0)?'<span class="sbb-fav">'+fmtLine(line)+'</span>':'';
            return '<div class="sbb-lt'+(win?' win':'')+'"><span class="sbb-tick">▸</span><img class="sbb-lt-logo" src="'+(logo||SBZ_DEFAULT)+'" alt="" loading="lazy" onerror="this.onerror=null;this.src=\''+SBZ_DEFAULT+'\'"><span class="nm">'+esc(name)+'</span>'+fav+'<span class="sc">'+(showScore?score:'—')+'</span></div>';
        }
        var right;
        if(up){
            right='<div class="sbb-lats"><span class="ats-ico push">–</span></div>'+
                  '<div class="sbb-lou">'+(g.oul?'<span class="ou-v push">'+g.oul+'</span>':'')+'</div><div class="sbb-ltot">—</div>';
        } else {
            right='<div class="sbb-lats">'+atsIcon(g.ats)+'</div><div class="sbb-lou">'+ouCompact(g.ou,g.oul)+'</div><div class="sbb-ltot">'+(g.ts+g.fs)+'</div>';
        }
        return '<div class="sbb-lrow'+(up?' up':'')+'"><div class="sbb-lconf"><span class="sbb-badge">'+esc(disp(g.foe))+'</span><span class="sbb-ldate">'+fmtMdy(g.date)+'</span></div>'+
            '<div class="sbb-lmu">'+lt(teamName,g.ts,osuWin,osuLine,!up,teamLogo)+lt(disp(g.foe),g.fs,foeWin,foeLine,!up,g.foeLogo)+'</div>'+right+'</div>';
    }
    // Card grid or dense list, per the shared board view.
    function sbbCards(arr, teamName, teamLogo){
        if (typeof view!=='undefined' && view==='list'){
            var head='<div class="sbb-lhead"><span></span><span>Matchup</span><span>ATS</span><span>O/U</span><span>Tot</span></div>';
            if (arr.length<=1) return '<div class="sbb-list">'+head+arr.map(function(g){return sbbRow(g,teamName,teamLogo);}).join('')+'</div>';
            var half=Math.ceil(arr.length/2), c1=arr.slice(0,half), c2=arr.slice(half);
            return '<div class="sbz-list-2col"><div class="sbb-list">'+head+c1.map(function(g){return sbbRow(g,teamName,teamLogo);}).join('')+'</div>'+
                   '<div class="sbb-list">'+head+c2.map(function(g){return sbbRow(g,teamName,teamLogo);}).join('')+'</div></div>';
        }
        return '<div class="sbb-grid">'+arr.map(function(g){return gameCard(g,teamName);}).join('')+'</div>';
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
                    sbbCards(gs, team, s.teamLogo);
            });
            body.innerHTML = html;
        } else {
            body.innerHTML = sbbCards(list, team, s.teamLogo);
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
            team: root.getAttribute('data-sbb-team') || 'Team',
            teamLogo: root.getAttribute('data-sbb-logo') || '',
            scope:'results', foe:'ALL', q:'' });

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

    // Let the shared Card/List toggle re-render every team board too.
    window.__sbbRenderAll = function(){ STATE.forEach(function(_, root){ renderSbb(root); }); };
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
            var sep = base.indexOf('?') >= 0 ? '&' : '?';
            window.location.href = base + sep + 'team=' + encodeURIComponent(opt.getAttribute('data-team')) + '#team-score-buzz';
        });
    });
    document.addEventListener('click', function(e){ if(!picker.contains(e.target)) close(); });
    document.addEventListener('keydown', function(e){ if(e.key === 'Escape') close(); });
})();
</script>
@endsection
