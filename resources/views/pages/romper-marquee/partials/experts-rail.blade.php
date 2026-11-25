{{-- Top-left SDXperts rail: Y'day / Today in 2 columns --}}
@php
  $experts = $experts ?? ($P['experts'] ?? []);
  $expertPanels = [
    'yday' => [
      'rows' => array_slice(array_values($experts), 0, 4),
      'tag' => "Y'day",
      'record' => 'yday',
      'summary' => "Combined Y'day",
      'sub' => "Yesterday's results",
    ],
    'today' => [
      'rows' => array_slice(array_values($P['experts_today'] ?? []), 0, 4),
      'tag' => 'Today',
      'record' => 'record',
      'summary' => 'Combined Today',
      'sub' => "Today's results",
    ],
  ];
@endphp
<section class="rm-experts" aria-label="SDXperts" data-rm-experts-period="yday">
  <div class="rm-experts-box">
    <div class="rm-experts-head">
      <div class="rm-experts-switch">
        <div class="rm-experts-tabs" role="tablist" aria-label="SDXperts period">
          <button type="button" class="rm-experts-tab is-active" role="tab" id="rm-experts-tab-yday" aria-selected="true" aria-controls="rm-experts-panel-yday" data-rm-experts-period="yday">Y'day</button>
          <div class="rm-experts-brand">SDXPERTS</div>
          <button type="button" class="rm-experts-tab" role="tab" id="rm-experts-tab-today" aria-selected="false" aria-controls="rm-experts-panel-today" data-rm-experts-period="today">Today</button>
        </div>
      </div>
    </div>
    @foreach($expertPanels as $panelKey => $panel)
      @php
        $panelWins = 0;
        $panelLosses = 0;
        foreach ($panel['rows'] as $panelRow) {
          if (preg_match('/^(\d+)\s*-\s*(\d+)/', (string) ($panelRow[$panel['record']] ?? ''), $panelMatch)) {
            $panelWins += (int) $panelMatch[1];
            $panelLosses += (int) $panelMatch[2];
          }
        }
        $panelTotal = $panelWins + $panelLosses;
        $panelRate = $panelTotal > 0 ? (int) round(($panelWins / $panelTotal) * 100) : 0;
      @endphp
      <div
        class="rm-experts-panel"
        id="rm-experts-panel-{{ $panelKey }}"
        role="tabpanel"
        aria-labelledby="rm-experts-tab-{{ $panelKey }}"
        data-rm-experts-panel="{{ $panelKey }}"
        @if($panelKey !== 'yday') hidden @endif
      >
        <p class="rm-experts-sub">{{ $panel['sub'] }}</p>
        <div class="rm-experts-list">
          @forelse($panel['rows'] as $rank => $expert)
            @php
              $expPhoto = trim((string) ($expert['photo'] ?? ''));
              $expPhotoPublic = $expPhoto !== '' ? public_path(ltrim(parse_url($expPhoto, PHP_URL_PATH) ?: $expPhoto, '/')) : '';
              $expPhotoOk = $expPhoto !== '' && (
                str_starts_with($expPhoto, 'http://') ||
                str_starts_with($expPhoto, 'https://') ||
                ($expPhotoPublic !== '' && file_exists($expPhotoPublic))
              );
              $expUrl = (string) ($expert['url'] ?? '#');
              $panelRecord = (string) ($expert[$panel['record']] ?? '0-0');
              $l10 = (string) ($expert['l10'] ?? '0-0');
              $isTrophy = $panelKey === 'yday' && !empty($expert['is_trophy']);
              $l10Tone = 'push';
              if (preg_match('/^(\d+)\s*-\s*(\d+)/', $l10, $l10Match)) {
                $l10Wins = (int) $l10Match[1];
                $l10Losses = (int) $l10Match[2];
                $l10Tone = $l10Wins > $l10Losses ? 'win' : ($l10Wins === $l10Losses ? 'push' : 'loss');
              }
            @endphp
            <a class="rm-expert" href="{{ $expUrl }}" @if($expUrl !== '#' && $expUrl !== '') target="_blank" rel="noopener" @endif>
              <span class="rm-expert-rank">{{ $rank + 1 }}</span>
              @if($expPhotoOk)
                <img class="rm-avatar rm-avatar-img" src="{{ str_starts_with($expPhoto, 'http') ? $expPhoto : asset(ltrim($expPhoto, '/')) }}" alt="{{ $expert['name'] ?? '' }}">
              @else
                <span class="rm-avatar">{{ $expert['initials'] ?? $panelRecord }}</span>
              @endif
              <div class="rm-expert-meta">
                <div class="rm-expert-name">{{ $expert['name'] ?? '' }}</div>
                <div class="rm-expert-yday">
                  <span class="rm-expert-tag">{{ $panel['tag'] }}</span> {{ $panelRecord }}
                </div>
              </div>
              <span class="rm-expert-trophy-col">
                @if($isTrophy)
                  <span class="rm-expert-trophy" title="Undefeated" aria-label="Undefeated">🏆</span>
                @endif
              </span>
              <span class="rm-l10 rm-l10--{{ $l10Tone }}">
                <span class="rm-l10-k">L10</span>
                <span class="rm-l10-num">{{ $l10 }}</span>
              </span>
            </a>
          @empty
            <p class="rm-sdx-empty">No SDXperts results yet.</p>
          @endforelse
        </div>
        <div class="rm-experts-summary">
          <div class="rm-experts-summary-k">{{ $panel['summary'] }}</div>
          <div class="rm-experts-summary-v">{{ $panelWins }}-{{ $panelLosses }}</div>
          <div class="rm-experts-summary-rate">{{ $panelTotal > 0 ? $panelRate . '% win rate' : 'No results yet' }}</div>
          @if($panelTotal > 0)
            <div class="rm-experts-bar" role="img" aria-label="{{ $panelWins }} wins, {{ $panelLosses }} losses">
              <span class="rm-experts-bar-win" style="width: {{ $panelRate }}%"></span>
              <span class="rm-experts-bar-loss" style="width: {{ 100 - $panelRate }}%"></span>
            </div>
            <div class="rm-experts-bar-key">
              <span>{{ $panelWins }} wins</span>
              <span>{{ $panelLosses }} losses</span>
            </div>
          @endif
        </div>
      </div>
    @endforeach
    <a class="rm-experts-all" href="https://www.playbooksports.com/sdexperts/" target="_blank" rel="noopener noreferrer">See all <span aria-hidden="true">→</span></a>
  </div>
</section>
