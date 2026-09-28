/**
 * Homepage V2 — Romper Lobby marquee carousel (scoped to [data-hv2-lobby]).
 */
(function () {
  'use strict';

  function initCarousel(root) {
    var slides = Array.prototype.slice.call(root.querySelectorAll('.rr-marquee-slide'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('[data-hv2-marquee-dot]'));
    var section = root.closest('[data-hv2-lobby]');
    var bodyEl = section ? section.querySelector('[data-hv2-marquee-body]') : null;
    if (slides.length < 2) return;

    var i = 0;
    var timer = null;

    function setBody(idx) {
      if (!bodyEl) return;
      var slide = slides[idx];
      var caption = slide ? String(slide.getAttribute('data-hv2-marquee-caption') || '') : '';
      bodyEl.textContent = caption;
      if (caption) bodyEl.removeAttribute('hidden');
      else bodyEl.setAttribute('hidden', 'hidden');
    }

    function go(n) {
      i = (n + slides.length) % slides.length;
      slides.forEach(function (el, idx) {
        el.classList.toggle('is-active', idx === i);
      });
      dots.forEach(function (el, idx) {
        el.classList.toggle('is-active', idx === i);
      });
      setBody(i);
    }

    function next() { go(i + 1); }

    function start() {
      stop();
      timer = setInterval(next, 4500);
    }

    function stop() {
      if (timer) clearInterval(timer);
      timer = null;
    }

    dots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        var n = parseInt(dot.getAttribute('data-hv2-marquee-dot'), 10);
        if (isNaN(n)) return;
        go(n);
        start();
      });
    });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    setBody(0);
    start();
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-hv2-lobby] [data-hv2-marquee-carousel]').forEach(initCarousel);
  });
})();
