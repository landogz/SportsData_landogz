@extends('auth.layouts')

@section('content')
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Change Password',
  'mcSubtitle' => 'Update your account password. Use at least 8 characters — you can show each field while typing.',
  'mcCrumbs' => [
      ['label' => 'Member Center', 'url' => route('member')],
      ['label' => 'Change Password'],
  ],
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  <div class="mc-card is-narrow">
    <p class="mc-card-title">Security</p>

    @if(session('success'))
      <div class="mc-badge is-active mb-3" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="mc-alert-error mb-3" role="alert" id="changePasswordErrorSummary" tabindex="-1">
        <p class="mc-alert-error-title">Could not update</p>
        <ul>
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form id="changePasswordForm" method="POST" action="{{ route('change-password.update') }}" novalidate>
      @csrf

      <div class="mc-field mb-3">
        <label for="current_password">Current password</label>
        <div class="mc-pw">
          <input type="password"
                 class="@error('current_password') is-invalid @enderror"
                 id="current_password"
                 name="current_password"
                 required
                 autocomplete="current-password">
          <button type="button" class="mc-pw-toggle" data-mc-pw-toggle="current_password" aria-label="Show current password" aria-pressed="false">
            <i class="bi bi-eye" aria-hidden="true"></i>
          </button>
        </div>
        @error('current_password')
          <p class="mc-field-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="mc-field mb-3">
        <label for="password">New password</label>
        <div class="mc-pw">
          <input type="password"
                 class="@error('password') is-invalid @enderror"
                 id="password"
                 name="password"
                 required
                 autocomplete="new-password"
                 minlength="8">
          <button type="button" class="mc-pw-toggle" data-mc-pw-toggle="password" aria-label="Show new password" aria-pressed="false">
            <i class="bi bi-eye" aria-hidden="true"></i>
          </button>
        </div>
        <p class="mc-field-hint">At least 8 characters.</p>
        @error('password')
          <p class="mc-field-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="mc-field mb-4">
        <label for="password_confirmation">Confirm new password</label>
        <div class="mc-pw">
          <input type="password"
                 id="password_confirmation"
                 name="password_confirmation"
                 required
                 autocomplete="new-password"
                 minlength="8">
          <button type="button" class="mc-pw-toggle" data-mc-pw-toggle="password_confirmation" aria-label="Show confirm password" aria-pressed="false">
            <i class="bi bi-eye" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      <div class="d-flex flex-column flex-sm-row flex-wrap gap-2 justify-content-sm-between">
        <a href="{{ route('member') }}" class="mc-btn mc-btn-ghost">
          <i class="bi bi-arrow-left" aria-hidden="true"></i> Cancel
        </a>
        <button type="submit" class="mc-btn mc-btn-primary" id="changePasswordSubmit">
          <i class="bi bi-shield-lock" aria-hidden="true"></i> Update password
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
(function () {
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

  function firstError(err) {
    var data = err && err.response && err.response.data;
    if (!data) return err.message || 'Unable to update password.';
    if (data.message) return data.message;
    var errors = data.errors || {};
    var keys = Object.keys(errors);
    if (!keys.length) return 'Unable to update password.';
    var first = errors[keys[0]];
    return Array.isArray(first) ? first[0] : String(first);
  }

  document.querySelectorAll('[data-mc-pw-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-mc-pw-toggle');
      var input = document.getElementById(id);
      if (!input) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-pressed', show ? 'true' : 'false');
      btn.setAttribute('aria-label', (show ? 'Hide' : 'Show') + ' password');
      var icon = btn.querySelector('i');
      if (icon) {
        icon.classList.toggle('bi-eye', !show);
        icon.classList.toggle('bi-eye-slash', show);
      }
    });
  });

  var form = document.getElementById('changePasswordForm');
  if (!form || typeof axios === 'undefined') return;

  var csrf = document.querySelector('meta[name="csrf-token"]');
  if (csrf) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrf.getAttribute('content');
  }
  axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
  axios.defaults.headers.common['Accept'] = 'application/json';

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var submitBtn = document.getElementById('changePasswordSubmit');
    var original = submitBtn ? submitBtn.innerHTML : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="bi bi-hourglass-split" aria-hidden="true"></i> Updating…';
    }

    axios.post(form.getAttribute('action'), new FormData(form))
      .then(function (res) {
        var ok = res.data && (res.data.success || res.data.status);
        if (!ok) throw new Error((res.data && res.data.message) || 'Update failed');
        toast('success', (res.data && res.data.message) || 'Password changed successfully!');
        form.reset();
      })
      .catch(function (err) {
        toast('error', firstError(err));
      })
      .finally(function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = original;
        }
      });
  });
})();
</script>
@endpush
