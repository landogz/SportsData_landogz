(function () {
  const cfg = window.__MATRIX_OVERVIEW__ || {};
  const snapshotUrl = cfg.snapshotUrl || '/api/mlb/matrix-snapshot';
  const snapshotMs = 60000;

  const tags = document.querySelectorAll('[data-matrix-tag]');
  const gallery = document.getElementById('matrix-gallery');
  const galleryOpenBtn = document.querySelector('[data-matrix-gallery-open]');
  const galleryCloseBtns = document.querySelectorAll('[data-matrix-gallery-close]');
  const lightbox = document.getElementById('matrix-lightbox');
  const lightboxImg = document.getElementById('matrix-lightbox-img');
  const lightboxCaption = document.getElementById('matrix-lightbox-caption');
  const lightboxCloseBtns = document.querySelectorAll('[data-matrix-lightbox-close]');
  const lightboxTriggers = document.querySelectorAll('[data-matrix-lightbox]');

  tags.forEach((tag) => {
    tag.addEventListener('click', () => {
      tags.forEach((t) => t.classList.remove('active'));
      tag.classList.add('active');
    });
  });

  function openGallery() {
    if (!gallery) return;
    gallery.classList.remove('hidden');
    gallery.setAttribute('aria-hidden', 'false');
    tags.forEach((t) => t.classList.remove('active'));
    galleryOpenBtn?.classList.add('active');
    gallery.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function closeGallery() {
    if (!gallery) return;
    gallery.classList.add('hidden');
    gallery.setAttribute('aria-hidden', 'true');
    galleryOpenBtn?.classList.remove('active');
  }

  galleryOpenBtn?.addEventListener('click', openGallery);
  galleryCloseBtns.forEach((btn) => btn.addEventListener('click', closeGallery));

  function openLightbox(src, caption) {
    if (!lightbox || !lightboxImg) return;
    lightboxImg.src = src;
    lightboxImg.alt = caption || 'Matrix screenshot';
    if (lightboxCaption) lightboxCaption.textContent = caption || '';
    lightbox.classList.remove('hidden');
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.classList.add('hidden');
    lightbox.setAttribute('aria-hidden', 'true');
    if (lightboxImg) lightboxImg.src = '';
    document.body.style.overflow = '';
  }

  lightboxTriggers.forEach((btn) => {
    btn.addEventListener('click', () => {
      const src = btn.getAttribute('data-matrix-lightbox');
      const caption = btn.getAttribute('data-matrix-caption') || '';
      if (src) openLightbox(src, caption);
    });
  });

  lightboxCloseBtns.forEach((btn) => btn.addEventListener('click', closeLightbox));

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeLightbox();
      closeGallery();
    }
  });

  function setText(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
  }

  function formatLiveDollars(n) {
    const v = Math.abs(Number(n) || 0);
    return v.toLocaleString();
  }

  function applyHeroWlFromMetrics(metrics) {
    const ytd = metrics?.today?.ytd || {};
    setText('globalWin', Number(ytd.w ?? 0));
    setText('globalLoss', Number(ytd.l ?? 0));
    const pnl = metrics?.today?.pnl || {};
    const liveBtn = document.getElementById('matrixHeroLiveBtn');
    if (liveBtn && pnl.dollars != null) {
      liveBtn.textContent = `Today Live $${formatLiveDollars(pnl.dollars)}`;
    }
  }

  function applyHeroWlFromScoreboard(sb) {
    if (!sb) return;
    setText('globalWin', Number(sb.season_w ?? sb.seasonW ?? 0));
    setText('globalLoss', Number(sb.season_l ?? sb.seasonL ?? 0));
  }

  async function fetchMatrixSnapshot() {
    try {
      const res = await fetch(`${snapshotUrl}?grading=1`, {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
      });
      if (!res.ok) return;
      const data = await res.json();
      if (data.gradingMetrics) {
        applyHeroWlFromMetrics(data.gradingMetrics);
        return;
      }
      if (data.pnlToday) {
        applyHeroWlFromMetrics({ today: data.pnlToday, yesterday: data.pnlYesterday || {} });
        return;
      }
      applyHeroWlFromScoreboard(data.scoreboard);
    } catch (err) {
      console.error('[mlb2026-matrix] snapshot error:', err);
    }
  }

  if (cfg.isViewingToday !== false) {
    fetchMatrixSnapshot();
    setInterval(fetchMatrixSnapshot, snapshotMs);
  }
})();
