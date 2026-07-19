<?php

namespace App\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class GoogleAuthenticationSession
{
    public function clearAuthenticationState(Request $request): void
    {
        Auth::guard('web')->logout();
        $this->clearTransientState($request);
        $request->session()->regenerate();
    }

    public function clearTransientState(Request $request): void
    {
        $this->clearPendingIdentity($request);
        $this->clearOAuthState($request);
    }

    public function clearPendingIdentity(Request $request): void
    {
        $request->session()->cache()->forget(PendingGoogleIdentity::SESSION_CACHE_KEY);
    }

    public function clearOAuthState(Request $request): void
    {
        $request->session()->forget(['state', 'code_verifier']);
    }
}
