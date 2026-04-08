<?php

namespace App\Services;

use GuzzleHttp\Cookie\CookieJar;
use GuzzleHttp\Cookie\SetCookie;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

final class LifeSystemsApiClient
{
    /**
     * HTTP client for Life Systems API calls.
     *
     * Session cookies from login are replayed as a raw {@code Cookie} header so they are sent to
     * every path (e.g. {@code /quotations/...}), not only under {@code /auth/...}. Guzzle’s jar
     * would otherwise scope cookies to the auth URL path and omit them on quotation calls → HTTP 403.
     *
     * Spring Security: when a CSRF/XSRF cookie is present, {@code X-XSRF-TOKEN} (configurable) and
     * {@code X-Requested-With: XMLHttpRequest} are added by default.
     */
    public static function http(bool $withSessionBearer = true): PendingRequest
    {
        $pending = Http::timeout(120);

        $cookieMap = Session::get('lifesystems.auth_cookies', []);
        $hasCookies = is_array($cookieMap) && $cookieMap !== [];

        $extraHeaders = self::sessionAuthReplayHeaders($cookieMap);
        if ($extraHeaders !== []) {
            $pending = $pending->withHeaders($extraHeaders);
        }

        $bearerWithCookies = filter_var(
            config('lifesystems.http_bearer_with_cookies', false),
            FILTER_VALIDATE_BOOLEAN
        );

        $mayUseBearer = ! $hasCookies || $bearerWithCookies;

        if ($withSessionBearer && $mayUseBearer && ($sessionToken = Session::get('lifesystems.auth_token'))) {
            $pending = $pending->withToken(self::normalizeBearerValue($sessionToken));
        } elseif ($mayUseBearer && ($token = config('lifesystems.api_token'))) {
            $pending = $pending->withToken(self::normalizeBearerValue($token));
        } elseif ($mayUseBearer && ($user = config('lifesystems.api_basic_user')) !== null && $user !== '') {
            $pending = $pending->withBasicAuth($user, (string) config('lifesystems.api_basic_password', ''));
        }

        if ($key = config('lifesystems.api_key')) {
            $pending = $pending->withHeaders([
                config('lifesystems.api_key_header', 'X-API-Key') => $key,
            ]);
        }

        return $pending;
    }

    /**
     * @param  array<string, mixed>  $cookieMap
     * @return array<string, string>
     */
    private static function sessionAuthReplayHeaders(array $cookieMap): array
    {
        if ($cookieMap === []) {
            return [];
        }

        $headers = [];
        $parts = [];

        foreach ($cookieMap as $name => $value) {
            if (! is_string($name) || $name === '' || ! is_scalar($value)) {
                continue;
            }
            $parts[] = $name.'='.(string) $value;
        }

        if ($parts === []) {
            return [];
        }

        $headers['Cookie'] = implode('; ', $parts);

        $csrfHeaderName = (string) config('lifesystems.csrf_header', 'X-XSRF-TOKEN');

        foreach ($cookieMap as $name => $value) {
            if (! is_string($name) || ! is_string($value) || $value === '') {
                continue;
            }

            $isCsrfName = (bool) preg_match(
                '/^(XSRF-TOKEN|XSRF_TOKEN|CSRF-TOKEN|Csrf-Token|_csrf|__RequestVerificationToken)$/i',
                $name
            ) || (bool) preg_match('/csrf|xsrf/i', $name);

            if ($isCsrfName) {
                $decoded = urldecode($value);
                $headers[$csrfHeaderName] = $decoded !== '' ? $decoded : $value;

                break;
            }
        }

        if (filter_var(config('lifesystems.http_x_requested_with_xmlhttp', true), FILTER_VALIDATE_BOOLEAN)) {
            $headers['X-Requested-With'] = 'XMLHttpRequest';
        }

        return $headers;
    }

    private static function normalizeBearerValue(string $token): string
    {
        $t = trim($token);
        if (Str::startsWith($t, 'Bearer ')) {
            return trim(Str::after($t, 'Bearer '));
        }

        return $t;
    }

