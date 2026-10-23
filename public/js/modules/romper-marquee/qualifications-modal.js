(function () {
  var WIN = '#1e9e5b';
  var LOSS = '#d64545';
  var chartInstance = null;
  var chartLoading = null;
  var state = { year: '', month: '' };

  function loadChartJs() {
    if (typeof Chart !== 'undefined') return Promise.resolve();
    if (chartLoading) return chartLoading;
    chartLoading = new Promise(function (resolve, reject) {
      var s = document.createElement('script');
      s.src = 'https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js';
      s.async = true;
      s.onload = function () { resolve(); };
      s.onerror = function () { chartLoading = null; reject(new Error('Chart.js failed')); };
      document.head.appendChild(s);
    });
    return chartLoading;
  }

  function setText(root, key, value) {
    var el = root.querySelector('[data-rm-kpi="' + key + '"]');
    if (!el) return;
    el.textContent = value == null ? '—' : String(value);
  }

  function applySignedClass(el, raw) {
    if (!el) return;
    el.classList.remove('is-pos', 'is-neg');
    if (typeof raw === 'number') {
      if (raw > 0) el.classList.add('is-pos');
      if (raw < 0) el.classList.add('is-neg');
    }
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function fillSelect(select, options, selected, allLabel) {
    if (!select) return;
    var html = '<option value="">' + escapeHtml(allLabel) + '</option>';
    (options || []).forEach(function (opt) {
      var value = String(opt.value);
      var label = opt.label != null ? opt.label : value;
      html += '<option value="' + escapeHtml(value) + '"' +
        (String(selected) === value ? ' selected' : '') + '>' +
        escapeHtml(label) + '</option>';
    });
    select.innerHTML = html;
  }

  function syncFilters(root, data) {
    var filters = (data && data.filters) || {};
    var yearSel = root.querySelector('[data-rm-filter-year]');
    var monthSel = root.querySelector('[data-rm-filter-month]');
    var years = (filters.years || []).map(function (y) {
      return { value: y, label: String(y) };
    });
    fillSelect(yearSel, years, state.year, 'All years');
    fillSelect(monthSel, filters.months || [], state.month, 'All months');
  }

  function renderMonths(grid, months) {
    if (!grid) return;
    if (!months || !months.length) {
      grid.innerHTML = '<p class="rm-dash-status">No spotlight records for this filter.</p>';
      return;
    }
    var shown = months.length > 12 ? months.slice(months.length - 12) : months;
    grid.innerHTML = shown.map(function (mo) {
      var winClass = mo.win ? 'is-win' : 'is-lose';
      var netClass = mo.win ? 'is-pos' : 'is-neg';
      return (
        '<div class="rm-dash-mo ' + winClass + '">' +
          '<div class="rm-dash-mo-name">' + escapeHtml(mo.name) + '</div>' +
          '<div class="rm-dash-mo-rec">' + escapeHtml(mo.rec) + '</div>' +
          '<div class="rm-dash-mo-net ' + netClass + '">' + escapeHtml(mo.net) + '</div>' +
        '</div>'
      );
    }).join('');
  }

  function renderDashboard(root, data) {
    var content = root.querySelector('[data-rm-dash-content]');
    var status = root.querySelector('[data-rm-dash-status]');
    var kpis = (data && data.kpis) || {};

    var recordLabel = root.querySelector('[data-rm-kpi-label="record"]');
    if (recordLabel) recordLabel.textContent = kpis.record_label || 'All-time record';

    setText(root, 'record', kpis.record);
    setText(root, 'win_rate', kpis.win_rate);
    setText(root, 'net_units', kpis.net_units);
    setText(root, 'total_picks', kpis.total_picks);
    setText(root, 'roi', kpis.roi);
    setText(root, 'risked_sub', kpis.risked_sub);
    setText(root, 'monthly_ledger', kpis.monthly_ledger);
    setText(root, 'monthly_ledger_sub', kpis.monthly_ledger_sub);
    setText(root, 'profit_days', kpis.profit_days);
    setText(root, 'profit_days_sub', kpis.profit_days_sub);
    setText(root, 'loss_days', kpis.loss_days);
    setText(root, 'loss_days_sub', kpis.loss_days_sub);
    setText(root, 'best_day', kpis.best_day);
    setText(root, 'best_day_sub', kpis.best_day_sub);
    setText(root, 'worst_day', kpis.worst_day);
    setText(root, 'worst_day_sub', kpis.worst_day_sub);

    applySignedClass(root.querySelector('[data-rm-kpi="net_units"]'), kpis.net_units_raw);
    applySignedClass(root.querySelector('[data-rm-kpi="roi"]'), kpis.roi_raw);
    applySignedClass(root.querySelector('[data-rm-kpi="loss_days"]'), parseInt(kpis.loss_days, 10) > 0 ? -1 : 0);
    applySignedClass(root.querySelector('[data-rm-kpi="best_day"]'), 1);
    applySignedClass(root.querySelector('[data-rm-kpi="worst_day"]'), -1);

    var chartLabel = root.querySelector('[data-rm-chart-label]');
    if (chartLabel && data.chart && data.chart.section_label) {
      chartLabel.textContent = data.chart.section_label;
    }

    syncFilters(root, data);
    renderMonths(root.querySelector('[data-rm-month-grid]'), data.months || []);

    if (status) status.hidden = true;
    if (content) content.hidden = false;

    ensureChart(data.chart || { labels: [], data: [] });
  }

  function barStyle(values) {
    var max = null;
    var min = null;
    values.forEach(function (v) {
      var n = Number(v) || 0;
      if (max === null || n > max) max = n;
      if (min === null || n < min) min = n;
    });
    return {
      backgroundColor: values.map(function (v) {
        var n = Number(v) || 0;
        if (max !== min && n === max) return '#0b7a3b';
        if (max !== min && n === min) return '#a32020';
        return n >= 0 ? WIN : LOSS;
      }),
      borderColor: values.map(function (v) {
        var n = Number(v) || 0;
        return max !== min && (n === max || n === min) ? '#0b2545' : 'transparent';
      }),
      borderWidth: values.map(function (v) {
        var n = Number(v) || 0;
        return max !== min && (n === max || n === min) ? 2 : 0;
      }),
    };
  }

  function ensureChart(chart) {
    var canvas = document.getElementById('rm-dash-bar-chart');
    if (!canvas || typeof Chart === 'undefined') return;

    var labels = chart.labels || [];
    var values = chart.data || [];
    var style = barStyle(values);

    if (chartInstance) {
      chartInstance.data.labels = labels;
      chartInstance.data.datasets[0].data = values;
      chartInstance.data.datasets[0].backgroundColor = style.backgroundColor;
      chartInstance.data.datasets[0].borderColor = style.borderColor;
      chartInstance.data.datasets[0].borderWidth = style.borderWidth;
      chartInstance.update();
      chartInstance.resize();
      return;
    }

    chartInstance = new Chart(canvas, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          data: values,
          backgroundColor: style.backgroundColor,
          borderColor: style.borderColor,
          borderWidth: style.borderWidth,
          borderRadius: 4,
          maxBarThickness: 20,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function (ctx) {
                return (ctx.raw >= 0 ? '+' : '') + ctx.raw + 'u';
              },
            },
          },
        },
        scales: {
          x: {
            ticks: {
              color: '#3a4658',
              font: { size: 12, family: 'Inter, system-ui, sans-serif' },
              maxRotation: 0,
              autoSkip: false,
              callback: function (value, index) {
                return index % 2 === 0 ? this.getLabelForValue(value) : '';
              },
            },
            grid: { display: false },
          },
          y: {
            min: -2000,
            max: 2000,
            ticks: {
              color: '#3a4658',
              font: { size: 11, family: 'Inter, system-ui, sans-serif' },
              callback: function (v) {
                return (v >= 0 ? '+' : '') + v + 'u';
              },
            },
            grid: {
              color: function (ctx) {
                return ctx.tick && ctx.tick.value === 0 ? '#0b2545' : 'rgba(11,37,69,.1)';
              },
              lineWidth: function (ctx) {
                return ctx.tick && ctx.tick.value === 0 ? 2 : 1;
              },
            },
          },
        },
      },
    });
  }

  function fetchData(apiUrl) {
    if (typeof axios === 'undefined') {
      return Promise.reject(new Error('Axios unavailable'));
    }
    var params = {};
    if (state.year) params.year = state.year;
    if (state.month) params.month = state.month;

    return axios.get(apiUrl, {
      params: params,
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    }).then(function (res) {
      if (!res.data || !res.data.status) {
        throw new Error((res.data && res.data.message) || 'Unable to load risk return');
      }
      return res.data.data;
    });
  }

  function init() {
    var panel = document.getElementById('rm-marquee-risk');
    if (!panel) return;

    var apiUrl = panel.getAttribute('data-rm-risk-api') || '/api/v1/romper-marquee/risk-return';
    var dashRoot = panel.querySelector('[data-rm-dash]');
    var yearSel = panel.querySelector('[data-rm-filter-year]');
    var monthSel = panel.querySelector('[data-rm-filter-month]');
    var resetBtn = panel.querySelector('[data-rm-filter-reset]');
    var scrollBtns = document.querySelectorAll('[data-rm-qual-open]');
    var loading = false;

    function setLoading(isLoading) {
      loading = isLoading;
      var status = panel.querySelector('[data-rm-dash-status]');
      var content = panel.querySelector('[data-rm-dash-content]');
      if (isLoading) {
        if (status) {
          status.hidden = false;
          status.textContent = 'Loading spotlight all-time…';
        }
        if (yearSel) yearSel.disabled = true;
        if (monthSel) monthSel.disabled = true;
        if (resetBtn) resetBtn.disabled = true;
      } else {
        if (yearSel) yearSel.disabled = false;
        if (monthSel) monthSel.disabled = false;
        if (resetBtn) resetBtn.disabled = false;
      }
      if (!isLoading && content && !content.hidden && status) {
        status.hidden = true;
      }
    }

    function load() {
      setLoading(true);
      return Promise.all([fetchData(apiUrl), loadChartJs()])
        .then(function (parts) {
          renderDashboard(dashRoot, parts[0]);
        })
        .catch(function () {
          var status = panel.querySelector('[data-rm-dash-status]');
          var content = panel.querySelector('[data-rm-dash-content]');
          if (status) {
            status.hidden = false;
            status.textContent = 'Unable to load spotlight all-time data.';
          }
          if (content) content.hidden = true;
        })
        .finally(function () {
          setLoading(false);
        });
    }

    function scrollToPanel(e) {
      if (e) e.preventDefault();
      panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
      try {
        panel.focus({ preventScroll: true });
      } catch (err) {
        /* ignore */
      }
    }

    if (yearSel) {
      yearSel.addEventListener('change', function () {
        if (loading) return;
        state.year = yearSel.value || '';
        state.month = '';
        load();
      });
    }

    if (monthSel) {
      monthSel.addEventListener('change', function () {
        if (loading) return;
        state.month = monthSel.value || '';
        load();
      });
    }

    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (loading) return;
        state.year = '';
        state.month = '';
        load();
      });
    }

    scrollBtns.forEach(function (btn) {
      btn.addEventListener('click', scrollToPanel);
    });

    if (!panel.hasAttribute('tabindex')) {
      panel.setAttribute('tabindex', '-1');
    }

    load();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
