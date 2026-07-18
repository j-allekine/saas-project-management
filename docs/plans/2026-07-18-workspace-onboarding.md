# Workspace Onboarding Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use `superpowers:executing-plans` to implement this plan task-by-task with review checkpoints.

**Goal:** Let an authenticated User list and create Workspaces, automatically assigning the creator the `owner` membership role.

**Architecture:** Add `workspaces` and `workspace_members` tables. Laravel exposes authenticated list/create endpoints; the create operation writes both records in one transaction. Next.js loads the User’s Workspaces on the dashboard and provides the empty-state creation form.

**Tech Stack:** Laravel 13, PHP 8.4, Sanctum session authentication, PHPUnit 12, Laravel Pint, Next.js App Router, TypeScript, ESLint.

## Global Constraints

- Use PHPUnit classes and `php artisan make:test --phpunit`.
- Use feature tests at the HTTP seam.
- Use `LazilyRefreshDatabase` and existing factories.
- Keep the role on the User–Workspace membership; do not add `workspaces.owner_id`.
- Workspace name validation is `required|string|max:255`.
- Workspace and owner membership must be created transactionally.
- Workspace queries must be limited to the authenticated User’s memberships.
- Do not add invitations, additional role management, ownership transfer, Projects, Tasks, slugs, billing, or deletion.
- Follow existing invokable-controller, Form Request, Sanctum, and frontend API-helper patterns.
- Pause after each slice for the learner to explain the flow and make a small change.
- The repository has no usable root Git repository; do not add commit steps.

---

## File map

### Backend

- Create generated migrations for `workspaces` and `workspace_members`.
- Create `backend/app/Models/Workspace.php`.
- Create `backend/app/Models/WorkspaceMember.php`.
- Create factories for both new models.
- Create `backend/database/seeders/WorkspaceSeeder.php` without registering it in `DatabaseSeeder`.
- Modify `backend/app/Models/User.php` with Workspace relationships.
- Create `backend/app/Http/Controllers/WorkspaceIndexController.php`.
- Create `backend/app/Http/Controllers/WorkspaceStoreController.php`.
- Create `backend/app/Http/Requests/StoreWorkspaceRequest.php`.
- Modify `backend/routes/api.php` with authenticated Workspace routes.
- Create or modify `backend/tests/Feature/WorkspaceTest.php`.

### Frontend

- Modify `frontend/lib/api.ts` with the Workspace type and API functions.
- Modify `frontend/app/dashboard/page.tsx` with Workspace loading, empty state, list, and creation form.

---

## Slice 1: List the authenticated User’s Workspaces

### Task 1: Create the failing list tests

**Files:**

- Create: `backend/tests/Feature/WorkspaceTest.php`

Run:

```powershell
Set-Location backend
php artisan make:test --phpunit WorkspaceTest --no-interaction
```

Replace the generated class with a PHPUnit feature test using `LazilyRefreshDatabase`:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class WorkspaceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_list_workspaces(): void
    {
        $this->getJson('/api/workspaces')->assertUnauthorized();
    }
}
```

### Task 2: Run the list tests and observe the red state

Run:

```powershell
php artisan test --compact tests/Feature/WorkspaceTest.php
```

Expected: FAIL with a 404 because `/api/workspaces` is not registered yet.

### Task 3: Scaffold the persistence models and migrations

Run:

```powershell
php artisan make:model Workspace -mf --no-interaction
php artisan make:model WorkspaceMember -mf --no-interaction
```

In the generated Workspace migration, create `workspaces` with:

```php
$table->id();
$table->string('name');
$table->timestamps();
```

In the generated WorkspaceMember migration, create `workspace_members` with:

```php
$table->id();
$table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->string('role');
$table->timestamps();
$table->unique(['workspace_id', 'user_id']);
```

Define the Workspace relationships:

```php
public function members(): HasMany
{
    return $this->hasMany(WorkspaceMember::class);
}

public function users(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'workspace_members')
        ->withPivot('role')
        ->withTimestamps();
}
```

Define the WorkspaceMember relationships:

```php
public function workspace(): BelongsTo
{
    return $this->belongsTo(Workspace::class);
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
```

Add `workspaces()` to `User.php`:

```php
public function workspaces(): BelongsToMany
{
    return $this->belongsToMany(Workspace::class, 'workspace_members')
        ->withPivot('role')
        ->withTimestamps();
}
```

Add model factories with useful defaults: Workspace names should be generated words, and WorkspaceMember should generate a User, Workspace, and `member` role unless a test overrides them.

The factory definitions should be:

```php
/** @extends Factory<Workspace> */
class WorkspaceFactory extends Factory
{
    protected $model = Workspace::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
        ];
    }
}
```

```php
/** @extends Factory<WorkspaceMember> */
class WorkspaceMemberFactory extends Factory
{
    protected $model = WorkspaceMember::class;

