(function () {
  var cfg = window.TwominutesComplexConfig || {};
  if (cfg.devtoolsBlock === false) return;

  var root = document.getElementById('tmc-root');
  if (!root) return;

  var shield = document.createElement('div');
  shield.className = 'tmc-copy-shield';
  shield.setAttribute('aria-hidden', 'true');
  shield.innerHTML =
    '<div>' +
    '<div class="tmc-copy-shield-title">Content protected</div>' +
    '<div class="tmc-copy-shield-sub">Copying &amp; inspection are disabled on this page.</div>' +
    '</div>';
  document.body.appendChild(shield);

  var titleEl = shield.querySelector('.tmc-copy-shield-title');
  var flashTimer = null;
  var toolsOpen = false;

  function showShield(title, sticky) {
    if (titleEl && title) titleEl.textContent = title;
    root.classList.add('is-shielded');
    shield.classList.add('is-on');
    if (!sticky) {
      clearTimeout(flashTimer);
      flashTimer = setTimeout(function () {
        flashTimer = null;
        if (!toolsOpen) hideShield();
      }, 1100);
    }
  }

  function hideShield() {
    if (toolsOpen || flashTimer) return;
    root.classList.remove('is-shielded');
    shield.classList.remove('is-on');
    if (titleEl) titleEl.textContent = 'Content protected';
  }

  function block(e) {
    e.preventDefault();
    e.stopPropagation();
    return false;
  }

  function clearClipboard() {
    try {
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText('');
      }
    } catch (err) {}
    try {
      if (window.getSelection) {
        var sel = window.getSelection();
        if (sel && sel.removeAllRanges) sel.removeAllRanges();
      }
    } catch (err2) {}
  }

  ['copy', 'cut', 'paste', 'selectstart', 'dragstart', 'contextmenu'].forEach(function (evt) {
    document.addEventListener(
      evt,
      function (e) {
        block(e);
        if (evt === 'copy' || evt === 'cut' || evt === 'contextmenu') {
          clearClipboard();
          showShield('Copy blocked', false);
        }
        return false;
      },
      true
    );
  });

  document.addEventListener(
    'keydown',
    function (e) {
      var key = (e.key || '').toLowerCase();
      var code = e.keyCode || e.which;
      var meta = e.ctrlKey || e.metaKey;
      var shift = e.shiftKey;
      var alt = e.altKey;

      var blocked =
        (meta && ['c', 'x', 'a', 's', 'p', 'u'].indexOf(key) !== -1) ||
        code === 123 ||
        (meta && shift && ['i', 'j', 'c', 'k'].indexOf(key) !== -1) ||
        (meta && alt && key === 'i') ||
        (meta && shift && (code === 73 || code === 74 || code === 67));

      if (blocked) {
        block(e);
        clearClipboard();
        showShield('Shortcut blocked', false);
        return false;
      }
    },
    true
  );

  // Soft DevTools detection (desktop docked tools). Not 100% — browsers cannot fully block inspect.
  var isTouch = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
  if (!isTouch) {
    setInterval(function () {
      var widthGap = Math.abs((window.outerWidth || 0) - (window.innerWidth || 0));
      var heightGap = Math.abs((window.outerHeight || 0) - (window.innerHeight || 0));
      var open = widthGap > 180 || heightGap > 180;
      if (open !== toolsOpen) {
        toolsOpen = open;
        if (toolsOpen) {
          showShield('DevTools blocked', true);
        } else {
          hideShield();
        }
      }
    }, 900);
  }
})();
