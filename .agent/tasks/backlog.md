# Backlog

Ordered by priority. Each item links to a feature spec when one exists. Move an item to `in-progress.md` when work starts.

## Phase 0. Foundation

- [ ] Confirm tech stack and accept ADR 0002.
- [ ] Scaffold Laravel 12 + Vue 3 + TypeScript app per `development/architecture/folder-structure.md`.
- [ ] Docker Compose for app, MySQL, Redis, Nginx.
- [ ] GitHub Actions CI: lint, static analysis, audit, tests, build.
- [ ] `/api/v1/health` endpoint.
- [ ] Staging server and automatic deploy from `main`.
- [ ] Khmer and English i18n setup with Khmer font (Kantumruy Pro or Noto Sans Khmer).

## Phase 1. Core selling

- [ ] Auth: login, PIN login, roles and permissions seeder.
- [ ] Branches and exchange rates.
- [ ] Catalog: categories, products, variants, barcode lookup.
- [ ] Shifts: open and close.
- [ ] Sales checkout with cash ([spec](../project/features/sales-checkout.md)).
- [ ] Receipt printing (58/80 mm).

## Phase 2. Payments and stock

- [ ] KHQR payment.
- [ ] Card payment record.
- [ ] Split payment.
- [ ] Stock movements, purchase receiving, adjustments.
- [ ] Void and refund.
