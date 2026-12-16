(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3400 : 2400,
    });
  }

  function firstError(err) {
    var data = err && err.response && err.response.data;
    if (!data) return 'Request failed';
    if (data.message) return data.message;
    if (data.errors) {
      var keys = Object.keys(data.errors);
      if (keys.length && data.errors[keys[0]] && data.errors[keys[0]][0]) {
        return data.errors[keys[0]][0];
      }
    }
    return 'Request failed';
  }

  function csrf() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute('content') || '';
    var cfg = window.MemberCenterConfig || {};
    return cfg.csrfToken || '';
  }

  function initAxios() {
    if (typeof axios === 'undefined') return false;
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf();
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';
    return true;
  }

  function confirmAction(opts) {
    return Swal.fire({
      title: opts.title,
      html: opts.html || '',
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#ff6b2c',
      cancelButtonColor: '#64748b',
      confirmButtonText: opts.confirmText || 'Continue',
      cancelButtonText: 'Cancel',
    });
  }

  function bindSubscribe() {
    document.querySelectorAll('[data-mc-subscribe]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!initAxios()) {
          toast('error', 'Axios failed to load');
          return;
        }
        var plan = btn.getAttribute('data-mc-subscribe');
        var name = btn.getAttribute('data-mc-name') || plan;
        var cost = btn.getAttribute('data-mc-cost') || '';
        var sportEl = document.querySelector('[data-mc-sport-for="' + plan + '"]');
        var sport = sportEl ? String(sportEl.value || '').trim() : '';
        var earlyCode = (window.MemberCenterConfig || {}).earlyPlanCode || 'early';
        if (plan === earlyCode && !sport) {
          toast('error', 'Choose a sport for Early Access');
          return;
        }
        confirmAction({
          title: 'Pay with tokens?',
          html: 'Spend <strong>' + cost + ' tokens</strong> to activate <strong>' + name + '</strong> now.',
          confirmText: 'Pay tokens',
        }).then(function (res) {
          if (!res.isConfirmed) return;
          btn.disabled = true;
          var payload = { plan: plan };
          if (sport) payload.sport = sport;
          axios.post((window.MemberCenterConfig || {}).subscribeUrl || '/api/v1/member-center/subscribe', payload)
            .then(function (r) {
              toast('success', (r.data && r.data.message) || 'Subscription activated');
              setTimeout(function () { window.location.reload(); }, 700);
            })
            .catch(function (err) { toast('error', firstError(err)); })
            .finally(function () { btn.disabled = false; });
        });
      });
    });
  }

  function loadPaypalSdk(clientId) {
    return new Promise(function (resolve, reject) {
      if (window.paypal) return resolve(window.paypal);
      var s = document.createElement('script');
      s.src = 'https://www.paypal.com/sdk/js?client-id=' + encodeURIComponent(clientId) + '&currency=USD&intent=capture';
      s.onload = function () { resolve(window.paypal); };
      s.onerror = function () { reject(new Error('PayPal failed to load')); };
      document.head.appendChild(s);
    });
  }

  function bindPaypal() {
    var mounts = document.querySelectorAll('[data-mc-paypal], [data-mc-paypal-plan]');
    if (!mounts.length) return;
    var cfg = window.MemberCenterConfig || {};
    if (!initAxios()) {
      toast('error', 'Axios failed to load');
      return;
    }
    loadPaypalSdk(cfg.paypalClientId).then(function (paypal) {
      mounts.forEach(function (el) {
        var pack = el.getAttribute('data-mc-paypal');
        var plan = el.getAttribute('data-mc-paypal-plan');
        var orderUuid = null;
        paypal.Buttons({
          style: { layout: 'vertical', shape: 'rect', label: 'paypal', height: 45 },
          createOrder: function () {
            var url = cfg.tokenOrdersUrl;
            var payload = { pack: pack };
            if (plan) {
              url = cfg.subscribeOrdersUrl;
              payload = { plan: plan };
              var sportEl = document.querySelector('[data-mc-sport-for="' + plan + '"]');
              var sport = sportEl ? String(sportEl.value || '').trim() : '';
              if (plan === (cfg.earlyPlanCode || 'early') && !sport) {
                toast('error', 'Choose a sport for Early Access');
                return Promise.reject(new Error('sport'));
              }
              if (sport) payload.sport = sport;
            }
            return axios.post(url, payload)
              .then(function (r) {
                orderUuid = r.data.data.order_uuid;
                return r.data.data.paypal_order_id;
              })
              .catch(function (err) { if (err.message !== 'sport') toast('error', firstError(err)); throw err; });
          },
          onApprove: function () {
            return axios.post(cfg.orderCaptureUrl + '/' + encodeURIComponent(orderUuid) + '/capture')
              .then(function (r) {
                toast('success', (r.data && r.data.message) || 'Payment complete');
                setTimeout(function () { window.location.reload(); }, 900);
              })
              .catch(function (err) { toast('error', firstError(err)); });
          },
          onCancel: function () { toast('info', 'Payment cancelled'); },
          onError: function () { /* createOrder / capture already toasted */ }
        }).render(el);
      });
    }).catch(function (err) { toast('error', err.message || 'PayPal failed to load'); });
  }

  function bindPromo() {
    var form = document.getElementById('mcPromoForm');
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!initAxios()) {
        toast('error', 'Axios failed to load');
        return;
      }
      var input = form.querySelector('[name="code"]');
      var code = input ? String(input.value || '').trim() : '';
      if (!code) {
        toast('error', 'Enter a promo code');
        return;
      }
      var btn = form.querySelector('[type="submit"]');
      if (btn) btn.disabled = true;
      axios.post((window.MemberCenterConfig || {}).promoUrl || '/api/v1/member-center/promo', { code: code })
        .then(function (r) {
          toast('success', (r.data && r.data.message) || 'Promo redeemed');
          setTimeout(function () { window.location.reload(); }, 700);
        })
        .catch(function (err) { toast('error', firstError(err)); })
        .finally(function () { if (btn) btn.disabled = false; });
    });
  }

  function bindProfile() {
    var form = document.getElementById('mcProfileForm');
    if (!form) return;

    var file = form.querySelector('#mcProfileImage');
    var preview = form.querySelector('#mcProfilePreview');
    if (file && preview) {
      file.addEventListener('change', function () {
        if (!file.files || !file.files[0]) return;
        var reader = new FileReader();
        reader.onload = function () { preview.src = reader.result; };
        reader.readAsDataURL(file.files[0]);
      });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!initAxios()) {
        toast('error', 'Axios failed to load');
        return;
      }
      var fd = new FormData(form);
      if (file && !file.files.length) fd.delete('profile_image');
      var btn = form.querySelector('[type="submit"]');
      if (btn) btn.disabled = true;
      axios.post((window.MemberCenterConfig || {}).profileUrl || '/profile/update', fd, {
        headers: { 'Content-Type': 'multipart/form-data' },
      }).then(function (r) {
        var ok = r.data && (r.data.status || r.data.success);
        if (ok) {
          toast('success', (r.data && r.data.message) || 'Profile updated');
          setTimeout(function () { window.location.reload(); }, 700);
        } else {
          toast('error', (r.data && r.data.message) || 'Update failed');
        }
      }).catch(function (err) {
        toast('error', firstError(err));
      }).finally(function () {
        if (btn) btn.disabled = false;
      });
    });
  }

  function init() {
    bindSubscribe();
    bindPaypal();
    bindPromo();
    bindProfile();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
