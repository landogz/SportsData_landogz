(function () {
  var shell = document.querySelector('.picks-shell');
  if (!shell) return;

  var VIEWS = ['active', 'purchase', 'grading'];
  var gradingBooted = false;
  var gradingLoading = false;

  function currentView() {
    var panel = shell.querySelector('.picks-panel:not([hidden])');
    return panel ? panel.getAttribute('data-view') : 'active';
  }

  function urlFor(view) {
    if (view === 'purchase') {
      var payParams = new URLSearchParams(window.location.search);
      var pay = payParams.get('pay');
      if (pay === 'card' || pay === 'token') {
        return '/picks/purchase?pay=' + encodeURIComponent(pay);
      }
      return '/picks/purchase';
    }
    if (view === 'grading') return '/picks?view=grading';
    var params = new URLSearchParams(window.location.search);
    ['expert', 'sport', 'type'].forEach(function (key) {
      var el = document.querySelector('.filters-bar [name="' + key + '"]');
      if (el && el.value && el.value !== 'ALL') params.set(key, el.value);
      else params.delete(key);
    });
    params.delete('slip');
    params.delete('pay');
    params.set('view', 'active');
    var q = params.toString();
    return q ? '/picks?' + q : '/picks';
  }

  function loadScript(src) {
    return new Promise(function (resolve, reject) {
      if (document.querySelector('script[src="' + src + '"]')) {
        resolve();
        return;
      }
      var s = document.createElement('script');
      s.src = src;
      s.async = true;
      s.onload = function () {
        resolve();
      };
      s.onerror = reject;
      document.body.appendChild(s);
    });
  }

  function bootGrading() {
    if (gradingBooted || gradingLoading) return Promise.resolve();
    gradingLoading = true;
    var section = document.getElementById('picksGradingSection');
    if (section) {
      var note = section.querySelector('.grading-boot-note');
      if (!note) {
        note = document.createElement('p');
        note.className = 'grading-boot-note cart-note';
        note.textContent = 'Loading grading table…';
        section.insertBefore(note, section.querySelector('.grading-table-wrap'));
      }
      note.hidden = false;
      note.classList.remove('is-error');
    }
    return loadScript('https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js')
      .then(function () {
        return loadScript('/js/modules/picks-grading.js?v=8');
      })
      .then(function () {
        gradingBooted = true;
        gradingLoading = false;
        if (section) {
          var note = section.querySelector('.grading-boot-note');
          if (note && note.textContent === 'Loading grading table…') note.hidden = true;
        }
      })
      .catch(function () {
        gradingLoading = false;
        gradingBooted = false;
        if (section) {
          var note = section.querySelector('.grading-boot-note');
          if (note) {
            note.hidden = false;
            note.classList.add('is-error');
            note.textContent = 'Could not load grading scripts. Refresh and try again.';
          }
        }
      });
  }

  function purchaseReturnPath() {
    var pay = new URLSearchParams(window.location.search).get('pay');
    if (pay === 'card' || pay === 'token') {
      return '/picks/purchase?pay=' + encodeURIComponent(pay);
    }
    return '/picks/purchase';
  }

  function requireLoginForPurchase(returnPath) {
    if (shell.getAttribute('data-auth') === '1') return true;
    var login = shell.getAttribute('data-login-url') || '/login';
    var ret = returnPath || purchaseReturnPath();
    var sep = login.indexOf('?') >= 0 ? '&' : '?';
    window.location.href = login + sep + 'redirect=' + encodeURIComponent(ret);
    return false;
  }

  function show(view, opts) {
    opts = opts || {};
    if (view === 'cart') view = 'active';
    if (VIEWS.indexOf(view) < 0) view = 'active';
    if (view === 'purchase' && !requireLoginForPurchase(purchaseReturnPath())) {
      return;
    }

    shell.querySelectorAll('.picks-panel').forEach(function (panel) {
      var on = panel.getAttribute('data-view') === view;
      panel.hidden = !on;
    });

    var filters = shell.querySelector('.filters-bar');
    if (filters) filters.hidden = view !== 'active';

    var floatSlip = shell.querySelector('.picks-bet-slip--floating');
    if (floatSlip) floatSlip.hidden = view !== 'active';

    shell.querySelectorAll('.page-tab[data-view]').forEach(function (tab) {
      var on = tab.getAttribute('data-view') === view;
      tab.classList.toggle('is-active', on);
      tab.setAttribute('aria-selected', on ? 'true' : 'false');
    });

    if (view === 'purchase' || view === 'active') {
      if (typeof window.PicksCart !== 'undefined' && window.PicksCart.render) {
        window.PicksCart.render();
      }
    }

    if (view === 'grading') bootGrading();

    if (!opts.replace && !opts.skipHistory) {
      var next = urlFor(view);
      if (next !== window.location.pathname + window.location.search) {
        history.pushState({ picksView: view }, '', next);
      }
    } else if (opts.replace) {
      history.replaceState({ picksView: view }, '', urlFor(view));
    }

    document.title =
      (view === 'grading'
        ? 'Grading Results'
        : view === 'purchase'
          ? 'Your Picks'
          : "Today's Picks") + ' — SportsData';
  }

  function viewFromLocation() {
    var path = window.location.pathname.replace(/\/+$/, '');
    if (path.endsWith('/picks/cart')) return 'active';
    if (path.endsWith('/picks/purchase')) return 'purchase';
    var q = new URLSearchParams(window.location.search).get('view');
    if (q === 'cart') return 'active';
    if (q && VIEWS.indexOf(q) >= 0) return q;
    return 'active';
  }

  shell.addEventListener('click', function (e) {
    var tab = e.target.closest('.page-tab[data-view]');
    if (tab && shell.contains(tab)) {
      e.preventDefault();
      show(tab.getAttribute('data-view'));
      return;
    }
    var jump = e.target.closest('[data-picks-view]');
    if (jump && shell.contains(jump)) {
      e.preventDefault();
      var target = jump.getAttribute('data-picks-view');
      if (target === 'cart') {
        show('active');
        if (window.PicksCart && typeof window.PicksCart.openSlip === 'function') {
          window.PicksCart.openSlip();
        }
        return;
      }
      show(target);
    }
  });

  window.addEventListener('popstate', function () {
    show(viewFromLocation(), { skipHistory: true });
  });

  window.PicksTabs = { show: show, current: currentView };

  show(viewFromLocation(), { replace: true });
})();
