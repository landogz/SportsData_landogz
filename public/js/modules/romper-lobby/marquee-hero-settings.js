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

  function shortName(name) {
    var parts = String(name || '').trim().split(/\s+/);
    return parts.length ? parts[parts.length - 1] : 'Team';
  }

  function formatScoreLine(game) {
    if (!game) return '';
    var scoreRaw = String(game.score || '').trim();
    var away = String(game.away || 'Away');
    var home = String(game.home || 'Home');
    if (!scoreRaw || scoreRaw.indexOf('-') === -1) {
      return shortName(away) + ' @ ' + shortName(home);
    }
    var parts = scoreRaw.split('-');
    var a = parseInt(parts[0], 10) || 0;
    var h = parseInt(parts[1], 10) || 0;
    if (a === h) return shortName(away) + ' Tie ' + a + '-' + h;
    if (a > h) return shortName(away) + ' Win ' + a + '-' + h;
    return shortName(home) + ' Win ' + h + '-' + a;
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
    var btnSaveCopy = root.querySelector('[data-rmh-save-copy]');
    var customUrlInput = root.querySelector('[data-rmh-custom-url]');
    var btnAddUrl = root.querySelector('[data-rmh-add-url]');
    var badgeInput = root.querySelector('[data-rmh-badge]');
    var bodyInput = root.querySelector('[data-rmh-body]');
    var scoreInput = root.querySelector('[data-rmh-score]');
    var autoCopyInput = root.querySelector('[data-rmh-auto-copy]');
    var btnFillAuto = root.querySelector('[data-rmh-fill-auto]');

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

    if (badgeInput && cfg.badge != null) badgeInput.value = cfg.badge;
    if (bodyInput && cfg.body != null) bodyInput.value = cfg.body;
    if (scoreInput && cfg.score != null) scoreInput.value = cfg.score;
    if (autoCopyInput && typeof cfg.autoCopy === 'boolean') autoCopyInput.checked = cfg.autoCopy;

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
      [btnRefresh, btnClear, btnSave, btnSaveCopy, dateInput, leagueSel, badgeInput, bodyInput, scoreInput, autoCopyInput, btnFillAuto].forEach(function (el) {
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
      gamesEl.innerHTML = state.games.map(function (g, idx) {
        return (
          '<button type="button" class="rmh-game-pill" data-rmh-game-idx="' + idx + '" title="Use as score line">' +
            '<span>' + escapeHtml(g.league || '') + '</span> · ' +
            escapeHtml(g.matchup || '') +
            (g.score ? ' · ' + escapeHtml(g.score) : '') +
          '</button>'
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
        var label = c.label || c.caption || 'Photo';
        return (
          '<div class="rmh-card-photo' + (selected ? ' is-selected' : '') + '" data-rmh-url="' + escapeHtml(url) + '">' +
            '<button type="button" class="rmh-card-photo-hit" data-rmh-pick-url="' + escapeHtml(url) + '" aria-label="Select photo">' +
              '<img src="' + escapeHtml(src) + '" alt="' + escapeHtml(label) + '" loading="lazy">' +
              '<span class="rmh-check">✓</span>' +
            '</button>' +
            '<div class="rmh-card-photo-body">' +
              '<div class="rmh-card-photo-league">' + escapeHtml(c.league || '') +
                (c.kind === 'logo' ? ' · logo' : '') + '</div>' +
              '<div class="rmh-card-photo-label">' + escapeHtml(label) + '</div>' +
              '<button type="button" class="rmh-use-band" data-rmh-use-band="' + escapeHtml(label) + '">Use as band</button>' +
            '</div>' +
          '</div>'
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

    function applyAutoPreview() {
      var photo = state.candidates.find(function (c) { return c.kind === 'photo' && c.label; });
      if (photo && badgeInput) {
        badgeInput.value = String(photo.label).slice(0, 160);
      }
      if (photo && bodyInput) {
        var caption = String(photo.caption || photo.label || '').trim();
        bodyInput.value = caption.slice(0, 400);
      }
      if (state.games.length && scoreInput) {
        scoreInput.value = formatScoreLine(state.games[0]).slice(0, 160);
      }
      if (autoCopyInput) autoCopyInput.checked = true;
      if (!photo && !state.games.length) {
        toast('error', 'No ESPN games/headlines for this night yet.');
        return;
      }
      toast('success', 'Preview filled — uncheck Auto if you want to keep custom text');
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

    function applySavedCopy(data) {
      if (badgeInput && data.badge != null) badgeInput.value = data.badge;
      if (bodyInput && data.body != null) bodyInput.value = data.body;
      if (scoreInput && data.score != null) scoreInput.value = data.score;
      if (autoCopyInput && typeof data.auto_copy === 'boolean') autoCopyInput.checked = data.auto_copy;
    }

    function saveCopyOnly() {
      setBusy(true);
      axios.put(heroesUrl, {
        badge: badgeInput ? String(badgeInput.value || '').trim() : '',
        body: bodyInput ? String(bodyInput.value || '').trim() : '',
        score: scoreInput ? String(scoreInput.value || '').trim() : '',
        auto_copy: !!(autoCopyInput && autoCopyInput.checked),
      }, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      }).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Save failed');
        }
        applySavedCopy(res.data.data || {});
        toast('success', res.data.message || 'Copy saved to Romper Lobby');
      }).catch(function (err) {
        var msg = (err.response && err.response.data && err.response.data.message) ||
          err.message ||
          'Unable to save copy';
        toast('error', msg);
      }).finally(function () {
        setBusy(false);
      });
    }

    function save() {
      if (!state.selected.length) {
        toast('error', 'Select at least one photo — or use Save copy to Lobby for text only.');
        return;
      }
      setBusy(true);
      axios.put(heroesUrl, {
        hero_images: state.selected,
        badge: badgeInput ? String(badgeInput.value || '').trim() : '',
        body: bodyInput ? String(bodyInput.value || '').trim() : '',
        score: scoreInput ? String(scoreInput.value || '').trim() : '',
        auto_copy: !!(autoCopyInput && autoCopyInput.checked),
      }, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      }).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Save failed');
        }
        var data = res.data.data || {};
        state.selected = Array.isArray(data.hero_images) ? data.hero_images : state.selected;
        applySavedCopy(data);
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
        var useBand = e.target.closest('[data-rmh-use-band]');
        if (useBand) {
          e.preventDefault();
          e.stopPropagation();
          if (badgeInput) {
            badgeInput.value = String(useBand.getAttribute('data-rmh-use-band') || '').slice(0, 160);
            if (autoCopyInput) autoCopyInput.checked = false;
            toast('success', 'Red band updated');
          }
          return;
        }
        var pick = e.target.closest('[data-rmh-pick-url]');
        if (!pick) return;
        toggleSelect(pick.getAttribute('data-rmh-pick-url'));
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

    if (gamesEl) {
      gamesEl.addEventListener('click', function (e) {
        var pill = e.target.closest('[data-rmh-game-idx]');
        if (!pill || !scoreInput) return;
        var idx = parseInt(pill.getAttribute('data-rmh-game-idx'), 10);
        if (isNaN(idx) || !state.games[idx]) return;
        scoreInput.value = formatScoreLine(state.games[idx]).slice(0, 160);
        if (autoCopyInput) autoCopyInput.checked = false;
        toast('success', 'Score line updated');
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
    if (btnSaveCopy) btnSaveCopy.addEventListener('click', saveCopyOnly);
    if (btnFillAuto) btnFillAuto.addEventListener('click', applyAutoPreview);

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
