{{-- Shared navy + orange chrome for ALL TIME admin shells --}}
<style>
    .at-admin {
        --at-ink: #0b2545;
        --at-accent: #ff6b2c;
        --at-line: #e2e8f0;
        --at-muted: #64748b;
        --at-ground: #f8fafc;
    }
    .at-admin-wrap {
        background: var(--at-ground);
        margin: 0 calc(-1 * var(--bs-gutter-x, 0.75rem));
        padding: 0 0 2.5rem;
    }
    .at-admin .card {
        border: 1px solid var(--at-line);
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        background: #fff;
    }
    /* Kill nested double-card chrome */
    .at-admin .card .card {
        border: 0;
        box-shadow: none;
        border-radius: 0;
        background: transparent;
        overflow: visible;
    }
    .at-admin .card .card > .card-body {
        padding: 0;
    }
    .at-admin .card-title:empty {
        display: none !important;
    }
    .at-admin > .row > .col-lg-12 > .card > .card-body {
        padding: 1.15rem 1.25rem 1.35rem;
    }
    .at-admin .at-panel-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid var(--at-line);
    }
    .at-admin .at-panel-head .card-title,
    .at-admin .card-title {
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--at-ink);
        margin: 0;
        border-left: 4px solid var(--at-accent);
        padding-left: 0.65rem;
        line-height: 1.3;
    }
    .at-admin #pills-tab {
        background: #f1f5f9;
        border-radius: 12px;
        padding: 0.3rem;
        gap: 0.3rem;
        display: inline-flex;
        flex-wrap: wrap;
        margin-bottom: 1rem !important;
        border: 1px solid var(--at-line);
        box-shadow: none;
    }
    .at-admin #pills-tab .nav-item {
        margin: 0;
    }
    .at-admin #pills-tab .nav-link {
        border-radius: 9px;
        font-weight: 700;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        color: var(--at-muted);
        min-height: 40px;
        padding: 0.4rem 1rem;
        border: 0;
        background: transparent;
        box-shadow: none !important;
        outline: none;
    }
    .at-admin #pills-tab .nav-link:hover {
        color: var(--at-ink);
        background: rgba(255, 255, 255, 0.7);
    }
    .at-admin #pills-tab .nav-link.active,
    .at-admin #pills-tab .nav-link.active:focus,
    .at-admin #pills-tab .nav-link.active:hover {
        background: var(--at-ink) !important;
        color: #fff !important;
        box-shadow: none !important;
    }
    .at-admin #pills-tab .nav-link:focus-visible {
        outline: 2px solid var(--at-accent);
        outline-offset: 1px;
    }
    .at-admin .at-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }
    .at-admin .at-toolbar .btn {
        min-height: 44px;
    }
    .at-admin .at-btn-primary,
    .at-admin .at-btn-navy,
    .at-admin .at-btn-ghost {
        border-radius: 10px !important;
        min-height: 44px;
        padding: 0.45rem 1rem;
        font-weight: 700;
        font-size: 0.875rem;
        border: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
    }
    .at-admin .at-btn-primary,
    .at-admin .btn-success {
        background: var(--at-accent) !important;
        color: #fff !important;
        border: 0 !important;
        box-shadow: none !important;
    }
    .at-admin .at-btn-primary:hover,
    .at-admin .btn-success:hover {
        background: #e04a12 !important;
        color: #fff !important;
    }
    .at-admin .at-btn-navy,
    .at-admin .btn-primary {
        background: var(--at-ink) !important;
        color: #fff !important;
        border: 0 !important;
        box-shadow: none !important;
    }
    .at-admin .at-btn-navy:hover,
    .at-admin .btn-primary:hover {
        background: #163a66 !important;
        color: #fff !important;
        transform: none !important;
    }
    .at-admin .at-btn-ghost,
    .at-admin .btn-secondary {
        background: #f1f5f9 !important;
        color: var(--at-ink) !important;
        border: 1px solid var(--at-line) !important;
    }
    .at-admin label {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--at-muted);
        margin-bottom: 0.35rem;
    }
    .at-admin .form-control,
    .at-admin .form-select {
        border-radius: 10px;
        border: 1px solid #d0d5dd;
        background: #f8fafc;
        min-height: 44px;
        font-size: 0.9rem;
    }
    .at-admin .form-control:focus,
    .at-admin .form-select:focus {
        border-color: var(--at-accent);
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 44, 0.15);
    }
    .at-admin .modal-content {
        border: 1px solid var(--at-line);
        border-radius: 14px;
        overflow: hidden;
    }
    .at-admin .modal-header {
        background: var(--at-ink);
        color: #fff;
        border-bottom: 0;
        padding: 1rem 1.25rem;
    }
    .at-admin .modal-header .modal-title { font-weight: 700; font-size: 1.05rem; }
    .at-admin .modal-header .btn-close { filter: invert(1); }
    .at-admin .modal-body { background: #fff !important; }
    .at-admin table thead th {
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--at-muted);
    }
    .at-admin .btn.rounded-pill { border-radius: 10px !important; }
    .at-admin .btn-warning {
        background: #fff7ed !important;
        color: #c2410c !important;
        border: 1px solid #fed7aa !important;
        box-shadow: none !important;
        border-radius: 10px !important;
        min-height: 44px;
        font-weight: 700;
    }
    .at-admin .btn-warning:hover {
        background: #ffedd5 !important;
        color: #9a3412 !important;
        transform: none !important;
    }
    .at-admin .btn-outline-secondary {
        border-radius: 10px !important;
        min-height: 40px;
        font-weight: 600;
        border-color: var(--at-line);
        color: var(--at-ink);
    }
    .at-admin .btn-outline-secondary:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: var(--at-ink);
    }
    .at-admin .tab-content > .tab-pane > .section {
        margin: 0;
        padding: 0;
    }
    .at-admin .tab-content > .tab-pane > .section > .row {
        margin: 0;
    }
    .at-admin .tab-content > .tab-pane > .section > .row > [class*="col-"] {
        padding: 0;
    }
    .at-admin .at-filter-bar{
        display:flex;flex-wrap:wrap;align-items:flex-end;gap:.65rem 1rem;
        margin:0 0 1rem;padding:.85rem 1rem;border:1px solid var(--at-line);
        border-radius:12px;background:#fff;
    }
    .at-admin .at-filter-field{display:flex;flex-direction:column;gap:.3rem;min-width:min(100%,12rem);flex:1 1 12rem;}
    .at-admin .at-filter-label{
        margin:0;font-size:.68rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--at-muted);
    }
    .at-admin .at-filter-field .form-select{
        min-height:44px;border-radius:10px;border-color:var(--at-line);font-weight:600;color:var(--at-ink);
    }
    .at-admin .at-filter-field .form-select:focus{
        border-color:var(--at-accent);box-shadow:0 0 0 .2rem rgba(255,107,44,.2);
    }
    .at-admin .at-filter-meta{
        margin-left:auto;font-size:.82rem;font-weight:700;color:var(--at-muted);min-height:44px;
        display:inline-flex;align-items:center;
    }
    .at-admin .at-tally-strip{
        margin:0 0 1rem;padding:.85rem 1rem;border:1px solid var(--at-line);
        border-radius:12px;background:#fff;
    }
    .at-admin .at-tally-note{
        margin:0 0 .65rem;font-size:.82rem;font-weight:600;color:var(--at-muted);line-height:1.4;
    }
    .at-admin .at-tally-note strong{color:var(--at-ink);font-weight:800;}
    .at-admin .at-tally-kpis{
        display:flex;flex-wrap:wrap;gap:.65rem;
    }
    .at-admin .at-tally-kpi{
        flex:1 1 8rem;min-width:min(100%,8rem);min-height:44px;padding:.55rem .75rem;
        border-radius:10px;border:1px solid var(--at-line);background:#f8fafc;
        display:flex;flex-direction:column;justify-content:center;gap:.15rem;
    }
    .at-admin .at-tally-kpi-label{
        font-size:.65rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--at-muted);
    }
    .at-admin .at-tally-kpi-value{
        font-size:1.05rem;font-weight:800;font-variant-numeric:tabular-nums;color:var(--at-ink);line-height:1.2;
    }
    .at-admin .at-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch;overscroll-behavior:contain;}
    .at-admin .at-for-badge{
        display:inline-flex;align-items:center;min-height:28px;padding:.15rem .55rem;border-radius:999px;
        font-size:.72rem;font-weight:800;white-space:nowrap;background:#eef2ff;color:#3730a3;border:1px solid #c7d2fe;
    }
    .at-admin .at-for-default{
        display:inline-flex;align-items:center;min-height:28px;padding:.15rem .5rem;border-radius:999px;
        font-size:.68rem;font-weight:800;white-space:nowrap;background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;
    }
    .at-admin .at-profit{font-weight:800;font-variant-numeric:tabular-nums;color:var(--at-ink);}
    .at-admin .at-row-actions{display:flex;flex-wrap:wrap;gap:.35rem;}
    .at-admin .at-icon-btn{
        width:44px;height:44px;border-radius:10px;display:inline-grid;place-items:center;
        border:1px solid var(--at-line);background:#fff;color:var(--at-ink);text-decoration:none;
        transition:background .15s ease,border-color .15s ease,color .15s ease;
    }
    .at-admin .at-icon-btn:hover,.at-admin .at-icon-btn:focus-visible{
        outline:2px solid var(--at-accent);outline-offset:1px;
    }
    .at-admin .at-icon-btn.is-edit:hover{background:#ecfdf5;border-color:#86efac;color:#047857;}
    .at-admin .at-icon-btn.is-delete:hover{background:#fef2f2;border-color:#fecaca;color:#b91c1c;}
    .at-admin .at-empty{
        margin:0;padding:1.5rem 1rem;text-align:center;border:1px dashed var(--at-line);
        border-radius:12px;background:#fff;color:var(--at-muted);font-weight:600;
    }
    .at-admin .at-live{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0;}
    @media (prefers-reduced-motion: reduce) {
        .at-admin .at-icon-btn{transition:none;}
    }
    @media (max-width: 767px) {
        .at-admin .at-panel-head {
            flex-direction: column;
            align-items: flex-start !important;
        }
        .at-admin .at-toolbar,
        .at-admin .at-panel-head > div:last-child {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .at-admin .at-toolbar .btn,
        .at-admin .at-panel-head > div:last-child .btn {
            flex: 1 1 calc(50% - 0.5rem);
            min-width: 140px;
        }
        .at-admin .at-filter-bar{padding:.75rem;}
        .at-admin .at-filter-meta{margin-left:0;width:100%;}
        .at-admin .at-tally-strip{padding:.75rem;}
        .at-admin .at-tally-kpi{flex:1 1 calc(50% - .65rem);}
        .at-admin #pills-tab { width: 100%; }
        .at-admin #pills-tab .nav-link { flex: 1; }
    }
</style>
