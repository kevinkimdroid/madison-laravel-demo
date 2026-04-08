<?php

return [
    'api_base_url' => rtrim(env('LIFE_SYSTEMS_API_BASE', 'http://localhost:8080/lifesystems/v3'), '/'),

    /**
     * POST JSON body — full URL (note: may omit /v3; set explicitly if your Tomcat context differs).
     */
    'update_final_quote_url' => rtrim(
        env('LIFE_SYSTEMS_UPDATE_FINAL_QUOTE_URL', 'http://localhost:8080/lifesystems/quotations/updateFinalQuote'),
        '/'
    ),

    /**
     * Login: POST JSON to AuthenticateSystemUser (override full URL if needed).
     */
    'auth' => [
        'url' => env('LIFE_SYSTEMS_AUTH_URL'),
        'username_field' => env('LIFE_SYSTEMS_AUTH_USERNAME_FIELD', 'userName'),
        'password_field' => env('LIFE_SYSTEMS_AUTH_PASSWORD_FIELD', 'password'),
        'system_field' => env('LIFE_SYSTEMS_AUTH_SYSTEM_FIELD', 'system'),
        'system' => env('LIFE_SYSTEMS_AUTH_SYSTEM', 'Agent'),
        /** json (default) or form — use form if the API returns 415 / Unsupported Media Type */
        'body_encoding' => env('LIFE_SYSTEMS_AUTH_BODY', 'json'),
    ],

    /** Bearer for downstream API calls only; never sent to AuthenticateSystemUser. */
    'api_token' => env('LIFE_SYSTEMS_API_TOKEN'),

    /** Optional HTTP Basic when no bearer token (elseif in client). */
    'api_basic_user' => env('LIFE_SYSTEMS_API_BASIC_USER'),
    'api_basic_password' => env('LIFE_SYSTEMS_API_BASIC_PASSWORD', ''),

    /** Optional API key header (name configurable; some stacks use this with or without Bearer). */
    'api_key' => env('LIFE_SYSTEMS_API_KEY'),
    'api_key_header' => env('LIFE_SYSTEMS_API_KEY_HEADER', 'X-API-Key'),

    /**
     * When true, send Authorization: Bearer together with Set-Cookie session cookies.
     * Default false — many Spring apps use session cookies only; Bearer + wrong token → 403.
     */
    'http_bearer_with_cookies' => filter_var(env('LIFE_SYSTEMS_HTTP_BEARER_WITH_COOKIES', false), FILTER_VALIDATE_BOOLEAN),

    /** Host for Guzzle CookieJar (default: parsed from LIFE_SYSTEMS_AUTH_URL / API base). */
    'cookie_domain' => env('LIFE_SYSTEMS_COOKIE_DOMAIN'),

    /** Header that carries the CSRF token (Spring default: X-XSRF-TOKEN). */
    'csrf_header' => env('LIFE_SYSTEMS_CSRF_HEADER', 'X-XSRF-TOKEN'),

    /** Send X-Requested-With: XMLHttpRequest with session cookies (helps Spring CSRF / “AJAX” rules). */
    'http_x_requested_with_xmlhttp' => filter_var(env('LIFE_SYSTEMS_HTTP_X_REQUESTED_WITH_XMLHTTP', true), FILTER_VALIDATE_BOOLEAN),
];
