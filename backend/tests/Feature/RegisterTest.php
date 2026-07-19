<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_password_registration_endpoint_is_unavailable_and_cannot_create_a_user(): void
    {
        $response = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/register', [
                'name' => 'Ada Lovelace',
                'email' => 'ada@example.com',
                'password' => 'a-secure-password',
                'password_confirmation' => 'a-secure-password',
            ]);

        $response->assertNotFound();

        $this->assertGuest();
        $this->assertSame(0, User::query()->count());
    }
}
