(function () {
  var TEASERS = ["What's here?", "What's included?", "See inside"];

  function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  }

  function init(root) {
    var toggle = root.querySelector('[data-hv2-scroll-toggle]');
    var panel = root.querySelector('[data-hv2-scroll-panel]');
    var closeBtn = root.querySelector('[data-hv2-scroll-close]');
    var teaserEl = root.querySelector('[data-hv2-scroll-teaser]');
    if (!toggle || !panel) return;

    var teaserIdx = 0;
    var teaserTimer = null;

    function setOpen(open) {
      root.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) {
        panel.removeAttribute('hidden');
        if (prefersReducedMotion()) {
          root.classList.add('is-instant');
        } else {
          root.classList.remove('is-instant');
          void panel.offsetHeight;
        }
        root.classList.add('is-unfurled');
      } else {
        root.classList.remove('is-unfurled');
        if (prefersReducedMotion()) {
          panel.setAttribute('hidden', 'hidden');
        } else {
          var onEnd = function (e) {
            if (e && e.target !== panel) return;
            panel.removeEventListener('transitionend', onEnd);
            if (!root.classList.contains('is-open')) {
              panel.setAttribute('hidden', 'hidden');
            }
          };
          panel.addEventListener('transitionend', onEnd);
          setTimeout(function () {
            if (!root.classList.contains('is-open')) {
              panel.setAttribute('hidden', 'hidden');
            }
          }, 500);
        }
      }
    }

    function open() {
      setOpen(true);
    }

    function close() {
      setOpen(false);
    }

    function toggleOpen() {
      if (root.classList.contains('is-open')) close();
      else open();
    }

    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      toggleOpen();
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function (e) {
        e.preventDefault();
        close();
        toggle.focus();
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && root.classList.contains('is-open')) {
        close();
        toggle.focus();
      }
    });

    document.addEventListener('click', function (e) {
      if (!root.classList.contains('is-open')) return;
      if (root.contains(e.target)) return;
      close();
    });

    if (teaserEl && TEASERS.length > 1) {
      teaserTimer = setInterval(function () {
        if (root.classList.contains('is-open')) return;
        teaserIdx = (teaserIdx + 1) % TEASERS.length;
        teaserEl.textContent = TEASERS[teaserIdx];
      }, 3400);
    }

    root.addEventListener('remove', function () {
      if (teaserTimer) clearInterval(teaserTimer);
    });
  }

  document.querySelectorAll('[data-hv2-hero-scroll]').forEach(init);
})();