    public static function cookieDomain(): string
    {
        $configured = config('lifesystems.cookie_domain');
        if (is_string($configured) && $configured !== '') {
            return $configured;
        }

        foreach ([config('lifesystems.auth.url'), config('lifesystems.api_base_url')] as $url) {
            if (! is_string($url) || $url === '') {
                continue;
            }
            $host = parse_url($url, PHP_URL_HOST);
            if (is_string($host) && $host !== '') {
                return $host;
            }
        }

        return 'localhost';
    }

    /**
     * Copy Set-Cookie pairs from the auth response into the Laravel session for subsequent API calls.
     */
    public static function persistCookiesFromAuthResponse(Response $response): void
    {
        $jar = $response->cookies ?? null;
        if (! $jar instanceof CookieJar) {
            Session::forget('lifesystems.auth_cookies');

            return;
        }

        $map = [];
        foreach ($jar as $cookie) {
            if ($cookie instanceof SetCookie) {
                $map[$cookie->getName()] = $cookie->getValue();
            }
        }

        if ($map !== []) {
            Session::put('lifesystems.auth_cookies', $map);
        } else {
            Session::forget('lifesystems.auth_cookies');
        }
    }

    public static function httpForAuthenticate(): PendingRequest
    {
        return Http::timeout(60);
    }

    public static function authEndpoint(): string
    {
        $url = config('lifesystems.auth.url');

        if (is_string($url) && $url !== '') {
            return rtrim($url, '/');
        }

        return rtrim(config('lifesystems.api_base_url'), '/').'/auth/AuthenticateSystemUser';
    }

    /**
     * @throws ConnectionException
     */
    public static function authenticate(string $username, string $password): Response
    {
        $payload = [
            config('lifesystems.auth.username_field') => $username,
            config('lifesystems.auth.password_field') => $password,
            config('lifesystems.auth.system_field') => config('lifesystems.auth.system'),
        ];

        $encoding = strtolower((string) config('lifesystems.auth.body_encoding', 'json'));
        $request = self::httpForAuthenticate();

        if ($encoding === 'form') {
            return $request->asForm()->post(self::authEndpoint(), $payload);
        }

        return $request
            ->acceptJson()
            ->asJson()
            ->post(self::authEndpoint(), $payload);
    }

    public static function rejectsAuth(Response $response): bool
    {
        if (! $response->successful()) {
            return true;
        }

        $data = $response->json();
        if (! is_array($data)) {
            return false;
        }

        foreach (['success', 'isSuccess', 'authenticated', 'isAuthenticated', 'IsSuccess', 'Successful'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === false) {
                return true;
            }
        }

        return false;
    }

    public static function authFailureUserMessage(Response $response): string
    {
        $data = $response->json();
        if (is_array($data)) {
            foreach (['message', 'Message', 'error', 'Error', 'errorMessage', 'detail'] as $key) {
                $value = $data[$key] ?? null;
                if (is_string($value) && $value !== '') {
                    return $value;
                }
            }
        }

        if (config('app.debug')) {
            $body = Str::limit(strip_tags($response->body()), 400);

            return __('Login failed').': HTTP '.$response->status().($body !== '' ? ' — '.$body : '');
        }

        return __('These credentials do not match our records.');
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    public static function extractBearerFromAuthResponse(?array $data): ?string
    {
        if ($data === null) {
            return null;
        }

        foreach ([
            'accessToken', 'access_token', 'token', 'Token', 'jwt', 'JWT',
            'bearerToken', 'BearerToken', 'authToken', 'AuthToken',
            'jwtToken', 'JwtToken', 'idToken', 'IdToken',
        ] as $key) {
            $value = $data[$key] ?? null;
            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        foreach (['data', 'Data', 'result', 'Result', 'payload', 'Payload'] as $nest) {
            $child = $data[$nest] ?? null;
            if (is_array($child)) {
                $found = self::extractBearerFromAuthResponse($child);
                if ($found !== null) {
                    return $found;
                }
            }
        }

        return null;
    }
}
