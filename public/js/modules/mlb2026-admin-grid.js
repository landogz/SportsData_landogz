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

  function updatePanel(panel) {
    if (!panel) return;
    const set = (id, v) => {
      const el = document.getElementById(id);
      if (el) el.textContent = String(v ?? 0);
    };
    set('wlPanelDailyW', panel.daily?.w);
    set('wlPanelDailyL', panel.daily?.l);
    set('wlPanelWeeklyW', panel.weekly?.w);
    set('wlPanelWeeklyL', panel.weekly?.l);
    set('wlPanelYtdW', panel.ytd?.w);
    set('wlPanelYtdL', panel.ytd?.l);
    set('wlPanelPnlW', panel.pnl?.w);
    set('wlPanelPnlL', panel.pnl?.l);
    const pnlEl = document.getElementById('wlPanelPnl');
    if (pnlEl) pnlEl.textContent = panel.pnl?.display || '0-0 +$0';

    document.querySelectorAll('[data-wl-period]').forEach((win) => {
      const key = win.getAttribute('data-wl-period');
      const block = panel[key];
      win.classList.toggle('mlb-wl-window--manual', !!block?.manual);
    });
  }

  async function adjustPanelMetric(period, field, delta, value) {
    if (!routes.panelMetric || panelBusy) return;
    panelBusy = true;
    try {
      const res = await axios.put(
        routes.panelMetric,
        {
          view_date: cfg.viewDate || cfg.from,
          period,
          field,
          delta,
          value: value !== undefined && value !== null ? value : undefined,
        },
        { headers: csrfHeaders() }
      );
      if (res.data?.status) {
        updatePanel(res.data.data);
        if (bundle) bundle.panel = res.data.data;
        toastOk('Win-Loss updated.');
      }
    } catch (e) {
      toastErr(apiErr(e, 'Panel update failed.'));
    } finally {
      panelBusy = false;
    }
  }

  async function promptPanelValue(period, field, current) {
    const label = field === 'w' ? 'Wins' : 'Losses';
    const periodLabel = period.charAt(0).toUpperCase() + period.slice(1);
    if (window.Swal) {
      const r = await Swal.fire({
        title: `Edit ${periodLabel} ${label}`,
        input: 'number',
        inputValue: current,
        inputAttributes: { min: 0, step: 1 },
        showCancelButton: true,
        confirmButtonText: 'Save',
      });
      if (!r.isConfirmed || r.value === '' || r.value === null) return;
      await adjustPanelMetric(period, field, 0, parseInt(r.value, 10) || 0);
      return;
    }
    const raw = window.prompt(`Enter ${periodLabel} ${label}:`, String(current));
    if (raw === null) return;
    await adjustPanelMetric(period, field, 0, Math.max(0, parseInt(raw, 10) || 0));
  }

  function bindPanelEdit() {
    document.querySelectorAll('.wl-panel-edit').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        const period = btn.getAttribute('data-period');
        const field = btn.getAttribute('data-field');
        if (!period || !field) return;
        const delta = e.shiftKey ? -1 : 1;
        adjustPanelMetric(period, field, delta);
      });
      btn.addEventListener('dblclick', (e) => {
        e.preventDefault();
        const period = btn.getAttribute('data-period');
        const field = btn.getAttribute('data-field');
        if (!period || !field) return;
        promptPanelValue(period, field, parseInt(btn.textContent, 10) || 0);
      });
    });
  }

  function gridRowHtml(row) {
    return `<tr data-id="${row.id}" data-row='${JSON.stringify(row).replace(/'/g, '&#39;')}'>
      <td>${row.entry_date}</td>
      <td class="team">${row.team_id}</td>
      <td>${row.section_label || row.section}</td>
      <td>${row.tab_label || row.tab}</td>
      <td>${row.core_wl || '—'}</td>
      <td>${row.mrt_wl || '—'}</td>
      <td class="text-nowrap">
        <button type="button" class="btn btn-sm btn-outline-primary grid-edit-btn" data-id="${row.id}"><i class="fas fa-edit"></i></button>
        <button type="button" class="btn btn-sm btn-outline-danger grid-del-btn" data-id="${row.id}"><i class="fas fa-trash"></i></button>
      </td>
    </tr>`;
  }

  function issueRowHtml(row) {
    return `<tr data-issue-id="${row.id}">
      <td>${row.issue_date}</td>
      <td>${row.team_id}</td>
      <td>${row.section_label || row.section}</td>
      <td>${row.tab_label || row.tab}</td>
      <td>${row.core_wl || '—'}</td>
      <td>${row.mrt_wl || '—'}</td>
      <td>${row.description || '—'}</td>
      <td>${row.display_change ? 'Y' : 'N'}</td>
      <td><button type="button" class="btn btn-sm btn-outline-danger issue-del-btn" data-id="${row.id}"><i class="fas fa-trash"></i></button></td>
    </tr>`;
  }

  function renderTables() {
    const gridBody = document.getElementById('mlbAdminGridBody');
    const issuesBody = document.getElementById('mlbAdminIssuesBody');
    if (gridBody) {
      gridBody.innerHTML = (bundle.entries || []).map(gridRowHtml).join('');
    }
    if (issuesBody) {
      issuesBody.innerHTML = (bundle.issues || []).map(issueRowHtml).join('');
    }
    initDataTables();
  }

  function initDataTables() {
    if (!window.jQuery || !jQuery.fn.DataTable) return;
    const $ = jQuery;

    if (gridTable) {
      gridTable.destroy();
      gridTable = null;
    }
    if (issuesTable) {
      issuesTable.destroy();
      issuesTable = null;
    }

    const gridEl = document.getElementById('mlbAdminGridTable');
    if (gridEl) {
      gridTable = $('#mlbAdminGridTable').DataTable({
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

    const issuesEl = document.getElementById('mlbAdminIssuesTable');
    if (issuesEl && (bundle.issues || []).length) {
      issuesTable = $('#mlbAdminIssuesTable').DataTable({
        paging: true,
        pageLength: 5,
        ordering: true,
        order: [[0, 'desc']],
        searching: true,
        responsive: true,
        columnDefs: [{ orderable: false, targets: 8 }],
      });
    }
  }

  function resetEditForm() {
    editingId = null;
    document.getElementById('gridEntryCancelBtn')?.classList.add('d-none');
    document.getElementById('gridEntryDate').value = cfg.viewDate || cfg.from || '';
    document.getElementById('gridEntryTeam').value = '';
    document.getElementById('gridEntryCoreWl').value = '';
    document.getElementById('gridEntryMrtWl').value = '';
    fillSelect(document.getElementById('gridEntrySection'), bundle.sections, 'good');
    fillSelect(document.getElementById('gridEntryTab'), bundle.tabs, 'core');
  }

  function loadEditRow(row) {
    editingId = row.id;
    document.getElementById('gridEntryDate').value = row.entry_date;
    fillTeamSelect(document.getElementById('gridEntryTeam'), bundle.teams, row.team_id);
    fillSelect(document.getElementById('gridEntrySection'), bundle.sections, row.section);
    fillSelect(document.getElementById('gridEntryTab'), bundle.tabs, row.tab);
    document.getElementById('gridEntryCoreWl').value = row.core_wl || '';
    document.getElementById('gridEntryMrtWl').value = row.mrt_wl || '';
    document.getElementById('gridEntryCancelBtn')?.classList.remove('d-none');
    document.getElementById('gridEntryDate')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function formPayload() {
    return {
      entry_date: document.getElementById('gridEntryDate')?.value,
      team_id: document.getElementById('gridEntryTeam')?.value,
      section: document.getElementById('gridEntrySection')?.value,
      tab: document.getElementById('gridEntryTab')?.value,
      core_wl: document.getElementById('gridEntryCoreWl')?.value || null,
      mrt_wl: document.getElementById('gridEntryMrtWl')?.value || null,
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
    updatePanel(bundle.panel);
    fillTeamSelect(document.getElementById('gridEntryTeam'), bundle.teams);
    fillTeamSelect(document.getElementById('issueTeam'), bundle.teams);
    fillSelect(document.getElementById('gridEntrySection'), bundle.sections, 'good');
    fillSelect(document.getElementById('gridEntryTab'), bundle.tabs, 'core');
    fillSelect(document.getElementById('issueSection'), bundle.sections, 'good');
    fillSelect(document.getElementById('issueTab'), bundle.tabs, 'core');
    renderTables();
  }

  async function refreshBundle() {
    try {
      const res = await axios.get(routes.index, {
        params: { from: cfg.from, to: cfg.to },
        headers: csrfHeaders(),
      });
      if (res.data?.status) {
        applyBundle(res.data.data);
        toastOk('Admin grid refreshed.');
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

  async function saveIssue() {
    const payload = issuePayload();
    if (!payload.issue_date || !payload.team_id) {
      toastErr('Issue date and team are required.');
      return;
    }
    try {
      const res = await axios.post(routes.issueStore, payload, { headers: csrfHeaders() });
      if (res.data?.status) {
        toastOk('Issue logged.');
        document.getElementById('issueDescription').value = '';
        await refreshBundle();
      }
    } catch (e) {
      toastErr(apiErr(e, 'Issue log failed.'));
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
    document.getElementById('mlbAdminRefreshBtn')?.addEventListener('click', refreshBundle);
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
    applyBundle(bundle);
    resetEditForm();
    bindEvents();
    bindPanelEdit();
    initContextMenu();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
