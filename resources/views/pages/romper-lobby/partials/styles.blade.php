<style>
  @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap');

  .rr-lobby-page{
    --rr-bg:#F6F7F9;
    --rr-surface:#FFFFFF;
    --rr-line:#E4E7EC;
    --rr-navy:#0B2545;
    --rr-navy-soft:#122F5C;
    --rr-orange:#FF6B2C;
    --rr-orange-soft:#FFE7DA;
    --rr-win:#1E9E5B;
    --rr-win-soft:#E5F6ED;
    --rr-loss:#D64545;
    --rr-loss-soft:#FBE7E7;
    --rr-gold:#D9A22A;
    --rr-gold-soft:#FBF1DC;
    --rr-text:#16202E;
    --rr-text-soft:#6B7686;
    --rr-radius:14px;
    background:var(--rr-bg);
    font-family:Inter,system-ui,sans-serif;
    color:var(--rr-text);
    padding:clamp(16px,3vw,28px);
    min-height:70vh;
    box-sizing:border-box;
    max-width:1600px;
    width:100%;
    margin-left:auto;
    margin-right:auto;
  }
  .rr-lobby-page *,.rr-lobby-page *::before,.rr-lobby-page *::after{box-sizing:border-box;}
  .rr-lobby-page a{text-decoration:none;color:inherit;}

  .rr-lobby-head{text-align:center;margin:6px 0 30px;}
  .rr-lobby-head .rr-eyebrow{
    font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.18em;
    text-transform:uppercase;color:var(--rr-orange);font-weight:700;
  }
  .rr-lobby-head h1{
    font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:clamp(24px,4vw,30px);
    color:var(--rr-navy);margin:4px 0 0;
  }

  .rr-lobby{
    display:grid;
    grid-template-columns:0.62fr 1.15fr 1.3fr 0.7fr;
    gap:18px;
    align-items:start;
  }
  .rr-col-label{
    font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.14em;
    text-transform:uppercase;color:var(--rr-text-soft);margin-bottom:10px;padding-left:4px;
  }
  .rr-stack{display:flex;flex-direction:column;gap:14px;}

  .rr-card{
    background:var(--rr-surface);border:1px solid var(--rr-line);
    border-radius:var(--rr-radius);overflow:hidden;
    box-shadow:0 1px 2px rgba(16,24,40,.04);
  }
  .rr-card-head{
    display:flex;align-items:center;justify-content:space-between;gap:8px;
    padding:10px 14px;border-left:4px solid var(--rr-mood,var(--rr-navy));
    background:var(--rr-mood-soft,#F2F4F7);
  }
  .rr-card-head .rr-label{
    font-family:Oswald,Arial,sans-serif;font-weight:600;font-size:13px;
    letter-spacing:.02em;color:var(--rr-text);
  }
  .rr-card-head .rr-tag{
    font-family:'JetBrains Mono',monospace;font-size:9.5px;font-weight:700;
    letter-spacing:.08em;text-transform:uppercase;padding:3px 7px;border-radius:5px;
    background:var(--rr-mood,var(--rr-navy));color:#fff;display:inline-flex;align-items:center;gap:4px;
  }
  .rr-card-body{padding:14px;}

  .rr-mood-rundown{--rr-mood:var(--rr-loss);--rr-mood-soft:var(--rr-loss-soft);}
  .rr-mood-recap{--rr-mood:var(--rr-gold);--rr-mood-soft:var(--rr-gold-soft);}
  .rr-mood-live{--rr-mood:var(--rr-orange);--rr-mood-soft:var(--rr-orange-soft);}
  .rr-mood-win{--rr-mood:var(--rr-win);--rr-mood-soft:var(--rr-win-soft);}
  .rr-mood-neutral{--rr-mood:var(--rr-navy);--rr-mood-soft:#EEF1F6;}

  .rr-icon-row{display:flex;flex-direction:column;gap:8px;}
  .rr-icon-pill{
    display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:9px;
    background:#F2F4F7;font-size:12px;font-weight:600;color:var(--rr-text);
    transition:background .15s ease;
  }
  a.rr-icon-pill:hover{background:#E8EBF0;}
  .rr-icon-pill .rr-dot{width:7px;height:7px;border-radius:50%;background:var(--rr-orange);flex-shrink:0;}
  .rr-menu-btn{
    width:36px;height:36px;border-radius:9px;background:var(--rr-navy);
    display:flex;align-items:center;justify-content:center;color:#fff;font-size:16px;
  }

  .rr-recap-hero{
    height:90px;border-radius:9px;
    background:linear-gradient(120deg,var(--rr-navy),var(--rr-navy-soft));
    display:flex;align-items:center;justify-content:center;text-align:center;
    color:#fff;font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:15px;letter-spacing:.06em;
    padding:0 10px;
  }
  .rr-ticker-row{
    display:flex;justify-content:space-between;gap:8px;font-size:11px;color:var(--rr-text-soft);
    font-family:'JetBrains Mono',monospace;padding-top:8px;flex-wrap:wrap;
  }
  .rr-kpi-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;}
  .rr-kpi{background:#F2F4F7;border-radius:8px;padding:9px;text-align:center;}
  .rr-kpi .rr-n{font-family:'JetBrains Mono',monospace;font-weight:700;font-size:16px;color:var(--rr-navy);}
  .rr-kpi .rr-l{font-size:9.5px;color:var(--rr-text-soft);text-transform:uppercase;letter-spacing:.06em;margin-top:2px;}

  .rr-marquee{
    display:flex;align-items:stretch;min-height:168px;height:clamp(158px,22vw,200px);
    border-radius:12px;overflow:hidden;border:1.5px solid rgba(255,255,255,.8);
    background:#0B2545;
  }
  .rr-marquee-text{
    flex:0 0 50%;width:50%;min-width:0;position:relative;
    background:#0B2545;min-height:100%;
  }
  .rr-marquee-text::before{
    content:"";position:absolute;top:10px;left:10px;width:22px;height:22px;
    border-top:1.5px solid rgba(255,255,255,.65);border-left:1.5px solid rgba(255,255,255,.65);
    border-radius:2px 0 0 0;pointer-events:none;z-index:2;
  }
  .rr-marquee-top{
    position:absolute;z-index:1;top:12px;left:12px;right:10px;
  }
  .rr-marquee-badge{
    display:inline-flex;align-items:center;flex-shrink:1;min-width:0;
    font-family:Inter,Arial,sans-serif;font-size:clamp(8px,.9vw,10px);color:#fff;letter-spacing:.06em;
    text-transform:uppercase;background:var(--rr-orange);padding:4px 7px;border-radius:5px;font-weight:700;
    line-height:1.15;white-space:nowrap;
  }
  .rr-marquee-stats{
    position:absolute;z-index:1;right:12px;top:50%;transform:translateY(-50%);
    background:rgba(0,0,0,.4);border-radius:6px;padding:6px 8px;
    color:#fff;font-family:'JetBrains Mono',ui-monospace,monospace;font-size:clamp(8.5px,.95vw,10.5px);
    line-height:1.4;text-align:right;font-weight:700;letter-spacing:.02em;
  }
  .rr-marquee-score{
    position:absolute;z-index:1;left:12px;right:12px;bottom:12px;color:#fff;
    font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:clamp(14px,1.7vw,22px);
    line-height:1.12;letter-spacing:.01em;word-break:break-word;
  }
  .rr-marquee-photo{
    flex:0 0 50%;width:50%;min-width:0;position:relative;overflow:hidden;background:#0B2545;
  }
  .rr-marquee-photo img,
  .rr-marquee-slide{
    display:block;width:100%;height:100%;object-fit:cover;object-position:center;
  }
  .rr-marquee-slides{
    position:absolute;inset:0;
  }
  .rr-marquee-slide{
    position:absolute;inset:0;opacity:0;transition:opacity .55s ease;
    pointer-events:none;
  }
  .rr-marquee-slide.is-active{opacity:1;pointer-events:auto;}
  .rr-marquee-dots{
    position:absolute;z-index:2;left:0;right:0;bottom:8px;
    display:flex;justify-content:center;gap:6px;pointer-events:auto;
  }
  .rr-marquee-dot{
    appearance:none;border:0;width:7px;height:7px;border-radius:999px;
    background:rgba(255,255,255,.45);padding:0;cursor:pointer;
  }
  .rr-marquee-dot.is-active{background:#FF6B2C;width:16px;}
  .rr-marquee-photo:not([data-rr-carousel]) img{
    position:relative;
  }

  .rr-wheel-row{display:flex;gap:12px;align-items:center;}
  .rr-mini-wheel{
    width:64px;height:64px;border-radius:50%;flex-shrink:0;
    background:conic-gradient(var(--rr-navy) 0 25%,var(--rr-orange) 25% 50%,var(--rr-win) 50% 75%,var(--rr-gold) 75% 100%);
    display:flex;align-items:center;justify-content:center;
  }
  .rr-mini-wheel span{
    width:38px;height:38px;border-radius:50%;background:#fff;
    display:flex;align-items:center;justify-content:center;
    font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:11px;color:var(--rr-navy);
  }
  .rr-report-list{display:flex;flex-direction:column;gap:8px;flex:1;min-width:0;}
  .rr-report-row{
    display:flex;justify-content:space-between;align-items:center;gap:8px;
    background:#F8F9FB;border:1px solid var(--rr-line);border-radius:8px;padding:8px 10px;font-size:12px;
  }
  .rr-report-row .rr-w{color:var(--rr-win);font-weight:700;font-family:'JetBrains Mono',monospace;}
  .rr-report-row .rr-lse{color:var(--rr-loss);font-weight:700;font-family:'JetBrains Mono',monospace;}

  .rr-results-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
  .rr-results-box{border:1px solid var(--rr-line);border-radius:9px;padding:10px;background:#FAFBFC;}
  .rr-results-box .rr-title{font-size:11px;font-weight:700;color:var(--rr-navy);margin-bottom:6px;}
  .rr-results-box .rr-row{display:flex;justify-content:space-between;font-size:11px;color:var(--rr-text-soft);}
  .rr-results-box .rr-row b{color:var(--rr-text);font-family:'JetBrains Mono',monospace;}
  .rr-profit{font-family:'JetBrains Mono',monospace;font-weight:700;font-size:13px;color:var(--rr-win);margin-top:6px;}
  .rr-profit.is-loss{color:var(--rr-loss);}

  .rr-bell{
    width:36px;height:36px;border-radius:9px;background:var(--rr-orange-soft);
    display:flex;align-items:center;justify-content:center;color:var(--rr-orange);font-size:16px;flex-shrink:0;
  }
  .rr-upd-item{background:#F2F4F7;border-radius:9px;padding:9px 10px;}
  .rr-upd-item .rr-t{font-size:11px;font-weight:700;color:var(--rr-navy);}
  .rr-upd-item .rr-s{font-size:10px;color:var(--rr-text-soft);margin-top:2px;}
  .rr-pulse{
    display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--rr-win);
    box-shadow:0 0 0 0 rgba(30,158,91,.5);animation:rr-pulse 1.8s infinite;
  }
  @keyframes rr-pulse{
    0%{box-shadow:0 0 0 0 rgba(30,158,91,.45);}
    70%{box-shadow:0 0 0 6px rgba(30,158,91,0);}
    100%{box-shadow:0 0 0 0 rgba(30,158,91,0);}
  }

  .rr-footnote{
    text-align:center;margin-top:26px;font-size:11px;color:var(--rr-text-soft);
    font-family:'JetBrains Mono',monospace;letter-spacing:.04em;
  }

  @media (max-width:1100px){
    .rr-lobby{grid-template-columns:1fr 1fr;}
  }
  @media (max-width:768px){
    .rr-lobby{grid-template-columns:1fr;}
    .rr-marquee{height:auto;min-height:0;flex-direction:column;}
    .rr-marquee-text,.rr-marquee-photo{width:100%;flex:1 1 auto;}
    .rr-marquee-text{min-height:148px;}
    .rr-marquee-photo{height:170px;}
    .rr-marquee-badge{font-size:10px;}
    .rr-marquee-stats{font-size:10.5px;text-align:right;}
    .rr-marquee-score{font-size:clamp(18px,5vw,24px);}
  }
  @media (max-width:380px){
    .rr-marquee-stats{right:10px;left:auto;text-align:right;}
  }
</style>
