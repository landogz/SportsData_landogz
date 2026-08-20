@extends('auth.layouts')

@section('content')
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v=cfb-top24-7">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<div class="container-fluid">
  <div class="page-header">
    <div class="p-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('cbfgames.index') }}">Home</a></li>
          <li class="breadcrumb-item active">TOP 24</li>
        </ol>
      </nav>
      <h1>CFB TOP 24</h1>
      <div class="cfb-picker-year-row">
        <label for="cfb-top24-year">Year</label>
        <select id="cfb-top24-year" class="cfb-picker-year" aria-label="Season year"></select>
        <button type="button" id="cfb-top24-default-year" class="cfb-picker-year-default">Set as default</button>
      </div>
      <p id="cfb-top24-status"></p>
    </div>
  </div>

  <div id="cfb-top24-root" class="cfb-picker-board">
    <p class="cfb-picker-muted">Loading roster…</p>
  </div>

  <div class="cfb-picker-actions">
    <button type="button" id="cfb-top24-save" class="cfb-picker-save">Save Top 24</button>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
  window.CFB_TOP24_ADMIN = {
    getUrl: @json(url('/api/v1/cfb-playoffs-2026/top24')),
    putUrl: @json(url('/api/v1/cfb-playoffs-2026/top24')),
    activeYearUrl: @json(url('/api/v1/cfb-playoffs-2026/top24/active-year')),
  };
</script>
<script src="{{ asset('js/modules/cfb-playoffs/top-24-admin.js') }}?v=10"></script>
@endpush
