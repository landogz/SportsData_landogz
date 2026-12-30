(function () {
  var root = document.querySelector('[data-ydr]');
  if (!root) return;
  var body = root.querySelector('[data-ydr-body]');
  var pending = 0;

  function toast(message) {
    if (!window.Swal) return;
    window.Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: message, showConfirmButton: false, timer: 3500 });
  }

  function load(link) {
    var params = { product: link.getAttribute('data-product'), html: 1 };
    var sport = link.getAttribute('data-sport');
    if (sport) params.sport = sport;
    var ticket = ++pending;

    body.classList.add('is-loading');
    body.setAttribute('aria-busy', 'true');

    window.axios.get(root.getAttribute('data-api'), { params: params, headers: { Accept: 'application/json' } })
      .then(function (res) {
        if (ticket !== pending) return;
        var data = res.data && res.data.data;
        if (!data || !data.html) throw new Error('empty');
        body.innerHTML = data.html;
        window.history.replaceState(null, '', link.getAttribute('href'));
        var active = body.querySelector(sport ? '.ydr-sport.is-active' : '.ydr-tab.is-active');
        if (active) active.focus({ preventScroll: true });
      })
      .catch(function () {
        if (ticket === pending) toast('Could not load results. Please try again.');
      })
      .then(function () {
        if (ticket !== pending) return;
        body.classList.remove('is-loading');
        body.removeAttribute('aria-busy');
      });
  }

  function toggle(button) {
    var open = button.getAttribute('aria-expanded') !== 'true';
    body.querySelectorAll('[data-ydr-extra]').forEach(function (item) { item.hidden = !open; });
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    button.textContent = open ? 'Show less' : button.getAttribute('data-more');
  }

  root.addEventListener('click', function (event) {
    var more = event.target.closest('[data-ydr-more]');
    if (more) return toggle(more);

    var link = event.target.closest('[data-ydr-nav]');
    if (!link || !window.axios || event.metaKey || event.ctrlKey || event.shiftKey) return;
    event.preventDefault();
    load(link);
  });
})();
