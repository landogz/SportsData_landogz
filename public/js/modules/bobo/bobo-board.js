(function () {
  'use strict';

  var config = window.BoboConfig || {};
  var sportsConfig = config.sports || {};
  var selectedSport = 'WNBA';
  var lastPayload = null;

  function toastSuccess(message) {
    if (window.toastr) {
      toastr.success(message);
      return;
    }
    if (window.Swal) {
      Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: message, showConfirmButton: false, timer: 2200 });
    }
  }

  function toastError(message) {
    if (window.toastr) {
      toastr.error(message);
      return;
    }
    if (window.Swal) {
      Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: message, showConfirmButton: false, timer: 2800 });
    }
  }

  function ymdFromOffset(offset) {
    var d = new Date();
    d.setHours(12, 0, 0, 0);
    d.setDate(d.getDate() + offset);
    var m = String(d.getMonth() + 1).padStart(2, '0');
    var day = String(d.getDate()).padStart(2, '0');
    return d.getFullYear() + '-' + m + '-' + day;
  }

  function marketLabel(key, marketCfg) {
    if (marketCfg && marketCfg.label) {
      if (key === 'pts') return 'Pts only';
      return marketCfg.label;
    }
    return key;
  }

  function renderMarkets(sport) {
    var wrap = document.getElementById('bobo-markets');
    if (!wrap) return;

    var sportCfg = sportsConfig[sport] || {};
    var markets = sportCfg.markets || {};
    var keys = Object.keys(markets);
    if (!keys.length) {
      wrap.innerHTML = '<div class="text-muted small">No markets for this sport.</div>';
      return;
    }

    var html = '';
    keys.forEach(function (key, index) {
      var cfg = markets[key] || {};
      var id = 'bobo-market-' + key;
      var checked = index === 0 ? ' checked' : '';
      html +=
        '<label class="bobo-check">' +
        '<input type="checkbox" class="bobo-market-input" id="' + id + '" value="' + key + '"' + checked + '>' +
        '<span>' + marketLabel(key, cfg) + '</span>' +
        '</label>';
    });
    wrap.innerHTML = html;
  }

  function selectedMarkets() {
    var markets = [];
    document.querySelectorAll('#bobo-markets .bobo-market-input:checked').forEach(function (el) {
      if (el.value) markets.push(el.value);
    });
    return markets;
  }

  function buildPayload() {
    var dateEl = document.getElementById('bobo-date');
    return {
      sport: selectedSport,
      date: dateEl ? dateEl.value : '',
      markets: selectedMarkets(),
    };
  }

  function setOutput(text) {
    var pre = document.getElementById('bobo-output');
    var empty = document.getElementById('bobo-empty');
    var copyBtn = document.getElementById('bobo-copy');
    var downloadBtn = document.getElementById('bobo-download');

    if (!pre || !empty) return;

    if (text) {
      pre.textContent = text;
      pre.classList.remove('d-none');
      empty.classList.remove('is-visible');
      if (copyBtn) copyBtn.disabled = false;
      if (downloadBtn) downloadBtn.disabled = false;
    } else {
      pre.textContent = '';
      pre.classList.add('d-none');
      empty.classList.add('is-visible');
      if (copyBtn) copyBtn.disabled = true;
      if (downloadBtn) downloadBtn.disabled = true;
    }
  }

  function setLoading(isLoading) {
    var btn = document.getElementById('bobo-generate');
    if (!btn) return;
    btn.disabled = isLoading;
    btn.innerHTML = isLoading
      ? '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Generating...'
      : '<i class="bi bi-play-fill me-1"></i>Generate Board';
  }

  function initSports() {
    var active = document.querySelector('#bobo-sport-group .bobo-sport-btn.active');
    if (active) {
      selectedSport = active.getAttribute('data-sport') || selectedSport;
    }
    renderMarkets(selectedSport);

    document.querySelectorAll('#bobo-sport-group .bobo-sport-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('#bobo-sport-group .bobo-sport-btn').forEach(function (b) {
          b.classList.remove('active');
        });
        btn.classList.add('active');
        selectedSport = btn.getAttribute('data-sport') || 'WNBA';
        renderMarkets(selectedSport);
      });
    });
  }

  function initQuickDates() {
    var dateEl = document.getElementById('bobo-date');
    document.querySelectorAll('.bobo-quick-date').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var offset = parseInt(btn.getAttribute('data-offset') || '0', 10);
        if (dateEl) dateEl.value = ymdFromOffset(offset);
        document.querySelectorAll('.bobo-quick-date').forEach(function (b) {
          b.classList.remove('active');
        });
        btn.classList.add('active');
      });
    });

    if (dateEl) {
      dateEl.addEventListener('change', function () {
        document.querySelectorAll('.bobo-quick-date').forEach(function (b) {
          b.classList.remove('active');
        });
      });
    }
  }

  function generate() {
    var payload = buildPayload();
    if (!payload.date) {
      toastError('Select a date.');
      return;
    }
    if (!payload.markets.length) {
      toastError('Select at least one market.');
      return;
    }

    setLoading(true);
    axios.post(config.generateUrl, payload, {
      headers: {
        'X-CSRF-TOKEN': config.csrfToken,
        Accept: 'application/json',
      },
    }).then(function (res) {
      var data = (res.data && res.data.data) || {};
      lastPayload = payload;
      setOutput(data.text || '');
      toastSuccess((res.data && res.data.message) || 'Board generated.');
    }).catch(function (err) {
      var msg = (err.response && err.response.data && err.response.data.message)
        || 'Unable to generate board.';
      toastError(msg);
    }).finally(function () {
      setLoading(false);
    });
  }

  function copyOutput() {
    var pre = document.getElementById('bobo-output');
    if (!pre || !pre.textContent) return;
    navigator.clipboard.writeText(pre.textContent).then(function () {
      toastSuccess('Copied to clipboard.');
    }).catch(function () {
      toastError('Copy failed.');
    });
  }

  function downloadOutput() {
    var payload = lastPayload || buildPayload();
    if (!payload.markets.length) {
      toastError('Generate a board first.');
      return;
    }

    axios.post(config.downloadUrl, payload, {
      headers: {
        'X-CSRF-TOKEN': config.csrfToken,
        Accept: 'application/json',
      },
      responseType: 'blob',
    }).then(function (res) {
      var blob = new Blob([res.data], { type: 'text/plain;charset=utf-8' });
      var url = window.URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = 'bobos-' + String(payload.sport || 'board').toLowerCase() + '-' + (payload.date || 'export') + '.txt';
      document.body.appendChild(a);
      a.click();
      a.remove();
      window.URL.revokeObjectURL(url);
      toastSuccess('Download started.');
    }).catch(function () {
      toastError('Download failed.');
    });
  }

  function init() {
    if (window.axios && config.csrfToken) {
      axios.defaults.headers.common['X-CSRF-TOKEN'] = config.csrfToken;
      axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    }
    if (window.toastr) {
      toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 2500,
      };
    }

    initSports();
    initQuickDates();

    var generateBtn = document.getElementById('bobo-generate');
    var copyBtn = document.getElementById('bobo-copy');
    var downloadBtn = document.getElementById('bobo-download');
    if (generateBtn) generateBtn.addEventListener('click', generate);
    if (copyBtn) copyBtn.addEventListener('click', copyOutput);
    if (downloadBtn) downloadBtn.addEventListener('click', downloadOutput);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
