@php
    $statAttr = $statAttr ?? null;
    $valueAttr = $statAttr ? ' data-cfb-stat-' . $statAttr : '';
@endphp
<div class="cfb-conf-banner__stat">
    <span>{{ $label }}</span>
    @if ($isGuest)
        <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" data-cfb-lock-stat="{{ $label }}" aria-label="Login to view {{ $label }}">🔒</a>
    @else
        <strong{!! $valueAttr !!}>{{ $value ?? '—' }}</strong>
    @endif
</div>
