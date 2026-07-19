# Repository Instructions

## Scope

- This repository contains `frontend/` and `backend/`.
- `backend/` is the Laravel application root. Its canonical Laravel guidance is `backend/AGENTS.md`.
- `frontend/AGENTS.md` owns frontend-only guidance.
- Use one Git repository rooted here.

## Workflow ownership

- The Matt Pocock sequence `/grill-with-docs` → `/to-spec` → `/to-tickets` → `/implement` owns process sequencing.
- `/implement` includes its formal `/code-review`; invoke `/code-review` directly only when explicitly requested outside an `/implement` run.
- The approved spec or ticket owns required behavior and scope.
- For backend work, `backend/AGENTS.md` and Laravel Boost own Laravel conventions and tools and override generic skill heuristics.
- Laravel sub-agent briefs must direct reviewers to the applicable `backend/AGENTS.md` and Laravel Boost guidance, loading only the relevant sections rather than preloading entire guidance files.
- The Lightweight Learning Overlay adds learning behavior without replacing skill workflows.
- Follow `.agents/guidelines/implementation-workflow.md` for ticket implementation and all formal code-review invocations.

## Project records

- Use `CONTEXT.md` only for domain vocabulary.
- Use `docs/adr/` only for durable, surprising, hard-to-reverse architectural decisions.
- Publish new specs and tickets to GitHub Issues.
- Existing `.scratch/<feature>/` records remain authoritative until explicitly migrated; do not duplicate them automatically.
- Do not create unrelated documentation.

## Agent skills

### Issue tracker

Issues are tracked in GitHub Issues. See `docs/agents/issue-tracker.md`.

### Triage labels

Use the default Matt Pocock triage vocabulary. See `docs/agents/triage-labels.md`.

### Domain docs

Use the single-context domain layout. See `docs/agents/domain.md`.

## Lightweight Learning Overlay

- Explain unfamiliar concepts and meaningful decisions when they first appear.
- After focused checks, explain the end-to-end data flow in plain language: user action → frontend → API → validation and authorization → database or session → response → UI. Link the important files and relevant starting lines so the learner can trace the flow independently.
- Include one important failure, security, isolation, or integrity path in that explanation.
- Require one meaningful, low-risk learner-owned change per feature, not per implementation slice. The learner runs the relevant focused check and explains why the result is expected.
- Use a deeper ownership review for authentication and authorization, tenant or Workspace isolation, payments, inventory or financial transactions, destructive operations, and major architectural changes.
- Handoffs preserve completed work, decisions, unresolved issues, learning state, and the exact next step. Do not repeat completed learning checkpoints unless implementation materially changed.
