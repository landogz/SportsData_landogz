(function () {
  function profitHtml(val) {
    var v = String(val == null ? '—' : val);
    var cls = '';
    if (v.indexOf('+') === 0) cls = 'tmc-v-pos';
    else if (v.indexOf('-') === 0) cls = 'tmc-v-neg';
    return cls ? '<span class="' + cls + '">' + v + '</span>' : v;
  }

  function gradeCard(row) {
    var tone = row.grade_tone || 'watch';
    var meta = 'Rot ' + (row.rot != null ? row.rot : '—') + ' · ' + (row.tc || '—');
    if (row.mrt && row.mrt !== '—') meta += ' · MRT ' + row.mrt;
    if (row.role) meta += ' · ' + row.role;
    return (
      '<div class="tmc-grade-card">' +
        '<div class="tmc-grade-badge ' + tone + '">' +
          '<span class="tmc-letter">' + (row.grade || 'D') + '</span>' +
          '<span class="tmc-glabel">' + (row.grade_label || 'Watch') + '</span>' +
        '</div>' +
        '<div class="tmc-grade-main">' +
          '<div class="tmc-grade-team">' + (row.team || '') + '</div>' +
          '<div class="tmc-grade-meta">' + meta + '</div>' +
        '</div>' +
        '<div class="tmc-grade-side">' +
          '<div class="tmc-grade-line">' + (row.line || '—') + '</div>' +
          '<div class="tmc-grade-pct">' + (row.pct || '—') + '</div>' +
        '</div>' +
      '</div>'
    );
  }

  function setText(el, text) {
    if (el) el.textContent = text == null ? '' : String(text);
  }

  function setHtml(el, html) {
    if (el) el.innerHTML = html;
  }

  function setActiveSport(root, sport) {
    root.querySelectorAll('[data-tmc-sport]').forEach(function (btn) {
      btn.classList.toggle('active', btn.getAttribute('data-tmc-sport') === sport);
    });
  }

  function setPanelsLoading(root, on) {
    root.querySelectorAll('.tmc-scoreboard, [data-tmc-premium]').forEach(function (el) {
      el.classList.toggle('tmc-panel-loading', !!on);
    });
    root.querySelectorAll('[data-tmc-sport]').forEach(function (btn) {
      btn.disabled = !!on;
    });
  }

  function render(root, data) {
    var sport = data.sport || 'nba';
    var label = sport === 'all' ? 'All Time' : String(sport).toUpperCase();
    setText(root.querySelector('[data-tmc-sb-title]'), '2 Mins Reports — ' + label);
    setText(root.querySelector('[data-tmc-sb-date]'), data.game_date_label || '');

    var header = data.header || {};
    setText(root.querySelector('[data-tmc-season]'), header.season_wl || '0 · 0');
    var last30 = root.querySelector('[data-tmc-last30]');
    if (last30) {
      last30.textContent = header.last_30 || '0';
      last30.classList.toggle('pos', !!header.profit_pos);
    }
    setText(root.querySelector('[data-tmc-day30wl]'), header.day30_wl || '0 · 0');
    setText(root.querySelector('[data-tmc-status]'), header.status || '● Live');

    var sb = data.scoreboard || {};
    var yd = sb.yesterday || {};
    var w7 = sb.week7 || {};
    var s30 = sb.day30 || {};
    setText(root.querySelector('[data-tmc-yd-w]'), yd.w);
    setText(root.querySelector('[data-tmc-yd-l]'), yd.l);
    setHtml(root.querySelector('[data-tmc-yd-p]'), profitHtml(yd.p));
    setText(root.querySelector('[data-tmc-w7-w]'), w7.w);
    setText(root.querySelector('[data-tmc-w7-l]'), w7.l);
    setHtml(root.querySelector('[data-tmc-w7-p]'), profitHtml(w7.p));
    setText(root.querySelector('[data-tmc-s30-w]'), s30.w);
    setText(root.querySelector('[data-tmc-s30-l]'), s30.l);
    setHtml(root.querySelector('[data-tmc-s30-p]'), profitHtml(s30.p));

    setActiveSport(root, sport);
    var sportsWrap = root.querySelector('[data-tmc-sports]');
    if (sportsWrap && Array.isArray(data.sports)) {
      sportsWrap.querySelectorAll('[data-tmc-sport]').forEach(function (btn) {
        var key = btn.getAttribute('data-tmc-sport');
        var tab = data.sports.find(function (s) { return s.key === key; });
        var rec = btn.querySelector('.tmc-s-rec');
        if (rec && tab) rec.textContent = tab.rec || '';
      });
    }

    var grid = root.querySelector('[data-tmc-grade-grid]');
    var meta = root.querySelector('[data-tmc-premium-meta]');
    var premium = Array.isArray(data.premium) ? data.premium : [];
    if (meta) {
      meta.textContent =
        premium.length + ' plays · ' + label +
        (data.game_date_label ? ' · ' + data.game_date_label : '');
    }
    if (grid) {
      if (!premium.length) {
        grid.innerHTML =
          '<div class="tmc-empty">No premium grades yet for this sport. Import a daily 2Mins TXT in Admin → 2MINS FROM 4D.</div>';
      } else {
        grid.innerHTML = premium.map(gradeCard).join('');
      }
    }
  }

  function init() {
    var root = document.getElementById('tmc-root');
    if (!root || typeof axios === 'undefined') return;
    var cfg = window.TwominutesComplexConfig || {};
    var boardUrl = cfg.boardUrl || root.getAttribute('data-board-url');
    var state = {
      sport: cfg.sport || root.getAttribute('data-sport') || 'nba',
      loading: false,
      req: 0,
    };

    function load(sport) {
      if (state.loading) return;
      state.loading = true;
      state.sport = sport;
      state.req += 1;
      var reqId = state.req;

      setActiveSport(root, sport);
      setPanelsLoading(root, true);

      axios.get(boardUrl, { params: { sport: sport } })
        .then(function (res) {
          if (reqId !== state.req) return;
          if (!res.data || !res.data.status) throw new Error('Board failed');
          render(root, res.data.data || {});
          try {
            var url = new URL(window.location.href);
            url.searchParams.set('sport', sport);
            window.history.replaceState({}, '', url.toString());
          } catch (e) {}
        })
        .catch(function () {})
        .finally(function () {
          if (reqId !== state.req) return;
          state.loading = false;
          setPanelsLoading(root, false);
        });
    }

    root.querySelectorAll('[data-tmc-sport]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var sport = btn.getAttribute('data-tmc-sport');
        if (!sport || sport === state.sport || state.loading) return;
        load(sport);
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
