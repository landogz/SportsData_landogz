@php
  $isLoss = is_string($profit ?? null) && str_starts_with(ltrim((string) $profit), '-');
  $leagues = $leagues ?? [];
@endphp
<div class="rr-results-box">
  <div class="rr-title">{{ $title }}</div>
  <div class="rr-row"><span>Wins</span><b>{{ $wins }}</b></div>
  <div class="rr-row"><span>Loss</span><b>{{ $loss }}</b></div>
  <div class="rr-profit {{ $isLoss ? 'is-loss' : '' }}">{{ $profit }}</div>

  @if($leagues !== [])
    <ul class="rr-league-split">
      @foreach($leagues as $league)
        @php
          $leagueProfit = (int) ($league['profit'] ?? 0);
        @endphp
        <li class="rr-league-row {{ !empty($league['is_default']) ? 'is-default' : '' }}">
          <span class="rr-league-name">{{ $league['label'] ?? $league['league'] ?? '' }}</span>
          <span class="rr-league-record">{{ (int) ($league['win'] ?? 0) }}-{{ (int) ($league['loss'] ?? 0) }}</span>
          <span class="rr-league-profit {{ $leagueProfit > 0 ? 'is-win' : ($leagueProfit < 0 ? 'is-loss' : '') }}">
            {{ $leagueProfit > 0 ? '+' . $leagueProfit : $leagueProfit }}
          </span>
        </li>
      @endforeach
    </ul>
  @endif
</div>
