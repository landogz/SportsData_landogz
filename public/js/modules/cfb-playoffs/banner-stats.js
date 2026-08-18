/**
 * CFB Playoffs 2026 — right-box Home / Away stats stepper.
 * No page reload. Guest locks toast then go to login.
 */
(function () {
  'use strict';

  var cfg = window.CFB_PLAYOFFS_2026 || {};
  var PANELS = ['home', 'away'];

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

  function prefersReducedMotion() {
    try {
      return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    } catch (e) {
      return false;
    }
  }

  function bindBox(box) {
    var tabs = Array.prototype.slice.call(box.querySelectorAll('[data-cfb-banner-tab]'));
    var panels = Array.prototype.slice.call(box.querySelectorAll('[data-cfb-banner-panel]'));
    var index = 0;
    var timer = null;
    var intervalMs = parseInt(box.getAttribute('data-cfb-banner-interval') || '11000', 10);
    if (!intervalMs || intervalMs < 4000) intervalMs = 11000;

    function show(next) {
      index = ((next % PANELS.length) + PANELS.length) % PANELS.length;
      var id = PANELS[index];

      tabs.forEach(function (tab) {
        var on = tab.getAttribute('data-cfb-banner-tab') === id;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
      });

      panels.forEach(function (panel) {
        var on = panel.getAttribute('data-cfb-banner-panel') === id;
        panel.classList.toggle('is-hidden', !on);
        if (on) {
          panel.removeAttribute('hidden');
        } else {
          panel.setAttribute('hidden', '');
        }
      });
    }

    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }

    function start() {
      stop();
      if (prefersReducedMotion()) return;
      timer = window.setInterval(function () {
        show(index + 1);
      }, intervalMs);
    }

    function go(next, fromUser) {
      show(next);
      if (fromUser) {
        stop();
        start();
      }
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function (e) {
        e.stopPropagation();
        var id = tab.getAttribute('data-cfb-banner-tab');
        var next = PANELS.indexOf(id);
        if (next < 0) return;
        go(next, true);
      });
    });

    box.addEventListener('click', function (e) {
      if (e.target.closest('[data-cfb-banner-tab]')) return;
      if (e.target.closest('.cfb-conf-banner__lock')) return;
      go(index + 1, true);
    });

    box.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
        e.preventDefault();
        go(index + (e.key === 'ArrowRight' ? 1 : -1), true);
      }
    });

    box.setAttribute('tabindex', '0');
    show(0);
    start();
  }

  function bindLocks() {
    document.querySelectorAll('.cfb-conf-banner [data-cfb-lock-stat]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var label = link.getAttribute('data-cfb-lock-stat') || 'This stat';
        toast(label + ' is members only. SU is free.', 'info');
        if (cfg.loginUrl) {
          window.setTimeout(function () {
            window.location.href = cfg.loginUrl;
          }, 700);
        }
      });
    });
  }

  function init() {
    document.querySelectorAll('[data-cfb-banner-stats]').forEach(bindBox);
    bindLocks();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
