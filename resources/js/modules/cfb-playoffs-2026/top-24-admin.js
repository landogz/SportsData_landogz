/**
 * CFB Playoffs 2026 — admin TOP 24 picker.
 * Searchable Select2, drag-to-rank, Axios save, Swal toast.
 */
(function () {
  'use strict';

  var cfg = window.CFB_TOP24_ADMIN || {};
  var root = document.getElementById('cfb-top24-root');
  var saveBtn = document.getElementById('cfb-top24-save');
  var yearEl = document.getElementById('cfb-top24-year');
  var defaultYearBtn = document.getElementById('cfb-top24-default-year');
  var statusEl = document.getElementById('cfb-top24-status');
  var state = { year: 2026, years: [2026], activeYear: 2026, groups: [], catalog: [], catalogByKey: {}, dirty: false };
  var allSortables = [];
  var contextMenu = null;

  if (!root) return;

  function toast(message, icon) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon || 'info',
      title: message,
      showConfirmButton: false,
      timer: 2800,
      timerProgressBar: true,
    });
  }

  function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function setupAxios() {
    if (typeof axios === 'undefined') return;
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken();
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';
  }

  function escapeHtml(value) {
    return String(value == null ? '' : value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function teamMeta(key) {
    return state.catalogByKey[key] || { key: key, label: key, helmet: '/img/CFB_Helmets/_blank-shell.png' };
  }

  function requiredGroups() {
    return state.groups.filter(function (group) { return group.required; });
  }

  function sleeperGroup() {
    return state.groups.filter(function (group) { return !group.required; })[0] || null;
  }

  function groupForRank(rank) {
    var cursor = 0;
    var groups = requiredGroups();
    for (var i = 0; i < groups.length; i++) {
      var start = cursor + 1;
      cursor += groups[i].slots_count;
      if (rank <= cursor) {
        return { key: groups[i].key, label: groups[i].label, slot: rank - start + 1 };
      }
    }
    return { key: groups[0] ? groups[0].key : 'first_four', label: '', slot: rank };
  }

  function selectedTeams() {
    var used = {};
    root.querySelectorAll('[data-team-select]').forEach(function (select) {
      if (select.value) used[select.value] = true;
    });
    return used;
  }

  function optionHtml(selectedKey, used) {
    var html = '<option value="">Select team</option>';
    state.catalog.forEach(function (team) {
      var disabled = used[team.key] && team.key !== selectedKey ? ' disabled' : '';
      var sel = team.key === selectedKey ? ' selected' : '';
      html += '<option value="' + escapeHtml(team.key) + '"' + sel + disabled + '>'
        + escapeHtml(team.label) + '</option>';
    });
    return html;
  }

  function slotCardHtml(opts) {
    var team = opts.teamKey ? teamMeta(opts.teamKey) : null;
    var helmet = team ? team.helmet : '/img/CFB_Helmets/_blank-shell.png';
    var html = '<div class="cfb-picker-slot" data-slot-card';
    if (opts.ranked) html += ' data-ranked-slot';
    else html += ' data-sleeper-slot';
    html += ' data-group="' + escapeHtml(opts.groupKey) + '" data-slot="' + opts.slot + '">';
    html += '<button type="button" class="cfb-picker-handle" data-drag-handle aria-label="Drag to reorder">☰</button>';
    if (opts.ranked) {
      html += '<span class="cfb-picker-rank" data-rank-badge>' + opts.rank + '</span>';
    }
    html += '<img class="cfb-picker-helmet" data-slot-helmet src="' + escapeHtml(helmet) + '" alt="">';
    html += '<div class="cfb-picker-select-wrap"><select data-team-select>'
      + optionHtml(opts.teamKey, opts.used) + '</select></div>';
    html += '<button type="button" class="cfb-picker-clear" data-clear-slot>Clear</button>';
    html += '</div>';
    return html;
  }

  function destroyWidgets() {
    if (window.jQuery) {
      window.jQuery(root).find('[data-team-select]').each(function () {
        var $el = window.jQuery(this);
        if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
      });
    }
    if (allSortables.length) {
      allSortables.forEach(function (sortable) { sortable.destroy(); });
      allSortables = [];
    }
    hideContextMenu();
  }

  function render() {
    destroyWidgets();
    var used = {};
    state.groups.forEach(function (group) {
      (group.slots || []).forEach(function (slot) {
        if (slot.team_key) used[slot.team_key] = true;
      });
    });

    var html = '';
    requiredGroups().forEach(function (group) {
      var title = group.card_title || group.label;
      var subtitle = group.label && group.label !== title ? group.label : '';
      html += '<section class="cfb-picker-section is-sleeper">';
      html += '<h2>' + escapeHtml(title) + '</h2>';
      if (subtitle) {
        html += '<p class="cfb-picker-section__hint">' + escapeHtml(subtitle) + '</p>';
      }
      html += '<div class="cfb-picker-list" data-ranked-list data-group-key="'
        + escapeHtml(group.key) + '" data-rank-start="' + (group.rank_start || 1)
        + '" data-slots="' + group.slots_count + '">';
      (group.slots || []).forEach(function (slot) {
        html += slotCardHtml({
          ranked: true,
          groupKey: group.key,
          slot: slot.slot,
          rank: slot.rank,
          teamKey: slot.team_key,
          used: used,
        });
      });
      html += '</div></section>';
    });

    var sleeper = sleeperGroup();
    if (sleeper) {
      html += '<section class="cfb-picker-section is-sleeper">';
      html += '<h2>' + escapeHtml(sleeper.card_title || sleeper.label) + '</h2>';
      if (sleeper.label && sleeper.label !== (sleeper.card_title || sleeper.label)) {
        html += '<p class="cfb-picker-section__hint">' + escapeHtml(sleeper.label) + '</p>';
      }
      html += '<p class="cfb-picker-section__hint">Optional. Pick a team in a slot or leave it empty.</p>';
      html += '<div id="cfb-top24-sleeper" class="cfb-picker-list" data-sleeper-list data-slots="'
        + sleeper.slots_count + '">';
      (sleeper.slots || []).forEach(function (slot) {
        html += slotCardHtml({
          ranked: false,
          groupKey: sleeper.key,
          slot: slot.slot,
          teamKey: slot.team_key,
          used: used,
        });
      });
      html += '</div></section>';
    }

    root.innerHTML = html;
    bindSlots();
    initSelect2();
    initSortable();
    refreshDisabledOptions();
  }

  function bindSlots() {
    root.querySelectorAll('[data-team-select]').forEach(function (select) {
      select.addEventListener('change', function () {
        onTeamChanged(select);
      });
    });
    root.querySelectorAll('[data-clear-slot]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var card = btn.closest('[data-slot-card]');
        var select = card && card.querySelector('[data-team-select]');
        if (!select) return;
        setSelectValue(select, '');
        onTeamChanged(select);
      });
    });
    root.querySelectorAll('[data-slot-card]').forEach(function (card) {
      card.addEventListener('contextmenu', function (event) {
        event.preventDefault();
        showContextMenu(event.clientX, event.clientY, card);
      });
    });
  }

  function setSelectValue(select, value) {
    select.value = value;
    if (window.jQuery && window.jQuery(select).hasClass('select2-hidden-accessible')) {
      window.jQuery(select).val(value).trigger('change.select2');
    }
  }

  function onTeamChanged(select) {
    var card = select.closest('[data-slot-card]');
    updateHelmet(card, select.value);
    markDirty(true);
    refreshDisabledOptions();
  }

  function updateHelmet(card, teamKey) {
    if (!card) return;
    var img = card.querySelector('[data-slot-helmet]');
    if (!img) return;
    img.src = teamKey ? teamMeta(teamKey).helmet : '/img/CFB_Helmets/_blank-shell.png';
  }

  function formatTeamOption(option) {
    if (!option.id) return option.text;
    var team = teamMeta(option.id);
    return window.jQuery(
      '<span class="cfb-picker-option">'
      + '<img src="' + escapeHtml(team.helmet) + '" alt="">'
      + escapeHtml(team.label)
      + '</span>'
    );
  }

  function initSelect2() {
    if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.select2) return;
    window.jQuery(root).find('[data-team-select]').select2({
      width: '100%',
      placeholder: 'Search team…',
      allowClear: true,
      templateResult: formatTeamOption,
      templateSelection: formatTeamOption,
    }).on('change', function () {
      onTeamChanged(this);
    });
  }

  function listMax(list) {
    return parseInt(list.getAttribute('data-slots'), 10) || list.querySelectorAll('[data-slot-card]').length;
  }

  function swapOverflow(evt) {
    if (evt.from === evt.to) return;
    if (evt.to.querySelectorAll('[data-slot-card]').length <= listMax(evt.to)) return;
    var displaced = evt.to.children[evt.newIndex + 1];
    if (!displaced || displaced === evt.item) {
      displaced = evt.newIndex > 0 ? evt.to.children[evt.newIndex - 1] : null;
    }
    if (!displaced || displaced === evt.item) return;
    var ref = evt.from.children[evt.oldIndex] || null;
    evt.from.insertBefore(displaced, ref);
  }

  function ensureRankBadge(card) {
    if (card.querySelector('[data-rank-badge]')) return;
    var badge = document.createElement('span');
    badge.className = 'cfb-picker-rank';
    badge.setAttribute('data-rank-badge', '');
    var handle = card.querySelector('[data-drag-handle]');
    if (handle && handle.nextSibling) {
      card.insertBefore(badge, handle.nextSibling);
    } else if (handle) {
      handle.insertAdjacentElement('afterend', badge);
    } else {
      card.insertBefore(badge, card.firstChild);
    }
  }

  function normalizeCards() {
    root.querySelectorAll('[data-ranked-list]').forEach(function (list) {
      list.querySelectorAll('[data-slot-card]').forEach(function (card) {
        card.setAttribute('data-ranked-slot', '');
        card.removeAttribute('data-sleeper-slot');
        ensureRankBadge(card);
      });
    });
    var sleeper = document.getElementById('cfb-top24-sleeper');
    if (!sleeper) return;
    sleeper.querySelectorAll('[data-slot-card]').forEach(function (card) {
      card.setAttribute('data-sleeper-slot', '');
      card.removeAttribute('data-ranked-slot');
      var badge = card.querySelector('[data-rank-badge]');
      if (badge) badge.remove();
    });
  }

  function afterSort() {
    normalizeCards();
    reindexRanks();
    reindexSleepers();
    markDirty(true);
  }

  function initSortable() {
    if (typeof Sortable === 'undefined') return;
    root.querySelectorAll('.cfb-picker-list').forEach(function (list) {
      allSortables.push(Sortable.create(list, {
        group: 'cfb-top24',
        handle: '[data-drag-handle]',
        animation: 150,
        ghostClass: 'is-ghost',
        chosenClass: 'is-chosen',
        onAdd: swapOverflow,
        onEnd: afterSort,
      }));
    });
  }

  function reindexRanks() {
    root.querySelectorAll('[data-ranked-list]').forEach(function (list) {
      var groupKey = list.getAttribute('data-group-key');
      var rankStart = parseInt(list.getAttribute('data-rank-start'), 10) || 1;
      list.querySelectorAll('[data-ranked-slot]').forEach(function (card, index) {
        var rank = rankStart + index;
        card.setAttribute('data-group', groupKey);
        card.setAttribute('data-slot', String(index + 1));
        var badge = card.querySelector('[data-rank-badge]');
        if (badge) badge.textContent = String(rank);
      });
    });
  }

  function reindexSleepers() {
    var sleeper = sleeperGroup();
    if (!sleeper) return;
    root.querySelectorAll('[data-sleeper-slot]').forEach(function (card, index) {
      card.setAttribute('data-group', sleeper.key);
      card.setAttribute('data-slot', String(index + 1));
    });
  }

  function refreshDisabledOptions() {
    var used = selectedTeams();
    root.querySelectorAll('[data-team-select]').forEach(function (select) {
      var current = select.value;
      Array.prototype.forEach.call(select.options, function (opt) {
        if (!opt.value) {
          opt.disabled = false;
          return;
        }
        opt.disabled = !!used[opt.value] && opt.value !== current;
      });
    });
  }

  function firstEmptySelect(selector) {
    var found = null;
    root.querySelectorAll(selector + ' [data-team-select]').forEach(function (select) {
      if (!found && !select.value) found = select;
    });
    return found;
  }

  function hideContextMenu() {
    if (contextMenu) {
      contextMenu.remove();
      contextMenu = null;
    }
  }

  function showContextMenu(x, y, card) {
    hideContextMenu();
    contextMenu = document.createElement('div');
    contextMenu.className = 'cfb-picker-menu';
    contextMenu.style.left = Math.min(x, window.innerWidth - 180) + 'px';
    contextMenu.style.top = Math.min(y, window.innerHeight - 120) + 'px';
    contextMenu.innerHTML = ''
      + '<button type="button" data-ctx="clear">Clear</button>'
      + (card.hasAttribute('data-ranked-slot')
        ? '<button type="button" data-ctx="sleeper">Send to Sleeper</button>'
        : '<button type="button" data-ctx="ranked">Send to first empty rank</button>');
    document.body.appendChild(contextMenu);
    contextMenu.querySelectorAll('button').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var action = btn.getAttribute('data-ctx');
        var select = card.querySelector('[data-team-select]');
        var teamKey = select ? select.value : '';
        hideContextMenu();
        if (action === 'clear') {
          setSelectValue(select, '');
          onTeamChanged(select);
          return;
        }
        if (action === 'sleeper' && teamKey) {
          var emptySleeper = firstEmptySelect('#cfb-top24-sleeper');
          if (!emptySleeper) {
            toast('Sleeper Cell is full.', 'info');
            return;
          }
          setSelectValue(select, '');
          onTeamChanged(select);
          setSelectValue(emptySleeper, teamKey);
          onTeamChanged(emptySleeper);
          return;
        }
        if (action === 'ranked' && teamKey) {
          var emptyRank = firstEmptySelect('[data-ranked-list]');
          if (!emptyRank) {
            toast('All ranked slots are filled.', 'info');
            return;
          }
          setSelectValue(select, '');
          onTeamChanged(select);
          setSelectValue(emptyRank, teamKey);
          onTeamChanged(emptyRank);
        }
      });
    });
  }

  function collectSlots() {
    reindexRanks();
    reindexSleepers();
    var slots = [];
    root.querySelectorAll('[data-ranked-slot]').forEach(function (card) {
      var select = card.querySelector('[data-team-select]');
      var badge = card.querySelector('[data-rank-badge]');
      slots.push({
        group_key: card.getAttribute('data-group'),
        slot: parseInt(card.getAttribute('data-slot'), 10) || 1,
        team_key: select ? select.value : '',
        rank: badge ? parseInt(badge.textContent, 10) : null,
      });
    });
    var sleeper = sleeperGroup();
    if (sleeper) {
      root.querySelectorAll('[data-sleeper-slot]').forEach(function (card, index) {
        var select = card.querySelector('[data-team-select]');
        slots.push({
          group_key: sleeper.key,
          slot: index + 1,
          team_key: select ? select.value : '',
          rank: null,
        });
      });
    }
    return slots;
  }

  function fillYearSelect(years, selected) {
    if (!yearEl) return;
    var list = years && years.length ? years : [selected || 2026];
    yearEl.innerHTML = list.map(function (y) {
      var year = Number(y);
      return '<option value="' + year + '"' + (year === Number(selected) ? ' selected' : '') + '>' + year + '</option>';
    }).join('');
  }

  function applyBundle(data) {
    state.year = data.year || 2026;
    state.years = data.years || [state.year];
    state.activeYear = data.active_year || state.year;
    state.groups = data.groups || [];
    state.catalog = data.catalog || [];
    state.catalogByKey = {};
    state.catalog.forEach(function (team) {
      state.catalogByKey[team.key] = team;
    });
    fillYearSelect(state.years, state.year);
    syncDefaultYearButton();
    render();
    markDirty(false);
  }

  function syncDefaultYearButton() {
    if (!defaultYearBtn) return;
    var isActive = Number(state.year) === Number(state.activeYear);
    defaultYearBtn.classList.toggle('is-active', isActive);
    defaultYearBtn.disabled = isActive;
    defaultYearBtn.textContent = isActive ? 'Default year' : 'Set as default';
    defaultYearBtn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
  }

  function markDirty(dirty) {
    state.dirty = !!dirty;
    if (statusEl) statusEl.textContent = state.dirty ? 'Unsaved changes' : '';
  }

  function errorMessage(error) {
    var data = error && error.response && error.response.data;
    if (!data) return 'Could not save Top 24.';
    if (data.errors) {
      var keys = Object.keys(data.errors);
      if (keys.length) {
        var first = data.errors[keys[0]];
        return Array.isArray(first) ? first[0] : String(first);
      }
    }
    if (data.message) return data.message;
    return 'Could not save Top 24.';
  }

  function load(year) {
    var params = {};
    if (year) params.year = year;
    setupAxios();
    axios.get(cfg.getUrl || '/api/v1/cfb-playoffs-2026/top24', { params: params })
      .then(function (res) {
        if (!res.data || !res.data.status) {
          toast((res.data && res.data.message) || 'Could not load Top 24.', 'error');
          fillYearSelect(state.years, state.year);
          return;
        }
        applyBundle(res.data.data || {});
      })
      .catch(function (error) {
        toast(errorMessage(error), 'error');
        fillYearSelect(state.years, state.year);
      });
  }

  function switchYear(nextYear) {
    if (nextYear === state.year) return;
    if (!state.dirty) {
      load(nextYear);
      return;
    }
    if (typeof Swal === 'undefined') {
      load(nextYear);
      return;
    }
    Swal.fire({
      icon: 'warning',
      title: 'Unsaved changes',
      text: 'Switch year without saving?',
      showCancelButton: true,
      confirmButtonText: 'Switch',
      cancelButtonText: 'Stay',
    }).then(function (result) {
      if (result.isConfirmed) {
        load(nextYear);
        return;
      }
      fillYearSelect(state.years, state.year);
    });
  }

  function save() {
    if (!saveBtn) return;
    saveBtn.disabled = true;
    setupAxios();
    axios.put(cfg.putUrl || '/api/v1/cfb-playoffs-2026/top24', {
      year: state.year,
      slots: collectSlots(),
    })
      .then(function (res) {
        if (!res.data || !res.data.status) {
          toast((res.data && res.data.message) || 'Could not save Top 24.', 'error');
          return;
        }
        applyBundle(res.data.data || {});
        toast(res.data.message || 'Top 24 roster saved.', 'success');
      })
      .catch(function (error) {
        toast(errorMessage(error), 'error');
      })
      .finally(function () {
        saveBtn.disabled = false;
      });
  }

  function setActiveYear() {
    if (!defaultYearBtn || Number(state.year) === Number(state.activeYear)) return;
    defaultYearBtn.disabled = true;
    setupAxios();
    axios.put(cfg.activeYearUrl || '/api/v1/cfb-playoffs-2026/top24/active-year', {
      year: state.year,
    })
      .then(function (res) {
        if (!res.data || !res.data.status) {
          toast((res.data && res.data.message) || 'Could not set the default year.', 'error');
          syncDefaultYearButton();
          return;
        }
        applyBundle(res.data.data || {});
        toast(res.data.message || 'Default year saved.', 'success');
      })
      .catch(function (error) {
        toast(errorMessage(error), 'error');
        syncDefaultYearButton();
      })
      .finally(function () {
        syncDefaultYearButton();
      });
  }
  if (saveBtn) saveBtn.addEventListener('click', save);
  if (defaultYearBtn) defaultYearBtn.addEventListener('click', setActiveYear);
  if (yearEl) {
    yearEl.addEventListener('change', function () {
      switchYear(parseInt(yearEl.value, 10));
    });
  }
  document.addEventListener('click', function (event) {
    if (contextMenu && !contextMenu.contains(event.target)) hideContextMenu();
  });

  load();
})();
