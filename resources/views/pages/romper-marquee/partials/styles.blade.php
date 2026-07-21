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
    --rm-sky-1:#b32959;
    --rm-sky-2:#a0235c;
    --rm-sky-3:#6d2b60;
    --rm-sky-4:#3d375f;
    --rm-sky-5:#85275b;
    --rm-panel:rgba(30,20,48,.72);
    --rm-panel-solid:rgba(22,14,40,.88);
    --rm-line:rgba(179,41,89,.28);
    --rm-orange:#b32959;
    --rm-accent:#a0235c;
    --rm-wash:linear-gradient(180deg,rgba(40,24,60,.45) 0%,rgba(22,14,40,.78) 55%,rgba(10,8,20,.92) 100%);
    /* Afternoon: indigo → purple → magenta (client swatch; no sky blue) */
    --rm-band:linear-gradient(90deg,#3d375f 0%,#552f60 20%,#6d2b60 40%,#85275b 60%,#a0235c 80%,#b32959 100%);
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

  .rm-page{
    position:relative;z-index:1;
    max-width:1280px;width:100%;
    margin:0 auto;
    padding:clamp(14px,2.4vw,22px);
  }

  .rm-hero{
    display:grid;
    grid-template-columns:minmax(240px,auto) 1fr minmax(220px,auto);
    align-items:center;gap:12px 16px;
    padding:12px 16px;border-radius:14px;margin-bottom:16px;
    background:var(--rm-band);
    box-shadow:0 12px 30px rgba(0,0,0,.35);
    border:1px solid rgba(255,255,255,.16);
  }
  .rm-hero-brand-block{
    grid-column:3;
    justify-self:end;align-self:center;
    display:flex;flex-direction:column;overflow:hidden;
    width:100%;max-width:400px;
    border-radius:8px;
  }
  .rm-hero-copy-main{
    display:flex;align-items:center;gap:12px;
    padding:12px 14px;
    background:rgba(40,12,18,.72);
  }
  .rm-hero-mlogo{
    width:52px;height:52px;object-fit:contain;flex-shrink:0;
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
    display:flex;align-items:stretch;gap:12px;
    background:#fff;border-radius:12px;padding:10px 14px 10px 10px;
    min-width:0;max-width:520px;width:100%;
    box-shadow:0 4px 14px rgba(15,23,42,.22);
  }
  .rm-weather-logo{
    width:88px;height:88px;border-radius:50%;object-fit:cover;flex-shrink:0;
    border:3px solid #ec5d11;box-shadow:0 0 0 2px #5d3153;
  }
  .rm-weather-body{
    flex:1;min-width:0;display:flex;flex-direction:column;justify-content:center;
    position:relative;padding-right:4px;
  }
  .rm-weather-forecast{
    font-size:12px;font-weight:600;color:#6b7280;line-height:1.2;
  }
  .rm-weather-greeting{
    color:#7eb6e8;
    font-family:Inter,Arial,sans-serif;font-style:italic;font-size:clamp(22px,2.8vw,30px);
    font-weight:700;letter-spacing:.01em;line-height:1.1;margin-top:2px;
  }
  .rm-weather-row{
    display:flex;align-items:center;gap:8px;margin-top:4px;flex-wrap:wrap;
  }
  .rm-weather-icon{
    flex:0 0 auto;font-size:22px;line-height:1;display:inline-flex;align-items:center;
  }
  .rm-weather-icon img{display:block;width:28px;height:28px;}
  .rm-weather-temp{
    font-family:Inter,Arial,sans-serif;font-size:18px;font-weight:700;
    color:#374151;line-height:1;
  }
  .rm-weather-desc{
    font-size:15px;color:#6b7280;font-weight:600;letter-spacing:.01em;line-height:1.2;
  }
  .rm-weather-name{
    font-family:'Source Serif 4',Georgia,serif;font-style:italic;font-size:15px;font-weight:600;
    color:#3b82c4;text-align:right;margin-top:4px;letter-spacing:.02em;align-self:flex-end;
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
    background:#c9a06e url('{{ asset('img/nbaback.jpg') }}') center/cover no-repeat;
    border:0;border-radius:var(--rm-radius);
    padding:12px;
    display:flex;flex-direction:column;min-height:100%;height:100%;
  }
  .rm-experts-box{
    background:#0a1a31;
    border:4px solid #cc892b;
    border-radius:10px;
    padding:16px 14px 14px;
    display:flex;flex-direction:column;flex:1;min-height:0;
  }
  .rm-experts-head{
    font-family:Oswald,Arial,sans-serif;font-size:16px;font-weight:700;letter-spacing:.06em;
    text-transform:uppercase;color:#e9c285;margin:0 0 8px 4px;flex-shrink:0;
  }
  .rm-expert{
    display:flex;align-items:center;gap:12px;
    padding:10px 8px;border-radius:10px;
    flex:1;min-height:0;
  }
  .rm-expert + .rm-expert{margin-top:0;}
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
  .rm-foot-flex.rm-foot-purchase{
    align-items:stretch;padding:14px 16px;
  }
  .rm-purchase{
    width:100%;display:grid;grid-template-columns:auto minmax(0,1fr);gap:0;align-items:stretch;
    min-height:100%;
  }
  .rm-purchase-steps{
    display:flex;flex-direction:column;justify-content:space-between;
    padding:4px 36px 4px 8px;
    border-right:1.5px solid rgba(255,255,255,.95);
    font-family:Inter,Arial,sans-serif;font-style:italic;font-weight:800;
    font-size:clamp(20px,2.6vw,26px);line-height:1;color:#ffd84a;
    text-shadow:0 1px 2px rgba(0,0,0,.35);
  }
  .rm-purchase-copy{
    display:flex;flex-direction:column;justify-content:center;align-items:flex-end;
    min-width:0;padding:2px 6px 2px 18px;text-align:right;
    font-family:Inter,Arial,sans-serif;font-style:italic;color:#fff;
  }
  .rm-purchase-title{
    font-size:clamp(15px,1.8vw,18px);font-weight:700;line-height:1.15;color:#fff;
    margin-bottom:4px;
  }
  .rm-purchase-product{
    font-size:clamp(12px,1.4vw,14px);font-weight:600;line-height:1.2;color:#fff;
  }
  .rm-purchase-prices{
    margin-top:2px;font-size:clamp(12px,1.4vw,14px);font-weight:600;line-height:1.35;color:#fff;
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
    .rm-records-board{max-width:260px;}
    .rm-authbar{grid-template-columns:1fr;justify-items:center;}
    .rm-auth-left,.rm-auth-right{justify-self:center;width:100%;justify-content:center;flex-wrap:wrap;}
    .rm-auth-form{justify-content:center;}
    .rm-auth-form input{max-width:none;}
    .rm-auth-nav{justify-self:center;}
    .rm-tagline{white-space:normal;text-align:center;}
    .rm-hero{grid-template-columns:1fr;justify-items:stretch;}
    .rm-hero-brand-block{grid-column:auto;justify-self:stretch;max-width:none;}
    .rm-weather-card{justify-self:stretch;max-width:none;width:100%;}
  }
  @media (max-width:560px){
    .rm-stats{grid-template-columns:1fr;}
    .rm-foot-inner{grid-template-columns:1fr;justify-items:center;}
    .rm-records-body{grid-template-columns:1fr;justify-items:center;gap:10px;}
    .rm-records-side{flex-direction:row;gap:16px;}
    .rm-records-brand{white-space:normal;text-align:center;}
  }
</style>
