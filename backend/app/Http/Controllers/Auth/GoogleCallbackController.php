<?php

namespace App\Http\Controllers\Auth;

use App\Auth\AuthenticateGoogleUser;
use App\Auth\GoogleIdentityConflict;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleCallbackController extends Controller
{
    public function __construct(private AuthenticateGoogleUser $authenticateGoogleUser) {}

    public function __invoke(Request $request): RedirectResponse
    {
        try {
            $user = $this->authenticateGoogleUser->handle(Socialite::driver('google')->user());

            if (! $user) {
                return $this->failureRedirect();
            }

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->away(Str::finish((string) config('app.frontend_url'), '/').'dashboard');
        } catch (Throwable $exception) {
            Log::warning('Google authentication failed.', [
                'reason' => $exception instanceof GoogleIdentityConflict
                    ? 'identity_conflict'
                    : 'provider_failure',
            ]);

            return $this->failureRedirect();
        }
    }

    private function failureRedirect(): RedirectResponse
    {
        return redirect()->away(Str::finish((string) config('app.frontend_url'), '/').'?error=google-authentication-failed');
    }
}
