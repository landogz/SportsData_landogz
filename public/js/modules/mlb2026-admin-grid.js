/**
 * MLB 2026 Admin — Win-Loss Panel + Admin Grid (Mjr + Rolan)
 */
(function () {
  const cfg = window.__MLB2026_ADMIN__ || {};
  const routes = cfg.routes || {};
  let bundle = cfg.bundle || {};
  let editingId = null;
  let gridTable = null;
  let issuesTable = null;
  let ctxRow = null;

  function toastOk(msg) {
    if (window.toastr) toastr.success(msg);
  }
  function toastErr(msg) {
    if (window.toastr) toastr.error(msg);
  }

  function apiErr(e, fallback) {
    const d = e?.response?.data;
    return d?.message || e?.message || fallback;
  }

  function csrfHeaders() {
    const el = document.querySelector('meta[name="csrf-token"]');
    const token = el ? el.getAttribute('content') : '';
    return {
      'X-CSRF-TOKEN': token,
      'X-Requested-With': 'XMLHttpRequest',
      Accept: 'application/json',
    };
  }

  function fillSelect(el, map, selected) {
    if (!el) return;
    el.innerHTML = '';
    Object.entries(map || {}).forEach(([k, label]) => {
      const opt = document.createElement('option');
      opt.value = k;
      opt.textContent = label;
      if (k === selected) opt.selected = true;
      el.appendChild(opt);
    });
  }

  function fillTeamSelect(el, teams, selected) {
    if (!el) return;
    el.innerHTML = '<option value="">—</option>';
    (teams || []).forEach((t) => {
      const opt = document.createElement('option');
      opt.value = t.abbr || t.id;
      opt.textContent = t.name || t.abbr;
      if ((t.abbr || t.id) === selected) opt.selected = true;
      el.appendChild(opt);
    });
  }

  let panelBusy = false;
  let issueSaveBusy = false;
  let wlPanels = cfg.panels || bundle.panels || { today: bundle.panel || {}, yesterday: {} };
  let wlPanelTab = 'today';

  function formatPnLDisplay(block) {
    const w = Number(block?.w ?? 0);
    const l = Number(block?.l ?? 0);
    const dollars = Number(block?.dollars ?? 0);
    const prefix = dollars >= 0 ? '+' : '-';
    return `${w}-${l} ${prefix}$${Math.abs(dollars).toLocaleString()}`;
  }

  function activeWlPanel() {
    return wlPanels[wlPanelTab] || wlPanels.today || {};
  }

  function updatePanelTabLabels() {
    const today = wlPanels.today || {};
    const yday = wlPanels.yesterday || {};
    const todayBtn = document.getElementById('mlbWlTabToday');
    const ydayBtn = document.getElementById('mlbWlTabYesterday');
    if (todayBtn) todayBtn.textContent = `Today ${today.label || ''}`.trim();
    if (ydayBtn) ydayBtn.textContent = `Y'Day ${yday.label || ''}`.trim();
  }

  function updatePanel(panel) {
    if (panel && (panel.daily || panel.weekly)) {
      wlPanels[wlPanelTab] = { ...wlPanels[wlPanelTab], ...panel };
    }
    const p = activeWlPanel();
    const set = (id, v) => {
      const el = document.getElementById(id);
      if (el) el.textContent = String(v ?? 0);
    };
    set('wlPanelDailyW', p.daily?.w);
    set('wlPanelDailyL', p.daily?.l);
    set('wlPanelWeeklyW', p.weekly?.w);
    set('wlPanelWeeklyL', p.weekly?.l);
    set('wlPanelLastWeekW', p.last_week?.w);
    set('wlPanelLastWeekL', p.last_week?.l);
    set('wlPanelPnlW', p.pnl?.w);
    set('wlPanelPnlL', p.pnl?.l);
    const pnlEl = document.getElementById('wlPanelPnl');
    if (pnlEl) pnlEl.textContent = p.pnl?.display || formatPnLDisplay(p.pnl);

    document.querySelectorAll('[data-wl-period]').forEach((win) => {
      const key = win.getAttribute('data-wl-period');
      const block = p[key];
      win.classList.toggle('mlb-wl-window--manual', !!block?.manual);
    });
    updatePanelTabLabels();
  }

  function applyPanels(panels) {
    if (!panels) return;
    wlPanels = panels;
    if (bundle) bundle.panels = panels;
    updatePanel(activeWlPanel());
  }

  function wlModalHtml(panel, opts = {}) {
    const blankDaily = opts.blankDaily === true;
    const cellVal = (v, blank) => {
      const n = Number(v ?? 0);
      return blank && n === 0 ? '' : n;
    };
    const row = (label, prefix, w, l, dollars, blankZero = false) => `
      <div class="wl-modal-row">
        <label>${label}</label>
        <input type="number" min="0" step="1" id="wl-${prefix}-w" value="${cellVal(w, blankZero)}" placeholder="W" aria-label="${label} wins">
        <input type="number" min="0" step="1" id="wl-${prefix}-l" value="${cellVal(l, blankZero)}" placeholder="L" aria-label="${label} losses">
        <input type="number" step="1" id="wl-${prefix}-d" value="${cellVal(dollars, blankZero)}" placeholder="$" aria-label="${label} P&amp;L dollars">
      </div>`;
    const daily = panel.daily || {};
    const dailyUnset = !daily.manual && Number(daily.w ?? 0) === 0 && Number(daily.l ?? 0) === 0 && Number(daily.dollars ?? 0) === 0;
    return `<div class="wl-modal-grid">
      <div class="wl-modal-row" style="font-size:10px;color:#888;grid-template-columns:72px 1fr 1fr 1fr">
        <span></span><span>W</span><span>L</span><span>P&amp;L $</span>
      </div>
      ${row('Daily', 'daily', daily.w ?? 0, daily.l ?? 0, daily.dollars ?? 0, blankDaily && dailyUnset)}
      ${row('Weekly', 'weekly', panel.weekly?.w ?? 0, panel.weekly?.l ?? 0, panel.weekly?.dollars ?? 0)}
      ${row('Last Week', 'last_week', panel.last_week?.w ?? 0, panel.last_week?.l ?? 0, panel.last_week?.dollars ?? 0)}
      ${row('P&amp;L', 'pnl', panel.pnl?.w ?? 0, panel.pnl?.l ?? 0, panel.pnl?.dollars ?? 0)}
    </div>`;
  }

  function readWlModalPeriod(prefix) {
    const num = (id) => Math.max(0, parseInt(document.getElementById(id)?.value, 10) || 0);
    const money = (id) => parseInt(document.getElementById(id)?.value, 10) || 0;
    return {
      w: num(`wl-${prefix}-w`),
      l: num(`wl-${prefix}-l`),
      dollars: money(`wl-${prefix}-d`),
    };
  }

  function writeWlModalPeriod(prefix, block) {
    const set = (id, v) => {
      const el = document.getElementById(id);
      if (el) el.value = String(v ?? 0);
    };
    set(`wl-${prefix}-w`, block.w);
    set(`wl-${prefix}-l`, block.l);
    set(`wl-${prefix}-d`, block.dollars);
  }

  function wireWlModalCascade(panel) {
    const baseline = {
      daily: { w: panel.daily?.w ?? 0, l: panel.daily?.l ?? 0, dollars: panel.daily?.dollars ?? 0 },
      weekly: { w: panel.weekly?.w ?? 0, l: panel.weekly?.l ?? 0, dollars: panel.weekly?.dollars ?? 0 },
      last_week: { w: panel.last_week?.w ?? 0, l: panel.last_week?.l ?? 0, dollars: panel.last_week?.dollars ?? 0 },
      pnl: { w: panel.pnl?.w ?? 0, l: panel.pnl?.l ?? 0, dollars: panel.pnl?.dollars ?? 0 },
    };
    const touched = { weekly: false, last_week: false, pnl: false };
    const markTouched = (period) => {
      ['w', 'l', 'd'].forEach((field) => {
        const el = document.getElementById(`wl-${period}-${field}`);
        if (!el || el.dataset.cascadeBound) return;
        el.dataset.cascadeBound = '1';
        el.addEventListener('input', () => {
          touched[period] = true;
        });
      });
    };
    ['weekly', 'last_week', 'pnl'].forEach(markTouched);

    const syncRollups = () => {
      const daily = readWlModalPeriod('daily');
      const delta = {
        w: daily.w - baseline.daily.w,
        l: daily.l - baseline.daily.l,
        dollars: daily.dollars - baseline.daily.dollars,
      };
      ['weekly', 'pnl'].forEach((period) => {
        if (touched[period]) return;
        writeWlModalPeriod(period, {
          w: Math.max(0, baseline[period].w + delta.w),
          l: Math.max(0, baseline[period].l + delta.l),
          dollars: baseline[period].dollars + delta.dollars,
        });
      });
    };

    ['w', 'l', 'd'].forEach((field) => {
      const el = document.getElementById(`wl-daily-${field}`);
      if (el) el.addEventListener('input', syncRollups);
    });
  }

  function readWlModalPayload(viewDate) {
    const num = (id) => Math.max(0, parseInt(document.getElementById(id)?.value, 10) || 0);
    const money = (id) => parseInt(document.getElementById(id)?.value, 10) || 0;
    return {
      view_date: viewDate,
      daily: { w: num('wl-daily-w'), l: num('wl-daily-l'), dollars: money('wl-daily-d') },
      weekly: { w: num('wl-weekly-w'), l: num('wl-weekly-l'), dollars: money('wl-weekly-d') },
      last_week: { w: num('wl-last_week-w'), l: num('wl-last_week-l'), dollars: money('wl-last_week-d') },
      pnl: { w: num('wl-pnl-w'), l: num('wl-pnl-l'), dollars: money('wl-pnl-d') },
    };
  }

  async function openWlPanelModal() {
    const panel = activeWlPanel();
    const viewDate = panel.date || panel.view_date || cfg.viewDate || cfg.from;
    const tabLabel = wlPanelTab === 'yesterday' ? "Y'Day" : 'Today';

    if (!window.Swal) {
      toastErr('SweetAlert is required for panel edit.');
      return;
    }

    const r = await Swal.fire({
      title: `Edit Win-Loss — ${tabLabel} ${panel.label || ''}`.trim(),
      html: wlModalHtml(panel, { blankDaily: wlPanelTab === 'today' }),
      focusConfirm: false,
      showCancelButton: true,
      confirmButtonText: 'Save all',
      cancelButtonText: 'Cancel',
      didOpen: () => wireWlModalCascade(panel),
      preConfirm: () => readWlModalPayload(viewDate),
    });

    if (!r.isConfirmed || !r.value) return;
    await saveWlPanel(r.value);
  }

  async function saveWlPanel(payload) {
    if (!routes.panelSave || panelBusy) return;
    panelBusy = true;
    try {
      const res = await axios.put(routes.panelSave, payload, { headers: csrfHeaders() });
      if (res.data?.status) {
        if (res.data.data?.panels) applyPanels(res.data.data.panels);
        else if (res.data.data?.panel) updatePanel(res.data.data.panel);
        toastOk('Win-Loss panel saved.');
      }
    } catch (e) {
      toastErr(apiErr(e, 'Panel save failed.'));
    } finally {
      panelBusy = false;
    }
  }

  async function refreshWlPanels() {
    if (!routes.panel) return;
    try {
      const res = await axios.get(routes.panel, { headers: csrfHeaders() });
      if (res.data?.status && res.data.data) applyPanels(res.data.data);
    } catch (e) {
      toastErr(apiErr(e, 'Panel refresh failed.'));
    }
  }

  function setWlPanelTab(tab, btn) {
    wlPanelTab = tab === 'yesterday' ? 'yesterday' : 'today';
    document.querySelectorAll('#mlbWlPanelTabs button').forEach((b) => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    updatePanel(activeWlPanel());
  }

  function bindPanelEdit() {
    document.querySelectorAll('#mlbWlPanelTabs button').forEach((btn) => {
      btn.addEventListener('click', () => setWlPanelTab(btn.getAttribute('data-wl-tab'), btn));
    });
    document.getElementById('mlbWlPanelEditBtn')?.addEventListener('click', openWlPanelModal);
  }

  function teamCellHtml(row) {
    const name = row.team_name || row.team_id || '—';
    const abbr = row.team_id || '';
    if (abbr && name !== abbr) {
      return `<span class="d-block fw-semibold">${name}</span><span class="d-block text-muted small">${abbr}</span>`;
    }
    return `<span class="fw-semibold">${name}</span>`;
  }

  function gridRowHtml(row) {
    const summary = row.override_summary || '—';
    const hide = row.hidden ? '<span class="badge bg-danger">Y</span>' : '—';
    return `<tr data-id="${row.id}" data-row='${JSON.stringify(row).replace(/'/g, '&#39;')}'>
      <td>${row.entry_date}</td>
      <td class="team">${teamCellHtml(row)}</td>
      <td>${row.section_label || row.section}</td>
      <td>${row.tab_label || row.tab}</td>
      <td class="small">${summary}</td>
      <td>${hide}</td>
      <td class="text-nowrap">
        <button type="button" class="btn btn-sm btn-outline-primary grid-edit-btn" data-id="${row.id}"><i class="fas fa-edit"></i></button>
        <button type="button" class="btn btn-sm btn-outline-danger grid-del-btn" data-id="${row.id}"><i class="fas fa-trash"></i></button>
      </td>
    </tr>`;
  }

  function issueRowHtml(row) {
    return `<tr data-issue-id="${row.id}">
      <td>${row.issue_date}</td>
      <td class="team">${teamCellHtml(row)}</td>
      <td>${row.section_label || row.section}</td>
      <td>${row.tab_label || row.tab}</td>
      <td>${row.core_wl || '—'}</td>
      <td>${row.mrt_wl || '—'}</td>
      <td>${row.description || '—'}</td>
      <td>${row.display_change ? 'Y' : 'N'}</td>
      <td><button type="button" class="btn btn-sm btn-outline-danger issue-del-btn" data-id="${row.id}"><i class="fas fa-trash"></i></button></td>
    </tr>`;
  }

  function renderIssuesBody() {
    const issuesBody = document.getElementById('mlbAdminIssuesBody');
    if (!issuesBody) return;
    issuesBody.innerHTML = (bundle.issues || []).map(issueRowHtml).join('');
  }

  function upsertIssueRow(row) {
    if (!row?.id) return;
    bundle.issues = bundle.issues || [];
    bundle.issues = [row, ...bundle.issues.filter((i) => i.id !== row.id)];
  }

  function reloadIssuesTable() {
    if (issuesTable) {
      issuesTable.destroy();
      issuesTable = null;
    }
    renderIssuesBody();
    initIssuesDataTable();
  }

  function initIssuesDataTable() {
    if (!window.jQuery || !jQuery.fn.DataTable) return;
    const issuesEl = document.getElementById('mlbAdminIssuesTable');
    if (!issuesEl) return;
    issuesTable = jQuery('#mlbAdminIssuesTable').DataTable({
      paging: true,
      pageLength: 10,
      ordering: true,
      order: [[0, 'desc']],
      searching: true,
      responsive: true,
      info: true,
      columnDefs: [{ orderable: false, targets: 8 }],
    });
  }

  function initGridDataTable() {
    if (!window.jQuery || !jQuery.fn.DataTable) return;
    const gridEl = document.getElementById('mlbAdminGridTable');
    if (!gridEl) return;
    gridTable = jQuery('#mlbAdminGridTable').DataTable({
      paging: true,
      pageLength: 10,
      ordering: true,
      order: [[0, 'desc']],
      searching: true,
      responsive: true,
      info: true,
      columnDefs: [{ orderable: false, targets: 6 }],
    });
  }

  function reloadGridTable() {
    if (gridTable) {
      gridTable.destroy();
      gridTable = null;
    }
    const gridBody = document.getElementById('mlbAdminGridBody');
    if (gridBody) {
      gridBody.innerHTML = (bundle.entries || []).map(gridRowHtml).join('');
    }
    initGridDataTable();
  }

  function renderTables() {
    reloadGridTable();
    reloadIssuesTable();
  }

  function initDataTables() {
    renderTables();
  }

  function clearOverrideInputs() {
    const ids = ['gridOvSiteDy', 'gridOvDayWeek', 'gridOvSerMrt', 'gridOvSerSite', 'gridOvGameNum', 'gridOvGoodLabel', 'gridOvGoodVal'];
    ids.forEach((id) => {
      const el = document.getElementById(id);
      if (el) el.value = '';
    });
    const hideEl = document.getElementById('gridEntryHidden');
    if (hideEl) hideEl.checked = false;
  }

  function readOverridePayload() {
    const val = (id) => {
      const el = document.getElementById(id);
      return el ? String(el.value || '').trim() : '';
    };
    return {
      siteDy: val('gridOvSiteDy'),
      dayWeek: val('gridOvDayWeek'),
      serMRT: val('gridOvSerMrt'),
      serSite: val('gridOvSerSite'),
      gameNum: val('gridOvGameNum'),
      goodLabel: val('gridOvGoodLabel'),
      goodVal: val('gridOvGoodVal'),
    };
  }

  function fillOverrideInputs(overrides) {
    const o = overrides || {};
    const set = (id, key) => {
      const el = document.getElementById(id);
      if (el) el.value = o[key] || '';
    };
    set('gridOvSiteDy', 'siteDy');
    set('gridOvDayWeek', 'dayWeek');
    set('gridOvSerMrt', 'serMRT');
    set('gridOvSerSite', 'serSite');
    set('gridOvGameNum', 'gameNum');
    set('gridOvGoodLabel', 'goodLabel');
    set('gridOvGoodVal', 'goodVal');
  }

  function resetEditForm() {
    editingId = null;
    document.getElementById('gridEntryCancelBtn')?.classList.add('d-none');
    document.getElementById('gridEntryDate').value = cfg.viewDate || cfg.from || '';
    document.getElementById('gridEntryTeam').value = '';
    clearOverrideInputs();
    fillSelect(document.getElementById('gridEntrySection'), bundle.sections, 'good');
    fillSelect(document.getElementById('gridEntryTab'), bundle.tabs, 'core');
  }

  function loadEditRow(row) {
    editingId = row.id;
    document.getElementById('gridEntryDate').value = row.entry_date;
    fillTeamSelect(document.getElementById('gridEntryTeam'), bundle.teams, row.team_id);
    fillSelect(document.getElementById('gridEntrySection'), bundle.sections, row.section);
    fillSelect(document.getElementById('gridEntryTab'), bundle.tabs, row.tab);
    fillOverrideInputs(row.field_overrides || {});
    const hideEl = document.getElementById('gridEntryHidden');
    if (hideEl) hideEl.checked = !!row.hidden;
    document.getElementById('gridEntryCancelBtn')?.classList.remove('d-none');
    document.getElementById('mlbGridOverridePanel')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  function formPayload() {
    return {
      entry_date: document.getElementById('gridEntryDate')?.value,
      team_id: document.getElementById('gridEntryTeam')?.value,
      section: document.getElementById('gridEntrySection')?.value,
      tab: document.getElementById('gridEntryTab')?.value,
      field_overrides: readOverridePayload(),
      hidden: !!document.getElementById('gridEntryHidden')?.checked,
    };
  }

  function issuePayload() {
    return {
      issue_date: document.getElementById('issueDate')?.value,
      team_id: document.getElementById('issueTeam')?.value,
      section: document.getElementById('issueSection')?.value,
      tab: document.getElementById('issueTab')?.value,
      core_wl: document.getElementById('issueCoreWl')?.value || null,
      mrt_wl: document.getElementById('issueMrtWl')?.value || null,
      description: document.getElementById('issueDescription')?.value || null,
      display_change: document.getElementById('issueDisplayChange')?.value === '1',
      grid_entry_id: editingId || null,
    };
  }

  function applyBundle(data) {
    bundle = data || bundle;
    if (bundle.panels) applyPanels(bundle.panels);
    else updatePanel(bundle.panel);
    fillTeamSelect(document.getElementById('gridEntryTeam'), bundle.teams);
    fillTeamSelect(document.getElementById('issueTeam'), bundle.teams);
    fillSelect(document.getElementById('gridEntrySection'), bundle.sections, 'good');
    fillSelect(document.getElementById('gridEntryTab'), bundle.tabs, 'core');
    fillSelect(document.getElementById('issueSection'), bundle.sections, 'good');
    fillSelect(document.getElementById('issueTab'), bundle.tabs, 'core');
    renderTables();
  }

  async function refreshBundle(options = {}) {
    const silent = !!options.silent;
    try {
      const res = await axios.get(routes.index, {
        params: { from: cfg.from, to: cfg.to },
        headers: csrfHeaders(),
      });
      if (res.data?.status) {
        applyBundle(res.data.data);
        if (!silent) toastOk('Admin grid refreshed.');
      }
    } catch (e) {
      toastErr(apiErr(e, 'Refresh failed.'));
    }
  }

  async function saveEntry() {
    const payload = formPayload();
    if (!payload.entry_date || !payload.team_id) {
      toastErr('Date and team are required.');
      return;
    }
    try {
      const url = editingId ? `${routes.gridUpdate}/${editingId}` : routes.gridStore;
      const method = editingId ? 'put' : 'post';
      const res = await axios[method](url, payload, { headers: csrfHeaders() });
      if (res.data?.status) {
        toastOk(res.data.message || 'Saved.');
        resetEditForm();
        await refreshBundle();
      }
    } catch (e) {
      toastErr(apiErr(e, 'Save failed.'));
    }
  }

  async function deleteEntry(id) {
    if (!id) return;
    if (!window.Swal) {
      if (!confirm('Delete this row?')) return;
    } else {
      const r = await Swal.fire({
        title: 'Delete row?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Delete',
        cancelButtonText: 'Cancel',
      });
      if (!r.isConfirmed) return;
    }
    try {
      const res = await axios.delete(`${routes.gridDestroy}/${id}`, { headers: csrfHeaders() });
      if (res.data?.status) {
        toastOk('Row deleted.');
        if (editingId === id) resetEditForm();
        await refreshBundle();
      }
    } catch (e) {
      toastErr(apiErr(e, 'Delete failed.'));
    }
  }

  function setIssueSaveBusy(busy) {
    const btn = document.getElementById('issueSaveBtn');
    if (!btn) return;
    if (busy) {
      if (!btn.dataset.defaultHtml) {
        btn.dataset.defaultHtml = btn.innerHTML;
      }
      btn.disabled = true;
      btn.setAttribute('aria-busy', 'true');
      btn.innerHTML =
        '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving…';
    } else {
      btn.disabled = false;
      btn.removeAttribute('aria-busy');
      btn.innerHTML = btn.dataset.defaultHtml || '<i class="fas fa-flag"></i> Issue';
    }
  }

  async function saveIssue() {
    if (issueSaveBusy) return;
    const payload = issuePayload();
    if (!payload.issue_date || !payload.team_id) {
      toastErr('Issue date and team are required.');
      return;
    }
    issueSaveBusy = true;
    setIssueSaveBusy(true);
    try {
      const res = await axios.post(routes.issueStore, payload, { headers: csrfHeaders() });
      if (res.data?.status) {
        toastOk(res.data.message || 'Issue logged.');
        document.getElementById('issueDescription').value = '';
        if (res.data.data) {
          upsertIssueRow(res.data.data);
          reloadIssuesTable();
        }
        await refreshBundle({ silent: true });
      }
    } catch (e) {
      toastErr(apiErr(e, 'Issue log failed.'));
    } finally {
      issueSaveBusy = false;
      setIssueSaveBusy(false);
    }
  }

  async function deleteIssue(id) {
    try {
      const res = await axios.delete(`${routes.issueDestroy}/${id}`, { headers: csrfHeaders() });
      if (res.data?.status) {
        toastOk('Issue removed.');
        await refreshBundle();
      }
    } catch (e) {
      toastErr(apiErr(e, 'Delete issue failed.'));
    }
  }

  async function importQualifiers() {
    if (window.Swal) {
      const r = await Swal.fire({
        title: 'Import qualifiers?',
        text: 'Adds settled qualifier rows not already in the grid.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Import',
      });
      if (!r.isConfirmed) return;
    }
    try {
      const res = await axios.post(
        routes.import,
        {},
        { params: { from: cfg.from, to: cfg.to }, headers: csrfHeaders() }
      );
      if (res.data?.status) {
        toastOk(res.data.message || 'Imported.');
        if (res.data.data?.bundle) applyBundle(res.data.data.bundle);
        else await refreshBundle();
      }
    } catch (e) {
      toastErr(apiErr(e, 'Import failed.'));
    }
  }

  function prefillIssueFromRow(row) {
    document.getElementById('issueDate').value = row.entry_date || row.issue_date || cfg.viewDate;
    fillTeamSelect(document.getElementById('issueTeam'), bundle.teams, row.team_id);
    fillSelect(document.getElementById('issueSection'), bundle.sections, row.section);
    fillSelect(document.getElementById('issueTab'), bundle.tabs, row.tab);
    document.getElementById('issueCoreWl').value = row.core_wl || '';
    document.getElementById('issueMrtWl').value = row.mrt_wl || '';
    document.getElementById('mlbIssuePanel')?.scrollIntoView({ behavior: 'smooth' });
  }

  function initContextMenu() {
    const menu = document.getElementById('mlbAdminCtxMenu');
    if (!menu) return;

    document.addEventListener('contextmenu', (e) => {
      const tr = e.target.closest('#mlbAdminGridBody tr[data-id]');
      if (!tr) return;
      e.preventDefault();
      ctxRow = JSON.parse(tr.getAttribute('data-row') || '{}');
      menu.style.display = 'block';
      menu.style.left = `${Math.min(e.clientX, window.innerWidth - 160)}px`;
      menu.style.top = `${Math.min(e.clientY, window.innerHeight - 120)}px`;
      menu.setAttribute('aria-hidden', 'false');
    });

    document.addEventListener('click', () => {
      menu.style.display = 'none';
      menu.setAttribute('aria-hidden', 'true');
    });

    menu.querySelectorAll('button').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (!ctxRow) return;
        const action = btn.getAttribute('data-action');
        if (action === 'edit') loadEditRow(ctxRow);
        if (action === 'delete') deleteEntry(ctxRow.id);
        if (action === 'issue') prefillIssueFromRow(ctxRow);
        menu.style.display = 'none';
      });
    });
  }

  function bindEvents() {
    document.getElementById('gridEntrySaveBtn')?.addEventListener('click', saveEntry);
    document.getElementById('gridEntryCancelBtn')?.addEventListener('click', resetEditForm);
    document.getElementById('issueSaveBtn')?.addEventListener('click', saveIssue);
    document.getElementById('mlbAdminRefreshBtn')?.addEventListener('click', async () => {
      await refreshBundle();
      await refreshWlPanels();
    });
    document.getElementById('mlbAdminImportBtn')?.addEventListener('click', importQualifiers);

    document.getElementById('mlbAdminGridBody')?.addEventListener('click', (e) => {
      const editBtn = e.target.closest('.grid-edit-btn');
      const delBtn = e.target.closest('.grid-del-btn');
      if (editBtn) {
        const tr = editBtn.closest('tr[data-row]');
        if (tr) loadEditRow(JSON.parse(tr.getAttribute('data-row') || '{}'));
      }
      if (delBtn) deleteEntry(delBtn.getAttribute('data-id'));
    });

    document.getElementById('mlbAdminIssuesBody')?.addEventListener('click', (e) => {
      const delBtn = e.target.closest('.issue-del-btn');
      if (delBtn) deleteIssue(delBtn.getAttribute('data-id'));
    });
  }

  function init() {
    if (window.toastr) {
      toastr.options = { closeButton: true, progressBar: true, positionClass: 'toast-top-right', timeOut: 3500 };
    }
    if (cfg.panels) wlPanels = cfg.panels;
    else if (bundle.panels) wlPanels = bundle.panels;
    applyBundle(bundle);
    resetEditForm();
    bindEvents();
    bindPanelEdit();
    updatePanelTabLabels();
    initContextMenu();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
