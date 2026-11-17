@extends('auth.layouts')

@section('content')
@php $returnUrl = $returnUrl ?? route('inmate-accounts.index'); @endphp
@include('auth.admin.insidescore.inmate-accounts.partials.form-styles')

@include('auth.partials.admin-page-header', [
  'title' => 'Add Inmate Account',
  'subtitle' => 'Create a new Insidescore subscription account.',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Inmate Accounts', 'url' => $returnUrl],
    ['label' => 'Add'],
  ],
])

<div class="container-fluid px-3 px-md-4 ia-page">
  <div class="ia-form-page">
    @include('auth.admin.insidescore.inmate-accounts.partials.form', [
      'mode' => 'create',
      'inmateAccount' => null,
      'returnUrl' => $returnUrl,
      'inmateFacilities' => $inmateFacilities,
      'corrlinksAccounts' => $corrlinksAccounts,
      'subOptionChoices' => $subOptionChoices,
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
