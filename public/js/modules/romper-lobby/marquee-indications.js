(function () {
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

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function toFriday(dateStr) {
    var d = dateStr ? new Date(dateStr + 'T12:00:00') : new Date();
    // JS: 0=Sun … 5=Fri. Snap back to Friday.
    var day = d.getDay();
    var back = (day - 5 + 7) % 7;
    d.setDate(d.getDate() - back);
    var yyyy = d.getFullYear();
    var mm = String(d.getMonth() + 1).padStart(2, '0');
    var dd = String(d.getDate()).padStart(2, '0');
    return yyyy + '-' + mm + '-' + dd;
  }

  function init() {
    var root = document.getElementById('rmi-root');
    if (!root || typeof axios === 'undefined') return;

    var cfg = window.rmiIndicationsConfig || {};
    var baseUrl = cfg.baseUrl || '/api/v1/romper-lobby/marquee-indications';
    var weekInput = root.querySelector('[data-rmi-week]');
    var weekLabel = root.querySelector('[data-rmi-week-label]');
    var tbody = root.querySelector('[data-rmi-tbody]');
    var btnRefresh = root.querySelector('[data-rmi-refresh]');
    var btnAdd = root.querySelector('[data-rmi-add]');
    var modal = document.getElementById('rmi-modal');
    var form = document.querySelector('[data-rmi-form]');
    var uuidInput = form ? form.querySelector('[data-rmi-uuid]') : null;
    var titleEl = document.getElementById('rmi-modal-title');
    var btnCancel = document.querySelector('[data-rmi-cancel]');

    var state = { weekStart: '', rows: [], kpis: {}, busy: false };

    if (weekInput) weekInput.value = toFriday(null);

    function setBusy(busy) {
      state.busy = busy;
      [weekInput, btnRefresh, btnAdd].forEach(function (el) {
        if (el) el.disabled = !!busy;
      });
    }

    function kpiTone(el, value) {
      if (!el) return;
      el.classList.remove('is-win', 'is-loss');
      if (value > 0) el.classList.add('is-win');
      if (value < 0) el.classList.add('is-loss');
    }

    function renderKpis(kpis) {
      kpis = kpis || {};
      var map = {
        risk: kpis.risk_display || '—',
        roi: kpis.roi_display || '—',
        potential: kpis.potential_display || '—',
        actual: kpis.actual_display || '—',
      };
      Object.keys(map).forEach(function (key) {
        var el = root.querySelector('[data-rmi-kpi="' + key + '"]');
        if (!el) return;
        el.textContent = map[key];
        if (key === 'roi') kpiTone(el, Number(kpis.roi || 0));
        if (key === 'actual') kpiTone(el, Number(kpis.actual || 0));
      });
    }

    function actualCell(row) {
      if (row.actual_note) return escapeHtml(row.actual_note);
      if (row.actual == null || row.actual === '') return '—';
      return String(row.actual);
    }

    function renderRows(rows) {
      if (!tbody) return;
      if (!rows || !rows.length) {
        tbody.innerHTML = '<tr><td colspan="8" class="rmh-selected-empty">No picks for this week yet.</td></tr>';
        return;
      }
      tbody.innerHTML = rows.map(function (row) {
        return (
          '<tr data-rmi-row="' + escapeHtml(row.uuid) + '">' +
            '<td>' + escapeHtml(row.game_date) + '</td>' +
            '<td>' + escapeHtml(row.slot) + '</td>' +
            '<td>' + escapeHtml(row.capper || '') + '</td>' +
            '<td>' + escapeHtml(row.play || '') + '</td>' +
            '<td class="rmi-mono">' + escapeHtml(row.risk) + '</td>' +
            '<td class="rmi-mono">' + escapeHtml(row.potential) + '</td>' +
            '<td class="rmi-mono">' + actualCell(row) + '</td>' +
            '<td class="rmi-actions-cell">' +
              '<button type="button" class="rmi-link-btn" data-rmi-edit="' + escapeHtml(row.uuid) + '">Edit</button>' +
              '<button type="button" class="rmi-link-btn is-danger" data-rmi-del="' + escapeHtml(row.uuid) + '">Delete</button>' +
            '</td>' +
          '</tr>'
        );
      }).join('');
    }

    function applyBoard(board) {
      if (!board) return;
      state.weekStart = board.week_start || state.weekStart;
      state.rows = board.rows || [];
      state.kpis = board.kpis || {};
      if (weekInput && board.week_start) weekInput.value = board.week_start;
      if (weekLabel) {
        weekLabel.innerHTML =
          'Week: <strong>' + escapeHtml(board.week_label || '—') + '</strong> · ' +
          '<strong>' + (state.kpis.pick_count || 0) + '</strong> picks';
      }
      renderKpis(state.kpis);
      renderRows(state.rows);
    }

    function load() {
      setBusy(true);
      var week = weekInput ? toFriday(weekInput.value) : toFriday(null);
      if (weekInput) weekInput.value = week;
      return axios.get(baseUrl, {
        params: { week_start: week },
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      }).then(function (res) {
        if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Load failed');
        applyBoard(res.data.data || {});
      }).catch(function (err) {
        var msg = (err.response && err.response.data && err.response.data.message) || err.message || 'Unable to load';
        toast('error', msg);
        if (tbody) tbody.innerHTML = '<tr><td colspan="8" class="rmh-selected-empty">' + escapeHtml(msg) + '</td></tr>';
      }).finally(function () {
        setBusy(false);
      });
    }

    function openModal(row) {
      if (!modal || !form) return;
      form.reset();
      if (uuidInput) uuidInput.value = row && row.uuid ? row.uuid : '';
      if (titleEl) titleEl.textContent = row && row.uuid ? 'Edit pick' : 'Add pick';
      var defaults = row || {
        game_date: weekInput ? weekInput.value : toFriday(null),
        slot: '1',
        risk: -110,
        potential: 100,
      };
      form.querySelectorAll('[data-rmi-field]').forEach(function (el) {
        var key = el.getAttribute('data-rmi-field');
        var val = defaults[key];
        if (val == null) el.value = '';
        else el.value = val;
      });
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
      if (!modal) return;
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
    }

    function payloadFromForm() {
      var data = {};
      form.querySelectorAll('[data-rmi-field]').forEach(function (el) {
        var key = el.getAttribute('data-rmi-field');
        var val = String(el.value || '').trim();
        if (key === 'actual' || key === 'risk' || key === 'potential') {
          data[key] = val === '' ? null : Number(val);
        } else {
          data[key] = val;
        }
      });
      if (data.actual_note) {
        // note takes precedence for non-numeric outcomes
      }
      return data;
    }

    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var uuid = uuidInput ? String(uuidInput.value || '').trim() : '';
        var payload = payloadFromForm();
        setBusy(true);
        var req = uuid
          ? axios.put(baseUrl + '/' + encodeURIComponent(uuid), payload)
          : axios.post(baseUrl, payload);
        req.then(function (res) {
          if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Save failed');
          var board = (res.data.data && res.data.data.board) || null;
          if (board) applyBoard(board);
          else load();
          closeModal();
          toast('success', res.data.message || 'Saved');
        }).catch(function (err) {
          var msg = (err.response && err.response.data && err.response.data.message) || err.message || 'Unable to save';
          toast('error', msg);
        }).finally(function () {
          setBusy(false);
        });
      });
    }

    if (tbody) {
      tbody.addEventListener('click', function (e) {
        var editBtn = e.target.closest('[data-rmi-edit]');
        if (editBtn) {
          var id = editBtn.getAttribute('data-rmi-edit');
          var row = state.rows.find(function (r) { return r.uuid === id; });
          openModal(row || { uuid: id });
          return;
        }
        var delBtn = e.target.closest('[data-rmi-del]');
        if (!delBtn) return;
        var delId = delBtn.getAttribute('data-rmi-del');
        var go = function () {
          setBusy(true);
          axios.delete(baseUrl + '/' + encodeURIComponent(delId), {
            params: { week_start: weekInput ? weekInput.value : undefined },
          }).then(function (res) {
            if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Delete failed');
            if (res.data.data && res.data.data.board) applyBoard(res.data.data.board);
            else load();
            toast('success', res.data.message || 'Deleted');
          }).catch(function (err) {
            var msg = (err.response && err.response.data && err.response.data.message) || err.message || 'Unable to delete';
            toast('error', msg);
          }).finally(function () {
            setBusy(false);
          });
        };
        if (typeof Swal !== 'undefined') {
          Swal.fire({
            title: 'Delete this pick?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#b91c1c',
          }).then(function (result) {
            if (result.isConfirmed) go();
          });
        } else if (window.confirm('Delete this pick?')) {
          go();
        }
      });
    }

    if (weekInput) {
      weekInput.addEventListener('change', function () {
        weekInput.value = toFriday(weekInput.value);
        load();
      });
    }
    if (btnRefresh) btnRefresh.addEventListener('click', load);
    if (btnAdd) btnAdd.addEventListener('click', function () { openModal(null); });
    if (btnCancel) btnCancel.addEventListener('click', closeModal);
    if (modal) {
      modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
      });
    }

    load();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
