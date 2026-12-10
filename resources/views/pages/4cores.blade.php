@extends('auth.layouts')

@section('content')
@include('auth.admin.alltime.partials.styles')

@include('auth.partials.admin-page-header', [
    'title' => '4 Core Football',
    'crumbs' => [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'ALL TIME'],
        ['label' => '4 Core Football'],
    ],
])

<section class="section at-admin at-admin-wrap px-3 px-md-4">
  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="at-panel-head">
            <h5 class="card-title">4 Core Football</h5>
            <div class="at-toolbar">
              <button type="button" class="btn at-btn-primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="bi-plus-circle me-2" aria-hidden="true"></i>Add New Record
              </button>
              <button type="button" class="btn at-btn-navy" data-bs-toggle="modal" data-bs-target="#defaultsport">
                <i class="bi-house me-2" aria-hidden="true"></i>Default Sport
              </button>
              <button
                type="button"
                class="btn btn-warning rounded-pill"
                data-four-core-rollover
                data-show-url="{{ route('api.v1.four-core.rollover.show') }}"
                data-store-url="{{ route('api.v1.four-core.rollover.store') }}"
              >
                <i class="bi-arrow-repeat me-2" aria-hidden="true"></i><span data-rollover-label>Roll Season Over</span>
              </button>
            </div>
          </div>

          <div class="at-filter-bar" role="search" aria-label="Filter 4 Core records">
            <div class="at-filter-field">
              <label class="at-filter-label" for="forFilter">FOR</label>
              <select id="forFilter" class="form-select" aria-describedby="forFilterMeta forSeasonTally">
                <option value="">All football</option>
                <option value="4core CFB">4core · CFB</option>
                <option value="LYear CFB">Last Year · CFB</option>
                <option value="4core NFL">4core · NFL</option>
                <option value="LYear NFL">Last Year · NFL</option>
              </select>
            </div>
            <p class="at-filter-meta" id="forFilterMeta">Showing all records</p>
            <span class="at-live" id="forFilterLive" role="status" aria-atomic="true"></span>
          </div>

          <div class="at-tally-strip" id="forSeasonTally" aria-live="polite">
            <p class="at-tally-note">Win / Loss / Profit on each row = <strong>this week</strong>. Home adds every week for the season.</p>
            <div class="at-tally-kpis">
              <div class="at-tally-kpi">
                <span class="at-tally-kpi-label">Season sum (home)</span>
                <span class="at-tally-kpi-value" id="seasonTallyRecord">—</span>
              </div>
              <div class="at-tally-kpi">
                <span class="at-tally-kpi-label">Profit</span>
                <span class="at-tally-kpi-value" id="seasonTallyProfit">—</span>
              </div>
              <div class="at-tally-kpi">
                <span class="at-tally-kpi-label">Weeks</span>
                <span class="at-tally-kpi-value" id="seasonTallyWeeks">—</span>
              </div>
            </div>
          </div>

          <div id="show_spotlight">
            <div class="text-center py-4" role="status" aria-live="polite">
              <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading…</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- Main content -->
    <section class="content at-admin">
  {{-- new employee modal --}}
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="fcAddModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="fcAddModalLabel">Add New 4 Core Football</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST" id="add_employee_form" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4 bg-light">
          
          <div class="row g-3 mb-1">
            <div class="col-12 col-md-6 col-lg">
              <label class="form-label fw-semibold" for="fc_add_date">Date</label>
              <input type="week" name="date" id="fc_add_date" class="form-control" style="min-height:44px;" placeholder="2026-W43" pattern="\d{4}-W\d{2}" title="Year and ISO week, e.g. 2026-W43">
            </div>
            <div class="col-6 col-md-3 col-lg">
              <label class="form-label fw-semibold" for="fc_add_win">This week’s Win</label>
              <input type="text" name="win" id="fc_add_win" class="form-control" style="min-height:44px;" placeholder="This week’s wins">
            </div>
            <div class="col-6 col-md-3 col-lg">
              <label class="form-label fw-semibold" for="fc_add_loss">This week’s Loss</label>
              <input type="text" name="loss" id="fc_add_loss" class="form-control" style="min-height:44px;" placeholder="This week’s losses">
            </div>
            <div class="col-6 col-md-6 col-lg">
              <label class="form-label fw-semibold" for="fc_add_profit">This week’s Profit</label>
              <input type="text" name="profit" id="fc_add_profit" class="form-control" style="min-height:44px;" placeholder="e.g. +200">
            </div>
            <div class="col-6 col-md-6 col-lg">
              <label class="form-label fw-semibold" for="core">For</label>
              <select name="core" id="core" class="form-select" style="min-height:44px;">
                  <option value="4core CFB">4core · CFB</option>
                  <option value="LYear CFB">Last Year · CFB</option>
                  <option value="4core NFL">4core · NFL</option>
                  <option value="LYear NFL">Last Year · NFL</option>
              </select>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn at-btn-ghost" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="add_employee_btn" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>



