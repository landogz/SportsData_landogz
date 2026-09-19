/**
 * CFB Playoffs 2026 — conference scoreboard carousel (Plasma Phase D).
 * One slide at a time · prev/next · dots · swipe · auto-advance.
 */
(function () {
  'use strict';

  var AUTO_MS = 5000;
  var carousels = [];

  function slides(track) {
    return Array.prototype.slice.call(track.querySelectorAll('[data-cfb-score-slide]'));
  }

  function currentIndex(track) {
    var list = slides(track);
    if (!list.length) return 0;
    var width = track.clientWidth || 1;
    return Math.max(0, Math.min(list.length - 1, Math.round(track.scrollLeft / width)));
  }

  function updatePager(carousel, index) {
    if (!carousel) return;
    var list = slides(carousel.querySelector('[data-cfb-score-track]'));
    var total = list.length;
    var label = carousel.querySelector('[data-cfb-score-pager-label]');
    if (label && total > 0) {
      label.textContent = (index + 1) + ' of ' + total;
    }
    carousel.querySelectorAll('[data-cfb-score-dot]').forEach(function (dot) {
      var i = parseInt(dot.getAttribute('data-cfb-score-dot') || '0', 10);
      dot.classList.toggle('is-active', i === index);
    });
  }

  function goTo(track, index) {
    var list = slides(track);
    if (!list.length) return;
    var i = ((index % list.length) + list.length) % list.length;
    var width = track.clientWidth || 0;
    track.scrollTo({ left: width * i, behavior: 'smooth' });
    updatePager(track.closest('[data-cfb-score-carousel]'), i);
  }

  function isCarouselVisible(carousel) {
    if (!carousel || !carousel.isConnected) return false;
    if (carousel.getClientRects().length === 0) return false;
    var hidden = carousel.closest('.is-hidden, [hidden]');
    if (hidden) return false;
    var track = carousel.querySelector('[data-cfb-score-track]');
    return slides(track || carousel).length > 1;
  }

  function bindCarousel(carousel) {
    if (!carousel || carousel.getAttribute('data-cfb-score-bound') === '1') return;
    var track = carousel.querySelector('[data-cfb-score-track]');
    if (!track) return;
    carousel.setAttribute('data-cfb-score-bound', '1');

    var state = {
      carousel: carousel,
      track: track,
      paused: false,
      timer: null,
    };
    carousels.push(state);

    function stopAuto() {
      if (state.timer) {
        clearInterval(state.timer);
        state.timer = null;
      }
    }

    function startAuto() {
      stopAuto();
      if (state.paused || !isCarouselVisible(carousel)) return;
      if (slides(track).length < 2) return;
      state.timer = window.setInterval(function () {
        if (state.paused || !isCarouselVisible(carousel)) return;
        goTo(track, currentIndex(track) + 1);
      }, AUTO_MS);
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

    var prev = carousel.querySelector('[data-cfb-score-prev]');
    var next = carousel.querySelector('[data-cfb-score-next]');
    if (prev) {
      prev.addEventListener('click', function () {
        goTo(track, currentIndex(track) - 1);
        startAuto();
      });
    }
    if (next) {
      next.addEventListener('click', function () {
        goTo(track, currentIndex(track) + 1);
        startAuto();
      });
    }

    carousel.querySelectorAll('[data-cfb-score-dot]').forEach(function (dot) {
      dot.addEventListener('click', function () {
        var i = parseInt(dot.getAttribute('data-cfb-score-dot') || '0', 10);
        goTo(track, i);
        startAuto();
      });
    });

    var scrollTimer = null;
    track.addEventListener('scroll', function () {
      if (scrollTimer) clearTimeout(scrollTimer);
      scrollTimer = setTimeout(function () {
        updatePager(carousel, currentIndex(track));
      }, 60);
    }, { passive: true });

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

    startAuto();
  }

  function restartVisible() {
    carousels.forEach(function (state) {
      if (state.startAuto) state.startAuto();
    });
  }

  function init() {
    document.querySelectorAll('[data-cfb-score-carousel]').forEach(bindCarousel);
    restartVisible();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  document.addEventListener('cfb:conference', function () {
    init();
  });
})();
