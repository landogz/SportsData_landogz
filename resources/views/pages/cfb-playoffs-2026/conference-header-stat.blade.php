<div class="cfb-conf-banner__stat">
    <span>{{ $label }}</span>
    @if ($isGuest)
        <a href="{{ $loginUrl }}" class="cfb-conf-banner__lock" data-cfb-lock-stat="{{ $label }}" aria-label="Login to view {{ $label }}">🔒</a>
    @else
        <strong>{{ $value ?? '—' }}</strong>
    @endif
</div>
