(function () {
  var ENDPOINTS = {
    yday: '/fetchData_yesterday',
    last7: '/fetchData_7',
    last30: '/fetchData_30',
    overall: '/fetchData_all',
  };
  var LABELS = {
    yday: { primary: "Y'Day", secondary: 'L10', mode: 'yday' },
    last7: { primary: '7 Day Graded Results', mode: 'range' },
    last30: { primary: '30 Days Graded Results', mode: 'range' },
    overall: { primary: '90 Days Graded Results', mode: 'range' },
  };
  // Fallback when API returns empty ecapper_name (Quick Look / 30 / Overall)
  var NAME_FALLBACK = {
    bitler: 'Brian Bitler',
    cdsports: 'CD Sports',
    dasosh: 'Damian Sosh',
    ddamico: "Dionne D'Amico",
    docsport: 'Docs Sports',
    pbjamesp: 'James Patrick',
    jhsports: 'JH Sportsline',
    jfeist: 'Jim Feist',
    jdamico: "Joe D'Amico",
    nellie: 'Joe Nelson',
    jgonz: 'Jorge Gonzalez',
    kthomas: 'Kevin Thomas',
    llacerda: 'Lou Lacerda',
    larry: 'Marc Lawrence',
    mfsports: 'Matt Fargo',
    magicmk: 'Mike Muzyka',
    pbxperts: 'PBXperts',
    rvinci: 'Rob Vinciletti',
    cajun: 'Robbie Gainous',
    pbrocket: 'Rocky Atkinson',
    krogers: 'Rogers Picks',
    mfunaro: 'Tiger Mike Sports',
    tmejia: 'Tony Mejia',
    pbking: 'Victor King',
  };
  var PHOTO_BASE = 'https://www.playbooksports.com';
  var PICKS_BASE = 'https://www.picksite.com/picks?ECAPPER_ID=';
  var cache = {};
  var nameById = {};

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function toInt(v) {
    var n = parseInt(String(v == null ? '' : v).replace(/[^\d-]/g, ''), 10);
    return Number.isFinite(n) ? n : 0;
  }

  function photoUrl(item) {
    var path = String((item && item.photo_lrg) || '').trim();
    if (!path) return '';
    if (/^https?:\/\//i.test(path)) return path;
    return PHOTO_BASE + (path.charAt(0) === '/' ? path : '/' + path);
  }

  function normalizeRows(payload) {
    if (Array.isArray(payload)) return payload;
    if (payload && Array.isArray(payload.data)) return payload.data;
    return [];
  }

  function rememberNames(rows) {
    normalizeRows(rows).forEach(function (item) {
      var id = String((item && item.ecapper_id) || '').trim().toLowerCase();
      var name = String((item && item.ecapper_name) || '').trim();
      if (id && name) nameById[id] = name;
    });
  }

  function displayName(item) {
    var id = String((item && item.ecapper_id) || '').trim();
    var idKey = id.toLowerCase();
    var fromApi = String((item && item.ecapper_name) || '').trim();
    if (fromApi) return fromApi;
    if (idKey && nameById[idKey]) return nameById[idKey];
    if (idKey && NAME_FALLBACK[idKey]) return NAME_FALLBACK[idKey];
    return id || 'Expert';
  }

  function cardHtml(item, period) {
    var meta = LABELS[period] || LABELS.yday;
    var id = String((item && item.ecapper_id) || '').trim();
    var name = displayName(item);
    var href = id ? PICKS_BASE + encodeURIComponent(id) : '#';
    var photo = photoUrl(item);
    var sub = '';
    var record = '';

    if (meta.mode === 'yday') {
      var yday = String((item && item.total_record) || (toInt(item.W) + ' - ' + toInt(item.L) + " = Y'Day"));
      var l10 = String((item && item.total_record_10) || '');
      record = escapeHtml(yday) + (l10 ? '<br>' + escapeHtml(l10) : '');
    } else {
      var w = toInt(item && item.W);
      var l = toInt(item && item.L);
      var p = item && item.P != null && String(item.P) !== '' ? String(item.P) : '0';
      sub = '<span class="rm-sdx-sub">' + escapeHtml(meta.primary) + '</span>';
      record = escapeHtml('Ws  ' + w + ' - ' + l + '  Ls  |  ' + p + '%');
    }

    return (
      '<a class="rm-sdx-card" href="' + escapeHtml(href) + '" target="_blank" rel="noopener">' +
        '<span class="rm-sdx-pic">' +
          (photo
            ? '<img src="' + escapeHtml(photo) + '" alt="' + escapeHtml(name) + '" loading="lazy">'
            : '<span class="rm-sdx-fallback">' + escapeHtml(name.charAt(0) || '?') + '</span>') +
        '</span>' +
        '<span class="rm-sdx-info">' +
          '<span class="rm-sdx-name">' + escapeHtml(name) + '</span>' +
          sub +
          '<span class="rm-sdx-record">' + record + '</span>' +
        '</span>' +
      '</a>'
    );
  }

  function setActive(root, period) {
    root.querySelectorAll('[data-rm-foot-period]').forEach(function (btn) {
      var on = btn.getAttribute('data-rm-foot-period') === period;
      btn.classList.toggle('is-active', on);
      btn.setAttribute('aria-selected', on ? 'true' : 'false');
    });
  }

  function render(root, rows, period) {
    var grid = root.querySelector('[data-rm-foot-grid]');
    if (!grid) return;
    var list = normalizeRows(rows).slice(0, 3);
    if (!list.length) {
      grid.innerHTML = '<p class="rm-sdx-empty">No SDXperts results for this period.</p>';
      return;
    }
    grid.innerHTML = list.map(function (row) {
      return cardHtml(row, period);
    }).join('');
  }

  function fetchPeriod(period) {
    if (cache[period]) return Promise.resolve(cache[period]);
    return axios.get(ENDPOINTS[period]).then(function (res) {
      cache[period] = res.data;
      rememberNames(res.data);
      return res.data;
    });
  }

  function ensureNameMap() {
    if (Object.keys(nameById).length) return Promise.resolve();
    return fetchPeriod('yday').catch(function () {});
  }

  function loadPeriod(root, period) {
    if (!ENDPOINTS[period] || typeof axios === 'undefined') return;

    setActive(root, period);
    root.classList.add('is-loading');
    var grid = root.querySelector('[data-rm-foot-grid]');
    if (grid) grid.innerHTML = '<p class="rm-sdx-empty">Loading SDXperts…</p>';

    ensureNameMap()
      .then(function () {
        return fetchPeriod(period);
      })
      .then(function (data) {
        render(root, data, period);
      })
      .catch(function () {
        if (grid) grid.innerHTML = '<p class="rm-sdx-empty">Unable to load SDXperts right now.</p>';
      })
      .finally(function () {
        root.classList.remove('is-loading');
      });
  }

  function init() {
    var root = document.querySelector('[data-rm-foot-stats]');
    if (!root) return;

    root.querySelectorAll('[data-rm-foot-period]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        loadPeriod(root, btn.getAttribute('data-rm-foot-period') || 'yday');
      });
    });

    var initial = root.querySelector('[data-rm-foot-period].is-active');
    loadPeriod(root, (initial && initial.getAttribute('data-rm-foot-period')) || 'yday');
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
