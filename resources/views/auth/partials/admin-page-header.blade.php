{{--
  Unified admin page header (2mins from 4D style).

  @param string $title
  @param string|null $subtitle
  @param array $crumbs  list of ['label' => string, 'url' => ?string]
  @param string|null $variant  e.g. 'light' for neutral SaaS header
--}}
@php
  $title = $title ?? 'Page';
  $subtitle = $subtitle ?? null;
  $variant = $variant ?? null;
  $crumbs = $crumbs ?? [
      ['label' => 'Dashboard', 'url' => route('dashboard')],
      ['label' => $title],
  ];
  $last = count($crumbs) - 1;
@endphp
<div class="admin-page-header{{ $variant ? ' is-' . $variant : '' }}">
  <div class="container-fluid px-3 px-md-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        @foreach($crumbs as $i => $crumb)
          @if($i < $last && !empty($crumb['url']))
            <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
          @else
            <li class="breadcrumb-item active" aria-current="page">{{ $crumb['label'] }}</li>
          @endif
        @endforeach
      </ol>
    </nav>
    <h1>{!! $titleHtml ?? e($title) !!}</h1>
    @if(!empty($subtitle))
      <p class="admin-page-header-sub">{{ $subtitle }}</p>
    @endif
  </div>
</div>
