{{-- Results ledger cards — same chrome as Results Center / template --}}
@php
  $results = $results ?? [];
@endphp

@if($results === [])
  <p class="hv2-results-empty hv2-results-empty--kpi">No report data yet. Check back after the next ledger update.</p>
@else
  <div class="hv2-results-grid hv2-results-grid--kpi" data-hv2-kpi-results>
    @foreach($results as $box)
      @php
        $title = (string) ($box['title'] ?? 'Report');
        $wins = (int) ($box['wins'] ?? 0);
        $loss = (int) ($box['loss'] ?? 0);
        $profit = (string) ($box['profit'] ?? '0');
        $leagues = $box['leagues'] ?? [];
        $total = $wins + $loss;
        $rate = $total > 0 ? round(($wins / $total) * 100) : 0;
        $profitTrim = ltrim($profit);
        $isLoss = is_string($profit) && str_starts_with($profitTrim, '-');
        $isWin = ! $isLoss && $profitTrim !== '0' && $profitTrim !== '';
        $slug = \Illuminate\Support\Str::slug($title);
        $recapUrl = (string) ($box['recap_url'] ?? '');
      @endphp
      <article class="hv2-results-card{{ $leagues !== [] ? ' hv2-results-card--core' : '' }}{{ $recapUrl !== '' ? ' hv2-results-card--linked' : '' }}" data-report="{{ $slug }}">
        <header class="hv2-results-card-head">
          <h3 class="hv2-results-card-title">{{ $title }}</h3>
          <span class="hv2-results-record">{{ $wins }}-{{ $loss }}</span>
        </header>

        <div class="hv2-results-stats">
          <div class="hv2-results-stat">
            <span class="hv2-results-stat-k">Wins</span>
            <span class="hv2-results-stat-v hv2-results-stat-v--win">{{ $wins }}</span>
          </div>
          <div class="hv2-results-stat">
            <span class="hv2-results-stat-k">Loss</span>
            <span class="hv2-results-stat-v hv2-results-stat-v--loss">{{ $loss }}</span>
          </div>
          <div class="hv2-results-stat hv2-results-stat--profit">
            <span class="hv2-results-stat-k">Profit</span>
            <span class="hv2-results-profit {{ $isLoss ? 'is-loss' : ($isWin ? 'is-win' : '') }}">{{ $profit }}</span>
          </div>
        </div>

        <div class="hv2-results-rate" aria-label="Win rate {{ $rate }} percent">
          <div class="hv2-results-rate-meta">
            <span>Win rate</span>
            <span>{{ $total > 0 ? $rate . '%' : '—' }}</span>
          </div>
          <div class="hv2-results-rate-track">
            <div class="hv2-results-rate-fill" style="width: {{ $total > 0 ? $rate : 0 }}%"></div>
          </div>
        </div>

        @if($leagues !== [])
          <ul class="hv2-results-leagues">
            @foreach($leagues as $league)
              @php
                $leagueProfit = (int) ($league['profit'] ?? 0);
                $leagueLabel = $league['label'] ?? $league['league'] ?? '';
                $lWin = (int) ($league['win'] ?? 0);
                $lLoss = (int) ($league['loss'] ?? 0);
              @endphp
              <li class="hv2-results-league{{ ! empty($league['is_default']) ? ' is-default' : '' }}">
                <span class="hv2-results-league-name">{{ $leagueLabel }}</span>
                <span class="hv2-results-league-record">{{ $lWin }}-{{ $lLoss }}</span>
                <span class="hv2-results-league-profit {{ $leagueProfit > 0 ? 'is-win' : ($leagueProfit < 0 ? 'is-loss' : '') }}">
                  {{ $leagueProfit > 0 ? '+' . $leagueProfit : $leagueProfit }}
                </span>
              </li>
            @endforeach
          </ul>
        @endif

        @if($recapUrl !== '')
          <a class="hv2-recap-link" href="{{ url($recapUrl) }}" aria-label="See yday Results for {{ $title }}">See yday Results <span aria-hidden="true">&rarr;</span></a>
        @endif
      </article>
    @endforeach
  </div>
@endif
