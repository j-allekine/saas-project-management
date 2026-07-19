# Project Management SaaS

This project exists to demonstrate that its creator can build a real, deployable SaaS product—not a toy—while learning each concept step by step. It intentionally combines credible SaaS foundations with a minimal project-management feature set.

## Product Boundary

The product lets people collaborate on Tasks inside shared Workspaces. Its eventual SaaS foundations include authentication, tenant isolation, membership, and subscription billing, introduced incrementally rather than built all at once.

## Language

**User**:
A person with one product identity who may participate in multiple Workspaces.
_Avoid_: Account, login

**Workspace**:
An isolated customer environment containing its Members and project-management data.
_Avoid_: Tenant, account, organization

**Current Workspace**:
The accessible Workspace that the current page or request is scoped to. A User views one Current Workspace at a time.
_Avoid_: Active Workspace when referring to the current interface or request scope

**Member**:
A User who can collaborate inside a Workspace.
_Avoid_: Teammate, workspace user

**Owner**:
The Member role initially assigned to the User who creates a Workspace, with full Workspace-level responsibility. Ownership may be transferred later.
_Avoid_: Treating ownership as a permanent property of the User or as the same thing as billing ownership

**Project**:
A named body of work inside a Workspace.
_Avoid_: Board

**Project Manager**:
A Member responsible for managing one Project, including its Project Members and Tasks.
_Avoid_: Treating Project Manager as a Workspace-wide role or as another name for Owner

**Project Member**:
A Member granted access to a Project and all Tasks within it.
_Avoid_: Assuming every Member can access every Project or limiting a Project Member to assigned Tasks only

**Task**:
A unit of work tracked within a Project.
_Avoid_: Ticket, issue, card

**Authenticated Session**:
The temporary signed-in state connecting a User's requests to that User after successful credential verification, until logout or expiration.
_Avoid_: Treating a browser page or a password as the session

**Google Identity**:
The verified external identity issued by Google and linked to exactly one User.
_Avoid_: Google account, treating the Google Identity as the User
