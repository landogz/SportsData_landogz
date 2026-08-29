<style>
  .amm-trigger{
    appearance:none;display:inline-flex;align-items:center;gap:.5rem;
    min-height:44px;margin:0;padding:0 14px;border-radius:10px;
    border:1px solid #dee2e6;background:#f8f9fa;color:#212529;
    font-size:.875rem;font-weight:600;cursor:pointer;width:100%;max-width:420px;
    transition:border-color .15s ease, box-shadow .15s ease, background .15s ease;
  }
  .amm-trigger:hover,.amm-trigger:focus-visible{
    border-color:#0d6efd;background:#fff;outline:none;
    box-shadow:0 0 0 3px rgba(13,110,253,.15);
  }
  .amm-trigger-label{
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#6c757d;font-weight:500;
  }
  .amm-kbd{
    font-size:.7rem;font-weight:700;padding:.15rem .4rem;border-radius:6px;
    border:1px solid #ced4da;background:#fff;color:#6c757d;line-height:1.2;
  }
  .amm-backdrop{
    position:fixed;inset:0;z-index:1045;background:rgba(15,23,42,.35);
  }
  .amm-panel{
    position:fixed;z-index:1050;left:50%;top:72px;transform:translateX(-50%);
    width:min(920px,calc(100vw - 24px));max-height:min(78vh,720px);
    background:#fff;border:1px solid #e2e8f0;border-radius:14px;
    box-shadow:0 20px 50px rgba(15,23,42,.22);overflow:hidden;
    display:flex;flex-direction:column;
  }
  .amm-panel-inner{display:flex;flex-direction:column;min-height:0;max-height:inherit;}
  .amm-search-wrap{
    display:flex;align-items:center;gap:.5rem;padding:12px 14px;
    border-bottom:1px solid #e9ecef;background:#f8fafc;
  }
  .amm-search-ico{color:#64748b;font-size:1.1rem;flex:0 0 auto;}
  .amm-search{
    flex:1 1 auto;min-width:0;min-height:44px;border:0;background:transparent;
    font-size:1rem;font-weight:600;color:#0f172a;outline:none;
  }
  .amm-close{
    appearance:none;width:44px;height:44px;border:0;border-radius:10px;
    background:transparent;color:#64748b;cursor:pointer;flex:0 0 auto;
  }
  .amm-close:hover,.amm-close:focus-visible{background:#e2e8f0;color:#0f172a;outline:none;}
  .amm-hint{margin:0;padding:6px 16px 0;font-size:.72rem;color:#94a3b8;font-weight:600;}
  .amm-body{overflow:auto;-webkit-overflow-scrolling:touch;padding:10px 14px 16px;min-height:0;}
  .amm-group{margin-bottom:14px;}
  .amm-group.is-hidden{display:none;}
  .amm-group-title{
    display:flex;align-items:center;gap:.4rem;margin:0 0 8px;
    font-size:.7rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#64748b;
  }
  .amm-grid{
    display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:8px;
  }
  .amm-item{
    display:flex;align-items:center;gap:.55rem;min-height:44px;padding:8px 12px;
    border:1px solid #e2e8f0;border-radius:10px;background:#fff;color:#0f172a;
    text-decoration:none;font-size:.86rem;font-weight:600;
    transition:border-color .12s ease, background .12s ease, box-shadow .12s ease;
  }
  .amm-item i{color:#0d6efd;font-size:1rem;flex:0 0 auto;}
  .amm-item:hover,.amm-item:focus-visible,.amm-item.is-active{
    border-color:#0d6efd;background:#f0f7ff;color:#0f172a;text-decoration:none;
    box-shadow:0 1px 4px rgba(13,110,253,.12);outline:none;
  }
  .amm-item.is-hidden{display:none;}
  .amm-item-label{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
  .amm-empty{
    text-align:center;padding:2rem 1rem;color:#64748b;font-weight:600;font-size:.95rem;
  }
  @media (max-width:767px){
    .amm-header-slot{flex:1 1 auto;max-width:none;}
    .amm-trigger{margin:0;padding:0 12px;max-width:none;width:100%;}
    .amm-trigger-label{display:inline;}
    .amm-panel{
      left:0;right:0;top:60px;transform:none;width:100%;
      max-height:calc(100vh - 60px);border-radius:14px 14px 0 0;
    }
    .amm-grid{grid-template-columns:1fr;}
  }
  @media (max-width:389px){
    .amm-trigger-label{font-size:.8rem;}
  }
</style>
