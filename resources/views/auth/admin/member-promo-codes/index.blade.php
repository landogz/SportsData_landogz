@extends('auth.layouts')

@section('content')
<style>
  .mpc-card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:1.15rem;margin-bottom:1rem;box-shadow:0 2px 12px rgba(0,0,0,.06)}
  .mpc-toolbar{display:flex;flex-wrap:wrap;gap:.65rem;align-items:flex-end;margin-bottom:1rem}
  .mpc-field{display:flex;flex-direction:column;gap:.3rem;flex:1 1 140px}
  .mpc-field label{font-size:10px;font-weight:700;text-transform:uppercase;color:#64748b}
  .mpc-field input,.mpc-field select{min-height:44px;border:1px solid #d0d5dd;border-radius:10px;padding:.45rem .75rem}
  .mpc-btn{appearance:none;border:0;border-radius:10px;min-height:44px;padding:.5rem 1rem;font-weight:700;cursor:pointer}
  .mpc-btn-primary{background:#ff6b2c;color:#fff}
  .mpc-btn-ghost{background:#f1f5f9;color:#0b2545;border:1px solid #e2e8f0}
  #mpcTable{font-size:12px}
  .mpc-modal{position:fixed;inset:0;background:rgba(15,23,42,.45);display:none;align-items:flex-end;justify-content:center;padding:1rem;z-index:2000}
  .mpc-modal.is-open{display:flex}
  .mpc-modal-panel{background:#fff;border-radius:16px 16px 0 0;width:min(100%,640px);max-height:90vh;overflow:auto;padding:1.25rem}
  @media(min-width:768px){.mpc-modal{align-items:center}.mpc-modal-panel{border-radius:16px}}
</style>

<div class="admin-page-header">
  <div class="container-fluid px-3 px-md-4">
    <h1>Promo Codes</h1>
    <p class="admin-page-header-sub mb-0">DB-backed promos with caps, date windows, and daily hours.</p>
  </div>
</div>

<div class="container-fluid px-3 px-md-4 pb-5" id="mpc-root" data-csrf="{{ csrf_token() }}">
  <div class="mpc-card">
    <div class="mpc-toolbar">
      <button type="button" class="mpc-btn mpc-btn-primary" data-mpc-create>New promo</button>
    </div>
    <div class="table-responsive">
      <table class="table table-striped" id="mpcTable">
        <thead>
          <tr>
            <th>Code</th><th>Label</th><th>Benefit</th><th>Redemptions</th><th>Active</th><th>Window</th><th></th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

<div class="mpc-modal" id="mpcModal" aria-hidden="true">
  <div class="mpc-modal-panel">
    <h2 class="h5 fw-bold" data-mpc-modal-title>New promo</h2>
    <form id="mpcForm" class="mt-3">
      <input type="hidden" data-mpc-field="uuid">
      <div class="row g-2">
        <div class="col-6"><label class="small fw-bold">Code</label><input class="form-control" data-mpc-field="code" required></div>
        <div class="col-6"><label class="small fw-bold">Label</label><input class="form-control" data-mpc-field="label" required></div>
        <div class="col-12"><label class="small fw-bold">Description</label><textarea class="form-control" data-mpc-field="description" rows="2"></textarea></div>
        <div class="col-6"><label class="small fw-bold">Plan</label><select class="form-select" data-mpc-field="plan_code"><option value="">—</option>@foreach($plans as $p)<option value="{{ $p['code'] }}">{{ $p['name'] }}</option>@endforeach</select></div>
        <div class="col-6"><label class="small fw-bold">Grant days</label><input type="number" class="form-control" data-mpc-field="grant_days" min="1"></div>
        <div class="col-6"><label class="small fw-bold">Max total</label><input type="number" class="form-control" data-mpc-field="max_redemptions_total" min="1" placeholder="Unlimited"></div>
        <div class="col-6"><label class="small fw-bold">Max per user</label><input type="number" class="form-control" data-mpc-field="max_redemptions_per_user" value="1" min="1"></div>
        <div class="col-6"><label class="small fw-bold">Starts</label><input type="datetime-local" class="form-control" data-mpc-field="starts_at"></div>
        <div class="col-6"><label class="small fw-bold">Ends</label><input type="datetime-local" class="form-control" data-mpc-field="ends_at"></div>
        <div class="col-6"><label class="small fw-bold">Daily start</label><input type="time" class="form-control" data-mpc-field="daily_start_time"></div>
        <div class="col-6"><label class="small fw-bold">Daily end</label><input type="time" class="form-control" data-mpc-field="daily_end_time"></div>
        <div class="col-12 form-check"><input type="checkbox" class="form-check-input" data-mpc-field="is_active" checked id="mpcActive"><label class="form-check-label" for="mpcActive">Active</label></div>
      </div>
      <div class="d-flex gap-2 mt-3">
        <button type="button" class="mpc-btn mpc-btn-ghost flex-fill" data-mpc-close>Cancel</button>
        <button type="submit" class="mpc-btn mpc-btn-primary flex-fill">Save</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
  window.MemberPromoConfig = {
    datatableUrl: @json(url('/api/v1/member-promo-codes/datatable')),
    baseUrl: @json(url('/api/v1/member-promo-codes')),
    csrfToken: @json(csrf_token()),
  };
</script>
<script src="{{ asset('js/modules/member-promo-codes/admin-board.js') }}?v=1"></script>
@endpush
