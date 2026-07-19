<?php

namespace App\Auth;

use App\Models\User;
use Laravel\Socialite\Two\User as GoogleUser;

class AuthenticateGoogleUser
{
    public function handle(GoogleUser $googleUser): ?User
    {
        $googleId = (string) $googleUser->getId();
        $email = $googleUser->getEmail();
        $isEmailVerified = ($googleUser->getRaw()['email_verified'] ?? false) === true;

        if ($googleId === '' || ! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! $isEmailVerified) {
            return null;
        }

        $providerUser = User::query()->where('google_id', $googleId)->first();
        $emailUser = User::query()->where('email', $email)->first();

        if ($providerUser && $emailUser && $providerUser->isNot($emailUser)) {
            throw new GoogleIdentityConflict;
        }

        $user = $providerUser ?? $emailUser;

        if (! $user) {
            return null;
        }

        if (! $providerUser) {
            $user->update(['google_id' => $googleId]);
        }

        return $user;
    }
}
