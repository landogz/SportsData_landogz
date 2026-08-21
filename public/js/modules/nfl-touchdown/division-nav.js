/**
 * NFL Touchdown 2026 — division hero select/strip scrolls to #division_N.
 * Does not filter or hide teams (one page).
 */
(function () {
  'use strict';

  var cfg = window.NFL_TOUCHDOWN_2026 || {};
  var selectEl = document.querySelector('[data-nfl-division-select]');
  var yearEl = document.querySelector('[data-nfl-year-select]');
  var badgeCode = document.querySelector('[data-nfl-div-badge-code]');
  var badgeName = document.querySelector('[data-nfl-div-badge-name]');
  var badge = document.querySelector('[data-nfl-div-badge]');
  var heroLogo = document.querySelector('[data-nfl-hero-logo]');

  function findDivision(anchorId) {
    var list = cfg.divisions || [];
    for (var i = 0; i < list.length; i++) {
      if (list[i].id === anchorId) return list[i];
    }
    return null;
  }

  function setActiveChip(anchorId) {
    document.querySelectorAll('[data-nfl-div-chip]').forEach(function (btn) {
      var on = btn.getAttribute('data-nfl-div-chip') === anchorId;
      btn.classList.toggle('is-active', on);
      btn.setAttribute('aria-pressed', on ? 'true' : 'false');
    });
  }

  function applyBranding(div) {
    if (!div) {
      if (badgeCode) badgeCode.textContent = 'NFL';
      if (badgeName) badgeName.textContent = 'All divisions';
      if (badge) badge.classList.add('is-prestige');
      setActiveChip('');
      return;
    }
    if (badgeCode) badgeCode.textContent = div.conference || div.short || 'NFL';
    if (badgeName) badgeName.textContent = div.name || 'Division';
    if (badge) {
      badge.classList.toggle('is-prestige', String(div.conference || '').toUpperCase() === 'NFC');
    }
    if (heroLogo && div.logo) {
      var src = String(div.logo);
      if (src.indexOf('http') !== 0 && src.charAt(0) !== '/') {
        src = '/' + src.replace(/^\//, '');
      }
      heroLogo.src = src;
      heroLogo.alt = div.conference || div.name || 'NFL';
    }
    setActiveChip(div.id);
    if (selectEl && selectEl.value !== div.id) {
      selectEl.value = div.id;
    }
  }

  function scrollToDivision(anchorId) {
    if (!anchorId) {
      applyBranding(null);
      if (window.scrollTo) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } else {
        window.scrollTo(0, 0);
      }
      return;
    }
    var target = document.getElementById(anchorId);
    if (!target) return;
    applyBranding(findDivision(anchorId));
    try {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (e) {
      target.scrollIntoView(true);
    }
  }

  if (yearEl) {
    yearEl.addEventListener('change', function () {
      var href = yearEl.value;
      if (href) window.location.href = href;
    });
  }

  if (selectEl) {
    selectEl.addEventListener('change', function () {
      scrollToDivision(selectEl.value || '');
    });
  }

  document.querySelectorAll('[data-nfl-div-chip]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      scrollToDivision(btn.getAttribute('data-nfl-div-chip') || '');
    });
  });

  document.querySelectorAll('a[href^="#division_"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var href = link.getAttribute('href') || '';
      var id = href.replace(/^#/, '');
      if (!id || !document.getElementById(id)) return;
      e.preventDefault();
      scrollToDivision(id);
    });
  });
})();
