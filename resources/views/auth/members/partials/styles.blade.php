{{-- Shared Member Center styles — SportsData navy / orange --}}
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  .mc-page,.mc-hero{
    --mc-ink:#0b2545;
    --mc-muted:#64748b;
    --mc-line:#e2e8f0;
    --mc-soft:#f8fafc;
    --mc-accent:#ea580c;
    --mc-accent-hot:#ff6b2c;
    --mc-ok:#059669;
    --mc-sky:#0369a1;
    --mc-radius:18px;
    --mc-shadow:0 4px 20px rgba(11,37,69,.06);
    --mc-shadow-lg:0 16px 40px rgba(11,37,69,.1);
  }
  .mc-page{
    font-family:"Source Sans 3",system-ui,-apple-system,Segoe UI,Roboto,sans-serif;
    color:var(--mc-ink);
  }
  main.main:has(.mc-hero){
    background:
      radial-gradient(1200px 420px at 10% -10%, rgba(234,88,12,.07), transparent 55%),
      radial-gradient(900px 380px at 100% 0%, rgba(11,37,69,.06), transparent 50%),
      #f1f5f9;
    padding-top:0;
  }
  .mc-wrap{padding-bottom:clamp(2rem,4vw,3rem);padding-top:.25rem}
  .mc-wrap > .mc-card + .mc-card,
  .mc-wrap > .mc-section + .mc-section{margin-top:1.15rem}
  .mc-section{margin-bottom:1.15rem}
  .mc-section-head{
    display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;
    gap:.65rem 1rem;margin:0 0 .85rem;
  }
  .mc-section-title{
    margin:0;font-size:clamp(1.05rem,2vw,1.2rem);font-weight:800;color:var(--mc-ink);
    letter-spacing:-.02em;
  }
  .mc-section-sub{margin:.2rem 0 0;font-size:.9rem;color:var(--mc-muted);max-width:40rem}

  /* Hero */
  .mc-hero{
    background:
      linear-gradient(125deg,rgba(234,88,12,.22) 0%,transparent 42%),
      linear-gradient(160deg,#071a33 0%,#0b2545 48%,#163a66 100%);
    color:#fff;border-radius:0 0 24px 24px;padding:1.15rem 0 1.35rem;margin:0 0 1rem;
    border-bottom:1px solid rgba(255,255,255,.06);
    position:relative;overflow:hidden;
  }
  .mc-hero::before{
    content:"";position:absolute;inset:0;
    background:radial-gradient(500px 220px at 92% 10%, rgba(255,107,44,.28), transparent 60%);
    pointer-events:none;
  }
  .mc-hero::after{
    content:"";position:absolute;left:-60px;bottom:-80px;width:220px;height:220px;border-radius:50%;
    background:rgba(255,255,255,.04);pointer-events:none;
  }
  .mc-hero .container-fluid{position:relative;z-index:1}
  .mc-hero h1{
    font-family:Oswald,Impact,sans-serif;
    font-size:clamp(1.55rem,3.2vw,2.1rem);font-weight:700;margin:.4rem 0 0;
    letter-spacing:.02em;text-transform:uppercase;line-height:1.15;
  }
  .mc-hero p{margin:.45rem 0 0;opacity:.9;font-size:.95rem;max-width:40rem;line-height:1.5}
  .mc-crumb{display:flex;flex-wrap:wrap;gap:.35rem;list-style:none;padding:0;margin:0;font-size:.78rem}
  .mc-crumb a{color:rgba(255,255,255,.72);text-decoration:none}
  .mc-crumb a:hover,.mc-crumb a:focus-visible{color:#fff;outline:none}
  .mc-crumb .active{color:#fff;font-weight:700}

  /* In-page section nav */
  .mc-subnav{
    display:flex;flex-wrap:nowrap;gap:.45rem;overflow-x:auto;-webkit-overflow-scrolling:touch;
    padding:.15rem 0 .2rem;margin:1rem 0 0;scrollbar-width:none;
  }
  .mc-subnav::-webkit-scrollbar{display:none}
  .mc-subnav a{
    flex:0 0 auto;display:inline-flex;align-items:center;gap:.4rem;
    min-height:40px;padding:.4rem .9rem;border-radius:999px;
    border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.08);
    color:rgba(255,255,255,.88)!important;text-decoration:none;font-size:.8rem;font-weight:700;
    white-space:nowrap;transition:background .15s ease,border-color .15s ease,color .15s ease;
  }
  .mc-subnav a:hover,.mc-subnav a:focus-visible{
    background:rgba(255,255,255,.16);border-color:rgba(255,255,255,.35);color:#fff!important;outline:none;
  }
  .mc-subnav a.is-active{
    background:var(--mc-accent-hot);border-color:transparent;color:#fff!important;
    box-shadow:0 6px 16px rgba(234,88,12,.35);
  }
  .mc-subnav a i{font-size:.95rem;opacity:.9}

  /* Surfaces */
  .mc-grid{display:grid;gap:1rem}
  .mc-grid-3{grid-template-columns:repeat(3,minmax(0,1fr))}
  .mc-grid-2{grid-template-columns:repeat(2,minmax(0,1fr))}
  .mc-stat,.mc-card,.mc-plan,.mc-pack{
    background:#fff;border:1px solid var(--mc-line);border-radius:var(--mc-radius);
    box-shadow:var(--mc-shadow);
  }
  .mc-stat{
    padding:1.1rem 1.15rem;display:flex;align-items:center;gap:.9rem;min-width:0;
    transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease;
  }
  .mc-stat:hover{
    transform:translateY(-2px);box-shadow:var(--mc-shadow-lg);border-color:#fdba74;
  }
  .mc-stat-icon{
    width:48px;height:48px;border-radius:14px;display:grid;place-items:center;flex:0 0 auto;font-size:1.2rem;
  }
  .mc-stat-icon.is-orange{background:#fff7ed;color:var(--mc-accent)}
  .mc-stat-icon.is-green{background:#ecfdf5;color:var(--mc-ok)}
  .mc-stat-icon.is-blue{background:#e0f2fe;color:var(--mc-sky)}
  .mc-stat-icon.is-navy{background:#eef2ff;color:#3730a3}
  .mc-stat-label{font-size:.68rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--mc-muted);margin:0}
  .mc-stat-value{font-size:1.35rem;font-weight:800;color:var(--mc-ink);margin:.15rem 0 0;line-height:1.15;letter-spacing:-.02em}
  .mc-card{padding:clamp(1.1rem,2.5vw,1.35rem)}
  .mc-card.is-narrow{max-width:34rem;margin-left:auto;margin-right:auto;width:100%}
  .mc-card-title{
    font-size:.72rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;color:var(--mc-muted);margin:0 0 .9rem
  }

  /* Buttons */
  .mc-btn{
    appearance:none;border:0;border-radius:12px;min-height:44px;padding:.55rem 1.1rem;
    font-weight:700;font-size:.88rem;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:.4rem;
    transition:transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease, opacity .15s ease;
    text-decoration:none;white-space:nowrap;
  }
  .mc-btn:hover{transform:translateY(-1px);text-decoration:none}
  .mc-btn:focus-visible{outline:3px solid rgba(234,88,12,.35);outline-offset:2px}
  .mc-btn:disabled{opacity:.55;cursor:not-allowed;transform:none;box-shadow:none}
  .mc-btn-primary{
    background:linear-gradient(180deg,#ff7a3d 0%,#ea580c 100%)!important;
    color:#fff!important;-webkit-text-fill-color:#fff!important;
    box-shadow:0 8px 18px rgba(234,88,12,.28);
  }
  .mc-btn-primary:hover{box-shadow:0 10px 22px rgba(234,88,12,.36)}
  .mc-btn-dark{background:var(--mc-ink)!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
  .mc-btn-ghost{
    background:#fff!important;color:var(--mc-ink)!important;-webkit-text-fill-color:var(--mc-ink)!important;
    border:1px solid var(--mc-line);
  }
  .mc-btn-ghost:hover{border-color:#fdba74;color:var(--mc-accent)!important;-webkit-text-fill-color:var(--mc-accent)!important}
  .mc-btn-block{width:100%}

  /* Plans / packs */
  .mc-plan,.mc-pack{
    padding:1.3rem 1.25rem;display:flex;flex-direction:column;gap:.7rem;position:relative;min-width:0;
    transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease;
  }
  .mc-plan:hover,.mc-pack:hover{transform:translateY(-3px);box-shadow:var(--mc-shadow-lg)}
  .mc-plan.is-featured{
    border-color:#fb923c;
    box-shadow:0 12px 32px rgba(234,88,12,.16);
    background:linear-gradient(180deg,#fff 0%,#fffaf5 100%);
  }
  .mc-plan.is-selected{outline:3px solid #2563eb;outline-offset:3px;}
  .mc-badge{
    display:inline-flex;align-items:center;gap:.3rem;border-radius:999px;padding:.3rem .75rem;
    font-size:.68rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase;width:fit-content;
  }
  .mc-badge.is-active{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
  .mc-badge.is-expired{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
  .mc-badge.is-none{background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0}
  .mc-badge.is-hot{background:#fff7ed;color:#c2410c;border:1px solid #fed7aa}
  .mc-plan-price{font-size:clamp(1.55rem,3vw,1.9rem);font-weight:800;color:var(--mc-ink);margin:0;letter-spacing:-.03em}
  .mc-plan-price span{font-size:.85rem;font-weight:600;color:var(--mc-muted)}
  .mc-plan ul{list-style:none;padding:0;margin:.15rem 0 0;display:grid;gap:.45rem}
  .mc-plan li{font-size:.88rem;color:#334155;display:flex;gap:.45rem;align-items:flex-start;line-height:1.4}
  .mc-plan li i{color:var(--mc-ok);margin-top:.15rem;flex:0 0 auto}

  /* Links / products */
  .mc-links{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.75rem}
  .mc-link{
    display:flex;align-items:center;gap:.7rem;padding:.9rem 1rem;border-radius:14px;
    border:1px solid var(--mc-line);background:#fff;color:var(--mc-ink);text-decoration:none;font-weight:700;
    min-height:56px;box-shadow:0 1px 0 rgba(11,37,69,.03);
    transition:background .15s ease, border-color .15s ease, transform .15s ease, box-shadow .15s ease;
  }
  .mc-link:hover,.mc-link:focus-visible{
    background:#fff7ed;border-color:#fdba74;color:var(--mc-ink);transform:translateY(-1px);
    box-shadow:0 8px 20px rgba(234,88,12,.1);text-decoration:none;outline:none;
  }
  .mc-link i{font-size:1.15rem;color:var(--mc-accent)}
  .mc-product-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.85rem}
  .mc-product{
    border:1px solid var(--mc-line);border-radius:16px;padding:1.05rem;background:#fff;
    display:flex;flex-direction:column;gap:.75rem;min-width:0;
    box-shadow:0 1px 0 rgba(11,37,69,.03);
    transition:border-color .15s ease, box-shadow .15s ease;
  }
  .mc-product:hover{box-shadow:var(--mc-shadow)}
  .mc-product.is-open{border-color:#86efac;background:linear-gradient(180deg,#fff 0%,#f0fdf4 100%)}
  .mc-product.is-locked{border-color:#fecaca;background:linear-gradient(180deg,#fff 0%,#fff5f5 100%)}
  .mc-product-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.5rem}
  .mc-product-head h3{margin:0;font-size:1rem;font-weight:800;color:var(--mc-ink)}
  .mc-promo-hint{font-size:.85rem;color:var(--mc-muted);line-height:1.45}
  .mc-promo-hint a{color:var(--mc-accent);font-weight:700}

  /* Forms */
  .mc-field{display:flex;flex-direction:column;gap:.35rem;min-width:0}
  .mc-field label{font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;color:var(--mc-muted)}
  .mc-field input,.mc-field select{
    min-height:44px;border:1px solid #cbd5e1;border-radius:12px;padding:.5rem .8rem;
    font-weight:600;color:var(--mc-ink);background:#fff;width:100%;
    transition:border-color .15s ease, box-shadow .15s ease;
  }
  .mc-field input:focus,.mc-field select:focus{
    outline:none;border-color:var(--mc-accent);box-shadow:0 0 0 3px rgba(234,88,12,.18);
  }
  .mc-field .is-invalid{border-color:#dc2626!important;box-shadow:0 0 0 3px rgba(220,38,38,.12)}
  .mc-field-error{margin:0;font-size:.8rem;font-weight:600;color:#b91c1c}
  .mc-field-hint{margin:0;font-size:.8rem;color:var(--mc-muted);line-height:1.4}
  .mc-alert-error{
    border:1px solid #fecaca;background:#fef2f2;border-radius:14px;padding:.85rem 1rem;
  }
  .mc-alert-error-title{margin:0 0 .35rem;font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#b91c1c}
  .mc-alert-error ul{margin:0;padding-left:1.1rem;color:#b91c1c;font-size:.9rem;font-weight:600}
  .mc-pw{position:relative}
  .mc-pw input{padding-right:3rem}
  .mc-pw-toggle{
    position:absolute;right:.2rem;top:50%;transform:translateY(-50%);
    min-width:44px;min-height:44px;border:0;background:transparent;color:var(--mc-muted);
    border-radius:10px;cursor:pointer;display:grid;place-items:center;padding:0;
    transition:color .15s ease;
  }
  .mc-pw-toggle:hover,.mc-pw-toggle:focus-visible{color:var(--mc-accent);outline:none}
  .mc-empty{text-align:center;padding:2.5rem 1rem;color:var(--mc-muted)}
  .mc-empty i{font-size:2.1rem;color:#cbd5e1;display:block;margin-bottom:.55rem}

  /* Tables */
  .mc-table-wrap{
    overflow:auto;-webkit-overflow-scrolling:touch;border:1px solid var(--mc-line);
    border-radius:14px;background:#fff;
  }
  .mc-table{width:100%;border-collapse:collapse;font-size:.9rem}
  .mc-table th{
    text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--mc-muted);
    padding:.75rem .85rem;border-bottom:1px solid var(--mc-line);white-space:nowrap;background:var(--mc-soft);
  }
  .mc-table td{padding:.85rem;border-bottom:1px solid #f1f5f9;vertical-align:middle;color:var(--mc-ink)}
  .mc-table tr:last-child td{border-bottom:0}
  .mc-table tbody tr:hover td{background:#fffaf5}

  /* Membership card / profile */
  .mc-member-card{
    background:linear-gradient(145deg,#071a33 0%,#0b2545 45%,#1d4ed8 78%,#ea580c 120%);
    color:#fff;border-radius:22px;padding:1.55rem;min-height:230px;position:relative;overflow:hidden;
    box-shadow:0 18px 44px rgba(11,37,69,.28);
  }
  .mc-member-card::before{
    content:"";position:absolute;inset:auto -30px -40px auto;width:170px;height:170px;border-radius:50%;
    background:rgba(255,255,255,.12);
  }
  .mc-avatar{
    width:72px;height:72px;border-radius:18px;object-fit:cover;background:rgba(255,255,255,.2);
    display:grid;place-items:center;font-weight:800;font-size:1.2rem;
  }
  .mc-profile-layout{display:grid;grid-template-columns:220px 1fr;gap:1.35rem;align-items:start}
  .mc-profile-side{text-align:center}
  .mc-profile-pic{
    width:120px;height:120px;border-radius:28px;object-fit:cover;border:3px solid #fff;
    box-shadow:0 10px 28px rgba(11,37,69,.14);margin:0 auto .75rem;display:block;background:#e2e8f0;
  }
  .mc-check{display:flex;align-items:flex-start;gap:.75rem;min-height:44px;cursor:pointer;margin:0}
  .mc-check input{width:20px;height:20px;margin:.15rem 0 0;flex:0 0 auto;accent-color:var(--mc-accent)}
  .mc-check span{display:flex;flex-direction:column;gap:.2rem;min-width:0}
  .mc-check strong{font-size:.95rem;color:var(--mc-ink);font-weight:800}
  .mc-check small{font-size:.8rem;color:var(--mc-muted);line-height:1.4}

  @media (max-width:991px){
    .mc-grid-3{grid-template-columns:1fr 1fr}
    .mc-links{grid-template-columns:1fr 1fr}
    .mc-product-grid{grid-template-columns:1fr}
    .mc-profile-layout{grid-template-columns:1fr}
  }
  @media (max-width:767px){
    .mc-hero{border-radius:0 0 18px 18px;margin-bottom:.85rem}
    .mc-grid-3,.mc-grid-2{grid-template-columns:1fr}
    .mc-links{grid-template-columns:1fr}
    .mc-btn{width:100%}
    .mc-subnav{margin-top:.85rem;gap:.35rem}
    .mc-subnav a{min-height:44px;padding:.45rem .95rem}
  }
  @media (prefers-reduced-motion:reduce){
    .mc-stat,.mc-plan,.mc-pack,.mc-btn,.mc-link,.mc-product{transition:none}
    .mc-stat:hover,.mc-plan:hover,.mc-pack:hover,.mc-btn:hover,.mc-link:hover{transform:none}
  }

  /* Token colours. These three are the same values the picks wallet uses
     (public/js/modules/picks/storefront-cart.js and the picks styles) - the
     colour IS the rule in Marc's matrix, so the two screens must not drift. */
  .mc-token{align-items:flex-start;flex-direction:column;gap:.55rem}
  .mc-token-top{display:flex;align-items:center;gap:.5rem;width:100%}
  .token-coin{flex:0 0 auto;display:block}
  .mc-token-name{font-size:.68rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;margin:0}
  .mc-token-count{font-size:1.5rem;font-weight:800;line-height:1;margin:0 0 0 auto;color:#0b2545}
  .mc-token-rule{font-size:.74rem;line-height:1.35;color:var(--mc-muted);margin:0}
  .mc-token-rule b{color:#334155;font-weight:700}
  .mc-token--green .mc-token-name{color:#1f9d63}
  .mc-token--yellow .mc-token-name{color:#a37400}
  .mc-token--blue .mc-token-name{color:#2f6fd0}
  .mc-token-total{display:flex;align-items:baseline;gap:.5rem;margin:0 0 .85rem}
  .mc-token-total strong{font-size:1.15rem;color:#0b2545}
  .mc-token-total span{font-size:.78rem;color:var(--mc-muted)}

  /* Card dialog.
     Its own fields rather than .swal2-input: those carry their own width
     plus side margins, so two of them in a row overflowed the dialog and
     clipped the CVC. */
  .tokpay{text-align:left;margin:.25rem 0 0}
  .tokpay-sum{
    display:flex;align-items:center;justify-content:space-between;gap:.75rem;
    padding:.7rem .85rem;border:1px solid var(--mc-line);border-radius:12px;
    background:var(--mc-soft);margin-bottom:1rem
  }
  .tokpay-sum-what{font-size:.82rem;color:var(--mc-muted);line-height:1.3}
  .tokpay-sum-what b{display:block;color:var(--mc-ink);font-size:.95rem;font-weight:800}
  .tokpay-sum-price{font-size:1.35rem;font-weight:800;color:var(--mc-ink);white-space:nowrap}
  .tokpay-field{margin-bottom:.75rem}
  .tokpay-row{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
  .tokpay-label{
    display:block;font-size:.68rem;font-weight:800;letter-spacing:.07em;
    text-transform:uppercase;color:var(--mc-muted);margin:0 0 .3rem
  }
  .tokpay-input{
    width:100%;box-sizing:border-box;margin:0;
    padding:.7rem .8rem;font-size:1rem;color:var(--mc-ink);
    border:1px solid var(--mc-line);border-radius:12px;background:#fff;
    transition:border-color .15s ease, box-shadow .15s ease;
    font-variant-numeric:tabular-nums
  }
  .tokpay-input::placeholder{color:#cbd5e1}
  .tokpay-input:focus{
    outline:none;border-color:var(--mc-accent);
    box-shadow:0 0 0 3px rgba(234,88,12,.14)
  }
  .tokpay-input.is-bad{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.12)}
  .tokpay-card{position:relative}
  .tokpay-brand{
    position:absolute;right:.7rem;top:50%;transform:translateY(-50%);
    font-size:.68rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    color:var(--mc-muted)
  }
  .tokpay-foot{
    display:flex;align-items:flex-start;gap:.45rem;margin:.9rem 0 0;
    font-size:.76rem;line-height:1.4;color:var(--mc-muted)
  }
  .tokpay-foot svg{flex:0 0 auto;margin-top:.1rem}
  .tokpay-sandbox{
    display:flex;align-items:center;gap:.4rem;margin:.75rem 0 0;padding:.55rem .7rem;
    border:1px dashed #f59e0b;border-radius:10px;background:#fffbeb;
    font-size:.76rem;font-weight:700;color:#92400e
  }
  /* SweetAlert's own chrome, brought into line with the member centre. */
  .swal2-popup.tokpay-pop{border-radius:var(--mc-radius);padding:1.6rem 1.5rem 1.35rem}
  .swal2-popup.tokpay-pop .swal2-title{
    font-size:1.25rem;font-weight:800;color:var(--mc-ink);padding:0;margin:0 0 .25rem
  }
  .swal2-popup.tokpay-pop .swal2-actions{margin:1.15rem 0 0;gap:.6rem;width:100%}
  .swal2-popup.tokpay-pop .swal2-confirm{
    flex:1;background:linear-gradient(180deg,#ff7a3d 0%,#ea580c 100%)!important;
    box-shadow:0 8px 18px rgba(234,88,12,.28);border:0;border-radius:12px;
    padding:.75rem 1rem;font-weight:800;font-size:.95rem
  }
  .swal2-popup.tokpay-pop .swal2-cancel{
    background:#fff!important;color:var(--mc-ink)!important;
    border:1px solid var(--mc-line)!important;border-radius:12px;
    padding:.75rem 1.1rem;font-weight:700;font-size:.95rem;box-shadow:none
  }
  .swal2-popup.tokpay-pop .swal2-validation-message{
    border-radius:10px;background:#fef2f2;color:#b91c1c;font-size:.82rem;margin:.9rem 0 0
  }

/* PayPal sits under the card form as a second way to pay, not a competing one. */
.tokpay-or {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin: 0.9rem 0 0.7rem;
    color: #94a3b8;
    font-size: 0.74rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
.tokpay-or::before,
.tokpay-or::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}
.tokpay-paypal { min-height: 38px; }
</style>
