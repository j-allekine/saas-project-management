# User Registration Implementation Plan

1. Add a failing backend feature test for successful registration, auto-login, and the protected User response.
2. Add failing tests for invalid fields and duplicate email.
3. Create `RegisterRequest` with the agreed validation rules.
4. Create an invokable `RegisterController` that creates the User, regenerates the session, and returns HTTP 201.
5. Register throttled `POST /api/register`.
6. Add the `/register` Next.js form and a link from the login page.
7. Reuse the CSRF and request helpers in `frontend/lib/api.ts`.
8. Verify redirect, dashboard access, duplicate-email errors, and validation errors.
9. Run backend tests, Pint, frontend lint, and frontend build.
10. Complete the Code Ownership checkpoint with a learner-led change.

