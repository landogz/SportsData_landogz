(function () {
  function init(root) {
    var tabs = root.querySelectorAll('[data-rr-kpi-tab]');
    var panels = root.querySelectorAll('[data-rr-kpi-panel]');
    if (!tabs.length || !panels.length) return;

    function activate(id) {
      tabs.forEach(function (tab) {
        var on = tab.getAttribute('data-rr-kpi-tab') === id;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      panels.forEach(function (panel) {
        var on = panel.getAttribute('data-rr-kpi-panel') === id;
        panel.classList.toggle('is-active', on);
        if (on) {
          panel.removeAttribute('hidden');
        } else {
          panel.setAttribute('hidden', 'hidden');
        }
      });
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activate(tab.getAttribute('data-rr-kpi-tab'));
      });
    });
  }

  document.querySelectorAll('[data-rr-kpi-tabs]').forEach(init);
})();
