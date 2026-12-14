# Workflow

Every task follows these steps. Small changes may compress steps, but none are skipped.

## 1. Understand

- Read the task in `tasks/in-progress.md` or `tasks/backlog.md`.
- Read the feature spec in `project/features/`. If none exists for a feature, create one from `_template.md` and get it confirmed before coding.
- Read the related flow, schema, API, and standards docs.
- List open questions. Ask only what the docs and code cannot answer.

## 2. Plan

- Write a short plan: files to change, migrations, endpoints, screens, tests.
- For changes that touch more than one module, the database schema, auth, or payments, share the plan before implementing.
- Move the task to `tasks/in-progress.md`.

## 3. Implement

- Create a branch per `development/standards/git-workflow.md`.
- Load the matching skill from `skills/README.md` and follow it.
- Make the smallest change that delivers the acceptance criteria.

## 4. Test

- Write or update tests per `development/testing/strategy.md`.
- Run locally: formatter, static analysis, backend tests, frontend tests; E2E when the change affects a critical journey.
- For UI changes, check the screen in both Khmer and English and at POS tablet width (1024 px).

## 5. Review

- Self-review with `skills/code-review/checklist.md`.
- Run `skills/security-review/SKILL.md` for changes to auth, payments, permissions, or input handling.
- Open a pull request with what, why, how tested, and screenshots.

## 6. Finish

- Update `.agent/` docs with `skills/update-docs/SKILL.md`.
- Add an entry to `tasks/changelog.md`.
- Move the task from `in-progress.md` to done (remove it) once merged.
