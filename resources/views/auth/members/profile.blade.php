@extends('auth.layouts')

@section('content')
@php
  $user = ($page['user'] ?? []);
  $img = $user['image'] ?? asset('img/newsletter-img.png');
@endphp
@include('auth.members.partials.styles')
@include('auth.members.partials.header', [
  'mcTitle' => 'Profile Details',
  'mcSubtitle' => 'Update your name, email, photo, and password — saved instantly without a full page form reload.',
])

<div class="container-fluid px-3 px-md-4 mc-page mc-wrap">
  <div class="mc-card">
    <p class="mc-card-title">Edit profile</p>
    <form id="mcProfileForm" enctype="multipart/form-data" autocomplete="off">
      @csrf
      <div class="mc-profile-layout">
        <div class="mc-profile-side">
          <img id="mcProfilePreview" class="mc-profile-pic" src="{{ $img }}" alt="Profile">
          <label class="mc-btn mc-btn-ghost mc-btn-block" for="mcProfileImage" style="cursor:pointer;">
            <i class="bi bi-camera"></i> Change photo
          </label>
          <input type="file" name="profile_image" id="mcProfileImage" accept="image/*" class="d-none">
          <p style="margin:.75rem 0 0;font-size:.8rem;color:#64748b;">JPG/PNG up to 2MB</p>
        </div>
        <div>
          <div class="mc-grid mc-grid-2 mb-3">
            <div class="mc-field">
              <label for="fullName">Full name</label>
              <input type="text" name="fullName" id="fullName" value="{{ auth()->user()->name }}" required maxlength="255">
            </div>
            <div class="mc-field">
              <label for="Email">Email</label>
              <input type="email" name="email" id="Email" value="{{ auth()->user()->email }}" required maxlength="255">
            </div>
          </div>
          <p class="mc-card-title">Change password (optional)</p>
          <div class="mc-grid mc-grid-3 mb-3">
            <div class="mc-field">
              <label for="currentPassword">Current password</label>
              <input type="password" name="current_password" id="currentPassword" autocomplete="current-password">
            </div>
            <div class="mc-field">
              <label for="newPassword">New password</label>
              <input type="password" name="new_password" id="newPassword" autocomplete="new-password" minlength="8">
            </div>
            <div class="mc-field">
              <label for="confirmPassword">Confirm password</label>
              <input type="password" name="new_password_confirmation" id="confirmPassword" autocomplete="new-password" minlength="8">
            </div>
          </div>
          <div class="d-flex flex-wrap gap-2 justify-content-end">
            <a href="{{ route('member') }}" class="mc-btn mc-btn-ghost">Cancel</a>
            <button type="submit" class="mc-btn mc-btn-primary">Save changes</button>
          </div>
        </div>
      </div>
    </form>
  </div>

  <div
    class="mc-card"
    data-mc-email-settings
    data-mc-email-settings-url="{{ url('/api/v1/member-center/email-settings') }}"
  >
    <p class="mc-card-title">Notifications</p>
    <label class="mc-check" for="mcReceiveMarqueeEmail">
      <input
        type="checkbox"
        id="mcReceiveMarqueeEmail"
        data-mc-email-toggle
        @if(!empty($receiveMarqueeEmail)) checked @endif
      >
      <span>
        <strong>Receive SportsData / Marquee emails</strong>
        <small>Off removes you from Recipients. Same as Unsubscribe.</small>
      </span>
    </label>
  </div>
</div>
@endsection

@push('scripts')
@include('auth.members.partials.scripts')
@endpush
