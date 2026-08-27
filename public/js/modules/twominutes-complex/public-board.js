(function () {
  function profitHtml(val) {
    var v = String(val == null ? '—' : val);
    var cls = '';
    if (v.indexOf('+') === 0) cls = 'tmc-v-pos';
    else if (v.indexOf('-') === 0) cls = 'tmc-v-neg';
    return cls ? '<span class="' + cls + '">' + v + '</span>' : v;
  }

  function esc(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  /** Ensure login links return to the current Complex URL after auth. */
  function loginHref(base) {
    var href = String(base || '/login');
    try {
      var u = new URL(href, window.location.origin);
      if (!u.searchParams.get('redirect')) {
        u.searchParams.set('redirect', window.location.href);
      }
      return u.toString();
    } catch (e) {
      var join = href.indexOf('?') >= 0 ? '&' : '?';
      return href + join + 'redirect=' + encodeURIComponent(window.location.href);
    }
  }

  /** SituationalDD → Situational DD; keep known TC labels readable */
  function formatTcLabel(tc) {
    var s = String(tc == null ? '' : tc).trim();
    if (!s) return '';
    return s
      .replace(/([a-z])([A-Z])/g, '$1 $2')
      .replace(/([A-Z]+)([A-Z][a-z])/g, '$1 $2')
      .replace(/\s+/g, ' ')
      .trim();
  }

  function streakBadgeHtml(streak) {
    var raw = String(streak == null ? '' : streak).trim();
    if (!raw || raw === '—') {
      return '<span class="tmc-streak-badge is-neutral">—</span>';
    }
    var lower = raw.toLowerCase();
    var tone = 'is-neutral';
    if (lower.indexOf('won last') !== -1) {
      tone = 'is-win';
    } else if (lower.indexOf('lost last') !== -1) {
      tone = 'is-loss';
    }
    return '<span class="tmc-streak-badge ' + tone + '" title="' + esc(raw) + '">' + esc(raw) + '</span>';
  }

  function lineSeqHtml(row) {
    return (
      '<div class="tmc-line-seq">' +
        '<span><em>Line</em>' + esc(row.current_line || row.line || '—') + '</span>' +
        '<span><em>Avg</em>' + esc(row.avg_line || '—') + '</span>' +
        '<span><em>LD</em>' + esc(row.avg_ld || '—') + '</span>' +
        '<span><em>Gap</em>' + esc(row.gap_vs_line || '—') + '</span>' +
      '</div>'
    );
  }

  function gradeCard(row) {
    var tone = row.grade_tone || 'watch';
    var meta = 'Rot ' + (row.rot != null ? row.rot : '—') + ' · ' + (formatTcLabel(row.tc) || '—');
    if (row.streak && row.streak !== '—') meta += ' · Streak ' + row.streak;
    if (row.role) meta += ' · ' + row.role;
    return (
      '<div class="tmc-grade-card">' +
        '<div class="tmc-grade-badge ' + tone + '">' +
          '<span class="tmc-letter">' + esc(row.grade || 'D') + '</span>' +
          '<span class="tmc-glabel">' + esc(row.grade_label || 'Watch') + '</span>' +
        '</div>' +
        '<div class="tmc-grade-main">' +
          '<div class="tmc-grade-team">' + esc(row.team || '') + '</div>' +
          '<div class="tmc-grade-meta">' + esc(meta) + '</div>' +
          lineSeqHtml(row) +
        '</div>' +
        '<div class="tmc-grade-side">' +
          '<div class="tmc-grade-line">' + esc(row.current_line || row.line || '—') + '</div>' +
          '<div class="tmc-grade-pct">' + esc(row.pct || '—') + '</div>' +
        '</div>' +
      '</div>'
    );
  }

  function fileRowHtml(row, prev) {
    var rot = row.rot != null ? String(row.rot) : '';
    var team = row.team != null ? String(row.team) : '';
    var prevRot = prev && prev.rot != null ? String(prev.rot) : '';
    var prevTeam = prev && prev.team != null ? String(prev.team) : '';
    var sameGroup = !!(prev && rot === prevRot && team === prevTeam);
    var role = String(row.role == null ? '' : row.role);
    var tcLabel = formatTcLabel(row.tc);

    return (
      '<tr>' +
        '<td class="tmc-num tmc-col-r tmc-rot' + (sameGroup ? ' is-repeat' : '') + '">' + esc(rot) + '</td>' +
        '<td class="tmc-team tmc-col-l' + (sameGroup ? ' is-repeat' : '') + '">' + esc(team) + '</td>' +
        '<td class="tmc-tc tmc-col-l" title="' + esc(tcLabel) + '">' + esc(tcLabel) + '</td>' +
        '<td class="tmc-role tmc-col-l" title="' + esc(role) + '" data-tmc-full="' + esc(role) + '">' + esc(role) + '</td>' +
        '<td class="tmc-streak-cell tmc-col-r">' + streakBadgeHtml(row.streak) + '</td>' +
        '<td class="tmc-num tmc-col-r tmc-line-col">' + esc(row.current_line) + '</td>' +
        '<td class="tmc-num tmc-col-r tmc-avg-col">' + esc(row.avg_line) + '</td>' +
        '<td class="tmc-num tmc-col-r tmc-ld-col">' + esc(row.avg_ld) + '</td>' +
        '<td class="tmc-num tmc-col-r tmc-gap-col">' + esc(row.gap_vs_line) + '</td>' +
        '<td class="tmc-num tmc-col-r tmc-pct-col">' + esc(row.pct) + '</td>' +
      '</tr>'
    );
  }

  function fileRowsHtml(rows) {
    return rows.map(function (row, i) {
      return fileRowHtml(row, i > 0 ? rows[i - 1] : null);
    }).join('');
  }

  function showRoleToast(full) {
    if (!full) return;
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        toast: true,
        position: 'top',
        title: full,
        showConfirmButton: false,
        timer: 4200,
        timerProgressBar: true,
      });
      return;
    }
    var existing = document.getElementById('tmc-role-toast');
    if (existing) existing.remove();
    var el = document.createElement('div');
    el.id = 'tmc-role-toast';
    el.className = 'tmc-role-toast';
    el.setAttribute('role', 'status');
    el.textContent = full;
    document.body.appendChild(el);
    window.setTimeout(function () {
      el.classList.add('is-on');
    }, 10);
    window.setTimeout(function () {
      el.classList.remove('is-on');
      window.setTimeout(function () {
        if (el.parentNode) el.parentNode.removeChild(el);
      }, 220);
    }, 4000);
  }

  function bindRoleTooltips(root) {
    var body = root.querySelector('[data-tmc-file-body]');
    if (!body || body.getAttribute('data-tmc-role-bound') === '1') return;
    body.setAttribute('data-tmc-role-bound', '1');
    body.addEventListener('click', function (e) {
      var cell = e.target.closest('td.tmc-role');
      if (!cell) return;
      var full = cell.getAttribute('data-tmc-full') || cell.getAttribute('title') || cell.textContent || '';
      showRoleToast(full);
    });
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
    root.querySelectorAll('[data-tmc-classic] .tmc-classic-link').forEach(function (a) {
      var href = a.getAttribute('href') || '';
      a.classList.toggle('is-active', href.indexOf('/' + sport + '2mins') !== -1 || href.indexOf(sport + '2mins') !== -1);
    });
  }

  function setPanelsLoading(root, on) {
    root.querySelectorAll('.tmc-scoreboard, [data-tmc-premium], [data-tmc-file]').forEach(function (el) {
      el.classList.toggle('tmc-panel-loading', !!on);
    });
    root.querySelectorAll('[data-tmc-sport], [data-tmc-file-apply]').forEach(function (btn) {
      btn.disabled = !!on;
    });
  }

  function renderFile(root, file, access) {
    if (!root.querySelector('[data-tmc-file]')) return;
    file = file || {};
    var body = root.querySelector('[data-tmc-file-body]');
    var wrap = root.querySelector('[data-tmc-file-wrap]') || root.querySelector('.tmc-file-wrap');
    var meta = root.querySelector('[data-tmc-file-meta]');
    var foot = root.querySelector('[data-tmc-file-foot]');
    var rows = Array.isArray(file.rows) ? file.rows : [];
    var loginUrl = loginHref((access && access.login_url) || root.getAttribute('data-login-url') || '/login');

    if (body) {
      if (!rows.length) {
        body.innerHTML = '<tr><td colspan="10" class="tmc-empty">No rows for this slate. Import TXT in Admin → 2MINS FROM 4D.</td></tr>';
      } else {
        body.innerHTML = fileRowsHtml(rows);
      }
    }

    if (wrap) {
      wrap.classList.toggle('is-locked', !!file.locked);
    }

    if (meta) {
      var labelBits = ['Showing ' + rows.length + ' of ' + (file.total || 0) + ' rows'];
      if (access && access.game_date_label) labelBits.push(access.game_date_label);
      meta.textContent = labelBits.join(' · ');
    }

    bindRoleTooltips(root);

    if (!foot) return;
    if (file.locked) {
      foot.innerHTML =
        '<div class="tmc-lock-cta">' +
          '<p>' + esc((access && access.cta) || 'Login to unlock the full file.') + '</p>' +
          '<a class="tmc-lock-btn" href="' + esc(loginUrl) + '">Login for full file</a>' +
        '</div>';
    } else {
      foot.innerHTML = '';
    }
  }

  function render(root, data) {
    var sport = data.sport || 'cfb';
    var label = sport === 'all' ? 'All Time' : String(sport).toUpperCase();
    setText(root.querySelector('[data-tmc-sb-title]'), '2 Mins Reports — ' + label);
    var dateSel = root.querySelector('[data-tmc-game-date]');
    if (dateSel && data.game_date && !dateSel.querySelector('option[value="' + data.game_date + '"]')) {
      // keep existing options; syncDateSelect handles full refresh
    }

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
    var access = data.access || {};
    if (meta) {
      var typeLabel = (data.board_type === 'ou' ? 'OU' : (data.board_type === 'su' ? 'SU' : 'ATS'));
      meta.textContent =
        premium.length + ' plays · ' + label + ' · ' + typeLabel +
        (data.game_date_label ? ' · ' + data.game_date_label : '') +
        (access.is_member ? '' : ' · Free slice');
    }
    if (grid) {
      if (!premium.length) {
        grid.innerHTML =
          '<div class="tmc-empty">No premium grades yet for this sport. Import a daily 2Mins TXT in Admin → 2MINS FROM 4D.</div>';
      } else {
        grid.innerHTML = premium.map(gradeCard).join('');
      }
    }

    renderFile(root, data.file || {}, Object.assign({}, access, {
      game_date_label: data.game_date_label || '',
    }));
  }

  function init() {
    var root = document.getElementById('tmc-root');
    if (!root || typeof axios === 'undefined') return;
    var cfg = window.TwominutesComplexConfig || {};
    var boardUrl = cfg.boardUrl || root.getAttribute('data-board-url');
    var fileUrl = cfg.fileUrl || root.getAttribute('data-file-url');
    var hasFilePanel = !!root.querySelector('[data-tmc-file]');
    cfg.loginUrl = loginHref(cfg.loginUrl || root.getAttribute('data-login-url') || '/login');
    root.setAttribute('data-login-url', cfg.loginUrl);
    var state = {
      sport: cfg.sport || root.getAttribute('data-sport') || 'cfb',
      gameDate: (root.querySelector('[data-tmc-game-date]') || {}).value || '',
      boardType: cfg.boardType || 'ats',
      loading: false,
      req: 0,
      isMember: !!(cfg.isMember || root.getAttribute('data-is-member') === '1'),
    };

    function filters() {
      return {
        sport: state.sport,
        game_date: state.gameDate || undefined,
        type: state.boardType || 'ats',
        q: (root.querySelector('[data-tmc-file-q]') || {}).value || '',
        tc: (root.querySelector('[data-tmc-file-tc]') || {}).value || '',
        team: (root.querySelector('[data-tmc-file-team]') || {}).value || '',
      };
    }

    function setActiveType(type) {
      state.boardType = type === 'ou' || type === 'su' ? type : 'ats';
      root.querySelectorAll('[data-tmc-type]').forEach(function (btn) {
        var on = btn.getAttribute('data-tmc-type') === state.boardType;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
    }

    function syncDateSelect(dates, selected) {
      var sel = root.querySelector('[data-tmc-game-date]');
      if (!sel || !Array.isArray(dates)) return;
      sel.innerHTML = dates.map(function (d) {
        return '<option value="' + esc(d) + '"' + (d === selected ? ' selected' : '') + '>' + esc(d) + '</option>';
      }).join('');
      state.gameDate = selected || dates[0] || '';
    }

    function load(sport, gameDate, boardType) {
      if (state.loading) return;
      state.loading = true;
      state.sport = sport;
      if (gameDate != null) state.gameDate = gameDate;
      if (boardType != null) setActiveType(boardType);
      state.req += 1;
      var reqId = state.req;

      setActiveSport(root, sport);
      setPanelsLoading(root, true);

      axios.get(boardUrl, {
        params: {
          sport: sport,
          game_date: state.gameDate || undefined,
          type: state.boardType || 'ats',
        },
      })
        .then(function (res) {
          if (reqId !== state.req) return;
          if (!res.data || !res.data.status) throw new Error('Board failed');
          var data = res.data.data || {};
          state.isMember = !!(data.access && data.access.is_member);
          state.gameDate = data.game_date || state.gameDate;
          if (data.board_type) setActiveType(data.board_type);
          syncDateSelect(data.dates || [], state.gameDate);
          render(root, data);
          try {
            var url = new URL(window.location.href);
            url.searchParams.set('sport', sport);
            if (state.gameDate) url.searchParams.set('game_date', state.gameDate);
            url.searchParams.set('type', state.boardType || 'ats');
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

    function loadFile() {
      if (!hasFilePanel || !fileUrl || state.loading) return;
      state.loading = true;
      setPanelsLoading(root, true);

      axios.get(fileUrl, { params: Object.assign(filters(), { page: 1 }) })
        .then(function (res) {
          if (!res.data || !res.data.status) throw new Error('File failed');
          renderFile(root, res.data.data || {}, {
            login_url: cfg.loginUrl || root.getAttribute('data-login-url'),
            cta: 'Login to unlock the full file table.',
            game_date_label: state.gameDate || '',
          });
        })
        .catch(function () {})
        .finally(function () {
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
        load(sport, '');
      });
    });

    var dateSel = root.querySelector('[data-tmc-game-date]');
    if (dateSel) {
      dateSel.addEventListener('change', function () {
        var d = dateSel.value || '';
        if (!d || d === state.gameDate || state.loading) return;
        load(state.sport, d);
      });
    }

    var apply = root.querySelector('[data-tmc-file-apply]');
    if (apply) {
      apply.addEventListener('click', function () {
        loadFile();
      });
    }

    ['data-tmc-file-q', 'data-tmc-file-team'].forEach(function (attr) {
      var el = root.querySelector('[' + attr + ']');
      if (!el) return;
      el.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          loadFile();
        }
      });
    });

    root.querySelectorAll('[data-tmc-type]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var next = btn.getAttribute('data-tmc-type') || 'ats';
        if (next === state.boardType || state.loading) return;
        load(state.sport, state.gameDate, next);
      });
    });

    var tcSel = root.querySelector('[data-tmc-file-tc]');
    if (tcSel) {
      tcSel.addEventListener('change', function () {
        loadFile();
      });
    }

    setActiveType(state.boardType);
    root.querySelectorAll('a[href*="login"]').forEach(function (a) {
      a.setAttribute('href', loginHref(a.getAttribute('href') || '/login'));
    });
    bindRoleTooltips(root);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
