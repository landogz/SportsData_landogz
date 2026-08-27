<style>
  .tmc-page{
    font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
    background:#060e1c;color:#fff;min-height:70vh;
    padding:32px 20px 48px;margin:0 -15px;
    -webkit-user-select:none;user-select:none;
    -webkit-touch-callout:none;
    -webkit-tap-highlight-color:transparent;
  }
  .tmc-page *,.tmc-page *::before,.tmc-page *::after{
    box-sizing:border-box;
    -webkit-user-select:none;user-select:none;
  }
  .tmc-page img,.tmc-page svg{
    -webkit-user-drag:none;user-drag:none;
    pointer-events:none;
  }
  .tmc-page .tmc-sport-tab,
  .tmc-page button,
  .tmc-page a,
  .tmc-page input,
  .tmc-page select,
  .tmc-page .tmc-role,
  .tmc-page .tmc-lock-btn{
    pointer-events:auto;
  }
  .tmc-copy-shield{
    position:fixed;inset:0;z-index:2147483000;
    background:rgba(6,14,28,.92);color:#fff;
    display:none;align-items:center;justify-content:center;
    text-align:center;padding:24px;font-weight:700;letter-spacing:.04em;
    -webkit-user-select:none;user-select:none;
  }
  .tmc-copy-shield.is-on{display:flex;}
  .tmc-copy-shield-title{font-size:18px;margin-bottom:8px;}
  .tmc-copy-shield-sub{font-size:12px;opacity:.7;font-weight:600;}
  .tmc-page.is-shielded .tmc-container{filter:blur(8px);}
  .tmc-container{max-width:780px;margin:0 auto;}

  .tmc-preview-badge{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(232,93,36,.15);border:1px solid rgba(232,93,36,.4);
    border-radius:20px;padding:6px 14px;font-size:11px;font-weight:600;
    color:#e85d24;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:20px;
  }
  .tmc-preview-badge::before{
    content:'';width:6px;height:6px;border-radius:50%;background:#e85d24;
    animation:tmcBlink 1.5s ease-in-out infinite;
  }
  @keyframes tmcBlink{0%,100%{opacity:1}50%{opacity:.3}}

  .tmc-master-header{
    background:#0a1628;border-radius:16px;overflow:hidden;
    border:1.5px solid #1e3a5f;margin-bottom:14px;
    box-shadow:0 8px 40px rgba(0,0,0,.4);
  }
  .tmc-header-inner{
    display:flex;align-items:center;justify-content:space-between;
    padding:18px 28px;background:#0d1f3c;border-bottom:2px solid #e85d24;
    gap:16px;flex-wrap:wrap;
  }
  .tmc-brand-left{display:flex;align-items:center;gap:16px;}
  .tmc-shield-svg{width:56px;height:56px;flex-shrink:0;}
  .tmc-brand-text h1{font-size:24px;font-weight:800;color:#fff;letter-spacing:.3px;line-height:1.1;margin:0;}
  .tmc-brand-text .tmc-sub{
    font-size:11px;color:#e85d24;font-weight:600;letter-spacing:2px;
    text-transform:uppercase;margin-top:3px;
  }
  .tmc-stopwatch{
    display:flex;align-items:center;gap:10px;background:#e85d24;
    border-radius:12px;padding:10px 20px;flex-shrink:0;
  }
  .tmc-stopwatch .tmc-num{font-size:36px;font-weight:900;color:#fff;line-height:1;}
  .tmc-stopwatch .tmc-mins{font-size:11px;color:rgba(255,255,255,.85);font-weight:700;letter-spacing:1.5px;text-transform:uppercase;line-height:1.3;}
  .tmc-header-stats{display:flex;gap:0;background:#0d1f3c;flex-wrap:wrap;}
  .tmc-hstat{padding:12px 28px;border-right:1px solid #1e3a5f;flex:1;min-width:140px;}
  .tmc-hstat:last-child{border-right:none;}
  .tmc-hstat .tmc-hl{font-size:11px;color:rgba(255,255,255,.45);letter-spacing:.8px;margin-bottom:4px;}
  .tmc-hstat .tmc-hv{font-size:16px;font-weight:700;color:#fff;}
  .tmc-hstat .tmc-hv.pos{color:#3ecf6a;}

  .tmc-sec-lbl{
    font-size:10px;font-weight:600;color:rgba(255,255,255,.3);
    letter-spacing:2px;text-transform:uppercase;margin:20px 0 8px 2px;
  }

  .tmc-sport-nav{display:grid;grid-template-columns:repeat(6,1fr);gap:8px;margin-bottom:14px;}
  @media (max-width:600px){.tmc-sport-nav{grid-template-columns:repeat(3,1fr);}}
  .tmc-sport-tab{
    background:#0a1628;border:1.5px solid #1e3a5f;border-radius:12px;
    padding:12px 6px;cursor:pointer;text-align:center;
    transition:border-color .2s,background .2s;
    display:flex;flex-direction:column;align-items:center;gap:6px;user-select:none;
    color:inherit;text-decoration:none;width:100%;
  }
  .tmc-sport-tab:hover{border-color:rgba(232,93,36,.6);color:#fff;}
  .tmc-sport-tab.active{border-color:#e85d24;background:#12243d;}
  .tmc-sport-tab:disabled{opacity:.7;cursor:wait;}
  .tmc-sport-tab .tmc-s-icon{
    width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px;
  }
  .tmc-sport-tab .tmc-s-name{font-size:12px;font-weight:700;color:#fff;letter-spacing:.5px;}
  .tmc-sport-tab .tmc-s-rec{font-size:10px;color:rgba(255,255,255,.4);line-height:1.3;}
  .tmc-sport-tab.active .tmc-s-rec{color:#3ecf6a;}

  .tmc-scoreboard{
    background:#0a1628;border-radius:14px;border:1.5px solid #1e3a5f;overflow:hidden;margin-bottom:14px;
  }
  .tmc-sb-header{
    display:flex;align-items:center;justify-content:space-between;
    padding:14px 22px;background:#0d1f3c;border-bottom:1px solid #1e3a5f;
  }
  .tmc-sb-title{font-size:14px;font-weight:700;color:#fff;display:flex;align-items:center;gap:10px;}
  .tmc-live-dot{width:8px;height:8px;border-radius:50%;background:#3ecf6a;animation:tmcBlink 1.5s ease-in-out infinite;flex-shrink:0;}
  .tmc-sb-date{font-size:12px;color:rgba(255,255,255,.4);}
  .tmc-sb-date-wrap{display:flex;align-items:center;}
  .tmc-date-select{
    min-height:40px;border-radius:10px;border:1px solid #1e3a5f;background:#071222;color:#fff;
    padding:0 12px;font-weight:700;font-size:12px;max-width:160px;
  }
  .tmc-sr-only{
    position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0;
  }
  .tmc-sb-row{display:grid;grid-template-columns:1fr 1fr 1fr;border-bottom:1px solid #1e3a5f;}
  .tmc-sb-row:last-child{border-bottom:none;}
  .tmc-sb-row-label{
    grid-column:1 / -1;padding:8px 22px 4px;font-size:10px;font-weight:600;
    color:rgba(255,255,255,.25);letter-spacing:1.5px;text-transform:uppercase;
    border-bottom:1px solid rgba(255,255,255,.04);background:rgba(255,255,255,.02);
  }
  .tmc-sb-cell{padding:16px 22px;text-align:center;border-right:1px solid #1e3a5f;}
  .tmc-sb-cell:last-child{border-right:none;}
  .tmc-cell-lbl{font-size:10px;color:rgba(255,255,255,.4);letter-spacing:1px;text-transform:uppercase;margin-bottom:6px;}
  .tmc-cell-val{font-size:30px;font-weight:900;line-height:1;}
  .tmc-v-win{color:#3ecf6a;}
  .tmc-v-loss{color:#e85d24;}
  .tmc-v-pos{color:#3ecf6a;}
  .tmc-v-neg{color:#e85d24;}

  .tmc-wheel{
    background:#0a1628;border:1.5px dashed rgba(30,58,95,.8);border-radius:14px;
    padding:18px 22px;display:flex;align-items:flex-start;gap:16px;margin-bottom:14px;
  }
  .tmc-wheel-icon{
    width:48px;height:48px;background:#122847;border-radius:50%;border:1.5px solid #e85d24;
    display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;
  }
  .tmc-wheel-text h3{font-size:14px;font-weight:700;color:#fff;margin:0 0 4px;}
  .tmc-wheel-text p{font-size:12px;color:rgba(255,255,255,.45);line-height:1.6;margin:0;}
  .tmc-wheel-text a{color:#e85d24;font-weight:700;text-decoration:none;}
  .tmc-wheel-text a:hover{text-decoration:underline;}

  .tmc-premium{
    background:#0a1628;border-radius:14px;border:1.5px solid #1e3a5f;overflow:hidden;margin-bottom:14px;
  }
  .tmc-premium-head{
    display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;
    padding:14px 18px;background:#0d1f3c;border-bottom:1px solid #1e3a5f;
  }
  .tmc-premium-head h2{font-size:14px;font-weight:700;margin:0;color:#fff;}
  .tmc-premium-head .tmc-meta{font-size:11px;color:rgba(255,255,255,.4);width:100%;}
  /* Type ATS|OU|SU — white inactive, Complex blue fill + orange outline active */
  .tmc-type-seg{
    display:inline-flex;align-items:stretch;min-height:40px;margin-left:auto;
    border:1.5px solid #1e3a5f;border-radius:999px;overflow:hidden;background:#fff;
  }
  .tmc-type-btn{
    appearance:none;min-height:40px;min-width:48px;padding:0 14px;border:0;border-radius:0;
    background:#fff;color:#1a2744;font-size:12px;font-weight:800;font-style:italic;
    cursor:pointer;letter-spacing:.02em;border-right:1px solid #d0d7e2;
  }
  .tmc-type-btn:last-child{border-right:0;}
  .tmc-type-btn:hover{background:#f5f7fb;color:#e85d24;}
  .tmc-type-btn.is-active,
  .tmc-type-btn[aria-pressed="true"]{
    background:#12243d;color:#fff;
    box-shadow:inset 0 0 0 2px #e85d24;
  }
  .tmc-type-btn:focus-visible{outline:2px solid #e85d24;outline-offset:-2px;}
  @media (max-width:600px){
    .tmc-type-seg{width:100%;margin-left:0;}
    .tmc-type-btn{flex:1 1 0;min-width:0;}
  }
  .tmc-grade-grid{display:grid;grid-template-columns:1fr;gap:0;}
  .tmc-grade-card{
    display:grid;grid-template-columns:56px minmax(0,1fr) auto;
    gap:12px;align-items:center;padding:14px 16px;
    border-bottom:1px solid #1e3a5f;
  }
  .tmc-grade-card:last-child{border-bottom:none;}
  .tmc-grade-badge{
    width:48px;height:48px;border-radius:12px;display:flex;flex-direction:column;
    align-items:center;justify-content:center;font-weight:900;line-height:1;
  }
  .tmc-grade-badge .tmc-letter{font-size:20px;}
  .tmc-grade-badge .tmc-glabel{font-size:8px;letter-spacing:.06em;text-transform:uppercase;margin-top:3px;opacity:.9;}
  .tmc-grade-badge.elite{background:rgba(62,207,106,.18);color:#3ecf6a;border:1px solid rgba(62,207,106,.45);}
  .tmc-grade-badge.strong{background:rgba(249,168,37,.16);color:#f9a825;border:1px solid rgba(249,168,37,.4);}
  .tmc-grade-badge.lean{background:rgba(232,93,36,.16);color:#e85d24;border:1px solid rgba(232,93,36,.4);}
  .tmc-grade-badge.watch{background:rgba(255,255,255,.06);color:rgba(255,255,255,.55);border:1px solid rgba(255,255,255,.12);}
  .tmc-grade-main{min-width:0;}
  .tmc-grade-team{font-size:15px;font-weight:800;color:#fff;line-height:1.2;}
  .tmc-grade-meta{font-size:11px;color:rgba(255,255,255,.45);margin-top:4px;line-height:1.35;}
  .tmc-line-seq{
    display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;
  }
  .tmc-line-seq span{
    display:inline-flex;align-items:center;gap:4px;
    background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);
    border-radius:8px;padding:4px 8px;font-size:11px;font-weight:700;color:#fff;
    min-height:28px;
  }
  .tmc-line-seq em{
    font-style:normal;font-size:9px;letter-spacing:.04em;text-transform:uppercase;
    color:rgba(255,255,255,.4);font-weight:600;
  }
  .tmc-grade-side{text-align:right;}
  .tmc-grade-line{font-size:18px;font-weight:800;color:#fff;}
  .tmc-grade-pct{font-size:11px;color:#3ecf6a;font-weight:700;margin-top:3px;}
  .tmc-empty{
    padding:28px 18px;text-align:center;color:rgba(255,255,255,.4);font-size:13px;
  }
  .tmc-classic-nav{
    display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;
  }
  .tmc-classic-link{
    display:inline-flex;align-items:center;justify-content:center;
    min-height:44px;padding:0 14px;border-radius:10px;
    border:1.5px solid #1e3a5f;background:#0a1628;color:#fff;
    font-size:12px;font-weight:700;text-decoration:none;
  }
  .tmc-classic-link.is-active,.tmc-classic-link:hover{
    border-color:#e85d24;color:#fff;
  }
  .tmc-file{
    background:#0a1628;border-radius:14px;border:1.5px solid #1e3a5f;overflow:hidden;margin-bottom:14px;
  }
  .tmc-file-toolbar{
    display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;
    padding:14px 16px;background:#0d1f3c;border-bottom:1px solid #1e3a5f;
  }
  .tmc-file-field{display:flex;flex-direction:column;gap:4px;flex:1 1 140px;min-width:0;}
  .tmc-file-field label{
    font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.4);
  }
  .tmc-file-field input,.tmc-file-field select{
    min-height:44px;border-radius:10px;border:1px solid #1e3a5f;background:#071222;color:#fff;
    padding:0 12px;font-weight:600;font-size:13px;width:100%;
    pointer-events:auto;-webkit-user-select:text;user-select:text;
  }
  .tmc-file-btn{
    appearance:none;border:0;border-radius:10px;min-height:44px;padding:0 16px;
    background:#e85d24;color:#fff;font-weight:800;font-size:13px;cursor:pointer;
    pointer-events:auto;
  }
  .tmc-file-btn:disabled{opacity:.55;cursor:wait;}
  .tmc-file-meta{
    padding:12px 16px;font-size:11px;color:rgba(255,255,255,.45);
    border-bottom:1px solid #1e3a5f;letter-spacing:.04em;
  }
  .tmc-file-wrap{
    position:relative;
    overflow-x:auto;overflow-y:auto;-webkit-overflow-scrolling:touch;
    max-height:min(70vh,640px);
  }
  .tmc-file-wrap.is-locked{
    max-height:min(52vh,420px);
    overflow-y:hidden;
  }
  .tmc-file-wrap.is-locked::after{
    content:'';
    position:absolute;left:0;right:0;bottom:0;height:110px;
    pointer-events:none;z-index:3;
    background:linear-gradient(
      to bottom,
      rgba(10,22,40,0) 0%,
      rgba(10,22,40,.35) 22%,
      rgba(10,22,40,.78) 55%,
      rgba(10,22,40,.96) 78%,
      #0a1628 100%
    );
  }
  .tmc-file-table{
    width:100%;border-collapse:collapse;font-size:12px;
    min-width:900px;table-layout:fixed;font-weight:400;
  }
  .tmc-file-table th{
    position:sticky;top:0;z-index:2;
    text-align:left;padding:10px 12px;background:#0d1f3c;color:rgba(255,255,255,.5);
    font-size:10px;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap;
    font-weight:600;border-bottom:1px solid #1e3a5f;
  }
  .tmc-file-table td{
    padding:9px 12px;border-bottom:1px solid rgba(148,163,184,.12);
    color:rgba(255,255,255,.72);white-space:nowrap;font-weight:400;
    overflow:hidden;text-overflow:ellipsis;vertical-align:middle;
    pointer-events:none;user-select:none;
  }
  .tmc-file-table tbody tr:nth-child(even) td{background:rgba(255,255,255,.055);}
  .tmc-file-table tbody tr:hover td{background:rgba(232,93,36,.08);}
  .tmc-file-table td.tmc-num{
    font-variant-numeric:tabular-nums;
    font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
    font-size:11px;letter-spacing:.01em;font-weight:500;color:rgba(255,255,255,.88);
  }
  .tmc-file-table th.tmc-col-l,
  .tmc-file-table td.tmc-col-l{text-align:left;}
  .tmc-file-table th.tmc-col-c,
  .tmc-file-table td.tmc-col-c{text-align:center;}
  .tmc-file-table th.tmc-col-r,
  .tmc-file-table td.tmc-col-r{text-align:right;}
  .tmc-file-table .tmc-rot{
    width:52px;color:rgba(255,255,255,.55);font-weight:500;
  }
  .tmc-file-table .tmc-rot.is-repeat{opacity:.18;font-weight:400;color:rgba(255,255,255,.35);}
  .tmc-file-table td.tmc-team{
    width:118px;font-weight:700;color:#fff;
  }
  .tmc-file-table td.tmc-team.is-repeat{
    opacity:.18;font-weight:400;color:rgba(255,255,255,.4);
  }
  .tmc-file-table td.tmc-tc{
    width:112px;font-weight:400;color:rgba(255,255,255,.55);
  }
  .tmc-file-table td.tmc-role{
    width:200px;font-weight:400;color:rgba(255,255,255,.55);
    pointer-events:auto;cursor:help;
  }
  .tmc-file-table td.tmc-streak-cell{
    width:150px;white-space:normal;overflow:visible;
  }
  .tmc-file-table .tmc-line-col{width:86px;}
  .tmc-file-table .tmc-avg-col{width:76px;}
  .tmc-file-table .tmc-ld-col{width:70px;}
  .tmc-file-table .tmc-gap-col{width:86px;}
  .tmc-file-table .tmc-pct-col{width:64px;}
  .tmc-streak-badge{
    display:inline-flex;align-items:center;max-width:100%;
    padding:3px 8px;border-radius:999px;font-size:11px;font-weight:600;
    line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
  }
  .tmc-streak-badge.is-win{
    background:rgba(34,197,94,.16);color:#86efac;
    border:1px solid rgba(34,197,94,.35);
  }
  .tmc-streak-badge.is-loss{
    background:rgba(239,68,68,.14);color:#fca5a5;
    border:1px solid rgba(239,68,68,.32);
  }
  .tmc-streak-badge.is-neutral{
    background:rgba(148,163,184,.12);color:#cbd5e1;
    border:1px solid rgba(148,163,184,.22);
  }
  .tmc-file-table td.tmc-empty,
  .tmc-file-table .tmc-empty{
    text-align:center;padding:28px 16px;color:rgba(255,255,255,.4);
    font-family:inherit;font-size:13px;pointer-events:auto;font-weight:400;
  }
  .tmc-file-foot{padding:14px 16px;position:relative;z-index:4;}
  .tmc-lock-cta{
    text-align:center;padding:14px 12px 8px;margin-top:-6px;
    border-radius:12px;border:1px dashed rgba(232,93,36,.4);
    background:linear-gradient(180deg,rgba(10,22,40,.15) 0%,rgba(232,93,36,.08) 100%);
  }
  .tmc-lock-cta p{
    margin:0 0 12px;font-size:13px;color:#fdba74;line-height:1.45;font-weight:600;
  }
  .tmc-lock-btn{
    display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 18px;
    border-radius:10px;background:#e85d24;color:#fff;font-weight:800;text-decoration:none;
    pointer-events:auto;
  }
  .tmc-role-toast{
    position:fixed;left:50%;top:16px;z-index:2147483600;
    transform:translateX(-50%) translateY(-8px);
    max-width:min(92vw,420px);padding:12px 16px;
    border-radius:12px;background:#0d1f3c;color:#fff;
    border:1px solid rgba(232,93,36,.45);
    box-shadow:0 12px 40px rgba(0,0,0,.45);
    font-size:13px;font-weight:600;line-height:1.4;text-align:center;
    opacity:0;pointer-events:none;
    transition:opacity .2s ease,transform .2s ease;
    -webkit-user-select:text;user-select:text;
  }
  .tmc-role-toast.is-on{
    opacity:1;transform:translateX(-50%) translateY(0);
  }
  .tmc-panel-loading{
    position:relative;
    min-height:48px;
  }
  .tmc-panel-loading::after{
    content:'Updating…';
    position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
    background:rgba(6,14,28,.55);color:rgba(255,255,255,.75);
    font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;
    z-index:2;border-radius:inherit;pointer-events:none;
  }

  .tmc-footer{
    margin-top:32px;padding-top:20px;border-top:1px solid #1e3a5f;
    display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;
  }
  .tmc-footer p{font-size:11px;color:rgba(255,255,255,.25);margin:0;}
  .tmc-footer .tmc-brand{font-size:12px;color:rgba(255,255,255,.4);font-weight:600;}

  @media (max-width:560px){
    .tmc-page{padding:20px 12px 36px;}
    .tmc-header-inner{padding:14px 16px;}
    .tmc-brand-text h1{font-size:20px;}
    .tmc-hstat{padding:10px 14px;min-width:50%;}
    .tmc-cell-val{font-size:24px;}
    .tmc-grade-card{grid-template-columns:48px minmax(0,1fr);grid-template-areas:'badge main' 'badge side';}
    .tmc-grade-badge{grid-area:badge;}
    .tmc-grade-main{grid-area:main;}
    .tmc-grade-side{grid-area:side;text-align:left;padding-left:0;}
    .tmc-file-field{flex:1 1 100%;}
    .tmc-file-btn{width:100%;}
    .tmc-file-table{min-width:760px;font-size:11px;}
    .tmc-file-table th,.tmc-file-table td{padding:8px 10px;}
    .tmc-file-table td.tmc-role{width:140px;}
    .tmc-file-table td.tmc-streak-cell{width:128px;}
    .tmc-file-wrap.is-locked{max-height:min(48vh,360px);}
    .tmc-file-wrap.is-locked::after{height:100px;}
  }
</style>
