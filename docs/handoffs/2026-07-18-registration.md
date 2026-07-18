# Handoff: User Registration

## Project

Learning-focused Laravel 13 backend + Next.js TypeScript frontend monorepo.

```text
backend/   Laravel JSON API
frontend/  Next.js App Router frontend
docs/adr/  durable architecture decisions
docs/specs/ feature specifications
docs/plans/ implementation plans
```

## Completed

- Slice 0: public `GET /api/health` and frontend/backend connectivity.
- Slice 1: Sanctum cookie-session login, protected `/api/user`, logout, login UI, dashboard UI.
- Full backend suite: 7 tests, 25 assertions passing.
- Frontend lint and production build passing.
- Manual CSRF/session flow: login 200, user 200, logout 204, user-after-logout 401.
- User completed the Code Ownership checkpoint by changing the dashboard greeting and running lint/build.

## Decisions for registration

- Fields: `name`, `email`, `password`, `password_confirmation`.
- Password minimum: 8 characters; confirmation must match.
- Email must be valid and unique.
- Duplicate email: HTTP 422 on `email`; no duplicate User.
- Successful registration: HTTP 201, auto-login, return name/email, navigate to `/dashboard`.
- Email verification is deferred; `email_verified_at` remains null.
- `POST /api/register` uses `throttle:5,1`.
- Use a manual Form Request + invokable controller + Sanctum session, matching login.

## Current work boundary

Created but not yet run:

- `backend/tests/Feature/RegisterTest.php`

It contains the first red test for valid registration at `POST /api/register`. No registration implementation exists yet.

## Next steps

1. Run the focused RegisterTest and observe the expected 404.
2. Create `RegisterRequest` and an invokable `RegisterController`.
3. Register throttled `POST /api/register`.
4. Add tests for invalid fields and duplicate email.
5. Add `/register` in Next.js and link it from login.
6. Reuse CSRF/session helpers in `frontend/lib/api.ts`.
7. Run backend tests, Pint, frontend lint/build, and the ownership exercise.

## Constraints

- Explain each data-flow step before advancing.
- Use PHPUnit and TDD red-green cycles.
- Do not add email verification yet.
- The workspace has no root Git repository; commits are unavailable.
- A generated `frontend/.git` directory may remain because recursive deletion was blocked by the environment.

