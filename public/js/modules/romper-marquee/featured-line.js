(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3200 : 2200,
    });
  }

  function initFeaturedLine() {
    var form = document.querySelector('[data-rmq-featured-line]');
    if (!form || typeof axios === 'undefined') return;

    var saveBtn = form.querySelector('[data-rmq-line-save]');
    var priceEl = form.querySelector('[data-rmq-line-price]');
    var typeEl = form.querySelector('[data-rmq-line-type]');
    var beatEl = form.querySelector('[data-rmq-line-beat]');
    var url = form.getAttribute('data-rmq-featured-line-url') || '';
    if (!saveBtn || url === '') return;

    function payload() {
      return {
        price: priceEl ? String(priceEl.value || '').trim() : '',
        wager_type: typeEl ? String(typeEl.value || '').trim() : '',
        line: beatEl ? String(beatEl.value || '').trim() : '',
      };
    }

    function apply(data) {
      if (!data) return;
      if (priceEl && data.price != null) priceEl.value = data.price;
      if (typeEl && data.wager_type != null) typeEl.value = data.wager_type;
      if (beatEl && data.line != null) beatEl.value = data.line;
    }

    saveBtn.addEventListener('click', function () {
      saveBtn.disabled = true;
      saveBtn.textContent = 'Saving…';
      axios.put(url, payload()).then(function (res) {
        if (!res.data || !res.data.status) {
          throw new Error((res.data && res.data.message) || 'Save failed');
        }
        apply(res.data.data || {});
        toast('success', (res.data && res.data.message) || 'Featured pick line saved');
      }).catch(function (err) {
        var msg = (err.response && err.response.data && err.response.data.message) || err.message || 'Unable to save';
        toast('error', msg);
      }).finally(function () {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Save pick line';
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFeaturedLine);
  } else {
    initFeaturedLine();
  }
})();
