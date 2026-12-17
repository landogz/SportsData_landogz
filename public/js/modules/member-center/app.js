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

  // PayPal's SDK draws every funding source it supports unless told not to,
  // and one of them is "Debit or Credit Card" - its own guest checkout. On a
  // page that already offers OUR card button that is two card buttons side by
  // side, processed by two different companies: two fee schedules, two
  // dashboards to reconcile, and a refund that has to go back through
  // whichever one happened to take it. The member cannot tell them apart.
  //
  // So it is turned off exactly where our own card button exists, and nowhere
  // else. On the subscriptions page there is no Accept.js path at all, so
  // PayPal's card button is the ONLY way to pay by card there and must stay.
  // Same on InsideScore checkout, which has its own copy of this loader.
  function ourCardButtonIsOnThisPage() {
    return !!document.querySelector('[data-mc-token]');
  }

  function loadPaypalSdk(clientId) {
    return new Promise(function (resolve, reject) {
      if (window.paypal) return resolve(window.paypal);
      var src = 'https://www.paypal.com/sdk/js?client-id=' + encodeURIComponent(clientId)
        + '&currency=USD&intent=capture';
      if (ourCardButtonIsOnThisPage()) {
        src += '&disable-funding=card';
      }
      var s = document.createElement('script');
      s.src = src;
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

  // ---- Buying tokens by card -----------------------------------------
  //
  // The card is tokenised by Accept.js in the browser and only the resulting
  // single-use token is posted. The card number never touches our server, and
  // the price is never sent - the server reads it from config, so a member
  // cannot name their own.
  //
  // PayPal is NOT handled here. It has its own button on the pack card,
  // drawn by bindPaypal() above, and runs the member-order flow so a dropped
  // capture can still be finished by the webhook.

  function payReady() {
    return !!(window.SD_PAY && window.SD_PAY.clientKey && window.Accept);
  }

  function cardFormHtml(name, price, grants) {
    var sandbox = (window.SD_PAY || {}).env === 'sandbox';
    return ''
      + '<div class="tokpay">'
      +   '<div class="tokpay-sum">'
      +     '<span class="tokpay-sum-what"><b>' + escapeHtml(grants) + '</b>one token is one dollar</span>'
      +     '<span class="tokpay-sum-price">$' + escapeHtml(String(price)) + '</span>'
      +   '</div>'
      + (payReady() ? ''
      +   '<div class="tokpay-field tokpay-card">'
      +     '<label class="tokpay-label" for="tokCard">Card number</label>'
      +     '<input id="tokCard" class="tokpay-input" inputmode="numeric" autocomplete="cc-number"'
      +       ' maxlength="23" placeholder="1234 5678 9012 3456">'
      +     '<span class="tokpay-brand" id="tokBrand"></span>'
      +   '</div>'
      +   '<div class="tokpay-row">'
      +     '<div class="tokpay-field">'
      +       '<label class="tokpay-label" for="tokExp">Expiry</label>'
      +       '<input id="tokExp" class="tokpay-input" inputmode="numeric" autocomplete="cc-exp"'
      +         ' maxlength="5" placeholder="MM/YY">'
      +     '</div>'
      +     '<div class="tokpay-field">'
      +       '<label class="tokpay-label" for="tokCvc">CVC</label>'
      +       '<input id="tokCvc" class="tokpay-input" inputmode="numeric" autocomplete="cc-csc"'
      +         ' maxlength="4" placeholder="123">'
      +     '</div>'
      +   '</div>'
      +   '<div class="tokpay-field">'
      +     '<label class="tokpay-label" for="tokZip">Billing ZIP</label>'
      +     '<input id="tokZip" class="tokpay-input" inputmode="numeric" autocomplete="postal-code"'
      +       ' maxlength="10" placeholder="90210">'
      +   '</div>'
      +   '<p class="tokpay-foot">'
      +     '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true">'
      +       '<rect x="4" y="10.5" width="16" height="10" rx="2.5" fill="#64748b"/>'
      +       '<path d="M8 10.5V7.5a4 4 0 0 1 8 0v3" stroke="#64748b" stroke-width="2" fill="none"/>'
      +     '</svg>'
      +     'Card details go straight to our payment provider. They never touch our servers.'
      +   '</p>'
      +   (sandbox
        ? '<p class="tokpay-sandbox">&#9888; Sandbox mode &mdash; test cards only. No real money moves.</p>'
        : '')
        : '')
      + '</div>';
  }

  function wireCardFields() {
    var card = document.getElementById('tokCard');
    var exp = document.getElementById('tokExp');
    var brand = document.getElementById('tokBrand');

    function brandOf(digits) {
      if (/^4/.test(digits)) return 'Visa';
      if (/^(5[1-5]|2[2-7])/.test(digits)) return 'Mastercard';
      if (/^3[47]/.test(digits)) return 'Amex';
      if (/^6(011|5)/.test(digits)) return 'Discover';
      return '';
    }

    if (card) {
      card.addEventListener('input', function () {
        var d = card.value.replace(/\D/g, '').slice(0, 19);
        card.value = d.replace(/(.{4})/g, '$1 ').trim();
        card.classList.remove('is-bad');
        if (brand) brand.textContent = brandOf(d);
      });
      card.focus();
    }

    if (exp) {
      exp.addEventListener('input', function () {
        var d = exp.value.replace(/\D/g, '').slice(0, 4);
        exp.value = d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2) : d;
        exp.classList.remove('is-bad');
      });
    }

    ['tokCvc', 'tokZip'].forEach(function (id) {
      var el = document.getElementById(id);
      if (!el) return;
      el.addEventListener('input', function () {
        el.value = el.value.replace(/\D/g, '');
        el.classList.remove('is-bad');
      });
    });
  }

  function markBad(id) {
    var el = document.getElementById(id);
    if (el) { el.classList.add('is-bad'); el.focus(); }
  }

  function escapeHtml(v) {
    return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function tokeniseCard(fields) {
    return new Promise(function (resolve, reject) {
      var card = String(fields.card || '').replace(/\D/g, '');
      var exp = String(fields.exp || '').replace(/\D/g, '');
      var cvc = String(fields.cvc || '').replace(/\D/g, '');

      if (card.length < 13) {
        markBad('tokCard');
        reject(new Error('Enter the full card number.'));
        return;
      }
      if (exp.length !== 4 || Number(exp.slice(0, 2)) < 1 || Number(exp.slice(0, 2)) > 12) {
        markBad('tokExp');
        reject(new Error('Enter the expiry as MM/YY.'));
        return;
      }
      if (cvc.length < 3) {
        markBad('tokCvc');
        reject(new Error('Enter the security code from the back of the card.'));
        return;
      }
      window.Accept.dispatchData({
        authData: {
          clientKey: window.SD_PAY.clientKey,
          apiLoginID: window.SD_PAY.apiLoginID
        },
        cardData: {
          cardNumber: card,
          month: exp.slice(0, 2),
          year: exp.slice(2, 4),
          cardCode: cvc,
          zip: String(fields.zip || '').trim()
        }
      }, function (response) {
        if (response && response.messages && response.messages.resultCode === 'Ok') {
          resolve({
            dataDescriptor: response.opaqueData.dataDescriptor,
            dataValue: response.opaqueData.dataValue
          });
          return;
        }
        var msg = 'That card could not be read.';
        try { msg = response.messages.message[0].text || msg; } catch (e) {}
        reject(new Error(msg));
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
        if (!payReady()) {
          toast('error', 'Card payments are not available right now.');
          return;
        }

        var pack = btn.getAttribute('data-mc-token');
        var name = btn.getAttribute('data-mc-name') || pack;
        var price = btn.getAttribute('data-mc-price') || '';

        var grants = btn.getAttribute('data-mc-grants') || '';

        window.Swal.fire({
          title: 'Buy ' + name,
          html: cardFormHtml(name, price, grants),
          customClass: { popup: 'tokpay-pop' },
          buttonsStyling: false,
          width: 440,
          showCancelButton: true,
          showConfirmButton: true,
          confirmButtonText: 'Pay $' + price,
          cancelButtonText: 'Cancel',
          reverseButtons: true,
          focusConfirm: false,
          showLoaderOnConfirm: true,
          didOpen: function () {
            wireCardFields();
          },
          allowOutsideClick: function () { return !window.Swal.isLoading(); },
          preConfirm: function () {
            var fields = {
              card: (document.getElementById('tokCard') || {}).value,
              exp: (document.getElementById('tokExp') || {}).value,
              cvc: (document.getElementById('tokCvc') || {}).value,
              zip: (document.getElementById('tokZip') || {}).value
            };
            return tokeniseCard(fields)
              .then(function (opaque) {
                return axios.post(
                  (window.MemberCenterConfig || {}).tokensUrl || '/api/v1/member-center/tokens',
                  {
                    pack: pack,
                    data_descriptor: opaque.dataDescriptor,
                    data_value: opaque.dataValue
                  }
                );
              })
              .catch(function (err) {
                // hideLoading first: showValidationMessage on its own leaves
                // the confirm button spinning, so the member is told what is
                // wrong but cannot press Pay again. Returning false keeps the
                // dialog open without resolving it.
                window.Swal.hideLoading();
                window.Swal.showValidationMessage(err && err.message ? err.message : firstError(err));

                return false;
              });
          }
        }).then(function (res) {
          if (!res.isConfirmed || !res.value) return;
          var body = res.value.data || {};
          toast('success', body.message || 'Tokens added');
          setTimeout(function () { window.location.reload(); }, 900);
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
    bindPaypal();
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
