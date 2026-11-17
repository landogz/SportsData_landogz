<style>
  .ia-page{
    --ia-ink:#0b2545;--ia-muted:#64748b;--ia-line:#e2e8f0;--ia-soft:#f8fafc;--ia-accent:#ff6b2c;
    min-width:0;overflow-x:hidden;
  }
  .ia-form-page{
    max-width:1180px;margin:0 auto;padding-bottom:2.5rem;min-width:0;
  }
  .ia-form-page > .ia-card{margin-top:1rem}
  .ia-field{min-width:0}
  .ia-btn{
    appearance:none;border:0;border-radius:10px;min-height:44px;padding:.55rem 1.05rem;
    font-weight:700;font-size:.88rem;cursor:pointer;white-space:nowrap;
    display:inline-flex;align-items:center;justify-content:center;gap:.4rem;
    text-decoration:none;transition:transform .15s ease, opacity .15s ease;
    -webkit-text-fill-color:currentColor;
  }
  .ia-btn:hover{transform:translateY(-1px);text-decoration:none}
  .ia-btn:disabled{opacity:.55;cursor:not-allowed;transform:none}
  .ia-btn-primary{
    background:#ff6b2c !important;color:#fff !important;-webkit-text-fill-color:#fff !important;
    box-shadow:0 6px 16px rgba(255,107,44,.28);
  }
  .ia-btn-ghost{
    background:#f1f5f9 !important;color:#0b2545 !important;-webkit-text-fill-color:#0b2545 !important;
    border:1px solid #e2e8f0;
  }
  .ia-form-columns{
    display:grid;grid-template-columns:1fr;gap:.85rem;align-items:start;
  }
  @media (min-width:992px){
    .ia-form-columns{grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:1rem}
  }
  .ia-form-col{min-width:0;display:flex;flex-direction:column;gap:.85rem}
  .ia-form-col > .ia-card{margin-bottom:0}
  .ia-card{
    background:#fff;border:1px solid var(--ia-line);border-radius:14px;
    box-shadow:0 2px 12px rgba(0,0,0,.05);padding:.95rem 1.05rem;
  }
  .ia-card-section-head{
    display:flex;align-items:center;gap:.5rem;margin:0 0 .75rem;
  }
  .ia-card-section-icon{
    width:32px;height:32px;border-radius:9px;display:grid;place-items:center;
    background:#fff7f2;color:var(--ia-accent);font-size:.95rem;flex:0 0 auto;
  }
  .ia-title{
    font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
    color:var(--ia-muted);margin:0;
  }
  .ia-form-grid{
    display:grid;grid-template-columns:1fr;gap:.7rem;
  }
  @media (min-width:640px){
    .ia-form-grid.is-2{grid-template-columns:repeat(2,minmax(0,1fr))}
    .ia-form-grid.is-3{grid-template-columns:repeat(2,minmax(0,1fr))}
  }
  @media (min-width:900px){
    .ia-form-grid.is-3{grid-template-columns:repeat(3,minmax(0,1fr))}
  }
  .ia-form-grid .ia-span-2{grid-column:1 / -1}
  .ia-form-label{
    font-size:.75rem;font-weight:700;color:var(--ia-muted);margin-bottom:.25rem;display:block;
  }
  .ia-form-label .ia-req{color:#dc2626;font-weight:800}
  .ia-field input.form-control,
  .ia-field select.form-select,
  .ia-field textarea.form-control{
    min-height:44px;border-radius:10px;border-color:var(--ia-line);
    color:var(--ia-ink);font-size:.9rem;box-shadow:none;
  }
  .ia-field select.form-select{text-align:center;text-align-last:center}
  .ia-field textarea.form-control{min-height:120px;padding-top:.7rem}
  .ia-field input.form-control:focus,
  .ia-field select.form-select:focus,
  .ia-field textarea.form-control:focus{
    border-color:var(--ia-accent);
    box-shadow:0 0 0 3px rgba(255,107,44,.18);
  }
  .ia-field .invalid-feedback{font-size:.78rem;font-weight:600}
  .ia-banner{
    border-radius:14px;padding:1rem 1.1rem;margin-bottom:1rem;
    border:1px solid #bbf7d0;background:#ecfdf5;color:#047857;
    display:flex;align-items:flex-start;justify-content:space-between;gap:.75rem;
  }
  .ia-banner-body{margin:0;font-size:.9rem;font-weight:600}
  .ia-banner-close{
    appearance:none;border:0;background:transparent;color:#047857;
    width:44px;height:44px;border-radius:10px;display:grid;place-items:center;
    cursor:pointer;flex:0 0 auto;margin:-.35rem -.35rem 0 0;
  }
  .ia-banner-close:hover{background:rgba(4,120,87,.08)}
  .ia-form-actions{
    display:flex;flex-wrap:wrap;gap:.55rem;align-items:center;justify-content:stretch;
    margin:0 0 .85rem;padding:.7rem .9rem;
    background:#fff;border:1px solid var(--ia-line);border-radius:14px;
    box-shadow:0 2px 12px rgba(0,0,0,.05);
  }
  .ia-form-actions-top{
    position:sticky;top:0;z-index:30;
    background:rgba(255,255,255,.96);
    backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
  }
  @media (min-width:768px){
    .ia-form-actions{justify-content:flex-end}
  }
  .ia-form-actions .ia-btn{flex:1 1 auto}
  @media (min-width:768px){
    .ia-form-actions .ia-btn{flex:0 0 auto;min-width:120px}
  }
  .ia-history-wrap{overflow:auto;-webkit-overflow-scrolling:touch}
  .ia-history-table{
    width:100%;margin:0;font-size:.84rem;border-collapse:collapse;
  }
  .ia-history-table th,
  .ia-history-table td{
    padding:.65rem .75rem;border-bottom:1px solid var(--ia-line);
    vertical-align:middle;white-space:nowrap;color:var(--ia-ink);
  }
  .ia-history-table thead th{
    font-size:.68rem;text-transform:uppercase;letter-spacing:.05em;
    color:var(--ia-muted);font-weight:800;background:var(--ia-soft);
    position:sticky;top:0;z-index:1;
  }
  .ia-history-table tbody tr:last-child td{border-bottom:0}
  .ia-history-table .ia-empty{
    color:var(--ia-muted);text-align:center;padding:1.5rem .75rem;white-space:normal;
  }
  /* Select2 — left-align long emails so more characters show */
  .ia-field .select2-container{width:100%!important}
  .ia-field .select2-container .select2-selection--single,
  .ia-field .select2-container .select2-selection--multiple{
    min-height:44px;border-radius:10px;border-color:var(--ia-line);
    position:relative;
  }
  .ia-field .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered{
    line-height:42px;
    padding-left:.85rem !important;
    padding-right:3.75rem !important;
    text-align:left !important;
    overflow:hidden !important;
    text-overflow:ellipsis !important;
    white-space:nowrap !important;
    display:block !important;
    max-width:100%;
  }
  .ia-field .select2-container--bootstrap-5 .select2-selection--single .select2-selection__placeholder{
    text-align:center;
  }
  .ia-field .select2-container--bootstrap-5 .select2-selection--single .select2-selection__clear{
    float:none !important;position:absolute !important;
    right:2.15rem !important;top:50% !important;transform:translateY(-50%);
    margin:0 !important;height:auto !important;z-index:2;
  }
  .ia-field .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow{
    height:42px;width:1.75rem;
  }
  .ia-field .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered{
    display:flex;flex-wrap:wrap;justify-content:flex-start;gap:.25rem;padding:.35rem .5rem;
  }
  .select2-container--bootstrap-5 .select2-dropdown .select2-results__option{
    text-align:left;word-break:break-all;white-space:normal;
  }
  .ia-field .select2-container--bootstrap-5.select2-container--focus .select2-selection,
  .ia-field .select2-container--bootstrap-5.select2-container--open .select2-selection{
    border-color:var(--ia-accent);
    box-shadow:0 0 0 3px rgba(255,107,44,.18);
  }
  @media (max-width:767px){
    .ia-card{padding:.9rem}
    .ia-form-columns{gap:.75rem}
  }
</style>
