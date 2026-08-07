/**
 * CFB Playoffs 2026 — page-level SU / ATS / OU mode.
 * One flag on the page. Boxes only read it (no per-box mode state).
 */
(function () {
  var STORAGE_KEY = 'cfbplayoffs2026_page_mode';
  var MODES = { su: true, ats: true, ou: true };

  function root() {
    return document.querySelector('[data-cfb-page-mode]');
  }

  function normalize(mode) {
    mode = String(mode || 'ats').toLowerCase();
    return MODES[mode] ? mode : 'ats';
  }

  function applyLabels(mode) {
    document.querySelectorAll('[data-cfb-mode-label]').forEach(function (el) {
      var key = 'label' + mode.charAt(0).toUpperCase() + mode.slice(1);
      // data-label-su / data-label-ats / data-label-ou
      var attr = 'data-label-' + mode;
      var text = el.getAttribute(attr);
      if (text != null && text !== '') {
        el.textContent = text;
      }
    });
  }

  function applyTabs(mode) {
    document.querySelectorAll('[data-cfb-mode-selector]').forEach(function (group) {
      group.querySelectorAll('[data-cfb-mode]').forEach(function (tab) {
        var on = tab.getAttribute('data-cfb-mode') === mode;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
      });
    });
  }

  function setMode(mode, opts) {
    opts = opts || {};
    mode = normalize(mode);
    var el = root();
    if (!el) return;
    el.setAttribute('data-cfb-page-mode', mode);
    document.documentElement.setAttribute('data-cfb-page-mode', mode);
    applyTabs(mode);
    applyLabels(mode);
    if (!opts.skipStore) {
      try {
        sessionStorage.setItem(STORAGE_KEY, mode);
      } catch (e) {}
    }
    try {
      document.dispatchEvent(new CustomEvent('cfb:page-mode', { detail: { mode: mode } }));
    } catch (e) {}
  }

  function init() {
    var el = root();
    if (!el) return;

    var stored = null;
    try {
      stored = sessionStorage.getItem(STORAGE_KEY);
    } catch (e) {}
    var initial = normalize(stored || el.getAttribute('data-cfb-page-mode') || 'ats');
    setMode(initial, { skipStore: !stored });

    document.addEventListener('click', function (e) {
      var tab = e.target.closest('[data-cfb-mode-selector] [data-cfb-mode]');
      if (!tab) return;
      e.preventDefault();
      setMode(tab.getAttribute('data-cfb-mode'));
    });
  }

  window.CfbPageMode = {
    set: setMode,
    get: function () {
      var el = root();
      return normalize(el ? el.getAttribute('data-cfb-page-mode') : 'ats');
    },
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
