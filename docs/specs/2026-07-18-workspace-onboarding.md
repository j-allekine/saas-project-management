o# Workspace Onboarding Slice

## Goal

Allow an authenticated User to create and view a Workspace, with the creating User automatically becoming its first Owner Member.

## Contract

### `GET /api/workspaces`

Requires an authenticated Sanctum session.

Returns the Workspaces the authenticated User belongs to. Each item includes:

```json
{
  "id": 1,
  "name": "Ada’s Team",
  "role": "owner"
}
```

An authenticated User with no Workspaces receives an empty array.

### `POST /api/workspaces`

Requires an authenticated Sanctum session.

Request fields:

- `name`: required, string, maximum 255 characters.

On success, Laravel creates the Workspace and an owner membership in one transaction, then returns HTTP 201 with the Workspace representation and `role: owner`.

Validation failures return HTTP 422 with a field-specific `name` error. Guests receive HTTP 401.

## Data model

- `workspaces`: Workspace identity and timestamps.
- `workspace_members`: `workspace_id`, `user_id`, `role`, and timestamps.
- A unique constraint prevents the same User from being added to the same Workspace more than once.

The creator is assigned the `owner` membership role. This role is attached to the User–Workspace relationship, not stored as a permanent `owner_id` on `workspaces`.

## Data flow

1. The authenticated dashboard requests `GET /api/workspaces`.
2. Laravel filters results through the current User’s memberships.
3. The dashboard displays the list or an empty-state creation form.
4. The User submits a Workspace name.
5. The frontend initializes CSRF protection and sends `POST /api/workspaces` with the session cookie.
6. Laravel authenticates and validates the request.
7. Laravel creates the Workspace and owner membership transactionally.
8. The frontend displays the returned Workspace without requiring a full-page reload.

## Error handling and isolation

- Unauthenticated list and create requests return HTTP 401.
- Invalid names return HTTP 422 and do not create records.
- A User can only list Workspaces where a matching membership exists.
- Workspace names do not need to be globally unique in this slice.
- Invitations, additional roles, ownership transfer, Projects, Tasks, slugs, billing, and deletion are deferred.

## Testing seams

Backend feature tests will verify:

- guests cannot list or create Workspaces;
- an authenticated User receives only their own Workspaces;
- valid creation persists exactly one Workspace and one owner membership;
- invalid names return HTTP 422 and persist nothing;
- the membership uniqueness constraint prevents duplicate membership rows.

Frontend verification will use the existing project checks: lint, production build, and manual dashboard create/refresh behavior.

## Ownership checkpoint

Before advancing, the creator must be able to:

- explain why Workspace and membership are separate records;
- trace dashboard request → session authentication → validation → transaction → response → UI;
- predict the cross-Workspace isolation failure case;
- make a small UI or validation change;
- run and explain the focused backend test and frontend checks.
