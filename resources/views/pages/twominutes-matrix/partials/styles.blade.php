<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  .tmm-page{
    --tmm-accent:{{ $accent ?? '#7B4A2D' }};
    --tmm-tab-active: var(--tmm-accent);
    --tmm-brown:#7B4A2D;
    --tmm-gold:#F9A825;
    --tmm-bg:#F5F2EE;
    --tmm-surface:#fff;
    --tmm-border:#D6CCBF;
    --tmm-text:#1A1208;
    --tmm-text2:#5C4A30;
    --touch-min:44px;
    font-family:'Barlow',sans-serif;
    background:var(--tmm-bg);
    color:var(--tmm-text);
    margin:0 -15px;
    padding:12px 0 48px;
    min-height:70vh;
    overflow-x:hidden;
  }
  .tmm-page *,.tmm-page *::before,.tmm-page *::after{box-sizing:border-box;}
  .tmm-wrap{max-width:1460px;margin:0 auto;width:100%;padding:0 12px;}

  .tmm-header{position:sticky;top:0;z-index:200;padding-top:8px;}
  .tmm-header-row{
    display:grid;grid-template-columns:minmax(100px,1fr) auto minmax(100px,1fr);
    align-items:center;gap:8px 12px;padding:10px 16px 12px;min-height:72px;
    background:#0D0D0D;border-bottom:4px solid var(--tmm-accent);border-radius:10px 10px 0 0;
  }
  .tmm-h-left{display:flex;flex-direction:column;gap:6px;align-items:flex-start;min-width:0;}
  .tmm-h-date{color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:22px;font-weight:700;line-height:1.1;}
  .tmm-h-live{color:#81C784;font-size:10px;letter-spacing:.4px;text-transform:uppercase;}
  .tmm-h-tags{display:flex;flex-wrap:wrap;gap:6px;align-items:center;}
  .tmm-h-tag{
    display:inline-flex;align-items:center;min-height:28px;padding:0 10px;border-radius:8px;
    border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.08);
    color:#e8e8e8;font-size:11px;font-weight:600;letter-spacing:.04em;
  }
  .tmm-h-tag.is-muted{color:#aaa;font-weight:500;}
  .tmm-h-center{display:flex;flex-direction:column;align-items:center;gap:2px;text-align:center;}
  .tmm-h-logo{width:48px;height:48px;object-fit:contain;}
  .tmm-h-brand{color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:.6px;}
  .tmm-h-brand span{color:var(--tmm-gold);}
  .tmm-h-sub{color:#888;font-size:9px;letter-spacing:2px;text-transform:uppercase;}
  .tmm-h-right{display:flex;flex-direction:column;align-items:flex-end;gap:4px;}
  .tmm-wl-label{color:#888;font-size:12px;letter-spacing:1px;text-transform:uppercase;}
  .tmm-wl-sq{display:flex;gap:8px;}
  .tmm-wl-sq span{
    min-width:58px;min-height:50px;padding:8px 12px;border-radius:4px;
    display:inline-flex;align-items:center;justify-content:center;
    color:#fff;font-family:'Barlow Condensed',sans-serif;font-size:22px;font-weight:700;border:2px solid #555;
  }
  .tmm-wl-sq .w{background:#1B5E20;border-color:#2E7D32;}
  .tmm-wl-sq .l{background:#7f0000;border-color:#7f0000;}
  .tmm-wl-ytd{color:#aaa;font-size:13px;}

  .tmm-flank{
    display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;
    padding:12px 16px;background:var(--tmm-surface);border:1px solid var(--tmm-border);
    border-top:none;border-radius:0 0 10px 10px;box-shadow:0 4px 14px rgba(0,0,0,.06);margin-bottom:14px;
  }
  .tmm-tabs{display:flex;gap:8px;flex-wrap:wrap;align-items:center;min-width:0;}
  .tmm-tools{
    display:flex;align-items:center;justify-content:flex-end;gap:10px;flex-wrap:wrap;
    margin-left:auto;
  }
  .tmm-slate{
    display:inline-flex;align-items:stretch;min-height:44px;
    border:1.5px solid var(--tmm-border);
    border-radius:10px;background:var(--tmm-surface);
    overflow:hidden;box-shadow:0 1px 2px rgba(26,18,8,.05);
  }
  .tmm-slate-cell{
    position:relative;display:flex;align-items:center;min-width:0;margin:0;
  }
  .tmm-slate-cell--date{min-width:7.75rem;}
  .tmm-slate-rule{
    width:1px;align-self:stretch;background:var(--tmm-border);flex-shrink:0;
  }
  .tmm-tools .tmm-sport-sel,
  .tmm-tools .tmm-date-sel{
    -webkit-appearance:none !important;
    -moz-appearance:none !important;
    appearance:none !important;
    box-sizing:border-box;
    display:block;
    width:100%;
    height:100%;
    min-height:44px;
    margin:0;
    border:0 !important;
    border-radius:0 !important;
    background-color:transparent !important;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%238A7560' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E") !important;
    background-repeat:no-repeat !important;
    background-position:right 10px center !important;
    background-size:10px 6px !important;
    padding:0 28px 0 12px !important;
    font-size:13px !important;
    font-weight:700 !important;
    font-family:inherit !important;
    color:var(--tmm-text) !important;
    line-height:1.2 !important;
    cursor:pointer;
    box-shadow:none !important;
  }
  .tmm-tools .tmm-sport-sel{min-width:4.75rem;max-width:6.5rem;}
  .tmm-tools .tmm-date-sel{min-width:7.5rem;max-width:9.5rem;}
  .tmm-slate:hover{border-color:color-mix(in srgb, var(--tmm-accent) 45%, var(--tmm-border));}
  .tmm-tools .tmm-sport-sel:focus-visible,
  .tmm-tools .tmm-date-sel:focus-visible{
    outline:2px solid var(--tmm-accent);outline-offset:-2px;
  }
  .tmm-tools .tmm-sport-sel::-ms-expand,
  .tmm-tools .tmm-date-sel::-ms-expand{display:none;}
  .tmm-tab{
    appearance:none;border:1.5px solid transparent;background:transparent;
    min-height:var(--touch-min);padding:8px 14px;border-radius:8px;
    font-size:12px;font-weight:600;color:var(--tmm-text2);cursor:pointer;
    letter-spacing:.02em;display:inline-flex;align-items:center;gap:8px;
    transition:background .15s ease,border-color .15s ease,color .15s ease,box-shadow .15s ease;
  }
  .tmm-tab svg{
    width:18px;height:18px;flex-shrink:0;
    stroke:currentColor;fill:none;stroke-width:1.75;
    stroke-linecap:round;stroke-linejoin:round;opacity:.85;
  }
  .tmm-tab:hover{
    color:var(--tmm-accent);background:rgba(0,0,0,.04);border-color:rgba(0,0,0,.08);
  }
  .tmm-tab:hover svg{opacity:1;}
  .tmm-tab.is-active{
    color:#fff!important;font-weight:700;
    background:var(--tmm-accent);border-color:var(--tmm-accent);
    box-shadow:0 1px 4px rgba(0,0,0,.18);
  }
  .tmm-tab.is-active svg{opacity:1;stroke:#fff;}
  .tmm-tab.is-active .tmm-tab-label,
  .tmm-tab.is-active .tmm-tab-short{color:#fff;}
  .tmm-tab:focus-visible{outline:2px solid var(--tmm-accent);outline-offset:2px;}

  .tmm-content-rail{
    padding-left:0;padding-right:0;
  }
  .tmm-panel{display:none;}
  .tmm-panel.is-active{display:block;}
  .tmm-sec{
    background:var(--tmm-surface);border:1px solid var(--tmm-border);border-radius:12px;
    padding:16px;margin-bottom:14px;
  }
  .tmm-sec-title{
    font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:700;
    letter-spacing:.04em;text-transform:uppercase;margin:0 0 12px;color:var(--tmm-text);
    padding-left:2px;
  }
  .tmm-sec-note{font-size:12px;color:var(--tmm-text2);margin:0 0 12px;padding-left:2px;}

  .tmm-grade-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px;}
  .tmm-card{
    border:1px solid var(--tmm-border);border-radius:10px;padding:12px 14px;
    background:#fff;border-left:4px solid var(--tmm-border);
  }
  .tmm-card.is-elite{border-left-color:#2E7D32;}
  .tmm-card.is-strong{border-left-color:#E65100;}
  .tmm-card.is-lean{border-left-color:#F9A825;}
  .tmm-card.is-watch{border-left-color:#9E9E9E;}
  .tmm-card-team{font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:700;}
  .tmm-card-meta{font-size:12px;color:var(--tmm-text2);margin-top:4px;}
  .tmm-card-line{display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;font-size:12px;font-variant-numeric:tabular-nums;}
  .tmm-card-line span{background:#F5F2EE;border-radius:6px;padding:4px 8px;}
  .tmm-badge{
    display:inline-flex;align-items:center;min-height:28px;padding:2px 8px;border-radius:999px;
    font-size:11px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;
  }
  .tmm-badge.is-good{background:#E8F5E9;color:#1B5E20;}
  .tmm-badge.is-bad{background:#FFF3E0;color:#E65100;}
  .tmm-badge.is-ugly{background:#FFEBEE;color:#C62828;}
  .tmm-badge.is-free{background:#E3F2FD;color:#1565C0;}

  /* Smart Moves — quiet shell · loud signal */
  .tmm-smoves-head{margin-bottom:16px;}
  .tmm-smoves-head .tmm-sec-title{margin-bottom:4px;}
  .tmm-smoves-head .tmm-sec-note{margin-bottom:12px;letter-spacing:.04em;}
  .tmm-smoves-counts{
    display:flex;flex-wrap:wrap;gap:8px;align-items:center;
  }
  .tmm-smoves-count{
    appearance:none;cursor:pointer;
    display:inline-flex;align-items:center;gap:6px;min-height:36px;padding:4px 12px 4px 10px;
    border-radius:10px;border:1px solid var(--tmm-border);border-left-width:3px;
    background:var(--tmm-surface);color:var(--tmm-text2);
    font-size:11px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;
    -webkit-tap-highlight-color:transparent;transition:background .15s,border-color .15s,transform .15s;
  }
  .tmm-smoves-count:hover{background:#fff;transform:translateY(-1px);}
  .tmm-smoves-count:focus-visible{outline:2px solid var(--tmm-accent);outline-offset:2px;}
  .tmm-smoves-count strong{font-size:13px;font-variant-numeric:tabular-nums;color:var(--tmm-text);}
  .tmm-smoves-count.is-good{border-left-color:#2E7D32;color:#1B5E20;}
  .tmm-smoves-count.is-good strong{color:#1B5E20;}
  .tmm-smoves-count.is-bad{border-left-color:#E65100;color:#E65100;}
  .tmm-smoves-count.is-bad strong{color:#E65100;}
  .tmm-smoves-count.is-ugly{border-left-color:#1a1a1a;background:#1a1a1a;border-color:#333;color:#fff;}
  .tmm-smoves-count.is-ugly strong{color:#fff;}
  .tmm-smoves-count.is-ugly:hover{background:#252525;}
  .tmm-smoves-count.is-misc{border-left-color:#8D6E63;color:#5D4037;}
  .tmm-smoves-count.is-misc strong{color:#4E342E;}
  .tmm-smoves-count.is-conflict{border-left-color:#757575;color:#424242;}
  .tmm-smoves-count.is-conflict strong{color:#212121;}
  .tmm-qual-section--conflict .tmm-div-header{background:#616161;}
  .tmm-team-row.is-conflict{box-shadow:inset 3px 0 0 #757575;}
  .tmm-fold-stats{margin-top:4px;font-size:11px;color:var(--tmm-text2);text-align:left;}
  .tmm-fold-stats summary{
    cursor:pointer;min-height:32px;display:inline-flex;align-items:center;
    -webkit-tap-highlight-color:transparent;font-weight:700;color:var(--tmm-accent);
  }
  .tmm-fold-stats ul{margin:6px 0 0;padding-left:16px;}
  .tmm-fold-stats li{margin:2px 0;}
  .tmm-mc-badge{
    display:inline-flex;align-items:center;justify-content:center;
    margin:10px 12px 0;padding:6px 12px;min-height:32px;border-radius:6px;
    font-family:'Barlow Condensed',sans-serif;font-size:12px;font-weight:800;
    letter-spacing:.04em;text-transform:uppercase;background:#424242;color:#fff;
  }
  .tmm-mc-badge[data-badge="2-Point Play"]{background:#2E7D32;}
  .tmm-mc-badge[data-badge="$Smart Move"]{background:var(--tmm-accent);}
  .tmm-mc-badge[data-badge="Conflict"]{background:#757575;}

  .tmm-smoves-hook{
    border:1px solid #90CAF9;border-radius:12px;padding:14px;margin-bottom:14px;
    background:linear-gradient(180deg,#E3F2FD 0%,#F5FBFF 100%);
  }
  .tmm-smoves-hook[hidden]{display:none!important;}
  .tmm-smoves-hook-head{
    display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:10px;
  }
  .tmm-smoves-hook-head .tmm-sec-title{margin:0;font-size:15px;}
  .tmm-smoves-hook-grid{
    display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:8px;margin-bottom:12px;
  }

  .tmm-qual-board{display:flex;flex-direction:column;gap:22px;width:100%;}
  .tmm-qual-section{
    display:flex;flex-direction:column;align-items:stretch;gap:8px;width:100%;
    scroll-margin-top:12px;
  }
  .tmm-qual-section.is-jump-target .tmm-wd-head{
    box-shadow:0 0 0 2px color-mix(in srgb, var(--tmm-accent) 55%, transparent);
  }
  .tmm-panel[data-tmm-panel="smoves"].is-active .tmm-qual-section{
    animation:tmm-smoves-in .34s ease both;
  }
  .tmm-panel[data-tmm-panel="smoves"].is-active .tmm-qual-section:nth-child(2){animation-delay:.04s;}
  .tmm-panel[data-tmm-panel="smoves"].is-active .tmm-qual-section:nth-child(3){animation-delay:.08s;}
  .tmm-panel[data-tmm-panel="smoves"].is-active .tmm-qual-section:nth-child(4){animation-delay:.12s;}
  @keyframes tmm-smoves-in{
    from{opacity:0;transform:translateY(6px);}
    to{opacity:1;transform:none;}
  }

  .tmm-wd-head{
    display:flex;align-items:center;justify-content:space-between;gap:12px;width:100%;
    min-height:44px;padding:8px 12px;border-radius:12px;box-sizing:border-box;
    border:1px solid transparent;
  }
  .tmm-wd-title{
    font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:800;
    letter-spacing:.04em;text-transform:uppercase;min-width:0;
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }
  .tmm-qs-seg{
    display:inline-flex;align-items:stretch;flex-shrink:0;
    border-radius:8px;overflow:hidden;border:1px solid rgba(0,0,0,.14);
  }
  .tmm-qs-btn{
    appearance:none;min-height:32px;padding:0 12px;border:0;border-right:1px solid rgba(0,0,0,.12);
    background:transparent;cursor:pointer;font-size:11px;font-weight:700;color:inherit;
    -webkit-tap-highlight-color:transparent;
  }
  .tmm-qs-btn:last-child{border-right:0;}
  .tmm-qs-btn.is-active{background:rgba(0,0,0,.1);}
  .tmm-qs-btn:disabled{opacity:.45;cursor:not-allowed;}

  .tmm-wd-head--good{
    background:rgba(46,125,50,.08);border-color:rgba(46,125,50,.28);color:#1B5E20;
  }
  .tmm-wd-head--good .tmm-qs-btn.is-active{background:#2E7D32;color:#fff;}
  .tmm-wd-head--bad{
    background:rgba(230,81,0,.08);border-color:rgba(230,81,0,.28);color:#E65100;
  }
  .tmm-wd-head--bad .tmm-qs-btn.is-active{background:#E65100;color:#fff;}
  .tmm-wd-head--ugly{
    background:#1a1a1a;border-color:#333;color:#fff;
  }
  .tmm-wd-head--ugly .tmm-qs-seg{border-color:rgba(255,255,255,.25);}
  .tmm-wd-head--ugly .tmm-qs-btn{border-right-color:rgba(255,255,255,.18);color:#fff;}
  .tmm-wd-head--ugly .tmm-qs-btn.is-active{background:rgba(255,255,255,.16);}
  .tmm-wd-head--misc{
    background:rgba(109,76,65,.08);border-color:rgba(109,76,65,.28);color:#4E342E;
  }
  .tmm-wd-head--misc .tmm-qs-btn.is-active{background:#6D4C41;color:#fff;}

  .tmm-qual-note{
    margin:0;padding:0 4px;font-size:12px;font-style:italic;color:var(--tmm-text2);line-height:1.35;
  }

  .tmm-qual-surface{
    border:1px solid var(--tmm-border);border-radius:12px;overflow:hidden;
    background:var(--tmm-surface);box-shadow:0 1px 2px rgba(26,18,8,.04);
  }
  .tmm-qual-scroll{
    width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch;
  }
  .tmm-grid-qual{
    display:grid;
    grid-template-columns:minmax(100px,1.15fr) 52px 48px minmax(56px,.85fr) 64px minmax(88px,1.05fr) 52px 52px 48px 48px;
    gap:0;align-items:center;min-width:760px;
  }
  .tmm-div-header.tmm-grid-qual{
    padding:0 10px;min-height:34px;
    font-size:10px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:#fff;
  }
  .tmm-qual-section--good .tmm-div-header{background:#2E7D32;}
  .tmm-qual-section--bad .tmm-div-header{background:#E65100;}
  .tmm-qual-section--ugly .tmm-div-header{background:#1a1a1a;}
  .tmm-qual-section--misc .tmm-div-header{background:#6D4C41;}
  .tmm-col-label{
    display:inline-flex;align-items:center;justify-content:center;padding:6px 2px;text-align:center;
    color:inherit;background:transparent;border:0;font:inherit;letter-spacing:inherit;text-transform:inherit;
  }
  .tmm-qual-sortable{
    cursor:pointer;min-height:34px;-webkit-tap-highlight-color:transparent;
  }
  .tmm-team-row.tmm-grid-qual{
    padding:8px 10px;min-height:52px;border-top:1px solid rgba(214,204,191,.45);
    font-size:12px;font-weight:600;color:var(--tmm-text);
    background:transparent;
  }
  .tmm-qual-surface .tmm-team-row.tmm-grid-qual:nth-child(even){background:rgba(123,74,45,.03);}
  .tmm-team-row.is-good{box-shadow:inset 3px 0 0 #2E7D32;}
  .tmm-team-row.is-bad{box-shadow:inset 3px 0 0 #E65100;}
  .tmm-team-row.is-ugly{box-shadow:inset 3px 0 0 #C62828;}
  .tmm-team-row.is-misc{box-shadow:inset 3px 0 0 #8D6E63;}
  .tmm-qual-cell{min-width:0;padding:0 4px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
  .tmm-qual-mid{text-align:center;}
  .tmm-qual-num{text-align:center;font-variant-numeric:tabular-nums;}
  .tmm-qual-role{font-size:11px;color:var(--tmm-text2);}
  .tmm-col-label.tmm-qual-mid{justify-content:center;}
  .tmm-col-label.tmm-qual-team-lab{justify-content:flex-start;padding-left:4px;}
  .tmm-qual-mute{color:rgba(138,117,96,.45);font-weight:500;}
  .tmm-qual-team{display:flex;align-items:center;gap:8px;min-width:0;}
  .tmm-qual-team-name{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-weight:700;}
  .tmm-qual-logo{
    width:28px;height:32px;object-fit:contain;border-radius:4px;background:#fff;flex-shrink:0;
  }
  .tmm-qual-logo.is-fallback{
    display:inline-flex;align-items:center;justify-content:center;
    font-size:10px;font-weight:800;background:#F5F2EE;color:var(--tmm-accent);
  }
  .tmm-qual-logo--play{width:26px;height:30px;margin:0 auto;display:block;}
  .tmm-qual-play{display:flex;justify-content:center;}
  .tmm-qual-signal{display:flex;justify-content:center;align-items:center;}
  .tmm-qual-metric{
    display:inline-flex;align-items:baseline;gap:6px;min-height:28px;padding:3px 10px;
    border-radius:8px;font-variant-numeric:tabular-nums;line-height:1;
    background:rgba(0,0,0,.04);
  }
  .tmm-qual-metric-pct{
    font-family:'Barlow Condensed',sans-serif;font-size:20px;font-weight:800;
  }
  .tmm-qual-metric-grade{
    font-size:11px;font-weight:800;letter-spacing:.04em;opacity:.85;
  }
  .tmm-qual-metric.is-hot{background:rgba(27,94,32,.12);color:#1B5E20;}
  .tmm-qual-metric.is-mid{background:rgba(230,81,0,.12);color:#E65100;}
  .tmm-qual-metric.is-cold{background:rgba(198,40,40,.12);color:#C62828;}
  .tmm-qual-empty{
    min-height:56px;display:flex;align-items:center;justify-content:center;
    padding:16px;font-size:13px;font-style:italic;color:var(--tmm-text2);text-align:center;
    min-width:760px;
  }

  @media (prefers-reduced-motion:reduce){
    .tmm-panel[data-tmm-panel="smoves"].is-active .tmm-qual-section{animation:none!important;}
    .tmm-smoves-count{transition:none;}
  }
  @media (max-width:767px){
    .tmm-smoves-counts{width:100%;}
    .tmm-smoves-count{flex:1 1 calc(50% - 8px);justify-content:center;min-width:0;min-height:44px;}
    .tmm-wd-head{flex-wrap:wrap;padding:10px;gap:10px;}
    .tmm-wd-title{width:100%;text-align:center;white-space:normal;}
    .tmm-qs-seg{width:100%;}
    .tmm-qs-btn{flex:1 1 0;min-height:44px;}
    .tmm-qual-surface{border-radius:10px;}
    .tmm-qual-metric-pct{font-size:18px;}
  }
  @media (max-width:389px){
    .tmm-smoves-count{flex:1 1 100%;}
  }

  .tmm-file-toolbar{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;margin-bottom:12px;}
  .tmm-field{display:flex;flex-direction:column;gap:4px;flex:1 1 140px;min-width:0;}
  .tmm-field label{font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#8A7560;}
  .tmm-field input,.tmm-field select{
    min-height:var(--touch-min);border-radius:8px;border:1px solid var(--tmm-border);
    background:#fff;padding:0 12px;font-size:13px;font-weight:600;width:100%;
  }
  .tmm-btn{
    appearance:none;border:0;border-radius:8px;min-height:var(--touch-min);padding:0 16px;
    background:var(--tmm-accent);color:#fff;font-weight:700;font-size:13px;cursor:pointer;
  }
  .tmm-btn:disabled{opacity:.55;cursor:wait;}
  .tmm-file-head{
    display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:12px;
  }
  .tmm-file-head .tmm-sec-title{margin-bottom:4px;}
  .tmm-file-head .tmm-sec-note{margin-bottom:0;}
  .tmm-scope-seg{
    display:inline-flex;padding:3px;gap:2px;
    border:1px solid var(--tmm-border);border-radius:999px;
    background:rgba(123,74,45,.06);
  }
  .tmm-scope-seg button{
    appearance:none;min-height:36px;padding:0 16px;border:0;border-radius:999px;
    background:transparent;font-size:12px;font-weight:700;cursor:pointer;color:var(--tmm-text2);
    transition:background .15s,color .15s,box-shadow .15s;
  }
  .tmm-scope-seg button.is-active{
    background:var(--tmm-accent);color:#fff;
    box-shadow:0 1px 4px rgba(26,18,8,.18);
  }
  .tmm-file-smart{margin-bottom:12px;}
  .tmm-file-smart-field{
    position:relative;display:flex;align-items:center;min-height:48px;
    border:1.5px solid var(--tmm-border);border-radius:12px;background:var(--tmm-surface);
    box-shadow:0 1px 2px rgba(26,18,8,.04);
  }
  .tmm-file-smart-field:focus-within{
    border-color:var(--tmm-accent);box-shadow:0 0 0 3px color-mix(in srgb, var(--tmm-accent) 18%, transparent);
  }
  .tmm-file-smart-ico{
    width:18px;height:18px;margin-left:14px;flex-shrink:0;color:#8A7560;pointer-events:none;
  }
  .tmm-file-smart-field input[type="search"]{
    flex:1 1 auto;min-width:0;min-height:48px;border:0 !important;border-radius:12px !important;
    background:transparent !important;padding:0 8px 0 10px !important;
    font-size:14px !important;font-weight:600 !important;color:var(--tmm-text) !important;
    outline:none !important;box-shadow:none !important;
  }
  .tmm-file-refresh{
    appearance:none;flex-shrink:0;width:44px;height:44px;margin-right:4px;
    display:inline-flex;align-items:center;justify-content:center;
    border:0;border-radius:10px;background:transparent;color:var(--tmm-text2);cursor:pointer;
  }
  .tmm-file-refresh svg{width:18px;height:18px;}
  .tmm-file-refresh:hover{background:rgba(123,74,45,.08);color:var(--tmm-accent);}
  .tmm-file-refresh--ghost{
    width:32px;height:32px;margin:0;border:1px solid var(--tmm-border);border-radius:999px;
  }
  .tmm-file-deck{
    display:grid;gap:10px;padding:12px;margin-bottom:10px;
    border:1px solid var(--tmm-border);border-radius:12px;
    background:color-mix(in srgb, var(--tmm-surface) 92%, #f3ebe3);
  }
  .tmm-file-deck-row{
    display:flex;flex-wrap:wrap;align-items:center;gap:8px 10px;
  }
  .tmm-file-deck-lab{
    flex:0 0 auto;min-width:52px;font-size:10px;font-weight:800;
    letter-spacing:.06em;text-transform:uppercase;color:#8A7560;
  }
  .tmm-chip-cluster{display:flex;flex-wrap:wrap;gap:6px;align-items:center;flex:1 1 200px;min-width:0;}
  .tmm-fchip{
    appearance:none;min-height:34px;padding:0 12px;border-radius:999px;
    border:1px solid var(--tmm-border);background:var(--tmm-surface);
    font-size:12px;font-weight:700;color:var(--tmm-text2);cursor:pointer;
    transition:background .12s,border-color .12s,color .12s;
  }
  .tmm-fchip:hover{border-color:var(--tmm-accent);color:var(--tmm-accent);}
  .tmm-fchip.is-active{
    background:var(--tmm-accent);border-color:var(--tmm-accent);color:#fff;
    box-shadow:0 1px 4px color-mix(in srgb, var(--tmm-accent) 30%, transparent);
  }
  .tmm-fchip.is-clear{border-style:dashed;background:transparent;}
  .tmm-file-status{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;
    margin-bottom:8px;padding:8px 2px;
  }
  .tmm-file-badges{display:flex;flex-wrap:wrap;gap:6px;align-items:center;}
  .tmm-file-badge{
    display:inline-flex;align-items:center;min-height:28px;padding:0 10px;border-radius:999px;
    background:rgba(123,74,45,.12);color:var(--tmm-text);font-size:11px;font-weight:800;letter-spacing:.04em;
  }
  .tmm-file-badge.is-muted{background:transparent;border:1px solid var(--tmm-border);color:var(--tmm-text2);}
  .tmm-th-sort{
    appearance:none;border:0;background:transparent;padding:0;margin:0;cursor:pointer;
    font:inherit;font-size:10px;letter-spacing:.06em;text-transform:uppercase;color:inherit;font-weight:700;
  }
  .tmm-th-sort.is-active{color:var(--tmm-accent);}
  .tmm-th-sort[data-dir="asc"]::after{content:" ▲";font-size:9px;}
  .tmm-th-sort[data-dir="desc"]::after{content:" ▼";font-size:9px;}
  .tmm-file-row{cursor:pointer;transition:background .12s;}
  .tmm-file-row:hover td{background:rgba(123,74,45,.07)!important;}
  .tmm-file-row.is-active td{background:color-mix(in srgb, var(--tmm-accent) 12%, #fff)!important;}
  .tmm-file-team,.tmm-file-tc{
    appearance:none;border:0;background:transparent;padding:0;margin:0;cursor:pointer;
    font:inherit;font-weight:700;color:var(--tmm-accent);text-align:left;max-width:100%;
  }
  .tmm-file-team:hover,.tmm-file-tc:hover{text-decoration:underline;}
  .tmm-file-rot{
    display:inline-flex;align-items:center;justify-content:flex-end;
    min-width:2.25rem;font-variant-numeric:tabular-nums;font-weight:700;color:var(--tmm-text2);
  }
  .tmm-file-col-rot{
    width:3.25rem;min-width:3.25rem;max-width:3.75rem;
    text-align:right !important;padding-right:14px !important;
  }
  .tmm-file-col-team{min-width:7.5rem;padding-left:12px !important;}
  .tmm-file-col-tc{min-width:4.5rem;}
  .tmm-file-col-role{
    max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
  }
  .tmm-file-streak{
    display:inline-flex;min-height:24px;align-items:center;justify-content:flex-end;
    padding:0 6px;border-radius:6px;font-weight:800;
  }
  .tmm-file-streak.is-hot{background:#E8F5E9;color:#1B5E20;}
  .tmm-file-streak.is-cold{background:#FFEBEE;color:#C62828;}
  .tmm-file-streak.is-mid{background:#FFF8E1;color:#E65100;}
  .tmm-file-gap.is-pos{color:#1B5E20;font-weight:800;}
  .tmm-file-gap.is-neg{color:#C62828;font-weight:800;}
  .tmm-file-pct-cell{min-width:72px;}
  .tmm-file-pct{font-weight:800;}
  .tmm-file-pct.is-hot{color:#1B5E20;}
  .tmm-file-pct.is-cold{color:#C62828;}
  .tmm-file-pct.is-mid{color:#E65100;}
  .tmm-file-pct-bar{
    display:block;height:4px;margin-top:4px;margin-left:auto;width:100%;max-width:64px;
    border-radius:999px;background:rgba(123,74,45,.12);overflow:hidden;
  }
  .tmm-file-pct-bar i{display:block;height:100%;background:linear-gradient(90deg,#C62828,#F9A825,#1B5E20);border-radius:inherit;}
  .tmm-file-meta{font-size:12px;color:var(--tmm-text2);margin-bottom:0;font-weight:600;}
  .tmm-file-wrap{overflow:auto;-webkit-overflow-scrolling:touch;max-height:min(60vh,520px);position:relative;}
  .tmm-file-wrap.is-locked{max-height:min(42vh,360px);overflow-y:hidden;}
  .tmm-file-table{
    width:100%;border-collapse:separate;border-spacing:0;font-size:12px;min-width:920px;table-layout:auto;
  }
  .tmm-file-table th,.tmm-file-table td{
    padding:10px 12px;text-align:left;border-bottom:1px solid rgba(214,204,191,.8);
    white-space:nowrap;vertical-align:middle;
  }
  .tmm-file-table th{
    position:sticky;top:0;background:#fff;font-size:10px;letter-spacing:.06em;
    text-transform:uppercase;color:#8A7560;font-weight:700;z-index:1;
  }
  .tmm-file-table .tmm-r{text-align:right;font-variant-numeric:tabular-nums;}
  .tmm-file-table th.tmm-r .tmm-th-sort{width:100%;text-align:right;}
  .tmm-file-table tbody tr:nth-child(even) td{background:rgba(123,74,45,.04);}
  .tmm-file-wrap.is-locked::after{display:none;}
  .tmm-page.is-dark .tmm-scope-seg,
  .tmm-page.is-dark .tmm-file-deck,
  .tmm-page.is-dark .tmm-file-smart-field,
  .tmm-page.is-dark .tmm-fchip{background:#1C1C1C;border-color:#444;color:var(--tmm-text);}
  .tmm-page.is-dark .tmm-scope-seg{background:rgba(255,255,255,.04);}
  .tmm-page.is-dark .tmm-fchip.is-active{background:var(--tmm-accent);border-color:var(--tmm-accent);color:#fff;}
  .tmm-page.is-dark .tmm-file-row.is-active td{background:rgba(255,255,255,.08)!important;}
  .tmm-page.is-dark .tmm-file-badge{background:rgba(255,255,255,.08);color:var(--tmm-text);}
  .tmm-page.is-dark .tmm-file-badge.is-muted{background:transparent;border-color:#444;color:var(--tmm-text2);}
  @media (max-width:767px){
    .tmm-scope-seg{width:100%;}
    .tmm-scope-seg button{flex:1 1 0;}
    .tmm-file-status{flex-direction:column;align-items:flex-start;}
    .tmm-file-deck-lab{min-width:100%;}
    .tmm-file-col-rot{width:2.75rem;min-width:2.75rem;}
  }
  .tmm-empty{text-align:center;padding:28px 12px;color:#8A7560;}
  .tmm-empty-panel{
    text-align:center;padding:28px 16px 32px;max-width:560px;margin:0 auto;
  }
  .tmm-empty-icon{
    width:64px;height:64px;margin:0 auto 14px;border-radius:16px;
    display:flex;align-items:center;justify-content:center;
    background:rgba(123,74,45,.08);font-size:28px;line-height:1;
  }
  .tmm-empty-panel h3{
    margin:0 0 8px;font-family:'Barlow Condensed',sans-serif;
    font-size:22px;font-weight:700;letter-spacing:.03em;color:var(--tmm-text);
  }
  .tmm-empty-panel p{
    margin:0 0 16px;font-size:14px;line-height:1.45;color:var(--tmm-text2);
  }
  .tmm-empty-actions{
    display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-bottom:14px;
  }
  .tmm-empty-actions .tmm-pill,
  .tmm-empty-actions .tmm-btn{
    min-height:40px;display:inline-flex;align-items:center;justify-content:center;
  }
  .tmm-empty-hint{
    font-size:12px;color:#8A7560;margin-top:8px;
  }
  .tmm-empty-hint a{color:var(--tmm-accent);font-weight:700;text-decoration:none;}
  .tmm-empty-hint a:hover{text-decoration:underline;}
  .tmm-board-toolbar.is-empty-slate .tmm-live-search{opacity:.45;pointer-events:none;}
  .tmm-pill-row.is-empty-slate{opacity:.4;pointer-events:none;}
  .tmm-page.is-dark .tmm-empty-icon{background:rgba(255,255,255,.06);}
  @media (max-width:767px){
    .tmm-empty-panel{padding:22px 12px 28px;}
    .tmm-empty-panel h3{font-size:20px;}
    .tmm-empty-actions{gap:8px;}
    .tmm-empty-actions .tmm-pill{flex:1 1 calc(50% - 8px);justify-content:center;}
  }

  .tmm-lock{
    margin-top:10px;text-align:center;padding:14px;border:1px dashed rgba(123,74,45,.4);
    border-radius:10px;background:rgba(123,74,45,.06);
  }
  .tmm-lock p{margin:0 0 10px;font-weight:600;color:var(--tmm-accent);}
  .tmm-lock a{
    display:inline-flex;align-items:center;justify-content:center;min-height:var(--touch-min);
    padding:0 18px;border-radius:8px;background:var(--tmm-accent);color:#fff;font-weight:800;text-decoration:none;
  }
  .tmm-loading{opacity:.55;pointer-events:none;}
  .tmm-foot{margin-top:20px;font-size:11px;color:#8A7560;display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;}
  .tmm-sr-only{
    position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0;
  }

  /* Prefs — segmented pair */
  .tmm-prefs{
    display:inline-flex;align-items:stretch;min-height:44px;
    border:1.5px solid var(--tmm-border);border-radius:10px;overflow:hidden;
    background:var(--tmm-surface);
  }
  .tmm-pref-btn{
    appearance:none;min-height:44px;min-width:72px;padding:0 14px;border:0;border-radius:0;
    background:transparent;color:var(--tmm-text2);
    font-size:12px;font-weight:700;cursor:pointer;
    border-right:1px solid var(--tmm-border);
  }
  .tmm-pref-btn:last-child{border-right:0;}
  .tmm-pref-btn:hover{color:var(--tmm-accent);background:rgba(0,0,0,.03);}
  .tmm-pref-btn[aria-pressed="true"]{
    background:var(--tmm-accent);color:#fff;
  }
  .tmm-pref-btn:focus-visible{outline:2px solid var(--tmm-accent);outline-offset:-2px;}

  /* ATS | OU | SU — white inactive, 2 Mins accent active */
  .tmm-side-seg{
    display:inline-flex;align-items:stretch;min-height:36px;
    border:1.5px solid color-mix(in srgb, var(--tmm-accent) 45%, var(--tmm-border));
    border-radius:999px;overflow:hidden;
    background:#fff;flex:0 0 auto;
    box-shadow:0 0 0 1px #fff;
  }
  .tmm-side-btn{
    appearance:none;min-height:36px;min-width:44px;padding:0 14px;border:0;border-radius:0;
    background:#fff;color:var(--tmm-text2);
    font-size:12px;font-weight:800;font-style:italic;cursor:pointer;letter-spacing:.02em;
    border-right:1px solid var(--tmm-border);
  }
  .tmm-side-btn:last-child{border-right:0;}
  .tmm-side-btn:hover{color:var(--tmm-accent);background:#fafafa;}
  .tmm-side-btn.is-active,
  .tmm-side-btn[aria-pressed="true"]{
    background:var(--tmm-accent);color:#fff;
  }
  .tmm-side-btn.is-active:hover,
  .tmm-side-btn[aria-pressed="true"]:hover{
    background:var(--tmm-accent);color:#fff;
  }
  .tmm-side-btn:focus-visible{outline:2px solid var(--tmm-accent);outline-offset:-2px;}
  .tmm-page.is-dark .tmm-side-seg{
    background:#fff;border-color:color-mix(in srgb, var(--tmm-accent) 35%, #ccc);
  }
  .tmm-page.is-dark .tmm-side-btn{
    background:#fff;color:#333;border-right-color:#ddd;
  }
  .tmm-page.is-dark .tmm-side-btn:hover{background:#f5f5f5;color:var(--tmm-accent);}
  .tmm-page.is-dark .tmm-side-btn.is-active,
  .tmm-page.is-dark .tmm-side-btn[aria-pressed="true"]{
    background:var(--tmm-accent);color:#fff;
  }

  /* Toolbar / pills / search */
  .tmm-board-toolbar{
    display:flex;flex-wrap:wrap;align-items:flex-start;justify-content:space-between;
    gap:12px;padding:14px 14px 0;
  }
  .tmm-board-toolbar .tmm-sec-title{margin-bottom:4px;}
  .tmm-board-toolbar .tmm-sec-note{margin-bottom:0;}
  .tmm-live-search{position:relative;flex:1 1 220px;max-width:360px;min-width:0;}
  .tmm-live-search input{
    width:100%;min-height:44px;border-radius:10px;border:1px solid var(--tmm-border);
    background:var(--tmm-surface);padding:0 14px;font-size:13px;font-weight:600;color:var(--tmm-text);
  }
  .tmm-pill-row{
    display:flex;flex-wrap:wrap;gap:8px;padding:12px 14px 8px;align-items:center;
  }
  .tmm-pill{
    appearance:none;min-height:36px;padding:0 14px;border-radius:999px;
    border:1px solid var(--tmm-border);background:#fff;color:var(--tmm-text2);
    font-size:12px;font-weight:700;cursor:pointer;transition:background .15s,color .15s,border-color .15s,transform .12s;
  }
  .tmm-pill:hover{border-color:var(--tmm-accent);color:var(--tmm-accent);}
  .tmm-pill.is-active{
    background:var(--tmm-accent);color:#fff;border-color:var(--tmm-accent);
    box-shadow:0 2px 8px color-mix(in srgb, var(--tmm-accent) 35%, transparent);
  }
  .tmm-chip-row{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;}
  .tmm-chip{
    display:inline-flex;align-items:center;gap:6px;min-height:28px;padding:0 10px;
    border-radius:999px;background:rgba(123,74,45,.1);color:var(--tmm-accent);
    font-size:11px;font-weight:700;
  }
  .tmm-chip button{
    appearance:none;border:0;background:transparent;color:inherit;cursor:pointer;
    font-size:14px;line-height:1;padding:0;min-width:20px;min-height:20px;
  }
  .tmm-suggest{
    position:absolute;left:0;right:0;top:calc(100% + 4px);z-index:40;
    background:var(--tmm-surface);border:1px solid var(--tmm-border);border-radius:10px;
    box-shadow:0 10px 28px rgba(0,0,0,.12);max-height:220px;overflow:auto;
  }
  .tmm-suggest button{
    display:block;width:100%;text-align:left;appearance:none;border:0;background:transparent;
    padding:10px 12px;min-height:40px;font-size:13px;font-weight:600;color:var(--tmm-text);cursor:pointer;
  }
  .tmm-suggest button:hover,.tmm-suggest button:focus{background:rgba(123,74,45,.08);}
  .tmm-field--grow{flex:2 1 220px;}

  /* Glass paywall */
  .tmm-board-shell{position:relative;overflow:visible;}
  .tmm-board-shell.is-locked .tmm-board-scroll,
  .tmm-board-shell.is-locked .tmm-file-wrap{max-height:min(48vh,420px);overflow:hidden;}
  .tmm-glass-lock{
    position:absolute;left:0;right:0;bottom:0;height:55%;
    display:flex;align-items:flex-end;justify-content:center;padding:20px 16px;
    background:linear-gradient(to bottom,rgba(245,242,238,0),rgba(245,242,238,.35) 28%,rgba(245,242,238,.55));
    -webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
    pointer-events:auto;z-index:8;
  }
  .tmm-board-shell:not(.is-locked) .tmm-glass-lock{display:none;}
  .tmm-glass-lock[hidden]{display:none !important;}
  .tmm-glass-card{
    width:min(100%,380px);text-align:center;padding:18px 16px;border-radius:14px;
    border:1px solid rgba(255,255,255,.45);
    background:rgba(255,255,255,.55);
    -webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);
    box-shadow:0 8px 28px rgba(26,18,8,.12);
  }
  .tmm-glass-card p{margin:0 0 12px;font-weight:700;color:var(--tmm-accent);}
  .tmm-glass-card a{
    display:inline-flex;align-items:center;justify-content:center;min-height:44px;
    padding:0 20px;border-radius:10px;background:var(--tmm-accent);color:#fff;font-weight:800;text-decoration:none;
  }

  /* MLB2026-style Main Board */
  .tmm-sec--board{padding:0;overflow:visible;}
  .tmm-sec--board .tmm-sec-title,
  .tmm-sec--board .tmm-sec-note{padding-left:0;padding-right:0;}
  .tmm-board-scroll{
    overflow-x:auto;overflow-y:visible;-webkit-overflow-scrolling:touch;
    margin:0;padding-bottom:12px;
  }
  .tmm-div-block{
    margin-bottom:16px;min-width:900px;overflow:visible;
    transition:max-height .28s ease;
  }
  .tmm-div-banner{
    display:flex;align-items:center;gap:.55rem;
    background:var(--tmm-accent);color:#fff;
    font-family:'Barlow Condensed',sans-serif;font-size:15px;font-weight:700;letter-spacing:.4px;
    padding:8px 16px;cursor:pointer;user-select:none;
    border-radius:0;
  }
  .tmm-div-banner:focus-visible{outline:2px solid #fff;outline-offset:-2px;}
  .tmm-div-banner .tmm-div-name{text-align:left;flex:1 1 auto;}
  .tmm-div-header{
    background:var(--tmm-accent);color:#fff;
    font-family:'Barlow Condensed',sans-serif;font-size:14px;font-weight:700;letter-spacing:.5px;
    display:grid;align-items:center;padding:8px 16px;cursor:default;user-select:none;
    border-top:1px solid rgba(255,255,255,.22);
  }
  .tmm-div-header:focus-visible{outline:2px solid #fff;outline-offset:-2px;}
  .tmm-grid-main{grid-template-columns:62px 60px 70px 70px 1fr 110px 120px 60px 60px;}
  .tmm-div-lead{display:flex;align-items:center;justify-content:center;}
  .tmm-div-chevron{
    font-size:10px;opacity:.85;display:inline-block;
    transition:transform .2s ease;
  }
  .tmm-div-block.is-collapsed .tmm-div-chevron{transform:rotate(-90deg);}
  .tmm-div-block.is-collapsed .tmm-team-row,
  .tmm-div-block.is-collapsed .tmm-div-body,
  .tmm-div-block.is-collapsed .tmm-div-header{display:none;}
  .tmm-div-name{text-align:center;font-size:15px;letter-spacing:.4px;}
  .tmm-col-label{text-align:center;color:rgba(255,255,255,.88);font-size:11px;white-space:nowrap;}
  .tmm-pm-header{cursor:default;}

  .tmm-team-row{
    display:grid;align-items:center;padding:10px 16px;
    border-bottom:1px solid var(--tmm-border);border-left:4px solid transparent;
    background:var(--tmm-surface);transition:background .12s,border-color .12s,box-shadow .12s;
    position:relative;min-height:56px;cursor:pointer;
    z-index:1;
  }
  .tmm-team-row:hover,
  .tmm-team-row.is-tip-open{z-index:80;}
  .tmm-team-row + .tmm-team-row{border-top:1px solid #e8e2d9;}
  .tmm-team-row:nth-child(even){background:color-mix(in srgb, var(--tmm-surface) 92%, #f0ebe4);}
  .tmm-team-row:hover,.tmm-team-row.is-tip-open{
    background:#F5F5F5;z-index:12;
    box-shadow:inset 0 0 0 1px rgba(123,74,45,.08);
  }
  .tmm-team-row.row-green:hover,.tmm-team-row.row-green.is-tip-open{background:rgba(46,125,50,.08);border-left-color:#2E7D32;}
  .tmm-team-row.row-orange:hover,.tmm-team-row.row-orange.is-tip-open{background:rgba(230,81,0,.08);border-left-color:#E65100;}
  .tmm-team-row.row-cream:hover,.tmm-team-row.row-cream.is-tip-open{background:#F5E6C8;border-left-color:#C4A574;}
  .tmm-team-row.row-grey:hover,.tmm-team-row.row-grey.is-tip-open{background:#EEEEEE;border-left-color:#9E9E9E;}
  .tmm-team-row.is-filtered-out{display:none;}

  .tmm-team-logo-cell{
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    gap:4px;min-width:52px;padding:2px 0;
  }
  .tmm-team-logo{
    width:40px;height:40px;border-radius:6px;background:#1A1208;color:#fff;
    display:flex;align-items:center;justify-content:center;
    font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:11px;
    letter-spacing:.02em;flex-shrink:0;
  }
  .tmm-team-logo-img{
    width:40px;height:48px;border-radius:6px;object-fit:contain;background:#fff;
    flex-shrink:0;display:block;
  }
  .tmm-team-name{
    font-family:'Barlow Condensed',sans-serif;font-size:12px;font-weight:600;
    color:var(--tmm-text);line-height:1.15;text-align:center;max-width:56px;
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;display:block;
  }
  .tmm-team-cell{text-align:center;font-size:13px;}
  .tmm-line{font-weight:600;color:var(--tmm-text);font-variant-numeric:tabular-nums;}
  .tmm-stat{color:var(--tmm-text2);font-variant-numeric:tabular-nums;font-size:12px;}
  .tmm-misc{
    text-align:center;font-size:13px;color:var(--tmm-text);font-weight:600;
    padding:0 6px;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }
  .tmm-mrt{text-align:center;}
  .tmm-mrt-core{font-size:12px;color:var(--tmm-text2);font-variant-numeric:tabular-nums;}

  /* Glowing conviction badges */
  .tmm-conv-ring{
    display:inline-flex;align-items:center;justify-content:center;
    width:44px;height:44px;min-width:44px;min-height:44px;
    border-radius:50%;background:#9E9E9E;color:#fff;
    font-weight:700;font-size:14px;line-height:1;
    font-family:'Barlow Condensed',sans-serif;margin:0 auto;
    box-shadow:0 0 0 0 transparent;transition:box-shadow .15s,transform .15s;
  }
  .tmm-conv-ring.is-pos{
    background:linear-gradient(145deg,#1B5E20,#43A047);
    box-shadow:0 0 0 3px rgba(67,160,71,.22),0 0 14px rgba(46,125,50,.45);
  }
  .tmm-conv-ring.is-neg{
    background:linear-gradient(145deg,#7f0000,#C62828);
    box-shadow:0 0 0 3px rgba(198,40,40,.22),0 0 14px rgba(183,28,28,.45);
  }
  .tmm-conv-ring.is-neu{background:#9E9E9E;box-shadow:0 0 0 2px rgba(158,158,158,.25);}
  .tmm-team-row:hover .tmm-conv-ring.is-pos,
  .tmm-team-row:hover .tmm-conv-ring.is-neg{transform:scale(1.06);}

  /* Hover template stays in-row but hidden — rendered via body portal (.tmm-hover-float) */
  .tmm-hover-card{display:none !important;}
  .tmm-hover-float{
    display:none;position:fixed;z-index:10050;left:0;top:0;
    min-width:220px;max-width:min(280px,calc(100vw - 24px));
    padding:12px;border-radius:12px;border:1px solid var(--tmm-border, #D6CCBF);
    background:rgba(255,255,255,.98);
    -webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);
    box-shadow:0 16px 40px rgba(0,0,0,.22);pointer-events:none;
    color:#1A1208;font-family:'Barlow',sans-serif;
  }
  .tmm-hover-float.is-on{display:block;}
  .tmm-hover-float:not(.is-on){display:none!important;visibility:hidden!important;}
  .tmm-hover-float.is-dark{
    background:rgba(28,28,28,.98);color:#F2F2F2;border-color:#444;
  }
  .tmm-hover-float h4{
    margin:0 0 6px;font-family:'Barlow Condensed',sans-serif;font-size:15px;font-weight:700;
  }
  .tmm-hover-float p{margin:0 0 8px;font-size:11px;color:#5C4A30;line-height:1.35;}
  .tmm-hover-float.is-dark p{color:#B0A090;}
  .tmm-hover-float .tmm-spark{width:100%;height:42px;display:block;}
  .tmm-hover-float .tmm-hover-stats{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;}
  .tmm-hover-float .tmm-hover-stats span{
    font-size:10px;font-weight:700;padding:4px 7px;border-radius:6px;
    background:rgba(123,74,45,.08);color:#5C4A30;
  }
  .tmm-hover-float.is-dark .tmm-hover-stats span{background:rgba(255,255,255,.08);color:#B0A090;}

  /* Density */
  .tmm-page.is-compact .tmm-team-row{padding:6px 12px;min-height:44px;}
  .tmm-page.is-compact .tmm-team-logo-img{width:32px;height:38px;}
  .tmm-page.is-compact .tmm-team-logo{width:32px;height:32px;font-size:10px;}
  .tmm-page.is-compact .tmm-conv-ring{width:36px;height:36px;min-width:36px;min-height:36px;font-size:12px;}
  .tmm-page.is-compact .tmm-misc,.tmm-page.is-compact .tmm-stat{font-size:11px;}

  /* Dark theme */
  .tmm-page.is-dark{
    --tmm-bg:#121212;--tmm-surface:#1C1C1C;--tmm-border:#333;--tmm-text:#F2F2F2;--tmm-text2:#B0A090;
  }
  .tmm-page.is-dark .tmm-flank,
  .tmm-page.is-dark .tmm-sec,
  .tmm-page.is-dark .tmm-card,
  .tmm-page.is-dark .tmm-qual-scroll,
  .tmm-page.is-dark .tmm-live-search input,
  .tmm-page.is-dark .tmm-field input,
  .tmm-page.is-dark .tmm-field select,
  .tmm-page.is-dark .tmm-pill,
  .tmm-page.is-dark .tmm-suggest,
  .tmm-page.is-dark .tmm-file-table th{background:#1C1C1C;color:var(--tmm-text);}
  .tmm-page.is-dark .tmm-tools .tmm-sport-sel,
  .tmm-page.is-dark .tmm-tools .tmm-date-sel{
    background-color:transparent !important;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath fill='%23B0A090' d='M0 0l5 6 5-6z'/%3E%3C/svg%3E") !important;
    background-repeat:no-repeat !important;
    background-position:right 10px center !important;
    background-size:10px 6px !important;
    color:var(--tmm-text) !important;
    border:0 !important;
  }
  .tmm-page.is-dark .tmm-slate,
  .tmm-page.is-dark .tmm-prefs{background:#1C1C1C;border-color:#444;}
  .tmm-page.is-dark .tmm-slate-rule,
  .tmm-page.is-dark .tmm-pref-btn{border-color:#444;}
  .tmm-page.is-dark .tmm-pref-btn:hover{background:rgba(255,255,255,.05);}
  .tmm-page.is-dark .tmm-pref-btn[aria-pressed="true"]{background:var(--tmm-accent);color:#fff;}
  .tmm-page.is-dark .tmm-team-row{background:#1C1C1C;}
  .tmm-page.is-dark .tmm-team-row:nth-child(even){background:#222;}
  .tmm-page.is-dark .tmm-team-row:hover,.tmm-page.is-dark .tmm-team-row.is-tip-open{background:#2A2A2A;}
  .tmm-page.is-dark .tmm-team-logo-img{background:#111;}
  .tmm-page.is-dark .tmm-card-line span{background:#2A2A2A;}
  .tmm-page.is-dark .tmm-smoves-count{background:#222;border-color:#444;}
  .tmm-page.is-dark .tmm-smoves-count:hover{background:#2A2A2A;}
  .tmm-page.is-dark .tmm-smoves-count.is-ugly{background:#111;border-color:#555;}
  .tmm-page.is-dark .tmm-smoves-hook{
    background:linear-gradient(180deg,#1A2836 0%,#1C1C1C 100%);border-color:#3A5A7A;
  }
  .tmm-page.is-dark .tmm-qual-surface{border-color:#444;background:#1C1C1C;box-shadow:none;}
  .tmm-page.is-dark .tmm-qual-scroll{border-color:#444;}
  .tmm-page.is-dark .tmm-qual-surface .tmm-team-row.tmm-grid-qual:nth-child(even){background:rgba(255,255,255,.03);}
  .tmm-page.is-dark .tmm-qual-mute{color:rgba(255,255,255,.28);}
  .tmm-page.is-dark .tmm-qual-metric{background:rgba(255,255,255,.06);}
  .tmm-page.is-dark .tmm-qual-logo.is-fallback{background:#2A2A2A;}
  .tmm-page.is-dark .tmm-wd-head--good{background:rgba(46,125,50,.18);border-color:#2E7D32;color:#A5D6A7;}
  .tmm-page.is-dark .tmm-wd-head--bad{background:rgba(230,81,0,.16);border-color:#E65100;color:#FFB74D;}
  .tmm-page.is-dark .tmm-wd-head--misc{background:rgba(141,110,99,.16);border-color:#8D6E63;color:#D7CCC8;}
  .tmm-page.is-dark .tmm-qs-seg{border-color:rgba(255,255,255,.2);}
  .tmm-page.is-dark .tmm-qs-btn{border-right-color:rgba(255,255,255,.12);}
  .tmm-page.is-dark .tmm-glass-lock{
    background:linear-gradient(to bottom,rgba(18,18,18,0),rgba(18,18,18,.45) 28%,rgba(18,18,18,.72));
  }
  .tmm-page.is-dark .tmm-glass-card{
    background:rgba(28,28,28,.62);border-color:rgba(255,255,255,.12);color:var(--tmm-text);
  }
  .tmm-page.is-dark .tmm-foot{color:#8A7560;}

  @media (max-width:767px){
    .tmm-header-row{grid-template-columns:1fr;text-align:center;padding:12px;}
    .tmm-h-left,.tmm-h-right{align-items:center;}
    .tmm-h-tags{justify-content:center;}
    .tmm-h-date{font-size:18px;}
    .tmm-flank{padding:12px;flex-direction:column;align-items:stretch;}
    .tmm-tools{margin-left:0;width:100%;justify-content:stretch;gap:8px;}
    .tmm-slate{flex:1 1 auto;width:100%;}
    .tmm-slate-cell{flex:1 1 0;}
    .tmm-tools .tmm-sport-sel,
    .tmm-tools .tmm-date-sel{max-width:none;min-width:0;width:100%;}
    .tmm-prefs{width:100%;}
    .tmm-pref-btn{flex:1 1 50%;min-width:0;}
    .tmm-field{flex:1 1 100%;}
    .tmm-btn{width:100%;}
    .tmm-tabs{width:100%;gap:6px;}
    .tmm-tab{flex:1 1 calc(33.33% - 6px);justify-content:center;padding:8px 10px;font-size:11px;}
    .tmm-tab span.tmm-tab-label{display:none;}
    .tmm-tab span.tmm-tab-short{display:inline;}
    .tmm-board-toolbar{flex-direction:column;}
    .tmm-live-search{max-width:none;width:100%;}
    .tmm-pill{min-height:40px;}
    .tmm-side-seg{min-height:40px;}
    .tmm-side-btn{min-height:40px;min-width:48px;}
    .tmm-grid-main{grid-template-columns:52px 52px 58px 58px minmax(72px,1fr) 88px 92px 48px 48px;font-size:12px;}
    .tmm-div-header{padding:6px 10px;}
    .tmm-div-banner{padding:6px 10px;font-size:13px;min-height:44px;}
    .tmm-team-row{padding:8px 10px;}
    .tmm-div-name{font-size:13px;}
    .tmm-col-label{font-size:9px;}
    .tmm-team-logo{width:36px;height:36px;font-size:10px;}
    .tmm-conv-ring{width:40px;height:40px;min-width:40px;min-height:40px;font-size:13px;}
    .tmm-misc{font-size:11px;}
  }
  @media (min-width:768px){
    .tmm-tab span.tmm-tab-short{display:none;}
  }
  @media (max-width:767px){
    .tmm-hover-float.is-on{max-width:calc(100vw - 24px);width:calc(100vw - 24px)!important;left:12px!important;}
  }

  /* Classic Excel Main — Team | MRT | One Loss | Two Loss | Type | The Good | Line | Avg Line | Avg LDiff | YTD | Play */
  .tmm-grid-universal{
    grid-template-columns:62px 56px 56px 56px 48px minmax(88px,1.15fr) 52px 56px 56px 52px 62px;
    min-width:900px;
  }
  .tmm-col-label--stack{
    display:inline-flex;flex-direction:column;align-items:center;justify-content:center;
    gap:0;line-height:1.05;white-space:normal;font-size:10px;padding:2px 0;
  }
  .tmm-col-label--stack > span{display:block;}
  .tmm-loss-cell{display:flex;align-items:center;justify-content:center;padding:2px 0;}
  .tmm-loss-circle{
    width:40px;height:40px;min-width:40px;min-height:40px;border-radius:50%;
    border:2px solid #1A1208;background:transparent;color:#1A1208;
    display:inline-flex;align-items:center;justify-content:center;
    font-family:'Barlow Condensed',sans-serif;font-weight:700;font-size:12px;
    font-variant-numeric:tabular-nums;line-height:1;
  }
  .tmm-loss-circle.is-empty{border-color:#1A1208;opacity:.85;}
  .tmm-loss-circle span{display:block;transform:translateY(.5px);}
  .tmm-helmet-cell{
    display:flex;align-items:center;justify-content:center;min-width:44px;min-height:44px;padding:2px 0;
  }
  .tmm-helmet-img{
    width:36px;height:44px;object-fit:contain;border-radius:4px;background:#fff;display:block;
  }
  .tmm-helmet-fallback{width:36px;height:36px;font-size:10px;}
  .tmm-helmet-empty{opacity:.45;}
  .tmm-qual-foe{display:flex;align-items:center;justify-content:center;}
  .tmm-qual-play{display:flex;align-items:center;justify-content:center;}
  .tmm-page.is-dark .tmm-loss-circle{border-color:#F2F2F2;color:#F2F2F2;}
  .tmm-cell-edit{
    text-align:center;font-size:12px;font-weight:600;color:var(--tmm-text);
    padding:4px 6px;min-width:0;
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }
  .tmm-funnel-wrap{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:4px;}
  .tmm-funnel-btn{
    appearance:none;border:0;background:rgba(255,255,255,.18);color:#fff;
    width:22px;height:22px;min-width:22px;border-radius:4px;cursor:pointer;
    display:inline-flex;align-items:center;justify-content:center;padding:0;font-size:11px;line-height:1;
  }
  .tmm-funnel-btn.is-on{background:#fff;color:var(--tmm-accent);}
  .tmm-funnel-menu{
    position:absolute;top:calc(100% + 6px);left:50%;transform:translateX(-50%);z-index:60;
    min-width:180px;max-width:min(260px,80vw);max-height:240px;overflow:auto;
    background:var(--tmm-surface);color:var(--tmm-text);border:1px solid var(--tmm-border);
    border-radius:10px;box-shadow:0 12px 28px rgba(0,0,0,.16);padding:8px;
  }
  .tmm-funnel-menu button{
    display:block;width:100%;text-align:left;appearance:none;border:0;background:transparent;
    padding:8px 10px;min-height:40px;font-size:12px;font-weight:600;cursor:pointer;border-radius:6px;
    color:var(--tmm-text);
  }
  .tmm-funnel-menu button:hover{background:rgba(123,74,45,.08);}
  .tmm-funnel-menu button.is-active{
    background:var(--tmm-accent);color:#fff;
  }
  .tmm-funnel-menu .tmm-funnel-actions{display:flex;gap:6px;margin-bottom:6px;}
  .tmm-funnel-menu .tmm-funnel-actions button{
    flex:1;min-height:36px;background:rgba(123,74,45,.08);font-size:11px;
  }
  .tmm-funnel-menu .tmm-funnel-actions button.is-active{background:rgba(123,74,45,.08);color:var(--tmm-text);}

  /* Matchup conviction cards — Edge · Rhythm · Collision */
  .tmm-matchup-rail{display:grid;gap:16px;}
  .tmm-mc{
    border:1px solid var(--tmm-border);border-radius:14px;overflow:hidden;background:var(--tmm-surface);
    max-width:760px;margin:0 auto;width:100%;
    box-shadow:0 4px 18px rgba(26,18,8,.06);
    transition:box-shadow .2s ease,border-color .2s ease;
  }
  .tmm-mc:hover{box-shadow:0 8px 24px rgba(26,18,8,.1);}
  .tmm-mc.has-collision{border-color:color-mix(in srgb, var(--tmm-accent) 55%, var(--tmm-border));}
  .tmm-mc-collision{
    display:flex;flex-wrap:wrap;align-items:center;gap:8px 12px;
    padding:10px 14px;min-height:44px;
    background:rgba(123,74,45,.06);border-bottom:1px solid var(--tmm-border);
    font-size:12px;font-weight:700;color:var(--tmm-text2);
  }
  .tmm-mc-collision.is-on{
    background:color-mix(in srgb, var(--tmm-accent) 14%, #fff);
    color:var(--tmm-text);
  }
  .tmm-mc-collision-kicker{
    display:inline-flex;align-items:center;min-height:28px;padding:0 10px;
    border-radius:999px;font-size:10px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    background:rgba(0,0,0,.06);color:var(--tmm-text2);
  }
  .tmm-mc-collision.is-on .tmm-mc-collision-kicker{
    background:var(--tmm-accent);color:#fff;
  }
  .tmm-mc-collision-text{flex:1 1 140px;min-width:0;line-height:1.35;}
  .tmm-mc.is-lean-away{border-color:color-mix(in srgb, #1B5E20 35%, var(--tmm-border));}
  .tmm-mc.is-lean-home{border-color:color-mix(in srgb, var(--tmm-accent) 40%, var(--tmm-border));}
  .tmm-mc-head{
    display:grid;grid-template-columns:1fr auto 1fr;gap:10px;align-items:center;
    padding:14px;border-bottom:1px solid var(--tmm-border);
    background:linear-gradient(180deg,rgba(123,74,45,.04),transparent);
  }
  .tmm-mc-side{
    appearance:none;border:1.5px solid transparent;background:transparent;cursor:pointer;
    display:flex;align-items:center;gap:8px;min-width:0;min-height:56px;padding:6px 8px;border-radius:12px;
    color:inherit;text-align:left;transition:background .15s,border-color .15s,transform .15s;
  }
  .tmm-mc-side.is-home{flex-direction:row-reverse;text-align:right;}
  .tmm-mc-side:hover{background:rgba(123,74,45,.06);border-color:rgba(123,74,45,.18);}
  .tmm-mc-side.is-picked{
    background:color-mix(in srgb, var(--tmm-accent) 12%, #fff);
    border-color:var(--tmm-accent);
    transform:translateY(-1px);
  }
  .tmm-mc-side img{width:44px;height:52px;object-fit:contain;border-radius:8px;background:#fff;flex-shrink:0;}
  .tmm-mc-name{font-family:'Barlow Condensed',sans-serif;font-size:18px;font-weight:700;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
  .tmm-mc-line{font-size:12px;font-weight:700;color:var(--tmm-text2);font-variant-numeric:tabular-nums;}
  .tmm-mc-vs{text-align:center;max-width:180px;}
  .tmm-mc-lean{
    display:inline-flex;align-items:center;justify-content:center;min-height:28px;padding:0 10px;
    border-radius:999px;background:var(--tmm-accent);color:#fff;font-size:11px;font-weight:800;
    letter-spacing:.03em;margin-bottom:6px;
  }
  .tmm-mc.is-lean-even .tmm-mc-lean{background:#9E9E9E;}
  .tmm-mc.is-lean-away .tmm-mc-lean{background:#1B5E20;}
  .tmm-mc-vs-line{font-size:11px;font-weight:700;color:var(--tmm-text2);line-height:1.3;}
  .tmm-mc-stats{display:grid;gap:0;}
  .tmm-mc-row{
    display:grid;grid-template-columns:1fr minmax(88px,120px) 1fr;gap:8px;align-items:center;
    padding:10px 14px;border-bottom:1px solid rgba(214,204,191,.5);font-variant-numeric:tabular-nums;
  }
  .tmm-mc-val{text-align:center;font-size:14px;font-weight:700;color:var(--tmm-text);}
  .tmm-mc-val.is-win{color:#1B5E20;}
  .tmm-mc-mid{display:flex;flex-direction:column;align-items:center;gap:4px;}
  .tmm-mc-lab{font-size:10px;color:var(--tmm-text2);font-weight:700;letter-spacing:.05em;text-transform:uppercase;}
  .tmm-mc-meter{
    width:100%;height:5px;border-radius:999px;background:rgba(123,74,45,.12);overflow:hidden;
  }
  .tmm-mc-meter i{
    display:block;height:100%;border-radius:inherit;
    background:linear-gradient(90deg,#1B5E20,var(--tmm-accent));
  }
  .tmm-mc-row.is-edge-away{background:linear-gradient(90deg,rgba(27,94,32,.08),transparent 55%);}
  .tmm-mc-row.is-edge-home{background:linear-gradient(270deg,rgba(123,74,45,.1),transparent 55%);}
  .tmm-mc-more-stats{
    appearance:none;display:block;width:100%;min-height:44px;padding:0 14px;
    border:0;border-bottom:1px solid rgba(214,204,191,.5);
    background:rgba(123,74,45,.05);color:var(--tmm-accent);
    font-size:12px;font-weight:800;cursor:pointer;text-align:center;
  }
  .tmm-mc-more-stats:hover{background:rgba(123,74,45,.1);}
  .tmm-mc-stats-more[hidden]{display:none!important;}
  .tmm-mc-rhythm{
    display:inline-flex;align-items:center;min-height:22px;padding:0 8px;margin-top:2px;
    border-radius:999px;font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;
    background:rgba(0,0,0,.06);color:var(--tmm-text2);width:fit-content;
  }
  .tmm-mc-empty-rhythm{padding:8px 10px;}
  .tmm-mc-active-row.is-hot .tmm-mc-rhythm{background:rgba(27,94,32,.14);color:#1B5E20;}
  .tmm-mc-active-row.is-cold .tmm-mc-rhythm{background:rgba(183,28,28,.12);color:#B71C1C;}
  .tmm-mc-active-row.is-mid .tmm-mc-rhythm{background:rgba(123,74,45,.12);color:var(--tmm-accent);}
  .tmm-page.is-dark .tmm-mc-collision{background:rgba(255,255,255,.04);}
  .tmm-page.is-dark .tmm-mc-collision.is-on{background:color-mix(in srgb, var(--tmm-accent) 28%, #1a1a1a);}
  .tmm-page.is-dark .tmm-mc-more-stats{background:rgba(255,255,255,.04);color:#fff;}
  .tmm-mc-conv{
    display:grid;grid-template-columns:1fr minmax(140px,1.2fr) 1fr;gap:10px;align-items:center;
    padding:14px;background:rgba(123,74,45,.04);border-bottom:1px solid var(--tmm-border);
  }
  .tmm-mc-conv-side{display:flex;flex-direction:column;align-items:center;gap:6px;}
  .tmm-mc-conv-name{font-size:11px;font-weight:700;color:var(--tmm-text2);}
  .tmm-mc-tug-wrap{display:flex;flex-direction:column;align-items:center;gap:6px;}
  .tmm-mc-tug{
    position:relative;width:100%;height:10px;border-radius:999px;
    background:linear-gradient(90deg,#1B5E20 0%,#9E9E9E 50%,var(--tmm-accent) 100%);
    box-shadow:inset 0 1px 2px rgba(0,0,0,.12);
  }
  .tmm-mc-tug i{
    position:absolute;top:50%;width:16px;height:16px;margin:-8px 0 0 -8px;border-radius:50%;
    background:#fff;border:2px solid #1A1208;box-shadow:0 2px 6px rgba(0,0,0,.2);
    transition:left .35s ease;
  }
  .tmm-mc-tug-ends{
    width:100%;display:flex;justify-content:space-between;
    font-size:10px;font-weight:700;color:var(--tmm-text2);letter-spacing:.04em;text-transform:uppercase;
  }
  .tmm-mc-streaks{
    background:#F3E6D4;border-top:1px solid #E0C9A8;padding:12px;
    max-height:168px;overflow:hidden;position:relative;transition:max-height .3s ease;
  }
  .tmm-mc.is-expanded .tmm-mc-streaks{max-height:720px;}
  .tmm-mc:not(.is-expanded) .tmm-mc-streaks::after{
    content:"";position:absolute;left:0;right:0;bottom:0;height:56px;pointer-events:none;
    background:linear-gradient(to bottom,rgba(243,230,212,0),rgba(243,230,212,.95));
  }
  .tmm-mc.is-expanded .tmm-mc-streaks::after{display:none;}
  .tmm-mc-peek{
    appearance:none;display:block;width:100%;margin-top:8px;min-height:40px;
    border:1px dashed #C4A574;border-radius:8px;background:rgba(255,255,255,.55);
    font-size:12px;font-weight:700;color:#5C4A30;cursor:pointer;
  }
  .tmm-mc.is-expanded .tmm-mc-peek{border-style:solid;}
  .tmm-mc-streaks-bar{
    display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:space-between;margin-bottom:10px;
  }
  .tmm-mc-tabs{display:inline-flex;border:1px solid #C4A574;border-radius:10px;overflow:hidden;background:#fff;}
  .tmm-mc-tabs button{
    appearance:none;min-height:40px;padding:0 12px;border:0;border-right:1px solid #C4A574;
    background:transparent;font-size:12px;font-weight:700;cursor:pointer;color:#5C4A30;
  }
  .tmm-mc-tabs button:last-child{border-right:0;}
  .tmm-mc-tabs button.is-active{background:var(--tmm-accent);color:#fff;}
  .tmm-mc-expand{
    appearance:none;min-height:40px;padding:0 14px;border-radius:10px;border:1px solid #C4A574;
    background:#fff;font-size:12px;font-weight:700;cursor:pointer;color:#5C4A30;
  }
  .tmm-mc-actives{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
  .tmm-mc-actives[data-focus="away"],
  .tmm-mc-actives[data-focus="home"]{grid-template-columns:1fr;}
  .tmm-mc-panel-title{
    font-size:10px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    color:#8A7560;margin-bottom:6px;
  }
  .tmm-mc-active-row{
    appearance:none;width:100%;display:grid;grid-template-columns:56px 1fr;gap:8px;align-items:start;
    text-align:left;font-size:12px;padding:8px;margin:0 0 6px;border-radius:10px;
    border:1px solid transparent;background:rgba(255,255,255,.45);color:inherit;cursor:pointer;
    transition:border-color .15s,background .15s,transform .12s;
  }
  .tmm-mc-active-row:hover{border-color:rgba(123,74,45,.25);background:#fff;}
  .tmm-mc-active-row.is-pinned{
    border-color:var(--tmm-accent);background:#fff;
    box-shadow:0 2px 10px rgba(123,74,45,.15);transform:translateY(-1px);
  }
  .tmm-mc-active-row.is-hot .tmm-mc-active-wl{background:#E8F5E9;color:#1B5E20;}
  .tmm-mc-active-row.is-cold .tmm-mc-active-wl{background:#FFEBEE;color:#C62828;}
  .tmm-mc-active-row.is-mid .tmm-mc-active-wl{background:#FFF8E1;color:#E65100;}
  .tmm-mc-active-wl{
    display:inline-flex;align-items:center;justify-content:center;min-height:32px;padding:4px 6px;
    border-radius:8px;font-weight:800;font-variant-numeric:tabular-nums;font-size:12px;
  }
  .tmm-mc-active-body{display:flex;flex-direction:column;gap:2px;min-width:0;}
  .tmm-mc-active-lab{font-weight:600;line-height:1.3;}
  .tmm-mc-active-row .avg{display:none;font-size:10px;color:#8A7560;}
  .tmm-mc.is-expanded .tmm-mc-active-row .avg{display:block;}
  .tmm-board-shell.is-premium-overall{
    min-height:0;max-height:120px;overflow:hidden;opacity:.35;pointer-events:none;
  }
  .tmm-board-shell.is-premium-overall .tmm-file-wrap{max-height:120px;overflow:hidden;}
  .tmm-premium-gate{
    margin-top:4px;display:flex;justify-content:center;padding:8px 0 4px;
  }
  .tmm-premium-gate[hidden]{display:none!important;}
  .tmm-premium-card{width:min(100%,420px);margin:0 auto;}
  .tmm-premium-kicker{
    margin:0 0 6px!important;font-size:11px;font-weight:800;letter-spacing:.06em;
    text-transform:uppercase;color:var(--tmm-text2)!important;
  }
  @media (max-width:767px){
    .tmm-premium-gate{padding:4px 0 8px;}
    .tmm-premium-card{width:100%;}
  }
  .tmm-page.is-dark .tmm-mc-streaks{background:#2A2218;border-color:#3A3020;}
  .tmm-page.is-dark .tmm-mc:not(.is-expanded) .tmm-mc-streaks::after{
    background:linear-gradient(to bottom,rgba(42,34,24,0),rgba(42,34,24,.95));
  }
  .tmm-page.is-dark .tmm-mc-tabs,
  .tmm-page.is-dark .tmm-mc-expand,
  .tmm-page.is-dark .tmm-mc-peek,
  .tmm-page.is-dark .tmm-mc-active-row{background:#1C1C1C;color:var(--tmm-text);border-color:#444;}
  .tmm-page.is-dark .tmm-mc-tabs button{border-color:#444;color:var(--tmm-text);}
  .tmm-page.is-dark .tmm-mc-side.is-picked{background:rgba(255,255,255,.06);}
  .tmm-page.is-dark .tmm-mc-row.is-edge-away{background:linear-gradient(90deg,rgba(67,160,71,.15),transparent 55%);}
  .tmm-page.is-dark .tmm-mc-row.is-edge-home{background:linear-gradient(270deg,rgba(123,74,45,.2),transparent 55%);}

  @media (max-width:767px){
    .tmm-grid-universal{
      grid-template-columns:52px 44px 44px 44px 40px minmax(64px,1fr) 44px 48px 48px 44px 52px;
      font-size:11px;min-width:780px;
    }
    .tmm-loss-circle{width:34px;height:34px;min-width:34px;min-height:34px;font-size:10px;}
    .tmm-mc-actives{grid-template-columns:1fr;}
    .tmm-mc-collision{padding:10px 12px;gap:6px 8px;align-items:flex-start;}
    .tmm-mc-collision-kicker{min-height:28px;}
    .tmm-mc-collision-text{flex:1 1 100%;font-size:12px;word-break:break-word;}
    .tmm-mc-head{grid-template-columns:1fr;text-align:center;gap:8px;padding:12px;}
    .tmm-mc-side,.tmm-mc-side.is-home{flex-direction:column;justify-content:center;text-align:center;min-height:52px;width:100%;}
    .tmm-mc-name{white-space:normal;font-size:16px;line-height:1.15;}
    .tmm-mc-lean{max-width:100%;white-space:normal;line-height:1.25;padding:4px 10px;min-height:32px;}
    .tmm-mc-vs{max-width:none;width:100%;}
    .tmm-mc-conv{grid-template-columns:1fr;gap:12px;padding:12px;}
    .tmm-mc-tug-wrap{order:-1;width:100%;}
    .tmm-mc-more-stats{min-height:44px;font-size:12px;-webkit-tap-highlight-color:transparent;}
    .tmm-mc-rhythm{min-height:24px;margin-top:4px;}
    .tmm-mc-tabs{width:100%;}
    .tmm-mc-tabs button{flex:1 1 0;min-width:0;padding:0 8px;font-size:11px;min-height:44px;}
    .tmm-mc-expand{width:100%;min-height:44px;}
    .tmm-mc-row{grid-template-columns:1fr minmax(64px,88px) 1fr;padding:8px 10px;gap:6px;}
    .tmm-mc-val{font-size:13px;}
    .tmm-mc-lab{font-size:9px;text-align:center;line-height:1.2;}
  }
  @media (max-width:389px){
    .tmm-mc-collision{padding:8px 10px;}
    .tmm-mc-row{grid-template-columns:minmax(0,1fr) minmax(56px,72px) minmax(0,1fr);}
    .tmm-mc-side img{width:40px;height:48px;}
  }
</style>
