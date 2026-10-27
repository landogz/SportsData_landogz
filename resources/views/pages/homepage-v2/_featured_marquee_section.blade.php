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

  $seatOpen = ($featuredMarquee['seat_state'] ?? 'locked') === 'open';
  $ny = now('America/New_York');
  $weekStart = $ny->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
  $weekEnd = $ny->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);
  $weekLabel = $weekStart->format('M j') . ' – ' . $weekEnd->format('M j, Y') . ' (ET)';

  $footLabel = $weekLabel;
  $eventAt = trim((string) ($featuredMarquee['event_at'] ?? ''));
  if ($seatOpen && $eventAt !== '') {
    $lock = \Carbon\Carbon::parse($eventAt)->setTimezone('America/New_York');
    $mins = max(0, $ny->diffInMinutes($lock, false));
    $footLabel = $mins >= 24 * 60
      ? 'Locks ' . $lock->format('D g:i A') . ' ET'
      : 'Locks in ' . intdiv($mins, 60) . ':' . str_pad((string) ($mins % 60), 2, '0', STR_PAD_LEFT);
  }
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
              <p>One graded pick from the SportsData board: juice, the listed number to beat, and result. Odds · ATS / OU / ML · Result.</p>
              <div class="hv2-featured-mq-actions">
                <a class="hv2-featured-mq-cta" href="{{ url('romper-marquee') }}">
                  Open Marquee <i class="fa-duotone fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7 col-md-6 hv2-featured-mq-preview">
        @if($featuredMarquee === [])
          <p class="hv2-featured-mq-empty">Featured pick coming soon.</p>
        @else
          <div class="rr-lobby-page hv2-featured-mq-lobby">
            <div class="rr-card rr-mood-live hv2-featured-mq-card">
              <div class="rr-card-head hv2-featured-mq-head">
                <span class="rr-label">Spotlight</span>
                @if($seatOpen)
                  <span class="rr-tag hv2-seat-tag is-open"><span class="rr-pulse"></span>Open Seats 🚎</span>
                @else
                  <span class="rr-tag hv2-seat-tag is-locked">🔐 Locked</span>
                @endif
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
