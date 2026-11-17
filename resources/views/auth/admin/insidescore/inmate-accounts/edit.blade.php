@extends('auth.layouts')

@section('content')
@php $returnUrl = $returnUrl ?? route('inmate-accounts.index'); @endphp
@include('auth.admin.insidescore.inmate-accounts.partials.form-styles')

@include('auth.partials.admin-page-header', [
  'title' => 'Edit Inmate Account',
  'subtitle' => $inmateAccount->name ?? 'Update subscription, payment, and placement.',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Inmate Accounts', 'url' => $returnUrl],
    ['label' => 'Edit'],
  ],
])

<div class="container-fluid px-3 px-md-4 ia-page">
  <div class="ia-form-page">
    @if(session('success'))
      <div class="ia-banner" role="status">
        <p class="ia-banner-body">{{ session('success') }}</p>
        <button type="button" class="ia-banner-close" data-bs-dismiss="alert" onclick="this.closest('.ia-banner').remove()" aria-label="Dismiss">
          <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
      </div>
    @endif

    @include('auth.admin.insidescore.inmate-accounts.partials.form', [
      'mode' => 'edit',
      'inmateAccount' => $inmateAccount,
      'returnUrl' => $returnUrl,
      'inmateFacilities' => $inmateFacilities,
      'corrlinksAccounts' => $corrlinksAccounts,
      'subOptionChoices' => $subOptionChoices,
      'paymentMethodChoices' => $paymentMethodChoices,
    ])

    @include('auth.admin.insidescore.inmate-accounts.partials.payment-history', [
      'paymentHistories' => $paymentHistories,
      'paymentMethodChoices' => $paymentMethodChoices,
    ])
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
  $('#sub_options').select2({ theme: 'bootstrap-5', placeholder: 'Select options...', allowClear: true, width: '100%' });
  $('#inmate_facility_id').select2({ theme: 'bootstrap-5', placeholder: '— Select —', allowClear: true, width: '100%' });
  $('#corrlinks_account_id').select2({ theme: 'bootstrap-5', placeholder: '— Select —', allowClear: true, width: '100%' });
  $('#second_corrlinks_account_id').select2({ theme: 'bootstrap-5', placeholder: '— Select —', allowClear: true, width: '100%' });
});
</script>
@endpush
