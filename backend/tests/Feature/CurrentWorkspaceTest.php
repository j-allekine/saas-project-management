<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CurrentWorkspaceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_read_a_current_workspace(): void
    {
        $this->getJson('/api/workspaces/1')
            ->assertUnauthorized();
    }

    public function test_workspace_owner_can_read_the_current_workspace(): void
    {
        $user = User::factory()->create();
        $workspace = $this->createWorkspaceFor($user, 'owner', 'Owner Workspace');

        $this->actingAs($user)
            ->getJson("/api/workspaces/{$workspace->id}")
            ->assertOk()
            ->assertExactJson([
                'id' => $workspace->id,
                'name' => 'Owner Workspace',
                'role' => 'owner',
            ]);
    }

    public function test_workspace_member_can_read_the_current_workspace(): void
    {
        $user = User::factory()->create();
        $workspace = $this->createWorkspaceFor($user, 'member', 'Member Workspace');

        $this->actingAs($user)
            ->getJson("/api/workspaces/{$workspace->id}")
            ->assertOk()
            ->assertExactJson([
                'id' => $workspace->id,
                'name' => 'Member Workspace',
                'role' => 'member',
            ]);
    }

    public function test_user_cannot_read_a_workspace_they_cannot_access(): void
    {
        $user = User::factory()->create();
        $workspace = Workspace::factory()->create(['name' => 'Private Workspace']);

        $this->actingAs($user)
            ->getJson("/api/workspaces/{$workspace->id}")
            ->assertNotFound();
    }

    public function test_user_cannot_read_an_unknown_workspace(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/workspaces/999999')
            ->assertNotFound();
    }

    private function createWorkspaceFor(User $user, string $role, string $name): Workspace
    {
        $workspace = Workspace::factory()->create(['name' => $name]);
        $workspace->members()->create([
            'user_id' => $user->id,
            'role' => $role,
        ]);

        return $workspace;
    }
}
