# Task 1: Create the failing list tests

**Files:**

- Create: `backend/tests/Feature/WorkspaceTest.php`

Create the PHPUnit feature test with `php artisan make:test --phpunit WorkspaceTest --no-interaction`, then replace the generated class with:

```php
<?php

namespace Tests\Feature;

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

Run:

```powershell
Set-Location backend
php artisan test --compact tests/Feature/WorkspaceTest.php
```

Expected: FAIL with a 404 because `/api/workspaces` is not registered yet.

Use PHPUnit, Laravel conventions, and TDD. Do not create production code. The repository has no usable root Git repository, so do not commit. Report the failing output, changed files, and self-review in `.superpowers/sdd/task-1-report.md`.
