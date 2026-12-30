@php
  $meta = array_filter([
      $game['tag'],
      $game['foe'] !== '' ? 'Foe: '.$game['foe'] : '',
      $game['play_on'] !== '' ? 'Play On: '.$game['play_on'] : '',
  ]);
  $hasDetails = $game['details'] !== [];
@endphp
@if($hasDetails)<details class="ydr-game"><summary class="ydr-game-row">@else<div class="ydr-game"><div class="ydr-game-row">@endif
  @if($game['logo'])
    <img class="ydr-logo" src="{{ $game['logo'] }}" alt="" width="36" height="36" loading="lazy" onerror="this.style.visibility='hidden'">
  @else
    <span class="ydr-logo" aria-hidden="true"></span>
  @endif
  <span class="ydr-game-main">
    <span class="ydr-team">{{ $game['team'] }}@if($game['line'] !== '') <span class="ydr-line">{{ $game['line'] }}</span>@endif</span>
    @if($meta)
      <span class="ydr-meta">{{ implode(' · ', $meta) }}</span>
    @endif
  </span>
  <span class="ydr-result is-{{ strtolower($game['result']) }}">{{ $game['result'] }}</span>
  <span class="ydr-chevron{{ $hasDetails ? '' : ' is-empty' }}" aria-hidden="true"></span>
@if($hasDetails)
  </summary>
  <dl class="ydr-details">
    @foreach($game['details'] as $detail)
      <div class="{{ $detail['label'] === 'Trend' ? 'is-wide' : '' }}"><dt>{{ $detail['label'] }}</dt><dd>{{ $detail['value'] }}</dd></div>
    @endforeach
  </dl>
</details>
@else
  </div></div>
@endif
