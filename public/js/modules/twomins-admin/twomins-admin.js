/**
 * 2 Mins admin — one panel for the NFL, NBA, CFB and CBB boards.
 *
 * Every action is Axios against /api/v1/twomins-admin and re-renders from the
 * bundle the API returns, so the grid can never drift from the database.
 *
 * Two board quirks drive the design:
 *  - Sections are the `category` string and differ per sport, so the section
 *    picker is rebuilt from the registry on every sport switch.
 *  - "Ghost" only swaps the team logo on the public board; `hidden` is what
 *    actually removes a row. They are separate controls here on purpose.
 */
(function () {
  'use strict';

  var cfg = window.twoMinsAdminConfig || {};
  var API = cfg.apiBase || '/api/v1/twomins-admin';

  var state = {
    sport: cfg.sport || 'nfl',
    board: cfg.board || 'ats',
    day: cfg.day || 'today',
    bundle: cfg.bundle || null,
    // The win-loss panel keeps its own Today / Y'day selection, like the MLB
    // 2026 panel does: the board day and the ledger day are different questions.
    panel: (cfg.bundle && cfg.bundle.panel) || null,
    busy: false,
    gridTable: null,
    issuesTable: null
  };

  /* ------------------------------------------------------------------ setup */

  if (window.axios) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrfToken || '';
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';
  }

  var toast = (window.Swal && Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2600,
    timerProgressBar: true
  })) || null;

  function notifyOk(message) {
    if (toast) toast.fire({ icon: 'success', title: message });
  }

  function notifyErr(message) {
    if (toast) toast.fire({ icon: 'error', title: message });
  }

  function errorText(err, fallback) {
    var r = err && err.response;
    if (r && r.data) {
      if (r.data.message) return r.data.message;
      if (r.data.errors) {
        var keys = Object.keys(r.data.errors);
        if (keys.length) return r.data.errors[keys[0]][0];
      }
    }
    return fallback || 'Something went wrong.';
  }

  function $(id) { return document.getElementById(id); }

  function escapeHtml(value) {
    return String(value === null || value === undefined ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function setBusy(on) {
    state.busy = !!on;
    document.body.classList.toggle('tma-busy', state.busy);
    var spinner = $('tmaSpinner');
    if (spinner) spinner.classList.toggle('d-none', !state.busy);
  }

  /* -------------------------------------------------------------- api calls */

  function load() {
    setBusy(true);
    return axios
      .get(API, { params: { sport: state.sport, board: state.board, day: state.day } })
      .then(function (res) {
        state.bundle = res.data.data;
        state.panel = state.bundle.panel || null;
        render();
      })
      .catch(function (err) { notifyErr(errorText(err, 'Could not load the board.')); })
      .then(function () { setBusy(false); });
  }

  /**
   * Every write returns the rebuilt bundle, so success just re-renders.
   */
  function write(method, url, payload, okMessage) {
    setBusy(true);
    return axios[method](url, payload)
      .then(function (res) {
        var data = res.data.data;
        if (data && data.rows) {
          state.bundle = data;
          render();
        } else {
          return load();
        }
        notifyOk(okMessage || res.data.message);
      })
      .catch(function (err) { notifyErr(errorText(err, 'Save failed.')); })
      .then(function () { setBusy(false); });
  }

  function scope() {
    return { sport: state.sport, board: state.board, day: state.day };
  }

  /* --------------------------------------------------------------- renderers */

  function render() {
    if (!state.bundle) return;

    renderSwitchers();
    renderPanel();
    renderHeaderRow();
    renderSectionChips();
    renderGrid();
    renderAddForm();
    renderIssues();

    // Runs last: every team dropdown on the page now exists in the DOM.
    enhanceTeamSelects();
  }

  function renderSwitchers() {
    var meta = state.bundle.meta;

    renderSegment('tmaSportTabs', meta.sports, state.sport, function (key) {
      state.sport = key;
      load();
    }, function (item) { return item.label; });

    renderSegment('tmaBoardTabs', meta.boards, state.board, function (key) {
      state.board = key;
      load();
    });

    renderSegment('tmaDayTabs', meta.days, state.day, function (key) {
      state.day = key;
      load();
    });

    var link = $('tmaBoardLink');
    if (link) {
      var url = meta.sports[state.sport] && meta.sports[state.sport].public_url;
      link.href = url || '#';
      link.textContent = 'View ' + (meta.sports[state.sport] || {}).label + ' board';
    }
  }

  function renderSegment(hostId, items, active, onPick, labelFn) {
    var host = $(hostId);
    if (!host) return;

    host.innerHTML = '';
    Object.keys(items).forEach(function (key) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'tma-seg' + (key === active ? ' is-active' : '');
      btn.setAttribute('aria-pressed', key === active ? 'true' : 'false');
      btn.textContent = labelFn ? labelFn(items[key]) : items[key];
      btn.addEventListener('click', function () {
        if (state.busy || key === active) return;
        onPick(key);
      });
      host.appendChild(btn);
    });
  }

  /**
   * The win-loss scorecard.
   *
   * The season figure is summed from the alltimes ledger behind
   * /twominutes_overall and scoped to this board's league, so it doubles as a
   * confirmation that the board and the public Y'day view agree. The Today /
   * Y'day pills choose which day Edit W-L writes to.
   */
  /** Signed dollars, matching how the service formats a panel window. */
  function money(profit) {
    var n = Number(profit) || 0;
    var sign = n > 0 ? '+$' : (n < 0 ? '-$' : '$');
    return sign + Math.abs(n).toLocaleString('en-US');
  }

  /** Green when the season is up, red when it is down, neutral at flat. */
  function profitClass(profit) {
    if (profit > 0) return ' is-up';
    if (profit < 0) return ' is-down';
    return '';
  }

  function renderPanel() {
    var p = state.panel || {};
    var dates = p.dates || {};
    var windows = p.windows || {};

    var tabs = $('tmaWlTabs');
    if (tabs) {
      tabs.innerHTML = '';
      [['today', 'Today'], ['yesterday', "Y'Day"]].forEach(function (pair) {
        var key = pair[0];
        var label = pair[1] + (dates[key] ? ' ' + dates[key].label : '');
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'tma-wl-tab' + (key === p.day ? ' is-active' : '');
        btn.textContent = label;
        btn.addEventListener('click', function () {
          if (state.busy || key === p.day) return;
          loadPanel(key);
        });
        tabs.appendChild(btn);
      });
    }

    var full = windows.full;
    var kpis = $('tmaWlKpis');
    var panel = $('tmaWlPanel');
    if (!kpis || !full) return;

    var decided = full.win + full.loss;
    if (panel) panel.classList.toggle('is-quiet', !full.has_data);

    kpis.innerHTML =
      '<div class="tma-wl-chip">' +
        '<span class="tma-wl-chip-label">Record</span>' +
        '<div class="tma-wl-record tma-wl-chip-value">' +
          '<b class="is-w">' + full.win + '</b>' +
          '<span class="tma-wl-dash">&ndash;</span>' +
          '<b class="is-l">' + full.loss + '</b>' +
        '</div>' +
        '<p class="tma-wl-caption">' +
          escapeHtml(full.label) +
          (decided ? ' &middot; ' + full.hit_rate + '% hit' : ' &middot; no graded games yet') +
        '</p>' +
        (decided
          ? '<div class="tma-wl-bar" role="img" aria-label="' + full.win + ' wins, ' + full.loss + ' losses">' +
              '<i class="is-w" style="width:' + (full.win / decided * 100) + '%"></i>' +
              '<i class="is-l" style="width:' + (full.loss / decided * 100) + '%"></i>' +
            '</div>'
          : '') +
      '</div>' +
      '<div class="tma-wl-chip' + profitClass(full.profit) + '">' +
        '<span class="tma-wl-chip-label">Profit</span>' +
        '<span class="tma-wl-chip-value">' + escapeHtml(full.profit_display) + '</span>' +
      '</div>' +
      '<div class="tma-wl-chip">' +
        '<span class="tma-wl-chip-label">Season</span>' +
        '<span class="tma-wl-chip-value">' + escapeHtml(full.range_label) + '</span>' +
      '</div>' +
      '<div class="tma-wl-chip">' +
        '<span class="tma-wl-chip-label">League</span>' +
        '<span class="tma-wl-chip-value">' + escapeHtml(p.league || '—') + '</span>' +
      '</div>';

    // The pills pick a single day, but the record above is the whole season, so
    // the day's own figures are spelled out beside the button that edits them.
    var dayLine = $('tmaWlDay');
    var edit = $('tmaWlEdit');
    var dayLabel = (dates[p.day] ? dates[p.day].label : p.day);
    var dayName = p.day === 'yesterday' ? "Y'Day" : 'Today';

    if (dayLine) {
      dayLine.className = 'tma-wl-day' + (p.entry ? '' : ' is-empty');
      dayLine.innerHTML = dayName + ' ' + escapeHtml(dayLabel) + ' &middot; ' + (p.entry
        ? '<b>' + p.entry.win + '-' + p.entry.loss + '</b> ' + money(p.entry.profit)
        : '<b>not logged yet</b>')
        // A report filed against a date outside Today/Y'day is invisible to this
        // panel, so name it rather than let the day read as simply missing.
        + (!p.entry && p.latest
            ? '<br><span class="tma-wl-day-hint">' + escapeHtml(p.league)
              + ' last logged ' + escapeHtml(p.latest.label) + ' &middot; '
              + escapeHtml(p.latest.record) + ' ' + escapeHtml(p.latest.profit_display)
              + '</span>'
            : '');
    }

    if (edit) {
      edit.innerHTML = '<i class="bi bi-pencil-square" aria-hidden="true"></i> '
        + (p.entry ? 'Edit ' : 'Add ') + dayName.toLowerCase();
    }

    var note = $('tmaWlNote');
    if (note) {
      var overall = p.overall || {};
      // The league this board logs as is already a chip, so the note only adds
      // the all-league line for cross-checking against the lobby KPI tab.
      note.textContent = 'Summed from the 2 Mins ledger on /twominutes_overall · all leagues '
        + (overall.record || '0-0') + ' ' + money(overall.profit)
        + (overall.latest_label ? ' through ' + overall.latest_label : '');
    }
  }

  /**
   * Refetch just the panel, so switching Today / Y'day does not reload the grid.
   */
  function loadPanel(day) {
    setBusy(true);
    return axios
      .get(API + '/panel', { params: { sport: state.sport, day: day } })
      .then(function (res) {
        state.panel = res.data.data;
        renderPanel();
      })
      .catch(function (err) { notifyErr(errorText(err, 'Could not load the panel.')); })
      .then(function () { setBusy(false); });
  }

  /**
   * Edit W-L writes straight to the golden ledger through the audited service,
   * so the actor and previous figures are recorded.
   */
  function editWinLoss() {
    if (!window.Swal || !state.panel) return;

    var p = state.panel;
    var entry = p.entry || { win: 0, loss: 0, profit: 0 };
    var dayLabel = (p.dates && p.dates[p.day]) ? p.dates[p.day].label : p.day;

    Swal.fire({
      title: p.league + ' · ' + dayLabel,
      html: '<div class="tma-wl-modal">'
        // Without this the zeros read as a broken panel rather than as a day
        // that has not been graded yet.
        + '<p class="tma-wl-modal-hint">'
        + (p.entry
            ? 'This one day only. The season record is the sum of every logged day.'
            : 'No ' + p.league + ' row for ' + dayLabel + ' yet, so this adds one. '
              + 'These are the day\'s figures, not the season total.')
        + '</p>'
        + '<div><label for="tmaWlWin">Wins</label>'
        + '<input id="tmaWlWin" type="number" min="0" max="999" value="' + entry.win + '"></div>'
        + '<div><label for="tmaWlLoss">Losses</label>'
        + '<input id="tmaWlLoss" type="number" min="0" max="999" value="' + entry.loss + '"></div>'
        + '<div><label for="tmaWlProfit">Profit ($)</label>'
        + '<input id="tmaWlProfit" type="number" value="' + entry.profit + '"></div>'
        + '</div>',
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: p.entry ? 'Save day' : 'Add day',
      // Swal's default purple is the one colour on this page that belongs to
      // nothing; use the same accent and slate as the panel buttons.
      confirmButtonColor: '#2563eb',
      cancelButtonColor: '#64748b',
      preConfirm: function () {
        var win = parseInt(document.getElementById('tmaWlWin').value, 10);
        var loss = parseInt(document.getElementById('tmaWlLoss').value, 10);
        var profit = parseInt(document.getElementById('tmaWlProfit').value, 10);

        if (isNaN(win) || isNaN(loss) || win < 0 || loss < 0) {
          Swal.showValidationMessage('Wins and losses must be zero or more.');
          return false;
        }

        return { win: win, loss: loss, profit: isNaN(profit) ? 0 : profit };
      }
    }).then(function (result) {
      if (!result.value) return;

      setBusy(true);
      axios
        .put(API + '/panel', {
          sport: state.sport,
          day: p.day,
          win: result.value.win,
          loss: result.value.loss,
          profit: result.value.profit
        })
        .then(function (res) {
          state.panel = res.data.data;
          renderPanel();
          notifyOk(res.data.message || 'Win-loss saved.');
        })
        .catch(function (err) { notifyErr(errorText(err, 'Save failed.')); })
        .then(function () { setBusy(false); });
    });
  }

  /**
   * The header row is the sentinel (506 for ATS, 507 for OU). Its `type` column
   * is the date label the public board prints — "Week 0", "SBowl", "Natl Champ",
   * "06/05" — so it is free text rather than a date picker.
   *
   * It is the only header label left: the sentinel's win-loss label columns are
   * commented out on every public board, so they were removed rather than left
   * here looking editable. The ledger panel above is the live win-loss.
   */
  var HEADER_FIELDS = [
    { key: 'board_date', label: 'Board date label', placeholder: 'Week 0' }
  ];

  function renderHeaderRow() {
    var h = state.bundle.header;
    var host = $('tmaHeaderRow');
    if (!host) return;

    if (!h) {
      host.innerHTML = '<span class="tma-muted">No board header row for this day.</span>';
      return;
    }

    host.innerHTML = HEADER_FIELDS.map(function (f) {
      return '<label class="tma-headfield">'
        + '<input type="text" class="form-control form-control-sm" data-tma-header="' + f.key + '"'
        + ' value="' + escapeHtml(h[f.key] || '') + '"'
        + ' placeholder="' + escapeHtml(f.placeholder) + '" aria-label="' + escapeHtml(f.label) + '">'
        + '</label>';
    }).join('')
      + '<button type="button" class="btn btn-sm btn-outline-secondary" id="tmaHeaderSave">Save</button>';

    bindClick('tmaHeaderSave', saveHeader);
  }

  function saveHeader() {
    var host = $('tmaHeaderRow');
    if (!host) return;

    var fields = {};
    HEADER_FIELDS.forEach(function (f) {
      var input = host.querySelector('[data-tma-header="' + f.key + '"]');
      if (input) fields[f.key] = input.value;
    });

    write('put', API + '/header', {
      sport: state.sport,
      board: state.board,
      day: state.day,
      fields: fields
    }, 'Board header saved.');
  }

  /**
   * Row counts per section, as a stat strip. Sections differ per sport, so the
   * strip is rebuilt from the bundle rather than hard-coded.
   */
  function sectionTone(section) {
    var s = String(section || '').toLowerCase();
    if (s.indexOf('good') !== -1) return 'is-good';
    if (s.indexOf('bad') !== -1) return 'is-bad';
    if (s.indexOf('ugly') !== -1) return 'is-ugly';
    if (s.indexOf('misc') !== -1) return 'is-misc';
    return 'is-neutral';
  }

  var NUMERIC_FIELDS = [
    'mrt', 'one_loss', 'two_loss', 'line', 'avg_line', 'avg_ldiff', 'ytd',
    'Game_Number', 'ytd_win', 'ytd_loss'
  ];

  function isNumericField(field) {
    return NUMERIC_FIELDS.indexOf(field) !== -1;
  }

  function renderSectionChips() {
    var host = $('tmaSectionChips');
    if (!host) return;

    var counts = state.bundle.section_counts || {};
    host.innerHTML = Object.keys(counts).map(function (section) {
      return '<span class="tma-metric-pill ' + sectionTone(section) +
        (counts[section] ? '' : ' is-empty') + '">' +
        '<i class="tma-metric-dot" aria-hidden="true"></i>' +
        '<span class="tma-metric-label">' + escapeHtml(section) + '</span>' +
        '<strong class="tma-metric-value">' + counts[section] + '</strong>' +
        '</span>';
    }).join('');
  }

  function fieldList() {
    var meta = state.bundle.meta;
    return (meta.editable_fields || []).concat(meta.extra_fields || []);
  }

  function renderGrid() {
    var head = $('tmaGridHead');
    var body = $('tmaGridBody');
    if (!body) return;

    destroyTable('gridTable');

    var fields = fieldList();

    if (head) {
      head.innerHTML =
        '<tr><th class="tma-col-team">Team</th><th class="tma-col-section">Section</th>' +
        fields.map(function (f) {
          return '<th class="tma-col-field' + (isNumericField(f) ? ' tma-col-num' : '') + '">' +
            escapeHtml(fieldLabel(f)) + '</th>';
        }).join('') +
        '<th class="tma-col-status">Status</th><th class="tma-col-hide text-center">Hide</th>' +
        '<th class="tma-col-actions text-end">Actions</th></tr>';
    }

    var rows = state.bundle.rows || [];

    if (!rows.length) {
      body.innerHTML = '<tr><td colspan="' + (fields.length + 5) + '" class="tma-empty">' +
        'No rows on this board yet. Use <strong>Add row</strong> above.</td></tr>';
      return;
    }

    body.innerHTML = rows.map(function (row) { return rowHtml(row, fields); }).join('');
    initGridTable(fields.length);
    bindCellEditing();
  }

  /**
   * Some board columns hold a team id rather than free text — `play_on` is the
   * foe on the NBA board. The legacy admin picked those from a team dropdown, so
   * they are rendered the same way here instead of as a hand-typed id.
   */
  function teamById(id) {
    var teams = (state.bundle.meta || {}).teams || [];
    var current = id === null || id === undefined ? '' : String(id);
    for (var i = 0; i < teams.length; i++) {
      if (String(teams[i].id) === current) return teams[i];
    }
    return null;
  }

  function cellDisplayText(row, field) {
    if (isTeamField(field)) {
      var team = teamById(row[field]);
      return team ? team.label : (row[field] ? String(row[field]) : '');
    }
    return row[field] ? String(row[field]) : '';
  }

  function statusBadgeClass(status) {
    if (status === 'Win') return 'is-win';
    if (status === 'Loss') return 'is-loss';
    if (status === 'Ghost') return 'is-ghost';
    if (status === 'Pending' || status === 'Push') return 'is-pending';
    return 'is-neutral';
  }

  function statusBadgeHtml(status, rowId, statuses) {
    var label = statuses[status] || status || 'Set status';
    return '<button type="button" class="tma-status-badge ' + statusBadgeClass(status) + '" ' +
      'data-tma-status-badge="' + rowId + '" aria-label="Change status">' +
      escapeHtml(label) + '</button>';
  }

  function editableCellHtml(kind, row, field, innerEdit) {
    var display = kind === 'section'
      ? (row.category || '')
      : (kind === 'status' ? '' : cellDisplayText(row, field));
    var emptyClass = display ? '' : ' is-empty';
    var displayHtml;

    if (kind === 'status') {
      displayHtml = statusBadgeHtml(row.status, row.id, state.bundle.meta.statuses || {});
    } else if (kind === 'section') {
      displayHtml = '<span class="tma-section-badge ' + sectionTone(row.category) +
        ' tma-cell-display' + emptyClass + '" tabindex="0" role="button">' +
        escapeHtml(display || '—') + '</span>';
    } else {
      displayHtml = '<span class="tma-cell-display' + emptyClass + '" tabindex="0" role="button">' +
        escapeHtml(display || '—') + '</span>';
    }

    var colClass = (!kind || kind === field) && isNumericField(field) ? ' tma-col-num' : '';

    return '<td class="tma-cell' + colClass + '" data-tma-cell="' + escapeHtml(kind || field) + '" data-tma-row="' + row.id + '">' +
      displayHtml + innerEdit + '</td>';
  }

  function isTeamField(field) {
    var teamFields = (state.bundle.meta || {}).team_fields || [];
    return teamFields.indexOf(field) !== -1;
  }

  function teamSelectHtml(attrs, selected, label) {
    var teams = (state.bundle.meta || {}).teams || [];
    var current = selected === null || selected === undefined ? '' : String(selected);

    var options = '<option value="">Select opponent</option>' + teams.map(function (t) {
      return '<option value="' + t.id + '"' + (String(t.id) === current ? ' selected' : '') +
        logoAttr(t.logo) + '>' + escapeHtml(t.label) + '</option>';
    }).join('');

    return '<select class="form-select form-select-sm tma-input tma-cell-input tma-col-team-field" ' + attrs +
      ' data-tma-team-select data-tma-placeholder="Select opponent"' +
      ' aria-label="' + escapeHtml(label) + '">' + options + '</select>';
  }

  /* ------------------------------------------------------------------ crests */

  /** Carries the crest to Select2, which only ever sees the option element. */
  function logoAttr(logo) {
    return logo ? ' data-logo="' + escapeHtml(logo) + '"' : '';
  }

  /**
   * A crest sitting over a monogram.
   *
   * Hundreds of college rows name an image that was never uploaded, so the
   * crest is allowed to fail: a delegated `error` handler drops the broken
   * image and the monogram underneath shows through.
   */
  function teamCrest(logo, label) {
    return '<span class="tma-crest" data-tma-monogram="' + escapeHtml(monogram(label)) + '">' +
      (logo ? '<img src="' + escapeHtml(logo) + '" alt="" loading="lazy">' : '') +
      '</span>';
  }

  function monogram(label) {
    var words = String(label || '').trim().split(/\s+/).filter(Boolean);
    if (!words.length) return '?';

    return words.slice(0, 2).map(function (w) { return w.charAt(0); }).join('').toUpperCase();
  }

  function fieldLabel(field) {
    var labels = {
      mrt: 'MRT',
      one_loss: '1 Loss',
      two_loss: '2 Loss',
      type: 'Type',
      the_category: 'Category text',
      line: 'Line',
      avg_line: 'Avg line',
      avg_ldiff: 'Avg Ldiff',
      ytd: 'YTD',
      Game_Number: 'Game #',
      play_on: 'Play on',
      ytd_date: 'YTD date',
      ytd_win: 'YTD win',
      ytd_loss: 'YTD loss'
    };
    return labels[field] || field;
  }

  function rowHtml(row, fields) {
    var sections = state.bundle.sections || [];
    var statuses = state.bundle.meta.statuses || {};

    var sectionSelect = '<select class="form-select form-select-sm tma-input tma-cell-input" data-tma-move="' + row.id + '">' +
      sections.map(function (s) {
        return '<option value="' + escapeHtml(s) + '"' + (s === row.category ? ' selected' : '') + '>' +
          escapeHtml(s) + '</option>';
      }).join('') + '</select>';

    var statusSelect = '<select class="form-select form-select-sm tma-input tma-cell-input" data-tma-status="' + row.id + '">' +
      Object.keys(statuses).map(function (key) {
        return '<option value="' + escapeHtml(key) + '"' + (key === (row.status || '') ? ' selected' : '') + '>' +
          escapeHtml(statuses[key]) + '</option>';
      }).join('') + '</select>';

    var inputs = fields.map(function (f) {
      if (isTeamField(f)) {
        return editableCellHtml(f, row, f, teamSelectHtml(
          'data-tma-field="' + escapeHtml(f) + '" data-tma-row="' + row.id + '"',
          row[f],
          fieldLabel(f)
        ));
      }

      return editableCellHtml(f, row, f,
        '<input type="text" class="form-control form-control-sm tma-input tma-cell-input" ' +
        'data-tma-field="' + escapeHtml(f) + '" data-tma-row="' + row.id + '" ' +
        'value="' + escapeHtml(row[f] || '') + '" aria-label="' + escapeHtml(fieldLabel(f)) + '">'
      );
    }).join('');

    return '<tr data-tma-row-id="' + row.id + '" class="' + rowClass(row) + '">' +
      '<td class="tma-col-team">' +
        '<span class="tma-team">' +
          teamCrest(row.team_logo, row.team_label) +
          '<span class="tma-team-name">' + escapeHtml(row.team_label) + '</span>' +
        '</span>' +
        rowBadges(row) +
      '</td>' +
      editableCellHtml('section', row, '', sectionSelect) +
      inputs +
      editableCellHtml('status', row, '', statusSelect) +
      '<td class="text-center">' +
        '<label class="tma-switch" title="Remove this row from the public board">' +
          '<input type="checkbox" data-tma-hide="' + row.id + '"' + (row.hidden ? ' checked' : '') + '>' +
          '<span aria-hidden="true"></span>' +
          '<span class="tma-sr">Hide row</span>' +
        '</label>' +
      '</td>' +
      '<td class="tma-col-actions">' +
        '<div class="tma-actions">' +
          '<button type="button" class="tma-icon-btn is-save" data-tma-save="' + row.id + '"' +
            ' title="Save row" aria-label="Save ' + escapeHtml(row.team_label) + '">' +
            '<i class="bi bi-check-lg" aria-hidden="true"></i></button>' +
          '<button type="button" class="tma-icon-btn is-danger" data-tma-delete="' + row.id + '"' +
            ' title="Delete row" aria-label="Delete ' + escapeHtml(row.team_label) + '">' +
            '<i class="bi bi-trash" aria-hidden="true"></i></button>' +
        '</div>' +
      '</td>' +
    '</tr>';
  }

  /**
   * The left-edge accent. Hidden wins over status, because a hidden row is off
   * the public board regardless of how it graded.
   */
  function rowClass(row) {
    if (row.hidden) return 'tma-row-hidden';
    if (row.status === 'Ghost') return 'tma-row-ghost';
    if (row.status === 'Win') return 'tma-row-win';
    if (row.status === 'Loss') return 'tma-row-loss';
    return '';
  }

  /**
   * Hidden and Ghost are easy to miss in a wide grid, so they are also spelled
   * out next to the team name.
   */
  function rowBadges(row) {
    var badges = '';
    if (row.hidden) badges += ' <span class="tma-badge is-hidden">Hidden</span>';
    if (row.status === 'Ghost') badges += ' <span class="tma-badge is-ghost">Ghost</span>';
    return badges;
  }

  function moveGridFilter() {
    if (!window.jQuery) return;
    var host = $('tmaGridFilterHost');
    if (!host) return;

    var filter = jQuery('#tmaGridTable_wrapper .dataTables_filter');
    if (!filter.length) return;

    host.innerHTML = '';
    host.appendChild(filter[0]);
  }

  function initGridTable(fieldCount) {
    if (!window.jQuery || !jQuery.fn || !jQuery.fn.DataTable) return;

    // Paging off: a board day is a couple of dozen rows and the section order
    // is meaningful, so splitting it across pages would only hide context. The
    // count still shows, so the grid reads like the other admin directories.
    //
    // DataTables Responsive is deliberately off here: it moves columns into a
    // child row, and these columns are editable inputs that belong in one line.
    // The grid scrolls horizontally instead.
    state.gridTable = jQuery('#tmaGridTable').DataTable({
      paging: false,
      info: true,
      ordering: true,
      searching: true,
      autoWidth: false,
      order: [],
      columnDefs: [
        { targets: [fieldCount + 4], orderable: false, searchable: false },
        { targets: [fieldCount + 3], orderable: false, searchable: false }
      ],
      language: {
        search: '',
        searchPlaceholder: 'Filter rows',
        info: 'Showing _TOTAL_ row(s)',
        infoEmpty: 'No rows',
        infoFiltered: '(from _MAX_)',
        zeroRecords: 'No matching rows'
      },
      initComplete: function () {
        moveGridFilter();
      }
    });
  }

  function destroyTable(key) {
    if (state[key] && window.jQuery) {
      try { state[key].destroy(); } catch (e) { /* table already gone */ }
      state[key] = null;
    }
  }

  function teamOptions(placeholder) {
    return '<option value="">' + escapeHtml(placeholder) + '</option>' +
      (state.bundle.meta.teams || []).map(function (t) {
        return '<option value="' + t.id + '"' + logoAttr(t.logo) + '>' +
          escapeHtml(t.label) + '</option>';
      }).join('');
  }

  /**
   * Turn every team dropdown into a searchable, crest-bearing picker.
   *
   * The college boards carry hundreds of teams, which is unusable as a plain
   * select. Select2 is already loaded by the admin layout, so this only wires
   * it up rather than adding a dependency.
   */
  function enhanceTeamSelects() {
    if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) return;

    jQuery('select[data-tma-team-select]').each(function () {
      var $select = jQuery(this);
      var cell = $select.closest('.tma-cell');
      if (cell.length && !cell.hasClass('is-editing')) return;

      if ($select.hasClass('select2-hidden-accessible')) {
        $select.select2('destroy');
      }

      var parent = $select.closest('.tma-drawer-panel');
      $select.select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: $select.attr('data-tma-placeholder') || 'Select team',
        allowClear: !$select.attr('required'),
        dropdownParent: parent.length ? parent : jQuery('body'),
        templateResult: teamOptionMarkup,
        templateSelection: teamOptionMarkup
      });
    });
  }

  /** Select2 inserts the returned node as-is, so the label is escaped here. */
  function teamOptionMarkup(option) {
    if (!option.id) return option.text;

    var logo = option.element ? option.element.getAttribute('data-logo') : '';

    return jQuery(
      '<span class="tma-team-option">' +
        teamCrest(logo, option.text) +
        '<span class="tma-team-name">' + escapeHtml(option.text) + '</span>' +
      '</span>'
    );
  }

  function sectionOptions(placeholder) {
    return (placeholder ? '<option value="">' + escapeHtml(placeholder) + '</option>' : '') +
      (state.bundle.sections || []).map(function (s) {
        return '<option value="' + escapeHtml(s) + '">' + escapeHtml(s) + '</option>';
      }).join('');
  }

  function addFieldColClass(field) {
    // NBA `play_on` is a team picker — give it a full row in the drawer.
    if (isTeamField(field)) return 'col-12';
    return 'col-6 col-md-4';
  }

  function renderAddForm() {
    var teamSel = $('tmaAddTeam');
    var sectionSel = $('tmaAddSection');
    var statusSel = $('tmaAddStatus');
    var fieldHost = $('tmaAddFields');

    if (teamSel) teamSel.innerHTML = teamOptions('Select team');
    if (sectionSel) sectionSel.innerHTML = sectionOptions(null);

    // The issue log picks from the same sport, so it reuses the same options.
    if ($('tmaIssueTeam')) $('tmaIssueTeam').innerHTML = teamOptions('Any team');
    if ($('tmaIssueSection')) $('tmaIssueSection').innerHTML = sectionOptions('Any section');

    if (statusSel) {
      var statuses = state.bundle.meta.statuses || {};
      statusSel.innerHTML = Object.keys(statuses).map(function (key) {
        return '<option value="' + escapeHtml(key) + '">' + escapeHtml(statuses[key]) + '</option>';
      }).join('');
    }

    if (fieldHost) {
      fieldHost.innerHTML = fieldList().map(function (f) {
        var control = isTeamField(f)
          ? teamSelectHtml(
              'id="tmaAdd-' + escapeHtml(f) + '" data-tma-add-field="' + escapeHtml(f) + '"',
              '',
              fieldLabel(f)
            )
          : '<input type="text" class="form-control form-control-sm" id="tmaAdd-' + escapeHtml(f) + '" ' +
              'data-tma-add-field="' + escapeHtml(f) + '" maxlength="255">';

        return '<div class="' + addFieldColClass(f) + '">' +
          '<label class="tma-field-label" for="tmaAdd-' + escapeHtml(f) + '">' +
            escapeHtml(fieldLabel(f)) + '</label>' +
          control +
        '</div>';
      }).join('');
    }
  }

  function renderIssues() {
    var body = $('tmaIssuesBody');
    if (!body) return;

    destroyTable('issuesTable');

    var issues = state.bundle.issues || [];

    if (!issues.length) {
      body.innerHTML = '<tr><td colspan="6" class="tma-empty">No issues logged yet.</td></tr>';
      return;
    }

    body.innerHTML = issues.map(function (i) {
      return '<tr>' +
        '<td>' + escapeHtml(i.issue_date || '') + '</td>' +
        '<td>' + escapeHtml(i.team_name || '—') + '</td>' +
        '<td>' + escapeHtml(i.section || '—') + '</td>' +
        '<td style="white-space:normal">' + escapeHtml(i.description) + '</td>' +
        '<td class="text-center">' + (i.display_change ? 'Y' : 'N') + '</td>' +
        '<td class="tma-col-actions">' +
          '<div class="tma-actions">' +
            '<button type="button" class="tma-icon-btn is-danger" ' +
              'data-tma-issue-delete="' + escapeHtml(i.id) + '" title="Remove issue" aria-label="Remove issue">' +
              '<i class="bi bi-trash" aria-hidden="true"></i></button>' +
          '</div>' +
        '</td>' +
      '</tr>';
    }).join('');

    if (window.jQuery && jQuery.fn && jQuery.fn.DataTable) {
      state.issuesTable = jQuery('#tmaIssuesTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        autoWidth: false,
        order: [[0, 'desc']],
        columnDefs: [{ targets: [5], orderable: false, searchable: false }],
        language: {
          search: '',
          searchPlaceholder: 'Search issues',
          lengthMenu: 'Show _MENU_',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No issues',
          infoFiltered: '(from _MAX_)',
          zeroRecords: 'No matching issues'
        }
      });
    }
  }

  function setText(id, value) {
    var el = $(id);
    if (el) el.textContent = value;
  }

  /* --------------------------------------------------------------- actions */

  function collectFields(rowId) {
    var fields = {};
    document.querySelectorAll('[data-tma-row="' + rowId + '"][data-tma-field]').forEach(function (input) {
      fields[input.getAttribute('data-tma-field')] = input.value;
    });
    return fields;
  }

  /** Enter edit mode for one grid cell; lazy-init Select2 on team pickers. */
  function activateCell(cell) {
    if (!cell || cell.classList.contains('is-editing')) return;

    document.querySelectorAll('#tmaGridBody .tma-cell.is-editing').forEach(function (open) {
      if (open !== cell) deactivateCell(open);
    });

    cell.classList.add('is-editing');
    var input = cell.querySelector('.tma-cell-input, select[data-tma-field], select[data-tma-move], select[data-tma-status]');
    if (!input) return;

    if (input.hasAttribute('data-tma-team-select')) {
      initTeamSelect(input);
    }

    if (input.tagName === 'SELECT' && window.jQuery && jQuery(input).hasClass('select2-hidden-accessible')) {
      jQuery(input).select2('open');
    } else {
      input.focus();
      if (input.select) input.select();
    }
  }

  function deactivateCell(cell) {
    if (!cell) return;
    syncCellDisplay(cell);
    cell.classList.remove('is-editing');
  }

  function syncCellDisplay(cell) {
    var kind = cell.getAttribute('data-tma-cell');
    var display = cell.querySelector('.tma-cell-display');
    var badge = cell.querySelector('.tma-status-badge');
    var input = cell.querySelector('.tma-cell-input, select[data-tma-move], select[data-tma-status], [data-tma-field]');
    if (!input) return;

    var text = input.tagName === 'SELECT'
      ? (input.options[input.selectedIndex] ? input.options[input.selectedIndex].text : '')
      : input.value;

    if (display) {
      if (display.classList.contains('tma-section-badge')) {
        display.className = 'tma-section-badge ' + sectionTone(text) +
          ' tma-cell-display' + (text ? '' : ' is-empty');
        display.textContent = text || '—';
      } else {
        display.textContent = text || '—';
        display.classList.toggle('is-empty', !text);
      }
    }

    if (badge && input.hasAttribute('data-tma-status')) {
      var val = input.value;
      var statuses = (state.bundle.meta || {}).statuses || {};
      badge.textContent = statuses[val] || val || 'Set status';
      badge.className = 'tma-status-badge ' + statusBadgeClass(val);
    }
  }

  function initTeamSelect(el) {
    if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2 || !el) return;
    var $select = jQuery(el);
    if ($select.hasClass('select2-hidden-accessible')) return;

    $select.select2({
      theme: 'bootstrap-5',
      width: '100%',
      placeholder: $select.attr('data-tma-placeholder') || 'Select team',
      allowClear: !$select.attr('required'),
      dropdownParent: $select.closest('.tma-drawer-panel').length ? jQuery('#tmaAddDrawer .tma-drawer-panel') : jQuery('body'),
      templateResult: teamOptionMarkup,
      templateSelection: teamOptionMarkup
    });
  }

  var cellEditingBound = false;

  function bindCellEditing() {
    if (cellEditingBound) return;
    cellEditingBound = true;

    var grid = $('tmaGridBody');
    if (!grid) return;

    grid.addEventListener('click', function (e) {
      var trigger = e.target.closest('.tma-cell-display, .tma-status-badge');
      if (!trigger) return;
      var cell = trigger.closest('.tma-cell');
      if (cell) activateCell(cell);
    });

    grid.addEventListener('dblclick', function (e) {
      var cell = e.target.closest('.tma-cell');
      if (cell && !e.target.closest('.tma-actions, .tma-switch, .tma-icon-btn')) activateCell(cell);
    });

    grid.addEventListener('focusin', function (e) {
      if (e.target.matches && e.target.matches('.tma-cell-display')) {
        activateCell(e.target.closest('.tma-cell'));
      }
    });

    grid.addEventListener('focusout', function (e) {
      var cell = e.target.closest('.tma-cell');
      if (!cell || cell.contains(e.relatedTarget)) return;
      setTimeout(function () {
        if (!cell.contains(document.activeElement)) deactivateCell(cell);
      }, 120);
    });

    grid.addEventListener('change', function (e) {
      var t = e.target;
      if (!t.closest || !t.closest('.tma-cell')) return;
      if (t.hasAttribute('data-tma-move')) {
        moveRow(t.getAttribute('data-tma-move'), t.value);
      } else if (t.hasAttribute('data-tma-status')) {
        setDisplay(t.getAttribute('data-tma-status'), { status: t.value }, 'Status updated.');
      }
      syncCellDisplay(t.closest('.tma-cell'));
    });
  }

  function openAddDrawer() {
    var drawer = $('tmaAddDrawer');
    if (!drawer) return;
    drawer.classList.add('is-open');
    drawer.setAttribute('aria-hidden', 'false');
    document.body.classList.add('tma-drawer-open');
    renderAddForm();
    enhanceTeamSelects();
    var team = $('tmaAddTeam');
    if (team) team.focus();
  }

  function closeAddDrawer() {
    var drawer = $('tmaAddDrawer');
    if (!drawer) return;
    drawer.classList.remove('is-open');
    drawer.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('tma-drawer-open');
  }

  function saveRow(rowId) {
    write('put', API + '/rows/' + rowId, Object.assign(scope(), {
      fields: collectFields(rowId)
    }), 'Row saved.');
  }

  function moveRow(rowId, section) {
    write('put', API + '/rows/' + rowId + '/section', Object.assign(scope(), {
      section: section
    }), 'Moved to ' + section + '.');
  }

  /**
   * Hide and Ghost both land here, but they mean different things: hidden drops
   * the row from the public board, Ghost only swaps the logo.
   */
  function setDisplay(rowId, payload, message) {
    write('put', API + '/rows/' + rowId + '/display', Object.assign(scope(), payload), message);
  }

  function deleteRow(rowId, teamLabel) {
    if (!window.Swal) return;

    Swal.fire({
      icon: 'warning',
      title: 'Delete this row?',
      html: 'This removes <strong>' + escapeHtml(teamLabel) + '</strong> from the board for good. ' +
        'To take it off the public board but keep it here, use <strong>Hide</strong> instead.',
      showCancelButton: true,
      confirmButtonText: 'Delete',
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#64748b'
    }).then(function (result) {
      if (!result.isConfirmed) return;

      setBusy(true);
      axios
        .delete(API + '/rows/' + rowId, { params: scope() })
        .then(function (res) {
          state.bundle = res.data.data;
          render();
          notifyOk('Row removed.');
        })
        .catch(function (err) { notifyErr(errorText(err, 'Delete failed.')); })
        .then(function () { setBusy(false); });
    });
  }

  function addRow() {
    var teamId = $('tmaAddTeam') ? $('tmaAddTeam').value : '';
    if (!teamId) {
      notifyErr('Pick a team first.');
      return;
    }

    var fields = {};
    document.querySelectorAll('[data-tma-add-field]').forEach(function (input) {
      if (input.value !== '') fields[input.getAttribute('data-tma-add-field')] = input.value;
    });

    write('post', API + '/rows', Object.assign(scope(), {
      team_id: parseInt(teamId, 10),
      category: $('tmaAddSection').value,
      status: $('tmaAddStatus').value,
      hidden: $('tmaAddHidden') ? $('tmaAddHidden').checked : false,
      fields: fields
    }), 'Row added.').then(function () {
      document.querySelectorAll('[data-tma-add-field]').forEach(clearControl);
      clearControl($('tmaAddTeam'));
      if ($('tmaAddHidden')) $('tmaAddHidden').checked = false;
      closeAddDrawer();
    });
  }

  /**
   * Empty a control. A Select2 field keeps its own rendered widget, so clearing
   * the underlying select is not enough on its own.
   */
  function clearControl(el) {
    if (!el) return;

    el.value = '';

    if (window.jQuery && jQuery(el).hasClass('select2-hidden-accessible')) {
      jQuery(el).trigger('change.select2');
    }
  }

  function addIssue() {
    var description = $('tmaIssueDescription') ? $('tmaIssueDescription').value.trim() : '';
    if (!description) {
      notifyErr('Describe the issue first.');
      return;
    }

    var teamId = $('tmaIssueTeam') ? $('tmaIssueTeam').value : '';

    write('post', API + '/issues', {
      sport: state.sport,
      board: state.board,
      team_id: teamId ? parseInt(teamId, 10) : null,
      section: $('tmaIssueSection') ? $('tmaIssueSection').value : null,
      issue_date: $('tmaIssueDate') ? $('tmaIssueDate').value : null,
      description: description,
      display_change: $('tmaIssueDisplay') ? $('tmaIssueDisplay').value === '1' : false
    }, 'Issue logged.').then(function () {
      if ($('tmaIssueDescription')) $('tmaIssueDescription').value = '';
      return load();
    });
  }

  function deleteIssue(id) {
    Swal.fire({
      icon: 'warning',
      title: 'Remove this issue?',
      showCancelButton: true,
      confirmButtonText: 'Remove',
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#64748b'
    }).then(function (result) {
      if (!result.isConfirmed) return;

      setBusy(true);
      axios
        .delete(API + '/issues/' + id)
        .then(function () { notifyOk('Issue removed.'); return load(); })
        .catch(function (err) { notifyErr(errorText(err, 'Remove failed.')); })
        .then(function () { setBusy(false); });
    });
  }

  /**
   * Rollover is destructive, so it spells out what it does and archives the day
   * before deleting it.
   */
  function rollover() {
    Swal.fire({
      icon: 'warning',
      title: 'Roll the board over?',
      html: "Today becomes Y'day. The current Y'day is archived first, then replaced.",
      showCancelButton: true,
      confirmButtonText: 'Roll over',
      confirmButtonColor: '#b45309',
      cancelButtonColor: '#64748b'
    }).then(function (result) {
      if (!result.isConfirmed) return;

      setBusy(true);
      axios
        .post(API + '/rollover', { sport: state.sport })
        .then(function (res) {
          var d = res.data.data;
          notifyOk('Rolled over — ' + d.archived + ' archived, ' + d.promoted + ' promoted.');
          return load();
        })
        .catch(function (err) { notifyErr(errorText(err, 'Rollover failed.')); })
        .then(function () { setBusy(false); });
    });
  }

  /**
   * The weekly review: what do we keep correcting?
   */
  function analyze() {
    var weeks = $('tmaAnalyzeWeeks') ? parseInt($('tmaAnalyzeWeeks').value, 10) : 4;

    setBusy(true);
    axios
      .get(API + '/analyze', { params: { sport: state.sport, board: state.board, weeks: weeks } })
      .then(function (res) { renderAnalyze(res.data.data); })
      .catch(function (err) { notifyErr(errorText(err, 'Analyze failed.')); })
      .then(function () { setBusy(false); });
  }

  function renderAnalyze(data) {
    var host = $('tmaAnalyzeResult');
    if (!host) return;

    host.classList.remove('d-none');

    var idle = $('tmaAnalyzeIdle');
    if (idle) idle.classList.add('d-none');

    if (!data.has_data) {
      host.innerHTML = '<p class="tma-muted mb-0">Nothing recorded in the last ' + data.weeks +
        ' week(s). The history starts from the first edit made in this panel — it is not backfilled.</p>';
      return;
    }

    var t = data.totals;

    host.innerHTML =
      '<div class="tma-analyze-totals">' +
        chip('Edits', t.edits) + chip('Moves', t.moves) +
        chip('Display changes', t.display) + chip('Issues', t.issues) +
        chip('Teams touched', t.teams_touched) +
      '</div>' +
      analyzeBlock('Teams moved more than once', data.repeat_moves, function (r) {
        return escapeHtml(r.team_name || ('Team #' + r.team_id)) + ' — <strong>' + r.moves +
          '</strong> moves, usually into <strong>' + escapeHtml(r.most_common_destination || '—') + '</strong>';
      }, 'These keep landing in the wrong section. Worth fixing where the row is generated.') +
      analyzeBlock('Columns corrected most', data.corrected_fields, function (r) {
        return '<strong>' + escapeHtml(fieldLabel(r.field)) + '</strong> — ' + r.edits + ' edits' +
          (r.top_teams.length ? ' <span class="tma-muted">(' + r.top_teams.map(function (tt) {
            return escapeHtml(tt.team_name || tt.team_id) + ' ×' + tt.edits;
          }).join(', ') + ')</span>' : '');
      }, 'The columns absorbing the most hand-correction.') +
      analyzeBlock('Repeatedly hidden or ghosted', data.repeat_display, function (r) {
        return escapeHtml(r.team_name || ('Team #' + r.team_id)) + ' — hidden ' + r.hidden +
          '×, ghosted ' + r.ghosted + '×';
      }, 'If a row is always removed, it probably should not be generated.') +
      analyzeBlock('Issue clusters', data.issue_clusters, function (r) {
        return escapeHtml(r.team_name || ('Team #' + r.team_id)) + ' — ' + r.issues +
          ' issues. Latest: ' + escapeHtml(r.latest);
      }, 'Teams with more than one logged note.');
  }

  function chip(label, value) {
    return '<span class="tma-chip">' + escapeHtml(label) + ' <strong>' + value + '</strong></span>';
  }

  function analyzeBlock(title, rows, lineFn, hint) {
    if (!rows || !rows.length) return '';

    return '<div class="tma-analyze-block">' +
      '<h6>' + escapeHtml(title) + '</h6>' +
      '<p class="tma-muted tma-analyze-hint">' + escapeHtml(hint) + '</p>' +
      '<ul>' + rows.map(function (r) { return '<li>' + lineFn(r) + '</li>'; }).join('') + '</ul>' +
    '</div>';
  }

  /* ----------------------------------------------------------- context menu */

  var menu = null;

  function contextMenu(row, x, y) {
    closeMenu();

    var rowId = row.getAttribute('data-tma-row-id');
    var data = (state.bundle.rows || []).filter(function (r) { return String(r.id) === String(rowId); })[0];
    if (!data) return;

    menu = document.createElement('div');
    menu.className = 'tma-context';
    menu.setAttribute('role', 'menu');

    var items = [
      { label: 'Save row', run: function () { saveRow(rowId); } },
      {
        label: data.hidden ? 'Show on board' : 'Hide from board',
        run: function () {
          setDisplay(rowId, { hidden: !data.hidden }, data.hidden ? 'Row shown.' : 'Row hidden.');
        }
      },
      {
        label: data.status === 'Ghost' ? 'Clear Ghost' : 'Mark Ghost',
        run: function () {
          setDisplay(rowId, { status: data.status === 'Ghost' ? '' : 'Ghost' },
            data.status === 'Ghost' ? 'Ghost cleared.' : 'Marked Ghost.');
        }
      },
      { label: 'Delete row', danger: true, run: function () { deleteRow(rowId, data.team_label); } }
    ];

    items.forEach(function (item) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'tma-context-item' + (item.danger ? ' is-danger' : '');
      btn.textContent = item.label;
      btn.addEventListener('click', function () { closeMenu(); item.run(); });
      menu.appendChild(btn);
    });

    document.body.appendChild(menu);

    // Keep the menu on screen on small viewports.
    var rect = menu.getBoundingClientRect();
    var left = Math.min(x, window.innerWidth - rect.width - 8);
    var top = Math.min(y, window.innerHeight - rect.height - 8);
    menu.style.left = Math.max(8, left) + 'px';
    menu.style.top = Math.max(8, top) + 'px';
  }

  function closeMenu() {
    if (menu && menu.parentNode) menu.parentNode.removeChild(menu);
    menu = null;
  }

  /* ---------------------------------------------------------------- binding */

  function bind() {
    document.addEventListener('click', function (e) {
      if (menu && !menu.contains(e.target)) closeMenu();

      var el = e.target.closest ? e.target.closest('[data-tma-save],[data-tma-delete],[data-tma-issue-delete]') : null;
      if (!el) return;

      if (el.hasAttribute('data-tma-save')) {
        saveRow(el.getAttribute('data-tma-save'));
      } else if (el.hasAttribute('data-tma-delete')) {
        var id = el.getAttribute('data-tma-delete');
        var row = (state.bundle.rows || []).filter(function (r) { return String(r.id) === String(id); })[0];
        deleteRow(id, row ? row.team_label : 'this row');
      } else if (el.hasAttribute('data-tma-issue-delete')) {
        deleteIssue(el.getAttribute('data-tma-issue-delete'));
      }
    });

    document.addEventListener('change', function (e) {
      var t = e.target;

      if (t.closest && t.closest('.tma-cell')) return;

      if (t.hasAttribute && t.hasAttribute('data-tma-move')) {
        moveRow(t.getAttribute('data-tma-move'), t.value);
      } else if (t.hasAttribute && t.hasAttribute('data-tma-hide')) {
        setDisplay(t.getAttribute('data-tma-hide'), { hidden: t.checked },
          t.checked ? 'Hidden from the board.' : 'Showing on the board.');
      } else if (t.hasAttribute && t.hasAttribute('data-tma-status')) {
        setDisplay(t.getAttribute('data-tma-status'), { status: t.value }, 'Status set to ' + (t.value || 'none') + '.');
      }
    });

    // Crests fail often on the college boards, where the team row names an
    // image that was never uploaded. Dropping the broken image reveals the
    // monogram behind it. Capture phase: `error` does not bubble.
    document.addEventListener('error', function (e) {
      var img = e.target;

      if (img && img.tagName === 'IMG' && img.parentNode &&
          img.parentNode.classList.contains('tma-crest')) {
        img.parentNode.removeChild(img);
      }
    }, true);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeMenu();
        closeAddDrawer();
        return;
      }

      // Enter saves the row being edited, so the grid is keyboard-usable.
      var t = e.target;
      if (e.key === 'Enter' && t.hasAttribute && t.hasAttribute('data-tma-row')) {
        e.preventDefault();
        saveRow(t.getAttribute('data-tma-row'));
      }
    });

    var grid = $('tmaGridTable');
    if (grid) {
      grid.addEventListener('contextmenu', function (e) {
        var row = e.target.closest ? e.target.closest('tr[data-tma-row-id]') : null;
        if (!row) return;
        e.preventDefault();
        contextMenu(row, e.clientX, e.clientY);
      });

      // Touch devices have no right-click, so long-press opens the same menu.
      var timer = null;
      grid.addEventListener('touchstart', function (e) {
        var row = e.target.closest ? e.target.closest('tr[data-tma-row-id]') : null;
        if (!row) return;
        var touch = e.touches[0];
        timer = setTimeout(function () {
          contextMenu(row, touch.clientX, touch.clientY);
        }, 550);
      }, { passive: true });

      ['touchend', 'touchmove', 'touchcancel'].forEach(function (evt) {
        grid.addEventListener(evt, function () {
          if (timer) { clearTimeout(timer); timer = null; }
        }, { passive: true });
      });
    }

    bindClick('tmaAddBtn', addRow);
    bindClick('tmaAddRowOpen', openAddDrawer);
    document.addEventListener('click', function (e) {
      if (e.target.closest && e.target.closest('[data-tma-drawer-close]')) {
        closeAddDrawer();
      }
    });

    bindClick('tmaIssueSaveBtn', addIssue);
    bindClick('tmaRolloverBtn', rollover);
    bindClick('tmaAnalyzeBtn', analyze);
    bindClick('tmaWlEdit', editWinLoss);
    bindClick('tmaWlRefresh', function () {
      loadPanel((state.panel && state.panel.day) || state.day);
    });

    window.addEventListener('resize', closeMenu);
  }

  function bindClick(id, handler) {
    var el = $(id);
    if (el) el.addEventListener('click', handler);
  }

  /* ------------------------------------------------------------------- boot */

  /**
   * Toggle a compact pinned look once the board bar sticks under the site
   * header. The sentinel sits just above the section; when it scrolls past the
   * header offset, the bar is pinned.
   */
  function initBoardSticky() {
    var sticky = document.querySelector('.tma-board-sticky');
    if (!sticky || !('IntersectionObserver' in window)) return;

    var sentinel = document.createElement('div');
    sentinel.className = 'tma-board-sticky-sentinel';
    sentinel.setAttribute('aria-hidden', 'true');
    sticky.parentNode.insertBefore(sentinel, sticky);

    var top = getComputedStyle(sticky).getPropertyValue('--tma-sticky-top').trim() || '93px';
    var observer = new IntersectionObserver(function (entries) {
      sticky.classList.toggle('is-pinned', !entries[0].isIntersecting);
    }, { root: null, rootMargin: '-' + top + ' 0px 0px 0px', threshold: 0 });

    observer.observe(sentinel);
  }

  function boot() {
    bind();
    initBoardSticky();
    if (state.bundle) {
      render();
    } else {
      load();
    }
  }

  // Boot straight away if the document is already parsed; waiting on
  // DOMContentLoaded alone would leave the grid blank whenever this script
  // arrives late.
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
