<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceMember;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkspaceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_list_workspaces(): void
    {
        $this->getJson('/api/workspaces')->assertUnauthorized();
    }

    public function test_user_can_list_only_workspaces_they_belong_to(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $visibleWorkspace = Workspace::factory()->create(['name' => 'Visible']);
        $visibleWorkspace->members()->create([
            'user_id' => $user->id,
            'role' => 'owner',
        ]);

        $hiddenWorkspace = Workspace::factory()->create(['name' => 'Hidden']);
        $hiddenWorkspace->members()->create([
            'user_id' => $otherUser->id,
            'role' => 'owner',
        ]);

        $response = $this->actingAs($user)->getJson('/api/workspaces');

        $response
            ->assertOk()
            ->assertJson([
                [
                    'id' => $visibleWorkspace->id,
                    'name' => 'Visible',
                    'role' => 'owner',
                ],
            ])
            ->assertJsonMissing(['name' => 'Hidden']);
    }

    public function test_user_with_no_workspaces_receives_an_empty_array(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/workspaces')
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_guest_cannot_create_a_workspace(): void
    {
        $this->postJson('/api/workspaces', [
            'name' => "Ada's Team",
        ])->assertUnauthorized();
    }

    public function test_user_can_create_a_workspace_and_becomes_its_owner(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/workspaces', [
            'name' => "Ada's Team",
        ]);

        $response->assertCreated();

        $workspace = Workspace::query()
            ->where('name', "Ada's Team")
            ->firstOrFail();
        $membership = WorkspaceMember::query()
            ->where('workspace_id', $workspace->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $response->assertJson([
            'id' => $workspace->id,
            'name' => "Ada's Team",
            'role' => 'owner',
        ]);

        $this->assertModelExists($workspace);
        $this->assertModelExists($membership);
        $this->assertDatabaseCount('workspaces', 1);
        $this->assertDatabaseCount('workspace_members', 1);
        $this->assertSame('owner', $membership->role);
    }

    public function test_workspace_name_is_required_and_has_a_maximum_length(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/api/workspaces', ['name' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);

        $this->actingAs($user)
            ->postJson('/api/workspaces', ['name' => Str::repeat('x', 256)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);

        $this->assertSame(0, Workspace::query()->count());
        $this->assertSame(0, WorkspaceMember::query()->count());
    }

    public function test_user_cannot_be_added_to_the_same_workspace_twice(): void
    {
        $user = User::factory()->create();
        $workspace = Workspace::factory()->create();

        $workspace->members()->create([
            'user_id' => $user->id,
            'role' => 'owner',
        ]);

        $this->expectException(QueryException::class);

        $workspace->members()->create([
            'user_id' => $user->id,
            'role' => 'member',
        ]);
    }
}
