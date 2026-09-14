(function () {
  var PREF_THEME = 'tmm_theme';
  var PREF_DENSITY = 'tmm_density';

  function esc(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function formatDateLabel(d) {
    var s = String(d || '');
    var m = s.match(/^(\d{4})-(\d{2})-(\d{2})/);
    if (!m) return s;
    return m[2] + '/' + m[3] + '/' + m[1];
  }

  /** Ensure login links return to the current Matrix URL after auth. */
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

  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: 2600,
      timerProgressBar: true,
    });
  }

  function splitSeason(wl) {
    var parts = String(wl || '0 · 0').split(/\s*[·•]\s*/);
    return { w: (parts[0] || '0').trim(), l: (parts[1] || '0').trim() };
  }

  function setText(el, text) {
    if (el) el.textContent = text == null ? '' : String(text);
  }

  function debounce(fn, ms) {
    var t;
    return function () {
      var args = arguments;
      var ctx = this;
      clearTimeout(t);
      t = setTimeout(function () { fn.apply(ctx, args); }, ms);
    };
  }

  function csrfHeaders(cfg) {
    var token = cfg.csrf || (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    return token ? { 'X-CSRF-TOKEN': token } : {};
  }

  function lineNum(line) {
    var n = Number(String(line || '').replace(/[^0-9+\-.]/g, ''));
    return isNaN(n) ? null : n;
  }

  function parseStreakPts(streak) {
    var s = String(streak || '');
    var m = s.match(/(\d+)\s*-\s*(\d+)/);
    if (!m) return [42, 48, 50, 52, 50];
    var w = Number(m[1]);
    var l = Number(m[2]);
    var base = Math.round((w / Math.max(w + l, 1)) * 100);
    return [base - 8, base - 3, base + 2, base - 1, base + 4].map(function (v) {
      return Math.max(20, Math.min(80, v));
    });
  }

  function sparkSvg(pts) {
    var w = 220;
    var h = 42;
    var max = Math.max.apply(null, pts);
    var min = Math.min.apply(null, pts);
    var span = Math.max(max - min, 1);
    var step = w / Math.max(pts.length - 1, 1);
    var d = pts.map(function (p, i) {
      var x = i * step;
      var y = h - ((p - min) / span) * (h - 8) - 4;
      return (i ? 'L' : 'M') + x.toFixed(1) + ' ' + y.toFixed(1);
    }).join(' ');
    return (
      '<svg class="tmm-spark" viewBox="0 0 ' + w + ' ' + h + '" aria-hidden="true">' +
        '<path d="' + d + '" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>' +
      '</svg>'
    );
  }

  function convRing(conv) {
    var n = conv == null || conv === '' ? null : Number(conv);
    var cls = 'tmm-conv-ring is-neu';
    var txt = '—';
    if (n != null && !isNaN(n)) {
      if (n > 0) { cls = 'tmm-conv-ring is-pos'; txt = '+' + n; }
      else if (n < 0) { cls = 'tmm-conv-ring is-neg'; txt = String(n); }
      else { txt = '0'; }
    }
    return '<span class="' + cls + '" title="Conviction">' + esc(txt) + '</span>';
  }

  function teamInitials(name) {
    var s = String(name || '?').trim();
    if (!s) return '?';
    var parts = s.split(/\s+/);
    if (parts.length >= 2) return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
    return s.slice(0, 3).toUpperCase();
  }

  function teamLogoHtml(team) {
    var name = team.team || '';
    var shortName = team.team_short || name;
    var initials = teamInitials(name);
    var logo = team.logo_url || '';
    if (logo) {
      return (
        '<div class="tmm-team-logo-cell">' +
          '<img class="tmm-team-logo-img" src="' + esc(logo) + '" alt="' + esc(name) + '" width="40" height="48" loading="lazy"' +
          ' onerror="this.style.display=\'none\';var f=this.nextElementSibling;if(f)f.style.display=\'flex\';">' +
          '<div class="tmm-team-logo tmm-team-logo-fallback" style="display:none" aria-hidden="true">' + esc(initials) + '</div>' +
          '<span class="tmm-team-name">' + esc(shortName) + '</span>' +
        '</div>'
      );
    }
    return (
      '<div class="tmm-team-logo-cell">' +
        '<div class="tmm-team-logo" aria-hidden="true">' + esc(initials) + '</div>' +
        '<span class="tmm-team-name">' + esc(shortName) + '</span>' +
      '</div>'
    );
  }

  /** Compact helmet cell for Foe / Play-on columns (no name under logo). */
  function helmetCellHtml(logoUrl, name, titlePrefix) {
    var label = (titlePrefix ? titlePrefix + ' ' : '') + (name || '');
    if (logoUrl) {
      return (
        '<div class="tmm-helmet-cell" title="' + esc(label) + '">' +
          '<img class="tmm-helmet-img" src="' + esc(logoUrl) + '" alt="' + esc(name || '') + '" width="40" height="48" loading="lazy"' +
          ' onerror="this.style.display=\'none\';var f=this.nextElementSibling;if(f)f.style.display=\'flex\';">' +
          '<div class="tmm-team-logo tmm-helmet-fallback" style="display:none" aria-hidden="true">' + esc(teamInitials(name)) + '</div>' +
        '</div>'
      );
    }
    if (name) {
      return (
        '<div class="tmm-helmet-cell" title="' + esc(label) + '">' +
          '<div class="tmm-team-logo tmm-helmet-fallback" aria-hidden="true">' + esc(teamInitials(name)) + '</div>' +
        '</div>'
      );
    }
    return '<div class="tmm-helmet-cell tmm-helmet-empty" aria-hidden="true"><span class="tmm-qual-mute">—</span></div>';
  }

  function hoverCardHtml(team) {
    var pts = parseStreakPts(team.day_week || team.streak || team.misc || '');
    return (
      '<div class="tmm-hover-card" aria-hidden="true">' +
        '<h4>' + esc(team.team || '') + '</h4>' +
        '<p>Trend · PCT ' + esc(team.pct != null ? team.pct : '—') +
          ' · Conv ' + esc(team.conviction != null ? ((team.conviction > 0 ? '+' : '') + team.conviction) : '—') +
        '</p>' +
        sparkSvg(pts) +
        '<div class="tmm-hover-stats">' +
          '<span>Line ' + esc(team.line || '—') + '</span>' +
          '<span>' + esc(team.the_good || team.misc || '—') + '</span>' +
        '</div>' +
      '</div>'
    );
  }

  function matchesPill(team, pill) {
    var conv = Number(team.conviction);
    var ln = lineNum(team.line);
    var site = String(team.site_day || '').toLowerCase();
    var tone = String(team.tone || '');
    if (!pill || pill === 'all') return true;
    if (pill === 'top') return tone === 'elite' || tone === 'strong' || (!isNaN(conv) && conv >= 2);
    if (pill === 'home') return site.indexOf('home') !== -1 || (ln != null && ln < 0);
    if (pill === 'dogs') return ln != null && ln > 0;
    if (pill === 'high') return !isNaN(conv) && Math.abs(conv) >= 3;
    if (pill === 'pos') return !isNaN(conv) && conv > 0;
    return true;
  }

  function matchesQuery(team, q, chips) {
    var hay = [
      team.team, team.day_week, team.site_day, team.misc, team.mrt, team.one_loss, team.two_loss,
      team.type, team.the_good, team.ytd, team.mid_right, team.far_right, team.line, team.avg_line, team.avg_ld,
      team.tone, team.streak, team.foe,
    ].join(' ').toLowerCase();
    if (q && hay.indexOf(q.toLowerCase()) === -1) return false;
    for (var i = 0; i < chips.length; i++) {
      if (hay.indexOf(String(chips[i]).toLowerCase()) === -1) return false;
    }
    return true;
  }

  function matchesFunnels(team, funnels) {
    var keys = Object.keys(funnels || {});
    for (var i = 0; i < keys.length; i++) {
      var k = keys[i];
      var want = funnels[k];
      if (!want) continue;
      var got = String(team[k] == null ? '' : team[k]);
      if (got !== want) return false;
    }
    return true;
  }

  function funnelBtn(key, label, active, stackLines) {
    var labelHtml;
    if (stackLines && stackLines.length) {
      labelHtml =
        '<span class="tmm-col-label tmm-col-label--stack">' +
        stackLines.map(function (line) {
          return '<span>' + esc(line) + '</span>';
        }).join('') +
        '</span>';
    } else {
      labelHtml = '<span class="tmm-col-label">' + esc(label) + '</span>';
    }
    return (
      '<span class="tmm-funnel-wrap">' +
        labelHtml +
        '<button type="button" class="tmm-funnel-btn' + (active ? ' is-on' : '') + '" data-funnel-key="' + esc(key) + '" aria-label="Filter ' + esc(label) + '">▾</button>' +
      '</span>'
    );
  }

  function mainTeamRowMlb(team) {
    return (
      '<div class="tmm-team-row tmm-grid-main ' + esc(team.row_class || 'row-off') + '"' +
        ' data-team="' + esc(team.team) + '" tabindex="0" role="button">' +
        teamLogoHtml(team) +
        '<div class="tmm-team-cell tmm-line">' + esc(team.line || '—') + '</div>' +
        '<div class="tmm-team-cell tmm-stat">' + esc(team.day_week || '—') + '</div>' +
        '<div class="tmm-team-cell tmm-stat">' + esc(team.site_day || '—') + '</div>' +
        '<div class="tmm-misc">' + esc(team.the_good || team.misc || '—') + '</div>' +
        '<div class="tmm-mrt"><div class="tmm-mrt-core">' + esc(team.mid_right || '—') + '</div></div>' +
        '<div class="tmm-team-cell tmm-stat">' + esc(team.far_right || '—') + '</div>' +
        '<div class="tmm-team-cell tmm-line">' + esc(team.line || '—') + '</div>' +
        '<div class="tmm-team-cell">' + convRing(team.conviction) + '</div>' +
        hoverCardHtml(team) +
      '</div>'
    );
  }

  /** Classic Excel circle cell for MRT / One Loss / Two Loss. */
  function lossCircleHtml(value) {
    var s = String(value == null ? '' : value).trim();
    if (!s || s === '—' || s === '-') {
      return '<div class="tmm-loss-circle is-empty" aria-hidden="true"></div>';
    }
    return '<div class="tmm-loss-circle"><span>' + esc(s) + '</span></div>';
  }

  function playLogoHtml(team) {
    return teamLogoHtml({
      team: team.team,
      team_short: team.team_short || team.team,
      logo_url: team.play_logo_url || team.logo_url,
    });
  }

  function mainTeamRowUniversal(team) {
    var fold = Array.isArray(team.fold_stats) ? team.fold_stats : [];
    var foldHtml = '';
    if (fold.length) {
      foldHtml =
        '<details class="tmm-fold-stats">' +
          '<summary>More stats · ' + fold.length + '</summary>' +
          '<ul>' + fold.map(function (f) {
            return '<li><strong>' + esc(f.streak || '—') + '</strong> · ' + esc(f.role || '—') + '</li>';
          }).join('') + '</ul>' +
        '</details>';
    }
    return (
      '<div class="tmm-team-row tmm-grid-universal ' + esc(team.row_class || 'row-off') + '"' +
        ' data-team="' + esc(team.team) + '"' +
        (team.placement ? ' data-placement="' + esc(team.placement) + '"' : '') +
        ' tabindex="0" role="button">' +
        teamLogoHtml(team) +
        '<div class="tmm-team-cell tmm-loss-cell">' + lossCircleHtml(team.mrt) + '</div>' +
        '<div class="tmm-team-cell tmm-loss-cell">' + lossCircleHtml(team.one_loss) + '</div>' +
        '<div class="tmm-team-cell tmm-loss-cell">' + lossCircleHtml(team.two_loss) + '</div>' +
        '<div class="tmm-team-cell tmm-stat">' + esc(team.type || '—') + '</div>' +
        '<div class="tmm-misc">' + esc(team.the_good || '—') + foldHtml + '</div>' +
        '<div class="tmm-team-cell tmm-line">' + esc(team.line || '—') + '</div>' +
        '<div class="tmm-team-cell tmm-stat">' + esc(team.avg_line || '—') + '</div>' +
        '<div class="tmm-team-cell tmm-stat">' + esc(team.avg_ld || '—') + '</div>' +
        '<div class="tmm-team-cell tmm-stat">' + esc(team.ytd || '—') + '</div>' +
        playLogoHtml(team) +
        hoverCardHtml(team) +
      '</div>'
    );
  }

  function smovesChipOk(v) {
    var s = String(v == null ? '' : v).trim();
    if (!s || s === '—' || s === '-' || s.toLowerCase() === 'n/a') return false;
    if (s.toUpperCase() === 'Z') return false;
    return true;
  }

  function smovesPctClass(pct) {
    var n = parsePct(pct);
    if (n == null) return '';
    if (n >= 55) return 'is-hot';
    if (n < 48) return 'is-cold';
    return 'is-mid';
  }

  function smovesPctLabel(pct) {
    var s = String(pct == null ? '' : pct).trim();
    if (!s || s === '—') return '—';
    return s.indexOf('%') >= 0 ? s : (s + '%');
  }

  /** Quiet placeholder for empty / Z / n/a cells. */
  function smovesCellHtml(v) {
    if (!smovesChipOk(v)) {
      return '<span class="tmm-qual-mute" aria-hidden="true">—</span>';
    }
    return esc(String(v).trim());
  }

  function smovesTeamCell(row) {
    var name = row.team_short || row.team || '—';
    var logo = row.logo_url
      ? '<img class="tmm-qual-logo" src="' + esc(row.logo_url) + '" alt="">'
      : '<span class="tmm-qual-logo is-fallback" aria-hidden="true">' + esc(teamInitials(row.team)) + '</span>';
    return (
      '<div class="tmm-qual-team">' +
        logo +
        '<span class="tmm-qual-team-name" title="' + esc(row.team || name) + '">' + esc(name) + '</span>' +
      '</div>'
    );
  }

  function smovesHelmetCell(logoUrl, name, titlePrefix) {
    var title = (titlePrefix ? titlePrefix + ' ' : '') + (name || '');
    if (logoUrl) {
      return '<img class="tmm-qual-logo tmm-qual-logo--play" src="' + esc(logoUrl) + '" alt="" title="' + esc(title) + '">';
    }
    if (name) {
      return '<span class="tmm-qual-logo is-fallback tmm-qual-logo--play" title="' + esc(title) + '" aria-hidden="true">' + esc(teamInitials(name)) + '</span>';
    }
    return '<span class="tmm-qual-mute" aria-hidden="true">—</span>';
  }

  function smovesPlayCell(row) {
    return smovesHelmetCell(row.play_logo_url || row.logo_url, row.team, 'Play-on');
  }

  function smovesFoeCell(row) {
    var prefix = (row.play_role === 'px') ? 'Px' : 'Foe';
    return smovesHelmetCell(row.foe_logo_url, row.foe, prefix);
  }

  function smovesSignalLabel(section) {
    if (section === 'bad') return 'The Bad';
    if (section === 'ugly') return 'Ugly';
    if (section === 'misc') return 'Misc';
    if (section === 'conflict') return 'Conflict';
    return 'The Good';
  }

  function smovesEmptyCopy(section) {
    if (section === 'good') return 'No Good plays today';
    if (section === 'bad') return 'No Bad plays today';
    if (section === 'ugly') return 'No Ugly plays today';
    if (section === 'conflict') return 'No Conflict plays — clean slate';
    return 'No Misc plays today — clean slate';
  }

  function smovesSectionNote(section) {
    if (section === 'misc') {
      return '<p class="tmm-qual-note">Lean signals — you decide.</p>';
    }
    return '';
  }

  function smovesSectionHead(title, section, hasRows) {
    return (
      '<div class="tmm-wd-head tmm-wd-head--' + section + '">' +
        '<div class="tmm-wd-title">' + esc(title) + '</div>' +
        '<div class="tmm-qs-seg" role="group" aria-label="' + esc(title) + ' view">' +
          '<button type="button" class="tmm-qs-btn is-active" data-tmm-qs-core="' + section + '"' +
            (hasRows ? '' : ' disabled') + '>Core</button>' +
          '<button type="button" class="tmm-qs-btn" data-tmm-qs-mrt="' + section + '" disabled ' +
            'title="MRT Streaks — coming soon">MRT</button>' +
        '</div>' +
      '</div>'
    );
  }

  function smovesTableHeader(section, sortDir) {
    var mark = sortDir === 'asc' ? ' ▴' : ' ▾';
    return (
      '<div class="tmm-div-header tmm-grid-qual" role="row">' +
        '<span class="tmm-col-label tmm-qual-team-lab">Team</span>' +
        '<span class="tmm-col-label tmm-qual-mid">Line</span>' +
        '<span class="tmm-col-label tmm-qual-mid">Foe</span>' +
        '<span class="tmm-col-label tmm-qual-mid">Role</span>' +
        '<span class="tmm-col-label tmm-qual-mid">Streak</span>' +
        '<button type="button" class="tmm-col-label tmm-qual-mid tmm-qual-sortable" data-tmm-smoves-sort="' + section + '">' +
          esc(smovesSignalLabel(section)) + mark +
        '</button>' +
        '<span class="tmm-col-label tmm-qual-mid">MRT</span>' +
        '<span class="tmm-col-label tmm-qual-mid">Gap</span>' +
        '<span class="tmm-col-label tmm-qual-mid">Play</span>' +
        '<span class="tmm-col-label tmm-qual-mid">LD</span>' +
      '</div>'
    );
  }

  function smovesMetricHtml(row) {
    var pct = smovesPctLabel(row.pct);
    var pctCls = smovesPctClass(row.pct);
    var letter = String(row.grade || '').trim().charAt(0).toUpperCase();
    if (!smovesChipOk(row.pct) && !letter) {
      return '<span class="tmm-qual-mute" aria-hidden="true">—</span>';
    }
    return (
      '<div class="tmm-qual-metric ' + pctCls + '">' +
        '<span class="tmm-qual-metric-pct">' + esc(pct) + '</span>' +
        (letter ? '<span class="tmm-qual-metric-grade">' + esc(letter) + '</span>' : '') +
      '</div>'
    );
  }

  function smovesRowHtml(row, section) {
    var roleRaw = row.role;
    return (
      '<div class="tmm-team-row tmm-grid-qual is-' + section + '" role="row">' +
        '<div class="tmm-qual-cell">' + smovesTeamCell(row) + '</div>' +
        '<div class="tmm-qual-cell tmm-qual-mid tmm-qual-num">' + smovesCellHtml(row.current_line || row.line) + '</div>' +
        '<div class="tmm-qual-cell tmm-qual-mid tmm-qual-foe">' + smovesFoeCell(row) + '</div>' +
        '<div class="tmm-qual-cell tmm-qual-mid tmm-qual-role" title="' + esc(smovesChipOk(roleRaw) ? String(roleRaw).trim() : '') + '">' +
          smovesCellHtml(roleRaw) +
        '</div>' +
        '<div class="tmm-qual-cell tmm-qual-mid tmm-qual-num">' + smovesCellHtml(row.streak) + '</div>' +
        '<div class="tmm-qual-cell tmm-qual-signal">' + smovesMetricHtml(row) + '</div>' +
        '<div class="tmm-qual-cell tmm-qual-mid tmm-qual-num">' + smovesCellHtml(row.mrt) + '</div>' +
        '<div class="tmm-qual-cell tmm-qual-mid tmm-qual-num">' + smovesCellHtml(row.gap_vs_line) + '</div>' +
        '<div class="tmm-qual-cell tmm-qual-play">' + smovesPlayCell(row) + '</div>' +
        '<div class="tmm-qual-cell tmm-qual-mid tmm-qual-num">' + smovesCellHtml(row.avg_ld) + '</div>' +
      '</div>'
    );
  }

  function sortSmovesRows(rows, dir) {
    var list = (rows || []).slice();
    var mul = dir === 'asc' ? 1 : -1;
    list.sort(function (a, b) {
      var av = parsePct(a.pct);
      var bv = parsePct(b.pct);
      if (av == null && bv == null) return 0;
      if (av == null) return 1;
      if (bv == null) return -1;
      return (av - bv) * mul;
    });
    return list;
  }

  function smovesSectionHtml(section, title, rows, locked, sortDir) {
    var list = Array.isArray(rows) ? rows : [];
    var show = locked ? [] : sortSmovesRows(list, sortDir || 'desc');
    var hasRows = show.length > 0;
    var body = '';
    if (locked) {
      body = '<div class="tmm-qual-empty">Login to unlock ' + esc(title) + '</div>';
    } else if (!hasRows) {
      body = '<div class="tmm-qual-empty">' + esc(smovesEmptyCopy(section)) + '</div>';
    } else {
      body = show.map(function (row) { return smovesRowHtml(row, section); }).join('');
    }
    return (
      '<section class="tmm-qual-section tmm-qual-section--' + section + '" data-tmm-smoves-section="' + section + '" id="tmm-smoves-' + section + '">' +
        smovesSectionHead(title, section, !locked && list.length > 0) +
        smovesSectionNote(section) +
        '<div class="tmm-qual-surface">' +
          '<div class="tmm-qual-scroll">' +
            smovesTableHeader(section, sortDir || 'desc') +
            body +
          '</div>' +
        '</div>' +
      '</section>'
    );
  }

  function parsePct(v) {
    var n = Number(String(v == null ? '' : v).replace(/[^0-9.\-]/g, ''));
    return isNaN(n) ? null : n;
  }

  function parseNumLoose(v) {
    var n = Number(String(v == null ? '' : v).replace(/[^0-9+\-.]/g, ''));
    return isNaN(n) ? null : n;
  }

  function fileRowHtml(row) {
    var pct = parsePct(row.pct);
    var pctCls = pct == null ? '' : (pct >= 55 ? 'is-hot' : (pct < 48 ? 'is-cold' : 'is-mid'));
    var streakTone = wlTone(row.streak);
    var gap = parseNumLoose(row.gap_vs_line);
    var gapCls = gap == null ? '' : (gap > 0 ? 'is-pos' : (gap < 0 ? 'is-neg' : ''));
    var bar = pct == null ? 0 : Math.max(0, Math.min(100, pct));
    var rot = row.rot == null || row.rot === '' ? '—' : row.rot;
    return (
      '<tr class="tmm-file-row" data-team="' + esc(row.team) + '" data-tc="' + esc(row.tc) + '" tabindex="0">' +
        '<td class="tmm-file-col-rot"><span class="tmm-file-rot">' + esc(rot) + '</span></td>' +
        '<td class="tmm-file-col-team"><button type="button" class="tmm-file-team" data-file-team="' + esc(row.team) + '">' + esc(row.team) + '</button></td>' +
        '<td class="tmm-file-col-tc"><button type="button" class="tmm-file-tc" data-file-tc="' + esc(row.tc) + '">' + esc(row.tc) + '</button></td>' +
        '<td class="tmm-file-col-role" title="' + esc(row.role) + '">' + esc(row.role) + '</td>' +
        '<td class="tmm-r"><span class="tmm-file-streak ' + streakTone + '">' + esc(row.streak) + '</span></td>' +
        '<td class="tmm-r">' + esc(row.current_line) + '</td>' +
        '<td class="tmm-r">' + esc(row.avg_line) + '</td>' +
        '<td class="tmm-r">' + esc(row.avg_ld) + '</td>' +
        '<td class="tmm-r"><span class="tmm-file-gap ' + gapCls + '">' + esc(row.gap_vs_line) + '</span></td>' +
        '<td class="tmm-r tmm-file-pct-cell">' +
          '<span class="tmm-file-pct ' + pctCls + '">' + esc(row.pct) + '</span>' +
          '<span class="tmm-file-pct-bar" aria-hidden="true"><i style="width:' + bar + '%"></i></span>' +
        '</td>' +
      '</tr>'
    );
  }

  function parseWl(s) {
    var m = String(s || '').match(/(\d+)\s*-\s*(\d+)/);
    if (!m) return null;
    var w = Number(m[1]);
    var l = Number(m[2]);
    var t = w + l;
    return { w: w, l: l, pct: t > 0 ? w / t : 0.5 };
  }

  function wlTone(streak) {
    var wl = parseWl(streak);
    if (!wl) return '';
    if (wl.pct >= 0.7) return 'is-hot';
    if (wl.pct <= 0.35) return 'is-cold';
    return 'is-mid';
  }

  function leanMeta(awayConv, homeConv, awayName, homeName) {
    var a = awayConv == null || awayConv === '' ? null : Number(awayConv);
    var h = homeConv == null || homeConv === '' ? null : Number(homeConv);
    if (a == null || isNaN(a)) a = 0;
    if (h == null || isNaN(h)) h = 0;
    var diff = a - h;
    var lean = Math.abs(diff) < 0.5 ? 'even' : (diff > 0 ? 'away' : 'home');
    var edge = Math.abs(diff);
    var name = lean === 'away' ? awayName : (lean === 'home' ? homeName : 'Even');
    var label = lean === 'even'
      ? 'Equality'
      : ('Edge · ' + name + ' · ' + ((lean === 'away' ? a : h) > 0 ? '+' : '') + (lean === 'away' ? a : h));
    // tug: 50% = even; tilt toward stronger side
    var tug = 50 + Math.max(-40, Math.min(40, diff * 8));
    return { lean: lean, label: label, tug: tug, edge: edge };
  }

  function rhythmLabel(rhythm, streak) {
    var r = rhythm || '';
    if (!r) {
      var tone = wlTone(streak);
      if (tone === 'is-hot') r = 'in_rhythm';
      else if (tone === 'is-cold') r = 'cold';
      else r = 'mid';
    }
    if (r === 'in_rhythm') return { cls: 'is-hot', text: 'In rhythm' };
    if (r === 'cold') return { cls: 'is-cold', text: 'Cold' };
    return { cls: 'is-mid', text: 'Mid' };
  }

  function matchupCardHtml(card, idx) {
    var away = card.away || {};
    var home = card.home || {};
    var awayName = away.team_short || away.team || 'AWAY';
    var homeName = home.team_short || home.team || 'HOME';
    var lean = leanMeta(away.conviction, home.conviction, awayName, homeName);

    var statRows = (card.stat_rows || []).slice().sort(function (a, b) {
      var am = Number(a.edge_mag);
      var bm = Number(b.edge_mag);
      if (isNaN(am)) am = 0;
      if (isNaN(bm)) bm = 0;
      return bm - am;
    });
    var topN = 3;
    var topRows = statRows.slice(0, topN);
    var moreRows = statRows.slice(topN);
    var hasMore = moreRows.length > 0;

    function statRowHtml(r) {
      var aw = parseWl(r.away);
      var hw = parseWl(r.home);
      var edge = r.edge_side || '';
      if (!edge && aw && hw) {
        if (aw.pct > hw.pct + 0.02) edge = 'away';
        else if (hw.pct > aw.pct + 0.02) edge = 'home';
      }
      var bar = 50;
      if (aw && hw) {
        var sum = aw.pct + hw.pct;
        bar = sum > 0 ? Math.round((aw.pct / sum) * 100) : 50;
      }
      return (
        '<div class="tmm-mc-row' + (edge ? ' is-edge-' + edge : '') + '" data-mc-stat>' +
          '<span class="tmm-mc-val' + (edge === 'away' ? ' is-win' : '') + '">' + esc(r.away) + '</span>' +
          '<div class="tmm-mc-mid">' +
            '<span class="tmm-mc-lab">' + esc(r.label) + '</span>' +
            '<div class="tmm-mc-meter" aria-hidden="true"><i style="width:' + bar + '%"></i></div>' +
          '</div>' +
          '<span class="tmm-mc-val' + (edge === 'home' ? ' is-win' : '') + '">' + esc(r.home) + '</span>' +
        '</div>'
      );
    }

    var rowsTop = topRows.map(statRowHtml).join('');
    var rowsMore = moreRows.map(statRowHtml).join('');

    function actives(list, side) {
      return (list || []).map(function (a, i) {
        var rh = rhythmLabel(a.rhythm, a.streak);
        return (
          '<button type="button" class="tmm-mc-active-row ' + rh.cls + '" data-mc-active="' + side + '-' + i + '">' +
            '<span class="tmm-mc-active-wl">' + esc(a.streak) + '</span>' +
            '<span class="tmm-mc-active-body">' +
              '<span class="tmm-mc-active-lab">' + esc(a.label) + '</span>' +
              '<span class="tmm-mc-rhythm">' + esc(rh.text) + '</span>' +
              '<span class="avg">Avg ' + esc(a.avg_line) + ' · LD ' + esc(a.avg_ld) + '</span>' +
            '</span>' +
          '</button>'
        );
      }).join('') || '<div class="tmm-empty tmm-mc-empty-rhythm">No rhythm actives</div>';
    }

    var awayLogo = away.logo_url
      ? '<img src="' + esc(away.logo_url) + '" alt="' + esc(away.team) + '">'
      : '<div class="tmm-team-logo">' + esc(teamInitials(away.team)) + '</div>';
    var homeLogo = home.logo_url
      ? '<img src="' + esc(home.logo_url) + '" alt="' + esc(home.team) + '">'
      : '<div class="tmm-team-logo">' + esc(teamInitials(home.team)) + '</div>';

    var leanCls = lean.lean === 'away' ? 'is-lean-away' : (lean.lean === 'home' ? 'is-lean-home' : 'is-lean-even');
    var hasCollision = !!card.has_collision || (Array.isArray(card.collision_labels) && card.collision_labels.length > 0);
    var collisionText = card.collision_label || (hasCollision
      ? ('Collision · ' + (card.collision_labels || []).slice(0, 3).join(' · '))
      : 'No collision — separate rhythms');

    return (
      '<article class="tmm-mc ' + leanCls + (hasCollision ? ' has-collision' : '') + '" data-mc-idx="' + idx + '" data-mc-focus="both">' +
        (card.badge
          ? '<div class="tmm-mc-badge" data-badge="' + esc(card.badge) + '">' + esc(card.badge) + '</div>'
          : '') +
        '<div class="tmm-mc-collision' + (hasCollision ? ' is-on' : '') + '" role="status">' +
          '<span class="tmm-mc-collision-kicker">' + (hasCollision ? 'Collision' : 'Rhythms') + '</span>' +
          '<span class="tmm-mc-collision-text">' + esc(collisionText) + '</span>' +
        '</div>' +
        '<div class="tmm-mc-head">' +
          '<button type="button" class="tmm-mc-side" data-mc-pick="away" aria-pressed="false">' +
            awayLogo +
            '<div class="tmm-mc-name">' + esc(awayName) + '</div>' +
            '<div class="tmm-mc-line">' + esc(away.line || '—') + '</div>' +
          '</button>' +
          '<div class="tmm-mc-vs">' +
            '<div class="tmm-mc-lean">' + esc(lean.label) + '</div>' +
            '<div class="tmm-mc-vs-line">' + esc(card.headline || 'vs') + '</div>' +
          '</div>' +
          '<button type="button" class="tmm-mc-side is-home" data-mc-pick="home" aria-pressed="false">' +
            homeLogo +
            '<div class="tmm-mc-name">' + esc(homeName) + '</div>' +
            '<div class="tmm-mc-line">' + esc(home.line || '—') + '</div>' +
          '</button>' +
        '</div>' +
        '<div class="tmm-mc-conv">' +
          '<div class="tmm-mc-conv-side">' +
            convRing(away.conviction) +
            '<span class="tmm-mc-conv-name">' + esc(awayName) + '</span>' +
          '</div>' +
          '<div class="tmm-mc-tug-wrap">' +
            '<div class="tmm-mc-lab">Edge / Equality</div>' +
            '<div class="tmm-mc-tug" aria-hidden="true"><i style="left:' + lean.tug + '%"></i></div>' +
            '<div class="tmm-mc-tug-ends"><span>' + esc(awayName) + '</span><span>' + esc(homeName) + '</span></div>' +
          '</div>' +
          '<div class="tmm-mc-conv-side">' +
            convRing(home.conviction) +
            '<span class="tmm-mc-conv-name">' + esc(homeName) + '</span>' +
          '</div>' +
        '</div>' +
        '<div class="tmm-mc-stats">' +
          rowsTop +
          (hasMore
            ? '<div class="tmm-mc-stats-more" hidden data-mc-stats-more>' + rowsMore + '</div>' +
              '<button type="button" class="tmm-mc-more-stats" data-mc-more-stats aria-expanded="false">More stats · ' + moreRows.length + '</button>'
            : '') +
        '</div>' +
        '<div class="tmm-mc-streaks">' +
          '<div class="tmm-mc-streaks-bar">' +
            '<div class="tmm-mc-tabs" role="tablist">' +
              '<button type="button" data-mc-side="away" role="tab" aria-selected="false">' + esc(awayName) + '</button>' +
              '<button type="button" class="is-active" data-mc-side="both" role="tab" aria-selected="true">Both</button>' +
              '<button type="button" data-mc-side="home" role="tab" aria-selected="false">' + esc(homeName) + '</button>' +
            '</div>' +
            '<button type="button" class="tmm-mc-expand" data-mc-expand aria-expanded="false">Show Avgs</button>' +
          '</div>' +
          '<div class="tmm-mc-actives" data-mc-actives data-focus="both">' +
            '<div class="tmm-mc-panel" data-mc-panel="away"><div class="tmm-mc-panel-title">' + esc(awayName) + ' · Rhythm</div>' + actives(card.mrt_away, 'away') + '</div>' +
            '<div class="tmm-mc-panel" data-mc-panel="home"><div class="tmm-mc-panel-title">' + esc(homeName) + ' · Rhythm</div>' + actives(card.mrt_home, 'home') + '</div>' +
          '</div>' +
          '<button type="button" class="tmm-mc-peek" data-mc-expand>Tap to expand rhythm actives</button>' +
        '</div>' +
      '</article>'
    );
  }

  function renderChips(el, chips, onRemove) {
    if (!el) return;
    el.innerHTML = chips.map(function (c, i) {
      return (
        '<span class="tmm-chip">' + esc(c) +
          '<button type="button" data-chip-i="' + i + '" aria-label="Remove">×</button>' +
        '</span>'
      );
    }).join('');
    el.querySelectorAll('[data-chip-i]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        onRemove(Number(btn.getAttribute('data-chip-i')));
      });
    });
  }

  function applyPrefs(root) {
    var theme = localStorage.getItem(PREF_THEME) || 'light';
    var density = localStorage.getItem(PREF_DENSITY) || 'comfortable';
    root.classList.toggle('is-dark', theme === 'dark');
    root.classList.toggle('is-compact', density === 'compact');
    var themeBtn = root.querySelector('[data-tmm-theme]');
    var densBtn = root.querySelector('[data-tmm-density]');
    if (themeBtn) {
      themeBtn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
      setText(themeBtn.querySelector('[data-tmm-theme-label]'), theme === 'dark' ? 'Light' : 'Dark');
    }
    if (densBtn) {
      densBtn.setAttribute('aria-pressed', density === 'compact' ? 'true' : 'false');
      setText(densBtn.querySelector('[data-tmm-density-label]'), density === 'compact' ? 'Comfort' : 'Compact');
    }
  }

  function init() {
    var root = document.getElementById('tmm-root');
    if (!root || typeof axios === 'undefined') return;
    var cfg = window.TwominutesMatrixConfig || {};
    cfg.loginUrl = loginHref(cfg.loginUrl || root.getAttribute('data-login-url') || '/login');
    root.setAttribute('data-login-url', cfg.loginUrl);
    root.querySelectorAll('a[href*="login"]').forEach(function (a) {
      a.setAttribute('href', loginHref(a.getAttribute('href') || cfg.loginUrl));
    });
    if (cfg.csrf) {
      axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrf;
    }

    var state = {
      sport: cfg.sport || root.getAttribute('data-sport') || 'cfb',
      gameDate: (root.querySelector('[data-tmm-game-date]') || {}).value || '',
      loading: false,
      req: 0,
      mainBoard: (cfg.initialBoard && cfg.initialBoard.main_board) || { groups: [], columns: {}, layout: 'universal' },
      matchups: (cfg.initialBoard && cfg.initialBoard.matchups) || { cards: [] },
      access: (cfg.initialBoard && cfg.initialBoard.access) || {
        is_member: root.getAttribute('data-member') === '1',
        login_url: cfg.loginUrl,
        can_overall_search: false,
      },
      dateLabel: (cfg.initialBoard && cfg.initialBoard.game_date_label) || '',
      pill: 'all',
      chips: [],
      query: '',
      funnels: {},
      fileChips: [],
      fileScope: 'day',
      boardType: (cfg.initialBoard && (cfg.initialBoard.board_type || cfg.initialBoard.side)) || 'ats',
      fileRows: [],
      fileTotal: 0,
      fileSortKey: null,
      fileSortDir: 'asc',
      fileQuick: 'all',
      sports: (cfg.initialBoard && cfg.initialBoard.sports) || [],
      dates: (cfg.initialBoard && cfg.initialBoard.dates) || [],
      headerStatus: '',
      smovesSort: { good: 'desc', bad: 'desc', ugly: 'desc', misc: 'desc', conflict: 'desc' },
      smovesData: null,
    };

    applyPrefs(root);

    function setLoading(on) {
      root.classList.toggle('tmm-loading', !!on);
      root.querySelectorAll('[data-tmm-file-apply], [data-tmm-sport], [data-tmm-game-date]').forEach(function (el) {
        el.disabled = !!on;
      });
    }

    function switchTab(key) {
      root.querySelectorAll('[data-tmm-tab]').forEach(function (btn) {
        var on = btn.getAttribute('data-tmm-tab') === key;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      root.querySelectorAll('[data-tmm-panel]').forEach(function (panel) {
        panel.classList.toggle('is-active', panel.getAttribute('data-tmm-panel') === key);
      });
    }

    function collectDistinct(key) {
      if (key === 'type') {
        // Marc Type set — always offer ATS / OU / SU (board is type-scoped so distincts alone only show the active type)
        return ['ATS', 'OU', 'SU'];
      }
      var set = {};
      (state.mainBoard.groups || []).forEach(function (g) {
        (g.teams || []).forEach(function (t) {
          var v = String(t[key] == null ? '' : t[key]);
          if (v && v !== '—') set[v] = true;
        });
      });
      return Object.keys(set).sort();
    }

    function openFunnel(btn) {
      var key = btn.getAttribute('data-funnel-key');
      document.querySelectorAll('.tmm-funnel-menu').forEach(function (m) { m.remove(); });
      var menu = document.createElement('div');
      menu.className = 'tmm-funnel-menu';
      var vals = collectDistinct(key);
      var activeTypeLabel = state.boardType === 'ou' ? 'OU' : (state.boardType === 'su' ? 'SU' : 'ATS');
      var actions =
        '<div class="tmm-funnel-actions">' +
          '<button type="button" data-funnel-sort="asc">A–Z</button>' +
          '<button type="button" data-funnel-sort="desc">Z–A</button>' +
          '<button type="button" data-funnel-clear>Clear</button>' +
        '</div>';
      menu.innerHTML = actions + vals.map(function (v) {
        var on = (key === 'type' && v === activeTypeLabel) || (key !== 'type' && state.funnels[key] === v);
        return '<button type="button" data-funnel-val="' + esc(v) + '"' + (on ? ' class="is-active"' : '') + '>' + esc(v) + '</button>';
      }).join('') || '<div class="tmm-empty" style="padding:8px">No values</div>';
      btn.parentElement.appendChild(menu);

      menu.querySelector('[data-funnel-clear]').addEventListener('click', function () {
        delete state.funnels[key];
        menu.remove();
        if (key === 'type') {
          load(state.sport, state.gameDate, 'ats');
          return;
        }
        paintMainBoard();
      });
      menu.querySelector('[data-funnel-sort="asc"]').addEventListener('click', function () {
        state.sortKey = key;
        state.sortDir = 'asc';
        menu.remove();
        paintMainBoard();
      });
      menu.querySelector('[data-funnel-sort="desc"]').addEventListener('click', function () {
        state.sortKey = key;
        state.sortDir = 'desc';
        menu.remove();
        paintMainBoard();
      });
      menu.querySelectorAll('[data-funnel-val]').forEach(function (b) {
        b.addEventListener('click', function () {
          var val = b.getAttribute('data-funnel-val') || '';
          menu.remove();
          if (key === 'type') {
            var next = val === 'OU' ? 'ou' : (val === 'SU' ? 'su' : 'ats');
            if (next === state.boardType) {
              paintMainBoard();
              return;
            }
            load(state.sport, state.gameDate, next);
            return;
          }
          state.funnels[key] = val;
          paintMainBoard();
        });
      });
    }

    var hoverFloat = null;

    function ensureHoverFloat() {
      if (hoverFloat && hoverFloat.parentNode) return hoverFloat;
      hoverFloat = document.createElement('div');
      hoverFloat.className = 'tmm-hover-float';
      hoverFloat.setAttribute('aria-hidden', 'true');
      document.body.appendChild(hoverFloat);
      return hoverFloat;
    }

    function placeHoverCard(row) {
      if (!row) return;
      var src = row.querySelector('.tmm-hover-card');
      if (!src) return;
      var host = ensureHoverFloat();
      host.innerHTML = src.innerHTML;
      host.className = 'tmm-hover-float is-on' + (root.classList.contains('is-dark') ? ' is-dark' : '');

      var rowRect = row.getBoundingClientRect();
      var width = Math.min(280, Math.max(220, window.innerWidth - 24));
      host.style.width = width + 'px';
      host.style.visibility = 'hidden';
      var cardH = host.offsetHeight || 150;
      host.style.visibility = '';

      var gap = 8;
      var spaceAbove = rowRect.top;
      var spaceBelow = window.innerHeight - rowRect.bottom;
      var placeBelow = spaceAbove < cardH + gap + 12 && spaceBelow > spaceAbove;

      var left = Math.max(12, Math.min(rowRect.left + 48, window.innerWidth - width - 12));
      var top = placeBelow
        ? Math.min(rowRect.bottom + gap, window.innerHeight - cardH - 12)
        : Math.max(12, rowRect.top - cardH - gap);

      host.style.left = left + 'px';
      host.style.top = top + 'px';
      row.classList.toggle('is-tip-below', !!placeBelow);
    }

    function clearHoverCardPin(row) {
      if (row) row.classList.remove('is-tip-below');
      if (hoverFloat) {
        hoverFloat.classList.remove('is-on');
        hoverFloat.innerHTML = '';
        hoverFloat.style.left = '';
        hoverFloat.style.top = '';
        hoverFloat.style.width = '';
        hoverFloat.style.display = '';
        hoverFloat.style.visibility = '';
      }
    }

    function bindBoardInteractions(board) {
      if (!board) return;
      board.querySelectorAll('.tmm-div-banner').forEach(function (banner) {
        banner.setAttribute('role', 'button');
        banner.setAttribute('tabindex', '0');
        function toggle() {
          var block = banner.parentElement;
          if (!block) return;
          block.classList.toggle('is-collapsed');
        }
        banner.addEventListener('click', function () {
          toggle();
        });
        banner.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
        });
      });

      board.querySelectorAll('.tmm-div-header').forEach(function (hdr) {
        // Excel header stays non-collapsing so funnels stay clean; collapse lives on banner.
        hdr.removeAttribute('role');
        hdr.removeAttribute('tabindex');
      });

      board.querySelectorAll('[data-funnel-key]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          openFunnel(btn);
        });
      });

      board.querySelectorAll('.tmm-team-row').forEach(function (row) {
        row.addEventListener('mouseenter', function () { placeHoverCard(row); });
        row.addEventListener('mouseleave', function () {
          if (!row.classList.contains('is-tip-open')) clearHoverCardPin(row);
        });
        row.addEventListener('click', function () {
          if (window.matchMedia('(hover: hover)').matches) return;
          var open = row.classList.contains('is-tip-open');
          board.querySelectorAll('.tmm-team-row.is-tip-open').forEach(function (r) {
            r.classList.remove('is-tip-open');
            clearHoverCardPin(r);
          });
          if (!open) {
            row.classList.add('is-tip-open');
            placeHoverCard(row);
          }
        });
      });

      var scrollClear = function () {
        board.querySelectorAll('.tmm-team-row.is-tip-open').forEach(function (r) {
          r.classList.remove('is-tip-open');
        });
        clearHoverCardPin();
      };
      if (!board.getAttribute('data-tmm-hover-scroll')) {
        board.setAttribute('data-tmm-hover-scroll', '1');
        board.addEventListener('scroll', scrollClear, { passive: true });
      }
      if (!state._hoverScrollBound) {
        state._hoverScrollBound = true;
        window.addEventListener('scroll', scrollClear, { passive: true, capture: true });
        window.addEventListener('resize', scrollClear);
      }
    }

    function setEmptySlateUi(isEmpty) {
      var toolbar = root.querySelector('.tmm-sec--board .tmm-board-toolbar');
      var pills = root.querySelector('[data-tmm-main-pills]');
      if (toolbar) toolbar.classList.toggle('is-empty-slate', !!isEmpty);
      if (pills) pills.classList.toggle('is-empty-slate', !!isEmpty);
    }

    function activeSportMeta() {
      var list = state.sports || [];
      for (var i = 0; i < list.length; i++) {
        if (list[i].key === state.sport) return list[i];
      }
      return null;
    }

    function emptyStateHtml(kind) {
      var sport = String(state.sport || '').toUpperCase();
      var meta = activeSportMeta();
      var icon = (meta && meta.icon) || '📭';
      var rec = (meta && meta.rec) || '';
      var isOff = /off[\s-]?season|coming soon|no data/i.test(rec);
      var dateLabel = state.dateLabel || state.gameDate || '';
      var title;
      var body;
      if (kind === 'filters') {
        title = 'No teams match these filters';
        body = 'Clear the pill filters or search chips to bring the board back.';
      } else if (kind === 'matchup') {
        title = isOff ? (sport + ' is ' + rec) : ('No ' + sport + ' matchups for this slate');
        body = dateLabel
          ? ('Nothing paired for ' + dateLabel + '. Jump to a sport or date that has a 4D file.')
          : 'Pick a sport with live signals, or another game date.';
      } else {
        title = isOff ? (sport + ' · ' + rec) : ('No ' + sport + ' Main Board for this date');
        body = isOff
          ? ('This sport has no uploaded 4D slate right now. Switch to a live sport below, or check back when the season opens.')
          : (dateLabel
            ? ('No teams loaded for ' + dateLabel + '. Try another date or a sport with signals.')
            : 'No teams for this slate yet.');
      }

      var withData = (state.sports || []).filter(function (t) {
        return t.key && t.key !== state.sport && t.key !== 'all' && t.has_data;
      });
      var otherDates = (state.dates || []).filter(function (d) {
        return d && d !== state.gameDate;
      }).slice(0, 6);

      var actions = '';
      if (kind === 'filters') {
        actions += '<button type="button" class="tmm-pill is-active" data-tmm-empty-clear>Clear filters</button>';
      }
      withData.forEach(function (t) {
        actions +=
          '<button type="button" class="tmm-pill" data-tmm-empty-sport="' + esc(t.key) + '">' +
            esc((t.icon ? t.icon + ' ' : '') + (t.label || t.key.toUpperCase())) +
            (t.rec ? ' · ' + esc(t.rec) : '') +
          '</button>';
      });
      otherDates.forEach(function (d) {
        actions +=
          '<button type="button" class="tmm-pill" data-tmm-empty-date="' + esc(d) + '">' + esc(d) + '</button>';
      });
      if (kind !== 'filters') {
        actions +=
          '<button type="button" class="tmm-pill" data-tmm-empty-tab="matchup">Open Matchup</button>' +
          '<button type="button" class="tmm-pill" data-tmm-empty-tab="smoves">Smart Moves</button>';
      }

      var complex = cfg.complexUrl || '/2mins-complex';
      var hint =
        '<p class="tmm-empty-hint">' +
          'Admin ingest lives at <a href="/twominutes-4d">/twominutes-4d</a>' +
          ' · <a href="' + esc(complex) + '">Legacy Complex</a>' +
        '</p>';

      return (
        '<div class="tmm-empty-panel" role="status">' +
          '<div class="tmm-empty-icon" aria-hidden="true">' + esc(icon) + '</div>' +
          '<h3>' + esc(title) + '</h3>' +
          '<p>' + esc(body) + '</p>' +
          (actions ? '<div class="tmm-empty-actions">' + actions + '</div>' : '') +
          hint +
        '</div>'
      );
    }

    function bindEmptyActions(wrap) {
      if (!wrap) return;
      wrap.querySelectorAll('[data-tmm-empty-sport]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var s = btn.getAttribute('data-tmm-empty-sport');
          if (s) load(s, '');
        });
      });
      wrap.querySelectorAll('[data-tmm-empty-date]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var d = btn.getAttribute('data-tmm-empty-date');
          if (d) load(state.sport, d);
        });
      });
      wrap.querySelectorAll('[data-tmm-empty-tab]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          switchTab(btn.getAttribute('data-tmm-empty-tab') || 'mainboard');
        });
      });
      wrap.querySelectorAll('[data-tmm-empty-clear]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          state.pill = 'all';
          state.chips = [];
          state.query = '';
          state.funnels = {};
          state.sortKey = null;
          var mainQ = root.querySelector('[data-tmm-main-q]');
          if (mainQ) mainQ.value = '';
          root.querySelectorAll('[data-tmm-pill]').forEach(function (b) {
            b.classList.toggle('is-active', (b.getAttribute('data-tmm-pill') || '') === 'all');
          });
          paintMainBoard();
        });
      });
    }

    function paintMainBoard() {
      var board = root.querySelector('[data-tmm-main-board]');
      var meta = root.querySelector('[data-tmm-main-meta]');
      var mb = state.mainBoard || {};
      var layout = mb.layout || (mb.columns && mb.columns.layout) || 'universal';
      var isMlb = layout === 'mlb';
      var grid = isMlb ? 'tmm-grid-main' : 'tmm-grid-universal';
      var groups = Array.isArray(mb.groups) ? mb.groups : [];
      var funnelKeys = (mb.columns && mb.columns.funnel_keys) || [];
      var visible = 0;
      var shell = root.querySelector('[data-tmm-board-shell]');
      var glass = root.querySelector('[data-tmm-glass-lock]');

      if (!board) return;

      if (!groups.length) {
        board.innerHTML = emptyStateHtml('slate');
        setEmptySlateUi(true);
        if (meta) {
          var sportMeta = activeSportMeta();
          meta.textContent =
            '0 teams · ' + String(state.sport || '').toUpperCase() +
            (state.dateLabel ? ' · ' + state.dateLabel : '') +
            (sportMeta && sportMeta.rec ? ' · ' + sportMeta.rec : '');
        }
        if (shell) shell.classList.remove('is-locked');
        if (glass) glass.hidden = true;
        bindEmptyActions(board);
        return;
      }

      setEmptySlateUi(false);

      board.innerHTML = groups.map(function (group) {
        var teams = (group.teams || []).filter(function (t) {
          return matchesPill(t, state.pill) && matchesQuery(t, state.query, state.chips) && matchesFunnels(t, state.funnels);
        });
        if (state.sortKey) {
          var sk = state.sortKey;
          var dir = state.sortDir === 'desc' ? -1 : 1;
          teams = teams.slice().sort(function (a, b) {
            return String(a[sk] || '').localeCompare(String(b[sk] || '')) * dir;
          });
        }
        visible += teams.length;
        if (!teams.length) return '';

        var headerCols;
        var bannerHtml =
          '<div class="tmm-div-banner" role="button" tabindex="0">' +
            '<span class="tmm-div-chevron" aria-hidden="true">&#9660;</span>' +
            '<span class="tmm-div-name">' + esc(group.name) + ' · ' + teams.length + '</span>' +
          '</div>';
        if (isMlb) {
          headerCols =
            '<span class="tmm-col-label">Team</span>' +
            funnelBtn('line', 'Line', !!state.funnels.line) +
            funnelBtn('day_week', 'Day Week', !!state.funnels.day_week) +
            funnelBtn('site_day', 'Site Day', !!state.funnels.site_day) +
            funnelBtn('misc', 'Misc', !!state.funnels.misc) +
            funnelBtn('mid_right', 'Series MRT', !!state.funnels.mid_right) +
            funnelBtn('far_right', 'Series Site', !!state.funnels.far_right) +
            '<span class="tmm-col-label">Line</span>' +
            '<span class="tmm-col-label">+/-</span>';
        } else {
          headerCols =
            '<span class="tmm-col-label">Team</span>' +
            funnelBtn('mrt', 'MRT', !!state.funnels.mrt) +
            funnelBtn('one_loss', 'One Loss', !!state.funnels.one_loss, ['One', 'Loss']) +
            funnelBtn('two_loss', 'Two Loss', !!state.funnels.two_loss, ['Two', 'Loss']) +
            funnelBtn('type', 'Type', !!state.funnels.type) +
            funnelBtn('the_good', 'The Good', !!state.funnels.the_good) +
            funnelBtn('line', 'Line', !!state.funnels.line) +
            funnelBtn('avg_line', 'Avg Line', !!state.funnels.avg_line, ['Avg', 'Line']) +
            funnelBtn('avg_ld', 'Avg LDiff', !!state.funnels.avg_ld, ['Avg', 'LDiff']) +
            funnelBtn('ytd', 'YTD', !!state.funnels.ytd) +
            '<span class="tmm-col-label">Play</span>';
        }

        return (
          '<div class="tmm-div-block" data-division="' + esc(group.name) + '">' +
            bannerHtml +
            '<div class="tmm-div-header ' + grid + '">' + headerCols + '</div>' +
            teams.map(isMlb ? mainTeamRowMlb : mainTeamRowUniversal).join('') +
          '</div>'
        );
      }).join('');

      if (!visible) {
        board.innerHTML = emptyStateHtml('filters');
        bindEmptyActions(board);
      }

      if (meta) {
        var typeLabel = state.boardType === 'ou' ? 'OU' : (state.boardType === 'su' ? 'SU' : 'ATS');
        meta.textContent =
          visible + ' teams · ' + String(state.sport || '').toUpperCase() +
          ' · ' + typeLabel +
          (state.dateLabel ? ' · ' + state.dateLabel : '') +
          (state.access && (state.access.is_paid || state.access.is_member) ? '' : ' · Free slice') +
          (isMlb ? ' · MLB layout' : ' · Universal');
      }

      var lockGuest = !(state.access && (state.access.is_paid || state.access.is_member)) && groups.length > 0 && visible > 0;
      if (shell) shell.classList.toggle('is-locked', lockGuest);
      if (glass) glass.hidden = !lockGuest;

      if (visible) bindBoardInteractions(board);
      renderChips(root.querySelector('[data-tmm-main-chips]'), state.chips, function (i) {
        state.chips.splice(i, 1);
        paintMainBoard();
      });
      void funnelKeys;
    }

    function setMatchupFocus(card, side) {
      side = side || 'both';
      card.setAttribute('data-mc-focus', side);
      var actives = card.querySelector('[data-mc-actives]');
      if (actives) actives.setAttribute('data-focus', side);
      card.querySelectorAll('[data-mc-side]').forEach(function (b) {
        var on = b.getAttribute('data-mc-side') === side;
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      card.querySelectorAll('[data-mc-pick]').forEach(function (b) {
        var on = side !== 'both' && b.getAttribute('data-mc-pick') === side;
        b.classList.toggle('is-picked', on);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      card.querySelectorAll('[data-mc-panel]').forEach(function (p) {
        var key = p.getAttribute('data-mc-panel');
        var show = side === 'both' || side === key;
        p.hidden = !show;
        p.classList.toggle('is-dim', side === 'both' ? false : !show);
      });
    }

    function paintMatchups() {
      var rail = root.querySelector('[data-tmm-matchups]');
      if (!rail) return;
      var cards = (state.matchups && state.matchups.cards) || [];
      if (!cards.length) {
        rail.innerHTML = emptyStateHtml('matchup');
        bindEmptyActions(rail);
        return;
      }
      rail.innerHTML = cards.map(matchupCardHtml).join('');
      rail.querySelectorAll('.tmm-mc').forEach(function (card) {
        function toggleExpand() {
          var on = card.classList.toggle('is-expanded');
          card.querySelectorAll('[data-mc-expand]').forEach(function (btn) {
            if (btn.classList.contains('tmm-mc-peek')) {
              btn.textContent = on ? 'Collapse rhythm actives' : 'Tap to expand rhythm actives';
            } else {
              btn.textContent = on ? 'Hide Avgs' : 'Show Avgs';
              btn.setAttribute('aria-expanded', on ? 'true' : 'false');
            }
          });
        }
        card.querySelectorAll('[data-mc-expand]').forEach(function (btn) {
          btn.addEventListener('click', toggleExpand);
        });
        var moreBtn = card.querySelector('[data-mc-more-stats]');
        var moreBox = card.querySelector('[data-mc-stats-more]');
        if (moreBtn && moreBox) {
          moreBtn.setAttribute('data-label-closed', moreBtn.textContent);
          moreBtn.addEventListener('click', function () {
            var open = moreBox.hasAttribute('hidden');
            if (open) {
              moreBox.removeAttribute('hidden');
              moreBtn.setAttribute('aria-expanded', 'true');
              moreBtn.textContent = 'Fewer stats';
            } else {
              moreBox.setAttribute('hidden', '');
              moreBtn.setAttribute('aria-expanded', 'false');
              moreBtn.textContent = moreBtn.getAttribute('data-label-closed') || 'More stats';
            }
          });
        }
        card.querySelectorAll('[data-mc-side]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            setMatchupFocus(card, btn.getAttribute('data-mc-side') || 'both');
          });
        });
        card.querySelectorAll('[data-mc-pick]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            var side = btn.getAttribute('data-mc-pick');
            var cur = card.getAttribute('data-mc-focus');
            setMatchupFocus(card, cur === side ? 'both' : side);
          });
        });
        card.querySelectorAll('[data-mc-active]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            var on = btn.classList.toggle('is-pinned');
            if (on) {
              card.querySelectorAll('[data-mc-active].is-pinned').forEach(function (o) {
                if (o !== btn) o.classList.remove('is-pinned');
              });
              if (!card.classList.contains('is-expanded')) toggleExpand();
            }
          });
        });
        setMatchupFocus(card, 'both');
      });
    }

    function filteredFileRows() {
      var rows = (state.fileRows || []).slice();
      var q = state.fileQuick || 'all';
      if (q === 'hot') {
        rows = rows.filter(function (r) { return wlTone(r.streak) === 'is-hot'; });
      } else if (q === 'edge') {
        rows = rows.filter(function (r) {
          var p = parsePct(r.pct);
          return p != null && p >= 55;
        });
      } else if (q === 'posgap') {
        rows = rows.filter(function (r) {
          var g = parseNumLoose(r.gap_vs_line);
          return g != null && g > 0;
        });
      }
      if (state.fileSortKey) {
        var key = state.fileSortKey;
        var dir = state.fileSortDir === 'desc' ? -1 : 1;
        rows.sort(function (a, b) {
          var av = a[key];
          var bv = b[key];
          var an = parseNumLoose(av);
          var bn = parseNumLoose(bv);
          if (an != null && bn != null) return (an - bn) * dir;
          return String(av == null ? '' : av).localeCompare(String(bv == null ? '' : bv)) * dir;
        });
      }
      return rows;
    }

    function paintFileBody() {
      var body = root.querySelector('[data-tmm-file-body]');
      var meta = root.querySelector('[data-tmm-file-meta]');
      var teamsRail = root.querySelector('[data-tmm-file-teams]');
      if (!body) return;
      var rows = filteredFileRows();
      body.innerHTML = rows.length
        ? rows.map(fileRowHtml).join('')
        : '<tr><td colspan="10" class="tmm-empty">No rows match these filters.</td></tr>';

      body.querySelectorAll('[data-file-team]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          var team = btn.getAttribute('data-file-team') || '';
          var input = root.querySelector('[data-tmm-file-team]');
          if (input) input.value = team;
          loadFile();
        });
      });
      body.querySelectorAll('[data-file-tc]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          var tc = btn.getAttribute('data-file-tc') || '';
          var sel = root.querySelector('[data-tmm-file-tc]');
          if (sel) sel.value = tc;
          root.querySelectorAll('button[data-tmm-file-pill]').forEach(function (b) {
            b.classList.toggle('is-active', (b.getAttribute('data-tmm-file-pill') || '') === tc);
          });
          loadFile();
        });
      });
      body.querySelectorAll('.tmm-file-row').forEach(function (tr) {
        tr.addEventListener('click', function () {
          body.querySelectorAll('.tmm-file-row.is-active').forEach(function (r) { r.classList.remove('is-active'); });
          tr.classList.add('is-active');
        });
      });

      if (teamsRail) {
        var teamsRow = root.querySelector('[data-tmm-file-teams-row]');
        var teamVal = ((root.querySelector('[data-tmm-file-team]') || {}).value || '').trim();
        var seen = {};
        var chips = [];
        (state.fileRows || []).forEach(function (r) {
          var t = String(r.team || '').trim();
          if (!t || seen[t]) return;
          seen[t] = true;
          chips.push(t);
        });
        chips = chips.slice(0, 16);
        if (!chips.length) {
          if (teamsRow) teamsRow.hidden = true;
          teamsRail.innerHTML = '';
        } else {
          if (teamsRow) teamsRow.hidden = false;
          teamsRail.innerHTML =
            chips.map(function (t) {
              var on = teamVal === t;
              return '<button type="button" class="tmm-fchip' + (on ? ' is-active' : '') + '" data-file-team-chip="' + esc(t) + '">' + esc(t) + '</button>';
            }).join('') +
            (teamVal
              ? '<button type="button" class="tmm-fchip is-clear" data-file-team-chip="">Clear team</button>'
              : '');
          teamsRail.querySelectorAll('[data-file-team-chip]').forEach(function (btn) {
            btn.addEventListener('click', function () {
              var t = btn.getAttribute('data-file-team-chip') || '';
              var input = root.querySelector('[data-tmm-file-team]');
              if (input) input.value = t;
              loadFile();
            });
          });
        }
      }

      if (meta) {
        meta.textContent =
          'Showing ' + rows.length + ' of ' + (state.fileTotal || 0) + ' rows' +
          (state.fileScope === 'overall' ? ' · Overall DB' : '') +
          (state.fileQuick !== 'all' ? ' · filtered' : '');
      }

      root.querySelectorAll('[data-tmm-file-sort]').forEach(function (btn) {
        var key = btn.getAttribute('data-tmm-file-sort');
        var on = state.fileSortKey === key;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('data-dir', on ? state.fileSortDir : '');
      });
    }

    function renderFile(file, access) {
      file = file || {};
      access = access || state.access || {};
      var wrap = root.querySelector('[data-tmm-file-wrap]');
      var shell = root.querySelector('[data-tmm-file-shell]');
      var glass = root.querySelector('[data-tmm-file-glass]');
      var meta = root.querySelector('[data-tmm-file-meta]');
      var gate = root.querySelector('[data-tmm-overall-gate]');
      var sportBadge = root.querySelector('[data-tmm-file-sport]');
      var dateBadge = root.querySelector('[data-tmm-file-date]');
      var rows = Array.isArray(file.rows) ? file.rows : [];

      if (sportBadge) sportBadge.textContent = String(state.sport || '').toUpperCase();

      // Overall DB premium: one gate only — never stack with the day "full file" glass.
      if (file.premium_required) {
        state.fileRows = [];
        state.fileTotal = 0;
        paintFileBody();
        var body = root.querySelector('[data-tmm-file-body]');
        if (body) {
          body.innerHTML = '<tr><td colspan="10" class="tmm-empty">Overall DB is premium — login to search across dates.</td></tr>';
        }
        if (wrap) wrap.classList.remove('is-locked');
        if (shell) {
          shell.classList.remove('is-locked');
          shell.classList.add('is-premium-overall');
        }
        if (glass) glass.hidden = true;
        if (gate) gate.hidden = false;
        if (meta) meta.textContent = file.message || 'Overall DB search is premium.';
        if (dateBadge) dateBadge.textContent = 'Overall DB';
        return;
      }
      if (gate) gate.hidden = true;
      if (shell) shell.classList.remove('is-premium-overall');

      state.fileRows = rows;
      state.fileTotal = file.total || rows.length;
      paintFileBody();

      var locked = !!file.locked && rows.length > 0;
      if (wrap) wrap.classList.toggle('is-locked', locked);
      if (shell) shell.classList.toggle('is-locked', locked);
      if (glass) glass.hidden = !locked;

      if (dateBadge) {
        dateBadge.textContent = file.scope === 'overall'
          ? 'Overall DB'
          : (state.dateLabel || state.gameDate || '—');
      }
    }

    function renderSmoves(smoves, access) {
      smoves = smoves || {};
      var loginUrl = loginHref((access && access.login_url) || cfg.loginUrl || '/login');
      var locked = !!smoves.locked;
      var board = root.querySelector('[data-tmm-smoves]');
      if (!state.smovesSort) {
        state.smovesSort = { good: 'desc', bad: 'desc', ugly: 'desc', misc: 'desc', conflict: 'desc' };
      }
      var sections = [
        { key: 'good', title: 'Good' },
        { key: 'bad', title: 'Bad' },
        { key: 'ugly', title: 'Ugly' },
        { key: 'misc', title: 'Misc' },
        { key: 'conflict', title: 'Conflict' },
      ];
      sections.forEach(function (s) {
        var bucket = Array.isArray(smoves[s.key]) ? smoves[s.key] : [];
        var countEl = root.querySelector('[data-tmm-smoves-count="' + s.key + '"]');
        if (countEl) countEl.textContent = String(bucket.length);
      });
      if (board) {
        state.smovesData = {
          good: Array.isArray(smoves.good) ? smoves.good : [],
          bad: Array.isArray(smoves.bad) ? smoves.bad : [],
          ugly: Array.isArray(smoves.ugly) ? smoves.ugly : [],
          misc: Array.isArray(smoves.misc) ? smoves.misc : [],
          conflict: Array.isArray(smoves.conflict) ? smoves.conflict : [],
          locked: locked,
        };
        board.innerHTML = sections.map(function (s) {
          if (s.key === 'conflict' && !(state.smovesData.conflict || []).length && !locked) {
            return '';
          }
          return smovesSectionHtml(
            s.key,
            s.title,
            state.smovesData[s.key],
            locked,
            state.smovesSort[s.key] || 'desc'
          );
        }).join('');
        board.querySelectorAll('[data-tmm-smoves-sort]').forEach(function (btn) {
          btn.addEventListener('click', function () {
            var key = btn.getAttribute('data-tmm-smoves-sort') || 'good';
            var cur = state.smovesSort[key] || 'desc';
            state.smovesSort[key] = cur === 'desc' ? 'asc' : 'desc';
            renderSmoves(Object.assign({}, state.smovesData, {
              free_hook: smoves.free_hook,
              locked: locked,
            }), access);
          });
        });
      }
      var hook = root.querySelector('[data-tmm-free-hook]');
      var hookWrap = root.querySelector('[data-tmm-smoves-hook]') || root.querySelector('.tmm-smoves-hook');
      if (hook) {
        var hooks = smoves.free_hook || [];
        hook.innerHTML = hooks.map(function (row) {
          var metaParts = [row.grade_label || 'Lean', row.tc, row.streak].map(function (p) {
            return String(p == null ? '' : p).trim();
          }).filter(function (p) { return p && p !== '—'; });
          return (
            '<article class="tmm-card is-lean">' +
              '<div class="tmm-card-team">' + esc(row.team) + '</div>' +
              (metaParts.length ? '<div class="tmm-card-meta">' + esc(metaParts.join(' · ')) + '</div>' : '') +
            '</article>'
          );
        }).join('');
        if (hookWrap) hookWrap.hidden = !(locked && hooks.length);
      }
      var a = root.querySelector('[data-tmm-panel="smoves"] .tmm-lock a');
      if (a) a.setAttribute('href', loginUrl);
    }

    function render(data) {
      var sport = data.sport || 'cfb';
      var header = data.header || {};
      var access = data.access || {};
      var wl = splitSeason(header.season_wl);
      state.sport = sport;
      state.access = access;
      if (state.access) {
        state.access.login_url = loginHref(state.access.login_url || cfg.loginUrl || '/login');
      }
      root.querySelectorAll('a[href*="login"]').forEach(function (a) {
        var href = a.getAttribute('href') || '';
        if (href.indexOf('login') === -1) return;
        a.setAttribute('href', loginHref(href));
      });
      state.boardType = data.board_type || data.side || (data.main_board && (data.main_board.board_type || data.main_board.side)) || state.boardType || 'ats';
      if (state.boardType !== 'ats' && state.boardType !== 'ou' && state.boardType !== 'su') state.boardType = 'ats';
      state.mainBoard = data.main_board || { groups: [], layout: 'universal' };
      state.matchups = data.matchups || { cards: [] };
      state.dateLabel = data.game_date_label || '';
      state.sports = Array.isArray(data.sports) ? data.sports : state.sports;
      state.dates = Array.isArray(data.dates) ? data.dates : state.dates;
      state.funnels = {};
      root.setAttribute('data-member', (access.is_paid || access.is_member) ? '1' : '0');
      root.setAttribute('data-type', state.boardType);
      root.style.setProperty('--tmm-accent', data.accent || '#7B4A2D');
      root.querySelectorAll('[data-tmm-type]').forEach(function (btn) {
        var on = btn.getAttribute('data-tmm-type') === state.boardType;
        btn.classList.toggle('is-active', on);
        btn.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      var typeClear = root.querySelector('[data-tmm-type-clear]');
      if (typeClear) {
        typeClear.classList.remove('is-active');
      }
      setText(root.querySelector('[data-tmm-date-label]'), data.game_date_label || '');
      setText(root.querySelector('[data-tmm-status]'), header.status || '● Live');
      setText(root.querySelector('[data-tmm-subtitle]'), String(sport).toUpperCase() + ' · ' + (data.subtitle || '2 MINS MATRIX'));
      setText(root.querySelector('[data-tmm-win]'), wl.w);
      setText(root.querySelector('[data-tmm-loss]'), wl.l);
      setText(root.querySelector('[data-tmm-sport-tag]'), String(sport).toUpperCase());
      setText(root.querySelector('[data-tmm-date-tag]'), data.game_date || data.game_date_label || '');

      var sportSel = root.querySelector('[data-tmm-sport]');
      if (sportSel && Array.isArray(data.sports)) {
        sportSel.innerHTML = data.sports.filter(function (tab) {
          return tab && tab.key && tab.key !== 'all';
        }).map(function (tab) {
          return '<option value="' + esc(tab.key) + '"' + (tab.key === sport ? ' selected' : '') + '>' + esc(tab.label) + '</option>';
        }).join('');
      }
      var statusEl = root.querySelector('[data-tmm-sport-status]');
      if (statusEl) {
        var active = (data.sports || []).find(function (t) { return t.key === sport; });
        statusEl.textContent = (active && active.rec) ? active.rec : '';
      }
      var dateSel = root.querySelector('[data-tmm-game-date]');
      if (dateSel && Array.isArray(data.dates)) {
        dateSel.innerHTML = data.dates.map(function (d) {
          return '<option value="' + esc(d) + '"' + (d === data.game_date ? ' selected' : '') + '>' + esc(formatDateLabel(d)) + '</option>';
        }).join('');
      }

      paintMainBoard();
      paintMatchups();
      renderFile(data.file || {}, Object.assign({}, access, { game_date_label: data.game_date_label || '' }));
      renderSmoves(data.smoves || {}, access);
    }

    function load(sport, gameDate, boardType) {
      if (state.loading) return;
      sport = String(sport || '').toLowerCase();
      // MLB Matrix is the dedicated /mlb2026 board — leave 4D Matrix.
      if (sport === 'mlb') {
        window.location.href = '/mlb2026';
        return;
      }
      state.loading = true;
      state.sport = sport;
      if (gameDate != null) state.gameDate = gameDate;
      if (boardType != null) state.boardType = boardType;
      state.req += 1;
      var reqId = state.req;
      setLoading(true);
      axios.get(cfg.boardUrl, {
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
          state.gameDate = data.game_date || state.gameDate;
          render(data);
          try {
            var url = new URL(window.location.href);
            url.searchParams.set('sport', sport);
            if (state.gameDate) url.searchParams.set('game_date', state.gameDate);
            url.searchParams.set('type', state.boardType || 'ats');
            url.searchParams.delete('side');
            window.history.replaceState({}, '', url.toString());
          } catch (e) {}
        })
        .catch(function () { toast('error', 'Unable to load Matrix board'); })
        .finally(function () {
          if (reqId !== state.req) return;
          state.loading = false;
          setLoading(false);
        });
    }

    function loadFile() {
      if (!cfg.fileUrl || state.loading) return;
      if (state.fileScope === 'overall' && !(state.access && state.access.can_overall_search)) {
        renderFile({ premium_required: true, rows: [], total: 0, message: 'Overall DB search is premium.' }, state.access);
        return;
      }
      state.loading = true;
      setLoading(true);
      var qParts = [];
      var qInput = (root.querySelector('[data-tmm-file-q]') || {}).value || '';
      if (qInput) qParts.push(qInput);
      state.fileChips.forEach(function (c) { qParts.push(c); });
      axios.get(cfg.fileUrl, {
        params: {
          sport: state.sport,
          game_date: state.fileScope === 'overall' ? undefined : (state.gameDate || undefined),
          q: qParts.join(' '),
          tc: (root.querySelector('[data-tmm-file-tc]') || {}).value || '',
          team: (root.querySelector('[data-tmm-file-team]') || {}).value || '',
          scope: state.fileScope || 'day',
          page: 1,
        },
      })
        .then(function (res) {
          if (!res.data || !res.data.status) throw new Error('File failed');
          renderFile(res.data.data || {}, {
            login_url: cfg.loginUrl,
            game_date_label: state.gameDate || '',
          });
        })
        .catch(function () { toast('error', 'Unable to load file table'); })
        .finally(function () {
          state.loading = false;
          setLoading(false);
        });
    }

    var liveFile = debounce(loadFile, 320);

    root.querySelectorAll('[data-tmm-tab]').forEach(function (btn) {
      btn.addEventListener('click', function () { switchTab(btn.getAttribute('data-tmm-tab')); });
    });
    root.querySelectorAll('[data-tmm-smoves-jump]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var key = btn.getAttribute('data-tmm-smoves-jump') || 'good';
        switchTab('smoves');
        var target = root.querySelector('[data-tmm-smoves-section="' + key + '"]');
        if (!target) return;
        var reduce = false;
        try {
          reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        } catch (e) {}
        target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
        target.classList.add('is-jump-target');
        window.setTimeout(function () {
          target.classList.remove('is-jump-target');
        }, reduce ? 0 : 900);
      });
    });
    root.querySelectorAll('[data-tmm-pill]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.pill = btn.getAttribute('data-tmm-pill') || 'all';
        root.querySelectorAll('[data-tmm-pill]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        paintMainBoard();
      });
    });
    root.querySelectorAll('[data-tmm-type]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var next = btn.getAttribute('data-tmm-type') || 'ats';
        if (next === state.boardType || state.loading) return;
        load(state.sport, state.gameDate, next);
      });
    });
    root.querySelectorAll('[data-tmm-type-clear]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (state.loading) return;
        state.pill = 'all';
        state.chips = [];
        state.query = '';
        state.funnels = {};
        state.sortKey = null;
        var mainQ = root.querySelector('[data-tmm-main-q]');
        if (mainQ) mainQ.value = '';
        root.querySelectorAll('[data-tmm-pill]').forEach(function (b) {
          b.classList.toggle('is-active', (b.getAttribute('data-tmm-pill') || '') === 'all');
        });
        // Clear = reset filters + back to ATS
        load(state.sport, state.gameDate, 'ats');
      });
    });
    root.querySelectorAll('[data-tmm-scope]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.fileScope = btn.getAttribute('data-tmm-scope') || 'day';
        root.querySelectorAll('[data-tmm-scope]').forEach(function (b) {
          var on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        loadFile();
      });
    });
    root.querySelectorAll('button[data-tmm-file-quick]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.fileQuick = btn.getAttribute('data-tmm-file-quick') || 'all';
        root.querySelectorAll('button[data-tmm-file-quick]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        paintFileBody();
      });
    });
    root.querySelectorAll('button[data-tmm-file-pill]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var tc = btn.getAttribute('data-tmm-file-pill') || '';
        var sel = root.querySelector('[data-tmm-file-tc]');
        if (sel) sel.value = tc;
        root.querySelectorAll('button[data-tmm-file-pill]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        loadFile();
      });
    });
    root.querySelectorAll('[data-tmm-file-sort]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var key = btn.getAttribute('data-tmm-file-sort');
        if (!key) return;
        if (state.fileSortKey === key) {
          state.fileSortDir = state.fileSortDir === 'asc' ? 'desc' : 'asc';
        } else {
          state.fileSortKey = key;
          state.fileSortDir = key === 'pct' || key === 'streak' ? 'desc' : 'asc';
        }
        paintFileBody();
      });
    });

    var mainQ = root.querySelector('[data-tmm-main-q]');
    if (mainQ) {
      mainQ.addEventListener('input', debounce(function () {
        state.query = mainQ.value || '';
        paintMainBoard();
      }, 120));
      mainQ.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          var val = String(mainQ.value || '').trim();
          if (val && state.chips.indexOf(val) === -1) state.chips.push(val);
          state.query = '';
          mainQ.value = '';
          paintMainBoard();
        }
      });
    }

    function paintFileChips() {
      renderChips(root.querySelector('[data-tmm-file-chips]'), state.fileChips, function (i) {
        state.fileChips.splice(i, 1);
        paintFileChips();
        loadFile();
      });
    }

    var fileQ = root.querySelector('[data-tmm-file-q]');
    if (fileQ) {
      fileQ.addEventListener('input', liveFile);
      fileQ.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          var val = String(fileQ.value || '').trim();
          if (val && state.fileChips.indexOf(val) === -1) {
            state.fileChips.push(val);
            fileQ.value = '';
            paintFileChips();
          }
          loadFile();
        }
      });
    }

    var themeBtn = root.querySelector('[data-tmm-theme]');
    if (themeBtn) {
      themeBtn.addEventListener('click', function () {
        localStorage.setItem(PREF_THEME, localStorage.getItem(PREF_THEME) === 'dark' ? 'light' : 'dark');
        applyPrefs(root);
      });
    }
    var densBtn = root.querySelector('[data-tmm-density]');
    if (densBtn) {
      densBtn.addEventListener('click', function () {
        localStorage.setItem(PREF_DENSITY, localStorage.getItem(PREF_DENSITY) === 'compact' ? 'comfortable' : 'compact');
        applyPrefs(root);
      });
    }

    var sportSel = root.querySelector('[data-tmm-sport]');
    if (sportSel) {
      sportSel.addEventListener('change', function () {
        var s = sportSel.value;
        if (!s || s === state.sport || state.loading) return;
        load(s, '');
      });
    }
    var dateSel = root.querySelector('[data-tmm-game-date]');
    if (dateSel) {
      dateSel.addEventListener('change', function () {
        var d = dateSel.value || '';
        if (!d || d === state.gameDate || state.loading) return;
        load(state.sport, d);
      });
    }
    root.querySelectorAll('[data-tmm-file-apply]').forEach(function (btn) {
      btn.addEventListener('click', loadFile);
    });
    var tcSel = root.querySelector('[data-tmm-file-tc]');
    if (tcSel) tcSel.addEventListener('change', loadFile);

    document.addEventListener('click', function (e) {
      if (!e.target.closest('.tmm-funnel-wrap')) {
        document.querySelectorAll('.tmm-funnel-menu').forEach(function (m) { m.remove(); });
      }
    });

    if (cfg.initialBoard) render(cfg.initialBoard);
    else paintMainBoard();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
