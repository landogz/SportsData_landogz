/**
 * CFB Playoffs 2026 — per-team-card SU / ATS / OU mode.
 * Each [data-cfb-team-card] keeps its own mode; selectors do not sync across teams.
 */
(function () {
  var STORAGE_PREFIX = 'cfbplayoffs2026_card_mode:';
  var MODES = { su: true, ats: true, ou: true };
  var cfg = window.CFB_PLAYOFFS_2026 || {};
  var isPaid = String(cfg.access || '').toLowerCase() === 'paid';

  function toastPaidOnly(mode) {
    var label = String(mode || '').toUpperCase();
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'info',
        title: label + ' is members only. SU is free.',
        showConfirmButton: false,
        timer: 2600,
        timerProgressBar: true,
      });
    }
    if (cfg.loginUrl) {
      window.setTimeout(function () {
        window.location.href = cfg.loginUrl;
      }, 700);
    }
  }

  function normalize(mode) {
    mode = String(mode || (isPaid ? 'ats' : 'su')).toLowerCase();
    if (!MODES[mode]) mode = isPaid ? 'ats' : 'su';
    if (!isPaid && mode !== 'su') mode = 'su';
    return mode;
  }

  function teamKey(el) {
    return String(el.getAttribute('data-cfb-team-card') || '').trim();
  }

  function cardsForTeam(team) {
    if (!team) return [];
    return Array.prototype.slice.call(
      document.querySelectorAll('[data-cfb-team-card="' + team + '"]')
    );
  }

  function applyLabels(scope, mode) {
    scope.querySelectorAll('[data-cfb-mode-label]').forEach(function (el) {
      var text = el.getAttribute('data-label-' + mode);
      if (text != null && text !== '') {
        el.textContent = text;
      }
    });
  }

  // Companion to applyLabels for the numeric cells. The conference-foes box
  // carries all three splits (su_conf_* / conf_* / ou_conf_*) as data-val-*,
  // because the server renders one static default and only the tab knows
  // which set the reader actually asked for.
  function applyValues(scope, mode) {
    scope.querySelectorAll('[data-cfb-mode-value]').forEach(function (el) {
      var text = el.getAttribute('data-val-' + mode);
      if (text != null && text !== '') {
        el.textContent = text;
      }
    });
  }

  function applyTabs(scope, mode) {
    scope.querySelectorAll('[data-cfb-mode-selector]').forEach(function (group) {
      group.querySelectorAll('[data-cfb-mode]').forEach(function (tab) {
        var on = tab.getAttribute('data-cfb-mode') === mode;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
      });
    });
  }

  function setCardMode(team, mode, opts) {
    opts = opts || {};
    mode = normalize(mode);
    team = String(team || '').trim();
    if (!team) return;

    cardsForTeam(team).forEach(function (card) {
      card.setAttribute('data-cfb-card-mode', mode);
      applyTabs(card, mode);
      applyLabels(card, mode);
      applyValues(card, mode);
    });

    if (!opts.skipStore) {
      try {
        sessionStorage.setItem(STORAGE_PREFIX + team, mode);
      } catch (e) {}
    }

    try {
      document.dispatchEvent(
        new CustomEvent('cfb:card-mode', { detail: { team: team, mode: mode } })
      );
    } catch (e) {}
  }

  function initCard(card) {
    var team = teamKey(card);
    if (!team) return;

    var stored = null;
    try {
      stored = sessionStorage.getItem(STORAGE_PREFIX + team);
    } catch (e) {}

    var initial = normalize(
      stored || card.getAttribute('data-cfb-card-mode') || 'ats'
    );
    setCardMode(team, initial, { skipStore: !stored });
  }

  function init() {
    var seen = {};
    document.querySelectorAll('[data-cfb-team-card]').forEach(function (card) {
      var team = teamKey(card);
      if (!team || seen[team]) return;
      seen[team] = true;
      initCard(card);
    });

    document.addEventListener('click', function (e) {
      var tab = e.target.closest('[data-cfb-mode-selector] [data-cfb-mode]');
      if (!tab) return;

      var card = tab.closest('[data-cfb-team-card]');
      if (!card) return;

      e.preventDefault();
      var mode = tab.getAttribute('data-cfb-mode');
      if (!isPaid && mode !== 'su') {
        toastPaidOnly(mode);
        setCardMode(teamKey(card), 'su');
        return;
      }
      setCardMode(teamKey(card), mode);
    });
  }

  window.CfbPageMode = {
    set: function (mode, team) {
      if (team) {
        setCardMode(team, mode);
        return;
      }
      document.querySelectorAll('[data-cfb-team-card]').forEach(function (card) {
        var t = teamKey(card);
        if (t) setCardMode(t, mode);
      });
    },
    get: function (team) {
      if (team) {
        var card = document.querySelector('[data-cfb-team-card="' + team + '"]');
        return normalize(card ? card.getAttribute('data-cfb-card-mode') : 'ats');
      }
      return 'ats';
    },
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
