@php
  $isLoss = is_string($profit ?? null) && str_starts_with(ltrim((string) $profit), '-');
@endphp
<div class="rr-results-box">
  <div class="rr-title">{{ $title }}</div>
  <div class="rr-row"><span>Wins</span><b>{{ $wins }}</b></div>
  <div class="rr-row"><span>Loss</span><b>{{ $loss }}</b></div>
  <div class="rr-profit {{ $isLoss ? 'is-loss' : '' }}">{{ $profit }}</div>
</div>
