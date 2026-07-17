(function () {
  function initMarqueePeriod() {
    var root = document.querySelector('.rm-marquee');
    if (!root) return;

    var tabs = root.querySelectorAll('[data-rm-period]');
    var expertEls = root.querySelectorAll('[data-rm-view="expert"]');
    var mlogoEls = root.querySelectorAll('[data-rm-view="last7"]');

    function setPeriod(period) {
      var isLast7 = period === 'last7';
      root.setAttribute('data-period', period);

      tabs.forEach(function (tab) {
        tab.classList.toggle('is-active', tab.getAttribute('data-rm-period') === period);
      });

      expertEls.forEach(function (el) {
        el.hidden = isLast7;
      });
      mlogoEls.forEach(function (el) {
        el.hidden = !isLast7;
      });
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        setPeriod(tab.getAttribute('data-rm-period') || 'yday');
      });
    });

    setPeriod(root.getAttribute('data-period') || 'yday');
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMarqueePeriod);
  } else {
    initMarqueePeriod();
  }
})();
