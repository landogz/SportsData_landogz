{{-- Spotlight pick marquee card (Featured Marquee section) --}}
@php
  $featured = is_array($featured ?? null) ? $featured : [];
  $teamLogoSrc = $teamLogoSrc ?? static function (string $logo): string {
    $logo = trim($logo);
    if ($logo === '') {
      return asset('img/nbalogo/noimage.png');
    }
    if (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://')) {
      return $logo;
    }

    return asset(ltrim($logo, '/'));
  };
  $featuredName = trim((string) ($featured['name'] ?? 'Featured'));
  $featuredPhoto = trim((string) ($featured['photo'] ?? ''));
  $featuredUrl = trim((string) ($featured['url'] ?? '#'));
  $featuredHasLink = $featuredUrl !== '' && $featuredUrl !== '#';
  $featuredPhotoSrc = '';
  if ($featuredPhoto !== '') {
    $featuredPhotoSrc = str_starts_with($featuredPhoto, 'http://') || str_starts_with($featuredPhoto, 'https://')
      ? $featuredPhoto
      : asset(ltrim($featuredPhoto, '/'));
  }
  $away = is_array($featured['away'] ?? null) ? $featured['away'] : [];
  $home = is_array($featured['home'] ?? null) ? $featured['home'] : [];
  $awayName = trim((string) ($away['name'] ?? 'Away'));
  $homeName = trim((string) ($home['name'] ?? 'Home'));
  $awayLogo = $teamLogoSrc((string) ($away['logo'] ?? ''));
  $homeLogo = $teamLogoSrc((string) ($home['logo'] ?? ''));
  $showWheel = ! empty($showWheel);
  $hideInnerHead = ! empty($hideInnerHead);
  $cardMod = trim((string) ($cardMod ?? ''));
  $resultTone = strtolower((string) ($featured['result_tone'] ?? 'pending'));
  $resultLabel = (string) ($featured['result_label'] ?? 'Pending');
  $resultShow = ! empty($featured['result_show']);
  $resultDisplay = (string) ($featured['result_display'] ?? ($resultShow ? ($featured['result_emoji'] ?? '—') : '—'));
  $wagerLabel = trim((string) ($featured['wager_type'] ?? ''));
  if ($wagerLabel === '') {
    $wagerLabel = '—';
  }
  $lineValue = trim((string) ($featured['line'] ?? ''));
  if ($lineValue === '') {
    $lineValue = '—';
  }
  $l10 = trim((string) ($featured['l10'] ?? ''));
  $yday = trim((string) ($featured['yday'] ?? ''));
  $recordBit = $l10 !== '' ? $l10 . ' L10' : ($yday !== '' ? $yday . " Y'D" : '');
  $subtitle = $recordBit !== '' ? 'SportsData Expert · ' . $recordBit : 'SportsData Expert';
  $pickSide = strtolower((string) ($featured['pick_side'] ?? ''));
@endphp

@if($showWheel)
  <div class="hv2-hero-kpi-wheel hv2-hero-kpi-wheel--marquee" aria-hidden="true">
    <img
      src="{{ asset('img/romper-marquee/mlogo.png') }}?v=3"
      alt=""
      class="hv2-hero-kpi-wheel-img"
      width="112"
      height="112"
      loading="lazy"
    >
  </div>
@endif

