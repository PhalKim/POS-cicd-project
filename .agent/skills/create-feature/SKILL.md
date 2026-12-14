---
name: create-feature
description: Build a feature end to end from its spec in .agent/project/features. Use when starting work on a backlog feature.
---

# Create feature

## 1. Read the spec

- Open `project/features/<feature>.md`. If it is missing, copy `project/features/_template.md`, fill it in, and get it confirmed before coding.
- The spec must have business rules, acceptance criteria, and edge cases. Ask about anything unclear.
- Read the related parts of `flow/business-flow.md`, `roles-permissions.md`, `database/schema.md`, and `api/endpoints.md`.

## 2. Plan

Write the plan in the pull request description draft:

- Migrations (→ `create-migration` skill)
- Models, enums, actions, events
- Endpoints (→ `create-api-endpoint` skill)
- Screens (→ `create-ui-screen` skill)
- Tests mapped to each acceptance criterion (→ `write-tests` skill)

Copy boilerplate from `templates/` and rename placeholders (`{{Module}}`, `{{Name}}`).

## 3. Code

Build in this order so each step is testable:

1. Migration, model, factory.
2. Action with business rules, plus unit tests for its calculations.
3. Form request, policy, controller, resource, route, plus feature tests.
4. Vue screen, store, API client, translations in `en` and `km`.
5. E2E test if the feature is part of a critical journey.

## 4. Test

Run formatters, static analysis, and all tests. Every acceptance criterion maps to at least one passing test.

## 5. Finish

- Self-review with `code-review/checklist.md`.
- Set the spec status to Done, update `api/endpoints.md`, `database/schema.md`, and `testing/test-cases.md` (→ `update-docs` skill).
