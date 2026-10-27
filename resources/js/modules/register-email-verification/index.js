(function () {
  var COPIES = {
    email: 'Verify your email to continue',
    code: 'Enter the code we emailed you',
    account: 'Finish creating your account',
  };

  function toast(message, icon) {
    if (typeof Swal === 'undefined') {
      return;
    }

    Swal.fire({
      toast: true,
      position: 'top',
      icon: icon || 'info',
      title: message,
      showConfirmButton: false,
      timer: 2800,
    });
  }

  function errorMessage(error, fallback) {
    var data = error && error.response && error.response.data;
    if (data && data.message) {
      return data.message;
    }

    return fallback || 'Something went wrong. Try again.';
  }

  function initRegisterEmailVerification() {
    var cfg = window.registerEmailVerification || {};
    var form = document.getElementById('registerForm');
    if (!form || typeof axios === 'undefined') {
      return;
    }

    axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrf || '';
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    axios.defaults.headers.common['Accept'] = 'application/json';

    var emailInput = document.getElementById('email');
    var codeInput = document.getElementById('registerCode');
    var tokenInput = document.getElementById('emailVerificationToken');
    var nameInput = document.getElementById('name');
    var passwordInput = document.getElementById('password');
    var confirmInput = document.getElementById('password_confirmation');
    var termsInput = document.getElementById('acceptTerms');
    var copyEl = document.getElementById('registerStepCopy');
    var labels = form.querySelectorAll('[data-register-email-label]');
    var sendBtn = form.querySelector('[data-register-action="send"]');
    var verifyBtn = form.querySelector('[data-register-action="verify"]');
    var resendBtn = form.querySelector('[data-register-action="resend"]');
    var busy = false;
    var resendTimer = null;
    var resendUntil = 0;

    function currentEmail() {
      return (emailInput && emailInput.value ? emailInput.value : '').trim();
    }

    function setBusy(on) {
      busy = on;
      form.querySelectorAll('button').forEach(function (btn) {
        if (btn.getAttribute('data-register-action') === 'change-email') {
          btn.disabled = on;
          return;
        }
        if (btn.getAttribute('data-register-action') === 'resend' && Date.now() < resendUntil) {
          btn.disabled = true;
          return;
        }
        btn.disabled = on;
      });
    }

    function setStep(step) {
      form.querySelectorAll('[data-register-step]').forEach(function (panel) {
        panel.hidden = panel.getAttribute('data-register-step') !== step;
      });
      if (copyEl) {
        copyEl.textContent = COPIES[step] || COPIES.email;
      }
      if (emailInput) {
        emailInput.readOnly = step !== 'email';
      }
      labels.forEach(function (el) {
        el.textContent = currentEmail();
      });
    }

    function startResendCooldown(seconds) {
      var wait = Math.max(1, parseInt(seconds, 10) || 45);
      resendUntil = Date.now() + wait * 1000;
      if (!resendBtn) {
        return;
      }

      function tick() {
        var left = Math.ceil((resendUntil - Date.now()) / 1000);
        if (left <= 0) {
          resendBtn.disabled = busy;
          resendBtn.textContent = 'Resend code';
          if (resendTimer) {
            window.clearInterval(resendTimer);
            resendTimer = null;
          }
          return;
        }
        resendBtn.disabled = true;
        resendBtn.textContent = 'Resend code in ' + left + 's';
      }

      tick();
      if (resendTimer) {
        window.clearInterval(resendTimer);
      }
      resendTimer = window.setInterval(tick, 1000);
    }

    function sendCode(isResend) {
      var email = currentEmail();
      if (!email) {
        toast('Enter your email to continue.', 'error');
        return;
      }

      setBusy(true);
      axios
        .post(isResend ? cfg.resendUrl : cfg.sendUrl, { email: email })
        .then(function (res) {
          var payload = (res.data && res.data.data) || {};
          if (emailInput && payload.email) {
            emailInput.value = payload.email;
          }
          if (codeInput) {
            codeInput.value = '';
          }
          if (tokenInput) {
            tokenInput.value = '';
          }
          toast((res.data && res.data.message) || 'Code sent.', 'success');
          setStep('code');
          startResendCooldown(payload.resend_in || 45);
          if (codeInput) {
            codeInput.focus();
          }
        })
        .catch(function (error) {
          toast(errorMessage(error, 'Could not send the code.'), 'error');
        })
        .then(function () {
          setBusy(false);
        });
    }

    function verifyCode() {
      var email = currentEmail();
      var code = codeInput ? String(codeInput.value || '').replace(/\D/g, '') : '';
      if (code.length !== 6) {
        toast('Enter the 6-digit code from your email.', 'error');
        return;
      }

      setBusy(true);
      axios
        .post(cfg.verifyUrl, { email: email, code: code })
        .then(function (res) {
          var payload = (res.data && res.data.data) || {};
          if (tokenInput) {
            tokenInput.value = payload.token || '';
          }
          toast((res.data && res.data.message) || 'Email verified.', 'success');
          setStep('account');
          if (nameInput) {
            nameInput.focus();
          }
        })
        .catch(function (error) {
          toast(errorMessage(error, 'That code does not match.'), 'error');
        })
        .then(function () {
          setBusy(false);
        });
    }

    function createAccount() {
      var name = nameInput ? String(nameInput.value || '').trim() : '';
      var password = passwordInput ? String(passwordInput.value || '') : '';
      var confirm = confirmInput ? String(confirmInput.value || '') : '';
      var token = tokenInput ? String(tokenInput.value || '').trim() : '';
      var redirect = form.querySelector('input[name="redirect"]');

      if (!name) {
        toast('Enter your full name.', 'error');
        return;
      }
      if (password.length < 8) {
        toast('Password must be at least 8 characters.', 'error');
        return;
      }
      if (password !== confirm) {
        toast('Password confirmation does not match.', 'error');
        return;
      }
      if (!token) {
        toast('Verify your email before creating the account.', 'error');
        setStep('email');
        return;
      }

      setBusy(true);
      axios
        .post(cfg.registerUrl, {
          name: name,
          email: currentEmail(),
          password: password,
          password_confirmation: confirm,
          token: token,
          terms: termsInput && termsInput.checked ? 1 : 0,
          redirect: redirect ? redirect.value : '',
        })
        .then(function (res) {
          var payload = (res.data && res.data.data) || {};
          toast((res.data && res.data.message) || 'Account created.', 'success');
          window.location = payload.redirect || cfg.loginUrl || '/login';
        })
        .catch(function (error) {
          toast(errorMessage(error, 'Unable to create the account.'), 'error');
          setBusy(false);
        });
    }

    function changeEmail() {
      if (tokenInput) {
        tokenInput.value = '';
      }
      if (codeInput) {
        codeInput.value = '';
      }
      setStep('email');
      if (emailInput) {
        emailInput.focus();
      }
    }

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (busy) {
        return;
      }
      createAccount();
    });

    form.addEventListener('click', function (event) {
      var btn = event.target.closest('[data-register-action]');
      if (!btn || busy) {
        return;
      }

      var action = btn.getAttribute('data-register-action');
      if (action === 'send') {
        sendCode(false);
      } else if (action === 'resend') {
        sendCode(true);
      } else if (action === 'verify') {
        verifyCode();
      } else if (action === 'change-email') {
        changeEmail();
      }
    });

    if (codeInput) {
      codeInput.addEventListener('input', function () {
        codeInput.value = String(codeInput.value || '').replace(/\D/g, '').slice(0, 6);
      });
    }

    setStep('email');
    if (sendBtn) {
      sendBtn.disabled = false;
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRegisterEmailVerification);
  } else {
    initRegisterEmailVerification();
  }
})();
