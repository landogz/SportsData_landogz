(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') {
      return;
    }
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: icon,
      title: title,
      showConfirmButton: false,
      timer: icon === 'error' ? 3200 : 2200,
    });
  }

  function selectedIds(select) {
    return Array.prototype.slice.call(select.selectedOptions || []).map(function (option) {
      return option.value;
    }).filter(Boolean);
  }

  function setPreviewLoading(wrap, on) {
    if (!wrap) {
      return;
    }
    wrap.classList.toggle('is-loading', on);
  }

  function loadPreview(frame, wrap) {
    if (!frame) {
      return;
    }
    var src = frame.getAttribute('data-src') || '';
    if (src === '') {
      setPreviewLoading(wrap, false);
      return;
    }
    if (frame.getAttribute('src')) {
      return;
    }
    setPreviewLoading(wrap, true);
    frame.addEventListener('load', function () {
      setPreviewLoading(wrap, false);
    }, { once: true });
    frame.setAttribute('src', src);
  }

  function initEmailSend() {
    var root = document.querySelector('[data-rmq-email-send]');
    if (!root || typeof axios === 'undefined') {
      return;
    }

    var select = root.querySelector('[data-rmq-email-to]');
    var subject = root.querySelector('[data-rmq-email-subject]');
    var sendBtn = root.querySelector('[data-rmq-email-send-btn]');
    var frame = root.querySelector('[data-rmq-email-preview]');
    var wrap = root.querySelector('[data-rmq-email-preview-wrap]');
    var url = root.getAttribute('data-rmq-email-send-url') || '';
    if (!select || !subject || !sendBtn || url === '') {
      return;
    }

    function send() {
      var toIds = selectedIds(select);
      var subjectValue = String(subject.value || '').trim();
      if (toIds.length === 0) {
        toast('error', 'Select at least one recipient.');
        return;
      }
      if (subjectValue === '') {
        toast('error', 'Enter a subject.');
        return;
      }

      var run = function () {
        sendBtn.disabled = true;
        sendBtn.textContent = 'Sending…';
        axios.post(url, { to_ids: toIds, subject: subjectValue }).then(function (res) {
          if (!res.data || !res.data.status) {
            throw new Error((res.data && res.data.message) || 'Send failed');
          }
          toast('success', (res.data && res.data.message) || 'Sent.');
        }).catch(function (err) {
          var msg = (err.response && err.response.data && err.response.data.message) || err.message || 'Unable to send';
          toast('error', msg);
        }).finally(function () {
          sendBtn.disabled = false;
          sendBtn.textContent = 'Send email';
        });
      };

      if (typeof Swal === 'undefined') {
        run();
        return;
      }

      Swal.fire({
        title: 'Send Marquee email?',
        text: 'Send to ' + toIds.length + ' recipient' + (toIds.length === 1 ? '' : 's') + '.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Send',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#0b2545',
        cancelButtonColor: '#64748b',
      }).then(function (result) {
        if (result.isConfirmed) {
          run();
        }
      });
    }

    sendBtn.addEventListener('click', send);
    document.addEventListener('rmh-tab', function (event) {
      if (event.detail === 'email') {
        loadPreview(frame, wrap);
      }
    });

    var params = new URLSearchParams(window.location.search);
    if (params.get('tab') === 'email') {
      loadPreview(frame, wrap);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initEmailSend);
  } else {
    initEmailSend();
  }
})();
