# Repository Instructions

## Scope

- This repository contains `frontend/` and `backend/`.
- `backend/` is the Laravel application root. Its canonical Laravel guidance is `backend/AGENTS.md`.
- `frontend/AGENTS.md` owns frontend-only guidance.
- Use one Git repository rooted here.

## Workflow ownership

- Use the lightest workflow that safely fits the change.
- Small, clear, low-risk changes may proceed from an approved issue or prompt directly to `/implement`.
- Use `/grill-with-docs` when requirements, business rules, constraints, or important decisions are unclear.
- Use `/to-spec` when the change spans multiple behaviors, components, or significant decisions.
- Use `/to-tickets` only when an approved specification must be divided into multiple independently implementable slices.
- Use the full `/grill-with-docs` → `/to-spec` → `/to-tickets` → `/implement` sequence for high-risk work involving authentication, authorization, Workspace isolation, payments, destructive operations, sensitive data, or major architectural changes.
- The approved prompt, issue, specification, or ticket owns required behavior and scope.
- For backend work, `backend/AGENTS.md` and Laravel Boost own Laravel conventions and tools and override generic skill heuristics.
- Laravel sub-agent briefs must direct reviewers to the applicable `backend/AGENTS.md` and Laravel Boost guidance, loading only the relevant sections rather than preloading entire guidance files.
- The Lightweight Learning Overlay adds learning behavior without replacing the selected workflow.
- Follow `.agents/guidelines/implementation-workflow.md` for `/implement` runs and all formal code-review invocations.

## Project records

- Use `CONTEXT.md` only for domain vocabulary.
- Use `docs/adr/` only for durable, surprising, hard-to-reverse architectural decisions.
- Publish new specs and tickets to GitHub Issues.
- Existing `.scratch/<feature>/` records remain authoritative until explicitly migrated; do not duplicate them automatically.
- Do not create unrelated documentation.
- `docs/MVP.md` owns approved MVP 1 scope and product behavior.
- `docs/architecture/OVERVIEW.md` owns stable system architecture and boundaries.
- Read only the relevant sections of these documents when creating, changing, or reviewing product behavior, architecture, authorization, Workspace isolation, data relationships, or other cross-cutting behavior.
- Do not read them for general Q&A, concept explanations, formatting changes, or unrelated localized work.
- If the relevant content was already read during the current task and the files have not changed, reuse the loaded context instead of reading them again.
- Feature specs and tickets may add implementation detail but must not contradict these documents.

## Agent skills

### Issue tracker

Issues are tracked in GitHub Issues. See `docs/agents/issue-tracker.md`.

### Triage labels

Use the default Matt Pocock triage vocabulary. See `docs/agents/triage-labels.md`.

### Domain docs

Use the single-context domain layout. See `docs/agents/domain.md`.

## Learning Overlay

- Briefly explain unfamiliar concepts and important decisions when they first appear.
- Keep specifications, tickets, plans, reviews, commands, and test results concise and technical.
- After implementation, give a short summary of:
  - what changed;
  - how the main flow works;
  - one important risk or protection;
  - the key files involved.