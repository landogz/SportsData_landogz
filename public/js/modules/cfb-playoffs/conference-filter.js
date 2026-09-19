/**
 * CFB Playoffs 2026 — conference dropdown + strip filter.
 * Axios GET catalog, then show/hide team bundles with no page reload.
 */
(function () {
  'use strict';

  var STORAGE_KEY = 'cfbplayoffs2026_conference';
  var cfg = window.CFB_PLAYOFFS_2026 || {};
  var catalog = null;

  function toast(message, icon) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon || 'info',
      title: message,
      showConfirmButton: false,
      timer: 2400,
      timerProgressBar: true,
    });
  }

  function queryConference() {
    try {
      var params = new URLSearchParams(window.location.search);
      return String(params.get('conference') || '').toLowerCase();
    } catch (e) {
      return '';
    }
  }

  function defaultConference() {
    return (catalog && catalog.default) || cfg.defaultConference || 'playoff';
  }

  function resolveConference(preferred) {
    var id = String(preferred || '').toLowerCase();
    if (id === 'cusa') id = 'usa';
    if (id === 'mwst' || id === 'mw') id = 'mwc';
    if (findConference(id)) return id;
    return defaultConference();
  }

  function findConference(id) {
    if (!catalog || !catalog.conferences) return null;
    id = String(id || '').toLowerCase();
    for (var i = 0; i < catalog.conferences.length; i++) {
      if (catalog.conferences[i].id === id) return catalog.conferences[i];
    }
    return null;
  }

  function setUrl(id, replace) {
    try {
      var url = new URL(window.location.href);
      if (!id || id === defaultConference() || id === 'playoff') {
        url.searchParams.delete('conference');
      } else {
        url.searchParams.set('conference', id);
      }
      window.history[replace ? 'replaceState' : 'pushState']({ conference: id }, '', url);
    } catch (e) {}
  }

  function applyBranding(conf) {
    var name = document.querySelector('[data-cfb-conf-name]');
    var code = document.querySelector('[data-cfb-conf-badge-code]');
    var badge = document.querySelector('[data-cfb-conf-badge]');
    if (!conf) return;
    if (name) name.textContent = conf.label || conf.code;
    if (code) code.textContent = conf.short || conf.code || 'CFB';
    if (badge) badge.classList.toggle('is-prestige', !!conf.is_playoff);

    document.querySelectorAll('[data-cfb-conf-banner-badge]').forEach(function (el) {
      el.classList.toggle('is-prestige', !!conf.is_playoff);
      var short = String(conf.short || conf.code || '').trim();
      var label = String(conf.label || conf.code || '').trim();
      el.classList.toggle('is-code-only', short.toLowerCase() === label.toLowerCase());
    });
    document.querySelectorAll('[data-cfb-conf-banner-name]').forEach(function (el) {
      el.textContent = conf.label || conf.code;
    });
    document.querySelectorAll('[data-cfb-conf-banner-code]').forEach(function (el) {
      el.textContent = conf.short || conf.code || 'CFB';
    });
    document.querySelectorAll('[data-cfb-conf-banner-logo]').forEach(function (img) {
      var src = conf.banner_logo || conf.logo;
      if (!src) return;
      img.src = src;
      img.alt = conf.label || conf.code || 'Conference';
    });

    applyConferenceWings(conf);
  }

  function formatStat(value) {
    if (value === null || value === undefined || String(value).trim() === '') return '—';
    return String(value);
  }

  function setStatText(root, selector, value) {
    if (!root) return;
    root.querySelectorAll(selector).forEach(function (el) {
      el.textContent = formatStat(value);
    });
  }

  function applyConferenceWings(conf) {
    if (!conf || conf.is_playoff) return;
    var wingsMap = (cfg.wingsByConference) || {};
    var stats = wingsMap[conf.id] || {};
    document.querySelectorAll('[data-cfb-live-wings]').forEach(function (banner) {
      setStatText(banner, '[data-cfb-stat-su]', stats.su);
      setStatText(banner, '[data-cfb-stat-ats]', stats.ats);
      setStatText(banner, '[data-cfb-stat-ou]', stats.ou);
      setStatText(banner, '[data-cfb-stat-h_favs]', stats.h_favs);
      setStatText(banner, '[data-cfb-stat-dd_hf]', stats.dd_hf);
      setStatText(banner, '[data-cfb-stat-h_dogs]', stats.h_dogs);
      setStatText(banner, '[data-cfb-stat-r_favs]', stats.r_favs);
      setStatText(banner, '[data-cfb-stat-dd_rf]', stats.dd_rf);
      setStatText(banner, '[data-cfb-stat-r_dog]', stats.r_dog);
    });
  }

  function applyStrip(id) {
    document.querySelectorAll('[data-cfb-conf-chip]').forEach(function (btn) {
      var active = btn.getAttribute('data-cfb-conf-chip') === id;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
  }

  function applyFilter(id, opts) {
    opts = opts || {};
    var conf = findConference(id) || findConference(defaultConference());
    if (!conf) return;
    id = conf.id;

    var isPlayoff = !!conf.is_playoff;
    document.querySelectorAll('[data-cfb-conference-bar], [data-cfb-page-mode]').forEach(function (el) {
      el.setAttribute('data-cfb-active-conference', id);
    });

    document.querySelectorAll('.cfb-team-bundle').forEach(function (bundle) {
      var show = isPlayoff
        ? bundle.getAttribute('data-cfb-playoff') === '1'
        : bundle.getAttribute('data-cfb-conference') === id;
      bundle.classList.toggle('is-hidden', !show);
      bundle.querySelectorAll('[data-cfb-team-card]').forEach(function (card) {
        card.classList.toggle('is-hidden', !show);
      });
    });

    // Conference pages can also include Top 24 copies of the same team — keep first visible only.
    if (!isPlayoff) {
      var seenTeams = {};
      document.querySelectorAll('.cfb-team-bundle:not(.is-hidden)').forEach(function (bundle) {
        var card = bundle.querySelector('[data-cfb-team-card]');
        if (!card) return;
        var key = card.getAttribute('data-cfb-team-card');
        if (!key) return;
        if (seenTeams[key]) {
          bundle.classList.add('is-hidden');
          card.classList.add('is-hidden');
          return;
        }
        seenTeams[key] = true;
      });
    }

    document.querySelectorAll('[data-cfb-playoff-banner]').forEach(function (banner) {
      banner.classList.toggle('is-hidden', !isPlayoff);
    });
    // Top banner (all) + repeating per-conf headers every 4 teams.
    document.querySelectorAll('[data-cfb-conference-banner]').forEach(function (banner) {
      var target = String(banner.getAttribute('data-cfb-conference-banner') || '').toLowerCase();
      var match = !isPlayoff && (target === '' || target === 'all' || target === '1' || target === id);
      banner.classList.toggle('is-hidden', !match);
    });
    // Left-column score carousel slots inside the main banner (chunk 0 per conf).
    document.querySelectorAll('[data-cfb-scoreboard-slot]').forEach(function (slot) {
      var target = String(slot.getAttribute('data-cfb-scoreboard-slot') || '').toLowerCase();
      var match = !isPlayoff && target === id;
      slot.classList.toggle('is-hidden', !match);
    });
    document.querySelectorAll('[data-cfb-scoreboard-logo-fallback]').forEach(function (img) {
      img.classList.toggle('is-hidden', !isPlayoff);
    });

    var empty = document.querySelector('[data-cfb-empty-state]');
    if (empty) {
      var hasTeams = document.querySelectorAll('[data-cfb-team-card]:not(.is-hidden)').length > 0;
      empty.classList.toggle('is-hidden', hasTeams);
      var msg = empty.querySelector('[data-cfb-empty-copy]');
      if (msg) {
        msg.textContent = conf.ready
          ? ''
          : (conf.label || 'This conference') + ' teams are being added.';
      }
    }

    document.body.classList.add('cfb-conf-ready');

    applyBranding(conf);
    applyStrip(id);

    var select = document.querySelector('[data-cfb-conference-select]');
    if (select && select.value !== id) select.value = id;

    try {
      sessionStorage.setItem(STORAGE_KEY, id);
    } catch (e) {}

    if (!opts.skipUrl) setUrl(id, !!opts.replaceUrl);

    document.dispatchEvent(
      new CustomEvent('cfb:conference', { detail: { conference: id, label: conf.label } })
    );
  }

  function fillSelect(conferences) {
    var select = document.querySelector('[data-cfb-conference-select]');
    if (!select) return;
    select.innerHTML = '';
    conferences.forEach(function (conf) {
      var opt = document.createElement('option');
      opt.value = conf.id;
      opt.textContent = (conf.label || conf.short || conf.code) + (conf.ready === false ? ' · soon' : '');
      select.appendChild(opt);
    });
  }

  function fillStrip(conferences) {
    var strip = document.querySelector('[data-cfb-conf-strip]');
    if (!strip) return;
    strip.innerHTML = '';
    conferences.forEach(function (conf) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'cfb-conf-strip__btn' + (conf.is_playoff ? ' is-prestige' : '');
      btn.setAttribute('data-cfb-conf-chip', conf.id);
      btn.setAttribute('aria-pressed', 'false');
      btn.setAttribute('aria-label', conf.label || conf.short || conf.code);

      var label = document.createElement('span');
      label.className = 'cfb-conf-strip__label';
      label.textContent = conf.short || conf.code || conf.label;
      btn.appendChild(label);

      if (conf.logo) {
        btn.classList.add('has-logo');
        var img = document.createElement('img');
        img.className = 'cfb-conf-strip__logo';
        img.src = conf.logo;
        img.alt = '';
        img.setAttribute('aria-hidden', 'true');
        img.loading = 'lazy';
        btn.appendChild(img);
      }

      btn.addEventListener('click', function () {
        applyFilter(conf.id);
      });
      strip.appendChild(btn);
    });
  }

  function bindYearSelect() {
    var yearSelect = document.querySelector('[data-cfb-year-select]');
    if (!yearSelect) return;
    yearSelect.addEventListener('change', function () {
      var href = yearSelect.value;
      if (!href || href === window.location.pathname) return;
      window.location.assign(href);
    });
  }

  function bind() {
    var select = document.querySelector('[data-cfb-conference-select]');
    if (select) {
      select.addEventListener('change', function () {
        applyFilter(select.value);
      });
    }
    bindYearSelect();
    window.addEventListener('popstate', function () {
      applyFilter(resolveConference(queryConference()), { skipUrl: true });
    });
  }

  function boot(data) {
    catalog = data || {};
    fillSelect(catalog.conferences || []);
    fillStrip(catalog.conferences || []);
    bind();
    applyFilter(resolveConference(queryConference()), { replaceUrl: true });
  }

  function init() {
    if (!document.querySelector('[data-cfb-conference-bar]')) return;
    if (typeof axios === 'undefined') {
      console.error('CFB conference filter: axios is missing.');
      return;
    }
    axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrf || '';
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';

    axios
      .get(cfg.conferencesUrl || '/api/v1/cfb-playoffs-2026/conferences')
      .then(function (res) {
        var payload = res && res.data;
        if (!payload || payload.status !== true) {
          toast(payload && payload.message ? payload.message : 'Could not load conferences.', 'error');
          return;
        }
        boot(payload.data);
      })
      .catch(function () {
        toast('Could not load conferences.', 'error');
      });
  }

  window.CfbConferenceFilter = {
    set: function (id) {
      applyFilter(id);
    },
    get: function () {
      var bar = document.querySelector('[data-cfb-conference-bar]');
      return bar ? bar.getAttribute('data-cfb-active-conference') : 'playoff';
    },
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
