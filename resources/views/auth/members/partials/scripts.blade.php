@php
  $mcCfg = [
      'csrfToken' => csrf_token(),
      'subscribeUrl' => url('/api/v1/member-center/subscribe/tokens'),
      'subscribeOrdersUrl' => url('/api/v1/member-center/subscribe/orders'),
      'orderCaptureUrl' => url('/api/v1/member-center/orders'),
      'tokenOrdersUrl' => url('/api/v1/member-center/tokens/orders'),
      'paypalClientId' => (string) config('services.paypal.client_id'),
      'promoUrl' => url('/api/v1/member-center/promo'),
      'profileUrl' => route('profile.update'),
      'emailSettingsUrl' => url('/api/v1/member-center/email-settings'),
      'earlyPlanCode' => config('member_access.early_plan_code', 'early'),
  ];
@endphp
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>window.MemberCenterConfig = @json($mcCfg);</script>
<script src="{{ asset('js/modules/member-center/app.js') }}?v=3"></script>
<script src="{{ asset('js/modules/member-email-settings/index.js') }}?v=1"></script>
