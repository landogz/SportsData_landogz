@extends('auth.layouts')

@section('content')
{{-- Starshiip · Job Jar — Coach / Magic / Claude. Axios SPA; no page reload. --}}
<style>
  .jj-page{
    --jj-ink:#0f172a;--jj-muted:#64748b;--jj-line:#e2e8f0;--jj-soft:#f1f5f9;
    --jj-accent:#ff6b2c;--jj-navy:#0b2545;--jj-ok:#059669;--jj-wish:#7c3aed;
  }
  .jj-wrap{padding-bottom:2.5rem;background:#f8fafc;margin:-1rem -.75rem 0;padding:.75rem .75rem 2.5rem}
  @media(min-width:768px){.jj-wrap{margin:-1rem -1.5rem 0;padding:1rem 1.5rem 2.5rem}}
  #main .admin-page-header.is-light{
    background:#fff!important;color:var(--jj-ink)!important;border-bottom:1px solid var(--jj-line)!important;
    border-radius:0!important;margin-bottom:1rem!important;padding:1.1rem 0!important;
  }
  #main .admin-page-header.is-light h1{color:var(--jj-ink)!important;font-weight:800!important}
  #main .admin-page-header.is-light .admin-page-header-sub{color:var(--jj-muted)!important}
  .jj-brand{font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--jj-accent);margin:0 0 .25rem}
  .jj-grid{display:grid;gap:1rem}
  @media(min-width:1100px){.jj-grid{grid-template-columns:minmax(0,1.15fr) minmax(280px,.85fr)}}
  .jj-card{background:#fff;border:1px solid var(--jj-line);border-radius:14px;box-shadow:0 1px 3px rgba(15,23,42,.06);padding:1rem 1.1rem}
  .jj-card h2{margin:0 0 .75rem;font-size:.95rem;font-weight:800;color:var(--jj-ink)}
  .jj-lanes{display:grid;gap:.85rem}
  @media(min-width:768px){.jj-lanes{grid-template-columns:repeat(3,minmax(0,1fr))}}
  .jj-lane{background:var(--jj-soft);border:1px solid var(--jj-line);border-radius:12px;padding:.65rem;min-height:180px}
  .jj-lane-head{display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.55rem}
  .jj-lane-title{font-size:.72rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase;margin:0}
  .jj-lane[data-lane="daily"] .jj-lane-title{color:#1d4ed8}
  .jj-lane[data-lane="active"] .jj-lane-title{color:var(--jj-ok)}
  .jj-lane[data-lane="wish_list"] .jj-lane-title{color:var(--jj-wish)}
  .jj-lane-count{font-size:.7rem;font-weight:700;color:var(--jj-muted)}
  .jj-plan{background:#fff;border:1px solid var(--jj-line);border-radius:10px;padding:.65rem .7rem;margin-bottom:.5rem}
  .jj-plan-title{font-size:.88rem;font-weight:700;color:var(--jj-ink);margin:0 0 .25rem;word-break:break-word}
  .jj-plan-meta{display:flex;flex-wrap:wrap;gap:.35rem;margin-bottom:.35rem}
  .jj-pill{display:inline-flex;align-items:center;min-height:28px;padding:.15rem .45rem;border-radius:999px;font-size:.65rem;font-weight:700;background:#e2e8f0;color:#334155}
  .jj-pill.is-p1{background:#fee2e2;color:#b91c1c}
  .jj-pill.is-p2{background:#ffedd5;color:#c2410c}
  .jj-pill.is-p3{background:#e0e7ff;color:#3730a3}
  .jj-plan-def{font-size:.75rem;color:var(--jj-muted);margin:0;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
  .jj-plan-actions{display:flex;flex-wrap:wrap;gap:.35rem;margin-top:.5rem}
  .jj-btn{appearance:none;border:1px solid var(--jj-line);background:#fff;color:var(--jj-ink);border-radius:10px;min-height:44px;padding:.4rem .85rem;font-weight:700;font-size:.8rem;cursor:pointer;touch-action:manipulation}
  .jj-btn:hover{background:var(--jj-soft)}
  .jj-btn-primary{background:var(--jj-accent);border-color:var(--jj-accent);color:#fff}
  .jj-btn-primary:hover{filter:brightness(.95);background:var(--jj-accent);color:#fff}
  .jj-btn-ghost{background:transparent}
  .jj-btn-danger{color:#b91c1c;border-color:#fecaca}
  .jj-btn:disabled{opacity:.55;cursor:not-allowed}
  .jj-field{display:flex;flex-direction:column;gap:.3rem;margin-bottom:.75rem}
  .jj-field label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--jj-muted)}
  .jj-field input,.jj-field select,.jj-field textarea{
    min-height:44px;border:1px solid #d0d5dd;border-radius:10px;padding:.5rem .75rem;font-size:.9rem;width:100%;
  }
  .jj-field textarea{min-height:96px;resize:vertical}
  .jj-chat{display:flex;flex-direction:column;gap:.65rem;max-height:420px}
  .jj-chat-log{flex:1 1 auto;overflow:auto;border:1px solid var(--jj-line);border-radius:10px;background:#fafafa;padding:.65rem;min-height:180px}
  .jj-msg{margin-bottom:.65rem;padding:.55rem .7rem;border-radius:10px;font-size:.82rem;line-height:1.45;white-space:pre-wrap;word-break:break-word}
  .jj-msg.is-user{background:#eff6ff;color:#1e3a8a}
  .jj-msg.is-assistant{background:#ecfdf5;color:#065f46}
  .jj-msg-role{font-size:.62rem;font-weight:800;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.2rem;opacity:.75}
  .jj-draft{border:1px dashed #fdba74;background:#fff7ed;border-radius:12px;padding:.85rem;margin-top:.75rem}
  .jj-draft pre{white-space:pre-wrap;font-size:.78rem;margin:0;max-height:220px;overflow:auto}
  .jj-status{font-size:.75rem;color:var(--jj-muted);margin:0 0 .5rem}
  .jj-empty{font-size:.8rem;color:var(--jj-muted);padding:.5rem;text-align:center}
  .jj-toolbar{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;margin-bottom:.85rem}
  .jj-ai-badge{font-size:.7rem;font-weight:700;padding:.25rem .55rem;border-radius:999px;background:#ecfdf5;color:#047857}
  .jj-ai-badge.is-off{background:#fef2f2;color:#b91c1c}
</style>

<div class="jj-wrap" id="jj-root" data-csrf="{{ csrf_token() }}">
  <div class="admin-page-header is-light">
    <div class="container-fluid px-0">
      <p class="jj-brand">Starshiip · Move with us · Liftoff</p>
      <h1>Job Jar</h1>
      <p class="admin-page-header-sub mb-0">Coach tickets · Daily MJR · Active · Wish List · Claude love. Help Us help Them.</p>
    </div>
  </div>

  <div class="jj-toolbar">
    <span class="jj-ai-badge" data-jj-ai>AI…</span>
    <span class="jj-status" data-jj-mlb></span>
    <button type="button" class="jj-btn jj-btn-ghost" data-jj-refresh>Refresh</button>
  </div>

  <div class="jj-grid">
    <div>
      <div class="jj-card mb-3">
        <h2>Lanes</h2>
        <p class="jj-status mb-2">Priority 1–5 · definition · goals · dates. Drag isn’t required — use Move.</p>
        <div class="jj-lanes" data-jj-lanes>
          <div class="jj-lane" data-lane="daily">
            <div class="jj-lane-head"><p class="jj-lane-title">Daily (MJR)</p><span class="jj-lane-count" data-jj-count="daily">0</span></div>
            <div data-jj-lane-body="daily"></div>
          </div>
          <div class="jj-lane" data-lane="active">
            <div class="jj-lane-head"><p class="jj-lane-title">Active</p><span class="jj-lane-count" data-jj-count="active">0</span></div>
            <div data-jj-lane-body="active"></div>
          </div>
          <div class="jj-lane" data-lane="wish_list">
            <div class="jj-lane-head"><p class="jj-lane-title">Wish List</p><span class="jj-lane-count" data-jj-count="wish_list">0</span></div>
            <div data-jj-lane-body="wish_list"></div>
          </div>
        </div>
      </div>

      <div class="jj-card">
        <h2>Submit ticket (napkin)</h2>
        <p class="jj-status">Claude defines with love — never yells. Then save to a lane.</p>
        <div class="jj-field">
          <label for="jjNapkin">Napkin</label>
          <textarea id="jjNapkin" data-jj-napkin placeholder="e.g. Define ATS &amp; OU on the 2 Mins matrix…"></textarea>
        </div>
        <div class="jj-field">
          <label for="jjProject">Project</label>
          <select id="jjProject" data-jj-project></select>
        </div>
        <button type="button" class="jj-btn jj-btn-primary" data-jj-define>Define with Claude</button>
        <div class="jj-draft d-none" data-jj-draft>
          <p class="jj-status fw-bold mb-1">Draft definition</p>
          <pre data-jj-draft-body></pre>
          <div class="d-flex flex-wrap gap-2 mt-2">
            <button type="button" class="jj-btn jj-btn-primary" data-jj-accept>Save to Job Jar</button>
            <button type="button" class="jj-btn jj-btn-ghost" data-jj-draft-clear>Clear</button>
          </div>
        </div>
      </div>
    </div>

    <div>
      <div class="jj-card mb-3">
        <h2>New project</h2>
        <div class="jj-field">
          <label for="jjNewTitle">Title</label>
          <input id="jjNewTitle" type="text" data-jj-new-title maxlength="200" placeholder="Starshiip · …">
        </div>
        <div class="jj-field">
          <label for="jjNewSummary">Summary</label>
          <textarea id="jjNewSummary" data-jj-new-summary rows="2"></textarea>
        </div>
        <button type="button" class="jj-btn jj-btn-primary" data-jj-new-project>Save project</button>
      </div>

      <div class="jj-card">
        <h2>Coach room</h2>
        <p class="jj-status">Chat with Claude about Active / Daily / Wish List.</p>
        <div class="jj-chat">
          <div class="jj-chat-log" data-jj-chat-log></div>
          <div class="jj-field mb-0">
            <label for="jjChat">Message</label>
            <textarea id="jjChat" data-jj-chat-body rows="2" placeholder="Ask Claude…"></textarea>
          </div>
          <button type="button" class="jj-btn jj-btn-primary" data-jj-chat-send>Send</button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.JobJarConfig = {
    boardUrl: @json(url('/api/v1/job-jar')),
    csrfToken: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/job-jar/admin-board.js') }}?v={{ @filemtime(public_path('js/modules/job-jar/admin-board.js')) ?: time() }}"></script>
@endpush
