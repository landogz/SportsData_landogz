{{-- Shared Member Center styles --}}
<style>
  .mc-page{
    --mc-ink:#0b2545;--mc-muted:#64748b;--mc-line:#e2e8f0;--mc-soft:#f8fafc;
    --mc-accent:#ff6b2c;--mc-ok:#059669;--mc-sky:#0369a1;
  }
  .mc-wrap{padding-bottom:2.5rem}
  .mc-wrap > .mc-card + .mc-card{margin-top:1rem}
  .mc-hero{
    background:linear-gradient(135deg,#0b2545 0%,#163a66 55%,#1e3a5f 100%);
    color:#fff;border-radius:0 0 20px 20px;padding:1.35rem 0 1.5rem;margin:0 0 1.25rem;
    border-left:4px solid var(--mc-accent);position:relative;overflow:hidden;
  }
  .mc-hero::after{
    content:"";position:absolute;right:-40px;top:-40px;width:180px;height:180px;border-radius:50%;
    background:rgba(255,107,44,.18);pointer-events:none;
  }
  .mc-hero h1{font-size:clamp(1.35rem,2.5vw,1.85rem);font-weight:800;margin:.35rem 0 0;letter-spacing:-.02em}
  .mc-hero p{margin:.4rem 0 0;opacity:.88;font-size:.95rem;max-width:42rem}
  .mc-crumb{display:flex;flex-wrap:wrap;gap:.35rem;list-style:none;padding:0;margin:0;font-size:.8rem}
  .mc-crumb a{color:rgba(255,255,255,.75);text-decoration:none}
  .mc-crumb a:hover{color:#fff}
  .mc-crumb .active{color:#fff;font-weight:700}
  .mc-grid{display:grid;gap:1rem}
  .mc-grid-3{grid-template-columns:repeat(3,minmax(0,1fr))}
  .mc-grid-2{grid-template-columns:repeat(2,minmax(0,1fr))}
  .mc-stat,.mc-card,.mc-plan,.mc-pack{
    background:#fff;border:1px solid var(--mc-line);border-radius:16px;
    box-shadow:0 2px 14px rgba(11,37,69,.05);
  }
  .mc-stat{
    padding:1rem 1.1rem;display:flex;align-items:center;gap:.85rem;min-width:0;
    transition:transform .2s ease, box-shadow .2s ease;
  }
  .mc-stat:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(11,37,69,.08)}
  .mc-stat-icon{
    width:48px;height:48px;border-radius:14px;display:grid;place-items:center;flex:0 0 auto;font-size:1.2rem;
  }
  .mc-stat-icon.is-orange{background:#fff7f2;color:var(--mc-accent)}
  .mc-stat-icon.is-green{background:#ecfdf5;color:var(--mc-ok)}
  .mc-stat-icon.is-blue{background:#e0f2fe;color:var(--mc-sky)}
  .mc-stat-icon.is-navy{background:#eef2ff;color:#3730a3}
  .mc-stat-label{font-size:.68rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--mc-muted);margin:0}
  .mc-stat-value{font-size:1.35rem;font-weight:800;color:var(--mc-ink);margin:.15rem 0 0;line-height:1.15}
  .mc-card{padding:1.15rem 1.25rem}
  .mc-card-title{
    font-size:.72rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--mc-muted);margin:0 0 .85rem
  }
  .mc-btn{
    appearance:none;border:0;border-radius:10px;min-height:44px;padding:.55rem 1.05rem;
    font-weight:700;font-size:.88rem;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:.4rem;
    transition:transform .15s ease, opacity .15s ease;text-decoration:none;white-space:nowrap;
  }
  .mc-btn:hover{transform:translateY(-1px);text-decoration:none}
  .mc-btn:disabled{opacity:.55;cursor:not-allowed;transform:none}
  .mc-btn-primary{background:#ff6b2c!important;color:#fff!important;-webkit-text-fill-color:#fff!important;box-shadow:0 6px 16px rgba(255,107,44,.28)}
  .mc-btn-dark{background:#0b2545!important;color:#fff!important;-webkit-text-fill-color:#fff!important}
  .mc-btn-ghost{background:#f1f5f9!important;color:#0b2545!important;-webkit-text-fill-color:#0b2545!important;border:1px solid #e2e8f0}
  .mc-btn-block{width:100%}
  .mc-plan,.mc-pack{
    padding:1.25rem;display:flex;flex-direction:column;gap:.65rem;position:relative;min-width:0;
    transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease;
  }
  .mc-plan:hover,.mc-pack:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(11,37,69,.1)}
  .mc-plan.is-featured{border-color:#ff6b2c;box-shadow:0 10px 28px rgba(255,107,44,.15)}
  .mc-badge{
    display:inline-flex;align-items:center;gap:.3rem;border-radius:999px;padding:.28rem .7rem;
    font-size:.7rem;font-weight:800;letter-spacing:.03em;text-transform:uppercase;
  }
  .mc-badge.is-active{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
  .mc-badge.is-expired{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
  .mc-badge.is-none{background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0}
  .mc-badge.is-hot{background:#fff7f2;color:#c2410c;border:1px solid #fed7aa}
  .mc-plan-price{font-size:1.85rem;font-weight:800;color:var(--mc-ink);margin:0;letter-spacing:-.03em}
  .mc-plan-price span{font-size:.85rem;font-weight:600;color:var(--mc-muted)}
  .mc-plan ul{list-style:none;padding:0;margin:.25rem 0 0;display:grid;gap:.4rem}
  .mc-plan li{font-size:.88rem;color:#334155;display:flex;gap:.45rem;align-items:flex-start}
  .mc-plan li i{color:var(--mc-ok);margin-top:.15rem}
  .mc-links{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.75rem}
  .mc-link{
    display:flex;align-items:center;gap:.65rem;padding:.85rem 1rem;border-radius:14px;
    border:1px solid var(--mc-line);background:var(--mc-soft);color:var(--mc-ink);text-decoration:none;font-weight:700;
    min-height:56px;transition:background .15s ease, border-color .15s ease, transform .15s ease;
  }
  .mc-link:hover{background:#fff;border-color:#ff6b2c;color:var(--mc-ink);transform:translateY(-1px);text-decoration:none}
  .mc-link i{font-size:1.15rem;color:var(--mc-accent)}
  .mc-product-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.75rem}
  .mc-product{
    border:1px solid var(--mc-line);border-radius:14px;padding:1rem;background:var(--mc-soft);
    display:flex;flex-direction:column;gap:.75rem;min-width:0;
  }
  .mc-product.is-open{border-color:#a7f3d0;background:#f8fffb}
  .mc-product.is-locked{border-color:#fecaca;background:#fffafa}
  .mc-product-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.5rem}
  .mc-product-head h3{margin:0;font-size:1rem;font-weight:800;color:var(--mc-ink)}
  .mc-promo-hint{font-size:.85rem;color:var(--mc-muted)}
  .mc-promo-hint a{color:var(--mc-accent);font-weight:700}
  .mc-field{display:flex;flex-direction:column;gap:.3rem;min-width:0}
  .mc-field label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--mc-muted)}
  .mc-field input,.mc-field select{
    min-height:44px;border:1px solid #d0d5dd;border-radius:10px;padding:.5rem .75rem;
    font-weight:600;color:var(--mc-ink);background:var(--mc-soft);width:100%;
  }
  .mc-field input:focus{outline:none;border-color:var(--mc-accent);background:#fff;box-shadow:0 0 0 3px rgba(255,107,44,.15)}
  .mc-empty{
    text-align:center;padding:2.25rem 1rem;color:var(--mc-muted);
  }
  .mc-empty i{font-size:2rem;color:#cbd5e1;display:block;margin-bottom:.5rem}
  .mc-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch}
  .mc-table{width:100%;border-collapse:collapse;font-size:.9rem}
  .mc-table th{
    text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.04em;color:var(--mc-muted);
    padding:.65rem .5rem;border-bottom:1px solid var(--mc-line);white-space:nowrap;
  }
  .mc-table td{padding:.75rem .5rem;border-bottom:1px solid #f1f5f9;vertical-align:middle;color:var(--mc-ink)}
  .mc-member-card{
    background:linear-gradient(145deg,#0b2545,#1d4ed8 70%,#ff6b2c);
    color:#fff;border-radius:20px;padding:1.5rem;min-height:220px;position:relative;overflow:hidden;
    box-shadow:0 16px 40px rgba(11,37,69,.25);
  }
  .mc-member-card::before{
    content:"";position:absolute;inset:auto -30px -40px auto;width:160px;height:160px;border-radius:50%;
    background:rgba(255,255,255,.12);
  }
  .mc-avatar{
    width:72px;height:72px;border-radius:18px;object-fit:cover;background:rgba(255,255,255,.2);
    display:grid;place-items:center;font-weight:800;font-size:1.2rem;
  }
  .mc-profile-layout{display:grid;grid-template-columns:220px 1fr;gap:1.25rem;align-items:start}
  .mc-profile-side{text-align:center}
  .mc-profile-pic{
    width:120px;height:120px;border-radius:28px;object-fit:cover;border:3px solid #fff;
    box-shadow:0 8px 24px rgba(11,37,69,.12);margin:0 auto .75rem;display:block;background:#e2e8f0;
  }
  .mc-check{
    display:flex;align-items:flex-start;gap:.75rem;min-height:44px;cursor:pointer;margin:0;
  }
  .mc-check input{
    width:20px;height:20px;margin:.15rem 0 0;flex:0 0 auto;accent-color:#ff6b2c;
  }
  .mc-check span{display:flex;flex-direction:column;gap:.2rem;min-width:0}
  .mc-check strong{font-size:.95rem;color:var(--mc-ink);font-weight:800}
  .mc-check small{font-size:.8rem;color:var(--mc-muted);line-height:1.4}
  @media (max-width:991px){
    .mc-grid-3{grid-template-columns:1fr}
    .mc-links{grid-template-columns:1fr 1fr}
    .mc-product-grid{grid-template-columns:1fr}
    .mc-profile-layout{grid-template-columns:1fr}
  }
  @media (max-width:767px){
    .mc-grid-2{grid-template-columns:1fr}
    .mc-links{grid-template-columns:1fr}
    .mc-btn{width:100%}
    .mc-plan-price{font-size:1.55rem}
  }
</style>
