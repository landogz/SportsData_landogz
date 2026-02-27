@extends('layouts.default')

@section('content')
<section class="breadcrumb-bettix live-chat-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="lc-box card overflow-hidden lc-box-accent">
                    <div class="card-body p-0">
                        <div class="row no-gutters">
                            <div class="col-lg-6 lc-left-col">
                                <div class="lc-left-inner p-4 p-lg-5">
                                    @if($config->left_title || $config->left_description)
                                        <h1 class="lc-title">{{ $config->left_title ?: "Today's 🎱 Magic" }}</h1>
                                        @if($config->left_description)
                                            <div class="lc-desc">{{ $config->left_description }}</div>
                                        @endif
                                    @else
                                        <h1 class="lc-title">Today's 🎱 Magic</h1>
                                        <div class="lc-desc">So onto the Juicy stuff... that 46-15 thingy we saw y'day ... We have a qualifier — Chicken Dinner — lets cook up a Winner -Its 51-19 now...

Golden State fits the Bag 💰 tonight .....as the Knicks took the loss last night (Imposters at Sac) and stumble Into San Francisco today...

((Dallas & Utah size up - yet both playing No rest has me passing this futile fest))

Warriors come Into this like -41-60 since 2022 off a Fav role- base</div>
                                    @endif
                                    @if($config->youtube_embed_url)
                                        <div class="lc-youtube-wrap mt-4 lc-youtube-sep">
                                            <div class="embed-responsive embed-responsive-16by9">
                                                <iframe class="embed-responsive-item" src="{{ $config->youtube_embed_url }}?autoplay=1&mute=0&rel=0&modestbranding=1&iv_load_policy=3&controls=1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="YouTube live"></iframe>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-6 lc-right-col">
                                <div class="lc-chat-box border border-success rounded-right">
                                    <div class="lc-chat-header bg-success text-white px-4 py-3">
                                        <div class="d-flex align-items-center flex-wrap">
                                            @if($config->league)
                                                @if($config->league->logo_one)
                                                    <img src="{{ asset($config->league->logo_one) }}" alt="{{ $config->league->league_name ?? $config->league->league_abbreviation }}" class="lc-league-logo mr-2" height="32">
                                                @endif
                                                <div class="flex-grow-1">
                                                    <h2 class="lc-chat-title mb-0">{{ $config->title }}</h2>
                                                    <small class="lc-chat-host opacity-90">Host : {{ $config->host_name }}@if($config->league) · {{ $config->league->league_name ?? $config->league->league_abbreviation }}@endif</small>
                                                </div>
                                            @else
                                                <div>
                                                    <h2 class="lc-chat-title mb-1">{{ $config->title }}</h2>
                                                    <small class="lc-chat-host opacity-90">Host : {{ $config->host_name }}</small>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="lc-chat-meta d-flex justify-content-between align-items-center px-4 py-2 bg-light border-bottom">
                                        <span class="lc-date-time text-muted small" id="lc-date-time">{{ now()->format('m/d/y') }} | {{ now()->format('H:i') }}</span>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="live-label d-flex align-items-center flex-wrap">
                                                <span class="lc-live-badge"><span class="lc-live-dot"></span> Live</span>
                                                <span class="lc-online-badge ml-2">Live Chat</span>
                                            </span>
                                            <span class="lc-watching-badge ml-3"><span class="me-1">👁</span><span id="lc-watching">24</span> watching</span>
                                        </div>
                                    </div>
                                    <div class="lc-chat-hint px-4 py-2 border-bottom text-center">
                                        <span class="lc-hint-text fst-italic text-muted">Ask a question or drop a comment to get the chat going.</span>
                                    </div>
                                    <div class="lc-chat-messages" id="lc-messages" data-host-name="{{ $config->host_name }}">
                                        <div class="lc-chat-empty text-center text-muted py-4" id="lc-empty">Loading…</div>
                                    </div>
                                    <button type="button" class="lc-scroll-bottom-btn btn btn-sm btn-outline-secondary d-none" id="lc-scroll-bottom">↓ New messages</button>
                                    @if($config->is_live)
                                        <div class="lc-chat-input-wrap px-4 py-3 border-top">
                                            <form id="lc-form" action="{{ route('live-chat.store') }}" method="POST" class="lc-chat-form">
                                                @csrf
                                                @auth
                                                    <input type="hidden" name="user_name" id="lc-user-name" value="{{ auth()->user()->name ?? auth()->user()->email ?? 'User' }}">
                                                @else
                                                    <input type="text" name="user_name" id="lc-user-name" placeholder="Your name" maxlength="100" class="lc-chat-input d-none d-md-inline-block lc-chat-name-input">
                                                @endauth
                                                <div class="lc-message-wrap flex-grow-1 d-flex flex-column position-relative">
                                                    <div class="lc-input-row d-flex align-items-center flex-grow-1">
                                                        <input type="text" name="message" id="lc-message" placeholder="Type a message…" maxlength="500" autocomplete="off" class="lc-chat-input lc-chat-message-input" aria-describedby="lc-message-hint lc-message-count">
                                                        <button type="button" class="lc-emoji-btn btn btn-link p-0 border-0 rounded-circle" id="lc-emoji-btn" aria-label="Insert emoji" title="Insert emoji">😀</button>
                                                        <button type="submit" class="lc-send-icon-btn" id="lc-send" aria-label="Send message">
                                                            <i class="fas fa-paper-plane"></i>
                                                        </button>
                                                    </div>
                                                    <div id="lc-emoji-picker" class="lc-emoji-picker shadow rounded border bg-white p-2 d-none" role="listbox" aria-label="Emoji picker">
                                                        <div class="lc-emoji-grid"></div>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center mt-1">
                                                        <span id="lc-message-hint" class="lc-chat-hint text-danger small d-none" role="alert"></span>
                                                        <small id="lc-message-count" class="text-muted small">0/500</small>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    @else
                                        <div class="px-4 py-3 text-center text-muted small border-top">Chat is currently closed.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Page & card */
