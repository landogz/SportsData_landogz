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
@if(config('authorizenet.enabled') && config('authorizenet.public_client_key'))
{{--
    Accept.js tokenises the card in the browser: the number goes straight to
    Authorize.Net and never reaches our server, only a single-use token comes
    back. The Public Client Key is meant to be public and the API Login ID is
    an identifier, not a secret. The Transaction Key and Signature Key are
    NEVER rendered here.
--}}
<script src="{{ config('authorizenet.endpoints.'.config('authorizenet.env').'.accept_js') }}" charset="utf-8"></script>
<script>
    window.SD_PAY = {
        clientKey: @json(config('authorizenet.public_client_key')),
        apiLoginID: @json(config('authorizenet.login_id')),
        env: @json(config('authorizenet.env')),
    };
</script>
@endif
{{--
    PayPal is NOT loaded with a tag here. MemberCenterConfig.paypalClientId
    above carries the id, and app.js fetches the SDK only once a page actually
    has a button to draw - so a member who never opens a buy screen never
    loads it. The client id is public by design; the secret is never rendered
    and only leaves the server in the token request PayPalClient makes.
--}}
<script src="{{ asset('js/modules/member-center/app.js') }}?v=5"></script>
<script src="{{ asset('js/modules/member-email-settings/index.js') }}?v=1"></script>
