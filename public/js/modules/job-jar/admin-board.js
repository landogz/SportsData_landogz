(function () {
  'use strict';

  function toast(icon, title) {
    if (window.Swal) {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: icon,
        title: title,
        showConfirmButton: false,
        timer: 2600,
      });
      return;
    }
    console.log('[' + icon + ']', title);
  }

  function errMsg(err) {
    var d = err && err.response && err.response.data;
    if (d && d.message) return d.message;
    if (err && err.message) return err.message;
    return 'Something went wrong.';
  }

  function esc(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  var root = document.getElementById('jj-root');
  if (!root || !window.axios) return;

  var cfg = window.JobJarConfig || {};
  axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrfToken || root.getAttribute('data-csrf') || '';
  axios.defaults.headers.common['Accept'] = 'application/json';

  var state = {
    projects: [],
    aiEnabled: false,
    mlbThrough: null,
    draftTicket: null,
    threadId: null,
    messages: [],
  };

  var els = {
    ai: root.querySelector('[data-jj-ai]'),
    mlb: root.querySelector('[data-jj-mlb]'),
    project: root.querySelector('[data-jj-project]'),
    napkin: root.querySelector('[data-jj-napkin]'),
    draft: root.querySelector('[data-jj-draft]'),
    draftBody: root.querySelector('[data-jj-draft-body]'),
    chatLog: root.querySelector('[data-jj-chat-log]'),
    chatBody: root.querySelector('[data-jj-chat-body]'),
    newTitle: root.querySelector('[data-jj-new-title]'),
    newSummary: root.querySelector('[data-jj-new-summary]'),
  };

  function allPlans() {
    var out = [];
    (state.projects || []).forEach(function (p) {
      (p.plans || []).forEach(function (plan) {
        out.push(Object.assign({ project_title: p.title }, plan));
      });
    });
    return out;
  }

  function plansByLane(lane) {
    return allPlans()
      .filter(function (p) {
        return (p.lane || 'wish_list') === lane && (p.status || 'open') !== 'archived';
      })
      .sort(function (a, b) {
        return (a.priority || 3) - (b.priority || 3);
      });
  }

  function renderProjectsSelect() {
    if (!els.project) return;
    var html = '';
    (state.projects || []).forEach(function (p) {
      html += '<option value="' + esc(p.id) + '">' + esc(p.title) + '</option>';
    });
    els.project.innerHTML = html || '<option value="">(no projects)</option>';
  }

  function renderLanes() {
    ['daily', 'active', 'wish_list'].forEach(function (lane) {
      var body = root.querySelector('[data-jj-lane-body="' + lane + '"]');
      var count = root.querySelector('[data-jj-count="' + lane + '"]');
      var plans = plansByLane(lane);
      if (count) count.textContent = String(plans.length);
      if (!body) return;
      if (!plans.length) {
        body.innerHTML = '<p class="jj-empty">Empty — submit a napkin or move a plan here.</p>';
        return;
      }
      body.innerHTML = plans
        .map(function (p) {
          var pClass = 'jj-pill is-p' + Math.min(3, Math.max(1, p.priority || 3));
          return (
            '<article class="jj-plan" data-plan-id="' +
            esc(p.id) +
            '">' +
            '<p class="jj-plan-title">' +
            esc(p.title) +
            '</p>' +
            '<div class="jj-plan-meta">' +
            '<span class="' +
            pClass +
            '">P' +
            esc(p.priority) +
            '</span>' +
            '<span class="jj-pill">' +
            esc(p.owner || 'magic') +
            '</span>' +
            (p.target_date ? '<span class="jj-pill">' + esc(p.target_date) + '</span>' : '') +
            '</div>' +
            '<p class="jj-plan-def">' +
            esc(p.definition || p.goals || p.napkin_text || '') +
            '</p>' +
            '<div class="jj-plan-actions">' +
            '<select class="jj-btn" data-jj-move style="min-width:7rem;padding:.25rem .5rem">' +
            '<option value="">Move…</option>' +
            '<option value="daily"' +
            (lane === 'daily' ? ' disabled' : '') +
            '>Daily</option>' +
            '<option value="active"' +
            (lane === 'active' ? ' disabled' : '') +
            '>Active</option>' +
            '<option value="wish_list"' +
            (lane === 'wish_list' ? ' disabled' : '') +
            '>Wish List</option>' +
            '</select>' +
            '<button type="button" class="jj-btn jj-btn-danger" data-jj-done>Done</button>' +
            '</div>' +
            '</article>'
          );
        })
        .join('');
    });
  }

  function renderChat() {
    if (!els.chatLog) return;
    if (!state.messages.length) {
      els.chatLog.innerHTML = '<p class="jj-empty">Say hello — Claude will play to Coach.</p>';
      return;
    }
    els.chatLog.innerHTML = state.messages
      .map(function (m) {
        var role = m.role === 'assistant' ? 'assistant' : 'user';
        return (
          '<div class="jj-msg is-' +
          role +
          '"><div class="jj-msg-role">' +
          (role === 'assistant' ? 'Claude' : 'You') +
          '</div>' +
          esc(m.body) +
          '</div>'
        );
      })
      .join('');
    els.chatLog.scrollTop = els.chatLog.scrollHeight;
  }

  function renderMeta() {
    if (els.ai) {
      els.ai.textContent = state.aiEnabled ? 'Claude AI on' : 'Claude AI off (key?)';
      els.ai.classList.toggle('is-off', !state.aiEnabled);
    }
    if (els.mlb) {
      els.mlb.textContent = state.mlbThrough
        ? 'MLB Daily through ' + state.mlbThrough
        : '';
    }
  }

  function loadBoard() {
    return axios
      .get(cfg.boardUrl + '/')
      .then(function (res) {
        var data = (res.data && res.data.data) || {};
        state.projects = data.projects || [];
        state.aiEnabled = !!data.ai_enabled;
        state.mlbThrough = data.mlb_daily_through || null;
        renderMeta();
        renderProjectsSelect();
        renderLanes();
        toast('success', res.data.message || 'Board loaded');
      })
      .catch(function (err) {
        toast('error', errMsg(err));
      });
  }

  function loadThread() {
    var projectId = els.project && els.project.value ? els.project.value : null;
    return axios
      .get(cfg.boardUrl + '/thread', { params: { project_id: projectId || undefined } })
      .then(function (res) {
        var data = (res.data && res.data.data) || {};
        state.threadId = data.id || null;
        state.messages = data.messages || [];
        renderChat();
      })
      .catch(function (err) {
        toast('error', errMsg(err));
      });
  }

  root.addEventListener('click', function (e) {
    var t = e.target;
    if (!t) return;

    if (t.matches('[data-jj-refresh]')) {
      loadBoard().then(loadThread);
      return;
    }

    if (t.matches('[data-jj-define]')) {
      var napkin = (els.napkin && els.napkin.value || '').trim();
      if (!napkin) {
        toast('error', 'Write a napkin first.');
        return;
      }
      t.disabled = true;
      axios
        .post(cfg.boardUrl + '/tickets/define', {
          napkin_text: napkin,
          project_id: els.project && els.project.value ? els.project.value : null,
        })
        .then(function (res) {
          var data = (res.data && res.data.data) || {};
          state.draftTicket = data.ticket || null;
          if (els.draft && els.draftBody) {
            els.draft.classList.remove('d-none');
            els.draftBody.textContent = data.reply || JSON.stringify(data.ticket && data.ticket.claude_definition, null, 2);
          }
          toast('success', res.data.message || 'Defined');
        })
        .catch(function (err) {
          toast('error', errMsg(err));
        })
        .finally(function () {
          t.disabled = false;
        });
      return;
    }

    if (t.matches('[data-jj-accept]')) {
      if (!state.draftTicket || !state.draftTicket.id) {
        toast('error', 'Define a ticket first.');
        return;
      }
      t.disabled = true;
      axios
        .post(cfg.boardUrl + '/tickets/' + state.draftTicket.id + '/accept', {
          project_id: els.project && els.project.value ? els.project.value : null,
        })
        .then(function (res) {
          toast('success', res.data.message || 'Saved');
          state.draftTicket = null;
          if (els.draft) els.draft.classList.add('d-none');
          if (els.napkin) els.napkin.value = '';
          return loadBoard();
        })
        .catch(function (err) {
          toast('error', errMsg(err));
        })
        .finally(function () {
          t.disabled = false;
        });
      return;
    }

    if (t.matches('[data-jj-draft-clear]')) {
      state.draftTicket = null;
      if (els.draft) els.draft.classList.add('d-none');
      return;
    }

    if (t.matches('[data-jj-new-project]')) {
      var title = (els.newTitle && els.newTitle.value || '').trim();
      if (!title) {
        toast('error', 'Project title required.');
        return;
      }
      t.disabled = true;
      axios
        .post(cfg.boardUrl + '/projects', {
          title: title,
          summary: els.newSummary ? els.newSummary.value : '',
        })
        .then(function (res) {
          toast('success', res.data.message || 'Project saved');
          if (els.newTitle) els.newTitle.value = '';
          if (els.newSummary) els.newSummary.value = '';
          return loadBoard();
        })
        .catch(function (err) {
          toast('error', errMsg(err));
        })
        .finally(function () {
          t.disabled = false;
        });
      return;
    }

    if (t.matches('[data-jj-chat-send]')) {
      var body = (els.chatBody && els.chatBody.value || '').trim();
      if (!body) {
        toast('error', 'Type a message.');
        return;
      }
      t.disabled = true;
      axios
        .post(cfg.boardUrl + '/messages', {
          project_id: els.project && els.project.value ? els.project.value : null,
          thread_id: state.threadId,
          body: body,
        })
        .then(function (res) {
          var data = (res.data && res.data.data) || {};
          state.threadId = data.thread_id || state.threadId;
          if (data.user_message) state.messages.push(data.user_message);
          if (data.assistant_message) state.messages.push(data.assistant_message);
          if (els.chatBody) els.chatBody.value = '';
          renderChat();
          toast('success', res.data.message || 'Sent');
        })
        .catch(function (err) {
          toast('error', errMsg(err));
        })
        .finally(function () {
          t.disabled = false;
        });
      return;
    }

    if (t.matches('[data-jj-done]')) {
      var card = t.closest('[data-plan-id]');
      var id = card && card.getAttribute('data-plan-id');
      if (!id || !window.Swal) {
        if (id) {
          axios.put(cfg.boardUrl + '/plans/' + id, { status: 'done' }).then(loadBoard);
        }
        return;
      }
      Swal.fire({
        icon: 'question',
        title: 'Mark done?',
        showCancelButton: true,
        confirmButtonText: 'Done',
      }).then(function (r) {
        if (!r.isConfirmed) return;
        axios
          .put(cfg.boardUrl + '/plans/' + id, { status: 'done' })
          .then(function (res) {
            toast('success', res.data.message || 'Updated');
            return loadBoard();
          })
          .catch(function (err) {
            toast('error', errMsg(err));
          });
      });
    }
  });

  root.addEventListener('change', function (e) {
    var t = e.target;
    if (!t || !t.matches('[data-jj-move]')) return;
    var lane = t.value;
    if (!lane) return;
    var card = t.closest('[data-plan-id]');
    var id = card && card.getAttribute('data-plan-id');
    if (!id) return;
    axios
      .put(cfg.boardUrl + '/plans/' + id, { lane: lane })
      .then(function (res) {
        toast('success', res.data.message || 'Moved');
        return loadBoard();
      })
      .catch(function (err) {
        toast('error', errMsg(err));
        t.value = '';
      });
  });

  if (els.project) {
    els.project.addEventListener('change', function () {
      loadThread();
    });
  }

  loadBoard().then(loadThread);
})();
