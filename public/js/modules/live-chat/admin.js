(function () {
  'use strict';

  var root = document.getElementById('lc-admin-root');
  if (!root) return;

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

  function confirmAction(opts) {
    if (typeof Swal === 'undefined') {
      return Promise.resolve(window.confirm(opts.text || opts.title));
    }
    return Swal.fire({
      icon: opts.icon || 'warning',
      title: opts.title || 'Are you sure?',
      text: opts.text || '',
      showCancelButton: true,
      confirmButtonText: opts.confirmText || 'Confirm',
      cancelButtonText: 'Cancel',
      confirmButtonColor: opts.danger ? '#dc2626' : '#ea580c',
      focusCancel: true,
    }).then(function (res) {
      return !!(res && res.isConfirmed);
    });
  }

  var flash = root.getAttribute('data-flash-success');
  if (flash) toast('success', flash);

  var settingsPanes = document.getElementById('lc-settings-panes');
  var opsPanes = document.getElementById('lc-ops-panes');
  var saveBtn = document.getElementById('lc-save-settings-btn');

  function showTab(name) {
    document.querySelectorAll('[data-lc-tab]').forEach(function (btn) {
      var on = btn.getAttribute('data-lc-tab') === name;
      btn.classList.toggle('is-active', on);
      btn.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    document.querySelectorAll('[data-lc-pane]').forEach(function (pane) {
      pane.hidden = pane.getAttribute('data-lc-pane') !== name;
    });
    var isOps = name === 'chat' || name === 'embed';
    if (settingsPanes) settingsPanes.hidden = isOps;
    if (opsPanes) opsPanes.hidden = !isOps;
    if (saveBtn) saveBtn.classList.toggle('d-none', isOps);
    try {
      var url = new URL(window.location.href);
      url.searchParams.set('tab', name);
      window.history.replaceState({}, '', url.toString());
    } catch (_) { /* ignore */ }
  }

  document.querySelectorAll('[data-lc-tab]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      showTab(btn.getAttribute('data-lc-tab'));
    });
  });

  var initialTab = root.getAttribute('data-initial-tab') || 'general';
  if (['general', 'frontend', 'chat', 'embed'].indexOf(initialTab) === -1) initialTab = 'general';
  showTab(initialTab);

  var descEl = document.getElementById('lc-left-description');
  var charNum = document.getElementById('lc-char-num');
  var charWrap = document.getElementById('lc-char-count');
  if (descEl && charNum) {
    function updateCount() {
      var n = (descEl.value || '').length;
      charNum.textContent = String(n);
      if (charWrap) charWrap.classList.toggle('warn', n > 500);
    }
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
    if (url && ytPreview && ytIframe) {
      ytIframe.src = url;
      ytPreview.classList.add('is-on');
    } else if (ytPreview) {
      ytPreview.classList.remove('is-on');
      if (ytIframe) ytIframe.src = '';
    }
  }
  var testBtn = document.getElementById('lc-test-embed-btn');
  if (testBtn) testBtn.addEventListener('click', showPreview);
  if (ytInput) {
    ytInput.addEventListener('blur', showPreview);
    if (ytInput.value) showPreview();
  }

  var isLiveInput = document.getElementById('lc-is-live');
  function paintStatus(on) {
    document.querySelectorAll('[data-lc-status]').forEach(function (el) {
      el.classList.toggle('is-live', on);
      el.classList.toggle('is-offline', !on);
      var label = el.querySelector('[data-lc-status-label]');
      if (label) label.textContent = on ? 'Live' : 'Offline';
    });
  }
  if (isLiveInput) {
    isLiveInput.addEventListener('change', function () {
      paintStatus(isLiveInput.checked);
    });
  }

  var csrfMeta = document.querySelector('meta[name="csrf-token"]');
  var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
  if (typeof axios !== 'undefined') {
    if (csrf) axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';
  }

  function esc(s) {
    var d = document.createElement('div');
    d.textContent = s == null ? '' : String(s);
    return d.innerHTML;
  }

  function escAttr(s) {
    return esc(s).replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function fmtStat(n) {
    n = Number(n) || 0;
    try {
      return n.toLocaleString();
    } catch (_) {
      return String(n);
    }
  }

  function updateStats(stats) {
    if (!stats) return;
    document.querySelectorAll('[data-lc-stat]').forEach(function (el) {
      var key = el.getAttribute('data-lc-stat');
      if (Object.prototype.hasOwnProperty.call(stats, key)) {
        el.textContent = fmtStat(stats[key]);
      }
    });
  }

  var queueUrl = root.getAttribute('data-queue-url') || '';
  var bulkDeleteUrl = root.getAttribute('data-bulk-delete-url') || '';
  var clearUrl = root.getAttribute('data-clear-url') || '';
  var pinTpl = root.getAttribute('data-pin-url-template') || '';
  var approveTpl = root.getAttribute('data-approve-url-template') || '';
  var deleteTpl = root.getAttribute('data-delete-url-template') || '';
  var queueBody = document.getElementById('lc-queue-body');
  var queueCount = document.getElementById('lc-queue-count');
  var queueLive = document.getElementById('lc-queue-live');
  var selectAll = document.getElementById('lc-select-all');
  var bulkForm = document.getElementById('lc-bulk-delete-form');
  var bulkBtn = document.getElementById('lc-bulk-delete-btn');
  var searchInput = document.getElementById('lc-msg-search');
  var filterState = 'all';
  var queueFingerprint = '';
  var queueBusy = false;
  var actionBusy = false;
  var selectedIds = {};

  function actionUrl(tpl, id) {
    return (tpl || '').replace('__ID__', encodeURIComponent(String(id)));
  }

  function checkedIds() {
    var ids = [];
    document.querySelectorAll('.lc-msg-cb:checked').forEach(function (cb) {
      if (cb.value) ids.push(String(cb.value));
    });
    return ids;
  }

  function rememberChecked() {
    selectedIds = {};
    checkedIds().forEach(function (id) { selectedIds[id] = true; });
  }

  function updateBulk() {
    var ids = checkedIds();
    var boxes = document.querySelectorAll('.lc-msg-cb');
    if (bulkBtn) bulkBtn.disabled = ids.length === 0;
    if (selectAll) {
      selectAll.checked = boxes.length > 0 && ids.length === boxes.length;
      selectAll.indeterminate = ids.length > 0 && ids.length < boxes.length;
    }
  }

  function applyMsgFilters() {
    var q = ((searchInput && searchInput.value) || '').toLowerCase().trim();
    var visible = 0;
    document.querySelectorAll('.lc-msg-row').forEach(function (row) {
      var text = ((row.getAttribute('data-msg-text') || '') + ' ' + (row.getAttribute('data-msg-user') || '')).toLowerCase();
      var pinned = row.getAttribute('data-pinned') === '1';
      var hidden = row.getAttribute('data-approved') === '0';
      var matchFilter = filterState === 'all'
        || (filterState === 'pinned' && pinned)
        || (filterState === 'hidden' && hidden)
        || (filterState === 'visible' && !hidden);
      var matchSearch = !q || text.indexOf(q) !== -1;
      var show = matchFilter && matchSearch;
      row.hidden = !show;
      if (show) visible += 1;
    });
    if (queueCount) {
      var totalRows = document.querySelectorAll('.lc-msg-row').length;
      queueCount.textContent = visible === totalRows
        ? (totalRows + ' shown')
        : (visible + ' of ' + totalRows);
    }
    updateBulk();
  }

  function renderQueueRows(messages) {
    if (!queueBody) return;
    rememberChecked();
    if (!messages || messages.length === 0) {
      queueBody.innerHTML = '<tr><td colspan="6"><div class="lc-empty"><i class="bi bi-chat" aria-hidden="true"></i> No messages yet.</div></td></tr>';
      if (selectAll) {
        selectAll.checked = false;
        selectAll.indeterminate = false;
      }
      updateBulk();
      if (queueCount) queueCount.textContent = '0 shown';
      return;
    }
    var html = messages.map(function (m) {
      var id = String(m.id);
      var pinned = !!m.is_pinned;
      var approved = !!m.is_approved;
      var checked = selectedIds[id] ? ' checked' : '';
      var rowClass = 'lc-msg-row'
        + (approved ? '' : ' is-hidden-row')
        + (m.is_host ? ' host-msg' : '');
      var badges = '';
      if (pinned) badges += '<span class="lc-badge is-pinned">Pinned</span> ';
      if (!approved) badges += '<span class="lc-badge is-hidden">Hidden</span>';
      return ''
        + '<tr class="' + rowClass + '" data-msg-id="' + escAttr(id) + '"'
        + ' data-msg-text="' + escAttr(m.message_search || m.message || '') + '"'
        + ' data-msg-user="' + escAttr(m.user_name || '') + '"'
        + ' data-pinned="' + (pinned ? '1' : '0') + '"'
        + ' data-approved="' + (approved ? '1' : '0') + '">'
        + '<td><input type="checkbox" class="form-check-input lc-msg-cb" value="' + escAttr(id) + '" aria-label="Select message"' + checked + '></td>'
        + '<td class="text-nowrap small">' + esc(m.created_at || '') + '</td>'
        + '<td class="small">' + esc(m.user_name || '—') + '</td>'
        + '<td class="msg-text small">' + esc(m.message_short || m.message || '') + '</td>'
        + '<td>' + badges + '</td>'
        + '<td><div class="lc-actions">'
        + '<button type="button" class="lc-btn lc-btn-solid lc-btn-icon" data-lc-action="pin" data-id="' + escAttr(id) + '" title="' + (pinned ? 'Unpin' : 'Pin') + '" aria-label="' + (pinned ? 'Unpin' : 'Pin') + '">'
        + '<i class="bi bi-' + (pinned ? 'pin-angle-fill' : 'pin-angle') + '" aria-hidden="true"></i></button>'
        + '<button type="button" class="lc-btn lc-btn-solid lc-btn-icon" data-lc-action="approve" data-id="' + escAttr(id) + '" title="' + (approved ? 'Hide' : 'Approve') + '" aria-label="' + (approved ? 'Hide' : 'Approve') + '">'
        + '<i class="bi bi-' + (approved ? 'eye-slash' : 'eye') + '" aria-hidden="true"></i></button>'
        + '<button type="button" class="lc-btn lc-btn-danger lc-btn-icon" data-lc-action="delete" data-id="' + escAttr(id) + '" title="Delete" aria-label="Delete">'
        + '<i class="bi bi-trash" aria-hidden="true"></i></button>'
        + '</div></td></tr>';
    }).join('');
    queueBody.innerHTML = html;
    applyMsgFilters();
  }

  function pollQueue(force) {
    if (!queueUrl || typeof axios === 'undefined' || queueBusy) return;
    queueBusy = true;
    axios.get(queueUrl)
      .then(function (res) {
        var payload = (res.data && res.data.data) || {};
        var fp = payload.fingerprint || '';
        if (payload.stats) updateStats(payload.stats);
        if (force || fp !== queueFingerprint) {
          queueFingerprint = fp;
          renderQueueRows(payload.messages || []);
        }
        if (queueLive) queueLive.textContent = 'Live';
      })
      .catch(function () {
        if (queueLive) queueLive.textContent = 'Retrying';
      })
      .finally(function () {
        queueBusy = false;
      });
  }

  function refreshLivePreview() {
    lastId = 0;
    if (messagesEl) {
      messagesEl.querySelectorAll('.lc-admin-msg').forEach(function (n) { n.remove(); });
      if (emptyEl) {
        emptyEl.textContent = 'Loading…';
        emptyEl.classList.remove('d-none');
      }
    }
    fetchMessages();
  }

  function afterModeration(res) {
    var payload = (res && res.data && res.data.data) || {};
    if (payload.stats) updateStats(payload.stats);
    if (res && res.data && res.data.message) toast('success', res.data.message);
    pollQueue(true);
    refreshLivePreview();
  }

  function moderationError(err) {
    var msg = 'Action failed';
    if (err && err.response && err.response.data && err.response.data.message) {
      msg = err.response.data.message;
    }
    toast('error', msg);
  }

  function runAction(method, url, body) {
    if (!url || typeof axios === 'undefined' || actionBusy) return Promise.resolve();
    actionBusy = true;
    var req = method === 'delete'
      ? axios.delete(url, { data: body || {} })
      : axios.post(url, body || {});
    return req
      .then(afterModeration)
      .catch(moderationError)
      .finally(function () { actionBusy = false; });
  }

  if (queueBody) {
    queueBody.addEventListener('change', function (e) {
      var t = e.target;
      if (t && t.classList && t.classList.contains('lc-msg-cb')) updateBulk();
    });
    queueBody.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-lc-action]');
      if (!btn || !queueBody.contains(btn)) return;
      var action = btn.getAttribute('data-lc-action');
      var id = btn.getAttribute('data-id');
      if (!action || !id) return;
      if (action === 'pin') {
        runAction('post', actionUrl(pinTpl, id));
        return;
      }
      if (action === 'approve') {
        runAction('post', actionUrl(approveTpl, id));
        return;
      }
      if (action === 'delete') {
        confirmAction({
          title: 'Delete message',
          text: 'Delete this message?',
          danger: true,
          confirmText: 'Delete',
        }).then(function (ok) {
          if (!ok) return;
          runAction('delete', actionUrl(deleteTpl, id));
        });
      }
    });
  }

  if (selectAll) {
    selectAll.addEventListener('change', function () {
      document.querySelectorAll('.lc-msg-cb').forEach(function (cb) {
        cb.checked = selectAll.checked;
      });
      updateBulk();
    });
  }

  if (bulkForm) {
    bulkForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var ids = checkedIds();
      if (!ids.length) return;
      confirmAction({
        title: 'Delete selected?',
        text: 'Delete ' + ids.length + ' selected message(s)? This cannot be undone.',
        danger: true,
        confirmText: 'Delete',
      }).then(function (ok) {
        if (!ok) return;
        runAction('post', bulkDeleteUrl, { ids: ids });
      });
    });
  }

  var clearForm = document.getElementById('lc-clear-form');
  if (clearForm) {
    clearForm.addEventListener('submit', function (e) {
      e.preventDefault();
      confirmAction({
        title: clearForm.getAttribute('data-lc-confirm-title') || 'Clear chat',
        text: clearForm.getAttribute('data-lc-confirm') || '',
        danger: true,
        confirmText: clearForm.getAttribute('data-lc-confirm-btn') || 'Clear all',
      }).then(function (ok) {
        if (!ok) return;
        runAction('post', clearUrl || clearForm.getAttribute('action'));
      });
    });
  }

  document.querySelectorAll('form[data-lc-confirm]:not([data-lc-ajax-clear])').forEach(function (form) {
    if (form === bulkForm || form === clearForm) return;
    form.addEventListener('submit', function (e) {
      if (form.getAttribute('data-lc-confirmed') === '1') {
        form.removeAttribute('data-lc-confirmed');
        return;
      }
      e.preventDefault();
      confirmAction({
        title: form.getAttribute('data-lc-confirm-title') || 'Confirm',
        text: form.getAttribute('data-lc-confirm') || '',
        danger: form.getAttribute('data-lc-danger') === '1',
        confirmText: form.getAttribute('data-lc-confirm-btn') || 'Confirm',
      }).then(function (ok) {
        if (!ok) return;
        form.setAttribute('data-lc-confirmed', '1');
        form.submit();
      });
    });
  });

  if (searchInput) searchInput.addEventListener('input', applyMsgFilters);
  document.querySelectorAll('[data-lc-filter]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterState = btn.getAttribute('data-lc-filter') || 'all';
      document.querySelectorAll('[data-lc-filter]').forEach(function (b) {
        b.classList.toggle('is-active', b === btn);
      });
      applyMsgFilters();
    });
  });

  if (queueUrl) {
    pollQueue(true);
    setInterval(function () { pollQueue(false); }, 4000);
  }

  var messagesEl = document.getElementById('lc-admin-messages');
  var emptyEl = document.getElementById('lc-admin-empty');
  var inputEl = document.getElementById('lc-admin-msg-input');
  var sendBtn = document.getElementById('lc-admin-msg-send');
  var lastId = 0;
  var storeUrl = root.getAttribute('data-store-url') || '';
  var messagesUrl = root.getAttribute('data-messages-url') || '';
  var adminName = root.getAttribute('data-admin-name') || 'Admin';

  function render(list, append) {
    if (!messagesEl) return;
    function alreadyRendered(id) {
      return messagesEl.querySelector('.lc-admin-msg[data-id="' + id + '"]') !== null;
    }
    function dedupeById(arr) {
      var byId = {};
      arr.forEach(function (m) { byId[m.id] = m; });
      return Object.keys(byId).map(function (k) { return byId[k]; });
    }
    if (!append && (!list || list.length === 0)) {
      if (emptyEl) {
        emptyEl.textContent = 'No messages yet.';
        emptyEl.classList.remove('d-none');
      }
      messagesEl.querySelectorAll('.lc-admin-msg').forEach(function (n) { n.remove(); });
      return;
    }
    if (!append) {
      messagesEl.querySelectorAll('.lc-admin-msg').forEach(function (n) { n.remove(); });
      if (emptyEl) emptyEl.classList.add('d-none');
      list = dedupeById(list);
      var pinned = list.filter(function (m) { return m.is_pinned; });
      var normal = list.filter(function (m) { return !m.is_pinned; });
      pinned.concat(normal).forEach(function (m) {
        var div = document.createElement('div');
        div.className = 'lc-admin-msg' + (m.is_pinned ? ' pinned' : '');
        div.setAttribute('data-id', m.id);
        div.innerHTML = '<span class="user">' + esc(m.user_name || 'User') + '</span><span class="time">' + esc(m.created_at) + '</span><span class="text">' + esc(m.message) + '</span>';
        messagesEl.appendChild(div);
      });
    } else if (list && list.length > 0) {
      var toAppend = list.filter(function (m) { return !alreadyRendered(m.id); });
      if (toAppend.length === 0) return;
      if (emptyEl) emptyEl.classList.add('d-none');
      toAppend.forEach(function (m) {
        var div = document.createElement('div');
        div.className = 'lc-admin-msg' + (m.is_pinned ? ' pinned' : '');
        div.setAttribute('data-id', m.id);
        div.innerHTML = '<span class="user">' + esc(m.user_name || 'User') + '</span><span class="time">' + esc(m.created_at) + '</span><span class="text">' + esc(m.message) + '</span>';
        messagesEl.appendChild(div);
      });
    }
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  var fetchInProgress = false;
  var previewFingerprint = '';
  function fetchMessages() {
    if (!messagesEl || fetchInProgress || !messagesUrl) return;
    fetchInProgress = true;
    fetch(messagesUrl + '?full=1', { headers: { Accept: 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        var list = data.messages || [];
        var fp = data.fingerprint || list.map(function (m) {
          return String(m.id) + ':' + (m.is_pinned ? '1' : '0');
        }).join('|');
        if (fp === previewFingerprint && lastId > 0) return;
        previewFingerprint = fp;
        if (list.length > 0) {
          var maxId = Math.max.apply(null, list.map(function (m) { return Number(m.id) || 0; }));
          if (maxId > lastId) lastId = maxId;
          render(list, false);
        } else {
          lastId = 0;
          render([], false);
        }
      })
      .catch(function () {
        if (lastId === 0 && emptyEl) emptyEl.textContent = 'Could not load messages.';
      })
      .finally(function () {
        fetchInProgress = false;
      });
  }

  if (sendBtn && inputEl && storeUrl) {
    function doSend() {
      var msg = (inputEl.value || '').trim();
      if (!msg || sendBtn.disabled) return;
      sendBtn.disabled = true;
      var fd = new FormData();
      fd.append('_token', csrf);
      fd.append('user_name', adminName);
      fd.append('message', msg);
      fetch(storeUrl, {
        method: 'POST',
        body: fd,
        headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data.ok) {
            inputEl.value = '';
            fetchMessages();
            pollQueue(true);
            toast('success', 'Message sent');
          } else {
            toast('error', (data && data.message) || 'Send failed');
          }
        })
        .catch(function () { toast('error', 'Send failed'); })
        .finally(function () { sendBtn.disabled = false; });
    }
    sendBtn.addEventListener('click', doSend);
    inputEl.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        doSend();
      }
    });
  }

  if (messagesEl) {
    fetchMessages();
    setInterval(fetchMessages, 4000);
  }

  var embedWidthInput = document.getElementById('lc-embed-width');
  var embedHeightInput = document.getElementById('lc-embed-height');
  var embedThemeSelect = document.getElementById('lc-embed-theme');
  var embedCodeEl = document.getElementById('lc-embed-code');
  var embedCopyBtn = document.getElementById('lc-embed-copy');
  var embedBaseUrl = root.getAttribute('data-embed-base') || '';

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
    embedCodeEl.value = '<iframe src="' + url + '" title="Live Chat" width="' + w + '" height="' + h + '" style="border: 2px solid ' + borderColor + '; border-radius: 12px; max-width: 100%;"></iframe>';
  }

  if (embedWidthInput) embedWidthInput.addEventListener('change', updateEmbedCode);
  if (embedHeightInput) embedHeightInput.addEventListener('change', updateEmbedCode);
  if (embedThemeSelect) embedThemeSelect.addEventListener('change', updateEmbedCode);
  if (embedCodeEl) updateEmbedCode();

  if (embedCopyBtn && embedCodeEl) {
    embedCopyBtn.addEventListener('click', function () {
      var code = embedCodeEl.value || '';
      if (!code) return;
      function done() {
        toast('success', 'Embed code copied');
        embedCopyBtn.innerHTML = '<i class="bi bi-check2" aria-hidden="true"></i> Copied';
        setTimeout(function () {
          embedCopyBtn.innerHTML = '<i class="bi bi-clipboard" aria-hidden="true"></i> Copy code';
        }, 1200);
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(done).catch(function () {
          try {
            embedCodeEl.select();
            document.execCommand('copy');
            done();
          } catch (e) {
            toast('error', 'Copy failed');
          }
        });
      } else {
        try {
          embedCodeEl.select();
          document.execCommand('copy');
          done();
        } catch (e) {
          toast('error', 'Copy failed');
        }
      }
    });
  }
})();
