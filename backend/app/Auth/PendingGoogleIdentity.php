<?php

namespace App\Auth;

final class PendingGoogleIdentity
{
    public const SESSION_CACHE_KEY = 'google_pending_identity';

    public const EXPIRATION_SECONDS = 600;

    public const FAILURE_MESSAGE = 'Google sign-in failed. Please try again.';
}
