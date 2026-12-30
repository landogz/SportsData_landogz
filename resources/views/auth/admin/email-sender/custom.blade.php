@extends('auth.layouts')

@section('content')
<style>
  .email-custom-wrap{padding:1rem;}
  .email-custom-grid{display:grid;grid-template-columns:minmax(0,300px) minmax(0,1fr);gap:1.5rem;align-items:flex-start;max-width:100%;}
  /* overflow:visible so nested Bootstrap modals are not clipped (fixed dialog + body backdrop) */
  .email-custom-card{background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.06);border:1px solid #e5e7eb;overflow:visible;position:sticky;top:12px;}
  .email-custom-card-header{padding:0.85rem 1.1rem;border-bottom:1px solid #e5e7eb;background:linear-gradient(90deg,#0f172a,#1e293b);color:#f9fafb;display:flex;align-items:center;justify-content:space-between;}
  .email-custom-card-header h2{margin:0;font-size:1rem;font-weight:600;}
  .email-custom-card-header span{font-size:0.8rem;opacity:0.8;}
  .email-custom-card-body{padding:1rem 1.1rem 1.25rem;}
  .email-custom-field{margin-bottom:0.85rem;}
  .email-custom-field label{display:flex;justify-content:space-between;align-items:center;font-size:0.85rem;font-weight:600;color:#111827;margin-bottom:0.25rem;}
  .email-custom-field small{font-size:0.75rem;color:#6b7280;font-weight:400;margin-left:0.3rem;}
  .email-custom-field input[type="text"],
  .email-custom-field textarea{width:100%;border-radius:8px;border:1px solid #d1d5db;padding:0.4rem 0.55rem;font-size:0.84rem;}
  .email-custom-field textarea{min-height:80px;resize:vertical;}
  .email-custom-hint{font-size:0.75rem;color:#6b7280;margin-top:0.25rem;}
  .email-preview-frame{background:#e5e7eb;padding:0.75rem;overflow-x:auto;min-width:0;}
  .email-preview-inner{background:#e8e4de;border-radius:8px;overflow-x:auto;overflow-y:auto;max-height:80vh;min-width:0;}
  .email-preview-inner.email-preview--google{background:#F5F5F5;padding:12px;border-radius:8px;}
  .email-custom-fragment-root{background:#e8e4de;border-radius:0 0 8px 8px;}
  .email-preview-inner.email-preview--google .email-custom-fragment-root{background:transparent;border-radius:8px;margin-top:8px;}
  .email-fragment-panel{width:100%;}
  .email-controls-google{display:none;}
  .email-controls-sportsdata{display:block;}
  .email-controls-romper{display:none;}
  .email-controls-marquee{display:none;}
  .email-preview-inner.email-preview--romper{background:#d6d3ce;}
  .email-preview-inner.email-preview--marquee{background:#0b1c2e;padding:0;}
  @media (max-width: 767px){.email-preview-frame.email-preview-frame--morning{padding:0;margin:0 -1rem;}}
  /* Two-column email needs the full page width to preview. */
  .email-custom-grid.email-custom-grid--morning{grid-template-columns:minmax(0,1fr);}
  .email-custom-grid--morning .email-custom-card{position:static;}
  .email-fragment-marquee-frame{display:block;width:100%;min-height:70vh;height:80vh;border:0;background:#0b1c2e;}
  .email-custom-hidden{display:none;}
  .email-google-section{border:1px solid #e5e7eb;border-radius:10px;margin-bottom:0.75rem;background:#fafafa;overflow:visible;}
  .email-google-section summary{
    list-style:none;
    cursor:pointer;
    padding:0.75rem 0.85rem;
    margin:0;
    font-size:0.82rem;
    font-weight:700;
    color:#374151;
    background:#f3f4f6;
    display:flex;
    align-items:center;
    justify-content:space-between;
  }
  .email-google-section summary::-webkit-details-marker{display:none;}
  .email-google-section summary::after{
    content:'▾';
    font-size:0.75rem;
    color:#6b7280;
  }
  .email-google-section[open] summary::after{content:'▴';}
  .email-google-section-body{padding:0.75rem;}
  .email-custom-send-btn{width:100%; margin-top:1rem;}
  .email-custom-loading-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.35);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
    padding:1rem;
  }
  .email-custom-loading-box{
    width:min(520px, 100%);
    background:#0f172a;
    color:#fff;
    border-radius:12px;
    padding:1rem 1.25rem;
    box-shadow:0 10px 30px rgba(0,0,0,0.35);
    display:flex;
    gap:0.75rem;
    align-items:center;
    justify-content:flex-start;
  }
  .email-custom-loading-spinner{
    width:18px;
    height:18px;
    border-radius:50%;
    border:2px solid rgba(255,255,255,0.35);
    border-top-color:#fff;
    animation: email-custom-spin 0.8s linear infinite;
    flex-shrink:0;
  }
  @keyframes email-custom-spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
  @media(max-width:992px){
    .email-custom-grid{grid-template-columns:1fr;}
    .email-custom-card{position:static;top:auto;}
    .email-fragment-marquee-frame{min-height:55vh;height:65vh;}
  }
  .email-phone-board-modal .modal-content{border-radius:10px;}
  .email-phone-board-modal-header{background:linear-gradient(90deg,#0f172a,#1e293b);color:#f8fafc;border-bottom:1px solid #334155;}
  .email-phone-board-modal-header .modal-title{color:#f8fafc;font-size:1rem;}
  .email-phone-board-modal-body{font-size:0.875rem;max-height:min(78vh,720px);}
  .email-phone-board-modal .email-phone-team-thumb,.email-phone-board-modal .email-phone-st-thumb{background:#fff;}
  .email-phone-board-modal .ec-pb-board-table{font-size:0.8125rem;}
  .email-phone-board-modal .ec-pb-board-table thead th{font-size:0.75rem;white-space:nowrap;vertical-align:middle;}
  .email-phone-board-modal .ec-pb-board-table td,.email-phone-board-modal .ec-pb-board-table th{border-color:#dee2e6;}
  .email-phone-board-modal .ec-pb-team-select,.email-phone-board-modal .ec-pb-st-select{min-width:5.5rem;max-width:9rem;}
  .email-phone-board-modal .ec-pb-td .form-control-sm{min-width:2.5rem;}
</style>

@include('auth.partials.admin-page-header', [
  'title' => 'Custom Email Template Preview',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Email Sender', 'url' => route('email-sender.index')],
    ['label' => 'Custom Template Preview'],
  ],
  'subtitle' => 'Update fields to preview the custom email template live.',
])

<section class="section email-custom-wrap">
  <div class="email-custom-grid">
    <!-- LEFT: Controls -->
    <div class="email-custom-card">
      <div class="email-custom-card-header">
        <h2>Template Controls</h2>
        <span>Update fields to see live preview</span>
      </div>
      <div class="email-custom-card-body">
        <form action="{{ route('email-sender.send') }}" method="POST" enctype="multipart/form-data" id="customEmailSendForm">
          @csrf
          <div class="email-custom-field">
            <label>Email layout <small>(wrapper for sent message)</small></label>
            <select name="template" id="emailTemplateSelect" class="form-select">
              <option value="blank" selected>SportsData (current)</option>
              <option value="romper_room">Romper Room (4-column Playbook)</option>
              <option value="romper_marquee">SDXperts Marquee</option>
              <option value="google">Google-style</option>
              <option value="morning_scoreboard">Morning Scoreboard</option>
            </select>
            <div class="email-custom-hint">SportsData: classic blackbook layout. Romper Room: Marc 4-column mockup with LIVE SPORTS MARQUEE (PB-SDX /fetch-data). SDXperts Marquee: live <a href="{{ url('/email-romper-marquee') }}">/email-romper-marquee</a> snapshot. Google-style: three independent sections. Morning Scoreboard: RECAP banner, weather, Sports Recap, KPIs, Marquee and The Pulse with day pass and live chat buttons.</div>
          </div>
          <div class="email-custom-field">
            <label>Recipients <small>(select email(s))</small></label>
            <select id="customRecipientsSelect" name="to_ids[]" class="form-select" multiple>
              @foreach($contacts as $c)
                <option value="{{ $c->id }}">
                  {{ $c->email ? ($c->name ? $c->name . ' - ' . $c->email : $c->email) : 'ID: ' . $c->id }}
                </option>
              @endforeach
            </select>
            <div class="email-custom-hint" id="customRecipientsHint" hidden>Select at least one recipient.</div>
          </div>

          <div class="email-custom-field">
            <label>Subject <small>(required)</small></label>
            <input type="text" name="subject" id="customEmailSubject" value="SportsData" required>
          </div>

          <textarea id="customEmailBody" name="body" class="email-custom-hidden"></textarea>

        @php
          $gSec = config('email_google_style.sections');
        @endphp

        <div id="emailControlsSportsdata" class="email-controls-sportsdata">
        @php
          $savedBuzz = $romperBuzz ?? app(\App\Services\RomperLobby\RomperBuzzContentService::class)->get();
          $buzzGreetingValue = $savedBuzz['greeting'] ?? '🌅 Good Morning Everyone 🌿 Taco Tue, March 17th 🍀';
          $buzzBodyValue = $savedBuzz['body'] ?? '';
        @endphp
        <div class="email-custom-field">
          <label>Buzzing greeting <small>(SportsData + Google section 1 phone canvas · Romper Lobby)</small></label>
          <input type="text" id="ec-buzz-greeting" name="buzz_greeting" value="{{ $buzzGreetingValue }}">
        </div>
        <div class="email-custom-field">
          <label>Buzzing body <small>(SportsData + Google section 1 phone canvas · Romper Lobby)</small></label>
          <textarea id="ec-buzz-body" name="buzz_body">{{ $buzzBodyValue }}</textarea>
          <div class="email-custom-hint">Paragraphs are preserved; emojis allowed. Click Save to Lobby to publish on <a href="{{ url('/romper-lobby') }}" target="_blank" rel="noopener">/romper-lobby</a>. This Lobby store is also on <a href="{{ url('/romper-lobby-marquee-photos') }}" target="_blank" rel="noopener">Photos &amp; copy</a>. <a href="{{ url('/romper-marquee') }}" target="_blank" rel="noopener">/romper-marquee</a> uses its own buzz on the <a href="{{ url('/romper-lobby-marquee-photos') }}?tab=marquee">Marquee tab</a>.</div>
          <div class="d-flex flex-wrap gap-2 mt-2">
            <button type="button" id="ec-save-buzz-lobby" class="btn btn-sm btn-warning">Save to Lobby</button>
            <a href="{{ url('/romper-lobby') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">Open Lobby</a>
          </div>
        </div>
        </div>

        @php
          $rrCfg = config('email_romper_room');
          $rrLm = $rrCfg['live_marquee'] ?? [];
          $rrMm = $rrCfg['magic_marquee'] ?? [];
          $savedMarquee = $romperMarquee ?? app(\App\Services\RomperLobby\RomperMarqueeContentService::class)->get();
        @endphp
        <div id="emailControlsMarquee" class="email-controls-marquee">
          <p class="email-custom-hint" style="margin-bottom:0.75rem;">Sends the live SDXperts Marquee snapshot (hero, What's Buzzing, 5-pack, tickets, Risk &amp; Return, Y'day rail). Recipients and subject still apply. Open the standalone send page at <a href="{{ url('/email-romper-marquee') }}">/email-romper-marquee</a>.</p>
        </div>
        <div id="emailControlsMorning" style="display:none;">
          <p class="email-custom-hint" style="margin-bottom:0.75rem;">Uses the greeting and body above with the latest Sports Recap, KPIs, Marquee pick and The Pulse. The weather card is a sample: recipients with an IP get their local weather and name, and everyone else gets a login button. Buttons open <a href="{{ url('/subscriptions') }}" target="_blank" rel="noopener">/subscriptions</a> and <a href="{{ url('/live-chat') }}" target="_blank" rel="noopener">/live-chat</a>. Sending also saves this greeting and body to the Lobby.</p>
        </div>
        <div id="emailControlsRomper" class="email-controls-romper">
          <p class="email-custom-hint" style="margin-bottom:0.75rem;">LIVE SPORTS MARQUEE connects to Playbook SDXperts via <code>/fetch-data</code>. Edit headline and odds below, then Save Marquee to Lobby for <a href="{{ url('/romper-lobby') }}" target="_blank" rel="noopener">/romper-lobby</a>.</p>
          <div class="email-custom-field">
            <label>Marquee badge</label>
            <input type="text" id="ec-rr-marquee-badge" value="{{ $savedMarquee['badge'] ?? ($rrLm['badge'] ?? 'LIVE SPORTS MARQUEE') }}">
          </div>
          <div class="email-custom-field">
            <label>Marquee headline / score <small>(Romper Lobby score line)</small></label>
            <input type="text" id="ec-rr-marquee-headline" value="{{ $savedMarquee['score'] ?? ($rrLm['headline'] ?? 'BREAKING: Check today\'s top play') }}">
          </div>
          <div class="email-custom-field">
            <label>Marquee odds / streak / trend <small>(manual override · Romper Lobby)</small></label>
            <div class="d-flex flex-wrap gap-2">
              <input type="text" id="ec-rr-marquee-odds" placeholder="Odds" value="{{ $savedMarquee['odds'] ?? ($rrLm['odds'] ?? '+450') }}" style="flex:1;min-width:4rem;">
              <input type="text" id="ec-rr-marquee-streak" placeholder="Streak" value="{{ $savedMarquee['streak'] ?? ($rrLm['streak'] ?? '12-1') }}" style="flex:1;min-width:4rem;">
              <input type="text" id="ec-rr-marquee-trend" placeholder="Trend" value="{{ $savedMarquee['trend'] ?? ($rrLm['trend'] ?? '98% UP') }}" style="flex:1;min-width:4rem;">
            </div>
            <div class="d-flex flex-wrap gap-2 mt-2">
              <button type="button" id="ec-save-marquee-lobby" class="btn btn-sm btn-warning">Save Marquee to Lobby</button>
              <a href="{{ url('/romper-lobby') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">Open Lobby</a>
            </div>
          </div>
          <div class="email-custom-field">
            <label>Marquee hero image <small>(upload for preview; embeds in sent HTML)</small></label>
            <input type="file" id="ec-rr-marquee-hero-file" accept="image/*">
          </div>
          <div class="email-custom-field">
            <label>Magic Marquee label</label>
            <input type="text" id="ec-rr-magic-label" value="{{ $rrMm['label'] ?? 'Magic Marquee' }}">
          </div>
          <div class="email-custom-field">
            <label>Magic Marquee time</label>
            <input type="text" id="ec-rr-magic-time" value="{{ $rrMm['time'] ?? 'Update Aft 4:20pm' }}">
          </div>
        </div>

        <div id="emailControlsGoogle" class="email-controls-google">
          <p class="email-custom-hint" style="margin-bottom:0.75rem;">Each section is a separate module (alternate layout). Upload one image per section for the phone/hero column.</p>

          @foreach([1 => 'Mint · text left / image right', 2 => 'Blue · image left / text right', 3 => 'Gold · text left / image right'] as $n => $title)
          <details class="email-google-section" {{ $n === 1 ? 'open' : '' }}>
            <summary>Section {{ $n }} — {{ $title }}</summary>
            <div class="email-google-section-body">
            <div class="email-custom-field">
              <label>Top label</label>
              <input type="text" name="google_{{ $n }}_label" id="google_{{ $n }}_label" value="{{ old('google_'.$n.'_label', $gSec[$n-1]['label'] ?? '') }}">
            </div>
            <div class="email-custom-field">
              <label>Right label <small>(optional, e.g. Marquee)</small></label>
              <input type="text" name="google_{{ $n }}_label_right" id="google_{{ $n }}_label_right" value="{{ old('google_'.$n.'_label_right', $gSec[$n-1]['label_right'] ?? '') }}">
            </div>
            <div class="email-custom-field">
              <label>Sub-label <small>(optional, e.g. CHROME)</small></label>
              <input type="text" name="google_{{ $n }}_sublabel" id="google_{{ $n }}_sublabel" value="{{ old('google_'.$n.'_sublabel', $gSec[$n-1]['sublabel'] ?? '') }}">
            </div>
            @if($n === 2)
            @php $g2 = $gSec[1] ?? []; @endphp
            <div class="email-custom-field">
              <label>Sport banner + phone overlay <small>(NBA / CFB / NFL / CBB)</small></label>
              <select name="google_2_format" id="google_2_format" class="form-select">
                @php $g2f = old('google_2_format', $gSec[1]['format'] ?? 'NBA4core'); @endphp
                <option value="NBA4core" {{ $g2f === 'NBA4core' ? 'selected' : '' }}>NBA 4 CORE</option>
                <option value="CFB4core" {{ $g2f === 'CFB4core' ? 'selected' : '' }}>CFB 4 CORE</option>
                <option value="NFL4core" {{ $g2f === 'NFL4core' ? 'selected' : '' }}>NFL 4 CORE</option>
                <option value="CBB4core" {{ $g2f === 'CBB4core' ? 'selected' : '' }}>CBB 4 CORE</option>
              </select>
            </div>
            <div class="email-custom-field">
              <label>Manual Y'Day Left <small>(box 1)</small></label>
              <input type="text" name="google_2_manual_yday_left" id="google_2_manual_yday_left" maxlength="20" value="{{ old('google_2_manual_yday_left', $gSec[1]['manual_yday_left'] ?? '0') }}">
            </div>
            <div class="email-custom-field">
              <label>Manual Y'Day Right <small>(box 2)</small></label>
              <input type="text" name="google_2_manual_yday_right" id="google_2_manual_yday_right" maxlength="20" value="{{ old('google_2_manual_yday_right', $gSec[1]['manual_yday_right'] ?? '0') }}">
            </div>
            <div class="email-custom-field">
              <label>Manual YTD Left <small>(box 3)</small></label>
              <input type="text" name="google_2_manual_ytd_left" id="google_2_manual_ytd_left" maxlength="20" value="{{ old('google_2_manual_ytd_left', $gSec[1]['manual_ytd_left'] ?? '0') }}">
            </div>
            <div class="email-custom-field">
              <label>Manual YTD Right <small>(box 4)</small></label>
              <input type="text" name="google_2_manual_ytd_right" id="google_2_manual_ytd_right" maxlength="20" value="{{ old('google_2_manual_ytd_right', $gSec[1]['manual_ytd_right'] ?? '0') }}">
            </div>
            <div class="email-custom-field">
              <label>Phone board <small>(inside phone)</small></label>
              <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#emailGooglePhoneBoardModal" id="emailGooglePhoneBoardOpen">Edit phone board</button>
                <span class="text-muted small" id="emailGooglePhoneBoardSummary" style="max-width:100%;"></span>
              </div>
              <div class="email-custom-hint">Band, matchups, line / play / st, and rows 3–4.</div>
            </div>

            @include('auth.admin.email-sender.phone-board-modal', ['g2' => $g2])
            @endif
            <div class="email-custom-field">
              <label>Headline</label>
              <input type="text" name="google_{{ $n }}_headline" id="google_{{ $n }}_headline" value="{{ old('google_'.$n.'_headline', $gSec[$n-1]['headline'] ?? '') }}">
            </div>
            <div class="email-custom-field">
              <label>Body</label>
              <textarea name="google_{{ $n }}_body" id="google_{{ $n }}_body" rows="5">{{ old('google_'.$n.'_body', $gSec[$n-1]['body'] ?? '') }}</textarea>
            </div>
            <div class="email-custom-field">
              <label>Button text</label>
              <input type="text" name="google_{{ $n }}_cta_text" id="google_{{ $n }}_cta_text" value="{{ old('google_'.$n.'_cta_text', $gSec[$n-1]['cta_text'] ?? '') }}">
            </div>
            <div class="email-custom-field">
              <label>Button URL</label>
              <input type="text" name="google_{{ $n }}_cta_url" id="google_{{ $n }}_cta_url" value="{{ old('google_'.$n.'_cta_url', $gSec[$n-1]['cta_url'] ?? 'https://sportsdata.com/lobby') }}">
            </div>
            @if($n === 3)
            <div class="email-custom-field">
              <label>Win <small>(Section 3 left panel)</small></label>
              <input type="text" name="google_3_win" id="google_3_win" value="{{ old('google_3_win', $gSec[2]['s3_win'] ?? '3') }}">
            </div>
            <div class="email-custom-field">
              <label>Loss <small>(Section 3 left panel)</small></label>
              <input type="text" name="google_3_loss" id="google_3_loss" value="{{ old('google_3_loss', $gSec[2]['s3_loss'] ?? '2') }}">
            </div>
            @endif
            </div>
          </details>
          @endforeach
        </div>
        <div class="email-custom-field">
          <button
            type="submit"
            id="customSendBtn"
            class="btn btn-primary email-custom-send-btn"
            disabled
          >
            Send Email
          </button>
        </div>
        </form>
      </div>
    </div>

    <!-- RIGHT: Preview -->
    <div class="email-custom-card">
      <div class="email-custom-card-header">
        <h2>Live Preview</h2>
        <span>Matches Custom email template layout</span>
      </div>
      <div class="email-custom-card-body email-preview-frame">
        <div class="email-preview-inner" id="emailPreviewInner">
          <div id="emailCustomFragmentRoot" class="email-custom-fragment-root">
            <div id="emailFragmentSportsdata" class="email-fragment-panel">
              {!! view('emails.bulk-email-blackbook-preview-fragment')->render() !!}
            </div>
            <div id="emailFragmentGoogle" class="email-fragment-panel" style="display:none;">
              {!! view('emails.bulk-email-google-content-fragment')->render() !!}
            </div>
            <div id="emailFragmentRomperRoom" class="email-fragment-panel" style="display:none;">
              {!! view('emails.romper-room.preview-fragment', ['resultsCenter' => $resultsCenter ?? null])->render() !!}
            </div>
            <div id="emailFragmentMorning" class="email-fragment-panel" style="display:none;">
              {!! view('emails.morning-scoreboard.preview-fragment', ['resultsCenter' => $resultsCenter ?? null, 'romperBuzz' => $savedBuzz])->render() !!}
            </div>
            <div id="emailFragmentMarquee" class="email-fragment-panel" style="display:none;">
              <iframe id="emailFragmentMarqueeFrame" class="email-fragment-marquee-frame" title="SDXperts Marquee email" src="about:blank" data-src="{{ route('email-romper-marquee.preview') }}"></iframe>
            </div>
        </div>
      </div>
    </div>

<div id="emailCustomLoadingOverlay" class="email-custom-loading-overlay" aria-hidden="true">
  <div id="emailCustomLoadingBox" class="email-custom-loading-box">
    <div class="email-custom-loading-spinner" aria-hidden="true"></div>
    <div class="email-custom-loading-text">Sending email... please wait</div>
  </div>
</div>

<script>
  (function(){
    /** Phone board modal: move to <body> so it is not clipped by .email-custom-card overflow (only backdrop was visible). */
    (function relocatePhoneBoardModalToBody() {
      const modal = document.getElementById('emailGooglePhoneBoardModal');
      const form = document.getElementById('customEmailSendForm');
      if (!modal || !form || modal.parentElement === document.body) return;
      modal.querySelectorAll('input[name], select[name], textarea[name]').forEach((el) => {
        el.setAttribute('form', form.id);
      });
      document.body.appendChild(modal);
    })();

    const phoneBoardImgUrl = (path) => {
      const p = String(path || '').trim();
      if (!p) return '';
      if (/^https?:\/\//i.test(p) || p.startsWith('//')) return p;
      return p.startsWith('/') ? p : ('/' + p.replace(/^\/+/, ''));
    };

    const setPhoneBoardTeamCell = (el, abbr, logoPath) => {
      if (!el) return;
      const src = phoneBoardImgUrl(logoPath);
      if (src) {
        el.innerHTML = '<img src="' + src.replace(/"/g, '&quot;') + '" alt="" style="max-height:14px;max-width:40px;vertical-align:middle;object-fit:contain;display:inline-block;" />';
      } else {
        el.textContent = abbr || '';
      }
    };

    const setPhoneBoardStCell = (el, raw) => {
      if (!el) return;
      let v = String(raw || '').trim();
      const emojiToPng = { '🗑': 'trash.png', '🗑️': 'trash.png', '💰': 'money.png' };
      if (emojiToPng[v]) v = emojiToPng[v];
      if (/\.png$/i.test(v) && !/[\\/]/.test(v)) {
        const src = '/img/adds/' + v.replace(/^.*\//, '');
        el.innerHTML = '<img src="' + src.replace(/"/g, '&quot;') + '" alt="" style="max-height:14px;max-width:14px;vertical-align:middle;object-fit:contain;display:inline-block;" />';
        return;
      }
      el.textContent = v;
    };

    const teamAbbrFromRecord = (t) => {
      const a = String(t.team_abbreviation || '').trim();
      if (a) return a;
      const name = String(t.team_name || '').trim();
      if (name) {
        const parts = name.split(/\s+/).filter(Boolean);
        const initials = parts.slice(0, 3).map((w) => (w[0] || '').toUpperCase()).join('');
        if (initials) return initials.substring(0, 8);
        return name.substring(0, 10);
      }
      return String(t.team_id || '');
    };

    const emailPhoneBoardTeamsCache = {};
    const TEAM_URLS_FALLBACK = {
      NBA4core: '/nba4/get-teams',
      CFB4core: '/cfb4/get-teams',
      NFL4core: '/nfl4/get-teams',
      CBB4core: '/cbb4/get-teams',
    };
    const parsePhoneBoardTeamsUrls = (modal) => {
      const raw = modal.getAttribute('data-teams-urls') || modal.dataset.teamsUrls || '';
      if (!raw) return {};
      try {
        return JSON.parse(raw);
      } catch (e) {
        return {};
      }
    };
    const resolvePhoneBoardFetchUrl = (urls, fmt) => {
      const pick = urls[fmt] || urls.NBA4core || TEAM_URLS_FALLBACK[fmt] || TEAM_URLS_FALLBACK.NBA4core || '';
      if (!pick) return '';
      if (/^https?:\/\//i.test(pick)) return pick;
      const base = window.location.origin || '';
      return base + (pick.startsWith('/') ? pick : '/' + pick);
    };
    const initEmailPhoneBoardModal = async () => {
      const modal = document.getElementById('emailGooglePhoneBoardModal');
      if (!modal) return;
      const urls = parsePhoneBoardTeamsUrls(modal);
      const fmtEl = document.getElementById('google_2_format');
      const fmt = fmtEl ? fmtEl.value : 'NBA4core';
      const url = resolvePhoneBoardFetchUrl(urls, fmt);
      if (!emailPhoneBoardTeamsCache[fmt]) {
        if (!url) {
          console.warn('Phone board: no teams URL for format', fmt);
          emailPhoneBoardTeamsCache[fmt] = [];
        } else {
          try {
            const r = await fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const j = await r.json();
            if (j.success && Array.isArray(j.teams)) {
              emailPhoneBoardTeamsCache[fmt] = j.teams;
            } else {
              emailPhoneBoardTeamsCache[fmt] = [];
            }
          } catch (e) {
            console.error('Phone board teams fetch failed', e);
            emailPhoneBoardTeamsCache[fmt] = [];
          }
        }
      }
      const teams = emailPhoneBoardTeamsCache[fmt] || [];

      modal.querySelectorAll('.email-phone-team-select').forEach((sel) => {
        const attachOnce = sel.dataset.emailPhoneInit !== '1';
        if (attachOnce) sel.dataset.emailPhoneInit = '1';
        const abbrInputId = sel.dataset.abbrInput;
        const logoInputId = sel.dataset.logoInput;
        const thumbId = sel.dataset.thumbId;
        const abbrEl = abbrInputId ? document.getElementById(abbrInputId) : null;
        const logoEl = logoInputId ? document.getElementById(logoInputId) : null;
        const thumb = thumbId ? document.getElementById(thumbId) : null;
        const customEl = abbrInputId ? document.getElementById('custom_' + abbrInputId) : null;
        const currentAbbr = abbrEl ? String(abbrEl.value || '').trim() : '';

        sel.innerHTML = '';
        const opt0 = document.createElement('option');
        opt0.value = '';
        opt0.textContent = '— Select team —';
        sel.appendChild(opt0);
        teams.forEach((t) => {
          const abbr = teamAbbrFromRecord(t);
          const logo = String(t.logo || '').trim();
          const opt = document.createElement('option');
          opt.value = abbr;
          opt.setAttribute('data-logo', logo);
          opt.textContent = String(t.team_fullname || t.team_name || abbr || 'Team');
          sel.appendChild(opt);
        });
        const optC = document.createElement('option');
        optC.value = '__CUSTOM__';
        optC.textContent = 'Custom abbreviation…';
        sel.appendChild(optC);

        let matched = false;
        if (currentAbbr) {
          for (let i = 0; i < sel.options.length; i++) {
            const o = sel.options[i];
            if (o.value && o.value === currentAbbr && o.value !== '__CUSTOM__') {
              sel.selectedIndex = i;
              matched = true;
              break;
            }
          }
        }
        if (!matched && currentAbbr) {
          sel.value = '__CUSTOM__';
          if (customEl) {
            customEl.classList.remove('d-none');
            customEl.value = currentAbbr;
          }
        } else if (customEl) {
          customEl.classList.add('d-none');
        }

        const syncThumb = () => {
          const opt = sel.options[sel.selectedIndex];
          if (!opt) return;
          if (opt.value === '__CUSTOM__') {
            if (customEl) customEl.classList.remove('d-none');
            if (abbrEl) abbrEl.value = customEl ? customEl.value.trim() : '';
            const lg = logoEl ? logoEl.value.trim() : '';
            if (thumb) {
              const s = phoneBoardImgUrl(lg);
              if (s) {
                thumb.src = s;
                thumb.style.display = '';
              } else {
                thumb.removeAttribute('src');
                thumb.style.display = 'none';
              }
            }
            return;
          }
          if (customEl) customEl.classList.add('d-none');
          const lg = opt.getAttribute('data-logo') || '';
          const ab = opt.value || '';
          if (abbrEl) abbrEl.value = ab;
          if (logoEl) logoEl.value = lg;
          if (thumb) {
            const s = phoneBoardImgUrl(lg);
            if (s) {
              thumb.src = s;
              thumb.style.display = '';
            } else {
              thumb.removeAttribute('src');
              thumb.style.display = 'none';
            }
          }
        };

        if (attachOnce) {
          sel.addEventListener('change', () => {
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.value === '__CUSTOM__' && logoEl) logoEl.value = '';
            syncThumb();
            syncGooglePreviewFromForm();
          });
          if (customEl) {
            customEl.addEventListener('input', () => {
              if (abbrEl) abbrEl.value = customEl.value.trim();
              syncThumb();
              syncGooglePreviewFromForm();
            });
          }
        }
        syncThumb();
      });

      modal.querySelectorAll('.email-phone-st-select').forEach((sel) => {
        if (sel.dataset.emailPhoneStInit === '1') return;
        sel.dataset.emailPhoneStInit = '1';
        const hidId = sel.dataset.stHidden;
        const thumbId = sel.dataset.stThumb;
        const emojiId = sel.dataset.stEmoji;
        const hidden = hidId ? document.getElementById(hidId) : null;
        const thumb = thumbId ? document.getElementById(thumbId) : null;
        const emojiIn = emojiId ? document.getElementById(emojiId) : null;
        const addsBase = '/img/adds/';

        const applyThumb = () => {
          const hv = hidden ? String(hidden.value || '').trim() : '';
          const isPng = /\.png$/i.test(hv) && hv.indexOf('/') === -1;
          if (sel.value === '__emoji__' || !isPng) {
            if (thumb) {
              thumb.removeAttribute('src');
              thumb.style.display = 'none';
            }
            return;
          }
          if (thumb) {
            thumb.src = addsBase + hv;
            thumb.style.display = '';
          }
        };

        const syncFromHidden = () => {
          const hv = hidden ? String(hidden.value || '').trim() : '';
          if (/\.png$/i.test(hv) && hv.indexOf('/') === -1) {
            const has = Array.from(sel.options).some((o) => o.value === hv);
            if (has) sel.value = hv;
            else sel.value = '__emoji__';
          } else {
            sel.value = '__emoji__';
            if (emojiIn) {
              emojiIn.classList.remove('d-none');
              emojiIn.value = hv;
            }
          }
          if (sel.value !== '__emoji__' && emojiIn) emojiIn.classList.add('d-none');
          if (sel.value === '__emoji__' && emojiIn) emojiIn.classList.remove('d-none');
          applyThumb();
        };

        sel.addEventListener('change', () => {
          const val = sel.value;
          if (val === '__emoji__') {
            if (emojiIn) emojiIn.classList.remove('d-none');
            if (hidden) hidden.value = emojiIn ? emojiIn.value : '';
          } else {
            if (emojiIn) emojiIn.classList.add('d-none');
            if (hidden) hidden.value = val;
          }
          applyThumb();
          syncGooglePreviewFromForm();
        });
        if (emojiIn) {
          emojiIn.addEventListener('input', () => {
            if (hidden) hidden.value = emojiIn.value;
            applyThumb();
            syncGooglePreviewFromForm();
          });
        }
        syncFromHidden();
      });
    };

    const bindText = (inputId, selector, transformFn) => {
      const input = document.getElementById(inputId);
      if (!input) return;
      const apply = () => {
        document.querySelectorAll(selector).forEach(el => {
          const v = typeof transformFn === 'function' ? transformFn(input.value) : input.value;
          el.innerHTML = v;
        });
      };
      input.addEventListener('input', apply);
      apply();
    };

    // SDXperts header short date (MM/DD) in sync with the user's local time.
    const syncHeaderGreetingDateToNow = () => {
      const d = new Date();
      const mm = String(d.getMonth() + 1).padStart(2, '0');
      const dd = String(d.getDate()).padStart(2, '0');
      const sdxShort = mm + '/' + dd;
      document.querySelectorAll('.ec-sdxperts-header-date').forEach(el => { el.textContent = sdxShort; });
    };
    bindText('ec-buzz-greeting', '#emailFragmentSportsdata .ec-buzz-greeting');
    bindText('ec-buzz-body', '#emailFragmentSportsdata .ec-buzz-body', (val) => {
      const escaped = val.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
      return escaped.split(/\n{2,}/).map(p => '<p>'+p.replace(/\n/g,'<br>')+'</p>').join('');
    });
    bindText('ec-buzz-greeting', '#emailFragmentMorning .ms-greeting', (val) =>
      val.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
    );
    bindText('ec-buzz-body', '#emailFragmentMorning .ms-body', (val) => {
      const escaped = val.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
      return escaped.split(/\n{2,}/).map(p => p.trim()).filter(Boolean)
        .map(p => '<p style="margin:0 0 12px;">'+p.replace(/\n/g,'<br>')+'</p>').join('');
    });
    const buzzGreetingInput = document.getElementById('ec-buzz-greeting');
    const buzzBodyInput = document.getElementById('ec-buzz-body');

    const nl2brEscaped = (s) => {
      const escaped = String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
      return escaped.split(/\n/).join('<br>');
    };
    const formatGoogleBodyPreview = (val) => {
      const escaped = String(val ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
      return escaped.split(/\r\n|\n|\r/).filter((line) => String(line).trim() !== '').map((line) =>
        '<p style="margin:0 0 12px 0;">' + line.replace(/\n/g, '<br>') + '</p>'
      ).join('');
    };

    const syncPhoneBoardSummary = () => {
      const sumEl = document.getElementById('emailGooglePhoneBoardSummary');
      const band = document.getElementById('google_2_phone_band');
      const r1 = document.getElementById('google_2_phone_row1_team');
      const r1f = document.getElementById('google_2_phone_row1_foe');
      if (!sumEl || !band || !r1 || !r1f) return;
      const b = String(band.value || '').trim();
      const a = String(r1.value || '').trim();
      const z = String(r1f.value || '').trim();
      let matchup = '';
      if (a && z) matchup = a + ' vs ' + z;
      else if (a || z) matchup = a || z;
      const parts = [];
      if (b) parts.push(b);
      if (matchup) parts.push(matchup);
      sumEl.textContent = parts.length ? parts.join(' · ') : '—';
    };

    const collectPhoneBoardExtraFromForm = () => {
      const container = document.getElementById('phone-board-extra-tbody');
      if (!container) return [];
      const g = (id) => {
        const el = document.getElementById(id);
        return el ? String(el.value || '').trim() : '';
      };
      const out = [];
      container.querySelectorAll('.phone-board-extra-row').forEach((rowEl) => {
        const idx = rowEl.getAttribute('data-extra-index');
        if (idx === null || idx === '') return;
        const p = 'google_2_phone_extra_' + idx + '_';
        out.push({
          team: g(p + 'team'),
          team_logo: g(p + 'team_logo'),
          foe: g(p + 'foe'),
          foe_logo: g(p + 'foe_logo'),
          line: g(p + 'line'),
          home: g(p + 'home'),
          favs: g(p + 'favs'),
          away: g(p + 'away'),
          dogs: g(p + 'dogs'),
          play: g(p + 'play'),
          play_logo: g(p + 'play_logo'),
          st: g(p + 'st'),
        });
      });
      return out;
    };

    const clearPhoneBoardFixedRow = (tr) => {
      tr.querySelectorAll('.email-phone-team-select').forEach((sel) => {
        sel.selectedIndex = 0;
        const abbrId = sel.dataset.abbrInput;
        const logoId = sel.dataset.logoInput;
        const abbrEl = abbrId ? document.getElementById(abbrId) : null;
        const logoEl = logoId ? document.getElementById(logoId) : null;
        const customEl = abbrId ? document.getElementById('custom_' + abbrId) : null;
        if (abbrEl) abbrEl.value = '';
        if (logoEl) logoEl.value = '';
        if (customEl) {
          customEl.value = '';
          customEl.classList.add('d-none');
        }
        const thumbId = sel.dataset.thumbId;
        const thumb = thumbId ? document.getElementById(thumbId) : null;
        if (thumb) {
          thumb.removeAttribute('src');
          thumb.style.display = 'none';
        }
        sel.dispatchEvent(new Event('change', { bubbles: true }));
      });
      tr.querySelectorAll('.email-phone-st-select').forEach((sel) => {
        sel.value = 'trash.png';
        sel.dispatchEvent(new Event('change', { bubbles: true }));
      });
      tr.querySelectorAll('input[type="text"].form-control').forEach((inp) => {
        if (inp.classList.contains('email-phone-team-custom')) {
          inp.value = '';
          inp.classList.add('d-none');
          return;
        }
        if (inp.classList.contains('email-phone-st-emoji')) {
          inp.value = '';
          inp.classList.add('d-none');
          return;
        }
        inp.value = '';
      });
      tr.querySelectorAll('input[type="hidden"]').forEach((hid) => {
        const id = hid.id;
        if (!id) return;
        if (tr.querySelector(`select[data-st-hidden="${id}"]`)) return;
        hid.value = '';
      });
    };

    const syncPhoneBoardExtraRowsInPreview = (wrap) => {
      const board = wrap.querySelector('.ec-gsec-s2-phone-board');
      if (!board) return;
      const tbody = board.querySelector('tbody');
      if (!tbody) return;
      tbody.querySelectorAll('tr.ec-gsec-s2-phone-extra').forEach((r) => r.remove());
      const rows = collectPhoneBoardExtraFromForm();
      rows.forEach((r, idx) => {
        const tr = document.createElement('tr');
        tr.className = 'ec-gsec-s2-phone-extra';
        const bg = (idx % 2 === 0) ? '#f3f4f6' : '#ffffff';
        const baseTd = 'padding:2px 2px;border-top:1px solid #d1d5db;border-right:1px solid #d1d5db;background:' + bg + ";font-family:'Oswald',Arial,sans-serif;font-size:7px;line-height:9px;color:#111827;font-weight:700;";
        const tdLast = 'padding:2px 2px;border-top:1px solid #d1d5db;background:' + bg + ";font-family:'Oswald',Arial,sans-serif;font-size:8px;line-height:9px;color:#6b7280;font-weight:700;";
        for (let c = 0; c < 9; c++) {
          const td = document.createElement('td');
          td.setAttribute('align', 'center');
          td.style.cssText = (c === 8) ? tdLast : baseTd;
          tr.appendChild(td);
        }
        const tds = tr.querySelectorAll('td');
        setPhoneBoardTeamCell(tds[0], r.team, r.team_logo);
        tds[1].textContent = r.line || '';
        setPhoneBoardTeamCell(tds[2], r.foe, r.foe_logo);
        tds[3].textContent = r.home || '';
        tds[4].textContent = r.favs || '';
        tds[5].textContent = r.away || '';
        tds[6].textContent = r.dogs || '';
        setPhoneBoardTeamCell(tds[7], r.play, r.play_logo);
        setPhoneBoardStCell(tds[8], r.st);
        tbody.appendChild(tr);
      });
    };

    function syncGooglePreviewFromForm() {
      const tpl = document.getElementById('emailTemplateSelect');
      if (!tpl || tpl.value !== 'google') return;
      const root = document.getElementById('emailFragmentGoogle');
      if (!root) return;
      for (let n = 1; n <= 3; n++) {
        const idx = n - 1;
        const wrap = root.querySelector('.ec-gsec-wrap[data-ec-gsec="' + idx + '"]');
        if (!wrap) continue;
        const gv = (id) => {
          const el = document.getElementById(id);
          return el ? el.value : '';
        };
        const labelMainEl = wrap.querySelector('.ec-gsec-label-main');
        const labelRightEl = wrap.querySelector('.ec-gsec-label-right');
        const lrVal = gv('google_' + n + '_label_right').trim();
        if (labelRightEl && labelMainEl) {
          labelMainEl.innerHTML = nl2brEscaped(gv('google_' + n + '_label'));
          labelRightEl.innerHTML = nl2brEscaped(gv('google_' + n + '_label_right'));
        } else if (labelMainEl) {
          labelMainEl.innerHTML = nl2brEscaped(gv('google_' + n + '_label'));
        }
        const subVal = gv('google_' + n + '_sublabel').trim();
        const subRow = wrap.querySelector('.ec-gsec-sublabel-row');
        const subSp = wrap.querySelector('.ec-gsec-sublabel-spacer-row');
        const subCell = wrap.querySelector('.ec-gsec-sublabel');
        if (subRow) subRow.style.display = subVal ? '' : 'none';
        if (subSp) subSp.style.display = subVal ? '' : 'none';
        if (subCell) subCell.innerHTML = nl2brEscaped(gv('google_' + n + '_sublabel'));
        const sectionHeadline = gv('google_' + n + '_headline');
        const sectionBody = gv('google_' + n + '_body');
        const headEl = wrap.querySelector('.ec-gsec-headline');
        if (headEl) headEl.innerHTML = nl2brEscaped(sectionHeadline);
        const bodyEl = wrap.querySelector('.ec-gsec-body');
        if (bodyEl) bodyEl.innerHTML = formatGoogleBodyPreview(sectionBody);
        const phoneGreetingEl = wrap.querySelector('.ec-gsec-phone-greeting');
        const phoneBodyEl = wrap.querySelector('.ec-gsec-phone-body');
        if (phoneGreetingEl) {
          const phoneGreeting = (n === 1 && buzzGreetingInput) ? buzzGreetingInput.value : sectionHeadline;
          phoneGreetingEl.textContent = phoneGreeting;
        }
        if (phoneBodyEl) {
          const phoneBody = (n === 1 && buzzBodyInput) ? buzzBodyInput.value : sectionBody;
          phoneBodyEl.textContent = phoneBody;
        }
        if (n === 2) {
          const fmtInput = document.getElementById('google_2_format');
          const fmtVal = fmtInput ? fmtInput.value : 'NBA4core';
          const fmtLabel = fmtVal === 'CFB4core' ? 'CFB 4 CORE' : (fmtVal === 'NFL4core' ? 'NFL 4 CORE' : (fmtVal === 'CBB4core' ? 'CBB 4 CORE' : 'NBA 4 CORE'));
          const fmtIcon = (fmtVal === 'NFL4core' || fmtVal === 'CFB4core') ? '🏈' : '🏀';
          const bannerInner = wrap.querySelector('.ec-gsec-s2-banner-inner');
          const bannerLabel = wrap.querySelector('.ec-gsec-s2-banner-label');
          const bannerIcon = wrap.querySelector('.ec-gsec-s2-banner-icon');
          const s2BannerByFormat = {
            NBA4core: "#1f2937 url('/img/helmets/matchup.png') center/cover no-repeat",
            NFL4core: "#1f2937 url('/img/helmets/nfl4coretop.png') center/cover no-repeat",
            CFB4core: "#1f2937 url('/img/helmets/nfl4coretop.png') center/cover no-repeat",
            CBB4core: "#1f2937 url('/img/helmets/matchup.png') center/cover no-repeat",
          };
          const s2SnapshotByFormat = {
            NBA4core: { date: '01/18', middle: 'Q5 • Games 18+ [ 16 Games Playoffs ]', wins: '123', loss: '123' },
            CFB4core: { date: 'Week 1', middle: "Q3 • Games 9 - 12 • S' 2021 ( 2H Reverse )", wins: '39', loss: '30' },
            NFL4core: { date: '08|28', middle: 'Q1 • Games 1 thru 10 • Since 2022', wins: '123', loss: '123' },
            CBB4core: { date: 'Week 1', middle: 'Q2 • Games 6 - 10 • Since 2024', wins: '42', loss: '31' },
          };
          const s2PhoneBoardByFormat = {
            NBA4core: { band: 'Atlantic', bandBg: '#f59e0b', r1Team: 'BOS', r1Foe: 'ORL', r2Team: 'BRK', r2Foe: 'BOS', r3Team: 'NYK', r3Foe: 'TOR', r4Team: 'CHI', r4Foe: 'MIL', r1Line: '-', r1Play: 'BRK', r1St: '🗑', r2Line: '-', r2Play: 'BOS', r2St: '💰' },
            CFB4core: { band: 'Teams Ranked 1-4', bandBg: '#f59e0b', r1Team: 'TEX', r1Foe: 'SFL', r2Team: 'PSU', r2Foe: 'PEN', r3Team: 'GEO', r3Foe: 'GTE', r4Team: 'MIA', r4Foe: 'NDU', r1Line: '-', r1Play: 'NDU', r1St: '🗑', r2Line: '-', r2Play: 'ALA', r2St: '💰' },
            NFL4core: { band: 'NFC East', bandBg: '#0b0f18', r1Team: 'DAL', r1Foe: 'MIA', r2Team: 'NYG', r2Foe: 'CAR', r3Team: 'PHI', r3Foe: 'GB', r4Team: 'WAS', r4Foe: 'NYG', r1Line: '-', r1Play: 'NYG', r1St: '🗑', r2Line: '-', r2Play: 'DAL', r2St: '💰' },
            CBB4core: { band: 'Top Seeds', bandBg: '#f59e0b', r1Team: 'DUK', r1Foe: 'UNC', r2Team: 'UK', r2Foe: 'UCLA', r3Team: 'KU', r3Foe: 'BAY', r4Team: 'UCONN', r4Foe: 'HOU', r1Line: '-', r1Play: 'HOU', r1St: '🗑', r2Line: '-', r2Play: 'UNC', r2St: '💰' },
          };
          if (bannerInner) bannerInner.style.background = s2BannerByFormat[fmtVal] || s2BannerByFormat.NBA4core;
          if (bannerLabel) bannerLabel.textContent = fmtLabel;
          if (bannerIcon) bannerIcon.textContent = fmtIcon;
          const snap = s2SnapshotByFormat[fmtVal] || s2SnapshotByFormat.NBA4core;
          const s2DateEl = wrap.querySelector('.ec-gsec-s2-date');
          const s2MiddleEl = wrap.querySelector('.ec-gsec-s2-middle');
          const s2WinsEl = wrap.querySelector('.ec-gsec-s2-wins');
          const s2LossEl = wrap.querySelector('.ec-gsec-s2-loss');
          if (s2DateEl) s2DateEl.textContent = snap.date;
          if (s2MiddleEl) s2MiddleEl.textContent = snap.middle;
          if (s2WinsEl) s2WinsEl.textContent = snap.wins;
          if (s2LossEl) s2LossEl.textContent = snap.loss;

          const durSel = document.getElementById('google_2_duration_pill');
          const durVal = durSel ? durSel.value : '2mins';
          const durText = durVal === '5mins' ? '5 Minutes' : (durVal === 'off' ? '' : '2 Minutes');
          const durTxtEl = wrap.querySelector('.ec-gsec-s2-pill-duration-text');
          if (durTxtEl) durTxtEl.textContent = durText;
          const durCell = wrap.querySelector('.ec-gsec-s2-pill-duration');
          if (durCell) durCell.style.display = durText ? '' : 'none';
          const coreSel = document.getElementById('google_2_show_core_pill');
          const coreOn = coreSel ? coreSel.value === '1' : true;
          const coreCell = wrap.querySelector('.ec-gsec-s2-pill-core');
          if (coreCell) coreCell.style.display = coreOn ? '' : 'none';
          const pillsRow = wrap.querySelector('.ec-gsec-s2-pills-row');
          if (pillsRow) pillsRow.style.display = (!durText && !coreOn) ? 'none' : '';

          const phoneDurText = wrap.querySelector('.ec-gsec-s2-phone-duration-text');
          const phoneDurWrap = wrap.querySelector('.ec-gsec-s2-phone-duration');
          if (phoneDurText) phoneDurText.textContent = durText;
          if (phoneDurWrap) phoneDurWrap.style.display = durText ? '' : 'none';
          const phoneCoreWrap = wrap.querySelector('.ec-gsec-s2-phone-core');
          if (phoneCoreWrap) phoneCoreWrap.style.display = coreOn ? '' : 'none';

          const statSel = document.getElementById('google_2_show_phone_stats');
          const statsOn = statSel ? statSel.value === '1' : true;
          const statsTbl = wrap.querySelector('.ec-gsec-phone-stats');
          if (statsTbl) statsTbl.style.display = statsOn ? '' : 'none';
          const ydIn = document.getElementById('google_2_phone_stat_yday');
          const ytIn = document.getElementById('google_2_phone_stat_ytd');
          const ydCell = wrap.querySelector('.ec-gsec-phone-stat-yday');
          const ytCell = wrap.querySelector('.ec-gsec-phone-stat-ytd');
          if (ydCell && ydIn) ydCell.textContent = ydIn.value || 'Y';
          if (ytCell && ytIn) ytCell.textContent = ytIn.value || 'Y';
          const mylIn = document.getElementById('google_2_manual_yday_left');
          const myrIn = document.getElementById('google_2_manual_yday_right');
          const mtlIn = document.getElementById('google_2_manual_ytd_left');
          const mtrIn = document.getElementById('google_2_manual_ytd_right');
          const mylCell = wrap.querySelector('.ec-gsec-manual-yday-left');
          const myrCell = wrap.querySelector('.ec-gsec-manual-yday-right');
          const mtlCell = wrap.querySelector('.ec-gsec-manual-ytd-left');
          const mtrCell = wrap.querySelector('.ec-gsec-manual-ytd-right');
          if (mylCell && mylIn) mylCell.textContent = mylIn.value || '';
          if (myrCell && myrIn) myrCell.textContent = myrIn.value || '';
          if (mtlCell && mtlIn) mtlCell.textContent = mtlIn.value || '';
          if (mtrCell && mtrIn) mtrCell.textContent = mtrIn.value || '';
          const board = s2PhoneBoardByFormat[fmtVal] || s2PhoneBoardByFormat.NBA4core;
          const bandEl = wrap.querySelector('.ec-gsec-s2-phone-band');
          const r1TeamEl = wrap.querySelector('.ec-gsec-s2-phone-r1-team');
          const r1FoeEl = wrap.querySelector('.ec-gsec-s2-phone-r1-foe');
          const r2FoeEl = wrap.querySelector('.ec-gsec-s2-phone-r2-foe');
          const r3TeamEl = wrap.querySelector('.ec-gsec-s2-phone-r3-team');
          const r3FoeEl = wrap.querySelector('.ec-gsec-s2-phone-r3-foe');
          const r1LineEl = wrap.querySelector('.ec-gsec-s2-phone-r1-line');
          const r1HomeEl = wrap.querySelector('.ec-gsec-s2-phone-r1-home');
          const r1FavsEl = wrap.querySelector('.ec-gsec-s2-phone-r1-favs');
          const r1AwayEl = wrap.querySelector('.ec-gsec-s2-phone-r1-away');
          const r1DogsEl = wrap.querySelector('.ec-gsec-s2-phone-r1-dogs');
          const r1PlayEl = wrap.querySelector('.ec-gsec-s2-phone-r1-play');
          const r1StEl = wrap.querySelector('.ec-gsec-s2-phone-r1-st');
          const r2LineEl = wrap.querySelector('.ec-gsec-s2-phone-r2-line');
          const r2HomeEl = wrap.querySelector('.ec-gsec-s2-phone-r2-home');
          const r2FavsEl = wrap.querySelector('.ec-gsec-s2-phone-r2-favs');
          const r2AwayEl = wrap.querySelector('.ec-gsec-s2-phone-r2-away');
          const r2DogsEl = wrap.querySelector('.ec-gsec-s2-phone-r2-dogs');
          const r2PlayEl = wrap.querySelector('.ec-gsec-s2-phone-r2-play');
          const r2StEl = wrap.querySelector('.ec-gsec-s2-phone-r2-st');
          const r3LineEl = wrap.querySelector('.ec-gsec-s2-phone-r3-line');
          const r3HomeEl = wrap.querySelector('.ec-gsec-s2-phone-r3-home');
          const r3FavsEl = wrap.querySelector('.ec-gsec-s2-phone-r3-favs');
          const r3AwayEl = wrap.querySelector('.ec-gsec-s2-phone-r3-away');
          const r3DogsEl = wrap.querySelector('.ec-gsec-s2-phone-r3-dogs');
          const r3PlayEl = wrap.querySelector('.ec-gsec-s2-phone-r3-play');
          const r3StEl = wrap.querySelector('.ec-gsec-s2-phone-r3-st');
          const r4LineEl = wrap.querySelector('.ec-gsec-s2-phone-r4-line');
          const r4HomeEl = wrap.querySelector('.ec-gsec-s2-phone-r4-home');
          const r4FavsEl = wrap.querySelector('.ec-gsec-s2-phone-r4-favs');
          const r4AwayEl = wrap.querySelector('.ec-gsec-s2-phone-r4-away');
          const r4DogsEl = wrap.querySelector('.ec-gsec-s2-phone-r4-dogs');
          const r4PlayEl = wrap.querySelector('.ec-gsec-s2-phone-r4-play');
          const r4StEl = wrap.querySelector('.ec-gsec-s2-phone-r4-st');
          const r4Team2El = wrap.querySelector('.ec-gsec-s2-phone-r4-team2');
          const r2Team2El = wrap.querySelector('.ec-gsec-s2-phone-r2-team2');
          const r4FoeEl = wrap.querySelector('.ec-gsec-s2-phone-r4-foe');
          const phoneBandIn = document.getElementById('google_2_phone_band');
          const row1TeamIn = document.getElementById('google_2_phone_row1_team');
          const row1FoeIn = document.getElementById('google_2_phone_row1_foe');
          const row2TeamIn = document.getElementById('google_2_phone_row2_team');
          const row2FoeIn = document.getElementById('google_2_phone_row2_foe');
          const gl = (id) => {
            const x = document.getElementById(id);
            return x ? String(x.value || '').trim() : '';
          };
          const r1LineIn = document.getElementById('google_2_phone_r1_line');
          const r1HomeIn = document.getElementById('google_2_phone_r1_home');
          const r1FavsIn = document.getElementById('google_2_phone_r1_favs');
          const r1AwayIn = document.getElementById('google_2_phone_r1_away');
          const r1DogsIn = document.getElementById('google_2_phone_r1_dogs');
          const r1PlayIn = document.getElementById('google_2_phone_r1_play');
          const r1StIn = document.getElementById('google_2_phone_r1_st');
          const r2LineIn = document.getElementById('google_2_phone_r2_line');
          const r2HomeIn = document.getElementById('google_2_phone_r2_home');
          const r2FavsIn = document.getElementById('google_2_phone_r2_favs');
          const r2AwayIn = document.getElementById('google_2_phone_r2_away');
          const r2DogsIn = document.getElementById('google_2_phone_r2_dogs');
          const r2PlayIn = document.getElementById('google_2_phone_r2_play');
          const r2StIn = document.getElementById('google_2_phone_r2_st');
          const row3TeamIn = document.getElementById('google_2_phone_row3_team');
          const row3FoeIn = document.getElementById('google_2_phone_row3_foe');
          const r3LineIn = document.getElementById('google_2_phone_r3_line');
          const r3HomeIn = document.getElementById('google_2_phone_r3_home');
          const r3FavsIn = document.getElementById('google_2_phone_r3_favs');
          const r3AwayIn = document.getElementById('google_2_phone_r3_away');
          const r3DogsIn = document.getElementById('google_2_phone_r3_dogs');
          const r3PlayIn = document.getElementById('google_2_phone_r3_play');
          const r3StIn = document.getElementById('google_2_phone_r3_st');
          const row4TeamIn = document.getElementById('google_2_phone_row4_team');
          const row4FoeIn = document.getElementById('google_2_phone_row4_foe');
          const r4LineIn = document.getElementById('google_2_phone_r4_line');
          const r4HomeIn = document.getElementById('google_2_phone_r4_home');
          const r4FavsIn = document.getElementById('google_2_phone_r4_favs');
          const r4AwayIn = document.getElementById('google_2_phone_r4_away');
          const r4DogsIn = document.getElementById('google_2_phone_r4_dogs');
          const r4PlayIn = document.getElementById('google_2_phone_r4_play');
          const r4StIn = document.getElementById('google_2_phone_r4_st');
          wrap.querySelectorAll('.ec-gsec-s2-phone-hdr').forEach((cell) => {
            cell.style.background = board.bandBg || '#f59e0b';
          });
          if (bandEl) bandEl.textContent = (phoneBandIn && phoneBandIn.value) ? phoneBandIn.value : board.band;
          if (r1TeamEl && row1TeamIn) setPhoneBoardTeamCell(r1TeamEl, row1TeamIn.value || board.r1Team, gl('google_2_phone_row1_team_logo'));
          if (r1FoeEl && row1FoeIn) setPhoneBoardTeamCell(r1FoeEl, row1FoeIn.value || board.r1Foe, gl('google_2_phone_row1_foe_logo'));
          if (r2Team2El && row2TeamIn) setPhoneBoardTeamCell(r2Team2El, row2TeamIn.value || board.r2Team, gl('google_2_phone_row2_team_logo'));
          if (r2FoeEl && row2FoeIn) setPhoneBoardTeamCell(r2FoeEl, row2FoeIn.value || board.r2Foe, gl('google_2_phone_row2_foe_logo'));
          if (r3TeamEl && row3TeamIn) setPhoneBoardTeamCell(r3TeamEl, row3TeamIn.value || board.r3Team, gl('google_2_phone_row3_team_logo'));
          if (r3FoeEl && row3FoeIn) setPhoneBoardTeamCell(r3FoeEl, row3FoeIn.value || board.r3Foe, gl('google_2_phone_row3_foe_logo'));
          if (r4Team2El && row4TeamIn) setPhoneBoardTeamCell(r4Team2El, row4TeamIn.value || board.r4Team, gl('google_2_phone_row4_team_logo'));
          if (r4FoeEl && row4FoeIn) setPhoneBoardTeamCell(r4FoeEl, row4FoeIn.value || board.r4Foe, gl('google_2_phone_row4_foe_logo'));
          if (r1LineEl && r1LineIn) r1LineEl.textContent = r1LineIn.value !== '' ? r1LineIn.value : (board.r1Line || '-');
          if (r1HomeEl && r1HomeIn && r1HomeIn.value !== '') r1HomeEl.textContent = r1HomeIn.value;
          if (r1FavsEl && r1FavsIn && r1FavsIn.value !== '') r1FavsEl.textContent = r1FavsIn.value;
          if (r1AwayEl && r1AwayIn && r1AwayIn.value !== '') r1AwayEl.textContent = r1AwayIn.value;
          if (r1DogsEl && r1DogsIn && r1DogsIn.value !== '') r1DogsEl.textContent = r1DogsIn.value;
          if (r1PlayEl && r1PlayIn) setPhoneBoardTeamCell(r1PlayEl, r1PlayIn.value || board.r1Play, gl('google_2_phone_r1_play_logo'));
          if (r1StEl && r1StIn) setPhoneBoardStCell(r1StEl, r1StIn.value !== '' ? r1StIn.value : board.r1St);
          if (r2LineEl && r2LineIn) r2LineEl.textContent = r2LineIn.value !== '' ? r2LineIn.value : (board.r2Line || '-');
          if (r2HomeEl && r2HomeIn && r2HomeIn.value !== '') r2HomeEl.textContent = r2HomeIn.value;
          if (r2FavsEl && r2FavsIn && r2FavsIn.value !== '') r2FavsEl.textContent = r2FavsIn.value;
          if (r2AwayEl && r2AwayIn && r2AwayIn.value !== '') r2AwayEl.textContent = r2AwayIn.value;
          if (r2DogsEl && r2DogsIn && r2DogsIn.value !== '') r2DogsEl.textContent = r2DogsIn.value;
          if (r2PlayEl && r2PlayIn) setPhoneBoardTeamCell(r2PlayEl, r2PlayIn.value || board.r2Play, gl('google_2_phone_r2_play_logo'));
          if (r2StEl && r2StIn) setPhoneBoardStCell(r2StEl, r2StIn.value !== '' ? r2StIn.value : board.r2St);
          if (r3LineEl && r3LineIn && r3LineIn.value !== '') r3LineEl.textContent = r3LineIn.value;
          if (r3HomeEl && r3HomeIn && r3HomeIn.value !== '') r3HomeEl.textContent = r3HomeIn.value;
          if (r3FavsEl && r3FavsIn && r3FavsIn.value !== '') r3FavsEl.textContent = r3FavsIn.value;
          if (r3AwayEl && r3AwayIn && r3AwayIn.value !== '') r3AwayEl.textContent = r3AwayIn.value;
          if (r3DogsEl && r3DogsIn && r3DogsIn.value !== '') r3DogsEl.textContent = r3DogsIn.value;
          if (r3PlayEl && r3PlayIn) setPhoneBoardTeamCell(r3PlayEl, r3PlayIn.value || '', gl('google_2_phone_r3_play_logo'));
          if (r3StEl && r3StIn && r3StIn.value !== '') setPhoneBoardStCell(r3StEl, r3StIn.value);
          if (r4LineEl && r4LineIn && r4LineIn.value !== '') r4LineEl.textContent = r4LineIn.value;
          if (r4HomeEl && r4HomeIn && r4HomeIn.value !== '') r4HomeEl.textContent = r4HomeIn.value;
          if (r4FavsEl && r4FavsIn && r4FavsIn.value !== '') r4FavsEl.textContent = r4FavsIn.value;
          if (r4AwayEl && r4AwayIn && r4AwayIn.value !== '') r4AwayEl.textContent = r4AwayIn.value;
          if (r4DogsEl && r4DogsIn && r4DogsIn.value !== '') r4DogsEl.textContent = r4DogsIn.value;
          if (r4PlayEl && r4PlayIn) setPhoneBoardTeamCell(r4PlayEl, r4PlayIn.value || '', gl('google_2_phone_r4_play_logo'));
          if (r4StEl && r4StIn && r4StIn.value !== '') setPhoneBoardStCell(r4StEl, r4StIn.value);
          syncPhoneBoardExtraRowsInPreview(wrap);

          const phoneSportEl = wrap.querySelector('.ec-gsec-two-sport');
          if (phoneSportEl) phoneSportEl.textContent = fmtLabel;
          const previewSelect = wrap.querySelector('.ec-gsec-format-select');
          if (previewSelect) previewSelect.value = fmtVal;
          syncPhoneBoardSummary();
        }
        const cta = wrap.querySelector('a.ec-gsec-cta');
        if (cta) {
          cta.textContent = gv('google_' + n + '_cta_text') || 'Learn more';
          cta.setAttribute('href', gv('google_' + n + '_cta_url') || 'https://sportsdata.com/lobby');
        }
        if (n === 3) {
          const s3Win = wrap.querySelector('.ec-gsec-s3-win');
          const s3Loss = wrap.querySelector('.ec-gsec-s3-loss');
          if (s3Win) s3Win.textContent = gv('google_3_win') || '0';
          if (s3Loss) s3Loss.textContent = gv('google_3_loss') || '0';
        }
      }
    }

    for (let n = 1; n <= 3; n++) {
      ['label', 'label_right', 'sublabel', 'headline', 'body', 'cta_text', 'cta_url', 'win', 'loss'].forEach((field) => {
        const el = document.getElementById('google_' + n + '_' + field);
        if (el) {
          el.addEventListener('input', syncGooglePreviewFromForm);
          el.addEventListener('change', syncGooglePreviewFromForm);
        }
      });
      const imgEl = document.getElementById('google_' + n + '_image');
      if (imgEl) {
        imgEl.addEventListener('change', function () {
          if (!this.files || !this.files[0]) return;
          const reader = new FileReader();
          const sectionIdx = n - 1;
          reader.onload = (ev) => {
            const wrap = document.querySelector('#emailFragmentGoogle .ec-gsec-wrap[data-ec-gsec="' + sectionIdx + '"]');
            const img = wrap && wrap.querySelector('img.ec-gsec-photo');
            if (img) img.src = ev.target.result;
          };
          reader.readAsDataURL(this.files[0]);
        });
      }
    }
    const g2FormatInput = document.getElementById('google_2_format');
    if (g2FormatInput) {
      g2FormatInput.addEventListener('change', () => {
        initEmailPhoneBoardModal().catch(() => {});
        syncGooglePreviewFromForm();
      });
      g2FormatInput.addEventListener('input', syncGooglePreviewFromForm);
    }
    ['google_2_duration_pill', 'google_2_show_core_pill', 'google_2_show_phone_stats', 'google_2_phone_stat_yday', 'google_2_phone_stat_ytd', 'google_2_manual_yday_left', 'google_2_manual_yday_right', 'google_2_manual_ytd_left', 'google_2_manual_ytd_right', 'google_2_phone_band', 'google_2_phone_row1_team', 'google_2_phone_row1_team_logo', 'google_2_phone_row1_foe', 'google_2_phone_row1_foe_logo', 'google_2_phone_row2_team', 'google_2_phone_row2_team_logo', 'google_2_phone_row2_foe', 'google_2_phone_row2_foe_logo', 'google_2_phone_r1_line', 'google_2_phone_r1_home', 'google_2_phone_r1_favs', 'google_2_phone_r1_away', 'google_2_phone_r1_dogs', 'google_2_phone_r1_play', 'google_2_phone_r1_play_logo', 'google_2_phone_r1_st', 'google_2_phone_r2_line', 'google_2_phone_r2_home', 'google_2_phone_r2_favs', 'google_2_phone_r2_away', 'google_2_phone_r2_dogs', 'google_2_phone_r2_play', 'google_2_phone_r2_play_logo', 'google_2_phone_r2_st', 'google_2_phone_row3_team', 'google_2_phone_row3_team_logo', 'google_2_phone_row3_foe', 'google_2_phone_row3_foe_logo', 'google_2_phone_r3_line', 'google_2_phone_r3_home', 'google_2_phone_r3_favs', 'google_2_phone_r3_away', 'google_2_phone_r3_dogs', 'google_2_phone_r3_play', 'google_2_phone_r3_play_logo', 'google_2_phone_r3_st', 'google_2_phone_row4_team', 'google_2_phone_row4_team_logo', 'google_2_phone_row4_foe', 'google_2_phone_row4_foe_logo', 'google_2_phone_r4_line', 'google_2_phone_r4_home', 'google_2_phone_r4_favs', 'google_2_phone_r4_away', 'google_2_phone_r4_dogs', 'google_2_phone_r4_play', 'google_2_phone_r4_play_logo', 'google_2_phone_r4_st'].forEach((id) => {
      const el = document.getElementById(id);
      if (el) {
        el.addEventListener('change', syncGooglePreviewFromForm);
        el.addEventListener('input', syncGooglePreviewFromForm);
      }
    });
    const phoneBoardModalEl = document.getElementById('emailGooglePhoneBoardModal');
    if (phoneBoardModalEl) {
      phoneBoardModalEl.addEventListener('hidden.bs.modal', syncPhoneBoardSummary);
      phoneBoardModalEl.addEventListener('shown.bs.modal', () => {
        initEmailPhoneBoardModal().catch(() => {});
      });
    }
    document.querySelectorAll('#emailFragmentGoogle .ec-gsec-format-select').forEach((sel) => {
      sel.addEventListener('change', function () {
        const src = document.getElementById('google_2_format');
        if (src) src.value = this.value;
        syncGooglePreviewFromForm();
      });
    });
    if (buzzGreetingInput) {
      buzzGreetingInput.addEventListener('input', syncGooglePreviewFromForm);
      buzzGreetingInput.addEventListener('change', syncGooglePreviewFromForm);
    }
    if (buzzBodyInput) {
      buzzBodyInput.addEventListener('input', syncGooglePreviewFromForm);
      buzzBodyInput.addEventListener('change', syncGooglePreviewFromForm);
    }

    initEmailPhoneBoardModal().catch(() => {});

    (function bindPhoneBoardExtraUi() {
      const phoneBoardExtraRowsEl = document.getElementById('phone-board-extra-tbody');
      const phoneBoardExtraTpl = document.getElementById('phone-board-extra-row-template');
      const phoneBoardExtraAddBtn = document.getElementById('phoneBoardExtraAddBtn');
      const phoneModal = document.getElementById('emailGooglePhoneBoardModal');
      if (phoneBoardExtraAddBtn && phoneBoardExtraTpl && !phoneBoardExtraAddBtn.dataset.bound) {
        phoneBoardExtraAddBtn.dataset.bound = '1';
        phoneBoardExtraAddBtn.addEventListener('click', () => {
          const modal = document.getElementById('emailGooglePhoneBoardModal');
          if (!modal || !phoneBoardExtraRowsEl) return;
          let n = parseInt(modal.dataset.nextExtraIndex || '0', 10);
          if (Number.isNaN(n)) n = 0;
          const html = phoneBoardExtraTpl.innerHTML.replace(/999999/g, String(n));
          const wrap = document.createElement('tbody');
          wrap.innerHTML = html.trim();
          const node = wrap.firstElementChild;
          if (node) {
            phoneBoardExtraRowsEl.appendChild(node);
            const numTd = node.querySelector('.ec-pb-extra-row-num');
            if (numTd) numTd.textContent = String(n + 5);
          }
          modal.dataset.nextExtraIndex = String(n + 1);
          initEmailPhoneBoardModal().catch(() => {});
          syncGooglePreviewFromForm();
        });
      }
      if (phoneModal && !phoneModal.dataset.phoneBoardRowActionBound) {
        phoneModal.dataset.phoneBoardRowActionBound = '1';
        phoneModal.addEventListener('click', async (e) => {
          const clearBtn = e.target.closest('.phone-board-fixed-row-clear');
          if (clearBtn) {
            e.preventDefault();
            const tr = clearBtn.closest('tr');
            if (!tr || tr.classList.contains('phone-board-extra-row')) return;
            if (window.Swal) {
              const result = await Swal.fire({
                title: 'Clear this row?',
                text: 'All fields in this row will be cleared.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Clear',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#6c757d',
                focusCancel: true,
              });
              if (!result.isConfirmed) return;
            }
            clearPhoneBoardFixedRow(tr);
            initEmailPhoneBoardModal().catch(() => {});
            syncGooglePreviewFromForm();
            return;
          }
          const extraBtn = e.target.closest('.phone-board-extra-remove');
          if (!extraBtn) return;
          e.preventDefault();
          const row = extraBtn.closest('.phone-board-extra-row');
          if (!row) return;
          if (window.Swal) {
            const result = await Swal.fire({
              title: 'Delete this row?',
              text: 'This extra phone board row will be removed.',
              icon: 'warning',
              showCancelButton: true,
              confirmButtonText: 'Delete',
              cancelButtonText: 'Cancel',
              confirmButtonColor: '#dc3545',
              focusCancel: true,
            });
            if (!result.isConfirmed) return;
          }
          row.remove();
          syncGooglePreviewFromForm();
        });
      }
      if (phoneModal && !phoneModal.dataset.extraInputBound) {
        phoneModal.dataset.extraInputBound = '1';
        phoneModal.addEventListener('input', (e) => {
          if (e.target.closest && e.target.closest('#phone-board-extra-tbody')) syncGooglePreviewFromForm();
        });
        phoneModal.addEventListener('change', (e) => {
          if (e.target.closest && e.target.closest('#phone-board-extra-tbody')) syncGooglePreviewFromForm();
        });
      }
    })();

    // Initial sync so the preview immediately reflects the user's current time.
    syncHeaderGreetingDateToNow();

    // Enable submit only when at least one recipient is selected
    const recipientsSelect = document.getElementById('customRecipientsSelect');
    const sendBtn = document.getElementById('customSendBtn');
    const recipientsHint = document.getElementById('customRecipientsHint');

    const sendForm = document.getElementById('customEmailSendForm');
    const loadingOverlay = document.getElementById('emailCustomLoadingOverlay');
    const loadingBox = document.getElementById('emailCustomLoadingBox');
    const updateRecipientsUI = () => {
      if (!recipientsSelect || !sendBtn) return;
      const selected = Array.from(recipientsSelect.selectedOptions || []).map(o => o.value);
      const hasAny = selected.length > 0;
      sendBtn.disabled = !hasAny;
      if (recipientsHint) recipientsHint.hidden = hasAny;
    };
    if (recipientsSelect) {
      recipientsSelect.addEventListener('change', updateRecipientsUI);
      updateRecipientsUI();
    }

    const applyEmailLayoutPreview = () => {
      const sel = document.getElementById('emailTemplateSelect');
      const inner = document.getElementById('emailPreviewInner');
      const panelSd = document.getElementById('emailFragmentSportsdata');
      const panelGo = document.getElementById('emailFragmentGoogle');
      const panelRr = document.getElementById('emailFragmentRomperRoom');
      const panelMq = document.getElementById('emailFragmentMarquee');
      const ctrlSd = document.getElementById('emailControlsSportsdata');
      const ctrlGo = document.getElementById('emailControlsGoogle');
      const ctrlRr = document.getElementById('emailControlsRomper');
      const ctrlMq = document.getElementById('emailControlsMarquee');
      if (!sel || !inner) return;
      const isGoogle = sel.value === 'google';
      const isRomper = sel.value === 'romper_room';
      const isMarquee = sel.value === 'romper_marquee';
      const isBlank = sel.value === 'blank';
      const isMorning = sel.value === 'morning_scoreboard';
      const panelMs = document.getElementById('emailFragmentMorning');
      const ctrlMs = document.getElementById('emailControlsMorning');
      if (panelMs) panelMs.style.display = isMorning ? 'block' : 'none';
      if (ctrlMs) ctrlMs.style.display = isMorning ? 'block' : 'none';
      inner.classList.toggle('email-preview--google', isGoogle);
      inner.classList.toggle('email-preview--romper', isRomper);
      inner.classList.toggle('email-preview--marquee', isMarquee);
      inner.parentElement.classList.toggle('email-preview-frame--morning', isMorning);
      inner.closest('.email-custom-grid').classList.toggle('email-custom-grid--morning', isMorning);
      if (panelSd) panelSd.style.display = isBlank ? 'block' : 'none';
      if (panelGo) panelGo.style.display = isGoogle ? 'block' : 'none';
      if (panelRr) panelRr.style.display = isRomper ? 'block' : 'none';
      if (panelMq) panelMq.style.display = isMarquee ? 'block' : 'none';
      if (ctrlSd) ctrlSd.style.display = (isBlank || isRomper || isMorning) ? 'block' : 'none';
      if (ctrlGo) ctrlGo.style.display = isGoogle ? 'block' : 'none';
      if (ctrlRr) ctrlRr.style.display = isRomper ? 'block' : 'none';
      if (ctrlMq) ctrlMq.style.display = isMarquee ? 'block' : 'none';
      if (isMarquee) {
        const frame = document.getElementById('emailFragmentMarqueeFrame');
        const src = frame ? frame.getAttribute('data-src') : '';
        if (frame && src && frame.getAttribute('src') !== src) {
          frame.setAttribute('src', src);
        }
      }
      if (isGoogle) syncGooglePreviewFromForm();
    };

    const templateSelect = document.getElementById('emailTemplateSelect');
    if (templateSelect) {
      templateSelect.addEventListener('change', applyEmailLayoutPreview);
      applyEmailLayoutPreview();
    }

    const serializePreviewBody = () => {
      const sel = document.getElementById('emailTemplateSelect');
      const tpl = sel ? sel.value : 'blank';
      const isGoogle = tpl === 'google';
      const isRomper = tpl === 'romper_room';
      const isMarquee = tpl === 'romper_marquee';
      const panel = tpl === 'morning_scoreboard'
        ? document.getElementById('emailFragmentMorning')
        : isGoogle
        ? document.getElementById('emailFragmentGoogle')
        : (isRomper
          ? document.getElementById('emailFragmentRomperRoom')
          : document.getElementById('emailFragmentSportsdata'));
      const bodyField = document.getElementById('customEmailBody');
      if (!bodyField) return;
      if (isGoogle || isMarquee) {
        bodyField.value = '';
        return;
      }
      if (!panel) return;
      bodyField.value = panel.innerHTML;
    };

    const escapeHtml = (unsafe) => {
      return String(unsafe)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    };

    // Keep the header title in sync with the Subject field.
    const syncHeaderTitleToSubject = () => {
      const subjectInput = document.getElementById('customEmailSubject');
      if (!subjectInput) return;
      const headerEls = document.querySelectorAll('#emailFragmentSportsdata .header-title');
      if (!headerEls.length) return;

      const raw = subjectInput.value || '';
      const safe = escapeHtml(raw);

      // Color only the "Data" word when present to match existing template styling.
      // (We escape first, then inject a controlled span.)
      headerEls.forEach((headerEl) => {
        if (safe.includes('Data')) {
          const parts = safe.split('Data');
          headerEl.innerHTML =
            parts[0] + "<span style=\"color:#FF9800;\">Data</span>" + parts.slice(1).join('Data');
        } else {
          headerEl.textContent = raw;
        }
      });
    };

    const showLoading = (msg) => {
      if (loadingOverlay) {
        loadingOverlay.style.display = 'flex';
        if (loadingBox && msg) {
          const t = loadingBox.querySelector('.email-custom-loading-text');
          if (t) t.textContent = msg;
        }
      }
    };

    const hideLoading = () => {
      if (loadingOverlay) loadingOverlay.style.display = 'none';
    };

    // AJAX send (no redirect)
    if (sendForm) {
      sendForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        if (!sendBtn) return;
        if (sendBtn.disabled) return;

        const tplSel = document.getElementById('emailTemplateSelect');
        if (tplSel && tplSel.value === 'blank') {
          syncHeaderTitleToSubject();
          syncHeaderGreetingDateToNow();
        }
        serializePreviewBody();
        try {
          showLoading('Sending email... please wait');

          const actionUrl = sendForm.getAttribute('action');
          const formData = new FormData(sendForm);

          const res = await fetch(actionUrl, {
            method: 'POST',
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
            }
          });

          const data = await res.json().catch(() => ({}));

          hideLoading();
          sendBtn.disabled = false;
          updateRecipientsUI();

          if (res.ok && data && data.success) {
            if (window.Swal) {
              Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: data.message || 'Email sent successfully!',
                showConfirmButton: false,
                timer: 3000
              });
            }
          } else {
            const msg = (data && (data.message || data.error)) ? (data.message || data.error) : 'Email sending failed.';
            if (window.Swal) {
              Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: msg,
                showConfirmButton: false,
                timer: 4000
              });
            }
          }
        } catch (err) {
          hideLoading();
          sendBtn.disabled = false;
          updateRecipientsUI();

          if (window.Swal) {
            Swal.fire({
              toast: true,
              position: 'top-end',
              icon: 'error',
              title: 'Network error while sending email.',
              showConfirmButton: false,
              timer: 4000
            });
          }
        }
      });
    }

    // Update title live while user types.
    const subjectInput = document.getElementById('customEmailSubject');
    if (subjectInput) {
      subjectInput.addEventListener('input', syncHeaderTitleToSubject);
      syncHeaderTitleToSubject();
    }

    /** Same featured-match slots as homepage (home.blade.php /fetch-data handler). */
    function applyEmailFeaturedMatches(d) {
      if (!d) return;
      const $ = (id) => document.getElementById(id);
      const safe = (v) => (v === null || v === undefined) ? '' : String(v);

      const locs = [null, d.loc1, d.loc2, d.loc3, d.loc4];
      const awayImages = [null, d.team1awayImage, d.team2awayImage, d.team3awayImage, d.team4awayImage];
      const homeImages = [null, d.team1homeImage, d.team2homeImage, d.team3homeImage, d.team4homeImage];
      const avatars = [null, d.EcapersName1Avatar, d.EcapersName2Avatar, d.EcapersName3Avatar, d.EcapersName4Avatar];
      const capperUrls = [null, d.CapperUrl1, d.CapperUrl2, d.CapperUrl3, d.CapperUrl4];
      const adsKeys = ['ADS1', 'ADS2', 'ADS3', 'ADS4', 'ADS5'];

      for (let n = 1; n <= 4; n++) {
        const setText = (id, v) => { const el = $(id); if (el) el.textContent = safe(v); };

        setText('ec-away' + n + 'location', d['away' + n + 'location']);
        setText('ec-away' + n + 'nickname', d['away' + n + 'nickname']);
        setText('ec-home' + n + 'location', d['home' + n + 'location']);
        setText('ec-home' + n + 'nickname', d['home' + n + 'nickname']);
        setText('ec-sdx' + n + '_position', d['sdx' + n + '_position']);
        setText('ec-sdx' + n + 'FirstName', d['sdx' + n + 'FirstName']);
        setText('ec-sdx' + n + 'LastName', d['sdx' + n + 'LastName']);
        setText('ec-sdx' + n + 'streak', d['sdx' + n + 'streak']);

        const awayImg = $('ec-teamaway' + (n + 1));
        const homeImg = $('ec-teamhome' + (n + 1));
        if (awayImg && locs[n]) {
          awayImg.setAttribute('src', '/img/' + locs[n] + awayImages[n]);
        }
        if (homeImg && locs[n]) {
          homeImg.setAttribute('src', '/img/' + locs[n] + homeImages[n]);
        }

        const capImg = $('ec-maincapper-image' + (n + 1));
        if (capImg && avatars[n]) {
          capImg.setAttribute('src', '/img/headshots/' + avatars[n]);
        }

        const capUrl = $('ec-CapperUrl' + n);
        if (capUrl && capperUrls[n]) {
          capUrl.setAttribute('href', capperUrls[n]);
        }

        const rk = 'result' + n;
        const resVal = d[rk];
        const hasResult = resVal !== null && resVal !== undefined && String(resVal).trim() !== '';

        const imgEl = $('ec-result' + n);
        const textWrap = $('ec-result' + n + '_text');
        const pawEl = $('ec-sdx' + n + 'paw');

        if (hasResult) {
          let resultImage = '';
          if (resVal === 'win') resultImage = 'money.png';
          else if (resVal === 'loss') resultImage = 'trash.png';
          else if (resVal === 'rain') resultImage = 'rain.png';
          else if (resVal === 'rain1') resultImage = 'rain1.png';
          else if (resVal === 'push') resultImage = 'push.png';
          if (imgEl && resultImage) {
            imgEl.setAttribute('src', '/img/adds/' + resultImage);
            imgEl.style.display = 'block';
          }
          if (textWrap) textWrap.style.display = 'none';
        } else {
          if (imgEl) imgEl.style.display = 'none';
          if (textWrap) textWrap.style.display = 'block';
          if (pawEl) pawEl.textContent = '$' + safe(d['sdx' + n + 'paw']);
        }

        const fn = d['sdx' + n + 'FirstName'];
        const displayEl = $('ec-display' + n);
        const adsEl = $('ec-ads' + n);
        const adsImg = $('ec-ads' + n + '_image');

        if (adsKeys.indexOf(fn) !== -1) {
          if (adsImg) adsImg.setAttribute('src', '/img/adds/' + fn + '.png');
          if (adsEl) adsEl.style.display = 'block';
          if (displayEl) displayEl.style.display = 'none';
        } else {
          if (adsEl) adsEl.style.display = 'none';
          if (displayEl) displayEl.style.display = 'table';
        }

        const goUrl = capperUrls[n];
        if (goUrl) {
          ['ec-display' + n, 'ec-ads' + n].forEach((bid) => {
            const el = $(bid);
            if (el) {
              el.style.cursor = 'pointer';
              el.onclick = function () { window.location.href = goUrl; };
            }
          });
        }
      }
    }

    // Auto-fill marquee + featured matches from /fetch-data when available
    try {
      fetch("{{ url('/fetch-data') }}")
        .then(r => r.ok ? r.json() : Promise.reject(r))
        .then(data => {
          const first = Array.isArray(data) ? data[0] : (Array.isArray(data?.data) ? data.data[0] : data);
          if (!first) return;

          const safeText = v => (v === null || v === undefined) ? '' : String(v);

          const name = safeText(
              first.EcapersName
              || first.capper_name
              || first.handicapper
              || first.name
              || first.expert
              || ''
          );
          const par = safeText(first.paw_price || first.par_price || first.paw || first.par || first.price || '');
          const pre = safeText(first.pre_price || first.prepaid || first.pre_post || '');
          const streak = safeText(first.streak || first.record || first.ytd || '');
          const photo = safeText(first.maincapperimage || first.photo || first.avatar || '');
          const result = safeText(first.result || '').toLowerCase();

          if (name) {
            document.querySelectorAll('.ec-marquee-name').forEach(el => el.textContent = name);
          }
          if (par) {
            const val = par.trim().startsWith('$') ? par.trim() : '$' + par.trim();
            document.querySelectorAll('.ec-marquee-par').forEach(el => el.textContent = val);
          }
          if (pre) {
            const val = pre.trim().startsWith('$') ? pre.trim() : '$' + pre.trim();
            document.querySelectorAll('.ec-marquee-prepost').forEach(el => el.textContent = val);
          }
          if (streak) {
            document.querySelectorAll('.ec-marquee-record').forEach(el => el.textContent = streak);
          }
          if (photo) {
            // Convert absolute URL to local headshot path, using the filename only
            let filename = photo.split('/').pop();
            if (filename) {
              const localSrc = '/img/headshots/' + filename;
              document.querySelectorAll('.ec-marquee-photo').forEach(el => {
                if (el && el.tagName === 'IMG') {
                  el.src = localSrc;
                }
              });
            }
          }

          // Result-based money icon (win/loss/rain/push) like home page
          if (result) {
            let resultImage = '';
            if (result === 'win') {
              resultImage = 'money.png';
            } else if (result === 'loss') {
              resultImage = 'trash.png';
            } else if (result === 'rain') {
              resultImage = 'rain.png';
            } else if (result === 'rain1') {
              resultImage = 'rain1.png';
            } else if (result === 'push') {
              resultImage = 'push.png';
            }
            if (resultImage) {
              const src = '/img/adds/' + resultImage;
              // update money icons in PAW & Pre-Paid
              document.querySelectorAll('.ec-marquee-money').forEach(img => {
                if (img && img.tagName === 'IMG') {
                  img.src = src;
                }
              });
              // update dedicated Result column icon & text
              document.querySelectorAll('.ec-marquee-result-icon').forEach(img => {
                if (img && img.tagName === 'IMG') {
                  img.src = src;
                }
              });
            }
          }

          applyEmailFeaturedMatches(first);
        })
        .catch(() => {});
    } catch(e) {}

    /** 4 Core score column (homepage container_score1 + handleSelection_sport → get_sport_data). */
    function applyEmailCoreScore(sport) {
      if (!sport || sport === 'alltime') return;
      const url = "{{ url('/get_sport_data') }}?sport=" + encodeURIComponent(sport);
      fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.ok ? r.json() : Promise.reject(r))
        .then((resp) => {
          if (resp.status !== 200 || !resp.data) return;
          const d = resp.data;
          const winEl = document.getElementById('ec-core-win');
          const lossEl = document.getElementById('ec-core-loss');
          const profitEl = document.getElementById('ec-core-profit');
          const dateEl = document.getElementById('ec-core-date');
          if (winEl) winEl.textContent = d.win != null ? String(d.win) : '';
          if (lossEl) lossEl.textContent = d.loss != null ? String(d.loss) : '';
          if (profitEl) profitEl.textContent = d.profit != null ? String(d.profit) : '';
          if (dateEl && d.sport === '4core') dateEl.textContent = d.label || ('4 Core ' + (d.date || ''));
        })
        .catch(() => {});
    }

    const coreSelect = document.getElementById('ec-core-format');
    if (coreSelect) {
      coreSelect.addEventListener('change', function () {
        if (this.value === 'alltime') {
          window.location.href = "{{ url('/alltime') }}";
          return;
        }
        applyEmailCoreScore(this.value);
      });
      applyEmailCoreScore(coreSelect.value || '4core');
    }

    /** 2 Mins Reports (homepage minutes_* + handleSelection_sport else-branch → get_sport_data). */
    function applyEmail2MinsScore(sport) {
      if (!sport || sport === 'alltime') return;
      const url = "{{ url('/get_sport_data') }}?sport=" + encodeURIComponent(sport);
      fetch(url, { credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.ok ? r.json() : Promise.reject(r))
        .then((resp) => {
          if (resp.status !== 200 || !resp.data) return;
          const d = resp.data;
          if (d.sport === '4core') return;
          const winEl = document.getElementById('ec-minutes-win');
          const lossEl = document.getElementById('ec-minutes-loss');
          const profitEl = document.getElementById('ec-minutes-profit');
          const dateEl = document.getElementById('ec-minutes-date');
          if (winEl) winEl.textContent = d.win != null ? String(d.win) : '';
          if (lossEl) lossEl.textContent = d.loss != null ? String(d.loss) : '';
          if (profitEl) profitEl.textContent = d.profit != null ? String(d.profit) : '';
          if (dateEl && d.date) dateEl.textContent = '2 Mins Reports ' + d.date;
        })
        .catch(() => {});
    }

    const twoMinsSelect = document.getElementById('ec-2mins-format');
    if (twoMinsSelect) {
      twoMinsSelect.addEventListener('change', function () {
        if (this.value === 'alltime') {
          window.location.href = "{{ url('/alltime') }}";
          return;
        }
        applyEmail2MinsScore(this.value);
      });
      applyEmail2MinsScore(twoMinsSelect.value || 'NBA');
    }
  })();
</script>
<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script src="{{ asset('js/modules/email-romper-room-preview.js') }}?v=4"></script>
<script>
  (function () {
    if (!window.EmailRomperRoomPreview) return;
    window.EmailRomperRoomPreview.init({
      fetchDataUrl: "{{ url('/fetch-data') }}",
      getSportDataUrl: "{{ url('/get_sport_data') }}",
      alltimeUrl: "{{ url('/alltime') }}",
    });
  })();
</script>
<script>
  (function () {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    if (typeof axios !== 'undefined') {
      if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
      axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
      axios.defaults.headers.common['Accept'] = 'application/json';
    }

    const btn = document.getElementById('ec-save-buzz-lobby');
    if (!btn || typeof axios === 'undefined') return;

    const toast = (icon, title) => {
      if (typeof Swal === 'undefined') {
        alert(title);
        return;
      }
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: icon,
        title: title,
        showConfirmButton: false,
        timer: 2800,
        timerProgressBar: true,
      });
    };

    btn.addEventListener('click', async function () {
      const greetingEl = document.getElementById('ec-buzz-greeting');
      const bodyEl = document.getElementById('ec-buzz-body');
      const greeting = greetingEl ? greetingEl.value : '';
      const body = bodyEl ? bodyEl.value : '';

      if (!String(greeting).trim() && !String(body).trim()) {
        toast('error', 'Enter a buzzing greeting or body first.');
        return;
      }

      btn.disabled = true;
      const original = btn.textContent;
      btn.textContent = 'Saving…';

      try {
        const res = await axios.put('{{ url('/api/v1/romper-lobby/buzz') }}', {
          buzz_greeting: greeting,
          buzz_body: body,
        }, {
          headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
          },
        });

        if (res.data && res.data.status) {
          toast('success', res.data.message || 'Saved to Romper Lobby.');
        } else {
          toast('error', (res.data && res.data.message) || 'Could not save buzz content.');
        }
      } catch (err) {
        const msg = err?.response?.data?.message || err?.message || 'Could not save buzz content.';
        toast('error', msg);
      } finally {
        btn.disabled = false;
        btn.textContent = original;
      }
    });

    const marqueeBtn = document.getElementById('ec-save-marquee-lobby');
    if (marqueeBtn) {
      marqueeBtn.addEventListener('click', async function () {
        const headline = document.getElementById('ec-rr-marquee-headline')?.value || '';
        const odds = document.getElementById('ec-rr-marquee-odds')?.value || '';
        const streak = document.getElementById('ec-rr-marquee-streak')?.value || '';
        const trend = document.getElementById('ec-rr-marquee-trend')?.value || '';
        const badge = document.getElementById('ec-rr-marquee-badge')?.value || '';

        if (![headline, odds, streak, trend, badge].some((v) => String(v).trim())) {
          toast('error', 'Enter at least one marquee field first.');
          return;
        }

        marqueeBtn.disabled = true;
        const original = marqueeBtn.textContent;
        marqueeBtn.textContent = 'Saving…';

        try {
          const res = await axios.put('{{ url('/api/v1/romper-lobby/marquee') }}', {
            headline,
            score: headline,
            odds,
            streak,
            trend,
            badge,
          }, {
            headers: {
              Accept: 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
            },
          });

          if (res.data && res.data.status) {
            toast('success', res.data.message || 'Marquee saved to Romper Lobby.');
          } else {
            toast('error', (res.data && res.data.message) || 'Could not save marquee.');
          }
        } catch (err) {
          const msg = err?.response?.data?.message || err?.message || 'Could not save marquee.';
          toast('error', msg);
        } finally {
          marqueeBtn.disabled = false;
          marqueeBtn.textContent = original;
        }
      });
    }
  })();
</script>
@endsection

