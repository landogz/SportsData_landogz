(function () {
  'use strict';

  function syncClamp(root) {
    var copy = root.querySelector('[data-rm-buzz-copy]');
    if (!copy) return;
    var expanded = root.classList.contains('is-expanded');
    var overflow = copy.scrollHeight > copy.clientHeight + 2;
    root.classList.toggle('is-clamped', !expanded && overflow);
  }

  function initRoot(root) {
    var btn = root.querySelector('[data-rm-buzz-toggle]');
    var label = btn ? btn.querySelector('[data-rm-buzz-label]') : null;
    syncClamp(root);
    if (!btn) return;
    btn.addEventListener('click', function () {
      var expanded = root.classList.toggle('is-expanded');
      btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      btn.setAttribute('aria-label', expanded ? 'Show less' : 'Read More');
      if (label) label.textContent = expanded ? 'Show less' : 'Read More';
      window.requestAnimationFrame(function () { syncClamp(root); });
    });
  }

  function init() {
    var roots = document.querySelectorAll('[data-rm-buzz-root]');
    roots.forEach(initRoot);
    window.addEventListener('resize', function () {
      roots.forEach(syncClamp);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
