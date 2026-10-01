{{-- Featured Marquee — Peredion about-style: left title/body · right product card --}}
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
  $featuredFootnote = $featuredMarqueeFootnote ?? null;
  if ($featuredFootnote === null) {
    $marqueeTab = collect($indicationTabs)->firstWhere('id', 'marquee');
    $featuredFootnote = is_array($marqueeTab) ? ($marqueeTab['footnote'] ?? null) : null;
  }
@endphp

<section class="about hv2-featured-mq" id="featured-marquee" aria-labelledby="hv2-featured-mq-title">
  <div class="container">
    <div class="row justify-content-between align-items-center g-3 g-lg-4">
      <div class="col-lg-5 col-md-6">
        <div class="about-text hv2-featured-mq-copy">
          <div class="section-title hv2-featured-mq-title" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
            <h3 class="sub-title">Featured Marquee</h3>
            <h2 class="title" id="hv2-featured-mq-title">This week’s spotlight pick — Odds · Risk · Result</h2>
          </div>
          <div class="part-bottom">
            <div class="part-descr" data-aos="fade-up" data-aos-delay="150" data-aos-duration="500" data-aos-easing="ease-in">
              <p>
                Magic Marquee puts one graded pick in front of you from the same
                <span class="txt-bold">SportsData</span> board you already use —
                line, stake, and how it landed, in one read.
              </p>
              <ul>
                <li>Same Marquee board as Romper — Odds · Risk · Result before you decide.</li>
                <li>Grade yourself after the slate with Results Center and Lobby ledger.</li>
              </ul>
              <div class="hv2-featured-mq-actions">
                <a class="prd-btn-1" href="{{ url('romper-marquee') }}">
                  Open Marquee <i class="fa-duotone fa-arrow-right"></i>
                </a>
                <a class="prd-btn-4" href="{{ url('romper-lobby') }}">
                  Open Lobby <i class="fa-duotone fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6 col-md-6">
        @if($featuredMarquee === [])
          <p class="hv2-featured-mq-empty" data-aos="fade-up" data-aos-delay="150" data-aos-duration="500">Featured pick coming soon.</p>
        @else
          <div class="rr-lobby-page hv2-featured-mq-lobby" data-aos="fade-up" data-aos-delay="150" data-aos-duration="500">
            <div class="rr-card rr-mood-live hv2-featured-mq-card">
              <div class="rr-card-head">
                <span class="rr-label">SportsData Marquee</span>
                <span class="rr-tag">Live</span>
              </div>
              <div class="rr-card-body hv2-featured-mq-body">
                @include('pages.homepage-v2._featured_kpi_marquee_card', [
                  'featured' => $featuredMarquee,
                  'showWheel' => false,
                  'cardMod' => 'hv2-hero-kpi-marquee-card--section',
                ])
                @if(! empty($featuredFootnote))
                  <p class="hv2-featured-mq-week">{{ $featuredFootnote }}</p>
                @endif
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>
