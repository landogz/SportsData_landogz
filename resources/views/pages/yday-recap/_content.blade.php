@php
  $board = $recap['board'];
  $offer = $recap['offer'];
  $preview = max(1, $recap['preview_count']);
  $total = $board ? count($board['games']) : 0;
@endphp

<nav class="ydr-tabs" aria-label="Results">
  @foreach($recap['products'] as $key => $label)
    <a class="ydr-tab{{ $key === $recap['product'] ? ' is-active' : '' }}"
       href="/yday?product={{ $key }}" data-ydr-nav data-product="{{ $key }}"
       @if($key === $recap['product']) aria-current="page" @endif>{{ $label }}</a>
  @endforeach
</nav>

<div class="ydr-grid">
  <section class="ydr-recap" aria-label="{{ $recap['product_label'] }} results">
    @if($board)
      <nav class="ydr-sports" aria-label="Sports">
        @foreach($recap['sports'] as $sport)
          <a class="ydr-sport{{ $sport['key'] === $recap['sport'] ? ' is-active' : '' }}"
             href="/yday?product={{ $recap['product'] }}&amp;sport={{ $sport['key'] }}"
             data-ydr-nav data-product="{{ $recap['product'] }}" data-sport="{{ $sport['key'] }}"
             @if($sport['key'] === $recap['sport']) aria-current="page" @endif>{{ $sport['label'] }}</a>
        @endforeach
      </nav>

      <div class="ydr-summary">
        <div>
          <h2 class="ydr-h2">{{ $board['label'] }} {{ $recap['product_label'] }}</h2>
          @if($board['date'] !== '')
            <p class="ydr-muted">{{ $board['date'] }}</p>
          @endif
        </div>
        <dl class="ydr-stats">
          <div><dt>Wins</dt><dd class="is-win">{{ $board['wins'] }}</dd></div>
          <div><dt>Loss</dt><dd class="is-loss">{{ $board['losses'] }}</dd></div>
          @if($board['pushes'] > 0)
            <div><dt>Push</dt><dd>{{ $board['pushes'] }}</dd></div>
          @endif
        </dl>
      </div>

      <ul class="ydr-games" id="ydr-games">
        @foreach($board['games'] as $i => $game)
          <li @if($i >= $preview) data-ydr-extra hidden @endif>
            @include('pages.yday-recap._game', ['game' => $game])
          </li>
        @endforeach
      </ul>

      <div class="ydr-actions">
        @if($total > $preview)
          <button type="button" class="ydr-btn ydr-btn--ghost" data-ydr-more
                  data-more="Show all {{ $total }}" aria-expanded="false" aria-controls="ydr-games">Show all {{ $total }}</button>
        @endif
        <a class="ydr-link" href="{{ $board['url'] }}">Full {{ $board['label'] }} board <span aria-hidden="true">&rarr;</span></a>
      </div>
    @else
      <div class="ydr-empty">
        <h2 class="ydr-h2">No {{ $recap['product_label'] }} results yet</h2>
        <p class="ydr-muted">Graded games show up here after the next slate.</p>
        <a class="ydr-link" href="/alltime">See all-time results <span aria-hidden="true">&rarr;</span></a>
      </div>
    @endif
  </section>

  <aside class="ydr-offer" aria-labelledby="ydr-offer-title">
    @if($offer['active'])
      <h2 class="ydr-h2" id="ydr-offer-title">Your 2 Mins Matrix access is active</h2>
      <a class="ydr-btn" href="{{ $offer['board_url'] }}">Open board</a>
    @else
      <h2 class="ydr-h2" id="ydr-offer-title">Unlock today's 2 Mins Matrix</h2>
      @foreach($offer['plans'] as $plan)
        @include('pages.yday-recap._pass', ['plan' => $plan])
      @endforeach
    @endif
  </aside>
</div>
