/**
 * NFL Touchdown — admin Backpage Data (year-scoped, Axios + toast).
 * Config: window.NFL_BACKPAGE_ADMIN
 */
(function () {
  var cfg = window.NFL_BACKPAGE_ADMIN || {};
  var year = Number(cfg.defaultYear || new Date().getFullYear());
  var fieldIds = {
    last_week_home: 'bp_last_week_home',
    ytd_home: 'bp_ytd_home',
    last_week_hfs: 'bp_last_week_hfs',
    ytd_home_favs: 'bp_ytd_home_favs',
    last_week_dogs: 'bp_last_week_dogs',
    ytd_dogs: 'bp_ytd_dogs',
    last_week_hds: 'bp_last_week_hds',
    ytd_home_dogs: 'bp_ytd_home_dogs',
    last_week_sufl: 'bp_last_week_sufl',
    ytd_su_fav_loss: 'bp_ytd_su_fav_loss',
    last_week_sudw: 'bp_last_week_sudw',
    ytd_su_dog_win: 'bp_ytd_su_dog_win',
  };

  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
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

  function displayVal(v) {
    v = String(v == null ? '' : v).trim();
    if (v === '' || v === '—') return '';
    return v;
  }

  function fillYears(years, selected) {
    var sel = document.getElementById('bpYearSelect');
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
  }

  function fillFields(fields) {
    fields = fields || {};
    Object.keys(fieldIds).forEach(function (key) {
      var el = document.getElementById(fieldIds[key]);
      if (el) el.value = displayVal(fields[key]);
    });
  }

  function collectFields() {
    var out = {};
    Object.keys(fieldIds).forEach(function (key) {
      var el = document.getElementById(fieldIds[key]);
      out[key] = el ? String(el.value || '').trim() : '';
    });
    return out;
  }

  function applyPayload(data) {
    if (!data) return;
    year = Number(data.year || year);
    fillYears(data.years || [year], year);
    fillFields(data.fields || {});
    var label = document.getElementById('bpYearLabel');
    if (label) label.textContent = String(year);
  }

  function load() {
    if (!ensureAxios() || !cfg.getUrl) return;
    var sel = document.getElementById('bpYearSelect');
    if (sel && sel.value) year = Number(sel.value) || year;

    window.axios
      .get(cfg.getUrl, { params: { year: year } })
      .then(function (res) {
        var body = res.data || {};
        if (!(body.status || body.success) || !body.data) {
          toast('error', body.message || 'Failed to load backpage.');
          return;
        }
        applyPayload(body.data);
      })
      .catch(function () {
        toast('error', 'Failed to load backpage.');
      });
  }

  function save(e) {
    if (e && e.preventDefault) e.preventDefault();
    if (!ensureAxios() || !cfg.saveUrl) return;
    var btn = document.getElementById('bpSaveBtn');
    if (btn) btn.disabled = true;

    window.axios
      .post(cfg.saveUrl, {
        year: year,
        backpage_data: collectFields(),
      })
      .then(function (res) {
        var body = res.data || {};
        if (body.status || body.success) {
          toast('success', body.message || 'Backpage data saved.');
          if (body.data) applyPayload(body.data);
        } else {
          toast('error', body.message || 'Failed to save backpage.');
        }
      })
      .catch(function (err) {
        var msg =
          (err.response && err.response.data && err.response.data.message) ||
          'Failed to save backpage.';
        toast('error', msg);
      })
      .finally(function () {
        if (btn) btn.disabled = false;
      });
  }

  function addYear() {
    if (!ensureAxios() || !cfg.ensureYearUrl) return;
    var input = document.getElementById('bpAddYearInput');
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
    var form = document.getElementById('backpageDataForm');
    if (form) form.addEventListener('submit', save);

    var sel = document.getElementById('bpYearSelect');
    if (sel) {
      sel.addEventListener('change', function () {
        year = Number(sel.value) || year;
        load();
      });
    }

    var addBtn = document.getElementById('bpAddYearBtn');
    if (addBtn) addBtn.addEventListener('click', addYear);

    var tab = document.getElementById('backpage-tab');
    if (tab) {
      tab.addEventListener('click', load);
      tab.addEventListener('shown.bs.tab', load);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bind);
  } else {
    bind();
  }

  window.NflBackpageAdmin = { load: load, save: save, addYear: addYear };
})();
