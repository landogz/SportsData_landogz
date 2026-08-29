/**
 * Admin mega menu — client-side filter + keyboard.
 */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  ready(function () {
    var trigger = document.getElementById('ammTrigger');
    var panel = document.getElementById('ammPanel');
    var backdrop = document.getElementById('ammBackdrop');
    var search = document.getElementById('ammSearch');
    var closeBtn = document.getElementById('ammClose');
    var emptyEl = document.getElementById('ammEmpty');
    if (!trigger || !panel || !search) return;

    var items = Array.prototype.slice.call(panel.querySelectorAll('.amm-item'));
    var groups = Array.prototype.slice.call(panel.querySelectorAll('.amm-group'));
    var activeIndex = -1;
    var open = false;

    function visibleItems() {
      return items.filter(function (el) {
        return !el.classList.contains('is-hidden');
      });
    }

    function clearActive() {
      items.forEach(function (el) { el.classList.remove('is-active'); });
      activeIndex = -1;
    }

    function setActive(idx) {
      var vis = visibleItems();
      clearActive();
      if (!vis.length) return;
      activeIndex = ((idx % vis.length) + vis.length) % vis.length;
      vis[activeIndex].classList.add('is-active');
      vis[activeIndex].scrollIntoView({ block: 'nearest' });
    }

    function filter(q) {
      q = String(q || '').trim().toLowerCase();
      var shown = 0;
      items.forEach(function (el) {
        if (!q) {
          el.classList.remove('is-hidden');
          shown++;
          return;
        }
        var hay = [
          el.getAttribute('data-amm-label') || '',
          el.getAttribute('data-amm-group') || '',
          el.getAttribute('data-amm-keywords') || '',
        ].join(' ');
        var ok = hay.indexOf(q) !== -1;
        el.classList.toggle('is-hidden', !ok);
        if (ok) shown++;
      });
      groups.forEach(function (g) {
        var any = g.querySelectorAll('.amm-item:not(.is-hidden)').length > 0;
        g.classList.toggle('is-hidden', !any);
      });
      if (emptyEl) emptyEl.hidden = shown > 0;
      clearActive();
      if (q && shown > 0) setActive(0);
    }

    function openPanel() {
      if (open) return;
      open = true;
      panel.hidden = false;
      if (backdrop) backdrop.hidden = false;
      trigger.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
      search.value = '';
      filter('');
      window.setTimeout(function () { search.focus(); }, 10);
    }

    function closePanel() {
      if (!open) return;
      open = false;
      panel.hidden = true;
      if (backdrop) backdrop.hidden = true;
      trigger.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
      clearActive();
      trigger.focus();
    }

    function togglePanel() {
      if (open) closePanel();
      else openPanel();
    }

    function isTypingTarget(el) {
      if (!el) return false;
      var tag = (el.tagName || '').toLowerCase();
      if (tag === 'input' || tag === 'textarea' || tag === 'select') return true;
      if (el.isContentEditable) return true;
      return false;
    }

    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      togglePanel();
    });
    if (closeBtn) closeBtn.addEventListener('click', closePanel);
    if (backdrop) backdrop.addEventListener('click', closePanel);

    search.addEventListener('input', function () {
      filter(search.value);
    });

    search.addEventListener('keydown', function (e) {
      var vis = visibleItems();
      if (e.key === 'Escape') {
        e.preventDefault();
        closePanel();
        return;
      }
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        setActive(activeIndex < 0 ? 0 : activeIndex + 1);
        return;
      }
      if (e.key === 'ArrowUp') {
        e.preventDefault();
        setActive(activeIndex < 0 ? vis.length - 1 : activeIndex - 1);
        return;
      }
      if (e.key === 'Enter') {
        var target = panel.querySelector('.amm-item.is-active') || vis[0];
        if (target && target.href) {
          e.preventDefault();
          window.location.href = target.href;
        }
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && open) {
        e.preventDefault();
        closePanel();
        return;
      }
      var metaK = (e.key === 'k' || e.key === 'K') && (e.metaKey || e.ctrlKey);
      var slash = e.key === '/' && !e.metaKey && !e.ctrlKey && !e.altKey;
      if (!metaK && !slash) return;
      if (isTypingTarget(e.target) && !open) return;
      e.preventDefault();
      openPanel();
    });
  });
})();
