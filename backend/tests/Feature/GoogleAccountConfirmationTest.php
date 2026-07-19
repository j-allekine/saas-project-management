<?php

namespace Tests\Feature;

use App\Auth\PendingGoogleIdentity;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Testing\TestResponse;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAccountConfirmationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unknown_google_identity_can_be_reviewed_before_account_creation(): void
    {
        $sessionId = session()->getId();
        $this->completeGoogleAuthentication('pending-google-user', 'A New User', 'new@example.com');

        $this->assertNotSame($sessionId, session()->getId());
        $this->getConfirmation()
            ->assertOk()
            ->assertExactJson([
                'name' => 'A New User',
                'email' => 'new@example.com',
            ])
            ->assertJsonMissing(['provider_id' => 'pending-google-user']);

        $this->assertGuest();
        $this->assertSame(0, User::query()->count());
    }

    public function test_pending_account_confirmation_cannot_preserve_an_existing_authenticated_session(): void
    {
        $existingUser = User::factory()->create();
        $this->actingAs($existingUser);

        $this->completeGoogleAuthentication('signed-in-google-user', 'Signed In User', 'signed-in@example.com');

        $this->assertGuest();
    }

    public function test_user_can_create_an_account_from_a_pending_google_identity(): void
    {
        $this->completeGoogleAuthentication('create-google-user', 'Created User', 'created@example.com');
        $sessionId = session()->getId();

        $response = $this->postConfirmation();

        $response
            ->assertCreated()
            ->assertJson([
                'user' => [
                    'name' => 'Created User',
                    'email' => 'created@example.com',
                ],
            ]);

        $user = User::query()->where('email', 'created@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionId, session()->getId());
        $this->assertSame('create-google-user', $user->google_id);
        $this->assertNotNull($user->email_verified_at);

        $this->withFrontendOrigin()->getJson('/api/user')->assertOk();
        $this->getConfirmation()->assertNotFound();
    }

    public function test_user_can_cancel_google_account_creation(): void
    {
        $this->completeGoogleAuthentication('cancel-google-user', 'Cancelled User', 'cancelled@example.com');

        $this->withFrontendOrigin()->postJson('/api/auth/google/confirmation/cancel')->assertNoContent();

        $this->getConfirmation()->assertNotFound();
        $this->assertGuest();
        $this->assertSame(0, User::query()->count());
    }

    public function test_expired_google_account_confirmation_cannot_create_an_account(): void
    {
        $this->completeGoogleAuthentication('expired-google-user', 'Expired User', 'expired@example.com');

        Carbon::setTestNow(now()->addMinutes(11));

        $this->getConfirmation()
            ->assertNotFound()
            ->assertExactJson(['message' => PendingGoogleIdentity::FAILURE_MESSAGE]);
        $this->postConfirmation()
            ->assertNotFound()
            ->assertExactJson(['message' => PendingGoogleIdentity::FAILURE_MESSAGE]);

        Carbon::setTestNow();
        $this->assertGuest();
        $this->assertSame(0, User::query()->count());
    }

    public function test_missing_or_replayed_confirmation_cannot_create_an_account(): void
    {
        $this->postConfirmation()->assertNotFound();
        $this->assertGuest();

        $this->completeGoogleAuthentication('replay-google-user', 'Replay User', 'replay@example.com');
        $this->postConfirmation()->assertCreated();
        $this->postConfirmation()->assertNotFound();

        $this->assertSame(1, User::query()->count());
    }

    public function test_account_creation_conflict_does_not_consume_pending_identity(): void
    {
        $this->completeGoogleAuthentication('conflict-google-user', 'Conflict User', 'conflict@example.com');
        User::factory()->create(['email' => 'conflict@example.com']);

        $this->postConfirmation()->assertConflict();
        $this->assertGuest();
        $this->getConfirmation()->assertOk();
    }

    private function completeGoogleAuthentication(string $id, string $name, string $email): void
    {
        Socialite::fake('google', SocialiteUser::fake([
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'email_verified' => true,
        ]));

        $this->get('/auth/google/callback')->assertRedirect('http://localhost:3000/auth/confirm');
    }

    private function getConfirmation(): TestResponse
    {
        return $this->withFrontendOrigin()->getJson('/api/auth/google/confirmation');
    }

    private function postConfirmation(): TestResponse
    {
        return $this->withFrontendOrigin()->postJson('/api/auth/google/confirmation');
    }

    private function withFrontendOrigin(): static
    {
        return $this->withHeader('Origin', 'http://localhost:3000');
    }
}
