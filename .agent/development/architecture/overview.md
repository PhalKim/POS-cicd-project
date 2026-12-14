# Architecture overview

**Status: Draft.** See ADR 0002 for the decision behind this design.

## System diagram

```
 Browser (cashier, manager, owner)
   │  Vue 3 SPA  (POS screen, back office)
   │  HTTPS, JSON, Sanctum cookie auth
   ▼
 Nginx ──► Laravel API (PHP-FPM)
             ├─ HTTP layer: routes, controllers, form requests, API resources
             ├─ Domain modules: Auth, Catalog, Inventory, Sales, Reporting, Settings
             ├─ Queue workers (Redis): receipts, notifications, exports
             └─ Scheduler: daily reports, low-stock checks
   │                    │
   ▼                    ▼
 MySQL 8             Redis 7 (cache, queue, sessions)
```

## Layers

| Layer | Responsibility | Must not |
| --- | --- | --- |
| Route + controller | Map HTTP to an action, return a resource | Hold business rules or queries beyond simple lookups |
| Form request | Validate and authorize input | Change data |
| Action | One business operation, such as `CompleteSaleAction` | Know about HTTP |
| Model | Relations, casts, scopes | Contain multi-model workflows |
| API resource | Shape JSON output | Run queries (eager load before) |
| Event + listener | Side effects after a commit | Change the outcome of the triggering action |

## Modules

Defined in `project/flow/data-flow.md`. Each module lives under `app/Modules/<Module>` with its own models, actions, requests, resources, policies, and tests.

## Cross-cutting

- Auth: Laravel Sanctum, SPA cookie mode; PIN login for cashiers at a registered terminal.
- i18n: Khmer (`km`) and English (`en`) in both backend messages and frontend.
- Money: integer minor units; `App\Support\Money\Money` does conversion and rounding with `brick/math`.
- Audit: every void, refund, discount approval, price change, and stock adjustment writes an audit log row.
