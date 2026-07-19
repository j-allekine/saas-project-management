<?php

namespace App\Http\Controllers\Auth;

use App\Auth\AuthenticateGoogleCallback;
use App\Auth\HandleGoogleAuthenticationFailure;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class GoogleCallbackController extends Controller
{
    public function __construct(
        private AuthenticateGoogleCallback $authenticateGoogleCallback,
        private HandleGoogleAuthenticationFailure $handleGoogleAuthenticationFailure,
    ) {}

    public function __invoke(Request $request): RedirectResponse
    {
        try {
            return $this->authenticateGoogleCallback->handle($request);
        } catch (Throwable $exception) {
            return $this->handleGoogleAuthenticationFailure->handle($request, $exception);
        }
    }
}
