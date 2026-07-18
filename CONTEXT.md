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

**Member**:
A User who can collaborate inside a Workspace.
_Avoid_: Teammate, workspace user

**Owner**:
The Member role initially assigned to the User who creates a Workspace, with full Workspace-level responsibility. Ownership may be transferred later.
_Avoid_: Treating ownership as a permanent property of the User or as the same thing as billing ownership

**Project**:
A named body of work inside a Workspace.
_Avoid_: Board

**Task**:
A unit of work tracked within a Project.
_Avoid_: Ticket, issue, card

**Code Ownership**:
The creator can explain a slice's purpose and data flow, predict a failure case, modify a small behavior, and run and explain its tests before advancing.
_Avoid_: Merely possessing or accepting generated code

**Implementation Slice**:
The smallest end-to-end increment that delivers one observable product behavior and can be understood, exercised, and tested independently.
_Avoid_: A layer-only batch or a collection of unrelated behaviors

**Slice Cycle**:
The learning workflow for an Implementation Slice: define behavior, preview its data flow, predict the Laravel pieces, write a failing test, implement minimally, trace the result, make a learner-led change, and verify Code Ownership before advancing.
_Avoid_: Advancing because generated code merely works

**Authenticated Session**:
The temporary signed-in state connecting a User's requests to that User after successful credential verification, until logout or expiration.
_Avoid_: Treating a browser page or a password as the session
