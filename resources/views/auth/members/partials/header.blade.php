@php
  $mcTitle = $mcTitle ?? 'Member Center';
  $mcSubtitle = $mcSubtitle ?? null;
  $mcCrumbs = $mcCrumbs ?? [
      ['label' => 'Member Center', 'url' => route('member')],
      ['label' => $mcTitle],
  ];
  $last = count($mcCrumbs) - 1;
  $mcNav = [
      ['label' => 'Dashboard', 'route' => 'member', 'icon' => 'bi-speedometer2'],
      ['label' => 'Profile', 'route' => 'memberprofile', 'icon' => 'bi-person'],
      ['label' => 'Subscriptions', 'route' => 'subscriptions', 'icon' => 'bi-journal-check'],
      ['label' => 'Orders', 'route' => 'orders', 'icon' => 'bi-cart'],
      ['label' => 'Cards', 'route' => 'memberships', 'icon' => 'bi-credit-card'],
      ['label' => 'Promo', 'route' => 'promo', 'icon' => 'bi-megaphone'],
      ['label' => 'Tokens', 'route' => 'token', 'icon' => 'bi-gift'],
  ];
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
    <nav class="mc-subnav" aria-label="Member Center sections">
      @foreach($mcNav as $item)
        <a href="{{ route($item['route']) }}"
           class="{{ request()->routeIs($item['route']) ? 'is-active' : '' }}"
           @if(request()->routeIs($item['route'])) aria-current="page" @endif>
          <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
          {{ $item['label'] }}
        </a>
      @endforeach
    </nav>
  </div>
</div>
