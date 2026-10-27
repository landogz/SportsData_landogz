(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') {
      return;
    }
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3200 : 2200,
    });
  }

  function initMemberEmailSettings() {
    var root = document.querySelector('[data-mc-email-settings]');
    if (!root || typeof axios === 'undefined') {
      return;
    }

    var toggle = root.querySelector('[data-mc-email-toggle]');
    var url = root.getAttribute('data-mc-email-settings-url') || '';
    if (!toggle || url === '') {
      return;
    }

    var csrf = (window.MemberCenterConfig && window.MemberCenterConfig.csrfToken) || '';
    if (csrf) {
      axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
      axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
      axios.defaults.headers.common['Accept'] = 'application/json';
    }

    toggle.addEventListener('change', function () {
      var previous = !toggle.checked;
      toggle.disabled = true;
      axios.put(url, { receive_marquee_email: toggle.checked }).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Save failed');
        }
        if (res.data.data && typeof res.data.data.receive_marquee_email === 'boolean') {
          toggle.checked = res.data.data.receive_marquee_email;
        }
        toast('success', (res.data && res.data.message) || 'Email settings saved');
      }).catch(function (err) {
        toggle.checked = previous;
        var msg = (err.response && err.response.data && err.response.data.message) || err.message || 'Unable to save';
        toast('error', msg);
      }).finally(function () {
        toggle.disabled = false;
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMemberEmailSettings);
  } else {
    initMemberEmailSettings();
  }
})();
