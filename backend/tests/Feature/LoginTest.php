<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        $response = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/login', [
                'email' => 'demo@example.com',
                'password' => 'password',
            ]);

        $response
            ->assertOk()
            ->assertJson([
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);

        $this->assertAuthenticatedAs($user);

        $userResponse = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/user');

        $userResponse
            ->assertOk()
            ->assertJson([
                'name' => $user->name,
                'email' => $user->email,
            ]);
    }

    public function test_user_cannot_log_in_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        $response = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/login', [
                'email' => 'demo@example.com',
                'password' => 'wrong-password',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'email' => 'These credentials do not match our records.',
            ]);

        $this->assertGuest();
    }

    public function test_login_requires_an_email_and_password(): void
    {
        $response = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/login', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_user_can_log_out(): void
    {
        User::factory()->create([
            'email' => 'demo@example.com',
            'password' => 'password',
        ]);

        $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/login', [
                'email' => 'demo@example.com',
                'password' => 'password',
            ])
            ->assertOk();

        $logoutResponse = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/logout');

        $logoutResponse->assertNoContent();

        $this->assertGuest();

        $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/user')
            ->assertUnauthorized();
    }
}
