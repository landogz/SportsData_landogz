(function () {
  var KEY = 'sd_picks_cart_v1';
  var DELIVERED_KEY = 'sd_picks_delivered_v1';
  var main = document.querySelector('main.main');
  if (!main) return;

  var csrf = main.getAttribute('data-csrf') || '';
  var memberRef = main.getAttribute('data-member-ref') || 'guest';
  var buyerName = main.getAttribute('data-buyer-name') || 'Guest';
  var recordUrl = main.getAttribute('data-record-url') || '/api/v1/picks/record-purchase';
  var helpUrl = main.getAttribute('data-help-url') || '/api/v1/picks/ask-help';

  function readCart() {
    try {
      var raw = localStorage.getItem(KEY);
      var list = raw ? JSON.parse(raw) : [];
      return Array.isArray(list) ? list : [];
    } catch (e) {
      return [];
    }
  }

  function writeCart(list) {
    localStorage.setItem(KEY, JSON.stringify(list));
  }

  function readDelivered() {
    try {
      var raw = localStorage.getItem(DELIVERED_KEY);
      var list = raw ? JSON.parse(raw) : [];
      return Array.isArray(list) ? list : [];
    } catch (e) {
      return [];
    }
  }

  function writeDelivered(list) {
    localStorage.setItem(DELIVERED_KEY, JSON.stringify(list));
  }

  // Local demo board: emptying the cart also drops staged + checked-out delivery cards.
  function clearCartAndDelivery() {
    writeCart([]);
    writeDelivered([]);
  }

  function catalogueIndex() {
    var el = document.getElementById('picks-delivery-catalogue');
    if (!el) return {};
    try {
      var rows = JSON.parse(el.textContent || '[]');
      var by = {};
      (rows || []).forEach(function (row) {
        var id = String(row.id || row.pick_id || row.group_key || '');
        if (id) by[id] = row;
        if (row.pick_id) by[String(row.pick_id)] = row;
        if (row.group_key) by[String(row.group_key)] = row;
      });
      return by;
    } catch (e) {
      return {};
    }
  }

  function enrichDeliveryItem(item, cat) {
    var hit = cat[String(item.id)] || cat[String(item.pick_id || '')] || cat[String(item.group_key || '')] || {};
    return {
      id: item.id,
      pick_id: item.pick_id || hit.pick_id || null,
      group_key: item.group_key || hit.group_key || null,
      title: item.title || hit.title || '',
      line: item.line || hit.line || '',
      sport: item.sport || hit.sport || '',
      expert: item.expert || hit.expert || '',
      expert_photo: item.expert_photo || hit.expert_photo || '',
      video_url: item.video_url || hit.video_url || '',
      stars: Number(item.stars != null ? item.stars : hit.stars || 0),
      rating_type: item.rating_type || hit.rating_type || '',
      analysis: hit.analysis || item.analysis || '',
      event_datetime: hit.event_datetime || item.event_datetime || '',
      bought_at: item.bought_at || stampEt(),
      pricing: item.pricing || 'prepaid',
      price: item.price,
      same_spot: !!item.same_spot,
      l10: item.l10 || hit.l10 || '',
      yday: item.yday || hit.yday || '',
    };
  }

  /** shortcut: sample W-L only until Ian also-bought API */
  function l10WinPct(l10) {
    var m = String(l10 || '').match(/(\d+)\s*-\s*(\d+)/);
    if (!m) return -1;
    var w = Number(m[1]);
    var l = Number(m[2]);
    var t = w + l;
    return t > 0 ? w / t : -1;
  }

  function mediaSlotHtml(row, size) {
    var w = size || 40;
    var video = String(row.video_url || '').trim();
    var photo = String(row.expert_photo || '').trim();
    if (video) {
      return (
        '<span class="upsell-media">' +
        '<video class="upsell-media-video" src="' +
        escapeAttr(video) +
        '"' +
        (photo ? ' poster="' + escapeAttr(photo) + '"' : '') +
        ' muted playsinline preload="metadata" controls width="' +
        w +
        '" height="' +
        w +
        '"></video></span>'
      );
    }
    if (photo) {
      return (
        '<span class="upsell-media"><img class="upsell-media-img" src="' +
        escapeAttr(photo) +
        '" alt="" width="' +
        w +
        '" height="' +
        w +
        '" loading="lazy" decoding="async"></span>'
      );
    }
    var initial = String(row.expert || '?').charAt(0).toUpperCase();
    return '<span class="upsell-media upsell-media-fallback" aria-hidden="true">' + escapeHtml(initial) + '</span>';
  }

  function upsellCardHtml(row, opts) {
    opts = opts || {};
    var metaParts = [];
    if (row.expert) metaParts.push(String(row.expert));
    if (row.sport) metaParts.push(String(row.sport));
    if (row.yday) metaParts.push("Y'day " + String(row.yday));
    if (row.l10) metaParts.push('L10 ' + String(row.l10));
    var metaBits = metaParts
      .map(function (bit) {
        return escapeHtml(bit);
      })
      .join(' · ');
    return (
      '<div class="card-stripe" aria-hidden="true"></div>' +
      '<div class="upsell-compact">' +
      mediaSlotHtml(row, 36) +
      '<div class="upsell-compact-body">' +
      '<div class="upsell-compact-meta">' +
      (metaBits || '—') +
      '</div>' +
      '<div class="upsell-compact-play">' +
      escapeHtml(row.line || row.title || '') +
      '</div>' +
      '<div class="upsell-compact-rating"><span class="stars" aria-hidden="true">' +
      renderStars(row.stars) +
      '</span>' +
      (row.rating_type
        ? '<span class="rating-label">' + escapeHtml(String(row.rating_type).toUpperCase()) + '</span>'
        : '') +
      '</div></div>' +
      '<div class="card-buy"><button type="button" class="btn-buy btn-prepaid js-add-cart" data-pricing="prepaid" data-pick-key="' +
      escapeAttr(row.id) +
      '" aria-label="Add ' +
      escapeAttr(row.line || row.title || 'Play') +
      ' to cart"><span class="buy-price">' +
      money(row.price_prepaid || row.price) +
      '</span><span class="buy-sub"><i class="fas fa-cart-plus buy-icon" aria-hidden="true"></i> Add</span></button></div>' +
      '</div>'
    );
  }

  function seedUpsellCard(card, row) {
    card.setAttribute('role', 'listitem');
    card.setAttribute('data-pick-id', row.pick_id != null ? String(row.pick_id) : '');
    card.setAttribute('data-group-key', row.group_key != null ? String(row.group_key) : '');
    card.setAttribute('data-title', row.title || '');
    card.setAttribute('data-line', row.line || '');
    card.setAttribute('data-expert', row.expert || '');
    card.setAttribute('data-sport', row.sport || '');
    card.setAttribute('data-stars', String(row.stars || 0));
    card.setAttribute('data-rating-type', row.rating_type || '');
    card.setAttribute('data-price', String(row.price || 0));
    card.setAttribute('data-price-prepaid', String(row.price_prepaid || 0));
    card.setAttribute('data-same-spot', '0');
  }

  function formatEventDate(iso) {
    if (!iso) return '—';
    try {
      var d = new Date(String(iso).replace(' ', 'T'));
      if (isNaN(d.getTime())) return String(iso).slice(0, 10);
      return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    } catch (e) {
      return String(iso).slice(0, 10);
    }
  }

  function formatEventTime(iso) {
    if (!iso) return '—';
    try {
      var d = new Date(String(iso).replace(' ', 'T'));
      if (isNaN(d.getTime())) return '—';
      return d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    } catch (e) {
      return '—';
    }
  }

  function gradeLineHtml(line) {
    var raw = String(line || '').trim();
    if (!raw) return '<span class="delivery-grade-play">—</span>';
    var legs = raw.split(/\s*\/\s*/).map(function (s) { return s.trim(); }).filter(Boolean);
    if (legs.length < 2) {
      return '<span class="delivery-grade-play">' + escapeHtml(raw) + '</span>';
    }
    return (
      '<ul class="delivery-grade-legs" aria-label="Legs at purchase">' +
      legs
        .map(function (leg) {
          return '<li class="delivery-grade-leg">' + escapeHtml(leg) + '</li>';
        })
        .join('') +
      '</ul>'
    );
  }

  function deliveryCardHtml(item) {
    var analysis = String(item.analysis || '').trim();
    if (!analysis) analysis = 'Analysis posting soon.';
    var clamp = analysis.length > 280;
    var ratingType = item.rating_type ? String(item.rating_type).toUpperCase() : '';
    var preview = !!item.is_cart_preview;
    var bylineParts = [];
    if (item.expert) bylineParts.push(escapeHtml(String(item.expert)));
    if (item.sport) bylineParts.push(escapeHtml(String(item.sport)));
    if (item.l10) bylineParts.push('L10 ' + escapeHtml(String(item.l10)));
    if (item.yday) bylineParts.push("Y'day " + escapeHtml(String(item.yday)));
    var stampLabel = preview ? 'Added' : 'Bought';
    var lineLabel = preview ? 'Line in cart' : 'Line at purchase';
    var lineTitle = preview
      ? 'Line staged in cart — grades after checkout'
      : 'Line at time of purchase — grade against this';
    return (
      '<article class="delivery-card' + (preview ? ' is-cart-preview' : '') + '">' +
      '<div class="delivery-card-top">' +
      '<div class="delivery-card-main">' +
      '<div class="delivery-meta-table" role="group" aria-label="Play header">' +
      '<div><span class="dm-label">Date</span><span class="dm-value">' + escapeHtml(formatEventDate(item.event_datetime)) + '</span></div>' +
      '<div><span class="dm-label">Event</span><span class="dm-value">' + escapeHtml(item.sport || '—') + '</span></div>' +
      '<div><span class="dm-label">Time</span><span class="dm-value">' + escapeHtml(formatEventTime(item.event_datetime)) + '</span></div>' +
      '<div><span class="dm-label">Rating</span><span class="dm-value dm-rating"><span class="stars" aria-hidden="true">' +
      renderStars(item.stars) +
      '</span>' +
      (ratingType ? '<span class="delivery-rating-chip">' + escapeHtml(ratingType) + '</span>' : '') +
      '</span></div>' +
      '</div>' +
      '<h3 class="delivery-title">' + escapeHtml(item.title || 'Play') + '</h3>' +
      '<div class="delivery-byline-row">' +
      mediaSlotHtml(item, 44) +
      '<p class="delivery-byline">' +
      (bylineParts.join(' · ') || '—') +
      '</p></div>' +
      '</div>' +
      '<div class="delivery-grade-line" title="' + escapeAttr(lineTitle) + '">' +
      '<span class="delivery-grade-label">' + escapeHtml(lineLabel) + '</span>' +
      gradeLineHtml(item.line) +
      '<span class="grade-at-buy-chip">Grade at buy</span>' +
      (item.bought_at
        ? '<span class="delivery-bought"><span class="delivery-bought-label">' +
          stampLabel +
          '</span> ' +
          escapeHtml(item.bought_at) +
          '</span>'
        : '') +
      '</div>' +
      '</div>' +
      '<div class="delivery-analysis"><h4>Analysis</h4><p' +
      (clamp ? ' class="is-clamped"' : '') +
      '>' +
      escapeHtml(analysis) +
      '</p>' +
      (clamp
        ? '<button type="button" class="delivery-analysis-toggle" aria-expanded="false">Read more</button>'
        : '') +
      '</div>' +
      '</article>'
    );
  }

  function catalogueRows(cat) {
    var seen = {};
    var rows = [];
    Object.keys(cat).forEach(function (key) {
      var row = cat[key];
      if (!row || !row.id || seen[String(row.id)]) return;
      seen[String(row.id)] = true;
      rows.push(row);
    });
    return rows;
  }

  function ownedKeys(delivered) {
    var owned = {};
    delivered.forEach(function (d) {
      owned[String(d.id)] = true;
      if (d.pick_id) owned[String(d.pick_id)] = true;
      if (d.group_key) owned[String(d.group_key)] = true;
    });
    return owned;
  }

  function isOwned(row, owned) {
    return (
      owned[String(row.id)] ||
      owned[String(row.pick_id || '')] ||
      owned[String(row.group_key || '')]
    );
  }

  function fillUpsellBox(box, emptyEl, rows) {
    if (!box) return;
    box.innerHTML = '';
    if (!rows.length) {
      if (emptyEl) emptyEl.hidden = false;
      return;
    }
    if (emptyEl) emptyEl.hidden = true;
    rows.forEach(function (row) {
      var card = document.createElement('article');
      card.className = 'pick-card delivery-upsell-card is-compact';
      card.innerHTML = upsellCardHtml(row);
      seedUpsellCard(card, row);
      box.appendChild(card);
    });
  }

  function renderDelivery() {
    var box = document.getElementById('delivery-picks');
    var empty = document.getElementById('delivery-empty');
    var sameBox = document.getElementById('delivery-same-sport');
    var sameEmpty = document.getElementById('delivery-same-sport-empty');
    var alsoBox = document.getElementById('delivery-also-added');
    var alsoEmpty = document.getElementById('delivery-also-added-empty');
    if (!box) return;

    var cat = catalogueIndex();
    var delivered = readDelivered().map(function (row) {
      return enrichDeliveryItem(row, cat);
    });
    // Cart lens: preview Plays + feed More/Also until checkout stamps real delivery.
    var lens = delivered;
    if (!lens.length) {
      lens = readCart().map(function (row) {
        var item = enrichDeliveryItem(row, cat);
        item.is_cart_preview = true;
        return item;
      });
    }

    box.innerHTML = '';
    if (!lens.length) {
      if (empty) empty.hidden = false;
      fillUpsellBox(sameBox, sameEmpty, []);
      fillUpsellBox(alsoBox, alsoEmpty, []);
      return;
    }
    if (empty) empty.hidden = true;
    lens.forEach(function (item) {
      var wrap = document.createElement('div');
      wrap.innerHTML = deliveryCardHtml(item);
      box.appendChild(wrap.firstChild);
    });

    var sports = {};
    var experts = {};
    lens.forEach(function (d) {
      if (d.sport) sports[String(d.sport).toUpperCase()] = true;
      if (d.expert) experts[String(d.expert).toUpperCase()] = true;
    });
    var owned = ownedKeys(lens);
    var all = catalogueRows(cat);

    var more = all.filter(function (row) {
      if (isOwned(row, owned)) return false;
      return !!sports[String(row.sport || '').toUpperCase()];
    });
    fillUpsellBox(sameBox, sameEmpty, more.slice(0, 6));

    // Also added: buyers of this capper also added — prefer other cappers, rank by L10.
    var sameIds = {};
    more.slice(0, 6).forEach(function (m) {
      sameIds[String(m.id)] = true;
    });
    var also = all
      .filter(function (row) {
        if (isOwned(row, owned)) return false;
        if (sameIds[String(row.id)]) return false;
        return true;
      })
      .sort(function (a, b) {
        var aOther = experts[String(a.expert || '').toUpperCase()] ? 0 : 1;
        var bOther = experts[String(b.expert || '').toUpperCase()] ? 0 : 1;
        if (bOther !== aOther) return bOther - aOther;
        return l10WinPct(b.l10) - l10WinPct(a.l10);
      });
    fillUpsellBox(alsoBox, alsoEmpty, also.slice(0, 6));
  }

  function money(n) {
    return '$' + Number(n || 0).toFixed(2);
  }

  function toast(msg, ok) {
    if (!window.Swal || !Swal.fire) return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: ok ? 'success' : 'error',
      title: msg,
      showConfirmButton: false,
      timer: 2400,
      timerProgressBar: true,
      background: '#ffffff',
      color: '#0e1528',
      iconColor: ok ? '#1f9d63' : '#d64545',
    });
  }

  function notifyCard(opts) {
    if (!window.Swal || !Swal.fire) return Promise.resolve();
    return Swal.fire({
      icon: opts.icon || 'success',
      title: opts.title || '',
      html: opts.html || opts.text || '',
      showCancelButton: !!opts.showCancel,
      confirmButtonText: opts.confirmText || 'OK',
      cancelButtonText: opts.cancelText || 'Close',
      showDenyButton: !!opts.denyText,
      denyButtonText: opts.denyText || '',
      background: '#ffffff',
      color: '#0e1528',
      confirmButtonColor: '#e83a2c',
      cancelButtonColor: '#e5e7eb',
      denyButtonColor: '#ff7a3d',
      customClass: {
        popup: 'picks-notify-card',
        title: 'picks-notify-title',
        htmlContainer: 'picks-notify-body',
      },
    });
  }

  function stampEt() {
    try {
      return new Intl.DateTimeFormat('en-US', {
        timeZone: 'America/New_York',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
      })
        .format(new Date())
        .replace(',', '') + ' ET';
    } catch (e) {
      return new Date().toISOString();
    }
  }

  function cardFromButton(btn) {
    var card = btn.closest('article.pick-card');
    if (!card) return null;
    var pricing = btn.getAttribute('data-pricing') || 'prepaid';
    var price = Number(card.getAttribute('data-price') || 0);
    var prepaid = Number(card.getAttribute('data-price-prepaid') || 0);
    var amount = pricing === 'paw' ? price : prepaid;
    return {
      id: card.getAttribute('data-pick-id') || card.getAttribute('data-group-key') || btn.getAttribute('data-pick-key'),
      pick_id: card.getAttribute('data-pick-id') || null,
      group_key: card.getAttribute('data-group-key') || null,
      title: card.getAttribute('data-title') || '',
      line: card.getAttribute('data-line') || '',
      expert: card.getAttribute('data-expert') || '',
      sport: card.getAttribute('data-sport') || '',
      stars: Number(card.getAttribute('data-stars') || 0),
      rating_type: card.getAttribute('data-rating-type') || '',
      same_spot: card.getAttribute('data-same-spot') === '1',
      pricing: pricing,
      price: amount,
      price_paw: price,
      price_prepaid: prepaid,
      // Grade-challenge wedge: buy time is real; last hour / close wait for feed.
      bought_at: stampEt(),
      last_hour: null,
      closing_line: null,
    };
  }

  function isPurchaseView() {
    if (window.PicksTabs && typeof window.PicksTabs.current === 'function') {
      return window.PicksTabs.current() === 'purchase';
    }
    return /\/picks\/purchase(?:\/|\?|$)/.test(window.location.pathname + window.location.search);
  }

  function cartRowMatches(row, item) {
    if (!row || !item) return false;
    if (row.id != null && item.id != null && String(row.id) === String(item.id)) return true;
    if (row.pick_id && item.pick_id && String(row.pick_id) === String(item.pick_id)) return true;
    if (row.group_key && item.group_key && String(row.group_key) === String(item.group_key)) return true;
    return false;
  }

  function addItem(item) {
    var list = readCart();
    var already = list.some(function (row) {
      return cartRowMatches(row, item);
    });
    if (already) {
      toast('Already added', false);
      return;
    }
    // One card charge covers the whole cart, and a Pay After Win hold and a
    // Pre-Paid charge cannot be the same transaction. So a cart is all one or
    // all the other. Refuse the mix here, while it is one click to undo —
    // not at checkout, where the buyer has already typed a card in.
    var wanted = item.pricing || 'prepaid';
    var clashes = list.some(function (row) {
      return (row.pricing || 'prepaid') !== wanted;
    });
    if (clashes) {
      toast(
        wanted === 'paw'
          ? 'Your cart holds Pre-Paid plays. Check those out first, then add Pay After Win.'
          : 'Your cart holds Pay After Win plays. Check those out first, then add Pre-Paid.',
        false
      );
      return;
    }
    // Same-spot stays at the front.
    if (item.same_spot) list.unshift(item);
    else list.push(item);
    writeCart(list);
    render();
    pulseBadges();
    // Stay on /picks/purchase when adding from More Plays / Also added.
    if (isPurchaseView()) {
      var block = document.getElementById('purchase-checkout-block');
      if (block) {
        try {
          block.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } catch (e) {}
      }
    } else {
      openSlip();
    }
    toast('Added to cart', true);
  }

  function removeItem(id) {
    var next = readCart().filter(function (row) {
      return String(row.id) !== String(id);
    });
    if (!next.length) {
      clearCartAndDelivery();
    } else {
      writeCart(next);
    }
    render();
  }

  function renderStars(n) {
    n = Math.max(0, Math.min(5, Number(n) || 0));
    return '★'.repeat(n) + '☆'.repeat(5 - n);
  }

  function slipCardHtml(item) {
    return (
      '<div class="bs-card-header">' +
      '<span class="bs-card-sport">' + escapeHtml(item.sport || 'Play') + ' · ' + escapeHtml(item.expert || '') + '</span>' +
      '<div class="slct-place">' +
      '<span class="team-name">' + escapeHtml(item.line || item.title || 'Play') + '</span>' +
      '<span class="attherate">@</span>' +
      '<span class="bet-ratio">' + money(item.price) + '</span>' +
      '</div>' +
      '<button type="button" class="slip-dlt btn-remove" data-id="' + escapeAttr(item.id) + '" aria-label="Remove play">' +
      '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
      '</button></div>' +
      '<div class="slct-match">' +
      '<span>' + escapeHtml(item.title || '') + '</span>' +
      (item.same_spot ? '<span class="same-spot-chip">Same spot</span>' : '') +
      '</div>' +
      '<div class="bs-card-footer">' +
      '<div class="bs-card-meta">' +
      '<span class="grade-at-buy-chip">Grade at buy</span> ' +
      '<span class="stars">' + renderStars(item.stars) + '</span>' +
      (item.rating_type ? ' · ' + escapeHtml(String(item.rating_type).toUpperCase()) : '') +
      ' · ' + escapeHtml(String(item.pricing || '').toUpperCase()) +
      (item.bought_at ? '<div class="cart-bought-at">Added · ' + escapeHtml(item.bought_at) + '</div>' : '') +
      '</div>' +
      '<div class="return-amount"><span class="text">Stake</span><span class="number">' + money(item.price) + '</span></div>' +
      '</div>'
    );
  }

  function renderList(containerId, emptyId) {
    var box = document.getElementById(containerId);
    if (!box) return;
    var list = readCart();
    var empty = emptyId
      ? document.getElementById(emptyId)
      : box.closest('.all-bs-card') && box.closest('.all-bs-card').querySelector('.js-slip-empty');
    var success = box.closest('.all-bs-card') && box.closest('.all-bs-card').querySelector('.js-slip-success');
    box.innerHTML = '';
    if (!list.length) {
      if (empty) empty.hidden = false;
      if (success) success.hidden = true;
      return;
    }
    if (empty) empty.hidden = true;
    if (success) success.hidden = true;
    list.forEach(function (item) {
      var row = document.createElement('div');
      row.className = 'single-bs-card' + (item.same_spot ? ' is-same-spot' : '');
      row.setAttribute('data-match-id', String(item.id));
      row.innerHTML = slipCardHtml(item);
      box.appendChild(row);
    });
  }

  function syncCheckoutEmptyCopy() {
    var empty = document.getElementById('purchase-cart-empty');
    var checkoutBlock = document.getElementById('purchase-checkout-block');
    if (!empty) return;
    var cartN = readCart().length;
    var deliveredN = readDelivered().length;
    empty.hidden = cartN > 0;
    if (checkoutBlock) {
      checkoutBlock.classList.toggle('is-empty-cart', cartN === 0);
      checkoutBlock.classList.toggle('has-delivered', deliveredN > 0);
    }
    var title = empty.querySelector('.checkout-empty-title');
    var note = empty.querySelector('.cart-note');
    if (cartN > 0) return;
    if (deliveredN > 0) {
      if (title) title.textContent = 'Nothing left to pay';
      if (note) {
        note.textContent =
          'Your Plays are delivered above. Add more from Today’s Picks anytime.';
      }
      return;
    }
    if (title) title.textContent = 'Cart empty';
    if (note) note.textContent = 'Add Plays from Today’s Picks, then pay here.';
  }

  function renderPurchaseList() {
    var box = document.getElementById('purchase-cart-lines');
    var empty = document.getElementById('purchase-cart-empty');
    if (!box) return;
    var list = readCart();
    box.innerHTML = '';
    syncCheckoutEmptyCopy();
    if (!list.length) {
      if (empty) empty.hidden = false;
      return;
    }
    if (empty) empty.hidden = true;
    list.forEach(function (item) {
      var pricing = String(item.pricing || '').toUpperCase();
      var metaBits = [];
      if (item.expert) metaBits.push(escapeHtml(String(item.expert)));
      if (item.sport) metaBits.push(escapeHtml(String(item.sport)));
      var row = document.createElement('article');
      row.className = 'cart-item' + (item.same_spot ? ' is-same-spot' : '');
      row.innerHTML =
        '<div class="cart-item-main">' +
        '<div class="cart-item-title">' + escapeHtml(item.title || 'Play') + '</div>' +
        '<div class="cart-item-play">' +
        '<span class="pick-field-label">Play</span>' +
        '<div class="cart-item-legs">' +
        gradeLineHtml(item.line) +
        '</div></div>' +
        '<div class="cart-item-meta">' +
        (metaBits.length ? '<span class="cart-item-byline">' + metaBits.join(' · ') + '</span>' : '') +
        (pricing
          ? '<span class="cart-pricing-chip is-' +
            escapeAttr(String(item.pricing || '').toLowerCase()) +
            '">' +
            escapeHtml(pricing) +
            '</span>'
          : '') +
        (item.same_spot ? '<span class="same-spot-chip">Same spot</span>' : '') +
        '</div></div>' +
        '<div class="cart-item-side">' +
        '<div class="cart-item-price">' + money(item.price) + '</div>' +
        '<button type="button" class="btn-remove" data-id="' +
        escapeAttr(item.id) +
        '" aria-label="Remove ' +
        escapeAttr(item.title || 'play') +
        ' from cart">' +
        '<i class="fas fa-trash-alt" aria-hidden="true"></i>' +
        '<span>Remove</span></button>' +
        '</div>';
      box.appendChild(row);
    });
  }

  function escapeHtml(s) {
    return String(s || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function escapeAttr(s) {
    return escapeHtml(s).replace(/'/g, '&#39;');
  }

  // Which sale rule applies to what is in the cart. addToCart refuses a cart
  // that mixes Pre-Paid and Pay After Win, so the first row decides. An empty
  // cart returns '' and the markup falls back to showing both rules.
  function saleTermsMode(list) {
    if (!list.length) return '';
    return (list[0].pricing || 'prepaid') === 'paw' ? 'paw' : 'prepaid';
  }

  function syncSaleTerms(list) {
    var mode = saleTermsMode(list);
    document.querySelectorAll('.js-sale-terms').forEach(function (el) {
      if (mode) el.setAttribute('data-sale-terms', mode);
      else el.removeAttribute('data-sale-terms');
    });
  }

  // The rule the checkout stated, repeated on the receipt. A disputed charge
  // is answered with what the buyer was told at the time; this is the half of
  // that answer we can still show after the sale.
  var RECEIPT_TERMS_STYLE =
    'margin:14px 0 0;padding-top:10px;border-top:1px solid #e3e6ef;' +
    'font-size:12.5px;line-height:1.5;color:#55607a;text-align:left;';

  function saleTermsReceipt(list) {
    var mode = saleTermsMode(list);
    if (mode === 'paw') {
      return '<p style="' + RECEIPT_TERMS_STYLE + '">Pay After Win: the hold is ' +
        'released in full if the play does not win. You are charged only on a win.</p>';
    }
    if (mode === 'prepaid') {
      return '<p style="' + RECEIPT_TERMS_STYLE + '">Pre-Paid is final sale ' +
        '&mdash; this purchase is not refundable.</p>';
    }
    return '';
  }

  function updateTotals() {
    var list = readCart();
    var sub = list.reduce(function (sum, row) {
      return sum + Number(row.price || 0);
    }, 0);
    var n = list.length;
    var due = money(sub);
    document.querySelectorAll('.js-slip-total').forEach(function (el) {
      el.textContent = due;
    });
    document.querySelectorAll('.js-slip-count').forEach(function (el) {
      el.textContent = String(n);
    });
    document.querySelectorAll('.js-slip-badge').forEach(function (el) {
      el.textContent = String(n);
      el.setAttribute('aria-label', n === 1 ? '1 play in cart' : n + ' plays in cart');
    });
    syncSaleTerms(list);
    syncCheckoutEmptyCopy();
    ['purchase-checkout-card', 'purchase-checkout-tokens'].forEach(function (id) {
      var btn = document.getElementById(id);
      if (!btn) return;
      btn.disabled = n === 0;
      btn.setAttribute('aria-disabled', n === 0 ? 'true' : 'false');
    });
  }

  function pulseBadges() {
    document.querySelectorAll('.js-slip-badge').forEach(function (el) {
      el.classList.remove('is-pulse');
      void el.offsetWidth;
      el.classList.add('is-pulse');
    });
  }

  function expandFloatingSlip() {
    var slip = document.querySelector('.picks-bet-slip--floating');
    if (!slip) return;
    slip.classList.remove('is-collapsed');
    var btn = slip.querySelector('.bet-slip-header');
    if (btn) btn.setAttribute('aria-expanded', 'true');
  }

  function showSlipSuccess() {
    document.querySelectorAll('.picks-bet-slip').forEach(function (slip) {
      var empty = slip.querySelector('.js-slip-empty');
      var success = slip.querySelector('.js-slip-success');
      var list = slip.querySelector('.js-slip-list');
      if (empty) empty.hidden = true;
      if (list) list.innerHTML = '';
      if (success) success.hidden = false;
    });
  }

  function syncCardCartLinks() {
    var list = readCart();
    var n = list.length;
    var shell = document.querySelector('.picks-shell');
    if (shell) shell.classList.toggle('has-cart-items', n > 0);
    document.querySelectorAll('.js-card-cart-link').forEach(function (link) {
      link.hidden = n === 0;
      var count = link.querySelector('.js-cart-count');
      if (count) count.textContent = n > 0 ? String(n) : '';
      link.setAttribute('aria-label', n > 0 ? 'View cart, ' + n + ' item' + (n === 1 ? '' : 's') : 'View cart');
    });
  }

  function render() {
    renderList('picks-slip-items');
    renderPurchaseList();
    renderDelivery();
    updateTotals();
    syncCardCartLinks();
    queueTokenQuote();
  }

  // render() runs on every cart touch, and a quote is a request. Coalesce
  // them so adding four picks in a row asks once, not four times.
  var quoteTimer = null;

  function queueTokenQuote() {
    if (!tokensConfigured()) return;
    if (quoteTimer) clearTimeout(quoteTimer);
    quoteTimer = setTimeout(function () {
      quoteTimer = null;
      refreshTokenQuote();
    }, 250);
  }

  function openSlip() {
    var slip = document.querySelector('.picks-bet-slip--floating');
    if (!slip) return;
    slip.hidden = false;
    expandFloatingSlip();
    renderList('picks-slip-items');
    updateTotals();
    if (window.PicksTabs && typeof window.PicksTabs.show === 'function') {
      var cur = window.PicksTabs.current && window.PicksTabs.current();
      if (cur && cur !== 'active') window.PicksTabs.show('active');
    }
    try {
      slip.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    } catch (e) {}
    var header = slip.querySelector('.bet-slip-header');
    if (header) {
      try {
        header.focus({ preventScroll: true });
      } catch (eFocus) {}
    }
  }

  /**
   * Whether this visitor is signed in, from the shell's data-auth attribute
   * (auth()->check() at render time). Worth asking before any request that
   * can only answer 401 for a guest: a refused request is correct, but it
   * still lands in the console as an error, and an error a visitor can do
   * nothing about teaches everyone to ignore the console.
   */
  function signedIn() {
    var shell = document.querySelector('.picks-shell');

    return !!shell && shell.getAttribute('data-auth') === '1';
  }

  function redirectToLogin(nextUrl) {
    var shell = document.querySelector('.picks-shell');
    var login = (shell && shell.getAttribute('data-login-url')) || '/login';
    var sep = login.indexOf('?') >= 0 ? '&' : '?';
    window.location.href = login + sep + 'redirect=' + encodeURIComponent(nextUrl || '/picks');
  }

  function authRequired(err, nextUrl) {
    var status = err && err.response && err.response.status;
    if (status === 401 || status === 419) {
      redirectToLogin(nextUrl);
      return true;
    }
    return false;
  }

  function goPurchaseCheckout(channel) {
    if (!readCart().length) {
      toast('Cart is empty', false);
      return;
    }
    var pay = channel === 'token' ? 'token' : 'card';
    var url = '/picks/purchase?pay=' + encodeURIComponent(pay);
    if (!signedIn()) {
      // Cart is in localStorage — survives login round-trip.
      redirectToLogin(url);
      return;
    }
    if (window.PicksTabs && typeof window.PicksTabs.show === 'function') {
      window.PicksTabs.show('purchase');
      try {
        if (window.history && window.history.replaceState) {
          window.history.replaceState({}, '', url);
        }
      } catch (e) {}
      var block = document.getElementById('purchase-checkout-block');
      if (block) {
        try {
          block.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (e2) {
          block.scrollIntoView(true);
        }
      }
      return;
    }
    window.location.href = url;
  }

  // ---- card payment -------------------------------------------------------
  // Present only when the gateway is configured; otherwise the old record-only
  // path still runs, so the page keeps working with no payment set up.
  function payConfigured() {
    return !!(window.SD_PAY && window.SD_PAY.clientKey && typeof Accept !== 'undefined');
  }

  function cardError(message) {
    var box = document.getElementById('sd-card-error');
    if (!box) {
      toast(message, false);
      return;
    }
    box.textContent = message;
    box.hidden = false;
  }

  function clearCardError() {
    var box = document.getElementById('sd-card-error');
    if (box) {
      box.hidden = true;
      box.textContent = '';
    }
  }

  function cardFields() {
    var number = document.getElementById('sd-card-number');
    var exp = document.getElementById('sd-card-exp');
    var cvc = document.getElementById('sd-card-cvc');
    var zip = document.getElementById('sd-card-zip');
    if (!number || !exp || !cvc) return null;

    // MM/YY or MMYY. Accept.js wants a 4-digit year.
    var digits = (exp.value || '').replace(/\D/g, '');
    var month = digits.slice(0, 2);
    var year = digits.slice(2);
    if (year.length === 2) year = String(new Date().getFullYear()).slice(0, 2) + year;

    return {
      cardNumber: (number.value || '').replace(/\D/g, ''),
      month: month,
      year: year,
      cardCode: (cvc.value || '').replace(/\D/g, ''),
      zip: zip ? (zip.value || '').trim() : '',
    };
  }

  // Wipe the inputs the moment we have a token. The token is useless to an
  // attacker; the digits sitting in the DOM are not.
  function wipeCardFields() {
    ['sd-card-number', 'sd-card-exp', 'sd-card-cvc', 'sd-card-zip'].forEach(function (id) {
      var el = document.getElementById(id);
      if (el) el.value = '';
    });
  }

  function tokeniseCard() {
    return new Promise(function (resolve, reject) {
      var card = cardFields();
      if (!card) {
        reject(new Error('The card form is missing from this page.'));
        return;
      }
      if (card.cardNumber.length < 13) { reject(new Error('Please enter a full card number.')); return; }
      if (card.month.length !== 2 || card.year.length !== 4) { reject(new Error('Please enter the expiry as MM/YY.')); return; }
      if (card.cardCode.length < 3) { reject(new Error('Please enter the CVC from the back of the card.')); return; }

      var settled = false;
      // Accept.js gives no timeout of its own; without this a dropped request
      // leaves the button spinning forever.
      var timer = setTimeout(function () {
        if (settled) return;
        settled = true;
        reject(new Error('The card check timed out. Please try again.'));
      }, 20000);

      Accept.dispatchData(
        {
          authData: { clientKey: window.SD_PAY.clientKey, apiLoginID: window.SD_PAY.apiLoginID },
          cardData: card,
        },
        function (response) {
          if (settled) return;
          settled = true;
          clearTimeout(timer);

          if (response && response.messages && response.messages.resultCode === 'Ok') {
            resolve(response.opaqueData);
            return;
          }
          // Accept.js reports its own validation problems here (bad number,
          // past expiry). Its wording is customer-safe enough to show.
          var text = 'We could not read that card. Please check the details.';
          try {
            text = response.messages.message.map(function (m) { return m.text; }).join(' ');
          } catch (e) {}
          reject(new Error(text));
        }
      );
    });
  }

  // ------------------------------------------------------------------
  // One key per checkout ATTEMPT.
  //
  // Eric, 2026-12-19. Reused on a retry, so a double-click or a dropped
  // connection is answered with the original outcome instead of charging
  // twice. Replaced after a DEFINITE decline, because that is a new attempt
  // with a new card - reusing it would replay the decline forever.
  //
  // Deliberately not replaced after an unconfirmed or in-review outcome:
  // those may still complete, and a fresh key on the retry is exactly how a
  // buyer gets charged twice for one cart.
  // ------------------------------------------------------------------
  var attemptKey = null;

  function currentAttemptKey() {
    if (!attemptKey) {
      attemptKey = newAttemptKey();
    }

    return attemptKey;
  }

  function newAttemptKey() {
    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
      return window.crypto.randomUUID();
    }

    // Older Safari. Random enough for this: it only has to be unique per
    // member per attempt, and the server scopes it to the rows it wrote.
    if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
      var bytes = new Uint8Array(16);
      window.crypto.getRandomValues(bytes);

      return Array.prototype.map
        .call(bytes, function (b) {
          return ('0' + b.toString(16)).slice(-2);
        })
        .join('');
    }

    return 'k' + Date.now().toString(16) + Math.random().toString(16).slice(2, 10);
  }

  function clearAttemptKey() {
    attemptKey = null;
  }

  function chargeCard() {
    var list = readCart();
    if (!list.length) { toast('Cart is empty', false); return; }
    if (typeof axios === 'undefined') { toast('Axios missing', false); return; }

    clearCardError();
    var button = document.getElementById('purchase-checkout-card') || document.getElementById('checkout-card');
    var restore = button ? button.innerHTML : null;
    if (button) { button.disabled = true; button.setAttribute('aria-busy', 'true'); }

    var items = list.map(function (item) {
      return {
        pick_id: item.pick_id || null,
        group_key: item.group_key || null,
        purchase_type: item.pricing === 'paw' ? 'PAW' : 'PREPAID',
        // Advisory only — the server prices every line itself.
        amount_cents: Math.round(Number(item.price || 0) * 100),
      };
    });

    tokeniseCard()
      .then(function (opaque) {
        wipeCardFields();
        return axios.post(
          window.SD_PAY.checkoutUrl,
          {
            data_descriptor: opaque.dataDescriptor,
            data_value: opaque.dataValue,
            channel: 'card',
            items: items,
            idempotency_key: currentAttemptKey(),
          },
          { headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } }
        );
      })
      .then(function (res) {
        var body = (res && res.data) || {};
        // Same delivery hand-off the record-only path uses, so a paid cart
        // lands in Your Picks exactly as before.
        var cat = catalogueIndex();
        var stamped = list.map(function (row) {
          return enrichDeliveryItem(row, cat);
        });
        var prior = readDelivered().filter(function (row) {
          return !stamped.some(function (s) {
            return cartRowMatches(row, s);
          });
        });
        writeDelivered(stamped.concat(prior).slice(0, 40));
        writeCart([]);
        render();
        showSlipSuccess();

        // This cart is paid for and emptied, so the next checkout is a new
        // attempt. Without this, a member who buys again without reloading
        // would send the old key and be answered with the old receipt.
        clearAttemptKey();
        notifyCard({
          icon: 'success',
          title: body.code === 'authorized' ? 'Card authorised' : 'Payment approved',
          html: (body.message || 'Your Picks delivery is ready.') + saleTermsReceipt(list),
          confirmText: 'Your Picks',
          denyText: 'Keep browsing',
        }).then(function (result) {
          if (result.isConfirmed) {
            if (window.PicksTabs && typeof window.PicksTabs.show === 'function') {
              window.PicksTabs.show('purchase');
            } else {
              window.location.href = '/picks/purchase';
            }
          }
        });
      })
      .catch(function (err) {
        var body = err && err.response && err.response.data;
        var code = (body && body.code) || '';

        // A new attempt only after a DEFINITE no. payment_unconfirmed and
        // payment_in_review may still complete, so their retry has to carry
        // the same key - a fresh one is exactly how a buyer pays twice for
        // one cart. Anything else (a declined card, a rejected cart, a
        // network error with no answer) is over, and the next try is a new
        // attempt.
        if (code !== 'payment_unconfirmed' && code !== 'payment_in_review') {
          clearAttemptKey();
        }

        cardError((body && body.message) || (err && err.message) || 'Payment failed. Please try again.');
      })
      .then(function () {
        if (button) {
          button.disabled = false;
          button.removeAttribute('aria-busy');
          if (restore !== null) button.innerHTML = restore;
        }
      });
  }

  // ---- the wallet ---------------------------------------------------------
  // Tokens are a second way to pay, not a second cart. The split between
  // tokens and card is always the server's answer: the spend order is green,
  // then yellow, then blue, and working that out here as well would give two
  // implementations to disagree the first time either changed.

  function tokensConfigured() {
    return !!(window.SD_TOKENS && window.SD_TOKENS.enabled && typeof axios !== 'undefined');
  }

  // The shape the checkout and quote endpoints both read. Amounts are
  // advisory — the server prices every line itself.
  function cartItemsForApi(list) {
    return list.map(function (item) {
      return {
        pick_id: item.pick_id || null,
        group_key: item.group_key || null,
        purchase_type: item.pricing === 'paw' ? 'PAW' : 'PREPAID',
        amount_cents: Math.round(Number(item.price || 0) * 100),
      };
    });
  }

  function setText(id, value) {
    var el = document.getElementById(id);
    if (el) el.textContent = value;
  }

  function toggle(id, show) {
    var el = document.getElementById(id);
    if (el) el.hidden = !show;
  }

  // ---- choosing the token mix ----------------------------------------
  //
  // A slider per colour caps how much of it the member is willing to spend.
  // Untouched, nothing is capped and the plan is the normal green, yellow,
  // blue order. The split is still worked out by the server - these only say
  // what the planner may reach for.

  var mixTouched = false;

  // Why the last quote came back empty, so paying can say so.
  var lastQuoteError = null;

  function mixSliders() {
    return Array.prototype.slice.call(document.querySelectorAll('[data-mix]'));
  }

  function mixNumFor(colour) {
    return document.getElementById('mix-' + colour + '-num');
  }

  // The slider and the box are two views of one number, so whichever the
  // member used, the other is brought into line rather than left stale.
  function setMixValue(colour, value) {
    var slider = document.getElementById('mix-' + colour);
    var box = mixNumFor(colour);
    if (!slider) return 0;

    var max = Number(slider.max || 0);
    var n = Math.max(0, Math.min(max, Math.round(Number(value) || 0)));

    slider.value = String(n);
    if (box) box.value = String(n);

    return n;
  }

  // Slider maxima follow the balance: a member cannot offer what they lack.
  function syncMixBounds(balances) {
    var b = balances || {};
    mixSliders().forEach(function (el) {
      var colour = el.getAttribute('data-mix');
      var have = Number(b[colour] || 0);
      var was = Number(el.value || 0);
      var box = mixNumFor(colour);

      el.max = String(have);
      if (box) box.max = String(have);

      // Untouched controls track the balance, so the default reads "all of it".
      setMixValue(colour, mixTouched ? Math.min(was, have) : have);

      var row = el.closest('.token-mix-row');
      if (row) row.classList.toggle('is-empty', have === 0);
      el.disabled = have === 0;
      if (box) box.disabled = have === 0;
    });
  }

  // Null until the member actually moves something, so an untouched cart
  // sends no caps at all rather than caps that happen to equal the balance.
  function tokenCaps() {
    if (!mixTouched) return null;

    var caps = {};
    mixSliders().forEach(function (el) {
      caps[el.getAttribute('data-mix')] = Number(el.value || 0);
    });

    return caps;
  }

  function mixHint() {
    var caps = tokenCaps();
    var hint = document.getElementById('token-mix-hint');
    if (!hint) return;

    // Worth saying out loud: spending no green means no real money on the
    // sale, and cappers are paid from cash and green only.
    hint.textContent = caps && caps.green === 0 && (caps.yellow > 0 || caps.blue > 0)
      ? 'No Green spent — this is treated as a pre-paid sale.'
      : '';
  }

  function resetMix() {
    mixTouched = false;
    syncMixBounds((window.SD_TOKENS || {}).balances);
    mixHint();
    refreshTokenQuote();
  }

  function bindMix() {
    mixSliders().forEach(function (el) {
      var colour = el.getAttribute('data-mix');

      el.addEventListener('input', function () {
        mixTouched = true;
        setMixValue(colour, el.value);
        mixHint();
        queueTokenQuote();
      });

      var box = mixNumFor(colour);
      if (!box) return;

      box.addEventListener('input', function () {
        mixTouched = true;

        // An empty box mid-edit is left alone - clearing it to retype should
        // not snap to 0 under the cursor. 'change' settles it on blur.
        if (box.value === '') {
          mixHint();
          return;
        }

        setMixValue(colour, box.value);
        mixHint();
        queueTokenQuote();
      });

      box.addEventListener('change', function () {
        mixTouched = true;
        setMixValue(colour, box.value === '' ? 0 : box.value);
        mixHint();
        queueTokenQuote();
      });

      // Enter in a number box would otherwise submit something.
      box.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          box.blur();
        }
      });
    });

    var reset = document.getElementById('token-mix-reset');
    if (reset) reset.addEventListener('click', resetMix);
  }

  function withCaps(body) {
    var caps = tokenCaps();
    if (caps) body.use_tokens = caps;

    return body;
  }

  function renderWalletBalances(balances) {
    var b = balances || {};
    var green = Number(b.green || 0);
    var yellow = Number(b.yellow || 0);
    var blue = Number(b.blue || 0);

    setText('tok-green', String(green));
    setText('tok-yellow', String(yellow));
    setText('tok-blue', String(blue));
    setText('tok-total', String(green + yellow + blue));

    syncMixBounds({ green: green, yellow: yellow, blue: blue });

    var wallet = document.getElementById('token-wallet');
    if (wallet) {
      // A guest, or a member with nothing to spend, is not shown a panel of
      // zeros beside a buy button.
      wallet.hidden = !tokensConfigured() || green + yellow + blue === 0;
    }

    // The Checkout Tokens button is deliberately left alone. Hiding it from
    // a member with an empty wallet would also hide the only sign that
    // tokens exist, and hiding it from a signed-out visitor would break the
    // login redirect the button already does. Pressing it with nothing to
    // spend is caught in payWithTokens, which says so rather than falling
    // through to the card form.
  }

  function renderTokenSplit(data) {
    if (!data) {
      toggle('token-split', false);
      return;
    }

    var covered = (Number(data.tokens_total || 0)) * 100;
    var card = Number(data.card_cents || 0);

    setText('tok-covered', money(covered / 100));
    setText('tok-card', money(card / 100));

    toggle('token-split', true);
    toggle('tok-card-line', card > 0);

    // "Add a card" is the right answer only when the wallet is genuinely
    // short. A member who capped themselves below the cart total already
    // holds the tokens, and telling them to find a card reads as a fault in
    // the page rather than a limit they set a moment ago.
    var note = document.getElementById('tok-card-note');
    if (note) {
      var held = 0;
      var b = data.balances || {};
      ['green', 'yellow', 'blue'].forEach(function (c) { held += Number(b[c] || 0); });

      var shortBy = Math.ceil(card / 100);
      var cappedShort = card > 0 && held >= Number(data.tokens_total || 0) + shortBy;

      note.textContent = cappedShort
        ? 'You are ' + money(card / 100) + ' short because of the limits you set - '
          + 'you hold ' + held + ' tokens. Raise one, or use the normal order.'
        : 'Your tokens do not cover the whole cart. Add a card above to pay the balance.';

      note.classList.toggle('is-capped', cappedShort);
    }
    toggle('tok-card-note', card > 0);
    toggle('tok-covered-note', card === 0);

    // Dim a colour the cart does not reach, so it is clear which tokens are
    // actually being spent rather than merely held.
    ['green', 'yellow', 'blue'].forEach(function (colour) {
      var chip = document.querySelector('.token-chip--' + colour);
      if (!chip) return;
      var spent = Number((data.tokens || {})[colour] || 0);
      chip.classList.toggle('is-spent', spent === 0);
    });
  }

  var quoteInFlight = null;

  // Ask the server what the wallet would cover. Spends nothing.
  function refreshTokenQuote() {
    if (!tokensConfigured()) return Promise.resolve(null);

    renderWalletBalances(window.SD_TOKENS.balances);

    var list = readCart();
    if (!list.length) {
      renderTokenSplit(null);
      return Promise.resolve(null);
    }

    quoteInFlight = axios
      .post(
        window.SD_TOKENS.quoteUrl,
        withCaps({ items: cartItemsForApi(list) }),
        { headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } }
      )
      .then(function (res) {
        var body = (res && res.data) || {};
        var data = body.data || null;

        if (body.status === false) {
          // The server looked at this cart and refused it. That is an answer,
          // not a missing one - keep the reason so paying can report it
          // instead of silently demanding a card.
          renderTokenSplit(null);
          lastQuoteError = body.message || 'Your cart could not be priced.';
          return null;
        }

        lastQuoteError = null;

        if (data) {
          renderWalletBalances(data.balances);
          renderTokenSplit(data);
        }
        return data;
      })
      .catch(function (err) {
        // Could not reach the server at all. A quote is a convenience, so
        // this stays quiet, but the reason is kept for the same purpose.
        renderTokenSplit(null);
        var body = (err && err.response && err.response.data) || {};
        lastQuoteError = body.message || null;
        return null;
      });

    return quoteInFlight;
  }

  function payWithTokens() {
    var list = readCart();
    if (!list.length) {
      toast('Cart is empty', false);
      return;
    }

    var button = document.getElementById('purchase-checkout-tokens');
    var restore = button ? button.innerHTML : null;
    if (button) { button.disabled = true; button.setAttribute('aria-busy', 'true'); }

    function release() {
      if (button) {
        button.disabled = false;
        button.removeAttribute('aria-busy');
        if (restore !== null) button.innerHTML = restore;
      }
    }

    var items = cartItemsForApi(list);
    var needsCardForThisAttempt = false;

    // Quote first, so the card is only asked for when it is actually needed.
    refreshTokenQuote()
      .then(function (quote) {
        if (!quote) {
          // Without a quote there is no split, so asking for a card here
          // would answer a question the member did not ask - they pressed
          // Checkout Tokens with a wallet that may well cover the cart. Say
          // what actually went wrong instead.
          throw new Error(
            lastQuoteError || 'Your tokens could not be checked just now. Please try again.'
          );
        }

        // An empty wallet is not a card payment. Falling through to the card
        // form here asked for a card number and then complained the card
        // number was missing - to someone who pressed a button labelled
        // Checkout Tokens and never mentioned a card.
        if (Number(quote.tokens_total || 0) === 0) {
          throw new Error('You have no tokens to spend. Buy tokens first, or use Checkout Card.');
        }

        var needsCard = quote.needs_card;
        needsCardForThisAttempt = needsCard;

        if (!needsCard) {
          // The wallet covers it. No card, no Accept.js, no gateway.
          return axios.post(
            window.SD_TOKENS.checkoutUrl,
            withCaps({ channel: 'token', items: items }),
            { headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } }
          );
        }

        if (!payConfigured()) {
          throw new Error(
            'Your tokens do not cover this cart, and card payment is not available right now.'
          );
        }

        return tokeniseCard().then(function (opaque) {
          wipeCardFields();
          return axios.post(
            window.SD_TOKENS.checkoutUrl,
            withCaps({
              channel: 'token',
              data_descriptor: opaque.dataDescriptor,
              data_value: opaque.dataValue,
              items: items,
            }),
            { headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } }
          );
        });
      })
      .then(function (res) {
        var body = (res && res.data) || {};

        // Same delivery hand-off the card path uses, so a cart paid with
        // tokens lands in Your Picks exactly as one paid with a card.
        var cat = catalogueIndex();
        var stamped = list.map(function (row) {
          return enrichDeliveryItem(row, cat);
        });
        var prior = readDelivered().filter(function (row) {
          return !stamped.some(function (s) {
            return cartRowMatches(row, s);
          });
        });
        writeDelivered(stamped.concat(prior).slice(0, 40));
        writeCart([]);
        render();
        showSlipSuccess();

        // The balance moved, so stop showing the one from page load.
        if (body.data && body.data.balances) {
          window.SD_TOKENS.balances = body.data.balances;
        }
        refreshTokenQuote();

        notifyCard({
          icon: 'success',
          title: 'Paid with tokens',
          html: (body.message || 'Your Picks delivery is ready.') + saleTermsReceipt(list),
          confirmText: 'Your Picks',
          denyText: 'Keep browsing',
        }).then(function (result) {
          if (result.isConfirmed) {
            if (window.PicksTabs && typeof window.PicksTabs.show === 'function') {
              window.PicksTabs.show('purchase');
            } else {
              window.location.href = '/picks/purchase';
            }
          }
        });
      })
      .catch(function (err) {
        var res = err && err.response;
        var body = res && res.data;
        var message = (body && body.message) || (err && err.message) || 'Payment failed. Please try again.';

        // Too many attempts in a minute. The raw 429 body says nothing a buyer
        // can act on, so say what actually happened.
        if (res && res.status === 429) {
          message = 'Too many checkout attempts. Please wait a minute and try again.';
        }

        // A balance that moved under the buyer is worth re-reading before
        // they try again, so the panel does not keep showing the old split.
        if (body && (body.code === 'tokens_unavailable' || body.code === 'no_tokens')) {
          refreshTokenQuote();
        }

        // A toast, always. The card error box sits in the CARD DETAILS block,
        // a long way above the token panel and usually off screen when paying
        // by wallet - writing only there looks exactly like the button doing
        // nothing at all.
        toast(message, false);

        // The card box too, but only when a card was actually part of this.
        if (needsCardForThisAttempt && typeof cardError === 'function') {
          cardError(message);
        }
      })
      .then(release, release);
  }

  function checkout(channel) {
    // Tokens pay first and the card, if one is needed at all, covers the rest.
    if (channel === 'token' && tokensConfigured()) {
      payWithTokens();
      return;
    }

    // A real card charge replaces the record-only path when the gateway is on.
    if (channel === 'card' && payConfigured()) {
      chargeCard();
      return;
    }

    var list = readCart();
    if (!list.length) {
      toast('Cart is empty', false);
      return;
    }
    if (typeof axios === 'undefined') {
      toast('Axios missing', false);
      return;
    }

    var payNext = '/picks/purchase?pay=' + encodeURIComponent(channel === 'token' ? 'token' : 'card');
    var paymentRef = channel === 'token' ? 'tok_' + Date.now() : 'pi_local_' + Date.now();
    // One request for the whole cart — stays under throttle:10,1.
    var items = list.map(function (item) {
      var purchaseType = item.pricing === 'paw' ? 'PAW' : 'PREPAID';
      return {
        pick_id: item.pick_id || null,
        group_key: item.group_key || null,
        purchase_type: purchaseType,
        amount_cents: Math.round(Number(item.price || 0) * 100),
        currency: 'USD',
        payment_ref: paymentRef,
        channel: channel === 'token' ? 'token' : purchaseType === 'PAW' ? 'paw' : 'card',
        play: item.line || '',
        rating_number: Number(item.stars || 0),
        rating_type: item.rating_type || '',
        bought_at: item.bought_at || stampEt(),
        last_hour: item.last_hour || null,
        closing_line: item.closing_line || null,
      };
    });

    axios
      .post(
        recordUrl,
        { items: items },
        {
          headers: {
            'X-CSRF-TOKEN': csrf,
            Accept: 'application/json',
          },
        }
      )
      .then(function () {
        var cat = catalogueIndex();
        var stamped = list.map(function (row) {
          return enrichDeliveryItem(row, cat);
        });
        // Dedupe: same Play checked out again replaces the prior delivery card.
        var prior = readDelivered().filter(function (row) {
          return !stamped.some(function (s) {
            return cartRowMatches(row, s);
          });
        });
        writeDelivered(stamped.concat(prior).slice(0, 40));
        writeCart([]);
        render();
        showSlipSuccess();
        notifyCard({
          icon: 'success',
          title: channel === 'token' ? 'Token checkout recorded' : 'Card checkout recorded',
          html: 'Order saved. Your Picks delivery is ready — analysis + line at purchase.' +
            saleTermsReceipt(list),
          confirmText: 'Your Picks',
          denyText: 'Keep browsing',
        }).then(function (result) {
          if (result.isConfirmed) {
            if (window.PicksTabs && typeof window.PicksTabs.show === 'function') {
              window.PicksTabs.show('purchase');
            } else {
              window.location.href = '/picks/purchase';
            }
          }
        });
      })
      .catch(function (err) {
        if (authRequired(err, payNext)) return;
        var status = err.response && err.response.status;
        var msg =
          status === 429
            ? 'Too many checkout attempts — wait a minute and try again.'
            : (err.response && err.response.data && err.response.data.message) || 'Checkout failed';
        notifyCard({ icon: 'error', title: 'Checkout failed', html: escapeHtml(msg), confirmText: 'OK' });
      });
  }

  document.addEventListener('click', function (e) {
    var analysisToggle = e.target.closest('.delivery-analysis-toggle');
    if (analysisToggle) {
      e.preventDefault();
      var analysis = analysisToggle.closest('.delivery-analysis');
      var para = analysis && analysis.querySelector('p');
      if (!para) return;
      var open = para.classList.toggle('is-clamped') === false;
      analysisToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      analysisToggle.textContent = open ? 'Show less' : 'Read more';
      return;
    }

    var addBtn = e.target.closest('.js-add-cart');
    if (addBtn) {
      e.preventDefault();
      var item = cardFromButton(addBtn);
      if (item) addItem(item);
      return;
    }

    var removeBtn = e.target.closest('.btn-remove, .slip-dlt');
    if (removeBtn && removeBtn.getAttribute('data-id')) {
      e.preventDefault();
      removeItem(removeBtn.getAttribute('data-id'));
      return;
    }

    var clearBtn = e.target.closest('.js-slip-clear');
    if (clearBtn) {
      e.preventDefault();
      if (!readCart().length && !readDelivered().length) {
        toast('Cart is empty', false);
        return;
      }
      clearCartAndDelivery();
      render();
      toast('Cart cleared', true);
      return;
    }

    var openSlipBtn = e.target.closest('.js-open-slip, .js-card-cart-link');
    if (openSlipBtn) {
      e.preventDefault();
      e.stopPropagation();
      openSlip();
      return;
    }

    var slipToggle = e.target.closest('.bet-slip-header');
    if (slipToggle) {
      e.preventDefault();
      var slip = slipToggle.closest('.picks-bet-slip');
      if (!slip) return;
      var collapsed = slip.classList.toggle('is-collapsed');
      slipToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      return;
    }

    var helpBtn = e.target.closest('.js-ask-help');
    if (helpBtn) {
      e.preventDefault();
      if (!window.Swal || typeof axios === 'undefined') return;
      var card = helpBtn.closest('article.pick-card');
      var pickId = helpBtn.getAttribute('data-pick-id') || null;
      var cartHit = readCart().find(function (row) {
        return String(row.pick_id || row.id) === String(pickId) || (card && String(row.id) === String(card.getAttribute('data-group-key') || ''));
      });
      var wedge = {
        play: card ? card.getAttribute('data-line') || '' : '',
        rating_number: card ? Number(card.getAttribute('data-stars') || 0) : 0,
        rating_type: card ? card.getAttribute('data-rating-type') || '' : '',
        bought_at: cartHit && cartHit.bought_at ? cartHit.bought_at : null,
        last_hour: cartHit && cartHit.last_hour ? cartHit.last_hour : null,
        closing_line: cartHit && cartHit.closing_line ? cartHit.closing_line : null,
      };
      Swal.fire({
        title: 'Ask for help',
        input: 'textarea',
        inputLabel: 'Short note (grade challenge uses buy time · last hour · close)',
        inputPlaceholder: 'What do you need help with?',
        inputAttributes: { 'aria-label': 'Help note' },
        showCancelButton: true,
        confirmButtonText: 'Send',
        cancelButtonText: 'Cancel',
        background: '#ffffff',
        color: '#0e1528',
        confirmButtonColor: '#e83a2c',
        cancelButtonColor: '#e5e7eb',
        customClass: { popup: 'picks-notify-card' },
      }).then(function (result) {
        if (!result.isConfirmed) return;
        axios
          .post(
            helpUrl,
            {
              name: buyerName,
              pick_id: pickId,
              note: result.value || '',
              play: wedge.play,
              rating_number: wedge.rating_number,
              rating_type: wedge.rating_type,
              bought_at: wedge.bought_at,
              last_hour: wedge.last_hour,
              closing_line: wedge.closing_line,
            },
            { headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } }
          )
          .then(function () {
            toast('Help request sent', true);
          })
          .catch(function (err) {
            if (authRequired(err, window.location.pathname + window.location.search)) return;
            var status = err.response && err.response.status;
            toast(
              status === 429 ? 'Too many help requests — wait a minute.' : 'Help request failed',
              false
            );
          });
      });
      return;
    }

    // Floating cart → Your Picks / checkout page (pay stays on purchase section)
    if (
      e.target.closest('#slip-checkout-card') ||
      e.target.closest('.js-slip-checkout-card')
    ) {
      e.preventDefault();
      goPurchaseCheckout('card');
      return;
    }
    if (
      e.target.closest('#slip-checkout-tokens') ||
      e.target.closest('.js-slip-checkout-tokens')
    ) {
      e.preventDefault();
      goPurchaseCheckout('token');
      return;
    }

    if (
      e.target.closest('#checkout-card') ||
      e.target.closest('#purchase-checkout-card')
    ) {
      e.preventDefault();
      checkout('card');
      return;
    }
    if (
      e.target.closest('#checkout-tokens') ||
      e.target.closest('#purchase-checkout-tokens')
    ) {
      e.preventDefault();
      checkout('token');
    }
  });

  // Deep-link ?add=&pricing=
  try {
    var params = new URLSearchParams(window.location.search);
    var addId = params.get('add');
    if (addId) {
      var pricing = params.get('pricing') === 'paw' ? 'paw' : 'prepaid';
      var card = document.querySelector(
        'article.pick-card[data-pick-id="' + CSS.escape(addId) + '"], article.pick-card[data-group-key="' + CSS.escape(addId) + '"]'
      );
      if (card) {
        var fakeBtn = card.querySelector('.js-add-cart[data-pricing="' + pricing + '"]') || card.querySelector('.js-add-cart');
        if (fakeBtn) {
          var item = cardFromButton(fakeBtn);
          if (item) addItem(item);
        }
      }
    }
  } catch (e) {}

  window.PicksCart = {
    render: render,
    read: readCart,
    openSlip: openSlip,
    clearStorage: function () {
      clearCartAndDelivery();
      render();
    },
  };

  try {
    var clearParams = new URLSearchParams(window.location.search);
    if (clearParams.get('clear_storage') === '1' || clearParams.get('clear') === '1') {
      clearCartAndDelivery();
      clearParams.delete('clear_storage');
      clearParams.delete('clear');
      var cleanUrl = window.location.pathname;
      var cleanQ = clearParams.toString();
      if (cleanQ) cleanUrl += '?' + cleanQ;
      if (window.history && window.history.replaceState) {
        window.history.replaceState({}, '', cleanUrl);
      }
    }
  } catch (eClear) {}

  render();
  // Paint what is known from page load, so the panel is not blank while the
  // first quote is still in flight.
  if (window.SD_TOKENS && window.SD_TOKENS.enabled) {
    renderWalletBalances(window.SD_TOKENS.balances);
    bindMix();
  }

  // "Your Picks" is whatever the server says this member has paid for.
  //
  // localStorage is now only a cache so the list paints instantly; the
  // server's answer replaces it. That is what makes a purchase on a phone
  // show up on a laptop, survives clearing site data, and stops anyone
  // hand-writing the key to own picks they never bought.
  //
  // A failure here leaves the cached list alone. Being signed out, or a
  // dropped request, must not look like losing what you bought.
  (function syncDelivered() {
    if (typeof axios === 'undefined') return;
    // A signed-out visitor owns nothing, so this can only come back 401.
    // Asking anyway put a red error in the console of every guest who
    // opened the board. The cached list is already correct for them: empty.
    if (!signedIn()) return;
    axios
      .get('/api/v1/picks/delivered', { headers: { Accept: 'application/json' } })
      .then(function (res) {
        var body = (res && res.data) || {};
        if (!body.status || !Array.isArray(body.items)) return;
        writeDelivered(body.items.slice(0, 40));
        render();
      })
      .catch(function () {
        /* signed out, or the request failed: keep the cache */
      });
  })();

  try {
    var bootParams = new URLSearchParams(window.location.search);
    if (bootParams.get('slip') === '1') {
      openSlip();
    }
    var pay = bootParams.get('pay');
    if (pay === 'card' || pay === 'token') {
      var payBtn = document.getElementById(
        pay === 'token' ? 'purchase-checkout-tokens' : 'purchase-checkout-card'
      );
      var payBlock = document.getElementById('purchase-checkout-block');
      if (payBlock) {
        try {
          payBlock.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (eScroll) {}
      }
      if (payBtn) {
        payBtn.classList.add('is-pay-target');
        try {
          payBtn.focus({ preventScroll: true });
        } catch (eFocus) {
          payBtn.focus();
        }
      }
    }
  } catch (e) {}
})();
