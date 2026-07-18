# User Registration Slice

## Goal

Allow a visitor to create a User with name, email, and password, automatically authenticate that User, and arrive at the protected dashboard.

## Contract

`POST /api/register`

Request fields:

- `name`: required.
- `email`: required, valid, unique.
- `password`: required, at least 8 characters.
- `password_confirmation`: must match `password`.

Success returns HTTP 201 with the new User's name and email and creates a Sanctum session.

Validation failures return HTTP 422 with field-specific errors. Duplicate email is an `email` error. Email verification is deferred; new Users have no verification timestamp.

## Data Flow

1. The visitor opens `/register`.
2. Next.js requests the Sanctum CSRF cookie.
3. Next.js posts registration data and the CSRF token to Laravel.
4. Laravel validates input, creates the User with a hashed password, and logs the User into a session.
5. Next.js navigates to `/dashboard`.
6. The dashboard requests `/api/user` using the session cookie.

## Boundaries

- Laravel owns validation, persistence, password hashing, and authentication.
- Next.js owns the registration form, field errors, and navigation.
- The registration endpoint is throttled to five attempts per minute.

