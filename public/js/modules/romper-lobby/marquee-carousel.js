/**
 * Romper Lobby + homepage_v2 mirror — split marquee carousel.
 * Left: headline + What's Buzzing + tease/Read More. Right: photo + dots + band.
 */
(function () {
  'use strict';

  var ROTATE_MS = 4500;
  var STORAGE_PREFIX = 'rr_marquee_shuffle_';

  function todayKey() {
    var d = new Date();
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }

  function shuffleArray(arr) {
    var a = arr.slice();
    for (var i = a.length - 1; i > 0; i--) {
      var j = Math.floor(Math.random() * (i + 1));
      var t = a[i];
      a[i] = a[j];
      a[j] = t;
    }
    return a;
  }

  function collapseCopyLive(wrap) {
    if (!wrap) return;
    wrap.classList.remove('is-expanded');
    var tease = wrap.querySelector('[data-rr-marquee-tease]');
    var full = wrap.querySelector('[data-rr-marquee-full]');
    var btn = wrap.querySelector('[data-rr-marquee-readmore]');
    if (tease && tease.textContent.trim() !== '') tease.removeAttribute('hidden');
    if (full && btn) full.setAttribute('hidden', 'hidden');
    if (btn) {
      btn.setAttribute('aria-expanded', 'false');
      btn.textContent = 'Read More';
    }
  }

  function expandCopyLive(wrap) {
    if (!wrap) return;
    wrap.classList.add('is-expanded');
    var tease = wrap.querySelector('[data-rr-marquee-tease]');
    var full = wrap.querySelector('[data-rr-marquee-full]');
    var btn = wrap.querySelector('[data-rr-marquee-readmore]');
    if (tease) tease.setAttribute('hidden', 'hidden');
    if (full) full.removeAttribute('hidden');
    if (btn) {
      btn.setAttribute('aria-expanded', 'true');
      btn.textContent = 'Show less';
    }
  }

  function toggleCopyLive(wrap) {
    if (!wrap) return;
    if (wrap.classList.contains('is-expanded')) {
      collapseCopyLive(wrap);
    } else {
      expandCopyLive(wrap);
    }
  }

  function syncFromPanel(root, panel) {
    if (!panel) return;
    var headlineEl = root.querySelector('[data-rr-marquee-headline-live]');
    var copyLive = root.querySelector('[data-rr-marquee-copy-live]');
    var teaseEl = copyLive ? copyLive.querySelector('[data-rr-marquee-tease]') : null;
    var fullEl = copyLive ? copyLive.querySelector('[data-rr-marquee-full]') : null;
    var btn = copyLive ? copyLive.querySelector('[data-rr-marquee-readmore]') : null;

    var headline = panel.getAttribute('data-rr-slide-headline') || '';
    var tease = panel.getAttribute('data-rr-slide-tease') || '';
    var caption = panel.getAttribute('data-rr-slide-caption') || '';
    var hasMore = panel.getAttribute('data-rr-slide-has-more') === '1';

    if (headlineEl) headlineEl.textContent = headline;

    if (copyLive) {
      if (tease.trim() === '' && caption.trim() === '') {
        copyLive.setAttribute('hidden', 'hidden');
      } else {
        copyLive.removeAttribute('hidden');
      }
    }

    if (teaseEl) {
      teaseEl.textContent = tease;
      if (tease.trim() === '') teaseEl.setAttribute('hidden', 'hidden');
      else teaseEl.removeAttribute('hidden');
    }
    if (fullEl) {
      fullEl.textContent = caption;
      if (caption.trim() === '') fullEl.setAttribute('hidden', 'hidden');
    }
    if (btn) {
      if (hasMore) {
        btn.removeAttribute('hidden');
      } else {
        btn.setAttribute('hidden', 'hidden');
      }
    }
    collapseCopyLive(copyLive);
    if (!hasMore && tease.trim() === '' && caption.trim() !== '' && fullEl) {
      fullEl.removeAttribute('hidden');
    }
  }

  function initRoot(root) {
    var panelsWrap = root.querySelector('.rr-marquee-panels');
    if (!panelsWrap) return;

    var panels = Array.prototype.slice.call(root.querySelectorAll('[data-rr-marquee-panel]'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('[data-rr-marquee-dot]'));
    if (!panels.length) return;

    var copyLive = root.querySelector('[data-rr-marquee-copy-live]');
    var readBtn = root.querySelector('[data-rr-marquee-readmore]');
    if (readBtn && copyLive) {
      readBtn.addEventListener('click', function () {
        toggleCopyLive(copyLive);
        if (copyLive.classList.contains('is-expanded')) {
          stop();
        } else {
          start();
        }
      });
    }

    var shuffleOn = root.getAttribute('data-rr-marquee-shuffle') === '1';
    if (shuffleOn && panels.length > 1) {
      var storageKey = STORAGE_PREFIX + todayKey();
      var order = null;
      try {
        var raw = sessionStorage.getItem(storageKey);
        if (raw) order = JSON.parse(raw);
      } catch (e) { /* ignore */ }
      if (!Array.isArray(order) || order.length !== panels.length) {
        order = shuffleArray(panels.map(function (_, idx) { return idx; }));
        try {
          sessionStorage.setItem(storageKey, JSON.stringify(order));
        } catch (e2) { /* ignore */ }
      }
      var reordered = order.map(function (i) { return panels[i]; }).filter(Boolean);
      reordered.forEach(function (el) {
        panelsWrap.appendChild(el);
      });
      panels = reordered;
    }

    var i = 0;
    var timer = null;

    function syncBuzzStories(panel) {
      var stories = root.querySelectorAll('[data-rr-buzz-story]');
      if (!stories.length) return;
      var slideIndex = panel ? parseInt(panel.getAttribute('data-rr-slide-index'), 10) : 0;
      if (isNaN(slideIndex)) slideIndex = 0;
      stories.forEach(function (el) {
        var storyIndex = parseInt(el.getAttribute('data-rr-buzz-story'), 10);
        el.classList.toggle('is-active', storyIndex === slideIndex);
      });
    }

    function go(n) {
      i = (n + panels.length) % panels.length;
      panels.forEach(function (el, idx) {
        var on = idx === i;
        el.classList.toggle('is-active', on);
        el.hidden = !on;
      });
      dots.forEach(function (el, idx) {
        el.classList.toggle('is-active', idx === i);
      });
      syncFromPanel(root, panels[i]);
      syncBuzzStories(panels[i]);
    }

    function next() {
      go(i + 1);
    }

    function start() {
      stop();
      if (panels.length > 1) {
        timer = setInterval(next, ROTATE_MS);
      }
    }

    function stop() {
      if (timer) {
        clearInterval(timer);
        timer = null;
      }
    }

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        var n = parseInt(dot.getAttribute('data-rr-marquee-dot'), 10);
        if (isNaN(n)) return;
        go(n);
        start();
      });
    });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', function () {
      if (copyLive && copyLive.classList.contains('is-expanded')) return;
      start();
    });

    syncFromPanel(root, panels[0]);
    syncBuzzStories(panels[0]);
    if (panels.length > 1) {
      start();
    }
  }

  function init() {
    document.querySelectorAll('[data-rr-marquee-root]').forEach(initRoot);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
