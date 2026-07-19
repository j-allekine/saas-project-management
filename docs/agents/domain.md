# Domain Docs

This repository uses a single domain context.

## Before exploring

- Read root `CONTEXT.md` for canonical domain vocabulary relevant to the work.
- Read applicable decisions under `docs/adr/`.
- If either location does not exist, proceed without suggesting that it be created upfront.

## Repository rules

- Use `CONTEXT.md` only for domain vocabulary.
- Use `docs/adr/` only for durable, surprising, hard-to-reverse architectural decisions.
- Use the glossary's vocabulary in issues, specifications, tests, and implementation discussions.
- Surface conflicts with existing ADRs instead of silently overriding them.
- Laravel implementation remains governed by `backend/AGENTS.md` and Laravel Boost.
