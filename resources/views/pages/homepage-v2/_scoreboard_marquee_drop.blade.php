{{-- Scoreboard Marquee Drop — 0:08 frost → panel unfurls under Today's Games --}}
@php
  $L = $lobby ?? [];
  $marquee = $L['marquee_ui'] ?? [];
  $fallbackBody = \App\Support\RomperLobby\LobbyText::plain($marquee['body'] ?? '');
  $heroSlidesRaw = $marquee['hero_slides'] ?? [];
  if (! is_array($heroSlidesRaw) || $heroSlidesRaw === []) {
    $heroImagesRaw = $marquee['hero_images'] ?? [];
    if (! is_array($heroImagesRaw) || $heroImagesRaw === []) {
      $heroImagesRaw = [($marquee['hero_image'] ?? 'img/romper-lobby/marquee-hero.jpg')];
    }
    $heroSlidesRaw = collect($heroImagesRaw)->map(function ($src) {
      return ['url' => $src, 'caption' => ''];
    })->all();
  }
  $marqueeContent = app(\App\Services\RomperLobby\RomperMarqueeContentService::class);
  $mqSlides = collect($heroSlidesRaw)->map(function ($slide) use ($fallbackBody, $marqueeContent) {
    $src = is_array($slide) ? trim((string) ($slide['url'] ?? '')) : trim((string) $slide);
    if ($src === '') {
      return null;
    }
    $url = preg_match('#^https?://#i', $src) ? $src : asset(ltrim($src, '/'));
    $caption = is_array($slide) ? \App\Support\RomperLobby\LobbyText::plain($slide['caption'] ?? '') : '';
    if ($caption === '') {
      $caption = $fallbackBody;
    }

    return [
      'url' => $url,
      'caption' => $caption,
      'focal' => $marqueeContent->sanitizeFocal(is_array($slide) ? ($slide['focal'] ?? null) : null),
      'fit' => $marqueeContent->sanitizeFit(is_array($slide) ? ($slide['fit'] ?? null) : null),
    ];
  })->filter()->values()->all();
  if ($mqSlides === []) {
    $mqSlides = [[
      'url' => asset('img/romper-lobby/marquee-hero.jpg'),
      'caption' => $fallbackBody,
      'focal' => \App\Services\RomperLobby\RomperMarqueeContentService::FOCAL_DEFAULT,
      'fit' => \App\Services\RomperLobby\RomperMarqueeContentService::FIT_DEFAULT,
    ]];
  }
  $mqHeadline = \App\Support\RomperLobby\LobbyText::plain($marquee['score'] ?? '') ?: 'LIVE MARQUEE';
  $mqBadge = \App\Support\RomperLobby\LobbyText::plain($marquee['badge'] ?? '');
  $mqBody = $mqSlides[0]['caption'] ?? $fallbackBody;
  $mqLogo = asset('img/SportsData.png');
@endphp

<div
  class="hv2-mq-drop"
  data-hv2-mq-drop
  data-hv2-mq-seconds="8"
>
  {{-- Frost visible by default; JS hides it when session already saw the ceremony. --}}
  <div class="hv2-mq-drop__frost" data-hv2-mq-frost role="status">
    <button type="button" class="hv2-mq-drop__frost-skip" data-hv2-mq-skip aria-label="Skip countdown and open Sports Marquee">
      Skip
    </button>
    <div class="hv2-mq-drop__frost-inner">
      <img
        class="hv2-mq-drop__logo"
        src="{{ $mqLogo }}"
        alt=""
        width="88"
        height="88"
        loading="eager"
        decoding="async"
      >
      <p class="hv2-mq-drop__clock" data-hv2-mq-clock aria-live="polite">0:08</p>
      <p class="hv2-mq-drop__frost-label">Sports Marquee</p>
      <p class="hv2-mq-drop__frost-hint">Backcourt clock · dropping soon</p>
    </div>
  </div>

  <button
    type="button"
    class="hv2-mq-drop__handle"
    data-hv2-mq-open
    aria-expanded="false"
    aria-controls="hv2-mq-drop-panel"
    hidden
  >
    <span class="hv2-mq-drop__handle-label">Sports Marquee</span>
    <span class="hv2-mq-drop__handle-hint" aria-hidden="true">Open</span>
  </button>

  <div
    id="hv2-mq-drop-panel"
    class="hv2-mq-drop__panel"
    data-hv2-mq-panel
    role="region"
    aria-label="Sports Marquee"
    hidden
  >
    <div class="hv2-mq-drop__panel-head">
      <div class="hv2-mq-drop__panel-title">
        <span class="hv2-mq-drop__panel-kicker">Sports Marquee</span>
        @if($mqBadge !== '')
          <span class="hv2-mq-drop__badge">{{ $mqBadge }}</span>
        @endif
      </div>
      <button
        type="button"
        class="hv2-mq-drop__close"
        data-hv2-mq-close
        aria-label="Close Sports Marquee"
      >
        <span aria-hidden="true">&times;</span>
      </button>
    </div>

    <div class="hv2-mq-drop__panel-body">
      <div class="hv2-mq-drop__copy">
        <h3 class="hv2-mq-drop__headline">{{ $mqHeadline }}</h3>
        @if($mqBody !== '')
          <p class="hv2-mq-drop__body" data-hv2-mq-body>{{ $mqBody }}</p>
        @endif
        <a class="hv2-mq-drop__link" href="{{ url('romper-lobby') }}">Open Lobby</a>
      </div>

      <div
        class="hv2-mq-drop__media"
        @if(count($mqSlides) > 1) data-hv2-mq-carousel @endif
      >
        @if(count($mqSlides) > 1)
          <div class="hv2-mq-drop__slides">
            @foreach($mqSlides as $idx => $slide)
              <img
                class="hv2-mq-drop__slide{{ $idx === 0 ? ' is-active' : '' }}"
                src="{{ $slide['url'] }}"
                alt="{{ $mqHeadline }}"
                data-hv2-mq-caption="{{ e($slide['caption'] ?? '') }}"
                style="object-fit:{{ $slide['fit'] ?? 'contain' }};object-position:{{ $slide['focal'] ?? 'center' }};"
                loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
              >
            @endforeach
          </div>
          <div class="hv2-mq-drop__dots" aria-hidden="true">
            @foreach($mqSlides as $idx => $slide)
              <button
                type="button"
                class="hv2-mq-drop__dot{{ $idx === 0 ? ' is-active' : '' }}"
                data-hv2-mq-dot="{{ $idx }}"
                aria-label="Slide {{ $idx + 1 }}"
              ></button>
            @endforeach
          </div>
        @else
          <img
            class="hv2-mq-drop__slide is-active"
            src="{{ $mqSlides[0]['url'] }}"
            alt="{{ $mqHeadline }}"
            style="object-fit:{{ $mqSlides[0]['fit'] ?? 'contain' }};object-position:{{ $mqSlides[0]['focal'] ?? 'center' }};"
            loading="eager"
          >
        @endif
        <p class="hv2-mq-drop__caption">{{ $mqHeadline }}</p>
      </div>
    </div>
  </div>
</div>
