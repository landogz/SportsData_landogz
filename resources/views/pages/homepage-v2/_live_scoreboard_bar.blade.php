{{-- Section 2: LIVE bar — Today's Games · CFB/NFL score cards · TV video (right, aligned to cards) --}}
@php
  $scoreboardCfb = $scoreboardCfb ?? [];
  $scoreboardNfl = $scoreboardNfl ?? [];
  $isGuest = ! auth()->check();
  $loginUrl = route('login') . '?redirect=' . urlencode(request()->url());
  $anyLive = collect(array_merge($scoreboardCfb, $scoreboardNfl))
      ->contains(fn ($t) => ($t['status'] ?? '') === 'live');
  $cfbCount = count($scoreboardCfb);
  $nflCount = count($scoreboardNfl);
@endphp

<section class="hv2-live-bar" id="hv2-live-scoreboard" data-hv2-live-bar aria-label="Today's games scoreboard">
  <div class="container hv2-live-bar__inner">
    <div class="hv2-live-bar__boards">
      <div class="hv2-live-bar__toolbar">
        <h2 class="hv2-live-bar__title">
          Today's Games
          <button
            type="button"
            class="hv2-live-bar__help"
            title="HT = Halftime · FNL = Final · Spread = Against the spread (ATS)"
            aria-label="Scoreboard legend: HT is Halftime, FNL is Final, Spread is Against the spread"
          >?</button>
        </h2>
        <div class="hv2-live-bar__sport-toggle" role="tablist" aria-label="Sport scoreboard" data-hv2-live-toggle>
          <span class="hv2-live-bar__sport-pill" data-hv2-live-pill aria-hidden="true"></span>
          <button type="button" class="hv2-live-bar__sport is-active" role="tab" aria-selected="true" data-hv2-live-sport="cfb">CFB</button>
          <button type="button" class="hv2-live-bar__sport" role="tab" aria-selected="false" data-hv2-live-sport="nfl">NFL</button>
        </div>
      </div>

      <div class="hv2-live-bar__stage">
        <div class="hv2-live-bar__rails">
          <div class="hv2-live-bar__rail" data-hv2-live-rail="cfb">
            <button type="button" class="hv2-live-bar__arrow hv2-live-bar__arrow--prev" data-hv2-live-prev aria-label="Previous games" hidden>
              <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
            <div class="hv2-live-bar__track">
              <div
                class="hv2-live-bar__cards is-active{{ $cfbCount <= 3 ? ' is-fill' : ' is-scroll' }}"
                data-hv2-live-cards="cfb"
                role="tabpanel"
              >
                @forelse($scoreboardCfb as $index => $tile)
                  @include('pages.homepage-v2._score_card', [
                    'tile' => $tile,
                    'index' => $index,
                    'isGuest' => $isGuest,
                    'loginUrl' => $loginUrl,
                  ])
                @empty
                  <div class="hv2-sc hv2-sc--empty">
                    <p class="hv2-sc__empty-copy">No CFB scores yet. Check <a href="{{ url('cfbplayoffs2026') }}">CFB Playoffs</a>.</p>
                  </div>
                @endforelse
              </div>
              <div class="hv2-live-bar__fade" aria-hidden="true"></div>
            </div>
            <button type="button" class="hv2-live-bar__arrow hv2-live-bar__arrow--next" data-hv2-live-next aria-label="Next games" hidden>
              <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
          </div>

          <div class="hv2-live-bar__rail" data-hv2-live-rail="nfl" hidden>
            <button type="button" class="hv2-live-bar__arrow hv2-live-bar__arrow--prev" data-hv2-live-prev aria-label="Previous games" hidden>
              <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
            <div class="hv2-live-bar__track">
              <div
                class="hv2-live-bar__cards{{ $nflCount <= 3 ? ' is-fill' : ' is-scroll' }}"
                data-hv2-live-cards="nfl"
                role="tabpanel"
                hidden
              >
                @forelse($scoreboardNfl as $index => $tile)
                  @include('pages.homepage-v2._score_card', [
                    'tile' => $tile,
                    'index' => $index,
                    'isGuest' => $isGuest,
                    'loginUrl' => $loginUrl,
                  ])
                @empty
                  <div class="hv2-sc hv2-sc--empty">
                    <p class="hv2-sc__empty-copy">No NFL scores yet. Check <a href="{{ url('nfltouchdown2026') }}">NFL Touchdown</a>.</p>
                  </div>
                @endforelse
              </div>
              <div class="hv2-live-bar__fade" aria-hidden="true"></div>
            </div>
            <button type="button" class="hv2-live-bar__arrow hv2-live-bar__arrow--next" data-hv2-live-next aria-label="Next games" hidden>
              <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
          </div>
        </div>

        <div class="hv2-live-bar__media">
          <div class="hv2-live-bar__tv">
            <div class="hv2-live-bar__tv-bezel">
              <div class="hv2-live-bar__video">
                <img class="hv2-live-bar__video-img" src="{{ asset('img/homepage-v2/sportsdata-odds-video-thumb.jpg') }}" alt="SportsData Odds">
                @if ($anyLive)
                  <span class="hv2-live-bar__live-tag" aria-label="Live">LIVE</span>
                @endif
                <a class="js-video-button video-play-button hv2-live-bar__play" href="#0" data-video-id="F-05PM7F7p0" aria-label="Play video">
                  <span class="hv2-live-bar__play-btn" aria-hidden="true">
                    <i class="fa-regular fa-play"></i>
                  </span>
                </a>
              </div>
            </div>
            <div class="hv2-live-bar__tv-stand" aria-hidden="true"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
