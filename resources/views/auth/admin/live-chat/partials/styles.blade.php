<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  .lc-page{
    --lc-ink:#0b2545;
    --lc-muted:#64748b;
    --lc-line:#e2e8f0;
    --lc-soft:#f8fafc;
    --lc-accent:#ea580c;
    --lc-accent-hot:#ff6b2c;
    --lc-ok:#16a34a;
    --lc-ok-soft:#dcfce7;
    --lc-off:#b91c1c;
    --lc-off-soft:#fee2e2;
    --lc-radius:16px;
    --lc-shadow:0 4px 20px rgba(11,37,69,.06);
    font-family:"Source Sans 3",system-ui,-apple-system,Segoe UI,Roboto,sans-serif;
    color:var(--lc-ink);
  }
  main.main:has(.lc-hero){
    background:
      radial-gradient(1100px 400px at 8% -8%, rgba(34,197,94,.08), transparent 55%),
      radial-gradient(900px 360px at 100% 0%, rgba(234,88,12,.06), transparent 50%),
      #f1f5f9;
    padding-top:0;
  }
  .lc-wrap{padding:0 0 clamp(2rem,4vw,3rem);}
  .lc-wrap > .lc-card + .lc-card{margin-top:1rem;}

  .lc-hero{
    background:
      linear-gradient(125deg,rgba(34,197,94,.18) 0%,transparent 42%),
      linear-gradient(160deg,#071a33 0%,#0b2545 48%,#163a66 100%);
    color:#fff;border-radius:0 0 24px 24px;padding:1.15rem 0 1.25rem;margin:0 0 1rem;
    position:relative;overflow:hidden;
  }
  .lc-hero::before{
    content:"";position:absolute;inset:0;
    background:radial-gradient(480px 200px at 90% 10%, rgba(255,107,44,.22), transparent 60%);
    pointer-events:none;
  }
  .lc-hero .container-fluid{position:relative;z-index:1;}
  .lc-crumb{display:flex;flex-wrap:wrap;gap:.35rem;list-style:none;padding:0;margin:0;font-size:.78rem;}
  .lc-crumb a{color:rgba(255,255,255,.72);text-decoration:none;}
  .lc-crumb a:hover,.lc-crumb a:focus-visible{color:#fff;outline:none;}
  .lc-crumb .active{color:#fff;font-weight:700;}
  .lc-hero h1{
    font-family:Oswald,Impact,sans-serif;font-size:clamp(1.5rem,3.2vw,2rem);
    font-weight:700;margin:.4rem 0 0;letter-spacing:.02em;text-transform:uppercase;line-height:1.15;
  }
  .lc-hero p{margin:.4rem 0 0;opacity:.9;font-size:.95rem;max-width:40rem;line-height:1.45;}
  .lc-hero-actions{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:1rem;}
  .lc-btn{
    appearance:none;border:0;border-radius:12px;min-height:44px;padding:.5rem 1rem;
    font-weight:700;font-size:.88rem;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:.4rem;
    text-decoration:none;transition:transform .15s ease,box-shadow .15s ease,background .15s ease,border-color .15s ease,opacity .15s ease;
  }
  .lc-btn:hover{transform:translateY(-1px);text-decoration:none;}
  .lc-btn:focus-visible{outline:3px solid rgba(234,88,12,.35);outline-offset:2px;}
  .lc-btn:disabled{opacity:.55;cursor:not-allowed;transform:none;}
  .lc-btn-primary{background:linear-gradient(180deg,#ff7a3d 0%,#ea580c 100%)!important;color:#fff!important;box-shadow:0 8px 18px rgba(234,88,12,.28);}
  .lc-btn-ghost{
    background:rgba(255,255,255,.08)!important;color:#fff!important;border:1px solid rgba(255,255,255,.2);
  }
  .lc-btn-ghost:hover{background:rgba(255,255,255,.16)!important;color:#fff!important;}
  .lc-btn-danger{
    background:#fff!important;color:#b91c1c!important;border:1px solid #fecaca;
  }
  .lc-btn-danger:hover{border-color:#f87171;background:#fef2f2!important;}
  .lc-btn-solid{
    background:#fff!important;color:var(--lc-ink)!important;border:1px solid var(--lc-line);
  }
  .lc-btn-solid:hover{border-color:#fdba74;color:var(--lc-accent)!important;}
  .lc-btn-ok{background:var(--lc-ok)!important;color:#fff!important;}
  .lc-btn-sm{min-height:40px;padding:.35rem .75rem;font-size:.8rem;border-radius:10px;}
  .lc-btn-icon{min-width:44px;padding:.35rem;}

  .lc-status{
    display:inline-flex;align-items:center;gap:.4rem;min-height:36px;padding:.3rem .75rem;
    border-radius:999px;font-size:.75rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase;
  }
  .lc-status.is-live{background:var(--lc-ok-soft);color:#166534;border:1px solid #86efac;}
  .lc-status.is-offline{background:var(--lc-off-soft);color:#991b1b;border:1px solid #fecaca;}
  .lc-status-dot{width:8px;height:8px;border-radius:50%;background:currentColor;}
  .lc-status.is-live .lc-status-dot{box-shadow:0 0 0 0 rgba(22,163,74,.55);animation:lc-pulse 1.6s ease infinite;}
  @keyframes lc-pulse{
    0%{box-shadow:0 0 0 0 rgba(22,163,74,.45);}
    70%{box-shadow:0 0 0 8px rgba(22,163,74,0);}
    100%{box-shadow:0 0 0 0 rgba(22,163,74,0);}
  }

  .lc-metrics{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.75rem;margin:0 0 1rem;
  }
  .lc-metric{
    background:#fff;border:1px solid var(--lc-line);border-radius:var(--lc-radius);
    box-shadow:var(--lc-shadow);padding:1rem 1.1rem;display:flex;align-items:center;gap:.85rem;min-width:0;
  }
  .lc-metric-icon{
    width:44px;height:44px;border-radius:12px;display:grid;place-items:center;flex:0 0 auto;font-size:1.15rem;
  }
  .lc-metric-icon.is-navy{background:#eef2ff;color:#3730a3;}
  .lc-metric-icon.is-amber{background:#fff7ed;color:var(--lc-accent);}
  .lc-metric-icon.is-slate{background:#f1f5f9;color:#475569;}
  .lc-metric-label{margin:0;font-size:.68rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;color:var(--lc-muted);}
  .lc-metric-value{margin:.1rem 0 0;font-size:1.35rem;font-weight:800;letter-spacing:-.02em;line-height:1.1;}

  .lc-toolbar{
    position:sticky;top:0;z-index:40;margin:0 0 1rem;
    background:rgba(255,255,255,.92);border:1px solid var(--lc-line);border-radius:14px;
    box-shadow:0 8px 24px rgba(11,37,69,.08);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
    padding:.65rem .85rem;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.65rem;
  }

  .lc-subnav{
    display:flex;flex-wrap:nowrap;gap:.4rem;overflow-x:auto;-webkit-overflow-scrolling:touch;
    margin:0 0 1rem;padding:.1rem 0;scrollbar-width:none;
  }
  .lc-subnav::-webkit-scrollbar{display:none;}
  .lc-subnav button{
    flex:0 0 auto;appearance:none;border:1px solid var(--lc-line);background:#fff;color:var(--lc-ink);
    min-height:44px;padding:.45rem 1rem;border-radius:999px;font-weight:700;font-size:.82rem;cursor:pointer;
    display:inline-flex;align-items:center;gap:.4rem;white-space:nowrap;
    transition:background .15s ease,border-color .15s ease,color .15s ease,box-shadow .15s ease;
  }
  .lc-subnav button:hover,.lc-subnav button:focus-visible{
    border-color:#fdba74;color:var(--lc-accent);outline:none;
  }
  .lc-subnav button.is-active{
    background:var(--lc-accent-hot);border-color:transparent;color:#fff;
    box-shadow:0 6px 16px rgba(234,88,12,.3);
  }

  .lc-card{
    background:#fff;border:1px solid var(--lc-line);border-radius:var(--lc-radius);
    box-shadow:var(--lc-shadow);overflow:hidden;
  }
  .lc-card-head{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.65rem;
    padding:.9rem 1.1rem;border-bottom:1px solid var(--lc-line);background:var(--lc-soft);
  }
  .lc-card-title{margin:0;font-size:.72rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;color:var(--lc-muted);}
  .lc-card-body{padding:clamp(1rem,2.5vw,1.35rem);}
  .lc-field{display:flex;flex-direction:column;gap:.35rem;min-width:0;margin-bottom:1rem;}
  .lc-field label{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:var(--lc-muted);margin:0;}
  .lc-field input,.lc-field select,.lc-field textarea{
    min-height:44px;border:1px solid #cbd5e1;border-radius:12px;padding:.5rem .8rem;
    font-weight:600;color:var(--lc-ink);background:#fff;width:100%;
    transition:border-color .15s ease,box-shadow .15s ease;
  }
  .lc-field textarea{min-height:120px;font-weight:500;line-height:1.45;}
  .lc-field input:focus,.lc-field select:focus,.lc-field textarea:focus{
    outline:none;border-color:var(--lc-accent);box-shadow:0 0 0 3px rgba(234,88,12,.18);
  }
  .lc-hint{margin:.25rem 0 0;font-size:.8rem;color:var(--lc-muted);line-height:1.4;}
  .lc-char-count{font-size:.8rem;color:var(--lc-muted);}
  .lc-char-count.warn{color:var(--lc-accent);font-weight:700;}
  .lc-grid{display:grid;gap:1rem;}
  @media(min-width:768px){.lc-grid-3{grid-template-columns:repeat(3,minmax(0,1fr));}}

  .lc-switch{display:flex;flex-wrap:wrap;align-items:center;gap:.75rem;min-height:44px;}
  .lc-switch input{width:48px;height:28px;accent-color:var(--lc-ok);cursor:pointer;}

  .lc-youtube-preview{margin-top:.75rem;border-radius:12px;overflow:hidden;background:#000;max-width:360px;display:none;}
  .lc-youtube-preview.is-on{display:block;}
  .lc-youtube-preview iframe{display:block;width:100%;height:200px;border:0;}

  .lc-chat-layout{display:grid;gap:1rem;}
  @media(min-width:992px){.lc-chat-layout{grid-template-columns:minmax(280px,.9fr) minmax(0,1.4fr);align-items:start;}}

  .lc-admin-chat{border:1px solid #86efac;border-radius:14px;overflow:hidden;background:#fff;}
  .lc-admin-chat-header{
    background:linear-gradient(135deg,#166534 0%,#22c55e 100%);color:#fff;
    padding:.75rem 1rem;font-weight:700;font-size:.9rem;
  }
  .lc-admin-chat-messages{height:min(52vh,360px);overflow-y:auto;-webkit-overflow-scrolling:touch;padding:.75rem 1rem;background:var(--lc-soft);font-size:.875rem;}
  .lc-admin-msg{padding:.55rem 0;border-bottom:1px solid #e2e8f0;}
  .lc-admin-msg:last-child{border-bottom:0;}
  .lc-admin-msg.pinned{background:#fef3c7;margin:0 -.25rem;padding:.55rem .5rem;border-radius:10px;border-bottom:0;}
  .lc-admin-msg .user{font-weight:800;color:var(--lc-ink);}
  .lc-admin-msg .time{font-size:.72rem;color:#94a3b8;margin-left:.45rem;}
  .lc-admin-msg .text{display:block;margin-top:.2rem;color:#334155;line-height:1.4;overflow-wrap:anywhere;}
  .lc-admin-chat-input{padding:.75rem;border-top:1px solid var(--lc-line);display:flex;gap:.5rem;background:#fff;}
  .lc-admin-chat-input input[type="text"]{
    flex:1;min-width:0;min-height:44px;border-radius:12px;border:1px solid #cbd5e1;padding:.5rem .75rem;font-weight:600;
  }
  .lc-admin-chat-input input:focus{outline:none;border-color:var(--lc-ok);box-shadow:0 0 0 3px rgba(34,197,94,.2);}
  .lc-admin-chat-empty{color:#94a3b8;text-align:center;padding:2rem .5rem;}

  .lc-filters{display:flex;flex-wrap:wrap;gap:.4rem;}
  .lc-filters button{
    appearance:none;border:1px solid var(--lc-line);background:#fff;color:var(--lc-muted);
    min-height:36px;padding:.25rem .7rem;border-radius:999px;font-size:.75rem;font-weight:800;cursor:pointer;
  }
  .lc-filters button.is-active{background:#fff7ed;border-color:#fdba74;color:var(--lc-accent);}
  .lc-filters button:focus-visible{outline:2px solid rgba(234,88,12,.35);outline-offset:2px;}

  .lc-search{min-height:44px;border:1px solid #cbd5e1;border-radius:12px;padding:.45rem .8rem;font-weight:600;min-width:0;width:100%;max-width:220px;}
  .lc-search:focus{outline:none;border-color:var(--lc-accent);box-shadow:0 0 0 3px rgba(234,88,12,.18);}

  .lc-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch;}
  .lc-table{width:100%;border-collapse:collapse;font-size:.9rem;}
  .lc-table th{
    text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--lc-muted);
    padding:.75rem .85rem;border-bottom:1px solid var(--lc-line);white-space:nowrap;background:var(--lc-soft);
  }
  .lc-table td{padding:.8rem .85rem;border-bottom:1px solid #f1f5f9;vertical-align:middle;color:var(--lc-ink);}
  .lc-table tr:last-child td{border-bottom:0;}
  .lc-table tbody tr:hover td{background:#fffaf5;}
  .lc-table .msg-text{max-width:280px;overflow-wrap:anywhere;}
  .lc-msg-row.host-msg td{background:#f0fdf4;}
  .lc-msg-row.is-hidden-row td{background:#f8fafc;color:#64748b;}
  .lc-badge{
    display:inline-flex;align-items:center;border-radius:999px;padding:.2rem .55rem;
    font-size:.68rem;font-weight:800;letter-spacing:.03em;text-transform:uppercase;white-space:nowrap;
  }
  .lc-badge.is-pinned{background:#fef3c7;color:#92400e;border:1px solid #fde68a;}
  .lc-badge.is-hidden{background:#e2e8f0;color:#475569;border:1px solid #cbd5e1;}
  .lc-live-poll{
    display:inline-flex;align-items:center;gap:.3rem;margin-left:.4rem;padding:.15rem .45rem;
    border-radius:999px;font-size:.62rem;font-weight:800;letter-spacing:.05em;text-transform:uppercase;
    background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;vertical-align:middle;
  }
  .lc-live-poll::before{
    content:"";width:6px;height:6px;border-radius:50%;background:currentColor;
    box-shadow:0 0 0 0 rgba(4,120,87,.45);animation:lc-pulse 1.6s ease infinite;
  }
  .lc-actions{display:flex;flex-wrap:wrap;gap:.35rem;}

  .lc-embed-code{
    width:100%;min-height:110px;border-radius:12px;border:1px solid #1e293b;background:#0f172a;color:#e2e8f0;
    padding:.85rem;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:.8rem;line-height:1.45;
  }

  .lc-empty{text-align:center;padding:2.5rem 1rem;color:var(--lc-muted);}
  .lc-empty i{font-size:2rem;color:#cbd5e1;display:block;margin-bottom:.5rem;}

  .lc-pane[hidden],.lc-settings-panes[hidden],.lc-ops-panes[hidden]{display:none!important;}

  @media(max-width:991px){
    .lc-metrics{grid-template-columns:1fr;}
  }
  @media(max-width:767px){
    .lc-hero{border-radius:0 0 18px 18px;}
    .lc-btn{width:100%;}
    .lc-hero-actions .lc-btn{width:auto;flex:1 1 auto;}
    .lc-toolbar{border-radius:0;margin-left:-.25rem;margin-right:-.25rem;}
    .lc-search{max-width:none;}
    .lc-table .msg-text{max-width:160px;}
    .lc-metric-value{font-size:1.2rem;}
  }
  @media(prefers-reduced-motion:reduce){
    .lc-btn,.lc-subnav button{transition:none;}
    .lc-btn:hover{transform:none;}
    .lc-status.is-live .lc-status-dot{animation:none;}
    .lc-toolbar{-webkit-backdrop-filter:none;backdrop-filter:none;background:#fff;}
  }
</style>
