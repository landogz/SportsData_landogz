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
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --brown:#7B4A2D;--brown-dark:#5C3420;--brown-light:#A06040;
  --green:#2E7D32;--green-light:#4CAF50;--green-pale:#E8F5E9;
  --red:#C62828;--red-light:#EF5350;--red-pale:#FFEBEE;
  --orange:#E65100;--orange-light:#FF8A65;--orange-pale:#FFF3E0;
  --gold:#F9A825;--gold-pale:#FFFDE7;
  --brown-ink:#3E2010;--neutral:#888;
  --bg:#F5F2EE;--surface:#FFFFFF;--border:#D6CCBF;
  --text:#1A1208;--text2:#5C4A30;--text3:#8A7560;
  font-family:'Barlow',sans-serif;
}
body{background:var(--bg);color:var(--text);min-height:100vh;font-size:14px}
.nba-container{max-width:1460px!important;margin:0 auto}

/* HEADER */
.site-header{background:#0D0D0D;padding:0;padding-top:env(safe-area-inset-top,0);position:sticky;top:0;z-index:200;border-bottom:3px solid var(--brown)}
.header-inner{display:flex;align-items:center;justify-content:space-between;padding:0 20px;height:52px}
.logo-zone{display:flex;align-items:center;gap:10px}
.logo-badge{width:40px;height:40px;background:linear-gradient(135deg,#1565C0,#0D47A1);border-radius:50%;display:flex;align-items:center;justify-content:center;position:relative;border:2px solid #fff}
.logo-badge svg{width:28px;height:28px}
.site-name{color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:700;letter-spacing:.5px;line-height:1}
.site-sub{color:#aaa;font-size:10px;letter-spacing:2px;text-transform:uppercase}
.nav-links{display:flex;gap:4px}
.nav-links a{color:#ccc;font-size:12px;font-weight:500;text-decoration:none;padding:6px 10px;border-radius:4px;transition:.15s;letter-spacing:.3px}
.nav-links a:hover{color:#fff;background:rgba(255,255,255,.08)}
.header-right{display:flex;align-items:center;gap:12px}
.dropdown-btn{background:#1a1a1a;border:1px solid #333;color:#fff;padding:5px 12px;border-radius:4px;font-size:12px;cursor:pointer;display:flex;align-items:center;gap:6px}
.dropdown-btn .arrow{font-size:8px;color:#F57C00}

/* HERO BANNER */
.hero-banner{background:#0D0D0D;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100%25' height='100%25'%3E%3Crect fill='%23111' width='100%25' height='100%25'/%3E%3Crect fill='%232a1200' y='70%25' width='100%25' height='30%25'/%3E%3C/svg%3E");padding:0;display:flex;align-items:stretch;position:relative;overflow:hidden;border-bottom:4px solid var(--brown)}
.hero-left{padding:16px 24px;display:flex;flex-direction:column;justify-content:center;min-width:160px}
.hero-yday{color:#aaa;font-size:11px;letter-spacing:2px;text-transform:uppercase}
.hero-date{color:#fff;font-size:26px;font-family:'Barlow Condensed',sans-serif;font-weight:700}
.hero-center{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding:12px}
.hero-logo-big{display:flex;flex-direction:column;align-items:center}
.baseball-icon{width:54px;height:54px;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;border:3px solid var(--brown);position:relative}
.baseball-stitches{position:absolute;width:100%;height:100%;top:0;left:0}
.hero-brand{color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:15px;font-weight:700;letter-spacing:1px;margin-top:4px}
.hero-brand span{color:var(--gold)}
.hero-sub{color:#aaa;font-size:10px;letter-spacing:2px}
.hero-right{padding:16px 24px;display:flex;flex-direction:column;align-items:flex-end;justify-content:center;min-width:180px}
.win-loss-box{display:flex;flex-direction:column;align-items:center;gap:6px}
.win-loss-label{color:#aaa;font-size:11px;letter-spacing:1px;text-transform:uppercase}
.win-loss-squares{display:flex;gap:6px}
.wl-sq{width:44px;height:44px;border:2px solid #555;border-radius:4px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;font-family:'Barlow Condensed',sans-serif;font-weight:700;cursor:pointer;transition:.15s}
.wl-sq:hover{border-color:var(--gold)}
.win-sq{background:#1B5E20}
.loss-sq{background:#7f0000}
.win-loss-ytd{color:#888;font-size:10px;letter-spacing:1px;text-align:center}

/* NAV BAR */
.page-nav{background:var(--surface);border-bottom:2px solid var(--border);padding:0 20px;display:flex;align-items:center;gap:0;position:sticky;top:52px;z-index:100}
.page-tabs{display:flex;gap:0}
.page-tab{padding:10px 18px;font-size:13px;font-weight:500;cursor:pointer;color:var(--text2);border-bottom:3px solid transparent;transition:.15s;letter-spacing:.2px;white-space:nowrap}
.page-tab.active{color:var(--brown);border-bottom-color:var(--brown);font-weight:600}
.page-tab:hover:not(.active){color:var(--text);background:#f8f4f0}
.nav-spacer{flex:1}
.view-toggle{display:flex;background:#1a1a1a;border-radius:20px;padding:2px;gap:0}
.view-btn{padding:5px 14px;border-radius:18px;border:none;cursor:pointer;font-size:11px;font-weight:600;letter-spacing:.3px;transition:.2s;background:transparent;color:#aaa}
.view-btn.active{background:var(--brown);color:#fff}

/* SUB NAV */
.sub-nav{padding:8px 20px;display:flex;align-items:center;gap:12px;background:#faf7f3;border-bottom:1px solid var(--border)}
.sub-nav-pills{display:flex;gap:6px}
.sub-pill{padding:4px 14px;border-radius:12px;font-size:11px;font-weight:600;cursor:pointer;border:1.5px solid var(--border);background:transparent;color:var(--text2);transition:.15s;letter-spacing:.3px}
.sub-pill.active{background:var(--brown);border-color:var(--brown);color:#fff}
.sub-pill:hover:not(.active){border-color:var(--brown);color:var(--brown)}
.sub-sep{color:var(--border);font-size:16px}

/* WIN-LOSS ROW */
.wl-admin-bar{background:#1a1a1a;padding:8px 20px;display:flex;align-items:center;gap:20px;flex-wrap:wrap}
.wl-section{display:flex;align-items:center;gap:8px}
.wl-section-label{color:#888;font-size:10px;letter-spacing:1px;text-transform:uppercase;min-width:40px}
.wl-pair{display:flex;gap:3px}
.wl-cell{background:#0a0a0a;border:1px solid #333;color:#fff;font-size:13px;font-weight:700;font-family:'Barlow Condensed',sans-serif;padding:3px 8px;min-width:32px;text-align:center;border-radius:2px}
.wl-cell.w{border-color:#2E7D32;color:#81C784}
.wl-cell.l{border-color:#7f0000;color:#EF9A9A}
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
.hero-today-badge{display:inline-block;background:var(--green);color:#fff;font-size:10px;font-weight:700;letter-spacing:.8px;padding:3px 8px;border-radius:10px;margin-bottom:4px}
#viewDateStatus.view-date-live{color:var(--green);font-weight:600}

/* CONTENT */
.page-content{display:none;padding:0}
.page-content.active{display:block}

/* DIVISION HEADER */
.div-header{background:var(--brown);color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:.5px;display:grid;align-items:center;padding:8px 20px;margin-bottom:0}
.div-header.grid-main{grid-template-columns:62px 60px 70px 70px 1fr 110px 120px 60px 60px}
.div-header.grid-col{grid-template-columns:160px 1fr 80px 80px 80px 80px}
.div-name{text-align:center;font-size:16px}
.col-label{text-align:center;color:rgba(255,255,255,.85);font-size:12px}
.div-block{margin-bottom:20px}

/* TEAM ROW */
.team-row{display:grid;align-items:center;padding:10px 20px;border-bottom:1px solid #eee;background:var(--surface);transition:.15s;cursor:pointer;position:relative}
.team-row.grid-main{grid-template-columns:62px 60px 70px 70px 1fr 110px 120px 60px 60px}
.team-row:hover{background:#faf7f3}
.team-logo-cell{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;min-width:58px;padding:2px 0}
.team-logo-cell .team-name.team-name-custom-font-size{font-family:'Barlow Condensed',sans-serif;font-size:11px;font-weight:600;color:var(--text);line-height:1.15;text-align:center;max-width:58px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:block}
.team-logo{width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:14px;color:#fff;flex-shrink:0}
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

/* COLOR CODES */
.row-green{background:var(--green-pale)!important;border-left:4px solid var(--green)}
.row-red{background:var(--red-pale)!important;border-left:4px solid var(--red)}
.row-orange{background:var(--orange-pale)!important;border-left:4px solid var(--orange)}

/* HOVER TOOLTIP */
.hover-tooltip{display:none;position:absolute;background:#fff;border:1.5px solid var(--border);border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,.15);padding:12px;z-index:300;min-width:220px;left:50px;top:calc(100% + 4px);font-size:12px;pointer-events:none}
.team-row:hover .hover-tooltip{display:block}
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

/* MATCHUP CARDS */
.matchup-section{padding:20px}
.matchup-section-head{font-family:'Barlow Condensed',sans-serif;font-size:17px;font-weight:700;color:var(--text);margin-bottom:14px;display:flex;align-items:center;gap:8px}
.matchup-grid{display:flex;flex-wrap:wrap;gap:16px}
.matchup-card{background:var(--surface);border:1.5px solid var(--border);border-radius:10px;width:260px;overflow:hidden;flex-shrink:0}
.mc-header{padding:10px 12px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border)}
.mc-teams{display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600}
.mc-logo{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:9px;color:#fff;font-weight:700}
.mc-at{color:var(--text3);font-size:10px}
.mc-line{font-size:11px;font-weight:700;color:var(--text2)}
.mc-body{padding:0}
.mc-row{display:grid;grid-template-columns:1fr 80px 1fr;align-items:center;padding:6px 12px;border-bottom:1px solid #f5f2ee;font-size:12px}
.mc-val{font-weight:600;text-align:center}
.mc-val.pos{color:var(--green)}
.mc-val.neg{color:var(--red)}
.mc-val.neu{color:var(--neutral)}
.mc-cat{text-align:center;color:var(--text2);font-size:11px;font-weight:500}
.mc-conv-row{display:grid;grid-template-columns:1fr 80px 1fr;align-items:center;padding:8px 12px;background:#f9f6f2}
.mc-conv{display:flex;align-items:center;justify-content:center}
.mc-conv-badge{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff}
.mc-streaks-panel{border-top:2px solid #222;background:#111;overflow:hidden;max-height:0;transition:.3s}
.mc-streaks-panel.open{max-height:300px}
.msp-row{display:grid;grid-template-columns:1fr 80px 1fr;align-items:center;padding:5px 12px;border-bottom:1px solid #222;font-size:11px;color:#ccc}
.msp-val{text-align:center;font-weight:600}
.msp-val.pos{color:#81C784}
.msp-val.neg{color:#EF9A9A}
.mc-streak-toggle{padding:6px 12px;display:flex;align-items:center;justify-content:space-between;background:#1a1a1a;cursor:pointer;border-top:1px solid #333}
.mc-streak-toggle span{color:#aaa;font-size:10px;letter-spacing:.5px;text-transform:uppercase}
.toggle-tri{color:#FFD54F;font-size:14px;transition:.2s}
.toggle-tri.open{transform:rotate(180deg)}
.mc-left-toggle,.mc-right-toggle{background:#222;border:none;color:#FFD54F;font-size:18px;cursor:pointer;padding:0 4px;line-height:1;transition:.2s}
.mc-left-toggle:hover,.mc-right-toggle:hover{color:#fff}

/* QUAL PAGE */
.qual-section{padding:16px 20px}
.qual-group-head{font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:700;padding:10px 18px;border-radius:6px;margin-bottom:12px;display:flex;align-items:center;justify-content:space-between}
.qgh-brown{background:var(--brown);color:#fff}
.qgh-green{background:var(--green);color:#fff}
.qgh-red{background:var(--red);color:#fff}
.qgh-orange{background:var(--orange);color:#fff}
.qgh-core-streaks{display:flex;gap:4px}
.qs-btn{padding:3px 12px;border-radius:10px;font-size:11px;font-weight:600;cursor:pointer;border:1.5px solid rgba(255,255,255,.4);background:transparent;color:#fff;transition:.15s}
.qs-btn.active{background:rgba(255,255,255,.25);border-color:#fff}
.qual-cards{display:flex;flex-wrap:wrap;gap:14px;margin-bottom:8px}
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
.qual-table tr:hover td{background:#faf7f3}
.qt-team{display:flex;align-items:center;gap:6px;font-weight:600}
.qt-logo{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:9px;color:#fff;font-weight:700;flex-shrink:0}

/* DIRTY WHITE BALLS */
.dwb-section{background:#333;border-radius:8px;padding:14px;margin:16px 20px}
.dwb-head{color:#FFD54F;font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:700;margin-bottom:10px;letter-spacing:.5px}
.dwb-grid{display:flex;gap:12px;flex-wrap:wrap}
.dwb-card{background:#1a1a1a;border-radius:6px;padding:10px 14px;min-width:180px;border:1px solid #555}
.dwb-team{display:flex;align-items:center;gap:6px;margin-bottom:8px}
.dwb-name{color:#fff;font-weight:600;font-size:13px}
.dwb-stat{display:flex;justify-content:space-between;font-size:11px;padding:2px 0;border-bottom:1px solid #333}
.dwb-stat-label{color:#888}
.dwb-stat-val{font-weight:600}
.dwb-pos{color:#81C784}
.dwb-neg{color:#EF9A9A}
.dwb-ico{font-size:22px;margin-top:6px;display:block;text-align:right}

/* WHITE DOVES */
.wd-head{display:flex;align-items:center;gap:10px;margin-bottom:4px}
.wd-dove{font-size:24px}
.wd-title{font-family:'Barlow Condensed',sans-serif;font-size:20px;font-weight:700;color:var(--text)}

/* NO QUALIFY MSG */
.no-qual{text-align:center;padding:24px;color:var(--text2);font-style:italic;font-size:14px;background:#f9f6f2;border-radius:6px;margin:8px 0}

/* EMPTY STATE */
.empty-grp{background:#f5f2ee;border-radius:6px;padding:20px;text-align:center;color:var(--text2);font-style:italic;font-size:13px;margin-bottom:12px}

/* ADMIN GRID */
.admin-panel{background:#f0ece6;border-radius:8px;padding:14px 20px;margin:8px 20px;border:1px solid var(--border)}
.admin-title{font-family:'Barlow Condensed',sans-serif;font-size:15px;font-weight:700;color:var(--brown);margin-bottom:10px;letter-spacing:.3px}
.admin-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px}
.admin-cell{background:#fff;border-radius:6px;padding:10px;border:1px solid var(--border)}
.ac-label{font-size:10px;color:var(--text2);letter-spacing:1px;text-transform:uppercase;margin-bottom:6px}
.ac-vals{display:flex;gap:6px}
.ac-w{background:var(--green);color:#fff;padding:4px 10px;border-radius:4px;font-weight:700;font-size:15px;font-family:'Barlow Condensed',sans-serif;cursor:pointer}
.ac-l{background:var(--red);color:#fff;padding:4px 10px;border-radius:4px;font-weight:700;font-size:15px;font-family:'Barlow Condensed',sans-serif;cursor:pointer}
.ac-w:hover{background:#1B5E20}
.ac-l:hover{background:#7f0000}

/* SCROLLABLE */
.scroll-x{overflow-x:auto}

/* LEAGUE COLUMN VIEW */
.lcv-wrapper{padding:20px;overflow-x:auto}
.lcv-table{width:100%;border-collapse:collapse;min-width:700px}
.lcv-table th{background:#2C2C2A;color:#fff;padding:8px 12px;text-align:center;font-size:12px;font-weight:600;letter-spacing:.3px;position:sticky;top:0}
.lcv-table td{padding:8px 12px;border-bottom:1px solid #eee;vertical-align:middle;background:var(--surface)}
.lcv-table tr:hover td{background:#f8f4f0}
.lcv-div-row td{background:var(--brown)!important;color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:.3px;padding:6px 12px}
.lcv-wl{font-size:12px;font-weight:600;text-align:center}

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
.board-scroll-outer{overflow-x:auto;-webkit-overflow-scrolling:touch;padding:0 0 8px;margin:0}
.board-scroll-hint{display:none;font-size:10px;color:var(--text3);text-align:center;padding:6px 12px 0;letter-spacing:.3px}
#divisionBoard{min-width:680px}

/* STICKY SUB-NAV (matchup / qual) */
.mlb2mins-sticky-sub{position:sticky;top:104px;z-index:90;background:#faf7f3;border-bottom:1px solid var(--border);padding:8px 12px;display:flex;gap:6px;flex-wrap:wrap}

/* TABLET */
@media (max-width:991px){
  .nba-container{max-width:100%!important;padding:0}
  .header-inner{padding:0 12px}
  .nav-links{gap:2px;overflow-x:auto;-webkit-overflow-scrolling:touch;max-width:42vw}
  .nav-links a{padding:6px 8px;font-size:11px;white-space:nowrap}
  .page-nav{padding:0 10px;top:52px}
  .page-tab{padding:10px 12px;font-size:12px}
  .matchup-card{width:calc(50% - 8px);min-width:200px}
  .qual-card{width:calc(50% - 8px);min-width:200px}
  .admin-grid{grid-template-columns:repeat(2,1fr)}
}

/* MOBILE */
@media (max-width:768px){
  :root{--sticky-stack:148px}
  body{font-size:13px;padding-bottom:env(safe-area-inset-bottom,0)}
  .nba-container{padding:0}

  .header-inner{height:auto;min-height:48px;padding:8px 12px;flex-wrap:wrap;gap:8px}
  .logo-zone{flex:1;min-width:0}
  .site-name{font-size:15px}
  .nav-links{display:none}
  .header-right{width:100%;justify-content:flex-end;gap:8px}
  .dropdown-btn{font-size:11px;padding:4px 10px}

  .hero-banner{flex-direction:column;align-items:stretch}
  .hero-left,.hero-right{min-width:unset;width:100%;padding:12px 16px;align-items:center;text-align:center}
  .hero-left.hero-day-active,.hero-right.hero-day-active{box-shadow:inset 0 0 0 2px var(--gold)}
  .hero-right{align-items:center}
  .hero-date{font-size:22px}
  .hero-center{padding:10px 16px 14px}
  .wl-sq{width:40px;height:40px;font-size:18px}

  .day-switch-bar{padding:8px 12px;gap:6px;flex-wrap:wrap}
  .day-switch-btn{flex:1;min-width:calc(50% - 6px);text-align:center;padding:10px 12px;font-size:11px}

  #viewDateStatus{font-size:10px;padding:8px 12px;line-height:1.4}

  .wl-admin-bar{padding:10px 12px;gap:10px 14px;justify-content:center}
  .wl-div{display:none}
  .wl-section{flex:1 1 calc(50% - 8px);min-width:120px;justify-content:center}
  .wl-section-label{min-width:auto}

  .page-nav{flex-wrap:wrap;padding:0;position:sticky;top:48px;z-index:100}
  .page-tabs{width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;display:flex;flex-wrap:nowrap;border-bottom:1px solid var(--border)}
  .page-tab{flex:1 0 auto;min-width:max-content;padding:12px 14px;font-size:12px}
  .nav-spacer{display:none}
  .page-nav>div:last-child{width:100%;justify-content:center;padding:8px 12px 10px;border-top:1px solid var(--border);background:#faf7f3}
  .view-toggle{width:100%;justify-content:center}
  .view-btn{flex:1;text-align:center;padding:8px 10px}

  #subNavBar{position:sticky;top:var(--sticky-stack,148px);z-index:95}
  .sub-nav{padding:8px 12px;overflow-x:auto;-webkit-overflow-scrolling:touch}
  .sub-nav-pills{display:flex;flex-wrap:nowrap;gap:6px;min-width:min-content}
  .sub-pill{white-space:nowrap;flex-shrink:0}
  .mlb2mins-sticky-sub{top:var(--sticky-stack,148px);padding:8px 12px}
  .wl-admin-bar>div:last-child{margin-left:0!important;width:100%;justify-content:center;padding-top:10px;border-top:1px solid #333;gap:8px}
  .tvf-wrapper{overflow-x:auto;-webkit-overflow-scrolling:touch}

  .board-scroll-hint{display:block}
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
  .conv-badge{width:28px;height:28px;font-size:11px}
  .mlb-result-icon{width:30px;height:30px}

  .team-row.grid-main .team-logo-cell,
  .div-header.grid-main > span:first-child{
    position:sticky;left:0;z-index:3;background:inherit;box-shadow:4px 0 8px -4px rgba(0,0,0,.08)
  }
  .div-header.grid-main > span:first-child{background:var(--brown);z-index:4}

  .lcv-wrapper,.col-grid-outer,.tvf-wrapper,.matchup-section,.qual-section{padding:12px}
  .lcv-table{min-width:560px;font-size:11px}
  .matchup-grid{gap:12px}
  .matchup-card{width:100%;max-width:100%;min-width:unset}
  .qual-cards{gap:10px}
  .qual-card{width:100%;max-width:100%;min-width:unset}
  .qc-streak-sidecar{position:static;right:auto;width:100%;margin-top:8px;display:none}
  .qc-streak-sidecar.open{display:block}
  .sidecar-tri{display:none}

  .dwb-section{margin:12px;padding:12px}
  .dwb-card{min-width:unset;flex:1 1 100%}
  .admin-panel{margin:8px 12px;padding:12px}
  .admin-grid{grid-template-columns:1fr 1fr;gap:8px}

  .hover-tooltip{left:8px;right:8px;min-width:unset;max-width:calc(100vw - 24px)}
}

/* SMALL PHONES (iPhone SE, etc.) */
@media (max-width:480px){
  :root{--sticky-stack:168px}
  .header-right .dropdown-btn:nth-child(2){display:none}
  .hero-brand{font-size:13px}
  .day-switch-btn{min-width:100%;flex:1 1 100%}
  .page-nav>div:last-child .view-btn{font-size:10px;padding:7px 6px}
  .wl-section{flex:1 1 100%}
  .admin-grid{grid-template-columns:1fr}
  .div-header .col-label{font-size:9px}
  .div-name{font-size:13px}
  .matchup-section-head{font-size:15px}
  .wd-title{font-size:17px}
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

<!-- SITE HEADER -->
<header class="site-header">
  <div class="header-inner">
    <div class="logo-zone">
      <div class="logo-badge">
        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="20" cy="20" r="18" fill="#fff"/>
          <circle cx="20" cy="20" r="12" fill="#1565C0"/>
          <circle cx="20" cy="20" r="6" fill="#fff"/>
          <path d="M8 20 Q14 16 20 20 Q26 24 32 20" stroke="#C62828" stroke-width="1.5" fill="none"/>
          <path d="M8 20 Q14 24 20 20 Q26 16 32 20" stroke="#C62828" stroke-width="1.5" fill="none"/>
        </svg>
      </div>
      <div>
        <div class="site-name">SportsData <span style="color:var(--gold)">Odds</span></div>
        <div class="site-sub">.com</div>
      </div>
    </div>
    <nav class="nav-links">
      <a href="#">Home</a>
      <a href="#">Odds</a>
      <a href="#">CFB Playoffs</a>
      <a href="#">CBB Madness</a>
      <a href="#">NBA Fastbreak</a>
      <a href="#">NFL Touchdown</a>
      <a href="#">SDXperts</a>
    </nav>
    <div class="header-right">
      <button class="dropdown-btn">2 Minutes <span class="arrow">▼</span></button>
      <button class="dropdown-btn">4 Core <span class="arrow">▼</span></button>
    </div>
  </div>
</header>

<!-- HERO BANNER -->
<div class="hero-banner">
  <div class="hero-left">
    <div class="hero-yday" id="heroYdayLabel">{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? "Y'Day" : 'Today' }}</div>
    <div class="hero-date" id="heroYday">{{ $mlb2minsTestData['yesterdayDateLabel'] ?? '' }}</div>
    <a href="{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? ($mlb2minsTestData['routes']['yesterday'] ?? '#') : ($mlb2minsTestData['routes']['today'] ?? '#') }}" class="ylink mt-2" id="ydayToggleLink" onclick="toggleDayView(event)">
      {{ ($mlb2minsTestData['isViewingToday'] ?? true) ? "← Y'Day Results" : '← Back to Today' }}
    </a>
  </div>
  <div class="hero-center">
    <div class="hero-logo-big">
      <div class="baseball-icon">
        <svg viewBox="0 0 50 50" width="40" height="40">
          <circle cx="25" cy="25" r="23" fill="white" stroke="#ddd" stroke-width="1"/>
          <path d="M10 22 Q17 18 25 22 Q33 26 40 22" stroke="#C62828" stroke-width="2" fill="none" stroke-linecap="round"/>
          <path d="M10 28 Q17 24 25 28 Q33 32 40 28" stroke="#C62828" stroke-width="2" fill="none" stroke-linecap="round"/>
          <path d="M15 14 Q20 12 25 15" stroke="#C62828" stroke-width="1.5" fill="none" stroke-linecap="round"/>
          <path d="M15 36 Q20 38 25 35" stroke="#C62828" stroke-width="1.5" fill="none" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="hero-brand">Sports<span>Data</span> Odds</div>
      <div class="hero-sub">MLB 2026 MATRIX</div>
    </div>
  </div>
  <div class="hero-right">
    <div class="win-loss-box">
      <div class="win-loss-label">Wins · Loss</div>
      <div class="win-loss-squares">
        <div class="wl-sq win-sq" id="globalWin">{{ (int) ($mlb2minsTestData['scoreboard']?->season_w ?? 0) }}</div>
        <div class="wl-sq loss-sq" id="globalLoss">{{ (int) ($mlb2minsTestData['scoreboard']?->season_l ?? 0) }}</div>
      </div>
      <div class="win-loss-ytd">YTD 2026</div>
      <div id="heroDateDisplay" style="color:#888;font-size:10px;letter-spacing:1px;text-align:center">{{ $mlb2minsTestData['dateLabel'] ?? '' }}</div>
    </div>
  </div>
</div>

<div class="day-switch-bar" role="tablist" aria-label="Board date">
  <a href="{{ $mlb2minsTestData['routes']['today'] ?? url('/mlb2mins-test') }}" class="day-switch-btn {{ ($mlb2minsTestData['isViewingToday'] ?? true) ? 'active' : '' }}" id="daySwitchToday" role="tab" aria-selected="{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? 'true' : 'false' }}">
    Today · {{ $mlb2minsTestData['todayDateLabel'] ?? $mlb2minsTestData['dateLabel'] ?? '' }}
  </a>
  <a href="{{ $mlb2minsTestData['routes']['yesterday'] ?? '#' }}" class="day-switch-btn {{ !($mlb2minsTestData['isViewingToday'] ?? true) ? 'active' : '' }}" id="daySwitchYesterday" role="tab" aria-selected="{{ !($mlb2minsTestData['isViewingToday'] ?? true) ? 'true' : 'false' }}">
    Y'Day · {{ $mlb2minsTestData['yesterdayDateLabel'] ?? '' }}
  </a>
</div>
<div id="viewDateStatus" style="text-align:center;font-size:11px;color:#888;padding:6px 12px;background:#faf8f5;border-bottom:1px solid var(--border)"></div>

<!-- WIN-LOSS ADMIN BAR -->
<div class="wl-admin-bar" id="wlAdminBar">
  <div class="wl-section">
    <span class="wl-section-label" data-wl-period="daily">{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? 'Today' : 'Daily' }}</span>
    <div class="wl-pair"><div class="wl-cell w" id="dailyW">{{ (int) ($mlb2minsTestData['pnl']['daily']['w'] ?? 0) }}</div><div class="wl-cell l" id="dailyL">{{ (int) ($mlb2minsTestData['pnl']['daily']['l'] ?? 0) }}</div></div>
  </div>
  <div class="wl-div"></div>
  <div class="wl-section">
    <span class="wl-section-label">Weekly</span>
    <div class="wl-pair"><div class="wl-cell w" id="weeklyW">{{ (int) ($mlb2minsTestData['pnl']['weekly']['w'] ?? 0) }}</div><div class="wl-cell l" id="weeklyL">{{ (int) ($mlb2minsTestData['pnl']['weekly']['l'] ?? 0) }}</div></div>
  </div>
  <div class="wl-div"></div>
  <div class="wl-section">
    <span class="wl-section-label">YTD</span>
    <div class="wl-pair"><div class="wl-cell w" id="ytdW">{{ (int) ($mlb2minsTestData['scoreboard']?->season_w ?? 0) }}</div><div class="wl-cell l" id="ytdL">{{ (int) ($mlb2minsTestData['scoreboard']?->season_l ?? 0) }}</div></div>
  </div>
  <div class="wl-div"></div>
  <div class="wl-section">
    <span class="wl-section-label" style="color:var(--gold)">P&L</span>
    @php
      $pnlDollars = (int) ($mlb2minsTestData['pnl']['seasonDollars'] ?? 0);
      $pnlPrefix = $pnlDollars >= 0 ? '+' : '';
    @endphp
    <div class="wl-pair"><div class="wl-cell" id="pnlDisplay" style="color:var(--gold);border-color:var(--gold)">{{ $pnlPrefix }}${{ number_format(abs($pnlDollars)) }}</div></div>
  </div>
  <div style="margin-left:auto;display:flex;flex-wrap:wrap;gap:12px;align-items:center">
    <a href="{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? ($mlb2minsTestData['routes']['yesterday'] ?? '#') : ($mlb2minsTestData['routes']['today'] ?? '#') }}" class="ylink" onclick="toggleDayView(event)">
      {{ ($mlb2minsTestData['isViewingToday'] ?? true) ? "Y'Day Page →" : 'Today Page →' }}
    </a>
    <a href="{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? ($mlb2minsTestData['routes']['mlb2026Yesterday'] ?? '#') : ($mlb2minsTestData['routes']['mlb2026Today'] ?? '#') }}" class="ylink">MLB 2026 Board</a>
    <a href="{{ ($mlb2minsTestData['isViewingToday'] ?? true) ? ($mlb2minsTestData['routes']['qualYesterday'] ?? '#') : ($mlb2minsTestData['routes']['qualToday'] ?? '#') }}" class="ylink">Qualifications</a>
  </div>
</div>

<!-- PAGE NAV -->
<div class="page-nav">
  <div class="page-tabs">
    <div class="page-tab active" onclick="switchPage('mainboard')">Main Board</div>
    <div class="page-tab" onclick="switchPage('matchup')">Matchup</div>
    <div class="page-tab" onclick="switchPage('qualifications')">Qualifications</div>
  </div>
  <div class="nav-spacer"></div>
  <div style="display:flex;align-items:center;gap:10px;padding:0 0 0 10px">
    <div class="view-toggle" id="mainViewToggle">
      <button class="view-btn active" onclick="setMainView('division')">Division View</button>
      <button class="view-btn" onclick="setMainView('league')">League View</button>
    </div>
  </div>
</div>

<!-- SUB NAV (context-sensitive) -->
<div class="sub-nav" id="subNavBar">
  <div class="sub-nav-pills" id="subNavPills">
    <button class="sub-pill active" onclick="setSubView('div-main')">Main Board</button>
    <span class="sub-sep">|</span>
    <button class="sub-pill" onclick="setSubView('col-league')">League Hover</button>
    <button class="sub-pill" onclick="setSubView('col-teamvsfoe')">Team vs Foe</button>
  </div>
</div>

<!-- =============================== MAIN BOARD PAGE =============================== -->
<div class="page-content active" id="page-mainboard">

  <!-- DIVISION VIEW -->
  <div id="view-div-main">
    <p class="board-scroll-hint" aria-hidden="true">Swipe left/right for full board →</p>
    <div class="board-scroll-outer">
      <div id="divisionBoard"></div>
    </div>
  </div>

  <!-- COLUMN LEAGUE VIEW -->
  <div id="view-col-league" class="hidden">
    <div class="lcv-wrapper">
      <table class="lcv-table" id="leagueColTable"></table>
    </div>
  </div>

  <!-- TEAM VS FOE -->
  <div id="view-col-teamvsfoe" class="hidden">
    <div class="tvf-wrapper" id="teamVsFoeBoard"></div>
  </div>

</div>

<!-- =============================== MATCHUP PAGE =============================== -->
<div class="page-content hidden" id="page-matchup">
  <div class="sub-nav mlb2mins-sticky-sub">
    <button class="sub-pill active" id="matchup-core-btn" onclick="setMatchupView('core')">Core Values</button>
    <button class="sub-pill" id="matchup-streaks-btn" onclick="setMatchupView('streaks')">MRT Streaks</button>
  </div>
  <div id="matchupContent"></div>
</div>

<!-- =============================== QUALIFICATIONS PAGE =============================== -->
<div class="page-content hidden" id="page-qualifications">
  <div class="sub-nav mlb2mins-sticky-sub" style="flex-wrap:wrap">
    <button class="sub-pill active" id="qual-core-btn" onclick="setQualView('core')">Core Values</button>
    <button class="sub-pill" id="qual-streaks-btn" onclick="setQualView('streaks')">MRT Streaks</button>
    <span class="sub-sep" style="margin:0 4px">|</span>
    <span style="font-size:11px;color:var(--text2);align-self:center;flex:1 1 100%;text-align:center;padding:4px 0">Teams with ML -225 or more do not qualify</span>
  </div>

  <!-- Admin P&L section -->
  <div class="admin-panel">
    <div class="admin-title">📊 Admin Grading Board — Rolan & Marc</div>
    <div class="admin-grid">
      <div class="admin-cell">
        <div class="ac-label">Daily</div>
        <div class="ac-vals">
          <button class="ac-w" id="aq-daily-w" onclick="adjustQual('daily','w')">{{ (int) ($mlb2minsTestData['pnl']['daily']['w'] ?? 0) }}</button>
          <button class="ac-l" id="aq-daily-l" onclick="adjustQual('daily','l')">{{ (int) ($mlb2minsTestData['pnl']['daily']['l'] ?? 0) }}</button>
        </div>
      </div>
      <div class="admin-cell">
        <div class="ac-label">Weekly</div>
        <div class="ac-vals">
          <button class="ac-w" id="aq-weekly-w" onclick="adjustQual('weekly','w')">{{ (int) ($mlb2minsTestData['pnl']['weekly']['w'] ?? 0) }}</button>
          <button class="ac-l" id="aq-weekly-l" onclick="adjustQual('weekly','l')">{{ (int) ($mlb2minsTestData['pnl']['weekly']['l'] ?? 0) }}</button>
        </div>
      </div>
      <div class="admin-cell">
        <div class="ac-label">YTD</div>
        <div class="ac-vals">
          <button class="ac-w" id="aq-ytd-w" onclick="adjustQual('ytd','w')">{{ (int) ($mlb2minsTestData['scoreboard']?->season_w ?? 0) }}</button>
          <button class="ac-l" id="aq-ytd-l" onclick="adjustQual('ytd','l')">{{ (int) ($mlb2minsTestData['scoreboard']?->season_l ?? 0) }}</button>
        </div>
      </div>
      <div class="admin-cell">
        <div class="ac-label" style="color:var(--orange)">P&amp;L (&lt;2:1)</div>
        <div class="ac-vals">
          <button class="ac-w" id="aq-pl1-w" onclick="adjustQual('pl1','w')">{{ (int) ($mlb2minsTestData['scoreboard']?->yesterday_w ?? 0) }}</button>
          <button class="ac-l" id="aq-pl1-l" onclick="adjustQual('pl1','l')">{{ (int) ($mlb2minsTestData['scoreboard']?->yesterday_l ?? 0) }}</button>
        </div>
      </div>
    </div>
  </div>

  <div id="qualContent"></div>
</div>

<script>
window.__MLB2MINS_TEST__ = @json($mlb2minsTestData ?? ['games' => []]);
</script>
<script>
// ================================================================
// DATA (from Laravel / database via __MLB2MINS_TEST__)
// ================================================================
const runtimeMlbData = window.__MLB2MINS_TEST__ || {};
const TEAMS = runtimeMlbData.teams || {};
const DIVISIONS_ORDER = runtimeMlbData.divisionsOrder || ['AL East','AL Central','AL West','NL East','NL Central','NL West'];
let MAIN_BOARD = runtimeMlbData.mainBoard || { nl: [], al: [] };
let GAMES = Array.isArray(runtimeMlbData.games) ? runtimeMlbData.games : [];
let currentViewDate = runtimeMlbData.viewDate || '';
const calendarToday = runtimeMlbData.calendarToday || '';
const calendarYesterday = runtimeMlbData.calendarYesterday || '';
const snapshotUrl = '/api/mlb/snapshot';
const snapshotMs = 45000;

// Conviction logic: color row by group type
function getConvColor(conv){
  if(Math.abs(conv)>2)return conv>0?'green':'red';
  if(conv>0)return 'green';
  if(conv<0)return 'red';
  return 'neutral';
}

function getRowClass(game,side){
  const conv=side==='away'?game.awayConv:game.homeConv;
  const col=getConvColor(conv);
  if(col==='green')return 'row-green';
  if(col==='red')return 'row-red';
  return '';
}

function parseWL(str){
  if(!str)return{w:0,l:0};
  const p=str.split('-');
  return{w:parseInt(p[0]||0),l:parseInt(p[1]||0)};
}

function isQualifyingCore(wlStr){
  const{w,l}=parseWL(wlStr);
  const total=w+l;
  if(total<5)return false;
  if(w===5&&l===0)return true;
  if(total>=5&&w/(l||0.01)>=2.5)return true;
  return false;
}

function isQualifyingMRT(wlStr){
  const{w,l}=parseWL(wlStr);
  if(w>=5&&l===0)return true;
  if(w>=5&&l>=1&&w-l>=4)return true;
  return false;
}

function escapeHtml(s){
  if(s===null||s===undefined)return '';
  return String(s)
    .replace(/&/g,'&amp;')
    .replace(/</g,'&lt;')
    .replace(/>/g,'&gt;')
    .replace(/"/g,'&quot;');
}

function teamNameLabel(abbr,displayName){
  const name=displayName||TEAMS[abbr]?.name||abbr;
  return `<span class="team-name team-name-custom-font-size">${escapeHtml(name)}</span>`;
}

function teamLogo(abbr){
  const t=TEAMS[abbr];
  if(t?.logoUrl){
    return `<img src="${t.logoUrl}" alt="${abbr}" width="30" height="30" style="width:30px;height:30px;border-radius:50%;object-fit:contain;flex-shrink:0;background:#fff" onerror="this.style.display='none';const f=this.parentElement&&this.parentElement.querySelector('.team-logo-fallback');if(f)f.style.display='flex'"><div class="team-logo-fallback" style="display:none;width:30px;height:30px;border-radius:50%;background:${t.color||'#888'};align-items:center;justify-content:center;font-size:9px;color:#fff;font-weight:700">${t.logo||abbr}</div>`;
  }
  if(!t)return `<div class="team-logo" style="background:#888">${abbr}</div>`;
  return `<div class="team-logo" style="background:${t.color}">${t.logo}</div>`;
}

function teamLogoCell(abbr,displayName){
  return `<div class="team-logo-cell">${teamLogo(abbr)}${teamNameLabel(abbr,displayName)}</div>`;
}

function formatML(ml){
  if(ml===null||ml===undefined||ml==='—')return '—';
  const n=Number(ml);
  if(Number.isNaN(n))return String(ml);
  return n>0?'+'+n:n;
}

function resultColHtml(result,conv,offDay){
  if(result==='W'){
    return '<img alt="Win" src="/img/adds/money.png" class="mlb-result-icon" onerror="this.style.display=\'none\'">';
  }
  if(result==='L'){
    return '<img alt="Loss" src="/img/adds/trash.png" class="mlb-result-icon" onerror="this.style.display=\'none\'">';
  }
  if(result==='P'){
    return '<img alt="Push" src="/img/adds/push.png" class="mlb-result-icon mlb-result-icon--push" onerror="this.style.display=\'none\'">';
  }
  if(offDay)return '<span style="font-size:11px;color:#888">Off</span>';
  const cs=conv;
  if(cs===null||cs===undefined||(cs===0&&!result))return '<span style="color:#888">—</span>';
  return convBadge(Number(cs));
}

function lastColHtml(row){
  return resultColHtml(row.game_result,row.conviction_score,row.off_day);
}

function convBadge(conv){
  const cls=conv>0?'conv-pos':conv<0?'conv-neg':'conv-neu';
  const txt=conv>0?`+${conv}`:conv<0?`${conv}`:'0';
  return `<div class="conv-badge ${cls}">${txt}</div>`;
}

// ================================================================
// MAIN BOARD — DIVISION VIEW
// ================================================================
function buildDivisionBoard(){
  const board=document.getElementById('divisionBoard');
  if(!board)return;
  const mb=MAIN_BOARD;
  if((mb.nl&&mb.nl.length)||(mb.al&&mb.al.length)){
    buildDivisionBoardFromMainBoard(board,mb);
    return;
  }
  if(GAMES.length){
    buildDivisionBoardFromGames(board);
    return;
  }
  board.innerHTML='<div style="padding:24px;text-align:center;color:var(--text2)">No MLB data for this date</div>';
}

function isViewingToday(){
  return currentViewDate===calendarToday;
}

function setViewDateStatus(text,isLive){
  const statusBar=document.getElementById('viewDateStatus');
  if(!statusBar)return;
  statusBar.textContent=text;
  statusBar.classList.toggle('view-date-live',!!isLive);
}

function updateDayChrome(cfg){
  cfg=cfg||runtimeMlbData||{};
  const viewingToday=isViewingToday();
  const todayBtn=document.getElementById('daySwitchToday');
  const yesterdayBtn=document.getElementById('daySwitchYesterday');
  const todayLabel=cfg.todayDateLabel||cfg.dateLabel||'';
  const ydayLabel=cfg.yesterdayDateLabel||'';
  if(todayBtn){
    todayBtn.classList.toggle('active',viewingToday);
    todayBtn.setAttribute('aria-selected',viewingToday?'true':'false');
    todayBtn.textContent='Today · '+todayLabel;
  }
  if(yesterdayBtn){
    yesterdayBtn.classList.toggle('active',!viewingToday);
    yesterdayBtn.setAttribute('aria-selected',!viewingToday?'true':'false');
    yesterdayBtn.textContent="Y'Day · "+ydayLabel;
  }
  const heroLeft=document.querySelector('.hero-left');
  const heroRight=document.querySelector('.hero-right');
  if(heroLeft)heroLeft.classList.toggle('hero-day-active',!viewingToday);
  if(heroRight)heroRight.classList.toggle('hero-day-active',viewingToday);
  const dateEl=document.getElementById('heroDateDisplay');
  if(dateEl){
    if(viewingToday){
      dateEl.innerHTML='<span class="hero-today-badge">TODAY · LIVE</span><br>'+escapeHtml(cfg.dateLabel||todayLabel);
    }else{
      dateEl.textContent=cfg.dateLabel||ydayLabel;
    }
  }
  const ydayLabelEl=document.getElementById('heroYdayLabel');
  if(ydayLabelEl)ydayLabelEl.textContent=viewingToday?"Y'Day":'Today';
  const ydayDateEl=document.getElementById('heroYday');
  if(ydayDateEl)ydayDateEl.textContent=viewingToday?ydayLabel:(cfg.dateLabel||ydayLabel);
  const toggleLink=document.getElementById('ydayToggleLink');
  if(toggleLink)toggleLink.textContent=viewingToday?"← Y'Day Results":'← Back to Today';
  const dailyLbl=document.querySelector('.wl-section-label[data-wl-period="daily"]');
  if(dailyLbl)dailyLbl.textContent=viewingToday?'Today':'Daily';
}

function applySnapshotData(data){
  if(!data)return;
  if(data.view_date)currentViewDate=data.view_date;
  if(data.main_board){
    MAIN_BOARD=data.main_board;
    runtimeMlbData.mainBoard=MAIN_BOARD;
    buildDivisionBoard();
  }
  if(data.date_label){
    runtimeMlbData.dateLabel=data.date_label;
    updateDayChrome(runtimeMlbData);
  }
  if(data.is_today!==undefined){
    runtimeMlbData.isViewingToday=!!data.is_today;
  }
  if(data.scoreboard)applyScoreboard(data.scoreboard);
}

async function fetchSnapshot(){
  try{
    const res=await fetch(snapshotUrl+'?date='+encodeURIComponent(currentViewDate),{
      headers:{'Accept':'application/json'},
      credentials:'same-origin'
    });
    if(!res.ok)return;
    const data=await res.json();
    applySnapshotData(data);
    updateDayChrome(runtimeMlbData);
    if(isViewingToday()){
      setViewDateStatus('Live — today\'s board · synced '+new Date().toLocaleTimeString(),true);
    }else{
      setViewDateStatus('Showing '+(data.date_label||currentViewDate)+' (snapshot)',false);
    }
  }catch(err){
    console.error('[mlb2mins-test] snapshot error:',err);
    if(isViewingToday())setViewDateStatus('Reconnecting to today\'s board…',true);
  }
}

function startLiveBoardSync(){
  if(!isViewingToday())return;
  fetchSnapshot();
  setInterval(fetchSnapshot,snapshotMs);
}

function buildDivisionBoardFromMainBoard(board,mb){
  let html='';
  const rows=[...(mb.nl||[]),...(mb.al||[])];
  const byDiv={};
  rows.forEach(r=>{
    const div=TEAMS[r.team_id]?.div||'Other';
    if(!byDiv[div])byDiv[div]=[];
    byDiv[div].push(r);
  });
  DIVISIONS_ORDER.forEach(div=>{
    const teams=byDiv[div]||[];
    html+=`<div class="div-block">
    <div class="div-header grid-main">
      <span></span>
      <span class="col-label">Line</span>
      <span class="col-label">Day Week</span>
      <span class="col-label">Site Day</span>
      <span class="div-name">${div}</span>
      <span class="col-label">Series MRT</span>
      <span class="col-label">Series Site</span>
      <span class="col-label">Line</span>
      <span class="plus-minus-header col-label" title="Conviction">+/−</span>
    </div>`;
    if(!teams.length){
      html+=`<div style="padding:12px 20px;color:var(--text2);font-style:italic;text-align:center;background:var(--surface)">No teams in this division for this date</div>`;
    }
    teams.forEach(r=>{
      const conv=Number(r.conviction_score||0);
      const convMag=Math.abs(conv);
      const rowClass=convMag>2&&conv>0?'row-green':convMag>2&&conv<0?'row-red':conv!==0?'row-orange':'';
      const mrtHot=isQualifyingMRT(String(r.series_mrt_display||''));
      html+=`<div class="team-row grid-main ${rowClass}">
        ${teamLogoCell(r.team_id,r.team_name)}
        <div class="team-cell line-val">${formatML(r.moneyline)}</div>
        <div class="team-cell stat-val ${mrtHot?'mrt-hot':''}">${r.day_record||'—'}</div>
        <div class="team-cell stat-val">${r.day_site_record||'—'}</div>
        <div class="game-desc" style="font-size:13px;font-weight:600;text-align:center">${r.game_number_record||'—'}</div>
        <div class="mrt-cell"><div class="mrt-core ${mrtHot?'mrt-hot':''}">${r.series_mrt_display||'—'}</div></div>
        <div class="team-cell stat-val">${r.series_site_record||'—'}</div>
        <div class="team-cell line-val">${formatML(r.moneyline)}</div>
        ${lastColHtml(r)}
        <div class="hover-tooltip">
          <div class="tooltip-head">${TEAMS[r.team_id]?.name||r.team_name||r.team_id} — Category W-L</div>
          ${tooltipRowsFromBoard(r)}
        </div>
      </div>`;
    });
    html+=`</div>`;
  });
  board.innerHTML=html;
}

function buildDivisionBoardFromGames(board){
  let html='';
  const byDiv={};
  GAMES.forEach(g=>{
    const awayDiv=TEAMS[g.away]?.div||'Other';
    const homeDiv=TEAMS[g.home]?.div||'Other';
    const divKey=awayDiv; // primary div is away team's div (simplified)
    // Put in home team's div
    if(!byDiv[homeDiv])byDiv[homeDiv]=[];
    byDiv[homeDiv].push(g);
  });

  DIVISIONS_ORDER.forEach(div=>{
    const games=byDiv[div]||[];
    html+=`<div class="div-block">
    <div class="div-header grid-main">
      <span></span>
      <span class="col-label">Line</span>
      <span class="col-label">Day Week</span>
      <span class="col-label">Site Day</span>
      <span class="div-name">${div}</span>
      <span class="col-label">Series MRT</span>
      <span class="col-label">Series Site</span>
      <span class="col-label">Line</span>
      <span class="plus-minus-header col-label" title="Conviction">+/−</span>
    </div>`;

    if(games.length===0){
      html+=`<div style="padding:12px 20px;color:var(--text2);font-style:italic;text-align:center;background:var(--surface)">No games scheduled for this date</div>`;
    }

    games.forEach(g=>{
      const homeTeam=TEAMS[g.home];
      const awayTeam=TEAMS[g.away];
      // Determine color coding
      const awayConvMag=Math.abs(g.awayConv);
      const homeConvMag=Math.abs(g.homeConv);
      let rowClass='';
      if(awayConvMag>2&&g.awayConv>0&&homeConvMag>2&&g.homeConv>0)rowClass='row-green'; // congruence
      else if(awayConvMag>2&&g.awayConv<0&&homeConvMag>2&&g.homeConv<0)rowClass='row-red'; // conflict
      else if(awayConvMag>0||homeConvMag>0)rowClass='row-orange'; // single

      // Check if hot MRT
      const awayMRTHot=isQualifyingMRT(g.awaySeriesMRT);
      const homeMRTHot=isQualifyingMRT(g.homeSeriesMRT);

      // AWAY ROW
      html+=`<div class="team-row grid-main ${awayConvMag>2&&g.awayConv>0?'row-green':awayConvMag>2&&g.awayConv<0?'row-red':g.awayConv!==0?'row-orange':''}">
        ${teamLogoCell(g.away,awayTeam?.name)}
        <div class="team-cell line-val">${g.awayML>0?'+'+g.awayML:g.awayML}</div>
        <div class="team-cell stat-val ${awayMRTHot?'mrt-hot':''}">${g.awayDayWeek}</div>
        <div class="team-cell stat-val">${g.awaySiteDay}</div>
        <div class="game-desc" style="font-size:13px;font-weight:600;text-align:center">${g.gameDesc}
          <div style="font-size:10px;color:var(--text2);font-weight:400">${awayTeam?.name||g.away} @ ${g.away===g.home?'':g.away}</div>
        </div>
        <div class="mrt-cell">
          <div class="mrt-core ${awayMRTHot?'mrt-hot':''}">${g.awaySeriesMRT} | ${g.awaySeriesMRTb}</div>
        </div>
        <div class="team-cell stat-val">${g.awaySeriesSite}</div>
        <div class="team-cell line-val">${g.awayML>0?'+'+g.awayML:g.awayML}</div>
        ${resultColHtml(g.awayResult,g.awayConv)}
        <div class="hover-tooltip">
          <div class="tooltip-head">${awayTeam?.name} — Category W-L</div>
          ${tooltipRows(g,'away')}
        </div>
      </div>`;

      // HOME ROW
      html+=`<div class="team-row grid-main ${homeConvMag>2&&g.homeConv>0?'row-green':homeConvMag>2&&g.homeConv<0?'row-red':g.homeConv!==0?'row-orange':''}">
        ${teamLogoCell(g.home,homeTeam?.name)}
        <div class="team-cell line-val">${g.homeML>0?'+'+g.homeML:g.homeML}</div>
        <div class="team-cell stat-val ${homeMRTHot?'mrt-hot':''}">${g.homeDayWeek}</div>
        <div class="team-cell stat-val">${g.homeSiteDay}</div>
        <div class="game-desc" style="font-size:13px;color:var(--text2);text-align:center">vs ${homeTeam?.name||g.home}</div>
        <div class="mrt-cell">
          <div class="mrt-core ${homeMRTHot?'mrt-hot':''}">${g.homeSeriesMRT} | ${g.homeSeriesMRTb}</div>
        </div>
        <div class="team-cell stat-val">${g.homeSeriesSite}</div>
        <div class="team-cell line-val">${g.homeML>0?'+'+g.homeML:g.homeML}</div>
        ${resultColHtml(g.homeResult,g.homeConv)}
        <div class="hover-tooltip">
          <div class="tooltip-head">${homeTeam?.name} — Category W-L</div>
          ${tooltipRows(g,'home')}
        </div>
      </div>`;

      html+=`<div style="height:8px;background:#f5f1ec"></div>`;
    });

    html+=`</div>`;
  });

  board.innerHTML=html;
}

function tooltipRows(g,side){
  const cats=[
    {label:'Day/Week',val:side==='away'?g.awayDayWeek:g.homeDayWeek},
    {label:'Site Day',val:side==='away'?g.awaySiteDay:g.homeSiteDay},
    {label:'Series MRT',val:side==='away'?g.awaySeriesMRT:g.homeSeriesMRT},
    {label:'Series Site',val:side==='away'?g.awaySeriesSite:g.homeSeriesSite},
  ];
  return tooltipRowsFromCats(cats);
}

function tooltipRowsFromBoard(r){
  const mrt=String(r.series_mrt_display||'—').split('|')[0].trim();
  return tooltipRowsFromCats([
    {label:'Day/Week',val:r.day_record||'—'},
    {label:'Site Day',val:r.day_site_record||'—'},
    {label:'Series MRT',val:mrt},
    {label:'Series Site',val:r.series_site_record||'—'},
  ]);
}

function tooltipRowsFromCats(cats){
  let html='';
  cats.forEach(c=>{
    const wl=parseWL(String(c.val).replace(/[^0-9-]/g,'').replace('--','-'));
    const cls=wl.w>wl.l?'tv-green':wl.w<wl.l?'tv-red':'tv-neu';
    html+=`<div class="tooltip-row"><span class="tooltip-cat">${c.label}</span><span class="${cls}">${c.val}</span></div>`;
  });
  return html;
}

// ================================================================
// LEAGUE COLUMN VIEW
// ================================================================
function buildLeagueColView(){
  const table=document.getElementById('leagueColTable');
  const cats=['Day/Week','Site Day','Gm Num','Ser Site'];
  let html=`<thead><tr>
    <th style="text-align:left;min-width:160px">Team</th>
    <th>Line</th>
    ${cats.map(c=>`<th>${c}</th>`).join('')}
    <th>Conv</th>
  </tr></thead><tbody>`;

  DIVISIONS_ORDER.forEach(div=>{
    html+=`<tr class="lcv-div-row"><td colspan="${cats.length+3}">${div}</td></tr>`;
    const divGames=GAMES.filter(g=>TEAMS[g.home]?.div===div||TEAMS[g.away]?.div===div);
    const shown=new Set();
    divGames.forEach(g=>{
      [g.away,g.home].forEach(team=>{
        if(shown.has(team))return;
        shown.add(team);
        const t=TEAMS[team];
        const isAway=g.away===team;
        const wls=isAway?[g.awayDayWeek,g.awaySiteDay,g.awaySeriesMRT,g.awaySeriesSite]:[g.homeDayWeek,g.homeSiteDay,g.homeSeriesMRT,g.homeSeriesSite];
        const ml=isAway?g.awayML:g.homeML;
        const conv=isAway?g.awayConv:g.homeConv;
        const ccc=conv>2?'wv-green':conv<-2?'wv-red':'';
        html+=`<tr>
          <td><div class="flex items-center gap-8">${teamLogo(team)}<span style="font-size:12px;font-weight:600">${t?.name||team}</span></div></td>
          <td class="lcv-wl">${ml>0?'+'+ml:ml}</td>
          ${wls.map(wl=>{
            const q=isQualifyingCore(wl);
            const cls=q?'wv-green':'';
            return`<td class="lcv-wl ${cls}" title="Click for category W-L detail" style="cursor:pointer">${wl}</td>`;
          }).join('')}
          <td class="lcv-wl ${ccc}" style="font-weight:700">${conv>0?'+'+conv:conv}</td>
        </tr>`;
      });
    });
  });

  html+=`</tbody>`;
  table.innerHTML=html;
}

// ================================================================
// TEAM VS FOE VIEW
// ================================================================
function buildTeamVsFoeView(){
  const board=document.getElementById('teamVsFoeBoard');
  let html='';

  DIVISIONS_ORDER.forEach(div=>{
    const divGames=GAMES.filter(g=>TEAMS[g.home]?.div===div);
    if(!divGames.length)return;

    html+=`<div style="margin-bottom:24px">
    <h3 style="font-family:'Barlow Condensed',sans-serif;font-size:16px;font-weight:700;color:var(--brown);margin-bottom:10px;padding-left:4px">${div}</h3>
    <div class="tvf-row">`;

    divGames.forEach(g=>{
      const homeTeam=TEAMS[g.home];
      const awayTeam=TEAMS[g.away];
      html+=`<div class="tvf-card">
        <div class="tvf-head">
          ${teamLogo(g.home)}
          <span>${homeTeam?.name||g.home}</span>
          <span style="color:rgba(255,255,255,.6);font-size:11px;margin-left:auto">vs ${awayTeam?.name||g.away}</span>
        </div>
        <div class="tvf-body">
          ${tvfRow(g,'home','Day/Week',g.homeDayWeek)}
          ${tvfRow(g,'home','Site Day',g.homeSiteDay)}
          ${tvfRow(g,'home','Gm Num',g.homeSeriesMRT)}
          ${tvfRow(g,'home','Ser Site',g.homeSeriesSite)}
          <div style="padding:8px 12px;background:#f9f6f2;border-top:1px solid var(--border);display:flex;justify-content:space-between;font-size:11px;font-weight:600">
            <span style="color:var(--text2)">Result</span>
            ${resultColHtml(g.homeResult,g.homeConv)}
          </div>
        </div>
      </div>`;
    });

    html+=`</div></div>`;
  });

  board.innerHTML=html;
}

function tvfRow(g,side,label,val){
  const q=isQualifyingCore(val);
  const wl=parseWL(val.replace(/\s[A-Za-z].*/,''));
  const cls=wl.w>wl.l?'pos':wl.w<wl.l?'neg':'';
  return`<div class="tvf-team-row">
    <span style="font-size:11px;color:var(--text2);font-weight:600;min-width:70px">${label}</span>
    <span class="tvf-stat ${q?'pos':cls}">${val}</span>
  </div>`;
}

// ================================================================
// MATCHUP PAGE
// ================================================================
function buildMatchupPage(mode){
  const content=document.getElementById('matchupContent');
  let html='';

  // Group games
  const inside=[];
  const singles=[];
  const conflicts=[];

  GAMES.forEach(g=>{
    const awayQ=isQualifyingCore(g.awayDayWeek)||isQualifyingCore(g.awaySiteDay)||isQualifyingCore(g.awaySeriesMRT)||isQualifyingCore(g.awaySeriesSite);
    const homeQ=isQualifyingCore(g.homeDayWeek)||isQualifyingCore(g.homeSiteDay)||isQualifyingCore(g.homeSeriesMRT)||isQualifyingCore(g.homeSeriesSite);
    const awayNeg=g.awayConv<-2;
    const homeNeg=g.homeConv<-2;
    const awayPos=g.awayConv>2;
    const homePos=g.homeConv>2;

    if(awayPos&&homePos)inside.push(g);
    else if(awayNeg&&homeNeg)conflicts.push(g);
    else if(awayQ||homeQ)singles.push(g);
  });

  // Sort by rotation
  [inside,singles,conflicts].forEach(arr=>arr.sort((a,b)=>a.rot-b.rot));

  html+=groupSection('⚾ Inside the Park Home Run Qualifiers [ Congruence ]','qgh-brown','inside',inside,mode);
  html+=groupSection('Solid Single Team Play On Qualifiers [ Clean ]','qgh-green','singles',singles,mode);
  html+=groupSection('Swing N Miss Single Team Play Against Qualifiers [ Clean ]','qgh-red','conflicts',conflicts,mode);

  content.innerHTML=html;
  rebindStreakToggles();
}

function groupSection(title,cls,id,games,mode){
  let html=`<div class="qual-section">
    <div class="qual-group-head ${cls}">
      <span>${title}</span>
      <div class="qgh-core-streaks">
        <button class="qs-btn ${mode==='core'?'active':''}" onclick="setMatchupView('core')">CORE</button>
        <button class="qs-btn ${mode==='streaks'?'active':''}" onclick="setMatchupView('streaks')">Streaks</button>
      </div>
    </div>`;

  if(!games.length){
    html+=`<div class="no-qual">No ${title.split('[')[0].trim()} Matchups Qualify Today</div>`;
  } else {
    html+=`<div class="qual-cards">`;
    games.forEach(g=>{
      html+=buildMatchupCard(g,mode,id);
    });
    html+=`</div>`;
  }

  html+=`</div>`;
  return html;
}

function buildMatchupCard(g,mode,groupType){
  const awayTeam=TEAMS[g.away];
  const homeTeam=TEAMS[g.home];
  const borderCls=groupType==='inside'?'qc-brown':groupType==='singles'?'qc-green':'qc-red';

  const cats=['dayWeek','siteDay','gameNum','seriesSite'];
  const catLabels=['Day/Week','Site Day','Game Num','Series Site'];

  let coreRows='';
  cats.forEach((cat,i)=>{
    const aVal=mode==='streaks'?(g.awayMRTs?g.awayMRTs[cat]:g.awayDayWeek):
      (cat==='dayWeek'?g.awayDayWeek:cat==='siteDay'?g.awaySiteDay:cat==='gameNum'?g.awaySeriesMRT:g.awaySeriesSite);
    const hVal=mode==='streaks'?(g.homeMRTs?g.homeMRTs[cat]:g.homeDayWeek):
      (cat==='dayWeek'?g.homeDayWeek:cat==='siteDay'?g.homeSiteDay:cat==='gameNum'?g.homeSeriesMRT:g.homeSeriesSite);
    const aQ=isQualifyingCore(aVal);
    const hQ=isQualifyingCore(hVal);
    const aWL=parseWL(aVal.replace(/\s.*/,''));
    const hWL=parseWL(hVal.replace(/\s.*/,''));
    const aCls=aQ?'pos':aWL.w>aWL.l?'pos':aWL.w<aWL.l?'neg':'neu';
    const hCls=hQ?'pos':hWL.w>hWL.l?'pos':hWL.w<hWL.l?'neg':'neu';
    coreRows+=`<div class="mc-row">
      <div class="mc-val ${aCls}">${aVal}</div>
      <div class="mc-cat">${catLabels[i]}</div>
      <div class="mc-val ${hCls}">${hVal}</div>
    </div>`;
  });

  // Streak rows (hidden sidecar data)
  let streakRowsA='',streakRowsH='';
  if(g.awayMRTs&&g.homeMRTs){
    cats.forEach((cat,i)=>{
      const aVal=g.awayMRTs[cat];
      const hVal=g.homeMRTs[cat];
      const aWL=parseWL(aVal||'0-0');
      const hWL=parseWL(hVal||'0-0');
      streakRowsA+=`<div class="msp-row"><span>${catLabels[i]}</span><span class="msp-val ${aWL.w>aWL.l?'pos':aWL.w<aWL.l?'neg':''}">${aVal}</span></div>`;
      streakRowsH+=`<div class="msp-row"><span>${catLabels[i]}</span><span class="msp-val ${hWL.w>hWL.l?'pos':hWL.w<hWL.l?'neg':''}">${hVal}</span></div>`;
    });
  }

  const cardId=`mc-${g.rot}`;

  return`<div class="matchup-card qual-card ${borderCls}" id="${cardId}">
    <div class="mc-header qc-head">
      <div class="mc-teams qc-teams">
        ${teamLogo(g.away)}
        <span>${awayTeam?.name||g.away}</span>
        <span class="mc-at">@</span>
        <span class="mc-line">[${g.awayML>0?'+':''}${g.awayML}]</span>
      </div>
      <div class="mc-teams qc-teams">
        <span class="mc-line">[${g.homeML>0?'+':''}${g.homeML}]</span>
        <span>${homeTeam?.name||g.home}</span>
        ${teamLogo(g.home)}
      </div>
    </div>
    <div class="mc-body">
      ${coreRows}
      <div class="mc-conv-row qc-conv-row">
        <div class="mc-conv">${resultColHtml(g.awayResult,g.awayConv)}</div>
        <div class="mc-cat" style="font-size:10px;font-weight:700;letter-spacing:.3px;text-transform:uppercase;color:var(--text2)">${g.awayResult||g.homeResult?'Result':'Conviction'}</div>
        <div class="mc-conv">${resultColHtml(g.homeResult,g.homeConv)}</div>
      </div>
    </div>
    <div class="mc-streak-toggle" onclick="toggleCardStreaks('${cardId}')">
      <button class="mc-left-toggle" onclick="event.stopPropagation();toggleSidecar('${cardId}','left')" title="Away streaks">◁</button>
      <span>Streaks</span>
      <span class="toggle-tri" id="tri-${cardId}">▽</span>
      <button class="mc-right-toggle" onclick="event.stopPropagation();toggleSidecar('${cardId}','right')" title="Home streaks">▷</button>
    </div>
    <div class="mc-streaks-panel" id="sp-${cardId}">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:0">
        <div>
          <div style="background:#222;color:#888;font-size:10px;padding:4px 12px;letter-spacing:.5px;text-transform:uppercase">${awayTeam?.name} MRT</div>
          ${streakRowsA}
        </div>
        <div>
          <div style="background:#222;color:#888;font-size:10px;padding:4px 12px;letter-spacing:.5px;text-transform:uppercase">${homeTeam?.name} MRT</div>
          ${streakRowsH}
        </div>
      </div>
    </div>
  </div>`;
}

function rebindStreakToggles(){
  // handled via inline onclick
}

function toggleCardStreaks(cardId){
  const panel=document.getElementById('sp-'+cardId);
  const tri=document.getElementById('tri-'+cardId);
  if(panel){
    panel.classList.toggle('open');
    if(tri)tri.classList.toggle('open');
  }
}

function toggleSidecar(cardId,side){
  const panel=document.getElementById('sp-'+cardId);
  if(panel){panel.classList.toggle('open');}
}

// ================================================================
// QUALIFICATIONS PAGE
// ================================================================
const qualState={core:{daily:{w:0,l:0},weekly:{w:0,l:0},ytd:{w:0,l:0},pl1:{w:0,l:0}}};

function adjustQual(period,wl){
  qualState.core[period][wl]++;
  document.getElementById(`aq-${period}-${wl}`).textContent=qualState.core[period][wl];
  if(period==='ytd'){
    document.getElementById('globalWin').textContent=qualState.core.ytd.w;
    document.getElementById('globalLoss').textContent=qualState.core.ytd.l;
    document.getElementById('ytdW').textContent=qualState.core.ytd.w;
    document.getElementById('ytdL').textContent=qualState.core.ytd.l;
  }
  if(period==='daily'){
    document.getElementById('dailyW').textContent=qualState.core.daily.w;
    document.getElementById('dailyL').textContent=qualState.core.daily.l;
  }
  if(period==='weekly'){
    document.getElementById('weeklyW').textContent=qualState.core.weekly.w;
    document.getElementById('weeklyL').textContent=qualState.core.weekly.l;
  }
}

function renderQualRow(entry,mode,rowClass){
  const {team,ml,dayWk,siteDy,serMRT,serSite,conv,gameDesc}=entry;
  const checkFn=mode==='streaks'?isQualifyingMRT:isQualifyingCore;
  return `<div class="team-row grid-main ${rowClass}">
    ${teamLogoCell(team,TEAMS[team]?.name)}
    <div class="team-cell">${formatML(ml)}</div>
    <div class="team-cell ${checkFn(dayWk)?'mrt-hot':rowClass==='row-red'?'mrt-cold':''}">${dayWk}</div>
    <div class="team-cell stat-val">${siteDy}</div>
    <div class="game-desc">${gameDesc||''}</div>
    <div class="team-cell ${checkFn(serMRT)?'mrt-hot':rowClass==='row-red'?'mrt-cold':''}">${serMRT}</div>
    <div class="team-cell stat-val">${serSite}</div>
    <div class="team-cell">${formatML(ml)}</div>
    <div>${resultColHtml(entry.gameResult,conv)}</div>
  </div>`;
}

function buildQualPage(mode){
  const content=document.getElementById('qualContent');
  let html='';

  const qualDb=runtimeMlbData.qualifications||{};
  const goodTeams=(qualDb.good||[]).slice().sort((a,b)=>b.conv-a.conv);
  const badTeams=(qualDb.bad||[]).slice().sort((a,b)=>a.conv-b.conv);
  const dwbTeams=qualDb.misc||[];
  const dateLabel=runtimeMlbData.dateLabel||'this date';

  // THE GOOD
  html+=`<div class="qual-section">
    <div class="wd-head"><span class="wd-dove">🕊</span><div class="wd-title">White Doves — The Good</div></div>
    <div style="height:10px"></div>
    <div class="div-header grid-main" style="border-radius:6px 6px 0 0">
      <span></span>
      <span class="col-label">Line</span>
      <span class="col-label">Day Week</span>
      <span class="col-label">Site Day</span>
      <span class="col-label">${mode==='streaks'?'The Good (MRT)':'The Good'}</span>
      <span class="col-label">Series MRT</span>
      <span class="col-label">Series Site</span>
      <span class="col-label">Line</span>
      <span class="col-label">+/−</span>
    </div>`;

  if(!goodTeams.length){
    html+=`<div class="no-qual">No qualifying teams in The Good for ${dateLabel}</div>`;
  } else {
    goodTeams.forEach(entry=>{html+=renderQualRow(entry,mode,'row-green');});
  }
  html+=`</div>`;

  // THE BAD
  html+=`<div class="qual-section">
    <div class="wd-head"><span class="wd-dove">🕊</span><div class="wd-title">White Doves — The Bad</div></div>
    <div style="height:10px"></div>
    <div class="div-header grid-main" style="border-radius:6px 6px 0 0;background:var(--red)">
      <span></span>
      <span class="col-label">Line</span>
      <span class="col-label">Day Week</span>
      <span class="col-label">Site Day</span>
      <span class="col-label">${mode==='streaks'?'The Bad (MRT)':'The Bad'}</span>
      <span class="col-label">Series MRT</span>
      <span class="col-label">Series Site</span>
      <span class="col-label">Line</span>
      <span class="col-label">+/−</span>
    </div>`;

  if(!badTeams.length){
    html+=`<div class="no-qual">No qualifying teams in The Bad for ${dateLabel}</div>`;
  } else {
    badTeams.forEach(entry=>{html+=renderQualRow(entry,mode,'row-red');});
  }
  html+=`</div>`;

  // DIRTY WHITE BALLS
  html+=`<div class="dwb-section">
    <div class="dwb-head">⚾ Dirty White Balls — Misc (1 Good + 1 Bad)</div>
    <div class="dwb-grid">`;

  if(!dwbTeams.length){
    html+=`<div style="color:#888;font-style:italic;padding:8px">No Dirty White Ball qualifiers for ${dateLabel}</div>`;
  } else {
    dwbTeams.forEach(({team,ml,dayWk,siteDy,serMRT,serSite,conv,gameResult})=>{
      const t=TEAMS[team];
      html+=`<div class="dwb-card">
        <div class="dwb-team">
          <div style="width:22px;height:22px;border-radius:50%;background:${t?.color||'#888'};display:flex;align-items:center;justify-content:center;font-size:9px;color:#fff;font-weight:700">${t?.logo||team}</div>
          <span class="dwb-name">${t?.name||team}</span>
          <span style="color:#888;font-size:11px;margin-left:auto">${ml>0?'+'+ml:ml}</span>
        </div>
        <div class="dwb-stat"><span class="dwb-stat-label">Day/Week</span><span class="dwb-stat-val ${parseWL(dayWk).w>parseWL(dayWk).l?'dwb-pos':'dwb-neg'}">${dayWk}</span></div>
        <div class="dwb-stat"><span class="dwb-stat-label">Site Day</span><span class="dwb-stat-val ${parseWL(siteDy.replace(/\s.*/,'')).w>parseWL(siteDy.replace(/\s.*/,'')).l?'dwb-pos':'dwb-neg'}">${siteDy}</span></div>
        <div class="dwb-stat"><span class="dwb-stat-label">Series MRT</span><span class="dwb-stat-val">${serMRT}</span></div>
        <div class="dwb-stat"><span class="dwb-stat-label">Conviction</span><span class="dwb-stat-val ${conv>0?'dwb-pos':'dwb-neg'}">${conv>0?'+'+conv:conv}</span></div>
        <span class="dwb-ico">${resultColHtml(gameResult,conv)}</span>
      </div>`;
    });
  }
  html+=`</div></div>`;

  content.innerHTML=html;
}

// ================================================================
// STATE MANAGEMENT
// ================================================================
let currentPage='mainboard';
let currentMainView='division';
let currentSubView='div-main';
let currentMatchupMode='core';
let currentQualMode='core';
let leagueViewBuilt=false;
let tvfViewBuilt=false;
let matchupBuilt=false;
let qualBuilt=false;

function switchPage(page){
  document.querySelectorAll('.page-tab').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.page-content').forEach(p=>{p.classList.add('hidden');p.classList.remove('active')});
  event.target.classList.add('active');
  document.getElementById('page-'+page).classList.remove('hidden');
  document.getElementById('page-'+page).classList.add('active');
  currentPage=page;
  updateNavForPage(page);
  if(page==='matchup'&&!matchupBuilt){
    buildMatchupPage(currentMatchupMode);
    matchupBuilt=true;
  }
  if(page==='qualifications'&&!qualBuilt){
    buildQualPage(currentQualMode);
    qualBuilt=true;
  }
}

function updateNavForPage(page){
  const toggle=document.getElementById('mainViewToggle');
  const subNav=document.getElementById('subNavBar');
  const pills=document.getElementById('subNavPills');

  if(page==='mainboard'){
    toggle.style.display='flex';
    subNav.style.display='flex';
    pills.innerHTML=`<button class="sub-pill ${currentSubView==='div-main'?'active':''}" onclick="setSubView('div-main')">Main Board</button>
    <span class="sub-sep">|</span>
    <button class="sub-pill ${currentSubView==='col-league'?'active':''}" onclick="setSubView('col-league')">League Hover</button>
    <button class="sub-pill ${currentSubView==='col-teamvsfoe'?'active':''}" onclick="setSubView('col-teamvsfoe')">Team vs Foe</button>`;
  } else {
    toggle.style.display='none';
    subNav.style.display='none';
  }
}

function setMainView(view){
  currentMainView=view;
  document.querySelectorAll('#mainViewToggle .view-btn').forEach(b=>b.classList.remove('active'));
  event.target.classList.add('active');
  if(view==='division'){setSubView('div-main');}
  else{setSubView('col-league');}
}

function setSubView(view){
  currentSubView=view;
  document.querySelectorAll('#subNavPills .sub-pill').forEach(b=>b.classList.remove('active'));
  document.querySelectorAll('#subNavPills .sub-pill').forEach(b=>{
    if(b.textContent.toLowerCase().includes(view==='div-main'?'main':view==='col-league'?'league':'foe'))b.classList.add('active');
  });
  ['view-div-main','view-col-league','view-col-teamvsfoe'].forEach(id=>{
    const el=document.getElementById(id);
    if(el)el.classList.add('hidden');
  });
  const target=document.getElementById('view-'+view);
  if(target)target.classList.remove('hidden');
  if(view==='col-league'&&!leagueViewBuilt){
    buildLeagueColView();
    leagueViewBuilt=true;
  }
  if(view==='col-teamvsfoe'&&!tvfViewBuilt){
    buildTeamVsFoeView();
    tvfViewBuilt=true;
  }
}

function setMatchupView(mode){
  currentMatchupMode=mode;
  document.getElementById('matchup-core-btn').classList.toggle('active',mode==='core');
  document.getElementById('matchup-streaks-btn').classList.toggle('active',mode==='streaks');
  buildMatchupPage(mode);
}

function setQualView(mode){
  currentQualMode=mode;
  document.getElementById('qual-core-btn').classList.toggle('active',mode==='core');
  document.getElementById('qual-streaks-btn').classList.toggle('active',mode==='streaks');
  buildQualPage(mode);
}

function applyScoreboard(sb){
  const pnl=runtimeMlbData.pnl||{};
  const daily=pnl.daily||{};
  const weekly=pnl.weekly||{};
  const set=(id,v)=>{const el=document.getElementById(id);if(el)el.textContent=v;};

  const dw=Number(daily.w??0);
  const dl=Number(daily.l??0);
  const ww=Number(weekly.w??0);
  const wl=Number(weekly.l??0);
  set('dailyW',dw);
  set('dailyL',dl);
  set('weeklyW',ww);
  set('weeklyL',wl);
  qualState.core.daily.w=dw;
  qualState.core.daily.l=dl;
  qualState.core.weekly.w=ww;
  qualState.core.weekly.l=wl;

  if(sb){
    const sw=Number(sb.season_w||0);
    const sl=Number(sb.season_l||0);
    const yw=Number(sb.yesterday_w||0);
    const yl=Number(sb.yesterday_l||0);
    set('globalWin',sw);
    set('globalLoss',sl);
    set('ytdW',sw);
    set('ytdL',sl);
    set('aq-ytd-w',sw);
    set('aq-ytd-l',sl);
    set('aq-pl1-w',yw);
    set('aq-pl1-l',yl);
    qualState.core.ytd.w=sw;
    qualState.core.ytd.l=sl;
    qualState.core.pl1.w=yw;
    qualState.core.pl1.l=yl;
  }

  const dollars=Number(pnl.seasonDollars??0);
  const pnlEl=document.getElementById('pnlDisplay');
  if(pnlEl){
    const prefix=dollars>=0?'+':'';
    pnlEl.textContent=`${prefix}$${Math.abs(dollars).toLocaleString()}`;
  }
}

function toggleDayView(e){
  if(e)e.preventDefault();
  const url=new URL(window.location.origin+window.location.pathname);
  if(isViewingToday()){
    url.searchParams.set('date','yesterday');
  }else{
    url.searchParams.delete('date');
  }
  window.location.href=url.toString();
}

function showYesterday(e){
  toggleDayView(e);
}

// ================================================================
// INIT
// ================================================================
document.addEventListener('DOMContentLoaded',()=>{
  const cfg=runtimeMlbData||{};
  currentViewDate=cfg.viewDate||calendarToday;
  if(!cfg.viewDate||cfg.viewDate===calendarToday){
    currentViewDate=calendarToday;
  }
  applyScoreboard(cfg.scoreboard);
  updateDayChrome(cfg);

  if(isViewingToday()){
    setViewDateStatus('Live — today\'s board · loading…',true);
  }else{
    setViewDateStatus(`Showing ${cfg.dateLabel||'yesterday'} results (snapshot)`,false);
  }

  buildDivisionBoard();
  startLiveBoardSync();
  initMobileBoardTouch();
});

function initMobileBoardTouch(){
  if(!window.matchMedia('(hover: none) and (pointer: coarse)').matches)return;
  document.addEventListener('click',e=>{
    const row=e.target.closest('.team-row');
    document.querySelectorAll('.team-row.tooltip-open').forEach(r=>{
      if(!row||r!==row)r.classList.remove('tooltip-open');
    });
    if(row)row.classList.toggle('tooltip-open');
  });
}
</script>
</div>
</body>
</html>

@endsection

