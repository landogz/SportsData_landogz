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

    function renderLastColHtml(q) {
        var r = q.game_result;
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
        var cs = q.conviction_score != null ? q.conviction_score : 0;
        var csDisplay = (cs > 0 ? '+' : '') + cs;
        var csClass = convictionClass(cs);
        return '<span class="conviction-badge ' + csClass + '">' + escapeHtml(csDisplay) + '</span>';
    }

    function renderRow(q) {
        var ml = formatMoneyline(q.moneyline);
        var logo = q.logo_path || ('/img/mlblogo/' + q.team_id + '.png');

        return (
            '<div class="nba-container18">' +
                '<div class="nba-container19">' +
                    '<img alt="' + escapeHtml(q.team_id) + '" src="' + escapeHtml(logo) + '" ' +
                        'class="nba-image1 image-left" ' +
                        'onerror="this.src=\'/img/logos/mlb.png\'">' +
                    '<span class="team-name team-name-custom-font-size desktop">' +
                        escapeHtml(q.team_name || q.team_id) +
                    '</span>' +
                '</div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(ml) + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(q.day_record || '') + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(q.day_site_record || '') + '</h1></div>' +
                '<div class="nba-container24"><h1 class="nba-text052">' + (q.game_number_record || '') + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(q.series_mrt_record || '') + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(q.series_site_record || '') + '</h1></div>' +
                '<div class="nba-container20"><h1 class="nba-text044">' + escapeHtml(ml) + '</h1></div>' +
                '<div class="nba-container19 dupimage">' + renderLastColHtml(q) + '</div>' +
            '</div>'
        );
    }

    function renderSection(key, teams) {
        var header = document.getElementById('mlb-' + key + '-header');
        var body   = document.getElementById('mlb-' + key + '-rows');
        if (!body) return;

        if (!teams || !teams.length) {
            body.innerHTML = '';
            if (header) header.style.display = 'none';
            return;
        }

        if (header) header.style.display = '';
        body.innerHTML = teams.map(renderRow).join('');
    }

    function renderQualifiers(qualifiers) {
        ['good', 'bad', 'misc'].forEach(function (key) {
            renderSection(key, qualifiers[key] || []);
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
            if (data.qualifiers) {
                renderQualifiers(data.qualifiers);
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
                if (data.qualifiers) {
                    lastTimestamp = data.timestamp || Math.floor(Date.now() / 1000);
                    renderQualifiers(data.qualifiers);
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

