@extends('auth.layouts')

@section('content')
<style>
  .email-custom-wrap{padding:1rem;}
  .email-custom-grid{display:grid;grid-template-columns:minmax(0,320px) minmax(0,1fr);gap:1.5rem;align-items:flex-start;}
  .email-custom-card{background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,0.06);border:1px solid #e5e7eb;overflow:hidden;}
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
  .email-preview-frame{background:#e5e7eb;padding:0.75rem;}
  .email-preview-inner{background:#e8e4de;border-radius:8px;overflow:hidden;max-height:80vh;overflow:auto;}
  .email-custom-hidden{display:none;}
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
  }
</style>

@php
  $hour = now()->hour;
  $ecHeaderGreeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
@endphp

<div class="pagetitle">
  <h1>Custom Email Template Preview</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
      <li class="breadcrumb-item"><a href="{{ route('email-sender.index') }}">Email Sender</a></li>
      <li class="breadcrumb-item active">Custom Template Preview</li>
    </ol>
  </nav>
</div>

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
          <input type="hidden" name="template" value="blank">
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
            <input type="text" name="subject" id="customEmailSubject" value="SportsData ODDS Daily Digest" required>
          </div>

          <textarea id="customEmailBody" name="body" class="email-custom-hidden"></textarea>

        <div class="email-custom-field">
          <label>Header greeting <small>(e.g. Good Morning)</small></label>
          <input type="text" id="ec-header-greeting" value="{{ $ecHeaderGreeting }}">
        </div>
        <div class="email-custom-field">
          <label>Header date line</label>
          <input type="text" id="ec-header-date" value="{{ now()->format('l, F j, Y') }}">
        </div>
        <div class="email-custom-field">
          <label>Buzzing greeting</label>
          <input type="text" id="ec-buzz-greeting" value="🌅 Good Morning Everyone 🌿 Taco Tue, March 17th 🍀">
        </div>
        <div class="email-custom-field">
          <label>Buzzing body</label>
          <textarea id="ec-buzz-body">An Absolute Double Mint Double Take on this Taco Tuesday… Happy St. Patrick's Day Everyone (( Irish &amp; All - Green Eggs &amp; Ham !! ))

The 🐊 Gators are feeling the Heat — Vanderbilt train wreak beatdown last week. Florida HC:

"If we have to run into that issue, there's worse problems in the world" Gators HC Todd Golden said earlier this week.

"[But] I would enjoy somebody else in Houston [rather] than Houston."

Houston… Do we have a problem? Florida finished the season 1-7 when trailing at the Half… guess who they came back to defeat 98-94 earlier in Tennessee 🌅

Potential Toxic: Runaway train derailment — Sweet 16 Kiner… Mark Your Calendar</textarea>
          <div class="email-custom-hint">Paragraphs are preserved; emojis allowed.</div>
        </div>
        <div class="email-custom-field">
          <label>Weather name</label>
          <input type="text" id="ec-weather-name" value="Marc Lawrence">
        </div>
        <div class="email-custom-field">
          <label>Weather temperature</label>
          <input type="text" id="ec-weather-temp" value="25°">
        </div>
        <div class="email-custom-field">
          <label>Weather description</label>
          <input type="text" id="ec-weather-desc" value="Partly Cloudy">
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
        <div class="email-preview-inner">
          {{-- Inline preview HTML --}}
          {!! view('emails.bulk-email-blackbook-preview-fragment', ['miniScores' => $miniScores ?? []])->render() !!}
        </div>
      </div>
    </div>
  </div>
</section>

<div id="emailCustomLoadingOverlay" class="email-custom-loading-overlay" aria-hidden="true">
  <div id="emailCustomLoadingBox" class="email-custom-loading-box">
    <div class="email-custom-loading-spinner" aria-hidden="true"></div>
    <div class="email-custom-loading-text">Sending email... please wait</div>
  </div>
</div>

<script>
  (function(){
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

    // Keep header greeting/date in sync with the user's local time.
    // This matters because the admin page can stay open while the time changes.
    const syncHeaderGreetingDateToNow = () => {
      const d = new Date();
      const hour = d.getHours();
      const greeting = hour < 12 ? 'Good Morning' : (hour < 18 ? 'Good Afternoon' : 'Good Evening');

      // Example output: "Thursday, March 19, 2026"
      const dateLine = d.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      });

      const greetingInput = document.getElementById('ec-header-greeting');
      if (greetingInput) greetingInput.value = greeting;
      document.querySelectorAll('.ec-header-greeting').forEach(el => { el.innerHTML = greeting; });

      const dateInput = document.getElementById('ec-header-date');
      if (dateInput) dateInput.value = dateLine;
      document.querySelectorAll('.ec-header-date').forEach(el => { el.textContent = dateLine; });
    };

    bindText('ec-header-greeting', '.ec-header-greeting');
    bindText('ec-header-date', '.ec-header-date');
    bindText('ec-buzz-greeting', '.ec-buzz-greeting');
    bindText('ec-buzz-body', '.ec-buzz-body', (val) => {
      const escaped = val.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
      return escaped.split(/\n{2,}/).map(p => '<p>'+p.replace(/\n/g,'<br>')+'</p>').join('');
    });
    bindText('ec-weather-name', '.ec-weather-name');
    bindText('ec-weather-temp', '.ec-weather-temp');
    bindText('ec-weather-desc', '.ec-weather-desc');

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

    const serializePreviewBody = () => {
      const previewInner = document.querySelector('.email-preview-inner');
      const bodyField = document.getElementById('customEmailBody');
      if (!previewInner || !bodyField) return;
      bodyField.value = previewInner.innerHTML;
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
      const headerEl = document.querySelector('.header-title');
      if (!headerEl) return;

      const raw = subjectInput.value || '';
      const safe = escapeHtml(raw);

      // Color only the "Data" word when present to match existing template styling.
      // (We escape first, then inject a controlled span.)
      if (safe.includes('Data')) {
        const parts = safe.split('Data');
        headerEl.innerHTML =
          parts[0] + "<span style=\"color:#FF9800;\">Data</span>" + parts.slice(1).join('Data');
      } else {
        headerEl.textContent = raw;
      }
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

        // Ensure title reflects the latest subject before serializing HTML.
        syncHeaderTitleToSubject();
        syncHeaderGreetingDateToNow();
        serializePreviewBody();

        try {
          sendBtn.disabled = true;
          updateRecipientsUI();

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

    // Auto-fill marquee from /fetch-data when available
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
        })
        .catch(() => {});
    } catch(e) {}
  })();
</script>
@endsection

