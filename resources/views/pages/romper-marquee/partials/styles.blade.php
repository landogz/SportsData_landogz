<style>
  @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Source+Serif+4:ital,wght@0,400;0,600;1,600;1,700&display=swap');

  .rm-shell.is-morning{
    --rm-sky-1:#ffb02e;
    --rm-sky-2:#f9801d;
    --rm-sky-3:#e85a20;
    --rm-sky-4:#b32959;
    --rm-sky-5:#4a1230;
    --rm-panel:rgba(11,28,46,.78);
    --rm-panel-solid:rgba(11,28,46,.92);
    --rm-line:rgba(249,128,29,.28);
    --rm-orange:#f9801d;
    --rm-accent:#e85a20;
    --rm-wash:linear-gradient(180deg,#0b1c2e 0%,#081420 55%,#060e18 100%);
    --rm-band:linear-gradient(90deg,#ffb02e 0%,#f9801d 18%,#e85a20 38%,#c2304a 58%,#8a1f4a 78%,#4a1230 100%);
  }
  .rm-shell.is-afternoon{
    --rm-sky-1:#f9801d;
    --rm-sky-2:#e85a20;
    --rm-sky-3:#c2304a;
    --rm-sky-4:#8a1f4a;
    --rm-sky-5:#3d1230;
    --rm-panel:rgba(11,28,46,.78);
    --rm-panel-solid:rgba(11,28,46,.92);
    --rm-line:rgba(194,48,74,.28);
    --rm-orange:#e85a20;
    --rm-accent:#c2304a;
    --rm-wash:linear-gradient(180deg,#0b1c2e 0%,#0a1424 55%,#070e18 100%);
    --rm-band:linear-gradient(90deg,#f9801d 0%,#e85a20 22%,#c2304a 48%,#8a1f4a 72%,#4a1230 100%);
  }
  .rm-shell.is-evening{
    --rm-sky-1:#e85a20;
    --rm-sky-2:#c2304a;
    --rm-sky-3:#8a1f4a;
    --rm-sky-4:#4a1230;
    --rm-sky-5:#1a0a18;
    --rm-panel:rgba(11,28,46,.82);
    --rm-panel-solid:rgba(8,16,28,.94);
    --rm-line:rgba(138,31,74,.3);
    --rm-orange:#c2304a;
    --rm-accent:#8a1f4a;
    --rm-wash:linear-gradient(180deg,#081420 0%,#060e18 55%,#040a12 100%);
    --rm-band:linear-gradient(90deg,#e85a20 0%,#c2304a 28%,#8a1f4a 55%,#4a1230 78%,#1a0a18 100%);
  }

  .rm-shell{
    --rm-win:#2ecc71;
    --rm-text:#f8f4ef;
    --rm-muted:rgba(248,244,239,.78);
    --rm-radius:14px;
    position:relative;
    width:100vw;
    margin-left:calc(50% - 50vw);
    margin-right:calc(50% - 50vw);
    min-height:78vh;
    color:var(--rm-text);
    font-family:Inter,system-ui,sans-serif;
    background-color:#0b1c2e;
    background-image:var(--rm-wash);
    background-size:cover;
    background-position:center top;
    background-repeat:no-repeat;
    overflow-x:hidden;
    overflow-y:visible;
  }
  .rm-shell::before{
    content:"";
    position:absolute;inset:0;
    background:linear-gradient(180deg, rgba(0,0,0,.2) 0%, rgba(0,0,0,.55) 100%);
    pointer-events:none;
  }
  .rm-shell *,.rm-shell *::before,.rm-shell *::after{box-sizing:border-box;}
  .rm-shell a{color:inherit;text-decoration:none;}

  .rm-page{
    position:relative;z-index:1;
    max-width:1280px;width:100%;
    margin:0 auto;
    padding:clamp(18px,2.4vw,26px) clamp(14px,2.4vw,22px);
    overflow:visible;
  }

  .rm-hero{
    display:grid;
    grid-template-columns:minmax(240px,auto) 1fr minmax(220px,auto);
    align-items:center;gap:12px 16px;
    padding:18px 16px 16px 28px;border-radius:14px;margin-bottom:16px;
    background:var(--rm-band);
    box-shadow:0 12px 30px rgba(0,0,0,.35);
    border:1px solid rgba(255,255,255,.16);
    overflow:visible;
  }
  .rm-hero-brand-block{
    grid-column:3;
    justify-self:end;align-self:center;
    display:flex;flex-direction:column;overflow:hidden;
    width:100%;max-width:400px;
    border-radius:8px;
  }
  .rm-hero-welcome{
    grid-column:2;
    justify-self:center;align-self:center;
    text-align:center;min-width:0;padding:4px 8px;
  }
  .rm-hero-hello{
    font-family:Inter,Arial,sans-serif;font-style:italic;font-weight:700;
    font-size:clamp(22px,2.8vw,30px);line-height:1.15;color:#fff8ec;
    text-shadow:
      0 1px 2px rgba(0,0,0,.55),
      0 2px 10px rgba(0,0,0,.4);
  }
  .rm-hero-name{
    font-family:Inter,Arial,sans-serif;font-weight:800;
    font-size:clamp(22px,2.6vw,30px);line-height:1.05;color:#fff;
    letter-spacing:-.02em;margin-top:2px;
    text-shadow:
      0 1px 2px rgba(0,0,0,.5),
      0 3px 14px rgba(0,0,0,.45);
  }
  .rm-hero-copy-main{
    display:flex;align-items:center;gap:12px;
    padding:12px 14px;
    background:rgba(40,12,18,.72);
  }
  .rm-hero-mlogo{
    width:52px;height:auto;flex-shrink:0;display:block;
    filter:drop-shadow(0 2px 6px rgba(0,0,0,.35));
  }
  .rm-hero-copy-text{min-width:0;}
  .rm-hero-brand{
    font-size:15px;font-weight:700;opacity:.95;letter-spacing:.02em;color:#fff;
    line-height:1.15;
  }
  .rm-hero-title{
    font-family:Oswald,Arial,sans-serif;font-weight:700;
    font-size:clamp(20px,2.8vw,28px);line-height:1.05;margin-top:2px;
    color:#fff;text-shadow:0 2px 8px rgba(0,0,0,.25);
  }
  .rm-hero-schedule{
    background:#291648;color:#f5c84b;
    font-size:13px;font-weight:700;letter-spacing:.01em;
    padding:8px 14px;text-align:left;
  }
  .rm-weather-card{
    justify-self:start;align-self:center;
    display:grid;
    grid-template-columns:auto minmax(0,1fr);
    align-items:center;gap:6px 14px;
    position:relative;isolation:isolate;overflow:visible;
    min-width:0;max-width:440px;width:100%;
    padding:16px 18px 16px 78px;margin:12px 0 8px 22px;
    border-radius:20px;
    color:#fff;
    background:
      radial-gradient(120% 140% at 0% 0%,rgba(255,255,255,.28) 0%,rgba(255,255,255,0) 45%),
      linear-gradient(135deg,rgba(120,170,255,.42) 0%,rgba(90,130,230,.38) 45%,rgba(100,90,200,.36) 100%);
    border:1px solid rgba(255,255,255,.42);
    box-shadow:
      0 10px 28px rgba(8,16,40,.28),
      inset 0 1px 0 rgba(255,255,255,.45);
    -webkit-backdrop-filter:blur(14px) saturate(1.25);
    backdrop-filter:blur(14px) saturate(1.25);
  }
  .rm-weather-card::before{
    content:"";
    position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:0;
    background:
      radial-gradient(circle at 18% 120%,rgba(255,255,255,.18) 0%,rgba(255,255,255,0) 42%),
      radial-gradient(circle at 92% -10%,rgba(255,255,255,.2) 0%,rgba(255,255,255,0) 40%);
  }
  .rm-weather-icon{
    position:absolute;z-index:3;
    left:-26px;top:50%;transform:translateY(-62%);
    width:110px;height:110px;
    display:inline-flex;align-items:center;justify-content:center;
    pointer-events:none;
    filter:drop-shadow(0 12px 20px rgba(15,23,42,.45));
  }
  .rm-weather-icon img{
    display:block;width:110px;height:110px;object-fit:contain;
  }
  .rm-weather-emoji{
    font-size:96px;line-height:1;
    display:block;
    filter:drop-shadow(0 8px 16px rgba(15,23,42,.35));
  }
  .rm-weather-temp{
    position:relative;z-index:1;
    font-family:Inter,Arial,sans-serif;
    font-size:clamp(36px,4.2vw,48px);font-weight:800;line-height:1;color:#fff;
    letter-spacing:-.02em;text-shadow:0 2px 10px rgba(15,23,42,.25);
    padding-left:4px;
  }
  .rm-weather-body{
    position:relative;z-index:1;
    min-width:0;display:flex;flex-direction:column;justify-content:center;gap:1px;
  }
  .rm-weather-greeting{
    font-family:Inter,Arial,sans-serif;font-size:11px;font-weight:700;
    letter-spacing:.04em;text-transform:uppercase;color:rgba(255,255,255,.82);line-height:1.2;
  }
  .rm-weather-desc{
    font-size:15px;font-weight:700;color:#fff;line-height:1.2;
    text-shadow:0 1px 6px rgba(15,23,42,.2);
  }
  .rm-weather-forecast{
    font-size:13px;font-weight:600;color:rgba(255,255,255,.9);line-height:1.2;
  }
  .rm-weather-when{
    font-size:11px;font-weight:600;color:rgba(255,255,255,.78);line-height:1.2;margin-top:1px;
  }
  .rm-weather-name{
    font-family:'Source Serif 4',Georgia,serif;font-style:italic;font-size:13px;font-weight:600;
    color:rgba(255,255,255,.95);margin-top:2px;letter-spacing:.02em;
  }
  .rm-weather-hello{display:none;}
  .rm-shell.is-evening .rm-buzz-head .rm-label,
  .rm-shell.is-evening .rm-buzz-head .rm-date{
    color:#fff;
  }

  .rm-grid{
    display:grid;
    grid-template-columns:minmax(240px,1fr) minmax(280px,1.25fr) minmax(240px,1fr);
    gap:16px;margin-bottom:16px;
    align-items:stretch;
  }

  .rm-mid-left{
    display:flex;flex-direction:column;gap:12px;min-width:0;min-height:0;
  }
  .rm-mid-left .rm-foot-card{
    flex:0 0 auto;
  }
  .rm-mid-left .rm-foot-sdx{flex:0 0 auto;}

  .rm-board{
    display:grid;
    grid-template-columns:minmax(0,2.2fr) minmax(240px,1fr);
    gap:16px;margin-bottom:16px;
    align-items:stretch;
  }

  .rm-risk{
    min-width:0;
    background:#f6f7f9;
    border:3px solid #ff6b2c;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 8px 28px rgba(0,0,0,.22);
  }
  .rm-risk-inner{display:flex;flex-direction:column;min-height:0;}
  .rm-risk .rm-qual-header{padding:8px 8px 0;}
  .rm-risk .rm-qual-body{padding:8px 8px 4px;flex:1 1 auto;}
  .rm-risk .rm-qual-footer{
    text-align:center;padding:6px 10px 8px;
    border-top:1px solid #e4e7ec;background:#fff;
  }
  .rm-risk .rm-qual-footer p{
    margin:0;font-family:Inter,system-ui,sans-serif;font-size:clamp(12px,1.4vw,14px);font-weight:700;color:#0b2545;
  }
  .rm-risk .rm-qual-banner{
    padding:8px 10px 6px;margin-bottom:0;border:0;border-radius:10px;
    background-image:var(--rm-band);
    background-size:200% 100%;
    background-position:0% 0;
    background-repeat:no-repeat;
  }
  .rm-risk .rm-qual-banner-row{padding:4px 8px;gap:6px;}
  .rm-risk .rm-qual-banner-title{font-size:clamp(14px,2vw,18px);}
  .rm-risk .rm-qual-banner-logo img{max-height:36px;max-width:min(110px,24vw);}
  .rm-risk .rm-qual-banner-sub{margin:6px 0 0;font-size:clamp(12px,1.8vw,15px);}
  .rm-risk .rm-dash-filters{
    gap:8px;margin:0 0 8px;padding:6px 8px;
  }
  .rm-risk .rm-dash-filter{gap:2px;flex:1 1 100px;}
  .rm-risk .rm-dash-filter select{
    min-height:36px;padding:6px 30px 6px 10px;font-size:12px;
  }
  .rm-risk .rm-dash-filter-reset{min-height:36px;padding:6px 12px;}
  .rm-risk .rm-dash-status{margin:4px 0 8px;font-size:12px;}
  .rm-risk .rm-dash-kpi-row{gap:6px;margin-bottom:8px;}
  .rm-risk .rm-dash-kpi{padding:6px 8px;border-radius:8px;}
  .rm-risk .rm-dash-kpi-label{font-size:11px;margin-bottom:2px;letter-spacing:.04em;color:#3a4658;}
  .rm-risk .rm-dash-kpi-val{font-size:clamp(15px,1.8vw,18px);line-height:1.1;}
  .rm-risk .rm-dash-kpi-sub{font-size:10px;margin-top:1px;}
  .rm-risk .rm-dash-section-label{margin:8px 0 4px;font-size:12px;color:#3a4658;}
  .rm-risk .rm-dash-chart-wrap{
    height:108px;margin-bottom:6px;padding:6px 6px 2px;border-radius:8px;
  }
  .rm-risk .rm-dash-month-grid{
    grid-template-columns:repeat(6,minmax(0,1fr));gap:5px;margin-bottom:4px;
  }
  .rm-risk .rm-dash-mo{padding:5px 7px;border-radius:6px;}
  .rm-risk .rm-dash-mo-name{font-size:11px;color:#3a4658;}
  .rm-risk .rm-dash-mo-rec{font-size:12px;margin-top:1px;}
  .rm-risk .rm-dash-mo-net{font-size:11px;margin-top:1px;}

  .rm-experts{
    background:#1a0c1e;
    border:3px solid #ff6b2c;
    border-radius:14px;
    padding:8px;
    display:flex;flex-direction:column;min-height:100%;height:100%;
    min-width:0;
    box-shadow:0 8px 28px rgba(0,0,0,.22);
  }
  .rm-experts-box{
    background:transparent;
    border:0;
    border-radius:0;
    padding:8px 6px 4px;
    display:flex;flex-direction:column;flex:1;min-height:0;
    box-shadow:none;
  }
  .rm-experts-head{margin:0 4px 4px;flex-shrink:0;}
  .rm-experts-switch{position:relative;}
  .rm-experts-tabs{
    display:flex;align-items:center;justify-content:space-between;gap:8px;
  }
  .rm-experts-brand{
    position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);
    font-family:Oswald,Arial,sans-serif;font-size:15px;font-weight:700;letter-spacing:.04em;
    text-transform:uppercase;color:#fff;line-height:1;white-space:nowrap;pointer-events:none;
  }
  .rm-experts-tab{
    appearance:none;-webkit-appearance:none;border:0;background:transparent;cursor:pointer;
    min-height:44px;padding:8px 4px;
    font-family:Oswald,Arial,sans-serif;font-size:18px;font-weight:700;letter-spacing:.04em;
    text-transform:uppercase;color:rgba(255,255,255,.55);line-height:1.15;
  }
  .rm-experts-tab.is-active{
    color:#fff;box-shadow:inset 0 -2px 0 #ffd84a;
  }
  .rm-experts-tab:last-child{padding-right:2px;}
  .rm-experts-panel{display:flex;flex-direction:column;flex:1;min-height:0;}
  .rm-experts-panel[hidden]{display:none;}
  .rm-experts-sub{
    margin:0 4px 8px;font-family:Inter,system-ui,sans-serif;
    font-size:12px;font-weight:600;line-height:1.3;color:rgba(255,255,255,.78);
  }
  .rm-expert{
    display:flex;align-items:center;gap:8px;
    height:68px;min-height:68px;max-height:72px;padding:6px 8px;
    flex:0 0 auto;min-width:0;
    background:rgba(255,255,255,.06);
    border-bottom:1px solid rgba(255,255,255,.14);
  }
  a.rm-expert:hover{background:rgba(255,255,255,.12);}
  .rm-expert-rank{
    flex:0 0 16px;font-family:Oswald,Arial,sans-serif;
    font-size:14px;font-weight:700;color:#e9c285;text-align:center;
  }
  .rm-avatar{
    width:44px;height:44px;border-radius:50%;flex:0 0 44px;
    display:inline-flex;align-items:center;justify-content:center;
    background:#7a1f3d;color:#fff;
    font-family:Oswald,Arial,sans-serif;font-size:14px;font-weight:700;
    line-height:1;border:2px solid rgba(255,255,255,.25);
    overflow:hidden;
  }
  .rm-avatar-img{object-fit:cover;padding:0;background:#243556;}
  .rm-expert-meta{flex:1;min-width:0;}
  .rm-expert-name{
    font-family:Oswald,Arial,sans-serif;
    font-size:18px;font-weight:700;line-height:1.1;color:#fff;
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }
  .rm-expert-yday{
    display:flex;align-items:center;gap:4px;
    font-family:Inter,system-ui,sans-serif;
    font-size:13px;font-weight:600;color:rgba(255,255,255,.86);margin-top:2px;
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }
  .rm-expert-tag{color:#e9c285;font-weight:700;}
  .rm-expert-trophy-col{
    flex:0 0 36px;width:36px;align-self:stretch;
    display:flex;align-items:center;justify-content:center;
  }
  .rm-expert-trophy{
    font-size:28px;line-height:1;
  }
  .rm-l10{
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    min-width:52px;min-height:44px;padding:4px 8px;border-radius:10px;
    font-family:Oswald,Arial,sans-serif;text-align:center;flex-shrink:0;
    border:0;box-shadow:none;
  }
  .rm-l10-k{font-size:10px;font-weight:600;letter-spacing:.04em;line-height:1;}
  .rm-l10-num{font-size:15px;font-weight:700;line-height:1.1;}
  .rm-l10--win{background:#1e9e5b;color:#fff;}
  .rm-l10--push{background:#e7ebf0;color:#3d4a5c;}
  .rm-l10--loss{background:#f4d6d6;color:#8d2d2d;}
  .rm-experts-summary{
    margin-top:10px;flex:1 1 auto;min-height:0;
    display:flex;flex-direction:column;justify-content:center;gap:6px;
    padding:14px 12px;border-radius:10px;
    background:rgba(255,255,255,.06);
  }
  .rm-experts-summary-k{
    font-family:Inter,system-ui,sans-serif;font-size:12px;font-weight:700;
    letter-spacing:.04em;text-transform:uppercase;color:#e9c285;
  }
  .rm-experts-summary-v{
    font-family:Oswald,Arial,sans-serif;font-size:32px;font-weight:700;
    line-height:1;color:#fff;
  }
  .rm-experts-summary-rate{
    font-family:Inter,system-ui,sans-serif;font-size:14px;font-weight:600;
    color:rgba(255,255,255,.86);
  }
  .rm-experts-bar{
    display:flex;height:8px;border-radius:999px;overflow:hidden;
    background:rgba(255,255,255,.12);margin-top:4px;
  }
  .rm-experts-bar-win{background:#1e9e5b;height:100%;}
  .rm-experts-bar-loss{background:#d64545;height:100%;}
  .rm-experts-bar-key{
    display:flex;justify-content:space-between;gap:8px;
    font-family:Inter,system-ui,sans-serif;font-size:12px;font-weight:600;
    color:rgba(255,255,255,.78);
  }
  a.rm-experts-all{
    margin-top:0;flex:0 0 auto;min-height:44px;padding:8px 4px;
    display:flex;align-items:center;justify-content:center;
    font-family:Oswald,Arial,sans-serif;font-size:15px;font-weight:700;
    letter-spacing:.04em;color:#fff;text-decoration:underline;text-underline-offset:3px;
  }
  a.rm-experts-all:hover{color:#ffd84a;}

  .rm-buzz{
    background:rgba(255,250,244,.97);color:#1a2230;border-radius:var(--rm-radius);
    border:2px solid #f58220;overflow:hidden;
    display:flex;flex-direction:column;min-height:100%;
  }
  .rm-buzz-head{
    display:flex;align-items:center;justify-content:space-between;gap:10px;
    padding:10px 14px;
    background-image:var(--rm-band);
    background-size:300% 100%;
    background-position:50% 0;
    background-repeat:no-repeat;
  }
  .rm-buzz-head .rm-label{
    font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:18px;color:#fff;
  }
  .rm-buzz-head-right{display:inline-flex;align-items:center;gap:16px;}
  .rm-buzz-head .rm-date{font-size:13px;font-weight:700;color:rgba(255,255,255,.92);}
  .rm-bee{
    width:28px;height:28px;border-radius:50%;background:#fff;
    border:2px solid rgba(255,255,255,.7);display:inline-flex;align-items:center;justify-content:center;
    box-shadow:0 0 0 2px rgba(41,22,72,.35);
    font-size:15px;line-height:1;
  }
  .rm-buzz-body{
    padding:14px 16px 12px;flex:1;min-width:0;
    display:grid;grid-template-columns:minmax(0,1fr);gap:14px;align-items:start;
    font-family:'Source Serif 4',Georgia,serif;
    font-size:14.5px;line-height:1.5;color:#141820;
  }
  .rm-buzz-main{min-width:0;}
  .rm-buzz-greeting{
    font-weight:700;margin:0 0 8px;font-size:17px;line-height:1.25;color:#141820;
  }
  .rm-buzz-copy{position:relative;}
  .rm-buzz-copy p{margin:0 0 12px;color:#141820;}
  .rm-buzz-copy p:last-child{margin-bottom:0;}
  .rm-buzz-photo{
    display:block;width:100%;max-width:100%;height:auto;margin:0;
    aspect-ratio:16/9;object-fit:cover;object-position:center;
    border-radius:var(--rm-radius);background:transparent;
  }
  .rm-buzz-foot{
    display:flex;flex-direction:column;align-items:stretch;justify-content:stretch;gap:4px;
    padding:12px 12px 4px;
  }
  .rm-buzz .rm-buzz-link{
    display:flex;align-items:center;justify-content:center;
    width:100%;min-height:44px;padding:8px 14px;box-sizing:border-box;
    border-radius:999px;background:#0b2545;color:#fff;text-decoration:none;
    font-family:Oswald,Arial,sans-serif;font-size:15px;font-weight:700;letter-spacing:.04em;
    text-align:center;white-space:normal;line-height:1.2;overflow-wrap:anywhere;
  }
  .rm-buzz .rm-buzz-link:hover{color:#fff;background:#16345f;}
  .rm-buzz .rm-buzz-link:focus-visible{outline:2px solid #0b2545;outline-offset:2px;}
  .rm-buzz-more{
    appearance:none;border:0;background:transparent;cursor:pointer;
    width:100%;min-height:44px;padding:8px 4px;
    display:flex;align-items:center;justify-content:flex-end;gap:6px;
    color:#e65100;font-family:Oswald,Arial,sans-serif;font-size:15px;
    font-weight:700;letter-spacing:.04em;
  }
  .rm-buzz-chevron{display:inline-block;line-height:1;transition:transform 220ms ease;}
  .rm-buzz-more:hover{color:#bf360c;}
  .rm-buzz-more:focus-visible{outline:2px solid #e65100;outline-offset:2px;border-radius:4px;}
  .rm-buzz--compact{
    max-width:min(100%,380px);width:100%;margin:0 auto;
    min-height:0;align-self:center;
  }
  .rm-buzz--compact .rm-buzz-body{
    gap:12px;
    padding:12px 14px 8px;
  }
  .rm-buzz--compact:not(.is-expanded):has(.rm-buzz-photo) .rm-buzz-body{
    grid-template-columns:minmax(0,1fr) 84px;
    transition:grid-template-columns 220ms ease;
  }
  .rm-buzz--compact .rm-buzz-photo{
    width:84px;aspect-ratio:4/3;border-radius:10px;
    transition:width 220ms ease,aspect-ratio 220ms ease;
  }
  .rm-buzz--compact .rm-buzz-copy{
    max-height:4.5em;overflow:hidden;
    transition:max-height 220ms ease;
  }
  .rm-buzz--compact.is-clamped .rm-buzz-copy::after{
    content:'';position:absolute;left:0;right:0;bottom:0;height:1.35em;
    background:linear-gradient(180deg,transparent,rgba(255,250,244,.98));
    pointer-events:none;
  }
  .rm-buzz--compact.is-expanded .rm-buzz-body{
    grid-template-columns:minmax(0,1fr);
    gap:14px;
    padding-bottom:0;
  }
  .rm-buzz--compact.is-expanded .rm-buzz-greeting{
    display:block;-webkit-line-clamp:unset;
  }
  .rm-buzz--compact.is-expanded .rm-buzz-copy{max-height:80rem;}
  .rm-buzz--compact.is-expanded .rm-buzz-copy::after{display:none;}
  .rm-buzz--compact.is-expanded .rm-buzz-photo{
    width:100%;aspect-ratio:16/9;border-radius:var(--rm-radius);
  }
  .rm-buzz--compact.is-expanded .rm-buzz-chevron{transform:rotate(180deg);}

  .rm-marquee{
    position:relative;overflow:hidden;isolation:isolate;
    background-image:var(--rm-band);
    background-size:300% 100%;
    background-position:100% 0;
    background-repeat:no-repeat;
    border:0;border-radius:var(--rm-radius);
    padding:22px 24px 26px;min-height:100%;
    display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;
  }
  .rm-marquee::before{
    content:"";
    position:absolute;inset:10px;z-index:0;border-radius:10px;
    background-color:#6a3a22;
    background-image:
      linear-gradient(180deg,rgba(62,32,16,.42) 0%,rgba(90,48,22,.22) 55%,rgba(120,72,32,.12) 100%),
      url('{{ asset('img/backgroundmarquee.jpeg') }}');
    background-size:cover;
    background-position:center bottom;
    background-repeat:no-repeat;
    pointer-events:none;
  }
  .rm-marquee > *{position:relative;z-index:1;}
  .rm-marquee-nav{
    display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:8px 12px;
    margin-bottom:16px;width:100%;
  }
  .rm-marquee-nav .rm-side{
    appearance:none;-webkit-appearance:none;border:0;background:transparent;cursor:pointer;
    font:inherit;font-size:14px;font-weight:700;color:rgba(255,255,255,.75);text-align:center;
    padding:4px 0;min-height:44px;
  }
  .rm-marquee-nav .rm-side.is-active{color:var(--rm-sky-1);}
  .rm-marquee-nav .rm-side:nth-child(2){text-align:left;justify-self:start;}
  .rm-marquee-nav .rm-side:nth-child(3){text-align:right;justify-self:end;}
  .rm-marquee-nav .rm-center{
    grid-column:1 / -1;justify-self:center;width:100%;
    font-family:Oswald,Arial,sans-serif;font-size:clamp(18px,2.8vw,22px);font-weight:700;
    border-bottom:2px solid rgba(255,255,255,.55);padding-bottom:4px;text-align:center;
  }
  .rm-marquee-profile{
    display:flex;align-items:center;justify-content:center;gap:18px;
    margin:8px auto 10px;width:100%;
  }
  .rm-profile-expert{
    display:inline-flex;align-items:center;justify-content:center;gap:18px;
  }
  .rm-profile-expert[hidden],.rm-profile-mlogo[hidden]{display:none !important;}
  .rm-profile-mlogo{
    display:inline-flex;align-items:center;justify-content:center;
  }
  .rm-photo{
    width:86px;height:86px;border-radius:50%;object-fit:cover;
    background:#243556;border:2px solid rgba(255,255,255,.2);
  }
  .rm-photo-fallback{
    width:86px;height:86px;border-radius:50%;
    background:linear-gradient(145deg,var(--rm-sky-4),var(--rm-sky-5));
    display:inline-flex;align-items:center;justify-content:center;
    font-family:Oswald,Arial,sans-serif;font-size:30px;font-weight:700;
  }
  .rm-m-static{
    display:block;width:120px;height:138px;object-fit:contain;
    filter:drop-shadow(0 10px 18px rgba(0,0,0,.4));
  }
  .rm-featured-name{
    margin:0 0 12px;width:100%;text-align:center;
    font-family:Oswald,Arial,sans-serif;font-size:22px;font-weight:700;
  }
  .rm-stats{
    display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:0 auto 14px;
    width:100%;max-width:320px;
  }
  .rm-stat{
    background:rgba(0,0,0,.28);border:1px solid rgba(255,255,255,.1);
    border-radius:10px;padding:10px 8px;text-align:center;
  }
  .rm-stat .rm-k{
    display:block;font-size:11px;letter-spacing:.08em;text-transform:uppercase;
    color:var(--rm-muted);margin-bottom:4px;
    white-space:normal;overflow-wrap:anywhere;
  }
  .rm-stat .rm-v{font-family:Oswald,Arial,sans-serif;font-size:20px;font-weight:700;}
  .rm-stat .rm-v-pending{font-family:Oswald,Arial,sans-serif;font-size:20px;font-weight:700;line-height:1;}
  .rm-stat .rm-emoji{font-size:22px;line-height:1;display:inline-block;}
  .rm-matchup{
    display:grid;grid-template-columns:72px minmax(0,1fr) 72px;
    gap:10px;align-items:center;width:100%;max-width:340px;margin:0 auto;
  }
  .rm-team-card{
    background:#fff;border-radius:8px;padding:8px 6px;
    display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;
    min-height:78px;box-shadow:0 2px 8px rgba(0,0,0,.25);
  }
  .rm-team-logo{
    width:42px;height:42px;object-fit:contain;display:block;
  }
  .rm-team-name{
    font-size:10px;font-weight:700;color:#1a2230;line-height:1.15;
    text-align:center;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }
  .rm-matchup-cta{
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    gap:6px;min-width:0;width:100%;
  }
  .rm-buy-ticket{
    display:inline-flex;align-items:center;justify-content:center;
    background:#ff4400;color:#fff !important;
    font-family:Oswald,Arial,sans-serif;font-size:15px;font-weight:700;
    letter-spacing:.04em;text-transform:uppercase;
    border-radius:8px;padding:14px 10px;min-height:52px;width:100%;
    box-shadow:0 4px 12px rgba(255,68,0,.35);
  }
  .rm-buy-ticket:hover{background:#e63d00;color:#fff;}
  .rm-event-when{
    grid-column:1 / -1;justify-self:center;width:100%;
    font-family:Inter,Arial,sans-serif;font-size:14px;font-weight:800;
    line-height:1.2;color:#fff;text-align:center;
    text-shadow:0 1px 4px rgba(0,0,0,.45);
    white-space:normal;overflow-wrap:anywhere;max-width:100%;
    padding-top:2px;
  }

  .rm-foot-card{
    border:1px solid rgba(255,255,255,.12);border-radius:var(--rm-radius);
    min-height:118px;padding:14px;
    background-image:var(--rm-band);
    background-repeat:no-repeat;
    background-size:cover;
    background-position:center;
  }
  .rm-foot-sdx{
    grid-column:auto;
    background:#fff;
    background-image:none;
    border:1px solid rgba(22,29,53,.12);
    border-radius:12px;
    min-height:0;
    min-width:0;
    padding:8px 8px 10px;
    box-shadow:0 4px 16px rgba(8,12,22,.1);
  }
  .rm-sdx-tabs{
    display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:4px;
    padding:0 2px 6px;margin:0 0 6px;
    border-bottom:1px solid rgba(22,29,53,.1);
  }
  .rm-sdx-tab{
    appearance:none;-webkit-appearance:none;cursor:pointer;
    border:0;border-radius:999px;
    padding:8px 12px;min-height:44px;
    font-family:Inter,system-ui,sans-serif;font-size:11px;font-weight:700;
    line-height:1.1;color:#1a2238;background:#eef0f4;
    transition:transform .15s ease, box-shadow .15s ease, background .15s ease, color .15s ease;
    text-decoration:none;display:inline-flex;align-items:center;justify-content:center;
  }
  .rm-sdx-tab:hover{transform:translateY(-1px);}
  .rm-sdx-tab.is-active{
    color:#fff;
    background:linear-gradient(90deg,#e11d2e 0%,#ff6a4a 100%);
    box-shadow:0 3px 10px rgba(225,29,46,.24);
  }
  a.rm-sdx-see-all{
    color:#1a3a66;
    background:transparent;
    box-shadow:none;
    border-radius:0;
    padding:8px 4px;
    text-decoration:underline;
    text-underline-offset:3px;
  }
  a.rm-sdx-see-all:hover{
    color:#0b2545;
    background:transparent;
    transform:none;
  }
  .rm-sdx-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:10px 8px;
    width:100%;
    min-width:0;
    align-items:start;
  }
  .rm-sdx-grid[data-rm-capper-count="1"]{
    grid-template-columns:1fr;
    justify-items:center;
  }
  .rm-sdx-grid[data-rm-capper-count="1"] .rm-sdx-card{
    max-width:280px;
  }
  .rm-sdx-grid[data-rm-capper-count="3"] .rm-sdx-card:last-child{
    grid-column:1/-1;justify-self:center;max-width:min(100%,280px);
  }
  .rm-sdx-empty{
    grid-column:1/-1;width:100%;margin:0;padding:16px 8px;text-align:center;
    font-family:Inter,system-ui,sans-serif;font-size:12px;font-weight:600;color:#5b647a;
  }
  .rm-sdx-card{
    display:flex;flex-direction:column;align-items:center;text-align:center;
    text-decoration:none;color:inherit;
    width:100%;max-width:100%;min-width:0;
    isolation:isolate;
  }
  .rm-sdx-pic{
    width:48px;height:48px;border-radius:50%;overflow:hidden;
    background:#e8ebf2;flex-shrink:0;
    box-shadow:0 2px 8px rgba(8,12,22,.16);
    position:relative;z-index:2;
    margin:0 auto -10px;
  }
  .rm-sdx-pic img{
    width:100%;height:100%;object-fit:cover;object-position:center top;display:block;
  }
  .rm-sdx-fallback{
    display:flex;align-items:center;justify-content:center;width:100%;height:100%;
    font-family:Oswald,Arial,sans-serif;font-size:24px;font-weight:700;color:#1a2238;
  }
  .rm-sdx-info{
    position:relative;z-index:1;
    margin-top:0;width:100%;max-width:100%;
    padding:18px 6px 6px;
    background:#fff;border-radius:10px;
    box-shadow:
      0 0 0 1px rgba(214,140,148,.4),
      2px 2px 0 0 #c9d4e3,
      0 4px 10px rgba(8,12,22,.06);
  }
  .rm-sdx-info::before{
    content:"";
    position:absolute;left:50%;top:-5px;
    width:10px;height:10px;
    transform:translateX(-50%) rotate(45deg);
    background:#fff;
    border-left:1px solid rgba(214,140,148,.4);
    border-top:1px solid rgba(214,140,148,.4);
  }
  .rm-sdx-name{
    display:block;margin-bottom:1px;
    font-family:Inter,system-ui,sans-serif;font-size:13px;font-weight:800;
    color:#1a1640;line-height:1.2;
    overflow-wrap:anywhere;word-break:break-word;
  }
  .rm-sdx-sub{
    display:block;margin-bottom:1px;
    font-family:Inter,system-ui,sans-serif;font-size:10px;font-weight:600;
    color:#5b647a;line-height:1.2;
  }
  .rm-sdx-record{
    display:block;
    font-family:Inter,system-ui,sans-serif;font-size:11px;font-weight:600;
    color:#3f9b4a;line-height:1.35;
  }
  .rm-foot-sdx.is-loading .rm-sdx-grid{opacity:.7;}
  .rm-foot-flex{
    display:flex;align-items:center;justify-content:center;
    background-position:center;
  }
  .rm-foot-flex.rm-foot-purchase{
    position:relative;
    align-items:stretch;
    padding:20px 22px 14px 18px;
    background-image:var(--rm-band);
    background-size:300% 100%;
    background-position:0% 0;
    background-repeat:no-repeat;
    border:1px solid rgba(255,255,255,.18);
    border-radius:12px;
    box-shadow:0 8px 18px rgba(40,8,20,.22), inset 0 1px 0 rgba(255,255,255,.16);
  }
  /* Shared VIP 5-Pack (partials/vip-5pack-box) — marquee dark chrome */
  .vip-5pack--marquee{
    position:relative;width:100%;
    font-family:Inter,Arial,sans-serif;color:#fff;
  }
  .vip-5pack--marquee .vip-5pack-inner{
    position:relative;width:100%;display:flex;flex-direction:column;align-items:stretch;
    min-width:0;gap:8px;padding:0;
  }
  .vip-5pack--marquee .vip-5pack-save{
    position:absolute;top:6px;right:8px;z-index:1;
    padding:4px 8px;border-radius:999px;
    background:rgba(255,255,255,.16);
    border:1px solid rgba(255,255,255,.22);
    font-size:11px;font-weight:700;letter-spacing:.03em;line-height:1.2;color:#ffd84a;
  }
  .vip-5pack--marquee .vip-5pack-eyebrow{display:none;}
  .vip-5pack--marquee .vip-5pack-head{padding-right:84px;}
  .vip-5pack--marquee .vip-5pack-title{
    font-family:Oswald,Arial,sans-serif;
    font-size:clamp(18px,2vw,22px);font-weight:700;letter-spacing:.04em;
    line-height:1.1;color:#ffd84a;margin:0;text-transform:uppercase;
  }
  .vip-5pack--marquee .vip-5pack-sub{
    margin:4px 0 0;font-size:13px;font-weight:600;line-height:1.3;color:rgba(255,255,255,.88);
  }
  .vip-5pack--marquee .vip-5pack-pack{
    list-style:none;margin:0;padding:0;
    display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:8px;align-items:stretch;
  }
  .vip-5pack--marquee .vip-5pack-pack li{
    display:flex;flex-direction:column;align-items:center;justify-content:flex-start;
    min-width:0;padding:0;border:none;background:transparent;overflow:visible;
    text-align:center;box-sizing:border-box;
  }
  /* Marc snowglobe: circle photo + white gap + thick red ring on square price */
  .vip-5pack--marquee .vip-5pack-media{
    position:relative;z-index:1;display:block;width:52px;height:52px;margin:0 auto -14px;
    border-radius:50%;overflow:hidden;flex:0 0 52px;background:#fff;border:none;
    box-sizing:border-box;
    box-shadow:0 0 0 2px #fff,0 0 0 5px #9b1c1c,0 2px 8px rgba(0,0,0,.35);
  }
  .vip-5pack--marquee .vip-5pack-media img,
  .vip-5pack--marquee .vip-5pack-media video{
    width:100%;height:100%;object-fit:cover;object-position:center top;display:block;border-radius:50%;
    filter:saturate(.82);
  }
  .vip-5pack--marquee .vip-5pack-media-fallback{
    display:flex;align-items:center;justify-content:center;width:100%;height:100%;
    font-weight:700;color:#9b1c1c;background:#fff;border-radius:50%;
  }
  .vip-5pack--marquee .vip-5pack-pack-label{
    display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:2px;
    width:100%;min-height:44px;padding:16px 3px 6px;border-radius:4px;
    background:#140c10;border:1px solid rgba(255,255,255,.4);
  }
  .vip-5pack--marquee .vip-5pack-pack-name{
    font-size:11px;font-weight:700;line-height:1.1;color:#fff;
    max-width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;letter-spacing:-.02em;
  }
  .vip-5pack--marquee .vip-5pack-pack-price{
    display:inline-flex;align-items:center;justify-content:center;
    min-width:2.4rem;min-height:1.35rem;padding:1px 4px;border-radius:4px;
    border:1px solid rgba(255,216,74,.4);background:rgba(255,216,74,.1);
    font-size:13px;font-weight:800;line-height:1;color:#ffd84a;
  }
  .vip-5pack--marquee .vip-5pack-included{margin:0;}
  .vip-5pack--marquee .vip-5pack-included summary{
    display:inline-flex;align-items:center;gap:6px;
    min-height:44px;padding:0;cursor:pointer;list-style:none;
    font-size:13px;font-weight:600;line-height:1.2;color:rgba(255,255,255,.92);
    text-decoration:underline;text-underline-offset:3px;
  }
  .vip-5pack--marquee .vip-5pack-included summary::-webkit-details-marker{display:none;}
  .vip-5pack--marquee .vip-5pack-info{width:14px;height:14px;flex:0 0 auto;}
  .vip-5pack--marquee .vip-5pack-included ul{
    list-style:none;margin:0;padding:0 0 2px;
    display:flex;flex-wrap:wrap;gap:4px 12px;
    font-size:12px;font-weight:600;line-height:1.35;color:rgba(255,255,255,.92);
  }
  .vip-5pack--marquee .vip-5pack-hero{display:flex;align-items:baseline;flex-wrap:wrap;gap:8px;}
  .vip-5pack--marquee .vip-5pack-hero-price{
    font-family:Oswald,Arial,sans-serif;
    font-size:28px;font-weight:700;line-height:1;letter-spacing:.01em;color:#fff;
  }
  .vip-5pack--marquee .vip-5pack-retail{
    font-family:Oswald,Arial,sans-serif;
    font-size:19px;font-weight:600;line-height:1;color:rgba(255,255,255,.8);
  }
  .vip-5pack--marquee .vip-5pack-retail s{
    text-decoration:line-through;text-decoration-thickness:2px;text-decoration-color:rgba(255,255,255,.9);
  }
  .vip-5pack--marquee .vip-5pack-note{
    font-size:11px;font-weight:700;color:#ffd84a;text-transform:uppercase;
  }
  .vip-5pack--marquee .vip-5pack-vip{
    display:flex;align-items:center;gap:6px;
    margin:0;font-size:13px;font-weight:600;line-height:1.3;color:#fff;
  }
  .vip-5pack--marquee .vip-5pack-check{width:14px;height:14px;flex:0 0 auto;color:#ffd84a;}
  .vip-5pack--marquee .vip-5pack-token{
    margin:0;font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#ffd84a;
  }
  .vip-5pack--marquee a.vip-5pack-join{
    display:flex;align-items:center;justify-content:center;gap:8px;
    width:100%;min-height:44px;margin-top:16px;padding:8px 16px;
    border-radius:12px;background:#fff;color:#4a1230;
    font-family:Oswald,Arial,sans-serif;font-weight:700;
    font-size:16px;letter-spacing:.04em;text-transform:uppercase;text-decoration:none;
  }
  .vip-5pack--marquee a.vip-5pack-join:hover{background:#ffd84a;color:#1a0c1e;}

  .rm-foot-mix{
    position:relative;overflow:hidden;
    display:flex;align-items:center;justify-content:center;
    padding:12px;
    background-image:
      linear-gradient(180deg,rgba(6,10,20,.52) 0%,rgba(6,10,20,.7) 100%),
      var(--rm-daypart-bg, none);
    background-size:cover, cover;
    background-position:center, center;
    background-repeat:no-repeat;
  }
  /* Spotlight: warm light from off-canvas top-right (around the corner) */
  .rm-foot-mix::after{
    content:"";
    position:absolute;
    top:-35%;right:-28%;
    width:85%;height:95%;
    pointer-events:none;z-index:2;
    background:radial-gradient(
      ellipse 70% 65% at 70% 35%,
      rgba(255,236,180,.72) 0%,
      rgba(255,210,120,.38) 28%,
      rgba(255,180,80,.14) 52%,
      rgba(255,160,60,0) 72%
    );
    mix-blend-mode:screen;
  }
  .rm-foot-mix.rm-foot-records{
    background-image:var(--rm-band);
    background-size:cover;
    background-position:center;
    padding:10px 12px;
    align-items:stretch;
  }
  .rm-foot-mix .rm-daypart,
  .rm-foot-mix .rm-records{position:relative;z-index:1;}
  .rm-records{
    width:100%;display:flex;flex-direction:column;gap:8px;min-height:100%;
  }
  .rm-records-brand{
    display:flex;align-items:baseline;justify-content:center;flex-wrap:wrap;gap:4px;
    align-self:center;width:fit-content;max-width:100%;
    background:#05080f;border:1px solid rgba(255,255,255,.55);
    padding:4px 12px;border-radius:2px;
    font-family:Inter,Arial,sans-serif;font-style:italic;font-weight:800;
    font-size:clamp(12px,1.6vw,15px);color:#fff;letter-spacing:.01em;
    white-space:nowrap;
  }
  .rm-records-data{color:#f5a623;font-style:italic;}
  .rm-records-marquee{
    font-style:italic;color:#fff;
    border-bottom:2px solid #f5a623;padding-bottom:0;line-height:1.1;
  }
  .rm-records-dot{font-style:normal;margin:0 2px;}
  .rm-records-body{
    flex:1;display:grid;
    grid-template-columns:auto minmax(0,1fr) auto;
    gap:10px 14px;align-items:center;min-height:0;
  }
  .rm-records-side{
    display:flex;flex-direction:column;gap:14px;
    font-family:Inter,Arial,sans-serif;font-style:italic;font-weight:800;
    font-size:clamp(13px,1.7vw,16px);color:#fff;line-height:1.1;
    text-shadow:0 1px 3px rgba(0,0,0,.45);
  }
  .rm-records-side span.is-active{
    text-decoration:underline;text-underline-offset:3px;
  }
  .rm-records-board{
    display:grid;grid-template-columns:1.2fr .9fr;gap:0;
    background:#0c1e3d;border-radius:4px;overflow:hidden;
    border:1px solid rgba(255,255,255,.18);
    min-width:0;justify-self:center;width:100%;max-width:220px;
  }
  .rm-records-wl{
    display:grid;grid-template-columns:1fr 1fr;gap:0;
  }
  .rm-records-cell{display:flex;flex-direction:column;min-width:0;}
  .rm-records-h{
    text-align:center;font-size:11px;font-weight:700;color:#fff;
    padding:5px 4px 4px;background:#0c1e3d;letter-spacing:.02em;
  }
  .rm-records-v{
    margin:0 5px 6px;background:#fff;color:#111;
    font-family:'Source Serif 4',Georgia,serif;font-size:clamp(26px,3.2vw,34px);
    font-weight:700;line-height:1.1;text-align:center;padding:8px 4px 6px;
    border-bottom:3px solid #f58220;border-radius:2px;
  }
  .rm-records-profit{
    display:flex;flex-direction:column;align-items:center;justify-content:space-between;
    background:#fff;color:#111;padding:8px 8px 10px;min-height:100%;
  }
  .rm-records-profit-k{
    font-family:'Source Serif 4',Georgia,serif;font-size:14px;font-weight:700;line-height:1.1;
  }
  .rm-records-profit-v{
    font-family:'Source Serif 4',Georgia,serif;font-size:clamp(22px,2.8vw,28px);
    font-weight:700;line-height:1;margin-top:auto;
  }
  .rm-foot-note{
    margin:0;padding:8px 12px;text-align:center;
    font-family:'Source Serif 4',Georgia,serif;font-style:italic;
    font-size:15px;line-height:1.45;color:#fff;
    text-shadow:0 1px 8px rgba(0,0,0,.35);
  }
  .rm-daypart{
    width:100%;display:flex;flex-direction:column;gap:10px;
  }
  .rm-countdown{
    display:flex;align-items:center;gap:10px;flex-wrap:wrap;
    background:rgba(8,12,22,.72);border:1px solid rgba(255,255,255,.2);
    border-radius:12px;padding:10px 12px;
  }
  .rm-countdown-label{
    display:flex;flex-direction:column;align-items:flex-start;gap:2px;min-width:78px;
  }
  .rm-countdown-kicker{
    font-size:11px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:#fff;
  }
  .rm-countdown-next{
    font-family:Oswald,Arial,sans-serif;font-size:13px;font-weight:700;color:#ffd166;line-height:1.1;
  }
  .rm-countdown-arrow{
    color:#ff4d4f;font-size:18px;line-height:1;margin-top:2px;
    transform:rotate(-12deg);display:inline-block;
  }
  .rm-countdown-grid{
    display:grid;grid-template-columns:repeat(4,minmax(42px,1fr));gap:0;flex:1;min-width:0;
  }
  .rm-countdown-unit{
    text-align:center;padding:0 6px;border-left:1px solid rgba(255,255,255,.22);
  }
  .rm-countdown-unit:first-child{border-left:0;}
  .rm-countdown-val{
    display:block;font-family:Oswald,Arial,sans-serif;font-size:clamp(20px,3vw,28px);
    font-weight:700;color:#fff;line-height:1;
  }
  .rm-countdown-lab{
    display:block;margin-top:3px;font-size:10px;font-weight:600;color:rgba(255,255,255,.8);
  }
  .rm-shell.is-evening .rm-foot-note{
    text-shadow:0 1px 4px rgba(0,0,0,.45);
  }

  .rm-authbar{
    display:grid;
    grid-template-columns:minmax(0,1fr) minmax(0,1fr);
    align-items:center;gap:12px 16px;
    padding:10px 14px;border-radius:14px;
    border:1px solid rgba(255,255,255,.14);
    background:rgba(8,12,22,.92);
  }
  .rm-auth-left{
    display:flex;align-items:center;gap:10px;min-width:0;justify-self:start;
  }
  .rm-auth-form{display:flex;align-items:center;gap:8px;min-width:0;flex-wrap:wrap;}
  .rm-auth-form input{
    flex:1;min-width:140px;max-width:220px;border:0;border-radius:6px;padding:10px 12px;
    font-size:13px;outline:none;background:#fff;color:#111;
  }
  .rm-btn{
    display:inline-flex;align-items:center;justify-content:center;
    border-radius:6px;padding:10px 16px;font-size:14px;font-weight:700;
    white-space:nowrap;color:#fff;
  }
  .rm-btn-register{background:#f58220;color:#fff;}
  .rm-btn-signin{background:#1f4e8c;color:#fff;}
  .rm-auth-nav{
    display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;
    justify-self:center;
  }
  .rm-auth-nav a{
    color:#fff;font-size:14px;font-weight:700;text-decoration:underline;
    text-underline-offset:3px;white-space:nowrap;
  }
  .rm-auth-nav a.is-active,
  .rm-auth-nav a:hover{color:#f58220;}
  .rm-auth-nav a[data-rm-qual-open]{cursor:pointer;}
  .rm-auth-right{
    display:flex;align-items:center;justify-content:flex-end;gap:10px;
    justify-self:end;min-width:0;
  }
  .rm-auth-flag{
    width:28px;height:21px;object-fit:cover;flex-shrink:0;
    border-radius:2px;box-shadow:0 0 0 1px rgba(255,255,255,.25);
  }
  .rm-tagline{
    font-family:Inter,system-ui,sans-serif;font-style:italic;
    font-size:15px;font-weight:500;color:#fff;white-space:nowrap;
    text-shadow:0 1px 6px rgba(0,0,0,.45);
  }

  @media (max-width:1100px){
    .rm-sdx-tab{font-size:11px;padding:8px 10px;min-height:44px;}
    .rm-sdx-pic{width:44px;height:44px;}
    .rm-sdx-card{max-width:none;width:100%;}
  }
  @media (max-width:980px){
    .rm-page{
      padding-left:max(14px, env(safe-area-inset-left, 0px));
      padding-right:max(14px, env(safe-area-inset-right, 0px));
    }
    .rm-marquee-nav .rm-side{min-height:44px;padding:10px 4px;}
    .rm-btn{min-height:44px;}
    .rm-auth-form input{font-size:16px;min-height:44px;}
    .rm-risk .rm-dash-filter select,
    .rm-dash-filter select{min-height:44px;font-size:16px;}
    .rm-risk .rm-dash-filter-reset{min-height:44px;}
    .rm-sdx-tab{white-space:normal;text-align:center;flex:1 1 auto;}
    .rm-page{
      display:flex;flex-direction:column;gap:16px;
    }
    .rm-grid,.rm-board,.rm-mid-left{display:contents;}
    .rm-hero,.rm-grid,.rm-board{margin-bottom:0;}
    .rm-hero{order:1;}
    .rm-buzz{order:2;}
    .rm-marquee{order:3;}
    .rm-foot-purchase{order:4;width:100%;}
    .rm-experts{order:5;height:auto;min-height:0;}
    .rm-risk{order:6;width:100%;}
    .rm-authbar{order:7;}
    .rm-foot-sdx{display:none;}
    .rm-mid-left{gap:12px;}
    .rm-mid-left .rm-foot-purchase,
    .rm-buzz-head,
    .rm-marquee,
    .rm-risk .rm-qual-banner,
    .rm-experts{
      background-size:100% 100%;
      background-position:0 0;
    }
    .rm-foot-flex{background-position:center;}
    .rm-sdx-card{width:100%;max-width:none;}
    .rm-sdx-info{padding:16px 6px 6px;}
    .rm-authbar{grid-template-columns:1fr;justify-items:center;}
    .rm-auth-left,.rm-auth-right{justify-self:center;width:100%;justify-content:center;flex-wrap:wrap;}
    .rm-auth-form{justify-content:center;}
    .rm-auth-form input{max-width:none;}
    .rm-auth-nav{justify-self:center;}
    .rm-tagline{white-space:normal;text-align:center;}
    .rm-hero{
      grid-template-columns:1fr;justify-items:stretch;
      padding:12px;gap:12px;
      overflow:hidden;
    }
    .rm-hero-welcome{display:none;}
    .rm-hero-brand-block{grid-column:auto;justify-self:stretch;max-width:none;order:3;width:100%;}
    .rm-hero-mlogo{width:44px;}
    .rm-hero-brand{font-size:13px;}
    .rm-hero-title{font-size:clamp(18px,5.5vw,24px);}
    .rm-hero-schedule{font-size:12px;padding:8px 12px;white-space:normal;}
    .rm-hero-copy-main{padding:10px 12px;gap:10px;}
    /* Inline weather row — greeting sits inside the glass, no extra box */
    .rm-weather-card{
      justify-self:stretch;order:1;
      width:100%;max-width:none;box-sizing:border-box;
      margin:0;
      padding:12px 14px;
      gap:8px 12px;
      border-radius:16px;
      grid-template-columns:auto auto minmax(0,1fr) auto;
      align-items:center;
    }
    .rm-weather-hello{
      display:flex;flex-direction:column;justify-content:center;align-items:flex-end;
      position:relative;z-index:1;min-width:0;
      text-align:right;color:#fff;gap:0;
    }
    .rm-weather-hello-line{
      font-family:Inter,Arial,sans-serif;font-style:italic;font-weight:700;
      font-size:clamp(20px,5.6vw,24px);line-height:1.15;color:#fff;
      white-space:nowrap;
      text-shadow:0 1px 2px rgba(0,0,0,.45);
    }
    .rm-weather-hello-name{
      font-family:Inter,Arial,sans-serif;font-weight:800;
      font-size:clamp(22px,6vw,26px);line-height:1.1;color:#fff;
      letter-spacing:-.02em;white-space:nowrap;
      text-shadow:0 1px 2px rgba(0,0,0,.45);
    }
    .rm-weather-icon{
      position:static;left:auto;top:auto;transform:none;
      width:44px;height:44px;
      filter:drop-shadow(0 4px 8px rgba(15,23,42,.3));
    }
    .rm-weather-icon img{width:44px;height:44px;}
    .rm-weather-emoji{font-size:40px;line-height:1;}
    .rm-weather-temp{
      font-size:32px;padding-left:0;line-height:1;
      grid-column:auto;
    }
    .rm-weather-body{
      overflow:hidden;min-width:0;justify-self:stretch;
    }
    .rm-weather-desc{font-size:14px;}
    .rm-weather-forecast{font-size:12px;}
    .rm-weather-when{font-size:11px;}
    .rm-weather-desc,
    .rm-weather-forecast,
    .rm-weather-when{
      overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:100%;
    }
  }
  @media (max-width:560px){
    .rm-page{
      padding-left:max(12px, env(safe-area-inset-left, 0px));
      padding-right:max(12px, env(safe-area-inset-right, 0px));
    }
    .rm-experts-switch{display:flex;flex-direction:column;align-items:stretch;gap:6px;}
    .rm-experts-tabs{order:1;width:100%;}
    .rm-experts-brand{
      position:static;transform:none;left:auto;top:auto;order:2;
      text-align:center;padding:4px 0;
    }
    .rm-expert{height:auto;min-height:44px;max-height:none;}
    .rm-team-name,
    .rm-expert-name{
      white-space:normal;overflow:hidden;text-overflow:unset;
      display:-webkit-box;-webkit-line-clamp:2;line-clamp:2;-webkit-box-orient:vertical;
    }
    .vip-5pack--marquee .vip-5pack-media{width:44px;height:44px;flex-basis:44px;margin-bottom:-12px;}
    .vip-5pack--marquee .vip-5pack-pack-name{font-size:10px;letter-spacing:-.03em;}
    .vip-5pack--marquee .vip-5pack-pack-price{font-size:11px;}
    .rm-risk .rm-dash-filter-reset{min-height:44px;}
    .rm-stats{grid-template-columns:repeat(3,minmax(0,1fr));max-width:100%;}
    .rm-hero{padding:10px;gap:10px;margin-bottom:12px;}
    .rm-weather-card{
      padding:10px 12px;gap:6px 10px;border-radius:14px;
      grid-template-columns:auto auto minmax(0,1fr);
    }
    .rm-weather-hello{
      grid-column:3;grid-row:1;max-width:none;
      align-items:flex-end;text-align:right;
    }
    .rm-weather-body{grid-column:1 / -1;grid-row:2;}
    .rm-weather-icon{width:38px;height:38px;}
    .rm-weather-icon img{width:38px;height:38px;}
    .rm-weather-emoji{font-size:34px;}
    .rm-weather-temp{font-size:28px;}
    .rm-weather-desc{font-size:13px;}
    .rm-weather-forecast,.rm-weather-when{font-size:11px;}
    .rm-weather-hello-line{font-size:20px;}
    .rm-weather-hello-name{font-size:22px;}
    .rm-hero-mlogo{width:40px;}
    .rm-hero-schedule{font-size:11px;padding:7px 10px;}
    .rm-sdx-tabs{gap:6px;padding-bottom:6px;margin-bottom:6px;}
    .rm-sdx-tab{padding:8px 10px;font-size:11px;min-height:44px;}
    .rm-sdx-grid{gap:10px 8px;}
    .rm-sdx-card{width:100%;max-width:none;}
    .rm-sdx-pic{width:44px;height:44px;}
    .rm-sdx-info{max-width:100%;padding:16px 6px 6px;}
    .rm-sdx-name{font-size:12px;}
    .rm-sdx-sub{font-size:9px;}
    .rm-sdx-record{font-size:10px;}
  }
  @media (max-width:380px){
    .rm-weather-card{
      grid-template-columns:auto auto minmax(0,1fr);
      padding:10px;
    }
    .rm-weather-icon{width:34px;height:34px;}
    .rm-weather-icon img{width:34px;height:34px;}
    .rm-weather-emoji{font-size:30px;}
    .rm-weather-temp{font-size:26px;}
    .rm-weather-body{grid-column:1 / -1;grid-row:2;}
    .rm-weather-hello{
      grid-column:3;grid-row:1;max-width:none;
      align-items:flex-end;text-align:right;
    }
    .vip-5pack--marquee .vip-5pack-pack{grid-template-columns:repeat(3,minmax(0,1fr));}
  }

  @media (max-width:980px) and (max-height:480px) and (orientation:landscape){
    .rm-hero{padding:8px;gap:8px;margin-bottom:8px;}
    .rm-hero-welcome{display:none;}
    .rm-hero-copy-main{padding:8px 10px;gap:8px;}
    .rm-hero-schedule{padding:6px 10px;}
  }

  /* Risk & Return banner (on-page panel) */
  .rm-qual-banner{
    background:#0b2545;border:3px solid #ff6b2c;border-radius:14px;
    padding:12px 14px 10px;margin-bottom:6px;
  }
  .rm-qual-banner-row{
    display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:8px;
    background:#fff;border-radius:8px;padding:6px 12px;
  }
  .rm-qual-banner-title{
    font-family:Oswald,Arial,sans-serif;font-size:clamp(16px,2.6vw,24px);font-weight:700;
    color:#0b2545;text-align:center;letter-spacing:.04em;line-height:1.15;
  }
  .rm-qual-banner-logo{display:flex;align-items:center;justify-content:center;}
  .rm-qual-banner-logo img{display:block;max-width:min(130px,26vw);max-height:48px;width:auto;height:auto;object-fit:contain;}
  .rm-qual-banner-sub{
    margin:10px 0 2px;text-align:center;color:#fff;
    font-family:Oswald,Arial,sans-serif;font-size:clamp(14px,2.2vw,18px);font-weight:600;line-height:1.2;
  }

  .rm-dash{font-family:Inter,system-ui,sans-serif;color:#16202e;}
  .rm-dash-filters{
    display:flex;flex-wrap:wrap;align-items:flex-end;gap:10px;
    margin:0 0 12px;padding:10px 12px;
    background:#fff;border:1px solid #e4e7ec;border-radius:10px;
  }
  .rm-dash-filter{
    display:flex;flex-direction:column;gap:4px;min-width:0;flex:1 1 120px;
  }
  .rm-dash-filter span{
    font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#6b7686;
  }
  .rm-dash-filter select{
    appearance:none;-webkit-appearance:none;
    width:100%;min-height:38px;border:1px solid #d0d5dd;border-radius:8px;
    background:#f8fafc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%230b2545' d='M1 1l5 5 5-5'/%3E%3C/svg%3E") no-repeat right 12px center;
    padding:8px 34px 8px 12px;
    font-family:Inter,system-ui,sans-serif;font-size:13px;font-weight:600;color:#0b2545;
    outline:none;cursor:pointer;
  }
  .rm-dash-filter select:focus{
    border-color:#ff6b2c;box-shadow:0 0 0 3px rgba(255,107,44,.18);
  }
  .rm-dash-filter-reset{
    appearance:none;border:0;border-radius:8px;min-height:44px;padding:8px 14px;
    background:#0b2545;color:#fff;font-size:12px;font-weight:700;cursor:pointer;
    white-space:nowrap;flex:0 0 auto;
  }
  .rm-dash-filter-reset:hover{background:#122f5c;}
  .rm-dash-filter-reset:disabled,
  .rm-dash-filter select:disabled{opacity:.6;cursor:not-allowed;}
  .rm-dash-status{
    margin:8px 0 12px;text-align:center;
    font-size:13px;font-weight:600;color:#6b7686;
  }
  .rm-dash-kpi-row{
    display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px;
  }
  .rm-dash-kpi-row--3{grid-template-columns:repeat(4,minmax(0,1fr));}
  .rm-dash-kpi{
    background:#fff;border:1px solid #e4e7ec;border-radius:10px;
    padding:12px 14px;box-shadow:0 1px 0 rgba(11,37,69,.04);
  }
  .rm-dash-kpi-label{
    font-size:11px;color:#6b7686;text-transform:uppercase;letter-spacing:.05em;
    font-weight:700;margin-bottom:4px;
  }
  .rm-dash-kpi-val{
    font-family:Oswald,Arial,sans-serif;font-size:clamp(18px,2.4vw,24px);
    font-weight:700;color:#0b2545;line-height:1.15;
  }
  .rm-dash-kpi-sub{font-size:12px;color:#6b7686;margin-top:3px;font-weight:500;}
  .rm-dash .is-pos{color:#1e9e5b;}
  .rm-dash .is-neg{color:#d64545;}
  .rm-dash-section-label{
    font-size:11px;color:#6b7686;text-transform:uppercase;letter-spacing:.06em;
    font-weight:700;margin:16px 0 8px;
  }
  .rm-dash-chart-wrap{
    position:relative;width:100%;height:220px;margin-bottom:12px;
    background:#fff;border:1px solid #e4e7ec;border-radius:10px;padding:10px 8px 4px;
  }
  .rm-dash-month-grid{
    display:grid;grid-template-columns:repeat(auto-fill,minmax(108px,1fr));gap:8px;
    margin-bottom:8px;
  }
  .rm-dash-mo{
    background:#fff;border-radius:8px;padding:8px 10px;
    border:1px solid #e4e7ec;border-left-width:3px;
  }
  .rm-dash-mo.is-win{border-left-color:#1e9e5b;}
  .rm-dash-mo.is-lose{border-left-color:#d64545;}
  .rm-dash-mo-name{font-size:10px;color:#6b7686;font-weight:700;letter-spacing:.03em;}
  .rm-dash-mo-rec{font-size:13px;font-weight:700;color:#0b2545;margin-top:2px;}
  .rm-dash-mo-net{font-size:12px;font-weight:700;margin-top:2px;}

  @media (max-width:900px){
    .rm-dash-kpi-row,
    .rm-dash-kpi-row--3{grid-template-columns:repeat(2,minmax(0,1fr));}
    .rm-risk .rm-dash-month-grid{grid-template-columns:repeat(3,minmax(0,1fr));}
  }
  @media (max-width:560px){
    .rm-risk .rm-qual-header{padding:8px 6px 0;}
    .rm-qual-banner{padding:10px 10px 8px;border-radius:12px;}
    .rm-qual-banner-row{grid-template-columns:1fr;gap:6px;padding:8px;}
    .rm-qual-banner-logo img{max-height:40px;}
    .rm-dash-kpi-row,
    .rm-dash-kpi-row--3{grid-template-columns:1fr;}
    .rm-risk .rm-dash-kpi-row,
    .rm-risk .rm-dash-kpi-row--3{grid-template-columns:repeat(2,minmax(0,1fr));}
    .rm-risk .rm-dash-chart-wrap{height:120px;}
    .rm-dash-chart-wrap{height:200px;}
    .rm-dash-month-grid,
    .rm-risk .rm-dash-month-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
    .rm-dash-filters{padding:10px;}
    .rm-dash-filter{flex:1 1 calc(50% - 8px);}
    .rm-dash-filter-reset{width:100%;min-height:44px;}
    .rm-risk .rm-dash-filter-reset{min-height:44px;}
  }
</style>
