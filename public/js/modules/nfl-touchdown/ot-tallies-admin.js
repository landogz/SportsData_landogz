/**
 * NFL Touchdown — admin OT situational tallies (Axios + toast + year).
 * Config: window.NFL_OT_TALLIES_ADMIN = { year, getUrl, saveUrl, ensureYearUrl, csrfToken }
 */
(function () {
  var cfg = window.NFL_OT_TALLIES_ADMIN || {};
  var year = Number(cfg.year || new Date().getFullYear());
  var root = null;
  var loaded = false;

  function toast(icon, title) {
    if (typeof Swal === 'undefined') {
      return;
    }
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: 2800,
      timerProgressBar: true,
    });
  }

  function ensureAxios() {
    if (!window.axios) {
      toast('error', 'Axios is not loaded.');
      return false;
    }
    if (cfg.csrfToken) {
      window.axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrfToken;
    }
    window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    window.axios.defaults.headers.common['Accept'] = 'application/json';
    return true;
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function displayValue(val) {
    var v = String(val == null ? '' : val).trim();
    if (v === '' || v === '—') {
      return '';
    }
    return v;
  }

  function fillYears(years, selected) {
    var sel = document.getElementById('otYearSelect');
    if (!sel) return;
    years = Array.isArray(years) ? years.slice() : [];
    years.sort(function (a, b) {
      return a - b;
    });
    sel.innerHTML = '';
    years.forEach(function (y) {
      var opt = document.createElement('option');
      opt.value = String(y);
      opt.textContent = String(y);
      if (Number(y) === Number(selected)) opt.selected = true;
      sel.appendChild(opt);
    });
    year = Number(selected || year);
    var label = document.getElementById('otYearLabel');
    if (label) label.textContent = String(year);
  }

  function render(data) {
    if (!root) {
      return;
    }
    var situations = data.situations || {};
    var groups = data.groups || [];
    var records = data.records || {};
    var html = '';

    groups.forEach(function (teamGroup, groupIndex) {
      html +=
        '<div class="table-responsive mb-3' +
        (groupIndex > 0 ? ' mt-2' : '') +
        '">' +
        '<table class="table table-sm table-bordered text-center align-middle ot-tallies-admin-table">' +
        '<thead class="table-light"><tr>' +
        '<th class="text-start text-nowrap" style="min-width:7.5rem">SITUATION</th>';

      teamGroup.forEach(function (team) {
        html +=
          '<th class="text-nowrap" style="min-width:4.5rem;font-size:0.75rem">' +
          escapeHtml(team.label) +
          '</th>';
      });
      html += '</tr></thead><tbody>';

      Object.keys(situations).forEach(function (sitKey) {
        html +=
          '<tr><th class="text-start text-nowrap" style="font-size:0.8rem">' +
          escapeHtml(situations[sitKey]) +
          '</th>';
        teamGroup.forEach(function (team) {
          var val = displayValue((records[sitKey] || {})[team.key]);
          html +=
            '<td><input type="text" class="form-control form-control-sm text-center ot-tally-input" ' +
            'data-sit="' +
            escapeHtml(sitKey) +
            '" data-team="' +
            escapeHtml(team.key) +
            '" value="' +
            escapeHtml(val) +
            '" placeholder="—" maxlength="16" ' +
            'style="min-width:3.25rem;min-height:2.5rem;padding:0.25rem"></td>';
        });
        html += '</tr>';
      });

      html += '</tbody></table></div>';
    });

    root.innerHTML = html;
  }

  function collectRecords() {
    var records = {};
    if (!root) {
      return records;
    }
    root.querySelectorAll('.ot-tally-input').forEach(function (input) {
      var sit = input.getAttribute('data-sit');
      var team = input.getAttribute('data-team');
      if (!sit || !team) {
        return;
      }
      if (!records[sit]) {
        records[sit] = {};
      }
      records[sit][team] = String(input.value || '').trim();
    });
    return records;
  }

  function applyPayload(data) {
    if (!data) return;
    year = Number(data.year || year);
    fillYears(data.years || [year], year);
    render(data);
    loaded = true;
  }

  function load() {
    if (!ensureAxios() || !cfg.getUrl) {
      return;
    }
    root = document.getElementById('otTalliesGrid');
    if (!root) {
      return;
    }
    var sel = document.getElementById('otYearSelect');
    if (sel && sel.value) year = Number(sel.value) || year;

    root.innerHTML =
      '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';

    window.axios
      .get(cfg.getUrl, { params: { year: year } })
      .then(function (res) {
        var body = res.data || {};
        if (!body.status || !body.data) {
          toast('error', body.message || 'Failed to load OT tallies.');
          root.innerHTML = '<div class="alert alert-danger mb-0">Failed to load OT tallies.</div>';
          return;
        }
        applyPayload(body.data);
      })
      .catch(function () {
        toast('error', 'Failed to load OT tallies.');
        if (root) {
          root.innerHTML = '<div class="alert alert-danger mb-0">Failed to load OT tallies.</div>';
        }
      });
  }

  function save(e) {
    if (e && e.preventDefault) {
      e.preventDefault();
    }
    if (!ensureAxios() || !cfg.saveUrl) {
      return;
    }
    var btn = document.getElementById('otTalliesSaveBtn');
    if (btn) {
      btn.disabled = true;
    }

    window.axios
      .post(cfg.saveUrl, {
        year: year,
        records: collectRecords(),
      })
      .then(function (res) {
        var body = res.data || {};
        if (body.status) {
          toast('success', body.message || 'OT tallies saved.');
          if (body.data) {
            applyPayload(body.data);
          }
        } else {
          toast('error', body.message || 'Failed to save OT tallies.');
        }
      })
      .catch(function (err) {
        var msg =
          (err.response && err.response.data && err.response.data.message) ||
          'Failed to save OT tallies.';
        toast('error', msg);
      })
      .finally(function () {
        if (btn) {
          btn.disabled = false;
        }
      });
  }

  function addYear() {
    if (!ensureAxios() || !cfg.ensureYearUrl) return;
    var input = document.getElementById('otAddYearInput');
    var newYear = Number(input && input.value ? input.value : 0);
    if (!newYear || newYear < 2000 || newYear > 2100) {
      toast('error', 'Enter a valid year (2000–2100).');
      return;
    }

    window.axios
      .post(cfg.ensureYearUrl, { year: newYear })
      .then(function (res) {
        var body = res.data || {};
        if (!body.status || !body.data) {
          toast('error', body.message || 'Unable to add year.');
          return;
        }
        toast('success', body.message || 'Year ready.');
        if (input) input.value = '';
        applyPayload(body.data);
      })
      .catch(function (err) {
        var msg =
          (err.response && err.response.data && err.response.data.message) ||
          'Unable to add year.';
        toast('error', msg);
      });
  }

  function bind() {
    var tab = document.getElementById('ot-tallies-tab');
    if (tab) {
      tab.addEventListener('click', function () {
        load();
      });
      tab.addEventListener('shown.bs.tab', function () {
        load();
      });
    }

    var form = document.getElementById('otTalliesForm');
    if (form) {
      form.addEventListener('submit', save);
    }

    var reloadBtn = document.getElementById('otTalliesReloadBtn');
    if (reloadBtn) {
      reloadBtn.addEventListener('click', function () {
        loaded = false;
        load();
      });
    }

    var sel = document.getElementById('otYearSelect');
    if (sel) {
      sel.addEventListener('change', function () {
        year = Number(sel.value) || year;
        loaded = false;
        load();
      });
    }

    var addBtn = document.getElementById('otAddYearBtn');
    if (addBtn) addBtn.addEventListener('click', addYear);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bind);
  } else {
    bind();
  }

  window.NflOtTalliesAdmin = {
    load: load,
    save: save,
    addYear: addYear,
  };
})();
