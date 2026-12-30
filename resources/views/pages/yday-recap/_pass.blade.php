<article class="ydr-pass{{ $plan['featured'] ? ' is-featured' : '' }}">
  <div class="ydr-pass-head">
    <div>
      <h3 class="ydr-pass-name">{{ $plan['name'] }}</h3>
      <p class="ydr-muted">{{ $plan['tagline'] }}</p>
    </div>
    <p class="ydr-price">{{ $plan['price'] }}<span>/{{ $plan['interval'] }}</span></p>
  </div>
  @if($plan['features'])
    <ul class="ydr-features">
      @foreach($plan['features'] as $feature)
        <li>{{ $feature }}</li>
      @endforeach
    </ul>
  @endif
  <a class="ydr-btn{{ $plan['featured'] ? '' : ' ydr-btn--ghost' }}" href="{{ $plan['url'] }}"
     aria-label="Get today's pass: {{ $plan['name'] }}, {{ $plan['price'] }}">Get today's pass</a>
</article>
