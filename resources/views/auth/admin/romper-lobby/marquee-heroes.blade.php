@extends('auth.layouts')

@section('content')
@php
  $selected = $selected ?? [];
  $updatedAt = $updatedAt ?? null;
  $badge = $badge ?? '';
  $body = $body ?? '';
  $score = $score ?? '';
  $autoCopy = (bool) ($autoCopy ?? true);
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
    min-height: 84px;
    resize: vertical;
    font-family: Georgia,'Times New Roman',serif;
    font-weight: 400;
    line-height: 1.4;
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
  .rmh-selected {
    display: flex;
    flex-wrap: wrap;
    gap: .65rem;
  }
  .rmh-selected-empty {
    color: #94a3b8;
    font-size: .9rem;
    margin: 0;
  }
  .rmh-chip {
    position: relative;
    width: 96px;
    border-radius: 10px;
    overflow: hidden;
    border: 2px solid #ff6b2c;
    background: #0b2545;
  }
  .rmh-chip img {
    display: block;
    width: 100%;
    height: 72px;
    object-fit: cover;
  }
  .rmh-chip-remove {
    position: absolute;
    top: 4px;
    right: 4px;
    width: 22px;
    height: 22px;
    border: 0;
    border-radius: 999px;
    background: rgba(0,0,0,.65);
    color: #fff;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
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
  @media (max-width: 560px) {
    .rmh-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .65rem; }
    .rmh-card-photo { min-height: 170px; }
    .rmh-card-photo img { height: 100px; }
  }
</style>

<div class="admin-page-header rmh-header">
  <div class="container-fluid px-3 px-md-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home.settings') }}">Settings</a></li>
        <li class="breadcrumb-item active" aria-current="page">Marquee Photos</li>
      </ol>
    </nav>
    <h1>Romper Lobby · Marquee Photos</h1>
    <p class="admin-page-header-sub">
      Customize the Sports Marquee red band + score, and pick carousel photos for <code>/romper-lobby</code>.
    </p>
  </div>
</div>

<div class="container-fluid px-3 px-md-4 pb-5"
  id="rmh-root"
  data-candidates-url="{{ url('/api/v1/romper-lobby/marquee/hero-candidates') }}"
  data-heroes-url="{{ url('/api/v1/romper-lobby/marquee/heroes') }}"
  data-selected='@json($selected)'
>
  <div class="rmh-card">
    <div class="rmh-card-title">Sports Marquee copy</div>
    <div class="rmh-toolbar">
      <div class="rmh-field" style="flex:1 1 240px;">
        <label for="rmh-badge">Red band (top)</label>
        <input type="text" id="rmh-badge" data-rmh-badge maxlength="160" value="{{ $badge }}" placeholder="e.g. Rocketman Pirates Implode">
      </div>
      <div class="rmh-field" style="flex:1 1 240px;">
        <label for="rmh-score">Score line (bottom)</label>
        <input type="text" id="rmh-score" data-rmh-score maxlength="160" value="{{ $score }}" placeholder="e.g. Reds Win 8-7">
      </div>
    </div>
    <div class="rmh-toolbar" style="margin-top:.85rem;">
      <div class="rmh-field" style="flex:1 1 100%;">
        <label for="rmh-body">Middle blurb (serif)</label>
        <textarea id="rmh-body" data-rmh-body maxlength="400" rows="3" placeholder="e.g. Fever Fuels Storms Ire winning by 10…">{{ $body }}</textarea>
      </div>
    </div>
    <div class="rmh-toolbar" style="margin-top:.85rem;align-items:center;">
      <label class="rmh-auto-toggle" for="rmh-auto-copy">
        <input type="checkbox" id="rmh-auto-copy" data-rmh-auto-copy {{ $autoCopy ? 'checked' : '' }}>
        <span>Auto-fill from ESPN (last night’s headlines / finals)</span>
      </label>
      <div class="rmh-actions">
        <button type="button" class="rmh-btn rmh-btn-ghost" data-rmh-fill-auto>Preview auto fill</button>
      </div>
    </div>
    <p class="rmh-meta">
      Tip: tap a <strong>game pill</strong> to fill the score line, or tap <strong>Use as band</strong> on a photo to fill the red band.
      Uncheck auto if you want your custom text to stick on the lobby.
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
        <button type="button" class="rmh-btn rmh-btn-primary" data-rmh-save>Save to Lobby 💥</button>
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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.rmhMarqueeHeroConfig = {
    selected: @json($selected),
    updatedAt: @json($updatedAt),
    badge: @json($badge),
    body: @json($body),
    score: @json($score),
    autoCopy: @json($autoCopy),
    candidatesUrl: @json(url('/api/v1/romper-lobby/marquee/hero-candidates')),
    heroesUrl: @json(url('/api/v1/romper-lobby/marquee/heroes')),
    csrfToken: @json(csrf_token()),
  };
  if (window.axios && window.rmhMarqueeHeroConfig.csrfToken) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = window.rmhMarqueeHeroConfig.csrfToken;
    window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    window.axios.defaults.headers.common['Accept'] = 'application/json';
  }
</script>
<script src="{{ asset('js/modules/romper-lobby/marquee-hero-settings.js') }}?v=4"></script>
@endpush
