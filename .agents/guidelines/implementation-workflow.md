## Ticket Implementation

When implementing an approved ticket:

- `/implement` owns TDD, implementation, focused checks, one formal `/code-review`, final verification, and commit sequencing. Do not invoke a separate review after its built-in review.
- For Laravel work, `backend/AGENTS.md` and Laravel Boost own framework-specific decisions and commands and override conflicting generic guidance.
- The approved ticket owns scope. Pause only for unresolved decisions, scope or dependency changes, blockers, or unexpected results.
- Apply the root Lightweight Learning Overlay without duplicating skill behavior.
- When external credentials or provider setup are required, report the remaining manual setup and whether the live integration was verified.

### Code-review efficiency

- Use one fixed comparison point for the review.
- Initially provide only the diff, relevant commits, approved ticket or spec sections, and applicable guidance paths. Reviewers may open additional files when needed; do not preload vendor files, framework documentation, or unrelated files.
- After fixes, rerun affected checks. Repeat the full review only when the fixes materially change behavior, security, isolation, data integrity, or architecture.
