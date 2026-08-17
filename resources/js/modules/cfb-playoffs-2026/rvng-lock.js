/**
 * CFB Playoffs 2026 — guest RVNG column lock.
 * Covers the full schedule-table RVNG column (played + series + upcoming).
 * Clipped to the table so it does not run into Live Odds.
 */
(function () {
  'use strict';

  var cfg = window.CFB_PLAYOFFS_2026 || {};
  var loginUrl = cfg.loginUrl || '/login';
  var timer = null;

  function isHidden(el) {
    if (!el) return true;
    if (el.closest('.cfb-team-bundle.is-hidden')) return true;
    if (el.closest('[data-cfb-team-card].is-hidden')) return true;
    if (el.offsetParent === null && el.getClientRects().length === 0) return true;
    return false;
  }

  function visibleRows(table) {
    var rows = [];
    table.querySelectorAll('tbody tr').forEach(function (tr) {
      if (tr.style.display === 'none') return;
      if (window.getComputedStyle(tr).display === 'none') return;
      if (!tr.querySelector('td:last-child')) return;
      rows.push(tr);
    });
    return rows;
  }

  function rvngCell(row) {
    return row.querySelector('td:last-child');
  }

  function placeOne(table) {
    if (isHidden(table)) return;

    var rows = visibleRows(table);
    if (!rows.length) return;

    var firstCell = rvngCell(rows[0]);
    var lastCell = rvngCell(rows[rows.length - 1]);
    var card = table.closest('[data-cfb-team-card]');
    if (!firstCell || !lastCell || !card) return;

    var firstRect = firstCell.getBoundingClientRect();
    var lastRect = lastCell.getBoundingClientRect();
    var tableRect = table.getBoundingClientRect();
    var cardRect = card.getBoundingClientRect();
    if (firstRect.width < 8 || firstRect.height < 4) return;

    var bottom = Math.min(lastRect.bottom, tableRect.bottom);
    var height = bottom - firstRect.top;
    if (height < 4) return;

    var overlay = document.createElement('div');
    overlay.className = 'rvng-overlay is-placed';
    overlay.setAttribute('data-cfb-rvng-lock', '1');
    overlay.setAttribute('role', 'button');
    overlay.setAttribute('tabindex', '0');
    overlay.setAttribute('aria-label', 'Login to view revenge column');
    overlay.onclick = function () {
      window.location.href = loginUrl;
    };
    overlay.onkeydown = function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        window.location.href = loginUrl;
      }
    };

    overlay.style.left = (firstRect.left - cardRect.left) + 'px';
    overlay.style.top = (firstRect.top - cardRect.top) + 'px';
    overlay.style.width = firstRect.width + 'px';
    overlay.style.height = height + 'px';

    card.appendChild(overlay);
    card.classList.add('loaded');
  }

  function placeAll() {
    document.querySelectorAll('.rvng-overlay').forEach(function (el) {
      el.remove();
    });
    document.querySelectorAll('[data-cfb-team-card] table.table_ou').forEach(placeOne);
  }

  function schedule() {
    window.clearTimeout(timer);
    timer = window.setTimeout(placeAll, 80);
  }

  function boot() {
    if (String(cfg.access || '').toLowerCase() === 'paid') return;

    if (document.readyState === 'complete') {
      schedule();
    } else {
      window.addEventListener('load', function () {
        window.setTimeout(placeAll, 160);
      });
    }

    document.addEventListener('cfb:conference', schedule);
    document.addEventListener('cfb:card-mode', schedule);
    window.addEventListener('resize', schedule);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
