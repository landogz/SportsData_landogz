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

  var FOCAL_POINTS = (window.rmhMarqueeHeroConfig && window.rmhMarqueeHeroConfig.focalPoints) || {
    center: 'Center',
    top: 'Top',
    bottom: 'Bottom',
    left: 'Left',
    right: 'Right',
    'top left': 'Top left',
    'top right': 'Top right',
    'bottom left': 'Bottom left',
    'bottom right': 'Bottom right',
  };
  var FOCAL_DEFAULT =
    (window.rmhMarqueeHeroConfig && window.rmhMarqueeHeroConfig.focalDefault) || 'center';

  var FIT_MODES = (window.rmhMarqueeHeroConfig && window.rmhMarqueeHeroConfig.fitModes) || {
    cover: 'Cover — fill the box, crop the rest',
    contain: 'Contain — show the whole photo',
    fill: 'Stretch — fill the box, may distort',
    'scale-down': 'Scale down — never enlarge',
  };
  var FIT_DEFAULT =
    (window.rmhMarqueeHeroConfig && window.rmhMarqueeHeroConfig.fitDefault) || 'cover';

  function normalizeFocal(value) {
    var focal = String(value == null ? '' : value).trim().toLowerCase().replace(/\s+/g, ' ');
    return Object.prototype.hasOwnProperty.call(FOCAL_POINTS, focal) ? focal : FOCAL_DEFAULT;
  }

  function normalizeFit(value) {
    var fit = String(value == null ? '' : value).trim().toLowerCase();
    return Object.prototype.hasOwnProperty.call(FIT_MODES, fit) ? fit : FIT_DEFAULT;
  }

  // Stretch fills the box by distorting, so a focal point has nothing to do.
  function focalApplies(fit) {
    return fit !== 'fill';
  }

  function hintFor(fit) {
    if (fit === 'fill') {
      return 'Stretch fills the whole box, so focus does not apply — the photo may look squashed.';
    }
    if (fit === 'contain' || fit === 'scale-down') {
      return 'The whole photo shows, so focus decides where it sits inside the box.';
    }
    return 'Focus keeps this part of the photo when the lobby crops it.';
  }

  function normalizeSlides(raw) {
    if (!Array.isArray(raw)) return [];
    var out = [];
    raw.forEach(function (item) {
      if (typeof item === 'string') {
        var u = String(item || '').trim();
        if (u) out.push({ url: u, headline: '', tease: '', caption: '', focal: FOCAL_DEFAULT, fit: FIT_DEFAULT });
        return;
      }
      if (item && typeof item === 'object') {
        var url = String(item.url || '').trim();
        if (!url) return;
        out.push({
          url: url,
          headline: String(item.headline != null ? item.headline : ''),
          tease: String(item.tease != null ? item.tease : ''),
          caption: String(item.caption != null ? item.caption : ''),
          focal: normalizeFocal(item.focal),
          fit: normalizeFit(item.fit),
        });
      }
    });
    return out;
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
    var buzzUrl = cfg.buzzUrl || '';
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
    var badgeInput = root.querySelector('[data-rmh-badge]');
    var bodyInput = root.querySelector('[data-rmh-body]');
    var scoreInput = root.querySelector('[data-rmh-score]');
    var autoCopyInput = root.querySelector('[data-rmh-auto-copy]');
    var shuffleSlidesInput = root.querySelector('[data-rmh-shuffle-slides]');
    var btnFillAuto = root.querySelector('[data-rmh-fill-auto]');
    var buzzGreetingInput = root.querySelector('[data-rmh-buzz-greeting]');
    var buzzBodyInput = root.querySelector('[data-rmh-buzz-body]');

    var state = {
      candidates: [],
      games: [],
      selected: [],
      league: '',
      loading: false,
      nightLabel: '',
    };

    try {
      if (Array.isArray(cfg.heroSlides) && cfg.heroSlides.length) {
        state.selected = normalizeSlides(cfg.heroSlides);
      } else {
        state.selected = normalizeSlides(cfg.selected);
      }
    } catch (e) {
      state.selected = [];
    }

    if (badgeInput && cfg.badge != null) badgeInput.value = cfg.badge;
    if (bodyInput && cfg.body != null) bodyInput.value = cfg.body;
    if (scoreInput && cfg.score != null) scoreInput.value = cfg.score;
    if (autoCopyInput && typeof cfg.autoCopy === 'boolean') autoCopyInput.checked = cfg.autoCopy;
    if (shuffleSlidesInput && typeof cfg.shuffleSlides === 'boolean') shuffleSlidesInput.checked = cfg.shuffleSlides;
    if (buzzGreetingInput && cfg.buzzGreeting != null) buzzGreetingInput.value = cfg.buzzGreeting;
    if (buzzBodyInput && cfg.buzzBody != null) buzzBodyInput.value = cfg.buzzBody;

    if (dateInput && !dateInput.value) {
      var d = new Date();
      d.setDate(d.getDate() - 1);
      var yyyy = d.getFullYear();
      var mm = String(d.getMonth() + 1).padStart(2, '0');
      var dd = String(d.getDate()).padStart(2, '0');
      dateInput.value = yyyy + '-' + mm + '-' + dd;
    }

    function busyEls() {
      return [
        btnRefresh, btnClear, btnSave, dateInput, leagueSel,
        badgeInput, bodyInput, scoreInput, autoCopyInput, btnFillAuto,
        buzzGreetingInput, buzzBodyInput, customUrlInput, btnAddUrl,
      ];
    }

    function setBusy(busy) {
      state.loading = busy;
      busyEls().forEach(function (el) {
        if (el) el.disabled = !!busy;
      });
      if (selectedEl) {
        selectedEl.querySelectorAll('[data-rmh-caption], [data-rmh-remove], [data-rmh-fit]').forEach(function (el) {
          el.disabled = !!busy;
        });
        // Focus stays parked when the fit mode ignores it, busy or not.
        selectedEl.querySelectorAll('[data-rmh-focal]').forEach(function (el) {
          var idx = parseInt(el.getAttribute('data-rmh-focal'), 10);
          var slide = state.selected[idx];
          el.disabled = !!busy || !focalApplies(normalizeFit(slide && slide.fit));
        });
      }
    }

    function selectedIndex(url) {
      for (var i = 0; i < state.selected.length; i++) {
        if (state.selected[i].url === url) return i;
      }
      return -1;
    }

    function selectedUrls() {
      return state.selected.map(function (s) { return s.url; });
    }

    function syncCaptionsFromDom() {
      if (!selectedEl) return;
      selectedEl.querySelectorAll('[data-rmh-caption]').forEach(function (ta) {
        var idx = parseInt(ta.getAttribute('data-rmh-caption'), 10);
        if (isNaN(idx) || !state.selected[idx]) return;
        state.selected[idx].caption = String(ta.value || '');
      });
      selectedEl.querySelectorAll('[data-rmh-headline]').forEach(function (inp) {
        var idx = parseInt(inp.getAttribute('data-rmh-headline'), 10);
        if (isNaN(idx) || !state.selected[idx]) return;
        state.selected[idx].headline = String(inp.value || '');
      });
      selectedEl.querySelectorAll('[data-rmh-tease]').forEach(function (ta) {
        var idx = parseInt(ta.getAttribute('data-rmh-tease'), 10);
        if (isNaN(idx) || !state.selected[idx]) return;
        state.selected[idx].tease = String(ta.value || '');
      });
      // Rows re-render on every select/remove, so the focal choice has to be
      // read back too or it is lost with the old markup.
      selectedEl.querySelectorAll('[data-rmh-focal]').forEach(function (sel) {
        var idx = parseInt(sel.getAttribute('data-rmh-focal'), 10);
        if (isNaN(idx) || !state.selected[idx]) return;
        state.selected[idx].focal = normalizeFocal(sel.value);
      });
      selectedEl.querySelectorAll('[data-rmh-fit]').forEach(function (sel) {
        var idx = parseInt(sel.getAttribute('data-rmh-fit'), 10);
        if (isNaN(idx) || !state.selected[idx]) return;
        state.selected[idx].fit = normalizeFit(sel.value);
      });
    }

    function options(map, current) {
      return Object.keys(map)
        .map(function (key) {
          return (
            '<option value="' + escapeHtml(key) + '"' +
            (key === current ? ' selected' : '') +
            '>' + escapeHtml(map[key]) + '</option>'
          );
        })
        .join('');
    }

    function renderSelected() {
      if (!selectedEl) return;
      if (!state.selected.length) {
        selectedEl.innerHTML = '<p class="rmh-selected-empty">No photos selected yet — tap images below.</p>';
      } else {
        selectedEl.innerHTML = state.selected.map(function (slide, idx) {
          var url = slide.url;
          var focal = normalizeFocal(slide.focal);
          var fit = normalizeFit(slide.fit);
          return (
            '<div class="rmh-slide-row">' +
              '<div class="rmh-chip">' +
                '<img src="' + escapeHtml(resolveImgSrc(url)) + '" alt="Selected ' + (idx + 1) + '" loading="lazy"' +
                  ' data-rmh-preview="' + idx + '"' +
                  ' style="object-fit:' + escapeHtml(fit) + ';object-position:' + escapeHtml(focal) + ';">' +
                '<button type="button" class="rmh-chip-remove" data-rmh-remove="' + escapeHtml(url) + '" aria-label="Remove">&times;</button>' +
              '</div>' +
              '<div class="rmh-slide-caption-wrap">' +
                '<label for="rmh-head-' + idx + '">Headline (slide ' + (idx + 1) + ', optional)</label>' +
                '<input type="text" id="rmh-head-' + idx + '" class="rmh-slide-headline" data-rmh-headline="' + idx + '" maxlength="160" value="' +
                  escapeHtml(slide.headline || '') + '" placeholder="Falls back to score line">' +
                '<label for="rmh-tease-' + idx + '">Tease (~25–30 words)</label>' +
                '<textarea id="rmh-tease-' + idx + '" class="rmh-slide-tease" data-rmh-tease="' + idx + '" maxlength="500" rows="2" placeholder="Short preview before Read More…">' +
                  escapeHtml(slide.tease || '') +
                '</textarea>' +
                '<label for="rmh-cap-' + idx + '">Full copy (after Read More)</label>' +
                '<textarea id="rmh-cap-' + idx + '" class="rmh-slide-caption" data-rmh-caption="' + idx + '" maxlength="2000" rows="4" placeholder="Full slide text…">' +
                  escapeHtml(slide.caption || '') +
                '</textarea>' +
                '<div class="rmh-slide-opts">' +
                  '<div class="rmh-slide-opt">' +
                    '<label for="rmh-fit-' + idx + '">Fill</label>' +
                    '<select id="rmh-fit-' + idx + '" class="rmh-slide-fit" data-rmh-fit="' + idx + '">' +
                      options(FIT_MODES, fit) +
                    '</select>' +
                  '</div>' +
                  '<div class="rmh-slide-opt">' +
                    '<label for="rmh-focal-' + idx + '">Focus</label>' +
                    '<select id="rmh-focal-' + idx + '" class="rmh-slide-focal" data-rmh-focal="' + idx + '"' +
                      (focalApplies(fit) ? '' : ' disabled') + '>' +
                      options(FOCAL_POINTS, focal) +
                    '</select>' +
                  '</div>' +
                  '<span class="rmh-slide-focal-hint" data-rmh-focal-hint="' + idx + '">' +
                    escapeHtml(hintFor(fit)) +
                  '</span>' +
                '</div>' +
              '</div>' +
            '</div>'
          );
        }).join('');
      }
      if (countEl) countEl.textContent = '(' + state.selected.length + ')';
      syncCardSelection();
    }

    function syncCardSelection() {
      if (!gridEl) return;
      var urls = selectedUrls();
      gridEl.querySelectorAll('[data-rmh-url]').forEach(function (card) {
        var url = card.getAttribute('data-rmh-url');
        card.classList.toggle('is-selected', urls.indexOf(url) !== -1);
      });
    }

    function toggleSelect(url) {
      if (!url) return;
      syncCaptionsFromDom();
      var i = selectedIndex(url);
      if (i === -1) {
        if (state.selected.length >= 12) {
          toast('error', 'Max 12 photos for the carousel.');
          return;
        }
        state.selected.push({ url: url, headline: '', tease: '', caption: '' });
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
      var urls = selectedUrls();
      gridEl.innerHTML = list.map(function (c) {
        var url = c.url || '';
        var src = resolveImgSrc(c.thumb || url);
        var selected = urls.indexOf(url) !== -1;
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
        bodyInput.value = caption.slice(0, 2000);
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
      if (shuffleSlidesInput && typeof data.shuffle_slides === 'boolean') shuffleSlidesInput.checked = data.shuffle_slides;
    }

    function applySavedSlides(data) {
      if (Array.isArray(data.hero_slides) && data.hero_slides.length) {
        state.selected = normalizeSlides(data.hero_slides);
      } else if (Array.isArray(data.hero_images)) {
        state.selected = normalizeSlides(data.hero_images);
      }
    }

    function apiHeaders() {
      return { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    }

    function saveBuzzRequest() {
      if (!buzzUrl) {
        return Promise.reject(new Error('Buzz API URL missing.'));
      }
      var greeting = buzzGreetingInput ? String(buzzGreetingInput.value || '').trim() : '';
      var body = buzzBodyInput ? String(buzzBodyInput.value || '').trim() : '';
      if (!greeting && !body) {
        return Promise.resolve(null);
      }
      return axios.put(buzzUrl, {
        buzz_greeting: greeting,
        buzz_body: body,
      }, { headers: apiHeaders() }).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Buzz save failed');
        }
        var data = res.data.data || {};
        if (buzzGreetingInput && data.greeting != null) buzzGreetingInput.value = data.greeting;
        if (buzzBodyInput && data.body != null) buzzBodyInput.value = data.body;
        return data;
      });
    }

    function saveHeroesRequest() {
      syncCaptionsFromDom();
      var payload = {
        badge: badgeInput ? String(badgeInput.value || '').trim() : '',
        body: bodyInput ? String(bodyInput.value || '').trim() : '',
        score: scoreInput ? String(scoreInput.value || '').trim() : '',
        auto_copy: !!(autoCopyInput && autoCopyInput.checked),
        shuffle_slides: !!(shuffleSlidesInput && shuffleSlidesInput.checked),
      };
      if (state.selected.length) {
        payload.hero_slides = state.selected.map(function (s) {
          return {
            url: s.url,
            headline: String(s.headline || '').trim(),
            tease: String(s.tease || '').trim(),
            caption: String(s.caption || '').trim(),
            focal: normalizeFocal(s.focal),
            fit: normalizeFit(s.fit),
          };
        });
      }
      return axios.put(heroesUrl, payload, { headers: apiHeaders() }).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Marquee save failed');
        }
        var data = res.data.data || {};
        applySavedSlides(data);
        applySavedCopy(data);
        renderSelected();
        updateMeta();
        return data;
      });
    }

    function save() {
      setBusy(true);
      if (btnSave) btnSave.textContent = 'Saving…';
      Promise.all([saveBuzzRequest(), saveHeroesRequest()])
        .then(function () {
          toast('success', 'Saved to Romper Lobby');
        })
        .catch(function (err) {
          var msg = (err.response && err.response.data && err.response.data.message) ||
            err.message ||
            'Unable to save';
          toast('error', msg);
        })
        .finally(function () {
          setBusy(false);
          if (btnSave) btnSave.textContent = 'Save to Lobby';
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
      selectedEl.addEventListener('input', function (e) {
        var ta = e.target.closest('[data-rmh-caption]');
        if (!ta) return;
        var idx = parseInt(ta.getAttribute('data-rmh-caption'), 10);
        if (isNaN(idx) || !state.selected[idx]) return;
        state.selected[idx].caption = String(ta.value || '');
      });
      selectedEl.addEventListener('change', function (e) {
        var focalSel = e.target.closest('[data-rmh-focal]');
        var fitSel = focalSel ? null : e.target.closest('[data-rmh-fit]');
        var sel = focalSel || fitSel;
        if (!sel) return;
        var attr = focalSel ? 'data-rmh-focal' : 'data-rmh-fit';
        var idx = parseInt(sel.getAttribute(attr), 10);
        if (isNaN(idx) || !state.selected[idx]) return;

        if (focalSel) {
          state.selected[idx].focal = normalizeFocal(sel.value);
        } else {
          state.selected[idx].fit = normalizeFit(sel.value);
        }

        var fit = normalizeFit(state.selected[idx].fit);
        var focal = normalizeFocal(state.selected[idx].focal);

        // Preview on the thumbnail rather than re-rendering the row, which
        // would blow away an in-progress caption edit.
        var preview = selectedEl.querySelector('[data-rmh-preview="' + idx + '"]');
        if (preview) {
          preview.style.objectFit = fit;
          preview.style.objectPosition = focal;
        }
        if (fitSel) {
          var focalEl = selectedEl.querySelector('[data-rmh-focal="' + idx + '"]');
          if (focalEl) focalEl.disabled = !focalApplies(fit);
          var hintEl = selectedEl.querySelector('[data-rmh-focal-hint="' + idx + '"]');
          if (hintEl) hintEl.textContent = hintFor(fit);
        }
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
        syncCaptionsFromDom();
        state.selected = [];
        renderSelected();
        updateMeta();
      });
    }
    if (btnSave) btnSave.addEventListener('click', save);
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
