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
                                                <iframe class="embed-responsive-item" src="{{ $config->youtube_embed_url }}?autoplay=1&mute=0&modestbranding=1&rel=0&controls=1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="YouTube live"></iframe>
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
                                        <span class="live-label d-flex align-items-center flex-wrap"><span class="lc-live-badge"><span class="lc-live-dot"></span> Live</span><span class="lc-online-badge ml-2">Chat</span></span>
                                    </div>
                                    <div class="lc-chat-hint px-4 py-2 border-bottom">
                                        <strong id="lc-user-hint" class="lc-hint-username {{ auth()->check() && trim(strtolower(auth()->user()->name ?? '')) === trim(strtolower($config->host_name ?? '')) ? 'lc-hint-username-host' : '' }}">{{ auth()->check() ? e(auth()->user()->name ?? auth()->user()->email ?? 'User') : 'user ' . (auth()->id() ?? rand(100, 999)) }}</strong><span class="lc-hint-text">: ask a question — make a comment.</span>
                                    </div>
                                    <div class="lc-chat-messages" id="lc-messages" data-host-name="{{ $config->host_name }}">
                                        <div class="lc-chat-empty text-center text-muted py-4" id="lc-empty">Loading…</div>
                                    </div>
                                    @if($config->is_live)
                                        <div class="lc-chat-input-wrap px-4 py-3 border-top bg-white">
                                            <form id="lc-form" action="{{ route('live-chat.store') }}" method="POST" class="lc-chat-form">
                                                @csrf
                                                @auth
                                                    <input type="hidden" name="user_name" id="lc-user-name" value="{{ auth()->user()->name ?? auth()->user()->email ?? 'User' }}">
                                                @else
                                                    <input type="text" name="user_name" id="lc-user-name" placeholder="Your name" maxlength="100" class="lc-chat-input d-none d-md-inline-block lc-chat-name-input">
                                                @endauth
                                                <div class="lc-message-wrap flex-grow-1 d-flex flex-column position-relative">
                                                    <div class="lc-input-row d-flex align-items-center flex-grow-1">
                                                        <button type="button" class="lc-emoji-btn btn btn-link p-0 border-0 rounded-circle" id="lc-emoji-btn" aria-label="Insert emoji" title="Insert emoji">😀</button>
                                                        <input type="text" name="message" id="lc-message" placeholder="Type a message…" maxlength="500" autocomplete="off" class="lc-chat-input lc-chat-message-input" aria-describedby="lc-message-hint">
                                                    </div>
                                                    <div id="lc-emoji-picker" class="lc-emoji-picker shadow rounded border bg-white p-2 d-none" role="listbox" aria-label="Emoji picker">
                                                        <div class="lc-emoji-grid"></div>
                                                    </div>
                                                    <span id="lc-message-hint" class="lc-chat-hint text-danger small mt-1 d-none" role="alert"></span>
                                                </div>
                                                <button type="submit" class="btn btn-success lc-chat-send" id="lc-send"><i class="fas fa-paper-plane mr-2"></i> Send</button>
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
.lc-left-col { background: #fff; position: relative; flex-direction: column; }
.lc-left-inner { flex: 1; display: flex; flex-direction: column; }
.lc-right-col { background: #f1f5f9; padding: 1.5rem; flex-direction: column; }
.lc-chat-box { display: flex; flex-direction: column; min-height: 0; flex: 1; }

/* Left — title & content */
.lc-title { font-size: 1.85rem; font-weight: 800; color: #0f172a; margin-bottom: 0.75rem; letter-spacing: -0.02em; }
.lc-title::after { content: ''; display: block; width: 60px; height: 4px; background: linear-gradient(90deg, #ea580c, #f97316); margin-top: 0.5rem; border-radius: 2px; }
.lc-desc { font-size: 1rem; line-height: 2.05; color: #475569; white-space: pre-wrap; margin-bottom: 0; }
.lc-youtube-sep { border-top: 1px solid #cbd5e1; padding-top: 1.25rem; margin-top: 1.25rem; }
.lc-youtube-wrap { border-radius: 10px; overflow: hidden; background: #0f172a; box-shadow: 0 4px 20px rgba(0,0,0,0.2); }
.lc-youtube-wrap .embed-responsive-16by9 { padding-bottom: 56.25%; position: relative; height: 0; overflow: hidden; }
.lc-youtube-wrap .embed-responsive-item { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }

/* Chat box */
.lc-chat-box { background: #fff; border-radius: 0 12px 12px 0; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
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
.lc-chat-messages { flex: 1; min-height: 0; max-height: 538px; overflow: auto; padding: 0.75rem 1rem; background: #f8fafc; }
.lc-chat-msg { display: flex; align-items: flex-start; gap: 0.5rem; padding: 0.5rem 0.75rem; margin: 0; border-radius: 0; border-bottom: 1px solid #e2e8f0; font-size: 0.9rem; }
.lc-chat-msg:nth-child(odd):not(.lc-chat-empty) { background: #e2e8f0; }
.lc-chat-msg:nth-child(even) { background: #cbd5e1; }
.lc-chat-empty { background: transparent !important; flex: none; width: 100%; border-bottom: none !important; }
.lc-chat-msg:last-child { border-bottom: none; }
.lc-chat-msg.pinned { background: #dbeafe !important; margin: 0 -0.75rem; padding: 0.5rem 0.75rem; border-left: 3px solid #3b82f6; border-bottom: 1px solid #bfdbfe; }
.lc-chat-avatar { flex-shrink: 0; width: 28px; height: 28px; border-radius: 50%; background: #94a3b8; color: #fff; font-size: 0.7rem; font-weight: 800; display: flex; align-items: center; justify-content: center; text-transform: uppercase; }
.lc-chat-msg.lc-msg-host .lc-chat-avatar { background: #ea580c !important; }
.lc-chat-msg-body { min-width: 0; flex: 1; }
.lc-chat-msg .user { font-weight: 700; color: #0f172a; margin-right: 0.35rem; font-size: 0.875rem; }
.lc-chat-msg.lc-msg-host .user { color: #c2410c !important; font-weight: 800; }
.lc-chat-msg .time { font-size: 11px; color: #94a3b8; margin-left: 0.2rem; font-weight: 400; }
.lc-chat-msg .text { color: #334155; word-break: break-word; display: block; margin-top: 0.15rem; }

/* Input & Send */
.lc-chat-form { display: flex; flex-wrap: nowrap; align-items: center; width: 100%; gap: 0.5rem; }
.lc-chat-input { border-radius: 999px; border: 1px solid #cbd5e1; padding: 0.5rem 1rem; font-size: 0.9rem; transition: box-shadow 0.2s, border-color 0.2s; }
.lc-chat-input:focus { outline: none; border-color: #22c55e; box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2); }
.lc-input-row { gap: 0.35rem; min-width: 0; flex: 1; }
.lc-emoji-btn { width: 36px; height: 36px; font-size: 1.35rem; line-height: 1; color: #64748b; background: transparent; transition: color 0.2s, transform 0.15s; flex-shrink: 0; }
.lc-emoji-btn:hover { color: #22c55e; transform: scale(1.08); }
.lc-emoji-btn:focus { outline: none; color: #22c55e; }
.lc-chat-message-input { flex: 1; min-width: 0; }
.lc-chat-name-input { max-width: 160px; font-size: 0.875rem; }
.lc-chat-name-input::placeholder { font-size: 0.8rem; }
.lc-emoji-picker { position: absolute; bottom: 100%; left: 0; margin-bottom: 0.35rem; max-height: 200px; overflow-y: auto; z-index: 100; }
.lc-emoji-grid { display: grid; grid-template-columns: repeat(8, 1fr); gap: 2px; }
.lc-emoji-grid button { width: 32px; height: 32px; padding: 0; border: none; border-radius: 6px; font-size: 1.25rem; background: transparent; cursor: pointer; transition: background 0.15s; }
.lc-emoji-grid button:hover { background: #f1f5f9; }
.lc-chat-send { border-radius: 999px; padding: 0.5rem 1.25rem; font-weight: 700; min-width: 100px; }
@media (max-width: 991px) {
    .lc-right-col { padding: 1rem; }
    .lc-chat-box { border-radius: 10px !important; }
    .lc-box-accent { border-left-width: 3px; }
    .lc-chat-messages { min-height: 280px; }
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

    function buildMessageHtml(m) {
        var name = m.user_name || 'User';
        var hostClass = isHost(name) ? ' lc-msg-host' : '';
        var initial = escapeHtml(getInitials(name));
        var nameEsc = escapeHtml(name);
        var timeEsc = escapeHtml(m.created_at);
        var textEsc = escapeHtml(m.message);
        return '<span class="lc-chat-avatar" title="' + nameEsc + '">' + initial + '</span><div class="lc-chat-msg-body"><span class="user">' + nameEsc + '</span><span class="time">' + timeEsc + '</span><span class="text">' + textEsc + '</span></div>';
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
    var hintEl = document.getElementById('lc-user-hint');
    if (hintEl) hintEl.textContent = lcUserName ? lcUserName : ('user ' + userId);

    function escapeHtml(s) {
        var div = document.createElement('div');
        div.textContent = s;
        return div.innerHTML;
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
            pinned.concat(normal).forEach(function(m) {
                var div = document.createElement('div');
                div.className = 'lc-chat-msg' + (m.is_pinned ? ' pinned' : '') + (isHost(m.user_name) ? ' lc-msg-host' : '');
                div.setAttribute('data-id', m.id);
                div.innerHTML = buildMessageHtml(m);
                messagesEl.appendChild(div);
            });
            updateWatchingCount(list.length > 0 ? Math.min(99, 15 + list.length) : undefined);
        } else if (list && list.length > 0) {
            var toAppend = list.filter(function(m) { return !alreadyRendered(m.id); });
            if (toAppend.length === 0) return;
            emptyEl.classList.add('d-none');
            toAppend.forEach(function(m) {
                var div = document.createElement('div');
                div.className = 'lc-chat-msg' + (m.is_pinned ? ' pinned' : '') + (isHost(m.user_name) ? ' lc-msg-host' : '');
                div.setAttribute('data-id', m.id);
                div.innerHTML = buildMessageHtml(m);
                messagesEl.appendChild(div);
            });
        }
        messagesEl.scrollTop = messagesEl.scrollHeight;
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
    var emojiBtn = document.getElementById('lc-emoji-btn');
    var emojiPicker = document.getElementById('lc-emoji-picker');
    var lcEmojis = ['😀','😃','😄','😁','😅','😂','🤣','😊','😇','🙂','😉','😍','🥰','😘','😗','😋','😛','😜','🤪','😝','🤑','🤗','🤭','🤫','🤔','🤐','🤨','😐','😑','😶','😏','😒','🙄','😬','🤥','😌','😔','😪','🤤','😴','😷','🤒','🤕','👍','👎','👏','🙌','👋','🤝','🙏','❤️','🧡','💛','💚','💙','💜','🖤','🤍','🤎','💕','💞','💓','💗','💖','💘','💝','🔥','⭐','🌟','✨','💫','🎉','🎊','🏆','👍','👎','❤️','😂','😮','😢','😡','🤔'];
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
                emojiPicker.classList.add('d-none');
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

    updateWatchingCount();
    fetchMessages();
    setInterval(fetchMessages, 4000);
})();
</script>
@endsection
