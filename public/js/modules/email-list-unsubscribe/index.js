(function () {
  var button = document.getElementById('unsub-confirm');
  if (!button || typeof axios === 'undefined') {
    return;
  }

  var csrf = document.querySelector('meta[name="csrf-token"]');
  axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf ? csrf.getAttribute('content') : '';
  axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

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
    return fallback || 'Unable to unsubscribe right now.';
  }

  function showDone(message) {
    var card = button.closest('div');
    if (!card) {
      return;
    }
    card.innerHTML =
      '<p class="text-center text-base font-semibold text-emerald-700">' + message + '</p>' +
      '<p class="mt-3 text-center text-sm text-slate-500">You will no longer receive these emails.</p>' +
      '<a href="/" class="mt-6 flex min-h-[44px] items-center justify-center rounded-xl bg-sd-navy px-4 text-sm font-bold text-white">Go to SportsData</a>';
  }

  button.addEventListener('click', function () {
    var payload = {
      email: button.getAttribute('data-email') || '',
      expires: button.getAttribute('data-expires') || '',
      token: button.getAttribute('data-token') || '',
    };

    var confirmFn = function () {
      button.disabled = true;
      return axios.post('/api/v1/email-list/unsubscribe', payload)
        .then(function (res) {
          var data = res && res.data ? res.data : {};
          var message = data.message || 'You have been removed from the Recipients list.';
          toast(message, 'success');
          showDone(message);
        })
        .catch(function (error) {
          button.disabled = false;
          toast(errorMessage(error), 'error');
        });
    };

    if (typeof Swal === 'undefined') {
      confirmFn();
      return;
    }

    Swal.fire({
      title: 'Unsubscribe?',
      text: 'This removes you from the Recipients list.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, unsubscribe',
      cancelButtonText: 'Keep my emails',
      confirmButtonColor: '#e85a20',
      cancelButtonColor: '#1f4e8c',
    }).then(function (result) {
      if (result.isConfirmed) {
        confirmFn();
      }
    });
  });
})();
