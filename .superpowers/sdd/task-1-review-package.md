# Task 1 review package

Repository state: no usable Git repository; this is a changed-file snapshot.

## Implementer report

```text
# Task 1 Report

## Status

Complete. Created the requested PHPUnit feature test only; no production code added.

## One-line test summary

php artisan test --compact tests/Feature/WorkspaceTest.php — expected failure: 1 test failed because /api/workspaces returned 404 instead of the expected 401.
```

## Changed file: backend/tests/Feature/WorkspaceTest.php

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

## Task binding requirements

- Create a PHPUnit feature test at `backend/tests/Feature/WorkspaceTest.php`.
- Use `LazilyRefreshDatabase`.
- Test guest access to `GET /api/workspaces`.
- Observe the expected red 404 state before implementation.
- Do not add production code.
