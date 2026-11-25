{{-- Shared VIP 5-Pack box (marquee left purchase + Your Picks rail). --}}
@php
  $offer = $offer ?? [];
  $joinUrl = $joinUrl ?? url('/romper-marquee');
  $variant = $variant ?? 'picks';
  $title = (string) ($offer['title'] ?? '5-Pack');
  $subtitle = (string) ($offer['subtitle'] ?? '');
  $vipLine = (string) ($offer['vip_line'] ?? 'Marquee included');
  $button = (string) ($offer['button'] ?? 'Join VIP');
  $save = (string) ($offer['save'] ?? '');
  $retail = (string) ($offer['retail'] ?? '');
  $prepaid = (string) ($offer['prepaid'] ?? '');
  $prepaidNote = (string) ($offer['prepaid_note'] ?? '');
  $tokenBonus = (string) ($offer['token_bonus'] ?? 'Token Bonus TBD');
  $pack = $offer['pack'] ?? [];
  if (!is_array($pack)) {
      $pack = [];
  }
@endphp
<section class="vip-5pack vip-5pack--{{ $variant }}" aria-label="{{ $title }} VIP">
  <div class="vip-5pack-inner">
    @if($save !== '')
      <span class="vip-5pack-save">{{ $save }}</span>
    @endif
    <div class="vip-5pack-head">
      <p class="vip-5pack-eyebrow">VIP · Marquee</p>
      <h3 class="vip-5pack-title">{{ $title }}</h3>
      @if($subtitle !== '')
        <p class="vip-5pack-sub">{{ $subtitle }}</p>
      @endif
    </div>
    @if(count($pack) > 0)
      <ul class="vip-5pack-pack">
        @foreach($pack as $row)
          @php
            $packPhoto = trim((string) ($row['photo'] ?? ''));
            $packPhotoUrl = $packPhoto !== ''
              ? (str_starts_with($packPhoto, 'http') ? $packPhoto : asset(ltrim($packPhoto, '/')))
              : '';
            $packVideo = trim((string) ($row['video_url'] ?? ''));
          @endphp
          <li
            @if(!empty($row['title'])) title="{{ $row['title'] }}" @endif
            aria-label="{{ trim(($row['title'] ?? $row['name'] ?? '').', '.($row['price'] ?? '')) }}"
          >
            <span class="vip-5pack-media">
              @if($packVideo !== '')
                <video
                  class="vip-5pack-video"
                  src="{{ $packVideo }}"
                  @if($packPhotoUrl !== '') poster="{{ $packPhotoUrl }}" @endif
                  muted
                  playsinline
                  preload="metadata"
                  controls
                ></video>
              @elseif($packPhotoUrl !== '')
                <img src="{{ $packPhotoUrl }}" alt="" width="48" height="48" loading="lazy" decoding="async">
              @else
                <span class="vip-5pack-media-fallback" aria-hidden="true">{{ strtoupper(substr((string) ($row['name'] ?? '?'), 0, 1)) }}</span>
              @endif
            </span>
            <span class="vip-5pack-pack-label">
              <span class="vip-5pack-pack-name">{{ $row['name'] ?? '' }}</span>
              <span class="vip-5pack-pack-price">{{ $row['price'] ?? '' }}</span>
            </span>
          </li>
        @endforeach
      </ul>
      <details class="vip-5pack-included">
        <summary>
          <svg class="vip-5pack-info" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
            <circle cx="8" cy="8" r="6.25" fill="none" stroke="currentColor" stroke-width="1.4"/>
            <path d="M8 7.2v4.2M8 5.1v.6" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
          </svg>
          {{ count($pack) }} tipsters included
        </summary>
        <ul>
          @foreach($pack as $row)
            <li>{{ $row['title'] ?? ($row['name'] ?? '') }}</li>
          @endforeach
        </ul>
      </details>
    @endif
    <div class="vip-5pack-offer">
      <div class="vip-5pack-hero">
        @if($retail !== '')
          <span class="vip-5pack-retail">Total <s>{{ $retail }}</s></span>
        @endif
        @if($prepaid !== '')
          <span class="vip-5pack-hero-price">{{ $prepaid }}</span>
        @endif
        @if($prepaidNote !== '')
          <span class="vip-5pack-note">{{ $prepaidNote }}</span>
        @endif
      </div>
    </div>
    @if($vipLine !== '')
      <p class="vip-5pack-vip">
        <svg class="vip-5pack-check" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
          <circle cx="8" cy="8" r="6.25" fill="none" stroke="currentColor" stroke-width="1.4"/>
          <path d="M5 8.1l2 2 4-4.2" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        {{ $vipLine }}
      </p>
    @endif
    @if($tokenBonus !== '')
      <p class="vip-5pack-token">{{ $tokenBonus }}</p>
    @endif
    <a class="vip-5pack-join" href="{{ $joinUrl }}">{{ $button }} <span aria-hidden="true">→</span></a>
  </div>
</section>
