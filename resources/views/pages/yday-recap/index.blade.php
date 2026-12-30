@extends('layouts.default')

@section('seo_title', 'Yday Results | SportsData Odds')

@section('content')
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: 1 }}">

<main class="ydr" data-ydr data-api="{{ route('api.v1.yday-recap.show', [], false) }}">
  <div class="ydr-wrap">
    <header class="ydr-head">
      <p class="ydr-kicker">Results Center</p>
      <h1 class="ydr-title">Yday Results</h1>
    </header>

    <div class="ydr-body" data-ydr-body aria-live="polite">
      @include('pages.yday-recap._content', ['recap' => $recap])
    </div>
  </div>
</main>
@endsection

@section('pagescript')
<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/modules/yday-recap/recap.js') }}?v=1"></script>
@endsection
