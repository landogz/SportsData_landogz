/**
 * Homepage V2 — Scoreboard Marquee Drop
 * 0:08 frost countdown → panel unfurls from bottom of Today's Games board.
 * Once per session (sessionStorage); reopen via handle; Esc/X to close.
 */
(function () {
  'use strict';

  var STORAGE_KEY = 'hv2_mq_drop_seen';

  function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function formatClock(seconds) {
    var s = Math.max(0, Math.floor(seconds));
    return '0:' + (s < 10 ? '0' + s : String(s));
  }

  function sessionSeen() {
    try {
      return sessionStorage.getItem(STORAGE_KEY) === '1';
    } catch (e) {
      return false;
    }
  }

  function markSeen() {
    try {
      sessionStorage.setItem(STORAGE_KEY, '1');
    } catch (e) { /* ignore */ }
  }

  function initCarousel(media) {
    if (!media || !media.hasAttribute('data-hv2-mq-carousel')) return;
    var slides = Array.prototype.slice.call(media.querySelectorAll('.hv2-mq-drop__slide'));
    var dots = Array.prototype.slice.call(media.querySelectorAll('[data-hv2-mq-dot]'));
    var bodyEl = media.closest('[data-hv2-mq-drop]')
      ? media.closest('[data-hv2-mq-drop]').querySelector('[data-hv2-mq-body]')
      : null;
    if (slides.length < 2) return;

    var index = 0;
    var timer = null;

    function show(i) {
      index = (i + slides.length) % slides.length;
      slides.forEach(function (slide, n) {
        slide.classList.toggle('is-active', n === index);
      });
      dots.forEach(function (dot, n) {
        dot.classList.toggle('is-active', n === index);
      });
      if (bodyEl) {
        var caption = slides[index].getAttribute('data-hv2-mq-caption') || '';
        bodyEl.textContent = caption;
        bodyEl.hidden = caption === '';
      }
    }

    function next() {
      show(index + 1);
    }

    function start() {
      stop();
      if (prefersReducedMotion()) return;
      timer = window.setInterval(next, 5500);
    }

    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        var n = parseInt(dot.getAttribute('data-hv2-mq-dot'), 10);
        if (isNaN(n)) return;
        show(n);
        start();
      });
    });

    media.addEventListener('mouseenter', stop);
    media.addEventListener('mouseleave', start);
    media.addEventListener('touchstart', stop, { passive: true });

    show(0);
    start();
  }

  function initDrop(root) {
    var drop = root.querySelector('[data-hv2-mq-drop]');
    if (!drop) return;

    var frost = drop.querySelector('[data-hv2-mq-frost]');
    var clock = drop.querySelector('[data-hv2-mq-clock]');
    var panel = drop.querySelector('[data-hv2-mq-panel]');
    var openBtn = drop.querySelector('[data-hv2-mq-open]');
    var closeBtn = drop.querySelector('[data-hv2-mq-close]');
    var skipBtn = drop.querySelector('[data-hv2-mq-skip]');
    var media = drop.querySelector('.hv2-mq-drop__media');
    var secondsAttr = parseInt(drop.getAttribute('data-hv2-mq-seconds') || '8', 10);
    var totalSeconds = isNaN(secondsAttr) ? 8 : Math.max(1, secondsAttr);
    var countdownTimer = null;
    var remaining = totalSeconds;
    var lastFocus = null;

    initCarousel(media);

    function setOpen(open, opts) {
      opts = opts || {};
      root.classList.toggle('is-mq-open', open);
      drop.classList.toggle('is-open', open);
      if (panel) {
        if (open) {
          panel.removeAttribute('hidden');
          void panel.offsetHeight;
          panel.classList.add('is-visible');
        } else {
          panel.classList.remove('is-visible');
          window.setTimeout(function () {
            if (!drop.classList.contains('is-open') && panel) {
              panel.setAttribute('hidden', '');
            }
          }, prefersReducedMotion() ? 0 : 720);
        }
      }
      if (openBtn) {
        openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open || opts.hideHandle) {
          openBtn.setAttribute('hidden', '');
        } else {
          openBtn.removeAttribute('hidden');
        }
      }
      if (open && closeBtn) {
        window.setTimeout(function () {
          try { closeBtn.focus(); } catch (e) { /* ignore */ }
        }, 80);
      }
    }

    function hideFrost() {
      root.classList.remove('is-mq-counting');
      if (frost) frost.setAttribute('hidden', '');
    }

    function showFrost() {
      root.classList.add('is-mq-counting');
      if (frost) frost.removeAttribute('hidden');
    }

    function stopCountdown() {
      if (countdownTimer) {
        window.clearInterval(countdownTimer);
        countdownTimer = null;
      }
    }

    function reveal() {
      stopCountdown();
      hideFrost();
      markSeen();
      setOpen(true, { hideHandle: true });
    }

    function close() {
      setOpen(false);
      hideFrost();
      if (openBtn) {
        window.setTimeout(function () {
          try {
            if (lastFocus && typeof lastFocus.focus === 'function') {
              lastFocus.focus();
            } else {
              openBtn.focus();
            }
          } catch (e) { /* ignore */ }
        }, 40);
      }
    }

    function tick() {
      remaining -= 1;
      if (clock) clock.textContent = formatClock(remaining);
      if (remaining <= 0) {
        reveal();
      }
    }

    function startCeremony() {
      remaining = totalSeconds;
      if (clock) clock.textContent = formatClock(remaining);
      if (panel) {
        panel.classList.remove('is-visible');
        panel.setAttribute('hidden', '');
      }
      setOpen(false, { hideHandle: true });

      if (prefersReducedMotion()) {
        reveal();
        return;
      }

      showFrost();
      stopCountdown();
      countdownTimer = window.setInterval(tick, 1000);
    }

    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        close();
      });
    }

    if (skipBtn) {
      skipBtn.addEventListener('click', function () {
        reveal();
      });
    }

    if (frost) {
      frost.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('[data-hv2-mq-skip]')) {
          return;
        }
        // Tap frost (not skip) also skips — ceremony without waiting.
        if (root.classList.contains('is-mq-counting')) {
          reveal();
        }
      });
    }

    if (openBtn) {
      openBtn.addEventListener('click', function () {
        lastFocus = openBtn;
        setOpen(true);
        hideFrost();
        markSeen();
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && drop.classList.contains('is-open')) {
        e.preventDefault();
        close();
      }
    });

    if (sessionSeen()) {
      hideFrost();
      setOpen(false);
      if (openBtn) openBtn.removeAttribute('hidden');
      return;
    }

    startCeremony();
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-hv2-mq-drop-root]').forEach(initDrop);
  });
})();
