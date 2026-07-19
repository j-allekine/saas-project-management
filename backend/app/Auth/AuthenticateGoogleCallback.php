<?php

namespace App\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

final class AuthenticateGoogleCallback
{
    public function __construct(
        private AuthenticateGoogleUser $authenticateGoogleUser,
        private GoogleAuthenticationSession $authenticationSession,
    ) {}

    public function handle(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            throw new GoogleAuthenticationFailure;
        }

        $googleUser = Socialite::driver('google')->user();
        $pendingIdentity = $this->authenticateGoogleUser->pendingIdentity($googleUser);

        if ($pendingIdentity === null) {
            throw new GoogleAuthenticationFailure;
        }

        $user = $this->authenticateGoogleUser->findUser($pendingIdentity);

        if (! $user) {
            $this->authenticationSession->clearAuthenticationState($request);

            $request->session()->cache()->put(
                PendingGoogleIdentity::SESSION_CACHE_KEY,
                $pendingIdentity,
                PendingGoogleIdentity::EXPIRATION_SECONDS,
            );

            return redirect()->away(Str::finish((string) config('app.frontend_url'), '/').'auth/confirm');
        }

        $this->authenticationSession->clearTransientState($request);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->away(Str::finish((string) config('app.frontend_url'), '/').'dashboard');
    }
}
