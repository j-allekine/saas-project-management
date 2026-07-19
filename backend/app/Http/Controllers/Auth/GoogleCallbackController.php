<?php

namespace App\Http\Controllers\Auth;

use App\Auth\AuthenticateGoogleUser;
use App\Auth\GoogleIdentityConflict;
use App\Auth\PendingGoogleIdentity;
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
            $googleUser = Socialite::driver('google')->user();
            $pendingIdentity = $this->authenticateGoogleUser->pendingIdentity($googleUser);

            if ($pendingIdentity === null) {
                return $this->failureRedirect();
            }

            $user = $this->authenticateGoogleUser->findUser($pendingIdentity);

            if (! $user) {
                Auth::guard('web')->logout();
                $request->session()->regenerate();

                $request->session()->cache()->put(
                    PendingGoogleIdentity::SESSION_CACHE_KEY,
                    $pendingIdentity,
                    PendingGoogleIdentity::EXPIRATION_SECONDS,
                );

                return redirect()->away(Str::finish((string) config('app.frontend_url'), '/').'auth/confirm');
            }

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->away(Str::finish((string) config('app.frontend_url'), '/').'dashboard');
        } catch (Throwable $exception) {
            if (! $exception instanceof GoogleIdentityConflict) {
                report($exception);
            }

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
