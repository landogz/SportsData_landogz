<style>
  .isc-page{
    --isc-orange:#e85d04;
    --isc-orange-dark:#c44c00;
    --isc-navy:#0b2545;
    --isc-border:#e2e8f0;
    --isc-muted:#64748b;
    --isc-bg:#f1f5f9;
    --isc-card:#ffffff;
    --isc-ring:rgba(232,93,4,.35);
    max-width:1100px;
    margin:0 auto;
    padding:20px 14px 64px;
    font-family:'Source Sans 3',system-ui,-apple-system,sans-serif;
    color:#0f172a;
    background:var(--isc-bg);
    touch-action:manipulation;
    overscroll-behavior:contain;
  }
  .isc-sr-only{
    position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;
    clip:rect(0,0,0,0);white-space:nowrap;border:0;
  }
  .isc-label-soft{font-weight:600;text-transform:none;letter-spacing:0;color:#94a3b8;}
  .isc-hint-tight{margin-top:0;max-width:40rem;}
  .isc-prefill{
    display:flex;flex-wrap:wrap;align-items:center;gap:.4rem .55rem;
    margin:12px 0 0;font-size:13px;font-weight:600;color:#cbd5e1;
  }
  .isc-prefill-chip{
    display:inline-flex;align-items:center;min-height:28px;padding:2px 10px;
    border-radius:999px;background:rgba(234,88,12,.22);border:1px solid rgba(253,186,116,.45);
    color:#ffedd5;font-weight:800;font-size:12px;letter-spacing:.02em;
  }

  /* Progress */
  .isc-progress{margin:0 0 14px;}
  .isc-progress-list{
    list-style:none;margin:0;padding:10px 12px;display:flex;flex-wrap:wrap;gap:8px;
    background:#fff;border:1px solid var(--isc-border);border-radius:14px;
    box-shadow:0 1px 2px rgba(15,23,42,.04);
  }
  .isc-progress-item{
    flex:1 1 0;min-width:96px;display:flex;align-items:center;gap:8px;
    min-height:44px;padding:6px 10px;border-radius:10px;color:var(--isc-muted);font-weight:700;font-size:13px;
  }
  .isc-progress-num{
    width:28px;height:28px;border-radius:50%;display:grid;place-items:center;flex:0 0 auto;
    background:#e2e8f0;color:#475569;font-size:12px;font-weight:800;
  }
  .isc-progress-item.is-done .isc-progress-num{background:#ecfdf5;color:#047857;}
  .isc-progress-item.is-current{
    background:#fff7ed;color:var(--isc-navy);
  }
  .isc-progress-item.is-current .isc-progress-num{
    background:var(--isc-orange);color:#fff;
  }
  .isc-progress-item.is-ready .isc-progress-num{background:#ffedd5;color:var(--isc-orange-dark);}

  /* Error summary */
  .isc-error-summary{
    margin:0 0 14px;padding:14px 16px;border-radius:12px;
    border:1px solid #fecaca;background:#fef2f2;outline:none;
  }
  .isc-error-summary[hidden]{display:none!important;}
  .isc-error-summary-title{
    margin:0 0 6px;font-size:13px;font-weight:800;text-transform:uppercase;
    letter-spacing:.05em;color:#b91c1c;
  }
  .isc-error-summary ul{margin:0;padding-left:1.15rem;color:#b91c1c;font-size:14px;font-weight:600;}
  .isc-error-summary a{color:#9f1239;font-weight:700;}
  .isc-error-summary a:focus-visible{outline:2px solid #dc2626;outline-offset:2px;}
  .isc-hero{
    background:linear-gradient(135deg,#0b2545 0%,#1e3a5f 55%,#0f172a 100%);
    color:#fff;
    border-radius:16px;
    padding:clamp(18px,3vw,28px);
    margin-bottom:16px;
    box-shadow:0 10px 28px rgba(11,37,69,.18);
  }
  .isc-back{
    display:inline-flex;
    align-items:center;
    gap:6px;
    min-height:44px;
    color:#cbd5e1;
    font-weight:600;
    text-decoration:none;
    margin-bottom:4px;
    transition:color .2s ease;
  }
  .isc-back:hover,.isc-back:focus-visible{color:#fff;outline:none;}
  .isc-hero h1{
    font-family:'Oswald',sans-serif;
    font-size:clamp(1.75rem,5vw,2.4rem);
    margin:0 0 6px;
    text-transform:uppercase;
    letter-spacing:.02em;
    line-height:1.1;
  }
  .isc-sub{margin:0;color:#94a3b8;font-size:15px;line-height:1.5;max-width:42rem;}
  .isc-trust{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:14px;
  }
  .isc-trust span{
    display:inline-flex;
    align-items:center;
    gap:6px;
    min-height:36px;
    padding:6px 12px;
    border-radius:999px;
    background:rgba(255,255,255,.1);
    border:1px solid rgba(255,255,255,.14);
    font-size:12px;
    font-weight:700;
    color:#e2e8f0;
  }
  .isc-layout{
    display:grid;
    gap:16px;
  }
  @media(min-width:900px){
    .isc-layout{grid-template-columns:minmax(0,1.2fr) minmax(280px,.8fr);align-items:start;}
    .isc-aside{position:sticky;top:88px;}
  }
  .isc-card{
    background:var(--isc-card);
    border:1px solid var(--isc-border);
    border-radius:14px;
    padding:clamp(14px,2.5vw,20px);
    margin-bottom:0;
    box-shadow:0 1px 2px rgba(15,23,42,.04);
  }
  .isc-form .isc-card + .isc-card{margin-top:12px;}
  .isc-card h2{
    font-family:'Oswald',sans-serif;
    font-size:clamp(1rem,2.5vw,1.15rem);
    margin:0 0 4px;
    letter-spacing:.04em;
    text-transform:uppercase;
    color:var(--isc-navy);
  }
  .isc-step{
    display:inline-block;
    font-size:11px;
    font-weight:700;
    letter-spacing:.06em;
    text-transform:uppercase;
    color:var(--isc-orange);
    margin-bottom:2px;
  }
  .isc-seg{display:flex;flex-wrap:wrap;gap:10px;margin-top:10px;}
  .isc-seg button{
    min-height:48px;
    padding:10px 16px;
    border:1px solid var(--isc-border);
    border-radius:12px;
    background:#fff;
    font-weight:700;
    font-size:14px;
    cursor:pointer;
    color:#334155;
    transition:background .2s ease,border-color .2s ease,color .2s ease,box-shadow .2s ease;
  }
  .isc-seg button:hover{border-color:#fdba74;color:var(--isc-navy);}
  .isc-seg button:focus-visible{
    outline:2px solid var(--isc-orange);
    outline-offset:2px;
  }
  .isc-seg button.is-active{
    background:var(--isc-orange);
    border-color:var(--isc-orange);
    color:#fff;
    box-shadow:0 4px 14px rgba(232,93,4,.28);
  }
  .isc-seg button .isc-seg-price{
    display:block;
    font-size:11px;
    font-weight:600;
    opacity:.85;
    margin-top:2px;
  }
  .isc-grid{display:grid;gap:12px;margin-top:10px;}
  @media(min-width:640px){.isc-grid-2{grid-template-columns:1fr 1fr;}}
  .isc-field-full{grid-column:1/-1;}
  .isc-facility-filter{margin-bottom:8px;}
  .isc-field label{
    display:block;
    font-size:12px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.04em;
    color:var(--isc-muted);
    margin-bottom:6px;
  }
  .isc-field input,.isc-field select{
    width:100%;
    min-height:48px;
    border:1px solid var(--isc-border);
    border-radius:10px;
    padding:10px 12px;
    font-size:16px;
    box-sizing:border-box;
    background:#fff;
    color:#0f172a;
    transition:border-color .2s ease,box-shadow .2s ease;
  }
  /* Beat any leftover header select rules; keep a clear chevron */
  .isc-field select{
    -webkit-appearance:none;
    -moz-appearance:none;
    appearance:none;
    flex:none;
    font-family:inherit;
    font-weight:600;
    cursor:pointer;
    padding-right:2.75rem;
    border:1px solid var(--isc-border)!important;
    background-color:#fff!important;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat:no-repeat;
    background-position:right 14px center;
    background-size:14px;
    color:#0f172a!important;
  }
  .isc-field select option{
    color:#0f172a;
    background:#fff;
  }
  .isc-field input:focus,.isc-field select:focus{
    outline:none;
    border-color:var(--isc-orange)!important;
    box-shadow:0 0 0 3px var(--isc-ring);
  }
  .isc-field.is-invalid input,
  .isc-field.is-invalid select{
    border-color:#dc2626;
    box-shadow:0 0 0 3px rgba(220,38,38,.15);
  }
  .isc-field-error{
    display:none;
    margin-top:6px;
    font-size:12px;
    font-weight:600;
    color:#dc2626;
  }
  .isc-field.is-invalid .isc-field-error{display:block;}
  .isc-summary-row{
    display:flex;
    justify-content:space-between;
    align-items:baseline;
    gap:12px;
    padding:10px 0;
    border-bottom:1px solid #f1f5f9;
    font-size:15px;
  }
  .isc-summary-row:last-child{
    border-bottom:0;
    font-weight:800;
    font-size:1.2rem;
    color:var(--isc-orange);
    padding-top:12px;
  }
  .isc-hint{font-size:13px;color:var(--isc-muted);margin-top:8px;line-height:1.45;}
  .isc-badge{
    display:inline-flex;
    align-items:center;
    gap:6px;
    background:#ecfdf5;
    color:#047857;
    font-size:12px;
    font-weight:700;
    padding:6px 12px;
    border-radius:999px;
    margin-top:4px;
  }
  #isc-paypal-buttons{min-height:48px;margin-top:14px;width:100%;}
  .isc-form.is-hidden{display:none;}
  .isc-page.is-success .isc-hero{display:none;}
  .isc-receipt[hidden]{display:none !important;}
  .isc-receipt{
    display:flex;
    justify-content:center;
    padding:8px 0 24px;
  }
  .isc-receipt-card{
    width:100%;
    max-width:520px;
    background:#fff;
    border:1px solid var(--isc-border);
    border-radius:16px;
    padding:clamp(22px,4vw,32px);
    text-align:center;
    box-shadow:0 12px 32px rgba(11,37,69,.08);
  }
  .isc-receipt-icon{
    width:64px;height:64px;margin:0 auto 14px;
    border-radius:50%;
    display:grid;place-items:center;
    background:#ecfdf5;color:#047857;
  }
  .isc-receipt-kicker{
    margin:0 0 4px;
    font-size:12px;font-weight:800;
    letter-spacing:.08em;text-transform:uppercase;
    color:#047857;
  }
  .isc-receipt-title{
    font-family:'Oswald',sans-serif;
    font-size:clamp(1.5rem,4vw,1.9rem);
    margin:0 0 8px;
    color:var(--isc-navy);
    text-transform:uppercase;
    letter-spacing:.02em;
  }
  .isc-receipt-amount{
    margin:0 0 10px;
    font-family:'Oswald',sans-serif;
    font-size:clamp(2rem,6vw,2.6rem);
    font-weight:700;
    color:var(--isc-orange);
    line-height:1;
  }
  .isc-receipt-lead{
    margin:0 auto 18px;
    max-width:28rem;
    font-size:15px;
    line-height:1.5;
    color:var(--isc-muted);
  }
  .isc-receipt-meta{
    margin:0 0 20px;
    padding:14px 16px;
    border-radius:12px;
    background:#f8fafc;
    border:1px solid #e2e8f0;
    text-align:left;
  }
  .isc-receipt-meta div{
    display:flex;
    justify-content:space-between;
    gap:12px;
    padding:8px 0;
    border-bottom:1px solid #eef2f7;
    font-size:14px;
  }
  .isc-receipt-meta div:last-child{border-bottom:0;padding-bottom:0;}
  .isc-receipt-meta div:first-child{padding-top:0;}
  .isc-receipt-meta dt{margin:0;color:var(--isc-muted);font-weight:600;}
  .isc-receipt-meta dd{margin:0;color:var(--isc-navy);font-weight:700;text-align:right;word-break:break-all;}
  .isc-receipt-actions{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    justify-content:center;
  }
  .isc-busy{position:relative;}
  .isc-busy::after{
    content:'Processing…';
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    background:rgba(248,250,252,.72);
    border-radius:16px;
    font-weight:700;
    color:var(--isc-navy);
    z-index:5;
  }
  .isc-cta-member,.isc-cta-ghost{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:48px;
    padding:0 18px;
    border-radius:10px;
    font-weight:700;
    text-decoration:none;
    transition:background .2s ease,border-color .2s ease,color .2s ease;
  }
  .isc-cta-member{
    background:var(--isc-orange);
    color:#fff !important;
  }
  .isc-cta-member:hover,.isc-cta-member:focus-visible{background:var(--isc-orange-dark);outline:none;}
  .isc-cta-ghost{
    background:#fff;
    color:var(--isc-navy) !important;
    border:1px solid var(--isc-border);
  }
  .isc-cta-ghost:hover,.isc-cta-ghost:focus-visible{
    border-color:#fdba74;
    color:var(--isc-orange) !important;
    outline:none;
  }
  /* Mobile sticky pay bar */
  .isc-mobile-pay{
    display:none;
    position:fixed;left:0;right:0;bottom:0;z-index:40;
    padding:10px 12px calc(10px + env(safe-area-inset-bottom,0px));
    background:rgba(255,255,255,.94);
    border-top:1px solid var(--isc-border);
    box-shadow:0 -8px 24px rgba(11,37,69,.1);
    -webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
  }
  .isc-mobile-pay[hidden]{display:none!important;}
  .isc-mobile-pay-inner{
    max-width:1100px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:12px;
  }
  .isc-mobile-pay-label{display:block;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--isc-muted);}
  .isc-mobile-pay-total{font-size:1.25rem;font-weight:800;color:var(--isc-orange);letter-spacing:-.02em;}
  .isc-mobile-pay-cta{
    flex:0 0 auto;display:inline-flex;align-items:center;justify-content:center;
    min-height:48px;padding:0 16px;border-radius:12px;font-weight:800;font-size:.9rem;
    background:linear-gradient(180deg,#ff7a3d 0%,#ea580c 100%);color:#fff!important;text-decoration:none;
    box-shadow:0 8px 18px rgba(234,88,12,.28);
  }
  .isc-mobile-pay-cta:focus-visible{outline:3px solid rgba(234,88,12,.35);outline-offset:2px;}
  .isc-page.has-mobile-pay{padding-bottom:calc(88px + env(safe-area-inset-bottom,0px));}

  @media(max-width:899px){
    .isc-mobile-pay:not([hidden]){display:block;}
  }
  @media(max-width:767px){
    .isc-page{padding:12px 10px 48px;}
    .isc-page.has-mobile-pay{padding-bottom:calc(96px + env(safe-area-inset-bottom,0px));}
    .isc-seg button{flex:1 1 calc(50% - 10px);text-align:center;}
    .isc-progress-label{font-size:12px;}
    .isc-receipt-actions{flex-direction:column;}
    .isc-cta-member,.isc-cta-ghost{width:100%;}
  }
  @media(max-width:390px){
    .isc-seg button{flex:1 1 100%;}
    .isc-mobile-pay-cta{padding:0 12px;font-size:.82rem;}
  }
  @media(prefers-reduced-motion:reduce){
    .isc-seg button,.isc-field input,.isc-field select,.isc-back,.isc-cta-member,.isc-cta-ghost,.isc-mobile-pay-cta{transition:none;}
    .isc-mobile-pay{-webkit-backdrop-filter:none;backdrop-filter:none;background:#fff;}
  }
</style>
