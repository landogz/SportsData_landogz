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

    /* Twenty-four hour hue. --rr-hue-h and --rr-hue-next-h are the only two
       values the server sets (bare HSL angles, inline on this element);
       everything below is derived so saturation and lightness stay constant
       across the day and only the hue travels. Defaults are the brand navy
       in case the payload is missing. */
    --rr-hue-h:213;
    --rr-hue-next-h:213;
    /* Lightness is set by the worst case on the wheel — yellows near hue 43
       are the lightest — so all three roles clear WCAG AA at label sizes for
       any hue the config picks. The roles separate on saturation, not
       lightness, which keeps the hierarchy readable at every hour. */
    --rr-hue-full:hsl(var(--rr-hue-h),58%,32%);
    --rr-hue-muted:hsl(var(--rr-hue-h),20%,38%);
    --rr-hue-next:hsl(var(--rr-hue-next-h),44%,34%);
    --rr-hue-wash:hsl(var(--rr-hue-h),62%,96%);
    --rr-hue-wash-muted:hsl(var(--rr-hue-h),28%,97%);
    --rr-hue-wash-next:hsl(var(--rr-hue-next-h),56%,96%);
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
    font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:.18em;
    text-transform:uppercase;color:var(--rr-orange);font-weight:700;
  }
  .rr-lobby-head h1{
    font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:clamp(26px,4.2vw,34px);
    color:var(--rr-navy);margin:4px 0 0;
  }

  /* Skinny / fat / plump — nav stays narrow so the centre can carry the day. */
  .rr-lobby{
    display:grid;
    /* minmax(0,…) rather than bare fr units: a plain fr floor is min-content,
       so one wide child stretches its whole column past the container and
       clips every sibling at narrow widths. */
    /* 15/55/30, with a floor on the nav column so it never crushes its pills
       just above the two-column breakpoint. The fat and plump tracks keep a
       0 floor, so that floor can never push the row past the container. */
    grid-template-columns:minmax(170px,15fr) minmax(0,55fr) minmax(0,30fr);
    gap:18px;
    align-items:start;
  }
  .rr-col{min-width:0;}

  /* Each column takes a different slice of the clock: the nav shows the
     current hue muted, the centre shows it full, and the right column leans
     toward the hour coming next. */
  .rr-col--skinny{--rr-col-hue:var(--rr-hue-muted);--rr-col-wash:var(--rr-hue-wash-muted);}
  .rr-col--fat{--rr-col-hue:var(--rr-hue-full);--rr-col-wash:var(--rr-hue-wash);}
  .rr-col--plump{--rr-col-hue:var(--rr-hue-next);--rr-col-wash:var(--rr-hue-wash-next);}

  .rr-col-label{
    font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.14em;
    text-transform:uppercase;color:var(--rr-col-hue,var(--rr-text-soft));
    font-weight:700;margin-bottom:10px;padding-left:10px;
    position:relative;transition:color .8s ease;
  }
  .rr-col-label::before{
    content:"";position:absolute;left:0;top:50%;transform:translateY(-50%);
    width:3px;height:12px;border-radius:2px;
    background:var(--rr-col-hue,var(--rr-text-soft));
    transition:background .8s ease;
  }
  .rr-stack{display:flex;flex-direction:column;gap:14px;min-width:0;}
  /* Overview stack (Marquee + Buzz): one section rhythm. */
  .rr-col--fat > .rr-stack{gap:18px;}

  .rr-card{
    background:var(--rr-surface);border:1px solid var(--rr-line);
    border-radius:var(--rr-radius);overflow:hidden;
    box-shadow:0 1px 2px rgba(16,24,40,.04);
  }
  /* Header band follows the clock; the left bar and tag keep saying what the
     card actually is, so live/recap/win stay readable at any hour. */
  .rr-card-head{
    display:flex;align-items:center;justify-content:space-between;gap:8px;
    padding:10px 14px;
    border-left:4px solid var(--rr-mood,var(--rr-col-hue,var(--rr-navy)));
    background:var(--rr-col-wash,var(--rr-mood-soft,#F2F4F7));
    transition:background .8s ease,border-color .8s ease;
  }
  /* Paired Overview cards: neutral header, shared border — not peach wash. */
  .rr-card--overview{
    border-radius:var(--rr-radius);
  }
  .rr-card--overview .rr-card-head{
    background:#F8FAFC;
    border-left:0;
    border-bottom:1px solid var(--rr-line);
    padding:11px 14px;
  }
  .rr-card--overview.rr-mood-live .rr-card-head{
    border-bottom-color:#F0E4DC;
  }
  .rr-card--overview .rr-card-body{padding:14px;}
  /* Weather is a neutral billboard and sits out the hue entirely. */
  .rr-hue-exempt .rr-card-head{background:#F2F4F7;}
  .rr-card-head--live-odds{
    display:grid;
    grid-template-columns:1fr auto 1fr;
    align-items:center;gap:8px;
  }
  .rr-card-head--live-odds .rr-label{justify-self:start;}
  .rr-card-head--live-odds .rr-head-logo{
    justify-self:center;display:inline-flex;align-items:center;justify-content:center;
    line-height:0;
  }
  .rr-card-head--live-odds .rr-league-logo{
    width:34px;height:34px;object-fit:contain;display:block;
    filter:drop-shadow(0 1px 1px rgba(16,24,40,.12));
  }
  .rr-card-head--live-odds .rr-tag{justify-self:end;}
  .rr-card-head--live-odds .rr-game-odds-tabs{justify-self:end;}
  .rr-card--game-odds{display:flex;flex-direction:column;min-height:0;}
  .rr-game-odds-tabs{
    display:inline-flex;align-items:center;gap:2px;padding:2px;border-radius:8px;
    background:rgba(16,24,40,.06);
  }
  .rr-game-odds-tab{
    min-height:44px;min-width:44px;padding:0 10px;border:0;border-radius:6px;
    background:transparent;color:rgba(16,24,40,.55);
    font-family:Oswald,Arial,sans-serif;font-size:11px;font-weight:700;
    letter-spacing:.04em;text-transform:uppercase;cursor:pointer;
    -webkit-tap-highlight-color:transparent;
  }
  .rr-game-odds-tab.is-active{
    background:#fff;color:#101828;box-shadow:0 1px 2px rgba(16,24,40,.12);
  }
  .rr-game-odds-panel{display:none;flex:1 1 auto;flex-direction:column;min-height:0;}
  .rr-game-odds-panel.is-active{display:flex;}
  .rr-game-odds-carousel{flex:1 1 auto;display:flex;flex-direction:column;min-width:0;min-height:0;}
  .rr-game-odds-track{
    display:flex;flex:1 1 auto;overflow-x:auto;overflow-y:hidden;
    scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch;scrollbar-width:none;min-height:0;
  }
  .rr-game-odds-track::-webkit-scrollbar{display:none;}
  .rr-game-odds-slide{
    flex:0 0 100%;width:100%;max-width:100%;scroll-snap-align:start;min-width:0;box-sizing:border-box;
  }
  .rr-game-odds-body{display:flex;flex-direction:column;gap:8px;}
  .rr-game-odds-dots{display:flex;justify-content:center;align-items:center;gap:8px;padding:0 12px 12px;}
  .rr-game-odds-dot{
    width:10px;height:10px;min-width:44px;min-height:44px;margin:0;padding:0;border:0;
    border-radius:999px;background:transparent;position:relative;cursor:pointer;
    -webkit-tap-highlight-color:transparent;
  }
  .rr-game-odds-dot::after{
    content:"";position:absolute;left:50%;top:50%;width:8px;height:8px;border-radius:999px;
    transform:translate(-50%,-50%);background:rgba(16,24,40,.22);
  }
  .rr-game-odds-dot.is-active::after{background:var(--rr-orange,#e85d04);width:10px;height:10px;}
  .rr-card-head .rr-label{
    font-family:Oswald,Arial,sans-serif;font-weight:600;font-size:14px;
    letter-spacing:.02em;color:var(--rr-text);
  }
  .rr-card-head .rr-tag{
    font-family:'JetBrains Mono',monospace;font-size:10px;font-weight:700;
    letter-spacing:.08em;text-transform:uppercase;padding:3px 7px;border-radius:5px;
    background:var(--rr-mood,var(--rr-col-hue,var(--rr-navy)));color:#fff;
    display:inline-flex;align-items:center;gap:4px;
    transition:background .8s ease;
  }
  .rr-experts-brand{
    font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:11px;
    letter-spacing:.04em;color:var(--rr-navy);text-transform:uppercase;white-space:nowrap;
  }
  .rr-card-body{padding:14px;}
  .rr-card-link{display:block;color:inherit;}
  .rr-updates-body{display:flex;flex-direction:column;gap:10px;}
  .rr-updates-top{
    display:flex;flex-direction:row;flex-wrap:nowrap;align-items:center;gap:10px;
    width:100%;
  }
  .rr-updates-top .rr-menu-btn{flex:0 0 auto;}
  .rr-updates-label{
    font-family:Oswald,Arial,sans-serif;font-weight:600;font-size:13px;color:var(--rr-text);
    flex:1 1 auto;min-width:0;line-height:1;
  }
  .rr-bell{
    width:28px;height:28px;border-radius:8px;background:var(--rr-orange-soft);
    display:inline-flex;align-items:center;justify-content:center;font-size:14px;flex:0 0 auto;
  }
  .rr-upd-item{background:#F2F4F7;border-radius:9px;padding:9px 10px;}
  .rr-upd-item .rr-t{font-size:12px;font-weight:700;color:var(--rr-navy);}
  .rr-upd-item .rr-s{font-size:11px;color:var(--rr-text-soft);margin-top:2px;}
  .rr-chat-body{font-size:12px;color:var(--rr-text-soft);}
  .rr-pick-time{
    font-family:'JetBrains Mono',monospace;font-size:12px;font-weight:700;
    color:var(--rr-orange);flex-shrink:0;
  }

  .rr-mood-recap{--rr-mood:var(--rr-gold);--rr-mood-soft:var(--rr-gold-soft);}
  .rr-mood-live{--rr-mood:var(--rr-orange);--rr-mood-soft:var(--rr-orange-soft);}
  .rr-mood-win{--rr-mood:var(--rr-win);--rr-mood-soft:var(--rr-win-soft);}
  .rr-mood-neutral{--rr-mood:var(--rr-navy);--rr-mood-soft:#EEF1F6;}

  .rr-icon-row{display:flex;flex-direction:column;gap:8px;}
  .rr-icon-pill{
    display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:9px;
    background:#F2F4F7;font-size:13px;font-weight:600;color:var(--rr-text);
    transition:background .15s ease;
  }
  a.rr-icon-pill:hover{background:#E8EBF0;}
  .rr-icon-pill .rr-dot{width:7px;height:7px;border-radius:50%;background:var(--rr-orange);flex-shrink:0;}
  .rr-pill-text{flex:1;min-width:0;line-height:1.25;}
  .rr-pill-team{
    display:inline-flex;align-items:center;gap:8px;flex:1 1 auto;min-width:0;
  }
  .rr-pill-icon{font-size:15px;line-height:1;flex-shrink:0;}
  .rr-odds-pill .rr-odds-mark{
    width:20px;height:20px;border-radius:5px;background:#E8EBF0;
    display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;
  }
  .rr-odds-pill .rr-odds-team-logo{
    width:28px;height:28px;border-radius:6px;background:rgba(16,24,40,.04);
    display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;
  }
  .rr-odds-pill .rr-odds-team-logo img{
    width:28px;height:28px;object-fit:contain;display:block;
  }
  .rr-odds-pill .rr-odds-mark img{
    width:16px;height:16px;object-fit:contain;display:block;
  }
  .rr-odds-pill .rr-odds-mark-emoji{
    display:inline-flex;align-items:center;justify-content:center;
    width:20px;height:20px;font-size:1.05rem;line-height:1;
  }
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

  /* Weather banner (same chip as /romper-marquee) */
  .rr-weather-body-wrap{padding:10px;}
  .rr-weather-banner{
    display:grid;
    grid-template-columns:minmax(0,.85fr) minmax(0,1.25fr);
    align-items:center;gap:10px 14px;
    padding:12px 12px 12px 14px;border-radius:12px;
    border:1px solid rgba(255,255,255,.18);
    box-shadow:0 10px 24px rgba(11,37,69,.18);
    overflow:visible;
    background:linear-gradient(90deg,#1a1428 0%,#3d1f45 22%,#a83204 48%,#ec5d11 72%,#fbc54b 100%);
  }
  .rr-weather-banner.is-afternoon{
    background:linear-gradient(90deg,#3d375f 0%,#552f60 20%,#6d2b60 40%,#85275b 60%,#a0235c 80%,#b32959 100%);
  }
  .rr-weather-banner.is-evening{
    background:linear-gradient(135deg,#c11b72 0%,#8a1860 22%,#0b0b3b 50%,#1a1450 72%,#c11b72 100%);
  }
  .rr-weather-banner .rm-weather-card{
    justify-self:end;align-self:center;
    display:grid;
    grid-template-columns:auto minmax(0,1fr);
    align-items:center;gap:4px 10px;
    position:relative;isolation:isolate;overflow:visible;
    min-width:0;max-width:100%;width:100%;
    padding:12px 14px 12px 58px;margin:6px 18px 6px 0;
    border-radius:16px;
    color:#fff;
    background:
      radial-gradient(120% 140% at 0% 0%,rgba(255,255,255,.28) 0%,rgba(255,255,255,0) 45%),
      linear-gradient(135deg,rgba(120,170,255,.42) 0%,rgba(90,130,230,.38) 45%,rgba(100,90,200,.36) 100%);
    border:1px solid rgba(255,255,255,.42);
    box-shadow:
      0 8px 20px rgba(8,16,40,.28),
      inset 0 1px 0 rgba(255,255,255,.45);
    -webkit-backdrop-filter:blur(14px) saturate(1.25);
    backdrop-filter:blur(14px) saturate(1.25);
  }
  .rr-weather-banner .rm-weather-card::before{
    content:"";
    position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:0;
    background:
      radial-gradient(circle at 18% 120%,rgba(255,255,255,.18) 0%,rgba(255,255,255,0) 42%),
      radial-gradient(circle at 92% -10%,rgba(255,255,255,.2) 0%,rgba(255,255,255,0) 40%);
  }
  .rr-weather-banner .rm-weather-icon{
    position:absolute;z-index:3;
    left:-18px;top:50%;transform:translateY(-62%);
    width:72px;height:72px;
    display:inline-flex;align-items:center;justify-content:center;
    pointer-events:none;
    filter:drop-shadow(0 8px 14px rgba(15,23,42,.45));
  }
  .rr-weather-banner .rm-weather-emoji{
    font-size:62px;line-height:1;display:block;
    filter:drop-shadow(0 6px 12px rgba(15,23,42,.35));
  }
  .rr-weather-banner .rm-weather-temp{
    position:relative;z-index:1;
    font-family:Inter,Arial,sans-serif;
    font-size:clamp(28px,4vw,36px);font-weight:800;line-height:1;color:#fff;
    letter-spacing:-.02em;text-shadow:0 2px 10px rgba(15,23,42,.25);
    padding-left:2px;
  }
  .rr-weather-banner .rm-weather-body{
    position:relative;z-index:1;
    min-width:0;display:flex;flex-direction:column;justify-content:center;gap:1px;
  }
  .rr-weather-banner .rm-weather-desc{
    font-size:13px;font-weight:700;color:#fff;line-height:1.2;
    text-shadow:0 1px 6px rgba(15,23,42,.2);
  }
  .rr-weather-banner .rm-weather-forecast{
    font-size:12px;font-weight:600;color:rgba(255,255,255,.9);line-height:1.2;
  }
  .rr-weather-banner .rm-weather-when{
    font-size:10.5px;font-weight:600;color:rgba(255,255,255,.78);line-height:1.2;margin-top:1px;
  }
  .rr-weather-welcome{
    justify-self:start;align-self:center;text-align:left;min-width:0;
    display:flex;flex-direction:column;align-items:flex-start;gap:6px;
    padding:2px 4px;
  }
  .rr-weather-name,
  .rr-weather-hello,
  .rr-weather-hello-tail{
    display:inline-block;
    font-family:Inter,Arial,sans-serif;
    line-height:1.1;color:#fff;
    background:rgba(12,10,28,.55);
    border:1px solid rgba(255,255,255,.12);
    border-radius:6px;
    padding:5px 10px;
    text-shadow:0 1px 2px rgba(0,0,0,.45);
  }
  .rr-weather-name{
    font-weight:800;font-size:clamp(18px,2.4vw,24px);letter-spacing:-.02em;
  }
  .rr-weather-hello,
  .rr-weather-hello-tail{
    font-style:italic;font-weight:700;font-size:clamp(16px,2.2vw,22px);color:#fff8ec;
  }
  @media (max-width:640px){
    .rr-weather-banner{
      grid-template-columns:1fr;
      justify-items:stretch;
      padding:10px 10px 12px;
    }
    .rr-weather-welcome{order:1;padding-top:2px;}
    .rr-weather-banner .rm-weather-card{
      order:2;justify-self:stretch;margin:6px 8px 6px 14px;padding-left:52px;max-width:none;
    }
    .rr-weather-banner .rm-weather-icon{width:60px;height:60px;left:-14px;}
    .rr-weather-banner .rm-weather-emoji{font-size:52px;}
  }

  .rr-buzz{
    display:flex;flex-direction:column;gap:0;min-width:0;
  }
  /* Same pill language as Live Feeds — orange dot + copy + mark. */
  .rr-buzz-item{
    display:flex;align-items:flex-start;gap:10px;min-width:0;
    padding:10px 11px;border-radius:9px;background:#F2F4F7;
  }
  .rr-buzz-item .rr-dot{
    width:7px;height:7px;border-radius:50%;background:var(--rr-orange);
    flex-shrink:0;margin-top:8px;
  }
  .rr-buzz-mark{
    flex:0 0 auto;width:36px;height:36px;border-radius:9px;
    background:var(--rr-orange-soft);
    display:inline-flex;align-items:center;justify-content:center;
    font-size:18px;line-height:1;margin-top:1px;
  }
  .rr-buzz-copy{flex:1 1 auto;min-width:0;}
  .rr-buzz-greeting{
    font-family:Oswald,Arial,sans-serif;
    font-size:clamp(15px,1.55vw,17px);font-weight:700;color:var(--rr-navy);
    line-height:1.3;margin:0 0 4px;letter-spacing:.01em;
  }
  .rr-buzz-body{
    font-size:clamp(12px,1.3vw,13px);line-height:1.5;color:var(--rr-text-soft);
    display:flex;flex-direction:column;gap:8px;
  }
  /* Active story tracks photo carousel — white panel stays, text darkens */
  .rr-buzz-story{
    margin:0;
    color:var(--rr-text-soft);
    font-weight:500;
    transition:color .25s ease,font-weight .25s ease;
  }
  .rr-buzz-story.is-active{
    color:var(--rr-navy);
    font-weight:700;
  }
  .rr-buzz-story:empty{display:none;}
  @media (prefers-reduced-motion: reduce) {
    .rr-buzz-story{transition:none;}
  }
  .rr-buzz-foot{
    display:flex;align-items:center;justify-content:space-between;gap:10px;
    flex-wrap:wrap;
    padding-top:12px;margin-top:12px;border-top:1px solid var(--rr-line);
  }
  .rr-buzz-meta{
    font-family:'JetBrains Mono',monospace;font-size:11px;font-weight:600;
    letter-spacing:.04em;text-transform:uppercase;color:var(--rr-text-soft);
  }
  .rr-buzz-tabs{
    display:inline-flex;align-items:center;gap:0;
    padding:3px;border-radius:8px;background:#EEF1F6;
    border:1px solid var(--rr-line);
  }
  .rr-buzz-tab{
    appearance:none;border:0;margin:0;
    min-height:32px;padding:6px 12px;border-radius:6px;
    font-family:Inter,Arial,sans-serif;font-size:12px;font-weight:600;
    color:var(--rr-text-soft);background:transparent;cursor:default;
    line-height:1.2;white-space:nowrap;
  }
  .rr-buzz-tab.is-active{
    color:#fff;background:var(--rr-navy);
    box-shadow:0 1px 2px rgba(11,37,69,.18);
  }
  .rr-ticker-row{
    display:flex;justify-content:space-between;gap:8px;font-size:12px;color:var(--rr-text-soft);
    font-family:'JetBrains Mono',monospace;padding-top:9px;flex-wrap:wrap;
  }
  .rr-kpi-row-layout{
    display:flex;align-items:center;gap:12px;padding-top:10px;
  }
  .rr-kpi-row-layout .rr-mini-wheel{flex:0 0 auto;}
  .rr-kpi-row-layout .rr-kpi-models{
    flex:1 1 auto;min-width:0;padding-top:0;
  }
  .rr-kpi-models{display:flex;flex-direction:column;gap:10px;padding-top:10px;}
  .rr-kpi-model{border-radius:10px;padding:8px;background:#F8F9FB;border:1px solid #EEF0F4;}
  .rr-kpi-model--energy{border-left:3px solid #C9A227;}
  .rr-kpi-model--pleasure{border-left:3px solid #1E9E5B;}
  .rr-kpi-model-label{
    font-family:Georgia,'Times New Roman',serif;font-style:italic;font-weight:700;
    font-size:11px;color:#5A6478;letter-spacing:.02em;margin:0 2px 6px;
  }
  .rr-kpi-model--energy .rr-kpi-model-label{color:#8A7020;}
  .rr-kpi-model--pleasure .rr-kpi-model-label{color:#1A7A48;}
  .rr-kpi-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;}
  .rr-kpi{background:#F2F4F7;border-radius:8px;padding:10px 9px;text-align:center;}
  .rr-kpi .rr-n{font-family:'JetBrains Mono',monospace;font-weight:700;font-size:18px;color:var(--rr-navy);}
  .rr-kpi .rr-n.is-win{color:var(--rr-win);}
  .rr-kpi .rr-n.is-loss{color:var(--rr-loss);}
  .rr-kpi .rr-l{font-size:10.5px;color:var(--rr-text-soft);text-transform:uppercase;letter-spacing:.06em;margin-top:3px;}
  .rr-kpi-week{
    padding:0 14px 12px;font-size:11px;color:var(--rr-text-soft);
    font-family:'JetBrains Mono',monospace;letter-spacing:.02em;
  }
  .rr-kpi-week--soon{font-style:italic;opacity:.85;}
  .rr-kpi-head{
    display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;
  }
  .rr-kpi-models-hint{
    font-family:Georgia,'Times New Roman',serif;font-style:italic;font-weight:700;
    font-size:11px;color:#7A1F2B;letter-spacing:.01em;white-space:nowrap;
  }
  .rr-kpi-tablist{
    display:flex;gap:4px;padding:0 12px 2px;overflow-x:auto;-webkit-overflow-scrolling:touch;
    scrollbar-width:none;
  }
  .rr-kpi-tablist::-webkit-scrollbar{display:none;}
  .rr-kpi-tab{
    appearance:none;border:0;background:transparent;cursor:pointer;
    font-family:Georgia,'Times New Roman',serif;font-style:italic;font-weight:700;
    font-size:12px;color:#8B93A7;letter-spacing:.01em;white-space:nowrap;
    padding:6px 10px 8px;border-bottom:2px solid transparent;border-radius:0;
    transition:color .15s ease,border-color .15s ease;
  }
  .rr-kpi-tab:hover{color:#4A5568;}
  .rr-kpi-tab.is-active{color:#7A1F2B;border-bottom-color:#7A1F2B;}
  .rr-kpi-panel{display:none;}
  .rr-kpi-panel.is-active{display:block;}
  .rr-kpi-panel .rr-card-body{padding-top:10px;}

  .rr-marquee{
    display:flex;align-items:stretch;gap:0;min-height:320px;height:auto;
    max-height:540px;
    border-radius:10px;overflow:hidden;border:1px solid rgba(255,255,255,.08);
    background:#122445;
  }
  /* Split marquee — left: headline + What's Buzzing + tease; right: photo + dots + band */
  .rr-marquee.rr-marquee--split{
    flex-direction:row;align-items:stretch;gap:0;
    min-height:320px;max-height:540px;
  }
  .rr-marquee-left{
    flex:0 1 42%;max-width:46%;min-width:0;
    display:flex;flex-direction:column;gap:10px;
    padding:16px 14px 16px 18px;box-sizing:border-box;
    background:#122445;align-self:stretch;
  }
  .rr-marquee-right{
    flex:1 1 58%;min-width:0;display:flex;flex-direction:column;
    background:#0b1a33;align-self:stretch;
    padding:14px 14px 10px;box-sizing:border-box;gap:8px;
  }
  .rr-marquee-right .rr-marquee-headline--right{
    flex:0 0 auto;margin:0;padding:0 4px 2px;
    color:#fff;text-align:center;
  }
  .rr-marquee-right .rr-marquee-copy--live{
    flex:0 0 auto;padding:0 4px 4px;margin-top:0;
  }
  .rr-marquee-blurb{
    margin:0;color:rgba(255,255,255,.9);text-align:left;
    font-family:Georgia,'Times New Roman',Times,serif;
    font-size:clamp(13px,1.25vw,15px);line-height:1.5;
    overflow-wrap:break-word;word-break:break-word;
    border:1px solid rgba(255,255,255,.28);border-radius:4px;
    padding:8px 10px;box-sizing:border-box;
  }
  .rr-marquee-copy--live.is-expanded .rr-marquee-blurb{
    max-height:min(240px,42vh);overflow-y:auto;-webkit-overflow-scrolling:touch;
  }
  .rr-marquee-blurb [hidden]{display:none !important;}
  .rr-marquee-right .rr-marquee-band{
    margin:2px auto 8px;flex:0 0 auto;align-self:center;
  }
  .rr-buzz-foot--solo{justify-content:flex-start;}
  .rr-marquee--split .rr-marquee-panels{
    position:relative;flex:1 1 auto;min-height:220px;width:100%;
  }
  .rr-marquee-photo-panel{
    position:absolute;inset:0;display:flex;flex-direction:column;
    opacity:0;pointer-events:none;transition:opacity .5s ease;
  }
  .rr-marquee-photo-panel.is-active{opacity:1;pointer-events:auto;}
  .rr-marquee-photo-panel[hidden]{display:none !important;}
  .rr-marquee--split .rr-marquee-media{
    flex:1 1 auto;min-height:200px;position:relative;width:100%;
    display:flex;align-items:center;justify-content:center;
    background:#0b1a33;
  }
  .rr-marquee--split .rr-marquee-panel-img{
    display:block;width:100%;height:100%;max-height:100%;
    object-fit:contain;object-position:center;
    filter:drop-shadow(0 10px 24px rgba(0,0,0,.45));
    padding:12px 12px 4px;box-sizing:border-box;
  }
  .rr-marquee--split .rr-marquee-dots.rr-marquee-dots--split{
    position:static;z-index:auto;flex:0 0 auto;
    display:flex;justify-content:center;align-items:center;gap:0;
    margin:-6px 0 -8px;padding:0;
  }
  .rr-buzz-nest{
    background:#fff;border-radius:10px;padding:10px 12px 12px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);min-width:0;flex:1 1 auto;
  }
  .rr-buzz-nest-label{
    font-family:Oswald,Arial,sans-serif;font-weight:700;font-size:15px;
    color:var(--rr-navy);margin:0 0 8px;line-height:1.2;
  }
  .rr-buzz-nest .rr-buzz-foot{
    margin-top:10px;padding-top:10px;border-top-color:#E8ECF2;
  }
  .rr-marquee-copy--live{
    flex:0 0 auto;display:flex;flex-direction:column;gap:8px;min-width:0;
  }
  .rr-marquee-copy--live[hidden]{display:none !important;}

  /* Legacy vertical stack (unused; kept for reference) */
  .rr-marquee.rr-marquee--stack{
    flex-direction:column;align-items:stretch;max-height:none;min-height:0;
    background:#122445;padding:0 0 8px;
  }
  .rr-marquee--stack .rr-marquee-panels{position:relative;width:100%;}
  .rr-marquee--stack .rr-marquee-panel{
    display:flex;flex-direction:column;gap:10px;padding:14px 16px 8px;box-sizing:border-box;
  }
  .rr-marquee--stack .rr-marquee-panel[hidden]{display:none !important;}
  .rr-marquee--stack .rr-marquee-headline{
    margin:0;padding:0;order:1;
  }
  .rr-marquee--stack .rr-marquee-photo{
    order:2;flex:none;width:100%;min-height:200px;max-height:min(52vw,320px);
    align-self:stretch;border-radius:8px;overflow:hidden;
  }
  .rr-marquee--stack .rr-marquee-media{
    min-height:180px;max-height:min(50vw,300px);
  }
  .rr-marquee--stack .rr-marquee-panel-img{
    display:block;width:100%;height:100%;min-height:180px;max-height:min(50vw,300px);
    object-fit:contain;object-position:center;
    filter:drop-shadow(0 10px 24px rgba(0,0,0,.45));
    padding:8px 10px 4px;box-sizing:border-box;
  }
  .rr-marquee--stack .rr-marquee-copy{
    order:3;display:flex;flex-direction:column;gap:8px;min-width:0;
  }
  .rr-marquee-tease{
    margin:0;color:rgba(255,255,255,.88);text-align:left;
    font-family:Georgia,'Times New Roman',Times,serif;
    font-size:clamp(13px,1.25vw,15px);line-height:1.5;
    overflow-wrap:break-word;word-break:break-word;
    border:1px solid rgba(255,255,255,.35);border-radius:4px;
    padding:8px 10px;box-sizing:border-box;
  }
  .rr-marquee-full{
    margin:0;color:rgba(255,255,255,.88);text-align:left;
    font-family:Georgia,'Times New Roman',Times,serif;
    font-size:clamp(13px,1.25vw,15px);line-height:1.5;
    overflow-wrap:break-word;word-break:break-word;
    border:1px solid rgba(255,255,255,.35);border-radius:4px;
    padding:8px 10px;box-sizing:border-box;max-height:min(240px,42vh);
    overflow-y:auto;-webkit-overflow-scrolling:touch;
  }
  .rr-marquee-full[hidden],.rr-marquee-tease[hidden]{display:none !important;}
  /* Inline text link at the end of the paragraph; padding + negative margin
     keep a ~44px tap area without changing the visual size. */
  .rr-marquee-readmore{
    appearance:none;display:inline;cursor:pointer;
    background:none;border:0;box-shadow:none;border-radius:0;
    padding:12px 4px;margin:-12px -4px -12px 2px;
    font:inherit;font-family:Inter,Arial,sans-serif;font-size:inherit;font-weight:700;
    line-height:inherit;letter-spacing:0;text-transform:none;
    color:#FF8A4C;text-decoration:underline;text-underline-offset:2px;
    white-space:nowrap;
  }
  .rr-marquee-readmore:hover{color:#FFB08A;}
  .rr-marquee-readmore:focus-visible{outline:2px solid #fff;outline-offset:2px;border-radius:2px;}
  .rr-marquee-dots--stack{
    position:relative;left:auto;right:auto;bottom:auto;
    padding:4px 0 10px;justify-content:center;
  }
  /* Tag + headline + body — clear hierarchy, no empty navy void. */
  .rr-marquee-text{
    flex:0 1 42%;max-width:46%;width:auto;min-width:0;position:relative;
    display:flex;flex-direction:column;justify-content:center;gap:10px;
    background:#122445;height:auto;min-height:0;align-self:stretch;
    padding:18px 16px 18px 18px;box-sizing:border-box;
  }
  /* Badge under photo — reddish outline (Marc). Caption under photo removed. */
  .rr-marquee-band{
    display:inline-block;align-self:center;box-sizing:border-box;
    max-width:calc(100% - 24px);margin:8px 12px 12px;flex:0 0 auto;
    background:rgba(220,60,50,.16);color:#FFB0A0;text-align:center;
    font-family:Inter,Arial,sans-serif;font-size:11px;font-weight:700;
    letter-spacing:.08em;text-transform:uppercase;line-height:1.2;
    padding:6px 12px;border:1px solid rgba(220,60,50,.75);border-radius:4px;
    box-shadow:none;
  }
  .rr-marquee-headline{
    margin:0;padding:0;color:#fff;text-align:left;
    font-family:Oswald,Arial,sans-serif;font-weight:700;
    font-size:clamp(18px,2vw,24px);line-height:1.2;letter-spacing:.01em;
    word-break:break-word;
  }
  .rr-marquee-mid{
    flex:0 1 auto;position:relative;min-height:0;max-height:min(240px,42vh);
    display:flex;align-items:flex-start;justify-content:flex-start;
    padding:0;
    overflow-y:auto;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;
    scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.35) transparent;
  }
  .rr-marquee-mid::-webkit-scrollbar{width:4px;}
  .rr-marquee-mid::-webkit-scrollbar-thumb{background:rgba(255,255,255,.35);border-radius:4px;}
  .rr-marquee-body{
    margin:0;color:rgba(255,255,255,.82);text-align:left;
    font-family:Georgia,'Times New Roman',Times,serif;
    font-size:clamp(12px,1.2vw,15px);font-weight:400;line-height:1.5;
    letter-spacing:.01em;
    overflow-wrap:break-word;word-break:break-word;
    /* Thin white box around copy — lighter than the navy panel edge. */
    border:1px solid rgba(255,255,255,.45);border-radius:4px;
    padding:8px 10px;box-sizing:border-box;width:100%;
  }
  .rr-marquee-body[hidden]{display:none !important;border:0;padding:0;}
  /* Photo column fills card height; badge + caption under subject. */
  .rr-marquee-photo{
    flex:1 1 58%;width:auto;min-width:0;position:relative;overflow:hidden;
    background:#0b1a33;min-height:320px;align-self:stretch;
    display:flex;flex-direction:column;
  }
  .rr-marquee-media{
    flex:1 1 auto;position:relative;min-height:240px;width:100%;
    display:flex;align-items:center;justify-content:center;
    padding:0;box-sizing:border-box;
    background:#0b1a33;
  }
  .rr-marquee-photo img,
  .rr-marquee-slide{
    display:block;width:100%;height:100%;max-height:100%;
    object-fit:cover;object-position:center;
    filter:none;
  }
  /* Concept art (contain) — subject fills stage, no white box. */
  .rr-marquee-media > img{
    position:absolute;inset:0;width:100%;height:100%;
    max-width:none;max-height:none;margin:0;
    object-fit:contain;object-position:center;
    filter:drop-shadow(0 10px 24px rgba(0,0,0,.45));
    padding:12px 12px 4px;box-sizing:border-box;
  }
  .rr-marquee-slides{
    position:absolute;inset:0;
  }
  .rr-marquee-slide{
    position:absolute;inset:0;opacity:0;transition:opacity .55s ease;
    pointer-events:none;margin:auto;
    width:100%;height:100%;object-fit:contain;object-position:center;
    padding:12px;box-sizing:border-box;
  }
  .rr-marquee-slide.is-active{opacity:1;pointer-events:auto;}
  .rr-marquee-dots{
    position:absolute;z-index:2;left:0;right:0;bottom:8px;
    display:flex;justify-content:center;align-items:center;gap:4px;pointer-events:auto;
  }
  .rr-marquee-dot{
    appearance:none;border:0;padding:0;margin:0;
    width:44px;height:44px;border-radius:999px;
    background:transparent;cursor:pointer;position:relative;flex:0 0 auto;
  }
  .rr-marquee-dot::after{
    content:'';position:absolute;left:50%;top:50%;
    width:11px;height:11px;border-radius:999px;
    transform:translate(-50%,-50%);
    background:rgba(255,255,255,.45);
  }
  .rr-marquee-dot.is-active::after{
    background:#FF6B2C;width:20px;height:11px;
  }
  .rr-marquee-photo:not([data-rr-carousel]):not([data-hv2-marquee-carousel]) .rr-marquee-media > img{
    position:absolute;
  }
  /* Caption under photo — quieter than the left headline. */
  .rr-marquee-caption,
  .rr-marquee-score{
    color:rgba(255,255,255,.72);text-align:center;
    padding:6px 12px 10px;margin:0;flex:0 0 auto;width:100%;
    box-sizing:border-box;
    font-family:Inter,Arial,sans-serif;font-weight:600;
    font-size:clamp(11px,1.15vw,13px);
    line-height:1.25;letter-spacing:.04em;text-transform:uppercase;
    word-break:break-word;
    text-shadow:0 1px 6px rgba(0,0,0,.35);
    background:linear-gradient(180deg,transparent,rgba(0,0,0,.22));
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
    background:#F8F9FB;border:1px solid var(--rr-line);border-radius:8px;padding:9px 10px;font-size:13px;
  }
  .rr-report-row .rr-w{color:var(--rr-win);font-weight:700;font-family:'JetBrains Mono',monospace;}
  .rr-report-row .rr-lse{color:var(--rr-loss);font-weight:700;font-family:'JetBrains Mono',monospace;}

  .rr-results-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;}
  .rr-results-box{border:1px solid var(--rr-line);border-radius:9px;padding:10px;background:#FAFBFC;}
  .rr-results-box .rr-title{font-size:12px;font-weight:700;color:var(--rr-navy);margin-bottom:6px;}
  .rr-results-box .rr-row{display:flex;justify-content:space-between;font-size:12px;color:var(--rr-text-soft);}
  .rr-results-box .rr-row b{color:var(--rr-text);font-family:'JetBrains Mono',monospace;}
  .rr-profit{font-family:'JetBrains Mono',monospace;font-weight:700;font-size:14px;color:var(--rr-win);margin-top:6px;}
  .rr-profit.is-loss{color:var(--rr-loss);}

  /* Per-league split, used by the Four Core results box. */
  .rr-league-split{
    list-style:none;margin:8px 0 0;padding:8px 0 0;
    border-top:1px dashed var(--rr-line);
    display:flex;flex-direction:column;gap:4px;
  }
  .rr-league-row{
    display:grid;grid-template-columns:minmax(0,1fr) auto auto;
    align-items:center;gap:6px;font-size:11.5px;
  }
  .rr-league-row.is-default .rr-league-name{color:var(--rr-orange);font-weight:700;}
  .rr-league-name{
    font-family:Oswald,Arial,sans-serif;font-weight:600;color:var(--rr-navy);
    text-transform:uppercase;letter-spacing:.04em;
    min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }
  .rr-league-record{
    font-family:'JetBrains Mono',monospace;color:var(--rr-text);white-space:nowrap;
  }
  .rr-league-profit{
    font-family:'JetBrains Mono',monospace;font-weight:700;color:var(--rr-text-soft);
    white-space:nowrap;text-align:right;min-width:44px;
  }
  .rr-league-profit.is-win{color:var(--rr-win);}
  .rr-league-profit.is-loss{color:var(--rr-loss);}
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
    text-align:center;margin-top:26px;font-size:11.5px;color:var(--rr-text-soft);
    font-family:'JetBrains Mono',monospace;letter-spacing:.04em;
  }

  @media (max-width:1100px){
    .rr-lobby{grid-template-columns:minmax(0,1fr) minmax(0,1fr);}
  }
  @media (max-width:768px){
    .rr-lobby{grid-template-columns:minmax(0,1fr);}
    .rr-marquee{height:auto;min-height:0;max-height:none;flex-direction:column;align-items:stretch;}
    .rr-marquee.rr-marquee--split{flex-direction:column;min-height:0;max-height:none;}
    .rr-marquee--split .rr-marquee-left{order:1;width:100%;max-width:none;flex:0 0 auto;}
    .rr-marquee--split .rr-marquee-right{order:2;width:100%;max-width:none;flex:0 0 auto;}
    .rr-marquee--split .rr-marquee-panels{min-height:clamp(220px,58vw,300px);}
    .rr-marquee-text,.rr-marquee-photo{width:100%;max-width:none;flex:1 1 auto;}
    .rr-marquee-text{min-height:0;padding:16px;justify-content:flex-start;}
    .rr-marquee-photo{min-height:0;height:auto;}
    .rr-marquee-media{
      height:clamp(240px,64vw,320px);min-height:240px;
    }
    .rr-marquee-media > img{
      position:absolute;inset:0;max-width:none;max-height:none;padding:10px;
    }
    .rr-marquee-band{font-size:11px;padding:6px 12px;margin:8px auto 0;}
    .rr-marquee-headline{font-size:clamp(17px,5vw,22px);}
    .rr-marquee-body{font-size:13px;padding:8px 10px;}
    /* Stacked on phones the card grows, so no inner scroll needed. */
    .rr-marquee-mid{overflow-y:visible;max-height:none;}
    .rr-marquee-caption,
    .rr-marquee-score{font-size:11px;padding:6px 10px 10px;letter-spacing:.03em;}
    .rr-buzz-foot{align-items:flex-start;}
    .rr-buzz-tabs{width:100%;justify-content:stretch;}
    .rr-buzz-tab{flex:1 1 0;text-align:center;min-height:36px;}
    .rr-kpi-row-layout{align-items:flex-start;gap:10px;}
  }
  /* Two results boxes side by side leave ~130px each, too narrow for the
     league name, record and profit to share a row. */
  @media (max-width:480px){
    .rr-results-grid{grid-template-columns:1fr;}
  }
  @media (max-width:380px){
    .rr-marquee-band{font-size:12px;}
    .rr-marquee-body{font-size:13px;}
    .rr-league-row{grid-template-columns:minmax(0,1fr) auto;row-gap:2px;}
    .rr-league-profit{grid-column:2;text-align:right;}
  }
</style>
