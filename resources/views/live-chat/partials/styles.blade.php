<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  .lc-public{
    --lc-ink:#0b2545;
    --lc-muted:#64748b;
    --lc-line:#e2e8f0;
    --lc-soft:#f8fafc;
    --lc-accent:#ea580c;
    --lc-ok:#16a34a;
    --lc-ok-soft:#dcfce7;
    --lc-off:#b91c1c;
    font-family:"Source Sans 3",system-ui,-apple-system,Segoe UI,Roboto,sans-serif;
    color:var(--lc-ink);
    background:
      radial-gradient(1000px 420px at 10% -10%, rgba(234,88,12,.1), transparent 55%),
      radial-gradient(900px 380px at 100% 0%, rgba(34,197,94,.08), transparent 50%),
      #0f172a;
    padding:clamp(14px,3vw,28px) 14px calc(28px + env(safe-area-inset-bottom,0px));
    min-height:60vh;
    touch-action:manipulation;
  }
  .lc-public.is-theme-dark{
    --lc-soft:#0f172a;
    --lc-line:#1e293b;
  }
  .lc-shell{
    max-width:1180px;margin:0 auto;
    background:#fff;border:1px solid rgba(255,255,255,.08);
    border-radius:20px;overflow:hidden;
    box-shadow:0 24px 60px rgba(0,0,0,.35);
    border-left:4px solid var(--lc-accent);
  }
  .lc-public.is-theme-dark .lc-shell{background:#0b1220;color:#e2e8f0;border-left-color:#22c55e;}

  .lc-topbar{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;
    padding:.85rem 1.1rem;background:linear-gradient(160deg,#071a33 0%,#0b2545 55%,#163a66 100%);color:#fff;
  }
  .lc-topbar h1{
    margin:0;font-family:Oswald,Impact,sans-serif;font-size:clamp(1.15rem,2.8vw,1.45rem);
    font-weight:700;letter-spacing:.02em;text-transform:uppercase;line-height:1.2;
  }
  .lc-topbar-sub{margin:.2rem 0 0;font-size:.85rem;color:rgba(255,255,255,.78);}
  .lc-status{
    display:inline-flex;align-items:center;gap:.4rem;min-height:36px;padding:.3rem .75rem;
    border-radius:999px;font-size:.72rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase;
  }
  .lc-status.is-live{background:var(--lc-ok-soft);color:#166534;border:1px solid #86efac;}
  .lc-status.is-offline{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
  .lc-status-dot{width:8px;height:8px;border-radius:50%;background:currentColor;}
  .lc-status.is-live .lc-status-dot{animation:lc-pulse 1.6s ease infinite;}
  @keyframes lc-pulse{
    0%{box-shadow:0 0 0 0 rgba(22,163,74,.45);}
    70%{box-shadow:0 0 0 8px rgba(22,163,74,0);}
    100%{box-shadow:0 0 0 0 rgba(22,163,74,0);}
  }

  .lc-layout{display:grid;min-height:0;}
  @media(min-width:992px){
    .lc-layout{grid-template-columns:minmax(0,1.05fr) minmax(320px,.95fr);align-items:stretch;}
  }

  .lc-stage{background:var(--lc-soft);padding:clamp(1rem,2.5vw,1.6rem);border-right:1px solid var(--lc-line);min-width:0;}
  .lc-public.is-theme-dark .lc-stage{background:#0f172a;border-right-color:#1e293b;}
  .lc-stage-title{
    margin:0 0 .65rem;font-family:Oswald,Impact,sans-serif;font-size:clamp(1.35rem,3vw,1.85rem);
    font-weight:700;letter-spacing:.02em;text-transform:uppercase;line-height:1.15;color:var(--lc-ink);
  }
  .lc-public.is-theme-dark .lc-stage-title{color:#f8fafc;}
  .lc-stage-title::after{
    content:"";display:block;width:56px;height:4px;margin-top:.5rem;border-radius:2px;
    background:linear-gradient(90deg,#ea580c,#f97316);
  }
  .lc-stage-desc{
    margin:0;font-size:.98rem;line-height:1.7;color:#475569;white-space:pre-wrap;
    border-left:3px solid #e2e8f0;padding-left:.85rem;max-width:42rem;overflow-wrap:anywhere;
  }
  .lc-public.is-theme-dark .lc-stage-desc{color:#cbd5e1;border-left-color:#334155;}
  .lc-video{
    margin-top:1.15rem;padding-top:1.15rem;border-top:1px solid var(--lc-line);
    border-radius:0;overflow:hidden;
  }
  .lc-video-frame{
    position:relative;width:100%;padding-bottom:56.25%;height:0;overflow:hidden;
    border-radius:14px;background:#000;box-shadow:0 10px 28px rgba(15,23,42,.22);
  }
  .lc-video-frame iframe{position:absolute;inset:0;width:100%;height:100%;border:0;}

  .lc-chat-col{background:#eef2f7;padding:clamp(.75rem,2vw,1.25rem);display:flex;flex-direction:column;min-width:0;}
  .lc-public.is-theme-dark .lc-chat-col{background:#020617;}
  .lc-chat{
    background:#fff;border:1px solid #86efac;border-radius:16px;overflow:visible;
    display:flex;flex-direction:column;min-height:420px;flex:1;position:relative;
    box-shadow:0 8px 28px rgba(15,23,42,.08);
  }
  .lc-chat-head,.lc-chat-meta,.lc-chat-hint-bar,.lc-composer,.lc-composer-closed{flex:0 0 auto;}
  .lc-public.is-theme-dark .lc-chat{background:#0b1220;border-color:#166534;}
  .lc-chat-head{
    background:linear-gradient(135deg,#166534 0%,#22c55e 100%);color:#fff;
    padding:.85rem 1rem;display:flex;flex-wrap:wrap;align-items:center;gap:.65rem;
  }
  .lc-league-logo{width:36px;height:36px;object-fit:contain;border-radius:8px;background:rgba(255,255,255,.15);padding:2px;}
  .lc-chat-title{margin:0;font-size:1.05rem;font-weight:800;letter-spacing:-.01em;}
  .lc-chat-host{margin:.15rem 0 0;font-size:.82rem;opacity:.92;}
  .lc-chat-meta{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.5rem;
    padding:.55rem 1rem;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:.8rem;color:var(--lc-muted);
  }
  .lc-public.is-theme-dark .lc-chat-meta{background:#0f172a;border-bottom-color:#1e293b;color:#94a3b8;}
  .lc-chat-hint-bar{
    padding:.45rem 1rem;text-align:center;font-size:.82rem;font-style:italic;color:var(--lc-muted);
    border-bottom:1px solid #e2e8f0;background:#fff;
  }
  .lc-public.is-theme-dark .lc-chat-hint-bar{background:#0b1220;border-bottom-color:#1e293b;color:#94a3b8;}

  .lc-pinned-slot{
    flex:0 0 auto;padding:.65rem .85rem .55rem;background:#0b1220;border-bottom:1px solid #1e293b;
    position:sticky;top:0;z-index:4;
  }
  .lc-pinned-slot[hidden]{display:none!important;}
  .lc-pinned-slot .lc-msg{margin:0;}
  .lc-pinned-slot .lc-bubble{
    max-width:100%;width:100%;
    border:1px solid #38bdf8;box-shadow:0 0 0 1px rgba(56,189,248,.28);
    background:linear-gradient(135deg,rgba(14,165,233,.28),rgba(15,23,42,.96));
  }
  .lc-pinned-slot .lc-msg.is-host .lc-bubble{background:linear-gradient(135deg,#166534,#16a34a);border-color:#86efac;}
  .lc-messages{
    flex:1 1 auto;min-height:180px;max-height:min(48vh,480px);overflow:auto;-webkit-overflow-scrolling:touch;
    padding:.85rem 1rem 2.4rem;background:#0f172a;border-radius:0;
    background-image:
      radial-gradient(circle at top left, rgba(56,189,248,.12), transparent 55%),
      radial-gradient(circle at bottom right, rgba(34,197,94,.12), transparent 55%);
  }
  .lc-empty{color:#94a3b8;text-align:center;padding:2rem .75rem;font-size:.9rem;}
  .lc-msg{display:flex;align-items:flex-end;gap:.5rem;margin:.2rem 0;font-size:.9rem;}
  .lc-msg.is-new-user{margin-top:.55rem;}
  .lc-msg.is-continued{margin-top:.12rem;}
  .lc-msg.is-self{justify-content:flex-end;}
  .lc-avatar{
    flex:0 0 auto;width:32px;height:32px;border-radius:50%;display:grid;place-items:center;
    font-size:.75rem;font-weight:800;color:#fff;text-transform:uppercase;
    box-shadow:0 0 0 2px rgba(15,23,42,.75);
  }
  .lc-avatar.c0{background:#0ea5e9}.lc-avatar.c1{background:#6366f1}.lc-avatar.c2{background:#f97316}
  .lc-avatar.c3{background:#10b981}.lc-avatar.c4{background:#ec4899}.lc-avatar.c5{background:#eab308}.lc-avatar.c6{background:#22c55e}
  .lc-msg.is-self .lc-avatar{order:2;margin-left:.35rem;box-shadow:0 0 0 2px rgba(37,99,235,.75);}
  .lc-bubble{
    min-width:0;max-width:min(100%,420px);padding:.45rem .8rem;border-radius:18px;
    background:rgba(15,23,42,.92);color:#e2e8f0;box-shadow:0 4px 12px rgba(15,23,42,.3);
  }
  .lc-msg.is-host .lc-bubble{background:linear-gradient(135deg,#166534,#16a34a);color:#ecfdf5;}
  .lc-msg.is-self .lc-bubble{background:linear-gradient(135deg,#2563eb,#3b82f6);color:#eff6ff;margin-left:auto;text-align:right;}
  .lc-msg-head{display:flex;flex-wrap:wrap;align-items:baseline;gap:.3rem .45rem;margin-bottom:.1rem;}
  .lc-msg-user{font-weight:800;font-size:.82rem;color:#e5e7eb;}
  .lc-msg.is-host .lc-msg-user{color:#bbf7d0;}
  .lc-host-pill{
    font-size:.65rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    padding:.1rem .4rem;border-radius:999px;background:linear-gradient(135deg,#facc15,#f97316);color:#0f172a;
  }
  .lc-pin-pill{
    font-size:.65rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    padding:.1rem .4rem;border-radius:999px;background:#0ea5e9;color:#0f172a;
  }
  .lc-msg-time{font-size:11px;opacity:.85;white-space:nowrap;}
  .lc-msg-text{display:block;margin-top:.12rem;line-height:1.4;overflow-wrap:anywhere;}

  .lc-scroll-new{
    position:absolute;right:1rem;bottom:5.2rem;z-index:5;min-height:36px;padding:.25rem .85rem;
    border-radius:999px;border:1px solid #334155;background:#0f172a;color:#e2e8f0;font-size:.78rem;font-weight:700;
    cursor:pointer;box-shadow:0 8px 20px rgba(15,23,42,.45);
  }
  .lc-scroll-new[hidden]{display:none!important;}
  .lc-scroll-new:focus-visible{outline:2px solid #22c55e;outline-offset:2px;}

  .lc-composer{
    padding:.85rem .85rem calc(.85rem + env(safe-area-inset-bottom,0px));
    border-top:1px solid #1e293b;background:#020617;border-radius:0 0 16px 16px;z-index:3;
  }
  .lc-composer-closed{padding:1rem;text-align:center;color:#94a3b8;font-size:.88rem;border-top:1px solid #1e293b;background:#020617;}
  .lc-form{display:flex;flex-direction:column;gap:.55rem;}
  .lc-name-row{display:flex;gap:.5rem;}
  .lc-field-grow{flex:1;min-width:0;}
  .lc-field-label{
    display:block;margin:0 0 .35rem;font-size:11px;font-weight:800;letter-spacing:.06em;
    text-transform:uppercase;color:#94a3b8;
  }
  .lc-name-input,.lc-public .lc-name-input{
    width:100%;min-height:44px;border-radius:12px;border:1px solid #334155!important;
    background:#0f172a!important;color:#f8fafc!important;-webkit-text-fill-color:#f8fafc!important;
    padding:.5rem .85rem;font-weight:600;font-size:16px;box-shadow:none;flex:none;
  }
  .lc-name-input:focus{outline:none;border-color:#22c55e!important;box-shadow:0 0 0 3px rgba(34,197,94,.2)!important;}
  .lc-input-row{
    display:flex;align-items:center;gap:.35rem;min-height:52px;width:100%;
    background:#111827!important;border:1px solid #475569!important;border-radius:14px;
    padding:.3rem .4rem .3rem .9rem;box-shadow:0 4px 14px rgba(15,23,42,.45);
  }
  .lc-input-row:focus-within{border-color:#22c55e!important;box-shadow:0 0 0 3px rgba(34,197,94,.25)!important;}
  .lc-message-input,.lc-public #lc-message.lc-message-input{
    flex:1 1 auto;min-width:0;width:100%;border:0!important;background:transparent!important;
    color:#f8fafc!important;-webkit-text-fill-color:#f8fafc!important;
    font-size:16px;font-weight:600;min-height:44px;padding:.35rem 0;box-shadow:none!important;
    opacity:1!important;caret-color:#22c55e;
  }
  .lc-message-input:focus{outline:none!important;}
  .lc-message-input::placeholder{color:#94a3b8!important;opacity:1!important;-webkit-text-fill-color:#94a3b8!important;}
  .lc-icon-btn{
    flex:0 0 auto;width:44px;height:44px;border:0;border-radius:999px;background:transparent;color:#94a3b8;
    cursor:pointer;display:grid;place-items:center;font-size:1.15rem;
  }
  .lc-icon-btn:hover,.lc-icon-btn:focus-visible{color:#22c55e;outline:none;}
  .lc-icon-btn[aria-expanded="true"]{color:#22c55e;background:rgba(34,197,94,.12);}
  .lc-send-btn{
    flex:0 0 auto;width:44px;height:44px;border:0;border-radius:999px;cursor:pointer;
    background:linear-gradient(135deg,#16a34a,#22c55e);color:#ecfdf5;
    display:grid;place-items:center;box-shadow:0 8px 18px rgba(22,163,74,.4);
  }
  .lc-send-btn:hover{filter:brightness(1.05);}
  .lc-send-btn:focus-visible{outline:2px solid #86efac;outline-offset:2px;}
  .lc-send-btn:disabled{opacity:.55;cursor:not-allowed;}
  .lc-composer-meta{display:flex;justify-content:space-between;align-items:center;gap:.5rem;min-height:18px;}
  .lc-field-error{color:#f87171;font-size:.78rem;font-weight:700;}
  .lc-field-error[hidden]{display:none!important;}
  .lc-count{font-size:.75rem;color:#94a3b8;}
  .lc-count.is-warn{color:#fb923c;font-weight:700;}

  .lc-emoji-picker{
    position:absolute;bottom:calc(100% + 6px);left:0;z-index:20;max-height:200px;overflow:auto;
    width:min(100%,280px);padding:.5rem;border-radius:12px;border:1px solid #e2e8f0;background:#fff;
    box-shadow:0 12px 28px rgba(15,23,42,.18);
  }
  .lc-emoji-picker[hidden]{display:none!important;}
  .lc-emoji-grid{display:grid;grid-template-columns:repeat(8,1fr);gap:2px;}
  .lc-emoji-grid button{
    width:32px;height:32px;border:0;border-radius:8px;background:transparent;cursor:pointer;font-size:1.2rem;
  }
  .lc-emoji-grid button:hover,.lc-emoji-grid button:focus-visible{background:#f1f5f9;outline:none;}
  .lc-message-wrap{position:relative;flex:1;min-width:0;}

  @media(max-width:991px){
    .lc-stage{border-right:0;border-bottom:1px solid var(--lc-line);}
    .lc-messages{max-height:min(58vh,480px);}
  }
  @media(max-width:767px){
    .lc-public{padding:10px 8px calc(18px + env(safe-area-inset-bottom,0px));}
    .lc-shell{border-radius:14px;}
    .lc-chat{min-height:360px;border-radius:14px;}
    .lc-messages{max-height:min(50vh,420px);}
    .lc-name-input{display:block!important;}
  }
  @media(prefers-reduced-motion:reduce){
    .lc-status.is-live .lc-status-dot,.lc-send-btn{animation:none;transition:none;}
  }
</style>
