@extends('auth.layouts')

@section('content')
<style>
    .lc-header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #fff; padding: 1.5rem 0; margin-bottom: 0; border-radius: 0 0 16px 16px; border-left: 4px solid #22c55e; }
    .lc-header h1 { font-size: 1.5rem; margin: 0; }
    .lc-sticky-bar { background: #334155; color: #fff; padding: 0.6rem 1rem; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
    .lc-sticky-bar .btn { font-size: 0.875rem; }
    .lc-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #e5e7eb; overflow: hidden; margin-bottom: 1.5rem; }
    .lc-card-header { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 1rem 1.25rem; font-weight: 600; color: #334155; }
    .lc-admin-nav .nav-link { color: #64748b; font-weight: 500; border: none; border-bottom: 2px solid transparent; border-radius: 0; padding: 0.75rem 1rem; }
    .lc-admin-nav .nav-link:hover { color: #334155; }
    .lc-admin-nav .nav-link.active { color: #0f172a; border-bottom-color: #22c55e; background: transparent; }
    .lc-live-switch-wrap { display: flex; align-items: center; gap: 0.75rem; padding: 0.5rem 0; }
    .lc-live-switch-wrap .form-check-input { width: 3rem; height: 1.5rem; }
    .lc-live-badge-status { font-size: 0.8rem; font-weight: 700; padding: 0.25rem 0.5rem; border-radius: 6px; }
    .lc-live-badge-status.live { background: #dcfce7; color: #166534; }
    .lc-live-badge-status.offline { background: #fee2e2; color: #991b1b; }
    .lc-char-count { font-size: 0.8rem; color: #64748b; }
    .lc-char-count.warn { color: #ea580c; }
    .lc-youtube-preview { margin-top: 0.75rem; border-radius: 8px; overflow: hidden; background: #000; max-width: 360px; }
    .lc-youtube-preview iframe { display: block; width: 100%; height: 200px; border: 0; }
    .lc-table td, .lc-table th { vertical-align: middle; padding: 0.75rem 1rem; }
    .lc-table .msg-text { max-width: 320px; word-break: break-word; }
    .lc-badge-pinned { font-size: 0.7rem; }
    .lc-badge-hidden { background: #94a3b8; }
    .lc-admin-chat { border: 2px solid #22c55e; border-radius: 12px; overflow: hidden; background: #fff; }
    .lc-admin-chat .lc-admin-chat-header { background: linear-gradient(135deg, #166534 0%, #22c55e 100%); color: #fff; padding: 0.75rem 1rem; font-weight: 600; font-size: 0.95rem; }
    .lc-admin-chat .lc-admin-chat-messages { height: 320px; overflow-y: auto; padding: 0.75rem 1rem; background: #f8fafc; font-size: 0.875rem; }
    .lc-admin-chat .lc-admin-msg { padding: 0.4rem 0; border-bottom: 1px solid #e2e8f0; }
    .lc-admin-chat .lc-admin-msg.pinned { background: #fef3c7; }
    .lc-admin-chat .lc-admin-msg .user { font-weight: 600; color: #1e293b; }
    .lc-admin-chat .lc-admin-msg .time { font-size: 0.75rem; color: #94a3b8; margin-left: 0.5rem; }
    .lc-admin-chat .lc-admin-chat-input { padding: 0.75rem 1rem; border-top: 1px solid #e2e8f0; display: flex; gap: 0.5rem; }
    .lc-admin-chat .lc-admin-chat-input input[type="text"] { flex: 1; border-radius: 8px; border: 1px solid #cbd5e1; padding: 0.5rem 0.75rem; }
    .lc-admin-chat .lc-admin-chat-input button { border-radius: 8px; padding: 0.5rem 1rem; font-weight: 600; background: #22c55e; border: none; color: #fff; }
    .lc-admin-chat .lc-admin-chat-empty { color: #94a3b8; text-align: center; padding: 2rem 0.5rem; }
    .lc-msg-row.host-msg td { background: #f0fdf4; }
</style>

<div class="admin-page-header lc-header">
    <div class="container-fluid px-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background:transparent;font-size:0.8rem;">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-white-50">Dashboard</a></li>
                <li class="breadcrumb-item active text-white">Live Chat</li>
            </ol>
        </nav>
        <h1><i class="bi bi-chat-dots me-2"></i>Live Chat Admin</h1>
    </div>
</div>

<div class="lc-sticky-bar">
    <div class="container-fluid px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('live-chat.show') }}" target="_blank" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-up-right me-1"></i>Preview chat page</a>
            <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#lcClearChatModal"><i class="bi bi-trash me-1"></i>Clear chat</button>
            <button type="submit" form="lc-settings-form" class="btn btn-sm btn-success d-none d-md-inline-block" id="lc-save-settings-btn"><i class="bi bi-check2 me-1"></i>Save settings</button>
        </div>
        <span class="lc-live-badge-status {{ $config->is_live ? 'live' : 'offline' }}" id="lc-global-status">{{ $config->is_live ? '● LIVE' : '● OFFLINE' }}</span>
    </div>
</div>

<section class="section">
    <div class="container-fluid px-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <ul class="nav lc-admin-nav border-bottom mb-3" id="lc-admin-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-general-btn" data-bs-toggle="tab" data-bs-target="#tab-general" type="button" role="tab">General</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-frontend-btn" data-bs-toggle="tab" data-bs-target="#tab-frontend" type="button" role="tab">Frontend</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-chat-btn" data-bs-toggle="tab" data-bs-target="#tab-chat" type="button" role="tab">Chat</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-embed-btn" data-bs-toggle="tab" data-bs-target="#tab-embed" type="button" role="tab">Embed</button>
            </li>
        </ul>

        <form action="{{ route('live-chat.admin.config') }}" method="POST" id="lc-settings-form">
            @csrf
            <div class="tab-content" id="lc-tab-content">
                <div class="tab-pane fade show active" id="tab-general" role="tabpanel">
                    <div class="lc-card">
                        <div class="lc-card-header">General settings</div>
                        <div class="p-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title', $config->title) }}" required maxlength="100" placeholder="e.g. SportsData Interactive">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Host name</label>
                                    <input type="text" name="host_name" class="form-control" value="{{ old('host_name', $config->host_name) }}" required maxlength="100" placeholder="Shown in chat header" title="Host name appears in the chat header on the frontend.">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">League</label>
                                    <select name="league_id" class="form-select">
                                        <option value="">— None —</option>
                                        @foreach($leagues as $league)
                                            <option value="{{ $league->id }}" {{ old('league_id', $config->league_id) == $league->id ? 'selected' : '' }}>{{ $league->league_name ?? $league->league_abbreviation }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label d-block">Chat status</label>
                                    <div class="lc-live-switch-wrap">
                                        <input type="hidden" name="is_live" value="0">
                                        <input type="checkbox" name="is_live" value="1" class="form-check-input" id="lc-is-live" {{ $config->is_live ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="lc-is-live">Accept messages (live)</label>
                                        <span class="lc-live-badge-status {{ $config->is_live ? 'live' : 'offline' }}" id="lc-status-badge">{{ $config->is_live ? 'LIVE' : 'OFFLINE' }}</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Save settings</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-frontend" role="tabpanel">
                    <div class="lc-card">
                        <div class="lc-card-header">Frontend appearance</div>
                        <div class="p-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Left side title</label>
                                    <input type="text" name="left_title" class="form-control" value="{{ old('left_title', $config->left_title) }}" placeholder="e.g. Today's 🎱 Magic" maxlength="200">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Left side description</label>
                                    <textarea name="left_description" class="form-control" id="lc-left-description" rows="5" placeholder="Sports commentary or description shown on the left of the live chat page." maxlength="10000">{{ old('left_description', $config->left_description) }}</textarea>
                                    <div class="lc-char-count mt-1" id="lc-char-count"><span id="lc-char-num">{{ strlen($config->left_description ?? '') }}</span> / 10000</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">YouTube embed</label>
                                    <input type="text" name="youtube_embed" class="form-control" id="lc-youtube-input" value="{{ old('youtube_embed', $config->youtube_embed) }}" placeholder="https://www.youtube.com/watch?v=VIDEO_ID or VIDEO_ID" maxlength="500">
                                    <small class="text-muted d-block mt-1">Paste a YouTube watch URL or video ID. Optional: use <code>watch?v=</code> or <code>youtu.be/</code> format.</small>
                                    <div class="lc-youtube-preview mt-2" id="lc-youtube-preview" style="display: none;">
                                        <iframe id="lc-youtube-preview-iframe" title="YouTube preview"></iframe>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="lc-test-embed-btn">Test embed</button>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Save settings</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="tab-content d-none" id="lc-tab-content-2">
            <div class="tab-pane fade" id="tab-chat" role="tabpanel">
                <div class="row">
                    <div class="col-lg-5 col-xl-4 mb-4">
                        <div class="lc-card mb-0">
                            <div class="lc-card-header d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-chat-square-text me-2"></i>Live chat</span>
                                <span class="badge bg-success" id="lc-admin-live-badge">Live</span>
                            </div>
                            <div class="lc-admin-chat">
                                <div class="lc-admin-chat-header">{{ $config->title }} — {{ $config->host_name }}</div>
                                <div class="lc-admin-chat-messages" id="lc-admin-messages">
                                    <div class="lc-admin-chat-empty" id="lc-admin-empty">Loading…</div>
                                </div>
                                @if($config->is_live)
                                    <div class="lc-admin-chat-input">
                                        <input type="text" id="lc-admin-msg-input" placeholder="Type a message…" maxlength="500" autocomplete="off">
                                        <button type="button" id="lc-admin-msg-send"><i class="bi bi-send me-1"></i>Send</button>
                                    </div>
                                @else
                                    <div class="p-2 text-center small text-muted border-top">Enable "Chat is live" in General to send messages.</div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 col-xl-8">
                        <div class="lc-card">
                            <div class="lc-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span>Messages</span>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <input type="text" class="form-control form-control-sm" id="lc-msg-search" placeholder="Search messages…" style="max-width: 200px;">
                                    <span class="badge bg-secondary">{{ $messages->total() }} total</span>
                                    <form action="{{ route('live-chat.admin.bulk-delete') }}" method="POST" id="lc-bulk-delete-form" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger" id="lc-bulk-delete-btn" disabled><i class="bi bi-trash me-1"></i>Delete selected</button>
                                    </form>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table lc-table mb-0" id="lc-messages-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th><input type="checkbox" class="form-check-input" id="lc-select-all" title="Select all"></th>
                                            <th>Time</th>
                                            <th>User</th>
                                            <th>Message</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($messages as $m)
                                            <tr class="lc-msg-row {{ $m->is_approved ? '' : 'table-secondary' }} {{ (trim(strtolower($m->user_name ?? '')) === trim(strtolower($config->host_name ?? '')) ? 'host-msg' : '') }}" data-msg-id="{{ $m->id }}" data-msg-text="{{ Str::limit($m->message, 200) }}" data-msg-user="{{ $m->user_name ?? $m->user_identifier ?? '' }}">
                                                <td><input type="checkbox" class="form-check-input lc-msg-cb" value="{{ $m->id }}"></td>
                                                <td class="text-nowrap small">{{ $m->created_at->format('m/d/y H:i') }}</td>
                                                <td class="small">{{ $m->user_name ?? $m->user_identifier ?? '—' }}</td>
                                                <td class="msg-text small">{{ Str::limit($m->message, 80) }}</td>
                                                <td>
                                                    @if($m->is_pinned)<span class="badge bg-warning text-dark lc-badge-pinned">Pinned</span>@endif
                                                    @if(!$m->is_approved)<span class="badge lc-badge-hidden">Hidden</span>@endif
                                                </td>
                                                <td class="text-nowrap">
                                                    <form action="{{ route('live-chat.admin.pin', $m) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ $m->is_pinned ? 'Unpin' : 'Pin' }}"><i class="bi bi-{{ $m->is_pinned ? 'pin-angle-fill' : 'pin-angle' }}"></i></button>
                                                    </form>
                                                    <form action="{{ route('live-chat.admin.toggle-approved', $m) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-{{ $m->is_approved ? 'warning' : 'success' }}" title="{{ $m->is_approved ? 'Hide' : 'Approve' }}"><i class="bi bi-{{ $m->is_approved ? 'eye-slash' : 'eye' }}"></i></button>
                                                    </form>
                                                    <form action="{{ route('live-chat.admin.delete', $m) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="6" class="text-center text-muted py-4">No messages yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if($messages->hasPages())
                                <div class="p-3 border-top">{{ $messages->links() }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="tab-embed" role="tabpanel">
                <div class="lc-card">
                    <div class="lc-card-header"><i class="bi bi-code-slash me-2"></i>Embed on other sites</div>
                    <div class="p-4">
                        <p class="text-muted small mb-3">Use this iframe to embed the live chat on any website. Adjust size and theme, then copy the code.</p>
                        <div class="row g-3 align-items-end mb-3">
                            <div class="col-sm-3 col-md-2">
                                <label class="form-label small mb-1" for="lc-embed-width">Width</label>
                                <input type="number" id="lc-embed-width" class="form-control form-control-sm" value="420" min="260" max="1200">
                            </div>
                            <div class="col-sm-3 col-md-2">
                                <label class="form-label small mb-1" for="lc-embed-height">Height</label>
                                <input type="number" id="lc-embed-height" class="form-control form-control-sm" value="500" min="260" max="1200">
                            </div>
                            <div class="col-sm-4 col-md-3">
                                <label class="form-label small mb-1" for="lc-embed-theme">Theme</label>
                                <select id="lc-embed-theme" class="form-select form-select-sm">
                                    <option value="light" selected>Light</option>
                                    <option value="dark">Dark</option>
                                </select>
                            </div>
                            <div class="col-sm-2 col-md-3 text-sm-end">
                                <button type="button" class="btn btn-sm btn-outline-primary mt-3 mt-sm-0" id="lc-embed-copy"><i class="bi bi-clipboard me-1"></i>Copy code</button>
                            </div>
                        </div>
                        <textarea id="lc-embed-code" class="form-control bg-dark text-light small" rows="4" readonly style="font-family: monospace;"></textarea>
                        <small class="text-muted d-block mt-2">Tip: For dark theme embeds, you can optionally pass <code>?theme=dark</code> in the iframe URL.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="lcClearChatModal" tabindex="-1" aria-labelledby="lcClearChatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="lcClearChatModalLabel">Clear chat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Clear all chat messages? This cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('live-chat.admin.clear') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">Clear all messages</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    var hostName = '{{ $config->host_name ?? '' }}'.toLowerCase();
    var tabContent1 = document.getElementById('lc-tab-content');
    var tabContent2 = document.getElementById('lc-tab-content-2');
    var saveBtn = document.getElementById('lc-save-settings-btn');

    document.querySelectorAll('#lc-admin-tabs [data-bs-target]').forEach(function(btn) {
        btn.addEventListener('shown.bs.tab', function(e) {
            var target = e.target.getAttribute('data-bs-target');
            if (target === '#tab-chat' || target === '#tab-embed') {
                if (tabContent1) tabContent1.classList.add('d-none');
                if (tabContent2) tabContent2.classList.remove('d-none');
                if (saveBtn) saveBtn.classList.add('d-none');
            } else {
                if (tabContent1) tabContent1.classList.remove('d-none');
                if (tabContent2) tabContent2.classList.add('d-none');
                if (saveBtn) saveBtn.classList.remove('d-none');
            }
        });
    });

    var params = new URLSearchParams(window.location.search);
    var tabParam = params.get('tab');
    if (tabParam === 'chat' || tabParam === 'embed') {
        var tabBtn = document.querySelector('#lc-admin-tabs [data-bs-target="#tab-' + tabParam + '"]');
        if (tabBtn) tabBtn.click();
    }

    var descEl = document.getElementById('lc-left-description');
    var charNum = document.getElementById('lc-char-num');
    if (descEl && charNum) {
        function updateCount() { charNum.textContent = (descEl.value || '').length; document.getElementById('lc-char-count').classList.toggle('warn', (descEl.value || '').length > 500); }
        descEl.addEventListener('input', updateCount);
        updateCount();
    }

    var ytInput = document.getElementById('lc-youtube-input');
    var ytPreview = document.getElementById('lc-youtube-preview');
    var ytIframe = document.getElementById('lc-youtube-preview-iframe');
    function getEmbedUrl(v) {
        if (!v || typeof v !== 'string') return null;
        v = v.trim();
        var m = v.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
        if (m) return 'https://www.youtube.com/embed/' + m[1] + '?modestbranding=1';
        if (/^[a-zA-Z0-9_-]{11}$/.test(v)) return 'https://www.youtube.com/embed/' + v + '?modestbranding=1';
        return null;
    }
    function showPreview() {
        var url = getEmbedUrl(ytInput ? ytInput.value : '');
        if (url && ytPreview && ytIframe) { ytIframe.src = url; ytPreview.style.display = 'block'; } else if (ytPreview) { ytPreview.style.display = 'none'; ytIframe.src = ''; }
    }
    if (document.getElementById('lc-test-embed-btn')) document.getElementById('lc-test-embed-btn').addEventListener('click', showPreview);
    if (ytInput) { ytInput.addEventListener('blur', showPreview); if (ytInput.value) showPreview(); }

    var isLiveInput = document.getElementById('lc-is-live');
    var statusBadge = document.getElementById('lc-status-badge');
    var globalStatus = document.getElementById('lc-global-status');
    if (isLiveInput && statusBadge) {
        function updateStatus() {
            var on = isLiveInput.checked;
            statusBadge.textContent = on ? 'LIVE' : 'OFFLINE';
            statusBadge.className = 'lc-live-badge-status ' + (on ? 'live' : 'offline');
            if (globalStatus) { globalStatus.textContent = on ? '● LIVE' : '● OFFLINE'; globalStatus.className = 'lc-live-badge-status ' + (on ? 'live' : 'offline'); }
        }
        isLiveInput.addEventListener('change', updateStatus);
    }

    var selectAll = document.getElementById('lc-select-all');
    var checkboxes = document.querySelectorAll('.lc-msg-cb');
    var bulkForm = document.getElementById('lc-bulk-delete-form');
    var bulkBtn = document.getElementById('lc-bulk-delete-btn');
    function updateBulk() {
        var ids = [];
        document.querySelectorAll('.lc-msg-cb:checked').forEach(function(cb) { if (cb.value) ids.push(cb.value); });
        if (bulkBtn) bulkBtn.disabled = ids.length === 0;
        if (selectAll) selectAll.checked = checkboxes.length > 0 && ids.length === checkboxes.length;
    }
    if (selectAll) selectAll.addEventListener('change', function() { checkboxes.forEach(function(cb) { cb.checked = selectAll.checked; }); updateBulk(); });
    checkboxes.forEach(function(cb) { cb.addEventListener('change', updateBulk); });
    if (bulkForm) bulkForm.addEventListener('submit', function(e) {
        var ids = [];
        document.querySelectorAll('.lc-msg-cb:checked').forEach(function(cb) { if (cb.value) ids.push(cb.value); });
        if (ids.length === 0) { e.preventDefault(); return false; }
        if (!confirm('Delete ' + ids.length + ' selected message(s)?')) { e.preventDefault(); return false; }
        ids.forEach(function(id) {
            var inp = document.createElement('input');
            inp.type = 'hidden'; inp.name = 'ids[]'; inp.value = id;
            bulkForm.appendChild(inp);
        });
    });

    var searchInput = document.getElementById('lc-msg-search');
    var table = document.getElementById('lc-messages-table');
    if (searchInput && table) {
        searchInput.addEventListener('input', function() {
            var q = (searchInput.value || '').toLowerCase().trim();
            table.querySelectorAll('.lc-msg-row').forEach(function(row) {
                var text = (row.getAttribute('data-msg-text') || '') + (row.getAttribute('data-msg-user') || '');
                row.style.display = !q || text.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
            });
        });
    }

    var messagesEl = document.getElementById('lc-admin-messages');
    var emptyEl = document.getElementById('lc-admin-empty');
    var inputEl = document.getElementById('lc-admin-msg-input');
    var sendBtn = document.getElementById('lc-admin-msg-send');
    if (!messagesEl) return;
    var lastId = 0;
    var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var storeUrl = '{{ route("live-chat.store") }}';
    var messagesUrl = '{{ route("live-chat.messages") }}';
    var adminName = '{{ auth()->user()->name ?? "Admin" }}';

    function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
    function render(list, append) {
        function alreadyRendered(id) { return messagesEl.querySelector('.lc-admin-msg[data-id="' + id + '"]') !== null; }
        function dedupeById(arr) { var byId = {}; arr.forEach(function(m) { byId[m.id] = m; }); return Object.keys(byId).map(function(k) { return byId[k]; }); }
        if (!append && (!list || list.length === 0)) {
            emptyEl.textContent = 'No messages yet.';
            emptyEl.classList.remove('d-none');
            messagesEl.querySelectorAll('.lc-admin-msg').forEach(function(n) { n.remove(); });
            return;
        }
        if (!append) {
            messagesEl.querySelectorAll('.lc-admin-msg').forEach(function(n) { n.remove(); });
            emptyEl.classList.add('d-none');
            list = dedupeById(list);
            var pinned = list.filter(function(m) { return m.is_pinned; });
            var normal = list.filter(function(m) { return !m.is_pinned; });
            pinned.concat(normal).forEach(function(m) {
                var div = document.createElement('div');
                div.className = 'lc-admin-msg' + (m.is_pinned ? ' pinned' : '');
                div.setAttribute('data-id', m.id);
                div.innerHTML = '<span class="user">' + esc(m.user_name || 'User') + '</span><span class="time">' + esc(m.created_at) + '</span><br><span class="text">' + esc(m.message) + '</span>';
                messagesEl.appendChild(div);
            });
        } else if (list && list.length > 0) {
            var toAppend = list.filter(function(m) { return !alreadyRendered(m.id); });
            if (toAppend.length === 0) return;
            emptyEl.classList.add('d-none');
            toAppend.forEach(function(m) {
                var div = document.createElement('div');
                div.className = 'lc-admin-msg' + (m.is_pinned ? ' pinned' : '');
                div.setAttribute('data-id', m.id);
                div.innerHTML = '<span class="user">' + esc(m.user_name || 'User') + '</span><span class="time">' + esc(m.created_at) + '</span><br><span class="text">' + esc(m.message) + '</span>';
                messagesEl.appendChild(div);
            });
        }
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }
    var fetchInProgress = false;
    function fetchMessages() {
        if (fetchInProgress) return;
        fetchInProgress = true;
        fetch(messagesUrl + '?after_id=' + lastId).then(function(r) { return r.json(); }).then(function(data) {
            var list = data.messages || [];
            if (list.length > 0) {
                var maxId = Math.max.apply(null, list.map(function(m) { return m.id; }));
                if (maxId > lastId) lastId = maxId;
                render(list, lastId > 0);
            } else if (lastId === 0) render([], false);
        }).catch(function() { if (lastId === 0 && emptyEl) emptyEl.textContent = 'Could not load messages.'; }).finally(function() { fetchInProgress = false; });
    }
    if (sendBtn && inputEl) {
        function doSend() {
            var msg = (inputEl.value || '').trim();
            if (!msg || sendBtn.disabled) return;
            sendBtn.disabled = true;
            var fd = new FormData();
            fd.append('_token', csrf);
            fd.append('user_name', adminName);
            fd.append('message', msg);
            fetch(storeUrl, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })
                .then(function(r) { return r.json(); })
                .then(function(data) { if (data.ok) { inputEl.value = ''; fetchMessages(); } })
                .finally(function() { sendBtn.disabled = false; });
        }
        sendBtn.addEventListener('click', doSend);
        inputEl.addEventListener('keydown', function(e) { if (e.key === 'Enter') { e.preventDefault(); doSend(); } });
    }
    fetchMessages();
    setInterval(fetchMessages, 4000);

    // Embed tab: dynamic code + copy button
    var embedWidthInput = document.getElementById('lc-embed-width');
    var embedHeightInput = document.getElementById('lc-embed-height');
    var embedThemeSelect = document.getElementById('lc-embed-theme');
    var embedCodeEl = document.getElementById('lc-embed-code');
    var embedCopyBtn = document.getElementById('lc-embed-copy');
    var embedBaseUrl = '{{ url('/live-chat') }}';

    function updateEmbedCode() {
        if (!embedCodeEl) return;
        var w = embedWidthInput && embedWidthInput.value ? parseInt(embedWidthInput.value, 10) : 420;
        var h = embedHeightInput && embedHeightInput.value ? parseInt(embedHeightInput.value, 10) : 500;
        if (!w || w < 260) w = 260;
        if (w > 1600) w = 1600;
        if (!h || h < 260) h = 260;
        if (h > 1600) h = 1600;
        if (embedWidthInput) embedWidthInput.value = w;
        if (embedHeightInput) embedHeightInput.value = h;
        var theme = embedThemeSelect ? embedThemeSelect.value : 'light';
        var url = embedBaseUrl + (theme === 'dark' ? '?theme=dark' : '');
        var borderColor = theme === 'dark' ? '#0f172a' : '#22c55e';
        var code = '<iframe src=\"' + url + '\" title=\"Live Chat\" width=\"' + w + '\" height=\"' + h + '\" style=\"border: 2px solid ' + borderColor + '; border-radius: 12px; max-width: 100%;\"></iframe>';
        embedCodeEl.value = code;
    }

    if (embedWidthInput) embedWidthInput.addEventListener('change', updateEmbedCode);
    if (embedHeightInput) embedHeightInput.addEventListener('change', updateEmbedCode);
    if (embedThemeSelect) embedThemeSelect.addEventListener('change', updateEmbedCode);
    if (embedCodeEl) updateEmbedCode();

    if (embedCopyBtn && embedCodeEl) {
        embedCopyBtn.addEventListener('click', function() {
            var code = embedCodeEl.value || '';
            if (!code) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).then(function() {
                    embedCopyBtn.textContent = 'Copied!';
                    setTimeout(function() { embedCopyBtn.innerHTML = '<i class=\"bi bi-clipboard me-1\"></i>Copy code'; }, 1200);
                }).catch(function() {
                    try {
                        embedCodeEl.select();
                        document.execCommand('copy');
                        embedCopyBtn.textContent = 'Copied!';
                        setTimeout(function() { embedCopyBtn.innerHTML = '<i class=\"bi bi-clipboard me-1\"></i>Copy code'; }, 1200);
                    } catch (e) {}
                });
            } else {
                try {
                    embedCodeEl.select();
                    document.execCommand('copy');
                    embedCopyBtn.textContent = 'Copied!';
                    setTimeout(function() { embedCopyBtn.innerHTML = '<i class=\"bi bi-clipboard me-1\"></i>Copy code'; }, 1200);
                } catch (e) {}
            }
        });
    }
})();
</script>
@endpush
@endsection
