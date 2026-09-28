/**
 * Homepage V2 — LIVE bar CFB/NFL toggle, pill slide, card scroll arrows.
 */
(function () {
  'use strict';

  function movePill(toggle, activeBtn) {
    var pill = toggle.querySelector('[data-hv2-live-pill]');
    if (!pill || !activeBtn) return;
    pill.style.width = activeBtn.offsetWidth + 'px';
    pill.style.transform = 'translateX(' + activeBtn.offsetLeft + 'px)';
  }

  function syncArrows(rail) {
    var track = rail.querySelector('[data-hv2-live-cards]');
    var prev = rail.querySelector('[data-hv2-live-prev]');
    var next = rail.querySelector('[data-hv2-live-next]');
    if (!track) return;

    var canScroll = track.scrollWidth > track.clientWidth + 4;
    rail.classList.toggle('is-overflow', canScroll);

    if (!prev || !next) return;
    if (!canScroll) {
      prev.hidden = true;
      next.hidden = true;
      return;
    }
    prev.hidden = track.scrollLeft <= 4;
    next.hidden = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
  }

  function bindRail(rail) {
    var track = rail.querySelector('[data-hv2-live-cards]');
    var prev = rail.querySelector('[data-hv2-live-prev]');
    var next = rail.querySelector('[data-hv2-live-next]');
    if (!track) return;

    function step(dir) {
      var amount = Math.max(240, Math.floor(track.clientWidth * 0.8));
      track.scrollBy({ left: dir * amount, behavior: 'smooth' });
    }

    if (prev) prev.addEventListener('click', function () { step(-1); });
    if (next) next.addEventListener('click', function () { step(1); });
    track.addEventListener('scroll', function () { syncArrows(rail); }, { passive: true });
    window.addEventListener('resize', function () { syncArrows(rail); });
    syncArrows(rail);
  }

  function bindCards(root) {
    root.querySelectorAll('[data-hv2-sc-href]').forEach(function (card) {
      var href = card.getAttribute('data-hv2-sc-href');
      if (!href) return;

      function go(e) {
        if (e.target.closest('a')) return;
        window.location.href = href;
      }

      card.addEventListener('click', go);
      card.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          go(e);
        }
      });
    });
  }

  function init(root) {
    var toggle = root.querySelector('[data-hv2-live-toggle]');
    var buttons = root.querySelectorAll('[data-hv2-live-sport]');
    var panels = root.querySelectorAll('[data-hv2-live-cards]');
    var rails = root.querySelectorAll('[data-hv2-live-rail]');
    if (!buttons.length || !panels.length) return;

    function activate(sport) {
      buttons.forEach(function (btn) {
        var on = btn.getAttribute('data-hv2-live-sport') === sport;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('aria-selected', on ? 'true' : 'false');
        if (on && toggle) movePill(toggle, btn);
      });
      panels.forEach(function (panel) {
        var on = panel.getAttribute('data-hv2-live-cards') === sport;
        panel.classList.toggle('is-active', on);
        if (on) panel.removeAttribute('hidden');
        else panel.setAttribute('hidden', '');
      });
      rails.forEach(function (rail) {
        var on = rail.getAttribute('data-hv2-live-rail') === sport;
        if (on) {
          rail.removeAttribute('hidden');
          syncArrows(rail);
        } else {
          rail.setAttribute('hidden', '');
        }
      });
    }

    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activate(btn.getAttribute('data-hv2-live-sport') || 'cfb');
      });
    });

    rails.forEach(bindRail);
    bindCards(root);

    var active = root.querySelector('.hv2-live-bar__sport.is-active');
    if (toggle && active) {
      movePill(toggle, active);
      window.addEventListener('resize', function () {
        var current = root.querySelector('.hv2-live-bar__sport.is-active');
        if (current) movePill(toggle, current);
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-hv2-live-bar]').forEach(init);
  });
})();
