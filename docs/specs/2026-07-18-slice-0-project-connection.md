# Slice 0: Project Connection

## Goal

Establish the agreed monorepo structure and prove that the Next.js frontend can communicate with the Laravel backend.

## Scope

Included:

- Move the existing Laravel application into `backend/`.
- Create a Next.js application in `frontend/` using TypeScript, App Router, and Tailwind CSS.
- Keep `backend/resources/` temporarily as part of the Laravel skeleton; do not add new product UI there.
- Expose a public Laravel `GET /api/health` endpoint.
- Return the JSON body `{ "status": "ok" }` with HTTP 200.
- Have the Next.js home page request the endpoint and display either `Backend connected` or `Backend unavailable`.
- Add automated checks for the Laravel response and the frontend's success and failure states where the new frontend test setup supports them.

Excluded:

- Registration, login, logout, sessions, Sanctum authentication, and protected routes.
- Users, Workspaces, Projects, Tasks, or business data.
- Production deployment and domain configuration.

## Architecture

The repository is a monorepo:

```text
saas-example/
├── backend/       # Laravel JSON API
├── frontend/      # Next.js application
├── docs/
├── AGENTS.md
├── CONTEXT.md
├── README.md
└── .gitignore
```

The backend owns the API response. The frontend owns the browser page and its presentation. The frontend calls the backend over HTTP; it does not import backend PHP code or read the database directly.

For local browser requests, Laravel allows the configured frontend origin through CORS. The allowed origin is stored in the backend environment as `FRONTEND_URL`.

## Data Flow

1. A visitor opens the Next.js home page.
2. The page requests the backend's `/api/health` endpoint.
3. Laravel matches the API route and returns a JSON response.
4. Next.js interprets a successful response as connected.
5. If the request fails or the response is not successful, Next.js displays the unavailable state.

The browser can make the cross-origin request because Laravel's CORS middleware allows the configured Next.js origin.

## Error Handling

- The health endpoint is public and has no authentication requirement.
- The frontend must not claim a connection when the request fails or returns a non-success HTTP status.
- The unavailable message is user-facing; detailed failure diagnostics belong in development logs, not the page.

## Testing Seams

- Backend HTTP seam: request `GET /api/health` and assert status 200 and the exact JSON status value.
- Frontend request seam: provide a successful response and assert the connected state.
- Frontend failure seam: provide a rejected request or non-success response and assert the unavailable state.

Tests should verify observable behavior, not controller or component internals.

## Ownership Check

Before moving to authentication, the creator must be able to:

- Explain why Laravel owns the endpoint and Next.js owns the page.
- Trace the browser request through the API response and back to the displayed state.
- Explain what happens when the backend is unavailable.
- Change the displayed success text and restore the corresponding test.
- Run the relevant checks and explain what each one proves.
