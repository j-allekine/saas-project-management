# Repository Instructions

## Scope

- This repository contains `frontend/` and `backend/`.
- `backend/` is the Laravel application root. Its canonical Laravel guidance is `backend/AGENTS.md`.
- `frontend/AGENTS.md` owns frontend-only guidance.
- Use one Git repository rooted here.

## Workflow ownership

- Matt Pocock skills own process sequencing: clarify, specify, slice, implement, and review.
- The approved spec or ticket owns required behavior and scope.
- Laravel Boost owns Laravel conventions, version-specific documentation, Artisan, PHPUnit, and Pint practices.
- Repository teaching rules own prediction, pause points, request/data-flow explanations, and Code Ownership checkpoints.
- For Laravel code, Laravel and Boost guidance overrides generic workflow heuristics.
- Follow `.agents/guidelines/implementation-workflow.md` when implementing tickets.

## Project records

- Use `CONTEXT.md` only for domain vocabulary.
- Use `docs/adr/` only for durable, surprising, hard-to-reverse architectural decisions.
- Use `.scratch/<feature>/` for local specs and tickets.
- Do not create unrelated documentation.

## Learning Workflow — Mandatory

### Implementation slices

- Build one small, observable behavior per slice.
- Keep each slice end-to-end: user action → frontend → API → persistence or response → UI.
- Do not add unrelated features or speculative abstractions.

### Decision and design gates

- Inspect repository facts before asking questions.
- Ask one decision at a time and provide a recommendation.
- Before implementation, define behavior, API contract, data flow, failure cases, and testing seams.
- Do not write application code until the user confirms shared understanding.

### TDD slice cycle

For each behavior:

1. Explain its purpose and unfamiliar concepts.
2. Ask the learner to predict the Laravel and Next.js pieces.
3. Write one failing test at the agreed public seam.
4. Run it and explain the failure.
5. Implement the smallest change.
6. Run the focused test and explain the result.
7. Trace the real request and data flow.
8. Continue only after the current behavior is understood.

### Code Ownership checkpoint

Do not mark a slice complete until the learner can:

- Explain its purpose plainly.
- Trace request → validation → business logic → database or session → response → UI.
- Predict at least one failure case.
- Modify one small behavior personally.
- Run and explain the relevant tests or checks.

### Handoff and pause rules

- Preserve current decisions, completed checks, teaching state, and the exact next step.
- After a handoff, perform only the next pending step, then pause and explain.
- Never advance merely because generated code works or tests pass.
- Give hints before answers when checking understanding.
- Treat tests as verification of public behavior, not runtime dependencies.
