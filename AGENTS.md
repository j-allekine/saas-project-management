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

## Lightweight Learning Overlay

This overlay supports learning without interrupting implementation momentum. It applies whether workflow skills are invoked or the work is performed manually.

### Before implementation

- Inspect repository facts and the approved spec or ticket.
- Summarize the exact slice and its main data flow.
- Resolve required product or design decisions.
- Obtain approval before writing application code.
- Do not quiz the learner on implementation details before coding.

### During implementation

- Let the selected skills own planning, TDD, implementation, and review.
- Implement the approved slice continuously.
- Explain unfamiliar concepts and meaningful design decisions when they first appear.
- Do not pause after every file change, command, or test.
- Pause only for an unresolved decision, unexpected result, blocker, or requested discussion.
- Do not add unrelated behavior or speculative abstractions.
- Treat tests as verification of public behavior, not runtime dependencies.

### Post-implementation learning checkpoint

After focused checks pass:

1. Provide a compact implementation map.
2. Ask no more than three short questions covering:
   - the user-visible behavior;
   - the main request and data flow;
   - one important failure, security, isolation, or integrity case.
3. Correct important misunderstandings without requiring perfect terminology.

Do not require the learner to restate every implementation detail, filename, class, method, test, or status code.

### Learner-owned change

Require one small learner-owned modification per feature, not per implementation slice.

The learner should:

- make one meaningful but low-risk change;
- run the relevant focused test or check;
- explain briefly what changed and why the result is expected.

### Full ownership review

Use a deeper ownership review only for high-risk or architecture-critical behavior, including:

- authentication and authorization;
- tenant or Workspace isolation;
- payments;
- inventory or financial transactions;
- destructive operations;
- major architectural changes.

### Code review and completion

- Let `/implement` and `/code-review` follow their normal workflow.
- The learner should understand important review findings and resulting changes.
- Commit after required verification and review are complete.

### Handoffs

- Preserve completed work, current decisions, unresolved issues, learning state, and the exact next step.
- After a handoff, continue from the recorded next step.
- Do not repeat completed learning checkpoints unless the implementation materially changed.

### Without workflow skills

- Follow the same phase order around the approved spec, ticket, or explicitly agreed slice.
- Do not create parallel ticket templates, review systems, or additional learning gates.

## Agent skills

### Issue tracker

Issues are tracked in GitHub Issues. See `docs/agents/issue-tracker.md`.

### Triage labels

Use the default Matt Pocock triage vocabulary. See `docs/agents/triage-labels.md`.

### Domain docs

Use the single-context domain layout. See `docs/agents/domain.md`.
