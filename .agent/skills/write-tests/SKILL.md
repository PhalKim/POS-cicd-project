---
name: write-tests
description: Write unit, feature, or E2E tests that catch real mistakes, following the project testing strategy. Use when adding or changing tests.
---

# Write tests

Read `development/testing/strategy.md` first.

## Choose the level

| What you are testing | Level | Location |
| --- | --- | --- |
| Calculation or pure logic (money, rounding, totals) | Unit (Pest) | `tests/Unit/<Module>/` |
| An endpoint and its database effects | Feature (Pest) | `tests/Feature/<Module>/` |
| Store or component logic | Unit (Vitest) | next to the file as `*.spec.ts` |
| A full user journey | E2E (Playwright) | `tests/e2e/` |

## Steps

1. **List cases from the spec.** One or more tests per acceptance criterion and edge case. Add an ID to `testing/test-cases.md` for each important case.
2. **Pick inputs that catch mistakes.** For each rule, ask what a wrong implementation would do and choose inputs where right and wrong differ:
   - Rounding: values just below and above a rounding boundary (51,249 vs 51,250 riel).
   - Limits: exactly at the limit and one step over (discount 10% vs 10.01%).
   - Mixed currencies, multiple payments, multiple quantities, not just one item paid exactly.
3. **Compute expected values by hand** and write them as literals. Never call the code under test to get the expected value.
4. **Arrange with factories.** Create only what the test needs. Each test sets up its own data.
5. **Assert outcomes.** HTTP status and JSON fields, database rows (`assertDatabaseHas`, counts), stock quantities. Avoid asserting on mocks or call order.
6. **Mock only the edges.** Payment providers (`Http::fake()`), mail, queues when testing the dispatcher, time (`$this->travelTo()`).
7. **Run and break.** Run the test, then temporarily break the code it covers and confirm the test fails. Restore the code.

## Commands

```bash
php artisan test --filter=<Name>
npm run test -- <file>
npx playwright test tests/e2e/<file>
```
