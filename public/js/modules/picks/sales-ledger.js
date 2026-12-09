/**
 * Picks Sales ledger — the Retry button.
 *
 * Re-sends one sale to the Experts app. It moves no money: the gateway is long
 * finished with any order that can appear here as unreported, and all that is
 * being repaired is the ledger capper share is computed from.
 *
 * Pressing it twice is harmless — record_purchase upstream is idempotent by
 * order_ref — but the button is disabled while in flight anyway, so a double
 * click cannot produce two requests and two conflicting toasts.
 */
(function () {
    'use strict';

    var config = window.PicksSalesConfig || {};
    var root = document.getElementById('psl-root');

    if (!root || !window.axios) {
        return;
    }

    axios.defaults.headers.common['X-CSRF-TOKEN'] = config.csrfToken;
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

    function toast(icon, title) {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: title,
                showConfirmButton: false,
                timer: icon === 'success' ? 2600 : 6000,
                timerProgressBar: true
            });

            return;
        }

        // No Swal on the page is not a reason to swallow the outcome.
        window.alert(title);
    }

    /** Repaint one row's "sale reported" cell without a reload. */
    function markReported(row) {
        var pill = row.querySelector('[data-psl-sale]');

        if (pill) {
            pill.className = 'psl-pill is-yes';
            pill.textContent = 'yes';
        }

        var note = row.querySelector('[data-psl-sale]').parentNode.querySelector('.psl-muted');
        if (note) {
            note.remove();
        }
    }

    root.addEventListener('click', function (event) {
        var button = event.target.closest('[data-psl-retry]');

        if (!button) {
            return;
        }

        var row = button.closest('tr');
        var orderRef = row && row.getAttribute('data-order-ref');

        if (!orderRef) {
            return;
        }

        button.disabled = true;
        button.textContent = 'Sending…';

        axios.post(config.reportUrl + '/' + encodeURIComponent(orderRef) + '/report')
            .then(function (response) {
                var data = response.data || {};

                if (data.reported) {
                    markReported(row);
                    button.remove();
                    toast('success', data.message || 'Sale reported.');

                    return;
                }

                button.disabled = false;
                button.textContent = 'Retry';
                toast('error', data.message || 'Upstream did not accept it.');
            })
            .catch(function (error) {
                var data = (error.response && error.response.data) || {};

                button.disabled = false;
                button.textContent = 'Retry';

                // The message matters here: a 409 means reporting is switched
                // off and nothing was sent, and upstream answers 409 for a
                // locked pick too — neither is something a retry will fix.
                toast('error', data.message || 'Could not reach the Experts app.');
            });
    });
}());
