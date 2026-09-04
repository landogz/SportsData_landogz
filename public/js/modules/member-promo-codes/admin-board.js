(function () {
  function toast(icon, title) {
    if (typeof Swal === 'undefined') return;
    Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, showConfirmButton: false, timer: 2400 });
  }

  function firstError(err) {
    var d = err && err.response && err.response.data;
    return (d && d.message) ? d.message : 'Request failed';
  }

  function init() {
    var root = document.getElementById('mpc-root');
    if (!root || !window.jQuery || !jQuery.fn.DataTable || !window.axios) return;
    var cfg = window.MemberPromoConfig || {};
    axios.defaults.headers.common['X-CSRF-TOKEN'] = cfg.csrfToken || '';
    axios.defaults.headers.common['Accept'] = 'application/json';

    var modal = document.getElementById('mpcModal');
    var form = document.getElementById('mpcForm');
    var mode = 'create';

    function field(name) { return form ? form.querySelector('[data-mpc-field="' + name + '"]') : null; }

    function openModal(row) {
      mode = row ? 'edit' : 'create';
      form.reset();
      if (row) {
        var uuidField = field('uuid');
        if (uuidField) uuidField.value = row.uuid || '';
        Object.keys(row).forEach(function (k) {
          var el = field(k);
          if (!el) return;
          if (el.type === 'checkbox') el.checked = !!row[k];
          else el.value = row[k] != null ? row[k] : '';
        });
      }
      if (field('is_active')) field('is_active').checked = row ? !!row.is_active : true;
      modal.classList.add('is-open');
    }

    function closeModal() { modal.classList.remove('is-open'); }

    var dt = jQuery('#mpcTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
        url: cfg.datatableUrl,
        type: 'POST',
        headers: { 'X-CSRF-TOKEN': cfg.csrfToken },
        error: function () { toast('error', 'Unable to load promos'); },
      },
      columns: [
        { data: 'code' },
        { data: 'label' },
        { data: 'benefit_type' },
        { data: 'redemptions_label' },
        { data: 'is_active', render: function (v) { return v ? 'Yes' : 'No'; } },
        { data: null, render: function (_, __, row) {
          return (row.starts_at || '—') + ' → ' + (row.ends_at || '—');
        }},
        { data: null, orderable: false, render: function (_, __, row) {
          return '<button type="button" class="btn btn-sm btn-outline-primary" data-mpc-edit="' + row.uuid + '">Edit</button> ' +
            '<button type="button" class="btn btn-sm btn-outline-danger" data-mpc-del="' + row.uuid + '">Delete</button>';
        }},
      ],
    });

    jQuery('#mpcTable').on('click', '[data-mpc-edit]', function () {
      var uuid = this.getAttribute('data-mpc-edit');
      axios.get(cfg.baseUrl + '/' + uuid).then(function (res) {
        openModal(res.data.data);
      });
    });

    jQuery('#mpcTable').on('click', '[data-mpc-del]', function () {
      var uuid = this.getAttribute('data-mpc-del');
      Swal.fire({ icon: 'warning', title: 'Delete promo?', showCancelButton: true }).then(function (r) {
        if (!r.isConfirmed) return;
        axios.delete(cfg.baseUrl + '/' + uuid).then(function (res) {
          toast('success', (res.data && res.data.message) || 'Deleted');
          dt.ajax.reload();
        }).catch(function (e) { toast('error', firstError(e)); });
      });
    });

    var createBtn = document.querySelector('[data-mpc-create]');
    if (createBtn) createBtn.addEventListener('click', function () { openModal(null); });
    document.querySelectorAll('[data-mpc-close]').forEach(function (b) { b.addEventListener('click', closeModal); });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var payload = {
        code: field('code').value,
        label: field('label').value,
        description: field('description').value,
        benefit_type: 'subscription',
        plan_code: field('plan_code').value || null,
        grant_days: field('grant_days').value || null,
        max_redemptions_total: field('max_redemptions_total').value || null,
        max_redemptions_per_user: field('max_redemptions_per_user').value || 1,
        starts_at: field('starts_at').value || null,
        ends_at: field('ends_at').value || null,
        daily_start_time: field('daily_start_time').value || null,
        daily_end_time: field('daily_end_time').value || null,
        is_active: field('is_active').checked,
      };
      var uuid = field('uuid').value;
      var req = mode === 'edit'
        ? axios.put(cfg.baseUrl + '/' + uuid, payload)
        : axios.post(cfg.baseUrl, payload);
      req.then(function (res) {
        toast('success', (res.data && res.data.message) || 'Saved');
        closeModal();
        dt.ajax.reload();
      }).catch(function (err) { toast('error', firstError(err)); });
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
