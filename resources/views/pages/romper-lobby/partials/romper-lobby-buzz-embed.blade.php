{{-- Nested What's Buzzing inside Sports Marquee left column --}}
@php
  $buzz = $buzz ?? [];
  $heroSlides = is_array($heroSlides ?? null) ? $heroSlides : [];
  $bodyPlain = \App\Support\RomperLobby\LobbyText::plain($buzz['body'] ?? '');
  $bodyParas = preg_split("/\n\s*\n/", trim($bodyPlain)) ?: [];
  $bodyParas = array_values(array_filter(array_map('trim', $bodyParas), static fn ($p) => $p !== ''));
  // Show every Lobby body paragraph (like before). Extra slide slots fall back to tease/caption.
  $stories = [];
  $slotCount = max(count($heroSlides), count($bodyParas));
  if ($slotCount > 0) {
      for ($idx = 0; $idx < $slotCount; $idx++) {
          $text = $bodyParas[$idx] ?? '';
          if ($text === '' && isset($heroSlides[$idx]) && is_array($heroSlides[$idx])) {
              $text = trim((string) ($heroSlides[$idx]['tease'] ?? ''));
              if ($text === '') {
                  $text = trim((string) ($heroSlides[$idx]['caption'] ?? ''));
              }
          }
          $stories[] = $text;
      }
  } elseif ($bodyPlain !== '') {
      $stories = [$bodyPlain];
  }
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
        <div class="rr-buzz-body" data-rr-buzz-stories>
          @forelse($stories as $idx => $story)
            <p
              class="rr-buzz-story{{ $idx === 0 ? ' is-active' : '' }}"
              data-rr-buzz-story="{{ $idx }}"
            >{{ $story }}</p>
          @empty
            {{-- keep empty body slot so layout holds --}}
          @endforelse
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
