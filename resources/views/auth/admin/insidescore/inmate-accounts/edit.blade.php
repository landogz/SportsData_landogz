@extends('auth.layouts')

@section('content')
<style>
    .page-header { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; padding: 2rem 0; margin-bottom: 2rem; border-radius: 0 0 20px 20px; }
    .page-header h1 { font-weight: 700; font-size: 2.2rem; margin: 0; }
    .page-header .breadcrumb { background: transparent; padding: 0; margin: 0; }
    .page-header .breadcrumb-item a { color: rgba(255,255,255,0.9); text-decoration: none; }
    .form-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); border: 1px solid #e9ecef; }
    .form-card .card-head { background: #f8f9fa; border-bottom: 2px solid #dee2e6; padding: 1rem 1.5rem; font-weight: 600; color: #2c3e50; }
    .form-card .card-body { padding: 1.5rem; }
</style>
<div class="page-header">
    <div class="p-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('inmate-accounts.index') }}">Inmate Accounts</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
        <h1>Edit Inmate Account</h1>
    </div>
</div>

<section class="section">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="form-card">
                <div class="card-head"><i class="bi bi-pencil me-2"></i>Edit inmate account</div>
                <div class="card-body">
                    <form action="{{ route('inmate-accounts.update', $inmateAccount) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $inmateAccount->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="inmate_id" class="form-label">Inmate ID</label>
                            <input type="text" class="form-control @error('inmate_id') is-invalid @enderror" id="inmate_id" name="inmate_id" value="{{ old('inmate_id', $inmateAccount->inmate_id) }}">
                            @error('inmate_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sub_options" class="form-label">Sub Options</label>
                                <select class="form-select @error('sub_options') is-invalid @enderror" id="sub_options" name="sub_options[]" multiple>
                                    @php
                                        $selectedSub = old('sub_options');
                                        if (!is_array($selectedSub)) {
                                            $selectedSub = $inmateAccount->sub_options ? array_map('trim', explode(',', $inmateAccount->sub_options)) : [];
                                        }
                                    @endphp
                                    @foreach($subOptionChoices as $value => $label)
                                        <option value="{{ $value }}" {{ in_array($value, $selectedSub) ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('sub_options')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sub_exp_date" class="form-label">Sub Exp Date</label>
                                <input type="date" class="form-control @error('sub_exp_date') is-invalid @enderror" id="sub_exp_date" name="sub_exp_date" value="{{ old('sub_exp_date', $inmateAccount->sub_exp_date?->format('Y-m-d')) }}">
                                @error('sub_exp_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="sms_number" class="form-label">SMS Number</label>
                                <input type="text" class="form-control @error('sms_number') is-invalid @enderror" id="sms_number" name="sms_number" value="{{ old('sms_number', $inmateAccount->sms_number) }}">
                                @error('sms_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sms_exp_date" class="form-label">SMS Exp Date</label>
                                <input type="date" class="form-control @error('sms_exp_date') is-invalid @enderror" id="sms_exp_date" name="sms_exp_date" value="{{ old('sms_exp_date', $inmateAccount->sms_exp_date?->format('Y-m-d')) }}">
                                @error('sms_exp_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="inmate_facility_id" class="form-label">Inmate Facility</label>
                                <select class="form-select @error('inmate_facility_id') is-invalid @enderror" id="inmate_facility_id" name="inmate_facility_id">
                                    <option value="">— Select —</option>
                                    @foreach($inmateFacilities as $f)
                                        <option value="{{ $f->id }}" {{ old('inmate_facility_id', $inmateAccount->inmate_facility_id) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                                    @endforeach
                                </select>
                                @error('inmate_facility_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="corrlinks_account_id" class="form-label">Corrlinks Account</label>
                                <select class="form-select @error('corrlinks_account_id') is-invalid @enderror" id="corrlinks_account_id" name="corrlinks_account_id">
                                    <option value="">— Select —</option>
                                    @foreach($corrlinksAccounts as $c)
                                        <option value="{{ $c->id }}" {{ old('corrlinks_account_id', $inmateAccount->corrlinks_account_id) == $c->id ? 'selected' : '' }}>{{ $c->username }}</option>
                                    @endforeach
                                </select>
                                @error('corrlinks_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="second_corrlinks_account_id" class="form-label">2nd Corrlinks Account</label>
                                <select class="form-select @error('second_corrlinks_account_id') is-invalid @enderror" id="second_corrlinks_account_id" name="second_corrlinks_account_id">
                                    <option value="">— Select —</option>
                                    @foreach($corrlinksAccounts as $c)
                                        <option value="{{ $c->id }}" {{ old('second_corrlinks_account_id', $inmateAccount->second_corrlinks_account_id) == $c->id ? 'selected' : '' }}>{{ $c->username }}</option>
                                    @endforeach
                                </select>
                                @error('second_corrlinks_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="card-head mt-2 mb-3" style="border-radius:8px;"><i class="bi bi-credit-card me-2"></i>Payment</div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="payment_date" class="form-label">Payment date</label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date', $inmateAccount->payment_date?->format('Y-m-d')) }}">
                                @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="payment_method" class="form-label">Payment method</label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method">
                                    <option value="">— Select —</option>
                                    @foreach($paymentMethodChoices as $value => $label)
                                        <option value="{{ $value }}" {{ old('payment_method', $inmateAccount->payment_method) === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="payment_amount" class="form-label">Amount</label>
                                <input type="number" step="0.01" min="0" class="form-control @error('payment_amount') is-invalid @enderror" id="payment_amount" name="payment_amount" value="{{ old('payment_amount', $inmateAccount->payment_amount !== null ? number_format((float) $inmateAccount->payment_amount, 2, '.', '') : '') }}" placeholder="0.00">
                                @error('payment_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="payee_name" class="form-label">Payee name</label>
                                <input type="text" class="form-control @error('payee_name') is-invalid @enderror" id="payee_name" name="payee_name" value="{{ old('payee_name', $inmateAccount->payee_name) }}">
                                @error('payee_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="payee_email" class="form-label">Payee email</label>
                                <input type="email" class="form-control @error('payee_email') is-invalid @enderror" id="payee_email" name="payee_email" value="{{ old('payee_email', $inmateAccount->payee_email) }}">
                                @error('payee_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="payee_mobile" class="form-label">Payee mobile</label>
                                <input type="text" class="form-control @error('payee_mobile') is-invalid @enderror" id="payee_mobile" name="payee_mobile" value="{{ old('payee_mobile', $inmateAccount->payee_mobile) }}">
                                @error('payee_mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="remarks" class="form-label">Remarks</label>
                            <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3">{{ old('remarks', $inmateAccount->remarks) }}</textarea>
                            @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <hr class="my-4">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Update</button>
                            <a href="{{ route('inmate-accounts.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            @include('auth.admin.insidescore.inmate-accounts.partials.payment-history', [
                'paymentHistories' => $paymentHistories,
                'paymentMethodChoices' => $paymentMethodChoices,
            ])
        </div>
    </div>
</section>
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
