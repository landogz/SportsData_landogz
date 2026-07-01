/**
 * Romper Room email preview bindings for /email-custom
 */
(function (window) {
  'use strict';

  const PANEL = '#emailFragmentRomperRoom';

  function bindText(inputId, selector, transformFn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const apply = () => {
      document.querySelectorAll(PANEL + ' ' + selector).forEach((el) => {
        const v = typeof transformFn === 'function' ? transformFn(input.value) : input.value;
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
          el.value = v;
        } else {
          el.innerHTML = v;
        }
      });
    };
    input.addEventListener('input', apply);
    apply();
  }

  function resultIconFor(val) {
    const r = String(val || '').toLowerCase();
    if (r === 'win') return '💰';
    if (r === 'loss') return '🗑';
    if (r === 'push') return '➖';
    if (r === 'rain' || r === 'rain1') return '🌧';
    return '⏳';
  }

  function applyFetchDataToRomper(first) {
    if (!first) return;
    const safe = (v) => (v === null || v === undefined) ? '' : String(v);
    const panel = document.querySelector(PANEL);
    if (!panel) return;

    const name = safe(first.EcapersName || first.capper_name || first.handicapper || first.name || first.expert);
    const par = safe(first.paw_price || first.par_price || first.paw || first.par || first.price);
    const streak = safe(first.streak || first.record || first.ytd);
    const photo = safe(first.maincapperimage || first.photo || first.avatar);
    const result = safe(first.result).toLowerCase();
    const odds = safe(first.odds || first.line || first.price);

    panel.querySelectorAll('.ec-marquee-name, .ec-live-marquee-name').forEach((el) => {
      if (name) el.textContent = name;
    });
    panel.querySelectorAll('.ec-marquee-record, .ec-live-marquee-record').forEach((el) => {
      if (streak) el.textContent = streak;
    });
    panel.querySelectorAll('.ec-marquee-par, .ec-live-marquee-par').forEach((el) => {
      if (par) {
        const val = par.trim().startsWith('$') ? par.trim() : '$' + par.trim();
        el.textContent = val;
      }
    });
    if (photo) {
      const filename = photo.split('/').pop();
      if (filename) {
        const localSrc = '/img/headshots/' + filename;
        panel.querySelectorAll('.ec-marquee-photo, .ec-live-marquee-photo').forEach((el) => {
          if (el && el.tagName === 'IMG') el.src = localSrc;
        });
      }
    }
    if (odds) {
      panel.querySelectorAll('.ec-live-marquee-odds').forEach((el) => { el.textContent = odds; });
    }
    if (result) {
      const icon = resultIconFor(result);
      panel.querySelectorAll('.ec-marquee-result-icon, .ec-live-marquee-result-icon').forEach((el) => {
        if (el.tagName === 'IMG' && result) {
          let img = '';
          if (result === 'win') img = 'money.png';
          else if (result === 'loss') img = 'trash.png';
          else if (result === 'rain' || result === 'rain1') img = 'rain.png';
          else if (result === 'push') img = 'push.png';
          if (img) el.src = '/img/adds/' + img;
        } else {
          el.textContent = icon;
        }
      });
    }
  }

  function applyCoreScore(sport, getSportDataUrl) {
    if (!sport || sport === 'alltime') return;
    fetch(getSportDataUrl + '?sport=' + encodeURIComponent(sport), {
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    })
      .then((r) => (r.ok ? r.json() : Promise.reject(r)))
      .then((resp) => {
        if (resp.status !== 200 || !resp.data) return;
        const d = resp.data;
        if (d.sport !== '4core') return;
        const winEl = document.getElementById('ec-rr-core-win');
        const lossEl = document.getElementById('ec-rr-core-loss');
        const profitEl = document.getElementById('ec-rr-core-profit');
        const dateEl = document.getElementById('ec-rr-core-date');
        if (winEl) winEl.textContent = d.win != null ? String(d.win) : '';
        if (lossEl) lossEl.textContent = d.loss != null ? String(d.loss) : '';
        if (profitEl) {
          profitEl.innerHTML = "Y'Day Profit<br>" + (d.profit != null ? String(d.profit) : '');
        }
        if (dateEl) dateEl.textContent = '4 Core 2026';
      })
      .catch(() => {});
  }

  function apply2MinsScore(sport, getSportDataUrl) {
    if (!sport || sport === 'alltime') return;
    fetch(getSportDataUrl + '?sport=' + encodeURIComponent(sport), {
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    })
      .then((r) => (r.ok ? r.json() : Promise.reject(r)))
      .then((resp) => {
        if (resp.status !== 200 || !resp.data) return;
        const d = resp.data;
        if (d.sport === '4core') return;
        const winEl = document.getElementById('ec-rr-minutes-win');
        const lossEl = document.getElementById('ec-rr-minutes-loss');
        const profitEl = document.getElementById('ec-rr-minutes-profit');
        const dateEl = document.getElementById('ec-rr-minutes-date');
        if (winEl) winEl.textContent = d.win != null ? String(d.win) : '';
        if (lossEl) lossEl.textContent = d.loss != null ? String(d.loss) : '';
        if (profitEl) {
          profitEl.innerHTML = "Y'Day Profit<br>" + (d.profit != null ? String(d.profit) : '');
        }
        if (dateEl && d.date) dateEl.textContent = '2 Mins Reports ' + d.date;
      })
      .catch(() => {});
  }

  function initRomperRoomPreview(options) {
    const getSportDataUrl = options.getSportDataUrl || '/get_sport_data';
    const alltimeUrl = options.alltimeUrl || '/alltime';

    bindText('ec-buzz-greeting', '.ec-buzz-greeting');
    bindText('ec-buzz-body', '.ec-buzz-body', (val) => {
      const escaped = val.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
      return escaped.split(/\n{2,}/).map((p) => '<p style="margin:0 0 8px;">' + p.replace(/\n/g, '<br>') + '</p>').join('');
    });

    bindText('ec-rr-marquee-headline', '.ec-live-marquee-headline');
    bindText('ec-rr-marquee-badge', '.ec-live-marquee-badge-text');
    bindText('ec-rr-marquee-odds', '.ec-live-marquee-odds');
    bindText('ec-rr-marquee-streak', '.ec-live-marquee-streak');
    bindText('ec-rr-marquee-trend', '.ec-live-marquee-trend');
    bindText('ec-rr-magic-label', '.ec-magic-marquee-label');
    bindText('ec-rr-magic-time', '.ec-magic-marquee-time');

    const heroInput = document.getElementById('ec-rr-marquee-hero-file');
    if (heroInput) {
      heroInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
          document.querySelectorAll(PANEL + ' .ec-live-marquee-hero').forEach((img) => {
            if (img && img.tagName === 'IMG') img.src = e.target.result;
          });
        };
        reader.readAsDataURL(file);
      });
    }

    const coreSelect = document.getElementById('ec-rr-core-format');
    if (coreSelect) {
      coreSelect.addEventListener('change', function () {
        if (this.value === 'alltime') {
          window.location.href = alltimeUrl;
          return;
        }
        applyCoreScore(this.value, getSportDataUrl);
      });
      applyCoreScore(coreSelect.value || '4core', getSportDataUrl);
    }

    const twoMinsSelect = document.getElementById('ec-rr-2mins-format');
    if (twoMinsSelect) {
      twoMinsSelect.addEventListener('change', function () {
        if (this.value === 'alltime') {
          window.location.href = alltimeUrl;
          return;
        }
        apply2MinsScore(this.value, getSportDataUrl);
      });
      apply2MinsScore(twoMinsSelect.value || '2mins', getSportDataUrl);
    }

    if (options.fetchDataUrl) {
      fetch(options.fetchDataUrl)
        .then((r) => (r.ok ? r.json() : Promise.reject(r)))
        .then((data) => {
          const first = Array.isArray(data) ? data[0] : (Array.isArray(data?.data) ? data.data[0] : data);
          applyFetchDataToRomper(first);
        })
        .catch(() => {});
    }
  }

  window.EmailRomperRoomPreview = {
    init: initRomperRoomPreview,
    applyFetchData: applyFetchDataToRomper,
  };
})(window);