    public function definition(): array
    {
        return [
            'workspace_id' => Workspace::factory(),
            'user_id' => User::factory(),
            'role' => 'member',
        ];
    }
}
```

Create a seeder without adding it to `DatabaseSeeder`:

```powershell
php artisan make:seeder WorkspaceSeeder --no-interaction
```

The seeder should create one User if none exists, create one Workspace, and add that User as its `owner`. It remains opt-in via `php artisan db:seed --class=WorkspaceSeeder`.

Its `run()` method should be:

```php
public function run(): void
{
    $user = User::query()->first() ?? User::factory()->create();
    $workspace = Workspace::factory()->create();

    $workspace->members()->create([
        'user_id' => $user->id,
        'role' => 'owner',
    ]);
}
```

After the models and factories exist, add this import and test method to `WorkspaceTest.php`:

```php
use App\Models\Workspace;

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
```

Run:

```powershell
php artisan migrate:fresh --env=testing --no-interaction
```

Expected: migrations complete without errors.

### Task 4: Implement the authenticated list endpoint

**Files:**

- Create: `backend/app/Http/Controllers/WorkspaceIndexController.php`
- Modify: `backend/routes/api.php`
- Modify: `backend/tests/Feature/WorkspaceTest.php` to import `App\Models\Workspace`

Create an invokable controller that selects only `id` and `name`, reads `role` from the pivot, and returns a root JSON array:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkspaceIndexController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $workspaces = $request->user()->workspaces()
            ->get(['workspaces.id', 'workspaces.name'])
            ->map(fn ($workspace): array => [
                'id' => $workspace->id,
                'name' => $workspace->name,
                'role' => $workspace->pivot->role,
            ])
            ->values();

        return response()->json($workspaces);
    }
}
```

Register the route inside the existing Sanctum-authenticated API group:

```php
Route::get('/workspaces', WorkspaceIndexController::class)
    ->middleware('auth:sanctum');
```

Run:

```powershell
php artisan test --compact tests/Feature/WorkspaceTest.php
```

Expected: PASS for both list tests.

### Task 5: Verify Slice 1 and pause for ownership

Run:

```powershell
vendor/bin/pint --dirty --format agent
php artisan test --compact tests/Feature/WorkspaceTest.php
```

Explain the flow: authenticated request → `auth:sanctum` → User membership query → pivot role mapping → JSON array.

The learner then predicts what happens when a User has no membership and changes the empty-list assertion or response copy before restoring the intended behavior.

---

## Slice 2: Create a Workspace and assign the creator as Owner

### Task 6: Add failing create tests

**Files:**

- Modify: `backend/tests/Feature/WorkspaceTest.php`

Add these tests:

```php
public function test_guest_cannot_create_a_workspace(): void
{
    $this->postJson('/api/workspaces', ['name' => 'Ada’s Team'])
        ->assertUnauthorized();
}

public function test_user_can_create_a_workspace_and_become_its_owner(): void
{
    $user = User::factory()->create();

    $response = $this->actingAs($user)->postJson('/api/workspaces', [
        'name' => 'Ada’s Team',
    ]);

    $response
        ->assertCreated()
        ->assertJson([
            'name' => 'Ada’s Team',
            'role' => 'owner',
        ]);

    $workspaceId = $response->json('id');

    $this->assertDatabaseHas('workspaces', [
        'id' => $workspaceId,
        'name' => 'Ada’s Team',
    ]);

    $this->assertDatabaseHas('workspace_members', [
        'workspace_id' => $workspaceId,
        'user_id' => $user->id,
        'role' => 'owner',
    ]);
}

public function test_workspace_name_is_required_and_maximum_255_characters(): void
{
    $user = User::factory()->create();

    $response = $this->actingAs($user)->postJson('/api/workspaces', [
        'name' => str_repeat('x', 256),
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors(['name']);
    $this->assertDatabaseCount('workspaces', 0);
    $this->assertDatabaseCount('workspace_members', 0);
}

public function test_user_cannot_be_added_to_the_same_workspace_twice(): void
{
    $user = User::factory()->create();
    $workspace = Workspace::factory()->create();

    $workspace->members()->create([
        'user_id' => $user->id,
        'role' => 'owner',
    ]);

    $this->expectException(\Illuminate\Database\QueryException::class);

    $workspace->members()->create([
        'user_id' => $user->id,
        'role' => 'member',
    ]);
}
```

### Task 7: Run create tests and observe the red state

Run:

```powershell
php artisan test --compact tests/Feature/WorkspaceTest.php --filter=workspace
```

Expected: FAIL because the POST route, Form Request, and controller do not exist.

### Task 8: Implement validation and transactional creation

**Files:**

- Create: `backend/app/Http/Requests/StoreWorkspaceRequest.php`
- Create: `backend/app/Http/Controllers/WorkspaceStoreController.php`
- Modify: `backend/routes/api.php`

Create the Form Request:

```php
public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:255'],
    ];
}
```

