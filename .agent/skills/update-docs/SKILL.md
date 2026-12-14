---
name: update-docs
description: Keep .agent project docs, task files, and the changelog in sync with code changes. Use at the end of every change that alters behavior, data, API, or process.
---

# Update docs

## Find what changed

| If the change… | Update |
| --- | --- |
| Adds or changes a feature or rule | `project/features/<feature>.md`, `project/flow/business-flow.md` |
| Changes screens or navigation | `project/flow/user-flow.md` |
| Changes module boundaries or data movement | `project/flow/data-flow.md`, `development/architecture/overview.md` |
| Adds or changes permissions or roles | `project/roles-permissions.md` |
| Adds a business term | `project/glossary.md` (English, Khmer, code name) |
| Changes tables or columns | `development/database/schema.md` |
| Adds or changes endpoints | `development/api/endpoints.md` |
| Adds important test cases | `development/testing/test-cases.md` |
| Adds a dependency or tool | `development/architecture/tech-stack.md` (+ ADR if major) |
| Changes env variables or local commands | `development/setup.md` |
| Changes pipeline or environments | `operations/*.md` |
| Moves roadmap items | `project/roadmap.md` |

## Steps

1. List the files from the table above that the change affects.
2. Edit them to describe the current state. Rewrite outdated text; do not append "update" notes.
3. Remove **Status: Draft** from a file once the team confirms its content.
4. Update `tasks/in-progress.md` (status line, or remove the entry when merged) and `tasks/backlog.md` (tick items).
5. Add an entry under today's date in `tasks/changelog.md`: `- <type>(<scope>): <what> — <why>`.
6. Include the doc changes in the same pull request as the code.
