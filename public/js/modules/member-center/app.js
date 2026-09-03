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
        var price = btn.getAttribute('data-mc-price') || '';
        var sportEl = document.querySelector('[data-mc-sport-for="' + plan + '"]');
        var sport = sportEl ? String(sportEl.value || '').trim() : '';
        var earlyCode = (window.MemberCenterConfig || {}).earlyPlanCode || 'early';
        if (plan === earlyCode && !sport) {
          toast('error', 'Choose a sport for Early Access');
          return;
        }
        confirmAction({
          title: 'Activate ' + name + '?',
          html: 'Gateway placeholder — activates <strong>' + name + '</strong>' +
            (price ? ' for <strong>$' + price + '</strong>' : '') + ' now.',
          confirmText: 'Activate',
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

  function bindTokens() {
    document.querySelectorAll('[data-mc-token]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!initAxios()) {
          toast('error', 'Axios failed to load');
          return;
        }
        var pack = btn.getAttribute('data-mc-token');
        var name = btn.getAttribute('data-mc-name') || pack;
        confirmAction({
          title: 'Buy ' + name + '?',
          html: 'Gateway placeholder — tokens are credited immediately for this demo.',
          confirmText: 'Buy pack',
        }).then(function (res) {
          if (!res.isConfirmed) return;
          btn.disabled = true;
          axios.post((window.MemberCenterConfig || {}).tokensUrl || '/api/v1/member-center/tokens', { pack: pack })
            .then(function (r) {
              toast('success', (r.data && r.data.message) || 'Tokens added');
              setTimeout(function () { window.location.reload(); }, 700);
            })
            .catch(function (err) { toast('error', firstError(err)); })
            .finally(function () { btn.disabled = false; });
        });
      });
    });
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
    bindTokens();
    bindPromo();
    bindProfile();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
