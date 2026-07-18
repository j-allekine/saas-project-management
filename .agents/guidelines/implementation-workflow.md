## Ticket Implementation

When implementing an approved ticket:

- Follow the Matt Pocock skill sequence and use `tdd` at pre-agreed public seams.
- Use Laravel Boost for Laravel-specific decisions and documentation.
- Follow the approved ticket exactly; do not expand scope.
- Do not refactor preemptively during the red-green loop. Review may propose necessary refactoring afterward.
- Apply the repository Lightweight Learning Overlay around the skill sequence; do not replace or duplicate skill behavior.
- Before editing application code, review and obtain approval for the exact end-to-end slice; do not quiz the learner on implementation details.
- Implement the approved slice continuously. Explain meaningful milestones, but defer learning questions until functional implementation and focused checks are complete.
- Run focused tests regularly and Laravel Pint after PHP changes.
- After functional implementation and focused checks, provide a compact implementation map.
- Ask no more than three short questions covering:
  - the user-visible behavior;
  - the main request and data flow;
  - one important failure, security, isolation, or data-integrity case.
- Prioritize practical understanding over tactical recall. Avoid quizzes about filenames, class names, method names, syntax, individual tests, or status codes unless necessary to understand or change the behavior.
- Correct important misunderstandings without requiring perfect terminology or unnecessary repetition of the complete implementation.
- Use a deeper ownership review only for the high-risk or architecture-critical behavior identified in the Lightweight Learning Overlay.
- Require one meaningful, low-risk learner-owned change per feature, not per implementation slice.
- When a learner-owned change is due, the learner makes the change, runs the relevant focused check, and briefly explains what changed and why the result is expected.
- Run the full test suite automatically once before review. If a learner-owned change was made, run it after that change.
- Let `/implement` run its built-in two-axis `/code-review`; do not trigger a duplicate review.
- Review important code-review findings with the learner, apply accepted required changes, and rerun affected checks.
- Commit completed work to the current branch without requesting separate commit approval once review and verification are complete.