(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3600 : 2400,
    });
  }

  function esc(s) {
    return jQuery('<div>').text(s == null ? '' : String(s)).html();
  }

  function bucketBadge(bucket) {
    var b = (bucket || 'other').toLowerCase();
    var cls = 't4d-badge t4d-badge-other';
    if (b === 'overall') cls = 't4d-badge t4d-badge-overall';
    else if (b === 'misc') cls = 't4d-badge t4d-badge-misc';
    else if (b === 'discard') cls = 't4d-badge t4d-badge-discard';
    return '<span class="' + cls + '">' + esc(b) + '</span>';
  }

  function init() {
    var root = document.getElementById('t4d-root');
    if (!root || typeof jQuery === 'undefined' || !jQuery.fn.DataTable) return;
    if (typeof axios === 'undefined') {
      toast('error', 'Axios failed to load');
      return;
    }

    var cfg = window.Twominutes4dConfig || {};
    var csrf = cfg.csrfToken || root.getAttribute('data-csrf') || '';
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';

    var state = {
      premium: false,
      surface: '',
      ctxRow: null,
    };

    var $table = jQuery('#t4dTable');
    var menu = document.getElementById('t4dContextMenu');
    var sportSel = root.querySelector('[data-t4d-sport]');
    var weekSel = root.querySelector('[data-t4d-week]');
    var dateSel = root.querySelector('[data-t4d-date]');
    var tcSel = root.querySelector('[data-t4d-tc]');
    var teamInput = root.querySelector('[data-t4d-team]');
    var fileInput = root.querySelector('[data-t4d-file]');
    var metaEl = root.querySelector('[data-t4d-meta]');
    var importBtn = root.querySelector('[data-t4d-import]');
    var gradeBtn = root.querySelector('[data-t4d-grade]');
    var addBtn = root.querySelector('[data-t4d-add]');
    var bananaTeamSel = root.querySelector('[data-t4d-banana-team]');
    var bananaTypeSel = root.querySelector('[data-t4d-banana-type]');
    var bananaLoadBtn = root.querySelector('[data-t4d-banana-load]');
    var bananaOut = root.querySelector('[data-t4d-banana-out]');

    function filters() {
      return {
        sport: sportSel ? sportSel.value : 'cfb',
        game_date: dateSel ? dateSel.value : '',
        sport_week: weekSel ? weekSel.value : '',
        tc: tcSel ? tcSel.value : '',
        team: teamInput ? teamInput.value.trim() : '',
        surface: state.surface || '',
        premium: state.premium ? 1 : 0,
      };
    }

    function recordUrl(uuid) {
      var base = (cfg.storeUrl || root.getAttribute('data-store-url') || '/api/v1/twominutes-4d/records').replace(/\/$/, '');
      return base + '/' + encodeURIComponent(uuid);
    }

    function roleUpdateUrl(uuid) {
      var base = (cfg.roleUpdateUrl || '/api/v1/twominutes-4d').replace(/\/$/, '');
      return base + '/' + encodeURIComponent(uuid) + '/role';
    }

    var dt = $table.DataTable({
      processing: true,
      serverSide: true,
      searching: true,
      pageLength: 25,
      lengthMenu: [10, 25, 50, 100, 250],
      order: [[0, 'desc']],
      ajax: {
        url: cfg.datatableUrl || root.getAttribute('data-datatable-url'),
        type: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
        data: function (d) {
          return Object.assign(d, filters());
        },
        error: function () {
          toast('error', 'Unable to load 2mins from 4D rows');
        },
      },
      columns: [
        { data: 'game_date' },
        {
          data: 'sport_week',
          render: function (v) {
            return v === null || v === undefined || v === '' ? '—' : v;
          },
        },
        { data: 'rot' },
        { data: 'tc' },
        { data: 'team' },
        {
          data: 'mrt',
          render: function (v) {
            return v == null || String(v).trim() === '' ? '—' : esc(v);
          },
        },
        {
          data: 'loss_1',
          render: function (v) {
            return v == null || String(v).trim() === '' ? '—' : esc(v);
          },
        },
        {
          data: 'loss_2',
          render: function (v) {
            return v == null || String(v).trim() === '' ? '—' : esc(v);
          },
        },
        {
          data: 'type',
          render: function (v) {
            return v == null || String(v).trim() === '' ? '—' : esc(v);
          },
        },
        { data: 'streak' },
        {
          data: 'qualify_bucket',
          orderable: false,
          render: function (v) {
            return bucketBadge(v);
          },
        },
        {
          data: 'is_national_tv',
          orderable: false,
          render: function (v) {
            return v ? 'Y' : '—';
          },
        },
        {
          data: 'is_top24',
          orderable: false,
          render: function (v) {
            return v ? 'Y' : '—';
          },
        },
        {
          data: 'role',
          orderable: true,
          render: function (data, type, row) {
            if (type !== 'display') return data || '';
            var label = data && String(data).trim() !== '' ? String(data) : 'Add role…';
            var empty = !data || String(data).trim() === '';
            return (
              '<button type="button" class="t4d-role-btn' + (empty ? ' is-empty' : '') + '"' +
              ' data-t4d-edit-role data-uuid="' + (row.uuid || '') + '">' +
              esc(label) +
              '</button>'
            );
          },
        },
        { data: 'current_line' },
        {
          data: 'avg_line',
          render: function (v) {
            return v == null || String(v).trim() === '' ? '—' : esc(v);
          },
        },
        {
          data: 'avg_ld',
          render: function (v) {
            return v == null || String(v).trim() === '' ? '—' : esc(v);
          },
        },
        {
          data: 'this_year',
          render: function (v) {
            return v == null || String(v).trim() === '' ? '—' : esc(v);
          },
        },
        { data: 'pct' },
        { data: 'su_grade' },
        { data: 'ats_grade' },
        { data: 'ou_grade' },
        {
          data: null,
          orderable: false,
          searchable: false,
          className: 't4d-col-actions',
          render: function (_, __, row) {
            return (
              '<div class="t4d-actions">' +
              '<button type="button" class="t4d-action-btn" data-t4d-edit data-uuid="' + esc(row.uuid) + '">Edit</button>' +
              '<button type="button" class="t4d-action-btn is-danger" data-t4d-delete data-uuid="' + esc(row.uuid) + '">Del</button>' +
              '</div>'
            );
          },
        },
      ],
      createdRow: function (row, data) {
        row.setAttribute('data-uuid', data.uuid || '');
        row.setAttribute('data-team', data.team || '');
        row.setAttribute('data-role', data.role || '');
      },
    });

    function editRole(row) {
      if (!row || !row.uuid || typeof Swal === 'undefined') return;
      Swal.fire({
        title: 'Edit Role',
        html: '<p style="margin:0 0 8px;font-size:13px;color:#64748b;">Polish connection text for <strong>' +
          esc(row.team || 'team') + '</strong></p>',
        input: 'textarea',
        inputValue: row.role || '',
        inputAttributes: { 'aria-label': 'Role text', rows: 3 },
        showCancelButton: true,
        confirmButtonText: 'Save',
        confirmButtonColor: '#ff6b2c',
        preConfirm: function (value) {
          return axios.put(roleUpdateUrl(row.uuid), { role: value == null ? '' : String(value) })
            .then(function (res) {
              if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Update failed');
              return res.data.data || {};
            })
            .catch(function (err) {
              Swal.showValidationMessage(
                (err.response && err.response.data && err.response.data.message) || err.message || 'Unable to update role'
              );
            });
        },
      }).then(function (result) {
        if (!result.isConfirmed) return;
        toast('success', 'Role updated');
        dt.ajax.reload(null, false);
      });
    }

    function destroyTeamSelect() {
      if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) return;
      var $sel = jQuery('#t4d-f-team');
      if ($sel.length && $sel.hasClass('select2-hidden-accessible')) {
        $sel.select2('destroy');
      }
    }

    function loadTeamOptions(sport, selected) {
      var url = cfg.teamsUrl || root.getAttribute('data-teams-url') || '/api/v1/twominutes-4d/teams';
      return axios.get(url, { params: { sport: sport } }).then(function (res) {
        var teams = (res.data && res.data.data && res.data.data.teams) ? res.data.data.teams : [];
        var html = '<option value="">Select team…</option>';
        var selectedKey = String(selected || '').trim().toUpperCase();
        var found = false;
        teams.forEach(function (t) {
          var name = t && t.name ? String(t.name) : '';
          if (!name) return;
          var isSel = name.toUpperCase() === selectedKey;
          if (isSel) found = true;
          html += '<option value="' + esc(name) + '"' + (isSel ? ' selected' : '') + '>' + esc(name) + '</option>';
        });
        if (selected && !found) {
          html += '<option value="' + esc(selected) + '" selected>' + esc(selected) + '</option>';
        }
        return html;
      });
    }

    function wireTeamSelect() {
      if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) return;
      var $sel = jQuery('#t4d-f-team');
      if (!$sel.length) return;
      destroyTeamSelect();
      $sel.select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Search team…',
        allowClear: true,
        tags: true,
        dropdownParent: jQuery('.swal2-container').length ? jQuery('.swal2-container') : jQuery('body'),
      });
      $sel.off('change.t4dTop24').on('change.t4dTop24', function () {
        syncTop24Checkbox(String($sel.val() || '').trim());
      });
    }

    function syncTop24Checkbox(teamName) {
      var box = document.getElementById('t4d-f-t24');
      if (!box) return;
      var sport = sportSel ? sportSel.value : 'cfb';
      if (sport !== 'cfb') {
        return;
      }
      if (!teamName) {
        box.checked = false;
        return;
      }
      var url = cfg.top24Url || root.getAttribute('data-top24-url') || '/api/v1/twominutes-4d/top24';
      axios.get(url, { params: { team: teamName } })
        .then(function (res) {
          var data = (res.data && res.data.data) ? res.data.data : {};
          box.checked = !!data.is_top24;
        })
        .catch(function () {
          /* soft-fail — leave checkbox as-is */
        });
    }

    function destroyBananaTeamSelect() {
      if (!window.jQuery || !jQuery.fn || !jQuery.fn.select2) return;
      var $sel = jQuery(bananaTeamSel);
      if ($sel.length && $sel.hasClass('select2-hidden-accessible')) {
        $sel.select2('destroy');
      }
    }

    function wireBananaTeamSelect() {
      if (!bananaTeamSel || !window.jQuery || !jQuery.fn || !jQuery.fn.select2) return;
      destroyBananaTeamSelect();
      jQuery(bananaTeamSel).select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Search team…',
        allowClear: true,
        tags: true,
        dropdownParent: jQuery('body'),
      });
    }

    function refreshBananaTeams(keepSelected) {
      if (!bananaTeamSel) return Promise.resolve();
      var sport = sportSel ? sportSel.value : 'cfb';
      var selected = keepSelected ? String(jQuery(bananaTeamSel).val() || '').trim() : '';
      return loadTeamOptions(sport, selected).then(function (html) {
        destroyBananaTeamSelect();
        bananaTeamSel.innerHTML = html;
        wireBananaTeamSelect();
      }).catch(function () {
        toast('error', 'Could not load banana team list');
      });
    }

    function renderBananaSplits(data) {
      if (!bananaOut) return;
      if (!data) {
        bananaOut.innerHTML = '';
        return;
      }
      var overall = data.overall || {};
      var lanes = data.lanes || {};
      var chips = [
        { key: 'Overall', rec: overall.record || '0-0' },
        { key: 'Top 24', rec: (lanes.top24 && lanes.top24.record) || '0-0' },
        { key: 'On TV', rec: (lanes.tv && lanes.tv.record) || '0-0' },
        { key: 'P√', rec: (lanes.play && lanes.play.record) || '0-0' },
        { key: 'Px', rec: (lanes.px && lanes.px.record) || '0-0' },
      ];
      var html = '<span class="t4d-banana-meta">'
        + esc(data.team || '') + ' · ' + esc(String(data.type || 'ats').toUpperCase())
        + ' · ' + esc(String(data.graded_rows || 0)) + ' graded</span>';
      chips.forEach(function (c) {
        html += '<span class="t4d-banana-chip"><span>' + esc(c.key) + '</span> ' + esc(c.rec) + '</span>';
      });
      bananaOut.innerHTML = html;
    }

    function loadBananaSplits() {
      if (!bananaLoadBtn) return;
      var team = bananaTeamSel ? String(jQuery(bananaTeamSel).val() || bananaTeamSel.value || '').trim() : '';
      if (!team) {
        toast('error', 'Pick a team for banana splits');
        return;
      }
      var url = cfg.bananaSplitsUrl || root.getAttribute('data-banana-url') || '/api/v1/twominutes-4d/banana-splits';
      bananaLoadBtn.disabled = true;
      axios.get(url, {
        params: {
          sport: sportSel ? sportSel.value : 'cfb',
          team: team,
          type: bananaTypeSel ? bananaTypeSel.value : 'ats',
          week: weekSel && weekSel.value ? weekSel.value : undefined,
        },
      }).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Banana splits failed');
        }
        renderBananaSplits(res.data.data || {});
      }).catch(function (err) {
        toast('error', (err.response && err.response.data && err.response.data.message) || err.message || 'Banana splits failed');
      }).finally(function () {
        bananaLoadBtn.disabled = false;
      });
    }

    function editRow(row, isNew) {
      if (typeof Swal === 'undefined') return;
      var sport = sportSel ? sportSel.value : 'cfb';
      var currentTeam = row.team || '';
      var currentDate = row.game_date || '';
      function fVal(key) {
        var v = row[key];
        return v == null ? '' : String(v);
      }

      Swal.fire({
        title: isNew ? 'Add row' : 'Edit row',
        width: Math.min(640, window.innerWidth - 24),
        html:
          '<div class="t4d-swal-grid">' +
          '<label class="t4d-swal-field t4d-swal-team-wrap t4d-swal-span2"><span>Team</span>' +
          '<select id="t4d-f-team"><option value="">Loading teams…</option></select></label>' +
          '<label class="t4d-swal-field"><span>MRT</span>' +
          '<input id="t4d-f-mrt" class="swal2-input" value="' + esc(fVal('mrt')) + '" placeholder="e.g. 10-0"></label>' +
          '<label class="t4d-swal-field"><span>One Loss</span>' +
          '<input id="t4d-f-loss1" class="swal2-input" value="' + esc(fVal('loss_1')) + '" placeholder="e.g. 8-1"></label>' +
          '<label class="t4d-swal-field"><span>Two Loss</span>' +
          '<input id="t4d-f-loss2" class="swal2-input" value="' + esc(fVal('loss_2')) + '" placeholder="e.g. 11-2"></label>' +
          '<label class="t4d-swal-field"><span>Type</span>' +
          '<input id="t4d-f-type" class="swal2-input" value="' + esc(fVal('type')) + '" placeholder="ATS / OUATS / SU"></label>' +
          '<label class="t4d-swal-field"><span>Streak</span>' +
          '<input id="t4d-f-streak" class="swal2-input" value="' + esc(fVal('streak')) + '" placeholder="e.g. 10-2"></label>' +
          '<label class="t4d-swal-field"><span>Role (The Good)</span>' +
          '<input id="t4d-f-role" class="swal2-input" value="' + esc(fVal('role')) + '"></label>' +
          '<label class="t4d-swal-field"><span>TC</span>' +
          '<input id="t4d-f-tc" class="swal2-input" value="' + esc(fVal('tc')) + '"></label>' +
          '<label class="t4d-swal-field"><span>Line</span>' +
          '<input id="t4d-f-line" class="swal2-input" value="' + esc(fVal('current_line')) + '"></label>' +
          '<label class="t4d-swal-field"><span>Avg Line</span>' +
          '<input id="t4d-f-avg-line" class="swal2-input" value="' + esc(fVal('avg_line')) + '"></label>' +
          '<label class="t4d-swal-field"><span>Avg LDiff</span>' +
          '<input id="t4d-f-avg-ld" class="swal2-input" value="' + esc(fVal('avg_ld')) + '"></label>' +
          '<label class="t4d-swal-field"><span>YTD</span>' +
          '<input id="t4d-f-ytd" class="swal2-input" value="' + esc(fVal('this_year')) + '" placeholder="e.g. 11-3"></label>' +
          '<label class="t4d-swal-field"><span>Game date</span>' +
          '<input id="t4d-f-date" type="date" value="' + esc(currentDate) + '"></label>' +
          '<label class="t4d-swal-check"><input type="checkbox" id="t4d-f-tv"' + (row.is_national_tv ? ' checked' : '') + '> National TV</label>' +
          '<label class="t4d-swal-check"><input type="checkbox" id="t4d-f-t24"' + (row.is_top24 ? ' checked' : '') + '> Top 24</label>' +
          '</div>',
        showCancelButton: true,
        confirmButtonText: 'Save',
        confirmButtonColor: '#ff6b2c',
        focusConfirm: false,
        didOpen: function () {
          loadTeamOptions(sport, currentTeam)
            .then(function (html) {
              var sel = document.getElementById('t4d-f-team');
              if (sel) sel.innerHTML = html;
              wireTeamSelect();
              if (sport === 'cfb' && currentTeam) {
                syncTop24Checkbox(currentTeam);
              }
            })
            .catch(function () {
              var sel = document.getElementById('t4d-f-team');
              if (!sel) return;
              sel.innerHTML = '<option value="">Select team…</option>' +
                (currentTeam ? '<option value="' + esc(currentTeam) + '" selected>' + esc(currentTeam) + '</option>' : '');
              wireTeamSelect();
              toast('error', 'Could not load team list');
            });
        },
        willClose: function () {
          destroyTeamSelect();
        },
        preConfirm: function () {
          var teamEl = document.getElementById('t4d-f-team');
          var teamVal = teamEl ? String(teamEl.value || '').trim() : '';
          function inp(id) {
            var el = document.getElementById(id);
            return el ? String(el.value || '').trim() : '';
          }
          var payload = {
            sport: sport,
            team: teamVal,
            mrt: inp('t4d-f-mrt'),
            loss_1: inp('t4d-f-loss1'),
            loss_2: inp('t4d-f-loss2'),
            type: inp('t4d-f-type'),
            streak: inp('t4d-f-streak'),
            role: inp('t4d-f-role'),
            tc: inp('t4d-f-tc'),
            current_line: inp('t4d-f-line'),
            avg_line: inp('t4d-f-avg-line'),
            avg_ld: inp('t4d-f-avg-ld'),
            this_year: inp('t4d-f-ytd'),
            game_date: inp('t4d-f-date'),
            is_national_tv: document.getElementById('t4d-f-tv').checked ? 1 : 0,
            is_top24: document.getElementById('t4d-f-t24').checked ? 1 : 0,
          };
          if (!payload.team) {
            Swal.showValidationMessage('Team is required');
            return false;
          }
          var req = isNew
            ? axios.post(cfg.storeUrl || root.getAttribute('data-store-url'), payload)
            : axios.put(recordUrl(row.uuid), payload);
          return req
            .then(function (res) {
              if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Save failed');
              return res.data;
            })
            .catch(function (err) {
              Swal.showValidationMessage(
                (err.response && err.response.data && err.response.data.message) || err.message || 'Save failed'
              );
            });
        },
      }).then(function (result) {
        if (!result.isConfirmed) return;
        toast('success', isNew ? 'Row added' : 'Row updated');
        refreshMeta();
        dt.ajax.reload(null, false);
      });
    }

    function deleteRow(row) {
      if (!row || !row.uuid || typeof Swal === 'undefined') return;
      Swal.fire({
        title: 'Delete row?',
        text: (row.team || 'This row') + (row.streak ? ' · ' + row.streak : ''),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Delete',
        confirmButtonColor: '#b91c1c',
      }).then(function (result) {
        if (!result.isConfirmed) return;
        axios.delete(recordUrl(row.uuid))
          .then(function (res) {
            if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Delete failed');
            toast('success', 'Row deleted');
            refreshMeta();
            dt.ajax.reload(null, false);
          })
          .catch(function (err) {
            toast('error', (err.response && err.response.data && err.response.data.message) || err.message || 'Delete failed');
          });
      });
    }

    $table.on('click', '[data-t4d-edit-role]', function (e) {
      e.preventDefault();
      e.stopPropagation();
      editRole(dt.row(jQuery(this).closest('tr')).data());
    });
    $table.on('click', '[data-t4d-edit]', function (e) {
      e.preventDefault();
      editRow(dt.row(jQuery(this).closest('tr')).data(), false);
    });
    $table.on('click', '[data-t4d-delete]', function (e) {
      e.preventDefault();
      deleteRow(dt.row(jQuery(this).closest('tr')).data());
    });

    function hideMenu() {
      if (!menu) return;
      menu.hidden = true;
      menu.style.display = 'none';
    }

    function showMenu(x, y, row) {
      if (!menu) return;
      state.ctxRow = row;
      menu.hidden = false;
      menu.style.display = 'block';
      menu.style.left = x + 'px';
      menu.style.top = y + 'px';
    }

    $table.on('contextmenu', 'tbody tr', function (e) {
      e.preventDefault();
      var row = dt.row(this).data();
      if (!row) return;
      showMenu(e.clientX, e.clientY, row);
    });

    document.addEventListener('click', hideMenu);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') hideMenu();
    });

    if (menu) {
      menu.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-t4d-ctx]');
        if (!btn || !state.ctxRow) return;
        var action = btn.getAttribute('data-t4d-ctx');
        if (action === 'edit-role') editRole(state.ctxRow);
        else if (action === 'edit') editRow(state.ctxRow, false);
        else if (action === 'delete') deleteRow(state.ctxRow);
        else if (action === 'copy-team' && navigator.clipboard) {
          navigator.clipboard.writeText(state.ctxRow.team || '').then(function () {
            toast('success', 'Copied');
          });
        }
        hideMenu();
      });
    }

    root.querySelectorAll('[data-t4d-view]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        root.querySelectorAll('[data-t4d-view],[data-t4d-surface]').forEach(function (t) {
          t.classList.remove('active');
        });
        tab.classList.add('active');
        state.premium = tab.getAttribute('data-t4d-view') === 'premium';
        state.surface = state.premium ? 'overall' : '';
        dt.order(state.premium ? [[2, 'asc']] : [[0, 'desc']]).draw();
      });
    });

    root.querySelectorAll('[data-t4d-surface]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        root.querySelectorAll('[data-t4d-view],[data-t4d-surface]').forEach(function (t) {
          t.classList.remove('active');
        });
        tab.classList.add('active');
        state.premium = false;
        state.surface = tab.getAttribute('data-t4d-surface') || '';
        dt.ajax.reload();
      });
    });

    var applyBtn = root.querySelector('[data-t4d-apply]');
    var resetBtn = root.querySelector('[data-t4d-reset]');
    if (applyBtn) applyBtn.addEventListener('click', function () { dt.ajax.reload(); });
    if (weekSel) {
      weekSel.addEventListener('change', function () {
        // Week is a Tue–Mon date window — clear single date so filters don't fight.
        if (weekSel.value !== '' && dateSel) dateSel.value = '';
      });
    }
    if (dateSel) {
      dateSel.addEventListener('change', function () {
        if (dateSel.value !== '' && weekSel) weekSel.value = '';
      });
    }
    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (dateSel) dateSel.value = '';
        if (weekSel) weekSel.value = '';
        if (tcSel) tcSel.value = '';
        if (teamInput) teamInput.value = '';
        state.surface = '';
        state.premium = false;
        root.querySelectorAll('[data-t4d-view],[data-t4d-surface]').forEach(function (t) {
          t.classList.remove('active');
        });
        var raw = root.querySelector('[data-t4d-view="raw"]');
        if (raw) raw.classList.add('active');
        dt.ajax.reload();
      });
    }
    if (sportSel) {
      sportSel.addEventListener('change', function () {
        refreshMeta();
        refreshBananaTeams(false);
        if (bananaOut) bananaOut.innerHTML = '';
        dt.ajax.reload();
      });
    }

    function refreshMeta() {
      axios.get(cfg.metaUrl || root.getAttribute('data-meta-url'), {
        params: { sport: sportSel ? sportSel.value : 'cfb' },
      }).then(function (res) {
        if (!res.data || !res.data.status) return;
        var data = res.data.data || {};
        if (metaEl) {
          var files = Array.isArray(data.filenames) && data.filenames.length
            ? ' · last files: ' + data.filenames.slice(0, 3).join(', ')
            : '';
          metaEl.innerHTML = 'Loaded rows: <strong>' + (data.total || 0) + '</strong>' + esc(files);
        }
        if (dateSel && Array.isArray(data.dates)) {
          var current = dateSel.value;
          var html = '<option value="">All dates</option>';
          data.dates.forEach(function (d) {
            html += '<option value="' + d + '"' + (current === d ? ' selected' : '') + '>' + d + '</option>';
          });
          dateSel.innerHTML = html;
        }
        if (weekSel && Array.isArray(data.weeks)) {
          var curW = weekSel.value;
          var wh = '<option value="">All weeks</option>';
          data.weeks.forEach(function (w) {
            wh += '<option value="' + w.week + '"' + (String(curW) === String(w.week) ? ' selected' : '') + '>' +
              esc(w.label) + '</option>';
          });
          weekSel.innerHTML = wh;
        }
      }).catch(function () {});
    }

    if (importBtn) {
      importBtn.addEventListener('click', function () {
        if (!fileInput || !fileInput.files || !fileInput.files[0]) {
          toast('error', 'Choose a .txt / .csv / .xlsx file first');
          return;
        }
        var fd = new FormData();
        fd.append('file', fileInput.files[0]);
        fd.append('sport', sportSel ? sportSel.value : 'cfb');
        importBtn.disabled = true;
        axios.post(cfg.importUrl || root.getAttribute('data-import-url'), fd, {
          headers: { 'Content-Type': 'multipart/form-data' },
        }).then(function (res) {
          if (!res.data || !res.data.status) {
            throw new Error((res.data && res.data.message) || 'Import failed');
          }
          toast('success', res.data.message || 'Imported');
          fileInput.value = '';
          refreshMeta();
          dt.ajax.reload();
        }).catch(function (err) {
          toast('error', (err.response && err.response.data && err.response.data.message) || err.message || 'Import failed');
        }).finally(function () {
          importBtn.disabled = false;
        });
      });
    }

    if (gradeBtn) {
      gradeBtn.addEventListener('click', function () {
        var sport = sportSel ? sportSel.value : 'cfb';
        if (sport !== 'cfb' && sport !== 'nfl') {
          toast('error', 'Grade week is for CFB / NFL');
          return;
        }
        gradeBtn.disabled = true;
        axios.post(cfg.gradeUrl || root.getAttribute('data-grade-url'), {
          sport: sport,
          sport_week: weekSel && weekSel.value !== '' ? weekSel.value : null,
          game_date: dateSel && dateSel.value !== '' ? dateSel.value : null,
        }).then(function (res) {
          if (!res.data || !res.data.status) {
            throw new Error((res.data && res.data.message) || 'Grade failed');
          }
          toast('success', res.data.message || 'Graded');
          dt.ajax.reload(null, false);
        }).catch(function (err) {
          toast('error', (err.response && err.response.data && err.response.data.message) || err.message || 'Grade failed');
        }).finally(function () {
          gradeBtn.disabled = false;
        });
      });
    }

    if (addBtn) {
      addBtn.addEventListener('click', function () {
        editRow({
          team: '', streak: '', role: '', tc: 'Overall', game_date: '',
          mrt: '', loss_1: '', loss_2: '', type: '', current_line: '',
          avg_line: '', avg_ld: '', this_year: '',
          is_national_tv: false, is_top24: false,
        }, true);
      });
    }

    if (bananaLoadBtn) {
      bananaLoadBtn.addEventListener('click', loadBananaSplits);
    }

    refreshMeta();
    refreshBananaTeams(false);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