<div class="modal fade" id="defaultsport" tabindex="-1" aria-labelledby="fcDefaultModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="fcDefaultModalLabel">Default Sport</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="#" method="POST" id="save_default_sport" enctype="multipart/form-data">
        @csrf
        <div class="modal-body p-4 bg-light">
          
          <div class="row mb-2">
            <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-label="Default sport">
              <div class="form-check form-check-inline m-0 py-2 pe-3">
                <input class="form-check-input" type="radio" name="sport" value="all" id="fc_default_all">
                <label class="form-check-label fw-semibold" for="fc_default_all">OVERALL</label>
              </div>
              <div class="form-check form-check-inline m-0 py-2 pe-3">
                  <input class="form-check-input" type="radio" name="sport" value="4core NFL" id="fc_default_nfl">
                  <label class="form-check-label fw-semibold" for="fc_default_nfl">NFL</label>
              </div>
              <div class="form-check form-check-inline m-0 py-2 pe-3">
                  <input class="form-check-input" type="radio" name="sport" value="4core CFB" id="fc_default_cfb">
                  <label class="form-check-label fw-semibold" for="fc_default_cfb">CFB</label>
              </div>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn at-btn-ghost" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="add_default_btn" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>


{{-- edit header modal --}}
<div class="modal fade" id="editheaderModal" tabindex="-1" aria-labelledby="fcEditModalLabel"
  data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="fcEditModalLabel">Edit 4 Core Football Values</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="loadings text-center d-flex align-items-center justify-content-center" style="min-height:200px;" role="status" aria-live="polite">
        <div class="spinner-grow" role="status">
          <span class="visually-hidden">Loading…</span>
        </div>
      </div>
      <form action="#" method="POST" id="edit_header_form" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="header_id" id="header_id">
         <div class="modal-body p-4 bg-light">
          <div class="row g-3 mb-1">
                <div class="col-12 col-md-6 col-lg">
                    <label class="form-label fw-semibold" for="date_update">Date</label>
                    <input type="week" name="date_update" id="date_update" class="form-control" style="min-height:44px;" placeholder="2026-W43" pattern="\d{4}-W\d{2}" title="Year and ISO week, e.g. 2026-W43">
                </div>
                <div class="col-6 col-md-3 col-lg">
                    <label class="form-label fw-semibold" for="win_update">This week’s Win</label>
                    <input type="text" name="win_update" id="win_update" class="form-control" style="min-height:44px;" placeholder="This week’s wins">
                </div>
                <div class="col-6 col-md-3 col-lg">
                    <label class="form-label fw-semibold" for="loss_update">This week’s Loss</label>
                    <input type="text" name="loss_update" id="loss_update" class="form-control" style="min-height:44px;" placeholder="This week’s losses">
                </div>
            <div class="col-6 col-md-6 col-lg">
              <label class="form-label fw-semibold" for="profit_update">This week’s Profit</label>
               <input type="text" name="profit_update" id="profit_update" class="form-control" style="min-height:44px;" placeholder="e.g. +200">
            </div>
            <div class="col-6 col-md-6 col-lg">
              <label class="form-label fw-semibold" for="core_update">For</label>
              <select name="core_update" id="core_update" class="form-select" style="min-height:44px;">
                  <option value="4core CFB">4core · CFB</option>
                  <option value="LYear CFB">Last Year · CFB</option>
                  <option value="4core NFL">4core · NFL</option>
                  <option value="LYear NFL">Last Year · NFL</option>
              </select>
            </div>
            </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn at-btn-ghost" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="edit_header_btn" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
 
    </section>
    <!-- /.content -->
  <script src='https://cdn.jsdelivr.net/npm/jquery@3.7.0/dist/jquery.min.js'></script>
  <!-- <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js'></script> -->
  <!-- <script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script> -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

  <script>
    $(function() {
      function toast(icon, title) {
        if (typeof Swal === 'undefined') return;
        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: icon,
          title: title,
          showConfirmButton: false,
          timer: icon === 'error' ? 3200 : 2200,
        });
      }

      var FOR_LABELS = {
        '4core CFB': '4core · CFB',
        'LYear CFB': 'Last Year · CFB',
        '4core NFL': '4core · NFL',
        'LYear NFL': 'Last Year · NFL'
      };

      function syncForQuery(v) {
        try {
          var url = new URL(window.location.href);
          if (v) url.searchParams.set('for', v);
          else url.searchParams.delete('for');
          window.history.replaceState({}, '', url.pathname + url.search + url.hash);
        } catch (e) {}
      }

      function parseCellInt(raw) {
        var n = parseInt(String(raw == null ? '' : raw).replace(/[^0-9+-]/g, ''), 10);
        return isNaN(n) ? 0 : n;
      }

      function formatProfitDisplay(n) {
        return n > 0 ? ('+' + n) : String(n);
      }

      function liveSportForTally(filterVal) {
        var v = (filterVal || '').trim();
        if (!v) return '';
        if (v.indexOf('LYear ') === 0) return '4core ' + v.slice(6);
        return v;
      }

      function updateSeasonTally(table) {
        if (!table || !table.rows) {
          $('#seasonTallyRecord').text('—');
          $('#seasonTallyProfit').text('—');
          $('#seasonTallyWeeks').text('—');
          return;
        }
        var liveWant = liveSportForTally($('#forFilter').val());
        var win = 0, loss = 0, profit = 0, weeks = 0;
        table.rows().every(function () {
          var tr = this.node();
          var sport = ($(tr).attr('data-for') || '').trim();
          if (sport.indexOf('4core ') !== 0) return;
          if (liveWant && sport !== liveWant) return;
          var d = this.data();
          win += parseCellInt(d[1]);
          loss += parseCellInt(d[2]);
          profit += parseCellInt(d[3]);
          weeks += 1;
        });
        var label = liveWant ? (FOR_LABELS[liveWant] || liveWant) : 'football';
        $('#seasonTallyRecord').text(win + '–' + loss);
        $('#seasonTallyProfit').text(formatProfitDisplay(profit));
        $('#seasonTallyWeeks').text(String(weeks));
        $('#forFilterLive').append(' · Home ' + label + ' ' + win + '–' + loss);
      }

      function updateForMeta(table) {
        var v = ($('#forFilter').val() || '').trim();
        var info = table && table.page ? table.page.info() : null;
        var shown = info ? info.recordsDisplay : 0;
        var total = info ? info.recordsTotal : 0;
        var label = v ? (FOR_LABELS[v] || v) : 'all football';
        var meta = v
          ? ('Showing ' + shown + ' of ' + total + ' · ' + label)
          : ('Showing all ' + total + ' records');
        $('#forFilterMeta').text(meta);
        $('#forFilterLive').text(meta);
        updateSeasonTally(table);
      }

      // Exact FOR match via tr[data-for] (badge HTML breaks column regex).
      window.__fcForFilter = '';
      if (!window.__fcForFilterHooked) {
        window.__fcForFilterHooked = true;
        $.fn.dataTable.ext.search.push(function (settings, _data, dataIndex) {
          if (!settings.nTable || settings.nTable.id !== 'settings') return true;
          var want = window.__fcForFilter || '';
          if (!want) return true;
          var row = settings.aoData[dataIndex] && settings.aoData[dataIndex].nTr;
          return row ? (($(row).attr('data-for') || '') === want) : true;
        });
      }

      function applyForFilter(table) {
        if (!table) return;
        var v = ($('#forFilter').val() || '').trim();
        window.__fcForFilter = v;
        table.column(4).search(''); // clear any old column regex
        table.draw();
        syncForQuery(v);
        updateForMeta(table);
      }

      (function initForFromQuery() {
        try {
          var q = new URLSearchParams(window.location.search).get('for') || '';
          if (!q) return;
          var match = $('#forFilter option').filter(function () { return this.value === q; }).length;
          if (match) $('#forFilter').val(q);
        } catch (e) {}
      })();

      $('#forFilter').on('change', function () {
        if ($.fn.DataTable.isDataTable('#settings')) {
          applyForFilter($('#settings').DataTable());
        }
      });
 
      // add new employee ajax request
      $("#add_employee_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#add_employee_btn").text('Adding...');
        $.ajax({
          url: '{{ route('store_fourcore') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              toast('success', '4 Cores added successfully');
              fetchSettings();
            } else {
              toast('error', (response && response.message) || 'Add failed');
            }
            $("#add_employee_btn").text('Save');
            $("#add_employee_form")[0].reset();
            $("#addEmployeeModal").modal('hide');
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
          },
          error: function () {
            $("#add_employee_btn").text('Save');
            toast('error', 'Add failed');
          }
        });
      });


      $("#defaultsport").on('show.bs.modal', function() {
          $.ajax({
              url: '{{ route('get_default_sport_core') }}', // Make sure to add this route in your routes file
              method: 'get',
              dataType: 'json',
              success: function(response) {
                if (response.status == 200 && response.sport) {
                    
                    $("input[name='sport']").prop('checked', false);
                      // Deselect all radio buttons first
                      console.log("Sport received:", response.sport); // Debugging

                    if (response.sport && response.sport !== "all") {
                        $("input[name='sport'][value='" + response.sport + "']").prop('checked', true);
                    } else {
                        console.log("Setting 'all' as checked"); // Debugging
                        $("input[name='sport'][value='all']").prop("checked", true).trigger("change");
                    }

                  }
              }
          });
      });
 

       
      $("#save_default_sport").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#add_default_btn").text('Adding...');
        $.ajax({
          url: '{{ route('store_defaultminutes_core') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              toast('success', 'Selected sport updated successfully');
              fetchSettings();
            } else {
              toast('error', (response && response.message) || 'Update failed');
            }
            $("#add_default_btn").text('Save');
            $("#save_default_sport")[0].reset();
            $("#defaultsport").modal('hide');
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
          },
          error: function () {
            $("#add_default_btn").text('Save');
            toast('error', 'Update failed');
          }
        });
      });
 
   
   

      // update header ajax request
      $("#edit_header_form").submit(function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $("#edit_header_btn").text('Updating...');
        $.ajax({
          url: '{{ route('updateSettings_fourcore') }}',
          method: 'post',
          data: fd,
          cache: false,
          contentType: false,
          processData: false,
          dataType: 'json',
          success: function(response) {
            if (response.status == 200) {
              toast('success', '4 Cores updated successfully');
              fetchSettings();
            } else {
              toast('error', (response && response.message) || 'Update failed');
            }
            $("#edit_header_btn").text('Update');
            $("#edit_header_form")[0].reset();
            $("#editheaderModal").modal('hide');
            $('body').removeClass('modal-open'); // Remove modal-open class from body
            $('.modal-backdrop').remove(); // Remove modal backdrop
          },
          error: function () {
            $("#edit_header_btn").text('Update');
            toast('error', 'Update failed');
          }
        });
      });


 
      fetchSettings();
 

      function fetchSettings() {
        $.ajax({
          url: '{{ route('fourcore') }}',
          method: 'get',
          success: function(response) {
            $("#show_spotlight").html(response);
            if ($.fn.DataTable.isDataTable('#settings')) {
              $('#settings').DataTable().destroy();
            }
            var table = $("#settings").DataTable({
              order: [[0, 'desc']],
              pageLength: 100,
              drawCallback: function () {
                updateForMeta(this.api());
              }
            });
            applyForFilter(table);
          },
          error: function () {
            toast('error', 'Could not load 4 Core records');
          }
        });


      }

      // Lets the rollover module refresh the table without a page reload.
      window.fourCoreReloadTable = fetchSettings;


      // edit Header ajax request
      $(document).on('click', '.editIconSettings', function(e) {
        e.preventDefault();
        show_load();
        let id = $(this).attr('id');
        $.ajax({
          url: '{{ route('editfourcore') }}',
          method: 'get',
          data: {
            id: id,
            _token: '{{ csrf_token() }}'
          },
          success: function(response) {
            $("#date_update").val(response.date_week);
            $("#win_update").val(response.win);
            $("#loss_update").val(response.loss);
            $("#category_update").val(response.category);
            $("#profit_update").val(response.profit);
            $("#core_update").val(response.sport);
            $("#header_id").val(response.id);
            hide_load();
          }
        });
      });


      // delete fourcore ajax request
      $(document).on('click', '.deleteIcon', function(e) {
        e.preventDefault();
        let id = $(this).attr('id');
        let csrf = '{{ csrf_token() }}';
        Swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#dc3545',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            $.ajax({
              url: '{{ route('deletefourcore') }}',
              method: 'delete',
              data: { id: id, _token: csrf },
              success: function() {
                Swal.fire({toast:true,position:'top-end',icon:'success',title:'Record removed.',showConfirmButton:false,timer:2200});
                fetchSettings();
              }
            });
          }
        });
      });


function show_load(){
        $('.loadings').show();
        $('form').hide();
}

function hide_load(){  
        $('.loadings').hide();
        $('form').show();
}
    });
  </script>
  <script src="{{ asset('js/modules/four-core/rollover.js') }}?v={{ @filemtime(public_path('js/modules/four-core/rollover.js')) ?: 1 }}"></script>

@endsection