{{-- Google-style: 3 sections (see emails/google-style/). Preview defaults from config/email_google_style.php --}}
@php
  $sections = config('email_google_style.sections');
@endphp
@include('emails.google-style.sections')
