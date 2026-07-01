(function () {
  const section = document.getElementById('picksGradingSection');
  if (!section || !window.jQuery || !jQuery.fn.DataTable) return;

  const url = section.dataset.gradingUrl;
  const csrf = section.dataset.csrf || '';
  const $table = jQuery('#picksGradingTable');
  const $form = jQuery('#picksGradingFilters');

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
      headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      data(d) {
        return Object.assign(d, filterPayload());
      },
      dataFilter(raw) {
        try {
          const json = typeof raw === 'string' ? JSON.parse(raw) : raw;
          if (!json || !json.status) {
            const msg = (json && json.message) || 'Unable to load grading results.';
            console.error('[picks-grading]', msg);
            return JSON.stringify({
              draw: 0,
              recordsTotal: 0,
              recordsFiltered: 0,
              data: [],
            });
          }
          const payload = json.data || {};
          return JSON.stringify({
            draw: Number(payload.draw) || 0,
            recordsTotal: Number(payload.recordsTotal) || 0,
            recordsFiltered: Number(payload.recordsFiltered) || 0,
            data: payload.rows || [],
          });
        } catch (e) {
          console.error('[picks-grading]', e);
          return JSON.stringify({
            draw: 0,
            recordsTotal: 0,
            recordsFiltered: 0,
            data: [],
          });
        }
      },
      error(xhr) {
        let msg = 'Grading results request failed.';
        try {
          const json = xhr.responseJSON;
          msg = (json && json.message) || msg;
        } catch (e) { /* ignore */ }
        console.error('[picks-grading]', msg, xhr);
      },
    },
    columns: [
      { data: 'date' },
      { data: 'sport' },
      { data: 'expert' },
      { data: 'wager' },
      { data: 'type' },
      { data: 'rot' },
      { data: 'event' },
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
      emptyTable: 'No graded picks found for these filters.',
      processing: 'Loading grading results…',
      lengthMenu: 'Show _MENU_ entries',
      info: 'Showing _START_ to _END_ of _TOTAL_ entries',
      infoFiltered: '(filtered from _MAX_ total entries)',
      search: 'Search:',
      paginate: {
        first: 'First',
        last: 'Last',
        next: 'Next',
        previous: 'Prev',
      },
    },
  });

  $form.on('submit', function (e) {
    e.preventDefault();
    dt.ajax.reload();
  });
})();
