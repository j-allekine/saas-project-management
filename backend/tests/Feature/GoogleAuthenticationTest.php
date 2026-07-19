<?php

namespace Tests\Feature;

use App\Auth\PendingGoogleIdentity;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;
use RuntimeException;
use Tests\TestCase;
use Throwable;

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

    public function test_unverified_google_email_clears_an_existing_session_and_pending_identity(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        session()->cache()->put(PendingGoogleIdentity::SESSION_CACHE_KEY, [
            'provider_id' => 'stale-provider',
            'name' => 'Stale User',
            'email' => 'stale@example.com',
        ], PendingGoogleIdentity::EXPIRATION_SECONDS);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-unverified',
            'name' => 'Unverified User',
            'email' => 'unverified@example.com',
            'email_verified' => false,
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/?error=google-authentication-failed');
        $this->assertGuest();
        $this->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/auth/google/confirmation')
            ->assertNotFound();
        $this->assertModelExists($user);
    }

    public function test_provider_failure_clears_temporary_identity_and_returns_a_generic_retryable_error(): void
    {
        $this->assertGoogleCallbackFailure(new RuntimeException('provider-secret'));
    }

    public function test_invalid_oauth_state_clears_temporary_identity_and_returns_a_generic_retryable_error(): void
    {
        $this->assertGoogleCallbackFailure(new InvalidStateException);
    }

    public function test_google_denial_clears_temporary_identity_and_returns_a_generic_retryable_error(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        session()->cache()->put(PendingGoogleIdentity::SESSION_CACHE_KEY, [
            'provider_id' => 'stale-provider',
            'name' => 'Stale User',
            'email' => 'stale@example.com',
        ], PendingGoogleIdentity::EXPIRATION_SECONDS);

        $response = $this->get('/auth/google/callback?error=access_denied');

        $response->assertRedirect('http://localhost:3000/?error=google-authentication-failed');
        $this->assertGuest();
        $this->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/auth/google/confirmation')
            ->assertNotFound();
    }

    public function test_malformed_google_callback_clears_temporary_identity_and_returns_a_generic_retryable_error(): void
    {
        $this->assertGoogleCallbackFailure(new InvalidArgumentException('malformed-callback'));
    }

    public function test_unknown_google_identity_is_held_for_account_confirmation(): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-4',
            'email' => 'unknown@example.com',
            'email_verified' => true,
        ]));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/auth/confirm');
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

    public function test_google_identity_conflict_logs_structured_server_context_without_exposing_it_to_the_browser(): void
    {
        $providerOwner = User::factory()->create(['google_id' => 'google-user-structured']);
        $emailOwner = User::factory()->create(['email' => 'email-owner-structured@example.com']);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-structured',
            'name' => 'Google Name',
            'email' => 'email-owner-structured@example.com',
            'email_verified' => true,
        ]));
        Log::spy();

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/?error=google-authentication-failed');
        $this->assertStringNotContainsString('google-user-structured', (string) $response->headers->get('Location'));
        $this->assertStringNotContainsString((string) $providerOwner->getKey(), (string) $response->headers->get('Location'));
        Log::shouldHaveReceived('warning')->once()->withArgs(function (string $message, array $context) use ($providerOwner, $emailOwner): bool {
            return $context === [
                'reason' => 'identity_conflict',
                'provider_id' => 'google-user-structured',
                'provider_user_id' => $providerOwner->getKey(),
                'email_user_id' => $emailOwner->getKey(),
            ];
        });
    }

    public function test_google_provider_id_is_unique(): void
    {
        User::factory()->create(['google_id' => 'google-user-6']);

        $this->expectException(QueryException::class);

        User::factory()->create(['google_id' => 'google-user-6']);
    }

    public function test_google_authenticated_user_can_log_out_and_loses_api_access(): void
    {
        $user = User::factory()->create([
            'google_id' => 'google-user-logout',
        ]);

        Socialite::fake('google', SocialiteUser::fake([
            'id' => 'google-user-logout',
            'name' => 'Logout User',
            'email' => $user->email,
            'email_verified' => true,
        ]));

        $this->get('/auth/google/callback')
            ->assertRedirect('http://localhost:3000/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->withHeader('Origin', 'http://localhost:3000')
            ->postJson('/api/logout')
            ->assertNoContent();

        $this->assertGuest();

        $this->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/user')
            ->assertUnauthorized();

        $this->assertGuest();

        $this->getJson('/api/user')
            ->assertUnauthorized();
    }

    private function assertGoogleCallbackFailure(Throwable $failure): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        session()->cache()->put(PendingGoogleIdentity::SESSION_CACHE_KEY, [
            'provider_id' => 'stale-provider',
            'name' => 'Stale User',
            'email' => 'stale@example.com',
        ], PendingGoogleIdentity::EXPIRATION_SECONDS);

        Socialite::fake('google', function () use ($failure): never {
            throw $failure;
        });

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('http://localhost:3000/?error=google-authentication-failed');
        if ($failure->getMessage() !== '') {
            $this->assertStringNotContainsString($failure->getMessage(), (string) $response->headers->get('Location'));
        }
        $this->assertGuest();
        $this->withHeader('Origin', 'http://localhost:3000')
            ->getJson('/api/auth/google/confirmation')
            ->assertNotFound();
        $this->assertModelExists($user);
    }
}
