(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    var cfg = window.ISC_CHECKOUT_ORDERS || {};
    if (typeof jQuery === 'undefined' || !jQuery.fn.DataTable) {
      console.error('InsideScore checkout orders: DataTables not loaded');
      return;
    }
    if (typeof axios === 'undefined') {
      console.error('InsideScore checkout orders: axios not loaded');
      return;
    }

    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    if (cfg.csrf) {
      axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrf;
    }

    var selected = null;
    var ctx = document.getElementById('iscOrdersCtx');
    var statusEl = document.getElementById('iscOrdersStatus');
    var filtersEl = document.getElementById('iscOrdersFilters');
    var liveEl = document.getElementById('iscOrdersLive');

    var STATUS_LABELS = {
      needs_review: 'Needs review',
      donation: 'Donation pool',
      activated: 'Activated',
      paid: 'Paid',
      created: 'Created',
      failed: 'Failed',
      refunded: 'Refunded',
    };

    function toast(icon, title) {
      if (window.Swal) {
        Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, showConfirmButton: false, timer: 3000 });
      }
    }

    function escapeHtml(s) {
      return String(s == null ? '' : s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function formatMoney(amount, currency) {
      var cur = (currency || 'USD').toUpperCase();
      try {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: cur }).format(Number(amount) || 0);
      } catch (_) {
        return '$' + Number(amount || 0).toFixed(2) + ' ' + cur;
      }
    }

    function statusBadgeHtml(status) {
      var label = STATUS_LABELS[status] || status || '—';
      var cls = status ? String(status).replace(/[^a-z0-9_]/gi, '') : '';
      return '<span class="isco-badge is-' + escapeHtml(cls) + '">' + escapeHtml(label) + '</span>';
    }

    function planLabel(row) {
      return [row.membership_code, row.package_code].filter(Boolean).join(' · ') || '—';
    }

    function inmateNumber(row) {
      return String((row && (row.inmate_number || row.inmate_number_masked)) || '').trim();
    }

    function isDonation(row) {
      return row && (row.status === 'donation' || (!inmateNumber(row) && /donation/i.test(String(row.inmate_name || ''))));
    }

    function inmatePrimary(row) {
      if (!row) return '—';
      if (isDonation(row)) return row.inmate_name || 'General donation pool';
      return row.inmate_name || '—';
    }

    function inmateIdLabel(row) {
      if (!row) return '—';
      if (isDonation(row) || !inmateNumber(row)) return 'No inmate #';
      return inmateNumber(row);
    }

    function hideCtx() {
      if (!ctx) return;
      ctx.classList.remove('is-open');
      ctx.hidden = true;
    }

    function showCtx(x, y) {
      if (!ctx || !selected) return;
      ctx.hidden = false;
      ctx.classList.add('is-open');
      var left = Math.min(x, window.innerWidth - 220);
      var top = Math.min(y, window.innerHeight - 180);
      ctx.style.left = left + 'px';
      ctx.style.top = top + 'px';
    }

    document.addEventListener('click', hideCtx);

    function syncUrl(status) {
      try {
        var url = new URL(window.location.href);
        if (status && status !== 'all') url.searchParams.set('status', status);
        else url.searchParams.delete('status');
        window.history.replaceState({}, '', url.toString());
      } catch (_) { /* ignore */ }
    }

    function setStatus(status) {
      if (statusEl) statusEl.value = status;
      if (filtersEl) {
        filtersEl.querySelectorAll('.isco-chip').forEach(function (btn) {
          var on = btn.getAttribute('data-status') === status;
          btn.classList.toggle('is-active', on);
          btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
      }
      syncUrl(status);
    }

    function updateCounts(counts) {
      if (!counts) return;
      document.querySelectorAll('[data-count-for]').forEach(function (el) {
        var key = el.getAttribute('data-count-for');
        el.textContent = String(counts[key] != null ? counts[key] : 0);
      });
      document.querySelectorAll('[data-metric]').forEach(function (el) {
        var key = el.getAttribute('data-metric');
        el.textContent = String(counts[key] != null ? counts[key] : 0);
      });
      if (liveEl) {
        var status = statusEl ? statusEl.value : 'all';
        var n = counts[status] != null ? counts[status] : (counts.all || 0);
        liveEl.textContent = n + ' order' + (n === 1 ? '' : 's') + ' for ' + (STATUS_LABELS[status] || status);
      }
    }

    function copyText(value, okMsg) {
      if (!value) {
        toast('info', 'Nothing to copy');
        return;
      }
      var text = String(value);
      function done() { toast('success', okMsg || 'Copied'); }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done).catch(function () {
          toast('error', 'Copy failed');
        });
        return;
      }
      toast('error', 'Copy not available');
    }

    function showReceipt(row) {
      if (!window.Swal || !row) return;
      var html = ''
        + '<div class="isco-detail">'
        + '<div class="isco-detail-head">'
        + statusBadgeHtml(row.status)
        + '<div class="isco-detail-amount">' + escapeHtml(formatMoney(row.amount, row.currency)) + '</div>'
        + '</div>'
        + '<dl class="isco-detail-grid">'
        + '<dt>Plan</dt><dd>' + escapeHtml(planLabel(row)) + '</dd>'
        + '<dt>Inmate / pool</dt><dd>' + escapeHtml(inmatePrimary(row)) + '</dd>'
        + '<dt>Inmate ID</dt><dd>' + escapeHtml(inmateIdLabel(row)) + '</dd>'
        + '<dt>Buyer</dt><dd>' + escapeHtml(row.buyer_email || '—') + '</dd>'
        + '<dt>PayPal</dt><dd>' + escapeHtml(row.paypal_order_id || '—') + '</dd>'
        + '<dt>Created</dt><dd>' + escapeHtml(row.created_at || '—') + '</dd>'
        + '<dt>Order UUID</dt><dd>' + escapeHtml(row.uuid || '—') + '</dd>'
        + '</dl>'
        + '<div class="isco-detail-actions">'
        + '<button type="button" id="iscoCopyUuid">Copy UUID</button>'
        + '<button type="button" id="iscoCopyPaypal">Copy PayPal ID</button>'
        + (row.paypal_order_id ? '<button type="button" id="iscoOpenPaypal">Open PayPal</button>' : '')
        + '</div>'
        + '</div>';

      Swal.fire({
        title: 'Order receipt',
        html: html,
        width: 520,
        confirmButtonText: 'Close',
        didOpen: function () {
          var uuidBtn = document.getElementById('iscoCopyUuid');
          var ppBtn = document.getElementById('iscoCopyPaypal');
          var openBtn = document.getElementById('iscoOpenPaypal');
          if (uuidBtn) uuidBtn.addEventListener('click', function () { copyText(row.uuid, 'UUID copied'); });
          if (ppBtn) ppBtn.addEventListener('click', function () { copyText(row.paypal_order_id, 'PayPal ID copied'); });
          if (openBtn) {
            openBtn.addEventListener('click', function () {
              window.open('https://www.paypal.com/activity/payment/' + encodeURIComponent(row.paypal_order_id), '_blank');
            });
          }
        },
      });
    }

    function runAction(act, row) {
      if (!row) return;
      selected = row;
      if (act === 'view') {
        showReceipt(row);
        return;
      }
      if (act === 'paypal') {
        if (row.paypal_order_id) {
          window.open('https://www.paypal.com/activity/payment/' + encodeURIComponent(row.paypal_order_id), '_blank');
        } else {
          toast('info', 'No PayPal order id');
        }
        return;
      }
      if (act === 'link') {
        if (!window.Swal) return;
        Swal.fire({
          title: 'Link to inmate',
          input: 'number',
          inputLabel: 'Inmate account ID (database id)',
          inputPlaceholder: 'e.g. 123',
          showCancelButton: true,
          confirmButtonText: 'Link & activate',
        }).then(function (result) {
          if (!result.isConfirmed || !result.value) return;
          axios.post(cfg.linkUrl + '/' + encodeURIComponent(row.uuid) + '/link', {
            inmate_account_id: Number(result.value),
          }).then(function (res) {
            if (res.data && res.data.status) {
              toast('success', res.data.message || 'Linked');
              table.ajax.reload();
            } else {
              toast('error', (res.data && res.data.message) || 'Link failed');
            }
          }).catch(function (err) {
            toast('error', (err.response && err.response.data && err.response.data.message) || 'Link failed');
          });
        });
      }
    }

    var iconSvg = {
      view: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" stroke="currentColor" stroke-width="1.75"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.75"/></svg>',
      link: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 13a5 5 0 007.07 0l1.41-1.41a5 5 0 00-7.07-7.07L10 5.93" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/><path d="M14 11a5 5 0 00-7.07 0L5.52 12.4a5 5 0 007.07 7.07L14 18.07" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>',
      paypal: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 5h7.5a4.5 4.5 0 010 9H12l-1 5H8.5L7 5z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M10 9h6.2a3.8 3.8 0 010 7.6H14" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>',
    };

    var initialStatus = 'all';
    try {
      var qs = new URLSearchParams(window.location.search).get('status');
      if (qs && (STATUS_LABELS[qs] || qs === 'all')) initialStatus = qs;
    } catch (_) { /* ignore */ }
    setStatus(initialStatus);

    var table = jQuery('#iscCheckoutOrdersTable').DataTable({
      processing: true,
      serverSide: false,
      pageLength: 25,
      order: [[0, 'desc']],
      language: {
        emptyTable: 'No orders for this status. Try All, or clear the search.',
        processing: 'Loading…',
        zeroRecords: 'No matching orders. Adjust filters or search.',
      },
      ajax: function (data, callback) {
        var status = statusEl ? statusEl.value : 'all';
        var search = data.search && data.search.value ? data.search.value : '';
        axios.get(cfg.listUrl, { params: { status: status, search: search } })
          .then(function (res) {
            var payload = (res.data && res.data.data) || {};
            updateCounts(payload.counts || {});
            callback({ data: payload.rows || [] });
          })
          .catch(function (err) {
            var msg = (err.response && err.response.data && err.response.data.message) || 'Failed to load orders';
            toast('error', msg);
            callback({ data: [] });
          });
      },
      columns: [
        {
          data: 'created_at',
          defaultContent: '—',
          render: function (v) {
            if (!v) return '—';
            var d = String(v).replace('T', ' ').slice(0, 16);
            return '<span title="' + escapeHtml(v) + '">' + escapeHtml(d) + '</span>';
          },
        },
        {
          data: 'status',
          defaultContent: '—',
          render: function (v) {
            return statusBadgeHtml(v);
          },
        },
        {
          data: null,
          render: function (row) {
            return '<div class="isco-cell-stack" title="' + escapeHtml(inmatePrimary(row)) + '">'
              + '<span class="isco-primary">' + escapeHtml(inmatePrimary(row)) + '</span>'
              + '<span class="isco-secondary">' + escapeHtml(isDonation(row) ? 'Sponsor pool' : 'Inmate') + '</span>'
              + '</div>';
          },
        },
        {
          data: null,
          render: function (row) {
            var label = inmateIdLabel(row);
            var muted = isDonation(row) || !inmateNumber(row);
            return muted
              ? '<span class="isco-muted">' + escapeHtml(label) + '</span>'
              : escapeHtml(label);
          },
        },
        {
          data: null,
          render: function (row) {
            return escapeHtml(planLabel(row));
          },
        },
        {
          data: null,
          render: function (row) {
            return '<span class="isco-amount">' + escapeHtml(formatMoney(row.amount, row.currency)) + '</span>';
          },
        },
        {
          data: 'buyer_email',
          defaultContent: '—',
          render: function (v) {
            if (!v) return '—';
            return '<span class="isco-email" title="' + escapeHtml(v) + '">' + escapeHtml(v) + '</span>';
          },
        },
        {
          data: 'paypal_order_id',
          defaultContent: '—',
          render: function (v) {
            if (!v) return '—';
            var s = String(v);
            var short = s.length > 14 ? s.slice(0, 10) + '…' : s;
            return '<span class="isco-muted" title="' + escapeHtml(s) + '">' + escapeHtml(short) + '</span>';
          },
        },
        {
          data: null,
          orderable: false,
          className: 'isco-col-actions',
          render: function () {
            return '<div class="isco-actions">' +
              '<button type="button" class="isco-icon-btn" data-act="view" title="View receipt" aria-label="View receipt">' + iconSvg.view + '</button>' +
              '<button type="button" class="isco-icon-btn is-link" data-act="link" title="Link to inmate" aria-label="Link to inmate">' + iconSvg.link + '</button>' +
              '<button type="button" class="isco-icon-btn" data-act="paypal" title="Open in PayPal" aria-label="Open in PayPal">' + iconSvg.paypal + '</button>' +
              '</div>';
          },
        },
      ],
    });

    if (filtersEl) {
      filtersEl.addEventListener('click', function (e) {
        var btn = e.target.closest('.isco-chip[data-status]');
        if (!btn) return;
        setStatus(btn.getAttribute('data-status') || 'all');
        table.ajax.reload();
      });
    }

    jQuery('#iscCheckoutOrdersTable tbody').on('click', '[data-act]', function (e) {
      e.preventDefault();
      e.stopPropagation();
      hideCtx();
      var row = table.row(jQuery(this).closest('tr')).data();
      runAction(this.getAttribute('data-act'), row);
    });

    jQuery('#iscCheckoutOrdersTable tbody').on('contextmenu', 'tr', function (e) {
      e.preventDefault();
      selected = table.row(this).data();
      showCtx(e.clientX, e.clientY);
    });

    if (ctx) {
      ctx.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-act]');
        if (!btn || !selected) return;
        e.stopPropagation();
        hideCtx();
        runAction(btn.getAttribute('data-act'), selected);
      });
    }
  });
})();
