# Backlog

Ordered by priority. Each item links to a feature spec when one exists. Move an item to `in-progress.md` when work starts.

## Phase 0. Foundation

- [x] Confirm tech stack and accept ADR 0002.
- [x] Scaffold Laravel 12 + Vue 3 + TypeScript app per `development/architecture/folder-structure.md`.
- [x] Docker Compose for app, MySQL, Redis, Nginx.
- [x] GitHub Actions CI: lint, static analysis, audit, tests, build.
- [x] `/api/v1/health` endpoint.
- [ ] Team confirms restaurant scope and ADR 0003 (Dining module).
- [ ] Staging server and automatic deploy from `main`.
- [x] Khmer and English i18n setup with Khmer font (Kantumruy Pro or Noto Sans Khmer).
- [ ] Staging deploy job and Playwright E2E job in CI.

## Phase 1. Core selling

- [ ] Auth: login, PIN login, roles and permissions seeder.
- [ ] Branches and exchange rates.
- [ ] Catalog: categories, products, variants, modifiers, kitchen stations, barcode lookup.
- [ ] Floor plan: dining areas and tables.
- [ ] Table ordering and kitchen tickets ([spec](../project/features/table-ordering.md)).
- [ ] Shifts: open and close.
- [ ] Bill and checkout with cash ([spec](../project/features/sales-checkout.md)).
- [ ] Receipt printing (58/80 mm).

## Phase 2. Payments and stock

- [ ] KHQR payment.
- [ ] Card payment record.
- [ ] Split payment.
- [ ] Split bill.
- [ ] Kitchen display screen.
- [ ] Stock movements, purchase receiving, adjustments.
- [ ] Void and refund.