Create the invokable controller. Use `DB::transaction()` so a Workspace cannot be committed without its owner membership:

```php
public function __invoke(StoreWorkspaceRequest $request): JsonResponse
{
    $workspace = DB::transaction(function () use ($request): Workspace {
        $workspace = Workspace::create($request->validated());

        $workspace->members()->create([
            'user_id' => $request->user()->id,
            'role' => 'owner',
        ]);

        return $workspace;
    });

    return response()->json([
        'id' => $workspace->id,
        'name' => $workspace->name,
        'role' => 'owner',
    ], Response::HTTP_CREATED);
}
```

Register:

```php
Route::post('/workspaces', WorkspaceStoreController::class)
    ->middleware('auth:sanctum');
```

### Task 9: Run backend tests and format PHP

Run:

```powershell
php artisan test --compact tests/Feature/WorkspaceTest.php
vendor/bin/pint --dirty --format agent
php artisan test --compact tests/Feature/WorkspaceTest.php
```

Expected: all Workspace feature tests PASS and Pint reports no remaining changes.

### Task 10: Add frontend API functions

**Files:**

- Modify: `frontend/lib/api.ts`

Add the shared type and functions:

```ts
export type Workspace = {
  id: number;
  name: string;
  role: "owner" | "admin" | "member";
};

export async function getWorkspaces(): Promise<Workspace[]> {
  const response = await fetch(backendUrl + "/api/workspaces", {
    credentials: "include",
    headers: { Accept: "application/json" },
  });

  if (!response.ok) {
    throw new Error("Unable to load your workspaces.");
  }

  return (await response.json()) as Workspace[];
}

export async function createWorkspace(name: string): Promise<Workspace> {
  const response = await postJson("/api/workspaces", { name });

  if (!response.ok) {
    throw await getResponseError(response);
  }

  return (await response.json()) as Workspace;
}
```

### Task 11: Add dashboard listing and creation UI

**Files:**

- Modify: `frontend/app/dashboard/page.tsx`

Add Workspace state and load `getWorkspaces()` alongside `getAuthenticatedUser()`. Preserve the existing redirect when either authenticated request returns 401.

The loading state should use the existing dashboard pattern:

```tsx
const [workspaces, setWorkspaces] = useState<Workspace[]>([]);

useEffect(() => {
  Promise.all([getAuthenticatedUser(), getWorkspaces()])
    .then(([authenticatedUser, userWorkspaces]) => {
      setUser(authenticatedUser);
      setWorkspaces(userWorkspaces);
    })
    .catch(() => router.replace("/"))
    .finally(() => setIsLoading(false));
}, [router]);
```

Render:

- a “Your Workspaces” section;
- each Workspace name and membership role;
- an empty-state message when the list is empty;
- a name input and “Create workspace” submit button;
- the first validation message from `ApiValidationError.errors.name` beneath the input;
- a generic alert for non-validation failures;
- disabled submit state while the request is in progress.

On successful creation, append the returned Workspace to state and clear the input and error. Read the server-returned `role`; do not hard-code the displayed role from client assumptions.

The submit handler should follow the existing login/register pattern:

```tsx
async function handleCreateWorkspace(event: FormEvent<HTMLFormElement>) {
  event.preventDefault();
  setWorkspaceError(null);
  setIsCreatingWorkspace(true);

  try {
    const workspace = await createWorkspace(workspaceName);
    setWorkspaces((currentWorkspaces) => [...currentWorkspaces, workspace]);
    setWorkspaceName("");
  } catch (error) {
    if (error instanceof ApiValidationError) {
      setWorkspaceError(error.errors.name?.[0] ?? error.message);
    } else {
      setWorkspaceError(
        error instanceof Error ? error.message : "Unable to create Workspace.",
      );
    }
  } finally {
    setIsCreatingWorkspace(false);
  }
}
```

### Task 12: Verify the complete browser slice

Run:

```powershell
Set-Location frontend
npm run lint
npm run build
```

Manually verify:

1. Log in as a User with no Workspaces.
2. Confirm the empty state and creation form appear.
3. Submit a valid name and confirm the Workspace appears with `owner`.
4. Refresh the dashboard and confirm `GET /api/workspaces` restores the list.
5. Submit an empty name and confirm the field-level error.
6. Log in as another User and confirm the first User’s Workspace is absent.

### Task 13: Complete the ownership checkpoint

The learner explains:

- why `workspace_members` exists separately from `workspaces`;
- why `GET /api/workspaces` must filter through the authenticated User;
- why creation uses a transaction;
- how the CSRF cookie and Sanctum session reach the API;
- what happens for a guest, invalid name, and unrelated Workspace.

The learner makes one small change, such as changing the empty-state copy or the validation maximum, updates the relevant test/check, and restores the agreed behavior.

After the focused tests, Pint, lint, build, and ownership checkpoint pass, ask whether to run the full backend suite with:

```powershell
Set-Location backend
php artisan test --compact
```
