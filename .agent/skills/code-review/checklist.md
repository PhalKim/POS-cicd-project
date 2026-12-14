# Code review checklist

## Spec and scope

- [ ] Every acceptance criterion in the spec is implemented and tested.
- [ ] No unrelated changes or refactors mixed in.
- [ ] Assumptions are stated in the pull request description.

## Business rules

- [ ] Money uses integer minor units and `Money` helpers; no floats.
- [ ] KHR rounding and exchange rate follow `business-flow.md`.
- [ ] Server recalculates totals; client amounts are not trusted.
- [ ] Every stock change writes a `stock_movement`.
- [ ] Multi-table writes are in one transaction; events dispatch after commit.

## Security

- [ ] Permission checked on the server for each endpoint.
- [ ] Queries scoped to the user's branches.
- [ ] All input validated in a Form Request.
- [ ] No secrets, tokens, or personal data in code or logs.

## Code quality

- [ ] Controllers are thin; logic sits in actions.
- [ ] Names follow `coding-style.md`; money variables carry their unit.
- [ ] No N+1 queries; relations eager loaded.
- [ ] No dead code, commented-out code, or debug output (`dd`, `dump`, `console.log`).

## Database

- [ ] Migration has a working `down()`.
- [ ] Migration is safe with the previous release's code.
- [ ] Needed indexes exist.

## UI

- [ ] All strings translated in `en` and `km`.
- [ ] Loading, empty, error, and success states handled.
- [ ] Works at 1024 px; touch targets ≥ 44 px.
- [ ] Screenshots attached in both languages.

## Tests and CI

- [ ] Tests assert outcomes and would fail on a plausible bug.
- [ ] Bug fixes include a regression test.
- [ ] CI is green; no skipped or weakened tests.

## Docs

- [ ] `.agent/` docs updated (endpoints, schema, test cases, spec status).
- [ ] `tasks/changelog.md` entry added.
