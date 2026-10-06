/**
 * Game Odds — Live | Yday pack carousel (12s auto-advance, NFL/CFB scoreboard pattern).
 */
(function () {
  'use strict';

  var DEFAULT_MS = 20000;

  function slides(track) {
    return Array.prototype.slice.call(track.querySelectorAll('[data-game-odds-slide]'));
  }

  function currentIndex(track) {
    var list = slides(track);
    if (!list.length) return 0;
    var width = track.clientWidth || 1;
    return Math.max(0, Math.min(list.length - 1, Math.round(track.scrollLeft / width)));
  }

  function updateLogo(root, slide) {
    if (!root || !slide) return;
    var img = root.querySelector('[data-game-odds-logo]');
    var wrap = root.querySelector('[data-game-odds-logo-wrap]');
    var logo = slide.getAttribute('data-logo') || '';
    var league = slide.getAttribute('data-league') || 'Odds';
    if (img && logo) {
      img.src = logo;
      img.alt = league;
    }
    if (wrap) {
      wrap.setAttribute('title', league);
    }
  }

  function updateDots(carousel, index) {
    if (!carousel) return;
    carousel.querySelectorAll('[data-game-odds-dot]').forEach(function (dot) {
      var i = parseInt(dot.getAttribute('data-game-odds-dot') || '0', 10);
      dot.classList.toggle('is-active', i === index);
    });
  }

  function goTo(track, index) {
    var list = slides(track);
    if (!list.length) return;
    var i = ((index % list.length) + list.length) % list.length;
    var width = track.clientWidth || 0;
    track.scrollTo({ left: width * i, behavior: 'smooth' });
    var carousel = track.closest('[data-game-odds-carousel]');
    var root = track.closest('[data-game-odds]');
    updateDots(carousel, i);
    updateLogo(root, list[i]);
  }

  function isVisible(el) {
    if (!el || !el.isConnected) return false;
    if (el.getClientRects().length === 0) return false;
    if (el.hasAttribute('hidden')) return false;
    if (el.closest('[hidden]')) return false;
    return true;
  }

  function bindCarousel(carousel, root) {
    if (!carousel || carousel.getAttribute('data-game-odds-bound') === '1') return null;
    var track = carousel.querySelector('[data-game-odds-track]');
    if (!track) return null;
    carousel.setAttribute('data-game-odds-bound', '1');

    var rotateMs = parseInt(
      carousel.getAttribute('data-rotate-ms') ||
        (root && root.getAttribute('data-rotate-ms')) ||
        String(DEFAULT_MS),
      10
    );
    if (!rotateMs || rotateMs < 3000) rotateMs = DEFAULT_MS;

    var state = {
      carousel: carousel,
      track: track,
      root: root,
      paused: false,
      timer: null,
      rotateMs: rotateMs,
    };

    function stopAuto() {
      if (state.timer) {
        clearInterval(state.timer);
        state.timer = null;
      }
    }

    function startAuto() {
      stopAuto();
      if (state.paused || !isVisible(carousel)) return;
      if (slides(track).length < 2) return;
      state.timer = window.setInterval(function () {
        if (state.paused || !isVisible(carousel)) return;
        goTo(track, currentIndex(track) + 1);
      }, state.rotateMs);
    }

    state.startAuto = startAuto;
    state.stopAuto = stopAuto;

    function pauseAuto() {
      state.paused = true;
      stopAuto();
    }

    function resumeAuto() {
      state.paused = false;
      startAuto();
    }

    carousel.querySelectorAll('[data-game-odds-dot]').forEach(function (dot) {
      dot.addEventListener('click', function () {
        var i = parseInt(dot.getAttribute('data-game-odds-dot') || '0', 10);
        goTo(track, i);
        startAuto();
      });
    });

    var scrollTimer = null;
    track.addEventListener(
      'scroll',
      function () {
        if (scrollTimer) clearTimeout(scrollTimer);
        scrollTimer = setTimeout(function () {
          var i = currentIndex(track);
          updateDots(carousel, i);
          updateLogo(root, slides(track)[i]);
        }, 60);
      },
      { passive: true }
    );

    track.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') {
        e.preventDefault();
        goTo(track, currentIndex(track) - 1);
        startAuto();
      } else if (e.key === 'ArrowRight') {
        e.preventDefault();
        goTo(track, currentIndex(track) + 1);
        startAuto();
      }
    });

    carousel.addEventListener('mouseenter', pauseAuto);
    carousel.addEventListener('mouseleave', resumeAuto);
    carousel.addEventListener('focusin', pauseAuto);
    carousel.addEventListener('focusout', function (e) {
      if (!carousel.contains(e.relatedTarget)) resumeAuto();
    });
    carousel.addEventListener('pointerdown', pauseAuto, { passive: true });
    carousel.addEventListener('pointerup', resumeAuto, { passive: true });
    carousel.addEventListener('touchstart', pauseAuto, { passive: true });
    carousel.addEventListener('touchend', resumeAuto, { passive: true });

    if (typeof ResizeObserver !== 'undefined') {
      var ro = new ResizeObserver(function () {
        var i = currentIndex(track);
        track.scrollTo({ left: (track.clientWidth || 0) * i, behavior: 'auto' });
      });
      ro.observe(track);
    }

    var first = slides(track)[0];
    if (first) updateLogo(root, first);
    startAuto();

    return state;
  }

  function bindRoot(root) {
    if (!root || root.getAttribute('data-game-odds-root-bound') === '1') return;
    root.setAttribute('data-game-odds-root-bound', '1');

    var states = [];
    root.querySelectorAll('[data-game-odds-carousel]').forEach(function (carousel) {
      var state = bindCarousel(carousel, root);
      if (state) states.push(state);
    });

    function showTab(key) {
      root.querySelectorAll('[data-game-odds-tab]').forEach(function (btn) {
        var active = btn.getAttribute('data-game-odds-tab') === key;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      root.querySelectorAll('[data-game-odds-panel]').forEach(function (panel) {
        var active = panel.getAttribute('data-game-odds-panel') === key;
        panel.classList.toggle('is-active', active);
        if (active) {
          panel.removeAttribute('hidden');
        } else {
          panel.setAttribute('hidden', '');
        }
      });

      states.forEach(function (state) {
        if (!state) return;
        if (state.stopAuto) state.stopAuto();
        if (isVisible(state.carousel) && state.startAuto) {
          var list = slides(state.track);
          if (list[0]) {
            goTo(state.track, 0);
          }
          state.startAuto();
        }
      });
    }

    root.querySelectorAll('[data-game-odds-tab]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        showTab(btn.getAttribute('data-game-odds-tab') || 'live');
      });
    });
  }

  function init() {
    document.querySelectorAll('[data-game-odds]').forEach(bindRoot);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
