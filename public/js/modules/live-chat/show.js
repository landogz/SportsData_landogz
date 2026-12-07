(function () {
  'use strict';

  var root = document.getElementById('lc-public-root');
  if (!root) return;

  var messagesEl = document.getElementById('lc-messages');
  var pinnedEl = document.getElementById('lc-pinned');
  var emptyEl = document.getElementById('lc-empty');
  var form = document.getElementById('lc-form');
  var messageInput = document.getElementById('lc-message');
  var sendBtn = document.getElementById('lc-send');
  var scrollBtn = document.getElementById('lc-scroll-bottom');
  var messageHint = document.getElementById('lc-message-hint');
  var messageCountEl = document.getElementById('lc-message-count');
  var emojiBtn = document.getElementById('lc-emoji-btn');
  var emojiPicker = document.getElementById('lc-emoji-picker');

  var lastId = 0;
  var csrfMeta = document.querySelector('meta[name="csrf-token"]');
  var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
  var authName = root.getAttribute('data-auth-name') || '';
  var authId = root.getAttribute('data-auth-id') || '';
  var hostName = root.getAttribute('data-host-name') || '';
  var messagesUrl = root.getAttribute('data-messages-url') || '';
  var userId = authId || String(Math.floor(Math.random() * 900) + 100);
  var currentDisplayName = authName || ('Guest ' + userId);
  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (_) { /* ignore */ }

  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3200 : 2200,
    });
  }

  function escapeHtml(s) {
    var div = document.createElement('div');
    div.textContent = s;
    return div.innerHTML;
  }

  function getInitials(name) {
    if (!name || typeof name !== 'string') return '?';
    var s = name.trim();
    if (/^user\s+\d+$/i.test(s) || /^guest\s+\d+$/i.test(s)) return 'G';
    var parts = s.split(/\s+/);
    if (parts.length >= 2) return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase().slice(0, 2);
    return (s.charAt(0) || '?').toUpperCase();
  }

  function isHost(name) {
    return hostName && name && String(name).trim().toLowerCase() === String(hostName).trim().toLowerCase();
  }

  function isSelf(name) {
    if (!name) return false;
    var base = (currentDisplayName || '').trim().toLowerCase();
    if (!base) return false;
    return String(name).trim().toLowerCase() === base;
  }

  function avatarColorIndex(name) {
    if (!name) return 0;
    var s = String(name);
    var hash = 0;
    for (var i = 0; i < s.length; i++) {
      hash = ((hash << 5) - hash) + s.charCodeAt(i);
      hash |= 0;
    }
    return Math.abs(hash) % 7;
  }

  function formatRelativeTime(iso) {
    if (!iso) return '';
    var d = new Date(iso);
    if (isNaN(d.getTime())) return '';
    var now = new Date();
    var diffSec = Math.round((now.getTime() - d.getTime()) / 1000);
    if (diffSec < 90) return 'Just now';
    var diffMin = Math.round(diffSec / 60);
    if (diffMin < 60) return diffMin === 1 ? '1 min ago' : diffMin + ' mins ago';
    var diffHr = Math.round(diffMin / 60);
    if (diffHr < 24) return diffHr === 1 ? '1 hr ago' : diffHr + ' hrs ago';
    var yesterday = new Date();
    yesterday.setDate(yesterday.getDate() - 1);
    var hours = d.getHours();
    var mins = String(d.getMinutes()).padStart(2, '0');
    var ap = hours >= 12 ? 'PM' : 'AM';
    var h12 = hours % 12 || 12;
    if (d.toDateString() === yesterday.toDateString()) return 'Yesterday ' + h12 + ':' + mins + ' ' + ap;
    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    return months[d.getMonth()] + ' ' + d.getDate() + ', ' + h12 + ':' + mins + ' ' + ap;
  }

  function buildMessageHtml(m, showHeader) {
    var name = m.user_name || 'User';
    var nameEsc = escapeHtml(name);
    var headerHtml = '';
    if (showHeader) {
      headerHtml = '<div class="lc-msg-head"><span class="lc-msg-user">' + nameEsc + '</span>';
      if (isHost(name)) headerHtml += '<span class="lc-host-pill">Host</span>';
      if (m.is_pinned) headerHtml += '<span class="lc-pin-pill">Pinned</span>';
      headerHtml += '<span class="lc-msg-time">' + escapeHtml(formatRelativeTime(m.created_at)) + '</span></div>';
    } else if (m.is_pinned) {
      headerHtml = '<div class="lc-msg-head"><span class="lc-pin-pill">Pinned</span></div>';
    }
    return '<span class="lc-avatar c' + avatarColorIndex(name) + '" title="' + nameEsc + '" aria-hidden="true">' +
      escapeHtml(getInitials(name)) +
      '</span><div class="lc-bubble">' + headerHtml + '<span class="lc-msg-text">' + escapeHtml(m.message) + '</span></div>';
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
    el.textContent = m + '/' + day + '/' + y + ' · ' + h + ':' + min + ' ' + ap;
  }

  function isNearBottom() {
    if (!messagesEl) return true;
    return (messagesEl.scrollHeight - messagesEl.scrollTop - messagesEl.clientHeight) < 48;
  }

  function scrollToBottom() {
    if (!messagesEl) return;
    messagesEl.scrollTop = messagesEl.scrollHeight;
    if (scrollBtn) scrollBtn.hidden = true;
  }

  if (messagesEl && scrollBtn) {
    messagesEl.addEventListener('scroll', function () {
      if (isNearBottom()) scrollBtn.hidden = true;
    });
    scrollBtn.addEventListener('click', scrollToBottom);
  }

  function renderPinned(pinnedMsg) {
    if (!pinnedEl) return;
    if (!pinnedMsg) {
      pinnedEl.hidden = true;
      pinnedEl.innerHTML = '';
      return;
    }
    var classes = 'lc-msg is-pinned';
    if (isHost(pinnedMsg.user_name)) classes += ' is-host';
    if (isSelf(pinnedMsg.user_name)) classes += ' is-self';
    pinnedEl.hidden = false;
    pinnedEl.innerHTML = '<div class="' + classes + '" data-id="' + escapeHtml(String(pinnedMsg.id)) + '" data-user-name="' + escapeHtml(pinnedMsg.user_name || '') + '">' +
      buildMessageHtml(pinnedMsg, true) +
      '</div>';
  }

  function pickSinglePinned(list) {
    var pinned = (list || []).filter(function (m) { return !!m.is_pinned; });
    if (!pinned.length) return null;
    // Only one pin — keep the highest id if leftovers exist from older data.
    pinned.sort(function (a, b) { return Number(b.id) - Number(a.id); });
    return pinned[0];
  }

  function renderMessages(list, append) {
    if (!messagesEl || !emptyEl) return;
    if (!append && (!list || list.length === 0)) {
      emptyEl.textContent = 'No messages yet. Be the first to say something!';
      emptyEl.hidden = false;
      messagesEl.querySelectorAll('.lc-msg').forEach(function (n) { n.remove(); });
      renderPinned(null);
      return;
    }

    var atBottom = isNearBottom();
    var prevTop = messagesEl.scrollTop;
    var prevHeight = messagesEl.scrollHeight;

    function alreadyRendered(id) {
      return messagesEl.querySelector('.lc-msg[data-id="' + id + '"]') !== null;
    }

    function dedupeById(arr) {
      var byId = {};
      arr.forEach(function (m) { byId[m.id] = m; });
      return Object.keys(byId).map(function (k) { return byId[k]; });
    }

    function appendOne(m, lastUser) {
      var div = document.createElement('div');
      var userKey = (m.user_name || '').trim().toLowerCase();
      var sameAsLast = lastUser !== null && userKey === lastUser;
      var classes = 'lc-msg';
      if (isHost(m.user_name)) classes += ' is-host';
      if (isSelf(m.user_name)) classes += ' is-self';
      classes += sameAsLast ? ' is-continued' : (lastUser !== null ? ' is-new-user' : '');
      div.className = classes;
      div.setAttribute('data-id', m.id);
      div.setAttribute('data-user-name', m.user_name || '');
      div.innerHTML = buildMessageHtml(m, !sameAsLast);
      messagesEl.appendChild(div);
      return userKey || null;
    }

    if (!append) {
      messagesEl.querySelectorAll('.lc-msg').forEach(function (n) { n.remove(); });
      emptyEl.hidden = true;
      list = dedupeById(list);
      var pinnedMsg = pickSinglePinned(list);
      var pinnedId = pinnedMsg ? String(pinnedMsg.id) : '';
      renderPinned(pinnedMsg);
      var normal = list.filter(function (m) { return String(m.id) !== pinnedId; });
      var lastUser = null;
      normal.forEach(function (m) {
        lastUser = appendOne(m, lastUser);
      });
      if (!normal.length && !pinnedMsg) {
        emptyEl.hidden = false;
        emptyEl.textContent = 'No messages yet. Be the first to say something!';
      }
    } else if (list && list.length) {
      var toAppend = list.filter(function (m) {
        return !m.is_pinned && !alreadyRendered(m.id);
      });
      if (!toAppend.length) return;
      emptyEl.hidden = true;
      var lastUserAppend = null;
      var lastExisting = messagesEl.querySelector('.lc-msg:last-of-type');
      if (lastExisting) lastUserAppend = (lastExisting.getAttribute('data-user-name') || '').trim().toLowerCase();
      toAppend.forEach(function (m) {
        lastUserAppend = appendOne(m, lastUserAppend);
      });
    }

    if (atBottom) {
      scrollToBottom();
    } else if (!append) {
      messagesEl.scrollTop = prevTop + (messagesEl.scrollHeight - prevHeight);
      if (scrollBtn) scrollBtn.hidden = false;
    } else if (scrollBtn) {
      scrollBtn.hidden = false;
    }
  }

  var fetchInProgress = false;
  var msgFingerprint = '';
  function fetchMessages() {
    if (fetchInProgress || !messagesEl || !messagesUrl) return;
    fetchInProgress = true;
    var isInitial = lastId === 0;
    // Full sync so pin/unpin/hide/delete show up without a browser reload.
    fetch(messagesUrl + '?full=1', { headers: { Accept: 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data.config) {
          var live = !!data.config.is_live;
          var status = document.getElementById('lc-status');
          var label = document.getElementById('lc-status-label');
          var note = document.getElementById('lc-room-note');
          if (status) {
            status.classList.toggle('is-live', live);
            status.classList.toggle('is-offline', !live);
          }
          if (label) label.textContent = live ? 'Live' : 'Offline';
          if (note) note.textContent = live ? 'Room open' : 'Room closed';
        }
        var list = data.messages || [];
        var fp = data.fingerprint || '';
        if (!fp) {
          fp = list.map(function (m) {
            return String(m.id) + ':' + (m.is_pinned ? '1' : '0');
          }).join('|');
        }
        if (!isInitial && fp === msgFingerprint) return;
        msgFingerprint = fp;
        if (list.length > 0) {
          var maxId = Math.max.apply(null, list.map(function (m) { return Number(m.id) || 0; }));
          if (maxId > lastId) lastId = maxId;
          renderMessages(list, false);
        } else {
          lastId = 0;
          renderMessages([], false);
        }
      })
      .catch(function () {
        if (lastId === 0 && emptyEl) emptyEl.textContent = 'Could not load messages.';
      })
      .finally(function () {
        fetchInProgress = false;
      });
  }

  function updateMessageCount() {
    if (!messageCountEl || !messageInput) return;
    var len = (messageInput.value || '').length;
    messageCountEl.textContent = len + '/500';
    messageCountEl.classList.toggle('is-warn', len > 400);
  }

  function showMessageHint(text) {
    if (!messageHint) return;
    messageHint.textContent = text || '';
    messageHint.hidden = !text;
    if (text && messageInput) messageInput.focus();
  }

  function isMessageRequiredError(msg) {
    if (!msg || typeof msg !== 'string') return false;
    var s = msg.toLowerCase();
    return s.indexOf('message') !== -1 && (s.indexOf('required') !== -1 || s.indexOf('field') !== -1);
  }

  var lcEmojis = ['😀', '😃', '😄', '😁', '😅', '😂', '😊', '😉', '😍', '🥰', '😘', '🤔', '😌', '😎', '🤩', '🥳', '👍', '👎', '👏', '🙌', '👋', '🙏', '❤️', '🧡', '💛', '💚', '💙', '💜', '🔥', '⭐', '✨', '🎉', '🏆', '😮', '😢', '😡'];

  if (emojiPicker) {
    var grid = emojiPicker.querySelector('.lc-emoji-grid');
    if (grid) {
      lcEmojis.forEach(function (emoji) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = emoji;
        btn.setAttribute('role', 'option');
        btn.setAttribute('aria-label', 'Insert ' + emoji);
        btn.addEventListener('click', function () {
          if (!messageInput) return;
          var start = messageInput.selectionStart || messageInput.value.length;
          var end = messageInput.selectionEnd || start;
          var before = messageInput.value.slice(0, start);
          var after = messageInput.value.slice(end);
          if ((before.length + emoji.length + after.length) > 500) return;
          messageInput.value = before + emoji + after;
          messageInput.selectionStart = messageInput.selectionEnd = start + emoji.length;
          messageInput.focus();
          updateMessageCount();
        });
        grid.appendChild(btn);
      });
    }
  }

  if (emojiBtn && emojiPicker) {
    emojiBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var open = emojiPicker.hidden;
      emojiPicker.hidden = !open;
      emojiBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', function (e) {
      if (emojiPicker.hidden) return;
      if (emojiPicker.contains(e.target) || emojiBtn.contains(e.target)) return;
      emojiPicker.hidden = true;
      emojiBtn.setAttribute('aria-expanded', 'false');
    });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      showMessageHint('');
      if (!messageInput || (sendBtn && sendBtn.disabled)) return;
      var trimmed = messageInput.value.trim();
      if (!trimmed) {
        showMessageHint('Please type a message first.');
        return;
      }
      var nameEl = document.getElementById('lc-user-name');
      if (nameEl && nameEl.type !== 'hidden') {
        var nm = (nameEl.value || '').trim();
        if (nm) currentDisplayName = nm;
      }
      if (sendBtn) sendBtn.disabled = true;
      var fd = new FormData(form);
      fetch(form.action, {
        method: 'POST',
        body: fd,
        headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      })
        .then(function (r) {
          return r.json().then(function (data) {
            if (!r.ok) {
              var err = new Error(data.message || 'The given data was invalid.');
              err.data = data;
              throw err;
            }
            return data;
          });
        })
        .then(function (data) {
          if (data.ok) {
            messageInput.value = '';
            showMessageHint('');
            updateMessageCount();
            if (emojiPicker) {
              emojiPicker.hidden = true;
              if (emojiBtn) emojiBtn.setAttribute('aria-expanded', 'false');
            }
            fetchMessages();
          } else if (isMessageRequiredError(data.message)) {
            showMessageHint(data.message || 'Please type a message first.');
          } else {
            toast('error', data.message || 'Failed to send');
          }
        })
        .catch(function (err) {
          var msg = (err.data && err.data.message) ? err.data.message : (err.message || 'Failed to send');
          if (isMessageRequiredError(msg)) showMessageHint(msg);
          else toast('error', msg);
        })
        .finally(function () {
          if (sendBtn) sendBtn.disabled = false;
        });
    });
  }

  if (messageInput) {
    messageInput.addEventListener('input', updateMessageCount);
    updateMessageCount();
  }

  updateTime();
  setInterval(updateTime, 60000);
  fetchMessages();
  setInterval(fetchMessages, reduceMotion ? 6000 : 4000);
})();
