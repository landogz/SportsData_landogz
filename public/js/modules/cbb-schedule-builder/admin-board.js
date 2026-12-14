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
    var previewBtn = document.getElementById('csbPreviewBtn');
    var exportBtn = document.getElementById('csbExportBtn');
    var resetBtn = document.getElementById('csbResetConfBtn');
    var chips = document.getElementById('csbChips');
    var tbody = document.querySelector('#csbTable tbody');

    function selectedConferences() {
      return Array.prototype.slice
        .call(document.querySelectorAll('.csb-conf-cb:checked'))
        .map(function (el) {
          return el.value;
        });
    }

    function buildFormData() {
      var fd = new FormData();
      var files = fileInput && fileInput.files ? fileInput.files : [];
      if (!files.length) {
        throw new Error('Choose at least one file');
      }
      for (var i = 0; i < files.length; i++) {
        fd.append('files[]', files[i]);
      }
      selectedConferences().forEach(function (c) {
        fd.append('conferences[]', c);
      });
      fd.append('fill_espn', fillEspn && fillEspn.checked ? '1' : '0');
      return fd;
    }

    function exportFilenameFromImports() {
      var files = fileInput && fileInput.files ? fileInput.files : [];
      if (!files.length) {
        return 'cbb_schedule_export.txt';
      }
      function stem(name) {
        var base = String(name || 'import').replace(/\.[^.]+$/, '');
        base = base.replace(/[^A-Za-z0-9._-]+/g, '_').replace(/^[._-]+|[._-]+$/g, '');
        return base || 'import';
      }
      if (files.length === 1) {
        return stem(files[0].name) + '_schedule.txt';
      }
      return stem(files[0].name) + '_plus' + (files.length - 1) + '_schedule.txt';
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

    function renderChips(counts) {
      if (!chips) return;
      counts = counts || {};
      chips.innerHTML =
        '<span class="csb-chip">Total <strong>' +
        esc(counts.total || 0) +
        '</strong></span>' +
        '<span class="csb-chip">Scored <strong>' +
        esc(counts.scored || 0) +
        '</strong></span>' +
        '<span class="csb-chip">ESPN-filled <strong>' +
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

    function showPreviewSkeleton() {
      if (chips) {
        chips.innerHTML =
          '<span class="csb-chip-skel" aria-hidden="true"></span>'.repeat(5);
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
    }

    function renderRows(rows) {
      if (!tbody) return;
      tbody.removeAttribute('aria-busy');
      if (!rows || !rows.length) {
        tbody.innerHTML =
          '<tr><td colspan="12" class="text-muted">No rows — check files / conference filter.</td></tr>';
        return;
      }
      tbody.innerHTML = rows
        .map(function (r) {
          return (
            '<tr>' +
            '<td>' +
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
            '<td>' +
            esc(r.Line) +
            '</td>' +
            '<td>' +
            esc(r.OULine) +
            '</td>' +
            '<td>' +
            esc(r.TScore) +
            '</td>' +
            '<td>' +
            esc(r.FScore) +
            '</td>' +
            '<td>' +
            esc(r.TConf) +
            '</td>' +
            '<td>' +
            esc(r.FConf) +
            '</td>' +
            '<td>' +
            esc(r.Key) +
            '</td>' +
            '<td>' +
            esc(r.source) +
            '</td>' +
            '</tr>'
          );
        })
        .join('');
    }

    var exportBtnLabel = exportBtn ? exportBtn.textContent : 'Download TSV';

    function setBusy(busy) {
      if (previewBtn) previewBtn.disabled = !!busy;
      if (exportBtn) exportBtn.disabled = !!busy;
    }

    function setExportLoading(on) {
      if (!exportBtn) return;
      if (on) {
        exportBtn.classList.add('is-loading');
        exportBtn.setAttribute('aria-busy', 'true');
        exportBtn.textContent = 'Downloading…';
      } else {
        exportBtn.classList.remove('is-loading');
        exportBtn.removeAttribute('aria-busy');
        exportBtn.textContent = exportBtnLabel;
      }
    }

    if (previewBtn) {
      previewBtn.addEventListener('click', function () {
        var fd;
        try {
          fd = buildFormData();
        } catch (e) {
          toast('error', e.message || 'Missing files');
          return;
        }
        setBusy(true);
        showPreviewSkeleton();
        axios
          .post(previewUrl, fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
          })
          .then(function (res) {
            var data = (res.data && res.data.data) || {};
            renderRows(data.rows || []);
            renderChips(data.counts || {});
            toast('success', res.data.message || 'Preview ready');
          })
          .catch(function (err) {
            var msg =
              (err.response && err.response.data && err.response.data.message) ||
              err.message ||
              'Preview failed';
            if (tbody) {
              tbody.removeAttribute('aria-busy');
              tbody.innerHTML =
                '<tr><td colspan="12" class="text-muted">Preview failed.</td></tr>';
            }
            if (chips) chips.innerHTML = '';
            toast('error', msg);
          })
          .finally(function () {
            setBusy(false);
          });
      });
    }

    if (exportBtn) {
      exportBtn.addEventListener('click', function () {
        var fd;
        try {
          fd = buildFormData();
        } catch (e) {
          toast('error', e.message || 'Missing files');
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
              type: 'text/tab-separated-values;charset=utf-8',
            });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download =
              filenameFromContentDisposition(
                res.headers && res.headers['content-disposition']
              ) || exportFilenameFromImports();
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
        var set = {};
        defaults.forEach(function (c) {
          set[c] = true;
        });
        document.querySelectorAll('.csb-conf-cb').forEach(function (el) {
          el.checked = !!set[el.value];
        });
        toast('success', 'Reset to 17 majors');
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
