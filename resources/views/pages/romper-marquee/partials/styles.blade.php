<style>
  @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Source+Serif+4:ital,wght@0,400;0,600;1,600;1,700&display=swap');

  .rm-shell.is-morning{
    --rm-sky-1:#fbc54b;
    --rm-sky-2:#fba12b;
    --rm-sky-3:#ec5d11;
    --rm-sky-4:#a83204;
    --rm-sky-5:#d49e1e;
    --rm-panel:rgba(22,30,52,.72);
    --rm-panel-solid:rgba(10,24,46,.88);
    --rm-line:rgba(251,197,75,.28);
    --rm-orange:#fba12b;
    --rm-accent:#ec5d11;
    --rm-wash:linear-gradient(180deg,rgba(10,14,28,.55) 0%,rgba(8,10,20,.82) 55%,rgba(6,8,16,.94) 100%);
    /* Morning: dark → mid → light (into the rest of the day) — all bands parallel */
    --rm-band:linear-gradient(90deg,#1a1428 0%,#3d1f45 22%,#a83204 48%,#ec5d11 72%,#fbc54b 100%);
  }
  .rm-shell.is-afternoon{
    --rm-sky-1:#9ad0ff;
    --rm-sky-2:#5dade2;
    --rm-sky-3:#2e86c1;
    --rm-sky-4:#1a5276;
    --rm-sky-5:#f4c95f;
    --rm-panel:rgba(14,36,64,.7);
    --rm-panel-solid:rgba(12,30,56,.86);
    --rm-line:rgba(154,208,255,.28);
    --rm-orange:#f4c95f;
    --rm-accent:#2e86c1;
    --rm-wash:linear-gradient(180deg,rgba(12,40,78,.45) 0%,rgba(10,24,48,.78) 55%,rgba(6,12,24,.92) 100%);
    --rm-band:linear-gradient(90deg,#1a5276 0%,#2e86c1 28%,#5dade2 55%,#f4c95f 100%);
  }
  .rm-shell.is-evening{
    --rm-sky-1:#e84a9a;
    --rm-sky-2:#c11b72;
    --rm-sky-3:#7a1f5c;
    --rm-sky-4:#1a1450;
    --rm-sky-5:#0b0b3b;
    --rm-panel:rgba(11,11,59,.78);
    --rm-panel-solid:rgba(8,8,40,.9);
    --rm-line:rgba(232,74,154,.28);
    --rm-orange:#c11b72;
    --rm-accent:#e84a9a;
    --rm-wash:linear-gradient(180deg,rgba(11,11,59,.55) 0%,rgba(8,6,24,.82) 55%,rgba(5,4,12,.94) 100%);
    /* Evening: magenta → midnight navy → magenta */
    --rm-band:linear-gradient(135deg,#c11b72 0%,#8a1860 22%,#0b0b3b 50%,#1a1450 72%,#c11b72 100%);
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
    background-color:#070b14;
    background-image:var(--rm-wash);
    background-size:cover;
    background-position:center top;
    background-repeat:no-repeat;
    overflow:hidden;
  }
  .rm-shell::before{
    content:"";
    position:absolute;inset:0;
    background:linear-gradient(180deg, rgba(0,0,0,.2) 0%, rgba(0,0,0,.55) 100%);
    pointer-events:none;
  }
  .rm-shell *,.rm-shell *::before,.rm-shell *::after{box-sizing:border-box;}
  .rm-shell a{color:inherit;text-decoration:none;}

  .rm-chrome{
    position:relative;z-index:2;
    min-height:54px;
    background:var(--rm-band);
    border-bottom:1px solid rgba(255,255,255,.12);
  }
  .rm-chrome-bar{
    max-width:1280px;margin:0 auto;width:100%;
    min-height:54px;
  }

  .rm-page{
    position:relative;z-index:1;
    max-width:1280px;width:100%;
    margin:0 auto;
    padding:clamp(14px,2.4vw,22px);
  }

  .rm-hero{
    display:grid;
    grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);
    align-items:center;gap:12px 16px;
    padding:12px 16px;border-radius:14px;margin-bottom:16px;
    background:var(--rm-band);
    box-shadow:0 12px 30px rgba(0,0,0,.35);
    border:1px solid rgba(255,255,255,.16);
  }
  .rm-hero-copy{min-width:0;justify-self:start;}
  .rm-hero-brand{font-size:16px;font-weight:700;opacity:.95;letter-spacing:.02em;color:#fff;}
  .rm-hero-title{
    display:flex;align-items:center;gap:8px;flex-wrap:wrap;
    font-family:Oswald,Arial,sans-serif;font-weight:700;
    font-size:clamp(24px,3.6vw,34px);line-height:1.05;margin-top:2px;
    color:#fff;text-shadow:0 2px 10px rgba(0,0,0,.25);
  }
  .rm-hero-title-icon{
    width:28px;height:28px;object-fit:contain;flex-shrink:0;
    border-radius:6px;background:rgba(0,0,0,.25);
  }
  .rm-hero-logo-wrap{
    justify-self:center;
    width:104px;height:104px;border-radius:12px;
    background:#fff;padding:5px;
    box-shadow:0 4px 14px rgba(0,0,0,.28);
    display:flex;align-items:center;justify-content:center;
  }
  .rm-hero-logo{
    width:100%;height:100%;object-fit:contain;border-radius:8px;display:block;
  }
  .rm-weather-card{
    justify-self:end;
    background:linear-gradient(135deg,#74c0fc 0%,#4dabf7 40%,#4263eb 100%);
    border-radius:16px;padding:10px 12px;min-width:168px;max-width:210px;width:100%;
    position:relative;overflow:hidden;
    box-shadow:0 4px 12px rgba(15,23,42,.35);
  }
  .rm-weather-top{
    display:flex;align-items:flex-start;justify-content:space-between;gap:8px;
  }
  .rm-weather-details{flex:1;min-width:0;}
  .rm-weather-greeting{
    color:#fff;
    font-family:Oswald,Arial,sans-serif;font-size:11px;font-weight:700;
    letter-spacing:.08em;text-transform:uppercase;
    max-width:100%;word-break:break-word;
  }
  .rm-weather-temp{
    font-family:Oswald,Arial,sans-serif;font-size:28px;font-weight:700;
    color:#fff;margin-top:2px;line-height:1;
  }
  .rm-weather-desc{
    font-size:11px;color:#e0f2fe;font-weight:600;letter-spacing:.02em;
    line-height:1.2;margin-top:2px;max-width:100%;word-break:break-word;
  }
  .rm-weather-icon{
    flex:0 0 auto;font-size:30px;line-height:1;text-align:center;
    filter:drop-shadow(0 2px 4px rgba(15,23,42,.4));
  }
  .rm-weather-icon img{display:block;width:36px;height:36px;margin:0 auto;}
  .rm-weather-name{
    font-family:Oswald,Arial,sans-serif;font-size:13px;font-weight:700;
    color:#fff;text-align:left;margin-top:6px;letter-spacing:.04em;
  }
  .rm-shell.is-evening .rm-buzz-head .rm-label,
  .rm-shell.is-evening .rm-buzz-head .rm-date{
    color:#fff;
  }

  .rm-grid{
    display:grid;
    grid-template-columns:minmax(240px,1fr) minmax(280px,1.25fr) minmax(240px,1fr);
    gap:16px;margin-bottom:16px;
  }

  .rm-experts{
    background:rgba(10,24,46,.94);
    border:1px solid rgba(255,255,255,.1);border-radius:var(--rm-radius);
    padding:16px 14px 14px;
  }
  .rm-experts-head{
    font-family:Oswald,Arial,sans-serif;font-size:16px;font-weight:700;letter-spacing:.06em;
    text-transform:uppercase;color:#f5b942;margin:0 0 12px 4px;
  }
  .rm-expert{
    display:flex;align-items:center;gap:12px;
    padding:10px 8px;border-radius:10px;
  }
  .rm-expert + .rm-expert{margin-top:4px;}
  a.rm-expert:hover{background:rgba(255,255,255,.05);}
  .rm-avatar{
    width:56px;height:56px;border-radius:50%;flex:0 0 56px;
    display:inline-flex;align-items:center;justify-content:center;
    background:#7a1f3d;color:#fff;
    font-family:'Source Serif 4',Georgia,serif;font-size:15px;font-weight:700;
    line-height:1;border:2px solid rgba(255,255,255,.25);
    overflow:hidden;
  }
  .rm-avatar-img{object-fit:cover;padding:0;background:#243556;}
  .rm-expert-meta{flex:1;min-width:0;}
  .rm-expert-name{
    font-family:'Source Serif 4',Georgia,serif;
    font-size:17px;font-weight:700;line-height:1.2;color:#fff;
  }
  .rm-expert-yday{
    font-family:'Source Serif 4',Georgia,serif;
    font-size:16px;color:rgba(200,210,230,.85);margin-top:3px;
  }
  .rm-l10{
    font-family:'Source Serif 4',Georgia,serif;
    font-weight:700;font-size:15px;border-radius:999px;padding:7px 14px;
    min-width:52px;text-align:center;
    background:#fff;color:#1a6b3c;
    border:0;box-shadow:0 1px 3px rgba(0,0,0,.22);
  }
  .rm-l10-num{display:inline-block;color:#1a6b3c;}

  .rm-buzz{
    background:rgba(255,250,244,.97);color:#1a2230;border-radius:var(--rm-radius);
    border:2px solid #f58220;overflow:hidden;
    display:flex;flex-direction:column;min-height:100%;
  }
  .rm-buzz-head{
    display:flex;align-items:center;justify-content:space-between;gap:10px;
    padding:10px 14px;
    background:var(--rm-band);
  }
  .rm-buzz-head .rm-label{
    font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:18px;color:#fff;
  }
  .rm-buzz-head-right{display:inline-flex;align-items:center;gap:8px;}
  .rm-buzz-head .rm-date{font-size:12px;font-weight:700;color:rgba(255,255,255,.9);}
  .rm-bee{
    width:28px;height:28px;border-radius:50%;background:#fff;
    border:2px solid rgba(255,255,255,.7);display:inline-flex;align-items:center;justify-content:center;
    box-shadow:0 0 0 2px rgba(41,22,72,.35);
    font-size:15px;line-height:1;
  }
  .rm-buzz-body{
    padding:14px 16px 8px;flex:1;
    font-family:'Source Serif 4',Georgia,serif;
    font-size:14.5px;line-height:1.55;color:#2b3340;
  }
  .rm-buzz-greeting{font-weight:600;margin:0 0 10px;font-size:15px;}
  .rm-buzz-copy p{margin:0 0 10px;}
  .rm-buzz-foot{
    display:flex;align-items:flex-end;justify-content:flex-end;gap:12px;
    padding:8px 16px 14px;
  }
  .rm-buzz-more{
    color:#e65100;font-family:Oswald,Arial,sans-serif;font-size:15px;
    font-weight:700;letter-spacing:.04em;white-space:nowrap;
  }

  .rm-marquee{
    background:var(--rm-panel-solid);
    border:1.5px solid var(--rm-sky-2);border-radius:var(--rm-radius);
    padding:12px 14px 16px;min-height:100%;
    display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;
  }
  .rm-marquee-nav{
    display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:8px;
    margin-bottom:16px;width:100%;
  }
  .rm-marquee-nav .rm-side{
    appearance:none;-webkit-appearance:none;border:0;background:transparent;cursor:pointer;
    font:inherit;font-size:14px;font-weight:700;color:rgba(255,255,255,.75);text-align:center;
    padding:4px 0;
  }
  .rm-marquee-nav .rm-side.is-active{color:var(--rm-sky-1);}
  .rm-marquee-nav .rm-side:first-child{text-align:left;}
  .rm-marquee-nav .rm-side:last-child{text-align:right;}
  .rm-marquee-nav .rm-center{
    font-family:Oswald,Arial,sans-serif;font-size:17px;font-weight:700;
    border-bottom:2px solid rgba(255,255,255,.55);padding-bottom:2px;text-align:center;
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
  }
  .rm-stat .rm-v{font-family:Oswald,Arial,sans-serif;font-size:20px;font-weight:700;}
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
  .rm-buy-ticket{
    display:inline-flex;align-items:center;justify-content:center;
    background:#ff4400;color:#fff !important;
    font-family:Oswald,Arial,sans-serif;font-size:15px;font-weight:700;
    letter-spacing:.04em;text-transform:uppercase;
    border-radius:8px;padding:14px 10px;min-height:52px;
    box-shadow:0 4px 12px rgba(255,68,0,.35);
  }
  .rm-buy-ticket:hover{background:#e63d00;color:#fff;}

  .rm-footer{
    display:grid;grid-template-columns:1.15fr 1fr 1fr;gap:16px;margin-bottom:16px;
  }
  .rm-foot-card{
    border:1px solid rgba(255,255,255,.12);border-radius:var(--rm-radius);
    min-height:118px;padding:14px;
    background-image:var(--rm-band);
    background-repeat:no-repeat;
    background-size:300% 100%;
  }
  .rm-foot-stats{
    background-position:0% 0;
    min-height:168px;padding:18px 16px;
  }
  .rm-foot-flex{
    display:flex;align-items:center;justify-content:center;
    background-position:50% 0;
  }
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
  .rm-foot-mix .rm-daypart{position:relative;z-index:1;}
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
  .rm-foot-inner{
    display:grid;grid-template-columns:1fr auto 1fr;gap:18px;
    align-items:center;justify-items:center;height:100%;text-align:center;
  }
  .rm-periods{display:flex;flex-direction:column;align-items:center;gap:12px;}
  .rm-periods span{
    font-size:clamp(16px,2vw,20px);font-weight:800;color:#fff;text-align:center;
    text-shadow:0 1px 2px rgba(0,0,0,.55);line-height:1.1;
  }
  .rm-periods span.is-active{
    color:#fff;border-bottom:3px solid #5b4fcf;
    display:inline-block;padding-bottom:2px;width:fit-content;
  }
  .rm-wl-box{
    width:108px;background:rgba(18,10,28,.72);border-radius:14px;padding:12px;
    border:1px solid rgba(255,255,255,.4);margin:0 auto;
    box-shadow:0 4px 14px rgba(0,0,0,.28);
  }
  .rm-wl-row{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;}
  .rm-chip{border-radius:10px;text-align:center;font-weight:800;font-size:18px;padding:10px 0;}
  .rm-chip.w{background:#1f8f4d;color:#fff;}
  .rm-chip.l{background:#c0392b;color:#fff;}
  .rm-chip.u{
    background:#6b1630;color:#fff;display:block;font-size:18px;padding:10px 0;
    border-top:1px solid rgba(255,255,255,.28);border-radius:10px;
  }
  .rm-metrics{
    display:flex;flex-direction:column;align-items:center;gap:14px;justify-content:center;
    color:#fff;text-align:center;text-shadow:0 1px 2px rgba(0,0,0,.55);
  }
  .rm-metric{display:flex;flex-direction:column;align-items:center;gap:2px;}
  .rm-metric-k{
    font-size:clamp(15px,1.8vw,18px);font-weight:800;line-height:1.1;
  }
  .rm-metric-v{
    font-size:clamp(15px,1.8vw,18px);font-weight:800;line-height:1.1;opacity:.95;
  }
  .rm-shell.is-evening .rm-periods span,
  .rm-shell.is-evening .rm-metrics{
    color:#fff;text-shadow:0 1px 2px rgba(0,0,0,.45);
  }
  .rm-shell.is-evening .rm-periods span.is-active{
    color:#fff;border-bottom-color:#5b4fcf;
  }
  .rm-shell.is-evening .rm-foot-note{
    text-shadow:0 1px 4px rgba(0,0,0,.45);
  }

  .rm-authbar{
    display:grid;
    grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);
    align-items:center;gap:12px 16px;
    padding:10px 14px;border-radius:14px;
    border:1px solid rgba(255,255,255,.14);
    background:rgba(8,12,22,.92);
  }
  .rm-auth-left{
    display:flex;align-items:center;gap:10px;min-width:0;justify-self:start;
  }
  .rm-auth-logo{
    width:56px;height:56px;object-fit:contain;flex-shrink:0;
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

  @media (max-width:980px){
    .rm-grid,.rm-footer{grid-template-columns:1fr;}
    .rm-foot-card{background-size:100% 300%;}
    .rm-foot-stats{background-position:0 0;}
    .rm-foot-flex{background-position:0 50%;}
    .rm-countdown{width:100%;}
    .rm-countdown-grid{width:100%;}
    .rm-authbar{grid-template-columns:1fr;justify-items:center;}
    .rm-auth-left,.rm-auth-right{justify-self:center;width:100%;justify-content:center;flex-wrap:wrap;}
    .rm-auth-form{justify-content:center;}
    .rm-auth-form input{max-width:none;}
    .rm-auth-nav{justify-self:center;}
    .rm-tagline{white-space:normal;text-align:center;}
    .rm-hero{grid-template-columns:1fr;justify-items:stretch;}
    .rm-hero-copy{justify-self:start;}
    .rm-hero-logo-wrap{justify-self:center;}
    .rm-weather-card{justify-self:stretch;max-width:none;width:100%;}
  }
  @media (max-width:560px){
    .rm-stats{grid-template-columns:1fr;}
    .rm-foot-inner{grid-template-columns:1fr;justify-items:center;}
  }
</style>
