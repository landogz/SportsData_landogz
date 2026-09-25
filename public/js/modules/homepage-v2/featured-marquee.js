(function () {
  var root = document.querySelector('[data-hv2-fm]');
  if (!root || typeof axios === 'undefined') return;

  var loadingEl = root.querySelector('[data-hv2-fm-loading]');
  var emptyEl = root.querySelector('[data-hv2-fm-empty]');
  var layoutEl = root.querySelector('[data-hv2-fm-layout]');
  var fallbackLogo = '/img/nbalogo/noimage.png';

  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: 2800,
    });
  }

  function text(el, value) {
    if (el) el.textContent = value == null || value === '' ? '' : String(value);
  }

  function html(el, value) {
    if (el) el.innerHTML = value == null ? '' : String(value);
  }

  function money(value) {
    if (value == null || value === '') return '—';
    var s = String(value);
    return s.charAt(0) === '$' ? s : '$' + s;
  }

  function setImg(el, src, fallback) {
    if (!el) return;
    var url = src || fallback || '';
    if (!url) {
      el.removeAttribute('src');
      el.hidden = true;
      return;
    }
    el.hidden = false;
    el.onerror = function () {
      if (fallback && el.src.indexOf(fallback) === -1) {
        el.src = fallback;
      }
    };
    el.src = url;
  }

  function resultIcon(result) {
    var key = String(result || '').toLowerCase();
    if (key === 'win') return '/img/adds/money.png';
    if (key === 'loss') return '/img/adds/trash.png';
    if (key === 'rain') return '/img/adds/rain.png';
    if (key === 'rain1') return '/img/adds/rain1.png';
    if (key === 'push') return '/img/adds/push.png';
    return '';
  }

  function isAdName(name) {
    return /^ADS[1-5]$/i.test(String(name || '').trim());
  }

  function teamLine(loc, nick) {
    return [loc, nick].filter(Boolean).join(' ').trim();
  }

  function setBusy(busy) {
    root.setAttribute('aria-busy', busy ? 'true' : 'false');
  }

  function showState(state) {
    if (loadingEl) loadingEl.hidden = state !== 'loading';
    if (emptyEl) emptyEl.hidden = state !== 'empty';
    if (layoutEl) layoutEl.hidden = state !== 'ready';
  }

  function fillMain(data) {
    var main = root.querySelector('[data-hv2-fm-main]');
    if (!main) return;

    html(main.querySelector('[data-hv2-fm-main-title]'), data.short_desc || 'Featured pick');
    text(main.querySelector('[data-hv2-fm-main-away-loc]'), data.awaylocation || '');
    text(main.querySelector('[data-hv2-fm-main-away-nick]'), data.awaynickname || '');
    text(main.querySelector('[data-hv2-fm-main-home-loc]'), data.homelocation || '');
    text(main.querySelector('[data-hv2-fm-main-home-nick]'), data.homenickname || '');
    text(main.querySelector('[data-hv2-fm-main-date]'), data.NYTime1 || '');
    text(main.querySelector('[data-hv2-fm-main-time]'), data.NYTime2 || '');
    text(main.querySelector('[data-hv2-fm-main-paw]'), money(data.paw));
    text(main.querySelector('[data-hv2-fm-main-prepaid]'), money(data.prepaid));
    text(main.querySelector('[data-hv2-fm-main-yday]'), data.yday || '—');
    text(main.querySelector('[data-hv2-fm-main-streak]'), data.streak || '—');

    var expert = main.querySelector('[data-hv2-fm-main-expert]');
    if (expert) {
      expert.textContent = data.EcapersName || '';
      expert.href = data.mainCapperUrl || '#';
    }

    var cta = main.querySelector('[data-hv2-fm-main-cta]');
    if (cta) cta.href = data.mainCapperUrl || '#';

    setImg(
      main.querySelector('[data-hv2-fm-main-avatar]'),
      data.mainecapperAvatar ? '/img/headshots/' + data.mainecapperAvatar : '',
      fallbackLogo
    );
    setImg(main.querySelector('[data-hv2-fm-main-away-logo]'), data.mainAwayLogo, fallbackLogo);
    setImg(main.querySelector('[data-hv2-fm-main-home-logo]'), data.mainHomeLogo, fallbackLogo);

    var sport = main.querySelector('[data-hv2-fm-main-sport]');
    if (data.sport_image) {
      setImg(sport, '/img/logos/' + data.sport_image, '/img/logos/nba.png');
    }

    var ydayWrap = main.querySelector('[data-hv2-fm-main-yday-wrap]');
    var resultWrap = main.querySelector('[data-hv2-fm-main-result-wrap]');
    var icon = resultIcon(data.result);
    if (icon) {
      if (ydayWrap) ydayWrap.hidden = true;
      if (resultWrap) {
        resultWrap.hidden = false;
        setImg(resultWrap.querySelector('[data-hv2-fm-main-result]'), icon, '');
      }
    } else {
      if (ydayWrap) ydayWrap.hidden = false;
      if (resultWrap) resultWrap.hidden = true;
    }

    main.onclick = function (e) {
      if (e.target.closest('a')) return;
      if (data.mainCapperUrl) window.location.href = data.mainCapperUrl;
    };
  }

  function fillSide(n, data) {
    var card = root.querySelector('[data-hv2-fm-side="' + n + '"]');
    if (!card) return;

    var first = data['sdx' + n + 'FirstName'] || '';
    var last = data['sdx' + n + 'LastName'] || '';
    var position = data['sdx' + n + '_position'] || '';
    var url = data['CapperUrl' + n] || '#';
    var avatar = data['EcapersName' + n + 'Avatar'] || '';

    if (isAdName(first) || (!first && !last && !position)) {
      card.hidden = true;
      return;
    }

    card.hidden = false;
    text(card.querySelector('[data-hv2-fm-side-pick]'), position);
    text(card.querySelector('[data-hv2-fm-side-paw]'), money(data['sdx' + n + 'paw']));
    text(card.querySelector('[data-hv2-fm-side-streak]'), data['sdx' + n + 'streak'] || '—');
    text(card.querySelector('[data-hv2-fm-side-away-loc]'), data['away' + n + 'location'] || '');
    text(card.querySelector('[data-hv2-fm-side-away-nick]'), data['away' + n + 'nickname'] || '');
    text(card.querySelector('[data-hv2-fm-side-home-loc]'), data['home' + n + 'location'] || '');
    text(card.querySelector('[data-hv2-fm-side-home-nick]'), data['home' + n + 'nickname'] || '');

    var nameEl = card.querySelector('[data-hv2-fm-side-name]');
    if (nameEl) {
      var fullName = (first + ' ' + last).trim();
      nameEl.textContent = fullName;
      nameEl.href = url;
      nameEl.hidden = !fullName;
    }

    setImg(
      card.querySelector('[data-hv2-fm-side-avatar]'),
      avatar ? '/img/headshots/' + avatar : '',
      fallbackLogo
    );
    setImg(card.querySelector('[data-hv2-fm-side-away-logo]'), data['away' + n + 'Logo'], fallbackLogo);
    setImg(card.querySelector('[data-hv2-fm-side-home-logo]'), data['home' + n + 'Logo'], fallbackLogo);

    var pawWrap = card.querySelector('[data-hv2-fm-side-paw-wrap]');
    var resultWrap = card.querySelector('[data-hv2-fm-side-result-wrap]');
    var icon = resultIcon(data['result' + n]);
    if (icon && resultWrap) {
      if (pawWrap) pawWrap.hidden = true;
      resultWrap.hidden = false;
      setImg(resultWrap.querySelector('[data-hv2-fm-side-result]'), icon, '');
    } else {
      if (pawWrap) pawWrap.hidden = false;
      if (resultWrap) resultWrap.hidden = true;
    }

    card.onclick = function (e) {
      if (e.target.closest('a')) return;
      if (url && url !== '#') window.location.href = url;
    };
  }

  function render(payload) {
    var data = Array.isArray(payload) ? payload[0] : payload;
    if (!data || typeof data !== 'object' || data.error) {
      showState('empty');
      setBusy(false);
      return;
    }

    fillMain(data);
    for (var i = 1; i <= 4; i++) fillSide(i, data);
    showState('ready');
    setBusy(false);
  }

  showState('loading');
  setBusy(true);

  axios
    .get('/fetch-data', { params: { status: 'recent' } })
    .then(function (res) {
      render(res.data);
    })
    .catch(function () {
      showState('empty');
      setBusy(false);
      toast('error', 'Could not load featured matchups');
    });
})();
