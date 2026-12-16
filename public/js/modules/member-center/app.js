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

  // ---- Buying tokens -------------------------------------------------
  //
  // The card is tokenised by Accept.js in the browser and only the resulting
  // single-use token is posted. The card number never touches our server, and
  // the price is never sent - the server reads it from config, so a member
  // cannot name their own.

  function payPalReady() {
    return !!(window.SD_PAYPAL && window.SD_PAYPAL.enabled && window.paypal);
  }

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
      + (payPalReady()
        ? (payReady() ? '<div class="tokpay-or"><span>or</span></div>' : '')
          + '<div id="tokPayPal" class="tokpay-paypal"></div>'
        : '')
      + '</div>';
  }

  // Light formatting as the member types. Nothing here validates the card -
  // the gateway does that - it only keeps the field readable.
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

  // Marks the offending field so the member can see which one to fix.
  function markBad(id) {
    var el = document.getElementById(id);
    if (el) { el.classList.add('is-bad'); el.focus(); }
  }

  function escapeHtml(v) {
    return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  // Resolves with {dataDescriptor, dataValue}, or rejects with a message.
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

  /**
   * Draw PayPal's buttons into the open dialog.
   *
   * Nothing here decides what was paid or what is credited - the server reads
   * the price from config, and checks with PayPal what was actually captured
   * before writing a single token. This code only moves an order id.
   */
  function mountPayPal(pack, price, closeDialog) {
    if (!payPalReady()) return;

    var slot = document.getElementById('tokPayPal');
    if (!slot) return;

    window.paypal.Buttons({
      style: { layout: 'horizontal', height: 38, tagline: false },

      createOrder: function () {
        return axios
          .post(window.SD_PAYPAL.createUrl, { pack: pack })
          .then(function (res) {
            var id = ((res.data || {}).data || {}).paypal_order_id;
            if (!id) throw new Error('PayPal could not start that payment.');
            return id;
          });
      },

      onApprove: function (data) {
        // Approval is not payment. The tokens appear only once the server has
        // captured and checked the amount, so the dialog stays shut until the
        // capture call answers.
        return axios
          .post(window.SD_PAYPAL.captureUrl, {
            pack: pack,
            paypal_order_id: data.orderID
          })
          .then(function (res) {
            var body = res.data || {};
            closeDialog();
            toast('success', body.message || 'Tokens added.');
            setTimeout(function () { window.location.reload(); }, 900);
          })
          .catch(function (err) {
            var body = (err.response || {}).data || {};
            closeDialog();
            // Say nothing reassuring here: if the capture half-failed the
            // money may have moved, and support needs to hear about it.
            toast('error', body.message || 'The PayPal payment could not be completed.');
          });
      },

      onError: function () {
        toast('error', 'PayPal could not be reached. Please try again.');
      }
    }).render(slot);
  }

  function bindTokens() {
    document.querySelectorAll('[data-mc-token]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!initAxios()) {
          toast('error', 'Axios failed to load');
          return;
        }
        if (!payReady() && !payPalReady()) {
          toast('error', 'Payments are not available right now.');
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
          // With no card gateway there is nothing for Pay to submit; PayPal
          // draws its own button inside the dialog.
          showConfirmButton: payReady(),
          confirmButtonText: 'Pay $' + price,
          cancelButtonText: 'Cancel',
          reverseButtons: true,
          focusConfirm: false,
          showLoaderOnConfirm: true,
          didOpen: function () {
            wireCardFields();
            mountPayPal(pack, price, function () { window.Swal.close(); });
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
