# Roadmap

**Status: Draft.** Dates are set when the team commits to a phase.

| Phase | Goal | Milestones | Priority |
| --- | --- | --- | --- |
| 0. Foundation | Repo, CI/CD, and agent docs ready | `.agent` docs; Laravel + Vue skeleton; GitHub Actions running lint and tests; staging deploy | P0 |
| 1. Core selling | A cashier can sell | Auth and roles; products and variants; checkout with cash; receipts; shifts | P0 |
| 2. Payments and stock | Real shop operations | KHQR and card payments; split payment; stock movements; purchase receiving; adjustments; refunds and voids | P0 |
| 3. Reporting | Owners see the business | Daily sales, best sellers, stock value, shift reports; CSV export | P1 |
| 4. Multi-branch | Chains of shops | Branch switching; stock transfer between branches; per-branch prices | P1 |
| 5. Resilience | Keep selling without internet | Offline queue for sales; sync and conflict handling | P2 |

## Rules for changing the roadmap

- Move an item between phases only with the product owner's agreement.
- Record the reason in `tasks/changelog.md`.
