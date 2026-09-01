@extends('auth.layouts')

@section('content')

{{--
  2 Mins admin — replaces /nflsettings, /nflsousettings, /cfbsettings,
  /cbbsettings, /sousettings and /nba2mins-admin with one panel across all four
  sports.

  The grid paints from a bundle rendered inline, then every action is Axios; the
  page never reloads.

  Chrome follows the Admin Home / 2mins-from-4D language: shared page header,
  14px cards, navy ink on a soft slate ground, orange accent. Icons are Bootstrap
  Icons because that is the only icon font the admin layout loads.
--}}

<style>
  .tma-page{
    --tma-ink:#0f172a;--tma-muted:#64748b;--tma-line:#e2e8f0;--tma-soft:#f1f5f9;
    --tma-primary:#2563eb;--tma-primary-hover:#1d4ed8;
    --tma-ok:#059669;--tma-ok-soft:#ecfdf5;--tma-danger:#dc2626;--tma-danger-soft:#fef2f2;
    --tma-warn:#d97706;--tma-sticky-top:93px;
  }
  /* Light page header override (this page only). */
  #main .admin-page-header.is-light{
    background:#fff !important;color:var(--tma-ink) !important;
    border-left:0 !important;border-bottom:1px solid var(--tma-line) !important;
    border-radius:0 !important;box-shadow:0 1px 2px rgba(15,23,42,.04) !important;
    margin-bottom:1rem !important;padding:1.1rem 0 !important;
  }
  #main .admin-page-header.is-light h1{color:var(--tma-ink) !important;font-weight:800 !important}
  #main .admin-page-header.is-light .breadcrumb-item a{color:var(--tma-muted) !important}
  #main .admin-page-header.is-light .breadcrumb-item a:hover{color:var(--tma-primary) !important}
  #main .admin-page-header.is-light .breadcrumb-item.active{color:var(--tma-ink) !important}
  #main .admin-page-header.is-light .breadcrumb-item + .breadcrumb-item::before{color:#cbd5e1 !important}
  #main .admin-page-header.is-light .admin-page-header-sub{color:var(--tma-muted) !important;opacity:1 !important}

  .tma-wrap{padding-bottom:2.5rem;background:#f8fafc;margin:-1rem -0.75rem 0;padding:0 .75rem 2.5rem}
  @media (min-width:768px){.tma-wrap{margin:-1rem -1.5rem 0;padding:0 1.5rem 2.5rem}}

  /* Command panel — board controls + header + ledger in one surface. */
  .tma-command-card{border:1px solid var(--tma-line);border-radius:16px;background:#fff;
    box-shadow:0 1px 3px rgba(15,23,42,.06);overflow:hidden}
  .tma-command-top{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem 1rem;
    padding:1rem 1.15rem .85rem;border-bottom:1px solid var(--tma-line);
  }
  .tma-command-title{display:flex;align-items:center;gap:.5rem;margin:0}
  .tma-command-title h2{margin:0;font-size:1rem;font-weight:800;color:var(--tma-ink);letter-spacing:-.01em}
  .tma-tip{
    appearance:none;border:0;background:transparent;color:var(--tma-muted);width:44px;height:44px;
    border-radius:10px;display:grid;place-items:center;cursor:pointer;font-size:.95rem;
  }
  .tma-tip:hover{background:var(--tma-soft);color:var(--tma-primary)}
  .tma-command-actions{display:flex;flex-wrap:wrap;align-items:center;gap:.4rem}
  .tma-command-filters{padding:.85rem 1.15rem 0}
  .tma-filter-row{display:grid;grid-template-columns:1fr;gap:.85rem}
  @media (min-width:768px){.tma-filter-row{grid-template-columns:2fr 1fr 1fr}}
  .tma-command-stats{padding:.75rem 1.15rem 1rem}
  .tma-command-ledger{min-width:0}

  /* Compact command panel — same layout, less vertical space. */
  .tma-command-card .tma-command-top{padding:.55rem .85rem .5rem;gap:.5rem .75rem}
  .tma-command-card .tma-command-title h2{font-size:.92rem}
  .tma-command-card .tma-tip{width:36px;height:36px;font-size:.85rem}
  .tma-command-card .tma-command-actions .btn{min-height:34px;padding:.25rem .55rem;font-size:.78rem}
  .tma-command-card .tma-command-filters{padding:.45rem .85rem 0}
  .tma-command-card .tma-filter-row{gap:.45rem}
  @media (min-width:768px){.tma-command-card .tma-filter-row{grid-template-columns:1.35fr .75fr .75fr;gap:.55rem}}
  .tma-command-card .tma-field-label{margin-bottom:.2rem;font-size:.66rem}
  .tma-command-card .tma-segs{padding:.15rem;border-radius:10px}
  .tma-command-card .tma-seg{min-height:34px;padding:.28rem .5rem;font-size:.78rem;font-weight:500}
  .tma-command-card .tma-seg:not(.is-active){color:#64748b}
  .tma-command-card .tma-seg.is-active{
    background:#eff6ff;color:#1d4ed8;font-weight:700;
    border:1px solid #2563eb;
    box-shadow:0 1px 2px rgba(37,99,235,.12),0 0 0 1px rgba(37,99,235,.08);
  }
  .tma-command-card .tma-seg.is-active:hover{background:#eff6ff;color:#1d4ed8}
  .tma-command-card .tma-command-stats{padding:0}
  .tma-command-meta{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;
    gap:.5rem .75rem;padding:.45rem .85rem .5rem;border-top:1px solid var(--tma-line);
  }
  .tma-command-meta .tma-stats{flex:1 1 auto;min-width:0;align-items:center}
  .tma-header-inline{
    display:flex;flex-wrap:wrap;align-items:center;gap:.4rem .5rem;flex:0 1 auto;
    border-left:1px solid var(--tma-line);padding-left:.65rem;margin-left:.15rem;
  }
  .tma-header-inline > .tma-field-label{margin:0;white-space:nowrap;font-size:.66rem;line-height:1}
  .tma-command-meta #tmaHeaderRow{align-items:center;gap:.35rem;flex-wrap:nowrap}
  .tma-command-meta .tma-headfield{flex:0 0 auto;width:9.5rem;max-width:10rem;margin:0}
  .tma-command-meta .tma-headfield .form-control{
    min-height:36px;height:36px;padding:.25rem .55rem;font-size:.82rem;
  }
  .tma-command-meta #tmaHeaderRow .btn{min-height:36px;height:36px;flex-shrink:0;padding:.25rem .65rem}
  .tma-command-meta .tma-metric-pill{min-height:36px;padding:.3rem .65rem}
  .tma-command-split{display:block;border-top:0}
  .tma-command-card .tma-wl-head{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;
    gap:.45rem .65rem;padding:.45rem .85rem;border-bottom:1px solid var(--tma-line);
  }
  .tma-wl-toolbar{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;
    gap:.35rem .5rem;margin-left:auto;
  }
  .tma-wl-toolbar .tma-wl-day{margin:0;text-align:right;font-size:.66rem;white-space:nowrap}
  .tma-wl-toolbar .tma-wl-actions{display:flex;flex-wrap:wrap;gap:.3rem}
  .tma-command-card .tma-wl-title{font-size:.66rem;gap:.35rem}
  .tma-command-card .tma-wl-title i{font-size:.85rem}
  .tma-command-card .tma-wl-tabs{
    padding:.2rem;background:#f1f5f9;border:1px solid var(--tma-line);border-radius:10px;
  }
  .tma-command-card .tma-wl-tab.is-active{
    background:#fff;color:#0f172a;font-weight:600;
    border:1px solid var(--tma-line);
    box-shadow:0 1px 2px rgba(15,23,42,.08),0 1px 3px rgba(15,23,42,.06);
  }
  .tma-command-card .tma-wl-body{
    display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem;
    padding:.55rem .85rem .6rem;align-items:stretch;
  }
  @media (min-width:768px){
    .tma-command-card .tma-wl-body{grid-template-columns:repeat(4,minmax(0,1fr));gap:1rem}
  }
  .tma-command-card .tma-wl-chip{
    display:flex;flex-direction:column;justify-content:center;height:100%;min-width:0;
    padding:.5rem .65rem;border-radius:10px;background:#fff;
    border:1px solid var(--tma-line);overflow:hidden;
  }
  .tma-command-card .tma-wl-chip-label{
    font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#64748b;
  }
  .tma-command-card .tma-wl-chip-value{
    font-size:1.25rem;font-weight:800;margin-top:.15rem;color:#0f172a;
    font-variant-numeric:tabular-nums;
  }
  .tma-command-card .tma-wl-record b{
    font-size:1.25rem;font-weight:800;font-variant-numeric:tabular-nums;color:#0f172a;
  }
  .tma-command-card .tma-wl-record.tma-wl-chip-value{
    display:flex;align-items:baseline;gap:.35rem;margin-top:.15rem;line-height:1;
  }
  .tma-command-card .tma-wl-record .tma-wl-dash{font-size:.95rem}
  .tma-command-card .tma-stats{gap:.35rem}
  .tma-command-card .tma-wl-caption{
    margin-top:.15rem;font-size:11px;font-weight:600;letter-spacing:.05em;
    text-transform:uppercase;color:#64748b;
  }
  .tma-command-card .tma-wl-bar{height:5px;margin-top:.35rem}
  .tma-command-card .tma-wl-tab{min-height:30px;padding:.2rem .6rem;font-size:.7rem;font-weight:500}
  .tma-command-card .tma-wl-tab:not(.is-active){color:#475569;font-weight:500}
  .tma-command-card .tma-wl-day{color:#475569;font-weight:500}
  .tma-command-card .tma-wl-actions .btn-primary{min-width:88px}
  .tma-page .btn-ghost{
    border:1px solid var(--tma-line);background:#fff;color:#64748b;
    min-width:36px;min-height:36px;padding:.375rem;border-radius:8px;
  }
  .tma-page .btn-ghost:hover{background:#f1f5f9;color:#475569;border-color:#cbd5e1}
  .tma-command-card .tma-wl-day{font-size:.66rem;line-height:1.35}
  .tma-command-card .tma-wl-day-hint{font-size:.62rem;margin-top:.1rem}
  .tma-command-card .tma-wl-actions .btn{min-height:32px;padding:.2rem .45rem;font-size:.76rem}
  .tma-command-card .tma-wl-actions .btn i{font-size:.85rem}
  .tma-command-card .tma-wl-note{padding:.35rem .85rem;font-size:.62rem;line-height:1.35}
  @media (max-width:991px){
    .tma-command-card .tma-tip,
    .tma-command-card .tma-seg,
    .tma-command-card .tma-command-actions .btn,
    .tma-command-card .tma-command-meta .tma-headfield .form-control,
    .tma-command-card #tmaHeaderRow .btn,
    .tma-command-card .tma-wl-tab,
    .tma-command-card .tma-wl-actions .btn{min-height:44px}
    .tma-command-card .tma-wl-tab{padding:.3rem .75rem}
  }

  /* Pick a board stays reachable while editing rows further down. */
  .tma-board-sticky-sentinel{height:1px;margin:0;pointer-events:none}
  .tma-board-sticky{
    position:sticky;top:var(--tma-sticky-top);z-index:35;
    padding-top:.35rem;padding-bottom:.65rem;
    background:rgba(248,250,252,.96);
    -webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);
  }
  .tma-section.tma-board-sticky{margin-bottom:.85rem}
  .tma-board-sticky.is-pinned{
    border-bottom:1px solid var(--tma-line);
    box-shadow:0 10px 24px rgba(11,37,69,.08);
  }
  .tma-board-sticky.is-pinned .tma-command-card{
    box-shadow:0 10px 24px rgba(15,23,42,.08);
  }
  @media (max-width:767px){
    .tma-command-meta{align-items:stretch}
    .tma-header-inline{border-left:0;padding-left:0;margin-left:0;width:100%}
    .tma-command-meta #tmaHeaderRow{flex-wrap:wrap}
    .tma-command-meta .tma-headfield{width:100%;max-width:12rem}
    .tma-wl-toolbar{width:100%;justify-content:flex-start}
    .tma-board-sticky.is-pinned .tma-command-meta,
    .tma-board-sticky.is-pinned .tma-wl-note{display:none}
    .tma-board-sticky.is-pinned .tma-command-split .tma-wl-body{padding-bottom:.4rem}
  }

  /* Cards (grid + review). */
  .tma-card{
    background:#fff;border:1px solid var(--tma-line);border-radius:16px;
    box-shadow:0 1px 3px rgba(15,23,42,.06);min-width:0;
  }
  .tma-card-head{
    display:flex;flex-wrap:wrap;gap:.6rem 1rem;align-items:center;justify-content:space-between;
    padding:1rem 1.15rem;border-bottom:1px solid var(--tma-line);
  }
  .tma-card-head h3{margin:0;font-size:.95rem;font-weight:800;color:var(--tma-ink)}
  .tma-card-body{padding:1rem 1.15rem}
  .tma-grid-toolbar{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;
    padding:1rem 1.15rem;border-bottom:1px solid var(--tma-line);
  }
  .tma-grid-toolbar-actions{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;gap:.5rem;margin-left:auto;
  }
  .tma-grid-filter-host .dataTables_filter{margin:0!important;text-align:right}
  .tma-grid-filter-host .dataTables_filter label{
    margin:0;display:flex;align-items:center;gap:.4rem;font-size:.78rem;font-weight:600;color:var(--tma-muted);
  }
  .tma-grid-filter-host .dataTables_filter input{margin:0!important;min-width:180px;min-height:38px}
  #tmaGridTable_wrapper .dataTables_filter{display:none}
  #tmaGridTable_wrapper .dataTables_info{padding:.65rem 1.15rem .25rem;font-size:.78rem}
  .tma-grid-toolbar h3{margin:0;font-size:.95rem;font-weight:800;color:var(--tma-ink)}
  .tma-grid-toolbar-note{font-size:.78rem;color:var(--tma-muted);margin:.15rem 0 0}
  .tma-section{margin-bottom:1.25rem}
  .tma-section-label{display:none}

  .tma-muted{color:var(--tma-muted);font-size:.8rem}
  .tma-sr{
    position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;
    clip:rect(0,0,0,0);white-space:nowrap;border:0;
  }

  /* Buttons. Bootstrap classes come from the JS, so they are restyled in place
     rather than renamed. */
  .tma-page .btn{
    border-radius:10px;font-weight:600;font-size:.82rem;min-height:40px;
    display:inline-flex;align-items:center;justify-content:center;gap:.35rem;
    transition:background .15s ease,border-color .15s ease,color .15s ease,box-shadow .15s ease;
  }
  .tma-page .btn-primary{background:var(--tma-primary);border-color:var(--tma-primary);color:#fff}
  .tma-page .btn-primary:hover{background:var(--tma-primary-hover);border-color:var(--tma-primary-hover);color:#fff}
  .tma-page .btn-success{background:var(--tma-ok);border-color:var(--tma-ok)}
  .tma-page .btn-success:hover{background:#047857;border-color:#047857}
  .tma-page .btn-warning{background:var(--tma-warn);border-color:var(--tma-warn);color:#fff}
  .tma-page .btn-warning:hover{background:#b45309;border-color:#b45309;color:#fff}
  .tma-page .btn-outline-secondary{border-color:var(--tma-line);background:#fff;color:var(--tma-ink)}
  .tma-page .btn-outline-secondary:hover{border-color:#cbd5e1;background:var(--tma-soft);color:var(--tma-ink)}
  .tma-page .btn-outline-danger{border-color:#fecaca;background:#fff;color:var(--tma-danger)}
  .tma-page .btn-outline-danger:hover{background:var(--tma-danger);border-color:var(--tma-danger);color:#fff}

  /* Inputs */
  .tma-page .form-control,.tma-page .form-select{
    border-radius:8px;border-color:var(--tma-line);font-size:.84rem;color:var(--tma-ink);
    padding:.375rem .75rem;min-height:38px;
  }
  .tma-page .form-control:focus,.tma-page .form-select:focus{
    border-color:var(--tma-primary);box-shadow:0 0 0 3px rgba(37,99,235,.15);
  }
  .tma-page .form-control::placeholder{color:#94a3b8}
  .tma-field-label{
    display:block;margin:0 0 .35rem;font-size:.72rem;font-weight:600;color:var(--tma-muted);
  }

  /* Floating tab segmented controls (shadcn-style). */
  .tma-segs{
    display:flex;flex-wrap:wrap;gap:.2rem;padding:.2rem;background:#f1f5f9;
    border:1px solid var(--tma-line);border-radius:10px;
  }
  .tma-seg{
    flex:1 1 auto;border:1px solid transparent;background:transparent;color:#64748b;
    border-radius:8px;padding:.45rem .75rem;font-size:.82rem;font-weight:500;
    min-height:44px;min-width:44px;cursor:pointer;
    transition:background .15s ease,color .15s ease,box-shadow .15s ease,border-color .15s ease;
  }
  .tma-seg:hover:not(.is-active){color:#334155;background:rgba(255,255,255,.45)}
  .tma-seg.is-active{
    background:#eff6ff;color:#1d4ed8;font-weight:700;
    box-shadow:0 1px 2px rgba(37,99,235,.12),0 0 0 1px rgba(37,99,235,.08);
    border:1px solid #2563eb;
  }
  .tma-seg.is-active:hover{color:#1d4ed8;background:#eff6ff}
  .tma-seg:focus-visible{outline:2px solid var(--tma-primary);outline-offset:2px}

  /* Section metrics ribbon. */
  .tma-stats{display:flex;flex-wrap:wrap;align-items:center;gap:.4rem}
  .tma-metric-pill{
    display:inline-flex;align-items:center;gap:.4rem;padding:.35rem .65rem;
    border-radius:999px;border:1px solid var(--tma-line);background:#fff;
    font-size:.74rem;color:#475569;white-space:nowrap;
  }
  .tma-metric-pill.is-empty{opacity:.55}
  .tma-metric-dot{width:7px;height:7px;border-radius:999px;flex:0 0 7px;background:#94a3b8}
  .tma-metric-pill.is-good{background:#ecfdf5;border-color:#bbf7d0}
  .tma-metric-pill.is-good .tma-metric-dot{background:#059669}
  .tma-metric-pill.is-bad{background:#fff1f2;border-color:#fecdd3}
  .tma-metric-pill.is-bad .tma-metric-dot{background:#e11d48}
  .tma-metric-pill.is-ugly{background:#fff7ed;border-color:#fed7aa}
  .tma-metric-pill.is-ugly .tma-metric-dot{background:#ea580c}
  .tma-metric-pill.is-misc{background:#f8fafc;border-color:#e2e8f0}
  .tma-metric-pill.is-misc .tma-metric-dot{background:#64748b}
  .tma-metric-label{font-weight:600;color:#334155}
  .tma-metric-value{font-weight:800;color:var(--tma-ink);font-size:.82rem}

  /* Analyze totals and inline counters stay as pills. */
  .tma-chips{display:flex;flex-wrap:wrap;gap:.4rem}
  .tma-chip{
    display:inline-flex;gap:.35rem;align-items:center;background:var(--tma-soft);
    border:1px solid var(--tma-line);border-radius:999px;padding:.3rem .7rem;
    font-size:.78rem;color:#475569;white-space:nowrap;
  }
  .tma-chip strong{color:var(--tma-ink)}
  .tma-chip.is-empty{opacity:.55}

  /* Board header editor. The sentinel row carries the public board's date label,
     which is the only header field any board still prints. */
  #tmaHeaderRow{display:flex;flex-wrap:wrap;gap:.5rem;align-items:flex-end}
  .tma-headfield{display:flex;flex-direction:column;gap:.25rem;margin:0;min-width:0;flex:1 1 180px}
  .tma-headfield > span{font-size:.72rem;color:var(--tma-muted);font-weight:600}
  #tmaHeaderRow > .tma-muted{flex:1 1 100%}

  /* Win-loss scorecard — embedded in command panel. */
  .tma-wl{
    background:#fff;border:0;border-radius:0;box-shadow:none;overflow:hidden;
  }
  .tma-wl-head{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;
    gap:.75rem;padding:.95rem 1.15rem;border-bottom:1px solid var(--tma-line);
    background:var(--tma-soft);
  }
  .tma-wl-title{
    display:inline-flex;align-items:center;gap:.5rem;margin:0;
    font-size:.72rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;
    color:var(--tma-muted);
  }
  .tma-wl-title i{color:var(--tma-primary);font-size:1rem}
  /* Day pills, same segmented control as the board switchers above. */
  .tma-wl-tabs{
    display:inline-flex;flex-wrap:wrap;gap:.2rem;padding:.2rem;
    background:#f1f5f9;border:1px solid var(--tma-line);border-radius:10px;max-width:100%;
  }
  .tma-wl-tab{
    border:1px solid transparent;border-radius:8px;background:transparent;color:#475569;
    padding:.28rem .65rem;font-size:.78rem;font-weight:500;min-height:36px;cursor:pointer;
    transition:background .15s ease,color .15s ease,box-shadow .15s ease,border-color .15s ease;
  }
  .tma-wl-tab:hover:not(.is-active){color:#334155}
  .tma-wl-tab.is-active{
    background:#fff;color:#0f172a;font-weight:600;
    box-shadow:0 1px 2px rgba(15,23,42,.08),0 1px 3px rgba(15,23,42,.06);
    border:1px solid var(--tma-line);
  }

  .tma-wl-body{
    display:flex;flex-wrap:wrap;align-items:center;gap:1.1rem 1.6rem;padding:1.15rem;
  }
  .tma-wl-score{flex:1 1 250px;min-width:0}
  .tma-wl-record{display:flex;align-items:baseline;gap:.45rem;line-height:1}
  .tma-wl-record b{font-size:2.4rem;font-weight:800;letter-spacing:-.02em}
  .tma-wl-record b.is-w{color:var(--tma-ok)}
  .tma-wl-record b.is-l{color:#b3352f}
  .tma-wl-record .tma-wl-dash{color:#cbd5e1;font-size:1.6rem;font-weight:700}
  .tma-wl-caption{
    margin:.35rem 0 0;font-size:.7rem;font-weight:700;letter-spacing:.05em;
    text-transform:uppercase;color:var(--tma-muted);
  }
  /* Proportional split of the decided games, so a bad stretch is visible
     without reading the numbers. */
  .tma-wl-bar{
    display:flex;height:10px;margin-top:.7rem;border-radius:999px;overflow:hidden;
    background:#eef2f6;
  }
  .tma-wl-bar i{display:block;height:100%}
  .tma-wl-bar i.is-w{background:var(--tma-ok)}
  .tma-wl-bar i.is-l{background:#b3352f}
  /* No decided games yet: mute the zeros so the card does not read as a result. */
  .tma-wl.is-quiet .tma-wl-record b{color:#b6c2d1}
  .tma-wl.is-quiet .tma-wl-bar{display:none}

  .tma-wl-chips{display:flex;flex-wrap:wrap;gap:.5rem}
  .tma-wl-chip{
    border:1px solid var(--tma-line);border-radius:13px;padding:.55rem .85rem;
    background:var(--tma-soft);min-width:104px;
  }
  .tma-wl-chip-label{
    display:block;font-size:.62rem;font-weight:800;letter-spacing:.06em;
    text-transform:uppercase;color:var(--tma-muted);
  }
  .tma-wl-chip-value{
    display:block;margin-top:.15rem;font-size:1.05rem;font-weight:800;color:var(--tma-ink);
  }
  .tma-wl-chip.is-up{background:#ecfdf5;border-color:#a7f3d0}
  .tma-wl-chip.is-up .tma-wl-chip-value{color:var(--tma-ok)}
  .tma-wl-chip.is-down{background:#fef2f2;border-color:#fecaca}
  .tma-wl-chip.is-down .tma-wl-chip-value{color:var(--tma-danger)}

  .tma-wl-edit{
    display:flex;flex-direction:column;align-items:flex-end;gap:.45rem;margin-left:auto;
  }
  .tma-wl-day{
    margin:0;font-size:.72rem;font-weight:500;color:#475569;text-align:right;
  }
  .tma-wl-day b{color:var(--tma-ink)}
  /* No ledger row for the selected day yet, so Edit W-L will create one. */
  .tma-wl-day.is-empty b{color:var(--tma-warn)}
  .tma-wl-day-hint{display:inline-block;margin-top:.15rem;font-weight:600;color:var(--tma-muted)}
  .tma-wl-actions{display:flex;flex-wrap:wrap;gap:.4rem}
  .tma-wl-note{
    display:block;padding:.7rem 1.15rem;border-top:1px solid var(--tma-line);
    background:var(--tma-soft);color:var(--tma-muted);
    font-size:.7rem;line-height:1.45;overflow-wrap:anywhere;
  }

  .tma-wl-modal{display:grid;gap:.6rem;text-align:left}
  .tma-wl-modal-hint{
    margin:0;padding:.55rem .7rem;border-radius:9px;
    background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;
    font-size:.78rem;line-height:1.45;
  }
  .tma-wl-modal label{font-size:.7rem;font-weight:800;text-transform:uppercase;
    letter-spacing:.04em;color:#64748b;margin-bottom:.15rem}
  .tma-wl-modal input{
    width:100%;padding:.5rem .65rem;border:1px solid #dbe2ea;border-radius:9px;
    font-size:.9rem;min-height:42px;
  }

  /* Grid — same table language as the Inmate Accounts directory: 13px body,
     11px uppercase head, sticky actions rail, left status accent, icon buttons. */
  .tma-grid-scroll{overflow:auto;-webkit-overflow-scrolling:touch;position:relative}
  #tmaGridTable,#tmaIssuesTable{width:100%!important;font-size:13px;margin-bottom:0}
  #tmaGridTable thead th,#tmaIssuesTable thead th{
    background:#f8fafc;border-bottom-width:1px;border-bottom-color:var(--tma-line);
    font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;
    color:#64748b;white-space:nowrap;padding:.55rem .65rem;
  }
  #tmaGridTable th.tma-col-num,#tmaGridTable td.tma-col-num{text-align:right;font-variant-numeric:tabular-nums}
  .tma-cell.tma-col-num .tma-cell-display{text-align:right;width:100%}

  /* Section column tint badges. */
  .tma-section-badge{
    display:inline-flex;align-items:center;border-radius:999px;padding:.2rem .55rem;
    font-size:.72rem;font-weight:600;cursor:pointer;border:0;background:transparent;
    min-height:32px;
  }
  .tma-section-badge.is-good{background:#ecfdf5;color:#047857}
  .tma-section-badge.is-bad{background:#fff1f2;color:#be123c}
  .tma-section-badge.is-ugly{background:#fff7ed;color:#c2410c}
  .tma-section-badge.is-misc{background:#f1f5f9;color:#475569}
  .tma-section-badge.is-neutral{background:#f8fafc;color:#64748b}
  .tma-cell.is-editing .tma-section-badge{display:none}
  #tmaGridTable th,#tmaGridTable td,
  #tmaIssuesTable th,#tmaIssuesTable td{vertical-align:middle;white-space:nowrap;padding:.55rem .65rem}
  #tmaGridTable tbody td,#tmaIssuesTable tbody td{border-color:#eef2f6}
  .tma-col-team{min-width:150px;white-space:normal !important}
  .tma-col-section{min-width:132px}
  .tma-col-field{min-width:96px}
  .tma-col-status{min-width:100px}
  .tma-input{min-height:38px}

  /* Display-first cells — edit on tap/click, not always-on inputs. */
  .tma-cell{position:relative}
  .tma-cell-display{
    display:block;padding:.35rem .5rem;border-radius:6px;color:var(--tma-ink);
    min-height:32px;line-height:1.35;cursor:pointer;border:1px solid transparent;
  }
  .tma-cell-display.is-empty{color:#cbd5e1 !important}
  @media (hover:hover){
    .tma-cell-display:hover{background:var(--tma-soft);border-color:var(--tma-line)}
  }
  .tma-cell.is-editing .tma-cell-display{display:none}
  .tma-cell-input{display:none;width:100%}
  .tma-cell.is-editing .tma-cell-input{display:block}
  .tma-cell .select2-container{display:none !important;width:100% !important}
  .tma-cell.is-editing .select2-container{display:block !important}

  /* Status pill badges. */
  .tma-status-badge{
    appearance:none;border:0;border-radius:999px;padding:.25rem .65rem;
    font-size:.72rem;font-weight:700;cursor:pointer;min-height:32px;
    transition:opacity .15s ease,transform .15s ease;
  }
  .tma-status-badge:hover{opacity:.88}
  .tma-status-badge.is-win{background:var(--tma-ok-soft);color:#047857}
  .tma-status-badge.is-loss{background:var(--tma-danger-soft);color:#b91c1c}
  .tma-status-badge.is-ghost{background:#f1f5f9;color:#475569}
  .tma-status-badge.is-pending{background:#fef9c3;color:#a16207}
  .tma-status-badge.is-neutral{background:var(--tma-soft);color:var(--tma-muted)}
  .tma-cell.is-editing .tma-status-badge{display:none}

  /* Add-row slide-over drawer. */
  .tma-drawer{
    position:fixed;inset:0;z-index:1050;pointer-events:none;visibility:hidden;
    transition:visibility .25s ease;
  }
  .tma-drawer.is-open{pointer-events:auto;visibility:visible}
  .tma-drawer-backdrop{
    position:absolute;inset:0;background:rgba(15,23,42,.4);opacity:0;
    transition:opacity .25s ease;
  }
  .tma-drawer.is-open .tma-drawer-backdrop{opacity:1}
  .tma-drawer-panel{
    position:absolute;top:0;right:0;bottom:0;width:100%;
    background:#fff;box-shadow:-12px 0 40px rgba(15,23,42,.15);
    display:flex;flex-direction:column;transform:translateX(100%);
    transition:transform .25s ease;
  }
  @media (min-width:576px){.tma-drawer-panel{width:min(100%,560px)}}
  @media (min-width:992px){.tma-drawer-panel{width:min(100%,680px)}}
  .tma-drawer.is-open .tma-drawer-panel{transform:translateX(0)}
  .tma-drawer-head{
    display:flex;align-items:center;justify-content:space-between;gap:.75rem;
    padding:1rem 1.15rem;border-bottom:1px solid var(--tma-line);
  }
  .tma-drawer-head h3{margin:0;font-size:1rem;font-weight:800;color:var(--tma-ink)}
  .tma-drawer-close{
    appearance:none;border:0;background:var(--tma-soft);color:var(--tma-muted);
    width:44px;height:44px;border-radius:10px;cursor:pointer;font-size:1.1rem;
  }
  .tma-drawer-close:hover{background:#e2e8f0;color:var(--tma-ink)}
  .tma-drawer-body{flex:1 1 auto;overflow:auto;padding:1rem 1.15rem;-webkit-overflow-scrolling:touch}
  .tma-drawer-foot{
    padding:1rem 1.15rem;border-top:1px solid var(--tma-line);
    display:flex;flex-wrap:wrap;gap:.5rem;
  }
  body.tma-drawer-open{overflow:hidden}

  /* Review — analyze bar on top, issue log below (1:2 feel on wide screens). */
  .tma-review-head{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;
    padding:.85rem 1.15rem;border-bottom:1px solid var(--tma-line);background:#fafbfc;
  }
  .tma-review-head h4{margin:0;font-size:.88rem;font-weight:800;color:var(--tma-ink)}
  .tma-review-analyze-bar{display:flex;flex-wrap:wrap;align-items:flex-end;gap:.5rem}
  .tma-review-analyze-bar .tma-field-label{margin-bottom:.2rem}
  .tma-review-analyze-out{padding:.85rem 1.15rem;border-bottom:1px solid var(--tma-line)}
  .tma-review-issues{padding:1rem 1.15rem}
  .tma-review-issues h4{margin:0 0 .75rem;font-size:.88rem;font-weight:800;color:var(--tma-ink)}
  .tma-issue-grid{
    display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:.75rem;align-items:end;
  }
  .tma-issue-field{display:flex;flex-direction:column;gap:.25rem;min-width:0}
  .tma-issue-field .form-control,.tma-issue-field .form-select{width:100%;min-height:38px;font-size:.84rem}
  .tma-issue-grid .select2-container{width:100%!important;max-width:100%}
  .tma-issue-date{grid-column:span 12}
  .tma-issue-team{grid-column:span 12}
  .tma-issue-section{grid-column:span 6}
  .tma-issue-display{grid-column:span 6}
  .tma-issue-desc{grid-column:span 12}
  @media (min-width:640px){
    .tma-issue-date{grid-column:span 2}
    .tma-issue-team{grid-column:span 2}
    .tma-issue-section{grid-column:span 2}
    .tma-issue-display{grid-column:span 2}
    .tma-issue-desc{grid-column:span 4}
  }
  /* Team pickers hold full club names, so they need more room than a text cell.
     Only in the grid, which scrolls horizontally; in the add form they fill the
     column instead so they cannot spill into the next one on a phone. */
  #tmaGridTable .tma-col-team-field{min-width:160px}
  #tmaAddFields .tma-col-team-field{width:100%;min-width:0}
  .tma-team{display:inline-flex;align-items:center;gap:.45rem;font-weight:700;color:var(--tma-ink)}
  .tma-team-name{min-width:0}

  /* Crest over monogram. The monogram is the element's own ::before, so it is
     already there when the image 404s and the script drops the <img>. */
  .tma-crest{
    position:relative;flex:0 0 24px;width:24px;height:24px;
    display:inline-flex;align-items:center;justify-content:center;
    border:1px solid var(--tma-line);border-radius:6px;background:var(--tma-soft);
    overflow:hidden;font-size:.58rem;font-weight:800;letter-spacing:.02em;color:var(--tma-muted);
  }
  .tma-crest::before{content:attr(data-tma-monogram)}
  .tma-crest img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;background:#fff}

  /* One option row inside a team dropdown. */
  .tma-team-option{display:flex;align-items:center;gap:.5rem;min-width:0}
  .tma-team-option .tma-team-name{
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-weight:600;
  }

  /* Select2, skinned to the page. The layout loads the Bootstrap 5 theme, which
     gets the shape right but not the palette or the tap targets. */
  .tma-page .select2-container--bootstrap-5 .select2-selection{
    min-height:38px;border-color:var(--tma-line);border-radius:9px;
  }
  .tma-page .select2-container--bootstrap-5.select2-container--focus .select2-selection,
  .tma-page .select2-container--bootstrap-5.select2-container--open .select2-selection{
    border-color:var(--tma-primary);box-shadow:0 0 0 .18rem rgba(37,99,235,.16);
  }
  .select2-container--bootstrap-5 .select2-dropdown{
    border-color:var(--tma-line);border-radius:10px;box-shadow:0 12px 28px rgba(15,23,42,.12);
  }
  .select2-container--bootstrap-5 .select2-results__option--highlighted{
    background:var(--tma-soft) !important;color:var(--tma-ink) !important;
  }
  .select2-container--bootstrap-5 .select2-results__option[aria-selected=true]{
    background:#eff6ff !important;color:var(--tma-ink) !important;
  }
  .select2-container--bootstrap-5 .select2-results__option{padding:.4rem .6rem}
  .select2-container--bootstrap-5 .select2-search__field{min-height:38px;border-radius:8px}

  /* Actions stay reachable no matter how far the grid is scrolled.
     Pinned from 576px up only: on a 320px phone the rail is ~110px of a ~220px
     viewport, which would leave almost no room for the field being edited, so
     there it scrolls with the rest of the row. */
  @media (min-width:576px){
    #tmaGridTable th.tma-col-actions,
    #tmaGridTable td.tma-col-actions,
    #tmaIssuesTable th.tma-col-actions,
    #tmaIssuesTable td.tma-col-actions{
      position:sticky;right:0;z-index:2;background:#fff;
      box-shadow:-6px 0 10px -8px rgba(11,37,69,.25);
    }
    #tmaGridTable thead th.tma-col-actions,
    #tmaIssuesTable thead th.tma-col-actions{z-index:3;background:var(--tma-soft)}
  }

  /* Row state, read at a glance from the left edge. */
  #tmaGridTable tbody tr.tma-row-hidden{
    border-left:3px solid var(--tma-warn);
    background:linear-gradient(90deg,rgba(194,65,12,.05),transparent 24%);
  }
  #tmaGridTable tbody tr.tma-row-win{border-left:3px solid var(--tma-ok)}
  #tmaGridTable tbody tr.tma-row-loss{border-left:3px solid #b3352f}
  #tmaGridTable tbody tr.tma-row-ghost{
    border-left:3px solid #7c8ba3;
    background:linear-gradient(90deg,rgba(124,139,163,.07),transparent 24%);
  }
  #tmaGridTable tbody tr.tma-row-hidden td.tma-col-actions{background:#fffaf6}
  #tmaGridTable tbody tr.tma-row-ghost td.tma-col-actions{background:#fafbfc}

  .tma-badge{
    display:inline-flex;align-items:center;min-height:28px;padding:.15rem .55rem;
    border-radius:999px;font-size:.72rem;font-weight:800;
  }
  .tma-badge.is-hidden{background:#fff7f2;color:var(--tma-warn)}
  .tma-badge.is-ghost{background:#f1f5f9;color:#475569}

  .tma-actions{display:flex;gap:.15rem;flex-wrap:nowrap;justify-content:flex-end;align-items:center}
  .tma-icon-btn{
    appearance:none;border:0;background:transparent;color:#64748b;
    width:32px;height:32px;border-radius:6px;display:inline-grid;place-items:center;
    cursor:pointer;text-decoration:none;padding:0;font-size:.95rem;
    transition:background .15s ease,color .15s ease;
  }
  .tma-icon-btn:hover{background:#f1f5f9;color:#0f172a}
  .tma-icon-btn.is-danger:hover{background:#fff1f2;color:#e11d48}

  .tma-empty{text-align:center;color:var(--tma-muted);padding:1.5rem;font-size:.86rem}

  /* DataTables chrome, restyled to match the page inputs. */
  .tma-page .dataTables_filter{margin-bottom:.6rem;text-align:right}
  .tma-page .dataTables_filter input,
  .tma-page .dataTables_length select{
    border:1px solid #dbe2ea;border-radius:9px;padding:.4rem .7rem;font-size:.82rem;
    min-height:40px;margin-left:0;
  }
  .tma-page .dataTables_filter input{min-width:200px}
  .tma-page .dataTables_filter input:focus,
  .tma-page .dataTables_length select:focus{
    outline:0;border-color:var(--tma-primary);box-shadow:0 0 0 3px rgba(37,99,235,.14);
  }
  .tma-page .dataTables_length label,
  .tma-page .dataTables_info{
    font-size:.78rem;color:var(--tma-muted);font-weight:600;
  }
  .tma-page .dataTables_info{padding-top:.75rem}
  .tma-page .dataTables_paginate{padding-top:.6rem}
  .tma-page .page-link{
    border-radius:9px;border-color:var(--tma-line);color:var(--tma-ink);
    font-size:.82rem;font-weight:700;min-width:40px;min-height:40px;
    display:inline-flex;align-items:center;justify-content:center;
  }
  .tma-page .page-item.active .page-link{
    background:var(--tma-primary);border-color:var(--tma-primary);color:#fff;
  }
  .tma-page .page-item.disabled .page-link{color:#a3aebd}

  /* Hide toggle — muted track, crisp white thumb, 44px tap target. */
  .tma-switch{
    position:relative;display:inline-flex;align-items:center;justify-content:center;
    width:44px;height:44px;margin:0;cursor:pointer;
  }
  .tma-switch input{position:absolute;opacity:0;width:100%;height:100%;margin:0;cursor:pointer;z-index:1}
  .tma-switch span[aria-hidden]{
    position:relative;display:block;width:36px;height:20px;flex:0 0 auto;
    background:#e2e8f0;border-radius:999px;border:0;
    transition:background .2s ease;
  }
  .tma-switch span[aria-hidden]::after{
    content:'';position:absolute;top:2px;left:2px;width:16px;height:16px;
    background:#fff;border-radius:50%;transition:transform .2s ease;
    box-shadow:0 1px 2px rgba(15,23,42,.12);
  }
  .tma-switch input:checked + span[aria-hidden]{background:var(--tma-primary)}
  .tma-switch input:checked + span[aria-hidden]::after{transform:translateX(16px)}
  .tma-switch input:focus-visible + span[aria-hidden]{outline:2px solid var(--tma-primary);outline-offset:2px}

  /* Right-click / long-press menu */
  .tma-context{
    position:fixed;z-index:2000;min-width:200px;background:#fff;
    border:1px solid var(--tma-line);border-radius:12px;
    box-shadow:0 16px 34px rgba(11,37,69,.18);padding:.35rem;
  }
  .tma-context-item{
    display:block;width:100%;text-align:left;border:0;background:transparent;
    padding:.6rem .7rem;border-radius:9px;font-size:.85rem;font-weight:600;
    color:#374151;min-height:44px;cursor:pointer;
  }
  .tma-context-item:hover,.tma-context-item:focus{background:var(--tma-soft);color:var(--tma-ink)}
  .tma-context-item.is-danger{color:var(--tma-danger)}
  .tma-context-item.is-danger:hover{background:#fef2f2}

  /* Analyze output */
  .tma-analyze-totals{display:flex;flex-wrap:wrap;gap:.4rem;margin-bottom:1.1rem}
  .tma-analyze-block{
    margin-bottom:.7rem;padding:.8rem .9rem;border:1px solid var(--tma-line);
    border-radius:12px;background:var(--tma-soft);
  }
  .tma-analyze-block:last-child{margin-bottom:0}
  .tma-analyze-block h6{font-weight:800;color:var(--tma-ink);margin-bottom:.15rem;font-size:.88rem}
  .tma-analyze-hint{margin-bottom:.5rem}
  .tma-analyze-block ul{margin:0;padding-left:1.1rem;font-size:.83rem;color:#475569}
  .tma-analyze-block li{margin-bottom:.3rem;line-height:1.4}
  .tma-analyze-block li:last-child{margin-bottom:0}

  body.tma-busy{cursor:progress}
  body.tma-busy .tma-seg,body.tma-busy button{pointer-events:none;opacity:.75}

  /* Touch devices get 44px tap targets. Scoped to coarse pointers so the dense
     desktop grid stays compact. */
  @media (hover:none) and (pointer:coarse){
    .tma-page .btn,
    .tma-page .form-control,
    .tma-page .form-select,
    .tma-page .select2-container--bootstrap-5 .select2-selection,
    .tma-wl-tab{min-height:44px}
    .tma-page .form-check-input{width:22px;height:22px}
  }

  /* Small screens: the grid keeps its horizontal scroll
     twelve hand-typed columns into an unreadable stack. */
  @media (max-width:767px){
    .tma-card-head{flex-direction:column;align-items:stretch}
    .tma-card-actions{width:100%}
    .tma-card-actions .btn{flex:1 1 auto}
    .tma-card-body{padding:.9rem}
    .tma-headfield{flex:1 1 100%}
    .tma-wl-head{flex-direction:column;align-items:stretch}
    .tma-wl-tabs{justify-content:center}
    .tma-wl-tab{flex:1 1 auto;text-align:center}
    .tma-wl-body{padding:.9rem;gap:.9rem}
    /* Two chips per row, and no grow, so a lone third chip does not stretch
       across the full width. */
    .tma-wl-chip{flex:0 1 calc(50% - .25rem);min-width:0}
    /* Actions drop to their own full-width row instead of clinging right. */
    .tma-wl-edit{width:100%;margin-left:0;align-items:stretch}
    .tma-wl-day{text-align:left}
    .tma-wl-actions{width:100%}
    .tma-wl-actions .btn{flex:1 1 auto}
    .tma-grid-toolbar-actions{width:100%;justify-content:stretch}
    .tma-grid-filter-host{width:100%;flex:1 1 100%}
    .tma-grid-filter-host .dataTables_filter{text-align:left;width:100%}
    .tma-grid-filter-host .dataTables_filter label{width:100%}
    .tma-grid-filter-host .dataTables_filter input{width:100%;min-width:0}
    .tma-page .dataTables_filter{text-align:left}
    .tma-page .dataTables_filter input{width:100%;min-width:0}
  }
  /* Phones and tablets get 44px targets whether or not the browser reports a
     coarse pointer, so the pointer query above is a bonus rather than the only
     guarantee. iPad portrait is 768, so the ceiling clears it. */
  @media (max-width:991px){
    .tma-page .btn,
    .tma-page .form-control,
    .tma-page .form-select,
    .tma-page .dataTables_filter input,
    .tma-page .select2-container--bootstrap-5 .select2-selection,
    .select2-container--bootstrap-5 .select2-search__field,
    .tma-wl-tab{min-height:44px}
    .tma-icon-btn{width:44px;height:44px;border-radius:8px}
    /* Big enough to hit a crest-and-name row without zooming. */
    .select2-container--bootstrap-5 .select2-results__option{min-height:44px;display:flex;align-items:center}
  }
</style>

@include('auth.partials.admin-page-header', [
  'title' => '2 Mins Admin',
  'subtitle' => 'NFL · NBA · CFB · CBB — one audited panel for every board.',
  'variant' => 'light',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => '2 Mins Admin'],
  ],
])

<div class="container-fluid px-3 px-md-4 tma-page tma-wrap">

  {{-- Command center: board filters + header label + win-loss ledger — sticky. --}}
  <section class="tma-section tma-board-sticky" aria-label="Board controls">
    <div class="tma-command-card">
      <div class="tma-command-top">
        <div class="tma-command-title">
          <h2 id="tma-board-label">Board</h2>
          <button type="button" class="tma-tip" title="Sport, board type and day. Switching reloads only the grid — no full page refresh." aria-label="Board help">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
          </button>
          <span id="tmaSpinner" class="spinner-border spinner-border-sm text-primary d-none" role="status">
            <span class="tma-sr">Loading</span>
          </span>
        </div>
        <div class="tma-command-actions">
          <a id="tmaBoardLink" class="btn btn-sm btn-outline-secondary" href="#" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> View board
          </a>
          <button type="button" class="btn btn-sm btn-outline-secondary" id="tmaRolloverBtn">
            <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Roll over
          </button>
        </div>
      </div>

      <div class="tma-command-filters">
        <div class="tma-filter-row">
          <div>
            <span class="tma-field-label">Sport</span>
            <div class="tma-segs" id="tmaSportTabs"></div>
          </div>
          <div>
            <span class="tma-field-label">Board</span>
            <div class="tma-segs" id="tmaBoardTabs"></div>
          </div>
          <div>
            <span class="tma-field-label">Day</span>
            <div class="tma-segs" id="tmaDayTabs"></div>
          </div>
        </div>
      </div>

      <div class="tma-command-meta">
        <div class="tma-stats" id="tmaSectionChips"></div>
        <div class="tma-header-inline">
          <span class="tma-field-label">Board date label</span>
          <div id="tmaHeaderRow"></div>
        </div>
      </div>

      <div class="tma-command-split">
        <div class="tma-command-ledger">
          <div class="tma-wl" id="tmaWlPanel" aria-label="Win-loss panel">
            <div class="tma-wl-head">
              <p class="tma-wl-title">
                <i class="bi bi-bar-chart-fill" aria-hidden="true"></i> Win-loss
              </p>
              <div class="tma-wl-toolbar">
                <div class="tma-wl-tabs" id="tmaWlTabs" role="tablist"></div>
                <p class="tma-wl-day" id="tmaWlDay"></p>
                <div class="tma-wl-actions">
                  <button type="button" class="btn btn-primary btn-sm" id="tmaWlEdit">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Edit W-L
                  </button>
                  <button type="button" class="btn btn-ghost btn-sm" id="tmaWlRefresh" title="Refresh">
                    <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                  </button>
                  <a class="btn btn-ghost btn-sm" href="{{ route('twominutes_overall') }}" title="Full ledger">
                    <i class="bi bi-table" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="tma-wl-body" id="tmaWlKpis"></div>

            <span class="tma-wl-note" id="tmaWlNote"></span>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- Data grid — add row opens slide-over drawer. --}}
  <section class="tma-section" aria-labelledby="tma-rows-label">
    <div class="tma-card">
      <div class="tma-grid-toolbar">
        <div>
          <h3 id="tma-rows-label">Board rows</h3>
          <p class="tma-grid-toolbar-note">Tap a cell to edit · right-click or long-press for actions</p>
        </div>
        <div class="tma-grid-toolbar-actions">
          <div id="tmaGridFilterHost" class="tma-grid-filter-host" aria-label="Filter rows"></div>
          <button type="button" class="btn btn-primary" id="tmaAddRowOpen">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Add row
          </button>
        </div>
      </div>
      <div class="tma-card-body pt-0">
        <div class="tma-grid-scroll">
          <table class="table table-hover align-middle mb-0" id="tmaGridTable" aria-label="Board rows">
            <thead id="tmaGridHead"></thead>
            <tbody id="tmaGridBody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  {{-- Weekly review: analyze bar + issue log in one panel. --}}
  <section class="tma-section" aria-label="Weekly review">
    <div class="tma-card">
      <div class="tma-review-head">
        <h4><i class="bi bi-clipboard-data" aria-hidden="true"></i> Weekly review</h4>
        <div class="tma-review-analyze-bar">
          <div>
            <label class="tma-field-label" for="tmaAnalyzeWeeks">Analyze · look back</label>
            <select class="form-select form-select-sm" id="tmaAnalyzeWeeks">
              <option value="1">1 week</option>
              <option value="2">2 weeks</option>
              <option value="4" selected>4 weeks</option>
              <option value="8">8 weeks</option>
              <option value="13">13 weeks</option>
              <option value="26">26 weeks</option>
            </select>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary" id="tmaAnalyzeBtn">Run analyze</button>
        </div>
      </div>
      <div class="tma-review-analyze-out">
        <div id="tmaAnalyzeResult" class="d-none"></div>
        <p class="tma-muted mb-0" id="tmaAnalyzeIdle">Cluster edits, moves and hidden rows from the audit trail.</p>
      </div>

      <div class="tma-review-issues">
        <h4><i class="bi bi-flag" aria-hidden="true"></i> Issue log</h4>
        <div class="tma-issue-grid">
          <div class="tma-issue-field tma-issue-date">
            <label class="tma-field-label" for="tmaIssueDate">Date</label>
            <input type="date" class="form-control" id="tmaIssueDate" value="{{ now()->toDateString() }}">
          </div>
          <div class="tma-issue-field tma-issue-team">
            <label class="tma-field-label" for="tmaIssueTeam">Team</label>
            <select class="form-select" id="tmaIssueTeam"
                    data-tma-team-select data-tma-placeholder="Any team"></select>
          </div>
          <div class="tma-issue-field tma-issue-section">
            <label class="tma-field-label" for="tmaIssueSection">Section</label>
            <select class="form-select" id="tmaIssueSection"></select>
          </div>
          <div class="tma-issue-field tma-issue-display">
            <label class="tma-field-label" for="tmaIssueDisplay">Display?</label>
            <select class="form-select" id="tmaIssueDisplay">
              <option value="0">N</option>
              <option value="1">Y</option>
            </select>
          </div>
          <div class="tma-issue-field tma-issue-desc">
            <label class="tma-field-label" for="tmaIssueDescription">Description</label>
            <input type="text" class="form-control" id="tmaIssueDescription" maxlength="2000" placeholder="What looked wrong?">
          </div>
        </div>
        <div class="mt-3">
          <button type="button" class="btn btn-sm btn-primary" id="tmaIssueSaveBtn">
            <i class="bi bi-flag-fill" aria-hidden="true"></i> Log issue
          </button>
        </div>
        <div class="tma-grid-scroll mt-3">
          <table class="table table-hover align-middle mb-0" id="tmaIssuesTable" aria-label="Logged issues">
            <thead>
              <tr>
                <th>Date</th>
                <th>Team</th>
                <th>Section</th>
                <th>Description</th>
                <th class="text-center">Disp</th>
                <th class="tma-col-actions text-end">Actions</th>
              </tr>
            </thead>
            <tbody id="tmaIssuesBody"></tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

</div>

{{-- Add row slide-over drawer (fields stay in DOM for renderAddForm). --}}
<div id="tmaAddDrawer" class="tma-drawer tma-page" aria-hidden="true" role="dialog" aria-labelledby="tmaAddDrawerTitle">
  <div class="tma-drawer-backdrop" data-tma-drawer-close tabindex="-1"></div>
  <div class="tma-drawer-panel">
    <div class="tma-drawer-head">
      <h3 id="tmaAddDrawerTitle">Add row</h3>
      <button type="button" class="tma-drawer-close" data-tma-drawer-close aria-label="Close">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
      </button>
    </div>
    <div class="tma-drawer-body">
      <div class="row g-3">
        <div class="col-12">
          <label class="tma-field-label" for="tmaAddTeam">Team</label>
          <select class="form-select" id="tmaAddTeam"
                  data-tma-team-select data-tma-placeholder="Select team" required></select>
        </div>
        <div class="col-6">
          <label class="tma-field-label" for="tmaAddSection">Section</label>
          <select class="form-select" id="tmaAddSection"></select>
        </div>
        <div class="col-6">
          <label class="tma-field-label" for="tmaAddStatus">Status</label>
          <select class="form-select" id="tmaAddStatus"></select>
        </div>
      </div>
      <div class="row g-3 mt-1" id="tmaAddFields"></div>
      <div class="form-check mt-3">
        <input class="form-check-input" type="checkbox" id="tmaAddHidden" value="1">
        <label class="form-check-label" for="tmaAddHidden">Hidden from public board</label>
      </div>
    </div>
    <div class="tma-drawer-foot">
      <button type="button" class="btn btn-outline-secondary flex-fill" data-tma-drawer-close>Cancel</button>
      <button type="button" class="btn btn-primary flex-fill" id="tmaAddBtn">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Add row
      </button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script>
  window.twoMinsAdminConfig = {
    apiBase: '/api/v1/twomins-admin',
    sport: @json($sport),
    board: @json($board),
    day: @json($day),
    bundle: @json($bundle),
    csrfToken: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/twomins-admin/twomins-admin.js') }}?v=26"></script>
@endpush