.live-chat-page { padding: 2rem 0 3rem; background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); min-height: 60vh; position: relative; }
.live-chat-page::before { content: ''; position: absolute; inset: 0; background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E"); pointer-events: none; }
.lc-box { border-radius: 14px; box-shadow: 0 25px 60px rgba(0,0,0,0.4), 0 10px 30px rgba(0,0,0,0.2), 0 0 0 1px rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08); position: relative; z-index: 1; }
.lc-box-accent { border-left: 4px solid #ea580c; }
.lc-box .row.no-gutters { align-items: stretch; display: flex; }
.lc-box .row.no-gutters > [class*="col-"] { display: flex; }
.lc-left-col { background: #f8fafc; position: relative; flex-direction: column; border-right: 2px solid #cbd5e1; }
.lc-left-inner { flex: 1; display: flex; flex-direction: column; }
.lc-right-col { background: #f1f5f9; padding: 1.5rem; flex-direction: column; }
.lc-chat-box { display: flex; flex-direction: column; min-height: 0; flex: 1; }

/* Left — title & content */
.lc-title { font-size: 1.85rem; font-weight: 800; color: #0f172a; margin-bottom: 0.75rem; letter-spacing: -0.02em; }
.lc-title::after { content: ''; display: block; width: 60px; height: 4px; background: linear-gradient(90deg, #ea580c, #f97316); margin-top: 0.5rem; border-radius: 2px; }
.lc-desc { font-size: 1rem; line-height: 2.05; color: #475569; white-space: pre-wrap; margin-bottom: 0; border-left: 3px solid #e5e7eb; padding-left: 0.75rem; }
.lc-youtube-sep { border-top: 1px solid #cbd5e1; padding-top: 1.25rem; margin-top: 1.25rem; }
.lc-youtube-wrap { border-radius: 10px; overflow: hidden; background: #0f172a; box-shadow: 0 4px 20px rgba(0,0,0,0.2); }
.lc-youtube-wrap .embed-responsive-16by9 { padding-bottom: 56.25%; position: relative; height: 0; overflow: hidden; }
.lc-youtube-wrap .embed-responsive-item { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }

/* Chat box */
.lc-chat-box { background: #fff; border-radius: 0 12px 12px 0; box-shadow: 0 4px 24px rgba(0,0,0,0.08); position: relative; }
.lc-league-logo { object-fit: contain; max-width: 48px; }
.lc-chat-title { font-size: 1.25rem; font-weight: 800; letter-spacing: -0.02em; }
.lc-chat-host { font-size: 0.9rem; }
.lc-chat-meta { font-size: 0.875rem; }
.lc-date-time { font-size: 0.8rem; color: #64748b !important; }
.lc-live-badge { background: #16a34a; color: #fff; padding: 0.25rem 0.5rem 0.25rem 0.6rem; border-radius: 6px; font-weight: 700; font-size: 0.75rem; display: inline-flex; align-items: center; }
.lc-live-dot { width: 6px; height: 6px; background: #86efac; border-radius: 50%; margin-right: 0.35rem; animation: lc-pulse 1.5s ease-in-out infinite; }
@keyframes lc-pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.6; transform: scale(1.1); } }
.lc-online-badge { color: #15803d; font-weight: 600; font-size: 0.8rem; }
.lc-watching-badge { font-size: 0.75rem; color: #64748b; }
.lc-chat-hint { font-size: 0.875rem; }
.lc-hint-username { color: #0f172a; font-weight: 800; }
.lc-hint-username-host { color: #ea580c !important; }
.lc-hint-text { color: #64748b; font-weight: 400; }

/* Messages */
.lc-chat-messages { flex: 1; min-height: 0; max-height: 538px; overflow: auto; padding: 0.75rem 1rem 2.5rem; background: #0f172a; background-image: radial-gradient(circle at top left, rgba(56,189,248,0.15), transparent 55%), radial-gradient(circle at bottom right, rgba(34,197,94,0.14), transparent 55%); -webkit-overflow-scrolling: touch; }
.lc-chat-msg { display: flex; align-items: flex-end; gap: 0.5rem; margin: 0.2rem 0; font-size: 0.9rem; }
.lc-chat-msg.lc-msg-new-user { margin-top: 0.6rem; }
.lc-chat-msg.lc-msg-continued { margin-top: 0.14rem; }
.lc-chat-empty { background: transparent !important; flex: none; width: 100%; border-bottom: none !important; color: #cbd5e1; }
.lc-chat-msg.pinned .lc-chat-msg-body { border: 1px solid #38bdf8; box-shadow: 0 0 0 1px rgba(56,189,248,0.3); }
.lc-chat-avatar { flex-shrink: 0; width: 32px; height: 32px; border-radius: 50%; background: #64748b; color: #fff; font-size: 0.8rem; font-weight: 800; display: flex; align-items: center; justify-content: center; text-transform: uppercase; box-shadow: 0 0 0 2px rgba(15,23,42,0.8); }
.lc-chat-avatar.lc-avatar-0 { background: #0ea5e9; }
.lc-chat-avatar.lc-avatar-1 { background: #6366f1; }
.lc-chat-avatar.lc-avatar-2 { background: #f97316; }
.lc-chat-avatar.lc-avatar-3 { background: #10b981; }
.lc-chat-avatar.lc-avatar-4 { background: #ec4899; }
.lc-chat-avatar.lc-avatar-5 { background: #facc15; }
.lc-chat-avatar.lc-avatar-6 { background: #22c55e; }
.lc-chat-msg-body { min-width: 0; max-width: 100%; padding: 0.45rem 0.75rem; border-radius: 999px; background: rgba(15,23,42,0.92); color: #e2e8f0; box-shadow: 0 4px 10px rgba(15,23,42,0.35); }
.lc-msg-header { display: flex; align-items: baseline; gap: 0.3rem; margin-bottom: 0.1rem; }
.lc-chat-msg .user { font-weight: 700; color: #e5e7eb; margin-right: 0.1rem; font-size: 0.84rem; }
.lc-host-badge { font-size: 0.7rem; font-weight: 800; padding: 0.05rem 0.4rem; border-radius: 999px; background: linear-gradient(135deg, #facc15, #f97316); color: #0f172a; text-transform: uppercase; letter-spacing: 0.08em; }
.lc-chat-msg.lc-msg-host .lc-chat-msg-body { background: linear-gradient(135deg, #166534, #16a34a); color: #ecfdf5; }
.lc-chat-msg.lc-msg-host .user { color: #bbf7d0 !important; font-weight: 800; }
.lc-chat-msg.lc-msg-host .user::after { content: '   ⭐ HOST'; font-size: 0.7rem; font-weight: 700; margin-left: 0.25rem; color: #facc15; text-transform: uppercase; letter-spacing: 0.06em; }
.lc-chat-msg.lc-msg-self { justify-content: flex-end; }
.lc-chat-msg.lc-msg-self .lc-chat-avatar { order: 2; margin-left: 0.4rem; margin-right: 0; box-shadow: 0 0 0 2px rgba(37,99,235,0.8); }
.lc-chat-msg.lc-msg-self .lc-chat-msg-body { background: linear-gradient(135deg, #2563eb, #3b82f6); color: #eff6ff; text-align: right; margin-left: auto; }
.lc-chat-msg.lc-msg-self .time { margin-left: 0; margin-right: 0.2rem; }
.lc-chat-msg .time { font-size: 11px; color: #e5e7eb; margin-left: 0.2rem; font-weight: 400; white-space: nowrap; opacity: 0.9; }
.lc-chat-msg .text { color: inherit; word-break: break-word; display: block; margin-top: 0.15rem; }

/* Input & Send */
.lc-chat-input-wrap { background: #020617; border-top: 1px solid #0f172a; }
.lc-chat-form { display: flex; flex-wrap: nowrap; align-items: center; width: 100%; gap: 0.75rem; }
.lc-chat-input { border-radius: 999px; border: 1px solid #020617; padding: 0.5rem 1rem; font-size: 0.9rem; transition: box-shadow 0.2s, border-color 0.2s; background: #0f172a; color: #e5e7eb; }
.lc-chat-input:focus,
#lc-message.lc-chat-message-input:focus { outline: none !important; border-color: transparent !important; box-shadow: none !important; }
.lc-input-row { gap: 0.35rem; min-width: 0; flex: 1; background: #020617; border-radius: 999px; padding: 0.2rem 0.5rem 0.2rem 0.9rem; border: 1px solid #111827; box-shadow: 0 4px 12px rgba(15,23,42,0.55); transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s; height: 44px; align-items: center; }
.lc-input-row:focus-within { border-color: #22c55e; box-shadow: 0 0 0 1px rgba(34,197,94,0.5); background: rgba(15,23,42,0.98); }
.lc-emoji-btn { width: 30px; height: 30px; font-size: 1.1rem; line-height: 1; color: #9ca3af; background: transparent; transition: color 0.2s, transform 0.15s; flex-shrink: 0; border-radius: 999px; }
.lc-emoji-btn:hover { color: #22c55e; transform: scale(1.08); }
.lc-emoji-btn:focus { outline: none; color: #22c55e; }
.lc-chat-message-input { flex: 1; min-width: 0; border: none; padding-left: 0; padding-right: 0.35rem; background: transparent; height: 100%; }
.lc-chat-message-input::placeholder { color: #e5e7eb; }
.lc-chat-name-input { max-width: 160px; font-size: 0.875rem; }
.lc-chat-name-input::placeholder { font-size: 0.8rem; }
.lc-emoji-picker { position: absolute; bottom: 100%; left: 0; margin-bottom: 0.35rem; max-height: 200px; overflow-y: auto; z-index: 100; }
.lc-emoji-grid { display: grid; grid-template-columns: repeat(8, 1fr); gap: 2px; }
.lc-emoji-grid button { width: 32px; height: 32px; padding: 0; border: none; border-radius: 6px; font-size: 1.25rem; background: transparent; cursor: pointer; transition: background 0.15s; }
.lc-emoji-grid button:hover { background: #f1f5f9; }
.lc-send-icon-btn { width: 34px; height: 34px; border-radius: 999px; border: none; background: linear-gradient(135deg, #16a34a, #22c55e); color: #ecfdf5; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 8px 18px rgba(22,163,74,0.5); flex-shrink: 0; }
.lc-send-icon-btn i { font-size: 0.9rem; }
.lc-send-icon-btn:hover { background: linear-gradient(135deg, #15803d, #22c55e); color: #f9fafb; }
.lc-send-icon-btn:focus { outline: none; box-shadow: 0 0 0 2px rgba(34,197,94,0.5); }
.lc-scroll-bottom-btn { position: absolute; right: 1.75rem; bottom: 4.3rem; z-index: 20; border-radius: 999px; padding: 0.2rem 0.9rem; font-size: 0.8rem; background: #0f172a; color: #e5e7eb; border-color: #4b5563; box-shadow: 0 6px 18px rgba(15,23,42,0.55); }
.lc-scroll-bottom-btn:hover { background: #111827; color: #f9fafb; }
@media (max-width: 991px) {
    .lc-right-col { padding: 0.75rem; }
    .lc-chat-box { border-radius: 10px !important; }
    .lc-box-accent { border-left-width: 3px; }
    .lc-chat-messages { min-height: 260px; max-height: calc(100vh - 260px); }
}

@media (max-width: 767px) {
    .live-chat-page { padding: 1rem 0 2rem; }
    .lc-left-col { padding-bottom: 0.5rem; border-right: none; }
    .lc-left-inner { padding: 1.25rem !important; }
    .lc-right-col { padding: 0.75rem; }
    .lc-chat-header { padding: 0.75rem 1rem; }
    .lc-chat-meta { padding: 0.5rem 1rem; }
    .lc-chat-messages { padding: 0.6rem 0.75rem 2.2rem; max-height: calc(100vh - 240px); }
    .lc-chat-input-wrap { padding: 0.55rem 0.75rem 0.7rem; }
    .lc-chat-form { gap: 0.5rem; }
    .lc-input-row { height: 40px; padding-left: 0.75rem; padding-right: 0.4rem; }
    .lc-chat-message-input { font-size: 0.85rem; }
    .lc-emoji-btn { width: 28px; height: 28px; }
    .lc-send-icon-btn { width: 32px; height: 32px; box-shadow: 0 6px 14px rgba(22,163,74,0.5); }
    .lc-scroll-bottom-btn { right: 1.1rem; bottom: 4.1rem; }
}

@media (max-width: 575px) {
    .lc-chat-title { font-size: 1.05rem; }
    .lc-chat-host { font-size: 0.8rem; }
    .lc-chat-messages { max-height: calc(100vh - 230px); }
    .lc-chat-input-wrap { padding-left: 0.6rem; padding-right: 0.6rem; }
}
</style>
@endsection

@section('pagescript')
<script>
(function() {
    var messagesEl = document.getElementById('lc-messages');
    var emptyEl = document.getElementById('lc-empty');
    var form = document.getElementById('lc-form');
    var messageInput = document.getElementById('lc-message');
    var sendBtn = document.getElementById('lc-send');
    var lastId = 0;
    var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var userId = {{ auth()->id() ?? 'null' }} || Math.floor(Math.random() * 900) + 100;
    var lcUserName = @json(auth()->check() ? (auth()->user()->name ?? null) : null);
    var hostName = (document.getElementById('lc-messages') && document.getElementById('lc-messages').getAttribute('data-host-name')) || '';

    function getInitials(name) {
        if (!name || typeof name !== 'string') return '?';
        var s = name.trim();
        if (/^user\s+\d+$/i.test(s)) return 'U';
        var parts = s.split(/\s+/);
        if (parts.length >= 2) return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase().slice(0, 2);
        return (s.charAt(0) || '?').toUpperCase();
    }

    function isHost(name) {
        return hostName && name && String(name).trim().toLowerCase() === String(hostName).trim().toLowerCase();
    }

    function avatarColorIndex(name) {
        if (!name) return 0;
        var s = String(name);
        var hash = 0;
        for (var i = 0; i < s.length; i++) {
            hash = ((hash << 5) - hash) + s.charCodeAt(i);
            hash |= 0;
        }
        var idx = Math.abs(hash) % 7;
        return idx;
    }

    function formatRelativeTime(iso) {
        if (!iso) return '';
        var d = new Date(iso);
        if (isNaN(d.getTime())) return '';
        var now = new Date();
        var diffMs = now.getTime() - d.getTime();
        var diffSec = Math.round(diffMs / 1000);
        if (diffSec < 90) return 'Just now';
        var diffMin = Math.round(diffSec / 60);
        if (diffMin < 60) return diffMin === 1 ? '1 min ago' : diffMin + ' mins ago';
        var diffHr = Math.round(diffMin / 60);
        if (diffHr < 24) return diffHr === 1 ? '1 hr ago' : diffHr + ' hrs ago';
        var yesterday = new Date();
        yesterday.setDate(yesterday.getDate() - 1);
        var isYesterday = d.toDateString() === yesterday.toDateString();
        var hours = d.getHours();
        var mins = String(d.getMinutes()).padStart(2, '0');
        var ap = hours >= 12 ? 'PM' : 'AM';
        var h12 = hours % 12 || 12;
        if (isYesterday) {
            return 'Yesterday ' + h12 + ':' + mins + ' ' + ap;
        }
        var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return months[d.getMonth()] + ' ' + d.getDate() + ', ' + h12 + ':' + mins + ' ' + ap;
    }

    function buildMessageHtml(m, showHeader) {
        if (typeof showHeader === 'undefined') showHeader = true;
        var name = m.user_name || 'User';
        var initial = escapeHtml(getInitials(name));
        var avatarIdx = avatarColorIndex(name);
        var nameEsc = escapeHtml(name);
        var timeEsc = escapeHtml(formatRelativeTime(m.created_at));
        var textEsc = escapeHtml(m.message);
        var headerHtml = '';
        if (showHeader) {
            headerHtml = '<div class="lc-msg-header"><span class="user">' + '⭐ ' + nameEsc + '</span>';
            if (isHost(name)) {
                headerHtml += '<span class="lc-host-badge">HOST</span>';
            }
            headerHtml += '<span class="time">' + timeEsc + '</span></div>';
        }
        return '<span class="lc-chat-avatar lc-avatar-' + avatarIdx + '" title="' + nameEsc + '">' + initial + '</span><div class="lc-chat-msg-body">' + headerHtml + '<span class="text">' + textEsc + '</span></div>';
    }

    function updateWatchingCount(count) {
        var el = document.getElementById('lc-watching');
        if (!el) return;
        if (count !== undefined) el.textContent = count;
        else el.textContent = Math.floor(Math.random() * 70) + 15;
    }

    function updateTime() {
        var el = document.getElementById('lc-date-time');
        if (!el) return;
        var d = new Date();
        var m = String(d.getMonth() + 1).padStart(2, '0');
        var day = String(d.getDate()).padStart(2, '0');
        var y = String(d.getFullYear()).slice(-2);
        var h = d.getHours();
        var min = String(d.getMinutes()).padStart(2, '0');
        var ap = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        el.textContent = m + '/' + day + '/' + y + ' | ' + h + ':' + min + ap;
    }
    setInterval(updateTime, 60000);
    updateTime();
    var currentDisplayName = (lcUserName || ('Guest ' + userId));

    function isSelf(name) {
        if (!name) return false;
        var base = (currentDisplayName || '').trim().toLowerCase();
        if (!base) return false;
        return String(name).trim().toLowerCase() === base;
    }

    function escapeHtml(s) {
        var div = document.createElement('div');
        div.textContent = s;
        return div.innerHTML;
    }

    var scrollBtn = document.getElementById('lc-scroll-bottom');

    function isNearBottom() {
        if (!messagesEl) return true;
        return (messagesEl.scrollHeight - messagesEl.scrollTop - messagesEl.clientHeight) < 40;
    }

    function scrollToBottom() {
        if (!messagesEl) return;
        messagesEl.scrollTop = messagesEl.scrollHeight;
        if (scrollBtn) scrollBtn.classList.add('d-none');
    }

    if (messagesEl && scrollBtn) {
        messagesEl.addEventListener('scroll', function() {
            if (isNearBottom()) {
                scrollBtn.classList.add('d-none');
            }
        });
        scrollBtn.addEventListener('click', function() {
            scrollToBottom();
        });
    }

    function renderMessages(list, append) {
        if (!messagesEl || !emptyEl) return;
        if (!append && (!list || list.length === 0)) {
            emptyEl.textContent = 'No messages yet. Be the first to say something!';
            emptyEl.classList.remove('d-none');
            messagesEl.querySelectorAll('.lc-chat-msg').forEach(function(n) { n.remove(); });
            updateWatchingCount(0);
            return;
        }
        var atBottom = isNearBottom();
        function alreadyRendered(id) {
            return messagesEl.querySelector('.lc-chat-msg[data-id="' + id + '"]') !== null;
        }
        function dedupeById(arr) {
            var byId = {};
            arr.forEach(function(m) { byId[m.id] = m; });
            return Object.keys(byId).map(function(k) { return byId[k]; });
        }
        if (!append) {
            messagesEl.querySelectorAll('.lc-chat-msg').forEach(function(n) { n.remove(); });
            emptyEl.classList.add('d-none');
            list = dedupeById(list);
            var pinned = list.filter(function(m) { return m.is_pinned; });
            var normal = list.filter(function(m) { return !m.is_pinned; });
            var lastUser = null;
            pinned.concat(normal).forEach(function(m) {
                var div = document.createElement('div');
                var classes = 'lc-chat-msg';
                var userKey = (m.user_name || '').trim().toLowerCase();
                var sameAsLast = lastUser !== null && userKey === lastUser;
                var showHeader = !sameAsLast;
                if (m.is_pinned) classes += ' pinned';
                if (isHost(m.user_name)) classes += ' lc-msg-host';
                if (isSelf(m.user_name)) classes += ' lc-msg-self';
                if (sameAsLast) {
                    classes += ' lc-msg-continued';
                } else if (lastUser !== null) {
                    classes += ' lc-msg-new-user';
                }
                div.className = classes;
                div.setAttribute('data-id', m.id);
                div.setAttribute('data-user-name', m.user_name || '');
                div.innerHTML = buildMessageHtml(m, showHeader);
                messagesEl.appendChild(div);
                lastUser = userKey || null;
            });
            updateWatchingCount(list.length > 0 ? Math.min(99, 15 + list.length) : undefined);
        } else if (list && list.length > 0) {
            var toAppend = list.filter(function(m) { return !alreadyRendered(m.id); });
            if (toAppend.length === 0) return;
            emptyEl.classList.add('d-none');
            var lastUser = null;
            var lastExisting = messagesEl.querySelector('.lc-chat-msg:last-of-type');
            if (lastExisting) {
                lastUser = (lastExisting.getAttribute('data-user-name') || '').trim().toLowerCase();
            }
            toAppend.forEach(function(m) {
                var div = document.createElement('div');
                var classes = 'lc-chat-msg';
                var userKey = (m.user_name || '').trim().toLowerCase();
                var sameAsLast = lastUser !== null && userKey === lastUser;
                var showHeader = !sameAsLast;
                if (m.is_pinned) classes += ' pinned';
                if (isHost(m.user_name)) classes += ' lc-msg-host';
                if (isSelf(m.user_name)) classes += ' lc-msg-self';
                if (sameAsLast) {
                    classes += ' lc-msg-continued';
                } else if (lastUser !== null) {
                    classes += ' lc-msg-new-user';
                }
                div.className = classes;
                div.setAttribute('data-id', m.id);
                div.setAttribute('data-user-name', m.user_name || '');
                div.innerHTML = buildMessageHtml(m, showHeader);
                messagesEl.appendChild(div);
                lastUser = userKey || null;
            });
        }
        if (!append || atBottom) {
            scrollToBottom();
        } else if (scrollBtn) {
            scrollBtn.classList.remove('d-none');
        }
    }

    var fetchInProgress = false;
    function fetchMessages() {
        if (fetchInProgress || !messagesEl) return;
        fetchInProgress = true;
        var url = '{{ route("live-chat.messages") }}?after_id=' + lastId;
        var isInitial = lastId === 0;
        fetch(url).then(function(r) { return r.json(); }).then(function(data) {
            var list = data.messages || [];
            if (list.length > 0) {
                var maxId = Math.max.apply(null, list.map(function(m) { return m.id; }));
                if (maxId > lastId) lastId = maxId;
                renderMessages(list, !isInitial);
            } else if (isInitial) {
                renderMessages([], false);
            }
        }).catch(function() { if (lastId === 0 && emptyEl) emptyEl.textContent = 'Could not load messages.'; }).finally(function() { fetchInProgress = false; });
    }

    var messageHint = document.getElementById('lc-message-hint');
    var messageCountEl = document.getElementById('lc-message-count');
    var emojiBtn = document.getElementById('lc-emoji-btn');
    var emojiPicker = document.getElementById('lc-emoji-picker');
    var lcEmojis = ['😀','😃','😄','😁','😅','😂','🤣','😊','😇','🙂','😉','😍','🥰','😘','😗','😋','😛','😜','🤪','😝','🤑','🤗','🤭','🤫','🤔','🤐','🤨','😐','😑','😶','😏','😒','🙄','😬','🤥','😌','😔','😪','🤤','😴','😷','🤒','🤕','👍','👎','👏','🙌','👋','🤝','🙏','❤️','🧡','💛','💚','💙','💜','🖤','🤍','🤎','💕','💞','💓','💗','💖','💘','💝','🔥','⭐','🌟','✨','💫','🎉','🎊','🏆','👍','👎','❤️','😂','😮','😢','😡','🤔'];

    function updateMessageCount() {
        if (!messageCountEl || !messageInput) return;
        var len = (messageInput.value || '').length;
        messageCountEl.textContent = len + '/500';
        messageCountEl.classList.toggle('text-warning', len > 400);
    }
    if (emojiPicker && emojiPicker.querySelector('.lc-emoji-grid')) {
        var grid = emojiPicker.querySelector('.lc-emoji-grid');
        lcEmojis.forEach(function(emoji) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'lc-emoji-item';
            btn.textContent = emoji;
            btn.setAttribute('role', 'option');
            btn.addEventListener('click', function() {
                if (!messageInput) return;
                var start = messageInput.selectionStart || messageInput.value.length;
                var end = messageInput.selectionEnd || start;
                var text = messageInput.value;
                var before = text.slice(0, start);
                var after = text.slice(end);
                var newLen = before.length + emoji.length + after.length;
                if (newLen > 500) return;
                messageInput.value = before + emoji + after;
                messageInput.selectionStart = messageInput.selectionEnd = start + emoji.length;
                messageInput.focus();
                updateMessageCount();
            });
            grid.appendChild(btn);
        });
    }
    if (emojiBtn && emojiPicker) {
        emojiBtn.addEventListener('click', function(e) {
            e.preventDefault();
            emojiPicker.classList.toggle('d-none');
        });
        document.addEventListener('click', function(e) {
            if (emojiPicker.classList.contains('d-none')) return;
            if (emojiPicker.contains(e.target) || emojiBtn.contains(e.target)) return;
            emojiPicker.classList.add('d-none');
        });
    }
    function showMessageHint(text) {
        if (!messageHint) return;
        messageHint.textContent = text || '';
        messageHint.classList.toggle('d-none', !text);
        if (text && messageInput) messageInput.focus();
    }
    function isMessageRequiredError(msg) {
        if (!msg || typeof msg !== 'string') return false;
        var s = msg.toLowerCase();
        return s.indexOf('message') !== -1 && (s.indexOf('required') !== -1 || s.indexOf('field') !== -1);
    }
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            showMessageHint('');
            if (!messageInput || (sendBtn && sendBtn.disabled)) return;
            var trimmed = messageInput.value.trim();
            if (!trimmed) {
                showMessageHint('Please type a message first.');
                return;
            }
            updateMessageCount();
            if (sendBtn) sendBtn.disabled = true;
            var fd = new FormData(form);
            fetch(form.action, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } })
                .then(function(r) {
                    return r.json().then(function(data) {
                        if (!r.ok) {
                            var err = new Error(data.message || 'The given data was invalid.');
                            err.data = data;
                            throw err;
                        }
                        return data;
                    });
                })
                .then(function(data) {
                    if (data.ok) {
                        messageInput.value = '';
                        showMessageHint('');
                        updateMessageCount();
                        fetchMessages();
                    } else {
                        if (isMessageRequiredError(data.message)) showMessageHint(data.message || 'Please type a message first.');
                        else alert(data.message || 'Failed to send.');
                    }
                })
                .catch(function(err) {
                    var msg = err.data && err.data.message ? err.data.message : (err.message || 'Failed to send.');
                    if (isMessageRequiredError(msg)) showMessageHint(msg || 'Please type a message first.');
                    else alert(msg);
                })
                .finally(function() { if (sendBtn) sendBtn.disabled = false; });
        });
    }

    if (messageInput) {
        messageInput.addEventListener('input', updateMessageCount);
        updateMessageCount();
    }

    if (messageInput) {
        messageInput.addEventListener('input', updateMessageCount);
        updateMessageCount();
    }

    updateWatchingCount();
    fetchMessages();
    setInterval(fetchMessages, 4000);

    // Scoreboard lightbox for any image with .scoreboard-img
    var scoreboardImages = document.querySelectorAll('.scoreboard-img');
    if (scoreboardImages.length) {
        var overlay = document.createElement('div');
        overlay.id = 'lc-scoreboard-overlay';
        overlay.style.position = 'fixed';
        overlay.style.inset = '0';
        overlay.style.background = 'rgba(15,23,42,0.9)';
        overlay.style.display = 'none';
        overlay.style.alignItems = 'center';
        overlay.style.justifyContent = 'center';
        overlay.style.zIndex = '1050';
        overlay.innerHTML = '<div style="max-width:95%;max-height:90%;position:relative;"><img id="lc-scoreboard-full" src="" alt="Scoreboard" style="max-width:100%;max-height:100%;border-radius:12px;box-shadow:0 20px 45px rgba(0,0,0,0.6);"><button type="button" aria-label="Close" style="position:absolute;top:-12px;right:-12px;border:none;border-radius:999px;width:32px;height:32px;background:#111827;color:#e5e7eb;font-size:18px;cursor:pointer;">×</button></div>';
        document.body.appendChild(overlay);
        var fullImg = document.getElementById('lc-scoreboard-full');
        var closeBtn = overlay.querySelector('button');
        function closeOverlay() { overlay.style.display = 'none'; }
        closeBtn.addEventListener('click', closeOverlay);
        overlay.addEventListener('click', function(e) { if (e.target === overlay) closeOverlay(); });
        document.addEventListener('keydown', function(e) { if (e.key === 'Escape' && overlay.style.display === 'flex') closeOverlay(); });
        scoreboardImages.forEach(function(img) {
            img.style.cursor = 'zoom-in';
            img.addEventListener('click', function() {
                if (!fullImg) return;
                fullImg.src = img.src;
                overlay.style.display = 'flex';
            });
        });
    }
})();
</script>
@endsection
