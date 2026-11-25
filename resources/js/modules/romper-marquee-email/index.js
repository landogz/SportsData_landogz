(function () {
  var select = document.querySelector('[data-rme-recipients]');
  var nameEl = document.querySelector('.rme-hero-name');
  if (!select || !nameEl) {
    return;
  }

  function firstNameFromOption(option) {
    var name = (option.getAttribute('data-name') || '').trim();
    if (name !== '') {
      return name.split(/\s+/)[0] || name;
    }
    var email = (option.getAttribute('data-email') || option.textContent || '').trim();
    var at = email.indexOf('@');
    return at > 0 ? email.slice(0, at) : '';
  }

  function syncName() {
    var option = select.selectedOptions && select.selectedOptions[0];
    if (!option) {
      return;
    }
    var first = firstNameFromOption(option);
    if (first !== '') {
      nameEl.textContent = first;
    }
  }

  select.addEventListener('change', syncName);
  syncName();
})();
