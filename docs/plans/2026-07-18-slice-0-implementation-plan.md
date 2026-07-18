# Slice 0 Implementation Plan: Project Connection

## Step 1: Record the baseline

- Inspect the current Laravel entry points, route registration, tests, and package scripts.
- Confirm the working tree is not a Git repository, so no commit will be attempted.

## Step 2: Move Laravel into `backend/`

- Create `backend/`.
- Move the existing Laravel application directories and files into it, preserving `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `storage`, `tests`, `artisan`, Composer files, PHPUnit configuration, and environment files.
- Keep repository-level `docs/`, `AGENTS.md`, `CONTEXT.md`, `README.md`, and `.gitignore` at the root.
- Run Laravel from `backend/` to identify path or environment issues before adding new behavior.

## Step 3: Create the Next.js frontend

- Scaffold `frontend/` with TypeScript, App Router, and Tailwind CSS.
- Configure the backend base URL through a frontend environment variable.
- Configure Laravel CORS for the local frontend origin, using `FRONTEND_URL` from the backend environment.
- Keep the initial page intentionally simple so the request flow is visible.

## Step 4: Add the backend tracer test (red)

- Add a PHPUnit feature test at the API HTTP seam.
- Request `GET /api/health`.
- Assert HTTP 200 and the exact JSON body `{ "status": "ok" }`.
- Run only this test and observe it fail before adding the route.

## Step 5: Implement the minimal health endpoint (green)

- Register API routing using Laravel's current routing convention.
- Add the smallest route implementation that returns the agreed JSON response.
- Re-run the focused test until it passes.

## Step 6: Connect the frontend

- Add a frontend request helper or page-level request with one responsibility: call `/api/health`.
- Render `Backend connected` only for a successful response with the expected status.
- Render `Backend unavailable` for network failures or non-success responses.
- Add the smallest frontend checks available in the scaffold for both states.

## Step 7: Verify the slice

- Run the focused backend test.
- Run the frontend checks and build.
- Start both development servers and manually verify the connected and unavailable states.
- Run Pint for modified PHP files.

## Step 8: Ownership checkpoint

- Explain the browser-to-API data flow.
- Explain the difference between a network failure and an HTTP failure.
- Change the success text, update its test, and restore the working state.
- Confirm the creator can explain every changed file before beginning authentication.
