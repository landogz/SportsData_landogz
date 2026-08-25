@php
  $mcTitle = $mcTitle ?? 'Member Center';
  $mcSubtitle = $mcSubtitle ?? null;
  $mcCrumbs = $mcCrumbs ?? [
      ['label' => 'Member Center', 'url' => route('member')],
      ['label' => $mcTitle],
  ];
  $last = count($mcCrumbs) - 1;
@endphp
<div class="mc-hero">
  <div class="container-fluid px-3 px-md-4">
    <nav aria-label="breadcrumb">
      <ol class="mc-crumb">
        @foreach($mcCrumbs as $i => $crumb)
          @if($i < $last && !empty($crumb['url']))
            <li><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a> <span aria-hidden="true">/</span></li>
          @else
            <li class="active" aria-current="page">{{ $crumb['label'] }}</li>
          @endif
        @endforeach
      </ol>
    </nav>
    <h1>{{ $mcTitle }}</h1>
    @if(!empty($mcSubtitle))
      <p>{{ $mcSubtitle }}</p>
    @endif
  </div>
</div>
