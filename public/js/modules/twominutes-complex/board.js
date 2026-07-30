(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3200 : 2200,
    });
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function profitClass(val) {
    var s = String(val == null ? '' : val);
    if (s.charAt(0) === '+') return 'tmc-pos';
    if (s.charAt(0) === '-') return 'tmc-neg';
    return '';
  }

  function setText(el, val) {
    if (!el) return;
    el.textContent = val == null ? '—' : String(val);
  }

  function setProfit(el, val) {
    if (!el) return;
    var s = val == null ? '—' : String(val);
    var cls = profitClass(s);
    el.classList.remove('tmc-pos', 'tmc-neg');
    if (cls) el.classList.add(cls);
    el.textContent = s;
  }

  function init() {
    var root = document.getElementById('tmc-root');
    if (!root) return;
    if (typeof axios === 'undefined') {
      toast('error', 'Axios failed to load');
      return;
    }

    var apiUrl = root.getAttribute('data-api-url') || '/api/v1/twominutes-complex';
    var sportsEl = root.querySelector('[data-tmc-sports]');
    var state = {
      sport: 'MLB',
      boards: {},
      sports: [],
      header: {},
      referenceDate: null,
    };

    function renderSports() {
      if (!sportsEl) return;
      sportsEl.innerHTML = state.sports.map(function (s) {
        var active = s.key === state.sport ? ' is-active' : '';
        return (
          '<button type="button" class="tmc-sport-tab' + active + '" data-tmc-sport="' + escapeHtml(s.key) + '" role="tab" aria-selected="' + (s.key === state.sport ? 'true' : 'false') + '">' +
            '<div class="tmc-s-icon" style="background:' + escapeHtml(s.bg || '#1a1a1a') + '">' + escapeHtml(s.icon || '') + '</div>' +
            '<div class="tmc-s-name">' + escapeHtml(s.label || s.key) + '</div>' +
            '<div class="tmc-s-rec">' + escapeHtml(s.rec || '') + '</div>' +
          '</button>'
        );
      }).join('');
    }

    function applyBoard() {
      var board = state.boards[state.sport] || {};
      var yd = board.yesterday || {};
      var w7 = board.last_7 || {};
      var s30 = board.last_30 || {};
      var label = (state.sports.find(function (s) { return s.key === state.sport; }) || {}).label || state.sport;

      setText(root.querySelector('[data-tmc-title]'), '2 Mins Reports — ' + label);
      setText(root.querySelector('[data-tmc-date]'), state.header.status_date || '—');

      setText(root.querySelector('[data-tmc="yd.wins"]'), yd.wins);
      setText(root.querySelector('[data-tmc="yd.losses"]'), yd.losses);
      setProfit(root.querySelector('[data-tmc="yd.profit"]'), yd.profit);

      setText(root.querySelector('[data-tmc="w7.wins"]'), w7.wins);
      setText(root.querySelector('[data-tmc="w7.losses"]'), w7.losses);
      setProfit(root.querySelector('[data-tmc="w7.profit"]'), w7.profit);

      setText(root.querySelector('[data-tmc="s30.wins"]'), s30.wins);
      setText(root.querySelector('[data-tmc="s30.losses"]'), s30.losses);
      setProfit(root.querySelector('[data-tmc="s30.profit"]'), s30.profit);
    }

    function applyHeader() {
      var h = state.header || {};
      setText(root.querySelector('[data-tmc-h="season_wl"]'), h.season_wl);
      setProfit(root.querySelector('[data-tmc-h="last_30_profit"]'), h.last_30_profit);
      setText(root.querySelector('[data-tmc-h="last_30_wl"]'), h.last_30_wl);
      var statusEl = root.querySelector('[data-tmc-h="status"]');
      if (statusEl) {
        statusEl.classList.add('tmc-pos');
        statusEl.textContent = h.status || '—';
      }
    }

    function selectSport(key) {
      if (!key || !state.boards[key]) return;
      state.sport = key;
      renderSports();
      applyBoard();
    }

    if (sportsEl) {
      sportsEl.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-tmc-sport]');
        if (!btn) return;
        selectSport(btn.getAttribute('data-tmc-sport'));
      });
    }

    axios.get(apiUrl, {
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    }).then(function (res) {
      if (!res.data || !res.data.status) {
        throw new Error((res.data && res.data.message) || 'Load failed');
      }
      var data = res.data.data || {};
      state.header = data.header || {};
      state.sports = Array.isArray(data.sports) ? data.sports : [];
      state.boards = data.boards || {};
      state.referenceDate = data.reference_date || null;

      if (!state.boards[state.sport] && state.sports.length) {
        state.sport = state.sports[0].key;
      }

      applyHeader();
      renderSports();
      applyBoard();
    }).catch(function (err) {
      var msg = (err.response && err.response.data && err.response.data.message) ||
        err.message ||
        'Unable to load 2 Mins Complex';
      setText(root.querySelector('[data-tmc-h="status"]'), 'Unavailable');
      toast('error', msg);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
