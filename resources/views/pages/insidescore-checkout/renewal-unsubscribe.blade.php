<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="color-scheme" content="light">
  <title>Unsubscribe · InsideScore renewals</title>
  <style>
    :root{
      --isc-ink:#0b2545;
      --isc-muted:#475569;
      --isc-line:#e2e8f0;
      --isc-bg:#eef2f7;
      --isc-card:#ffffff;
      --isc-accent:#ea580c;
      --isc-ok:#047857;
      --isc-ok-soft:#ecfdf5;
      --isc-warn-soft:#fff7ed;
      --isc-err:#b91c1c;
      --isc-err-soft:#fef2f2;
    }
    *{box-sizing:border-box;}
    body{
      margin:0;min-height:100vh;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
      background:var(--isc-bg);color:var(--isc-ink);
      -webkit-font-smoothing:antialiased;
    }
    .isc-page{
      min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;
      padding:clamp(1rem,4vw,2rem) clamp(.85rem,3vw,1.25rem) calc(2rem + env(safe-area-inset-bottom,0px));
    }
    .isc-brand{
      width:100%;max-width:440px;margin:0 0 .85rem;font-size:.72rem;font-weight:800;
      letter-spacing:.08em;text-transform:uppercase;color:#64748b;
    }
    .isc-card{
      width:100%;max-width:440px;background:var(--isc-card);border:1px solid var(--isc-line);
      border-radius:16px;padding:clamp(1.25rem,4vw,1.75rem);
      box-shadow:0 12px 32px rgba(11,37,69,.08);
    }
    .isc-kicker{
      margin:0 0 .45rem;font-size:.72rem;font-weight:800;letter-spacing:.07em;
      text-transform:uppercase;color:#64748b;
    }
    h1{margin:0 0 .75rem;font-size:clamp(1.25rem,4vw,1.5rem);line-height:1.25;letter-spacing:-.02em;}
    p{margin:0 0 .85rem;line-height:1.55;color:var(--isc-muted);font-size:.95rem;}
    .isc-email{
      display:block;margin:.15rem 0 1rem;padding:.65rem .85rem;border-radius:10px;
      background:#f8fafc;border:1px solid var(--isc-line);
      font-weight:700;color:var(--isc-ink);overflow-wrap:anywhere;word-break:break-word;
    }
    .isc-list{margin:0 0 1.15rem;padding:0 0 0 1.1rem;color:var(--isc-muted);font-size:.9rem;line-height:1.5;}
    .isc-list li{margin:0 0 .35rem;}
    .isc-actions{display:flex;flex-wrap:wrap;gap:.55rem;margin-top:.35rem;}
    .isc-btn{
      appearance:none;display:inline-flex;align-items:center;justify-content:center;gap:.4rem;
      min-height:44px;padding:.55rem 1.1rem;border-radius:10px;border:1px solid transparent;
      font-size:.9rem;font-weight:800;cursor:pointer;text-decoration:none;
      transition:background .15s ease,border-color .15s ease,color .15s ease,opacity .15s ease;
    }
    .isc-btn:focus-visible{outline:2px solid #fdba74;outline-offset:2px;}
    .isc-btn-primary{background:var(--isc-accent);color:#fff;}
    .isc-btn-primary:hover{background:#c2410c;}
    .isc-btn-primary:disabled,.isc-btn-primary[aria-busy="true"]{opacity:.7;cursor:wait;}
    .isc-btn-ghost{background:#fff;color:var(--isc-ink);border-color:var(--isc-line);}
    .isc-btn-ghost:hover{border-color:#fdba74;color:var(--isc-accent);}
    .isc-status{
      display:flex;align-items:flex-start;gap:.75rem;margin:0 0 1rem;padding:.9rem 1rem;
      border-radius:12px;border:1px solid transparent;
    }
    .isc-status-icon{
      flex:0 0 auto;width:40px;height:40px;border-radius:999px;display:grid;place-items:center;
    }
    .isc-status.is-ok{background:var(--isc-ok-soft);border-color:#a7f3d0;}
    .isc-status.is-ok .isc-status-icon{background:#047857;color:#fff;}
    .isc-status.is-err{background:var(--isc-err-soft);border-color:#fecaca;}
    .isc-status.is-err .isc-status-icon{background:#b91c1c;color:#fff;}
    .isc-status.is-confirm{background:var(--isc-warn-soft);border-color:#fed7aa;}
    .isc-status.is-confirm .isc-status-icon{background:#ea580c;color:#fff;}
    .isc-status h2{margin:0 0 .25rem;font-size:1rem;color:var(--isc-ink);}
    .isc-status p{margin:0;font-size:.88rem;}
    .isc-foot{width:100%;max-width:440px;margin:1rem 0 0;font-size:.8rem;color:#64748b;text-align:center;line-height:1.45;}
    .isc-foot a{color:var(--isc-ink);font-weight:700;}
    @media(prefers-reduced-motion:reduce){
      .isc-btn{transition:none;}
    }
  </style>
</head>
<body>
  <main class="isc-page">
    <p class="isc-brand">SportsData · InsideScore</p>

    <div class="isc-card">
      @if(!empty($ok))
        <div class="isc-status is-ok" role="status" aria-atomic="true">
          <span class="isc-status-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M5 12l5 5L20 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <div>
            <h2>{{ !empty($already) ? 'Already unsubscribed' : 'You’re unsubscribed' }}</h2>
            <p>
              {{ !empty($already)
                ? 'This email was already off the InsideScore renewal list.'
                : 'We won’t send InsideScore renewal reminders to this address.' }}
            </p>
          </div>
        </div>
        <p class="isc-kicker">Email</p>
        <span class="isc-email">{{ $email }}</span>
        <p>You can still renew anytime from the pricing or checkout page — this only stops the reminder emails.</p>
        <div class="isc-actions">
          <a class="isc-btn isc-btn-primary" href="{{ route('insidescore.pricing') }}">Back to pricing</a>
          <a class="isc-btn isc-btn-ghost" href="{{ url('/') }}">SportsData home</a>
        </div>

      @elseif(!empty($error))
        <div class="isc-status is-err" role="alert" aria-atomic="true">
          <span class="isc-status-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 8v5m0 3h.01M12 3a9 9 0 100 18 9 9 0 000-18z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          </span>
          <div>
            <h2>Link not valid</h2>
            <p>{{ $error }}</p>
          </div>
        </div>
        <p>Open the unsubscribe link from your latest renewal email, or reply to that email and we’ll help.</p>
        <div class="isc-actions">
          <a class="isc-btn isc-btn-primary" href="{{ route('insidescore.pricing') }}">Go to pricing</a>
        </div>

      @else
        <p class="isc-kicker">Email preferences</p>
        <h1>Stop renewal reminders?</h1>
        <div class="isc-status is-confirm" role="status">
          <span class="isc-status-icon" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4V6zm0 0l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <div>
            <h2>Confirm unsubscribe</h2>
            <p>This only stops the monthly InsideScore renewal emails. Packages are not cancelled.</p>
          </div>
        </div>
        <p class="isc-kicker">For</p>
        <span class="isc-email">{{ $email_param }}</span>
        <ul class="isc-list">
          <li>You will <strong>not</strong> get the 24th renewal reminder.</li>
          <li>You <strong>can</strong> still renew online anytime.</li>
          <li>No auto-charge either way.</li>
        </ul>
        <form method="post" action="{{ route('insidescore.renewal-unsubscribe.store') }}" id="isc-unsub-form">
          @csrf
          <input type="hidden" name="email" value="{{ $email_param }}">
          <input type="hidden" name="expires" value="{{ $expires }}">
          <input type="hidden" name="token" value="{{ $token }}">
          <div class="isc-actions">
            <button type="submit" class="isc-btn isc-btn-primary" id="isc-unsub-btn">
              Unsubscribe
            </button>
            <a class="isc-btn isc-btn-ghost" href="{{ route('insidescore.pricing') }}">Keep emails · pricing</a>
          </div>
        </form>
      @endif
    </div>

    <p class="isc-foot">
      SportsData InsideScore ·
      <a href="{{ route('insidescore.pricing') }}">Pricing</a>
    </p>
  </main>

  @if(empty($ok) && empty($error))
  <script>
    (function () {
      var form = document.getElementById('isc-unsub-form');
      var btn = document.getElementById('isc-unsub-btn');
      if (!form || !btn) return;
      form.addEventListener('submit', function () {
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
        btn.textContent = 'Unsubscribing…';
      });
    })();
  </script>
  @endif
  @include('partials.google-analytics')
</body>
</html>
