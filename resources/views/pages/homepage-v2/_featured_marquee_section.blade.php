{{-- Featured Marquee — left copy · right spotlight pick --}}
@php
  $indicationTabs = $indicationTabs ?? [];
  $featuredMarquee = is_array($featuredMarquee ?? null) ? $featuredMarquee : [];
  if ($featuredMarquee === []) {
    foreach ($indicationTabs as $tab) {
      if (($tab['id'] ?? '') === 'marquee' && is_array($tab['featured'] ?? null)) {
        $featuredMarquee = $tab['featured'];
        break;
      }
    }
  }

  $resultTone = strtolower((string) ($featuredMarquee['result_tone'] ?? ''));
  $ny = now('America/New_York');
  $weekStart = $ny->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
  $weekEnd = $ny->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);
  $weekLabel = $weekStart->format('M j') . ' – ' . $weekEnd->format('M j, Y') . ' (ET)';

  $lock = $ny->copy();
  if ($ny->isSunday()) {
    $lock->setTime(11, 0);
  } else {
    $lock->setTime(16, 20);
  }
  if ($ny->gte($lock)) {
    $lock->addDay();
    if ($lock->isSunday()) {
      $lock->setTime(11, 0);
    } else {
      $lock->setTime(16, 20);
    }
  }
  $mins = max(0, $ny->diffInMinutes($lock, false));
  $lockLabel = 'Locks in ' . intdiv($mins, 60) . ':' . str_pad((string) ($mins % 60), 2, '0', STR_PAD_LEFT);
  $footLabel = in_array($resultTone, ['won', 'lost', 'push'], true) ? $weekLabel : $lockLabel;
@endphp

<section class="about hv2-featured-mq" id="featured-marquee" aria-labelledby="hv2-featured-mq-title">
  <div class="container">
    <div class="row align-items-center g-2 g-lg-3">
      <div class="col-lg-5 col-md-6">
        <div class="about-text hv2-featured-mq-copy">
          <div class="section-title hv2-featured-mq-title">
            <h3 class="sub-title">Featured Marquee</h3>
            <h2 class="title" id="hv2-featured-mq-title">This week’s spotlight pick</h2>
          </div>
          <div class="part-bottom">
            <div class="part-descr">
              <p>One graded pick from the SportsData board: line, stake, and result. Odds · Risk · Result.</p>
              <div class="hv2-featured-mq-actions">
                <a class="hv2-featured-mq-cta" href="{{ url('romper-marquee') }}">
                  Open Marquee <i class="fa-duotone fa-arrow-right"></i>
                </a>
                <a class="hv2-featured-mq-lobby-link" href="{{ url('romper-lobby') }}">
                  Open Lobby →
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6 col-md-6">
        @if($featuredMarquee === [])
          <p class="hv2-featured-mq-empty">Featured pick coming soon.</p>
        @else
          <div class="rr-lobby-page hv2-featured-mq-lobby">
            <div class="rr-card rr-mood-live hv2-featured-mq-card">
              <div class="rr-card-head hv2-featured-mq-head">
                <span class="rr-label">Spotlight</span>
                <span class="rr-tag"><span class="rr-pulse"></span>Live</span>
              </div>
              <div class="rr-card-body hv2-featured-mq-body">
                @include('pages.homepage-v2._featured_kpi_marquee_card', [
                  'featured' => $featuredMarquee,
                  'showWheel' => false,
                  'cardMod' => 'hv2-hero-kpi-marquee-card--section',
                  'hideInnerHead' => true,
                ])
                <p class="hv2-featured-mq-week">{{ $footLabel }}</p>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>
