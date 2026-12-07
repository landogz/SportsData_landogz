<style>
  .isco-page{
    --isco-ink:#0b2545;
    --isco-muted:#64748b;
    --isco-line:#e2e8f0;
    --isco-accent:#ea580c;
    --isco-bg:#f8fafc;
    --isco-profit:#047857;
  }
  .isco-metrics{
    display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem;
    margin:0 0 1rem;
  }
  @media(min-width:640px){
    .isco-metrics{grid-template-columns:repeat(4,minmax(0,1fr));}
  }
  .isco-metric{
    background:#fff;border:1px solid var(--isco-line);border-radius:12px;
    box-shadow:0 4px 14px rgba(11,37,69,.04);padding:.85rem 1rem;min-width:0;
  }
  .isco-metric-label{
    display:block;margin:0;font-size:.68rem;font-weight:800;letter-spacing:.06em;
    text-transform:uppercase;color:var(--isco-muted);
  }
  .isco-metric-value{
    display:block;margin:.2rem 0 0;font-size:1.35rem;font-weight:800;
    color:var(--isco-ink);font-variant-numeric:tabular-nums;line-height:1.1;
  }
  .isco-metric.is-warn .isco-metric-value{color:#c2410c}
  .isco-metric.is-ok .isco-metric-value{color:var(--isco-profit)}
  .isco-metric.is-pool .isco-metric-value{color:#4338ca}

  .isco-toolbar{
    display:flex;flex-wrap:wrap;gap:.75rem 1rem;
    align-items:flex-start;justify-content:space-between;
    margin-bottom:1rem;
  }
  .isco-help{
    margin:0;max-width:40rem;font-size:.9rem;line-height:1.45;color:var(--isco-muted);
  }
  .isco-filters{
    display:flex;flex-wrap:wrap;gap:.4rem;align-items:center;
  }
  .isco-chip{
    appearance:none;border:1px solid var(--isco-line);background:#fff;color:var(--isco-ink);
    min-height:44px;padding:.35rem .85rem;border-radius:999px;
    font-size:.8rem;font-weight:700;cursor:pointer;
    display:inline-flex;align-items:center;gap:.35rem;white-space:nowrap;
    transition:background .15s ease,border-color .15s ease,color .15s ease;
  }
  .isco-chip:hover,.isco-chip:focus-visible{
    border-color:#fdba74;color:var(--isco-accent);outline:2px solid #fdba74;outline-offset:2px;
  }
  .isco-chip.is-active{
    background:var(--isco-ink);border-color:var(--isco-ink);color:#fff;
  }
  .isco-chip-count{
    display:inline-flex;align-items:center;justify-content:center;
    min-width:1.35rem;height:1.35rem;padding:0 .35rem;border-radius:999px;
    font-size:.7rem;font-weight:800;
    background:#f1f5f9;color:var(--isco-muted);
  }
  .isco-chip.is-active .isco-chip-count{background:rgba(255,255,255,.2);color:#fff}
  .isco-card{
    background:#fff;border:1px solid var(--isco-line);border-radius:14px;
    box-shadow:0 8px 24px rgba(11,37,69,.05);overflow:hidden;
  }
  .isco-card .card-body{padding:1rem 1rem 1.15rem}
  .isco-table-wrap{
    overflow:auto;-webkit-overflow-scrolling:touch;overscroll-behavior:contain;
  }
  #iscCheckoutOrdersTable{width:100%!important;font-size:13px}
  #iscCheckoutOrdersTable th,#iscCheckoutOrdersTable td{
    vertical-align:middle;padding:.6rem .65rem;white-space:nowrap;
  }
  #iscCheckoutOrdersTable thead th{
    font-size:11px;text-transform:uppercase;letter-spacing:.04em;
    color:var(--isco-muted);font-weight:700;border-bottom:1px solid var(--isco-line);
    background:var(--isco-bg);
  }
  #iscCheckoutOrdersTable th.isco-col-actions,
  #iscCheckoutOrdersTable td.isco-col-actions{
    position:sticky;right:0;z-index:2;background:#fff;
    box-shadow:-6px 0 10px -8px rgba(11,37,69,.25);
  }
  #iscCheckoutOrdersTable thead th.isco-col-actions{z-index:3;background:var(--isco-bg)}
  .isco-badge{
    display:inline-flex;align-items:center;min-height:28px;padding:.15rem .55rem;
    border-radius:999px;font-size:.72rem;font-weight:800;white-space:nowrap;
  }
  .isco-badge.is-needs_review{background:#fff7ed;color:#c2410c}
  .isco-badge.is-donation{background:#eef2ff;color:#4338ca}
  .isco-badge.is-activated{background:#ecfdf5;color:#047857}
  .isco-badge.is-paid{background:#e0f2fe;color:#0369a1}
  .isco-badge.is-created{background:#f1f5f9;color:#64748b}
  .isco-badge.is-failed{background:#fef2f2;color:#dc2626}
  .isco-badge.is-refunded{background:#faf5ff;color:#7e22ce}
  .isco-amount{font-weight:800;color:var(--isco-ink);font-variant-numeric:tabular-nums}
  .isco-muted{color:var(--isco-muted);font-size:.78rem}
  .isco-cell-stack{display:flex;flex-direction:column;gap:.1rem;min-width:0;max-width:11rem}
  .isco-cell-stack .isco-primary{
    font-weight:700;color:var(--isco-ink);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
  }
  .isco-cell-stack .isco-secondary{color:var(--isco-muted);font-size:.72rem;white-space:nowrap}
  .isco-email{
    display:inline-block;max-width:11rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
    vertical-align:bottom;color:var(--isco-muted);font-size:.78rem;
  }
  .isco-actions{display:flex;gap:.35rem;flex-wrap:nowrap;justify-content:flex-end}
  .isco-icon-btn{
    appearance:none;border:1px solid var(--isco-line);background:#fff;color:var(--isco-ink);
    width:44px;height:44px;border-radius:10px;display:inline-grid;place-items:center;
    cursor:pointer;padding:0;text-decoration:none;
    transition:background .15s ease,border-color .15s ease,color .15s ease;
  }
  .isco-icon-btn:hover,.isco-icon-btn:focus-visible{
    background:#fff7ed;border-color:var(--isco-accent);color:var(--isco-accent);
    outline:2px solid #fdba74;outline-offset:2px;
  }
  .isco-icon-btn.is-link:hover,.isco-icon-btn.is-link:focus-visible{
    background:#ecfdf5;border-color:#047857;color:#047857;outline-color:#86efac;
  }
  .isco-ctx{
    display:none;position:fixed;z-index:9999;min-width:200px;padding:6px 0;
    background:#fff;border:1px solid var(--isco-line);border-radius:12px;
    box-shadow:0 12px 32px rgba(11,37,69,.14);
  }
  .isco-ctx.is-open{display:block}
  .isco-ctx button{
    display:block;width:100%;text-align:left;border:0;background:transparent;
    padding:10px 16px;min-height:44px;font-weight:600;color:var(--isco-ink);cursor:pointer;
  }
  .isco-ctx button:hover,.isco-ctx button:focus-visible{
    background:#fff7ed;color:var(--isco-accent);outline:none;
  }
  .isco-live{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0}

  .isco-detail{
    text-align:left;font-size:.9rem;color:var(--isco-ink);
  }
  .isco-detail-head{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.5rem;
    margin:0 0 .85rem;padding-bottom:.75rem;border-bottom:1px solid var(--isco-line);
  }
  .isco-detail-amount{
    font-size:1.45rem;font-weight:800;font-variant-numeric:tabular-nums;letter-spacing:-.02em;
  }
  .isco-detail-grid{
    display:grid;grid-template-columns:1fr;gap:.55rem .85rem;margin:0;
  }
  @media(min-width:480px){
    .isco-detail-grid{grid-template-columns:minmax(0,7.5rem) minmax(0,1fr);}
  }
  .isco-detail-grid dt{
    margin:0;font-size:.68rem;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--isco-muted);
  }
  .isco-detail-grid dd{
    margin:0;font-weight:600;overflow-wrap:anywhere;word-break:break-word;
  }
  .isco-detail-actions{
    display:flex;flex-wrap:wrap;gap:.4rem;margin-top:1rem;padding-top:.85rem;border-top:1px solid var(--isco-line);
  }
  .isco-detail-actions button{
    appearance:none;border:1px solid var(--isco-line);background:#fff;color:var(--isco-ink);
    min-height:44px;padding:.35rem .85rem;border-radius:10px;font-size:.8rem;font-weight:700;cursor:pointer;
  }
  .isco-detail-actions button:hover,.isco-detail-actions button:focus-visible{
    border-color:var(--isco-accent);color:var(--isco-accent);outline:2px solid #fdba74;outline-offset:2px;
  }

  @media(max-width:767px){
    .isco-toolbar{flex-direction:column}
    .isco-filters{width:100%}
    .isco-chip{flex:1 1 auto;justify-content:center}
  }
  @media(prefers-reduced-motion:reduce){
    .isco-chip,.isco-icon-btn{transition:none}
  }
</style>
