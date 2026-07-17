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
  .rm-shell.is-evening{
    --rm-sky-1:#fbeac0;
    --rm-sky-2:#e4a66b;
    --rm-sky-3:#d26f3b;
    --rm-sky-4:#5d4087;
    --rm-sky-5:#291648;
    --rm-panel:rgba(41,22,72,.72);
    --rm-panel-solid:rgba(20,10,40,.86);
    --rm-line:rgba(172,148,184,.28);
    --rm-orange:#d26f3b;
    --rm-accent:#8f71b1;
    --rm-wash:linear-gradient(180deg,rgba(20,10,40,.55) 0%,rgba(8,6,16,.82) 55%,rgba(5,4,5,.94) 100%);
    /* Evening: light/dusky → dusk → dark */
    --rm-band:linear-gradient(90deg,#fbeac0 0%,#e4a66b 24%,#d26f3b 48%,#5d4087 74%,#291648 100%);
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
    display:flex;align-items:center;justify-content:center;gap:12px;
    padding:10px 14px;color:#fff;max-width:1280px;margin:0 auto;width:100%;
  }
  .rm-chrome-center{
    display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;
    min-width:0;text-align:center;
  }
  .rm-chrome-strip{
    font-size:15px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;
    line-height:1.2;max-width:100%;
  }
  .rm-chrome-logo{
    width:42px;height:42px;border-radius:50%;object-fit:cover;
    border:2px solid rgba(255,255,255,.55);background:#111;flex:0 0 42px;
  }

  .rm-page{
    position:relative;z-index:1;
    max-width:1280px;width:100%;
    margin:0 auto;
    padding:clamp(14px,2.4vw,22px);
  }

  .rm-hero{
    display:flex;align-items:center;justify-content:space-between;gap:16px;
    padding:16px 20px;border-radius:14px;margin-bottom:16px;
    background:var(--rm-band);
    box-shadow:0 12px 30px rgba(0,0,0,.35);
    border:1px solid rgba(255,255,255,.16);
  }
  .rm-hero-brand{font-size:18px;font-weight:700;opacity:.95;letter-spacing:.02em;}
  .rm-hero-title{
    font-family:Oswald,Arial,sans-serif;font-weight:700;
    font-size:clamp(26px,4vw,36px);line-height:1.05;margin-top:2px;
    text-shadow:0 2px 10px rgba(0,0,0,.25);
  }
  .rm-shell.is-evening .rm-hero-brand,
  .rm-shell.is-evening .rm-hero-title{
    color:#1a1428;text-shadow:none;
  }
  .rm-shell.is-evening .rm-chrome-strip,
  .rm-shell.is-evening .rm-buzz-head .rm-label,
  .rm-shell.is-evening .rm-buzz-head .rm-date{
    color:#1a1428;
  }
  .rm-weather-card{
    background:linear-gradient(135deg,#74c0fc 0%,#4dabf7 40%,#4263eb 100%);
    border-radius:18px;padding:10px 12px;min-width:180px;max-width:220px;
    position:relative;overflow:hidden;
    box-shadow:0 4px 12px rgba(15,23,42,.35);
  }
  .rm-weather-top{
    display:flex;align-items:flex-start;justify-content:space-between;gap:8px;
  }
  .rm-weather-details{flex:1;min-width:0;}
  .rm-weather-greeting{
    display:inline-block;background:rgba(15,23,42,.25);color:#fff;
    font-family:Oswald,Arial,sans-serif;font-size:10px;font-weight:600;
    padding:2px 8px;border-radius:999px;letter-spacing:.08em;text-transform:uppercase;
    max-width:100%;word-break:break-word;
  }
  .rm-weather-temp{
    font-family:Oswald,Arial,sans-serif;font-size:26px;font-weight:700;
    color:#fff;margin-top:4px;line-height:1;
  }
  .rm-weather-desc{
    font-size:10px;color:#e0f2fe;font-weight:600;letter-spacing:.04em;
    line-height:1.2;margin-top:2px;max-width:100%;word-break:break-word;
  }
  .rm-weather-icon{
    flex:0 0 auto;font-size:30px;line-height:1;text-align:center;
    filter:drop-shadow(0 2px 4px rgba(15,23,42,.4));
  }
  .rm-weather-icon img{display:block;width:36px;height:36px;margin:0 auto;}
  .rm-weather-name{
    font-family:Oswald,Arial,sans-serif;font-size:13px;font-weight:700;
    color:#fff;text-align:left;margin-top:6px;letter-spacing:.06em;
  }

  .rm-grid{
    display:grid;
    grid-template-columns:minmax(220px,.9fr) minmax(280px,1.25fr) minmax(240px,1fr);
    gap:16px;margin-bottom:16px;
  }

  .rm-experts{
    background:var(--rm-panel);
    border:1px solid var(--rm-line);border-radius:var(--rm-radius);
    padding:16px 14px 14px;
    backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
  }
  .rm-experts-head{
    font-family:Oswald,Arial,sans-serif;font-size:16px;letter-spacing:.08em;
    text-transform:uppercase;color:var(--rm-sky-1);margin:0 0 14px 4px;
  }
  .rm-expert{
    display:flex;align-items:center;gap:14px;
    padding:10px 8px;border-radius:12px;
  }
  .rm-expert + .rm-expert{margin-top:6px;}
  a.rm-expert:hover{background:rgba(255,255,255,.06);}
  .rm-avatar{
    width:52px;height:52px;border-radius:50%;flex:0 0 52px;
    display:inline-flex;align-items:center;justify-content:center;
    background:#c44b6a;color:#fff;font-size:14px;font-weight:700;
    border:2px solid rgba(255,255,255,.28);
  }
  .rm-avatar-img{object-fit:cover;padding:0;background:#243556;}
  .rm-expert-meta{flex:1;min-width:0;}
  .rm-expert-name{font-size:15px;font-weight:700;line-height:1.25;}
  .rm-expert-yday{font-size:12px;color:var(--rm-muted);margin-top:3px;}
  .rm-l10{
    font-weight:800;font-size:14px;border-radius:999px;padding:7px 12px;
    min-width:52px;text-align:center;
    background:#fff;color:#1a2230;
    border:1.5px solid rgba(255,255,255,.95);
    box-shadow:0 1px 0 rgba(0,0,0,.18), 0 0 0 1px rgba(26,34,48,.16);
  }
  .rm-l10-num{display:inline-block;}
  .rm-l10.is-hot .rm-l10-num{
    color:#0f9b4c;
    background-image:linear-gradient(180deg,#22c55e,#047857);
    -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;
  }
  .rm-l10.is-warm .rm-l10-num{
    color:#5a9e2e;
    background-image:linear-gradient(180deg,#8fbc5a,#4a7a20);
    -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;
  }
  .rm-l10.is-mid .rm-l10-num{
    color:#b8860b;
    background-image:linear-gradient(180deg,#e0b84a,#9a6f10);
    -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;
  }
  .rm-l10.is-cool .rm-l10-num{
    color:#c45e12;
    background-image:linear-gradient(180deg,#e08a3c,#a04a0c);
    -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;
  }
  .rm-l10.is-soft .rm-l10-num{
    color:#a84828;
    background-image:linear-gradient(180deg,#c86a48,#8a3018);
    -webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;
  }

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
    margin:8px auto 18px;width:100%;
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
  .rm-stats{
    display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin:0 auto 16px;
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
  .rm-featured-name{
    margin-top:0;width:100%;text-align:center;
    font-family:Oswald,Arial,sans-serif;font-size:22px;font-weight:700;
  }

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
  .rm-foot-stats{background-position:0% 0;}
  .rm-foot-flex{
    display:flex;align-items:center;justify-content:center;
    background-position:50% 0;
  }
  .rm-foot-mix{
    display:flex;align-items:center;justify-content:center;
    background-position:100% 0;
  }
  .rm-foot-note{
    margin:0;padding:8px 12px;text-align:center;
    font-family:'Source Serif 4',Georgia,serif;font-style:italic;
    font-size:15px;line-height:1.45;color:#fff;
    text-shadow:0 1px 8px rgba(0,0,0,.35);
  }
  .rm-foot-inner{
    display:grid;grid-template-columns:1fr auto 1fr;gap:14px;
    align-items:center;justify-items:center;height:100%;text-align:center;
  }
  .rm-periods{display:flex;flex-direction:column;align-items:center;gap:8px;}
  .rm-periods span{font-size:13px;font-weight:800;color:#fff;text-align:center;text-shadow:0 1px 2px rgba(0,0,0,.55);}
  .rm-periods span.is-active{
    color:#fff;border-bottom:2px solid #fff;
    display:inline-block;padding-bottom:1px;width:fit-content;
  }
  .rm-wl-box{
    width:78px;background:rgba(255,255,255,.18);border-radius:12px;padding:8px;
    border:1px solid rgba(255,255,255,.35);margin:0 auto;
  }
  .rm-wl-row{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:6px;}
  .rm-chip{border-radius:8px;text-align:center;font-weight:800;font-size:14px;padding:7px 0;}
  .rm-chip.w{background:#1f8f4d;color:#fff;}
  .rm-chip.l{background:#c0392b;color:#fff;}
  .rm-chip.u{background:#6b1630;color:#fff;display:block;}
  .rm-metrics{
    display:flex;flex-direction:column;align-items:center;gap:10px;justify-content:center;
    color:#fff;font-weight:800;font-size:15px;text-align:center;text-shadow:0 1px 2px rgba(0,0,0,.55);
  }
  .rm-shell.is-evening .rm-periods span,
  .rm-shell.is-evening .rm-metrics{
    color:#1a1428;text-shadow:none;
  }
  .rm-shell.is-evening .rm-periods span.is-active{
    color:#291648;border-bottom-color:#291648;
  }
  .rm-shell.is-evening .rm-foot-note{
    text-shadow:0 1px 4px rgba(0,0,0,.45);
  }

  .rm-authbar{
    display:grid;
    grid-template-columns:minmax(240px,1.2fr) auto minmax(160px,.8fr);
    gap:14px;align-items:center;
    padding:12px 14px;border-radius:12px;
    background:rgba(8,12,22,.78);border:1px solid rgba(255,255,255,.12);
  }
  .rm-auth-form{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
  .rm-auth-form input{
    flex:1;min-width:160px;border:0;border-radius:8px;padding:10px 12px;
    font-size:13px;outline:none;
  }
  .rm-btn{
    display:inline-flex;align-items:center;justify-content:center;
    border-radius:8px;padding:11px 16px;font-size:14px;font-weight:700;
    white-space:nowrap;
  }
  .rm-btn-register{background:#f58220;color:#111;}
  .rm-btn-signin{background:#1f4e8c;color:#fff;}
  .rm-tagline{
    font-family:'Source Serif 4',Georgia,serif;font-style:italic;
    font-size:16px;text-align:center;white-space:nowrap;
  }
  .rm-choices{
    color:#ff7a59;font-size:14px;font-weight:700;text-align:right;
    font-style:italic;line-height:1.3;text-decoration:underline;
  }
  .rm-choices:hover{color:#ff9a7a;}

  @media (max-width:980px){
    .rm-chrome-bar{flex-wrap:wrap;justify-content:center;text-align:center;}
    .rm-grid,.rm-footer,.rm-authbar{grid-template-columns:1fr;}
    .rm-foot-card{background-size:100% 300%;}
    .rm-foot-stats{background-position:0 0;}
    .rm-foot-flex{background-position:0 50%;}
    .rm-foot-mix{background-position:0 100%;}
    .rm-hero{flex-direction:column;align-items:flex-start;}
    .rm-weather-card{width:100%;max-width:none;}
    .rm-tagline,.rm-choices{text-align:left;white-space:normal;}
  }
  @media (max-width:560px){
    .rm-stats{grid-template-columns:1fr;}
    .rm-foot-inner{grid-template-columns:1fr;justify-items:center;}
    .rm-chrome-center{font-size:12px;}
    .rm-chrome-strip{font-size:13px;}
  }
</style>
