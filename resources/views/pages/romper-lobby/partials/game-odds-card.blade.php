{{-- Shared Game Odds card: Live | Yday packs + 12s rotate --}}
@php
  $gameOdds = is_array($gameOdds ?? null) ? $gameOdds : [];
  $livePacks = is_array($gameOdds['live']['packs'] ?? null) ? $gameOdds['live']['packs'] : [];
  $ydayPacks = is_array($gameOdds['yday']['packs'] ?? null) ? $gameOdds['yday']['packs'] : [];
  $rotateMs = max(3000, (int) ($gameOdds['rotate_ms'] ?? 20000));
  $defaultLogo = asset('img/logos/default.png');

  $resolveLogo = function ($logo) use ($defaultLogo) {
    $src = trim((string) $logo);
    if ($src === '') {
      return $defaultLogo;
    }
    if (preg_match('#^https?://#i', $src)) {
      return $src;
    }

    return asset(ltrim($src, '/'));
  };

  $resultMark = function (?string $result): ?array {
    $r = strtolower(trim((string) $result));
    if ($r === 'win') {
      return ['type' => 'emoji', 'value' => '💵'];
    }
    if ($r === 'loss') {
      return ['type' => 'img', 'value' => 'trash.png'];
    }
    if ($r === 'push') {
      return ['type' => 'img', 'value' => 'push.png'];
    }

    return null;
  };

  $firstPack = $livePacks[0] ?? $ydayPacks[0] ?? null;
  $headLeague = (string) ($firstPack['league'] ?? 'Odds');
  $headLogoUrl = $resolveLogo($firstPack['logo'] ?? '');
@endphp

<div
  class="rr-card rr-mood-live rr-card--game-odds"
  data-game-odds
  data-rotate-ms="{{ $rotateMs }}"
>
  <div class="rr-card-head rr-card-head--live-odds">
    <span class="rr-label">Game Odds</span>
    <span class="rr-head-logo" data-game-odds-logo-wrap title="{{ $headLeague }}">
      <img
        class="rr-league-logo"
        data-game-odds-logo
        src="{{ $headLogoUrl }}"
        alt="{{ $headLeague }}"
        width="40"
        height="40"
        loading="lazy"
        onerror="this.onerror=null;this.src='{{ $defaultLogo }}';"
      >
    </span>
    <div class="rr-game-odds-tabs" role="tablist" aria-label="Game Odds period">
      <button
        type="button"
        class="rr-game-odds-tab is-active"
        role="tab"
        aria-selected="true"
        data-game-odds-tab="live"
      >Live</button>
      <button
        type="button"
        class="rr-game-odds-tab"
        role="tab"
        aria-selected="false"
        data-game-odds-tab="yday"
      >Yday</button>
    </div>
  </div>

  @foreach (['live' => $livePacks, 'yday' => $ydayPacks] as $tabKey => $packs)
    @php
      $isLiveTab = $tabKey === 'live';
      $showIcons = ! $isLiveTab;
    @endphp
    <div
      class="rr-game-odds-panel{{ $isLiveTab ? ' is-active' : '' }}"
      data-game-odds-panel="{{ $tabKey }}"
      role="tabpanel"
      @if(! $isLiveTab) hidden @endif
    >
      @if ($packs === [])
        <div class="rr-card-body rr-icon-row rr-game-odds-body">
          <div class="rr-icon-pill">
            <span class="rr-dot"></span>
            <span class="rr-pill-text">{{ $isLiveTab ? 'Odds posting soon' : 'No Yday results yet' }}</span>
          </div>
        </div>
      @else
        <div
          class="rr-game-odds-carousel"
          data-game-odds-carousel
          data-rotate-ms="{{ $rotateMs }}"
        >
          <div class="rr-game-odds-track" data-game-odds-track tabindex="0">
            @foreach ($packs as $packIndex => $pack)
              @php
                $packLeague = (string) ($pack['league'] ?? 'Odds');
                $packLogo = $resolveLogo($pack['logo'] ?? '');
                $items = is_array($pack['items'] ?? null) ? $pack['items'] : [];
              @endphp
              <div
                class="rr-game-odds-slide"
                data-game-odds-slide
                data-league="{{ $packLeague }}"
                data-logo="{{ $packLogo }}"
              >
                <div class="rr-card-body rr-icon-row rr-game-odds-body">
                  @forelse ($items as $odd)
                    @php
                      $mark = $showIcons ? $resultMark($odd['result'] ?? null) : null;
                      $teamLogoRaw = trim((string) ($odd['team_logo'] ?? ''));
                      if ($teamLogoRaw !== '' && preg_match('#^https?://#i', $teamLogoRaw)) {
                        $teamLogoUrl = $teamLogoRaw;
                      } elseif ($teamLogoRaw !== '') {
                        $teamLogoUrl = asset(ltrim($teamLogoRaw, '/'));
                      } else {
                        $teamLogoUrl = '';
                      }
                    @endphp
                    <a class="rr-icon-pill rr-odds-pill" href="{{ url($odd['url'] ?? '/odds') }}">
                      @if ($mark)
                        <span class="rr-odds-mark" aria-hidden="true">
                          @if (($mark['type'] ?? '') === 'emoji')
                            <span class="rr-odds-mark-emoji">{{ $mark['value'] }}</span>
                          @else
                            <img
                              src="{{ asset('img/adds/' . $mark['value']) }}"
                              alt=""
                              width="22"
                              height="22"
                              loading="lazy"
                              onerror="this.onerror=null;this.src='{{ asset('img/logos/' . $mark['value']) }}';"
                            >
                          @endif
                        </span>
                      @endif
                      <span class="rr-dot"></span>
                      <span class="rr-pill-team">
                        @if ($teamLogoUrl !== '')
                          <span class="rr-odds-team-logo" aria-hidden="true">
                            <img
                              src="{{ $teamLogoUrl }}"
                              alt=""
                              width="28"
                              height="28"
                              loading="lazy"
                              onerror="this.onerror=null;this.src='{{ $defaultLogo }}';"
                            >
                          </span>
                        @endif
                        <span class="rr-pill-text">{{ $odd['label'] ?? '' }}</span>
                      </span>
                    </a>
                  @empty
                    <div class="rr-icon-pill">
                      <span class="rr-dot"></span>
                      <span class="rr-pill-text">Odds posting soon</span>
                    </div>
                  @endforelse
                </div>
              </div>
            @endforeach
          </div>
          @if (count($packs) > 1)
            <div class="rr-game-odds-dots" data-game-odds-dots aria-hidden="true">
              @foreach ($packs as $i => $pack)
                <button
                  type="button"
                  class="rr-game-odds-dot{{ $i === 0 ? ' is-active' : '' }}"
                  data-game-odds-dot="{{ $i }}"
                  aria-label="Show {{ $pack['league'] ?? 'pack' }} {{ $i + 1 }}"
                ></button>
              @endforeach
            </div>
          @endif
        </div>
      @endif
    </div>
  @endforeach
</div>
