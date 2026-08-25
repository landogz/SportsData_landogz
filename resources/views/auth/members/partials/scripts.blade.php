@php
  $mcCfg = [
      'csrfToken' => csrf_token(),
      'subscribeUrl' => url('/api/v1/member-center/subscribe'),
      'tokensUrl' => url('/api/v1/member-center/tokens'),
      'promoUrl' => url('/api/v1/member-center/promo'),
      'profileUrl' => route('profile.update'),
  ];
@endphp
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>window.MemberCenterConfig = @json($mcCfg);</script>
<script src="{{ asset('js/modules/member-center/app.js') }}?v=1"></script>
