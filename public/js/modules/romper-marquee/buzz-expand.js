(function () {
  'use strict';

  function initRoot(root) {
    var btn = root.querySelector('[data-rm-buzz-toggle]');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var expanded = root.classList.toggle('is-expanded');
      btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      btn.textContent = expanded ? 'Show less' : 'Read More';
    });
  }

  function init() {
    document.querySelectorAll('[data-rm-buzz-root]').forEach(initRoot);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
