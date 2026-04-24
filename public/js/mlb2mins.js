(function () {
    'use strict';

    var lastTimestamp = 0;
    var statusEl = document.getElementById('mlb-status');
    var pollUrl  = '/api/mlb/poll';
    var snapshotUrl = '/api/mlb/snapshot';
    var snapshotMs = 45000;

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

    function renderRow(q) {
        var ml = formatMoneyline(q.moneyline);
        var cs = q.conviction_score != null ? q.conviction_score : 0;
        var csDisplay = (cs > 0 ? '+' : '') + cs;
        var csClass = convictionClass(cs);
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
                '<div class="nba-container19 dupimage">' +
                    '<span class="conviction-badge ' + csClass + '">' + csDisplay + '</span>' +
                '</div>' +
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

    async function fetchSnapshot() {
        try {
            var res = await fetch(snapshotUrl, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!res.ok) return;
            var data = await res.json();
            if (data.qualifiers) {
                renderQualifiers(data.qualifiers);
                setStatus('Live — lines synced ' + new Date().toLocaleTimeString());
            }
        } catch (err) {
            console.error('[mlb2mins] snapshot error:', err);
        }
    }

    async function pollLoop() {
        while (true) {
            try {
                setStatus('Live — last update ' + new Date().toLocaleTimeString());
                var res = await fetch(pollUrl + '?last_ts=' + lastTimestamp, {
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

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            pollLoop();
            startSnapshotTimer();
        });
    } else {
        pollLoop();
        startSnapshotTimer();
    }
})();
