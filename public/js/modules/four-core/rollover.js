/**
 * Four Core season rollover.
 *
 * Closes the live season into the last-year bucket and opens the next one at
 * 0-0. Destructive enough to warrant naming the real numbers in the
 * confirmation before it runs.
 */
(function () {
  'use strict';

  var root = document.querySelector('[data-four-core-rollover]');
  if (!root || typeof axios === 'undefined') return;

  var showUrl = root.getAttribute('data-show-url');
  var storeUrl = root.getAttribute('data-store-url');
  var label = root.querySelector('[data-rollover-label]');
  var original = root.textContent.trim();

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

  function setBusy(busy, text) {
    root.disabled = busy;
    root.classList.toggle('disabled', busy);
    if (label) label.textContent = busy ? text : original;
  }

  function run(plan) {
    setBusy(true, 'Rolling over…');

    axios
      .post(storeUrl, { from: plan.from, to: plan.to })
      .then(function (res) {
        toast('success', (res.data && res.data.message) || 'Season rolled over');
        // The table below is rendered server-side by the page's own loader.
        if (typeof window.fourCoreReloadTable === 'function') {
          window.fourCoreReloadTable();
        }
      })
      .catch(function (err) {
        toast('error', message(err, 'Unable to roll the season over'));
      })
      .finally(function () {
        setBusy(false);
      });
  }

  function confirmThenRun(plan) {
    var leagues = (plan.leagues || []).join(', ') || 'no leagues yet';

    Swal.fire({
      title: 'Roll ' + plan.from + ' into last year?',
      html:
        '<div style="text-align:left;font-size:14px;line-height:1.6;">' +
        '<b>' + plan.from + '</b> finishes at <b>' + plan.record + '</b> (' + plan.profit + ')' +
        ' and moves to the last-year bucket.<br>' +
        '<b>' + plan.to + '</b> opens at <b>0-0</b> for: ' + leagues + '.<br><br>' +
        plan.from + ' stays readable afterwards.' +
        '</div>',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, roll it over',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#d97706',
      reverseButtons: true
    }).then(function (result) {
      if (result.isConfirmed) run(plan);
    });
  }

  root.addEventListener('click', function () {
    setBusy(true, 'Checking…');

    axios
      .get(showUrl)
      .then(function (res) {
        var plan = (res.data && res.data.data) || null;
        if (!plan) throw new Error('Could not read the current season');
        confirmThenRun(plan);
      })
      .catch(function (err) {
        toast('error', message(err, 'Unable to read the current season'));
      })
      .finally(function () {
        setBusy(false);
      });
  });
})();
