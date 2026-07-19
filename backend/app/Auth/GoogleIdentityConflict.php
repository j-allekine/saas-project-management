<?php

namespace App\Auth;

use App\Models\User;
use RuntimeException;

class GoogleIdentityConflict extends RuntimeException
{
    public function __construct(
        public readonly string $providerId,
        public readonly User $providerOwner,
        public readonly User $emailOwner,
    ) {
        parent::__construct('Google identity ownership is conflicting.');
    }

    /**
     * @return array{provider_id: string, provider_user_id: int, email_user_id: int}
     */
    public function context(): array
    {
        return [
            'provider_id' => $this->providerId,
            'provider_user_id' => $this->providerOwner->getKey(),
            'email_user_id' => $this->emailOwner->getKey(),
        ];
    }
}
