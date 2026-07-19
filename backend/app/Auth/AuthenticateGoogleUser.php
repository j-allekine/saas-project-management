<?php

namespace App\Auth;

use App\Models\User;
use Laravel\Socialite\Two\User as GoogleUser;

class AuthenticateGoogleUser
{
    public function handle(GoogleUser $googleUser): ?User
    {
        $identity = $this->pendingIdentity($googleUser);

        return $identity === null ? null : $this->findUser($identity);
    }

    /**
     * @param  array{provider_id: string, name: string, email: string}  $identity
     */
    public function findUser(array $identity): ?User
    {

        $providerUser = User::query()->where('google_id', $identity['provider_id'])->first();
        $emailUser = User::query()->where('email', $identity['email'])->first();

        if ($providerUser && $emailUser && $providerUser->isNot($emailUser)) {
            throw new GoogleIdentityConflict($identity['provider_id'], $providerUser, $emailUser);
        }

        $user = $providerUser ?? $emailUser;

        if (! $user) {
            return null;
        }

        if (! $providerUser) {
            $user->update(['google_id' => $identity['provider_id']]);
        }

        return $user;
    }

    /**
     * @return array{provider_id: string, name: string, email: string}|null
     */
    public function pendingIdentity(GoogleUser $googleUser): ?array
    {
        $providerId = (string) $googleUser->getId();
        $name = trim((string) $googleUser->getName());
        $email = $googleUser->getEmail();
        $isEmailVerified = ($googleUser->getRaw()['email_verified'] ?? false) === true;

        if ($providerId === '' || $name === '' || ! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! $isEmailVerified) {
            return null;
        }

        return [
            'provider_id' => $providerId,
            'name' => $name,
            'email' => $email,
        ];
    }
}
