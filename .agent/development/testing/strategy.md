# Testing strategy

## Levels

| Level | Tool | Scope | Runs |
| --- | --- | --- | --- |
| Unit | Pest, Vitest | Pure logic: money math, rounding, totals, cart store, enums | Every push |
| Feature | Pest (HTTP + database) | One endpoint end to end through the API: validation, permissions, database state, response shape | Every push |
| E2E | Playwright | Critical journeys in a browser: login → open shift → sell → receipt → close shift | Pull requests to `main` and before production deploy |

## What must be tested

- Every endpoint: happy path, validation failure, permission denied, other-branch access returns 404.
- Every business rule in `project/flow/business-flow.md` that the change touches.
- Money: rounding to 100 riel, mixed-currency change, discount limits, tax.
- Stock: every movement type changes quantity correctly; transaction rolls back on failure.
- Every bug fix: one regression test that fails without the fix.

## Rules

- Feature tests use `RefreshDatabase` on MySQL in CI (same engine as production), SQLite in memory allowed locally for speed.
- Build test data with factories, not seeders or fixtures.
- Assert observable results (response, database rows), not internal calls or mocks.
- Mock only external services: payment providers, printers, mail.
- Derive expected values by hand in the test, not by calling the code under test.
- No test depends on another test's data or order.

## Coverage

Target 80% line coverage for `app/Modules/*/Actions` and `app/Support/Money`. Coverage is a signal, not a goal; a missing business-rule test matters more than the number.
