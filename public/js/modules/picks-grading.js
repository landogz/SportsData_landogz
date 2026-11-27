(function () {
  const section = document.getElementById('picksGradingSection');
  if (!section || !window.jQuery || !jQuery.fn.DataTable) return;

  const url = section.dataset.gradingUrl;
  const csrf = section.dataset.csrf || '';
  const $table = jQuery('#picksGradingTable');
  const $form = jQuery('#picksGradingFilters');
  if (jQuery.fn.dataTable.isDataTable($table)) return;

  function filterPayload() {
    return {
      date_from: jQuery('#gradingDateFrom').val() || '',
      date_to: jQuery('#gradingDateTo').val() || '',
      sport: jQuery('#gradingSport').val() || '',
      expert: jQuery('#gradingExpert').val() || '',
      result: jQuery('#gradingResult').val() || '',
      rating_type: jQuery('#gradingRatingType').val() || '',
      wager: jQuery('#gradingWager').val() || '',
    };
  }

  function toneClass(prefix, tone) {
    return tone ? `${prefix}-${tone}` : '';
  }

  function setGradingNote(msg, isError) {
    let note = section.querySelector('.grading-boot-note');
    if (!note) {
      note = document.createElement('p');
      note.className = 'grading-boot-note cart-note';
      const wrap = section.querySelector('.grading-table-wrap');
      if (wrap) section.insertBefore(note, wrap);
      else section.appendChild(note);
    }
    note.hidden = !msg;
    note.textContent = msg || '';
    note.classList.toggle('is-error', !!isError);
  }

  function emptyAjax(draw) {
    return JSON.stringify({
      draw: Number(draw) || 1,
      recordsTotal: 0,
      recordsFiltered: 0,
      data: [],
    });
  }

  const dt = $table.DataTable({
    processing: true,
    serverSide: true,
    searching: true,
    pageLength: 10,
    lengthMenu: [10, 25, 50, 100, 500, 1000],
    order: [[0, 'desc']],
    dom: '<"grading-dt-toolbar"lf>rt<"grading-dt-footer"ip>',
    ajax: {
      url,
      type: 'POST',
      timeout: 12000,
      headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      data(d) {
        return Object.assign(d, filterPayload());
      },
      dataFilter(raw, type) {
        try {
          const json = typeof raw === 'string' ? JSON.parse(raw) : raw;
          const payload = (json && json.data) || {};
          const draw = Number(payload.draw) || 1;
          if (!json || json.status === false) {
            const msg = (json && json.message) || 'Unable to load grading results.';
            setGradingNote(msg, true);
            return emptyAjax(draw);
          }
          if (payload.unavailable) {
            setGradingNote(json.message || 'Picks database unavailable on this machine.', true);
          } else {
            setGradingNote('', false);
          }
          return JSON.stringify({
            draw: draw,
            recordsTotal: Number(payload.recordsTotal) || 0,
            recordsFiltered: Number(payload.recordsFiltered) || 0,
            data: payload.rows || [],
          });
        } catch (e) {
          console.error('[picks-grading]', e);
          setGradingNote('Unable to parse grading response.', true);
          return emptyAjax(1);
        }
      },
      error(xhr, textStatus) {
        let msg = 'Grading results request failed.';
        if (textStatus === 'timeout') {
          msg = 'Grading timed out — picks DB not reachable from this machine.';
        } else {
          try {
            const json = xhr.responseJSON;
            msg = (json && json.message) || msg;
          } catch (e) { /* ignore */ }
        }
        console.error('[picks-grading]', msg, xhr);
        setGradingNote(msg, true);
        // Force-clear DataTables processing overlay.
        try {
          const settings = dt.settings()[0];
          if (settings) {
            settings._iDisplayStart = 0;
            jQuery(settings.nTableWrapper).find('div.dataTables_processing').hide();
          }
          dt.clear().draw(false);
        } catch (e) { /* ignore */ }
      },
    },
    columns: [
      { data: 'date' },
      { data: 'sport' },
      { data: 'expert' },
      { data: 'wager' },
      { data: 'type' },
      { data: 'rot' },
      { data: 'event', className: 'grading-col-event' },
      { data: 'score' },
      {
        data: 'value',
        render(value, type, row) {
          return `<span class="${toneClass('grading-value', row.result_tone)}">${value || '—'}</span>`;
        },
      },
      {
        data: 'result',
        render(value, type, row) {
          return `<span class="grading-badge ${toneClass('grading-badge', row.result_tone)}">${value || '—'}</span>`;
        },
      },
      { data: 'rating' },
      {
        data: 'profit',
        render(value, type, row) {
          const n = Number(value) || 0;
          const sign = n > 0 ? '+' : '';
          return `<span class="${toneClass('grading-profit', row.profit_tone)}">${sign}${n}</span>`;
        },
      },
    ],
    language: {
      emptyTable: 'No graded picks for these filters (or picks DB offline).',
      processing: 'Loading grading results…',
      zeroRecords: 'No matching graded picks.',
      lengthMenu: 'Show _MENU_ entries',
      info: 'Showing _START_ to _END_ of _TOTAL_ entries',
      infoFiltered: '(filtered from _MAX_ total entries)',
      infoEmpty: 'No grading rows',
      search: 'Search:',
      paginate: {
        first: 'First',
        last: 'Last',
        next: 'Next',
        previous: 'Prev',
      },
    },
  });

  const $apply = jQuery('#gradingFiltersApply');
  const $reset = jQuery('#gradingFiltersReset');

  function setApplyLoading(on) {
    if (!$apply.length) return;
    $apply.toggleClass('is-loading', !!on);
    $apply.prop('disabled', !!on);
    $apply.text(on ? 'Loading…' : 'Apply Filters');
  }

  $table.on('processing.dt', function (_e, settings, processing) {
    setApplyLoading(!!processing);
    const wrap = settings && settings.nTableWrapper;
    if (wrap) {
      wrap.classList.toggle('is-loading', !!processing);
      wrap.setAttribute('aria-busy', processing ? 'true' : 'false');
    }
  });

  $form.on('submit', function (e) {
    e.preventDefault();
    setApplyLoading(true);
    dt.ajax.reload();
  });

  $reset.on('click', function () {
    $form[0].reset();
    jQuery('#gradingDateFrom, #gradingDateTo').val('');
    jQuery('#gradingSport, #gradingExpert, #gradingResult, #gradingRatingType, #gradingWager').val('');
    setApplyLoading(true);
    dt.ajax.reload();
  });
})();
