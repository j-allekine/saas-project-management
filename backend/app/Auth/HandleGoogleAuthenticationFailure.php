<?php

namespace App\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

final class HandleGoogleAuthenticationFailure
{
    public function __construct(private GoogleAuthenticationSession $authenticationSession) {}

    public function handle(Request $request, Throwable $exception): RedirectResponse
    {
        $context = [
            'reason' => match (true) {
                $exception instanceof GoogleIdentityConflict => 'identity_conflict',
                $exception instanceof GoogleAuthenticationFailure => 'invalid_identity',
                default => 'provider_failure',
            },
        ];

        if ($exception instanceof GoogleIdentityConflict) {
            $context = array_merge($context, $exception->context());
        } elseif (! $exception instanceof GoogleAuthenticationFailure) {
            report($exception);
        }

        Log::warning('Google authentication failed.', $context);
        $this->authenticationSession->clearAuthenticationState($request);

        return redirect()->away(Str::finish((string) config('app.frontend_url'), '/').'?error=google-authentication-failed');
    }
}
