(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3400 : 2200,
    });
  }

  function esc(str) {
    return jQuery('<div>').text(str == null ? '' : String(str)).html();
  }

  function firstError(err) {
    var data = err && err.response && err.response.data;
    if (!data) return 'Request failed';
    if (data.message) return data.message;
    if (data.errors) {
      var keys = Object.keys(data.errors);
      if (keys.length && data.errors[keys[0]] && data.errors[keys[0]][0]) {
        return data.errors[keys[0]][0];
      }
    }
    return 'Request failed';
  }

  function init() {
    var root = document.getElementById('users-root');
    if (!root || typeof jQuery === 'undefined' || !jQuery.fn.DataTable) return;
    if (typeof axios === 'undefined') {
      toast('error', 'Axios failed to load');
      return;
    }

    var cfg = window.UsersAdminConfig || {};
    var csrf = cfg.csrfToken || root.getAttribute('data-csrf') || '';
    var actorId = parseInt(cfg.actorId || root.getAttribute('data-actor-id') || '0', 10) || 0;

    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';

    var state = {
      type: 'all',
      focus: '',
      ctxRow: null,
      mode: 'create',
      selected: {},
      metaPlans: [],
      metaSports: [],
    };

    var PLAN_FOCUSES = { active: true, expired: true, none: true };

    function parseBootParams() {
      try {
        var params = new URLSearchParams(window.location.search || '');
        var type = String(params.get('type') || 'all').toLowerCase();
        if (type === 'admins') type = 'admin';
        if (type === 'users') type = 'user';
        if (type !== 'admin' && type !== 'user') type = 'all';
        var focus = String(params.get('focus') || '').toLowerCase();
        if (['active', 'expired', 'none', 'logged24h'].indexOf(focus) === -1) focus = '';
        if (PLAN_FOCUSES[focus]) type = 'user';
        state.type = type;
        state.focus = focus;
      } catch (e) {
        state.type = 'all';
        state.focus = '';
      }
    }

    function syncUrl() {
      try {
        var params = new URLSearchParams();
        if (state.type && state.type !== 'all') params.set('type', state.type);
        if (state.focus) params.set('focus', state.focus);
        var qs = params.toString();
        var next = window.location.pathname + (qs ? '?' + qs : '');
        if (next !== window.location.pathname + window.location.search) {
          window.history.replaceState({}, '', next);
        }
      } catch (e) { /* ignore */ }
    }

    function setTypeUi(type) {
      state.type = type || 'all';
      root.querySelectorAll('[data-users-type]').forEach(function (b) {
        var on = b.getAttribute('data-users-type') === state.type;
        b.classList.toggle('active', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
      });
    }

    function setFocusUi(focus) {
      state.focus = focus || '';
      if (PLAN_FOCUSES[state.focus]) {
        setTypeUi('user');
      }
      root.querySelectorAll('[data-users-focus]').forEach(function (b) {
        var val = b.getAttribute('data-users-focus') || '';
        var on = val === state.focus;
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
    }

    function planBadge(row) {
      var status = row.plan_status || 'none';
      if (status === '—' || status === 'na') {
        return '<span class="users-plan-badge is-na" aria-hidden="true">—</span>';
      }
      var cls = 'is-none';
      var label = 'None';
      var focus = 'none';
      if (status === 'active') {
        cls = 'is-active';
        label = (row.subscription_plan && row.subscription_plan !== '—')
          ? String(row.subscription_plan)
          : 'Active';
        focus = 'active';
      } else if (status === 'expired') {
        cls = 'is-expired';
        label = 'Expired';
        focus = 'expired';
      }
      return (
        '<button type="button" class="users-plan-badge ' + cls + '" data-users-set-focus="' + focus + '"' +
        ' title="Filter: ' + esc(focus) + '" aria-label="Filter by ' + esc(label) + ' plan">' +
          esc(label) +
        '</button>'
      );
    }

    function relativeLogin(raw, absolute) {
      if (!raw) {
        return '<span class="users-rel-muted" title="Never">Never</span>';
      }
      var then = Date.parse(raw);
      if (!then || isNaN(then)) {
        return esc(absolute || 'Never');
      }
      var diff = Math.max(0, Date.now() - then);
      var sec = Math.floor(diff / 1000);
      var label;
      if (sec < 60) label = 'just now';
      else if (sec < 3600) label = Math.floor(sec / 60) + 'm ago';
      else if (sec < 86400) label = Math.floor(sec / 3600) + 'h ago';
      else if (sec < 86400 * 7) label = Math.floor(sec / 86400) + 'd ago';
      else if (sec < 86400 * 30) label = Math.floor(sec / (86400 * 7)) + 'w ago';
      else label = absolute || new Date(then).toLocaleDateString();
      var tip = absolute || raw;
      return '<span title="' + esc(tip) + '">' + esc(label) + '</span>';
    }

    parseBootParams();
    setTypeUi(state.type);
    setFocusUi(state.focus);
    syncUrl();

    var searchInput = root.querySelector('[data-users-search]');
    var bulkBar = root.querySelector('[data-users-bulk-bar]');
    var selectedCountEl = root.querySelector('[data-users-selected-count]');
    var selectAll = root.querySelector('[data-users-select-all]');
    var menu = document.getElementById('usersContextMenu');
    var modal = document.getElementById('usersModal');
    var form = document.getElementById('usersForm');
    var titleEl = document.querySelector('[data-users-modal-title]');
    var subEl = document.querySelector('[data-users-modal-sub]');
    var passHint = document.querySelector('[data-users-pass-hint]');
    var saveBtn = document.querySelector('[data-users-save]');
    var privilegeInput = form ? form.querySelector('[data-users-field="privilege"]') : null;
    var lastLoginWrap = document.querySelector('[data-users-last-login-wrap]');
    var lastLoginField = form ? form.querySelector('[data-users-field="last_login_display"]') : null;
    var subscriptionWrap = document.querySelector('[data-users-subscription-wrap]');
    var subPlanSelect = form ? form.querySelector('[data-users-field="subscription_plan"]') : null;
    var subExpires = form ? form.querySelector('[data-users-field="subscription_expires_at"]') : null;
    var subSport = form ? form.querySelector('[data-users-field="entitled_sport"]') : null;
    var subLevel = form ? form.querySelector('[data-users-field="permission_level"]') : null;

    function loadMeta() {
      return refreshMeta();
    }

    function toDatetimeLocal(iso) {
      if (!iso) return '';
      var d = new Date(iso);
      if (isNaN(d.getTime())) return '';
      var pad = function (n) { return String(n).padStart(2, '0'); };
      return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) +
        'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
    }

    function fillSubscriptionFields(row) {
      if (!row) return;
      if (subPlanSelect) {
        subPlanSelect.value = row.subscription_plan && row.subscription_plan !== '—'
          ? row.subscription_plan : '';
      }
      if (subExpires) subExpires.value = toDatetimeLocal(row.subscription_expires_at_raw);
      if (subLevel) subLevel.value = String(row.permission_level != null ? row.permission_level : 0);
      if (subSport) {
        var sports = Array.isArray(row.entitled_sports) ? row.entitled_sports : [];
        subSport.value = sports[0] || '';
      }
    }

    function toggleSubscriptionSection(row, mode) {
      syncSubscriptionVisibility(row, mode);
      if (mode === 'edit' && row && row.privilege === 'User') {
        fillSubscriptionFields(row);
      }
    }

    function syncSubscriptionVisibility(row, mode) {
      if (!subscriptionWrap) return;
      var isEdit = (mode || state.mode) === 'edit';
      var isUser = privilegeInput && privilegeInput.value === 'User';
      var show = isEdit && isUser;
      subscriptionWrap.hidden = !show;
      if (show && row) fillSubscriptionFields(row);
    }

    function buildSubscriptionPayload(action, extendDays) {
      var payload = { action: action || 'grant' };
      if (action === 'extend') {
        payload.extend_days = extendDays || 7;
      } else if (action === 'revoke') {
        payload.action = 'revoke';
      } else {
        payload.plan_code = subPlanSelect ? subPlanSelect.value : '';
        payload.subscription_expires_at = subExpires ? subExpires.value : '';
        payload.permission_level = subLevel ? parseInt(subLevel.value, 10) : 0;
        payload.entitled_sport = subSport ? subSport.value : '';
      }
      return payload;
    }

    function saveSubscription(action, extendDays) {
      var row = state.ctxRow;
      if (!row || !row.id) return Promise.reject(new Error('No user selected'));
      var base = (cfg.subscriptionUrl || cfg.updateUrl || '/api/v1/users').replace(/\/$/, '');
      return axios.put(
        base + '/' + encodeURIComponent(row.id) + '/subscription',
        buildSubscriptionPayload(action, extendDays)
      ).then(function (res) {
        if (res.data && res.data.data) state.ctxRow = res.data.data;
        return res;
      });
    }

    function field(name) {
      return form ? form.querySelector('[data-users-field="' + name + '"]') : null;
    }

    function setPrivilege(value) {
      var next = value === 'User' ? 'User' : 'Admin';
      if (privilegeInput) privilegeInput.value = next;
      document.querySelectorAll('[data-users-privilege]').forEach(function (btn) {
        btn.classList.toggle('is-active', btn.getAttribute('data-users-privilege') === next);
      });
      syncSubscriptionVisibility(state.ctxRow, state.mode);
    }

    function setLastLoginDisplay(row) {
      if (!lastLoginWrap || !lastLoginField) return;
      if (row && (row.last_login_at || row.last_login_at_raw)) {
        lastLoginWrap.hidden = false;
        lastLoginField.value = row.last_login_at || 'Never';
      } else if (row) {
        lastLoginWrap.hidden = false;
        lastLoginField.value = 'Never';
      } else {
        lastLoginWrap.hidden = true;
        lastLoginField.value = '';
      }
    }

    function openModal(mode, row) {
      state.mode = mode;
      state.ctxRow = row || null;
      if (!modal || !form) return;

      form.reset();
      field('id').value = row && row.id ? String(row.id) : '';

      if (mode === 'edit' && row) {
        if (titleEl) titleEl.textContent = 'Edit account';
        if (subEl) subEl.textContent = 'Update profile, privilege, or password.';
        if (passHint) passHint.textContent = '(optional)';
        field('name').value = row.name || '';
        field('email').value = row.email || '';
        field('password').required = false;
        field('password_confirmation').required = false;
        setPrivilege(row.privilege === 'User' ? 'User' : 'Admin');
        setLastLoginDisplay(row);
        toggleSubscriptionSection(row, mode);
      } else if (mode === 'view' && row) {
        if (titleEl) titleEl.textContent = 'Account details';
        if (subEl) subEl.textContent = 'Read-only snapshot of this login.';
        if (passHint) passHint.textContent = '';
        field('name').value = row.name || '';
        field('email').value = row.email || '';
        field('password').required = false;
        field('password_confirmation').required = false;
        setPrivilege(row.privilege === 'User' ? 'User' : 'Admin');
        setLastLoginDisplay(row);
        Array.prototype.forEach.call(form.elements, function (el) {
          if (el.tagName === 'BUTTON') return;
          el.disabled = true;
        });
        if (saveBtn) saveBtn.style.display = 'none';
      } else {
        if (titleEl) titleEl.textContent = 'Add account';
        if (subEl) subEl.textContent = 'Create an administrator or member login.';
        if (passHint) passHint.textContent = '';
        field('password').required = true;
        field('password_confirmation').required = true;
        setPrivilege('Admin');
        setLastLoginDisplay(null);
        toggleSubscriptionSection(null, mode);
        Array.prototype.forEach.call(form.elements, function (el) {
          el.disabled = false;
        });
        if (saveBtn) saveBtn.style.display = '';
      }

      if (mode !== 'view') {
        Array.prototype.forEach.call(form.elements, function (el) {
          el.disabled = false;
        });
        if (lastLoginField) lastLoginField.disabled = true;
        if (saveBtn) saveBtn.style.display = '';
      }

      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      var focusEl = field(mode === 'view' ? 'name' : 'name');
      if (focusEl && mode !== 'view') setTimeout(function () { focusEl.focus(); }, 50);
    }

    function closeModal() {
      if (!modal || !form) return;
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      Array.prototype.forEach.call(form.elements, function (el) {
        el.disabled = false;
      });
      if (saveBtn) saveBtn.style.display = '';
    }

    function hideMenu() {
      if (!menu) return;
      menu.style.display = 'none';
      menu.hidden = true;
    }

    function showMenu(x, y, row) {
      if (!menu || !row) return;
      state.ctxRow = row;
      menu.hidden = false;
      menu.style.display = 'block';
      var pad = 8;
      var w = menu.offsetWidth || 170;
      var h = menu.offsetHeight || 160;
      var left = Math.min(x, window.innerWidth - w - pad);
      var top = Math.min(y, window.innerHeight - h - pad);
      menu.style.left = Math.max(pad, left) + 'px';
      menu.style.top = Math.max(pad, top) + 'px';
    }

    function refreshMeta() {
      var url = cfg.metaUrl || root.getAttribute('data-meta-url');
      axios.get(url).then(function (res) {
        var data = (res.data && res.data.data) || {};
        ['total', 'admins', 'users'].forEach(function (key) {
          var el = root.querySelector('[data-stat="' + key + '"]');
          if (el && data[key] != null) el.textContent = String(data[key]);
        });
        state.metaPlans = Array.isArray(data.plans) ? data.plans : state.metaPlans;
        state.metaSports = Array.isArray(data.sports) ? data.sports : state.metaSports;
        if (subPlanSelect && state.metaPlans.length) {
          subPlanSelect.innerHTML = '<option value="">None</option>' +
            state.metaPlans.map(function (p) {
              return '<option value="' + esc(p.code) + '">' + esc(p.name || p.code) + '</option>';
            }).join('');
        }
        if (subSport && state.metaSports.length) {
          subSport.innerHTML = '<option value="">All / n/a</option>' +
            state.metaSports.map(function (s) {
              return '<option value="' + esc(s.code) + '">' + esc(s.label || s.code) + '</option>';
            }).join('');
        }
      }).catch(function () { /* keep existing counts */ });
    }

    function personCell(row) {
      var admin = row.privilege !== 'User';
      return (
        '<div class="users-person">' +
          '<div class="users-avatar' + (admin ? '' : ' is-user') + '">' + esc(row.initials || '?') + '</div>' +
          '<div class="users-person-text">' +
            '<p class="users-person-name">' + esc(row.name) + '</p>' +
            '<p class="users-person-email">' + esc(row.email) + '</p>' +
          '</div>' +
        '</div>'
      );
    }

    function ipCell(row) {
      var ip = row.ip_address || '—';
      var loc = row.ip_location || '';
      var full = row.ip_location_full || loc;
      if (!ip || ip === '—') {
        return '<span class="users-rel-muted">—</span>';
      }
      return (
        '<div class="users-ip-cell">' +
          '<p class="users-ip-value">' + esc(ip) + '</p>' +
          (loc
            ? '<p class="users-ip-loc" title="' + esc(full) + '">' + esc(loc) + '</p>'
            : '<p class="users-ip-loc is-empty">Unknown location</p>') +
        '</div>'
      );
    }

    function badgeCell(row) {
      var admin = row.privilege !== 'User';
      return (
        '<span class="users-badge ' + (admin ? 'is-admin' : 'is-user') + '">' +
          (admin ? '<i class="bi bi-shield-check"></i> Admin' : '<i class="bi bi-person"></i> User') +
        '</span>'
      );
    }

    function actionsCell(row) {
      return (
        '<div class="users-actions">' +
          '<button type="button" class="users-icon-btn" data-users-action="view" data-id="' + esc(row.id) + '" title="View" aria-label="View">' +
            '<i class="bi bi-eye" aria-hidden="true"></i></button>' +
          '<button type="button" class="users-icon-btn" data-users-action="edit" data-id="' + esc(row.id) + '" title="Edit" aria-label="Edit">' +
            '<i class="bi bi-pencil" aria-hidden="true"></i></button>' +
          '<button type="button" class="users-icon-btn is-danger" data-users-action="delete" data-id="' + esc(row.id) + '" title="Delete" aria-label="Delete">' +
            '<i class="bi bi-trash" aria-hidden="true"></i></button>' +
        '</div>'
      );
    }

    function checkCell(row) {
      var id = String(row.id);
      var checked = !!state.selected[id];
      return (
        '<label class="users-check-wrap">' +
          '<input type="checkbox" class="users-check" data-users-row-check value="' + esc(id) + '"' +
          (checked ? ' checked' : '') + ' aria-label="Select account ' + esc(row.name || id) + '">' +
        '</label>'
      );
    }

    function selectedIds() {
      return Object.keys(state.selected).filter(function (id) { return state.selected[id]; });
    }

    function updateBulkBar() {
      var ids = selectedIds();
      var count = ids.length;
      if (selectedCountEl) selectedCountEl.textContent = String(count);
      if (bulkBar) bulkBar.classList.toggle('is-open', count > 0);
      syncSelectAllState();
    }

    function clearSelection() {
      state.selected = {};
      if (selectAll) {
        selectAll.checked = false;
        selectAll.indeterminate = false;
      }
      $table.find('[data-users-row-check]').prop('checked', false);
      $table.find('tbody tr').removeClass('is-selected');
      updateBulkBar();
    }

    function setRowSelected(id, on) {
      id = String(id);
      if (on) state.selected[id] = true;
      else delete state.selected[id];
      var $row = $table.find('tbody tr[data-id="' + id.replace(/"/g, '\\"') + '"]');
      $row.toggleClass('is-selected', !!on);
      $row.find('[data-users-row-check]').prop('checked', !!on);
    }

    function syncSelectAllState() {
      if (!selectAll) return;
      var boxes = $table.find('[data-users-row-check]');
      var total = boxes.length;
      var checked = boxes.filter(':checked').length;
      selectAll.checked = total > 0 && checked === total;
      selectAll.indeterminate = checked > 0 && checked < total;
    }

    function bulkUrl() {
      return (cfg.bulkUrl || root.getAttribute('data-bulk-url') || '/api/v1/users/bulk').replace(/\/$/, '');
    }

    var $table = jQuery('#usersTable');
    var dt = $table.DataTable({
      processing: true,
      serverSide: true,
      searching: false,
      pageLength: 25,
      lengthMenu: [10, 25, 50, 100],
      order: [[1, 'desc']],
      // Lower responsivePriority = kept longer when space is tight.
      columnDefs: [
        { orderable: false, searchable: false, targets: [0, 9] },
        { targets: 0, responsivePriority: 1, className: 'text-center' },
        { targets: 2, responsivePriority: 1 },
        { targets: 3, responsivePriority: 2 },
        { targets: 4, responsivePriority: 2 },
        { targets: 9, responsivePriority: 1, className: 'users-col-actions text-center' },
        { targets: 7, responsivePriority: 3 },
        { targets: 5, responsivePriority: 5 },
        { targets: 1, responsivePriority: 6 },
        { targets: 6, responsivePriority: 7 },
        { targets: 8, responsivePriority: 8 },
      ],
      responsive: true,
      ajax: {
        url: cfg.datatableUrl || root.getAttribute('data-datatable-url'),
        type: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
        data: function (d) {
          d.type = state.type;
          d.focus = state.focus || '';
          d.search = { value: searchInput ? searchInput.value.trim() : '' };
        },
        error: function () {
          toast('error', 'Unable to load users');
        },
      },
      columns: [
        {
          data: 'id',
          orderable: false,
          searchable: false,
          width: '48px',
          render: function (data, type, row) {
            if (type !== 'display') return data || '';
            return checkCell(row);
          },
        },
        { data: 'id', width: '56px' },
        {
          data: 'name',
          orderable: true,
          render: function (data, type, row) {
            if (type !== 'display') return data || '';
            return personCell(row);
          },
        },
        {
          data: 'privilege',
          orderable: true,
          render: function (data, type, row) {
            if (type !== 'display') return data || '';
            return badgeCell(row);
          },
        },
        {
          data: 'subscription_plan',
          orderable: true,
          render: function (data, type, row) {
            if (type !== 'display') return data || '';
            return planBadge(row);
          },
        },
        {
          data: 'subscription_expires_at',
          orderable: true,
          render: function (data, type, row) {
            if (type !== 'display') return row.subscription_expires_at_raw || data || '';
            if (!data || data === '—') {
              return '<span class="users-rel-muted">—</span>';
            }
            return esc(data);
          },
        },
        {
          data: 'ip_address',
          orderable: true,
          render: function (data, type, row) {
            if (type !== 'display') return data || '';
            return ipCell(row);
          },
        },
        {
          data: 'last_login_at',
          orderable: true,
          render: function (data, type, row) {
            if (type !== 'display') return row.last_login_at_raw || data || '';
            return relativeLogin(row.last_login_at_raw, data);
          },
        },
        { data: 'created_at' },
        {
          data: 'id',
          orderable: false,
          searchable: false,
          className: 'users-col-actions',
          render: function (data, type, row) {
            if (type !== 'display') return data || '';
            return actionsCell(row);
          },
        },
      ],
      createdRow: function (row, data) {
        row.classList.add('users-row');
        row.setAttribute('data-id', data.id || '');
        row.setAttribute('data-name', data.name || '');
        row.setAttribute('data-email', data.email || '');
        row.setAttribute('data-privilege', data.privilege || '');
        var status = data.plan_status || 'none';
        if (status === 'active') row.classList.add('is-plan-active');
        else if (status === 'expired') row.classList.add('is-plan-expired');
        else if (status === 'none') row.classList.add('is-plan-none');
        else row.classList.add('is-plan-na');
        if (state.selected[String(data.id)]) {
          row.classList.add('is-selected');
        }
      },
      drawCallback: function () {
        syncSelectAllState();
        updateBulkBar();
      },
      language: {
        processing: 'Loading accounts…',
        emptyTable: 'No accounts found',
        zeroRecords: 'No matching accounts',
      },
    });

    refreshMeta();

    function rowById(id) {
      var found = null;
      dt.rows().every(function () {
        var d = this.data();
        if (d && String(d.id) === String(id)) found = d;
      });
      return found;
    }

    // keepPaging stays on the current page — only for saves that do not change
    // which rows match. Anything that changes the result set must reset, or
    // DataTables keeps the old offset and asks for rows past the end: filter
    // 886 accounts down to 7 while on page 2 and the table reads
    // "Showing 26 to 7 of 7 entries" over an empty body.
    function reloadTable(clearSel, keepPaging) {
      if (clearSel) clearSelection();
      return new Promise(function (resolve) {
        dt.ajax.reload(function () {
          // Safety net for the paths that do keep their page: deleting or
          // re-privileging the last row of the last page lands in the same
          // empty state.
          var info = dt.page.info();
          if (info && info.recordsDisplay > 0 && info.start >= info.recordsDisplay) {
            dt.page('last').draw('page');
          }
          refreshMeta();
          resolve();
        }, keepPaging !== true);
      });
    }

    function userRowFromResponse(res) {
      return res && res.data && res.data.data ? res.data.data : null;
    }

    function applyUserUpdate(row) {
      if (!row || row.id == null) return;
      state.ctxRow = row;

      var modalOpen = modal && modal.classList.contains('is-open');
      var editingSame = modalOpen && state.mode === 'edit' &&
        String(field('id').value || '') === String(row.id);

      if (editingSame) {
        field('name').value = row.name || '';
        field('email').value = row.email || '';
        setPrivilege(row.privilege === 'User' ? 'User' : 'Admin');
        setLastLoginDisplay(row);
        fillSubscriptionFields(row);
        syncSubscriptionVisibility(row, 'edit');
      }

      var patched = false;
      dt.rows().every(function () {
        var d = this.data();
        if (d && String(d.id) === String(row.id)) {
          this.data(row);
          patched = true;
        }
      });
      if (patched) dt.draw(false);
      refreshMeta();
    }

    function runBulk(action, privilege) {
      var ids = selectedIds().map(function (id) { return parseInt(id, 10); }).filter(Boolean);
      if (!ids.length) {
        toast('error', 'Select at least one account');
        return;
      }

      var title = 'Update selected?';
      var html = 'Apply this change to <strong>' + ids.length + '</strong> account' + (ids.length === 1 ? '' : 's') + '.';
      var confirmText = 'Yes, continue';
      var confirmColor = '#0b2545';

      if (action === 'delete') {
        title = 'Delete selected accounts?';
        html = 'This permanently removes <strong>' + ids.length + '</strong> account' + (ids.length === 1 ? '' : 's') + '.';
        confirmText = 'Yes, delete';
        confirmColor = '#dc2626';
      } else if (privilege === 'Admin') {
        title = 'Make Administrators?';
        html = 'Set <strong>' + ids.length + '</strong> account' + (ids.length === 1 ? '' : 's') + ' to <strong>Admin</strong>.';
      } else {
        title = 'Make Users?';
        html = 'Set <strong>' + ids.length + '</strong> account' + (ids.length === 1 ? '' : 's') + ' to <strong>User</strong>.';
      }

      Swal.fire({
        title: title,
        html: html,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: confirmColor,
        cancelButtonColor: '#64748b',
        confirmButtonText: confirmText,
        cancelButtonText: 'Cancel',
      }).then(function (result) {
        if (!result.isConfirmed) return;
        var payload = { ids: ids, action: action };
        if (action === 'set_privilege') payload.privilege = privilege;
        axios.post(bulkUrl(), payload)
          .then(function (res) {
            toast('success', (res.data && res.data.message) || 'Bulk action complete');
            clearSelection();
            reloadTable(false, true);
          })
          .catch(function (err) {
            toast('error', firstError(err));
          });
      });
    }

    function confirmDelete(row) {
      if (!row || typeof Swal === 'undefined') return;
      if (actorId && String(row.id) === String(actorId)) {
        toast('error', 'You cannot delete your own account');
        return;
      }
      Swal.fire({
        title: 'Delete account?',
        html: 'This permanently removes <strong>' + esc(row.name) + '</strong> (' + esc(row.email) + ').',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
      }).then(function (result) {
        if (!result.isConfirmed) return;
        var base = (cfg.updateUrl || root.getAttribute('data-update-url') || '/api/v1/users').replace(/\/$/, '');
        axios.delete(base + '/' + encodeURIComponent(row.id))
          .then(function (res) {
            toast('success', (res.data && res.data.message) || 'User deleted');
            delete state.selected[String(row.id)];
            updateBulkBar();
            reloadTable(false, true);
          })
          .catch(function (err) {
            toast('error', firstError(err));
          });
      });
    }

    function togglePrivilege(row) {
      if (!row) return;
      if (actorId && String(row.id) === String(actorId) && row.privilege !== 'User') {
        toast('error', 'You cannot demote your own admin account');
        return;
      }
      var next = row.privilege === 'User' ? 'Admin' : 'User';
      var base = (cfg.updateUrl || root.getAttribute('data-update-url') || '/api/v1/users').replace(/\/$/, '');
      axios.put(base + '/' + encodeURIComponent(row.id), {
        name: row.name,
        email: row.email,
        privilege: next,
      }).then(function (res) {
        toast('success', (res.data && res.data.message) || 'Privilege updated');
        reloadTable(false, true);
      }).catch(function (err) {
        toast('error', firstError(err));
      });
    }

    function handleAction(action, row) {
      if (!row) return;
      if (action === 'view') openModal('view', row);
      else if (action === 'edit') openModal('edit', row);
      else if (action === 'subscription') {
        openModal('edit', row);
        if (subscriptionWrap) {
          subscriptionWrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      }
      else if (action === 'delete') confirmDelete(row);
      else if (action === 'toggle') togglePrivilege(row);
    }

    root.querySelectorAll('[data-users-type]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var next = btn.getAttribute('data-users-type') || 'all';
        // Leaving Users tab clears plan-only focuses so filters stay coherent.
        if (next !== 'user' && PLAN_FOCUSES[state.focus]) {
          state.focus = '';
          setFocusUi('');
        }
        setTypeUi(next);
        syncUrl();
        reloadTable(false);
      });
    });

    root.querySelectorAll('[data-users-focus]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var next = btn.getAttribute('data-users-focus') || '';
        setFocusUi(next);
        syncUrl();
        reloadTable(false);
      });
    });

    var applyBtn = root.querySelector('[data-users-apply]');
    var resetBtn = root.querySelector('[data-users-reset]');
    var createBtn = root.querySelector('[data-users-create]');

    if (applyBtn) applyBtn.addEventListener('click', function () { reloadTable(false); });
    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (searchInput) searchInput.value = '';
        setTypeUi('all');
        setFocusUi('');
        syncUrl();
        clearSelection();
        reloadTable(false);
      });
    }
    if (createBtn) createBtn.addEventListener('click', function () { openModal('create'); });

    if (searchInput) {
      var searchTimer = null;
      searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () { reloadTable(false); }, 320);
      });
      searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          reloadTable(false);
        }
      });
    }

    if (selectAll) {
      selectAll.addEventListener('change', function () {
        var on = !!selectAll.checked;
        $table.find('[data-users-row-check]').each(function () {
          setRowSelected(this.value, on);
        });
        updateBulkBar();
      });
    }

    $table.on('change', '[data-users-row-check]', function (e) {
      e.stopPropagation();
      setRowSelected(this.value, !!this.checked);
      updateBulkBar();
    });

    $table.on('click', '[data-users-row-check], .users-check-wrap', function (e) {
      e.stopPropagation();
    });

    root.querySelectorAll('[data-users-bulk]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var action = btn.getAttribute('data-users-bulk');
        if (action === 'clear') clearSelection();
        else if (action === 'delete') runBulk('delete');
        else if (action === 'admin') runBulk('set_privilege', 'Admin');
        else if (action === 'user') runBulk('set_privilege', 'User');
      });
    });

    $table.on('click', '[data-users-action]', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var id = this.getAttribute('data-id');
      handleAction(this.getAttribute('data-users-action'), rowById(id));
    });

    $table.on('click', '[data-users-set-focus]', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var next = this.getAttribute('data-users-set-focus') || '';
      if (['active', 'expired', 'none'].indexOf(next) === -1) return;
      setFocusUi(next);
      syncUrl();
      reloadTable(false);
    });

    $table.on('click', 'tbody tr.users-row', function (e) {
      var t = e.target;
      if (!t) return;
      if (t.closest && (
        t.closest('[data-users-action]') ||
        t.closest('[data-users-set-focus]') ||
        t.closest('[data-users-row-check]') ||
        t.closest('.users-check-wrap') ||
        t.closest('.users-actions') ||
        t.closest('a') ||
        t.closest('.dtr-control')
      )) {
        return;
      }
      // Ignore child detail rows injected by Responsive.
      if (this.classList.contains('child')) return;
      var id = this.getAttribute('data-id');
      if (!id) return;
      handleAction('view', rowById(id));
    });

    $table.on('contextmenu', 'tbody tr', function (e) {
      e.preventDefault();
      var id = this.getAttribute('data-id');
      showMenu(e.clientX, e.clientY, rowById(id));
    });

    document.addEventListener('click', function () { hideMenu(); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        hideMenu();
        closeModal();
      }
    });

    if (menu) {
      menu.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-users-ctx]');
        if (!btn) return;
        e.preventDefault();
        handleAction(btn.getAttribute('data-users-ctx'), state.ctxRow);
        hideMenu();
      });
    }

    document.querySelectorAll('[data-users-modal-close]').forEach(function (btn) {
      btn.addEventListener('click', closeModal);
    });
    if (modal) {
      modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
      });
    }

    document.querySelectorAll('[data-users-privilege]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (state.mode === 'view') return;
        setPrivilege(btn.getAttribute('data-users-privilege'));
      });
    });

    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (state.mode === 'view') return;

        var payload = {
          name: (field('name').value || '').trim(),
          email: (field('email').value || '').trim(),
          privilege: privilegeInput ? privilegeInput.value : 'User',
          password: field('password').value || '',
          password_confirmation: field('password_confirmation').value || '',
        };

        if (!payload.name || !payload.email) {
          toast('error', 'Name and email are required');
          return;
        }

        var isEdit = state.mode === 'edit';
        if (!isEdit && !payload.password) {
          toast('error', 'Password is required');
          return;
        }
        if (payload.password && payload.password !== payload.password_confirmation) {
          toast('error', 'Password confirmation does not match');
          return;
        }
        if (!payload.password) {
          delete payload.password;
          delete payload.password_confirmation;
        }

        var base = (cfg.storeUrl || root.getAttribute('data-store-url') || '/api/v1/users').replace(/\/$/, '');
        var req = isEdit
          ? axios.put(base + '/' + encodeURIComponent(field('id').value), payload)
          : axios.post(base, payload);

        var saveSubscriptionToo = isEdit && payload.privilege === 'User' &&
          subscriptionWrap && !subscriptionWrap.hidden;

        if (saveBtn) saveBtn.disabled = true;
        req.then(function (res) {
          if (!saveSubscriptionToo) return res;
          return saveSubscription('grant');
        }).then(function (res) {
          var row = userRowFromResponse(res);
          var msg = (res && res.data && res.data.message) ||
            (isEdit ? 'Account saved' : 'User created');
          if (saveSubscriptionToo) msg = 'Account and subscription saved';
          if (row) applyUserUpdate(row);
          return reloadTable(false, true).then(function () { return msg; });
        }).then(function (msg) {
          toast('success', msg);
          closeModal();
        }).catch(function (err) {
          toast('error', firstError(err));
        }).finally(function () {
          if (saveBtn) saveBtn.disabled = false;
        });
      });
    }

    document.querySelectorAll('[data-users-sub-action]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var action = btn.getAttribute('data-users-sub-action');
        var days = parseInt(btn.getAttribute('data-days') || '7', 10);
        if (saveBtn) saveBtn.disabled = true;
        btn.disabled = true;
        saveSubscription(action, days)
          .then(function (res) {
            var row = userRowFromResponse(res);
            if (row) applyUserUpdate(row);
            return reloadTable(false, true).then(function () { return res; });
          })
          .then(function (res) {
            toast('success', (res.data && res.data.message) || 'Subscription updated');
          })
          .catch(function (err) { toast('error', firstError(err)); })
          .finally(function () {
            btn.disabled = false;
            if (saveBtn) saveBtn.disabled = false;
          });
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
