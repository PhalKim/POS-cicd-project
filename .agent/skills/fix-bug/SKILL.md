---
name: fix-bug
description: Fix a reported defect by reproducing it, finding the root cause, making the smallest fix, and adding a regression test. Use for any bug report.
---

# Fix bug

## 1. Reproduce

- Record the report: expected behavior, actual behavior, steps, role, branch, release version, and any error ID from Sentry or logs.
- Reproduce locally or on staging with the same inputs. If you cannot reproduce, gather more evidence (logs by `X-Request-Id`, database rows) before changing code.

## 2. Write a failing test

Write the smallest test that shows the bug (feature test for API behavior, unit test for calculations). Run it and confirm it fails for the reported reason.

## 3. Find the root cause

- Trace the code path from the entry point to the wrong result.
- Ask why until you reach the real cause, not the place the symptom appears.
- Check whether the same mistake exists elsewhere (search for the pattern).
- Check whether bad data was already written (wrong totals, stock) and needs a correction.

## 4. Fix

- Make the smallest change that fixes the cause.
- If production data needs correcting, write a reviewed, idempotent data migration or command; never edit production data by hand.

## 5. Verify

- The new test passes; the full test suite passes.
- Re-run the original reproduction steps.

## 6. Document

- Pull request: cause, fix, how verified, data impact.
- Add a `fix(<scope>)` entry to `tasks/changelog.md`.
- If the bug revealed a missing rule, add it to the feature spec or `business-flow.md`.
