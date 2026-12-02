<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | 'sandbox' or 'production'. Defaults to sandbox and stays there until
    | someone sets ANET_ENV=production in the server environment on purpose.
    |
    | Sandbox credentials are free and self-serve from developer.authorize.net.
    | They are fake and safe to keep in a local .env.
    |
    | Production credentials belong in the server environment only — never in
    | this file, never in .env in a repo, never in a ticket, a chat message or
    | a screenshot. A Transaction Key can charge and refund on its own, so it
    | is treated like a password, not like a setting.
    |
    */

    'env' => env('ANET_ENV', 'sandbox'),

    /*
    |--------------------------------------------------------------------------
    | Credentials
    |--------------------------------------------------------------------------
    |
    | ANET_LOGIN_ID        API Login ID (not the portal username)
    | ANET_TRANSACTION_KEY Transaction Key — secret, rotatable in the portal
    | ANET_SIGNATURE_KEY   Signature Key — verifies inbound webhooks
    | ANET_PUBLIC_CLIENT_KEY  Public Client Key — the ONLY one the browser sees
    |
    | The public client key is deliberately public: Accept.js uses it to
    | tokenise a card in the customer's browser. The other three must never
    | reach the front end.
    |
    */

    'login_id' => env('ANET_LOGIN_ID', ''),
    'transaction_key' => env('ANET_TRANSACTION_KEY', ''),
    'signature_key' => env('ANET_SIGNATURE_KEY', ''),
    'public_client_key' => env('ANET_PUBLIC_CLIENT_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Endpoints
    |--------------------------------------------------------------------------
    |
    | Chosen from 'env' above so a production key can never be posted to the
    | sandbox host, or the reverse.
    |
    */

    'endpoints' => [
        'sandbox' => [
            'api' => 'https://apitest.authorize.net/xml/v1/request.api',
            'accept_js' => 'https://jstest.authorize.net/v1/Accept.js',
        ],
        'production' => [
            'api' => 'https://api.authorize.net/xml/v1/request.api',
            'accept_js' => 'https://js.authorize.net/v1/Accept.js',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Behaviour
    |--------------------------------------------------------------------------
    |
    | enabled  Master switch. Off means the checkout buttons stay inert; the
    |          page still renders. Turning this on without credentials is a
    |          configuration error and the service will say so loudly rather
    |          than failing quietly.
    |
    | currency Authorize.Net settles in the merchant account's own currency.
    |          USD is the only value we support today.
    |
    | timeout  Seconds. A card charge should fail fast rather than leave the
    |          customer staring at a spinner.
    |
    */

    'enabled' => filter_var(env('ANET_ENABLED', false), FILTER_VALIDATE_BOOLEAN),
    'currency' => 'USD',
    'timeout' => (int) env('ANET_TIMEOUT', 15),

    /*
    |--------------------------------------------------------------------------
    | Order reference prefix
    |--------------------------------------------------------------------------
    |
    | Shows on the customer's card statement line and in the portal, so keep it
    | recognisable. Authorize.Net truncates invoice numbers at 20 characters.
    |
    */

    'order_prefix' => env('ANET_ORDER_PREFIX', 'SD'),

];
