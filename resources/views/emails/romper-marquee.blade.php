<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<title>SDXperts Marquee</title>
@include('pages.romper-marquee.partials.styles')
<style>
  html, body { margin:0; padding:0; background:#0b1c2e; }
  .rm-shell { width:100%; margin:0; min-height:100vh; }
  img { max-width:100%; }
  .rme-send{
    position:relative;z-index:2;
    max-width:1280px;margin:0 auto;padding:12px 14px 0;
    font-family:Inter,Arial,sans-serif;color:#0b2545;
  }
  .rme-send form{
    display:grid;grid-template-columns:minmax(0,1.4fr) minmax(180px,.8fr) auto;
    gap:10px 12px;align-items:end;
    background:#fff;border-radius:12px;padding:12px;
  }
  .rme-send label{display:block;font-size:13px;font-weight:700;margin:0 0 4px;}
  .rme-send label small{font-weight:500;color:#5b647a;}
  .rme-send select,.rme-send input[type="text"]{
    width:100%;box-sizing:border-box;min-height:44px;
    border:1px solid #d1d5db;border-radius:8px;padding:8px 10px;font-size:14px;background:#fff;
  }
  .rme-send select{min-height:88px;}
  .rme-send .rme-hint{margin:4px 0 0;font-size:12px;color:#8d2d2d;}
  .rme-send .rme-note{margin:4px 0 0;font-size:12px;color:#5b647a;}
  .rme-send .rme-ok{margin:0 0 8px;font-size:13px;font-weight:700;color:#1e9e5b;}
  .rme-send button{
    min-height:44px;padding:8px 18px;border:0;border-radius:8px;
    background:#1f4e8c;color:#fff;font-size:14px;font-weight:700;cursor:pointer;
  }
  @media (max-width:700px){
    .rme-send form{grid-template-columns:1fr;}
    .rme-send button{width:100%;}
  }
</style>
</head>
<body>
@unless(!empty($mailOnly))
<div class="rme-send">
  @if(session('sent'))
    <p class="rme-ok">{{ session('sent') }}</p>
  @endif
  <form method="post" action="{{ route('email-romper-marquee.send') }}">
    @csrf
    <div>
      <label>Recipients <small>(select email(s))</small></label>
      <select name="to_ids[]" multiple required aria-label="Recipients">
        @foreach($contacts ?? [] as $c)
          <option value="{{ $c->id }}" @if(collect(old('to_ids', []))->contains($c->id)) selected @endif>
            {{ trim((string) ($c->name ?? '')) !== '' ? $c->name.' - '.$c->email : $c->email }}
          </option>
        @endforeach
      </select>
      @error('to_ids')
        <p class="rme-hint">{{ $message }}</p>
      @else
        <p class="rme-note">Select at least one recipient.</p>
      @enderror
    </div>
    <div>
      <label>Subject <small>(required)</small></label>
      <input type="text" name="subject" value="{{ old('subject', 'SportsData') }}" required>
      @error('subject')
        <p class="rme-hint">{{ $message }}</p>
      @enderror
    </div>
    <button type="submit">Send</button>
  </form>
</div>
@endunless
@php
  $P = $page ?? [];
  $weather = $P['weather'] ?? [];
  $experts = $P['experts'] ?? [];
  $buzz = $P['buzz'] ?? [];
  $featured = $P['featured'] ?? [];
  $photo = trim((string) ($featured['photo'] ?? ''));
  $photoPublic = $photo !== '' ? public_path(ltrim(parse_url($photo, PHP_URL_PATH) ?: $photo, '/')) : '';
  $photoExists = $photo !== '' && (
    str_starts_with($photo, 'http://') ||
    str_starts_with($photo, 'https://') ||
    ($photoPublic !== '' && file_exists($photoPublic))
  );
  $resultShow = ! empty($featured['result_show']);
  $resultEmoji = (string) ($featured['result_display'] ?? ($resultShow ? ($featured['result_emoji'] ?? '—') : '—'));
  $wagerLabel = trim((string) ($featured['wager_type'] ?? ''));
  if ($wagerLabel === '') {
    $wagerLabel = '—';
  }
  $lineValue = trim((string) ($featured['line'] ?? ''));
  if ($lineValue === '') {
    $lineValue = '—';
  }
  $featuredPeriod = (string) ($featured['period'] ?? 'yday');
  $featuredUrl = (string) ($featured['url'] ?? '');
  if ($featuredUrl === '' || $featuredUrl === '#') {
    $featuredUrl = route('romper-marquee');
  }
  $mood = in_array(($P['mood'] ?? ''), ['morning', 'afternoon', 'evening'], true) ? $P['mood'] : 'morning';
  $registerUrl = route('register');
  $loginUrl = route('login');
  $kpis = $risk['kpis'] ?? [];
  $chartLabel = (string) ($risk['chart']['section_label'] ?? 'Net units by month');
  $heroGreeting = (string) ($weather['greeting'] ?? 'Good Morning');
  $heroName = trim((string) ($weather['name'] ?? ''));
  if ($heroName !== '') {
    $heroName = explode(' ', $heroName)[0] ?? $heroName;
  }
@endphp

<div class="rm-shell is-{{ $mood }}">
  <div class="rm-page">
    <header class="rm-hero">
      <div class="rm-weather-card">
        <div class="rm-weather-icon" aria-hidden="true">
          <span class="rm-weather-emoji">{{ $weather['icon_emoji'] ?? '⛅' }}</span>
        </div>
        <div class="rm-weather-temp">{{ $weather['temp_display'] ?? (($weather['temp'] ?? '25') . '°') }}</div>
        <div class="rm-weather-body">
          <div class="rm-weather-desc">{{ $weather['condition'] ?? 'Partly Cloudy' }}</div>
          @if(!empty($weather['location']))
            <div class="rm-weather-forecast">{{ $weather['location'] }}</div>
          @endif
          @if(!empty($weather['datetime']))
            <div class="rm-weather-when">{{ $weather['datetime'] }}</div>
          @endif
        </div>
      </div>

      <div class="rm-hero-welcome">
        <div class="rm-hero-hello">{{ $heroGreeting }}</div>
        @if($heroName !== '')
          <div class="rm-hero-name">{{ $heroName }}</div>
        @endif
      </div>

      <div class="rm-hero-brand-block">
        <div class="rm-hero-copy-main">
          @if(!empty($mailOnly))
            <div class="rm-hero-mlogo" style="width:52px;height:60px;line-height:60px;text-align:center;border-radius:10px 10px 24px 24px;background:#D85A30;color:#FAEEDA;font-weight:700;font-size:22px;font-family:Arial,sans-serif;border:1px solid #FAEEDA;" aria-hidden="true">M</div>
          @else
          <svg class="rm-hero-mlogo" width="84" height="96" viewBox="0 0 84 96" aria-hidden="true" focusable="false">
            <defs>
              <linearGradient id="rmShieldGradEmail" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#EF9F27"/>
                <stop offset="55%" stop-color="#D85A30"/>
                <stop offset="100%" stop-color="#712B13"/>
              </linearGradient>
            </defs>
            <path d="M42 4 L78 16 L78 46 C78 70 62 86 42 92 C22 86 6 70 6 46 L6 16 Z" fill="url(#rmShieldGradEmail)" stroke="#FAEEDA" stroke-width="1.5"/>
            <path d="M42 14 L70 23 L70 46 C70 64 58 76 42 81 C26 76 14 64 14 46 L14 23 Z" fill="none" stroke="#FAEEDA" stroke-width="0.75" opacity="0.5"/>
            <text x="42" y="50" text-anchor="middle" font-size="22" font-weight="500" fill="#FAEEDA" font-family="sans-serif">M</text>
            <path d="M30 60 L36 56 L42 62 L48 54 L54 60" fill="none" stroke="#FAEEDA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          @endif
          <div class="rm-hero-copy-text">
            <div class="rm-hero-brand">{{ $P['brand'] ?? 'SportsData Odds' }}</div>
            <div class="rm-hero-title">{{ $P['hero_title'] ?? 'SDXperts Marquee' }}</div>
          </div>
        </div>
        <div class="rm-hero-schedule">{{ $P['schedule_note'] ?? 'Mon–Sat after 4:20 • Sun after 11am' }}</div>
      </div>
    </header>

    <div class="rm-grid">
      @include('pages.romper-marquee.partials.badge-cards', ['ticketCards' => $ticketCards ?? []])

      <section class="rm-buzz" aria-label="What's Buzzing">
        <div class="rm-buzz-head">
          <span class="rm-label">What's Buzzing</span>
          <span class="rm-buzz-head-right">
            <span class="rm-date">{{ $P['buzz_date'] ?? now()->format('D · M j') }}</span>
            <span class="rm-bee" aria-hidden="true">🐝</span>
          </span>
        </div>
        <div class="rm-buzz-body">
          <div class="rm-buzz-main">
            @if(!empty($buzz['greeting']))
              <p class="rm-buzz-greeting">{{ $buzz['greeting'] }}</p>
            @endif
            <div class="rm-buzz-copy">
              @foreach(preg_split("/\n{2,}/", (string) ($buzz['body'] ?? '')) ?: [] as $para)
                @if(trim($para) !== '')
                  <p>{!! nl2br(e(trim($para))) !!}</p>
                @endif
              @endforeach
            </div>
          </div>
          @php
            $buzzImage = trim((string) ($buzz['image_url'] ?? ''));
            $buzzLink = trim((string) ($buzz['link_url'] ?? ''));
            $buzzLinkLabel = trim((string) ($buzz['link_label'] ?? ''));
            $buzzHasLink = $buzzLink !== '' && $buzzLinkLabel !== '';
          @endphp
          @if($buzzImage !== '')
            <img class="rm-buzz-photo" src="{{ $buzzImage }}" alt="{{ $buzz['greeting'] ?? "What's Buzzing" }}">
          @endif
        </div>
        @if($buzzHasLink)
          <div class="rm-buzz-foot">
            <a class="rm-buzz-link" href="{{ $buzzLink }}" @if(str_starts_with($buzzLink, 'http')) target="_blank" rel="noopener noreferrer" @endif>{{ $buzzLinkLabel }}</a>
          </div>
        @endif
      </section>

      <section class="rm-marquee" aria-label="SportsData Marquee" data-period="yday">
        <div class="rm-marquee-nav">
          <span class="rm-center">SportsData Marquee</span>
          <span class="rm-side is-active">Y'Day</span>
          <span class="rm-side">Last 7</span>
        </div>

        <a class="rm-marquee-profile" href="{{ $featuredUrl }}">
          <span class="rm-profile-expert" data-rm-view="expert">
            @if($photoExists)
              <img class="rm-photo" src="{{ str_starts_with($photo, 'http') ? $photo : asset(ltrim($photo, '/')) }}" alt="{{ $featured['name'] ?? 'Featured' }}">
            @else
              <span class="rm-photo-fallback" aria-hidden="true">
                {{ strtoupper(substr((string) ($featured['name'] ?? 'M'), 0, 1)) }}
              </span>
            @endif
          </span>
        </a>

        <div class="rm-featured-name">{{ $featured['name'] ?? 'Featured' }}</div>

        <div class="rm-stats">
          <div class="rm-stat">
            <span class="rm-k">Odds</span>
            <span class="rm-v">{{ $featured['odds'] ?? '—' }}</span>
          </div>
          <div class="rm-stat">
            <span class="rm-k">{{ $wagerLabel }}</span>
            <span class="rm-v">{{ $lineValue }}</span>
          </div>
          <div class="rm-stat">
            <span class="rm-k">Result</span>
            <span class="rm-v">
              @if($resultShow)
                <span class="rm-emoji">{{ $resultEmoji }}</span>
              @else
                <span class="rm-v-pending">{{ $resultEmoji }}</span>
              @endif
            </span>
          </div>
        </div>

        @php
          $awayTeam = is_array($featured['away'] ?? null) ? $featured['away'] : [];
          $homeTeam = is_array($featured['home'] ?? null) ? $featured['home'] : [];
          $awayLogo = trim((string) ($awayTeam['logo'] ?? ''));
          $homeLogo = trim((string) ($homeTeam['logo'] ?? ''));
          $awayName = (string) ($awayTeam['name'] ?? 'Away');
          $homeName = (string) ($homeTeam['name'] ?? 'Home');
        @endphp
        <div class="rm-matchup">
          <div class="rm-team-card">
            <img
              class="rm-team-logo"
              src="{{ $awayLogo !== '' ? (str_starts_with($awayLogo, 'http') ? $awayLogo : asset(ltrim($awayLogo, '/'))) : asset('img/nbalogo/noimage.png') }}"
              alt="{{ $awayName }}"
            >
            <span class="rm-team-name">{{ $awayName }}</span>
          </div>
          <div class="rm-matchup-cta">
            <a class="rm-buy-ticket" href="{{ $featuredUrl }}">BUY TICKET</a>
          </div>
          <div class="rm-team-card">
            <img
              class="rm-team-logo"
              src="{{ $homeLogo !== '' ? (str_starts_with($homeLogo, 'http') ? $homeLogo : asset(ltrim($homeLogo, '/'))) : asset('img/nbalogo/noimage.png') }}"
              alt="{{ $homeName }}"
            >
            <span class="rm-team-name">{{ $homeName }}</span>
          </div>
          @if(trim((string) ($featured['event_when'] ?? '')) !== '')
            <div class="rm-event-when">{{ $featured['event_when'] }}</div>
          @endif
        </div>
      </section>
    </div>

    <div class="rm-board">
      <section class="rm-risk" aria-label="All-Time Risk and Return">
        <div class="rm-risk-inner">
          <div class="rm-qual-header">
            <div class="rm-qual-banner">
              <div class="rm-qual-banner-row">
                <div class="rm-qual-banner-title">SDXPERTS</div>
                <div class="rm-qual-banner-logo">
                  <img src="{{ asset('img/MLBGroupOrange.png') }}" alt="SportsData Odds">
                </div>
                <div class="rm-qual-banner-title">MARQUEE</div>
              </div>
              <h2 class="rm-qual-banner-sub">All-Time Risk &amp; Return</h2>
            </div>
          </div>
          <div class="rm-qual-body rm-dash">
            <div class="rm-dash-filters">
              <label class="rm-dash-filter">
                <span>Year</span>
                <select aria-label="Filter by year">
                  <option>All years</option>
                </select>
              </label>
              <label class="rm-dash-filter">
                <span>Month</span>
                <select aria-label="Filter by month">
                  <option>All months</option>
                </select>
              </label>
              <button type="button" class="rm-dash-filter-reset">Reset</button>
            </div>

            <div class="rm-dash-content">
              <div class="rm-dash-kpi-row">
                <div class="rm-dash-kpi">
                  <div class="rm-dash-kpi-label">{{ $kpis['record_label'] ?? 'All-time record' }}</div>
                  <div class="rm-dash-kpi-val">{{ $kpis['record'] ?? '—' }}</div>
                  <div class="rm-dash-kpi-sub">{{ $kpis['win_rate'] ?? '' }}</div>
                </div>
                <div class="rm-dash-kpi">
                  <div class="rm-dash-kpi-label">Net units</div>
                  <div class="rm-dash-kpi-val {{ ((float) ($kpis['net_units_raw'] ?? 0)) >= 0 ? 'is-pos' : 'is-neg' }}">{{ $kpis['net_units'] ?? '—' }}</div>
                  <div class="rm-dash-kpi-sub">{{ $kpis['total_picks'] ?? '' }}</div>
                </div>
                <div class="rm-dash-kpi">
                  <div class="rm-dash-kpi-label">ROI on capital</div>
                  <div class="rm-dash-kpi-val {{ ((float) ($kpis['roi_raw'] ?? 0)) >= 0 ? 'is-pos' : 'is-neg' }}">{{ $kpis['roi'] ?? '—' }}</div>
                  <div class="rm-dash-kpi-sub">{{ $kpis['risked_sub'] ?? '' }}</div>
                </div>
                <div class="rm-dash-kpi">
                  <div class="rm-dash-kpi-label">Monthly ledger</div>
                  <div class="rm-dash-kpi-val">{{ $kpis['monthly_ledger'] ?? '—' }}</div>
                  <div class="rm-dash-kpi-sub">{{ $kpis['monthly_ledger_sub'] ?? '' }}</div>
                </div>
              </div>
              <div class="rm-dash-kpi-row rm-dash-kpi-row--3">
                <div class="rm-dash-kpi">
                  <div class="rm-dash-kpi-label">Profit days</div>
                  <div class="rm-dash-kpi-val is-pos">{{ $kpis['profit_days'] ?? '—' }}</div>
                  <div class="rm-dash-kpi-sub">{{ $kpis['profit_days_sub'] ?? '' }}</div>
                </div>
                <div class="rm-dash-kpi">
                  <div class="rm-dash-kpi-label">Loss days</div>
                  <div class="rm-dash-kpi-val is-neg">{{ $kpis['loss_days'] ?? '—' }}</div>
                  <div class="rm-dash-kpi-sub">{{ $kpis['loss_days_sub'] ?? '' }}</div>
                </div>
                <div class="rm-dash-kpi">
                  <div class="rm-dash-kpi-label">Best day</div>
                  <div class="rm-dash-kpi-val is-pos">{{ $kpis['best_day'] ?? '—' }}</div>
                  <div class="rm-dash-kpi-sub">{{ $kpis['best_day_sub'] ?? '' }}</div>
                </div>
                <div class="rm-dash-kpi">
                  <div class="rm-dash-kpi-label">Worst day</div>
                  <div class="rm-dash-kpi-val is-neg">{{ $kpis['worst_day'] ?? '—' }}</div>
                  <div class="rm-dash-kpi-sub">{{ $kpis['worst_day_sub'] ?? '' }}</div>
                </div>
              </div>
              <div class="rm-dash-section-label">{{ $chartLabel }}</div>
              <div class="rm-dash-section-label">Monthly breakdown</div>
              <div class="rm-dash-month-grid">
                @forelse($riskMonths ?? [] as $mo)
                  <div class="rm-dash-mo {{ !empty($mo['win']) ? 'is-win' : 'is-lose' }}">
                    <div class="rm-dash-mo-name">{{ $mo['name'] ?? '' }}</div>
                    <div class="rm-dash-mo-rec">{{ $mo['rec'] ?? '' }}</div>
                    <div class="rm-dash-mo-net {{ !empty($mo['win']) ? 'is-pos' : 'is-neg' }}">{{ $mo['net'] ?? '' }}</div>
                  </div>
                @empty
                  <p class="rm-dash-status">No spotlight records yet.</p>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="rm-experts" aria-label="SDXperts" data-rm-experts-period="yday">
        <div class="rm-experts-box">
          <div class="rm-experts-head">
            <div class="rm-experts-switch">
              <div class="rm-experts-tabs" role="tablist" aria-label="SDXperts period">
                <button type="button" class="rm-experts-tab is-active" role="tab" id="rm-experts-tab-yday" aria-selected="true" aria-controls="rm-experts-panel-yday" data-rm-experts-period="yday">Y'day</button>
                <button type="button" class="rm-experts-tab" role="tab" id="rm-experts-tab-today" aria-selected="false" aria-controls="rm-experts-panel-today" data-rm-experts-period="today">Today</button>
              </div>
              <div class="rm-experts-brand">SDXPERTS</div>
            </div>
          </div>
          @php
            $expertPanels = [
              'yday' => [
                'rows' => array_slice(array_values($experts), 0, 4),
                'tag' => "Y'day",
                'record' => 'yday',
                'summary' => "Combined Y'day",
                'sub' => "Yesterday's results",
              ],
              'today' => [
                'rows' => array_slice(array_values($P['experts_today'] ?? []), 0, 4),
                'tag' => 'Today',
                'record' => 'record',
                'summary' => 'Combined Today',
                'sub' => "Today's results",
              ],
            ];
          @endphp
          @foreach($expertPanels as $panelKey => $panel)
            @php
              $panelWins = 0;
              $panelLosses = 0;
              foreach ($panel['rows'] as $panelRow) {
                if (preg_match('/^(\d+)\s*-\s*(\d+)/', (string) ($panelRow[$panel['record']] ?? ''), $panelMatch)) {
                  $panelWins += (int) $panelMatch[1];
                  $panelLosses += (int) $panelMatch[2];
                }
              }
              $panelTotal = $panelWins + $panelLosses;
              $panelRate = $panelTotal > 0 ? (int) round(($panelWins / $panelTotal) * 100) : 0;
            @endphp
            <div class="rm-experts-panel" id="rm-experts-panel-{{ $panelKey }}" role="tabpanel" data-rm-experts-panel="{{ $panelKey }}" @if($panelKey !== 'yday') hidden @endif>
              <p class="rm-experts-sub">{{ $panel['sub'] }}</p>
              @foreach($panel['rows'] as $rank => $expert)
                @php
                  $expPhoto = trim((string) ($expert['photo'] ?? ''));
                  $expPhotoPublic = $expPhoto !== '' ? public_path(ltrim(parse_url($expPhoto, PHP_URL_PATH) ?: $expPhoto, '/')) : '';
                  $expPhotoOk = $expPhoto !== '' && (
                    str_starts_with($expPhoto, 'http://') ||
                    str_starts_with($expPhoto, 'https://') ||
                    ($expPhotoPublic !== '' && file_exists($expPhotoPublic))
                  );
                  $expUrl = (string) ($expert['url'] ?? '#');
                  $panelRecord = (string) ($expert[$panel['record']] ?? '0-0');
                  $l10 = (string) ($expert['l10'] ?? '0-0');
                  $isTrophy = $panelKey === 'yday' && !empty($expert['is_trophy']);
                  $l10Tone = 'push';
                  if (preg_match('/^(\d+)\s*-\s*(\d+)/', $l10, $l10Match)) {
                    $l10Wins = (int) $l10Match[1];
                    $l10Losses = (int) $l10Match[2];
                    $l10Tone = $l10Wins > $l10Losses ? 'win' : ($l10Wins === $l10Losses ? 'push' : 'loss');
                  }
                @endphp
                <a class="rm-expert" href="{{ $expUrl }}" @if($expUrl !== '#' && $expUrl !== '') target="_blank" rel="noopener" @endif>
                  <span class="rm-expert-rank">{{ $rank + 1 }}</span>
                  @if($expPhotoOk)
                    <img class="rm-avatar rm-avatar-img" src="{{ str_starts_with($expPhoto, 'http') ? $expPhoto : asset(ltrim($expPhoto, '/')) }}" alt="{{ $expert['name'] ?? '' }}">
                  @else
                    <span class="rm-avatar">{{ $expert['initials'] ?? $panelRecord }}</span>
                  @endif
                  <div class="rm-expert-meta">
                    <div class="rm-expert-name">{{ $expert['name'] ?? '' }}</div>
                    <div class="rm-expert-yday">
                      <span class="rm-expert-tag">{{ $panel['tag'] }}</span> {{ $panelRecord }}
                    </div>
                  </div>
                  <span class="rm-expert-trophy-col">
                    @if($isTrophy)
                      <span class="rm-expert-trophy" title="Undefeated" aria-label="Undefeated">🏆</span>
                    @endif
                  </span>
                  <span class="rm-l10 rm-l10--{{ $l10Tone }}">
                    <span class="rm-l10-k">L10</span>
                    <span class="rm-l10-num">{{ $l10 }}</span>
                  </span>
                </a>
              @endforeach
              <div class="rm-experts-summary">
                <div class="rm-experts-summary-k">{{ $panel['summary'] }}</div>
                <div class="rm-experts-summary-v">{{ $panelWins }}-{{ $panelLosses }}</div>
                <div class="rm-experts-summary-rate">{{ $panelTotal > 0 ? $panelRate . '% win rate' : 'No results yet' }}</div>
                @if($panelTotal > 0)
                  <div class="rm-experts-bar" role="img" aria-label="{{ $panelWins }} wins, {{ $panelLosses }} losses">
                    <span class="rm-experts-bar-win" style="width: {{ $panelRate }}%"></span>
                    <span class="rm-experts-bar-loss" style="width: {{ 100 - $panelRate }}%"></span>
                  </div>
                  <div class="rm-experts-bar-key">
                    <span>{{ $panelWins }} wins</span>
                    <span>{{ $panelLosses }} losses</span>
                  </div>
                @endif
              </div>
            </div>
          @endforeach
          <a class="rm-experts-all" href="https://www.playbooksports.com/sdexperts/" target="_blank" rel="noopener noreferrer">See all <span aria-hidden="true">→</span></a>
        </div>
      </section>
    </div>

    <footer class="rm-authbar">
      <div class="rm-auth-left">
        <div class="rm-auth-form">
          <a class="rm-btn rm-btn-register" href="{{ $registerUrl }}">Register</a>
          <input type="email" name="email" placeholder="Type your email..." aria-label="Email" disabled>
          <a class="rm-btn rm-btn-signin" href="{{ $loginUrl }}">Sign in</a>
        </div>
      </div>
      <div class="rm-auth-right">
        <img class="rm-auth-flag" src="{{ asset('img/romper-marquee/us.svg') }}" alt="United States" width="28" height="21">
        <div class="rm-tagline">{{ $P['tagline'] ?? 'May The Ball Bounce Our Way' }}</div>
      </div>
    </footer>
  </div>
</div>
@unless(!empty($mailOnly))
<script src="{{ asset('js/modules/romper-marquee/experts-period.js') }}?v=1" defer></script>
@endunless
</body>
</html>
