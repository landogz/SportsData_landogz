/**
 * Pulls the WNBA 4 Core season record into a Four Core form.
 *
 * The record is kept on the WNBA 4 Core page, which has no profit concept, so
 * only wins and losses come across; profit stays typed by hand. Any number of
 * triggers can share this handler, which is what lets the Add and Edit modals
 * reuse it: each button names its own target fields.
 *
 * Markup contract:
 *   <button data-wnba-pull
 *           data-url="/api/v1/four-core/wnba-record"
 *           data-win-target="#win"
 *           data-loss-target="#loss">
 */
(function () {
  'use strict';

  var triggers = document.querySelectorAll('[data-wnba-pull]');
  if (!triggers.length || typeof axios === 'undefined') return;

  var token = document.querySelector('meta[name="csrf-token"]');
  if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.getAttribute('content');
  }
  axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 5000 : 3200,
      timerProgressBar: true
    });
  }

  function message(err, fallback) {
    return (err && err.response && err.response.data && err.response.data.message) ||
      (err && err.message) ||
      fallback;
  }

  // Writes the value and fires input/change so anything else bound to the
  // field reacts the same way it would to typing.
  function fill(selector, value) {
    if (!selector) return;
    var el = document.querySelector(selector);
    if (!el) return;
    el.value = value;
    el.dispatchEvent(new Event('input', { bubbles: true }));
    el.dispatchEvent(new Event('change', { bubbles: true }));
  }

  Array.prototype.forEach.call(triggers, function (btn) {
    var original = btn.textContent;

    btn.addEventListener('click', function (e) {
      e.preventDefault();

      btn.disabled = true;
      btn.textContent = 'Pulling…';

      axios
        .get(btn.getAttribute('data-url'))
        .then(function (res) {
          var data = res.data && res.data.data;
          if (!data) throw new Error('Could not read the WNBA record');

          fill(btn.getAttribute('data-win-target'), data.wins);
          fill(btn.getAttribute('data-loss-target'), data.losses);

          toast('success', (res.data && res.data.message) || 'WNBA record pulled');
        })
        .catch(function (err) {
          // A 404 here is the ordinary "nothing set yet" case, and its message
          // already says where to go, so it is surfaced as-is.
          toast('error', message(err, 'Unable to pull the WNBA record'));
        })
        .finally(function () {
          btn.disabled = false;
          btn.textContent = original;
        });
    });
  });
})();
