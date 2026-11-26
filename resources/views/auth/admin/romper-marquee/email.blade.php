@extends('auth.layouts')

@section('content')
<style>
  .rme-letter-wrap{padding:1rem;}
  .rme-letter-grid{display:grid;grid-template-columns:minmax(0,300px) minmax(0,1fr);gap:1.5rem;align-items:flex-start;}
  .rme-letter-card{background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,.06);border:1px solid #e5e7eb;position:sticky;top:12px;}
  .rme-letter-card-header{padding:.85rem 1.1rem;border-bottom:1px solid #e5e7eb;background:linear-gradient(90deg,#0f172a,#1e293b);color:#f9fafb;}
  .rme-letter-card-header h2{margin:0;font-size:1rem;font-weight:600;}
  .rme-letter-card-header span{font-size:.8rem;opacity:.8;}
  .rme-letter-card-body{padding:1rem 1.1rem 1.25rem;}
  .rme-letter-field{margin-bottom:.85rem;}
  .rme-letter-field label{display:block;font-size:.85rem;font-weight:600;color:#111827;margin-bottom:.25rem;}
  .rme-letter-field small{font-size:.75rem;color:#6b7280;font-weight:400;}
  .rme-letter-field input[type="text"],
  .rme-letter-field select{width:100%;min-height:44px;border-radius:8px;border:1px solid #d1d5db;padding:.4rem .55rem;font-size:.84rem;background:#fff;}
  .rme-letter-field select[multiple]{min-height:88px;}
  .rme-letter-hint{font-size:.75rem;color:#6b7280;margin-top:.25rem;}
  .rme-letter-error{font-size:.75rem;color:#8d2d2d;margin-top:.25rem;}
  .rme-letter-ok{font-size:.85rem;font-weight:700;color:#1e9e5b;margin:0 0 .75rem;}
  .rme-letter-send{width:100%;min-height:44px;margin-top:.5rem;border:0;border-radius:8px;background:#1f4e8c;color:#fff;font-size:.9rem;font-weight:700;}
  .rme-letter-links{display:flex;flex-wrap:wrap;gap:8px;margin-top:.75rem;}
  .rme-letter-links a{min-height:44px;display:inline-flex;align-items:center;padding:8px 12px;border-radius:8px;border:1px solid #d1d5db;color:#0b2545;text-decoration:none;font-size:.82rem;font-weight:600;}
  .rme-letter-preview{background:#e5e7eb;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;min-width:0;}
  .rme-letter-preview iframe{display:block;width:100%;min-height:80vh;border:0;background:#F5F5F5;}
  @media (max-width:992px){
    .rme-letter-grid{grid-template-columns:1fr;}
    .rme-letter-card{position:static;}
    .rme-letter-preview iframe{min-height:70vh;}
  }
</style>

@include('auth.partials.admin-page-header', [
  'title' => 'Marquee Email',
  'crumbs' => [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
    ['label' => 'Email Sender', 'url' => route('email-sender.index')],
    ['label' => 'Marquee Email'],
  ],
  'subtitle' => 'Sends a compact HTML letter from the live /romper-marquee data. This is not a copy of the webpage.',
])

<section class="section rme-letter-wrap">
  <div class="rme-letter-grid">
    <div class="rme-letter-card">
      <div class="rme-letter-card-header">
        <h2>Send Marquee letter</h2>
        <span>Laravel mailable · inline CSS</span>
      </div>
      <div class="rme-letter-card-body">
        @if(session('sent'))
          <p class="rme-letter-ok">{{ session('sent') }}</p>
        @endif
        <form method="post" action="{{ route('romper-marquee-email.send') }}">
          @csrf
          <div class="rme-letter-field">
            <label>Recipients <small>(select email(s))</small></label>
            <select name="to_ids[]" multiple required aria-label="Recipients">
              @foreach($contacts as $c)
                <option value="{{ $c->id }}" @if(collect(old('to_ids', []))->contains($c->id)) selected @endif>
                  {{ trim((string) ($c->name ?? '')) !== '' ? $c->name.' - '.$c->email : $c->email }}
                </option>
              @endforeach
            </select>
            @error('to_ids')
              <p class="rme-letter-error">{{ $message }}</p>
            @else
              <p class="rme-letter-hint">Select at least one recipient.</p>
            @enderror
          </div>
          <div class="rme-letter-field">
            <label>Subject <small>(required)</small></label>
            <input type="text" name="subject" value="{{ old('subject', 'SportsData') }}" required>
            @error('subject')
              <p class="rme-letter-error">{{ $message }}</p>
            @enderror
          </div>
          <button type="submit" class="rme-letter-send">Send</button>
        </form>
        <div class="rme-letter-links">
          <a href="{{ route('romper-marquee') }}">Open /romper-marquee</a>
          <a href="{{ route('email-romper-marquee') }}">Webpage snapshot</a>
        </div>
      </div>
    </div>
    <div class="rme-letter-preview">
      <iframe title="Marquee email preview" src="{{ route('romper-marquee-email.preview') }}"></iframe>
    </div>
  </div>
</section>
@endsection
