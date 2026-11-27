{{-- Split: left = What's Buzzing; right = title + photo + tease/Read More --}}
@php
  $marquee = $marquee ?? [];
  $buzz = $buzz ?? null;
  $resolved = app(\App\Services\RomperLobby\RomperMarqueeContentService::class)->resolveLobbyHeroSlides($marquee);
  $heroSlides = $resolved['slides'] ?? [];
  $shuffleSlides = (bool) ($resolved['shuffle'] ?? false);
  $slideCount = count($heroSlides);
  $first = $heroSlides[0] ?? null;
  $firstHasMore = false;
  if ($first) {
    $firstHasMore = ($first['caption'] ?? '') !== '' && ($first['caption'] ?? '') !== ($first['tease'] ?? '');
    if (! $firstHasMore && ($first['caption'] ?? '') !== '') {
      $firstHasMore = mb_strlen((string) $first['caption']) > mb_strlen((string) ($first['tease'] ?? ''));
    }
  }
@endphp
<div
  class="rr-marquee rr-marquee--split"
  data-rr-marquee-root
  data-rr-marquee-shuffle="{{ $shuffleSlides ? '1' : '0' }}"
  data-rr-marquee-count="{{ $slideCount }}"
>
  <div class="rr-marquee-left">
    @if(is_array($buzz))
      @include('pages.romper-lobby.partials.romper-lobby-buzz-embed', [
        'buzz' => $buzz,
        'heroSlides' => $heroSlides,
      ])
    @endif
  </div>

  <div class="rr-marquee-right">
    <h3 class="rr-marquee-headline rr-marquee-headline--right" data-rr-marquee-headline-live>{{ $first['headline'] ?? 'LIVE MARQUEE' }}</h3>
    <div class="rr-marquee-panels">
      @foreach($heroSlides as $idx => $slide)
        @php
          $hasMore = ($slide['caption'] ?? '') !== '' && ($slide['caption'] ?? '') !== ($slide['tease'] ?? '');
          if (! $hasMore && ($slide['caption'] ?? '') !== '') {
            $hasMore = mb_strlen((string) $slide['caption']) > mb_strlen((string) ($slide['tease'] ?? ''));
          }
        @endphp
        <div
          class="rr-marquee-photo-panel{{ $idx === 0 ? ' is-active' : '' }}"
          data-rr-marquee-panel
          data-rr-slide-index="{{ $idx }}"
          data-rr-slide-headline="{{ e($slide['headline'] ?? '') }}"
          data-rr-slide-tease="{{ e($slide['tease'] ?? '') }}"
          data-rr-slide-caption="{{ e($slide['caption'] ?? '') }}"
          data-rr-slide-has-more="{{ $hasMore ? '1' : '0' }}"
          @if($idx !== 0) hidden @endif
        >
          <div class="rr-marquee-media">
            <img
              src="{{ $slide['url'] }}"
              alt="{{ $slide['headline'] }}"
              class="rr-marquee-panel-img"
              style="object-fit:{{ $slide['fit'] ?? 'contain' }};object-position:{{ $slide['focal'] ?? 'center' }};"
              loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
            >
          </div>
        </div>
      @endforeach
    </div>
    @if($slideCount > 1)
      <div class="rr-marquee-dots rr-marquee-dots--split" role="group" aria-label="Marquee slides">
        @foreach($heroSlides as $idx => $slide)
          <button
            type="button"
            class="rr-marquee-dot{{ $idx === 0 ? ' is-active' : '' }}"
            data-rr-marquee-dot="{{ $idx }}"
            aria-label="Slide {{ $idx + 1 }}"
          ></button>
        @endforeach
      </div>
    @endif
    @php
      $firstHasCopy = $first && (($first['tease'] ?? '') !== '' || ($first['caption'] ?? '') !== '');
    @endphp
    <div class="rr-marquee-copy rr-marquee-copy--live" data-rr-marquee-copy-live @if(! $firstHasCopy) hidden @endif>
      <p class="rr-marquee-blurb">
        <span data-rr-marquee-tease @if(! $first || ($first['tease'] ?? '') === '') hidden @endif>{{ $first['tease'] ?? '' }}</span><span data-rr-marquee-full @if(! $first || ($first['caption'] ?? '') === '' || $firstHasMore) hidden @endif>{{ $first['caption'] ?? '' }}</span>
        <button type="button" class="rr-marquee-readmore" data-rr-marquee-readmore aria-expanded="false" @if(! $firstHasMore) hidden @endif>Read More</button>
      </p>
    </div>
  </div>
</div>
