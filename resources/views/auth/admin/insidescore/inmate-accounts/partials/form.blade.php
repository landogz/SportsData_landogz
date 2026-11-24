@php
  $mode = $mode ?? 'create';
  $isEdit = $mode === 'edit';
  $account = $inmateAccount ?? null;
  $returnUrl = $returnUrl ?? route('inmate-accounts.index');
  $action = $isEdit
      ? route('inmate-accounts.update', $account)
      : route('inmate-accounts.store');
  $submitLabel = $isEdit ? 'Update' : 'Save';

  $val = function (string $key, $default = null) use ($isEdit, $account) {
      if ($isEdit && $account) {
          return old($key, $default);
      }
      return old($key, $default);
  };

  $selectedSub = old('sub_options');
  if (!is_array($selectedSub)) {
      if ($isEdit && $account && $account->sub_options) {
          $selectedSub = array_map('trim', explode(',', $account->sub_options));
      } else {
          $selectedSub = [];
      }
  }

  $paymentAmountDefault = '';
  if ($isEdit && $account && $account->payment_amount !== null) {
      $paymentAmountDefault = number_format((float) $account->payment_amount, 2, '.', '');
  }

  $paymentDateDefault = $isEdit
      ? ($account?->payment_date?->format('Y-m-d') ?? '')
      : now()->format('Y-m-d');
@endphp

