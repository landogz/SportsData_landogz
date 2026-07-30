<style>
  .tmc-page{
    font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
    background:#060e1c;color:#fff;min-height:100vh;
    padding:32px 20px 48px;
  }
  .tmc-container{max-width:780px;margin:0 auto;}
  .tmc-preview-badge{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(232,93,36,.15);border:1px solid rgba(232,93,36,.4);
    border-radius:20px;padding:6px 14px;font-size:11px;font-weight:600;
    color:#e85d24;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:20px;
  }
  .tmc-preview-badge::before{
    content:'';width:6px;height:6px;border-radius:50%;background:#e85d24;
    animation:tmc-blink 1.5s ease-in-out infinite;
  }
  @keyframes tmc-blink{0%,100%{opacity:1}50%{opacity:.3}}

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
  .tmc-brand-left{display:flex;align-items:center;gap:16px;min-width:0;}
  .tmc-shield{width:56px;height:56px;flex-shrink:0;}
  .tmc-brand-text h1{
    margin:0;font-size:clamp(20px,4vw,24px);font-weight:800;color:#fff;
    letter-spacing:.3px;line-height:1.1;
  }
  .tmc-sub{
    font-size:11px;color:#e85d24;font-weight:600;letter-spacing:2px;
    text-transform:uppercase;margin-top:3px;
  }
  .tmc-stopwatch{
    display:flex;align-items:center;gap:10px;background:#e85d24;
    border-radius:12px;padding:10px 20px;flex-shrink:0;
  }
  .tmc-num{font-size:36px;font-weight:900;color:#fff;line-height:1;}
  .tmc-mins-label{
    font-size:11px;color:rgba(255,255,255,.85);font-weight:700;
    letter-spacing:1.5px;text-transform:uppercase;line-height:1.3;
  }
  .tmc-header-stats{display:flex;gap:0;background:#0d1f3c;flex-wrap:wrap;}
  .tmc-hstat{
    padding:12px 28px;border-right:1px solid #1e3a5f;flex:1;min-width:140px;
  }
  .tmc-hstat:last-child{border-right:none;}
  .tmc-hl{font-size:11px;color:rgba(255,255,255,.45);letter-spacing:.8px;margin-bottom:4px;}
  .tmc-hv{font-size:16px;font-weight:700;color:#fff;}
  .tmc-hv.tmc-pos,.tmc-pos{color:#3ecf6a;}
  .tmc-hv.tmc-neg{color:#e85d24;}

  .tmc-sec-lbl{
    font-size:10px;font-weight:600;color:rgba(255,255,255,.3);
    letter-spacing:2px;text-transform:uppercase;margin:20px 0 8px 2px;
  }
  .tmc-sport-nav{
    display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:8px;margin-bottom:14px;
  }
  .tmc-sport-tab{
    appearance:none;background:#0a1628;border:1.5px solid #1e3a5f;border-radius:12px;
    padding:12px 6px;cursor:pointer;text-align:center;
    display:flex;flex-direction:column;align-items:center;gap:6px;
    transition:border-color .2s,background .2s,transform .15s;color:inherit;width:100%;
  }
  .tmc-sport-tab:hover{border-color:rgba(232,93,36,.6);transform:translateY(-1px);}
  .tmc-sport-tab.is-active{border-color:#e85d24;background:#12243d;}
  .tmc-s-icon{
    width:38px;height:38px;border-radius:8px;
    display:flex;align-items:center;justify-content:center;font-size:20px;
  }
  .tmc-s-name{font-size:12px;font-weight:700;color:#fff;letter-spacing:.5px;}
  .tmc-s-rec{font-size:10px;color:rgba(255,255,255,.4);line-height:1.3;}
  .tmc-sport-tab.is-active .tmc-s-rec{color:#3ecf6a;}

  .tmc-scoreboard{
    background:#0a1628;border-radius:14px;border:1.5px solid #1e3a5f;
    overflow:hidden;margin-bottom:14px;
  }
  .tmc-sb-header{
    display:flex;align-items:center;justify-content:space-between;gap:10px;
    padding:14px 22px;background:#0d1f3c;border-bottom:1px solid #1e3a5f;flex-wrap:wrap;
  }
  .tmc-sb-title{font-size:14px;font-weight:700;color:#fff;display:flex;align-items:center;gap:10px;}
  .tmc-live-dot{
    width:8px;height:8px;border-radius:50%;background:#3ecf6a;
    animation:tmc-blink 1.5s ease-in-out infinite;flex-shrink:0;
  }
  .tmc-sb-date{font-size:12px;color:rgba(255,255,255,.4);}
  .tmc-sb-row{display:grid;grid-template-columns:1fr 1fr 1fr;border-bottom:1px solid #1e3a5f;}
  .tmc-sb-row:last-child{border-bottom:none;}
  .tmc-sb-row-label{
    grid-column:1/-1;padding:8px 22px 4px;font-size:10px;font-weight:600;
    color:rgba(255,255,255,.25);letter-spacing:1.5px;text-transform:uppercase;
    border-bottom:1px solid rgba(255,255,255,.04);background:rgba(255,255,255,.02);
  }
  .tmc-sb-cell{padding:16px 22px;text-align:center;border-right:1px solid #1e3a5f;}
  .tmc-sb-cell:last-child{border-right:none;}
  .tmc-cell-lbl{
    font-size:10px;color:rgba(255,255,255,.4);letter-spacing:1px;
    text-transform:uppercase;margin-bottom:6px;
  }
  .tmc-cell-val{font-size:clamp(22px,5vw,30px);font-weight:900;line-height:1;color:#fff;}
  .tmc-v-win{color:#3ecf6a;}
  .tmc-v-loss{color:#e85d24;}

  .tmc-wheel-note{
    background:#0a1628;border:1.5px dashed rgba(30,58,95,.8);border-radius:14px;
    padding:18px 22px;display:flex;align-items:flex-start;gap:16px;
  }
  .tmc-wheel-icon{
    width:48px;height:48px;background:#122847;border-radius:50%;
    border:1.5px solid #e85d24;display:flex;align-items:center;justify-content:center;
    font-size:22px;flex-shrink:0;
  }
  .tmc-wheel-text h3{margin:0 0 4px;font-size:14px;font-weight:700;color:#fff;}
  .tmc-wheel-text p{margin:0;font-size:12px;color:rgba(255,255,255,.45);line-height:1.6;}

  .tmc-footer{
    margin-top:32px;padding-top:20px;border-top:1px solid #1e3a5f;
    display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;
  }
  .tmc-footer p{margin:0;font-size:11px;color:rgba(255,255,255,.25);}
  .tmc-brand{font-size:12px!important;color:rgba(255,255,255,.4)!important;font-weight:600;}

  @media (max-width:700px){
    .tmc-page{padding:20px 12px 36px;}
    .tmc-header-inner{padding:14px 16px;}
    .tmc-hstat{padding:12px 16px;min-width:calc(50% - 1px);}
    .tmc-sport-nav{grid-template-columns:repeat(3,minmax(0,1fr));}
    .tmc-sb-cell{padding:14px 10px;}
  }
  @media (max-width:380px){
    .tmc-sport-nav{grid-template-columns:repeat(2,minmax(0,1fr));}
  }
</style>