<div class="hv2-hero-kpi-marquee-card {{ $cardMod }}" aria-label="SportsData Marquee">
  @unless($hideInnerHead)
    <div class="hv2-hero-kpi-marquee-card-head">
      <span class="hv2-hero-kpi-marquee-energy">Spotlight</span>
      <span class="hv2-hero-kpi-marquee-feature">pick</span>
    </div>
  @endunless

  @if($featuredHasLink)
    <a class="hv2-hero-kpi-marquee-profile" href="{{ $featuredUrl }}" target="_blank" rel="noopener" aria-label="{{ $featuredName }}">
      @if($featuredPhotoSrc !== '')
        <img src="{{ $featuredPhotoSrc }}" alt="" class="hv2-hero-kpi-marquee-photo" width="86" height="86" loading="lazy">
      @else
        <span class="hv2-hero-kpi-marquee-photo-fallback" aria-hidden="true">{{ strtoupper(substr($featuredName, 0, 1)) }}</span>
      @endif
    </a>
  @else
    <div class="hv2-hero-kpi-marquee-profile" aria-hidden="true">
      @if($featuredPhotoSrc !== '')
        <img src="{{ $featuredPhotoSrc }}" alt="" class="hv2-hero-kpi-marquee-photo" width="86" height="86" loading="lazy">
      @else
        <span class="hv2-hero-kpi-marquee-photo-fallback">{{ strtoupper(substr($featuredName, 0, 1)) }}</span>
      @endif
    </div>
  @endif

  @if($featuredHasLink)
    <a class="hv2-hero-kpi-marquee-name" href="{{ $featuredUrl }}" target="_blank" rel="noopener">{{ $featuredName }}</a>
  @else
    <div class="hv2-hero-kpi-marquee-name">{{ $featuredName }}</div>
  @endif
  <p class="hv2-hero-kpi-marquee-sub">{{ $subtitle }}</p>

  <div class="hv2-hero-kpi-marquee-stats" role="list">
    <div class="hv2-hero-kpi-marquee-stat hv2-hero-kpi-marquee-stat--odds" role="listitem">
      <span class="hv2-hero-kpi-marquee-k">Odds</span>
      <span class="hv2-hero-kpi-marquee-v hv2-hero-kpi-marquee-v--odds">{{ $featured['odds'] ?? '—' }}</span>
    </div>
    <div class="hv2-hero-kpi-marquee-stat" role="listitem">
      <span class="hv2-hero-kpi-marquee-k">{{ $wagerLabel }}</span>
      <span class="hv2-hero-kpi-marquee-v">{{ $lineValue }}</span>
    </div>
    <div class="hv2-hero-kpi-marquee-stat" role="listitem">
      <span class="hv2-hero-kpi-marquee-k">Result</span>
      <span class="hv2-hero-kpi-marquee-v {{ $resultShow ? 'hv2-hero-kpi-marquee-v--emoji' : '' }}" title="{{ $resultShow ? $resultLabel : 'Unknown' }}">{{ $resultDisplay }}</span>
    </div>
  </div>

  <div class="hv2-hero-kpi-marquee-matchup" aria-label="{{ $awayName }} vs {{ $homeName }}">
    <div class="hv2-hero-kpi-marquee-team{{ $pickSide === 'away' ? ' is-pick' : '' }}">
      <img
        class="hv2-hero-kpi-marquee-team-logo"
        src="{{ $awayLogo }}"
        alt="{{ $awayName }}"
        width="36"
        height="36"
        loading="lazy"
        onerror="this.src='{{ asset('img/nbalogo/noimage.png') }}'"
      >
      <span class="hv2-hero-kpi-marquee-team-name">{{ $awayName }}</span>
    </div>
    <span class="hv2-hero-kpi-marquee-vs" aria-hidden="true">vs</span>
    <div class="hv2-hero-kpi-marquee-team{{ $pickSide === 'home' ? ' is-pick' : '' }}">
      <img
        class="hv2-hero-kpi-marquee-team-logo"
        src="{{ $homeLogo }}"
        alt="{{ $homeName }}"
        width="36"
        height="36"
        loading="lazy"
        onerror="this.src='{{ asset('img/nbalogo/noimage.png') }}'"
      >
      <span class="hv2-hero-kpi-marquee-team-name">{{ $homeName }}</span>
    </div>
  </div>
  @if($featuredHasLink)
    <a class="hv2-hero-kpi-marquee-ticket" href="{{ $featuredUrl }}" target="_blank" rel="noopener">View Pick</a>
  @else
    <span class="hv2-hero-kpi-marquee-ticket">View Pick</span>
  @endif
</div>
