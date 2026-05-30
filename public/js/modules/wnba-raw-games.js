(function () {
  'use strict';

  function initWnbaRawGamesAdmin() {
  const cfg = window.WNBA_RAW_GAMES_ADMIN || {};
  const routes = cfg.routes || {};

  if (!routes.list || typeof axios === 'undefined' || typeof $ === 'undefined' || !$.fn.DataTable) {
    console.error('WNBA raw games admin: missing jQuery, DataTables, axios, or routes.');
    return;
  }

  if ($.fn.DataTable.isDataTable('#wnba-games-table')) {
    return;
  }

  axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrf || '';
  axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

  toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: 'toast-top-right',
    timeOut: 4000,
  };

  const $table = $('#wnba-games-table');
  const $form = $('#wnba-game-form');
  const $modal = $('#wnbaGameModal');
  const $modalTitle = $('#wnbaGameModalLabel');
  const $submit = $('#wnba-game-submit');

  function gameUrl(id) {
    return routes.show.replace(/\/$/, '') + '/' + id;
  }

  function toastSuccess(msg) {
    toastr.success(msg, 'Success');
  }

  function toastError(msg) {
    toastr.error(msg || 'Request failed.', 'Error');
  }

  function filters() {
    return {
      team: $('#filter-team').val() || '',
      season: $('#filter-season').val() || '',
      month: $('#filter-month').val() || '',
    };
  }

  function parseOpponent(vs) {
    const raw = (vs || '').trim();
    const isAway = raw.startsWith('@');
    const abbr = raw.replace(/^@\s*/, '').trim();

    return { abbr: abbr, isAway: isAway };
  }

  function formatOpponent(abbr, isHome) {
    const code = (abbr || '').trim();
    if (!code) {
      return '';
    }

    return isHome ? code : '@ ' + code;
  }

  function resetForm() {
    $form[0].reset();
    $('#game-id').val('');
    $('#is_home, #is_favorite').prop('checked', false);
    $('#opponent').val('');
    $modalTitle.text('Add WNBA game');
    $submit.text('Save game');
  }

  function fillForm(row) {
    $('#game-id').val(row.id);
    $('#team').val(row.team);
    $('#season').val(row.season);
    $('#game_date').val(row.date);
    $('#month').val(row.month);
    const opp = parseOpponent(row.vs);
    $('#opponent').val(opp.abbr);
    $('#score').val(row.score || '');
    $('#ats').val(row.ats || '');
    $('#ats_result').val(row.ats_result || '');
    $('#ou').val(row.ou || '');
    $('#is_home').prop('checked', row.home !== undefined ? !!row.home : !opp.isAway);
    $('#is_favorite').prop('checked', !!row.fav);
    $modalTitle.text('Edit WNBA game');
    $submit.text('Update game');
  }

  function payloadFromForm() {
    return {
      team: $('#team').val(),
      season: $('#season').val(),
      game_date: $('#game_date').val(),
      month: $('#month').val() || undefined,
      opponent: formatOpponent($('#opponent').val(), $('#is_home').is(':checked')),
      score: $('#score').val() || null,
      ats: $('#ats').val() || null,
      ats_result: $('#ats_result').val() || null,
      ou: $('#ou').val() || null,
      is_home: $('#is_home').is(':checked'),
      is_favorite: $('#is_favorite').is(':checked'),
    };
  }

  const dt = $table.DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    pageLength: 25,
    order: [[0, 'desc']],
    orderFixed: { pre: [[0, 'desc']] },
    ajax: function (data, callback) {
      const params = Object.assign({}, filters(), {
        datatable: 1,
        draw: data.draw,
        start: data.start,
        length: data.length,
        'search[value]': data.search.value,
        columns: data.columns,
        order: data.order,
      });
      axios
        .get(routes.list, { params })
        .then(function (res) {
          const block = res.data.data || {};
          callback({
            draw: block.draw,
            recordsTotal: block.recordsTotal,
            recordsFiltered: block.recordsFiltered,
            data: block.data || [],
          });
        })
        .catch(function () {
          toastError('Could not load games.');
          callback({ draw: data.draw, recordsTotal: 0, recordsFiltered: 0, data: [] });
        });
    },
    columns: [
      { data: 'date', type: 'date' },
      { data: 'team' },
      { data: 'season' },
      { data: 'month' },
      { data: 'vs' },
      { data: 'score', defaultContent: '—' },
      { data: 'ats', defaultContent: '—' },
      { data: 'ats_result', defaultContent: '—' },
      { data: 'ou', defaultContent: '—' },
      {
        data: 'home',
        render: function (v) {
          return v ? 'Yes' : 'No';
        },
      },
      {
        data: 'fav',
        render: function (v) {
          return v ? 'Yes' : 'No';
        },
      },
      {
        data: 'id',
        orderable: false,
        searchable: false,
        className: 'text-end',
        render: function (id) {
          return (
            '<button type="button" class="btn btn-sm btn-outline-primary me-1 btn-edit" data-id="' +
            id +
            '">Edit</button>' +
            '<button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="' +
            id +
            '">Delete</button>'
          );
        },
      },
    ],
  });

  $('#filter-team, #filter-season, #filter-month').on('change', function () {
    dt.ajax.reload();
  });

  $('#btn-sync-odds').on('click', function () {
    const defaultDate = new Date().toISOString().slice(0, 10);
    const date = window.prompt('Sync WNBA games for date (YYYY-MM-DD):', defaultDate);
    if (!date || !routes.syncFromOdds) {
      return;
    }
    const $btn = $('#btn-sync-odds');
    $btn.prop('disabled', true);
    axios
      .post(routes.syncFromOdds, { date: date })
      .then(function (res) {
        toastSuccess(res.data.message || 'Sync complete.');
        dt.ajax.reload(null, false);
      })
      .catch(function (err) {
        toastError(err.response?.data?.message || 'Sync failed.');
      })
      .finally(function () {
        $btn.prop('disabled', false);
      });
  });

  $('#btn-add-game').on('click', function () {
    resetForm();
  });

  $table.on('click', '.btn-edit', function () {
    const id = $(this).data('id');
    axios
      .get(gameUrl(id))
      .then(function (res) {
        fillForm(res.data.data);
        $modal.modal('show');
      })
      .catch(function () {
        toastError('Could not load game.');
      });
  });

  $table.on('click', '.btn-delete', function () {
    const id = $(this).data('id');
    Swal.fire({
      title: 'Delete this game?',
      text: 'This cannot be undone.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Delete',
    }).then(function (result) {
      if (!result.isConfirmed) {
        return;
      }
      axios
        .delete(gameUrl(id))
        .then(function (res) {
          toastSuccess(res.data.message || 'Deleted.');
          dt.ajax.reload(null, false);
        })
        .catch(function (err) {
          toastError(err.response?.data?.message);
        });
    });
  });

  $form.on('submit', function (e) {
    e.preventDefault();
    const id = $('#game-id').val();
    const payload = payloadFromForm();
    const req = id
      ? axios.put(gameUrl(id), payload)
      : axios.post(routes.store, payload);

    $submit.prop('disabled', true);
    req
      .then(function (res) {
        toastSuccess(res.data.message || 'Saved.');
        $modal.modal('hide');
        resetForm();
        dt.ajax.reload(null, false);
      })
      .catch(function (err) {
        const msg = err.response?.data?.message;
        const errors = err.response?.data?.errors;
        if (errors) {
          const first = Object.values(errors)[0];
          toastError(Array.isArray(first) ? first[0] : msg);
        } else {
          toastError(msg);
        }
      })
      .finally(function () {
        $submit.prop('disabled', false);
      });
  });

  $modal.on('hidden.bs.modal', resetForm);

  const $ytdModal = $('#wnbaYtdModal');
  const $ytdForm = $('#wnba-ytd-form');
  const $ytdSubmit = $('#wnba-ytd-submit');

  function loadYtdScoreboard() {
    if (!routes.ytdShow) {
      return Promise.resolve();
    }
    const season = $('#ytd-season').val();
    return axios
      .get(routes.ytdShow, { params: { season: season } })
      .then(function (res) {
        const data = res.data.data || {};
        $('#ytd-wins-input').val(data.wins ?? 0);
        $('#ytd-losses-input').val(data.losses ?? 0);
      })
      .catch(function (err) {
        toastError(err.response?.data?.message || 'Could not load YTD scoreboard.');
      });
  }

  $('#ytd-season').on('change', loadYtdScoreboard);
  $ytdModal.on('show.bs.modal', loadYtdScoreboard);

  $ytdForm.on('submit', function (e) {
    e.preventDefault();
    if (!routes.ytdUpdate) {
      toastError('YTD API route is not configured.');
      return;
    }
    const payload = {
      season: parseInt($('#ytd-season').val(), 10),
      wins: parseInt($('#ytd-wins-input').val(), 10) || 0,
      losses: parseInt($('#ytd-losses-input').val(), 10) || 0,
    };
    $ytdSubmit.prop('disabled', true);
    axios
      .put(routes.ytdUpdate, payload)
      .then(function (res) {
        toastSuccess(res.data.message || 'YTD saved.');
        $ytdModal.modal('hide');
      })
      .catch(function (err) {
        const msg = err.response?.data?.message;
        const errors = err.response?.data?.errors;
        if (errors) {
          const first = Object.values(errors)[0];
          toastError(Array.isArray(first) ? first[0] : msg);
        } else {
          toastError(msg);
        }
      })
      .finally(function () {
        $ytdSubmit.prop('disabled', false);
      });
  });

  $table.on('contextmenu', function (e) {
    e.preventDefault();
  });
  }

  if (typeof $ !== 'undefined') {
    $(initWnbaRawGamesAdmin);
  } else {
    document.addEventListener('DOMContentLoaded', initWnbaRawGamesAdmin);
  }
})();
