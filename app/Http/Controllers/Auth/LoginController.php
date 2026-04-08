<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LifeSystemsApiClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $username = trim($credentials['username']);
        $password = $credentials['password'];

        try {
            $response = LifeSystemsApiClient::authenticate($username, $password);
        } catch (ConnectionException $e) {
            throw ValidationException::withMessages([
                'username' => config('app.debug')
                    ? __('Cannot reach Life Systems API').': '.$e->getMessage()
                    : __('Cannot reach the login service. Try again later.'),
            ]);
        }

        if (LifeSystemsApiClient::rejectsAuth($response)) {
            throw ValidationException::withMessages([
                'username' => LifeSystemsApiClient::authFailureUserMessage($response),
            ]);
        }

        $token = LifeSystemsApiClient::extractBearerFromAuthResponse($response->json());
        if ($token === null) {
            $raw = trim($response->body());
            if ($raw !== '' && ! str_starts_with($raw, '{') && ! str_starts_with($raw, '[')) {
                $token = $raw;
            }
        }

        $request->session()->regenerate();

        LifeSystemsApiClient::persistCookiesFromAuthResponse($response);

        if ($token !== null) {
            $request->session()->put('lifesystems.auth_token', $token);
        } else {
            $request->session()->forget('lifesystems.auth_token');
        }

        $emailLocal = Str::slug($username, '_');
        if ($emailLocal === '') {
            $emailLocal = 'user_'.Str::lower(Str::random(8));
        }

        $user = User::firstOrCreate(
            ['username' => $username],
            [
                'name' => $username,
                'email' => $emailLocal.'@lifesystems.local',
                'password' => Hash::make(Str::random(64)),
            ]
        );

        Auth::login($user, $request->boolean('remember'));

        return redirect()->intended(route('demo.push-quote'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->forget('lifesystems.auth_token');
        $request->session()->forget('lifesystems.auth_cookies');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
