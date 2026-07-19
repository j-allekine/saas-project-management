<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_visitor_can_start_google_authentication(): void
    {
        Socialite::fake('google');

        $response = $this->get('/auth/google');

        $response->assertRedirect('https://socialite.fake/google/authorize');
    }

    public function test_linked_google_identity_authenticates_user_and_preserves_workspaces(): void
    {
        $user = User::factory()->create([
            'name' => 'Product Name',
            'email' => 'product@example.com',
            'google_id' => 'google-user-1',
        ]);
        $workspace = Workspace::factory()->create(['name' => 'Product Workspace']);
        $workspace->members()->create([
            'user_id' => $user->id,
            'role' => 'owner',
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-1',
            'name' => 'Google Name',
            'email' => 'google-profile@example.com',
            'email_verified' => true,
        ]));

        $this->withSession(['oauth_attempt' => true]);
        $sessionId = session()->getId();

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionId, session()->getId());
        $this->assertSame('Product Name', $user->refresh()->name);
        $this->assertSame('product@example.com', $user->email);
        $this->assertTrue($user->workspaces()->whereKey($workspace->id)->exists());

        $this->getJson('/api/user')
            ->assertOk()
            ->assertExactJson([
                'name' => 'Product Name',
                'email' => 'product@example.com',
            ]);

        $this->getJson('/api/workspaces')
            ->assertOk()
            ->assertJson([
                [
                    'id' => $workspace->id,
                    'name' => 'Product Workspace',
                    'role' => 'owner',
                ],
            ]);
    }

    public function test_verified_google_email_links_to_existing_user_without_changing_product_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Existing Name',
            'email' => 'existing@example.com',
            'google_id' => null,
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-2',
            'name' => 'Google Name',
            'email' => 'existing@example.com',
            'email_verified' => true,
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/dashboard');
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertSame('google-user-2', $user->google_id);
        $this->assertSame('Existing Name', $user->name);
        $this->assertSame('existing@example.com', $user->email);
    }

    public function test_unverified_google_email_cannot_authenticate_or_link_a_user(): void
    {
        $user = User::factory()->create([
            'email' => 'existing@example.com',
            'google_id' => null,
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-3',
            'email' => 'existing@example.com',
            'email_verified' => false,
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/?error=google-authentication-failed');
        $this->assertGuest();
        $this->assertNull($user->refresh()->google_id);
    }

    public function test_unknown_google_identity_is_not_authenticated_or_created(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-4',
            'email' => 'unknown@example.com',
            'email_verified' => true,
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/?error=google-authentication-failed');
        $this->assertGuest();
        $this->assertNull(User::query()->where('email', 'unknown@example.com')->first());
    }

    public function test_google_identity_collision_is_rejected_without_authenticating_either_user(): void
    {
        $providerOwner = User::factory()->create([
            'email' => 'provider@example.com',
            'google_id' => 'google-user-5',
        ]);
        $emailOwner = User::factory()->create([
            'email' => 'email-owner@example.com',
            'google_id' => null,
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-5',
            'email' => 'email-owner@example.com',
            'email_verified' => true,
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/?error=google-authentication-failed');
        $this->assertGuest();
        $this->assertSame('google-user-5', $providerOwner->refresh()->google_id);
        $this->assertNull($emailOwner->refresh()->google_id);
    }

    public function test_google_provider_id_is_unique(): void
    {
        User::factory()->create(['google_id' => 'google-user-6']);

        $this->expectException(QueryException::class);

        User::factory()->create(['google_id' => 'google-user-6']);
    }
}
