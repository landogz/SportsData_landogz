@extends('auth.layouts')

@section('content')
@php
  $page = $page ?? [];
  $today = now('America/New_York')->format('Y-m-d');
@endphp

<style>
  .bobo-header {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    color: #fff;
    padding: 1.5rem 0;
    margin-bottom: 1.5rem;
    border-radius: 0 0 16px 16px;
    border-left: 4px solid #f59e0b;
  }
  .bobo-header h1 {
    font-size: clamp(1.35rem, 2.5vw, 1.75rem);
    font-weight: 700;
    margin: 0;
  }
  .bobo-header .breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0 0 0.5rem;
    font-size: 0.8rem;
  }
  .bobo-header .breadcrumb-item a { color: rgba(255,255,255,.7); text-decoration: none; }
  .bobo-header .breadcrumb-item.active { color: #fff; }
  .bobo-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
    padding: 1.35rem 1.5rem;
    margin-bottom: 1.25rem;
  }
  .bobo-card-title {
    font-weight: 700;
    font-size: 0.78rem;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: .75rem;
  }
  .bobo-sport-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 88px;
    padding: .55rem 1rem;
    margin: .2rem;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    color: #475569;
    font-weight: 700;
    font-size: .85rem;
    cursor: pointer;
  }
  .bobo-sport-btn.active {
    background: #0f172a;
    border-color: #0f172a;
    color: #fff;
  }
  .bobo-date-wrap {
    display: flex;
    align-items: center;
    gap: .75rem;
    padding: .85rem 1.1rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
  }
  .bobo-date-wrap input[type="date"] {
    border: 0;
    background: transparent;
    font-size: 1.05rem;
    font-weight: 600;
    color: #1e293b;
    flex: 1;
    min-width: 0;
  }
  .bobo-date-wrap input[type="date"]:focus { outline: none; }
  .bobo-quick-date {
    padding: .35rem .7rem;
    font-size: .8rem;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
  }
  .bobo-quick-date.active {
    background: #fffbeb;
    border-color: #f59e0b;
    color: #b45309;
  }
  .bobo-check {
    display: flex;
    align-items: center;
    gap: .55rem;
    padding: .7rem .9rem;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #f8fafc;
    margin-bottom: .5rem;
    cursor: pointer;
  }
  .bobo-check input { width: 1.05rem; height: 1.05rem; }
  .bobo-check span { font-weight: 600; color: #334155; }
  .bobo-btn-generate {
    padding: .75rem 1.5rem;
    font-size: 1rem;
    font-weight: 700;
    border-radius: 12px;
    background: #f59e0b;
    border: 1px solid #f59e0b;
    color: #111;
    box-shadow: 0 4px 14px rgba(245, 158, 11, .35);
  }
  .bobo-btn-generate:disabled { opacity: .65; cursor: not-allowed; }
  .bobo-output-card { border-top: 3px solid #f59e0b; }
  .bobo-output-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    margin-bottom: .75rem;
  }
  .bobo-output-pre {
    max-height: 70vh;
    font-size: .95rem;
    line-height: 1.5;
    white-space: pre;
    font-family: ui-monospace, SFMono-Regular, "SF Mono", Menlo, Consolas, monospace;
    background: #0d1117;
    color: #e6edf3;
    border: 1px solid #30363d;
    border-radius: 12px;
    padding: 1.25rem 1.5rem;
    margin: 0;
    overflow: auto;
  }
  .bobo-empty { display: none; }
  .bobo-empty.is-visible { display: block; }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<div class="admin-page-header bobo-header">
  <div class="container-fluid px-3 px-md-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('home.settings') }}">Settings</a></li>
        <li class="breadcrumb-item active" aria-current="page">BOBO's</li>
      </ol>
    </nav>
    <h1><i class="bi bi-stars me-2"></i>{{ $page['title'] ?? "BOBO's" }}</h1>
  </div>
</div>

<div class="container-fluid px-3 px-md-4 pb-4">
  <div class="row g-3">
    <div class="col-12 col-lg-4">
      <div class="bobo-card">
        <div class="bobo-card-title">Game</div>
        <div id="bobo-sport-group">
          @php
            $sportsCfg = $page['sports'] ?? [];
            $sportOrder = ['WNBA', 'NBA', 'NFL'];
            $first = true;
          @endphp
          @foreach ($sportOrder as $sportKey)
            @if (isset($sportsCfg[$sportKey]))
              <button type="button"
                class="bobo-sport-btn{{ $first ? ' active' : '' }}"
                data-sport="{{ $sportKey }}">{{ $sportsCfg[$sportKey]['label'] ?? $sportKey }}</button>
              @php $first = false; @endphp
            @endif
          @endforeach
        </div>
      </div>

      <div class="bobo-card">
        <div class="bobo-card-title">Date</div>
        <div class="bobo-date-wrap mb-2">
          <i class="bi bi-calendar3"></i>
          <input type="date" id="bobo-date" value="{{ $today }}" aria-label="Search date">
        </div>
        <div class="d-flex flex-wrap gap-1">
          <button type="button" class="bobo-quick-date active" data-offset="0">Today</button>
          <button type="button" class="bobo-quick-date" data-offset="1">Tomorrow</button>
          <button type="button" class="bobo-quick-date" data-offset="-1">Yesterday</button>
        </div>
      </div>

      <div class="bobo-card">
        <div class="bobo-card-title">Markets</div>
        <div id="bobo-markets"></div>
        <button type="button" id="bobo-generate" class="btn bobo-btn-generate w-100 mt-2">
          <i class="bi bi-play-fill me-1"></i>Generate Board
        </button>
      </div>
    </div>

    <div class="col-12 col-lg-8">
      <div class="bobo-card bobo-output-card">
        <div class="bobo-output-header">
          <div class="bobo-card-title mb-0">Output</div>
          <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-light border" id="bobo-copy" disabled>
              <i class="bi bi-clipboard me-1"></i>Copy
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="bobo-download" disabled>
              <i class="bi bi-download me-1"></i>Download
            </button>
          </div>
        </div>
        <div id="bobo-empty" class="bobo-empty is-visible text-muted">
          Select a game, date, and market, then generate the board.
        </div>
        <pre id="bobo-output" class="bobo-output-pre d-none"></pre>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.BoboConfig = {
    generateUrl: @json(url('/api/v1/bobos/generate')),
    downloadUrl: @json(url('/api/v1/bobos/download')),
    csrfToken: @json(csrf_token()),
    sports: @json($page['sports'] ?? []),
  };
</script>
<script src="{{ asset('js/modules/bobo/bobo-board.js') }}?v=3"></script>
@endpush
