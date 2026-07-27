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

  function resolveImgSrc(url) {
    if (!url) return '';
    if (/^https?:\/\//i.test(url) || url.charAt(0) === '/') return url;
    return '/' + String(url).replace(/^\/+/, '');
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function init() {
    var root = document.getElementById('rmh-root');
    var statusEl = root ? root.querySelector('[data-rmh-status]') : null;
    if (!root) return;

    if (typeof axios === 'undefined') {
      if (statusEl) statusEl.textContent = 'Axios failed to load. Refresh the page.';
      toast('error', 'Axios failed to load');
      return;
    }

    var cfg = window.rmhMarqueeHeroConfig || {};
    var candidatesUrl = cfg.candidatesUrl || root.getAttribute('data-candidates-url');
    var heroesUrl = cfg.heroesUrl || root.getAttribute('data-heroes-url');
    var dateInput = root.querySelector('[data-rmh-date]');
    var leagueSel = root.querySelector('[data-rmh-league]');
    var metaEl = root.querySelector('[data-rmh-meta]');
    var gridEl = root.querySelector('[data-rmh-grid]');
    var gamesEl = root.querySelector('[data-rmh-games]');
    var selectedEl = root.querySelector('[data-rmh-selected]');
    var countEl = root.querySelector('[data-rmh-count]');
    var btnRefresh = root.querySelector('[data-rmh-refresh]');
    var btnClear = root.querySelector('[data-rmh-clear]');
    var btnSave = root.querySelector('[data-rmh-save]');
    var customUrlInput = root.querySelector('[data-rmh-custom-url]');
    var btnAddUrl = root.querySelector('[data-rmh-add-url]');

    var state = {
      candidates: [],
      games: [],
      selected: [],
      league: '',
      loading: false,
      nightLabel: '',
    };

    try {
      state.selected = Array.isArray(cfg.selected) ? cfg.selected.slice() : [];
    } catch (e) {
      state.selected = [];
    }

    // Default date = yesterday (local calendar)
    if (dateInput && !dateInput.value) {
      var d = new Date();
      d.setDate(d.getDate() - 1);
      var yyyy = d.getFullYear();
      var mm = String(d.getMonth() + 1).padStart(2, '0');
      var dd = String(d.getDate()).padStart(2, '0');
      dateInput.value = yyyy + '-' + mm + '-' + dd;
    }

    function setBusy(busy) {
      state.loading = busy;
      [btnRefresh, btnClear, btnSave, dateInput, leagueSel].forEach(function (el) {
        if (el) el.disabled = !!busy;
      });
    }

    function renderSelected() {
      if (!selectedEl) return;
      if (!state.selected.length) {
        selectedEl.innerHTML = '<p class="rmh-selected-empty">No photos selected yet — tap images below.</p>';
      } else {
        selectedEl.innerHTML = state.selected.map(function (url, idx) {
          return (
            '<div class="rmh-chip">' +
              '<img src="' + escapeHtml(resolveImgSrc(url)) + '" alt="Selected ' + (idx + 1) + '" loading="lazy">' +
              '<button type="button" class="rmh-chip-remove" data-rmh-remove="' + escapeHtml(url) + '" aria-label="Remove">&times;</button>' +
            '</div>'
          );
        }).join('');
      }
      if (countEl) countEl.textContent = '(' + state.selected.length + ')';
      syncCardSelection();
    }

    function syncCardSelection() {
      if (!gridEl) return;
      gridEl.querySelectorAll('[data-rmh-url]').forEach(function (card) {
        var url = card.getAttribute('data-rmh-url');
        card.classList.toggle('is-selected', state.selected.indexOf(url) !== -1);
      });
    }

    function toggleSelect(url) {
      if (!url) return;
      var i = state.selected.indexOf(url);
      if (i === -1) {
        if (state.selected.length >= 12) {
          toast('error', 'Max 12 photos for the carousel.');
          return;
        }
        state.selected.push(url);
      } else {
        state.selected.splice(i, 1);
      }
      renderSelected();
    }

    function filteredCandidates() {
      if (!state.league) return state.candidates;
      return state.candidates.filter(function (c) {
        return String(c.league_key || '') === state.league || String(c.league || '') === state.league;
      });
    }

    function fillLeagues() {
      if (!leagueSel) return;
      var map = {};
      state.candidates.forEach(function (c) {
        var key = c.league_key || c.league;
        if (!key || map[key]) return;
        map[key] = c.league || key;
      });
      var current = state.league;
      var html = '<option value="">All leagues</option>';
      Object.keys(map).sort().forEach(function (key) {
        html += '<option value="' + escapeHtml(key) + '"' +
          (current === key ? ' selected' : '') + '>' +
          escapeHtml(map[key]) + '</option>';
      });
      leagueSel.innerHTML = html;
    }

    function renderGames() {
      if (!gamesEl) return;
      if (!state.games.length) {
        gamesEl.innerHTML = '<span class="rmh-selected-empty">No final games found for that night.</span>';
        return;
      }
      gamesEl.innerHTML = state.games.map(function (g) {
        return (
          '<span class="rmh-game-pill">' +
            '<span>' + escapeHtml(g.league || '') + '</span> · ' +
            escapeHtml(g.matchup || '') +
            (g.score ? ' · ' + escapeHtml(g.score) : '') +
          '</span>'
        );
      }).join('');
    }

    function renderGrid() {
      var list = filteredCandidates();
      if (!gridEl || !statusEl) return;
      if (!list.length) {
        gridEl.hidden = true;
        statusEl.hidden = false;
        statusEl.textContent = 'No photos for this filter. Try another night or refresh.';
        return;
      }
      statusEl.hidden = true;
      gridEl.hidden = false;
      gridEl.innerHTML = list.map(function (c) {
        var url = c.url || '';
        var src = resolveImgSrc(c.thumb || url);
        var selected = state.selected.indexOf(url) !== -1;
        return (
          '<button type="button" class="rmh-card-photo' + (selected ? ' is-selected' : '') + '" data-rmh-url="' + escapeHtml(url) + '">' +
            '<img src="' + escapeHtml(src) + '" alt="' + escapeHtml(c.label || 'Photo') + '" loading="lazy">' +
            '<span class="rmh-check">✓</span>' +
            '<div class="rmh-card-photo-body">' +
              '<div class="rmh-card-photo-league">' + escapeHtml(c.league || '') +
                (c.kind === 'logo' ? ' · logo' : '') + '</div>' +
              '<div class="rmh-card-photo-label">' + escapeHtml(c.label || c.caption || 'Photo') + '</div>' +
            '</div>' +
          '</button>'
        );
      }).join('');
    }

    function updateMeta() {
      if (!metaEl) return;
      metaEl.innerHTML =
        'Night: <strong>' + escapeHtml(state.nightLabel || '—') + '</strong> · ' +
        '<strong>' + state.games.length + '</strong> games · ' +
        '<strong>' + state.candidates.length + '</strong> photos · ' +
        'Selected: <strong>' + state.selected.length + '</strong>' +
        (state.selected.length > 1 ? ' → lobby carousel' : '');
    }

    function loadCandidates(refresh) {
      setBusy(true);
      if (statusEl) {
        statusEl.hidden = false;
        statusEl.textContent = refresh ? 'Refreshing last-night photos…' : 'Loading last-night photos…';
      }
      if (gridEl) gridEl.hidden = true;

      var params = {};
      if (dateInput && dateInput.value) params.date = dateInput.value;
      if (refresh) params.refresh = 1;

      return axios.get(candidatesUrl, {
        params: params,
        timeout: 45000,
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      }).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Load failed');
        }
        var data = res.data.data || {};
        state.candidates = Array.isArray(data.candidates) ? data.candidates : [];
        state.games = Array.isArray(data.games) ? data.games : [];
        state.nightLabel = data.night_label || data.night_date || '';
        fillLeagues();
        renderGames();
        renderGrid();
        updateMeta();
      }).catch(function (err) {
        var msg = (err.response && err.response.data && err.response.data.message) ||
          err.message ||
          'Unable to load photos';
        if (statusEl) {
          statusEl.hidden = false;
          statusEl.textContent = msg;
        }
        toast('error', msg);
      }).finally(function () {
        setBusy(false);
      });
    }

    function save() {
      if (!state.selected.length) {
        toast('error', 'Select at least one photo.');
        return;
      }
      setBusy(true);
      axios.put(heroesUrl, {
        hero_images: state.selected,
      }, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      }).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Save failed');
        }
        var data = res.data.data || {};
        state.selected = Array.isArray(data.hero_images) ? data.hero_images : state.selected;
        renderSelected();
        updateMeta();
        toast('success', res.data.message || 'Saved to Romper Lobby');
      }).catch(function (err) {
        var msg = (err.response && err.response.data && err.response.data.message) ||
          err.message ||
          'Unable to save';
        toast('error', msg);
      }).finally(function () {
        setBusy(false);
      });
    }

    if (gridEl) {
      gridEl.addEventListener('click', function (e) {
        var card = e.target.closest('[data-rmh-url]');
        if (!card) return;
        toggleSelect(card.getAttribute('data-rmh-url'));
        updateMeta();
      });
    }

    if (selectedEl) {
      selectedEl.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-rmh-remove]');
        if (!btn) return;
        toggleSelect(btn.getAttribute('data-rmh-remove'));
        updateMeta();
      });
    }

    if (leagueSel) {
      leagueSel.addEventListener('change', function () {
        state.league = leagueSel.value || '';
        renderGrid();
      });
    }

    if (dateInput) {
      dateInput.addEventListener('change', function () {
        loadCandidates(false);
      });
    }

    if (btnRefresh) btnRefresh.addEventListener('click', function () { loadCandidates(true); });
    if (btnClear) {
      btnClear.addEventListener('click', function () {
        state.selected = [];
        renderSelected();
        updateMeta();
      });
    }
    if (btnSave) btnSave.addEventListener('click', save);

    if (btnAddUrl) {
      btnAddUrl.addEventListener('click', function () {
        var url = customUrlInput ? String(customUrlInput.value || '').trim() : '';
        if (!url || !/^https?:\/\//i.test(url)) {
          toast('error', 'Enter a valid http(s) image URL.');
          return;
        }
        toggleSelect(url);
        if (customUrlInput) customUrlInput.value = '';
        updateMeta();
        toast('success', 'URL added to selection');
      });
    }

    renderSelected();
    loadCandidates(false);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
