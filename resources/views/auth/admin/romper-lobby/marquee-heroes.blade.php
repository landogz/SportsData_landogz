@extends('auth.layouts')

@section('content')
@php
  $selected = $selected ?? [];
  $heroSlides = $heroSlides ?? [];
  $updatedAt = $updatedAt ?? null;
  $badge = $badge ?? '';
  $body = $body ?? '';
  $score = $score ?? '';
  $autoCopy = (bool) ($autoCopy ?? true);
  $shuffleSlides = (bool) ($shuffleSlides ?? false);
  $buzzGreeting = $buzzGreeting ?? '';
  $buzzBody = $buzzBody ?? '';
@endphp

<style>
  .rmh-header {
    background: linear-gradient(135deg, #0b2545 0%, #15294d 100%);
    color: #fff;
    padding: 1.5rem 0;
    margin-bottom: 1.5rem;
    border-radius: 0 0 16px 16px;
    border-left: 4px solid #ff6b2c;
  }
  .rmh-header h1 {
    font-size: clamp(1.35rem, 2.5vw, 1.75rem);
    font-weight: 700;
    margin: 0;
  }
  .rmh-header .breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0 0 0.5rem;
    font-size: 0.8rem;
  }
  .rmh-header .breadcrumb-item a { color: rgba(255,255,255,.7); text-decoration: none; }
  .rmh-header .breadcrumb-item.active { color: #fff; }
  .rmh-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
    padding: 1.25rem 1.4rem;
    margin-bottom: 1.25rem;
  }
  .rmh-card-title {
    font-weight: 700;
    font-size: 0.78rem;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: .75rem;
  }
  .rmh-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: .75rem;
    align-items: flex-end;
  }
  .rmh-field {
    display: flex;
    flex-direction: column;
    gap: .35rem;
    min-width: 0;
    flex: 1 1 160px;
  }
  .rmh-field label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: #64748b;
  }
  .rmh-field input,
  .rmh-field select,
  .rmh-field textarea {
    min-height: 42px;
    border: 1px solid #d0d5dd;
    border-radius: 10px;
    padding: .55rem .85rem;
    font-weight: 600;
    color: #0b2545;
    background: #f8fafc;
  }
  .rmh-field textarea {
    min-height: 120px;
    resize: vertical;
    font-family: Georgia,'Times New Roman',serif;
    font-weight: 400;
    line-height: 1.4;
  }
  .rmh-selected {
    display: flex;
    flex-direction: column;
    gap: .85rem;
  }
  .rmh-selected-empty {
    color: #94a3b8;
    font-size: .9rem;
    margin: 0;
  }
  .rmh-slide-row {
    display: grid;
    grid-template-columns: 110px minmax(0, 1fr);
    gap: .75rem;
    align-items: start;
    padding: .75rem;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #fff;
  }
  .rmh-chip {
    position: relative;
    width: 110px;
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #ff6b2c;
    background: #0b2545;
  }
  .rmh-chip img {
    display: block;
    width: 100%;
    height: 82px;
    object-fit: cover;
  }
  .rmh-chip-remove {
    position: absolute;
    top: 4px;
    right: 4px;
    width: 44px;
    height: 44px;
    min-height: 44px;
    border: 0;
    border-radius: 999px;
    background: rgba(0,0,0,.65);
    color: #fff;
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
  }
  .rmh-slide-caption-wrap {
    display: flex;
    flex-direction: column;
    gap: .35rem;
    min-width: 0;
  }
  .rmh-slide-caption-wrap label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: #64748b;
  }
  .rmh-slide-caption {
    width: 100%;
    min-height: 120px;
    resize: vertical;
    border: 1px solid #d0d5dd;
    border-radius: 10px;
    padding: .55rem .85rem;
    font-family: Georgia,'Times New Roman',serif;
    font-size: .92rem;
    line-height: 1.4;
    color: #0b2545;
    background: #f8fafc;
  }
  .rmh-slide-opts {
    display: flex;
    gap: .65rem;
    flex-wrap: wrap;
  }
  .rmh-slide-opt {
    display: flex;
    flex-direction: column;
    gap: .3rem;
    flex: 1 1 200px;
    min-width: 0;
  }
  .rmh-slide-fit,
  .rmh-slide-focal {
    width: 100%;
    min-height: 44px;
    border: 1px solid #d0d5dd;
    border-radius: 10px;
    padding: .5rem .75rem;
    font-weight: 600;
    color: #0b2545;
    background: #f8fafc;
  }
  /* Stretch ignores object-position, so the focus picker is parked. */
  .rmh-slide-focal:disabled {
    opacity: .5;
    cursor: not-allowed;
  }
  .rmh-slide-focal-hint {
    flex: 1 1 100%;
    min-width: 0;
    font-size: 11px;
    line-height: 1.35;
    color: #64748b;
  }
  .rmh-buzz-card textarea {
    min-height: 160px;
  }
  .rmh-marquee-buzz textarea {
    min-height: 280px;
  }
  .rmh-buzz-file {
    display: block;
    width: 100%;
    max-width: 100%;
    min-height: 44px;
    font-size: .9rem;
  }
  .rmh-buzz-photo-preview {
    display: block;
    width: auto;
    max-width: 100%;
    max-height: 220px;
    margin-top: .65rem;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    object-fit: contain;
    background: #fff;
  }
  .rmh-email-grid{
    display:grid;
    grid-template-columns:minmax(0,320px) minmax(0,1fr);
    gap:1rem;
    align-items:start;
  }
  .rmh-email-col{
    min-width:0;
  }
  .rmh-email-preview-wrap{
    position:relative;
    min-width:0;
    border-radius:12px;
    overflow:hidden;
    background:#0b1c2e;
    border:1px solid #e5e7eb;
  }
  .rmh-email-preview-loading{
    display:none;
    position:absolute;
    inset:0;
    z-index:1;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    gap:.7rem;
    color:#fff;
    font-size:14px;
    font-weight:700;
    background:#0b1c2e;
  }
  .rmh-email-preview-wrap.is-loading .rmh-email-preview-loading{
    display:flex;
  }
  .rmh-email-preview-spinner{
    width:36px;
    height:36px;
    border:3px solid rgba(255,255,255,.25);
    border-top-color:#fff;
    border-radius:50%;
    animation:rmh-spin .7s linear infinite;
  }
  @keyframes rmh-spin{
    to{ transform:rotate(360deg); }
  }
  .rmh-email-preview{
    width:100%;
    min-height:520px;
    height:min(70vh,720px);
    border:0;
    background:#0b1c2e;
    margin:0;
    display:block;
  }
  .rmh-email-to{
    min-height:180px;
  }
  .rmh-move-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: .75rem;
    margin-top: 1rem;
  }
  .rmh-move-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    padding: .9rem 1rem;
    min-width: 0;
  }
  .rmh-move-card h3 {
    margin: 0 0 .35rem;
    font-size: .95rem;
    font-weight: 800;
    color: #0b2545;
  }
  .rmh-move-card p {
    margin: 0;
    font-size: .85rem;
    line-height: 1.45;
    color: #475569;
  }
  .rmh-move-card a {
    color: #055498;
    font-weight: 700;
    text-decoration: underline;
    text-underline-offset: 2px;
    display: inline-flex;
    align-items: center;
    min-height: 44px;
  }
  #rmq-save,
  #rmq-open,
  #rmq-line-save {
    min-height: 44px;
  }
  .rmh-move-card a:focus-visible,
  .rmh-page-tab:focus-visible,
  #rmq-save:focus-visible,
  #rmq-line-save:focus-visible,
  #rmq-line-price:focus-visible,
  #rmq-line-type:focus-visible,
  #rmq-line-beat:focus-visible,
  #rmq-buzz-greeting:focus-visible,
  #rmq-buzz-body:focus-visible,
  #rmq-buzz-image-href:focus-visible,
  #rmq-buzz-link:focus-visible,
  #rmq-buzz-link-label:focus-visible {
    outline: 2px solid #0b2545;
    outline-offset: 2px;
  }
  #rmq-line-price,
  #rmq-line-type,
  #rmq-line-beat,
  #rmq-buzz-image-href,
  #rmq-buzz-link,
  #rmq-buzz-link-label {
    min-height: 44px;
    width: 100%;
  }
  .rmh-actions {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem;
  }
  .rmh-btn {
    appearance: none;
    border: 0;
    border-radius: 10px;
    min-height: 42px;
    padding: .55rem 1rem;
    font-weight: 700;
    font-size: .9rem;
    cursor: pointer;
    white-space: nowrap;
  }
  .rmh-btn:disabled { opacity: .55; cursor: not-allowed; }
  .rmh-btn-primary { background: #ff6b2c; color: #fff; }
  .rmh-btn-primary:hover { background: #e85a1d; }
  .rmh-btn-dark { background: #0b2545; color: #fff; }
  .rmh-btn-dark:hover { background: #14325c; }
  .rmh-btn-ghost {
    background: #f1f5f9;
    color: #0b2545;
    border: 1px solid #e2e8f0;
  }
  .rmh-meta {
    margin-top: .85rem;
    font-size: .9rem;
    color: #64748b;
  }
  .rmh-meta strong { color: #0b2545; }
  .rmh-float-save {
    position: sticky;
    top: 70px;
    z-index: 1020;
    display: none;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin: 0 0 1rem;
    padding: .65rem .75rem;
    background: rgba(248, 250, 252, .94);
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(15, 23, 42, .1);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }
  .rmh-page-panel[data-rmh-page-panel="photos"].is-active .rmh-float-save,
  #rmh-root.is-photos-tab .rmh-float-save {
    display: flex;
  }
  #rmh-root.is-photos-tab {
    padding-top: 0;
    padding-bottom: 1rem;
  }
  .rmh-float-save-btn {
    min-height: 56px;
    min-width: min(420px, 100%);
    padding: .95rem 2rem;
    border-radius: 999px;
    box-shadow: 0 8px 24px rgba(255, 107, 44, .35);
    font-size: 1.2rem;
    letter-spacing: .02em;
  }
  .rmh-page-panel[data-rmh-page-panel="photos"].is-active {
    padding-bottom: 0;
  }
  @media (max-width: 640px) {
    .rmh-slide-row {
      grid-template-columns: 1fr;
    }
    .rmh-chip { width: 100%; }
    .rmh-chip img { height: 140px; }
    .rmh-float-save {
      top: 64px;
      padding: .55rem;
      border-radius: 12px;
    }
    .rmh-float-save-btn {
      width: 100%;
      min-width: 0;
      min-height: 54px;
      font-size: 1.12rem;
      border-radius: 14px;
    }
  }
  .rmh-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: .85rem;
  }
  .rmh-card-photo {
    position: relative;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    background: #0b2545;
    text-align: left;
    padding: 0;
    min-height: 190px;
    transition: border-color .15s ease, transform .15s ease;
  }
  .rmh-card-photo:hover { transform: translateY(-1px); border-color: #94a3b8; }
  .rmh-card-photo.is-selected {
    border-color: #ff6b2c;
    box-shadow: 0 0 0 3px rgba(255,107,44,.22);
  }
  .rmh-card-photo-hit {
    appearance: none; border: 0; padding: 0; margin: 0; width: 100%;
    display: block; background: transparent; cursor: pointer; position: relative;
  }
  .rmh-card-photo img {
    display: block;
    width: 100%;
    height: 120px;
    object-fit: cover;
    background: #15294d;
  }
  .rmh-card-photo-body {
    padding: .55rem .65rem .7rem;
    background: #fff;
    min-height: 70px;
  }
  .rmh-card-photo-league {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: #ff6b2c;
  }
  .rmh-card-photo-label {
    margin-top: 2px;
    font-size: 12px;
    font-weight: 700;
    color: #0b2545;
    line-height: 1.25;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .rmh-check {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 26px;
    height: 26px;
    border-radius: 999px;
    background: rgba(255,255,255,.92);
    color: #0b2545;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 14px;
    opacity: 0;
  }
  .rmh-card-photo.is-selected .rmh-check {
    opacity: 1;
    background: #ff6b2c;
    color: #fff;
  }
  .rmh-status {
    text-align: center;
    color: #64748b;
    font-weight: 600;
    padding: 1.5rem .5rem;
  }
  .rmh-games {
    display: flex;
    flex-wrap: wrap;
    gap: .4rem;
  }
  .rmh-game-pill {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    padding: .3rem .55rem;
    border-radius: 999px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    font-size: 11px;
    font-weight: 700;
    color: #334155;
    cursor: pointer;
  }
  .rmh-game-pill:hover { border-color: #ff6b2c; color: #0b2545; }
  .rmh-auto-toggle {
    display: inline-flex;
    align-items: center;
    gap: .55rem;
    font-size: .9rem;
    font-weight: 600;
    color: #0b2545;
    cursor: pointer;
    flex: 1 1 240px;
  }
  .rmh-auto-toggle input { width: 18px; height: 18px; accent-color: #ff6b2c; }
  .rmh-use-band {
    appearance: none;
    border: 0;
    margin-top: .4rem;
    padding: .25rem .5rem;
    border-radius: 7px;
    background: #0b2545;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
  }
  .rmh-use-band:hover { background: #14325c; }
  .rmi-kpi-row{
    display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.65rem;margin-bottom:.9rem;
  }
  .rmi-kpi{
    background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:.7rem .6rem;text-align:center;
  }
  .rmi-kpi-n{font-family:'JetBrains Mono',ui-monospace,monospace;font-weight:800;font-size:1rem;color:#0b2545;line-height:1.1;}
  .rmi-kpi-n.is-win{color:#15803d;}
  .rmi-kpi-n.is-loss{color:#b91c1c;}
  .rmi-kpi-l{font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#64748b;margin-top:4px;}
  .rmi-table-wrap{overflow:auto;-webkit-overflow-scrolling:touch;border:1px solid #e2e8f0;border-radius:10px;}
  .rmi-table{width:100%;border-collapse:collapse;min-width:720px;background:#fff;}
  .rmi-table th,.rmi-table td{padding:.55rem .6rem;border-bottom:1px solid #eef2f7;font-size:12px;text-align:left;}
  .rmi-table th{background:#f8fafc;color:#64748b;font-size:10px;letter-spacing:.05em;text-transform:uppercase;}
  .rmi-table td{color:#0b2545;font-weight:600;}
  .rmi-table .rmi-mono{font-family:'JetBrains Mono',ui-monospace,monospace;font-weight:700;}
  .rmi-actions-cell{white-space:nowrap;}
  .rmi-link-btn{
    appearance:none;border:0;background:#f1f5f9;color:#0b2545;border-radius:7px;
    padding:.3rem .55rem;font-size:11px;font-weight:700;cursor:pointer;margin-right:4px;
  }
  .rmi-link-btn.is-danger{background:#fee2e2;color:#b91c1c;}
  .rmi-modal{
    position:fixed;inset:0;z-index:1050;display:none;align-items:center;justify-content:center;
    padding:16px;background:rgba(11,37,69,.45);
  }
  .rmi-modal.is-open{display:flex;}
  .rmi-modal-card{
    width:min(560px,100%);background:#fff;border-radius:14px;border:1px solid #e5e7eb;
    box-shadow:0 20px 50px rgba(0,0,0,.2);padding:1.1rem 1.2rem;max-height:90vh;overflow:auto;
  }
  .rmi-modal-title{font-weight:800;font-size:1.05rem;color:#0b2545;margin:0 0 .85rem;}
  .rmi-modal-grid{display:grid;grid-template-columns:1fr 1fr;gap:.75rem;}
  .rmi-modal-grid .rmi-span-2{grid-column:1 / -1;}
  .rmi-modal-actions{display:flex;justify-content:flex-end;gap:.5rem;margin-top:1rem;flex-wrap:wrap;}
  .rmh-page-tabs{
    display:flex;gap:6px;flex-wrap:wrap;margin:0 0 1rem;
    padding:.35rem;background:#f1f5f9;border-radius:12px;border:1px solid #e2e8f0;
  }
  .rmh-page-tab{
    appearance:none;border:0;background:transparent;cursor:pointer;
    font-weight:800;font-size:.9rem;color:#64748b;padding:.55rem 1rem;border-radius:9px;
    transition:background .15s ease,color .15s ease;
  }
  .rmh-page-tab.is-active{background:#fff;color:#0b2545;box-shadow:0 1px 3px rgba(15,23,42,.08);}
  .rmh-page-panel{display:none;}
  .rmh-page-panel.is-active{display:block;}
  @media (max-width: 560px) {
    .rmh-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .65rem; }
    .rmh-card-photo { min-height: 170px; }
    .rmh-card-photo img { height: 100px; }
    .rmi-kpi-row{grid-template-columns:1fr 1fr;}
    .rmi-modal-grid{grid-template-columns:1fr;}
    .rmh-move-grid{grid-template-columns:1fr;}
    .rmh-email-grid{grid-template-columns:1fr;}
    .rmh-email-preview{min-height:380px;height:420px;}
    .rmh-email-to{min-height:140px;}
  }
</style>

<div class="admin-page-header rmh-header">
  <div class="container-fluid px-3 px-md-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home.settings') }}">Settings</a></li>
        <li class="breadcrumb-item active" aria-current="page">Romper Lobby</li>
      </ol>
    </nav>
    <h1>Romper Lobby</h1>
    <p class="admin-page-header-sub">
      Lobby What’s Buzzing, per-slide photos, and Indications (Risk / ROI / Potential / Actual) for <code>/romper-lobby</code>.
      The Marquee tab is What’s Buzzing for <code>/romper-marquee</code>.
      The Email tab sends the live SDXperts Marquee snapshot.
    </p>
  </div>
</div>

<div class="container-fluid px-3 px-md-4 pb-5"
  id="rmh-root"
  data-candidates-url="{{ url('/api/v1/romper-lobby/marquee/hero-candidates') }}"
  data-heroes-url="{{ url('/api/v1/romper-lobby/marquee/heroes') }}"
  data-indications-url="{{ url('/api/v1/romper-lobby/marquee-indications') }}"
  data-selected='@json($selected)'
>
  <div class="rmh-page-tabs" role="tablist" aria-label="Marquee admin sections" data-rmh-page-tabs>
    <button type="button" class="rmh-page-tab is-active" role="tab" aria-selected="true" data-rmh-page-tab="indications">Indications</button>
    <button type="button" class="rmh-page-tab" role="tab" aria-selected="false" data-rmh-page-tab="photos">Photos &amp; copy</button>
    <button type="button" class="rmh-page-tab" role="tab" aria-selected="false" data-rmh-page-tab="marquee">Marquee</button>
    <button type="button" class="rmh-page-tab" role="tab" aria-selected="false" data-rmh-page-tab="email">Email</button>
  </div>

  <div class="rmh-page-panel is-active" data-rmh-page-panel="indications" role="tabpanel">
  <div class="rmh-card" id="rmi-root">
    <div class="rmh-card-title">Marquee Indications (week)</div>
    <div class="rmh-toolbar">
      <div class="rmh-field">
        <label for="rmi-week">Week start (Friday ET)</label>
        <input type="date" id="rmi-week" data-rmi-week>
      </div>
      <div class="rmh-actions">
        <button type="button" class="rmh-btn rmh-btn-ghost" data-rmi-refresh>Refresh</button>
        <button type="button" class="rmh-btn rmh-btn-primary" data-rmi-add>Add pick</button>
      </div>
    </div>
    <p class="rmh-meta" data-rmi-week-label>Loading week…</p>
    <div class="rmi-kpi-row" data-rmi-kpis>
      <div class="rmi-kpi"><div class="rmi-kpi-n" data-rmi-kpi="risk">—</div><div class="rmi-kpi-l">Risk</div></div>
      <div class="rmi-kpi"><div class="rmi-kpi-n" data-rmi-kpi="roi">—</div><div class="rmi-kpi-l">ROI</div></div>
      <div class="rmi-kpi"><div class="rmi-kpi-n" data-rmi-kpi="potential">—</div><div class="rmi-kpi-l">Potential</div></div>
      <div class="rmi-kpi"><div class="rmi-kpi-n" data-rmi-kpi="actual">—</div><div class="rmi-kpi-l">Actual</div></div>
    </div>
    <div class="rmi-table-wrap">
      <table class="rmi-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Slot</th>
            <th>Capper</th>
            <th>Play</th>
            <th>Risk</th>
            <th>Potential</th>
            <th>Actual</th>
            <th></th>
          </tr>
        </thead>
        <tbody data-rmi-tbody>
          <tr><td colspan="8" class="rmh-selected-empty">Loading…</td></tr>
        </tbody>
      </table>
    </div>
  </div>
  </div>

  <div class="rmh-page-panel" data-rmh-page-panel="photos" role="tabpanel" hidden>
  <div class="rmh-float-save" data-rmh-float-save>
    <button type="button" class="rmh-btn rmh-btn-primary rmh-float-save-btn" data-rmh-save>
      Save to Lobby
    </button>
  </div>
  <div class="rmh-card rmh-buzz-card">
    <div class="rmh-card-title">What’s Buzzing</div>
    <div class="rmh-toolbar">
      <div class="rmh-field" style="flex:1 1 100%;">
        <label for="rmh-buzz-greeting">Greeting</label>
        <input type="text" id="rmh-buzz-greeting" data-rmh-buzz-greeting maxlength="4000" value="{{ $buzzGreeting }}" placeholder="🌅 Good Morning Everyone…">
      </div>
    </div>
    <div class="rmh-toolbar" style="margin-top:.85rem;">
      <div class="rmh-field" style="flex:1 1 100%;">
        <label for="rmh-buzz-body">Body (paragraphs + emojis OK)</label>
        <textarea id="rmh-buzz-body" data-rmh-buzz-body rows="10" placeholder="Paste the day’s What’s Buzzing copy…">{{ $buzzBody }}</textarea>
      </div>
    </div>
    <p class="rmh-meta">
      Publishes to <strong>/romper-lobby</strong> What’s Buzzing. Email Custom edits this same Lobby store —
      <a href="{{ url('/email-custom') }}" target="_blank" rel="noopener">open Email Custom</a> if you prefer that editor.
      <strong>/romper-marquee</strong> uses the Marquee tab, not this box.
      Use the orange <strong>Save to Lobby</strong> bar at the top of this tab to publish everything.
    </p>
  </div>

  <div class="rmh-card">
    <div class="rmh-card-title">Night &amp; filters</div>
    <div class="rmh-toolbar">
      <div class="rmh-field">
        <label for="rmh-date">Last night date (ET)</label>
        <input type="date" id="rmh-date" data-rmh-date>
      </div>
      <div class="rmh-field">
        <label for="rmh-league">League</label>
        <select id="rmh-league" data-rmh-league>
          <option value="">All leagues</option>
        </select>
      </div>
      <div class="rmh-actions">
        <button type="button" class="rmh-btn rmh-btn-ghost" data-rmh-refresh>Refresh list</button>
        <button type="button" class="rmh-btn rmh-btn-dark" data-rmh-clear>Clear selection</button>
      </div>
    </div>
    <div class="rmh-toolbar" style="margin-top:.85rem;">
      <div class="rmh-field" style="flex:1 1 280px;">
        <label for="rmh-custom-url">Or paste a custom image URL</label>
        <input type="url" id="rmh-custom-url" data-rmh-custom-url placeholder="https://…">
      </div>
      <div class="rmh-actions">
        <button type="button" class="rmh-btn rmh-btn-ghost" data-rmh-add-url>Add URL</button>
      </div>
    </div>
    <p class="rmh-meta" data-rmh-meta>Loading last-night photos…</p>
  </div>

  <div class="rmh-card">
    <div class="rmh-card-title">Selected for lobby <span data-rmh-count>(0)</span></div>
    <p class="rmh-meta" style="margin-top:0;margin-bottom:.65rem;">
      Headline, tease, and full copy per photo — the lobby carousel uses the active slide.
      Set how each photo fills the lobby box and, when it crops, which part to keep; the thumbnail previews both.
    </p>
    <div class="rmh-selected" data-rmh-selected>
      <p class="rmh-selected-empty">No photos selected yet — tap images below.</p>
    </div>
  </div>

  <div class="rmh-card">
    <div class="rmh-card-title">Last night’s games</div>
    <div class="rmh-games" data-rmh-games></div>
  </div>

  <div class="rmh-card">
    <div class="rmh-card-title">Choose photos</div>
    <div class="rmh-status" data-rmh-status>Loading…</div>
    <div class="rmh-grid" data-rmh-grid hidden></div>
  </div>
  </div>

  <div class="rmh-page-panel" data-rmh-page-panel="marquee" role="tabpanel" hidden>
    <div
      class="rmh-card"
      data-rmq-featured-line
      data-rmq-featured-line-url="{{ url('/api/v1/romper-marquee/featured-line') }}"
    >
      <div class="rmh-card-title">Featured pick line</div>
      <div class="rmh-toolbar">
        <div class="rmh-field">
          <label for="rmq-line-price">Price (juice)</label>
          <input
            type="text"
            id="rmq-line-price"
            data-rmq-line-price
            maxlength="16"
            inputmode="text"
            autocomplete="off"
            value="{{ $featuredLinePrice ?? '' }}"
            placeholder="-110"
          >
        </div>
        <div class="rmh-field">
          <label for="rmq-line-type">Type</label>
          <select id="rmq-line-type" data-rmq-line-type>
            <option value="" @if(($featuredLineType ?? '') === '') selected @endif>—</option>
            <option value="ATS" @if(($featuredLineType ?? '') === 'ATS') selected @endif>ATS</option>
            <option value="OU" @if(($featuredLineType ?? '') === 'OU') selected @endif>OU</option>
            <option value="ML" @if(($featuredLineType ?? '') === 'ML') selected @endif>ML</option>
          </select>
        </div>
        <div class="rmh-field">
          <label for="rmq-line-beat">Line to beat</label>
          <input
            type="text"
            id="rmq-line-beat"
            data-rmq-line-beat
            maxlength="24"
            inputmode="decimal"
            autocomplete="off"
            value="{{ $featuredLineBeat ?? '' }}"
            placeholder="48.5"
          >
        </div>
        <div class="rmh-actions">
          <button type="button" class="rmh-btn rmh-btn-primary" id="rmq-line-save" data-rmq-line-save>Save pick line</button>
        </div>
      </div>
      <p class="rmh-meta">
        Odds on <strong>/romper-marquee</strong> is the juice. The middle box is <strong>ATS</strong> · <strong>OU</strong> · <strong>ML</strong>
        and the listed number to beat. Result stays blank until the pick is graded.
      </p>
    </div>
    <div class="rmh-card rmh-buzz-card rmh-marquee-buzz">
      <div class="rmh-card-title">What’s Buzzing</div>
      <div class="rmh-toolbar">
        <div class="rmh-field" style="flex:1 1 100%;">
          <label for="rmq-buzz-greeting">Greeting</label>
          <input type="text" id="rmq-buzz-greeting" maxlength="4000" value="{{ $marqueeBuzzGreeting ?? '' }}" placeholder="Shiftng Guards">
        </div>
      </div>
      <div class="rmh-toolbar" style="margin-top:.85rem;">
        <div class="rmh-field" style="flex:1 1 100%;">
          <label for="rmq-buzz-body">Body (paragraphs + emojis OK)</label>
          <textarea id="rmq-buzz-body" rows="16" placeholder="Paste the day’s Marquee What’s Buzzing copy…">{{ $marqueeBuzzBody ?? '' }}</textarea>
        </div>
      </div>
      <div class="rmh-toolbar" style="margin-top:.85rem;">
        <div class="rmh-field" style="flex:1 1 100%;">
          <label for="rmq-buzz-image">Photo</label>
          <input class="rmh-buzz-file" type="file" id="rmq-buzz-image" accept="image/jpeg,image/png,image/gif,image/webp">
          <img
            id="rmq-buzz-preview"
            class="rmh-buzz-photo-preview"
            alt="Buzz photo preview"
            @if(empty($marqueeBuzzImage)) hidden @endif
            @if(!empty($marqueeBuzzImage)) src="{{ $marqueeBuzzImage }}" @endif
          >
          <button type="button" class="rmh-btn rmh-btn-ghost" id="rmq-buzz-remove" @if(empty($marqueeBuzzImage)) hidden @endif style="margin-top:.65rem;">Remove photo</button>
          <label for="rmq-buzz-image-href" style="margin-top:.85rem;">Or image URL / path</label>
          <input type="text" id="rmq-buzz-image-href" maxlength="2000" value="{{ $marqueeBuzzImageHref ?? '' }}" placeholder="https://… or /img/photo.jpg" inputmode="url" autocomplete="off">
          <p class="rmh-meta">Upload a file, or paste an https URL or a path that starts with /. A file wins if both are set.</p>
        </div>
      </div>
      <div class="rmh-toolbar" style="margin-top:.85rem;">
        <div class="rmh-field" style="flex:1 1 100%;">
          <label for="rmq-buzz-link">Button URL</label>
          <input type="text" id="rmq-buzz-link" maxlength="2000" value="{{ $marqueeBuzzLinkUrl ?? '' }}" placeholder="https://…" inputmode="url" autocomplete="off">
        </div>
        <div class="rmh-field" style="flex:1 1 16rem;">
          <label for="rmq-buzz-link-label">Button label</label>
          <input type="text" id="rmq-buzz-link-label" maxlength="80" value="{{ $marqueeBuzzLinkLabel ?? '' }}" placeholder="Button text">
        </div>
      </div>
      <p class="rmh-meta">The story stays text. The button shows on /romper-marquee only when both fields are filled.</p>
      <div class="rmh-actions" style="margin-top:.85rem;">
        <button type="button" class="rmh-btn rmh-btn-primary" id="rmq-save">Save to Marquee</button>
        <a class="rmh-btn rmh-btn-ghost" id="rmq-open" href="{{ url('/romper-marquee') }}" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;text-decoration:none;">Open Marquee</a>
      </div>
      <p class="rmh-meta">Publishes to <strong>/romper-marquee</strong> only. Lobby and email keep their own buzz.</p>
    </div>

    <div class="rmh-move-grid">
      <div class="rmh-move-card">
        <h3>Email setup</h3>
        <p>
          <a href="{{ route('email-custom') }}">Custom Email Preview</a>
          <span aria-hidden="true"> · </span>
          <a href="{{ route('email-sender.index') }}">Email Sender</a>
        </p>
      </div>
      <div class="rmh-move-card">
        <h3>Member access</h3>
        <p>
          <a href="{{ route('users.index') }}">User Accounts</a>
          <span aria-hidden="true"> · </span>
          <a href="{{ route('inmate-accounts.index') }}">Inmate Accounts</a>
        </p>
        <p style="margin-top:.35rem;">Free trial and extend on the user. Inmate Accounts is the profile: expiry, renew, and payment.</p>
      </div>
      <div class="rmh-move-card">
        <h3>Plays after they buy</h3>
        <p>
          <a href="https://www.picksite.com/picks" target="_blank" rel="noopener">Playbook</a>
        </p>
      </div>
      <div class="rmh-move-card">
        <h3>Sales</h3>
        <p>
          <a href="https://www.playbooksports.com/index_store.php" target="_blank" rel="noopener">Playbook store</a>
        </p>
      </div>
    </div>
  </div>

  <div class="rmh-page-panel" data-rmh-page-panel="email" role="tabpanel" hidden>
    <div
      class="rmh-card"
      data-rmq-email-send
      data-rmq-email-send-url="{{ url('/api/v1/romper-marquee/email/send') }}"
    >
      <div class="rmh-card-title">Send SDXperts Marquee email</div>
      <div class="rmh-email-grid">
        <div class="rmh-email-col">
          <div class="rmh-toolbar">
            <div class="rmh-field" style="flex:1 1 100%;">
              <label for="rmq-email-to">Recipients</label>
              <select id="rmq-email-to" class="rmh-email-to" data-rmq-email-to multiple aria-label="Recipients">
                @forelse(($emailContacts ?? []) as $contact)
                  <option value="{{ $contact->id }}">
                    {{ trim((string) ($contact->name ?? '')) !== '' ? $contact->name.' - '.$contact->email : $contact->email }}
                  </option>
                @empty
                @endforelse
              </select>
              @if(($emailContacts ?? collect())->isEmpty())
                <p class="rmh-meta">No recipients yet. Add them on <a href="{{ route('email-list.create') }}">Email List</a>.</p>
              @endif
            </div>
          </div>
          <div class="rmh-toolbar" style="margin-top:.85rem;">
            <div class="rmh-field" style="flex:1 1 100%;">
              <label for="rmq-email-subject">Subject</label>
              <input type="text" id="rmq-email-subject" data-rmq-email-subject maxlength="255" value="SportsData">
            </div>
          </div>
          <div class="rmh-actions" style="margin-top:.85rem;">
            <button type="button" class="rmh-btn rmh-btn-primary" data-rmq-email-send-btn>Send email</button>
          </div>
          <p class="rmh-meta">
            Same live snapshot as <a href="{{ url('/email-romper-marquee') }}" target="_blank" rel="noopener">/email-romper-marquee</a>.
            Recipients come from <a href="{{ route('email-list.index') }}">Email List</a>.
          </p>
        </div>
        <div class="rmh-email-col">
          <div class="rmh-email-preview-wrap is-loading" data-rmq-email-preview-wrap>
            <div class="rmh-email-preview-loading" data-rmq-email-loading aria-live="polite">
              <span class="rmh-email-preview-spinner" aria-hidden="true"></span>
              <span>Loading preview…</span>
            </div>
            <iframe
              class="rmh-email-preview"
              title="SDXperts Marquee email"
              data-rmq-email-preview
              data-src="{{ route('email-romper-marquee.preview') }}"
            ></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="rmi-modal" id="rmi-modal" aria-hidden="true">
  <div class="rmi-modal-card" role="dialog" aria-modal="true" aria-labelledby="rmi-modal-title">
    <h3 class="rmi-modal-title" id="rmi-modal-title">Add pick</h3>
    <form id="rmi-form" data-rmi-form>
      <input type="hidden" data-rmi-uuid>
      <div class="rmi-modal-grid">
        <div class="rmh-field">
          <label for="rmi-date">Date</label>
          <input type="date" id="rmi-date" data-rmi-field="game_date" required>
        </div>
        <div class="rmh-field">
          <label for="rmi-slot">Slot</label>
          <select id="rmi-slot" data-rmi-field="slot" required>
            <option value="F">F (Feature)</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
          </select>
        </div>
        <div class="rmh-field">
          <label for="rmi-capper">Capper</label>
          <input type="text" id="rmi-capper" data-rmi-field="capper" maxlength="120" placeholder="e.g. kevin">
        </div>
        <div class="rmh-field">
          <label for="rmi-play">Play</label>
          <input type="text" id="rmi-play" data-rmi-field="play" maxlength="255" placeholder="e.g. cubs und">
        </div>
        <div class="rmh-field">
          <label for="rmi-risk">Risk</label>
          <input type="number" step="0.01" id="rmi-risk" data-rmi-field="risk" required placeholder="-110">
        </div>
        <div class="rmh-field">
          <label for="rmi-potential">Potential</label>
          <input type="number" step="0.01" id="rmi-potential" data-rmi-field="potential" required placeholder="100">
        </div>
        <div class="rmh-field">
          <label for="rmi-actual">Actual (number)</label>
          <input type="number" step="0.01" id="rmi-actual" data-rmi-field="actual" placeholder="100 or -110">
        </div>
        <div class="rmh-field">
          <label for="rmi-note">Actual note</label>
          <input type="text" id="rmi-note" data-rmi-field="actual_note" maxlength="64" placeholder="rain / push / blank">
        </div>
      </div>
      <div class="rmi-modal-actions">
        <button type="button" class="rmh-btn rmh-btn-ghost" data-rmi-cancel>Cancel</button>
        <button type="submit" class="rmh-btn rmh-btn-primary">Save pick</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.rmhMarqueeHeroConfig = {
    selected: @json($selected),
    heroSlides: @json($heroSlides ?? []),
    updatedAt: @json($updatedAt),
    badge: @json($badge),
    body: @json($body),
    score: @json($score),
    autoCopy: @json($autoCopy),
    shuffleSlides: @json($shuffleSlides),
    buzzGreeting: @json($buzzGreeting ?? ''),
    buzzBody: @json($buzzBody ?? ''),
    candidatesUrl: @json(url('/api/v1/romper-lobby/marquee/hero-candidates')),
    heroesUrl: @json(url('/api/v1/romper-lobby/marquee/heroes')),
    buzzUrl: @json(url('/api/v1/romper-lobby/buzz')),
    focalPoints: @json(\App\Services\RomperLobby\RomperMarqueeContentService::FOCAL_POINTS),
    focalDefault: @json(\App\Services\RomperLobby\RomperMarqueeContentService::FOCAL_DEFAULT),
    fitModes: @json(\App\Services\RomperLobby\RomperMarqueeContentService::FIT_MODES),
    fitDefault: @json(\App\Services\RomperLobby\RomperMarqueeContentService::FIT_DEFAULT),
    csrfToken: @json(csrf_token()),
  };
  window.rmiIndicationsConfig = {
    baseUrl: @json(url('/api/v1/romper-lobby/marquee-indications')),
    csrfToken: @json(csrf_token()),
  };
  if (window.axios && window.rmhMarqueeHeroConfig.csrfToken) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = window.rmhMarqueeHeroConfig.csrfToken;
    window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    window.axios.defaults.headers.common['Accept'] = 'application/json';
  }
</script>
<script src="{{ asset('js/modules/romper-lobby/marquee-hero-settings.js') }}?v=12"></script>
<script src="{{ asset('js/modules/romper-lobby/marquee-indications.js') }}?v=1"></script>
<script src="{{ asset('js/modules/romper-marquee/featured-line.js') }}?v=1"></script>
<script src="{{ asset('js/modules/romper-marquee/email-send.js') }}?v=3"></script>
<script>
(function () {
  var tabsRoot = document.querySelector('[data-rmh-page-tabs]');
  var pageRoot = document.getElementById('rmh-root');
  if (!tabsRoot) return;
  var tabs = tabsRoot.querySelectorAll('[data-rmh-page-tab]');
  var panels = document.querySelectorAll('[data-rmh-page-panel]');
  function activate(id) {
    tabs.forEach(function (t) {
      var on = t.getAttribute('data-rmh-page-tab') === id;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    panels.forEach(function (p) {
      var on = p.getAttribute('data-rmh-page-panel') === id;
      p.classList.toggle('is-active', on);
      if (on) p.removeAttribute('hidden');
      else p.setAttribute('hidden', 'hidden');
    });
    if (pageRoot) {
      pageRoot.classList.toggle('is-photos-tab', id === 'photos');
    }
    document.dispatchEvent(new CustomEvent('rmh-tab', { detail: id }));
  }
  tabs.forEach(function (t) {
    t.addEventListener('click', function () {
      activate(t.getAttribute('data-rmh-page-tab'));
    });
  });
  var initialTab = new URLSearchParams(window.location.search).get('tab');
  if (initialTab && tabsRoot.querySelector('[data-rmh-page-tab="' + initialTab + '"]')) {
    activate(initialTab);
  }

  var marqueeSave = document.getElementById('rmq-save');
  var marqueeGreeting = document.getElementById('rmq-buzz-greeting');
  var marqueeBody = document.getElementById('rmq-buzz-body');
  var marqueeImage = document.getElementById('rmq-buzz-image');
  var marqueeImageHref = document.getElementById('rmq-buzz-image-href');
  var marqueeLink = document.getElementById('rmq-buzz-link');
  var marqueeLinkLabel = document.getElementById('rmq-buzz-link-label');
  var marqueePreview = document.getElementById('rmq-buzz-preview');
  var marqueeRemove = document.getElementById('rmq-buzz-remove');
  var marqueeBuzzUrl = @json(url('/api/v1/romper-marquee/buzz'));
  var removeImage = false;

  function showBuzzPreview(src) {
    if (!marqueePreview) return;
    if (src) {
      marqueePreview.src = src;
      marqueePreview.hidden = false;
      if (marqueeRemove) marqueeRemove.hidden = false;
    } else {
      marqueePreview.removeAttribute('src');
      marqueePreview.hidden = true;
      if (marqueeRemove) marqueeRemove.hidden = true;
    }
  }

  if (marqueeImage) {
    marqueeImage.addEventListener('change', function () {
      var file = marqueeImage.files && marqueeImage.files[0];
      removeImage = false;
      if (!file) return;
      var reader = new FileReader();
      reader.onload = function () { showBuzzPreview(String(reader.result || '')); };
      reader.readAsDataURL(file);
    });
  }
  if (marqueeRemove) {
    marqueeRemove.addEventListener('click', function () {
      removeImage = true;
      if (marqueeImage) marqueeImage.value = '';
      if (marqueeImageHref) marqueeImageHref.value = '';
      showBuzzPreview('');
    });
  }
  if (marqueeImageHref) {
    marqueeImageHref.addEventListener('input', function () {
      var href = String(marqueeImageHref.value || '').trim();
      var hasFile = marqueeImage && marqueeImage.files && marqueeImage.files[0];
      if (hasFile || href === '') return;
      removeImage = false;
      showBuzzPreview(href);
    });
  }

  if (marqueeSave) {
    marqueeSave.addEventListener('click', function () {
      var greeting = marqueeGreeting ? String(marqueeGreeting.value || '').trim() : '';
      var body = marqueeBody ? String(marqueeBody.value || '').trim() : '';
      if (!greeting && !body) {
        if (typeof Swal !== 'undefined') {
          Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Add a greeting or body.', showConfirmButton: false, timer: 2800 });
        }
        return;
      }
      var form = new FormData();
      form.append('buzz_greeting', greeting);
      form.append('buzz_body', body);
      form.append('remove_image', removeImage ? '1' : '0');
      form.append('image_href', marqueeImageHref ? String(marqueeImageHref.value || '').trim() : '');
      form.append('link_url', marqueeLink ? String(marqueeLink.value || '').trim() : '');
      form.append('link_label', marqueeLinkLabel ? String(marqueeLinkLabel.value || '').trim() : '');
      if (marqueeImage && marqueeImage.files && marqueeImage.files[0]) {
        form.append('image', marqueeImage.files[0]);
      }
      marqueeSave.disabled = true;
      marqueeSave.textContent = 'Saving…';
      axios.post(marqueeBuzzUrl, form).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Buzz save failed');
        }
        var data = res.data.data || {};
        if (marqueeGreeting && data.greeting != null) marqueeGreeting.value = data.greeting;
        if (marqueeBody && data.body != null) marqueeBody.value = data.body;
        removeImage = false;
        if (marqueeImage) marqueeImage.value = '';
        if (marqueeImageHref && data.image_href != null) marqueeImageHref.value = data.image_href;
        if (marqueeLink && data.link_url != null) marqueeLink.value = data.link_url;
        if (marqueeLinkLabel && data.link_label != null) marqueeLinkLabel.value = data.link_label;
        showBuzzPreview(data.image_url || '');
        if (typeof Swal !== 'undefined') {
          Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Saved to Romper Marquee', showConfirmButton: false, timer: 2200 });
        }
      }).catch(function (err) {
        var msg = (err.response && err.response.data && err.response.data.message) || err.message || 'Unable to save';
        if (typeof Swal !== 'undefined') {
          Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 3200 });
        }
      }).finally(function () {
        marqueeSave.disabled = false;
        marqueeSave.textContent = 'Save to Marquee';
      });
    });
  }
})();
</script>
@endpush
