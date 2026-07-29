@extends('layouts.default')
@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>MLB 2026 — SportsData Odds</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<style>
*{box-sizing:border-box;margin:0;padding:0}
html{
  -webkit-text-size-adjust:100%;
  text-size-adjust:100%;
  scroll-behavior:smooth;
}
:root{
  --matrix-header-band-h:72px;
  --matrix-header-stack-h:116px;
  --matrix-subnav-h:44px;
  --sticky-stack:var(--matrix-header-stack-h);
  --touch-min:44px;
  --brown:#7B4A2D;--brown-dark:#5C3420;--brown-light:#A06040;
  --green:#2E7D32;--green-light:#4CAF50;--green-pale:#E8F5E9;
  --red:#C62828;--red-light:#EF5350;--red-pale:#FFEBEE;
  --orange:#E65100;--orange-light:#FF8A65;--orange-pale:#FFF3E0;
  --gold:#F9A825;--gold-pale:#FFFDE7;
  --brown-ink:#3E2010;--neutral:#888;
  --bg:#F5F2EE;--surface:#FFFFFF;--border:#D6CCBF;
  --text:#1A1208;--text2:#5C4A30;--text3:#8A7560;
  --matrix-wl-stat-font:22px;
  --matrix-wl-stat-min-h:50px;
  --matrix-wl-stat-min-w:58px;
  --matrix-wl-label-font:12px;
  --matrix-wl-meta-font:13px;
  --matrix-wl-money-font:19px;
  font-family:'Barlow',sans-serif;
}
body{
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
  min-height:100dvh;
  font-size:14px;
  overflow-x:hidden;
  max-width:100vw;
  padding-bottom:env(safe-area-inset-bottom,0);
}
.nba-container{max-width:1460px!important;margin:0 auto;width:100%;overflow-x:clip;padding-top:18px}
.row-cherry{background:#F3E5F5!important;border-left:4px solid var(--matrix-cherry)}

/* MATRIX GLOBAL HEADER — v2.0 CH-1 */
.matrix-global-header{
  background:transparent;
  padding-top:8px;
  margin-top:4px;
  position:sticky;
  top:0;
  z-index:200;
  border-bottom:none;
}
.matrix-header-row{
  display:grid;
  grid-template-columns:minmax(140px,1fr) auto minmax(140px,1fr);
  align-items:center;
  gap:8px 12px;
  padding:10px 16px 12px;
  min-height:var(--matrix-header-band-h,72px);
  margin:0 12px;
  background:#0D0D0D;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25'%3E%3Crect fill='%23111' width='100%25' height='100%25'/%3E%3Crect fill='%232a1200' y='68%25' width='100%25' height='32%25'/%3E%3C/svg%3E");
  background-size:cover;
  background-position:center bottom;
  border-bottom:4px solid var(--brown);
  border-radius:10px 10px 0 0;
}
.mgh-left{display:flex;flex-direction:column;align-items:flex-start;justify-content:center;gap:2px}
.mgh-yday-link{color:var(--gold);font-size:12px;font-weight:700;letter-spacing:.5px;text-decoration:none;text-transform:uppercase}
.mgh-yday-link:hover{color:#fff;text-decoration:underline}
.mgh-date{color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:22px;font-weight:700;line-height:1.1}
.mgh-today-live{color:#81C784;font-size:10px;letter-spacing:.4px;text-transform:uppercase}
.mgh-center{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;text-align:center}
.mgh-center-meta{display:flex;flex-direction:column;align-items:center;gap:1px}
.mgh-logo{width:48px;height:48px;object-fit:contain;flex-shrink:0}
.mgh-brand{color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:.6px}
.mgh-brand span{color:var(--gold)}
.mgh-sub{color:#888;font-size:9px;letter-spacing:2px;text-transform:uppercase}
.mgh-right{display:flex;flex-direction:column;align-items:flex-end;justify-content:center;gap:6px}
.mgh-wl{display:flex;flex-direction:column;align-items:flex-end;gap:4px}
.mgh-wl-label{color:#888;font-size:var(--matrix-wl-label-font);letter-spacing:1px;text-transform:uppercase;white-space:nowrap}
.mgh-wl-label-short{display:none}
.mgh-wl-squares{display:flex;gap:8px;flex-wrap:nowrap}
.wl-sq{
  min-width:var(--matrix-wl-stat-min-w);
  min-height:var(--matrix-wl-stat-min-h);
  padding:8px 12px;
  border-radius:4px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  font-size:var(--matrix-wl-stat-font);
  font-family:'Barlow Condensed',sans-serif;
  font-weight:700;
  box-sizing:border-box;
  line-height:1;
}
.wl-sq{border:2px solid #555}
.win-sq{background:#1B5E20;border-color:#2E7D32}
.loss-sq{background:#7f0000;border-color:#7f0000}
.mgh-wl-ytd{color:#aaa;font-size:var(--matrix-wl-meta-font);letter-spacing:.5px}
.matrix-header-flank{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:8px;
  padding:8px 16px 10px;
  margin:0 12px 18px;
  background:var(--surface);
  border:1px solid var(--border);
  border-top:none;
  border-radius:0 0 10px 10px;
  box-shadow:0 4px 14px rgba(0,0,0,.06);
  flex-wrap:wrap;
}
.mgh-page-tabs{display:flex;gap:2px;flex-wrap:wrap}
.mgh-page-tab{
  padding:8px 14px;
  font-size:12px;
  font-weight:600;
  cursor:pointer;
  color:var(--text2);
  border-radius:0;
  border-bottom:3px solid transparent;
  letter-spacing:.2px;
  white-space:nowrap;
  transition:.15s;
  background:transparent;
}
.mgh-page-tab.active,.mgh-page-tab:hover{color:var(--brown);background:transparent}
.mgh-page-tab.active{border-bottom-color:var(--brown);font-weight:700}
.mgh-tools{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-left:auto}
.view-toggle{display:flex;background:#f0ece6;border:1px solid var(--border);border-radius:8px;padding:2px;gap:0}
.view-btn{padding:6px 12px;border-radius:6px;border:none;cursor:pointer;font-size:10px;font-weight:600;letter-spacing:.3px;transition:.2s;background:transparent;color:var(--text2)}
.view-btn.active{background:var(--brown);color:#fff}
.hover-mode-btn{
  display:none;
  align-items:center;
  gap:6px;
  padding:6px 14px;
  border-radius:8px;
  border:1px solid var(--brown);
  cursor:pointer;
  font-size:10px;
  font-weight:600;
  letter-spacing:.3px;
  background:var(--brown);
  color:#fff;
  transition:.2s;
  white-space:nowrap;
}
.hover-mode-btn.is-on{background:#f0ece6;color:var(--text2);border-color:var(--border)}
.hover-mode-btn .foe-hover-toggle-state{font-weight:700;color:inherit}
@media (min-width:769px){.hover-mode-btn{display:inline-flex}}
@media (max-width:768px){#foeHoverWrap{display:none!important}}
.mgh-admin-toggle{color:var(--text2);font-size:10px;cursor:pointer;background:#fff;border:1px solid var(--border);border-radius:6px;padding:5px 10px}
.mgh-admin-toggle:hover{color:var(--brown);border-color:var(--brown)}
.foe-hover-toggle-state{color:var(--brown);font-weight:700}
.matrix-admin-drawer{display:none;background:#1a1a1a;border-top:1px solid #333;padding:10px 16px}
.matrix-admin-drawer.open{display:block}
.page-tab,.page-tabs{display:none}
.page-nav{display:none}

/* SUB NAV */
.sub-nav{padding:8px 20px;display:flex;align-items:center;gap:12px;background:#faf7f3;border-bottom:1px solid var(--border)}
.sub-nav-pills{display:flex;gap:6px}
.sub-pill{padding:4px 14px;border-radius:12px;font-size:11px;font-weight:600;cursor:pointer;border:1.5px solid var(--border);background:transparent;color:var(--text2);transition:.15s;letter-spacing:.3px}
.sub-pill.active{background:var(--brown);border-color:var(--brown);color:#fff}
.sub-pill:hover:not(.active){border-color:var(--brown);color:var(--brown)}
.sub-sep{color:var(--border);font-size:16px}

/* WIN-LOSS ROW */
.wl-admin-bar{background:#1a1a1a;padding:8px 20px;display:flex;align-items:center;gap:20px;flex-wrap:wrap}
.wl-admin-stats,.wl-admin-pnl{display:flex;align-items:center;gap:20px}
.wl-admin-links{margin-left:auto;display:flex;flex-wrap:wrap;gap:12px;align-items:center}
.wl-section{display:flex;align-items:center;gap:8px}
.wl-section-label{color:#888;font-size:10px;letter-spacing:1px;text-transform:uppercase;min-width:40px}
.wl-pair{display:flex;gap:3px}
.wl-cell{background:#0a0a0a;border:1px solid #333;color:#fff;font-size:13px;font-weight:700;font-family:'Barlow Condensed',sans-serif;padding:6px 10px;min-width:36px;min-height:44px;text-align:center;border-radius:4px}
button.wl-cell{cursor:pointer;transition:filter .15s,transform .1s}
button.wl-cell:hover{filter:brightness(1.2)}
button.wl-cell:active{transform:scale(.96)}
.wl-cell.w{border-color:#2E7D32;color:#81C784}
.wl-cell.l{border-color:#7f0000;color:#EF9A9A}
.lcv-team-cell{display:flex;align-items:center;gap:8px}
.lcv-team-cell .team-name{font-weight:600}
.lcv-pos-text{color:var(--matrix-orange);font-weight:700}
.lcv-neg-text{color:var(--red);font-weight:700}
.div-header.grid-main > .div-header-lead{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  align-self:center;
  justify-self:center;
  width:100%;
  min-height:0;
  margin:0;
  padding:0;
}
.div-header.grid-main > .div-chevron{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  line-height:1;
  transition:transform .2s;
  font-size:12px;
  flex-shrink:0;
}
.div-block.collapsed .div-header .div-chevron{transform:rotate(-90deg)}
/* Collapsed division: chevron + name only (hide column labels) */
.div-block.collapsed .div-header.grid-main .col-label,
.div-block.collapsed .div-header.grid-main .plus-minus-header{display:none}
.div-block.collapsed .div-header.grid-main .div-name{
  grid-column:2 / -1;
  text-align:left;
  padding-left:6px;
}
.div-block.collapsed .div-header.grid-main{
  grid-template-columns:40px 1fr;
  min-height:40px;
}
.team-row.foe-hover-only:hover .hover-tooltip{display:block}
.team-row.foe-hover-only .hover-tooltip--team{display:none}
.team-row.no-foe-hover:hover .hover-tooltip{display:block}
.team-row.no-foe-hover .hover-tooltip--foe{display:none}
.lcv-table th.lcv-sortable{cursor:pointer;user-select:none}
.lcv-table th.lcv-sortable:hover{background:#444}
.lcv-row-band-a td,
.lcv-row-band-b td{background:var(--surface)}
.lcv-league-head td{background:var(--brown)!important;color:#fff;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:15px;letter-spacing:.5px}
.wl-div{width:1px;background:#333;margin:0 8px;align-self:stretch}
.ylink{color:var(--gold);font-size:11px;text-decoration:none;letter-spacing:.5px;font-weight:600}
.ylink:hover{color:#fff}
.day-switch-bar{display:flex;align-items:center;justify-content:center;gap:8px;padding:10px 20px;background:#1a1a1a;border-bottom:1px solid var(--border)}
.day-switch-btn{padding:8px 20px;border-radius:20px;font-size:12px;font-weight:700;letter-spacing:.4px;text-decoration:none;color:#aaa;border:2px solid #444;background:#0d0d0d;transition:.15s;font-family:'Barlow Condensed',sans-serif}
.day-switch-btn:hover{color:#fff;border-color:var(--gold)}
.day-switch-btn.active{background:var(--brown);border-color:var(--brown);color:#fff;box-shadow:0 0 0 1px rgba(255,255,255,.08)}
.hero-left,.hero-right{transition:opacity .2s,box-shadow .2s;border-radius:6px}
.hero-left.hero-day-active,.hero-right.hero-day-active{box-shadow:inset 0 0 0 2px var(--gold);opacity:1}
.hero-left:not(.hero-day-active),.hero-right:not(.hero-day-active){opacity:.72}
.hero-date-display{text-align:center;margin-top:4px}
.hero-today-badge{
  display:inline-flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  gap:2px;
  background:var(--green);
  color:#fff;
  border:2px solid #fff;
  border-radius:999px;
  padding:8px 14px 7px;
  min-width:88px;
  line-height:1.15;
  box-sizing:border-box;
}
.hero-today-badge__live{font-size:10px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;white-space:nowrap}
.hero-today-badge__date{font-size:11px;font-weight:600;letter-spacing:.4px;opacity:.95}

/* CONTENT */
.page-content{display:none;padding:0}
.page-content.active{display:block}

/* DIVISION HEADER */
.div-header{background:var(--brown);color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:.5px;display:grid;align-items:center;padding:8px 20px;margin-bottom:0}
.div-header.grid-main{grid-template-columns:62px 60px 70px 70px 1fr 110px 120px 60px 60px}
.div-header.grid-col{grid-template-columns:160px 1fr 80px 80px 80px 80px}
.div-name{text-align:center;font-size:16px}
.col-label{text-align:center;color:rgba(255,255,255,.85);font-size:12px;white-space:nowrap}
.div-block{margin-bottom:20px}

/* TEAM ROW */
.team-row{display:grid;align-items:center;padding:10px 20px;border-bottom:1px solid var(--border);border-left:4px solid transparent;background:var(--surface);transition:background .1s,border-color .1s;cursor:pointer;position:relative}
.team-row+.team-row{border-top:1px solid #e8e2d9}
.team-row.grid-main{grid-template-columns:62px 60px 70px 70px 1fr 110px 120px 60px 60px}
.team-row:hover{background:#F5F5F5}
.team-logo-cell{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;min-width:52px;padding:2px 0}
.team-logo-cell .team-name.team-name-custom-font-size{font-family:'Barlow Condensed',sans-serif;font-size:0.85em;font-weight:600;color:var(--text);line-height:1.15;text-align:center;max-width:52px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:block}
.team-logo-cell .team-logo,.team-logo-cell img.team-logo-img{width:40px;height:48px;border-radius:6px;object-fit:contain;background:#fff;flex-shrink:0}
.team-logo{width:40px;height:48px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:12px;color:#fff;flex-shrink:0}
.team-cell{text-align:center;font-size:13px}
.line-val{font-weight:600;color:var(--text)}
.stat-val{color:var(--text2)}
.game-desc{text-align:center;font-size:13px;color:var(--text);font-weight:500}
.mrt-cell{text-align:center}
.mrt-core{font-size:12px;color:var(--text2)}
.mrt-hot{color:var(--green);font-weight:600}
.mrt-cold{color:var(--red);font-weight:600}
.conv-badge{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;margin:0 auto;font-family:'Barlow Condensed',sans-serif}
.conv-pos{background:var(--green)}
.conv-neg{background:var(--red)}
.conv-neu{background:var(--neutral)}
.plus-minus-header{cursor:pointer;user-select:none;text-align:center;color:rgba(255,255,255,.9)}

/* COLOR CODES — plain row by default; matrix tint on hover (like wnba4core) */
.team-row.row-green:hover{background:var(--green-pale);border-left-color:var(--green)}
.team-row.row-red:hover{background:var(--red-pale);border-left-color:var(--red)}
.team-row.row-orange:hover{background:var(--orange-pale);border-left-color:var(--orange)}
.team-row.row-pink:hover{background:#FCE4EC;border-left-color:var(--matrix-pink)}
.team-row.row-cream:hover{background:var(--matrix-cream);border-left-color:#C4A574}
.team-row.row-grey:hover{background:#EEEEEE;border-left-color:#9E9E9E}
.team-row.row-off:hover{background:#F5F5F5}
.team-row.row-green:hover .team-logo-cell,
.team-row.row-red:hover .team-logo-cell,
.team-row.row-orange:hover .team-logo-cell,
.team-row.row-pink:hover .team-logo-cell,
.team-row.row-cream:hover .team-logo-cell{background:inherit}
.page-tab--disabled{opacity:.45;cursor:not-allowed;pointer-events:none}
/* division toolbar removed — default expanded; collapse via hover ON + header click */
.foe-hover-toggle{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:var(--text2)}
.league-view-toolbar{display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-start;gap:8px 12px;margin:10px 0 10px 20px;padding:0 20px 0 0}
.league-filter-tabs{display:flex;justify-content:flex-start;gap:8px;margin:0;flex-wrap:wrap}
.league-filter-tabs button{padding:8px 16px;border:1px solid var(--border);background:#fff;border-radius:6px;font-weight:700;cursor:pointer;min-height:44px}
.league-filter-tabs button.active{background:var(--brown);color:#fff}
.metric-box{display:inline-block;padding:10px 10px;border-radius:4px;font-weight:700;line-height:1.2;box-sizing:border-box}
.metric-box-pos{background:rgba(230,81,0,.08);color:var(--matrix-orange)}
.metric-box-neg{background:rgba(198,40,40,.08);color:var(--red)}
/* metric-box tint follows row matrix color (matches hover palette) */
.team-row.row-green .metric-box-pos,
.team-row.row-pure .metric-box-pos{background:rgba(46,125,50,.08);color:var(--green)}
.team-row.row-red .metric-box-pos{background:rgba(198,40,40,.08);color:var(--red)}
.team-row.row-orange .metric-box-pos{background:rgba(230,81,0,.08);color:var(--matrix-orange)}
.team-row.row-pink .metric-box-pos{background:rgba(194,24,91,.08);color:var(--matrix-pink)}
.team-row.row-cream .metric-box-pos{background:rgba(123,74,45,.08);color:var(--brown)}
.team-row.row-green .metric-box-neg,
.team-row.row-pure .metric-box-neg{background:rgba(198,40,40,.08);color:var(--red)}
.team-row.row-red .metric-box-neg{background:rgba(198,40,40,.08);color:var(--red)}
.team-row.row-orange .metric-box-neg{background:rgba(198,40,40,.08);color:var(--red)}
.team-row.row-pink .metric-box-neg{background:rgba(194,24,91,.08);color:var(--matrix-pink)}
.team-row.row-cream .metric-box-neg{background:rgba(123,74,45,.08);color:var(--brown)}
.conv-ring{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  width:50px;
  height:50px;
  min-width:50px;
  min-height:50px;
  padding:0;
  box-sizing:border-box;
  border:none;
  border-radius:50%;
  background:var(--green);
  color:#fff;
  font-weight:700;
  font-size:15px;
  line-height:1;
  font-family:'Barlow Condensed',sans-serif;
}
.conv-ring.neg{background:var(--red);color:#fff}
.conv-ring--neu{background:var(--neutral);color:#fff}
.team-cell .conv-ring{margin:0 auto}
.div-block.collapsed .team-row{display:none}
/* Main board hover modes — default OFF: standings on division bar, no chevrons/row cards */
.matrix-hover-off .div-header-lead .div-chevron{visibility:hidden}
.matrix-hover-on .div-header-lead .div-chevron{visibility:visible}
.matrix-hover-off .team-row:hover .hover-tooltip{display:none!important}
.matrix-hover-on .team-row:hover .hover-tooltip{display:block}
#page-mainboard{padding-top:14px}

/* HOVER TOOLTIP */
.hover-tooltip{display:none;position:absolute;background:#fff;border:1.5px solid var(--border);border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,.15);padding:12px;z-index:300;min-width:220px;left:50px;top:calc(100% + 4px);font-size:12px;pointer-events:none}
.hover-tooltip--nav{pointer-events:auto}
.team-row:hover .hover-tooltip{display:block}
.tooltip-divider{height:1px;background:var(--border);margin:8px 0}
.tooltip-head--foe{color:var(--text2);font-size:13px}
.tooltip-peer-block{display:grid;grid-template-columns:42px 1fr;gap:4px 10px;align-items:start;margin-bottom:4px}
.tooltip-peer-abbr{font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:15px;color:var(--brown);padding-top:2px}
.tooltip-peer-block--foe .tooltip-peer-abbr{color:var(--text2)}
.tooltip-row--peer{font-size:11px}
.tooltip-nav{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px;padding-top:8px;border-top:1px solid var(--border)}
.tooltip-nav-btn{flex:1;min-width:96px;padding:6px 10px;border:1px solid var(--brown);border-radius:6px;background:#fff;color:var(--brown);font-size:11px;font-weight:700;cursor:pointer;font-family:'Barlow Condensed',sans-serif}
.tooltip-nav-btn:hover{background:var(--brown);color:#fff}
.standings-tip-portal{min-width:240px;max-width:min(320px,calc(100vw - 24px))}
.standings-tip-table{width:100%;border-collapse:collapse;font-size:11px}
.standings-tip-table th,.standings-tip-table td{padding:4px 6px;text-align:center;border-bottom:1px solid #eee}
.standings-tip-table th{font-weight:700;color:var(--brown);font-family:'Barlow Condensed',sans-serif}
.standings-tip-table td:first-child{text-align:left;font-weight:600}
.standings-leader td{font-weight:700}
.standings-empty{color:var(--text2);font-style:italic;padding:4px 0}
.team-row.row-green[data-team-id],.team-row.row-orange[data-team-id],.team-row.row-red[data-team-id],#leagueColTable .lcv-data-row{cursor:pointer}
.matrix-focus-pulse{animation:matrixFocusPulse 1.2s ease-in-out 2;outline:2px solid var(--gold);outline-offset:2px}
@keyframes matrixFocusPulse{0%,100%{outline-color:var(--gold)}50%{outline-color:var(--brown)}}
.team-row:hover{z-index:20}
.mlb-result-icon{width:38px;height:38px;object-fit:contain;display:block;margin:0 auto}
.mlb-result-icon--push{height:44px;width:auto}
.tooltip-head{font-weight:700;color:var(--brown);margin-bottom:6px;font-family:'Barlow Condensed',sans-serif;font-size:14px}
.tooltip-row{display:flex;justify-content:space-between;gap:20px;padding:2px 0;border-bottom:1px solid #f0ece6}
.tooltip-cat{color:var(--text2)}
.tooltip-vals{display:flex;gap:6px}
.tv-green{color:var(--green);font-weight:600}
.tv-red{color:var(--red);font-weight:600}
.tv-neu{color:var(--neutral);font-weight:600}

/* COLUMN GRID VIEW */
.col-grid-outer{overflow-x:auto;padding:0 20px 20px}
.col-grid{display:flex;gap:0;min-width:800px}
.col-grid-team-col{flex-shrink:0;width:180px}
.col-grid-cat-cols{display:flex;flex:1}
.cat-col{flex:1;min-width:80px}
.cgv-div-label{background:var(--brown);color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:13px;font-weight:700;padding:6px 8px;text-align:center}
.cgv-team-cell{padding:8px;border-bottom:1px solid #eee;background:var(--surface);display:flex;align-items:center;gap:6px;height:52px}
.cgv-team-logo{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;flex-shrink:0}
.cgv-team-name{font-size:11px;font-weight:600;color:var(--text);line-height:1.2}
.cgv-stat-cell{padding:4px;border-bottom:1px solid #eee;height:52px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:var(--text2);text-align:center;cursor:pointer;transition:.15s;position:relative}
.cgv-stat-cell:hover{background:#f0ece6}
.cgv-cat-head{background:#2C2C2A;color:#fff;font-size:11px;font-weight:600;padding:6px 4px;text-align:center;letter-spacing:.3px;height:32px;display:flex;align-items:center;justify-content:center}
.cgv-wl-val{font-weight:700;font-size:13px}
.wv-green{color:var(--green)}
.wv-red{color:var(--red)}

/* MATCHUP PAGE LAYOUT */
.matchup-page-layout{display:flex;align-items:flex-start;gap:20px;padding:16px 20px;max-width:100%}
.matchup-page-main{flex:1;min-width:0}
.matchup-sdxperts-rail{
  flex:0 0 25%;width:25%;min-width:220px;max-width:300px;
  background:transparent;border:none;padding:0;
  position:sticky;top:var(--sticky-stack,148px);align-self:flex-start;max-height:calc(100vh - var(--sticky-stack,148px) - 24px);overflow-y:auto;
}
.matchup-sdxperts-rail .single-sidebar{
  box-shadow:0 0 11px 7px rgba(56,56,56,.08);
  border-radius:10px;padding:24px 18px 20px;margin-bottom:0;background:#fff;
}
.matchup-sdxperts-rail .single-sidebar h4.title{
  font-size:20px;text-transform:uppercase;color:#383838;display:inline-block;
  margin:0 0 18px;position:relative;padding-left:20px;width:100%;
}
.matchup-sdxperts-rail .single-sidebar h4.title:after{
  position:absolute;content:'';left:0;top:50%;transform:translateY(-50%);
  width:10px;height:10px;background-color:#ff6000;border-radius:50%;
}
.matchup-sdxperts-rail .bettor-ranking .ran-cont{padding:0;max-width:100%}
.matchup-sdxperts-rail #matchupSdxpertsCappers{display:flex;flex-direction:column;align-items:center;width:100%}
.matchup-sdxperts-rail .sdx-empty{font-size:13px;color:#888;font-style:italic;text-align:center;padding:12px 4px}
.matchup-sdxperts-rail .authority .all-members .single-authority-member{width:100%;text-align:center}
.matchup-sdxperts-rail .authority .all-members .single-authority-member .part-pic img{
  width:100%;max-width:150px;height:auto;display:block;margin:0 auto;
}
.matchup-sdxperts-rail .authority .all-members .single-authority-member .part-info{
  width:100%;max-width:210px;padding:30px 6px 18px;margin-top:18px;
}
.matchup-sdxperts-rail .authority .all-members .single-authority-member .part-info span.member-name{
  font-size:18px;line-height:1.3;margin-bottom:4px;
}
.matchup-sdxperts-rail .bettor-ranking .all-members .single-authority-member .part-info span.member-designation{
  font-size:15px;line-height:1.45;
}
.matchup-sdxperts-rail .bettor-ranking .all-members .single-authority-member .part-info span.member-designation span.winning-number{
  color:#4D8E53;
}

/* MATCHUP CARDS */
.matchup-section{padding:0 0 20px}
.matchup-section-head{font-family:'Barlow Condensed',sans-serif;font-size:17px;font-weight:700;color:var(--text);margin-bottom:14px;display:flex;align-items:center;gap:8px}
.mc-league-block{display:flex;flex-direction:column;gap:12px;margin:10px 0}
.mc-league-block--al{--mc-accent:#1e88e5}
.mc-league-block--nl{--mc-accent:#e53935}

.mc-team-details{
  background:#fff;
  border:1px solid var(--border);
  border-radius:12px;
  overflow:hidden;
}
.mc-team-details--al{border-left:6px solid #1e88e5}
.mc-team-details--nl{border-left:6px solid #e53935}

.mc-team-summary{
  padding:12px 12px;
  display:flex;
  align-items:center;
  gap:10px;
  cursor:pointer;
  user-select:none;
}
.mc-team-summary::-webkit-details-marker{display:none}
.mc-team-summary .mc-team-summary-spacer{flex:1}

.mc-team-summary-abbr{
  font-family:'Barlow Condensed',sans-serif;
  font-weight:900;
  letter-spacing:.06em;
  font-size:16px;
  color:var(--brown);
  min-width:44px;
  text-align:left;
}
.mc-team-summary-name{
  font-size:13px;
  font-weight:700;
  color:var(--text);
  overflow:hidden;
  text-overflow:ellipsis;
  white-space:nowrap;
  flex:1;
  min-width:0;
}
.mc-team-summary-conv{display:flex;align-items:center;justify-content:center}
.mc-team-summary-badge{display:flex;align-items:center;justify-content:center}

.mc-team-cards{padding:0 12px 14px}
.mc-team-empty{padding:10px 0;color:#888;font-style:italic;text-align:center}

.matchup-grid{display:flex;flex-wrap:wrap;gap:16px}
.matchup-cards-grid{
  display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;
  align-items:stretch;margin-bottom:8px;width:100%;justify-content:center;
}
.matchup-cards-grid--n2{grid-template-columns:repeat(2,minmax(0,280px));max-width:100%;justify-content:center}
.matchup-cards-grid--n1{grid-template-columns:minmax(0,min(520px,100%));justify-content:center}
.matchup-card{background:var(--surface);border-radius:10px;width:100%;max-width:100%;min-width:0;overflow:visible;box-sizing:border-box;position:relative}
.matchup-card.qc-congruence{border:2px solid var(--brown);box-shadow:inset 4px 0 0 var(--green),inset -4px 0 0 var(--red)}
.mc-header-shell{position:relative;padding:10px 12px;border-bottom:1px solid var(--border);background:#faf7f3}
.mc-header{display:flex;align-items:center;justify-content:space-between;gap:6px;flex-wrap:nowrap}
.mc-header-team{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600;min-width:0;flex:1}
.mc-header-away{justify-content:flex-start}
.mc-header-home{justify-content:flex-end;text-align:right}
.mc-header-center{display:flex;align-items:center;justify-content:center;gap:6px;flex-shrink:0;font-size:10px;font-weight:800;color:var(--text2);flex-wrap:wrap;white-space:normal;line-height:1.1}
.mc-hc-ou{width:100%;text-align:center;color:var(--text3);font-weight:800;letter-spacing:.02em}
.mc-hc-abbr{font-variant-numeric:tabular-nums;letter-spacing:.04em}
.mc-hc-league{display:flex;align-items:center;justify-content:center;gap:4px}
.mc-hc-league-sep{opacity:.65;font-size:11px}
.mc-hc-ml{display:flex;align-items:center;justify-content:center;gap:4px}
.mc-hc-ml-sep{opacity:.65;font-weight:900}
.mc-league-mini{display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;letter-spacing:.4px;text-transform:uppercase;line-height:1;padding:3px 6px;border-radius:999px;color:#fff}
.mc-league-mini--al{background:#1e88e5}
.mc-league-mini--nl{background:#e53935}
.mc-header-ml{font-variant-numeric:tabular-nums}
.mc-header-ml-sep{opacity:.45;font-weight:500}
.mc-at{color:var(--text3);font-size:10px;font-weight:600}
.mc-sidecar-tri{position:absolute;top:-1px;z-index:12;width:22px;height:26px;border:1px solid #444;background:#111;color:#FFD54F;font-size:11px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0;transition:color .15s,background .15s}
.mc-sidecar-tri:hover{color:#fff;background:#222}
.mc-sidecar-tri--left{left:4px;border-radius:4px 0 0 4px}
.mc-sidecar-tri--right{right:4px;border-radius:0 4px 4px 0}
.mc-sidecar{position:absolute;top:100%;z-index:20;display:none;width:168px;background:#111;border:1px solid #444;border-radius:0 0 6px 6px;padding:8px;box-shadow:0 6px 16px rgba(0,0,0,.35)}
.mc-sidecar--left{left:0;border-top:none}
.mc-sidecar--right{right:0;border-top:none}
.mc-sidecar.open{display:block}
.mc-sidecar-title{color:#888;font-size:9px;letter-spacing:.4px;text-transform:uppercase;margin-bottom:6px;text-align:center}
.mc-sidecar-circles{display:grid;grid-template-columns:1fr;gap:8px}
.mc-mrt-dual{display:grid;grid-template-columns:1fr 1fr;gap:6px;align-items:center}
.mc-mrt-circle{display:flex;flex-direction:column;align-items:center;justify-content:center;width:54px;height:54px;border-radius:50%;border:2px solid #555;background:#1a1a1a;margin:0 auto}
.mc-mrt-circle--window{border-color:#888}
.mc-mrt-circle--refined{border-color:#FFD54F}
.mc-mrt-circle--pos{border-color:#81C784;color:#A5D6A7}
.mc-mrt-circle--neg{border-color:#EF9A9A;color:#FFCDD2}
.mc-mrt-circle-lbl{font-size:8px;color:#888;text-transform:uppercase;letter-spacing:.2px}
.mc-mrt-circle-val{font-size:11px;font-weight:700;font-family:'Barlow Condensed',sans-serif;line-height:1.1}
.mrt-pipe-sep{color:var(--text3);font-weight:500;margin:0 2px}
.qual-good-col .qual-game-lbl{color:var(--text2);font-weight:600;font-size:11px;margin-left:4px}
.conv-ring--hot:not(.neg){background:var(--green-light);box-shadow:0 2px 8px rgba(46,125,50,.4)}
.conv-ring--hot.neg{background:var(--red-light);box-shadow:0 2px 8px rgba(198,40,40,.4)}
.conv-ring--mixed{
  background:linear-gradient(135deg,var(--green-pale) 50%,var(--red-pale) 50%);
  color:var(--text);
  border:none;
}
.mc-val.mixed{background:linear-gradient(90deg,var(--green-pale) 50%,var(--red-pale) 50%);color:var(--text);font-weight:700}
.mc-val.pos-soft{color:var(--green);opacity:.85}
.mc-val.neg-soft{color:var(--red);opacity:.85}
.mc-conv-label{font-size:10px;font-weight:700;letter-spacing:.3px;text-transform:uppercase;color:var(--text2)}
.mc-header{padding:10px 12px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border)}
.mc-teams{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600}
.mc-logo{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:9px;color:#fff;font-weight:700}
.mc-at{color:var(--text3);font-size:10px}
.mc-line{font-size:11px;font-weight:700;color:var(--text2)}
.mc-body{padding:0}
.mc-row{display:grid;grid-template-columns:minmax(0,1fr) minmax(96px,auto) minmax(0,1fr);align-items:center;padding:6px 12px;border-bottom:1px solid #f5f2ee;font-size:12px;gap:4px}
.mc-val{font-weight:700;text-align:center;font-variant-numeric:tabular-nums}
.mc-val.pos{color:var(--green)}
.mc-val.neg{color:var(--red)}
.mc-val.neu{color:var(--neutral)}
.mc-cat{text-align:center;color:var(--text2);font-size:11px;font-weight:500;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;line-height:1.25;padding:0 4px}
.mc-cat-row{display:flex;align-items:center;justify-content:center;gap:4px;flex-wrap:wrap;max-width:100%}
.mc-cat-row--game{gap:3px}
.mc-cat-main{font-weight:600;color:var(--text2)}
.mc-cat-mid{font-weight:700;font-size:11px;color:var(--text);letter-spacing:.02em}
.mc-cat-game-txt{font-size:10px;font-weight:700;line-height:1.1}
.mc-cat-game-txt--away{color:var(--red)}
.mc-cat-game-txt--home{color:var(--green)}
.mc-cat-side-txt{font-size:10px;font-weight:600;color:var(--text)}
.mc-cat-sep{color:var(--text3);font-weight:500;padding:0 2px}
.mc-tag{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;line-height:1}
.mc-tag--aw{color:var(--red)}
.mc-tag--hm{color:var(--green)}
.mc-conv-row{display:grid;grid-template-columns:minmax(0,1fr) minmax(96px,auto) minmax(0,1fr);align-items:center;padding:8px 12px;background:#f9f6f2;gap:4px}
.mc-conv .conv-ring{width:42px;height:42px;min-width:42px;min-height:42px;font-size:17px}
.mc-conv{display:flex;align-items:center;justify-content:center}
.mc-conv-badge{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff}
.mc-streaks-bar{
  display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:8px;
  padding:8px 10px;background:#111;border-top:2px solid #222;
}
.mc-streaks-bar-team{display:flex;align-items:center;gap:6px;min-width:0}
.mc-streaks-bar-team--away{justify-content:flex-start}
.mc-streaks-bar-team--home{justify-content:flex-end}
.mc-streaks-bar-team .team-logo,.mc-streaks-bar-team .team-logo-img{
  width:28px;height:32px;min-width:28px;min-height:32px;
  border-radius:6px;object-fit:contain;background:#fff;padding:3px;
  box-sizing:border-box;box-shadow:0 2px 6px rgba(0,0,0,.35);flex-shrink:0;
}
.mc-streaks-bar-team .team-logo{
  display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#fff;
}
.mc-streaks-bar-mid{display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap;color:#FFD54F;font-size:10px;font-weight:700;letter-spacing:.6px;text-transform:uppercase}
.mc-streaks-sync{background:#111;border:1px solid #444;color:#ccc;font-size:9px;font-weight:600;padding:3px 8px;border-radius:4px;cursor:pointer;letter-spacing:.3px;text-transform:none}
.mc-streaks-sync:hover{color:#fff;border-color:var(--gold)}
.mc-row--mrt-pipe .mc-cat-main{font-weight:700;color:var(--brown)}
.mc-streaks-tri{
  width:26px;height:26px;border:1px solid #444;background:#1a1a1a;color:#FFD54F;
  font-size:12px;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0;
  transition:background .15s,color .15s;
}
.mc-streaks-tri:hover,.mc-streaks-tri.open{background:#222;color:#fff}
.mc-black-box{
  display:none;
  background-color:var(--brown-dark);
  background-image:url('https://sportsdata.com/img/nbaback.jpg');
  background-size:cover;
  background-position:center;
  background-repeat:no-repeat;
  border-top:3px solid var(--brown);
  padding:10px 12px;
  position:relative;
  z-index:0;
}
.mc-black-box::before{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(180deg,rgba(255,248,235,.72) 0%,rgba(245,230,210,.78) 100%);
  pointer-events:none;
  z-index:0;
}
.mc-black-box.open{display:block}
.mc-bb-header{
  position:relative;
  z-index:2;
  display:flex;
  justify-content:center;
  align-items:center;
  margin-bottom:10px;
  font-family:'Barlow Condensed',sans-serif;
  font-size:14px;
  font-weight:900;
  color:var(--brown);
  letter-spacing:.2px;
}
.mc-bb-header-title{color:var(--brown-ink,#2C2C2A)}
.mc-bb-logo-row{
  position:relative;
  z-index:2;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:14px;
  margin-bottom:10px;
}
.mc-bb-logo-box{
  width:44px;
  height:44px;
  border-radius:10px;
  background:#fff;
  color:#111;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:900;
  font-size:12px;
  box-shadow:0 3px 10px rgba(0,0,0,.25);
}
.mc-bb-logo-mid-spacer{display:none}
.mc-bb-row{
  position:relative;
  z-index:1;
  display:grid;
  grid-template-columns:1fr 88px 1fr;
  gap:8px;
  align-items:center;
  padding:5px 0;
  border-bottom:1px solid rgba(123,74,45,.25);
  font-size:12px;
}
.mc-bb-row:last-child{border-bottom:none}
.mc-bb-mrt{text-align:center;font-weight:700;font-family:'Barlow Condensed',sans-serif;color:var(--brown-ink)}
.mc-bb-mrt.pos{color:var(--matrix-orange)}
.mc-bb-mrt.neg{color:var(--red)}
.mc-bb-mrt.neu{color:#5C4A30}
.mc-bb-cat{
  text-align:center;
  color:var(--brown);
  font-size:10px;
  font-weight:700;
  letter-spacing:.35px;
  text-transform:uppercase;
}
.matchup-card[data-mc-mode="streaks"] .mc-val.pos,
.matchup-card[data-mc-mode="streaks"] .mc-val.neg{background:transparent!important;padding:0}
.matchup-card[data-mc-mode="streaks"] .mc-val.pos{color:var(--matrix-orange);font-weight:700}
.matchup-card[data-mc-mode="streaks"] .mc-val.neg{color:var(--red);font-weight:700}
.matchup-card[data-mc-mode="streaks"] .mc-val.neu{color:#888}
.matchup-card[data-mc-mode="streaks"] .mc-val.pos-soft{color:var(--matrix-orange);opacity:.9}
.matchup-card[data-mc-mode="streaks"] .mc-val.neg-soft{color:var(--red);opacity:.9}
.matchup-card.qc-green .mc-val.pos{color:var(--matrix-orange)}
.matchup-card.qc-green .mc-val.pos-soft{color:var(--matrix-orange)}
.matchup-card.qc-red .mc-val.neg,
.matchup-card.qc-red .mc-val.neg-soft{color:var(--red)}
.matchup-card.qc-congruence .mc-val.pos{color:var(--green)}
.matchup-card.qc-congruence .mc-val.neg{color:var(--red)}
/* QUAL PAGE */
.qual-section{padding:16px 20px;display:flex;flex-direction:column;align-items:center}
.qual-section>.qual-scroll-outer,.qual-section>.dwb-section{align-self:stretch;width:100%}
.qual-group-head{font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:700;padding:10px 18px;border-radius:6px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between}
.qgh-brown{background:var(--brown);color:#fff}
.qgh-green{background:var(--green);color:#fff}
.qgh-red{background:var(--red);color:#fff}
.qgh-orange{background:var(--orange);color:#fff}
.qgh-core-streaks{display:flex;gap:4px}
.qs-btn{padding:3px 12px;border-radius:10px;font-size:11px;font-weight:600;cursor:pointer;border:1.5px solid rgba(255,255,255,.4);background:transparent;color:#fff;transition:.15s}
.qs-btn.active{background:rgba(255,255,255,.25);border-color:#fff}
.qual-cards{display:flex;flex-wrap:wrap;gap:14px;margin-bottom:8px}
.matchup-cards-grid .qual-card{width:100%;max-width:100%;min-width:0}
.qual-card{background:var(--surface);border-radius:10px;width:280px;overflow:visible;position:relative}
.qc-green{border:2px solid var(--green)}
.qc-red{border:2px solid var(--red)}
.qc-brown{border:2px solid var(--brown)}
.qc-orange{border:2px solid var(--orange)}
.qc-head{padding:8px 10px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border)}
.qc-teams{display:flex;align-items:center;gap:5px;font-size:12px;font-weight:600}
.qc-logo{width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:8px;color:#fff;font-weight:700}
.qc-body{padding:0}
.qc-row{display:grid;grid-template-columns:1fr 90px 1fr;align-items:center;padding:5px 10px;border-bottom:1px solid #f5f2ee;font-size:11px}
.qc-val{font-weight:600;text-align:center}
.qc-val.pos{color:var(--green);background:var(--green-pale);border-radius:3px;padding:1px 4px}
.qc-val.neg{color:var(--red);background:var(--red-pale);border-radius:3px;padding:1px 4px}
.qc-val.neu{color:var(--neutral)}
.qc-cat{text-align:center;color:var(--text2);font-size:10px;font-weight:600;letter-spacing:.2px;text-transform:uppercase}
.qc-conv-row{display:grid;grid-template-columns:1fr 90px 1fr;align-items:center;padding:7px 10px;background:#f9f6f2;border-top:1px solid var(--border)}
.qc-streak-sidecar{position:absolute;right:-130px;top:0;width:125px;background:#1a1a1a;border-radius:6px;border:1px solid #444;padding:8px;display:none;z-index:50}
.qc-streak-sidecar.open{display:block}
.qcs-row{font-size:10px;color:#ccc;padding:2px 0;border-bottom:1px solid #333}
.qcs-val{font-weight:700;float:right}
.qcs-val.pos{color:#81C784}
.qcs-val.neg{color:#EF9A9A}
.sidecar-tri{position:absolute;top:-2px;left:-14px;background:#1a1a1a;border:1px solid #444;border-right:none;width:14px;height:28px;border-radius:4px 0 0 4px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:10px;color:#FFD54F}

/* QUAL TABLE */
.qual-table{width:100%;border-collapse:collapse;margin-bottom:12px;font-size:12px}
.qual-table th{background:var(--brown);color:#fff;padding:7px 10px;text-align:center;font-family:'Barlow Condensed',sans-serif;font-weight:600;letter-spacing:.3px;font-size:13px}
.qual-table td{padding:7px 10px;border-bottom:1px solid #eee;text-align:center;vertical-align:middle}
.qual-table tbody tr{background:var(--surface)}
.qual-table tbody tr:hover td{background:#F5F5F5}
.qt-team{display:flex;align-items:center;gap:6px;font-weight:600}
.qt-logo{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:9px;color:#fff;font-weight:700;flex-shrink:0}

/* DIRTY WHITE BALLS */
.dwb-section{background:#333;border-radius:8px;padding:14px;margin:16px 20px}
.dwb-head{color:#FFD54F;font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:700;margin-bottom:10px;letter-spacing:.5px}
.dwb-grid{display:flex;gap:12px;flex-wrap:wrap}
.dwb-card{background:#1a1a1a;border-radius:8px;padding:12px 14px;min-width:220px;border:1px solid #555}
.dwb-team{display:flex;align-items:center;gap:8px;margin-bottom:10px;padding-bottom:8px;border-bottom:1px solid #333}
.dwb-name{color:#fff;font-weight:600;font-size:14px;flex:1}
.dwb-ml{color:#FFD54F;font-size:12px;font-weight:700;margin-left:auto}
.dwb-stat{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;font-size:11px;padding:6px 0;border-bottom:1px solid #2a2a2a}
.dwb-stat-label{color:#aaa;font-weight:600;flex-shrink:0}
.dwb-stat-cat{color:#777;font-weight:500;font-size:10px}
.dwb-stat-val{font-weight:600;text-align:right;color:#f0f0f0;line-height:1.35}
.dwb-stat-val--plain{color:#e8e8e8}
.dwb-stat-val--sm{font-size:10px;color:#ccc}
.dwb-stat-sub{color:#aaa;font-weight:500;font-size:10px;margin-left:3px}
.dwb-stat-empty{color:#666}
.dwb-stat-val--good .metric-box-pos{background:rgba(129,199,132,.2);color:#A5D6A7;border:1px solid rgba(129,199,132,.45)}
.dwb-stat-val--bad .metric-box-neg{background:rgba(239,154,154,.15);color:#EF9A9A;border:1px solid rgba(239,154,154,.4)}
.dwb-stat-val .metric-box{display:inline-block;padding:4px 8px;border-radius:4px;font-size:11px}
.dwb-stat-val--plain .metric-box-pos{background:rgba(129,199,132,.15);color:#A5D6A7}
.dwb-stat-val--plain .metric-box-neg{background:rgba(239,154,154,.12);color:#EF9A9A}
.dwb-pos{color:#81C784}
.dwb-neg{color:#EF9A9A}
.dwb-ico{font-size:22px;margin-top:8px;display:block;text-align:center}

/* WHITE DOVES — CH-5 Qualifications polish */
.wd-head{display:flex;align-items:center;gap:10px;margin-bottom:4px}
.wd-head--qual{
  display:flex;
  align-items:center;
  justify-content:space-between;
  flex-wrap:nowrap;
  gap:10px;
  padding:8px 16px;
  border-radius:999px;
  margin:0 auto 10px;
  width:100%;
  max-width:min(720px,calc(100% - 24px));
  transition:background .15s,border-color .15s,box-shadow .15s;
}
.wd-head-center{display:flex;align-items:center;gap:10px;flex:1;justify-content:center;min-width:0}
.wd-head-center .wd-title{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.wd-head--qual.wd-head--pure{background:var(--brown);color:#fff;border:1px solid var(--brown-dark)}
.wd-head--qual.wd-head--pure:hover{background:#6a3f26;box-shadow:0 2px 8px rgba(123,74,45,.25)}
.wd-head--qual.wd-head--pure .wd-title{color:#fff}
.wd-head--qual.wd-head--good{background:var(--green-pale);border:1.5px solid var(--green)}
.wd-head--qual.wd-head--good:hover{background:rgba(232,245,233,.95);box-shadow:0 2px 8px rgba(46,125,50,.12)}
.wd-head--qual.wd-head--bad{background:#1a1a1a;border:1.5px solid #444}
.wd-head--qual.wd-head--bad:hover{background:#252525;box-shadow:0 2px 8px rgba(0,0,0,.2)}
.wd-head--qual.wd-head--bad .wd-title{color:#fff}
.qual-section--pure .pure-dove-note{margin:0 auto 8px;text-align:center;max-width:640px}
.qual-section .qual-scroll-outer{margin-left:0;margin-right:0}
.qual-section--good .team-row.grid-qual.row-orange:hover{background:rgba(255,243,224,.92);border-left-color:var(--orange)}
.qual-section--bad .team-row.grid-qual.row-pink:hover{background:rgba(252,228,236,.95);border-left-color:var(--matrix-pink)}
.qual-section--pure .team-row.grid-qual.row-pure:hover{background:rgba(123,74,45,.1);border-left-color:var(--brown)}
.qual-plateau-badge{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  margin-left:4px;
  min-width:16px;
  height:16px;
  padding:0 4px;
  border-radius:999px;
  background:var(--gold);
  color:#1a1208;
  font-size:10px;
  font-weight:800;
  line-height:1;
  vertical-align:middle;
}
.qual-foe-hover .hover-tooltip.qual-foe-tip{display:none!important;visibility:hidden;pointer-events:none}
#qual-foe-tip-portal{
  position:fixed;
  z-index:10050;
  display:none;
  min-width:240px;
  max-width:min(300px,calc(100vw - 24px));
  pointer-events:none;
  background:#fff;
  border:1.5px solid var(--border);
  border-radius:8px;
  padding:12px;
  font-size:12px;
  box-shadow:0 8px 28px rgba(0,0,0,.22);
}
#qual-foe-tip-portal .tooltip-head{font-size:13px;margin-bottom:8px}
#qual-foe-tip-portal .tooltip-row{display:flex;justify-content:space-between;gap:20px;padding:2px 0;border-bottom:1px solid #f0ece6}
#qual-foe-tip-portal .tooltip-cat{color:var(--text2)}
.qual-foe-hover:hover .hover-tooltip,.qual-foe-hover.tooltip-open .hover-tooltip{display:none!important}
.money-moves-sub{
  flex-wrap:wrap;gap:8px;
  justify-content:flex-start;
}
.qual-grading-toggle{
  display:inline-flex;align-items:center;gap:6px;
  padding:4px 14px;border-radius:12px;font-size:11px;font-weight:600;
  cursor:pointer;border:1.5px solid transparent;background:transparent;
  color:var(--brown);transition:.15s;letter-spacing:.3px;
}
.qual-grading-toggle:hover{border-color:var(--brown)}
.qual-grading-toggle-state{color:var(--gold);font-weight:700}
.money-moves-sub-end{
  margin-left:auto;
  display:flex;align-items:center;gap:8px;
  flex:0 0 auto;
}
.btn-2nd-half-reverse{
  appearance:none;border:1.5px solid #6b21a8;
  background:linear-gradient(90deg,#3b0764,#6b21a8);
  color:#fff;font-size:11px;font-weight:800;letter-spacing:.04em;
  text-transform:uppercase;border-radius:12px;
  padding:6px 14px;min-height:32px;cursor:pointer;
  white-space:nowrap;box-shadow:0 0 12px rgba(168,85,247,.28);
}
.btn-2nd-half-reverse:hover{filter:brightness(1.08)}
.btn-2nd-half-reverse.is-active{
  background:#111;border-color:#a855f7;color:#e9d5ff;
}
.poki-banner{
  display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
  margin:10px 20px 0;padding:10px 14px;
  background:linear-gradient(90deg,#3b0764,#6b21a8,#3b0764);
  border-radius:10px;color:#fff;
}
.poki-banner h2{
  margin:0;font-family:'Barlow Condensed',sans-serif;
  font-size:18px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
}
.poki-banner p{margin:2px 0 0;font-size:11px;color:#d8b4fe}
.poki-banner-badge{
  background:#a855f7;color:#fff;font-size:10px;font-weight:800;
  padding:4px 10px;border-radius:999px;letter-spacing:.06em;text-transform:uppercase;
}
.poki-alert{
  margin:8px 20px 0;padding:8px 14px;
  background:linear-gradient(90deg,#1a0a2e,#2d1458,#1a0a2e);
  border:1px solid #6b21a8;border-radius:8px;
  font-size:11px;color:#d8b4fe;
}
#qualContent.qual-content--pokieman .qual-section--poki-good .wd-head--qual{
  background:linear-gradient(90deg,#6b21a8,#7c3aed,#6b21a8);
  border-color:#a855f7;
}
#qualContent.qual-content--pokieman .qual-section--poki-good .wd-title,
#qualContent.qual-content--pokieman .qual-section--poki-good .wd-dove{color:#f3e8ff}
#qualContent.qual-content--pokieman .qual-section--poki-good .qs-btn{
  color:#f3e8ff;border-color:rgba(255,255,255,.45);
}
#qualContent.qual-content--pokieman .qual-section--poki-good .qs-btn.active{
  background:rgba(255,255,255,.2);border-color:#fff;color:#fff;
}
#qualContent.qual-content--pokieman .qual-section--poki-bad .wd-head--qual{
  background:linear-gradient(90deg,#1e3a5f,#1d4ed8,#1e3a5f);
  border-color:#60a5fa;
}
#qualContent.qual-content--pokieman .qual-section--poki-bad .wd-title,
#qualContent.qual-content--pokieman .qual-section--poki-bad .wd-dove{color:#dbeafe}
#qualContent.qual-content--pokieman .qual-section--poki-bad .qs-btn{
  color:#dbeafe;border-color:rgba(255,255,255,.5);
}
#qualContent.qual-content--pokieman .qual-section--poki-bad .qs-btn.active{
  background:rgba(255,255,255,.22);border-color:#fff;color:#fff;
}
#qualContent.qual-content--pokieman .team-row.row-poki-good{
  border-left:3px solid #a855f7;
}
#qualContent.qual-content--pokieman .team-row.row-poki-bad{
  border-left:3px solid #60a5fa;
}
.qual-ml-notice{color:var(--text2);font-size:11px;flex:1 1 100%;text-align:center;padding:4px 0}
@media (min-width:769px){
  .qual-ml-notice{flex:1 1 auto;text-align:left;padding:0}
}
@media (max-width:560px){
  .money-moves-sub-end{margin-left:0;width:100%}
  .btn-2nd-half-reverse{width:100%}
  .poki-banner{margin:10px 12px 0}
  .poki-alert{margin:8px 12px 0}
}
.ac-money{font-size:var(--matrix-wl-money-font);font-weight:700;color:var(--gold);text-align:center;margin-top:6px;font-family:'Barlow Condensed',sans-serif}
.grading-board{
  margin:12px 20px 14px;
  padding:14px 16px;
  background:#f0ece6;
  border:1px solid var(--border);
  border-radius:10px;
}
.grading-board-head{
  display:flex;
  flex-wrap:wrap;
  align-items:center;
  justify-content:space-between;
  gap:10px 14px;
  margin-bottom:12px;
}
.grading-board-title{
  font-family:'Barlow Condensed',sans-serif;
  font-size:18px;
  font-weight:700;
  color:var(--brown);
  letter-spacing:.3px;
}
.grading-board-tabs{display:flex;flex-wrap:wrap;gap:6px}
.grading-board-tabs button{
  padding:7px 16px;
  border:1px solid var(--border);
  border-radius:999px;
  background:#fff;
  font-size:12px;
  font-weight:700;
  cursor:pointer;
  font-family:'Barlow Condensed',sans-serif;
  letter-spacing:.4px;
  min-height:36px;
}
.grading-board-tabs button.active{background:var(--brown);color:#fff;border-color:var(--brown)}
.ac-w--ro,.ac-l--ro{display:inline-flex;align-items:center;justify-content:center;cursor:default}
.ac-pnl-line{font-size:var(--matrix-wl-meta-font);font-weight:700;color:var(--gold);margin-top:4px;line-height:1.2}
.grading-panel.hidden{display:none}
.grading-panel-grid{
  display:grid;
  grid-template-columns:repeat(4,minmax(0,1fr));
  gap:10px;
  width:100%;
}
.grading-panel-grid .admin-cell{
  display:flex;
  flex-direction:column;
  align-items:stretch;
  justify-content:flex-start;
  padding:5px;
  min-width:0;
  background:#fff;
  border:1.5px solid #fff;
  border-radius:8px;
  box-shadow:0 0 0 1px rgba(44,44,42,.08);
}
.grading-panel-grid .grading-metric-inner{
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:flex-start;
  gap:6px;
  padding:10px 8px 9px;
  min-width:0;
  background:#111;
  border:1px solid rgba(255,255,255,.92);
  border-radius:6px;
  position:relative;
}
.grading-panel-grid .grading-metric-inner--static{
  background:#0a0a0a;
}
.grading-panel-grid .grading-metric-dove{
  position:absolute;
  top:50%;
  right:6px;
  transform:translateY(-50%);
  font-size:15px;
  line-height:1;
  opacity:.85;
  pointer-events:none;
}
.grading-panel-grid .grading-metric-dove--white{
  filter:brightness(0) invert(1);
}
.grading-panel-grid .ac-label{
  text-align:center;
  margin:0;
  padding:0 18px;
  font-size:var(--matrix-wl-label-font);
  font-weight:600;
  letter-spacing:.85px;
  width:100%;
  color:#f5f0e8;
  text-transform:uppercase;
}
.grading-panel-grid .ac-label--gold{color:var(--gold)}
.grading-panel-grid .ac-label--static{color:#fff}
.grading-panel-grid .ac-vals{
  display:flex;
  gap:8px;
  justify-content:center;
  align-items:center;
  width:auto;
  max-width:100%;
}
.grading-panel-grid .ac-vals .ac-w,
.grading-panel-grid .ac-vals .ac-l{
  flex:0 0 auto;
  width:auto;
  min-width:2.75em;
  min-height:var(--matrix-wl-stat-min-h);
  padding:8px 11px;
  text-align:center;
}
.grading-panel-grid .ac-vals .ac-w:hover{background:var(--green-light)}
.grading-panel-grid .ac-vals .ac-l:hover{background:var(--red-light)}
.grading-panel-grid .ac-money{
  text-align:center;
  margin-top:0;
  width:100%;
  font-size:var(--matrix-wl-money-font);
  font-weight:700;
  color:var(--gold);
}
.grading-panel-grid .ac-pnl-line{
  text-align:center;
  font-size:var(--matrix-wl-meta-font);
  line-height:1.25;
  word-break:break-word;
  color:var(--gold);
}
.wd-head--qual.wd-head--pure .wd-head-center{padding:0 6px}
@media (max-width:768px){
  .grading-board{margin:10px 12px 12px;padding:12px 10px}
  .grading-board-title{font-size:17px}
  .grading-panel-grid{
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:10px;
  }
  .grading-panel-grid .admin-cell{padding:4px}
  .grading-panel-grid .grading-metric-inner{padding:9px 7px 8px}
  .grading-panel-grid .ac-label{font-size:var(--matrix-wl-label-font)}
  .grading-panel-grid .ac-money{font-size:var(--matrix-wl-money-font);line-height:1.15}
  .grading-panel-grid .ac-pnl-line{font-size:var(--matrix-wl-meta-font)}
}
.team-row.row-pure:hover{background:var(--green-pale);border-left-color:var(--green)}
.team-row.row-orange:hover{background:var(--orange-pale);border-left-color:var(--orange)}
.team-row.row-pink:hover{background:#FCE4EC;border-left-color:var(--matrix-pink)}
.dwb-section.dwb-section--boys{
  background:linear-gradient(180deg,#1a2744 0%,#111 100%);
  border:1px solid #2a3a5c;
  border-radius:10px;
  margin:16px 0;
  padding:14px 16px;
}
.dwb-section--boys .dwb-head{
  color:#fff;
  font-size:15px;
  margin-bottom:12px;
  padding:8px 14px;
  border-radius:999px;
  background:rgba(255,255,255,.06);
  display:inline-flex;
  flex-wrap:wrap;
  gap:6px;
  align-items:center;
}
.qual-play-shrug{font-size:28px;line-height:1;text-align:center}
.pure-dove-note{font-size:11px;color:var(--text2);font-style:italic;margin:0 0 8px;padding:0 4px 0 0}
.qual-metric-lbl{font-size:10px;font-weight:700;color:var(--text2);text-transform:uppercase;letter-spacing:.04em;margin-bottom:2px}
.qual-metric-lbl--bad{color:var(--red)}
.qual-metric-stack{display:flex;flex-direction:column;gap:6px}
.wd-head--qual .wd-title{color:var(--text)}
.wd-head--qual .qs-btn{color:var(--text);border-color:var(--border);white-space:nowrap;flex-shrink:0}
.wd-head--qual .qs-btn.active{background:var(--brown);color:#fff;border-color:var(--brown)}
.wd-head--qual .qs-btn:disabled{opacity:.4;cursor:not-allowed;pointer-events:none}
.wd-head--qual.wd-head--pure .qs-btn{color:#fff;border-color:rgba(255,255,255,.45)}
.wd-head--qual.wd-head--pure .qs-btn.active{background:rgba(255,255,255,.22);border-color:#fff;color:#fff}
.wd-head--qual.wd-head--bad .qs-btn{color:#fff;border-color:rgba(255,255,255,.4)}
.wd-head--qual.wd-head--bad .qs-btn.active{background:rgba(255,255,255,.18);border-color:#fff;color:#fff}
.wd-dove{font-size:24px}
.wd-dove--white{filter:brightness(0) invert(1)}
.wd-head--qual.wd-head--bad .wd-dove--white{filter:brightness(0) invert(1)}
.wd-dove--pair{letter-spacing:-4px}
.wd-title{font-family:'Barlow Condensed',sans-serif;font-size:20px;font-weight:700;color:var(--text)}
.div-header.grid-qual,
.team-row.grid-qual{
  grid-template-columns:68px 52px 64px 68px 72px minmax(100px,1.2fr) 88px 96px 56px 52px;
  column-gap:12px;
  padding-left:18px;
  padding-right:18px;
}
.qual-scroll-outer .div-header.grid-qual,
.qual-scroll-outer .team-row.grid-qual{min-width:988px}
.qual-foe-hover{position:relative;cursor:help;outline:none}
.qual-foe-hover:focus-visible{box-shadow:0 0 0 2px var(--brown);border-radius:6px}
.qual-foe-hover .hover-tooltip{display:none!important}
.qual-dwb-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
@media (max-width:900px){.qual-dwb-grid{grid-template-columns:1fr}}
.qual-sortable{cursor:pointer;user-select:none}
.qual-sortable:hover{color:#fff;text-decoration:underline}
.team-row.grid-qual .team-cell,
.team-row.grid-qual .game-desc,
.team-row.grid-qual .qual-foe-cell{padding:0 6px;min-width:0}
.team-row.grid-qual .metric-box{padding:8px 10px;white-space:nowrap}
.qual-foe-cell{display:flex;align-items:center;justify-content:center}
.qual-foe-logo-cell{min-width:52px}
.qual-foe-logo-cell .qual-foe-ml{display:block;font-size:10px;font-weight:700;color:var(--text2);margin-top:2px;line-height:1.2}
.team-row.grid-qual .qual-play-line-cell{display:flex;align-items:center;justify-content:center}
.team-row.grid-qual .qual-play-status-cell{display:flex;align-items:center;justify-content:center;padding:4px 2px}
.team-row.grid-qual .qual-play-status-cell .qual-play-result{display:flex;align-items:center;justify-content:center;min-width:38px;min-height:38px}
.team-row.grid-qual .qual-play-line-cell .team-logo-cell{min-width:48px}
.team-row.grid-qual .qual-play-ml-cell{font-weight:600;text-align:center;min-width:48px}
.ac-pnl-summary{display:block;font-size:11px;font-weight:600;color:var(--gold);margin-top:4px;text-align:center;line-height:1.3}

/* NO QUALIFY MSG */
.no-qual{text-align:center;padding:24px;color:var(--text2);font-style:italic;font-size:14px;background:#f9f6f2;border-radius:6px;margin:8px 0}

/* EMPTY STATE */
.empty-grp{background:#f5f2ee;border-radius:6px;padding:20px;text-align:center;color:var(--text2);font-style:italic;font-size:13px;margin-bottom:12px}

/* ADMIN GRID */
.admin-panel{background:#f0ece6;border-radius:8px;padding:14px 20px;margin:8px 20px;border:1px solid var(--border)}
.admin-title{font-family:'Barlow Condensed',sans-serif;font-size:15px;font-weight:700;color:var(--brown);margin-bottom:10px;letter-spacing:.3px}
.admin-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px}
.admin-grid-stats,.admin-grid-pnl{display:contents}
.admin-cell{background:#fff;border-radius:6px;padding:10px;border:1px solid var(--border);min-width:0}
.ac-label{font-size:10px;color:var(--text2);letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;text-align:center}
.ac-vals{display:flex;gap:6px;justify-content:center}
.ac-vals .ac-w,.ac-vals .ac-l{flex:1;min-width:0}
.ac-w{background:var(--green);color:#fff;padding:6px 10px;border-radius:4px;font-weight:700;font-size:var(--matrix-wl-stat-font);font-family:'Barlow Condensed',sans-serif;cursor:pointer}
.ac-l{background:var(--red);color:#fff;padding:6px 10px;border-radius:4px;font-weight:700;font-size:var(--matrix-wl-stat-font);font-family:'Barlow Condensed',sans-serif;cursor:pointer}
.ac-w:hover{background:#1B5E20}
.ac-l:hover{background:#7f0000}
.admin-cell .wl-cell{
  display:block;
  width:100%;
  box-sizing:border-box;
  font-size:12px;
  padding:8px;
  border-radius:4px;
  background:#0a0a0a;
  text-align:center;
  font-family:'Barlow Condensed',sans-serif;
  font-weight:700;
}
#aq-pnl-all{color:var(--gold);border:1px solid var(--gold)}

/* SCROLLABLE */
.scroll-x{overflow-x:auto}

/* LEAGUE COLUMN VIEW */
.lcv-wrapper{padding:20px;overflow-x:auto}
.lcv-table{width:100%;border-collapse:collapse;table-layout:fixed;min-width:920px}
.lcv-table th{background:#2C2C2A;color:#fff;padding:8px 10px;text-align:center;font-size:12px;font-weight:600;letter-spacing:.3px;position:sticky;top:0}
.lcv-table td{padding:8px 10px;border-bottom:1px solid #eee;vertical-align:middle;background:var(--surface)}
.lcv-table tbody tr td{background:var(--surface)}
.lcv-table tbody tr:hover td{background:#F5F5F5}
.lcv-div-row td{background:var(--brown)!important;color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:.3px;padding:6px 12px}
.lcv-wl{font-size:12px;font-weight:600;text-align:center}
.lcv-col-team{width:17%;text-align:left!important;padding-left:12px}
.lcv-col-stat{width:10%}
.lcv-col-gamenum{width:12%}
.lcv-col-series-site{width:26%;white-space:nowrap;font-size:11px;letter-spacing:.02em;font-variant-numeric:tabular-nums}
.lcv-col-conv{width:9%}

/* TEAM VS FOE */
.tvf-wrapper{padding:20px}
.tvf-row{display:flex;gap:16px;margin-bottom:20px;flex-wrap:wrap}
.tvf-card{background:var(--surface);border:1.5px solid var(--border);border-radius:10px;min-width:220px;flex:1;overflow:hidden}
.tvf-head{background:var(--brown);color:#fff;padding:8px 12px;font-family:'Barlow Condensed',sans-serif;font-size:15px;font-weight:700;display:flex;align-items:center;gap:8px}
.tvf-body{padding:0}
.tvf-team-row{display:flex;align-items:center;padding:8px 12px;border-bottom:1px solid #eee;gap:8px}
.tvf-logo{width:28px;height:28px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:10px;color:#fff;font-weight:700}
.tvf-name{font-size:12px;font-weight:600;flex:1}
.tvf-stats{display:flex;gap:4px}
.tvf-stat{font-size:11px;font-weight:700;padding:2px 6px;border-radius:3px;background:#f5f2ee;color:var(--text2)}
.tvf-stat.pos{background:var(--green-pale);color:var(--green)}
.tvf-stat.neg{background:var(--red-pale);color:var(--red)}

/* UTIL */
.hidden{display:none!important}
.flex{display:flex}
.gap-8{gap:8px}
.items-center{align-items:center}
.justify-between{justify-content:space-between}
.ml-auto{margin-left:auto}
.mt-2{margin-top:8px}
.br6{border-radius:6px}
.bold{font-weight:700}
.italic{font-style:italic}
.text-muted{color:var(--text2)}
.text-small{font-size:11px}

/* SCROLLBAR */
::-webkit-scrollbar{height:5px;width:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px}

/* BOARD HORIZONTAL SCROLL (all widths; required on mobile) */
.board-scroll-hint{display:none;font-size:10px;color:var(--text3);text-align:center;padding:6px 12px 0;letter-spacing:.3px}
#divisionBoard{min-width:680px}

/* STICKY SUB-NAV (matchup / qual) */
.mlb2mins-sticky-sub{
  position:sticky;
  top:var(--matrix-header-stack-h,116px);
  z-index:90;
  background:#faf7f3;
  border-bottom:1px solid var(--border);
  padding:8px 12px;
  padding-left:max(12px,env(safe-area-inset-left,0));
  padding-right:max(12px,env(safe-area-inset-right,0));
  display:flex;
  gap:6px;
  flex-wrap:wrap;
  align-items:center;
}
.qual-ml-notice{
  flex:1 1 100%;
  text-align:center;
  font-size:11px;
  color:var(--text2);
  line-height:1.35;
  padding:2px 4px 4px;
}
@media (min-width:769px){
  .qual-ml-notice{flex:1 1 auto;text-align:right;padding:0}
}

/* Horizontal scroll regions (board + qual tables) */
.board-scroll-outer,
.qual-scroll-outer,
.lcv-scroll-outer{
  overflow-x:auto;
  overflow-y:visible;
  -webkit-overflow-scrolling:touch;
  overscroll-behavior-x:contain;
  padding-bottom:8px;
  margin:0;
  max-width:100%;
}
.qual-scroll-outer{margin:0 0 8px}
.lcv-scroll-outer{padding:0 0 8px}
@media (min-width:769px){
  .qual-scroll-outer .div-header.grid-qual,
  .qual-scroll-outer .team-row.grid-qual{min-width:0}
}

/* TABLET */
@media (max-width:991px){
  .nba-container{max-width:100%!important;padding:0}
  .header-inner{padding:0 12px;padding-left:max(12px,env(safe-area-inset-left,0));padding-right:max(12px,env(safe-area-inset-right,0))}
  .nav-links{gap:2px;overflow-x:auto;-webkit-overflow-scrolling:touch;max-width:42vw}
  .nav-links a{padding:6px 8px;font-size:11px;white-space:nowrap}
  .page-nav{padding:0 10px}
  .page-tab{padding:10px 12px;font-size:12px;min-height:var(--touch-min,44px);display:inline-flex;align-items:center}
  .matchup-page-layout{flex-direction:column;padding:12px}
  .matchup-sdxperts-rail{flex:none;width:100%;max-width:100%;min-width:0;position:static;max-height:none;order:-1;margin-bottom:12px}
  .matchup-cards-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
  .matchup-cards-grid--n1,.matchup-cards-grid--n2{grid-template-columns:1fr;max-width:100%}
  .mc-header-team{font-size:11px}
  .mc-header-center{font-size:10px}
  .matchup-card .mc-row{font-size:11px;padding:5px 8px}
  .mc-sidecar{width:132px}
  .mc-mrt-circle{width:52px;height:52px}
  .qual-card{width:calc(50% - 8px);min-width:200px}
  .lcv-wrapper{padding:12px}
}

/* MOBILE */
@media (max-width:768px){
  body{font-size:13px}
  .nba-container{padding:0;padding-top:8px}

  .matrix-global-header{padding-top:0;margin-top:0}
  .matrix-header-row{
    grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);
    grid-template-rows:auto auto;
    gap:6px 8px;
    padding:10px 10px 8px;
    margin:0 max(8px,env(safe-area-inset-right,8px)) 0 max(8px,env(safe-area-inset-left,8px));
    min-height:0;
    align-items:center;
  }
  .mgh-left{grid-column:1;grid-row:1;min-width:0}
  .mgh-center{display:contents}
  .mgh-logo{grid-column:2;grid-row:1;justify-self:center;width:40px;height:40px}
  .mgh-center-meta{
    grid-column:1 / -1;
    grid-row:2;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:2px;
    padding-top:2px;
    width:100%;
  }
  .mgh-right{grid-column:3;grid-row:1;min-width:0;align-items:flex-end}
  .mgh-date{font-size:18px}
  .mgh-yday-link{font-size:10px}
  .mgh-today-live{font-size:9px}
  .mgh-brand{font-size:13px;line-height:1.15}
  .mgh-sub{font-size:8px;letter-spacing:1.4px;color:#aaa}
  .mgh-wl{align-items:flex-end;gap:6px;max-width:100%}
  .mgh-wl-label{font-size:var(--matrix-wl-label-font);letter-spacing:.6px}
  .mgh-wl-ytd{font-size:var(--matrix-wl-meta-font)}
  .mgh-wl-squares{gap:8px}
  .mgh-wl-squares .wl-sq{
    min-width:52px;
    min-height:48px;
    padding:7px 10px;
    font-size:var(--matrix-wl-stat-font);
  }
  .matrix-header-flank{
    margin:0 max(8px,env(safe-area-inset-right,8px)) 12px max(8px,env(safe-area-inset-left,8px));
    padding:8px 10px 10px;
    flex-direction:column;
    align-items:stretch;
    gap:10px;
  }
  .mgh-page-tabs{
    width:100%;
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
    flex-wrap:nowrap;
    scrollbar-width:none;
    gap:0;
    border-bottom:1px solid var(--border);
    padding-bottom:2px;
  }
  .mgh-page-tabs::-webkit-scrollbar{display:none}
  .mgh-page-tab{flex:1 0 auto;padding:10px 12px;font-size:11px}
  .mgh-tools{width:100%;margin-left:0;justify-content:flex-start;gap:8px}
  .view-toggle{flex:1;min-width:0}
  .view-btn{font-size:9px;padding:7px 8px}
  .foe-hover-toggle{font-size:9px!important}
  .mgh-admin-toggle{font-size:9px;padding:6px 8px;white-space:nowrap}

  .header-inner{height:auto;min-height:48px;padding:8px max(12px,env(safe-area-inset-right,12px)) 8px max(12px,env(safe-area-inset-left,12px));flex-wrap:wrap;gap:8px}
  .logo-zone{flex:1;min-width:0}
  .site-name{font-size:15px}
  .nav-links{display:none}
  .header-right{width:100%;justify-content:flex-end;gap:8px}
  .dropdown-btn{font-size:11px;padding:8px 12px;min-height:var(--touch-min,44px)}

  .hero-banner{flex-direction:column;align-items:stretch}
  .hero-left,.hero-right{min-width:unset;width:100%;padding:12px 16px;align-items:center;text-align:center}
  .hero-left.hero-day-active,.hero-right.hero-day-active{box-shadow:inset 0 0 0 2px var(--gold)}
  .hero-right{align-items:center}
  .hero-date{font-size:22px}
  .hero-center{padding:10px 16px 14px}

  .site-header-admin{
    padding:8px max(12px,env(safe-area-inset-right,12px)) 8px max(12px,env(safe-area-inset-left,12px));
    flex-direction:column;
    align-items:stretch;
    gap:8px;
  }
  .site-header-admin .day-switch-bar{width:100%;gap:6px;flex-wrap:wrap}
  .day-switch-btn{flex:1;min-width:calc(50% - 6px);text-align:center;padding:10px 8px;font-size:11px;min-height:var(--touch-min,44px);display:inline-flex;align-items:center;justify-content:center}
  .site-header-admin .foe-hover-toggle{margin-left:0;width:100%;justify-content:center;padding:4px 0}

  .site-header-admin .wl-admin-bar{
    flex-direction:column;
    align-items:stretch;
    gap:10px;
    width:100%;
  }
  .wl-admin-stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:8px;
    width:100%;
  }
  .wl-admin-pnl{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:8px;
    width:100%;
  }
  .wl-admin-links{
    margin-left:0;
    width:100%;
    justify-content:center;
    padding-top:8px;
    border-top:1px solid #333;
    gap:8px;
  }
  .wl-section{
    flex-direction:column;
    align-items:center;
    justify-content:flex-start;
    gap:6px;
    min-width:0;
    text-align:center;
  }
  .wl-section-label{min-width:0;width:100%;font-size:9px;line-height:1.2}
  .wl-pair{width:100%;justify-content:center;gap:4px}
  .wl-pair .wl-cell{flex:1;min-width:0;max-width:none}
  .wl-cell{min-height:40px;font-size:12px;padding:8px 4px}
  .wl-pair .wl-cell[id^=pnl]{font-size:10px;padding:8px 6px;word-break:break-word;line-height:1.25}

  .page-nav{flex-wrap:wrap;padding:0;z-index:100}
  .page-tabs{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;display:flex;flex-wrap:nowrap;border-bottom:1px solid var(--border);scrollbar-width:none}
  .page-tabs::-webkit-scrollbar{display:none}
  .page-tab{flex:1 0 auto;min-width:max-content;padding:12px 16px;font-size:12px;min-height:var(--touch-min,44px);display:inline-flex;align-items:center;justify-content:center}
  .nav-spacer{display:none}
  .page-nav-tools{width:100%;justify-content:center;padding:8px 12px 10px;border-top:1px solid var(--border);background:#faf7f3}
  .view-toggle{width:100%;justify-content:center}
  .view-btn{flex:1;text-align:center;padding:8px 10px}

  #subNavBar{position:sticky;top:var(--sticky-stack,148px);z-index:95}
  .sub-nav{padding:8px 12px;overflow-x:auto;-webkit-overflow-scrolling:touch}
  .sub-nav-pills{display:flex;flex-wrap:nowrap;gap:6px;min-width:min-content}
  .sub-pill{white-space:nowrap;flex-shrink:0}
  .mlb2mins-sticky-sub{top:var(--matrix-header-stack-h,116px);padding:8px 12px}
  /* Mobile: Yesterday Winners — 3-column capper grid */
  .matchup-sdxperts-rail{overflow:visible}
  .matchup-sdxperts-rail .single-sidebar{padding:14px 10px 12px}
  .matchup-sdxperts-rail .single-sidebar h4.title{font-size:15px;margin:0 0 10px;padding-left:14px}
  .matchup-sdxperts-rail #matchupSdxpertsCappers{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:8px;
    align-items:start;
    width:100%;
  }
  .matchup-sdxperts-rail .authority .all-members .single-authority-member{
    width:100%;
    min-width:0;
    margin-top:0!important;
  }
  .matchup-sdxperts-rail .authority .all-members .single-authority-member .part-pic img{
    max-width:100%;
    width:100%;
    height:auto;
  }
  .matchup-sdxperts-rail .authority .all-members .single-authority-member .part-info{
    padding:8px 2px 6px;
    margin-top:6px;
    max-width:100%;
    box-sizing:border-box;
  }
  .matchup-sdxperts-rail .authority .all-members .single-authority-member .part-info span.member-name{
    display:block;
    font-size:11px;
    line-height:1.2;
    word-break:break-word;
  }
  .matchup-sdxperts-rail .bettor-ranking .all-members .single-authority-member .part-info span.member-designation{
    font-size:9px;
    line-height:1.2;
    word-break:break-word;
  }
  .matchup-sdxperts-rail .bettor-ranking .all-members .single-authority-member .part-info span.member-designation span.winning-number{
    word-break:break-word;
    line-height:1.2;
  }
  .tvf-wrapper{overflow-x:auto;-webkit-overflow-scrolling:touch}

  .board-scroll-hint,.lcv-scroll-hint{display:block}
  .div-header.grid-main,.team-row.grid-main{font-size:12px}
  .div-header.grid-main{padding:6px 10px}
  .team-row.grid-main{padding:8px 10px}
  .div-header.grid-main,.team-row.grid-main{grid-template-columns:52px 52px 58px 58px minmax(72px,1fr) 88px 92px 48px 48px}
  #divisionBoard{min-width:640px}
  .team-logo-cell{min-width:48px}
  .team-logo-cell .team-name.team-name-custom-font-size{font-size:9px;max-width:50px}
  .team-logo{width:30px;height:30px;font-size:12px}
  .team-cell{font-size:11px}
  .game-desc{font-size:11px}
  .mrt-core{font-size:10px}
  .conv-ring{width:44px;height:44px;min-width:44px;min-height:44px;font-size:13px}
  .mlb-result-icon{width:30px;height:30px}

  .team-row.grid-main .team-logo-cell,
  .team-row.grid-qual .team-logo-cell{
    position:sticky;left:0;z-index:3;background:var(--surface);box-shadow:4px 0 8px -4px rgba(0,0,0,.08);
  }
  .team-row.grid-qual:hover .team-logo-cell{background:inherit}
  .div-header.grid-main > .div-header-lead{
    position:sticky;left:0;z-index:4;background:var(--brown);box-shadow:4px 0 8px -4px rgba(0,0,0,.12);
    align-self:center;
    justify-self:center;
  }
  .div-block.collapsed .div-header.grid-main{grid-template-columns:36px 1fr;min-height:40px;padding:8px 10px}

  .qual-scroll-outer .div-header.grid-qual,
  .qual-scroll-outer .team-row.grid-qual{min-width:852px}
  .div-header.grid-qual,
  .team-row.grid-qual{
    grid-template-columns:60px 54px 64px 68px 60px minmax(88px,1fr) 88px 96px 48px 48px;
    column-gap:10px;
    padding-left:12px;
    padding-right:12px;
  }
  .qual-good-col{max-width:none;font-size:11px;padding:0 2px}
  .qual-group-head{flex-wrap:wrap;gap:8px;padding:10px 12px}
  .qgh-core-streaks .qs-btn,.wd-head--qual .qs-btn{min-height:36px;padding:6px 10px;font-size:10px}
  .wd-head{flex-wrap:wrap}
  .wd-title{font-size:15px;line-height:1.2}
  .wd-head--qual{margin:0 auto 10px;max-width:calc(100% - 16px);padding:8px 10px;gap:6px}
  .wd-head-center .wd-title{font-size:14px}
  .qual-section .qual-scroll-outer{margin-left:0;margin-right:0}
  .qual-section--pure .pure-dove-note{margin:0 auto 8px}

  .lcv-wrapper,.col-grid-outer,.tvf-wrapper,.matchup-section,.qual-section{padding:12px max(12px,env(safe-area-inset-right,12px)) 12px max(12px,env(safe-area-inset-left,12px))}
  .lcv-scroll-outer .lcv-table{min-width:560px;font-size:11px;display:block}
  .matchup-cards-grid,.matchup-cards-grid--n2,.matchup-cards-grid--n3{grid-template-columns:1fr!important;gap:12px}
  .matchup-grid{gap:12px}
  .matchup-card{width:100%;max-width:100%;min-width:unset}
  .matchup-section-head{font-size:15px;flex-wrap:wrap;line-height:1.25}
  .mc-row{grid-template-columns:minmax(0,1fr) minmax(80px,auto) minmax(0,1fr);padding:8px 10px;font-size:11px}
  .mc-conv .conv-ring{width:38px;height:38px;min-width:38px;min-height:38px;font-size:15px}
  .mc-cat-game-txt{font-size:9px}
  .mc-conv-row{grid-template-columns:minmax(0,1fr) 64px minmax(0,1fr)}
  .mc-header-shell{padding-left:36px;padding-right:36px}
  .mc-header-team span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:42vw}
  .qual-cards{gap:10px}
  .qual-card{width:100%;max-width:100%;min-width:unset}
  .qc-streak-sidecar{position:static;right:auto;width:100%;margin-top:8px;display:none}
  .qc-streak-sidecar.open{display:block}
  .sidecar-tri{display:none}
  .mc-sidecar-tri{width:28px;height:32px;font-size:12px}
  .mc-sidecar{position:static;width:100%;margin-top:6px;border-radius:6px;border-top:1px solid #444}
  .mc-sidecar--left,.mc-sidecar--right{margin-bottom:4px}
  .mc-header-shell{padding-bottom:8px}
  .mc-header{flex-wrap:wrap;justify-content:center}
  .mc-header-team{flex:1 1 40%;justify-content:center}

  .dwb-section{margin:12px;padding:12px}
  .dwb-card{min-width:unset;flex:1 1 100%}
  .admin-panel{margin:8px 12px;padding:12px}
  .admin-grid{display:flex;flex-direction:column;gap:10px}
  .admin-grid-stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:8px;
    width:100%;
  }
  .grading-panel-grid{
    display:grid !important;
    grid-template-columns:repeat(2,minmax(0,1fr)) !important;
    gap:10px;
    max-width:100%;
  }
  .grading-panel-grid .admin-cell{padding:12px 10px}
  .grading-panel-grid .ac-money{font-size:var(--matrix-wl-money-font)}
  .grading-panel-grid .ac-pnl-line{font-size:var(--matrix-wl-meta-font)}
  .admin-grid-pnl{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:8px;
    width:100%;
  }
  .admin-cell{padding:8px 6px}
  .ac-label{font-size:var(--matrix-wl-label-font);margin-bottom:4px}
  .ac-vals{gap:6px;width:100%}
  .ac-w,.ac-l{
    min-height:var(--matrix-wl-stat-min-h);
    min-width:var(--matrix-wl-stat-min-w);
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:6px 10px;
    font-size:var(--matrix-wl-stat-font);
  }
  .admin-cell .wl-cell{
    display:block;
    width:100%;
    min-width:0;
    font-size:10px;
    padding:8px 6px;
    line-height:1.25;
    word-break:break-word;
    text-align:center;
  }

  .hover-tooltip{
    left:max(8px,env(safe-area-inset-left,8px));
    right:max(8px,env(safe-area-inset-right,8px));
    min-width:unset;
    max-width:min(320px,calc(100vw - 24px));
    top:auto;
    bottom:calc(100% + 6px);
  }
  .team-row.tooltip-open .hover-tooltip{display:block}
}

/* PHONE LANDSCAPE + short viewports (iPhone sideways, etc.) */
@media (max-width:896px) and (orientation:landscape){
  .hero-banner{flex-direction:row;flex-wrap:nowrap}
  .hero-left,.hero-right{flex:1;min-width:120px;padding:10px 14px}
  .hero-center{flex:1.2;padding:8px}
  .hero-date{font-size:18px}
  .site-header-admin{padding:6px 12px}
  .site-header-admin .wl-admin-bar{gap:6px}
  .wl-admin-stats,.wl-admin-pnl{gap:6px}
  .page-nav-tools{padding:6px 12px}
  .grading-panel-grid{
    grid-template-columns:repeat(4,minmax(0,1fr)) !important;
    gap:8px;
  }
  .grading-panel-grid .ac-vals .ac-w,
  .grading-panel-grid .ac-vals .ac-l{
    min-width:2.5em;
    padding:6px 8px;
    font-size:18px;
  }
  .grading-panel-grid .ac-money{font-size:16px}
}

/* SMALL PHONES (iPhone SE, 320px) */

@media (max-width:480px){
  .header-right .dropdown-btn:nth-child(2){display:none}
  .hero-brand{font-size:13px}
  .day-switch-btn{min-width:100%;flex:1 1 100%}
  .page-nav-tools .view-btn{font-size:10px;padding:8px 6px}
  .matrix-header-row{padding:8px 8px 6px;gap:4px 6px}
  .mgh-date{font-size:16px}
  .mgh-logo{width:36px;height:36px}
  .mgh-brand{font-size:12px}
  .mgh-wl-label-full{display:none}
  .mgh-wl-label-short{display:inline}
  .mgh-wl-squares .wl-sq{
    min-width:48px;
    min-height:46px;
    padding:6px 9px;
    font-size:20px;
  }
  .grading-board{margin:8px 10px 10px;padding:10px 8px}
  .grading-board-title{font-size:16px}
  .grading-board-tabs button{font-size:11px;padding:8px 12px;min-height:40px}
  .grading-panel-grid{gap:8px}
  .grading-panel-grid .admin-cell{padding:10px 8px}
  .grading-panel-grid .ac-label{font-size:11px}
  .grading-panel-grid .ac-vals .ac-w,
  .grading-panel-grid .ac-vals .ac-l{
    min-width:2.5em;
    min-height:46px;
    padding:6px 10px;
    font-size:20px;
  }
  .grading-panel-grid .ac-money{font-size:17px}
  .grading-panel-grid .ac-pnl-line{font-size:12px}
  .mgh-tools{flex-wrap:wrap}
  .view-toggle{width:100%}
  .foe-hover-toggle{flex:1;min-width:max-content}
  .div-header .col-label{font-size:8px;letter-spacing:0}
  .div-name{font-size:12px}
  .matchup-section-head{font-size:14px}
  .wd-title{font-size:16px}
  #divisionBoard{min-width:600px}
  .qual-scroll-outer .div-header.grid-qual,
  .qual-scroll-outer .team-row.grid-qual{min-width:948px}
  .wl-pair .wl-cell[id^=pnl]{font-size:10px}
  .ylink{font-size:10px;display:inline-block;padding:6px 0;min-height:var(--touch-min,44px);line-height:32px}
}

/* Large phones / small tablets portrait */
@media (min-width:481px) and (max-width:768px){
  .matchup-cards-grid{grid-template-columns:1fr}
}

/* Touch devices: tap row for tooltip instead of hover */
@media (hover:none) and (pointer:coarse){
  .team-row:hover .hover-tooltip{display:none}
  .team-row.tooltip-open .hover-tooltip{display:block}
  .team-row.tooltip-open{z-index:25}
}
</style>
</head>
<body>
<div class="nba-container">

<!-- MATRIX GLOBAL HEADER — v2.0 CH-1 -->
<header class="matrix-global-header" id="matrixGlobalHeader">
  <div class="matrix-header-row">
    <div class="mgh-left">
      <a href="{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? ($mlb2minsTestData['routes']['yesterday'] ?? '#') : ($mlb2minsTestData['routes']['today'] ?? '#') }}" class="mgh-yday-link" id="ydayToggleLink" onclick="toggleDayView(event)">
        {{ ($mlb2minsTestData['isViewingToday'] ?? true) ? "Y'Day" : 'Back to Today' }}
      </a>
      <div class="mgh-date" id="heroYday">{{ $mlb2minsTestData['dateLabel'] ?? $mlb2minsTestData['todayDateLabel'] ?? '' }}</div>
      @if($mlb2minsTestData['isViewingToday'] ?? true)
        <span class="mgh-today-live" id="heroDateDisplay">Today Live</span>
      @endif
    </div>
    <div class="mgh-center">
      <img src="{{ asset('img/helmets/sportsdata.png') }}" alt="SportsData Odds" class="mgh-logo">
      <div class="mgh-center-meta">
        <div class="mgh-brand">Sports<span>Data</span> Odds</div>
        <div class="mgh-sub">MLB 2026 MATRIX</div>
      </div>
    </div>
    <div class="mgh-right">
      <div class="mgh-wl">
        <div class="mgh-wl-label"><span class="mgh-wl-label-full">Wins &middot; Loss</span><span class="mgh-wl-label-short">W &middot; L</span></div>
        <div class="mgh-wl-squares">
          <div class="wl-sq win-sq" id="globalWin">{{ (int) ($mlb2minsTestData['scoreboard']?->season_w ?? 0) }}</div>
          <div class="wl-sq loss-sq" id="globalLoss">{{ (int) ($mlb2minsTestData['scoreboard']?->season_l ?? 0) }}</div>
        </div>
        <div class="mgh-wl-ytd">YTD 2026</div>
      </div>
    </div>
  </div>
  <div class="matrix-header-flank">
    <div class="mgh-page-tabs" role="tablist" aria-label="Matrix pages">
      <div class="mgh-page-tab active" role="tab" onclick="switchPage('mainboard',this)">Main Board</div>
      <div class="mgh-page-tab" role="tab" onclick="switchPage('matchup',this)">Matchup</div>
      <div class="mgh-page-tab" role="tab" onclick="switchPage('qualifications',this)">$Moves</div>
    </div>
    <div class="mgh-tools">
      <button type="button" class="hover-mode-btn" id="foeHoverWrap" style="display:none" title="Hover ON: team/foe cards + collapse triangles. Hover OFF: division standings on header bar." aria-pressed="false">
        Hover <span class="foe-hover-toggle-state" id="foeHoverState">OFF</span>
      </button>
      <button type="button" class="mgh-admin-toggle hidden" id="matrixAdminToggle" onclick="toggleMatrixAdmin()" hidden>Admin W-L</button>
    </div>
  </div>
  <div class="matrix-admin-drawer hidden" id="matrixAdminDrawer" aria-hidden="true" hidden>
    <div class="wl-admin-bar" id="wlAdminBar">
      <div class="wl-section">
        <span class="wl-section-label" data-wl-period="daily">{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? 'Today' : 'Daily' }}</span>
        <div class="wl-pair">
          <div class="wl-cell w" id="dailyW">{{ (int) ($mlb2minsTestData['pnl']['daily']['w'] ?? 0) }}</div>
          <div class="wl-cell l" id="dailyL">{{ (int) ($mlb2minsTestData['pnl']['daily']['l'] ?? 0) }}</div>
        </div>
      </div>
      <div class="wl-section">
        <span class="wl-section-label">Weekly</span>
        <div class="wl-pair">
          <div class="wl-cell w" id="weeklyW">{{ (int) ($mlb2minsTestData['pnl']['weekly']['w'] ?? 0) }}</div>
          <div class="wl-cell l" id="weeklyL">{{ (int) ($mlb2minsTestData['pnl']['weekly']['l'] ?? 0) }}</div>
        </div>
      </div>
      <div class="wl-section">
        <span class="wl-section-label">YTD</span>
        <div class="wl-pair">
          <div class="wl-cell w" id="ytdW">{{ (int) ($mlb2minsTestData['scoreboard']?->season_w ?? 0) }}</div>
          <div class="wl-cell l" id="ytdL">{{ (int) ($mlb2minsTestData['scoreboard']?->season_l ?? 0) }}</div>
        </div>
      </div>
      @php
        $pnlDollars = (int) ($mlb2minsTestData['pnl']['seasonDollars'] ?? 0);
        $pnlPrefix = $pnlDollars >= 0 ? '+' : '';
      @endphp
      <div class="wl-section">
        <span class="wl-section-label" style="color:var(--gold)">P&amp;L</span>
        <div class="wl-pair">
          <div class="wl-cell" id="pnlDisplay" style="color:var(--gold);border-color:var(--gold)">{{ $pnlPrefix }}${{ number_format(abs($pnlDollars)) }}</div>
        </div>
      </div>
      <div class="wl-admin-links">
        <a href="{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? ($mlb2minsTestData['routes']['mlb2026Yesterday'] ?? '#') : ($mlb2minsTestData['routes']['mlb2026Today'] ?? '#') }}" class="ylink" style="color:var(--gold);font-size:11px">MLB 2026 Board</a>
        <a href="{{ url('/mlb2026/admin') }}" class="ylink" style="color:#aaa;font-size:11px">Full Admin</a>
      </div>
    </div>
    <span id="pnlDisplayLt21" class="hidden" aria-hidden="true"></span>
    <span id="aq-pnl-all" class="hidden" aria-hidden="true"></span>
  </div>
</header>

<!-- =============================== MAIN BOARD PAGE =============================== -->
<div class="page-content active" id="page-mainboard">

  <!-- DIVISION VIEW -->
  <div id="view-div-main">
    <p class="board-scroll-hint" aria-hidden="true">Swipe left/right for full board &rarr;</p>
    <div class="board-scroll-outer">
      <div id="divisionBoard"></div>
    </div>
  </div>

  <!-- COLUMN LEAGUE VIEW -->
  <div id="view-col-league" class="hidden">
    <div class="league-view-toolbar">
      <div class="league-filter-tabs" id="leagueFilterTabs">
        <button type="button" class="active" onclick="setLeagueFilter('AL',this)">AL</button>
        <button type="button" onclick="setLeagueFilter('NL',this)">NL</button>
        <button type="button" onclick="setLeagueFilter('all',this)">ALL</button>
      </div>
    </div>
    <div class="lcv-wrapper">
      <div class="lcv-scroll-outer board-scroll-hint-wrap">
        <p class="board-scroll-hint lcv-scroll-hint" aria-hidden="true">Swipe for full league table &rarr;</p>
        <table class="lcv-table" id="leagueColTable"></table>
      </div>
    </div>
  </div>

</div>

<!-- =============================== MATCHUP PAGE =============================== -->
<div class="page-content hidden" id="page-matchup">
  <div class="sub-nav mlb2mins-sticky-sub hidden" id="matchupSubNav" aria-hidden="true">
    <button class="sub-pill active" id="matchup-core-btn" onclick="setMatchupView('core')">Core Values</button>
    <button class="sub-pill" id="matchup-streaks-btn" onclick="setMatchupView('streaks')">MRT Streaks</button>
  </div>
  <div class="matchup-page-layout">
    <div id="matchupContent" class="matchup-page-main"></div>
    <aside class="matchup-sdxperts-rail" aria-label="Yesterday Winners">
      <div class="single-sidebar">
        <h4 class="title">Yesterday Winners</h4>
        <div class="authority bettor-ranking" style="display:block;padding:0!important;margin-top:0">
          <div class="container ran-cont">
            <div class="tab-content" id="rank-tabContent-matchup">
              <div class="tab-pane fade show active" id="rank-all-matchup" role="tabpanel">
                <div class="all-members">
                  <div id="matchupSdxpertsCappers" class="row g-lg-0 g-5" style="justify-content:center;margin-top:0">
                    <p class="sdx-empty">Loading capper results…</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </aside>
  </div>
</div>

<!-- =============================== QUALIFICATIONS PAGE =============================== -->
<div class="page-content hidden" id="page-qualifications">
  <div class="sub-nav mlb2mins-sticky-sub money-moves-sub">
    <button type="button" class="qual-grading-toggle" id="qualGradingAdminToggle" onclick="toggleQualGradingAdmin()">
      Grading Admin <span class="qual-grading-toggle-state" id="qualGradingAdminState">Open</span>
    </button>
    <span class="qual-ml-notice">Teams with ML -225 or greater are auto-disqualified</span>
    <div class="money-moves-sub-end">
      <button
        type="button"
        class="btn-2nd-half-reverse"
        id="btn2ndHalfReverse"
        onclick="toggleMoneyMovesReverse()"
        aria-pressed="false"
      >2nd Half Reverse</button>
    </div>
  </div>
  <div class="grading-board hidden" id="qualGradingBoard">
    <div class="grading-board-head">
      <span class="grading-board-title">Grading Metrics</span>
      <div class="grading-board-tabs" id="qualGradingTabs">
        <button type="button" class="active" data-grading-tab="today" onclick="setQualGradingTab('today',this)">Today</button>
        <button type="button" data-grading-tab="yday" onclick="setQualGradingTab('yday',this)">Y&rsquo;Day</button>
      </div>
    </div>
    <div class="grading-panel" id="qualGradingPanelToday" data-grading-panel="today">
      <div class="grading-panel-grid"></div>
    </div>
    <div class="grading-panel hidden" id="qualGradingPanelYday" data-grading-panel="yday">
      <div class="grading-panel-grid"></div>
    </div>
  </div>
  <div id="qualContent"></div>
</div>

<script>
window.__MLB2MINS_TEST__ = @json($mlb2minsTestData ?? ['games' => []]);
</script>
<script src="/js/modules/mlb2mins-test-board.js?v=70"></script>
</div>
</body>
</html>

@endsection

