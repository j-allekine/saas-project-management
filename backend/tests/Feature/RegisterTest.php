<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_visitor_can_register_and_become_authenticated(): void
    {
        $response = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/register', [
                'name' => 'Ada Lovelace',
                'email' => 'ada@example.com',
                'password' => 'a-secure-password',
                'password_confirmation' => 'a-secure-password',
            ]);

        $response
            ->assertCreated()
            ->assertJson([
                'user' => [
                    'name' => 'Ada Lovelace',
                    'email' => 'ada@example.com',
                ],
            ]);

        $user = User::where('email', 'ada@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('a-secure-password', $user->password);
    }

    public function test_registration_requires_valid_fields(): void
    {
        $response = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/register', [
                'name' => '',
                'email' => 'not-an-email',
                'password' => 'short',
                'password_confirmation' => 'different',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'ada@example.com',
        ]);

        $response = $this
            ->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/register', [
                'name' => 'Ada Lovelace',
                'email' => 'ada@example.com',
                'password' => 'a-secure-password',
                'password_confirmation' => 'a-secure-password',
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertGuest();
        $this->assertSame(1, User::where('email', 'ada@example.com')->count());
    }
}
