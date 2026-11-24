/**
 * 2 Minutes Overall — /twominutes_overall
 *
 * API-driven ledger table. DataTables default sort: date DESC.
 */
(function () {
  'use strict';

  var cfg = window.twoMinutesOverallConfig || {};
  var API = cfg.apiBase || '/api/v1/twominutes-overall';
  var state = {
    payload: cfg.payload || {},
    table: null,
    busy: false,
    contextRow: null,
  };

  function $(id) {
    return document.getElementById(id);
  }

  function setBusy(on) {
    state.busy = !!on;
    document.body.classList.toggle('tmo-busy', state.busy);
  }

  function toast(icon, message) {
    if (!window.Swal) return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: message,
      showConfirmButton: false,
      timer: 2800,
      timerProgressBar: true,
    });
  }

  function errorText(err, fallback) {
    if (err && err.response && err.response.data && err.response.data.message) {
      return err.response.data.message;
    }
    return fallback || 'Something went wrong.';
  }

  function profitClass(value) {
    if (value > 0) return ' is-up';
    if (value < 0) return ' is-down';
    return '';
  }

  function escapeHtml(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function defaultSportLabel(sport) {
    return !sport || sport === 'all' ? 'Overall (all leagues)' : sport;
  }

  function seasonOptions(seasons) {
    var select = $('tmoFilterSeason');
    if (!select) return;

    var current = select.value;
    select.innerHTML = '<option value="">All seasons</option>' +
      (seasons || []).map(function (year) {
        return '<option value="' + year + '">' + year + '</option>';
      }).join('');

    if (current && seasons.indexOf(parseInt(current, 10)) !== -1) {
      select.value = current;
    }
  }

  function renderKpis(summary) {
    var host = $('tmoKpis');
    if (!host || !summary) return;

    host.innerHTML =
      '<div class="tmo-kpi">' +
        '<span class="tmo-kpi-label">Record</span>' +
        '<span class="tmo-kpi-value">' + summary.win + ' &ndash; ' + summary.loss + '</span>' +
      '</div>' +
      '<div class="tmo-kpi">' +
        '<span class="tmo-kpi-label">Profit</span>' +
        '<span class="tmo-kpi-value' + profitClass(summary.profit) + '">' + escapeHtml(summary.profit_display) + '</span>' +
      '</div>' +
      '<div class="tmo-kpi">' +
        '<span class="tmo-kpi-label">Hit rate</span>' +
        '<span class="tmo-kpi-value">' + summary.hit_rate + '%</span>' +
      '</div>' +
      '<div class="tmo-kpi">' +
        '<span class="tmo-kpi-label">Reports</span>' +
        '<span class="tmo-kpi-value">' + summary.entries + '</span>' +
      '</div>';
  }

  function renderDefaultBadge(sport) {
    var label = $('tmoDefaultLabel');
    if (label) label.textContent = defaultSportLabel(sport);
  }

  function typePillClass(type) {
    var t = String(type || 'ATS').toUpperCase();
    if (t === 'OU') return 'tmo-type-pill is-ou';
    if (t === 'SU') return 'tmo-type-pill is-su';
    return 'tmo-type-pill is-ats';
  }

  function rowHtml(entry) {
    var sportClass = entry.is_default ? ' tmo-sport-pill is-default' : ' tmo-sport-pill';
    var sportLabel = entry.sport_label + (entry.is_default ? ' · Default' : '');
    var wagerType = entry.wager_type || entry.type_label || 'ATS';

    return '<tr data-tmo-id="' + entry.id + '">' +
      '<td data-order="' + escapeHtml(entry.date || '') + '">' + escapeHtml(entry.date_label) + '</td>' +
      '<td class="tmo-num">' + entry.win + '</td>' +
      '<td class="tmo-num">' + entry.loss + '</td>' +
      '<td class="tmo-num"><span class="tmo-profit' + profitClass(entry.profit) + '">' +
        escapeHtml(entry.profit_display) + '</span></td>' +
      '<td class="tmo-sport-cell"><span class="' + sportClass.trim() + '">' + escapeHtml(sportLabel) + '</span></td>' +
      '<td><span class="' + typePillClass(wagerType) + '">' + escapeHtml(wagerType) + '</span></td>' +
      '<td class="text-end">' +
        '<div class="tmo-actions">' +
          '<button type="button" class="tmo-icon-btn" data-tmo-edit="' + entry.id + '" title="Edit" aria-label="Edit report">' +
            '<i class="bi bi-pencil-square" aria-hidden="true"></i></button>' +
          '<button type="button" class="tmo-icon-btn is-danger" data-tmo-delete="' + entry.id + '" title="Delete" aria-label="Delete report">' +
            '<i class="bi bi-trash" aria-hidden="true"></i></button>' +
        '</div>' +
      '</td>' +
    '</tr>';
  }

  function destroyTable() {
    if (state.table && window.jQuery) {
      try { state.table.destroy(); } catch (e) { /* already gone */ }
      state.table = null;
    }
  }

  function moveFilter() {
    if (!window.jQuery) return;
    var host = $('tmoFilterHost');
    if (!host) return;
    var filter = jQuery('#tmoLedgerTable_wrapper .dataTables_filter');
    if (!filter.length) return;
    host.innerHTML = '';
    host.appendChild(filter[0]);
  }

  function renderTable(entries) {
    var body = $('tmoLedgerBody');
    if (!body) return;

    destroyTable();

    if (!entries || !entries.length) {
      body.innerHTML = '<tr><td colspan="7" class="tmo-empty">No ledger reports match these filters.</td></tr>';
      return;
    }

    body.innerHTML = entries.map(rowHtml).join('');

    if (!window.jQuery || !jQuery.fn || !jQuery.fn.DataTable) return;

    state.table = jQuery('#tmoLedgerTable').DataTable({
      paging: true,
      pageLength: 50,
      lengthMenu: [[25, 50, 100, -1], [25, 50, 100, 'All']],
      info: true,
      ordering: true,
      searching: true,
      autoWidth: false,
      order: [[0, 'desc']],
      columnDefs: [
        { targets: [6], orderable: false, searchable: false },
      ],
      language: {
        search: '',
        searchPlaceholder: 'Search ledger',
        info: 'Showing _START_–_END_ of _TOTAL_ reports',
        infoEmpty: 'No reports',
        infoFiltered: '(filtered from _MAX_)',
        zeroRecords: 'No matching reports',
      },
      initComplete: function () {
        moveFilter();
      },
    });
  }

  function applyPayload(payload) {
    state.payload = payload || {};
    var filters = state.payload.filters || {};

    var sportSelect = $('tmoFilterSport');
    if (sportSelect && filters.sport) sportSelect.value = filters.sport;

    var typeSelect = $('tmoFilterType');
    if (typeSelect && filters.type) typeSelect.value = filters.type;

    seasonOptions(state.payload.seasons || []);
    var seasonSelect = $('tmoFilterSeason');
    if (seasonSelect && filters.season) seasonSelect.value = String(filters.season);

    renderDefaultBadge(state.payload.default_sport || 'all');
    renderKpis(state.payload.summary || {});
    renderTable(state.payload.entries || []);
  }

  function filterParams() {
    var sport = $('tmoFilterSport') ? $('tmoFilterSport').value : 'all';
    var type = $('tmoFilterType') ? $('tmoFilterType').value : 'all';
    var season = $('tmoFilterSeason') ? $('tmoFilterSeason').value : '';
    var params = { sport: sport, type: type || 'all' };
    if (season) params.season = season;
    return params;
  }

  function load() {
    setBusy(true);
    return axios.get(API, { params: filterParams() })
      .then(function (res) {
        if (res.data && res.data.status) {
          applyPayload(res.data.data);
        }
      })
      .catch(function (err) {
        toast('error', errorText(err, 'Could not load the ledger.'));
      })
      .then(function () { setBusy(false); });
  }

  function openAddModal() {
    var modal = $('tmoAddModal');
    var form = $('tmoAddForm');
    if (form) form.reset();
    if ($('tmoAddDate')) $('tmoAddDate').value = new Date().toISOString().slice(0, 10);
    if ($('tmoAddType')) $('tmoAddType').value = 'ATS';
    if (modal && window.bootstrap) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  function openEditModal(id) {
    setBusy(true);
    axios.get(API + '/' + id)
      .then(function (res) {
        var entry = res.data.data;
        $('tmoEditId').value = entry.id;
        $('tmoEditDate').value = entry.date || '';
        $('tmoEditSport').value = entry.sport_name || '';
        if ($('tmoEditType')) $('tmoEditType').value = entry.wager_type || 'ATS';
        $('tmoEditWin').value = entry.win;
        $('tmoEditLoss').value = entry.loss;
        $('tmoEditProfit').value = entry.profit;
        var modal = $('tmoEditModal');
        if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).show();
      })
      .catch(function (err) {
        toast('error', errorText(err, 'Could not load that report.'));
      })
      .then(function () { setBusy(false); });
  }

  function saveAdd(e) {
    e.preventDefault();
    setBusy(true);
    axios.post(API, {
      date: $('tmoAddDate').value,
      sport_name: $('tmoAddSport').value,
      wager_type: $('tmoAddType') ? $('tmoAddType').value : 'ATS',
      win: parseInt($('tmoAddWin').value, 10) || 0,
      loss: parseInt($('tmoAddLoss').value, 10) || 0,
      profit: parseInt($('tmoAddProfit').value, 10) || 0,
    })
      .then(function (res) {
        if (res.data && res.data.status) {
          toast('success', res.data.message || 'Report added.');
          var modal = $('tmoAddModal');
          if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).hide();
          return load();
        }
      })
      .catch(function (err) {
        toast('error', errorText(err, 'Could not add the report.'));
      })
      .then(function () { setBusy(false); });
  }

  function saveEdit(e) {
    e.preventDefault();
    var id = $('tmoEditId').value;
    setBusy(true);
    axios.put(API + '/' + id, {
      date: $('tmoEditDate').value,
      sport_name: $('tmoEditSport').value,
      wager_type: $('tmoEditType') ? $('tmoEditType').value : 'ATS',
      win: parseInt($('tmoEditWin').value, 10) || 0,
      loss: parseInt($('tmoEditLoss').value, 10) || 0,
      profit: parseInt($('tmoEditProfit').value, 10) || 0,
    })
      .then(function (res) {
        if (res.data && res.data.status) {
          toast('success', res.data.message || 'Report updated.');
          var modal = $('tmoEditModal');
          if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).hide();
          return load();
        }
      })
      .catch(function (err) {
        toast('error', errorText(err, 'Could not update the report.'));
      })
      .then(function () { setBusy(false); });
  }

  function deleteEntry(id) {
    Swal.fire({
      title: 'Delete this report?',
      text: 'This removes the ledger row. The audit trail keeps a record.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#2563eb',
      cancelButtonColor: '#64748b',
      confirmButtonText: 'Delete',
    }).then(function (result) {
      if (!result.isConfirmed) return;
      setBusy(true);
      axios.delete(API + '/' + id)
        .then(function (res) {
          toast('success', (res.data && res.data.message) || 'Report deleted.');
          return load();
        })
        .catch(function (err) {
          toast('error', errorText(err, 'Could not delete the report.'));
        })
        .then(function () { setBusy(false); });
    });
  }

  function openDefaultModal() {
    var sport = state.payload.default_sport || 'all';
    var radio = document.querySelector('input[name="default_sport"][value="' + sport + '"]');
    if (radio) radio.checked = true;
    var modal = $('tmoDefaultModal');
    if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).show();
  }

  function saveDefault(e) {
    e.preventDefault();
    var selected = document.querySelector('input[name="default_sport"]:checked');
    if (!selected) return;
    setBusy(true);
    axios.put(API + '/default-sport', { sport: selected.value })
      .then(function (res) {
        if (res.data && res.data.status) {
          toast('success', res.data.message || 'Default sport saved.');
          var modal = $('tmoDefaultModal');
          if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).hide();
          return load();
        }
      })
      .catch(function (err) {
        toast('error', errorText(err, 'Could not save default sport.'));
      })
      .then(function () { setBusy(false); });
  }

  function closeContextMenu() {
    var menu = document.querySelector('.tmo-context');
    if (menu) menu.remove();
  }

  function openContextMenu(x, y, id) {
    closeContextMenu();
    state.contextRow = id;
    var menu = document.createElement('div');
    menu.className = 'tmo-context';
    menu.innerHTML =
      '<button type="button" class="tmo-context-item" data-tmo-ctx="edit">Edit report</button>' +
      '<button type="button" class="tmo-context-item is-danger" data-tmo-ctx="delete">Delete report</button>';
    menu.style.left = Math.min(x, window.innerWidth - 220) + 'px';
    menu.style.top = Math.min(y, window.innerHeight - 120) + 'px';
    document.body.appendChild(menu);
  }

  function bindEvents() {
    if ($('tmoAddOpen')) $('tmoAddOpen').addEventListener('click', openAddModal);
    if ($('tmoDefaultOpen')) $('tmoDefaultOpen').addEventListener('click', openDefaultModal);
    if ($('tmoAddForm')) $('tmoAddForm').addEventListener('submit', saveAdd);
    if ($('tmoEditForm')) $('tmoEditForm').addEventListener('submit', saveEdit);
    if ($('tmoDefaultForm')) $('tmoDefaultForm').addEventListener('submit', saveDefault);

    if ($('tmoFilterSport')) {
      $('tmoFilterSport').addEventListener('change', load);
    }
    if ($('tmoFilterType')) {
      $('tmoFilterType').addEventListener('change', load);
    }
    if ($('tmoFilterSeason')) {
      $('tmoFilterSeason').addEventListener('change', load);
    }

    document.addEventListener('click', function (e) {
      var editBtn = e.target.closest ? e.target.closest('[data-tmo-edit]') : null;
      var deleteBtn = e.target.closest ? e.target.closest('[data-tmo-delete]') : null;
      var ctxBtn = e.target.closest ? e.target.closest('[data-tmo-ctx]') : null;

      if (editBtn) {
        e.preventDefault();
        openEditModal(editBtn.getAttribute('data-tmo-edit'));
        closeContextMenu();
        return;
      }

      if (deleteBtn) {
        e.preventDefault();
        deleteEntry(deleteBtn.getAttribute('data-tmo-delete'));
        closeContextMenu();
        return;
      }

      if (ctxBtn && state.contextRow) {
        e.preventDefault();
        if (ctxBtn.getAttribute('data-tmo-ctx') === 'edit') openEditModal(state.contextRow);
        if (ctxBtn.getAttribute('data-tmo-ctx') === 'delete') deleteEntry(state.contextRow);
        closeContextMenu();
        return;
      }

      if (!e.target.closest || !e.target.closest('.tmo-context')) {
        closeContextMenu();
      }
    });

    document.addEventListener('contextmenu', function (e) {
      var row = e.target.closest ? e.target.closest('#tmoLedgerBody tr[data-tmo-id]') : null;
      if (!row) return;
      e.preventDefault();
      openContextMenu(e.clientX, e.clientY, row.getAttribute('data-tmo-id'));
    });

    var touchTimer = null;
    document.addEventListener('touchstart', function (e) {
      var row = e.target.closest ? e.target.closest('#tmoLedgerBody tr[data-tmo-id]') : null;
      if (!row) return;
      clearTimeout(touchTimer);
      touchTimer = setTimeout(function () {
        var touch = e.changedTouches ? e.changedTouches[0] : null;
        if (!touch) return;
        openContextMenu(touch.clientX, touch.clientY, row.getAttribute('data-tmo-id'));
      }, 550);
    }, { passive: true });

    document.addEventListener('touchend', function () {
      clearTimeout(touchTimer);
    });
  }

  function initAxios() {
    if (!window.axios) return;
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    if (cfg.csrfToken) {
      axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrfToken;
    }
  }

  function init() {
    initAxios();
    bindEvents();
    applyPayload(state.payload);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
