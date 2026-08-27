@php
  $smoves = $smoves ?? [];
  $access = $access ?? [];
  $loginUrl = $access['login_url'] ?? url('/login');
  $isMember = !empty($access['is_member']);
  $nines = $smoves['nines'] ?? [];
  $misc = $smoves['misc'] ?? [];
  $good = $smoves['good'] ?? [];
  $bad = $smoves['bad'] ?? [];
  $ugly = $smoves['ugly'] ?? [];
@endphp

@if(!empty($nines))
  <div class="tmc-smoves-block nines">
    <h3>9-Series · Free On Deck</h3>
    <div class="tmc-smoves-grid">
      @foreach($nines as $row)
        @include('pages.twominutes-complex.partials.grade-card', ['row' => $row])
      @endforeach
    </div>
  </div>
@endif

@if(!empty($misc))
  <div class="tmc-smoves-block misc">
    <h3>Misc · Conflict / Opposing</h3>
    <div class="tmc-smoves-grid">
      @foreach($misc as $row)
        @include('pages.twominutes-complex.partials.grade-card', ['row' => $row])
      @endforeach
    </div>
  </div>
@endif

@if($isMember)
  @foreach(['good' => $good, 'bad' => $bad, 'ugly' => $ugly] as $key => $rows)
    @if(!empty($rows))
      <div class="tmc-smoves-block {{ $key }}">
        <h3>{{ strtoupper($key) }}</h3>
        <div class="tmc-smoves-grid">
          @foreach($rows as $row)
            @include('pages.twominutes-complex.partials.grade-card', ['row' => $row])
          @endforeach
        </div>
      </div>
    @endif
  @endforeach
@else
  <div class="tmc-lock-gate">
    <p>Login to unlock full SMoves — Good / Bad / Ugly (10+ premiums).</p>
    <a class="tmc-lock-btn" href="{{ $loginUrl }}">Login for SMoves</a>
  </div>
@endif

@if(empty($nines) && empty($misc) && empty($good) && empty($bad) && empty($ugly))
  <div class="tmc-empty">No SMoves cards for this slate yet.</div>
@endif
