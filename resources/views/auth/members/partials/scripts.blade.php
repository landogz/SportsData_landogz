@php
  $mcCfg = [
      'csrfToken' => csrf_token(),
      'subscribeUrl' => url('/api/v1/member-center/subscribe'),
      'tokensUrl' => url('/api/v1/member-center/tokens'),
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
@if(filled(config('services.paypal.client_id')))
{{--
    The PayPal client id is public by design - it identifies the merchant in
    the SDK URL. The secret is NEVER rendered here; it only ever leaves the
    server in the token request PayPalClient makes.

    The buttons are drawn by PayPal's own SDK, so the member approves inside
    PayPal's iframe and we never see their PayPal credentials.
--}}
<script src="https://www.paypal.com/sdk/js?client-id={{ urlencode(config('services.paypal.client_id')) }}&currency=USD&intent=capture"></script>
<script>
    window.SD_PAYPAL = {
        enabled: true,
        mode: @json(config('services.paypal.mode', 'sandbox')),
        createUrl: @json(route('api.v1.member-center.tokens.paypal.create')),
        captureUrl: @json(route('api.v1.member-center.tokens.paypal.capture')),
    };
</script>
@endif
<script src="{{ asset('js/modules/member-center/app.js') }}?v=4"></script>
<script src="{{ asset('js/modules/member-email-settings/index.js') }}?v=1"></script>
