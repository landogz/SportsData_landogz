(function () {
  'use strict';

  function pad(n) {
    return String(Math.max(0, n)).padStart(2, '0');
  }

  function tick(root) {
    var target = parseInt(root.getAttribute('data-rm-starts-at') || '0', 10);
    if (!target) return;

    var now = Date.now();
    var diff = Math.max(0, target - now);
    var totalSec = Math.floor(diff / 1000);
    var days = Math.floor(totalSec / 86400);
    var hours = Math.floor((totalSec % 86400) / 3600);
    var minutes = Math.floor((totalSec % 3600) / 60);
    var seconds = totalSec % 60;

    var daysEl = root.querySelector('[data-rm-unit="days"]');
    var hoursEl = root.querySelector('[data-rm-unit="hours"]');
    var minutesEl = root.querySelector('[data-rm-unit="minutes"]');
    var secondsEl = root.querySelector('[data-rm-unit="seconds"]');

    if (daysEl) daysEl.textContent = String(days);
    if (hoursEl) hoursEl.textContent = pad(hours);
    if (minutesEl) minutesEl.textContent = pad(minutes);
    if (secondsEl) secondsEl.textContent = pad(seconds);

    if (diff <= 0) {
      // Reload once when the next daypart starts so labels/mood refresh.
      if (!root.getAttribute('data-rm-reloaded')) {
        root.setAttribute('data-rm-reloaded', '1');
        window.setTimeout(function () {
          window.location.reload();
        }, 1200);
      }
    }
  }

  function init() {
    var root = document.querySelector('.rm-foot-mix[data-rm-starts-at]');
    if (!root) return;
    tick(root);
    window.setInterval(function () {
      tick(root);
    }, 1000);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
