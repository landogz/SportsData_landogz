(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3600 : 2400,
    });
  }

  function esc(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function init() {
    var root = document.getElementById('csb-root');
    if (!root) return;
    if (typeof axios === 'undefined') {
      toast('error', 'Axios failed to load');
      return;
    }

    var cfg = window.CbbScheduleBuilderConfig || {};
    var csrf = cfg.csrfToken || root.getAttribute('data-csrf') || '';
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';

    var previewUrl = cfg.previewUrl || root.getAttribute('data-preview-url');
    var exportUrl = cfg.exportUrl || root.getAttribute('data-export-url');
    var defaults = cfg.defaultConferences || [];

    var fileInput = document.getElementById('csbFiles');
    var fillEspn = document.getElementById('csbFillEspn');
    var withOdds = document.getElementById('csbWithOdds');
    var useRange = document.getElementById('csbUseRange');
    var dateInput = document.getElementById('csbDate');
    var dateFrom = document.getElementById('csbDateFrom');
    var dateTo = document.getElementById('csbDateTo');
    var espnPane = document.getElementById('csbEspnPane');
    var uploadPane = document.getElementById('csbUploadPane');
    var previewBtn = document.getElementById('csbPreviewBtn');
    var exportBtn = document.getElementById('csbExportBtn');
    var resetBtn = document.getElementById('csbResetConfBtn');
    var selectAllBtn = document.getElementById('csbSelectAllConf');
    var clearBtn = document.getElementById('csbClearConf');
    var chips = document.getElementById('csbChips');
    var tbody = document.querySelector('#csbTable tbody');
    var emptyEl = document.getElementById('csbEmpty');
    var cardsEl = document.getElementById('csbCards');
    var tableWrap = document.getElementById('csbTableWrap');
    var previewCount = document.getElementById('csbPreviewCount');
    var scrollHint = document.getElementById('csbScrollHint');
    var emptyPreviewBtn = document.getElementById('csbEmptyPreviewBtn');
    var previewCard = document.getElementById('csbPreviewCard');
    var previewBtnLabel = previewBtn ? previewBtn.textContent : 'Preview';
    var hasPreviewRows = false;

    function currentSource() {
      var el = document.querySelector('input[name="csbSource"]:checked');
      return el ? el.value : 'espn';
    }

    function currentSport() {
      var el = document.querySelector('input[name="csbSport"]:checked');
      if (!el) {
        el = document.querySelector('input[name="csbSport"][value="cbb"]');
        if (el) el.checked = true;
      }
      return el ? el.value : 'cbb';
    }

    function sportMeta(id) {
      var list = cfg.sports || [];
      for (var i = 0; i < list.length; i++) {
        if (list[i] && list[i].id === id) return list[i];
      }
      return { id: id, season_start: cfg.seasonStart };
    }

    function uploadHint(sport) {
      if (sport === 'nba') {
        return 'Upload NBA logs CSV (<strong>Team, Foe, Date, TScore, FScore, SU, ATS, OULINE, OUATS, RVNG</strong>) or a builder export. Fill gaps from ESPN needs Date and works on files with 3 unique dates or fewer.';
      }
      if (sport === 'cfb') {
        return 'Upload CFB schedule TXT (<strong>Team Foe Site Site SU TScore FScore Line OULine Site</strong>). The sample has no Date, so ESPN fill needs dates in the file.';
      }
      if (sport === 'nfl') {
        return 'Upload NFL schedule TXT (<strong>Team Foe Site RVNG Date SU TScore FScore</strong>) or a builder export with Line and OULine.';
      }
      return '<strong>Build from ESPN</strong> (no hand-typing) for one day or season start→current, or upload Marc CB-NEW / Diana MSG. Export keeps <strong>Date</strong>, <strong>Key</strong>, Line, OU, scores. Conferences default to <strong>all</strong>.';
    }

    function syncSourceUi() {
      var sport = currentSport();
      var src = currentSource();
      var confCard = document.getElementById('csbConfCard');
      var formatWrap = document.getElementById('csbFormat35Wrap');
      var format35 = document.getElementById('csbFormat35');
      var hint = document.getElementById('csbHint');
      if (confCard) confCard.hidden = sport !== 'cbb';
      if (formatWrap) formatWrap.hidden = sport !== 'cbb';
      if (sport !== 'cbb' && format35) format35.checked = false;
      if (espnPane) espnPane.hidden = src !== 'espn';
      if (uploadPane) uploadPane.hidden = src !== 'upload';
      document.querySelectorAll('.csb-mode label').forEach(function (lab) {
        var input = lab.querySelector('input[type="radio"]');
        lab.classList.toggle('is-active', !!(input && input.checked));
      });
      if (hint) {
        hint.innerHTML =
          src === 'upload'
            ? uploadHint(sport)
            : sport === 'cbb'
              ? uploadHint('cbb')
              : '<strong>Build from ESPN</strong> for ' +
                sport.toUpperCase() +
                '. Export keeps Line, OU, and finals in this sport’s sample columns.';
      }
    }

    document.querySelectorAll('input[name="csbSource"]').forEach(function (el) {
      el.addEventListener('change', syncSourceUi);
    });
    document.querySelectorAll('input[name="csbSport"]').forEach(function (el) {
      el.addEventListener('change', function () {
        var meta = sportMeta(currentSport());
        if (dateFrom && meta.season_start) dateFrom.value = meta.season_start;
        hasPreviewRows = false;
        setPreviewCount(0);
        setPreviewPanels('empty');
        if (chips) chips.innerHTML = '';
        syncExportEnabled();
        syncSourceUi();
      });
    });
    syncSourceUi();

    function selectedConferences() {
      return Array.prototype.slice
        .call(document.querySelectorAll('.csb-conf-cb:checked'))
        .map(function (el) {
          return el.value;
        });
    }

    function setConferences(list) {
      var set = {};
      (list || []).forEach(function (c) {
        set[c] = true;
      });
      document.querySelectorAll('.csb-conf-cb').forEach(function (el) {
        el.checked = !!set[el.value];
      });
    }

    function buildFormData() {
      var fd = new FormData();
      var sport = currentSport();
      var src = currentSource();
      fd.append('sport', sport);
      fd.append('source', src);
      var format35 = document.getElementById('csbFormat35');
      fd.append('format_35', sport === 'cbb' && format35 && format35.checked ? '1' : '0');

      if (sport === 'cbb') {
        selectedConferences().forEach(function (c) {
          fd.append('conferences[]', c);
        });
      }

      if (src === 'espn') {
        fd.append('with_odds', withOdds && withOdds.checked ? '1' : '0');
        fd.append('fill_espn', '0');
        if (useRange && useRange.checked) {
          if (!dateFrom || !dateFrom.value || !dateTo || !dateTo.value) {
            throw new Error('Pick range from / to dates');
          }
          var maxDays = cfg.maxRangeDaysWithOdds || 3;
          var spanDays = Math.abs(new Date(dateTo.value) - new Date(dateFrom.value)) / 86400000 + 1;
          if (withOdds && withOdds.checked && spanDays > maxDays) {
            throw new Error('ESPN lines are limited to ' + maxDays + ' days per request. Shorten the range or untick Include ESPN lines.');
          }
          fd.append('date_from', dateFrom.value);
          fd.append('date_to', dateTo.value);
        } else {
          if (!dateInput || !dateInput.value) {
            throw new Error('Pick a single day');
          }
          fd.append('date', dateInput.value);
        }
        return fd;
      }

      var files = fileInput && fileInput.files ? fileInput.files : [];
      if (!files.length) {
        throw new Error('Choose at least one file');
      }
      for (var i = 0; i < files.length; i++) {
        fd.append('files[]', files[i]);
      }
      fd.append('fill_espn', fillEspn && fillEspn.checked ? '1' : '0');
      return fd;
    }

    function exportFilenameFallback() {
      var src = currentSource();
      var prefix = currentSport().toUpperCase();
      if (src === 'espn') {
        if (useRange && useRange.checked) {
          return prefix + '_schedules.zip';
        }
        var d = dateInput && dateInput.value ? dateInput.value.replace(/-/g, '') : '';
        if (currentSport() === 'nba') {
          return d ? 'NBA_' + d + '_logs.csv' : 'nba_logs.csv';
        }
        return d ? prefix + '_' + d + '_schedule.txt' : prefix.toLowerCase() + '_schedule_export.txt';
      }
      var files = fileInput && fileInput.files ? fileInput.files : [];
      if (!files.length) return 'cbb_schedule_export.txt';
      function stem(name) {
        var base = String(name || 'import').replace(/\.[^.]+$/, '');
        base = base.replace(/[^A-Za-z0-9._-]+/g, '_').replace(/^[._-]+|[._-]+$/g, '');
        return base || 'import';
      }
      var ext = currentSport() === 'nba' ? '.csv' : '.txt';
      if (files.length === 1) return stem(files[0].name) + '_schedule' + ext;
      return stem(files[0].name) + '_plus' + (files.length - 1) + '_schedule' + ext;
    }

    function filenameFromContentDisposition(header) {
      if (!header) return '';
      var m = /filename\*=UTF-8''([^;]+)|filename="([^"]+)"|filename=([^;]+)/i.exec(header);
      if (!m) return '';
      var raw = m[1] || m[2] || m[3] || '';
      try {
        return decodeURIComponent(raw.trim());
      } catch (e) {
        return raw.trim();
      }
    }

    function renderChips(counts, meta) {
      if (!chips) return;
      counts = counts || {};
      meta = meta || {};
      var modeBit = meta.mode
        ? '<span class="csb-chip">Mode <strong>' + esc(meta.mode) + '</strong></span>'
        : '';
      chips.innerHTML =
        modeBit +
        '<span class="csb-chip">Total <strong>' +
        esc(counts.total || 0) +
        '</strong></span>' +
        '<span class="csb-chip">Scored <strong>' +
        esc(counts.scored || 0) +
        '</strong></span>' +
        '<span class="csb-chip">ESPN <strong>' +
        esc(counts.espn_filled || 0) +
        '</strong></span>' +
        '<span class="csb-chip">Unscored <strong>' +
        esc(counts.unscored || 0) +
        '</strong></span>' +
        '<span class="csb-chip">Missing date <strong>' +
        esc(counts.missing_date || 0) +
        '</strong></span>';
    }

    function skelCell(cls) {
      return '<td><span class="csb-skel ' + (cls || '') + '" aria-hidden="true"></span></td>';
    }

    function setPreviewCount(n) {
      if (previewCount) {
        previewCount.innerHTML = 'Rows <strong>' + esc(n || 0) + '</strong>';
      }
      if (scrollHint) scrollHint.hidden = !(n > 0);
    }

    function setPreviewPanels(mode) {
      // mode: empty | loading | rows | error
      var showEmpty = mode === 'empty' || mode === 'error';
      var showData = mode === 'loading' || mode === 'rows';
      if (emptyEl) {
        emptyEl.hidden = !showEmpty;
        if (mode === 'empty') {
          emptyEl.setAttribute('role', 'status');
          emptyEl.innerHTML =
            '<h3>No schedule yet</h3>' +
            '<p>Pick ESPN day or range (or upload files), leave conferences on all, then tap Preview. Download stays off until rows load.</p>' +
            '<button type="button" class="csb-btn csb-btn-primary" id="csbEmptyPreviewBtn">Run Preview</button>';
          bindEmptyPreviewBtn();
        } else if (mode === 'error') {
          emptyEl.setAttribute('role', 'alert');
          emptyEl.innerHTML =
            '<h3>Preview failed</h3>' +
            '<p id="csbEmptyErrorMsg">Check dates, files, or conference filter, then try again.</p>' +
            '<button type="button" class="csb-btn csb-btn-primary" id="csbEmptyPreviewBtn">Retry Preview</button>';
          bindEmptyPreviewBtn();
        } else {
          emptyEl.setAttribute('role', 'status');
        }
      }
      if (tableWrap) tableWrap.hidden = !showData;
      if (cardsEl && mode !== 'rows' && mode !== 'loading') {
        cardsEl.hidden = true;
        cardsEl.innerHTML = '';
      }
    }

    function srcClass(src) {
      var s = String(src || '').toLowerCase();
      if (s.indexOf('espn') !== -1) return 'csb-src-espn';
      if (s.indexOf('upload') !== -1 || s.indexOf('file') !== -1 || s.indexOf('marc') !== -1 || s.indexOf('diana') !== -1) {
        return 'csb-src-upload';
      }
      if (s.indexOf('mix') !== -1) return 'csb-src-mixed';
      return 'csb-src-other';
    }

    function srcBadge(src) {
      var label = src || '—';
      return (
        '<span class="csb-src ' +
        srcClass(src) +
        '">' +
        esc(label) +
        '</span>'
      );
    }

    function showPreviewSkeleton() {
      hasPreviewRows = false;
      setPreviewCount(0);
      setPreviewPanels('loading');
      if (chips) {
        chips.innerHTML =
          '<span class="csb-chip-skel" aria-hidden="true"></span>'.repeat(5);
      }
      if (cardsEl) {
        cardsEl.hidden = false;
        cardsEl.innerHTML = Array(4)
          .fill(0)
          .map(function () {
            return (
              '<div class="csb-card-row" aria-hidden="true">' +
              '<span class="csb-skel csb-skel-lg csb-skel-block" aria-hidden="true"></span>' +
              '<span class="csb-skel csb-skel-full" aria-hidden="true"></span>' +
              '</div>'
            );
          })
          .join('');
      }
      if (!tbody) return;
      var rowHtml =
        '<tr class="csb-skel-row" aria-hidden="true">' +
        skelCell('csb-skel-sm') +
        skelCell('csb-skel-lg') +
        skelCell('csb-skel-lg') +
        skelCell('csb-skel-sm') +
        skelCell('csb-skel-sm') +
        skelCell('csb-skel-sm') +
        skelCell('csb-skel-sm') +
        skelCell('csb-skel-sm') +
        skelCell('csb-skel-sm') +
        skelCell('csb-skel-sm') +
        skelCell('csb-skel-lg') +
        skelCell('csb-skel-sm') +
        '</tr>';
      tbody.innerHTML = rowHtml.repeat(8);
      tbody.setAttribute('aria-busy', 'true');
      if (tableWrap) tableWrap.setAttribute('aria-busy', 'true');
    }

    function renderMobileCards(rows) {
      if (!cardsEl) return;
      if (!rows || !rows.length) {
        cardsEl.hidden = true;
        cardsEl.innerHTML = '';
        return;
      }
      cardsEl.hidden = false;
      cardsEl.innerHTML = rows
        .map(function (r) {
          return (
            '<article class="csb-card-row">' +
            '<div class="csb-card-row-top">' +
            '<div class="csb-card-matchup">' +
            esc(r.Team) +
            ' <span>vs</span> ' +
            esc(r.Foe) +
            '</div>' +
            srcBadge(r.source) +
            '</div>' +
            '<dl class="csb-card-grid">' +
            '<div><dt>Date</dt><dd>' +
            esc(r.Date || '—') +
            '</dd></div>' +
            '<div><dt>Site</dt><dd>' +
            esc(r.Site || '—') +
            '</dd></div>' +
            '<div><dt>Line</dt><dd class="csb-num">' +
            esc(r.Line || '—') +
            '</dd></div>' +
            '<div><dt>OU</dt><dd class="csb-num">' +
            esc(r.OULine || '—') +
            '</dd></div>' +
            '<div><dt>Score</dt><dd class="csb-num">' +
            esc(r.TScore || '—') +
            '–' +
            esc(r.FScore || '—') +
            '</dd></div>' +
            '<div><dt>Conf</dt><dd>' +
            esc(r.TConf || '—') +
            ' / ' +
            esc(r.FConf || '—') +
            '</dd></div>' +
            '<div class="csb-card-grid-span"><dt>Key</dt><dd class="csb-key">' +
            esc(r.Key || '—') +
            '</dd></div>' +
            '</dl>' +
            '</article>'
          );
        })
        .join('');
    }

    function renderRows(rows) {
      if (tbody) tbody.removeAttribute('aria-busy');
      if (tableWrap) tableWrap.removeAttribute('aria-busy');

      if (!rows || !rows.length) {
        hasPreviewRows = false;
        setPreviewCount(0);
        setPreviewPanels('empty');
        if (emptyEl) {
          emptyEl.innerHTML =
            '<h3>No rows matched</h3>' +
            '<p>Nothing for this day/range and conference filter. Widen dates or reset conferences to all, then Preview again.</p>' +
            '<button type="button" class="csb-btn csb-btn-primary" id="csbEmptyPreviewBtn">Run Preview</button>';
          bindEmptyPreviewBtn();
        }
        if (tbody) tbody.innerHTML = '';
        if (cardsEl) {
          cardsEl.hidden = true;
          cardsEl.innerHTML = '';
        }
        syncExportEnabled();
        return;
      }

      hasPreviewRows = true;
      setPreviewCount(rows.length);
      setPreviewPanels('rows');
      renderMobileCards(rows);

      if (tbody) {
        tbody.innerHTML = rows
          .map(function (r) {
            return (
              '<tr>' +
              '<td class="csb-num">' +
              esc(r.Date) +
              '</td>' +
              '<td>' +
              esc(r.Team) +
              '</td>' +
              '<td>' +
              esc(r.Foe) +
              '</td>' +
              '<td>' +
              esc(r.Site) +
              '</td>' +
              '<td class="csb-num">' +
              esc(r.Line) +
              '</td>' +
              '<td class="csb-num">' +
              esc(r.OULine) +
              '</td>' +
              '<td class="csb-num">' +
              esc(r.TScore) +
              '</td>' +
              '<td class="csb-num">' +
              esc(r.FScore) +
              '</td>' +
              '<td>' +
              esc(r.TConf) +
              '</td>' +
              '<td>' +
              esc(r.FConf) +
              '</td>' +
              '<td class="csb-key">' +
              esc(r.Key) +
              '</td>' +
              '<td>' +
              srcBadge(r.source) +
              '</td>' +
              '</tr>'
            );
          })
          .join('');
      }
      syncExportEnabled();
    }

    var exportBtnLabel = exportBtn ? exportBtn.textContent : 'Download';

    function syncExportEnabled() {
      if (!exportBtn) return;
      if (exportBtn.classList.contains('is-loading')) return;
      exportBtn.disabled = !hasPreviewRows;
      exportBtn.title = hasPreviewRows
        ? 'Download TSV / ZIP'
        : 'Run Preview first';
    }

    function setBusy(busy) {
      if (previewBtn) previewBtn.disabled = !!busy;
      if (emptyPreviewBtn) emptyPreviewBtn.disabled = !!busy;
      if (exportBtn) {
        if (busy) exportBtn.disabled = true;
        else syncExportEnabled();
      }
    }

    function setPreviewLoading(on) {
      if (!previewBtn) return;
      if (on) {
        previewBtn.classList.add('is-loading');
        previewBtn.setAttribute('aria-busy', 'true');
        previewBtn.textContent = 'Loading…';
      } else {
        previewBtn.classList.remove('is-loading');
        previewBtn.removeAttribute('aria-busy');
        previewBtn.textContent = previewBtnLabel;
      }
    }

    function setExportLoading(on) {
      if (!exportBtn) return;
      if (on) {
        exportBtn.classList.add('is-loading');
        exportBtn.setAttribute('aria-busy', 'true');
        exportBtn.textContent = 'Downloading…';
        exportBtn.disabled = true;
      } else {
        exportBtn.classList.remove('is-loading');
        exportBtn.removeAttribute('aria-busy');
        exportBtn.textContent = exportBtnLabel;
        syncExportEnabled();
      }
    }

    function runPreview() {
      var fd;
      try {
        fd = buildFormData();
      } catch (e) {
        toast('error', e.message || 'Missing input');
        return;
      }
      setBusy(true);
      setPreviewLoading(true);
      showPreviewSkeleton();
      axios
        .post(previewUrl, fd, {
          headers: { 'Content-Type': 'multipart/form-data' },
        })
        .then(function (res) {
          var data = (res.data && res.data.data) || {};
          renderRows(data.rows || []);
          renderChips(data.counts || {}, data);
          toast('success', res.data.message || 'Preview ready');
          if (previewCard && typeof previewCard.scrollIntoView === 'function') {
            var reduceMotion =
              window.matchMedia &&
              window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            previewCard.scrollIntoView({
              behavior: reduceMotion ? 'auto' : 'smooth',
              block: 'start',
            });
          }
        })
        .catch(function (err) {
          var msg =
            (err.response && err.response.data && err.response.data.message) ||
            err.message ||
            'Preview failed';
          hasPreviewRows = false;
          setPreviewCount(0);
          setPreviewPanels('error');
          var errMsg = document.getElementById('csbEmptyErrorMsg');
          if (errMsg) errMsg.textContent = msg;
          if (tbody) {
            tbody.removeAttribute('aria-busy');
            tbody.innerHTML = '';
          }
          if (tableWrap) tableWrap.removeAttribute('aria-busy');
          if (cardsEl) {
            cardsEl.hidden = true;
            cardsEl.innerHTML = '';
          }
          if (chips) chips.innerHTML = '';
          syncExportEnabled();
          toast('error', msg);
        })
        .finally(function () {
          setPreviewLoading(false);
          setBusy(false);
        });
    }

    function bindEmptyPreviewBtn() {
      emptyPreviewBtn = document.getElementById('csbEmptyPreviewBtn');
      if (emptyPreviewBtn) {
        emptyPreviewBtn.addEventListener('click', runPreview);
      }
    }

    if (previewBtn) {
      previewBtn.addEventListener('click', runPreview);
    }
    bindEmptyPreviewBtn();
    setPreviewPanels('empty');
    syncExportEnabled();

    if (exportBtn) {
      exportBtn.addEventListener('click', function () {
        var fd;
        try {
          fd = buildFormData();
        } catch (e) {
          toast('error', e.message || 'Missing input');
          return;
        }
        setBusy(true);
        setExportLoading(true);
        axios
          .post(exportUrl, fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
            responseType: 'blob',
          })
          .then(function (res) {
            var ct = (res.headers && res.headers['content-type']) || '';
            if (ct.indexOf('application/json') !== -1) {
              return res.data.text().then(function (t) {
                var j = JSON.parse(t);
                throw new Error(j.message || 'Export failed');
              });
            }
            var blob = new Blob([res.data], {
              type: ct || 'application/octet-stream',
            });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download =
              filenameFromContentDisposition(
                res.headers && res.headers['content-disposition']
              ) || exportFilenameFallback();
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
            toast('success', 'Download started');
          })
          .catch(function (err) {
            toast('error', err.message || 'Export failed');
          })
          .finally(function () {
            setExportLoading(false);
            setBusy(false);
          });
      });
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        setConferences(defaults);
        toast('success', 'Reset to all defaults');
      });
    }
    if (selectAllBtn) {
      selectAllBtn.addEventListener('click', function () {
        document.querySelectorAll('.csb-conf-cb').forEach(function (el) {
          el.checked = true;
        });
        toast('success', 'All conferences selected');
      });
    }
    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        document.querySelectorAll('.csb-conf-cb').forEach(function (el) {
          el.checked = false;
        });
        toast('success', 'Cleared (no conf filter)');
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
