{{--
  Token coin icon. One definition, used by the Member Centre token page and
  the picks checkout wallet, so the two cannot drift apart.

  Each colour carries its own face, not just its own colour: Green a dollar
  (real money), Yellow a star (a reward), Blue a loop (it comes back). A
  member who cannot separate the three hues still reads three coins, and the
  colour is the rule in Marc's matrix, so it has to survive being unseen.

  Usage: @include('partials.tokens.icon', ['colour' => 'green', 'size' => 18])
--}}
@php
  $colour = $colour ?? 'green';
  $size = $size ?? 18;
  $face = [
      'green' => ['fill' => '#1f9d63', 'rim' => '#17784c'],
      'yellow' => ['fill' => '#e0a800', 'rim' => '#ad8000'],
      'blue' => ['fill' => '#2f6fd0', 'rim' => '#2356a4'],
  ][$colour] ?? ['fill' => '#94a3b8', 'rim' => '#64748b'];
@endphp
<svg class="token-coin token-coin--{{ $colour }}" width="{{ $size }}" height="{{ $size }}"
     viewBox="0 0 24 24" role="img" aria-hidden="true" focusable="false">
  <circle cx="12" cy="12" r="11" fill="{{ $face['fill'] }}"/>
  <circle cx="12" cy="12" r="11" fill="none" stroke="{{ $face['rim'] }}" stroke-width="1.4"/>
  <circle cx="12" cy="12" r="8.4" fill="none" stroke="#ffffff" stroke-opacity=".45" stroke-width="1"/>
  @if($colour === 'green')
    {{-- Dollar: real money. --}}
    <path d="M12 6.1v11.8" stroke="#fff" stroke-width="1.7" stroke-linecap="round"/>
    <path d="M14.9 9.5c0-1.25-1.3-2.05-2.9-2.05s-2.9.8-2.9 2.05c0 2.6 5.8 1.45 5.8 4.05 0 1.25-1.3 2.05-2.9 2.05s-2.9-.8-2.9-2.05"
          fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
  @elseif($colour === 'yellow')
    {{-- Star: a reward. --}}
    <path d="M12 6.6l1.74 3.53 3.9.57-2.82 2.75.66 3.88L12 15.49l-3.48 1.84.66-3.88-2.82-2.75 3.9-.57z"
          fill="#fff"/>
  @else
    {{-- Loop: it comes back. --}}
    <path d="M15.3 9.24a4.3 4.3 0 1 0 1.01 3.51" fill="none" stroke="#fff"
          stroke-width="1.7" stroke-linecap="round"/>
    <path d="M15.95 5.9l.5 3.95-3.93.62z" fill="#fff"/>
  @endif
</svg>
