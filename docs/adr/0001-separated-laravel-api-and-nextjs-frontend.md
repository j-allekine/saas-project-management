# ADR 0001: Separate Laravel API and Next.js Frontend

## Status

Accepted

## Context

The project is a learning-focused SaaS application. The backend and frontend should have clear ownership so the creator can understand how data flows between them. Laravel already provides the backend foundation, while Next.js is the chosen frontend framework.

## Decision

Use a monorepo with two applications:

- `backend/` contains the Laravel JSON API.
- `frontend/` contains the Next.js application.
- Laravel owns users, credentials, validation, authenticated sessions, and domain data.
- Next.js owns pages, forms, and browser-facing presentation.
- Laravel Sanctum session cookies handle authentication between the applications.
- `backend/resources/` remains temporarily as part of the Laravel skeleton, but no new product UI is built there.

## Consequences

This separation creates a clear frontend/backend boundary and teaches API data flow. It also adds development-server, cookie, CSRF, CORS, and deployment configuration that a single Laravel application would avoid.

