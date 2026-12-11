(function () {
  'use strict';

  var root = document.getElementById('isc-checkout-root');
  if (!root) return;

  var state = {
    membership: root.getAttribute('data-prefill-membership') || '',
    package: root.getAttribute('data-prefill-package') || '',
    quote: null,
    paypalRendered: false,
    paypalButtons: null,
    lastUuid: null,
  };

  var FIELD_MAP = {
    membership_code: 'isc-step-plans',
    package_code: 'isc-step-plans',
    inmate_name: 'isc-inmate-name',
    inmate_number: 'isc-inmate-number',
    inmate_facility_id: 'isc-facility',
  };

  var csrf = document.querySelector('meta[name="csrf-token"]');
  if (window.axios) {
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';
    if (csrf) axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf.getAttribute('content');
  }

  function toast(icon, title) {
    if (window.Swal) {
      Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, showConfirmButton: false, timer: 3200 });
    }
  }

  function redirectLogin() {
    window.location.href = root.getAttribute('data-login-url') || '/login';
  }

  function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
    });
  }

  function updateProgress() {
    var hasPlan = !!(state.membership || state.package);
    var name = String((document.getElementById('isc-inmate-name') || {}).value || '').trim();
    var number = String((document.getElementById('isc-inmate-number') || {}).value || '').trim();
    var facility = String((document.getElementById('isc-facility') || {}).value || '').trim();
    var hasRecipient = !!(name || number || facility);

    document.querySelectorAll('[data-isc-step]').forEach(function (item) {
      var step = Number(item.getAttribute('data-isc-step'));
      item.classList.remove('is-current', 'is-done', 'is-ready');
      if (step === 1) {
        item.classList.add(hasPlan ? 'is-done' : 'is-current');
      } else if (step === 2) {
        if (!hasPlan) item.classList.add('is-ready');
        else if (hasRecipient) item.classList.add('is-done');
        else item.classList.add('is-current');
      } else if (step === 3) {
        if (hasPlan) item.classList.add(state.paypalRendered ? 'is-current' : 'is-ready');
      }
    });
  }

  function updateMobilePay(quote) {
    var bar = document.getElementById('isc-mobile-pay');
    var totalEl = document.getElementById('isc-mobile-total');
    if (!bar || !totalEl) return;
    var show = !!(quote && quote.total > 0) && !root.classList.contains('is-success');
    bar.hidden = !show;
    root.classList.toggle('has-mobile-pay', show);
    totalEl.textContent = show ? ('$' + Number(quote.total).toFixed(2)) : '—';
  }

  function clearErrorSummary() {
    var box = document.getElementById('isc-error-summary');
    var list = document.getElementById('isc-error-summary-list');
    if (list) list.innerHTML = '';
    if (box) box.hidden = true;
    document.querySelectorAll('.isc-field.is-invalid').forEach(function (el) {
      el.classList.remove('is-invalid');
    });
  }

  function showErrorSummary(items) {
    var box = document.getElementById('isc-error-summary');
    var list = document.getElementById('isc-error-summary-list');
    if (!box || !list || !items.length) return;
    list.innerHTML = items.map(function (item) {
      var href = item.href ? (' href="#' + escapeHtml(item.href) + '"') : '';
      return '<li><a' + href + '>' + escapeHtml(item.message) + '</a></li>';
    }).join('');
    box.hidden = false;
    try { box.focus(); } catch (_) { /* ignore */ }
    try { box.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (_) { box.scrollIntoView(true); }
  }

  function errorsFromResponse(err) {
    var data = err && err.response && err.response.data;
    var items = [];
    if (!data) {
      items.push({ message: (err && err.message) || 'Something went wrong', href: '' });
      return items;
    }
    var errors = data.errors || {};
    Object.keys(errors).forEach(function (key) {
      var msg = Array.isArray(errors[key]) ? errors[key][0] : String(errors[key]);
      var fieldId = FIELD_MAP[key] || '';
      if (fieldId) {
        var field = document.getElementById(fieldId);
        var wrap = field && field.closest ? field.closest('.isc-field') : null;
        if (wrap) wrap.classList.add('is-invalid');
      }
      items.push({ message: msg, href: fieldId });
    });
    if (!items.length && data.message) {
      items.push({ message: data.message, href: 'isc-step-plans' });
    }
    if (!items.length) items.push({ message: 'Could not start PayPal', href: 'isc-step-pay' });
    return items;
  }

  function setSeg(containerId, value) {
    var el = document.getElementById(containerId);
    if (!el) return;
    el.querySelectorAll('button').forEach(function (btn) {
      var v = btn.getAttribute('data-value') || '';
      var on = v === value;
      btn.classList.toggle('is-active', on);
      btn.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
  }

  function bindSeg(containerId, key) {
    var el = document.getElementById(containerId);
    if (!el) return;
    el.addEventListener('click', function (e) {
      var btn = e.target.closest('button[data-value]');
      if (!btn) return;
      state[key] = btn.getAttribute('data-value') || '';
      setSeg(containerId, state[key]);
      clearErrorSummary();
      refreshQuote();
    });
  }

  function renderSummary(quote) {
    var box = document.getElementById('isc-summary');
    if (!box) return;
    if (!quote || !quote.line_items || !quote.line_items.length) {
      box.innerHTML = '<p class="isc-hint">Select a membership and/or a package.</p>';
      updateMobilePay(null);
      updateProgress();
      return;
    }
    var html = quote.line_items.map(function (row) {
      return '<div class="isc-summary-row"><span>' + escapeHtml(row.label) + '</span><span>$' + Number(row.price).toFixed(2) + '</span></div>';
    }).join('');
    html += '<div class="isc-summary-row"><span>Total</span><span>$' + Number(quote.total).toFixed(2) + '</span></div>';
    var name = String((document.getElementById('isc-inmate-name') || {}).value || '').trim();
    var number = String((document.getElementById('isc-inmate-number') || {}).value || '').trim();
    if (!name && !number) {
      html += '<p class="isc-hint" id="isc-donation-note">General donation pool — no inmate named yet.</p>';
    }
    box.innerHTML = html;
    updateMobilePay(quote);
    updateProgress();
  }

  function refreshDonationNote() {
    updateProgress();
    if (!state.quote) return;
    renderSummary(state.quote);
  }

  function teardownPaypal() {
    var mount = document.getElementById('isc-paypal-buttons');
    if (state.paypalButtons && typeof state.paypalButtons.close === 'function') {
      try {
        state.paypalButtons.close();
      } catch (_) { /* ignore */ }
    }
    state.paypalButtons = null;
    state.paypalRendered = false;
    if (mount) mount.innerHTML = '';
    updateProgress();
  }

  function refreshQuote() {
    var url = root.getAttribute('data-quote-url');
    var params = {
      membership_code: state.membership || undefined,
      package_code: state.package || undefined,
    };
    if (!state.membership && !state.package) {
      state.quote = null;
      renderSummary(null);
      teardownPaypal();
      var hintEmpty = document.getElementById('isc-paypal-hint');
      if (hintEmpty) hintEmpty.textContent = 'PayPal buttons appear after you pick a plan.';
      return;
    }
    axios.get(url, { params: params }).then(function (res) {
      if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Quote failed');
      state.quote = res.data.data;
      renderSummary(state.quote);
      ensurePaypal();
    }).catch(function (err) {
      if (err.response && (err.response.status === 401 || err.response.status === 419)) {
        redirectLogin();
        return;
      }
      toast('error', (err.response && err.response.data && err.response.data.message) || 'Could not quote');
    });
  }

  function loadPaypalSdk(clientId) {
    return new Promise(function (resolve, reject) {
      if (window.paypal) return resolve(window.paypal);
      if (!clientId) return reject(new Error('Online checkout is coming soon'));
      if (window.__iscPaypalLoading) {
        window.__iscPaypalLoading.then(resolve).catch(reject);
        return;
      }
      window.__iscPaypalLoading = new Promise(function (res, rej) {
        var s = document.createElement('script');
        s.src = 'https://www.paypal.com/sdk/js?client-id=' + encodeURIComponent(clientId) + '&currency=USD&intent=capture';
        s.onload = function () { res(window.paypal); };
        s.onerror = function () { rej(new Error('PayPal SDK failed to load')); };
        document.head.appendChild(s);
      });
      window.__iscPaypalLoading.then(resolve).catch(reject);
    });
  }

  function ensurePaypal() {
    var clientId = root.getAttribute('data-paypal-client-id') || '';
    var hint = document.getElementById('isc-paypal-hint');
    if (!clientId) {
      if (hint) {
        hint.textContent = 'Online checkout is coming soon. Contact us at mjr@sportsdata.com to subscribe.';
      }
      return;
    }
    if (state.paypalRendered && state.paypalButtons) {
      if (hint) hint.textContent = 'Name recommended · ID optional · or leave blank to donate to the pool.';
      updateProgress();
      return;
    }
    if (hint) hint.textContent = '';
    loadPaypalSdk(clientId).then(function (paypal) {
      var mount = document.getElementById('isc-paypal-buttons');
      if (!mount) return;
      if (state.paypalRendered && state.paypalButtons) return;

      teardownPaypal();

      state.paypalButtons = paypal.Buttons({
        style: { layout: 'vertical', shape: 'rect', label: 'paypal' },
        onClick: function (data, actions) {
          clearErrorSummary();
          if (!state.membership && !state.package) {
            showErrorSummary([{ message: 'Select a membership and/or package', href: 'isc-step-plans' }]);
            toast('error', 'Select a plan');
            return actions.reject();
          }
          return actions.resolve();
        },
        createOrder: function () {
          var number = document.getElementById('isc-inmate-number').value.trim();
          var name = document.getElementById('isc-inmate-name').value.trim();
          var facility = document.getElementById('isc-facility').value;
          root.classList.add('isc-busy');
          clearErrorSummary();
          return axios.post(root.getAttribute('data-orders-url'), {
            membership_code: state.membership || null,
            package_code: state.package || null,
            inmate_number: number || null,
            inmate_name: name || null,
            inmate_facility_id: facility ? Number(facility) : null,
          }).then(function (res) {
            if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Create failed');
            state.lastUuid = res.data.data.uuid;
            return res.data.data.paypal_order_id;
          }).catch(function (err) {
            if (err.response && (err.response.status === 401 || err.response.status === 419)) {
              redirectLogin();
            } else {
              showErrorSummary(errorsFromResponse(err));
              toast('error', (err.response && err.response.data && err.response.data.message) || 'Could not start PayPal');
            }
            throw err;
          }).finally(function () {
            root.classList.remove('isc-busy');
          });
        },
        onApprove: function () {
          root.classList.add('isc-busy');
          var uuid = state.lastUuid;
          return axios.post(root.getAttribute('data-orders-url') + '/' + encodeURIComponent(uuid) + '/capture', {})
            .then(function (res) {
              if (!res.data || !res.data.status) throw new Error((res.data && res.data.message) || 'Capture failed');
              showReceipt(res.data.data);
              toast('success', 'Payment received');
            }).catch(function (err) {
              if (err.response && (err.response.status === 401 || err.response.status === 419)) {
                redirectLogin();
                return;
              }
              toast('error', (err.response && err.response.data && err.response.data.message) || 'Capture failed');
            }).finally(function () {
              root.classList.remove('isc-busy');
            });
        },
        onCancel: function () { toast('info', 'Payment cancelled'); },
        onError: function () { toast('error', 'PayPal error'); },
      });

      return state.paypalButtons.render(mount).then(function () {
        state.paypalRendered = true;
        updateProgress();
        if (hint) hint.textContent = 'Name recommended · ID optional · or leave blank to donate to the pool.';
      });
    }).catch(function (err) {
      state.paypalRendered = false;
      state.paypalButtons = null;
      if (hint) hint.textContent = err.message || 'PayPal unavailable';
      updateProgress();
    });
  }

  function showReceipt(data) {
    teardownPaypal();
    updateMobilePay(null);
    document.getElementById('isc-form').classList.add('is-hidden');
    var progress = document.querySelector('.isc-progress');
    if (progress) progress.hidden = true;
    clearErrorSummary();
    root.classList.add('is-success');
    root.classList.remove('has-mobile-pay');

    var receipt = document.getElementById('isc-receipt');
    receipt.hidden = false;

    var amount = Number(data.amount || 0).toFixed(2);
    document.getElementById('isc-receipt-amount').textContent = '$' + amount;

    var title = document.getElementById('isc-receipt-title');
    var lead = document.getElementById('isc-receipt-lead');
    if (data.is_donation) {
      title.textContent = 'Donation received';
      lead.textContent = 'Thank you — this contribution went to the general donation pool. We’ll place it where it’s needed.';
    } else if (data.pending_activation) {
      title.textContent = 'Payment received';
      lead.textContent = 'We’re matching this to an inmate account. Activation usually follows shortly.';
    } else {
      title.textContent = 'You’re all set';
      lead.textContent = 'Your InsideScore payment is confirmed. No auto-charge — renew anytime from your Member page.';
    }

    function prettyCode(code) {
      if (!code) return '';
      var map = { member: 'Member', vip: 'VIP', basic: 'Basic', stats: 'Stats', exotics: 'Exotics' };
      return map[String(code).toLowerCase()] || String(code);
    }

    var rows = [
      ['Order', data.uuid || '—'],
      ['Amount', '$' + amount],
    ];
    var plan = [prettyCode(data.membership_code), prettyCode(data.package_code)].filter(Boolean).join(' + ');
    if (plan) rows.push(['Plan', plan]);
    var forName = String(data.inmate_name || '').trim();
    if (forName && !data.is_donation && forName.toLowerCase() !== 'general donation pool') {
      rows.push(['For', forName + (data.inmate_number_masked ? ' · ' + data.inmate_number_masked : '')]);
    }
    if (data.package_ends_at) rows.push(['Package ends', data.package_ends_at]);
    if (data.membership_expires_at) rows.push(['Membership through', data.membership_expires_at]);
    rows.push(['Billing', 'One-time · no auto-charge']);

    document.getElementById('isc-receipt-meta').innerHTML = rows.map(function (pair) {
      return '<div><dt>' + escapeHtml(pair[0]) + '</dt><dd>' + escapeHtml(pair[1]) + '</dd></div>';
    }).join('');

    try {
      receipt.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (_) {
      receipt.scrollIntoView(true);
    }
    var focusEl = receipt.querySelector('.isc-cta-member');
    if (focusEl) focusEl.focus();
  }

  function bindFacilityFilter() {
    var filter = document.getElementById('isc-facility-filter');
    var select = document.getElementById('isc-facility');
    if (!filter || !select) return;

    function applyFilter() {
      var q = String(filter.value || '').trim().toLowerCase();
      var opts = Array.prototype.slice.call(select.options);
      var visible = 0;
      opts.forEach(function (opt, idx) {
        if (idx === 0) {
          opt.hidden = false;
          return;
        }
        var match = !q || String(opt.textContent || '').toLowerCase().indexOf(q) !== -1;
        opt.hidden = !match;
        if (match) visible += 1;
      });
      if (select.selectedOptions[0] && select.selectedOptions[0].hidden) {
        select.value = '';
      }
      var hint = document.getElementById('isc-facility-hint');
      if (hint && q) {
        hint.textContent = visible ? (visible + ' match' + (visible === 1 ? '' : 'es') + ' — pick from the list.') : 'No facilities match. Clear search to see all.';
      } else if (hint) {
        hint.textContent = 'Type to filter, then pick from the list — leave blank if unsure.';
      }
    }

    filter.addEventListener('input', applyFilter);
    select.addEventListener('change', updateProgress);
  }

  function loadOptions() {
    return axios.get(root.getAttribute('data-options-url')).then(function (res) {
      var data = res.data && res.data.data ? res.data.data : {};
      var select = document.getElementById('isc-facility');
      if (select && Array.isArray(data.facilities) && data.facilities.length) {
        var previous = select.value;
        select.innerHTML = '';
        var blank = document.createElement('option');
        blank.value = '';
        blank.textContent = 'Select facility';
        select.appendChild(blank);
        data.facilities.forEach(function (f) {
          var opt = document.createElement('option');
          opt.value = f.id;
          opt.textContent = f.name;
          select.appendChild(opt);
        });
        if (previous) select.value = previous;
        var filter = document.getElementById('isc-facility-filter');
        if (filter && filter.value) filter.dispatchEvent(new Event('input'));
      }
      if (!root.getAttribute('data-paypal-client-id') && data.paypal_client_id) {
        root.setAttribute('data-paypal-client-id', data.paypal_client_id);
      }
    }).catch(function (err) {
      if (err.response && (err.response.status === 401 || err.response.status === 419)) redirectLogin();
    });
  }

  var inmate = root.getAttribute('data-prefill-inmate') || '';
  if (inmate) document.getElementById('isc-inmate-number').value = inmate;
  if (state.membership && ['member', 'vip'].indexOf(state.membership) === -1) state.membership = '';
  if (state.package && ['basic', 'stats', 'exotics'].indexOf(state.package) === -1) state.package = '';
  setSeg('isc-membership-seg', state.membership);
  setSeg('isc-package-seg', state.package);
  bindSeg('isc-membership-seg', 'membership');
  bindSeg('isc-package-seg', 'package');
  bindFacilityFilter();

  ['isc-inmate-number', 'isc-inmate-name'].forEach(function (id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('input', refreshDonationNote);
  });

  var errorList = document.getElementById('isc-error-summary-list');
  if (errorList) {
    errorList.addEventListener('click', function (e) {
      var a = e.target.closest('a[href^="#"]');
      if (!a) return;
      e.preventDefault();
      var id = a.getAttribute('href').slice(1);
      var target = document.getElementById(id);
      if (!target) return;
      try { target.focus(); } catch (_) { /* ignore */ }
      try { target.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (_) { target.scrollIntoView(true); }
    });
  }

  updateProgress();

  loadOptions().then(function () {
    if (state.membership || state.package) refreshQuote();
  });
})();
