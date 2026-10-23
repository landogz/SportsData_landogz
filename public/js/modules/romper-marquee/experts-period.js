(function () {
  function initExpertsPeriod() {
    var root = document.querySelector('.rm-experts');
    if (!root) return;

    var tabs = root.querySelectorAll('[data-rm-experts-period]');
    var panels = root.querySelectorAll('[data-rm-experts-panel]');

    function setPeriod(period) {
      var next = period === 'today' ? 'today' : 'yday';
      root.setAttribute('data-rm-experts-period', next);
      tabs.forEach(function (tab) {
        var on = tab.getAttribute('data-rm-experts-period') === next;
        tab.classList.toggle('is-active', on);
        tab.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      panels.forEach(function (panel) {
        panel.hidden = panel.getAttribute('data-rm-experts-panel') !== next;
      });
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        setPeriod(tab.getAttribute('data-rm-experts-period') || 'yday');
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initExpertsPeriod);
  } else {
    initExpertsPeriod();
  }
})();
