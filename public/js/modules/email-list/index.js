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
      timer: icon === 'error' ? 3400 : 2200,
    });
  }

  function firstError(err) {
    var data = err && err.response && err.response.data;
    if (!data) {
      return 'Request failed';
    }
    if (data.message) {
      return data.message;
    }
    if (data.errors) {
      var keys = Object.keys(data.errors);
      if (keys.length && data.errors[keys[0]] && data.errors[keys[0]][0]) {
        return data.errors[keys[0]][0];
      }
    }
    return 'Request failed';
  }

  function init() {
    var root = document.getElementById('email-list-root');
    if (!root) {
      return;
    }

    var csrf = root.getAttribute('data-csrf') || '';
    var bulkUrl = root.getAttribute('data-bulk-url') || '/api/v1/email-list/bulk';
    var purgePreviewUrl = root.getAttribute('data-purge-preview-url') || '/api/v1/email-list/purge-preview';
    var purgeUrl = root.getAttribute('data-purge-url') || '/api/v1/email-list/purge';
    if (typeof axios !== 'undefined') {
      axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf;
      axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
      axios.defaults.headers.common['Accept'] = 'application/json';
    }

    var selected = {};
    var bulkBar = root.querySelector('[data-email-list-bulk-bar]');
    var countEl = root.querySelector('[data-email-list-selected-count]');
    var selectAll = root.querySelector('[data-email-list-select-all]');
    var $table = window.jQuery ? window.jQuery('#emailListTable') : null;
    var dt = null;
    if ($table && $table.length && window.jQuery.fn.dataTable && window.jQuery.fn.dataTable.isDataTable('#emailListTable')) {
      dt = $table.DataTable();
    }

    function selectedIds() {
      return Object.keys(selected).filter(function (id) {
        return selected[id];
      });
    }

    function pageBoxes() {
      return root.querySelectorAll('[data-email-list-row-check]');
    }

    function updateBar() {
      var ids = selectedIds();
      var count = ids.length;
      if (countEl) {
        countEl.textContent = String(count);
      }
      if (bulkBar) {
        bulkBar.classList.toggle('is-open', count > 0);
      }
      if (!selectAll) {
        return;
      }
      var boxes = pageBoxes();
      var checked = 0;
      boxes.forEach(function (box) {
        if (box.checked) {
          checked += 1;
        }
      });
      selectAll.checked = boxes.length > 0 && checked === boxes.length;
      selectAll.indeterminate = checked > 0 && checked < boxes.length;
    }

    function setRowSelected(id, on) {
      id = String(id);
      if (on) {
        selected[id] = true;
      } else {
        delete selected[id];
      }
      var row = root.querySelector('tr[data-id="' + id + '"]');
      if (row) {
        row.classList.toggle('is-selected', !!on);
        var box = row.querySelector('[data-email-list-row-check]');
        if (box) {
          box.checked = !!on;
        }
      }
    }

    function syncPageChecks() {
      pageBoxes().forEach(function (box) {
        var id = String(box.value || '');
        box.checked = !!selected[id];
        var row = box.closest('tr');
        if (row) {
          row.classList.toggle('is-selected', !!selected[id]);
        }
      });
      updateBar();
    }

    function clearSelection() {
      selected = {};
      if (selectAll) {
        selectAll.checked = false;
        selectAll.indeterminate = false;
      }
      pageBoxes().forEach(function (box) {
        box.checked = false;
        var row = box.closest('tr');
        if (row) {
          row.classList.remove('is-selected');
        }
      });
      updateBar();
    }

    root.addEventListener('change', function (event) {
      var target = event.target;
      if (target && target.getAttribute('data-email-list-select-all') !== null) {
        pageBoxes().forEach(function (box) {
          setRowSelected(box.value, target.checked);
        });
        updateBar();
        return;
      }
      if (target && target.getAttribute('data-email-list-row-check') !== null) {
        setRowSelected(target.value, target.checked);
        updateBar();
      }
    });

    root.querySelectorAll('[data-email-list-bulk]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var action = btn.getAttribute('data-email-list-bulk');
        if (action === 'clear') {
          clearSelection();
          return;
        }
        if (action !== 'delete') {
          return;
        }
        var ids = selectedIds().map(function (id) {
          return parseInt(id, 10);
        }).filter(Boolean);
        if (ids.length === 0) {
          toast('error', 'Select at least one recipient.');
          return;
        }
        if (typeof axios === 'undefined') {
          toast('error', 'Axios failed to load');
          return;
        }

        var run = function () {
          btn.disabled = true;
          axios.post(bulkUrl, { ids: ids, action: 'delete' }).then(function (res) {
            if (!res.data || !res.data.status) {
              throw new Error((res.data && res.data.message) || 'Delete failed');
            }
            ids.forEach(function (id) {
              var row = root.querySelector('tr[data-id="' + id + '"]');
              if (dt && row && window.jQuery) {
                dt.row(window.jQuery(row)).remove();
              } else if (row) {
                row.remove();
              }
              delete selected[String(id)];
            });
            if (dt) {
              dt.draw(false);
            }
            syncPageChecks();
            toast('success', (res.data && res.data.message) || 'Removed.');
          }).catch(function (err) {
            toast('error', firstError(err));
          }).finally(function () {
            btn.disabled = false;
          });
        };

        if (typeof Swal === 'undefined') {
          run();
          return;
        }

        Swal.fire({
          title: 'Remove selected?',
          text: 'Remove ' + ids.length + ' recipient' + (ids.length === 1 ? '' : 's') + ' from the list.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, remove',
          cancelButtonText: 'Cancel',
          confirmButtonColor: '#dc3545',
          cancelButtonColor: '#6c757d',
        }).then(function (result) {
          if (result.isConfirmed) {
            run();
          }
        });
      });
    });

    function escapeHtml(value) {
      return String(value == null ? '' : value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function removeRows(ids) {
      ids.forEach(function (id) {
        var row = root.querySelector('tr[data-id="' + id + '"]');
        if (dt && row && window.jQuery) {
          dt.row(window.jQuery(row)).remove();
        } else if (row) {
          row.remove();
        }
        delete selected[String(id)];
      });
      if (dt) {
        dt.draw(false);
      }
      syncPageChecks();
    }

    var previewBtn = root.querySelector('[data-email-list-preview-bots]');
    var purgeModalEl = document.getElementById('emailListPurgeModal');
    var purgeRows = document.querySelector('[data-email-list-purge-rows]');
    var purgeEmpty = document.querySelector('[data-email-list-purge-empty]');
    var purgeSummary = document.querySelector('[data-email-list-purge-summary]');
    var purgeConfirm = document.querySelector('[data-email-list-purge-confirm]');
    var purgeToolbar = document.querySelector('[data-email-list-purge-toolbar]');
    var purgeSelectAll = document.querySelector('[data-email-list-purge-select-all]');
    var purgeSelectedCount = document.querySelector('[data-email-list-purge-selected-count]');
    var purgeRowsData = [];
    var purgeSelected = {};

    function showPurgeModal() {
      if (!purgeModalEl) {
        return;
      }
      if (window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(purgeModalEl).show();
        return;
      }
      if (window.jQuery) {
        window.jQuery(purgeModalEl).modal('show');
      }
    }

    function hidePurgeModal() {
      if (!purgeModalEl) {
        return;
      }
      if (window.bootstrap && window.bootstrap.Modal) {
        var instance = window.bootstrap.Modal.getInstance(purgeModalEl);
        if (instance) {
          instance.hide();
        }
        return;
      }
      if (window.jQuery) {
        window.jQuery(purgeModalEl).modal('hide');
      }
    }

    function isJunkHostReason(reason) {
      return String(reason || '').toLowerCase().indexOf('junk host') === 0;
    }

    function selectedPurgeIds() {
      return Object.keys(purgeSelected).filter(function (id) {
        return purgeSelected[id];
      }).map(function (id) {
        return parseInt(id, 10);
      }).filter(Boolean);
    }

    function updatePurgeSelectionUi() {
      var ids = selectedPurgeIds();
      var total = purgeRowsData.length;
      if (purgeSelectedCount) {
        purgeSelectedCount.textContent = String(ids.length);
      }
      if (purgeConfirm) {
        purgeConfirm.disabled = ids.length === 0;
        purgeConfirm.textContent = ids.length === 0
          ? 'Delete selected'
          : 'Delete selected (' + ids.length + ')';
      }
      if (purgeSelectAll) {
        purgeSelectAll.checked = total > 0 && ids.length === total;
        purgeSelectAll.indeterminate = ids.length > 0 && ids.length < total;
      }
      if (!purgeRows) {
        return;
      }
      purgeRows.querySelectorAll('[data-email-list-purge-row-check]').forEach(function (box) {
        var id = String(box.value || '');
        var on = !!purgeSelected[id];
        box.checked = on;
        var row = box.closest('tr');
        if (row) {
          row.classList.toggle('is-selected', on);
        }
      });
    }

    function setPurgeSelected(id, on) {
      id = String(id);
      if (on) {
        purgeSelected[id] = true;
      } else {
        delete purgeSelected[id];
      }
    }

    function selectPurgeBy(mode) {
      purgeSelected = {};
      purgeRowsData.forEach(function (row) {
        var id = String(row.id);
        var on = mode === 'all' || (mode === 'junk' && isJunkHostReason(row.reason));
        if (on) {
          purgeSelected[id] = true;
        }
      });
      updatePurgeSelectionUi();
    }

    function renderPurgeRows(rows) {
      purgeRowsData = rows || [];
      purgeSelected = {};
      if (purgeRows) {
        purgeRows.innerHTML = purgeRowsData.map(function (row) {
          var id = String(row.id);
          return '<tr data-purge-id="' + escapeHtml(id) + '">' +
            '<td class="email-list-purge-check-cell">' +
            '<input type="checkbox" class="email-list-check" data-email-list-purge-row-check value="' +
            escapeHtml(id) + '" aria-label="Select ' + escapeHtml(row.email) + '">' +
            '</td><td>' + escapeHtml(row.email) + '</td><td>' +
            escapeHtml(row.name || '—') + '</td><td>' +
            escapeHtml(row.reason || '') + '</td></tr>';
        }).join('');
      }
      if (purgeEmpty) {
        purgeEmpty.hidden = purgeRowsData.length > 0;
      }
      if (purgeToolbar) {
        purgeToolbar.hidden = purgeRowsData.length === 0;
      }
      if (purgeRows && purgeRows.closest('.table-responsive')) {
        purgeRows.closest('.table-responsive').hidden = purgeRowsData.length === 0;
      }
      if (purgeSummary) {
        purgeSummary.textContent = purgeRowsData.length === 0
          ? 'No bot emails found. Real member accounts stay on the list.'
          : purgeRowsData.length + ' suspected bot email' + (purgeRowsData.length === 1 ? '' : 's') + '. Tick the ones to delete. Real member accounts stay on the list.';
      }
      selectPurgeBy('junk');
    }

    if (previewBtn) {
      previewBtn.addEventListener('click', function () {
        if (typeof axios === 'undefined') {
          toast('error', 'Axios failed to load');
          return;
        }
        previewBtn.disabled = true;
        axios.get(purgePreviewUrl).then(function (res) {
          if (!res.data || !res.data.status) {
            throw new Error((res.data && res.data.message) || 'Preview failed');
          }
          var rows = (res.data.data && res.data.data.suspects) || [];
          renderPurgeRows(rows);
          showPurgeModal();
          if (rows.length === 0) {
            toast('success', (res.data && res.data.message) || 'No bot emails found.');
          }
        }).catch(function (err) {
          toast('error', firstError(err));
        }).finally(function () {
          previewBtn.disabled = false;
        });
      });
    }

    if (purgeModalEl) {
      purgeModalEl.addEventListener('change', function (event) {
        var target = event.target;
        if (target && target.getAttribute('data-email-list-purge-select-all') !== null) {
          selectPurgeBy(target.checked ? 'all' : 'none');
          return;
        }
        if (target && target.getAttribute('data-email-list-purge-row-check') !== null) {
          setPurgeSelected(target.value, target.checked);
          updatePurgeSelectionUi();
        }
      });
      purgeModalEl.addEventListener('click', function (event) {
        var btn = event.target.closest('[data-email-list-purge-select]');
        if (!btn) {
          return;
        }
        selectPurgeBy(btn.getAttribute('data-email-list-purge-select') || 'none');
      });
    }

    if (purgeConfirm) {
      purgeConfirm.addEventListener('click', function () {
        var ids = selectedPurgeIds();
        if (ids.length === 0) {
          toast('error', 'Select at least one bot email.');
          return;
        }
        if (typeof axios === 'undefined') {
          toast('error', 'Axios failed to load');
          return;
        }

        var run = function () {
          purgeConfirm.disabled = true;
          axios.post(purgeUrl, { ids: ids }).then(function (res) {
            if (!res.data || !res.data.status) {
              throw new Error((res.data && res.data.message) || 'Purge failed');
            }
            removeRows(ids);
            hidePurgeModal();
            toast('success', (res.data && res.data.message) || 'Purged.');
          }).catch(function (err) {
            toast('error', firstError(err));
          }).finally(function () {
            updatePurgeSelectionUi();
          });
        };

        if (typeof Swal === 'undefined') {
          run();
          return;
        }

        Swal.fire({
          title: 'Delete selected?',
          text: 'Remove ' + ids.length + ' email' + (ids.length === 1 ? '' : 's') + ' from the list. Unchecked rows stay.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete',
          cancelButtonText: 'Cancel',
          confirmButtonColor: '#dc3545',
          cancelButtonColor: '#6c757d',
        }).then(function (result) {
          if (result.isConfirmed) {
            run();
          }
        });
      });
    }

    if ($table && $table.length) {
      $table.on('draw.dt', syncPageChecks);
    }
    syncPageChecks();
  }

  if (window.jQuery) {
    window.jQuery(init);
  } else if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
