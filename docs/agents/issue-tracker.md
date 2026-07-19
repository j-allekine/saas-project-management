# Issue tracker: GitHub

Issues and PRDs for this repository live in GitHub Issues at `j-allekine/saas-project-management`. Use the `gh` CLI for issue-tracker operations.

## Conventions

- Create issues with `gh issue create`.
- Read issues and comments with `gh issue view <number> --comments`.
- List issues with `gh issue list`, using appropriate state and label filters.
- Comment with `gh issue comment <number>`.
- Apply or remove labels with `gh issue edit <number>`.
- Close issues with `gh issue close <number>`.
- Infer the repository from the configured Git remote.

## Pull requests as a triage surface

**PRs as a request surface: no.**

## Skill operations

- When a skill says "publish to the issue tracker", create a GitHub issue.
- When a skill says "fetch the relevant ticket", use `gh issue view <number> --comments`.
- Existing `.scratch/` efforts remain authoritative until explicitly migrated to GitHub; do not duplicate them automatically.

## Wayfinding

- A map is a GitHub issue labelled `wayfinder:map`.
- Child tickets are GitHub sub-issues when available, with task-list links as the fallback.
- Use native issue dependencies when available; otherwise record `Blocked by: #<number>` in the child issue.
- Claim work by assigning the issue to the driving developer.
- Resolve work by commenting with the answer, closing the child issue, and adding its context pointer to the map.
