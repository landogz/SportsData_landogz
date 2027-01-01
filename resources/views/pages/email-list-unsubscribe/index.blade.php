<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Unsubscribe — SportsData Odds</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            sd: { ink: '#0b1c2e', navy: '#1f4e8c', ember: '#e85a20' }
          }
        }
      }
    };
  </script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
  <main class="mx-auto flex min-h-screen w-full max-w-lg items-center justify-center px-4 py-8 sm:px-6">
    <section class="w-full overflow-hidden rounded-2xl bg-white shadow-xl">
      <div class="bg-gradient-to-r from-amber-400 via-orange-500 to-rose-700 px-6 py-8 text-center text-white">
        <img src="{{ asset('img/newsletter-img.png') }}" alt="SportsData Odds" class="mx-auto mb-4 h-16 w-16 rounded-full object-cover">
        <h1 class="text-2xl font-extrabold leading-tight sm:text-3xl">Unsubscribe</h1>
        <p class="mt-2 text-sm font-medium text-white/90 sm:text-base">SportsData Odds email list</p>
      </div>
      <div class="px-5 py-8 sm:px-8">
        @if(!empty($invalid))
          <p class="text-center text-base font-semibold text-rose-700">{{ $message ?: 'This unsubscribe link is not valid.' }}</p>
          <a href="{{ url('/') }}" class="mt-6 flex min-h-[44px] items-center justify-center rounded-xl bg-sd-navy px-4 text-sm font-bold text-white">Go to SportsData</a>
        @elseif(!empty($done))
          <p id="unsub-done" class="text-center text-base font-semibold text-emerald-700">{{ $message ?: 'You have been removed from the Recipients list.' }}</p>
          <p class="mt-3 text-center text-sm text-slate-500">You will no longer receive these emails.</p>
          <a href="{{ url('/') }}" class="mt-6 flex min-h-[44px] items-center justify-center rounded-xl bg-sd-navy px-4 text-sm font-bold text-white">Go to SportsData</a>
        @else
          <p class="text-center text-base font-semibold text-slate-800">Stop emails to</p>
          <p class="mt-2 break-all text-center text-lg font-extrabold text-sd-ink">{{ $email }}</p>
          <p class="mt-3 text-center text-sm leading-6 text-slate-500">This removes you from the Recipients list. You can be added again later if you ask.</p>
          <button
            type="button"
            id="unsub-confirm"
            class="mt-6 flex min-h-[44px] w-full items-center justify-center rounded-xl bg-sd-ember px-4 text-sm font-bold text-white"
            data-email="{{ $email }}"
            data-expires="{{ $expires }}"
            data-token="{{ $token }}"
          >Unsubscribe</button>
          <noscript>
            <form method="post" action="{{ route('email-list.unsubscribe.one-click') }}" class="mt-3">
              <input type="hidden" name="email" value="{{ $email }}">
              <input type="hidden" name="expires" value="{{ $expires }}">
              <input type="hidden" name="token" value="{{ $token }}">
              <button type="submit" class="flex min-h-[44px] w-full items-center justify-center rounded-xl border border-slate-300 px-4 text-sm font-semibold text-slate-600">Unsubscribe</button>
            </form>
          </noscript>
          <a href="{{ url('/') }}" class="mt-4 flex min-h-[44px] items-center justify-center text-sm font-semibold text-sd-navy">Keep my emails</a>
        @endif
      </div>
    </section>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('js/modules/email-list-unsubscribe/index.js') }}"></script>
  @include('partials.google-analytics')
</body>
</html>
