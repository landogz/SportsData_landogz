(function () {
  'use strict';

  const BOARD = window.__WNBA4CORE__ || {};
  const TEAMS = BOARD.franchises || { eastern: [], western: [] };
  const RAW_GAMES = BOARD.rawGames || [];
  const ODDS_BY_KEY = BOARD.oddsByKey || {};
  const STATUS_IMAGES = BOARD.statusImages || {};
  const CONFERENCE_LOGOS = BOARD.conferenceLogos || {};
  const BOARD_TODAY = BOARD.boardDateToday || '';

  const FRANCHISE_BY_KEY = {};
  [...(TEAMS.eastern || []), ...(TEAMS.western || [])].forEach(function (t) {
    FRANCHISE_BY_KEY[t.key] = t;
  });

  let currentMonth = 'Sep';
  let currentSeason = 'all';
  let currentView = 'division';

  function buildMonthlyRecord(teamKey, month, season) {
    const games = RAW_GAMES.filter(function (g) {
      return g.team === teamKey && g.month === month && (season === 'all' || g.season === season);
    });
    let W = 0, L = 0, P = 0;
    games.forEach(function (g) {
      if (g.ats_result === 'W') W++;
      else if (g.ats_result === 'L') L++;
      else if (g.ats_result === 'P') P++;
    });
    return { W: W, L: L, P: P, total: W + L + P };
  }

  function buildSplitRecord(teamKey, month, season, splitType) {
    const games = RAW_GAMES.filter(function (g) {
      if (g.team !== teamKey) return false;
      if (g.month !== month) return false;
      if (season !== 'all' && g.season !== season) return false;
      if (splitType === 'Home') return g.home === true;
      if (splitType === 'Away') return g.home === false;
      if (splitType === 'Fav') return g.fav === true;
      if (splitType === 'Dog') return g.fav === false;
      return true;
    });
    let W = 0, L = 0, P = 0;
    games.forEach(function (g) {
      if (g.ats_result === 'W') W++;
      else if (g.ats_result === 'L') L++;
      else if (g.ats_result === 'P') P++;
    });
    return { W: W, L: L, P: P, total: W + L + P };
  }

  function qualifies(rec) {
    if (rec.total === 0) return 'none';
    if (rec.W >= 5 && rec.L * 2.5 < rec.W) return '5series';
    if (rec.L >= 5 && rec.W * 2.5 < rec.L) return '5series';
    if ((rec.W === 4 && rec.L <= 1) || (rec.L === 4 && rec.W <= 1)) return '4series';
    return 'none';
  }

  function recordStr(rec) {
    if (rec.total === 0) return '—';
    if (rec.P > 0) return rec.W + '-' + rec.L + '-' + rec.P;
    return rec.W + '-' + rec.L;
  }

  function winPct(rec) {
    const decided = rec.W + rec.L;
    if (decided === 0) return null;
    return (rec.W / decided) * 100;
  }

  function hasUsableLine(teamKey) {
    const o = ODDS_BY_KEY[teamKey];
    if (!o || o.line == null) return false;
    const line = String(o.line).trim();
    return line !== '' && line !== '—' && line !== '-';
  }

  function isFavoriteFromLine(lineStr) {
    const s = String(lineStr).trim();
    const m = s.match(/^([+-]?\d+(?:\.\d+)?)/);
    if (!m) return null;
    const n = parseFloat(m[1]);
    if (isNaN(n) || n === 0) return null;
    return n < 0;
  }

  function playDirectionFromPct(pct) {
    if (pct === null) return null;
    if (pct > 50) return 'on';
    if (pct < 50) return 'against';
    return null;
  }

  /** All 5-series splits with direction (Home/Away static; Fav/Dog need line unless skipLineCheck). */
  function qualifyingFiveSeries(teamKey, month, season, skipLineCheck) {
    const m = month !== undefined ? month : currentMonth;
    const s = season !== undefined ? season : currentSeason;
    const odds = ODDS_BY_KEY[teamKey] || {};
    const candidates = [
      { split: 'Home', needsLine: false },
      { split: 'Away', needsLine: false },
      { split: 'Fav', needsLine: true, requireFavorite: true },
      { split: 'Dog', needsLine: true, requireFavorite: false }
    ];
    const out = [];

    candidates.forEach(function (c) {
      const rec = buildSplitRecord(teamKey, m, s, c.split);
      if (qualifies(rec) !== '5series') return;

      if (c.needsLine && !skipLineCheck) {
        if (!hasUsableLine(teamKey)) return;
        const isFav = isFavoriteFromLine(odds.line);
        if (isFav === null || isFav !== c.requireFavorite) return;
      }

      const dir = playDirectionFromPct(winPct(rec));
      if (dir) out.push({ split: c.split, dir: dir, rec: rec });
    });

    return out;
  }

  function positiveSplitsFor(teamKey, month, season, skipLineCheck) {
    return qualifyingFiveSeries(teamKey, month, season, skipLineCheck)
      .filter(function (q) { return q.dir === 'on'; })
      .map(function (q) { return q.split; });
  }

  function gameMatchesPositiveSplits(game, splits) {
    if (!splits || !splits.length) return false;
    return splits.some(function (split) {
      if (split === 'Home') return game.home === true;
      if (split === 'Away') return game.home === false;
      if (split === 'Fav') return game.fav === true;
      if (split === 'Dog') return game.fav === false;
      return false;
    });
  }

  function hadPositivePlayOnFor(teamKey, month, season, skipLineCheck) {
    return qualifyingFiveSeries(teamKey, month, season, skipLineCheck)
      .some(function (q) { return q.dir === 'on'; });
  }

  function hadNegativePlayOnFor(teamKey, month, season, skipLineCheck) {
    return qualifyingFiveSeries(teamKey, month, season, skipLineCheck)
      .some(function (q) { return q.dir === 'against'; });
  }

  function negativeSplitsFor(teamKey, month, season, skipLineCheck) {
    return qualifyingFiveSeries(teamKey, month, season, skipLineCheck)
      .filter(function (q) { return q.dir === 'against'; })
      .map(function (q) { return q.split; });
  }

  function hasPositivePlayOn(teamKey) {
    return hadPositivePlayOnFor(teamKey, currentMonth, currentSeason, false);
  }

  /** Negative 5-series only (fade this team — Play On column shows today's foe). */
  function hasNegativePlayOnOnly(teamKey) {
    return hadNegativePlayOnFor(teamKey, currentMonth, currentSeason, false) && !hasPositivePlayOn(teamKey);
  }

  /**
   * Active Qualifiers row: positive Play On (own logo) or negative Play Against (foe logo on fading team's row).
   */
  function hasActivePlayOn(teamKey) {
    if (hasPositivePlayOn(teamKey)) return true;
    if (!hasNegativePlayOnOnly(teamKey)) return false;
    const odds = ODDS_BY_KEY[teamKey] || {};
    return !!odds.foe_key;
  }

  function hasReverseOnly(teamKey) {
    return hadNegativePlayOnFor(teamKey, currentMonth, currentSeason, false) && !hasActivePlayOn(teamKey);
  }

  /** Division view: today's foe of a negative fade (e.g. Portland when Indiana is Play Against). */
  function isPlayOnFoeOfNegativeFade(playOnKey) {
    const allTeams = [...(TEAMS.eastern || []), ...(TEAMS.western || [])];
    return allTeams.some(function (t) {
      if (t.key === playOnKey) return false;
      const o = ODDS_BY_KEY[t.key];
      if (!o || o.foe_key !== playOnKey) return false;
      return hasNegativePlayOnOnly(t.key);
    });
  }

  function shouldShowPlayOnDate(odds) {
    if (!odds || !odds.game_date || !BOARD_TODAY) return false;
    return odds.game_date <= BOARD_TODAY;
  }

  /** Play On cell: own logo (positive) or foe logo (negative); hide date on future games. */
  function playOnTarget(teamKey) {
    if (!hasActivePlayOn(teamKey)) return null;

    const odds = ODDS_BY_KEY[teamKey] || {};

    if (hasNegativePlayOnOnly(teamKey) && odds.foe_key) {
      const foe = FRANCHISE_BY_KEY[odds.foe_key];
      return {
        key: odds.foe_key,
        abbr: odds.foe_abbr || (foe && foe.abbr),
        logo: odds.foe_logo || (foe && foe.logo),
        showDate: shouldShowPlayOnDate(odds)
      };
    }

    const franchise = FRANCHISE_BY_KEY[teamKey];
    if (!franchise) return null;

    return {
      key: teamKey,
      abbr: franchise.abbr,
      logo: franchise.logo,
      showDate: shouldShowPlayOnDate(odds)
    };
  }

  function logoHtml(franchise, alt, logoUrl) {
    const src = logoUrl || (franchise && franchise.logo);
    if (!src) return '';
    return '<img class="team-logo" src="' + src + '" alt="' + (alt || '') + '" onerror="this.style.display=\'none\'">';
  }

  function foePlayCell(franchiseKey, abbr, logoUrl) {
    const f = franchiseKey ? FRANCHISE_BY_KEY[franchiseKey] : null;
    const a = abbr || (f ? f.abbr : '');
    const logo = logoUrl || (f && f.logo);
    if (!logo && !a) return '<div class="record-cell">—</div>';
    return '<div class="foe-cell">' + logoHtml(f, a, logo) + '<span class="mini-abbr">' + a + '</span></div>';
  }

  function playOnCellHtml(target) {
    if (!target) return '<div class="record-cell">—</div>';
    const franchise = FRANCHISE_BY_KEY[target.key];
    const logo = target.logo || (franchise && franchise.logo);
    if (!logo) return '<div class="record-cell">—</div>';

    let dateHtml = '';
    if (target.showDate && BOARD.headerDate) {
      dateHtml = '<span class="playon-date">' + BOARD.headerDate + '</span>';
    }

    return '<div class="playon-cell">' + logoHtml(franchise, target.abbr, logo) + dateHtml + '</div>';
  }

  function lineCell(teamKey) {
    const o = ODDS_BY_KEY[teamKey];
    const line = o && o.line ? o.line : '—';
    return '<div class="line-cell">' + line + '</div>';
  }

  function renderRecordCell(teamKey, splitType) {
    const rec = buildSplitRecord(teamKey, currentMonth, currentSeason, splitType);
    const q = qualifies(rec);
    const str = recordStr(rec);
    if (rec.total === 0) return '<div class="record-cell">—</div>';
    if (q === '5series') return '<div class="record-cell hot">' + str + '</div>';
    if (q === '4series') return '<div class="record-cell has-record" style="color:var(--gold)">' + str + '</div>';
    return '<div class="record-cell has-record">' + str + '</div>';
  }

  function renderStatusCell(teamKey) {
    const odds = ODDS_BY_KEY[teamKey];
    if (odds && odds.status_image) {
      return '<div class="status-cell"><img class="status-img" src="' + odds.status_image + '" alt="' + (odds.status || '') + '"></div>';
    }
    if (odds && odds.status && STATUS_IMAGES[odds.status]) {
      return '<div class="status-cell"><img class="status-img" src="' + STATUS_IMAGES[odds.status] + '" alt="' + odds.status + '"></div>';
    }

    if (currentView === 'division') {
      const oddsRow = ODDS_BY_KEY[teamKey] || {};
      if (hasNegativePlayOnOnly(teamKey) && oddsRow.foe_key) {
        return '<div class="status-cell"><span class="play-against-badge">Play Against</span></div>';
      }
      if (isPlayOnFoeOfNegativeFade(teamKey)) {
        return '<div class="status-cell"><span class="play-badge">Play On</span></div>';
      }
      if (hasPositivePlayOn(teamKey)) {
        return '<div class="status-cell"><span class="play-badge">Play On</span></div>';
      }
    } else if (hasActivePlayOn(teamKey)) {
      return '<div class="status-cell"><span class="play-badge">Play On</span></div>';
    }

    const splits = ['Home', 'Away', 'Fav', 'Dog'];
    const has4 = splits.some(function (s) {
      return qualifies(buildSplitRecord(teamKey, currentMonth, currentSeason, s)) === '4series';
    });
    const hasData = splits.some(function (s) {
      return buildSplitRecord(teamKey, currentMonth, currentSeason, s).total > 0;
    });

    if (hasReverseOnly(teamKey)) {
      if (STATUS_IMAGES.Ghost) {
        return '<div class="status-cell"><img class="status-img" src="' + STATUS_IMAGES.Ghost + '" alt="Ghost"></div>';
      }
      return '<div class="status-cell"><span class="ghost-icon">👻</span></div>';
    }

    if (!hasData && STATUS_IMAGES.Ghost) {
      return '<div class="status-cell"><img class="status-img" src="' + STATUS_IMAGES.Ghost + '" alt="Ghost"></div>';
    }
    if (has4) return '<div class="status-cell"><span class="on-deck-badge">On Deck</span></div>';
    if (STATUS_IMAGES.Ghost) {
      return '<div class="status-cell"><img class="status-img" src="' + STATUS_IMAGES.Ghost + '" alt="Ghost"></div>';
    }
    return '<div class="status-cell"><span class="ghost-icon">👻</span></div>';
  }

  function formatGameDate(iso) {
    if (!iso) return '—';
    const p = String(iso).split('-');
    if (p.length !== 3) return iso;
    return p[1] + '/' + p[2];
  }

  function seasonScheduleRows(teamKey) {
    return RAW_GAMES.filter(function (g) {
      if (g.team !== teamKey) return false;
      if (currentSeason !== 'all' && g.season !== currentSeason) return false;
      return true;
    }).sort(function (a, b) {
      return String(a.date).localeCompare(String(b.date));
    });
  }

  function openScheduleModal(team) {
    const modal = document.getElementById('wnba-schedule-modal');
    const title = document.getElementById('wnba-schedule-title');
    const body = document.getElementById('wnba-schedule-body');
    if (!modal || !title || !body) return;

    const seasonLabel = currentSeason === 'all' ? 'All seasons' : currentSeason;
    title.textContent = (team.label || team.key) + ' — ' + seasonLabel + ' Schedule';

    const rows = seasonScheduleRows(team.key);
    if (!rows.length) {
      body.innerHTML = '<p class="wnba-schedule-empty">No games logged for this season yet.</p>';
    } else {
      let html = '<table class="wnba-schedule-table"><thead><tr>' +
        '<th>Date</th><th>Foe</th><th>Score</th><th>ATS</th><th>H/A</th><th>F/D</th></tr></thead><tbody>';
      rows.forEach(function (g) {
        const isFuture = BOARD_TODAY && g.date > BOARD_TODAY;
        const dateCell = isFuture
          ? '<span class="wnba-schedule-future-date">TBD</span>'
          : formatGameDate(g.date);
        html += '<tr>' +
          '<td>' + dateCell + '</td>' +
          '<td>' + (g.vs || '—') + '</td>' +
          '<td>' + (g.score || '—') + '</td>' +
          '<td>' + (g.ats_result || '—') + '</td>' +
          '<td>' + (g.home ? 'Home' : 'Away') + '</td>' +
          '<td>' + (g.fav ? 'Fav' : 'Dog') + '</td>' +
          '</tr>';
      });
      html += '</tbody></table>';
      body.innerHTML = html;
    }

    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
  }

  function closeScheduleModal() {
    const modal = document.getElementById('wnba-schedule-modal');
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
  }

  function renderTeamRow(team) {
    const homeRec = buildSplitRecord(team.key, currentMonth, currentSeason, 'Home');
    const awayRec = buildSplitRecord(team.key, currentMonth, currentSeason, 'Away');
    const hasAny = homeRec.total > 0 || awayRec.total > 0;
    const ghostClass = hasAny ? '' : ' ghost';
    const odds = ODDS_BY_KEY[team.key] || {};
    const playOn = playOnTarget(team.key);
    const displayName = team.label || team.name || '';
    const playOnHtml = playOnCellHtml(playOn);

    return (
      '<div class="team-row' + ghostClass + '">' +
        '<div class="team-cell">' + logoHtml(team, team.abbr) +
          '<span class="team-abbr">' + team.abbr + '</span>' +
          '<div><div style="font-size:12px;font-weight:600;color:var(--gray-600);line-height:1.2">' + displayName + '</div>' +
          '<div class="team-links"><a class="team-link" href="#">Stats</a> ' +
          '<a class="team-link team-link-schedule" href="#" data-team-key="' + team.key + '">Schedule</a> ' +
          '<a class="team-link" href="#">Roster</a></div></div></div>' +
        lineCell(team.key) +
        foePlayCell(odds.foe_key, odds.foe_abbr, odds.foe_logo) +
        renderRecordCell(team.key, 'Home') +
        renderRecordCell(team.key, 'Fav') +
        renderRecordCell(team.key, 'Away') +
        renderRecordCell(team.key, 'Dog') +
        playOnHtml +
        renderStatusCell(team.key) +
      '</div>'
    );
  }

  function renderConference(confName, teams, isOnDeck, confLogo) {
    const headerClass = isOnDeck ? 'conf-header on-deck-header' : 'conf-header';
    const logoImg = confLogo ? '<img class="conf-logo" src="' + confLogo + '" alt="">' : '';
    return (
      '<div class="conf-block"><div class="' + headerClass + '">' +
        '<div class="conf-name">' + logoImg + '<span>' + confName + '</span></div>' +
        '<div class="col-label">Line</div><div class="col-label">Foe</div>' +
        '<div class="col-label">Home</div><div class="col-label">Favs</div>' +
        '<div class="col-label">Away</div><div class="col-label">Dogs</div>' +
        '<div class="col-label">Play On</div><div class="col-label">Status</div></div>' +
      teams.map(renderTeamRow).join('') + '</div>'
    );
  }

  /**
   * YTD scoreboard: +1 left box per W, +1 right box per L from Active Meat & Potatoes only.
   */
  function computeActiveMeatPotatoesYtd() {
    let wins = 0;
    let losses = 0;
    const seasonFilter = currentSeason;
    const ytdSeason = seasonFilter === 'all' ? String(new Date().getFullYear()) : seasonFilter;

    RAW_GAMES.forEach(function (g) {
      if (g.season !== ytdSeason) return;
      if (g.ats_result !== 'W' && g.ats_result !== 'L') return;

      if (hadPositivePlayOnFor(g.team, g.month, g.season, true)) {
        const splits = positiveSplitsFor(g.team, g.month, g.season, true);
        if (gameMatchesPositiveSplits(g, splits)) {
          if (g.ats_result === 'W') wins++;
          else losses++;
        }
        return;
      }

      if (hadNegativePlayOnFor(g.team, g.month, g.season, true)) {
        const negSplits = negativeSplitsFor(g.team, g.month, g.season, true);
        if (gameMatchesPositiveSplits(g, negSplits)) {
          if (g.ats_result === 'W') losses++;
          else wins++;
        }
      }
    });

    const seasonForToday = ytdSeason;

    Object.keys(ODDS_BY_KEY).forEach(function (teamKey) {
      const odds = ODDS_BY_KEY[teamKey];
      const status = odds.status;
      if (status !== 'Win' && status !== 'Loss') return;

      const gameDate = odds.game_date || '';
      const alreadyLogged = RAW_GAMES.some(function (g) {
        return g.team === teamKey && g.date === gameDate && (g.ats_result === 'W' || g.ats_result === 'L');
      });
      if (alreadyLogged) return;

      if (hadPositivePlayOnFor(teamKey, currentMonth, seasonForToday, false)) {
        if (status === 'Win') wins++;
        else losses++;
        return;
      }

      if (hadNegativePlayOnFor(teamKey, currentMonth, seasonForToday, false) && odds.foe_key) {
        if (status === 'Win') losses++;
        else wins++;
      }
    });

    return { wins: wins, losses: losses };
  }

  function updateYtdDisplay() {
    const seasonLabel = currentSeason === 'all' ? String(new Date().getFullYear()) : currentSeason;
    const bootstrapYtd = BOARD.ytd || {};
    const useManual =
      bootstrapYtd.manual === true &&
      String(bootstrapYtd.season || '') === String(seasonLabel);
    const ytd = useManual
      ? { wins: bootstrapYtd.wins || 0, losses: bootstrapYtd.losses || 0 }
      : computeActiveMeatPotatoesYtd();
    const label = document.getElementById('ytd-label');
    const wEl = document.getElementById('ytd-wins');
    const lEl = document.getElementById('ytd-losses');
    if (label) label.textContent = seasonLabel + ' YTD';
    if (wEl) wEl.textContent = ytd.wins;
    if (lEl) lEl.textContent = ytd.losses;
  }

  function renderTable() {
    const area = document.getElementById('table-area');
    if (!area) return;

    const all5 = [], all4 = [], allOther = [];
    const allTeams = [...(TEAMS.eastern || []), ...(TEAMS.western || [])];
    allTeams.forEach(function (t) {
      const splits = ['Home', 'Away', 'Fav', 'Dog'];
      const has4 = splits.some(function (s) {
        return qualifies(buildSplitRecord(t.key, currentMonth, currentSeason, s)) === '4series';
      });

      if (hasActivePlayOn(t.key)) {
        all5.push(t);
      } else if (has4) {
        all4.push(t);
      } else {
        allOther.push(t);
      }
    });

    let html = '';
    if (currentView === 'league') {
      if (all5.length) {
        html += '<div class="section-badge">⚡ 5 Series — Meat &amp; Potatoes</div>';
        html += renderConference('Active Qualifiers', all5, false, null);
      }
      if (all4.length) {
        html += '<div class="section-badge on-deck">👁 4 Series — On Deck Circle</div>';
        html += renderConference('On Deck', all4, true, null);
      }
      if (allOther.length) {
        html += '<div class="section-badge on-deck">— No Current Edge</div>';
        html += renderConference('All Other Teams', allOther, true, null);
      }
    } else {
      html += renderConference('Eastern', TEAMS.eastern || [], false, CONFERENCE_LOGOS.eastern);
      html += renderConference('Western', TEAMS.western || [], false, CONFERENCE_LOGOS.western);
    }
    area.innerHTML = html;

    area.querySelectorAll('.team-link-schedule').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        const key = link.getAttribute('data-team-key');
        const franchise = FRANCHISE_BY_KEY[key];
        if (franchise) openScheduleModal(franchise);
      });
    });

    updateYtdDisplay();
  }

  window.setMonth = function (month, btn) {
    currentMonth = month;
    document.querySelectorAll('.month-btn').forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    const sub = document.getElementById('header-subtitle');
    if (sub) sub.textContent = month + ' Games';
    renderTable();
  };

  window.setSeason = function (season, btn) {
    currentSeason = season;
    document.querySelectorAll('.season-btn').forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    updateYtdDisplay();
    renderTable();
  };

  window.setView = function (view, btn) {
    currentView = view;
    document.querySelectorAll('.view-btn').forEach(function (b) { b.classList.remove('active'); });
    if (btn) btn.classList.add('active');
    renderTable();
  };

  document.addEventListener('DOMContentLoaded', function () {
    const hd = document.getElementById('header-date');
    if (hd && BOARD.headerDate) {
      hd.textContent = BOARD.headerDate;
    } else if (hd) {
      hd.textContent = new Date().toLocaleDateString('en-US', { month: '2-digit', day: '2-digit' });
    }

    const scheduleClose = document.getElementById('wnba-schedule-close');
    const scheduleBackdrop = document.getElementById('wnba-schedule-backdrop');
    if (scheduleClose) scheduleClose.addEventListener('click', closeScheduleModal);
    if (scheduleBackdrop) scheduleBackdrop.addEventListener('click', closeScheduleModal);

    const defaultMonthBtn = document.querySelector('.month-btn[data-month="Sep"]');
    if (defaultMonthBtn) {
      window.setMonth('Sep', defaultMonthBtn);
    } else {
      updateYtdDisplay();
      renderTable();
    }
  });
})();
