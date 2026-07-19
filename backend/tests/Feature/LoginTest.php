<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_password_login_endpoint_is_unavailable_and_cannot_authenticate_a_user(): void
    {
        $user = User::factory()->create([
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);
        $passwordHash = $user->password;

        $response = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/login', [
                'email' => 'demo@example.com',
                'password' => 'password',
            ]);

        $response->assertNotFound();

        $this->assertGuest();
        $this->assertSame($passwordHash, $user->refresh()->password);
    }

    public function test_user_can_log_out_and_the_authenticated_session_is_invalidated(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $sessionId = session()->getId();
        $csrfToken = session()->token();

        $logoutResponse = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/logout');

        $logoutResponse->assertNoContent();

        $this->assertGuest();
        $this->assertNotSame($sessionId, session()->getId());
        $this->assertNotSame($csrfToken, session()->token());

        $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/user')
            ->assertUnauthorized();
    }
}
