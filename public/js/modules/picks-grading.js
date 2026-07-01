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
    ajax: {
      url,
      type: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      data(d) {
        return Object.assign(d, filterPayload());
      },
      dataSrc(json) {
        if (!json || !json.status) {
          const msg = (json && json.message) || 'Unable to load grading results.';
          console.error('[picks-grading]', msg);
          return [];
        }
        return (json.data && json.data.rows) || [];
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
    },
  });

  $form.on('submit', function (e) {
    e.preventDefault();
    dt.ajax.reload();
  });
})();
