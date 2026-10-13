{{-- Nested What's Buzzing inside Sports Marquee left column --}}
@php
  $buzz = $buzz ?? [];
@endphp
<div class="rr-buzz-nest">
  <div class="rr-buzz-nest-label">What's Buzzing</div>
  <div class="rr-buzz">
    <div class="rr-buzz-item">
      <span class="rr-dot" aria-hidden="true"></span>
      <div class="rr-buzz-copy">
        @if(!empty($buzz['greeting']))
          <p class="rr-buzz-greeting">
            {{ \App\Support\RomperLobby\LobbyText::plain($buzz['greeting']) }}
          </p>
        @endif
        <div class="rr-buzz-body">
          {!! nl2br(e(\App\Support\RomperLobby\LobbyText::plain($buzz['body'] ?? ''))) !!}
        </div>
      </div>
      @if(!empty($buzz['icon']))
        <span class="rr-buzz-mark" aria-hidden="true">{{ $buzz['icon'] }}</span>
      @endif
    </div>
    <div class="rr-buzz-foot rr-buzz-foot--solo">
      <span class="rr-buzz-meta">{{ $buzz['ticker_left'] ?? 'Real-Time Overview' }}</span>
    </div>
  </div>
</div>
