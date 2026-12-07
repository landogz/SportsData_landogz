<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Unsubscribe · InsideScore renewals</title>
  <style>
    body{margin:0;font-family:system-ui,-apple-system,sans-serif;background:#f6f7f9;color:#0b2545;}
    .wrap{max-width:480px;margin:48px auto;padding:0 16px;}
    .card{background:#fff;border-radius:12px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,.08);}
    h1{font-size:1.35rem;margin:0 0 12px;}
    p{line-height:1.5;color:#445;}
    .btn{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 18px;border:0;border-radius:8px;background:#e85d04;color:#fff;font-weight:700;cursor:pointer;text-decoration:none;}
    .muted{font-size:.9rem;color:#667;}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>InsideScore renewal emails</h1>
      @if(!empty($ok))
        <p>{{ !empty($already) ? 'You were already unsubscribed.' : 'You are unsubscribed from InsideScore renewal reminders.' }}</p>
        <p class="muted">{{ $email }}</p>
      @elseif(!empty($error))
        <p>{{ $error }}</p>
      @else
        <p>Stop InsideScore renewal reminder emails for <strong>{{ $email_param }}</strong>?</p>
        <form method="post" action="{{ route('insidescore.renewal-unsubscribe.store') }}">
          @csrf
          <input type="hidden" name="email" value="{{ $email_param }}">
          <input type="hidden" name="expires" value="{{ $expires }}">
          <input type="hidden" name="token" value="{{ $token }}">
          <button type="submit" class="btn">Unsubscribe</button>
        </form>
      @endif
      <p class="muted" style="margin-top:20px;"><a href="{{ route('insidescore.pricing') }}">Back to pricing</a></p>
    </div>
  </div>
</body>
</html>