<form action="{{ $action }}" method="POST" class="ia-inmate-form" novalidate>
  @csrf
  @if($isEdit)
    @method('PUT')
  @endif
  <input type="hidden" name="return" value="{{ old('return', $returnUrl) }}">

  <div class="ia-form-actions ia-form-actions-top">
    <button type="submit" class="ia-btn ia-btn-primary">
      <i class="bi bi-check-lg" aria-hidden="true"></i> {{ $submitLabel }}
    </button>
    <a href="{{ $returnUrl }}" class="ia-btn ia-btn-ghost">Cancel</a>
  </div>

  <div class="ia-form-columns">
    <div class="ia-form-col">
      {{-- Account: Identity + SMS --}}
      <section class="ia-card" aria-labelledby="ia-sec-account">
        <div class="ia-card-section-head">
          <span class="ia-card-section-icon" aria-hidden="true"><i class="bi bi-person"></i></span>
          <div>
            <h2 class="ia-title" id="ia-sec-account">Account</h2>
          </div>
        </div>
        <div class="ia-form-grid is-2">
          <div class="ia-field">
            <label for="name" class="ia-form-label">Name <span class="ia-req">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
              value="{{ $val('name', $isEdit ? $account->name : null) }}" required autocomplete="name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="inmate_id" class="ia-form-label">Inmate ID</label>
            <input type="text" class="form-control @error('inmate_id') is-invalid @enderror" id="inmate_id" name="inmate_id"
              value="{{ $val('inmate_id', $isEdit ? $account->inmate_id : null) }}">
            @error('inmate_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="sms_number" class="ia-form-label">SMS Number</label>
            <input type="text" class="form-control @error('sms_number') is-invalid @enderror" id="sms_number" name="sms_number"
              value="{{ $val('sms_number', $isEdit ? $account->sms_number : null) }}" inputmode="tel">
            @error('sms_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="sms_exp_date" class="ia-form-label">SMS Exp Date</label>
            <input type="date" class="form-control @error('sms_exp_date') is-invalid @enderror" id="sms_exp_date" name="sms_exp_date"
              value="{{ $val('sms_exp_date', $isEdit ? $account->sms_exp_date?->format('Y-m-d') : null) }}">
            @error('sms_exp_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </section>

      {{-- Subscription --}}
      <section class="ia-card" aria-labelledby="ia-sec-sub">
        <div class="ia-card-section-head">
          <span class="ia-card-section-icon" aria-hidden="true"><i class="bi bi-calendar2-check"></i></span>
          <div>
            <h2 class="ia-title" id="ia-sec-sub">Subscription</h2>
          </div>
        </div>
        <div class="ia-form-grid is-2">
          <div class="ia-field ia-span-2">
            <label for="sub_options" class="ia-form-label">Sub Options</label>
            <select class="form-select @error('sub_options') is-invalid @enderror" id="sub_options" name="sub_options[]" multiple>
              @foreach($subOptionChoices as $value => $label)
                <option value="{{ $value }}" {{ in_array($value, $selectedSub, true) ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
            @error('sub_options')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="sub_exp_date" class="ia-form-label">Sub Exp Date</label>
            <input type="date" class="form-control @error('sub_exp_date') is-invalid @enderror" id="sub_exp_date" name="sub_exp_date"
              value="{{ $val('sub_exp_date', $isEdit ? $account->sub_exp_date?->format('Y-m-d') : null) }}">
            @error('sub_exp_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </section>

      {{-- Placement --}}
      <section class="ia-card" aria-labelledby="ia-sec-place">
        <div class="ia-card-section-head">
          <span class="ia-card-section-icon" aria-hidden="true"><i class="bi bi-building"></i></span>
          <div>
            <h2 class="ia-title" id="ia-sec-place">Placement</h2>
          </div>
        </div>
        <div class="ia-form-grid is-2">
          <div class="ia-field ia-span-2">
            <label for="inmate_facility_id" class="ia-form-label">Inmate Facility</label>
            <select class="form-select @error('inmate_facility_id') is-invalid @enderror" id="inmate_facility_id" name="inmate_facility_id">
              <option value="">— Select —</option>
              @foreach($inmateFacilities as $f)
                <option value="{{ $f->id }}" {{ (string) $val('inmate_facility_id', $isEdit ? $account->inmate_facility_id : null) === (string) $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
              @endforeach
            </select>
            @error('inmate_facility_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="corrlinks_account_id" class="ia-form-label">Corrlinks Account</label>
            <select class="form-select @error('corrlinks_account_id') is-invalid @enderror" id="corrlinks_account_id" name="corrlinks_account_id">
              <option value="">— Select —</option>
              @foreach($corrlinksAccounts as $c)
                <option value="{{ $c->id }}" {{ (string) $val('corrlinks_account_id', $isEdit ? $account->corrlinks_account_id : null) === (string) $c->id ? 'selected' : '' }}>{{ $c->username }}</option>
              @endforeach
            </select>
            @error('corrlinks_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="second_corrlinks_account_id" class="ia-form-label">2nd Corrlinks</label>
            <select class="form-select @error('second_corrlinks_account_id') is-invalid @enderror" id="second_corrlinks_account_id" name="second_corrlinks_account_id">
              <option value="">— Select —</option>
              @foreach($corrlinksAccounts as $c)
                <option value="{{ $c->id }}" {{ (string) $val('second_corrlinks_account_id', $isEdit ? $account->second_corrlinks_account_id : null) === (string) $c->id ? 'selected' : '' }}>{{ $c->username }}</option>
              @endforeach
            </select>
            @error('second_corrlinks_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </section>
    </div>

    <div class="ia-form-col">
      {{-- Payment --}}
      <section class="ia-card" aria-labelledby="ia-sec-pay">
        <div class="ia-card-section-head">
          <span class="ia-card-section-icon" aria-hidden="true"><i class="bi bi-credit-card"></i></span>
          <div>
            <h2 class="ia-title" id="ia-sec-pay">Payment</h2>
          </div>
        </div>
        <div class="ia-form-grid is-2">
          <div class="ia-field">
            <label for="payment_date" class="ia-form-label">Payment date</label>
            <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date"
              value="{{ $val('payment_date', $paymentDateDefault) }}">
            @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="payment_method" class="ia-form-label">Payment method</label>
            <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method">
              <option value="">— Select —</option>
              @foreach($paymentMethodChoices as $value => $label)
                <option value="{{ $value }}" {{ $val('payment_method', $isEdit ? $account->payment_method : null) === $value ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
            @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="payment_amount" class="ia-form-label">Amount</label>
            <input type="number" step="0.01" min="0" class="form-control @error('payment_amount') is-invalid @enderror" id="payment_amount" name="payment_amount"
              value="{{ $val('payment_amount', $paymentAmountDefault) }}" placeholder="0.00" inputmode="decimal">
            @error('payment_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="payee_name" class="ia-form-label">Payee name</label>
            <input type="text" class="form-control @error('payee_name') is-invalid @enderror" id="payee_name" name="payee_name"
              value="{{ $val('payee_name', $isEdit ? $account->payee_name : null) }}">
            @error('payee_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="payee_email" class="ia-form-label">Payee email</label>
            <input type="email" class="form-control @error('payee_email') is-invalid @enderror" id="payee_email" name="payee_email"
              value="{{ $val('payee_email', $isEdit ? $account->payee_email : null) }}" autocomplete="email">
            @error('payee_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="ia-field">
            <label for="payee_mobile" class="ia-form-label">Payee mobile</label>
            <input type="text" class="form-control @error('payee_mobile') is-invalid @enderror" id="payee_mobile" name="payee_mobile"
              value="{{ $val('payee_mobile', $isEdit ? $account->payee_mobile : null) }}" inputmode="tel">
            @error('payee_mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </section>

      {{-- Notes --}}
      <section class="ia-card" aria-labelledby="ia-sec-notes">
        <div class="ia-card-section-head">
          <span class="ia-card-section-icon" aria-hidden="true"><i class="bi bi-chat-left-text"></i></span>
          <div>
            <h2 class="ia-title" id="ia-sec-notes">Notes</h2>
          </div>
        </div>
        <div class="ia-form-grid">
          <div class="ia-field">
            <label for="remarks" class="ia-form-label">Remarks</label>
            <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="5">{{ $val('remarks', $isEdit ? $account->remarks : null) }}</textarea>
            @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
        </div>
      </section>
    </div>
  </div>
</form>
