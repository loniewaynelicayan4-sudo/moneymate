<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    private const AUTHORIZE_URL = 'https://accounts.google.com/o/oauth2/v2/auth';

    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const USERINFO_URL = 'https://www.googleapis.com/oauth2/v3/userinfo';

    public function redirect(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');

        if (! is_string($clientId) || $clientId === '') {
            return back()->with('status', 'Google sign-in is not configured yet.');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => route('google.callback'),
            'response_type' => 'code',
            'scope' => implode(' ', (array) config('services.google.scopes', [])),
            'state' => $state,
            'access_type' => 'offline',
            'prompt' => 'select_account',
        ]);

        return redirect()->away(self::AUTHORIZE_URL.'?'.$query);
    }

    public function callback(Request $request): RedirectResponse
    {
        $state = $request->string('state')->toString();
        $expectedState = $request->session()->pull('google_oauth_state');

        if (! is_string($expectedState) || ! hash_equals($expectedState, $state)) {
            return redirect()->route('settings.edit')->with('status', 'Google authorization could not be verified. Please try again.');
        }

        $code = $request->string('code')->toString();

        if ($code === '') {
            return redirect()->route('settings.edit')->with('status', 'Google did not return an authorization code.');
        }

        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (! is_string($clientId) || $clientId === '' || ! is_string($clientSecret) || $clientSecret === '') {
            return redirect()->route('settings.edit')->with('status', 'Google sign-in is not configured yet.');
        }

        try {
            $tokenResponse = Http::asForm()
                ->connectTimeout(5)
                ->timeout(10)
                ->post(self::TOKEN_URL, [
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'code' => $code,
                    'grant_type' => 'authorization_code',
                    'redirect_uri' => route('google.callback'),
                ])
                ->throw();

            $profile = Http::withToken((string) $tokenResponse->json('access_token'))
                ->connectTimeout(5)
                ->timeout(10)
                ->get(self::USERINFO_URL)
                ->throw()
                ->json();
        } catch (ConnectionException|RequestException) {
            return redirect()->route('settings.edit')->with('status', 'Google could not verify your account. Please try again.');
        }

        $googleId = (string) ($profile['sub'] ?? '');
        $email = (string) ($profile['email'] ?? '');

        if ($googleId === '' || $email === '') {
            return redirect()->route('settings.edit')->with('status', 'Google did not return a usable profile.');
        }

        $user = $request->user();

        $user->googleAccount()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'google_id' => $googleId,
                'email' => $email,
                'access_token' => (string) $tokenResponse->json('access_token'),
                'refresh_token' => $tokenResponse->json('refresh_token'),
                'token_expires_at' => now()->addSeconds((int) $tokenResponse->json('expires_in', 3600)),
                'scopes' => explode(' ', (string) $tokenResponse->json('scope', '')),
            ],
        );

        return redirect()->route('settings.edit')->with('status', 'Google account linked.');
    }

    public function disconnect(Request $request): RedirectResponse
    {
        $request->user()->googleAccount()->delete();

        return back()->with('status', 'Google account disconnected.');
    }
}
