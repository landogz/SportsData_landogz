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
      ctxRow: null,
    };

    var $table = jQuery('#t4dTable');
    var menu = document.getElementById('t4dContextMenu');
    var sportSel = root.querySelector('[data-t4d-sport]');
    var dateSel = root.querySelector('[data-t4d-date]');
    var tcSel = root.querySelector('[data-t4d-tc]');
    var teamInput = root.querySelector('[data-t4d-team]');
    var fileInput = root.querySelector('[data-t4d-file]');
    var metaEl = root.querySelector('[data-t4d-meta]');
    var importBtn = root.querySelector('[data-t4d-import]');

    function filters() {
      return {
        sport: sportSel ? sportSel.value : 'nba',
        game_date: dateSel ? dateSel.value : '',
        tc: tcSel ? tcSel.value : '',
        team: teamInput ? teamInput.value.trim() : '',
        premium: state.premium ? 1 : 0,
      };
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
        { data: 'rot' },
        { data: 'tc' },
        { data: 'team' },
        { data: 'mrt' },
        { data: 'streak' },
        {
          data: 'role',
          orderable: true,
          render: function (data, type, row) {
            if (type !== 'display') return data || '';
            var label = data && String(data).trim() !== '' ? String(data) : 'Add role…';
            var empty = !data || String(data).trim() === '';
            return (
              '<button type="button" class="t4d-role-btn' + (empty ? ' is-empty' : '') + '"' +
              ' data-t4d-edit-role data-uuid="' + (row.uuid || '') + '"' +
              ' title="Edit role text">' +
              jQuery('<div>').text(label).html() +
              '</button>'
            );
          },
        },
        { data: 'current_line' },
        { data: 'avg_line' },
        { data: 'avg_ld' },
        { data: 'this_year' },
        { data: 'overall' },
        { data: 'pct' },
        { data: 'criteria_num' },
        { data: 'criteria_code' },
      ],
      createdRow: function (row, data) {
        row.setAttribute('data-uuid', data.uuid || '');
        row.setAttribute('data-team', data.team || '');
        row.setAttribute('data-role', data.role || '');
      },
    });

    function roleUpdateUrl(uuid) {
      var base = (cfg.roleUpdateUrl || root.getAttribute('data-role-update-url') || '/api/v1/twominutes-4d').replace(/\/$/, '');
      return base + '/' + encodeURIComponent(uuid) + '/role';
    }

    function editRole(row) {
      if (!row || !row.uuid || typeof Swal === 'undefined') return;
      Swal.fire({
        title: 'Edit Role',
        html: '<p style="margin:0 0 8px;font-size:13px;color:#64748b;">Polish the middle connection text for <strong>' +
          jQuery('<div>').text(row.team || 'team').html() + '</strong></p>',
        input: 'textarea',
        inputValue: row.role || '',
        inputAttributes: {
          'aria-label': 'Role text',
          rows: 3,
        },
        inputPlaceholder: 'Role / connection text…',
        showCancelButton: true,
        confirmButtonText: 'Save',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#ff6b2c',
        focusConfirm: false,
        preConfirm: function (value) {
          return axios.put(roleUpdateUrl(row.uuid), { role: value == null ? '' : String(value) })
            .then(function (res) {
              if (!res.data || !res.data.status) {
                throw new Error((res.data && res.data.message) || 'Update failed');
              }
              return res.data.data || {};
            })
            .catch(function (err) {
              var msg = (err.response && err.response.data && err.response.data.message) ||
                err.message ||
                'Unable to update role';
              Swal.showValidationMessage(msg);
            });
        },
      }).then(function (result) {
        if (!result.isConfirmed) return;
        toast('success', 'Role updated');
        dt.ajax.reload(null, false);
      });
    }

    $table.on('click', '[data-t4d-edit-role]', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var tr = jQuery(this).closest('tr');
      var row = dt.row(tr).data();
      editRole(row);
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
        if (action === 'edit-role') {
          editRole(state.ctxRow);
          hideMenu();
          return;
        }
        var text = action === 'copy-role' ? (state.ctxRow.role || '') : (state.ctxRow.team || '');
        if (navigator.clipboard && text) {
          navigator.clipboard.writeText(text).then(function () {
            toast('success', 'Copied');
          });
        }
        hideMenu();
      });
    }

    root.querySelectorAll('[data-t4d-view]').forEach(function (tab) {
      tab.addEventListener('click', function () {
        root.querySelectorAll('[data-t4d-view]').forEach(function (t) { t.classList.remove('active'); });
        tab.classList.add('active');
        state.premium = tab.getAttribute('data-t4d-view') === 'premium';
        // Premium uses fixed sort server-side
        dt.order(state.premium ? [[1, 'asc']] : [[0, 'desc']]).draw();
      });
    });

    var applyBtn = root.querySelector('[data-t4d-apply]');
    var resetBtn = root.querySelector('[data-t4d-reset]');
    if (applyBtn) applyBtn.addEventListener('click', function () { dt.ajax.reload(); });
    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (dateSel) dateSel.value = '';
        if (tcSel) tcSel.value = '';
        if (teamInput) teamInput.value = '';
        dt.ajax.reload();
      });
    }
    if (sportSel) {
      sportSel.addEventListener('change', function () {
        refreshMeta();
        dt.ajax.reload();
      });
    }

    function refreshMeta() {
      axios.get(cfg.metaUrl || root.getAttribute('data-meta-url'), {
        params: { sport: sportSel ? sportSel.value : 'nba' },
      }).then(function (res) {
        if (!res.data || !res.data.status) return;
        var data = res.data.data || {};
        if (metaEl) {
          metaEl.innerHTML = 'Loaded rows: <strong>' + (data.total || 0) + '</strong>';
        }
        if (dateSel && Array.isArray(data.dates)) {
          var current = dateSel.value;
          var html = '<option value="">All dates</option>';
          data.dates.forEach(function (d) {
            html += '<option value="' + d + '"' + (current === d ? ' selected' : '') + '>' + d + '</option>';
          });
          dateSel.innerHTML = html;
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
        fd.append('sport', sportSel ? sportSel.value : 'nba');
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
          var msg = (err.response && err.response.data && err.response.data.message) ||
            err.message ||
            'Import failed';
          toast('error', msg);
        }).finally(function () {
          importBtn.disabled = false;
        });
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
