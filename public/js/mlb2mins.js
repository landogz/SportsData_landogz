(function () {
    'use strict';

    var cfg = window.mlb2026;
    if (!cfg || !cfg.viewDate) {
        return;
    }

    var lastTimestamp = 0;
    var statusEl = document.getElementById('mlb-status');
    var dateLabelEl = document.getElementById('mlb-date-label');
    var dayToggleEl = document.getElementById('mlb-day-toggle');
    var pollUrl = '/api/mlb/poll';
    var snapshotUrl = '/api/mlb/snapshot';
    var snapshotMs = 45000;

    var currentViewDate = cfg.viewDate;
    var calendarToday = cfg.calendarToday;
    var calendarYesterday = cfg.calendarYesterday;

    function isViewingToday() {
        return currentViewDate === calendarToday;
    }

    function setStatus(text) {
        if (statusEl) statusEl.textContent = text;
    }

    function sleep(ms) {
        return new Promise(function (resolve) { setTimeout(resolve, ms); });
    }

    function formatMoneyline(ml) {
        if (ml === null || ml === undefined) return '—';
        return (ml > 0 ? '+' : '') + ml;
    }

    function convictionClass(score) {
        if (score === null || score === undefined) return '';
        if (score >= 4) return 'score-strong';
        if (score > 0) return 'score-pos';
        if (score < 0) return 'score-neg';
        return '';
    }

    function escapeHtml(s) {
        if (s === null || s === undefined) return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function laneDot(lane) {
        if (lane === 'good') {
            return '<span class="mlb-lane" title="Good" style="font-size:10px;color:#2b8a3e;font-weight:800;margin-right:4px;">●</span>';
        }
        if (lane === 'bad') {
            return '<span class="mlb-lane" title="Bad" style="font-size:10px;color:#c92a2a;font-weight:800;margin-right:4px;">●</span>';
        }
        if (lane === 'misc') {
            return '<span class="mlb-lane" title="Misc" style="font-size:10px;color:#868e96;font-weight:800;margin-right:4px;">●</span>';
        }
        if (lane === 'recertify') {
            return '<span class="mlb-lane" title="Recertify" style="font-size:10px;color:#f08c00;font-weight:800;margin-right:4px;">!</span>';
        }
        return '';
    }

    function renderLastColHtml(t) {
        var r = t.game_result;
        if (r === 'W') {
            return (
                '<img alt="Win" src="/img/adds/money.png" ' +
                'class="nba-image1 image-right" onerror="this.style.display=\'none\'">'
            );
        }
        if (r === 'L') {
            return (
                '<img alt="Loss" src="/img/adds/trash.png" ' +
                'class="nba-image1 image-right" onerror="this.style.display=\'none\'">'
            );
        }
        if (r === 'P') {
            return (
                '<img height="50" src="https://sportsdata.com/img/adds/push.png" ' +
                'alt="Push" class="nba-image1 image-right" onerror="this.style.display=\'none\'">'
            );
        }
        if (t.off_day) {
            return '<span class="conviction-badge" style="background:#dee2e6;color:#495057;font-size:14px;">Off</span>';
        }
        var cs = t.conviction_score;
        if (cs === null || cs === undefined) {
            return '<span class="conviction-badge" style="background:#868e96;">—</span>';
        }
        var csDisplay = (cs > 0 ? '+' : '') + cs;
        var csClass = convictionClass(cs);
        return '<span class="conviction-badge ' + csClass + '">' + escapeHtml(csDisplay) + '</span>';
    }

    function rowDataAttrs(t) {
        function n(v) {
            if (v === null || v === undefined || v === '') return '';
            return String(v);
        }
        return (
            ' data-sort-line="' + n(t.sort_line) + '"' +
            ' data-sort-day="' + n(t.sort_day) + '"' +
            ' data-sort-day_site="' + n(t.sort_day_site) + '"' +
            ' data-sort-good="' + n(t.sort_good) + '"' +
            ' data-sort-mrt="' + n(t.sort_mrt) + '"' +
            ' data-sort-site="' + n(t.sort_site) + '"' +
            ' data-sort-line2="' + n(t.sort_line) + '"' +
            ' data-sort-conviction="' + n(t.sort_conviction) + '"' +
            ' data-lane="' + escapeHtml(t.lane || '') + '"'
        );
    }

    function renderRowApi(t) {
        var ml = formatMoneyline(t.moneyline);
        var logo = t.logo_path || ('/img/mlblogo/' + t.team_id + '.png');
        var middle = t.game_number_record || '';

        return (
            '<div class="nba-container18 mlb2026-board-row"' + rowDataAttrs(t) + '>' +
                '<div class="nba-container19">' +
                    laneDot(t.lane) +
                    '<img alt="' + escapeHtml(t.team_id) + '" src="' + escapeHtml(logo) + '" ' +
                        'class="nba-image1 image-left" ' +
                        'onerror="this.src=\'/img/logos/mlb.png\'">' +
                    '<span class="team-name team-name-custom-font-size desktop">' +
                        escapeHtml(t.team_name || t.team_id) +
                    '</span>' +
                '</div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(ml) + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(t.day_record || '') + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(t.day_site_record || '') + '</h1></div>' +
                '<div class="nba-container24"><h1 class="nba-text052">' + middle + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(t.series_mrt_display || '') + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(t.series_site_record || '') + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(ml) + '</h1></div>' +
                '<div class="nba-container19 dupimage">' + renderLastColHtml(t) + '</div>' +
            '</div>'
        );
    }

    function renderLeague(league, teams) {
        var header = document.querySelector('.mlb2026-board-head[data-league="' + league + '"]');
        var body = document.getElementById('mlb-' + league + '-rows');
        if (!body) return;

        if (!teams || !teams.length) {
            body.innerHTML = '';
            if (header) header.style.display = 'none';
            return;
        }

        if (header) header.style.display = '';
        body.innerHTML = teams.map(renderRowApi).join('');
        applyDefaultConvictionSort(league);
    }

    function renderMainBoard(mb) {
        if (!mb) return;
        renderLeague('nl', mb.nl || []);
        renderLeague('al', mb.al || []);
    }

    function parseSortCell(row, key) {
        var v = row.getAttribute('data-sort-' + key);
        if (v === null || v === '' || v === 'undefined') return null;
        var n = parseFloat(v);
        return isNaN(n) ? null : n;
    }

    function applyDefaultConvictionSort(league) {
        sortLeagueRows(league, 'conviction', 'desc', false);
        var head = document.querySelector('.mlb2026-board-head[data-league="' + league + '"]');
        if (!head) return;
        head.querySelectorAll('.mlb2026-th-sortable').forEach(function (th) {
            th.classList.remove('sorted-asc', 'sorted-desc');
        });
        var th = head.querySelector('.mlb2026-th-sortable[data-sort="conviction"]');
        if (th) th.classList.add('sorted-desc');
    }

    function sortLeagueRows(league, key, dir, updateHeaderClasses) {
        var body = document.getElementById('mlb-' + league + '-rows');
        if (!body) return;
        var rows = Array.from(body.querySelectorAll('.mlb2026-board-row'));
        var mult = dir === 'asc' ? 1 : -1;
        rows.sort(function (a, b) {
            var av = parseSortCell(a, key);
            var bv = parseSortCell(b, key);
            if (av === null && bv === null) return 0;
            if (av === null) return 1;
            if (bv === null) return -1;
            if (av === bv) return 0;
            return av < bv ? -mult : mult;
        });
        rows.forEach(function (r) { body.appendChild(r); });

        if (updateHeaderClasses) {
            var head = document.querySelector('.mlb2026-board-head[data-league="' + league + '"]');
            if (head) {
                head.querySelectorAll('.mlb2026-th-sortable').forEach(function (th) {
                    th.classList.remove('sorted-asc', 'sorted-desc');
                });
                var active = head.querySelector('.mlb2026-th-sortable[data-sort="' + key + '"]');
                if (active) {
                    active.classList.add(dir === 'asc' ? 'sorted-asc' : 'sorted-desc');
                }
            }
        }
    }

    function bindBoardSortDelegation() {
        document.querySelectorAll('.mlb2026-board-head').forEach(function (head) {
            head.addEventListener('click', function (e) {
                var th = e.target.closest('.mlb2026-th-sortable[data-sort]');
                if (!th || !head.contains(th)) return;
                var league = head.getAttribute('data-league');
                if (!league) return;
                var key = th.getAttribute('data-sort');
                if (!key) return;
                var nextDir = 'asc';
                if (th.classList.contains('sorted-asc')) {
                    nextDir = 'desc';
                } else if (th.classList.contains('sorted-desc')) {
                    nextDir = 'asc';
                }
                sortLeagueRows(league, key, nextDir, true);
            });
        });
    }

    function updateChromeFromData(data) {
        if (data.date_label && dateLabelEl) {
            dateLabelEl.textContent = data.date_label;
        }
        if (data.toggle_label && dayToggleEl) {
            dayToggleEl.textContent = data.toggle_label;
        }
    }

    function snapshotQuery() {
        return snapshotUrl + '?date=' + encodeURIComponent(currentViewDate);
    }

    function pollQuery() {
        return pollUrl + '?last_ts=' + lastTimestamp + '&date=' + encodeURIComponent(currentViewDate);
    }

    function setUrlForView(ymd) {
        var u = new URL(window.location.href);
        if (ymd === calendarToday) {
            u.searchParams.delete('date');
        } else {
            u.searchParams.set('date', ymd);
        }
        history.pushState({ mlb2minsView: ymd }, '', u);
    }

    function parseViewFromUrl() {
        var p = new URL(window.location.href).searchParams.get('date');
        if (p === calendarYesterday || p === 'yesterday') {
            return calendarYesterday;
        }
        return calendarToday;
    }

    async function fetchSnapshot() {
        try {
            var res = await fetch(snapshotQuery(), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!res.ok) return;
            var data = await res.json();
            if (data.view_date) {
                currentViewDate = data.view_date;
            }
            if (data.main_board) {
                renderMainBoard(data.main_board);
            }
            updateChromeFromData(data);
            if (isViewingToday()) {
                setStatus('Live — lines synced ' + new Date().toLocaleTimeString());
            } else {
                setStatus('Showing ' + (data.date_label || currentViewDate) + ' (snapshot). Tap Today for live board.');
            }
        } catch (err) {
            console.error('[mlb2mins] snapshot error:', err);
        }
    }

    async function pollLoop() {
        while (true) {
            if (!isViewingToday()) {
                await sleep(12000);
                continue;
            }
            try {
                setStatus('Live — last update ' + new Date().toLocaleTimeString());
                var res = await fetch(pollQuery(), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });

                if (!res.ok) throw new Error('poll HTTP ' + res.status);

                var data = await res.json();
                if (data.main_board) {
                    lastTimestamp = data.timestamp || Math.floor(Date.now() / 1000);
                    renderMainBoard(data.main_board);
                }
            } catch (err) {
                console.error('[mlb2mins] poll error:', err);
                setStatus('Reconnecting…');
                await sleep(5000);
            }
        }
    }

    function startSnapshotTimer() {
        setInterval(fetchSnapshot, snapshotMs);
    }

    function applyView(ymd) {
        lastTimestamp = 0;
        currentViewDate = ymd;
        setUrlForView(ymd);
        fetchSnapshot();
    }

    function onDayToggle(e) {
        e.preventDefault();
        var next = isViewingToday() ? calendarYesterday : calendarToday;
        applyView(next);
    }

    if (dayToggleEl) {
        dayToggleEl.addEventListener('click', onDayToggle);
    }

    window.addEventListener('popstate', function () {
        var v = parseViewFromUrl();
        if (v !== currentViewDate) {
            lastTimestamp = 0;
            currentViewDate = v;
            fetchSnapshot();
        }
    });

    function boot() {
        bindBoardSortDelegation();
        if (!isViewingToday()) {
            fetchSnapshot();
        }
        pollLoop();
        startSnapshotTimer();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
